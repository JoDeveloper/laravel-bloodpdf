<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1812 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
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
$l2 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
__fill($__bloodpdfEngineM, ($l2 + 96) & 0xFFFFFFFF, 0, 40);
__fill($__bloodpdfEngineM, ($l2 + 56) & 0xFFFFFFFF, 0, 40);
F59::run(($l2 + 32) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 48);
$l4 = $t0;
__storeI64($l2 + 200, $l4);
$t1 = __loadI64($l2 + 40);
$l5 = $t1;
__storeI64($l2 + 192, $l5);
$t2 = __loadI64($l2 + 32);
__storeI64($l2 + 184, $t2);
F60::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 184) & 0xFFFFFFFF);
$t3 = __loadI64($l2 + 24);
$l6 = $t3;
__storeI64($l2 + 176, $l6);
$t4 = __loadI64($l2 + 16);
$l7 = $t4;
__storeI64($l2 + 168, $l7);
$t5 = __loadI32($l2 + 12);
__storeI32($l2 + 164, $t5);
$t6 = __loadI32($l2 + 8);
$l1 = $t6;
__storeI32($l2 + 160, $l1);
do {
$l8 = (int)(($l6 < -6917529027641081856));
$t7 = ((($l8) ? ((__shru64($l6, 56)) & 31) : $l7) !== 4);
if ($t7) { break 1; }
$t8 = __loadI32((($l8) ? (($l2 + 160) & 0xFFFFFFFF) : $l1));
$l3 = (int)(($t8 === 1869903201));
} while (false);
do {
$t9 = ($l6 < 1);
if ($t9) { break 1; }
F61::run(($l2 + 160) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t10 = $l3;
if ($t10) { break 1; }
$t11 = (((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5) !== 0);
if ($t11) { break 2; }
} while (false);
do {
$t12 = ($l4 < 1);
if ($t12) { break 1; }
F61::run(($l2 + 184) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 52, 1);
__storeI64($l0 + 44, 0);
__storeI64($l0 + 4, 0);
__storeI32($l0, 309776);
__storeI64($l0 + 12, 0);
__storeI32($l0 + 20, 0);
__storeI64($l0 + 28, 0);
__storeI32($l0 + 24, 309776);
__storeI64($l0 + 36, 0);
break 2;
} while (false);
F687::run(($l2 + 136) & 0xFFFFFFFF, ($l2 + 184) & 0xFFFFFFFF, 47);
do {
$t13 = ($l4 < 1);
if ($t13) { break 1; }
F61::run(($l2 + 184) & 0xFFFFFFFF);
} while (false);
$t14 = __loadI32($l2 + 136);
$l3 = $t14;
do {
$t15 = __loadI64($l2 + 144);
$l4 = $t15;
$t16 = ($l4 !== 0);
if ($t16) { break 1; }
$t17 = __loadI64($l2 + 152);
F69::run($l3, 0, $t17);
__storeI64($l0 + 52, 1);
__storeI64($l0 + 4, 0);
__storeI32($l0, 309776);
__storeI64($l0 + 12, 0);
__storeI32($l0 + 20, 0);
__storeI64($l0 + 28, 0);
__storeI32($l0 + 24, 309776);
__storeI64($l0 + 36, 0);
__storeI64($l0 + 44, 0);
break 2;
} while (false);
F973::run(($l2 + 96) & 0xFFFFFFFF, $l3);
$t18 = __loadI64($l2 + 120);
$l6 = $t18;
do {
do {
$t19 = __loadI328U($l2 + 128);
$t20 = $t19;
if ($t20) { break 1; }
$l8 = 1;
$t21 = __loadI32($l2 + 96);
$l1 = $t21;
$t22 = __loadI32($l2 + 104);
$l9 = $t22;
$t23 = __loadI32($l2 + 108);
$l10 = $t23;
$t24 = __loadI64($l2 + 112);
$l7 = $t24;
break 2;
} while (false);
$t25 = __loadI32($l2 + 132);
$l1 = $t25;
do {
$t26 = ($l6 < 1);
if ($t26) { break 1; }
F61::run(($l2 + 104) & 0xFFFFFFFF);
} while (false);
$l8 = (($l1 > 1)) ? $l1 : 1;
$l9 = 309776;
$l10 = 0;
$l6 = 0;
$l7 = 0;
$l1 = 0;
} while (false);
do {
do {
do {
$t27 = ($l4 === 1);
if ($t27) { break 1; }
F973::run(($l2 + 56) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$t28 = __loadI64($l2 + 152);
F69::run($l3, $l4, $t28);
$t29 = __loadI64($l2 + 80);
$l4 = $t29;
do {
$t30 = __loadI328U($l2 + 88);
$t31 = $t30;
if ($t31) { break 1; }
$t32 = __loadI64($l2 + 72);
$l5 = $t32;
$t33 = __loadI32($l2 + 68);
$l11 = $t33;
$t34 = __loadI32($l2 + 64);
$l12 = $t34;
$t35 = __loadI32($l2 + 56);
$l3 = $t35;
$t36 = (__s32($l1) < __s32(1));
if ($t36) { break 4; }
$t37 = (__s32($l3) <= __s32($l1));
if ($t37) { break 4; }
$t38 = (((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $l7) !== 0);
if ($t38) { break 4; }
$l8 = ((((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5) === 0)) ? (($l3 - $l1) & 0xFFFFFFFF) : $l8;
break 4;
} while (false);
$t39 = __loadI32($l2 + 92);
$l3 = $t39;
do {
$t40 = ($l4 < 1);
if ($t40) { break 1; }
F61::run(($l2 + 64) & 0xFFFFFFFF);
} while (false);
$l8 = (($l3 > 1)) ? $l3 : 1;
break 2;
} while (false);
$t41 = __loadI64($l2 + 152);
F69::run($l3, 1, $t41);
} while (false);
$l12 = 309776;
$l11 = 0;
$l4 = 0;
$l5 = 0;
$l3 = 0;
} while (false);
__storeI32($l0 + 56, $l3);
__storeI32($l0 + 52, $l8);
__storeI32($l0 + 48, $l1);
__storeI64($l0 + 40, $l4);
__storeI64($l0 + 32, $l5);
__storeI32($l0 + 28, $l11);
__storeI32($l0 + 24, $l12);
__storeI64($l0 + 16, $l6);
__storeI64($l0 + 8, $l7);
__storeI32($l0 + 4, $l10);
__storeI32($l0, $l9);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 208) & 0xFFFFFFFF;
}
}
