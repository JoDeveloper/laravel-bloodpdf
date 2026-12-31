<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F89 {
public static function run($l0, $l1) {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t1;
$t2 = ($l4 === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l0 + 24);
$l5 = $t3;
do {
do {
do {
$t4 = __loadI64($l0 + 8);
$l6 = $t4;
$t5 = __ltu64($l6, $l4);
if ($t5) { break 1; }
$t6 = !__ltu64((__sub64($l6, $l4)), $l5);
if ($t6) { break 2; }
} while (false);
F921::run(($l2 + 32) & 0xFFFFFFFF, $l0);
$t7 = __loadI32($l2 + 32);
$t8 = __loadI64($l2 + 40);
$t9 = __loadI64($l2 + 48);
F2166::run(($l2 + 8) & 0xFFFFFFFF, $t7, $t8, $t9, $l5, $l1, $l4);
$t10 = __loadI64($l2 + 24);
$l3 = $t10;
$t11 = __loadI64($l2 + 16);
$l6 = $t11;
$t12 = __loadI32($l2 + 8);
$l1 = $t12;
do {
$t13 = __loadI64($l0 + 16);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = __loadI6432U($l0);
F70::run($t15);
} while (false);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l6);
__storeI32($l0, $l1);
$l6 = __add64($l5, $l4);
break 2;
} while (false);
$l6 = __add64($l5, $l4);
$t16 = __ltu64(4294967295, (($l5 | $l4) | $l6));
if ($t16) { break 3; }
$t17 = __loadI64($l0 + 8);
$l7 = $t17;
$t18 = __ltu64($l7, $l5);
if ($t18) { break 3; }
$t19 = __loadI64($l0 + 16);
$l8 = $t19;
$l9 = (($l8 === 0)) ? $l7 : $l8;
$t20 = __ltu64($l9, $l4);
if ($t20) { break 3; }
$t21 = __ltu64((__sub64($l9, $l4)), $l5);
if ($t21) { break 3; }
$t22 = __loadI32($l1);
$l10 = $t22;
$t23 = __loadI32($l0);
$l11 = $t23;
do {
$t24 = ($l8 !== 0);
if ($t24) { break 1; }
__storeI64($l2 + 56, 0);
__storeI64($l2 + 72, 0);
__storeI64($l2 + 64, $l7);
__storeI32($l2 + 56, $l11);
F1638::run(($l2 + 56) & 0xFFFFFFFF, $l7, $l7, 3851650985);
$t25 = __loadI32($l2 + 56);
$l11 = $t25;
__storeI32($l0, $l11);
$t26 = __loadI64($l2 + 64);
__storeI64($l0 + 8, $t26);
$t27 = __loadI64($l2 + 72);
__storeI64($l0 + 16, $t27);
} while (false);
do {
$l12 = ($l4 & 0xFFFFFFFF);
$t28 = ($l12 === 0);
if ($t28) { break 1; }
__copy($__bloodpdfEngineM, ($l11 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, (($l3 < -6917529027641081856)) ? $l1 : $l10, $l12);
} while (false);
$t29 = !__ltu64($l7, $l6);
if ($t29) { break 1; }
__storeI64($l0 + 8, $l6);
} while (false);
__storeI64($l0 + 24, $l6);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1925825492, 25);
throw new \RuntimeException('wasm trap: unreachable');
}
}
