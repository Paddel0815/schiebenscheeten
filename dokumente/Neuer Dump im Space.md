<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Neuer Dump im Space

Perfekt, der neue Dump ist vollständig gelesen. Die `config.xml`, alle fünf Tabs, alle Sprachdateien in DE/GB/IT/NL wurden komplett analysiert.  Hier ist das Gutachten:[^1]

***

## Abnahme-Gutachten: Backend-Anpassungen \& Globale Optionen

**Gesamturteil: ✅ Freigabe mit drei verbindlichen Korrekturen und einem strukturellen Designfehler, der vor Phase 4 behoben sein muss.**

***

### ✅ Vollständig korrekt umgesetzt

**Alle fünf Tabs** sind in der `config.xml` vorhanden und vollständig befüllt.  Die Infrastruktur-Keys (`sync_batch_size`, `sync_max_retries`, `exif_read_enabled`, `cache_path`, `jsonld_enabled` etc.) sind als separate Felder angelegt und **nicht** im Cascade-System. `derivative_sizes` ist korrekt als Mehrfachauswahl (`multiple="true"`, `list-fancy-select`) mit `default="s,m,l,xl"` implementiert.  Die deutschen, englischen, italienischen und niederländischen Sprachdateien enthalten alle neuen Keys vollständig. ✅[^1]

***

### ⚠️ Verbindliche Korrektur 1 — `exif_strip_gps` ist im PHP noch nicht verdrahtet

Das Feld ist korrekt in der `config.xml` mit `showon="exif_read_enabled:1"` definiert und in allen Sprachdateien übersetzt.  Der neue Dump zeigt jedoch, dass `ExifService::read()` weiterhin **ohne GPS-Strip-Logik** arbeitet — es liest alle EXIF-Daten aus, aber der `exif_strip_gps`-Config-Wert wird nirgendwo ausgewertet. Das Feld existiert in der UI, tut aber noch nichts. Das ist ein "toter" Konfigurationsschlüssel — genau das, was der Plan verhindern sollte. Entweder muss `ExifService::read()` den GPS-Strip via `ComponentHelper::getParams()->get('exif_strip_gps', 1)` implementieren, oder das Feld muss als `Phase 5` dokumentiert werden.[^1]

***

### ⚠️ Verbindliche Korrektur 2 — `param_lightbox_duration` hat falschen Filter im Album-Formular

In der globalen `config.xml` ist `param_lightbox_duration` korrekt als `type="text"` mit `filter="integer"` definiert.  Im **Album-Formular** (`comwowgallery.xml`, Fieldset `effects`) ist das Feld jedoch als:[^1]

```xml
<field name="param_lightbox_duration" type="text" ... hint="COMWOWGALLERY_INHERITED" filter="integer" showon="param_lightbox!:0" />
```

```
Das `showon="param_lightbox!:0"` bedeutet: **sichtbar, wenn param_lightbox NICHT 0 ist** — das ist korrekt, da lightbox_duration nur Sinn macht wenn Lightbox aktiv ist. ABER: im Album-Formular hat `param_lightbox` die Options `<option value="">COMWOWGALLERY_INHERITED</option>` + `value="0"` + `value="1"`. Wenn der User "Vererbt" wählt (leerer String), ist die Bedingung `!:0` erfüllt, und das Dauer-Feld erscheint — obwohl es wegen Vererbung irrelevant ist. Korrekt wäre `showon="param_lightbox:1"`.
```


***

### ⚠️ Verbindliche Korrektur 3 — `getPendingCountByAlbum()` hat noch die hartkodierte `3`

Wie im letzten Gutachten gemeldet, taucht im neuen Dump weiterhin die hartkodierte `3` in dieser Query auf:[^1]

```sql
AND attempt_count < 3
```

Der Plan V-4 ist für `updateJobStatus()` umgesetzt — der Dedupe-Clear-Aufruf liest jetzt `sync_max_retries`. Aber `getPendingCountByAlbum()` wurde **nicht** angepasst. Das Dashboard-Counter zeigt damit weiterhin falsche Werte, wenn `sync_max_retries` vom Default abweicht.

***

### 🔴 Struktureller Designfehler — `derivative_sizes` wird in `ThumbnailService` noch nicht ausgelesen

Das ist der kritischste Fund. Das Feld ist perfekt in der `config.xml` definiert.  Der neue Dump zeigt `ThumbnailService::generate()` jedoch weiterhin mit der hartkodierten Konstante:[^1]

```php
private const SIZES = ['s' => 200, 'm' => 400, 'l' => 800, 'xl' => 1280];
```

**V-1 aus dem Verification Plan ist nicht erfüllt.** Der Kern der `derivative_sizes`-Funktion — dass der `ThumbnailService` die Konfiguration ausliest und nur die gewählten Größen generiert — fehlt. Das Feld in der UI existiert, hat keinen Effekt. Das ist kein Phase-5-Kandidat, sondern ein direkter Widerspruch zum Implementierungsplan.

***

### Aktualisierter Verification-Status

| Check | Soll-Zustand | Ist-Zustand |
| :-- | :-- | :-- |
| V-1: `ThumbnailService` → `derivative_sizes` | Config-Auswertung | ❌ noch hartkodiert |
| V-2a/b/c: `cache_path` (3 Stellen) | `ComponentHelper::getParams()` | ✅ umgesetzt |
| V-2d: `script.php` | Fallback-Kommentar | nicht prüfbar (kein Installer-Script im Dump) |
| V-3: Infrastruktur-Keys direkt gelesen | Kein `SettingsResolver` | ✅ korrekt getrennt |
| V-4a: `updateJobStatus()` → `sync_max_retries` | Config-Auswertung | ✅ umgesetzt |
| V-4b: `getPendingCountByAlbum()` → `sync_max_retries` | Config-Auswertung | ❌ noch hartkodiert `< 3` |
| V-5: `SyncImagesCommand` → `sync_batch_size` | Config-Auswertung | ✅ umgesetzt |
| V-6: 5 Tabs + Sprachdateien | Vollständig | ✅ vollständig (DE/GB/IT/NL) |
| Bonus: `exif_strip_gps` im Service | Funktion vorhanden | ❌ toter Config-Key |
| Bonus: `showon` Lightbox-Duration | `param_lightbox:1` | ⚠️ logisch fehlerhaft |

<div align="center">⁂</div>

[^1]: wowgallery_allcode_dump_1781101460222.txt

