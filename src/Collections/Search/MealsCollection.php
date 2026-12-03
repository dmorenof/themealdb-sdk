<?php

declare(strict_types=1);

namespace TheMealDbSDK\Collections\Search;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\TheMealDbSDK\DTOs\Search\MealsDTO> */
final class MealsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \TheMealDbSDK\DTOs\Search\MealsDTO::class;
}
