<?php

namespace App\Domain\Exception;

class SameUserTransferException extends \Exception
{
  public function __construct($message = "Cannot transfer to the same user.", $code = 0, ?\Exception $previous = null)
  {
    parent::__construct($message, $code, $previous);
  }
}
