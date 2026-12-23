.PHONY: check setup fmt lint test audit lock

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
	php tests/coverage.php build/coverage.xml 90

audit:
	composer audit --locked

lock:
	composer update --lock --no-install
