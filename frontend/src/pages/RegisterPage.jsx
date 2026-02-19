import { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useAuth } from '../contexts/AuthContext';
import { showSuccess } from '../utils/alert';

const RegisterPage = () => {
  const [formData, setFormData] = useState({
    UserNama: '',
    UserEmail: '',
    UserPassword: '',
    UserNomorTelepon: '',
    UserAlamat: '',
    UserNamaToko: '',
    UserRole: 'Pembeli'
  });
  const [foto, setFoto] = useState(null);
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);
  
  const { register } = useAuth();
  const navigate = useNavigate();

  const handleChange = (e) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value
    });
  };

  const handleFileChange = (e) => {
    setFoto(e.target.files[0]);
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setError('');
    setLoading(true);

    try {
      const submitData = { ...formData };
      
      // Don't send UserNamaToko if user is Pembeli
      if (formData.UserRole === 'Pembeli') {
        delete submitData.UserNamaToko;
      }
      
      // Add photo if uploaded
      if (foto) {
        submitData.UserGambar = foto;
      }

      console.log('Submitting registration...');
      const response = await register(submitData);
      console.log('Registration response received:', response);
      
      if (response && response.success) {
        await showSuccess('Registrasi berhasil! Silakan login.', 'Registrasi Berhasil');
        navigate('/login');
      } else {
        throw new Error(response?.message || 'Registration failed');
      }
    } catch (err) {
      console.error('Registration error caught:', err);
      console.error('Error response:', err.response);
      
      // Show more detailed error if available
      let errorMessage;
      if (err.response?.data?.errors) {
        errorMessage = Object.values(err.response.data.errors).flat().join(', ');
      } else if (err.response?.data?.message) {
        errorMessage = err.response.data.message;
      } else if (err.message) {
        errorMessage = err.message;
      } else {
        errorMessage = 'Registration failed. Please try again.';
      }
      
      setError(errorMessage);
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="min-h-screen flex items-center justify-center py-12 px-4 bg-gradient-to-br from-primary-50 to-primary-100">
      <div className="max-w-md w-full">
        <div className="bg-white rounded-2xl shadow-soft-lg p-8">
          <div className="text-center mb-8">
            <div className="flex justify-center mb-4">
              <img src="/logo.png" alt="PASTAR Logo" className="h-16 w-auto" />
            </div>
            <h2 className="text-3xl font-bold text-secondary-800">
              Daftar Akun PASTAR
            </h2>
            <p className="mt-2 text-secondary-600">
              Sudah punya akun?{' '}
              <Link to="/login" className="text-primary-600 hover:text-primary-700 font-semibold">
                Login di sini
              </Link>
            </p>
          </div>

        <form className="space-y-5" onSubmit={handleSubmit}>
          {error && (
            <div className="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-lg">
              <p className="font-medium text-sm">⚠ {error}</p>
            </div>
          )}

          <div className="space-y-4">
            <div>
              <label htmlFor="UserNama" className="block text-sm font-semibold text-secondary-700 mb-2">
                Nama Lengkap *
              </label>
              <input
                id="UserNama"
                name="UserNama"
                type="text"
                required
                value={formData.UserNama}
                onChange={handleChange}
                className="input-field"
              />
            </div>

            <div>
              <label htmlFor="UserEmail" className="block text-sm font-semibold text-secondary-700 mb-2">
                Email *
              </label>
              <input
                id="UserEmail"
                name="UserEmail"
                type="email"
                required
                value={formData.UserEmail}
                onChange={handleChange}
                className="input-field"
              />
            </div>

            <div>
              <label htmlFor="UserPassword" className="block text-sm font-semibold text-secondary-700 mb-2">
                Password *
              </label>
              <input
                id="UserPassword"
                name="UserPassword"
                type="password"
                required
                value={formData.UserPassword}
                onChange={handleChange}
                className="input-field"
              />
            </div>

            <div>
              <label htmlFor="UserNomorTelepon" className="block text-sm font-semibold text-secondary-700 mb-2">
                Nomor Telepon *
              </label>
              <input
                id="UserNomorTelepon"
                name="UserNomorTelepon"
                type="tel"
                required
                value={formData.UserNomorTelepon}
                onChange={handleChange}
                className="input-field"
                placeholder="08123456789"
              />
            </div>

            <div>
              <label htmlFor="UserAlamat" className="block text-sm font-semibold text-secondary-700 mb-2">
                Alamat
              </label>
              <textarea
                id="UserAlamat"
                name="UserAlamat"
                rows="3"
                value={formData.UserAlamat}
                onChange={handleChange}
                className="input-field"
              />
            </div>

            <div>
              <label htmlFor="UserRole" className="block text-sm font-semibold text-secondary-700 mb-2">
                Daftar Sebagai *
              </label>
              <select
                id="UserRole"
                name="UserRole"
                value={formData.UserRole}
                onChange={handleChange}
                className="input-field"
              >
                <option value="Pembeli">Pembeli</option>
                <option value="Penjual">Penjual</option>
              </select>
            </div>

            {formData.UserRole === 'Penjual' && (
              <div>
                <label htmlFor="UserNamaToko" className="block text-sm font-semibold text-secondary-700 mb-2">
                  Nama Toko *
                </label>
                <input
                  id="UserNamaToko"
                  name="UserNamaToko"
                  type="text"
                  required
                  value={formData.UserNamaToko}
                  onChange={handleChange}
                  className="input-field"
                  placeholder="Toko Sayur Segar"
                />
              </div>
            )}

            <div>
              <label htmlFor="UserGambar" className="block text-sm font-semibold text-secondary-700 mb-2">
                Foto Profile
              </label>
              <input
                id="UserGambar"
                type="file"
                accept="image/*"
                onChange={handleFileChange}
                className="block w-full text-sm text-secondary-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 transition"
              />
            </div>
          </div>

          <button
            type="submit"
            disabled={loading}
            className="w-full btn-primary disabled:opacity-50 disabled:cursor-not-allowed mt-6"
          >
            {loading ? 'Loading...' : 'Daftar'}
          </button>
        </form>
        </div>
      </div>
    </div>
  );
};

export default RegisterPage;
