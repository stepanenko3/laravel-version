# Upgrading

## To 2.0.0

- PHP 8.2+ and Laravel 12 or 13 are required.
- If you never published `config/version.yml`, the package defaults are now loaded (before, nothing was);
  the first increment or absorb writes `config/version.yml` in your application.
- Methods have return types now (`handle(): void`, `boot(): void`...): add them if you extend these classes.

## To 1.0.0
