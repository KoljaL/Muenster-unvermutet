<?php
declare(strict_types=1);

require __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/../includes/settings.php';
$admin = require_admin();
$pdo = db();
if (!station_drafts_ready($pdo)) {
    flash('err', 'Bitte zuerst unter „Stationsdatenbank aktualisieren“ die Migration ausführen.');
    redirect('settings.php');
}
$mapSettings = admin_map_settings();

$id = isset($_GET['id']) && is_string($_GET['id']) ? $_GET['id'] : null;
$suggestionId = isset($_GET['suggestion']) && ctype_digit((string) $_GET['suggestion']) ? (int) $_GET['suggestion'] : null;

$st = ['id' => '', 'number' => '', 'title' => '', 'teaser_text' => '', 'hint' => '', 'lat' => '', 'lon' => '', 'category' => 'detail',
    'status' => 'published', 'solution_title' => '', 'solution_caption' => '', 'info' => '', 'task_image' => '', 'solution_image' => '',
    'options' => ['', '', '', ''], 'correct' => 0, 'links' => []];

if ($id !== null) {
    $stmt = $pdo->prepare('SELECT * FROM stations WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) {
        flash('err', 'Station nicht gefunden.');
        redirect('index.php');
    }
    $st = array_merge($st, $row);
    $st['solution_image'] = (string) ($row['solution_image'] ?? '');
    $st['correct'] = $row['correct_option_index'] === null ? null : (int) $row['correct_option_index'];
    $o = $pdo->prepare('SELECT option_index, option_text FROM options WHERE station_id = ? ORDER BY option_index');
    $o->execute([$id]);
    $st['options'] = ['', '', '', ''];
    foreach ($o->fetchAll() as $option) {
        $st['options'][(int) $option['option_index']] = $option['option_text'];
    }
    $l = $pdo->prepare('SELECT title, url FROM links WHERE station_id = ? ORDER BY id');
    $l->execute([$id]);
    $st['links'] = $l->fetchAll();
} elseif ($suggestionId !== null) {
    $stmt = $pdo->prepare("SELECT * FROM station_suggestions WHERE id = ? AND status IN ('pending', 'rejected')");
    $stmt->execute([$suggestionId]);
    $sg = $stmt->fetch();
    if (!$sg) {
        flash('err', 'Vorschlag nicht gefunden oder bereits bearbeitet.');
        redirect('suggestions.php');
    }
    $st = array_merge($st, [
        'title' => $sg['title'], 'hint' => $sg['hint'], 'lat' => $sg['lat'], 'lon' => $sg['lon'], 'info' => $sg['info'],
        'category' => $sg['category'] ?: 'detail',
        'solution_title' => $sg['title'], 'task_image' => (string) $sg['task_image'], 'solution_image' => (string) $sg['solution_image'],
        'options' => array_pad((array) json_decode($sg['options_json'] ?? '[]', true), 4, ''), 'correct' => $sg['correct_option_index'] === null ? null : (int) $sg['correct_option_index'],
    ]);
}

// Nach fehlgeschlagener Validierung die Eingaben wieder einsetzen.
if (!empty($_SESSION['old_input'])) {
    $old = $_SESSION['old_input'];
    unset($_SESSION['old_input']);
    $st = array_merge($st, array_intersect_key($old, $st));
    $st['options'] = array_pad(array_values((array) ($old['options'] ?? [])), 4, '');
    $st['correct'] = isset($old['correct']) ? (int) $old['correct'] : null;
    $st['links'] = [];
    foreach ((array) ($old['link_url'] ?? []) as $i => $u) {
        $st['links'][] = ['title' => $old['link_title'][$i] ?? '', 'url' => $u];
    }
}
$st['links'] = array_pad($st['links'], max(3, count($st['links']) + 1), ['title' => '', 'url' => '']);
$isNew = $id === null;

$head = '<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">';
admin_header($isNew ? 'Neue Station' : 'Station bearbeiten', $admin, $head);
$img = static fn(string $p): string => $p !== '' ? '../' . h($p) : '';
?>
<h1 class="admin-title"><?= $isNew ? 'Neue Station' : 'Station bearbeiten'. ' – ' . h($st['number']) . ' – ' . h($st['title']) ?></h1>
<p class="task-intro">Farbig markierte Felder mit <span class="required-mark">*</span> sind zum Veröffentlichen erforderlich. Als Entwurf kannst du unvollständige Angaben speichern.</p>
<form method="post" action="station-save.php" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <input type="hidden" name="mode" value="<?= $isNew ? 'create' : 'update' ?>">
  <input type="hidden" name="orig_id" value="<?= h($id ?? '') ?>">
  <input type="hidden" name="suggestion_id" value="<?= h($suggestionId ?? '') ?>">
  <input type="hidden" name="MAX_FILE_SIZE" value="<?= (int) config('upload_max_bytes') ?>">

  <fieldset class="task-card"><legend>Stammdaten</legend>
    <div class="row">
      <div><label for="category">Kategorie</label>
        <select id="category" name="category"><?php foreach (all_categories() as $c): ?>
          <option value="<?= h($c['id']) ?>" <?= $c['id'] === $st['category'] ? 'selected' : '' ?>><?= h($c['name']) ?></option><?php endforeach; ?></select>
        <span class="muted"><a href="categories.php">Kategorien verwalten</a></span></div>
      <div><label for="status">Status</label>
        <select id="status" name="status">
          <option value="published" <?= $st['status'] === 'published' ? 'selected' : '' ?>>veröffentlicht</option>
          <option value="draft" <?= $st['status'] === 'draft' ? 'selected' : '' ?>>in Bearbeitung</option>
          <option value="archived" <?= $st['status'] === 'archived' ? 'selected' : '' ?>>archiviert</option></select></div>
    </div>
    <label class="required-label" for="title">Titel (Rätselüberschrift) <span class="required-mark">*</span></label>
    <input type="text" id="title" name="title" maxlength="200" value="<?= h($st['title']) ?>">
    <label for="teaser_text">Anreißer (optional)</label>
    <textarea id="teaser_text" name="teaser_text" maxlength="10000"><?= h($st['teaser_text']) ?></textarea>
    <p class="muted">Klartext, höchstens 10.000 Zeichen. In der Station werden zunächst drei Zeilen angezeigt.</p>
    <label class="required-label" for="hint">Hinweis <span class="required-mark">*</span></label>
    <textarea id="hint" name="hint" maxlength="1000"><?= h($st['hint']) ?></textarea>
  </fieldset>

  <fieldset class="task-card"><legend>Standort</legend>
    <div class="row">
      <div><label class="required-label" for="lat">Breitengrad <span class="required-mark">*</span></label><input type="text" id="lat" name="lat" value="<?= h($st['lat']) ?>"></div>
      <div><label class="required-label" for="lon">Längengrad <span class="required-mark">*</span></label><input type="text" id="lon" name="lon" value="<?= h($st['lon']) ?>"></div>
    </div>
    <p class="muted">Pflicht zum Veröffentlichen: Klick auf die Karte setzt die Koordinaten.</p>
    <div id="picker"></div>
  </fieldset>

  <fieldset class="task-card required-options"><legend class="required-label">Frage &amp; Antworten <span class="required-mark">*</span></legend>
    <p class="muted">Pflicht: 2–4 Antworten ausfüllen und die richtige Antwort markieren. Leere Optionen werden ignoriert.</p>
    <?php foreach ($st['options'] as $i => $text): ?>
      <div class="opt">
        <input type="radio" name="correct" value="<?= $i ?>" id="c<?= $i ?>" <?= $st['correct'] !== null && (int) $st['correct'] === $i ? 'checked' : '' ?> aria-label="Richtige Antwort <?= $i + 1 ?>">
        <input type="text" name="options[<?= $i ?>]" maxlength="500" value="<?= h($text) ?>" aria-label="Option <?= $i + 1 ?>">
      </div>
    <?php endforeach; ?>
    <p class="muted">Der Punkt markiert die richtige Antwort.</p>
  </fieldset>

  <fieldset class="task-card"><legend>Lösung</legend>
    <label class="required-label" for="solution_title">Lösungstitel <span class="required-mark">*</span></label>
    <input type="text" id="solution_title" name="solution_title" maxlength="300" value="<?= h($st['solution_title']) ?>">
    <label for="solution_caption">Bildunterschrift Lösungsfoto (optional)</label>
    <input type="text" id="solution_caption" name="solution_caption" maxlength="300" value="<?= h($st['solution_caption']) ?>">
    <label class="required-label" for="info">Info-Text <span class="required-mark">*</span></label>
    <textarea id="info" name="info" maxlength="8000" style="min-height:12rem"><?= h($st['info']) ?></textarea>
  </fieldset>

  <fieldset class="task-card"><legend>Bilder (JPEG/PNG, Anwendungs-Limit <?= (int) (config('upload_max_bytes') / 1048576) ?> MB pro Datei, <?= (int) config('upload_max_edge') ?> px)</legend>
    <p class="muted">Zusätzliche PHP-Limits: <?= h(ini_get('upload_max_filesize')) ?> pro Datei und <?= h(ini_get('post_max_size')) ?> für das gesamte Formular.</p>
    <div class="admin-media-grid">
      <div class="admin-media-item">
        <label class="required-label" for="task_image">Aufgabenfoto <span class="required-mark">*</span> (JPEG/PNG)</label>
        <img class="thumb" id="task_image_preview" data-saved="<?= $img($st['task_image']) ?>" src="<?= $img($st['task_image']) ?>" alt="Aufgabenfoto"<?= $st['task_image'] === '' ? ' hidden' : '' ?>>
        <input type="file" id="task_image" name="task_image" accept="image/jpeg,image/png" data-preview="task_image_preview">
        <p class="muted" id="task_image_preview_note" hidden>Vorschau der ausgewählten Datei. Hochgeladen wird erst beim Speichern.</p>
      </div>
      <div class="admin-media-item">
        <label for="solution_image">Lösungsfoto</label>
        <img class="thumb" id="solution_image_preview" data-saved="<?= $img($st['solution_image']) ?>" src="<?= $img($st['solution_image']) ?>" alt="Lösungsfoto"<?= $st['solution_image'] === '' ? ' hidden' : '' ?>>
        <input type="file" id="solution_image" name="solution_image" accept="image/jpeg,image/png" data-preview="solution_image_preview">
        <p class="muted" id="solution_image_preview_note" hidden>Vorschau der ausgewählten Datei. Hochgeladen wird erst beim Speichern.</p>
      </div>
    </div>
  </fieldset>

  <fieldset class="task-card"><legend>Weiterführende Links (nur http/https)</legend>
    <?php foreach ($st['links'] as $l): ?>
      <div class="row">
        <input type="text" name="link_title[]" maxlength="200" placeholder="Titel" value="<?= h($l['title']) ?>" aria-label="Linktitel">
        <input type="url" name="link_url[]" maxlength="500" placeholder="https://…" value="<?= h($l['url']) ?>" aria-label="Link-URL">
      </div>
    <?php endforeach; ?>
    <p class="muted">Weitere Links: speichern, dann erscheint eine zusätzliche leere Zeile.</p>
  </fieldset>

  <div class="admin-sticky admin-sticky--station">
    <p id="required-status" role="status" aria-live="polite"></p>
    <div class="admin-sticky-actions">
      <button class="secondary" name="save_as" value="draft" formnovalidate>Entwurf</button>
      <button class="next-button" id="station-save" formnovalidate>Speichern</button>
      <a class="btn secondary" href="index.php">Abbrechen</a>
    </div>
  </div>
</form>

<script>
  (function () {
    document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
      var preview = document.getElementById(input.dataset.preview);
      var note = document.getElementById(input.dataset.preview + '_note');
      var objectUrl = null;
      function reset() {
        if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }
        var saved = preview.dataset.saved;
        if (saved) { preview.src = saved; preview.hidden = false; } else { preview.removeAttribute('src'); preview.hidden = true; }
        note.hidden = true;
      }
      function update() {
        var file = input.files && input.files[0];
        if (!file) { reset(); return; }
        if (objectUrl) URL.revokeObjectURL(objectUrl);
        objectUrl = URL.createObjectURL(file);
        note.textContent = 'Vorschau der ausgewählten Datei. Hochgeladen wird erst beim Speichern.';
        note.hidden = false;
        preview.src = objectUrl;
        preview.hidden = false;
      }
      preview.addEventListener('error', function () {
        if (objectUrl) { note.textContent = 'Diese Datei kann im Browser nicht angezeigt werden. Bitte ein JPEG- oder PNG-Bild wählen.'; note.hidden = false; preview.hidden = true; }
      });
      input.addEventListener('change', update);
      if (input.files && input.files.length) update();
    });
  })();
</script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  (function () {
    var latEl = document.getElementById('lat'), lonEl = document.getElementById('lon');
    var fallback = [<?= json_encode($mapSettings['admin_map_lat']) ?>, <?= json_encode($mapSettings['admin_map_lon']) ?>];
    function pos() {
      if (!latEl.value.trim() || !lonEl.value.trim()) return null;
      var a = Number(latEl.value.replace(',', '.')), b = Number(lonEl.value.replace(',', '.'));
      return Number.isFinite(a) && Number.isFinite(b) && a >= -90 && a <= 90 && b >= -180 && b <= 180 ? [a, b] : null;
    }
    if (typeof L === 'undefined') return;
    var map = L.map('picker').setView(pos() || fallback, <?= (int) $mapSettings['admin_map_zoom'] ?>);
    L.tileLayer('https://tile.openstreetmap.de/{z}/{x}/{y}.png', { maxZoom: 18, attribution: '&copy; OpenStreetMap-Mitwirkende' }).addTo(map);
    var marker = pos() ? L.marker(pos()).addTo(map) : null;
    map.on('click', function (e) {
      if (marker) marker.setLatLng(e.latlng); else marker = L.marker(e.latlng).addTo(map);
      latEl.value = e.latlng.lat.toFixed(6);
      lonEl.value = e.latlng.lng.toFixed(6);
      latEl.dispatchEvent(new Event('input'));
      lonEl.dispatchEvent(new Event('input'));
    });
    function sync() {
      var point = pos();
      if (!point) { if (marker) { map.removeLayer(marker); marker = null; } return; }
      if (marker) marker.setLatLng(point); else marker = L.marker(point).addTo(map);
      map.panTo(point);
    }
    latEl.addEventListener('change', sync);
    lonEl.addEventListener('change', sync);
  })();
</script>
<script>
  (function () {
    var form = document.querySelector('form[action="station-save.php"]'), status = document.getElementById('status');
    var button = document.getElementById('station-save'), message = document.getElementById('required-status');
    function update() {
      var missing = [], fields = [['title', 'Titel'], ['hint', 'Hinweis'], ['solution_title', 'Lösungstitel'], ['info', 'Info-Text']];
      fields.forEach(function (field) { if (!document.getElementById(field[0]).value.trim()) missing.push(field[1]); });
      var lat = document.getElementById('lat').value.trim().replace(',', '.'), lon = document.getElementById('lon').value.trim().replace(',', '.');
      if (!lat || !lon || !Number.isFinite(Number(lat)) || !Number.isFinite(Number(lon)) || Number(lat) < -90 || Number(lat) > 90 || Number(lon) < -180 || Number(lon) > 180) missing.push('Standort');
      var options = Array.from(form.querySelectorAll('input[name^="options["]')), correct = form.querySelector('input[name="correct"]:checked');
      if (options.filter(function (el) { return el.value.trim(); }).length < 2) missing.push('mindestens zwei Antworten');
      if (!correct || !options[Number(correct.value)] || !options[Number(correct.value)].value.trim()) missing.push('richtige Antwort');
      if (!document.getElementById('task_image').files.length && !document.getElementById('task_image_preview').dataset.saved) missing.push('Aufgabenfoto');
      var linkTitles = form.querySelectorAll('input[name="link_title[]"]');
      form.querySelectorAll('input[name="link_url[]"]').forEach(function (input, i) {
        var value = input.value.trim(), title = linkTitles[i].value.trim(), valid = false;
        if (value) {
          try { var url = new URL(value); valid = url.protocol === 'http:' || url.protocol === 'https:'; } catch (_) {}
        }
        if ((value || title) && !valid && !missing.includes('gültige Links')) missing.push('gültige Links');
      });
      message.textContent = missing.length ? 'Für Veröffentlichung fehlt: ' + missing.join(' · ') : 'Alle Pflichtangaben erfüllt.';
      button.disabled = status.value === 'published' && missing.length > 0;
      button.textContent = status.value === 'published' ? 'Veröffentlichen' : 'Speichern';
    }
    form.addEventListener('input', update);
    form.addEventListener('change', update);
    update();
  })();
</script>
<?php admin_footer();
