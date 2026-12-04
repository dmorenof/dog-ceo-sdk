<?php

declare(strict_types=1);

namespace DogCeoSDK\PathParams\Breed\ByBreed\BySubBreed\Images;

final class Random extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'breed',
        'subBreed',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'breed' => 'breed',
            'subBreed' => 'subBreed',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $breed;
    public string $subBreed;
}
