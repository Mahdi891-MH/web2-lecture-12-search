<?php
define('LAB_PAGE', true);
require_once __DIR__ . '/../functions.php';
$q = searchTerm($_GET['q'] ?? '');
startPage('Lab 01 - Basic Search Form', 'Read and trim a GET query, preserve it in the field and escape its output.');
?>
<section class="card">
<form method="get"><label for="q">Search term</label><input id="q" type="search" name="q" maxlength="100" value="<?= e($q) ?>"><button>Search</button></form>
<?php if (isset($_GET['q'])): ?><p class="result"><?= $q === '' ? 'No search term entered.' : 'You searched for: ' . e($q) ?></p><?php endif; ?>
<p class="note">This lab does not query the database. Search terms appear in the URL as q.</p>
</section><?php endPage(); ?>
