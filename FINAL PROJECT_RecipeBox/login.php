
<?php

session_start();

require_once 'config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $sql = "SELECT * FROM administrators WHERE username = :username";

    $statement = $pdo->prepare($sql);

    $statement->execute([
        'username' => $username
    ]);

    $admin = $statement->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {

        session_regenerate_id(true);

        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['admin_username'] = $admin['username'];

        header('Location: index.php');
        exit;

    } else {
        $error = 'Incorrect username or password.';
    }
}

function escapeLogin($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Recipe Box Login</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="login-container">

    <h1>Recipe Box</h1>

    <h2>Administrator Login</h2>

    <p class="error"><?= escapeLogin($error) ?></p>

    <form method="POST">

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>

    </form>

</div>

</body>
</html>
