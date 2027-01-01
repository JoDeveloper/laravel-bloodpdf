<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1695 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 3248) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l1 + 1472) & 0xFFFFFFFF;
F485::run(($l4 + 56) & 0xFFFFFFFF, $l5, $l3);
do {
do {
do {
do {
$t0 = __loadI64($l4 + 56);
$l6 = $t0;
$t1 = (($l6 & 255) !== 1);
if ($t1) { break 1; }
$l7 = 0;
do {
$t2 = __loadI64($l1 + 1424);
$l6 = __shru64($l6, 32);
$t3 = !__ltu64($l6, $t2);
if ($t3) { break 1; }
$t4 = __loadI32($l1 + 1416);
$t5 = __loadI32((($t4 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t5;
} while (false);
$t6 = __loadI64($l1 + 264);
$t7 = __ltu64($l7, $t6);
if ($t7) { break 2; }
F48::run(1931978698, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = __loadI64($l1 + 264);
$t9 = ($t8 === 0);
if ($t9) { break 2; }
$t10 = __loadI32($l1 + 256);
$l1 = $t10;
break 3;
} while (false);
$t11 = __loadI32($l1 + 256);
$l1 = ($t11 + (__mul32($l7, 3128))) & 0xFFFFFFFF;
break 2;
} while (false);
F48::run(1931978698, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 120) & 0xFFFFFFFF, $l1, 3128);
F135::run(($l4 + 120) & 0xFFFFFFFF);
F474::run(($l4 + 32) & 0xFFFFFFFF, $l5, $l3);
$t12 = __loadI64($l4 + 48);
$l6 = $t12;
__storeI64($l4 + 112, $l6);
$t13 = __loadI64($l4 + 40);
__storeI64($l4 + 104, $t13);
$t14 = __loadI64($l4 + 32);
__storeI64($l4 + 96, $t14);
$t15 = __loadI328U($l4 + 3175);
F1448::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF, $t15);
$t16 = __loadI64($l4 + 24);
$l8 = $t16;
__storeI64($l4 + 88, $l8);
$t17 = __loadI64($l4 + 16);
__storeI64($l4 + 80, $t17);
$t18 = __loadI64($l4 + 8);
__storeI64($l4 + 72, $t18);
do {
$t19 = ($l6 < 1);
if ($t19) { break 1; }
F64::run(($l4 + 96) & 0xFFFFFFFF);
} while (false);
F1501::run($l0, $l2, ($l4 + 72) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF);
do {
$t20 = ($l8 < 1);
if ($t20) { break 1; }
F64::run(($l4 + 72) & 0xFFFFFFFF);
} while (false);
F805::run(($l4 + 120) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l4 + 3248) & 0xFFFFFFFF;
}
}
