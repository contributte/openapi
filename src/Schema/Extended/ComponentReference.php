<?php declare(strict_types = 1);

namespace Contributte\OpenApi\Schema\Extended;

use Contributte\OpenApi\Schema\Reference;

class ComponentReference extends Reference
{

	public const string TYPE_SCHEMA = 'schemas';
	public const string TYPE_RESPONSE = 'responses';
	public const string TYPE_PARAMETER = 'parameters';
	public const string TYPE_EXAMPLE = 'examples';
	public const string TYPE_REQUEST_BODY = 'requestBodies';
	public const string TYPE_HEADER = 'headers';
	public const string TYPE_SECURITY_SCHEMA = 'securitySchemes';
	public const string TYPE_LINK = 'links';
	public const string TYPE_CALLBACK = 'callbacks';

	public function __construct(string $type, string $name)
	{
		parent::__construct('#/components/' . $type . '/' . $name);
	}

}
