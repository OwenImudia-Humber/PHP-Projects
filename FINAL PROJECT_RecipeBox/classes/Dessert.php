<?php

require_once __DIR__ . '/Recipe.php';

class Dessert extends Recipe
{
    public function getRecipeType(): string
    {
        return 'Dessert';
    }
}