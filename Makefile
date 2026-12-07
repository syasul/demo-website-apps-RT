.PHONY: help up down restart ps logs migrate seed test lint fmt shell-backend shell-engine

COMPOSE := docker compose

help:
	@echo "RT Pro — Perintah Pengembangan"
	@echo "  make up             Jalankan seluruh container dev"
	@echo "  make down           Hentikan seluruh container"
	@echo "  make restart        Restart seluruh container"
	@echo "  make ps             Lihat status container"
	@echo "  make logs           Ikuti log semua service"
	@echo "  make migrate        Jalankan migrasi Laravel"
	@echo "  make seed           Jalankan database seeder Laravel"
	@echo "  make test           Jalankan test (backend, engine, mobile)"
	@echo "  make lint           Jalankan linter & static analysis"
	@echo "  make fmt            Format kode (pint, cargo fmt, dart format)"
	@echo "  make shell-backend  Masuk shell container backend"
	@echo "  make shell-engine   Masuk shell container engine"

up:
	$(COMPOSE) up -d --build

down:
	$(COMPOSE) down

restart:
	$(COMPOSE) restart

ps:
	$(COMPOSE) ps

logs:
	$(COMPOSE) logs -f --tail=100

migrate:
	$(COMPOSE) exec app php artisan migrate

seed:
	$(COMPOSE) exec app php artisan db:seed

test:
	@if [ -f backend/composer.json ]; then $(COMPOSE) exec -T app php artisan test; fi
	@if [ -f engine/Cargo.toml ]; then $(COMPOSE) exec -T engine cargo test --workspace; fi
	@if [ -f mobile/pubspec.yaml ]; then cd mobile && flutter test; fi

lint:
	@if [ -f backend/composer.json ]; then \
		$(COMPOSE) exec -T app ./vendor/bin/pint --test; \
		$(COMPOSE) exec -T app ./vendor/bin/phpstan analyse; \
	fi
	@if [ -f engine/Cargo.toml ]; then \
		$(COMPOSE) exec -T engine cargo fmt --check; \
		$(COMPOSE) exec -T engine cargo clippy --workspace --all-targets -- -D warnings; \
	fi
	@if [ -f mobile/pubspec.yaml ]; then \
		cd mobile && dart format --output=none --set-exit-if-changed . && flutter analyze; \
	fi

fmt:
	@if [ -f backend/composer.json ]; then $(COMPOSE) exec -T app ./vendor/bin/pint; fi
	@if [ -f engine/Cargo.toml ]; then $(COMPOSE) exec -T engine cargo fmt; fi
	@if [ -f mobile/pubspec.yaml ]; then cd mobile && dart format .; fi

shell-backend:
	$(COMPOSE) exec app sh

shell-engine:
	$(COMPOSE) exec engine sh
