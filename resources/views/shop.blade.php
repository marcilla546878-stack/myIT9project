@extends('layouts.app')

@section('title', 'Shop')

@section('content')
<div class="container mt-5">

    <h2 class="mb-4">👜 Shop All Bags</h2>

    {{-- Category Filter --}}
    <form method="GET" action="{{ route('shop') }}" class="mb-4 d-flex w-50">
        <label class="me-2 mt-2">Category:</label>
        <select name="category" class="form-select me-2" required>
            <option value="">-- Select Category --</option>
            <option value="mans bag" {{ request('category') == 'mans bag' ? 'selected' : '' }}>Man's Bag</option>
            <option value="woman bag" {{ request('category') == 'woman bag' ? 'selected' : '' }}>Woman Bag</option>
        </select>
        <button type="submit" class="btn btn-dark">Filter</button>
    </form>

    <div class="row">
        @foreach($products as $p)
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <img src="{{ $p->product_image }}" class="card-img-top" style="height: 220px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $p->product_name }}</h5>
                        <p class="card-text">₱ {{ number_format($p->product_price, 2) }}</p>

                        <form action="{{ route('cart.add', $p->product_id) }}" method="POST">
                            @csrf
                            <button class="btn btn-dark w-100">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
