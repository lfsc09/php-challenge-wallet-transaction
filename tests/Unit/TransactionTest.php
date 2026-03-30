<?php

use App\Domain\Entity\Transaction;
use App\Domain\ValueObject\Money;
use App\Domain\ValueObject\TransactionType;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

final class TransactionTest extends TestCase
{
  public function testDepositTransactionCreation(): void
  {
    $transaction = new Transaction(
      Uuid::uuid4()->toString(),
      TransactionType::deposit(),
      new Money(1000),
      new DateTimeImmutable(),
      Uuid::uuid4()->toString(),
      null,
    );

    $this->assertInstanceOf(Transaction::class, $transaction);
    $this->assertEquals(1000, $transaction->getAmount());
    $this->assertEquals(TransactionType::DEPOSIT, $transaction->getType());
  }

  public function testWithdrawalTransactionCreation(): void
  {
    $transaction = new Transaction(
      Uuid::uuid4()->toString(),
      TransactionType::withdrawal(),
      new Money(1000),
      new DateTimeImmutable(),
      Uuid::uuid4()->toString(),
      null,
    );

    $this->assertInstanceOf(Transaction::class, $transaction);
    $this->assertEquals(1000, $transaction->getAmount());
    $this->assertEquals(TransactionType::WITHDRAWAL, $transaction->getType());
  }

  public function testTransferTransactionCreation(): void
  {
    $transaction = new Transaction(
      Uuid::uuid4()->toString(),
      TransactionType::transfer(),
      new Money(1000),
      new DateTimeImmutable(),
      Uuid::uuid4()->toString(),
      Uuid::uuid4()->toString(),
    );

    $this->assertInstanceOf(Transaction::class, $transaction);
    $this->assertEquals(1000, $transaction->getAmount());
    $this->assertEquals(TransactionType::TRANSFER, $transaction->getType());
  }

  public function testTransferTransactionCreationWithoutBothUsers(): void
  {
    $this->expectException(InvalidArgumentException::class);

    new Transaction(
      Uuid::uuid4()->toString(),
      TransactionType::transfer(),
      new Money(1000),
      new DateTimeImmutable(),
      Uuid::uuid4()->toString(),
      null,
    );
  }

  public function testTransactionCreationWithEmptyId(): void
  {
    $this->expectException(InvalidArgumentException::class);

    new Transaction(
      '',
      TransactionType::deposit(),
      new Money(1000),
      new DateTimeImmutable(),
      Uuid::uuid4()->toString(),
      null,
    );
  }

  public function testTransactionCreationWithEmptyFromUserId(): void
  {
    $this->expectException(InvalidArgumentException::class);

    new Transaction(
      Uuid::uuid4()->toString(),
      TransactionType::deposit(),
      new Money(1000),
      new DateTimeImmutable(),
      '',
      null,
    );
  }
}
