<?php

declare(strict_types=1);

namespace DogCeoSDK\Breed\ByBreed\Images;

final class Random extends \DogCeoSDK\DogCeoSDK
{
    /** GET /breed/{breed}/images/random [operationId: getBreedBreedImagesRandom] */
    /**
     * GET /breed/{breed}/images/random
     */
    public static function get(string $breed): \DogCeoSDK\DTOs\Random
    {
        return self::client()->resource(\DogCeoSDK\Resources\Breed\ByBreed\Images\Random::class)->get($breed);
    }

    /** GET /breed/{breed}/images/random/{count} [operationId: getBreedBreedImagesRandomCount] */
    /**
     * GET /breed/{breed}/images/random/{count}
     */
    public static function getByCount(\DogCeoSDK\PathParams\Breed\ByBreed\Images\Random\ByCount $identifier): \DogCeoSDK\DTOs\Random
    {
        return self::client()->resource(\DogCeoSDK\Resources\Breed\ByBreed\Images\Random::class)->getByCount($identifier);
    }
}
