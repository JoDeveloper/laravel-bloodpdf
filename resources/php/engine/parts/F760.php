<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F760 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = __loadI32($l0 + 6848);
$t1 = __loadF64($l0 + 6784);
$t2 = F702::run($l0, $l1, $l2, $l3, $l4, $l5, $t0, $t1, $l6);
$l4 = $t2;
$t3 = __loadF64($l0 + 6784);
$t4 = (((int)(($l4 > $t3))) === 0);
if ($t4) { break 1; }
__storeI328($l0 + 6894, 0);
} while (false);
__storeF64($l0 + 6784, $l4);
}
}
