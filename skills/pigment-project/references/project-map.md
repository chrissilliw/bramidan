# Pigment Project Map

## Runtime

This repository contains a WordPress project. Main custom implementation lives in the active/custom theme under `wp-content/themes/`. Detect the actual folder before editing because it may be renamed or replaced.

Project-level paths:

- `wp-content/`: WordPress content root.
- `wp-content/themes/<theme>/`: custom theme. Detect actual directory before editing.
- `wp-content/plugins/`: bundled plugins, including Yoast SEO and Safe SVG.
- `docs/`: project and app documentation.
- `composer.json`: root PHP dev dependencies.

Theme bootstrap:

- `functions.php` registers `app_namespace_autoloader()`.
- Class names under `App\` map to `<theme>/app/**`.
- `App\App::init()` wires core classes and class directories to WordPress hooks.

## Important PHP Classes

- `app/App.php`: boot coordinator.
- `app/Core/Helper.php`: class loading, Mix asset lookup, font asset lookup, pluralization.
- `app/Theme.php`: frontend asset enqueue, upload filename sanitation, HTML tag cleanup.
- `app/Support.php`: WordPress theme supports and password protected page flow.
- `app/ThemeHelper.php`: menu arrays, attributes, trims, image preload parsing, block settings.
- `app/Core/PostType.php`: base class for custom post types and taxonomies.
- `app/Core/AjaxRequest.php`: base AJAX request pattern.
- `app/Core/RestRequest.php`: base REST request pattern.

## Views

- `views/blocks/flexible-blocks.php`: flexible content dispatcher.
- `views/blocks/**`: ACF block templates.
- `views/components/common/**`: reusable component templates.
- `views/components/menu/**`: desktop and mobile menu templates.
- `views/admin/**`: admin, login, and editor styles.

## ACF Field Groups

Stored in `<theme>/acf-json`.

ACF local JSON uses unique keys. Group file names usually match `group_<unique>.json`; field keys use `field_<unique>`; Flexible Content layouts in ACF-generated JSON commonly use `layout_<unique>`. Keep keys opaque, stable, and unique across loaded ACF JSON files in this project.

Current group titles:

- Page builder
- Hero block
- Hero block (subpage)
- Components
- Flexible blocks: CTA block
- Flexible blocks: CTA Image block
- Flexible blocks: Wysiwyg Editor
- Flexible blocks: Blog card with image
- Flexible blocks: Jumbotron background image
- Flexible blocks: Customer logo cards and CTAs
- Flexible blocks: Our Team
- Flexible blocks: Testimonials
- Flexible blocks: Card

## Frontend

Working directory: detected theme directory.

- `package.json`: `pnpm build` / `pnpm dev` run Rsbuild.
- `rsbuild.config.mjs`: compiles `src/app.js` and `src/app.css`, copies fonts/images, emits `manifest.json`.
- `src/styles/theme.css`: active Tailwind v4 theme tokens and the centered container utility.
- `tailwind.config.js`: retained as an inactive legacy reference; the build does not load it.
- `postcss.config.js`: `@tailwindcss/postcss` only.
- `src/app.js`: imports fonts, then `app.css`, then global header/mobile menu/carousel.
- `src/app.css`: imports Tailwind, the CSS-first theme, typography plugin, content sources, and custom CSS layers.

## Editing Heuristics

- Project behavior: check `docs/`, root config, then detected theme code.
- Theme selection: detect active/custom theme first with `wp theme list --status=active` or candidate theme files.
- PHP behavior change: start in `app/` and relevant docs under `docs/app/`.
- New frontend block: start with ACF JSON, `views/blocks/`, and `flexible-blocks.php`.
- Shared UI: edit or reuse `views/components/common/`.
- Styles: prefer Tailwind utilities in templates; put reusable CSS in `src/styles/`.
- JS interaction: add `src/javascripts/global/<name>.js`, import from `src/app.js`, and target elements with behavior-only `js-` classes.
- Plugin integration: prefer theme hooks/filters and documented plugin extension points before editing `wp-content/plugins/**`.
- Security: escape output by context, verify nonces/capabilities for AJAX/REST/admin actions, and sanitize request data.
- Translations: wrap user-facing strings with WordPress i18n functions. Use Polylang registration only after checking Polylang exists or when extending an existing wrapper-based flow. For ACF JSON with Polylang translation config, preserve `translate: copy_once` unless explicitly changing field translation behavior.

## Verification Commands

From repo root:

```sh
wp core is-installed
wp theme list
wp plugin list
find . -maxdepth 4 -iname '*eslint*' -o -iname '*prettier*' -o -iname 'phpcs.xml' -o -iname 'phpstan.neon' -o -iname 'pint.json'
composer lint:php
find <theme> -path '*/vendor' -prune -o -name '*.php' -print -exec php -l {} \;
jq empty <theme>/acf-json/*.json
```

From detected theme root:

```sh
pnpm build
```

Current checkout has Prettier config in detected theme and PHPCS config at repo root. It has no ESLint/PHPStan/Pint config. Prefer existing scripts if added later.

Use WP-CLI for WordPress-related evaluation when local WordPress and database are available. Useful commands include `wp theme list`, `wp plugin list`, `wp rewrite list`, `wp post-type list`, `wp taxonomy list`, and ACF commands such as `wp acf json status` when supported.
