<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F604 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI32($l0 + 5992, $l1);
do {
$t0 = __loadI64($l0 + 5456);
$t1 = !__ltu64($l1, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 5448);
$l1 = ($t2 + (__mul32($l1, 920))) & 0xFFFFFFFF;
$t3 = __loadI64((($l1 + 568) & 0xFFFFFFFF));
__storeI64($l3 + 8, $t3);
$t4 = __loadI64((($l1 + 576) & 0xFFFFFFFF));
__storeI64($l3 + 16, $t4);
$t5 = __loadI64((($l1 + 584) & 0xFFFFFFFF));
$l4 = $t5;
__storeI64($l3 + 24, $l4);
do {
do {
$t6 = ($l4 > 0);
if ($t6) { break 1; }
$t7 = ($l4 !== -5764607523034234880);
if ($t7) { break 2; }
} while (false);
F73::run(($l3 + 8) & 0xFFFFFFFF);
} while (false);
$l1 = ($l0 + 5496) & 0xFFFFFFFF;
do {
$t8 = __loadI64($l0 + 5512);
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F64::run($l1);
} while (false);
$t10 = __loadI64($l3 + 24);
__storeI64($l1 + 16, $t10);
$t11 = __loadI64($l3 + 16);
__storeI64($l1 + 8, $t11);
$t12 = __loadI64($l3 + 8);
__storeI64($l1, $t12);
__storeF64($l0 + 5928, $l2);
__storeI3216($l0 + 6037, 1);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1858755412, 8);
throw new \RuntimeException('wasm trap: unreachable');
}
}
