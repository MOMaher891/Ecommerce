<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Packing Slip - {{ $order->order_number }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            color: #111;
            margin: 0;
            padding: 30px;
            font-size: 14px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #111;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }
        .brand {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        .order-meta {
            text-align: right;
        }
        .order-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .two-cols {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .box {
            width: 48%;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .box h4 {
            margin: 0 0 10px 0;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th {
            text-align: left;
            border-bottom: 2px solid #e5e5e5;
            padding: 10px 8px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        td {
            padding: 12px 8px;
            border-bottom: 1px solid #eee;
        }
        .text-right { text-align: right; }
        .totals {
            margin-left: auto;
            width: 300px;
            border-top: 2px solid #111;
            padding-top: 10px;
        }
        .totals-row {
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
        }
        .total-final {
            font-size: 16px;
            font-weight: 800;
            border-top: 1px solid #ddd;
            margin-top: 8px;
            padding-top: 8px;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #777;
            border-top: 1px solid #e5e5e5;
            padding-top: 20px;
        }
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #111; color: #fff; border: none; cursor: pointer; font-weight: bold; border-radius: 4px;">Print Packing Slip / Thermal Slip</button>
    </div>

    <div class="header">
        <div>
            <div class="brand">MINIMALIST ATELIER</div>
            <div style="color: #666; font-size: 12px; margin-top: 4px;">Luxury Ready-To-Wear • Cairo, EG</div>
        </div>
        <div class="order-meta">
            <div class="order-title">{{ $order->order_number }}</div>
            <div>Date: {{ $order->created_at->format('M d, Y - H:i') }}</div>
            <div>Status: <strong>{{ strtoupper($order->status) }}</strong></div>
        </div>
    </div>

    <div class="two-cols">
        <div class="box">
            <h4>Ship To / Delivery Contact</h4>
            <strong>{{ $order->address?->recipient_name }}</strong><br>
            {{ $order->address?->phone_number }}<br>
            {{ $order->address?->street_address }}<br>
            @if($order->address?->building_number)
                Bldg {{ $order->address?->building_number }}, Apt {{ $order->address?->floor_apartment }}<br>
            @endif
            {{ $order->address?->city }}, {{ $order->address?->governorate }}, Egypt<br>
            @if($order->address?->notes)
                <em>Notes: {{ $order->address?->notes }}</em>
            @endif
        </div>
        <div class="box">
            <h4>Order & Payment Summary</h4>
            Customer: {{ $order->user?->name ?? 'Guest Client' }}<br>
            Email: {{ $order->user?->email ?? '-' }}<br>
            Payment Method: <strong>{{ $order->payment_method }}</strong><br>
            Payment Status: <strong>{{ $order->payment_status }}</strong><br>
            @if($order->coupon_code)
                Coupon Applied: <code>{{ $order->coupon_code }}</code>
            @endif
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Item / Silhouette</th>
                <th>Attributes</th>
                <th class="text-right">Price</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td><strong>{{ $item->product_name }}</strong></td>
                    <td style="color: #555;">
                        @if(is_array($item->variant_details))
                            Size: {{ $item->variant_details['size'] ?? '-' }} | Color: {{ $item->variant_details['color_name'] ?? '-' }}
                            @if(!empty($item->variant_details['sku']))
                                <br><small>SKU: {{ $item->variant_details['sku'] }}</small>
                            @endif
                        @else
                            Standard
                        @endif
                    </td>
                    <td class="text-right">@currency($item->unit_price)</td>
                    <td class="text-right">{{ $item->quantity }}</td>
                    <td class="text-right">@currency($item->total)</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div class="totals-row">
            <span>Subtotal:</span>
            <span>@currency($order->subtotal)</span>
        </div>
        @if($order->discount_amount > 0)
            <div class="totals-row" style="color: #b91c1c;">
                <span>Discount:</span>
                <span>-@currency($order->discount_amount)</span>
            </div>
        @endif
        <div class="totals-row">
            <span>Shipping:</span>
            <span>@currency($order->shipping_fee)</span>
        </div>
        <div class="totals-row total-final">
            <span>Total Due:</span>
            <span>@currency($order->total)</span>
        </div>
    </div>

    <div class="footer">
        Thank you for choosing Minimalist Atelier. For garment care instructions or bespoke inquiries, contact concierge@atelier.internal.
    </div>
</body>
</html>

