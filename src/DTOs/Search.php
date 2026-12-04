<?php

declare(strict_types=1);

namespace TheMealDbSDK\DTOs;

final class Search extends \SDKGenerator\Runtime\DTO
{
    public ?\TheMealDbSDK\Collections\Search\MealsCollection $meals;
}
