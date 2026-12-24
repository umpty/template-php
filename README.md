<img src=".github/logo.svg" width="72" height="72" alt="">

# template-php

Starting point for umpty PHP projects.

The template itself is not published on Packagist.

## Install and update

```sh
composer require umpty/template-php
composer update umpty/template-php
```

## Usage

```sh
vendor/bin/template-php world
```

```php
use Umpty\TemplatePhp\Greeter;

echo Greeter::greet('world');
```

## Development

```sh
make check
```

See [CONTRIBUTING.md](CONTRIBUTING.md).

## License

[MIT](LICENSE)
