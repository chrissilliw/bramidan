# Ajax Requests

This directory holds all ajax requests classes

## Example Class
```PHP
<?php

namespace App\AjaxRequests;

use App\Core\AjaxRequest;

/**
 * Class TestAjaxRequest
 *
 * @package App\AjaxRequest
 */
class TestAjaxRequest extends AjaxRequest
{
    /**
     * The ajax action name.
     *
     * @var string
     */
    protected static $action = 'test';

    /**
     * Whether the ajax request is public.
     *
     * @var bool
     */
    protected static $public  = false;

    /**
     * Main function to run for the ajax request.
     *
     * @return void
     */
    public static function run()
    {
        static::returnSuccess([
            'user' => get_current_user(),
            'message' => '✅ AJAX Request Test Successful.',
        ]);
    }
}
```
