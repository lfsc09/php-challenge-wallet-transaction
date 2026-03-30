<?php

namespace App\Domain\Entity;

use App\Domain\ValueObject\Money;
use App\Domain\ValueObject\TransactionType;

class Transaction
{
  public function __construct(
    private string $id,
    private TransactionType $type,
    private Money $amount,
    private \DateTimeImmutable $createdAt,
    private string $fromUserId,
    private ?string $toUserId = null,
  ) {
    if (empty($id) || empty($fromUserId)) {
      throw new \InvalidArgumentException();
    }
    if ($type->getType() === TransactionType::TRANSFER && empty($toUserId)) {
      throw new \InvalidArgumentException('toUserId is required for transfer transactions');
    }
  }

  public function getId(): string
  {
    return $this->id;
  }

  public function getFromUserId(): string
  {
    return $this->fromUserId;
  }

  public function getToUserId(): ?string
  {
    return $this->toUserId;
  }

  public function getAmountObj(): Money
  {
    return $this->amount;
  }

  public function getAmount(): int
  {
    return $this->amount->getAmount();
  }

  public function getType(): string
  {
    return $this->type->getType();
  }

  public function getCreatedAt(): \DateTimeImmutable
  {
    return $this->createdAt;
  }
}
