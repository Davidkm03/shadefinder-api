<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    /*
     | Paths that should have CORS enabled.
     | Pattern matching is supported using wildcards.
     */
    'paths' => ['api/*'],

    /*
     | Allowed HTTP methods for CORS requests.
     | Use ['*'] to allow all methods.
     */
    'allowed_methods' => ['GET', 'POST', 'OPTIONS'],

    /*
     | Allowed origins for CORS requests.
     | Supports wildcard patterns for Shopify stores.
     | Pattern: https://*.myshopify.com matches any Shopify store.
     */
    'allowed_origins' => [
        'https://*.myshopify.com',
        'http://localhost:8000',
        'http://127.0.0.1:8000',
        'http://localhost:8001',
        'http://127.0.0.1:8001',
    ],

    /*
     | Patterns to match against origins.
     | This is used when allowed_origins contains wildcard patterns.
     */
    'allowed_origins_patterns' => [
        '/^https:\/\/[a-zA-Z0-9-]+\.myshopify\.com$/',
    ],

    /*
     | Allowed headers in CORS requests.
     | Use ['*'] to allow all headers.
     */
    'allowed_headers' => ['Content-Type', 'Authorization', 'X-Requested-With', 'Accept'],

    /*
     | Headers that are exposed to the browser.
     | These headers will be accessible from JavaScript.
     */
    'exposed_headers' => [],

    /*
     | Maximum time (in seconds) that the results of a preflight request
     | can be cached. This is the value for Access-Control-Max-Age header.
     */
    'max_age' => 3600,

    /*
     | Whether to send Access-Control-Allow-Credentials header.
     | Set to true if you need to send cookies or authentication tokens.
     | For Shopify public apps, this should be false.
     */
    'supports_credentials' => false,

];
