<?php

namespace App\Infra\Contract;

use App\Domain\Entity\User;

interface UserRepositoryInterface
{
  public function findById(string $id): User;
  public function findByEmail(string $email): User;
  public function save(User $user): void;
  public function delete(string $id): void;
}
