/** @type {import('tailwindcss').Config} */
export default {
  content: ['./resources/**/*.blade.php','./resources/**/*.js'],
  theme: {
    extend: {
      colors: {
        builder: { 50:'#faf5ff',100:'#f3e8ff',500:'#a855f7',600:'#9333ea',700:'#7e22ce',900:'#581c87' },
        agent:   { 50:'#f0fdfa',100:'#ccfbf1',500:'#14b8a6',600:'#0d9488',700:'#0f766e',900:'#134e4a' },
      },
    },
  },
  plugins: [],
};
