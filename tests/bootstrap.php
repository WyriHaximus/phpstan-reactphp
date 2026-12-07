<?php

declare(strict_types=1);

require dirname(__DIR__) . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';

// PHPStan resets the stream wrapper Infection loads mutants with, so load all classes before the first test runs.
$files = new RecursiveDirectoryIterator(dirname(__DIR__) . DIRECTORY_SEPARATOR . 'src', FilesystemIterator::CURRENT_AS_PATHNAME | FilesystemIterator::SKIP_DOTS);
foreach (new RecursiveIteratorIterator($files) as $file) {
    require_once $file;
}
