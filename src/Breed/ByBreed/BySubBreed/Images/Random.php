<?php

declare(strict_types=1);

namespace DogCeoSDK\Breed\ByBreed\BySubBreed\Images;

final class Random extends \DogCeoSDK\DogCeoSDK
{
    /** GET /breed/{breed}/{subBreed}/images/random [operationId: getBreedBreedSubBreedImagesRandom] */
    /**
     * GET /breed/{breed}/{subBreed}/images/random
     */
    public static function get(\DogCeoSDK\PathParams\Breed\ByBreed\BySubBreed\Images\Random $identifier): \DogCeoSDK\DTOs\Random
    {
        return self::client()->resource(\DogCeoSDK\Resources\Breed\ByBreed\BySubBreed\Images\Random::class)->get($identifier);
    }

    /** GET /breed/{breed}/{subBreed}/images/random/{count} [operationId: getBreedBreedSubBreedImagesRandomCount] */
    /**
     * GET /breed/{breed}/{subBreed}/images/random/{count}
     */
    public static function getByCount(\DogCeoSDK\PathParams\Breed\ByBreed\BySubBreed\Images\Random\ByCount $identifier): \DogCeoSDK\DTOs\Random
    {
        return self::client()->resource(\DogCeoSDK\Resources\Breed\ByBreed\BySubBreed\Images\Random::class)->getByCount($identifier);
    }
}
