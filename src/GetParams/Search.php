<?php

declare(strict_types=1);

namespace TheMealDbSDK\GetParams;

final class Search extends \Dmorenof\SdkRuntime\DTO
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
