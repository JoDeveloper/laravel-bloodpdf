<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1507 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l8 = 0;
$l9 = 0.0;
if (($addr = $l6 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l8 === 0))) { goto B3; }
F407::run($l3, $l2);
if ((($l8 === 255))) { goto B11; }
$l9 = namespace\__fdiv(((float)$l8), (255.0));
$l3 = (F932::run($l0, $l1, $l9, $l9));
namespace\f94($l2, 1093084, 2);
F1501::run($l2, $l3);
F1517::run($l2, $l6);
goto B10;
B11:
F1545::run($l3, $l2, $l6);
B10:
F1496::run($l2, $l4, $l5, $l7, (($l8 > 63)) ? 4 : 1);
namespace\f94($l2, 1095146, 2);
if ((($l8 === 255))) { goto B3; }
namespace\f94($l2, 1095802, 2);
B3:
}
}
