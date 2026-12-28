<?php declare(strict_types = 1);

namespace Tests\Cases\Schema;

use Contributte\OpenApi\Schema\Components;
use Contributte\OpenApi\Schema\Encoding;
use Contributte\OpenApi\Schema\Header;
use Contributte\OpenApi\Schema\MediaType;
use Contributte\OpenApi\Schema\Operation;
use Contributte\OpenApi\Schema\Parameter;
use Contributte\OpenApi\Schema\RequestBody;
use Contributte\OpenApi\Schema\Response;
use Contributte\OpenApi\Schema\Server;
use Tester\Assert;
use Tester\TestCase;

require_once __DIR__ . '/../../bootstrap.php';

/**
 * PHP converts numeric keys of arrays to integers, e.g. an example named "404"
 */
class NumericKeysTest extends TestCase
{

	/**
	 * @param mixed[] $item
	 * @dataProvider provideComponents
	 */
	public function testComponents(string $section, array $item): void
	{
		$data = [
			$section => [
				'404' => $item,
				'500' => ['$ref' => '#/components/' . $section . '/404'],
				'Named' => $item,
			],
		];

		Assert::same($data, Components::fromArray($data)->toArray());
	}

	/**
	 * @return array<string, array{string, mixed[]}>
	 */
	public function provideComponents(): array
	{
		return [
			'schemas' => ['schemas', ['type' => 'string']],
			'responses' => ['responses', ['description' => 'Not found']],
			'parameters' => ['parameters', ['name' => 'limit', 'in' => 'query']],
			'examples' => ['examples', ['value' => 'Not found']],
			'requestBodies' => ['requestBodies', ['content' => []]],
			'headers' => ['headers', ['description' => 'Remaining requests']],
			'securitySchemes' => ['securitySchemes', ['type' => 'http', 'scheme' => 'basic']],
			'links' => ['links', ['operationId' => 'getUser']],
			'callbacks' => ['callbacks', ['{$request.body#/url}' => ['post' => ['responses' => []]]]],
			'pathItems' => ['pathItems', ['get' => ['responses' => []]]],
		];
	}

	public function testMediaType(): void
	{
		$data = [
			'examples' => ['404' => ['value' => 'Not found'], '500' => ['$ref' => '#/components/examples/500']],
			'encoding' => ['1' => ['contentType' => 'text/plain'], '2' => ['$ref' => '#/components/encoding/2']],
		];

		Assert::same($data, MediaType::fromArray($data)->toArray());
	}

	public function testResponse(): void
	{
		$data = [
			'description' => 'Not found',
			'headers' => ['1' => ['description' => 'Remaining requests'], '2' => ['$ref' => '#/components/headers/2']],
			'content' => ['1' => ['schema' => ['type' => 'string']]],
			'links' => ['1' => ['operationId' => 'getUser'], '2' => ['$ref' => '#/components/links/2']],
		];

		Assert::same($data, Response::fromArray($data)->toArray());
	}

	public function testContent(): void
	{
		$content = ['content' => ['1' => ['schema' => ['type' => 'string']]]];
		$parameter = ['name' => 'filter', 'in' => 'query'] + $content;

		Assert::same($content, RequestBody::fromArray($content)->toArray());
		Assert::same($content, Header::fromArray($content)->toArray());
		Assert::same($parameter, Parameter::fromArray($parameter)->toArray());
	}

	public function testEncodingHeaders(): void
	{
		$data = ['headers' => ['1' => ['description' => 'Remaining requests'], '2' => ['$ref' => '#/components/headers/2']]];

		Assert::same($data, Encoding::fromArray($data)->toArray());
	}

	public function testServerVariables(): void
	{
		$data = ['url' => 'https://example.com/{1}', 'variables' => ['1' => ['default' => 'v1']]];

		Assert::same($data, Server::fromArray($data)->toArray());
	}

	public function testOperationCallbacks(): void
	{
		$data = [
			'responses' => [],
			'callbacks' => [
				'1' => ['{$request.body#/url}' => ['post' => ['responses' => []]]],
				'2' => ['$ref' => '#/components/callbacks/2'],
			],
		];

		Assert::same($data, Operation::fromArray($data)->toArray());
	}

}

(new NumericKeysTest())->run();
