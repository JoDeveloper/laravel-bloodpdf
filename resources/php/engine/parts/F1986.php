<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1986 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l9 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
__storeI64($l9 + 136, 0);
__storeI64($l9 + 128, 0);
__storeI64($l9 + 120, 0);
__storeI64($l9 + 96, 0);
__storeI64($l9 + 104, 0);
__storeI64($l9 + 112, 0);
__storeI64($l9 + 88, 0);
$l10 = (__ltu64(1, $l5)) ? $l5 : 1;
$l11 = ($l1 + 1472) & 0xFFFFFFFF;
$l12 = ($l4 & 0xFFFFFFFF);
$l5 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l5 === $l3);
if ($t0) { break 6; }
$l13 = __add64($l5, 1);
do {
$t1 = __loadI32((($l2 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t1;
$t2 = (__s32($l14) > __s32(4294967294));
if ($t2) { break 1; }
F133::run(($l9 + 96) & 0xFFFFFFFF, $l14);
$l5 = $l13;
continue 2;
} while (false);
$t3 = __loadI64($l1 + 1624);
$l15 = $l14;
$t4 = !__ltu64($l15, $t3);
if ($t4) { break 5; }
$l5 = $l13;
do {
do {
$t5 = __loadI32($l1 + 1616);
$t6 = __loadI328U((((($t5 + (__mul32($l14, 28))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t7 = ($t6 + 4294967295) & 0xFFFFFFFF;
if ($t7 === 0) { break 2; } elseif ($t7 === 1) { break 1; } else { continue 3; }
} while (false);
F133::run(($l9 + 96) & 0xFFFFFFFF, $l14);
$l5 = $l13;
continue 2;
} while (false);
F816::run(($l9 + 8) & 0xFFFFFFFF, $l11, $l14);
$t8 = __loadI64($l9 + 24);
$l5 = $t8;
__storeI64($l9 + 80, $l5);
$t9 = __loadI64($l9 + 16);
__storeI64($l9 + 72, $t9);
$t10 = __loadI64($l9 + 8);
__storeI64($l9 + 64, $t10);
$t11 = F1183::run(($l9 + 64) & 0xFFFFFFFF);
$l16 = $t11;
do {
$t12 = ($l5 < 1);
if ($t12) { break 1; }
F64::run(($l9 + 64) & 0xFFFFFFFF);
} while (false);
$l5 = $l13;
$t13 = $l16 & 1;
if ($t13) { continue 1; }
$l16 = 0;
do {
$t14 = __loadI64($l1 + 1424);
$t15 = !__ltu64($l15, $t14);
if ($t15) { break 1; }
$t16 = __loadI32($l1 + 1416);
$t17 = __loadI32((($t16 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t17;
} while (false);
$t18 = __loadI64($l1 + 264);
$t19 = !__ltu64($l16, $t18);
if ($t19) { break 4; }
$l5 = $l13;
$t20 = __loadI32($l1 + 256);
$l17 = ($t20 + (__mul32($l16, 3128))) & 0xFFFFFFFF;
$t21 = __loadI328U($l17 + 3035);
$l16 = $t21;
$t22 = ($l16 === 20);
if ($t22) { continue 1; }
$l5 = $l13;
$t23 = __loadI328U($l17 + 3036);
$t24 = (($t23 & 6) === 2);
if ($t24) { continue 1; }
do {
$t25 = ($l16 === 14);
if ($t25) { break 1; }
F133::run(($l9 + 96) & 0xFFFFFFFF, $l14);
$l5 = $l13;
continue 2;
} while (false);
do {
$t26 = __loadI64($l9 + 104);
$l5 = $t26;
$t27 = ($l5 === 0);
if ($t27) { break 1; }
$t28 = __loadI32($l9 + 96);
$t29 = __loadI32($l6);
$t30 = __loadI64($l6 + 8);
F1987::run($l1, $t28, $l5, $l4, $t29, $t30, ($l9 + 88) & 0xFFFFFFFF, $l7, $l8, ($l9 + 120) & 0xFFFFFFFF);
__storeI64($l9 + 104, 0);
} while (false);
$t31 = F1988::run($l11, $l14, 1232960);
$l18 = $t31;
$l19 = 1;
do {
$t32 = F1989::run($l11, $l14, 1232720);
$l5 = $t32;
$t33 = (($l5 & 255) !== 1);
if ($t33) { break 1; }
$l19 = $l10;
$t34 = __ltu64($l5, 4294967296);
if ($t34) { break 1; }
$l5 = __shru64($l5, 32);
$l19 = ((__s32((($l5 & 0xFFFFFFFF))) > __s32(0))) ? $l5 : 1;
} while (false);
$t35 = __loadI64($l6 + 8);
$l15 = $t35;
$t36 = __loadI64($l9 + 88);
$l5 = $t36;
$l20 = (__ltu64($l5, $l15)) ? $l15 : $l5;
$t37 = __loadI32($l6);
$l21 = $t37;
$l16 = ($l21 + (((($l5 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t38 = ($l20 === $l5);
if ($t38) { break 1; }
$t39 = __loadI3216U($l16);
$t40 = $t39;
if ($t40) { break 2; }
$l20 = $l5;
} while (false);
$l22 = __add64($l20, $l18);
$l16 = (int)(__ltu64($l22, $l20));
do {
do {
$t41 = __ltu64($l19, 2);
if ($t41) { break 1; }
$t42 = $l16;
if ($t42) { break 5; }
do {
$t43 = !__ltu64($l15, $l22);
if ($t43) { break 1; }
F926::run($l6, __sub64($l22, $l15));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t44 = __loadI64($l6 + 8);
$l15 = $t44;
$t45 = !__ltu64($l15, $l22);
if ($t45) { break 2; }
$t46 = F74::run($l6, 2, 1133354655);
__storeI3216($t46, 0);
continue 1;
}
} while (false);
$t47 = __loadI32($l6);
$l21 = $t47;
} while (false);
$l5 = __sub64($l15, $l20);
$l15 = (__ltu64($l15, $l5)) ? 0 : $l5;
$l16 = ($l21 + (((($l20 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l23 = (((__ltu64($l19, 65535)) ? $l19 : 65535) & 0xFFFFFFFF);
$l21 = $l23 & 65535;
$l5 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t48 = ($l5 === 0);
if ($t48) { break 3; }
$t49 = ($l15 === 0);
if ($t49) { break 8; }
do {
$t50 = __loadI3216U($l16);
$t51 = ($t50 >= $l21);
if ($t51) { break 1; }
__storeI3216($l16, $l23);
} while (false);
$l5 = __add64($l5, -1);
$l15 = __add64($l15, -1);
$l16 = ($l16 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t52 = $l16;
if ($t52) { break 7; }
} while (false);
do {
$t53 = __loadI64($l7);
$t54 = !__ltu64($t53, $l22);
if ($t54) { break 1; }
__storeI64($l7, $l22);
} while (false);
__storeI6416($l9 + 56, $l18);
__storeI6432($l9 + 40, $l20);
__storeI32($l9 + 36, $l14);
__storeI328($l9 + 61, 0);
__storeI32($l9 + 44, $l12);
__storeI64($l9 + 48, 0);
$t55 = __loadI328U($l17 + 3058);
__storeI328($l9 + 60, $t55);
__storeI6416($l9 + 58, (__ltu64($l19, 65535)) ? $l19 : 65535);
F1869::run(($l9 + 120) & 0xFFFFFFFF, ($l9 + 36) & 0xFFFFFFFF);
__storeI64($l9 + 88, $l22);
$l5 = $l13;
continue 4;
} while (false);
$l16 = ($l16 + 2) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
break;
}
F45::run(566677327, 193);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(566677327, 237);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(566677327, 253);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(566677327, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(566677327, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t56 = __loadI64($l9 + 104);
$l5 = $t56;
$t57 = ($l5 === 0);
if ($t57) { break 1; }
$t58 = __loadI32($l9 + 96);
$l14 = $t58;
$t59 = __loadI32($l6);
$t60 = __loadI64($l6 + 8);
F1987::run($l1, $l14, $l5, $l4, $t59, $t60, ($l9 + 88) & 0xFFFFFFFF, $l7, $l8, ($l9 + 120) & 0xFFFFFFFF);
$t61 = __loadI64($l9 + 112);
$t62 = (((int)(($t61 === 0))) === 0);
if ($t62) { break 2; }
break 3;
} while (false);
$t63 = __loadI64($l9 + 112);
$t64 = ($t63 === 0);
if ($t64) { break 2; }
$t65 = __loadI32($l9 + 96);
$l14 = $t65;
} while (false);
F85::run($l14);
} while (false);
$t66 = __loadI32($l6);
$l14 = $t66;
$t67 = __loadI64($l6 + 8);
$l5 = $t67;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t68 = ($l5 === 0);
if ($t68) { break 2; }
do {
$t69 = __loadI3216U($l14);
$l1 = $t69;
$t70 = ($l1 === 0);
if ($t70) { break 1; }
__storeI3216($l14, ($l1 + 4294967295) & 0xFFFFFFFF);
} while (false);
$l5 = __add64($l5, -1);
$l14 = ($l14 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t71 = __loadI64($l9 + 136);
__storeI64($l0 + 16, $t71);
$t72 = __loadI64($l9 + 128);
__storeI64($l0 + 8, $t72);
$t73 = __loadI64($l9 + 120);
__storeI64($l0, $t73);
$__bloodpdfEngineG0 = ($l9 + 144) & 0xFFFFFFFF;
}
}
