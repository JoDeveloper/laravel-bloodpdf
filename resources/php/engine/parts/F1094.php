<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1094 {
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
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
do {
$t0 = __ltu64($l3, 14);
if ($t0) { break 1; }
$t1 = __loadI328U($l2);
$t2 = ($t1 !== 71);
if ($t2) { break 1; }
$t3 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$t4 = ($t3 !== 73);
if ($t4) { break 1; }
$t5 = __loadI328U((($l2 + 2) & 0xFFFFFFFF));
$t6 = ($t5 !== 70);
if ($t6) { break 1; }
$t7 = __loadI328U((($l2 + 3) & 0xFFFFFFFF));
$t8 = ($t7 === 56);
if ($t8) { break 2; }
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 18);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 266679);
break 2;
} while (false);
do {
do {
$t9 = __loadI328S((($l2 + 10) & 0xFFFFFFFF));
$l5 = $t9;
$t10 = (__s32($l5) <= __s32(4294967295));
if ($t10) { break 1; }
$l6 = 13;
$l7 = 0;
$l8 = 0;
break 2;
} while (false);
$l9 = 1;
$l8 = 13;
$l7 = 3 << ((((($l5 & 7) + 1) & 0xFFFFFFFF)) & 63);
$l6 = __add64($l7, 13);
$t11 = !__ltu64($l3, $l6);
if ($t11) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 28);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 270074);
break 3;
} while (false);
$l10 = ($l0 + 56) & 0xFFFFFFFF;
$l11 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l12 = 0;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = (__ltu64($l3, $l6)) ? $l6 : $l3;
$l5 = ($l11 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l6;
$t12 = ($l14 === $l15);
if ($t12) { break 4; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t13 = __loadI328U($l5);
$l9 = $t13;
$t14 = ($l9 === 59);
if ($t14) { break 4; }
$t15 = ($l9 === 44);
if ($t15) { break 2; }
$l6 = __add64($l15, 1);
$t16 = ($l9 !== 33);
if ($t16) { continue 1; }
break;
}
$t17 = !__ltu64($l6, $l3);
if ($t17) { break 3; }
$l14 = __add64($l15, 2);
do {
$t18 = __loadI328U((($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t19 = ($t18 !== 249);
if ($t19) { break 1; }
$t20 = __ltu64($l3, (__add64($l15, 7)));
if ($t20) { break 1; }
$t21 = __loadI328U((($l2 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t22 = ($t21 < 4);
if ($t22) { break 1; }
$t23 = __loadI328U((($l5 + 6) & 0xFFFFFFFF));
$l13 = $t23;
$t24 = __loadI328U((($l5 + 3) & 0xFFFFFFFF));
$l12 = $t24;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t25 = __ltu64($l14, $l3);
if ($t25) { break 1; }
$l6 = $l14;
continue 4;
} while (false);
$l6 = __add64($l14, 1);
$t26 = __loadI648U((($l2 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l15 = $t26;
$l14 = __add64($l6, $l15);
$t27 = ($l15 === 0);
if ($t27) { continue 3; }
continue 1;
}
} while (false);
break;
}
do {
$l6 = __add64($l15, 10);
$t28 = !__ltu64($l3, $l6);
if ($t28) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 30);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 266021);
break 3;
} while (false);
$t29 = F1091::run($l2, $l3, __add64($l15, 5));
$l16 = $t29;
do {
do {
$t30 = F1091::run($l2, $l3, __add64($l15, 7));
$l11 = $t30;
$t31 = (((((16384 - $l11) & 0xFFFFFFFF) | ((16384 - $l16) & 0xFFFFFFFF)) & 65535) > 16383);
if ($t31) { break 1; }
$l17 = $l11 & 65535;
$l18 = $l16 & 65535;
$l19 = __mul64($l17, $l18);
$t32 = __ltu64($l19, 67108865);
if ($t32) { break 2; }
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 22);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 265573);
break 3;
} while (false);
do {
do {
$t33 = __loadI328S((($l5 + 9) & 0xFFFFFFFF));
$l20 = $t33;
$t34 = (__s32($l20) <= __s32(4294967295));
if ($t34) { break 1; }
$l6 = $l6;
break 2;
} while (false);
$l9 = 1;
$l8 = $l6;
$l7 = 3 << ((((($l20 & 7) + 1) & 0xFFFFFFFF)) & 63);
$l6 = __add64($l7, $l6);
$t35 = !__ltu64($l3, $l6);
if ($t35) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 27);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 270046);
break 4;
} while (false);
do {
do {
$t36 = __ltu64($l7, 3);
if ($t36) { break 1; }
$t37 = __ltu64($l6, $l3);
if ($t37) { break 2; }
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 35);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 272384);
break 3;
} while (false);
do {
$t38 = __loadI328U((($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l21 = $t38;
$t39 = (((($l21 + 4294967287) & 0xFFFFFFFF) & 255) > 248);
if ($t39) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 25);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 269838);
break 3;
} while (false);
$l22 = $l16 & 65535;
$l23 = $l11 & 65535;
__storeI64($l4 + 88, 0);
__storeI64($l4 + 80, 0);
__storeI64($l4 + 72, 0);
__storeI64($l4 + 64, 0);
$l6 = __add64($l6, 1);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t40 = !__ltu64($l6, $l3);
if ($t40) { break 2; }
$t41 = __loadI648U((($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l15 = $t41;
$t42 = ($l15 === 0);
if ($t42) { break 2; }
do {
$l14 = __add64($l6, 1);
$l6 = __add64($l14, $l15);
$t43 = !__ltu64($l3, $l6);
if ($t43) { break 1; }
F118::run(($l4 + 64) & 0xFFFFFFFF);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 27);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 268626);
break 5;
} while (false);
F90::run(($l4 + 64) & 0xFFFFFFFF, ($l2 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l15);
continue 1;
}
} while (false);
$t44 = __loadI64($l4 + 88);
$l15 = $t44;
$t45 = __loadI64($l4 + 72);
$l6 = $t45;
$l15 = (__ltu64($l15, $l6)) ? $l15 : $l6;
$t46 = __loadI32($l4 + 64);
$l24 = $t46;
$t47 = __loadI64($l4 + 80);
$l25 = $t47;
do {
do {
$l26 = (int)(($l19 === 0));
$t48 = ($l26 === 0);
if ($t48) { break 1; }
$l27 = 0;
break 2;
} while (false);
$t49 = F721::run($l19, 1, 1480994017);
$l27 = ($t49 & 0xFFFFFFFF);
} while (false);
$l15 = ($l24) ? $l15 : $l6;
$t50 = F721::run(4096, 2, 1480994017);
$l28 = $t50;
$t51 = F721::run(4096, 1, 1480994017);
$l29 = $t51;
$l30 = (1 << ($l21 & 31)) & 0xFFFFFFFF;
$l14 = $l30;
$l6 = 0;
$t52 = F721::run(4096, 1, 1480994017);
$l31 = $t52;
$l32 = ($l29 & 0xFFFFFFFF);
$l9 = $l32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t53 = ($l14 !== $l6);
if ($t53) { break 1; }
$l33 = ($l30 + 1) & 0xFFFFFFFF;
$l34 = ($l31 & 0xFFFFFFFF);
$l35 = ($l28 & 0xFFFFFFFF);
$l9 = 0;
$l36 = 0;
$l37 = 0;
$l5 = 65535;
$l6 = 0;
$l11 = 0;
$l38 = ($l30 + 2) & 0xFFFFFFFF;
$l39 = $l38;
$l40 = ($l21 + 1) & 0xFFFFFFFF;
$l41 = $l40;
break 3;
} while (false);
__storeI648($l9, $l6);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 1;
}
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t54 = !__ltu64($l36, $l19);
if ($t54) { break 2; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = $l41;
$l42 = $l39;
$l43 = $l5;
$l5 = ($l24 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l44 = (int)(($l9 >= $l21));
$t55 = $l44;
if ($t55) { break 2; }
$t56 = !__ltu64($l6, $l15);
if ($t56) { break 2; }
$t57 = ($l9 >= 32);
if ($t57) { break 11; }
$l6 = __add64($l6, 1);
$t58 = __loadI328U($l5);
$l11 = (($t58 << ($l9 & 31)) & 0xFFFFFFFF) | $l11;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t59 = $l44;
if ($t59) { break 1; }
F70::run($l31 & 4294967295);
F70::run($l29 & 4294967295);
F70::run($l28 & 4294967295);
$t60 = (((int)(($l25 === 0))) === 0);
if ($t60) { break 5; }
break 6;
} while (false);
$t61 = ($l21 >= 32);
if ($t61) { break 8; }
$l9 = ($l9 - $l21) & 0xFFFFFFFF;
$l45 = (1 << ($l21 & 31)) & 0xFFFFFFFF;
$l44 = $l11 & (($l45 + 4294967295) & 0xFFFFFFFF);
$l5 = 65535;
$l46 = $l11 >> ($l21 & 31);
$l11 = $l46;
$l39 = $l38;
$l41 = $l40;
$t62 = ($l44 === $l30);
if ($t62) { continue 1; }
break;
}
do {
$t63 = ($l44 !== $l33);
if ($t63) { break 1; }
F70::run($l31 & 4294967295);
F70::run($l29 & 4294967295);
F70::run($l28 & 4294967295);
$t64 = (((int)(($l25 === 0))) === 0);
if ($t64) { break 4; }
break 5;
} while (false);
$l14 = 0;
$l11 = $l44;
do {
$t65 = ($l44 < $l42);
if ($t65) { break 1; }
do {
do {
$t66 = ($l43 === 65535);
if ($t66) { break 1; }
$t67 = ($l44 === $l42);
if ($t67) { break 2; }
} while (false);
F70::run($l31 & 4294967295);
F70::run($l29 & 4294967295);
F70::run($l28 & 4294967295);
$t68 = (((int)(($l25 === 0))) === 0);
if ($t68) { break 5; }
break 6;
} while (false);
__storeI328($l34, $l37);
$l14 = 1;
$l11 = $l43;
} while (false);
$l5 = ($l34 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t69 = ($l11 < $l30);
if ($t69) { break 2; }
$t70 = __ltu64(4094, $l14);
if ($t70) { break 2; }
$t71 = ($l11 >= 4096);
if ($t71) { break 8; }
$t72 = __loadI328U((($l32 + $l11) & 0xFFFFFFFF));
__storeI328($l5, $t72);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l14 = __add64($l14, 1);
$t73 = __loadI3216U((($l35 + (($l11 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t73;
continue 1;
}
} while (false);
$t74 = ($l11 >= 4096);
if ($t74) { break 5; }
$t75 = __loadI328U((($l32 + $l11) & 0xFFFFFFFF));
$l37 = $t75;
__storeI328($l5, $l37);
$l11 = ($l27 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l47 = -1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l48 = __add64((__add64($l36, $l47)), 1);
$t76 = ($l14 === $l47);
if ($t76) { break 2; }
$t77 = !__ltu64($l48, $l19);
if ($t77) { break 2; }
$t78 = __loadI328U($l5);
__storeI328($l11, $t78);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l47 = __add64($l47, 1);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l5 = $l44;
$l36 = $l48;
$l11 = $l46;
$l39 = $l42;
$l41 = $l21;
$t79 = ($l43 === 65535);
if ($t79) { continue 1; }
$l5 = $l44;
$l36 = $l48;
$l11 = $l46;
$l39 = $l42;
$l41 = $l21;
$t80 = ($l42 > 4095);
if ($t80) { continue 1; }
__storeI3216((($l35 + (($l42 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l43);
__storeI328((($l32 + $l42) & 0xFFFFFFFF), $l37);
$l39 = ($l42 + 1) & 0xFFFFFFFF;
$l41 = ($l21 + (((int)(($l21 < 12))) & ((int)(($l39 === $l45))))) & 0xFFFFFFFF;
$l5 = $l44;
$l36 = $l48;
$l11 = $l46;
continue 1;
}
} while (false);
F70::run($l31 & 4294967295);
F70::run($l29 & 4294967295);
F70::run($l28 & 4294967295);
$t81 = ($l25 === 0);
if ($t81) { break 2; }
} while (false);
F70::run($l24);
} while (false);
$l24 = $l20 & 64;
$l31 = 0;
do {
do {
do {
do {
$t82 = ($l26 === 0);
if ($t82) { break 1; }
$l39 = 0;
$l49 = 0;
break 2;
} while (false);
$l49 = __mul64($l19, 3);
$t83 = F721::run($l49, 1, 1480994017);
$l39 = ($t83 & 0xFFFFFFFF);
$t84 = $l12 & 1;
if ($t84) { break 2; }
} while (false);
$l30 = 0;
$l19 = 0;
break 2;
} while (false);
$t85 = F720::run($l19, 1, 1480994017);
$l30 = ($t85 & 0xFFFFFFFF);
$l9 = ($l19 & 0xFFFFFFFF);
$t86 = ($l9 === 0);
if ($t86) { break 1; }
__fill($__bloodpdfEngineM, $l30, 255, $l9);
} while (false);
__storeI64($l4 + 24, 2);
__storeI64($l4 + 16, 4);
__storeI64($l4 + 8, 8);
__storeI64($l4, 8);
__storeI64($l4 + 48, 2);
__storeI64($l4 + 40, 4);
__storeI64($l4 + 32, 0);
__storeI64($l4 + 56, 1);
$l25 = ($l24) ? 4 : 1;
$l16 = $l16 & 65535;
$l7 = __add64($l8, $l7);
$l48 = 0;
$l42 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t87 = ($l31 === $l25);
if ($t87) { break 6; }
$l47 = 0;
$l28 = 1;
do {
$t88 = ($l24 === 0);
if ($t88) { break 1; }
$l9 = ((($l31 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t89 = __loadI64((($l4 + $l9) & 0xFFFFFFFF));
$l28 = $t89;
$t90 = __loadI64((((($l4 + 32) & 0xFFFFFFFF) + $l9) & 0xFFFFFFFF));
$l47 = $t90;
} while (false);
$l31 = __add64($l31, 1);
$l29 = __mul64($l18, $l28);
$l41 = __mul32($l16, (($l28 & 0xFFFFFFFF)));
$l21 = __mul32($l16, (($l47 & 0xFFFFFFFF)));
$l36 = __add64((__mul64($l18, $l47)), -1);
$l44 = ($l27 + (__mul32($l16, (($l48 & 0xFFFFFFFF))))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t91 = !__ltu64($l47, $l17);
if ($t91) { continue 2; }
$t92 = !__ltu64($l48, $l17);
if ($t92) { continue 2; }
$l6 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l6 & 0xFFFFFFFF);
$l5 = ($l44 + $l9) & 0xFFFFFFFF;
$l9 = ($l39 + (__mul32((($l21 + $l9) & 0xFFFFFFFF), 3))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t93 = ($l18 === $l6);
if ($t93) { break 7; }
do {
$t94 = __loadI328U($l5);
$l11 = $t94;
$l15 = __add64((__mul64(($l11 & 255), 3)), $l8);
$l14 = __add64($l15, 2);
$t95 = !__ltu64($l14, $l7);
if ($t95) { break 1; }
$t96 = !__ltu64($l15, $l3);
if ($t96) { break 3; }
$t97 = __loadI328U((($l2 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF));
__storeI328($l9, $t97);
$l15 = __add64($l15, 1);
$t98 = !__ltu64($l15, $l3);
if ($t98) { break 5; }
$t99 = __loadI328U((($l2 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF));
__storeI328((($l9 + 1) & 0xFFFFFFFF), $t99);
$t100 = !__ltu64($l14, $l3);
if ($t100) { break 6; }
$t101 = __loadI328U((($l2 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF));
__storeI328((($l9 + 2) & 0xFFFFFFFF), $t101);
} while (false);
$l6 = __add64($l6, 1);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 3) & 0xFFFFFFFF;
$t102 = (($l12 & ((int)((($l11 & 255) === ($l13 & 255))))) !== 1);
if ($t102) { continue 1; }
break;
}
$l15 = __add64($l36, $l6);
$t103 = !__ltu64($l15, $l19);
if ($t103) { break 5; }
__storeI328((($l30 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF), 0);
$l42 = 1;
continue 2;
} while (false);
break;
}
F41::run(740497008, 845);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(740497008, 856);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(740497008, 869);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(740497008, 882);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l44 = ($l44 + $l16) & 0xFFFFFFFF;
$l21 = ($l21 + $l41) & 0xFFFFFFFF;
$l36 = __add64($l36, $l29);
$l48 = __add64($l48, 1);
$l47 = __add64($l47, $l28);
continue 1;
}
break;
}
} while (false);
F41::run(740497008, 643);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(740497008, 622);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F40::run(740497008, 531);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F40::run(740497008, 501);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t104 = $l26;
if ($t104) { break 1; }
F70::run($l27);
} while (false);
do {
$t105 = $l42 & 1;
if ($t105) { break 1; }
$l2 = (int)(($l19 === 0));
$l19 = 0;
do {
$t106 = $l2;
if ($t106) { break 1; }
F70::run($l30);
} while (false);
$l30 = 0;
} while (false);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10, 0);
__storeI32($l0 + 88, $l23);
__storeI32($l0 + 84, $l22);
__storeI32($l0 + 80, $l1);
__storeI64($l0 + 92, 8796093022465);
__storeI64($l0 + 48, $l19);
__storeI64($l0 + 40, $l19);
$l9 = 0;
__storeI32($l0 + 36, 0);
__storeI32($l0 + 32, $l30);
__storeI64($l0 + 24, $l49);
__storeI64($l0 + 16, $l49);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, $l39);
break 3;
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 27);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 270639);
} while (false);
$l9 = 1;
} while (false);
__storeI328($l0, $l9);
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
}
}
