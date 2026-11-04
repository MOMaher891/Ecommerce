@extends('layouts.storefront', ['title' => __('Choose New Password') . ' • Minimalist Atelier'])

@section('content')
<div class="max-w-md mx-auto px-4 sm:px-6 py-16 sm:py-24">
    <div class="bg-white border border-stone-200 p-8 sm:p-10 space-y-8 shadow-xs">
        <div class="text-center space-y-3">
            <div class="w-12 h-12 mx-auto rounded-full bg-stone-100 flex items-center justify-center text-stone-800">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                </svg>
            </div>
            <span class="text-[10px] tracking-[0.3em] uppercase text-stone-400 font-semibold block">{{ __('Security Authentication') }}</span>
            <h1 class="font-serif text-3xl text-stone-950 font-normal">{{ __('New Password') }}</h1>
            <p class="text-xs text-stone-500 font-light leading-relaxed">
                {{ __('Enter the 6-digit recovery code dispatched to your Gmail along with your new password.') }}
            </p>
        </div>

        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-[11px] uppercase tracking-wider font-semibold text-stone-700 mb-1">{{ __('Gmail Address') }}</label>
                <input type="email" name="email" value="{{ old('email', request('email')) }}" required readonly
                       class="w-full bg-stone-100 border border-stone-300 p-2.5 text-xs text-stone-700 cursor-not-allowed rounded-none">
            </div>

            <div>
                <label class="block text-[11px] uppercase tracking-wider font-semibold text-stone-700 mb-1">{{ __('6-Digit Recovery Code') }}</label>
                <input type="text" name="otp" maxlength="6" autofocus required placeholder="••••••"
                       value="{{ old('otp') }}"
                       class="w-full text-center tracking-[0.4em] text-xl font-mono py-2.5 bg-white border border-stone-300 focus:ring-stone-950 focus:border-stone-950 rounded-none @error('otp') border-red-500 @enderror">
                @error('otp')
                    <p class="text-red-600 text-[11px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-[11px] uppercase tracking-wider font-semibold text-stone-700 mb-1">{{ __('New Password') }}</label>
                <input type="password" name="password" required placeholder="Min 8 chars, mixed case, numbers & symbols"
                       class="w-full bg-white border border-stone-300 p-2.5 text-xs text-stone-900 focus:ring-stone-900 focus:border-stone-900 rounded-none @error('password') border-red-500 @enderror">
                @error('password')
                    <p class="text-red-600 text-[11px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-[11px] uppercase tracking-wider font-semibold text-stone-700 mb-1">{{ __('Confirm New Password') }}</label>
                <input type="password" name="password_confirmation" required
                       class="w-full bg-white border border-stone-300 p-2.5 text-xs text-stone-900 focus:ring-stone-900 focus:border-stone-900 rounded-none">
            </div>

            <button type="submit"
                    class="w-full bg-stone-950 text-white py-3.5 text-xs uppercase tracking-[0.2em] font-bold hover:bg-stone-800 transition-colors">
                {{ __('Update Password & Sign In') }} &rarr;
            </button>
        </form>

        <div class="border-t border-stone-200 pt-6 text-center text-xs text-stone-500">
            <a href="{{ route('password.request') }}" class="text-stone-400 hover:text-stone-900 uppercase tracking-wider block mb-2">
                {{ __('Resend Recovery Code') }}
            </a>
            <a href="{{ route('login') }}" class="font-bold text-stone-950 uppercase tracking-widest hover:underline block">
                {{ __('Cancel & Sign In') }}
            </a>
        </div>
    </div>
</div>
@endsection

