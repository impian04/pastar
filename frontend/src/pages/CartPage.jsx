import { useCart } from '../context/CartContext';
import { useNavigate } from 'react-router-dom';
import { formatCurrency } from '../utils/formatters';
import { transactionService } from '../services/transactionService';
import { showSuccess } from '../utils/alert';
import { useState } from 'react';

const CartPage = () => {
  const { cart, removeFromCart, updateQuantity, clearCart, getCartTotal } = useCart();
  const navigate = useNavigate();
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');
  const [showCheckoutForm, setShowCheckoutForm] = useState(false);
  const [shippingDetails, setShippingDetails] = useState({
    TransaksiAlamatPengiriman: '',
    TransaksiNamaPenerima: '',
    TransaksiTeleponPenerima: '',
  });

  const handleCheckout = async (e) => {
    e.preventDefault();
    
    if (cart.length === 0) {
      setError('Keranjang kosong');
      return;
    }

    try {
      setLoading(true);
      setError('');
      
      // Create transaction for each cart item
      const promises = cart.map((item) => {
        return transactionService.createTransaction({
          BarangID: item.BarangID,
          TransaksiJumlah: item.quantity,
          TransaksiAlamatPengiriman: shippingDetails.TransaksiAlamatPengiriman,
          TransaksiNamaPenerima: shippingDetails.TransaksiNamaPenerima,
          TransaksiTeleponPenerima: shippingDetails.TransaksiTeleponPenerima,
        });
      });

      await Promise.all(promises);
      
      clearCart();
      setShowCheckoutForm(false);
      await showSuccess('Pesanan berhasil dibuat! Silakan lakukan pembayaran.', 'Berhasil');
      navigate('/transactions');
    } catch (err) {
      console.error('Checkout error:', err);
      setError(err.response?.data?.message || err.response?.data?.errors ? 
        Object.values(err.response.data.errors).flat().join(', ') : 
        'Gagal membuat pesanan');
    } finally {
      setLoading(false);
    }
  };

  if (cart.length === 0) {
    return (
      <div className="container mx-auto px-4 py-16 text-center">
        <div className="text-8xl mb-6">🛒</div>
        <h2 className="text-3xl font-bold text-gray-800 mb-4">Keranjang Kosong</h2>
        <p className="text-gray-600 mb-8">Belum ada produk dalam keranjang</p>
        <button
          onClick={() => navigate('/catalog')}
          className="bg-primary-500 text-white px-8 py-3 rounded-lg hover:bg-primary-600 transition font-semibold"
        >
          Belanja Sekarang
        </button>
      </div>
    );
  }

  return (
    <div className="container mx-auto px-4 py-8">
      <h1 className="text-3xl font-bold mb-8">🛒 Keranjang Belanja</h1>

      {error && (
        <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-6">
          {error}
        </div>
      )}

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {/* Cart Items */}
        <div className="lg:col-span-2 space-y-4">
          {cart.map((item) => (
            <div key={item.BarangID} className="bg-white rounded-lg shadow p-6">
              <div className="flex gap-6">
                {/* Product Image */}
                <img
                  src={item.BarangGambar || 'https://via.placeholder.com/100?text=No+Image'}
                  alt={item.BarangNama}
                  className="w-24 h-24 object-cover rounded-lg"
                />

                {/* Product Info */}
                <div className="flex-1">
                  <h3 className="text-lg font-semibold mb-2">{item.BarangNama}</h3>
                  <p className="text-gray-600 mb-2">Kategori: {item.BarangKategori}</p>
                  <p className="text-primary-600 font-bold text-xl">
                    {formatCurrency(item.BarangHarga)}
                  </p>
                  <p className="text-sm text-gray-500 mt-1">
                    Stok tersedia: {item.BarangStok}
                  </p>
                </div>

                {/* Quantity Controls */}
                <div className="flex flex-col items-end justify-between">
                  <button
                    onClick={() => removeFromCart(item.BarangID)}
                    className="text-red-600 hover:text-red-800 text-sm font-semibold"
                  >
                    ✕ Hapus
                  </button>

                  <div className="flex items-center gap-3 bg-gray-100 rounded-lg px-3 py-2">
                    <button
                      onClick={() => updateQuantity(item.BarangID, item.quantity - 1)}
                      className="text-gray-600 hover:text-gray-800 font-bold text-xl"
                      disabled={item.quantity <= 1}
                    >
                      −
                    </button>
                    <span className="font-semibold w-8 text-center">{item.quantity}</span>
                    <button
                      onClick={() => updateQuantity(item.BarangID, item.quantity + 1)}
                      className="text-gray-600 hover:text-gray-800 font-bold text-xl"
                      disabled={item.quantity >= item.BarangStok}
                    >
                      +
                    </button>
                  </div>

                  <p className="text-lg font-bold text-gray-800">
                    {formatCurrency(item.BarangHarga * item.quantity)}
                  </p>
                </div>
              </div>
            </div>
          ))}
        </div>

        {/* Order Summary */}
        <div className="lg:col-span-1">
          <div className="bg-white rounded-lg shadow p-6 sticky top-4">
            <h2 className="text-xl font-bold mb-6">Ringkasan Pesanan</h2>

            <div className="space-y-3 mb-6">
              <div className="flex justify-between text-gray-600">
                <span>Subtotal ({cart.reduce((sum, item) => sum + item.quantity, 0)} item)</span>
                <span className="font-semibold">{formatCurrency(getCartTotal())}</span>
              </div>
              <div className="flex justify-between text-gray-600">
                <span>Ongkos Kirim</span>
                <span className="font-semibold text-primary-600">Gratis</span>
              </div>
              <div className="border-t pt-3 flex justify-between text-lg font-bold">
                <span>Total</span>
                <span className="text-primary-600">{formatCurrency(getCartTotal())}</span>
              </div>
            </div>

            <button
              onClick={() => setShowCheckoutForm(true)}
              disabled={loading}
              className="w-full bg-primary-500 text-white py-3 rounded-lg hover:bg-primary-600 transition font-semibold disabled:bg-gray-400 disabled:cursor-not-allowed"
            >
              Checkout
            </button>

            <button
              onClick={() => navigate('/catalog')}
              className="w-full mt-3 border border-gray-300 text-gray-700 py-3 rounded-lg hover:bg-gray-50 transition font-semibold"
            >
              Lanjut Belanja
            </button>

            <button
              onClick={clearCart}
              className="w-full mt-2 text-red-600 hover:text-red-800 py-2 text-sm font-semibold"
            >
              Kosongkan Keranjang
            </button>
          </div>
        </div>
      </div>

      {/* Checkout Form Modal */}
      {showCheckoutForm && (
        <div className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
          <div className="bg-white rounded-lg max-w-md w-full p-6">
            <div className="flex justify-between items-center mb-6">
              <h2 className="text-2xl font-bold">Informasi Pengiriman</h2>
              <button
                onClick={() => setShowCheckoutForm(false)}
                className="text-gray-500 hover:text-gray-700 text-2xl"
              >
                ×
              </button>
            </div>

            {error && (
              <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-4 text-sm">
                {error}
              </div>
            )}

            <form onSubmit={handleCheckout} className="space-y-4">
              <div>
                <label className="block text-sm font-semibold text-gray-700 mb-2">
                  Nama Penerima *
                </label>
                <input
                  type="text"
                  value={shippingDetails.TransaksiNamaPenerima}
                  onChange={(e) => setShippingDetails({
                    ...shippingDetails,
                    TransaksiNamaPenerima: e.target.value
                  })}
                  className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
                  placeholder="Nama lengkap penerima"
                  required
                />
              </div>

              <div>
                <label className="block text-sm font-semibold text-gray-700 mb-2">
                  Nomor Telepon *
                </label>
                <input
                  type="tel"
                  value={shippingDetails.TransaksiTeleponPenerima}
                  onChange={(e) => setShippingDetails({
                    ...shippingDetails,
                    TransaksiTeleponPenerima: e.target.value
                  })}
                  className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
                  placeholder="081234567890"
                  required
                />
              </div>

              <div>
                <label className="block text-sm font-semibold text-gray-700 mb-2">
                  Alamat Pengiriman *
                </label>
                <textarea
                  value={shippingDetails.TransaksiAlamatPengiriman}
                  onChange={(e) => setShippingDetails({
                    ...shippingDetails,
                    TransaksiAlamatPengiriman: e.target.value
                  })}
                  className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
                  placeholder="Alamat lengkap untuk pengiriman"
                  rows="3"
                  required
                />
              </div>

              <div className="border-t pt-4 mt-4">
                <div className="flex justify-between text-sm text-gray-600 mb-4">
                  <span>Total Pembayaran:</span>
                  <span className="text-xl font-bold text-primary-600">{formatCurrency(getCartTotal())}</span>
                </div>

                <button
                  type="submit"
                  disabled={loading}
                  className="w-full bg-primary-500 text-white py-3 rounded-lg hover:bg-primary-600 transition font-semibold disabled:bg-gray-400 disabled:cursor-not-allowed"
                >
                  {loading ? 'Memproses...' : 'Konfirmasi Pesanan'}
                </button>

                <button
                  type="button"
                  onClick={() => setShowCheckoutForm(false)}
                  className="w-full mt-2 border border-gray-300 text-gray-700 py-3 rounded-lg hover:bg-gray-50 transition font-semibold"
                >
                  Batal
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
};

export default CartPage;
