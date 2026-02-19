@extends('layouts.HomeHeaderFooter')

@section('content')
<!-- Breadcrumb Section Begin -->
<section class="breadcrumb-section set-bg" data-setbg="{{ asset('frontend/img/breadcrumb.jpg') }}">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2>Transaksi</h2>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->

<div class="container mt-5">
    <h3>Status Transaksi: {{ request()->input('StatusTransaksi') }}</h3>

    <form action="{{ route('statustransaksidenganfilter.index') }}" method="GET" class="mb-4">
        <div class="form-group">
            <select class="form-control" name="StatusTransaksi" onchange="this.form.submit()">
                <option selected disabled>Pilih Status</option>
                <option value="Pending" {{ request()->input('StatusTransaksi') == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Progress" {{ request()->input('StatusTransaksi') == 'Progress' ? 'selected' : '' }}>Progress</option>
                <option value="Accepted" {{ request()->input('StatusTransaksi') == 'Accepted' ? 'selected' : '' }}>Accepted</option>
                <option value="Declined" {{ request()->input('StatusTransaksi') == 'Declined' ? 'selected' : '' }}>Declined</option>
                <option value="Ternilai" {{ request()->input('StatusTransaksi') == 'Ternilai' ? 'selected' : '' }}>Ternilai</option>
            </select>
        </div>
    </form>

    <!-- <h3>{{ $user->UserNama }}</h3> -->
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
            <table class="table table-striped table-bordered" id="dataTable">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Nama Barang</th>
                        <th>Status</th>
                        <th>Jumlah</th>
                        <th>Tipe Pembayaran</th>
                        <th>Gambar Bukti Pembayaran</th>
                        <th>Komentar</th>
                        <th>Rating</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksis as $index => $transaksi)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $transaksi->user->UserNama }}</td>
                        <td>{{ $transaksi->barang->BarangNama }}</td>
                        <td>{{ $transaksi->TransaksiStatus }}</td>
                        <td>{{ $transaksi->TransaksiJumlah }}</td>
                        <td>{{ $transaksi->TransaksiTipePembayaran }}</td>
                        @if ($transaksi->TransaksiTipePembayaran != NULL)
                        <td class="text-center">
                            <img src="{{ asset('/storage/statustransaksi').'/'.$transaksi->TransaksiGambarBuktiPembayaran }}" class="rounded img-thumbnail" style="width: 150px">
                        </td>
                        @endif
                        <td>{{ $transaksi->TransaksiKomentar }}</td>
                        <td>{{ $transaksi->TransaksiRating }}</td>
                        <td>
                            @if ($user->UserRole === 'Penjual' && $transaksi->TransaksiStatus === 'Progress')
                            <form action="{{ route('statustransaksi.update', $transaksi->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="TransaksiStatus" value="Accepted">
                                <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-check"></i> Accept</button>
                            </form>

                            <form action="{{ route('statustransaksi.update', $transaksi->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="TransaksiStatus" value="Declined">
                                <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-times"></i> Decline</button>
                            </form>
                            @elseif ($user->UserRole === 'Pembeli' && $transaksi->TransaksiStatus === 'Pending')
                            <form action="{{ route('statustransaksi.editpembayaranget', $transaksi->id) }}" style="display: inline;">
                                <button type="submit" class="btn btn-info btn-sm"><i class="fas fa-upload"></i> UploadBukti</button>
                            </form>
                            @elseif ($user->UserRole === 'Pembeli' && $transaksi->TransaksiStatus === 'Accepted')
                            <form action="{{ route('statustransaksi.editpenilaianget', $transaksi->id) }}" style="display: inline;">
                                <button type="submit" class="btn btn-warning btn-sm"><i class="fas fa-star"></i> UploadPenilaian</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    {{ $transaksis->links() }}

    @if ($user->UserRole === 'Penjual')
    <a href="{{ route('penjual.index') }}" class="btn btn-primary btn-primary">Back</a>
    @elseif ($user->UserRole === 'Pembeli')
    <a href="{{ route('pembeli.index') }}" class="btn btn-primary btn-primary">Back</a>
    @elseif ($user->UserRole === 'Admin')
    <a href="{{ route('admin.index') }}" class="btn btn-primary btn-primary">Back</a>
    @endif
</div>
<script>
    //message with sweetalert
    @if(session('success'))
    Swal.fire({
        icon: "success",
        title: "BERHASIL",
        text: "{{ session('success') }}",
        showConfirmButton: false,
        timer: 2000
    });
    @elseif(session('error'))
    Swal.fire({
        icon: "error",
        title: "GAGAL!",
        text: "{{ session('error') }}",
        showConfirmButton: false,
        timer: 2000
    });
    @endif
</script>
@endsection