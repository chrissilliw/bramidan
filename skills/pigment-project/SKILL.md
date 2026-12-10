---
name: pigment-project
description: Work on the Pigment WordPress project in this repository. Use this skill whenever the user asks to change, debug, review, extend, or explain the project, WordPress install, active/custom theme, ACF flexible blocks, PHP app classes, Tailwind styles, Rsbuild assets, bundled plugins, docs, menus, post types, taxonomies, AJAX/REST requests, or deployment behavior in /Users/razaanstha/pigment/pigment-base-theme. Always detect the current custom theme directory first because the theme folder may be renamed or replaced.
---

# Pigment Project

Use this skill for repository-grounded work on the whole Pigment WordPress project.

## First Steps

1. Work from repository root: `/Users/razaanstha/pigment/pigment-base-theme`.
2. Read `references/project-map.md` when you need quick orientation.
3. Prefer existing theme patterns over new framework choices.
4. Detect the current custom theme directory before assuming any `wp-content/themes/<theme>/` path.
5. Treat bundled plugins as project context, but avoid editing plugin code unless user explicitly asks.

## Project Shape

- WordPress content root: `wp-content/`
- Custom theme: `wp-content/themes/<theme>/`, detected per checkout.
- Bundled plugins: `wp-content/plugins/`
- Theme PHP app layer: `<theme>/app/`
- Theme templates/components: `<theme>/views/`
- Theme ACF local JSON: `<theme>/acf-json/`
- Theme frontend source: `<theme>/src/`
- Theme build output: `<theme>/build/`
- Docs: `docs/app/`

## Project Rules

- Start by identifying whether the task is project-level, theme-level, plugin-level, content model, or build/deploy.
- Find the active/custom theme path before editing. Prefer explicit user path, then `wp-content/themes/*/package.json`, then theme folders containing `functions.php`, `app/`, `views/`, and `src/`.
- If multiple candidate themes exist, use WP-CLI `wp theme list --status=active` when local WordPress is available.
- Prefer project docs under `docs/` before inventing conventions.
- Keep custom implementation in the detected custom theme unless the task requires plugin configuration or integration.
- Do not modify third-party plugin internals for normal feature work. Use theme hooks, filters, wrappers, or documented plugin extension points.
- Preserve WordPress root ignore policy and deployment assumptions.
- Use WP-CLI for WordPress-related inspection and evaluation when a local WordPress install/database is available.

Detect theme and package manager before commands:

```sh
find wp-content/themes -maxdepth 2 -name package.json -print
wp theme list --status=active
```

Use `pnpm` when `pnpm-lock.yaml` exists. Do not switch package managers or rewrite lockfiles unless user asks.

## WP-CLI Rules

Use `wp` for WordPress state, content, plugin, theme, rewrite, option, user, and ACF sync/status checks. This is more reliable than guessing from files alone.

Good first checks:

```sh
wp core is-installed
wp theme list
wp theme status
wp plugin list
wp option get siteurl
```

For rewrite, CPT, taxonomy, and permalink work:

```sh
wp rewrite list
wp post-type list
wp taxonomy list
wp rewrite flush --hard
```

For content/rendering checks:

```sh
wp post list --post_type=page --fields=ID,post_title,post_name,post_status
wp post get <id> --field=post_content
```

For ACF Local JSON when ACF CLI commands are available:

```sh
wp acf json status
wp acf json sync
```

If a `wp` command fails because local DB, WordPress config, or plugin CLI support is unavailable, say that clearly and fall back to file-based checks.

## PHP App Rules

Use `App\...` namespaces and place files so the simple autoloader in `functions.php` can resolve them. First namespace segment maps to lowercase `app/`, then class path maps to file path.

Classes loaded by `App\App` should expose `public static function init()` when they need bootstrapping.

Current boot flow:

- `functions.php` registers autoloader, then calls `App\App::init()`.
- `App\App` loads core classes on `init`: `Theme`, `Support`, `NavMenu`, `OptionPage`.
- It also loads files from `Resets`, `Services`, `PostTypes`, `Taxonomies`, `Modifiers`, and `AjaxRequests`.
- `RestApi` loads on `rest_api_init`.

When adding behavior:

- Use `app/Modifiers` for WordPress filters/actions that modify platform behavior.
- Use `app/PostTypes` and `app/Taxonomies` for CPT/taxonomy registration.
- Use `app/RestRequests` plus `app/RestApi.php` for REST endpoints.
- Use `app/AjaxRequests` for AJAX endpoints.
- Use `app/Services` for reusable domain logic.

Do not edit `wp-content/plugins/**` unless user explicitly asks or bug is clearly in project-owned plugin customization.

## Security And Escaping

Treat ACF/admin/content values as untrusted at render time.

- Escape plain text with `esc_html()`.
- Escape attributes with `esc_attr()`.
- Escape URLs with `esc_url()`.
- Escape rich text with `wp_kses_post()` unless a stricter allowlist is needed.
- Use `wp_get_attachment_image()` for image IDs so WordPress handles responsive attributes.
- Verify nonces and capabilities in AJAX, REST, and admin actions.
- Sanitize input before saving or querying.
- Avoid direct `$_GET`, `$_POST`, `$_SERVER` use without sanitization.
- Prefer prepared queries or WordPress APIs over raw SQL.

## Internationalization

The theme/plugin helper is at `<theme>/app/PluginSupports/Polylang.php`; the real Polylang plugin, when present, is under `wp-content/plugins/`. Treat Polylang as optional unless WP-CLI or files confirm it exists in the target project.

- Wrap user-facing PHP strings with `__()`, `_e()`, `esc_html__()`, or `esc_attr__()` using text domain `pigment` unless project config says otherwise.
- Check `wp-content/plugins/` and, when available, `wp plugin list` before adding Polylang-specific behavior.
- Register dynamic/admin strings with the theme Polylang wrapper only when Polylang support is present or the relevant existing flow already uses that wrapper.
- Keep wrapper usage safe: it should gracefully return the original string or null when Polylang functions do not exist.
- Do not hardcode Swedish or English text into templates without translation wrappers.
- For ACF JSON, if Polylang/ACF translation config is present and a field config includes a `translate` property, set or preserve `"translate": "copy_once"` unless the user explicitly asks for different translation behavior.
- Do not add Polylang-specific ACF translation keys when Polylang is not installed/active and the current ACF JSON does not already use them.

## Template Rules

Templates use PHP files, WordPress functions, ACF values, and Tailwind classes.

Common patterns:

- Guard empty template arguments with `if (empty($args)) { return; }`.
- Normalize arguments with `wp_parse_args($args, [...])`.
- Render reusable pieces with `get_template_part(slug: 'views/components/...', args: [...])`.
- Escape output with WordPress escaping helpers: `esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`.
- Use `wp_get_attachment_image()` for images when an attachment ID exists.

Flexible content entrypoint:

- `views/blocks/flexible-blocks.php` maps `acf_fc_layout` values to block templates.
- Adding a flexible block usually needs three edits:
  1. Add or update ACF JSON in `acf-json/`.
  2. Add template under `views/blocks/<block-name>/<block-name>.php`.
  3. Add layout dispatch in `views/blocks/flexible-blocks.php`.

Prefer existing component templates in `views/components/common/` for buttons, headings, preamble, WYSIWYG, and icons.

## Media And Assets

- Put source images under `<theme>/src/images/` and fonts under `<theme>/src/fonts/`.
- `rsbuild.config.mjs` copies images and fonts into `<theme>/build/`.
- Reference compiled assets through `App\Core\Helper::assets()` or WordPress media functions, not hardcoded build URLs.
- Use image sizes already registered by the theme when available.
- Keep SVG icons under `<theme>/src/svg-icons/` when using the existing sprite/icon pattern.

## Admin And Editor

Admin/editor files live under `<theme>/views/admin/`.

- Use admin CSS/JS only for WordPress admin/editor behavior.
- Keep frontend styles in `<theme>/src/styles/` or templates.
- Be careful with editor styles because they affect block/editor preview, not only frontend output.

## ACF Rules

ACF field groups are stored in `<theme>/acf-json/`.

ACF Local JSON key conventions:

- ACF saves JSON files in a theme `acf-json` folder and names each file from the item's unique key by default.
- ACF-generated field group keys use `group_<unique-id>` and file names should stay `group_<same-key>.json` unless the project intentionally customizes ACF JSON filenames.
- ACF-generated field keys use `field_<unique-id>`.
- Flexible Content layout keys in ACF-generated/exported JSON commonly use `layout_<unique-id>`; match this repo's existing ACF exports when adding layouts.
- Clone field references use existing `field_...` or `group_...` keys.

When adding or editing ACF JSON:

- Keep every `key` unique across all loaded ACF JSON files in this project. Duplicate keys can override or corrupt field group behavior.
- Do not use field names, slugs, labels, or human-readable IDs as `key` values.
- Do not rename existing `key` values unless intentionally migrating stored field data.
- Generate new keys in the same ACF style as this repo: prefix plus a lowercase hex-like unique suffix, for example `field_6715fd019de8c`.
- Keep `name` readable and template-oriented, but keep `key` opaque and ACF-style.
- If a field already has a Polylang/ACF `translate` property, preserve it as `"copy_once"` unless the task calls for field-by-field translation.

Before changing fields, inspect matching JSON with `jq` when available:

```sh
jq '.title, .fields[]?.name' <theme>/acf-json/group_*.json
```

Keep field names aligned with template argument keys. Existing important groups:

- `Page builder`: `flexible_content_blocks`
- `Hero block`: `hero_id`, `media_option`, `hero_heading`, `hero_text`, `hero_image`, `hero_video`, `hero_overlay`, `hero`
- `Components`: shared `heading`, `text`, `buttons`, `block_settings`, WYSIWYG variants
- Flexible blocks: CTA, CTA image, WYSIWYG, blog card, jumbotron background image, customer logos, team, testimonials, card

If editing ACF JSON by hand, preserve JSON validity and field keys. Use structured tools or `jq` for validation.

Validate key prefixes and duplicate keys after changes:

```sh
jq -r '.. | objects | select(has("key")) | .key' <theme>/acf-json/*.json | sort | uniq -d
jq -r '.. | objects | select(has("key")) | .key' <theme>/acf-json/*.json | grep -Ev '^(group|field|layout)_[a-z0-9]+$'
```

Both commands should print nothing. Review clone references separately because they may point to existing `field_...` or `group_...` keys.

When local WordPress is available, prefer WP-CLI for ACF sync/status evaluation:

```sh
wp acf json status
```

## Frontend Rules

Build stack lives in the detected theme directory.

- Rsbuild compiles `src/app.js` and `src/app.css` to `build/` (see `rsbuild.config.mjs`).
- Tailwind CSS v4 runs via `@tailwindcss/postcss`; active theme tokens live in `src/styles/theme.css`.
- `tailwind.config.js` is retained as an inactive legacy reference and is not loaded by the build.
- `src/app.css` uses `@import 'tailwindcss'` plus custom layer CSS. Import fonts from `src/app.js` (not through Tailwind) so `url('./fonts/...')` stays relative to `build/`.
- For dynamically added classes, prefer `@source inline('...')` in CSS (v4); JS `safelist` is legacy.
- Dev server proxy derives from project folder name: `https://<project-base>.test/` (override with `SITE_HOST`).
- JavaScript entry imports modules from `src/javascripts/global/`.
- Embla Carousel is used for `.js-carousel`.

When adding Tailwind classes in PHP templates:

- Keep classes literal when possible so Tailwind content scanning sees them.
- If classes are generated dynamically, add `@source inline('class-name')` in `src/app.css`.
- Prefer existing tokens: Open Sans, Noto Serif, Space Mono, `brand.blue`, `brand.green`, `brand.yellow`.

When adding JS:

- Put global behavior in `src/javascripts/global/<feature>.js`.
- Import it from `src/app.js`.
- Scope selectors with `js-*` classes.
- Add `js-` prefixed classes to any element targeted by JavaScript, for example `js-mobile-menu-toggle` or `js-carousel-button-next`.
- Keep `js-` classes behavior-only. Do not attach styling to them; use Tailwind or normal component classes for styling.
- Prefer specific `js-<feature>-<element>` names over generic selectors.
- Check element existence before binding listeners.

## Verification

Use checks that match changed files:

First discover available tooling. Do not invent lint commands:

```sh
find . -maxdepth 4 -iname '*eslint*' -o -iname '*prettier*' -o -iname 'phpcs.xml' -o -iname 'phpstan.neon' -o -iname 'pint.json'
```

Current project state:

- Theme has `.prettierrc`.
- Theme `package.json` has `build`, `prod`, `dev`, `watch`, `start`.
- Root `composer.json` has PHPCS scripts: `composer lint:php` and `composer lint:php:fix`.
- PHPCS config lives at `phpcs.xml.dist` and is tuned for current code: PHP syntax plus WordPress PHP compatibility. Do not enable full WPCS formatting without first fixing or baselining existing code.
- No ESLint, PHPStan, or Pint config is currently present.
- Both `pnpm-lock.yaml` and `yarn.lock` exist in current theme; prefer `pnpm` because existing instructions and approved commands use it.

If lint scripts are added later, prefer package scripts over one-off commands:

```sh
cd <theme>
pnpm lint
pnpm format
```

For frontend build validation:

```sh
cd <theme>
pnpm install
pnpm build
```

If dependencies are already installed, run:

```sh
cd <theme>
pnpm build
```

For PHP-only edits, also run:

```sh
composer lint:php
find <theme> -path '*/vendor' -prune -o -name '*.php' -print -exec php -l {} \;
```

For JSON edits:

```sh
jq empty <theme>/acf-json/*.json
```

For JS/CSS formatting, follow `<theme>/.prettierrc`: 2 spaces, semicolons, single quotes, trailing commas where valid, max width 100. If adding Prettier scripts, keep them scoped to theme source files and avoid formatting vendored plugins or build output.

If local WordPress is available, verify rendered pages through the browser. For frontend visual changes, inspect desktop and mobile viewports.

For WordPress behavior changes, include WP-CLI checks where relevant before browser verification.

If source asset changes affect compiled output, run the build and include generated `build/` and `manifest.json` changes when the project tracks them.

## Known Gotchas

- `ThemeHelper::attributeString()` does not escape values. Escape before passing user-controlled attributes, or improve helper if task scope allows.
- `Helper::assets()` expects `manifest.json`; builds must exist before frontend assets enqueue cleanly.
- `Theme::preloadAssets()` uses filesystem checks against URLs in places. Be careful if touching preload behavior.
- `button.php` currently contains a likely typo: `text-neutarl-700`.
- Do not `@import` font CSS through Tailwind v4 — it rewrites `url()` paths. Import fonts from `src/app.js` instead.
- `Plugins` directory autoload is commented out in `App\App`.

## Output Style

When reporting work, mention changed files, checks run, and any unchecked risk. Keep explanations short unless user asks for detail.
