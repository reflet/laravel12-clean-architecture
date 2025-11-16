.DEFAULT_GOAL := configure

SAIL ?= ./vendor/bin/sail
SAIL_ARGS ?=
export MYSQL_EXTRA_OPTIONS ?=  --character-set-server=utf8mb4

.PHONY: configure
configure:
	@if [ ! -f .env ]; then \
		echo "Creating .env from .env.example"; \
		cp .env.example .env; \
	else \
		echo ".env already exists. Skipping."; \
	fi

.PHONY: up
up:
	@$(SAIL) $(SAIL_ARGS) up -d

.PHONY: down
down:
	@$(SAIL) $(SAIL_ARGS) down

.PHONY: destroy
destroy:
	@$(SAIL) $(SAIL_ARGS) down -v

.PHONY: restart
restart: down up

.PHONY: build
build:
	@$(SAIL) $(SAIL_ARGS) build

.PHONY: logs
logs:
	@$(SAIL) $(SAIL_ARGS) logs -f

.PHONY: ps
ps:
	@$(SAIL) $(SAIL_ARGS) ps -a

.PHONY: stop
stop:
	@$(SAIL) $(SAIL_ARGS) stop

.PHONY: artisan
artisan:
	@$(SAIL) $(SAIL_ARGS) artisan $(cmd)

.PHONY: migrate
migrate:
	@$(SAIL) $(SAIL_ARGS) artisan migrate

.PHONY: migrate\:refresh
migrate\:refresh:
	@$(SAIL) $(SAIL_ARGS) artisan migrate:refresh

.PHONY: shell
shell:
	@$(SAIL) $(SAIL_ARGS) shell

.PHONY: test
test:
	@$(SAIL) $(SAIL_ARGS) test

.PHONY: tinker
tinker:
	@$(SAIL) $(SAIL_ARGS) tinker

.PHONY: version
version:
	@$(SAIL) $(SAIL_ARGS) artisan --version

