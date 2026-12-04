<?php

declare(strict_types=1);

namespace TheMealDbSDK\GetParams;

final class Lookup extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'i' => 'i',
        ],
        'header' => [],
    ];

    public ?int $i;
}
