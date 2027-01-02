<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2857 {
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
$l29 = 0;
$l30 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = (int)(((namespace\__loadI328U($l1)) === 45));
if ((($l4 !== 0))) { goto B29; }
if (((($l2 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B29; }
$l9 = (\is_int($v64 = $l2 + -8) ? $v64 : namespace\__add64($l2, -8));
$l10 = ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = $l6 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l9 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B29; }
if ((((namespace\__loadI64($l10)) !== 3472328296227680304))) { goto B29; }
$l5 = ($l11) ? ((\is_int($v64 = $l5 + -8) ? $v64 : namespace\__add64($l5, -8))) : $l5;
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 8) ? $v64 : namespace\__add64($l3, 8));
continue 1;
}
B29:
$l12 = ($l8) ? (PHP_INT_MIN) : 0;
if ((((999999999999999999 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B53; }
$l9 = namespace\__sub64(0, ($l6 & 1));
$l10 = ($l3 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = (int)(!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)));
if (($l11)) { goto B60; }
if ((((999999999999999999 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B60; }
$l11 = ((namespace\__loadI328U((($l1 + $l10) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF;
if (((($l11 & 255) > 9))) { goto B59; }
$l4 = namespace\__add64(((\is_int($v64 = $l4 * 10) ? $v64 : namespace\__mul64($l4, 10))), ($l11 & 255));
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l5 = (\is_int($v64 = $l5 + $l9) ? $v64 : namespace\__add64($l5, $l9));
continue 1;
}
B60:
if (($l11)) { goto B58; }
B59:
if (((((((namespace\__loadI328U((($l1 + $l10) & 0xFFFFFFFF))) + 4294967238) & 0xFFFFFFFF) & 255) > 245))) { goto B53; }
F2859::run(($l7 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l5);
$l5 = (namespace\__loadI64($l7 + 24));
if (((((int)(((namespace\__loadI64($l7 + 16)) === 0))) === 0))) { goto B52; }
B58:
F2725::run($l7, $l1, $l2, $l4, $l5, $l12);
$l5 = (namespace\__loadI64($l7 + 8));
$l9 = (namespace\__loadI64($l7));
goto B51;
B53:
$l11 = 0;
$l9 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = $l6 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B107; }
$l13 = (\is_int($v64 = $l2 - $l9) ? $v64 : namespace\__sub64($l2, $l9));
if (((($l13 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN)))) { goto B112; }
$l10 = ($l1 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = (namespace\__loadI328U($l10));
$l15 = (namespace\__loadI328U($l10 + 1));
$l16 = (namespace\__loadI328U($l10 + 2));
$l17 = (namespace\__loadI328U($l10 + 3));
$l18 = (namespace\__loadI328U($l10 + 4));
$l19 = (namespace\__loadI328U($l10 + 5));
$l20 = (namespace\__loadI328U($l10 + 6));
$l21 = (namespace\__loadI328U($l10 + 7));
$l22 = (namespace\__loadI328U($l10 + 8));
$l23 = (namespace\__loadI328U($l10 + 9));
$l24 = (namespace\__loadI328U($l10 + 10));
$l25 = (namespace\__loadI328U($l10 + 11));
$l26 = (namespace\__loadI328U($l10 + 12));
$l27 = (namespace\__loadI328U($l10 + 13));
$l28 = (namespace\__loadI328U($l10 + 14));
$l10 = (namespace\__loadI328U($l10 + 15));
if (((F2685::run((int)((($l14 ^ 48) < 10)), (int)(((($l15 ^ 48) & 255) < 10)), (int)((($l16 ^ 48) < 10)), (int)(((($l17 ^ 48) & 255) < 10)), (int)((($l18 ^ 48) < 10)), (int)(((($l19 ^ 48) & 255) < 10)), (int)((($l20 ^ 48) < 10)), (int)(((($l21 ^ 48) & 255) < 10)), (int)(((($l22 ^ 48) & 255) < 10)), (int)(((($l23 ^ 48) & 255) < 10)), (int)(((($l24 ^ 48) & 255) < 10)), (int)(((($l25 ^ 48) & 255) < 10)), (int)(((($l26 ^ 48) & 255) < 10)), (int)(((($l27 ^ 48) & 255) < 10)), (int)(((($l28 ^ 48) & 255) < 10)), (int)(((($l10 ^ 48) & 255) < 10)))))) { goto B116; }
$l10 = (($l14 | (($l15 << (8 & 31)) & 0xFFFFFFFF)) & 65535) | ((($l17 << (24 & 31)) & 0xFFFFFFFF) | (($l16 << (16 & 31)) & 0xFFFFFFFF));
$l13 = $l10 | ((((($l18 | (($l19 << (8 & 31)) & 0xFFFFFFFF)) & 65535) | ((($l21 << (24 & 31)) & 0xFFFFFFFF) | (($l20 << (16 & 31)) & 0xFFFFFFFF)))) << (32 & 63));
goto B111;
B116:
$l13 = 16;
if (((($l11 & 1) === 0))) { goto B158; }
$l11 = 1;
goto B106;
B158:
$l11 = (int)(((F2686::run((int)(($l14 !== 48)), (int)((($l15 & 255) !== 48)), (int)(($l16 !== 48)), (int)((($l17 & 255) !== 48)), (int)(($l18 !== 48)), (int)((($l19 & 255) !== 48)), (int)(($l20 !== 48)), (int)((($l21 & 255) !== 48)), (int)((($l22 & 255) !== 48)), (int)((($l23 & 255) !== 48)), (int)((($l24 & 255) !== 48)), (int)((($l25 & 255) !== 48)), (int)((($l26 & 255) !== 48)), (int)((($l27 & 255) !== 48)), (int)((($l28 & 255) !== 48)), (int)((($l10 & 255) !== 48)))) !== 0));
goto B106;
B112:
$l10 = ($l1 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((7 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B169; }
$l10 = (namespace\__loadI328U($l10));
goto B110;
B169:
$l13 = (namespace\__loadI64($l10));
$l10 = ($l13 & 0xFFFFFFFF);
B111:
$l29 = $l13 ^ 3472328296227680304;
if (((((((\is_int($v64 = $l29 + 434041037028460038) ? $v64 : namespace\__add64($l29, 434041037028460038))) | $l29) & -1085102592571150096) !== 0))) { goto B110; }
$l11 = ((int)(($l13 !== 3472328296227680304))) | $l11;
$l13 = 8;
goto B106;
B110:
$l8 = (($l10 + 4294967248) & 0xFFFFFFFF) & 255;
if ((($l8 > 9))) { goto B189; }
$l11 = ((int)(($l8 !== 0))) | $l11;
$l5 = namespace\__add64($l5, ((($l6 ^ 4294967295)) & 1));
goto B188;
B189:
$l10 = ((int)((($l10 & 255) !== 46))) | $l6;
$l6 = 1;
if (($l10 & 1)) { goto B187; }
B188:
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 2;
B187:
F2859::run(($l7 + 48) & 0xFFFFFFFF, $l1, $l2, $l9, $l5);
$l5 = (namespace\__loadI64($l7 + 56));
if (((((int)(((namespace\__loadI64($l7 + 48)) === 0))) === 0))) { goto B52; }
B107:
$l13 = (F2861::run($l4, $l5));
if ((($l13 === -1))) { goto B216; }
if (($l11 & 1)) { goto B215; }
goto B213;
B216:
if (($l11 & 1)) { goto B214; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = namespace\__divu64($l4, 10000);
if (((((\is_int($v64 = $l9 * -10000) ? $v64 : namespace\__mul64($l9, -10000))) === ((\is_int($v64 = 0 - $l4) ? $v64 : namespace\__sub64(0, $l4)))))) { goto B230; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = namespace\__divu64($l4, 10);
if (((((\is_int($v64 = $l9 * -10) ? $v64 : namespace\__mul64($l9, -10))) !== ((\is_int($v64 = 0 - $l4) ? $v64 : namespace\__sub64(0, $l4)))))) { goto B227; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l4 = $l9;
continue 1;
}
B230:
$l5 = (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4));
$l4 = $l9;
continue 1;
}
B227:
if ((((9007199254740992 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B214; }
if ((namespace\__ltu64(44, ((\is_int($v64 = $l5 + 22) ? $v64 : namespace\__add64($l5, 22)))))) { goto B214; }
$l10 = ($l5 & 0xFFFFFFFF);
$l30 = namespace\__u64tof($l4);
if ((($l5 < 0))) { goto B256; }
$l30 = (namespace\__loadF64((((($l10 << (3 & 31)) & 0xFFFFFFFF) + 1289024) & 0xFFFFFFFF))) * $l30;
goto B255;
B256:
$t60 = namespace\__loadF64(((1289024 - (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l30 = namespace\__fdiv($l30, $t60);
B255:
$l5 = $l12 | (\unpack('q', \pack('e', $l30))[1]);
goto B212;
B215:
$l29 = (F2861::run((\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1)), $l5));
if ((($l13 === $l29))) { goto B213; }
if ((($l29 !== ((\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1)))))) { goto B214; }
$l5 = (F2862::run($l1, $l2, $l3, $l9, $l4, $l5, $l13)) | $l12;
goto B212;
B214:
F2842::run(($l7 + 32) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l7 + 40));
$l9 = (namespace\__loadI64($l7 + 32));
goto B51;
B213:
$l5 = $l13 | $l12;
B212:
$l9 = 0;
goto B51;
B106:
$l9 = (\is_int($v64 = $l9 + $l13) ? $v64 : namespace\__add64($l9, $l13));
$l5 = namespace\__add64($l5, (($l8) ? 0 : $l13));
continue 1;
}
break;
}
B52:
$l9 = 1;
B51:
namespace\__storeI64($l0, $l9);
namespace\__storeI64($l0 + 8, $l5);
$__bloodpdfEngineG0 = ($l7 + 64) & 0xFFFFFFFF;
}
}
