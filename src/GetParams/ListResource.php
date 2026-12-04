<?php

declare(strict_types=1);

namespace TheMealDbSDK\GetParams;

final class ListResource extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'a' => 'a',
            'c' => 'c',
            'i' => 'i',
        ],
        'header' => [],
    ];

    public ?string $a;
    public ?string $c;
    public ?string $i;
}
