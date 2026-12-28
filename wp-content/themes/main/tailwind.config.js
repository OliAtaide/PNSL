/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["./*.php", "./**/*.php"],
  theme: {
    extend: {
      fontFamily: {
        body: ["'Inter'", "sans-serif"],
        highlight: ["'Averia Serif Libre'"],
        article: ["'Courier Prime'"],
 
      },
      colors: {
        "dark": "#212121",
      }
    },
  },
  plugins: [],
};
