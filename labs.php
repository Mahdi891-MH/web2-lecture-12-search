<?php
require_once __DIR__ . '/functions.php';
startPage('Lecture 12 - Practical Labs', 'Search Engine with PHP and MySQL.');
$labs = [
    ['Basic Search Form','labs/basic-search.php','Read and preserve q; safely display the search summary.'],
    ['LIKE Search','index.php?scope=name&q=Ahmad','Prepared name-only partial matching.'],
    ['Multi-Column Search','index.php?scope=all&q=Computer','Name, email or department using OR.'],
    ['Search Filters','index.php?department=Software%20Engineering','Combine search terms with a validated department filter.'],
    ['Search + Pagination','index.php?q=Ahmad&department=Software%20Engineering&per_page=5','Retain text, department and page size in links.'],
    ['Full-Text Search','articles.php?q=database&mode=natural','Rank indexed articles by relevance.'],
    ['Boolean Full-Text','articles.php?q=%2Bdatabase+-security&mode=compare','Compare required, excluded and prefix terms.'],
    ['Secure Search Module','index.php','Prepared statements, whitelisted filters and sorting, escaped output.'],
];
?>
<section class="card"><ol class="lab-list">
<?php foreach ($labs as $i=>$lab): ?><li><a href="<?= e($lab[1]) ?>"><span class="number"><?= str_pad((string)($i+1), 2, '0', STR_PAD_LEFT) ?></span><?= e($lab[0]) ?></a><p class="note"><?= e($lab[2]) ?></p></li><?php endforeach; ?>
</ol><p>Lab 1 works without a database. For Labs 2–8 import the backup and <a href="login.php">sign in</a> first. See the <a href="setup.php">database setup</a>.</p></section><?php endPage(); ?>
