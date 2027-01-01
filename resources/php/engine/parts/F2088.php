<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2088 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l11 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
if ((($l9 > 3))) { goto B29; }
$t1 = namespace\__loadI3216U($l0 + 772);
if (((($l1 & 65535) >= $t1))) { goto B29; }
$l12 = (namespace\__loadI3216U($l0 + 770));
if ((($l12 > 1))) { goto B29; }
$l13 = $l1 & 65535;
$l14 = (namespace\__loadI6432U($l0 + 716));
if ((namespace\__ltu64($l14, (((\is_int($v64 = $l13 + 2) ? $v64 : namespace\__add64($l13, 2))) << ((($l12) ? 2 : 1) & 63))))) { goto B29; }
$t7 = namespace\__loadI6432U($l0 + 712);
$t8 = namespace\__loadI64($l0 + 48);
$t9 = (\is_int($v64 = $t7 + $l14) ? $v64 : namespace\__add64($t7, $l14));
$l14 = $t8;
if (((($l14 ^ \PHP_INT_MIN) < ($t9 ^ \PHP_INT_MIN)))) { goto B29; }
$l12 = (namespace\__loadI32($l0 + 724));
$l15 = (namespace\__loadI32($l0 + 720));
if ((namespace\__ltu64($l14, ((\is_int($v64 = $l12 + $l15) ? $v64 : namespace\__add64($l12, $l15)))))) { goto B29; }
$l16 = (namespace\__loadI32($l0 + 40));
$l1 = 1;
$l17 = (F693::run($l0, $l13));
$l18 = (F693::run($l0, (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1))));
if ((($l17 === $l18))) { goto B28; }
if ((($l18 > $l12))) { goto B29; }
$l14 = $l17;
$l13 = $l18;
if ((namespace\__ltu64($l13, ((\is_int($v64 = $l14 + 10) ? $v64 : namespace\__add64($l14, 10)))))) { goto B29; }
$l12 = ((($l16 + $l15) & 0xFFFFFFFF) + $l17) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 - $l14) ? $v64 : namespace\__sub64($l13, $l14));
$l15 = (F694::run($l12, $l13, 0));
if (((($l15 & 65535) === 0))) { goto B28; }
if (((namespace\__s32((namespace\__s16_32($l15 & 65535))) > namespace\__s32(4294967295)))) { goto B79; }
$l17 = ($l9 + 1) & 0xFFFFFFFF;
$l19 = ($l12 + 5) & 0xFFFFFFFF;
$l14 = 10;
$l15 = 32;
$l9 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l9 & 1) === 0))) { goto B77; }
if ((($l15 === 0))) { goto B77; }
$l20 = (\is_int($v64 = $l14 + 4) ? $v64 : namespace\__add64($l14, 4));
if (((($l20 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B78; }
$l9 = 1;
if (((($l13 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B77; }
$l1 = (namespace\f695($l12, $l13, $l14));
$l18 = (namespace\f695($l12, $l13, (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2))));
if (((($l1 & 2) === 0))) { goto B77; }
if (((($l1 & 1) === 0))) { goto B106; }
$l21 = (\is_int($v64 = $l14 + 8) ? $v64 : namespace\__add64($l14, 8));
if (((($l13 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B77; }
$t32 = F694::run($l12, $l13, $l20);
$l22 = (float)namespace\__s32((namespace\__s16_32($t32 & 65535)));
$t33 = F694::run($l12, $l13, (\is_int($v64 = $l14 + 6) ? $v64 : namespace\__add64($l14, 6)));
$l23 = (float)namespace\__s32((namespace\__s16_32($t33 & 65535)));
goto B105;
B106:
$l21 = (\is_int($v64 = $l14 + 6) ? $v64 : namespace\__add64($l14, 6));
if (((($l13 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B77; }
$l16 = (namespace\__loadI328S((($l19 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l24 = $l16 & 255;
$l23 = (float)namespace\__s32((((($l16 >= 0x80000000 ? $l16 - 0x100000000 : $l16) < namespace\__s32(0))) ? ($l24 | 4294967040) : $l24));
$l16 = (namespace\__loadI328S((($l12 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l24 = $l16 & 255;
$l22 = (float)namespace\__s32((((($l16 >= 0x80000000 ? $l16 - 0x100000000 : $l16) < namespace\__s32(0))) ? ($l24 | 4294967040) : $l24));
B105:
if (((($l1 & 8) === 0))) { goto B131; }
$l14 = (\is_int($v64 = $l21 + 2) ? $v64 : namespace\__add64($l21, 2));
if (((($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B77; }
$l25 = 0.0;
$l26 = 0.0;
$t39 = F694::run($l12, $l13, $l21);
$l27 = ((float)namespace\__s32((namespace\__s16_32($t39 & 65535)))) * (6.103515625E-5);
$l28 = $l27;
goto B130;
B131:
if (((($l1 & 64) === 0))) { goto B144; }
$l14 = (\is_int($v64 = $l21 + 4) ? $v64 : namespace\__add64($l21, 4));
if (((($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B77; }
$t42 = F694::run($l12, $l13, $l21);
$l28 = ((float)namespace\__s32((namespace\__s16_32($t42 & 65535)))) * (6.103515625E-5);
$t43 = F694::run($l12, $l13, (\is_int($v64 = $l21 + 2) ? $v64 : namespace\__add64($l21, 2)));
$l27 = ((float)namespace\__s32((namespace\__s16_32($t43 & 65535)))) * (6.103515625E-5);
$l25 = 0.0;
$l26 = 0.0;
goto B130;
B144:
if (($l1 & 128)) { goto B158; }
$l25 = 0.0;
$l27 = 1.0;
$l26 = 0.0;
$l28 = 1.0;
$l14 = $l21;
goto B130;
B158:
$l14 = (\is_int($v64 = $l21 + 8) ? $v64 : namespace\__add64($l21, 8));
if (((($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B77; }
$t46 = F694::run($l12, $l13, $l21);
$l28 = ((float)namespace\__s32((namespace\__s16_32($t46 & 65535)))) * (6.103515625E-5);
$t47 = F694::run($l12, $l13, (\is_int($v64 = $l21 + 2) ? $v64 : namespace\__add64($l21, 2)));
$l25 = ((float)namespace\__s32((namespace\__s16_32($t47 & 65535)))) * (6.103515625E-5);
$t48 = F694::run($l12, $l13, (\is_int($v64 = $l21 + 4) ? $v64 : namespace\__add64($l21, 4)));
$l26 = ((float)namespace\__s32((namespace\__s16_32($t48 & 65535)))) * (6.103515625E-5);
$t49 = F694::run($l12, $l13, (\is_int($v64 = $l21 + 6) ? $v64 : namespace\__add64($l21, 6)));
$l27 = ((float)namespace\__s32((namespace\__s16_32($t49 & 65535)))) * (6.103515625E-5);
B130:
$l9 = 1;
if (((((F2088::run($l0, $l18, $l2 + ($l4 * (($l6 * $l23) + ($l5 * $l22))), $l3 - ($l4 * (($l8 * $l23) + ($l7 * $l22))), $l4, ($l6 * $l25) + ($l5 * $l28), ($l6 * $l27) + ($l5 * $l26), ($l8 * $l25) + ($l7 * $l28), ($l8 * $l27) + ($l7 * $l26), $l17, $l10)) & 1) === 0))) { goto B77; }
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
$l9 = ($l1 & 32) >> (5 & 31);
continue 1;
}
B79:
if (((($l15 & 65535) > 8192))) { goto B29; }
$l29 = $l15 & 65535;
$l30 = $l29 << (1 & 63);
$l31 = (\is_int($v64 = $l30 + 12) ? $v64 : namespace\__add64($l30, 12));
if (((($l13 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B29; }
$l32 = (\is_int($v64 = $l30 + 10) ? $v64 : namespace\__add64($l30, 10));
$l21 = 0;
$l14 = -2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2));
if ((($l30 === $l20))) { goto B199; }
$l0 = (namespace\f695($l12, $l13, (\is_int($v64 = $l14 + 12) ? $v64 : namespace\__add64($l14, 12))));
if (((($l0 & 65535) > 8191))) { goto B29; }
$l33 = $l0 & 65535;
$l0 = (int)((($l33 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)));
$l14 = $l20;
$l21 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
if (($l0)) { goto B29; }
continue 1;
}
B199:
$l1 = 0;
$t58 = namespace\f695($l12, $l13, $l32);
$l20 = namespace\__add64($l31, ($t58 & 65535));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B28; }
$l0 = 0;
$l14 = 0;
if ((($l21 === 0))) { goto B225; }
namespace\f78($l11, 0, 0, 0, 24, $l21, 0, 1661531695);
$l0 = (namespace\__loadI32($l11));
$l14 = (namespace\__loadI64($l11 + 16));
B225:
namespace\__store24($l11 + 24, $l14, 0, $l0);
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l33 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B241; }
$l16 = (namespace\__loadI32($l11 + 24));
$l30 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 !== 2))) { goto B250; }
$l0 = $l16;
goto B247;
B250:
$l0 = (int)(($l30 === 0));
$l17 = ($l0) ? 16 : 32;
$l18 = ($l0) ? 2 : 4;
$l32 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
$l1 = 0;
$l14 = $l21;
$l0 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l14 === 0))) === 0))) { goto B265; }
$l30 = $l32;
continue 2;
B265:
$l9 = (namespace\__loadI328U((($l0 + 16) & 0xFFFFFFFF)));
if (((($l9 & $l18) === 0))) { goto B274; }
if (((($l20 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B273; }
$l1 = 0;
if ((((namespace\__loadI64($l11 + 40)) === 0))) { goto B28; }
namespace\f85($l16);
goto B28;
B274:
if (($l9 & $l17)) { goto B271; }
$l31 = (\is_int($v64 = $l20 + 2) ? $v64 : namespace\__add64($l20, 2));
if (((($l31 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B272; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B293; }
$l1 = 0;
if ((((namespace\__loadI64($l11 + 40)) === 0))) { goto B28; }
namespace\f85($l16);
goto B28;
B293:
$t77 = F694::run($l12, $l13, $l20);
$l1 = ($l1 + (namespace\__s16_32($t77 & 65535))) & 0xFFFFFFFF;
$l20 = $l31;
goto B271;
B273:
$l15 = (namespace\__loadI328U((($l12 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l1 = ((($l9 & $l17) ? $l15 : ((0 - $l15) & 0xFFFFFFFF)) + $l1) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
goto B271;
B272:
namespace\f45(830765847, 763);
namespace\__trap();
B271:
if ((((($l1 + 4294934528) & 0xFFFFFFFF) > 4294901759))) { goto B317; }
$l1 = 0;
if ((((namespace\__loadI64($l11 + 40)) === 0))) { goto B28; }
namespace\f85($l16);
goto B28;
B317:
$l22 = (float)($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1);
if ((($l30 !== 0))) { goto B329; }
namespace\__storeF64($l0, $l22);
goto B328;
B329:
namespace\__storeF64((($l0 + 8) & 0xFFFFFFFF), $l22);
B328:
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
break;
}
B247:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === 0))) { goto B344; }
$l1 = ($l0 + 8) & 0xFFFFFFFF;
$l22 = (namespace\__loadF64($l0));
$l23 = (namespace\__loadF64($l1));
namespace\__storeF64($l1, $l3 - ($l4 * (($l7 * $l22) + ($l8 * $l23))));
namespace\__storeF64($l0, $l2 + ($l4 * (($l5 * $l22) + ($l6 * $l23))));
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
B344:
$l14 = 0;
$l32 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l32 === $l29))) { goto B366; }
$l21 = (namespace\f695($l12, $l13, namespace\__add64(($l32 << (1 & 63)), 10))) & 65535;
if ((!(($l21 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B369; }
$l34 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
if ((!(($l34 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B365; }
B369:
namespace\f48(830765847, 885);
namespace\__trap();
B366:
$l1 = 1;
if ((((namespace\__loadI64($l11 + 40)) === 0))) { goto B28; }
namespace\f85($l16);
goto B28;
B365:
$l31 = (\is_int($v64 = $l34 - $l14) ? $v64 : namespace\__sub64($l34, $l14));
if ((($l31 === 0))) { goto B388; }
$l1 = ($l16 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l2 = (namespace\__loadF64($l1 + 8));
$l22 = (namespace\__loadF64($l1));
$l14 = 1;
if (((namespace\__loadI328U($l1 + 16)) & 1)) { goto B399; }
$l20 = (\is_int($v64 = $l31 + -1) ? $v64 : namespace\__add64($l31, -1));
$l0 = ($l1 + (namespace\__mul32((($l20 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l4 = (namespace\__loadF64($l0 + 8));
$l8 = (namespace\__loadF64($l0));
$l14 = 0;
if (((((namespace\__loadI328U($l0 + 16)) & 1) === 0))) { goto B410; }
$l22 = $l8;
$l2 = $l4;
goto B398;
B410:
$l2 = ($l2 + $l4) * (0.5);
$l22 = ($l22 + $l8) * (0.5);
B399:
$l20 = $l31;
B398:
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
$l0 = (namespace\f74($l10, 56, 3057805571));
namespace\__storeF64($l0 + 16, $l2);
namespace\__storeF64($l0 + 8, $l22);
namespace\__storeI328($l0, 0);
$l5 = $l22;
$l3 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l14 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B435; }
$l21 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l0 = ($l1 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l4 = (namespace\__loadF64($l0 + 8));
$l8 = (namespace\__loadF64($l0));
if (((((namespace\__loadI328U($l0 + 16)) & 1) === 0))) { goto B444; }
$l0 = (namespace\f74($l10, 56, 3057805571));
namespace\__storeF64($l0 + 16, $l4);
namespace\__storeF64($l0 + 8, $l8);
namespace\__storeI328($l0, 1);
$l5 = $l8;
$l3 = $l4;
$l14 = $l21;
continue 1;
B444:
$l7 = $l22;
$l6 = $l2;
$l30 = $l20;
if ((($l21 === $l20))) { goto B433; }
if (((($l21 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B463; }
namespace\f48(1528902785, 110);
namespace\__trap();
B463:
$l0 = ($l1 + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l0 + 16)) & 1) === 0))) { goto B434; }
$l30 = (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2));
$l6 = (namespace\__loadF64($l0 + 8));
$l7 = (namespace\__loadF64($l0));
goto B433;
B435:
namespace\__storeI328((namespace\f74($l10, 56, 3057805571)), 3);
$l14 = $l34;
continue 2;
B434:
$t115 = namespace\__loadF64($l0 + 8);
$l6 = ($l4 + $t115) * (0.5);
$t116 = namespace\__loadF64($l0);
$l7 = ($l8 + $t116) * (0.5);
$l30 = $l21;
B433:
$l0 = (namespace\f74($l10, 56, 3057805571));
namespace\__storeF64($l0 + 48, $l6);
namespace\__storeF64($l0 + 40, $l7);
namespace\__storeI328($l0, 2);
namespace\__storeF64($l0 + 32, $l6 + (($l4 - $l6) * (0.6666666666666666)));
namespace\__storeF64($l0 + 24, $l7 + (($l8 - $l7) * (0.6666666666666666)));
namespace\__storeF64($l0 + 16, $l3 + (($l4 - $l3) * (0.6666666666666666)));
namespace\__storeF64($l0 + 8, $l5 + (($l8 - $l5) * (0.6666666666666666)));
$l5 = $l7;
$l3 = $l6;
$l14 = $l30;
continue 1;
}
B388:
break;
}
namespace\f48(1528902785, 6);
namespace\__trap();
B241:
if (((($l20 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B511; }
$l1 = 0;
if ((((namespace\__loadI64($l11 + 40)) === 0))) { goto B28; }
namespace\f85((namespace\__loadI6432U($l11 + 24)));
goto B28;
B511:
$l1 = (namespace\__loadI328S((($l12 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) > namespace\__s32(4294967295)))) { goto B522; }
$l1 = 0;
if ((((namespace\__loadI64($l11 + 40)) === 0))) { goto B28; }
namespace\f85((namespace\__loadI6432U($l11 + 24)));
goto B28;
B522:
$l14 = 1;
$l30 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
if (($l1 & 8)) { goto B538; }
$l20 = $l30;
goto B537;
B538:
if (((($l30 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B544; }
$l1 = 0;
if ((((namespace\__loadI64($l11 + 40)) === 0))) { goto B28; }
namespace\f85((namespace\__loadI6432U($l11 + 24)));
goto B28;
B544:
$l20 = (\is_int($v64 = $l20 + 2) ? $v64 : namespace\__add64($l20, 2));
$t132 = namespace\__loadI648U((($l12 + (($l30 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l14 = (\is_int($v64 = $t132 + 1) ? $v64 : namespace\__add64($t132, 1));
B537:
if ((!namespace\__ltu64(((\is_int($v64 = $l21 - $l33) ? $v64 : namespace\__sub64($l21, $l33))), $l14))) { goto B559; }
$l1 = 0;
if ((((namespace\__loadI64($l11 + 40)) === 0))) { goto B28; }
namespace\f85((namespace\__loadI6432U($l11 + 24)));
goto B28;
B559:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B570; }
$l0 = (namespace\f74(($l11 + 24) & 0xFFFFFFFF, 24, 1661531695));
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, 0);
namespace\__storeI328($l0 + 16, $l1);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
continue 1;
}
B570:
$l33 = (namespace\__loadI64($l11 + 32));
continue 1;
}
B78:
namespace\f45(830765847, 155);
namespace\__trap();
B77:
$l1 = $l9 ^ 1;
goto B28;
B29:
$l1 = 0;
B28:
$__bloodpdfEngineG0 = ($l11 + 48) & 0xFFFFFFFF;
return $l1;
}
}
