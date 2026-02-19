import api from '../api/axios';

export const paymentService = {
  async getPayments(params = {}) {
    const response = await api.get('/payments', { params });
    return response.data;
  },

  async getPaymentById(id) {
    const response = await api.get(`/payments/${id}`);
    return response.data.data;
  },

  async uploadPaymentProof(id, paymentData) {
    const formData = new FormData();
    formData.append('PaymentTipePembayaran', paymentData.type);
    formData.append('PaymentGambarBukti', paymentData.file);
    
    const response = await api.post(`/payments/${id}/upload`, formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    });
    return response.data;
  },

  async cancelPayment(id) {
    const response = await api.delete(`/payments/${id}/cancel`);
    return response.data;
  }
};
