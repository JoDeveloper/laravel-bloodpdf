<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F938 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 88, 0);
__storeI64($l4 + 80, 1);
__storeI32($l4 + 76, 0);
__storeI32($l4 + 72, 272543);
do {
do {
$t0 = F545::run($l1, $l2, ($l4 + 72) & 0xFFFFFFFF);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
__storeI64($l4 + 64, 0);
__storeI64($l4 + 56, 4);
__storeI32($l4 + 52, 0);
__storeI32($l4 + 48, 269604);
F157::run(($l4 + 120) & 0xFFFFFFFF, $l1, $l2, ($l4 + 48) & 0xFFFFFFFF);
$t2 = __loadI328U($l4 + 120);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = __loadI64($l4 + 144);
__storeI64($l4 + 168, $t4);
$t5 = __loadI64($l4 + 136);
__storeI64($l4 + 160, $t5);
$t6 = __loadI64($l4 + 128);
__storeI64($l4 + 152, $t6);
F59::run($l4, ($l4 + 152) & 0xFFFFFFFF);
$t7 = __loadI64($l4 + 16);
$l5 = $t7;
__storeI64($l4 + 112, $l5);
$t8 = __loadI64($l4 + 8);
$l6 = $t8;
__storeI64($l4 + 104, $l6);
$t9 = __loadI32($l4 + 4);
$l2 = $t9;
__storeI32($l4 + 100, $l2);
$t10 = __loadI32($l4);
$l1 = $t10;
__storeI32($l4 + 96, $l1);
do {
$t11 = __loadI64($l4 + 168);
$t12 = ($t11 < 1);
if ($t12) { break 1; }
F61::run(($l4 + 152) & 0xFFFFFFFF);
} while (false);
$t13 = (((int)((((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l6) === 0))) === 0);
if ($t13) { break 2; }
$t14 = ($l5 < 1);
if ($t14) { break 1; }
F61::run(($l4 + 96) & 0xFFFFFFFF);
} while (false);
$t15 = __loadI64($l3 + 16);
$l5 = $t15;
__storeI64($l4 + 40, $l5);
$t16 = __loadI64($l3 + 8);
__storeI64($l4 + 32, $t16);
$t17 = __loadI64($l3);
__storeI64($l4 + 24, $t17);
do {
do {
$t18 = ($l5 > 0);
if ($t18) { break 1; }
$t19 = ($l5 !== -5764607523034234880);
if ($t19) { break 2; }
} while (false);
F179::run(($l4 + 24) & 0xFFFFFFFF);
$t20 = __loadI64($l4 + 40);
$l5 = $t20;
} while (false);
$t21 = __loadI32($l4 + 24);
$l1 = $t21;
$t22 = __loadI64($l4 + 32);
$l6 = $t22;
$t23 = __loadI32($l4 + 28);
$l2 = $t23;
} while (false);
__storeI64($l0 + 16, $l5);
__storeI64($l0 + 8, $l6);
__storeI32($l0 + 4, $l2);
__storeI32($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 176) & 0xFFFFFFFF;
}
}
