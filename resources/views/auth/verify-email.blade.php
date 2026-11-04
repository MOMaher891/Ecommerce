@extends('layouts.storefront', ['title' => __('Verify Your Account') . ' • Minimalist Atelier'])

@section('content')
<div class="max-w-md mx-auto px-4 sm:px-6 py-16 sm:py-24">
    <div class="bg-white border border-stone-200 p-8 sm:p-10 space-y-8 shadow-xs">
        <div class="text-center space-y-3">
            <div class="w-12 h-12 mx-auto rounded-full bg-stone-100 flex items-center justify-center text-stone-800">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>
            <span class="text-[10px] tracking-[0.3em] uppercase text-stone-400 font-semibold block">{{ __('Security Verification') }}</span>
            <h1 class="font-serif text-3xl text-stone-950 font-normal">{{ __('Verify Your Account') }}</h1>
            <p class="text-xs text-stone-600 font-light leading-relaxed">
                {{ __('A 6-digit verification code has been dispatched to') }}<br>
                <strong class="text-stone-950 font-semibold">{{ Auth::user()->email }}</strong>
            </p>
        </div>

        <form action="{{ route('verification.verify') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block text-[11px] uppercase tracking-wider font-semibold text-stone-700 text-center mb-3">
                    {{ __('Enter 6-Digit Verification Code') }}
                </label>
                <div class="max-w-xs mx-auto">
                    <input type="text" name="otp" maxlength="6" autofocus required
                           placeholder="••••••"
                           class="w-full text-center tracking-[0.5em] text-2xl font-mono py-3.5 bg-stone-50 border border-stone-300 focus:bg-white focus:ring-2 focus:ring-stone-950 focus:border-stone-950 rounded-none @error('otp') border-red-500 @enderror">
                </div>
                @error('otp')
                    <p class="text-red-600 text-xs text-center mt-2">{{ $message }}</p>
                @enderror
                <p class="text-[10px] text-stone-400 text-center mt-2 font-light">{{ __('Code remains valid for 15 minutes.') }}</p>
            </div>

            <button type="submit"
                    class="w-full bg-stone-950 text-white py-3.5 text-xs uppercase tracking-[0.2em] font-bold hover:bg-stone-800 transition-colors shadow-md">
                {{ __('Verify Account & Continue') }} &rarr;
            </button>
        </form>

        <div class="border-t border-stone-200 pt-6 text-center space-y-4 text-xs">
            <p class="text-stone-500">{{ __("Didn't receive the email? Check spam folder or") }}</p>
            <form action="{{ route('verification.resend') }}" method="POST">
                @csrf
                <button type="submit" class="font-bold text-stone-900 uppercase tracking-widest hover:underline text-xs">
                    {{ __('Resend Fresh 6-Digit Code') }}
                </button>
            </form>

            <form action="{{ route('logout') }}" method="POST" class="pt-2">
                @csrf
                <button type="submit" class="text-stone-400 hover:text-stone-700 text-[11px] uppercase tracking-wider">
                    {{ __('Sign Out & Switch Account') }}
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
