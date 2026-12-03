<?php

declare(strict_types=1);

namespace DogCeoSDK\Breed\ByBreed;

final class Images extends \DogCeoSDK\DogCeoSDK
{
    /** GET /breed/{breed}/images [operationId: getBreedBreedImages] */
    /**
     * GET /breed/{breed}/images
     */
    public static function get(string $breed): \DogCeoSDK\DTOs\Random
    {
        return self::client()->resource(\DogCeoSDK\Resources\Breed\ByBreed\Images::class)->get($breed);
    }
}
