<?php
declare(strict_types=1);

require __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/../includes/station_migration.php';
require_admin();
require_post();
try {
    $changed = migrate_station_drafts(db());
    flash('ok', $changed ? 'Stationsdatenbank erfolgreich migriert.' : 'Stationsdatenbank ist bereits aktuell.');
} catch (Throwable $error) {
    log_server_error('station migration', $error);
    flash('err', 'Migration fehlgeschlagen. Bitte Serverprotokoll prüfen.');
}
redirect('settings.php');
