<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    use ApiResponse;

    /**
     * Customer registration.
     */
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string|max:1000',
        ], [
            'name.required'     => 'Nama lengkap wajib diisi.',
            'email.required'    => 'Alamat email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.unique'      => 'Email sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min'      => 'Kata sandi minimal 6 karakter.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal', 422, $validator->errors());
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'phone'    => $request->phone ?? null,
            'address'  => $request->address ?? null,
            'role'     => 'customer',
        ]);

        $this->mergeGuestCart($user, $request);

        $token = $user->createToken('auth-token')->plainTextToken;

        return $this->successResponse([
            'user'  => $user,
            'token' => $token,
        ], 'Pendaftaran akun berhasil!', 201);
    }

    /**
     * User login (Customer or Admin).
     */
    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal', 422, $validator->errors());
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return $this->errorResponse('Email atau kata sandi yang Anda masukkan salah.', 401);
        }

        \Illuminate\Support\Facades\Auth::login($user);
        $this->mergeGuestCart($user, $request);
        $token = $user->createToken('auth-token')->plainTextToken;

        return $this->successResponse([
            'user'  => $user,
            'token' => $token,
        ], 'Login berhasil! Selamat datang, ' . $user->name);
    }

    /**
     * Helper to merge guest cart into user cart upon login/register.
     */
    protected function mergeGuestCart(User $user, Request $request): void
    {
        $sessionId = $request->header('X-Session-Id') ?? $request->get('session_id');
        if ($sessionId) {
            $guestCart = Cart::where('session_id', $sessionId)->first();
            if ($guestCart && $guestCart->items()->count() > 0) {
                $userCart = Cart::firstOrCreate(['user_id' => $user->id]);
                foreach ($guestCart->items as $guestItem) {
                    $existing = CartItem::where('cart_id', $userCart->id)
                        ->where('product_id', $guestItem->product_id)
                        ->first();
                    if ($existing) {
                        $existing->qty += $guestItem->qty;
                        $existing->save();
                    } else {
                        $guestItem->cart_id = $userCart->id;
                        $guestItem->save();
                    }
                }
                $guestCart->delete();
            }
        }
    }

    /**
     * User logout.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return $this->successResponse(null, 'Berhasil logout.');
    }

    /**
     * Get authenticated user profile.
     */
    public function profile(Request $request): JsonResponse
    {
        $user = $request->user();

        // Include cart count and orders summary
        $cartCount = 0;
        if ($user->cart) {
            $cartCount = $user->cart->items()->sum('qty');
        }

        $ordersCount = $user->orders()->count();

        return $this->successResponse([
            'user'         => $user,
            'cart_count'   => $cartCount,
            'orders_count' => $ordersCount,
        ], 'Data profil pengguna.');
    }

    /**
     * Update user profile, password, or notification preferences.
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();

        $rules = [
            'name'             => 'sometimes|required|string|max:255',
            'phone'            => 'nullable|string|max:20',
            'address'          => 'nullable|string|max:1000',
            'current_password' => 'nullable|string',
            'password_current' => 'nullable|string',
            'password'         => 'nullable|string|min:8|confirmed',
            'notif_order'      => 'nullable|boolean',
            'notif_promo'      => 'nullable|boolean',
            'notif_reminder'   => 'nullable|boolean',
            'notif_wa_email'   => 'nullable|boolean',
        ];

        $messages = [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'password.min'       => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal', 422, $validator->errors());
        }

        // Verify current password if user is attempting to change password
        if ($request->filled('password')) {
            $currentPass = $request->input('current_password') ?? $request->input('password_current');

            if (!empty($user->password)) {
                if (empty($currentPass)) {
                    return $this->errorResponse('Kata sandi saat ini wajib diisi untuk mengubah kata sandi.', 422, [
                        'current_password' => ['Kata sandi saat ini wajib diisi.']
                    ]);
                }

                if (!Hash::check($currentPass, $user->password)) {
                    return $this->errorResponse('Kata sandi saat ini yang Anda masukkan tidak sesuai.', 422, [
                        'current_password' => ['Kata sandi saat ini tidak sesuai.']
                    ]);
                }
            }

            $user->password = Hash::make($request->password);
        }

        if ($request->has('name')) {
            $user->name = $request->name;
        }
        if ($request->has('phone')) {
            $user->phone = $request->phone;
        }
        if ($request->has('address')) {
            $user->address = $request->address;
        }

        // Update notification preferences if provided
        if ($request->has('notif_order')) {
            $user->notif_order = $request->boolean('notif_order');
        }
        if ($request->has('notif_promo')) {
            $user->notif_promo = $request->boolean('notif_promo');
        }
        if ($request->has('notif_reminder')) {
            $user->notif_reminder = $request->boolean('notif_reminder');
        }
        if ($request->has('notif_wa_email')) {
            $user->notif_wa_email = $request->boolean('notif_wa_email');
        }

        $user->save();

        return $this->successResponse($user, 'Profil berhasil diperbarui.');
    }

    /**
     * Send password reset link or token.
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal', 422, $validator->errors());
        }

        $email = $request->email;
        $user = User::where('email', $email)->first();

        if (!$user) {
            return $this->errorResponse('Email tidak terdaftar di sistem kami.', 404);
        }

        // Generate token
        $token = Str::random(60);

        // Store or update in password_reset_tokens table
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token'      => Hash::make($token),
                'created_at' => now(),
            ]
        );

        $resetUrl = url("/reset-password/{$token}?email=" . urlencode($email));

        return $this->successResponse([
            'email'      => $email,
            'reset_link' => $resetUrl,
        ], 'Tautan pemulihan kata sandi berhasil dibuat.');
    }

    /**
     * Reset password using token.
     */
    public function resetPassword(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email'                 => 'required|email',
            'token'                 => 'required|string',
            'password'              => 'required|string|min:8|confirmed',
        ], [
            'email.required'        => 'Email wajib diisi.',
            'token.required'        => 'Token reset wajib disertakan.',
            'password.required'     => 'Kata sandi baru wajib diisi.',
            'password.min'          => 'Kata sandi minimal 8 karakter.',
            'password.confirmed'    => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal', 422, $validator->errors());
        }

        $email = $request->email;
        $token = $request->token;

        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (!$record) {
            return $this->errorResponse('Permintaan reset kata sandi tidak ditemukan atau sudah kedaluwarsa.', 400);
        }

        // Check token expiration (60 minutes)
        if ($record->created_at && now()->diffInMinutes($record->created_at) > 60) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            return $this->errorResponse('Token pemulihan telah kedaluwarsa. Silakan ajukan ulang.', 400);
        }

        // Verify token (supports both hashed and plain token)
        $tokenValid = Hash::check($token, $record->token) || ($record->token === $token);
        if (!$tokenValid) {
            return $this->errorResponse('Token pemulihan tidak valid.', 400);
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return $this->errorResponse('Pengguna tidak ditemukan.', 404);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        // Delete token after successful reset
        DB::table('password_reset_tokens')->where('email', $email)->delete();

        return $this->successResponse(null, 'Kata sandi Anda berhasil diperbarui! Silakan masuk dengan kata sandi baru.');
    }
}
