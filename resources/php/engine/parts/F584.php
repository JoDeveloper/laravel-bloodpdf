<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F584 {
public static function run($l0, $l1, $l2) {
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l3 = (namespace\__loadI328U($l1 + 12));
if ((($l3 === 1))) { goto B4; }
$l4 = (namespace\__loadI328U($l2 + 12));
if ((($l4 === 1))) { goto B9; }
$l5 = (namespace\__loadF64($l1));
if ((($l5 <= (0.0)))) { goto B9; }
if ((($l3 === 0))) { goto B9; }
$l6 = (namespace\__loadF64($l2));
if ((($l6 <= (0.0)))) { goto B4; }
if ((($l4 === 0))) { goto B4; }
if (((F1806::run($l1, $l2)) & 1)) { goto B4; }
$t12 = F1809::run($l6, $l4);
$t13 = F1809::run($l5, $l3);
$l1 = ((($t12 >= 0x80000000 ? $t12 - 0x100000000 : $t12) > ($t13 >= 0x80000000 ? $t13 - 0x100000000 : $t13))) ? $l2 : $l1;
goto B4;
B9:
$l1 = $l2;
B4:
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l1)));
}
}
