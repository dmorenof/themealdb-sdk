<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use TheMealDbSDK\Configuration;
use TheMealDbSDK\GetParams\Search as SearchParams;
use TheMealDbSDK\Search;
use TheMealDbSDK\ThemealdbComSDK;

ThemealdbComSDK::configure(new Configuration());

$params = new SearchParams();
$params->s = 'Arrabiata';
$result = Search::get($params);
foreach ($result->meals ?? [] as $meal) {
    echo $meal->strMeal, ' (', $meal->strCategory, ")\n";
}
