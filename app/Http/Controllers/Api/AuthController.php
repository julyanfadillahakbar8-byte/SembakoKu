<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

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
     * Update user profile.
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'name'     => 'sometimes|required|string|max:255',
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string|max:1000',
            'password' => 'nullable|string|min:6',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal', 422, $validator->errors());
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
        if (!empty($request->password)) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return $this->successResponse($user, 'Profil berhasil diperbarui.');
    }
}
