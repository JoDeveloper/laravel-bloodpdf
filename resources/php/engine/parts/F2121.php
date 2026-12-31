<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2121 {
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
$l40 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __ltu64((__add64($l3, -9)), -5);
if ($t0) { break 1; }
$t1 = __ltu64($l1, $l3);
if ($t1) { break 1; }
F2114::run(($l4 + 32) & 0xFFFFFFFF, $l2, $l3);
$t2 = __loadI64($l4 + 32);
$l5 = $t2;
$t3 = !__ltu64($l5, $l3);
if ($t3) { break 1; }
$t4 = __loadI64($l4 + 40);
$l6 = $t4;
$t5 = !__ltu64($l6, $l3);
if ($t5) { break 1; }
$l7 = __sub64($l1, $l3);
$l8 = __add64($l7, -127);
$l9 = __add64($l7, 1);
$l10 = __sub64($l1, $l9);
$l11 = __add64($l3, -4);
$t6 = __loadI32((($l2 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l12 = $t6;
$t7 = __loadI32($l2);
$l13 = $t7;
$l14 = 0;
$l15 = 0;
$t8 = __loadI328U((($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l16 = $t8;
$l17 = $l16;
$t9 = __loadI328U((($l2 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l18 = $t9;
$l19 = $l18;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = __ltu64($l1, (__add64($l5, $l9)));
if ($t10) { break 2; }
do {
$t11 = __ltu64($l10, $l6);
if ($t11) { break 1; }
$l20 = ($l0 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l21 = ($l0 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
$t12 = !__ltu64($l7, 127);
if ($t12) { break 1; }
$l22 = 0;
break 6;
} while (false);
$l22 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = __ltu64($l8, $l22);
if ($t13) { break 5; }
F2124::run(($l4 + 8) & 0xFFFFFFFF, $l20, $l9, $l21, $l9, $l22, $l9, $l19, $l17);
$t14 = __loadI64($l4 + 8);
$l22 = $t14;
$t15 = __loadI64($l4 + 16);
$l23 = $t15;
$t16 = __loadI64($l4 + 24);
$l24 = $t16;
$t17 = (($l23 | $l24) === 0);
if ($t17) { break 5; }
$l2 = (int)(($l23 === 0));
$l25 = ($l2) ? 0 : $l24;
$l23 = ($l2) ? $l24 : $l23;
$l26 = __add64($l22, 64);
$l27 = ($l2) ? $l26 : $l22;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l23 === 0);
if ($t18) { break 2; }
do {
$l24 = __add64((__ctz64($l23)), $l27);
$t19 = __ltu64($l7, $l24);
if ($t19) { break 1; }
$t20 = __loadI32((($l0 + (((__add64($l24, $l11)) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l28 = $t20 ^ $l12;
$t21 = __loadI32((($l0 + (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l2 = $t21;
$l29 = $l2 ^ $l13;
$t22 = (($l28 | $l29) === 0);
if ($t22) { break 11; }
do {
$t23 = __ltu64(1, $l14);
if ($t23) { break 1; }
$t24 = __ltu64(511, (__sub64($l24, $l15)));
if ($t24) { break 1; }
do {
do {
$t25 = ($l2 === $l13);
if ($t25) { break 1; }
$l15 = ((__ctz32($l29)) >> (3 & 31));
break 2;
} while (false);
$l15 = __add64($l11, (((__ctz32($l28)) >> (3 & 31))));
} while (false);
$t26 = !__ltu64($l15, $l3);
if ($t26) { break 1; }
do {
do {
$t27 = __ltu64(3, $l15);
if ($t27) { break 1; }
$l2 = $l13 >> ((((($l15 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) & 31);
break 2;
} while (false);
$l2 = $l12 >> ((((((__sub64($l15, $l3)) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) & 31);
} while (false);
do {
do {
$l28 = $l2 & 255;
$t28 = (($l19 & 255) !== $l28);
if ($t28) { break 1; }
$l5 = $l15;
break 2;
} while (false);
$l28 = (int)((($l17 & 255) === $l28));
$l6 = ($l28) ? $l15 : $l5;
$l17 = ($l28) ? $l17 : $l19;
$l19 = ($l28) ? $l19 : $l2;
$l5 = ($l28) ? $l5 : $l15;
} while (false);
$l14 = __add64($l14, 1);
$l15 = __add64($l24, 1);
continue 7;
} while (false);
$l15 = $l24;
} while (false);
$l23 = (__add64($l23, -1)) & $l23;
$t29 = ($l23 !== 0);
if ($t29) { continue 1; }
$l2 = (int)(($l25 === 0));
$l27 = $l26;
$l23 = $l25;
$l25 = 0;
$t30 = ($l2 === 0);
if ($t30) { continue 1; }
break;
}
} while (false);
$l22 = __add64($l22, 128);
continue 1;
}
} while (false);
break;
}
F41::run(1444250577, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1444250577, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = $l17;
$l18 = $l19;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t31 = __ltu64((__sub64($l9, $l22)), 32);
if ($t31) { break 1; }
F2125::run(($l4 + 48) & 0xFFFFFFFF, $l20, $l9, $l21, $l9, $l22, $l18, $l16);
$t32 = __loadI328U($l4 + 79);
$l2 = $t32;
$t33 = __loadI328U($l4 + 78);
$l28 = $t33;
$t34 = __loadI328U($l4 + 77);
$l29 = $t34;
$t35 = __loadI328U($l4 + 76);
$l19 = $t35;
$t36 = __loadI328U($l4 + 75);
$l17 = $t36;
$t37 = __loadI328U($l4 + 74);
$l30 = $t37;
$t38 = __loadI328U($l4 + 73);
$l31 = $t38;
$t39 = __loadI328U($l4 + 72);
$l32 = $t39;
$t40 = __loadI328U($l4 + 71);
$l33 = $t40;
$t41 = __loadI328U($l4 + 70);
$l34 = $t41;
$t42 = __loadI328U($l4 + 69);
$l35 = $t42;
$t43 = __loadI328U($l4 + 68);
$l36 = $t43;
$t44 = __loadI328U($l4 + 67);
$l37 = $t44;
$t45 = __loadI328U($l4 + 66);
$l38 = $t45;
$t46 = __loadI328U($l4 + 65);
$l39 = $t46;
$t47 = __loadI328U($l4 + 64);
$l40 = $t47;
$t48 = __loadI328U($l4 + 48);
$t49 = __loadI328U($l4 + 49);
$t50 = __loadI328U($l4 + 50);
$t51 = __loadI328U($l4 + 51);
$t52 = __loadI328U($l4 + 52);
$t53 = __loadI328U($l4 + 53);
$t54 = __loadI328U($l4 + 54);
$t55 = __loadI328U($l4 + 55);
$t56 = __loadI328U($l4 + 56);
$t57 = __loadI328U($l4 + 57);
$t58 = __loadI328U($l4 + 58);
$t59 = __loadI328U($l4 + 59);
$t60 = __loadI328U($l4 + 60);
$t61 = __loadI328U($l4 + 61);
$t62 = __loadI328U($l4 + 62);
$t63 = __loadI328U($l4 + 63);
$t64 = F748::run((0 - ($t48 & 1)) & 0xFFFFFFFF, (0 - ($t49 & 1)) & 0xFFFFFFFF, (0 - ($t50 & 1)) & 0xFFFFFFFF, (0 - ($t51 & 1)) & 0xFFFFFFFF, (0 - ($t52 & 1)) & 0xFFFFFFFF, (0 - ($t53 & 1)) & 0xFFFFFFFF, (0 - ($t54 & 1)) & 0xFFFFFFFF, (0 - ($t55 & 1)) & 0xFFFFFFFF, (0 - ($t56 & 1)) & 0xFFFFFFFF, (0 - ($t57 & 1)) & 0xFFFFFFFF, (0 - ($t58 & 1)) & 0xFFFFFFFF, (0 - ($t59 & 1)) & 0xFFFFFFFF, (0 - ($t60 & 1)) & 0xFFFFFFFF, (0 - ($t61 & 1)) & 0xFFFFFFFF, (0 - ($t62 & 1)) & 0xFFFFFFFF, (0 - ($t63 & 1)) & 0xFFFFFFFF);
$t65 = F748::run((0 - ($l40 & 1)) & 0xFFFFFFFF, (0 - ($l39 & 1)) & 0xFFFFFFFF, (0 - ($l38 & 1)) & 0xFFFFFFFF, (0 - ($l37 & 1)) & 0xFFFFFFFF, (0 - ($l36 & 1)) & 0xFFFFFFFF, (0 - ($l35 & 1)) & 0xFFFFFFFF, (0 - ($l34 & 1)) & 0xFFFFFFFF, (0 - ($l33 & 1)) & 0xFFFFFFFF, (0 - ($l32 & 1)) & 0xFFFFFFFF, (0 - ($l31 & 1)) & 0xFFFFFFFF, (0 - ($l30 & 1)) & 0xFFFFFFFF, (0 - ($l17 & 1)) & 0xFFFFFFFF, (0 - ($l19 & 1)) & 0xFFFFFFFF, (0 - ($l29 & 1)) & 0xFFFFFFFF, (0 - ($l28 & 1)) & 0xFFFFFFFF, (0 - ($l2 & 1)) & 0xFFFFFFFF);
$l23 = ($t64 | (($t65 << (16 & 31)) & 0xFFFFFFFF));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t66 = ($l23 === 0);
if ($t66) { break 3; }
do {
$l24 = __add64((__ctz64($l23)), $l22);
$t67 = __ltu64($l7, $l24);
if ($t67) { break 1; }
$t68 = __loadI32((($l0 + (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t69 = ($t68 !== $l13);
if ($t69) { break 1; }
$t70 = __loadI32((($l0 + (((__add64($l24, $l11)) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t71 = ($t70 === $l12);
if ($t71) { break 7; }
} while (false);
$l23 = (__add64($l23, -1)) & $l23;
continue 1;
}
} while (false);
$t72 = F2120::run($l0, $l1, $l22, $l11, $l13, $l12);
$l24 = $t72;
break 4;
} while (false);
$l22 = __add64($l22, 32);
continue 1;
}
} while (false);
$l24 = $l1;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return $l24;
}
}
