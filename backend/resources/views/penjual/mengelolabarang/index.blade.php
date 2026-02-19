@extends('layouts.PenjualHeaderFooter')

@section('content')

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div>
                <h3 class="text-center my-4">Data Barang</h3>
            </div>
            <form action="{{ route('penjual.mengelolabarangdenganfilter.index') }}" method="GET">
                <div class="form-group mb-3">
                    <select class="form-control" name="BarangValidasiAdmin" onchange="this.form.submit()">
                        <option selected disabled>Pilih Status</option>
                        <option value="Pending" {{ request()->input('BarangValidasiAdmin') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Accepted" {{ request()->input('BarangValidasiAdmin') == 'Accepted' ? 'selected' : '' }}>Accepted</option>
                        <option value="Declined" {{ request()->input('BarangValidasiAdmin') == 'Declined' ? 'selected' : '' }}>Declined</option>
                    </select>
                </div>
            </form>
            <div class="card border-0 shadow-sm rounded">
                <div class="card-body">
                    <a href="{{ route('penjual.mengelolabarang.create') }}" class="btn btn-md btn-success mb-3">Tambah Barang</a>
                    <div class="card-body px-0 pt-0 pb-2">
                        <div class="table-responsive p-0">
                            <table class="table table-bordered" id="dataTable">
                                <thead>
                                    <tr>
                                        {{-- <th scope="col">BarangID</th> --}}
                                        <th scope="col">No</th>
                                        <th scope="col">Nama</th>
                                        <th scope="col">Harga</th>
                                        <th scope="col">Deskripsi</th>
                                        {{-- <th scope="col">Kategori</th> --}}
                                        <th scope="col">Gambar</th>
                                        <th scope="col">Validasi Admin</th>
                                        <th scope="col" style="width: 20%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($barangs as $index => $barang)
                                    <tr>
                                        {{-- <td>{{ $barang->id }}</td> --}}
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $barang->BarangNama }}</td>
                                        <td>{{ $barang->BarangHarga }}</td>
                                        <td>{{ $barang->BarangDeskripsi }}</td>
                                        {{-- <td>{{ $barang->BarangKategori }}</td> --}}
                                        <td class="text-center">
                                            <img src="{{ asset('/storage/penjual/mengelolabarang/'.$barang->BarangGambar) }}" class="rounded" style="width: 150px">
                                        </td>
                                        <td>{{ $barang->BarangValidasiAdmin }}</td>
                                        <td class="text-center">
                                            <form onsubmit="return confirm('Apakah Anda Yakin ?');" action="{{ route('penjual.mengelolabarang.destroy', $barang->id) }}" method="POST">
                                                <a href="{{ route('penjual.mengelolabarang.show', $barang->id) }}" class="btn btn-sm btn-dark">Show</a>
                                                <a href="{{ route('penjual.mengelolabarang.edit', $barang->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <form action="{{ route('penjual.index') }}" method="GET" style="display: inline;">
                        <button type="submit" class="btn btn-sm btn-primary">Back</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

</body>

</html>