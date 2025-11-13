<?php

namespace Framework\Container;

use ReflectionClass;
use ReflectionFunction;
use ReflectionMethod;
use ReflectionParameter;

class Container
{
	private array $bindings = [];
	private array $singletons = [];
	private array $instances = [];

	public function bind(string $abstract, $concrete): void
	{
		$this->bindings[$abstract] = $concrete;
	}

	public function singleton(string $abstract, $concrete): void
	{
		$this->singletons[$abstract] = $concrete;
	}

	public function instance(string $abstract, $instance): void
	{
		$this->instances[$abstract] = $instance;
	}

	public function has(string $abstract): bool
	{
		return array_key_exists($abstract, $this->instances) || array_key_exists($abstract, $this->bindings) || array_key_exists($abstract, $this->singletons) || class_exists($abstract);
	}

	public function make(string $abstract)
	{
		if (array_key_exists($abstract, $this->instances)) {
			return $this->instances[$abstract];
		}
		if (array_key_exists($abstract, $this->singletons)) {
			$concrete = $this->singletons[$abstract];
			$instance = $this->build($concrete, []);
			$this->instances[$abstract] = $instance;
			unset($this->singletons[$abstract]);
			return $instance;
		}
		$concrete = $this->bindings[$abstract] ?? $abstract;
		return $this->build($concrete, []);
	}

	private function build($concrete, array $parameters)
	{
		if ($concrete instanceof \Closure) {
			return $concrete($this, ...$parameters);
		}
		if (is_object($concrete) && !($concrete instanceof \Closure)) {
			return $concrete;
		}
		if (is_string($concrete)) {
			$ref = new ReflectionClass($concrete);
			if (!$ref->isInstantiable()) {
				throw new \RuntimeException('Класс не может быть инстанциирован: ' . $concrete);
			}
			$ctor = $ref->getConstructor();
			if ($ctor === null) {
				return new $concrete();
			}
			$args = $this->resolveParameters($ctor->getParameters(), []);
			return $ref->newInstanceArgs($args);
		}
		throw new \RuntimeException('Недопустимая привязка');
	}

	public function call($callable, array $parameters = [])
	{
		if (is_array($callable)) {
			$ref = new ReflectionMethod($callable[0], $callable[1]);
			$instance = is_object($callable[0]) ? $callable[0] : $this->make($callable[0]);
			$args = $this->resolveParameters($ref->getParameters(), $parameters);
			return $ref->invokeArgs($instance, $args);
		}
		if ($callable instanceof \Closure) {
			$ref = new ReflectionFunction($callable);
			$args = $this->resolveParameters($ref->getParameters(), $parameters);
			return $callable(...$args);
		}
		if (is_string($callable) && str_contains($callable, '@')) {
			[$class, $method] = explode('@', $callable, 2);
			return $this->call([$class, $method], $parameters);
		}
		if (is_string($callable) && function_exists($callable)) {
			$ref = new ReflectionFunction($callable);
			$args = $this->resolveParameters($ref->getParameters(), $parameters);
			return $callable(...$args);
		}
		if (is_object($callable) && method_exists($callable, '__invoke')) {
			$ref = new ReflectionMethod($callable, '__invoke');
			$args = $this->resolveParameters($ref->getParameters(), $parameters);
			return $callable(...$args);
		}
		throw new \RuntimeException('Недопустимая вызываемая сущность');
	}

	private function resolveParameters(array $params, array $provided): array
	{
		$resolved = [];
		foreach ($params as $param) {
			$resolved[] = $this->resolveParameter($param, $provided);
		}
		return $resolved;
	}

	private function resolveParameter(ReflectionParameter $param, array $provided)
	{
		$name = $param->getName();
		if (array_key_exists($name, $provided)) {
			return $provided[$name];
		}
		$type = $param->getType();
		if ($type && !$type->isBuiltin()) {
			$className = $type->getName();
			return $this->make($className);
		}
		if ($param->isDefaultValueAvailable()) {
			return $param->getDefaultValue();
		}
		throw new \RuntimeException('Неразрешимый параметр: ' . $name);
	}
}


