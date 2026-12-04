<?php

declare(strict_types=1);

namespace TheMealDbSDK\GetParams;

final class Search extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'f' => 'f',
            's' => 's',
        ],
        'header' => [],
    ];

    public ?string $f;
    public ?string $s;
}
