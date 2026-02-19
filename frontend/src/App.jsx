import { Routes, Route } from 'react-router-dom';
import ProtectedRoute from './components/auth/ProtectedRoute';
import Navbar from './components/common/Navbar';
import Footer from './components/common/Footer';

// Import pages
import HomePage from './pages/HomePage';
import LoginPage from './pages/LoginPage';
import RegisterPage from './pages/RegisterPage';
import CatalogPage from './pages/CatalogPage';
import ProductDetailPage from './pages/ProductDetailPage';
import ProfilePage from './pages/ProfilePage';
import SellerProductsPage from './pages/SellerProductsPage';
import AddProductPage from './pages/AddProductPage';
import EditProductPage from './pages/EditProductPage';
import AdminValidationPage from './pages/AdminValidationPage';
import TransactionsPage from './pages/TransactionsPage';
import CartPage from './pages/CartPage';
import WishlistPage from './pages/WishlistPage';

function App() {
  return (
    <div className="flex flex-col min-h-screen bg-gray-50">
      <Navbar />
      
      <main className="flex-1">
        <Routes>
          {/* Public Routes */}
          <Route path="/" element={<HomePage />} />
          <Route path="/login" element={<LoginPage />} />
          <Route path="/register" element={<RegisterPage />} />
          <Route path="/catalog" element={<CatalogPage />} />
          <Route path="/products/:id" element={<ProductDetailPage />} />
          
          {/* Protected Routes */}
          <Route
            path="/profile"
            element={
              <ProtectedRoute>
                <ProfilePage />
              </ProtectedRoute>
            }
          />
          
          <Route
            path="/cart"
            element={
              <ProtectedRoute requiredRole="Pembeli">
                <CartPage />
              </ProtectedRoute>
            }
          />
          
          <Route
            path="/wishlist"
            element={
              <ProtectedRoute requiredRole="Pembeli">
                <WishlistPage />
              </ProtectedRoute>
            }
          />
          
          <Route
            path="/transactions"
            element={
              <ProtectedRoute>
                <TransactionsPage />
              </ProtectedRoute>
            }
          />
          
          {/* Seller Routes */}
          <Route
            path="/seller/products"
            element={
              <ProtectedRoute requiredRole="Penjual">
                <SellerProductsPage />
              </ProtectedRoute>
            }
          />
          <Route
            path="/seller/products/add"
            element={
              <ProtectedRoute requiredRole="Penjual">
                <AddProductPage />
              </ProtectedRoute>
            }
          />
          <Route
            path="/seller/products/edit/:id"
            element={
              <ProtectedRoute requiredRole="Penjual">
                <EditProductPage />
              </ProtectedRoute>
            }
          />
          
          {/* Admin Routes */}
          <Route
            path="/admin/validate"
            element={
              <ProtectedRoute requiredRole="Admin">
                <AdminValidationPage />
              </ProtectedRoute>
            }
          />
          
          {/* 404 Not Found */}
          <Route
            path="*"
            element={
              <div className="container mx-auto px-4 py-16 text-center">
                <h1 className="text-4xl font-bold text-gray-800 mb-4">404</h1>
                <p className="text-gray-600 mb-8">Page not found</p>
                <a href="/" className="bg-primary-500 text-white px-6 py-3 rounded-lg hover:bg-primary-600 shadow-md hover:shadow-lg transition font-semibold">
                  Back to Home
                </a>
              </div>
            }
          />
        </Routes>
      </main>
      
      <Footer />
    </div>
  );
}

export default App;
