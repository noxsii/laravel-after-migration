# Changelog

All notable changes to this project will be documented in this file.

The format is based on **Keep a Changelog**, and this project adheres to **Semantic Versioning**.

## [0.2.0] - 2026-03-05
### Added
- Added Composer `keywords` to improve discoverability on Packagist.

## [0.1.0] - 2026-03-05
### Added
- Initial release.
- Run one-time “after migration” hooks triggered after successful migration execution.
- Prevent duplicate hook executions via `after_migration_runs` table (unique constraint per migration + hook).
- Configuration: `after-migration.fail_on_error`.
- Laravel auto-discovery support.
- Quality tooling: Pint, PHPStan/Larastan.
- Test suite: Pest + Orchestra Testbench.