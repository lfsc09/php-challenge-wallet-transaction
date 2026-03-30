<?php

use App\Application\Service\UserService;
use App\Application\Service\WalletService;
use App\Domain\Exception\InsufficientFundsException;
use App\Domain\Exception\SameUserTransferException;
use App\Domain\Exception\UnexistentUserException;
use App\Infra\Idempotency\InMemoryIdempotencyStore;
use App\Infra\Persistence\Memory\InMemoryTransactionRepository;
use App\Infra\Persistence\Memory\InMemoryUserRepository;
use App\Infra\Persistence\Memory\InMemoryWalletRepository;
use App\Infra\Support\TransactionManager;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

final class WalletServiceTest extends TestCase
{
  protected InMemoryUserRepository $userRepo;
  protected InMemoryWalletRepository $walletRepo;
  protected InMemoryTransactionRepository $txRepo;
  protected TransactionManager $txManager;
  protected array $txManagerStorage;
  protected InMemoryIdempotencyStore $idempotency;

  protected function setUp(): void
  {
    parent::setUp();
    $this->userRepo = new InMemoryUserRepository();
    $this->walletRepo = new InMemoryWalletRepository();
    $this->txRepo = new InMemoryTransactionRepository();
    $this->txManagerStorage = [];
    $this->txManager = new TransactionManager(
      $this->txManagerStorage,
    );
    $this->idempotency = new InMemoryIdempotencyStore();
  }

  public function testGetBalance(): void
  {
    $userService = new UserService($this->userRepo, $this->walletRepo);
    $user = $userService->createUser('user1');

    $walletService = new WalletService(
      $this->walletRepo,
      $this->txRepo,
      $this->txManager,
      $this->idempotency,
    );
    $walletService->deposit($user->getId(), 1000, Uuid::uuid4()->toString());
    $balance = $walletService->getBalance($user->getId());

    $this->assertEquals(1000, $balance);
  }

  public function testGetBalanceForNonExistingUser(): void
  {
    $walletService = new WalletService(
      $this->walletRepo,
      $this->txRepo,
      $this->txManager,
      $this->idempotency,
    );

    $this->expectException(UnexistentUserException::class);
    $walletService->getBalance('non-existing-user');
  }

  public function testDeposit(): void
  {
    $userService = new UserService($this->userRepo, $this->walletRepo);
    $user = $userService->createUser('user1');

    $walletService = new WalletService(
      $this->walletRepo,
      $this->txRepo,
      $this->txManager,
      $this->idempotency,
    );
    $walletService->deposit($user->getId(), 1000, Uuid::uuid4()->toString());
    $balance = $walletService->getBalance($user->getId());

    $this->assertEquals(1000, $balance);
  }

  public function testDepositIdempotency(): void
  {
    $userService = new UserService($this->userRepo, $this->walletRepo);
    $user = $userService->createUser('user1');

    $walletService = new WalletService(
      $this->walletRepo,
      $this->txRepo,
      $this->txManager,
      $this->idempotency,
    );
    $idempotencyKey = Uuid::uuid4()->toString();
    $walletService->deposit($user->getId(), 1000, $idempotencyKey);
    $walletService->deposit($user->getId(), 1000, $idempotencyKey); // Should be ignored
    $balance = $walletService->getBalance($user->getId());

    $this->assertEquals(1000, $balance);
  }

  public function testDepositForNonExistingUser(): void
  {
    $walletService = new WalletService(
      $this->walletRepo,
      $this->txRepo,
      $this->txManager,
      $this->idempotency,
    );

    $this->expectException(UnexistentUserException::class);
    $walletService->deposit('non-existing-user', 1000, Uuid::uuid4()->toString());
  }

  public function testWithdraw(): void
  {
    $userService = new UserService($this->userRepo, $this->walletRepo);
    $user = $userService->createUser('user1');

    $walletService = new WalletService(
      $this->walletRepo,
      $this->txRepo,
      $this->txManager,
      $this->idempotency,
    );
    $walletService->deposit($user->getId(), 1000, Uuid::uuid4()->toString());
    $walletService->withdraw($user->getId(), 500, Uuid::uuid4()->toString());
    $balance = $walletService->getBalance($user->getId());

    $this->assertEquals(500, $balance);
  }

  public function testWithdrawIdempotency(): void
  {
    $userService = new UserService($this->userRepo, $this->walletRepo);
    $user = $userService->createUser('user1');

    $walletService = new WalletService(
      $this->walletRepo,
      $this->txRepo,
      $this->txManager,
      $this->idempotency,
    );
    $walletService->deposit($user->getId(), 1000, Uuid::uuid4()->toString());
    $idempotencyKey = Uuid::uuid4()->toString();
    $walletService->withdraw($user->getId(), 500, $idempotencyKey);
    $walletService->withdraw($user->getId(), 500, $idempotencyKey); // Should be ignored
    $balance = $walletService->getBalance($user->getId());

    $this->assertEquals(500, $balance);
  }

  public function testWithdrawForNonExistingUser(): void
  {
    $walletService = new WalletService(
      $this->walletRepo,
      $this->txRepo,
      $this->txManager,
      $this->idempotency,
    );

    $this->expectException(UnexistentUserException::class);
    $walletService->withdraw('non-existing-user', 500, Uuid::uuid4()->toString());
  }

  public function testWithdrawInsufficientFunds(): void
  {
    $userService = new UserService($this->userRepo, $this->walletRepo);
    $user = $userService->createUser('user1');

    $walletService = new WalletService(
      $this->walletRepo,
      $this->txRepo,
      $this->txManager,
      $this->idempotency,
    );
    $walletService->deposit($user->getId(), 1000, Uuid::uuid4()->toString());

    $this->expectException(InsufficientFundsException::class);
    $walletService->withdraw($user->getId(), 1500, Uuid::uuid4()->toString());
  }

  public function testTransfer(): void
  {
    $userService = new UserService($this->userRepo, $this->walletRepo);
    $user1 = $userService->createUser('user1');
    $user2 = $userService->createUser('user2');

    $walletService = new WalletService(
      $this->walletRepo,
      $this->txRepo,
      $this->txManager,
      $this->idempotency,
    );
    $walletService->deposit($user1->getId(), 1000, Uuid::uuid4()->toString());
    $walletService->transfer($user1->getId(), $user2->getId(), 500, Uuid::uuid4()->toString());

    $balance1 = $walletService->getBalance($user1->getId());
    $balance2 = $walletService->getBalance($user2->getId());

    $this->assertEquals(500, $balance1);
    $this->assertEquals(500, $balance2);
  }

  public function testTransferIdempotency(): void
  {
    $userService = new UserService($this->userRepo, $this->walletRepo);
    $user1 = $userService->createUser('user1');
    $user2 = $userService->createUser('user2');

    $walletService = new WalletService(
      $this->walletRepo,
      $this->txRepo,
      $this->txManager,
      $this->idempotency,
    );
    $walletService->deposit($user1->getId(), 1000, Uuid::uuid4()->toString());
    $idempotencyKey = Uuid::uuid4()->toString();
    $walletService->transfer($user1->getId(), $user2->getId(), 500, $idempotencyKey);
    $walletService->transfer($user1->getId(), $user2->getId(), 500, $idempotencyKey); // Should be ignored

    $balance1 = $walletService->getBalance($user1->getId());
    $balance2 = $walletService->getBalance($user2->getId());

    $this->assertEquals(500, $balance1);
    $this->assertEquals(500, $balance2);
  }

  public function testTransferToSameUser(): void
  {
    $userService = new UserService($this->userRepo, $this->walletRepo);
    $user = $userService->createUser('user1');

    $walletService = new WalletService(
      $this->walletRepo,
      $this->txRepo,
      $this->txManager,
      $this->idempotency,
    );
    $walletService->deposit($user->getId(), 1000, Uuid::uuid4()->toString());

    $this->expectException(SameUserTransferException::class);
    $walletService->transfer($user->getId(), $user->getId(), 500, Uuid::uuid4()->toString());
  }
}
