<img src=".github/logo.svg" width="72" height="72" alt="">

# template-php

Starting point for umpty PHP projects.

## Install

```sh
composer require umpty/template-php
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
