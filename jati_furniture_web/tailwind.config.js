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
        'jati-red': 'var(--color-primary, #801030)',
        'jati-charcoal': 'var(--color-secondary, #1a1a1a)',
      }
    },
  },
  plugins: [],
}
