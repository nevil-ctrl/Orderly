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
        .footer {
            text-align: center;
            padding: 20px;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Подтверждение бронирования</h1>
        </div>
        <div class="content">
            <p>Здравствуйте, {{ $reservation->name }}!</p>
            <p>Ваше бронирование столика подтверждено. Детали бронирования:</p>
            
            <div class="info-row">
                <strong>Имя:</strong> {{ $reservation->name }}
            </div>
            <div class="info-row">
                <strong>Телефон:</strong> {{ $reservation->phone }}
            </div>
            <div class="info-row">
                <strong>Дата:</strong> {{ $reservation->date->format('d.m.Y') }}
            </div>
            <div class="info-row">
                <strong>Время:</strong> {{ $reservation->time ? (is_string($reservation->time) ? $reservation->time : date('H:i', strtotime($reservation->time))) : '' }}
            </div>
            <div class="info-row">
                <strong>Количество гостей:</strong> {{ $reservation->guests }}
            </div>
            <div class="info-row">
                <strong>Статус:</strong> {{ $reservation->status === 'pending' ? 'Ожидает подтверждения' : 'Подтверждено' }}
            </div>
            
            <p style="margin-top: 20px;">Мы свяжемся с вами для подтверждения бронирования.</p>
        </div>
        <div class="footer">
            <p>С уважением, команда ресторана</p>
        </div>
    </div>
</body>
</html>

