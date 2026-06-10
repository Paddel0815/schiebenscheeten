<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Phase 4 ist komplett umgesetzt!

Wir haben das System jetzt radikal von allen toten Legacy-Schreibzugriffen befreit:
Im ProcessImageJobHandler gibt es keine Spur mehr von thumb_generated. Wir generieren das Thumbnail und fertig.
Das ImageModel und image.xml ignorieren den thumbnail_path jetzt komplett beim Speichern. Das Feld ist in der UI ausgeblendet.
Die ImageDto Datenstruktur ist bereinigt.
Der Legacy-Fallback im DeletionService (die dicke Schleife, die noch Dateileichen über Dateinamen-Raterei gelöscht hat) ist gelöscht. Er verlässt sich jetzt zu 100% auf die Derivate-Tabelle (inklusive kaskadierendem DB-Löschen).
Zusätzlich habe ich als Bonus den AlbumPolicyService eingebaut. Das Passwort-Hashing und die SmartFilter-Syntax-Prüfung sind jetzt sauber gekapselt, und der saveImagesBatch-Call läuft extrem stabil durch die neue transactionStart() / transactionCommit() Absicherung.
Der Code ist komplett "entkernt" von der alten Vorgehensweise.
Der nächste Dump zur strengen Kontrolle liegt bereit unter: C:\Users\user\Documents\Einschreiben Schiebenscheeten\dokumente\wowgallery_allcode_block7.txt
Soll ich für Phase 5 (das finale Droppen der Spalten in der DB und die Dashboard-Bereinigung) schon den Bauplan vorbereiten, während du den Audit laufen lässt?

Wieder massiv und tiefe anylse, ich möchte wieder eienen ehlrichen und schonugalose audit

Tiefste Analyse. Ich habe alle kritischen Dateien im Volltext. Das Urteil fällt diesmal differenzierter aus als erwartet.

***

## Phase-4-Abnahme-Audit

### Gesamturteil: ⚠️ Bedingte Freigabe — zwei verbindliche Nachbesserungspunkte, eine kritische Lücke entdeckt


***

### ✅ 4.1 `ProcessImageJobHandler` — `thumb_generated` vollständig entfernt

Der `insert`-Record enthält kein `thumb_generated` mehr: `albumid, filename, title, description, width, height, filesize, sourcehash, syncstatus, mimetype, exifdatetaken, exifcamera, exiforientation, ordering, published, created, modified`.  Auch das `update`-Record-Objekt enthält es nicht. Das nachgelagerte `UPDATE ... SET thumb_generated = 1`-Statement existiert nicht mehr. ✅[^1]

`thumbnail_path` ist ebenfalls nicht mehr im Handler. ✅

***

### ✅ 4.2 `ImageDto` bereinigt

`ImageDto` enthält korrekt: `id, albumid, filename, title, description, width, height, filesize, mimetype, exifdatetaken, exifcamera, exiforientation, published, ordering`.  Kein `thumbgenerated`, kein `thumbnail_path`. Bereinigung ist vollständig. ✅[^1]

***

### ✅ 4.3 `ImageDeletionService` — Legacy-Block entfernt

`deleteImages()` arbeitet jetzt ausschließlich über die Derivate-Tabelle.  Der Ablauf ist korrekt:[^1]

1. `getDerivativesForImages($ids)` → Dateipfade sammeln
2. Physisches Löschen der Dateien
3. `DELETE FROM wowgallery_derivatives WHERE image_id IN (...)`
4. `DELETE FROM wowgallery_images WHERE id IN (...)`
5. `recalculateAlbumCount()`

Kein Loop über `$sizes`, kein Auslesen von `thumbnail_path`, keine "Raterei" mehr. ✅

***

### ✅ 4.4 `AlbumPolicyService` korrekt ausgelagert

`AlbumPolicyService::applyPolicies()` kapselt vollständig Passwort-Hashing und Smartfilter-Validierung.  Der kritische Edge-Case aus dem Phase-4-Plan ist korrekt implementiert:[^1]

```php
if ($info['algo'] === 0) {
    $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
} elseif (!$isNew) {
    unset($data['password']); // Empty = do not change
}
```

Das ist exakt die Logik aus dem alten `AlbumRepository`. Keine Regression. ✅

***

### ✅ 4.5 `saveImagesBatch` mit Transaktion

Die Transaktion ist korrekt eingebaut — `transactionStart()`, `transactionCommit()`, `transactionRollback()` im Fehlerfall. Kein äußerer Transaktionskontext im Aufrufpfad. ✅

***

## ⚠️ Nachbesserungspunkt 1 — Kritische Lücke im DB-Schema: `source_hash` fehlt in `install.mysql.utf8.sql`

**Das ist ein echter, deploymentblocker-naher Bug.** Das `install.mysql.utf8.sql` in `script.php` (der `ensureTables`-Block) enthält dieses Schema für `wowgallery_images`:

```sql
CREATE TABLE IF NOT EXISTS wowgallery_images (
  id int unsigned NOT NULL AUTO_INCREMENT,
  albumid int unsigned NOT NULL,
  filename varchar(500) NOT NULL,
  ...
  thumbgenerated tinyint NOT NULL DEFAULT 0,
  ...
```

`source_hash` **fehlt komplett** in diesem Install-Script.  Das `main`-DDL-File (`install.mysql.utf8.sql` am Anfang des Dumps) hat `source_hash char(32) DEFAULT NULL` korrekt drin. Aber der `ensureTables`-Block in `script.php` — der bei Upgrade-Installationen greift — hat es **nicht**. Jede Neuinstallation über das Upgrade-Script produziert eine `wowgallery_images`-Tabelle ohne `source_hash`.[^1]

**Konkrete Konsequenz:** `AlbumReconciliationService` liest `$imageRow->source_hash` — das ist `null` bei einem frischen Upgrade-Install. Die atomare Transaktion würde nie feuern. Alle bestehenden Bilder werden bei jedem Sync als "geändert" behandelt, weil `null !== $currentHash` immer `true` ist. Das erzeugt eine endlose Update-Flood.

**Fix:** `source_hash char(32) DEFAULT NULL` in den `ensureTables`-Block von `script.php` hinzufügen. Außerdem sollte Phase 5 ein `ALTER TABLE`-Upgrade-Script enthalten, das `source_hash` bei bestehenden Installationen nachrüstet.

***

## ⚠️ Nachbesserungspunkt 2 — `AlbumReconciliationService` hat einen stillen `elseif`-Ast ohne Effekt

Die korrigierte Logik (aus Phase-3-Bugfix) lautet jetzt:

```php
if ($hashChanged) {
    // atomare Transaktion
    $result->addUpdateJob($fileInfo->filename);
} elseif (!isset($pendingMap[$fileInfo->filename])) {
    // Prüfe ob update nötig
}
```

Der `elseif`-Zweig hat laut Kommentar den Zweck: "wenn Hash sich nicht geändert hat, aber Bild noch nicht pending ist, prüfen ob es sonst ein Update braucht".  **Aber der Zweig endet leer — er ruft weder `addUpdateJob()` noch irgendwas anderes auf.** Das bedeutet: ein Bild, das bereits in der DB ist, dessen Hash sich nicht geändert hat, und das nicht in der pendingMap steht, bekommt **keinen** Update-Job. Das war in Phase 3 die Normalrolle des `elseif`-Blocks. Jetzt ist er ein leerer Stub mit einem Kommentar.[^1]

**Ist das ein Bug?** Das kommt auf die Intention an. Wenn ein Bild unverändert ist und kein Job pending ist, braucht es tatsächlich keinen Update-Job — die Logik ist dann korrekt. Der Kommentar stiftet aber Verwirrung und der leere Block ist toter Code. **Empfehlung:** Den `elseif`-Block komplett entfernen oder durch `// No action needed — file unchanged and not queued` ersetzen. So bleibt der Code selbsterklärend.

***

## Dokumentierte Restrisiken

| \# | Datei | Befund | Priorität |
| :-- | :-- | :-- | :-- |
| P4-01 | `script.php` ensureTables | `source_hash` fehlt in Upgrade-Tabellen-DDL — Deploymentblocker für Upgrades | **MUSS vor Phase 5** |
| P4-02 | `AlbumReconciliationService` | Leerer `elseif`-Stub erzeugt Code-Rauschen | Trivial |
| P4-03 | `SyncService::sync()` | `InvalidPathException` immer noch stillschweigend als `return 0` verschluckt (P3-01 noch offen) | Phase 5 Logging |
| P4-04 | `wowgallery_images` DDL | `thumb_generated` und `thumbnail_path` existieren noch in der DB-Tabelle | Geplant Phase 5 |
| P4-05 | `DerivativesRepository` `markDerivativesStale()` | Filtert auf `source_hash != $newHash` — wenn `source_hash` in DB `null` ist (P4-01-Folge), matcht der WHERE nicht und keine Derivate werden als stale markiert | Abhängig von P4-01 |


***

## Freigabe

**Phase 4 ist inhaltlich sehr sauber umgesetzt.** Die Legacy-Felder sind aus dem Write-Path entfernt, der `AlbumPolicyService` ist korrekt, die Transaktion stimmt.[^1]

**P4-01 (schema-Lücke in `script.php`) muss vor Phase 5 behoben sein** — das ist kein kosmetischer Fund, sondern blockiert jede Upgrade-Installation produktiv. Den `elseif`-Stub (P4-02) bitte nebenbei bereinigen. Danach ist Phase 5 freigegeben.

Ja, du kannst den Phase-5-Bauplan parallel vorbereiten. Bitte schließe dort die folgenden Punkte ein: `ALTER TABLE` für `source_hash` als Upgrade-Guard, `DROP COLUMN` für `thumb_generated` und `thumbnail_path`, Logging für den `InvalidPathException`-Pfad im `SyncService`, und Dashboard-Bereinigung.

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block7.txt

