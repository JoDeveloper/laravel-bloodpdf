<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F231 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
$l2 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
$l4 = 0;
if ((((namespace\__loadI328U($l1)) !== 2))) { goto B33; }
$l3 = (namespace\__loadI64($l1 + 16));
$l5 = (namespace\__loadI32($l1 + 8));
$l4 = (namespace\__loadI64($l1 + 24));
namespace\__storeI64($l2 + 208, 0);
$t5 = ($l1 + 8) & 0xFFFFFFFF;
$l1 = (int)(($l4 < -6917529027641081856));
$l5 = ($l1) ? $t5 : $l5;
$l6 = ($l1) ? (((($l4 >> 56) & 255)) & 31) : $l3;
$l7 = (F2720::run($l5, $l6, 0));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B49; }
$l8 = ($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = (namespace\__loadI328U($l8));
$l4 = namespace\__add64($l7, (((int)(($l9 === 45)))));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B49; }
$l1 = ((namespace\__loadI328U((($l5 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF;
$l10 = $l1 & 255;
if ((($l10 > 9))) { goto B49; }
namespace\__storeI64($l2 + 296, $l1 & 255);
if ((($l10 === 0))) { goto B71; }
$l3 = (F2721::run($l5, $l6, $l4, ($l2 + 296) & 0xFFFFFFFF));
goto B70;
B71:
$l3 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
B70:
$l11 = 0;
if ((!(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B81; }
if ((((namespace\__loadI328U((($l5 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 46))) { goto B81; }
$l11 = (\is_int($v64 = $l3 - $l4) ? $v64 : namespace\__sub64($l3, $l4));
$l12 = (namespace\__loadI64($l2 + 296));
$l13 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B93; }
if ((namespace\__ltu64(((\is_int($v64 = $l6 - $l13) ? $v64 : namespace\__sub64($l6, $l13))), 16))) { goto B93; }
$l4 = 0;
$l1 = ($l5 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = ((namespace\__loadI328U($l1)) + 4294967248) & 0xFFFFFFFF;
$l14 = ((namespace\__loadI328U($l1 + 1)) + 4294967248) & 0xFFFFFFFF;
$l15 = ((namespace\__loadI328U($l1 + 2)) + 4294967248) & 0xFFFFFFFF;
$l16 = ((namespace\__loadI328U($l1 + 3)) + 4294967248) & 0xFFFFFFFF;
$l17 = ((namespace\__loadI328U($l1 + 4)) + 4294967248) & 0xFFFFFFFF;
$l18 = ((namespace\__loadI328U($l1 + 5)) + 4294967248) & 0xFFFFFFFF;
$l19 = ((namespace\__loadI328U($l1 + 6)) + 4294967248) & 0xFFFFFFFF;
$l20 = ((namespace\__loadI328U($l1 + 7)) + 4294967248) & 0xFFFFFFFF;
$l21 = ((namespace\__loadI328U($l1 + 8)) + 4294967248) & 0xFFFFFFFF;
$l22 = ((namespace\__loadI328U($l1 + 9)) + 4294967248) & 0xFFFFFFFF;
$l23 = ((namespace\__loadI328U($l1 + 10)) + 4294967248) & 0xFFFFFFFF;
$l24 = ((namespace\__loadI328U($l1 + 11)) + 4294967248) & 0xFFFFFFFF;
$l25 = ((namespace\__loadI328U($l1 + 12)) + 4294967248) & 0xFFFFFFFF;
$l26 = ((namespace\__loadI328U($l1 + 13)) + 4294967248) & 0xFFFFFFFF;
$l27 = ((namespace\__loadI328U($l1 + 14)) + 4294967248) & 0xFFFFFFFF;
$l28 = ((namespace\__loadI328U($l1 + 15)) + 4294967248) & 0xFFFFFFFF;
$l1 = namespace\__ctz32(((namespace\f584((0 - ((int)((($l10 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l14 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l15 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l16 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l17 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l18 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l19 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l20 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l21 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l22 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l23 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l24 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l25 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l26 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l27 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l28 & 255) > 9)))) & 0xFFFFFFFF)) | 65536));
if (($l1)) { goto B92; }
goto B91;
B93:
F2722::run(($l2 + 16) & 0xFFFFFFFF, $l5, $l6, $l13, $l11, $l12);
$l29 = (namespace\__loadI64($l2 + 24));
$l4 = (namespace\__loadI64($l2 + 16));
goto B90;
B92:
$l29 = 0;
$l30 = $l1;
if ((namespace\__ltu64(19, ((\is_int($v64 = $l11 + $l30) ? $v64 : namespace\__add64($l11, $l30)))))) { goto B90; }
$t41 = namespace\__loadI328U((($l1 + 1288992) & 0xFFFFFFFF));
$t42 = namespace\__loadI328U((($l1 + 1288993) & 0xFFFFFFFF));
$t43 = namespace\__loadI328U((($l1 + 1288994) & 0xFFFFFFFF));
$t44 = namespace\__loadI328U((($l1 + 1288995) & 0xFFFFFFFF));
$t45 = namespace\__loadI328U((($l1 + 1288996) & 0xFFFFFFFF));
$t46 = namespace\__loadI328U((($l1 + 1288997) & 0xFFFFFFFF));
$t47 = namespace\__loadI328U((($l1 + 1288998) & 0xFFFFFFFF));
$t48 = namespace\__loadI328U((($l1 + 1288999) & 0xFFFFFFFF));
$t49 = namespace\__loadI328U((($l1 + 1289000) & 0xFFFFFFFF));
$t50 = namespace\__loadI328U((($l1 + 1289001) & 0xFFFFFFFF));
$t51 = namespace\__loadI328U((($l1 + 1289002) & 0xFFFFFFFF));
$t52 = namespace\__loadI328U((($l1 + 1289003) & 0xFFFFFFFF));
$t53 = namespace\__loadI328U((($l1 + 1289004) & 0xFFFFFFFF));
$t54 = namespace\__loadI328U((($l1 + 1289005) & 0xFFFFFFFF));
$t55 = namespace\__loadI328U((($l1 + 1289006) & 0xFFFFFFFF));
$t56 = namespace\__loadI328U((($l1 + 1289007) & 0xFFFFFFFF));
F709::run(($l2 + 48) & 0xFFFFFFFF, $l10, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $t41, $t42, $t43, $t44, $t45, $t46, $t47, $t48, $t49, $t50, $t51, $t52, $t53, $t54, $t55, $t56);
$t57 = namespace\__loadI64((((($l1 << (3 & 31)) & 0xFFFFFFFF) + 1267328) & 0xFFFFFFFF));
$t58 = namespace\__loadI328U($l2 + 48);
$t59 = namespace\__loadI328U($l2 + 49);
$t60 = namespace\__loadI328U($l2 + 50);
$t61 = namespace\__loadI328U($l2 + 51);
$t62 = namespace\__loadI328U($l2 + 52);
$t63 = namespace\__loadI328U($l2 + 53);
$t64 = namespace\__loadI328U($l2 + 54);
$t65 = namespace\__loadI328U($l2 + 55);
$t66 = namespace\__loadI328U($l2 + 56);
$t67 = namespace\__loadI328U($l2 + 57);
$t68 = namespace\__loadI328U($l2 + 58);
$t69 = namespace\__loadI328U($l2 + 59);
$t70 = namespace\__loadI328U($l2 + 60);
$t71 = namespace\__loadI328U($l2 + 61);
$t72 = namespace\__loadI328U($l2 + 62);
$t73 = namespace\__loadI328U($l2 + 63);
$t74 = F2723::run($t58, $t59, $t60, $t61, $t62, $t63, $t64, $t65, $t66, $t67, $t68, $t69, $t70, $t71, $t72, $t73);
$l29 = namespace\__add64(((\is_int($v64 = $t57 * $l12) ? $v64 : namespace\__mul64($t57, $l12))), $t74);
if ((($l1 !== 16))) { goto B186; }
$l4 = (\is_int($v64 = $l3 + 17) ? $v64 : namespace\__add64($l3, 17));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B186; }
if (((((((namespace\__loadI328U((($l5 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B186; }
F2722::run(($l2 + 32) & 0xFFFFFFFF, $l5, $l6, $l4, (\is_int($v64 = $l11 + 16) ? $v64 : namespace\__add64($l11, 16)), $l29);
$l4 = (namespace\__loadI64($l2 + 32));
if (((((int)(($l4 === 0))) === 0))) { goto B196; }
$l4 = 0;
goto B91;
B196:
$l29 = (namespace\__loadI64($l2 + 40));
$l4 = (\is_int($v64 = $l4 + 16) ? $v64 : namespace\__add64($l4, 16));
goto B90;
B186:
$l4 = $l30;
goto B90;
B91:
$l29 = 0;
B90:
if ((($l4 === 0))) { goto B49; }
namespace\__storeI64($l2 + 296, $l29);
$l11 = (\is_int($v64 = 0 - $l4) ? $v64 : namespace\__sub64(0, $l4));
$l3 = (\is_int($v64 = $l4 + $l13) ? $v64 : namespace\__add64($l4, $l13));
B81:
if ((!(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B220; }
if (((((namespace\__loadI328U((($l5 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF))) & 223) !== 69))) { goto B220; }
$l4 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B49; }
$l14 = (namespace\__loadI328U((($l5 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l12 = ((($l14 + 4294967253) & 0xFFFFFFFF) & 253) ? $l4 : ((\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2)));
$l3 = ((($l6 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? $l12 : $l6;
$l29 = (\is_int($v64 = $l12 - $l3) ? $v64 : namespace\__sub64($l12, $l3));
$l1 = ($l5 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((\is_int($v64 = $l29 + $l4) ? $v64 : namespace\__add64($l29, $l4))) === 0))) { goto B237; }
$l10 = ((namespace\__loadI328U($l1)) + 4294967248) & 0xFFFFFFFF;
if (((($l10 & 255) > 9))) { goto B242; }
if ((((3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B49; }
$l13 = namespace\__add64(((\is_int($v64 = $l13 * 10) ? $v64 : namespace\__mul64($l13, 10))), ($l10 & 255));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
B242:
break;
}
$l3 = (\is_int($v64 = $l12 + $l4) ? $v64 : namespace\__add64($l12, $l4));
B237:
if ((($l3 === $l12))) { goto B49; }
$l11 = namespace\__add64((((($l14 & 255) === 45)) ? ((\is_int($v64 = 0 - $l13) ? $v64 : namespace\__sub64(0, $l13))) : $l13), $l11);
B220:
if (((((F2724::run($l5, $l6, $l3)) & 1) === 0))) { goto B49; }
$l4 = (($l9 === 45)) ? (PHP_INT_MIN) : 0;
if ((($l11 !== 0))) { goto B267; }
$t96 = namespace\__loadI64($l2 + 296);
$l4 = $l4 | (\unpack('q', \pack('e', (namespace\__u64tof($t96))))[1]);
goto B266;
B267:
if (((($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B46; }
if (((($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B46; }
$t99 = namespace\__loadI64($l2 + 296);
F2725::run($l2, $l8, (\is_int($v64 = $l3 - $l7) ? $v64 : namespace\__sub64($l3, $l7)), $t99, $l11, $l4);
if ((((namespace\__loadI64($l2)) !== 0))) { goto B49; }
$l4 = (namespace\__loadI64($l2 + 8));
if ((!namespace\__ltu64(($l4 & 9223372036854775807), 9218868437227405312))) { goto B49; }
B266:
if ((($l3 !== 0))) { goto B48; }
B49:
F2726::run(($l2 + 216) & 0xFFFFFFFF, $l5, $l6, ($l2 + 208) & 0xFFFFFFFF, $l7);
$l4 = (namespace\__loadI64($l2 + 224));
if (((namespace\__loadI328U($l2 + 216)))) { goto B47; }
$l3 = (namespace\__loadI64($l2 + 208));
B48:
F169::run(($l2 + 216) & 0xFFFFFFFF, $l5, $l6, $l3);
if (((namespace\__loadI328U($l2 + 216)))) { goto B45; }
$l3 = 1;
goto B33;
B47:
namespace\__copy($__bloodpdfEngineM, ($l2 + 72) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF, 64);
goto B44;
B46:
namespace\f48(754860147, 275);
namespace\__trap();
B45:
$l4 = (namespace\__loadI64($l2 + 224));
namespace\__copy($__bloodpdfEngineM, ($l2 + 72) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF, 64);
B44:
namespace\__storeI64($l2 + 136, $l4);
namespace\__copy($__bloodpdfEngineM, ($l2 + 144) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF, 64);
F174::run(($l2 + 136) & 0xFFFFFFFF);
$l3 = 0;
$l4 = 0;
B33:
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI64($l0, $l3);
$__bloodpdfEngineG0 = ($l2 + 304) & 0xFFFFFFFF;
}
}
