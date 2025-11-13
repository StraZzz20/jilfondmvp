<?php

namespace Framework\Middleware;

use Framework\Container\Container;
use Framework\Http\Request;
use Framework\Http\Response;

class MiddlewarePipeline
{
	private Container $container;

	public function __construct(Container $container)
	{
		$this->container = $container;
	}

	public function handle(Request $request, array $middlewares, callable $destination): Response
	{
		$middlewareChain = array_reverse($middlewares);
		$next = $destination;
		foreach ($middlewareChain as $middleware) {
			$next = function (Request $req) use ($middleware, $next): Response {
				$instance = is_string($middleware) ? $this->container->make($middleware) : $middleware;
				if ($instance instanceof MiddlewareInterface) {
					return $instance->handle($req, $next);
				}
				if (is_callable($instance)) {
					$response = $instance($req, $next);
					if ($response instanceof Response) {
						return $response;
					}
					return new Response((string)$response);
				}
				throw new \RuntimeException('Недопустимое middleware');
			};
		}
		return $next($request);
	}
}


