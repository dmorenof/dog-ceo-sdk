<?php

declare(strict_types=1);

namespace DogCeoSDK\Responses\Errors\Breed\ByBreed\Images;

final class GetStatus404Response extends \SDKGenerator\Runtime\DTO
{
    public int $code;
    public string $message;
    public string $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'code' => is_int($value) ? $this->code = $value : parent::assignMember($name, $value),
            'message' => is_string($value) ? $this->message = $value : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
