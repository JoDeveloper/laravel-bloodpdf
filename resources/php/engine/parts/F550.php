<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F550 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = __loadI32($l0 + 5168);
$t1 = __loadF64($l0 + 5112);
$t2 = F841::run($l0, $l1, $l2, $l3, $l4, $l5, $t0, $t1);
$l4 = $t2;
$t3 = __loadF64($l0 + 5112);
$t4 = (((int)(($l4 > $t3))) === 0);
if ($t4) { break 1; }
__storeI328($l0 + 5205, 0);
} while (false);
__storeF64($l0 + 5112, $l4);
}
}
