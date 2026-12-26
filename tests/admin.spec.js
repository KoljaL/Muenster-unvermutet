// @ts-check
import { execFileSync } from 'node:child_process';
import { cpSync, copyFileSync, mkdirSync, readdirSync, writeFileSync } from 'node:fs';
import { resolve } from 'node:path';
import { test, expect, IS_LIVE, openGame } from './fixtures.js';

const projectRoot = process.cwd();
const testUsername = 'playwright-test';
const testPassword = 'Playwright-Test-2026!';
const png = Buffer.from(
  'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR4nGNgYAAAAAMAASsJTYQAAAAASUVORK5CYII=',
  'base64',
);

test.describe('Admin (lokale Testdatenbank)', () => {
  test.skip(IS_LIVE, 'Admin-Aktionen dürfen keine Live-Daten ändern');

  test.beforeAll(() => {
    const databasePath = process.env.MS_TEST_DB || resolve(projectRoot, '.playwright-data/game.sqlite');
    const seedAdmin = `
      $db = new PDO('sqlite:' . $argv[1]);
      $hash = password_hash('${testPassword}', PASSWORD_DEFAULT);
      $db->prepare('INSERT OR IGNORE INTO admins (username, password_hash, active, created_at) VALUES (?, ?, 1, ?)')
        ->execute(['${testUsername}', $hash, date(DATE_ATOM)]);
    `;
    execFileSync('php', ['-r', seedAdmin, databasePath], { cwd: projectRoot, stdio: 'pipe' });
  });

  test('Bildtexte entfernen nicht darstellbare Emojis am Ende', async ({}, testInfo) => {
    test.skip(testInfo.project.name !== 'Admin', 'Renderer-Test läuft einmal');
    const script = `
      require 'includes/public_text_images.php';
      [$font, $bold] = public_text_image_fonts();
      $first = tempnam(sys_get_temp_dir(), 'public-text-test-');
      $second = tempnam(sys_get_temp_dir(), 'public-text-test-');
      try {
        render_public_text_image($first, public_text_html_to_blocks('<p>Danke! 😊 ❤️</p>'), 'clean', $font, $bold);
        render_public_text_image($second, public_text_html_to_blocks('<p>Danke!</p>'), 'clean', $font, $bold);
        echo json_encode([
          'sameImage' => hash_file('sha256', $first) === hash_file('sha256', $second),
          'normalText' => public_text_remove_trailing_emoji('Münster © x'),
          'middleEmoji' => public_text_remove_trailing_emoji('😊 Danke'),
        ], JSON_UNESCAPED_UNICODE);
      } finally {
        unlink($first);
        unlink($second);
      }
    `;
    const result = JSON.parse(execFileSync('php', ['-r', script], { cwd: projectRoot, encoding: 'utf8' }));
    expect(result).toEqual({ sameImage: true, normalText: 'Münster © x', middleEmoji: '😊 Danke' });
  });

  test('Bildtexte erhalten Zeilenumbrüche und Leerzeilen', async ({}, testInfo) => {
    test.skip(testInfo.project.name !== 'Admin', 'Renderer-Test läuft einmal');
    const script = `
      require 'includes/public_text_images.php';
      [$font, $bold] = public_text_image_fonts();
      $files = [tempnam(sys_get_temp_dir(), 'public-text-test-'), tempnam(sys_get_temp_dir(), 'public-text-test-'),
        tempnam(sys_get_temp_dir(), 'public-text-test-')];
      try {
        $plain = public_text_html_to_blocks("Alpha\\r\\nBeta");
        $html = public_text_html_to_blocks('<p>Alpha<br>Beta</p>');
        $blank = public_text_html_to_blocks("Alpha\\n\\nBeta");
        $fallback = public_text_html_to_blocks_without_dom('<p>Alpha<br>Beta</p>');
        foreach ([$plain, $html, $blank] as $i => $blocks) {
          render_public_text_image($files[$i], $blocks, 'clean', $font, $bold);
        }
        echo json_encode([
          'plain' => $plain, 'html' => $html, 'blank' => $blank, 'fallback' => $fallback,
          'heading' => public_text_html_to_blocks('<h2>Alpha<br>Beta</h2>'),
          'sameImage' => hash_file('sha256', $files[0]) === hash_file('sha256', $files[1]),
          'blankDiffers' => hash_file('sha256', $files[0]) !== hash_file('sha256', $files[2]),
        ], JSON_UNESCAPED_UNICODE);
      } finally {
        foreach ($files as $file) unlink($file);
      }
    `;
    const result = JSON.parse(execFileSync('php', ['-r', script], { cwd: projectRoot, encoding: 'utf8' }));
    const text = (value, type = 'paragraph') => ({ type, text: value, url: null });
    const lineBreak = { type: 'break', text: '', url: null };
    expect(result.plain).toEqual([text('Alpha'), lineBreak, text('Beta')]);
    expect(result.html).toEqual(result.plain);
    expect(result.fallback).toEqual(result.plain);
    expect(result.blank).toEqual([text('Alpha'), lineBreak, lineBreak, text('Beta')]);
    expect(result.heading).toEqual([text('Alpha', 'heading'), lineBreak, text('Beta', 'heading')]);
    expect(result.sameImage).toBe(true);
    expect(result.blankDiffers).toBe(true);
  });

  test('Bild-URLs wechseln erst nach Erzeugung zur neuen Renderer-Version', async ({}, testInfo) => {
    test.skip(testInfo.project.name !== 'Admin', 'Renderer-Test läuft einmal');
    const script = `
      require 'includes/public_text_images.php';
      $directory = rtrim(config('upload_dir'), '/') . '/public-text/';
      if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
        throw new RuntimeException('Bildverzeichnis konnte nicht erstellt werden.');
      }
      $text = bin2hex(random_bytes(16));
      $old = $directory . public_text_image_filename('credits', $text, 'clean', '3');
      $older = $directory . public_text_image_filename('credits', $text, 'clean', '2');
      $current = $directory . public_text_image_filename('credits', $text, 'clean');
      try {
        file_put_contents($older, 'older');
        $first = public_text_image_urls('credits', $text)['clean'];
        file_put_contents($old, 'old');
        $before = public_text_image_urls('credits', $text)['clean'];
        file_put_contents($current, 'new');
        $after = public_text_image_urls('credits', $text)['clean'];
        echo json_encode(['first' => basename($first), 'before' => basename($before), 'after' => basename($after),
          'older' => basename($older), 'old' => basename($old), 'current' => basename($current)]);
      } finally {
        if (is_file($older)) unlink($older);
        if (is_file($old)) unlink($old);
        if (is_file($current)) unlink($current);
      }
    `;
    const result = JSON.parse(execFileSync('php', ['-r', script], { cwd: projectRoot, encoding: 'utf8' }));
    expect(result.first).toBe(result.older);
    expect(result.before).toBe(result.old);
    expect(result.after).toBe(result.current);
    expect(result.before).not.toBe(result.after);
  });

  test('Login, Stationen bearbeiten und archivieren, Vorschläge annehmen und ablehnen', async ({ page }, testInfo) => {
    test.skip(testInfo.project.name !== 'Admin', 'Admin-Workflow läuft einmal gegen die gemeinsame Testdatenbank');
    const suffix = `${Date.now()}-${Math.random().toString(36).slice(2, 7)}`;
    const stationTitle = `PW Station ${suffix}`;
    const editedStationTitle = `${stationTitle} bearbeitet`;
    const rejectedTitle = `PW Vorschlag abgelehnt ${suffix}`;
    const acceptedTitle = `PW Vorschlag angenommen ${suffix}`;

    await page.goto('admin/login.php');
    await page.locator('#username').fill(testUsername);
    await page.locator('#password').fill(testPassword);
    await page.getByRole('button', { name: 'Anmelden' }).click();
    await expect(page.locator('h1')).toHaveText('Stationen');

    await page.getByRole('link', { name: '+ Neue Station' }).click();
    await page.locator('#title').fill(stationTitle);
    await page.locator('#teaser_text').fill('Ein kurzer Anreißer für die Station.');
    await page.locator('#hint').fill('Playwright-Hinweis');
    await page.locator('#lat').fill('51.9622');
    await page.locator('#lon').fill('7.6278');
    await page.locator('[name="options[0]"]').fill('Richtige Antwort');
    await page.locator('[name="options[1]"]').fill('Falsche Antwort');
    await page.locator('#solution_title').fill('Playwright-Lösung');
    await page.locator('#info').fill('Playwright-Information');
    await page.waitForLoadState('load');
    await page.locator('#task_image').setInputFiles({
      name: 'test.png',
      mimeType: 'image/png',
      buffer: png,
    });
    await expect(page.locator('#task_image_preview')).toBeVisible();
    await expect(page.locator('#task_image_preview')).toHaveAttribute('src', /^blob:/);
    await expect(page.locator('#task_image_preview_note')).toContainText('Hochgeladen wird erst beim Speichern');
    await page.locator('form[action="station-save.php"]').evaluate((form) => form.requestSubmit());

    let stationRow = page.locator('.station-item').filter({ hasText: stationTitle });
    await expect(stationRow).toBeVisible();
    const pinsResponse = await page.request.get('api/map_pins.php');
    const pins = (await pinsResponse.json()).data;
    const createdStation = pins.find((station) => station.title === stationTitle);
    expect(createdStation).toBeDefined();
    expect(createdStation.id).toBe(`pw-station-${suffix}-${createdStation.number}`);
    await expect(stationRow.locator('.ico')).toHaveText(String(createdStation.number));
    const editHref = await stationRow.getByRole('link', { name: 'Bearbeiten' }).getAttribute('href');
    const editUrl = new URL(editHref, page.url()).toString();
    await page.goto(editUrl);
    await expect(page.locator('#teaser_text')).toHaveValue('Ein kurzer Anreißer für die Station.');
    await page.locator('#teaser_text').fill('Geänderter Anreißer mit <Klartext>.');
    await page.locator('#title').fill(editedStationTitle);
    await page.locator('form[action="station-save.php"]').evaluate((form) => form.requestSubmit());
    stationRow = page.locator('.station-item').filter({ hasText: editedStationTitle });
    await expect(stationRow).toBeVisible();
    const editedHref = await stationRow.getByRole('link', { name: 'Bearbeiten' }).getAttribute('href');
    expect(new URL(editedHref, page.url()).searchParams.get('id')).toBe(createdStation.id);

    const editLink = stationRow.getByRole('link', { name: 'Bearbeiten' });
    await page.goto(new URL(await editLink.getAttribute('href'), page.url()).toString());
    await expect(page.locator('#teaser_text')).toHaveValue('Geänderter Anreißer mit <Klartext>.');
    const stationId = await page.locator('[name="orig_id"]').inputValue();
    const csrf = await page.locator('main [name="csrf"]').inputValue();
    const archiveResponse = await page.request.post('admin/station-delete.php', {
      form: { id: stationId, status: 'archived', csrf },
    });
    expect(archiveResponse.ok()).toBeTruthy();
    await page.goto('admin/index.php');
    await expect(page.locator('.station-item').filter({ hasText: editedStationTitle })).toHaveClass(/station-item--archived/);

    for (const title of [rejectedTitle, acceptedTitle]) {
      const response = await page.request.post('api/submit_station.php', {
        data: { version: 1, name: title, description: 'Playwright-Testbeschreibung' },
      });
      expect(response.status()).toBe(201);
    }

    await page.goto('admin/suggestions.php');
    const rejectCard = page.locator('fieldset.task-card').filter({ hasText: rejectedTitle });
    page.on('dialog', (dialog) => dialog.accept());
    await rejectCard.getByRole('button', { name: 'Archivieren' }).click();
    await expect(page.locator('fieldset.task-card').filter({ hasText: rejectedTitle })).toHaveCount(0);

    const acceptCard = page.locator('fieldset.task-card').filter({ hasText: acceptedTitle });
    const acceptHref = await acceptCard.getByRole('link', { name: /Prüfen & freigeben/ }).getAttribute('href');
    const acceptUrl = new URL(acceptHref, page.url()).toString();
    const acceptResponse = await page.goto(acceptUrl);
    expect(acceptResponse?.status()).toBe(200);
    await page.locator('#hint').fill('Playwright-Hinweis');
    await page.locator('#lat').fill('51.9622');
    await page.locator('#lon').fill('7.6278');
    await page.locator('[name="options[0]"]').fill('Richtige Antwort');
    await page.locator('[name="options[1]"]').fill('Falsche Antwort');
    await page.locator('#c0').check();
    await page.locator('#solution_title').fill(`${acceptedTitle} Lösung`);
    await page.locator('#task_image').setInputFiles({
      name: 'test.png',
      mimeType: 'image/png',
      buffer: png,
    });
    await page.locator('form[action="station-save.php"]').evaluate((form) => form.requestSubmit());

    await expect(page.locator('.station-item').filter({ hasText: acceptedTitle })).toBeVisible();
    await page.goto('admin/suggestions.php');
    await expect(page.locator('fieldset.task-card').filter({ hasText: acceptedTitle })).toHaveCount(0);

    await page.goto('admin/settings.php');
    await expect(page.locator('input[name="settings[ui.fake_position]"][value="off"]')).toBeChecked();
    const creditsText = '<p><strong>Mitwirkende</strong></p><p><a href="https://credits.example.invalid" target="_blank" rel="noopener noreferrer">Beispiel-Link</a></p>';
    const imprintText = '<p><strong>Beispielverein Münster e. V.</strong></p><p>Vertreten durch: Erika Beispiel</p><p><a href="https://impressum.example.invalid" target="_blank" rel="noopener noreferrer">Kontakt</a></p>';
    await page.locator('#public-credits').fill(creditsText);
    await page.locator('#public-imprint').fill(imprintText);
    const routeHintText = 'Eigener Erläuterungstext zur Navigation.';
    await page.locator('#public-route-hint').fill(routeHintText);
    await page.getByRole('button', { name: 'Einstellungen speichern' }).click();
    await expect(page.getByRole('status')).toHaveText('Einstellungen gespeichert.');
    const settingsResponse = await page.request.get('api/settings.php');
    expect(settingsResponse.ok()).toBeTruthy();
    const savedSettings = await settingsResponse.json();
    expect(savedSettings.data.publicText.routeHint).toBe(routeHintText);
    expect(savedSettings.data.publicText.credits.clean).toMatch(/^uploads\/public-text\/credits-clean-.+\.png$/);
    expect(savedSettings.data.publicText.credits.night).toMatch(/^uploads\/public-text\/credits-night-.+\.png$/);
    expect(savedSettings.data.publicText.imprint.clean).toMatch(/^uploads\/public-text\/imprint-clean-.+\.png$/);
    expect(savedSettings.data.publicText.imprint.night).toMatch(/^uploads\/public-text\/imprint-night-.+\.png$/);
    expect(JSON.stringify(savedSettings.data.publicText)).not.toContain(creditsText);
    expect(JSON.stringify(savedSettings.data.publicText)).not.toContain(imprintText);

    for (const [state, expectedWithoutPreview, expectedWithPreview] of [
      ['test', false, true],
      ['on', true, true],
      ['off', false, false],
    ]) {
      await page.locator(`input[name="settings[ui.fake_position]"][value="${state}"]`).check();
      await page.getByRole('button', { name: 'Einstellungen speichern' }).click();
      await expect(page.getByRole('status')).toHaveText('Einstellungen gespeichert.');

      const withoutPreview = await (await page.request.get('api/settings.php')).json();
      const withFeaturePreview = await (await page.request.get('api/settings.php?preview=fake_position')).json();
      const withAllPreview = await (await page.request.get('api/settings.php?preview=all')).json();
      expect(withoutPreview.data.ui.fake_position).toBe(expectedWithoutPreview);
      expect(withFeaturePreview.data.ui.fake_position).toBe(expectedWithPreview);
      expect(withAllPreview.data.ui.fake_position).toBe(expectedWithPreview);
    }

    await page.locator('input[name="settings[ui.fake_position]"][value="on"]').check();
    await page.locator('input[name="settings[ui.location_gate]"][value="on"]').check();
    await page.getByRole('button', { name: 'Einstellungen speichern' }).click();
    await expect(page.getByRole('status')).toHaveText('Einstellungen gespeichert.');
    const activePins = (await (await page.request.get('api/map_pins.php')).json()).data;
    await openGame(page, { path: `index.html?station=${activePins[0].id}` });
    await expect(page.locator('[data-act="fake"]')).toBeVisible();

    await page.goto('admin/settings.php');
    await page.locator('input[name="settings[ui.fake_position]"][value="off"]').check();
    await page.locator('input[name="settings[ui.location_gate]"][value="test"]').check();
    await page.getByRole('button', { name: 'Einstellungen speichern' }).click();
    await expect(page.getByRole('status')).toHaveText('Einstellungen gespeichert.');

    await page.locator('#database-file').setInputFiles({
      name: 'invalid.sqlite',
      mimeType: 'application/vnd.sqlite3',
      buffer: Buffer.from('keine SQLite-Datenbank'),
    });
    await page.getByRole('button', { name: 'Datenbank importieren' }).click();
    await expect(page.getByRole('alert')).toHaveText('Die Sicherungsdatei ist ungültig oder die Datenbank konnte nicht ersetzt werden.');

    const downloadPromise = page.waitForEvent('download');
    await page.getByRole('button', { name: 'Datenbank exportieren' }).click();
    const download = await downloadPromise;
    expect(download.suggestedFilename()).toMatch(/^\d{8}-ms-unvermutet\.sqlite$/);
    const backupPath = await download.path();
    expect(backupPath).toBeTruthy();
    await page.locator('#database-file').setInputFiles(backupPath);
    await page.getByRole('button', { name: 'Datenbank importieren' }).click();
    await expect(page.getByRole('status')).toHaveText('Die Datenbank wurde erfolgreich importiert.');

    await page.goto('admin/index.php');
    await expect(page.locator('.station-item').filter({ hasText: editedStationTitle })).toBeVisible();

    await page.addInitScript(() => {
      localStorage.setItem('muenster-unvermutet:intro-state', 'closed');
      localStorage.setItem('muenster-unvermutet:stats-consent', 'denied');
    });
    await page.goto('index.html');
    await page.locator('.tab[data-t="more"]').tap();
    await expect(page.locator('#publicCredits')).toBeVisible();
    await expect(page.locator('#publicCreditsImage')).toHaveAttribute('alt', 'Credits / Mitwirkende');
    await expect(page.locator('#publicCreditsImage')).toHaveAttribute('src', /credits-(clean|night)-.+\.png$/);
    await expect(page.locator('#publicImprintImage')).toHaveAttribute('alt', 'Impressum');
    await expect(page.locator('#publicImprintImage')).toHaveAttribute('src', /imprint-(clean|night)-.+\.png$/);
    await page.locator('#lookSeg button[data-look="night"]').tap();
    await expect(page.locator('#publicCreditsImage')).toHaveAttribute('src', /credits-night-.+\.png$/);
    await expect(page.locator('#publicImprintImage')).toHaveAttribute('src', /imprint-night-.+\.png$/);
    const sectionOrder = await page.locator('#p-more').evaluate((panel) => {
      const ids = ['publicCredits', 'publicImprint'].map((id) => Array.from(panel.children).indexOf(document.getElementById(id)));
      const attribution = Array.from(panel.children).findIndex((child) => child.textContent.includes('Kartendaten'));
      return { ids, attribution };
    });
    expect(sectionOrder.ids.every((index) => index >= 0 && index < sectionOrder.attribution)).toBe(true);
  });

  test('Cronjob-Backup ist ohne konfiguriertes Token geschlossen und erstellt geprüfte Sicherungen', async ({ request }, testInfo) => {
    test.skip(IS_LIVE, 'Backup-Endpunkt darf im Live-Test nicht aufgerufen werden');
    const missingToken = await request.get('api/backup.php', { headers: { 'X-Forwarded-Proto': 'https' } });
    const wrongToken = await request.get('api/backup.php?token=unbekannter-test-token', { headers: { 'X-Forwarded-Proto': 'https' } });
    const insecureRequest = await request.get('api/backup.php?token=unbekannter-test-token');
    for (const response of [missingToken, wrongToken, insecureRequest]) {
      expect(response.status()).toBe(403);
      expect(response.headers()['cache-control']).toBe('no-store');
      expect(await response.text()).not.toContain('unbekannter-test-token');
    }

    const databasePath = resolve(projectRoot, '.playwright-data/game.sqlite');
    const backupDirectory = testInfo.outputPath('cron-backups');
    const script = `
      require 'includes/backup.php';
      $databasePath = $argv[1];
      $backupDirectory = $argv[2];
      $source = new SQLite3($databasePath, SQLITE3_OPEN_READONLY);
      $before = (int) $source->querySingle('SELECT COUNT(*) FROM stations');
      $source->close();
      $first = create_database_backup($databasePath, $backupDirectory);
      $second = create_database_backup($databasePath, $backupDirectory);
      $files = glob($backupDirectory . '/game-*.sqlite');
      $checks = [];
      foreach ($files as $file) {
        $backup = new SQLite3($file, SQLITE3_OPEN_READONLY);
        $checks[] = [$backup->querySingle('PRAGMA integrity_check'), (int) $backup->querySingle('SELECT COUNT(*) FROM stations'), fileperms($file) & 0777];
        $backup->close();
      }
      $source = new SQLite3($databasePath, SQLITE3_OPEN_READONLY);
      $after = (int) $source->querySingle('SELECT COUNT(*) FROM stations');
      $source->close();
      echo json_encode(['names' => [$first, $second], 'checks' => $checks, 'sourceCount' => [$before, $after]]);
    `;
    const result = JSON.parse(execFileSync('php', ['-r', script, databasePath, backupDirectory], {
      cwd: projectRoot,
      encoding: 'utf8',
      stdio: 'pipe',
    }));
    expect(result.names[0]).not.toBe(result.names[1]);
    expect(result.names.every((name) => /^game-\d{8}-\d{6}(?:-\d{2,})?\.sqlite$/.test(name))).toBe(true);
    expect(result.checks).toHaveLength(2);
    expect(result.checks.every(([integrity, count, permissions]) => integrity === 'ok' && count === result.sourceCount[0] && permissions === 0o600)).toBe(true);
    expect(result.sourceCount[1]).toBe(result.sourceCount[0]);

    const fixtureRoot = testInfo.outputPath('authenticated-backup');
    mkdirSync(fixtureRoot, { recursive: true });
    cpSync(resolve(projectRoot, 'includes'), resolve(fixtureRoot, 'includes'), { recursive: true });
    cpSync(resolve(projectRoot, 'api'), resolve(fixtureRoot, 'api'), { recursive: true });
    cpSync(resolve(projectRoot, 'setup'), resolve(fixtureRoot, 'setup'), { recursive: true });
    mkdirSync(resolve(fixtureRoot, 'data'), { recursive: true });
    copyFileSync(databasePath, resolve(fixtureRoot, 'data/game.sqlite'));
    const fixtureToken = 'playwright-cron-backup-test-token';
    const configPath = resolve(fixtureRoot, 'includes/config.local.php');
    const backupPath = resolve(fixtureRoot, 'api/backup.php');
    const invokeEndpoint = (token) => execFileSync('php', ['-r', `
      $_SERVER['HTTPS'] = 'on';
      $_SERVER['REQUEST_METHOD'] = 'GET';
      $_GET = $argv[2] === '' ? [] : ['token' => $argv[2]];
      require $argv[1];
    `, backupPath, token], {
      cwd: fixtureRoot,
      encoding: 'utf8',
      stdio: 'pipe',
    });
    writeFileSync(configPath, `<?php return ['debug' => false];`);
    const unconfiguredOutput = invokeEndpoint(fixtureToken);
    expect(JSON.parse(unconfiguredOutput).error.code).toBe('forbidden');
    writeFileSync(configPath, `<?php return ['debug' => false, 'backup_token' => '${fixtureToken}'];`);
    const wrongTokenOutput = invokeEndpoint('wrong-test-token');
    expect(JSON.parse(wrongTokenOutput).error.code).toBe('forbidden');
    expect(readdirSync(resolve(fixtureRoot, 'data')).filter((name) => name.endsWith('.sqlite'))).toHaveLength(1);

    const endpointOutput = invokeEndpoint(fixtureToken);
    expect(JSON.parse(endpointOutput)).toEqual({ ok: true });
    expect(endpointOutput).not.toContain(fixtureToken);
    expect(endpointOutput).not.toContain(fixtureRoot);
    expect(readdirSync(resolve(fixtureRoot, 'data/backups')).filter((name) => name.endsWith('.sqlite'))).toHaveLength(1);
  });

  test('Fehlerprotokoll zeigt Serverfehler und filtert nach Herkunft', async ({ page }, testInfo) => {
    test.skip(testInfo.project.name !== 'Admin', 'Admin-Workflow läuft einmal gegen die gemeinsame Testdatenbank');
    const marker = `PW Serverfehler ${Date.now()}`;
    const databasePath = resolve(projectRoot, '.playwright-data/game.sqlite');
    const script = `
      putenv('MS_DB_PATH=' . $argv[1]);
      require 'includes/database.php';
      log_server_error('pw-test', new RuntimeException($argv[2]));
      db()->prepare("INSERT INTO client_errors (origin, message, created_at) VALUES ('client', ?, ?)")->execute(['PW Clientfehler', date(DATE_ATOM)]);
    `;
    execFileSync('php', ['-r', script, databasePath, marker], { cwd: projectRoot, stdio: 'pipe' });

    await page.goto('admin/login.php');
    await page.locator('#username').fill(testUsername);
    await page.locator('#password').fill(testPassword);
    await page.getByRole('button', { name: 'Anmelden' }).click();
    await page.getByRole('link', { name: 'Fehler', exact: true }).click();
    await expect(page.locator('h1')).toHaveText('Fehlerprotokoll');
    await expect(page.locator('tbody tr', { hasText: marker }).first()).toContainText('Server');

    await page.getByRole('link', { name: 'Server', exact: true }).click();
    await expect(page.locator('tbody tr', { hasText: marker }).first()).toBeVisible();
    await expect(page.locator('tbody tr', { hasText: 'PW Clientfehler' })).toHaveCount(0);

    await page.getByRole('link', { name: 'Spiel (Browser)' }).click();
    await expect(page.locator('tbody tr', { hasText: 'PW Clientfehler' }).first()).toBeVisible();
    await expect(page.locator('tbody tr', { hasText: marker })).toHaveCount(0);
  });

  test('Error-Handler protokollieren Warnungen (begrenzt) und Fatal Errors, aber keine Notices oder @-Meldungen', async ({}, testInfo) => {
    test.skip(testInfo.project.name !== 'Admin', 'Läuft einmal gegen die gemeinsame Testdatenbank');
    const databasePath = resolve(projectRoot, '.playwright-data/game.sqlite');
    // Jeder Lauf leert zuerst die Testeinträge. Über stdin statt -r, weil php -r Exception-Handler für Top-Level-Exceptions nicht aufruft.
    const run = (body) => execFileSync('php', [], { cwd: projectRoot, stdio: 'pipe', env: { ...process.env, MS_DB_PATH: databasePath }, input: `<?php
      require 'includes/error_handling.php';
      db()->exec("DELETE FROM client_errors WHERE message LIKE 'pw-handler%'");
      install_error_handlers('pw-handler', function ($e) {});
      ${body}
    ` });
    const count = () => Number(execFileSync('php', ['-r', `
      $db = new PDO('sqlite:' . $argv[1]);
      echo $db->query("SELECT COUNT(*) FROM client_errors WHERE message LIKE 'pw-handler%'")->fetchColumn();
    `, databasePath], { encoding: 'utf8' }));

    run(`trigger_error('notice', E_USER_NOTICE); @trigger_error('stumm', E_USER_WARNING);`);
    expect(count()).toBe(0);

    run(`for ($i = 0; $i < 20; $i++) trigger_error('warnung ' . $i, E_USER_WARNING);`);
    expect(count()).toBe(5);

    run(`throw new RuntimeException('boom');`);
    expect(count()).toBe(1);

    // Ein Fatal Error beendet PHP mit Fehlercode; protokolliert wird er trotzdem.
    try { run(`ini_set('memory_limit', '2M'); $a = []; while (true) { $a[] = str_repeat('x', 100000); }`); } catch (e) { /* erwartet */ }
    expect(count()).toBe(1);
  });
});
