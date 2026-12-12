<?php
require_once __DIR__ . '/functions.php';
requireLogin();
$id = studentId($_GET);
if ($id === null) failPage(400, 'Invalid student ID.');
try { $student = repository()->find($id); } catch (PDOException $exception) { databaseFailure($exception); }
if ($student === null) failPage(404, 'Student not found.');
startPage('Student details');
?>
<section class="card"><table>
<?php foreach (['id'=>'ID','name'=>'Name','email'=>'Email','phone'=>'Phone','department'=>'Department','created_at'=>'Created','updated_at'=>'Updated'] as $key=>$label): ?>
<tr><th><?= e($label) ?></th><td><?= e($student[$key] ?? 'Not provided') ?></td></tr>
<?php endforeach; ?></table><p><a href="edit.php?id=<?= e($id) ?>">Edit student</a></p></section>
<?php endPage(); ?>
