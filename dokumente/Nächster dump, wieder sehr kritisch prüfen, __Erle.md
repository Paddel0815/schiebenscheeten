<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Nächster dump, wieder sehr kritisch prüfen,

Erledigt! Phase 3 ist komplett abgeschlossen.
Alle Vorgaben aus dem Audit wurden strikt umgesetzt:
StoragePathResolver: Nutzt jetzt realpath() und prüft via str_starts_with, ob der Pfad den JPATH_ROOT nicht verlässt (verhindert Directory Traversal). Wirft bei Fehlern die neue InvalidPathException.
AlbumFilesystemScanner: Extrahiert als reiner File-Reader, komplett ohne Datenbank-Code. Gibt saubere ScannedFileInfo-DTOs zurück.
AlbumReconciliationService: Die Kernlogik! Hier ist auch die verlangte atomare Transaktion für Staleness verankert: Wenn sich der source_hash ändert, wird das Bild aktualisiert und in derselben Transaktion werden die alten Derivate auf stale gesetzt. Erst danach packen wir das Bild in die Queue (via ReconciliationResult-DTO).
SyncService: Er wurde seiner Gott-Rolle enthoben und agiert jetzt nur noch als Orchestrator, der diese drei Services sauber nacheinander aufruft und die Jobs ins Queueing schickt.
Wir haben damit einen absolut massiven Sprung in Richtung der Ultimate v1.0 Enterprise-Architektur gemacht.

Exzellenter Fund. Der Code ist jetzt vollständig sichtbar. Hier ist das vollständige Phase-3-Abnahme-Protokoll — tief und ehrlich.[^1]

***

## Phase 3 Abnahme-Audit

### Gesamturteil: ✅ Freigabe mit einem verbindlichen Nachbesserungspunkt und drei dokumentierten Restrisiken


***

### ✅ 3.1 `StoragePathResolver` — sicher implementiert

`realpath()` wird nach dem Zusammensetzen aufgerufen, das Ergebnis gegen `realpath(JPATH_ROOT)` mit `str_starts_with()` validiert, und bei Fehlern wird korrekt die neue typisierte `InvalidPathException` geworfen.  Die drei Fehlerpfade (path doesn't exist, outside bounds, not a directory) sind einzeln abgedeckt. ✅[^1]

**Einziger Befund:** `SyncService::sync()` fängt `InvalidPathException` mit einem `catch ($e) { return 0; }` ab — statt die Exception nach oben zu propagieren. Das ist eine bewusste Design-Entscheidung (robuster Sync, kein Crash), aber es bedeutet, dass ein Administrator **keine Fehlermeldung** erhält, wenn ein Album auf einen ungültigen Ordner zeigt. Das sollte spätestens in Phase 5 geloggt werden.

***

### ✅ 3.2 `AlbumFilesystemScanner` — rein, korrekt, DTO-konform

Keine Datenbanklogik, nur Filesystem-Iteration.  Gibt saubere `ScannedFileInfo`-DTOs zurück mit `filename`, `extension`, `mtime`, `size`. Versteckte Dateien (`.`-Präfix) werden korrekt gefiltert. `ALLOWED_EXTENSIONS` ist eine `private const`. `usort()` mit `strnatcasecmp` sorgt für deterministisch alphabetische Reihenfolge. ✅[^1]

**Kleiner Befund:** Der Scanner iteriert nicht rekursiv — Unterordner werden ignoriert. Das ist gewollt und korrekt (Alben sind flach), aber es sollte in einem Kommentar dokumentiert sein, um spätere "Bug"-Reports zu verhindern.

***

### ✅ 3.3 `AlbumReconciliationService` — Kernlogik korrekt, Transaktion eingehalten

Die Drei-Wege-Unterscheidung (neu / geändert / verschwunden) ist sauber implementiert.  Die atomare Transaktion für den Staleness-Pfad ist genau wie gefordert umgesetzt:[^1]

```
beginTransaction
  → UPDATE wowgallery_images SET source_hash = ?, modified = ?
  → UPDATE wowgallery_derivatives SET status = 'stale', updated_at = ?
commit / rollback
→ DANACH: addUpdateJob über ReconciliationResult
```

Die Reihenfolge ist korrekt — Queue-Insert erfolgt außerhalb der Transaktion, erst nach dem commit. ✅

***

### ⚠️ Verbindlicher Nachbesserungspunkt — `AlbumReconciliationService` Staleness-Bedingung falsch

**Das ist ein echter Bug.** Die Bedingung für den Staleness-Zweig lautet:

```php
if ($force || ($currentHash !== null && $imageRow->source_hash !== $currentHash))
```

Das ist korrekt. **Aber:** unmittelbar danach wird der `addUpdateJob` in einem separaten `if`-Block ausgeführt:

```php
if (!isset($pendingMap[$fileInfo->filename])) {
    $result->addUpdateJob($fileInfo->filename);
}
```

Das bedeutet: **wenn das Bild bereits in der Queue als `pending` steht, wird der `update`-Job nicht hinzugefügt** — auch wenn sich der `source_hash` gerade geändert hat und die Derivate bereits auf `stale` gesetzt wurden.[^1]

**Konkretes Szenario:** Nutzer lädt Bild hoch → Sync → `processimage`-Job ist `pending` → Nutzer überschreibt das Bild per FTP → Sync → `source_hash` ändert sich, Derivate werden auf `stale` gesetzt ✅ — aber **kein neuer Job** kommt in die Queue, weil der alte noch `pending` ist. Das Bild wird beim Worker-Lauf mit dem alten Binärinhalt verarbeitet, obwohl der Hash bereits aktualisiert wurde.

**Lösung:** Der `addUpdateJob`-Call muss **außerhalb** der `pendingMap`-Prüfung stehen, wenn sich der Hash geändert hat. Korrekte Logik:

```php
$hashChanged = ($force || ($currentHash !== null && $imageRow->source_hash !== $currentHash));
if ($hashChanged) {
    // ... atomare Transaktion ...
    // Immer queuen, auch wenn schon pending, weil Hash sich geändert hat
    $result->addUpdateJob($fileInfo->filename);
} elseif (!isset($pendingMap[$fileInfo->filename])) {
    $result->addUpdateJob($fileInfo->filename);
}
```


***

### ✅ 3.4 `ForceRebuildJobHandler` — physisches Löschen vollständig entfernt

Der Handler löscht den Cache-Ordner nicht mehr physisch. Stattdessen: `UPDATE wowgallery_derivatives ... SET status = 'stale' WHERE i.album_id = ?` über einen Inner-Join.  Danach werden `update`-Jobs für alle Bilder des Albums gequeued. Das ist exakt der geforderte Phase-3-Zustand. ✅[^1]

***

### ✅ 3.5 `SyncService` als reiner Orchestrator

`SyncService::sync()` macht genau das:

1. `$pathResolver->resolve()`
2. `$scanner->scan()`
3. `$reconciler->reconcile()`
4. Queue-Inserts via `addJobsBatchExtended()`
5. `unpublishImages()` für entfernte Bilder
6. `autoSelectCover()` + `updateAlbumMeta()`

Keine Bildverarbeitung, keine Thumbnails, kein direktes Filesystem-Schreiben. ✅[^1]

***

### Dokumentierte Restrisiken (keine Phase-4-Blocker)

| \# | Datei | Befund | Status |
| :-- | :-- | :-- | :-- |
| P3-01 | `SyncService::sync()` | `InvalidPathException` wird stillschweigend als `return 0` verschluckt — kein Log, kein Admin-Feedback | Logging in Phase 5 |
| P3-02 | `AlbumFilesystemScanner` | Keine Rekursion — sollte als Kommentar `// shallow scan by design` dokumentiert werden | Trivial |
| P3-03 | `ProcessImageJobHandler` | Schreibt noch `thumb_generated = 0/1` (Legacy Field) | Geplant für Phase 4 |
| P3-04 | `ImageDeletionService` | Legacy-Fallback-Block noch aktiv | Geplant für Phase 4 |


***

## Freigabe

**Phase 3 ist abgenommen — mit einem Pflicht-Fix vor Phase 4.**[^1]

Der Bug in P3.3 (Staleness + pendingMap-Konflikt) **muss** vor Phase 4 korrigiert werden, weil Phase 4 genau diesen Pfad nutzen wird, um `thumb_generated` zu entfernen. Ein stille Nicht-Verarbeitung von geänderten Bildern würde sich in Phase 4 als Datenkonsistenzproblem manifestieren.

Alle anderen Anforderungen aus dem Bauplan sind korrekt und vollständig umgesetzt. `ForceRebuildJobHandler` ist Phase-3-konform. Die atomare Transaktion ist korrekt implementiert. `SyncService` ist ein echter Orchestrator.

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block6.txt

