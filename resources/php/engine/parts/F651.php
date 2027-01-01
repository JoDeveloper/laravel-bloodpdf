<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F651 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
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
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 120, 0);
__storeI64($l2 + 112, 0);
__storeI64($l2 + 104, 0);
$t0 = __loadI64($l0 + 32);
$l3 = $t0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t1 = ($l4 === $l3);
if ($t1) { break 1; }
$l5 = ($l4 & 0xFFFFFFFF);
$l6 = __add64($l4, 1);
$l4 = $l6;
$t2 = __loadI32($l0 + 24);
$l7 = ($t2 + (__mul32($l5, 1624))) & 0xFFFFFFFF;
$t3 = __loadI328U($l7 + 1616);
$t4 = ($t3 !== 1);
if ($t4) { continue 3; }
$l4 = $l6;
$t5 = __loadI328U($l7 + 786);
$t6 = ($t5 !== 1);
if ($t6) { continue 3; }
$l8 = ($l7 + 1112) & 0xFFFFFFFF;
$t7 = __loadI32($l2 + 104);
$l5 = $t7;
$t8 = __loadI64($l2 + 112);
$l4 = $t8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l4 === 0);
if ($t9) { break 2; }
do {
$t10 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l9 = $t10;
$t11 = __loadI64((($l5 + 8) & 0xFFFFFFFF));
$l10 = (int)(($l9 < -6917529027641081856));
$l11 = ($l10) ? ((__shru64($l9, 56)) & 31) : $t11;
$t12 = __loadI64($l7 + 1128);
$l9 = $t12;
$t13 = __loadI64($l7 + 1120);
$l12 = (int)(($l9 < -6917529027641081856));
$t14 = ($l11 !== (($l12) ? ((__shru64($l9, 56)) & 31) : $t13));
if ($t14) { break 1; }
$t15 = __loadI32($l7 + 1112);
$l12 = ($l12) ? $l8 : $t15;
$t16 = __loadI32($l5);
$l10 = ($l10) ? $l5 : $t16;
$t17 = ($l11 === 0);
if ($t17) { break 5; }
$t18 = F21::run($l10, $l12, ($l11 & 0xFFFFFFFF));
$t19 = ($t18 === 0);
if ($t19) { break 5; }
} while (false);
$l4 = __add64($l4, -1);
$l5 = ($l5 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t20 = __loadI64($l8 + 16);
$l4 = $t20;
__storeI64($l2 + 24, $l4);
$t21 = __loadI64($l8 + 8);
__storeI64($l2 + 16, $t21);
$t22 = __loadI64($l8);
__storeI64($l2 + 8, $t22);
do {
do {
$t23 = ($l4 > 0);
if ($t23) { break 1; }
$t24 = ($l4 !== -5764607523034234880);
if ($t24) { break 2; }
} while (false);
F73::run(($l2 + 8) & 0xFFFFFFFF);
} while (false);
$t25 = F74::run(($l2 + 104) & 0xFFFFFFFF, 24, 597048883);
$l5 = $t25;
$t26 = __loadI64($l2 + 24);
__storeI64($l5 + 16, $t26);
$t27 = __loadI64($l2 + 16);
__storeI64($l5 + 8, $t27);
$t28 = __loadI64($l2 + 8);
__storeI64($l5, $t28);
do {
do {
do {
$t29 = __loadI64((($l7 + 1152) & 0xFFFFFFFF));
$l4 = $t29;
$t30 = __loadI64((($l7 + 1144) & 0xFFFFFFFF));
$l5 = (int)(($l4 < -6917529027641081856));
$l9 = ($l5) ? ((__shru64($l4, 56)) & 31) : $t30;
$t31 = ($l9 === 0);
if ($t31) { break 1; }
__storeI64($l2 + 40, $l9);
__storeI32($l2 + 36, 0);
$l10 = (int)(($l4 === 0));
__storeI64($l2 + 48, ($l10) ? 0 : -5764607523034234880);
$t32 = __loadI32($l7 + 1136);
__storeI32($l2 + 32, ($l5) ? (($l7 + 1136) & 0xFFFFFFFF) : $t32);
$t33 = ($l10 === 0);
if ($t33) { break 2; }
break 3;
} while (false);
__storeI32($l2 + 36, 0);
$t34 = __loadI64($l7 + 104);
$l4 = $t34;
$l5 = (int)(($l4 === 0));
__storeI64($l2 + 48, ($l5) ? 0 : -5764607523034234880);
$t35 = __loadI32($l7 + 88);
$l10 = (int)(($l4 < -6917529027641081856));
__storeI32($l2 + 32, ($l10) ? (($l7 + 88) & 0xFFFFFFFF) : $t35);
$t36 = __loadI64($l7 + 96);
__storeI64($l2 + 40, ($l10) ? ((__shru64($l4, 56)) & 31) : $t36);
$t37 = $l5;
if ($t37) { break 2; }
} while (false);
F73::run(($l2 + 32) & 0xFFFFFFFF);
} while (false);
$t38 = __loadI64($l2 + 48);
__storeI64($l2 + 96, $t38);
$t39 = __loadI64($l2 + 40);
__storeI64($l2 + 88, $t39);
$t40 = __loadI64($l2 + 32);
__storeI64($l2 + 80, $t40);
__storeI64($l2 + 72, 0);
__storeI64($l2 + 64, 15);
__storeI32($l2 + 60, 0);
__storeI32($l2 + 56, 1089967);
F193::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 56) & 0xFFFFFFFF);
do {
$t41 = __loadI64($l2 + 96);
$t42 = ($t41 < 1);
if ($t42) { break 1; }
F64::run(($l2 + 80) & 0xFFFFFFFF);
} while (false);
F188::run(($l2 + 56) & 0xFFFFFFFF, 1088771, 100, 597048883);
$t43 = F74::run($l1, 24, 597048883);
$l5 = $t43;
$t44 = __loadI64($l2 + 72);
__storeI64($l5 + 16, $t44);
$t45 = __loadI64($l2 + 64);
__storeI64($l5 + 8, $t45);
$t46 = __loadI64($l2 + 56);
__storeI64($l5, $t46);
break 2;
} while (false);
$t47 = __loadI32($l2 + 104);
$t48 = __loadI64($l2 + 112);
$t49 = __loadI64($l2 + 120);
F347::run($t47, $t48, $t49);
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
return;
} while (false);
$l4 = $l6;
continue 1;
}
}
}
