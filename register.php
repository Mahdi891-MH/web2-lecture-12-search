<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/classes/UserRepository.php';
if (signedIn()) { header('Location: dashboard.php', true, 303); exit; }
$name = ''; $email = ''; $errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $name = field($_POST, 'name'); $email = field($_POST, 'email');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $confirm = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';
    if ($name === '' || strlen($name) > 100) $errors[] = 'Enter a name (maximum 100 bytes).';
    if (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) $errors[] = 'Password must contain 8–72 bytes and no null characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';
    if (!$errors) {
        try {
            $users = new UserRepository(databaseConnection());
            $users->create($name, $email, password_hash($password, PASSWORD_DEFAULT));
            header('Location: login.php?registered=1', true, 303); exit;
        } catch (PDOException $exception) {
            if (duplicateEmail($exception)) $errors[] = 'This email address is already registered.';
            else databaseFailure($exception);
        }
    }
    http_response_code(422);
}
startPage('Registration', 'Create a user account with a securely hashed password.');
?>
<section class="card"><?php showErrors($errors); ?>
<form method="post"><?php csrfField(csrfToken()); ?>
<label for="name">Full name</label><input id="name" name="name" value="<?= e($name) ?>" maxlength="100" required>
<label for="email">Email</label><input id="email" name="email" type="email" value="<?= e($email) ?>" maxlength="150" required>
<label for="password">Password</label><input id="password" name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
<label for="confirm_password">Confirm password</label><input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" required>
<button>Register</button></form><p>Already registered? <a href="login.php">Login</a></p></section><?php endPage(); ?>
