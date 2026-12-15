<?php

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Layani file statis (CSS, JS, gambar) dari dalam folder public
if ($uri !== '/' && file_exists(__DIR__ . '/public' . $uri)) {
    return false;
}

// Teruskan semua rute CI4 ke public/index.php
require_once __DIR__ . '/public/index.php';
