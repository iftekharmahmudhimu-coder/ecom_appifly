<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payment Slip {{ $order->order_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 13px; color: #111827; }
        .wrap { border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px; }
        .top { width: 100%; margin-bottom: 8px; }
        .top td { vertical-align: top; }
        .right { text-align: right; }
        .title { font-size: 24px; font-weight: 700; text-align: right; margin: 12px 0; background: #f3f4f6; padding: 8px; }
        .section { border: 1px solid #e5e7eb; border-radius: 8px; padding: 10px; margin-bottom: 10px; }
        .section h3 { margin: 0 0 8px; font-size: 18px; }
        .row { width: 100%; }
        .row td { border: none; padding: 2px 0; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .items th, .items td { border: 1px solid #e5e7eb; padding: 7px; }
        .items th { background: #e5e7eb; text-align: left; }
        .text-right { text-align: right; }
        .total-line { font-weight: 700; }
    </style>
</head>
<body>
<div class="wrap">
    <table class="top">
        <tr>
            <td>
                <strong style="font-size: 22px;">Ready eCommerce</strong><br>
                <span style="color:#6b7280;">https://demo.readyecommerce.app</span>
            </td>
            <td class="right">
                <span style="color:#6b7280;">Business Address</span><br>
                Shyamoli, Muhammadpur, Dhaka<br>
                01711257498
            </td>
        </tr>
    </table>

    <div class="title">Payment Receipt</div>

    <div class="section">
        <h3>Payment Details</h3>
        <table class="row">
            <tr>
                <td><strong>Payment Method:</strong> {{ $order->payment_method }}</td>
                <td class="right"><strong>Paid Amount:</strong> ${{ number_format($summary['paid_amount'], 2) }}</td>
            </tr>
            <tr>
                <td><strong>Transaction ID:</strong> {{ $order->id }}</td>
                <td class="right"><strong>Due Amount:</strong> ${{ number_format($summary['due_amount'], 2) }}</td>
            </tr>
            <tr>
                <td><strong>Payment Status:</strong> {{ $summary['due_amount'] > 0 ? 'Pending' : 'Paid' }}</td>
                <td></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h3>Customer Details</h3>
        <table class="row">
            <tr>
                <td><strong>Name:</strong> {{ $order->user?->name ?? 'N/A' }}</td>
                <td><strong>Email:</strong> {{ $order->user?->email ?? 'N/A' }}</td>
                <td class="right"><strong>Phone:</strong> {{ $order->user?->phone ?? 'N/A' }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h3>Order Summary</h3>
        <table class="row" style="margin-bottom:8px;">
            <tr>
                <td><strong>Order ID:</strong> #{{ $order->order_number }}</td>
                <td><strong>Order Date:</strong> {{ $order->created_at->format('F d, Y') }}</td>
                <td class="right"><strong>Status:</strong> {{ ucfirst($order->status) }}</td>
            </tr>
        </table>

        <table class="items">
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="text-right">Quantity</th>
                    <th class="text-right">Price</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td class="text-right">{{ $item->quantity }}</td>
                        <td class="text-right">${{ number_format((float) $item->unit_price, 2) }}</td>
                        <td class="text-right">${{ number_format((float) $item->line_total, 2) }}</td>
                    </tr>
                @endforeach
                <tr><td colspan="3" class="text-right"><strong>Subtotal</strong></td><td class="text-right">${{ number_format($summary['sub_total'], 2) }}</td></tr>
                <tr><td colspan="3" class="text-right"><strong>Shipping</strong></td><td class="text-right">${{ number_format($summary['shipping'], 2) }}</td></tr>
                <tr><td colspan="3" class="text-right"><strong>VAT</strong></td><td class="text-right">${{ number_format($summary['vat_amount'], 2) }}</td></tr>
                <tr><td colspan="3" class="text-right"><strong>GST</strong></td><td class="text-right">${{ number_format($summary['gst_amount'], 2) }}</td></tr>
                <tr class="total-line"><td colspan="3" class="text-right">Grand Total</td><td class="text-right">${{ number_format($summary['grand_total'], 2) }}</td></tr>
            </tbody>
        </table>
    </div>

    <p style="text-align:center; color:#6b7280; margin-top: 20px;">If you have any questions, contact support@razinsoft.com</p>
</div>
</body>
</html>
