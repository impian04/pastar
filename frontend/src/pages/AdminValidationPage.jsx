import { useState, useEffect } from 'react';
import { productService } from '../services/productService';
import { formatCurrency, formatDateTime } from '../utils/formatters';
import { showSuccess, showError, showConfirm } from '../utils/alert';
import Loading from '../components/common/Loading';
import Pagination from '../components/common/Pagination';

const AdminValidationPage = () => {
  const [products, setProducts] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [search, setSearch] = useState('');
  const [validating, setValidating] = useState({});
  const [currentPage, setCurrentPage] = useState(1);
  const itemsPerPage = 6;

  useEffect(() => {
    fetchPendingProducts();
  }, []);

  const fetchPendingProducts = async () => {
    try {
      setLoading(true);
      console.log('🔍 Fetching pending products...');
      const response = await productService.getPendingProducts();
      console.log('✅ Admin products response:', response);
      setProducts(response.data || []);
    } catch (err) {
      console.error('❌ Failed to load products:', err);
      console.error('Error response:', err.response?.data);
      setError('Failed to load products: ' + (err.response?.data?.message || err.message));
    } finally {
      setLoading(false);
    }
  };

  const handleValidate = async (productId, productName, status) => {
    const action = status === 'Accepted' ? 'menerima' : 'menolak';
    const result = await showConfirm(
      `Produk "${productName}" akan ${status === 'Accepted' ? 'disetujui dan dipublikasikan' : 'ditolak'}.`,
      `${action.charAt(0).toUpperCase() + action.slice(1)} Produk?`,
      { confirmText: `Ya, ${action.charAt(0).toUpperCase() + action.slice(1)}`, cancelText: 'Batal' }
    );
    
    if (!result.isConfirmed) return;

    try {
      setValidating(prev => ({ ...prev, [productId]: true }));
      
      await productService.validateProduct(productId, status);
      
      await showSuccess(`Produk berhasil ${status === 'Accepted' ? 'diterima' : 'ditolak'}!`, 'Berhasil');
      
      // Remove from list
      setProducts(prev => prev.filter(p => p.BarangID !== productId));
    } catch (err) {
      await showError(err.response?.data?.message || err.message, 'Gagal Validasi');
    } finally {
      setValidating(prev => ({ ...prev, [productId]: false }));
    }
  };

  const filteredProducts = products.filter(product =>
    product.BarangNama.toLowerCase().includes(search.toLowerCase()) ||
    product.BarangKategori.toLowerCase().includes(search.toLowerCase())
  );

  // Pagination logic
  const totalPages = Math.ceil(filteredProducts.length / itemsPerPage);
  const startIndex = (currentPage - 1) * itemsPerPage;
  const endIndex = startIndex + itemsPerPage;
  const paginatedProducts = filteredProducts.slice(startIndex, endIndex);

  // Reset to page 1 when search changes
  useEffect(() => {
    setCurrentPage(1);
  }, [search]);

  if (loading) return <Loading />;

  return (
    <div className="container mx-auto px-4 py-8">
      <h1 className="text-3xl font-bold mb-8">Validasi Produk</h1>

      {/* Search */}
      <div className="bg-white p-4 rounded-lg shadow mb-6">
        <input
          type="text"
          placeholder="Cari produk..."
          value={search}
          onChange={(e) => setSearch(e.target.value)}
          className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
        />
      </div>

      {error && (
        <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-6">
          {error}
        </div>
      )}

      {/* Products List */}
      {filteredProducts.length === 0 ? (
        <div className="bg-white rounded-lg shadow p-12 text-center">
          <div className="text-6xl mb-4">✅</div>
          <p className="text-gray-500 text-lg">
            {search ? 'Tidak ada produk yang cocok' : 'Tidak ada produk yang perlu divalidasi'}
          </p>
        </div>
      ) : (
        <>
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {paginatedProducts.map((product) => (
            <div key={product.BarangID} className="bg-white rounded-lg shadow-lg overflow-hidden">
              <div className="p-6">
                <div className="flex gap-4">
                  {/* Image */}
                  <img
                    src={product.BarangGambar || 'https://via.placeholder.com/200?text=No+Image'}
                    alt={product.BarangNama}
                    className="w-32 h-32 object-cover rounded-lg"
                    onError={(e) => {
                      e.target.src = 'https://via.placeholder.com/200?text=No+Image';
                    }}
                  />

                  {/* Details */}
                  <div className="flex-1">
                    <h3 className="text-xl font-bold text-gray-900 mb-2">
                      {product.BarangNama}
                    </h3>
                    
                    <div className="space-y-1 text-sm">
                      <div className="flex items-center gap-2">
                        <span className="text-gray-600">Kategori:</span>
                        <span className="font-medium">{product.BarangKategori}</span>
                      </div>
                      
                      <div className="flex items-center gap-2">
                        <span className="text-gray-600">Harga:</span>
                        <span className="font-bold text-primary-600">
                          {formatCurrency(product.BarangHarga)}
                        </span>
                      </div>
                      
                      <div className="flex items-center gap-2">
                        <span className="text-gray-600">Stok:</span>
                        <span className="font-medium">{product.BarangStok}</span>
                      </div>
                      
                      <div className="flex items-center gap-2">
                        <span className="text-gray-600">Penjual:</span>
                        <span className="font-medium">{product.seller?.nama || '-'}</span>
                      </div>
                    </div>
                  </div>
                </div>

                {/* Description */}
                <div className="mt-4">
                  <p className="text-sm text-gray-600 font-medium mb-1">Deskripsi:</p>
                  <p className="text-sm text-gray-700">{product.BarangDeskripsi}</p>
                </div>

                {/* Actions */}
                <div className="mt-6 flex gap-3">
                  <button
                    onClick={() => handleValidate(product.BarangID, product.BarangNama, 'Accepted')}
                    disabled={validating[product.BarangID]}
                    className="flex-1 bg-primary-500 text-white py-2 px-4 rounded-lg hover:bg-primary-600 transition font-semibold disabled:opacity-50"
                  >
                    {validating[product.BarangID] ? 'Loading...' : '✓ Terima'}
                  </button>
                  <button
                    onClick={() => handleValidate(product.BarangID, product.BarangNama, 'Declined')}
                    disabled={validating[product.BarangID]}
                    className="flex-1 bg-red-600 text-white py-2 px-4 rounded-lg hover:bg-red-700 transition font-semibold disabled:opacity-50"
                  >
                    {validating[product.BarangID] ? 'Loading...' : '✗ Tolak'}
                  </button>
                </div>
              </div>
            </div>
          ))}
        </div>
        
        {/* Pagination */}
        <Pagination
          currentPage={currentPage}
          totalPages={totalPages}
          onPageChange={setCurrentPage}
          itemsPerPage={itemsPerPage}
          totalItems={filteredProducts.length}
        />
        </>
      )}

      {/* Summary */}
      <div className="mt-8 bg-yellow-50 p-6 rounded-lg shadow">
        <div className="flex items-center justify-between">
          <div>
            <div className="text-sm text-yellow-800 font-medium">Total Produk Pending</div>
            <div className="text-3xl font-bold text-yellow-900">{products.length}</div>
          </div>
          <div className="text-5xl text-yellow-600">⏳</div>
        </div>
      </div>
    </div>
  );
};

export default AdminValidationPage;
