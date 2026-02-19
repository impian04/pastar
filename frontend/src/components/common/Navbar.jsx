import { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useAuth } from '../../contexts/AuthContext';
import { useCart } from '../../context/CartContext';

const Navbar = () => {
  const { user, isAuthenticated, logout } = useAuth();
  const { getCartCount, wishlist } = useCart();
  const navigate = useNavigate();
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);

  const handleLogout = async () => {
    await logout();
    navigate('/login');
    setMobileMenuOpen(false);
  };

  return (
    <nav className="bg-white shadow-lg sticky top-0 z-50 border-b border-primary-100">
      <div className="container mx-auto px-4">
        <div className="flex justify-between items-center h-20">
          {/* Logo */}
          <Link to="/" className="hover:opacity-80 transition">
            <img src="/logo.png" alt="PASTAR Logo" className="h-12 w-auto" />
          </Link>

          {/* Desktop Navigation */}
          <div className="hidden lg:flex items-center space-x-8">
            <Link 
              to="/" 
              className="text-secondary-700 hover:text-primary-600 transition font-medium"
            >
              Home
            </Link>
            <Link 
              to="/catalog" 
              className="text-secondary-700 hover:text-primary-600 transition font-medium"
            >
              Catalog
            </Link>

            {isAuthenticated ? (
              <>
                {user?.UserRole === 'Pembeli' && (
                  <>
                    <Link 
                      to="/wishlist" 
                      className="relative text-secondary-700 hover:text-primary-600 transition font-medium flex items-center space-x-1"
                    >
                      <svg className="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fillRule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clipRule="evenodd" />
                      </svg>
                      <span>Wishlist</span>
                      {wishlist.length > 0 && (
                        <span className="absolute -top-2 -right-3 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-semibold">
                          {wishlist.length}
                        </span>
                      )}
                    </Link>
                    <Link 
                      to="/cart" 
                      className="relative text-secondary-700 hover:text-primary-600 transition font-medium flex items-center space-x-1"
                    >
                      <svg className="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z" />
                      </svg>
                      <span>Cart</span>
                      {getCartCount() > 0 && (
                        <span className="absolute -top-2 -right-3 bg-primary-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-semibold">
                          {getCartCount()}
                        </span>
                      )}
                    </Link>
                  </>
                )}
                
                <Link 
                  to="/profile" 
                  className="text-secondary-700 hover:text-primary-600 transition font-medium"
                >
                  Profile
                </Link>
                
                {user?.UserRole === 'Penjual' && (
                  <Link 
                    to="/seller/products" 
                    className="text-secondary-700 hover:text-primary-600 transition font-medium"
                  >
                    My Products
                  </Link>
                )}
                
                {user?.UserRole === 'Admin' && (
                  <Link 
                    to="/admin/validate" 
                    className="text-secondary-700 hover:text-primary-600 transition font-medium"
                  >
                    Admin Panel
                  </Link>
                )}
                
                <Link 
                  to="/transactions" 
                  className="text-secondary-700 hover:text-primary-600 transition font-medium"
                >
                  Orders
                </Link>
                
                <button
                  onClick={handleLogout}
                  className="text-red-600 hover:text-red-700 transition font-semibold px-4 py-2 rounded-lg hover:bg-red-50"
                >
                  Logout
                </button>
              </>
            ) : (
              <>
                <Link 
                  to="/login" 
                  className="text-secondary-700 hover:text-primary-600 transition font-medium"
                >
                  Login
                </Link>
                <Link 
                  to="/register" 
                  className="bg-primary-500 text-white px-6 py-2.5 rounded-lg hover:bg-primary-600 transition font-semibold shadow-md hover:shadow-lg"
                >
                  Register
                </Link>
              </>
            )}
          </div>

          {/* Mobile menu button */}
          <button
            onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
            className="lg:hidden text-secondary-700 hover:text-primary-600 focus:outline-none"
          >
            <svg className="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              {mobileMenuOpen ? (
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M6 18L18 6M6 6l12 12" />
              ) : (
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 6h16M4 12h16M4 18h16" />
              )}
            </svg>
          </button>
        </div>

        {/* Mobile menu */}
        {mobileMenuOpen && (
          <div className="lg:hidden py-4 border-t border-secondary-200">
            <div className="flex flex-col space-y-3">
              <Link 
                to="/" 
                onClick={() => setMobileMenuOpen(false)}
                className="text-secondary-700 hover:text-primary-600 transition font-medium py-2"
              >
                Home
              </Link>
              <Link 
                to="/catalog" 
                onClick={() => setMobileMenuOpen(false)}
                className="text-secondary-700 hover:text-primary-600 transition font-medium py-2"
              >
                Catalog
              </Link>

              {isAuthenticated ? (
                <>
                  {user?.UserRole === 'Pembeli' && (
                    <>
                      <Link 
                        to="/wishlist" 
                        onClick={() => setMobileMenuOpen(false)}
                        className="text-secondary-700 hover:text-primary-600 transition font-medium py-2 flex items-center justify-between"
                      >
                        <span>Wishlist</span>
                        {wishlist.length > 0 && (
                          <span className="bg-red-500 text-white text-xs rounded-full px-2 py-1 font-semibold">
                            {wishlist.length}
                          </span>
                        )}
                      </Link>
                      <Link 
                        to="/cart" 
                        onClick={() => setMobileMenuOpen(false)}
                        className="text-secondary-700 hover:text-primary-600 transition font-medium py-2 flex items-center justify-between"
                      >
                        <span>Cart</span>
                        {getCartCount() > 0 && (
                          <span className="bg-primary-500 text-white text-xs rounded-full px-2 py-1 font-semibold">
                            {getCartCount()}
                          </span>
                        )}
                      </Link>
                    </>
                  )}
                  
                  <Link 
                    to="/profile" 
                    onClick={() => setMobileMenuOpen(false)}
                    className="text-secondary-700 hover:text-primary-600 transition font-medium py-2"
                  >
                    Profile
                  </Link>
                  
                  {user?.UserRole === 'Penjual' && (
                    <Link 
                      to="/seller/products" 
                      onClick={() => setMobileMenuOpen(false)}
                      className="text-secondary-700 hover:text-primary-600 transition font-medium py-2"
                    >
                      My Products
                    </Link>
                  )}
                  
                  {user?.UserRole === 'Admin' && (
                    <Link 
                      to="/admin/validate" 
                      onClick={() => setMobileMenuOpen(false)}
                      className="text-secondary-700 hover:text-primary-600 transition font-medium py-2"
                    >
                      Admin Panel
                    </Link>
                  )}
                  
                  <Link 
                    to="/transactions" 
                    onClick={() => setMobileMenuOpen(false)}
                    className="text-secondary-700 hover:text-primary-600 transition font-medium py-2"
                  >
                    Orders
                  </Link>
                  
                  <button
                    onClick={handleLogout}
                    className="text-red-600 hover:text-red-700 transition font-semibold py-2 text-left"
                  >
                    Logout
                  </button>
                </>
              ) : (
                <>
                  <Link 
                    to="/login" 
                    onClick={() => setMobileMenuOpen(false)}
                    className="text-secondary-700 hover:text-primary-600 transition font-medium py-2"
                  >
                    Login
                  </Link>
                  <Link 
                    to="/register" 
                    onClick={() => setMobileMenuOpen(false)}
                    className="bg-primary-500 text-white px-6 py-2.5 rounded-lg hover:bg-primary-600 transition font-semibold text-center"
                  >
                    Register
                  </Link>
                </>
              )}
            </div>
          </div>
        )}
      </div>
    </nav>
  );
};

export default Navbar;
