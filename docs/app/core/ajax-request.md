# AjaxRequest
AjaxRequest is a PHP class that is used to handle Ajax Requests. It is built using the singleton pattern and provides a set of useful methods for handling Ajax requests in WordPress.

## Features
* Uses singleton pattern to create instance of the class
* Handles user login status checking
* Provides methods to send JSON response
* Verifies nonce to ensure security

## Usage
To use the AjaxRequest class, you need to extend it in your custom class and set the action property to the action hook you want to use. Then, you can call the start() method to start the class.

```php
<?php

namespace App\AjaxRequest;

use App\Core\AjaxRequest;

class TestAjaxRequest extends AjaxRequest
{
    protected $action = 'test';
    protected $nonce_key  = '__test';

    public function run()
    {
        $this->verifyNonce();

        $this->returnSuccess([
            'message' => '✅ AJAX Request Test Successful.',
        ]);
    }
}
```

The class also provides other helper methods such as `isLoggedIn()`, `returnSuccess()`, `returnError()`, `verifyNonce()`, `has()`, and `get()`.

**For more information on using the AjaxRequest class, please refer to the source code and inline comments.**
