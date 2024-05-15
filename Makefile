import-db: ## Create a fresh database and fetch data
	php bin/console d:d:d -f --if-exists
	php bin/console d:d:c --if-not-exists 
	php bin/console d:m:m -n
	php bin/console d:f:l --group=seller --group=raw_product -n
	php bin/console fetch:filmdata

empty-db: ## Empty the database
	php bin/console d:d:d -f 
	php bin/console d:d:c 
	php bin/console d:m:m -n
	phbin/console d:f:l --group=seller -n
	
seller-fixtures: ## Load seller fixtures
	php bin/console d:f:l --group=seller -n
phpstan: ## Run phpstan
	php vendor/bin/phpstan analyse ./src

phpmetrics: ## Generate phpmetrics report
	phpmetrics --report-html=public/metrics ./src

help:
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-30s\033[0m %s\n", $$1, $$2}'

.DEFAULT_GOAL := help