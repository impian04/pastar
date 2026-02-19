@extends('layouts.PenjualHeaderFooter')

@section('content')
    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <img src="{{ asset('/storage/penjual/mengelolabarang/'.$barang->BarangGambar) }}" class="rounded" style="width: 100%">
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <h3>{{ $barang->BarangNama }}</h3>
                        <hr/>
                        <h3>{{ $barang->BarangHarga }}</h3>
                        <p>{{ $barang->BarangDeskripsi }}</p>
                        <hr/>
                        <a href="{{ route('penjual.mengelolabarang.index') }}" class="btn btn-sm btn-dark">Back</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-5 border-0 shadow-sm rounded">
            <div class="card-body">
                <h4 class="mb-4">Transaksi</h4>
                <table class="table table-bordered" id="dataTable">
                    <thead class="thead-dark">
                        <tr>
                            <th>Nomor</th>
                            <th>Transaksi TipePembayaran</th>
                            <th>Transaksi Komentar</th>
                            <th>Transaksi Rating</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksis as $index => $transaksi)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $transaksi->TransaksiTipePembayaran }}</td>
                                <td>{{ $transaksi->TransaksiKomentar }}</td>
                                <td>
                                    <div class="star-rating">
                                        @for($i = 5; $i >= 1; $i--)
                                            <input type="radio" id="star{{ $i }}-{{ $index }}" name="rating-{{ $index }}" value="{{ $i }}" {{ $transaksi->TransaksiRating == $i ? 'checked' : '' }} disabled/>
                                            <label for="star{{ $i }}-{{ $index }}">&#9733;</label>
                                        @endfor
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
