<?php

namespace App\Infra\Idempotency;

use App\Infra\Contract\IdempotencyStoreInterface;

class InMemoryIdempotencyStore implements IdempotencyStoreInterface
{
  private array $store = [];

  public function has(string $key): bool
  {
    return array_key_exists($key, $this->store);
  }

  public function set(string $key, bool $result): void
  {
    $this->store[$key] = $result;
  }

  public function get(string $key): ?bool
  {
    return $this->store[$key] ?? null;
  }
}
