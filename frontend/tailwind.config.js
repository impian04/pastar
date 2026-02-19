/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./index.html",
    "./src/**/*.{js,ts,jsx,tsx}",
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          50: '#fefcf0',
          100: '#fef9e0',
          200: '#fdf2c2',
          300: '#fce89d',
          400: '#fadd78',
          500: '#decb17', // Main brand color
          600: '#c5b314',
          700: '#a59510',
          800: '#7d700c',
          900: '#554c08',
        },
        secondary: {
          50: '#fafafa',
          100: '#f5f5f5',
          200: '#e5e5e5',
          300: '#d4d4d4',
          400: '#a3a3a3',
          500: '#737373',
          600: '#525252',
          700: '#404040',
          800: '#262626',
          900: '#171717',
        },
      },
      fontFamily: {
        sans: ['Inter', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'sans-serif'],
      },
      boxShadow: {
        'soft': '0 2px 15px -3px rgba(222, 203, 23, 0.1), 0 4px 6px -2px rgba(222, 203, 23, 0.05)',
        'soft-lg': '0 10px 40px -10px rgba(222, 203, 23, 0.2)',
      },
    },
  },
  plugins: [],
}
