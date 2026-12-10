# AGENTS.md

## Project Skill

- Use `skills/pigment-project/SKILL.md` for work in this repository.
- Read `skills/pigment-project/references/project-map.md` when needing orientation.
- The custom theme directory is not guaranteed to be `wp-content/themes/pigment`; detect the active/custom theme before editing.

## Workflow

- Prefer existing project patterns over new abstractions.
- Use WP-CLI for WordPress-related inspection and evaluation when local WordPress/database access works.
- If WP-CLI fails because DB/config/plugin CLI support is unavailable, say so and use file-based checks.
- Do not edit third-party plugin internals unless explicitly requested.
- Use `pnpm` when the detected theme has `pnpm-lock.yaml`.

## WordPress And ACF

- Keep custom code in the detected custom theme unless task requires plugin integration.
- Preserve ACF Local JSON key conventions:
  - `group_<unique>` for field groups.
  - `field_<unique>` for fields.
  - `layout_<unique>` for flexible content layouts when matching ACF-generated/exported Flexible Content JSON.
  - Keys must stay stable, opaque, and unique across loaded ACF JSON in this project.
- Use `js-` prefixed classes for JavaScript targets, and keep them behavior-only.

## Internationalization

- Check whether Polylang is installed or active before adding Polylang-specific behavior.
- Theme/plugin helper is at `<theme>/app/PluginSupports/Polylang.php`; the real Polylang plugin, when present, is under `wp-content/plugins/`.
- Always use WordPress i18n wrappers for user-facing strings.
- Use Polylang string registration only when Polylang support is present or the existing wrapper is already part of the relevant flow.
- For ACF JSON, if Polylang/ACF translation config is present and fields include a `translate` property, set or preserve it as `copy_once` unless the task explicitly needs different translation behavior.

## Verification

- Discover available tooling before running lint commands.
- Current project has Prettier config and PHPCS via `composer lint:php`, but no ESLint, PHPStan, or Pint config.
- Use available checks only: `pnpm build`, `composer lint:php`, PHP syntax checks, JSON validation, WP-CLI checks where available, and browser verification for UI changes.
