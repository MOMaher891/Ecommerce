@extends('layouts.storefront', ['title' => __('Shopping Bag') . ' • Minimalist Atelier'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-16">
    <div class="border-b border-taupe-200 pb-4 sm:pb-6 mb-6 sm:mb-10">
        <h1 class="font-serif text-2xl sm:text-4xl text-olive-950 font-normal">{{ __('Shopping Bag') }}</h1>
        <p class="text-[11px] sm:text-xs uppercase tracking-wider text-taupe-700 font-semibold mt-1">
            {{ $cartItems->sum('quantity') }} {{ __('Garment') }}{{ $cartItems->sum('quantity') === 1 ? '' : 's' }} {{ __('in bag') }}
        </p>
    </div>

    @if($cartItems->isEmpty())
        <div class="text-center py-16 sm:py-24 bg-white border border-taupe-200 p-6 sm:p-8 space-y-5 sm:space-y-6 max-w-xl mx-auto shadow-xs">
            <div class="w-14 h-14 sm:w-16 sm:h-16 mx-auto rounded-full bg-taupe-100 flex items-center justify-center text-taupe-600">
                <svg class="w-7 h-7 sm:w-8 sm:h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </div>
            <div class="space-y-1.5 sm:space-y-2">
                <h2 class="font-serif text-xl sm:text-2xl text-olive-950 font-normal">{{ __('Your Atelier Bag is Empty') }}</h2>
                <p class="text-xs text-taupe-700 font-light">{{ __('Explore our seasonal drops to discover timeless tailoring and pure fabrics.') }}</p>
            </div>
            <a href="{{ route('shop') }}" class="inline-block bg-olive-700 hover:bg-olive-800 text-white px-6 sm:px-8 py-3 sm:py-3.5 text-xs uppercase tracking-[0.2em] font-bold transition-colors shadow-md">
                {{ __('Explore The Collection') }}
            </a>
        </div>
    @else
        <!-- Complimentary shipping progress indicator -->
        <div class="bg-white p-3.5 sm:p-4 border border-taupe-200 mb-6 sm:mb-8 max-w-4xl shadow-xs">
            <div class="flex items-center justify-between text-[11px] sm:text-xs uppercase tracking-wider mb-2 font-medium">
                @if($amountForFreeShipping > 0)
                    <span class="text-taupe-800 truncate mr-2">{{ app()->getLocale() === 'ar' ? 'أضف منتجات بقيمة' : 'Add' }} <strong class="text-olive-950 font-bold">@currency($amountForFreeShipping)</strong> {{ __('more for complimentary courier shipping') }}</span>
                @else
                    <span class="text-olive-800 font-bold flex items-center gap-1">
                        <svg class="w-4 h-4 text-olive-700 inline shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span>{{ __('You have qualified for complimentary courier delivery!') }}</span>
                    </span>
                @endif
                <span class="text-olive-800 shrink-0 font-bold">{{ $shippingProgress }}%</span>
            </div>
            <div class="w-full bg-taupe-200 h-1.5 overflow-hidden">
                <div class="bg-olive-700 h-full transition-all duration-500" style="width: {{ $shippingProgress }}%"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
            <!-- Items Table -->
            <div class="lg:col-span-8 space-y-6">
                <div class="divide-y divide-taupe-200 bg-white border border-taupe-200 shadow-xs">
                    @foreach($cartItems as $item)
                        <div class="p-3.5 sm:p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 sm:gap-6">
                            <!-- Image + Info -->
                            <div class="flex items-start sm:items-center gap-3.5 sm:gap-5 w-full sm:w-auto">
                                <a href="{{ route('product.show', $item->product->slug) }}" class="w-16 h-22 sm:w-20 sm:h-28 shrink-0 bg-taupe-100 overflow-hidden border border-taupe-200">
                                    <img src="{{ $item->product->primary_image_url ?? $item->product->images->first()?->url ?? '' }}"
                                         alt="{{ $item->product->name }}"
                                         class="w-full h-full object-cover">
                                </a>
                                <div class="space-y-1 flex-1">
                                    <span class="text-[9px] sm:text-[10px] tracking-widest uppercase text-taupe-600 font-semibold block">
                                        {{ __($item->product->category?->name ?? 'Garment') }}
                                    </span>
                                    <h3 class="text-xs sm:text-sm font-semibold text-olive-950 hover:text-olive-700 transition-colors">
                                        <a href="{{ route('product.show', $item->product->slug) }}">{{ $item->product->name }}</a>
                                    </h3>
                                    @if($item->variant)
                                        <p class="text-[11px] sm:text-xs text-taupe-700 tracking-wider uppercase">
                                            {{ __('Tailored Size') }}: <strong class="text-olive-950">{{ $item->variant->size }}</strong> • {{ __('Colorway:') }} <strong class="text-olive-950">{{ $item->variant->color_name }}</strong>
                                        </p>
                                    @endif
                                    <p class="text-xs font-serif font-bold text-olive-950 pt-0.5">
                                        @currency($item->unit_price) {{ __('each') }}
                                    </p>
                                </div>
                            </div>

                            <!-- Qty & Total Actions -->
                            <div class="flex items-center justify-between w-full sm:w-auto sm:gap-8 pt-2 sm:pt-0 border-t border-taupe-100 sm:border-t-0">
                                <!-- Quantity Adjust Form -->
                                <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center border border-taupe-300">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" name="quantity" value="{{ max(1, $item->quantity - 1) }}"
                                            class="px-3 py-1.5 text-olive-800 hover:text-olive-950 font-bold text-xs">-</button>
                                    <span class="px-3 py-1 text-xs font-semibold text-olive-950 min-w-8 text-center">{{ $item->quantity }}</span>
                                    <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}"
                                            class="px-3 py-1.5 text-olive-800 hover:text-olive-950 font-bold text-xs">+</button>
                                </form>

                                <!-- Line Total -->
                                <div class="text-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}">
                                    <span class="font-serif font-bold text-sm text-olive-950 block">
                                        @currency($item->total_price)
                                    </span>

                                    <!-- Delete Button -->
                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[10px] sm:text-[11px] text-taupe-600 hover:text-red-600 underline uppercase tracking-wider transition-colors">
                                            {{ __('Remove') }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex items-center justify-between text-xs pt-2">
                    <a href="{{ route('shop') }}" class="text-olive-900 font-bold uppercase tracking-wider hover:text-olive-700 flex items-center">
                        <span class="mx-1">{{ app()->getLocale() === 'ar' ? '→' : '←' }}</span> {{ __('Continue Shopping') }}
                    </a>
                </div>
            </div>

            <!-- Bag Summary -->
            <div class="lg:col-span-4">
                <div class="bg-white p-5 sm:p-8 border border-taupe-200 space-y-5 sm:space-y-6 sticky top-28 shadow-xs">
                    <h2 class="font-serif text-lg sm:text-xl text-olive-950 font-normal border-b border-taupe-200 pb-3 sm:pb-4">
                        {{ __('Order Summary') }}
                    </h2>

                    <div class="space-y-2.5 sm:space-y-3 text-xs tracking-wider">
                        <div class="flex justify-between text-taupe-800">
                            <span>{{ __('Subtotal') }}</span>
                            <span class="text-olive-950 font-bold">@currency($subtotal)</span>
                        </div>
                        <div class="flex justify-between text-taupe-800">
                            <span>{{ __('Courier Shipping') }}</span>
                            @if($subtotal >= 1000)
                                <span class="text-olive-800 font-bold uppercase">{{ __('Complimentary') }}</span>
                            @else
                                <span class="text-olive-950 font-semibold">@currency(65)</span>
                            @endif
                        </div>
                        <div class="border-t border-taupe-200 pt-3 flex justify-between text-sm font-bold text-olive-950">
                            <span class="font-serif">{{ __('Estimated Total') }}</span>
                            <span class="font-serif text-base sm:text-lg">
                                @currency($subtotal >= 1000 ? $subtotal : $subtotal + 65)
                            </span>
                        </div>
                    </div>

                    <a href="{{ route('checkout.index') }}"
                       class="block w-full bg-olive-700 hover:bg-olive-800 text-white text-center py-3.5 sm:py-4 text-xs uppercase tracking-[0.2em] font-bold transition-colors shadow-md">
                        {{ __('Proceed to Checkout') }} <span class="mx-1">{{ app()->getLocale() === 'ar' ? '←' : '→' }}</span>
                    </a>

                    <div class="text-[10px] sm:text-[11px] text-taupe-700 text-center font-light leading-relaxed">
                        {{ __('Tax included. Shipping confirmed during address selection.') }}<br>
                        {{ __('Cash on Delivery available on all orders.') }}
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
