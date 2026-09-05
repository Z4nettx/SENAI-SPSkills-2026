import {fileURLToPath, URL} from 'node:url'

import {defineConfig} from 'vite'
import vue from '@vitejs/plugin-vue'
import vueDevTools from 'vite-plugin-vue-devtools'

// https://vite.dev/config/
export default defineConfig({
    plugins: [
        vue(),
        vueDevTools(),
    ],
    server: {
        proxy: {
            '/products': {
                target: 'http://localhost/SPSkills/Estadual/118_ecolife',
                changeOrigin: true,
            },
            '/cart': {
                target: 'http://localhost/SPSkills/Estadual/118_ecolife',
                changeOrigin: true,
            }
        }
    },
    resolve: {
        alias: {
            '@': fileURLToPath(new URL('./src', import.meta.url))
        },
    },
})
