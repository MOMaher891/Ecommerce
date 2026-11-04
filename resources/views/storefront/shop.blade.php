@extends('layouts.storefront')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
    <!-- Breadcrumb & Header -->
    <div class="mb-10 space-y-2">
        <div class="text-[11px] uppercase tracking-[0.2em] text-stone-400 space-x-2 space-x-reverse">
            <a href="{{ route('home') }}" class="hover:text-stone-900">ATELIER</a>
            <span>/</span>
            <span class="text-stone-900 font-semibold">{{ __('The Collection') }}</span>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-end justify-between border-b border-stone-200 pb-6 gap-4">
            <div>
                <h1 class="font-serif text-3xl sm:text-4xl text-stone-950 font-normal">{{ __('Ready-To-Wear Catalog') }}</h1>
                <p class="text-stone-500 text-xs mt-1">{{ __('Showing') }} {{ $products->total() }} {{ __('tailored silhouettes') }}</p>
            </div>

            <!-- Sorting Dropdown -->
            <form action="{{ route('shop') }}" method="GET" class="flex items-center space-x-3 space-x-reverse text-xs">
                @foreach(request()->except(['sort', 'page']) as $key => $val)
                    @if(is_array($val))
                        @foreach($val as $v)
                            <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                        @endforeach
                    @else
                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                    @endif
                @endforeach
                <label for="sort" class="text-stone-500 uppercase tracking-wider text-[11px] whitespace-nowrap">{{ __('Sort By:') }}</label>
                <select name="sort" id="sort" onchange="this.form.submit()"
                        class="bg-white border border-stone-300 text-stone-900 text-xs py-2 px-3 focus:ring-stone-900 focus:border-stone-900 rounded-none tracking-wider uppercase font-medium">
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>{{ __('Newest Releases') }}</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>{{ __('Price: Low to High') }}</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>{{ __('Price: High to Low') }}</option>
                    <option value="bestseller" {{ request('sort') == 'bestseller' ? 'selected' : '' }}>{{ __('Curator Bestsellers') }}</option>
                </select>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-12" x-data="{ mobileFilter: false }">
        <!-- Mobile Filter Button -->
        <div class="lg:hidden col-span-1">
            <button @click="mobileFilter = !mobileFilter" class="w-full bg-stone-900 text-white py-3 text-xs uppercase tracking-widest font-semibold flex items-center justify-center space-x-2 space-x-reverse">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                <span>{{ __('Filter Silhouettes') }}</span>
            </button>
        </div>

        <!-- Filter Sidebar -->
        <aside :class="mobileFilter ? 'block' : 'hidden lg:block'" class="col-span-1 space-y-8 bg-white lg:bg-transparent p-6 lg:p-0 border lg:border-none border-stone-200">
            <form action="{{ route('shop') }}" method="GET" class="space-y-8">
                @if(request('sort'))
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif

                <!-- Department / Category -->
                <div>
                    <h3 class="text-xs uppercase tracking-[0.2em] font-bold text-stone-950 mb-4 border-b border-stone-200 pb-2">
                        {{ __('Department') }}
                    </h3>
                    <div class="space-y-2 text-xs">
                        <label class="flex items-center space-x-2 space-x-reverse cursor-pointer text-stone-700 hover:text-stone-950">
                            <input type="radio" name="category" value="" onchange="this.form.submit()" {{ !request('category') ? 'checked' : '' }} class="text-stone-950 focus:ring-stone-950">
                            <span>{{ __('All Departments') }}</span>
                        </label>
                        @foreach($categories as $cat)
                            <label class="flex items-center space-x-2 space-x-reverse cursor-pointer text-stone-700 hover:text-stone-950">
                                <input type="radio" name="category" value="{{ $cat->slug }}" onchange="this.form.submit()" {{ request('category') == $cat->slug ? 'checked' : '' }} class="text-stone-950 focus:ring-stone-950">
                                <span class="font-medium">{{ __($cat->name) }}</span>
                            </label>
                            @foreach($cat->children as $child)
                                <label class="flex items-center space-x-2 space-x-reverse cursor-pointer text-stone-500 hover:text-stone-950 {{ app()->getLocale() === 'ar' ? 'pr-4' : 'pl-4' }}">
                                    <input type="radio" name="category" value="{{ $child->slug }}" onchange="this.form.submit()" {{ request('category') == $child->slug ? 'checked' : '' }} class="text-stone-950 focus:ring-stone-950">
                                    <span>{{ __($child->name) }}</span>
                                </label>
                            @endforeach
                        @endforeach
                    </div>
                </div>

                <!-- Sizes -->
                <div>
                    <h3 class="text-xs uppercase tracking-[0.2em] font-bold text-stone-950 mb-4 border-b border-stone-200 pb-2">
                        {{ __('Tailored Size') }}
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($availableSizes as $size)
                            <label class="cursor-pointer">
                                <input type="radio" name="size" value="{{ $size }}" onchange="this.form.submit()" class="sr-only" {{ request('size') == $size ? 'checked' : '' }}>
                                <span class="inline-block text-xs uppercase px-3 py-1.5 border {{ request('size') == $size ? 'bg-stone-950 text-white border-stone-950' : 'bg-white text-stone-700 border-stone-300 hover:border-stone-900' }}">
                                    {{ $size }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Colors -->
                <div>
                    <h3 class="text-xs uppercase tracking-[0.2em] font-bold text-stone-950 mb-4 border-b border-stone-200 pb-2">
                        {{ __('Color Palette') }}
                    </h3>
                    <div class="space-y-1.5 text-xs">
                        @foreach($availableColors as $col)
                            <label class="flex items-center space-x-2 space-x-reverse cursor-pointer text-stone-700 hover:text-stone-950">
                                <input type="radio" name="color" value="{{ $col }}" onchange="this.form.submit()" {{ request('color') == $col ? 'checked' : '' }} class="text-stone-950 focus:ring-stone-950">
                                <span>{{ $col }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Price Range -->
                <div>
                    <h3 class="text-xs uppercase tracking-[0.2em] font-bold text-stone-950 mb-4 border-b border-stone-200 pb-2">
                        {{ __('Price Range (EGP)') }}
                    </h3>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="{{ app()->getLocale() === 'ar' ? 'أقل سعر' : 'Min EGP' }}"
                               class="bg-white border border-stone-300 p-2 text-xs focus:ring-stone-900 focus:border-stone-900 rounded-none">
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="{{ app()->getLocale() === 'ar' ? 'أعلى سعر' : 'Max EGP' }}"
                               class="bg-white border border-stone-300 p-2 text-xs focus:ring-stone-900 focus:border-stone-900 rounded-none">
                    </div>
                    <button type="submit" class="mt-3 w-full bg-stone-100 hover:bg-stone-200 text-stone-900 py-2 text-[11px] uppercase tracking-wider font-semibold border border-stone-300 transition-colors">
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

        <!-- Product Grid -->
        <main class="col-span-1 lg:col-span-3">
            @if($products->isEmpty())
                <div class="text-center py-24 bg-white border border-stone-200 p-8 space-y-4">
                    <p class="font-serif text-2xl text-stone-800">{{ __('No silhouettes matched your parameters.') }}</p>
                    <p class="text-xs text-stone-500">{{ __('Try broadening your filters or clearing size constraints.') }}</p>
                    <a href="{{ route('shop') }}" class="inline-block bg-stone-950 text-white px-6 py-2.5 text-xs uppercase tracking-widest font-bold">
                        {{ __('Reset Filters') }}
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-x-6 gap-y-12">
                    @foreach($products as $product)
                        <div class="group flex flex-col">
                            <div class="relative bg-stone-100 aspect-3/4 overflow-hidden mb-4">
                                <img src="{{ $product->primary_image_url ?? $product->images->first()?->url ?? 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=800&q=80' }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-105">

                                @if($product->discount_percentage)
                                    <span class="absolute top-3 {{ app()->getLocale() === 'ar' ? 'right-3' : 'left-3' }} bg-stone-950 text-white text-[10px] uppercase tracking-wider font-bold px-2 py-1">
                                        -{{ $product->discount_percentage }}%
                                    </span>
                                @endif

                                @if($product->stock_quantity <= 0)
                                    <span class="absolute top-3 {{ app()->getLocale() === 'ar' ? 'left-3' : 'right-3' }} bg-stone-500 text-white text-[10px] uppercase tracking-wider font-bold px-2 py-1">
                                        {{ __('Sold Out') }}
                                    </span>
                                @elseif($product->stock_quantity <= 5)
                                    <span class="absolute top-3 {{ app()->getLocale() === 'ar' ? 'left-3' : 'right-3' }} bg-amber-600 text-white text-[10px] uppercase tracking-wider font-bold px-2 py-1">
                                        {{ __('Few Left') }}
                                    </span>
                                @endif

                                <div class="absolute inset-x-0 bottom-0 p-3 bg-gradient-to-t from-stone-950/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('product.show', $product->slug) }}"
                                       class="block w-full bg-white text-stone-950 text-[11px] uppercase tracking-[0.15em] font-bold py-2.5 text-center hover:bg-stone-200 transition-colors">
                                        {{ __('View Silhouette') }}
                                    </a>
                                </div>
                            </div>

                            <div class="space-y-1 flex-1 flex flex-col justify-between">
                                <div>
                                    <span class="text-[10px] tracking-[0.2em] uppercase text-stone-400 block">
                                        {{ __($product->category?->name ?? 'Luxury') }}
                                    </span>
                                    <h2 class="text-sm font-medium text-stone-900 group-hover:underline">
                                        <a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a>
                                    </h2>
                                </div>
                                <div class="pt-2">
                                    <div class="flex items-center space-x-2 space-x-reverse">
                                        <span class="text-sm font-bold text-stone-950">@currency($product->price)</span>
                                        @if($product->compare_at_price)
                                            <span class="text-xs text-stone-400 line-through">@currency($product->compare_at_price)</span>
                                        @endif
                                    </div>
                                    <div class="flex items-center space-x-1 space-x-reverse pt-1.5">
                                        @foreach($product->variants->pluck('size')->unique() as $size)
                                            <span class="text-[9px] uppercase tracking-wider border border-stone-200 px-1 py-0.5 text-stone-600">{{ $size }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-16">
                    {{ $products->links() }}
                </div>
            @endif
        </main>
    </div>
</div>
@endsection
