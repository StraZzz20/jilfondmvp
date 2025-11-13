<?php

namespace App\Middleware;

use Framework\Http\Request;
use Framework\Http\Response;
use Framework\Middleware\MiddlewareInterface;

class CookieMiddleware implements MiddlewareInterface
{
	public function handle(Request $request, callable $next): Response
	{
		if ($request->cookie('example') === null) {
			setcookie('example', '1', ['path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
		}
		return $next($request);
	}
}


