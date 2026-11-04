@extends('layouts.storefront', ['title' => __('Sign In') . ' • Minimalist Atelier'])

@section('content')
<div class="max-w-md mx-auto px-4 sm:px-6 py-16 sm:py-24">
    <div class="bg-white border border-stone-200 p-8 sm:p-10 space-y-8 shadow-xs">
        <div class="text-center space-y-2">
            <span class="text-[10px] tracking-[0.3em] uppercase text-stone-400 font-semibold block">{{ __('Client Portal') }}</span>
            <h1 class="font-serif text-3xl text-stone-950 font-normal">{{ __('Sign In') }}</h1>
            <p class="text-xs text-stone-500 font-light">{{ __('Access your private bag, orders, and exclusive drops.') }}</p>
        </div>

        <!-- Google OAuth 2.0 Button -->
        <div>
            <a href="{{ route('auth.google') }}"
               class="w-full flex items-center justify-center space-x-3 rtl:space-x-reverse bg-stone-50 hover:bg-stone-100 border border-stone-300 text-stone-800 py-3 text-xs uppercase tracking-wider font-semibold transition-colors">
                <svg class="w-4 h-4" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                </svg>
                <span>{{ __('Continue with Google') }}</span>
            </a>
            <div class="relative flex py-5 items-center">
                <div class="grow border-t border-stone-200"></div>
                <span class="shrink mx-4 text-stone-400 text-[10px] uppercase tracking-widest">{{ __('or standard sign in') }}</span>
                <div class="grow border-t border-stone-200"></div>
            </div>
        </div>

        <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-[11px] uppercase tracking-wider font-semibold text-stone-700 mb-1">{{ __('Gmail Address') }}</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full bg-white border border-stone-300 p-2.5 text-xs text-stone-900 focus:ring-stone-900 focus:border-stone-900 rounded-none @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="text-red-600 text-[11px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-[11px] uppercase tracking-wider font-semibold text-stone-700">{{ __('Password') }}</label>
                    <a href="{{ route('password.request') }}" class="text-[10px] text-stone-400 hover:text-stone-900 uppercase tracking-wider">{{ __('Forgot?') }}</a>
                </div>
                <input type="password" name="password" required
                       class="w-full bg-white border border-stone-300 p-2.5 text-xs text-stone-900 focus:ring-stone-900 focus:border-stone-900 rounded-none">
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="remember" id="remember" class="text-stone-950 focus:ring-stone-950">
                <label for="remember" class="mx-2 block text-xs text-stone-600">{{ __('Remember this terminal') }}</label>
            </div>

            <button type="submit"
                    class="w-full bg-stone-950 text-white py-3.5 text-xs uppercase tracking-[0.2em] font-bold hover:bg-stone-800 transition-colors">
                {{ __('Sign In') }} &rarr;
            </button>
        </form>

        <div class="border-t border-stone-200 pt-6 text-center text-xs text-stone-500 space-y-2">
            <p>{{ __('New to Minimalist Atelier?') }}</p>
            <a href="{{ route('register') }}" class="font-bold text-stone-950 uppercase tracking-widest hover:underline block">
                {{ __('Create An Account') }}
            </a>
            <div class="text-[11px] text-stone-400 pt-2 font-mono">
                {{ __('Demo Account') }}: <strong>customer@gmail.com</strong> / <strong>Password123!</strong>
            </div>
        </div>
    </div>
</div>
@endsection
