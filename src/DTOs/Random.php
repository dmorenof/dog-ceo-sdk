<?php

declare(strict_types=1);

namespace DogCeoSDK\DTOs;

final class Random extends \SDKGenerator\Runtime\DTO
{
    public mixed $message;
    public string $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'status' => is_string($value) ? $this->status = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
