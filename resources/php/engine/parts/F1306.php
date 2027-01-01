<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1306 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$t0 = __loadI64($l0 + 1168);
$l4 = $t0;
$t1 = F74::run(($l0 + 1160) & 0xFFFFFFFF, 2, 885984611);
__storeI3216($t1, $l1);
$t2 = F74::run(($l0 + 1184) & 0xFFFFFFFF, 2, 885984611);
__storeI3216($t2, $l2);
do {
$t3 = ((($l3 + 4294840320) & 0xFFFFFFFF) > 2815);
if ($t3) { break 1; }
__storeI328($l0 + 1608, 1);
} while (false);
$t4 = F74::run(($l0 + 1208) & 0xFFFFFFFF, 4, 885984611);
__storeI32($t4, $l3);
$t5 = F74::run(($l0 + 1352) & 0xFFFFFFFF, 1, 885984611);
__storeI328($t5, 0);
return ($l4 & 0xFFFFFFFF);
}
}
