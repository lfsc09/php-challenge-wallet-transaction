<?php

namespace App\Infra\Contract;

interface IdempotencyStoreInterface
{
  public function has(string $key): bool;
  public function set(string $key, bool $result): void;
  public function get(string $key): ?bool;
}
