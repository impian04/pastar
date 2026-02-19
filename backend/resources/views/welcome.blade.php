@extends('layouts.HomeHeaderFooter')

@section('content')

<!-- Hero Section Begin -->

<!-- Hero Section End -->

<!-- Breadcrumb Section Begin -->
<section class="mb-5">
    <div class="container">
        <div class="hero__item set-bg" data-setbg="{{ asset('frontend/img/hero/banner.jpg') }}" style="background-image: url('{{ asset('frontend/img/hero/banner.jpg') }}');">
            <div class="hero__text">
                <span>FRUIT FRESH</span>
                <h2>Vegetable <br>100% Organic</h2>
                <p>Free Pickup and Delivery Available</p>
                <a href="#" class="primary-btn">SHOP NOW</a>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->

<!-- Categories Section Begin -->

<!-- Categories Section End -->

<!-- Featured Section Begin -->
<section class="featured spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>Katalog Produk</h2>
                </div>
            </div>
        </div>
        <div class="row featured__filter" id="MixItUpC1AFED">
            @forelse ($barangs as $barang)
            <div class="col-lg-3 col-md-4 col-sm-6 mix oranges fresh-meat">
                <div class="featured__item">
                    <div class="featured__item__pic set-bg" data-setbg="{{ asset('/storage/penjual/mengelolabarang/'.$barang->BarangGambar) }}" style="background-image: url(&quot;{{ asset('/storage/penjual/mengelolabarang/'.$barang->BarangGambar) }}&quot;);">
                        <ul class="featured__item__pic__hover">
                            <li>
                                @auth
                                <a href="{{ route('pembeli.melakukantransaksi.create', $barang->id) }}">
                                    <i class="fa fa-info-circle"></i>
                                </a>
                                @else
                                <a href="{{ route('auth.login') }}">
                                    <i class="fa fa-info-circle"></i>
                                </a>
                                @endauth
                            </li>
                        </ul>
                    </div>
                    <div class="featured__item__text">
                        <h6><a href="#">{{ $barang->BarangNama }}</a></h6>
                        <h5>{{ $barang->BarangHarga }}</h5>
                    </div>
                </div>
            </div>
            @empty
            @endforelse
        </div>
    </div>
</section>
<!-- Featured Section End -->

<!-- Banner Begin -->

<!-- Banner End -->

@endsection

<!-- <a href="{{ route('auth.register') }}" class="btn btn-sm btn-dark">Register</a>
<a href="{{ route('auth.login') }}" class="btn btn-sm btn-dark">Login</a> -->