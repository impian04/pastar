<!-- <!DOCTYPE html>
<html>

<head>
    <title>Penjual Dashboard</title>
</head>

<body>
    <h1>Welcome to the Penjual Dashboard</h1>
    <form action="{{ route('profile.index') }}" method="GET" style="display: inline;">
        <button type="submit">Mengelola Profil</button>
    </form>
    <form action="{{ route('penjual.mengelolabarang.index') }}" method="GET" style="display: inline;">
        <button type="submit">Mengelola Barang</button>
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
    <title>Penjual Dashboard</title>
</head>
<body> -->
@extends('layouts.PenjualHeaderFooter')

@section('content')
    <h1>Welcome to the Penjual Dashboard</h1>
    <!-- <form action="{{ route('profile.index') }}" method="GET" style="display: inline;">
        <button type="submit">Mengelola Profil</button>
    </form>
    <form action="{{ route('penjual.mengelolabarang.index') }}" method="GET" style="display: inline;">
        <button type="submit">Mengelola Barang</button>
    </form> 
    <form action="{{ route('statustransaksi.index') }}" method="GET" style="display: inline;">
        <button type="submit">Status Transaksi</button>
    </form> 
    <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" style="display: inline;"> 
        @csrf
         <button type="submit">Logout</button> 
    </form>
</body>
</html>-->

@endsection