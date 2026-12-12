<?php
require_once __DIR__ . '/includes/search.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/classes/StudentRepository.php';
require_once __DIR__ . '/error-handler.php';
require_once __DIR__ . '/includes/auth.php';
startSession();
enforceTimeout();

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function field(array $source, string $name): string
{
    $value = $source[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

function readStudent(array $source): array
{
    return ['name' => field($source, 'name'), 'email' => field($source, 'email'),
        'phone' => field($source, 'phone'), 'department' => field($source, 'department')];
}

function validateStudent(array $student): array
{
    $errors = [];
    if ($student['name'] === '' || strlen($student['name']) > 100) $errors[] = 'Name is required (maximum 100 bytes).';
    if (!filter_var($student['email'], FILTER_VALIDATE_EMAIL) || strlen($student['email']) > 150) $errors[] = 'Enter a valid email address (maximum 150 bytes).';
    if (strlen($student['phone']) > 30) $errors[] = 'Phone must not exceed 30 bytes.';
    if (!in_array($student['department'], DEPARTMENTS, true)) $errors[] = 'Select an allowed department.';
    return $errors;
}

function studentId(array $source): ?int
{
    $id = filter_var($source['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 4294967295]]);
    return $id === false ? null : $id;
}

function repository(): StudentRepository
{
    return new StudentRepository(databaseConnection());
}

function startPage(string $title, string $intro = ''): void
{
    $root = defined('LAB_PAGE') ? '../' : '';
    ?>
    <!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title><link rel="stylesheet" href="<?= e($root) ?>style.css"></head>
    <body><main class="container"><p class="course">Web Development II / Lecture 12</p>
    <h1><?= e($title) ?></h1><p class="intro"><?= e($intro) ?></p>
    <nav><a href="<?= e($root) ?>labs.php">Practical labs</a>
    <?php if (signedIn()): ?> &middot; <a href="<?= e($root) ?>dashboard.php">Dashboard</a> &middot; <a href="<?= e($root) ?>index.php">Students</a> &middot; <a href="<?= e($root) ?>articles.php">Articles</a> &middot; <a href="<?= e($root) ?>admin.php">Admin</a>
    <form class="inline logout-form" method="post" action="<?= e($root) ?>logout.php"><?php csrfField(csrfToken()); ?><button>Logout</button></form>
    <?php else: ?> &middot; <a href="<?= e($root) ?>login.php">Login</a> &middot; <a href="<?= e($root) ?>register.php">Register</a><?php endif; ?></nav>
    <?php
}
function endPage(): void { echo '</main></body></html>'; }
function showErrors(array $errors): void
{
    if (!$errors) return;
    echo '<div class="errors" role="alert"><ul>';
    foreach ($errors as $error) echo '<li>' . e($error) . '</li>';
    echo '</ul></div>';
}
function failPage(int $status, string $message): void
{
    http_response_code($status);
    startPage('Request could not be completed');
    echo '<section class="card">'; showErrors([$message]); echo '</section>';
    endPage(); exit;
}
function databaseFailure(PDOException $exception): void
{
    logException($exception);
    failPage(500, 'Database operation failed. Please try again later.');
}
function duplicateEmail(PDOException $exception): bool
{
    return (int) ($exception->errorInfo[1] ?? 0) === 1062;
}
function requirePost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST'); failPage(405, 'Use a POST request for this action.');
    }
}
function csrfToken(): string
{
    startSession();
    if (empty($_SESSION['lecture12_csrf'])) $_SESSION['lecture12_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['lecture12_csrf'];
}
function verifyCsrf(): void
{
    if (!hash_equals(csrfToken(), field($_POST, 'csrf_token'))) failPage(403, 'Invalid form token. Open the form again.');
}
function csrfField(string $token): void
{
    echo '<input type="hidden" name="csrf_token" value="' . e($token) . '">';
}
function redirectToList(string $status): void
{
    header('Location: index.php?' . http_build_query([$status => 1]), true, 303); exit;
}
function studentForm(array $student, string $action, string $token, ?int $id = null): void
{
    ?>
    <form action="<?= e($action) ?>" method="post">
        <?php csrfField($token); if ($id !== null): ?><input type="hidden" name="id" value="<?= e($id) ?>"><?php endif; ?>
        <label for="name">Full name</label><input id="name" name="name" maxlength="100" value="<?= e($student['name']) ?>" required>
        <label for="email">Email address</label><input id="email" type="email" name="email" maxlength="150" value="<?= e($student['email']) ?>" required>
        <label for="phone">Phone (optional)</label><input id="phone" type="tel" name="phone" maxlength="30" value="<?= e($student['phone']) ?>">
        <label for="department">Department</label><select id="department" name="department" required>
        <option value="">Select department</option>
        <?php foreach (DEPARTMENTS as $department): ?><option value="<?= e($department) ?>" <?= $student['department'] === $department ? 'selected' : '' ?>><?= e($department) ?></option><?php endforeach; ?>
        </select>
        <button type="submit"><?= $id === null ? 'Save student' : 'Update student' ?></button>
    </form>
    <?php
}
function renderStudentForm(array $student, array $errors, string $token, ?int $id = null): void
{
    startPage($id === null ? 'Create student' : 'Edit student', 'Enter the student information below.');
    echo '<section class="card">'; showErrors($errors);
    studentForm($student, $id === null ? 'store.php' : 'update.php', $token, $id);
    echo '</section>'; endPage();
}
