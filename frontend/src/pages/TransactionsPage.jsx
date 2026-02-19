import { useState, useEffect } from 'react';
import { transactionService } from '../services/transactionService';
import { paymentService } from '../services/paymentService';
import { formatCurrency, formatDateTime, getStatusBadgeColor } from '../utils/formatters';
import { useAuth } from '../contexts/AuthContext';
import { showSuccess, showError, showConfirm } from '../utils/alert';
import Loading from '../components/common/Loading';
import Pagination from '../components/common/Pagination';

const TransactionsPage = () => {
  const { user } = useAuth();
  const [payments, setPayments] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [filter, setFilter] = useState('all');
  const [selectedPayment, setSelectedPayment] = useState(null);
  const [showPaymentModal, setShowPaymentModal] = useState(false);
  const [selectedTransaction, setSelectedTransaction] = useState(null);
  const [showReviewModal, setShowReviewModal] = useState(false);
  const [currentPage, setCurrentPage] = useState(1);
  const itemsPerPage = 5;

  const isPembeli = user?.UserRole === 'Pembeli';
  const isPenjual = user?.UserRole === 'Penjual';

  useEffect(() => {
    fetchPayments();
  }, []);

  const fetchPayments = async () => {
    try {
      setLoading(true);
      const response = await paymentService.getPayments();
      console.log('Payments response:', response);
      setPayments(response.data || []);
    } catch (err) {
      console.error('Error fetching payments:', err);
      setError('Failed to load payments');
    } finally {
      setLoading(false);
    }
  };

  const handleCancelPayment = async (paymentId) => {
    const result = await showConfirm(
      'Semua pesanan dalam pembayaran ini akan dibatalkan.',
      'Batalkan Pembayaran?',
      { confirmText: 'Ya, Batalkan', cancelText: 'Tidak' }
    );
    
    if (!result.isConfirmed) return;

    try {
      await paymentService.cancelPayment(paymentId);
      await showSuccess('Pembayaran berhasil dibatalkan');
      fetchPayments();
    } catch (err) {
      await showError(err.response?.data?.message || err.message, 'Gagal Membatalkan');
    }
  };

  const handleUpdateStatus = async (transactionId, newStatus) => {
    const result = await showConfirm(
      `Status akan diubah menjadi ${newStatus}`,
      'Update Status Transaksi?',
      { confirmText: 'Ya, Update', cancelText: 'Batal' }
    );
    
    if (!result.isConfirmed) return;

    try {
      await transactionService.updateStatus(transactionId, newStatus);
      await showSuccess('Status transaksi berhasil diupdate');
      fetchPayments();
    } catch (err) {
      await showError(err.response?.data?.message || err.message, 'Gagal Update Status');
    }
  };

  const filteredPayments = payments.filter(payment => {
    if (filter === 'all') return true;
    return payment.PaymentStatus.toLowerCase() === filter;
  });

  // Pagination logic
  const totalPages = Math.ceil(filteredPayments.length / itemsPerPage);
  const startIndex = (currentPage - 1) * itemsPerPage;
  const endIndex = startIndex + itemsPerPage;
  const paginatedPayments = filteredPayments.slice(startIndex, endIndex);

  // Reset to page 1 when filter changes
  useEffect(() => {
    setCurrentPage(1);
  }, [filter]);

  if (loading) return <Loading />;

  return (
    <div className="container mx-auto px-4 py-8">
      <h1 className="text-3xl font-bold mb-8">
        {user?.UserRole === 'Pembeli' ? 'Pesanan Saya' : 'Transaksi'}
      </h1>

      {/* Filter */}
      <div className="bg-white p-4 rounded-lg shadow mb-6">
        <div className="flex flex-wrap gap-2">
          <button
            onClick={() => setFilter('all')}
            className={`px-4 py-2 rounded-lg font-medium transition ${
              filter === 'all'
                ? 'bg-primary-500 text-white'
                : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
            }`}
          >
            Semua
          </button>
          
          {isPembeli ? (
            <>
              <button
                onClick={() => setFilter('pending')}
                className={`px-4 py-2 rounded-lg font-medium transition ${
                  filter === 'pending'
                    ? 'bg-primary-600 text-white'
                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                }`}
              >
                Belum Bayar
              </button>
              <button
                onClick={() => setFilter('paid')}
                className={`px-4 py-2 rounded-lg font-medium transition ${
                  filter === 'paid'
                    ? 'bg-green-600 text-white'
                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                }`}
              >
                Sudah Bayar
              </button>
              <button
                onClick={() => setFilter('cancelled')}
                className={`px-4 py-2 rounded-lg font-medium transition ${
                  filter === 'cancelled'
                    ? 'bg-red-600 text-white'
                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                }`}
              >
                Dibatalkan
              </button>
            </>
          ) : (
            <>
              <button
                onClick={() => setFilter('pending')}
                className={`px-4 py-2 rounded-lg font-medium transition ${
                  filter === 'pending'
                    ? 'bg-primary-600 text-white'
                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                }`}
              >
                Belum Bayar
              </button>
              <button
                onClick={() => setFilter('paid')}
                className={`px-4 py-2 rounded-lg font-medium transition ${
                  filter === 'paid'
                    ? 'bg-green-600 text-white'
                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                }`}
              >
                Sudah Bayar
              </button>
              <button
                onClick={() => setFilter('cancelled')}
                className={`px-4 py-2 rounded-lg font-medium transition ${
                  filter === 'cancelled'
                    ? 'bg-red-600 text-white'
                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                }`}
              >
                Dibatalkan
              </button>
            </>
          )}
        </div>
      </div>

      {error && (
        <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-6">
          {error}
        </div>
      )}

      {/* For Pembeli: Show Payments */}
      {isPembeli && (
        <>
          {filteredPayments.length === 0 ? (
            <div className="bg-white rounded-lg shadow p-12 text-center">
              <div className="text-6xl mb-4">📦</div>
              <p className="text-gray-500 text-lg">
                {filter === 'all' ? 'Belum ada pembayaran' : `Tidak ada pembayaran dengan status ${filter}`}
              </p>
            </div>
          ) : (
            <div className="space-y-6">
              {paginatedPayments.map((payment) => (
                <div key={payment.PaymentID} className="bg-white rounded-lg shadow-lg overflow-hidden border-2 border-primary-100">
                  {/* Payment Header */}
                  <div className="bg-gradient-to-r from-primary-50 to-primary-100 p-4 border-b border-primary-200">
                    <div className="flex justify-between items-center">
                      <div>
                        <div className="flex items-center gap-3 mb-1">
                          <h3 className="text-lg font-bold text-gray-900">
                            💳 Pembayaran: {payment.PaymentNomor}
                          </h3>
                          <span className={`px-3 py-1 text-xs font-semibold rounded-full ${
                            payment.PaymentStatus === 'Pending' ? 'bg-yellow-100 text-yellow-800' :
                            payment.PaymentStatus === 'Paid' ? 'bg-green-100 text-green-800' :
                            'bg-red-100 text-red-800'
                          }`}>
                            {payment.PaymentStatus === 'Pending' ? 'Menunggu Pembayaran' : 
                             payment.PaymentStatus === 'Paid' ? 'Terbayar' : 'Dibatalkan'}
                          </span>
                        </div>
                        <p className="text-sm text-gray-600">
                          {formatDateTime(payment.created_at)}
                        </p>
                      </div>
                      <div className="text-right">
                        <p className="text-sm text-gray-600 mb-1">Total Pembayaran</p>
                        <div className="text-2xl font-bold text-primary-600">
                          {formatCurrency(payment.PaymentTotalHarga)}
                        </div>
                      </div>
                    </div>
                  </div>

                  {/* Items in Payment */}
                  <div className="p-4">
                    <p className="text-sm font-semibold text-gray-700 mb-3">
                      {payment.transaksis?.length || 0} Item Pesanan:
                    </p>
                    <div className="space-y-3">
                      {payment.transaksis?.map((transaksi) => (
                        <div key={transaksi.TransaksiID} className="flex items-center gap-4 p-3 bg-gray-50 rounded-lg">
                          <img
                            src={transaksi.barang?.BarangGambar || 'https://via.placeholder.com/80'}
                            alt={transaksi.barang?.BarangNama}
                            className="w-16 h-16 object-cover rounded"
                            onError={(e) => { e.target.src = 'https://via.placeholder.com/80'; }}
                          />
                          <div className="flex-1">
                            <h4 className="font-semibold text-gray-900">{transaksi.barang?.BarangNama}</h4>
                            <p className="text-sm text-gray-600">
                              Invoice: {transaksi.TransaksiNomorInvoice}
                            </p>
                            <p className="text-sm text-gray-600">
                              {transaksi.TransaksiJumlah}x @ {formatCurrency(transaksi.barang?.BarangHarga || 0)}
                            </p>
                          </div>
                          <div className="text-right">
                            <span className={`px-2 py-1 text-xs font-semibold rounded ${getStatusBadgeColor(transaksi.TransaksiStatus)}`}>
                              {transaksi.TransaksiStatus}
                            </span>
                            <p className="font-bold text-gray-900 mt-1">
                              {formatCurrency(transaksi.TransaksiTotalHarga)}
                            </p>
                            {/* Review button for completed items */}
                            {transaksi.TransaksiStatus === 'Selesai' && !transaksi.TransaksiRating && (
                              <button
                                onClick={() => {
                                  setSelectedTransaction(transaksi);
                                  setShowReviewModal(true);
                                }}
                                className="mt-2 text-xs bg-primary-600 text-white px-3 py-1 rounded hover:bg-primary-700 transition font-semibold"
                              >
                                ⭐ Beri Review
                              </button>
                            )}
                            {/* Show review if exists */}
                            {transaksi.TransaksiRating && (
                              <div className="mt-2 text-xs text-yellow-600 font-semibold">
                                ★ {transaksi.TransaksiRating}/5
                              </div>
                            )}
                          </div>
                        </div>
                      ))}
                    </div>

                    {/* Payment Info */}
                    {payment.PaymentTipePembayaran && (
                      <div className="mt-4 p-3 bg-primary-50 rounded-lg">
                        <p className="text-sm text-gray-700">
                          <span className="font-semibold">Metode Pembayaran:</span> {payment.PaymentTipePembayaran}
                        </p>
                        {payment.PaymentGambarBukti && (
                          <a
                            href={payment.PaymentGambarBukti}
                            target="_blank"
                            rel="noopener noreferrer"
                            className="text-sm text-primary-600 hover:underline mt-1 inline-block"
                          >
                            📎 Lihat Bukti Pembayaran
                          </a>
                        )}
                      </div>
                    )}

                    {/* Shipping Info */}
                    {payment.transaksis?.[0] && (
                      <div className="mt-4 p-3 bg-gray-50 rounded-lg text-sm">
                        <p><span className="font-semibold">Penerima:</span> {payment.transaksis[0].TransaksiNamaPenerima}</p>
                        <p><span className="font-semibold">Telepon:</span> {payment.transaksis[0].TransaksiTeleponPenerima}</p>
                        <p><span className="font-semibold">Alamat:</span> {payment.transaksis[0].TransaksiAlamatPengiriman}</p>
                      </div>
                    )}

                    {/* Actions */}
                    <div className="mt-4 flex gap-2">
                      {payment.PaymentStatus === 'Pending' && (
                        <>
                          <button
                            onClick={() => {
                              setSelectedPayment(payment);
                              setShowPaymentModal(true);
                            }}
                            className="flex-1 bg-primary-500 text-white px-4 py-2.5 rounded-lg hover:bg-primary-600 transition font-semibold"
                          >
                            💳 Upload Bukti Pembayaran
                          </button>
                          <button
                            onClick={() => handleCancelPayment(payment.PaymentID)}
                            className="bg-red-600 text-white px-4 py-2.5 rounded-lg hover:bg-red-700 transition font-semibold"
                          >
                            Batalkan
                          </button>
                        </>
                      )}
                      {payment.PaymentStatus === 'Paid' && (
                        <div className="flex-1 p-3 bg-green-50 border-l-4 border-green-500 text-green-800 text-sm">
                          ✅ Pembayaran telah diterima. Pesanan sedang diproses oleh penjual.
                        </div>
                      )}
                    </div>
                  </div>
                </div>
              ))}
            </div>
          )}

          {/* Pagination for Pembeli */}
          {filteredPayments.length > 0 && (
            <div className="mt-6">
              <Pagination
                currentPage={currentPage}
                totalPages={totalPages}
                onPageChange={setCurrentPage}
                itemsPerPage={itemsPerPage}
                totalItems={filteredPayments.length}
              />
            </div>
          )}
        </>
      )}

      {/* For Penjual/Admin: Show Payment Groups */}
      {!isPembeli && (
        <>
          {filteredPayments.length === 0 ? (
            <div className="bg-white rounded-lg shadow p-12 text-center">
              <div className="text-6xl mb-4">📦</div>
              <p className="text-gray-500 text-lg">
                {filter === 'all' ? 'Belum ada transaksi' : `Tidak ada transaksi dengan status ${filter}`}
              </p>
            </div>
          ) : (
            <div className="space-y-6">
              {paginatedPayments.map((payment) => (
                <div key={payment.PaymentID} className="bg-white rounded-lg shadow-lg overflow-hidden border-2 border-primary-100">
                  {/* Payment Header */}
                  <div className="bg-gradient-to-r from-primary-50 to-primary-100 p-4 border-b border-primary-200">
                    <div className="flex justify-between items-center">
                      <div>
                        <div className="flex items-center gap-3 mb-1">
                          <h3 className="text-lg font-bold text-gray-900">
                            💳 Pembayaran: {payment.PaymentNomor}
                          </h3>
                          <span className={`px-3 py-1 text-xs font-semibold rounded-full ${
                            payment.PaymentStatus === 'Pending' ? 'bg-yellow-100 text-yellow-800' :
                            payment.PaymentStatus === 'Paid' ? 'bg-green-100 text-green-800' :
                            'bg-red-100 text-red-800'
                          }`}>
                            {payment.PaymentStatus === 'Pending' ? 'Menunggu Pembayaran' : 
                             payment.PaymentStatus === 'Paid' ? 'Terbayar' : 'Dibatalkan'}
                          </span>
                        </div>
                        <p className="text-sm text-gray-600">
                          {formatDateTime(payment.created_at)}
                        </p>
                        {payment.transaksis?.[0]?.user && (
                          <p className="text-sm text-gray-700 mt-1">
                            <span className="font-semibold">Pembeli:</span> {payment.transaksis[0].user.UserNama}
                          </p>
                        )}
                      </div>
                      <div className="text-right">
                        <p className="text-sm text-gray-600 mb-1">Total Pembayaran</p>
                        <div className="text-2xl font-bold text-blue-600">
                          {formatCurrency(payment.PaymentTotalHarga)}
                        </div>
                      </div>
                    </div>
                  </div>

                  {/* Items in Payment */}
                  <div className="p-4">
                    <p className="text-sm font-semibold text-gray-700 mb-3">
                      {payment.transaksis?.length || 0} Item Pesanan:
                    </p>
                    <div className="space-y-3">
                      {payment.transaksis?.map((transaksi) => (
                        <div key={transaksi.TransaksiID} className="p-3 bg-gray-50 rounded-lg border border-gray-200">
                          <div className="flex items-center gap-4 mb-3">
                            <img
                              src={transaksi.barang?.BarangGambar || 'https://via.placeholder.com/80'}
                              alt={transaksi.barang?.BarangNama}
                              className="w-16 h-16 object-cover rounded"
                              onError={(e) => { e.target.src = 'https://via.placeholder.com/80'; }}
                            />
                            <div className="flex-1">
                              <h4 className="font-semibold text-gray-900">{transaksi.barang?.BarangNama}</h4>
                              <p className="text-sm text-gray-600">
                                Invoice: {transaksi.TransaksiNomorInvoice}
                              </p>
                              <p className="text-sm text-gray-600">
                                {transaksi.TransaksiJumlah}x @ {formatCurrency(transaksi.barang?.BarangHarga || 0)}
                              </p>
                            </div>
                            <div className="text-right">
                              <span className={`px-2 py-1 text-xs font-semibold rounded ${getStatusBadgeColor(transaksi.TransaksiStatus)}`}>
                                {transaksi.TransaksiStatus}
                              </span>
                              <p className="font-bold text-gray-900 mt-1">
                                {formatCurrency(transaksi.TransaksiTotalHarga)}
                              </p>
                            </div>
                          </div>

                          {/* Per-item actions for seller */}
                          {isPenjual && transaksi.TransaksiStatus === 'Progress' && (
                            <div className="flex gap-2 mt-2">
                              <button
                                onClick={() => handleUpdateStatus(transaksi.TransaksiID, 'Selesai')}
                                className="flex-1 bg-green-600 text-white px-3 py-1.5 rounded text-sm font-semibold hover:bg-green-700 transition"
                              >
                                ✓ Tandai Selesai
                              </button>
                            </div>
                          )}

                          {/* Status info for Progress items */}
                          {transaksi.TransaksiStatus === 'Progress' && (
                            <div className="mt-2 p-2 bg-primary-50 text-primary-800 text-xs rounded">
                              📦 Silakan proses pesanan dan tandai selesai setelah barang dikirim
                            </div>
                          )}
                          
                          {/* Review info for completed items */}
                          {transaksi.TransaksiRating && (
                            <div className="mt-2 p-2 bg-primary-50 rounded">
                              <div className="flex items-center gap-2 text-xs">
                                <span className="text-yellow-500">★</span>
                                <span className="font-semibold">{transaksi.TransaksiRating}/5</span>
                              </div>
                              {transaksi.TransaksiKomentar && (
                                <p className="text-xs text-gray-700 mt-1">{transaksi.TransaksiKomentar}</p>
                              )}
                            </div>
                          )}
                        </div>
                      ))}
                    </div>

                    {/* Payment Info - Show once */}
                    {payment.PaymentTipePembayaran && (
                      <div className="mt-4 p-3 bg-primary-50 rounded-lg">
                        <p className="text-sm text-gray-700 mb-2">
                          <span className="font-semibold">Metode Pembayaran:</span> {payment.PaymentTipePembayaran}
                        </p>
                        {payment.PaymentGambarBukti && (
                          <a
                            href={payment.PaymentGambarBukti}
                            target="_blank"
                            rel="noopener noreferrer"
                            className="inline-flex items-center gap-2 text-sm text-primary-600 hover:underline font-semibold"
                          >
                            📎 Lihat Bukti Pembayaran
                          </a>
                        )}
                      </div>
                    )}

                    {/* Shipping Info - Show once */}
                    {payment.transaksis?.[0] && (
                      <div className="mt-4 p-3 bg-gray-50 rounded-lg text-sm">
                        <p className="font-semibold text-gray-700 mb-2">📍 Informasi Pengiriman:</p>
                        <p><span className="font-semibold">Penerima:</span> {payment.transaksis[0].TransaksiNamaPenerima}</p>
                        <p><span className="font-semibold">Telepon:</span> {payment.transaksis[0].TransaksiTeleponPenerima}</p>
                        <p><span className="font-semibold">Alamat:</span> {payment.transaksis[0].TransaksiAlamatPengiriman}</p>
                      </div>
                    )}
                  </div>
                </div>
              ))}
            </div>
          )}

          {/* Pagination for Penjual/Admin */}
          {filteredPayments.length > 0 && (
            <div className="mt-6">
              <Pagination
                currentPage={currentPage}
                totalPages={totalPages}
                onPageChange={setCurrentPage}
                itemsPerPage={itemsPerPage}
                totalItems={filteredPayments.length}
              />
            </div>
          )}
        </>
      )}

      {/* Modals */}
      {showPaymentModal && selectedPayment && (
        <PaymentModal
          payment={selectedPayment}
          onClose={() => {
            setShowPaymentModal(false);
            setSelectedPayment(null);
          }}
          onSuccess={() => {
            fetchPayments();
            setShowPaymentModal(false);
            setSelectedPayment(null);
          }}
        />
      )}

      {showReviewModal && selectedTransaction && (
        <ReviewModal
          transaction={selectedTransaction}
          onClose={() => {
            setShowReviewModal(false);
            setSelectedTransaction(null);
          }}
          onSuccess={() => {
            if (isPembeli) {
              fetchPayments();
            } else {
              fetchTransactions();
            }
            setShowReviewModal(false);
            setSelectedTransaction(null);
          }}
        />
      )}
    </div>
  );
};

// Payment Modal Component
const PaymentModal = ({ payment, onClose, onSuccess }) => {
  const [paymentType, setPaymentType] = useState('Transfer Bank');
  const [paymentProof, setPaymentProof] = useState(null);
  const [uploading, setUploading] = useState(false);

  const handleSubmit = async (e) => {
    e.preventDefault();
    
    if (!paymentProof) {
      await showError('Silakan upload bukti pembayaran', 'Bukti Pembayaran Diperlukan');
      return;
    }

    try {
      setUploading(true);
      await paymentService.uploadPaymentProof(payment.PaymentID, {
        type: paymentType,
        file: paymentProof
      });
      await showSuccess('Bukti pembayaran berhasil diupload! Semua pesanan akan diproses.', 'Upload Berhasil');
      onSuccess();
    } catch (err) {
      await showError(err.response?.data?.message || err.message, 'Gagal Upload');
    } finally {
      setUploading(false);
    }
  };

  return (
    <div className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
      <div className="bg-white rounded-lg max-w-md w-full p-6">
        <h3 className="text-xl font-bold mb-4">💳 Upload Bukti Pembayaran</h3>
        
        <form onSubmit={handleSubmit}>
          <div className="mb-4 p-4 bg-primary-50 rounded-lg">
            <p className="text-sm text-gray-700 mb-2">Nomor Pembayaran:</p>
            <p className="font-bold text-gray-900">{payment.PaymentNomor}</p>
            <p className="text-sm text-gray-600 mt-3 mb-1">Total yang harus dibayar:</p>
            <div className="text-3xl font-bold text-primary-600">
              {formatCurrency(payment.PaymentTotalHarga)}
            </div>
            <p className="text-xs text-gray-600 mt-2">
              Untuk {payment.transaksis?.length || 0} item pesanan
            </p>
          </div>

          <div className="mb-4">
            <label className="block text-sm font-medium text-gray-700 mb-2">
              Metode Pembayaran
            </label>
            <select
              value={paymentType}
              onChange={(e) => setPaymentType(e.target.value)}
              className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
            >
              <option>Transfer Bank</option>
              <option>E-Wallet</option>
              <option>COD</option>
            </select>
          </div>

          <div className="mb-6">
            <label className="block text-sm font-medium text-gray-700 mb-2">
              Bukti Pembayaran
            </label>
            <input
              type="file"
              accept="image/*"
              required
              onChange={(e) => setPaymentProof(e.target.files[0])}
              className="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100"
            />
          </div>

          <div className="flex gap-3">
            <button
              type="submit"
              disabled={uploading}
              className="flex-1 bg-primary-500 text-white py-2 px-4 rounded-lg hover:bg-primary-600 transition font-semibold disabled:opacity-50"
            >
              {uploading ? 'Uploading...' : 'Upload'}
            </button>
            <button
              type="button"
              onClick={onClose}
              className="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition font-semibold"
            >
              Batal
            </button>
          </div>
        </form>
      </div>
    </div>
  );
};

// Review Modal Component
const ReviewModal = ({ transaction, onClose, onSuccess }) => {
  const [rating, setRating] = useState(5);
  const [comment, setComment] = useState('');
  const [submitting, setSubmitting] = useState(false);

  const handleSubmit = async (e) => {
    e.preventDefault();

    try {
      setSubmitting(true);
      await transactionService.submitReview(transaction.TransaksiID, {
        rating,
        comment
      });
      await showSuccess('Review berhasil dikirim!', 'Terima Kasih!');
      onSuccess();
    } catch (err) {
      await showError(err.response?.data?.message || err.message, 'Gagal Mengirim Review');
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <div className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
      <div className="bg-white rounded-lg max-w-md w-full p-6">
        <h3 className="text-xl font-bold mb-4">Beri Review</h3>
        
        <form onSubmit={handleSubmit}>
          <div className="mb-4">
            <p className="text-sm text-gray-600 mb-2">Produk:</p>
            <p className="font-semibold">{transaction.barang?.BarangNama}</p>
          </div>

          <div className="mb-4">
            <label className="block text-sm font-medium text-gray-700 mb-2">
              Rating
            </label>
            <div className="flex gap-2">
              {[1, 2, 3, 4, 5].map((star) => (
                <button
                  key={star}
                  type="button"
                  onClick={() => setRating(star)}
                  className="text-3xl transition"
                >
                  {star <= rating ? '★' : '☆'}
                </button>
              ))}
            </div>
          </div>

          <div className="mb-6">
            <label className="block text-sm font-medium text-gray-700 mb-2">
              Komentar
            </label>
            <textarea
              value={comment}
              onChange={(e) => setComment(e.target.value)}
              rows="4"
              className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
              placeholder="Bagikan pengalaman Anda..."
            />
          </div>

          <div className="flex gap-3">
            <button
              type="submit"
              disabled={submitting}
              className="flex-1 bg-primary-600 text-white py-2 px-4 rounded-lg hover:bg-primary-700 transition font-semibold disabled:opacity-50"
            >
              {submitting ? 'Mengirim...' : 'Kirim Review'}
            </button>
            <button
              type="button"
              onClick={onClose}
              className="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition font-semibold"
            >
              Batal
            </button>
          </div>
        </form>
      </div>
    </div>
  );
};

export default TransactionsPage;
