<?php

namespace App\Infra\Contract;

use App\Domain\Entity\Transaction;
use App\Domain\ValueObject\Money;

interface TransactionRepositoryInterface
{
  public function findById(string $id): ?Transaction;
  public function createDeposit(string $to, Money $money): void;
  public function createWithdrawal(string $from, Money $money): void;
  public function createTransfer(string $from, string $to, Money $money): void;
}
