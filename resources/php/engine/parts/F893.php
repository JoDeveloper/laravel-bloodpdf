<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F893 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l40 = 0;
$l41 = 0;
$l7 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeI64($l7 + 64, $l4);
__storeI64($l7 + 56, $l3);
__storeI32($l7 + 52, $l2);
__storeI32($l7 + 48, $l1);
do {
do {
$t0 = __loadI64($l0 + 56);
$l8 = $t0;
$t1 = !__ltu64($l8, 2);
if ($t1) { break 1; }
F894::run($l0, $l1, $l2, $l3, $l4, $l5, $l6);
$l6 = 0;
break 2;
} while (false);
$l9 = __add64($l8, 4294967294);
$l10 = __add64($l8, -2);
$l11 = ($l6 & 0xFFFFFFFF);
$l12 = $l11 >> (25 & 31);
$t2 = __loadI32($l0);
$l13 = $t2;
$t3 = __loadI64($l0 + 8);
$l14 = $t3;
$t4 = __loadI32($l0 + 96);
$l15 = $t4;
$t5 = __loadI64($l0 + 104);
$l16 = $t5;
$t6 = __loadI32($l0 + 72);
$l17 = $t6;
$t7 = __loadI64($l0 + 80);
$l18 = $t7;
$t8 = __loadI32($l0 + 48);
$l19 = $t8;
$l20 = 0;
$l21 = -1;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l22 = $l6 & $l10;
$l23 = $l22 << (3 & 63);
$l24 = ($l19 + ((((($l9 & $l22) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t9 = __loadI328U($l24);
$l25 = $t9;
$t10 = __loadI328U($l24 + 1);
$l26 = $t10;
$t11 = __loadI328U($l24 + 2);
$l27 = $t11;
$t12 = __loadI328U($l24 + 3);
$l28 = $t12;
$t13 = __loadI328U($l24 + 4);
$l29 = $t13;
$t14 = __loadI328U($l24 + 5);
$l30 = $t14;
$t15 = __loadI328U($l24 + 6);
$l31 = $t15;
$t16 = __loadI328U($l24 + 7);
$l32 = $t16;
$t17 = __loadI328U($l24 + 8);
$l33 = $t17;
$t18 = __loadI328U($l24 + 9);
$l34 = $t18;
$t19 = __loadI328U($l24 + 10);
$l35 = $t19;
$t20 = __loadI328U($l24 + 11);
$l36 = $t20;
$t21 = __loadI328U($l24 + 12);
$l37 = $t21;
$t22 = __loadI328U($l24 + 13);
$l38 = $t22;
$t23 = __loadI328U($l24 + 14);
$l39 = $t23;
$t24 = __loadI328U($l24 + 15);
$l40 = $t24;
$t25 = F748::run((0 - ((int)(($l25 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l32 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l33 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l34 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l35 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l36 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l37 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l38 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l39 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l40 === $l12)))) & 0xFFFFFFFF);
$l24 = $t25;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t26 = ($l24 === 0);
if ($t26) { break 2; }
$l6 = __add64($l23, ((__ctz32($l24))));
$t27 = !__ltu64($l6, $l18);
if ($t27) { break 6; }
$t28 = __loadI32((($l17 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l41 = $t28;
$l6 = $l41;
$t29 = !__ltu64($l6, $l16);
if ($t29) { break 7; }
do {
$t30 = __loadI32((($l15 + (($l41 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t31 = ($t30 !== $l11);
if ($t31) { break 1; }
$t32 = !__ltu64($l6, $l14);
if ($t32) { break 9; }
$t33 = F895::run(($l13 + (__mul32($l41, 24))) & 0xFFFFFFFF, ($l7 + 48) & 0xFFFFFFFF);
$t34 = $t33 & 1;
if ($t34) { break 4; }
} while (false);
$l24 = (($l24 + 4294967295) & 0xFFFFFFFF) & $l24;
continue 1;
}
} while (false);
do {
$t35 = F748::run((0 - ((int)(($l25 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l32 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l33 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l34 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l35 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l36 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l37 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l38 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l39 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l40 === 128)))) & 0xFFFFFFFF);
$l24 = $t35;
$t36 = ($l24 === 0);
if ($t36) { break 1; }
$t37 = __add64($l23, ((__ctz32($l24))));
$l24 = (int)(($l21 !== -1));
$l18 = ($l24) ? $l21 : $t37;
$l6 = __shru64($l18, 3);
$t38 = __ltu64($l6, $l8);
if ($t38) { break 4; }
F41::run(336780180, 152);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t39 = ($l21 !== -1);
if ($t39) { break 1; }
$t40 = F748::run((0 - ((int)(($l25 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l32 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l33 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l34 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l35 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l36 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l37 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l38 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l39 === 254)))) & 0xFFFFFFFF, (0 - ((int)(($l40 === 254)))) & 0xFFFFFFFF);
$l24 = $t40;
$l21 = ($l24) ? (__add64($l23, ((__ctz32($l24))))) : -1;
} while (false);
$l20 = __add64($l20, 2);
$l6 = __add64($l22, $l20);
continue 2;
} while (false);
break;
}
do {
$t41 = ($l4 < 1);
if ($t41) { break 1; }
F61::run(($l7 + 48) & 0xFFFFFFFF);
} while (false);
$t42 = __loadI64($l0 + 32);
$l23 = $t42;
$t43 = __ltu64($l6, $l23);
if ($t43) { break 6; }
F41::run(1838112565, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t44 = __loadI64($l0 + 120);
$t45 = F752::run($l8, $t44, $l14, $l24, $l20);
$l41 = $t45;
$t46 = __loadI64((($l19 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t46;
$t47 = __loadI32($l0);
$l24 = $t47;
do {
$t48 = __loadI64($l0 + 8);
$l6 = $t48;
$t49 = __loadI64($l0 + 16);
$l23 = $t49;
$t50 = __ltu64($l6, $l23);
if ($t50) { break 1; }
F68::run(($l7 + 32) & 0xFFFFFFFF, $l24, $l6, $l23, 24, 2831773375);
$t51 = __loadI32($l7 + 32);
$l24 = $t51;
$t52 = __loadI64($l7 + 40);
$l23 = $t52;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l23);
__storeI32($l0, $l24);
} while (false);
__storeI64($l0 + 8, __add64($l6, 1));
$l17 = ($l6 & 0xFFFFFFFF);
$l24 = ($l24 + (__mul32($l17, 24))) & 0xFFFFFFFF;
__storeI64($l24 + 16, $l4);
__storeI64($l24 + 8, $l3);
__storeI32($l24 + 4, $l2);
__storeI32($l24, $l1);
$t53 = __loadI32($l0 + 24);
$l24 = $t53;
do {
$t54 = __loadI64($l0 + 32);
$l23 = $t54;
$t55 = __loadI64($l0 + 40);
$l14 = $t55;
$t56 = __ltu64($l23, $l14);
if ($t56) { break 1; }
F68::run(($l7 + 16) & 0xFFFFFFFF, $l24, $l23, $l14, 4, 2831773375);
$t57 = __loadI32($l7 + 16);
$l24 = $t57;
$t58 = __loadI64($l7 + 24);
$l14 = $t58;
__storeI64($l0 + 24, 0);
__storeI64($l0 + 40, $l14);
__storeI32($l0 + 24, $l24);
} while (false);
__storeI64($l0 + 32, __add64($l23, 1));
__storeI32((($l24 + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l5);
$t59 = __loadI32($l0 + 96);
$l24 = $t59;
do {
$t60 = __loadI64($l0 + 104);
$l23 = $t60;
$t61 = __loadI64($l0 + 112);
$l14 = $t61;
$t62 = __ltu64($l23, $l14);
if ($t62) { break 1; }
F68::run($l7, $l24, $l23, $l14, 4, 2831773375);
$t63 = __loadI32($l7);
$l24 = $t63;
$t64 = __loadI64($l7 + 8);
$l14 = $t64;
__storeI64($l0 + 96, 0);
__storeI64($l0 + 112, $l14);
__storeI32($l0 + 96, $l24);
} while (false);
__storeI64($l0 + 104, __add64($l23, 1));
__storeI32((($l24 + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l11);
do {
$t65 = __loadI64($l0 + 120);
$l23 = $t65;
$t66 = ($l41 | ((int)((($l23 & 9223372036854775807) === 0)))) & 1;
if ($t66) { break 1; }
__storeI64($l0 + 120, __add64($l23, -1));
do {
$l41 = ($l18 & 0xFFFFFFFF);
$l23 = $l41;
$l18 = __shru64($l23, 3);
$t67 = !__ltu64($l18, $l8);
if ($t67) { break 1; }
$l14 = $l23 << (3 & 63);
$l16 = ((($l11 >> (25 & 31))) << ($l14 & 63)) | ($l16 & ((255 << ($l14 & 63)) ^ -1));
$t68 = __loadI32($l0 + 48);
$l24 = $t68;
do {
$t69 = __loadI64($l0 + 64);
$t70 = ($t69 !== 0);
if ($t70) { break 1; }
__storeI64($l7 + 120, 0);
__storeI64($l7 + 136, 0);
__storeI64($l7 + 128, $l8);
__storeI32($l7 + 120, $l24);
F529::run(($l7 + 120) & 0xFFFFFFFF, $l8, $l8, 2831773375);
$t71 = __loadI32($l7 + 120);
$l24 = $t71;
__storeI32($l0 + 48, $l24);
$t72 = __loadI64($l7 + 128);
__storeI64($l0 + 56, $t72);
$t73 = __loadI64($l7 + 136);
__storeI64($l0 + 64, $t73);
} while (false);
__storeI64((($l24 + (((($l18 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l16);
$t74 = __loadI64($l0 + 80);
$l18 = $t74;
$t75 = !__ltu64($l23, $l18);
if ($t75) { break 6; }
$t76 = __loadI32($l0 + 72);
$l24 = $t76;
do {
$t77 = __loadI64($l0 + 88);
$t78 = ($t77 !== 0);
if ($t78) { break 1; }
__storeI64($l7 + 96, 0);
__storeI64($l7 + 112, 0);
__storeI64($l7 + 104, $l18);
__storeI32($l7 + 96, $l24);
F169::run(($l7 + 96) & 0xFFFFFFFF, $l18, $l18, 2831773375);
$t79 = __loadI32($l7 + 96);
$l24 = $t79;
__storeI32($l0 + 72, $l24);
$t80 = __loadI64($l7 + 104);
__storeI64($l0 + 80, $t80);
$t81 = __loadI64($l7 + 112);
__storeI64($l0 + 88, $t81);
} while (false);
__storeI32((($l24 + (($l41 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l17);
break 8;
} while (false);
F41::run(1415886687, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F896::run($l0);
break 6;
} while (false);
F41::run(336780180, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(336780180, 89);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(336780180, 100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1415886687, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t82 = __loadI32($l0 + 24);
$l24 = $t82;
do {
$t83 = __loadI64($l0 + 40);
$t84 = ($t83 !== 0);
if ($t84) { break 1; }
__storeI64($l7 + 72, 0);
__storeI64($l7 + 88, 0);
__storeI64($l7 + 80, $l23);
__storeI32($l7 + 72, $l24);
F169::run(($l7 + 72) & 0xFFFFFFFF, $l23, $l23, 3676225131);
$t85 = __loadI32($l7 + 72);
$l24 = $t85;
__storeI32($l0 + 24, $l24);
$t86 = __loadI64($l7 + 80);
__storeI64($l0 + 32, $t86);
$t87 = __loadI64($l7 + 88);
__storeI64($l0 + 40, $t87);
} while (false);
__storeI32((($l24 + (($l41 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l5);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 144) & 0xFFFFFFFF;
return $l6;
}
}
