<!doctype html>
<html>

<head>
    <meta charset="utf-8">
</head>

<body>
    <h2>Payment Received</h2>
    <p>Hi {{ $order->customer->name }},</p>
    <p>We have received payment for your order <strong>#{{ $order->id }}</strong>. Thank you!</p>
    <p>Amount: {{ number_format($order->grand_total, 2) }} {{ strtoupper($order->currency) }}</p>
    <p>We will start processing your order and update you soon.</p>
    <p>Regards,<br />KARKHANA</p>
</body>

</html>