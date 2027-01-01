<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2634 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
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
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l73 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l79 = 0;
$l80 = 0;
$l81 = 0;
$l82 = 0;
$l83 = 0;
$l84 = 0;
$l3 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
$t0 = __loadI64($l1 + 16);
$l4 = $t0;
$t1 = __loadI64($l1 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? ((__shru64($l4, 56)) & 31) : $t1;
$t2 = ($l6 !== 0);
if ($t2) { break 1; }
$t3 = __loadI64($l1 + 16);
$l7 = $t3;
__storeI64($l3 + 96, $l7);
$t4 = __loadI64($l1 + 8);
__storeI64($l3 + 88, $t4);
$t5 = __loadI64($l1);
__storeI64($l3 + 80, $t5);
do {
do {
$t6 = ($l7 > 0);
if ($t6) { break 1; }
$t7 = ($l7 !== -5764607523034234880);
if ($t7) { break 2; }
} while (false);
F73::run(($l3 + 80) & 0xFFFFFFFF);
$t8 = __loadI64($l3 + 96);
$l7 = $t8;
} while (false);
$t9 = __loadI64($l3 + 88);
$l4 = $t9;
$t10 = __loadI32($l3 + 84);
$l1 = $t10;
$t11 = __loadI32($l3 + 80);
$l8 = $t11;
break 2;
} while (false);
do {
$t12 = __loadI32($l1);
$l9 = ($l5) ? $l1 : $t12;
$t13 = F2587::run($l9, $l6, 0, $l6, $l2);
$l4 = $t13;
$t14 = ($l4 !== $l6);
if ($t14) { break 1; }
$t15 = __loadI64($l1 + 16);
$l7 = $t15;
__storeI64($l3 + 72, $l7);
$t16 = __loadI64($l1 + 8);
__storeI64($l3 + 64, $t16);
$t17 = __loadI64($l1);
__storeI64($l3 + 56, $t17);
do {
do {
$t18 = ($l7 > 0);
if ($t18) { break 1; }
$t19 = ($l7 !== -5764607523034234880);
if ($t19) { break 2; }
} while (false);
F73::run(($l3 + 56) & 0xFFFFFFFF);
$t20 = __loadI64($l3 + 72);
$l7 = $t20;
} while (false);
$t21 = __loadI64($l3 + 64);
$l4 = $t21;
$t22 = __loadI32($l3 + 60);
$l1 = $t22;
$t23 = __loadI32($l3 + 56);
$l8 = $t23;
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t24 = __ltu64(23, $l6);
if ($t24) { break 1; }
__storeI64($l3 + 120, 0);
__storeI64($l3 + 112, 0);
__storeI64($l3 + 104, 0);
F2640::run(($l3 + 104) & 0xFFFFFFFF, 0, $l9, $l6, 0, $l4);
$l10 = (__ltu64(24, $l4)) ? $l4 : 24;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l8 = $l2 & 255;
$l11 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l9 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = __add64($l4, 1);
$t25 = !__ltu64($l4, $l6);
if ($t25) { break 2; }
$t26 = __loadI328U($l1);
$l5 = $t26;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t27 = ($l5 === $l8);
if ($t27) { continue 1; }
break;
}
$t28 = ($l11 === $l10);
if ($t28) { break 4; }
__storeI328((((($l3 + 104) & 0xFFFFFFFF) + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l11 = __add64($l11, 1);
continue 2;
} while (false);
break;
}
$t29 = !__ltu64($l11, 25);
if ($t29) { break 3; }
F645::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF, $l11, 1802267597);
$t30 = __loadI64($l3 + 24);
$l7 = $t30;
$t31 = __loadI64($l3 + 16);
$l4 = $t31;
$t32 = __loadI32($l3 + 12);
$l1 = $t32;
$t33 = __loadI32($l3 + 8);
$l8 = $t33;
break 7;
} while (false);
F78::run(($l3 + 32) & 0xFFFFFFFF, 0, 0, 0, 0, $l6, 1, 1802267597);
$t34 = __loadI64($l3 + 48);
$l7 = $t34;
$t35 = __loadI64($l3 + 32);
$l12 = $t35;
$l8 = ($l12 & 0xFFFFFFFF);
F2596::run($l8, $l6, 0, $l9, $l6, 0, $l4);
$l13 = __add64($l4, 1);
$t36 = !__ltu64(63, $l6);
if ($t36) { break 5; }
$l14 = __add64($l6, -64);
$l1 = $l2 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t37 = __ltu64($l14, $l13);
if ($t37) { break 6; }
$t38 = __ltu64($l14, $l4);
if ($t38) { break 6; }
do {
do {
$l5 = ($l9 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t39 = __loadI328U((($l5 + 32) & 0xFFFFFFFF));
$l15 = $t39;
$t40 = __loadI328U((($l5 + 33) & 0xFFFFFFFF));
$l16 = $t40;
$t41 = __loadI328U((($l5 + 35) & 0xFFFFFFFF));
$l17 = $t41;
$t42 = __loadI328U((($l5 + 34) & 0xFFFFFFFF));
$l18 = $t42;
$t43 = __loadI328U((($l5 + 36) & 0xFFFFFFFF));
$l19 = $t43;
$t44 = __loadI328U((($l5 + 37) & 0xFFFFFFFF));
$l20 = $t44;
$t45 = __loadI328U((($l5 + 38) & 0xFFFFFFFF));
$l21 = $t45;
$t46 = __loadI328U((($l5 + 39) & 0xFFFFFFFF));
$l22 = $t46;
$t47 = __loadI328U((($l5 + 44) & 0xFFFFFFFF));
$l23 = $t47;
$t48 = __loadI328U((($l5 + 45) & 0xFFFFFFFF));
$l24 = $t48;
$t49 = __loadI328U((($l5 + 46) & 0xFFFFFFFF));
$l25 = $t49;
$t50 = __loadI328U((($l5 + 47) & 0xFFFFFFFF));
$l26 = $t50;
$t51 = __loadI328U((($l5 + 40) & 0xFFFFFFFF));
$l27 = $t51;
$t52 = __loadI328U((($l5 + 41) & 0xFFFFFFFF));
$l28 = $t52;
$t53 = __loadI328U((($l5 + 43) & 0xFFFFFFFF));
$l29 = $t53;
$t54 = __loadI328U((($l5 + 42) & 0xFFFFFFFF));
$l30 = $t54;
$l31 = (((((((int)(($l15 === $l1))) | ((((int)(($l16 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l17 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l18 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l19 === $l1))) | ((((int)(($l20 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($l21 === $l1))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($l22 === $l1))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 255) | (((((((int)(($l23 === $l1))) | ((((int)(($l24 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($l25 === $l1))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($l26 === $l1))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l27 === $l1))) | ((((int)(($l28 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l29 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l30 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
$t55 = __loadI328U($l5);
$l32 = $t55;
$t56 = __loadI328U($l5 + 1);
$l33 = $t56;
$t57 = __loadI328U($l5 + 3);
$l34 = $t57;
$t58 = __loadI328U($l5 + 2);
$l35 = $t58;
$t59 = __loadI328U($l5 + 4);
$l36 = $t59;
$t60 = __loadI328U($l5 + 5);
$l37 = $t60;
$t61 = __loadI328U($l5 + 6);
$l38 = $t61;
$t62 = __loadI328U($l5 + 7);
$l39 = $t62;
$t63 = __loadI328U($l5 + 12);
$l40 = $t63;
$t64 = __loadI328U($l5 + 13);
$l41 = $t64;
$t65 = __loadI328U($l5 + 14);
$l42 = $t65;
$t66 = __loadI328U($l5 + 15);
$l43 = $t66;
$t67 = __loadI328U($l5 + 8);
$l44 = $t67;
$t68 = __loadI328U($l5 + 9);
$l45 = $t68;
$t69 = __loadI328U($l5 + 11);
$l46 = $t69;
$t70 = __loadI328U($l5 + 10);
$l47 = $t70;
$l48 = (((((((int)(($l32 === $l1))) | ((((int)(($l33 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l34 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l35 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l36 === $l1))) | ((((int)(($l37 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($l38 === $l1))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($l39 === $l1))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 255) | (((((((int)(($l40 === $l1))) | ((((int)(($l41 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($l42 === $l1))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($l43 === $l1))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l44 === $l1))) | ((((int)(($l45 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l46 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l47 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
$t71 = __loadI328U((($l5 + 48) & 0xFFFFFFFF));
$l49 = $t71;
$t72 = __loadI328U((($l5 + 49) & 0xFFFFFFFF));
$l50 = $t72;
$t73 = __loadI328U((($l5 + 51) & 0xFFFFFFFF));
$l51 = $t73;
$t74 = __loadI328U((($l5 + 50) & 0xFFFFFFFF));
$l52 = $t74;
$t75 = __loadI328U((($l5 + 52) & 0xFFFFFFFF));
$l53 = $t75;
$t76 = __loadI328U((($l5 + 53) & 0xFFFFFFFF));
$l54 = $t76;
$t77 = __loadI328U((($l5 + 55) & 0xFFFFFFFF));
$l55 = $t77;
$t78 = __loadI328U((($l5 + 54) & 0xFFFFFFFF));
$l56 = $t78;
$t79 = __loadI328U((($l5 + 60) & 0xFFFFFFFF));
$l57 = $t79;
$t80 = __loadI328U((($l5 + 61) & 0xFFFFFFFF));
$l58 = $t80;
$t81 = __loadI328U((($l5 + 63) & 0xFFFFFFFF));
$l59 = $t81;
$t82 = __loadI328U((($l5 + 62) & 0xFFFFFFFF));
$l60 = $t82;
$t83 = __loadI328U((($l5 + 56) & 0xFFFFFFFF));
$l61 = $t83;
$t84 = __loadI328U((($l5 + 57) & 0xFFFFFFFF));
$l62 = $t84;
$t85 = __loadI328U((($l5 + 59) & 0xFFFFFFFF));
$l63 = $t85;
$t86 = __loadI328U((($l5 + 58) & 0xFFFFFFFF));
$l64 = $t86;
$l65 = (((((int)(($l49 === $l1))) | ((((int)(($l50 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l51 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l52 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l53 === $l1))) | ((((int)(($l54 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l55 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l56 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l57 === $l1))) | ((((int)(($l58 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l59 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l60 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l61 === $l1))) | ((((int)(($l62 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l63 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l64 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
$t87 = __loadI328U($l5 + 16);
$l66 = $t87;
$t88 = __loadI328U($l5 + 17);
$l67 = $t88;
$t89 = __loadI328U($l5 + 19);
$l68 = $t89;
$t90 = __loadI328U($l5 + 18);
$l69 = $t90;
$t91 = __loadI328U($l5 + 20);
$l70 = $t91;
$t92 = __loadI328U($l5 + 21);
$l71 = $t92;
$t93 = __loadI328U($l5 + 23);
$l72 = $t93;
$t94 = __loadI328U($l5 + 22);
$l73 = $t94;
$t95 = __loadI328U($l5 + 28);
$l74 = $t95;
$t96 = __loadI328U($l5 + 29);
$l75 = $t96;
$t97 = __loadI328U($l5 + 31);
$l76 = $t97;
$t98 = __loadI328U($l5 + 30);
$l77 = $t98;
$t99 = __loadI328U($l5 + 24);
$l78 = $t99;
$t100 = __loadI328U($l5 + 25);
$l79 = $t100;
$t101 = __loadI328U($l5 + 27);
$l80 = $t101;
$t102 = __loadI328U($l5 + 26);
$l81 = $t102;
$l82 = (((((int)(($l66 === $l1))) | ((((int)(($l67 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l68 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l69 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l70 === $l1))) | ((((int)(($l71 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l72 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l73 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l74 === $l1))) | ((((int)(($l75 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l76 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l77 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l78 === $l1))) | ((((int)(($l79 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l80 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l81 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
$t103 = ($l31 | $l48) | (($l65 | $l82) & 65535);
if ($t103) { break 1; }
$t104 = !__ltu64(31, (__sub64($l6, $l4)));
if ($t104) { break 6; }
$l5 = ($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI328($l5 + 2, $l35);
__storeI328($l5 + 1, $l33);
__storeI328($l5, $l32);
__storeI328($l5 + 3, $l34);
__storeI328($l5 + 4, $l36);
__storeI328($l5 + 5, $l37);
__storeI328($l5 + 6, $l38);
__storeI328($l5 + 7, $l39);
__storeI328($l5 + 8, $l44);
__storeI328($l5 + 9, $l45);
__storeI328($l5 + 10, $l47);
__storeI328($l5 + 11, $l46);
__storeI328($l5 + 12, $l40);
__storeI328($l5 + 13, $l41);
__storeI328($l5 + 14, $l42);
__storeI328($l5 + 15, $l43);
__storeI328($l5 + 16, $l66);
__storeI328($l5 + 17, $l67);
__storeI328($l5 + 18, $l69);
__storeI328($l5 + 19, $l68);
__storeI328($l5 + 20, $l70);
__storeI328($l5 + 21, $l71);
__storeI328($l5 + 22, $l73);
__storeI328($l5 + 23, $l72);
__storeI328($l5 + 24, $l78);
__storeI328($l5 + 25, $l79);
__storeI328($l5 + 26, $l81);
__storeI328($l5 + 27, $l80);
__storeI328($l5 + 28, $l74);
__storeI328($l5 + 29, $l75);
__storeI328($l5 + 30, $l77);
__storeI328($l5 + 31, $l76);
$l11 = __add64($l4, 32);
$t105 = !__ltu64(31, (__sub64($l6, $l11)));
if ($t105) { break 7; }
$l5 = ($l8 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI328($l5 + 2, $l18);
__storeI328($l5 + 1, $l16);
__storeI328($l5, $l15);
__storeI328($l5 + 3, $l17);
__storeI328($l5 + 4, $l19);
__storeI328($l5 + 5, $l20);
__storeI328($l5 + 6, $l21);
__storeI328($l5 + 7, $l22);
__storeI328($l5 + 8, $l27);
__storeI328($l5 + 9, $l28);
__storeI328($l5 + 10, $l30);
__storeI328($l5 + 11, $l29);
__storeI328($l5 + 12, $l23);
__storeI328($l5 + 13, $l24);
__storeI328($l5 + 14, $l25);
__storeI328($l5 + 15, $l26);
__storeI328($l5 + 16, $l49);
__storeI328($l5 + 17, $l50);
__storeI328($l5 + 18, $l52);
__storeI328($l5 + 19, $l51);
__storeI328($l5 + 20, $l53);
__storeI328($l5 + 21, $l54);
__storeI328($l5 + 22, $l56);
__storeI328($l5 + 23, $l55);
__storeI328($l5 + 24, $l61);
__storeI328($l5 + 25, $l62);
__storeI328($l5 + 26, $l64);
__storeI328($l5 + 27, $l63);
__storeI328($l5 + 28, $l57);
__storeI328($l5 + 29, $l58);
__storeI328($l5 + 30, $l60);
__storeI328($l5 + 31, $l59);
$l4 = __add64($l4, 64);
break 2;
} while (false);
$l11 = ((((($l65 << (16 & 31)) & 0xFFFFFFFF) | $l31)) << (32 & 63)) | (((($l82 << (16 & 31)) & 0xFFFFFFFF) | $l48));
$t106 = ($l11 === -1);
if ($t106) { break 1; }
do {
$t107 = __ltu64((__popcnt64($l11)), 9);
if ($t107) { break 1; }
$l10 = 0;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t108 = ($l11 === 64);
if ($t108) { break 3; }
$l11 = __add64($l11, 1);
$t109 = !__ltu64($l4, $l6);
if ($t109) { continue 1; }
$t110 = __loadI328U((($l5 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l31 = $t110;
__storeI328((($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l31);
$l4 = __add64($l4, (((int)(($l31 !== $l1)))));
$l10 = $l11;
continue 1;
}
} while (false);
$l10 = $l13;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t111 = ($l11 === 0);
if ($t111) { break 2; }
do {
$l83 = __add64((__ctz64($l11)), $l13);
$t112 = ($l83 === $l10);
if ($t112) { break 1; }
$l84 = __sub64($l83, $l10);
F2596::run($l8, $l6, $l4, $l9, $l6, $l10, $l84);
$l4 = __add64($l84, $l4);
} while (false);
$l10 = __add64($l83, 1);
$l11 = (__add64($l11, -1)) & $l11;
continue 1;
}
} while (false);
$l11 = __add64($l13, 64);
$t113 = !__ltu64($l10, $l11);
if ($t113) { break 1; }
$l11 = __sub64($l11, $l10);
F2596::run($l8, $l6, $l4, $l9, $l6, $l10, $l11);
$l4 = __add64($l4, $l11);
} while (false);
$l13 = __add64($l13, 64);
continue 1;
}
} while (false);
F48::run(901133798, 60);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(901133798, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(901133798, 163);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(901133798, 167);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l9 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = $l2 & 255;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t114 = !__ltu64($l13, $l6);
if ($t114) { break 2; }
$t115 = !__ltu64($l4, $l6);
if ($t115) { break 2; }
$t116 = __loadI328U($l1);
$l5 = $t116;
__storeI328((($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
$l4 = __add64($l4, (((int)(($l5 !== $l9)))));
continue 1;
}
} while (false);
$t117 = __ltu64($l6, $l4);
if ($t117) { break 2; }
do {
$t118 = ($l4 !== 0);
if ($t118) { break 1; }
F85::run($l12 & 4294967295);
$l8 = 0;
$l7 = 0;
} while (false);
$l1 = 0;
} while (false);
__storeI32($l0, $l8);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l4);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l3 + 128) & 0xFFFFFFFF;
return;
} while (false);
F48::run(901133798, 355);
throw new \RuntimeException('wasm trap: unreachable');
}
}
