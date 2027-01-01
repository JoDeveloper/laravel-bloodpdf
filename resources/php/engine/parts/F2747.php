<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2747 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l29 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = (int)(((namespace\__loadI328U($l1)) === 45));
if ((($l4 !== 0))) { goto B28; }
if (((($l2 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B28; }
$l9 = (\is_int($v64 = $l2 + -8) ? $v64 : namespace\__add64($l2, -8));
$l10 = ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = $l6 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l9 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B28; }
if ((((namespace\__loadI64($l10)) !== 3472328296227680304))) { goto B28; }
$l5 = ($l11) ? ((\is_int($v64 = $l5 + -8) ? $v64 : namespace\__add64($l5, -8))) : $l5;
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 8) ? $v64 : namespace\__add64($l3, 8));
continue 1;
}
B28:
$l12 = ($l8) ? (PHP_INT_MIN) : 0;
if ((((999999999999999999 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B52; }
$l9 = namespace\__sub64(0, ($l6 & 1));
$l10 = ($l3 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = (int)(!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)));
if (($l11)) { goto B59; }
if ((((999999999999999999 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B59; }
$l11 = ((namespace\__loadI328U((($l1 + $l10) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF;
if (((($l11 & 255) > 9))) { goto B58; }
$l4 = namespace\__add64(((\is_int($v64 = $l4 * 10) ? $v64 : namespace\__mul64($l4, 10))), ($l11 & 255));
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l5 = (\is_int($v64 = $l5 + $l9) ? $v64 : namespace\__add64($l5, $l9));
continue 1;
}
B59:
if (($l11)) { goto B57; }
B58:
if (((((((namespace\__loadI328U((($l1 + $l10) & 0xFFFFFFFF))) + 4294967238) & 0xFFFFFFFF) & 255) > 245))) { goto B52; }
F2749::run(($l7 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l5);
$l5 = (namespace\__loadI64($l7 + 24));
if (((((int)(((namespace\__loadI64($l7 + 16)) === 0))) === 0))) { goto B51; }
B57:
F2616::run($l7, $l1, $l2, $l4, $l5, $l12);
$l5 = (namespace\__loadI64($l7 + 8));
$l9 = (namespace\__loadI64($l7));
goto B50;
B52:
$l11 = 0;
$l9 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B103; }
$l13 = (\is_int($v64 = $l2 - $l9) ? $v64 : namespace\__sub64($l2, $l9));
if (((($l13 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN)))) { goto B108; }
$l10 = ($l1 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI328U($l10));
$l14 = (namespace\__loadI328U($l10 + 1));
$l15 = (namespace\__loadI328U($l10 + 3));
$l16 = (namespace\__loadI328U($l10 + 2));
$l17 = (namespace\__loadI328U($l10 + 4));
$l18 = (namespace\__loadI328U($l10 + 5));
$l19 = (namespace\__loadI328U($l10 + 7));
$l20 = (namespace\__loadI328U($l10 + 6));
$l21 = (namespace\__loadI328U($l10 + 12));
$l22 = (namespace\__loadI328U($l10 + 13));
$l23 = (namespace\__loadI328U($l10 + 15));
$l24 = (namespace\__loadI328U($l10 + 14));
$l25 = (namespace\__loadI328U($l10 + 8));
$l26 = (namespace\__loadI328U($l10 + 9));
$l27 = (namespace\__loadI328U($l10 + 11));
$l10 = (namespace\__loadI328U($l10 + 10));
if ((((((((((int)((($l8 ^ 48) > 9))) | ((((int)(((($l14 ^ 48) & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(((($l15 ^ 48) & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l16 ^ 48) > 9))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)((($l17 ^ 48) > 9))) | ((((int)(((($l18 ^ 48) & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(((($l19 ^ 48) & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l20 ^ 48) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(((($l21 ^ 48) & 255) > 9))) | ((((int)(((($l22 ^ 48) & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(((($l23 ^ 48) & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(((($l24 ^ 48) & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(((($l25 ^ 48) & 255) > 9))) | ((((int)(((($l26 ^ 48) & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(((($l27 ^ 48) & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(((($l10 ^ 48) & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535) === 0))) { goto B112; }
$l10 = (($l8 | (($l14 << (8 & 31)) & 0xFFFFFFFF)) & 65535) | ((($l15 << (24 & 31)) & 0xFFFFFFFF) | (($l16 << (16 & 31)) & 0xFFFFFFFF));
$l13 = $l10 | ((((($l17 | (($l18 << (8 & 31)) & 0xFFFFFFFF)) & 65535) | ((($l19 << (24 & 31)) & 0xFFFFFFFF) | (($l20 << (16 & 31)) & 0xFFFFFFFF)))) << (32 & 63));
goto B107;
B112:
$l13 = 16;
if (((($l11 & 1) === 0))) { goto B153; }
$l11 = 1;
goto B102;
B153:
$l11 = (int)(((((((((int)(($l8 !== 48))) | ((((int)((($l14 & 255) !== 48))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l15 & 255) !== 48))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l16 !== 48))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l17 !== 48))) | ((((int)((($l18 & 255) !== 48))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l19 & 255) !== 48))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l20 !== 48))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)((($l21 & 255) !== 48))) | ((((int)((($l22 & 255) !== 48))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l23 & 255) !== 48))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l24 & 255) !== 48))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)((($l25 & 255) !== 48))) | ((((int)((($l26 & 255) !== 48))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l27 & 255) !== 48))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l10 & 255) !== 48))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535) !== 0));
goto B102;
B108:
$l10 = ($l1 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((7 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B163; }
$l10 = (namespace\__loadI328U($l10));
goto B106;
B163:
$l13 = (namespace\__loadI64($l10));
$l10 = ($l13 & 0xFFFFFFFF);
B107:
$l28 = $l13 ^ 3472328296227680304;
if (((((((\is_int($v64 = $l28 + 434041037028460038) ? $v64 : namespace\__add64($l28, 434041037028460038))) | $l28) & -1085102592571150096) !== 0))) { goto B106; }
$l11 = ((int)(($l13 !== 3472328296227680304))) | $l11;
$l13 = 8;
goto B102;
B106:
$l8 = (($l10 + 4294967248) & 0xFFFFFFFF) & 255;
if ((($l8 > 9))) { goto B183; }
$l11 = ((int)(($l8 !== 0))) | $l11;
$l5 = namespace\__add64($l5, ((($l6 ^ 4294967295)) & 1));
goto B182;
B183:
$l10 = ((int)((($l10 & 255) !== 46))) | $l6;
$l6 = 1;
if (($l10 & 1)) { goto B181; }
B182:
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
B181:
F2749::run(($l7 + 48) & 0xFFFFFFFF, $l1, $l2, $l9, $l5);
$l5 = (namespace\__loadI64($l7 + 56));
if (((((int)(((namespace\__loadI64($l7 + 48)) === 0))) === 0))) { goto B51; }
B103:
$l13 = (F2751::run($l4, $l5));
if ((($l13 === -1))) { goto B210; }
if (($l11 & 1)) { goto B209; }
goto B207;
B210:
if (($l11 & 1)) { goto B208; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = namespace\__divu64($l4, 10000);
if (((((\is_int($v64 = $l9 * -10000) ? $v64 : namespace\__mul64($l9, -10000))) === ((\is_int($v64 = 0 - $l4) ? $v64 : namespace\__sub64(0, $l4)))))) { goto B224; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = namespace\__divu64($l4, 10);
if (((((\is_int($v64 = $l9 * -10) ? $v64 : namespace\__mul64($l9, -10))) !== ((\is_int($v64 = 0 - $l4) ? $v64 : namespace\__sub64(0, $l4)))))) { goto B221; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l4 = $l9;
continue 1;
}
B224:
$l5 = (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4));
$l4 = $l9;
continue 1;
}
B221:
if ((((9007199254740992 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B208; }
if ((namespace\__ltu64(44, ((\is_int($v64 = $l5 + 22) ? $v64 : namespace\__add64($l5, 22)))))) { goto B208; }
$l10 = ($l5 & 0xFFFFFFFF);
$l29 = namespace\__u64tof($l4);
if ((($l5 < 0))) { goto B250; }
$l29 = (namespace\__loadF64((((($l10 << (3 & 31)) & 0xFFFFFFFF) + 1288512) & 0xFFFFFFFF))) * $l29;
goto B249;
B250:
$t58 = namespace\__loadF64(((1288512 - (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l29 = namespace\__fdiv($l29, $t58);
B249:
$l5 = $l12 | (\unpack('q', \pack('e', $l29))[1]);
goto B206;
B209:
$l28 = (F2751::run((\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1)), $l5));
if ((($l13 === $l28))) { goto B207; }
if ((($l28 !== ((\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1)))))) { goto B208; }
$l5 = (F2752::run($l1, $l2, $l3, $l9, $l4, $l5, $l13)) | $l12;
goto B206;
B208:
F2733::run(($l7 + 32) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l7 + 40));
$l9 = (namespace\__loadI64($l7 + 32));
goto B50;
B207:
$l5 = $l13 | $l12;
B206:
$l9 = 0;
goto B50;
B102:
$l9 = (\is_int($v64 = $l9 + $l13) ? $v64 : namespace\__add64($l9, $l13));
$l5 = namespace\__add64($l5, (($l6 & 1) ? 0 : $l13));
continue 1;
}
B51:
$l9 = 1;
B50:
namespace\__storeI64($l0, $l9);
namespace\__storeI64($l0 + 8, $l5);
$__bloodpdfEngineG0 = ($l7 + 64) & 0xFFFFFFFF;
}
}
