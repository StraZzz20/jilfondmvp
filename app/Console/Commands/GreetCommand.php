<?php

namespace App\Console\Commands;

use Framework\Console\CommandInterface;

class GreetCommand implements CommandInterface
{
	public function name(): string
	{
		return 'greet';
	}

	public function description(): string
	{
		return 'Приветствие: greet name=Имя [--loud]';
	}

	public function handle(array $input): int
	{
		$name = $input['name'] ?? 'Мир';
		$text = 'Привет, ' . $name . '!';
		if (!empty($input['loud'])) {
			$text = mb_strtoupper($text);
		}
		echo $text . PHP_EOL;
		return 0;
	}
}


