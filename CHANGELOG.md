# Changelog

## [2.0.0] - 2026-12-22
- Update extension for Flarum 2.0 (`flarum/core: ^2.0`, PHP `^8.3`, Laravel 13, `laravel/scout: ^11.0`).
- Replace removed backend `GambitInterface` / `Extend\SimpleFlarumSearch` / `ImprovedGambitManager` with Flarum 2.0 `Extend\SearchDriver` and `AbstractFulltextFilter` (`DiscussionFulltextFilter`, `UserFulltextFilter`), preserving all 5 ranking strategies (`default`, `title_first`, `exact_title_post`, `title_only`, `posts_only`).
- Support Algolia PHP SDK v3 and v4 in `FlarumEngineManager`.
- Adapt `ScoutModelWrapper`, `ScoutStatic`, and `RemoveFromSearch` to Laravel Scout v11 (`MeilisearchEngine`, unqualified `getScoutKeyName()`, Laravel 13 `HasEvents` observer instantiation).
- Expose custom `queryMinLength` through `Extend\ApiResource(ForumResource::class)` `searchMinLength` field.
- Migrate admin UI to `Extend.Admin` (`flarum-webpack-config` v3, `flarum-tsconfig` v2).
