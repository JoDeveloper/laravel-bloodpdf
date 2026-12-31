<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1319 {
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
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __loadI64($l0 + 56);
$l5 = $t0;
$t1 = !__ltu64($l5, 2);
if ($t1) { break 1; }
F1322::run($l0, $l1, $l2, $l3);
$l3 = 0;
break 2;
} while (false);
$l6 = __add64($l5, 4294967294);
$l7 = __add64($l5, -2);
$l8 = ($l3 & 0xFFFFFFFF);
$l9 = $l8 >> (25 & 31);
$t2 = __loadI32($l0);
$l10 = $t2;
$t3 = __loadI64($l0 + 8);
$l11 = $t3;
$t4 = __loadI32($l0 + 96);
$l12 = $t4;
$t5 = __loadI64($l0 + 104);
$l13 = $t5;
$t6 = __loadI32($l0 + 72);
$l14 = $t6;
$t7 = __loadI64($l0 + 80);
$l15 = $t7;
$t8 = __loadI32($l0 + 48);
$l16 = $t8;
$l17 = 0;
$l18 = -1;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l19 = $l3 & $l7;
$l20 = $l19 << (3 & 63);
$l21 = ($l16 + ((((($l6 & $l19) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t9 = __loadI328U($l21);
$l22 = $t9;
$t10 = __loadI328U($l21 + 1);
$l23 = $t10;
$t11 = __loadI328U($l21 + 2);
$l24 = $t11;
$t12 = __loadI328U($l21 + 3);
$l25 = $t12;
$t13 = __loadI328U($l21 + 4);
$l26 = $t13;
$t14 = __loadI328U($l21 + 5);
$l27 = $t14;
$t15 = __loadI328U($l21 + 6);
$l28 = $t15;
$t16 = __loadI328U($l21 + 7);
$l29 = $t16;
$t17 = __loadI328U($l21 + 8);
$l30 = $t17;
$t18 = __loadI328U($l21 + 9);
$l31 = $t18;
$t19 = __loadI328U($l21 + 10);
$l32 = $t19;
$t20 = __loadI328U($l21 + 11);
$l33 = $t20;
$t21 = __loadI328U($l21 + 12);
$l34 = $t21;
$t22 = __loadI328U($l21 + 13);
$l35 = $t22;
$t23 = __loadI328U($l21 + 14);
$l36 = $t23;
$t24 = __loadI328U($l21 + 15);
$l37 = $t24;
$t25 = F748::run((0 - ((int)(($l22 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l32 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l33 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l34 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l35 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l36 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l37 === $l9)))) & 0xFFFFFFFF);
$l21 = $t25;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t26 = ($l21 === 0);
if ($t26) { break 2; }
$l3 = __add64($l20, ((__ctz32($l21))));
$t27 = !__ltu64($l3, $l15);
if ($t27) { break 6; }
$t28 = __loadI32((($l14 + (((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l38 = $t28;
$l3 = $l38;
$t29 = !__ltu64($l3, $l13);
if ($t29) { break 7; }
do {
$l39 = ($l38 << (2 & 31)) & 0xFFFFFFFF;
$t30 = __loadI32((($l12 + $l39) & 0xFFFFFFFF));
$t31 = ($t30 !== $l8);
if ($t31) { break 1; }
$t32 = !__ltu64($l3, $l11);
if ($t32) { break 9; }
$t33 = __loadI32((($l10 + $l39) & 0xFFFFFFFF));
$t34 = ($t33 === $l1);
if ($t34) { break 4; }
} while (false);
$l21 = (($l21 + 4294967295) & 0xFFFFFFFF) & $l21;
continue 1;
}
} while (false);
do {
$t35 = F748::run((0 - ((int)(($l22 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l32 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l33 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l34 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l35 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l36 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l37 === 128)))) & 0xFFFFFFFF);
$l21 = $t35;
$t36 = ($l21 === 0);
if ($t36) { break 1; }
$t37 = __add64($l20, ((__ctz32($l21))));
$l21 = (int)(($l18 !== -1));
$l15 = ($l21) ? $l18 : $t37;
$l3 = __shru64($l15, 3);
$t38 = __ltu64($l3, $l5);
if ($t38) { break 4; }
F41::run(1525917271, 152);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t39 = ($l18 !== -1);
if ($t39) { break 1; }
$t40 = F748::run((0 - ((int)(($l22 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l32 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l33 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l34 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l35 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l36 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l37 === 254)))) & 0xFFFFFFFF);
$l21 = $t40;
$l18 = ($l21) ? (__add64($l20, ((__ctz32($l21))))) : -1;
} while (false);
$l17 = __add64($l17, 2);
$l3 = __add64($l19, $l17);
continue 2;
} while (false);
break;
}
$t41 = __loadI64($l0 + 32);
$t42 = __ltu64($l3, $t41);
if ($t42) { break 6; }
F41::run(232359418, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t43 = __loadI64($l0 + 120);
$t44 = F752::run($l5, $t43, $l11, $l21, $l17);
$l38 = $t44;
$t45 = __loadI64((($l16 + (((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t45;
$t46 = __loadI32($l0);
$l21 = $t46;
do {
$t47 = __loadI64($l0 + 8);
$l3 = $t47;
$t48 = __loadI64($l0 + 16);
$l20 = $t48;
$t49 = __ltu64($l3, $l20);
if ($t49) { break 1; }
F68::run(($l4 + 32) & 0xFFFFFFFF, $l21, $l3, $l20, 4, 46774343);
$t50 = __loadI32($l4 + 32);
$l21 = $t50;
$t51 = __loadI64($l4 + 40);
$l20 = $t51;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l20);
__storeI32($l0, $l21);
} while (false);
__storeI64($l0 + 8, __add64($l3, 1));
$l39 = ($l3 & 0xFFFFFFFF);
__storeI32((($l21 + (($l39 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l1);
$t52 = __loadI32($l0 + 24);
$l21 = $t52;
do {
$t53 = __loadI64($l0 + 32);
$l20 = $t53;
$t54 = __loadI64($l0 + 40);
$l11 = $t54;
$t55 = __ltu64($l20, $l11);
if ($t55) { break 1; }
F68::run(($l4 + 16) & 0xFFFFFFFF, $l21, $l20, $l11, 24, 46774343);
$t56 = __loadI32($l4 + 16);
$l21 = $t56;
$t57 = __loadI64($l4 + 24);
$l11 = $t57;
__storeI64($l0 + 24, 0);
__storeI64($l0 + 40, $l11);
__storeI32($l0 + 24, $l21);
} while (false);
__storeI64($l0 + 32, __add64($l20, 1));
$l21 = ($l21 + (__mul32((($l20 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t58 = __loadI64($l2 + 16);
__storeI64($l21 + 16, $t58);
$t59 = __loadI64($l2 + 8);
__storeI64($l21 + 8, $t59);
$t60 = __loadI64($l2);
__storeI64($l21, $t60);
$t61 = __loadI32($l0 + 96);
$l21 = $t61;
do {
$t62 = __loadI64($l0 + 104);
$l20 = $t62;
$t63 = __loadI64($l0 + 112);
$l11 = $t63;
$t64 = __ltu64($l20, $l11);
if ($t64) { break 1; }
F68::run($l4, $l21, $l20, $l11, 4, 46774343);
$t65 = __loadI32($l4);
$l21 = $t65;
$t66 = __loadI64($l4 + 8);
$l11 = $t66;
__storeI64($l0 + 96, 0);
__storeI64($l0 + 112, $l11);
__storeI32($l0 + 96, $l21);
} while (false);
__storeI64($l0 + 104, __add64($l20, 1));
__storeI32((($l21 + (((($l20 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l8);
do {
$t67 = __loadI64($l0 + 120);
$l20 = $t67;
$t68 = ($l38 | ((int)((($l20 & 9223372036854775807) === 0)))) & 1;
if ($t68) { break 1; }
__storeI64($l0 + 120, __add64($l20, -1));
do {
$l21 = ($l15 & 0xFFFFFFFF);
$l20 = $l21;
$l15 = __shru64($l20, 3);
$t69 = !__ltu64($l15, $l5);
if ($t69) { break 1; }
$t70 = __loadI32($l0 + 48);
$t71 = ($t70 + (((($l15 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l15 = $l20 << (3 & 63);
__storeI64($t71, ($l13 & ((255 << ($l15 & 63)) ^ -1)) | ((($l8 >> (25 & 31))) << ($l15 & 63)));
$t72 = __loadI64($l0 + 80);
$t73 = !__ltu64($l20, $t72);
if ($t73) { break 6; }
$t74 = __loadI32($l0 + 72);
__storeI32((($t74 + (($l21 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l39);
break 8;
} while (false);
F41::run(23387171, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1323::run($l0);
break 6;
} while (false);
F41::run(1525917271, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1525917271, 89);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1525917271, 100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(23387171, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t75 = __loadI32($l0 + 24);
$l21 = ($t75 + (__mul32($l38, 24))) & 0xFFFFFFFF;
$t76 = __loadI64($l2);
__storeI64($l21, $t76);
$t77 = __loadI64($l2 + 8);
__storeI64($l21 + 8, $t77);
$t78 = __loadI64($l2 + 16);
__storeI64($l21 + 16, $t78);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l3;
}
}
