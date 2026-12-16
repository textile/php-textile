import { defineConfig, UserConfig } from 'vite';
import copy from 'rollup-plugin-copy';

const outputDir = process.env.ENVIRONMENT === 'prod'
    ? 'output_prod'
    : 'output_dev';

export default defineConfig({
    configLoader: 'native',
    input: './lib/assets/js/main.ts',
    build: {
        outDir: `${outputDir}/assets`,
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
    plugins: [
        copy({
            targets: [
                {
                    src: 'public/**/*.{ico,jpg,json,png,html,svg,xml}',
                    dest: outputDir,
                },
            ],
            copyOnce: true,
        }),
    ],
} as UserConfig);
