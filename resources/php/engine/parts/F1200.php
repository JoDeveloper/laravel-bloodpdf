<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1200 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0;
$l17 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l17;
do {
do {
$t0 = (($l2 & 255) !== 1);
if ($t0) { break 1; }
$t1 = __loadF64($l15 + 24);
$l10 = $t1;
$t2 = __loadF64($l15 + 8);
$l5 = $t2;
$t3 = __loadF64($l16 + 24);
$l11 = $t3;
$t4 = __loadF64($l16 + 8);
$l7 = $t4;
$l3 = ((($l3 - $l10) - $l5) - $l11) - $l7;
$l3 = (($l3 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l3))[1]) & 9223372036854775807))) ? (0.0) : $l3) : (0.0);
do {
do {
$t5 = (($l8 & 255) === 0);
if ($t5) { break 1; }
$t6 = __loadI328U((($l1 + 2853) & 0xFFFFFFFF));
$t7 = __loadF64($l15);
$l12 = $t7;
$t8 = __loadF64($l15 + 16);
$l18 = $t8;
$t9 = __loadF64($l16);
$l19 = $t9;
$t10 = __loadF64($l16 + 16);
$l20 = $t10;
$t11 = F1056::run($t6, $l9, $l12, $l18, $l19, $l20);
$l9 = $t11;
break 2;
} while (false);
$l9 = __fdiv($l3, $l12);
$t12 = __loadF64($l16 + 16);
$l20 = $t12;
$t13 = __loadF64($l16);
$l19 = $t13;
$t14 = __loadF64($l15 + 16);
$l18 = $t14;
$t15 = __loadF64($l15);
$l12 = $t15;
} while (false);
$t16 = F945::run($l1, $l3, $l13, $l5, $l10, $l7, $l11);
$l13 = $t16;
$t17 = F1103::run($l1, $l9, $l14, $l12, $l18, $l19, $l20);
$l14 = $t17;
break 2;
} while (false);
do {
$t18 = (($l4 & 255) !== 1);
if ($t18) { break 1; }
$t19 = (($l6 & 255) !== 1);
if ($t19) { break 1; }
$t20 = __loadF64($l15 + 8);
$t21 = __loadF64($l15 + 24);
$t22 = __loadF64($l16 + 8);
$t23 = __loadF64($l16 + 24);
$t24 = F945::run($l1, $l5, $l13, $t20, $t21, $t22, $t23);
$l13 = $t24;
$t25 = __loadF64($l15);
$t26 = __loadF64($l15 + 16);
$t27 = __loadF64($l16);
$t28 = __loadF64($l16 + 16);
$t29 = F1103::run($l1, $l7, $l14, $t25, $t26, $t27, $t28);
$l14 = $t29;
break 2;
} while (false);
do {
$t30 = (($l4 & 255) !== 1);
if ($t30) { break 1; }
$t31 = __loadF64($l15 + 8);
$t32 = __loadF64($l15 + 24);
$t33 = __loadF64($l16 + 8);
$t34 = __loadF64($l16 + 24);
$t35 = F945::run($l1, $l5, $l13, $t31, $t32, $t33, $t34);
$l13 = $t35;
$t36 = __loadF64($l15);
$t37 = __loadF64($l15 + 16);
$t38 = __loadF64($l16);
$t39 = __loadF64($l16 + 16);
$t40 = F1103::run($l1, __fdiv($l13, $l12), $l14, $t36, $t37, $t38, $t39);
$l14 = $t40;
break 2;
} while (false);
do {
$t41 = (($l6 & 255) !== 1);
if ($t41) { break 1; }
$t42 = __loadF64($l15);
$t43 = __loadF64($l15 + 16);
$t44 = __loadF64($l16);
$t45 = __loadF64($l16 + 16);
$t46 = F1103::run($l1, $l7, $l14, $t42, $t43, $t44, $t45);
$l14 = $t46;
$t47 = __loadF64($l15 + 8);
$t48 = __loadF64($l15 + 24);
$t49 = __loadF64($l16 + 8);
$t50 = __loadF64($l16 + 24);
$t51 = F945::run($l1, $l12 * $l14, $l13, $t47, $t48, $t49, $t50);
$l13 = $t51;
break 2;
} while (false);
F197::run(($l17 + 48) & 0xFFFFFFFF, ($l1 + 1368) & 0xFFFFFFFF, $l13);
$l3 = 0.0;
do {
$t52 = __loadI64($l17 + 48);
$t53 = ($t52 !== 1);
if ($t53) { break 1; }
$t54 = __loadI328U((($l1 + 2853) & 0xFFFFFFFF));
$t55 = __loadI64($l17 + 56);
$t56 = __loadF64($l15 + 8);
$t57 = __loadF64($l15 + 24);
$t58 = __loadF64($l16 + 8);
$t59 = __loadF64($l16 + 24);
$t60 = F151::run($t54, \unpack('e', \pack('q', $t55))[1], $t56, $t57, $t58, $t59);
$l3 = $t60;
} while (false);
F197::run(($l17 + 32) & 0xFFFFFFFF, ($l1 + 1392) & 0xFFFFFFFF, $l13);
$l5 = 1000000000.0;
do {
$t61 = __loadI64($l17 + 32);
$t62 = ($t61 !== 1);
if ($t62) { break 1; }
$t63 = __loadI328U((($l1 + 2853) & 0xFFFFFFFF));
$t64 = __loadI64($l17 + 40);
$t65 = __loadF64($l15 + 8);
$t66 = __loadF64($l15 + 24);
$t67 = __loadF64($l16 + 8);
$t68 = __loadF64($l16 + 24);
$t69 = F151::run($t63, \unpack('e', \pack('q', $t64))[1], $t65, $t66, $t67, $t68);
$t70 = F55::run($l3, $t69);
$l5 = $t70;
} while (false);
F197::run(($l17 + 16) & 0xFFFFFFFF, ($l1 + 1416) & 0xFFFFFFFF, $l14);
$l13 = 0.0;
do {
$t71 = __loadI64($l17 + 16);
$t72 = ($t71 !== 1);
if ($t72) { break 1; }
$t73 = __loadI328U((($l1 + 2853) & 0xFFFFFFFF));
$t74 = __loadI64($l17 + 24);
$t75 = __loadF64($l15);
$t76 = __loadF64($l15 + 16);
$t77 = __loadF64($l16);
$t78 = __loadF64($l16 + 16);
$t79 = F1056::run($t73, \unpack('e', \pack('q', $t74))[1], $t75, $t76, $t77, $t78);
$l13 = $t79;
} while (false);
F197::run($l17, ($l1 + 1440) & 0xFFFFFFFF, $l14);
$l14 = 1000000000.0;
do {
$t80 = __loadI64($l17);
$t81 = ($t80 !== 1);
if ($t81) { break 1; }
$t82 = __loadI328U((($l1 + 2853) & 0xFFFFFFFF));
$t83 = __loadI64($l17 + 8);
$t84 = __loadF64($l15);
$t85 = __loadF64($l15 + 16);
$t86 = __loadF64($l16);
$t87 = __loadF64($l16 + 16);
$t88 = F1056::run($t82, \unpack('e', \pack('q', $t83))[1], $t84, $t85, $t86, $t87);
$t89 = F55::run($l13, $t88);
$l14 = $t89;
} while (false);
do {
do {
$t90 = (((int)(($l12 > (0.001)))) === 0);
if ($t90) { break 1; }
do {
do {
do {
do {
do {
$l16 = (int)(($l10 > $l5));
$t91 = ($l16 === 0);
if ($t91) { break 1; }
$t92 = ($l11 > $l14);
if ($t92) { break 2; }
} while (false);
do {
$l15 = (int)(($l10 < $l3));
$t93 = ($l15 === 0);
if ($t93) { break 1; }
$t94 = ($l11 < $l13);
if ($t94) { break 3; }
} while (false);
$t95 = ($l16 === 0);
if ($t95) { break 3; }
$t96 = (((int)(($l11 < $l13))) === 0);
if ($t96) { break 3; }
$l11 = $l13;
$l10 = $l5;
break 6;
} while (false);
$l7 = 0.001;
$l9 = 0.001;
do {
$t97 = ($l10 < (0.001));
if ($t97) { break 1; }
$l9 = 0.001;
$l21 = \unpack('q', \pack('e', $l10))[1];
$t98 = __ltu64(9218868437227405312, ($l21 & 9223372036854775807));
if ($t98) { break 1; }
$l9 = (($l10 > (0.001))) ? $l10 : (\unpack('e', \pack('q', ($l21 & 4562254508917369340)))[1]);
} while (false);
$l10 = __fdiv($l5, $l9);
do {
$t99 = ($l11 < (0.001));
if ($t99) { break 1; }
$l21 = \unpack('q', \pack('e', $l11))[1];
$t100 = __ltu64(9218868437227405312, ($l21 & 9223372036854775807));
if ($t100) { break 1; }
$l7 = (($l11 > (0.001))) ? $l11 : (\unpack('e', \pack('q', ($l21 & 4562254508917369340)))[1]);
} while (false);
do {
$t101 = (((int)(($l10 <= (__fdiv($l14, $l7))))) === 0);
if ($t101) { break 1; }
$t102 = F55::run($l13, __fdiv($l5, $l12));
$l11 = $t102;
$l10 = $l5;
break 6;
} while (false);
$t103 = F55::run($l3, $l12 * $l14);
$l10 = $t103;
$l11 = $l14;
break 5;
} while (false);
$l7 = 0.001;
$l9 = 0.001;
do {
$t104 = ($l10 < (0.001));
if ($t104) { break 1; }
$l9 = 0.001;
$l21 = \unpack('q', \pack('e', $l10))[1];
$t105 = __ltu64(9218868437227405312, ($l21 & 9223372036854775807));
if ($t105) { break 1; }
$l9 = (($l10 > (0.001))) ? $l10 : (\unpack('e', \pack('q', ($l21 & 4562254508917369340)))[1]);
} while (false);
$l10 = __fdiv($l3, $l9);
do {
$t106 = ($l11 < (0.001));
if ($t106) { break 1; }
$l21 = \unpack('q', \pack('e', $l11))[1];
$t107 = __ltu64(9218868437227405312, ($l21 & 9223372036854775807));
if ($t107) { break 1; }
$l7 = (($l11 > (0.001))) ? $l11 : (\unpack('e', \pack('q', ($l21 & 4562254508917369340)))[1]);
} while (false);
do {
$t108 = (((int)(($l10 <= (__fdiv($l13, $l7))))) === 0);
if ($t108) { break 1; }
$t109 = F54::run($l5, $l12 * $l13);
$l10 = $t109;
break 3;
} while (false);
$t110 = F54::run($l14, __fdiv($l3, $l12));
$l11 = $t110;
$l10 = $l3;
break 4;
} while (false);
do {
$t111 = ($l15 === 0);
if ($t111) { break 1; }
$t112 = (((int)(($l11 > $l14))) === 0);
if ($t112) { break 1; }
$l11 = $l14;
$l10 = $l3;
break 4;
} while (false);
do {
$t113 = ($l16 === 0);
if ($t113) { break 1; }
$t114 = F55::run($l13, __fdiv($l5, $l12));
$l11 = $t114;
$l10 = $l5;
break 4;
} while (false);
do {
$t115 = ($l15 === 0);
if ($t115) { break 1; }
$t116 = F54::run($l14, __fdiv($l3, $l12));
$l11 = $t116;
$l10 = $l3;
break 4;
} while (false);
do {
$t117 = (((int)(($l11 > $l14))) === 0);
if ($t117) { break 1; }
$t118 = F55::run($l3, $l12 * $l14);
$l10 = $t118;
$l11 = $l14;
break 4;
} while (false);
$t119 = (((int)(($l11 < $l13))) === 0);
if ($t119) { break 3; }
$t120 = F54::run($l5, $l12 * $l13);
$l10 = $t120;
} while (false);
$l11 = $l13;
break 2;
} while (false);
$t121 = F620::run($l10, $l3, $l5);
$l10 = $t121;
$t122 = F620::run($l11, $l13, $l14);
$l11 = $t122;
} while (false);
$l14 = 0.0;
$l13 = (($l10 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l10))[1]) & 9223372036854775807))) ? (0.0) : $l10) : (0.0);
$t123 = ($l11 < (0.0));
if ($t123) { break 1; }
$t124 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l11))[1]) & 9223372036854775807));
if ($t124) { break 1; }
$l14 = (($l11 > (0.0))) ? $l11 : (0.0);
} while (false);
__storeF64($l0 + 8, $l14);
__storeF64($l0, $l13);
$__bloodpdfEngineG0 = ($l17 + 64) & 0xFFFFFFFF;
}
}
