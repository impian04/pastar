import { useState, useEffect } from 'react';
import { useAuth } from '../contexts/AuthContext';
import { authService } from '../services/authService';
import { showSuccess, showError } from '../utils/alert';
import Loading from '../components/common/Loading';

const ProfilePage = () => {
  const { user: authUser } = useAuth();
  const [user, setUser] = useState(null);
  const [loading, setLoading] = useState(true);
  const [editing, setEditing] = useState(false);
  const [imageFile, setImageFile] = useState(null);
  const [imagePreview, setImagePreview] = useState(null);
  const [formData, setFormData] = useState({
    UserNama: '',
    UserEmail: '',
    UserNomorTelepon: '',
    UserAlamat: ''
  });

  useEffect(() => {
    fetchProfile();
  }, []);

  const fetchProfile = async () => {
    try {
      const data = await authService.getCurrentUser();
      setUser(data);
      setFormData({
        UserNama: data.UserNama,
        UserEmail: data.UserEmail,
        UserNomorTelepon: data.UserNomorTelepon,
        UserAlamat: data.UserAlamat || ''
      });
      setImagePreview(data.UserGambar);
    } catch (err) {
      console.error('Failed to load profile', err);
    } finally {
      setLoading(false);
    }
  };

  const handleChange = (e) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value
    });
  };

  const handleImageChange = (e) => {
    const file = e.target.files[0];
    if (file) {
      setImageFile(file);
      const reader = new FileReader();
      reader.onloadend = () => {
        setImagePreview(reader.result);
      };
      reader.readAsDataURL(file);
    }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      const updateData = { ...formData };
      if (imageFile) {
        updateData.UserGambar = imageFile;
      }
      
      const response = await authService.updateProfile(updateData);
      
      if (response.success) {
        await showSuccess('Profile berhasil diperbarui!', 'Berhasil');
        await fetchProfile();
        setEditing(false);
        setImageFile(null);
      }
    } catch (err) {
      await showError(err.response?.data?.message || 'Gagal memperbarui profile', 'Gagal');
      console.error('Update profile error:', err);
    }
  };

  if (loading) return <Loading />;
  if (!user) return <div>User not found</div>;

  return (
    <div className="container mx-auto px-4 py-8">
      <div className="max-w-2xl mx-auto bg-white rounded-lg shadow-lg p-8">
        <h1 className="text-3xl font-bold mb-6">Profile</h1>

        {!editing ? (
          <div className="space-y-4">
            {/* User Avatar */}
            <div className="flex justify-center mb-6">
              <div className="w-32 h-32 rounded-full overflow-hidden bg-gray-200 flex items-center justify-center">
                {user.UserGambar ? (
                  <img 
                    src={user.UserGambar} 
                    alt={user.UserNama}
                    className="w-full h-full object-cover"
                    onError={(e) => {
                      e.target.style.display = 'none';
                      e.target.parentElement.innerHTML = `<span class="text-4xl text-gray-500">${user.UserNama.charAt(0).toUpperCase()}</span>`;
                    }}
                  />
                ) : (
                  <span className="text-4xl text-gray-500">
                    {user.UserNama.charAt(0).toUpperCase()}
                  </span>
                )}
              </div>
            </div>

            <div>
              <label className="text-gray-600">Nama:</label>
              <p className="text-lg font-medium">{user.UserNama}</p>
            </div>
            
            <div>
              <label className="text-gray-600">Email:</label>
              <p className="text-lg font-medium">{user.UserEmail}</p>
            </div>
            
            <div>
              <label className="text-gray-600">Nomor Telepon:</label>
              <p className="text-lg font-medium">{user.UserNomorTelepon}</p>
            </div>
            
            <div>
              <label className="text-gray-600">Alamat:</label>
              <p className="text-lg font-medium">{user.UserAlamat || '-'}</p>
            </div>
            
            <div>
              <label className="text-gray-600">Role:</label>
              <p className="text-lg font-medium">
                <span className="bg-primary-100 text-primary-800 px-3 py-1 rounded">
                  {user.UserRole}
                </span>
              </p>
            </div>

            <button
              onClick={() => setEditing(true)}
              className="mt-6 bg-primary-500 text-white px-6 py-2 rounded-lg hover:bg-primary-600 transition"
            >
              Edit Profile
            </button>
          </div>
        ) : (
          <form onSubmit={handleSubmit} className="space-y-4">
            {/* Image Upload */}
            <div>
              <label className="block text-gray-700 mb-2">Foto Profile:</label>
              <div className="flex items-center gap-4">
                <div className="w-24 h-24 rounded-full overflow-hidden bg-gray-200 flex items-center justify-center flex-shrink-0">
                  {imagePreview ? (
                    <img 
                      src={imagePreview} 
                      alt="Preview"
                      className="w-full h-full object-cover"
                    />
                  ) : (
                    <span className="text-3xl text-gray-500">
                      {formData.UserNama.charAt(0).toUpperCase()}
                    </span>
                  )}
                </div>
                <div className="flex-1">
                  <input
                    type="file"
                    accept="image/*"
                    onChange={handleImageChange}
                    className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
                  />
                  <p className="text-sm text-gray-500 mt-1">Format: JPG, JPEG, PNG (Max: 2MB)</p>
                </div>
              </div>
            </div>

            <div>
              <label className="block text-gray-700 mb-2">Nama:</label>
              <input
                type="text"
                name="UserNama"
                value={formData.UserNama}
                onChange={handleChange}
                className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
              />
            </div>
            
            <div>
              <label className="block text-gray-700 mb-2">Email:</label>
              <input
                type="email"
                name="UserEmail"
                value={formData.UserEmail}
                onChange={handleChange}
                className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
              />
            </div>
            
            <div>
              <label className="block text-gray-700 mb-2">Nomor Telepon:</label>
              <input
                type="tel"
                name="UserNomorTelepon"
                value={formData.UserNomorTelepon}
                onChange={handleChange}
                className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
              />
            </div>
            
            <div>
              <label className="block text-gray-700 mb-2">Alamat:</label>
              <textarea
                name="UserAlamat"
                value={formData.UserAlamat}
                onChange={handleChange}
                rows="3"
                className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
              />
            </div>

            <div className="flex gap-4">
              <button
                type="submit"
                className="bg-primary-500 text-white px-6 py-2 rounded-lg hover:bg-primary-600 transition"
              >
                Save Changes
              </button>
              <button
                type="button"
                onClick={() => setEditing(false)}
                className="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition"
              >
                Cancel
              </button>
            </div>
          </form>
        )}
      </div>
    </div>
  );
};

export default ProfilePage;
