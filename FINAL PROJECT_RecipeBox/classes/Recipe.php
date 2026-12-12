<?php

abstract class Recipe
{
    protected string $name;
    protected string $description;
    protected int $prepTime;
    protected int $servings;

    public function __construct(
        string $name,
        string $description,
        int $prepTime,
        int $servings
    ) {
        $this->name = $name;
        $this->description = $description;
        $this->prepTime = $prepTime;
        $this->servings = $servings;
    }

    abstract public function getRecipeType(): string;

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPrepTime(): int
    {
        return $this->prepTime;
    }

    public function getServings(): int
    {
        return $this->servings;
    }
}