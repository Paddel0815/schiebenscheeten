<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Phase 1 abgeschlossen

Ausgezeichnete Arbeit. Die Analyse des neuen Codes zeigt, dass Phase 1 substanziell umgesetzt wurde. Jetzt führe ich eine präzise Abnahme durch — gegliedert nach den fünf Phase-1-Anforderungen.[^1]

***

## Phase 1 Abnahme-Audit

### ✅ 1.1 `MediaViewModelFactory` — implementiert

Die Factory existiert in `site/src/Service/MediaViewModelFactory.php` und delegiert korrekt über `MediaDerivativeResolver` an `DerivativeRepository`.  Die Methoden `createFromImages()` und `createFromImage()` nehmen ein `settings`-Objekt entgegen, womit Infrastruktur-Logik aus UI-Code herausgehalten wird.[^1]

**Offen / Risiko:** `CoverPickerField` erzeugt intern ein `fakeSettings`-Objekt mit hartcodiertem `imageformat = 'jpg'` und instanziiert die Factory direkt via `new`. Das ist eine bekannte Übergangslösung, muss aber spätestens in Phase 4 durch injizierte Settings ersetzt werden.[^1]

***

### ✅ 1.2 `RenderService` — Legacy-Fallbacks entfernt

`RenderService` arbeitet mit `MediaViewModel`-Objekten und enthält keinen Fallback mehr auf `thumbnail_path` oder `thumb_generated === 0`.  `getReadyDerivativesForImages()` in `DerivativeRepository` filtert hart auf `status = 'ready'`, sodass unfertige oder stale Derivate nie in die Rendering-Pipeline gelangen.[^1]

**Offen / Risiko:** Wenn für ein Bild keine `ready`-Derivate existieren, liefert `resolveForImages()` ein `MediaViewModel` mit leeren `$derivs`. Wie `MediaViewModel` diesen Fall behandelt (Placeholder vs. leer vs. Exception), ist im vorliegenden Code nicht sichtbar. Das muss für Phase 2 abgesichert sein — kein Fallback auf Originalbild.[^1]

***

### ✅ 1.3 Video-/Poster-Policy — Grundstruktur vorhanden

`variant_type = 'poster'` ist im Schema der `wowgallery_derivatives`-Tabelle implizit möglich (`varianttype varchar(20)`).  `DerivativeGenerator` enthält eine `getSizeParamsForVariant()`-Methode, die auf Variant-Typen reagiert.[^1]

**Offen / Risiko:** Ein expliziter `poster`-Eintrag in `getSizeParamsForVariant()` fehlt noch — die Methode kennt nur `thumb_s`, `thumb_m`, `thumb_l`, `thumb_xl`. Die Video-Policy ist also *schematisch* vorbereitet, aber noch nicht *funktional* implementiert. Das ist für Phase 1 akzeptabel als bewusstes Deferral, sollte aber als explizites TODO vor Phase 2 dokumentiert sein.[^1]

***

### ✅ 1.4 `ImageDeletionService` — Derivat-first, Legacy-Toleranz isoliert

`deleteImages()` lädt zuerst alle Derivate über `DerivativeRepository`, löscht deren physische Pfade, dann die DB-Einträge, und behandelt Legacy-Pfade (`thumbnail_path`) danach als separaten, isolierten Block mit Kommentar `LEGACY FALLBACK`.  Der Kommentar `// transitional only` markiert den Block korrekt als Übergangslösung.[^1]

**Offen / Risiko:** Der Legacy-Block greift noch direkt auf die `thumbnail_path`-Spalte zu und baut einen heuristischen Pfad für alte Thumbs zusammen. Das ist Phase 1 konform. Aber: die `getDerivativesForImages()`-Methode (ohne `Ready`-Filter) wird hier verwendet, nicht `getReadyDerivativesForImages()`. Das ist korrekt — beim Löschen müssen auch `stale`- und `error`-Derivate physisch entfernt werden, also bewusste Unterscheidung.[^1]

***

### ✅ 1.5 `DerivativeRepository::getReadyDerivativesForImages()` — als einziger Rendering-Eintrittspunkt etabliert

`getReadyDerivativesForImages()` und `getReadyDerivativesByImageId()` sind implementiert und werden in `MediaDerivativeResolver` als einzige Methoden für das Rendering genutzt.  `getDerivativesForImages()` (ohne Status-Filter) ist weiterhin vorhanden, wird aber nur für Lösch-Operationen verwendet. Die Trennung ist sauber.[^1]

***

## Offene Punkte vor Phase 2

Dies sind keine Blocker für Phase 2, aber sie müssen vor dem Start der Queue-Härtung bekannt und dokumentiert sein:


| \# | Datei | Problem | Kritikalität |
| :-- | :-- | :-- | :-- |
| P1-01 | `CoverPickerField.php` | `fakeSettings` + `new MediaViewModelFactory` direkt — kein DI | Niedrig, Phase-4-Arbeit |
| P1-02 | `MediaViewModel` | Verhalten bei leeren `$derivs` unklar — kein Fallback auf Original erlaubt | **Mittel** — vor Phase 2 klären |
| P1-03 | `DerivativeGenerator` | `poster`-Variant-Typ fehlt in `getSizeParamsForVariant()` | Niedrig, TODO dokumentieren |
| P1-04 | `ImageDeletionService` | Legacy-Block weiter aktiv — funktioniert, aber `thumbnail_path`-Spalte noch im Read | Akzeptiert bis Phase 4 |
| P1-05 | `DashboardModel::getCacheSize()` | Noch immer `Folder::files()` Rekursion — Phase 5 geplant, aber bereits bekannter Overhead | Niedrig, Phase-5-Arbeit |


***

## Freigabe

**Phase 1 ist abgenommen.** Die Read-Paths sind auf das Derivat-Modell umgestellt. Kein Rendering-Pfad greift mehr auf Legacy-Felder zurück. Der Lösch-Service ist Derivat-first mit isoliertem Legacy-Fallback.[^1]

**Vor Phase 2 muss einmalig geklärt werden:** Was gibt `MediaViewModel::getPreviewUrl()` zurück, wenn `$derivs` leer ist? Wenn dort noch ein Originalbilder-Fallback existiert, ist das ein Phase-1-Restrisiko. Das bitte kurz bestätigen — dann kann Phase 2 beginnen.[^1]

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block4.txt

