<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1006 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F65::run(($l3 + 32) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l3 + 48);
$l4 = $t0;
__storeI64($l3 + 72, $l4);
$t1 = __loadI64($l3 + 40);
__storeI64($l3 + 64, $t1);
$t2 = __loadI64($l3 + 32);
__storeI64($l3 + 56, $t2);
F831::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 56) & 0xFFFFFFFF);
$t3 = __loadI64($l3 + 24);
$l5 = $t3;
$t4 = __loadI64($l3 + 16);
$l6 = $t4;
$t5 = __loadI32($l3 + 12);
$l7 = $t5;
$t6 = __loadI32($l3 + 8);
$l8 = $t6;
do {
$t7 = ($l4 < 1);
if ($t7) { break 1; }
F64::run(($l3 + 56) & 0xFFFFFFFF);
} while (false);
__storeI32($l3 + 140, $l7);
__storeI32($l3 + 136, $l8);
__storeI64($l3 + 152, $l5);
__storeI64($l3 + 144, $l6);
$l7 = 0;
do {
do {
do {
do {
do {
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l6;
$l4 = __add64($l6, -12);
$t8 = !__ltu64(1, $l4);
if ($t8) { break 1; }
$t9 = ($l6 === 0);
if ($t9) { break 2; }
break 4;
} while (false);
do {
$t10 = ($l4 & 0xFFFFFFFF);
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 3; } else { break 1; }
} while (false);
$t11 = F21::run((($l5 < -6917529027641081856)) ? (($l3 + 136) & 0xFFFFFFFF) : $l8, 1059012, 12);
$t12 = $t11;
if ($t12) { break 3; }
} while (false);
do {
$t13 = ($l5 < 1);
if ($t13) { break 1; }
F64::run(($l3 + 136) & 0xFFFFFFFF);
} while (false);
$l8 = 1;
__storeI328($l0 + 8, 1);
break 3;
} while (false);
$t14 = F21::run((($l5 < -6917529027641081856)) ? (($l3 + 136) & 0xFFFFFFFF) : $l8, 1059025, 13);
$l7 = (int)(($t14 === 0));
} while (false);
do {
$t15 = ($l5 < 1);
if ($t15) { break 1; }
F64::run(($l3 + 136) & 0xFFFFFFFF);
} while (false);
do {
$t16 = ($l7 === 0);
if ($t16) { break 1; }
__storeI328($l0 + 8, 2);
$l8 = 1;
break 2;
} while (false);
$t17 = __loadF64($l2);
$t18 = __loadF64($l2 + 8);
$t19 = __loadF64($l2 + 16);
$t20 = __loadF64($l2 + 24);
F1007::run(($l3 + 80) & 0xFFFFFFFF, $l1, $t17, $t18, $t19, $t20);
$l8 = 1;
do {
$t21 = __loadI328U($l3 + 80);
$t22 = ($t21 !== 1);
if ($t22) { break 1; }
$t23 = __loadI64($l3 + 104);
$l5 = $t23;
__storeI64($l3 + 128, $l5);
$t24 = __loadI64($l3 + 96);
$l6 = $t24;
__storeI64($l3 + 120, $l6);
$t25 = __loadI64($l3 + 88);
$l4 = $t25;
__storeI64($l3 + 112, $l4);
__storeI328($l0 + 8, 0);
__storeI64($l0 + 16, $l4);
__storeI64($l0 + 24, $l6);
__storeI64($l0 + 32, $l5);
break 2;
} while (false);
$l8 = 0;
} while (false);
__storeI328($l0, $l8);
$__bloodpdfEngineG0 = ($l3 + 160) & 0xFFFFFFFF;
}
}
