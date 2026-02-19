    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Data Barang</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

    <body style="background: lightgray">

        <div class="container mt-5">
            <div class="row">
                <div class="col-md-12">
                    <div>
                        <h3 class="text-center my-4">Melakukan Transaksi</h3>
                        <hr>
                    </div>
                    <div class="card border-0 shadow-sm rounded">
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        {{-- <th scope="col">BarangID</th> --}}
                                        <th scope="col">Nomor</th>
                                        <th scope="col">PenjualNamaToko</th>
                                        <th scope="col">BarangNama</th>
                                        <th scope="col">BarangHarga</th>
                                        <th scope="col">BarangDeskripsi</th>
                                        {{-- <th scope="col">BarangKategori</th> --}}
                                        <th scope="col">BarangGambar</th>
                                        <th scope="col" style="width: 20%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($barangs as $index => $barang)
                                    @if($barang->BarangValidasiAdmin == "Accepted")
                                    <tr>
                                        {{-- <td>{{ $barang->id }}</td> --}}
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $barang->user->UserNamaToko }}</td>
                                        <td>{{ $barang->BarangNama }}</td>
                                        <td>{{ $barang->BarangHarga }}</td>
                                        <td>{{ $barang->BarangDeskripsi }}</td>
                                        {{-- <td>{{ $barang->BarangKategori }}</td> --}}
                                        <td class="text-center">
                                            <img src="{{ asset('/storage/penjual/mengelolabarang/'.$barang->BarangGambar) }}" class="rounded" style="width: 150px">
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('pembeli.melakukantransaksi.show', $barang->id) }}" class="btn btn-sm btn-primary">Detail</a>
                                            @if($barang->user->UserSellerStatus == "Aktif")
                                            <a href="{{ route('pembeli.melakukantransaksi.create', $barang->id) }}" class="btn btn-sm btn-primary">Lakukan Transaksi</a>
                                            @endif
                                        </td>
                                    </tr>
                                    @endif
                                    @empty
                                    <div class="alert alert-danger">
                                        Data barangs belum Tersedia.
                                    </div>
                                    @endforelse
                                </tbody>
                            </table>
                            {{ $barangs->links() }}
                            </tr>
                            <form action="{{ route('pembeli.index') }}" method="GET" style="display: inline;">
                                <button type="submit">Back</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            //message with sweetalert
            @if(session('success'))
            Swal.fire({
                icon: "success",
                title: "BERHASIL",
                text: "{{ session('success') }}",
                showConfirmButton: true,
                timer: 5000
            }).then(() => {
                // Fetching penjual's phone number via AJAX
                fetchPenjualPhoneNumber({
                    {
                        $barang - > UserID
                    }
                });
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

            function fetchPenjualPhoneNumber(userId) {
                // AJAX request to fetch penjual's phone number
                fetch('/get-penjual-phone-number/' + userId)
                    .then(response => response.json())
                    .then(data => {
                        Swal.fire({
                            icon: 'info',
                            title: 'Nomor Telepon Penjual',
                            text: 'Nomor telepon penjual: ' + data.phone_number,
                            showConfirmButton: true
                        });
                    })
                    .catch(error => {
                        console.error('Error fetching penjual phone number:', error);
                    });
            }
        </script>


    </body>

    </html>
    @extends('layouts.HomeHeaderFooter')

    @section('content')
    <section class="breadcrumb-section set-bg" data-setbg="{{ asset('frontend/img/breadcrumb.jpg') }}" style="background-image: url(&quot;{{ asset('frontend/img/breadcrumb.jpg') }}&quot;);">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="breadcrumb__text">
                        <h2>Detail Produk</h2>
                        <p>{{$user->UserNama}}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="product-details spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6">
                    <div class="product__details__pic">
                        <div class="product__details__pic__item">
                            <img class="product__details__pic__item--large" src="{{ asset('frontend/img/product/details/product-details-1.jpg') }}" alt="">
                        </div>

                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="product__details__text">
                        <h3>Detail Produk</h3>
                        <div class="product__details__rating">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star-half-o"></i>
                            <span>(18 reviews)</span>
                        </div>
                        <div class="product__details__price">$50.00</div>
                        <p>
                        {{ $barang->BarangDeskripsi }}
                        </p>
                        <div class="product__details__quantity">
                            <div class="quantity">
                                <div class="pro-qty"><span class="dec qtybtn">-</span>
                                    <input type="text" value="1">
                                    <span class="inc qtybtn">+</span>
                                </div>
                            </div>
                        </div>
                        <a href="#" class="primary-btn">ADD TO CARD</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endsection