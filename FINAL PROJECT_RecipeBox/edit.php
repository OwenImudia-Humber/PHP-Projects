<?php

session_start();

require_once 'includes/auth.php';
require_once 'config/database.php';
require_once 'classes/RecipeManager.php';

$manager = new RecipeManager($pdo);
$cuisines = $manager->getCuisines();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid recipe ID.");
}

$recipe = $manager->getRecipe($id);

if (!$recipe) {
    die("Recipe not found.");
}

$errors = [];

$name = $recipe['recipe_name'];
$type = $recipe['recipe_type'];
$description = $recipe['description'];
$ingredients = $recipe['ingredients'];
$instructions = $recipe['instructions'];
$prepTime = $recipe['prep_time'];
$servings = $recipe['servings'];
$cuisineId = $recipe['cuisine_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $type = $_POST['type'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $ingredients = trim($_POST['ingredients'] ?? '');
    $instructions = trim($_POST['instructions'] ?? '');
    $prepTime = $_POST['prep_time'] ?? '';
    $servings = $_POST['servings'] ?? '';
    $cuisineId = $_POST['cuisine_id'] ?? '';

    if ($name === '' || mb_strlen($name) > 150) {
        $errors['name'] = 'Enter a valid recipe name (maximum 150 characters).';
    }

    if (!in_array($type, ['Main Dish', 'Dessert'], true)) {
        $errors['type'] = 'Select a valid recipe type.';
    }

    if ($description === '' || mb_strlen($description) > 500) {
        $errors['description'] = 'Description is required (maximum 500 characters).';
    }

    if ($ingredients === '') {
        $errors['ingredients'] = 'Ingredients are required.';
    }

    if ($instructions === '') {
        $errors['instructions'] = 'Instructions are required.';
    }

    $prepValue = filter_var($prepTime, FILTER_VALIDATE_INT);

    if ($prepValue === false || $prepValue < 1 || $prepValue > 1440) {
        $errors['prep_time'] = 'Enter a preparation time between 1 and 1440.';
    }

    $servingsValue = filter_var($servings, FILTER_VALIDATE_INT);

    if ($servingsValue === false || $servingsValue < 1 || $servingsValue > 100) {
        $errors['servings'] = 'Enter servings between 1 and 100.';
    }

    $cuisineValue = filter_var($cuisineId, FILTER_VALIDATE_INT);

    $validCuisineIds = array_map(
        'intval',
        array_column($cuisines, 'cuisine_id')
    );

    if ($cuisineValue === false ||
        !in_array($cuisineValue, $validCuisineIds, true)) {
        $errors['cuisine_id'] = 'Select a valid cuisine.';
    }

    if (empty($errors)) {

        $manager->updateRecipe($id, [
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

function escapeEdit($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

?>

<?php require_once 'includes/header.php'; ?>

<h1>Edit Recipe</h1>

<form method="POST">

    <label>Recipe Name</label>
    <input type="text" name="name" value="<?= escapeEdit($name) ?>">
    <span class="error"><?= escapeEdit($errors['name'] ?? '') ?></span>

    <label>Recipe Type</label>
    <select name="type">
        <option value="Main Dish" <?= $type === 'Main Dish' ? 'selected' : '' ?>>Main Dish</option>
        <option value="Dessert" <?= $type === 'Dessert' ? 'selected' : '' ?>>Dessert</option>
    </select>
    <span class="error"><?= escapeEdit($errors['type'] ?? '') ?></span>

    <label>Description</label>
    <textarea name="description"><?= escapeEdit($description) ?></textarea>
    <span class="error"><?= escapeEdit($errors['description'] ?? '') ?></span>

    <label>Ingredients</label>
    <textarea name="ingredients"><?= escapeEdit($ingredients) ?></textarea>
    <span class="error"><?= escapeEdit($errors['ingredients'] ?? '') ?></span>

    <label>Instructions</label>
    <textarea name="instructions"><?= escapeEdit($instructions) ?></textarea>
    <span class="error"><?= escapeEdit($errors['instructions'] ?? '') ?></span>

    <label>Preparation Time</label>
    <input type="number" name="prep_time" value="<?= escapeEdit($prepTime) ?>">
    <span class="error"><?= escapeEdit($errors['prep_time'] ?? '') ?></span>

    <label>Servings</label>
    <input type="number" name="servings" value="<?= escapeEdit($servings) ?>">
    <span class="error"><?= escapeEdit($errors['servings'] ?? '') ?></span>

    <label>Cuisine</label>

    <select name="cuisine_id">
        <?php foreach ($cuisines as $cuisine): ?>
            <option
                value="<?= escapeEdit($cuisine['cuisine_id']) ?>"
                <?= $cuisineId == $cuisine['cuisine_id'] ? 'selected' : '' ?>
            >
                <?= escapeEdit($cuisine['cuisine_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <span class="error"><?= escapeEdit($errors['cuisine_id'] ?? '') ?></span>

    <button type="submit">Update Recipe</button>

</form>

<a href="index.php">Cancel</a>

<?php require_once 'includes/footer.php'; ?>
