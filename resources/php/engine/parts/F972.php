<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F972 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__fill($__bloodpdfEngineM, ($l2 + 24) & 0xFFFFFFFF, 0, 40);
F973::run(($l2 + 24) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 32);
__storeI64($l2, $t0);
$t1 = __loadI64($l2 + 40);
__storeI64($l2 + 8, $t1);
$t2 = __loadI64($l2 + 48);
__storeI64($l2 + 16, $t2);
do {
do {
$t3 = __loadI328U($l2 + 56);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = __loadI32($l2 + 60);
$l1 = $t5;
do {
$t6 = __loadI64($l2 + 16);
$t7 = ($t6 < 1);
if ($t7) { break 1; }
F61::run($l2);
} while (false);
__storeI32($l0 + 56, 0);
do {
$t8 = __loadI64($l0 + 40);
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F61::run(($l0 + 24) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 28, 0);
__storeI32($l0 + 24, 309776);
__storeI64($l0 + 36, 0);
__storeI32($l0 + 44, 0);
__storeI32($l0 + 52, (($l1 > 1)) ? $l1 : 1);
break 2;
} while (false);
$t10 = __loadI32($l2 + 24);
$l3 = $t10;
__storeI32($l0 + 56, $l3);
$t11 = __loadI64($l2 + 16);
$l4 = $t11;
$t12 = __loadI64($l2 + 8);
$l5 = $t12;
$l1 = ($l0 + 24) & 0xFFFFFFFF;
do {
$t13 = __loadI64($l0 + 40);
$t14 = ($t13 < 1);
if ($t14) { break 1; }
F61::run($l1);
} while (false);
$t15 = __loadI64($l2 + 16);
__storeI64($l1 + 16, $t15);
$t16 = __loadI64($l2 + 8);
__storeI64($l1 + 8, $t16);
$t17 = __loadI64($l2);
__storeI64($l1, $t17);
$t18 = __loadI32($l0 + 48);
$l1 = $t18;
$t19 = (__s32($l1) < __s32(1));
if ($t19) { break 1; }
$t20 = (__s32($l3) <= __s32($l1));
if ($t20) { break 1; }
$t21 = __loadI64($l0 + 16);
$t22 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5;
$l4 = $t21;
$t23 = __loadI64($l0 + 8);
$t24 = (($t22 | ((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t23)) !== 0);
if ($t24) { break 1; }
__storeI32($l0 + 52, ($l3 - $l1) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
}
}
