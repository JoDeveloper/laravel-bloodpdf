<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1170 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l8 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__storeI64($l8 + 456, 0);
__storeI64($l8 + 448, 0);
__storeI64($l8 + 440, 0);
$l9 = __sub64($l2, (((int)(($l2 !== 0)))));
$l10 = $l4 - $l6;
$l11 = $l4 + $l6;
$t0 = F1376::run($l4, $l10, $l11);
$l12 = $t0;
$l13 = $l5 - $l6;
$l14 = $l5 + $l6;
$t1 = F1376::run($l5, $l13, $l14);
$l15 = $t1;
$l16 = $l7 & 1;
$l17 = 0;
$l2 = 0;
$l18 = 0;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = ($l1 + (__mul32((($l19 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t2 = __loadI32($l8 + 432);
$l21 = $t2;
$t3 = __loadI32($l8 + 436);
$l22 = $t3;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l9 === $l19);
if ($t4) { break 2; }
$t5 = __loadI328U((($l20 + 75) & 0xFFFFFFFF));
$l21 = $t5;
$l23 = ($l20 + 40) & 0xFFFFFFFF;
$t6 = __loadF64($l23);
$l24 = $t6;
do {
do {
do {
do {
$t7 = __loadI328U((($l20 + 35) & 0xFFFFFFFF));
$t8 = $t7;
if ($t8) { break 1; }
do {
$t9 = $l21 & 255;
if ($t9) { break 1; }
$t10 = __loadI32((($l20 + 32) & 0xFFFFFFFF));
$l22 = $t10;
break 3;
} while (false);
$t11 = __loadI328U((($l20 + 74) & 0xFFFFFFFF));
$t12 = __loadI328U((($l20 + 73) & 0xFFFFFFFF));
$t13 = __loadI328U((($l20 + 72) & 0xFFFFFFFF));
$l22 = ((($t11 << (16 & 31)) & 0xFFFFFFFF) | (($t12 << (8 & 31)) & 0xFFFFFFFF)) | $t13;
break 2;
} while (false);
$t14 = __loadI32((($l20 + 32) & 0xFFFFFFFF));
$l22 = $t14;
$t15 = (($l21 & 255) === 0);
if ($t15) { break 2; }
} while (false);
$t16 = __loadI32((($l20 + 72) & 0xFFFFFFFF));
$l21 = $t16;
break 2;
} while (false);
$l21 = $l22 & 16777215;
} while (false);
$t17 = __loadF64($l20);
$l25 = $t17;
$l19 = __add64($l19, 1);
$l20 = $l23;
$l26 = $l24 - $l25;
$t18 = ($l26 <= (1.0E-6));
if ($t18) { continue 1; }
break;
}
__storeI32($l8 + 432, $l21);
__storeI32($l8 + 436, $l22);
$l27 = __sat_u64((\ceil((__fdiv(($l26 * (360.0)), (5.0))))));
$l28 = (__ltu64(1, $l27)) ? $l27 : 1;
$l29 = __u64tof($l28);
$l27 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l27 === $l28);
if ($t19) { continue 3; }
$l24 = __fdiv((__u64tof($l27)), $l29);
F1377::run(($l8 + 428) & 0xFFFFFFFF, ($l8 + 436) & 0xFFFFFFFF, ($l8 + 432) & 0xFFFFFFFF, $l24);
$l24 = $l3 + (($l25 + ($l26 * $l24)) * (360.0));
$l27 = __add64($l27, 1);
$l30 = __fdiv((__u64tof($l27)), $l29);
F1377::run(($l8 + 424) & 0xFFFFFFFF, ($l8 + 436) & 0xFFFFFFFF, ($l8 + 432) & 0xFFFFFFFF, $l30);
$l30 = $l3 + (($l25 + ($l26 * $l30)) * (360.0));
do {
$t20 = __loadI328U($l8 + 431);
$t21 = $t20;
if ($t21) { break 1; }
$t22 = __loadI328U($l8 + 438);
__storeI328($l8 + 430, $t22);
$t23 = __loadI3216U($l8 + 436);
__storeI3216($l8 + 428, $t23);
} while (false);
$l24 = $l24 * (0.017453292519943295);
$l30 = $l30 * (0.017453292519943295);
do {
$t24 = __loadI328U($l8 + 427);
$t25 = $t24;
if ($t25) { break 1; }
$t26 = __loadI328U($l8 + 434);
__storeI328($l8 + 426, $t26);
$t27 = __loadI3216U($l8 + 432);
__storeI3216($l8 + 424, $t27);
} while (false);
$t28 = F332::run($l24);
$l31 = $l6 * $t28;
$t29 = F323::run($l24);
$l32 = $l6 * $t29;
$t30 = F332::run($l30);
$l33 = $l6 * $t30;
$t31 = F323::run($l30);
$l34 = $l6 * $t31;
do {
$t32 = __ltu64($l2, $l17);
if ($t32) { break 1; }
F68::run(($l8 + 280) & 0xFFFFFFFF, $l18, $l2, $l17, 1, 3447092075);
__storeI64($l8 + 440, 0);
$t33 = __loadI32($l8 + 280);
$l18 = $t33;
__storeI32($l8 + 440, $l18);
$t34 = __loadI64($l8 + 288);
__storeI64($l8 + 456, $t34);
} while (false);
$l24 = $l4 + $l31;
$l30 = $l5 + $l32;
$l31 = $l4 + $l33;
$l32 = $l5 + $l34;
__storeI328((($l18 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), 0);
__storeI64($l8 + 448, __add64($l2, 1));
$l2 = 4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t35 = ($l2 === 0);
if ($t35) { break 2; }
F1378::run(($l8 + 440) & 0xFFFFFFFF, $l12);
F1378::run(($l8 + 440) & 0xFFFFFFFF, $l15);
$l2 = __add64($l2, -1);
continue 1;
}
} while (false);
$l33 = $l31 - $l4;
$t36 = F1376::run($l4 + (__fdiv($l33, (3.0))), $l10, $l11);
F1378::run(($l8 + 440) & 0xFFFFFFFF, $t36);
$l34 = $l32 - $l5;
$t37 = F1376::run($l5 + (__fdiv($l34, (3.0))), $l13, $l14);
F1378::run(($l8 + 440) & 0xFFFFFFFF, $t37);
$t38 = F1376::run($l4 + (__fdiv(($l33 + $l33), (3.0))), $l10, $l11);
F1378::run(($l8 + 440) & 0xFFFFFFFF, $t38);
$t39 = F1376::run($l5 + (__fdiv(($l34 + $l34), (3.0))), $l13, $l14);
F1378::run(($l8 + 440) & 0xFFFFFFFF, $t39);
$t40 = F1376::run($l31, $l10, $l11);
F1378::run(($l8 + 440) & 0xFFFFFFFF, $t40);
$t41 = F1376::run($l32, $l13, $l14);
F1378::run(($l8 + 440) & 0xFFFFFFFF, $t41);
$l33 = $l24 - $l31;
$t42 = F1376::run($l31 + (__fdiv($l33, (3.0))), $l10, $l11);
F1378::run(($l8 + 440) & 0xFFFFFFFF, $t42);
$l34 = $l30 - $l32;
$t43 = F1376::run($l32 + (__fdiv($l34, (3.0))), $l13, $l14);
F1378::run(($l8 + 440) & 0xFFFFFFFF, $t43);
$t44 = F1376::run($l31 + (__fdiv(($l33 + $l33), (3.0))), $l10, $l11);
F1378::run(($l8 + 440) & 0xFFFFFFFF, $t44);
$t45 = F1376::run($l32 + (__fdiv(($l34 + $l34), (3.0))), $l13, $l14);
F1378::run(($l8 + 440) & 0xFFFFFFFF, $t45);
$t46 = F1376::run($l24, $l10, $l11);
F1378::run(($l8 + 440) & 0xFFFFFFFF, $t46);
$t47 = F1376::run($l30, $l13, $l14);
F1378::run(($l8 + 440) & 0xFFFFFFFF, $t47);
$l31 = $l4 - $l24;
$t48 = F1376::run($l24 + (__fdiv($l31, (3.0))), $l10, $l11);
F1378::run(($l8 + 440) & 0xFFFFFFFF, $t48);
$l32 = $l5 - $l30;
$t49 = F1376::run($l30 + (__fdiv($l32, (3.0))), $l13, $l14);
F1378::run(($l8 + 440) & 0xFFFFFFFF, $t49);
$t50 = F1376::run($l24 + (__fdiv(($l31 + $l31), (3.0))), $l10, $l11);
F1378::run(($l8 + 440) & 0xFFFFFFFF, $t50);
$t51 = F1376::run($l30 + (__fdiv(($l32 + $l32), (3.0))), $l13, $l14);
F1378::run(($l8 + 440) & 0xFFFFFFFF, $t51);
$t52 = __loadI64($l8 + 456);
$l17 = $t52;
$t53 = __loadI64($l8 + 448);
$l2 = $t53;
$t54 = __loadI32($l8 + 440);
$l18 = $t54;
do {
do {
do {
do {
do {
$t55 = $l16;
if ($t55) { break 1; }
$t56 = __loadI328U($l8 + 428);
$l20 = $t56;
$t57 = !__ltu64($l2, $l17);
if ($t57) { break 2; }
break 3;
} while (false);
$t58 = __loadI328U($l8 + 431);
$l20 = $t58;
do {
$t59 = __ltu64($l2, $l17);
if ($t59) { break 1; }
F68::run(($l8 + 72) & 0xFFFFFFFF, $l18, $l2, $l17, 1, 3447092075);
__storeI64($l8 + 440, 0);
$t60 = __loadI32($l8 + 72);
$l18 = $t60;
__storeI32($l8 + 440, $l18);
$t61 = __loadI64($l8 + 80);
$l17 = $t61;
__storeI64($l8 + 456, $l17);
} while (false);
__storeI328((($l18 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l20);
$l35 = __add64($l2, 1);
__storeI64($l8 + 448, $l35);
$t62 = __loadI328U($l8 + 427);
$l20 = $t62;
do {
$t63 = __ltu64($l35, $l17);
if ($t63) { break 1; }
F68::run(($l8 + 56) & 0xFFFFFFFF, $l18, $l35, $l17, 1, 3447092075);
__storeI64($l8 + 440, 0);
$t64 = __loadI32($l8 + 56);
$l18 = $t64;
__storeI32($l8 + 440, $l18);
$t65 = __loadI64($l8 + 64);
$l17 = $t65;
__storeI64($l8 + 456, $l17);
} while (false);
__storeI328((($l18 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l20);
$t66 = __loadI328U($l8 + 427);
$l20 = $t66;
do {
$l35 = __add64($l2, 2);
$t67 = __ltu64($l35, $l17);
if ($t67) { break 1; }
F68::run(($l8 + 40) & 0xFFFFFFFF, $l18, $l35, $l17, 1, 3447092075);
__storeI64($l8 + 440, 0);
$t68 = __loadI32($l8 + 40);
$l18 = $t68;
__storeI32($l8 + 440, $l18);
$t69 = __loadI64($l8 + 48);
$l17 = $t69;
__storeI64($l8 + 456, $l17);
} while (false);
__storeI328((($l18 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l20);
$t70 = __loadI328U($l8 + 431);
$l20 = $t70;
do {
$l35 = __add64($l2, 3);
$t71 = !__ltu64($l35, $l17);
if ($t71) { break 1; }
$l36 = 4;
break 5;
} while (false);
F68::run(($l8 + 24) & 0xFFFFFFFF, $l18, $l35, $l17, 1, 3447092075);
$l36 = 4;
$t72 = __loadI64($l8 + 32);
$l17 = $t72;
$t73 = __loadI64($l8 + 24);
$l37 = $t73;
break 3;
} while (false);
F68::run(($l8 + 264) & 0xFFFFFFFF, $l18, $l2, $l17, 1, 3447092075);
__storeI64($l8 + 440, 0);
$t74 = __loadI32($l8 + 264);
$l18 = $t74;
__storeI32($l8 + 440, $l18);
$t75 = __loadI64($l8 + 272);
$l17 = $t75;
__storeI64($l8 + 456, $l17);
} while (false);
__storeI328((($l18 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l20);
$l35 = __add64($l2, 1);
__storeI64($l8 + 448, $l35);
$t76 = __loadI328U($l8 + 429);
$l20 = $t76;
do {
$t77 = __ltu64($l35, $l17);
if ($t77) { break 1; }
F68::run(($l8 + 248) & 0xFFFFFFFF, $l18, $l35, $l17, 1, 3447092075);
__storeI64($l8 + 440, 0);
$t78 = __loadI32($l8 + 248);
$l18 = $t78;
__storeI32($l8 + 440, $l18);
$t79 = __loadI64($l8 + 256);
$l17 = $t79;
__storeI64($l8 + 456, $l17);
} while (false);
__storeI328((($l18 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l20);
$t80 = __loadI328U($l8 + 430);
$l20 = $t80;
do {
$l35 = __add64($l2, 2);
$t81 = __ltu64($l35, $l17);
if ($t81) { break 1; }
F68::run(($l8 + 232) & 0xFFFFFFFF, $l18, $l35, $l17, 1, 3447092075);
__storeI64($l8 + 440, 0);
$t82 = __loadI32($l8 + 232);
$l18 = $t82;
__storeI32($l8 + 440, $l18);
$t83 = __loadI64($l8 + 240);
$l17 = $t83;
__storeI64($l8 + 456, $l17);
} while (false);
__storeI328((($l18 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l20);
$t84 = __loadI328U($l8 + 424);
$l20 = $t84;
do {
$l35 = __add64($l2, 3);
$t85 = __ltu64($l35, $l17);
if ($t85) { break 1; }
F68::run(($l8 + 216) & 0xFFFFFFFF, $l18, $l35, $l17, 1, 3447092075);
__storeI64($l8 + 440, 0);
$t86 = __loadI32($l8 + 216);
$l18 = $t86;
__storeI32($l8 + 440, $l18);
$t87 = __loadI64($l8 + 224);
$l17 = $t87;
__storeI64($l8 + 456, $l17);
} while (false);
__storeI328((($l18 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l20);
$l35 = __add64($l2, 4);
__storeI64($l8 + 448, $l35);
$t88 = __loadI328U($l8 + 425);
$l20 = $t88;
do {
$t89 = __ltu64($l35, $l17);
if ($t89) { break 1; }
F68::run(($l8 + 200) & 0xFFFFFFFF, $l18, $l35, $l17, 1, 3447092075);
__storeI64($l8 + 440, 0);
$t90 = __loadI32($l8 + 200);
$l18 = $t90;
__storeI32($l8 + 440, $l18);
$t91 = __loadI64($l8 + 208);
$l17 = $t91;
__storeI64($l8 + 456, $l17);
} while (false);
__storeI328((($l18 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l20);
$t92 = __loadI328U($l8 + 426);
$l20 = $t92;
do {
$l35 = __add64($l2, 5);
$t93 = __ltu64($l35, $l17);
if ($t93) { break 1; }
F68::run(($l8 + 184) & 0xFFFFFFFF, $l18, $l35, $l17, 1, 3447092075);
__storeI64($l8 + 440, 0);
$t94 = __loadI32($l8 + 184);
$l18 = $t94;
__storeI32($l8 + 440, $l18);
$t95 = __loadI64($l8 + 192);
$l17 = $t95;
__storeI64($l8 + 456, $l17);
} while (false);
__storeI328((($l18 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l20);
$t96 = __loadI328U($l8 + 424);
$l20 = $t96;
do {
$l35 = __add64($l2, 6);
$t97 = __ltu64($l35, $l17);
if ($t97) { break 1; }
F68::run(($l8 + 168) & 0xFFFFFFFF, $l18, $l35, $l17, 1, 3447092075);
__storeI64($l8 + 440, 0);
$t98 = __loadI32($l8 + 168);
$l18 = $t98;
__storeI32($l8 + 440, $l18);
$t99 = __loadI64($l8 + 176);
$l17 = $t99;
__storeI64($l8 + 456, $l17);
} while (false);
__storeI328((($l18 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l20);
$l35 = __add64($l2, 7);
__storeI64($l8 + 448, $l35);
$t100 = __loadI328U($l8 + 425);
$l20 = $t100;
do {
$t101 = __ltu64($l35, $l17);
if ($t101) { break 1; }
F68::run(($l8 + 152) & 0xFFFFFFFF, $l18, $l35, $l17, 1, 3447092075);
__storeI64($l8 + 440, 0);
$t102 = __loadI32($l8 + 152);
$l18 = $t102;
__storeI32($l8 + 440, $l18);
$t103 = __loadI64($l8 + 160);
$l17 = $t103;
__storeI64($l8 + 456, $l17);
} while (false);
__storeI328((($l18 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l20);
$t104 = __loadI328U($l8 + 426);
$l20 = $t104;
do {
$l35 = __add64($l2, 8);
$t105 = __ltu64($l35, $l17);
if ($t105) { break 1; }
F68::run(($l8 + 136) & 0xFFFFFFFF, $l18, $l35, $l17, 1, 3447092075);
__storeI64($l8 + 440, 0);
$t106 = __loadI32($l8 + 136);
$l18 = $t106;
__storeI32($l8 + 440, $l18);
$t107 = __loadI64($l8 + 144);
$l17 = $t107;
__storeI64($l8 + 456, $l17);
} while (false);
__storeI328((($l18 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l20);
$t108 = __loadI328U($l8 + 428);
$l20 = $t108;
do {
$l35 = __add64($l2, 9);
$t109 = __ltu64($l35, $l17);
if ($t109) { break 1; }
F68::run(($l8 + 120) & 0xFFFFFFFF, $l18, $l35, $l17, 1, 3447092075);
__storeI64($l8 + 440, 0);
$t110 = __loadI32($l8 + 120);
$l18 = $t110;
__storeI32($l8 + 440, $l18);
$t111 = __loadI64($l8 + 128);
$l17 = $t111;
__storeI64($l8 + 456, $l17);
} while (false);
__storeI328((($l18 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l20);
$l35 = __add64($l2, 10);
__storeI64($l8 + 448, $l35);
$t112 = __loadI328U($l8 + 429);
$l20 = $t112;
do {
$t113 = __ltu64($l35, $l17);
if ($t113) { break 1; }
F68::run(($l8 + 104) & 0xFFFFFFFF, $l18, $l35, $l17, 1, 3447092075);
__storeI64($l8 + 440, 0);
$t114 = __loadI32($l8 + 104);
$l18 = $t114;
__storeI32($l8 + 440, $l18);
$t115 = __loadI64($l8 + 112);
$l17 = $t115;
__storeI64($l8 + 456, $l17);
} while (false);
__storeI328((($l18 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l20);
$t116 = __loadI328U($l8 + 430);
$l20 = $t116;
do {
$l35 = __add64($l2, 11);
$t117 = !__ltu64($l35, $l17);
if ($t117) { break 1; }
$l36 = 12;
break 3;
} while (false);
F68::run(($l8 + 88) & 0xFFFFFFFF, $l18, $l35, $l17, 1, 3447092075);
$l36 = 12;
$t118 = __loadI64($l8 + 96);
$l17 = $t118;
$t119 = __loadI64($l8 + 88);
$l37 = $t119;
} while (false);
__storeI64($l8 + 440, 0);
__storeI64($l8 + 456, $l17);
$l18 = ($l37 & 0xFFFFFFFF);
__storeI32($l8 + 440, $l18);
} while (false);
__storeI328((($l18 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l20);
$l2 = __add64($l2, $l36);
__storeI64($l8 + 448, $l2);
continue 1;
}
} while (false);
break;
}
__storeI32($l8 + 432, $l21);
__storeI32($l8 + 436, $l22);
__storeI64($l8 + 392, 0);
__storeI64($l8 + 400, 0);
__storeI64($l8 + 408, 0);
__storeI64($l8 + 416, 0);
__storeI64($l8 + 384, 0);
__storeI64($l8 + 376, 27);
__storeI32($l8 + 372, 0);
__storeI32($l8 + 368, 305639);
F89::run(($l8 + 392) & 0xFFFFFFFF, ($l8 + 368) & 0xFFFFFFFF);
__storeI64($l8 + 360, 0);
$l12 = $l7 & 1;
__storeI64($l8 + 352, ($l12) ? 11 : 10);
__storeI32($l8 + 348, 0);
__storeI32($l8 + 344, ($l12) ? 263092 : 277771);
F89::run(($l8 + 392) & 0xFFFFFFFF, ($l8 + 344) & 0xFFFFFFFF);
__storeI64($l8 + 336, 0);
__storeI64($l8 + 328, 67);
__storeI32($l8 + 324, 0);
__storeI32($l8 + 320, 273174);
F89::run(($l8 + 392) & 0xFFFFFFFF, ($l8 + 320) & 0xFFFFFFFF);
F94::run(($l8 + 392) & 0xFFFFFFFF, $l10);
F88::run(($l8 + 392) & 0xFFFFFFFF, 32);
F94::run(($l8 + 392) & 0xFFFFFFFF, $l11);
F88::run(($l8 + 392) & 0xFFFFFFFF, 32);
F94::run(($l8 + 392) & 0xFFFFFFFF, $l13);
F88::run(($l8 + 392) & 0xFFFFFFFF, 32);
F94::run(($l8 + 392) & 0xFFFFFFFF, $l14);
__storeI64($l8 + 312, 0);
__storeI64($l8 + 304, ($l12) ? 5 : 13);
__storeI32($l8 + 300, 0);
__storeI32($l8 + 296, ($l12) ? 272714 : 272706);
F89::run(($l8 + 392) & 0xFFFFFFFF, ($l8 + 296) & 0xFFFFFFFF);
F120::run(($l8 + 8) & 0xFFFFFFFF, ($l8 + 392) & 0xFFFFFFFF);
$t120 = __loadI32($l8 + 8);
$t121 = __loadI64($l8 + 16);
$t122 = __loadI32($l8 + 440);
$t123 = __loadI64($l8 + 448);
$l2 = $t123;
$t124 = F523::run($l0, $t120, $t121, (($l2 === 0)) ? 437376 : $t122, $l2, 1);
$l12 = $t124;
F118::run(($l8 + 392) & 0xFFFFFFFF);
do {
$t125 = __loadI64($l8 + 456);
$t126 = ($t125 === 0);
if ($t126) { break 1; }
$t127 = __loadI6432U($l8 + 440);
F70::run($t127);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 464) & 0xFFFFFFFF;
return $l12;
}
}
