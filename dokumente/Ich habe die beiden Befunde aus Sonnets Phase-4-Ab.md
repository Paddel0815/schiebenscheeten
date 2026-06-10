<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Ich habe die beiden Befunde aus Sonnets Phase-4-Abnahme sofort korrigiert:

P4-01 (Kritisch - Schema-Lücke): Ich habe source_hash char(32) DEFAULT NULL in den ensureTables-Block von script.php eingefügt. Damit ist garantiert, dass das Feld auch bei Upgrade-Installationen immer mit angelegt wird.
P4-02 (Trivial): Der leere, tote elseif-Block im AlbumReconciliationService ist rückstandslos entfernt.
Die Abnahme von Phase 4 ist damit restlos erfüllt!
Wie gewünscht habe ich parallel den Plan für Phase 5 (Schema-Cleanup \& Dashboard) vorbereitet. Du findest ihn rechts unter implementation_plan_phase5.md.
Dort ist genau beschrieben, wie wir die Datenbank final von den Altlasten (thumb_generated, thumbnail_path) befreien und die Performance-Fresser im Dashboard eliminieren. Zudem rüsten wir über script.php auch einen echten Schema-Upgrader nach.
Bitte prüfe den Plan. Wenn er dein Go erhält, setze ich diese allerletzte Architektur-Phase direkt um!

Phase 5: Schema-Cleanup \& Dashboard
Dies ist die letzte Phase des tiefgreifenden Architektur-Refactorings. Da nun kein Code mehr lesend oder schreibend auf die toten Legacy-Spalten (thumb_generated, thumbnail_path) zugreift, können wir sie endgültig aus der Datenbank entfernen. Gleichzeitig bereinigen wir das Dashboard und letzte Restrisiken.
User Review Required
WARNING
Nach dieser Phase ist das Refactoring abgeschlossen. Die Datenbank wird endgültig von den Legacy-Altlasten befreit.
Bitte prüfe den Plan und gib mir dein finales Go für Phase 5!
Proposed Changes

1. Schema Cleanup \& Upgrade Guard (P4-04 \& P4-01)
[MODIFY] script.php Wir erweitern die update / install Logik (z.B. in postflight oder ensureTables) um kleine PHP-Prüfungen:
Upgrade Guard: Ein ALTER TABLE ... ADD COLUMN source_hash ..., falls die Spalte bei einer bestehenden DB noch fehlt. (Damit lösen wir P4-01 zu 100%).
Spalten-Drop: Ein ALTER TABLE ... DROP COLUMN thumb_generated und thumbnail_path, falls sie noch existieren.
[MODIFY] install.mysql.utf8.sql Entfernung von thumb_generated und thumbnail_path aus der Basis-DDL für komplette Neuinstallationen.
2. Logging im SyncService (P4-03)
[MODIFY] SyncService.php Der stille catch (\ITServiceHarpstedt\Component\WowGallery\Administrator\Exception\InvalidPathException \$e) Block wird um ein Log::add() sowie eine Admin-Notice (Factory::getApplication()->enqueueMessage()) erweitert, damit Administratoren über kaputte Album-Pfade sofort informiert werden.
3. Dashboard Bereinigung
[MODIFY] DashboardModel.php getCacheSize() wird komplett umgeschrieben. Die Performance-fressende Filesystem-Rekursion fliegt raus. Stattdessen aggregieren wir blitzschnell SUM(file_size) aus der \#_wowgallery_derivatives Tabelle.
[MODIFY] AlbumsController.php Die Methode clearCache() wird geändert: Kein pauschales Löschen des Cache-Ordners mehr per PHP Folder::delete(). Stattdessen ruft der Controller ein neues Kommando oder den Queue auf, um die Derivate über das Queue-System kontrolliert neu bauen zu lassen.
4. Legacy Thumbnail Cleanup
[NEW] LegacyThumbnailCleanupService.php Ein einmaliger Service (auslösbar über das Dashboard oder per Skript), der durch den /media/com_wowgallery/cache Ordner geht und verwaiste Legacy-Dateien (z.B. alte Thumbnail-Formate) physisch löscht, die nicht mehr in der \#_wowgallery_derivatives Tabelle verzeichnet sind.
Verification Plan
Manual Verification
Ein Album mit "kaputtem" Verzeichnispfad anlegen -> Das Dashboard / der Sync warnt nun explizit via Message.
Dashboard aufrufen -> Cache-Größe wird instantan berechnet, ohne Festplattenzugriffe.
Komponente updaten / drüber installieren -> Die Datenbank hat danach keine thumb_generated Spalte mehr, aber die source_hash Spalte ist garantiert vorhanden.

Exzellente Vorbereitung. Ich prüfe den Phase-5-Plan vollständig durch, bevor du eine Zeile Code schreibst.

***

## Phase-5-Plan: Vollständige Prüfung

### Gesamturteil: ✅ Go — mit drei Präzisierungen, die vor dem Coding bekannt sein müssen


***

### ✅ 5.1 Schema Cleanup \& Upgrade Guard

Der Ansatz ist korrekt. Der `ensureTables`-Block in `script.php` via PHP-Guards ist der richtige Weg für Joomla-Komponenten, weil Joomla kein natives Migrations-Framework hat.

**Präzisierung 1 — Reihenfolge der SQL-Operationen ist zwingend:**

```
1. ALTER TABLE ... ADD COLUMN source_hash   (wenn noch nicht vorhanden)
2. ALTER TABLE ... DROP COLUMN thumb_generated  (wenn noch vorhanden)
3. ALTER TABLE ... DROP COLUMN thumbnail_path   (wenn noch vorhanden)
```

Die `ADD COLUMN`-Operation **muss vor** dem `DROP COLUMN` laufen. Wenn das Script auf einer Neuinstallation läuft (wo `thumb_generated` nie existiert hat), darf der `DROP COLUMN`-Guard keinen Fehler werfen — deshalb zwingend mit `IF EXISTS` absichern:

```sql
ALTER TABLE #__wowgallery_images DROP COLUMN IF EXISTS thumb_generated;
ALTER TABLE #__wowgallery_images DROP COLUMN IF EXISTS thumbnail_path;
```

MySQL unterstützt `IF EXISTS` für `DROP COLUMN` seit 5.6 — Joomla 4/5 Mindestanforderung ist MySQL 5.6+. Das ist sicher.

**Präzisierung 2 — PHP-Guard-Muster für `ADD COLUMN`:**

Das korrekte Pattern für idempotente Ausführung:

```php
$columns = $db->getTableColumns('#__wowgallery_images');
if (!isset($columns['source_hash'])) {
    $db->setQuery("ALTER TABLE #__wowgallery_images ADD COLUMN source_hash char(32) DEFAULT NULL AFTER filename");
    $db->execute();
}
if (isset($columns['thumb_generated'])) {
    $db->setQuery("ALTER TABLE #__wowgallery_images DROP COLUMN IF EXISTS thumb_generated");
    $db->execute();
}
if (isset($columns['thumbnail_path'])) {
    $db->setQuery("ALTER TABLE #__wowgallery_images DROP COLUMN IF EXISTS thumbnail_path");
    $db->execute();
}
```

`$db->getTableColumns()` cacht das Schema nicht — es feuert immer einen frischen `SHOW COLUMNS`-Query. Das ist hier korrekt so, weil der `ensureTables`-Block einmalig bei Install/Upgrade läuft, nicht bei jedem Request.

***

### ✅ 5.2 Logging im `SyncService` (P3-01 / P4-03)

Korrekte Intention. **Präzisierung 3 — welche Ebene für welchen Empfänger:**

Der Plan nennt `Log::add()` UND `enqueueMessage()`. Beides zusammen ist richtig, aber unterschiedliche Zwecke:


| Methode | Wann sichtbar | Für wen |
| :-- | :-- | :-- |
| `Log::add(...)` mit `Log::WARNING` | Joomla Debug-Log / Server-Log | Entwickler, Hosting-Support |
| `enqueueMessage(...)` | Nur bei HTTP-Request, nicht im CLI-Kontext | Admin im Browser |

**Problem:** `SyncService::sync()` wird auch aus dem CLI-Befehl `wowgallery:discover` aufgerufen. Ein `Factory::getApplication()->enqueueMessage()` im CLI-Kontext wirft eine Exception oder ist ein No-Op je nach Joomla-Version. Der korrekte Weg:

```php
} catch (InvalidPathException $e) {
    Log::add('WowGallery SyncService: ' . $e->getMessage(), Log::WARNING, 'com_wowgallery');
    // enqueueMessage nur im Web-Kontext
    $app = Factory::getApplication();
    if ($app instanceof CMSWebApplicationInterface) {
        $app->enqueueMessage($e->getMessage(), 'warning');
    }
    return 0;
}
```

Das `instanceof CMSWebApplicationInterface` (Joomla\CMS\Application\CMSWebApplicationInterface) ist der saubere Joomla-5-konforme Guard für "bin ich in einem Web-Request".

***

### ✅ 5.3 Dashboard — `getCacheSize()` Umschreiben

Der Wechsel von Filesystem-Rekursion zu `SUM(filesize)` aus `wowgallery_derivatives` ist exakt richtig. Kein Einwand. Der Query wird sein:

```sql
SELECT SUM(filesize)
FROM #__wowgallery_derivatives
WHERE status != 'stale'
```

Das `WHERE status != 'stale'` ist wichtig — stale Derivate existieren physisch noch (sie werden erst beim nächsten Worker-Lauf überschrieben), aber ihre `filesize` im Record spiegelt noch den alten Stand wider. Je nach Anforderung kann man das weglassen und alle Derivate summieren — aber das sollte bewusst entschieden werden. **Empfehlung: Alle Derivate summieren (auch stale), weil sie physisch noch Platz belegen.** Das ist die ehrlichere Cache-Größe für den Admin.

***

### ⚠️ Kritische Diskussion zu 5.3 — `clearCache()` Refactoring

Der Plan schlägt vor, `clearCache()` nicht mehr physisch zu löschen, sondern stattdessen über das Queue-System kontrolliert neu aufzubauen. **Das ist ein Paradigmenwechsel, der sorgfältig abgewogen werden muss.**

**Das heutige Verhalten** von `clearCache()`:

1. `Folder::delete(cache_dir)` — alles weg, sofort
2. `Folder::create(cache_dir)` — leeres Verzeichnis neu

**Das neue Verhalten** wäre: alle Derivate auf `stale` setzen + `forcerebuild`-Jobs queuen. Das hat einen fundamentalen Unterschied: **die alten Dateien existieren noch auf der Festplatte**, bis der Worker sie überschreibt. Für einen Admin, der "Cache leeren" klickt, ist die Erwartung: *die Dateien sind weg*. Das neue Verhalten erfüllt diese Erwartung nicht sofort.

**Empfehlung:** Zwei-Schritt-Ansatz:

1. Physisch alle Dateien in `cache_dir` löschen (wie bisher) — das erfüllt die Admin-Erwartung sofort
2. Zusätzlich `UPDATE wowgallery_derivatives SET status = 'stale'` — damit ist die DB konsistent
3. Keinen Force-Rebuild-Job automatisch queuen — der Admin triggert Rebuild manuell oder beim nächsten Sync

Das ist konsistenter als das reine Queue-Modell und vermeidet, dass ein Admin nach "Cache leeren" noch stundenlang alte Thumbnails sieht.

***

### ✅ 5.4 `LegacyThumbnailCleanupService` — konzeptionell korrekt

Der Ansatz (Dateien im Cache-Ordner gegen `wowgallery_derivatives.filepath` abgleichen, Orphans löschen) ist solide. **Einzige Anforderung für die Implementierung:**

Der Service darf **nicht** alle Dateien im Cache-Ordner blind prüfen, sondern muss den Abgleich effizient machen:

```
Schritt 1: SELECT filepath FROM wowgallery_derivatives → in ein PHP-Set laden
Schritt 2: Alle Dateien im Cache-Ordner per FilesystemIterator auflisten
Schritt 3: Dateien, die nicht im Set sind → löschen
```

Nicht andersherum (für jede Datei einen DB-Query feuern). Das ist bei großen Installationen mit 10.000+ Bildern der Unterschied zwischen 2 Queries und 10.000 Queries.

***

## Zusammenfassung

| Punkt | Status | Präzisierung nötig |
| :-- | :-- | :-- |
| Schema-Guards (`ADD`/`DROP COLUMN`) | ✅ Go | `IF EXISTS`, Reihenfolge, `getTableColumns()` Pattern beachten |
| `install.mysql.utf8.sql` bereinigen | ✅ Go | Direkt umsetzbar |
| Logging `SyncService` | ✅ Go | `CMSWebApplicationInterface`-Guard für CLI-Kompatibilität |
| `getCacheSize()` via DB-Aggregat | ✅ Go | Entscheide ob stale Derivate mitgezählt werden |
| `clearCache()` Refactoring | ✅ Go mit Änderung | Physisches Löschen + DB-Stale kombinieren, kein Auto-Queue |
| `LegacyThumbnailCleanupService` | ✅ Go | DB-Set zuerst laden, dann Filesystem-Scan — nicht umgekehrt |

**Phase 5 hat grünes Licht.** Starte die Umsetzung. Der Abnahme-Dump wird dann gegen alle sechs Punkte verifiziert, mit besonderem Augenmerk auf den `script.php`-Upgrade-Guard und den CLI-Kontext-Bug im `SyncService`.

