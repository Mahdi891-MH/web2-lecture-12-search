<?php
require_once __DIR__ . '/../classes/Database.php';

function databaseConnection(): PDO
{
    $localFile = __DIR__ . '/database.local.php';
    $config = require (is_file($localFile) ? $localFile : __DIR__ . '/database.example.php');
    $database = new Database($config);
    return $database->connect();
}
