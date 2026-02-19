@extends('layouts.HomeHeaderFooter')

@section('content')
@include('welcome')
@endsection
<!DOCTYPE html>
<html>
<head>
    <title>Pembeli Dashboard</title>
</head>
{{$user->UserNama}}
<body>
    <h1>Welcome to the Pembeli Dashboard</h1>
    <form action="{{ route('profile.index') }}" method="GET" style="display: inline;">
        <button type="submit">Mengelola Profil</button>
    </form>
    <form action="{{ route('pembeli.melakukantransaksi.index') }}" method="GET" style="display: inline;">
        <button type="submit">Melakukan Transaksi</button>
    </form>
    <form action="{{ route('statustransaksi.index') }}" method="GET" style="display: inline;">
        <button type="submit">Status Transaksi</button>
    </form>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: inline;">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>

