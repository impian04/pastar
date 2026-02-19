import { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';

const ProductForm = ({ initialData = null, onSubmit, loading = false, submitButtonText = 'Submit' }) => {
  const [formData, setFormData] = useState({
    BarangNama: '',
    BarangKategori: 'Sayuran',
    BarangHarga: '',
    BarangStok: '',
    BarangDeskripsi: ''
  });
  const [foto, setFoto] = useState(null);
  const [previewUrl, setPreviewUrl] = useState(null);
  const navigate = useNavigate();

  useEffect(() => {
    if (initialData) {
      setFormData({
        BarangNama: initialData.BarangNama || '',
        BarangKategori: initialData.BarangKategori || 'Sayuran',
        BarangHarga: initialData.BarangHarga || '',
        BarangStok: initialData.BarangStok || '',
        BarangDeskripsi: initialData.BarangDeskripsi || ''
      });
      if (initialData.BarangGambar) {
        setPreviewUrl(initialData.BarangGambar);
      }
    }
  }, [initialData]);

  const handleChange = (e) => {
    const { name, value } = e.target;
    setFormData(prev => ({
      ...prev,
      [name]: value
    }));
  };

  const handleFileChange = (e) => {
    const file = e.target.files[0];
    if (file) {
      setFoto(file);
      // Create preview URL
      const reader = new FileReader();
      reader.onloadend = () => {
        setPreviewUrl(reader.result);
      };
      reader.readAsDataURL(file);
    }
  };

  const handleSubmit = (e) => {
    e.preventDefault();
    
    const submitData = { ...formData };
    if (foto) {
      submitData.BarangGambar = foto;
    }
    
    onSubmit(submitData);
  };

  return (
    <form onSubmit={handleSubmit} className="space-y-6">
      <div>
        <label className="block text-sm font-medium text-gray-700 mb-2">
          Nama Produk *
        </label>
        <input
          type="text"
          name="BarangNama"
          required
          value={formData.BarangNama}
          onChange={handleChange}
          className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
          placeholder="Contoh: Bayam Segar"
        />
      </div>

      <div>
        <label className="block text-sm font-medium text-gray-700 mb-2">
          Kategori *
        </label>
        <select
          name="BarangKategori"
          value={formData.BarangKategori}
          onChange={handleChange}
          className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
        >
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

      <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label className="block text-sm font-medium text-gray-700 mb-2">
            Harga (Rp) *
          </label>
          <input
            type="number"
            name="BarangHarga"
            required
            min="0"
            step="100"
            value={formData.BarangHarga}
            onChange={handleChange}
            className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
            placeholder="15000"
          />
        </div>

        <div>
          <label className="block text-sm font-medium text-gray-700 mb-2">
            Stok *
          </label>
          <input
            type="number"
            name="BarangStok"
            required
            min="0"
            value={formData.BarangStok}
            onChange={handleChange}
            className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
            placeholder="50"
          />
        </div>
      </div>

      <div>
        <label className="block text-sm font-medium text-gray-700 mb-2">
          Deskripsi *
        </label>
        <textarea
          name="BarangDeskripsi"
          required
          rows="4"
          value={formData.BarangDeskripsi}
          onChange={handleChange}
          className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
          placeholder="Deskripsikan produk Anda..."
        />
      </div>

      <div>
        <label className="block text-sm font-medium text-gray-700 mb-2">
          Foto Produk {initialData ? '' : '*'}
        </label>
        <input
          type="file"
          accept="image/*"
          onChange={handleFileChange}
          required={!initialData}
          className="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100"
        />
        {previewUrl && (
          <div className="mt-4">
            <p className="text-sm text-gray-600 mb-2">Preview:</p>
            <img
              src={previewUrl}
              alt="Preview"
              className="w-48 h-48 object-cover rounded-lg border border-gray-300"
            />
          </div>
        )}
      </div>

      <div className="flex gap-4">
        <button
          type="submit"
          disabled={loading}
          className="flex-1 bg-primary-500 text-white py-3 px-6 rounded-lg font-semibold hover:bg-primary-600 transition disabled:opacity-50"
        >
          {loading ? 'Loading...' : submitButtonText}
        </button>
        <button
          type="button"
          onClick={() => navigate('/seller/products')}
          className="px-6 py-3 border border-gray-300 rounded-lg font-semibold hover:bg-gray-50 transition"
        >
          Batal
        </button>
      </div>
    </form>
  );
};

export default ProductForm;
