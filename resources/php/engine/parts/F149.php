<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F149 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0.0;
$t0 = __loadF64($l2);
$l4 = $t0;
do {
$l1 = $l1 & 1;
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = __loadF64($l0 + 104);
$l4 = $l4 + $t2;
$t3 = __loadF64($l0 + 96);
__storeF64($l2, $l4 + $t3);
} while (false);
$t4 = F74::run($l3, 280, 1540755927);
$l2 = $t4;
__copy($__bloodpdfEngineM, $l2, $l0, 240);
__storeI64($l2 + 256, 0);
__storeI64($l2 + 248, 0);
__storeI64($l2 + 240, 0);
__storeI328($l2 + 272, $l1);
__storeF64($l2 + 264, $l4);
}
}
