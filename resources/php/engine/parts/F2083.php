<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2083 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l0 + 3328);
$l3 = $t0;
$t1 = __loadI32($l0 + 3320);
$l4 = ((((((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + $t1) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$t2 = __loadI64($l0 + 1432);
$l5 = $t2;
$t3 = __loadI64($l0 + 1424);
$l6 = $t3;
$t4 = __loadI32($l0 + 1416);
$l7 = $t4;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = !__ltu64($l1, $l3);
if ($t5) { break 2; }
$t6 = __loadI32($l4);
$l8 = $t6;
$t7 = !__ltu64($l8, $l6);
if ($t7) { break 3; }
$t8 = __loadI32((($l4 + 4) & 0xFFFFFFFF));
$l9 = $t8;
do {
$t9 = ($l5 !== 0);
if ($t9) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l6);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l7);
F528::run(($l2 + 8) & 0xFFFFFFFF, $l6, $l6, 4192556905);
$t10 = __loadI32($l2 + 8);
$l7 = $t10;
$t11 = __loadI64($l2 + 16);
$l6 = $t11;
$t12 = __loadI64($l2 + 24);
$l5 = $t12;
__storeI64($l0 + 1432, $l5);
__storeI64($l0 + 1424, $l6);
__storeI32($l0 + 1420, 0);
__storeI32($l0 + 1416, $l7);
} while (false);
__storeI32((($l7 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l9);
$l3 = __add64($l3, -1);
__storeI64($l0 + 3328, $l3);
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(2096278452, 17);
throw new \RuntimeException('wasm trap: unreachable');
}
}
