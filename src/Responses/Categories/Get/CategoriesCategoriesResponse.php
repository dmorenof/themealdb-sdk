<?php

declare(strict_types=1);

namespace TheMealDbSDK\Responses\Categories\Get;

final class CategoriesCategoriesResponse extends \SDKGenerator\Runtime\DTO
{
    public string $idCategory;
    public string $strCategory;
    public string $strCategoryDescription;
    public string $strCategoryThumb;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'idCategory' => is_string($value) ? $this->idCategory = $value : parent::assignMember($name, $value),
            'strCategory' => is_string($value) ? $this->strCategory = $value : parent::assignMember($name, $value),
            'strCategoryDescription' => is_string($value) ? $this->strCategoryDescription = $value : parent::assignMember($name, $value),
            'strCategoryThumb' => is_string($value) ? $this->strCategoryThumb = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
