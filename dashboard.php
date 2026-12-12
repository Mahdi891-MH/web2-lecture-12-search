<?php
require_once __DIR__ . '/functions.php';
requireLogin();
startPage('Protected Dashboard', 'This page requires an authenticated session.');
?>
<section class="card"><h2>Welcome, <?= e($_SESSION['user_name']) ?></h2>
<p>Role: <?= e($_SESSION['role']) ?></p><p>Inactivity timeout: <?= INACTIVITY_LIMIT ?> seconds.</p>
<p><a class="button" href="index.php">Manage students</a> <a class="button" href="articles.php">Search articles</a></p>
<?php if ($_SESSION['role'] === 'admin'): ?><p><a href="admin.php">Open administrator page</a></p><?php endif; ?>
<form method="post" action="logout.php"><?php csrfField(csrfToken()); ?><button>Logout</button></form>
<p id="timeout" class="note">To test timeout, leave the page untouched for two minutes and then refresh.</p></section><?php endPage(); ?>
