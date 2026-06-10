<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Sonst ist Block 3 sauber?

Nein — **nicht vollständig sauber**. Block 3 ist deutlich weiter, aber es gibt noch ein paar Punkte, die ich nicht als „durch“ abhaken würde, bevor ihr weiterzieht.[^1]

## Noch offen

Der wichtigste Restpunkt ist aus meiner Sicht **`syncAll()`**: Diese Aktion läuft weiterhin synchron im Webrequest über alle Alben und ruft `SyncService::sync()` direkt auf. Das ist genau die Art Pfad, die bei vielen Alben, großen Ordnern oder Shared Hosting wieder zu Timeouts und schlechter Admin-UX führt; sauber wäre hier ebenfalls nur Queue/CLI-orientiertes Verhalten.[^1]

Zweitens ist die **Frontend-Template- und JS-Konsistenz** noch nicht ganz sauber. Im Dump sieht man weiterhin viel verteilte Logik für Load More, Cursor, Lightbox, Video-Zweige, Thumb-URLs und Layout-spezifische Klassen; funktional kann das laufen, aber wartungsseitig ist das noch kein wirklich ruhiger Zustand. Besonders die Cursor-/Load-More-Logik wirkt noch teilweise improvisiert und kommentiert in einer Weise, die auf nicht vollständig abgeschlossene Vereinheitlichung hindeutet.[^1]

## Was jetzt gut aussieht

Ein paar frühere Baustellen sind in Block 3 tatsächlich deutlich besser. Die Queue-Status-Seite ist jetzt konsistent auf `error` statt `failed`, `DashboardModel` und Worker sprechen dieselbe Sprache, und die Delete-Logik im `ImagesController` delegiert nun gruppiert an den `ImageDeletionService`, was deutlich sauberer ist als zuvor.[^1]

Auch Passwort-Hashing und `smartfilter`-Validierung sind jetzt sichtbar im `AlbumRepository` gelandet. Das ist architektonisch genau die richtige Stelle und verhindert, dass diese beiden Themen später als unkontrollierte Feature-Schulden wachsen.[^1]

## Meine Restkritik

Ich würde Block 3 noch nicht als „final sauber“ bezeichnen wegen dieser fünf Restpunkte:

- `syncAll()` noch request-basiert statt job-/CLI-basiert.[^1]
- Frontend-Templates und JS noch zu stark verteilt und teils doppelt gedacht.[^1]
- Cover Picker im Admin weiterhin funktional, aber noch nicht „geniale“ Desktop-UX.[^1]
- CSS/JS-Masse wächst stark; Refactoring in klarere Schichten wäre bald nötig.[^1]
- Video/AVIF ist sichtbar integriert, aber operativ noch nicht komplett elegant durchmodelliert. Videos werden etwa auf `thumbgenerated = 1` gesetzt, obwohl gar kein echtes Derivat erzeugt wird; das funktioniert pragmatisch, ist aber semantisch nicht ganz sauber.[^1]


## Urteil

Mein ehrliches Urteil: **Block 3 ist gut genug, um weiterzugehen, aber nicht sauber genug, um ihn gedanklich abzuhaken.** Für den nächsten Block würde ich nur dann direkt weiterspringen, wenn ihr die offenen Architekturpunkte bewusst als „bekannte Restschuld“ akzeptiert.[^1]

Wenn du willst, mache ich dir jetzt eine **harte Go/No-Go-Liste für Block 3**:

- was **vor Block 4 zwingend** noch gefixt werden sollte,
- und was man bewusst **später** refactoren kann.

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block3.txt

