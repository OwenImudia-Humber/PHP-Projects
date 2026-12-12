<?php

class RecipeManager
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Retrieve all recipes
    public function getAllRecipes(): array
    {
        $sql = "SELECT recipes.*, cuisines.cuisine_name
                FROM recipes
                JOIN cuisines
                ON recipes.cuisine_id = cuisines.cuisine_id
                ORDER BY recipes.recipe_name";

        return $this->pdo->query($sql)->fetchAll();
    }

    // Retrieve recipes by cuisine
    public function getRecipesByCuisine(int $cuisineId): array
    {
        $sql = "SELECT recipes.*, cuisines.cuisine_name
                FROM recipes
                JOIN cuisines
                ON recipes.cuisine_id = cuisines.cuisine_id
                WHERE recipes.cuisine_id = :cuisine_id
                ORDER BY recipes.recipe_name";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'cuisine_id' => $cuisineId
        ]);

        return $statement->fetchAll();
    }

    // Retrieve one recipe
    public function getRecipe(int $id): array|false
    {
        $sql = "SELECT * FROM recipes WHERE recipe_id = :id";

        $statement = $this->pdo->prepare($sql);
        $statement->execute(['id' => $id]);

        return $statement->fetch();
    }

    // Retrieve cuisines
    public function getCuisines(): array
    {
        return $this->pdo
            ->query("SELECT * FROM cuisines ORDER BY cuisine_name")
            ->fetchAll();
    }

    // Add recipe
    public function addRecipe(array $data): bool
    {
        $sql = "INSERT INTO recipes
                (recipe_name, recipe_type, description, ingredients,
                instructions, prep_time, servings, cuisine_id)
                VALUES
                (:name, :type, :description, :ingredients,
                :instructions, :prep_time, :servings, :cuisine_id)";

        $statement = $this->pdo->prepare($sql);

        return $statement->execute($data);
    }

    // Update recipe
    public function updateRecipe(int $id, array $data): bool
    {
        $data['id'] = $id;

        $sql = "UPDATE recipes SET
                recipe_name = :name,
                recipe_type = :type,
                description = :description,
                ingredients = :ingredients,
                instructions = :instructions,
                prep_time = :prep_time,
                servings = :servings,
                cuisine_id = :cuisine_id
                WHERE recipe_id = :id";

        $statement = $this->pdo->prepare($sql);

        return $statement->execute($data);
    }

    // Delete recipe
    public function deleteRecipe(int $id): bool
    {
        $sql = "DELETE FROM recipes WHERE recipe_id = :id";

        $statement = $this->pdo->prepare($sql);
        return $statement->execute(['id' => $id]);
    }
}