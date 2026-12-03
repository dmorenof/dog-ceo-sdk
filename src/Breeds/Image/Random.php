<?php

declare(strict_types=1);

namespace DogCeoSDK\Breeds\Image;

final class Random extends \DogCeoSDK\DogCeoSDK
{
    /** GET /breeds/image/random [operationId: getBreedsImageRandom] */
    /**
     * GET /breeds/image/random
     */
    public static function get(): \DogCeoSDK\DTOs\Random
    {
        return self::client()->resource(\DogCeoSDK\Resources\Breeds\Image\Random::class)->get();
    }

    /** GET /breeds/image/random/{count} [operationId: getBreedsImageRandomCount] */
    /**
     * GET /breeds/image/random/{count}
     */
    public static function getByCount(int $count): \DogCeoSDK\DTOs\Random
    {
        return self::client()->resource(\DogCeoSDK\Resources\Breeds\Image\Random::class)->getByCount($count);
    }
}
