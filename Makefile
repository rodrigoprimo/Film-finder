import-db: ## Create a fresh database and fetch data
	bin/console d:d:d -f 
	bin/console d:d:c 
	bin/console d:m:m -n
	bin/console d:f:l --group=seller --group=raw_product -n
	bin/console fetch:filmdata

empty-db: ## Empty the database
	bin/console d:d:d -f 
	bin/console d:d:c 
	bin/console d:m:m -n
	bin/console d:f:l --group=seller -n
	
seller-fixtures: ## Load seller fixtures
	bin/console d:f:l --group=seller -n
phpstan: ## Run phpstan
	php vendor/bin/phpstan analyse /src

help:
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-30s\033[0m %s\n", $$1, $$2}'

.DEFAULT_GOAL := help