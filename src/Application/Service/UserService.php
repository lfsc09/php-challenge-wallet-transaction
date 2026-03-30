<?php

namespace App\Application\Service;

use App\Domain\Entity\User;
use App\Domain\Entity\Wallet;
use App\Domain\ValueObject\Money;
use App\Infra\Contract\UserRepositoryInterface;
use App\Infra\Contract\WalletRepositoryInterface;
use Ramsey\Uuid\Uuid;

class UserService
{
  public function __construct(
    private UserRepositoryInterface $userRepo,
    private WalletRepositoryInterface $walletRepo,
  ) {
  }

  public function getUserById(string $userId): ?User
  {
    return $this->userRepo->findById($userId);
  }

  public function createUser(string $name): User
  {
    $userId = Uuid::uuid4()->toString();
    $user = new User($userId, $name);
    $this->userRepo->save($user);

    $walletId = Uuid::uuid4()->toString();
    $this->walletRepo->save(
      new Wallet(
        $walletId,
        $userId,
        new Money(0),
      ),
    );

    $user->setWalletId($walletId);

    return $user;
  }
}
