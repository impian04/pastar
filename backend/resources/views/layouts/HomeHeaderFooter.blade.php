<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Ogani Template">
    <meta name="keywords" content="Ogani, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>PASTAR</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;900&amp;display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('frontend/css/font-awesome.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('frontend/css/elegant-icons.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('frontend/css/nice-select.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('frontend/css/jquery-ui.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('frontend/css/owl.carousel.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('frontend/css/slicknav.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}" type="text/css">

    <!-- Datatables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">

</head>

<body class="">
    <!-- Page Preloder -->
    <div id="preloder" style="display: none;">
        <div class="loader" style="display: none;"></div>
    </div>

    <!-- Humberger Begin -->
    <div class="humberger__menu__overlay"></div>
    <div class="humberger__menu__wrapper">
        <div class="humberger__menu__logo">
            <a href="#"><img src="{{ asset('frontend/img/logo.png') }}" alt=""></a>
        </div>
        <div class="humberger__menu__widget">
            @if(Auth::check())
            <div class="header__top__right__language header__top__right__auth">
                <a class="d-inline" href="{{ route('profile.index') }}">
                    <i class="fa fa-user"></i> {{ Auth::user()->UserNama }}
                </a>
            </div>
            <div class="header__top__right__auth">
                <a href="{{ route('auth.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fa fa-sign-out"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
            @else
            <div class="header__top__right__language">
                <div class="header__top__right__auth">
                    <a href="{{ route('auth.login') }}"><i class="fa fa-user"></i> Login</a>
                </div>
            </div>
            <div class="header__top__right__auth" style="margin-left: 20px">
                <a href="{{ route('auth.register') }}"><i class="fa fa-user"></i> Register</a>
            </div>
            @endif
        </div>
        <nav class="humberger__menu__nav mobile-menu">
            <ul>
                <li class="nav-link {{ request()->routeIs('index.*') ? 'active' : '' }}"><a href="{{ route('index') }}">Home</a></li>
                <li class="nav-link {{ request()->routeIs('statustransaksi.*') ? 'active' : '' }}"><a href="{{ route('statustransaksi.index') }}">Transaksi</a></li>
            </ul>
        </nav>
        <div id="mobile-menu-wrap">
            <div class="slicknav_menu"><a href="#" aria-haspopup="true" role="button" tabindex="0" class="slicknav_btn slicknav_collapsed" style="outline: none;"><span class="slicknav_menutxt">MENU</span><span class="slicknav_icon"><span class="slicknav_icon-bar"></span><span class="slicknav_icon-bar"></span><span class="slicknav_icon-bar"></span></span></a>
                <nav class="slicknav_nav slicknav_hidden" aria-hidden="true" role="menu" style="display: none;">
                    <ul>
                        <li class="nav-link {{ request()->routeIs('index.*') ? 'active' : '' }}"><a href="{{ route('index') }}" role="menuitem">Home</a></li>
                        <li class="nav-link {{ request()->routeIs('statustransaksi.*') ? 'active' : '' }}"><a href="{{ route('statustransaksi.index') }}" role="menuitem">Transaksi</a></li>
                    </ul>
                </nav>
            </div>
        </div>

        <div class="humberger__menu__contact">
            <ul>
                <li><i class="fa fa-envelope"></i> pastar@gmail.com</li>
                <li>Pasar Tradisional Online</li>
            </ul>
        </div>
    </div>
    <!-- Humberger End -->

    <!-- Header Section Begin -->
    <header class="header">
        <div class="header__top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-6">
                        <div class="header__top__left">
                            <ul>
                                <li>
                                    <i class="fa fa-envelope"></i>
                                    pastar@gmail.com
                                </li>
                                <li>Pasar Tradisional Online</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="header__top__right">
                            @if(Auth::check())
                            <div class="header__top__right__language header__top__right__auth">
                                <a class="d-inline" href="{{ route('profile.index') }}">
                                    <i class="fa fa-user"></i> {{ Auth::user()->UserNama }}
                                </a>
                            </div>
                            <div class="header__top__right__auth">
                                <a href="{{ route('auth.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fa fa-sign-out"></i> Logout
                                </a>
                                <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </div>
                            @else
                            <div class="header__top__right__language header__top__right__auth">
                                <a class="d-inline" href="{{ route('auth.login') }}"><i class="fa fa-user"></i> Login</a>
                            </div>
                            <div class="header__top__right__auth">
                                <a href="{{ route('auth.register') }}"><i class="fa fa-user"></i> Register</a>
                            </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="header__logo">
                        <a href="{{ route('index') }}"><img src="{{ asset('frontend/img/logo.png') }}" alt=""></a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <nav class="header__menu">
                        <ul>
                            <li class="nav-link {{ request()->routeIs('index.*') ? 'active' : '' }}">
                                <a href="{{ route('index') }}">Home</a>
                            </li>
                            <li class="nav-link {{ request()->routeIs('statustransaksi.*') ? 'active' : '' }}"><a href="{{ route('statustransaksi.index') }}">Transaksi</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
            <div class="humberger__open">
                <i class="fa fa-bars"></i>
            </div>
        </div>
    </header>
    <!-- Header Section End -->

    @yield('content')

    <!-- Footer Section Begin -->
    <footer class="footer spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="footer__about">
                        <div class="footer__about__logo">
                            <img src="{{ asset('frontend/img/logo.png') }}" alt="" style="width: 25%;">
                        </div>
                        <a href="{{ route('carabelanja.show') }}" class="site-btn">Panduan Cara Belanja</a>
                        <div class="footer__copyright">
                            <p>©2024 PARTAS | All Right Reserved.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer Section End -->

    <!-- Js Plugins -->
    <script src="{{ asset('frontend/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.slicknav.js') }}"></script>
    <script src="{{ asset('frontend/js/mixitup.min.js') }}"></script>
    <script src="{{ asset('frontend/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('frontend/js/main.js') }}"></script>

    <!-- Datatables -->
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable();
        });
    </script>

</body>

</html>