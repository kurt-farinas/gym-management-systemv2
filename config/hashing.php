<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Rehash Passwords On Login
    |--------------------------------------------------------------------------
    |
    | Existing bcrypt passwords are verified during login. Disable automatic
    | rehashing because the serverless PHP runtime cannot create bcrypt hashes.
    |
    */

    'rehash_on_login' => env('HASH_REHASH_ON_LOGIN', false),

];
