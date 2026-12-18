export default {
  content: ['./index.html', './src/**/*.{js,jsx}'],
  theme: {
    extend: {
      colors: {
        primary: { DEFAULT: '#2563eb', dark: '#1d4ed8', light: '#dbeafe' },
        ink: '#1e293b', muted: '#64748b', line: '#e2e8f0', danger: '#ef4444',
      },
      fontFamily: { sans: ['Inter', 'sans-serif'] },
    },
  },
};
