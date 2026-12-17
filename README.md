[![Latest Stable Version](https://poser.pugx.org/thecodingmachine/graphqlite-laravel/v/stable)](https://packagist.org/packages/thecodingmachine/graphqlite-laravel)
[![Latest Unstable Version](https://poser.pugx.org/thecodingmachine/graphqlite-laravel/v/unstable)](https://packagist.org/packages/thecodingmachine/graphqlite-laravel)
[![License](https://poser.pugx.org/thecodingmachine/graphqlite-laravel/license)](https://packagist.org/packages/thecodingmachine/graphqlite-laravel)
[![Build Status](https://github.com/thecodingmachine/graphqlite/workflows/Continuous%20Integration/badge.svg)](https://github.com/thecodingmachine/graphqlite/actions)


Laravel GraphQLite bindings
===========================

GraphQLite integration package for Laravel.

See [documentation](https://graphqlite.thecodingmachine.io/docs/laravel-package.html)

Configuration
-------------

Besides the options documented upstream, this package reads two optional keys from `config/graphqlite.php`.
Add them to your published config file, as the package does not merge its own config:

```php
'dev_mode' => env('GRAPHQLITE_DEV_MODE'),
'cache_version' => env('GRAPHQLITE_CACHE_VERSION', '1'),
```

### `dev_mode`

- `null` (default): prod mode in the `production` environment, dev mode everywhere else.
- `false`: always prod mode. The schema is built once and cached, which is much faster outside production too.
- `true`: always dev mode. The schema is rebuilt whenever source files change.

### `cache_version`

In prod mode the schema cache is never invalidated automatically. The cache is stored in APCu under PHP-FPM
(when available) and in `storage/framework/cache/graphqlite` under the CLI, scoped by the application base path,
the environment and `cache_version`.

If you deploy into a new directory for every release, the base path changes and you get a fresh cache for free.
If you deploy in place (same directory), set `GRAPHQLITE_CACHE_VERSION` to a new value on every deploy
(for instance the release commit hash) **before** running `php artisan config:cache`.
Otherwise PHP-FPM keeps serving the old schema from APCu until it is restarted, since `php artisan cache:clear`
cannot reach the APCu memory of FPM workers.

Old directories in `storage/framework/cache/graphqlite` are not removed automatically; you can delete them during the deploy.
The directory must be writable by the user running the CLI (and by the web server user when APCu is not available).
