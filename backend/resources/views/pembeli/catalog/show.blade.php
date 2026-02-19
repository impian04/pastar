<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Show Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .star-rating {
            font-size: 0;
            unicode-bidi: bidi-override;
            direction: rtl;
        }
        .star-rating input {
            display: none;
        }
        .star-rating label {
            font-size: 30px;
            color: #ddd;
            cursor: pointer;
        }
        .star-rating input:checked ~ label,
        .star-rating input:checked ~ label ~ label {
            color: #f5c518;
        }
        .star-rating input:focus ~ label {
            color: #f5c518;
        }
    </style>
</head>
<body style="background: lightgray">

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
                        <p>Created at: {{ $barang->created_at }}</p>
                        <p>Updated at: {{ $barang->updated_at }}</p>
                        <hr/>
                        <a href="{{ route('pembeli.melakukantransaksi.index') }}" class="btn btn-sm btn-dark">Back</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-5 border-0 shadow-sm rounded">
            <div class="card-body">
                <h4 class="mb-4">Transaksi</h4>
                <table class="table table-bordered">
                    <thead class="thead-dark">
                        <tr>
                            <th>Nomor</th>
                            <th>Transaksi TipePembayaran</th>
                            <th>Transaksi Komentar</th>
                            <th>Transaksi Rating</th>
                            <th>Created At</th>
                            <th>Updated At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksis as $index => $transaksi)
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
                                <td>{{ $transaksi->created_at }}</td>
                                <td>{{ $transaksi->updated_at }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No transactions found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


