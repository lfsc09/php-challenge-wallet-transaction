<?php

namespace App\Infra\Persistence\Memory;

use App\Domain\Entity\Wallet;
use App\Domain\Exception\UnexistentUserException;
use App\Infra\Contract\WalletRepositoryInterface;

class InMemoryWalletRepository implements WalletRepositoryInterface
{
  private array $wallets = [];

  public function findByUserId(string $userId): Wallet
  {
    foreach ($this->wallets as $wallet) {
      if ($wallet->getUserId() === $userId) {
        return $wallet;
      }
    }
    throw new UnexistentUserException();
  }

  public function save(Wallet $wallet): void
  {
    $this->wallets[$wallet->getId()] = $wallet;
  }

  public function delete(string $id): void
  {
    unset($this->wallets[$id]);
  }
}
