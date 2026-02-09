/** @type {import('tailwindcss').Config} */
export default {
  prefix: 'ss-',
  important: '.shipsync-wrap',
  content: [
    './src/**/*.{vue,js}',
  ],
  corePlugins: {
    preflight: false,
  },
  theme: {
    extend: {},
  },
  plugins: [],
}
