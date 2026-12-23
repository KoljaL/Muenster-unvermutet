<?php
declare(strict_types=1);

require __DIR__ . '/_bootstrap.php';
require_admin();
require_post();
$pdo = db();
$kind = $_POST['kind'] ?? '';
$id = is_string($_POST['id'] ?? null) ? $_POST['id'] : '';
$confirmation = is_string($_POST['confirmation'] ?? null) ? $_POST['confirmation'] : '';
$images = [];
try {
    $pdo->beginTransaction();
    if ($kind === 'station') {
        $stmt = $pdo->prepare("SELECT * FROM stations WHERE id = ? AND status = 'archived'");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if (!$row || $confirmation !== ($row['title'] === '' ? 'LEER' : $row['title'])) {
            throw new InvalidArgumentException('Archivierter Eintrag nicht gefunden oder Name stimmt nicht überein.');
        }
        $images = [$row['task_image'], $row['solution_image']];
        $pdo->prepare("INSERT INTO settings (key, value, updated_at)
            SELECT 'station_number_high_water', COALESCE(MAX(number), 0), ? FROM stations WHERE 1
            ON CONFLICT(key) DO UPDATE SET value = MAX(CAST(value AS INTEGER), CAST(excluded.value AS INTEGER)), updated_at = excluded.updated_at")
            ->execute([now()]);
        $pdo->prepare('DELETE FROM stat_events WHERE station_id = ?')->execute([$id]);
        $pdo->prepare('DELETE FROM stations WHERE id = ?')->execute([$id]);
        if ($row['suggestion_id'] !== null) {
            $stmt = $pdo->prepare('SELECT task_image, solution_image FROM station_suggestions WHERE id = ?');
            $stmt->execute([$row['suggestion_id']]);
            $suggestion = $stmt->fetch();
            if ($suggestion) {
                array_push($images, $suggestion['task_image'], $suggestion['solution_image']);
                $pdo->prepare('DELETE FROM station_suggestions WHERE id = ?')->execute([$row['suggestion_id']]);
            }
        }
    } elseif ($kind === 'suggestion' && ctype_digit($id)) {
        $stmt = $pdo->prepare("SELECT * FROM station_suggestions WHERE id = ? AND status = 'rejected'");
        $stmt->execute([(int) $id]);
        $row = $stmt->fetch();
        if (!$row || $confirmation !== $row['title']) {
            throw new InvalidArgumentException('Archivierter Eintrag nicht gefunden oder Name stimmt nicht überein.');
        }
        $images = [$row['task_image'], $row['solution_image']];
        $pdo->prepare('DELETE FROM station_suggestions WHERE id = ?')->execute([(int) $id]);
    } else {
        throw new InvalidArgumentException('Ungültiger Eintrag.');
    }
    $pdo->commit();
    foreach (array_unique(array_filter($images)) as $image) {
        delete_unreferenced_upload($image);
    }
    flash('ok', 'Eintrag endgültig gelöscht.');
} catch (InvalidArgumentException $error) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('err', $error->getMessage());
} catch (Throwable $error) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    log_server_error('station delete', $error);
    flash('err', 'Löschen oder Bildbereinigung fehlgeschlagen. Bitte das Fehlerprotokoll prüfen.');
}
redirect('index.php');
