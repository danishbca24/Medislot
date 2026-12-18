import path from 'path';
import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';

// Automatically resolves the XAMPP project folder name (e.g. medislo1 or MediSlot)
const folder = path.basename(path.resolve(__dirname, '..'));
const php = { target: 'http://localhost', changeOrigin: true, rewrite: (p) => `/${folder}${p}` };

export default defineConfig({
  plugins: [react()],
  server: {
    proxy: {
      '/api': php,
      '/patient/book-appointment.php': php,
      '/assets/images': php,
      '/uploads': php,
    },
  },
});
