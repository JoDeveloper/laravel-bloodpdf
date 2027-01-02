<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F112 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineG0;
$l12 = 0.0;
$l13 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
F135::run($l11, $l0, $l4, $l2, $l3);
$l12 = (namespace\__loadF64($l11 + 8));
$l13 = (namespace\__loadF64($l11));
$l0 = (namespace\__loadI328U($l1 + 60));
$t3 = ($l0 + 4294967295) & 0xFFFFFFFF;
if ($t3 === 0) { goto B14; } elseif ($t3 === 1) { goto B12; } elseif ($t3 === 2) { goto B12; } elseif ($t3 === 3) { goto B13; } else { goto B12; }
B14:
$t4 = namespace\__loadF64($l10);
$t5 = namespace\__loadF64($l10 + 16);
$l3 = ($l2 + ($l13 + $t4)) - $t5;
goto B11;
B13:
$t6 = namespace\__loadF64($l10);
$t7 = namespace\__loadF64($l10 + 8);
$t8 = namespace\__loadF64($l10 + 16);
$l3 = ((($t6 + $t7) - $l12) - $l3) - $t8;
goto B11;
B12:
$l3 = (F136::run($l0, $l1, $l2 + $l13, $l3 + $l12, (($l5 > (0.0))) ? $l5 : $l4, $l6, $l7, $l8, $l9));
B11:
$__bloodpdfEngineG0 = ($l11 + 16) & 0xFFFFFFFF;
return $l3;
}
}
