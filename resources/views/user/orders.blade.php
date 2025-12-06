<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    @include('user.partials.navbar')

    <div class="container">
        <h1 class="mb-4">My Orders</h1>

        @if($orders->isEmpty())
            <p>No orders yet.</p>
        @else
            <div class="accordion" id="ordersAccordion">
                @foreach($orders as $order)
                    <div class="accordion-item mb-3">
                        <h2 class="accordion-header" id="heading{{ $order->id }}">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $order->id }}">
                                Order #{{ $order->id }} — ₱{{ number_format($order->total_amount, 2) }} — Status: {{ $order->status }}
                            </button>
                        </h2>
                        <div id="collapse{{ $order->id }}" class="accordion-collapse collapse" data-bs-parent="#ordersAccordion">
                            <div class="accordion-body">
                                <ul class="list-group">
                                    @foreach($order->items as $item)
                                        <li class="list-group-item">
                                            {{ $item->product->product_name }} — Qty: {{ $item->quantity }} — ₱{{ number_format($item->price, 2) }}
                                        </li>
                                    @endforeach
                                </ul>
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
