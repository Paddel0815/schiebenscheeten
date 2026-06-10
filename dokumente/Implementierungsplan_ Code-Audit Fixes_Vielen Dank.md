<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Implementierungsplan: Code-Audit Fixes

Vielen Dank für den tiefgehenden, unverblümten Review. Das sind exzellente architektonische Beobachtungen.
Hier sind direkt die Antworten auf deine offenen Fragen, bevor wir in die Code-Änderungen gehen:
StoragePathResolver.php: Die Klasse ist vorhanden (unter admin/src/Service/StoragePathResolver.php) und ist absolut wasserdicht. Sie nutzt realpath() auf den kombinierten Pfad und prüft danach mit str_starts_with(\$realPath, realpath(JPATH_ROOT)), ob der aufgelöste Pfad innerhalb der Joomla-Installation liegt. directory traversal (../../) ist damit unmöglich.
ProcessImageJobHandler.php: Schreibt er noch thumb_generated? Nein. Das Feld wird nicht mehr verwendet. Tatsächlich haben wir in der script.php sogar einen ALTER TABLE DROP COLUMN thumb_generated Query, der dieses alte Relikt beim Update aus der Datenbank wirft.
Autoloading des Site-Namespace: Joomla 4/5 mappt über die wowgallery.xml (<namespace path="src">) den Root-Namespace. Joomla's Autoloader findet den Site-Namespace also auch im Backend fehlerfrei. Dennoch hast du völlig Recht: Das direkte new DerivativeRepository() ist ein hartes Kopplungs-Anti-Pattern und verletzt Dependency Injection. Das fixen wir.
Proposed Changes
Hier ist der präzise Plan, um deine 6 Funde abzuarbeiten:
1. AlbumReconciliationService (DI Fix)
[MODIFY] admin/src/Service/AlbumReconciliationService.php
Die Methode reconcile() bekommt einen neuen optionalen Parameter: ?\ITServiceHarpstedt\Component\WowGallery\Site\Repository\DerivativeRepository \$derivativeRepo = null.
Statt eines harten new wird die Instanz übergeben oder (als Fallback) instanziiert. Noch besser: Wir reichen sie komplett von außen (vom SyncService) rein.
2. filter_images.xml (Sprachschlüssel)
[MODIFY] admin/forms/filter_images.xml

```
Das hartcodierte <option value="">- Alle Alben -</option> wird zu <option value="">COM_WOWGALLERY_FILTER_ALL_ALBUMS</option> korrigiert.
```

3. SyncQueueRepository (Kommentierung)
[MODIFY] admin/src/Repository/SyncQueueRepository.php
Hinzufügen eines ausführlichen Architektur-Kommentars über dem FOR UPDATE SKIP LOCKED String-Concat, der erklärt, warum dies als Raw-SQL angehängt wird (Joomla QueryBuilder unterstützt SKIP LOCKED nativ nicht) und dass es für MySQL 8+ optimiert ist.
4. SyncService (Race Condition)
[MODIFY] admin/src/Service/SyncService.php
Die Methode autoSelectCover() macht aktuell 2 SELECTs und 1 UPDATE. Ich werde diese Operationen sauber in $db->transactionStart() und$db->transactionCommit() (mit try/catch für den Rollback) einwickeln, um das Race-Condition-Fenster bei parallelen Syncs zu schließen.
5. image.xml (Legacy Cleanup)
[MODIFY] admin/forms/image.xml
Das obsolete <field name="thumbnail_path" type="hidden" /> wird restlos aus dem Form-XML gelöscht.
6. SmartAlbumSyncService (SQL Refactoring)
[MODIFY] admin/src/Service/SmartAlbumSyncService.php
Die fehleranfällige Inline-Subquery im WHERE-String wird durch einen typsicheren INNER JOIN auf \#__wowgallery_albums mit den entsprechenden WHERE a.folder_path IS NOT NULL Bedingungen über den Joomla Query-Builder ersetzt.
Verification Plan
Code anpassen laut Plan.
Build-Script (node build.js 1.0.0) ausführen.
Die Integrität des SyncService und SmartAlbumSyncService testen, um sicherzustellen, dass die Transaktionen und der neue JOIN sauber funktionieren.

Antowrte Gemini

Ich habe den vollständigen Kontext der relevanten Dateien. Jetzt kann ich den Plan gegen den echten Code validieren und ein präzises Gegengutachten schreiben.

***

## Code-Audit: Implementierungsplan-Gegencheck

Dein Plan ist solide — aber an **drei Stellen** musst du nachsteuern, bevor der Entwickler loslegt.

***

### ✅ Fix 1 — `filter_images.xml`: Sprachschlüssel

Korrekt identifiziert. Der hartcodierte `- Alle Alben -` String ist sichtbar im File.  Der Sprachschlüssel `COM_WOWGALLERY_FILTER_ALL_ALBUMS` muss danach auch in **beiden** `.ini`-Dateien angelegt werden:[^1]

- `de-DE/com_wowgallery.ini` → `COM_WOWGALLERY_FILTER_ALL_ALBUMS="- Alle Alben -"`
- `en-GB/en-GB.com_wowgallery.ini` → `COM_WOWGALLERY_FILTER_ALL_ALBUMS="- All Albums -"`

Der Plan erwähnt nur die XML-Änderung. Ohne die INI-Einträge rendert Joomla den rohen Schlüssel als Fallback — also sichtbar für den Nutzer.

***

### ✅ Fix 2 — `image.xml`: `thumbnail_path` Legacy-Field löschen

Korrekt. Das Feld ist bestätigt vorhanden: `<field name="thumbnail_path" type="hidden" />` — ohne `default`, ohne jeglichen Nutzen.  Kann direkt raus.[^1]

***

### ⚠️ Fix 3 — `SyncService::autoSelectCover()` Transaktion: Plan ist falsch dimensioniert

Der Implementierungsplan sagt, `autoSelectCover()` führt **2 SELECTs + 1 UPDATE** aus und die Transaktion schließt eine Race Condition. Das ist **inhaltlich korrekt als Beobachtung, aber die vorgeschlagene Lösung löst das Race-Condition-Problem nicht.**

Der Ist-Stand im Code ist:

```php
// SELECT 1: Landscape-Bild
$db->setQuery($query, 0, 1); $coverFilename = $db->loadResult();

// SELECT 2: Fallback, falls null
$db->setQuery($query, 0, 1); $coverFilename = $db->loadResult();

// UPDATE: cover_image setzen
$db->setQuery($query)->execute();
```

Eine Transaktion um diese drei Statements **verhindert kein Race** zwischen zwei parallelen `sync()`-Aufrufen auf demselben Album — weil zwei Transaktionen beide dieselben SELECTs lesen und dann beide den gleichen `cover_image`-Wert schreiben. Das Ergebnis ist dasselbe, nur mit mehr Overhead.

**Die korrekte Lösung** ist `SELECT ... FOR UPDATE` auf `#__wowgallery_albums` am Beginn der Methode, um den Album-Datensatz row-level zu locken, bevor der Cover ausgewählt wird. Alternativ: `UPDATE ... SET cover_image = (SELECT ...) WHERE id = ? AND cover_image IS NULL` als einzelnes atomares Statement, das nur schreibt wenn noch kein Cover gesetzt ist. Die Transaktion ist nur sinnvoll als Wrapper um dieses atomic UPDATE.

***

### ✅ Fix 4 — `SyncQueueRepository`: SKIP LOCKED Kommentar

Der Plan ist korrekt.  Der Kommentar-Block sollte exakt diese drei Punkte dokumentieren: (a) Joomla QueryBuilder hat keine native SKIP LOCKED Methode, (b) MySQL 8.0+ Voraussetzung, (c) InnoDB row-level locking.[^1]

***

### ⚠️ Fix 5 — `AlbumReconciliationService` DI: Plan greift zu kurz

Der Plan schlägt einen **optionalen Parameter** in `reconcile()` vor (`?DerivativeRepository $derivativeRepo = null`). Das ist ein Anti-Pattern: es lässt das harte `new DerivativeRepository()` als Fallback im Methodenkörper stehen, was bedeutet die Kopplung bleibt erhalten.[^1]

Der Plan erkennt das selbst an ("Noch besser: Wir reichen sie komplett von außen rein") — und genau das ist der richtige Weg. Die Lösung muss sein:

```php
// Im Konstruktor von AlbumReconciliationService:
public function __construct(
    private readonly DerivativeRepository $derivativeRepository,
    private readonly DatabaseInterface $db
) {}
```

Das `new AlbumReconciliationService()` im `SyncService`-Konstruktor muss dann ebenfalls angepasst werden: entweder über den Joomla DI-Container auflösen oder im `SyncService`-Konstruktor die `DerivativeRepository` als Parameter aufnehmen. Ein optionaler Fallback-Parameter verschiebt das Problem nur.

***

### ✅ Fix 6 — `SmartAlbumSyncService`: INNER JOIN Refactoring

Korrekt geplant. Der Join auf `#__wowgallery_albums` mit `WHERE a.folder_path IS NOT NULL` ist der saubere Ersatz für die Inline-Subquery. Beim Schreiben darauf achten: der Alias für `#__wowgallery_smart_albums` und `#__wowgallery_albums` müssen eindeutig sein — `sa` und `a` bieten sich an.[^1]

***

### Ergänzter Nachbesserungspunkt aus dem letzten Audit

Der **P3.3-Bug** (Staleness + `pendingMap`-Konflikt) wurde im Plan **nicht adressiert**. Er taucht in keinem der 6 Fixes auf. Das muss ein eigener, separater Fix werden — idealerweise Fix 0 in der Prioritätsliste, da er ein echter Bug ist und kein Refactoring.

***

### Prüfliste für den Entwickler

| \# | Datei | Maßnahme | Risiko bei Nichtbehebung |
| :-- | :-- | :-- | :-- |
| **0** | `AlbumReconciliationService.php` | Staleness+pendingMap Bug fixen | Bilder werden nach Überschreibung nicht neu verarbeitet |
| 1 | `filter_images.xml` + **beide INI** | Sprachschlüssel + INI-Einträge | Roher Schlüssel sichtbar im Backend |
| 2 | `image.xml` | `thumbnail_path` entfernen | Harmlos, aber technische Schuld |
| 3 | `SyncService.php` | `autoSelectCover()` mit `SELECT ... FOR UPDATE` oder atomarem UPDATE absichern | Race Condition bleibt bei Transaktion ohne Lock erhalten |
| 4 | `SyncQueueRepository.php` | SKIP LOCKED Kommentar | Wartbarkeit |
| 5 | `AlbumReconciliationService.php` | `DerivativeRepository` vollständig per Konstruktor-DI injizieren | Harte Kopplung bleibt bestehen |
| 6 | `SmartAlbumSyncService.php` | Inline-Subquery → INNER JOIN | SQL Injection-Risiko bei zukünftiger Änderung |

<span style="display:none">[^2]</span>

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block6.txt

[^2]: wowgallery_allcode_dump.txt

