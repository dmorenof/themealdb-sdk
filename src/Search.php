<?php

declare(strict_types=1);

namespace TheMealDbSDK;

final class Search extends \TheMealDbSDK\ThemealdbComSDK
{
    /** GET /search.php [operationId: getSearchPhp] */
    /**
     * GET /search.php
     */
    public static function get(?\TheMealDbSDK\GetParams\Search $params = null): \TheMealDbSDK\DTOs\Search
    {
        return self::client()->resource(\TheMealDbSDK\Resources\Search::class)->get($params);
    }
}
