<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F815 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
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
$l2 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
$l4 = 0;
do {
$t0 = __loadI328U($l1);
$t1 = ($t0 !== 2);
if ($t1) { break 1; }
$t2 = __loadI64($l1 + 16);
$l3 = $t2;
$t3 = __loadI32($l1 + 8);
$l5 = $t3;
$t4 = __loadI64($l1 + 24);
$l4 = $t4;
__storeI64($l2 + 200, 0);
__storeI64($l2 + 304, 0);
__storeI64($l2 + 296, 3);
__storeI32($l2 + 292, 0);
__storeI32($l2 + 288, 301029);
do {
do {
do {
do {
do {
do {
$t5 = ($l1 + 8) & 0xFFFFFFFF;
$l1 = (int)(($l4 < -6917529027641081856));
$l5 = ($l1) ? $t5 : $l5;
$l6 = ($l1) ? ((__shru64($l4, 56)) & 31) : $l3;
$t6 = F2051::run($l5, $l6, 0);
$l7 = $t6;
$t7 = !__ltu64($l7, $l6);
if ($t7) { break 1; }
$l8 = ($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t8 = __loadI328U($l8);
$l9 = $t8;
$l4 = __add64($l7, (((int)(($l9 === 45)))));
$t9 = !__ltu64($l4, $l6);
if ($t9) { break 1; }
$t10 = __loadI328U((($l5 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l1 = ($t10 + 4294967248) & 0xFFFFFFFF;
$l10 = $l1 & 255;
$t11 = ($l10 > 9);
if ($t11) { break 1; }
__storeI64($l2 + 312, $l1 & 255);
do {
do {
$t12 = ($l10 === 0);
if ($t12) { break 1; }
$t13 = F2052::run($l5, $l6, $l4, ($l2 + 312) & 0xFFFFFFFF);
$l3 = $t13;
break 2;
} while (false);
$l3 = __add64($l4, 1);
} while (false);
$l11 = 0;
do {
$t14 = !__ltu64($l3, $l6);
if ($t14) { break 1; }
$t15 = __loadI328U((($l5 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t16 = ($t15 !== 46);
if ($t16) { break 1; }
$l11 = __sub64($l3, $l4);
$t17 = __loadI64($l2 + 312);
$l12 = $t17;
do {
do {
do {
$l13 = __add64($l3, 1);
$t18 = !__ltu64($l13, $l6);
if ($t18) { break 1; }
$t19 = __ltu64(15, (__sub64($l6, $l13)));
if ($t19) { break 2; }
} while (false);
F2053::run(($l2 + 16) & 0xFFFFFFFF, $l5, $l6, $l13, $l11, $l12);
$t20 = __loadI64($l2 + 24);
$l14 = $t20;
$t21 = __loadI64($l2 + 16);
$l4 = $t21;
break 2;
} while (false);
$l4 = 0;
do {
$l1 = ($l5 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t22 = __loadI328U($l1);
$l10 = ($t22 + 4294967248) & 0xFFFFFFFF;
$t23 = __loadI328U($l1 + 1);
$l15 = ($t23 + 4294967248) & 0xFFFFFFFF;
$t24 = __loadI328U($l1 + 2);
$l16 = ($t24 + 4294967248) & 0xFFFFFFFF;
$t25 = __loadI328U($l1 + 3);
$l17 = ($t25 + 4294967248) & 0xFFFFFFFF;
$t26 = __loadI328U($l1 + 4);
$l18 = ($t26 + 4294967248) & 0xFFFFFFFF;
$t27 = __loadI328U($l1 + 5);
$l19 = ($t27 + 4294967248) & 0xFFFFFFFF;
$t28 = __loadI328U($l1 + 6);
$l20 = ($t28 + 4294967248) & 0xFFFFFFFF;
$t29 = __loadI328U($l1 + 7);
$l21 = ($t29 + 4294967248) & 0xFFFFFFFF;
$t30 = __loadI328U($l1 + 8);
$l22 = ($t30 + 4294967248) & 0xFFFFFFFF;
$t31 = __loadI328U($l1 + 9);
$l23 = ($t31 + 4294967248) & 0xFFFFFFFF;
$t32 = __loadI328U($l1 + 10);
$l24 = ($t32 + 4294967248) & 0xFFFFFFFF;
$t33 = __loadI328U($l1 + 11);
$l25 = ($t33 + 4294967248) & 0xFFFFFFFF;
$t34 = __loadI328U($l1 + 12);
$l26 = ($t34 + 4294967248) & 0xFFFFFFFF;
$t35 = __loadI328U($l1 + 13);
$l27 = ($t35 + 4294967248) & 0xFFFFFFFF;
$t36 = __loadI328U($l1 + 14);
$l28 = ($t36 + 4294967248) & 0xFFFFFFFF;
$t37 = __loadI328U($l1 + 15);
$l29 = ($t37 + 4294967248) & 0xFFFFFFFF;
$t38 = F748::run((0 - ((int)((($l10 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l15 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l16 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l17 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l18 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l19 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l20 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l21 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l22 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l23 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l24 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l25 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l26 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l27 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l28 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l29 & 255) > 9)))) & 0xFFFFFFFF);
$l1 = __ctz32(($t38 | 65536));
$t39 = ($l1 === 0);
if ($t39) { break 1; }
$l14 = 0;
$l30 = $l1;
$t40 = __ltu64(19, (__add64($l11, $l30)));
if ($t40) { break 2; }
$t41 = __loadI328U((($l1 + 428240) & 0xFFFFFFFF));
$t42 = __loadI328U((($l1 + 428241) & 0xFFFFFFFF));
$t43 = __loadI328U((($l1 + 428242) & 0xFFFFFFFF));
$t44 = __loadI328U((($l1 + 428243) & 0xFFFFFFFF));
$t45 = __loadI328U((($l1 + 428244) & 0xFFFFFFFF));
$t46 = __loadI328U((($l1 + 428245) & 0xFFFFFFFF));
$t47 = __loadI328U((($l1 + 428246) & 0xFFFFFFFF));
$t48 = __loadI328U((($l1 + 428247) & 0xFFFFFFFF));
$t49 = __loadI328U((($l1 + 428248) & 0xFFFFFFFF));
$t50 = __loadI328U((($l1 + 428249) & 0xFFFFFFFF));
$t51 = __loadI328U((($l1 + 428250) & 0xFFFFFFFF));
$t52 = __loadI328U((($l1 + 428251) & 0xFFFFFFFF));
$t53 = __loadI328U((($l1 + 428252) & 0xFFFFFFFF));
$t54 = __loadI328U((($l1 + 428253) & 0xFFFFFFFF));
$t55 = __loadI328U((($l1 + 428254) & 0xFFFFFFFF));
$t56 = __loadI328U((($l1 + 428255) & 0xFFFFFFFF));
F802::run(($l2 + 48) & 0xFFFFFFFF, $l10, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $l29, $t41, $t42, $t43, $t44, $t45, $t46, $t47, $t48, $t49, $t50, $t51, $t52, $t53, $t54, $t55, $t56);
$t57 = __loadI64((((($l1 << (3 & 31)) & 0xFFFFFFFF) + 406720) & 0xFFFFFFFF));
$t58 = __loadI328U($l2 + 48);
$t59 = __loadI328U($l2 + 49);
$t60 = __loadI328U($l2 + 50);
$t61 = __loadI328U($l2 + 51);
$t62 = __loadI328U($l2 + 52);
$t63 = __loadI328U($l2 + 53);
$t64 = __loadI328U($l2 + 54);
$t65 = __loadI328U($l2 + 55);
$t66 = __loadI328U($l2 + 56);
$t67 = __loadI328U($l2 + 57);
$t68 = __loadI328U($l2 + 58);
$t69 = __loadI328U($l2 + 59);
$t70 = __loadI328U($l2 + 60);
$t71 = __loadI328U($l2 + 61);
$t72 = __loadI328U($l2 + 62);
$t73 = __loadI328U($l2 + 63);
$t74 = F2054::run($t58, $t59, $t60, $t61, $t62, $t63, $t64, $t65, $t66, $t67, $t68, $t69, $t70, $t71, $t72, $t73);
$l14 = __add64((__mul64($t57, $l12)), $t74);
do {
$t75 = ($l1 !== 16);
if ($t75) { break 1; }
$l4 = __add64($l3, 17);
$t76 = !__ltu64($l4, $l6);
if ($t76) { break 1; }
$t77 = __loadI328U((($l5 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t78 = (((($t77 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t78) { break 1; }
F2053::run(($l2 + 32) & 0xFFFFFFFF, $l5, $l6, $l4, __add64($l11, 16), $l14);
do {
$t79 = __loadI64($l2 + 32);
$l4 = $t79;
$t80 = (((int)(($l4 === 0))) === 0);
if ($t80) { break 1; }
$l4 = 0;
break 3;
} while (false);
$t81 = __loadI64($l2 + 40);
$l14 = $t81;
$l4 = __add64($l4, 16);
break 3;
} while (false);
$l4 = $l30;
break 2;
} while (false);
$l14 = 0;
} while (false);
$t82 = ($l4 === 0);
if ($t82) { break 2; }
__storeI64($l2 + 312, $l14);
$l11 = __sub64(0, $l4);
$l3 = __add64($l13, $l4);
} while (false);
do {
$t83 = !__ltu64($l3, $l6);
if ($t83) { break 1; }
$t84 = __loadI328U((($l5 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t85 = (($t84 & 223) !== 69);
if ($t85) { break 1; }
$l4 = __add64($l3, 1);
$t86 = !__ltu64($l4, $l6);
if ($t86) { break 2; }
$t87 = __loadI328U((($l5 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l15 = $t87;
$l12 = ((($l15 + 4294967253) & 0xFFFFFFFF) & 253) ? $l4 : (__add64($l3, 2));
$l3 = (__ltu64($l6, $l12)) ? $l12 : $l6;
$l14 = __sub64($l12, $l3);
$l1 = ($l5 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = 0;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t88 = ((__add64($l14, $l4)) === 0);
if ($t88) { break 2; }
do {
$t89 = __loadI328U($l1);
$l10 = ($t89 + 4294967248) & 0xFFFFFFFF;
$t90 = (($l10 & 255) > 9);
if ($t90) { break 1; }
$t91 = __ltu64(3, $l4);
if ($t91) { break 5; }
$l13 = __add64((__mul64($l13, 10)), ($l10 & 255));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l4 = __add64($l4, 1);
continue 2;
} while (false);
break;
}
$l3 = __add64($l12, $l4);
} while (false);
$t92 = ($l3 === $l12);
if ($t92) { break 2; }
$l11 = __add64((((($l15 & 255) === 45)) ? (__sub64(0, $l13)) : $l13), $l11);
} while (false);
$t93 = F2055::run($l5, $l6, $l3);
$t94 = (($t93 & 1) === 0);
if ($t94) { break 1; }
$l4 = (($l9 === 45)) ? (PHP_INT_MIN) : 0;
do {
do {
$t95 = ($l11 !== 0);
if ($t95) { break 1; }
$t96 = __loadI64($l2 + 312);
$l4 = $l4 | (\unpack('q', \pack('e', (__u64tof($t96))))[1]);
break 2;
} while (false);
$t97 = __ltu64($l3, $l7);
if ($t97) { break 5; }
$t98 = __ltu64($l6, $l3);
if ($t98) { break 5; }
$t99 = __loadI64($l2 + 312);
F2056::run($l2, $l8, __sub64($l3, $l7), $t99, $l11, $l4);
$t100 = __loadI64($l2);
$t101 = ($t100 !== 0);
if ($t101) { break 2; }
$t102 = __loadI64($l2 + 8);
$l4 = $t102;
$t103 = !__ltu64(($l4 & 9223372036854775807), 9218868437227405312);
if ($t103) { break 2; }
} while (false);
$t104 = ($l3 !== 0);
if ($t104) { break 2; }
} while (false);
F2057::run(($l2 + 208) & 0xFFFFFFFF, $l5, $l6, ($l2 + 200) & 0xFFFFFFFF, $l7, ($l2 + 288) & 0xFFFFFFFF);
$t105 = __loadI64($l2 + 216);
$l4 = $t105;
$t106 = __loadI328U($l2 + 208);
$t107 = $t106;
if ($t107) { break 2; }
$t108 = __loadI64($l2 + 200);
$l3 = $t108;
} while (false);
F290::run(($l2 + 208) & 0xFFFFFFFF, $l5, $l6, $l3);
$t109 = __loadI328U($l2 + 208);
$t110 = $t109;
if ($t110) { break 3; }
$l3 = 1;
break 5;
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 64) & 0xFFFFFFFF, ($l2 + 224) & 0xFFFFFFFF, 64);
break 3;
} while (false);
F41::run(754860147, 275);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t111 = __loadI64($l2 + 216);
$l4 = $t111;
__copy($__bloodpdfEngineM, ($l2 + 64) & 0xFFFFFFFF, ($l2 + 224) & 0xFFFFFFFF, 64);
} while (false);
__storeI64($l2 + 128, $l4);
__copy($__bloodpdfEngineM, ($l2 + 136) & 0xFFFFFFFF, ($l2 + 64) & 0xFFFFFFFF, 64);
F295::run(($l2 + 128) & 0xFFFFFFFF);
$l3 = 0;
$l4 = 0;
} while (false);
__storeI64($l0 + 8, $l4);
__storeI64($l0, $l3);
$__bloodpdfEngineG0 = ($l2 + 320) & 0xFFFFFFFF;
}
}
