# PlacePress blocks

The blocks are built with [`@wordpress/scripts`](https://www.npmjs.com/package/@wordpress/scripts). The Node version is in `.nvmrc`, so run `nvm use` in this folder first.

## `npm start`

- Development build of `src/blocks.js` into `dist/`, rebuilding whenever a file changes.

## `npm run build`

- Production build of `src/blocks.js` into `dist/`.

## What gets built

`dist/` is gitignored but has to ship with the plugin. `src/init.php` enqueues:

- `dist/blocks.js`: the editor script for all four blocks
- `dist/blocks.css`: editor-only styles (from each block's `editor.scss`)
- `dist/style-blocks.css`: front-end and editor styles (from each block's `style.scss`)

`src/init.php` also reads `dist/blocks.asset.php`, which holds the bundle's content hash (used as its version, so browsers fetch a new copy after an update) and the dependencies webpack can see. The `*-rtl.css` files are generated too, but aren't used. `placepress.js`, `post-type-blocks.js` and `tile-provider.js` are enqueued straight from `src/` and are not built.

## Updating

Run `npm update` for minor updates, or `npm install --save-dev @wordpress/scripts@latest` for a new major, then rebuild. A new major can raise the Node requirement: check the `engines` field in `node_modules/@wordpress/scripts/package.json` and update `.nvmrc` to match.

## Things to know

- The blocks use WordPress packages through `wp.*` globals (`wp.blocks`, `wp.blockEditor` and so on), which webpack can't see. So `src/init.php` lists those script handles itself, and `blocks.asset.php` only contributes `react-jsx-runtime`. If a block starts using another `wp.*` package, add its handle to that list (`wp.apiFetch` → `wp-api-fetch`).
- Compiled JSX needs the `react-jsx-runtime` script, which arrived in WordPress 6.6. That's the reason for `Requires at least: 6.6`, along with PHP 8.2 support.
- Restart `npm start` after changing build settings: a running watcher keeps the settings it started with.
- Every `.scss` file starts with `@use "../common" as *;`. `common.scss` holds mixins but also outputs map styles, which used to be injected into every file by the old build. Keep the `@use` in every file, even ones that don't call a mixin, so the CSS stays the same.
- `save()` output must stay byte-identical, or every existing post using these blocks shows as invalid. After a build tool change, serialize all four blocks with the old and new bundles and diff the HTML before shipping.
