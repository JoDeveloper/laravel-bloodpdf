<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2066 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 1760) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI328U($l0 + 2808);
$l5 = $t0;
__storeI328($l0 + 2808, 0);
do {
do {
$t1 = ($l5 === 0);
if ($t1) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 888) & 0xFFFFFFFF, ($l0 + 2816) & 0xFFFFFFFF, 872);
F2067::run(($l4 + 1168) & 0xFFFFFFFF, ($l4 + 888) & 0xFFFFFFFF, ($l0 + 4320) & 0xFFFFFFFF, ($l0 + 4256) & 0xFFFFFFFF, $l1, $l2, $l3);
F1078::run(($l4 + 888) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l4 + 16) & 0xFFFFFFFF, ($l4 + 888) & 0xFFFFFFFF, 872);
do {
$t2 = __loadI328U($l0 + 2808);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
F431::run(($l0 + 2808) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 2808, 1);
__copy($__bloodpdfEngineM, ($l0 + 2809) & 0xFFFFFFFF, ($l4 + 9) & 0xFFFFFFFF, 879);
break 2;
} while (false);
F2067::run(($l0 + 3968) & 0xFFFFFFFF, ($l0 + 3688) & 0xFFFFFFFF, ($l0 + 4320) & 0xFFFFFFFF, ($l0 + 4256) & 0xFFFFFFFF, $l1, $l2, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 1760) & 0xFFFFFFFF;
}
}
