import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import { resolve } from 'path'

export default defineConfig({
  plugins: [vue()],
  base: './',
  resolve: {
    alias: {
      '@': resolve(__dirname, 'src/admin'),
    },
  },
  build: {
    outDir: resolve(__dirname, '../assets/dist'),
    emptyOutDir: true,
    manifest: false,
    rollupOptions: {
      input: {
        admin: resolve(__dirname, 'src/admin/main.js'),
        frontend: resolve(__dirname, 'src/frontend/main.js'),
      },
      output: {
        entryFileNames: '[name].js',
        chunkFileNames: '[name]-[hash].js',
        assetFileNames: '[name][extname]',
      },
    },
  },
})
