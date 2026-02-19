const Footer = () => {
  return (
    <footer className="bg-gradient-to-r from-secondary-800 to-secondary-900 text-white mt-auto">
      <div className="container mx-auto px-4 py-12">
        <div className="grid grid-cols-1 md:grid-cols-4 gap-8">
          <div className="md:col-span-2">
            <div className="mb-4">
              <img src="/logo.png" alt="PASTAR Logo" className="h-10 w-auto" />
            </div>
            <p className="text-secondary-300 leading-relaxed">
              Pasar Tradisional Online - Platform jual beli produk segar dan lokal dengan mudah, cepat, dan aman. 
              Menghubungkan penjual lokal dengan pembeli di seluruh Indonesia.
            </p>
          </div>
          
          <div>
            <h4 className="font-bold text-lg mb-4 text-primary-400">Quick Links</h4>
            <ul className="space-y-3 text-secondary-300">
              <li><a href="/" className="hover:text-primary-400 transition">Home</a></li>
              <li><a href="/catalog" className="hover:text-primary-400 transition">Catalog</a></li>
              <li><a href="/about" className="hover:text-primary-400 transition">About Us</a></li>
              <li><a href="/contact" className="hover:text-primary-400 transition">Contact</a></li>
            </ul>
          </div>
          
          <div>
            <h4 className="font-bold text-lg mb-4 text-primary-400">Contact</h4>
            <div className="space-y-3 text-secondary-300">
              <p className="flex items-center space-x-2">
                <svg className="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                  <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                </svg>
                <span>pastar@example.com</span>
              </p>
              <p className="flex items-center space-x-2">
                <svg className="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
                </svg>
                <span>+62 123 4567 890</span>
              </p>
            </div>
          </div>
        </div>
        
        <div className="border-t border-secondary-700 mt-10 pt-8 text-center text-secondary-400">
          <p>&copy; 2024 PASTAR. All rights reserved. Made with ❤️ for local communities.</p>
        </div>
      </div>
    </footer>
  );
};

export default Footer;
