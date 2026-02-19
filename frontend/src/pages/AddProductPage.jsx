import { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { productService } from '../services/productService';
import { showSuccess, showError } from '../utils/alert';
import ProductForm from '../components/products/ProductForm';

const AddProductPage = () => {
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');
  const [validationErrors, setValidationErrors] = useState({});
  const navigate = useNavigate();

  const handleSubmit = async (formData) => {
    try {
      setLoading(true);
      setError('');
      setValidationErrors({});

      console.log('Submitting product data:', Object.keys(formData));

      await productService.createProduct(formData);
      
      await showSuccess('Produk berhasil ditambahkan! Menunggu validasi admin.', 'Berhasil');
      navigate('/seller/products');
    } catch (err) {
      console.error('Error creating product:', err);
      console.error('Error response:', err.response?.data);
      
      const errorMessage = err.response?.data?.message || 'Gagal menambahkan produk';
      setError(errorMessage);
      
      // Set validation errors if exists
      if (err.response?.data?.errors) {
        setValidationErrors(err.response.data.errors);
        const errorDetails = Object.entries(err.response.data.errors)
          .map(([key, value]) => `${key}: ${Array.isArray(value) ? value.join(', ') : value}`)
          .join('\n');
        await showError(`${errorMessage}\n\nDetail:\n${errorDetails}`, 'Gagal Menambahkan');
      } else {
        await showError(errorMessage, 'Gagal Menambahkan');
      }
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="container mx-auto px-4 py-8">
      <div className="max-w-3xl mx-auto">
        <h1 className="text-3xl font-bold mb-8">Tambah Produk Baru</h1>

        {error && (
          <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-6">
            <p className="font-semibold">{error}</p>
            {Object.keys(validationErrors).length > 0 && (
              <ul className="mt-2 list-disc list-inside">
                {Object.entries(validationErrors).map(([field, errors]) => (
                  <li key={field}>
                    <strong>{field}:</strong> {Array.isArray(errors) ? errors.join(', ') : errors}
                  </li>
                ))}
              </ul>
            )}
          </div>
        )}

        <div className="bg-white rounded-lg shadow-lg p-8">
          <ProductForm
            onSubmit={handleSubmit}
            loading={loading}
            submitButtonText="Tambah Produk"
          />
        </div>
      </div>
    </div>
  );
};

export default AddProductPage;
