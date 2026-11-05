@extends('layouts.storefront', ['title' => __('Order History') . ' • Minimalist Atelier'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-16">
    <div class="border-b border-taupe-200 pb-4 sm:pb-6 mb-6 sm:mb-10 flex flex-col sm:flex-row justify-between sm:items-baseline gap-2">
        <div>
            <h1 class="font-serif text-2xl sm:text-4xl text-olive-950 font-normal">{{ __('Order History') }}</h1>
            <p class="text-[11px] sm:text-xs uppercase tracking-wider text-taupe-700 font-semibold mt-0.5 sm:mt-1">{{ __('Client Profile') }} • {{ Auth::user()->name }}</p>
        </div>
        <a href="{{ route('shop') }}" class="text-xs uppercase tracking-widest font-bold text-olive-900 hover:text-olive-700">
            {{ __('Explore New Releases') }} <span class="mx-1">{{ app()->getLocale() === 'ar' ? '←' : '→' }}</span>
        </a>
    </div>

    @if($orders->isEmpty())
        <div class="text-center py-16 sm:py-20 bg-white border border-taupe-200 p-6 sm:p-8 space-y-4 max-w-xl mx-auto shadow-xs">
            <h2 class="font-serif text-xl sm:text-2xl text-olive-950">{{ __('No Orders On Record') }}</h2>
            <p class="text-xs text-taupe-700">{{ __("You haven't placed an order with Minimalist Atelier yet.") }}</p>
            <a href="{{ route('shop') }}" class="inline-block bg-olive-700 hover:bg-olive-800 text-white px-8 py-3 text-xs uppercase tracking-widest font-bold transition-colors shadow-md">
                {{ __('Start Shopping') }}
            </a>
        </div>
    @else
        <div class="space-y-4 sm:space-y-6">
            @foreach($orders as $order)
                <div class="bg-white border border-taupe-200 p-4 sm:p-8 space-y-4 sm:space-y-6 shadow-xs">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-taupe-200 pb-3 sm:pb-4 gap-2 text-xs">
                        <div class="flex items-center gap-2.5 sm:gap-4">
                            <span class="font-mono font-bold text-olive-950 text-xs sm:text-sm">{{ $order->order_number }}</span>
                            <span class="text-taupe-400">•</span>
                            <span class="text-taupe-700 text-[11px] sm:text-xs font-medium">{{ $order->created_at->format('M d, Y - H:i') }}</span>
                        </div>
                        <div class="flex items-center justify-between sm:justify-end gap-3 sm:gap-4 pt-1 sm:pt-0">
                            <span class="px-2 sm:px-2.5 py-0.5 sm:py-1 text-[9px] sm:text-[10px] uppercase tracking-widest font-bold
                                {{ $order->status === 'Delivered' ? 'bg-olive-100 text-olive-900 border border-olive-300' : '' }}
                                {{ $order->status === 'Confirmed' ? 'bg-taupe-200 text-olive-950' : '' }}
                                {{ $order->status === 'Shipped' ? 'bg-amber-100 text-amber-800' : '' }}
                                {{ $order->status === 'Cancelled' ? 'bg-red-100 text-red-800' : '' }}
                                {{ $order->status === 'Pending' ? 'bg-taupe-100 text-taupe-800' : '' }}">
                                {{ __($order->status) }}
                            </span>
                            <span class="font-serif font-bold text-xs sm:text-sm text-olive-950">@currency($order->total)</span>
                        </div>
                    </div>

                    <div class="divide-y divide-taupe-100">
                        @foreach($order->items as $item)
                            <div class="py-2.5 sm:py-3 flex items-center justify-between text-xs">
                                <div>
                                    <span class="font-semibold text-olive-950 text-xs sm:text-sm">{{ $item->product_name }}</span>
                                    @if(is_array($item->variant_details))
                                        <span class="text-taupe-700 block text-[10px] sm:text-[11px]">
                                            {{ __('Tailored Size') }}: {{ $item->variant_details['size'] ?? '-' }} • {{ __('Colorway:') }} {{ $item->variant_details['color_name'] ?? '-' }}
                                        </span>
                                    @endif
                                </div>
                                <span class="text-taupe-700 text-xs">{{ $item->quantity }} &times; @currency($item->unit_price)</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 pt-2 text-xs border-t border-taupe-100">
                        <div class="text-[10px] sm:text-[11px] text-taupe-600">
                            {{ __('Courier Destination Snapshot') }}: {{ $order->address?->recipient_name }} ({{ $order->address?->city }}، {{ $order->address?->governorate }})
                        </div>
                        <a href="{{ route('orders.packing-slip', $order) }}" target="_blank"
                           class="text-[11px] sm:text-xs uppercase tracking-widest font-semibold text-olive-900 hover:text-olive-700 underline">
                            {{ __('Print Thermal Slip') }} <span class="mx-1">{{ app()->getLocale() === 'ar' ? '←' : '→' }}</span>
                        </a>
                    </div>
                </div>
            @endforeach

            <div class="mt-8">
                {{ $orders->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
