/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        'creato-primary': '#4F46E5',   // Indigo 600
        'creato-secondary': '#EC4899', // Pink 500
      },
    },
  },
  plugins: [],
}
