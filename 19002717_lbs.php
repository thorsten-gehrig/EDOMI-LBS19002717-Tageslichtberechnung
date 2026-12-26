###[DEF]###
[name		=Tageslichtberechnung HCL Sonnenaufgang V1.1]

[e#1		=Trigger (Uhrzeit / Takt)	]
[e#2		=Stopp &ne;0 #init=0]
[e#3		=Manuelle Farbwahl	]
[e#4		=min Kelvin (Skala 0)	#init=2700]
[e#5		=max Kelvin (Skala 255)	#init=6000]
[e#6		=Stuetzpunkt 1 Zeit (SA/SU/HH:MM)	#init=SA-60]
[e#7		=Stuetzpunkt 1 Kelvin	#init=2200]
[e#8		=Stuetzpunkt 2 Zeit (SA/SU/HH:MM)	#init=SA]
[e#9		=Stuetzpunkt 2 Kelvin	#init=2800]
[e#10		=Stuetzpunkt 3 Zeit (SA/SU/HH:MM)	#init=SA+90]
[e#11		=Stuetzpunkt 3 Kelvin	#init=5500]
[e#12		=Stuetzpunkt 4 Zeit (SA/SU/HH:MM)	#init=SU-90]
[e#13		=Stuetzpunkt 4 Kelvin	#init=4800]
[e#14		=Stuetzpunkt 5 Zeit (SA/SU/HH:MM)	#init=SU]
[e#15		=Stuetzpunkt 5 Kelvin	#init=3200]
[e#16		=Stuetzpunkt 6 Zeit (SA/SU/HH:MM)	#init=SU+90]
[e#17		=Stuetzpunkt 6 Kelvin	#init=2200]
[e#18		=Breitengrad (lat)	#init=49.983]
[e#19		=Laengengrad (lon)	#init=9.067]

[a#1		=	Farbtemperatur			]
[a#2		=	0-100% (0-255)			]
[a#3		=	100-0% (255-0)			]
[a#4		=	Mired 153-555			]
[a#5		=	LBS Gesperrt			]

[v#1		=0						]

###[/DEF]###

###[HELP]###
Dieser Baustein berechnet die Farbtemperatur (Kelvin) anhand von 6 frei definierbaren Stuetzpunkten im Tagesverlauf mittels weicher Kosinus-Interpolation (S-Kurve zwischen den Punkten).

Die Zeit-Stuetzpunkte koennen absolut (HH:MM oder Dezimalstunde) oder relativ zum tatsaechlichen Sonnenaufgang/Sonnenuntergang des Tages angegeben werden:
- SA / SR = Sonnenaufgang
- SU / SS = Sonnenuntergang
- N / NOON / MITTAG = Solarer Mittag (Mitte zwischen Sonnenaufgang und Sonnenuntergang)
- Optional mit Versatz in Minuten oder HH:MM: z.B. SA-60, SA+90, SU-90, SU+90, N
- Absolute Zeiten wie 06:30 oder 6.5 bleiben weiterhin moeglich und koennen mit relativen Angaben gemischt werden.

E1 = Trigger (beliebiges Telegramm, z.B. System-Uhrzeit Minute oder zyklischer Timer, startet die Berechnung zur aktuellen Serverzeit)
E2 = Alle Telegramme <> 0 stoppen die Berechnung in LBS (Baustein wird auch bei Manueller Farbwahl automatisch gestoppt)
E3 = Manuelle Farbwahl (Jedes Telegramm auf E3 stoppt die Berechnung in LBS und wird gerundet auf A1 ausgegeben. Zum Fortsetzen E2 = 0 senden)
E4 = Untere Kelvin-Grenze fuer die 0-255 Skalierung auf A2/A3 (entspricht 0 bzw. 255)
E5 = Obere Kelvin-Grenze fuer die 0-255 Skalierung auf A2/A3 (entspricht 255 bzw. 0)
E6 / E7   = Stuetzpunkt 1: Zeit und Ziel-Kelvin (Standard: SA-60 / 2200 K)
E8 / E9   = Stuetzpunkt 2: Zeit und Ziel-Kelvin (Standard: SA / 2800 K)
E10 / E11 = Stuetzpunkt 3: Zeit und Ziel-Kelvin (Standard: SA+90 / 5500 K)
E12 / E13 = Stuetzpunkt 4: Zeit und Ziel-Kelvin (Standard: SU-90 / 4800 K)
E14 / E15 = Stuetzpunkt 5: Zeit und Ziel-Kelvin (Standard: SU / 3200 K)
E16 / E17 = Stuetzpunkt 6: Zeit und Ziel-Kelvin (Standard: SU+90 / 2200 K)
E18 = Breitengrad (Standard 49.983 fuer Mainaschaff)
E19 = Laengengrad (Standard 9.067 fuer Mainaschaff)

Sonnenaufgang und Sonnenuntergang werden bei jedem Trigger mit PHP date_sun_info() fuer das aktuelle Datum und die Koordinaten E18/E19 berechnet. Dadurch passt sich die Kurve automatisch an Sommer/Winter und die tatsaechliche Tageslaenge an.

Hinweise zu den Stuetzpunkten:
- Die Stuetzpunkte koennen in beliebiger Reihenfolge eingetragen werden, der Baustein sortiert sie automatisch chronologisch.
- Bleibt ein Zeit-Eingang leer, wird dieser Stuetzpunkt ignoriert (es koennen also auch weniger als 6 Punkte genutzt werden).
- Ueber Mitternacht wird zirkulaer interpoliert (letzter Punkt des Vortags zum ersten Punkt des Folgetags).
- Vor dem ersten und nach dem letzten Stuetzpunkt wird weich ueber den Tageswechsel interpoliert; bei gleichen Nachtwerten bleibt der Wert konstant.

A1 = Berechnete bzw. manuell vorgegebene Farbtemperatur in Kelvin (ganzzahlig)
A2 = Wert 0-255 zwischen E4 (0) und E5 (255)
A3 = Umgekehrt zu A2: 255-0 zwischen E4 (255) und E5 (0)
A4 = Mired-Wert zu A1 (Mired = 1.000.000 / Kelvin), begrenzt auf 153-555
A5 = LBS Gesperrt (0 = Berechnung aktiv, 1 = gesperrt)

Changelog:
==========
v0.1 - v0.9: Siehe Originalbaustein (Sonnenstands-Interpolation)
v1.0: Umbau auf zeitbasierte Stuetzpunkt-Interpolation (5 Punkte mit HH:MM Eingabe und weicher Kosinus-Ueberblendung)
v1.1: 6 Stuetzpunkte, relative Zeitangaben zu Sonnenaufgang/Sonnenuntergang (SA/SU/N mit Versatz), Koordinaten E18/E19, zirkulaere Interpolation ueber Mitternacht
###[/HELP]###


###[LBS]###
<?
function LB_LBSID($id) {
	if ($E=logic_getInputs($id)) {

		// Hilfsfunktion: Wandelt "HH:MM" oder Dezimalzahl in Dezimalstunden um
		$parseTime = function($val, $srH, $suH) {
			$val = trim((string)$val);
			if ($val === '') {
				return null;
			}

			// Relative Zeitangabe: SA/SR, SU/SS, N/NOON/MITTAG mit optionalem Versatz in Minuten oder HH:MM
			if (preg_match('/^(SA|SR|SU|SS|N|NOON|MITTAG)(?:\s*([+-])\s*(\d+(?:[.,]\d+)?(?::\d{1,2})?))?$/i', $val, $m)) {
				$ref = strtoupper($m[1]);
				if ($ref === 'SA' || $ref === 'SR') {
					$base = $srH;
				} elseif ($ref === 'SU' || $ref === 'SS') {
					$base = $suH;
				} else {
					$base = ($srH + $suH) / 2;
				}
				if ($base === null) {
					return null;
				}
				$offset = 0;
				if (isset($m[3]) && $m[3] !== '') {
					$offStr = $m[3];
					if (strpos($offStr, ':') !== false) {
						$parts = explode(':', $offStr, 2);
						$offset = ((int)$parts[0]) * 60 + ((int)$parts[1]);
					} else {
						$offset = (float)str_replace(',', '.', $offStr);
					}
					if (isset($m[2]) && $m[2] === '-') {
						$offset = -$offset;
					}
				}
				return $base + ($offset / 60);
			}

			// Absolute Uhrzeit HH:MM oder Dezimalstunde
			if (strpos($val, ':') !== false) {
				$parts = explode(':', $val);
				$h = (int)$parts[0];
				$m = isset($parts[1]) ? (int)$parts[1] : 0;
				$s = isset($parts[2]) ? (int)$parts[2] : 0;
				return $h + ($m / 60) + ($s / 3600);
			}
			if (is_numeric($val)) {
				return (float)$val;
			}
			return null;
		};

		// E2: Stopp / Sperren
		if ($E[2]['refresh'] == 1) {
			if ($E[2]['value'] == 0) {
				logic_setVar($id, 1, 0);
			} else {
				logic_setVar($id, 1, 1);
			}
		}

		$Ausgabe = null;

		// E3: Manuelle Farbwahl
		if ($E[3]['refresh'] == 1) {
			logic_setVar($id, 1, 1);
			$Ausgabe = $E[3]['value'];
		}

		// Berechnung nur ausfuehren, wenn nicht gesperrt (v#1 == 0)
		if (logic_getVar($id, 1) == 0) {

			// Koordinaten fuer Sonnenaufgang/Sonnenuntergang
			$lat = (isset($E[18]['value']) && is_numeric($E[18]['value'])) ? (float)$E[18]['value'] : 49.983;
			$lon = (isset($E[19]['value']) && is_numeric($E[19]['value'])) ? (float)$E[19]['value'] : 9.067;

			$now = time();
			$srH = 6.5;   // Fallback, falls date_sun_info nicht verfuegbar ist
			$suH = 20.0;

			$dayTs = strtotime(date('Y-m-d', $now) . ' 12:00:00');
			if ($dayTs !== false) {
				$sunInfo = @date_sun_info($dayTs, $lat, $lon);
				if (is_array($sunInfo) && isset($sunInfo['sunrise'], $sunInfo['sunset']) && is_numeric($sunInfo['sunrise']) && is_numeric($sunInfo['sunset'])) {
					$srH = ((int)date('G', $sunInfo['sunrise'])) + ((int)date('i', $sunInfo['sunrise']) / 60) + ((int)date('s', $sunInfo['sunrise']) / 3600);
					$suH = ((int)date('G', $sunInfo['sunset']))  + ((int)date('i', $sunInfo['sunset'])  / 60) + ((int)date('s', $sunInfo['sunset'])  / 3600);
				}
			}

			// Stuetzpunkte aus E6..E17 einsammeln
			$punkte = array();
			$paare = array(
				array(6, 7),
				array(8, 9),
				array(10, 11),
				array(12, 13),
				array(14, 15),
				array(16, 17)
			);

			foreach ($paare as $p) {
				$t = $parseTime($E[$p[0]]['value'], $srH, $suH);
				$k = $E[$p[1]]['value'];
				if ($t !== null && is_numeric($k)) {
					$punkte[] = array('t' => (float)$t, 'k' => (float)$k);
				}
			}

			if (count($punkte) > 0) {
				// Chronologisch nach Zeit sortieren
				usort($punkte, function($a, $b) {
					return ($a['t'] <=> $b['t']);
				});

				$anzahl = count($punkte);
				$t_now = (int)date('G') + ((int)date('i') / 60) + ((int)date('s') / 3600);

				if ($anzahl == 1) {
					$Berechnung1 = $punkte[0]['k'];
				} else {
					$tFirst = $punkte[0]['t'];
					$tLast  = $punkte[$anzahl - 1]['t'];

					if ($t_now < $tFirst) {
						// Vor dem ersten Punkt: vom letzten Punkt des Vortags interpolieren
						$t1 = $tLast - 24;
						$k1 = $punkte[$anzahl - 1]['k'];
						$t2 = $tFirst;
						$k2 = $punkte[0]['k'];
					} elseif ($t_now > $tLast) {
						// Nach dem letzten Punkt: zum ersten Punkt des Folgetags interpolieren
						$t1 = $tLast;
						$k1 = $punkte[$anzahl - 1]['k'];
						$t2 = $tFirst + 24;
						$k2 = $punkte[0]['k'];
					} else {
						$t1 = $tFirst;
						$k1 = $punkte[0]['k'];
						$t2 = $tLast;
						$k2 = $punkte[$anzahl - 1]['k'];
						for ($i = 0; $i < $anzahl - 1; $i++) {
							if ($t_now >= $punkte[$i]['t'] && $t_now <= $punkte[$i + 1]['t']) {
								$t1 = $punkte[$i]['t'];
								$k1 = $punkte[$i]['k'];
								$t2 = $punkte[$i + 1]['t'];
								$k2 = $punkte[$i + 1]['k'];
								break;
							}
						}
					}

					if ($t2 == $t1) {
						$Berechnung1 = $k2;
					} else {
						$progress = ($t_now - $t1) / ($t2 - $t1);
						if ($progress < 0) { $progress = 0; }
						if ($progress > 1) { $progress = 1; }

						// Weiche Kosinus-Ueberblendung (verhindert harte Knicke)
						$factor = (1 - cos(M_PI * $progress)) / 2;
						$Berechnung1 = $k1 + ($k2 - $k1) * $factor;
					}
				}

				if ($Berechnung1 < 1) {
					$Berechnung1 = 1;
				}

				$Ausgabe = $Berechnung1;
			}
		}

		if ($Ausgabe !== null) {

			// A1: Farbtemperatur, ganzzahlig
			if (is_numeric($Ausgabe)) {
				$Ausgabe = round($Ausgabe);
			}
			logic_setOutput($id, 1, $Ausgabe);

			// A2 / A3: 0-255 bzw. 255-0 zwischen E4 (0) und E5 (255)
			$pMin = (float)$E[4]['value'];
			$pMax = (float)$E[5]['value'];
			$pBereich = $pMax - $pMin;

			if ($pBereich == 0) {
				$wert255 = 0;
			} else {
				$wert255 = ($Ausgabe - $pMin) / $pBereich * 255;
			}

			if ($wert255 < 0)   { $wert255 = 0; }
			if ($wert255 > 255) { $wert255 = 255; }

			$wert255 = round($wert255);

			logic_setOutput($id, 2, $wert255);       // 0-255
			logic_setOutput($id, 3, 255 - $wert255); // 255-0

			// A4: Mired = 1.000.000 / Kelvin, begrenzt auf 153..555
			if (!is_numeric($Ausgabe) || $Ausgabe <= 0) {
				$mired = 555;
			} else {
				$mired = 1000000 / $Ausgabe;
			}

			if ($mired < 153) { $mired = 153; }
			if ($mired > 555) { $mired = 555; }

			$mired = round($mired);

			logic_setOutput($id, 4, $mired);         // Mired 153-555
		}

		logic_setOutput($id, 5, logic_getVar($id, 1));
	}
}
?>
###[/LBS]###


###[EXEC]###
<?

?>
###[/EXEC]###
