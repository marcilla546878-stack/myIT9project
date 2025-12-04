<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'The Bag Boutique')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Styles -->
    <style>
        body {
            background-color: #f8f9fa;
        }
        .nav-brand {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .footer {
            background: #111;
            color: #bbb;
            padding: 30px 0;
        }
        .footer a {
            color: #eaeaea;
            text-decoration: none;
        }
        .footer a:hover {
            text-decoration: underline;
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">

            <a class="navbar-brand" href="{{ route('home') }}">
                MyShop
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                    data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav me-auto">

                    {{-- PUBLIC LINKS --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('shop') }}">Shop</a>
                    </li>

                    {{-- USER LOGGED IN --}}
                    @auth

                        {{-- ADMIN ONLY MENU --}}
                        @if(auth()->user()->role === 'admin')

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                    Admin Dashboard
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.products.index') }}">
                                    Manage Products
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.orders') }}">
                                    All Orders
                                </a>
                            </li>

                        @else

                            {{-- NORMAL USER MENU --}}
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('orders.index') }}">
                                    My Orders
                                </a>
                            </li>

                        @endif

                    @endauth

                </ul>

                {{-- RIGHT SIDE (AUTH) --}}
                <ul class="navbar-nav">

                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Register</a>
                        </li>
                    @endguest

                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('profile') }}">
                                {{ auth()->user()->firstname }}
                            </a>
                        </li>

                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="btn btn-danger btn-sm">
                                    Logout
                                </button>
                            </form>
                        </li>
                    @endauth

                </ul>

            </div>
        </div>
</nav>

<!-- Page Content -->
<main>
    @yield('content')
</main>

<!-- Footer -->
<footer class="footer mt-5">
    <div class="container text-center">
        <p class="mb-1">© {{ date('Y') }} The Bag Boutique. All Rights Reserved.</p>
        <p>
            <a href="#">Privacy Policy</a> • 
            <a href="#">Terms of Service</a> • 
            <a href="#">Support</a>
        </p>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>

