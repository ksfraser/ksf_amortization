# ksf_Amortization

Standalone amortization and loan register business logic — domain models, DTOs,
services, and calculators. Framework-agnostic (no FrontAccounting dependency).

Published as `ksfraser/ksf-amortization`. Consumed by the FA adapter module
`ksfraser/ksf-fa-amortization`.

## Structure

| Path | Purpose |
|------|---------|
| `src/Ksfraser/Amortization/Dto/` | Immutable value objects (`LoanDto`, `ScheduleEntryDto`) |
| `src/Ksfraser/Amortization/Calculator/` | `PaymentCalculator`, `ScheduleCalculator` (PMT formula) |
| `src/Ksfraser/Amortization/Service/` | `AmortizationService` (originate, list, view) + `GlPosterInterface` |
| `src/Ksfraser/Amortization/Repository/` | `LoanRepositoryInterface` |
| `src/Ksfraser/Amortization/Exception/` | Domain exceptions |
| `tests/Unit/` | PHPUnit suite |
| `ProjectDcs/` | BABOK/PMBOK work products (BR/FR/UC/UT) |

## Requirements

- PHP 7.3+ (targets 7.4 in container)
- `ksfraser/exceptions` ^1.3

## Install

```bash
composer install --no-dev
```

## Test

```bash
composer test
# or: vendor/bin/phpunit --configuration phpunit.xml
```

## Conventions

- PHP 7.3 compatible: no union types, no `match()`, no typed properties,
  no `readonly`.
- `declare(strict_types=1);` in every file.
- DocBlocks require `@param`, `@return`, `@throws`, `@since`.
- Table naming (in the FA adapter): `0_ksf_amortization_<noun>`, never
  `0_fa_*`.
- PSR-4 autoload: `Ksfraser\Amortization\` → `src/Ksfraser/Amortization/`.

## Versioning

SemVer `MAJOR.MINOR.PATCH`. Tag releases:
```
git tag -a v1.0.0 -m "Initial release"
git push origin v1.0.0
```
