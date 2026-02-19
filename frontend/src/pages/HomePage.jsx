import { Link } from 'react-router-dom';

const HomePage = () => {
  return (
    <div className="min-h-screen">
      {/* Hero Section */}
      <div className="relative bg-gradient-to-br from-primary-400 via-primary-500 to-primary-600 text-white overflow-hidden">
        <div className="absolute inset-0 bg-black opacity-5"></div>
        <div className="absolute inset-0" style={{
          backgroundImage: 'url("data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.05"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E")',
        }}></div>
        
        <div className="container mx-auto px-4 py-24 md:py-32 relative z-10">
          <div className="max-w-4xl mx-auto text-center">
            <h1 className="text-4xl md:text-6xl font-bold mb-6 leading-tight">
              Selamat Datang di <span className="text-primary-100">PASTAR</span>
            </h1>
            <p className="text-lg md:text-2xl mb-10 text-primary-50 leading-relaxed max-w-3xl mx-auto">
              Pasar Tradisional Online - Platform jual beli produk segar dan lokal dengan mudah, cepat, dan aman
            </p>
            <div className="flex flex-col sm:flex-row gap-4 justify-center items-center">
              <Link
                to="/catalog"
                className="bg-white text-primary-600 px-8 py-4 rounded-xl font-bold text-lg hover:bg-primary-50 transition-all duration-200 shadow-lg hover:shadow-xl hover:scale-105 w-full sm:w-auto"
              >
                🛒 Belanja Sekarang
              </Link>
              <Link
                to="/register"
                className="border-3 border-white text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-white hover:text-primary-600 transition-all duration-200 shadow-lg hover:shadow-xl hover:scale-105 w-full sm:w-auto"
              >
                ✨ Daftar Sebagai Penjual
              </Link>
            </div>
          </div>
        </div>
        
        {/* Wave decoration */}
        <div className="absolute bottom-0 left-0 right-0">
          <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 120L60 105C120 90 240 60 360 45C480 30 600 30 720 37.5C840 45 960 60 1080 67.5C1200 75 1320 75 1380 75L1440 75V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="#fafafa"/>
          </svg>
        </div>
      </div>

      {/* Features Section */}
      <div className="container mx-auto px-4 py-20">
        <div className="text-center mb-16">
          <h2 className="text-4xl md:text-5xl font-bold text-secondary-800 mb-4">
            Kenapa Memilih PASTAR?
          </h2>
          <p className="text-lg text-secondary-600 max-w-2xl mx-auto">
            Platform terpercaya untuk belanja produk tradisional dengan pengalaman modern
          </p>
        </div>
        
        <div className="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
          <div className="bg-white p-8 rounded-2xl shadow-soft hover:shadow-soft-lg transition-all duration-300 hover:-translate-y-2 border border-primary-100">
            <div className="bg-primary-100 w-16 h-16 rounded-2xl flex items-center justify-center mb-6">
              <svg className="w-8 h-8 text-primary-600" fill="currentColor" viewBox="0 0 20 20">
                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z" />
              </svg>
            </div>
            <h3 className="text-2xl font-bold mb-4 text-secondary-800">Belanja Mudah</h3>
            <p className="text-secondary-600 leading-relaxed">
              Belanja produk segar dari pasar tradisional tanpa perlu keluar rumah. Semua ada di ujung jari Anda.
            </p>
          </div>
          
          <div className="bg-white p-8 rounded-2xl shadow-soft hover:shadow-soft-lg transition-all duration-300 hover:-translate-y-2 border border-primary-100">
            <div className="bg-primary-100 w-16 h-16 rounded-2xl flex items-center justify-center mb-6">
              <svg className="w-8 h-8 text-primary-600" fill="currentColor" viewBox="0 0 20 20">
                <path fillRule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
              </svg>
            </div>
            <h3 className="text-2xl font-bold mb-4 text-secondary-800">Produk Terpercaya</h3>
            <p className="text-secondary-600 leading-relaxed">
              Semua produk divalidasi admin untuk menjamin kualitas, kesegaran, dan keamanan yang terjamin.
            </p>
          </div>
          
          <div className="bg-white p-8 rounded-2xl shadow-soft hover:shadow-soft-lg transition-all duration-300 hover:-translate-y-2 border border-primary-100">
            <div className="bg-primary-100 w-16 h-16 rounded-2xl flex items-center justify-center mb-6">
              <svg className="w-8 h-8 text-primary-600" fill="currentColor" viewBox="0 0 20 20">
                <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1v-5a1 1 0 00-.293-.707l-2-2A1 1 0 0015 7h-1z" />
              </svg>
            </div>
            <h3 className="text-2xl font-bold mb-4 text-secondary-800">Pengiriman Cepat</h3>
            <p className="text-secondary-600 leading-relaxed">
              Sistem tracking order real-time dan dukungan berbagai metode pembayaran untuk kemudahan Anda.
            </p>
          </div>
        </div>
      </div>

      {/* Stats Section */}
      <div className="bg-gradient-to-r from-primary-50 to-primary-100 py-16">
        <div className="container mx-auto px-4">
          <div className="grid grid-cols-2 md:grid-cols-4 gap-8 max-w-5xl mx-auto">
            <div className="text-center">
              <div className="text-4xl md:text-5xl font-bold text-primary-600 mb-2">1000+</div>
              <div className="text-secondary-600 font-medium">Produk Tersedia</div>
            </div>
            <div className="text-center">
              <div className="text-4xl md:text-5xl font-bold text-primary-600 mb-2">500+</div>
              <div className="text-secondary-600 font-medium">Penjual Aktif</div>
            </div>
            <div className="text-center">
              <div className="text-4xl md:text-5xl font-bold text-primary-600 mb-2">5000+</div>
              <div className="text-secondary-600 font-medium">Transaksi Sukses</div>
            </div>
            <div className="text-center">
              <div className="text-4xl md:text-5xl font-bold text-primary-600 mb-2">4.8★</div>
              <div className="text-secondary-600 font-medium">Rating Pengguna</div>
            </div>
          </div>
        </div>
      </div>

      {/* CTA Section */}
      <div className="container mx-auto px-4 py-20">
        <div className="bg-gradient-to-br from-primary-500 to-primary-600 rounded-3xl shadow-2xl overflow-hidden">
          <div className="px-8 md:px-16 py-16 text-center text-white relative">
            <div className="absolute inset-0 opacity-10" style={{
              backgroundImage: 'url("data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="1"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E")',
            }}></div>
            
            <h2 className="text-3xl md:text-5xl font-bold mb-6 relative z-10">
              Siap Memulai Petualangan Belanja?
            </h2>
            <p className="text-lg md:text-xl text-primary-50 mb-10 max-w-3xl mx-auto leading-relaxed relative z-10">
              Bergabunglah dengan ribuan pembeli dan penjual yang sudah mempercayai PASTAR
              untuk transaksi pasar tradisional online mereka.
            </p>
            <Link
              to="/catalog"
              className="inline-block bg-white text-primary-600 px-10 py-4 rounded-xl font-bold text-lg hover:bg-primary-50 transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105 relative z-10"
            >
              Lihat Katalog Produk →
            </Link>
          </div>
        </div>
      </div>

      {/* How it works */}
      <div className="bg-white py-20">
        <div className="container mx-auto px-4">
          <div className="text-center mb-16">
            <h2 className="text-4xl md:text-5xl font-bold text-secondary-800 mb-4">
              Cara Kerja PASTAR
            </h2>
            <p className="text-lg text-secondary-600 max-w-2xl mx-auto">
              Tiga langkah mudah untuk memulai berbelanja
            </p>
          </div>
          
          <div className="grid grid-cols-1 md:grid-cols-3 gap-12 max-w-5xl mx-auto">
            <div className="text-center">
              <div className="bg-primary-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 text-3xl font-bold text-primary-600">
                1
              </div>
              <h3 className="text-xl font-bold mb-3 text-secondary-800">Daftar & Login</h3>
              <p className="text-secondary-600">Buat akun gratis dan mulai jelajahi ribuan produk segar</p>
            </div>
            
            <div className="text-center">
              <div className="bg-primary-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 text-3xl font-bold text-primary-600">
                2
              </div>
              <h3 className="text-xl font-bold mb-3 text-secondary-800">Pilih Produk</h3>
              <p className="text-secondary-600">Temukan produk yang Anda inginkan dan tambahkan ke keranjang</p>
            </div>
            
            <div className="text-center">
              <div className="bg-primary-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 text-3xl font-bold text-primary-600">
                3
              </div>
              <h3 className="text-xl font-bold mb-3 text-secondary-800">Checkout & Terima</h3>
              <p className="text-secondary-600">Lakukan pembayaran dan terima pesanan Anda dengan cepat</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

export default HomePage;
