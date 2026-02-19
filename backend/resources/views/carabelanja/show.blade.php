@extends('layouts.HomeHeaderFooter')

@section('content')
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>Panduan Cara Belanja</h2>
                </div>
                <div class="cara-belanja-content">
                    <p>Berikut adalah langkah-langkah untuk berbelanja di PASTAR:</p>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="step">
                                <h4>Registrasi Akun</h4>
                                <p>Daftar akun terlebih dahulu untuk dapat berbelanja di situs kami.</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="step">
                                <h4>Login</h4>
                                <p>Login menggunakan akun yang telah Anda daftarkan.</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="step">
                                <h4>Pilih Produk</h4>
                                <p>Telusuri produk yang Anda inginkan dan tambahkan ke keranjang belanja.</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="step">
                                <h4>Checkout</h4>
                                <p>Setelah memilih semua produk yang ingin dibeli, lakukan proses checkout.</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="step">
                                <h4>Pembayaran</h4>
                                <p>Isi form pembayaran seperti Nama, Alamat, Email, No Telepon, dan Bukti Pembayaran.</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="step">
                                <h4>Konfirmasi</h4>
                                <p>Konfirmasi pemesanan melalui nomor WhatsApp yang telah ditampilkan oleh sistem.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<style>
.cara-belanja {
    padding: 50px 0;
}

.section-title {
    margin-bottom: 50px;
}

.step {
    border: 1px solid #eee;
    padding: 20px;
    border-radius: 5px;
    background: #f9f9f9;
    transition: all 0.3s ease;
}

.step:hover {
    background: #fff;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.step h4 {
    margin-bottom: 10px;
}

.step p {
    margin-bottom: 0;
}
</style>
