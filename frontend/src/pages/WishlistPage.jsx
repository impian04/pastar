import { useCart } from '../context/CartContext';
import { useNavigate } from 'react-router-dom';
import { formatCurrency } from '../utils/formatters';
import { showSuccess } from '../utils/alert';
import Pagination from '../components/common/Pagination';
import { useState } from 'react';

const WishlistPage = () => {
  const { wishlist, removeFromWishlist, addToCart } = useCart();
  const navigate = useNavigate();
  const [currentPage, setCurrentPage] = useState(1);
  const itemsPerPage = 12;

  const handleAddToCart = (product) => {
    addToCart(product, 1);
    showSuccess(`${product.BarangNama} ditambahkan ke keranjang!`, 'Berhasil');
  };

  const handleMoveToCart = (product) => {
    addToCart(product, 1);
    removeFromWishlist(product.BarangID);
    showSuccess(`${product.BarangNama} dipindahkan ke keranjang!`, 'Berhasil');
  };

  // Pagination logic
  const totalPages = Math.ceil(wishlist.length / itemsPerPage);
  const startIndex = (currentPage - 1) * itemsPerPage;
  const endIndex = startIndex + itemsPerPage;
  const paginatedWishlist = wishlist.slice(startIndex, endIndex);

  if (wishlist.length === 0) {
    return (
      <div className="container mx-auto px-4 py-16 text-center">
        <div className="text-8xl mb-6">❤️</div>
        <h2 className="text-3xl font-bold text-gray-800 mb-4">Wishlist Kosong</h2>
        <p className="text-gray-600 mb-8">Belum ada produk dalam wishlist</p>
        <button
          onClick={() => navigate('/catalog')}
          className="bg-primary-500 text-white px-8 py-3 rounded-lg hover:bg-primary-600 transition font-semibold"
        >
          Jelajahi Produk
        </button>
      </div>
    );
  }

  return (
    <div className="container mx-auto px-4 py-8">
      <h1 className="text-3xl font-bold mb-8">❤️ Wishlist Saya</h1>

      <div className="mb-4 flex justify-between items-center">
        <p className="text-gray-600">
          <span className="font-semibold">{wishlist.length}</span> produk dalam wishlist
        </p>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {paginatedWishlist.map((product) => (
          <div key={product.BarangID} className="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
            {/* Product Image */}
            <div className="relative">
              <img
                src={product.BarangGambar || 'https://via.placeholder.com/300x200?text=No+Image'}
                alt={product.BarangNama}
                className="w-full h-48 object-cover cursor-pointer"
                onClick={() => navigate(`/products/${product.BarangID}`)}
              />
              <button
                onClick={() => removeFromWishlist(product.BarangID)}
                className="absolute top-2 right-2 bg-red-500 text-white rounded-full w-8 h-8 flex items-center justify-center hover:bg-red-600 transition"
                title="Hapus dari wishlist"
              >
                ✕
              </button>
            </div>

            {/* Product Info */}
            <div className="p-4">
              <h3 
                className="font-semibold text-lg mb-2 cursor-pointer hover:text-primary-600"
                onClick={() => navigate(`/products/${product.BarangID}`)}
              >
                {product.BarangNama}
              </h3>
              
              <p className="text-sm text-gray-600 mb-2">
                Kategori: {product.BarangKategori}
              </p>

              <p className="text-primary-600 font-bold text-xl mb-3">
                {formatCurrency(product.BarangHarga)}
              </p>

              {product.BarangStok > 0 ? (
                <>
                  <p className="text-sm text-gray-500 mb-3">
                    Stok: {product.BarangStok}
                  </p>
                  
                  <div className="space-y-2">
                    <button
                      onClick={() => handleMoveToCart(product)}
                      className="w-full bg-primary-500 text-white py-2 rounded-lg hover:bg-primary-600 transition font-semibold"
                    >
                      Pindah ke Keranjang
                    </button>
                    <button
                      onClick={() => handleAddToCart(product)}
                      className="w-full border border-primary-500 text-primary-600 py-2 rounded-lg hover:bg-primary-50 transition font-semibold"
                    >
                      Tambah ke Keranjang
                    </button>
                  </div>
                </>
              ) : (
                <div className="bg-gray-100 text-gray-500 py-2 px-4 rounded-lg text-center">
                  Stok Habis
                </div>
              )}
            </div>
          </div>
        ))}
      </div>

      {/* Pagination */}
      {wishlist.length > 0 && (
        <div className="mt-8">
          <Pagination
            currentPage={currentPage}
            totalPages={totalPages}
            onPageChange={setCurrentPage}
            itemsPerPage={itemsPerPage}
            totalItems={wishlist.length}
          />
        </div>
      )}
    </div>
  );
};

export default WishlistPage;
