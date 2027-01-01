<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1432 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l8 = 0;
$l9 = 0.0;
if (($addr = $l6 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l8 === 0))) { goto B3; }
F1119::run($l3, $l2);
if ((($l8 === 255))) { goto B11; }
$l9 = namespace\__fdiv(((float)$l8), (255.0));
$l3 = (F896::run($l0, $l1, $l9, $l9));
namespace\f98($l2, 1092143, 2);
F1426::run($l2, $l3);
F1442::run($l2, $l6);
goto B10;
B11:
F1471::run($l3, $l2, $l6);
B10:
F1420::run($l2, $l4, $l5, $l7, (($l8 > 63)) ? 4 : 1);
namespace\f98($l2, 1094205, 2);
if ((($l8 === 255))) { goto B3; }
namespace\f98($l2, 1094861, 2);
B3:
}
}
