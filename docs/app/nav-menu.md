# NavMenu Class
The `NavMenu` class is used to customize the creation of WordPress navigation menus. It allows you to easily create and register new navigation menus for your theme, with specific locations and descriptions.


## Usage
To use the `NavMenu` class, you first need to include it in your PHP code:

```php
App\NavMenu::init();
```

Next, you can start the customizations by calling the `init` method:


This method creates and registers two navigation menus, one for the primary menu and one for the footer menu. You can modify or add more menus by calling the `addMenu` method.

```php
$instance::addMenu('social_links_menu', 'Social Links Menu');
```

## Note
This is a high-level overview of the `NavMenu` class and its usage. For more detailed information, please refer to the class documentation and source code.

