<?php

namespace App\Infra\Contract;

interface TransactionManagerInterface
{
  public function run(callable $callback): mixed;
}
