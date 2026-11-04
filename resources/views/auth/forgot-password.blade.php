@extends('layouts.storefront', ['title' => __('Reset Password') . ' • Minimalist Atelier'])

@section('content')
<div class="max-w-md mx-auto px-4 sm:px-6 py-16 sm:py-24">
    <div class="bg-white border border-stone-200 p-8 sm:p-10 space-y-8 shadow-xs">
        <div class="text-center space-y-3">
            <div class="w-12 h-12 mx-auto rounded-full bg-stone-100 flex items-center justify-center text-stone-800">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <span class="text-[10px] tracking-[0.3em] uppercase text-stone-400 font-semibold block">{{ __('Account Recovery') }}</span>
            <h1 class="font-serif text-3xl text-stone-950 font-normal">{{ __('Forgot Password') }}</h1>
            <p class="text-xs text-stone-500 font-light leading-relaxed">
                {{ __('Enter your registered Gmail address. We will dispatch a 6-digit recovery code directly to your inbox.') }}
            </p>
        </div>

        <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-[11px] uppercase tracking-wider font-semibold text-stone-700 mb-1">{{ __('Gmail Address') }}</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="your.name@gmail.com"
                       class="w-full bg-white border border-stone-300 p-2.5 text-xs text-stone-900 focus:ring-stone-900 focus:border-stone-900 rounded-none @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="text-red-600 text-[11px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full bg-stone-950 text-white py-3.5 text-xs uppercase tracking-[0.2em] font-bold hover:bg-stone-800 transition-colors">
                {{ __('Send Recovery Code') }} &rarr;
            </button>
        </form>

        <div class="border-t border-stone-200 pt-6 text-center text-xs text-stone-500">
            <a href="{{ route('login') }}" class="font-bold text-stone-950 uppercase tracking-widest hover:underline inline-flex items-center space-x-1 space-x-reverse">
                <span>&larr;</span>
                <span>{{ __('Return to Sign In') }}</span>
            </a>
        </div>
    </div>
</div>
@endsection

