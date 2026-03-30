<?php

use App\Domain\Entity\Wallet;
use App\Domain\ValueObject\Money;
use App\Domain\Exception\InsufficientFundsException;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

final class WalletTest extends TestCase
{
  public function testDeposit(): void
  {
    $wallet = new Wallet(
      Uuid::uuid4()->toString(),
      Uuid::uuid4()->toString(),
      new Money(0),
    );
    $wallet->deposit(new Money(1000)); // Add $10.00

    $this->assertEquals(1000, $wallet->getBalance()->getAmount());
  }

  public function testWithdraw(): void
  {
    $wallet = new Wallet(
      Uuid::uuid4()->toString(),
      Uuid::uuid4()->toString(),
      new Money(1000),
    );
    $wallet->withdraw(new Money(500)); // Subtract $5.00

    $this->assertEquals(500, $wallet->getBalance()->getAmount());
  }

  public function testWithdrawMoreThanBalance(): void
  {
    $this->expectException(InsufficientFundsException::class);

    $wallet = new Wallet(
      Uuid::uuid4()->toString(),
      Uuid::uuid4()->toString(),
      new Money(1000),
    );
    $wallet->withdraw(new Money(1500)); // Attempt to subtract $15.00
  }

  public function testWalletCreation(): void
  {
    $wallet = new Wallet(
      Uuid::uuid4()->toString(),
      Uuid::uuid4()->toString(),
      new Money(0),
    );

    $this->assertInstanceOf(Wallet::class, $wallet);
    $this->assertEquals(0, $wallet->getBalance()->getAmount());
  }

  public function testWalletCreationWithEmptyId(): void
  {
    $this->expectException(InvalidArgumentException::class);

    new Wallet(
      '',
      Uuid::uuid4()->toString(),
      new Money(0),
    );
  }

  public function testWalletCreationWithEmptyUserId(): void
  {
    $this->expectException(InvalidArgumentException::class);

    new Wallet(
      Uuid::uuid4()->toString(),
      '',
      new Money(0),
    );
  }
}
