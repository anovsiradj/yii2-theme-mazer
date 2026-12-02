import { defineConfig } from 'vite'
import { resolve, dirname } from 'node:path'
import { fileURLToPath } from 'node:url'
import fs from 'node:fs'

const __dirname = dirname(fileURLToPath(import.meta.url))
const mazer = (p) => resolve(__dirname, 'node_modules/mazer', p)
const outDir = resolve(__dirname, 'assets/dist')

// copy mazer static images + local avatar into the build output
function copyStaticImages () {
  return {
    name: 'mazer-static-images',
    closeBundle () {
      const jobs = [
        [mazer('src/assets/static/images/logo'), resolve(outDir, 'images/logo')],
        [mazer('src/assets/static/images/svg-loaders'), resolve(outDir, 'images/svg-loaders')],
        [resolve(__dirname, 'assets/src/images'), resolve(outDir, 'images')],
      ]
      fs.mkdirSync(resolve(outDir, 'images'), { recursive: true })
      for (const [src, dest] of jobs) fs.cpSync(src, dest, { recursive: true })
    },
  }
}

export default defineConfig({
  base: './',
  publicDir: false,
  build: {
    outDir,
    emptyOutDir: true,
    cssCodeSplit: true,
    minify: 'oxc', // js always minified (rolldown native)
    cssMinify: true, // css always minified
    reportCompressedSize: false,
    rollupOptions: {
      input: {
        app: resolve(__dirname, 'assets/src/app.js'),
        'app.min': resolve(__dirname, 'assets/src/app.scss'),
        'app-dark.min': resolve(__dirname, 'assets/src/app-dark.scss'),
        'auth.min': mazer('src/assets/scss/pages/auth.scss'),
        'horizontal-layout': mazer('src/assets/static/js/pages/horizontal-layout.js'),
      },
      output: {
        entryFileNames: (c) => ({
          app: 'app.min.js',
          'horizontal-layout': 'horizontal-layout.min.js',
        }[c.name] ?? '[name].js'),
        assetFileNames: (a) => {
          const ext = (a.name || '').split('.').pop()
          if (['woff', 'woff2', 'ttf'].includes(ext)) return 'fonts/[name][extname]'
          if (ext === 'css') return '[name][extname]'
          return 'images/[name][extname]'
        },
      },
    },
  },
  plugins: [copyStaticImages()],
  resolve: {
    alias: {
      '~bootstrap': resolve(__dirname, 'node_modules/bootstrap'),
      '~bootstrap-icons': resolve(__dirname, 'node_modules/bootstrap-icons'),
      '~perfect-scrollbar': resolve(__dirname, 'node_modules/perfect-scrollbar'),
      '~@fontsource': resolve(__dirname, 'node_modules/@fontsource'),
      '~mazer': resolve(__dirname, 'node_modules/mazer'),
    },
  },
})