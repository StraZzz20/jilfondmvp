<?php

namespace Framework\Http;

class Request
{
	private array $server;
	private array $headers;
	private array $cookies;
	private array $query;
	private array $files;
	private array $bodyParams;
	private array $attributes = [];
	private string $rawBody;
	private array $data = [];

	public static function capture(): self
	{
		return new self($_SERVER, getallheaders() ?: [], $_COOKIE, $_GET, $_FILES, file_get_contents('php://input') ?: '', $_POST);
	}

	public function __construct(array $server, array $headers, array $cookies, array $query, array $files, string $rawBody, ?array $parsedBody = null)
	{
		$this->server = $server;
		$this->headers = array_change_key_case($headers, CASE_LOWER);
		$this->cookies = $cookies;
		$this->query = $query;
		$this->files = $files;
		$this->rawBody = $rawBody;
		$contentType = $this->header('content-type', '');
		if ($parsedBody !== null && $parsedBody !== []) {
			$this->bodyParams = $parsedBody;
		} elseif (is_string($rawBody) && str_contains((string)$contentType, 'application/json')) {
			$decoded = json_decode($rawBody, true);
			$this->bodyParams = is_array($decoded) ? $decoded : [];
		} else {
			$this->bodyParams = [];
		}
	}

	public function __get(string $name)
	{
		return $this->data[$name] ?? null;
	}

	public function __set(string $name, $value): void
	{
		$this->data[$name] = $value;
	}

	public function method(): string
	{
		return strtoupper($this->server['REQUEST_METHOD'] ?? 'GET');
	}

	public function uri(): string
	{
		$uri = $this->server['REQUEST_URI'] ?? '/';
		$qPos = strpos($uri, '?');
		return $qPos === false ? $uri : substr($uri, 0, $qPos);
	}

	public function header(string $name, ?string $default = null): ?string
	{
		$key = strtolower($name);
		return $this->headers[$key] ?? $default;
	}

	public function allHeaders(): array
	{
		return $this->headers;
	}

	public function cookie(string $name, $default = null)
	{
		return $this->cookies[$name] ?? $default;
	}

	public function query(string $name, $default = null)
	{
		return $this->query[$name] ?? $default;
	}

	public function allQuery(): array
	{
		return $this->query;
	}

	public function input(string $name, $default = null)
	{
		return $this->bodyParams[$name] ?? $default;
	}

	public function allInput(): array
	{
		return $this->bodyParams;
	}

	public function rawBody(): string
	{
		return $this->rawBody;
	}

	public function files(): array
	{
		return $this->files;
	}

	public function setAttribute(string $key, $value): void
	{
		$this->attributes[$key] = $value;
	}

	public function getAttribute(string $key, $default = null)
	{
		return $this->attributes[$key] ?? $default;
	}

	public function allAttributes(): array
	{
		return $this->attributes;
	}
}


