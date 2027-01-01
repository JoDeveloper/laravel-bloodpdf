<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F281 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l8 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__storeI64($l8 + 88, 0);
__storeI64($l8 + 80, 0);
__storeI64($l8 + 72, 0);
do {
do {
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = __ltu64($l2, $l4);
if ($t1) { break 1; }
$t2 = !__ltu64($l4, (__add64($l3, 10)));
if ($t2) { break 2; }
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
$t3 = F259::run($l1, $l2, __add64($l3, 4));
$l9 = $t3;
$t4 = F259::run($l1, $l2, __add64($l3, 6));
$l10 = $t4;
do {
do {
do {
$l11 = __add64($l3, ($l9 & 65535));
$l12 = __add64($l11, 2);
$t5 = __ltu64($l4, $l12);
if ($t5) { break 1; }
$l13 = __add64($l3, ($l10 & 65535));
$l14 = __add64($l13, 2);
$t6 = __ltu64($l4, $l14);
if ($t6) { break 1; }
$l3 = 0;
do {
$t7 = F259::run($l1, $l2, $l11);
$l15 = $t7;
$l16 = $l15 & 65535;
$t8 = __ltu64($l4, (__add64((__mul64($l16, 6)), $l12)));
if ($t8) { break 1; }
$l3 = __add64($l11, 6);
$l12 = 0;
$l17 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l16 === 0);
if ($t9) { break 2; }
$t10 = F258::run($l1, $l2, __add64($l3, -4));
$l9 = $t10;
$t11 = F259::run($l1, $l2, $l3);
$l18 = __add64($l11, ($t11 & 65535));
$l10 = (int)(($l9 === $l5));
$l17 = ($l10) ? $l18 : $l17;
$l12 = ($l10) ? $l12 : ((($l9 !== 1145457748)) ? $l12 : $l18);
$l16 = __add64($l16, -1);
$l3 = __add64($l3, 6);
continue 1;
}
} while (false);
$l3 = (($l17 === 0)) ? $l12 : $l17;
} while (false);
do {
$t12 = F259::run($l1, $l2, $l13);
$l10 = $t12;
$l16 = $l10 & 65535;
$t13 = !__ltu64($l4, (__add64((__mul64($l16, 6)), $l14)));
if ($t13) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 5;
} while (false);
__storeI64($l8 + 64, 0);
__storeI64($l8 + 56, 0);
__storeI64($l8 + 48, 0);
do {
do {
do {
$t14 = ($l3 === 0);
if ($t14) { break 1; }
$t15 = !__ltu64($l4, (__add64($l3, 2)));
if ($t15) { break 2; }
} while (false);
$t16 = $l15 & 65535;
if ($t16) { break 2; }
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = ($l16 === $l3);
if ($t17) { break 3; }
$t18 = F74::run(($l8 + 48) & 0xFFFFFFFF, 2, 1708200981);
__storeI6416($t18, $l3);
$l3 = __add64($l3, 1);
continue 1;
}
} while (false);
$t19 = F259::run($l1, $l2, $l3);
$l9 = $t19;
$t20 = (($l9 & 65535) === 0);
if ($t20) { break 1; }
$l16 = __add64($l3, ($l9 & 65535));
$l3 = __add64($l16, 6);
$t21 = __ltu64($l4, $l3);
if ($t21) { break 1; }
$t22 = F259::run($l1, $l2, __add64($l16, 4));
$l16 = $t22 & 65535;
$t23 = __ltu64($l4, (__add64(($l16 << (1 & 63)), $l3)));
if ($t23) { break 1; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = ($l16 === 0);
if ($t24) { break 2; }
$t25 = F259::run($l1, $l2, $l3);
$l9 = $t25;
$t26 = F74::run(($l8 + 48) & 0xFFFFFFFF, 2, 1708200981);
__storeI3216($t26, $l9);
$l16 = __add64($l16, -1);
$l3 = __add64($l3, 2);
continue 1;
}
} while (false);
$l18 = __add64($l7, 1);
$l11 = __add64($l13, 6);
$l7 = __add64($l13, 4);
$l12 = 0;
$t27 = __loadI32($l8 + 48);
$l19 = $t27;
$t28 = __loadI64($l8 + 56);
$l17 = $t28;
$l20 = $l10 & 65535;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = ($l12 === $l17);
if ($t29) { break 2; }
$l9 = ($l12 & 0xFFFFFFFF);
$l12 = __add64($l12, 1);
$t30 = __loadI3216U((($l19 + (($l9 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t30;
$t31 = ($l9 >= $l20);
if ($t31) { continue 1; }
$l16 = __mul64($l9, 6);
$t32 = F258::run($l1, $l2, __add64($l16, $l14));
$l15 = $t32;
$l3 = $l18;
$l9 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = ($l9 + 4) & 0xFFFFFFFF;
$l3 = __add64($l3, -1);
$t33 = ($l3 === 0);
if ($t33) { continue 2; }
$t34 = __loadI32($l9);
$l5 = $t34;
$l9 = $l10;
$t35 = ($l15 !== $l5);
if ($t35) { continue 1; }
break;
}
$t36 = F259::run($l1, $l2, __add64($l11, $l16));
$l16 = $t36 & 65535;
$l3 = __add64($l7, $l16);
$t37 = __ltu64($l4, $l3);
if ($t37) { continue 1; }
$t38 = F259::run($l1, $l2, __add64($l14, $l16));
$l16 = $t38 & 65535;
$t39 = __ltu64($l4, (__add64(($l16 << (1 & 63)), $l3)));
if ($t39) { continue 1; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t40 = ($l16 === 0);
if ($t40) { continue 2; }
$t41 = F259::run($l1, $l2, $l3);
$l9 = $t41;
$t42 = F74::run(($l8 + 72) & 0xFFFFFFFF, 2, 1708200981);
__storeI3216($t42, $l9);
$l16 = __add64($l16, -1);
$l3 = __add64($l3, 2);
continue 1;
}
break;
}
} while (false);
do {
$t43 = __loadI64($l8 + 64);
$t44 = ($t43 === 0);
if ($t44) { break 1; }
F85::run($l19);
} while (false);
do {
$t45 = __loadI64($l8 + 80);
$l16 = $t45;
$t46 = __ltu64($l16, 2);
if ($t46) { break 1; }
F78::run($l8, 0, 0, 0, 8, $l16, 0, 1708200981);
__storeI64($l8 + 32, 0);
__storeI32($l8 + 28, 0);
$t47 = __loadI64($l8 + 16);
__storeI64($l8 + 40, $t47);
$t48 = __loadI64($l8);
__storeI6432($l8 + 24, $t48);
$l3 = $l16;
$t49 = __loadI32($l8 + 72);
$l1 = $t49;
$l9 = $l1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t50 = ($l3 === 0);
if ($t50) { break 2; }
$t51 = __loadI6416U($l9);
$l2 = $t51;
$t52 = F74::run(($l8 + 24) & 0xFFFFFFFF, 8, 1708200981);
__storeI64($t52, $l2);
$l3 = __add64($l3, -1);
$l9 = ($l9 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t53 = __loadI32($l8 + 24);
$l15 = $t53;
$t54 = __loadI64($l8 + 32);
$l2 = $t54;
F276::run($l15, $l2);
$t55 = ($l2 === 0);
if ($t55) { break 3; }
$t56 = __loadI64($l15);
__storeI6416($l1, $t56);
$l12 = 1;
$l3 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l15 + (((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l19 = ($l1 + (((($l12 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = ($l19 + 4294967294) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t57 = ($l2 === $l3);
if ($t57) { break 2; }
$l3 = __add64($l3, 1);
$t58 = __loadI3216U($l9);
$l10 = $t58;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$t59 = __loadI3216U($l5);
$t60 = ($l10 === $t59);
if ($t60) { continue 1; }
break;
}
$t61 = ($l12 === $l16);
if ($t61) { break 6; }
__storeI3216($l19, $l10);
$l12 = __add64($l12, 1);
continue 2;
} while (false);
break;
}
do {
$t62 = __loadI64($l8 + 40);
$t63 = ($t62 === 0);
if ($t63) { break 1; }
F85::run($l15);
} while (false);
$t64 = !__ltu64($l12, $l16);
if ($t64) { break 1; }
__storeI64($l8 + 80, $l12);
} while (false);
$t65 = __loadI64($l8 + 88);
__storeI64($l0 + 16, $t65);
$t66 = __loadI64($l8 + 80);
__storeI64($l0 + 8, $t66);
$t67 = __loadI64($l8 + 72);
__storeI64($l0, $t67);
break 4;
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 3;
} while (false);
F48::run(854100490, 356);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(854100490, 380);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l8 + 96) & 0xFFFFFFFF;
}
}
