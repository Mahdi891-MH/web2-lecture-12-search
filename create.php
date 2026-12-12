<?php
require_once __DIR__ . '/functions.php';
requireLogin();
renderStudentForm(readStudent([]), [], csrfToken());
