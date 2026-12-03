<?php

declare(strict_types=1);

namespace TheMealDbSDK;

final class Random extends \TheMealDbSDK\ThemealdbComSDK
{
    /** GET /random.php [operationId: getRandomPhp] */
    /**
     * GET /random.php
     */
    public static function get(): \TheMealDbSDK\DTOs\Search
    {
        return self::client()->resource(\TheMealDbSDK\Resources\Random::class)->get();
    }
}
