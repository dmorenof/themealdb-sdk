<?php

declare(strict_types=1);

namespace TheMealDbSDK\Collections\Search;

/** @extends \SDKGenerator\Runtime\TypedArray<\TheMealDbSDK\DTOs\Search\MealsDTO> */
final class MealsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \TheMealDbSDK\DTOs\Search\MealsDTO::class;
}
