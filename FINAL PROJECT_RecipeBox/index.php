<?php

session_start();

require_once 'includes/auth.php';
require_once 'config/database.php';
require_once 'classes/Database.php';
require_once 'classes/RecipeManager.php';

$database = new Database($pdo);
$manager = new RecipeManager($database->getConnection());

$cuisines = $manager->getCuisines();

// Handle cuisine filter
$cuisineId = filter_input(INPUT_GET, 'cuisine_id', FILTER_VALIDATE_INT);

if ($cuisineId === false || $cuisineId === null || $cuisineId < 0) {
    $cuisineId = 0;
}

// Remember the selected filter
if (isset($_GET['cuisine_id'])) {
    setcookie('last_cuisine', (string)$cuisineId, [
        'expires' => time() + (86400 * 30),
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
} elseif (isset($_COOKIE['last_cuisine'])) {
    $savedCuisine = filter_var(
        $_COOKIE['last_cuisine'],
        FILTER_VALIDATE_INT
    );

    if ($savedCuisine !== false && $savedCuisine > 0) {
        $cuisineId = $savedCuisine;
    }
}

// Verify the cuisine exists
$validCuisineIds = array_column($cuisines, 'cuisine_id');

if ($cuisineId > 0 && !in_array($cuisineId, $validCuisineIds)) {
    $cuisineId = 0;
}

$recipes = $cuisineId > 0
    ? $manager->getRecipesByCuisine($cuisineId)
    : $manager->getAllRecipes();

function escape($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

?>

<?php require_once 'includes/header.php'; ?>

<h1>Recipe Box</h1>

<p>Welcome to your personal recipe collection.</p>

<a href="add.php">+ Add New Recipe</a>

<h2>Browse Recipes</h2>

<form method="GET" action="index.php">

    <label for="cuisine_id">Filter by cuisine:</label>

    <select name="cuisine_id" id="cuisine_id">

        <option value="0">All Cuisines</option>

        <?php foreach ($cuisines as $cuisine): ?>

            <option
                value="<?= escape($cuisine['cuisine_id']) ?>"
                <?= $cuisineId == $cuisine['cuisine_id'] ? 'selected' : '' ?>
            >
                <?= escape($cuisine['cuisine_name']) ?>
            </option>

        <?php endforeach; ?>

    </select>

    <button type="submit">Filter</button>

</form>

<?php if (empty($recipes)): ?>

    <p>No recipes found.</p>

<?php else: ?>

    <?php foreach ($recipes as $recipe): ?>

        <article class="recipe-card">

            <h3><?= escape($recipe['recipe_name']) ?></h3>

            <p><?= escape($recipe['description']) ?></p>

            <p>
                Type: <?= escape($recipe['recipe_type']) ?>
            </p>

            <p>
                Cuisine: <?= escape($recipe['cuisine_name']) ?>
            </p>

            <p>
                Preparation time:
                <?= escape($recipe['prep_time']) ?> minutes
            </p>

            <p>
                Servings: <?= escape($recipe['servings']) ?>
            </p>

            <a href="edit.php?id=<?= escape($recipe['recipe_id']) ?>">
                Edit
            </a>

            <a href="delete.php?id=<?= escape($recipe['recipe_id']) ?>">
                Delete
            </a>

        </article>

    <?php endforeach; ?>

<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
