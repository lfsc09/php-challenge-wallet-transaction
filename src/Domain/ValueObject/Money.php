<?php

namespace App\Domain\ValueObject;

use App\Domain\Exception\InsufficientFundsException;
use App\Domain\Exception\InvalidAmountException;

final class Money
{
  // In cents
  public function __construct(private int $amount)
  {
    if ($amount < 0) {
      throw new InvalidAmountException();
    }
  }

  public function add(Money $other): self
  {
    return new self($this->amount + $other->amount);
  }

  public function subtract(Money $other): self
  {
    if ($this->amount < $other->amount) {
      throw new InsufficientFundsException();
    }

    return new self($this->amount - $other->amount);
  }

  public function getAmount(): int
  {
    return $this->amount;
  }
}
