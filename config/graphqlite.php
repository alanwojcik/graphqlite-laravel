<?php

use GraphQL\Error\DebugFlag;
use TheCodingMachine\GraphQLite\Http\HttpCodeDecider;

return [
    /*
     |--------------------------------------------------------------------------
     | GraphQLite Configuration
     |--------------------------------------------------------------------------
     |
     | Use this configuration to customize the namespace of the controllers and
     | types.
     | These namespaces must be autoloadable from Composer.
     | GraphQLite will find the path of the files based on composer.json settings.
     |
     | You can put a single namespace, or an array of namespaces.
     |
     */
    'controllers' => 'App\\Http\\Controllers',
    'types' => 'App\\',
    // null: prodMode in the "production" environment, devMode elsewhere.
    'dev_mode' => env('GRAPHQLITE_DEV_MODE'),
    // Change on every deploy (e.g. the release id); the cache in prodMode is never invalidated otherwise.
    'cache_version' => env('GRAPHQLITE_CACHE_VERSION', '1'),
    'debug' => DebugFlag::RETHROW_UNSAFE_EXCEPTIONS,
    'uri' => env('GRAPHQLITE_URI', '/graphql'),
    'middleware' =>  ['web'],

    // Sets the status code in the HTTP request where operations have errors.
    'http_code_decider' => HttpCodeDecider::class,
];
