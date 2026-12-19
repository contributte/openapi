<?php declare(strict_types = 1);

namespace Tests\Cases\Schema;

use Contributte\OpenApi\Schema\Reference;
use Contributte\OpenApi\Schema\Response;
use Contributte\OpenApi\Schema\Responses;
use Tester\Assert;
use Tester\TestCase;

require_once __DIR__ . '/../../bootstrap.php';

class ResponsesTest extends TestCase
{

	private const array ARRAY = [
		'200' => ['description' => self::S200_DESCRIPTION],
		'401' => ['$ref' => self::S401_REFERENCE],
	];

	private const string S200_DESCRIPTION = 'Success';

	private const string S401_REFERENCE = '#/components/responses/UnauthorizedError';

	private Responses $responses;

	public function testFromArray(): void
	{
		$actual = Responses::fromArray(self::ARRAY);
		Assert::equal($this->responses, $actual);
	}

	public function testToArray(): void
	{
		Assert::equal(self::ARRAY, $this->responses->toArray());
	}

	public function testVendorExtensions(): void
	{
		$expectedData = self::ARRAY + ['x-internal-id' => 42];

		$responses = Responses::fromArray($expectedData);

		Assert::same(42, $responses->getVendorExtensions()?->getExtension('x-internal-id'));
		Assert::equal($expectedData, $responses->toArray());
	}

	protected function setUp(): void
	{
		$this->responses = new Responses();
		$this->responses->setResponse('200', new Response(self::S200_DESCRIPTION));
		$this->responses->setResponse('401', new Reference(self::S401_REFERENCE));
	}

}

(new ResponsesTest())->run();
