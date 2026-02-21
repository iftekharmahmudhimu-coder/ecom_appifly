<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->order_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 13px; color: #1f2937; }
        .card { border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px; margin-bottom: 14px; }
        .header { width: 100%; }
        .header td { vertical-align: top; }
        .right { text-align: right; }
        .title { font-size: 22px; font-weight: 700; margin-bottom: 6px; }
        .meta { color: #6b7280; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; border: 1px solid #e5e7eb; }
        th { background: #3346a3; color: #fff; font-weight: 700; }
        .totals td { border: none; padding: 5px 0; }
        .totals .label { text-align: left; }
        .totals .val { text-align: right; }
        .grand { font-size: 16px; font-weight: 700; }
    </style>
</head>
<body>
    <table class="header" style="margin-bottom: 10px;">
        <tr>
            <td>
                <div class="title">ReadyEcommerce</div>
                <div class="meta">https://demo.readyecommerce.app</div>
                <div class="meta">support@razinsoft.com</div>
                <div class="meta">01711257498</div>
            </td>
            <td class="right">
                <div class="meta">Business Address</div>
                <div>Shyamoli, Muhammadpur, Dhaka</div>
            </td>
        </tr>
    </table>

    <div class="card">
        <table style="border: none; width: 100%;">
            <tr>
                <td style="border: none; width: 70%; vertical-align: top;">
                    <strong>Bill To:</strong><br>
                    {{ $order->user?->name ?? 'N/A' }}<br>
                    Address: {{ $order->user?->address ?? 'N/A' }}<br>
                    Email: {{ $order->user?->email ?? 'N/A' }}<br>
                    Phone: {{ $order->user?->phone ?? 'N/A' }}
                </td>
                <td style="border: none; width: 30%; text-align: right; vertical-align: top;">
                    <div class="meta">Invoice of ($)</div>
                    <div style="font-size: 30px; font-weight: 700;">{{ number_format($summary['grand_total'], 2) }}</div>
                    <div class="meta" style="margin-top: 6px;">#{{ $order->order_number }}</div>
                </td>
            </tr>
        </table>
    </div>

    <table style="margin-bottom: 12px; border: none;">
        <tr>
            <td style="border: none;"><strong>Payment Method</strong><br>{{ $order->payment_method }}</td>
            <td style="border: none;"><strong>Invoice Number</strong><br>#{{ $order->order_number }}</td>
            <td style="border: none;"><strong>Invoice Date</strong><br>{{ now()->format('d M, Y') }}</td>
            <td style="border: none;"><strong>Order Date</strong><br>{{ $order->created_at->format('d M, Y') }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th style="width: 6%;">Item</th>
                <th>Item Name</th>
                <th style="width: 12%;">Rate</th>
                <th style="width: 12%;">Quantity</th>
                <th style="width: 10%;">Size</th>
                <th style="width: 10%;">Color</th>
                <th style="width: 12%;">Price</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->product_name }}</td>
                    <td style="text-align: right;">${{ number_format((float) $item->unit_price, 2) }}</td>
                    <td style="text-align: right;">{{ $item->quantity }}</td>
                    <td style="text-align: center;">{{ $item->size_name ?: '--' }}</td>
                    <td style="text-align: center;">{{ $item->color_name ?: '--' }}</td>
                    <td style="text-align: right;">${{ number_format((float) $item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals" style="width: 45%; margin-left: auto; margin-top: 14px;">
        <tr><td class="label">Sub Total</td><td class="val">${{ number_format($summary['sub_total'], 2) }}</td></tr>
        <tr><td class="label">Delivery Charge</td><td class="val">${{ number_format($summary['shipping'], 2) }}</td></tr>
        <tr><td class="label">VAT</td><td class="val">${{ number_format($summary['vat_amount'], 2) }}</td></tr>
        <tr><td class="label">GST</td><td class="val">${{ number_format($summary['gst_amount'], 2) }}</td></tr>
        <tr class="grand"><td class="label">Total Amount</td><td class="val">${{ number_format($summary['grand_total'], 2) }}</td></tr>
    </table>
</body>
</html>
