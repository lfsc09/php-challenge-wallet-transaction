<?php

namespace App\Infra\Persistence\Memory;

use App\Domain\Entity\User;
use App\Domain\Exception\UnexistentUserException;
use App\Infra\Contract\UserRepositoryInterface;

class InMemoryUserRepository implements UserRepositoryInterface
{
  private array $users = [];

  public function findById(string $id): User
  {
    if (!isset($this->users[$id])) {
      throw new UnexistentUserException();
    }
    return $this->users[$id];
  }

  public function findByEmail(string $email): User
  {
    foreach ($this->users as $user) {
      if ($user->getEmail() === $email) {
        return $user;
      }
    }
    throw new UnexistentUserException();
  }

  public function save(User $user): void
  {
    $this->users[$user->getId()] = $user;
  }

  public function delete(string $id): void
  {
    unset($this->users[$id]);
  }
}
