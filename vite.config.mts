import {defineConfig, UserConfig} from 'vite';

export default defineConfig({
    configLoader: 'native',
    input: './lib/assets/js/main.ts',
    build: {
        outDir: process.env.ENVIRONMENT === 'prod' ? 'output_prod/assets' : 'output_dev/assets',
        manifest: false,
        rolldownOptions: {
            input: {
                main: './lib/assets/js/main.ts',
            },
            output: {
                assetFileNames: '[name].[ext]',
                chunkFileNames: '[name].js',
                entryFileNames: '[name].js',
            },
        },
        modulePreload: {
            polyfill: false,
        },
    },
} as UserConfig);
