<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F8 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
__storeI32($l0, $l1 | 2);
$l2 = ($l1 + $l0) & 0xFFFFFFFF;
__storeI32((($l2 + 4294967292) & 0xFFFFFFFF), $l1);
do {
$t0 = __loadI32(0 + 1292420);
$t1 = ($l2 !== $t0);
if ($t1) { break 1; }
__storeI32(0 + 1292424, $l0);
__storeI32($l0 + 4, 0);
return;
} while (false);
$t2 = F5::run($l1);
$l3 = $t2;
$l4 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$t3 = __loadI32($l4 + 1292428);
$l1 = $t3;
__storeI32($l0 + 8, $l1);
__storeI32($l0 + 4, 0);
__storeI32($l4 + 1292428, $l0);
do {
do {
$t4 = ($l1 === 0);
if ($t4) { break 1; }
__storeI32($l1 + 4, $l0);
break 2;
} while (false);
$t5 = __loadI32(0 + 1294128);
$l0 = $l3 >> (4 & 31);
__storeI32(0 + 1294128, $t5 | ((1 << ($l0 & 31)) & 0xFFFFFFFF));
$l0 = ($l0 << (2 & 31)) & 0xFFFFFFFF;
$t6 = __loadI32($l0 + 1294028);
__storeI32($l0 + 1294028, $t6 | ((1 << (($l3 & 15) & 31)) & 0xFFFFFFFF));
} while (false);
$t7 = __loadI32($l2);
__storeI32($l2, $t7 & 4294967293);
}
}
