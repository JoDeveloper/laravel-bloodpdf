<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2183 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l6 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F65::run(($l6 + 40) & 0xFFFFFFFF, $l0);
$t0 = __loadI64($l6 + 56);
$l7 = $t0;
__storeI64($l6 + 80, $l7);
$t1 = __loadI64($l6 + 48);
__storeI64($l6 + 72, $t1);
$t2 = __loadI64($l6 + 40);
__storeI64($l6 + 64, $t2);
F1701::run(($l6 + 16) & 0xFFFFFFFF, ($l6 + 64) & 0xFFFFFFFF);
$t3 = __loadI64($l6 + 32);
$l8 = $t3;
$t4 = __loadI64($l6 + 24);
$l9 = $t4;
$t5 = __loadI32($l6 + 16);
$l10 = $t5;
do {
$t6 = ($l7 < 1);
if ($t6) { break 1; }
F64::run(($l6 + 64) & 0xFFFFFFFF);
} while (false);
__storeI32($l6 + 92, 0);
$t7 = __loadI64($l3 + 16);
$l7 = $t7;
$t8 = __loadI64($l3 + 8);
$l11 = $t8;
__storeI64($l6 + 104, $l8);
__storeI64($l6 + 96, $l9);
$t9 = __loadI32($l3);
$l12 = $t9;
__storeI32($l6 + 88, $l10);
$l13 = (int)(($l8 < -6917529027641081856));
$l10 = ($l13) ? (($l6 + 88) & 0xFFFFFFFF) : $l10;
do {
do {
$l9 = ($l13) ? ((__shru64($l8, 56)) & 31) : $l9;
$l13 = (int)(($l7 < -6917529027641081856));
$t10 = ($l9 !== (($l13) ? ((__shru64($l7, 56)) & 31) : $l11));
if ($t10) { break 1; }
do {
$t11 = ($l9 === 0);
if ($t11) { break 1; }
$t12 = F21::run($l10, ($l13) ? $l3 : $l12, ($l9 & 0xFFFFFFFF));
$t13 = $t12;
if ($t13) { break 2; }
} while (false);
$l1 = 0.0;
$t14 = ($l8 < 1);
if ($t14) { break 2; }
F64::run(($l6 + 88) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t15 = ($l9 !== 6);
if ($t15) { break 1; }
$t16 = F21::run($l10, 1053570, 6);
$t17 = $t16;
if ($t17) { break 1; }
do {
$t18 = ($l8 < 1);
if ($t18) { break 1; }
F64::run(($l6 + 88) & 0xFFFFFFFF);
} while (false);
$l1 = $l1 * (0.5);
break 2;
} while (false);
do {
do {
$t19 = __loadI64($l4 + 16);
$l7 = $t19;
$t20 = __loadI64($l4 + 8);
$l3 = (int)(($l7 < -6917529027641081856));
$t21 = ($l9 === (($l3) ? ((__shru64($l7, 56)) & 31) : $t20));
if ($t21) { break 1; }
$l3 = 0;
break 2;
} while (false);
do {
$t22 = (((int)(($l9 === 0))) === 0);
if ($t22) { break 1; }
$l3 = 1;
break 2;
} while (false);
$t23 = __loadI32($l4);
$t24 = F21::run($l10, ($l3) ? $l4 : $t23, ($l9 & 0xFFFFFFFF));
$l3 = (int)(($t24 === 0));
} while (false);
do {
$t25 = ($l8 < 1);
if ($t25) { break 1; }
F64::run(($l6 + 88) & 0xFFFFFFFF);
} while (false);
$t26 = $l3;
if ($t26) { break 1; }
F1945::run($l6, $l0, $l1, $l2, $l5);
$t27 = __loadF64($l6 + 8);
$t28 = __loadI64($l6);
$l1 = (($t28 === 0)) ? (0.0) : $t27;
} while (false);
$__bloodpdfEngineG0 = ($l6 + 112) & 0xFFFFFFFF;
return $l1;
}
}
