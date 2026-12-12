<?php

require_once 'Recipe.php';

class Dessert extends Recipe
{
    public function getRecipeType(): string
    {
        return 'Dessert';
    }
}