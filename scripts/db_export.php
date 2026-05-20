<?php

/**
 * Robust Database Export Script for Efrah Platform
 * Automatically detects environment and exports the full MySQL database.
 */

// 1. Setup Environment
require_once __DIR__ . '/../vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->safeLoad();

$dbHost = $_ENV['DB_HOST'] ?? '127.0.0.1';
$dbName = $_ENV['DB_DATABASE'] ?? 'efrah_db';
$dbUser = $_ENV['DB_USERNAME'] ?? 'root';
$dbPass = $_ENV['DB_PASSWORD'] ?? '';

$backupDir = __DIR__ . '/../backups';
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0777, true);
}

$filename = "efrah_full_export_" . date('Y-m-d_H-i-s') . ".sql";
$outputPath = $backupDir . DIRECTORY_SEPARATOR . $filename;

echo "--- Efrah Database Export ---\n";
echo "Target: $dbName at $dbHost\n";

// 2. Locate mysqldump
$mysqldump = 'mysqldump';
if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
    // Common XAMPP paths on Windows
    $xamppPaths = [
        'C:\xampp\mysql\bin\mysqldump.exe',
        'D:\xampp\mysql\bin\mysqldump.exe',
        'E:\xampp\mysql\bin\mysqldump.exe',
    ];
    foreach ($xamppPaths as $path) {
        if (file_exists($path)) {
            $mysqldump = "\"$path\"";
            break;
        }
    }
}

// 3. Construct Command
// --add-drop-table ensures the script can be re-run on an existing DB
$command = sprintf(
    '%s --host=%s --user=%s %s %s --add-drop-table --routines --triggers > %s',
    $mysqldump,
    escapeshellarg($dbHost),
    escapeshellarg($dbUser),
    (!empty($dbPass) ? "--password=" . escapeshellarg($dbPass) : ""),
    escapeshellarg($dbName),
    escapeshellarg($outputPath)
);

// 4. Execute
echo "Exporting to: $filename ...\n";
exec($command, $output, $returnCode);

if ($returnCode === 0) {
    echo "SUCCESS: Database exported successfully to backups/$filename\n";
    echo "You can import this using phpMyAdmin by selecting the file.\n";
} else {
    echo "ERROR: Export failed with code $returnCode.\n";
    echo "Try running this command manually to see errors:\n$command\n";
    
    // Fallback info
    if ($mysqldump === 'mysqldump') {
        echo "\nTIP: Make sure 'mysqldump' is in your system PATH or XAMPP is installed in default C:\\xampp location.\n";
    }
}
