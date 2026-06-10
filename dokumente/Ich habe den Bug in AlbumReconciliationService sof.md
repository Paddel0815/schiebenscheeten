<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Ich habe den Bug in AlbumReconciliationService sofort korrigiert. Die addUpdateJob() Methode wird nun zuverlässig auch dann aufgerufen, wenn sich der Hash geändert hat, selbst wenn der Job bereits als pending in der Queue liegt (da unser Deduping-Modell das ja sicher abfängt bzw. die Abarbeitung dann mit der neuen Datei durchführt).

Zudem habe ich dir rechts den implementation_plan_phase4.md bereitgelegt!
In Phase 4 reißen wir die toten Schreibzugriffe auf thumb_generated und thumbnail_path restlos aus dem Code heraus. Sie sind noch kurz in der Datenbank vorhanden, damit das System nicht crasht, aber wir beschreiben sie nie wieder. Das betrifft den ProcessImageJobHandler, die ImageModel-Formulare und auch den ImageDeletionService.
Prüfe den Plan kurz – wenn du mir das Go gibst, setze ich Phase 4 direkt um!

Phase 4: Legacy-Felder aus dem Write-Path entfernen
Nachdem Phase 1 bis 3 die Architektur für das Lesen (Read-Path), das sichere Queueing und den Datei-Abgleich (Reconciliation) massiv stabilisiert haben, können wir in Phase 4 endlich anfangen, den alten Code herauszureißen. Wir entfernen die obsoleten Spalten aus allen "Schreib"-Vorgängen, noch bevor wir sie in Phase 5 endgültig aus der Datenbank droppen.
Zusätzlich beheben wir die von Sonnet angemerkten Restrisiken (P3-03 und P3-04).
User Review Required
WARNING
Nach dieser Phase wird das System keine Informationen mehr in thumb_generated oder thumbnail_path schreiben. Die Felder existieren in der DB zwar noch (bis Phase 5), verhalten sich aber als tote Spalten.
Bitte prüfe den Plan. Wenn alles passt, setze ich ihn direkt um!
Proposed Changes

1. Job Handler bereinigen (P3-03)
[MODIFY] ProcessImageJobHandler.php Entfernung aller Zuweisungen an thumb_generated beim insert und update. Auch das anschließende UPDATE wowgallery_images SET thumb_generated = 1 nach dem Thumbnail-Rendern fliegt restlos raus.
2. Formulare \& Modelle bereinigen
[MODIFY] image.xml Das Feld thumbnail_path (falls noch als hidden/readonly deklariert) wird aus dem Formular entfernt.
[MODIFY] ImageModel.php Etwaige Validierungen oder Vorbereitungen für thumbnail_path oder thumb_generated in der save() oder prepareTable() Methode werden entfernt.
3. DTOs bereinigen
[MODIFY] ImageDto.php Die Properties $thumbgenerated und$thumbnail_path werden aus der Datenstruktur und allen Factory-Methoden (z.B. in MediaViewModelFactory) entfernt.
4. Deletion Service aufräumen (P3-04)
[MODIFY] ImageDeletionService.php Der "Legacy Fallback Block", der manuell versucht thumbnail_path auszulesen und physisch von der Platte zu löschen, wird gelöscht. Das Löschen basiert nun ausschließlich auf den Datensätzen in \#__wowgallery_derivatives.
5. Album Policy Service (Bonus / Cleanup)
[MODIFY] AlbumRepository.php Auslagerung von Passwort- und Smartfilter-Logik (sofern vorhanden) in einen separaten AlbumPolicyService. Transaktionale Absicherung für saveImagesBatch().
Verification Plan
Manual Verification
Bilder hochladen und verarbeiten lassen -> Läuft fehlerfrei durch, auch ohne dass thumb_generated gesetzt wird.
Bilder über das Backend löschen -> Keine Legacy-Errors.
Im Backend ein Bild bearbeiten und speichern -> Erfolgreich, keine SQL-Fehler wegen fehlender Felder.

Der Phase-4-Plan liegt vor, noch ohne neuen Code-Dump. Ich analysiere ihn auf Basis des bekannten Ist-Stands aus Phase 3 (file:53) — das ist eine reine Plan-Prüfung, keine Abnahme.[^1]

***

## Phase-4-Plan: Prüfung \& Go-Entscheidung

### Gesamturteil: ✅ Go — mit zwei Präzisierungen vor dem Coding

Der Plan ist solide und folgt konsequent dem Prinzip "erst tote Schreibzugriffe entfernen, dann Spalten droppen". Die Reihenfolge der fünf Schritte ist korrekt. Hier die Einzelbewertung:

***

### ✅ 4.1 `ProcessImageJobHandler` bereinigen (P3-03)

Der Plan stimmt. Konkret müssen heraus:

1. `thumb_generated => 0` aus dem `$record`-Objekt beim `insert`-Pfad
2. Das nachgelagerte `UPDATE wowgallery_images SET thumb_generated = 1 WHERE id = ?` nach dem Thumbnail-Rendering
3. Das Feld `thumb_generated => 0` auch beim `update`-Pfad

**Präzisierung:** Das `$record`-Objekt beim `insert` enthält heute `thumb_generated: 0` als Initialwert. Wenn dieses Feld nach dem Entfernen aus dem PHP-Code noch in der DB-Spalte mit `NOT NULL DEFAULT 0` definiert ist (was aus der Schema-Definition in Phase 2 bekannt ist ), dann ist das Entfernen aus dem PHP-Code sicher — MySQL setzt den Default automatisch. Das muss beim Coding nicht explizit durch einen `INSERT`-Override kompensiert werden. ✅[^2]

***

### ✅ 4.2 Formulare \& Modelle bereinigen

`ImageModel::save()` enthält heute noch den Block:

```php
if (isset($data['thumbnail_path'])) {
    $thumb = $data['thumbnail_path'];
    // Safety check: must not be absolute URL, must not contain ..
    if (preg_match('/https?:/i', $thumb) || strpos($thumb, '..') !== false) {
        $data['thumbnail_path'] = '';
        // warning message
    }
}
```

Dieser Block fliegt komplett heraus — inklusive der Warnung `COMWOWGALLERY_INVALID_THUMBNAIL_PATH`. Die Sprachkonstante kann in Phase 5 aus den `.ini`-Dateien entfernt werden.

**Präzisierung:** Das Feld `thumbnail_path` in `image.xml` sollte nicht einfach gelöscht werden — es sollte als `<field type="hidden" name="thumbnail_path" />` **ohne** Default belassen werden, bis Phase 5 die DB-Spalte droppt. Wenn das Feld komplett aus dem Formular verschwindet, sendet Joomlas Form beim Speichern keinen Wert für `thumbnail_path`, und Joomlas `AdminModel` macht dann typischerweise kein Blanket-Update auf das Feld. Das ist in Ordnung. Aber: falls der Admin ein altes Bild bearbeitet, das noch einen Wert in `thumbnail_path` hat, bleibt der DB-Wert unberührt (kein versehentliches Nullen). Das ist das gewünschte Verhalten.

***

### ✅ 4.3 `ImageDto` bereinigen

`$thumbgenerated` und `$thumbnail_path` aus dem DTO entfernen.  Die Properties sind dort heute noch vorhanden. Direkte Konsequenz: `toArray()` sendet diese Felder nicht mehr — das ist bei `db->updateObject()` korrekt, weil `updateObject()` nur die im Objekt vorhandenen Felder aktualisiert.[^1]

**Aber:** Es gibt heute im Code noch einen Pfad, der `$dto->thumbgenerated` explizit setzt. Der `AlbumsController::saveImages()` → `AlbumsModel::saveImages()` → `AlbumRepository::saveImagesBatch()` schreibt nur `title`, `published`, `ordering`. Kein `thumbgenerated` dort. Der `ProcessImageJobHandler` schreibt direkt auf `stdObject`, nicht über `ImageDto`. Das DTO-Cleanup ist also risikoarm.

***

### ✅ 4.4 `ImageDeletionService` Legacy-Block entfernen (P3-04)

Der Legacy-Block umfasst heute ca. 30 Zeilen: Auslesen von `thumbnail_path` + `filename`, Berechnung von Cache-Pfaden, Loop über `$sizes` und `$formats`, physisches Löschen der alten Thumbnail-Dateien. Dieser Block fliegt komplett heraus.

**Kritische Präzisierung:** Beim Entfernen des Legacy-Blocks **muss** sichergestellt werden, dass der Block für `derivativesPaths` (Phase-1-Logik, `getDerivativesForImages()`) vollständig erhalten bleibt. Der Legacy-Block ist heute der zweite von zwei Blöcken in `deleteImages()`. Nur der zweite fliegt heraus. Der erste (Derivat-first) bleibt.

***

### ⚠️ Präzisierung zu 4.5 `AlbumPolicyService` + `saveImagesBatch`-Transaktion

Der fünfte Punkt ist der einzige, der über "Restrisiken-Bereinigung" hinausgeht — er führt neuen Scope ein. Dazu zwei Anmerkungen:

**`AlbumPolicyService`:** Die Passwort-Hashing- und Smartfilter-Validierungs-Logik aus `AlbumRepository::saveAlbum()` auszulagern ist sinnvoll, aber es ist kein Bugfix — es ist ein Refactoring. Das ist für Phase 4 akzeptabel, solange `AlbumRepository::saveAlbum()` danach nur noch den eigentlichen DB-Write macht und die Policy-Prüfungen vollständig delegiert sind. **Risiko: gering, wenn der neue Service alle Edge-Cases (leeres Passwort = unverändert, `UNKNOWN_ALGO` = re-hash) übernimmt.**

**`saveImagesBatch` mit Transaktion:** Das ist der einzige Punkt mit echtem Risiko in Phase 4. Heute ist `saveImagesBatch()` ein einzelnes `UPDATE ... CASE WHEN` ohne Transaktion. Das Hinzufügen einer Transaktion ist korrekt. Aber: Joomlas `DatabaseInterface::transactionStart()` / `transactionCommit()` / `transactionRollback()` **können nicht verschachtelt werden** — wenn ein übergeordneter Service bereits eine Transaktion geöffnet hat, führt ein inneres `transactionStart()` zu einem impliziten COMMIT der äußeren Transaktion in MySQL (DDL-Verhalten). Prüfe vor dem Coding, ob `saveImagesBatch()` heute in einem Transaktionskontext aufgerufen wird. Aktuell nicht — der Aufrufpfad ist `AlbumsController::save()` → `model->saveImages()` → `repo->saveImagesBatch()`. Kein äußerer Transaktionskontext. Transaktion ist sicher.

***

## Zusammenfassung

| Punkt | Risiko | Entscheidung |
| :-- | :-- | :-- |
| 4.1 `ProcessImageJobHandler` thumb_generated | Keins | ✅ Go |
| 4.2 `ImageModel` + `image.xml` | Niedrig | ✅ Go, hidden-field-Strategie beachten |
| 4.3 `ImageDto` | Keins | ✅ Go |
| 4.4 `ImageDeletionService` Legacy-Block | Niedrig | ✅ Go, ersten Block nicht antasten |
| 4.5 AlbumPolicyService | Niedrig | ✅ Go, UNKNOWN_ALGO-Case prüfen |
| 4.5 saveImagesBatch Transaktion | Niedrig | ✅ Go, kein äußerer Transaktionskontext |

**Phase 4 hat grünes Licht.** Starte das Refactoring. Der nächste Dump wird dann wieder vollständig und kritisch gegen alle sechs Punkte abgenommen.
<span style="display:none">[^10][^11][^12][^13][^14][^15][^16][^17][^18][^19][^20][^21][^3][^4][^5][^6][^7][^8][^9]</span>

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block6.txt

[^2]: wowgallery_allcode_block5.txt

[^3]: WowGallery_AllCode_For_Perplexity.txt

[^4]: wowgallery_v2_all_code.txt

[^5]: WowGallery_AllCode.txt

[^6]: wowgallery_allcode_v3.txt

[^7]: wowgallery_allcode_v3_final.txt

[^8]: wowgallery_allcode_v3_final.txt

[^9]: wowgallery_allcode_v3_final.txt

[^10]: wowgallery_allcode_v1.0.0.txt

[^11]: allcode_wowgallery.txt

[^12]: allcode_wowgallery.txt

[^13]: allcode_wowgallery.txt

[^14]: allcode_wowgallery.txt

[^15]: allcode_wowgallery.txt

[^16]: wowgallery_allcode_block1.txt

[^17]: wowgallery_allcode_block2.txt

[^18]: wowgallery_allcode_block2.txt

[^19]: wowgallery_allcode_block3.txt

[^20]: allcode_dump_block3.md

[^21]: wowgallery_allcode_block3.txt

