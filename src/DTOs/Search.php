<?php

declare(strict_types=1);

namespace TheMealDbSDK\DTOs;

final class Search extends \Dmorenof\SdkRuntime\DTO
{
    public ?\TheMealDbSDK\Collections\Search\MealsCollection $meals;
}
