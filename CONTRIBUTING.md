# Contributing to Gamio

Gamio is a Laravel package for XP, levels, badges and leaderboards. A small failing test or a clearer example in the [README](README.md) is a useful contribution. Please read the [Code of Conduct](CODE_OF_CONDUCT.md).

## Report a bug

[Search existing issues](https://github.com/bnacci/gamio/issues) and include your PHP, Laravel, database and Gamio versions. Show the starting state, relevant configuration, operation and expected and actual results. For a level calculation, include the XP before and after the operation and the threshold you expected to cross.

Use fictional accounts. Keep credentials, production database dumps and personal details out of issues and pull requests. For a possible vulnerability, use **Report a vulnerability** in the [Security tab](https://github.com/bnacci/gamio/security) if available, or ask for a private contact without disclosing the details.

## Run the tests

Install PHP 8.4 or newer with PDO SQLite, Composer and Git. [Fork Gamio](https://github.com/bnacci/gamio/fork), replace `YOUR-USERNAME` below and choose a branch name for your change.

```sh
git clone https://github.com/YOUR-USERNAME/gamio.git
cd gamio
git switch -c fix/badge-threshold
composer install
vendor/bin/pest tests
```

The [Testbench setup](tests/TestCase.php) uses an in-memory SQLite database for feature tests. Run the XP tests alone with `vendor/bin/pest tests/Feature/XpSystemTest.php`. The [user fixture](tests/Fixtures/App/Models/User.php) provides a starting point for reproducing a bug without a separate Laravel application.

## Make a change

- For XP calculations, look at [LevelSystemService](src/Services/LevelSystemService.php) and the [Leveable trait](src/Traits/Leveable.php). Test values just below, at and just above a level threshold.
- For badges, check that repeating the same action has the expected effect on awards. Include a regression test in [tests/Feature](tests/Feature).
- For database changes, describe how an existing installation can upgrade while keeping earned XP and badges. Check the [migrations](database/migrations) and [configuration](config/gamio.php).
- Update the usage examples when changing the public API or configuration.

## Send a pull request

Run `composer validate` and `vendor/bin/pest tests` from the root. Push your branch to your fork and [open a pull request](https://github.com/bnacci/gamio/compare) against `main`. Link the issue if applicable, explain the change and list the tests you ran. Mention any differences between SQLite and the database where you observed the problem.

See the [MIT license](LICENSE) and [contributors](CONTRIBUTORS.md).
