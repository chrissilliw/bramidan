# OptionPage Class
The `OptionPage` class customizes the creation of an options page using the Advanced Custom Fields (ACF) plugin. It allows you to easily create a page in the WordPress dashboard where you can store options for your theme.


## Requirements
- Advanced Custom Fields (ACF) plugin must be installed and active in your WordPress installation.


## Usage
To use the `OptionPage` class, you first need to include it in your PHP code:
Next, you can start the customizations by calling the `init` method:

```php
App\OptionPage::init();
```

This method checks if the ACF plugin is installed and active, and if so, creates an options page called `Site Settings` in the WordPress dashboard. You can modify the page title, menu title, and slug by changing the values in the `addSiteSetting` method.


## Note
This is a high-level overview of the `OptionPage` class and its usage. For more detailed information, please refer to the class documentation and source code.

