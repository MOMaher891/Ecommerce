<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\User;
use App\Notifications\SendEmailVerificationOtp;
use App\Notifications\SendPasswordResetOtp;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;

class WebAuthController extends Controller
{
    /**
     * Show registration form.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Handle registration with strict Gmail and strong password validation.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'ends_with:@gmail.com',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
            'phone' => ['nullable', 'string', 'regex:/^(\+20|0)?1[0125][0-9]{8}$/'],
        ], [
            'name.required' => __('يرجى إدخال الاسم بالكامل.'),
            'email.required' => __('يرجى إدخال البريد الإلكتروني.'),
            'email.email' => __('يرجى إدخال بريد إلكتروني صالح.'),
            'email.ends_with' => __('التسجيل في المتجر يتطلب حصراً بريد جيميل رسمي ينتهي بـ @gmail.com.'),
            'email.unique' => __('هذا البريد الإلكتروني مسجل لدينا بالفعل.'),
            'password.required' => __('يرجى إدخال كلمة المرور.'),
            'password.confirmed' => __('كلمة المرور وتأكيدها غير متطابقين.'),
            'phone.regex' => __('يرجى إدخال رقم هاتف محمول مصري صحيح (مثال: 01012345678).'),
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'role' => 'customer',
        ]);

        // Generate and dispatch 6-digit OTP
        $otp = $user->generateOtp();
        $user->notify(new SendEmailVerificationOtp($otp));

        Auth::login($user);

        // Migrate guest session cart to user cart
        $this->migrateGuestCart($request, $user);

        return redirect()->route('verification.notice')
            ->with('success', "Account registered! A 6-digit verification code has been dispatched to {$user->email}.");
    }

    /**
     * Show login form.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Handle standard login.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => __('يرجى إدخال عنوان البريد الإلكتروني.'),
            'email.email' => __('يرجى إدخال بريد إلكتروني صالح.'),
            'password.required' => __('يرجى إدخال كلمة المرور.'),
        ]);

        if (Auth::attempt(['email' => strtolower($credentials['email']), 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            /** @var User $user */
            $user = Auth::user();

            // Migrate guest cart
            $this->migrateGuestCart($request, $user);

            if ($user->isAdmin()) {
                return redirect()->intended('/admin');
            }

            if (! $user->hasVerifiedEmail()) {
                return redirect()->route('verification.notice');
            }

            return redirect()->intended('/shop')->with('success', "Welcome back, {$user->name}.");
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Show forgot password form.
     */
    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Send password reset OTP code.
     */
    public function sendResetOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
        ], [
            'email.required' => __('يرجى إدخال عنوان البريد الإلكتروني.'),
            'email.email' => __('يرجى إدخال بريد إلكتروني صالح.'),
        ]);

        $user = User::where('email', strtolower($validated['email']))->first();

        if (! $user) {
            return back()->withErrors([
                'email' => __('لم يتم العثور على أي حساب مسجل بهذا البريد الإلكتروني.'),
            ])->onlyInput('email');
        }

        $otp = $user->generateOtp();
        $user->notify(new SendPasswordResetOtp($otp));

        return redirect()->route('password.reset', ['email' => $user->email])
            ->with('success', __('تم إرسال كود استعادة كلمة المرور المكون من 6 أرقام إلى بريدك الإلكتروني.'));
    }

    /**
     * Show reset password form.
     */
    public function showResetPassword(Request $request): View
    {
        return view('auth.reset-password', [
            'email' => $request->query('email'),
        ]);
    }

    /**
     * Handle password reset submission.
     */
    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
            'otp' => ['required', 'string', 'size:6'],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ], [
            'otp.required' => __('يرجى إدخال كود التحقق المكون من 6 أرقام.'),
            'otp.size' => __('يجب أن يتكون كود التحقق من 6 أرقام بالضبط.'),
            'password.required' => __('يرجى إدخال كلمة المرور الجديدة.'),
            'password.confirmed' => __('كلمة المرور وتأكيدها غير متطابقين.'),
        ]);

        $user = User::where('email', strtolower($validated['email']))->first();

        if (! $user) {
            return back()->with('error', __('لم يتم العثور على الحساب.'));
        }

        if ($user->verification_otp !== $validated['otp']) {
            return back()->with('error', __('كود التحقق غير صحيح. يرجى التأكد من الرمز المرسل إلى بريدك.'))->withInput();
        }

        if ($user->verification_otp_expires_at && now()->gt($user->verification_otp_expires_at)) {
            return back()->with('error', __('انتهت صلاحية كود التحقق (15 دقيقة). يرجى طلب كود جديد.'))->withInput();
        }

        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'verification_otp' => null,
            'verification_otp_expires_at' => null,
        ])->save();

        Auth::login($user);

        return redirect()->route('shop')
            ->with('success', __('تم تغيير كلمة المرور بنجاح وتسجيل دخولك إلى المتجر!'));
    }

    /**
     * Redirect to Google OAuth.
     */
    public function googleRedirect()
    {
        if (empty(config('services.google.client_id'))) {
            return redirect()->route('login')
                ->with('error', __('Google Sign-In requires GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET in your .env file. You can register/login with your email directly below.'));
        }

        return Socialite::driver('google')->stateless()->redirect();
    }

    /**
     * Handle Google OAuth Callback.
     */
    public function googleCallback(Request $request): RedirectResponse
    {
        try {
            /** @var \Laravel\Socialite\Two\User $googleUser */
            try {
                $googleUser = Socialite::driver('google')->stateless()->user();
            } catch (Exception) {
                $googleUser = Socialite::driver('google')->user();
            }

            $email = strtolower($googleUser->getEmail());

            if (! str_ends_with($email, '@gmail.com')) {
                return redirect()->route('login')
                    ->with('error', __('Only official Google (@gmail.com) accounts are supported.'));
            }

            $user = User::where('email', $email)->first();

            if (! $user) {
                $user = User::create([
                    'name' => $googleUser->getName() ?? 'Google Customer',
                    'email' => $email,
                    'provider_id' => $googleUser->getId(),
                    'provider_type' => 'google',
                    'avatar' => $googleUser->getAvatar(),
                    'role' => 'customer',
                    'email_verified_at' => now(), // Google accounts are pre-verified
                ]);
            } else {
                $user->update([
                    'provider_id' => $googleUser->getId(),
                    'provider_type' => 'google',
                    'avatar' => $googleUser->getAvatar() ?? $user->avatar,
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ]);
            }

            Auth::login($user, true);

            // Migrate guest cart
            $this->migrateGuestCart($request, $user);

            return redirect()->intended('/shop')->with('success', __('Signed in seamlessly via Google.'));
        } catch (Exception $e) {
            Log::error('Google OAuth callback failed', [
                'message' => $e->getMessage(),
                'class' => get_class($e),
            ]);

            return redirect()->route('login')
                ->with('error', __('Google sign-in could not be completed: ').($e->getMessage() ?: __('انتهت صلاحية الجلسة أو تم إلغاؤها، يرجى المحاولة مرة أخرى.')));
        }
    }

    /**
     * Show email verification notice / 6-digit OTP entry screen.
     */
    public function showVerifyEmail(Request $request)
    {
        /** @var User|null $user */
        $user = $request->user();

        if ($user && $user->hasVerifiedEmail()) {
            return redirect()->route('shop');
        }

        return view('auth.verify-email', ['user' => $user]);
    }

    /**
     * Handle 6-digit OTP verification submission.
     */
    public function verifyEmail(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'otp' => ['required', 'string', 'size:6'],
        ], [
            'otp.required' => __('يرجى إدخال كود التحقق المكون من 6 أرقام.'),
            'otp.size' => __('يجب أن يتكون كود التحقق من 6 أرقام بالضبط.'),
        ]);

        /** @var User $user */
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->verification_otp !== $validated['otp']) {
            return back()->with('error', __('The 6-digit code you entered is invalid. Please check your Gmail or resend a new code.'));
        }

        if ($user->verification_otp_expires_at && now()->gt($user->verification_otp_expires_at)) {
            return back()->with('error', __('The verification code has expired. Please click below to generate a fresh code.'));
        }

        $user->forceFill([
            'email_verified_at' => now(),
            'verification_otp' => null,
            'verification_otp_expires_at' => null,
        ])->save();

        return redirect()->route('checkout.index')
            ->with('success', __('Email verified successfully! You have full access to checkout.'));
    }

    /**
     * Resend verification OTP code.
     */
    public function resendOtp(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('shop');
        }

        $otp = $user->generateOtp();
        $user->notify(new SendEmailVerificationOtp($otp));

        return back()->with('success', 'A new 6-digit code has been sent to '.$user->email);
    }

    /**
     * Customer orders list.
     */
    public function orders(Request $request): View
    {
        $orders = $request->user()->orders()->with(['items.product.primaryImage', 'address'])->paginate(10);

        return view('storefront.orders', compact('orders'));
    }

    /**
     * View / print packing slip for an order.
     */
    public function packingSlip(Order $order): View
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Must be admin or order owner
        if (! $user || (! $user->isAdmin() && $user->id !== $order->user_id)) {
            abort(403);
        }

        $order->load(['items', 'address', 'user']);

        return view('filament.orders.packing-slip', compact('order'));
    }

    /**
     * Logout user.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('shop')->with('success', 'Signed out safely.');
    }

    /**
     * Helper to migrate guest cart items into user's persistent cart upon login.
     */
    protected function migrateGuestCart(Request $request, User $user): void
    {
        $sessionId = $request->session()->getId();
        $guestItems = CartItem::where('session_id', $sessionId)->get();

        foreach ($guestItems as $guestItem) {
            $existing = CartItem::where('user_id', $user->id)
                ->where('product_id', $guestItem->product_id)
                ->where('variant_id', $guestItem->variant_id)
                ->first();

            if ($existing) {
                $existing->increment('quantity', $guestItem->quantity);
                $guestItem->delete();
            } else {
                $guestItem->update([
                    'user_id' => $user->id,
                    'session_id' => null,
                ]);
            }
        }
    }
}
