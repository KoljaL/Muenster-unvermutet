# Münster unvermutet: Spielprinzip und Stationen

Dieses Dokument richtet sich an Menschen, die das Spiel noch nicht kennen und eine neue Station vorschlagen oder anlegen möchten. Der Anhang enthält Lösungen und ist deshalb nicht als spoilerfreie Übersicht gedacht.

## Das Spiel in Kürze

„Münster unvermutet“ ist eine digitale Foto-Schnitzeljagd durch Münster. Auf einer Karte und in einer Liste wählen Spielende eine Station aus. Das Aufgabenfoto zeigt ein Detail im Stadtbild, das vor Ort entdeckt werden soll. Eine Rätselüberschrift und gegebenenfalls ein kurzer Anreißer machen neugierig, ohne die Lösung zu verraten.

Am gesuchten Ort beantworten die Spielenden eine Frage mit mehreren Antwortmöglichkeiten. Ein Hinweis kann beim Rätseln helfen. Nach der richtigen Antwort – oder dem Anzeigen der Lösung – erscheinen der Lösungstitel, Hintergrundinformationen, gegebenenfalls ein Lösungsfoto und weiterführende Links. Stationen können in beliebiger Reihenfolge gespielt werden; der Fortschritt wird im Browser gespeichert.

Ob Funktionen wie Hinweise und die direkte Auflösung verfügbar sind, hängt von den Einstellungen ab. Ist die Standortprüfung aktiviert, werden Hinweis, Antworten und Lösung erst nach erfolgreicher Standortprüfung freigegeben. Im Stand der heruntergeladenen Datenbank ist diese Prüfung aktiviert; Radius und maximal akzeptierte GPS-Ungenauigkeit sind dort jeweils auf 80 Meter eingestellt. Einstellungen können später geändert werden.

## So ist eine Station aufgebaut

1. **Idee und Ort:** Ein interessantes, zugängliches Detail, eine Geschichte oder Besonderheit in Münster. Breitengrad und Längengrad legen den Kartenpunkt und den Prüfbereich fest.
2. **Titel und Anreißer:** Eine neugierig machende Rätselüberschrift und optional ein kurzer Einführungstext. Im aktuellen Stationsmodell ist kein separates Fragefeld gespeichert: Die Frage muss deshalb aus Titel und gegebenenfalls Anreißer hervorgehen.
3. **Aufgabenfoto:** Ein Bild des gesuchten Details. Es soll beim Finden helfen, aber nicht gleich die Lösung vorwegnehmen.
4. **Hinweis:** Ein zusätzlicher Tipp zum Ort oder zur Lösung, der nicht zu viel verrät.
5. **Antworten:** Zwei bis vier Antwortmöglichkeiten, davon genau eine als richtig markiert. Die Texte sollten zur Frage passen und auch falsche Antworten plausibel sein.
6. **Auflösung:** Ein Lösungstitel und ein erläuternder Infotext; optional ein Lösungsfoto mit Bildunterschrift und Links zu weiterführenden Quellen.
7. **Einordnung:** Eine Kategorie und der Status „veröffentlicht“ oder „archiviert“. Nummer, eindeutige ID und Zeitstempel dienen der Verwaltung.

### Eine neue Station vorbereiten

- Einen geeigneten Ort auswählen, die Geschichte und die richtige Antwort anhand verlässlicher Quellen prüfen und die genauen Koordinaten ermitteln.
- Titel beziehungsweise Frage, optionalen Anreißer, Hinweis, zwei bis vier Antworttexte und den Lösungstext formulieren. Die richtige Antwort eindeutig kennzeichnen.
- Ein Aufgabenfoto und nach Möglichkeit ein Lösungsfoto bereitstellen; Bildrechte und geeignete Qualität klären. Der Admin-Bereich akzeptiert JPEG und PNG; dort werden die geltenden Größenlimits angezeigt.
- Kategorie und gegebenenfalls Bildunterschrift und Quellenlinks ergänzen. Ein Aufgabenfoto, Hinweis, Lösungstitel und Infotext sind beim Anlegen erforderlich.
- Einen Vorschlag über **Station vorschlagen** im Spiel einreichen oder die vollständige Station im Admin-Bereich anlegen. Ein Vorschlag wird vor der Veröffentlichung redaktionell ergänzt und geprüft.

## Anhang: alle vorhandenen Stationen

**Lesehilfe:** Der Antwortindex beginnt bei 0. Die Kennzeichnung „richtig“ ergibt sich aus dem gespeicherten `correct_option_index`. IDs und Zeitstempel sind technische Verwaltungsdaten. „Nicht gesetzt (NULL)“ und „leer“ unterscheiden fehlende Werte von leeren Zeichenketten.

Bilder werden aus den im Datenbankstand gespeicherten relativen Pfaden eingebunden, sofern die Dateien im Arbeitsverzeichnis vorhanden sind. Beim Weitergeben der Markdown-Datei muss der Ordner `uploads` mitgegeben werden. Die beiden Bilddateien zu Station 15 fehlen lokal; ihre Pfade bleiben unten dokumentiert.

### Station 1: Der Denker mit dem Strich durch die Rechnung

- **Nummer** (`number`): 1
- **Titel / Rätselüberschrift** (`title`): Der Denker mit dem Strich durch die Rechnung
- **Anreißer** (`teaser_text`): Ein rätselhafter Strich und Münsters dunkle Vergangenheit – was steckt dahinter?
- **Hinweis** (`hint`): Ein Täuferkönig – heute sitzt er abseits unter Seligen und Heiligen.
- **Breitengrad** (`lat`): 51.963083
- **Längengrad** (`lon`): 7.626028
- **Lösungstitel** (`solution_title`): Jan van Leiden an der Kreuzigungsgruppe am St.-Paulus-Dom (Horsteberg)
- **Bildunterschrift** (`solution_caption`): *nicht gesetzt (NULL)*
- **Information zur Lösung** (`info`): Geschaffen hat die bronzene Kreuzigungsgruppe an der Dom-Nordseite (Horsteberg) der Düsseldorfer Bildhauer Bert Gerresheim – eingesegnet wurde sie am vierten Advent 2004. Ungewöhnlich: Unter dem Kreuz stehen nicht nur Maria und Johannes, sondern auch Gestalten der alten und der neueren Stadtgeschichte – etwa die selige Anna Katharina Emmerick, Schwester Maria Euthymia, Symbole für die heilige Edith Stein, die in Münster lehrte, und Kardinal von Galen. Etwas abseits, auf einem tiefer gelegenen Plateau, thront der Wiedertäuferkönig Jan van Leiden: Eine feine Linie durchschneidet sein Porträt und läuft als „abrechnender Schlussstrich“ über die Pläne auf seinen Knien weiter. Zu seinen Füßen liegen zerbrochene Zeichen – zerschlagene Herrschaftsinsignien und ein Figurentorso als Relikt der Bilderstürmer – und erinnern an dunkle Kapitel der Geschichte. Die Bronze ersetzte eine verwitterte Sandsteingruppe aus dem 18. Jahrhundert.
- **Kategorie-ID** (`category`): history
- **Status** (`status`): published
- **Stations-ID** (`id`): der-denker-mit-dem-strich-durch-die-rechnung-1
- **Erstellt** (`created_at`): 2026-10-15T18:02:37+02:00
- **Zuletzt geändert** (`updated_at`): 2026-10-31T15:36:01+01:00
- **Index der richtigen Antwort** (`correct_option_index`): 0
- **Kategoriename**: Geschichte

**Antwortmöglichkeiten** (`options`):

- Index 0 (Antwort-ID `43`) **– richtig**: Ein Anführer der Täuferbewegung, der im 16. Jahrhundert die Stadt Münster prägte.
- Index 1 (Antwort-ID `44`): Johann von Hoya, ein Fürstbischof von Münster, der im 16. Jahrhundert die Geschicke des Hochstifts lenkte.
- Index 2 (Antwort-ID `45`): Johann von der Recke, ein bedeutender Domherr, der sich für kirchliche Belange in Münster einsetzte.

**Weiterführende Links** (`links`):

- Link-ID `9`: Paulusdom: Kreuzigungsgruppe am Dom  
  URL: <https://www.paulusdom.de/gotteshaus/kunstwerke/kunstwerke-des-st-paulus-domes/kreuzigungsgruppe-am-dom>
- Link-ID `10`: Stadt Münster: Kreuzmonument Horsteberg  
  URL: <https://www.stadt-muenster.de/kriegerdenkmale/erinnern-nach-2000/kreuzmonument-horsteberg>
- Link-ID `11`: Wikipedia: Bert Gerresheim  
  URL: <https://de.wikipedia.org/wiki/Bert_Gerresheim>

**Aufgabenfoto** (`task_image`): https://muenster-unvermutet.de/uploads/2328ae78baffb15fb69fa5d8028190ff.jpg

![Aufgabenfoto Station 1](https://muenster-unvermutet.de/uploads/2328ae78baffb15fb69fa5d8028190ff.jpg)

**Lösungsfoto** (`solution_image`): https://muenster-unvermutet.de/uploads/6146e5240d2fc742a120b1fbb3999925.jpg

![Lösungsfoto Station 1](https://muenster-unvermutet.de/uploads/6146e5240d2fc742a120b1fbb3999925.jpg)

### Station 2: Ritzen im Stein – aber wofür?

- **Nummer** (`number`): 2
- **Titel / Rätselüberschrift** (`title`): Ritzen im Stein – aber wofür?
- **Anreißer** (`teaser_text`): Diese rätselhaften Spuren am Pfeiler verbergen ein Geheimnis, an dem Münsters Geschichte ihre Kanten zeigt.
- **Hinweis** (`hint`): Der heimische Baumberger Sandstein ist rau und schleift gut.
- **Breitengrad** (`lat`): 51.963594826847
- **Längengrad** (`lon`): 7.6278583711637
- **Lösungstitel** (`solution_title`): Schleifkerben am Sandstein-Portal
- **Bildunterschrift** (`solution_caption`): Lösungsfoto: die Säulen mit Schleifkerben am Portal
- **Information zur Lösung** (`info`): Was hier wie zufällige Schrammen aussieht, sind sogenannte Schleifkerben: Der heimische Baumberger Sandstein ist so rau, dass er sich hervorragend zum Schärfen eignet. Über Jahrhunderte hinweg griffen deshalb Händler, Wachen und Marktbesucher zu Messern, Sicheln oder Schwertern und zogen die Klingen an den Steinpfeilern entlang. Jede einzelne Rille ist so das stumme Zeugnis unzähliger Handgriffe aus dem Alltag rund um den Dom. Übrigens: Der Kalksandstein aus den Baumbergen bei Havixbeck prägt weite Teile der Münsteraner Baukunst – auch der St.-Paulus-Dom selbst ist daraus errichtet.
- **Kategorie-ID** (`category`): detail
- **Status** (`status`): published
- **Stations-ID** (`id`): ritzen-im-stein-aber-wofuer-2
- **Erstellt** (`created_at`): 2026-10-15T18:02:37+02:00
- **Zuletzt geändert** (`updated_at`): 2026-10-15T18:02:37+02:00
- **Index der richtigen Antwort** (`correct_option_index`): 1
- **Kategoriename**: Details

**Antwortmöglichkeiten** (`options`):

- Index 0 (Antwort-ID `4`): Als Maßmarkierungen für den mittelalterlichen Handel.
- Index 1 (Antwort-ID `5`) **– richtig**: Zum Schärfen von Messern durch Marktständler.
- Index 2 (Antwort-ID `6`): Zum Befestigen von Marktständen an der Mauer.

**Weiterführende Links** (`links`):

- Link-ID `4`: Wikipedia: Baumberger Kalksandstein  
  URL: <https://de.wikipedia.org/wiki/Baumberger_Kalksandstein>
- Link-ID `5`: Baumberger Sandsteinmuseum (Havixbeck)  
  URL: <https://de.wikipedia.org/wiki/Baumberger_Sandsteinmuseum>

**Aufgabenfoto** (`task_image`): https://muenster-unvermutet.de/uploads/5437f07eb4b7cd9dbf5ca25f92c85d12.jpg

![Aufgabenfoto Station 2](https://muenster-unvermutet.de/uploads/5437f07eb4b7cd9dbf5ca25f92c85d12.jpg)

**Lösungsfoto** (`solution_image`): https://muenster-unvermutet.de/uploads/a112a5b3613bbf7c3571b75194ecc2a7.jpg

![Lösungsfoto Station 2](https://muenster-unvermutet.de/uploads/a112a5b3613bbf7c3571b75194ecc2a7.jpg)

### Station 3: Ein Vogel mit Stein in der Kralle

- **Nummer** (`number`): 3
- **Titel / Rätselüberschrift** (`title`): Ein Vogel mit Stein in der Kralle
- **Anreißer** (`teaser_text`): Hoch oben am Dom wacht ein steinerner Vogel – doch warum hält er einen Stein in seinen Krallen?
- **Hinweis** (`hint`): Die Bedeutung geht auf eine Vorstellung in der Antike zurück.
- **Breitengrad** (`lat`): 51.962713
- **Längengrad** (`lon`): 7.625397
- **Lösungstitel** (`solution_title`): Der Kranich am Dom
- **Bildunterschrift** (`solution_caption`): Lösungsfoto: „Lösung 3.jpg“ – der Dom von Westen
- **Information zur Lösung** (`info`): Hoch oben in der Ostwand des Dom-Querhauses stecken zwei runde Tierreliefs: ein sitzender Hund mit offenem Maul und ein Kranich, der das rechte Bein anhebt und in den Krallen einen ovalen Stein trägt. Um 1900 nahm man die Originale mit ihren Grundplatten aus der Wand und setzte Kopien an ihre Stelle, um sie vor weiterer Verwitterung zu bewahren – die echten Reliefs liegen heute in der Domkammer. Der Kranich mit seinem Stein greift eine Vorstellung aus der Antike auf: Auf dem Zug soll immer einer der Vögel Wache halten und dabei einen Stein in der Kralle tragen. Droht er einzunicken, fällt der Stein klirrend herab und weckt ihn – so bleibt der Wächter wach und aufmerksam. Deshalb gilt der Kranich bis heute als Sinnbild für Wachsamkeit und Klugheit.
- **Kategorie-ID** (`category`): art
- **Status** (`status`): published
- **Stations-ID** (`id`): ein-vogel-mit-stein-in-der-kralle-3
- **Erstellt** (`created_at`): 2026-10-15T18:02:37+02:00
- **Zuletzt geändert** (`updated_at`): 2026-10-15T18:02:37+02:00
- **Index der richtigen Antwort** (`correct_option_index`): 2
- **Kategoriename**: Kunst

**Antwortmöglichkeiten** (`options`):

- Index 0 (Antwort-ID `7`): Ein Greifvogel als Sinnbild für Macht und Stärke.
- Index 1 (Antwort-ID `8`): Ein Pelikan als christliches Symbol für Aufopferung und Nächstenliebe.
- Index 2 (Antwort-ID `9`) **– richtig**: Ein Kranich als Sinnbild für Wachsamkeit und Klugheit.

**Weiterführende Links** (`links`):

- Link-ID `6`: Museen in Münster: Domkammer  
  URL: <https://www.museen-in-muenster.de/details/de_de-domkammer-des-st.-paulus-domes-muenster>

**Aufgabenfoto** (`task_image`): https://muenster-unvermutet.de/uploads/f2d38f916a8ab5cad7bee17d124633da.jpg

![Aufgabenfoto Station 3](https://muenster-unvermutet.de/uploads/f2d38f916a8ab5cad7bee17d124633da.jpg)

**Lösungsfoto** (`solution_image`): https://muenster-unvermutet.de/uploads/b4091b3ee3b7c39df46fb75f6032c5bf.jpg

![Lösungsfoto Station 3](https://muenster-unvermutet.de/uploads/b4091b3ee3b7c39df46fb75f6032c5bf.jpg)

### Station 4: Ein lateinischer Spruch über der Tür

- **Nummer** (`number`): 4
- **Titel / Rätselüberschrift** (`title`): Ein lateinischer Spruch über der Tür
- **Anreißer** (`teaser_text`): Ein Haus, ein rätselhafter Spruch und wechselnde Bewohner – welche Schicksale verbergen sich hinter dieser Fassade?
- **Hinweis** (`hint`): In diesem Haus forscht man heute über die Nachbarn im Westen.
- **Breitengrad** (`lat`): 51.963063745616
- **Längengrad** (`lon`): 7.6297828306902
- **Lösungstitel** (`solution_title`): Haus der Niederlande (Krameramtshaus)
- **Bildunterschrift** (`solution_caption`): Lösungsfoto: „Lösung 4.jpg“ – das Krameramtshaus
- **Information zur Lösung** (`info`): Über dem Eingang des Krameramtshauses begrüßt ein Türsturzrelief die Besucher mit dem lateinischen Spruch „Habent sua fata libelli“ – „Bücher haben ihr Schicksal“. Geschaffen wurde es von Hilde Schürk-Frisch; mit dem vielsagenden Hinweis spielt es auf die wechselvolle Zweckbestimmung des Hauses an. Seit 1588 ist der Bau am Alter Steinweg das Haus der Kramer-Gilde. Während des Friedenskongresses wohnte hier die Delegation der Niederlande – heute beherbergt er das Haus der Niederlande: Einrichtungen, die sich in Forschung, Lehre und wissenschaftlicher Dienstleistung den Niederlanden und Flandern widmen. Gekrönt wird der geschichtsträchtige Giebel vom münsterischen Stadtwappen.
- **Kategorie-ID** (`category`): detail
- **Status** (`status`): published
- **Stations-ID** (`id`): ein-lateinischer-spruch-ueber-der-tuer-4
- **Erstellt** (`created_at`): 2026-10-15T18:02:37+02:00
- **Zuletzt geändert** (`updated_at`): 2026-10-15T18:02:37+02:00
- **Index der richtigen Antwort** (`correct_option_index`): 2
- **Kategoriename**: Details

**Antwortmöglichkeiten** (`options`):

- Index 0 (Antwort-ID `10`): Bücher bewahren das Wissen ihrer Zeit.
- Index 1 (Antwort-ID `11`): Bücher erhalten ihre Bedeutung erst durch ihre Leser.
- Index 2 (Antwort-ID `12`) **– richtig**: Bücher haben ihr Schicksal.

**Weiterführende Links** (`links`):

- Link-ID `7`: Haus der Niederlande: Wandlungen eines Baudenkmals  
  URL: <https://www.uni-muenster.de/HausDerNiederlande/ueber/baudenkmal.shtml>
- Link-ID `8`: Wikipedia: Haus der Niederlande  
  URL: <https://de.wikipedia.org/wiki/Haus_der_Niederlande>

**Aufgabenfoto** (`task_image`): https://muenster-unvermutet.de/uploads/ddaa0346579215adafe89f47c938e983.jpg

![Aufgabenfoto Station 4](https://muenster-unvermutet.de/uploads/ddaa0346579215adafe89f47c938e983.jpg)

**Lösungsfoto** (`solution_image`): https://muenster-unvermutet.de/uploads/98fde109a9a12ee4782c3b9044e1f3ca.jpg

![Lösungsfoto Station 4](https://muenster-unvermutet.de/uploads/98fde109a9a12ee4782c3b9044e1f3ca.jpg)

### Station 5: Ein Stein voller Geschichte

- **Nummer** (`number`): 5
- **Titel / Rätselüberschrift** (`title`): Ein Stein voller Geschichte
- **Anreißer** (`teaser_text`): Ein unscheinbarer Gedenkstein in Münster birgt eine Geschichte von Glauben, Tod und einem rätselhaften Ende.
- **Hinweis** (`hint`): Ein Nonnenkloster stand hier einst.
- **Breitengrad** (`lat`): 51.960510012411
- **Längengrad** (`lon`): 7.6220804108045
- **Lösungstitel** (`solution_title`): Ägidii-Inschriftenstein
- **Bildunterschrift** (`solution_caption`): Lösungsfoto: „Lösung 5.jpg“ – der Ägidii-Inschriftenstein
- **Information zur Lösung** (`info`): Der zwei Meter hohe Stein wurde von Rudolf Breilmann aus Roxel gestaltet und am 7.10.1964 errichtet. Erinnert werden soll mit ihm an das Zisterzienserkloster St. Ägidii – das erste Zisterzienserkloster im Bistum Münster, gegründet um 1180. Drei Seiten tragen Inschriften: Vorn liest man „Hier begrub die Sankt Ägidii-Pfarre 600 Jahre ihre Toten“, links „Hier stand das Zisterzienser Nonnenkloster Sankt Ägidii von 1181 bis 1811“, rechts „Hier stürzte 1821 die Sankt Ägidii Klosterpfarrkirche ein.“
- **Kategorie-ID** (`category`): history
- **Status** (`status`): published
- **Stations-ID** (`id`): ein-stein-voller-geschichte-5
- **Erstellt** (`created_at`): 2026-10-15T18:02:37+02:00
- **Zuletzt geändert** (`updated_at`): 2026-10-15T18:02:37+02:00
- **Index der richtigen Antwort** (`correct_option_index`): 2
- **Kategoriename**: Geschichte

**Antwortmöglichkeiten** (`options`):

- Index 0 (Antwort-ID `13`): Erstes Franziskanerkloster im Bistum Münster
- Index 1 (Antwort-ID `14`): Zweites Zisterzienserkloster im Bistum Münster
- Index 2 (Antwort-ID `15`) **– richtig**: Erstes Zisterzienserkloster im Bistum Münster

**Weiterführende Links** (`links`):

- Keine Links gespeichert.

**Aufgabenfoto** (`task_image`): https://muenster-unvermutet.de/uploads/8648223d375aa062079c408356e8b2f6.jpg

![Aufgabenfoto Station 5](https://muenster-unvermutet.de/uploads/8648223d375aa062079c408356e8b2f6.jpg)

**Lösungsfoto** (`solution_image`): https://muenster-unvermutet.de/uploads/83fcd5b25b9735b52094602fd668cd4f.jpg

![Lösungsfoto Station 5](https://muenster-unvermutet.de/uploads/83fcd5b25b9735b52094602fd668cd4f.jpg)

### Station 6: Ein Stein mit düsterer Sage

- **Nummer** (`number`): 6
- **Titel / Rätselüberschrift** (`title`): Ein Stein mit düsterer Sage
- **Anreißer** (`teaser_text`): Um dieses Kreuz in Münster rankt sich eine düstere Sage – doch was geschah hier wirklich?
- **Hinweis** (`hint`): Ein Heiliger wacht über den Ort einer düsteren Sage.
- **Breitengrad** (`lat`): 51.961233420078
- **Längengrad** (`lon`): 7.6220242551069
- **Lösungstitel** (`solution_title`): Bispingkreuz mit Nepomuk-Statue (Johannesbrücke/Bispinghof)
- **Bildunterschrift** (`solution_caption`): Lösungsfoto: „Lösung 6.jpg“ – Bispingkreuz mit Nepomuk-Statue
- **Information zur Lösung** (`info`): An der Stelle, die das Bispingkreuz kennzeichnet, soll einer alten Sage nach ein Professor von seinen Studenten erschlagen worden sein. Vermutlich war das Kreuz ursprünglich ein Grenzstein, der das Gebiet des Bispinghofes absteckte – ein Gut, das dem Bistum unterstand. Den oberen Abschluss bildet eine Nepomuk-Statue von Rudolf Breilmann; sie wurde 1993 anlässlich des 1200-jährigen Stadtjubiläums aufgestellt. (Ort: Johannesbrücke/Bispinghof)
- **Kategorie-ID** (`category`): legend
- **Status** (`status`): published
- **Stations-ID** (`id`): ein-stein-mit-duesterer-sage-6
- **Erstellt** (`created_at`): 2026-10-15T18:02:37+02:00
- **Zuletzt geändert** (`updated_at`): 2026-10-15T18:02:37+02:00
- **Index der richtigen Antwort** (`correct_option_index`): 0
- **Kategoriename**: Sagen

**Antwortmöglichkeiten** (`options`):

- Index 0 (Antwort-ID `16`) **– richtig**: Studenten erschlugen hier einen Professor
- Index 1 (Antwort-ID `17`): Studenten erschlugen hier einen Bürgermeister
- Index 2 (Antwort-ID `18`): Der Professor erschlug hier einen Studenten

**Weiterführende Links** (`links`):

- Keine Links gespeichert.

**Aufgabenfoto** (`task_image`): https://muenster-unvermutet.de/uploads/e8b506835e60a6ce978ce855778bceb2.jpg

![Aufgabenfoto Station 6](https://muenster-unvermutet.de/uploads/e8b506835e60a6ce978ce855778bceb2.jpg)

**Lösungsfoto** (`solution_image`): https://muenster-unvermutet.de/uploads/0b3b9ec6dabb81f7ba6373c34b199698.jpg

![Lösungsfoto Station 6](https://muenster-unvermutet.de/uploads/0b3b9ec6dabb81f7ba6373c34b199698.jpg)

### Station 7: Ein Saal mit einem berühmten Namen

- **Nummer** (`number`): 7
- **Titel / Rätselüberschrift** (`title`): Ein Saal mit einem berühmten Namen
- **Anreißer** (`teaser_text`): In diesem Saal begann eine Bewegung, die Münsters Kunstszene für immer verändern sollte – doch kaum jemand kennt die Geschichte dahinter.
- **Hinweis** (`hint`): Benannt nach einem Komponisten aus Münster.
- **Breitengrad** (`lat`): 51.961537214269
- **Längengrad** (`lon`): 7.6330496828049
- **Lösungstitel** (`solution_title`): Lortzingsaal (Café Grotemeyer, heute Restaurant und Cocktailbar)
- **Bildunterschrift** (`solution_caption`): Lösungsfoto: „Lösung 7.jpg“ – der Lortzingsaal
- **Information zur Lösung** (`info`): Albert Lortzing gab dem Saal seinen Namen: Der berühmte Komponist („Zar und Zimmermann“) war von 1826 bis 1833 als Schauspieler und Sänger in Münster tätig – verschiedene Spielstätten und Räume der Stadt wurden nach ihm benannt. Einen besonderen Platz in der Kunstgeschichte nimmt der Saal als Geburtsstätte der „Schanze“ ein: 1919 gründeten dort junge Künstler im Lortzingsaal des Café Grotemeyer die Freie Künstlergemeinschaft Schanze, der es zu verdanken ist, dass moderne Kunst in Münster erstmals regelmäßig gezeigt und diskutiert wurde. Nach einer wechselvollen Geschichte und den Zerstörungen des Zweiten Weltkriegs ist von den alten Kulturstätten kaum mehr als Erinnerung geblieben. Heute beherbergen die Räume des historischen Lortzingsaals ein Restaurant mit Cocktailbar. Der Schriftzug „Lortzingsaal“ ist vor Ort leider nicht mehr zu finden. Der Schriftzug auf diesem Bild ist nachträglich nur zur Anschauung durch KI eingefügt.
- **Kategorie-ID** (`category`): culture
- **Status** (`status`): published
- **Stations-ID** (`id`): ein-saal-mit-einem-beruehmten-namen-7
- **Erstellt** (`created_at`): 2026-10-15T18:02:37+02:00
- **Zuletzt geändert** (`updated_at`): 2026-10-15T18:02:37+02:00
- **Index der richtigen Antwort** (`correct_option_index`): 2
- **Kategoriename**: Kultur

**Antwortmöglichkeiten** (`options`):

- Index 0 (Antwort-ID `19`): Albert Lortzing: Operettenkomponist, bekannt für humorvolle Bühnenwerke.
- Index 1 (Antwort-ID `20`): Albert Lortzing: Deutscher Musikpädagoge und Kirchenmusiker.
- Index 2 (Antwort-ID `21`) **– richtig**: Albert Lortzing: Schauspieler, Sänger und Komponist.

**Weiterführende Links** (`links`):

- Keine Links gespeichert.

**Aufgabenfoto** (`task_image`): https://muenster-unvermutet.de/uploads/88e193900433d3b678e1eae3341a554c.jpg

![Aufgabenfoto Station 7](https://muenster-unvermutet.de/uploads/88e193900433d3b678e1eae3341a554c.jpg)

**Lösungsfoto** (`solution_image`): https://muenster-unvermutet.de/uploads/0bd56acb6146702d6107cb3d7bfd7278.jpg

![Lösungsfoto Station 7](https://muenster-unvermutet.de/uploads/0bd56acb6146702d6107cb3d7bfd7278.jpg)

### Station 8: Ein Zeichen für fernere Ziele

- **Nummer** (`number`): 8
- **Titel / Rätselüberschrift** (`title`): Ein Zeichen für fernere Ziele
- **Anreißer** (`teaser_text`): Warum befindet sich an dieser Mauer eine Muschel – und welche Geschichte steckt dahinter?
- **Hinweis** (`hint`): Pilger trugen dieses Zeichen einst am Hut.
- **Breitengrad** (`lat`): 51.963017055
- **Längengrad** (`lon`): 7.6289258265
- **Lösungstitel** (`solution_title`): Jakobsmuschel (Pilgerzeichen) an St. Lamberti
- **Bildunterschrift** (`solution_caption`): Lösungsfoto: „Loesung 8.jpg“ – Jakobsmuschel an St. Lamberti
- **Information zur Lösung** (`info`): Als Erkennungszeichen der Jakobspilger gilt die Muschel – getragen von allen, die das Grab des Heiligen Jakobus in Santiago de Compostela in Galizien aufsuchen. Eine Legende berichtet, der Apostel Jakobus habe auch in Spanien gepredigt; nach seinem Tod in Jerusalem hätten seine Jünger den Leichnam dorthin überführt. Seit dem Mittelalter ziehen Pilger aus ganz Europa nach Santiago – der Ort zählt neben Rom und Jerusalem zu den beliebtesten Wallfahrtszielen. Vor Ort erwerben die Pilger Muscheln als Beweis für die vollzogene Reise und befestigten sie meist an ihrem Hut. Im Jahr 2000 brachte die Fahrgemeinde Lamberti die Muschel an der Kirche an – als Erinnerung an eine Wallfahrt und als Hinweis darauf, dass Münster schon im Mittelalter an den Pilgerrouten lag.
- **Kategorie-ID** (`category`): faith
- **Status** (`status`): published
- **Stations-ID** (`id`): ein-zeichen-fuer-fernere-ziele-8
- **Erstellt** (`created_at`): 2026-10-15T18:02:37+02:00
- **Zuletzt geändert** (`updated_at`): 2026-10-31T15:36:11+01:00
- **Index der richtigen Antwort** (`correct_option_index`): 1
- **Kategoriename**: Glaube

**Antwortmöglichkeiten** (`options`):

- Index 0 (Antwort-ID `46`): Eine Gedenktafel der Kaufmannsgilde am Markt.
- Index 1 (Antwort-ID `47`) **– richtig**: Ein Zeichen für den Jakobsweg, der an St. Lamberti vorbeiführt.
- Index 2 (Antwort-ID `48`): Das Symbol der Kaufmannsgilde für ihre Handelswege.

**Weiterführende Links** (`links`):

- Keine Links gespeichert.

**Aufgabenfoto** (`task_image`): https://muenster-unvermutet.de/uploads/e76a9da1c80efd4c72b17acc16c1a2c4.jpg

![Aufgabenfoto Station 8](https://muenster-unvermutet.de/uploads/e76a9da1c80efd4c72b17acc16c1a2c4.jpg)

**Lösungsfoto** (`solution_image`): https://muenster-unvermutet.de/uploads/ef96c4d7f296dcae859f8d2235cad74a.jpg

![Lösungsfoto Station 8](https://muenster-unvermutet.de/uploads/ef96c4d7f296dcae859f8d2235cad74a.jpg)

### Station 9: Eine bedeutungsvolle Hand

- **Nummer** (`number`): 9
- **Titel / Rätselüberschrift** (`title`): Eine bedeutungsvolle Hand
- **Anreißer** (`teaser_text`): Eine verwitterte Kinderhand in Münsters Kirchenmauer – und eine unheimliche Sage, die unter die Haut geht.
- **Hinweis** (`hint`): Die Sage mahnt: Wer die Mutter schlägt, findet keine Ruhe.
- **Breitengrad** (`lat`): 51.958257681762
- **Längengrad** (`lon`): 7.6269997441814
- **Lösungstitel** (`solution_title`): Die Kinderhand an der Ludgerikirche
- **Bildunterschrift** (`solution_caption`): Lösungsfoto: „Loesung 9.jpg“ – die Kinderhand an der Ludgerikirche
- **Information zur Lösung** (`info`): Unterhalb eines Chorfensters ist hier eine Kinderhand in Sandstein gemeißelt – inzwischen stark verwittert. Die Sage dahinter: Ein widerspenstiges Kind soll seine Mutter geschlagen haben, starb und wurde auf dem Friedhof bei der Ludgerikirche bestattet. Wenig später, so heißt es, wuchs seine rechte Hand aus dem Grab hervor. So oft man den Hügel auch mit neuer Erde überdeckte – die Hand, die die Mutter geschlagen hatte, tauchte immer wieder auf. Erst ein Gelübde brach den Bann: Die Hand sollte zur Warnung an der Kirchenmauer in Stein verewigt werden. Und siehe da – kaum war der Bildhauer mit seiner Arbeit fertig, war die tote Hand aus dem Grab verschwunden.
- **Kategorie-ID** (`category`): legend
- **Status** (`status`): published
- **Stations-ID** (`id`): eine-bedeutungsvolle-hand-9
- **Erstellt** (`created_at`): 2026-10-15T18:02:37+02:00
- **Zuletzt geändert** (`updated_at`): 2026-10-15T18:02:37+02:00
- **Index der richtigen Antwort** (`correct_option_index`): 1
- **Kategoriename**: Sagen

**Antwortmöglichkeiten** (`options`):

- Index 0 (Antwort-ID `25`): Die Hand eines Baumeisters als Signatur des Gotteshauses.
- Index 1 (Antwort-ID `26`) **– richtig**: Die Hand eines Kindes, das seine Mutter schlug und keine Ruhe fand.
- Index 2 (Antwort-ID `27`): Eine Segenshand, die Gläubige willkommen heißt.

**Weiterführende Links** (`links`):

- Keine Links gespeichert.

**Aufgabenfoto** (`task_image`): https://muenster-unvermutet.de/uploads/9599ae8db5b8cd0487b0928f60d1225d.jpg

![Aufgabenfoto Station 9](https://muenster-unvermutet.de/uploads/9599ae8db5b8cd0487b0928f60d1225d.jpg)

**Lösungsfoto** (`solution_image`): https://muenster-unvermutet.de/uploads/1ba26bff23d6d87b6ff54ade4b813924.jpg

![Lösungsfoto Station 9](https://muenster-unvermutet.de/uploads/1ba26bff23d6d87b6ff54ade4b813924.jpg)

### Station 10: Ein echter Heiliger

- **Nummer** (`number`): 10
- **Titel / Rätselüberschrift** (`title`): Ein echter Heiliger
- **Anreißer** (`teaser_text`): Ein Heiliger, ein eifersüchtiger König und ein tödliches Geheimnis – doch die wahre Geschichte geht ganz anders.
- **Hinweis** (`hint`): Er starb, weil er ein Geheimnis nicht verriet.
- **Breitengrad** (`lat`): 51.956845741207
- **Längengrad** (`lon`): 7.6191208116408
- **Lösungstitel** (`solution_title`): Johannes-Nepomuk-Denkmal
- **Bildunterschrift** (`solution_caption`): Lösungsfoto: „Loesung 10.jpg“ – das Johannes-Nepomuk-Denkmal
- **Information zur Lösung** (`info`): Die berühmteste Erzählung über den Heiligen Johannes Nepomuk (ca. 1345–1393): Weil er das Beichtgeheimnis bewahrte, soll der Beichtvater der Königin von Böhmen mit dem Leben bezahlt haben. Grund war der eifersüchtige König Wenzel IV., der seine Gemahlin (Sophia bzw. Johanna) der Untreue verdächtigte. Mit Todesdrohung verlangte er von Nepomuk zu erfahren, was ihm die Königin gebeichtet hatte – doch Nepomuk schwieg beharrlich. Daraufhin ließ der König ihn foltern und in der Nacht des 20. März 1393 von der Prager Karlsbrücke in die Moldau werfen, wo er ertrank. Was die Forschung heute ergänzt: Diese Legende entstand erst Jahrzehnte nach Nepomuks Tod. In Wahrheit war seine Hinrichtung Folge eines harten kirchenpolitischen Ringens zwischen Wenzel IV. und dem Prager Erzbischof Johann von Jenstein. Als Generalvikar des Erzbischofs durchkreuzte Nepomuk die Pläne des Königs, der Einfluss der Diözese sollte durch ein neues Bistum geschmälert werden. Zudem bestätigte Nepomuk in einem Eilverfahren die Wahl eines Abtes, der nicht dem Wunschkandidaten des Königs entsprach. Den Preis dafür zahlte er stellvertretend für den geflohenen Erzbischof: festgenommen, gefoltert, getötet. (Quellen: Erzbistum Köln; Ökumenisches Heiligenlexikon)
- **Kategorie-ID** (`category`): faith
- **Status** (`status`): published
- **Stations-ID** (`id`): ein-echter-heiliger-10
- **Erstellt** (`created_at`): 2026-10-15T18:02:37+02:00
- **Zuletzt geändert** (`updated_at`): 2026-10-15T18:02:37+02:00
- **Index der richtigen Antwort** (`correct_option_index`): 2
- **Kategoriename**: Glaube

**Antwortmöglichkeiten** (`options`):

- Index 0 (Antwort-ID `28`): Er starb, weil er den König beleidigte.
- Index 1 (Antwort-ID `29`): Er starb, weil er seine Heimat verraten hatte.
- Index 2 (Antwort-ID `30`) **– richtig**: Er starb, weil er ein Geheimnis nicht verriet.

**Weiterführende Links** (`links`):

- Keine Links gespeichert.

**Aufgabenfoto** (`task_image`): https://muenster-unvermutet.de/uploads/3af3bb43709c8c1ef73c9b578bcf1948.jpg

![Aufgabenfoto Station 10](https://muenster-unvermutet.de/uploads/3af3bb43709c8c1ef73c9b578bcf1948.jpg)

**Lösungsfoto** (`solution_image`): https://muenster-unvermutet.de/uploads/f4ea9115f31ef3e955681323093320b9.jpg

![Lösungsfoto Station 10](https://muenster-unvermutet.de/uploads/f4ea9115f31ef3e955681323093320b9.jpg)

### Station 11: Ein Reiter, nicht nur für Münster wichtig

- **Nummer** (`number`): 11
- **Titel / Rätselüberschrift** (`title`): Ein Reiter, nicht nur für Münster wichtig
- **Anreißer** (`teaser_text`): Ein Reiter, der Krieg und Frieden beeinflusste – welche  Mission machte ihn zum Symbol für europäische Geschichte?
- **Hinweis** (`hint`): Er ritt 1648 zwischen zwei Städten – und brachte endlich Frieden.
- **Breitengrad** (`lat`): 51.962610399919
- **Längengrad** (`lon`): 7.6293322116413
- **Lösungstitel** (`solution_title`): Der Friedensreiter am Haus Salzstraße 2
- **Bildunterschrift** (`solution_caption`): Lösungsfoto: „Loesung 11.jpg“ – der Friedensreiter am Haus Salzstraße 2
- **Information zur Lösung** (`info`): Am Haus Salzstraße 2 ist der Friedensreiter zu sehen – während der fünfjährigen Friedensverhandlungen wurde er zum allgemein bekannten Sinnbild des Westfälischen Friedens. Als Postkuriere trugen die Reiter Botschaften und Vertragsentwürfe zwischen den beiden Verhandlungsorten Münster und Osnabrück hin und her – und wurden so zu Garanten dafür, dass der Dreißigjährige Krieg ein Ende fand. Als 1648 die Friedensverträge geschlossen waren, verbreiteten sie selbst die frohe Nachricht: „Jo, gantz Münster, Osnabrugg und alle Welt ist froh“. Zum Jubiläum „350 Jahre Westfälischer Friede“ baute man die alten Wege der Kuriere zu einer 115 Kilometer langen Friedensroute aus, die heute Wanderer, Reiter und Radfahrer anzieht. Stationen der Strecke: Greven, Ladbergen, Tecklenburg, Lengerich, Lienen, Bad Iburg, Hagen und Hasbergen – das Ziel ist das Historische Rathaus von Osnabrück.
- **Kategorie-ID** (`category`): history
- **Status** (`status`): published
- **Stations-ID** (`id`): ein-reiter-nicht-nur-fuer-muenster-wichtig-11
- **Erstellt** (`created_at`): 2026-10-15T18:02:37+02:00
- **Zuletzt geändert** (`updated_at`): 2026-10-15T18:02:37+02:00
- **Index der richtigen Antwort** (`correct_option_index`): 1
- **Kategoriename**: Geschichte

**Antwortmöglichkeiten** (`options`):

- Index 0 (Antwort-ID `31`): Ein Denkmal für die siegreichen Reitergeneräle des Krieges.
- Index 1 (Antwort-ID `32`) **– richtig**: Ein Reiter, der als Bote zwischen zwei Städten unterwegs war.
- Index 2 (Antwort-ID `33`): Ein Wahrzeichen für den Handel mit Salz auf dieser Straße.

**Weiterführende Links** (`links`):

- Keine Links gespeichert.

**Aufgabenfoto** (`task_image`): https://muenster-unvermutet.de/uploads/fde2dda1267ab0c60357a6b228dbe7d6.jpg

![Aufgabenfoto Station 11](https://muenster-unvermutet.de/uploads/fde2dda1267ab0c60357a6b228dbe7d6.jpg)

**Lösungsfoto** (`solution_image`): https://muenster-unvermutet.de/uploads/662f201569b8d8c5d17f93b86951cf67.jpg

![Lösungsfoto Station 11](https://muenster-unvermutet.de/uploads/662f201569b8d8c5d17f93b86951cf67.jpg)

### Station 12: Ein kleines Männchen lässt Münster schmunzeln

- **Nummer** (`number`): 12
- **Titel / Rätselüberschrift** (`title`): Ein kleines Männchen lässt Münster schmunzeln
- **Anreißer** (`teaser_text`): Ein kleines Männchen, eine nächtliche Aktion und zwei geheime Urheber – Münsters Prinzipalmarkt wurde plötzlich zum Rätsel.
- **Hinweis** (`hint`): 1995 tauchte er einfach auf – und niemand wusste, von wem.
- **Breitengrad** (`lat`): 51.9612736585
- **Längengrad** (`lon`): 7.62768614208
- **Lösungstitel** (`solution_title`): Der Lesende vor der Geschäftsstelle der Westfälischen Nachrichten
- **Bildunterschrift** (`solution_caption`): Lösungsfoto: „Loesung 12.jpg“ – der Lesende am Prinzipalmarkt
- **Information zur Lösung** (`info`): 1995 tauchte unter dem Bogen vor der Geschäftsstelle der Westfälischen Nachrichten am Prinzipalmarkt plötzlich ein Lesender auf – einfach so, lustig und witzig. Woher er kam und wozu er gut war, rätselten viele Münsteraner; das Männchen brachte sie zum Nachdenken. Von den Künstlern war zunächst keine Spur. Erst nach einem Aufruf in den Westfälischen Nachrichten vom 11.3.1995 meldeten sich die Schöpfer: die damals 22-jährigen Metallbauer-Azubis Hannes Rademacher und Jan Totzek, denen die Idee in einem kreativen Anflug bei Langeweile in der Berufsschule gekommen war. Ihr Ziel: die Blicke der Münsteraner auf die kleinen, hübschen und amüsanten Details ihres Stadtbilds lenken. Nach konspirativen Vorbereitungen montierten sie das Männeken nachts an seinen Platz.   
Bonus: Bitte schaut mal nach oben. Ganz unvermutet und fast immer übersehen, findet ihr hier ein wunderschönes Decken-Mosaik. Darauf aufmerksam gemacht hat @stephan. architekt. Link siehe unten
- **Kategorie-ID** (`category`): art
- **Status** (`status`): published
- **Stations-ID** (`id`): ein-kleines-maennchen-laesst-muenster-schmunzeln-12
- **Erstellt** (`created_at`): 2026-10-15T18:02:37+02:00
- **Zuletzt geändert** (`updated_at`): 2026-12-01T13:18:34+01:00
- **Index der richtigen Antwort** (`correct_option_index`): 2
- **Kategoriename**: Kunst

**Antwortmöglichkeiten** (`options`):

- Index 0 (Antwort-ID `98`): Ein Denkmal für die Pressefreiheit, gestiftet vom Verlag.
- Index 1 (Antwort-ID `99`): Ein Kunstwerk junger Handwerker, das hier ganz offiziell angekauft wurde.
- Index 2 (Antwort-ID `100`) **– richtig**: Ein Kunstwerk, das heimlich über Nacht an seinem Platz erschien.

**Weiterführende Links** (`links`):

- Link-ID `16`: Von @stephan. architekt Mosaik  
  URL: <https://www.youtube.com/shorts/5g1PI3ZKQAE>

**Aufgabenfoto** (`task_image`): https://muenster-unvermutet.de/uploads/6f2656a64701a70a593c84286680b81f.jpg

![Aufgabenfoto Station 12](https://muenster-unvermutet.de/uploads/6f2656a64701a70a593c84286680b81f.jpg)

**Lösungsfoto** (`solution_image`): https://muenster-unvermutet.de/uploads/061226515b197ba6e7626bac49dfa7ae.jpg

![Lösungsfoto Station 12](https://muenster-unvermutet.de/uploads/061226515b197ba6e7626bac49dfa7ae.jpg)

### Station 13: Münster im Streik

- **Nummer** (`number`): 13
- **Titel / Rätselüberschrift** (`title`): Münster im Streik
- **Anreißer** (`teaser_text`): So nicht liebe Obrigkeit. Münster im Ausnahmezustand.
- **Hinweis** (`hint`): Wer durstig war, sollte hier 1895 nach 23 Uhr lieber schweigen.
- **Breitengrad** (`lat`): 51.961683030785
- **Längengrad** (`lon`): 7.62836819815
- **Lösungstitel** (`solution_title`): Der Prinzipalmarkt – Schauplatz des Münsterschen Bierkriegs
- **Bildunterschrift** (`solution_caption`): Lösungsfoto: „Loesung 13.jpg“ – der Prinzipalmarkt, Ort des Bierkriegs
- **Information zur Lösung** (`info`): Ende des 19. Jahrhunderts wehrten sich Münsters Wirtshausbesucher mit einer ungewöhnlichen Protestaktion gegen die Vorverlegung der Sperrstunde – der „Münstersche Bierkrieg“. 1895 wollten die preußisch-protestantischen Ordnungsbehörden die bereits seit 1885 angedrohte Schließung der Wirtshäuser um 23 Uhr endlich durchsetzen. Die münsterische Bevölkerung empfand das als Angriff auf ihre individuelle Freiheit. Und so kam es, was kommen musste: Trotz angedrohter Geld- und Gefängnisstrafen versammelten sich in den ersten sieben Oktobernächten die Wirtshausbesucher nach 23 Uhr auf dem Prinzipalmarkt, tranken Bier und sangen Lieder. Zahlreiche Zecher mussten dabei im sogenannten „Höffken“ übernachten – einer Arrestzelle hinter dem Rathaus. Nach sieben Nächten gab der Oberbürgermeister Karl Windthorst nach: Die neue Sperrstunde wurde nicht mehr durchgesetzt.
- **Kategorie-ID** (`category`): history
- **Status** (`status`): published
- **Stations-ID** (`id`): muenster-im-streik-13
- **Erstellt** (`created_at`): 2026-10-15T18:02:37+02:00
- **Zuletzt geändert** (`updated_at`): 2026-10-15T18:02:37+02:00
- **Index der richtigen Antwort** (`correct_option_index`): 1
- **Kategoriename**: Geschichte

**Antwortmöglichkeiten** (`options`):

- Index 0 (Antwort-ID `37`): Die Bürger protestierten gegen eine Bier-Steuer.
- Index 1 (Antwort-ID `38`) **– richtig**: Die Bürger wehrten sich gegen eine frühere Sperrstunde.
- Index 2 (Antwort-ID `39`): Die Wirte streikten gegen zu hohe Pacht.

**Weiterführende Links** (`links`):

- Keine Links gespeichert.

**Aufgabenfoto** (`task_image`): https://muenster-unvermutet.de/uploads/d199cad66ab3ee15948e1b7ffd21ee9f.jpg

![Aufgabenfoto Station 13](https://muenster-unvermutet.de/uploads/d199cad66ab3ee15948e1b7ffd21ee9f.jpg)

**Lösungsfoto** (`solution_image`): https://muenster-unvermutet.de/uploads/666836a1800035fe1d1f6b1103156ff9.jpg

![Lösungsfoto Station 13](https://muenster-unvermutet.de/uploads/666836a1800035fe1d1f6b1103156ff9.jpg)

### Station 14: Wo der Panther seinen ersten Auftritt hatte

- **Nummer** (`number`): 14
- **Titel / Rätselüberschrift** (`title`): Wo der Panther seinen ersten Auftritt hatte
- **Anreißer** (`teaser_text`): Im „Elefanten“ in Münster sorgte einst eine ungewöhnliche List für Aufsehen – doch wer kam auf die Idee?
- **Hinweis** (`hint`): In diesem Club durften zwei junge Musiker nur unter Aufsicht auf die Bühne.
- **Breitengrad** (`lat`): 51.963656643127
- **Längengrad** (`lon`): 7.62831986746
- **Lösungstitel** (`solution_title`): Der Elefant (Club) am Roggenmarkt 15
- **Bildunterschrift** (`solution_caption`): Lösungsfoto: „Loesung 14.jpg“ – der Elefant (Club) am Roggenmarkt
- **Information zur Lösung** (`info`): „Der Elefant“ war eine feste Größe im münsterschen Nachtleben, bis der Club im Februar 2019 für immer schloss. Erzählt wird aus dieser Zeit eine charmante Anekdote aus den Anfängen zweier späterer Stars: Udo Lindenberg und Steffi Stephan standen hier in den 1960er-Jahren als junge Musiker auf der Bühne. Die war für die beiden streng genommen noch verboten – das Jugendamt mahnte sie wegen ihres Alters ab. Die Lösung des Problems war Steffis Mutter: Sie setzte sich neben die Bühne und strickte. Damit galt die nötige Aufsicht als geleistet, der Auftritt konnte stattfinden. Bis heute erinnert das Schild mit dem Elefanten-Logo an diesen legendären Club und seine Geschichten.
- **Kategorie-ID** (`category`): culture
- **Status** (`status`): published
- **Stations-ID** (`id`): wo-der-panther-seinen-ersten-auftritt-hatte-14
- **Erstellt** (`created_at`): 2026-10-15T18:02:37+02:00
- **Zuletzt geändert** (`updated_at`): 2026-10-15T18:02:37+02:00
- **Index der richtigen Antwort** (`correct_option_index`): 1
- **Kategoriename**: Kultur

**Antwortmöglichkeiten** (`options`):

- Index 0 (Antwort-ID `40`): Die Musiker durften nur mittags auftreten, wenn keine Gäste im Club waren.
- Index 1 (Antwort-ID `41`) **– richtig**: Eine strickende Mutter neben der Bühne erfüllte die Auflagen des Jugendamts.
- Index 2 (Antwort-ID `42`): Ein Vater der Band tauchte als Aufpasser auf und sammelte die Eintritte.

**Weiterführende Links** (`links`):

- Keine Links gespeichert.

**Aufgabenfoto** (`task_image`): https://muenster-unvermutet.de/uploads/cf5114c0804e3d35a2e24be76ca81c0d.jpg

![Aufgabenfoto Station 14](https://muenster-unvermutet.de/uploads/cf5114c0804e3d35a2e24be76ca81c0d.jpg)

**Lösungsfoto** (`solution_image`): https://muenster-unvermutet.de/uploads/a89b569a37d24a09d5b5e641a20501f7.jpg

![Lösungsfoto Station 14](https://muenster-unvermutet.de/uploads/a89b569a37d24a09d5b5e641a20501f7.jpg)

### Station 15: Wem zu Ehren gab es hinter der St.-Johannes-Kapelle besondere Räume?

- **Nummer** (`number`): 15
- **Titel / Rätselüberschrift** (`title`): Wem zu Ehren gab es hinter der St.-Johannes-Kapelle besondere Räume?
- **Anreißer** (`teaser_text`): Heute ist alles verschwunden, aber worum ging es überhaupt?
- **Hinweis** (`hint`): Alle waren weit über Münster hinaus bekannt
- **Breitengrad** (`lat`): 51.966104
- **Längengrad** (`lon`): 7.624515
- **Lösungstitel** (`solution_title`): Wem zu Ehren wurde dieses Museum gewidmet?
- **Bildunterschrift** (`solution_caption`): Bei den Koordinaten stand früher die Johanniter Kommende. In ihr war das Museum untergebracht.
- **Information zur Lösung** (`info`): Das „Drei-Frauen-Museum“ in Münster ist ein heute vermutlich wenig bekanntes Kapitel der münsterschen Kulturgeschichte. Gegründet wurde das 3-Frauen-Museum 1932 und 1937 wurde es schon wieder aufgelöst und fand eine andere Bestimmung.   
Das Museum wurde in den Räumen der ehemaligen Johanniterkommende in Münster   
eingerichtet. (Im 2. Weltkrieg zerstört)  
Die Initiative ging auf einen Kreis von Droste-Verehrern zurück, der bereits 1928 die Gründung eines Museums und einer literarischen Gesellschaft beschlossen hatte.  
Besonders interessant ist, dass seine Geschichte genau in die Zeit des politischen Umbruchs von der Weimarer Republik zum Nationalsozialismus fällt. Wieviel dies mit der schnellen Schließung oder ob überhaupt, zu tun hat, ist nicht bekannt.  
Die Werke sind heute vielerorts verteilt, einige gingen in den politischen Wirren der Zeit verloren.  
Das Drei-Frauen-Museum wurde offenbar nicht aus einem einzigen Grund geschlossen. Vielmehr wurde es schrittweise aufgelöst und seine drei Abteilungen gingen unterschiedliche Wege.  
Leider gibt es insgesamt nur sehr wenige Informationen über dieses Museum.
- **Kategorie-ID** (`category`): art
- **Status** (`status`): published
- **Stations-ID** (`id`): etwas-seltenes-15
- **Erstellt** (`created_at`): 2026-11-09T16:00:45+01:00
- **Zuletzt geändert** (`updated_at`): 2026-11-15T15:12:02+01:00
- **Index der richtigen Antwort** (`correct_option_index`): 2
- **Kategoriename**: Kunst

**Antwortmöglichkeiten** (`options`):

- Index 0 (Antwort-ID `82`): Annette von Droste Hülshoff
- Index 1 (Antwort-ID `83`): Fürstin Amaile von Gallizin
- Index 2 (Antwort-ID `84`) **– richtig**: Allen 3 Künstlerinnen
- Index 3 (Antwort-ID `85`): Elisabeth Ney

**Weiterführende Links** (`links`):

- Keine Links gespeichert.

**Aufgabenfoto** (`task_image`): https://muenster-unvermutet.de/uploads/847afbbb35ea08d538de618d61297377.jpg

*Bilddatei lokal nicht vorhanden.*

**Lösungsfoto** (`solution_image`): https://muenster-unvermutet.de/uploads/e2df29266b3a350fa167e4efce8c71c0.jpg

*Bilddatei lokal nicht vorhanden.*

## Anhang: Kategorien

Vollständige Datensätze der Kategorien aus derselben Datenbank:

### Details

- **ID** (`id`): detail
- **Name** (`name`): Details
- **Beschreibung** (`description`): Kleine Besonderheiten am Wegesrand.
- **Icon** (`icon`): *nicht gesetzt (NULL)*
- **Farbe** (`color`): \#065f46
- **Erstellt** (`created_at`): 2026-10-15 16:02:37
- **Zuletzt geändert** (`updated_at`): 2026-10-15 16:02:37

### Geschichte

- **ID** (`id`): history
- **Name** (`name`): Geschichte
- **Beschreibung** (`description`): Historische Ereignisse und Orte.
- **Icon** (`icon`): *nicht gesetzt (NULL)*
- **Farbe** (`color`): \#92400e
- **Erstellt** (`created_at`): 2026-10-15 16:02:37
- **Zuletzt geändert** (`updated_at`): 2026-10-15 16:02:37

### Glaube

- **ID** (`id`): faith
- **Name** (`name`): Glaube
- **Beschreibung** (`description`): Kirchen und religiöse Orte.
- **Icon** (`icon`): *nicht gesetzt (NULL)*
- **Farbe** (`color`): \#1d4ed8
- **Erstellt** (`created_at`): 2026-10-15 16:02:37
- **Zuletzt geändert** (`updated_at`): 2026-10-15 16:02:37

### Kultur

- **ID** (`id`): culture
- **Name** (`name`): Kultur
- **Beschreibung** (`description`): Kultur, Brauchtum und Kuriositäten.
- **Icon** (`icon`): *nicht gesetzt (NULL)*
- **Farbe** (`color`): \#b45309
- **Erstellt** (`created_at`): 2026-10-15 16:02:37
- **Zuletzt geändert** (`updated_at`): 2026-10-15 16:02:37

### Kunst

- **ID** (`id`): art
- **Name** (`name`): Kunst
- **Beschreibung** (`description`): Kunstwerke und Skulpturen im Stadtbild.
- **Icon** (`icon`): *nicht gesetzt (NULL)*
- **Farbe** (`color`): \#9d174d
- **Erstellt** (`created_at`): 2026-10-15 16:02:37
- **Zuletzt geändert** (`updated_at`): 2026-10-15 16:02:37

### Sagen

- **ID** (`id`): legend
- **Name** (`name`): Sagen
- **Beschreibung** (`description`): Sagen und Legenden aus Münster.
- **Icon** (`icon`): *nicht gesetzt (NULL)*
- **Farbe** (`color`): \#5b21b6
- **Erstellt** (`created_at`): 2026-10-15 16:02:37
- **Zuletzt geändert** (`updated_at`): 2026-10-15 16:02:37
