<?php

declare(strict_types=1);

namespace DogCeoSDK\Breed\ByBreed;

final class ListResource extends \DogCeoSDK\DogCeoSDK
{
    /** GET /breed/{breed}/list [operationId: getBreedBreedList] */
    /**
     * GET /breed/{breed}/list
     */
    public static function get(string $breed): \DogCeoSDK\DTOs\Random
    {
        return self::client()->resource(\DogCeoSDK\Resources\Breed\ByBreed\ListResource::class)->get($breed);
    }
}
