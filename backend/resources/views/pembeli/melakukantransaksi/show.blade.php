@extends('layouts.HomeHeaderFooter')

@section('content')
<!-- Breadcrumb Section Begin -->
<section class="breadcrumb-section set-bg" data-setbg="{{ asset('frontend/img/breadcrumb.jpg') }}">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2>Detail Product</h2>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->
<section class="product-details spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-6">
                <div class="product__details__pic">
                    <div class="product__details__pic__item">
                        <img class="product__details__pic__item--large" src="{{ asset('/storage/penjual/mengelolabarang/'.$barang->BarangGambar) }}"" alt="">
                    </div>
                </div>
            </div>
            <div class=" col-lg-6 col-md-6">
                        <div class="product__details__text">
                            <h3>{{ $barang->BarangNama }}</h3>
                            <!-- <div class="product__details__rating">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star-half-o"></i>
                            <span>(18 reviews)</span>
                        </div> -->
                            <div class="product__details__price">{{ $barang->BarangHarga }}</div>
                            <p>
                                {{ $barang->BarangDeskripsi }}
                            </p>
                            <div class="product__details__quantity">
                                <div class="quantity">
                                    <form action="{{ route('pembeli.melakukantransaksi.store', $barang) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="BarangID" value="{{$barang->id}}">
                                        <div class="form-group mb-3">
                                            <!-- <label class="font-weight-bold">TransaksiJumlah</label> -->
                                            <!-- <input type="number" class="form-control @error('TransaksiJumlah') is-invalid @enderror" name="TransaksiJumlah" value="{{ old('TransaksiJumlah') }}" placeholder="Masukkan TransaksiJumlah"> -->

                                            <!-- error message untuk TransaksiJumlah -->
                                            <!-- @error('TransaksiJumlah')
                                        <div class="alert alert-danger mt-2">
                                            {{ $message }}
                                        </div>
                                        @enderror -->
                                            <div class="pro-qty">
                                                <input type="text" name="TransaksiJumlah" value="1">
                                            </div>
                                        </div>
                                        <button type="submit" class="primary-btn">CHECK OUT</button>
                                    </form>
                                </div>
                                <!-- <a href="#" class="primary-btn">CHECK OUT</a> -->
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="product__details__tab">
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#tabs-3" role="tab" aria-selected="true">Reviews <span>{{$totalTransaksi}}</span></a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane active" id="tabs-3" role="tabpanel">
                                <div class="product__details__tab__desc">
                                    <h6>Products Infomation</h6>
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
                                                        <input type="radio" id="star{{ $i }}-{{ $index }}" name="rating-{{ $index }}" value="{{ $i }}" {{ $transaksi->TransaksiRating == $i ? 'checked' : '' }} disabled />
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
                    </div>
                </div>
</section>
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