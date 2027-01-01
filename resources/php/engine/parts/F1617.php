<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1617 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l9 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
__storeI64($l9 + 24, $l4);
__storeI32($l9 + 12, $l2);
__storeI64($l9 + 16, $l3);
$l2 = (int)(($l4 < -6917529027641081856));
$l10 = ($l2) ? ((__shru64($l4, 56)) & 31) : $l3;
$l11 = ($l10 & 0xFFFFFFFF);
__storeI32($l9 + 8, $l1);
$l12 = ($l2) ? (($l9 + 8) & 0xFFFFFFFF) : $l1;
$t0 = __loadI64($l0 + 8);
$l13 = $t0;
$l3 = 1;
$t1 = __loadI32($l0);
$l14 = $t1;
$l1 = $l14;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = !__ltu64($l3, $l13);
if ($t2) { break 2; }
do {
$t3 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l15 = $t3;
$t4 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l15 < -6917529027641081856));
$t5 = ((($l2) ? ((__shru64($l15, 56)) & 31) : $t4) !== $l10);
if ($t5) { break 1; }
do {
$t6 = ($l10 === 0);
if ($t6) { break 1; }
$t7 = __loadI32($l1);
$t8 = F21::run(($l2) ? $l1 : $t7, $l12, $l11);
$t9 = $t8;
if ($t9) { break 2; }
} while (false);
do {
$t10 = ($l4 < 1);
if ($t10) { break 1; }
F64::run(($l9 + 8) & 0xFFFFFFFF);
} while (false);
do {
$l1 = ($l14 + (__mul32((($l3 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t11 = __loadI64($l1 + 16);
$t12 = ($t11 < 1);
if ($t12) { break 1; }
F64::run($l1);
} while (false);
__storeI64($l1 + 16, $l8);
__storeI64($l1 + 8, $l7);
__storeI32($l1 + 4, $l6);
__storeI32($l1, $l5);
break 4;
} while (false);
$l3 = __add64($l3, 2);
$l1 = ($l1 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t13 = F74::run($l0, 24, 368105221);
$l1 = $t13;
$t14 = __loadI64($l9 + 24);
__storeI64($l1 + 16, $t14);
$t15 = __loadI64($l9 + 16);
__storeI64($l1 + 8, $t15);
$t16 = __loadI64($l9 + 8);
__storeI64($l1, $t16);
$t17 = F74::run($l0, 24, 368105221);
$l1 = $t17;
__storeI64($l1 + 16, $l8);
__storeI64($l1 + 8, $l7);
__storeI32($l1 + 4, $l6);
__storeI32($l1, $l5);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 32) & 0xFFFFFFFF;
}
}
