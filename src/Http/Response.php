<?php

namespace Framework\Http;

class Response
{
	private int $status;
	private array $headers = [];
	private string $body;

	public function __construct(string $body = '', int $status = 200, array $headers = [])
	{
		$this->body = $body;
		$this->status = $status;
		foreach ($headers as $k => $v) {
			$this->header((string)$k, (string)$v);
		}
	}

	public function status(int $status): self
	{
		$this->status = $status;
		return $this;
	}

	public function header(string $name, string $value): self
	{
		$this->headers[$name] = $value;
		return $this;
	}

	public function json($data, int $status = 200): self
	{
		$this->body = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
		$this->status = $status;
		$this->header('Content-Type', 'application/json; charset=utf-8');
		return $this;
	}

	public function send(): void
	{
		http_response_code($this->status);
		foreach ($this->headers as $k => $v) {
			header($k . ': ' . $v, true);
		}
		echo $this->body;
	}
}


