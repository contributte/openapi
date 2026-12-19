<?php declare(strict_types = 1);

namespace Contributte\OpenApi\Validator;

use Override;
use Stringable;

class Problem implements Stringable
{

	public const string LEVEL_WARNING = 'warning';
	public const string LEVEL_ERROR = 'error';

	public function __construct(
		private readonly string $level,
		private readonly string $path,
		private readonly string $message,
	)
	{
	}

	public function getLevel(): string
	{
		return $this->level;
	}

	/**
	 * Dot-separated location of the problem within the document, for example
	 * "components.securitySchemes.petstore_auth.type".
	 */
	public function getPath(): string
	{
		return $this->path;
	}

	public function getMessage(): string
	{
		return $this->message;
	}

	#[Override]
	public function __toString(): string
	{
		return sprintf('[%s] %s: %s', $this->level, $this->path, $this->message);
	}

}
