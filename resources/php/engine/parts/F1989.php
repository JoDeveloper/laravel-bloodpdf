<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1989 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F673::run(($l3 + 208) & 0xFFFFFFFF, $l0, $l1, $l2);
do {
do {
$t0 = __loadI328U($l3 + 208);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l3 + 232);
__storeI64($l3 + 200, $t2);
$t3 = __loadI64($l3 + 224);
__storeI64($l3 + 192, $t3);
$t4 = __loadI64($l3 + 216);
__storeI64($l3 + 184, $t4);
F65::run(($l3 + 64) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF);
$t5 = __loadI64($l3 + 80);
$l4 = $t5;
$t6 = __loadI64($l3 + 72);
$l5 = $t6;
$t7 = __loadI32($l3 + 68);
$l1 = $t7;
$t8 = __loadI32($l3 + 64);
$l2 = $t8;
do {
$t9 = __loadI64($l3 + 200);
$t10 = ($t9 < 1);
if ($t10) { break 1; }
F64::run(($l3 + 184) & 0xFFFFFFFF);
} while (false);
__storeI32($l3 + 164, $l1);
__storeI32($l3 + 160, $l2);
__storeI64($l3 + 176, $l4);
__storeI64($l3 + 168, $l5);
$l6 = 0;
do {
$l7 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5;
$t11 = ($l7 !== 0);
if ($t11) { break 1; }
$t12 = ($l4 < 1);
if ($t12) { break 3; }
F64::run(($l3 + 160) & 0xFFFFFFFF);
break 3;
} while (false);
do {
do {
$t13 = F66::run(($l3 + 160) & 0xFFFFFFFF, 1235032);
$l0 = $t13;
$t14 = $l0 & 1;
if ($t14) { break 1; }
$t15 = F66::run(($l3 + 160) & 0xFFFFFFFF, 1235752);
$t16 = (($t15 & 1) === 0);
if ($t16) { break 2; }
} while (false);
__storeI64($l3 + 96, $l7);
__storeI32($l3 + 92, 0);
__storeI64($l3 + 104, (($l4 === 0)) ? 0 : -5764607523034234880);
__storeI32($l3 + 88, (($l4 < -6917529027641081856)) ? (($l3 + 160) & 0xFFFFFFFF) : $l2);
F524::run(($l3 + 40) & 0xFFFFFFFF, ($l3 + 88) & 0xFFFFFFFF, 1, $l7, 1, 2383992483);
$t17 = __loadI64($l3 + 56);
__storeI64($l3 + 128, $t17);
$t18 = __loadI64($l3 + 48);
__storeI64($l3 + 120, $t18);
$t19 = __loadI64($l3 + 40);
__storeI64($l3 + 112, $t19);
F65::run(($l3 + 16) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF);
$t20 = __loadI64($l3 + 32);
$l4 = $t20;
$t21 = __loadI64($l3 + 24);
$l5 = $t21;
$t22 = __loadI32($l3 + 20);
$l1 = $t22;
$t23 = __loadI32($l3 + 16);
$l2 = $t23;
$t24 = __loadI64($l3 + 176);
$t25 = ($t24 < 1);
if ($t25) { break 1; }
F64::run(($l3 + 160) & 0xFFFFFFFF);
} while (false);
__storeI32($l3 + 140, $l1);
__storeI32($l3 + 136, $l2);
__storeI64($l3 + 152, $l4);
__storeI64($l3 + 144, $l5);
$l6 = 0;
do {
$t26 = (((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5) !== 0);
if ($t26) { break 1; }
$t27 = ($l4 < 1);
if ($t27) { break 3; }
F64::run(($l3 + 136) & 0xFFFFFFFF);
break 3;
} while (false);
F1563::run($l3, ($l3 + 136) & 0xFFFFFFFF);
$t28 = __loadI64($l3 + 8);
$l5 = $t28;
$t29 = __loadI64($l3);
$l6 = $t29;
do {
$t30 = ($l4 < 1);
if ($t30) { break 1; }
F64::run(($l3 + 136) & 0xFFFFFFFF);
} while (false);
$t31 = ($l6 !== 1);
if ($t31) { break 1; }
$l4 = (__ltu64($l5, 2000000000)) ? $l5 : 2000000000;
$l6 = ((($l0 & 1) ? (__sub64(0, $l4)) : $l4) << (32 & 63)) | 1;
break 2;
} while (false);
$l6 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 240) & 0xFFFFFFFF;
return $l6;
}
}
