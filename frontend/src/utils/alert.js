import Swal from 'sweetalert2';

/**
 * Show success alert (auto close in 2 seconds)
 */
export const showSuccess = (message, title = 'Berhasil!') => {
  return Swal.fire({
    icon: 'success',
    title: title,
    text: message,
    timer: 2000,
    timerProgressBar: true,
    showConfirmButton: false,
    customClass: {
      popup: 'rounded-lg',
      title: 'text-xl font-bold',
      htmlContainer: 'text-gray-700'
    }
  });
};

/**
 * Show error alert (auto close in 2 seconds)
 */
export const showError = (message, title = 'Gagal!') => {
  return Swal.fire({
    icon: 'error',
    title: title,
    text: message,
    timer: 2000,
    timerProgressBar: true,
    showConfirmButton: false,
    customClass: {
      popup: 'rounded-lg',
      title: 'text-xl font-bold',
      htmlContainer: 'text-gray-700'
    }
  });
};

/**
 * Show warning alert (auto close in 2 seconds)
 */
export const showWarning = (message, title = 'Peringatan!') => {
  return Swal.fire({
    icon: 'warning',
    title: title,
    text: message,
    timer: 2000,
    timerProgressBar: true,
    showConfirmButton: false,
    customClass: {
      popup: 'rounded-lg',
      title: 'text-xl font-bold',
      htmlContainer: 'text-gray-700'
    }
  });
};

/**
 * Show info alert (auto close in 2 seconds)
 */
export const showInfo = (message, title = 'Informasi') => {
  return Swal.fire({
    icon: 'info',
    title: title,
    text: message,
    timer: 2000,
    timerProgressBar: true,
    showConfirmButton: false,
    customClass: {
      popup: 'rounded-lg',
      title: 'text-xl font-bold',
      htmlContainer: 'text-gray-700'
    }
  });
};

/**
 * Show confirmation dialog (with buttons)
 */
export const showConfirm = (message, title = 'Konfirmasi', options = {}) => {
  return Swal.fire({
    icon: 'question',
    title: title,
    text: message,
    showCancelButton: true,
    confirmButtonText: options.confirmText || 'Ya',
    cancelButtonText: options.cancelText || 'Batal',
    confirmButtonColor: '#decb17',
    cancelButtonColor: '#6b7280',
    reverseButtons: true,
    customClass: {
      popup: 'rounded-lg',
      title: 'text-xl font-bold',
      htmlContainer: 'text-gray-700',
      confirmButton: 'font-semibold px-6 py-2 rounded-lg',
      cancelButton: 'font-semibold px-6 py-2 rounded-lg'
    }
  });
};

/**
 * Show loading spinner
 */
export const showLoading = (title = 'Memproses...', text = 'Mohon tunggu') => {
  return Swal.fire({
    title: title,
    text: text,
    allowOutsideClick: false,
    allowEscapeKey: false,
    showConfirmButton: false,
    didOpen: () => {
      Swal.showLoading();
    },
    customClass: {
      popup: 'rounded-lg',
      title: 'text-xl font-bold',
      htmlContainer: 'text-gray-700'
    }
  });
};

/**
 * Close any open Swal
 */
export const closeAlert = () => {
  Swal.close();
};
