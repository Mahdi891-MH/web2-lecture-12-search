<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/classes/UserRepository.php';
requireAdmin();
try { $users = (new UserRepository(databaseConnection()))->all(); }
catch (PDOException $exception) { databaseFailure($exception); }
startPage('Administrator Page', 'Only users with the admin role may view this page.');
?>
<section class="card"><p class="result">Administrator authorization successful.</p>
<div class="table-wrap"><table><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr></thead><tbody>
<?php foreach ($users as $user): ?><tr><td><?= e($user['id']) ?></td><td><?= e($user['name']) ?></td><td><?= e($user['email']) ?></td><td><?= e($user['role']) ?></td></tr><?php endforeach; ?>
</tbody></table></div><p class="note">Student creation, editing, deletion, and logout use CSRF tokens. A missing or invalid token returns HTTP 403. Password hashes are never displayed here.</p></section><?php endPage(); ?>
