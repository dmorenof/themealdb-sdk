# TheMealDB SDK for PHP: operations

6 operations. Each is a static method of a facade class (`TheMealDbSDK\...`); configure the SDK once with `ThemealdbComSDK::configure()`, then call them. The same operations are available on a connection object: `Client::connect($configuration)->resource(Resources\...::class)`.

| Operation | HTTP | Path | Call |
| --- | --- | --- | --- |
| GET /categories.php | GET | `/categories.php` | `Categories::get()` |
| GET /filter.php | GET | `/filter.php` | `Filter::get()` |
| GET /list.php | GET | `/list.php` | `ListResource::get()` |
| GET /lookup.php | GET | `/lookup.php` | `Lookup::get()` |
| GET /random.php | GET | `/random.php` | `Random::get()` |
| GET /search.php | GET | `/search.php` | `Search::get()` |
