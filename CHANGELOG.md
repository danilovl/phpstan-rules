# Changelog

## Unreleased

- `app.readonlyClass` is optional and off by default: `readonly class` forces every subclass to be readonly, so in a library it breaks user classes.
  Enable it with `parameters: danilovlRules: readonlyClass: true`.

## 0.0.1

- First release. Rules moved from `danilovl/object-dto-mapper` (`tests/Support/PHPStan/Rule`):
  `app.noArrayShape`, `app.nestedArrayFunction`, `app.callInCondition`, `app.computedArrayKey`, `app.sprintfArgument`,
  `app.newArgument`, `app.callChainArgument`, `app.singleParameterConstructor`, `app.testMethodOrder`, `app.testMethodName`.
- New rules: `app.readonlyClass`, `app.typedConstant`, `app.arrowFunction`, `app.helperStaticMethod`,
  `app.dataProviderReturnType`, `app.conditionalExpectException`.
