<?php

declare(strict_types=1);

namespace DogCeoSDK\PathParams\Breed\ByBreed\BySubBreed\Images\Random;

final class ByCount extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'breed',
        'count',
        'subBreed',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'breed' => 'breed',
            'count' => 'count',
            'subBreed' => 'subBreed',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $breed;
    public int $count;
    public string $subBreed;
}
