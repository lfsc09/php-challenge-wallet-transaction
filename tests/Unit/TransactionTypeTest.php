<?php

use App\Domain\ValueObject\TransactionType;
use App\Domain\Exception\InvalidTransactionTypeException;
use PHPUnit\Framework\TestCase;

final class TransactionTypeTest extends TestCase
{
  public function testValidTransactionTypes(): void
  {
    $deposit = TransactionType::deposit();
    $withdrawal = TransactionType::withdrawal();
    $transfer = TransactionType::transfer();

    $this->assertEquals(TransactionType::DEPOSIT, $deposit->getType());
    $this->assertEquals(TransactionType::WITHDRAWAL, $withdrawal->getType());
    $this->assertEquals(TransactionType::TRANSFER, $transfer->getType());
  }
}
