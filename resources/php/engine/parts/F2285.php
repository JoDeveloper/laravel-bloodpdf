<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2285 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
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
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = F66::run($l1, 1232648);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
__storeI64($l3 + 168, 0);
__storeI64($l3 + 160, 3);
__storeI32($l3 + 156, 0);
__storeI32($l3 + 152, 1053214);
F187::run(($l3 + 152) & 0xFFFFFFFF, $l2);
F188::run(($l3 + 152) & 0xFFFFFFFF, 1060359, 1, 3305467001);
F193::run($l1, ($l3 + 152) & 0xFFFFFFFF);
$t2 = __loadI64($l3 + 168);
$l4 = $t2;
$t3 = __loadI64($l3 + 160);
$l5 = $t3;
$t4 = __loadI32($l3 + 156);
$l1 = $t4;
$t5 = __loadI32($l3 + 152);
$l6 = $t5;
break 2;
} while (false);
do {
$t6 = F344::run($l1, 1232480);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 1; }
F970::run(($l3 + 56) & 0xFFFFFFFF, $l1, 46);
__storeI64($l3 + 128, 0);
__storeI64($l3 + 136, 0);
__storeI64($l3 + 144, 0);
$t8 = __loadI64($l3 + 72);
$l7 = $t8;
$t9 = __loadI64($l3 + 64);
$l8 = $t9;
$t10 = __loadI32($l3 + 56);
$l9 = $t10;
$l1 = $l9;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t11 = ($l8 === $l4);
if ($t11) { break 1; }
do {
$t12 = ($l4 === 0);
if ($t12) { break 1; }
F99::run(($l3 + 128) & 0xFFFFFFFF, 46);
} while (false);
$t13 = F66::run($l1, 1232648);
$t14 = (($t13 & 1) === 0);
if ($t14) { break 2; }
__storeI64($l3 + 120, 0);
__storeI64($l3 + 112, 3);
__storeI32($l3 + 108, 0);
__storeI32($l3 + 104, 1053214);
F187::run(($l3 + 104) & 0xFFFFFFFF, $l2);
F188::run(($l3 + 104) & 0xFFFFFFFF, 1060359, 1, 3305467001);
F193::run($l1, ($l3 + 104) & 0xFFFFFFFF);
$t15 = __loadI64($l3 + 120);
$l5 = $t15;
__storeI64($l3 + 96, $l5);
$t16 = __loadI64($l3 + 104);
$l10 = $t16;
__storeI64($l3 + 80, $l10);
$t17 = __loadI64($l3 + 112);
$l11 = $t17;
__storeI64($l3 + 88, $l11);
$l6 = (int)(($l5 < -6917529027641081856));
F98::run(($l3 + 128) & 0xFFFFFFFF, ($l6) ? (($l3 + 80) & 0xFFFFFFFF) : (($l10 & 0xFFFFFFFF)), ($l6) ? ((__shru64($l5, 56)) & 31) : $l11);
$t18 = __loadI64($l3 + 96);
$t19 = ($t18 < 1);
if ($t19) { break 3; }
F64::run(($l3 + 80) & 0xFFFFFFFF);
break 3;
} while (false);
F347::run($l9, $l8, $l7);
$t20 = __loadI32($l3 + 128);
$l9 = $t20;
$t21 = __loadI64($l3 + 136);
$l4 = $t21;
F641::run(($l3 + 8) & 0xFFFFFFFF, (($l4 === 0)) ? 1298368 : $l9, $l4);
$t22 = __loadI64($l3 + 24);
$l4 = $t22;
$t23 = __loadI64($l3 + 16);
$l5 = $t23;
$t24 = __loadI32($l3 + 12);
$l1 = $t24;
$t25 = __loadI32($l3 + 8);
$l6 = $t25;
$t26 = __loadI64($l3 + 144);
$t27 = ($t26 === 0);
if ($t27) { break 5; }
F85::run($l9);
break 5;
} while (false);
$t28 = __loadI32($l1);
$t29 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l5 = $t29;
$l6 = (int)(($l5 < -6917529027641081856));
$t30 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
F98::run(($l3 + 128) & 0xFFFFFFFF, ($l6) ? $l1 : $t28, ($l6) ? ((__shru64($l5, 56)) & 31) : $t30);
} while (false);
$l4 = __add64($l4, 1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t31 = __loadI64($l1 + 16);
$l4 = $t31;
__storeI64($l3 + 48, $l4);
$t32 = __loadI64($l1 + 8);
__storeI64($l3 + 40, $t32);
$t33 = __loadI64($l1);
__storeI64($l3 + 32, $t33);
do {
do {
$t34 = ($l4 > 0);
if ($t34) { break 1; }
$t35 = ($l4 !== -5764607523034234880);
if ($t35) { break 2; }
} while (false);
F73::run(($l3 + 32) & 0xFFFFFFFF);
$t36 = __loadI64($l3 + 48);
$l4 = $t36;
} while (false);
$t37 = __loadI64($l3 + 40);
$l5 = $t37;
$t38 = __loadI32($l3 + 36);
$l1 = $t38;
$t39 = __loadI32($l3 + 32);
$l6 = $t39;
} while (false);
__storeI32($l0, $l6);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l5);
__storeI64($l0 + 16, $l4);
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
}
}
