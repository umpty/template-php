# Contributing

This project follows the [umpty handbook](https://github.com/umpty/handbook). Read `process.md` there before the first change.

```sh
make check
```

runs everything CI runs: lint, tests with coverage, dependency audit. `make fmt` formats. A change is ready when `make check` passes.

## Requirements

- PHP in the version pinned in `.php-version`
- [Composer](https://getcomposer.org) 2.11 or newer
- The [PCOV](https://github.com/krakjoe/pcov) or [Xdebug](https://xdebug.org) extension, for coverage
- make and jq
- `make setup` installs the rest
