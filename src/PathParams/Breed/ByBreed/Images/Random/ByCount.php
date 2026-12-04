<?php

declare(strict_types=1);

namespace DogCeoSDK\PathParams\Breed\ByBreed\Images\Random;

final class ByCount extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'breed',
        'count',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'breed' => 'breed',
            'count' => 'count',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $breed;
    public int $count;
}
