# Contributing

This project follows the [umpty handbook](https://github.com/umpty/handbook). Read `process.md` there before the first change.

```sh
make check
```

runs everything CI runs: lint, tests with coverage, dependency audit. `make fmt` formats. A change is ready when `make check` passes.

## Requirements

- PHP with [Composer](https://getcomposer.org); CI runs the version in `.php-version`
- The [PCOV](https://github.com/krakjoe/pcov) or [Xdebug](https://xdebug.org) extension, for coverage
- make
- `make setup` installs the rest
