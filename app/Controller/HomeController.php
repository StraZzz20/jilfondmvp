<?php

namespace App\Controller;

use Framework\Http\Request;

class HomeController
{
	public function index(): string
	{
		return 'OK';
	}

	public function hello(string $name, Request $request): array
	{
		return ['hello' => $name, 'method' => $request->method()];
	}
}


