<!-- Read [Contributing](https://github.com/bnacci/gamio/blob/main/CONTRIBUTING.md) and [Code of Conduct](https://github.com/bnacci/gamio/blob/main/CODE_OF_CONDUCT.md). Use fictional users. Remove credentials, personal data and production records. -->

## What changed and why

<!-- Link the issue if applicable (Fixes #123). Explain the problem, the change and any compatibility impact. -->

## How to verify

<!-- Give reproducible steps, expected and observed results. Include PHP, Laravel and database versions. Use fictional users and sample data. -->

## Validation

<!-- Keep relevant checks only. Mark a box after completing every item on that line. Note partial runs, failures and anything left to CI below. -->

- [ ] Reviewed the diff for unrelated files, private data and credentials.
- [ ] Added or updated regression tests for changed behaviour, or explained why tests do not apply.

### Package and tests

- [ ] Checked the package with PHP 8.4 or newer, Composer and PDO SQLite. Ran `composer validate` and installed dependencies with `composer install`.
- [ ] Ran `vendor/bin/pest tests` with the [Testbench setup](https://github.com/bnacci/gamio/blob/main/tests/TestCase.php). Included the PHP, Laravel and database versions and test summary.
- [ ] For XP or model changes, ran `vendor/bin/pest tests/Feature/XpSystemTest.php` and covered values below, at and above the threshold.
- [ ] For badges or ranking, tested repeated awards, tied scores or ordering as applicable.

### Compatibility and examples

- [ ] For migrations, verified a fresh install and upgrade on disposable data. Explained rollback and how existing XP and badges are preserved.
- [ ] For database-specific changes, compared behaviour with SQLite and described any untested engines.
- [ ] Updated configuration and README examples for public API or setup changes.

Include local results in this PR so reviewers can reproduce them even without an automated test job.

## Results and remaining gaps

<!-- Summarize local results, platforms tested, CI-only checks and any skipped steps with reasons. Include redacted evidence when useful. -->
