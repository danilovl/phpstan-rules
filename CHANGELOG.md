# Changelog

## Unreleased

- `app.noArrayShape` is optional and off by default: replacing `array{...}` with a DTO changes the public return types of a library.
  Enable it with `parameters: danilovlRules: noArrayShape: true`.

## 0.0.2

- `app.readonlyClass` is optional and off by default: `readonly class` forces every subclass to be readonly, so in a library it breaks user classes.
  Enable it with `parameters: danilovlRules: readonlyClass: true`.

## 0.0.1

- First release. Rules moved from `danilovl/object-dto-mapper` (`tests/Support/PHPStan/Rule`):
  `app.noArrayShape`, `app.nestedArrayFunction`, `app.callInCondition`, `app.computedArrayKey`, `app.sprintfArgument`,
  `app.newArgument`, `app.callChainArgument`, `app.singleParameterConstructor`, `app.testMethodOrder`, `app.testMethodName`.
- New rules: `app.readonlyClass`, `app.typedConstant`, `app.arrowFunction`, `app.helperStaticMethod`,
  `app.dataProviderReturnType`, `app.conditionalExpectException`.
