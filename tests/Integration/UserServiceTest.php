<?php

use App\Application\Service\UserService;
use App\Domain\Exception\UnexistentUserException;
use App\Infra\Persistence\Memory\InMemoryUserRepository;
use App\Infra\Persistence\Memory\InMemoryWalletRepository;
use PHPUnit\Framework\TestCase;

final class UserServiceTest extends TestCase
{
  protected InMemoryUserRepository $userRepo;
  protected InMemoryWalletRepository $walletRepo;

  protected function setUp(): void
  {
    parent::setUp();
    $this->userRepo = new InMemoryUserRepository();
    $this->walletRepo = new InMemoryWalletRepository();
  }

  public function testGetUserById(): void
  {
    $userService = new UserService(
      $this->userRepo,
      $this->walletRepo,
    );

    $createdUser = $userService->createUser('John Doe');
    $this->assertNotNull($createdUser);
    
    $user = $userService->getUserById($createdUser->getId());
    
    $this->assertNotNull($user);
    $this->assertEquals($createdUser->getId(), $user->getId());
  }

  public function testCreateUser(): void
  {
    $userService = new UserService(
      $this->userRepo,
      $this->walletRepo,
    );

    $user = $userService->createUser('Jane Doe');
    
    $this->assertNotNull($user);
    $this->assertEquals('Jane Doe', $user->getName());
    $this->assertNotNull($user->getWalletId());
  }

  public function testGetUserByIdNotFound(): void
  {
    $userService = new UserService(
      $this->userRepo,
      $this->walletRepo,
    );

    $this->expectException(UnexistentUserException::class);
    $userService->getUserById('non-existent-id');
  }
}
