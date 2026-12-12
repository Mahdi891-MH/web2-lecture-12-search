<?php
require_once __DIR__ . '/functions.php';
requireLogin();
requirePost(); verifyCsrf();
$id = studentId($_POST);
if ($id === null) failPage(400, 'Invalid student ID.');
$student = readStudent($_POST);
$errors = validateStudent($student);
if (!$errors) {
    try {
        $repo = repository();
        if ($repo->find($id) === null) failPage(404, 'Student not found.');
        $repo->update($id, $student); redirectToList('updated');
    } catch (PDOException $exception) {
        if (duplicateEmail($exception)) $errors[] = 'This email address is already registered.';
        else databaseFailure($exception);
    }
}
http_response_code(422);
renderStudentForm($student, $errors, csrfToken(), $id);
