import { useNavigate } from 'react-router-dom';
import { useCart } from '../../context/CartContext';
import { useAuth } from '../../contexts/AuthContext';
import { formatCurrency } from '../../utils/formatters';
import { showSuccess, showWarning } from '../../utils/alert';

const ProductCard = ({ product }) => {
  const navigate = useNavigate();
  const { addToCart, addToWishlist, isInWishlist } = useCart();
  const { user } = useAuth();
  
  const inWishlist = isInWishlist(product.BarangID);
  const imageUrl = product.BarangGambar || 'https://via.placeholder.com/300x200?text=No+Image';

  const handleAddToCart = (e) => {
    e.stopPropagation();
    e.preventDefault();
    if (!user) {
      showWarning('Silakan login terlebih dahulu', 'Login Diperlukan');
      navigate('/login');
      return;
    }
    if (user.UserRole !== 'Pembeli') {
      showWarning('Hanya pembeli yang bisa menambahkan ke keranjang', 'Akses Ditolak');
      return;
    }
    addToCart(product, 1);
    showSuccess(`${product.BarangNama} ditambahkan ke keranjang!`, 'Berhasil');
  };

  const handleWishlist = (e) => {
    e.stopPropagation();
    e.preventDefault();
    if (!user) {
      showWarning('Silakan login terlebih dahulu', 'Login Diperlukan');
      navigate('/login');
      return;
    }
    if (user.UserRole !== 'Pembeli') {
      showWarning('Hanya pembeli yang bisa menambahkan ke wishlist', 'Akses Ditolak');
      return;
    }
    addToWishlist(product);
    showSuccess(`${product.BarangNama} ditambahkan ke wishlist!`, 'Berhasil');
  };

  return (
    <div 
      className="bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow overflow-hidden cursor-pointer"
      onClick={() => navigate(`/products/${product.BarangID}`)}
    >
      {/* Product Image */}
      <div className="relative">
        <img 
          src={imageUrl} 
          alt={product.BarangNama}
          className="w-full h-48 object-cover"
          onError={(e) => {
            e.target.src = 'https://via.placeholder.com/300x200?text=No+Image';
          }}
        />
        
        {/* Wishlist Button */}
        {user && user.UserRole === 'Pembeli' && (
          <button
            onClick={handleWishlist}
            className={`absolute top-2 right-2 w-10 h-10 rounded-full flex items-center justify-center transition shadow-md ${
              inWishlist
                ? 'bg-red-500 text-white'
                : 'bg-white text-gray-600 hover:bg-red-50'
            }`}
            title={inWishlist ? 'Sudah di wishlist' : 'Tambah ke wishlist'}
          >
            {inWishlist ? '❤️' : '🤍'}
          </button>
        )}

        {/* Stock Badge */}
        {product.BarangStok === 0 && (
          <div className="absolute top-2 left-2 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
            Stok Habis
          </div>
        )}

        {/* Validation Status */}
        {product.BarangValidasi === 'Pending' && (
          <div className="absolute top-2 left-2 bg-yellow-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
            Pending
          </div>
        )}
        {product.BarangValidasi === 'Declined' && (
          <div className="absolute top-2 left-2 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
            Ditolak
          </div>
        )}
      </div>
      
      <div className="p-4">
        <h3 className="font-semibold text-lg mb-2 truncate">
          {product.BarangNama}
        </h3>
        
        <p className="text-gray-600 text-sm mb-3 line-clamp-2">
          {product.BarangDeskripsi || product.BarangKategori}
        </p>
        
        <div className="flex items-center justify-between mb-3">
          <div>
            <p className="text-2xl font-bold text-primary-600">
              {formatCurrency(product.BarangHarga)}
            </p>
            <p className="text-sm text-gray-500">
              Stok: {product.BarangStok}
            </p>
          </div>
          
          {product.rating_average > 0 && (
            <div className="flex items-center">
              <svg className="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
              </svg>
              <span className="ml-1 text-sm text-gray-600">
                {product.rating_average.toFixed(1)}
              </span>
            </div>
          )}
        </div>

        {/* Add to Cart Button */}
        {user && user.UserRole === 'Pembeli' && (
          <button
            onClick={handleAddToCart}
            disabled={product.BarangStok === 0}
            className={`w-full py-2 rounded-lg font-semibold transition ${
              product.BarangStok === 0
                ? 'bg-gray-200 text-gray-500 cursor-not-allowed'
                : 'bg-primary-500 text-white hover:bg-primary-600'
            }`}
          >
            {product.BarangStok === 0 ? 'Stok Habis' : '🛒 Tambah ke Keranjang'}
          </button>
        )}

        {!user && (
          <button
            onClick={(e) => {
              e.stopPropagation();
              e.preventDefault();
              navigate('/login');
            }}
            className="w-full py-2 rounded-lg font-semibold transition bg-gray-200 text-gray-700 hover:bg-gray-300"
          >
            Login untuk Membeli
          </button>
        )}
      </div>
    </div>
  );
};

export default ProductCard;
