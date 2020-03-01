.PHONY: help

help:
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-30s\033[0m %s\n", $$1, $$2}'


current-dir := $(dir $(abspath $(lastword $(MAKEFILE_LIST))))

# 👌 Main targets

build: deps start

deps: composer-install

# 🐘 Composer

composer-install: CMD=install
composer-update: CMD=update

# Usage example (add a new dependency): `make composer CMD="require --dev symfony/var-dumper ^4.2"`
composer composer-install composer-update:
	@docker run --rm --interactive --tty --volume $(current-dir):/app --user $(id -u):$(id -g) \
		clevyr/prestissimo $(CMD)  \
			--ignore-platform-reqs \
			--no-ansi \
			--no-interaction
			
#composer global require hirak/prestissimo \
#gsingh1/prestissimo $(CMD) \

# 🕵️ Clear cache
# OpCache: Restarts the unique process running in the PHP FPM container
# Nginx: Reloads the server

reload:
	@docker-compose exec php-fpm kill -USR2 1
	@docker-compose exec nginx nginx -s reload

# ✅ Tests

test:
	@docker exec -it devom-php make run-tests

run-tests:
	mkdir -p build/test_results/phpunit
	./vendor/bin/phpstan analyse -l 7 -c etc/phpstan/phpstan.neon src
	./vendor/bin/phpunit --exclude-group='disabled' --log-junit build/test_results/phpunit/junit.xml tests
	#./vendor/bin/behat -p devom_api --format=progress -v

# 🐳 Docker Compose

start:
	@docker-compose -f ./docker/docker-compose.yaml up -d --no-recreate

start-ci:
	docker-compose build --build-arg SSH_PRIVATE_KEY="$(cat ~/.ssh/amelendres)"
	docker-composer up

stop: CMD=stop

destroy: CMD=down

# Usage: `make doco CMD="ps --services"`
# Usage: `make doco CMD="build --parallel --pull --force-rm --no-cache"`
doco stop destroy:
	@docker-compose $(CMD)

rebuild:
	docker-compose -f docker/docker-compose.yaml build --pull --force-rm --no-cache
	make deps
	make start

build-update:
	docker-compose -f docker/docker-compose.yaml build --no-cache
	make deps
	make start

