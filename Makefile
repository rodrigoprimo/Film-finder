create-db: ## Create a fresh database
	symfony console d:d:c --if-not-exists
	symfony console d:m:m -n
	docker exec -i film-finder-database-1 mariadb -uroot -ppassword analog_finder < ./dump/dump-analog_finder-202406092017.sql

create-test-db: ## Create a fresh test database
	symfony console d:d:c --if-not-exists --env=test
	symfony console d:m:m -n --env=test
	docker exec -i film-finder-database-1 mariadb -uroot -ppassword analog_finder_test < ./dump/dump-analog_finder-202406092017.sql 
	docker exec -i film-finder-database-1 mariadb -uroot -ppassword analog_finder_test < ./dump/dump-product_202406161436.sql
	symfony console d:f:l -n --append --env=test

fetch-data: ## Fetch data from target sources
	symfony console fetch:filmstock-ref
	symfony console fetch:filmdata

start: ## Start projects Docker containers and launch Apache server
	docker compose up -d --wait

first-install: ## Run before lauching the project for the first time (full installation)
	$(MAKE) start
	$(MAKE) import-db
	$(MAKE) fetch-data
	@echo -e '\033[42m***Access the app on http://localhost:80 !***\033[m'
	
phpstan: ## Run phpstan
	php vendor/bin/phpstan analyse ./src

phpstan-baseline: ## Generates phpstan baseline file
	php vendor/bin/phpstan analyse ./src --generate-baseline

phpcs: ## Run PHP_CodeSniffer analysis
	php vendor/bin/phpcs --standard=PSR12 --colors ./src 

phpcbf: ## Fix errors found by PHP_CodeSniffer analysis
	php vendor/bin/phpcbf --standard=PSR12 --colors ./src

phpmetrics: ## Generate phpmetrics report
	phpmetrics --report-html=public/metrics ./src --junit=phpunit.junit.log

phpunit: ## Run tests (testdox output)
	php bin/phpunit --testdox --log-junit phpunit.junit.log

help:
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-30s\033[0m %s\n", $$1, $$2}'

.DEFAULT_GOAL := help