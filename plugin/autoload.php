<?php
// Load plugin core files
include_once __DIR__ . "/src/Plugin.php";

include_once __DIR__ . "/src/Controller/AbstractController.php";
include_once __DIR__ . "/src/Controller/Settings.php";

include_once __DIR__ . "/src/Service/AbstractService.php";
include_once __DIR__ . "/src/Service/DbManager.php";

/* Example if Vendor */
/*
// Autoload all PHP files from the vendor/VENDORNAME directory recursively
$cmtextDir = __DIR__ . '/vendor/VENDORNAME';
if (is_dir($cmtextDir)) {
    // Prefer a simple psr-4 like autoloader for CMText namespace
    spl_autoload_register(function ($class) use ($cmtextDir) {
        if (strpos($class, 'CMText\\') !== 0) {
            return;
        }
        $relative = str_replace('CMText\\', '', $class);
        $path = $cmtextDir . '/' . str_replace('\\', '/', $relative) . '.php';
        if (file_exists($path)) {
            include_once $path;
        }
    });

    // As a fallback (for files that don't map 1:1 to classes), include every PHP file in the tree
    if (class_exists('RecursiveDirectoryIterator', false)) {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($cmtextDir, FilesystemIterator::SKIP_DOTS)
        );
        foreach ($iterator as $file) {
            if ($file->isFile() && strtolower($file->getExtension()) === 'php') {
                include_once $file->getPathname();
            }
        }
    }
}
*/
