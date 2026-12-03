<?php

declare(strict_types=1);

namespace TheMealDbSDK\Resources;

final class Filter extends \TheMealDbSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/filter.php',
        'responseType' => '\\TheMealDbSDK\\DTOs\\Search',
    ];

    /**
     * GET /filter.php
     */
    public function get(?\TheMealDbSDK\GetParams\Filter $params = null): \TheMealDbSDK\DTOs\Search
    {
        /** @var \TheMealDbSDK\DTOs\Search $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }
}
