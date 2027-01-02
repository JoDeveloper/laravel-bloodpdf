<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2264 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l6 = 0.0;
$l7 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if ((((namespace\__loadI328U($l3 + 3)) === 0))) { goto B6; }
$l6 = (namespace\__loadF64($l1 + 16));
if ((($l6 <= (0.0)))) { goto B6; }
$l7 = (namespace\__loadF64($l1 + 24));
if ((($l7 <= (0.0)))) { goto B6; }
if (((((int)(($l4 <= (0.25)))) === 0))) { goto B18; }
$t7 = namespace\__loadI32($l3);
F1629::run($l0, $l1, $l2, $t7);
goto B6;
B18:
F1626::run($l5, $l2, $l6, $l7);
$t8 = namespace\__loadI32($l3);
F1866::run($l0, $l1, $l5, $t8, $l4);
B6:
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
}
}
