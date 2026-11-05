@extends('layouts.storefront')

@section('content')
<!-- Hero Section -->
<section class="relative bg-olive-950 text-white min-h-[60vh] sm:min-h-[85vh] flex items-center overflow-hidden">
    <div class="absolute inset-0 z-0 opacity-40">
        <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=2000&q=85"
             alt="Luxury Fashion Editorial"
             class="w-full h-full object-cover object-center filter grayscale contrast-125">
    </div>
    <div class="absolute inset-0 bg-gradient-to-t from-olive-950 via-olive-950/45 to-transparent z-1"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-32 lg:py-48 text-center sm:text-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}">
        <div class="max-w-2xl space-y-3.5 sm:space-y-6">
            <span class="inline-block text-[10px] sm:text-[11px] tracking-[0.2em] uppercase text-taupe-300 font-semibold border-b border-taupe-500 pb-1">
                {{ app()->getLocale() === 'ar' ? 'إصدارات الخريف والشتاء الحصرية' : 'Autumn / Winter Atelier Release' }}
            </span>
            <h1 class="font-serif text-2xl sm:text-6xl lg:text-7xl tracking-tight leading-[1.2] font-normal text-taupe-50">
                {{ __('Architectural drape.') }} <br class="hidden sm:inline">
                <span class="italic font-light text-taupe-300">{{ __('Timeless restraint.') }}</span>
            </h1>
            <p class="text-taupe-200 text-xs sm:text-base leading-relaxed font-light max-w-lg mx-auto sm:mx-0">
                {{ __('Crafted in limited numbers with pure Italian linen, double-faced cashmere, and compact Japanese long-staple cottons.') }}
            </p>
            <div class="pt-2 sm:pt-4 flex flex-col sm:flex-row items-center gap-2.5 sm:gap-4">
                <a href="{{ route('shop') }}"
                   class="w-full sm:w-auto inline-block bg-olive-700 hover:bg-olive-800 text-white px-6 sm:px-8 py-3 sm:py-4 text-xs uppercase tracking-[0.2em] font-bold transition-colors text-center shadow-md">
                    {{ __('Discover The Collection') }}
                </a>
                <a href="{{ route('shop', ['category' => 'essentials']) }}"
                   class="w-full sm:w-auto inline-block border border-taupe-400 text-taupe-100 hover:text-white px-6 sm:px-8 py-3 sm:py-4 text-xs uppercase tracking-[0.2em] font-medium hover:bg-white/10 transition-colors text-center">
                    {{ __('The Essentials') }}
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Category Curations (Sleek 3-Column on Mobile & Desktop) -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-20 lg:py-28">
    <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between mb-6 sm:mb-12 border-b border-taupe-200 pb-3 sm:pb-6">
        <div>
            <span class="text-[10px] sm:text-[11px] tracking-[0.2em] uppercase text-taupe-700 block mb-1 font-semibold">{{ __('Departments') }}</span>
            <h2 class="font-serif text-xl sm:text-4xl text-olive-950 font-normal">{{ __('Curated Silhouettes') }}</h2>
        </div>
        <a href="{{ route('shop') }}" class="text-[11px] tracking-[0.2em] uppercase font-semibold text-olive-900 hover:text-olive-700 transition-colors mt-2 sm:mt-0 flex items-center group">
            {{ __('Browse Full Catalog') }}
            <svg class="w-4 h-4 mx-1 transition-transform group-hover:translate-x-1 {{ app()->getLocale() === 'ar' ? 'rotate-180' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
            </svg>
        </a>
    </div>

    <!-- 3 columns side by side so all categories are visible without endless vertical scrolling -->
    <div class="grid grid-cols-3 gap-2 sm:gap-8">
        @foreach($categories as $category)
            <a href="{{ route('shop', ['category' => $category->slug]) }}" class="group block relative overflow-hidden bg-taupe-200 aspect-3/4 border border-taupe-200">
                <img src="{{ $category->image ?? 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=800&q=80' }}"
                     alt="{{ $category->name }}"
                     class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105 filter grayscale contrast-110">
                <div class="absolute inset-0 bg-gradient-to-t from-olive-950/85 via-olive-950/30 to-transparent"></div>
                <div class="absolute bottom-0 inset-x-0 p-2 sm:p-8 text-white space-y-0.5 sm:space-y-2 text-center sm:text-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}">
                    <span class="text-[8px] sm:text-[10px] tracking-[0.2em] uppercase text-taupe-300 font-medium hidden sm:block">{{ __('Department') }}</span>
                    <h3 class="font-serif text-xs sm:text-2xl font-normal tracking-wide text-taupe-50">{{ __($category->name) }}</h3>
                    <p class="text-xs text-taupe-200 font-light line-clamp-2 hidden sm:block">{{ __($category->description) }}</p>
                    <span class="inline-block text-[9px] sm:text-[11px] tracking-wider uppercase font-medium pt-0.5 sm:pt-2 border-b border-taupe-300 text-taupe-100">
                        {{ __('Explore') }} &larr;
                    </span>
                </div>
            </a>
        @endforeach
    </div>
</section>

<!-- Featured Garments Grid -->
<section class="bg-white py-12 sm:py-20 lg:py-28 border-y border-taupe-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-xl mx-auto mb-10 sm:mb-16 space-y-2 sm:space-y-3">
            <span class="text-[10px] sm:text-[11px] tracking-[0.3em] uppercase text-taupe-700 font-semibold">{{ __('Spotlight Edit') }}</span>
            <h2 class="font-serif text-2xl sm:text-5xl text-olive-950 font-normal">{{ __('Signature Essentials') }}</h2>
            <p class="text-taupe-800 text-xs sm:text-sm font-light">{{ __('Engineered for timeless versatility across seasonal transitions.') }}</p>
        </div>

        <!-- 2 Columns on Mobile, 4 on Desktop -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6 gap-y-6 sm:gap-y-12">
            @foreach($featuredProducts as $item)
                <div class="group relative flex flex-col">
                    <!-- Image Card -->
                    <a href="{{ route('product.show', $item->slug) }}" class="relative bg-taupe-100 aspect-3/4 overflow-hidden mb-3 sm:mb-4 block border border-taupe-200">
                        <img src="{{ $item->primary_image_url ?? $item->images->first()?->url ?? 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=800&q=80' }}"
                             alt="{{ $item->name }}"
                             class="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-105">

                        @if($item->discount_percentage)
                            <span class="absolute top-2 sm:top-3 {{ app()->getLocale() === 'ar' ? 'right-2 sm:right-3' : 'left-2 sm:left-3' }} bg-olive-700 text-white text-[9px] sm:text-[10px] uppercase tracking-wider font-bold px-1.5 sm:px-2 py-0.5 sm:py-1">
                                -{{ $item->discount_percentage }}%
                            </span>
                        @endif

                        <!-- Hover Quick Action (Desktop) -->
                        <div class="hidden sm:block absolute inset-x-0 bottom-0 p-3 bg-gradient-to-t from-olive-950/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                            <span class="block w-full bg-taupe-50 text-olive-950 text-[11px] uppercase tracking-[0.15em] font-bold py-2.5 text-center hover:bg-white transition-colors">
                                {{ __('View Garment') }}
                            </span>
                        </div>
                    </a>

                    <!-- Details -->
                    <div class="space-y-1 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[9px] sm:text-[10px] tracking-[0.2em] uppercase text-taupe-600 block font-semibold">
                                {{ __($item->category?->name ?? 'Luxury') }}
                            </span>
                            <h3 class="text-xs sm:text-sm font-medium text-olive-950 group-hover:text-olive-700 transition-colors line-clamp-2">
                                <a href="{{ route('product.show', $item->slug) }}">{{ $item->name }}</a>
                            </h3>
                        </div>
                        <div class="pt-1">
                            <div class="flex items-center gap-1.5 sm:gap-2">
                                <span class="text-xs sm:text-sm font-bold text-olive-950">@currency($item->price)</span>
                                @if($item->compare_at_price)
                                    <span class="text-[10px] sm:text-xs text-taupe-600 line-through">@currency($item->compare_at_price)</span>
                                @endif
                            </div>

                            <!-- Available sizes preview -->
                            <div class="flex items-center gap-1 pt-1.5 overflow-x-auto">
                                @foreach($item->variants->pluck('size')->unique()->take(3) as $s)
                                    <span class="text-[8px] sm:text-[9px] uppercase tracking-wider border border-taupe-300 px-1 py-0.5 text-taupe-700 shrink-0">{{ $s }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-10 sm:mt-16">
            <a href="{{ route('shop') }}"
               class="inline-block bg-olive-700 hover:bg-olive-800 text-white px-8 sm:px-10 py-3.5 sm:py-4 text-xs uppercase tracking-[0.2em] font-bold transition-colors shadow-md">
                {{ __('Explore All') }} {{ \App\Models\Product::active()->count() }} {{ __('Garments') }}
            </a>
        </div>
    </div>
</section>

<!-- Brand Atelier Ethos -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-20 lg:py-28">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-12 text-center">
        <div class="space-y-2.5 sm:space-y-3 px-4">
            <div class="w-10 h-10 sm:w-12 sm:h-12 mx-auto rounded-full bg-taupe-200 flex items-center justify-center text-olive-800">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <h4 class="font-serif text-base sm:text-lg text-olive-950 font-normal">{{ __('Pure Traceable Fabrics') }}</h4>
            <p class="text-taupe-700 text-xs leading-relaxed font-light">
                {{ __('Grown with rainwater across Normandy and Northern Italy, free from synthetic micro-plastics.') }}
            </p>
        </div>
        <div class="space-y-2.5 sm:space-y-3 px-4">
            <div class="w-10 h-10 sm:w-12 sm:h-12 mx-auto rounded-full bg-taupe-200 flex items-center justify-center text-olive-800">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
            </div>
            <h4 class="font-serif text-base sm:text-lg text-olive-950 font-normal">{{ __('Express Egyptian Courier') }}</h4>
            <p class="text-taupe-700 text-xs leading-relaxed font-light">
                {{ __('Handled directly to all Egyptian governorates with Cash on Delivery or seamless digital payment.') }}
            </p>
        </div>
        <div class="space-y-2.5 sm:space-y-3 px-4">
            <div class="w-10 h-10 sm:w-12 sm:h-12 mx-auto rounded-full bg-taupe-200 flex items-center justify-center text-olive-800">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <h4 class="font-serif text-base sm:text-lg text-olive-950 font-normal">{{ __('Guaranteed Lifetime Fits') }}</h4>
            <p class="text-taupe-700 text-xs leading-relaxed font-light">
                {{ __('Complimentary alteration concierge on all tailored trousers and cocoon wool overcoats.') }}
            </p>
        </div>
    </div>
</section>
@endsection
