<?php

declare(strict_types=1);

namespace DogCeoSDK\Breed\ByBreed\BySubBreed;

final class Images extends \DogCeoSDK\DogCeoSDK
{
    /** GET /breed/{breed}/{subBreed}/images [operationId: getBreedBreedSubBreedImages] */
    /**
     * GET /breed/{breed}/{subBreed}/images
     */
    public static function get(\DogCeoSDK\PathParams\Breed\ByBreed\BySubBreed\Images $identifier): \DogCeoSDK\DTOs\Random
    {
        return self::client()->resource(\DogCeoSDK\Resources\Breed\ByBreed\BySubBreed\Images::class)->get($identifier);
    }
}
