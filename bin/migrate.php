<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/app/Core/bootstrap.php';

use App\Core\Database;

$driver = Database::driver();
$schema = file_get_contents(BASE_PATH . '/database/schema.sql');
if ($schema === false) {
    fwrite(STDERR, "Unable to read schema.sql\n");
    exit(1);
}

// Adapt AUTOINCREMENT between drivers
if ($driver === 'mysql') {
    $schema = preg_replace('/INTEGER PRIMARY KEY AUTOINCREMENT/i', 'INT NOT NULL AUTO_INCREMENT PRIMARY KEY', $schema);
    // MySQL doesn't support "CREATE INDEX IF NOT EXISTS" before 8.0.23; strip IF NOT EXISTS on indexes
    $schema = preg_replace('/CREATE INDEX IF NOT EXISTS/i', 'CREATE INDEX', $schema);
}

$pdo = Database::connection();
// Strip "-- line comments"
$schema = preg_replace('/^\s*--.*$/m', '', $schema);
$statements = array_filter(array_map('trim', explode(';', $schema)));
foreach ($statements as $stmt) {
    if ($stmt === '') continue;
    try {
        $pdo->exec($stmt);
    } catch (\PDOException $e) {
        // MySQL will error on duplicate index. Ignore that for idempotency.
        if ($driver === 'mysql' && str_contains($e->getMessage(), 'Duplicate key name')) {
            continue;
        }
        throw $e;
    }
}
echo "Migration done ({$driver}).\n";
