<!-- <!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>
    <h1>Welcome to the Admin Dashboard</h1>
    <form action="{{ route('profile.index') }}" method="GET" style="display: inline;">
        <button type="submit">Mengelola Profil</button>
    </form>
    <form action="{{ route('admin.mengelolaakun.index') }}" method="GET" style="display: inline;">
        <button type="submit">Mengelola Akun</button>
    </form>
    <form action="{{ route('admin.validasibarang.index') }}" method="GET" style="display: inline;">
        <button type="submit">Validasi Barang</button>
    </form>
    <form action="{{ route('statustransaksi.index') }}" method="GET" style="display: inline;">
        <button type="submit">Status Transaksi</button>
    </form>
    <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" style="display: inline;">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html> -->
<!-- <!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body> -->

@extends('layouts.AdminHeaderFooter')

@section('content')
    <h1>Welcome to the Admin Dashboard</h1>
    <!-- <form action="{{ route('profile.index') }}" method="GET" style="display: inline;">
        <button type="submit">Mengelola Profil</button>
    </form>
    <form action="{{ route('admin.mengelolaakun.index') }}" method="GET" style="display: inline;">
        <button type="submit">Mengelola Akun</button>
    </form>
    <form action="{{ route('admin.validasibarang.index') }}" method="GET" style="display: inline;">
        <button type="submit">Validasi Barang</button>
    </form>
    <form action="{{ route('statustransaksi.index') }}" method="GET" style="display: inline;">
        <button type="submit">Status Transaksi</button>
    </form>
    <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" style="display: inline;">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html> -->
<main class="main-content position-relative border-radius-lg ">
    <!-- Navbar -->
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl " id="navbarBlur" data-scroll="false">
     
      </div>
    </nav>
    <!-- End Navbar -->
    <div class="container-fluid py-4">
      <div class="row">
        <div class="col-xl-6 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <div class="card-body p-3">
              <div class="row">
                <div class="col-8">
                  <div class="numbers">
                    <p class="text-sm mb-0 text-uppercase font-weight-bold">Jumlah Akun</p>
                    <h5 class="font-weight-bolder">
                      $53,000
                    </h5>
                    <p class="mb-0">
                      <span class="text-success text-sm font-weight-bolder">+55%</span>
                      since yesterday
                    </p>
                  </div>
                </div>
                <div class="col-4 text-end">
                 
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-6 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <div class="card-body p-3">
              <div class="row">
                <div class="col-8">
                  <div class="numbers">
                    <p class="text-sm mb-0 text-uppercase font-weight-bold">Jumlah Produk</p>
                    <h5 class="font-weight-bolder">
                      2,300
                    </h5>
                    <p class="mb-0">
                      <span class="text-success text-sm font-weight-bolder">+3%</span>
                      since last week
                    </p>
                  </div>
                </div>
                <div class="col-4 text-end">
                  
                </div>
              </div>
            </div>
          </div>
        </div>


      </div>
      </div>
      
    </div>
  </main>


@endsection
