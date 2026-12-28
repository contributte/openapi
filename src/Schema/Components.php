<?php declare(strict_types = 1);

namespace Contributte\OpenApi\Schema;

class Components
{

	/** @var Schema[]|Reference[] */
	private array $schemas = [];

	/** @var Response[]|Reference[] */
	private array $responses = [];

	/** @var Parameter[]|Reference[] */
	private array $parameters = [];

	/** @var Example[]|Reference[] */
	private array $examples = [];

	/** @var RequestBody[]|Reference[] */
	private array $requestBodies = [];

	/** @var Header[]|Reference[] */
	private array $headers = [];

	/** @var SecurityScheme[]|Reference[] */
	private array $securitySchemes = [];

	/** @var Link[]|Reference[] */
	private array $links = [];

	/** @var Callback[]|Reference[] */
	private array $callbacks = [];

	/** @var PathItem[]|Reference[] */
	private array $pathItems = [];

	private ?VendorExtensions $vendorExtensions = null;

	/**
	 * @param mixed[] $data
	 */
	public static function fromArray(array $data): Components
	{
		$components = new Components();

		foreach ($data['schemas'] ?? [] as $schemaKey => $schemaData) {
			if (isset($schemaData['$ref'])) {
				$components->setSchema((string) $schemaKey, Reference::fromArray($schemaData));
			} else {
				$components->setSchema((string) $schemaKey, Schema::fromArray($schemaData));
			}
		}

		foreach ($data['responses'] ?? [] as $responseKey => $responseData) {
			if (isset($responseData['$ref'])) {
				$components->setResponse((string) $responseKey, Reference::fromArray($responseData));
			} else {
				$components->setResponse((string) $responseKey, Response::fromArray($responseData));
			}
		}

		foreach ($data['parameters'] ?? [] as $parameterKey => $parameterData) {
			if (isset($parameterData['$ref'])) {
				$components->setParameter((string) $parameterKey, Reference::fromArray($parameterData));
			} else {
				$components->setParameter((string) $parameterKey, Parameter::fromArray($parameterData));
			}
		}

		foreach ($data['examples'] ?? [] as $exampleKey => $exampleData) {
			if (isset($exampleData['$ref'])) {
				$components->setExample((string) $exampleKey, Reference::fromArray($exampleData));
			} else {
				$components->setExample((string) $exampleKey, Example::fromArray($exampleData));
			}
		}

		foreach ($data['requestBodies'] ?? [] as $requestBodyKey => $requestBodyData) {
			if (isset($requestBodyData['$ref'])) {
				$components->setRequestBody((string) $requestBodyKey, Reference::fromArray($requestBodyData));
			} else {
				$components->setRequestBody((string) $requestBodyKey, RequestBody::fromArray($requestBodyData));
			}
		}

		foreach ($data['headers'] ?? [] as $headerKey => $headerData) {
			if (isset($headerData['$ref'])) {
				$components->setHeader((string) $headerKey, Reference::fromArray($headerData));
			} else {
				$components->setHeader((string) $headerKey, Header::fromArray($headerData));
			}
		}

		foreach ($data['securitySchemes'] ?? [] as $securitySchemeKey => $securitySchemeData) {
			if (isset($securitySchemeData['$ref'])) {
				$components->setSecurityScheme((string) $securitySchemeKey, Reference::fromArray($securitySchemeData));
			} else {
				$components->setSecurityScheme((string) $securitySchemeKey, SecurityScheme::fromArray($securitySchemeData));
			}
		}

		foreach ($data['callbacks'] ?? [] as $callbackKey => $callbackData) {
			if (isset($callbackData['$ref'])) {
				$components->setCallback((string) $callbackKey, Reference::fromArray($callbackData));
			} else {
				$components->setCallback((string) $callbackKey, Callback::fromArray($callbackData));
			}
		}

		foreach ($data['links'] ?? [] as $linkKey => $linkData) {
			if (isset($linkData['$ref'])) {
				$components->setLink((string) $linkKey, Reference::fromArray($linkData));
			} else {
				$components->setLink((string) $linkKey, Link::fromArray($linkData));
			}
		}

		foreach ($data['pathItems'] ?? [] as $pathItemKey => $pathItemData) {
			if (isset($pathItemData['$ref'])) {
				$components->setPathItem((string) $pathItemKey, Reference::fromArray($pathItemData));
			} else {
				$components->setPathItem((string) $pathItemKey, PathItem::fromArray($pathItemData));
			}
		}

		$components->setVendorExtensions(VendorExtensions::fromArray($data));

		return $components;
	}

	public function setSchema(string $name, Schema|Reference $schema): void
	{
		$this->schemas[$name] = $schema;
	}

	public function setResponse(string $name, Response|Reference $response): void
	{
		$this->responses[$name] = $response;
	}

	public function setParameter(string $name, Parameter|Reference $parameter): void
	{
		$this->parameters[$name] = $parameter;
	}

	public function setExample(string $name, Example|Reference $example): void
	{
		$this->examples[$name] = $example;
	}

	public function setRequestBody(string $name, RequestBody|Reference $requestBody): void
	{
		$this->requestBodies[$name] = $requestBody;
	}

	public function setHeader(string $name, Header|Reference $header): void
	{
		$this->headers[$name] = $header;
	}

	public function setSecurityScheme(string $name, SecurityScheme|Reference $securityScheme): void
	{
		$this->securitySchemes[$name] = $securityScheme;
	}

	public function setLink(string $name, Link|Reference $link): void
	{
		$this->links[$name] = $link;
	}

	public function setCallback(string $name, Callback|Reference $callback): void
	{
		$this->callbacks[$name] = $callback;
	}

	public function setPathItem(string $name, PathItem|Reference $pathItem): void
	{
		$this->pathItems[$name] = $pathItem;
	}

	/**
	 * @return mixed[]
	 */
	public function toArray(): array
	{
		$data = [];

		foreach ($this->schemas as $schemaKey => $schema) {
			$data['schemas'][$schemaKey] = $schema->toArray();
		}

		foreach ($this->responses as $responseKey => $response) {
			$data['responses'][$responseKey] = $response->toArray();
		}

		foreach ($this->parameters as $parameterKey => $parameter) {
			$data['parameters'][$parameterKey] = $parameter->toArray();
		}

		foreach ($this->examples as $exampleKey => $example) {
			$data['examples'][$exampleKey] = $example->toArray();
		}

		foreach ($this->requestBodies as $requestBodyKey => $requestBody) {
			$data['requestBodies'][$requestBodyKey] = $requestBody->toArray();
		}

		foreach ($this->headers as $headerKey => $header) {
			$data['headers'][$headerKey] = $header->toArray();
		}

		foreach ($this->securitySchemes as $securitySchemeKey => $securityScheme) {
			$data['securitySchemes'][$securitySchemeKey] = $securityScheme->toArray();
		}

		foreach ($this->links as $linkKey => $link) {
			$data['links'][$linkKey] = $link->toArray();
		}

		foreach ($this->callbacks as $callbackKey => $callback) {
			$data['callbacks'][$callbackKey] = $callback->toArray();
		}

		foreach ($this->pathItems as $pathItemKey => $pathItem) {
			$data['pathItems'][$pathItemKey] = $pathItem->toArray();
		}

		if ($this->vendorExtensions !== null) {
			$data = array_merge($data, $this->vendorExtensions->toArray());
		}

		return $data;
	}

	public function getVendorExtensions(): ?VendorExtensions
	{
		return $this->vendorExtensions;
	}

	public function setVendorExtensions(?VendorExtensions $vendorExtensions): void
	{
		$this->vendorExtensions = $vendorExtensions;
	}

}
