<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/classes/UserRepository.php';
if (signedIn()) { header('Location: dashboard.php', true, 303); exit; }
$email = ''; $errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $email = field($_POST, 'email');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $user = null;
    if (filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($email) <= 150 && $password !== '' && strlen($password) <= 72 && !str_contains($password, "\0")) {
        try {
            $user = (new UserRepository(databaseConnection()))->findByEmail($email);
        } catch (PDOException $exception) { databaseFailure($exception); }
    }
    if ($user !== null && password_verify($password, $user['password'])) {
        loginUser($user);
        header('Location: dashboard.php', true, 303); exit;
    }
    $errors[] = 'Invalid email or password.';
    http_response_code(401);
}
startPage('Login', 'Sign in to the student management system.');
?>
<section class="card">
<?php foreach (['registered'=>'Account created. Please sign in.', 'logged_out'=>'You have been logged out.', 'expired'=>'Your session expired due to inactivity. Please sign in again.'] as $key => $message): if (($_GET[$key] ?? '') === '1'): ?><p class="result"><?= e($message) ?></p><?php endif; endforeach; ?>
<?php showErrors($errors); ?>
<form method="post"><?php csrfField(csrfToken()); ?>
<label for="email">Email</label><input id="email" name="email" type="email" value="<?= e($email) ?>" maxlength="150" autocomplete="username" required>
<label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required>
<button>Login</button></form><p>New user? <a href="register.php">Create account</a></p>
<p class="note">Local sample accounts are listed in the README. Import the SQL backup first.</p></section><?php endPage(); ?>
