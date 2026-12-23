<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/station_migration.php';
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Nur für die Kommandozeile.');
}
require_once __DIR__ . '/../includes/database.php';

try {
    $changed = migrate_station_drafts(db());
    $message = $changed ? 'Stationsdatenbank erfolgreich migriert.' : 'Stationsdatenbank ist bereits aktuell.';
    echo $message . PHP_EOL;
} catch (Throwable $error) {
    log_server_error('station migration', $error);
    fwrite(STDERR, 'Migration fehlgeschlagen: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
