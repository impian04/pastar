import api from '../api/axios';

export const productService = {
  // Public endpoints
  async getProducts(params = {}) {
    const response = await api.get('/barangs', { params });
    return response.data;
  },

  async getProductById(id) {
    const response = await api.get(`/barangs/${id}`);
    return response.data.data;
  },

  async getProductReviews(id) {
    const response = await api.get(`/barangs/${id}/reviews`);
    return response.data;
  },

  // Seller endpoints
  async getMyProducts(params = {}) {
    const response = await api.get('/seller/barangs', { params });
    return response.data;
  },

  async createProduct(productData) {
    const formData = new FormData();
    Object.keys(productData).forEach(key => {
      formData.append(key, productData[key]);
    });
    
    const response = await api.post('/seller/barangs', formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    });
    return response.data;
  },

  async updateProduct(id, productData) {
    const formData = new FormData();
    Object.keys(productData).forEach(key => {
      if (productData[key] !== null && productData[key] !== undefined) {
        formData.append(key, productData[key]);
      }
    });
    
    const response = await api.post(`/seller/barangs/${id}`, formData, {
      headers: { 
        'Content-Type': 'multipart/form-data',
        'X-HTTP-Method-Override': 'PUT'
      }
    });
    return response.data;
  },

  async deleteProduct(id) {
    const response = await api.delete(`/seller/barangs/${id}`);
    return response.data;
  },

  // Admin endpoints
  async getPendingProducts(params = {}) {
    const response = await api.get('/admin/barangs', { 
      params: { status: 'Pending', ...params } 
    });
    return response.data;
  },

  async validateProduct(id, status) {
    const response = await api.put(`/admin/barangs/${id}/validate`, {
      status: status
    });
    return response.data;
  }
};
