<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/classes/ArticleRepository.php';
requireLogin();
$mode = in_array($_GET['mode'] ?? '', ['natural', 'boolean', 'compare'], true) ? $_GET['mode'] : 'natural';
$q = searchTerm($_GET['q'] ?? '', 200);
$errors = []; $results = [];
if ($q !== '') {
    if ($mode !== 'natural' && !validBooleanQuery($q)) {
        $errors[] = 'Use words with optional leading + or - and trailing * in Boolean examples.';
        http_response_code(422);
    } else {
        try {
            $repo = new ArticleRepository(databaseConnection());
            foreach ($mode === 'compare' ? ['natural', 'boolean'] : [$mode] as $type) {
                $results[$type] = $repo->search($q, $type);
            }
        } catch (PDOException $exception) {
            logException($exception); http_response_code(500);
            $errors[] = 'Cannot search articles. Check the database backup and FULLTEXT index.';
            $results = [];
        }
    }
}
startPage('Article Full-Text Search', 'Labs 06 and 07 - MATCH() AGAINST(), relevance and Boolean search.');
?>
<section class="card">
<?php showErrors($errors); ?>
<form method="get" action="articles.php" class="search-form">
<div><label for="q">Search articles</label><input id="q" type="search" name="q" maxlength="200" value="<?= e($q) ?>" placeholder="database security"></div>
<div><label for="mode">Search mode</label><select id="mode" name="mode">
<?php foreach (['natural'=>'Natural Language','boolean'=>'Boolean','compare'=>'Compare both'] as $key=>$label): ?><option value="<?= e($key) ?>" <?= $mode === $key ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
</select></div><button>Search</button><a href="articles.php">Clear Search</a></form>
<p>Try these examples:</p>
<p><?php foreach (['database security','+database +security','+database -security','databas*'] as $example): ?><a class="example-link" href="articles.php?<?= e(http_build_query(['q'=>$example, 'mode'=>'compare'], '', '&', PHP_QUERY_RFC3986)) ?>"><?= e($example) ?></a> <?php endforeach; ?></p>
<p class="note">+ requires a word; - excludes a word; * matches a word prefix. This lab accepts a simple subset of Boolean syntax. Natural Language mode does not apply these operators. Scores and matches depend on engine tokenization, stopwords and index settings.</p>
</section>
<?php foreach ($results as $type => $rows): ?>
<section class="card"><h2><?= $type === 'natural' ? 'Natural Language' : 'Boolean' ?> results</h2>
<p>Search: <?= e($q) ?> | <?= count($rows) ?> result(s) shown (maximum 100).</p>
<?php if (!$rows): ?><p>No matching articles found.</p><?php else: ?>
<div class="table-wrap"><table><thead><tr><th>Title and body</th><th>Relevance</th></tr></thead><tbody>
<?php foreach ($rows as $article): ?><tr><td><strong><?= e($article['title']) ?></strong><p><?= e($article['body']) ?></p></td><td><?= e(number_format((float)$article['relevance'], 4)) ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section>
<?php endforeach; ?>
<?php if ($mode === 'compare' && count($results) === 2): ?>
<section class="card"><h2>Comparison of result sets</h2>
<?php $naturalIds = array_column($results['natural'], 'id'); $booleanIds = array_column($results['boolean'], 'id'); ?>
<p>Natural only: <?= count(array_diff($naturalIds, $booleanIds)) ?> | Boolean only: <?= count(array_diff($booleanIds, $naturalIds)) ?> | Both: <?= count(array_intersect($naturalIds, $booleanIds)) ?></p>
<p class="note">Record the returned titles and counts when testing each operator in the SQL examples. Scores from different modes are not necessarily comparable.</p></section>
<?php endif; endPage(); ?>
