<?php declare(strict_types = 1);

namespace Tests\Cases\Utils;

use Contributte\OpenApi\Schema\Operation;
use Contributte\OpenApi\Utils\Helpers;
use Tester\Assert;
use Tester\TestCase;

require_once __DIR__ . '/../../bootstrap.php';

class HelpersTest extends TestCase
{

	/**
	 * @dataProvider provideMerge
	 */
	public function testMerge(mixed $left, mixed $right, mixed $expected): void
	{
		Assert::same($expected, Helpers::merge($left, $right));
	}

	/**
	 * @return array<string, array{mixed, mixed, mixed}>
	 */
	public function provideMerge(): array
	{
		return [
			'lists without common values' => [['c'], ['a', 'b'], ['a', 'b', 'c']],
			'lists with a common value' => [['b', 'c'], ['a', 'b'], ['a', 'b', 'c']],
			'same lists' => [['a', 'b'], ['a', 'b'], ['a', 'b']],
			'lists of maps' => [[['name' => 'Users'], ['name' => 'Orders']], [['name' => 'Users']], [['name' => 'Users'], ['name' => 'Orders']]],
			'values are compared strictly' => [[1, null], ['1', 0], ['1', 0, 1, null]],
			'values repeated in one list are kept' => [[1, 1], [2, 2], [2, 2, 1, 1]],
			'empty left list' => [[], ['a'], ['a']],
			'empty right list' => [['a'], [], ['a']],
			'maps' => [['title' => 'New', 'version' => '2'], ['title' => 'Old', 'license' => 'MIT'], ['title' => 'New', 'license' => 'MIT', 'version' => '2']],
			'same values of different keys' => [['b' => 'x'], ['a' => 'x'], ['a' => 'x', 'b' => 'x']],
			'nested lists' => [['schema' => ['enum' => ['a', 'b']]], ['schema' => ['enum' => ['a', 'c']]], ['schema' => ['enum' => ['a', 'c', 'b']]]],
			'numeric map keys' => [['404' => ['description' => 'New']], ['200' => ['description' => 'OK'], '404' => ['description' => 'Old']], ['200' => ['description' => 'OK'], '404' => ['description' => 'New']]],
			'null and array' => [null, ['a'], ['a']],
			'array and null' => [['a'], null, ['a']],
			'scalars' => ['new', 'old', 'new'],
		];
	}

	public function testMergeParameter(): void
	{
		$operation = Operation::fromArray([
			'parameters' => [
				['name' => 'sort', 'in' => 'query', 'schema' => ['type' => 'string', 'enum' => ['asc', 'desc']]],
				['name' => 'sort', 'in' => 'query', 'description' => 'Order', 'schema' => ['type' => 'string', 'enum' => ['asc', 'desc', 'random']]],
				['name' => 'sort', 'in' => 'header', 'schema' => ['type' => 'string', 'enum' => ['asc', 'desc']]],
			],
			'responses' => [],
		]);

		Assert::same([
			['name' => 'sort', 'in' => 'query', 'description' => 'Order', 'schema' => ['type' => 'string', 'enum' => ['asc', 'desc', 'random']]],
			['name' => 'sort', 'in' => 'header', 'schema' => ['type' => 'string', 'enum' => ['asc', 'desc']]],
		], $operation->toArray()['parameters']);
	}

}

(new HelpersTest())->run();
