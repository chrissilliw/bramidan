<?php

/**
 * Autoloader function for classes in the app namespace.
 *
 * @param string $namespace The namespace of the class to autoload.
 */
function app_namespace_autoloader($namespace)
{
    // Check if namespace has already been registered
    if (isset($GLOBALS['registered_namespaces'][$namespace])) {
        return;
    }

    // Convert first word of namespace to lowercase
    $namespaces = explode('\\', $namespace);
    $namespaces[0] = strtolower($namespaces[0]);
    $namespaces = implode('\\', $namespaces);

    /** @var string Create directory path from called namespace */
    $namespace_path = str_replace('\\', DIRECTORY_SEPARATOR, $namespaces);

    /** @var string Create full file path using namespace directory path */
    $class_file_name = get_template_directory() . DIRECTORY_SEPARATOR . $namespace_path . '.php';

    // Check if file is readable before including it
    if (is_readable($class_file_name)) {
        require $class_file_name;
        $GLOBALS['registered_namespaces'][$namespace] = true;
    }
}

// Register autoloader function
spl_autoload_register('app_namespace_autoloader');

// Init app
App\App::init();
