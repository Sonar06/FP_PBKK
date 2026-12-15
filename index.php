<?php

/**
 * Front controller wrapper for environments whose document root
 * points to the project root (e.g., Wasmer phpix) instead of public/.
 */
chdir(__DIR__ . '/public');
require __DIR__ . '/public/index.php';
