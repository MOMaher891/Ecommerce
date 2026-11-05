@extends('layouts.storefront', ['title' => __('Order Placed Successfully') . ' ' . $order->order_number . ' • Minimalist Atelier'])

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-20">
    <div class="bg-white border border-taupe-200 p-4 sm:p-12 space-y-6 sm:space-y-10 shadow-xs">
        <!-- Header -->
        <div class="text-center space-y-3 sm:space-y-4 border-b border-taupe-200 pb-6 sm:pb-8">
            <div class="w-14 h-14 sm:w-16 sm:h-16 mx-auto rounded-full bg-olive-700 text-white flex items-center justify-center shadow-md">
                <svg class="w-7 h-7 sm:w-8 sm:h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <span class="text-[10px] sm:text-xs uppercase tracking-[0.2em] font-semibold text-taupe-700 block">
                {{ __('Order Placed Successfully') }}
            </span>
            <h1 class="font-serif text-2xl sm:text-5xl text-olive-950 font-normal">
                {{ __('Thank you for your patronage.') }}
            </h1>
            <p class="text-xs sm:text-sm text-taupe-800 font-light max-w-md mx-auto leading-relaxed">
                {{ __('Your order reference is') }} <strong class="text-olive-950 font-mono font-bold">{{ $order->order_number }}</strong>. {{ __('A formal tax invoice and courier tracking receipt have been dispatched to') }} <strong class="text-olive-950">{{ $order->user?->email }}</strong>.
            </p>
        </div>

        <!-- Tracking Timeline -->
        @php
            $currentStatus = $order->status;
            $stepIndex = match($currentStatus) {
                \App\Models\Order::STATUS_DELIVERED => 4,
                \App\Models\Order::STATUS_SHIPPED => 3,
                \App\Models\Order::STATUS_CONFIRMED => 2,
                \App\Models\Order::STATUS_PENDING => 1,
                \App\Models\Order::STATUS_CANCELLED => -1,
                default => 2,
            };
        @endphp

        @if($currentStatus === \App\Models\Order::STATUS_CANCELLED)
            <div class="bg-red-50 border border-red-200 p-4 text-center space-y-1">
                <span class="font-bold text-red-800 text-sm block">{{ __('Cancelled & Voided') }}</span>
                <span class="text-xs text-red-600">{{ __('This order has been cancelled.') }}</span>
            </div>
        @else
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs uppercase tracking-[0.2em] font-bold text-olive-950">{{ __('Fulfillment Progression') }}</h3>
                    <span class="px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider rounded-none
                        {{ $currentStatus === 'Delivered' ? 'bg-olive-100 text-olive-900 border border-olive-300' : '' }}
                        {{ $currentStatus === 'Shipped' ? 'bg-amber-100 text-amber-800' : '' }}
                        {{ $currentStatus === 'Confirmed' ? 'bg-taupe-200 text-olive-950' : '' }}
                        {{ $currentStatus === 'Pending' ? 'bg-taupe-100 text-taupe-800' : '' }}">
                        {{ __($currentStatus) }}
                    </span>
                </div>

                <div class="grid grid-cols-4 text-center text-xs gap-2 relative">
                    <!-- Step 1: Confirmed -->
                    <div class="space-y-2">
                        <div class="w-9 h-9 mx-auto rounded-full {{ $stepIndex >= 1 ? 'bg-olive-700 text-white' : 'bg-taupe-200 text-taupe-600' }} flex items-center justify-center font-bold text-xs transition-all shadow-xs">
                            ✓
                        </div>
                        <span class="block font-bold {{ $stepIndex >= 1 ? 'text-olive-950' : 'text-taupe-400' }}">{{ __('Confirmed') }}</span>
                        <span class="block text-[10px] text-taupe-500">{{ __('Order Locked') }}</span>
                    </div>

                    <!-- Step 2: Tailoring / Preparation -->
                    <div class="space-y-2">
                        <div class="w-9 h-9 mx-auto rounded-full {{ $stepIndex >= 2 ? 'bg-olive-700 text-white' : 'bg-taupe-200 text-taupe-500' }} flex items-center justify-center font-bold text-xs transition-all shadow-xs">
                            {{ $stepIndex >= 2 ? '✓' : '2' }}
                        </div>
                        <span class="block font-bold {{ $stepIndex >= 2 ? 'text-olive-950' : 'text-taupe-400' }}">{{ __('Atelier Tailoring') }}</span>
                        <span class="block text-[10px] text-taupe-500">{{ __('Quality Checked') }}</span>
                    </div>

                    <!-- Step 3: Courier Transit -->
                    <div class="space-y-2">
                        <div class="w-9 h-9 mx-auto rounded-full {{ $stepIndex >= 3 ? 'bg-olive-700 text-white' : 'bg-taupe-200 text-taupe-500' }} flex items-center justify-center font-bold text-xs transition-all shadow-xs">
                            {{ $stepIndex >= 3 ? '✓' : '3' }}
                        </div>
                        <span class="block font-bold {{ $stepIndex >= 3 ? 'text-olive-950' : 'text-taupe-400' }}">{{ __('Courier Transit') }}</span>
                        <span class="block text-[10px] text-taupe-500">{{ __('Express Egyptian Courier') }}</span>
                    </div>

                    <!-- Step 4: Delivered -->
                    <div class="space-y-2">
                        <div class="w-9 h-9 mx-auto rounded-full {{ $stepIndex >= 4 ? 'bg-emerald-600 text-white ring-2 ring-emerald-400' : 'bg-taupe-200 text-taupe-500' }} flex items-center justify-center font-bold text-xs transition-all shadow-xs">
                            {{ $stepIndex >= 4 ? '✓' : '4' }}
                        </div>
                        <span class="block font-bold {{ $stepIndex >= 4 ? 'text-emerald-700' : 'text-taupe-400' }}">{{ __('Doorstep Delivery') }}</span>
                        <span class="block text-[10px] {{ $stepIndex >= 4 ? 'text-emerald-600 font-bold' : 'text-taupe-400' }}">{{ __('Delivered') }}</span>
                    </div>
                </div>
            </div>
        @endif

        <!-- Snapshot Info Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 pt-4 border-t border-taupe-200 text-xs">
            <div class="bg-taupe-50 p-4 sm:p-6 border border-taupe-200 space-y-1.5 sm:space-y-2">
                <h4 class="font-bold uppercase tracking-wider text-olive-950 text-[10px] sm:text-[11px]">{{ __('Courier Destination Snapshot') }}</h4>
                <p class="font-bold text-olive-950">{{ $order->address?->recipient_name }}</p>
                <p class="text-taupe-800">{{ $order->address?->phone_number }}</p>
                <p class="text-taupe-800">{{ $order->address?->street_address }}</p>
                @if($order->address?->building_number)
                    <p class="text-taupe-800">{{ __('Building No.') }}: {{ $order->address?->building_number }}، {{ __('Floor / Apartment') }}: {{ $order->address?->floor_apartment }}</p>
                @endif
                <p class="text-taupe-800">{{ $order->address?->city }}، {{ $order->address?->governorate }}، مصر</p>
            </div>

            <div class="bg-taupe-50 p-4 sm:p-6 border border-taupe-200 space-y-1.5 sm:space-y-2">
                <h4 class="font-bold uppercase tracking-wider text-olive-950 text-[10px] sm:text-[11px]">{{ __('Payment & Settlement') }}</h4>
                <p><span class="text-taupe-600">{{ __('Method:') }}</span> <strong class="text-olive-950">{{ __($order->payment_method) }}</strong></p>
                <p><span class="text-taupe-600">{{ __('Status:') }}</span> <strong class="text-olive-950">{{ __($order->payment_status) }}</strong></p>
                @if($order->coupon_code)
                    <p><span class="text-taupe-600">{{ __('Applied Voucher:') }}</span> <code class="font-mono bg-taupe-200 px-1.5 py-0.5 text-olive-950 font-bold">{{ $order->coupon_code }}</code></p>
                @endif
                <p class="text-[10px] sm:text-[11px] text-taupe-600 pt-1 font-light">{{ __('Courier receipt provided upon handover.') }}</p>
            </div>
        </div>

        <!-- Itemized Order Table -->
        <div class="space-y-4 pt-4 border-t border-taupe-200">
            <h4 class="text-xs uppercase tracking-[0.2em] font-bold text-olive-950">{{ __('Purchased Garments') }}</h4>
            <div class="divide-y divide-taupe-200 border border-taupe-200 bg-white shadow-xs">
                @foreach($order->items as $item)
                    <div class="p-4 flex items-center justify-between gap-4 text-xs">
                        <div>
                            <span class="font-bold text-olive-950 block">{{ $item->product_name }}</span>
                            @if(is_array($item->variant_details))
                                <span class="text-[11px] text-taupe-700 uppercase tracking-wider">
                                    {{ __('Tailored Size') }}: {{ $item->variant_details['size'] ?? '-' }} • {{ __('Colorway:') }} {{ $item->variant_details['color_name'] ?? '-' }}
                                </span>
                            @endif
                            <span class="text-[11px] text-taupe-600 block">{{ $item->quantity }} &times; @currency($item->unit_price)</span>
                        </div>
                        <span class="font-serif font-bold text-sm text-olive-950">
                            @currency($item->total)
                        </span>
                    </div>
                @endforeach
            </div>

            <!-- Total Ledger -->
            <div class="max-w-xs {{ app()->getLocale() === 'ar' ? 'mr-auto' : 'ml-auto' }} space-y-2 text-xs tracking-wider pt-2">
                <div class="flex justify-between text-taupe-800">
                    <span>{{ __('Subtotal') }}:</span>
                    <span class="font-semibold text-olive-950">@currency($order->subtotal)</span>
                </div>
                @if($order->discount_amount > 0)
                    <div class="flex justify-between text-red-600">
                        <span>{{ __('Voucher Discount') }}:</span>
                        <span>-@currency($order->discount_amount)</span>
                    </div>
                @endif
                <div class="flex justify-between text-taupe-800">
                    <span>{{ __('Courier Shipping') }}:</span>
                    <span class="text-olive-950 font-semibold">@currency($order->shipping_fee)</span>
                </div>
                <div class="border-t border-taupe-200 pt-2 flex justify-between font-bold text-sm text-olive-950">
                    <span class="font-serif">{{ __('Grand Total:') }}</span>
                    <span class="font-serif text-lg">@currency($order->total)</span>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="pt-6 border-t border-taupe-200 flex flex-col sm:flex-row items-center justify-between gap-4">
            <a href="{{ route('orders.packing-slip', $order) }}" target="_blank"
               class="text-xs uppercase tracking-widest font-bold text-olive-900 hover:text-olive-700 border border-taupe-300 px-6 py-3 transition-colors flex items-center space-x-2 space-x-reverse">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>{{ __('Print Packing Slip / Thermal Receipt') }}</span>
            </a>

            <a href="{{ route('shop') }}"
               class="bg-olive-700 hover:bg-olive-800 text-white px-8 py-3 text-xs uppercase tracking-widest font-bold transition-colors shadow-md">
                {{ __('Return to The Collection') }}
            </a>
        </div>
    </div>
</div>
@endsection
