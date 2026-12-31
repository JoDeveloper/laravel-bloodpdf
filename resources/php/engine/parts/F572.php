<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F572 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI64($l2 + 16);
$l4 = $t0;
$t1 = __loadI64($l2 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? ((__shru64($l4, 56)) & 31) : $t1;
$l7 = ($l6 & 0xFFFFFFFF);
$t2 = __loadI64($l0 + 208);
$l8 = $t2;
$t3 = __loadI64($l0 + 200);
$l9 = $t3;
$l10 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l9) & 0xFFFFFFFF);
$t4 = __loadI32($l0 + 144);
$l11 = $t4;
$t5 = __loadI64($l0 + 152);
$l4 = $t5;
$l12 = ($l4 & 0xFFFFFFFF);
$l13 = 0;
do {
$t6 = __loadI64($l0 + 160);
$l14 = $t6;
$t7 = __ltu64($l4, $l14);
if ($t7) { break 1; }
F68::run(($l3 + 32) & 0xFFFFFFFF, $l11, $l4, $l14, 28, 776222275);
$t8 = __loadI32($l3 + 32);
$l11 = $t8;
$t9 = __loadI64($l3 + 40);
$l14 = $t9;
__storeI64($l0 + 144, 0);
__storeI64($l0 + 160, $l14);
__storeI32($l0 + 144, $l11);
$l13 = (int)(($l14 === 0));
} while (false);
$l15 = ($l11 + (__mul32($l12, 28))) & 0xFFFFFFFF;
__storeI64($l15 + 20, 562949953421312);
__storeI32($l15 + 16, $l7);
__storeI32($l15 + 12, $l10);
__storeI64($l15 + 4, -1);
__storeI32($l15, $l1);
$l14 = __add64($l4, 1);
__storeI64($l0 + 152, $l14);
do {
$t10 = ($l6 === 0);
if ($t10) { break 1; }
$t11 = __loadI32($l2);
$l2 = ($l5) ? $l2 : $t11;
$t12 = __loadI32($l0 + 192);
$l15 = $t12;
do {
$t13 = __ltu64($l8, $l9);
if ($t13) { break 1; }
$t14 = __ltu64((__sub64($l8, $l9)), $l6);
if ($t14) { break 1; }
$t15 = ($l8 < 1);
if ($t15) { break 1; }
$t16 = ($l15 === 0);
if ($t16) { break 1; }
do {
$t17 = ($l7 === 0);
if ($t17) { break 1; }
__copy($__bloodpdfEngineM, ($l15 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l2, $l7);
} while (false);
__storeI64($l0 + 200, __add64($l6, $l9));
break 2;
} while (false);
__storeI64($l3 + 88, $l8);
__storeI64($l3 + 80, $l9);
__storeI32($l3 + 72, $l15);
$t18 = __loadI32($l0 + 196);
__storeI32($l3 + 76, $t18);
F265::run(($l3 + 8) & 0xFFFFFFFF, (($l3 + 72) & 0xFFFFFFFF), $l2, $l6, 776222275);
$t19 = __loadI32($l3 + 8);
$l15 = $t19;
$t20 = __loadI32($l3 + 12);
$l2 = $t20;
$t21 = __loadI64($l3 + 16);
$l8 = $t21;
$t22 = __loadI64($l3 + 24);
__storeI64($l0 + 208, $t22);
__storeI64($l0 + 200, $l8);
__storeI32($l0 + 196, $l2);
__storeI32($l0 + 192, $l15);
} while (false);
do {
$t23 = __ltu64($l4, $l1);
if ($t23) { break 1; }
do {
$t24 = ($l13 === 0);
if ($t24) { break 1; }
__storeI64($l3 + 48, 0);
__storeI64($l3 + 64, 0);
__storeI64($l3 + 56, $l14);
__storeI32($l3 + 48, $l11);
F583::run(($l3 + 48) & 0xFFFFFFFF, $l14, $l14, 776222275);
$t25 = __loadI32($l3 + 48);
$l11 = $t25;
__storeI32($l0 + 144, $l11);
$t26 = __loadI64($l3 + 56);
__storeI64($l0 + 152, $t26);
$t27 = __loadI64($l3 + 64);
__storeI64($l0 + 160, $t27);
} while (false);
__storeI32((($l11 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 4, $l12);
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
$s0 = $l12;
return $s0;
} while (false);
F41::run(388111137, 27);
throw new \RuntimeException('wasm trap: unreachable');
}
}
