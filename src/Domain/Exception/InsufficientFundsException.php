<?php

namespace App\Domain\Exception;

class InsufficientFundsException extends \Exception
{
  public function __construct($message = "Insufficient funds in the account.", $code = 0, ?\Exception $previous = null)
  {
    parent::__construct($message, $code, $previous);
  }
}
