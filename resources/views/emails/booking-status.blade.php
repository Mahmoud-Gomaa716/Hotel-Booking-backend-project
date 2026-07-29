<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Status</title>
</head>
<body>
    <h2>Hello {{ $booking->user->name }}</h2>

    @if($status === 'approved')
        <p>Your booking has been <strong style="color:green;">APPROVED</strong> ✅</p>
    @else
        <p>Your booking has been <strong style="color:red;">REJECTED</strong></p>
    @endif

    <p>
        Booking Details: <br>
        Room ID: {{ $booking->room_id }} <br>
        Guests: {{ $booking->guests }} <br>
        Nights: {{ $booking->nights }} <br>
        Total Price: ${{ $booking->total_price }}
    </p>

    <p>Thank you for using our hotel booking system 😊</p>
</body>
</html>
