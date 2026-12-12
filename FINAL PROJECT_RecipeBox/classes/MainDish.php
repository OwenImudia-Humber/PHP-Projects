<?php

require_once __DIR__ . '/Recipe.php';

class MainDish extends Recipe
{
    public function getRecipeType(): string
    {
        return 'Main Dish';
    }
}