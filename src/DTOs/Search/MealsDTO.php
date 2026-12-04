<?php

declare(strict_types=1);

namespace TheMealDbSDK\DTOs\Search;

final class MealsDTO extends \SDKGenerator\Runtime\DTO
{
    public ?string $dateModified;
    public string $idIngredient;
    public string $idMeal;
    public ?string $strArea;
    public string $strCategory;
    public string $strCountry;
    public mixed $strCreativeCommonsConfirmed;
    public string $strDescription;
    public mixed $strImageSource;
    public string $strIngredient;
    public string $strIngredient1;
    public string $strIngredient10;
    public string $strIngredient11;
    public string $strIngredient12;
    public string $strIngredient13;
    public string $strIngredient14;
    public string $strIngredient15;
    public ?string $strIngredient16;
    public ?string $strIngredient17;
    public ?string $strIngredient18;
    public ?string $strIngredient19;
    public string $strIngredient2;
    public ?string $strIngredient20;
    public string $strIngredient3;
    public string $strIngredient4;
    public string $strIngredient5;
    public string $strIngredient6;
    public string $strIngredient7;
    public string $strIngredient8;
    public string $strIngredient9;
    public string $strInstructions;
    public string $strMeal;
    public mixed $strMealAlternate;
    public string $strMealThumb;
    public string $strMeasure1;
    public string $strMeasure10;
    public string $strMeasure11;
    public string $strMeasure12;
    public string $strMeasure13;
    public string $strMeasure14;
    public string $strMeasure15;
    public ?string $strMeasure16;
    public ?string $strMeasure17;
    public ?string $strMeasure18;
    public ?string $strMeasure19;
    public string $strMeasure2;
    public ?string $strMeasure20;
    public string $strMeasure3;
    public string $strMeasure4;
    public string $strMeasure5;
    public string $strMeasure6;
    public string $strMeasure7;
    public string $strMeasure8;
    public string $strMeasure9;
    public ?string $strSource;
    public ?string $strTags;
    public string $strThumb;
    public mixed $strType;
    public string $strYoutube;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'dateModified' => $value === null || is_string($value) ? $this->dateModified = $value : parent::assignMember($name, $value),
            'idIngredient' => is_string($value) ? $this->idIngredient = $value : parent::assignMember($name, $value),
            'idMeal' => is_string($value) ? $this->idMeal = $value : parent::assignMember($name, $value),
            'strArea' => $value === null || is_string($value) ? $this->strArea = $value : parent::assignMember($name, $value),
            'strCategory' => is_string($value) ? $this->strCategory = $value : parent::assignMember($name, $value),
            'strCountry' => is_string($value) ? $this->strCountry = $value : parent::assignMember($name, $value),
            'strDescription' => is_string($value) ? $this->strDescription = $value : parent::assignMember($name, $value),
            'strIngredient' => is_string($value) ? $this->strIngredient = $value : parent::assignMember($name, $value),
            'strIngredient1' => is_string($value) ? $this->strIngredient1 = $value : parent::assignMember($name, $value),
            'strIngredient10' => is_string($value) ? $this->strIngredient10 = $value : parent::assignMember($name, $value),
            'strIngredient11' => is_string($value) ? $this->strIngredient11 = $value : parent::assignMember($name, $value),
            'strIngredient12' => is_string($value) ? $this->strIngredient12 = $value : parent::assignMember($name, $value),
            'strIngredient13' => is_string($value) ? $this->strIngredient13 = $value : parent::assignMember($name, $value),
            'strIngredient14' => is_string($value) ? $this->strIngredient14 = $value : parent::assignMember($name, $value),
            'strIngredient15' => is_string($value) ? $this->strIngredient15 = $value : parent::assignMember($name, $value),
            'strIngredient16' => $value === null || is_string($value) ? $this->strIngredient16 = $value : parent::assignMember($name, $value),
            'strIngredient17' => $value === null || is_string($value) ? $this->strIngredient17 = $value : parent::assignMember($name, $value),
            'strIngredient18' => $value === null || is_string($value) ? $this->strIngredient18 = $value : parent::assignMember($name, $value),
            'strIngredient19' => $value === null || is_string($value) ? $this->strIngredient19 = $value : parent::assignMember($name, $value),
            'strIngredient2' => is_string($value) ? $this->strIngredient2 = $value : parent::assignMember($name, $value),
            'strIngredient20' => $value === null || is_string($value) ? $this->strIngredient20 = $value : parent::assignMember($name, $value),
            'strIngredient3' => is_string($value) ? $this->strIngredient3 = $value : parent::assignMember($name, $value),
            'strIngredient4' => is_string($value) ? $this->strIngredient4 = $value : parent::assignMember($name, $value),
            'strIngredient5' => is_string($value) ? $this->strIngredient5 = $value : parent::assignMember($name, $value),
            'strIngredient6' => is_string($value) ? $this->strIngredient6 = $value : parent::assignMember($name, $value),
            'strIngredient7' => is_string($value) ? $this->strIngredient7 = $value : parent::assignMember($name, $value),
            'strIngredient8' => is_string($value) ? $this->strIngredient8 = $value : parent::assignMember($name, $value),
            'strIngredient9' => is_string($value) ? $this->strIngredient9 = $value : parent::assignMember($name, $value),
            'strInstructions' => is_string($value) ? $this->strInstructions = $value : parent::assignMember($name, $value),
            'strMeal' => is_string($value) ? $this->strMeal = $value : parent::assignMember($name, $value),
            'strMealThumb' => is_string($value) ? $this->strMealThumb = $value : parent::assignMember($name, $value),
            'strMeasure1' => is_string($value) ? $this->strMeasure1 = $value : parent::assignMember($name, $value),
            'strMeasure10' => is_string($value) ? $this->strMeasure10 = $value : parent::assignMember($name, $value),
            'strMeasure11' => is_string($value) ? $this->strMeasure11 = $value : parent::assignMember($name, $value),
            'strMeasure12' => is_string($value) ? $this->strMeasure12 = $value : parent::assignMember($name, $value),
            'strMeasure13' => is_string($value) ? $this->strMeasure13 = $value : parent::assignMember($name, $value),
            'strMeasure14' => is_string($value) ? $this->strMeasure14 = $value : parent::assignMember($name, $value),
            'strMeasure15' => is_string($value) ? $this->strMeasure15 = $value : parent::assignMember($name, $value),
            'strMeasure16' => $value === null || is_string($value) ? $this->strMeasure16 = $value : parent::assignMember($name, $value),
            'strMeasure17' => $value === null || is_string($value) ? $this->strMeasure17 = $value : parent::assignMember($name, $value),
            'strMeasure18' => $value === null || is_string($value) ? $this->strMeasure18 = $value : parent::assignMember($name, $value),
            'strMeasure19' => $value === null || is_string($value) ? $this->strMeasure19 = $value : parent::assignMember($name, $value),
            'strMeasure2' => is_string($value) ? $this->strMeasure2 = $value : parent::assignMember($name, $value),
            'strMeasure20' => $value === null || is_string($value) ? $this->strMeasure20 = $value : parent::assignMember($name, $value),
            'strMeasure3' => is_string($value) ? $this->strMeasure3 = $value : parent::assignMember($name, $value),
            'strMeasure4' => is_string($value) ? $this->strMeasure4 = $value : parent::assignMember($name, $value),
            'strMeasure5' => is_string($value) ? $this->strMeasure5 = $value : parent::assignMember($name, $value),
            'strMeasure6' => is_string($value) ? $this->strMeasure6 = $value : parent::assignMember($name, $value),
            'strMeasure7' => is_string($value) ? $this->strMeasure7 = $value : parent::assignMember($name, $value),
            'strMeasure8' => is_string($value) ? $this->strMeasure8 = $value : parent::assignMember($name, $value),
            'strMeasure9' => is_string($value) ? $this->strMeasure9 = $value : parent::assignMember($name, $value),
            'strSource' => $value === null || is_string($value) ? $this->strSource = $value : parent::assignMember($name, $value),
            'strTags' => $value === null || is_string($value) ? $this->strTags = $value : parent::assignMember($name, $value),
            'strThumb' => is_string($value) ? $this->strThumb = $value : parent::assignMember($name, $value),
            'strYoutube' => is_string($value) ? $this->strYoutube = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
