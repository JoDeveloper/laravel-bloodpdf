<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1988 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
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
$l5 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = __loadI64($l0 + 16);
$l6 = $t0;
$t1 = __loadI64($l0 + 8);
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? ((__shru64($l6, 56)) & 31) : $t1;
$l9 = (__ltu64($l1, $l8)) ? $l8 : $l1;
$l6 = (__ltu64($l1, $l2)) ? $l2 : $l1;
$t2 = __loadI32($l0);
$l10 = ($l7) ? $l0 : $t2;
$l7 = ($l1 & 0xFFFFFFFF);
$l0 = ($l10 + $l7) & 0xFFFFFFFF;
$l11 = $l1;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l6 === $l11);
if ($t3) { break 2; }
$t4 = ($l9 === $l11);
if ($t4) { break 7; }
$t5 = __loadI328U($l0);
$t6 = ($t5 === 38);
if ($t6) { break 3; }
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l11 = __add64($l11, 1);
continue 1;
}
} while (false);
$t7 = !__ltu64($l1, $l2);
if ($t7) { break 6; }
$t8 = __ltu64($l8, $l2);
if ($t8) { break 4; }
$l0 = ($l10 + $l7) & 0xFFFFFFFF;
$t9 = __loadI328S($l0);
$t10 = (__s32($t9) <= __s32(4294967231));
if ($t10) { break 3; }
do {
$t11 = ($l2 === $l8);
if ($t11) { break 1; }
$t12 = __loadI328S((($l10 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t13 = (__s32($t12) <= __s32(4294967231));
if ($t13) { break 3; }
} while (false);
__storeI64($l5 + 88, -5764607523034234880);
__storeI32($l5 + 76, 0);
__storeI32($l5 + 72, $l0);
__storeI64($l5 + 80, __sub64($l2, $l1));
F89::run($l4, ($l5 + 72) & 0xFFFFFFFF);
break 6;
} while (false);
do {
do {
do {
$t14 = !__ltu64($l1, $l11);
if ($t14) { break 1; }
$t15 = __ltu64($l8, $l11);
if ($t15) { break 3; }
$l0 = ($l10 + $l7) & 0xFFFFFFFF;
$t16 = __loadI328S($l0);
$t17 = (__s32($t16) <= __s32(4294967231));
if ($t17) { break 2; }
__storeI64($l5 + 64, -5764607523034234880);
__storeI32($l5 + 52, 0);
__storeI32($l5 + 48, $l0);
__storeI64($l5 + 56, __sub64($l11, $l1));
F89::run($l4, ($l5 + 48) & 0xFFFFFFFF);
} while (false);
$l12 = ($l10 + 1) & 0xFFFFFFFF;
$l13 = $l3 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = $l11;
$t18 = !__ltu64($l6, $l2);
if ($t18) { break 8; }
do {
do {
$t19 = !__ltu64($l6, $l8);
if ($t19) { break 1; }
do {
$l7 = ($l6 & 0xFFFFFFFF);
$t20 = __loadI328U((($l10 + $l7) & 0xFFFFFFFF));
$l0 = $t20;
$t21 = ($l0 === 38);
if ($t21) { break 1; }
F88::run($l4, $l0);
$l11 = __add64($l6, 1);
continue 4;
} while (false);
$l11 = __add64($l6, 1);
$l9 = __add64($l6, 2);
$t22 = !__ltu64($l9, $l2);
if ($t22) { break 2; }
do {
$t23 = !__ltu64($l11, $l8);
if ($t23) { break 1; }
do {
do {
do {
do {
$l3 = ($l10 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t24 = __loadI328U($l3);
$l0 = $t24;
$t25 = ($l0 !== 35);
if ($t25) { break 1; }
$t26 = !__ltu64($l9, $l8);
if ($t26) { break 4; }
$t27 = __loadI328U((($l10 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l3 = ($t27 + 4294967208) & 0xFFFFFFFF;
$l14 = ($l3 & 223) ? $l9 : (__add64($l6, 3));
$l1 = (__ltu64($l8, $l14)) ? $l14 : $l8;
$l9 = (__ltu64($l2, $l14)) ? $l14 : $l2;
$l7 = ($l10 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l0 = 0;
$l15 = ($l3 & 4294967263) & 255;
$l16 = 0;
$l6 = $l14;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t28 = ($l9 === $l6);
if ($t28) { break 1; }
$t29 = ($l1 === $l6);
if ($t29) { break 11; }
$t30 = __loadI328U($l7);
$l17 = $t30;
$l3 = ($l17 + 4294967248) & 0xFFFFFFFF;
do {
do {
$t31 = $l15;
if ($t31) { break 1; }
$t32 = (($l3 & 255) < 10);
if ($t32) { break 4; }
do {
$t33 = (((($l17 + 4294967199) & 0xFFFFFFFF) & 255) >= 6);
if ($t33) { break 1; }
$l18 = ((($l17 + 4294967209) & 0xFFFFFFFF)) & 255;
break 6;
} while (false);
$l18 = ((((($l17 + 4294967231) & 0xFFFFFFFF) & 255) < 6)) ? (((((($l17 + 4294967241) & 0xFFFFFFFF)) & 255) << (32 & 63)) | 1) : 0;
$t34 = (($l18 & 1) === 0);
if ($t34) { break 2; }
$l18 = __shru64($l18, 32);
break 5;
} while (false);
$l3 = $l3 & 255;
$t35 = ($l3 < 10);
if ($t35) { break 5; }
} while (false);
$l9 = $l6;
} while (false);
$t36 = !__ltu64($l14, $l9);
if ($t36) { break 14; }
$l7 = 65533;
$t37 = ($l16 | ((int)(($l0 === 0)))) & 1;
if ($t37) { break 7; }
$t38 = (($l0 & 4294967264) === 128);
if ($t38) { break 6; }
$l7 = $l0;
break 7;
} while (false);
$l18 = $l3 & 255;
} while (false);
$l3 = (int)(($l0 > 1114111));
$l0 = ($l3) ? $l0 : (((($l0 << (4 & 31)) & 0xFFFFFFFF) + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l16 = $l3 | $l16;
break 2;
} while (false);
$t39 = ((__mul32($l0, 10)) + $l3) & 0xFFFFFFFF;
$l3 = (int)(($l0 > 1114111));
$l0 = ($l3) ? $l0 : $t39;
$l16 = $l3 | $l16;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 1;
}
} while (false);
$t40 = __loadI3216U((((($l0 << (1 & 31)) & 0xFFFFFFFF) + 389470) & 0xFFFFFFFF));
$l7 = $t40;
$l7 = ($l7) ? $l7 : $l0;
} while (false);
F1989::run($l4, $l7);
$l11 = $l9;
$t41 = !__ltu64($l9, $l2);
if ($t41) { continue 8; }
$t42 = !__ltu64($l9, $l8);
if ($t42) { break 2; }
$t43 = __loadI328U((($l10 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l11 = __add64($l9, (((int)(($t43 === 59)))));
continue 8;
} while (false);
$l16 = __s8_32($l0 & 255);
$t44 = ((((($l16 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t44) { break 6; }
$l14 = $l0;
$l9 = __add64($l6, 32);
$l1 = (__ltu64($l9, $l2)) ? $l9 : $l2;
$l18 = (__ltu64($l11, $l1)) ? $l1 : $l11;
$l0 = ($l12 + $l7) & 0xFFFFFFFF;
$l9 = $l11;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t45 = !__ltu64($l9, $l1);
if ($t45) { break 1; }
$t46 = ($l8 === $l9);
if ($t46) { break 2; }
$t47 = __loadI328U($l0);
$t48 = F1579::run($t47);
$t49 = $t48 & 1;
if ($t49) { break 3; }
$l18 = $l9;
} while (false);
do {
$t50 = !__ltu64($l18, $l2);
if ($t50) { break 1; }
$t51 = !__ltu64($l18, $l8);
if ($t51) { break 5; }
do {
$t52 = __loadI328U((($l10 + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l0 = $t52;
$t53 = ($l0 !== 59);
if ($t53) { break 1; }
$t54 = (__s32($l16) <= __s32(4294967231));
if ($t54) { break 7; }
__storeI64($l5 + 40, -5764607523034234880);
__storeI32($l5 + 28, 0);
__storeI32($l5 + 24, $l3);
__storeI64($l5 + 32, __sub64($l18, $l11));
$t55 = F1990::run(($l5 + 24) & 0xFFFFFFFF);
$l6 = $t55;
$t56 = (($l6 & 255) !== 1);
if ($t56) { break 16; }
F1989::run($l4, ((__shru64($l6, 32)) & 0xFFFFFFFF));
$l11 = __add64($l18, 1);
continue 17;
} while (false);
$t57 = ($l13 === 0);
if ($t57) { break 1; }
$t58 = ($l0 === 61);
if ($t58) { break 15; }
$t59 = F1579::run($l0);
$t60 = $t59 & 1;
if ($t60) { break 15; }
} while (false);
$t61 = !__ltu64($l6, $l18);
if ($t61) { break 6; }
$t62 = __ltu64($l8, $l18);
if ($t62) { break 6; }
$t63 = (__s32($l16) <= __s32(4294967231));
if ($t63) { break 7; }
do {
$t64 = ($l18 === $l8);
if ($t64) { break 1; }
$t65 = __loadI328S((($l10 + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t66 = (__s32($t65) <= __s32(4294967231));
if ($t66) { break 9; }
} while (false);
$l9 = __sub64($l18, $l11);
$l6 = __add64($l9, -2);
$t67 = __ltu64(2, $l6);
if ($t67) { break 14; }
do {
do {
do {
do {
$t68 = ($l6 & 0xFFFFFFFF);
if ($t68 === 0) { break 3; } elseif ($t68 === 1) { break 2; } elseif ($t68 === 2) { break 1; } else { break 3; }
} while (false);
$t69 = __loadI32($l3);
$l0 = $t69;
$t70 = ($l0 === 1886610030);
if ($t70) { break 3; }
$t71 = ($l0 === 1953461617);
if ($t71) { break 3; }
$t72 = ($l0 === 2037411683);
if ($t72) { break 3; }
break 17;
} while (false);
$t73 = __loadI648U((($l3 + 1) & 0xFFFFFFFF));
$t74 = __loadI648U((($l3 + 2) & 0xFFFFFFFF));
$l6 = (($t73 << (8 & 63)) | $l14) | ($t74 << (16 & 63));
$t75 = ($l6 === 6776178);
if ($t75) { break 2; }
$t76 = ($l6 !== 7368033);
if ($t76) { break 16; }
break 2;
} while (false);
$t77 = __loadI328U((($l3 + 1) & 0xFFFFFFFF));
$l0 = ((($t77 << (8 & 31)) & 0xFFFFFFFF) | ($l16 & 255)) & 65535;
$t78 = ($l0 === 29804);
if ($t78) { break 1; }
$t79 = ($l0 !== 29799);
if ($t79) { break 15; }
} while (false);
__storeI64($l5 + 16, -5764607523034234880);
__storeI64($l5 + 8, $l9);
__storeI32($l5 + 4, 0);
__storeI32($l5, $l3);
$t80 = F1990::run($l5);
$l6 = $t80;
$t81 = (($l6 & 255) !== 1);
if ($t81) { break 14; }
F1989::run($l4, ((__shru64($l6, 32)) & 0xFFFFFFFF));
$l11 = $l18;
continue 15;
} while (false);
F41::run(1322315194, 287);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
F41::run(1322315194, 305);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1322315194, 310);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1322315194, 352);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1322315194, 352);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1322315194, 352);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1322315194, 236);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1322315194, 146);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1322315194, 111);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1322315194, 102);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1322315194, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F88::run($l4, 38);
continue 1;
}
} while (false);
F46::run(1322315194, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1322315194, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1322315194, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1322315194, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1322315194, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1322315194, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l5 + 96) & 0xFFFFFFFF;
}
}
