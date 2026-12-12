<?php

session_start();

require_once 'includes/auth.php';
require_once 'config/database.php';
require_once 'classes/RecipeManager.php';

$manager = new RecipeManager($pdo);
$cuisines = $manager->getCuisines();

$errors = [];

$name = '';
$type = 'Main Dish';
$description = '';
$ingredients = '';
$instructions = '';
$prepTime = '';
$servings = '';
$cuisineId = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $type = $_POST['type'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $ingredients = trim($_POST['ingredients'] ?? '');
    $instructions = trim($_POST['instructions'] ?? '');
    $prepTime = $_POST['prep_time'] ?? '';
    $servings = $_POST['servings'] ?? '';
    $cuisineId = $_POST['cuisine_id'] ?? '';

    // Validate recipe name
    if ($name === '' || mb_strlen($name) > 150) {
        $errors['name'] = 'Name is required and must be under 150 characters.';
    }

    // Validate recipe type
    if (!in_array($type, ['Main Dish', 'Dessert'], true)) {
        $errors['type'] = 'Please select a valid recipe type.';
    }

    // Validate description
    if ($description === '' || mb_strlen($description) > 500) {
        $errors['description'] = 'Description is required and must be under 500 characters.';
    }

    // Validate ingredients
    if ($ingredients === '') {
        $errors['ingredients'] = 'Ingredients are required.';
    }

    // Validate instructions
    if ($instructions === '') {
        $errors['instructions'] = 'Instructions are required.';
    }

    // Validate preparation time
    $prepValue = filter_var($prepTime, FILTER_VALIDATE_INT);

    if ($prepValue === false || $prepValue < 1 || $prepValue > 1440) {
        $errors['prep_time'] = 'Preparation time must be between 1 and 1440 minutes.';
    }

    // Validate servings
    $servingsValue = filter_var($servings, FILTER_VALIDATE_INT);

    if ($servingsValue === false || $servingsValue < 1 || $servingsValue > 100) {
        $errors['servings'] = 'Servings must be between 1 and 100.';
    }

    // Validate cuisine
    $cuisineValue = filter_var($cuisineId, FILTER_VALIDATE_INT);

    $validCuisineIds = array_map(
        'intval',
        array_column($cuisines, 'cuisine_id')
    );

    if ($cuisineValue === false ||
        !in_array($cuisineValue, $validCuisineIds, true)) {
        $errors['cuisine_id'] = 'Please select a valid cuisine.';
    }

    // Save recipe if no errors
    if (empty($errors)) {

        $manager->addRecipe([
            'name' => $name,
            'type' => $type,
            'description' => $description,
            'ingredients' => $ingredients,
            'instructions' => $instructions,
            'prep_time' => $prepValue,
            'servings' => $servingsValue,
            'cuisine_id' => $cuisineValue
        ]);

        header('Location: index.php');
        exit;
    }
}

function escapeAdd($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

?>

<?php require_once 'includes/header.php'; ?>

<h1>Add a Recipe</h1>

<form method="POST" action="add.php">

    <label>Recipe Name</label>
    <input type="text" name="name"
        value="<?= escapeAdd($name) ?>">

    <span class="error"><?= escapeAdd($errors['name'] ?? '') ?></span>

    <label>Recipe Type</label>

    <select name="type">
        <option value="Main Dish" <?= $type === 'Main Dish' ? 'selected' : '' ?>>
            Main Dish
        </option>

        <option value="Dessert" <?= $type === 'Dessert' ? 'selected' : '' ?>>
            Dessert
        </option>
    </select>

    <span class="error"><?= escapeAdd($errors['type'] ?? '') ?></span>

    <label>Description</label>
    <textarea name="description"><?= escapeAdd($description) ?></textarea>

    <span class="error"><?= escapeAdd($errors['description'] ?? '') ?></span>

    <label>Ingredients</label>
    <textarea name="ingredients"><?= escapeAdd($ingredients) ?></textarea>

    <span class="error"><?= escapeAdd($errors['ingredients'] ?? '') ?></span>

    <label>Instructions</label>
    <textarea name="instructions"><?= escapeAdd($instructions) ?></textarea>

    <span class="error"><?= escapeAdd($errors['instructions'] ?? '') ?></span>

    <label>Preparation Time (minutes)</label>
    <input type="number" name="prep_time"
        value="<?= escapeAdd($prepTime) ?>">

    <span class="error"><?= escapeAdd($errors['prep_time'] ?? '') ?></span>

    <label>Servings</label>
    <input type="number" name="servings"
        value="<?= escapeAdd($servings) ?>">

    <span class="error"><?= escapeAdd($errors['servings'] ?? '') ?></span>

    <label>Cuisine</label>

    <select name="cuisine_id">
        <option value="">Select Cuisine</option>

        <?php foreach ($cuisines as $cuisine): ?>
            <option
                value="<?= escapeAdd($cuisine['cuisine_id']) ?>"
                <?= $cuisineId == $cuisine['cuisine_id'] ? 'selected' : '' ?>
            >
                <?= escapeAdd($cuisine['cuisine_name']) ?>
            </option>
        <?php endforeach; ?>

    </select>

    <span class="error"><?= escapeAdd($errors['cuisine_id'] ?? '') ?></span>

    <button type="submit">Save Recipe</button>

</form>

<a href="index.php">Back to Recipes</a>

<?php require_once 'includes/footer.php'; ?>
