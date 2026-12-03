<?php

declare(strict_types=1);

namespace DogCeoSDK\Breeds;

final class ListResource extends \DogCeoSDK\DogCeoSDK
{
    /** GET /breeds/list [operationId: getBreedsList] */
    /**
     * GET /breeds/list
     */
    public static function get(): \DogCeoSDK\DTOs\Random
    {
        return self::client()->resource(\DogCeoSDK\Resources\Breeds\ListResource::class)->get();
    }
}
