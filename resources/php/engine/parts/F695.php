<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F695 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l3 = 0.0;
do {
do {
$t0 = __loadF64($l1 + 864);
$l2 = $t0;
$t1 = (((int)(($l2 <= (0.0)))) === 0);
if ($t1) { break 1; }
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
$l3 = -1.0;
$l2 = -1.0;
break 2;
} while (false);
__storeI64($l0 + 8, -4481700220488384512);
$t2 = __loadF64($l1 + 808);
$l3 = $t2;
__storeF64($l0, $l3 + (__fdiv(($l3 - $l3), $l2)));
$t3 = __loadF64($l1 + 840);
$l3 = __fdiv((($l3 + $t3) - $l3), $l2);
$l2 = 2000000000.0;
} while (false);
__storeF64($l0 + 24, $l2);
__storeF64($l0 + 16, $l3);
}
}
