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

The `*-rtl.css` and `blocks.asset.php` files are generated too, but aren't used. `placepress.js`, `post-type-blocks.js` and `tile-provider.js` are enqueued straight from `src/` and are not built.

## Updating

Run `npm update` for minor updates, or `npm install --save-dev @wordpress/scripts@latest` for a new major, then rebuild. A new major can raise the Node requirement: check the `engines` field in `node_modules/@wordpress/scripts/package.json` and update `.nvmrc` to match.

## Things to know

- `babel.config.js` keeps JSX compiling to `wp.element.createElement`. The default would make `blocks.js` depend on the `react-jsx-runtime` script, which needs WordPress 6.6+.
- Every `.scss` file starts with `@use "../common" as *;`. `common.scss` holds mixins but also outputs map styles, which used to be injected into every file by the old build. Keep the `@use` in every file, even ones that don't call a mixin, so the CSS stays the same.
- `save()` output must stay byte-identical, or every existing post using these blocks shows as invalid. After a build tool change, serialize all four blocks with the old and new bundles and diff the HTML before shipping.
