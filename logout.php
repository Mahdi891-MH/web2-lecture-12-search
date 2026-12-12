<?php
require_once __DIR__ . '/functions.php';
requirePost(); requireLogin(); verifyCsrf();
destroyLogin();
redirectLogin('logged_out');
