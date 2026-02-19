import { useState, useEffect } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import { productService } from '../services/productService';
import { transactionService } from '../services/transactionService';
import { formatCurrency } from '../utils/formatters';
import { useAuth } from '../contexts/AuthContext';
import { showSuccess, showError, showWarning } from '../utils/alert';
import Loading from '../components/common/Loading';

const ProductDetailPage = () => {
  const { id } = useParams();
  const navigate = useNavigate();
  const { isAuthenticated } = useAuth();
  
  const [product, setProduct] = useState(null);
  const [reviews, setReviews] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [quantity, setQuantity] = useState(1);
  const [purchasing, setPurchasing] = useState(false);

  useEffect(() => {
    fetchProduct();
    fetchReviews();
  }, [id]);

  const fetchProduct = async () => {
    try {
      setLoading(true);
      const data = await productService.getProductById(id);
      setProduct(data);
    } catch (err) {
      setError('Failed to load product');
      console.error(err);
    } finally {
      setLoading(false);
    }
  };

  const fetchReviews = async () => {
    try {
      const data = await productService.getProductReviews(id);
      setReviews(data.data || []);
    } catch (err) {
      console.error('Failed to load reviews:', err);
    }
  };

  const handleBuy = async () => {
    if (!isAuthenticated) {
      await showWarning('Silakan login terlebih dahulu', 'Login Diperlukan');
      navigate('/login');
      return;
    }

    if (quantity > product.BarangStok) {
      await showWarning(`Stok tidak mencukupi. Stok tersedia: ${product.BarangStok}`, 'Stok Tidak Cukup');
      return;
    }

    // Get shipping info from prompt (in real app, should be a form/modal)
    const namaPenerima = prompt('Nama Penerima:', '');
    if (!namaPenerima) return;

    const teleponPenerima = prompt('Nomor Telepon:', '');
    if (!teleponPenerima) return;

    const alamatPengiriman = prompt('Alamat Pengiriman Lengkap:', '');
    if (!alamatPengiriman) return;

    try {
      setPurchasing(true);
      await transactionService.bulkCheckout({
        items: [{
          BarangID: product.BarangID,
          TransaksiJumlah: quantity
        }],
        TransaksiNamaPenerima: namaPenerima,
        TransaksiTeleponPenerima: teleponPenerima,
        TransaksiAlamatPengiriman: alamatPengiriman
      });
      
      await showSuccess('Pembelian berhasil! Silakan lanjutkan ke halaman Pesanan Saya untuk melakukan pembayaran.', 'Berhasil');
      navigate('/transactions');
    } catch (err) {
      await showError(err.response?.data?.message || 'Pembelian gagal', 'Gagal');
    } finally {
      setPurchasing(false);
    }
  };

  if (loading) return <Loading />;
  if (error || !product) {
    return (
      <div className="container mx-auto px-4 py-8 text-center">
        <p className="text-red-600">{error || 'Product not found'}</p>
      </div>
    );
  }

  const imageUrl = product.BarangGambar || 'https://via.placeholder.com/600x400?text=No+Image';

  return (
    <div className="container mx-auto px-4 py-8">
      <div className="bg-white rounded-lg shadow-lg overflow-hidden">
        <div className="grid grid-cols-1 md:grid-cols-2 gap-8 p-8">
          {/* Image */}
          <div>
            <img
              src={imageUrl}
              alt={product.BarangNama}
              className="w-full rounded-lg"
              onError={(e) => {
                e.target.src = 'https://via.placeholder.com/600x400?text=No+Image';
              }}
            />
          </div>

          {/* Details */}
          <div>
            <h1 className="text-3xl font-bold mb-4">{product.BarangNama}</h1>
            
            <div className="mb-4">
              <span className="text-4xl font-bold text-primary-600">
                {formatCurrency(product.BarangHarga)}
              </span>
            </div>

            <div className="mb-4">
              <span className="text-gray-600">Kategori: </span>
              <span className="font-medium">{product.BarangKategori}</span>
            </div>

            <div className="mb-4">
              <span className="text-gray-600">Stok: </span>
              <span className={`font-medium ${product.BarangStok > 0 ? 'text-primary-600' : 'text-red-600'}`}>
                {product.BarangStok > 0 ? `${product.BarangStok} tersedia` : 'Habis'}
              </span>
            </div>

            {product.rating_average > 0 && (
              <div className="mb-4 flex items-center">
                <svg className="w-6 h-6 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
                <span className="ml-2 text-lg font-medium">
                  {product.rating_average.toFixed(1)} / 5.0
                </span>
              </div>
            )}

            <div className="mb-6">
              <h3 className="font-semibold mb-2">Deskripsi:</h3>
              <p className="text-gray-700">{product.BarangDeskripsi}</p>
            </div>

            {product.BarangStok > 0 && (
              <>
                <div className="mb-6">
                  <label className="block font-medium mb-2">Jumlah:</label>
                  <div className="flex items-center gap-4">
                    <button
                      onClick={() => setQuantity(Math.max(1, quantity - 1))}
                      className="bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                    >
                      -
                    </button>
                    <span className="text-xl font-medium w-12 text-center">{quantity}</span>
                    <button
                      onClick={() => setQuantity(Math.min(product.BarangStok, quantity + 1))}
                      className="bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                    >
                      +
                    </button>
                  </div>
                </div>

                <button
                  onClick={handleBuy}
                  disabled={purchasing}
                  className="w-full bg-primary-500 text-white py-3 rounded-lg font-semibold hover:bg-primary-600 transition disabled:opacity-50"
                >
                  {purchasing ? 'Processing...' : 'Beli Sekarang'}
                </button>
              </>
            )}
          </div>
        </div>

        {/* Reviews Section */}
        <div className="border-t p-8">
          <h2 className="text-2xl font-bold mb-6">Ulasan Pembeli</h2>
          
          {reviews.length === 0 ? (
            <div className="text-center py-8 text-gray-500">
              <p>Belum ada ulasan untuk produk ini</p>
            </div>
          ) : (
            <div className="space-y-6">
              {reviews.map((review) => (
                <div key={review.id} className="border-b pb-6 last:border-b-0">
                  <div className="flex items-start gap-4">
                    {/* Avatar placeholder */}
                    <div className="w-12 h-12 rounded-full bg-primary-100 flex items-center justify-center flex-shrink-0">
                      <span className="text-primary-600 font-semibold text-lg">
                        {review.user_name.charAt(0).toUpperCase()}
                      </span>
                    </div>
                    
                    <div className="flex-1">
                      {/* User name and date */}
                      <div className="flex items-center justify-between mb-2">
                        <h3 className="font-semibold">{review.user_name}</h3>
                        <span className="text-sm text-gray-500">
                          {new Date(review.created_at).toLocaleDateString('id-ID', {
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric'
                          })}
                        </span>
                      </div>
                      
                      {/* Star rating */}
                      <div className="flex items-center mb-3">
                        {[1, 2, 3, 4, 5].map((star) => (
                          <svg
                            key={star}
                            className={`w-5 h-5 ${
                              star <= review.rating ? 'text-yellow-400' : 'text-gray-300'
                            }`}
                            fill="currentColor"
                            viewBox="0 0 20 20"
                          >
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                          </svg>
                        ))}
                        <span className="ml-2 text-sm font-medium text-gray-700">
                          {review.rating}.0
                        </span>
                      </div>
                      
                      {/* Review comment */}
                      {review.comment && (
                        <p className="text-gray-700">{review.comment}</p>
                      )}
                    </div>
                  </div>
                </div>
              ))}
            </div>
          )}
        </div>
      </div>
    </div>
  );
};

export default ProductDetailPage;
