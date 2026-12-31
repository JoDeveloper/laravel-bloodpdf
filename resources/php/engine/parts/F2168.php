<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2168 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l6 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F2103::run($l6, $l1, $l2, $l3, $l4, 4);
do {
$t0 = __loadI64($l6 + 8);
$l3 = $t0;
$t1 = __ltu64($l3, 4);
if ($t1) { break 1; }
$t2 = __ltu64((__add64($l3, -4)), $l4);
if ($t2) { break 1; }
$t3 = __loadI32($l6);
$l1 = $t3;
do {
$t4 = __loadI64($l6 + 16);
$l2 = $t4;
$t5 = ($l2 !== 0);
if ($t5) { break 1; }
__storeI64($l6 + 24, 0);
__storeI64($l6 + 40, 0);
__storeI64($l6 + 32, $l3);
__storeI32($l6 + 24, $l1);
F1638::run(($l6 + 24) & 0xFFFFFFFF, $l3, $l3, 4022078485);
$t6 = __loadI64($l6 + 40);
$l2 = $t6;
$t7 = __loadI64($l6 + 32);
$l3 = $t7;
$t8 = __loadI32($l6 + 24);
$l1 = $t8;
} while (false);
__storeI32((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
__storeI64($l0 + 16, $l2);
__storeI64($l0 + 8, $l3);
__storeI32($l0, $l1);
$__bloodpdfEngineG0 = ($l6 + 48) & 0xFFFFFFFF;
return;
} while (false);
F41::run(2011039242, 6);
throw new \RuntimeException('wasm trap: unreachable');
}
}
