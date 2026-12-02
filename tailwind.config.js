// tailwind.config.js
module.exports = {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
    './app/**/*.php',
  ],
  darkMode: 'class', // enable class based dark mode
  theme: {
    extend: {
      colors: {
        emerald: {
          50: '#e8f4ee',
          100: '#d4e9db',
          200: '#a8d5b7',
          300: '#7cc194',
          400: '#51ad70',
          500: '#25944c', // base primary
          600: '#207f44',
          700: '#185e30',
          800: '#0f3e1c',
          900: '#061f08',
        },
      },
      fontFamily: {
        sans: ['"Inter"', 'system-ui', 'sans-serif'],
      },
    },
  },
  plugins: [],
};
