# Dog CEO SDK for PHP: operations

11 operations. Each is a static method of a facade class (`DogCeoSDK\...`); configure the SDK once with `DogCeoSDK::configure()`, then call them. The same operations are available on a connection object: `Client::connect($configuration)->resource(Resources\...::class)`.

| Operation | HTTP | Path | Call |
| --- | --- | --- | --- |
| GET /breed/{breed}/images | GET | `/breed/{breed}/images` | `Breed\ByBreed\Images::get()` |
| GET /breed/{breed}/images/random | GET | `/breed/{breed}/images/random` | `Breed\ByBreed\Images\Random::get()` |
| GET /breed/{breed}/images/random/{count} | GET | `/breed/{breed}/images/random/{count}` | `Breed\ByBreed\Images\Random::getByCount()` |
| GET /breed/{breed}/list | GET | `/breed/{breed}/list` | `Breed\ByBreed\ListResource::get()` |
| GET /breed/{breed}/{subBreed}/images | GET | `/breed/{breed}/{subBreed}/images` | `Breed\ByBreed\BySubBreed\Images::get()` |
| GET /breed/{breed}/{subBreed}/images/random | GET | `/breed/{breed}/{subBreed}/images/random` | `Breed\ByBreed\BySubBreed\Images\Random::get()` |
| GET /breed/{breed}/{subBreed}/images/random/{count} | GET | `/breed/{breed}/{subBreed}/images/random/{count}` | `Breed\ByBreed\BySubBreed\Images\Random::getByCount()` |
| GET /breeds/image/random | GET | `/breeds/image/random` | `Breeds\Image\Random::get()` |
| GET /breeds/image/random/{count} | GET | `/breeds/image/random/{count}` | `Breeds\Image\Random::getByCount()` |
| GET /breeds/list | GET | `/breeds/list` | `Breeds\ListResource::get()` |
| GET /breeds/list/all | GET | `/breeds/list/all` | `Breeds\ListResource\All::get()` |
