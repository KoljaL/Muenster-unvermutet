<?php
declare(strict_types=1);

require __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/../includes/settings.php';
require_once __DIR__ . '/../includes/public_text_images.php';
require_admin();
require_post();

$values = $_POST['settings'] ?? null;
$locationValues = $_POST['location'] ?? null;
if (!is_array($values) || !is_array($locationValues) || !is_array($_POST['public_text'] ?? null) || !is_array($_POST['admin_map'] ?? null)) {
    flash('err', 'Bitte wähle für alle Optionen einen gültigen Wert.');
    redirect('settings.php');
}

try {
    $validatedLocationSettings = validate_location_settings($locationValues);
    $validatedPublicTexts = validate_public_text_settings($_POST['public_text']);
    $validatedMap = validate_admin_map_settings($_POST['admin_map']);
    generate_public_text_images($validatedPublicTexts);
    save_ui_settings($values);
    save_location_settings($validatedLocationSettings);
    save_public_text_settings($validatedPublicTexts);
    save_admin_map_settings($validatedMap);
} catch (InvalidArgumentException $error) {
    flash('err', 'Ungültige oder unvollständige Einstellungen: ' . $error->getMessage());
    redirect('settings.php');
} catch (PublicTextImageRenderException $error) {
    log_server_error('muenster-admin public-text image rendering', $error);
    flash('err', $error->getMessage());
    redirect('settings.php');
} catch (Throwable $error) {
    log_server_error('muenster-admin settings-save', $error);
    flash('err', 'Die Einstellungen konnten nicht gespeichert werden.');
    redirect('settings.php');
}

flash('ok', 'Einstellungen gespeichert.');
redirect('settings.php');
