import-db: ## Create a fresh database
	php bin/console d:d:c --if-not-exists 
	php bin/console d:m:m -n
	php bin/console d:f:l --group=seller -n

fetch-data:
	php bin/console fetch:filmstock-ref
	php bin/console app:create-index
	php bin/console fetch:raw-products
	php bin/console fetch:filmdata

start:
	docker compose up -d --wait

first-install:
	$(MAKE) start
	docker exec php $(MAKE) import-db
	docker exec php $(MAKE) fetch-data
	@echo -e '\033[42m***Access the app on http://localhost:80 !***\033[m'
	
phpstan: ## Run phpstan
	php vendor/bin/phpstan analyse ./src

phpstan-baseline: ## Generates phpstan baseline file
	php vendor/bin/phpstan analyse ./src --generate-baseline

phpcs: ## Run PHP_CodeSniffer analysis
	/home/hugo/.config/composer/vendor/bin/phpcs --standard=PSR12 --colors ./src 

phpcbf: ## Fix errors found by PHP_CodeSniffer analysis
	/home/hugo/.config/composer/vendor/bin/phpcbf --standard=PSR12 --colors ./src

phpmetrics: ## Generate phpmetrics report
	phpmetrics --report-html=public/metrics ./src

help:
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-30s\033[0m %s\n", $$1, $$2}'

.DEFAULT_GOAL := help