# Helper Class
A PHP class that provides helpful methods for loading and managing classes, assets and fonts in your application.

## Methods
### initClassesFromDirectory
Initialize classes from a list of directories.

```php
public static function initClassesFromDirectory($directories, $parent_directory = 'app')
```
**Arguments**
* `$directories`: Array of directory names.
* `$parent_directory`: Parent directory name (defaults to 'app').

**Returns**
* `void`


### initClasses
Initialize classes with init method

```php
public static function initClasses($classes, $namespace = 'App')
```

**Arguments**
* `$classes`: Array of class names
* `$namespace`: Namespace of the classes (defaults to 'App').

**Returns**
* `void`


### assets
Returns the URL of an asset from the manifest.json file.

```php
public static function assets(string $asset_name): string
```

**Arguments**
* `$asset_name`: The name of the asset to retrieve the URL for.

**Returns**
* `string`: The URL of the asset if it exists, or false otherwise.


### themeFontAssets
Retrieve the font assets for the theme.

```php
public static function themeFontAssets()
```

**Returns**
* `array`: An array of font asset URLs or false if the build fonts directory does not exist.

**Usage**
```php
use App\Core\Helper;

Helper::initClassesFromDirectory(['Controllers', 'Models']);
```
