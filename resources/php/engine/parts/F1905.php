<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1905 {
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
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __loadI64($l0 + 56);
$l5 = $t0;
$t1 = !__ltu64($l5, 2);
if ($t1) { break 1; }
F1907::run($l0, $l1, $l2, $l3);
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
F41::run(1294193676, 152);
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
$l20 = $t41;
$t42 = __ltu64($l3, $l20);
if ($t42) { break 6; }
F41::run(720730713, 27);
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
F68::run(($l4 + 40) & 0xFFFFFFFF, $l21, $l3, $l20, 4, 3214429647);
$t50 = __loadI32($l4 + 40);
$l21 = $t50;
$t51 = __loadI64($l4 + 48);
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
F68::run(($l4 + 24) & 0xFFFFFFFF, $l21, $l20, $l11, 24, 3214429647);
$t56 = __loadI32($l4 + 24);
$l21 = $t56;
$t57 = __loadI64($l4 + 32);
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
F68::run(($l4 + 8) & 0xFFFFFFFF, $l21, $l20, $l11, 4, 3214429647);
$t65 = __loadI32($l4 + 8);
$l21 = $t65;
$t66 = __loadI64($l4 + 16);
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
$l38 = ($l15 & 0xFFFFFFFF);
$l20 = $l38;
$l15 = __shru64($l20, 3);
$t69 = !__ltu64($l15, $l5);
if ($t69) { break 1; }
$l11 = $l20 << (3 & 63);
$l13 = ((($l8 >> (25 & 31))) << ($l11 & 63)) | ($l13 & ((255 << ($l11 & 63)) ^ -1));
$t70 = __loadI32($l0 + 48);
$l21 = $t70;
do {
$t71 = __loadI64($l0 + 64);
$t72 = ($t71 !== 0);
if ($t72) { break 1; }
__storeI64($l4 + 104, 0);
__storeI64($l4 + 120, 0);
__storeI64($l4 + 112, $l5);
__storeI32($l4 + 104, $l21);
F529::run(($l4 + 104) & 0xFFFFFFFF, $l5, $l5, 3214429647);
$t73 = __loadI32($l4 + 104);
$l21 = $t73;
__storeI32($l0 + 48, $l21);
$t74 = __loadI64($l4 + 112);
__storeI64($l0 + 56, $t74);
$t75 = __loadI64($l4 + 120);
__storeI64($l0 + 64, $t75);
} while (false);
__storeI64((($l21 + (((($l15 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l13);
$t76 = __loadI64($l0 + 80);
$l15 = $t76;
$t77 = !__ltu64($l20, $l15);
if ($t77) { break 6; }
$t78 = __loadI32($l0 + 72);
$l21 = $t78;
do {
$t79 = __loadI64($l0 + 88);
$t80 = ($t79 !== 0);
if ($t80) { break 1; }
__storeI64($l4 + 80, 0);
__storeI64($l4 + 96, 0);
__storeI64($l4 + 88, $l15);
__storeI32($l4 + 80, $l21);
F169::run(($l4 + 80) & 0xFFFFFFFF, $l15, $l15, 3214429647);
$t81 = __loadI32($l4 + 80);
$l21 = $t81;
__storeI32($l0 + 72, $l21);
$t82 = __loadI64($l4 + 88);
__storeI64($l0 + 80, $t82);
$t83 = __loadI64($l4 + 96);
__storeI64($l0 + 88, $t83);
} while (false);
__storeI32((($l21 + (($l38 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l39);
break 8;
} while (false);
F41::run(1607214823, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1908::run($l0);
break 6;
} while (false);
F41::run(1294193676, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1294193676, 89);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1294193676, 100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1607214823, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t84 = __loadI32($l0 + 24);
$l21 = $t84;
do {
$t85 = __loadI64($l0 + 40);
$t86 = ($t85 !== 0);
if ($t86) { break 1; }
__storeI64($l4 + 56, 0);
__storeI64($l4 + 72, 0);
__storeI64($l4 + 64, $l20);
__storeI32($l4 + 56, $l21);
F1909::run(($l4 + 56) & 0xFFFFFFFF, $l20, $l20, 1441461427);
$t87 = __loadI32($l4 + 56);
$l21 = $t87;
__storeI32($l0 + 24, $l21);
$t88 = __loadI64($l4 + 64);
__storeI64($l0 + 32, $t88);
$t89 = __loadI64($l4 + 72);
__storeI64($l0 + 40, $t89);
} while (false);
$l21 = ($l21 + (__mul32($l38, 24))) & 0xFFFFFFFF;
$t90 = __loadI32($l21);
$t91 = __loadI64($l21 + 8);
$t92 = __loadI64($l21 + 16);
F417::run($t90, $t91, $t92);
$t93 = __loadI64($l2 + 16);
__storeI64($l21 + 16, $t93);
$t94 = __loadI64($l2 + 8);
__storeI64($l21 + 8, $t94);
$t95 = __loadI64($l2);
__storeI64($l21, $t95);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
return $l3;
}
}
