<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Dump ist stand vor Block 6, also alter Code.

Aber ist neu im space

Vollständiger Code gelesen. Jetzt der präzise Ist-Stand-Audit des bestehenden Moduls als Ausgangsbasis für Block 6.

***

## Ist-Stand-Analyse `mod_wowgallery` — Ausgangsbasis Block 6

### Was bereits gut ist ✅

- `SettingsResolver::resolve($album, $moduleParams)` wird korrekt genutzt — das Cascading-Pattern ist schon drin[^1]
- `RenderService::render()` wird sauber aufgerufen
- Reflection-Hack für `DEFAULTS` ist eine pragmatische Lösung, aber sie ist fragil (dazu gleich)
- Fehler-Handling via `catch` mit HTML-Kommentar ist sauber

***

### Was fehlt / was kaputt ist

**1. Kein Passwort-Check — bestätigt als Lücke**[^1]

Der Dispatcher lädt das Album via `loadAlbum()`, prüft aber **ausschließlich `published = 1`**. Ob `$album->password` gesetzt ist, wird komplett ignoriert. Die Session-Prüfung via `SESSION_AUTH_KEY` fehlt vollständig. Ein passwortgeschütztes Album zeigt alle Bilder ohne Schranke.

**2. Reflection-Hack ist fragil**[^1]

```php
$reflection = new \ReflectionClass(SettingsResolver::class);
$defaults = $reflection->getConstant('DEFAULTS');
```

Sobald `SettingsResolver::DEFAULTS` in Block 5 oder einem späteren Refactoring umbenannt oder in eine Methode umgewandelt wird, bricht der Dispatcher lautlos — `$defaults` ist dann `false`, `$paramKeys` ist ein leeres Array, alle Modul-Parameter werden ignoriert, und die Album-Defaults greifen stillschweigend. **Keine Exception, keine Fehlermeldung.**

**Fix:** `SettingsResolver` braucht eine `public static function getParamKeys(): array` — eine einzige Zeile die `array_keys(self::DEFAULTS)` zurückgibt. Kein Reflection mehr nötig.

**3. `folder`-Fallback umgeht die komplette DB + Security-Schicht**[^1]

```php
} elseif ($folder !== '') {
    $images = $this->scanFolder($folder);
}
```

`scanFolder()` nimmt den Pfad direkt aus dem Modul-Parameter — ohne `StoragePathResolver::resolve()`. Das bedeutet: Directory Traversal ist wieder möglich (z.B. `../../etc/passwd` als Modul-Parameter). Der `folder`-Parameter sollte entweder komplett gestrichen werden (Modul sollte immer über `album_id` arbeiten) oder er muss durch `StoragePathResolver` laufen.

**4. XML fehlen `columns_tablet`, `columns_mobile`, `quality_jpg`, `quality_webp`, `quality_avif`**[^1]

Diese Parameter existieren in der XML-Config noch nicht. Die Language-Strings fehlen entsprechend in allen 7 Sprachdateien.

**5. `ORDER BY RAND()` direkt in SQL**[^1]

```php
case 'random':
    $query->order('RAND()');
```

Kein PHP-`shuffle()` wie in der Komponente, sondern direktes `RAND()` in der Query — bei großen Alben ist das ein Performance-Problem. Sollte durch `shuffle()` nach dem Laden ersetzt werden.

***

## Konkreter Umsetzungsplan Block 6

Basierend auf dem echten Code — keine Annahmen:

### Änderungen `mod_wowgallery`

| Datei | Was |
| :-- | :-- |
| `Dispatcher.php` | Passwort-Check nach `loadAlbum()`: Session-Key prüfen, bei Sperre `$data['passwordRequired'] = true` setzen |
| `Dispatcher.php` | `folder`-Fallback: entweder entfernen oder durch `StoragePathResolver` schicken |
| `Dispatcher.php` | Reflection-Hack ersetzen durch `SettingsResolver::getParamKeys()` |
| `Dispatcher.php` | `ORDER BY RAND()` → PHP `shuffle()` nach `loadImages()` |
| `tmpl/default.php` | Passwort-Formular-Partial rendern wenn `$displayData['passwordRequired']` |
| `mod_wowgallery.xml` | `columns_tablet`, `columns_mobile`, `quality_jpg`, `quality_webp`, `quality_avif` ergänzen |
| alle 7 `.ini`-Dateien | Language-Keys für neue Parameter |

### Neues `mod_wowgallery_albums`

Vollständig neu — kein Basis-Code vorhanden. Struktur wie in der vorherigen Antwort beschrieben, mit Batch-Cover-Query und `com_ajax`-Handler.

### `SettingsResolver` in `com_wowgallery`

Eine einzige Ergänzung: `public static function getParamKeys(): array` — das ist der einzige Eingriff in Block 5 Code.

***

## Noch offene Architektur-Frage (aus vorheriger Antwort)

Bevor ich mit der Implementierung starten kann, brauche ich noch deine Entscheidung zu den zwei offenen Punkten:

**Passwortgeschützte Alben in `mod_wowgallery_albums`:** Mit Schloss-Icon anzeigen (Nutzer sieht das Album, wird beim Klick nach Passwort gefragt) — oder komplett ausblenden?

**Smart Alben:** In der Alben-Kachel-Übersicht einbeziehen oder nur reguläre Ordner-Alben?

<div align="center">⁂</div>

[^1]: mod_wowgallery_allcode.txt

