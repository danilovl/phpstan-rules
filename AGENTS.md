# AGENTS.md

## Project

`danilovl/phpstan-rules` is a PHPStan extension (`type: phpstan-extension`) with custom rules shared by `danilovl/*` packages.
`extension.neon` registers every rule; `phpstan/extension-installer` includes it automatically through `extra.phpstan.includes` in `composer.json`.

Requirements: PHP 8.5+, `phpstan/phpstan` 2.1+.

## Commands

```bash
composer tests            # vendor/bin/phpunit tests/Suite
composer phpstan          # level 9, the package is checked with its own rules
composer cs-fixer         # fix code style
composer cs-fixer-check   # dry run (used in CI)
```

Docker: `docker-compose up -d`, then run the commands in the `php` service (`docker-compose exec php composer tests`).

## Structure

```
src/
  Helper/               static helpers shared by rules (CallChainHelper)
  Rule/                 one class per rule, `final`, implements PHPStan\Rules\Rule
extension.neon          registers the rules (keep it in sync with src/Rule)
tests/
  Suite/Rule/           RuleTestCase test per rule (<Rule>Test.php)
  Support/Fixture/      code analysed by the rule tests, excluded from `composer phpstan`
    src/                fixtures that must live under a /src/ path (app.noArrayShape, app.helperStaticMethod)
```

## Rules

| Identifier | Class |
|---|---|
| `app.noArrayShape` | `NoArrayShapeRule` |
| `app.nestedArrayFunction` | `NoNestedArrayFunctionRule` |
| `app.callInCondition` | `NoCallWithArgumentsInConditionRule` |
| `app.computedArrayKey` | `NoComputedArrayKeyRule` |
| `app.sprintfArgument` | `NoSprintfArgumentRule` |
| `app.newArgument` | `NoMultiArgumentNewArgumentRule` |
| `app.callChainArgument` | `NoCallChainArgumentRule` |
| `app.singleParameterConstructor` | `SingleParameterConstructorRule` |
| `app.testMethodOrder` | `TestCaseMethodOrderRule` |
| `app.testMethodName` | `TestMethodNameLengthRule` |
| `app.readonlyClass` | `ReadonlyClassRule` |
| `app.typedConstant` | `TypedConstantRule` |
| `app.arrowFunction` | `ShortArrowFunctionRule` |
| `app.helperStaticMethod` | `HelperStaticMethodRule` |
| `app.dataProviderReturnType` | `DataProviderReturnTypeRule` |
| `app.conditionalExpectException` | `ConditionalExpectExceptionRule` |

- Every error has an `app.*` identifier (`RuleErrorBuilder::...->identifier()`), so projects can ignore one rule by identifier.
- Identifiers and messages are public API: renaming one breaks `ignoreErrors` in the projects that use the package. Rename them only on purpose and note it in CHANGELOG.md.
- PHPStan virtual nodes repeat the real node (doc comments, statements): skip `PHPStan\Node\VirtualNode` where it would report twice.

## Code style

- PHP 8.5+. Every file starts with `<?php declare(strict_types=1);` on one line.
- Strict types for all properties, parameters and return types; typed constants (`private const int MAX_LENGTH = 40;`).
- Rule classes are `final`; group imports from one namespace (`use PHPStan\Rules\{Rule, RuleErrorBuilder};`).
- `new` without empty parentheses.
- The package follows its own rules: `composer phpstan` includes `extension.neon`.
- PSR-12 and `.php-cs-fixer.dist.php`.
- PHPStan level 9. Fix errors in code. Never add baseline entries or `ignoreErrors` without explicit user confirmation.

## Tests

- A new rule gets:
  - the class in `src/Rule/`
  - a line in `extension.neon`
  - a test in `tests/Suite/Rule/`
  - a fixture in `tests/Support/Fixture/` (one class per file, lines expected to fail are marked with `// error`)
  - a row in the README table
- A rule test lists the exact lines and messages (`$this->analyse($files, [[MESSAGE, 13], ...])`), and also checks that valid code in the fixture is not reported.
- Test name: max 40 characters including `test`; data provider name `provide<Test>Cases`; assertions via `$this->`.
- A test that catches a found bug is never weakened to match the current behaviour: fix the rule.
- Run the checks once at the end of a task: `composer tests`, `composer phpstan`, `composer cs-fixer-check`.
