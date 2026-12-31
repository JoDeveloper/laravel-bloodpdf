<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F740 {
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
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l8 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
do {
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
$t3 = F724::run($l1, $l2, __add64($l3, 4));
$l9 = $t3;
$t4 = F724::run($l1, $l2, __add64($l3, 6));
$l10 = $t4;
do {
do {
$l11 = __add64($l3, ($l9 & 65535));
$l12 = __add64($l11, 2);
$t5 = __ltu64($l4, $l12);
if ($t5) { break 1; }
$l13 = __add64($l3, ($l10 & 65535));
$l14 = __add64($l13, 2);
$t6 = !__ltu64($l4, $l14);
if ($t6) { break 2; }
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
$l3 = 0;
do {
$t7 = F724::run($l1, $l2, $l11);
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
$t10 = F723::run($l1, $l2, __add64($l3, -4));
$l9 = $t10;
$t11 = F724::run($l1, $l2, $l3);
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
$t12 = F724::run($l1, $l2, $l13);
$l5 = $t12;
$l12 = $l5 & 65535;
$t13 = !__ltu64($l4, (__add64((__mul64($l12, 6)), $l14)));
if ($t13) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
do {
do {
do {
do {
do {
$t14 = ($l3 === 0);
if ($t14) { break 1; }
$t15 = !__ltu64($l4, (__add64($l3, 2)));
if ($t15) { break 2; }
} while (false);
$t16 = (($l15 & 65535) === 0);
if ($t16) { break 2; }
$l12 = 0;
$l19 = 0;
break 3;
} while (false);
$l12 = 0;
$l19 = 0;
$t17 = F724::run($l1, $l2, $l3);
$l9 = $t17;
$t18 = (($l9 & 65535) === 0);
if ($t18) { break 2; }
$l3 = __add64($l3, ($l9 & 65535));
$l16 = __add64($l3, 6);
$t19 = __ltu64($l4, $l16);
if ($t19) { break 2; }
$l20 = 0;
$t20 = F724::run($l1, $l2, __add64($l3, 4));
$l17 = $t20 & 65535;
$t21 = __ltu64($l4, (__add64(($l17 << (1 & 63)), $l16)));
if ($t21) { break 3; }
$l19 = 0;
$l20 = 0;
$l9 = 0;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t22 = ($l17 !== $l3);
if ($t22) { break 1; }
$l12 = $l17;
break 5;
} while (false);
$t23 = F724::run($l1, $l2, $l16);
$l10 = $t23;
do {
$t24 = __ltu64($l3, $l20);
if ($t24) { break 1; }
F68::run(($l8 + 80) & 0xFFFFFFFF, $l19, $l3, $l20, 2, 1708200981);
$t25 = __loadI32($l8 + 80);
$l19 = $t25;
$t26 = __loadI64($l8 + 88);
$l20 = $t26;
} while (false);
__storeI3216((($l19 + $l9) & 0xFFFFFFFF), $l10);
$l3 = __add64($l3, 1);
$l16 = __add64($l16, 2);
$l9 = ($l9 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l19 = 0;
$l20 = 0;
$l9 = 0;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l12 === $l3);
if ($t27) { break 3; }
do {
$t28 = __ltu64($l3, $l20);
if ($t28) { break 1; }
F68::run(($l8 + 64) & 0xFFFFFFFF, $l19, $l3, $l20, 2, 1708200981);
$t29 = __loadI32($l8 + 64);
$l19 = $t29;
$t30 = __loadI64($l8 + 72);
$l20 = $t30;
} while (false);
__storeI3216((($l19 + $l9) & 0xFFFFFFFF), ($l3 & 0xFFFFFFFF));
$l3 = __add64($l3, 1);
$l9 = ($l9 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l20 = 0;
} while (false);
$l11 = __add64($l7, 1);
$l7 = __add64($l13, 6);
$l18 = 0;
$l21 = 0;
$l22 = $l5 & 65535;
$l23 = 0;
$l16 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l16 === $l12);
if ($t31) { break 2; }
$l9 = ($l16 & 0xFFFFFFFF);
$l16 = __add64($l16, 1);
$t32 = __loadI3216U((($l19 + (($l9 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t32;
$t33 = ($l9 >= $l22);
if ($t33) { continue 1; }
$l17 = __mul64($l9, 6);
$t34 = F723::run($l1, $l2, __add64($l17, $l14));
$l15 = $t34;
$l3 = $l11;
$l9 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = ($l9 + 4) & 0xFFFFFFFF;
$l3 = __add64($l3, -1);
$t35 = ($l3 === 0);
if ($t35) { continue 2; }
$t36 = __loadI32($l9);
$l5 = $t36;
$l9 = $l10;
$t37 = ($l15 !== $l5);
if ($t37) { continue 1; }
break;
}
$t38 = F724::run($l1, $l2, __add64($l7, $l17));
$l17 = __add64($l13, ($t38 & 65535));
$l3 = __add64($l17, 4);
$t39 = __ltu64($l4, $l3);
if ($t39) { continue 1; }
$t40 = F724::run($l1, $l2, __add64($l17, 2));
$l17 = $t40 & 65535;
$t41 = __ltu64($l4, (__add64(($l17 << (1 & 63)), $l3)));
if ($t41) { continue 1; }
$l9 = ((($l18 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = ($l17 === 0);
if ($t42) { continue 2; }
$t43 = F724::run($l1, $l2, $l3);
$l10 = $t43;
do {
$t44 = __ltu64($l18, $l23);
if ($t44) { break 1; }
F68::run(($l8 + 48) & 0xFFFFFFFF, $l21, $l18, $l23, 2, 1708200981);
$t45 = __loadI32($l8 + 48);
$l21 = $t45;
$t46 = __loadI64($l8 + 56);
$l23 = $t46;
} while (false);
__storeI3216((($l21 + $l9) & 0xFFFFFFFF), $l10);
$l17 = __add64($l17, -1);
$l3 = __add64($l3, 2);
$l9 = ($l9 + 2) & 0xFFFFFFFF;
$l18 = __add64($l18, 1);
continue 1;
}
break;
}
} while (false);
do {
$t47 = ($l20 === 0);
if ($t47) { break 1; }
F70::run($l19);
} while (false);
do {
$t48 = __ltu64($l18, 2);
if ($t48) { break 1; }
$l9 = 0;
$l3 = 0;
F138::run(($l8 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l18, 0, 1708200981);
$t49 = __loadI32($l8 + 24);
$l5 = $t49;
$t50 = __loadI64($l8 + 40);
$l16 = $t50;
$l10 = $l21;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t51 = ($l18 === $l3);
if ($t51) { break 2; }
$t52 = __loadI6416U($l10);
$l2 = $t52;
do {
$t53 = __ltu64($l3, $l16);
if ($t53) { break 1; }
F68::run(($l8 + 8) & 0xFFFFFFFF, $l5, $l3, $l16, 8, 1708200981);
$t54 = __loadI32($l8 + 8);
$l5 = $t54;
$t55 = __loadI64($l8 + 16);
$l16 = $t55;
} while (false);
__storeI64((($l5 + $l9) & 0xFFFFFFFF), $l2);
$l3 = __add64($l3, 1);
$l10 = ($l10 + 2) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F735::run($l5, $l18);
$t56 = __loadI64($l5);
__storeI6416($l21, $t56);
$l2 = 1;
$l3 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l5 + (((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l1 = ($l21 + (((($l2 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l15 = ($l1 + 4294967294) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t57 = ($l18 === $l3);
if ($t57) { break 2; }
$l3 = __add64($l3, 1);
$t58 = __loadI3216U($l9);
$l10 = $t58;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$t59 = __loadI3216U($l15);
$t60 = ($l10 === $t59);
if ($t60) { continue 1; }
break;
}
$t61 = ($l2 === $l18);
if ($t61) { break 5; }
__storeI3216($l1, $l10);
$l2 = __add64($l2, 1);
continue 2;
} while (false);
break;
}
do {
$t62 = ($l16 === 0);
if ($t62) { break 1; }
F70::run($l5);
} while (false);
$l18 = (__ltu64($l2, $l18)) ? $l2 : $l18;
} while (false);
__storeI64($l0 + 16, $l23);
__storeI64($l0 + 8, $l18);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l21);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 96) & 0xFFFFFFFF;
return;
} while (false);
F41::run(854100490, 380);
throw new \RuntimeException('wasm trap: unreachable');
}
}
