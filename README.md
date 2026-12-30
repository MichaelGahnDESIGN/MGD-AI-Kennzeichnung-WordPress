<!-- MGD-HEADER -->
<p align="center"><a href="https://Michael-Gahn.de"><img src="assets/mgd-logo.png" alt="Michael Gahn DESIGN" width="48"></a></p>

<p align="center"><img src="assets/banner.svg" alt="MGD AI Kennzeichnung WordPress" width="100%"></p>

<p align="center">
  <img alt="Lizenz" src="https://img.shields.io/github/license/MichaelGahnDESIGN/MGD-AI-Kennzeichnung-WordPress?label=Lizenz">
  <a href="https://github.com/MichaelGahnDESIGN/MGD-AI-Kennzeichnung-WordPress/releases/latest"><img alt="Release" src="https://img.shields.io/github/v/release/MichaelGahnDESIGN/MGD-AI-Kennzeichnung-WordPress?label=Release"></a>
  <img alt="Sprache" src="https://img.shields.io/badge/Sprache-PHP-2f6fed">
  <a href="https://Michael-Gahn.de"><img alt="by Michael Gahn DESIGN" src="https://img.shields.io/badge/by-Michael%20Gahn%20DESIGN-cd1616"></a>
</p>
<!-- /MGD-HEADER -->

# MGD AI Kennzeichnung WordPress

Copyright (c) 2026 Michael Gahn DESIGN - https://Michael-Gahn.de

Ein schlankes WordPress-Plugin für die transparente, barrierefreie Kennzeichnung von Bildern, bei deren Erstellung oder Bearbeitung KI beteiligt war.

Es ergänzt die WordPress-Mediathek um eine Auswahl pro Bild und gibt ein dezentes Label direkt auf dem Bild aus. Das Plugin lädt keine externen Schriften, Skripte, Analysewerkzeuge oder Tracking-Dienste.

> **Hinweis:** Die Entscheidung, ob und wie Inhalte gekennzeichnet werden müssen, hängt vom konkreten Inhalt, Verwendungszweck und geltendem Recht ab. Dieses Plugin ist ein technisches Hilfsmittel und keine Rechtsberatung.

## Neu in 2.5.8

- **Wichtige Reparatur:** Version 2.5.7 hat die ganze Website mit einem kritischen Fehler blockiert. Bitte nimm 2.5.8.
- Ist deine Website schon blockiert? 1. Öffne den Server per Dateiprogramm (FTP). 2. Gehe in den Ordner `wp-content/plugins`. 3. Benenne `mgd-ai-image-labels` um. 4. Melde dich an und installiere Version 2.5.8.

## Neu in 2.5.7

- Neue Seite **MGD Tools > Konfiguration**: Einstellungen als Datei sichern und wieder einspielen. Du siehst vorher, was sich ändert, und nimmst jede Änderung einzeln an. Mit einem Snapshot (Sicherungskopie) gehst du zurück. Lizenzschlüssel und Zugangsdaten sind nie in der Datei. Der Text zur AI-Philosophie ist auch nicht drin.

## Neu in 2.5.6

- Ist der Lizenzserver nicht erreichbar, bleibt Pro jetzt 7 Tage an. Danach läuft das Plugin mit den Free-Funktionen weiter.
- Klarere Hinweise im Lizenzmenü.

## Neu in 2.5.5

- MGD Tools hat ein neues Design: Das Menü ist in Gruppen aufgeteilt, die Lizenz-Seite ist übersichtlicher.
- "Pro buchen" siehst du nur noch ohne Pro. Mit Pro gibt es "Konto verwalten".

## Dokumentation

Die vollständige, fortlaufend gepflegte Anleitung liegt im
[GitHub-Wiki](https://github.com/MichaelGahnDESIGN/MGD-AI-Kennzeichnung-WordPress/wiki).
Die wichtigsten Einstiege:

| Thema | Inhalt |
| --- | --- |
| [Installation und Updates](https://github.com/MichaelGahnDESIGN/MGD-AI-Kennzeichnung-WordPress/wiki/Installation-und-Updates) | ZIP-Installation, GitHub-Updates, Backup und Rückfallweg |
| [Kennzeichnen und Vorschau](https://github.com/MichaelGahnDESIGN/MGD-AI-Kennzeichnung-WordPress/wiki/Kennzeichnen-und-Vorschau) | Arbeitsschritte in Mediathek und Divi-5-Medienmodal |
| [Divi, Beitragsbilder und Blogmodule](https://github.com/MichaelGahnDESIGN/MGD-AI-Kennzeichnung-WordPress/wiki/Divi,-Beitragsbilder-und-Blogmodule) | Unterstützung für Bildmodule, Beitragsbilder, Archive und Lazy Loading |
| [Hintergrundbilder und Shortcodes](https://github.com/MichaelGahnDESIGN/MGD-AI-Kennzeichnung-WordPress/wiki/Hintergrundbilder-und-Shortcodes) | Label auf einem Divi-Hintergrundbild ausgeben |
| [Einstellungen und AI-Philosophie](https://github.com/MichaelGahnDESIGN/MGD-AI-Kennzeichnung-WordPress/wiki/Einstellungen-und-AI-Philosophie) | Globale Gestaltung, CSS-Klassen und Transparenzseite |
| [Fehlersuche und Support](https://github.com/MichaelGahnDESIGN/MGD-AI-Kennzeichnung-WordPress/wiki/Fehlersuche-und-Support) | Prüfschritte für Cache, Blogkarten und Beitragsbilder |
| [Sicherheit und Rechtliches](https://github.com/MichaelGahnDESIGN/MGD-AI-Kennzeichnung-WordPress/wiki/Sicherheit,-Datenschutz-und-Rechtliches) | Datenfluss, Grenzen und verantwortliche Meldung von Sicherheitslücken |

Der [Sicherheits- und Herkunftscheck vom 9. August 2026](https://github.com/MichaelGahnDESIGN/MGD-AI-Kennzeichnung-WordPress/blob/main/docs/SICHERHEITS-UND-HERKUNFTSPRUEFUNG-2026-08-09.md)
dokumentiert zusätzlich Umfang, Ergebnis und Grenzen der aktuellen Prüfung.

## Funktionen

- Auswahl direkt in den Anhang-Details der WordPress-Mediathek
- Fünf Statuswerte: Keine KI, Mit KI erstellt, Teilweise KI generiert, Mit KI bearbeitet und Deepfake / täuschend echt
- Position des Labels in allen vier Bildecken
- Helle, dunkle oder automatische Glas-Variante
- Lokale, datensparsame Ausgabe ohne Drittanbieter
- Barrierefreie Semantik; Deepfake-Hinweise enthalten einen erweiterten Screenreader-Text
- Unterstützung für WordPress-Bilder, Beitragsbilder sowie Divi-5- und klassische Divi-Bildmodule
- Eigener Speichern-Button für eine nachvollziehbare Medienbearbeitung – auch im separaten Medienfenster des Divi-5-Builders
- Zentrale Verwaltung unter **Medien → AI Kennzeichnung** mit Einstellungen, Dokumentation, CSS-Klassen, AI-Philosophie und Impressum
- Drei Sprachausgaben für sichtbare Labels: Automatisch (WordPress-Sprache), Deutsch und Englisch
- Lokale Live-Vorschau der globalen Design- und Sprachwerte direkt in der Plugin-Verwaltung
- Globale, streng validierte Standards für Schriftgröße, Abstände, Radius, Glasunschärfe, Standard-Position und Glas-Variante
- Sicherer Hintergrundbild-Shortcode für Divi-Container: `[mgd_ai_label]`
- Redaktionell pflegbare AI-Philosophie mit Shortcode und vorsichtiger, optionaler Seitenerstellung
- Professionelles, lokal ausgeliefertes Icon und Banner im WordPress-Update- und Detaildialog
- Native Detailansicht in der Pluginliste mit Installation, FAQ und Änderungsprotokoll
- Website-, Dokumentations-, Support- und GitHub-Links; externe Links öffnen sicher in einem neuen Tab

## Voraussetzungen

- WordPress 6.0 oder neuer
- PHP 8.1 oder neuer
- Schreibrechte für die normale WordPress-Plugin-Installation

## Installation

1. Lade unter **Plugins → Installieren → Plugin hochladen** eine Release-ZIP hoch.
2. Aktiviere **MGD AI Kennzeichnung WordPress**.
3. Öffne unter **Medien → Mediathek** ein Bild in den Anhang-Details.
4. Wähle bei **KI-Kennzeichnung** den passenden Status, die Position und die Glas-Variante.
5. Klicke auf **Kennzeichnung speichern**.
6. Leere bei Bedarf den Seiten- oder CDN-Cache und kontrolliere die Ausgabe im Frontend.

Die Einstellungen werden als drei WordPress-Anhangsmetadaten gespeichert. Beim Plugin-Update bleiben sie erhalten.

### Sicher speichern – auch im Divi-5-Builder

Der Button **Kennzeichnung speichern** speichert Status, Position und Glas-Variante für genau den gerade geöffneten Medien-Anhang. Im Divi-5-Medienfenster läuft die Medienbibliothek in einem separaten Builder-Fenster. Deshalb wird der schlanke, lokale Speichern-Handler gezielt auch dort geladen und arbeitet ohne Abhängigkeit von jQuery. Er sucht bewusst zuerst innerhalb des sichtbaren Anhang-Details-Dialogs und nicht global in der Seite. So werden die Werte nicht versehentlich aus einem verdeckten oder vorherigen Dialog gelesen. Nach erfolgreicher Speicherung kann der Anhang gewechselt oder das Medienfenster neu geöffnet werden; die drei Werte werden erneut aus den WordPress-Anhangsmetadaten geladen.

### Live-Vorschau im Medienmodal

Die Vorschau im geöffneten Medienmodal reagiert direkt auf Status, Ecke und Glas-Variante. Sie ist absichtlich nur eine Vorschau: Weder Bilddatei noch Metadaten werden dadurch geändert und es wird keine Anfrage an einen externen Dienst gesendet. Erst **Kennzeichnung speichern** übernimmt die drei Werte für den Anhang.

Die Vorschau verwendet dieselben Label-Klassen und proportionalen Innenabstände wie die Frontend-Ausgabe. Dadurch bleibt sie bei unterschiedlicher Modalgröße auf der sichtbaren Bildfläche in der gewählten Ecke. Sie ist eine verlässliche Stilvorschau; das finale Layout hängt zusätzlich vom jeweiligen Theme, der ausgegebenen Bildgröße und gegebenenfalls dessen CSS ab.

## Kennzeichnungsarten und Sprache

| Auswahl | Sichtbares Label | Zweck |
| --- | --- | --- |
| Keine KI | Kein Label | Keine Kennzeichnung ausgeben |
| Mit KI erstellt | `AI GENERATED` | Bild wurde vollständig oder überwiegend mit KI erzeugt |
| Teilweise KI generiert | `AI PARTIALLY GENERATED` | Bild enthält erkennbare, KI-generierte Bestandteile |
| Mit KI bearbeitet | `AI MODIFIED` | Bestehendes Bild wurde mit KI wesentlich verändert |
| Deepfake / täuschend echt | `AI DEEPFAKE` | Bild kann einen authentischen Eindruck erwecken |

Unter **Medien → AI Kennzeichnung → Einstellungen** kann die sichtbare Ausgabe
auf **Automatisch**, **Deutsch** oder **Englisch** gesetzt werden. Im Modus
„Automatisch“ orientiert sich das Plugin an der WordPress-Sprache: `de_*`
liefert deutsche Labels, alle anderen Sprachen englische Labels. Der technische
Status eines Bildes bleibt dabei unverändert; ein Sprachwechsel benötigt keine
Migration und verändert keine Bilddatei.

## Gestaltung und Barrierefreiheit

Das Badge ist bewusst klein und dezent. Position, helle/dunkle Glasoptik und ein kontrastreicher Fallback sorgen dafür, dass es auf unterschiedlichen Motiven erkennbar bleibt.

- Die sichtbare Kennzeichnung nutzt `role="note"`.
- Bei Deepfakes ergänzt ein nicht sichtbarer, aber vorlesbarer Erklärungstext die Bedeutung.
- Alt-Texte, Bilddateien und vorhandene Inhalte werden nicht überschrieben.
- Bei deaktivierter Hintergrundunschärfe bleibt eine kontrastreiche Fläche sichtbar.

Die Styles liegen vollständig lokal in `assets/css/frontend.css` und können in einem Child Theme gezielt überschrieben werden.

### Globale Standards und individuelle Bildwerte

Unter **Medien → AI Kennzeichnung → Einstellungen** stehen globale Ausgangswerte für alle Labels zur Verfügung:

- Schriftgröße, Außen- und Innenabstände sowie Eckenradius
- Glasunschärfe
- bevorzugte Glas-Variante und Position

Alle Werte werden serverseitig auf enge, dokumentierte Grenzen geprüft. Das verhindert fehlerhafte oder unerwünschte CSS-Eingaben. Die globalen Werte gestalten das gemeinsame Erscheinungsbild; Status, Position und Glas-Variante können pro Bild weiterhin in der Mediathek gewählt werden. Die Mediathek-Wahl bleibt damit bewusst die konkrete Entscheidung für das einzelne Bild.

## Hintergrundbild mit Divi kennzeichnen

Für ein Divi-Modul mit CSS-Hintergrundbild gehört die CSS-Klasse
`mgd-ail-background-container` direkt auf den Container mit dem Hintergrundbild
(in Divi unter **Erweitert → CSS-ID & Klassen**). Die Klasse schafft den
notwendigen Bezugskontext für das Label; sie verändert weder das Hintergrundbild
noch das Layout des Containers.

Füge anschließend innerhalb dieses Containers ein Text- oder Code-Modul mit dem
Shortcode ein:

```text
[mgd_ai_label image_id="55"]
```

`55` ersetzt du durch die WordPress-Mediathek-ID des bereits gekennzeichneten
Bildes. Optional sind bis zu drei eigene Klassen sowie ganzzahlige Offsets von
`0` bis `192` Pixeln erlaubt, zum Beispiel:

```text
[mgd_ai_label image_id="55" class="hero-bild" offset_x="24" offset_y="12"]
```

Ohne gültige Bild-ID, bei einem Status **Keine KI** oder bei ungültigen
Attributen gibt der Shortcode bewusst nichts aus.

### CSS-Klassen und Abstände

Der Reiter **CSS-Klassen** listet die verwendeten Status-, Positions- und Glas-Klassen auf. Dort lässt sich der Beispiel-Shortcode direkt kopieren. Für Hintergrundbilder ist wichtig: Der Shortcode muss innerhalb desselben Containers liegen, der die Klasse `mgd-ail-background-container` trägt. Die Attribute `offset_x` und `offset_y` akzeptieren ausschließlich ganze Pixelwerte von `0` bis `192`; `class` akzeptiert höchstens drei sichere CSS-Klassennamen. Das Label blockiert keine Buttons, Links oder andere Interaktionen im Container.

Beispiel für ein individuelles, per CSS ansprechbares Hintergrund-Label:

```text
[mgd_ai_label image_id="55" class="hero-label mgd-eigenes-label" offset_x="24" offset_y="12"]
```

## Zentrale Plugin-Verwaltung

Die Verwaltung liegt unter **Medien → AI Kennzeichnung**. Sie verwendet die WordPress-Standardoberfläche und ist auf Administratorinnen und Administratoren mit der Berechtigung `manage_options` begrenzt.

| Reiter | Zweck |
| --- | --- |
| **Einstellungen** | Globale Standards festlegen und mit einer lokalen Vorschau kontrollieren. |
| **Dokumentation** | Direkte Anleitung für Mediathek, Sprache, Shortcodes, Caches und Support. |
| **CSS-Klassen** | Klassen und Hintergrund-Shortcode für Divi-Container kopieren. |
| **AI-Philosophie** | Transparenztext redaktionell pflegen und als `[mgd_ai_philosophy]` ausgeben. |
| **Impressum** | Lokale Projekt-, Support- und Quellcode-Links finden. |

### AI-Philosophie veröffentlichen

Der Text zur AI-Philosophie bleibt als WordPress-Option auf der eigenen Website und wird ausschließlich mit erlaubtem, einfachem HTML gespeichert. Per `[mgd_ai_philosophy]` lässt er sich in einem WordPress-, Divi-Text- oder Code-Modul ausgeben.

Der Button **AI-Philosophie-Seite anlegen** ist absichtlich vorsichtig: Er legt höchstens eine vom Plugin markierte Seite an und überschreibt keine vorhandenen Seiten. Einen Footer-Link ergänzt das Plugin nur dann automatisch, wenn WordPress exakt eine aktive Menüposition erkennt, deren Kennung `footer` enthält. Bei keiner oder mehreren passenden Positionen bleibt jedes Menü unverändert; die Seite kann danach manuell dem gewünschten Footer-Menü hinzugefügt werden.

> **Rechtlicher Hinweis:** Die AI-Philosophie und die Bildlabels fördern Transparenz, ersetzen aber keine Prüfung von Rechtslage, Vertrag, Urheberrecht, Plattformregeln oder Einzelfall. Das Plugin gibt keine rechtliche Garantie und keine Rechtsberatung.

## Plugin-Verwaltung im Backend

In der WordPress-Pluginliste zeigt **Details anzeigen** eine eigene, native WordPress-Detailansicht. Sie bleibt auch verfügbar, wenn GitHub gerade nicht erreichbar ist. Die Ansicht erklärt Installation, Bedienung, häufige Fragen und die Änderungen der letzten Versionen.

Das Plugin liefert Icon, Banner und eine dezente animierte Variante vollständig lokal aus. Die Animation ist ausschließlich für die Projektdokumentation gedacht; im WordPress-Backend bleibt das Icon bewusst statisch, damit die Verwaltung ruhig und barrierearm bleibt.

## Technische Arbeitsweise

Das Plugin speichert nur die Auswahl pro Anhang:

```text
_mgd_ail_status     generated | partially-generated | modified | deepfake | none
_mgd_ail_position   top-left | top-right | bottom-left | bottom-right
_mgd_ail_theme      auto | light | dark
```

Die Frontend-Ausgabe ist nicht destruktiv. Das Plugin umschließt nur die jeweilige Bildausgabe zur Laufzeit und verändert weder die Datei in der Mediathek noch gespeicherte Divi-Layouts.

Einige Themes geben Beitragsbilder direkt als `<img>` aus. Dafür enthält das Plugin einen lokalen Fallback für klassisches Divi und WordPress-Beitragsausgaben. Die Zuordnung bleibt auf explizit gekennzeichnete Medien beschränkt.

Bei responsiven Bildern werden die von WordPress erzeugten Größen desselben Medien-Anhangs berücksichtigt, einschließlich lokaler WebP- und AVIF-Varianten. Für CDN-Auslieferungen wird bewusst der kanonische Upload-Pfad verglichen, damit eine technisch gleichwertige lokale Auslieferung nicht an einer abweichenden Domain scheitert. Die Kennzeichnung ist keine Bildbearbeitung und wird nicht in die Bilddatei eingebrannt.

## Entwicklung

### Struktur

```text
assets/
  branding/                         Lokales Icon, Banner und Dokumentations-Animation
  css/frontend.css                 Lokale Frontend-Gestaltung
  js/media-save.js                 Speichern im Medien-Dialog
  js/media-preview.js              Nicht speichernde Vorschau im Medienmodal
  css/media-preview.css            Gestaltung der Medienvorschau
  css/admin-settings.css            Lokale Gestaltung der Verwaltungsseite
  js/settings-preview.js           Nicht speichernde Vorschau der globalen Standards
includes/
  class-admin-assets.php            Gezieltes Laden der Verwaltungs-Assets
  class-admin-page.php              Controller der zentralen Medien-Verwaltung
  class-ai-philosophy.php           AI-Philosophie, Shortcode und sichere Seitenerstellung
  class-attachment-meta.php        Validierung und Zugriff auf Anhangsmetadaten
  class-github-updater.php          Sichere Prüfung öffentlicher GitHub-Releases
  class-image-renderer.php          Frontend-Ausgabe und Divi-Kompatibilität
  class-media-ajax.php              Geschützter Speichern-Endpunkt
  class-media-fields.php            Felder in den Anhang-Details
  class-plugin.php                  Plugin-Initialisierung
  class-plugin-presentation.php     Service-Links und native Detailansicht
  class-plugin-options.php          Streng validierte globale Label-Standards
  class-label-translations.php      Zentrale deutsche und englische Label-Texte
  class-shortcodes.php               Hintergrund-Shortcode für Divi-Container
views/admin/                        Getrennte Ansichten für alle Verwaltungsreiter
tests/                              Eigenständige PHP-Tests ohne WordPress-Installation
mgd-ai-image-labels.php            Plugin-Header und Startpunkt
```

### Tests

Die Tests sind ohne WordPress-Installation ausführbar:

```bash
for test in tests/test-*.php; do
  php "$test" || exit 1
done
```

Zusätzlich sollte jede Änderung geprüft werden:

```bash
php -l mgd-ai-image-labels.php
php -l includes/class-image-renderer.php
git diff --check
```

## Releases und Updates

### Repository-Umbenennung abgeschlossen

Das öffentliche Repository heißt jetzt
`MGD-AI-Kennzeichnung-WordPress`. Die Übergangsversion 2.3.0 hat den neuen
Update-Kanal vorbereitet; ab 1.0.3 werden reguläre Updates über diese Adresse
veröffentlicht. Der Plugin-Ordner `mgd-ai-image-labels`, die Metaschlüssel und
alle Kennzeichnungswerte bleiben unverändert.

### Updates ab Version 1.1.0

Ab Version 1.1.0 kommen Updates von **theme.michael-gahn.de**:

1. WordPress fragt dort nach, ob es eine neue Version gibt.
2. Gibt es eine, steht sie wie bei jedem Plugin unter **Dashboard → Aktualisierungen**.
3. Die ZIP-Datei kommt von theme.michael-gahn.de, ersatzweise aus dem GitHub-Release dieses Repositorys.
4. Vor der Installation prüft das Plugin Größe und SHA-256-Prüfsumme. Stimmt etwas nicht, wird nichts installiert.

### MGD Tools (ab Version 2.1.3)

Im Menü **MGD Tools** siehst du alle MGD-Plugins an einem Ort. Dort kannst du dieses Plugin **aktivieren und deaktivieren** und siehst, ob eine **Lizenz** nötig ist (Free oder Pro) und ob sie gültig ist.

Automatische Updates bleiben aus, bis du sie selbst einschaltest. Mach vor jedem Update eine Sicherung, zum Beispiel mit UpdraftPlus.

Jede Version hat einen Git-Tag im Format `vX.Y.Z` und ein ZIP im Release. Der oberste Ordner im ZIP heißt immer `mgd-ai-image-labels`.

### Seite „Info und Updates“

Unter **Medien → Info und Updates** siehst du:

- die installierte Version,
- ob es ein Update gibt,
- „Weitere Plugins“ von Michael Gahn DESIGN,
- den Schalter **Automatische Updates**.

### Automatische Updates

Automatische Updates sind ab Werk aus. Schaltest du sie ein, meldet sich das Plugin einmal bei theme.michael-gahn.de an und danach höchstens einmal am Tag. Gesendet werden nur: Plugin, Version, Shopsystem, Domain und eine zufällige ID. Keine Bilder, keine Besucher- oder Kundendaten.

So schaltest du es aus:

1. Öffne **Medien → Info und Updates**.
2. Entferne den Haken bei **Automatische Updates**.
3. Speichern. Der Eintrag auf theme.michael-gahn.de wird gelöscht.

Löschst du das Plugin in WordPress, wird der Eintrag auch gelöscht. Deine Kennzeichnungen und Einstellungen bleiben dabei in der Datenbank.

## Sicherheit und Datenschutz

- Alle Eingaben werden serverseitig auf erlaubte Werte beschränkt.
- Änderungen erfordern die passende WordPress-Berechtigung und einen Nonce.
- Es werden keine Bilder, Besucher- oder Analysedaten an externe Dienste übertragen. Nur wenn du automatische Updates einschaltest, geht eine Meldung (Plugin, Version, Shopsystem, Domain, zufällige ID) an theme.michael-gahn.de.
- Das Plugin speichert keine API-Schlüssel, Passwörter oder Tokens.
- Die AI-Philosophie wird ausschließlich in der lokalen WordPress-Datenbank gespeichert; externe Links öffnen mit `noopener noreferrer`.
- Automatische Footer-Änderungen erfolgen nur bei einer einzigen eindeutig erkannten Footer-Menüposition; sonst bleibt die Navigation unangetastet.
- Die Update-Prüfung braucht keine Zugangsdaten und installiert nur ZIP-Dateien von theme.michael-gahn.de oder aus den GitHub-Releases dieses Repositorys, deren Größe und Prüfsumme stimmen.
- Bitte veröffentliche niemals `wp-config.php`, Backups, Logs mit personenbezogenen Daten oder Zugangsdaten im Repository.

Eine Meldung von Sicherheitslücken erfolgt gemäß [SECURITY.md](SECURITY.md), nicht über ein öffentliches Issue.

## Herkunft, Lizenz und Grenzen

Der Quellcode steht unter der [GPL-2.0-or-later](LICENSE), passend zu WordPress. Das Plugin enthält keine Composer-, npm- oder eingebundenen Drittanbieter-Bibliotheken. Die mitgelieferten SVG-, PNG- und GIF-Dateien liegen lokal im Repository; sie laden weder fremde Schriftarten noch fremde Bilder nach.

Der Sicherheits- und Herkunftscheck hat keine Zugangsdaten, API-Schlüssel, eingebetteten Fremdcode-Hinweis oder fremde Lizenzkennzeichnung im aktuellen Quell- und Paketbestand festgestellt. Eine technische Prüfung kann jedoch nicht beweisen, dass es weltweit keinen ähnlichen Codeschnipsel oder kein geschütztes Werk gibt. Vor einer rechtlichen Gewährleistung, einer Markenanmeldung oder einer Übernahme von fremden Assets ist deshalb eine fachkundige Einzelfallprüfung nötig. Details und Prüfumfang stehen im [Auditbericht](https://github.com/MichaelGahnDESIGN/MGD-AI-Kennzeichnung-WordPress/blob/main/docs/SICHERHEITS-UND-HERKUNFTSPRUEFUNG-2026-08-09.md).

## Mitwirken

Fehlerberichte und Verbesserungsvorschläge sind willkommen. Bitte beschreibe bei einem Fehler möglichst:

- WordPress-, PHP-, Theme- und Plugin-Version
- verwendeten Bildtyp (Mediathek, Beitragsbild, Divi-Bildmodul)
- erwartetes und tatsächliches Verhalten
- Schritte zur Reproduktion

Keine Zugangsdaten, privaten Bild-URLs oder personenbezogenen Daten in Issues veröffentlichen.

## Version 2.3.0 – Neue Ansicht „Weitere Plugins“

Auf der Seite **Medien → Info und Updates** gibt es eine neue Ansicht „Weitere Plugins“:

1. Du siehst alle Plugins von Michael Gahn DESIGN mit Bild und Kategorie.
2. Oben kannst Du suchen und nach Kategorie filtern.
3. Ein Klick auf eine Karte öffnet ein Fenster mit Details.
4. Kostenlose Plugins installierst Du mit **Installieren**. Das Plugin wird nur hinzugefügt, nicht eingeschaltet.

Die alte Seite „Weitere Plugins“ gibt es nicht mehr. Deine Einstellungen bleiben, wie sie sind.

## Version 2.3.0 – Updates von theme.michael-gahn.de

Updates kommen jetzt von theme.michael-gahn.de (mit Prüfsumme). Neue Seite **Medien → Info und Updates**. Die Installation meldet sich an, abschaltbar. Mehr dazu unter „Releases und Updates“.

## Plugin-Icon – Version 2.3.0

Eigenes lokales Icon in der WordPress-Pluginliste. Die Grafik ist im Release-Paket enthalten; keine externen Bilddienste und keine neuen gespeicherten Daten. Vorhandene Funktionen und Einstellungen bleiben unverändert.

### 1.0.10 – Icons und Hintergründe aus dem Feed

Die Karten unter „Weitere Plugins" zeigen Icons und Hintergründe von theme.michael-gahn.de. Der Server holt die Bilder einmal und speichert sie lokal; der Browser lädt nichts extern. Ohne Bild bleibt das mitgelieferte Motiv. Versionen werden ohne führendes „v" angezeigt.

### 1.0.9 – Medien speichern

Die Kennzeichnung wird nun auch dann zuverlässig gespeichert, wenn WordPress
die Zusatzfelder in einen separaten Kompatibilitätsbereich des aktiven
Medienfensters verschiebt. Die Suche bleibt auf das gerade geöffnete Bild
beschränkt; Berechtigungs- und Nonce-Prüfung des geschützten AJAX-Endpunkts
bleiben unverändert.

## 1.0.5 – Plugin-Verwaltung

Separate Update-Prüfung, Plugin-Links und ergänzte lokale Details. [Anleitung](docs/WORDPRESS-VERWALTUNG.md).

## 1.0.6 – Neue Plugin-Kollektion

Die bisherige Empfehlungstabelle wird zur Plugin-Kollektion mit eigenen Icons, vollständigen Beschreibungen, Suche, Kategorie-, Status- und Preisfiltern. Details öffnen sich im Dialog; Installationen bleiben ausdrücklich bestätigt und aktivieren kein Plugin automatisch. Die Übersicht funktioniert auch mit noch älteren MGD-Katalog-Verbrauchern.

![Plugin-Kollektion – lokale Vorschau mit Testdaten](docs/plugin-katalog-vorschau.png)

[Gestaltung, Datenquelle, Sicherheit und Prüfung](docs/PLUGIN-KATALOG.md). Der externe Katalog gehört zur GitHub-Ausgabe; die getrennten WordPress.org-Kandidaten bleiben unverändert.

## 1.0.7 – Updateanzeige nach der Installation

Die Übersicht vergleicht zwischengespeicherte WordPress-Updateangebote zusätzlich mit der tatsächlich installierten Version. Gleiche, ältere oder fehlende Versionsangaben zeigen keine erneute Updateaktion. Sieben Regressionstests sichern diesen Zustand und die Rechteprüfung ab.

### Eigene Motive in der Plugin-Kollektion

Sieben passende, lokal mitgelieferte Hintergrundbilder ergänzen die Plugin-Karten. Icons, Suche und Filter bleiben erhalten. [Gestaltung und Herkunft](docs/PLUGIN-KATALOG.md#kartenmotive--24102026).

<!-- MGD-RELATED:START -->
## Skill-Empfehlungen

## Verwandte MGD Projekte

<details><summary>Alle MGD-Skills und Werkzeuge anzeigen</summary>

| Projekt | Befehl | Wofür |
|---|---|---|
| [MGD_Todo_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Todo_SKILL) | `/todo` | Aufgabenliste in einer HTML-Datei, dazu /board, /wissen, /fragenkatalog, /prozesse |
| [MGD_DEV_SKILL](https://github.com/MichaelGahnDESIGN/MGD_DEV_SKILL) | `/dev` | Release, Sync, Backup, Cleanup, Tests und Wissensdokumentation |
| [MGD_Autopilot_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Autopilot_SKILL) | `/autopilot` | Projektziele sicher unbeaufsichtigt abarbeiten |
| [MGD_Backup_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Backup_SKILL) | `/backup` | Backups lokal, NAS und Cloud mit Prüfsummen |
| [MGD_AI-Thread](https://github.com/MichaelGahnDESIGN/MGD_AI-Thread) | `/thread` | Ehrliche Übergabe, bevor das Kontextfenster voll ist |
| [MGD_ProjectClean_SKILL](https://github.com/MichaelGahnDESIGN/MGD_ProjectClean_SKILL) | `/projectclean` | Abschluss und Aufräumen: Version, Tests, Commit, Doku, Backup |
| [MGD_Living-Documentation](https://github.com/MichaelGahnDESIGN/MGD_Living-Documentation) | `/doku` | Lebendige Dokumentation: keine Entscheidung geht verloren |
| [MGD_BugReport_SKILL](https://github.com/MichaelGahnDESIGN/MGD_BugReport_SKILL) | `/bugreport` | Handbuch für Bug-Reports, Feedback und QA in Apps |
| [MGD_AI-PlayTest_SKILL](https://github.com/MichaelGahnDESIGN/MGD_AI-PlayTest_SKILL) | `/playtest` | Test aus Nutzerperspektive für KI-gebaute Funktionen |
| [MGD_AI-Testaccount_SKILL](https://github.com/MichaelGahnDESIGN/MGD_AI-Testaccount_SKILL) | `/testaccount` | Testkonten per Plus-Adresse mit klaren Sicherheitsregeln |
| [MGD_Software-Updater_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Software-Updater_SKILL) | `/software-updater` | Update-Systeme planen und umsetzen |
| [MGD_Divi5-Dev_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Divi5-Dev_SKILL) | `/divi` | WordPress und Divi 5: Animationen, Plugins, Child-Themes |
| [MGD_JTL-OPC_SKILL](https://github.com/MichaelGahnDESIGN/MGD_JTL-OPC_SKILL) | `/jtl-opc` | JTL-Shop-5-Seiten im OnPage Composer automatisch befüllen |
| [MGD-SEO](https://github.com/MichaelGahnDESIGN/MGD-SEO) | `/seo` | SEO-Skill mit lokalem Prüfkern |
| [MGD-Motion-Graphics-Video-Skill](https://github.com/MichaelGahnDESIGN/MGD-Motion-Graphics-Video-Skill) | `/mgd-video` | Reels, YouTube, Werbefilme und Animationen |
| [MGD-Foundry-VTT_Skill](https://github.com/MichaelGahnDESIGN/MGD-Foundry-VTT_Skill) | `/vttl-notizbuch` | Foundry VTT und D&D-Notizbücher |
| [MGD_AI-Basic-Projektordner_TOOL](https://github.com/MichaelGahnDESIGN/MGD_AI-Basic-Projektordner_TOOL) | `Vorlage` | Projektordner für ChatGPT Codex, Cowork und Claude Code |
| [MGD_Docker_Projektbuilder](https://github.com/MichaelGahnDESIGN/MGD_Docker_Projektbuilder) | `Generator` | Docker-Plattform-Gerüste aus sechs Fragen |
| [MGD_Claude-Codex_MCP](https://github.com/MichaelGahnDESIGN/MGD_Claude-Codex_MCP) | `MCP` | Lokales MCP für Aufgaben, Chat und Übergaben zwischen KI-Agenten |

</details>

Mit `/skill-update` (im Todo-Skill) holst du alle lokal installierten MGD-Skills auf den neuesten Stand.
<!-- MGD-RELATED:END -->

Alle MGD-Plugins für WordPress, Shopware, JTL und Shopify findest du im Katalog: [theme.michael-gahn.de/plugins](https://theme.michael-gahn.de/plugins).

<!-- MGD-USAGE-SUPPORT:START -->
> [!CAUTION]
> **Nutzung auf eigene Gefahr**
>
> Die Nutzung dieses Projekts erfolgt auf eigene Verantwortung. Prüfe Funktionen, Anleitungen und Ergebnisse für deinen konkreten Einsatzzweck und sichere betroffene Daten vor Änderungen. Tests und Beispiele können nicht alle Systemumgebungen und Anwendungsfälle abdecken.

> [!TIP]
> **Support durch Michael Gahn DESIGN**
>
> Unterstützung bei Einrichtung, individuellen Anpassungen und Fehleranalyse erhältst du bei [Michael Gahn DESIGN](https://michael-gahn.de/kontakt/) oder per E-Mail an [Anfrage@Michael-Gahn.de](mailto:Anfrage@Michael-Gahn.de). Der Support kann kostenpflichtig sein; Umfang und Kosten werden vorab abgestimmt.
<!-- MGD-USAGE-SUPPORT:END -->

<!-- MGD-LEGAL -->
---

## Lizenz

Dieses Plugin steht unter der [GPL-2.0-or-later](https://www.gnu.org/licenses/gpl-2.0.html). Den vollständigen Text enthält die Datei [LICENSE](LICENSE).

## Impressum

**Angaben gemäß § 5 DDG (Digitale-Dienste-Gesetz)**

Michael Gahn DESIGN  
Michael Gahn  
Dr.-Theodor-Brugsch Str. 12  
08529 Plauen  
Sachsen  
Deutschland

Tel.: +49 (0) 151 59156639  
E-Mail: Anfrage@Michael-Gahn.de

Umsatzsteuer-Identifikationsnummer gemäß § 27 a Umsatzsteuergesetz:  
Ust-ID: DE288143343

Wir sind zur Teilnahme an einem Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle weder verpflichtet noch bereit.

**Redaktionell verantwortlich:**

Michael Gahn DESIGN  
Michael Gahn  
Dr.-Theodor-Brugsch Str. 12  
08529 Plauen  
Sachsen  
Deutschland

Tel.: +49 (0) 151 59156639  
E-Mail: Anfrage@Michael-Gahn.de
<!-- /MGD-LEGAL -->


## Lizenzvertrag und Dienste

Lizenz: GPL-2.0-or-later, siehe `LICENSE`. Hinweise zu Marke, Namensnennung und dem offiziellen Update-Service: `MGD-HINWEISE.md`. Updates und Support gibt es optional über ein Konto auf https://theme.michael-gahn.de (Bedingungen: /nutzungsbedingungen). Ohne Konto läuft das Produkt weiter.

_Keine Rechtsberatung._
