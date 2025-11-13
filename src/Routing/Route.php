<?php

namespace Framework\Routing;

class Route
{
	public string $method;
	public string $path;
	public $handler;
	public array $middleware;

	public function __construct(string $method, string $path, $handler, array $middleware = [])
	{
		$this->method = strtoupper($method);
		$this->path = $path;
		$this->handler = $handler;
		$this->middleware = $middleware;
	}
}


