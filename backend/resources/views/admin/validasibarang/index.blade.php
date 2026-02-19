<!-- <!DOCTYPE html>
<html>

<head>
    <title>Status Barang</title>
</head>

<body> -->
@extends('layouts.AdminHeaderFooter')

@section('content')

<div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
    <h1>Status Barang{{ request()->input('BarangValidasiAdmin') }}</h1>

    <form action="{{ route('admin.validasibarangdenganfilter.index') }}" method="GET">
        <div class="form-group mb-3">
            <select class="form-control" name="BarangValidasiAdmin" onchange="this.form.submit()">
                <option selected disabled>Pilih Status</option>
                <option value="Pending" {{ request()->input('BarangValidasiAdmin') == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Accepted" {{ request()->input('BarangValidasiAdmin') == 'Accepted' ? 'selected' : '' }}>Accepted</option>
                <option value="Declined" {{ request()->input('BarangValidasiAdmin') == 'Declined' ? 'selected' : '' }}>Declined</option>
            </select>
        </div>
    </form>
    <table border="1">
    <thead>
        <tr>
            {{-- <th scope="col">BarangID</th> --}}
            <th scope="col">Nomor</th>
            <th scope="col">BarangNama</th>
            <th scope="col">BarangHarga</th>
            <th scope="col">BarangDeskripsi</th>
            <th scope="col">BarangGambar</th>
            <th scope="col">CreatedAt</th>
            <th scope="col">UpdatedAt</th>
            <th scope="col" style="width: 20%">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($barangs as $index => $barang)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $barang->BarangNama }}</td>
                <td>{{ $barang->BarangHarga }}</td>
                <td>{{ $barang->BarangDeskripsi }}</td>
                <td class="text-center">
                    <img src="{{ asset('/storage/penjual/mengelolabarang/'.$barang->BarangGambar) }}" class="rounded" style="width: 150px">
                </td>
                <td>{{ $barang->created_at }}</td>
                <td>{{ $barang->updated_at }}</td>
                @if($barang->BarangValidasiAdmin == 'Pending')
                    <td class="text-center">
                        <form action="{{ route('admin.validasibarang.updateaccept', $barang->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-sm btn-success">Accept</button>
                        </form>
                        <form action="{{ route('admin.validasibarang.updatedecline', $barang->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-sm btn-danger">Decline</button>
                        </form>
                    </td>
                @endif
            </tr>
        @empty
            <tr>
                <td colspan="8">No records found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

    {{ $barangs->links() }}
    <a href="{{ route('admin.index') }}" class="btn btn-sm btn-primary mt-3"> Back </a>
    </div>
    </div>
    </div>
    </div>
    </div>
</body>
@endsection

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // message with sweetalert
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

</html>
