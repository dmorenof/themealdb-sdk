<?php

declare(strict_types=1);

namespace TheMealDbSDK;

final class Lookup extends \TheMealDbSDK\ThemealdbComSDK
{
    /** GET /lookup.php [operationId: getLookupPhp] */
    /**
     * GET /lookup.php
     */
    public static function get(?\TheMealDbSDK\GetParams\Lookup $params = null): \TheMealDbSDK\DTOs\Search
    {
        return self::client()->resource(\TheMealDbSDK\Resources\Lookup::class)->get($params);
    }
}
