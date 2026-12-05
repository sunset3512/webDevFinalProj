<?php

require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/db.php';

if (currentUserId() !== null) {
    header('Location: index.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $username = is_string($_POST['username'] ?? null)
        ? strtolower(trim($_POST['username']))
        : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    if (!validFormToken()) {
        $message = 'Please refresh the page and try again.';
    } elseif ($action === 'signup' && (
        !preg_match('/\A[a-z0-9_]{3,30}\z/', $username)
        || strlen($password) < 8
        || strlen($password) > 72
        || str_contains($password, "\0")
    )) {
        $message = 'Use 3–30 letters, numbers, or underscores for your username '
            . 'and a password of 8–72 bytes.';
    } elseif ($action === 'signup' || $action === 'login') {
        try {
            $db = openDatabase();

            if ($action === 'signup') {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $statement = $db->prepare(
                    'INSERT INTO users (username, password_hash) VALUES (?, ?)'
                );
                $statement->bind_param('ss', $username, $hash);
                $statement->execute();

                signIn((int) $db->insert_id);
            } else {
                $statement = $db->prepare(
                    'SELECT id, password_hash FROM users WHERE username = ?'
                );
                $statement->bind_param('s', $username);
                $statement->execute();
                $statement->bind_result($userId, $hash);

                if ($statement->fetch() && password_verify($password, $hash)) {
                    signIn((int) $userId);
                } else {
                    $message = 'The username or password is incorrect.';
                }
            }

            if (currentUserId() !== null) {
                header('Location: index.php', true, 303);
                exit;
            }
        } catch (mysqli_sql_exception $error) {
            if ($action === 'signup' && $error->getCode() === 1062) {
                $message = 'That username is already taken.';
            } else {
                error_log('Outfit Selector login database error: ' . $error->getMessage());
                $message = 'Could not access the account database. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In | Outfit Selector</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>Outfit Selector</h1>
    </header>

    <main class="outfit-layout">
        <?php foreach (['login' => 'Sign in', 'signup' => 'Create an account'] as $action => $title): ?>
            <section>
                <h2><?= $title ?></h2>

                <form method="post" action="login.php">
                    <input type="hidden" name="action" value="<?= $action ?>">
                    <input type="hidden" name="form_token" value="<?= formToken() ?>">

                    <label for="<?= $action ?>-username">Username</label>
                    <input id="<?= $action ?>-username" name="username"
                           maxlength="30" autocomplete="username" required>

                    <label for="<?= $action ?>-password">Password</label>
                    <input id="<?= $action ?>-password" name="password" type="password"
                           autocomplete="<?= $action === 'signup' ? 'new-password' : 'current-password' ?>"
                           required>

                    <button type="submit"><?= $title ?></button>
                </form>
            </section>
        <?php endforeach; ?>

        <?php if ($message !== ''): ?>
            <p role="alert"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
    </main>
</body>
</html>
