import { useState, useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { productService } from '../services/productService';
import { showSuccess, showError } from '../utils/alert';
import ProductForm from '../components/products/ProductForm';
import Loading from '../components/common/Loading';

const EditProductPage = () => {
  const { id } = useParams();
  const [product, setProduct] = useState(null);
  const [loading, setLoading] = useState(true);
  const [submitting, setSubmitting] = useState(false);
  const [error, setError] = useState('');
  const navigate = useNavigate();

  useEffect(() => {
    fetchProduct();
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

  const handleSubmit = async (formData) => {
    try {
      setSubmitting(true);
      setError('');

      await productService.updateProduct(id, formData);
      
      await showSuccess('Produk berhasil diupdate!', 'Berhasil');
      navigate('/seller/products');
    } catch (err) {
      console.error('Error updating product:', err);
      const errorMessage = err.response?.data?.message || 'Gagal mengupdate produk';
      setError(errorMessage);
      await showError(errorMessage, 'Gagal Update');
    } finally {
      setSubmitting(false);
    }
  };

  if (loading) return <Loading />;

  if (error && !product) {
    return (
      <div className="container mx-auto px-4 py-8">
        <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
          {error}
        </div>
      </div>
    );
  }

  return (
    <div className="container mx-auto px-4 py-8">
      <div className="max-w-3xl mx-auto">
        <h1 className="text-3xl font-bold mb-8">Edit Produk</h1>

        {error && (
          <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-6">
            {error}
          </div>
        )}

        <div className="bg-white rounded-lg shadow-lg p-8">
          <ProductForm
            initialData={product}
            onSubmit={handleSubmit}
            loading={submitting}
            submitButtonText="Update Produk"
          />
        </div>
      </div>
    </div>
  );
};

export default EditProductPage;
