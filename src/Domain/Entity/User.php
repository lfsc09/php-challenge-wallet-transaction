<?php

namespace App\Domain\Entity;

class User
{
  private ?string $walletId = null;

  public function __construct(
    private string $id,
    private string $name,
  ) {
    if (empty($id) || empty($name)) {
      throw new \InvalidArgumentException();
    }
  }

  public function getId(): string
  {
    return $this->id;
  }

  public function getWalletId(): ?string
  {
    return $this->walletId;
  }

  public function getName(): string
  {
    return $this->name;
  }

  public function setWalletId(?string $walletId): void
  {
    $this->walletId = $walletId;
  }
}
