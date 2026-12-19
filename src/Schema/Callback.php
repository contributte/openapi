<?php declare(strict_types = 1);

namespace Contributte\OpenApi\Schema;

class Callback
{

	/**
	 * @param mixed[] $data
	 */
	public function __construct(
		private readonly array $data,
	)
	{
	}

	/**
	 * @param mixed[] $data
	 */
	public static function fromArray(array $data): Callback
	{
		return new Callback($data);
	}

	/**
	 * @return mixed[]
	 */
	public function toArray(): array
	{
		return $this->data;
	}

}
