COVERAGE ?= 90

.PHONY: check setup fmt lint test audit lock build

check: lint test audit

setup:
	composer install

fmt:
	php vendor/bin/php-cs-fixer fix

lint:
	composer validate --strict --no-check-version
	php vendor/bin/php-cs-fixer check --diff
	php vendor/bin/phpstan analyse
	php vendor/bin/composer-dependency-analyser

test:
	php -d xdebug.mode=coverage vendor/bin/phpunit
	php tests/coverage.php build/coverage.xml $(COVERAGE)

audit:
	composer audit --locked

lock:
	composer update --lock --no-install

build:
	rm -rf dist
	mkdir dist
	name=$$(basename "$$(composer config name)")-$$(composer config version) && \
		git archive --prefix="$$name/" HEAD | tar -x -C dist && \
		composer install --working-dir="dist/$$name" --no-dev --classmap-authoritative && \
		tar -czf "dist/$$name.tar.gz" -C dist "$$name" && \
		rm -rf "dist/$$name"

-include project.mk
