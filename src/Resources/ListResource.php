<?php

declare(strict_types=1);

namespace TheMealDbSDK\Resources;

final class ListResource extends \TheMealDbSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/list.php',
        'responseType' => '\\TheMealDbSDK\\DTOs\\Search',
    ];

    /**
     * GET /list.php
     */
    public function get(?\TheMealDbSDK\GetParams\ListResource $params = null): \TheMealDbSDK\DTOs\Search
    {
        /** @var \TheMealDbSDK\DTOs\Search $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }
}
