<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1870 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l11 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1 & 255;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 2; } elseif ($t0 === 2) { break 3; } elseif ($t0 === 3) { break 4; } elseif ($t0 === 4) { break 6; } else { break 5; }
} while (false);
F1509::run($l11, $l10);
$l9 = __add64($l8, $l4);
$t1 = __ltu64($l9, $l8);
if ($t1) { break 6; }
$t2 = __ltu64($l3, $l9);
if ($t2) { break 6; }
$t3 = __loadI32($l11);
$t4 = __loadI64($l11 + 8);
F1309::run($t3, $t4, ($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l8);
$l12 = 0;
break 21;
} while (false);
$l6 = __sub64($l3, $l4);
$l6 = (__ltu64($l3, $l6)) ? 0 : $l6;
$l13 = __sub64(0, $l9);
$l12 = 0;
$l14 = (0 - (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = ($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l1 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l8 === $l4);
if ($t5) { break 21; }
$l2 = 0;
do {
$t6 = __ltu64($l4, $l9);
if ($t6) { break 1; }
$t7 = __loadI64($l10 + 8);
$t8 = !__ltu64((__add64($l13, $l4)), $t7);
if ($t8) { break 8; }
$t9 = __loadI32($l10);
$t10 = __loadI328U((((($t9 + $l14) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF));
$l2 = $t10;
} while (false);
$t11 = ($l6 === $l4);
if ($t11) { break 8; }
$t12 = __loadI64($l10 + 8);
$l3 = $t12;
$t13 = !__ltu64($l4, $l3);
if ($t13) { break 9; }
$t14 = __loadI328U((($l15 + $l1) & 0xFFFFFFFF));
$l7 = ($t14 + $l2) & 0xFFFFFFFF;
$t15 = __loadI32($l10);
$l2 = $t15;
do {
$t16 = __loadI64($l10 + 16);
$t17 = ($t16 !== 0);
if ($t17) { break 1; }
__storeI64($l11 + 88, 0);
__storeI64($l11 + 104, 0);
__storeI64($l11 + 96, $l3);
__storeI32($l11 + 88, $l2);
F1638::run(($l11 + 88) & 0xFFFFFFFF, $l3, $l3, 759633081);
$t18 = __loadI32($l11 + 88);
$l2 = $t18;
__storeI32($l10, $l2);
$t19 = __loadI64($l11 + 96);
__storeI64($l10 + 8, $t19);
$t20 = __loadI64($l11 + 104);
__storeI64($l10 + 16, $t20);
} while (false);
__storeI328((($l2 + $l1) & 0xFFFFFFFF), $l7);
$l4 = __add64($l4, 1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l9 = __sub64($l3, $l4);
$l9 = (__ltu64($l3, $l9)) ? 0 : $l9;
$l14 = ($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = 0;
$l15 = $l7 & 1;
$l1 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l8 === $l4);
if ($t21) { break 20; }
$l2 = 0;
do {
$t22 = ($l15 === 0);
if ($t22) { break 1; }
$t23 = !__ltu64($l4, $l6);
if ($t23) { break 10; }
$t24 = __loadI328U((($l5 + $l1) & 0xFFFFFFFF));
$l2 = $t24;
} while (false);
$t25 = ($l9 === $l4);
if ($t25) { break 10; }
$t26 = __loadI64($l10 + 8);
$l3 = $t26;
$t27 = !__ltu64($l4, $l3);
if ($t27) { break 11; }
$t28 = __loadI328U((($l14 + $l1) & 0xFFFFFFFF));
$l7 = ($t28 + $l2) & 0xFFFFFFFF;
$t29 = __loadI32($l10);
$l2 = $t29;
do {
$t30 = __loadI64($l10 + 16);
$t31 = ($t30 !== 0);
if ($t31) { break 1; }
__storeI64($l11 + 64, 0);
__storeI64($l11 + 80, 0);
__storeI64($l11 + 72, $l3);
__storeI32($l11 + 64, $l2);
F1638::run(($l11 + 64) & 0xFFFFFFFF, $l3, $l3, 759633081);
$t32 = __loadI32($l11 + 64);
$l2 = $t32;
__storeI32($l10, $l2);
$t33 = __loadI64($l11 + 72);
__storeI64($l10 + 8, $t33);
$t34 = __loadI64($l11 + 80);
__storeI64($l10 + 16, $t34);
} while (false);
__storeI328((($l2 + $l1) & 0xFFFFFFFF), $l7);
$l4 = __add64($l4, 1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l13 = __sub64($l3, $l4);
$l3 = (__ltu64($l3, $l13)) ? 0 : $l13;
$l16 = __sub64(0, $l9);
$l12 = 0;
$l17 = (0 - (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = ($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = $l7 & 1;
$l1 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t35 = ($l8 === $l4);
if ($t35) { break 19; }
$l7 = 0;
$l2 = 0;
do {
$t36 = __ltu64($l4, $l9);
if ($t36) { break 1; }
$t37 = __loadI64($l10 + 8);
$t38 = !__ltu64((__add64($l16, $l4)), $t37);
if ($t38) { break 12; }
$t39 = __loadI32($l10);
$t40 = __loadI328U((((($t39 + $l17) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF));
$l2 = $t40;
} while (false);
do {
$t41 = ($l15 === 0);
if ($t41) { break 1; }
$t42 = !__ltu64($l4, $l6);
if ($t42) { break 13; }
$t43 = __loadI328U((($l5 + $l1) & 0xFFFFFFFF));
$l7 = $t43;
} while (false);
$t44 = ($l3 === $l4);
if ($t44) { break 13; }
$t45 = __loadI64($l10 + 8);
$l13 = $t45;
$t46 = !__ltu64($l4, $l13);
if ($t46) { break 14; }
$t47 = __loadI328U((($l14 + $l1) & 0xFFFFFFFF));
$l7 = ($t47 + ((($l7 + $l2) & 0xFFFFFFFF) >> (1 & 31))) & 0xFFFFFFFF;
$t48 = __loadI32($l10);
$l2 = $t48;
do {
$t49 = __loadI64($l10 + 16);
$t50 = ($t49 !== 0);
if ($t50) { break 1; }
__storeI64($l11 + 40, 0);
__storeI64($l11 + 56, 0);
__storeI64($l11 + 48, $l13);
__storeI32($l11 + 40, $l2);
F1638::run(($l11 + 40) & 0xFFFFFFFF, $l13, $l13, 759633081);
$t51 = __loadI32($l11 + 40);
$l2 = $t51;
__storeI32($l10, $l2);
$t52 = __loadI64($l11 + 48);
__storeI64($l10 + 8, $t52);
$t53 = __loadI64($l11 + 56);
__storeI64($l10 + 16, $t53);
} while (false);
__storeI328((($l2 + $l1) & 0xFFFFFFFF), $l7);
$l4 = __add64($l4, 1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 32);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 270476);
$l12 = 1;
break 17;
} while (false);
$l13 = __sub64($l3, $l4);
$l3 = (__ltu64($l3, $l13)) ? 0 : $l13;
$l16 = __sub64(0, $l9);
$l1 = ($l9 & 0xFFFFFFFF);
$l18 = ($l5 - $l1) & 0xFFFFFFFF;
$l12 = 0;
$l19 = (0 - $l1) & 0xFFFFFFFF;
$l20 = ($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l21 = $l7 & 1;
$l1 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t54 = ($l8 === $l4);
if ($t54) { break 17; }
$l7 = 0;
$l2 = 0;
do {
$l14 = (int)(__ltu64($l4, $l9));
$t55 = $l14;
if ($t55) { break 1; }
$t56 = __loadI64($l10 + 8);
$t57 = !__ltu64((__add64($l16, $l4)), $t56);
if ($t57) { break 14; }
$t58 = __loadI32($l10);
$t59 = __loadI328U((((($t58 + $l19) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF));
$l2 = $t59;
} while (false);
do {
do {
$t60 = $l21;
if ($t60) { break 1; }
$l15 = 0;
break 2;
} while (false);
$t61 = !__ltu64($l4, $l6);
if ($t61) { break 15; }
$t62 = __loadI328U((($l5 + $l1) & 0xFFFFFFFF));
$l15 = $t62;
$t63 = $l14;
if ($t63) { break 1; }
$t64 = __loadI328U((($l18 + $l1) & 0xFFFFFFFF));
$l7 = $t64;
} while (false);
$t65 = ($l3 === $l4);
if ($t65) { break 15; }
$t66 = __loadI64($l10 + 8);
$l13 = $t66;
$t67 = !__ltu64($l4, $l13);
if ($t67) { break 16; }
$t68 = __loadI328U((($l20 + $l1) & 0xFFFFFFFF));
$l17 = $l15 & 255;
$l22 = $l2 & 255;
$l23 = $l7 & 255;
$l14 = ((($l17 + $l22) & 0xFFFFFFFF) - $l23) & 0xFFFFFFFF;
$l17 = ($l14 - $l17) & 0xFFFFFFFF;
$t69 = $l17;
$l17 = (__s32($l17) >> (31 & 31)) & 0xFFFFFFFF;
$l17 = (($t69 ^ $l17) - $l17) & 0xFFFFFFFF;
$l23 = ($l14 - $l23) & 0xFFFFFFFF;
$t70 = $l23;
$l23 = (__s32($l23) >> (31 & 31)) & 0xFFFFFFFF;
$l23 = (($t70 ^ $l23) - $l23) & 0xFFFFFFFF;
$l7 = (($l17 > $l23)) ? $l7 : $l15;
$l15 = ($l14 - $l22) & 0xFFFFFFFF;
$t71 = $l15;
$l15 = (__s32($l15) >> (31 & 31)) & 0xFFFFFFFF;
$l15 = (($t71 ^ $l15) - $l15) & 0xFFFFFFFF;
$l7 = ($t68 + ((($l15 > $l17)) ? $l7 : ((($l15 > $l23)) ? $l7 : $l2))) & 0xFFFFFFFF;
$t72 = __loadI32($l10);
$l2 = $t72;
do {
$t73 = __loadI64($l10 + 16);
$t74 = ($t73 !== 0);
if ($t74) { break 1; }
__storeI64($l11 + 16, 0);
__storeI64($l11 + 32, 0);
__storeI64($l11 + 24, $l13);
__storeI32($l11 + 16, $l2);
F1638::run(($l11 + 16) & 0xFFFFFFFF, $l13, $l13, 759633081);
$t75 = __loadI32($l11 + 16);
$l2 = $t75;
__storeI32($l10, $l2);
$t76 = __loadI64($l11 + 24);
__storeI64($l10 + 8, $t76);
$t77 = __loadI64($l11 + 32);
__storeI64($l10 + 16, $t77);
} while (false);
__storeI328((($l2 + $l1) & 0xFFFFFFFF), $l7);
$l4 = __add64($l4, 1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(379816540, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(379816540, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(379816540, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(379816540, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(379816540, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(379816540, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(379816540, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(379816540, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(379816540, 92);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(379816540, 108);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(379816540, 103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(379816540, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(379816540, 135);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(379816540, 157);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(379816540, 152);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l0, $l12);
$__bloodpdfEngineG0 = ($l11 + 112) & 0xFFFFFFFF;
}
}
