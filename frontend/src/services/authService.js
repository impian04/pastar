import api from '../api/axios';

export const authService = {
  async register(userData) {
    const formData = new FormData();
    Object.keys(userData).forEach(key => {
      const value = userData[key];
      // Only append non-null, non-undefined, and non-empty string values
      if (value !== null && value !== undefined && value !== '') {
        formData.append(key, value);
      }
    });
    
    console.log('Sending registration data:', Object.fromEntries(formData));
    
    const response = await api.post('/auth/register', formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    });
    
    console.log('Registration response:', response.data);
    
    if (!response.data.success) {
      throw new Error(response.data.message || 'Registration failed');
    }
    
    return response.data;
  },

  async login(email, password) {
    console.log('Attempting login with:', { email });
    
    const response = await api.post('/auth/login', {
      UserEmail: email,
      UserPassword: password
    });
    
    console.log('Login response:', response.data);
    
    if (!response.data.success || !response.data.data) {
      throw new Error(response.data.message || 'Login failed');
    }
    
    const { token, user } = response.data.data;
    
    if (!token || !user) {
      throw new Error('Invalid response format');
    }
    
    localStorage.setItem('token', token);
    localStorage.setItem('user', JSON.stringify(user));
    
    console.log('Login successful, user:', user);
    
    return response.data;
  },

  async logout() {
    try {
      await api.post('/auth/logout');
    } finally {
      localStorage.removeItem('token');
      localStorage.removeItem('user');
    }
  },

  async getCurrentUser() {
    const response = await api.get('/auth/me');
    return response.data.data;
  },

  async updateProfile(profileData) {
    const formData = new FormData();
    Object.keys(profileData).forEach(key => {
      const value = profileData[key];
      if (value !== null && value !== undefined && value !== '') {
        formData.append(key, value);
      }
    });
    
    const response = await api.post('/profile', formData, {
      headers: { 
        'Content-Type': 'multipart/form-data',
        'X-HTTP-Method-Override': 'PUT'
      }
    });
    
    if (response.data.success) {
      const user = response.data.data;
      localStorage.setItem('user', JSON.stringify(user));
    }
    
    return response.data;
  },

  getToken() {
    return localStorage.getItem('token');
  },

  getUser() {
    const user = localStorage.getItem('user');
    return user ? JSON.parse(user) : null;
  },

  isAuthenticated() {
    return !!this.getToken();
  },

  hasRole(role) {
    const user = this.getUser();
    return user?.UserRole === role;
  }
};
