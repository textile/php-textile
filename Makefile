.PHONY: all build build-once build-api-docs build-phpdoc build-frontend build-sculpin clean create-env docker-build help hosts install shell start stop
.ONESHELL:
.SHELLFLAGS = -ec

ENVIRONMENT ?= dev
PROJECT_REPOSITORY ?= https://github.com/textile/php-textile.git
PROJECT_TAG ?= 99b93d815aece1cfa2cc1b50d8e6baa1e728b4e9
HOST_UID ?= `id -u`
HOST_GID ?= `id -g`
PHP = docker compose run --rm -u $(HOST_UID):$(HOST_GID) php
PHPDOC = docker compose run --rm -u $(HOST_UID):$(HOST_GID) phpdoc

all: help

build: build-api-docs build-sculpin build-frontend

create-env:
ifeq (,$(wildcard .env))
	cp .env.template .env
endif

install: create-env build

build-once:
ifeq (,$(wildcard output_dev))
	@$(MAKE) build
endif

node_modules:
	npm install

vendor:
	$(PHP) composer install

clean:
	$(PHP) rm -rf build vendor output_dev output_prod tmp

clone-project:
ifeq (,$(wildcard build/php-textile))
	mkdir -p build
	cd build
	git clone "$(PROJECT_REPOSITORY)" php-textile
	cd php-textile
	git checkout "$(PROJECT_TAG)" > /dev/null
endif

build-api-docs: vendor build-phpdoc
	$(PHP) php bin/textile-website phpdoc:generate

build-frontend: node_modules
	npm run build

build-phpdoc: clone-project
	mkdir -p build/phpdoc
	$(PHPDOC) -d build/php-textile/src -t build/phpdoc --visibility=public --template=xml --title=PHP-Textile

build-sculpin:
	$(PHP) composer sculpin-generate -- --env=$(ENVIRONMENT)

hosts:
	@bash -c '. .env; echo 127.0.0.1 $$DOMAIN'

shell:
	$(PHP) bash

start: create-env stop node_modules vendor build-once
	docker compose up -d --remove-orphans --build
	@$(MAKE) watch

stop:
	docker compose stop

docker-build:
	docker compose build php

watch:
	npm run watch

help:
	@echo "Manage project"
	@echo ""
	@echo "Usage:"
	@echo "  $$ make [command] ["
	@echo "		ENVIRONMENT=<prod|dev>"
	@echo "		PROJECT_REPOSITORY=<url>"
	@echo "		PROJECT_TAG=<tag>"
	@echo "  ]"
	@echo ""
	@echo "Commands:"
	@echo ""
	@echo "  $$ make build"
	@echo "  Build documentation"
	@echo ""
	@echo "  $$ make clean"
	@echo "  Delete installed dependencies"
	@echo ""
	@echo "  $$ make docker-build"
	@echo "  Re-builds the Docker image"
	@echo ""
	@echo "  $$ make shell"
	@echo "  Login into the container"
	@echo ""
	@echo "  $$ make start"
	@echo "  Start development server"
	@echo ""
	@echo "  $$ make stop"
	@echo "  Stop development server"
	@echo ""
	@echo "  $$ make vendor"
	@echo "  Install dependencies"
	@echo ""
	@echo "Environment variables:"
	@echo ""
	@echo "  ENVIRONMENT"
	@echo "  Build target environment, either 'prod' or 'dev'"
	@echo ""
	@echo "  PROJECT_REPOSITORY"
	@echo "  PHP-Textile repository URL to clone"
	@echo ""
	@echo "  PROJECT_TAG"
	@echo "  PHP-Textile repository tag to clone"
	@echo ""
