// Static build for Vercel: `npm run build:static` -> dist/
import { defineConfig } from 'vite';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [vue()],
    publicDir: false,
    build: {
        outDir: 'dist',
        emptyOutDir: true,
    },
});
