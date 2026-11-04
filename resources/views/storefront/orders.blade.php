@extends('layouts.storefront', ['title' => __('Order History') . ' • Minimalist Atelier'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
    <div class="border-b border-stone-200 pb-6 mb-10 flex flex-col sm:flex-row justify-between sm:items-baseline gap-2">
        <div>
            <h1 class="font-serif text-3xl sm:text-4xl text-stone-950 font-normal">{{ __('Order History') }}</h1>
            <p class="text-xs uppercase tracking-wider text-stone-500 mt-1">{{ __('Client Profile') }} • {{ Auth::user()->name }}</p>
        </div>
        <a href="{{ route('shop') }}" class="text-xs uppercase tracking-widest font-bold text-stone-900 hover:underline">
            {{ __('Explore New Releases') }} <span class="mx-1">{{ app()->getLocale() === 'ar' ? '←' : '→' }}</span>
        </a>
    </div>

    @if($orders->isEmpty())
        <div class="text-center py-20 bg-white border border-stone-200 p-8 space-y-4 max-w-xl mx-auto">
            <h2 class="font-serif text-2xl text-stone-800">{{ __('No Orders On Record') }}</h2>
            <p class="text-xs text-stone-500">{{ __("You haven't placed an order with Minimalist Atelier yet.") }}</p>
            <a href="{{ route('shop') }}" class="inline-block bg-stone-950 text-white px-8 py-3 text-xs uppercase tracking-widest font-bold">
                {{ __('Start Shopping') }}
            </a>
        </div>
    @else
        <div class="space-y-6">
            @foreach($orders as $order)
                <div class="bg-white border border-stone-200 p-6 sm:p-8 space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-stone-200 pb-4 gap-2 text-xs">
                        <div class="flex items-center space-x-4 space-x-reverse">
                            <span class="font-mono font-bold text-stone-950 text-sm">{{ $order->order_number }}</span>
                            <span class="text-stone-400">•</span>
                            <span class="text-stone-500">{{ $order->created_at->format('M d, Y - H:i') }}</span>
                        </div>
                        <div class="flex items-center space-x-4 space-x-reverse">
                            <span class="px-2.5 py-1 text-[10px] uppercase tracking-widest font-bold
                                {{ $order->status === 'Delivered' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                {{ $order->status === 'Confirmed' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $order->status === 'Shipped' ? 'bg-amber-100 text-amber-800' : '' }}
                                {{ $order->status === 'Cancelled' ? 'bg-red-100 text-red-800' : '' }}
                                {{ $order->status === 'Pending' ? 'bg-stone-100 text-stone-800' : '' }}">
                                {{ __($order->status) }}
                            </span>
                            <span class="font-serif font-bold text-sm text-stone-950">@currency($order->total)</span>
                        </div>
                    </div>

                    <div class="divide-y divide-stone-100">
                        @foreach($order->items as $item)
                            <div class="py-3 flex items-center justify-between text-xs">
                                <div>
                                    <span class="font-semibold text-stone-900">{{ $item->product_name }}</span>
                                    @if(is_array($item->variant_details))
                                        <span class="text-stone-500 block text-[11px]">
                                            {{ __('Tailored Size') }}: {{ $item->variant_details['size'] ?? '-' }} • {{ __('Colorway:') }} {{ $item->variant_details['color_name'] ?? '-' }}
                                        </span>
                                    @endif
                                </div>
                                <span class="text-stone-500">{{ $item->quantity }} &times; @currency($item->unit_price)</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex justify-between items-center pt-2 text-xs border-t border-stone-100">
                        <div class="text-[11px] text-stone-400">
                            {{ __('Courier Destination Snapshot') }}: {{ $order->address?->recipient_name }} ({{ $order->address?->city }}، {{ $order->address?->governorate }})
                        </div>
                        <a href="{{ route('orders.packing-slip', $order) }}" target="_blank"
                           class="text-xs uppercase tracking-widest font-semibold text-stone-700 hover:text-stone-950 underline">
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
