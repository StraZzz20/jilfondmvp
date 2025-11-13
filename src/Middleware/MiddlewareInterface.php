<?php

namespace Framework\Middleware;

use Framework\Http\Request;
use Framework\Http\Response;

interface MiddlewareInterface
{
	public function handle(Request $request, callable $next): Response;
}


