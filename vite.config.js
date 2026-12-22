import tailwindcss from '@tailwindcss/vite';
import { defineConfig } from 'vite';

// Solo compila la demostración: el paquete entrega su CSS y JS como fuente para el Vite de cada proyecto.
export default defineConfig({
    plugins: [tailwindcss()],
    publicDir: false,
    build: {
        outDir: 'workbench/public/build',
        rollupOptions: {
            input: { demo: 'workbench/resources/js/demo.js', styles: 'workbench/resources/css/demo.css' },
            output: { entryFileNames: '[name].js', assetFileNames: 'demo[extname]' },
        },
    },
});
