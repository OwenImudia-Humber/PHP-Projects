
<?php

session_start();

require_once 'includes/auth.php';
require_once 'config/database.php';
require_once 'classes/RecipeManager.php';

$manager = new RecipeManager($pdo);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid recipe ID.");
}

$recipe = $manager->getRecipe($id);

if (!$recipe) {
    die("Recipe not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $manager->deleteRecipe($id);

    header('Location: index.php');
    exit;
}

function escapeDelete($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

?>

<?php require_once 'includes/header.php'; ?>

<h1>Delete Recipe</h1>

<p>
    Are you sure you want to delete
    <strong><?= escapeDelete($recipe['recipe_name']) ?></strong>?
</p>

<form method="POST">
    <button type="submit">Confirm Delete</button>
</form>

<a href="index.php">Cancel</a>

<?php require_once 'includes/footer.php'; ?>
