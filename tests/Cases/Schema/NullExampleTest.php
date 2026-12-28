<?php declare(strict_types = 1);

namespace Tests\Cases\Schema;

use Contributte\OpenApi\Schema\Example;
use Contributte\OpenApi\Schema\Header;
use Contributte\OpenApi\Schema\MediaType;
use Contributte\OpenApi\Schema\Parameter;
use Tester\Assert;
use Tester\TestCase;

require_once __DIR__ . '/../../bootstrap.php';

/**
 * Null is a valid example of nullable schemas
 */
class NullExampleTest extends TestCase
{

	private const PARAMETER = ['name' => 'nickname', 'in' => 'query'];

	/**
	 * @dataProvider provideExamples
	 */
	public function testExampleIsKept(mixed $example): void
	{
		Assert::same(['value' => $example], Example::fromArray(['value' => $example])->toArray());

		$data = ['example' => $example];
		Assert::same($data, MediaType::fromArray($data)->toArray());
		Assert::same($data, Header::fromArray($data)->toArray());
		Assert::same(self::PARAMETER + $data, Parameter::fromArray(self::PARAMETER + $data)->toArray());
	}

	/**
	 * @return array<string, array{mixed}>
	 */
	public function provideExamples(): array
	{
		return [
			'null' => [null],
			'string' => ['Johnny'],
			'empty string' => [''],
			'zero' => [0],
			'false' => [false],
			'empty list' => [[]],
			'object with null' => [['nickname' => null]],
		];
	}

	public function testAbsentExampleIsNotAdded(): void
	{
		Assert::same([], Example::fromArray([])->toArray());
		Assert::same([], MediaType::fromArray([])->toArray());
		Assert::same([], Header::fromArray([])->toArray());
		Assert::same(self::PARAMETER, Parameter::fromArray(self::PARAMETER)->toArray());

		Assert::same([], (new Example())->toArray());
		Assert::same([], (new MediaType())->toArray());
		Assert::same([], (new Header())->toArray());
		Assert::same(self::PARAMETER, (new Parameter('nickname', 'query'))->toArray());
	}

	public function testSetters(): void
	{
		$example = Example::fromArray(['value' => null]);
		$example->setValue('Johnny');
		Assert::same(['value' => 'Johnny'], $example->toArray());
		$example->setValue(null);
		Assert::same([], $example->toArray());

		$mediaType = MediaType::fromArray(['example' => null]);
		$mediaType->setExample('Johnny');
		Assert::same(['example' => 'Johnny'], $mediaType->toArray());
		$mediaType->setExample(null);
		Assert::same([], $mediaType->toArray());

		$header = Header::fromArray(['example' => null]);
		$header->setExample('Johnny');
		Assert::same(['example' => 'Johnny'], $header->toArray());
		$header->setExample(null);
		Assert::same([], $header->toArray());

		$parameter = Parameter::fromArray(self::PARAMETER + ['example' => null]);
		$parameter->setExample('Johnny');
		Assert::same(self::PARAMETER + ['example' => 'Johnny'], $parameter->toArray());
		$parameter->setExample(null);
		Assert::same(self::PARAMETER, $parameter->toArray());
	}

}

(new NullExampleTest())->run();
