<?php

namespace Framework\Console;

use Framework\Container\Container;

class Application
{
	private Container $container;
	private array $commands = [];

	public function __construct(Container $container)
	{
		$this->container = $container;
	}

	public function add(CommandInterface $command): void
	{
		$this->commands[$command->name()] = $command;
	}

	public function run(array $argv): int
	{
		array_shift($argv);
		$commandName = $argv[0] ?? null;
		if ($commandName === null || $commandName === 'list') {
			$this->printList();
			return 0;
		}
		array_shift($argv);
		if (!isset($this->commands[$commandName])) {
			echo "Команда не найдена: {$commandName}\n";
			return 1;
		}
		$input = $this->parseArgs($argv);
		return (int)$this->commands[$commandName]->handle($input);
	}

	private function parseArgs(array $args): array
	{
		$result = [];
		foreach ($args as $arg) {
			if (str_starts_with($arg, '--')) {
				$key = ltrim($arg, '-');
				$result[$key] = true;
				continue;
			}
			if (strpos($arg, '=') !== false) {
				[$k, $v] = explode('=', $arg, 2);
				$result[$k] = $v;
				continue;
			}
			$result[] = $arg;
		}
		return $result;
	}

	private function printList(): void
	{
		echo "Доступные команды:\n";
		foreach ($this->commands as $name => $cmd) {
			$desc = $cmd->description();
			echo "  {$name}\t{$desc}\n";
		}
	}
}


