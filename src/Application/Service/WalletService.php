<?php

namespace App\Application\Service;

use App\Domain\ValueObject\Money;
use App\Domain\Exception\SameUserTransferException;
use App\Infra\Contract\IdempotencyStoreInterface;
use App\Infra\Contract\TransactionManagerInterface;
use App\Infra\Contract\TransactionRepositoryInterface;
use App\Infra\Contract\WalletRepositoryInterface;

class WalletService
{
  public function __construct(
    private WalletRepositoryInterface $walletRepo,
    private TransactionRepositoryInterface $txRepo,
    private TransactionManagerInterface $txManager,
    private IdempotencyStoreInterface $idempotency,
  ) {
  }

  public function getBalance(string $userId): int
  {
    $wallet = $this->walletRepo->findByUserId($userId);
    return $wallet->getBalance()->getAmount();
  }

  public function deposit(string $userId, int $amount, string $idempotencyKey): void
  {
    if ($this->idempotency->has($idempotencyKey)) {
      return;
    }

    $this->txManager->run(function () use ($userId, $amount, $idempotencyKey) {
      $wallet = $this->walletRepo->findByUserId($userId);
      $money = new Money($amount);
      $wallet->deposit($money);
      $this->walletRepo->save($wallet);
      $this->txRepo->createDeposit($userId, $money);
    });

    $this->idempotency->set($idempotencyKey, true);
  }

  public function withdraw(string $userId, int $amount, string $idempotencyKey): void
  {
    if ($this->idempotency->has($idempotencyKey)) {
      return;
    }

    $this->txManager->run(function () use ($userId, $amount, $idempotencyKey) {
      $wallet = $this->walletRepo->findByUserId($userId);
      $money = new Money($amount);
      $wallet->withdraw($money);
      $this->walletRepo->save($wallet);
      $this->txRepo->createWithdrawal($userId, $money);
    });

    $this->idempotency->set($idempotencyKey, true);
  }

  public function transfer(string $fromUserId, string $toUserId, int $amount, string $idempotencyKey): void
  {
    if ($this->idempotency->has($idempotencyKey)) {
      return;
    }

    $this->txManager->run(function () use ($fromUserId, $toUserId, $amount, $idempotencyKey) {

      if ($fromUserId === $toUserId) {
        throw new SameUserTransferException();
      }

      $fromWallet = $this->walletRepo->findByUserId($fromUserId);
      $toWallet = $this->walletRepo->findByUserId($toUserId);

      $money = new Money($amount);

      $fromWallet->withdraw($money);
      $toWallet->deposit($money);

      $this->walletRepo->save($fromWallet);
      $this->walletRepo->save($toWallet);

      $this->txRepo->createTransfer($fromUserId, $toUserId, $money);

      $this->idempotency->set($idempotencyKey, true);
    });
  }
}
