/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
  ],
  theme: {
    extend: {
      colors: {
        billiard: {
          bg: '#09090B',      // Latar utama hitam
          card: '#121215',    // Latar kartu meja & form
          yellow: '#FACC15',  // Aksen tombol CTA & meja terpilih
        }
      },
      fontFamily: {
        display: ['Oswald', 'sans-serif'],
        sans: ['Inter', 'sans-serif'],
      }
    },
  },
  plugins: [],
}