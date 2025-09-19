# dockerを起動
up:
	@docker compose build
	@docker compose up -d

# コンテナの中に入る
bs:
	@docker compose run app bash

d:
	@docker compose down