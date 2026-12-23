<?php
declare(strict_types=1);

require __DIR__ . '/_bootstrap.php';
$admin = require_admin();
if (!station_drafts_ready(db())) {
    flash('err', 'Bitte zuerst unter „Stationsdatenbank aktualisieren“ die Migration ausführen.');
    redirect('settings.php');
}

$stations = db()->query('SELECT s.id, s.number, s.title, s.category, s.status, s.task_image, s.suggestion_id, g.suggested_by_name, g.suggested_by_email FROM stations s LEFT JOIN station_suggestions g ON g.id = s.suggestion_id ORDER BY s.number')->fetchAll();
$suggestions = db()->query("SELECT id, title, status, suggested_by_name, suggested_by_email FROM station_suggestions WHERE status IN ('pending', 'rejected') ORDER BY created_at")->fetchAll();
$categories = array_column(all_categories(), null, 'id');
$pending = (int) db()->query("SELECT COUNT(*) FROM station_suggestions WHERE status = 'pending'")->fetchColumn();

admin_header('Stationen', $admin);
?>
<h1 class="admin-title">Stationen</h1>
<p class="page-subtitle task-intro"><?= count($stations) ?> Stationen · <?= $pending ?> offene Vorschläge</p>
<div class="admin-toolbar">
  <a class="btn" href="station-edit.php">+ Neue Station</a>
  <a class="btn secondary" href="suggestions.php">Vorschläge (<?= $pending ?>)</a>
</div>
<?php if (!$stations): ?><p>Noch keine Stationen vorhanden.</p><?php endif; ?>
<ul class="station-list">
  <?php foreach ($stations as $s): $c = $categories[$s['category']] ?? null; $archived = $s['status'] === 'archived'; $submitted = $s['suggestion_id'] !== null; ?>
  <li class="station-item<?= $archived ? ' station-item--archived' : '' ?><?= $submitted ? ' station-item--submitted' : '' ?>">
    <span class="ico" aria-hidden="true"><?= h($s['number']) ?></span>
    <a class="admin-main" href="station-edit.php?id=<?= h(urlencode($s['id'])) ?>"><?= h($s['title'] !== '' ? $s['title'] : 'Unbenannter Entwurf') ?>
      <small><?= h($c['name'] ?? $s['category']) ?><?= $s['task_image'] === '' ? ' · ⚠ Aufgabenbild fehlt' : '' ?><?php if ($submitted): ?> · Eingereicht: <?= h($s['suggested_by_name'] ?: 'anonym') ?><?= $s['suggested_by_email'] ? ' · ' . h($s['suggested_by_email']) : '' ?><?php endif; ?></small></a>
    <span class="badge<?= $archived ? ' badge--archived' : '' ?>"><?= h(['published' => 'veröffentlicht', 'draft' => 'in Bearbeitung', 'archived' => 'archiviert'][$s['status']]) ?></span>
    <span class="admin-actions">
      <a class="btn secondary small" href="station-edit.php?id=<?= h(urlencode($s['id'])) ?>">Bearbeiten</a>
      <form method="post" action="station-delete.php">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= h($s['id']) ?>">
        <input type="hidden" name="status" value="<?= $archived ? 'draft' : 'archived' ?>">
        <button class="secondary small"><?= $archived ? 'In Bearbeitung nehmen' : 'Archivieren' ?></button>
      </form>
      <?php if ($archived): ?>
      <details><summary>Endgültig löschen</summary>
        <form method="post" action="station-purge.php">
          <?= csrf_field() ?><input type="hidden" name="kind" value="station"><input type="hidden" name="id" value="<?= h($s['id']) ?>">
          <p>Station, zugehörige Daten und Statistik werden unwiderruflich gelöscht. Bilder werden entfernt, sofern nicht anderswo verwendet. Backups bleiben erhalten.</p>
          <label>Zur Bestätigung <?= $s['title'] === '' ? '„LEER“' : 'den Stationsnamen' ?> eingeben<input name="confirmation" required autocomplete="off"></label>
          <button class="danger small">Endgültig löschen</button>
        </form>
      </details>
      <?php endif; ?>
    </span>
  </li>
  <?php endforeach; ?>
  <?php foreach ($suggestions as $s): $archived = $s['status'] === 'rejected'; ?>
  <li class="station-item station-item--submitted<?= $archived ? ' station-item--archived' : '' ?>">
    <span class="ico" aria-hidden="true">✉</span>
    <a class="admin-main" href="station-edit.php?suggestion=<?= (int) $s['id'] ?>"><?= h($s['title']) ?>
      <small>Eingereicht: <?= h($s['suggested_by_name'] ?: 'anonym') ?><?= $s['suggested_by_email'] ? ' · ' . h($s['suggested_by_email']) : '' ?></small></a>
    <span class="badge"><?= $archived ? 'archiviert' : 'vorgeschlagen' ?></span>
    <span class="admin-actions">
      <a class="btn secondary small" href="station-edit.php?suggestion=<?= (int) $s['id'] ?>">Bearbeiten</a>
      <?php if (!$archived): ?><form method="post" action="suggestion-action.php"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $s['id'] ?>"><input type="hidden" name="action" value="reject"><input type="hidden" name="return" value="index"><button class="secondary small">Archivieren</button></form>
      <?php else: ?><details><summary>Endgültig löschen</summary><form method="post" action="station-purge.php">
        <?= csrf_field() ?><input type="hidden" name="kind" value="suggestion"><input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
        <p>Der Vorschlag und nicht anderweitig verwendete Bilder werden unwiderruflich gelöscht. Backups bleiben erhalten.</p>
        <label>Zur Bestätigung den Namen eingeben<input name="confirmation" required autocomplete="off"></label><button class="danger small">Endgültig löschen</button>
      </form></details><?php endif; ?>
    </span>
  </li>
  <?php endforeach; ?>
</ul>
<?php admin_footer();
