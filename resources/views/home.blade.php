@extends('layouts.app')

@section('title', 'Welcome to The Bag Boutique')

@section('content')

<div class="p-5 mb-4 text-white rounded-3" 
     style="background: url('https://img.lovepik.com/bg/20240225/Immerse-in-Online-Shopping-Experience-Stylish-3D-Rendered-Boutique-Bags_3701511_wh1200.jpg') center/cover no-repeat;">
    <div class="container py-5 text-center">
        <h1 class="display-4 fw-bold">The Bag Boutique</h1>
        <p class="fs-5">Discover elegant, trendy, and premium bags crafted for every occasion.</p>
        <a href="{{ route('shop') }}" class="btn btn-light btn-lg mt-3">
            Shop Now 👜
        </a>
    </div>
</div>

{{-- Featured Categories --}}
<div class="container mt-5">
    <h3 class="fw-bold text-center mb-4">Shop by Category</h3>

    <div class="row g-4">
        <div class="col-md-3">
            <a href="{{ route('shop', ['category' => 'Hand Bags']) }}" class="text-decoration-none">
                <div class="card shadow-sm">
                    <img src="https://cdn-images.farfetch-contents.com/20/22/14/24/20221424_51743594_600.jpg"
                         class="card-img-top"
                         style="height: 240px; object-fit: cover;"
                         alt="Hand Bags">
                    <div class="card-body text-center">
                        <h5 class="card-title text-dark">Hand Bags</h5>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="{{ route('shop', ['category' => 'Shoulder Bags']) }}" class="text-decoration-none">
                <div class="card shadow-sm">
                    <img src="https://coach.scene7.com/is/image/Coach/cv934_imblk_a0?$imageRec$"
                         class="card-img-top"
                         style="height: 240px; object-fit: cover;"
                         alt="Shoulder Bags">
                    <div class="card-body text-center">
                        <h5 class="card-title text-dark">Shoulder Bags</h5>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="{{ route('shop', ['category' => 'Backpacks']) }}" class="text-decoration-none">
                <div class="card shadow-sm">
                    <img src="https://www.nomatic.com/cdn/shop/files/EDBK25-OLV-02_Backpack20L_NOMATIC_ECOMM_Main.png?v=1762198160&width=1024"
                         class="card-img-top"
                         style="height: 240px; object-fit: cover;"
                         alt="Backpacks">
                    <div class="card-body text-center">
                        <h5 class="card-title text-dark">Backpacks</h5>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="{{ route('shop', ['category' => 'Belt Bags']) }}" class="text-decoration-none">
                <div class="card shadow-sm">
                    <img src="https://m.media-amazon.com/images/I/71A--DHlcBL._AC_UY1000_.jpg"
                         class="card-img-top"
                         style="height: 240px; object-fit: cover;"
                         alt="Belt Bags">
                    <div class="card-body text-center">
                        <h5 class="card-title text-dark">Belt Bags</h5>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>


{{-- Featured Products --}}
<div class="container mt-5">
    <h3 class="fw-bold text-center mb-4">Featured Products</h3>

    @if(isset($products) && count($products) > 0)
        <div class="row g-4">
            @foreach($products as $product)
                <div class="col-md-3">
                    <div class="card shadow-sm">
                        <img src="{{ $product->product_image }}" class="card-img-top" style="height:220px; object-fit:cover;">
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->product_name }}</h5>
                            <p class="card-text text-muted">₱{{ number_format($product->product_price, 2) }}</p>

                            <a href="#" class="btn btn-dark w-100">View Details</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-center text-muted"></p>
    @endif
</div>

@endsection
