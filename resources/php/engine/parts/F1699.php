<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1699 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = (($l4 & 1) === 0);
if ($t0) { break 1; }
F824::run(($l5 + 48) & 0xFFFFFFFF, $l1, $l3);
$t1 = __loadI64($l5 + 48);
$l6 = $t1;
break 2;
} while (false);
F825::run(($l5 + 64) & 0xFFFFFFFF, $l1, $l3);
$t2 = __loadI64($l5 + 64);
$l6 = $t2;
} while (false);
$l4 = 0;
do {
$t3 = (($l6 & 255) !== 1);
if ($t3) { break 1; }
do {
$l6 = __shru64($l6, 32);
$t4 = __loadI64($l1 + 264);
$t5 = __ltu64($l6, $t4);
if ($t5) { break 1; }
F48::run(1871516466, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = __loadI32($l1 + 256);
$l7 = ($t6 + (__mul32((($l6 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
$t7 = __loadI328U($l7 + 3086);
$t8 = ($t7 !== 1);
if ($t8) { break 1; }
$t9 = __loadI328U($l7 + 3035);
$t10 = ($t9 === 20);
if ($t10) { break 1; }
$t11 = __loadI328U($l7 + 3036);
$t12 = (($t11 & 6) === 2);
if ($t12) { break 1; }
$l4 = ($l0 + 8) & 0xFFFFFFFF;
$t13 = __loadI32($l7 + 2144);
$t14 = __loadI64($l7 + 2152);
$l6 = $t14;
F823::run(($l5 + 24) & 0xFFFFFFFF, $l1, $l7, (($l6 === 0)) ? 1298624 : $t13, $l6, $l3);
$t15 = __loadI64($l5 + 40);
$l6 = $t15;
__storeI64($l5 + 120, $l6);
$t16 = __loadI64($l5 + 32);
__storeI64($l5 + 112, $t16);
$t17 = __loadI64($l5 + 24);
__storeI64($l5 + 104, $t17);
$t18 = __loadI328U($l7 + 3055);
F1178::run($l5, ($l5 + 104) & 0xFFFFFFFF, $t18);
$t19 = __loadI64($l5 + 16);
$l8 = $t19;
__storeI64($l5 + 96, $l8);
$t20 = __loadI64($l5 + 8);
__storeI64($l5 + 88, $t20);
$t21 = __loadI64($l5);
__storeI64($l5 + 80, $t21);
do {
$t22 = ($l6 < 1);
if ($t22) { break 1; }
F64::run(($l5 + 104) & 0xFFFFFFFF);
} while (false);
F1581::run($l4, $l2, $l7, ($l5 + 80) & 0xFFFFFFFF);
$l4 = 1;
$t23 = ($l8 < 1);
if ($t23) { break 1; }
F64::run(($l5 + 80) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l5 + 128) & 0xFFFFFFFF;
}
}
