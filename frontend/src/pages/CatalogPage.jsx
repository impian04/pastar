import { useState, useEffect } from 'react';
import { productService } from '../services/productService';
import ProductCard from '../components/products/ProductCard';
import Loading from '../components/common/Loading';
import Pagination from '../components/common/Pagination';

const CatalogPage = () => {
  const [products, setProducts] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [search, setSearch] = useState('');
  const [kategori, setKategori] = useState('');
  const [sortBy, setSortBy] = useState('newest');
  const [priceRange, setPriceRange] = useState({ min: '', max: '' });
  const [currentPage, setCurrentPage] = useState(1);
  const itemsPerPage = 12;

  useEffect(() => {
    fetchProducts();
  }, []);

  const fetchProducts = async () => {
    try {
      setLoading(true);
      const params = {};
      if (search) params.search = search;
      if (kategori) params.kategori = kategori;
      
      const response = await productService.getProducts(params);
      setProducts(response.data || []);
    } catch (err) {
      setError('Failed to load products');
      console.error(err);
    } finally {
      setLoading(false);
    }
  };

  const handleSearch = (e) => {
    e.preventDefault();
    fetchProducts();
  };

  const handleReset = () => {
    setSearch('');
    setKategori('');
    setSortBy('newest');
    setPriceRange({ min: '', max: '' });
    fetchProducts();
  };

  // Filter and sort products
  let filteredProducts = [...products];

  // Filter by price range
  if (priceRange.min || priceRange.max) {
    filteredProducts = filteredProducts.filter(product => {
      const price = product.BarangHarga;
      const min = priceRange.min ? parseInt(priceRange.min) : 0;
      const max = priceRange.max ? parseInt(priceRange.max) : Infinity;
      return price >= min && price <= max;
    });
  }

  // Sort products
  filteredProducts.sort((a, b) => {
    switch (sortBy) {
      case 'newest':
        return new Date(b.created_at) - new Date(a.created_at);
      case 'oldest':
        return new Date(a.created_at) - new Date(b.created_at);
      case 'price_low':
        return a.BarangHarga - b.BarangHarga;
      case 'price_high':
        return b.BarangHarga - a.BarangHarga;
      case 'rating':
        return (b.rating_average || 0) - (a.rating_average || 0);
      case 'name':
        return a.BarangNama.localeCompare(b.BarangNama);
      default:
        return 0;
    }
  });

  // Pagination logic
  const totalPages = Math.ceil(filteredProducts.length / itemsPerPage);
  const startIndex = (currentPage - 1) * itemsPerPage;
  const endIndex = startIndex + itemsPerPage;
  const paginatedProducts = filteredProducts.slice(startIndex, endIndex);

  // Reset to page 1 when filters change
  useEffect(() => {
    setCurrentPage(1);
  }, [search, kategori, sortBy, priceRange.min, priceRange.max]);

  if (loading) return <Loading />;

  return (
    <div className="container mx-auto px-4 py-8">
      <h1 className="text-3xl font-bold mb-8">Katalog Produk</h1>

      <div className="flex flex-col lg:flex-row gap-6">
        {/* Sidebar Filter - Sticky */}
        <aside className="lg:w-72 flex-shrink-0">
          <div className="bg-white rounded-lg shadow-md p-6 lg:sticky lg:top-24">
            <h2 className="text-xl font-bold mb-6 text-gray-800 border-b pb-3">Filter Produk</h2>
            
            <form onSubmit={handleSearch} className="space-y-6">
              {/* Search Bar */}
              <div>
                <label className="block text-sm font-semibold text-gray-700 mb-2">
                  🔍 Cari Produk
                </label>
                <input
                  type="text"
                  placeholder="Nama produk..."
                  value={search}
                  onChange={(e) => setSearch(e.target.value)}
                  className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
                />
              </div>

              {/* Category Filter */}
              <div>
                <label className="block text-sm font-semibold text-gray-700 mb-2">
                  📦 Kategori
                </label>
                <select
                  value={kategori}
                  onChange={(e) => setKategori(e.target.value)}
                  className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white"
                >
                  <option value="">Semua Kategori</option>
                  <option value="Sayuran">Sayuran</option>
                  <option value="Buah-buahan">Buah-buahan</option>
                  <option value="Daging">Daging</option>
                  <option value="Ikan">Ikan</option>
                  <option value="Bumbu">Bumbu</option>
                  <option value="Rempah">Rempah</option>
                  <option value="Telur">Telur</option>
                  <option value="Lainnya">Lainnya</option>
                </select>
              </div>

              {/* Price Range Filter */}
              <div>
                <label className="block text-sm font-semibold text-gray-700 mb-2">
                  💰 Rentang Harga
                </label>
                <div className="space-y-2">
                  <input
                    type="number"
                    placeholder="Harga Minimum"
                    value={priceRange.min}
                    onChange={(e) => setPriceRange({ ...priceRange, min: e.target.value })}
                    className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
                  />
                  <input
                    type="number"
                    placeholder="Harga Maximum"
                    value={priceRange.max}
                    onChange={(e) => setPriceRange({ ...priceRange, max: e.target.value })}
                    className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
                  />
                </div>
              </div>

              {/* Sort Filter */}
              <div>
                <label className="block text-sm font-semibold text-gray-700 mb-2">
                  🔄 Urutkan
                </label>
                <select
                  value={sortBy}
                  onChange={(e) => setSortBy(e.target.value)}
                  className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white"
                >
                  <option value="newest">Terbaru</option>
                  <option value="oldest">Terlama</option>
                  <option value="price_low">Harga Terendah</option>
                  <option value="price_high">Harga Tertinggi</option>
                  <option value="rating">Rating Tertinggi</option>
                  <option value="name">Nama (A-Z)</option>
                </select>
              </div>

              {/* Action Buttons */}
              <div className="space-y-2 pt-4 border-t">
                <button
                  type="submit"
                  className="w-full bg-primary-500 text-white px-4 py-2.5 rounded-lg hover:bg-primary-600 transition font-semibold shadow-sm"
                >
                  Terapkan Filter
                </button>
                <button
                  type="button"
                  onClick={handleReset}
                  className="w-full bg-gray-200 text-gray-700 px-4 py-2.5 rounded-lg hover:bg-gray-300 transition font-semibold"
                >
                  Reset Semua
                </button>
              </div>
            </form>
          </div>
        </aside>

        {/* Main Content */}
        <main className="flex-1 min-w-0">
          {error && (
            <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
              {error}
            </div>
          )}

          {/* Results Info */}
          <div className="mb-4 bg-white px-4 py-3 rounded-lg shadow-sm">
            <p className="text-gray-700">
              Menampilkan <span className="font-bold text-primary-600">{filteredProducts.length}</span> produk
            </p>
          </div>

          {/* Products Grid */}
          {filteredProducts.length === 0 ? (
            <div className="text-center py-16 bg-white rounded-lg shadow">
              <div className="text-6xl mb-4">🔍</div>
              <p className="text-gray-500 text-lg mb-2 font-semibold">Tidak ada produk ditemukan</p>
              <p className="text-gray-400">Coba ubah filter atau kata kunci pencarian</p>
            </div>
          ) : (
            <>
              <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                {paginatedProducts.map((product) => (
                  <ProductCard key={product.BarangID} product={product} />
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
        </main>
      </div>
    </div>
  );
};

export default CatalogPage;
