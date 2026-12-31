<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1316 {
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
$l4 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__fill($__bloodpdfEngineM, ($l4 + 320) & 0xFFFFFFFF, 0, 40);
do {
$t0 = ($l2 >= 129);
if ($t0) { break 1; }
$l5 = 4294967295;
do {
$t1 = __loadI64($l0 + 1512);
$l6 = $t1;
$t2 = !__ltu64($l1, $l6);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 1504);
$t4 = __loadI32((($t3 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 4);
$l5 = $t4;
} while (false);
$l7 = ($l0 + 1360) & 0xFFFFFFFF;
$l8 = ($l2 + 1) & 0xFFFFFFFF;
$l9 = ((($l4 + 72) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l1 = ((($l4 + 320) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t5 = ($l5 === 4294967295);
if ($t5) { break 1; }
$l10 = $l5;
$t6 = !__ltu64($l10, $l6);
if ($t6) { break 2; }
$t7 = __loadI32($l0 + 1504);
$l2 = __mul32($l5, 28);
$t8 = __loadI328U((($t7 + $l2) & 0xFFFFFFFF) + 26);
$t9 = ($t8 !== 1);
if ($t9) { break 6; }
F189::run(($l4 + 48) & 0xFFFFFFFF, $l7, $l5);
$t10 = __loadI64($l4 + 64);
$l6 = $t10;
__storeI64($l4 + 264, $l6);
$t11 = __loadI64($l4 + 56);
$l11 = $t11;
__storeI64($l4 + 256, $l11);
$t12 = __loadI32($l4 + 52);
__storeI32($l4 + 252, $t12);
$t13 = __loadI32($l4 + 48);
$l12 = $t13;
__storeI32($l4 + 248, $l12);
$l13 = 0;
do {
$l14 = (int)(($l6 < -6917529027641081856));
$t14 = ((($l14) ? ((__shru64($l6, 56)) & 31) : $l11) !== 5);
if ($t14) { break 1; }
$t15 = F20::run(($l14) ? (($l4 + 248) & 0xFFFFFFFF) : $l12, 271266, 5);
$l13 = (int)(($t15 === 0));
} while (false);
do {
$t16 = ($l6 < 1);
if ($t16) { break 1; }
F61::run(($l4 + 248) & 0xFFFFFFFF);
} while (false);
$t17 = ($l13 === 0);
if ($t17) { break 3; }
__storeI64($l4 + 312, 0);
__storeI64($l4 + 304, 4);
__storeI32($l4 + 300, 0);
__storeI32($l4 + 296, 269604);
F157::run(($l4 + 216) & 0xFFFFFFFF, $l7, $l5, ($l4 + 296) & 0xFFFFFFFF);
$t18 = __loadI328U($l4 + 216);
$t19 = $t18;
if ($t19) { break 4; }
$l6 = 0;
__storeI64($l4 + 288, 0);
__storeI64($l4 + 280, 10);
$l13 = 0;
__storeI32($l4 + 276, 0);
__storeI32($l4 + 272, 269598);
F157::run(($l4 + 184) & 0xFFFFFFFF, $l7, $l5, ($l4 + 272) & 0xFFFFFFFF);
$l12 = 309776;
$l11 = 0;
$t20 = __loadI328U($l4 + 184);
$t21 = ($t20 === 0);
if ($t21) { break 5; }
$t22 = __loadI64($l4 + 208);
$l11 = $t22;
$t23 = __loadI64($l4 + 200);
$l6 = $t23;
$t24 = __loadI32($l4 + 196);
$l13 = $t24;
$t25 = __loadI32($l4 + 192);
$l12 = $t25;
break 5;
} while (false);
$t26 = __loadI328U($l4 + 320);
$t27 = ($t26 !== 1);
if ($t27) { break 11; }
F1317::run(($l4 + 320) & 0xFFFFFFFF);
break 11;
} while (false);
F41::run(1012158656, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1316::run($l0, $l5, $l8, $l3);
break 3;
} while (false);
$t28 = __loadI64($l4 + 240);
$l11 = $t28;
$t29 = __loadI64($l4 + 232);
$l6 = $t29;
$t30 = __loadI32($l4 + 228);
$l13 = $t30;
$t31 = __loadI32($l4 + 224);
$l12 = $t31;
} while (false);
__storeI64($l4 + 376, $l11);
__storeI64($l4 + 368, $l6);
__storeI32($l4 + 364, $l13);
__storeI32($l4 + 360, $l12);
F1196::run(($l4 + 144) & 0xFFFFFFFF, $l0, ($l4 + 360) & 0xFFFFFFFF);
do {
$t32 = __loadI64($l4 + 376);
$t33 = ($t32 < 1);
if ($t33) { break 1; }
F61::run(($l4 + 360) & 0xFFFFFFFF);
} while (false);
do {
$t34 = __loadI328U($l4 + 320);
$t35 = ($t34 !== 1);
if ($t35) { break 1; }
F1317::run(($l4 + 320) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 320) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF, 40);
__copy($__bloodpdfEngineM, ($l4 + 104) & 0xFFFFFFFF, ($l4 + 320) & 0xFFFFFFFF, 40);
F1318::run(($l4 + 104) & 0xFFFFFFFF, ($l4 + 320) & 0xFFFFFFFF);
$t36 = __loadI328U($l4 + 104);
$t37 = ($t36 === 0);
if ($t37) { break 1; }
$t38 = __loadI64($l1);
$l6 = $t38;
__storeI64($l1, 0);
$t39 = __loadI64($l1 + 8);
$l11 = $t39;
__storeI64($l1 + 8, 0);
$t40 = __loadI64($l1 + 16);
$l15 = $t40;
__storeI64($l1 + 16, 0);
$t41 = __loadI64($l1 + 24);
$l16 = $t41;
__storeI64($l1 + 24, 0);
__storeI64($l4 + 96, $l16);
__storeI64($l4 + 88, $l15);
__storeI64($l4 + 80, $l11);
__storeI64($l4 + 72, $l6);
do {
$t42 = (($l6 & 0xFFFFFFFF)) & 255;
if ($t42) { break 1; }
$l6 = __rotl64((__mul64($l10, -3372029247567499371)), 32);
do {
$t43 = __loadI64($l3 + 56);
$l11 = $t43;
$t44 = __ltu64($l11, 2);
if ($t44) { break 1; }
$t45 = __loadI64($l3 + 120);
$l15 = $t45;
$t46 = ($l15 < 1);
if ($t46) { break 1; }
do {
$t47 = __loadI32($l3 + 48);
$l17 = $t47;
$l16 = (__add64($l11, -2)) & $l6;
$l13 = ($l17 + ((((((__add64($l11, 4294967294)) & $l16) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t48 = __loadI328U($l13);
$l14 = $t48;
$l18 = __shru64($l6, 25);
$l12 = (($l18 & 0xFFFFFFFF)) & 127;
$t49 = __loadI328U($l13 + 1);
$l19 = $t49;
$t50 = __loadI328U($l13 + 2);
$l20 = $t50;
$t51 = __loadI328U($l13 + 3);
$l21 = $t51;
$t52 = __loadI328U($l13 + 4);
$l22 = $t52;
$t53 = __loadI328U($l13 + 5);
$l23 = $t53;
$t54 = __loadI328U($l13 + 6);
$l24 = $t54;
$t55 = __loadI328U($l13 + 7);
$l25 = $t55;
$t56 = __loadI328U($l13 + 8);
$l26 = $t56;
$t57 = __loadI328U($l13 + 9);
$l27 = $t57;
$t58 = __loadI328U($l13 + 10);
$l28 = $t58;
$t59 = __loadI328U($l13 + 11);
$l29 = $t59;
$t60 = __loadI328U($l13 + 12);
$l30 = $t60;
$t61 = __loadI328U($l13 + 13);
$l31 = $t61;
$t62 = __loadI328U($l13 + 14);
$l32 = $t62;
$t63 = __loadI328U($l13 + 15);
$l33 = $t63;
$t64 = F748::run((0 - ((int)(($l14 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l32 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l33 === $l12)))) & 0xFFFFFFFF);
$l13 = $t64;
$t65 = ($l13 === 0);
if ($t65) { break 1; }
do {
$t66 = (($l13 & (($l13 + 4294967295) & 0xFFFFFFFF)) === 0);
if ($t66) { break 1; }
$t67 = F1319::run($l3, $l5, $l9, $l6);
break 5;
} while (false);
$l34 = ($l16 << (3 & 63)) | (((__ctz32($l13)) & 15));
$t68 = __loadI64($l3 + 80);
$t69 = !__ltu64($l34, $t68);
if ($t69) { break 6; }
$t70 = __loadI64($l3 + 104);
$t71 = __loadI32($l3 + 72);
$t72 = __loadI32((($t71 + (((($l34 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t72;
$t73 = !__ltu64($l13, $t70);
if ($t73) { break 7; }
$t74 = __loadI32($l3 + 96);
$t75 = __loadI32((($t74 + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t76 = ($t75 !== (($l6 & 0xFFFFFFFF)));
if ($t76) { break 1; }
$t77 = F1319::run($l3, $l5, $l9, $l6);
break 4;
} while (false);
$t78 = F748::run((0 - ((int)(($l14 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l32 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l33 === 128)))) & 0xFFFFFFFF);
$l13 = $t78;
$t79 = ($l13 === 0);
if ($t79) { break 1; }
__storeI64($l3 + 120, __add64($l15, -1));
$l15 = ($l16 << (3 & 63)) | (((__ctz32($l13)) & 15));
$l16 = __shru64($l15, 3);
$t80 = !__ltu64($l16, $l11);
if ($t80) { break 7; }
$t81 = __loadI64($l3 + 8);
$l11 = $t81;
$l13 = ($l17 + (((($l16 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t82 = __loadI64($l13);
__storeI64($l13, $t82 ^ ((($l18 & 127) | 128) << (($l15 << (3 & 63)) & 63)));
$t83 = __loadI64($l3 + 80);
$t84 = !__ltu64($l15, $t83);
if ($t84) { break 8; }
$t85 = __loadI32($l3 + 72);
$l12 = ($l11 & 0xFFFFFFFF);
__storeI32((($t85 + (((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l12);
$t86 = __loadI32($l3 + 96);
$l13 = $t86;
$l14 = ($l6 & 0xFFFFFFFF);
do {
$t87 = __loadI64($l3 + 104);
$l6 = $t87;
$t88 = __loadI64($l3 + 112);
$l15 = $t88;
$t89 = __ltu64($l6, $l15);
if ($t89) { break 1; }
F68::run(($l4 + 32) & 0xFFFFFFFF, $l13, $l6, $l15, 4, 3608334627);
$t90 = __loadI32($l4 + 32);
$l13 = $t90;
$t91 = __loadI64($l4 + 40);
$l15 = $t91;
__storeI64($l3 + 96, 0);
__storeI64($l3 + 112, $l15);
__storeI32($l3 + 96, $l13);
} while (false);
__storeI64($l3 + 104, __add64($l6, 1));
__storeI32((($l13 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l14);
$t92 = __loadI32($l3);
$l13 = $t92;
do {
$t93 = __loadI64($l3 + 16);
$l6 = $t93;
$t94 = __ltu64($l11, $l6);
if ($t94) { break 1; }
F68::run(($l4 + 16) & 0xFFFFFFFF, $l13, $l11, $l6, 4, 3608334627);
$t95 = __loadI32($l4 + 16);
$l13 = $t95;
$t96 = __loadI64($l4 + 24);
$l6 = $t96;
__storeI64($l3, 0);
__storeI64($l3 + 16, $l6);
__storeI32($l3, $l13);
} while (false);
__storeI64($l3 + 8, __add64($l11, 1));
__storeI32((($l13 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l5);
$t97 = __loadI32($l3 + 24);
$l5 = $t97;
do {
$t98 = __loadI64($l3 + 32);
$l6 = $t98;
$t99 = __loadI64($l3 + 40);
$l11 = $t99;
$t100 = __ltu64($l6, $l11);
if ($t100) { break 1; }
F68::run($l4, $l5, $l6, $l11, 24, 3608334627);
$t101 = __loadI32($l4);
$l5 = $t101;
$t102 = __loadI64($l4 + 8);
$l11 = $t102;
__storeI64($l3 + 24, 0);
__storeI64($l3 + 40, $l11);
__storeI32($l3 + 24, $l5);
} while (false);
__storeI64($l3 + 32, __add64($l6, 1));
$l5 = ($l5 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t103 = __loadI64($l9 + 16);
__storeI64($l5 + 16, $t103);
$t104 = __loadI64($l9 + 8);
__storeI64($l5 + 8, $t104);
$t105 = __loadI64($l9);
__storeI64($l5, $t105);
break 3;
} while (false);
$t106 = F1319::run($l3, $l5, $l9, $l6);
break 2;
} while (false);
F1320::run(($l4 + 72) & 0xFFFFFFFF);
} while (false);
$l5 = 4294967295;
$t107 = __loadI64($l0 + 1512);
$l6 = $t107;
$t108 = !__ltu64($l10, $l6);
if ($t108) { continue 1; }
$t109 = __loadI32($l0 + 1504);
$t110 = __loadI32((($t109 + $l2) & 0xFFFFFFFF) + 8);
$l5 = $t110;
continue 1;
}
} while (false);
F41::run(1739189379, 60);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1739189379, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1804167313, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1804167313, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 384) & 0xFFFFFFFF;
}
}
