<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('user.shop') }}">MyShop</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.shop') ? 'active' : '' }}" href="{{ route('user.shop') }}">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.orders') ? 'active' : '' }}" href="{{ route('user.orders') }}">Orders</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.delivery') ? 'active' : '' }}" href="{{ route('user.delivery') }}">Delivery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.payment') ? 'active' : '' }}" href="{{ route('user.payment') }}">Payment</a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-link nav-link" type="submit">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main container -->
    <div class="container">
        <h1 class="mb-4">Shop</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Category Filter -->
        <div class="mb-4">
            <a href="{{ route('user.shop') }}" class="btn btn-outline-dark {{ request()->category == null ? 'active' : '' }}">All</a>
            <a href="{{ route('user.shop', ['category' => 'Hand Bags']) }}" class="btn btn-outline-dark {{ request()->category == 'Hand Bags' ? 'active' : '' }}">Hand Bags</a>
            <a href="{{ route('user.shop', ['category' => 'Shoulder Bags']) }}" class="btn btn-outline-dark {{ request()->category == 'Shoulder Bags' ? 'active' : '' }}">Shoulder Bags</a>
            <a href="{{ route('user.shop', ['category' => 'Backpack']) }}" class="btn btn-outline-dark {{ request()->category == 'Backpack' ? 'active' : '' }}">Backpack</a>
            <a href="{{ route('user.shop', ['category' => 'Belt Bags']) }}" class="btn btn-outline-dark {{ request()->category == 'Belt Bags' ? 'active' : '' }}">Belt Bags</a>
        </div>

        <div class="row">
            @forelse($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        @if($product->product_image)
                            <img src="{{ asset('storage/'.$product->product_image) }}" class="card-img-top" alt="{{ $product->product_name }}">
                        @else
                            <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="No Image">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->product_name }}</h5>
                            <p class="card-text">Category: {{ $product->category }}</p>
                            <p class="card-text">Price: ₱{{ number_format($product->product_price, 2) }}</p>
                            <a href="{{ route('user.product.details', $product->id) }}" class="btn btn-primary mb-2">View Details</a>
                            <form action="{{ route('user.order.now', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success w-100">Order Now</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center">More products is available soon.</p>
            @endforelse
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
