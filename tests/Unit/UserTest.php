<?php

use App\Domain\Entity\User;
use App\Domain\Entity\Wallet;
use App\Domain\ValueObject\Money;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

final class UserTest extends TestCase
{
  public function testUserCreation(): void
  {
    $user = new User(
      Uuid::uuid4()->toString(),
      'John Doe',
    );

    $this->assertEquals('John Doe', $user->getName());
    $this->assertNotNull($user->getId());
  }

  public function testUserWalletAssociation(): void
  {
    $user = new User(
      Uuid::uuid4()->toString(),
      'Jane Doe',
    );

    $wallet = new Wallet(
      Uuid::uuid4()->toString(),
      $user->getId(),
      new Money(0),
    );

    $user->setWalletId($wallet->getId());

    $this->assertEquals($wallet->getId(), $user->getWalletId());
  }

  public function testUserCreationWithEmptyId(): void
  {
    $this->expectException(InvalidArgumentException::class);

    new User(
      '', // Empty ID
      'John Doe',
    );
  }

  public function testUserCreationWithEmptyName(): void
  {
    $this->expectException(InvalidArgumentException::class);

    new User(
      Uuid::uuid4()->toString(),
      '', // Empty name
    );
  }
}
