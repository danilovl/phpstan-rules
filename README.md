[![phpunit](https://github.com/danilovl/phpstan-rules/actions/workflows/phpunit.yml/badge.svg)](https://github.com/danilovl/phpstan-rules/actions/workflows/phpunit.yml)
[![downloads](https://img.shields.io/packagist/dt/danilovl/phpstan-rules)](https://packagist.org/packages/danilovl/phpstan-rules)
[![latest Stable Version](https://img.shields.io/packagist/v/danilovl/phpstan-rules)](https://packagist.org/packages/danilovl/phpstan-rules)
[![license](https://img.shields.io/packagist/l/danilovl/phpstan-rules)](https://packagist.org/packages/danilovl/phpstan-rules)

# PHPStan rules #

## About ##

Custom PHPStan rules shared by `danilovl/*` packages. They enforce code style that php-cs-fixer and PHPStan do not check:
no call chains or `sprintf()` as arguments, no calls with arguments in conditions, typed constants, test method order and others.

### Requirements

* PHP 8.5 or higher
* PHPStan 2.1 or higher

### 1. Installation

``` bash
composer require --dev danilovl/phpstan-rules
```

With [phpstan/extension-installer](https://github.com/phpstan/extension-installer) the rules are registered automatically.

Without it, include the extension in `phpstan.neon`:

```neon
includes:
    - vendor/danilovl/phpstan-rules/extension.neon
```

### 2. Rules

| Identifier | Checks |
|---|---|
| **Arguments** | |
| `app.sprintfArgument` | no `sprintf()` result as an argument |
| `app.concatArgument` | no string concatenation as an argument |
| `app.callChainArgument` | no long call chain as an argument |
| `app.newArgument` | no object with several arguments created inside a call |
| `app.nestedArrayFunction` | no `array_*()` as an argument of another function |
| **Conditions and keys** | |
| `app.callInCondition` | no method call with arguments in a condition |
| `app.computedArrayKey` | no computed key inside `[...]` |
| **Formatting** | |
| `app.multilineArray` | a complex array is written one item per line |
| `app.callInArray` | no multi-line call as an array item |
| `app.multilineParameters` | a long signature declares one parameter per line |
| `app.singleParameterConstructor` | a constructor with one parameter is declared on one line |
| `app.blankLineBeforeIf` | an empty line before `if` |
| `app.arrowFunction` | an arrow function is written on one line |
| **Declarations** | |
| `app.typedConstant` | class constants declare their type |
| `app.helperStaticMethod` | methods of `Helper` classes are static |
| `app.generatorReturnType` | a function with `yield` returns `Generator` |
| `app.groupUse` | a group `use` lists one name per line |
| `app.useGrouping` | names imported from one namespace are in one group `use` |
| **Tests** | |
| `app.testMethodOrder` | order of methods in a `TestCase` |
| `app.testMethodName` | a test name is at most 40 characters |
| `app.dataProviderReturnType` | a data provider is a static method returning `Generator` |
| `app.conditionalExpectException` | no `expectException*()` inside a condition |

#### 2.1 Optional rules

These rules are off by default and are enabled in `phpstan.neon` (see «4. Configuration»).

| Identifier | Parameter | Checks |
|---|---|---|
| `app.noArrayShape` | `danilovlRules.noArrayShape` | no `array{...}` in phpdoc under `/src/` |
| `app.readonlyClass` | `danilovlRules.readonlyClass` | a class with only `readonly` properties is a `readonly class` |

```neon
parameters:
    danilovlRules:
        readonlyClass: true
        noArrayShape: true
```

`app.readonlyClass` is optional because a `readonly class` can only be extended by another `readonly class`:
in a library it breaks user classes that extend a public class and add a mutable property.
Enable it in projects whose classes are not extension points, or ignore the extension points by path.

`app.noArrayShape` is optional because replacing an `array{...}` return type with a DTO changes the public API of a library.
Enable it in applications, or in a library for a new major version.

#### 2.2 Common exceptions

- Code inside attributes (`#[OA\Get(parameters: [new OA\Parameter(...)])]`) is a declaration and is not checked by any rule.
- The rules that ask to move an expression into a variable do not check code that runs only under a condition:
  the right side of `&&`, `||`, `??`, the branches of `?:`, the arms of `match` and the body of an arrow function.
  Moving it out would change the logic:

  ```php
  // $debt->isIssueTransaction() would be called on null
  if ($debt === null || !$debt->isIssueTransaction($transaction)) {
  ```

- When the right side of `&&`, `||`, `??` also calls something, the left side is not checked either,
  so the condition stays written in one place:

  ```php
  if (DateHelper::validate($start) === false || DateHelper::validate($end) === false) {
  ```

### 3. Rule details

#### 3.1 `app.sprintfArgument`

```php
// Wrong
throw new LogicException(sprintf('User "%s" not found.', $username));

// Right
$message = sprintf('User "%s" not found.', $username);

throw new LogicException($message);
```

#### 3.2 `app.concatArgument`

```php
// Wrong
return new Response('<p>' . $text . '</p>');

// Right
$html = '<p>' . $text . '</p>';

return new Response($html);
```

Allowed: SQL / DQL fragments, `$queryBuilder->addSelect('MAX(' . $name . ') AS productName')`.

#### 3.3 `app.callChainArgument`

```php
// Wrong
$this->assertSame(10, $response->getResult()->getPagination()->getLimit());

// Right
$limit = $response->getResult()->getPagination()->getLimit();
$this->assertSame(10, $limit);
```

Allowed:

- a chain of two calls on a line up to 120 characters: `$analytics->setProductCategory($orderList->getProduct()->getCategory());`;
- an argument on its own line of a multi-line call may chain up to three calls (`month: $start->diff($end)->format('%m'),`);
- Doctrine query expressions: `->andWhere($queryBuilder->expr()->andX($queryBuilder->expr()->gte(...), ...))`.

#### 3.4 `app.newArgument`

```php
// Wrong
return new JsonResponse(new ShopsResponse(start: $start, end: $end));

// Right
$response = new ShopsResponse(start: $start, end: $end);

return new JsonResponse($response);
```

Allowed: a named argument on its own line of a multi-line call may create an object from plain values:

```php
$point = new MapPoint(
    position: new MapPosition(lat: $latitude, lng: $longitude),
    infoText: $infoText
);
```

#### 3.5 `app.nestedArrayFunction`

```php
// Wrong
$values = array_values(array_unique($ids));

// Right
$unique = array_unique($ids);
$values = array_values($unique);
```

Allowed: an argument on its own line of a multi-line call.

```php
$ids = array_merge(
    array_column($first, 'id'),
    array_column($second, 'id')
);
```

#### 3.6 `app.callInCondition`

Checked in `if`, `elseif`, `while`, `do`, ternary, `foreach`, `match` and `switch`.

```php
// Wrong
if ($this->repository->find($id) !== null) {

// Right
$entity = $this->repository->find($id);
if ($entity !== null) {
```

Allowed:

- built-in functions (`is_string($x)`, `count($x)`);
- a simple call: one `->` from a variable with one plain argument (`$items->contains($item)`, `$this->has($name)`).

#### 3.7 `app.computedArrayKey`

Inside `[...]` only a variable, a constant, a literal or one `->` from a variable (`$row->id`, `$item->getId()`).

```php
// Wrong
$color = $colors[count($walletColors) % 3];

// Right
$index = count($walletColors) % 3;
$color = $colors[$index];
```

The first or last item is read with the PHP 8.5 functions:

```php
// Wrong
$last = $items[array_key_last($items)];
$last = $list[count($list) - 1];

// Right
$last = array_last($items);
```

#### 3.8 `app.multilineArray`

A single-line array is reported when it reaches one of the limits in «4.2.7 `multilineArray`»
(three or more keyed items, two or more objects, two or more nested arrays, nesting deeper than two levels).

```php
// Wrong
$row = ['id' => $id, 'name' => $name, 'categoryId' => $categoryId];

// Right
$row = [
    'id' => $id,
    'name' => $name,
    'categoryId' => $categoryId
];
```

In a multi-line array every item is on its own line. In tests a multi-line array is not written inside a call:

```php
// Wrong
$this->assertSame([
    ['id' => 1, 'name' => 'Milk'],
    ...
], $actual);

// Right
$expected = [...];
$this->assertSame($expected, $actual);
```

#### 3.9 `app.callInArray`

```php
// Wrong
$response = $this->push(['transactions' => [$this->transactionRecord(
    serverId: $serverId,
    items: $items
)]]);

// Right
$transactionRecord = $this->transactionRecord(
    serverId: $serverId,
    items: $items
);
$response = $this->push(['transactions' => [$transactionRecord]]);
```

Not checked: `new ...` (for example form constraints).

#### 3.10 `app.multilineParameters`

A signature longer than 120 characters, or one already split over several lines, declares one parameter per line.

```php
// Wrong
public function appendValue(array $payload, ContactValueKind $kind, string $value, ?string $label, bool $primary): array

// Right
public function appendValue(
    array $payload,
    ContactValueKind $kind,
    string $value,
    ?string $label,
    bool $primary
): array {
```

Not checked: a single parameter (it is never moved to its own line) and a closure with `use`.

#### 3.11 `app.singleParameterConstructor`

```php
// Wrong
public function __construct(
    private Foo $foo
) {}

// Right
public function __construct(private Foo $foo) {}
```

With an attribute, the attribute and the parameter are each on their own line:

```php
public function __construct(
    #[Autowire(service: 'cache.app')]
    private CacheItemPoolInterface $cache
) {}
```

#### 3.12 `app.blankLineBeforeIf`

An empty line before `if`, unless it is the first statement of a block or its condition uses the variable assigned on the line above.

```php
// Wrong
$this->load($id);
if ($id === null) {

// Right
$category = $this->find($id);
if ($category === null) {
```

#### 3.13 `app.arrowFunction`

A one-line arrow function is fine, also with a call chain: `static fn (Analytics $entry): ?int => $entry->getProduct()?->getId()`.

```php
// Wrong
$callback = static fn (mixed $item): bool => is_object($item) &&
    method_exists($item, 'getId') &&
    $item->getId() === $target->getId();

// Right
$callback = static function (mixed $item) use ($target): bool {
    return is_object($item) && method_exists($item, 'getId') && $item->getId() === $target->getId();
};
```

Allowed on several lines: `fn (...) => match (...) { ... }` and `fn (...): array => [ ... ]`.

#### 3.14 `app.typedConstant`

```php
// Wrong
private const LIMIT = 15;

// Right
private const int LIMIT = 15;
```

#### 3.15 `app.generatorReturnType`

```php
// Wrong
public function rows(): iterable
{
    yield from $this->read();
}

// Right
public function rows(): Generator
{
    yield from $this->read();
}
```

A data provider is checked by `app.dataProviderReturnType` instead.
A method with `#[Override]` or one that overrides a parent or interface method keeps the parent's type (`configureFields(): iterable` in EasyAdmin).

#### 3.16 `app.groupUse`

```php
// Wrong
use App\Model\Claude\{ClaudeImageSearchResponse, ClaudeImageSearchResult};
use App\Model\Claude\{
    ClaudeImageSearchResponse,
    ClaudeImageSearchResult};

// Right
use App\Model\Claude\{
    ClaudeImageSearchResponse,
    ClaudeImageSearchResult
};
```

`{` ends the first line, every name is on its own line, `};` is on its own line. A group on one line can be allowed with `allowSingleLine`.

#### 3.17 `app.useGrouping`

```php
// Wrong
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\QueryBuilder;

// Right
use Doctrine\ORM\{
    EntityManager,
    QueryBuilder
};
```

Only names of the same namespace are grouped: `use App\Model;` and `use App\Model\First;` stay separate,
a group by a common parent (`use App\{Model\First, Service\Second};`) is not required. Global names (`use DateTimeImmutable;`) are not grouped.

#### 3.18 `app.helperStaticMethod`

Classes in a `Helper` namespace under `/src/` have only static methods; a class with dependencies belongs to `Service`.

#### 3.19 `app.testMethodOrder`

Order in a `TestCase`: properties, `setUp`/`tearDown`, tests, data providers, private and protected helpers.

#### 3.20 `app.testMethodName`

At most 40 characters including `test`: `testSameProductSplitByAmount`, not `testPaymentsWithSameProductAreSplitByExactAmount`.

#### 3.21 `app.dataProviderReturnType`

```php
// Wrong
public function provideCases(): iterable

// Right
public static function provideCases(): Generator
```

#### 3.22 `app.conditionalExpectException`

```php
// Wrong
if ($fails) {
    $this->expectException(LogicException::class);
}

// Right: one test for the success case, one for the failure case
```

#### 3.23 `app.noArrayShape` (optional)

```php
// Wrong
/**
 * @return array{created: int, updated: int}
 */
public function import(string $content): array

// Right
public function import(string $content): ImportResult
```

Allowed: a method that overrides a parent or interface method keeps its `array`
(`buildForm(FormBuilderInterface $builder, array $options)`).

#### 3.24 `app.readonlyClass` (optional)

```php
// Wrong
final class ContactWriter
{
    public function __construct(private readonly ContactRepository $repository) {}
}

// Right
final readonly class ContactWriter
{
    public function __construct(private ContactRepository $repository) {}
}
```


### 4. Configuration

All settings live under `parameters.danilovlRules` in `phpstan.neon`. Only the keys you change are needed; the rest keep their defaults.

- A rule **without settings** is a boolean: `sprintfArgument: false`.
- A rule **with settings** is a structure with `enabled` and its settings: `multilineArray: { enabled: false }`.

```neon
parameters:
    danilovlRules:
        sprintfArgument: false   # switch a rule off
        multilineArray:
            enabled: false       # switch a rule with settings off
        testMethodName:
            maxLength: 50        # change one setting, the rule stays on
```

#### 4.1 Rules without settings

| Key | Default |
|---|---|
| `sprintfArgument` | `true` |
| `callInArray` | `true` |
| `singleParameterConstructor` | `true` |
| `arrowFunction` | `true` |
| `typedConstant` | `true` |
| `generatorReturnType` | `true` |
| `useGrouping` | `true` |
| `testMethodOrder` | `true` |
| `dataProviderReturnType` | `true` |
| `conditionalExpectException` | `true` |
| `readonlyClass` | `false` (optional) |
| `noArrayShape` | `false` (optional) |

#### 4.2 Rules with settings

##### 4.2.1 `concatArgument`

```neon
concatArgument:
    enabled: true
    allowSql: true
```

| Setting | Default | Meaning |
|---|---|---|
| `allowSql` | `true` | SQL / DQL fragments may be concatenated in place |

```php
// allowSql: true (default) — a fragment with an SQL / DQL keyword (SELECT, FROM, WHERE, AND, LIKE, ...) is concatenated in place
$queryBuilder->andWhere('product.name LIKE ' . $placeholder);
$connection->executeQuery('SELECT * FROM ' . $table);

// reported with both values: not SQL
$this->redirect('/products/' . $id);

// allowSql: false — the SQL fragment is reported too
$queryBuilder->andWhere('product.name LIKE ' . $placeholder);
```

##### 4.2.2 `callChainArgument`

```neon
callChainArgument:
    enabled: true
    ownLineCalls: 3
    queryExpressionMethods:
        - expr
    inlineCalls: 2
    inlineLineLength: 120
```

| Setting | Default | Meaning |
|---|---|---|
| `ownLineCalls` | `3` | chain length allowed for an argument on its own line |
| `queryExpressionMethods` | `[expr]` | a chain with one of these methods is not checked |
| `inlineCalls` | `2` | a chain of up to this many calls may stay in place: `$analytics->setCategory($orderList->getProduct()->getCategory())`; `1` — every chain is reported |
| `inlineLineLength` | `120` | ... when its line is not longer than this; `0` — no line length limit |

```php
// ownLineCalls: 3 — a chain of up to 3 calls as an argument on its own line of a multi-line call
$this->render(
    template: 'product/show.html.twig',
    currency: $order->getCheque()->getCurrency()->getCode()
);

// queryExpressionMethods: [expr] — a chain with ->expr() is a Doctrine query expression and is not checked
$queryBuilder->andWhere($queryBuilder->expr()->andX($queryBuilder->expr()->gte('a.date', ':from')));

// inlineCalls: 2 — two calls stay in place
$analytics->setProductCategory($orderList->getProduct()->getCategory());
// reported: three calls
$analytics->setCurrencyCode($orderList->getCheque()->getCurrency()->getCode());

// inlineLineLength: 120 — the two calls are reported when the line is longer than 120 characters; 0 — any length
```

##### 4.2.3 `newArgument`

```neon
newArgument:
    enabled: true
    allowNamedOnOwnLine: true
```

| Setting | Default | Meaning |
|---|---|---|
| `allowNamedOnOwnLine` | `true` | `name: new Foo($a, $b)` on its own line is allowed |

```php
// allowNamedOnOwnLine: true (default) — a named argument on its own line may create the object in place
$this->render(
    template: 'map.html.twig',
    position: new Position($latitude, $longitude)
);

// reported with both values
$this->render('map.html.twig', new Position($latitude, $longitude));

// allowNamedOnOwnLine: false — the named argument is reported too
```

##### 4.2.4 `nestedArrayFunction`

```neon
nestedArrayFunction:
    enabled: true
    allowOnOwnLine: true
```

| Setting | Default | Meaning |
|---|---|---|
| `allowOnOwnLine` | `true` | `array_*()` as an argument on its own line is allowed |

```php
// allowOnOwnLine: true (default) — array_*() as an argument of a function on its own line of a multi-line call
$text = implode(
    ', ',
    array_unique($tags)
);

// reported with both values
$text = implode(', ', array_unique($tags));
$ids = array_values(array_unique($ids));

// allowOnOwnLine: false — the argument on its own line is reported too
```

##### 4.2.5 `callInCondition`

```neon
callInCondition:
    enabled: true
    allowSimpleCall: true
```

| Setting | Default | Meaning |
|---|---|---|
| `allowSimpleCall` | `true` | `$items->contains($item)` may stay in a condition |

```php
// allowSimpleCall: true (default) — a call on a variable with one simple argument stays in the condition
if ($items->contains($item)) {

// reported with both values
if ($this->repository->findOneBy(['name' => $name]) !== null) {

// allowSimpleCall: false — $items->contains($item) is reported too
```

##### 4.2.6 `computedArrayKey`

```neon
computedArrayKey:
    enabled: true
    allowSingleAccess: true
    suggestArrayEndFunctions: true
    allowIndexOffset: true
```

| Setting | Default | Meaning |
|---|---|---|
| `allowSingleAccess` | `true` | `$row->id`, `$item->getId()` are simple keys |
| `suggestArrayEndFunctions` | `true` | `$items[array_key_last($items)]` is reported with `array_last()` / `array_first()` |
| `allowIndexOffset` | `true` | `$items[$index + 1]`, `$items[$i - 1]` are simple keys |

```php
// allowSingleAccess: true (default) — one -> from a variable is a simple key
$prices[$product->getId()] = $price;
$rows[$row->id] = $row;

// suggestArrayEndFunctions: true (default)
$last = $moneys[array_key_last($moneys)];   // reported: use array_last($moneys)
$first = $moneys[array_key_first($moneys)]; // reported: use array_first($moneys)

// allowIndexOffset: true (default) — a variable plus or minus a number is a simple key
$next = $records[$index + 1] ?? null;

// reported with all values
$color = $colors[count($items) % 3];
```

##### 4.2.7 `multilineArray`

```neon
multilineArray:
    enabled: true
    keyedItems: 3
    objects: 2
    nestedArrays: 2
    depth: 2
    lineLength: 120
    testPaths:
        - /tests/
    constants:
        keyedItems: 3
        objects: 2
        nestedArrays: 2
        depth: 2
    tests:
        keyedItems: 5
        objects: 3
        nestedArrays: 3
        depth: 3
        sharedLine: false
        checkYield: false
        arrayArgument: true
```

An array may stay on one line until it reaches one of the limits.
Files whose path contains one of `testPaths` use the `tests` limits;
an array in the value of a constant (`private const array MAP = [...]`) outside tests uses the `constants` limits.

| Limit | Code | `constants` | `tests` | Reported from |
|---|---|---|---|---|
| `keyedItems` | `3` | `3` | `5` | items, at least one with a key |
| `objects` | `2` | `2` | `3` | `new` items with arguments |
| `nestedArrays` | `2` | `2` | `3` | non-empty nested arrays |
| `depth` | `2` | `2` | `3` | levels of nesting (more than) |

| Setting | Default | Meaning |
|---|---|---|
| `lineLength` | `120` | `new Foo` without arguments and enumerations are allowed on one line up to this length; `0` — no line length limit |
| `testPaths` | `[/tests/]` | paths that use the `tests` limits |
| `tests.sharedLine` | `false` | `true`: items of a multi-line array must not share a line in tests (`'--file', $path`) |
| `tests.checkYield` | `false` | `true`: arrays after `yield` (data provider cases) are checked |
| `tests.arrayArgument` | `true` | a multi-line array is assigned to a variable before passing it, except a named argument on its own line (`items: [...]`) |

```php
// keyedItems: 3 — reported from three items with a key
$row = ['id' => $id, 'name' => $name];                      // allowed
$row = ['id' => $id, 'name' => $name, 'price' => $price];   // reported

// objects: 2 — reported from two objects created with arguments
$points = [new Point(1, 2)];                                 // allowed
$points = [new Point(1, 2), new Point(3, 4)];                // reported

// nestedArrays: 2 — reported from two non-empty nested arrays
$data = ['ids' => [1, 2]];                                   // allowed
$data = [[1, 2], [3, 4]];                                    // reported

// depth: 2 — reported from more than two levels of nesting
$data = ['a' => ['b' => 1]];                                 // allowed
$data = ['a' => ['b' => ['c' => 1]]];                        // reported

// lineLength: 120 — new without arguments and enumerations are allowed up to this length
$handlers = [new FirstHandler, new SecondHandler];          // allowed on a short line
$steps = [
    60 => 1, 360 => 5,
    1_440 => 15, 10_080 => 60
];                                                           // an enumeration may share lines

// testPaths: [/tests/] — files whose path contains /tests/ use the tests limits

// tests.sharedLine: false — in tests items of a multi-line array may share a line
$command = [
    'go',
    '--file', $path
];

// tests.checkYield: false — data provider cases are not checked
yield 'case' => [['id' => 1, 'name' => 'a', 'price' => 10], true];

// tests.arrayArgument: true — a multi-line array is assigned to a variable before passing it
$expected = [
    'id' => 1,
    'name' => 'a'
];
$this->assertSame($expected, $result);
// allowed: a named argument on its own line
$this->submitForm(
    url: '/products/new',
    values: [
        'product[name]' => 'Milk'
    ]
);
```

- An enumeration (every key and value is a string or a number) may keep several items on a line up to `lineLength`.
- In tests a short tuple of literals is not a nested array: `[['2025-03-01', 2_500], ['2025-03-02', 1_500]]` stays on one line.
- `constants.keyedItems: 4` keeps a short table like `[3 => 180, 6 => -90, 8 => 90]` on one line.
- The strictest check (any nested array or object with arguments): `objects: 1`, `nestedArrays: 1`, `depth: 1`.

##### 4.2.8 `multilineParameters`

```neon
multilineParameters:
    enabled: true
    lineLength: 120
    parameters: 0
```

| Setting | Default | Meaning |
|---|---|---|
| `lineLength` | `120` | a longer signature line is split, one parameter per line; `0` — no line length limit |
| `parameters` | `0` | split from this many parameters; `0` — no limit |

```php
// lineLength: 120 — a signature line longer than 120 characters is split, one parameter per line
public function modifyQueryBuilder(QueryBuilder $queryBuilder, ?CurrencyParameterObject $parameterObject = null): void

public function modifyQueryBuilder(
    QueryBuilder $queryBuilder,
    ?CurrencyParameterObject $parameterObject = null
): void

// lineLength: 0 — a long line is not split; an already split signature is still written one parameter per line

// parameters: 0 — no limit; parameters: 3 — three or more parameters are split even on a short line
public function find(int $id, string $name, bool $isActive): void   // reported with parameters: 3
```

##### 4.2.9 `blankLineBeforeIf`

```neon
blankLineBeforeIf:
    enabled: true
    strict: false
```

| Setting | Default | Meaning |
|---|---|---|
| `strict` | `false` | `true`: without an empty line the `if` may use only the variable assigned right above |

```php
// strict: false (default) — no empty line is needed when the condition uses the variable assigned right above
$user = $this->find($id);
if ($user === null && $isRequired) {

// reported with both values: the condition does not use $total
$total = $this->sum($items);
if ($isRequired) {

// strict: true — the condition may use only that variable: the first example is reported, this one is allowed
$user = $this->find($id);
if ($user === null) {
```

##### 4.2.10 `groupUse`

```neon
groupUse:
    enabled: true
    allowSingleLine: false
```

| Setting | Default | Meaning |
|---|---|---|
| `allowSingleLine` | `false` | a group on one line (`use App\Model\{First, Second};`) is allowed |

```php
// allowSingleLine: false (default) — reported
use App\Model\{First, Second};

// allowSingleLine: true — allowed; a split group is still written one name per line
use App\Model\{First, Second};

use App\Model\{
    First,
    Second
};
```

##### 4.2.11 `helperStaticMethod`

```neon
helperStaticMethod:
    enabled: true
    namespace: Helper
    sourceDirectory: /src/
```

| Setting | Default | Meaning |
|---|---|---|
| `namespace` | `Helper` | namespace segment of helper classes |
| `sourceDirectory` | `/src/` | only files under this path are checked |

```php
// namespace: Helper, sourceDirectory: /src/ — src/Helper/DateHelper.php
namespace App\Helper;

class DateHelper
{
    public static function format(DateTimeInterface $date): string {} // allowed
    public function today(): string {}                                // reported: not static
}

// namespace: Utility — the check applies to App\Utility\... instead
// sourceDirectory: /lib/ — only files under /lib/ are checked
```

##### 4.2.12 `testMethodName`

```neon
testMethodName:
    enabled: true
    maxLength: 40
```

| Setting | Default | Meaning |
|---|---|---|
| `maxLength` | `40` | maximum test name length including `test` |

```php
// maxLength: 40 — the name with "test" is at most 40 characters
public function testCreatesBudgetPlan(): void {}                                // allowed
public function testOwnerIssuesDebtAndRepaysItThroughFormsCorrectly(): void {} // reported

// maxLength: 60 — the second name is allowed
```

#### 4.3 No line length limit

The package checks lines against 120 characters (the PSR-12 soft limit). A project without a line length limit sets `lineLength: 0`:
long lines are then neither split nor counted, only the other limits are checked.

```neon
parameters:
    danilovlRules:
        multilineArray:
            lineLength: 0
        multilineParameters:
            lineLength: 0
```

#### 4.4 Ignore a rule for some paths

Instead of switching a rule off, its errors can be ignored by identifier:

```neon
parameters:
    ignoreErrors:
        -
            identifier: app.testMethodName
            path: tests/Legacy/*
```

<details>
<summary>All keys with their defaults</summary>

```neon
parameters:
    danilovlRules:
        # Arguments
        sprintfArgument: true
        concatArgument:
            enabled: true
            allowSql: true
        callChainArgument:
            enabled: true
            ownLineCalls: 3
            queryExpressionMethods:
                - expr
            inlineCalls: 2
            inlineLineLength: 120
        newArgument:
            enabled: true
            allowNamedOnOwnLine: true
        nestedArrayFunction:
            enabled: true
            allowOnOwnLine: true

        # Conditions and keys
        callInCondition:
            enabled: true
            allowSimpleCall: true
        computedArrayKey:
            enabled: true
            allowSingleAccess: true
            suggestArrayEndFunctions: true
            allowIndexOffset: true

        # Formatting
        multilineArray:
            enabled: true
            keyedItems: 3
            objects: 2
            nestedArrays: 2
            depth: 2
            lineLength: 120
            testPaths:
                - /tests/
            constants:
                keyedItems: 3
                objects: 2
                nestedArrays: 2
                depth: 2
            tests:
                keyedItems: 5
                objects: 3
                nestedArrays: 3
                depth: 3
                sharedLine: false
                checkYield: false
                arrayArgument: true
        callInArray: true
        multilineParameters:
            enabled: true
            lineLength: 120
            parameters: 0
        singleParameterConstructor: true
        blankLineBeforeIf:
            enabled: true
            strict: false
        arrowFunction: true

        # Declarations
        typedConstant: true
        generatorReturnType: true
        useGrouping: true
        groupUse:
            enabled: true
            allowSingleLine: false
        helperStaticMethod:
            enabled: true
            namespace: Helper
            sourceDirectory: /src/

        # Tests
        testMethodOrder: true
        testMethodName:
            enabled: true
            maxLength: 40
        dataProviderReturnType: true
        conditionalExpectException: true

        # Optional
        readonlyClass: false
        noArrayShape: false
```

</details>

### 5. Development

```bash
composer tests
composer phpstan
composer cs-fixer-check
```

## License

The PHPStan rules are open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
