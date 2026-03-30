<?php

namespace App\Domain\Exception;

class UnexistentUserException extends \Exception
{
  public function __construct($message = "User does not exist.", $code = 0, ?\Exception $previous = null)
  {
    parent::__construct($message, $code, $previous);
  }
}
