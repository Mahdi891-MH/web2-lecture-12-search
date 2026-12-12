<?php
require_once __DIR__ . '/functions.php';
requireLogin();
requirePost(); verifyCsrf();
$id = studentId($_POST);
if ($id === null) failPage(400, 'Invalid student ID.');
try {
    if (!repository()->delete($id)) failPage(404, 'Student not found.');
    redirectToList('deleted');
} catch (PDOException $exception) { databaseFailure($exception); }
