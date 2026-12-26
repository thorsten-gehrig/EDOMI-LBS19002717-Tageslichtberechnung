# EDOMI-LBS19000898 – Tageslichtberechnung HCL Sonnenaufgang/Sonnenuntergang

EDOMI Logikbaustein **19000898** – berechnet die Farbtemperatur (Kelvin) aus
**6 frei definierbaren Stützpunkten** über den Tagesverlauf, mit weicher
Kosinus-Überblendung zwischen den Punkten (Human Centric Lighting).

Die Stützpunkte können **absolut** (`06:30`, `6.5`) oder **relativ zum
tatsächlichen Sonnenaufgang/Sonnenuntergang** angegeben werden. Damit passt
sich die Kurve automatisch an Sommer/Winter und die reale Tageslänge an.

Stand: **V1.1**

## Funktionsprinzip

Der Baustein arbeitet zeitbasiert, berechnet bei jedem Trigger aber die
Sonnenaufgangs-/Sonnenuntergangszeiten für das aktuelle Datum und die
Koordinaten aus E18/E19 mit PHP `date_sun_info()`:

```
p = (t_now - t1) / (t2 - t1)
Kelvin = k1 + (k2 - k1) * (1 - cos(π * p)) / 2
```

- Relative Zeitangaben:
  - `SA` / `SR` = Sonnenaufgang
  - `SU` / `SS` = Sonnenuntergang
  - `N` / `NOON` / `MITTAG` = Solarer Mittag
  - Optional mit Versatz: `SA-60`, `SA+90`, `SU-90`, `SU+90`, `N` (Minuten oder `HH:MM`)
- Absolute Zeiten wie `06:30` oder `6.5` bleiben möglich und können gemischt werden.
- Die Stützpunkte dürfen in beliebiger Reihenfolge eingegeben werden – der
  Baustein sortiert sie automatisch chronologisch.
- Über Mitternacht wird zirkulär interpoliert (letzter Punkt des Vortags zum
  ersten Punkt des Folgetags).
- Bleibt ein Zeit-Eingang leer, wird dieser Stützpunkt ignoriert.
- Die Berechnung läuft nur, wenn der Baustein nicht gesperrt ist (V1 = 0).
- Ohne Telegramm auf E1 wird nichts neu berechnet – A1 behält den letzten Wert.
  Deshalb E1 z. B. auf den Minuten-Takt oder einen 5-Minuten-Timer legen.

## Eingänge

| Eingang | Name | Init | Beschreibung |
| ------- | ---- | ---- | ------------ |
| E1 | Trigger (Uhrzeit / Takt) | – | Beliebige Telegramme starten die Berechnung zur aktuellen Serverzeit |
| E2 | Stopp ≠ 0 | 0 | `0` = Berechnung freigeben, alles andere = sperren |
| E3 | Manuelle Farbwahl | – | Wert wird gerundet auf A1 ausgegeben und sperrt den Baustein |
| E4 | min Kelvin (Skala 0) | 2700 | Untere Grenze für die 0–255-Skalierung (A2 = 0, A3 = 255) |
| E5 | max Kelvin (Skala 255) | 6000 | Obere Grenze für die 0–255-Skalierung (A2 = 255, A3 = 0) |
| E6 | Stützpunkt 1 Zeit | `SA-60` | Standard: 60 min vor Sonnenaufgang |
| E7 | Stützpunkt 1 Kelvin | 2200 | Nachtwert |
| E8 | Stützpunkt 2 Zeit | `SA` | Sonnenaufgang |
| E9 | Stützpunkt 2 Kelvin | 2800 | Aufwachen |
| E10 | Stützpunkt 3 Zeit | `SA+90` | 90 min nach Sonnenaufgang |
| E11 | Stützpunkt 3 Kelvin | 5500 | morgens aktivierend |
| E12 | Stützpunkt 4 Zeit | `SU-90` | 90 min vor Sonnenuntergang |
| E13 | Stützpunkt 4 Kelvin | 4800 | Nachmittag/Übergang |
| E14 | Stützpunkt 5 Zeit | `SU` | Sonnenuntergang |
| E15 | Stützpunkt 5 Kelvin | 3200 | Abend |
| E16 | Stützpunkt 6 Zeit | `SU+90` | 90 min nach Sonnenuntergang |
| E17 | Stützpunkt 6 Kelvin | 2200 | Nachtwert |
| E18 | Breitengrad (lat) | 49.983 | Standort Mainaschaff |
| E19 | Längengrad (lon) | 9.067 | Standort Mainaschaff |

## Ausgänge

| Ausgang | Name | Beschreibung |
| ------- | ---- | ------------ |
| A1 | Farbtemperatur | Berechnete bzw. manuell vorgegebene Kelvin-Temperatur, ganzzahlig |
| A2 | 0-100% (0-255) | A1 skaliert zwischen E4 (0) und E5 (255) |
| A3 | 100-0% (255-0) | Umkehrung von A2: 255 bei E4, 0 bei E5 |
| A4 | Mired 153-555 | Mired-Wert zu A1 (1.000.000 / Kelvin) |
| A5 | LBS Gesperrt | 0 = Berechnung aktiv, 1 = gesperrt (durch E2 oder E3) |

### Skalierung A2 / A3

```
A2 = (A1 - E4) / (E5 - E4) * 255   → begrenzt auf 0 … 255
A3 = 255 - A2
```

- Ausgabe ganzzahlig; `A2 + A3` ergibt immer genau 255.
- Liegt A1 außerhalb von E4…E5, wird auf 0 bzw. 255 begrenzt.
- Ist `E4 = E5`, wird A2 = 0 ausgegeben (keine Division durch 0).

### Mired A4

```
A4 = 1.000.000 / A1   → begrenzt auf 153 … 555
```

- 153 Mired ≈ 6.536 K, 555 Mired ≈ 1.802 K.
- Bei ungültigem oder 0-Wert auf A1 (z. B. E3 = 0) wird 555 ausgegeben.
- Ausgabe ganzzahlig.

## Beispielkurve mit den Default-Stützpunkten

Die Uhrzeiten verschieben sich automatisch mit Sonnenaufgang/-untergang:

| Stützpunkt | Relativ | Kelvin | Hinweis |
| --- | --- | ---: | --- |
| 1 | `SA-60` | 2200 | vor Sonnenaufgang |
| 2 | `SA` | 2800 | Sonnenaufgang |
| 3 | `SA+90` | 5500 | morgens aktivierend |
| 4 | `SU-90` | 4800 | Nachmittag |
| 5 | `SU` | 3200 | Sonnenuntergang |
| 6 | `SU+90` | 2200 | Nacht |

Zwischen den Punkten wird weich per Kosinus überblendet; nach `SU+90` bis
`SA-60` bleibt der Nachtwert 2200 K konstant.

## Migration von V1.0

V1.0 nutzte feste Zeiten in E6/E8/E10/E12/E14. Nach dem Import von V1.1 in
eine bestehende EDOMI-Instanz die Zeit-Eingänge umstellen:

```
E6  = SA-60
E8  = SA
E10 = SA+90
E12 = SU-90
E14 = SU
E16 = SU+90
E18 = 49.983   (Breitengrad)
E19 = 9.067    (Längengrad)
```

Die Kelvin-Werte in E7/E9/E11/E13/E15/E17 können wie gewünscht angepasst
werden.

## Verhalten im Detail

1. **E2 (Stopp):** `0` → V1 = 0 (Berechnung läuft wieder an), alles andere → V1 = 1.
2. **E3 (manuelle Farbwahl):** setzt V1 = 1 und gibt den Wert (gerundet) auf A1 aus. Fortsetzen nur über E2 = 0.
3. **Trigger:** Die Berechnung erfolgt ausschließlich beim Eintreffen eines Telegramms – kein Telegramm, kein Update.
4. **A5** gibt in jedem Durchlauf den Sperrstatus aus.
5. **A1** wird nach unten auf 1 begrenzt; Werte über E5 sind möglich und werden auf A2/A3 auf 255 begrenzt.
6. **Sonnenzeiten:** Werden bei jedem Trigger für das aktuelle Datum neu berechnet; bei fehlenden/ungültigen Werten greift ein Fallback (06:30/20:00).

## Installation

1. Datei `19000898_lbs.php` herunterladen.
2. EDOMI → Logikbausteine → Import → Datei auswählen.
3. Baustein in eine Logikseite ziehen, Eingänge/Ausgänge verknüpfen.

## Changelog

| Version | Änderung |
| ------- | -------- |
| v0.1 | Erste Version (sonnenstandsbasiert) |
| v0.2 | Erste veröffentlichte Version |
| v0.3 | Hilfe überarbeitet |
| v0.4 | Ausgänge A2 (0%-100%) und A3 (100%-0%) ergänzt, „LBS Gesperrt“ auf A4 |
| v0.5 | A2/A3 geben 0-255 bzw. 255-0 aus |
| v0.6 | Ausgang A4 (150-500) ergänzt, „LBS Gesperrt“ auf A5 |
| v0.7 | Alle Ausgänge ganzzahlig gerundet |
| v0.8 | A1 nach oben auf E3 begrenzt, Division durch 0 bei E5 = 0 abgefangen |
| v0.9 | A4 gibt Mired (153–555) aus |
| v1.0 | Umbau auf zeitbasierte Stützpunkt-Interpolation: 5 Punkte (E6–E15), weiche Kosinus-Überblendung, Trigger über E1 |
| v1.1 | 6 Stützpunkte, relative Zeiten zu Sonnenaufgang/Sonnenuntergang (SA/SU/N mit Versatz), Koordinaten E18/E19, zirkuläre Interpolation über Mitternacht |

## Lizenz

Frei verwendbar im Rahmen der EDOMI-Community.
