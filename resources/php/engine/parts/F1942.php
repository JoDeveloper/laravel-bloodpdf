<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1942 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = F66::run($l1, 1240720);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l1 + 16);
$l3 = $t2;
$t3 = __loadI64($l1 + 8);
F67::run(($l2 + 8) & 0xFFFFFFFF, $l1, 8, (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t3);
$t4 = __loadI64($l2 + 24);
$l3 = $t4;
__storeI64($l2 + 72, $l3);
$t5 = __loadI64($l2 + 16);
$l4 = $t5;
__storeI64($l2 + 64, $l4);
$t6 = __loadI32($l2 + 12);
$l5 = $t6;
__storeI32($l2 + 60, $l5);
$t7 = __loadI32($l2 + 8);
$l6 = $t7;
__storeI32($l2 + 56, $l6);
$t8 = F967::run(($l2 + 56) & 0xFFFFFFFF);
$t9 = F968::run(1243712, $t8);
$t10 = $t9 & 1;
if ($t10) { break 2; }
$t11 = ($l3 < 1);
if ($t11) { break 1; }
F64::run(($l2 + 56) & 0xFFFFFFFF);
} while (false);
$t12 = __loadI64($l1 + 16);
$l3 = $t12;
__storeI64($l2 + 48, $l3);
$t13 = __loadI64($l1 + 8);
__storeI64($l2 + 40, $t13);
$t14 = __loadI64($l1);
__storeI64($l2 + 32, $t14);
do {
do {
$t15 = ($l3 > 0);
if ($t15) { break 1; }
$t16 = ($l3 !== -5764607523034234880);
if ($t16) { break 2; }
} while (false);
F73::run(($l2 + 32) & 0xFFFFFFFF);
$t17 = __loadI64($l2 + 48);
$l3 = $t17;
} while (false);
$t18 = __loadI32($l2 + 32);
$l6 = $t18;
$t19 = __loadI64($l2 + 40);
$l4 = $t19;
$t20 = __loadI32($l2 + 36);
$l5 = $t20;
} while (false);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, $l5);
__storeI32($l0, $l6);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
}
}
