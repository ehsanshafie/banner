import { defineConfig } from 'vite';
import tailwindcss from '@tailwindcss/vite';
import livewire from '@vitejs/plugin-livewire';

export default defineConfig({
    plugins: [livewire(), tailwindcss()],
    server: {
        host: '0.0.0.0',
        port: 5173,
    },
});
