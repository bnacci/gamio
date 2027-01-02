# Gamio changelog

[English](CHANGELOG.md) · [Português (Brasil)](CHANGELOG.pt-BR.md) · [Español](CHANGELOG.es.md) · [日本語](CHANGELOG.ja.md)

## [Unreleased](https://github.com/bnacci/gamio/compare/v1.0.0...main)

Changes since v1.0.0 cover tests, CI and contribution guides. The package API and database schema are unchanged.

### Tests and CI

- Added tests for XP awards just below, at and just above the level 2 threshold. The tests reload the user to verify the saved level, remaining XP and lifetime XP.
- Added tests for gaining multiple levels in one award, preserving the balance of ineligible users and handling excess XP at the level cap.
- CI runs Pest with SQLite on PHP 8.4 and 8.5, validates Composer metadata and checks PHP syntax. PHPUnit now defines the unit and feature test suites and fails if no tests are found.
- Added `actionlint` checks for GitHub Actions workflows and a repository ruleset definition for `main`.

### Community

- Added a contribution guide, a code of conduct, contributor credits, issue forms and a pull request checklist.

## [1.0.0](https://github.com/bnacci/gamio/releases/tag/v1.0.0) - 2025-09-29

### Added

- Introduced the `Leveable` trait for Laravel models. Applications can award XP, track level progress, manage eligibility and coins, and reset progress.
- Added player ranks, a leaderboard and level-based badges. Use `php artisan gamio:badge` to create a badge.
- Included configuration, database migrations and views that can be published with `php artisan vendor:publish`.
