<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? (setting('site_name', 'Minimalist Atelier') . ' • ' . setting('site_tagline', 'Luxury Ready-To-Wear')) }}</title>

    @if(setting('site_favicon'))
        <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . setting('site_favicon')) }}">
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-taupe-50 text-olive-950 font-sans antialiased flex flex-col selection:bg-olive-700 selection:text-white {{ app()->getLocale() === 'ar' ? 'font-sans' : '' }}"
    x-data="{
          mobileNav: false,
          searchOpen: false,
          bagCount: {{ \App\Models\CartItem::when(Auth::check(), fn($q) => $q->where('user_id', Auth::id()))->when(!Auth::check(), fn($q) => $q->where('session_id', session()->getId()))->sum('quantity') }}
      }">

    <!-- Sticky Top Navigation Wrapper (Announcement Bar + Main Header Fixed on Scroll) -->
    <div class="sticky top-0 z-40 w-full shadow-xs bg-taupe-50">
        <!-- Announcement Bar & Language Switcher -->
        @if(setting('announcement_enabled', true))
        <aside aria-label="Announcement" class="bg-olive-950 text-taupe-200 text-[10px] sm:text-[11px] uppercase tracking-wider py-1.5 px-3 sm:px-4 border-b border-olive-900">
            <div class="max-w-7xl mx-auto flex items-center justify-between gap-2">
                <div class="hidden md:block text-taupe-400 text-[10px] shrink-0">
                    {{ setting('site_name', 'Minimalist Atelier') }} • {{ app()->getLocale() === 'ar' ? 'مصر' : 'Egypt' }}
                </div>
                <div class="text-center font-medium grow truncate px-1">
                    <a href="{{ setting('announcement_link', '/shop') }}" class="hover:underline">
                        {{ setting('announcement_text', __('Complimentary express courier delivery on orders over 1,000 EGP • Use code WELCOME10')) }}
                    </a>
                </div>
                <!-- Language Switcher -->
                <div class="shrink-0">
                    @if(app()->getLocale() === 'ar')
                    <a href="{{ route('language.switch', 'en') }}" class="inline-flex items-center gap-1 bg-olive-900 hover:bg-olive-800 text-taupe-100 px-2 py-0.5 text-[9px] sm:text-[10px] font-bold border border-olive-700 transition-colors" title="Switch to English">
                        <span>🇬🇧</span>
                        <span>EN</span>
                    </a>
                    @else
                    <a href="{{ route('language.switch', 'ar') }}" class="inline-flex items-center gap-1 bg-olive-900 hover:bg-olive-800 text-taupe-100 px-2 py-0.5 text-[9px] sm:text-[10px] font-bold border border-olive-700 transition-colors" title="التحويل للغة العربية">
                        <span>🇪🇬</span>
                        <span>عربي</span>
                    </a>
                    @endif
                </div>
            </div>
        </aside>
        @endif

        <!-- Navigation Header -->
        <header class="bg-taupe-50/95 backdrop-blur-md border-b border-taupe-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16 sm:h-20">
                    <!-- Mobile Menu Button -->
                    <div class="flex items-center lg:hidden">
                        <button type="button" @click="mobileNav = true" class="p-2 -m-2 text-olive-900 hover:text-olive-700 focus:outline-hidden" aria-label="Open navigation menu">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>

                    <!-- Desktop Navigation Links -->
                    <nav class="hidden lg:flex items-center space-x-8 space-x-reverse text-[13px] tracking-[0.1em] uppercase font-semibold text-olive-900/80">
                        <a href="{{ route('shop') }}" class="hover:text-olive-950 transition-colors {{ request()->routeIs('shop') && !request('category') ? 'text-olive-950 font-bold border-b-2 border-olive-700 pb-1' : '' }}">{{ __('The Collection') }}</a>
                        <a href="{{ route('shop', ['category' => 'men']) }}" class="hover:text-olive-950 transition-colors {{ request('category') === 'men' ? 'text-olive-950 font-bold border-b-2 border-olive-700 pb-1' : '' }}">{{ __('Men') }}</a>
                        <a href="{{ route('shop', ['category' => 'women']) }}" class="hover:text-olive-950 transition-colors {{ request('category') === 'women' ? 'text-olive-950 font-bold border-b-2 border-olive-700 pb-1' : '' }}">{{ __('Women') }}</a>
                        <a href="{{ route('shop', ['category' => 'essentials']) }}" class="hover:text-olive-950 transition-colors {{ request('category') === 'essentials' ? 'text-olive-950 font-bold border-b-2 border-olive-700 pb-1' : '' }}">{{ __('Essentials') }}</a>
                    </nav>

                    <!-- Brand Logo -->
                    <div class="flex-1 lg:flex-initial text-center lg:text-left">
                        <a href="{{ route('home') }}" class="inline-block group py-1">
                            @if(setting('site_logo'))
                                <img src="{{ asset('storage/' . setting('site_logo')) }}" alt="{{ setting('site_name', 'ATELIER') }}" class="h-8 sm:h-11 mx-auto object-contain">
                            @else
                                <span class="font-serif text-xl sm:text-3xl tracking-[0.2em] sm:tracking-[0.25em] font-medium text-olive-950 uppercase group-hover:text-olive-700 transition-colors">
                                    {{ setting('site_name', 'ATELIER') }}
                                </span>
                                <span class="block text-[8px] sm:text-[9px] tracking-[0.3em] text-taupe-700 uppercase -mt-0.5 sm:-mt-1 font-sans">
                                    {{ setting('site_tagline', app()->getLocale() === 'ar' ? 'أتيليه مينيماليست' : 'Minimalist Edition') }}
                                </span>
                            @endif
                        </a>
                    </div>

                    <!-- Right Utility Icons -->
                    <div class="flex items-center space-x-3 sm:space-x-6 space-x-reverse">
                        <!-- Search Button -->
                        <button type="button" @click="searchOpen = !searchOpen" class="text-olive-900 hover:text-olive-700 p-1.5" aria-label="{{ __('Search') }}">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-4.35-4.35m1.35-5.65a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>

                        <!-- Language Switcher in Header (Desktop) -->
                        <div class="hidden sm:block">
                            @if(app()->getLocale() === 'ar')
                            <a href="{{ route('language.switch', 'en') }}" class="text-xs font-semibold uppercase text-olive-800 hover:text-olive-950 border border-taupe-300 px-2 py-1 tracking-wider">
                                EN
                            </a>
                            @else
                            <a href="{{ route('language.switch', 'ar') }}" class="text-xs font-semibold text-olive-800 hover:text-olive-950 border border-taupe-300 px-2 py-1 font-sans">
                                عربي
                            </a>
                            @endif
                        </div>

                        <!-- Account / Auth (Desktop) -->
                        <div class="relative hidden sm:block" x-data="{ open: false }">
                            @auth
                            <button @click="open = !open" @click.outside="open = false" class="flex items-center space-x-2 space-x-reverse text-olive-900 hover:text-olive-700 text-xs tracking-wider uppercase font-medium">
                                <span class="hidden md:inline">{{ Str::limit(Auth::user()->name, 12) }}</span>
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </button>
                            <div x-show="open" x-transition class="absolute {{ app()->getLocale() === 'ar' ? 'left-0' : 'right-0' }} mt-3 w-56 bg-white rounded-none shadow-xl border border-taupe-200 py-2 z-50 text-xs tracking-wider uppercase">
                                <div class="px-4 py-2 border-b border-taupe-100 text-taupe-700 font-sans normal-case text-xs">
                                    {{ __('Signed in as') }}<br><strong class="text-olive-950">{{ Auth::user()->email }}</strong>
                                </div>
                                @if(Auth::user()->isAdmin())
                                <a href="/admin" class="block px-4 py-2.5 text-olive-700 hover:bg-taupe-100 font-bold">{{ __('Admin Panel') }}</a>
                                @endif
                                <a href="{{ route('account.orders') }}" class="block px-4 py-2.5 text-olive-900 hover:bg-taupe-100">{{ __('Orders & History') }}</a>
                                <form method="POST" action="{{ route('logout') }}" class="border-t border-taupe-100 mt-1">
                                    @csrf
                                    <button type="submit" class="w-full text-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} px-4 py-2.5 text-olive-800 hover:bg-taupe-100">{{ __('Sign Out') }}</button>
                                </form>
                            </div>
                            @else
                            <a href="{{ route('login') }}" class="text-olive-900 hover:text-olive-700 p-1" title="{{ __('Sign In') }}">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </a>
                            @endauth
                        </div>

                        <!-- Shopping Bag -->
                        <a href="{{ route('cart.index') }}" class="relative text-olive-900 hover:text-olive-700 p-1.5 group flex items-center" aria-label="{{ __('Shopping Bag') }}">
                            <svg class="w-6 h-6 transition-transform group-hover:scale-105" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            <span x-show="bagCount > 0" x-text="bagCount" class="absolute -top-0.5 {{ app()->getLocale() === 'ar' ? '-left-1' : '-right-1' }} bg-olive-700 text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center font-bold"></span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Search Drawer / Bar -->
            <div x-cloak x-show="searchOpen" x-transition.opacity class="border-t border-taupe-200 bg-white px-4 py-3 sm:py-4 sm:px-6 shadow-md">
                <div class="max-w-3xl mx-auto">
                    <form action="{{ route('shop') }}" method="GET" class="relative flex items-center">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Search garments, textures, or SKU (e.g. Linen, Chino, Silk)...') }}"
                            class="w-full bg-taupe-100 border-none px-4 py-2.5 sm:py-3 text-xs sm:text-sm text-olive-950 placeholder-taupe-600 focus:ring-2 focus:ring-olive-700 rounded-none">
                        <button type="submit" class="absolute {{ app()->getLocale() === 'ar' ? 'left-3' : 'right-3' }} top-2 sm:top-3 text-olive-700 hover:text-olive-950 text-xs uppercase tracking-widest font-semibold">
                            {{ __('Search') }}
                        </button>
                    </form>
                </div>
            </div>
        </header>
    </div>

    <!-- Mobile Off-Canvas Drawer Navigation -->
    <div x-cloak x-show="mobileNav" class="relative z-50 lg:hidden" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div x-show="mobileNav"
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="mobileNav = false"
             class="fixed inset-0 bg-olive-950/70 backdrop-blur-xs"></div>

        <!-- Full Height Slide-over Drawer Panel -->
        <div x-show="mobileNav"
             x-transition:enter="transition ease-in-out duration-300 transform"
             x-transition:enter-start="{{ app()->getLocale() === 'ar' ? 'translate-x-full' : '-translate-x-full' }}"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in-out duration-200 transform"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="{{ app()->getLocale() === 'ar' ? 'translate-x-full' : '-translate-x-full' }}"
             class="fixed inset-y-0 {{ app()->getLocale() === 'ar' ? 'right-0' : 'left-0' }} z-50 w-[85%] max-w-xs bg-taupe-50 shadow-2xl p-6 flex flex-col justify-between h-full overflow-y-auto">

            <div>
                <!-- Drawer Header -->
                <div class="flex items-start justify-between gap-4 pb-5 border-b border-taupe-200">
                    <div class="min-w-0 flex-1">
                        <span class="font-serif text-lg tracking-[0.2em] font-medium text-olive-950 uppercase block truncate">
                            {{ setting('site_name', 'ATELIER') }}
                        </span>
                        <span class="text-[9px] tracking-[0.25em] text-taupe-700 uppercase block truncate">
                            {{ setting('site_tagline', 'Minimalist Edition') }}
                        </span>
                    </div>
                    <button type="button" @click="mobileNav = false" class="p-2 -m-2 text-taupe-600 hover:text-olive-950 shrink-0" aria-label="Close menu">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Navigation Links -->
                <nav class="py-5 space-y-1 text-xs uppercase tracking-[0.15em] font-medium">
                    <a href="{{ route('shop') }}" @click="mobileNav = false"
                       class="flex items-center justify-between py-3 text-olive-950 border-b border-taupe-200/60 {{ request()->routeIs('shop') && !request('category') ? 'font-bold text-olive-700' : '' }}">
                        <span>{{ __('The Collection') }}</span>
                        <span class="text-taupe-400">→</span>
                    </a>
                    <a href="{{ route('shop', ['category' => 'men']) }}" @click="mobileNav = false"
                       class="flex items-center justify-between py-3 text-olive-900 hover:text-olive-700 border-b border-taupe-200/60 {{ request('category') === 'men' ? 'font-bold text-olive-700' : '' }}">
                        <span>{{ __('Men') }}</span>
                        <span class="text-taupe-400">→</span>
                    </a>
                    <a href="{{ route('shop', ['category' => 'women']) }}" @click="mobileNav = false"
                       class="flex items-center justify-between py-3 text-olive-900 hover:text-olive-700 border-b border-taupe-200/60 {{ request('category') === 'women' ? 'font-bold text-olive-700' : '' }}">
                        <span>{{ __('Women') }}</span>
                        <span class="text-taupe-400">→</span>
                    </a>
                    <a href="{{ route('shop', ['category' => 'essentials']) }}" @click="mobileNav = false"
                       class="flex items-center justify-between py-3 text-olive-900 hover:text-olive-700 border-b border-taupe-200/60 {{ request('category') === 'essentials' ? 'font-bold text-olive-700' : '' }}">
                        <span>{{ __('Essentials') }}</span>
                        <span class="text-taupe-400">→</span>
                    </a>
                </nav>

                <!-- Client Account Links -->
                <div class="pt-2 pb-6 space-y-2 text-xs uppercase tracking-wider">
                    <span class="text-[10px] tracking-widest text-taupe-600 font-bold block mb-2">{{ __('Client Account') }}</span>
                    @auth
                        <div class="bg-taupe-100 p-3 mb-2">
                            <span class="text-taupe-700 text-[10px] block font-sans lowercase">{{ Auth::user()->email }}</span>
                            <span class="font-bold text-olive-950 block mt-0.5">{{ Auth::user()->name }}</span>
                        </div>
                        @if(Auth::user()->isAdmin())
                            <a href="/admin" class="flex items-center gap-2 py-2 text-olive-700 font-bold">
                                <span>⚙️</span>
                                <span>{{ __('Admin Panel') }}</span>
                            </a>
                        @endif
                        <a href="{{ route('account.orders') }}" @click="mobileNav = false" class="flex items-center gap-2 py-2 text-olive-900 hover:text-olive-700">
                            <span>📦</span>
                            <span>{{ __('Orders & History') }}</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="pt-2">
                            @csrf
                            <button type="submit" class="text-taupe-600 hover:text-red-700 text-xs underline">
                                {{ __('Sign Out') }}
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block w-full text-center bg-olive-700 hover:bg-olive-800 text-white py-3 text-xs uppercase tracking-widest font-bold transition-colors">
                            {{ __('Sign In') }}
                        </a>
                        <a href="{{ route('register') }}" class="block w-full text-center border border-taupe-400 text-olive-900 hover:border-olive-700 py-2.5 text-xs uppercase tracking-widest font-medium mt-2 transition-colors">
                            {{ __('Create Account') }}
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Drawer Footer with Language switch & contact -->
            <div class="pt-5 border-t border-taupe-200 text-xs">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-taupe-600">{{ app()->getLocale() === 'ar' ? 'اللغة' : 'Language' }}:</span>
                    @if(app()->getLocale() === 'ar')
                        <a href="{{ route('language.switch', 'en') }}" class="font-bold text-olive-900 border border-taupe-300 px-3 py-1">
                            English (🇬🇧)
                        </a>
                    @else
                        <a href="{{ route('language.switch', 'ar') }}" class="font-bold text-olive-900 border border-taupe-300 px-3 py-1 font-sans">
                            العربية (🇪🇬)
                        </a>
                    @endif
                </div>
                @if(setting('contact_phone'))
                    <div class="text-[11px] text-taupe-600">
                        <span>{{ __('Concierge') }}:</span>
                        <a href="tel:{{ setting('contact_phone') }}" class="text-olive-900 font-semibold mx-1">{{ setting('contact_phone') }}</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Global Toast / Alerts -->
    <main class="flex-1">
        @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-stone-900 text-stone-100 px-5 py-3 text-xs tracking-wider uppercase flex items-center justify-between border-{{ app()->getLocale() === 'ar' ? 'r' : 'l' }}-4 border-stone-400">
                <div class="flex items-center space-x-3 space-x-reverse">
                    <svg class="w-4 h-4 text-stone-300" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ __(session('success')) }}</span>
                </div>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-950 text-red-100 px-5 py-3 text-xs tracking-wider uppercase flex items-center justify-between border-{{ app()->getLocale() === 'ar' ? 'r' : 'l' }}-4 border-red-500">
                <div class="flex items-center space-x-3 space-x-reverse">
                    <svg class="w-4 h-4 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ __(session('error')) }}</span>
                </div>
            </div>
        </div>
        @endif

        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-olive-950 text-taupe-300 text-xs border-t border-olive-900 mt-16 sm:mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 lg:gap-12">
                <div class="space-y-4 md:col-span-1">
                    @if(setting('site_logo'))
                        <img src="{{ asset('storage/' . setting('site_logo')) }}" alt="{{ setting('site_name', 'ATELIER') }}" class="h-8 object-contain brightness-0 invert">
                    @else
                        <span class="font-serif text-2xl tracking-[0.2em] font-medium text-taupe-100 uppercase block">
                            {{ setting('site_name', 'ATELIER') }}
                        </span>
                    @endif
                    <p class="text-taupe-400 text-xs leading-relaxed font-light">
                        {{ setting('site_tagline', app()->getLocale() === 'ar' ? 'دار أزياء معاصرة تصنع قطعاً محدودة من أجود الخامات الطبيعية كالكتان الإيطالي النقي والكشمير الفاخر لتمنحك أناقة دائمة.' : 'Crafting enduring minimalist silhouettes through architectural draping, sustainable European flax, and uncompromised craftsmanship.') }}
                    </p>
                    <div class="text-[11px] text-taupe-400 space-y-1.5 pt-2">
                        @if(setting('contact_phone'))
                            <div class="flex items-center gap-2">
                                <span>📞</span>
                                <a href="tel:{{ setting('contact_phone') }}" class="hover:text-white transition">{{ setting('contact_phone') }}</a>
                            </div>
                        @endif
                        @if(setting('contact_email'))
                            <div class="flex items-center gap-2">
                                <span>✉️</span>
                                <a href="mailto:{{ setting('contact_email') }}" class="hover:text-white transition">{{ setting('contact_email') }}</a>
                            </div>
                        @endif
                        @if(setting('contact_address'))
                            <div class="flex items-center gap-2">
                                <span>📍</span>
                                <span>{{ setting('contact_address') }}</span>
                            </div>
                        @endif
                        @if(setting('working_hours'))
                            <div class="flex items-center gap-2 text-taupe-500">
                                <span>🕒</span>
                                <span>{{ setting('working_hours') }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="flex items-center gap-3 pt-2 text-[11px]">
                        @if(setting('instagram_url'))
                            <a href="{{ setting('instagram_url') }}" target="_blank" class="text-taupe-400 hover:text-white transition">Instagram</a>
                        @endif
                        @if(setting('facebook_url'))
                            <span class="text-taupe-600">•</span>
                            <a href="{{ setting('facebook_url') }}" target="_blank" class="text-taupe-400 hover:text-white transition">Facebook</a>
                        @endif
                        @if(setting('tiktok_url'))
                            <span class="text-taupe-600">•</span>
                            <a href="{{ setting('tiktok_url') }}" target="_blank" class="text-taupe-400 hover:text-white transition">TikTok</a>
                        @endif
                    </div>
                </div>
                <div>
                    <h4 class="text-taupe-100 text-[11px] uppercase tracking-[0.2em] font-semibold mb-4">{{ __('The Collection') }}</h4>
                    <ul class="space-y-2.5 tracking-wider text-[11px] uppercase">
                        <li><a href="{{ route('shop', ['category' => 'men']) }}" class="hover:text-white transition-colors">{{ __('Men') }}</a></li>
                        <li><a href="{{ route('shop', ['category' => 'women']) }}" class="hover:text-white transition-colors">{{ __('Women') }}</a></li>
                        <li><a href="{{ route('shop', ['category' => 'essentials']) }}" class="hover:text-white transition-colors">{{ __('Essentials') }}</a></li>
                        <li><a href="{{ route('shop') }}" class="hover:text-white transition-colors">{{ __('Newest Releases') }}</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-taupe-100 text-[11px] uppercase tracking-[0.2em] font-semibold mb-4">{{ app()->getLocale() === 'ar' ? 'خدمة العملاء والعناية' : 'Concierge & Care' }}</h4>
                    <ul class="space-y-2.5 tracking-wider text-[11px] uppercase">
                        <li><a href="#" class="hover:text-white transition-colors">{{ app()->getLocale() === 'ar' ? 'طرق العناية بالأقمشة' : 'Garment Fabric Care' }}</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">{{ app()->getLocale() === 'ar' ? 'سياسة الشحن والاسترجاع' : 'Courier & Shipping Policy' }}</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">{{ app()->getLocale() === 'ar' ? 'دليل المقاسات' : 'Bespoke Fitting Guide' }}</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">{{ app()->getLocale() === 'ar' ? 'تواصل معنا' : 'Contact Concierge' }}</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-taupe-100 text-[11px] uppercase tracking-[0.2em] font-semibold mb-4">{{ app()->getLocale() === 'ar' ? 'نشرة الأتيليه البريدية' : 'Atelier Dispatch' }}</h4>
                    <p class="text-taupe-400 text-xs mb-3 font-light">{{ app()->getLocale() === 'ar' ? 'اشترك لتصلك دعوات حصرية لأحدث الإصدارات المحدودة والعروض الخاصة.' : 'Receive private invitations to seasonal releases and limited fabric editions.' }}</p>
                    <form onsubmit="event.preventDefault(); alert('{{ app()->getLocale() === 'ar' ? 'تم الاشتراك بنجاح في نشرة الأتيليه الخاصة.' : 'Subscribed to private atelier release dispatch.' }}');" class="space-y-2">
                        <input type="email" placeholder="your.name@gmail.com" required
                            class="w-full bg-olive-900 border border-olive-800 px-3.5 py-2.5 text-xs text-taupe-100 placeholder-taupe-500 focus:outline-hidden focus:border-taupe-400 text-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}">
                        <button type="submit" class="w-full bg-taupe-300 text-olive-950 px-4 py-2.5 text-[11px] uppercase tracking-[0.2em] font-bold hover:bg-taupe-100 transition-colors">
                            {{ app()->getLocale() === 'ar' ? 'اشترك الآن' : 'Subscribe' }}
                        </button>
                    </form>
                </div>
            </div>

            <div class="border-t border-olive-900 mt-14 pt-8 flex flex-col md:flex-row items-center justify-between text-[11px] tracking-wider uppercase text-taupe-500 space-y-4 md:space-y-0">
                <div>
                    {{ setting('footer_copyright', 'جميع الحقوق محفوظة © ' . setting('site_name', 'Minimalist Atelier') . ' ' . date('Y')) }}
                </div>
                <div class="flex space-x-6 space-x-reverse">
                    <span class="text-taupe-400">القاهرة • لندن • ميلانو</span>
                    <span>Sanctum v4 API Enabled</span>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>