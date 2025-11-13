<?php

namespace App\Middleware;

use Framework\Http\Request;
use Framework\Http\Response;
use Framework\Middleware\MiddlewareInterface;

class HeaderMiddleware implements MiddlewareInterface
{
	public function handle(Request $request, callable $next): Response
	{
		$response = $next($request);
		$response->header('X-Powered-By', 'MicroFramework');
		return $response;
	}
}


