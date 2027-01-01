<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2622 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = namespace\__loadI64($l3);
$l5 = (F2614::run($l1, $l2, $t0));
namespace\__storeI64($l4 + 8, 0);
$l6 = ($l0 + 8) & 0xFFFFFFFF;
$l7 = (F2621::run($l1, $l2, $l5, ($l4 + 8) & 0xFFFFFFFF));
if ((($l7 === 0))) { goto B12; }
namespace\__storeI64($l3, $l7);
namespace\__storeI64($l6, (namespace\__loadI64($l4 + 8)));
$l1 = 0;
goto B11;
B12:
F2682::run($l6, $l1, $l2, $l3, $l5, 1267296);
$l1 = 1;
B11:
namespace\__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
}
}
