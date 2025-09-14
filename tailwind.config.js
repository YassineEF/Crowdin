/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    'templates/**/*.html.twig',
    'assets/js/**/*.js',
    'src/**/*.php'
  ],
  theme: {
    extend: {
      fontFamily: {
        title: ['Jockey One']
      },
      colors: {
        colorGreen: '#0FA958'
      },
    },
  },
  plugins: [],
}

