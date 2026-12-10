# Theme Readme

## Autoloading
Now all classes are autoloaded from all default `app` directories.

We can add any custom directories and load classes from files using helper class:
```php
Helper::initClasses([
    'Theme',
    'RestApi',
]);
```

We can load all files from certain directories using helper function:
```php
Helper::initClassesFromDirectory([
    'directory-name'
], 'parent-directory-name');
```
