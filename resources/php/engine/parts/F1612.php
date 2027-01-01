<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1612 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = __loadI328U($l0 + 3104);
$l6 = $t0;
$t1 = __loadI328U($l0 + 3054);
F2381::run(($l5 + 48) & 0xFFFFFFFF, $l2, $l6, $t1);
$t2 = __loadI64($l5 + 64);
$l7 = $t2;
__storeI64($l5 + 136, $l7);
$t3 = __loadI64($l5 + 56);
__storeI64($l5 + 128, $t3);
$t4 = __loadI64($l5 + 48);
__storeI64($l5 + 120, $t4);
F65::run(($l5 + 24) & 0xFFFFFFFF, $l3);
$t5 = __loadI64($l5 + 40);
$l8 = $t5;
__storeI64($l5 + 88, $l8);
$t6 = __loadI64($l5 + 32);
__storeI64($l5 + 80, $t6);
$t7 = __loadI64($l5 + 24);
__storeI64($l5 + 72, $t7);
F829::run($l5, ($l5 + 72) & 0xFFFFFFFF);
$t8 = __loadI64($l5 + 16);
$l9 = $t8;
__storeI64($l5 + 112, $l9);
$t9 = __loadI64($l5 + 8);
$l10 = $t9;
__storeI64($l5 + 104, $l10);
$t10 = __loadI64($l5);
__storeI64($l5 + 96, $t10);
do {
$t11 = ($l8 < 1);
if ($t11) { break 1; }
F64::run(($l5 + 72) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t12 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $l10) !== 0);
if ($t12) { break 1; }
do {
$t13 = ($l9 < 1);
if ($t13) { break 1; }
F64::run(($l5 + 96) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
$t14 = ($l7 < 1);
if ($t14) { break 3; }
break 2;
} while (false);
$t15 = F991::run($l0, $l1, ($l5 + 120) & 0xFFFFFFFF, $l3, ($l5 + 96) & 0xFFFFFFFF, $l6, $l4);
$l0 = $t15;
do {
$t16 = ($l9 < 1);
if ($t16) { break 1; }
F64::run(($l5 + 96) & 0xFFFFFFFF);
} while (false);
$t17 = ($l7 < 1);
if ($t17) { break 2; }
} while (false);
F64::run(($l5 + 120) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 144) & 0xFFFFFFFF;
return $l0;
}
}
