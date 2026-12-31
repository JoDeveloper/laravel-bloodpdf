<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2101 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 24);
$l5 = $t1;
do {
do {
do {
$t2 = __loadI64($l0 + 8);
$l6 = $t2;
$t3 = __ltu64($l6, $l3);
if ($t3) { break 1; }
$t4 = !__ltu64((__sub64($l6, $l3)), $l5);
if ($t4) { break 2; }
} while (false);
F921::run(($l4 + 32) & 0xFFFFFFFF, $l0);
$t5 = __loadI32($l4 + 32);
$t6 = __loadI64($l4 + 40);
$t7 = __loadI64($l4 + 48);
F2102::run(($l4 + 8) & 0xFFFFFFFF, $t5, $t6, $t7, $l5, $l1, $l2, $l3);
$t8 = __loadI64($l4 + 24);
$l2 = $t8;
$t9 = __loadI64($l4 + 16);
$l6 = $t9;
$t10 = __loadI32($l4 + 8);
$l1 = $t10;
do {
$t11 = __loadI64($l0 + 16);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$t13 = __loadI6432U($l0);
F70::run($t13);
} while (false);
__storeI64($l0 + 16, $l2);
__storeI64($l0 + 8, $l6);
__storeI32($l0, $l1);
$l6 = __add64($l5, $l3);
break 2;
} while (false);
$l6 = __add64($l5, $l3);
$t14 = __ltu64(4294967295, (((($l2 | (__add64($l3, $l2))) | $l3) | $l5) | $l6));
if ($t14) { break 3; }
$t15 = __loadI64($l0 + 8);
$l7 = $t15;
$t16 = __ltu64($l7, $l5);
if ($t16) { break 3; }
$t17 = __loadI64($l1 + 16);
$l8 = $t17;
$t18 = __loadI64($l1 + 8);
$l9 = (int)(($l8 < -6917529027641081856));
$l8 = ($l9) ? ((__shru64($l8, 56)) & 31) : $t18;
$t19 = __ltu64($l8, $l3);
if ($t19) { break 3; }
$t20 = __ltu64((__sub64($l8, $l3)), $l2);
if ($t20) { break 3; }
$t21 = __loadI64($l0 + 16);
$l8 = $t21;
$l10 = (($l8 === 0)) ? $l7 : $l8;
$t22 = __ltu64($l10, $l3);
if ($t22) { break 3; }
$t23 = __ltu64((__sub64($l10, $l3)), $l5);
if ($t23) { break 3; }
$t24 = __loadI32($l1);
$l11 = $t24;
$t25 = __loadI32($l0);
$l12 = $t25;
do {
$t26 = ($l8 !== 0);
if ($t26) { break 1; }
__storeI64($l4 + 56, 0);
__storeI64($l4 + 72, 0);
__storeI64($l4 + 64, $l7);
__storeI32($l4 + 56, $l12);
F1638::run(($l4 + 56) & 0xFFFFFFFF, $l7, $l7, 231511673);
$t27 = __loadI32($l4 + 56);
$l12 = $t27;
__storeI32($l0, $l12);
$t28 = __loadI64($l4 + 64);
__storeI64($l0 + 8, $t28);
$t29 = __loadI64($l4 + 72);
__storeI64($l0 + 16, $t29);
} while (false);
do {
$l13 = ($l3 & 0xFFFFFFFF);
$t30 = ($l13 === 0);
if ($t30) { break 1; }
__copy($__bloodpdfEngineM, ($l12 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, ((($l9) ? $l1 : $l11) + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l13);
} while (false);
$t31 = !__ltu64($l7, $l6);
if ($t31) { break 1; }
__storeI64($l0 + 8, $l6);
} while (false);
__storeI64($l0 + 24, $l6);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return;
} while (false);
F41::run(115755836, 22);
throw new \RuntimeException('wasm trap: unreachable');
}
}
