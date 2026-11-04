@extends('layouts.storefront', ['title' => __('Shopping Bag') . ' • Minimalist Atelier'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
    <div class="border-b border-stone-200 pb-6 mb-10">
        <h1 class="font-serif text-3xl sm:text-4xl text-stone-950 font-normal">{{ __('Shopping Bag') }}</h1>
        <p class="text-xs uppercase tracking-wider text-stone-500 mt-1">
            {{ $cartItems->sum('quantity') }} {{ __('Garment') }}{{ $cartItems->sum('quantity') === 1 ? '' : 's' }} {{ __('in bag') }}
        </p>
    </div>

    @if($cartItems->isEmpty())
        <div class="text-center py-24 bg-white border border-stone-200 p-8 space-y-6 max-w-xl mx-auto">
            <div class="w-16 h-16 mx-auto rounded-full bg-stone-100 flex items-center justify-center text-stone-400">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </div>
            <div class="space-y-2">
                <h2 class="font-serif text-2xl text-stone-900 font-normal">{{ __('Your Atelier Bag is Empty') }}</h2>
                <p class="text-xs text-stone-500 font-light">{{ __('Explore our seasonal drops to discover timeless tailoring and pure fabrics.') }}</p>
            </div>
            <a href="{{ route('shop') }}" class="inline-block bg-stone-950 text-white px-8 py-3.5 text-xs uppercase tracking-[0.2em] font-bold hover:bg-stone-800 transition-colors">
                {{ __('Explore The Collection') }}
            </a>
        </div>
    @else
        <!-- Complimentary shipping progress indicator -->
        <div class="bg-white p-4 border border-stone-200 mb-8 max-w-4xl">
            <div class="flex items-center justify-between text-xs uppercase tracking-wider mb-2 font-medium">
                @if($amountForFreeShipping > 0)
                    <span class="text-stone-700">{{ app()->getLocale() === 'ar' ? 'أضف منتجات بقيمة' : 'Add' }} <strong class="text-stone-950">@currency($amountForFreeShipping)</strong> {{ __('more for complimentary courier shipping') }}</span>
                @else
                    <span class="text-emerald-700 font-bold flex items-center space-x-1 space-x-reverse">
                        <svg class="w-4 h-4 mx-1 text-emerald-600 inline" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        {{ __('You have qualified for complimentary courier delivery!') }}
                    </span>
                @endif
                <span class="text-stone-500">{{ $shippingProgress }}%</span>
            </div>
            <div class="w-full bg-stone-100 h-1.5 overflow-hidden">
                <div class="bg-stone-950 h-full transition-all duration-500" style="width: {{ $shippingProgress }}%"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <!-- Items Table -->
            <div class="lg:col-span-8 space-y-6">
                <div class="divide-y divide-stone-200 bg-white border border-stone-200">
                    @foreach($cartItems as $item)
                        <div class="p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
                            <!-- Image + Info -->
                            <div class="flex items-center space-x-5 space-x-reverse">
                                <a href="{{ route('product.show', $item->product->slug) }}" class="w-20 h-28 shrink-0 bg-stone-100 overflow-hidden border border-stone-200">
                                    <img src="{{ $item->product->primary_image_url ?? $item->product->images->first()?->url ?? '' }}"
                                         alt="{{ $item->product->name }}"
                                         class="w-full h-full object-cover">
                                </a>
                                <div class="space-y-1">
                                    <span class="text-[10px] tracking-widest uppercase text-stone-400 font-medium">
                                        {{ __($item->product->category?->name ?? 'Garment') }}
                                    </span>
                                    <h3 class="text-sm font-semibold text-stone-900 hover:underline">
                                        <a href="{{ route('product.show', $item->product->slug) }}">{{ $item->product->name }}</a>
                                    </h3>
                                    @if($item->variant)
                                        <p class="text-xs text-stone-500 tracking-wider uppercase">
                                            {{ __('Tailored Size') }}: <strong class="text-stone-800">{{ $item->variant->size }}</strong> • {{ __('Colorway:') }} <strong class="text-stone-800">{{ $item->variant->color_name }}</strong>
                                        </p>
                                    @endif
                                    <p class="text-xs font-serif font-bold text-stone-950 pt-1">
                                        @currency($item->unit_price) {{ __('each') }}
                                    </p>
                                </div>
                            </div>

                            <!-- Qty & Total Actions -->
                            <div class="flex items-center justify-between w-full sm:w-auto sm:space-x-8 sm:space-x-reverse">
                                <!-- Quantity Adjust Form -->
                                <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center border border-stone-300">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" name="quantity" value="{{ max(1, $item->quantity - 1) }}"
                                            class="px-2.5 py-1 text-stone-600 hover:text-stone-950 font-bold text-xs">-</button>
                                    <span class="px-3 py-1 text-xs font-semibold text-stone-900">{{ $item->quantity }}</span>
                                    <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}"
                                            class="px-2.5 py-1 text-stone-600 hover:text-stone-950 font-bold text-xs">+</button>
                                </form>

                                <!-- Line Total -->
                                <div class="text-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}">
                                    <span class="font-serif font-bold text-sm text-stone-950 block">
                                        @currency($item->total_price)
                                    </span>

                                    <!-- Delete Button -->
                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[11px] text-stone-400 hover:text-red-600 underline uppercase tracking-wider transition-colors">
                                            {{ __('Remove') }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex items-center justify-between text-xs pt-2">
                    <a href="{{ route('shop') }}" class="text-stone-900 font-bold uppercase tracking-wider hover:underline flex items-center">
                        <span class="mx-1">{{ app()->getLocale() === 'ar' ? '→' : '←' }}</span> {{ __('Continue Shopping') }}
                    </a>
                </div>
            </div>

            <!-- Bag Summary -->
            <div class="lg:col-span-4">
                <div class="bg-white p-8 border border-stone-200 space-y-6 sticky top-28">
                    <h2 class="font-serif text-xl text-stone-950 font-normal border-b border-stone-200 pb-4">
                        {{ __('Order Summary') }}
                    </h2>

                    <div class="space-y-3 text-xs tracking-wider">
                        <div class="flex justify-between text-stone-600">
                            <span>{{ __('Subtotal') }}</span>
                            <span class="text-stone-900 font-semibold">@currency($subtotal)</span>
                        </div>
                        <div class="flex justify-between text-stone-600">
                            <span>{{ __('Courier Shipping') }}</span>
                            @if($subtotal >= 1000)
                                <span class="text-emerald-700 font-bold uppercase">{{ __('Complimentary') }}</span>
                            @else
                                <span class="text-stone-900 font-semibold">@currency(65)</span>
                            @endif
                        </div>
                        <div class="border-t border-stone-200 pt-3 flex justify-between text-sm font-bold text-stone-950">
                            <span class="font-serif">{{ __('Estimated Total') }}</span>
                            <span class="font-serif text-lg">
                                @currency($subtotal >= 1000 ? $subtotal : $subtotal + 65)
                            </span>
                        </div>
                    </div>

                    <a href="{{ route('checkout.index') }}"
                       class="block w-full bg-stone-950 text-white text-center py-4 text-xs uppercase tracking-[0.2em] font-bold hover:bg-stone-800 transition-colors">
                        {{ __('Proceed to Checkout') }} <span class="mx-1">{{ app()->getLocale() === 'ar' ? '←' : '→' }}</span>
                    </a>

                    <div class="text-[11px] text-stone-400 text-center font-light leading-relaxed">
                        {{ __('Tax included. Shipping confirmed during address selection.') }}<br>
                        {{ __('Cash on Delivery available on all orders.') }}
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
