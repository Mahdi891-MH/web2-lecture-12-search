<?php
require_once __DIR__ . '/functions.php';
requireLogin();
requirePost(); verifyCsrf();
$student = readStudent($_POST);
$errors = validateStudent($student);
if (!$errors) {
    try { repository()->create($student); redirectToList('created'); }
    catch (PDOException $exception) {
        if (duplicateEmail($exception)) $errors[] = 'This email address is already registered.';
        else databaseFailure($exception);
    }
}
http_response_code(422);
renderStudentForm($student, $errors, csrfToken());
