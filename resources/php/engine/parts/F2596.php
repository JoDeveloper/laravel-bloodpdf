<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2596 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B17; }
if (((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B17; }
$l6 = (\is_int($v64 = $l3 - $l2) ? $v64 : namespace\__sub64($l3, $l2));
if ((((15 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B22; }
$l1 = (F2597::run($l0, $l1, $l2, $l3, $l4));
goto B15;
B22:
if ((((31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B30; }
$l7 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t5 = namespace\__loadI328U($l7);
$t6 = namespace\__loadI328U($l7 + 1);
$t7 = namespace\__loadI328U($l7 + 2);
$t8 = namespace\__loadI328U($l7 + 3);
$t9 = namespace\__loadI328U($l7 + 4);
$t10 = namespace\__loadI328U($l7 + 5);
$t11 = namespace\__loadI328U($l7 + 6);
$t12 = namespace\__loadI328U($l7 + 7);
$t13 = namespace\__loadI328U($l7 + 8);
$t14 = namespace\__loadI328U($l7 + 9);
$t15 = namespace\__loadI328U($l7 + 10);
$t16 = namespace\__loadI328U($l7 + 11);
$t17 = namespace\__loadI328U($l7 + 12);
$t18 = namespace\__loadI328U($l7 + 13);
$t19 = namespace\__loadI328U($l7 + 14);
$t20 = namespace\__loadI328U($l7 + 15);
F2598::run(($l5 + 16) & 0xFFFFFFFF, $t5, $t6, $t7, $t8, $t9, $t10, $t11, $t12, $t13, $t14, $t15, $t16, $t17, $t18, $t19, $t20, $l4, $l4, $l4);
$l1 = (namespace\__loadI64($l5 + 16));
$l7 = ($l1 & 0xFFFFFFFF);
$t22 = (($l7 & 1) | (($l7 & 256) >> (7 & 31))) | ((((($l7 >> (16 & 31)) & 1) | (($l7 >> (23 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF);
$l7 = (((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF);
$t23 = namespace\__loadI64($l5 + 24);
$t24 = $t22 | (((((((((($l1 >> 48) & 65535)) & 0xFFFFFFFF)) & 1) | (((((($l1 >> 55) & 511)) & 0xFFFFFFFF)) & 2)) << (6 & 31)) & 0xFFFFFFFF) | (((($l7 & 1) | (($l7 & 256) >> (7 & 31))) << (4 & 31)) & 0xFFFFFFFF));
$l1 = $t23;
$l7 = ($l1 & 0xFFFFFFFF);
$t25 = (($l7 & 1) | (($l7 & 256) >> (7 & 31))) | ((((($l7 >> (16 & 31)) & 1) | (($l7 >> (23 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF);
$l7 = (((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l7 = $t24 | ((($t25 | (((((((((($l1 >> 48) & 65535)) & 0xFFFFFFFF)) & 1) | (((((($l1 >> 55) & 511)) & 0xFFFFFFFF)) & 510)) << (6 & 31)) & 0xFFFFFFFF) | (((($l7 & 1) | (($l7 & 256) >> (7 & 31))) << (4 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF);
if (((($l7 & 65535) === 0))) { goto B51; }
$l1 = namespace\__add64($l2, ((namespace\__ctz32($l7))));
goto B15;
B51:
$l6 = (\is_int($v64 = $l3 + -16) ? $v64 : namespace\__add64($l3, -16));
$l7 = ($l0 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t27 = namespace\__loadI328U($l7);
$t28 = namespace\__loadI328U($l7 + 1);
$t29 = namespace\__loadI328U($l7 + 2);
$t30 = namespace\__loadI328U($l7 + 3);
$t31 = namespace\__loadI328U($l7 + 4);
$t32 = namespace\__loadI328U($l7 + 5);
$t33 = namespace\__loadI328U($l7 + 6);
$t34 = namespace\__loadI328U($l7 + 7);
$t35 = namespace\__loadI328U($l7 + 8);
$t36 = namespace\__loadI328U($l7 + 9);
$t37 = namespace\__loadI328U($l7 + 10);
$t38 = namespace\__loadI328U($l7 + 11);
$t39 = namespace\__loadI328U($l7 + 12);
$t40 = namespace\__loadI328U($l7 + 13);
$t41 = namespace\__loadI328U($l7 + 14);
$t42 = namespace\__loadI328U($l7 + 15);
F2598::run($l5, $t27, $t28, $t29, $t30, $t31, $t32, $t33, $t34, $t35, $t36, $t37, $t38, $t39, $t40, $t41, $t42, $l4, $l4, $l4);
$l1 = (namespace\__loadI64($l5));
$l7 = ($l1 & 0xFFFFFFFF);
$t44 = (($l7 & 1) | (($l7 & 256) >> (7 & 31))) | ((((($l7 >> (16 & 31)) & 1) | (($l7 >> (23 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF);
$l7 = (((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF);
$t45 = namespace\__loadI64($l5 + 8);
$t46 = $t44 | (((((((((($l1 >> 48) & 65535)) & 0xFFFFFFFF)) & 1) | (((((($l1 >> 55) & 511)) & 0xFFFFFFFF)) & 2)) << (6 & 31)) & 0xFFFFFFFF) | (((($l7 & 1) | (($l7 & 256) >> (7 & 31))) << (4 & 31)) & 0xFFFFFFFF));
$l1 = $t45;
$l7 = ($l1 & 0xFFFFFFFF);
$t47 = (($l7 & 1) | (($l7 & 256) >> (7 & 31))) | ((((($l7 >> (16 & 31)) & 1) | (($l7 >> (23 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF);
$l7 = (((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l7 = $t46 | ((($t47 | (((((((((($l1 >> 48) & 65535)) & 0xFFFFFFFF)) & 1) | (((((($l1 >> 55) & 511)) & 0xFFFFFFFF)) & 510)) << (6 & 31)) & 0xFFFFFFFF) | (((($l7 & 1) | (($l7 & 256) >> (7 & 31))) << (4 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF);
$l1 = ($l7 & 65535) ? (namespace\__add64($l6, ((namespace\__ctz32($l7))))) : $l3;
goto B15;
B30:
$l7 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t48 = namespace\__loadI328U($l7 + 16);
$l8 = $l4 & 255;
$t49 = namespace\__loadI328U($l7 + 17);
$t50 = namespace\__loadI328U($l7 + 19);
$t51 = namespace\__loadI328U($l7 + 18);
$t52 = namespace\__loadI328U($l7 + 20);
$t53 = namespace\__loadI328U($l7 + 21);
$t54 = namespace\__loadI328U($l7 + 23);
$t55 = namespace\__loadI328U($l7 + 22);
$t56 = namespace\__loadI328U($l7 + 28);
$t57 = namespace\__loadI328U($l7 + 29);
$t58 = namespace\__loadI328U($l7 + 31);
$t59 = namespace\__loadI328U($l7 + 30);
$t60 = namespace\__loadI328U($l7 + 24);
$t61 = namespace\__loadI328U($l7 + 25);
$t62 = namespace\__loadI328U($l7 + 27);
$t63 = namespace\__loadI328U($l7 + 26);
$t64 = namespace\__loadI328U($l7);
$t65 = namespace\__loadI328U($l7 + 1);
$t66 = namespace\__loadI328U($l7 + 3);
$t67 = namespace\__loadI328U($l7 + 2);
$t68 = namespace\__loadI328U($l7 + 4);
$t69 = namespace\__loadI328U($l7 + 5);
$t70 = namespace\__loadI328U($l7 + 6);
$t71 = namespace\__loadI328U($l7 + 7);
$t72 = namespace\__loadI328U($l7 + 12);
$t73 = namespace\__loadI328U($l7 + 13);
$t74 = namespace\__loadI328U($l7 + 14);
$t75 = namespace\__loadI328U($l7 + 15);
$t76 = namespace\__loadI328U($l7 + 8);
$t77 = namespace\__loadI328U($l7 + 9);
$t78 = namespace\__loadI328U($l7 + 11);
$t79 = namespace\__loadI328U($l7 + 10);
$l8 = ((((((((int)(($t48 === $l8))) | ((((int)(($t49 === $l8))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t50 === $l8))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t51 === $l8))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t52 === $l8))) | ((((int)(($t53 === $l8))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t54 === $l8))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t55 === $l8))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($t56 === $l8))) | ((((int)(($t57 === $l8))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t58 === $l8))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t59 === $l8))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t60 === $l8))) | ((((int)(($t61 === $l8))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t62 === $l8))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t63 === $l8))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) << (16 & 31)) & 0xFFFFFFFF) | ((((((((int)(($t64 === $l8))) | ((((int)(($t65 === $l8))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t66 === $l8))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t67 === $l8))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t68 === $l8))) | ((((int)(($t69 === $l8))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t70 === $l8))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t71 === $l8))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 255) | (((((((int)(($t72 === $l8))) | ((((int)(($t73 === $l8))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t74 === $l8))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t75 === $l8))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t76 === $l8))) | ((((int)(($t77 === $l8))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t78 === $l8))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t79 === $l8))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535);
if ((($l8 === 0))) { goto B103; }
$l1 = namespace\__add64($l2, ((namespace\__ctz32($l8))));
goto B15;
B103:
if ((!((64 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B16; }
$l9 = (\is_int($v64 = $l2 + 32) ? $v64 : namespace\__add64($l2, 32));
$l8 = ($l0 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t82 = namespace\__loadI328U($l8 + 16);
$l10 = $l4 & 255;
$t83 = namespace\__loadI328U($l8 + 17);
$t84 = namespace\__loadI328U($l8 + 19);
$t85 = namespace\__loadI328U($l8 + 18);
$t86 = namespace\__loadI328U($l8 + 20);
$t87 = namespace\__loadI328U($l8 + 21);
$t88 = namespace\__loadI328U($l8 + 23);
$t89 = namespace\__loadI328U($l8 + 22);
$t90 = namespace\__loadI328U($l8 + 28);
$t91 = namespace\__loadI328U($l8 + 29);
$t92 = namespace\__loadI328U($l8 + 31);
$t93 = namespace\__loadI328U($l8 + 30);
$t94 = namespace\__loadI328U($l8 + 24);
$t95 = namespace\__loadI328U($l8 + 25);
$t96 = namespace\__loadI328U($l8 + 27);
$t97 = namespace\__loadI328U($l8 + 26);
$t98 = namespace\__loadI328U($l8);
$t99 = namespace\__loadI328U($l8 + 1);
$t100 = namespace\__loadI328U($l8 + 3);
$t101 = namespace\__loadI328U($l8 + 2);
$t102 = namespace\__loadI328U($l8 + 4);
$t103 = namespace\__loadI328U($l8 + 5);
$t104 = namespace\__loadI328U($l8 + 6);
$t105 = namespace\__loadI328U($l8 + 7);
$t106 = namespace\__loadI328U($l8 + 12);
$t107 = namespace\__loadI328U($l8 + 13);
$t108 = namespace\__loadI328U($l8 + 14);
$t109 = namespace\__loadI328U($l8 + 15);
$t110 = namespace\__loadI328U($l8 + 8);
$t111 = namespace\__loadI328U($l8 + 9);
$t112 = namespace\__loadI328U($l8 + 11);
$t113 = namespace\__loadI328U($l8 + 10);
$l8 = ((((((((int)(($t82 === $l10))) | ((((int)(($t83 === $l10))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t84 === $l10))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t85 === $l10))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t86 === $l10))) | ((((int)(($t87 === $l10))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t88 === $l10))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t89 === $l10))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($t90 === $l10))) | ((((int)(($t91 === $l10))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t92 === $l10))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t93 === $l10))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t94 === $l10))) | ((((int)(($t95 === $l10))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t96 === $l10))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t97 === $l10))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) << (16 & 31)) & 0xFFFFFFFF) | ((((((((int)(($t98 === $l10))) | ((((int)(($t99 === $l10))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t100 === $l10))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t101 === $l10))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t102 === $l10))) | ((((int)(($t103 === $l10))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t104 === $l10))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t105 === $l10))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 255) | (((((((int)(($t106 === $l10))) | ((((int)(($t107 === $l10))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t108 === $l10))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t109 === $l10))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t110 === $l10))) | ((((int)(($t111 === $l10))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t112 === $l10))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t113 === $l10))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535);
if ((($l8 === 0))) { goto B146; }
$l1 = namespace\__add64($l9, ((namespace\__ctz32($l8))));
goto B15;
B146:
if ((!((96 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B16; }
$l9 = (\is_int($v64 = $l2 + 64) ? $v64 : namespace\__add64($l2, 64));
$l8 = ($l0 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t116 = namespace\__loadI328U($l8 + 16);
$l10 = $l4 & 255;
$t117 = namespace\__loadI328U($l8 + 17);
$t118 = namespace\__loadI328U($l8 + 19);
$t119 = namespace\__loadI328U($l8 + 18);
$t120 = namespace\__loadI328U($l8 + 20);
$t121 = namespace\__loadI328U($l8 + 21);
$t122 = namespace\__loadI328U($l8 + 23);
$t123 = namespace\__loadI328U($l8 + 22);
$t124 = namespace\__loadI328U($l8 + 28);
$t125 = namespace\__loadI328U($l8 + 29);
$t126 = namespace\__loadI328U($l8 + 31);
$t127 = namespace\__loadI328U($l8 + 30);
$t128 = namespace\__loadI328U($l8 + 24);
$t129 = namespace\__loadI328U($l8 + 25);
$t130 = namespace\__loadI328U($l8 + 27);
$t131 = namespace\__loadI328U($l8 + 26);
$t132 = namespace\__loadI328U($l8);
$t133 = namespace\__loadI328U($l8 + 1);
$t134 = namespace\__loadI328U($l8 + 3);
$t135 = namespace\__loadI328U($l8 + 2);
$t136 = namespace\__loadI328U($l8 + 4);
$t137 = namespace\__loadI328U($l8 + 5);
$t138 = namespace\__loadI328U($l8 + 6);
$t139 = namespace\__loadI328U($l8 + 7);
$t140 = namespace\__loadI328U($l8 + 12);
$t141 = namespace\__loadI328U($l8 + 13);
$t142 = namespace\__loadI328U($l8 + 14);
$t143 = namespace\__loadI328U($l8 + 15);
$t144 = namespace\__loadI328U($l8 + 8);
$t145 = namespace\__loadI328U($l8 + 9);
$t146 = namespace\__loadI328U($l8 + 11);
$t147 = namespace\__loadI328U($l8 + 10);
$l8 = ((((((((int)(($t116 === $l10))) | ((((int)(($t117 === $l10))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t118 === $l10))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t119 === $l10))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t120 === $l10))) | ((((int)(($t121 === $l10))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t122 === $l10))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t123 === $l10))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($t124 === $l10))) | ((((int)(($t125 === $l10))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t126 === $l10))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t127 === $l10))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t128 === $l10))) | ((((int)(($t129 === $l10))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t130 === $l10))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t131 === $l10))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) << (16 & 31)) & 0xFFFFFFFF) | ((((((((int)(($t132 === $l10))) | ((((int)(($t133 === $l10))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t134 === $l10))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t135 === $l10))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t136 === $l10))) | ((((int)(($t137 === $l10))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t138 === $l10))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t139 === $l10))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 255) | (((((((int)(($t140 === $l10))) | ((((int)(($t141 === $l10))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t142 === $l10))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t143 === $l10))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t144 === $l10))) | ((((int)(($t145 === $l10))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t146 === $l10))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t147 === $l10))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535);
if ((($l8 === 0))) { goto B190; }
$l1 = namespace\__add64($l9, ((namespace\__ctz32($l8))));
goto B15;
B190:
if ((!((128 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B16; }
$l11 = (((288 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? ((\is_int($v64 = $l2 + 288) ? $v64 : namespace\__add64($l2, 288))) : $l3;
$l1 = $l11;
if (((($l11 ^ \PHP_INT_MIN) < (32 ^ \PHP_INT_MIN)))) { goto B236; }
$l12 = (\is_int($v64 = $l11 + -32) ? $v64 : namespace\__add64($l11, -32));
$l6 = (\is_int($v64 = $l2 + 96) ? $v64 : namespace\__add64($l2, 96));
$l7 = ($l7 + 112) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B242; }
$l8 = ($l7 + 4294967280) & 0xFFFFFFFF;
$t152 = namespace\__loadI328U($l8);
$t153 = namespace\__loadI328U($l8 + 1);
$t154 = namespace\__loadI328U($l8 + 2);
$t155 = namespace\__loadI328U($l8 + 3);
$t156 = namespace\__loadI328U($l8 + 4);
$t157 = namespace\__loadI328U($l8 + 5);
$t158 = namespace\__loadI328U($l8 + 6);
$t159 = namespace\__loadI328U($l8 + 7);
$t160 = namespace\__loadI328U($l8 + 8);
$t161 = namespace\__loadI328U($l8 + 9);
$t162 = namespace\__loadI328U($l8 + 10);
$t163 = namespace\__loadI328U($l8 + 11);
$t164 = namespace\__loadI328U($l8 + 12);
$t165 = namespace\__loadI328U($l8 + 13);
$t166 = namespace\__loadI328U($l8 + 14);
$t167 = namespace\__loadI328U($l8 + 15);
F2598::run(($l5 + 48) & 0xFFFFFFFF, $t152, $t153, $t154, $t155, $t156, $t157, $t158, $t159, $t160, $t161, $t162, $t163, $t164, $t165, $t166, $t167, $l4, $l4, $l4);
$t168 = namespace\__loadI328U($l7);
$t169 = namespace\__loadI328U($l7 + 1);
$t170 = namespace\__loadI328U($l7 + 2);
$t171 = namespace\__loadI328U($l7 + 3);
$t172 = namespace\__loadI328U($l7 + 4);
$t173 = namespace\__loadI328U($l7 + 5);
$t174 = namespace\__loadI328U($l7 + 6);
$t175 = namespace\__loadI328U($l7 + 7);
$t176 = namespace\__loadI328U($l7 + 8);
$t177 = namespace\__loadI328U($l7 + 9);
$t178 = namespace\__loadI328U($l7 + 10);
$t179 = namespace\__loadI328U($l7 + 11);
$t180 = namespace\__loadI328U($l7 + 12);
$t181 = namespace\__loadI328U($l7 + 13);
$t182 = namespace\__loadI328U($l7 + 14);
$t183 = namespace\__loadI328U($l7 + 15);
F2598::run(($l5 + 32) & 0xFFFFFFFF, $t168, $t169, $t170, $t171, $t172, $t173, $t174, $t175, $t176, $t177, $t178, $t179, $t180, $t181, $t182, $t183, $l4, $l4, $l4);
$l13 = (namespace\__loadI64($l5 + 32));
$l9 = (namespace\__loadI64($l5 + 48));
$l1 = $l13 | $l9;
$l8 = ($l1 & 0xFFFFFFFF);
$t186 = (($l8 & 1) | (($l8 & 256) >> (7 & 31))) | ((((($l8 >> (16 & 31)) & 1) | (($l8 >> (23 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF);
$l8 = (((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l14 = (namespace\__loadI64($l5 + 40));
$l15 = (namespace\__loadI64($l5 + 56));
$t189 = $t186 | (((((((((($l1 >> 48) & 65535)) & 0xFFFFFFFF)) & 1) | (((((($l1 >> 55) & 511)) & 0xFFFFFFFF)) & 2)) << (6 & 31)) & 0xFFFFFFFF) | (((($l8 & 1) | (($l8 & 256) >> (7 & 31))) << (4 & 31)) & 0xFFFFFFFF));
$l1 = $l14 | $l15;
$l8 = ($l1 & 0xFFFFFFFF);
$t190 = (($l8 & 1) | (($l8 & 256) >> (7 & 31))) | ((((($l8 >> (16 & 31)) & 1) | (($l8 >> (23 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF);
$l8 = (((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF);
if ((((($t189 | ((($t190 | (((((((((($l1 >> 48) & 65535)) & 0xFFFFFFFF)) & 1) | (((((($l1 >> 55) & 511)) & 0xFFFFFFFF)) & 510)) << (6 & 31)) & 0xFFFFFFFF) | (((($l8 & 1) | (($l8 & 256) >> (7 & 31))) << (4 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)) & 65535) === 0))) { goto B282; }
$l7 = ($l9 & 0xFFFFFFFF);
$t192 = (($l7 & 1) | (($l7 & 256) >> (7 & 31))) | ((((($l7 >> (16 & 31)) & 1) | (($l7 >> (23 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF);
$l7 = (((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF);
$t193 = $t192 | (((((((((($l9 >> 48) & 65535)) & 0xFFFFFFFF)) & 1) | (((((($l9 >> 55) & 511)) & 0xFFFFFFFF)) & 2)) << (6 & 31)) & 0xFFFFFFFF) | (((($l7 & 1) | (($l7 & 256) >> (7 & 31))) << (4 & 31)) & 0xFFFFFFFF));
$l7 = ($l15 & 0xFFFFFFFF);
$t194 = (($l7 & 1) | (($l7 & 256) >> (7 & 31))) | ((((($l7 >> (16 & 31)) & 1) | (($l7 >> (23 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF);
$l7 = (((($l15 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l7 = $t193 | ((($t194 | (((((((((($l15 >> 48) & 65535)) & 0xFFFFFFFF)) & 1) | (((((($l15 >> 55) & 511)) & 0xFFFFFFFF)) & 510)) << (6 & 31)) & 0xFFFFFFFF) | (((($l7 & 1) | (($l7 & 256) >> (7 & 31))) << (4 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF);
if (((($l7 & 65535) === 0))) { goto B302; }
$l1 = namespace\__add64($l6, ((namespace\__ctz32($l7))));
goto B236;
B302:
$l7 = ($l13 & 0xFFFFFFFF);
$t196 = (($l7 & 1) | (($l7 & 256) >> (7 & 31))) | ((((($l7 >> (16 & 31)) & 1) | (($l7 >> (23 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF);
$l7 = (((($l13 >> 32) & 4294967295)) & 0xFFFFFFFF);
$t197 = $t196 | (((((((((($l13 >> 48) & 65535)) & 0xFFFFFFFF)) & 1) | (((((($l13 >> 55) & 511)) & 0xFFFFFFFF)) & 2)) << (6 & 31)) & 0xFFFFFFFF) | (((($l7 & 1) | (($l7 & 256) >> (7 & 31))) << (4 & 31)) & 0xFFFFFFFF));
$l7 = ($l14 & 0xFFFFFFFF);
$t198 = (($l7 & 1) | (($l7 & 256) >> (7 & 31))) | ((((($l7 >> (16 & 31)) & 1) | (($l7 >> (23 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF);
$l7 = (((($l14 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l1 = namespace\__add64((namespace\__add64($l6, ((namespace\__ctz32((($t197 | ((($t198 | (((((((((($l14 >> 48) & 65535)) & 0xFFFFFFFF)) & 1) | (((((($l14 >> 55) & 511)) & 0xFFFFFFFF)) & 510)) << (6 & 31)) & 0xFFFFFFFF) | (((($l7 & 1) | (($l7 & 256) >> (7 & 31))) << (4 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)) & 65535)))))), 16);
goto B236;
B282:
$l7 = ($l7 + 32) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 32) ? $v64 : namespace\__add64($l6, 32));
continue 1;
}
B242:
$l1 = (F2599::run($l0, $l11, $l6, $l4, $l4, $l4));
B236:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B15; }
if ((($l1 !== $l11))) { goto B15; }
$l1 = (F2600::run($l0, $l3, $l11, $l4));
goto B15;
B17:
F49::run(92714627);
namespace\__trap();
B16:
$l1 = (F2601::run($l0, $l1, $l3, $l4, $l4, $l4));
B15:
if (((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B348; }
if (((($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B348; }
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
$s0 = $l1;
return $s0;
B348:
F50::run(92714627, 8);
namespace\__trap();
}
}
