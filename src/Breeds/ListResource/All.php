<?php

declare(strict_types=1);

namespace DogCeoSDK\Breeds\ListResource;

final class All extends \DogCeoSDK\DogCeoSDK
{
    /** GET /breeds/list/all [operationId: getBreedsListAll] */
    /**
     * GET /breeds/list/all
     */
    public static function get(): \DogCeoSDK\DTOs\Random
    {
        return self::client()->resource(\DogCeoSDK\Resources\Breeds\ListResource\All::class)->get();
    }
}
