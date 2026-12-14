import { defineConfig } from 'vite'
import path from 'node:path';
import { globSync } from 'node:fs'

const styles = globSync('src/style/**/*.scss');
const script = globSync('src/ts/**/*.ts');


export default defineConfig({
    input: [
        ...script,
        ...styles
    ],
    server: {
        cors: {
            origin: '*'
        },
    },
    build: {
        manifest: true,
    },
    resolve: {
        alias: {
            '@': path.resolve(import.meta.dirname, './src'),
        },
    },
    css: {
        preprocessorOptions: {
            scss: {
                additionalData: `
                    @use "@/v/variables.scss" as *;
                `
            }
        }
    },
    base: "/dist/"
})