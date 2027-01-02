<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F808 {
public static function run($l0, $l1, $l2) {
$t0 = namespace\__loadF64($l1 + 8);
$t1 = namespace\__loadI328U($l1 + 40);
$l3 = $l2 & $t1;
$l4 = $l3 & 1;
$l5 = ($l4) ? $t0 : (0.0);
$l6 = (namespace\__loadF64($l1));
$l7 = ($l4) ? $l6 : (0.0);
$l8 = (namespace\__loadI32($l1 + 32));
$l4 = ($l4) ? $l8 : 0;
if (((($l2 & 255) < 2))) { goto B13; }
if (((((namespace\__loadI328U($l1 + 41)) & 1) === 0))) { goto B13; }
$l4 = (namespace\__loadI32($l1 + 36));
if (($l3 & ((int)(($l4 <= $l8))))) { goto B20; }
$l7 = (namespace\__loadF64($l1 + 16));
goto B19;
B20:
$l7 = (namespace\__loadF64($l1 + 16));
$l7 = (($l4 === $l8)) ? ((($l7 > $l6)) ? $l7 : $l6) : $l6;
$l4 = $l8;
B19:
$l2 = 1;
$l6 = (namespace\__loadF64($l1 + 24));
$l5 = ($l3 & 1) ? ((($l6 > $l5)) ? $l6 : $l5) : $l6;
goto B12;
B13:
$l2 = $l3;
B12:
namespace\__storeF64($l0 + 16, $l5);
namespace\__storeF64($l0 + 8, $l7);
namespace\__storeI32($l0 + 4, $l4);
namespace\__storeI328($l0, $l2 & 1);
}
}
