<?php
// Keep technical logs outside the publicly served project directory.
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
date_default_timezone_set('Asia/Kabul');

function logDirectory(): string
{
    return sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'web2-lecture12-' . substr(hash('sha256', __DIR__), 0, 16);
}

function configureLogging(): bool
{
    $dir = logDirectory();
    if (!is_dir($dir) && !@mkdir($dir, 0700, true) && !is_dir($dir)) {
        return false;
    }
    if (is_link($dir) || !is_writable($dir)) return false;
    $file = $dir . DIRECTORY_SEPARATOR . 'errors.log';
    if (is_link($file)) return false;
    return ini_set('error_log', $file) !== false;
}

function logException(Throwable $exception): void
{
    // Keep each entry on one line, including messages containing newlines.
    $message = str_replace(["\r", "\n"], ' ', $exception->getMessage());
    error_log(get_class($exception) . ': ' . $message . ' in ' . $exception->getFile() . ':' . $exception->getLine());
}

configureLogging();
set_exception_handler(function (Throwable $exception): void {
    logException($exception);
    if (!headers_sent()) http_response_code(500);
    if (function_exists('failPage')) {
        failPage(500, 'An unexpected error occurred. Please try again later.');
    }
    echo 'An unexpected error occurred. Please try again later.';
});
