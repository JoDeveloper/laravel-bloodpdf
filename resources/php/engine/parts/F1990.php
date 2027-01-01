<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1990 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l1 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
do {
$t0 = __loadI328U($l0 + 3671);
$t1 = ($t0 === 1);
if ($t1) { break 1; }
__storeI328($l0 + 3671, 1);
$l2 = ($l0 + 2560) & 0xFFFFFFFF;
$l3 = ($l0 + 1472) & 0xFFFFFFFF;
$l4 = ($l1 + 64) & 0xFFFFFFFF;
$t2 = __loadI64($l0 + 1624);
$l5 = $t2;
$l6 = 0;
$l7 = 0;
$l8 = 26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l5 === $l6);
if ($t3) { break 2; }
$t4 = __loadI64($l0 + 1624);
$t5 = !__ltu64($l6, $t4);
if ($t5) { break 3; }
do {
$t6 = __loadI32($l0 + 1616);
$t7 = __loadI328U((($t6 + $l8) & 0xFFFFFFFF));
$t8 = ($t7 !== 1);
if ($t8) { break 1; }
F672::run(($l1 + 56) & 0xFFFFFFFF, $l3, $l7, 1234936);
$t9 = __loadI328U($l1 + 56);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = __loadI64($l4 + 16);
__storeI64($l1 + 104, $t11);
$t12 = __loadI64($l4 + 8);
__storeI64($l1 + 96, $t12);
$t13 = __loadI64($l4);
__storeI64($l1 + 88, $t13);
F65::run(($l1 + 8) & 0xFFFFFFFF, ($l1 + 88) & 0xFFFFFFFF);
$t14 = __loadI64($l1 + 24);
$l9 = $t14;
$t15 = __loadI64($l1 + 16);
$l10 = $t15;
$t16 = __loadI32($l1 + 12);
$l11 = $t16;
$t17 = __loadI32($l1 + 8);
$l12 = $t17;
do {
$t18 = __loadI64($l1 + 104);
$t19 = ($t18 < 1);
if ($t19) { break 1; }
F64::run(($l1 + 88) & 0xFFFFFFFF);
} while (false);
__storeI32($l1 + 36, $l11);
__storeI32($l1 + 32, $l12);
__storeI64($l1 + 48, $l9);
__storeI64($l1 + 40, $l10);
do {
do {
$t20 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $l10) === 0);
if ($t20) { break 1; }
$t21 = F741::run($l2, ($l1 + 32) & 0xFFFFFFFF);
$t22 = $t21 & 1;
if ($t22) { break 2; }
F384::run($l2, $l12, $l11, $l10, $l9, $l7);
break 3;
} while (false);
$t23 = ($l9 < 1);
if ($t23) { break 2; }
F64::run(($l1 + 32) & 0xFFFFFFFF);
break 2;
} while (false);
$t24 = ($l9 < 1);
if ($t24) { break 1; }
F64::run(($l1 + 32) & 0xFFFFFFFF);
} while (false);
$l6 = __add64($l6, 1);
$l8 = ($l8 + 28) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l1 + 112) & 0xFFFFFFFF;
return;
} while (false);
F48::run(565689463, 23);
throw new \RuntimeException('wasm trap: unreachable');
}
}
