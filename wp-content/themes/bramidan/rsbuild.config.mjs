import net from 'node:net';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { defineConfig } from '@rsbuild/core';
import { responseInterceptor } from 'http-proxy-middleware';

const currentDir = path.dirname(fileURLToPath(import.meta.url));

// Derive the WordPress site host from the install folder name (e.g.
// <folder>.test). Override with SITE_HOST when the folder name doesn't match
// the configured .test domain (e.g. a renamed project folder).
const projectBasePath = path.resolve(currentDir, '../../../');
const projectBaseName = path.basename(projectBasePath);
const siteHost = process.env.SITE_HOST || `${projectBaseName}.test`;
const siteURL = `https://${siteHost}/`;

// Matches the site's absolute origin (http or https) so proxied HTML can be
// rewritten to root-relative URLs.
const siteOriginPattern = new RegExp(`https?://${siteHost.replace(/\./g, '\\.')}`, 'g');

const DEFAULT_PORT = 3000;

// The dev server runs over plain HTTP (no certificate). Browse it directly
// (http://localhost:<port> or the LAN IP) so the page, its /wp-content assets,
// and the live-reload WebSocket all share one origin — no cert, no mixed
// content, and live reload works.
const scheme = 'http';

// Find the first free port at or after `startPort`, incrementing by one, so a
// busy 3000 rolls over to 3001, 3002, ... (BrowserSync-style behaviour).
const findAvailablePort = (startPort) =>
  new Promise((resolve, reject) => {
    const probe = (port) => {
      const tester = net
        .createServer()
        .once('error', (err) => (err.code === 'EADDRINUSE' ? probe(port + 1) : reject(err)))
        .once('listening', () => tester.close(() => resolve(port)))
        .listen(port, '0.0.0.0');
    };
    probe(startPort);
  });

// First non-internal IPv4 address, used for the "External" access URL.
const getLanAddress = () => {
  const interfaces = Object.values(os.networkInterfaces()).flat();
  const match = interfaces.find((entry) => entry && entry.family === 'IPv4' && !entry.internal);
  return match ? match.address : null;
};

// The dev server owns its live-reload endpoint; those requests are never
// proxied so the dev server can handle them itself.
const isDevServerRequest = (url = '') => url.startsWith('/rsbuild-hmr');

// Static assets/uploads/media are streamed straight through the proxy. Only
// HTML documents are buffered (so their absolute URLs can be rewritten), which
// keeps large binary responses from being loaded into memory.
const STATIC_ASSET_RE =
  /\.(?:css|js|mjs|cjs|map|json|xml|txt|png|jpe?g|gif|svg|webp|avif|ico|bmp|woff2?|ttf|otf|eot|mp4|webm|ogv|mp3|wav|pdf|zip|gz)(?:\?.*)?$/i;
const isStaticAsset = (url = '') => STATIC_ASSET_RE.test(url);

export default defineConfig(async ({ command }) => {
  const isDev = command === 'dev';
  const port = await findAvailablePort(DEFAULT_PORT);

  return {
    source: {
      entry: {
        app: './src/app.js',
      },
    },
    output: {
      // Flatten JS/CSS into build root so url('./fonts/...') keeps resolving
      // relative to the emitted CSS.
      distPath: {
        root: 'build',
        js: '',
        css: '',
      },
      // Resolve asset URLs relative to the script's own location, so PHP can
      // load the on-disk build assets from the theme's /build directory.
      assetPrefix: 'auto',
      // Stable filenames in dev (no hash churn); content hashes in production.
      filenameHash: !isDev,
      cleanDistPath: true,
      // Source maps in dev for debugging; omitted in production to avoid
      // shipping source alongside the build.
      sourceMap: isDev ? { js: 'cheap-module-source-map', css: true } : false,
      // Emit the manifest at the theme root (outside /build) so PHP has a
      // single, stable place to read asset paths from.
      manifest: {
        filename: '../manifest.json',
        prefix: false,
      },
      copy: [
        { from: 'src/fonts', to: 'fonts' },
        { from: 'src/images', to: 'images' },
      ],
    },
    tools: {
      // Leave url() references untouched so fonts resolve to build/fonts at
      // runtime instead of being re-parsed.
      cssLoader: {
        url: false,
      },
      // The theme renders its own HTML via PHP; no HTML entry is needed.
      htmlPlugin: false,
      // writeToDisk updates build/ + manifest.json; ignore them so the watcher
      // does not rebuild forever (especially with Tailwind v4 source scanning).
      rspack: {
        watchOptions: {
          ignored: ['**/node_modules/**', '**/build/**', '**/manifest.json'],
        },
      },
    },
    performance: {
      // Emit a single JS file per entry (no vendor split) so PHP enqueues one
      // handle. Helper::assets()
      // only reads entries.<name>.initial.<type>[0], so it relies on this
      // staying a single file per type — revisit that reader if this ever
      // changes to a multi-chunk strategy.
      chunkSplit: {
        strategy: 'all-in-one',
      },
    },
    dev: {
      // Write assets and manifest to disk so PHP always reads them from disk.
      writeToDisk: true,
      // BrowserSync-style: full page reload on change (no HMR module patching).
      hmr: false,
      liveReload: true,
      // No explicit client host/port: the embedded client infers them from the
      // page's own origin, so live reload works whether the dev server is
      // reached via localhost or the LAN IP.
    },
    server: {
      port,
      strictPort: true,
      // Bind to all interfaces so localhost and the LAN IP (shown in the
      // "External" access URL) can both reach the dev server.
      host: '0.0.0.0',
      proxy: [
        // Stream static assets/uploads/media untouched (no buffering).
        {
          pathFilter: (pathname) => isStaticAsset(pathname),
          target: siteURL,
          changeOrigin: true,
          secure: false,
        },
        // Rewrite the site's absolute origin to the dev-server origin in HTML
        // documents (like BrowserSync), so every asset, image, upload and link
        // points at the host actually being browsed — localhost or the LAN
        // IP. The origin is taken from the request's Host header, so the same
        // build works for both. Only HTML is buffered; the dev server's own
        // endpoints are excluded so it can serve them.
        {
          pathFilter: (pathname) => !isStaticAsset(pathname) && !isDevServerRequest(pathname),
          target: siteURL,
          changeOrigin: true,
          secure: false,
          selfHandleResponse: true,
          on: {
            proxyRes: responseInterceptor(async (responseBuffer, proxyRes, req) => {
              const contentType = proxyRes.headers['content-type'] || '';
              if (!contentType.includes('text/html')) {
                return responseBuffer;
              }
              const devOrigin = `${scheme}://${req.headers.host}`;
              return responseBuffer.toString('utf8').replace(siteOriginPattern, devOrigin);
            }),
          },
        },
      ],
    },
  };
});
