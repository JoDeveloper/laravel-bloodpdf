<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F5 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
__storeI32($l0 + 12, 0);
__storeI32($l0, $l1 | 2);
$l2 = ($l1 + $l0) & 0xFFFFFFFF;
__storeI32((($l2 + 4294967292) & 0xFFFFFFFF), $l1);
$l3 = __clz32($l1);
$l3 = ((((($l1 >> (((30 - $l3) & 0xFFFFFFFF) & 31)) & 1) - (($l3 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 52) & 0xFFFFFFFF;
$l4 = ((($l3 << (2 & 31)) & 0xFFFFFFFF) + 432844) & 0xFFFFFFFF;
$t0 = __loadI32($l4);
$l1 = $t0;
__storeI32($l0 + 20, $l1);
__storeI32($l0 + 16, 0);
__storeI32($l4, $l0);
do {
$t1 = ($l1 === 0);
if ($t1) { break 1; }
__storeI32($l1 + 16, $l0);
} while (false);
$t2 = __loadI64(0 + 433064);
__storeI64(0 + 433064, $t2 | (1 << ($l3 & 63)));
do {
$t3 = __loadI32(0 + 432836);
$t4 = ($l2 !== $t3);
if ($t4) { break 1; }
__storeI32(0 + 432840, $l0);
return;
} while (false);
$t5 = __loadI32($l2);
__storeI32($l2, ($t5 & 4294967293) | (($l0) ? 0 : 2));
}
}
