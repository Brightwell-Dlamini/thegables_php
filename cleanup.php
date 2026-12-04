<?php
// This script helps identify and clean up duplicate files

function getFiles($dir) {
    $files = array();
    foreach (new DirectoryIterator($dir) as $file) {
        if ($file->isDot()) continue;
        if ($file->isDir()) {
            $files = array_merge($files, getFiles($file->getPathname()));
        } else {
            $files[] = $file->getPathname();
        }
    }
    return $files;
}

function getFileHash($file) {
    return md5_file($file);
}

function findDuplicates($files) {
    $hashes = array();
    $duplicates = array();
    
    foreach ($files as $file) {
        $hash = getFileHash($file);
        if (isset($hashes[$hash])) {
            $duplicates[$hash][] = $file;
        } else {
            $hashes[$hash] = $file;
        }
    }
    
    return $duplicates;
}

// Get all PHP files
$files = getFiles(__DIR__);
$files = array_filter($files, function($file) {
    return pathinfo($file, PATHINFO_EXTENSION) === 'php';
});

// Find duplicates
duplicates = findDuplicates($files);

// Output results
echo "Duplicate files found:\n";
foreach ($duplicates as $hash => $files) {
    if (count($files) > 1) {
        echo "\nHash: $hash\n";
        foreach ($files as $file) {
            echo "  - $file\n";
        }
    }
}

// Clean up special character files
$specialCharFiles = glob(__DIR__ . '/*[!a-zA-Z0-9_.-]*');
foreach ($specialCharFiles as $file) {
    echo "\nFound file with special characters: $file\n";
    // Add code here to rename or move these files as needed
}
?>
