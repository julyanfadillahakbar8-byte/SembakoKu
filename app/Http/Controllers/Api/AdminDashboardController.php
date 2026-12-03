<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Traits\ApiResponse;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AdminDashboardController extends Controller
{
    use ApiResponse;

    /**
     * Get aggregated admin dashboard metrics and reports.
     */
    public function dashboard(): JsonResponse
    {
        Order::cancelExpiredOrders();

        // 1. Total revenue
        $totalRevenue = Order::whereIn('order_status', ['Dibayar', 'Diproses', 'Dikirim', 'Selesai'])
            ->sum('grand_total');

        // 2. Total orders
        $totalOrders = Order::count();

        // 3. Status breakdown
        $statusCounts = [
            'menunggu_pembayaran' => Order::where('order_status', 'Menunggu Pembayaran')->count(),
            'dibayar'             => Order::where('order_status', 'Dibayar')->count(),
            'diproses'            => Order::where('order_status', 'Diproses')->count(),
            'dikirim'             => Order::where('order_status', 'Dikirim')->count(),
            'selesai'             => Order::where('order_status', 'Selesai')->count(),
            'dibatalkan'          => Order::where('order_status', 'Dibatalkan')->count(),
        ];

        // 4. Low stock alerts (stok <= 5)
        $lowStockProducts = Product::where('stock', '<=', 5)->get();
        $safeStockCount = Product::where('stock', '>', 5)->count();
        $lowStockCount = Product::where('stock', '>', 0)->where('stock', '<=', 5)->count();
        $outOfStockCount = Product::where('stock', '<=', 0)->count();

        $lowStockAlerts = $lowStockProducts->map(function ($p) {
            return [
                'id'       => $p->id,
                'name'     => $p->name,
                'stock'    => $p->stock,
                'unit'     => $p->unit,
                'category' => $p->category?->name ?? 'Umum',
                'status'   => $p->stock <= 0 ? 'Habis' : 'Menipis',
            ];
        });

        // 5. Total customers
        $totalCustomers = User::where('role', 'customer')->count();

        // 6. Total products
        $totalProducts = Product::count();

        // 7. Recent Orders
        $recentOrders = Order::with('items')
            ->latest()
            ->take(7)
            ->get();

        return $this->successResponse([
            'summary' => [
                'total_revenue'           => $totalRevenue,
                'formatted_total_revenue' => 'Rp' . number_format($totalRevenue, 0, ',', '.'),
                'total_orders'            => $totalOrders,
                'total_customers'         => $totalCustomers,
                'total_products'          => $totalProducts,
                'status_breakdown'        => $statusCounts,
                'stock_metrics'           => [
                    'safe'         => $safeStockCount,
                    'low'          => $lowStockCount,
                    'out_of_stock' => $outOfStockCount,
                ],
            ],
            // Top-level aliases for direct frontend access
            'total_revenue'    => $totalRevenue,
            'total_orders'     => $totalOrders,
            'total_customers'  => $totalCustomers,
            'total_products'   => $totalProducts,
            'low_stock_alerts' => $lowStockAlerts,
            'recent_orders'    => $recentOrders,
        ], 'Ringkasan data dashboard admin.');
    }

    /**
     * List orders for admin management with filters.
     */
    public function orders(Request $request): JsonResponse
    {
        Order::cancelExpiredOrders();

        $query = Order::with('items');

        // Status filter
        if ($request->filled('status')) {
            $query->status($request->status);
        }

        // Search
        if ($request->filled('q') || $request->filled('search')) {
            $term = $request->get('q') ?? $request->get('search');
            $query->search($term);
        }

        // Date filter
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $perPage = (int) $request->get('per_page', 10);
        $orders = $query->latest()->paginate($perPage);

        return $this->successResponse($orders, 'Daftar pesanan pelanggan.');
    }

    /**
     * Get single order detail.
     */
    public function orderDetail(string|int $id): JsonResponse
    {
        $clean = preg_replace('/[^a-zA-Z0-9\-_~.]/', '', (string) $id);

        $order = Order::with(['items.product', 'user'])
            ->where('id', $id)
            ->orWhere('order_code', $id)
            ->orWhere('order_code', '#' . $clean)
            ->orWhere('order_code', $clean)
            ->orWhere('tracking_number', $id)
            ->first();

        if (!$order) {
            return $this->errorResponse('Pesanan tidak ditemukan.', 404);
        }

        if ($order->isExpired()) {
            $order->cancelDueToTimeout();
            $order->refresh();
            $order->load(['items.product', 'user']);
        }

        return $this->successResponse($order, 'Detail pesanan.');
    }

    /**
     * Update order status and courier info (Admin).
     * Automatically restocks products if order is cancelled!
     */
    public function updateOrderStatus(Request $request, string|int $id): JsonResponse
    {
        $order = Order::with('items.product')
            ->where('id', $id)
            ->orWhere('order_code', $id)
            ->first();

        if (!$order) {
            return $this->errorResponse('Pesanan tidak ditemukan.', 404);
        }

        // Support both status and order_status, map english keys to Indonesian
        $rawStatus = $request->input('order_status') ?? $request->input('status');
        $statusMap = [
            'pending'    => 'Menunggu Pembayaran',
            'paid'       => 'Dibayar',
            'processing' => 'Diproses',
            'shipped'    => 'Dikirim',
            'completed'  => 'Selesai',
            'cancelled'  => 'Dibatalkan',
            'canceled'   => 'Dibatalkan',
        ];

        if ($rawStatus && isset($statusMap[strtolower($rawStatus)])) {
            $rawStatus = $statusMap[strtolower($rawStatus)];
        }

        $request->merge(['order_status' => $rawStatus]);

        $validator = Validator::make($request->all(), [
            'order_status'       => 'required|string',
            'tracking_number'    => 'nullable|string|max:100',
            'courier_service'    => 'nullable|string|max:100',
            'courier_name'       => 'nullable|string|max:100',
            'courier_phone'      => 'nullable|string|max:25',
            'courier_vehicle'    => 'nullable|string|max:100',
            'estimated_delivery' => 'nullable|string|max:100',
            'proof_of_delivery'  => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal', 422, $validator->errors());
        }

        $oldStatus = $order->order_status;
        $newStatus = $request->order_status;

        DB::transaction(function () use ($order, $request, $oldStatus, $newStatus) {
            // Restock items if transitioning to Dibatalkan from another status
            if (str_contains(strtolower($newStatus), 'batal') && !str_contains(strtolower($oldStatus), 'batal')) {
                foreach ($order->items as $item) {
                    if ($item->product) {
                        $item->product->increment('stock', $item->qty);
                    }
                }
            }

            // Deduct stock if un-cancelling
            if (!str_contains(strtolower($newStatus), 'batal') && str_contains(strtolower($oldStatus), 'batal')) {
                foreach ($order->items as $item) {
                    if ($item->product) {
                        $item->product->decrement('stock', $item->qty);
                    }
                }
            }

            $order->order_status = $newStatus;

            // Sync payment status if needed
            if (in_array($newStatus, ['Dibayar', 'Diproses', 'Dikirim', 'Selesai'])) {
                $order->payment_status = 'paid';
            }

            if ($request->filled('tracking_number')) {
                $order->tracking_number = $request->tracking_number;
            }
            if ($request->filled('courier_service')) {
                $order->courier_service = $request->courier_service;
            }
            if ($request->filled('courier_name')) {
                $order->courier_name = $request->courier_name;
            }
            if ($request->filled('courier_phone')) {
                $order->courier_phone = $request->courier_phone;
            }
            if ($request->filled('courier_vehicle')) {
                $order->courier_vehicle = $request->courier_vehicle;
            }
            if ($request->filled('estimated_delivery')) {
                $order->estimated_delivery = $request->estimated_delivery;
            }
            if ($request->filled('proof_of_delivery')) {
                $order->proof_of_delivery = $request->proof_of_delivery;
            }

            $order->save();
        });

        $order->refresh();
        $order->load('items');

        if ($oldStatus !== $newStatus || $request->filled('tracking_number')) {
            app(\App\Services\NotificationService::class)->notifyOrderEvent($order, 'status_updated', [
                'old_status' => $oldStatus,
            ]);
        }

        return $this->successResponse($order, "Status pesanan '{$order->order_code}' berhasil diubah menjadi: {$order->order_status}.");
    }

    /**
     * Public Order Tracking lookup.
     */
    public function tracking(string $queryCode): JsonResponse
    {
        $order = Order::with(['items.product'])
            ->where('order_code', $queryCode)
            ->orWhere('tracking_number', $queryCode)
            ->orWhere('id', $queryCode)
            ->first();

        if (!$order) {
            return $this->errorResponse('Nomor pesanan atau nomor resi tidak ditemukan di sistem kami.', 404);
        }

        if ($order->isExpired()) {
            $order->cancelDueToTimeout();
            $order->refresh();
            $order->load(['items.product']);
        }

        // Generate Shopee-like checkpoints timeline based on current status
        $status = strtolower($order->order_status);
        $orderDate = $order->created_at ? $order->created_at->format('d M Y, H:i') : date('d M Y, H:i');

        if (str_contains($status, 'batal')) {
            $cancelDate = $order->updated_at ? $order->updated_at->format('d M Y, H:i') : $orderDate;
            $checkpoints = [
                [
                    'title' => 'Pesanan Dibuat',
                    'time'  => $orderDate,
                    'desc'  => 'Pesanan Anda telah berhasil dibuat di sistem SembakoKu.',
                    'done'  => true,
                ],
                [
                    'title' => 'Pesanan Dibatalkan',
                    'time'  => $cancelDate,
                    'desc'  => 'Pesanan telah dibatalkan karena tidak ada pembayaran dalam batas waktu 2 jam. Stok barang telah dikembalikan.',
                    'done'  => true,
                ],
            ];
        } else {
            $checkpoints = [
                [
                    'title' => 'Pesanan Dibuat',
                    'time'  => $orderDate,
                    'desc'  => 'Pesanan Anda telah berhasil dibuat di sistem SembakoKu.',
                    'done'  => true,
                ],
                [
                    'title' => 'Pembayaran Terkonfirmasi',
                    'time'  => in_array($status, ['dibayar', 'diproses', 'dikirim', 'selesai']) ? $orderDate : 'Menunggu pembayaran',
                    'desc'  => in_array($status, ['dibayar', 'diproses', 'dikirim', 'selesai']) ? 'Pembayaran berhasil diverifikasi.' : 'Menunggu proses transfer / pembayaran Anda.',
                    'done'  => in_array($status, ['dibayar', 'diproses', 'dikirim', 'selesai']),
                ],
                [
                    'title' => 'Sedang Dikemas di Gudang',
                    'time'  => in_array($status, ['diproses', 'dikirim', 'selesai']) ? $orderDate : '-',
                    'desc'  => in_array($status, ['diproses', 'dikirim', 'selesai']) ? 'Sembako Anda sedang disiapkan dan diperiksa kualitasnya oleh tim gudang.' : 'Menunggu konfirmasi pembayaran.',
                    'done'  => in_array($status, ['diproses', 'dikirim', 'selesai']),
                ],
                [
                    'title' => 'Dalam Perjalanan Menuju Alamat Anda',
                    'time'  => in_array($status, ['dikirim', 'selesai']) ? $orderDate : '-',
                    'desc'  => in_array($status, ['dikirim', 'selesai']) ? "Kurir {$order->courier_name} ({$order->courier_service}) sedang mengantarkan pesanan ke alamat Anda." : 'Pesanan belum diserahkan ke kurir.',
                    'done'  => in_array($status, ['dikirim', 'selesai']),
                ],
                [
                    'title' => 'Pesanan Selesai / Telah Diterima',
                    'time'  => $status === 'selesai' ? $orderDate : '-',
                    'desc'  => $status === 'selesai' ? 'Pesanan telah diterima oleh pelanggan dengan baik. Terima kasih telah berbelanja di SembakoKu!' : 'Pesanan belum selesai.',
                    'done'  => $status === 'selesai',
                ],
            ];
        }

        return $this->successResponse([
            'order'       => $order,
            'checkpoints' => $checkpoints,
        ], 'Informasi pelacakan pesanan.');
    }

    /**
     * List registered customers for Admin.
     */
    public function customers(Request $request): JsonResponse
    {
        $query = User::where('role', 'customer')
            ->withCount('orders')
            ->withSum(['orders as total_spent' => function ($q) {
                $q->whereIn('order_status', ['Dibayar', 'Diproses', 'Dikirim', 'Selesai']);
            }], 'grand_total');

        if ($request->filled('q') || $request->filled('search')) {
            $term = $request->get('q') ?? $request->get('search');
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('email', 'like', "%{$term}%")
                  ->orWhere('phone', 'like', "%{$term}%");
            });
        }

        $customers = $query->latest()->paginate(15);

        return $this->successResponse($customers, 'Daftar pelanggan toko SembakoKu.');
    }

    /**
     * Apply date range or period filter to an orders query.
     */
    protected function applyDateFilter($query, Request $request, ?string &$periodLabel = null, string $dateColumn = 'orders.created_at'): void
    {
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $start = Carbon::parse($request->start_date)->startOfDay();
            $end = Carbon::parse($request->end_date)->endOfDay();
            $query->whereBetween($dateColumn, [$start, $end]);
            $periodLabel = $start->format('d/m/Y') . ' s/d ' . $end->format('d/m/Y');
        } elseif ($request->filled('start_date')) {
            $start = Carbon::parse($request->start_date)->startOfDay();
            $query->where($dateColumn, '>=', $start);
            $periodLabel = 'Mulai ' . $start->format('d/m/Y');
        } elseif ($request->filled('end_date')) {
            $end = Carbon::parse($request->end_date)->endOfDay();
            $query->where($dateColumn, '<=', $end);
            $periodLabel = 'Sampai ' . $end->format('d/m/Y');
        } elseif ($request->filled('date')) {
            $date = Carbon::parse($request->date);
            $query->whereDate($dateColumn, $date);
            $periodLabel = 'Tanggal ' . $date->format('d/m/Y');
        } else {
            $period = $request->get('period', 'month');
            if ($period === 'day' || $period === 'hari') {
                $query->whereDate($dateColumn, today());
                $periodLabel = 'Hari Ini (' . today()->format('d/m/Y') . ')';
            } elseif ($period === 'week' || $period === 'minggu') {
                $startWeek = now()->startOfWeek();
                $endWeek = now()->endOfWeek();
                $query->whereBetween($dateColumn, [$startWeek, $endWeek]);
                $periodLabel = 'Minggu Ini (' . $startWeek->format('d/m') . ' - ' . $endWeek->format('d/m/Y') . ')';
            } elseif ($period === 'month' || $period === 'bulan') {
                $query->whereMonth($dateColumn, now()->month)->whereYear($dateColumn, now()->year);
                $periodLabel = 'Bulan Ini (' . now()->translatedFormat('F Y') . ')';
            } elseif ($period === 'year' || $period === 'tahun') {
                $query->whereYear($dateColumn, now()->year);
                $periodLabel = 'Tahun Ini (' . now()->year . ')';
            } else {
                $periodLabel = 'Semua Periode';
            }
        }
    }

    /**
     * Get sales reports for Admin.
     */
    public function reports(Request $request): JsonResponse
    {
        Order::cancelExpiredOrders();

        $query = Order::whereIn('order_status', ['Dibayar', 'Diproses', 'Dikirim', 'Selesai']);
        $periodLabel = '';
        $this->applyDateFilter($query, $request, $periodLabel, 'orders.created_at');

        $totalSales = (float) $query->sum('grand_total');
        $totalOrders = (int) $query->count();
        $avgTransaction = $totalOrders > 0 ? round($totalSales / $totalOrders) : 0;

        // Top products matching the same date/period filter
        $topProductsQuery = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereIn('orders.order_status', ['Dibayar', 'Diproses', 'Dikirim', 'Selesai']);
        
        $dummyLabel = '';
        $this->applyDateFilter($topProductsQuery, $request, $dummyLabel, 'orders.created_at');

        $topProducts = $topProductsQuery
            ->select('order_items.product_name', DB::raw('SUM(order_items.qty) as total_qty'), DB::raw('SUM(order_items.subtotal) as total_revenue'))
            ->groupBy('order_items.product_name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        return $this->successResponse([
            'period'          => $request->get('period', 'custom'),
            'period_label'    => $periodLabel,
            'total_sales'     => $totalSales,
            'formatted_sales' => 'Rp' . number_format($totalSales, 0, ',', '.'),
            'total_orders'    => $totalOrders,
            'avg_transaction' => $avgTransaction,
            'formatted_avg'   => 'Rp' . number_format($avgTransaction, 0, ',', '.'),
            'top_products'    => $topProducts,
        ], 'Laporan penjualan toko SembakoKu.');
    }

    /**
     * Export sales report to PDF (default) or CSV format.
     */
    public function exportReports(Request $request)
    {
        Order::cancelExpiredOrders();

        $query = Order::with('items')->whereIn('order_status', ['Dibayar', 'Diproses', 'Dikirim', 'Selesai']);
        $periodLabel = '';
        $this->applyDateFilter($query, $request, $periodLabel, 'orders.created_at');

        $orders = $query->latest()->get();
        $totalRevenue = (float) $orders->sum('grand_total');
        $totalOrders = $orders->count();
        $avgTransaction = $totalOrders > 0 ? round($totalRevenue / $totalOrders) : 0;

        $slugPeriod = Str::slug($periodLabel ?: 'laporan-penjualan');

        // Optional CSV export fallback
        if ($request->get('format') === 'csv') {
            $fileName = 'laporan-penjualan-sembakoku-' . $slugPeriod . '-' . date('Ymd-His') . '.csv';
            $headers = [
                'Content-Type'        => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
                'Pragma'              => 'no-cache',
                'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
                'Expires'             => '0',
            ];

            $callback = function () use ($orders, $periodLabel, $totalRevenue) {
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
                fputcsv($file, ['LAPORAN PENJUALAN TOKO SEMBAKOKU']);
                fputcsv($file, ['Periode', $periodLabel]);
                fputcsv($file, ['Tanggal Unduh', date('d-m-Y H:i:s')]);
                fputcsv($file, ['Total Pesanan Berhasil', count($orders)]);
                fputcsv($file, []);
                fputcsv($file, ['ID Pesanan', 'Tanggal', 'Nama Pelanggan', 'Nomor Telepon', 'Alamat Pengiriman', 'Metode Pembayaran', 'Subtotal (Rp)', 'Ongkir (Rp)', 'Grand Total (Rp)', 'Status Pesanan', 'Status Pembayaran', 'Daftar Produk']);

                foreach ($orders as $order) {
                    $itemsStr = $order->items->map(function ($it) {
                        return $it->product_name . ' (' . $it->qty . 'x)';
                    })->implode('; ');

                    fputcsv($file, [
                        $order->order_code,
                        $order->created_at ? $order->created_at->format('d/m/Y H:i') : '-',
                        $order->customer_name,
                        $order->customer_phone,
                        $order->shipping_address,
                        $order->payment_method,
                        $order->subtotal,
                        $order->shipping_fee,
                        $order->grand_total,
                        $order->order_status,
                        $order->payment_status,
                        $itemsStr
                    ]);
                }

                fputcsv($file, []);
                fputcsv($file, ['', '', '', '', '', 'TOTAL OMZET', '', '', $totalRevenue]);
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        // Default: Export as PDF
        $fileName = 'laporan-penjualan-sembakoku-' . $slugPeriod . '-' . date('Ymd-His') . '.pdf';
        $pdfData = [
            'orders'          => $orders,
            'periodLabel'     => $periodLabel,
            'totalRevenue'    => $totalRevenue,
            'totalOrders'     => $totalOrders,
            'avgTransaction'  => $avgTransaction,
            'printedAt'       => Carbon::now()->translatedFormat('d F Y H:i:s'),
        ];

        $pdf = Pdf::loadView('admin.pdf.laporan-penjualan', $pdfData);
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download($fileName);
    }
}
