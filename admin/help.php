<?php
declare(strict_types=1);

require __DIR__ . '/_bootstrap.php';
$admin = require_admin();

admin_header('Hilfe', $admin);
?>
<h1 class="admin-title">Hilfe &amp; Dokumentation</h1>

<details class="how-to">
  <summary>Stationen verwalten</summary>
  <div>
    <ul>
      <li><strong>Neue Station:</strong> Unter „Stationen“ auf „+ Neue Station“ klicken. Ein Entwurf im Status „in Bearbeitung“ darf unvollständig gespeichert werden. Für die Veröffentlichung müssen alle farbig markierten Pflichtangaben erfüllt sein.</li>
      <li><strong>Nummer und ID</strong> werden automatisch vergeben, sind unveränderlich und werden daher nicht angezeigt. Die ID setzt sich beim Anlegen aus dem Titel-Slug und der Stationsnummer zusammen.</li>
      <li><strong>Standort:</strong> Neue Stationen beginnen ohne Koordinaten. Ein Klick auf die Karte setzt sie. Die anfängliche Kartenansicht wird unter „Einstellungen“ festgelegt.</li>
      <li><strong>Archivieren</strong> blendet eine Station im Spiel aus; sie kann wieder in Bearbeitung genommen werden. Archivierte Einträge können nach Eingabe ihres Namens endgültig gelöscht werden; dabei werden auch ihre stationsbezogenen Statistiken entfernt. Sicherungen bleiben erhalten.</li>
    </ul>
  </div>
</details>

<details class="how-to">
  <summary>Kategorien verwalten</summary>
  <div>
    <ul>
      <li>Unter „Kategorien“ sind alle Kategorien mit Bild, Farbe, Beschreibung und Anzahl der Stationen aufgelistet.</li>
      <li><strong>Neue Kategorie:</strong> „+ Neue Kategorie“ wählen, Name, Beschreibung und Farbe festlegen und optional ein Bild hochladen.</li>
      <li><strong>Bild:</strong> JPEG oder PNG, möglichst quadratisch. Beim Bearbeiten ersetzt ein neues Bild das bisherige; „Symbol entfernen“ löscht es.</li>
      <li><strong>Bearbeiten:</strong> Name, Beschreibung, Farbe und Bild sind änderbar. Die interne Kennung bleibt gleich, bestehende Stationen behalten ihre Kategorie.</li>
      <li><strong>Löschen</strong> ist nur für Kategorien ohne Stationen möglich. Ordne Stationen vorher einer anderen Kategorie zu.</li>
      <li>Die Kategorien stehen öffentlich unter <code>api/categories.php</code> zur Verfügung.</li>
    </ul>
  </div>
</details>

<details class="how-to">
  <summary>Vorschläge</summary>
  <div>
    <ul>
      <li>Neue Einsendungen erscheinen zunächst als <strong>offen</strong> unter „Vorschläge“ und werden nicht automatisch veröffentlicht.</li>
      <li>Ein Klick auf den Titel oder auf „Prüfen &amp; freigeben“ öffnet das Stationsformular mit den vorgeschlagenen Texten, Koordinaten, Antworten und Bildern.</li>
      <li>Prüfe insbesondere Standort, Aufgaben- und Lösungsfoto, richtige Antwort, Kategorie und Pflichtfelder. Ändere die Inhalte direkt im Formular und speichere anschließend.</li>
      <li>Beim Speichern wird der Vorschlag als Station übernommen; je nach gewähltem Status bleibt er ein Entwurf, wird veröffentlicht oder archiviert. Herkunft und vorhandene Einreicherangaben bleiben im Admin-Bereich sichtbar.</li>
      <li>Mit „Archivieren“ bleibt der Vorschlag samt Bildern erhalten und kann später bearbeitet oder endgültig gelöscht werden.</li>
    </ul>
  </div>
</details>

<details class="how-to">
  <summary>Einstellungen: Funktionen ein- und ausschalten</summary>
  <div>
    <ul>
      <li>Alle Schalter findest du im Menü „Einstellungen“. Nach dem Klick auf „Einstellungen speichern“ (unten auf der Seite) gelten sie sofort für alle Besucher.</li>
      <li><strong>Aus:</strong> Die Funktion ist für niemanden sichtbar. <strong>An:</strong> Alle Besucher sehen sie.</li>
      <li><strong>Test:</strong> Die Funktion erscheint nur mit dem passenden Vorschau-Parameter. Öffne dazu die Webseite und hänge <code>?preview=all</code> an die Adresse an, z. B. <code>https://deine-seite.de/?preview=all</code>. Für einzelne Funktionen reicht <code>?preview=funktion</code>. Der Parameter ist öffentlich und keine Anmeldung oder Zugriffskontrolle.</li>
      <li><strong>Credits und Impressum:</strong> Die beiden Texte kannst du weiter unten auf der Einstellungsseite bearbeiten. Sie erscheinen in der Ansicht „Mehr“ oberhalb des OpenStreetMap-Hinweises. HTML für Absätze, Überschriften, Listen und Links wird dargestellt. Mit <code>target="_blank" rel="noopener noreferrer"</code> öffnet sich ein Link in einem neuen Tab. Nur vertrauenswürdige Administratoren sollten diese Texte bearbeiten.</li>
      <li><strong>Karte:</strong>
        <ul>
          <li><em>Station vorschlagen</em> – der Knopf „+ Station vorschlagen“ unter der Karte. Die Einsendungen landen bei dir im Menü „Vorschläge“.</li>
          <li><em>Kategorien-Legende</em> – die farbige Liste unter der Karte. Besucher können damit Stationen einer Kategorie ausblenden.</li>
          <li><em>Stationsliste</em> – die Liste „Alle Stationen“ unter der Karte. Sie hilft Menschen, die die Karte nicht gut bedienen können.</li>
          <li><em>OSM-Orientierungskarte</em> – die kleine Karte innerhalb einer Aufgabe, die Ziel und eigenen Standort zeigt.</li>
        </ul>
      </li>
      <li><strong>Aufgaben:</strong>
        <ul>
          <li><em>Hinweis-Schaltfläche</em> – der Knopf „Hinweis anzeigen“ in der Aufgabe. Der Text kommt aus dem Feld „Hinweis“ der Station.</li>
          <li><em>Lösungs-Schaltfläche</em> – der Knopf „Lösung anzeigen“. Wer nicht weiterkommt, sieht damit die Lösung.</li>
          <li><em>Standortabhängige Antwortfreigabe</em> – siehe unten.</li>
          <li><em>Fake Position (Dev)</em> – zeigt bei aktiver Standortprüfung einen Knopf, der die Koordinaten der Station als eigene Position verwendet. Auf produktiven Seiten auf <strong>Aus</strong> lassen. Die Vorschau schützt nicht vor Besuchern, die den Parameter kennen.</li>
          <li><em>Abschluss-Screen</em> – die Seite „Geschafft – Münster entdeckt!“ nach der letzten gelösten Station.</li>
        </ul>
      </li>
    </ul>
  </div>
</details>

<details class="how-to">
  <summary>Cronjob-Datenbank-Backup</summary>
  <div>
    <ul>
      <li>Der Cronjob-Endpunkt lautet <code>api/backup.php</code> und akzeptiert ausschließlich HTTPS-GET-Aufrufe mit einem geheimen Token.</li>
      <li>Hinterlege auf dem Webspace in <code>includes/config.local.php</code> einen langen, zufälligen Token unter dem Schlüssel <code>backup_token</code>. Lege ihn nicht im Repository oder in der Datenbank ab.</li>
      <li>Der Cronjob erstellt eine zeitgestempelte SQLite-Sicherung in <code>data/backups/</code>. Das Verzeichnis ist per <code>.htaccess</code> gegen direkten Webzugriff gesperrt.</li>
      <li>Behandle die Cronjob-URL vertraulich, da URLs in Serverprotokollen auftauchen können. Schütze die Logs und rotiere den Token, wenn er offengelegt wurde.</li>
    </ul>
  </div>
</details>

<details class="how-to">
  <summary>Standortprüfung (Besucher müssen vor Ort sein)</summary>
  <div>
    <ul>
      <li>Wenn „Standortabhängige Antwortfreigabe“ unter „Einstellungen“ → „Aufgaben“ auf <strong>An</strong> steht, sehen Besucher die Antwortmöglichkeiten und die Lösung erst, wenn sie am Ort der Station sind. Der Browser fragt dazu das Handy nach dem Standort; Besucher müssen das erlauben.</li>
      <li>Ob jemand „vor Ort“ ist, wird mit dem Standort verglichen, den du im Stationsformular (Menü „Stationen“) auf der Karte gesetzt hast. Prüfe deshalb, dass dieser Punkt genau stimmt.</li>
      <li><strong>Prüfungsradius:</strong> Wie viele Meter Besucher höchstens vom Ziel entfernt sein dürfen. Größer = großzügiger (empfohlen: 50 m; in engen Gassen oder bei schlechtem Empfang etwas mehr).</li>
      <li><strong>Maximale GPS-Ungenauigkeit:</strong> Handys wissen ihren Standort nur ungefähr. Ist die Ortung ungenauer als dieser Wert, wird sie abgelehnt und Besucher können über „Standort aktualisieren“ erneut prüfen lassen. Ein zu kleiner Wert führt zu vielen Fehlversuchen.</li>
      <li>Wenn Besucher sich beschweren, dass sie vor Ort nicht weiterkommen: Radius erhöhen oder die Station als „Test“ ausprobieren.</li>
      <li>Ist diese Funktion auf „Aus“, werden die beiden Werte nicht verwendet.</li>
    </ul>
  </div>
</details>
<?php admin_footer();
