# Changelog

All notable changes to `oi-lab/oi-laravel-raggable` will be documented in this file.

## [1.3.0] - 2026-12-19

### Removed

- `php artisan oi:install-ai-skill` is gone. Many oi-lab packages declared a
  command of that very name, and Laravel keeps only the last one registered:
  in an application with several of them, the command installed another
  package's skill. Install the skill with `php artisan oi:skills oilab-laravel-raggable --project`
  from `oi-lab/oi-laravel-development`, which discovers every oi-lab skill.

## [1.2.1] - 2026-12-14

### Changed

- `laravel/ai` support widened from `^0.8|^0.9|^0.10` to `^0.8|^0.9|^0.10|^0.11` (0.11.3 fixes the security advisory PKSA-q4kk-fdbg-szk2). The embeddings surface the default embedder uses is unchanged.

## [1.2.0] - 2026-07-31

### Changed

- `laravel/ai` support moved from `^0.7|^0.8` to `^0.8|^0.9|^0.10`. The SDK surface the default embedder uses (`Embeddings::for()->generate()` and the `EmbeddingsResponse` shape) is unchanged across those releases, so no application code has to change.
- `php` requirement raised from `^8.2` to `^8.3`. This is a correction rather than a dropped platform: `laravel/ai` has required PHP 8.3 since 0.6, so PHP 8.2 was never actually installable — and the CI matrix entry for it could never have passed.
- Requires `oi-lab/oi-laravel-ai` `^1.2` (the release that carries the same `laravel/ai` range) and `oi-lab/oi-laravel-settings` `^1.0.4`.
- Dev dependencies moved to Pest 5 (`^4.0|^5.0`) and Pint `^1.30`; Testbench narrowed to `^10.0|^11.0` (Testbench 9 targets Laravel 11, which this package does not support). The PHPUnit config now references the 13.2 schema.
- CI matrix now runs PHP 8.3/8.4 and checks out with `actions/checkout@v5`.
- Documentation: the requirements list said "Laravel 11, 12, or 13"; the package has required Laravel 12+ since 1.0.

### Added

- Feature coverage for `LaravelAiEmbedder`. The rest of the suite runs on a `FakeEmbedder`, so the real SDK integration was untested; these tests drive it through `Embeddings::fake()` and assert the returned vectors, provider/model metadata, and that an empty input list never reaches the SDK.

## [1.1.0] - 2026-07-06

### Added

- **Runtime-tunable settings** via `oi-lab/oi-laravel-settings`: `similarity.max_distance`, `similarity.limit`, `auto_refresh`, and the embedding provider/model are resolved through a `SettingStore` (auto-detected adapter) with config fallback.
- **Embedding usage tracking** via `oi-lab/oi-laravel-ai`: each embedding request is recorded as an `ai_requests` row (token count, linked to the AI catalog when known) through a pluggable `UsageRecorder`; toggle with `RAGGABLE_TRACK_USAGE`.
- The default embedder now resolves its provider/model from settings and reports token usage.

### Changed

- Now requires `oi-lab/oi-laravel-ai` and `oi-lab/oi-laravel-settings`.
- Minimum Laravel raised to 12 (matching `oi-lab/oi-laravel-ai`).

## [1.0.0] - 2026-07-06

### Added

- `Embeddable` contract + `HasEmbedding` concern to make any Eloquent model semantically searchable.
- Automatic, incremental re-embedding on save (content-hash skip) via a queued `GenerateEmbeddingJob`.
- Pluggable embedder through the `Embedder` contract, with a `laravel/ai`-backed `LaravelAiEmbedder` default.
- Pluggable vector storage through the `VectorStore` contract: a portable `DatabaseVectorStore` (JSON + in-PHP cosine, any database) and a `PgvectorStore` (native pgvector columns + HNSW).
- Polymorphic `raggable_embeddings` / `raggable_chunks` tables with driver-aware migrations.
- Overlapping token-bounded chunking (`TextChunker`) so long content never exceeds the provider limit.
- `EmbeddingService` (generate/refresh/backfill) and `SimilarityService` (`similarTo`, `similarToText`) plus a `similar()` model helper.
- `raggable:embed` backfill command driven by a config registry.
- `spatie/laravel-data` DTOs (`EmbeddingData`, `ChunkData`, `EmbeddingResult`) and a static resolver for all configurable classes.
- Support for PHP 8.2–8.4 and Laravel 11, 12, and 13; 21 tests covering generation, similarity, the command, chunking, and the vector cast.
