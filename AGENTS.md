# AGENTS.md

## Project

`danilovl/phpstan-rules` is a PHPStan extension (`type: phpstan-extension`) with custom rules shared by `danilovl/*` packages.
`extension.neon` registers the rules (optional ones behind a `danilovlRules.*` parameter, off by default); `phpstan/extension-installer` includes it automatically through `extra.phpstan.includes` in `composer.json`.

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
extension.neon          registers the rules, optional rules via parameters + conditionalTags (keep it in sync with src/Rule)
tests/
  Suite/Rule/           RuleTestCase test per rule (<Rule>Test.php)
  Suite/                ExtensionConfig*Test: which rules extension.neon registers (default and with optional rules on)
  Support/Config/       optional-rules-enabled.neon, used by ExtensionConfigEnabledTest
  Support/Fixture/      code analysed by the rule tests, excluded from `composer phpstan`
    src/                fixtures that must live under a /src/ path (app.noArrayShape, app.helperStaticMethod)
```

## Rules

| Identifier | Class | Enabled |
|---|---|---|
| `app.noArrayShape` | `NoArrayShapeRule` | optional: `danilovlRules.noArrayShape` |
| `app.nestedArrayFunction` | `NoNestedArrayFunctionRule` | always |
| `app.callInCondition` | `NoCallWithArgumentsInConditionRule` | always |
| `app.computedArrayKey` | `NoComputedArrayKeyRule` | always |
| `app.sprintfArgument` | `NoSprintfArgumentRule` | always |
| `app.newArgument` | `NoMultiArgumentNewArgumentRule` | always |
| `app.callChainArgument` | `NoCallChainArgumentRule` | always |
| `app.singleParameterConstructor` | `SingleParameterConstructorRule` | always |
| `app.testMethodOrder` | `TestCaseMethodOrderRule` | always |
| `app.testMethodName` | `TestMethodNameLengthRule` | always |
| `app.readonlyClass` | `ReadonlyClassRule` | optional: `danilovlRules.readonlyClass` |
| `app.typedConstant` | `TypedConstantRule` | always |
| `app.arrowFunction` | `ShortArrowFunctionRule` | always |
| `app.helperStaticMethod` | `HelperStaticMethodRule` | always |
| `app.dataProviderReturnType` | `DataProviderReturnTypeRule` | always |
| `app.conditionalExpectException` | `ConditionalExpectExceptionRule` | always |

- Optional rules: a rule whose fix can break code of the projects that use it (BC-breaking for libraries) is off by default.
  It is registered in `extension.neon` as a service with `conditionalTags` (`phpstan.rules.rule: %danilovlRules.<name>%`), the parameter is declared in `parameters` (default `false`) and `parametersSchema`.
  It stays off in the package's own `phpstan.neon` too; only the ExtensionConfig tests switch it on.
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
  - a line in `extension.neon` (or, for an optional rule, a service + `conditionalTags` + parameter, and a case in the ExtensionConfig tests)
  - a test in `tests/Suite/Rule/`
  - a fixture in `tests/Support/Fixture/` (one class per file, lines expected to fail are marked with `// error`)
  - a row in the README table (optional rules in the "Optional rules" table)
- A rule test lists the exact lines and messages (`$this->analyse($files, [[MESSAGE, 13], ...])`), and also checks that valid code in the fixture is not reported.
- Test name: max 40 characters including `test`; data provider name `provide<Test>Cases`; assertions via `$this->`.
- A test that catches a found bug is never weakened to match the current behaviour: fix the rule.
- Run the checks once at the end of a task: `composer tests`, `composer phpstan`, `composer cs-fixer-check`.
