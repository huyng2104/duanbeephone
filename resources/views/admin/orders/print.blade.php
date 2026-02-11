<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đơn hàng #{{ $order->id }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            color: #111;
        }

        .row-subtotal td {
            background: #eff6ff;
        }

        .row-shipping td {
            background: #ecfeff;
        }

        .row-discount td {
            background: #f5f3ff;
        }

        .total-row td {
            background: #f9fafb;
            font-weight: bold;
        }

        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .title {
            font-size: 22px;
            font-weight: bold;
        }

        .subtitle {
            color: #4b5563;
            font-size: 12px;
        }

        .section {
            margin: 12px 0 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #e5e7eb;
            padding: 6px 8px;
        }

        th {
            background: #f3f4f6;
            text-align: left;
        }

        .text-right {
            <td><span class="label label-payment">Thanh toán:</span> {
                    {
                    $paymentMethodText
                }
            }

            </td><td><span class="label label-payment">TT thanh toán:</span> {
                    {
                    $paymentStatusText
                }
            }

            </td>.meta td {
                border: none;
                padding: 3px 0;
            }

            .label {
                font-weight: bold;
                display: inline-block;
                min-width: 110px;
            }

            .label-customer {
                color: #2563eb;
            }

            .label-contact {
                color: #0ea5e9;
            }

            .label-shipping {
                color: #10b981;
            }

            .label-payment {
                color: #f59e0b;
            }

            .label-coupon {
                color: #8b5cf6;
            }

            .label-note {
                color: #ef4444;
            }

            .row-subtotal td {
                background: #eff6ff;
            }

            .row-shipping td {
                background: #ecfeff;
            }

            .row-discount td {
                background: #f5f3ff;
            }

            .total-row td {
                background: #f9fafb;
                font-weight: bold;
            }
    </style>
</head>

<body>
    @php
    $paymentMethodLabels = [
    'cod' => 'COD',
    'wallet' => 'Ví',
    'vnpay' => 'VNPay',
    'momo' => 'MoMo',
    'zalopay' => 'ZaloPay',
    ];
    $paymentStatusLabels = [
    'pending' => 'Chờ xử lý',
    'completed' => 'Hoàn thành',
    'failed' => 'Thất bại',
    'cancelled' => 'Đã hủy',
    ];
    $paymentMethod = $order->payment_method ?? '-';
    $paymentStatus = $order->payment_status ?? '-';
    $paymentMethodText = $paymentMethodLabels[$paymentMethod] ?? $paymentMethod;
    $paymentStatusText = $paymentStatusLabels[$paymentStatus] ?? $paymentStatus;
    @endphp
    <div class="header">
        <div>
            <div class="title">HÓA ĐƠN #{{ $order->id }}</div>
            <div class="subtitle">Ngày tạo: {{ $order->created_at->format('d/m/Y H:i') }}</div>
            <div class="subtitle">Trạng thái: {{ $order->status_label }}</div>
        </div>
        <div>
            <div><strong>Jenaquyanh</strong></div>
            <div class="subtitle">Hotline: 0123 456 789</div>
            <div class="subtitle">Địa chỉ: 123 Đường Mỹ Phẩm, TP.HCM</div>
        </div>
    </div>

    <div class="section">
        <table class="meta">
            <tr>
                <td><span class="label label-customer">Khách hàng:</span> {{ $order->user->name ?? 'N/A' }}</td>
                <td><span class="label label-contact">Email:</span> {{ $order->user->email ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td><span class="label label-shipping">Người nhận:</span> {{ $order->shipping_name ?? '-' }}</td>
                <td><span class="label label-shipping">SĐT nhận:</span> {{ $order->shipping_phone ?? '-' }}</td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="label label-shipping">Địa chỉ giao:</span>
                    {{ $order->shipping_address_line ?? '-' }}
                    @if($order->shipping_ward) , {{ $order->shipping_ward }} @endif
                    @if($order->shipping_district) , {{ $order->shipping_district }} @endif
                    @if($order->shipping_province) , {{ $order->shipping_province }} @endif
                </td>
            </tr>
            <tr>
                <td><span class="label label-payment">Thanh toán:</span> {{ $order->payment_method ?? '-' }}</td>
                <td><span class="label label-payment">TT thanh toán:</span> {{ $order->payment_status ?? '-' }}</td>
            </tr>
            <tr>
                <td><span class="label label-coupon">Mã giảm giá:</span> {{ $order->coupon_code ?? '-' }}</td>
                <td><span class="label label-note">Ghi chú:</span> {{ $order->notes ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th>Sản phẩm</th>
                <th class="text-right">Số lượng</th>
                <th class="text-right">Giá</th>
                <th class="text-right">Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td class="text-right">{{ $item->quantity }}</td>
                <td class="text-right">{{ number_format($item->price, 0) }} đ</td>
                <td class="text-right">{{ number_format($item->quantity * $item->price, 0) }} đ</td>
            </tr>
            @endforeach
            <tr class="row-subtotal">
                <td colspan="3" class="text-right">Tạm tính</td>
                <td class="text-right">{{ number_format($order->subtotal ?? 0, 0) }} đ</td>
            </tr>
            <tr class="row-shipping">
                <td colspan="3" class="text-right">Phí vận chuyển</td>
                <td class="text-right">{{ number_format($order->shipping_fee ?? 0, 0) }} đ</td>
            </tr>
            <tr class="row-discount">
                <td colspan="3" class="text-right">Giảm giá</td>
                <td class="text-right">-{{ number_format($order->discount_amount ?? 0, 0) }} đ</td>
            </tr>
            <tr class="total-row">
                <td colspan="3" class="text-right">Tổng cộng</td>
                <td class="text-right">{{ number_format($order->total_price, 0) }} đ</td>
            </tr>
        </tbody>
    </table>
</body>

</html>