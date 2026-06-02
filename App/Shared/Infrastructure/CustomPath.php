<?php

spl_autoload_register(function ($class) {

    // project root
    $baseDir = dirname(__DIR__, 3) . '/';

    // convert namespace -> folder path
    $relativeClass = str_replace('\\', '/', $class);

    $file = $baseDir . $relativeClass . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});