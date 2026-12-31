<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$t0 = __loadI32($l0 + 16);
$l2 = $t0;
do {
$t1 = __loadI32($l0 + 20);
$l0 = $t1;
$t2 = ($l0 === 0);
if ($t2) { break 1; }
__storeI32($l0 + 16, $l2);
} while (false);
do {
do {
$t3 = ($l2 === 0);
if ($t3) { break 1; }
__storeI32($l2 + 20, $l0);
break 2;
} while (false);
$l2 = __clz32($l1);
$l2 = ((((($l1 >> (((30 - $l2) & 0xFFFFFFFF) & 31)) & 1) - (($l2 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 52) & 0xFFFFFFFF;
__storeI32((((($l2 << (2 & 31)) & 0xFFFFFFFF) + 432844) & 0xFFFFFFFF), $l0);
$t4 = $l0;
if ($t4) { break 1; }
$t5 = __loadI64(0 + 433064);
__storeI64(0 + 433064, $t5 & (__rotl64(-2, $l2)));
return;
} while (false);
}
}
