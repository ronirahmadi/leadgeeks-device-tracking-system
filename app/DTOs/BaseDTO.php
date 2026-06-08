<?php

namespace App\DTOs;

abstract class BaseDTO
{
    abstract public static function fromArray(array $data): static;

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
