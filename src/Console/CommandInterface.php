<?php

namespace Framework\Console;

interface CommandInterface
{
	public function name(): string;
	public function description(): string;
	public function handle(array $input): int;
}


