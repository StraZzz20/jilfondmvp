<?php

namespace Framework\Routing;

use Framework\Container\Container;
use Framework\Http\Request;
use Framework\Http\Response;
use Framework\Middleware\MiddlewarePipeline;

class Router
{
	private array $routes = [];
	private Container $container;
	private MiddlewarePipeline $pipeline;
	private array $globalMiddleware = [];

	public function __construct(Container $container)
	{
	$this->container = $container;
	$this->pipeline = new MiddlewarePipeline($container);
	}

	public function middleware(array $middleware): self
	{
		$this->globalMiddleware = $middleware;
		return $this;
	}

	public function add(string $method, string $path, $handler, array $middleware = []): self
	{
		$this->routes[] = new Route($method, $path, $handler, $middleware);
		return $this;
	}

	public function get(string $path, $handler, array $middleware = []): self
	{
		return $this->add('GET', $path, $handler, $middleware);
	}

	public function post(string $path, $handler, array $middleware = []): self
	{
		return $this->add('POST', $path, $handler, $middleware);
	}

	public function put(string $path, $handler, array $middleware = []): self
	{
		return $this->add('PUT', $path, $handler, $middleware);
	}

	public function patch(string $path, $handler, array $middleware = []): self
	{
		return $this->add('PATCH', $path, $handler, $middleware);
	}

	public function delete(string $path, $handler, array $middleware = []): self
	{
		return $this->add('DELETE', $path, $handler, $middleware);
	}

	public function any(string $path, $handler, array $middleware = []): self
	{
		foreach (['GET','POST','PUT','PATCH','DELETE','OPTIONS'] as $m) {
			$this->add($m, $path, $handler, $middleware);
		}
		return $this;
	}

	public function dispatch(Request $request): Response
	{
		$method = $request->method();
		$uri = rtrim($request->uri(), '/') ?: '/';
		foreach ($this->routes as $route) {
			if ($route->method !== $method) {
				continue;
			}
			$match = $this->match($route->path, $uri);
			if ($match === null) {
				continue;
			}
			foreach ($match as $k => $v) {
				$request->setAttribute($k, $v);
			}
			$handler = function (Request $req) use ($route): Response {
				$params = array_merge($req->allInput(), $req->allQuery(), $req->allAttributes());
				$result = $this->container->call($route->handler, $params);
				if ($result instanceof Response) {
					return $result;
				}
				if (is_array($result)) {
					return (new Response())->json($result);
				}
				return new Response((string)$result);
			};
			$middlewares = array_merge($this->globalMiddleware, $route->middleware);
			return $this->pipeline->handle($request, $middlewares, $handler);
		}
		return new Response('Не найдено', 404);
	}

	private function match(string $pattern, string $uri): ?array
	{
		$pattern = rtrim($pattern, '/') ?: '/';
		$regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $pattern);
		$regex = '#^' . $regex . '$#';
		if (preg_match($regex, $uri, $matches)) {
			$params = [];
			foreach ($matches as $k => $v) {
				if (!is_int($k)) {
					$params[$k] = $v;
				}
			}
			return $params;
		}
		return null;
	}
}


