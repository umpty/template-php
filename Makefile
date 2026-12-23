.PHONY: check setup fmt lint test audit lock

check: lint test audit

setup:
	composer install

fmt:
	vendor/bin/php-cs-fixer fix

lint:
	composer validate --strict --no-check-version
	vendor/bin/php-cs-fixer check --diff
	vendor/bin/phpstan analyse
	vendor/bin/composer-dependency-analyser

test:
	XDEBUG_MODE=coverage vendor/bin/phpunit
	php tests/coverage.php build/coverage.xml 90

audit:
	composer audit --locked

lock:
	composer update --lock --no-install
