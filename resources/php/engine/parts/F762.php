<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F762 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = __loadI32($l0 + 5992);
$t1 = __loadF64($l0 + 5928);
$t2 = F704::run($l0, $l1, $l2, $l3, $l4, $l5, $t0, $t1, $l6);
$l4 = $t2;
$t3 = __loadF64($l0 + 5928);
$t4 = (((int)(($l4 > $t3))) === 0);
if ($t4) { break 1; }
__storeI328($l0 + 6038, 0);
} while (false);
__storeF64($l0 + 5928, $l4);
}
}
