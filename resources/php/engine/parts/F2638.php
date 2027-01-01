<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2638 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l4 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
do {
do {
do {
$t0 = __loadI64($l2 + 16);
$l5 = $t0;
$t1 = __loadI64($l2 + 8);
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t1;
$t2 = __ltu64($l6, 2);
if ($t2) { break 1; }
$t3 = __loadI64($l3 + 16);
$l7 = $t3;
$t4 = __loadI64($l3 + 8);
$l8 = (($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t4;
$t5 = !__ltu64($l6, $l8);
if ($t5) { break 1; }
do {
$t6 = __loadI64($l1 + 16);
$l9 = $t6;
$t7 = __loadI64($l1 + 8);
$l10 = (int)(($l9 < -6917529027641081856));
$l11 = ($l10) ? ((__shru64($l9, 56)) & 31) : $t7;
$t8 = !__ltu64($l11, $l6);
if ($t8) { break 1; }
$t9 = __loadI64($l1 + 16);
$l5 = $t9;
__storeI64($l4 + 120, $l5);
$t10 = __loadI64($l1 + 8);
__storeI64($l4 + 112, $t10);
$t11 = __loadI64($l1);
__storeI64($l4 + 104, $t11);
do {
do {
$t12 = ($l5 > 0);
if ($t12) { break 1; }
$t13 = ($l5 !== -5764607523034234880);
if ($t13) { break 2; }
} while (false);
F73::run(($l4 + 104) & 0xFFFFFFFF);
$t14 = __loadI64($l4 + 120);
$l5 = $t14;
} while (false);
$t15 = __loadI64($l4 + 112);
$l9 = $t15;
$t16 = __loadI32($l4 + 108);
$l1 = $t16;
$t17 = __loadI32($l4 + 104);
$l3 = $t17;
break 7;
} while (false);
do {
$t18 = __loadI32($l1);
$l10 = ($l10) ? $l1 : $t18;
$t19 = __loadI32($l2);
$l2 = (($l5 < -6917529027641081856)) ? $l2 : $t19;
$t20 = F2642::run($l10, $l11, $l2, $l6, 0);
$l12 = $t20;
$t21 = ($l12 !== $l11);
if ($t21) { break 1; }
$t22 = __loadI64($l1 + 16);
$l5 = $t22;
__storeI64($l4 + 96, $l5);
$t23 = __loadI64($l1 + 8);
__storeI64($l4 + 88, $t23);
$t24 = __loadI64($l1);
__storeI64($l4 + 80, $t24);
do {
do {
$t25 = ($l5 > 0);
if ($t25) { break 1; }
$t26 = ($l5 !== -5764607523034234880);
if ($t26) { break 2; }
} while (false);
F73::run(($l4 + 80) & 0xFFFFFFFF);
$t27 = __loadI64($l4 + 96);
$l5 = $t27;
} while (false);
$t28 = __loadI64($l4 + 88);
$l9 = $t28;
$t29 = __loadI32($l4 + 84);
$l1 = $t29;
$t30 = __loadI32($l4 + 80);
$l3 = $t30;
break 7;
} while (false);
__storeI64($l4 + 152, 0);
__storeI64($l4 + 160, 0);
__storeI64($l4 + 168, 0);
$t31 = __ltu64(23, $l8);
if ($t31) { break 4; }
$t32 = !__ltu64($l11, 24);
if ($t32) { break 4; }
$l9 = __add64($l12, $l8);
$t33 = __ltu64(23, $l9);
if ($t33) { break 4; }
$t34 = __loadI32($l3);
$l13 = $t34;
__storeI64($l4 + 144, 0);
__storeI64($l4 + 136, 0);
__storeI64($l4 + 128, 0);
F2640::run(($l4 + 128) & 0xFFFFFFFF, 0, $l10, $l11, 0, $l12);
$l13 = (($l7 < -6917529027641081856)) ? $l3 : $l13;
F2640::run(($l4 + 128) & 0xFFFFFFFF, $l12, $l13, $l8, 0, $l8);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l5 = __add64($l12, $l6);
$t35 = F2642::run($l10, $l11, $l2, $l6, $l5);
$l12 = $t35;
$l7 = __sub64($l12, $l5);
$t36 = __ltu64((__sub64(23, $l9)), $l7);
if ($t36) { break 1; }
F2640::run(($l4 + 128) & 0xFFFFFFFF, $l9, $l10, $l11, $l5, $l7);
$l9 = __add64($l7, $l9);
$t37 = ($l12 === $l11);
if ($t37) { break 4; }
$t38 = !__ltu64((__sub64(23, $l9)), $l8);
if ($t38) { break 2; }
$l5 = $l12;
} while (false);
F97::run(($l4 + 56) & 0xFFFFFFFF, __add64($l11, $l8));
$t39 = __loadI64($l4 + 72);
__storeI64($l4 + 168, $t39);
$t40 = __loadI64($l4 + 64);
__storeI64($l4 + 160, $t40);
$t41 = __loadI64($l4 + 56);
__storeI64($l4 + 152, $t41);
$t42 = !__ltu64($l9, 25);
if ($t42) { break 6; }
F214::run(($l4 + 152) & 0xFFFFFFFF, ($l4 + 128) & 0xFFFFFFFF, $l9);
break 8;
} while (false);
F2640::run(($l4 + 128) & 0xFFFFFFFF, $l9, $l13, $l8, 0, $l8);
$l9 = __add64($l9, $l8);
continue 1;
}
} while (false);
$t43 = !__ltu64($l9, 25);
if ($t43) { break 2; }
F645::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 128) & 0xFFFFFFFF, $l9, 890112709);
$t44 = __loadI64($l4 + 24);
$l5 = $t44;
$t45 = __loadI64($l4 + 16);
$l9 = $t45;
$t46 = __loadI32($l4 + 12);
$l1 = $t46;
$t47 = __loadI32($l4 + 8);
$l3 = $t47;
break 6;
} while (false);
F49::run(445056354);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(445056354, 170);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(445056354, 183);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F97::run(($l4 + 32) & 0xFFFFFFFF, $l11);
$t48 = __loadI64($l4 + 48);
__storeI64($l4 + 168, $t48);
$t49 = __loadI64($l4 + 40);
__storeI64($l4 + 160, $t49);
$t50 = __loadI64($l4 + 32);
__storeI64($l4 + 152, $t50);
F2643::run(($l4 + 152) & 0xFFFFFFFF, $l1, 0, $l12);
F189::run(($l4 + 152) & 0xFFFFFFFF, $l3);
$l5 = __add64($l12, $l6);
} while (false);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t51 = F2642::run($l10, $l11, $l2, $l6, $l5);
$l9 = $t51;
$t52 = ($l9 !== $l11);
if ($t52) { break 1; }
F2643::run(($l4 + 152) & 0xFFFFFFFF, $l1, $l5, __sub64($l11, $l5));
$t53 = __loadI32($l4 + 152);
$l1 = $t53;
$t54 = __loadI64($l4 + 168);
$l5 = $t54;
$t55 = __loadI64($l4 + 160);
$l9 = $t55;
$t56 = ($l9 === 0);
if ($t56) { break 3; }
$l3 = $l1;
break 4;
} while (false);
F2643::run(($l4 + 152) & 0xFFFFFFFF, $l1, $l5, __sub64($l9, $l5));
F189::run(($l4 + 152) & 0xFFFFFFFF, $l3);
$l5 = __add64($l9, $l6);
continue 1;
}
} while (false);
$l10 = (int)(($l5 === 0));
$l3 = 0;
$l5 = 0;
$t57 = $l10;
if ($t57) { break 1; }
F85::run($l1);
} while (false);
$l1 = 0;
} while (false);
__storeI32($l0, $l3);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l9);
__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l4 + 176) & 0xFFFFFFFF;
}
}
