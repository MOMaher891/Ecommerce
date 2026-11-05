@extends('layouts.storefront', ['title' => $product->name . ' • ' . __('Minimalist Atelier • Luxury Ready-To-Wear')])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-16 pb-28 sm:pb-16"
     x-data="{
         activeImage: '{{ $product->primary_image_url ?? $product->images->first()?->url ?? '' }}',
         variants: {{ $product->variants->toJson() }},
         selectedSize: '{{ $product->variants->first()?->size ?? 'M' }}',
         selectedColor: '{{ $product->variants->first()?->color_name ?? '' }}',
         basePrice: {{ (float) $product->price }},
         quantity: 1,

         get currentVariant() {
             return this.variants.find(v => v.size === this.selectedSize && v.color_name === this.selectedColor) 
                 || this.variants.find(v => v.size === this.selectedSize) 
                 || this.variants[0];
         },
         get currentPrice() {
             if (this.currentVariant) {
                 return (this.basePrice + parseFloat(this.currentVariant.additional_price || 0)).toFixed(2);
             }
             return this.basePrice.toFixed(2);
         },
         get stockLeft() {
             return this.currentVariant ? this.currentVariant.stock_quantity : {{ (int) $product->stock_quantity }};
         }
     }">

    <!-- Breadcrumbs -->
    <nav aria-label="Breadcrumb" class="text-[10px] sm:text-[11px] uppercase tracking-[0.2em] text-taupe-600 font-semibold space-x-2 space-x-reverse mb-6 sm:mb-8 overflow-x-auto whitespace-nowrap">
        <a href="{{ route('home') }}" class="hover:text-olive-950">ATELIER</a>
        <span>/</span>
        <a href="{{ route('shop') }}" class="hover:text-olive-950">{{ __('The Collection') }}</a>
        <span>/</span>
        <a href="{{ route('shop', ['category' => $product->category?->slug]) }}" class="hover:text-olive-950">{{ __($product->category?->name ?? 'Garments') }}</a>
        <span>/</span>
        <span class="text-olive-950 font-bold">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16">
        <!-- Gallery Section -->
        <div class="lg:col-span-7 space-y-3 sm:space-y-4">
            <!-- Main Hero Image -->
            <div class="bg-taupe-100 aspect-3/4 overflow-hidden relative border border-taupe-200">
                <img :src="activeImage"
                     alt="{{ $product->name }}"
                     class="w-full h-full object-cover object-center transition-all duration-300">

                @if($product->discount_percentage)
                    <span class="absolute top-3 sm:top-4 {{ app()->getLocale() === 'ar' ? 'right-3 sm:right-4' : 'left-3 sm:left-4' }} bg-olive-700 text-white text-[10px] sm:text-xs uppercase tracking-wider font-bold px-2.5 py-1 sm:px-3 sm:py-1.5 shadow-sm">
                        -{{ $product->discount_percentage }}% {{ __('Atelier Discount') }}
                    </span>
                @endif
            </div>

            <!-- Thumbnail Reel -->
            @if($product->images->count() > 1)
                <div class="flex items-center gap-2 sm:gap-3 overflow-x-auto pb-2 scrollbar-none">
                    @foreach($product->images as $img)
                        <button type="button" @click="activeImage = '{{ $img->url }}'"
                                :class="activeImage === '{{ $img->url }}' ? 'border-olive-700 ring-2 ring-olive-700 opacity-100' : 'border-taupe-200 opacity-70 hover:opacity-100'"
                                class="w-16 h-20 sm:w-20 sm:h-24 shrink-0 bg-taupe-100 overflow-hidden border transition-all">
                            <img src="{{ $img->url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Garment Configurator & Purchasing Panel -->
        <div class="lg:col-span-5 flex flex-col justify-start space-y-6 sm:space-y-8">
            <div class="space-y-1.5 sm:space-y-2 border-b border-taupe-200 pb-4 sm:pb-6">
                <span class="text-[10px] sm:text-[11px] tracking-[0.25em] uppercase text-taupe-700 font-semibold block">
                    {{ __($product->category?->name ?? 'Luxury') }} • SKU: {{ $product->sku }}
                </span>
                <h1 class="font-serif text-2xl sm:text-4xl text-olive-950 font-normal leading-tight">
                    {{ $product->name }}
                </h1>
                
                <div class="flex items-baseline gap-3 pt-2">
                    <span class="text-xl sm:text-2xl font-serif font-bold text-olive-950">
                        @if(app()->getLocale() === 'ar')
                            <span x-text="currentPrice"></span> ج.م
                        @else
                            EGP <span x-text="currentPrice"></span>
                        @endif
                    </span>
                    @if($product->compare_at_price)
                        <span class="text-xs sm:text-sm text-taupe-600 line-through">
                            @currency($product->compare_at_price)
                        </span>
                    @endif
                </div>
            </div>

            <!-- Add to Bag Form -->
            <form id="add-to-bag-form" action="{{ route('cart.add') }}" method="POST" class="space-y-5 sm:space-y-6">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="variant_id" :value="currentVariant ? currentVariant.id : ''">

                <!-- Color Selection -->
                <div>
                    <div class="flex items-center justify-between text-xs tracking-wider uppercase mb-2.5">
                        <span class="font-bold text-olive-950">{{ __('Colorway:') }}</span>
                        <span class="text-taupe-700 font-semibold" x-text="selectedColor"></span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        @foreach($product->variants->unique('color_name') as $v)
                            <button type="button"
                                    @click="selectedColor = '{{ $v->color_name }}'"
                                    :class="selectedColor === '{{ $v->color_name }}' ? 'ring-2 ring-olive-700 ring-offset-2 border-olive-700' : 'border-taupe-300 hover:border-olive-700'"
                                    class="w-8 h-8 sm:w-9 sm:h-9 rounded-full border flex items-center justify-center transition-all p-0.5"
                                    title="{{ $v->color_name }}">
                                <span class="w-full h-full rounded-full" style="background-color: {{ $v->color_hex ?? '#333' }};"></span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Size Selection -->
                <div>
                    <div class="flex items-center justify-between text-xs tracking-wider uppercase mb-2.5">
                        <span class="font-bold text-olive-950">{{ __('Tailored Size') }}:</span>
                        <a href="#sizing" class="text-taupe-700 hover:text-olive-950 underline decoration-taupe-300 text-[11px] font-medium">{{ __('Size Chart') }}</a>
                    </div>
                    <div class="grid grid-cols-4 sm:grid-cols-6 gap-2">
                        @foreach($product->variants->pluck('size')->unique() as $size)
                            <button type="button"
                                    @click="selectedSize = '{{ $size }}'"
                                    :class="selectedSize === '{{ $size }}' ? 'bg-olive-700 text-white border-olive-700 font-bold' : 'bg-white text-olive-900 border-taupe-300 hover:border-olive-700'"
                                    class="py-2.5 sm:py-3 text-xs uppercase tracking-widest font-semibold border transition-colors">
                                {{ $size }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Stock Counter & Quantity -->
                <div class="flex items-center justify-between py-1 text-xs">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full" :class="stockLeft > 0 ? 'bg-emerald-600' : 'bg-red-500'"></span>
                        <span x-show="stockLeft > 5" class="text-olive-800 font-medium text-[11px] sm:text-xs">{{ __('In Stock & Ready for Courier') }}</span>
                        <span x-show="stockLeft > 0 && stockLeft <= 5" class="text-amber-700 font-bold text-[11px] sm:text-xs" x-text="'{{ __('Only') }} ' + stockLeft + ' {{ __('left in atelier') }}'"></span>
                        <span x-show="stockLeft <= 0" class="text-red-600 font-bold text-[11px] sm:text-xs">{{ __('Sold Out in this configuration') }}</span>
                    </div>

                    <div class="flex items-center border border-taupe-300 bg-white">
                        <button type="button" @click="if (quantity > 1) quantity--" class="px-2.5 sm:px-3 py-1 sm:py-1.5 text-olive-800 hover:text-olive-950 font-bold text-xs">-</button>
                        <input type="number" name="quantity" x-model="quantity" min="1" :max="stockLeft" class="w-8 sm:w-10 text-center border-none text-xs font-bold text-olive-950 p-0 focus:ring-0">
                        <button type="button" @click="if (quantity < stockLeft) quantity++" class="px-2.5 sm:px-3 py-1 sm:py-1.5 text-olive-800 hover:text-olive-950 font-bold text-xs">+</button>
                    </div>
                </div>

                <!-- Action Button -->
                <button type="submit"
                        :disabled="stockLeft <= 0"
                        class="w-full bg-olive-700 hover:bg-olive-800 text-white py-3.5 sm:py-4 text-xs uppercase tracking-[0.2em] font-bold transition-colors disabled:bg-taupe-300 disabled:cursor-not-allowed shadow-md">
                    <span x-show="stockLeft > 0">
                        {{ __('Add to Shopping Bag') }} • 
                        @if(app()->getLocale() === 'ar')
                            <span x-text="(currentPrice * quantity).toFixed(2)"></span> ج.م
                        @else
                            EGP <span x-text="(currentPrice * quantity).toFixed(2)"></span>
                        @endif
                    </span>
                    <span x-show="stockLeft <= 0">{{ __('Out of Stock') }}</span>
                </button>
            </form>

            <!-- Garment Details Accordion -->
            <div class="border-t border-taupe-200 divide-y divide-taupe-200 text-xs">
                <div class="py-3.5 sm:py-4" x-data="{ open: true }">
                    <button @click="open = !open" class="w-full flex justify-between items-center text-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} uppercase tracking-wider font-semibold text-olive-950">
                        <span>{{ __('Garment Silhouette & Details') }}</span>
                        <span x-text="open ? '−' : '+'" class="text-base font-serif"></span>
                    </button>
                    <div x-show="open" x-transition class="pt-2.5 sm:pt-3 text-taupe-800 leading-relaxed font-light space-y-2">
                        <p>{!! nl2br(e($product->description)) !!}</p>
                    </div>
                </div>

                <div class="py-3.5 sm:py-4" x-data="{ open: false }">
                    <button @click="open = !open" class="w-full flex justify-between items-center text-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} uppercase tracking-wider font-semibold text-olive-950">
                        <span>{{ __('Courier Delivery & Returns') }}</span>
                        <span x-text="open ? '−' : '+'" class="text-base font-serif"></span>
                    </button>
                    <div x-show="open" x-transition class="pt-2.5 sm:pt-3 text-taupe-800 leading-relaxed font-light space-y-2">
                        <p>{{ __('Orders are dispatched directly via insured courier across Cairo, Giza, Alexandria, and all governorates within 2-4 business days.') }}</p>
                        <p>{{ __('Complimentary returns within 14 days with undamaged tags and luxury presentation box intact.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sticky Mobile Purchase Bar -->
    <div class="fixed bottom-0 inset-x-0 z-30 bg-taupe-50/95 backdrop-blur-md border-t border-taupe-200 px-4 py-3 flex items-center justify-between lg:hidden shadow-lg pb-safe">
        <div>
            <span class="text-[10px] uppercase tracking-wider text-taupe-700 block font-semibold">{{ __('Total') }}</span>
            <span class="font-serif font-bold text-sm text-olive-950">
                @if(app()->getLocale() === 'ar')
                    <span x-text="(currentPrice * quantity).toFixed(2)"></span> ج.م
                @else
                    EGP <span x-text="(currentPrice * quantity).toFixed(2)"></span>
                @endif
            </span>
        </div>
        <button type="button"
                @click="document.getElementById('add-to-bag-form').requestSubmit()"
                :disabled="stockLeft <= 0"
                class="bg-olive-700 hover:bg-olive-800 text-white px-5 py-2.5 text-xs uppercase tracking-wider font-bold disabled:bg-taupe-300 shadow-sm">
            <span x-show="stockLeft > 0">{{ __('Add to Bag') }}</span>
            <span x-show="stockLeft <= 0">{{ __('Sold Out') }}</span>
        </button>
    </div>
</div>
@endsection
