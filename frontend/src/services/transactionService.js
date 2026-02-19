import api from '../api/axios';

export const transactionService = {
  async getTransactions(params = {}) {
    const response = await api.get('/transaksis', { params });
    return response.data;
  },

  async getTransactionById(id) {
    const response = await api.get(`/transaksis/${id}`);
    return response.data.data;
  },

  async createTransaction(transactionData) {
    const response = await api.post('/transaksis', transactionData);
    return response.data;
  },

  async bulkCheckout(checkoutData) {
    const response = await api.post('/transaksis/bulk', checkoutData);
    return response.data;
  },

  async uploadPayment(id, paymentData) {
    const formData = new FormData();
    formData.append('TransaksiTipePembayaran', paymentData.type);
    formData.append('TransaksiGambarBuktiPembayaran', paymentData.file);
    
    const response = await api.post(`/transaksis/${id}/payment`, formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    });
    return response.data;
  },

  async submitReview(id, reviewData) {
    const response = await api.post(`/transaksis/${id}/review`, {
      TransaksiRating: reviewData.rating,
      TransaksiKomentar: reviewData.comment
    });
    return response.data;
  },

  async updateStatus(id, status) {
    const response = await api.put(`/transaksis/${id}/status`, { status });
    return response.data;
  },

  async cancelTransaction(id) {
    const response = await api.delete(`/transaksis/${id}/cancel`);
    return response.data;
  }
};
