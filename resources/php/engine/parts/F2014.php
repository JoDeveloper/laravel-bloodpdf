<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2014 {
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
$l3 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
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
__storeI64($l3 + 112, $l7);
$t4 = __loadI64($l1 + 8);
__storeI64($l3 + 104, $t4);
$t5 = __loadI64($l1);
__storeI64($l3 + 96, $t5);
do {
do {
$t6 = ($l7 > 0);
if ($t6) { break 1; }
$t7 = ($l7 !== -5764607523034234880);
if ($t7) { break 2; }
} while (false);
F179::run(($l3 + 96) & 0xFFFFFFFF);
$t8 = __loadI64($l3 + 112);
$l7 = $t8;
} while (false);
$t9 = __loadI64($l3 + 104);
$l4 = $t9;
$t10 = __loadI32($l3 + 100);
$l1 = $t10;
$t11 = __loadI32($l3 + 96);
$l8 = $t11;
break 2;
} while (false);
do {
$t12 = __loadI32($l1);
$l9 = ($l5) ? $l1 : $t12;
$t13 = F2015::run($l9, $l6, 0, $l6, $l2);
$l4 = $t13;
$t14 = ($l4 !== $l6);
if ($t14) { break 1; }
$t15 = __loadI64($l1 + 16);
$l7 = $t15;
__storeI64($l3 + 88, $l7);
$t16 = __loadI64($l1 + 8);
__storeI64($l3 + 80, $t16);
$t17 = __loadI64($l1);
__storeI64($l3 + 72, $t17);
do {
do {
$t18 = ($l7 > 0);
if ($t18) { break 1; }
$t19 = ($l7 !== -5764607523034234880);
if ($t19) { break 2; }
} while (false);
F179::run(($l3 + 72) & 0xFFFFFFFF);
$t20 = __loadI64($l3 + 88);
$l7 = $t20;
} while (false);
$t21 = __loadI64($l3 + 80);
$l4 = $t21;
$t22 = __loadI32($l3 + 76);
$l1 = $t22;
$t23 = __loadI32($l3 + 72);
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
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l1 === 24);
if ($t25) { break 3; }
__storeI328((((($l3 + 48) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF), 0);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F138::run(($l3 + 24) & 0xFFFFFFFF, 0, 0, 0, 0, $l6, 1, 1802267597);
$t26 = __loadI64($l3 + 32);
$l10 = $t26;
$t27 = __ltu64($l10, $l6);
if ($t27) { break 2; }
$t28 = __loadI64($l3 + 40);
$l7 = $t28;
$t29 = __loadI64($l3 + 24);
$l11 = $t29;
$l8 = ($l11 & 0xFFFFFFFF);
F2016::run($l8, $l6, 0, $l9, $l6, 0, $l4);
$l12 = __add64($l4, 1);
$t30 = !__ltu64(63, $l6);
if ($t30) { break 5; }
$l13 = __add64($l6, -64);
$l1 = $l2 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = __ltu64($l13, $l12);
if ($t31) { break 6; }
$t32 = __ltu64($l13, $l4);
if ($t32) { break 6; }
$l5 = ($l9 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t33 = __loadI328U($l5 + 16);
$l14 = $t33;
$t34 = __loadI328U($l5 + 17);
$l15 = $t34;
$t35 = __loadI328U($l5 + 18);
$l16 = $t35;
$t36 = __loadI328U($l5 + 19);
$l17 = $t36;
$t37 = __loadI328U($l5 + 20);
$l18 = $t37;
$t38 = __loadI328U($l5 + 21);
$l19 = $t38;
$t39 = __loadI328U($l5 + 22);
$l20 = $t39;
$t40 = __loadI328U($l5 + 23);
$l21 = $t40;
$t41 = __loadI328U($l5 + 24);
$l22 = $t41;
$t42 = __loadI328U($l5 + 25);
$l23 = $t42;
$t43 = __loadI328U($l5 + 26);
$l24 = $t43;
$t44 = __loadI328U($l5 + 27);
$l25 = $t44;
$t45 = __loadI328U($l5 + 28);
$l26 = $t45;
$t46 = __loadI328U($l5 + 29);
$l27 = $t46;
$t47 = __loadI328U($l5 + 30);
$l28 = $t47;
$t48 = __loadI328U($l5 + 31);
$l29 = $t48;
$t49 = __loadI328U((($l5 + 47) & 0xFFFFFFFF));
$l30 = $t49;
$t50 = __loadI328U((($l5 + 46) & 0xFFFFFFFF));
$l31 = $t50;
$t51 = __loadI328U((($l5 + 45) & 0xFFFFFFFF));
$l32 = $t51;
$t52 = __loadI328U((($l5 + 44) & 0xFFFFFFFF));
$l33 = $t52;
$t53 = __loadI328U((($l5 + 43) & 0xFFFFFFFF));
$l34 = $t53;
$t54 = __loadI328U((($l5 + 42) & 0xFFFFFFFF));
$l35 = $t54;
$t55 = __loadI328U((($l5 + 41) & 0xFFFFFFFF));
$l36 = $t55;
$t56 = __loadI328U((($l5 + 40) & 0xFFFFFFFF));
$l37 = $t56;
$t57 = __loadI328U((($l5 + 39) & 0xFFFFFFFF));
$l38 = $t57;
$t58 = __loadI328U((($l5 + 38) & 0xFFFFFFFF));
$l39 = $t58;
$t59 = __loadI328U((($l5 + 37) & 0xFFFFFFFF));
$l40 = $t59;
$t60 = __loadI328U((($l5 + 36) & 0xFFFFFFFF));
$l41 = $t60;
$t61 = __loadI328U((($l5 + 32) & 0xFFFFFFFF));
$l42 = $t61;
$t62 = __loadI328U((($l5 + 33) & 0xFFFFFFFF));
$l43 = $t62;
$t63 = __loadI328U((($l5 + 34) & 0xFFFFFFFF));
$l44 = $t63;
$t64 = __loadI328U((($l5 + 35) & 0xFFFFFFFF));
$l45 = $t64;
$t65 = __loadI328U((($l5 + 63) & 0xFFFFFFFF));
$l46 = $t65;
$t66 = __loadI328U((($l5 + 62) & 0xFFFFFFFF));
$l47 = $t66;
$t67 = __loadI328U((($l5 + 61) & 0xFFFFFFFF));
$l48 = $t67;
$t68 = __loadI328U((($l5 + 60) & 0xFFFFFFFF));
$l49 = $t68;
$t69 = __loadI328U((($l5 + 59) & 0xFFFFFFFF));
$l50 = $t69;
$t70 = __loadI328U((($l5 + 58) & 0xFFFFFFFF));
$l51 = $t70;
$t71 = __loadI328U((($l5 + 57) & 0xFFFFFFFF));
$l52 = $t71;
$t72 = __loadI328U((($l5 + 56) & 0xFFFFFFFF));
$l53 = $t72;
$t73 = __loadI328U((($l5 + 55) & 0xFFFFFFFF));
$l54 = $t73;
$t74 = __loadI328U((($l5 + 54) & 0xFFFFFFFF));
$l55 = $t74;
$t75 = __loadI328U((($l5 + 53) & 0xFFFFFFFF));
$l56 = $t75;
$t76 = __loadI328U((($l5 + 52) & 0xFFFFFFFF));
$l57 = $t76;
$t77 = __loadI328U((($l5 + 51) & 0xFFFFFFFF));
$l58 = $t77;
$t78 = __loadI328U((($l5 + 50) & 0xFFFFFFFF));
$l59 = $t78;
$t79 = __loadI328U((($l5 + 49) & 0xFFFFFFFF));
$l60 = $t79;
$t80 = __loadI328U((($l5 + 48) & 0xFFFFFFFF));
$l61 = $t80;
$t81 = __loadI328U($l5);
$l62 = $t81;
$t82 = __loadI328U($l5 + 1);
$l63 = $t82;
$t83 = __loadI328U($l5 + 2);
$l64 = $t83;
$t84 = __loadI328U($l5 + 3);
$l65 = $t84;
$t85 = __loadI328U($l5 + 4);
$l66 = $t85;
$t86 = __loadI328U($l5 + 5);
$l67 = $t86;
$t87 = __loadI328U($l5 + 6);
$l68 = $t87;
$t88 = __loadI328U($l5 + 7);
$l69 = $t88;
$t89 = __loadI328U($l5 + 8);
$l70 = $t89;
$t90 = __loadI328U($l5 + 9);
$l71 = $t90;
$t91 = __loadI328U($l5 + 10);
$l72 = $t91;
$t92 = __loadI328U($l5 + 11);
$l73 = $t92;
$t93 = __loadI328U($l5 + 12);
$l74 = $t93;
$t94 = __loadI328U($l5 + 13);
$l75 = $t94;
$t95 = __loadI328U($l5 + 14);
$l76 = $t95;
$t96 = __loadI328U($l5 + 15);
$l77 = $t96;
$t97 = F748::run((0 - ((int)(($l62 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l63 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l64 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l65 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l66 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l67 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l68 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l69 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l70 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l71 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l72 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l73 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l74 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l75 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l76 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l77 === $l1)))) & 0xFFFFFFFF);
$l78 = $t97;
$t98 = F748::run((0 - ((int)(($l14 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l15 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === $l1)))) & 0xFFFFFFFF);
$l79 = $t98;
do {
do {
$t99 = F748::run((0 - ((int)(($l42 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l43 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l44 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l45 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l41 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l40 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l39 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l38 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l37 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l36 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l35 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l34 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l33 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l32 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === $l1)))) & 0xFFFFFFFF);
$t100 = F748::run((0 - ((int)(($l61 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l60 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l59 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l58 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l57 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l56 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l55 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l54 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l53 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l52 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l51 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l50 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l49 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l48 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l47 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l46 === $l1)))) & 0xFFFFFFFF);
$l80 = $t99 | (($t100 << (16 & 31)) & 0xFFFFFFFF);
$l78 = $l78 | (($l79 << (16 & 31)) & 0xFFFFFFFF);
$t101 = $l80 | $l78;
if ($t101) { break 1; }
$t102 = !__ltu64(31, (__sub64($l6, $l4)));
if ($t102) { break 6; }
$l5 = ($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI328($l5 + 2, $l64);
__storeI328($l5 + 1, $l63);
__storeI328($l5, $l62);
__storeI328($l5 + 3, $l65);
__storeI328($l5 + 4, $l66);
__storeI328($l5 + 5, $l67);
__storeI328($l5 + 6, $l68);
__storeI328($l5 + 7, $l69);
__storeI328($l5 + 8, $l70);
__storeI328($l5 + 9, $l71);
__storeI328($l5 + 10, $l72);
__storeI328($l5 + 11, $l73);
__storeI328($l5 + 12, $l74);
__storeI328($l5 + 13, $l75);
__storeI328($l5 + 14, $l76);
__storeI328($l5 + 15, $l77);
__storeI328($l5 + 16, $l14);
__storeI328($l5 + 17, $l15);
__storeI328($l5 + 18, $l16);
__storeI328($l5 + 19, $l17);
__storeI328($l5 + 20, $l18);
__storeI328($l5 + 21, $l19);
__storeI328($l5 + 22, $l20);
__storeI328($l5 + 23, $l21);
__storeI328($l5 + 24, $l22);
__storeI328($l5 + 25, $l23);
__storeI328($l5 + 26, $l24);
__storeI328($l5 + 27, $l25);
__storeI328($l5 + 28, $l26);
__storeI328($l5 + 29, $l27);
__storeI328($l5 + 30, $l28);
__storeI328($l5 + 31, $l29);
$l81 = __add64($l4, 32);
$t103 = !__ltu64(31, (__sub64($l6, $l81)));
if ($t103) { break 7; }
$l5 = ($l8 + (($l81 & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI328($l5 + 2, $l44);
__storeI328($l5 + 1, $l43);
__storeI328($l5, $l42);
__storeI328($l5 + 3, $l45);
__storeI328($l5 + 4, $l41);
__storeI328($l5 + 5, $l40);
__storeI328($l5 + 6, $l39);
__storeI328($l5 + 7, $l38);
__storeI328($l5 + 8, $l37);
__storeI328($l5 + 9, $l36);
__storeI328($l5 + 10, $l35);
__storeI328($l5 + 11, $l34);
__storeI328($l5 + 12, $l33);
__storeI328($l5 + 13, $l32);
__storeI328($l5 + 14, $l31);
__storeI328($l5 + 15, $l30);
__storeI328($l5 + 16, $l61);
__storeI328($l5 + 17, $l60);
__storeI328($l5 + 18, $l59);
__storeI328($l5 + 19, $l58);
__storeI328($l5 + 20, $l57);
__storeI328($l5 + 21, $l56);
__storeI328($l5 + 22, $l55);
__storeI328($l5 + 23, $l54);
__storeI328($l5 + 24, $l53);
__storeI328($l5 + 25, $l52);
__storeI328($l5 + 26, $l51);
__storeI328($l5 + 27, $l50);
__storeI328($l5 + 28, $l49);
__storeI328($l5 + 29, $l48);
__storeI328($l5 + 30, $l47);
__storeI328($l5 + 31, $l46);
$l4 = __add64($l4, 64);
break 2;
} while (false);
$l81 = ($l80 << (32 & 63)) | $l78;
$t104 = ($l81 === -1);
if ($t104) { break 1; }
do {
$t105 = __ltu64((__popcnt64($l81)), 9);
if ($t105) { break 1; }
$l82 = 0;
$l81 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t106 = ($l81 === 64);
if ($t106) { break 3; }
$l81 = __add64($l81, 1);
$t107 = !__ltu64($l4, $l6);
if ($t107) { continue 1; }
$t108 = __loadI328U((($l5 + (($l82 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l14 = $t108;
__storeI328((($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l14);
$l4 = __add64($l4, (((int)(($l14 !== $l1)))));
$l82 = $l81;
continue 1;
}
} while (false);
$l82 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t109 = ($l81 === 0);
if ($t109) { break 2; }
do {
$l83 = __add64((__ctz64($l81)), $l12);
$t110 = ($l83 === $l82);
if ($t110) { break 1; }
$l84 = __sub64($l83, $l82);
F2016::run($l8, $l6, $l4, $l9, $l6, $l82, $l84);
$l4 = __add64($l84, $l4);
} while (false);
$l82 = __add64($l83, 1);
$l81 = (__add64($l81, -1)) & $l81;
continue 1;
}
} while (false);
$l81 = __add64($l12, 64);
$t111 = !__ltu64($l82, $l81);
if ($t111) { break 1; }
$l81 = __sub64($l81, $l82);
F2016::run($l8, $l6, $l4, $l9, $l6, $l82, $l81);
$l4 = __add64($l4, $l81);
} while (false);
$l12 = __add64($l12, 64);
continue 1;
}
} while (false);
$t112 = __loadI64($l3 + 64);
__storeI64($l3 + 136, $t112);
$t113 = __loadI64($l3 + 56);
__storeI64($l3 + 128, $t113);
$t114 = __loadI64($l3 + 48);
__storeI64($l3 + 120, $t114);
F2017::run(($l3 + 120) & 0xFFFFFFFF, 0, $l9, $l6, 0, $l4);
$l82 = (__ltu64(24, $l4)) ? $l4 : 24;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l8 = $l2 & 255;
$l81 = $l4;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l9 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = __add64($l4, 1);
$t115 = !__ltu64($l4, $l6);
if ($t115) { break 2; }
$t116 = __loadI328U($l1);
$l5 = $t116;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t117 = ($l5 === $l8);
if ($t117) { continue 1; }
break;
}
$t118 = ($l81 === $l82);
if ($t118) { break 3; }
__storeI328((((($l3 + 120) & 0xFFFFFFFF) + (($l81 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l81 = __add64($l81, 1);
continue 2;
} while (false);
break;
}
$t119 = !__ltu64($l81, 25);
if ($t119) { break 2; }
F2018::run($l3, ($l3 + 120) & 0xFFFFFFFF, $l81, 1802267597);
$t120 = __loadI64($l3 + 16);
$l7 = $t120;
$t121 = __loadI64($l3 + 8);
$l4 = $t121;
$t122 = __loadI32($l3 + 4);
$l1 = $t122;
$t123 = __loadI32($l3);
$l8 = $t123;
break 7;
} while (false);
F41::run(901133798, 60);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(901133798, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(901133798, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(901133798, 163);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(901133798, 167);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l9 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = $l2 & 255;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t124 = !__ltu64($l12, $l6);
if ($t124) { break 2; }
$t125 = !__ltu64($l4, $l6);
if ($t125) { break 2; }
$t126 = __loadI328U($l1);
$l5 = $t126;
__storeI328((($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l12 = __add64($l12, 1);
$l4 = __add64($l4, (((int)(($l5 !== $l9)))));
continue 1;
}
} while (false);
$t127 = __ltu64($l10, $l4);
if ($t127) { break 2; }
do {
$t128 = ($l4 !== 0);
if ($t128) { break 1; }
F70::run($l11 & 4294967295);
$l8 = 0;
$l7 = 0;
} while (false);
$l1 = 0;
} while (false);
__storeI32($l0, $l8);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l4);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l3 + 144) & 0xFFFFFFFF;
return;
} while (false);
F41::run(901133798, 355);
throw new \RuntimeException('wasm trap: unreachable');
}
}
