<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="icon" href="{{asset('images/R-Tech.png')}}">

    <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('fa/css/font-awesome.min.css')}}">

    <link rel="stylesheet" href="{{asset('css/app.css')}}">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
        <div class="container">
            <a href="#" class="navbar-brand font-weight-bold"><img src="{{asset('images/R-Tech.png')}}" class="logo" alt=""></a>

            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
            <form action="{{ route('products.shop') }}" method="GET" class="form-inline mx-auto search-box">
                <div class="input-group w-100">
                    <input type="text" name="search" class="form-control" placeholder="Recherche un produit...">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">
                            <i class="fa fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
                <ul class="navbar-nav ml-auto align-items-lg-center">
                <li class="nav-item">
                    <a href="{{ route('home') }}"
                    class="nav-link {{ request()->routeIs('home') ? 'active-menu' : '' }}">
                        Accueil
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('products.shop') }}"
                    class="nav-link {{ request()->routeIs('products.shop') ? 'active-menu' : '' }}">
                        Produits
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('contact') }}"
                    class="nav-link {{ request()->routeIs('contact') ? 'active-menu' : '' }}">
                        Contact
                    </a>
                </li>
                @auth
                    <li class="nav-item ml-lg-3">
                        <a href="{{ route('mypage') }}"
                        class="nav-link {{ request()->routeIs('mypage') ? 'active-menu' : '' }}">
                            Mon Compte
                        </a>
                    </li>
                @endauth

                <li class="nav-item position-relative ml-lg-3">
                    <a href="{{ route('cart.index') }}"
                    class="nav-link {{ request()->routeIs('cart.*') ? 'active-menu' : '' }}">
                        <i class="fa fa-shopping-cart fa-lg"></i>
                        <span id="cart-badge" class="badge badge-danger cart-badge">
                            {{ session('cart') ? count(session('cart')) : 0 }}
                        </span>
                    </a>
                </li>
                    <li class="nav-item ml-lg-3">
                        @auth
                       

                           
                                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button class="btn btn-primary btn-sm">
                                        <i class="fa fa-sign-out"></i> Déconnexion
                                    </button>
                                </form>
                            
                        
                        @else
                            <button class="btn btn-primary btn-sm" onclick="loginAlert()">
                                Connexion
                            </button>
                        @endauth
                    </li>
                    <li class="nav-item ml-lg-3">
                        @auth
                       
                            
                            <span class="mr-2 d-flex align-items-center">
                                <img src="{{ auth()->user()->avatar ?? asset('images/default-avatar.png') }}" 
                                    alt="avatar" class="rounded-circle" 
                                    style="width:30px; height:30px; object-fit:cover; margin-right:8px;">
                            
                            </span>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function loginAlert() {
            Swal.fire({
                title: 'Connexion sécurisée',
                html: `
                    <a href="/auth/google" class="google-btn">
                        <div class="google-icon-wrapper">
                            <img class="google-icon" src="https://developers.google.com/identity/images/g-logo.png"/>
                        </div>
                        <span class="btn-text"><b>Se connecter avec Google</b></span>
                    </a>

                    <p class="secure-text">
                        🔒 Connexion sécurisée via Google. 
                        Nous ne stockons jamais votre mot de passe.
                    </p>
                `,
                showConfirmButton: false,
                showCloseButton: false
            });
        }
    </script>
    <script src="{{asset('js/jquery-3.4.1.js')}}"></script>
    <script src="{{asset('js/bootstrap.bundle.min.js')}}"></script>
</html>