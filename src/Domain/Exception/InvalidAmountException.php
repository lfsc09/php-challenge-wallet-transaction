<?php

namespace App\Domain\Exception;

class InvalidAmountException extends \Exception
{
  public function __construct($message = "Invalid amount provided.", $code = 0, ?\Exception $previous = null)
  {
    parent::__construct($message, $code, $previous);
  }
}
