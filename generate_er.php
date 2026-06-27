<?php
require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$tables = DB::select('SHOW TABLES');
$dbName = DB::getDatabaseName();

$mermaid = "erDiagram\n";

foreach ($tables as $table) {
    $tableName = current((array)$table);
    if (in_array($tableName, ['migrations', 'cache', 'cache_locks', 'failed_jobs', 'job_batches', 'jobs', 'sessions', 'password_reset_tokens', 'telescope_entries', 'telescope_entries_tags', 'telescope_monitoring'])) continue;
    
    $columns = Schema::getColumnListing($tableName);
    $pk = [];
    try {
        $pks = DB::select("SHOW KEYS FROM `$tableName` WHERE Key_name = 'PRIMARY'");
        foreach ($pks as $k) $pk[] = $k->Column_name;
    } catch (\Exception $e) {}
    
    $mermaid .= "    $tableName {\n";
    foreach ($columns as $col) {
        $type = DB::select("SHOW COLUMNS FROM `$tableName` WHERE Field = ?", [$col]);
        $typeStr = $type[0]->Type ?? 'unknown';
        $isPk = in_array($col, $pk);
        $mermaid .= "        " . $typeStr . " $col" . ($isPk ? " PK" : "") . "\n";
    }
    $mermaid .= "    }\n";
    
    // Get foreign keys
    try {
        $fks = DB::select("SELECT COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND REFERENCED_TABLE_NAME IS NOT NULL", [$dbName, $tableName]);
        foreach ($fks as $fk) {
            $mermaid .= "    $tableName ||--o{ {$fk->REFERENCED_TABLE_NAME} : \"{$fk->COLUMN_NAME}\"\n";
        }
    } catch (\Exception $e) {}
}

file_put_contents(__DIR__ . '/public/diagram.md', $mermaid);
echo "Diagrama generado en public/diagram.md\n";
echo "Total tablas: " . count($tables) . "\n";
