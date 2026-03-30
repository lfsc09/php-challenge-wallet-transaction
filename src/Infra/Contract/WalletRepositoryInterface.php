<?php

namespace App\Infra\Contract;

use App\Domain\Entity\Wallet;

interface WalletRepositoryInterface
{
  public function findByUserId(string $userId): Wallet;
  public function save(Wallet $wallet): void;
  public function delete(string $id): void;
}
