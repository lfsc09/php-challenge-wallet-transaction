<?php

namespace App\Infra\Persistence\Memory;

use App\Domain\Entity\Transaction;
use App\Domain\ValueObject\Money;
use App\Domain\ValueObject\TransactionType;
use App\Infra\Contract\TransactionRepositoryInterface;
use Ramsey\Uuid\Uuid;

class InMemoryTransactionRepository implements TransactionRepositoryInterface
{
  private array $transactions = [];

  public function findById(string $id): ?Transaction
  {
    return $this->transactions[$id] ?? null;
  }

  public function createDeposit(string $userId, Money $money): void
  {
    $id = Uuid::uuid4()->toString();
    $this->transactions[$id] = new Transaction(
      $id,
      TransactionType::deposit(),
      $money,
      new \DateTimeImmutable(),
      $userId,
      null,
    );
  }

  public function createWithdrawal(string $userId, Money $money): void
  {
    $id = Uuid::uuid4()->toString();
    $this->transactions[$id] = new Transaction(
      $id,
      TransactionType::withdrawal(),
      $money,
      new \DateTimeImmutable(),
      $userId,
      null,
    );
  }

  public function createTransfer(string $fromUserId, string $toUserId, Money $money): void
  {
    $id = Uuid::uuid4()->toString();
    $this->transactions[$id] = new Transaction(
      $id,
      TransactionType::transfer(),
      $money,
      new \DateTimeImmutable(),
      $fromUserId,
      $toUserId,
    );
  }
}
