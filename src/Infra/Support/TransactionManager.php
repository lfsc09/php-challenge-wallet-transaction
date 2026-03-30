<?php

namespace App\Infra\Support;

use App\Infra\Contract\TransactionManagerInterface;

/**
 * Simulation of InMemory Transactions
 */
class TransactionManager implements TransactionManagerInterface
{
  public function __construct(
    private array &$storage, // reference to global state
  ) {
  }

  public function run(callable $callback): mixed
  {
    $backup = unserialize(serialize($this->storage));

    try {
      return $callback();
    } catch (\Throwable $e) {
      $this->storage = $backup;
      throw $e;
    }
  }
}
