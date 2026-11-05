@extends('layouts.storefront')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-16" x-data="{ mobileFilter: false }">
    <!-- Breadcrumb & Header -->
    <div class="mb-6 sm:mb-10 space-y-2">
        <div class="text-[10px] sm:text-[11px] uppercase tracking-[0.2em] text-taupe-600 space-x-2 space-x-reverse font-semibold">
            <a href="{{ route('home') }}" class="hover:text-olive-950">ATELIER</a>
            <span>/</span>
            <span class="text-olive-950 font-bold">{{ __('The Collection') }}</span>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-end justify-between border-b border-taupe-200 pb-4 sm:pb-6 gap-3 sm:gap-4">
            <div>
                <h1 class="font-serif text-2xl sm:text-4xl text-olive-950 font-normal">{{ __('Ready-To-Wear Catalog') }}</h1>
                <p class="text-taupe-700 text-xs mt-0.5 sm:mt-1">{{ __('Showing') }} {{ $products->total() }} {{ __('tailored silhouettes') }}</p>
            </div>

            <!-- Sorting & Mobile Filter Trigger Bar -->
            <div class="flex items-center justify-between sm:justify-end gap-2 sm:gap-4 w-full sm:w-auto pt-2 sm:pt-0">
                <!-- Mobile Filter Trigger Button -->
                <button type="button" @click="mobileFilter = true"
                        class="lg:hidden flex items-center justify-center gap-1.5 bg-olive-700 hover:bg-olive-800 text-white px-3.5 py-2 text-xs uppercase tracking-wider font-semibold shadow-xs">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                    </svg>
                    <span>{{ __('Filters') }}</span>
                    @if(request()->anyFilled(['category', 'size', 'color', 'min_price', 'max_price']))
                        <span class="w-2 h-2 rounded-full bg-taupe-200"></span>
                    @endif
                </button>

                <!-- Sorting Dropdown -->
                <form action="{{ route('shop') }}" method="GET" class="flex items-center gap-2 text-xs">
                    @foreach(request()->except(['sort', 'page']) as $key => $val)
                        @if(is_array($val))
                            @foreach($val as $v)
                                <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                            @endforeach
                        @else
                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endif
                    @endforeach
                    <label for="sort" class="text-taupe-700 uppercase tracking-wider text-[10px] sm:text-[11px] whitespace-nowrap hidden sm:inline font-semibold">{{ __('Sort By:') }}</label>
                    <select name="sort" id="sort" onchange="this.form.submit()"
                            class="bg-white border border-taupe-300 text-olive-950 text-xs py-2 px-2.5 sm:px-3 focus:ring-2 focus:ring-olive-700 focus:border-olive-700 rounded-none tracking-wider uppercase font-medium">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>{{ __('Newest') }}</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>{{ __('Price: Low to High') }}</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>{{ __('Price: High to Low') }}</option>
                        <option value="bestseller" {{ request('sort') == 'bestseller' ? 'selected' : '' }}>{{ __('Bestsellers') }}</option>
                    </select>
                </form>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 lg:gap-12">
        <!-- Desktop Filter Sidebar -->
        <aside class="hidden lg:block col-span-1 space-y-8 bg-transparent">
            <form action="{{ route('shop') }}" method="GET" class="space-y-8">
                @if(request('sort'))
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif

                <!-- Department / Category -->
                <div>
                    <h3 class="text-xs uppercase tracking-[0.2em] font-bold text-olive-950 mb-4 border-b border-taupe-200 pb-2">
                        {{ __('Department') }}
                    </h3>
                    <div class="space-y-2 text-xs">
                        <label class="flex items-center space-x-2 space-x-reverse cursor-pointer text-olive-900 hover:text-olive-700">
                            <input type="radio" name="category" value="" onchange="this.form.submit()" {{ !request('category') ? 'checked' : '' }} class="text-olive-700 focus:ring-olive-700">
                            <span>{{ __('All Departments') }}</span>
                        </label>
                        @foreach($categories as $cat)
                            <label class="flex items-center space-x-2 space-x-reverse cursor-pointer text-olive-900 hover:text-olive-700">
                                <input type="radio" name="category" value="{{ $cat->slug }}" onchange="this.form.submit()" {{ request('category') == $cat->slug ? 'checked' : '' }} class="text-olive-700 focus:ring-olive-700">
                                <span class="font-medium">{{ __($cat->name) }}</span>
                            </label>
                            @foreach($cat->children as $child)
                                <label class="flex items-center space-x-2 space-x-reverse cursor-pointer text-taupe-700 hover:text-olive-950 {{ app()->getLocale() === 'ar' ? 'pr-4' : 'pl-4' }}">
                                    <input type="radio" name="category" value="{{ $child->slug }}" onchange="this.form.submit()" {{ request('category') == $child->slug ? 'checked' : '' }} class="text-olive-700 focus:ring-olive-700">
                                    <span>{{ __($child->name) }}</span>
                                </label>
                            @endforeach
                        @endforeach
                    </div>
                </div>

                <!-- Sizes -->
                <div>
                    <h3 class="text-xs uppercase tracking-[0.2em] font-bold text-olive-950 mb-4 border-b border-taupe-200 pb-2">
                        {{ __('Tailored Size') }}
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($availableSizes as $size)
                            <label class="cursor-pointer">
                                <input type="radio" name="size" value="{{ $size }}" onchange="this.form.submit()" class="sr-only" {{ request('size') == $size ? 'checked' : '' }}>
                                <span class="inline-block text-xs uppercase px-3 py-1.5 border {{ request('size') == $size ? 'bg-olive-700 text-white border-olive-700' : 'bg-white text-olive-900 border-taupe-300 hover:border-olive-700' }}">
                                    {{ $size }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Colors -->
                <div>
                    <h3 class="text-xs uppercase tracking-[0.2em] font-bold text-olive-950 mb-4 border-b border-taupe-200 pb-2">
                        {{ __('Color Palette') }}
                    </h3>
                    <div class="space-y-1.5 text-xs">
                        @foreach($availableColors as $col)
                            <label class="flex items-center space-x-2 space-x-reverse cursor-pointer text-olive-900 hover:text-olive-700">
                                <input type="radio" name="color" value="{{ $col }}" onchange="this.form.submit()" {{ request('color') == $col ? 'checked' : '' }} class="text-olive-700 focus:ring-olive-700">
                                <span>{{ $col }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Price Range -->
                <div>
                    <h3 class="text-xs uppercase tracking-[0.2em] font-bold text-olive-950 mb-4 border-b border-taupe-200 pb-2">
                        {{ __('Price Range (EGP)') }}
                    </h3>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="{{ app()->getLocale() === 'ar' ? 'أقل سعر' : 'Min EGP' }}"
                               class="bg-white border border-taupe-300 p-2 text-xs focus:ring-2 focus:ring-olive-700 focus:border-olive-700 rounded-none">
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="{{ app()->getLocale() === 'ar' ? 'أعلى سعر' : 'Max EGP' }}"
                               class="bg-white border border-taupe-300 p-2 text-xs focus:ring-2 focus:ring-olive-700 focus:border-olive-700 rounded-none">
                    </div>
                    <button type="submit" class="mt-3 w-full bg-taupe-100 hover:bg-taupe-200 text-olive-950 py-2 text-[11px] uppercase tracking-wider font-bold border border-taupe-300 transition-colors">
                        {{ __('Apply Filter') }}
                    </button>
                </div>

                @if(request()->anyFilled(['category', 'size', 'color', 'min_price', 'max_price', 'search']))
                    <div class="pt-2">
                        <a href="{{ route('shop') }}" class="block text-center text-xs text-red-600 hover:underline uppercase tracking-wider font-semibold">
                            &times; {{ __('Clear All Filters') }}
                        </a>
                    </div>
                @endif
            </form>
        </aside>

        <!-- Mobile Filter Off-Canvas Drawer -->
        <div x-cloak x-show="mobileFilter" class="relative z-50 lg:hidden" role="dialog" aria-modal="true">
            <div x-show="mobileFilter"
                 x-transition:enter="transition-opacity ease-linear duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-linear duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="mobileFilter = false"
                 class="fixed inset-0 bg-olive-950/70 backdrop-blur-xs"></div>

            <div class="fixed inset-0 flex {{ app()->getLocale() === 'ar' ? 'justify-start' : 'justify-end' }}">
                <div x-show="mobileFilter"
                     x-transition:enter="transition ease-in-out duration-300 transform"
                     x-transition:enter-start="{{ app()->getLocale() === 'ar' ? '-translate-x-full' : 'translate-x-full' }}"
                     x-transition:enter-end="translate-x-0"
                     x-transition:leave="transition ease-in-out duration-200 transform"
                     x-transition:leave-start="translate-x-0"
                     x-transition:leave-end="{{ app()->getLocale() === 'ar' ? '-translate-x-full' : 'translate-x-full' }}"
                     class="relative w-full max-w-xs bg-taupe-50 shadow-2xl p-6 flex flex-col justify-between h-full overflow-y-auto">

                    <div>
                        <!-- Mobile Filter Header -->
                        <div class="flex items-center justify-between pb-4 border-b border-taupe-200 mb-6">
                            <h2 class="font-serif text-lg font-medium text-olive-950">{{ __('Filter Silhouettes') }}</h2>
                            <button type="button" @click="mobileFilter = false" class="p-1.5 text-taupe-700 hover:text-olive-950">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Mobile Filter Form -->
                        <form action="{{ route('shop') }}" method="GET" class="space-y-6">
                            @if(request('sort'))
                                <input type="hidden" name="sort" value="{{ request('sort') }}">
                            @endif

                            <!-- Department -->
                            <div>
                                <h3 class="text-xs uppercase tracking-[0.2em] font-bold text-olive-950 mb-3 border-b border-taupe-200 pb-1.5">
                                    {{ __('Department') }}
                                </h3>
                                <div class="space-y-2 text-xs">
                                    <label class="flex items-center gap-2 cursor-pointer text-olive-900">
                                        <input type="radio" name="category" value="" {{ !request('category') ? 'checked' : '' }} class="text-olive-700 focus:ring-olive-700">
                                        <span>{{ __('All Departments') }}</span>
                                    </label>
                                    @foreach($categories as $cat)
                                        <label class="flex items-center gap-2 cursor-pointer text-olive-900">
                                            <input type="radio" name="category" value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'checked' : '' }} class="text-olive-700 focus:ring-olive-700">
                                            <span class="font-medium">{{ __($cat->name) }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Sizes -->
                            <div>
                                <h3 class="text-xs uppercase tracking-[0.2em] font-bold text-olive-950 mb-3 border-b border-taupe-200 pb-1.5">
                                    {{ __('Tailored Size') }}
                                </h3>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($availableSizes as $size)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="size" value="{{ $size }}" class="sr-only" {{ request('size') == $size ? 'checked' : '' }}>
                                            <span class="inline-block text-xs uppercase px-3 py-1.5 border {{ request('size') == $size ? 'bg-olive-700 text-white border-olive-700' : 'bg-white text-olive-900 border-taupe-300' }}">
                                                {{ $size }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Colors -->
                            <div>
                                <h3 class="text-xs uppercase tracking-[0.2em] font-bold text-olive-950 mb-3 border-b border-taupe-200 pb-1.5">
                                    {{ __('Color Palette') }}
                                </h3>
                                <div class="space-y-1.5 text-xs">
                                    @foreach($availableColors as $col)
                                        <label class="flex items-center gap-2 cursor-pointer text-olive-900">
                                            <input type="radio" name="color" value="{{ $col }}" {{ request('color') == $col ? 'checked' : '' }} class="text-olive-700 focus:ring-olive-700">
                                            <span>{{ $col }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Price Range -->
                            <div>
                                <h3 class="text-xs uppercase tracking-[0.2em] font-bold text-olive-950 mb-3 border-b border-taupe-200 pb-1.5">
                                    {{ __('Price Range (EGP)') }}
                                </h3>
                                <div class="grid grid-cols-2 gap-2 text-xs">
                                    <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="{{ app()->getLocale() === 'ar' ? 'أقل سعر' : 'Min EGP' }}"
                                           class="bg-white border border-taupe-300 p-2 text-xs focus:ring-2 focus:ring-olive-700 rounded-none">
                                    <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="{{ app()->getLocale() === 'ar' ? 'أعلى سعر' : 'Max EGP' }}"
                                           class="bg-white border border-taupe-300 p-2 text-xs focus:ring-2 focus:ring-olive-700 rounded-none">
                                </div>
                            </div>

                            <button type="submit" class="w-full bg-olive-700 hover:bg-olive-800 text-white py-3 text-xs uppercase tracking-widest font-bold shadow-md">
                                {{ __('Apply Filters') }}
                            </button>
                        </form>
                    </div>

                    @if(request()->anyFilled(['category', 'size', 'color', 'min_price', 'max_price', 'search']))
                        <div class="pt-4 border-t border-taupe-200 mt-6">
                            <a href="{{ route('shop') }}" class="block text-center text-xs text-red-600 hover:underline uppercase tracking-wider font-semibold">
                                &times; {{ __('Clear All Filters') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Product Grid (2 columns on mobile, 3 on large) -->
        <main class="col-span-1 lg:col-span-3">
            @if($products->isEmpty())
                <div class="text-center py-16 sm:py-24 bg-white border border-taupe-200 p-6 sm:p-8 space-y-4">
                    <p class="font-serif text-xl sm:text-2xl text-olive-950">{{ __('No silhouettes matched your parameters.') }}</p>
                    <p class="text-xs text-taupe-700">{{ __('Try broadening your filters or clearing size constraints.') }}</p>
                    <a href="{{ route('shop') }}" class="inline-block bg-olive-700 hover:bg-olive-800 text-white px-6 py-2.5 text-xs uppercase tracking-widest font-bold">
                        {{ __('Reset Filters') }}
                    </a>
                </div>
            @else
                <div class="grid grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-6 gap-y-6 sm:gap-y-12">
                    @foreach($products as $product)
                        <div class="group flex flex-col">
                            <a href="{{ route('product.show', $product->slug) }}" class="relative bg-taupe-100 aspect-3/4 overflow-hidden mb-3 sm:mb-4 block border border-taupe-200">
                                <img src="{{ $product->primary_image_url ?? $product->images->first()?->url ?? 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=800&q=80' }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-105">

                                @if($product->discount_percentage)
                                    <span class="absolute top-2 sm:top-3 {{ app()->getLocale() === 'ar' ? 'right-2 sm:right-3' : 'left-2 sm:left-3' }} bg-olive-700 text-white text-[9px] sm:text-[10px] uppercase tracking-wider font-bold px-1.5 sm:px-2 py-0.5 sm:py-1">
                                        -{{ $product->discount_percentage }}%
                                    </span>
                                @endif

                                @if($product->stock_quantity <= 0)
                                    <span class="absolute top-2 sm:top-3 {{ app()->getLocale() === 'ar' ? 'left-2 sm:left-3' : 'right-2 sm:right-3' }} bg-taupe-600 text-white text-[9px] sm:text-[10px] uppercase tracking-wider font-bold px-1.5 sm:px-2 py-0.5 sm:py-1">
                                        {{ __('Sold Out') }}
                                    </span>
                                @elseif($product->stock_quantity <= 5)
                                    <span class="absolute top-2 sm:top-3 {{ app()->getLocale() === 'ar' ? 'left-2 sm:left-3' : 'right-2 sm:right-3' }} bg-amber-700 text-white text-[9px] sm:text-[10px] uppercase tracking-wider font-bold px-1.5 sm:px-2 py-0.5 sm:py-1">
                                        {{ __('Few Left') }}
                                    </span>
                                @endif

                                <div class="hidden sm:block absolute inset-x-0 bottom-0 p-3 bg-gradient-to-t from-olive-950/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                                    <span class="block w-full bg-taupe-50 text-olive-950 text-[11px] uppercase tracking-[0.15em] font-bold py-2.5 text-center hover:bg-white transition-colors">
                                        {{ __('View Silhouette') }}
                                    </span>
                                </div>
                            </a>

                            <div class="space-y-1 flex-1 flex flex-col justify-between">
                                <div>
                                    <span class="text-[9px] sm:text-[10px] tracking-[0.2em] uppercase text-taupe-600 block font-semibold">
                                        {{ __($product->category?->name ?? 'Luxury') }}
                                    </span>
                                    <h2 class="text-xs sm:text-sm font-medium text-olive-950 group-hover:text-olive-700 transition-colors line-clamp-2">
                                        <a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a>
                                    </h2>
                                </div>
                                <div class="pt-1.5">
                                    <div class="flex items-center gap-1.5 sm:gap-2">
                                        <span class="text-xs sm:text-sm font-bold text-olive-950">@currency($product->price)</span>
                                        @if($product->compare_at_price)
                                            <span class="text-[10px] sm:text-xs text-taupe-600 line-through">@currency($product->compare_at_price)</span>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-1 pt-1.5 overflow-x-auto">
                                        @foreach($product->variants->pluck('size')->unique()->take(3) as $size)
                                            <span class="text-[8px] sm:text-[9px] uppercase tracking-wider border border-taupe-300 px-1 py-0.5 text-taupe-700 shrink-0">{{ $size }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-12 sm:mt-16">
                    {{ $products->links() }}
                </div>
            @endif
        </main>
    </div>
</div>
@endsection
