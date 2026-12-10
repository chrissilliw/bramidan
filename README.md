# Wordpress Starter 🎨

The base WP boilerplate theme for setting new projects. This base theme includes setup for WordPress, TailwindCSS and Rsbuild.

## Theme Setup Guide

## Repository

- Create repository in Bitbucket if not exists.
- Clone Repository in local environment

## Install Theme

- Go to [Wordpress Starter](https://github.com/pigmentab/wordpress-starter/) Repository and download the latest code from main branch.
- Extract/unarchive ZIP file downloaded
- Copy all content from extracted directory to project directory (copy everything). This should contain `docs` (directory), `wp-content` (directory), `.deployignore`, `README.md`, `composer.json` and `composer.lock` files.
- Now install wordpress using WP CLI command: _(If you don't have WP CLI installed check documentation below.)_

```
wp core download --skip-content
```

- This will install latest version of Wordpress excluding `wp-content` directory which was already downloaded from Base Theme.
- Navigate to `wp-content/themes`, rename theme **`pigment`** to project name.
- Navigate to theme and update **`Theme Name: Pigment`** to project name in `style.css`.
- Start hacking 🖥 ...

## Install Composer Dependencies

The theme uses [tailwind-merge-php](https://packagist.org/packages/gehrisandro/tailwind-merge-php) to merge Tailwind CSS classes and resolve conflicts. This replaces the previous associative-array approach for overriding and merging classes in blocks and components. Requires **PHP 8.2+**.

Use the global `cn()` utility when combining default and custom classes:

```php
$classes = cn('px-4 py-2 bg-blue-500', $custom_classes);
```

- Make sure [Composer](https://getcomposer.org/) is installed.
- From the project root (where `composer.json` lives), install dependencies:

```
composer install
```

- This installs `gehrisandro/tailwind-merge-php` (already listed in `composer.json`) into the root `vendor/` directory.
- The **Composer Autoload** must-use plugin at `wp-content/mu-plugins/composer-autoload.php` loads `vendor/autoload.php` automatically. No changes to `wp-config.php` are required.
- Make sure the root `vendor/` directory exists in every environment by running `composer install` during setup or deployment.

- If you ever need to add it manually (fresh setup), run:

```
composer require gehrisandro/tailwind-merge-php
```

## Install WP CLI

Make sure to have WP CLI installed. Having WP CLI is not mandatory however it will make our workflow simpler and easier.

If you have not installed WP CLI, it can be installed easily with few steps:

First, download [wp-cli.phar](https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar) using `wget` or `curl`. For example:

```
curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
```

Then, check if it works:

```
php wp-cli.phar --info
```

To be able to type just wp, instead of php wp-cli.phar, you need to make the file executable and move it to somewhere in your PATH. For example:

```
chmod +x wp-cli.phar
sudo mv wp-cli.phar /usr/local/bin/wp
```

Now try running wp --info. If WP-CLI is installed successfully, you’ll see output like this:

## Releases

Releases are **backup snapshots of stable, production-ready versions** of the Base Theme.

The `main` branch always contains **production-ready code** and is continuously updated with bug fixes, improvements, and new features. While it remains the primary branch for ongoing development, it is **not** tagged for every stable update.

Instead, backup releases are created only when the Base Theme is about to undergo a significant change, such as adopting a new technology stack or major architectural update. At that point, the current production-ready state of the `main` branch is tagged as a backup release before development continues on the new stack.

### Purpose of Releases

- Preserve the current production-ready state of the Base Theme.
- Create a stable checkpoint before major technology or architecture changes.
- Provide a reliable fallback for existing and future projects.
- Allow developers to continue using a previous version if they prefer its technology stack.
- Maintain a history of stable Base Theme milestones as the project evolves.

### Release Strategy

The `main` branch is the recommended starting point for new projects, as it always contains the latest production-ready code.

A new backup release is created only when the Base Theme is about to transition to a new technology stack or undergo a major architectural change. This ensures that each release represents a stable milestone while keeping the `main` branch focused on the latest production-ready implementation.
