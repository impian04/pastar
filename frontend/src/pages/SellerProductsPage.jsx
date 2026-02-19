import { useState, useEffect } from 'react';
import { Link } from 'react-router-dom';
import { productService } from '../services/productService';
import { formatCurrency, getStatusBadgeColor } from '../utils/formatters';
import { showSuccess, showError, showConfirm } from '../utils/alert';
import Loading from '../components/common/Loading';
import Pagination from '../components/common/Pagination';

const SellerProductsPage = () => {
  const [products, setProducts] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [search, setSearch] = useState('');
  const [filter, setFilter] = useState('all'); // all, pending, accepted, declined
  const [currentPage, setCurrentPage] = useState(1);
  const itemsPerPage = 10;

  useEffect(() => {
    fetchProducts();
  }, []);

  const fetchProducts = async () => {
    try {
      setLoading(true);
      console.log('🔍 Fetching seller products...');
      const response = await productService.getMyProducts();
      console.log('✅ Seller products response:', response);
      setProducts(response.data || []);
    } catch (err) {
      console.error('❌ Failed to load products:', err);
      console.error('Error response:', err.response?.data);
      setError('Failed to load products: ' + (err.response?.data?.message || err.message));
    } finally {
      setLoading(false);
    }
  };

  const handleDelete = async (id, productName) => {
    const result = await showConfirm(
      `Produk "${productName}" akan dihapus permanen.`,
      'Hapus Produk?',
      { confirmText: 'Ya, Hapus', cancelText: 'Batal' }
    );
    
    if (!result.isConfirmed) return;

    try {
      await productService.deleteProduct(id);
      await showSuccess('Produk berhasil dihapus', 'Berhasil');
      fetchProducts();
    } catch (err) {
      await showError(err.response?.data?.message || err.message, 'Gagal Menghapus');
    }
  };

  const filteredProducts = products.filter(product => {
    const matchSearch = product.BarangNama.toLowerCase().includes(search.toLowerCase());
    const matchFilter = filter === 'all' || product.BarangValidasiAdmin.toLowerCase() === filter;
    return matchSearch && matchFilter;
  });

  // Pagination logic
  const totalPages = Math.ceil(filteredProducts.length / itemsPerPage);
  const startIndex = (currentPage - 1) * itemsPerPage;
  const endIndex = startIndex + itemsPerPage;
  const paginatedProducts = filteredProducts.slice(startIndex, endIndex);

  // Reset to page 1 when search or filter changes
  useEffect(() => {
    setCurrentPage(1);
  }, [search, filter]);

  if (loading) return <Loading />;

  return (
    <div className="container mx-auto px-4 py-8">
      <div className="flex justify-between items-center mb-8">
        <h1 className="text-3xl font-bold">Produk Saya</h1>
        <Link
          to="/seller/products/add"
          className="bg-primary-500 text-white px-6 py-3 rounded-lg hover:bg-primary-600 transition font-semibold"
        >
          + Tambah Produk
        </Link>
      </div>

      {/* Search & Filter */}
      <div className="bg-white p-4 rounded-lg shadow mb-6">
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
          <input
            type="text"
            placeholder="Cari produk..."
            value={search}
            onChange={(e) => setSearch(e.target.value)}
            className="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
          />
          
          <select
            value={filter}
            onChange={(e) => setFilter(e.target.value)}
            className="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
          >
            <option value="all">Semua Status</option>
            <option value="pending">Pending</option>
            <option value="accepted">Accepted</option>
            <option value="declined">Declined</option>
          </select>
        </div>
      </div>

      {error && (
        <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-6">
          {error}
        </div>
      )}

      {/* Products Table */}
      {filteredProducts.length === 0 ? (
        <div className="bg-white rounded-lg shadow p-12 text-center">
          <p className="text-gray-500 text-lg mb-4">
            {search || filter !== 'all' ? 'Tidak ada produk yang cocok' : 'Anda belum memiliki produk'}
          </p>
          {!search && filter === 'all' && (
            <Link
              to="/seller/products/add"
              className="inline-block bg-primary-500 text-white px-6 py-3 rounded-lg hover:bg-primary-600 transition"
            >
              Tambah Produk Pertama
            </Link>
          )}
        </div>
      ) : (
        <div className="bg-white rounded-lg shadow overflow-hidden">
          <div className="overflow-x-auto">
            <table className="min-w-full divide-y divide-gray-200">
              <thead className="bg-gray-50">
                <tr>
                  <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Produk
                  </th>
                  <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Kategori
                  </th>
                  <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Harga
                  </th>
                  <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Stok
                  </th>
                  <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Status
                  </th>
                  <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Aksi
                  </th>
                </tr>
              </thead>
              <tbody className="bg-white divide-y divide-gray-200">
                {paginatedProducts.map((product) => (
                  <tr key={product.BarangID} className="hover:bg-gray-50">
                    <td className="px-6 py-4 whitespace-nowrap">
                      <div className="flex items-center">
                        <img
                          src={product.BarangGambar || 'https://via.placeholder.com/100?text=No+Image'}
                          alt={product.BarangNama}
                          className="h-12 w-12 rounded object-cover mr-3"
                          onError={(e) => {
                            e.target.src = 'https://via.placeholder.com/100?text=No+Image';
                          }}
                        />
                        <div>
                          <div className="font-medium text-gray-900">{product.BarangNama}</div>
                          <div className="text-sm text-gray-500 truncate max-w-xs">
                            {product.BarangDeskripsi}
                          </div>
                        </div>
                      </div>
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      {product.BarangKategori}
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                      {formatCurrency(product.BarangHarga)}
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      <span className={product.BarangStok < 10 ? 'text-red-600 font-semibold' : ''}>
                        {product.BarangStok}
                      </span>
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap">
                      <span className={`px-3 py-1 text-xs font-semibold rounded-full ${getStatusBadgeColor(product.BarangValidasiAdmin)}`}>
                        {product.BarangValidasiAdmin}
                      </span>
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                      <Link
                        to={`/seller/products/edit/${product.BarangID}`}
                        className="text-blue-600 hover:text-blue-900"
                      >
                        Edit
                      </Link>
                      <button
                        onClick={() => handleDelete(product.BarangID, product.BarangNama)}
                        className="text-red-600 hover:text-red-900"
                      >
                        Hapus
                      </button>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
          
          {/* Pagination */}
          <Pagination
            currentPage={currentPage}
            totalPages={totalPages}
            onPageChange={setCurrentPage}
            itemsPerPage={itemsPerPage}
            totalItems={filteredProducts.length}
          />
        </div>
      )}

      {/* Summary */}
      <div className="mt-6 grid grid-cols-1 md:grid-cols-4 gap-4">
        <div className="bg-white p-4 rounded-lg shadow">
          <div className="text-sm text-gray-600">Total Produk</div>
          <div className="text-2xl font-bold text-gray-900">{products.length}</div>
        </div>
        <div className="bg-yellow-50 p-4 rounded-lg shadow">
          <div className="text-sm text-yellow-800">Pending</div>
          <div className="text-2xl font-bold text-yellow-900">
            {products.filter(p => p.BarangValidasiAdmin === 'Pending').length}
          </div>
        </div>
        <div className="bg-primary-50 p-4 rounded-lg shadow">
          <div className="text-sm text-primary-800">Accepted</div>
          <div className="text-2xl font-bold text-primary-900">
            {products.filter(p => p.BarangValidasiAdmin === 'Accepted').length}
          </div>
        </div>
        <div className="bg-red-50 p-4 rounded-lg shadow">
          <div className="text-sm text-red-800">Declined</div>
          <div className="text-2xl font-bold text-red-900">
            {products.filter(p => p.BarangValidasiAdmin === 'Declined').length}
          </div>
        </div>
      </div>
    </div>
  );
};

export default SellerProductsPage;
