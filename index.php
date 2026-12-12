<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/includes/pagination.php';
requireLogin();
$options = paginationOptions($_GET);
$token = csrfToken();
$students = []; $error = '';
try {
    $repo = repository();
    $state = pagination($repo->countMatching($options['q'], $options['department'], $options['scope']), $options['per_page'], $options['page']);
    $options['page'] = $state['page'];
    $students = $repo->page($options['q'], $options['sort'], $options['direction'], $state['per_page'], $state['offset'], $options['department'], $options['scope']);
} catch (PDOException $exception) {
    logException($exception);
    http_response_code(500);
    $error = 'Cannot load students. Start MySQL and import the database backup.';
}
startPage('Student Management System', 'Search by name, email or department, filter and browse matching students.');
?>
<section class="card">
    <?php if ($error !== ''): showErrors([$error]); else: ?>
    <?php foreach (['created'=>'Student created successfully.', 'updated'=>'Student updated successfully.', 'deleted'=>'Student deleted successfully.'] as $key => $message): ?>
        <?php if (($_GET[$key] ?? '') === '1'): ?><p class="result"><?= e($message) ?></p><?php endif; ?>
    <?php endforeach; ?>
    <?php endif; ?>
    <form method="get" action="index.php" class="search-form">
        <div><label for="q">Search students</label><input id="q" type="search" name="q" value="<?= e($options['q']) ?>" maxlength="100" placeholder="Search students"></div>
        <div><label for="scope">Search in</label><select id="scope" name="scope">
        <option value="all" <?= $options['scope'] === 'all' ? 'selected' : '' ?>>Name, email, department</option>
        <option value="name" <?= $options['scope'] === 'name' ? 'selected' : '' ?>>Name only</option>
        </select></div>
        <div><label for="department">Department</label><select id="department" name="department">
        <option value="">All departments</option>
        <?php foreach (DEPARTMENTS as $department): ?><option value="<?= e($department) ?>" <?= $options['department'] === $department ? 'selected' : '' ?>><?= e($department) ?></option><?php endforeach; ?>
        </select></div>
        <div><label for="sort">Sort by</label><select id="sort" name="sort">
        <?php foreach (['name'=>'Name', 'created_at'=>'Created date'] as $value=>$label): ?><option value="<?= e($value) ?>" <?= $options['sort'] === $value ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
        </select></div>
        <div><label for="direction">Direction</label><select id="direction" name="direction">
        <?php foreach (['ASC'=>'Ascending','DESC'=>'Descending'] as $value=>$label): ?><option value="<?= e($value) ?>" <?= $options['direction'] === $value ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
        </select></div>
        <div><label for="per_page">Rows per page</label><select id="per_page" name="per_page">
        <?php foreach (PAGE_SIZES as $size): ?><option value="<?= $size ?>" <?= $options['per_page'] === $size ? 'selected' : '' ?>><?= $size ?></option><?php endforeach; ?>
        </select></div>
        <button type="submit">Apply</button><a href="index.php">Clear Search</a>
    </form>
    <?php if ($options['q'] !== '' || $options['department'] !== ''): ?><p class="result">Search: <?= e($options['q'] === '' ? 'All terms' : $options['q']) ?> | Department: <?= e($options['department'] === '' ? 'All' : $options['department']) ?></p><?php endif; ?>
    <p><a class="button" href="create.php">+ Add student</a></p>
    <?php if ($error === ''): ?>
    <p class="note">Showing <?= $state['first'] ?>–<?= $state['last'] ?> of <?= $state['total'] ?> matching records.<?php if ($state['total_pages'] > 0): ?> Page <?= $state['page'] ?> of <?= $state['total_pages'] ?>.<?php endif; ?></p>
    <?php if (!$students): ?><p>No matching students found.</p><?php else: ?>
    <div class="table-wrap"><table><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Department</th><th>Created</th><th>Actions</th></tr></thead><tbody>
    <?php foreach ($students as $student): ?>
        <tr><td><?= e($student['id']) ?></td><td><?= e($student['name']) ?></td><td><?= e($student['email']) ?></td><td><?= e($student['department']) ?></td><td><?= e($student['created_at']) ?></td>
        <td><div class="actions"><a href="show.php?id=<?= e($student['id']) ?>">View</a><a href="edit.php?id=<?= e($student['id']) ?>">Edit</a>
        <form method="post" action="delete.php" onsubmit="return confirm('Delete this student?');">
            <?php csrfField($token); ?><input type="hidden" name="id" value="<?= e($student['id']) ?>"><button class="danger" type="submit">Delete</button>
        </form></div></td></tr>
    <?php endforeach; ?></tbody></table></div>
    <?php endif; renderPagination($state, $options); endif; ?>
</section>
<?php endPage(); ?>
