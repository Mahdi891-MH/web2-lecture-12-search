<?php
require_once __DIR__ . '/functions.php';
requireLogin();
$id = studentId($_GET);
if ($id === null) failPage(400, 'Invalid student ID.');
try { $student = repository()->find($id); } catch (PDOException $exception) { databaseFailure($exception); }
if ($student === null) failPage(404, 'Student not found.');
renderStudentForm($student, [], csrfToken(), $id);
