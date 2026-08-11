<?php

namespace App\Exceptions;

use Exception;

// Exception untuk kegagalan yang sudah diantisipasi dan punya HTTP status code sendiri
class ApiException extends Exception
{
    public function __construct(string $message, private int $status = 400)
    {
        parent::__construct($message, $status);
    }

    // Mengembalikan HTTP status code yang harus dipakai pada response
    public function status(): int
    {
        return $this->status;
    }
}
