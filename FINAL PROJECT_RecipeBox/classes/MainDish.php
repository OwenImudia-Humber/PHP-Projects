<?php

require_once 'Recipe.php';

class MainDish extends Recipe
{
    public function getRecipeType(): string
    {
        return 'Main Dish';
    }
}