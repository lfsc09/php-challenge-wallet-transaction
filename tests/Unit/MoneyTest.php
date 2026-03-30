<?php

use PHPUnit\Framework\TestCase;
use App\Domain\ValueObject\Money;
use App\Domain\Exception\InsufficientFundsException;
use App\Domain\Exception\InvalidAmountException;

final class MoneyTest extends TestCase
{
  public function testMoneyCreation(): void
  {
    $money = new Money(1000); // Represents $10.00

    $this->assertEquals(1000, $money->getAmount());
  }

  public function testMoneyCreationWithNegativeAmount(): void
  {
    $this->expectException(InvalidAmountException::class);

    new Money(-500); // Attempt to create money with negative amount
  }

  public function testMoneyAddition(): void
  {
    $money1 = new Money(1000); // $10.00
    $money2 = new Money(500);  // $5.00

    $result = $money1->add($money2);

    $this->assertEquals(1500, $result->getAmount()); // Should be $15.00
  }

  public function testMoneySubtraction(): void
  {
    $money1 = new Money(1000); // $10.00
    $money2 = new Money(500);  // $5.00

    $result = $money1->subtract($money2);

    $this->assertEquals(500, $result->getAmount()); // Should be $5.00
  }

  public function testMoneySubtractionWithInsufficientFunds(): void
  {
    $this->expectException(InsufficientFundsException::class);

    $money1 = new Money(500);  // $5.00
    $money2 = new Money(1000); // $10.00

    $money1->subtract($money2); // Attempt to subtract more than available
  }
}
