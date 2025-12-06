<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Status</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    @include('user.partials.navbar')

    <div class="container">
        <h1 class="mb-4">Payment Status</h1>

        @if($payments->isEmpty())
            <p>No payment records yet.</p>
        @else
            <div class="row">
                @foreach($payments as $payment)
                    <div class="col-md-4 mb-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">Order #{{ $payment->order->id }}</h5>
                                <p class="card-text">Amount: ₱{{ number_format($payment->order->total_amount, 2) }}</p>
                                <p class="card-text">Payment Status: <strong>{{ $payment->payment_status }}</strong></p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
