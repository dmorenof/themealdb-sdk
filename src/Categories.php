<?php

declare(strict_types=1);

namespace TheMealDbSDK;

final class Categories extends \TheMealDbSDK\ThemealdbComSDK
{
    /** GET /categories.php [operationId: getCategoriesPhp] */
    /**
     * GET /categories.php
     */
    public static function get(): \TheMealDbSDK\Responses\Categories\Get
    {
        return self::client()->resource(\TheMealDbSDK\Resources\Categories::class)->get();
    }
}
