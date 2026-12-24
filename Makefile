COVERAGE ?= 90
VERSION ?= dev-main
SHELL := bash
export COMPOSER_POLICY_COOLDOWN_PERIOD := 7 days
export VERSION

.PHONY: check setup fmt lint test audit lock build sbom toolchain

check: lint test audit

setup: toolchain
	composer install

fmt:
	php vendor/bin/php-cs-fixer fix

lint:
	composer validate --strict
	composer validate --strict --no-check-publish tools/sbom/composer.json
	php vendor/bin/php-cs-fixer check --diff
	php vendor/bin/phpstan analyse --memory-limit=1G
	php vendor/bin/composer-dependency-analyser

test:
	rm -f build/coverage.xml
	php -d xdebug.mode=coverage -d zend.assertions=1 vendor/bin/phpunit
	php tests/coverage.php build/coverage.xml $(COVERAGE)

audit:
	composer audit --locked
	composer audit --locked --working-dir=tools/sbom
	set -o pipefail; composer licenses --locked --no-dev --format=json | jq '{components: [.dependencies | to_entries[] | {name: .key, version: .value.version, purl: .key, licenses: [.value.license | select(. != []) | {expression: (map(gsub(" (?<word>and|or) "; " \(.word | ascii_upcase) ")) | join(" OR "))}]}]}' | jq -f .github/licenses.jq

lock: toolchain
	composer update --minimal-changes --no-install
	composer update --minimal-changes --no-install --working-dir=tools/sbom

build:
	rm -rf dist
	mkdir dist
	set -o pipefail; name="template-php-$$VERSION" && \
		git archive --prefix="$$name/" HEAD | tar -x -C dist && \
		COMPOSER_ROOT_VERSION="$$VERSION" composer install --working-dir="dist/$$name" --no-dev --classmap-authoritative && \
		tar -czf "dist/$$name.tar.gz" -C dist "$$name" && \
		rm -rf "dist/$$name"

sbom:
	mkdir -p dist
	composer install --working-dir=tools/sbom
	composer CycloneDX:make-sbom --working-dir=tools/sbom --omit=dev --output-format=JSON --validate --mc-version="$$VERSION" --output-file=../../dist/template-php.cdx.json ../../composer.json

toolchain:
	@composer --version 2> /dev/null | grep -qE '^Composer version (2\.(1[1-9]|[2-9][0-9])|[3-9])\.' || { echo "Composer 2.11 or newer is required" >&2; exit 1; }

-include project.mk
