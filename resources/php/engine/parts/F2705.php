<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2705 {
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
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B33; }
if (((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B33; }
$l6 = (\is_int($v64 = $l3 - $l2) ? $v64 : namespace\__sub64($l3, $l2));
if ((((15 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B38; }
$l1 = (F2706::run($l0, $l1, $l2, $l3, $l4));
goto B31;
B38:
if ((((31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B46; }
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
F2707::run(($l5 + 16) & 0xFFFFFFFF, $t5, $t6, $t7, $t8, $t9, $t10, $t11, $t12, $t13, $t14, $t15, $t16, $t17, $t18, $t19, $t20, $l4, $l4, $l4);
$l1 = (namespace\__loadI64($l5 + 16));
$l7 = ($l1 & 0xFFFFFFFF);
$t22 = namespace\__loadI64($l5 + 24);
$t23 = (0 - (((((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF;
$t24 = (0 - (((((($l1 >> 40) & 16777215)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF;
$t25 = (0 - (((((($l1 >> 48) & 65535)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF;
$t26 = (0 - (((((($l1 >> 56) & 255)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF;
$l1 = $t22;
$t27 = (0 - ($l7 & 1)) & 0xFFFFFFFF;
$t28 = (0 - (($l7 >> (8 & 31)) & 1)) & 0xFFFFFFFF;
$t29 = (0 - (($l7 >> (16 & 31)) & 1)) & 0xFFFFFFFF;
$t30 = (0 - (($l7 >> (24 & 31)) & 1)) & 0xFFFFFFFF;
$l7 = ($l1 & 0xFFFFFFFF);
$l7 = (namespace\f584($t27, $t28, $t29, $t30, $t23, $t24, $t25, $t26, (0 - ($l7 & 1)) & 0xFFFFFFFF, (0 - (($l7 >> (8 & 31)) & 1)) & 0xFFFFFFFF, (0 - (($l7 >> (16 & 31)) & 1)) & 0xFFFFFFFF, (0 - (($l7 >> (24 & 31)) & 1)) & 0xFFFFFFFF, (0 - (((((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF, (0 - (((((($l1 >> 40) & 16777215)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF, (0 - (((((($l1 >> 48) & 65535)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF, (0 - (((((($l1 >> 56) & 255)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF));
if ((($l7 === 0))) { goto B67; }
$l1 = namespace\__add64($l2, ((namespace\__ctz32($l7))));
goto B31;
B67:
$l6 = (\is_int($v64 = $l3 + -16) ? $v64 : namespace\__add64($l3, -16));
$l7 = ($l0 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t33 = namespace\__loadI328U($l7);
$t34 = namespace\__loadI328U($l7 + 1);
$t35 = namespace\__loadI328U($l7 + 2);
$t36 = namespace\__loadI328U($l7 + 3);
$t37 = namespace\__loadI328U($l7 + 4);
$t38 = namespace\__loadI328U($l7 + 5);
$t39 = namespace\__loadI328U($l7 + 6);
$t40 = namespace\__loadI328U($l7 + 7);
$t41 = namespace\__loadI328U($l7 + 8);
$t42 = namespace\__loadI328U($l7 + 9);
$t43 = namespace\__loadI328U($l7 + 10);
$t44 = namespace\__loadI328U($l7 + 11);
$t45 = namespace\__loadI328U($l7 + 12);
$t46 = namespace\__loadI328U($l7 + 13);
$t47 = namespace\__loadI328U($l7 + 14);
$t48 = namespace\__loadI328U($l7 + 15);
F2707::run($l5, $t33, $t34, $t35, $t36, $t37, $t38, $t39, $t40, $t41, $t42, $t43, $t44, $t45, $t46, $t47, $t48, $l4, $l4, $l4);
$l1 = (namespace\__loadI64($l5));
$l7 = ($l1 & 0xFFFFFFFF);
$t50 = namespace\__loadI64($l5 + 8);
$t51 = (0 - (((((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF;
$t52 = (0 - (((((($l1 >> 40) & 16777215)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF;
$t53 = (0 - (((((($l1 >> 48) & 65535)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF;
$t54 = (0 - (((((($l1 >> 56) & 255)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF;
$l1 = $t50;
$t55 = (0 - ($l7 & 1)) & 0xFFFFFFFF;
$t56 = (0 - (($l7 >> (8 & 31)) & 1)) & 0xFFFFFFFF;
$t57 = (0 - (($l7 >> (16 & 31)) & 1)) & 0xFFFFFFFF;
$t58 = (0 - (($l7 >> (24 & 31)) & 1)) & 0xFFFFFFFF;
$l7 = ($l1 & 0xFFFFFFFF);
$l7 = (namespace\f584($t55, $t56, $t57, $t58, $t51, $t52, $t53, $t54, (0 - ($l7 & 1)) & 0xFFFFFFFF, (0 - (($l7 >> (8 & 31)) & 1)) & 0xFFFFFFFF, (0 - (($l7 >> (16 & 31)) & 1)) & 0xFFFFFFFF, (0 - (($l7 >> (24 & 31)) & 1)) & 0xFFFFFFFF, (0 - (((((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF, (0 - (((((($l1 >> 40) & 16777215)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF, (0 - (((((($l1 >> 48) & 65535)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF, (0 - (((((($l1 >> 56) & 255)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF));
$l1 = ($l7) ? (namespace\__add64($l6, ((namespace\__ctz32($l7))))) : $l3;
goto B31;
B46:
$l7 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI328U($l7 + 31));
$l9 = (namespace\__loadI328U($l7 + 30));
$l10 = (namespace\__loadI328U($l7 + 29));
$l11 = (namespace\__loadI328U($l7 + 28));
$l12 = (namespace\__loadI328U($l7 + 27));
$l13 = (namespace\__loadI328U($l7 + 26));
$l14 = (namespace\__loadI328U($l7 + 25));
$l15 = (namespace\__loadI328U($l7 + 24));
$l16 = (namespace\__loadI328U($l7 + 23));
$l17 = (namespace\__loadI328U($l7 + 22));
$l18 = (namespace\__loadI328U($l7 + 21));
$l19 = (namespace\__loadI328U($l7 + 20));
$l20 = (namespace\__loadI328U($l7 + 19));
$l21 = (namespace\__loadI328U($l7 + 18));
$l22 = (namespace\__loadI328U($l7 + 17));
$l23 = (namespace\__loadI328U($l7 + 16));
$t76 = namespace\__loadI328U($l7);
$l24 = $l4 & 255;
$t77 = namespace\__loadI328U($l7 + 1);
$t78 = namespace\__loadI328U($l7 + 2);
$t79 = namespace\__loadI328U($l7 + 3);
$t80 = namespace\__loadI328U($l7 + 4);
$t81 = namespace\__loadI328U($l7 + 5);
$t82 = namespace\__loadI328U($l7 + 6);
$t83 = namespace\__loadI328U($l7 + 7);
$t84 = namespace\__loadI328U($l7 + 8);
$t85 = namespace\__loadI328U($l7 + 9);
$t86 = namespace\__loadI328U($l7 + 10);
$t87 = namespace\__loadI328U($l7 + 11);
$t88 = namespace\__loadI328U($l7 + 12);
$t89 = namespace\__loadI328U($l7 + 13);
$t90 = namespace\__loadI328U($l7 + 14);
$t91 = namespace\__loadI328U($l7 + 15);
$t92 = namespace\f584((0 - ((int)(($t76 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($t77 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($t78 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($t79 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($t80 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($t81 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($t82 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($t83 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($t84 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($t85 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($t86 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($t87 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($t88 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($t89 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($t90 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($t91 === $l24)))) & 0xFFFFFFFF);
$t93 = namespace\f584((0 - ((int)(($l23 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($l15 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($l14 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($l13 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($l12 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($l11 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($l10 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($l9 === $l24)))) & 0xFFFFFFFF, (0 - ((int)(($l8 === $l24)))) & 0xFFFFFFFF);
$l24 = $t92 | (($t93 << (16 & 31)) & 0xFFFFFFFF);
if ((($l24 === 0))) { goto B160; }
$l1 = namespace\__add64($l2, ((namespace\__ctz32($l24))));
goto B31;
B160:
if ((!((64 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B32; }
$l25 = (\is_int($v64 = $l2 + 32) ? $v64 : namespace\__add64($l2, 32));
$l24 = ($l0 + (($l25 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = (namespace\__loadI328U($l24 + 16));
$l10 = (namespace\__loadI328U($l24 + 17));
$l11 = (namespace\__loadI328U($l24 + 18));
$l12 = (namespace\__loadI328U($l24 + 19));
$l13 = (namespace\__loadI328U($l24 + 20));
$l14 = (namespace\__loadI328U($l24 + 21));
$l15 = (namespace\__loadI328U($l24 + 22));
$l16 = (namespace\__loadI328U($l24 + 23));
$l17 = (namespace\__loadI328U($l24 + 24));
$l18 = (namespace\__loadI328U($l24 + 25));
$l19 = (namespace\__loadI328U($l24 + 26));
$l20 = (namespace\__loadI328U($l24 + 27));
$l21 = (namespace\__loadI328U($l24 + 28));
$l22 = (namespace\__loadI328U($l24 + 29));
$l23 = (namespace\__loadI328U($l24 + 30));
$l26 = (namespace\__loadI328U($l24 + 31));
$t112 = namespace\__loadI328U($l24);
$l8 = $l4 & 255;
$t113 = namespace\__loadI328U($l24 + 1);
$t114 = namespace\__loadI328U($l24 + 2);
$t115 = namespace\__loadI328U($l24 + 3);
$t116 = namespace\__loadI328U($l24 + 4);
$t117 = namespace\__loadI328U($l24 + 5);
$t118 = namespace\__loadI328U($l24 + 6);
$t119 = namespace\__loadI328U($l24 + 7);
$t120 = namespace\__loadI328U($l24 + 8);
$t121 = namespace\__loadI328U($l24 + 9);
$t122 = namespace\__loadI328U($l24 + 10);
$t123 = namespace\__loadI328U($l24 + 11);
$t124 = namespace\__loadI328U($l24 + 12);
$t125 = namespace\__loadI328U($l24 + 13);
$t126 = namespace\__loadI328U($l24 + 14);
$t127 = namespace\__loadI328U($l24 + 15);
$t128 = namespace\f584((0 - ((int)(($t112 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t113 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t114 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t115 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t116 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t117 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t118 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t119 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t120 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t121 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t122 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t123 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t124 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t125 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t126 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t127 === $l8)))) & 0xFFFFFFFF);
$t129 = namespace\f584((0 - ((int)(($l9 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l10 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l11 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l12 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l13 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l14 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l15 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === $l8)))) & 0xFFFFFFFF);
$l24 = $t128 | (($t129 << (16 & 31)) & 0xFFFFFFFF);
if ((($l24 === 0))) { goto B222; }
$l1 = namespace\__add64($l25, ((namespace\__ctz32($l24))));
goto B31;
B222:
if ((!((96 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B32; }
$l25 = (\is_int($v64 = $l2 + 64) ? $v64 : namespace\__add64($l2, 64));
$l24 = ($l0 + (($l25 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = (namespace\__loadI328U($l24 + 16));
$l10 = (namespace\__loadI328U($l24 + 17));
$l11 = (namespace\__loadI328U($l24 + 18));
$l12 = (namespace\__loadI328U($l24 + 19));
$l13 = (namespace\__loadI328U($l24 + 20));
$l14 = (namespace\__loadI328U($l24 + 21));
$l15 = (namespace\__loadI328U($l24 + 22));
$l16 = (namespace\__loadI328U($l24 + 23));
$l17 = (namespace\__loadI328U($l24 + 24));
$l18 = (namespace\__loadI328U($l24 + 25));
$l19 = (namespace\__loadI328U($l24 + 26));
$l20 = (namespace\__loadI328U($l24 + 27));
$l21 = (namespace\__loadI328U($l24 + 28));
$l22 = (namespace\__loadI328U($l24 + 29));
$l23 = (namespace\__loadI328U($l24 + 30));
$l26 = (namespace\__loadI328U($l24 + 31));
$t148 = namespace\__loadI328U($l24);
$l8 = $l4 & 255;
$t149 = namespace\__loadI328U($l24 + 1);
$t150 = namespace\__loadI328U($l24 + 2);
$t151 = namespace\__loadI328U($l24 + 3);
$t152 = namespace\__loadI328U($l24 + 4);
$t153 = namespace\__loadI328U($l24 + 5);
$t154 = namespace\__loadI328U($l24 + 6);
$t155 = namespace\__loadI328U($l24 + 7);
$t156 = namespace\__loadI328U($l24 + 8);
$t157 = namespace\__loadI328U($l24 + 9);
$t158 = namespace\__loadI328U($l24 + 10);
$t159 = namespace\__loadI328U($l24 + 11);
$t160 = namespace\__loadI328U($l24 + 12);
$t161 = namespace\__loadI328U($l24 + 13);
$t162 = namespace\__loadI328U($l24 + 14);
$t163 = namespace\__loadI328U($l24 + 15);
$t164 = namespace\f584((0 - ((int)(($t148 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t149 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t150 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t151 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t152 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t153 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t154 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t155 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t156 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t157 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t158 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t159 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t160 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t161 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t162 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($t163 === $l8)))) & 0xFFFFFFFF);
$t165 = namespace\f584((0 - ((int)(($l9 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l10 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l11 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l12 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l13 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l14 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l15 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === $l8)))) & 0xFFFFFFFF);
$l24 = $t164 | (($t165 << (16 & 31)) & 0xFFFFFFFF);
if ((($l24 === 0))) { goto B284; }
$l1 = namespace\__add64($l25, ((namespace\__ctz32($l24))));
goto B31;
B284:
if ((!((128 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B32; }
$l27 = (((288 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? ((\is_int($v64 = $l2 + 288) ? $v64 : namespace\__add64($l2, 288))) : $l3;
$l1 = $l27;
if (((($l27 ^ \PHP_INT_MIN) < (32 ^ \PHP_INT_MIN)))) { goto B314; }
$l28 = (\is_int($v64 = $l27 + -32) ? $v64 : namespace\__add64($l27, -32));
$l6 = (\is_int($v64 = $l2 + 96) ? $v64 : namespace\__add64($l2, 96));
$l7 = ($l7 + 112) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l28 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B320; }
$l24 = ($l7 + 4294967280) & 0xFFFFFFFF;
$t170 = namespace\__loadI328U($l24);
$t171 = namespace\__loadI328U($l24 + 1);
$t172 = namespace\__loadI328U($l24 + 2);
$t173 = namespace\__loadI328U($l24 + 3);
$t174 = namespace\__loadI328U($l24 + 4);
$t175 = namespace\__loadI328U($l24 + 5);
$t176 = namespace\__loadI328U($l24 + 6);
$t177 = namespace\__loadI328U($l24 + 7);
$t178 = namespace\__loadI328U($l24 + 8);
$t179 = namespace\__loadI328U($l24 + 9);
$t180 = namespace\__loadI328U($l24 + 10);
$t181 = namespace\__loadI328U($l24 + 11);
$t182 = namespace\__loadI328U($l24 + 12);
$t183 = namespace\__loadI328U($l24 + 13);
$t184 = namespace\__loadI328U($l24 + 14);
$t185 = namespace\__loadI328U($l24 + 15);
F2707::run(($l5 + 48) & 0xFFFFFFFF, $t170, $t171, $t172, $t173, $t174, $t175, $t176, $t177, $t178, $t179, $t180, $t181, $t182, $t183, $t184, $t185, $l4, $l4, $l4);
$t186 = namespace\__loadI328U($l7);
$t187 = namespace\__loadI328U($l7 + 1);
$t188 = namespace\__loadI328U($l7 + 2);
$t189 = namespace\__loadI328U($l7 + 3);
$t190 = namespace\__loadI328U($l7 + 4);
$t191 = namespace\__loadI328U($l7 + 5);
$t192 = namespace\__loadI328U($l7 + 6);
$t193 = namespace\__loadI328U($l7 + 7);
$t194 = namespace\__loadI328U($l7 + 8);
$t195 = namespace\__loadI328U($l7 + 9);
$t196 = namespace\__loadI328U($l7 + 10);
$t197 = namespace\__loadI328U($l7 + 11);
$t198 = namespace\__loadI328U($l7 + 12);
$t199 = namespace\__loadI328U($l7 + 13);
$t200 = namespace\__loadI328U($l7 + 14);
$t201 = namespace\__loadI328U($l7 + 15);
F2707::run(($l5 + 32) & 0xFFFFFFFF, $t186, $t187, $t188, $t189, $t190, $t191, $t192, $t193, $t194, $t195, $t196, $t197, $t198, $t199, $t200, $t201, $l4, $l4, $l4);
$l29 = (namespace\__loadI64($l5 + 32));
$l25 = (namespace\__loadI64($l5 + 48));
$l1 = $l29 | $l25;
$l24 = ($l1 & 0xFFFFFFFF);
$l30 = (namespace\__loadI64($l5 + 40));
$l31 = (namespace\__loadI64($l5 + 56));
$t206 = ((((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF)) & 1;
$t207 = ((((($l1 >> 40) & 16777215)) & 0xFFFFFFFF)) & 1;
$t208 = ((((($l1 >> 48) & 65535)) & 0xFFFFFFFF)) & 1;
$t209 = ((((($l1 >> 56) & 255)) & 0xFFFFFFFF)) & 1;
$l1 = $l30 | $l31;
$t210 = $l24 & 1;
$t211 = ($l24 >> (8 & 31)) & 1;
$t212 = ($l24 >> (16 & 31)) & 1;
$t213 = ($l24 >> (24 & 31)) & 1;
$l24 = ($l1 & 0xFFFFFFFF);
if ((((F2686::run($t210, $t211, $t212, $t213, $t206, $t207, $t208, $t209, $l24 & 1, ($l24 >> (8 & 31)) & 1, ($l24 >> (16 & 31)) & 1, ($l24 >> (24 & 31)) & 1, ((((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF)) & 1, ((((($l1 >> 40) & 16777215)) & 0xFFFFFFFF)) & 1, ((((($l1 >> 48) & 65535)) & 0xFFFFFFFF)) & 1, ((((($l1 >> 56) & 255)) & 0xFFFFFFFF)) & 1)) === 0))) { goto B360; }
$l7 = ($l25 & 0xFFFFFFFF);
$t216 = (0 - ($l7 & 1)) & 0xFFFFFFFF;
$t217 = (0 - (($l7 >> (8 & 31)) & 1)) & 0xFFFFFFFF;
$t218 = (0 - (($l7 >> (16 & 31)) & 1)) & 0xFFFFFFFF;
$t219 = (0 - (($l7 >> (24 & 31)) & 1)) & 0xFFFFFFFF;
$l7 = ($l31 & 0xFFFFFFFF);
$l7 = (namespace\f584($t216, $t217, $t218, $t219, (0 - (((((($l25 >> 32) & 4294967295)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF, (0 - (((((($l25 >> 40) & 16777215)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF, (0 - (((((($l25 >> 48) & 65535)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF, (0 - (((((($l25 >> 56) & 255)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF, (0 - ($l7 & 1)) & 0xFFFFFFFF, (0 - (($l7 >> (8 & 31)) & 1)) & 0xFFFFFFFF, (0 - (($l7 >> (16 & 31)) & 1)) & 0xFFFFFFFF, (0 - (($l7 >> (24 & 31)) & 1)) & 0xFFFFFFFF, (0 - (((((($l31 >> 32) & 4294967295)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF, (0 - (((((($l31 >> 40) & 16777215)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF, (0 - (((((($l31 >> 48) & 65535)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF, (0 - (((((($l31 >> 56) & 255)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF));
if ((($l7 === 0))) { goto B385; }
$l7 = namespace\__ctz32($l7);
goto B384;
B385:
$l7 = ($l29 & 0xFFFFFFFF);
$t222 = (0 - ($l7 & 1)) & 0xFFFFFFFF;
$t223 = (0 - (($l7 >> (8 & 31)) & 1)) & 0xFFFFFFFF;
$t224 = (0 - (($l7 >> (16 & 31)) & 1)) & 0xFFFFFFFF;
$t225 = (0 - (($l7 >> (24 & 31)) & 1)) & 0xFFFFFFFF;
$l7 = ($l30 & 0xFFFFFFFF);
$l7 = namespace\__ctz32((namespace\f584($t222, $t223, $t224, $t225, (0 - (((((($l29 >> 32) & 4294967295)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF, (0 - (((((($l29 >> 40) & 16777215)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF, (0 - (((((($l29 >> 48) & 65535)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF, (0 - (((((($l29 >> 56) & 255)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF, (0 - ($l7 & 1)) & 0xFFFFFFFF, (0 - (($l7 >> (8 & 31)) & 1)) & 0xFFFFFFFF, (0 - (($l7 >> (16 & 31)) & 1)) & 0xFFFFFFFF, (0 - (($l7 >> (24 & 31)) & 1)) & 0xFFFFFFFF, (0 - (((((($l30 >> 32) & 4294967295)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF, (0 - (((((($l30 >> 40) & 16777215)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF, (0 - (((((($l30 >> 48) & 65535)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF, (0 - (((((($l30 >> 56) & 255)) & 0xFFFFFFFF)) & 1)) & 0xFFFFFFFF)));
$l6 = (\is_int($v64 = $l6 + 16) ? $v64 : namespace\__add64($l6, 16));
B384:
$l1 = (\is_int($v64 = $l6 + $l7) ? $v64 : namespace\__add64($l6, $l7));
goto B314;
B360:
$l7 = ($l7 + 32) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 32) ? $v64 : namespace\__add64($l6, 32));
continue 1;
}
B320:
$l1 = (F2708::run($l0, $l27, $l6, $l4, $l4, $l4));
B314:
if ((!(($l27 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B31; }
if ((($l1 !== $l27))) { goto B31; }
$l1 = (F2709::run($l0, $l3, $l27, $l4));
goto B31;
B33:
F49::run(92714627);
namespace\__trap();
B32:
$l1 = (F2710::run($l0, $l1, $l3, $l4, $l4, $l4));
B31:
if (((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B434; }
if (((($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B434; }
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
$s0 = $l1;
return $s0;
B434:
F50::run(92714627, 8);
namespace\__trap();
}
}
