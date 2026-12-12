<?php
require_once __DIR__ . '/functions.php';
$columns = []; $users = []; $error = '';
try {
    $pdo = databaseConnection();
    $columns = $pdo->query('DESCRIBE users')->fetchAll();
    $users = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    $articles = (int) $pdo->query('SELECT COUNT(*) FROM articles')->fetchColumn();
} catch (PDOException $exception) { logException($exception); http_response_code(500); $error = 'Import the backup and check the database connection.'; }
startPage('Database Setup', 'Inspect the schema and sample accounts.');
?>
<section class="card"><p>Import <code>database/webdev2_lecture12_backup.sql</code> in phpMyAdmin. The users table has a unique email, password VARCHAR(255) and role column.</p>
<?php if ($error !== ''): showErrors([$error]); else: ?>
<div class="table-wrap"><table><thead><tr><th>Field</th><th>Type</th><th>Key</th></tr></thead><tbody>
<?php foreach ($columns as $column): ?><tr><?php foreach (['Field','Type','Key'] as $key): ?><td><?= e($column[$key]) ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table></div>
<p><?= $users ?> account(s). Password hashes are intentionally omitted.</p><p><?= $articles ?> articles available for FULLTEXT search.</p>
<?php endif; ?><p>See the README for fictional local test credentials.</p></section><?php endPage(); ?>
