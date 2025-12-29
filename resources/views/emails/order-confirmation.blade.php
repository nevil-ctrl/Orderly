<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #e02424;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .content {
            background-color: #f9f9f9;
            padding: 20px;
        }
        .info-row {
            margin: 10px 0;
            padding: 10px;
            background-color: white;
            border-left: 3px solid #e02424;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #e02424;
            color: white;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #666;
            font-size: 12px;
        }
        .total {
            font-size: 18px;
            font-weight: bold;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Подтверждение заказа #{{ $order->id }}</h1>
        </div>
        <div class="content">
            <p>Здравствуйте{{ $order->user && $order->user->name ? ', ' . $order->user->name : '' }}!</p>
            <p>Ваш заказ успешно оформлен. Детали заказа:</p>
            
            <div class="info-row">
                <strong>Номер заказа:</strong> #{{ $order->id }}
            </div>
            <div class="info-row">
                <strong>Тип заказа:</strong> {{ $order->type === 'delivery' ? 'Доставка' : 'Самовывоз' }}
            </div>
            @if($order->address)
            <div class="info-row">
                <strong>Адрес доставки:</strong> {{ $order->address }}
            </div>
            @endif
            <div class="info-row">
                <strong>Телефон:</strong> {{ $order->phone }}
            </div>
            <div class="info-row">
                <strong>Статус:</strong> {{ $order->status === 'new' ? 'Новый' : $order->status }}
            </div>
            
            <h3 style="margin-top: 20px;">Состав заказа:</h3>
            <table>
                <thead>
                    <tr>
                        <th>Товар</th>
                        <th>Количество</th>
                        <th>Цена</th>
                        <th>Сумма</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->price, 0, ',', ' ') }} ₽</td>
                        <td>{{ number_format($item->price * $item->quantity, 0, ',', ' ') }} ₽</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div class="total">
                Итого: {{ number_format($order->total, 0, ',', ' ') }} ₽
            </div>
            
            <p style="margin-top: 20px;">Спасибо за ваш заказ! Мы свяжемся с вами для уточнения деталей.</p>
        </div>
        <div class="footer">
            <p>С уважением, команда ресторана</p>
        </div>
    </div>
</body>
</html>

