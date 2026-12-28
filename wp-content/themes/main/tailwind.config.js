/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["./*.php", "./**/*.php"],
  theme: {
    extend: {
      fontFamily: {
        sans: ["'Inter'", "sans-serif"],
        body: ["'Inter'", "sans-serif"],
        highlight: ["'Averia Serif Libre'"],
        article: ["'Courier Prime'"],
 
      },
      colors: {
        "dark": "#212121",
        "navy": "#394966",
        "pale": "#eef5f6",
      }
    },
  },
  plugins: [],
};
