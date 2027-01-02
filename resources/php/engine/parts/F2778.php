<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2778 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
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
$l3 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 1;
if (((((int)(($l2 === 0))) === 0))) { goto B32; }
$l5 = 0;
goto B31;
B32:
$l6 = (namespace\__loadI328U($l1));
$l7 = (($l6 === 45)) ? (PHP_INT_MIN) : 0;
$l6 = ($l6 + 4294967253) & 0xFFFFFFFF;
$l8 = $l6 & 4294967293;
$l9 = ((int)((($l6 & 253) === 0)));
$l5 = (\is_int($v64 = $l2 - $l9) ? $v64 : namespace\__sub64($l2, $l9));
if (((($l5 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN)))) { goto B49; }
$l6 = ($l1 + ((int)((($l8 & 255) === 0)))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI32($l6)) ^ 808464432;
$l10 = ((($l8 + 101058054) & 0xFFFFFFFF) | $l8) & 4042322160;
if (($l10)) { goto B54; }
if ((($l5 !== 16))) { goto B61; }
$l8 = (namespace\__loadI328U($l6)) ^ 48;
$l10 = (namespace\__loadI328U($l6 + 1)) ^ 48;
$l11 = (namespace\__loadI328U($l6 + 2)) ^ 48;
$l12 = (namespace\__loadI328U($l6 + 3)) ^ 48;
$l13 = (namespace\__loadI328U($l6 + 4)) ^ 48;
$l14 = (namespace\__loadI328U($l6 + 5)) ^ 48;
$l15 = (namespace\__loadI328U($l6 + 6)) ^ 48;
$l16 = (namespace\__loadI328U($l6 + 7)) ^ 48;
$l17 = (namespace\__loadI328U($l6 + 8)) ^ 48;
$l18 = (namespace\__loadI328U($l6 + 9)) ^ 48;
$l19 = (namespace\__loadI328U($l6 + 10)) ^ 48;
$l20 = (namespace\__loadI328U($l6 + 11)) ^ 48;
$l21 = (namespace\__loadI328U($l6 + 12)) ^ 48;
$l22 = (namespace\__loadI328U($l6 + 13)) ^ 48;
$l23 = (namespace\__loadI328U($l6 + 14)) ^ 48;
$l6 = (namespace\__loadI328U($l6 + 15)) ^ 48;
if (((F2686::run((int)((($l8 & 255) > 9)), (int)((($l10 & 255) > 9)), (int)((($l11 & 255) > 9)), (int)((($l12 & 255) > 9)), (int)((($l13 & 255) > 9)), (int)((($l14 & 255) > 9)), (int)((($l15 & 255) > 9)), (int)((($l16 & 255) > 9)), (int)((($l17 & 255) > 9)), (int)((($l18 & 255) > 9)), (int)((($l19 & 255) > 9)), (int)((($l20 & 255) > 9)), (int)((($l21 & 255) > 9)), (int)((($l22 & 255) > 9)), (int)((($l23 & 255) > 9)), (int)((($l6 & 255) > 9)))))) { goto B61; }
$t24 = F2723::run($l8, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l6);
$l5 = $l7 | (\unpack('q', \pack('e', (namespace\__u64tof($t24))))[1]);
goto B48;
B61:
F2856::run($l3, $l1, $l2, $l9, 0, 0);
$l5 = (namespace\__loadI64($l3 + 8));
$l4 = (namespace\__loadI64($l3));
goto B31;
B54:
$l10 = namespace\__ctz32($l10);
$l6 = $l10 & 24;
if ((($l6 === 0))) { goto B110; }
$l9 = namespace\__add64((($l10 >> (3 & 31))), $l9);
$l24 = ((namespace\__mul32((((namespace\__mul32((($l8 << (((32 - $l6) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF), 2561)) >> (8 & 31)) & 16711935), 6553601)) >> (16 & 31));
if ((((($l8 >> ($l6 & 31)) & 255) !== 30))) { goto B44; }
$l5 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l25 = (\is_int($v64 = $l2 - $l5) ? $v64 : namespace\__sub64($l2, $l5));
if ((((15 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B119; }
$l8 = ((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
$t30 = namespace\__loadI328U($l8);
$l6 = ($l25 & 0xFFFFFFFF);
$t31 = namespace\__loadI328U((($l6 + 1288776) & 0xFFFFFFFF));
$l10 = ($t30 ^ 48) & $t31;
$t32 = namespace\__loadI328U($l8 + 1);
$t33 = namespace\__loadI328U((($l6 + 1288777) & 0xFFFFFFFF));
$l11 = ($t32 ^ 48) & $t33;
$t34 = namespace\__loadI328U($l8 + 2);
$t35 = namespace\__loadI328U((($l6 + 1288778) & 0xFFFFFFFF));
$l12 = ($t34 ^ 48) & $t35;
$t36 = namespace\__loadI328U($l8 + 3);
$t37 = namespace\__loadI328U((($l6 + 1288779) & 0xFFFFFFFF));
$l13 = ($t36 ^ 48) & $t37;
$t38 = namespace\__loadI328U($l8 + 4);
$t39 = namespace\__loadI328U((($l6 + 1288780) & 0xFFFFFFFF));
$l14 = ($t38 ^ 48) & $t39;
$t40 = namespace\__loadI328U($l8 + 5);
$t41 = namespace\__loadI328U((($l6 + 1288781) & 0xFFFFFFFF));
$l15 = ($t40 ^ 48) & $t41;
$t42 = namespace\__loadI328U($l8 + 6);
$t43 = namespace\__loadI328U((($l6 + 1288782) & 0xFFFFFFFF));
$l16 = ($t42 ^ 48) & $t43;
$t44 = namespace\__loadI328U($l8 + 7);
$t45 = namespace\__loadI328U((($l6 + 1288783) & 0xFFFFFFFF));
$l17 = ($t44 ^ 48) & $t45;
$t46 = namespace\__loadI328U($l8 + 8);
$t47 = namespace\__loadI328U((($l6 + 1288784) & 0xFFFFFFFF));
$l18 = ($t46 ^ 48) & $t47;
$t48 = namespace\__loadI328U($l8 + 9);
$t49 = namespace\__loadI328U((($l6 + 1288785) & 0xFFFFFFFF));
$l19 = ($t48 ^ 48) & $t49;
$t50 = namespace\__loadI328U($l8 + 10);
$t51 = namespace\__loadI328U((($l6 + 1288786) & 0xFFFFFFFF));
$l20 = ($t50 ^ 48) & $t51;
$t52 = namespace\__loadI328U($l8 + 11);
$t53 = namespace\__loadI328U((($l6 + 1288787) & 0xFFFFFFFF));
$l21 = ($t52 ^ 48) & $t53;
$t54 = namespace\__loadI328U($l8 + 12);
$t55 = namespace\__loadI328U((($l6 + 1288788) & 0xFFFFFFFF));
$l22 = ($t54 ^ 48) & $t55;
$t56 = namespace\__loadI328U($l8 + 13);
$t57 = namespace\__loadI328U((($l6 + 1288789) & 0xFFFFFFFF));
$l23 = ($t56 ^ 48) & $t57;
$t58 = namespace\__loadI328U($l8 + 14);
$t59 = namespace\__loadI328U((($l6 + 1288790) & 0xFFFFFFFF));
$l26 = ($t58 ^ 48) & $t59;
$t60 = namespace\__loadI328U($l8 + 15);
$t61 = namespace\__loadI328U((($l6 + 1288791) & 0xFFFFFFFF));
$l8 = ($t60 ^ 48) & $t61;
if ((((F2686::run((int)((($l10 & 255) > 9)), (int)((($l11 & 255) > 9)), (int)((($l12 & 255) > 9)), (int)((($l13 & 255) > 9)), (int)((($l14 & 255) > 9)), (int)((($l15 & 255) > 9)), (int)((($l16 & 255) > 9)), (int)((($l17 & 255) > 9)), (int)((($l18 & 255) > 9)), (int)((($l19 & 255) > 9)), (int)((($l20 & 255) > 9)), (int)((($l21 & 255) > 9)), (int)((($l22 & 255) > 9)), (int)((($l23 & 255) > 9)), (int)((($l26 & 255) > 9)), (int)((($l8 & 255) > 9)))) === 0))) { goto B124; }
F2856::run(($l3 + 48) & 0xFFFFFFFF, $l1, $l2, $l9, $l24, 1);
$l5 = (namespace\__loadI64($l3 + 56));
$l4 = (namespace\__loadI64($l3 + 48));
goto B31;
B124:
$t66 = namespace\__loadI64((((($l6 << (3 & 31)) & 0xFFFFFFFF) + 1289208) & 0xFFFFFFFF));
$t67 = F2723::run($l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l26, $l8);
F2725::run(($l3 + 32) & 0xFFFFFFFF, $l1, $l2, namespace\__add64(((\is_int($v64 = $t66 * $l24) ? $v64 : namespace\__mul64($t66, $l24))), $t67), (\is_int($v64 = 0 - $l25) ? $v64 : namespace\__sub64(0, $l25)), $l7);
$l5 = (namespace\__loadI64($l3 + 40));
$l4 = (namespace\__loadI64($l3 + 32));
goto B31;
B119:
$l6 = ($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI328U($l6)) ^ 48;
$l10 = (namespace\__loadI328U($l6 + 1)) ^ 48;
$l11 = (namespace\__loadI328U($l6 + 2)) ^ 48;
$l12 = (namespace\__loadI328U($l6 + 3)) ^ 48;
$l13 = (namespace\__loadI328U($l6 + 4)) ^ 48;
$l14 = (namespace\__loadI328U($l6 + 5)) ^ 48;
$l15 = (namespace\__loadI328U($l6 + 6)) ^ 48;
$l16 = (namespace\__loadI328U($l6 + 7)) ^ 48;
$l17 = (namespace\__loadI328U($l6 + 8)) ^ 48;
$l18 = (namespace\__loadI328U($l6 + 9)) ^ 48;
$l19 = (namespace\__loadI328U($l6 + 10)) ^ 48;
$l20 = (namespace\__loadI328U($l6 + 11)) ^ 48;
$l21 = (namespace\__loadI328U($l6 + 12)) ^ 48;
$l22 = (namespace\__loadI328U($l6 + 13)) ^ 48;
$l23 = (namespace\__loadI328U($l6 + 14)) ^ 48;
$l26 = (namespace\__loadI328U($l6 + 15)) ^ 48;
$l6 = (namespace\f584((0 - ((int)((($l8 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l10 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l11 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l12 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l13 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l14 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l15 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l16 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l17 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l18 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l19 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l20 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l21 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l22 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l23 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l26 & 255) > 9)))) & 0xFFFFFFFF));
if (($l6)) { goto B195; }
$l24 = namespace\__add64((F2723::run($l8, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l26)), ((\is_int($v64 = $l24 * 10000000000000000) ? $v64 : namespace\__mul64($l24, 10000000000000000))));
$l25 = (\is_int($v64 = $l9 + 17) ? $v64 : namespace\__add64($l9, 17));
if (((($l25 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B194; }
goto B46;
B195:
$l6 = (namespace\__ctz32($l6)) & 15;
$l9 = $l6;
if ((($l6 === 0))) { goto B242; }
$t91 = namespace\__loadI328U((($l6 + 1288992) & 0xFFFFFFFF));
$t92 = namespace\__loadI328U((($l6 + 1288993) & 0xFFFFFFFF));
$t93 = namespace\__loadI328U((($l6 + 1288994) & 0xFFFFFFFF));
$t94 = namespace\__loadI328U((($l6 + 1288995) & 0xFFFFFFFF));
$t95 = namespace\__loadI328U((($l6 + 1288996) & 0xFFFFFFFF));
$t96 = namespace\__loadI328U((($l6 + 1288997) & 0xFFFFFFFF));
$t97 = namespace\__loadI328U((($l6 + 1288998) & 0xFFFFFFFF));
$t98 = namespace\__loadI328U((($l6 + 1288999) & 0xFFFFFFFF));
$t99 = namespace\__loadI328U((($l6 + 1289000) & 0xFFFFFFFF));
$t100 = namespace\__loadI328U((($l6 + 1289001) & 0xFFFFFFFF));
$t101 = namespace\__loadI328U((($l6 + 1289002) & 0xFFFFFFFF));
$t102 = namespace\__loadI328U((($l6 + 1289003) & 0xFFFFFFFF));
$t103 = namespace\__loadI328U((($l6 + 1289004) & 0xFFFFFFFF));
$t104 = namespace\__loadI328U((($l6 + 1289005) & 0xFFFFFFFF));
$t105 = namespace\__loadI328U((($l6 + 1289006) & 0xFFFFFFFF));
$t106 = namespace\__loadI328U((($l6 + 1289007) & 0xFFFFFFFF));
F709::run(($l3 + 128) & 0xFFFFFFFF, $l8, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l26, $t91, $t92, $t93, $t94, $t95, $t96, $t97, $t98, $t99, $t100, $t101, $t102, $t103, $t104, $t105, $t106);
$t107 = namespace\__loadI328U($l3 + 128);
$t108 = namespace\__loadI328U($l3 + 129);
$t109 = namespace\__loadI328U($l3 + 130);
$t110 = namespace\__loadI328U($l3 + 131);
$t111 = namespace\__loadI328U($l3 + 132);
$t112 = namespace\__loadI328U($l3 + 133);
$t113 = namespace\__loadI328U($l3 + 134);
$t114 = namespace\__loadI328U($l3 + 135);
$t115 = namespace\__loadI328U($l3 + 136);
$t116 = namespace\__loadI328U($l3 + 137);
$t117 = namespace\__loadI328U($l3 + 138);
$t118 = namespace\__loadI328U($l3 + 139);
$t119 = namespace\__loadI328U($l3 + 140);
$t120 = namespace\__loadI328U($l3 + 141);
$t121 = namespace\__loadI328U($l3 + 142);
$t122 = namespace\__loadI328U($l3 + 143);
$t123 = F2723::run($t107, $t108, $t109, $t110, $t111, $t112, $t113, $t114, $t115, $t116, $t117, $t118, $t119, $t120, $t121, $t122);
$t124 = namespace\__loadI64((((($l6 << (3 & 31)) & 0xFFFFFFFF) + 1289208) & 0xFFFFFFFF));
$l24 = namespace\__add64($t123, ((\is_int($v64 = $t124 * $l24) ? $v64 : namespace\__mul64($t124, $l24))));
B242:
$l9 = (\is_int($v64 = $l5 + $l9) ? $v64 : namespace\__add64($l5, $l9));
goto B45;
B194:
if ((($l24 !== 0))) { goto B285; }
F2857::run(($l3 + 64) & 0xFFFFFFFF, $l1, $l2, $l25, 0, -16, 1);
$l5 = (namespace\__loadI64($l3 + 72));
$l4 = (namespace\__loadI64($l3 + 64));
goto B31;
B285:
if ((((999999999999999999 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B295; }
$l6 = ((namespace\__loadI328U((($l1 + (($l25 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF;
if (((($l6 & 255) > 9))) { goto B295; }
$l24 = namespace\__add64(((\is_int($v64 = $l24 * 10) ? $v64 : namespace\__mul64($l24, 10))), ($l6 & 255));
$l25 = (\is_int($v64 = $l9 + 18) ? $v64 : namespace\__add64($l9, 18));
if ((!(($l25 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B295; }
if ((((999999999999999999 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B295; }
$l6 = ((namespace\__loadI328U((($l1 + (($l25 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF;
if (((($l6 & 255) > 9))) { goto B295; }
$l24 = namespace\__add64(((\is_int($v64 = $l24 * 10) ? $v64 : namespace\__mul64($l24, 10))), ($l6 & 255));
$l25 = (\is_int($v64 = $l9 + 19) ? $v64 : namespace\__add64($l9, 19));
B295:
if ((!(($l25 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B46; }
if (((((((namespace\__loadI328U((($l1 + (($l25 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B46; }
F2857::run(($l3 + 80) & 0xFFFFFFFF, $l1, $l2, $l25, $l24, (\is_int($v64 = $l5 - $l25) ? $v64 : namespace\__sub64($l5, $l25)), 1);
$l5 = (namespace\__loadI64($l3 + 88));
$l4 = (namespace\__loadI64($l3 + 80));
goto B31;
B110:
F2842::run(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l3 + 24));
$l4 = (namespace\__loadI64($l3 + 16));
goto B31;
B49:
if ((((7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B339; }
if ((!((3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B338; }
$t144 = namespace\__loadI32((($l1 + ((int)((($l8 & 255) === 0)))) & 0xFFFFFFFF));
$l27 = (\is_int($v64 = 8 - $l5) ? $v64 : namespace\__sub64(8, $l5));
$t145 = namespace\__loadI32((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l24 = (((($t144 ^ 808464432)) << (($l27 << (3 & 63)) & 63)) & 4294967295) | ((($t145 ^ 808464432)) << (32 & 63));
$l25 = (((\is_int($v64 = $l24 + 434041037028460038) ? $v64 : namespace\__add64($l24, 434041037028460038))) | $l24) & -1085102592571150096;
if (((((int)(($l25 === 0))) === 0))) { goto B337; }
$t147 = F2746::run($l24);
$l5 = $l7 | (\unpack('q', \pack('e', (namespace\__u64tof($t147))))[1]);
goto B48;
B339:
$l24 = (namespace\__loadI64((($l1 + ((int)((($l8 & 255) === 0)))) & 0xFFFFFFFF))) ^ 3472328296227680304;
$l25 = (((\is_int($v64 = $l24 + 434041037028460038) ? $v64 : namespace\__add64($l24, 434041037028460038))) | $l24) & -1085102592571150096;
if ((($l25 === 0))) { goto B355; }
$l27 = namespace\__ctz64($l25);
$l28 = (($l27 >> 3) & 2305843009213693951);
$l27 = $l27 & 56;
if (((((namespace\__shru64($l24, $l27)) & 255) !== 30))) { goto B363; }
$t151 = ($l24 & ((-1 << ($l27 & 63)) ^ -1)) << (8 & 63);
$l27 = -256 << ($l27 & 63);
$l29 = $t151 | ($l27 & $l24);
$l24 = $l27 & $l25;
if (((((int)(($l24 === 0))) === 0))) { goto B372; }
$l24 = (F2746::run($l29));
if ((($l5 !== 8))) { goto B371; }
$t155 = namespace\__loadF64(((((((($l28 & 0xFFFFFFFF)) ^ 7) << (3 & 31)) & 0xFFFFFFFF) + 1289024) & 0xFFFFFFFF));
$l5 = $l7 | (\unpack('q', \pack('e', (namespace\__fdiv((namespace\__u64tof($l24)), $t155))))[1]);
goto B48;
B372:
$l5 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
$l25 = namespace\__ctz64($l24);
$l24 = (($l25 >> 3) & 2305843009213693951);
if ((($l28 !== 0))) { goto B370; }
if (((($l5 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B370; }
F2842::run(($l3 + 160) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l3 + 168));
$l4 = (namespace\__loadI64($l3 + 160));
goto B31;
B371:
$l5 = namespace\__add64((($l8 & 255) ? 1 : 2), $l28);
F2858::run(($l3 + 328) & 0xFFFFFFFF, $l1, $l2, $l9 | 8, $l2, $l24);
$l24 = (namespace\__loadI64($l3 + 328));
$l9 = (namespace\__loadI64($l3 + 336));
if ((($l9 !== $l2))) { goto B402; }
$t163 = namespace\__loadF64((((((((((\is_int($v64 = $l2 - $l5) ? $v64 : namespace\__sub64($l2, $l5))) & 0xFFFFFFFF)) & 15) << (3 & 31)) & 0xFFFFFFFF) + 1289024) & 0xFFFFFFFF));
$l5 = $l7 | (\unpack('q', \pack('e', (namespace\__fdiv(((float)$l24), $t163))))[1]);
goto B48;
B402:
$l5 = (\is_int($v64 = $l5 - $l9) ? $v64 : namespace\__sub64($l5, $l9));
goto B43;
B370:
$l5 = (\is_int($v64 = $l5 - $l24) ? $v64 : namespace\__sub64($l5, $l24));
$l9 = (\is_int($v64 = $l24 + $l9) ? $v64 : namespace\__add64($l24, $l9));
$l24 = (F2746::run($l29 << ((namespace\__sub64(0, ($l25 & 56))) & 63)));
goto B43;
B363:
if ((($l28 === 0))) { goto B47; }
$l9 = (\is_int($v64 = $l28 + $l9) ? $v64 : namespace\__add64($l28, $l9));
$l5 = 0;
$l24 = (F2746::run($l24 << (((\is_int($v64 = 64 - $l27) ? $v64 : namespace\__sub64(64, $l27))) & 63)));
goto B43;
B355:
$l24 = (F2746::run($l24));
if ((($l5 === 8))) { goto B336; }
F2858::run(($l3 + 304) & 0xFFFFFFFF, $l1, $l2, $l9 | 8, $l2, $l24);
$l9 = (namespace\__loadI64($l3 + 312));
$l24 = (namespace\__loadI64($l3 + 304));
if ((((namespace\__loadI328U($l3 + 320)) !== 1))) { goto B437; }
F2856::run(($l3 + 144) & 0xFFFFFFFF, $l1, $l2, $l9, $l24, 1);
$l5 = (namespace\__loadI64($l3 + 152));
$l4 = (namespace\__loadI64($l3 + 144));
goto B31;
B437:
if ((($l9 !== $l2))) { goto B44; }
$l5 = $l7 | (\unpack('q', \pack('e', ((float)$l24)))[1]);
goto B48;
B338:
$l4 = 1;
$l5 = 1;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B31; }
$l8 = $l8 & 255;
$l6 = ((namespace\__loadI328U((($l1 + ((int)(($l8 === 0)))) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF;
if (((($l6 & 255) < 10))) { goto B457; }
F2842::run(($l3 + 224) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l3 + 232));
$l4 = (namespace\__loadI64($l3 + 224));
goto B31;
B457:
$l5 = $l6 & 255;
$l4 = ($l8) ? 1 : 2;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B334; }
$l8 = (namespace\__loadI328U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l10 = ($l8 + 4294967248) & 0xFFFFFFFF;
if (((($l10 & 255) > 9))) { goto B474; }
$l5 = namespace\__add64(((\is_int($v64 = $l5 * 10) ? $v64 : namespace\__mul64($l5, 10))), ($l10 & 255));
$l4 = $l9 | 2;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B334; }
$l6 = (namespace\__loadI328U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l8 = ($l6 + 4294967248) & 0xFFFFFFFF;
if (((($l8 & 255) > 9))) { goto B484; }
$l5 = namespace\__add64(((\is_int($v64 = $l5 * 10) ? $v64 : namespace\__mul64($l5, 10))), ($l8 & 255));
goto B334;
B484:
if (((($l6 & 255) === 46))) { goto B334; }
F2842::run(($l3 + 240) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l3 + 248));
$l4 = (namespace\__loadI64($l3 + 240));
goto B31;
B474:
if (((($l8 & 255) === 46))) { goto B503; }
if (((($l8 & 223) === 69))) { goto B502; }
goto B335;
B503:
$l4 = $l9 | 2;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B334; }
$l6 = ((namespace\__loadI328U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF;
if (((($l6 & 255) < 10))) { goto B513; }
F2842::run(($l3 + 256) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l3 + 264));
$l4 = (namespace\__loadI64($l3 + 256));
goto B31;
B513:
$l5 = $l7 | (\unpack('q', \pack('e', (namespace\__fdiv((namespace\__u64tof((namespace\__add64(((\is_int($v64 = $l5 * 10) ? $v64 : namespace\__mul64($l5, 10))), ($l6 & 255))))), (10.0)))))[1]);
goto B48;
B502:
$l5 = $l9 | 2;
if ((!(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B335; }
$l8 = (((namespace\__loadI328U((($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF) & 255;
if ((($l8 < 10))) { goto B531; }
F2842::run(($l3 + 272) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l3 + 280));
$l4 = (namespace\__loadI64($l3 + 272));
goto B31;
B531:
$t202 = namespace\__loadF64((((($l8 << (3 & 31)) & 0xFFFFFFFF) + 1289024) & 0xFFFFFFFF));
$l5 = $l7 | (\unpack('q', \pack('e', ($t202 * ((float)($l6 & 255)))))[1]);
goto B48;
B337:
$l29 = $l5 | -8;
$l28 = namespace\__ctz64($l25);
$l5 = (($l28 >> 3) & 2305843009213693951);
$l28 = $l28 & 56;
if (((((namespace\__shru64($l24, $l28)) & 255) !== 30))) { goto B550; }
$t204 = ($l24 & ((-1 << ($l28 & 63)) ^ -1)) << (8 & 63);
$l28 = -256 << ($l28 & 63);
$l24 = $t204 | ($l28 & $l24);
$l25 = $l28 & $l25;
if (((((int)(($l25 === 0))) === 0))) { goto B557; }
$t206 = F2746::run($l24);
$t207 = namespace\__loadF64(((((((($l5 & 0xFFFFFFFF)) ^ 7) << (3 & 31)) & 0xFFFFFFFF) + 1289024) & 0xFFFFFFFF));
$l5 = $l7 | (\unpack('q', \pack('e', (namespace\__fdiv((namespace\__u64tof($t206)), $t207))))[1]);
goto B48;
B557:
$l28 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l30 = namespace\__ctz64($l25);
$l25 = (($l30 >> 3) & 2305843009213693951);
if (((($l28 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B566; }
if (((($l27 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B566; }
F2842::run(($l3 + 192) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l3 + 200));
$l4 = (namespace\__loadI64($l3 + 192));
goto B31;
B566:
$l5 = (\is_int($v64 = $l28 - $l25) ? $v64 : namespace\__sub64($l28, $l25));
$l9 = namespace\__add64(((\is_int($v64 = $l29 + $l9) ? $v64 : namespace\__add64($l29, $l9))), $l25);
$l24 = (F2746::run($l24 << ((namespace\__sub64(0, ($l30 & 56))) & 63)));
goto B43;
B550:
if (((($l27 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B587; }
F2842::run(($l3 + 208) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l3 + 216));
$l4 = (namespace\__loadI64($l3 + 208));
goto B31;
B587:
$l9 = namespace\__add64(((\is_int($v64 = $l29 + $l9) ? $v64 : namespace\__add64($l29, $l9))), $l5);
$l5 = 0;
$l24 = (F2746::run($l24 << (((\is_int($v64 = 64 - $l28) ? $v64 : namespace\__sub64(64, $l28))) & 63)));
goto B43;
B336:
$l5 = $l7 | (\unpack('q', \pack('e', (namespace\__u64tof($l24))))[1]);
goto B48;
B335:
F2842::run(($l3 + 288) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l3 + 296));
$l4 = (namespace\__loadI64($l3 + 288));
goto B31;
B334:
$l5 = $l7 | (\unpack('q', \pack('e', (namespace\__u64tof($l5))))[1]);
B48:
$l4 = 0;
goto B31;
B47:
F2842::run(($l3 + 176) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l3 + 184));
$l4 = (namespace\__loadI64($l3 + 176));
goto B31;
B46:
$l9 = $l25;
B45:
$l5 = (\is_int($v64 = $l5 - $l9) ? $v64 : namespace\__sub64($l5, $l9));
goto B43;
B44:
$l5 = 0;
B43:
if ((!(($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B632; }
F2859::run(($l3 + 112) & 0xFFFFFFFF, $l1, $l2, $l9, $l5);
$l5 = (namespace\__loadI64($l3 + 120));
if ((((namespace\__loadI64($l3 + 112)) !== 0))) { goto B31; }
B632:
F2725::run(($l3 + 96) & 0xFFFFFFFF, $l1, $l2, $l24, $l5, $l7);
$l5 = (namespace\__loadI64($l3 + 104));
$l4 = (namespace\__loadI64($l3 + 96));
B31:
namespace\__storeI64($l0, $l4);
namespace\__storeI64($l0 + 8, $l5);
$__bloodpdfEngineG0 = ($l3 + 352) & 0xFFFFFFFF;
}
}
