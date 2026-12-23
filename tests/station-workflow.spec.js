// @ts-check
import { execFileSync } from 'node:child_process';
import { existsSync } from 'node:fs';
import { resolve } from 'node:path';
import { test, expect, IS_LIVE } from './fixtures.js';

const png = Buffer.from('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR4nGNgYAAAAAMAASsJTYQAAAAASUVORK5CYII=', 'base64');
const dbPath = process.env.MS_TEST_DB || resolve('.playwright-data/game.sqlite');

test.skip(IS_LIVE, 'Admin-Aktionen dürfen keine Live-Daten ändern');
test.beforeAll(() => {
  execFileSync('php', ['-r', '$db = new PDO("sqlite:" . $argv[1]); $s = $db->prepare("INSERT OR IGNORE INTO admins (username, password_hash, active, created_at) VALUES (?, ?, 1, ?)"); $s->execute(["workflow-test", password_hash("Workflow-Test-2026!", PASSWORD_DEFAULT), date(DATE_ATOM)]);', dbPath]);
});

test('Entwurf, Veröffentlichung, Archivierung und endgültiges Löschen', async ({ page }) => {
  const title = `Entwurf ${Date.now()}`;
  await page.setViewportSize({ width: 1280, height: 900 });
  await page.goto('admin/login.php');
  await page.locator('#username').fill('workflow-test');
  await page.locator('#password').fill('Workflow-Test-2026!');
  await page.getByRole('button', { name: 'Anmelden' }).click();
  await page.getByRole('link', { name: '+ Neue Station' }).click();

  const marks = page.locator('.required-label .required-mark');
  await expect(marks).toHaveCount(8);
  expect(await marks.evaluateAll((elements) => elements.every((mark) =>
    getComputedStyle(mark).color !== getComputedStyle(mark.parentElement).color,
  ))).toBe(true);
  await expect(page.locator('.admin-sticky')).not.toHaveCSS('background-color', 'rgba(0, 0, 0, 0)');
  const buttonBoxes = await page.locator('.admin-sticky-actions > *').evaluateAll((elements) =>
    elements.map((element) => ({ top: element.getBoundingClientRect().top, fits: element.scrollWidth <= element.clientWidth })),
  );
  expect(buttonBoxes.every((box) => box.top === buttonBoxes[0].top && box.fits)).toBe(true);

  await expect(page.locator('#lat')).toHaveValue('');
  await expect(page.locator('#lon')).toHaveValue('');
  await expect(page.locator('#station-save')).toBeDisabled();
  await expect(page.locator('#required-status')).toContainText('Standort');
  await page.locator('#title').fill(title);
  await expect(page.getByRole('button', { name: 'Entwurf' })).toBeEnabled();
  await page.locator('[name="options[2]"]').fill('Spätere Antwort');
  await page.locator('[name="link_title[]"]').first().fill('Unvollständiger Link');
  await page.getByRole('button', { name: 'Entwurf' }).click();

  const row = page.locator('.station-item').filter({ hasText: title });
  await expect(row).toContainText('in Bearbeitung');
  const draftId = new URL(await row.getByRole('link', { name: 'Bearbeiten' }).getAttribute('href'), page.url()).searchParams.get('id');
  expect((await page.request.get(`api/get_details.php?id=${draftId}`)).status()).toBe(404);
  const track = await page.request.post('api/track.php', {
    headers: { Origin: new URL(page.url()).origin },
    data: { playerId: '01234567-89ab-cdef-0123-456789abcdef', event: 'opened', stationId: draftId },
  });
  expect(track.status()).toBe(404);
  await row.getByRole('link', { name: 'Bearbeiten' }).click();
  await expect(page.locator('[name="options[2]"]')).toHaveValue('Spätere Antwort');
  await expect(page.locator('[name="link_title[]"]').first()).toHaveValue('Unvollständiger Link');
  await expect(page.locator('#lat')).toHaveValue('');
  await page.locator('#status').selectOption('published');
  await page.locator('form[action="station-save.php"]').evaluate((form) => form.requestSubmit());
  await expect(page.getByRole('alert').first()).toBeVisible();
  await expect(page.locator('[name="options[2]"]')).toHaveValue('Spätere Antwort');
  await page.locator('#hint').fill('Hinweis');
  await page.locator('[name="link_url[]"]').first().fill('https://example.invalid/');
  await page.locator('#lat').fill('51.9622');
  await page.locator('#lon').fill('7.6278');
  await page.locator('[name="options[0]"]').fill('Richtig');
  await page.locator('#c0').check();
  await page.locator('#solution_title').fill('Lösung');
  await page.locator('#info').fill('Information');
  await page.locator('#task_image').setInputFiles({ name: 'test.png', mimeType: 'image/png', buffer: png });
  await page.locator('#status').selectOption('published');
  await expect(page.locator('#station-save')).toBeEnabled();
  await page.locator('#station-save').click();
  await expect(row).toContainText('veröffentlicht');
  const pins = await (await page.request.get('api/map_pins.php')).json();
  expect(pins.data.some((pin) => pin.title === title)).toBe(true);
  const stationId = new URL(await row.getByRole('link', { name: 'Bearbeiten' }).getAttribute('href'), page.url()).searchParams.get('id');
  const csrf = await row.locator('input[name="csrf"]').inputValue();
  await page.request.post('admin/station-purge.php', { maxRedirects: 0, form: {
    csrf, kind: 'station', id: stationId, confirmation: title,
  } });
  await page.reload();
  await expect(page.getByRole('alert')).toContainText('Archivierter Eintrag nicht gefunden');
  await expect(row).toContainText('veröffentlicht');

  await row.getByRole('button', { name: 'Archivieren' }).click();
  await expect(row).toContainText('archiviert');
  await row.locator('summary').click();
  await row.locator('input[name="confirmation"]').fill('Falscher Name');
  await row.getByRole('button', { name: 'Endgültig löschen' }).click();
  await expect(page.getByRole('alert')).toContainText('Name stimmt nicht');
  await row.locator('summary').click();
  await row.locator('input[name="confirmation"]').fill(title);
  await row.getByRole('button', { name: 'Endgültig löschen' }).click();
  await expect(row).toHaveCount(0);
});

test('Eingereichte Vorschläge behalten Herkunft und Bild bis zur Löschung', async ({ page }) => {
  const title = `Vorschlag ${Date.now()}`;
  execFileSync('php', ['-r', '$db = new PDO("sqlite:" . $argv[1]); $s = $db->prepare("DELETE FROM rate_limits WHERE bucket = ? AND key = ?"); $s->execute(["suggest", "127.0.0.1"]);', dbPath]);
  await page.goto('admin/login.php');
  await page.locator('#username').fill('workflow-test');
  await page.locator('#password').fill('Workflow-Test-2026!');
  await page.getByRole('button', { name: 'Anmelden' }).click();
  const response = await page.request.post('api/submit_station.php', { multipart: {
    title, hint: 'Hinweis', question: 'Frage', info: 'Information', category: 'detail',
    name: 'Testperson', email: 'test@example.invalid', lat: '51.9622', lon: '7.6278',
    'options[0]': 'Ja', 'options[1]': 'Nein', correct: '0',
    task_image: { name: 'test.png', mimeType: 'image/png', buffer: png },
  } });
  expect(response.status()).toBe(201);
  await page.reload();
  const row = page.locator('.station-item').filter({ hasText: title });
  await expect(row).toContainText('Testperson');
  await expect(row).toContainText('test@example.invalid');
  await expect(row).toContainText('vorgeschlagen');
  await row.getByRole('button', { name: 'Archivieren' }).click();
  await expect(row).toContainText('archiviert');
  await row.getByRole('link', { name: 'Bearbeiten' }).click();
  await expect(page.locator('#task_image_preview')).toBeVisible();
  const path = await page.locator('#task_image_preview').getAttribute('data-saved');
  expect(path).toMatch(/uploads\/[a-f0-9]{32}\.png$/);
  const file = resolve(path.replace(/^\.\.\//, ''));
  expect(existsSync(file)).toBe(true);
  await page.locator('#status').selectOption('draft');
  await page.locator('#station-save').click();
  await expect(row).toContainText('Testperson');
  await expect(row).toContainText('in Bearbeitung');
  const sharedTitle = `Geteiltes Bild ${Date.now()}`;
  execFileSync('php', ['-r', '$db = new PDO("sqlite:" . $argv[1]); $s = $db->prepare("INSERT INTO stations (id, number, title, hint, lat, lon, correct_option_index, solution_title, info, task_image, category, status, created_at, updated_at) SELECT ?, (SELECT MAX(number)+1 FROM stations), ?, hint, lat, lon, correct_option_index, solution_title, info, task_image, category, ?, created_at, updated_at FROM stations WHERE title = ?"); $s->execute(["shared-" . $argv[3], $argv[2], "archived", $argv[3]]);', dbPath, sharedTitle, title]);
  await row.getByRole('button', { name: 'Archivieren' }).click();
  await row.locator('summary').click();
  await row.locator('input[name="confirmation"]').fill(title);
  await row.getByRole('button', { name: 'Endgültig löschen' }).click();
  await expect(row).toHaveCount(0);
  expect(existsSync(file)).toBe(true);
  await page.reload();
  const shared = page.locator('.station-item').filter({ hasText: sharedTitle });
  await shared.locator('summary').click();
  await shared.locator('input[name="confirmation"]').fill(sharedTitle);
  await shared.getByRole('button', { name: 'Endgültig löschen' }).click();
  await expect(shared).toHaveCount(0);
  expect(existsSync(file)).toBe(false);
  const referenced = execFileSync('php', ['-r', '$db = new PDO("sqlite:" . $argv[1]); $s = $db->prepare("SELECT COUNT(*) FROM station_suggestions WHERE title = ?"); $s->execute([$argv[2]]); echo $s->fetchColumn();', dbPath, title], { encoding: 'utf8' });
  expect(referenced.trim()).toBe('0');
});

test('Kartenstartansicht wird gespeichert und setzt keinen Standort', async ({ page }) => {
  await page.goto('admin/login.php');
  await page.locator('#username').fill('workflow-test');
  await page.locator('#password').fill('Workflow-Test-2026!');
  await page.getByRole('button', { name: 'Anmelden' }).click();
  await page.goto('admin/settings.php');
  await expect(page.locator('#admin-map-lat')).toHaveCount(1);
  await page.locator('#admin-map-lat').fill('51.95');
  await page.locator('#admin-map-lon').fill('7.62');
  await page.locator('#admin-map-zoom').fill('14');
  await expect(page.locator('#admin-map-lat')).toHaveValue(/51\.95/);
  await expect(page.locator('#admin-map-lon')).toHaveValue(/7\.62/);
  await expect(page.locator('#admin-map-zoom')).toHaveValue('14');
  const saved = page.waitForRequest((request) => request.url().endsWith('/admin/settings-save.php') && request.method() === 'POST');
  await page.getByRole('button', { name: 'Einstellungen speichern' }).click();
  const posted = new URLSearchParams((await saved).postData());
  expect(posted.get('admin_map[admin_map_lat]')).toMatch(/51\.95/);
  expect(Number(posted.get('admin_map[admin_map_lon]'))).toBeCloseTo(7.62, 4);
  expect(posted.get('admin_map[admin_map_zoom]')).toBe('14');
  await expect(page.getByRole('status')).toContainText('Einstellungen gespeichert');
  await expect(page.locator('#admin-map-lat')).toHaveValue(/51\.95/);
  await expect(page.locator('#admin-map-lon')).toHaveValue(/7\.62/);
  await expect(page.locator('#admin-map-zoom')).toHaveValue('14');
  await page.getByRole('button', { name: 'Stationsdatenbank aktualisieren' }).click();
  await expect(page.getByRole('status')).toContainText('bereits aktuell');
  await page.goto('admin/station-edit.php');
  await expect(page.locator('#lat')).toHaveValue('');
  await expect(page.locator('#lon')).toHaveValue('');
  await expect(page.locator('#picker .leaflet-marker-icon')).toHaveCount(0);
  await page.locator('#picker').click();
  await expect(page.locator('#picker .leaflet-marker-icon')).toHaveCount(1);
  expect(Number(await page.locator('#lat').inputValue())).toBeCloseTo(51.95, 2);
  expect(Number(await page.locator('#lon').inputValue())).toBeCloseTo(7.62, 2);
});

test('Entwürfe und serverseitige Pflichtprüfung funktionieren ohne JavaScript', async ({ browser, baseURL }) => {
  const context = await browser.newContext({ baseURL, javaScriptEnabled: false });
  const page = await context.newPage();
  const title = `Ohne JavaScript ${Date.now()}`;
  try {
    await page.goto('admin/login.php');
    await page.locator('#username').fill('workflow-test');
    await page.locator('#password').fill('Workflow-Test-2026!');
    await page.getByRole('button', { name: 'Anmelden' }).click();
    await page.goto('admin/station-edit.php');
    await page.locator('#title').fill(title);
    await page.locator('#station-save').click();
    await expect(page.getByRole('alert').first()).toBeVisible();
    await expect(page.locator('#title')).toHaveValue(title);
    await page.getByRole('button', { name: 'Entwurf' }).click();
    const row = page.locator('.station-item').filter({ hasText: title });
    await expect(row).toContainText('in Bearbeitung');
    await row.getByRole('button', { name: 'Archivieren' }).click();
    await row.locator('summary').click();
    await row.locator('input[name="confirmation"]').fill(title);
    await row.getByRole('button', { name: 'Endgültig löschen' }).click();
    await expect(row).toHaveCount(0);
  } finally {
    await context.close();
  }
});
