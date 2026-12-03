<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\MultilineArrayRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<MultilineArrayRule>
 */
final class MultilineArrayRuleTest extends RuleTestCase
{
    private const string MESSAGE = 'Write a complex array on several lines, one item per line: three or more keyed items, two or more objects, two or more nested arrays or deep nesting.';

    private const string SHARED_LINE_MESSAGE = 'Write each item of a multi-line array on its own line.';

    private const string ARGUMENT_MESSAGE = 'Assign a multi-line array to a variable before passing it as an argument.';

    private const string FIXTURE_DIRECTORY = __DIR__ . '/../../Support/Fixture/';

    private const array NO_TEST_PATHS = ['/no-test-path/'];

    private ?MultilineArrayRule $rule = null;

    public function testReportsViolations(): void
    {
        $this->rule = new MultilineArrayRule(testPaths: self::NO_TEST_PATHS);
        $expectedErrors = [
            [self::MESSAGE, 16],
            [self::MESSAGE, 22],
            [self::MESSAGE, 24],
            [self::SHARED_LINE_MESSAGE, 28],
            [self::MESSAGE, 38],
            [self::MESSAGE, 39],
            [self::MESSAGE, 40]
        ];

        $this->analyse([self::FIXTURE_DIRECTORY . 'MultilineArrayFixture.php'], $expectedErrors);
    }

    public function testStrictLimits(): void
    {
        $this->rule = new MultilineArrayRule(
            objects: 1,
            nestedArrays: 1,
            depth: 1,
            testPaths: self::NO_TEST_PATHS
        );
        $expectedErrors = [
            [self::MESSAGE, 16],
            [self::MESSAGE, 17],
            [self::MESSAGE, 18],
            [self::MESSAGE, 19],
            [self::MESSAGE, 20],
            [self::MESSAGE, 22],
            [self::MESSAGE, 24],
            [self::MESSAGE, 24],
            [self::SHARED_LINE_MESSAGE, 28],
            [self::MESSAGE, 38],
            [self::MESSAGE, 39],
            [self::MESSAGE, 40]
        ];

        $this->analyse([self::FIXTURE_DIRECTORY . 'MultilineArrayFixture.php'], $expectedErrors);
    }

    public function testShortEnumerationsShareLine(): void
    {
        $this->rule = new MultilineArrayRule(testPaths: self::NO_TEST_PATHS);
        $expectedErrors = [
            [self::SHARED_LINE_MESSAGE, 23],
            [self::SHARED_LINE_MESSAGE, 23],
            [self::SHARED_LINE_MESSAGE, 23],
            [self::SHARED_LINE_MESSAGE, 34]
        ];

        $this->analyse([self::FIXTURE_DIRECTORY . 'MultilineArrayEnumerationFixture.php'], $expectedErrors);
    }

    public function testLineLengthOff(): void
    {
        $this->rule = new MultilineArrayRule(lineLength: 0, testPaths: self::NO_TEST_PATHS);
        $expectedErrors = [
            [self::SHARED_LINE_MESSAGE, 34]
        ];

        $this->analyse([self::FIXTURE_DIRECTORY . 'MultilineArrayEnumerationFixture.php'], $expectedErrors);
    }

    public function testTestFilesHaveLooserLimits(): void
    {
        $this->rule = new MultilineArrayRule(testPaths: ['/Fixture/']);
        $expectedErrors = [
            [self::MESSAGE, 15],
            [self::MESSAGE, 17],
            [self::MESSAGE, 32],
            [self::MESSAGE, 33]
        ];

        $this->analyse([self::FIXTURE_DIRECTORY . 'MultilineArrayTestLimitFixture.php'], $expectedErrors);
    }

    public function testYieldArrayCheckedWhenEnabled(): void
    {
        $this->rule = new MultilineArrayRule(testCheckYield: true, testPaths: ['/Fixture/']);
        $expectedErrors = [
            [self::MESSAGE, 15],
            [self::MESSAGE, 17],
            [self::MESSAGE, 30],
            [self::MESSAGE, 31],
            [self::MESSAGE, 32],
            [self::MESSAGE, 33]
        ];

        $this->analyse([self::FIXTURE_DIRECTORY . 'MultilineArrayTestLimitFixture.php'], $expectedErrors);
    }

    public function testLiteralTuplesInTests(): void
    {
        $this->rule = new MultilineArrayRule(testPaths: ['/Fixture/']);
        $expectedErrors = [
            [self::MESSAGE, 16],
            [self::MESSAGE, 17],
            [self::MESSAGE, 18]
        ];

        $this->analyse([self::FIXTURE_DIRECTORY . 'MultilineArrayTupleFixture.php'], $expectedErrors);
    }

    public function testLiteralTuplesOutsideTests(): void
    {
        $this->rule = new MultilineArrayRule(testPaths: self::NO_TEST_PATHS);
        $expectedErrors = [
            [self::MESSAGE, 14],
            [self::MESSAGE, 15],
            [self::MESSAGE, 16],
            [self::MESSAGE, 17],
            [self::MESSAGE, 18]
        ];

        $this->analyse([self::FIXTURE_DIRECTORY . 'MultilineArrayTupleFixture.php'], $expectedErrors);
    }

    public function testConstantsUseDefaultLimits(): void
    {
        $this->rule = new MultilineArrayRule(testPaths: self::NO_TEST_PATHS);
        $expectedErrors = [
            [self::MESSAGE, 7],
            [self::MESSAGE, 16]
        ];

        $this->analyse([self::FIXTURE_DIRECTORY . 'MultilineArrayConstantFixture.php'], $expectedErrors);
    }

    public function testConstantLimitsConfigured(): void
    {
        $this->rule = new MultilineArrayRule(testPaths: self::NO_TEST_PATHS, constantKeyedItems: 4);
        $expectedErrors = [
            [self::MESSAGE, 16]
        ];

        $this->analyse([self::FIXTURE_DIRECTORY . 'MultilineArrayConstantFixture.php'], $expectedErrors);
    }

    public function testStricterConstantLimits(): void
    {
        $this->rule = new MultilineArrayRule(testPaths: self::NO_TEST_PATHS, constantKeyedItems: 2);
        $expectedErrors = [
            [self::MESSAGE, 7],
            [self::MESSAGE, 9],
            [self::MESSAGE, 16]
        ];

        $this->analyse([self::FIXTURE_DIRECTORY . 'MultilineArrayConstantFixture.php'], $expectedErrors);
    }

    public function testArrayArgumentInTests(): void
    {
        $this->rule = new MultilineArrayRule(testPaths: ['/Fixture/']);
        $expectedErrors = [
            [self::ARGUMENT_MESSAGE, 10],
            [self::ARGUMENT_MESSAGE, 11],
            [self::ARGUMENT_MESSAGE, 20],
            [self::MESSAGE, 20]
        ];

        $this->analyse([self::FIXTURE_DIRECTORY . 'MultilineArrayArgumentFixture.php'], $expectedErrors);
    }

    public function testArrayArgumentWhenOff(): void
    {
        $this->rule = new MultilineArrayRule(testArrayArgument: false, testPaths: ['/Fixture/']);
        $expectedErrors = [
            [self::MESSAGE, 10],
            [self::MESSAGE, 20]
        ];

        $this->analyse([self::FIXTURE_DIRECTORY . 'MultilineArrayArgumentFixture.php'], $expectedErrors);
    }

    public function testArrayArgumentOutsideTests(): void
    {
        $this->rule = new MultilineArrayRule(testPaths: self::NO_TEST_PATHS);
        $expectedErrors = [
            [self::MESSAGE, 10],
            [self::MESSAGE, 20],
            [self::MESSAGE, 20]
        ];

        $this->analyse([self::FIXTURE_DIRECTORY . 'MultilineArrayArgumentFixture.php'], $expectedErrors);
    }

    public function testAttributeArgumentsIgnored(): void
    {
        $this->rule = new MultilineArrayRule(testPaths: self::NO_TEST_PATHS);

        $this->analyse([self::FIXTURE_DIRECTORY . 'AttributeArgumentFixture.php'], []);
    }

    public static function getAdditionalConfigFiles(): array
    {
        // registers YieldArrayVisitor, which marks the arrays after yield
        return [__DIR__ . '/../../../extension.neon'];
    }

    protected function getRule(): Rule
    {
        return $this->rule ?? new MultilineArrayRule;
    }
}
