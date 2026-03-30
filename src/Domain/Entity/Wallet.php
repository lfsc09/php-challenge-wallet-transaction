<?php

namespace App\Domain\Entity;

use App\Domain\ValueObject\Money;

class Wallet
{
  public function __construct(
    private string $id,
    private string $userId,
    private Money $balance = new Money(0)
  ) {
    if (empty($id) || empty($userId)) {
      throw new \InvalidArgumentException();
    }
  }

  public function deposit(Money $amount): void
  {
    $this->balance = $this->balance->add($amount);
  }
  
  public function withdraw(Money $amount): void
  {
    $this->balance = $this->balance->subtract($amount);
  }

  public function getId(): string
  {
    return $this->id;
  }

  public function getUserId(): string
  {
    return $this->userId;
  }

  public function getBalance(): Money
  {
    return $this->balance;
  }
}
