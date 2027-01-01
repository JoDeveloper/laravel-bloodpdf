<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F523 {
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
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F65::run(($l3 + 56) & 0xFFFFFFFF, $l2);
$t0 = __loadI64($l3 + 72);
$l4 = $t0;
__storeI64($l3 + 168, $l4);
$t1 = __loadI64($l3 + 64);
$l5 = $t1;
__storeI64($l3 + 160, $l5);
$t2 = __loadI64($l3 + 56);
__storeI64($l3 + 152, $t2);
do {
do {
do {
$l5 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5;
$t3 = ($l5 === 0);
if ($t3) { break 1; }
do {
$t4 = __loadI64($l0 + 8);
$l4 = $t4;
$t5 = __ltu64($l1, $l4);
if ($t5) { break 1; }
do {
$t6 = __loadI64($l0 + 16);
$l6 = $t6;
$t7 = __ltu64($l1, $l6);
if ($t7) { break 1; }
$t8 = __loadI6432U($l0);
$l7 = __add64($l1, 1);
$l8 = $l6 << (1 & 63);
F78::run(($l3 + 32) & 0xFFFFFFFF, $t8, $l4, $l6, 48, (__ltu64($l8, $l7)) ? $l7 : $l8, 0, 1164100693);
$t9 = __loadI64($l3 + 32);
$l6 = $t9;
$t10 = __loadI64($l3 + 48);
__storeI64($l0 + 16, $t10);
__storeI32($l0 + 4, 0);
__storeI6432($l0, $l6);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = __ltu64($l1, $l4);
if ($t11) { break 2; }
$t12 = F74::run($l0, 48, 2047026429);
$l2 = $t12;
__storeI64($l2 + 4, 0);
__storeI32($l2, 1097345);
__storeI64($l2 + 12, 0);
__storeI32($l2 + 20, 0);
__storeI64($l2 + 28, 0);
__storeI32($l2 + 24, 1097345);
__storeI64($l2 + 36, 0);
__storeI32($l2 + 44, 0);
$t13 = __loadI64($l0 + 8);
$l4 = $t13;
continue 1;
}
} while (false);
do {
$t14 = __loadI32($l0);
$l9 = ($t14 + (__mul32((($l1 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t15 = __loadI64((($l9 + 40) & 0xFFFFFFFF));
$l4 = $t15;
$t16 = __loadI64((($l9 + 32) & 0xFFFFFFFF));
$t17 = !__ltu64(((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t16), $l5);
if ($t17) { break 1; }
$t18 = __loadI64($l3 + 168);
$l1 = $t18;
__storeI64($l3 + 120, $l1);
$t19 = __loadI64($l3 + 160);
__storeI64($l3 + 112, $t19);
$t20 = __loadI64($l3 + 152);
__storeI64($l3 + 104, $t20);
do {
do {
$t21 = ($l1 > 0);
if ($t21) { break 1; }
$t22 = ($l1 !== -5764607523034234880);
if ($t22) { break 2; }
} while (false);
F73::run(($l3 + 104) & 0xFFFFFFFF);
$t23 = __loadI64((($l9 + 40) & 0xFFFFFFFF));
$l4 = $t23;
} while (false);
$l2 = ($l9 + 24) & 0xFFFFFFFF;
do {
$t24 = ($l4 < 1);
if ($t24) { break 1; }
F64::run($l2);
} while (false);
$t25 = __loadI64($l3 + 120);
__storeI64($l2 + 16, $t25);
$t26 = __loadI64($l3 + 112);
__storeI64($l2 + 8, $t26);
$t27 = __loadI64($l3 + 104);
__storeI64($l2, $t27);
} while (false);
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t28 = !__ltu64($l1, $l5);
if ($t28) { break 1; }
$t29 = __loadI32($l3 + 152);
$t30 = __loadI64($l3 + 168);
$l10 = (($t30 < -6917529027641081856)) ? (($l3 + 152) & 0xFFFFFFFF) : $t29;
$l2 = ($l10 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t31 = ($l5 !== $l4);
if ($t31) { break 1; }
$l4 = $l5;
break 4;
} while (false);
$t32 = __loadI328U($l2);
$l0 = ($t32 + 4294967287) & 0xFFFFFFFF;
$t33 = ($l0 > 23);
if ($t33) { break 3; }
$t34 = ((((1 << ($l0 & 31)) & 0xFFFFFFFF) & 8388627) === 0);
if ($t34) { break 3; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l4 = __add64($l4, 1);
continue 1;
}
} while (false);
$t35 = __loadI64($l3 + 168);
$t36 = ($t35 >= 1);
if ($t36) { break 4; }
break 5;
} while (false);
$l6 = (__ltu64($l4, $l5)) ? $l5 : $l4;
$l2 = ($l10 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l1 = $l4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t37 = ($l6 !== $l1);
if ($t37) { break 1; }
$l1 = $l6;
break 3;
} while (false);
do {
$t38 = __loadI328U($l2);
$l0 = ($t38 + 4294967287) & 0xFFFFFFFF;
$t39 = ($l0 > 23);
if ($t39) { break 1; }
$t40 = ((1 << ($l0 & 31)) & 0xFFFFFFFF) & 8388627;
if ($t40) { break 3; }
} while (false);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l1 = __add64($l1, 1);
continue 1;
}
} while (false);
$t41 = !__ltu64($l4, $l1);
if ($t41) { continue 1; }
$t42 = __loadI64($l9 + 16);
$l6 = $t42;
$t43 = __loadI64($l9 + 8);
$t44 = !__ltu64(((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t43), (__sub64($l1, $l4)));
if ($t44) { continue 1; }
F524::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 152) & 0xFFFFFFFF, $l4, $l1, 0, 2047026429);
$t45 = __loadI64($l3 + 8);
$l6 = $t45;
__storeI64($l3 + 128, $l6);
$t46 = __loadI64($l3 + 24);
$l4 = $t46;
__storeI64($l3 + 144, $l4);
$t47 = __loadI64($l3 + 16);
$l7 = $t47;
__storeI64($l3 + 136, $l7);
__storeI64($l3 + 96, $l4);
__storeI64($l3 + 80, $l6);
__storeI64($l3 + 88, $l7);
do {
do {
$t48 = ($l4 > 0);
if ($t48) { break 1; }
$t49 = ($l4 !== -5764607523034234880);
if ($t49) { break 2; }
} while (false);
F73::run(($l3 + 80) & 0xFFFFFFFF);
} while (false);
do {
$t50 = ($l4 < 1);
if ($t50) { break 1; }
F64::run(($l3 + 128) & 0xFFFFFFFF);
} while (false);
do {
$t51 = __loadI64($l9 + 16);
$t52 = ($t51 < 1);
if ($t52) { break 1; }
F64::run($l9);
} while (false);
$t53 = __loadI64($l3 + 96);
__storeI64($l9 + 16, $t53);
$t54 = __loadI64($l3 + 88);
__storeI64($l9 + 8, $t54);
$t55 = __loadI64($l3 + 80);
__storeI64($l9, $t55);
continue 1;
}
} while (false);
$t56 = ($l4 < 1);
if ($t56) { break 2; }
} while (false);
F64::run(($l3 + 152) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
}
}
