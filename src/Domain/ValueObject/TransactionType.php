<?php

namespace App\Domain\ValueObject;

use App\Domain\Exception\InvalidTransactionTypeException;

final class TransactionType
{
  public const DEPOSIT = 'deposit';
  public const WITHDRAWAL = 'withdrawal';
  public const TRANSFER = 'transfer';

  private function __construct(private string $type)
  {
    if (!in_array($type, [self::DEPOSIT, self::WITHDRAWAL, self::TRANSFER])) {
      throw new InvalidTransactionTypeException();
    }
  }

  public static function deposit(): self
  {
    return new self(self::DEPOSIT);
  }

  public static function withdrawal(): self
  {
    return new self(self::WITHDRAWAL);
  }

  public static function transfer(): self
  {
    return new self(self::TRANSFER);
  }

  public function getType(): string
  {
    return $this->type;
  }
}
