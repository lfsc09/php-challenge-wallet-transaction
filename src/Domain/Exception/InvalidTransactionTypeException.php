<?php

namespace App\Domain\Exception;

class InvalidTransactionTypeException extends \Exception
{
  public function __construct($message = "Invalid transaction type provided.", $code = 0, ?\Exception $previous = null)
  {
    parent::__construct($message, $code, $previous);
  }
}
