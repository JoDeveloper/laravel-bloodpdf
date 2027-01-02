<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F708 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l3 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l2 + 16));
$t1 = namespace\__loadI64($l2 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t1;
if ((($l6 !== 0))) { goto B63; }
namespace\f73($l3, 0, 0, 0, 24, 1, 0, 2426699135);
namespace\__storeI64($l3 + 344, 0);
namespace\__storeI32($l3 + 340, 0);
namespace\__storeI64($l3 + 352, (namespace\__loadI64($l3 + 16)));
namespace\__storeI6432($l3 + 336, (namespace\__loadI64($l3)));
$l4 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l3 + 280, $l4);
namespace\__storeI64($l3 + 264, (namespace\__loadI64($l1)));
namespace\__storeI64($l3 + 272, (namespace\__loadI64($l1 + 8)));
if ((($l4 > 0))) { goto B86; }
if ((($l4 !== -5764607523034234880))) { goto B85; }
B86:
namespace\f115(($l3 + 264) & 0xFFFFFFFF);
B85:
$l2 = (namespace\f69(($l3 + 336) & 0xFFFFFFFF, 24, 2426699135));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l3 + 280)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l3 + 272)));
namespace\__storeI64($l2, (namespace\__loadI64($l3 + 264)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 336)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 344)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 352)));
goto B62;
B63:
$l7 = (namespace\__loadI64($l1 + 16));
$t18 = namespace\__loadI64($l1 + 8);
$l8 = (($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t18;
$t19 = namespace\__loadI32($l2);
$l9 = (namespace\__loadI328S((($l5) ? $l2 : $t19)));
$l4 = (F2786::run($l1, 0, $l8, $l2, (int)(($l6 === 1)), $l9));
if ((($l4 !== $l8))) { goto B110; }
namespace\f73(($l3 + 24) & 0xFFFFFFFF, 0, 0, 0, 24, 1, 0, 2426699135);
namespace\__storeI64($l3 + 320, 0);
namespace\__storeI32($l3 + 316, 0);
namespace\__storeI64($l3 + 328, (namespace\__loadI64($l3 + 40)));
namespace\__storeI6432($l3 + 312, (namespace\__loadI64($l3 + 24)));
$l4 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l3 + 256, $l4);
namespace\__storeI64($l3 + 240, (namespace\__loadI64($l1)));
namespace\__storeI64($l3 + 248, (namespace\__loadI64($l1 + 8)));
if ((($l4 > 0))) { goto B137; }
if ((($l4 !== -5764607523034234880))) { goto B136; }
B137:
namespace\f115(($l3 + 240) & 0xFFFFFFFF);
B136:
$l2 = (namespace\f69(($l3 + 312) & 0xFFFFFFFF, 24, 2426699135));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l3 + 256)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l3 + 248)));
namespace\__storeI64($l2, (namespace\__loadI64($l3 + 240)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 312)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 320)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 328)));
goto B62;
B110:
if ((($l6 !== 1))) { goto B167; }
if (((($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) < namespace\__s32(0)))) { goto B170; }
$t39 = namespace\__loadI32($l1);
$l10 = (($l7 < -6917529027641081856)) ? $l1 : $t39;
$l11 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l7 = (\is_int($v64 = $l8 - $l11) ? $v64 : namespace\__sub64($l8, $l11));
if (((($l7 ^ \PHP_INT_MIN) < (256 ^ \PHP_INT_MIN)))) { goto B177; }
if (((($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B162; }
$t42 = F2469::run(($l10 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l7, $l9);
$l7 = (\is_int($v64 = $t42 + 2) ? $v64 : namespace\__add64($t42, 2));
if (((((int)(($l7 === 0))) === 0))) { goto B176; }
$l7 = 0;
$l2 = 0;
goto B175;
B177:
$l7 = (((31 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? 8 : 4;
B176:
namespace\f73(($l3 + 144) & 0xFFFFFFFF, 0, 0, 0, 24, $l7, 0, 1562390989);
$l2 = (namespace\__loadI32($l3 + 144));
$l7 = (namespace\__loadI64($l3 + 160));
B175:
namespace\__store24($l3 + 360, $l7, 0, $l2);
if (((($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B166; }
F710::run(($l3 + 120) & 0xFFFFFFFF, $l10, $l4, 1562390989);
$l4 = (namespace\__loadI64($l3 + 120));
$l7 = (namespace\__loadI64($l3 + 128));
$l6 = (namespace\__loadI64($l3 + 136));
$l2 = (namespace\f69(($l3 + 360) & 0xFFFFFFFF, 24, 1562390989));
namespace\__storeI64($l2 + 16, $l6);
namespace\__storeI64($l2 + 8, $l7);
namespace\__storeI64($l2, $l4);
if ((((63 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B218; }
$l7 = $l11;
goto B161;
B218:
$l12 = (\is_int($v64 = $l8 + -64) ? $v64 : namespace\__add64($l8, -64));
$l5 = $l9 & 255;
$l7 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B161; }
$l2 = ($l10 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = (namespace\__loadI328U((($l2 + 48) & 0xFFFFFFFF)));
$l14 = (namespace\__loadI328U((($l2 + 49) & 0xFFFFFFFF)));
$l15 = (namespace\__loadI328U((($l2 + 50) & 0xFFFFFFFF)));
$l16 = (namespace\__loadI328U((($l2 + 51) & 0xFFFFFFFF)));
$l17 = (namespace\__loadI328U((($l2 + 52) & 0xFFFFFFFF)));
$l18 = (namespace\__loadI328U((($l2 + 53) & 0xFFFFFFFF)));
$l19 = (namespace\__loadI328U((($l2 + 54) & 0xFFFFFFFF)));
$l20 = (namespace\__loadI328U((($l2 + 55) & 0xFFFFFFFF)));
$l21 = (namespace\__loadI328U((($l2 + 56) & 0xFFFFFFFF)));
$l22 = (namespace\__loadI328U((($l2 + 57) & 0xFFFFFFFF)));
$l23 = (namespace\__loadI328U((($l2 + 58) & 0xFFFFFFFF)));
$l24 = (namespace\__loadI328U((($l2 + 59) & 0xFFFFFFFF)));
$l25 = (namespace\__loadI328U((($l2 + 60) & 0xFFFFFFFF)));
$l26 = (namespace\__loadI328U((($l2 + 61) & 0xFFFFFFFF)));
$l27 = (namespace\__loadI328U((($l2 + 62) & 0xFFFFFFFF)));
$l28 = (namespace\__loadI328U((($l2 + 63) & 0xFFFFFFFF)));
$l29 = (namespace\__loadI328U((($l2 + 35) & 0xFFFFFFFF)));
$l30 = (namespace\__loadI328U((($l2 + 34) & 0xFFFFFFFF)));
$l31 = (namespace\__loadI328U((($l2 + 33) & 0xFFFFFFFF)));
$l32 = (namespace\__loadI328U((($l2 + 32) & 0xFFFFFFFF)));
$l33 = (namespace\__loadI328U((($l2 + 36) & 0xFFFFFFFF)));
$l34 = (namespace\__loadI328U((($l2 + 37) & 0xFFFFFFFF)));
$l35 = (namespace\__loadI328U((($l2 + 38) & 0xFFFFFFFF)));
$l36 = (namespace\__loadI328U((($l2 + 39) & 0xFFFFFFFF)));
$l37 = (namespace\__loadI328U((($l2 + 40) & 0xFFFFFFFF)));
$l38 = (namespace\__loadI328U((($l2 + 41) & 0xFFFFFFFF)));
$l39 = (namespace\__loadI328U((($l2 + 42) & 0xFFFFFFFF)));
$l40 = (namespace\__loadI328U((($l2 + 43) & 0xFFFFFFFF)));
$l41 = (namespace\__loadI328U((($l2 + 44) & 0xFFFFFFFF)));
$l42 = (namespace\__loadI328U((($l2 + 45) & 0xFFFFFFFF)));
$l43 = (namespace\__loadI328U((($l2 + 46) & 0xFFFFFFFF)));
$l44 = (namespace\__loadI328U((($l2 + 47) & 0xFFFFFFFF)));
$l45 = (namespace\__loadI328U($l2 + 16));
$l46 = (namespace\__loadI328U($l2 + 17));
$l47 = (namespace\__loadI328U($l2 + 18));
$l48 = (namespace\__loadI328U($l2 + 19));
$l49 = (namespace\__loadI328U($l2 + 20));
$l50 = (namespace\__loadI328U($l2 + 21));
$l51 = (namespace\__loadI328U($l2 + 22));
$l52 = (namespace\__loadI328U($l2 + 23));
$l53 = (namespace\__loadI328U($l2 + 24));
$l54 = (namespace\__loadI328U($l2 + 25));
$l55 = (namespace\__loadI328U($l2 + 26));
$l56 = (namespace\__loadI328U($l2 + 27));
$l57 = (namespace\__loadI328U($l2 + 28));
$l58 = (namespace\__loadI328U($l2 + 29));
$l59 = (namespace\__loadI328U($l2 + 30));
$l60 = (namespace\__loadI328U($l2 + 31));
$t101 = namespace\__loadI328U($l2);
$t102 = namespace\__loadI328U($l2 + 1);
$t103 = namespace\__loadI328U($l2 + 2);
$t104 = namespace\__loadI328U($l2 + 3);
$t105 = namespace\__loadI328U($l2 + 4);
$t106 = namespace\__loadI328U($l2 + 5);
$t107 = namespace\__loadI328U($l2 + 6);
$t108 = namespace\__loadI328U($l2 + 7);
$t109 = namespace\__loadI328U($l2 + 8);
$t110 = namespace\__loadI328U($l2 + 9);
$t111 = namespace\__loadI328U($l2 + 10);
$t112 = namespace\__loadI328U($l2 + 11);
$t113 = namespace\__loadI328U($l2 + 12);
$t114 = namespace\__loadI328U($l2 + 13);
$t115 = namespace\__loadI328U($l2 + 14);
$t116 = namespace\__loadI328U($l2 + 15);
$l2 = (namespace\f584((0 - ((int)(($t101 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($t102 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($t103 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($t104 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($t105 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($t106 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($t107 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($t108 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($t109 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($t110 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($t111 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($t112 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($t113 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($t114 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($t115 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($t116 === $l5)))) & 0xFFFFFFFF));
$l45 = (namespace\f584((0 - ((int)(($l45 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l46 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l47 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l48 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l49 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l50 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l51 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l52 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l53 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l54 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l55 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l56 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l57 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l58 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l59 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l60 === $l5)))) & 0xFFFFFFFF));
$t119 = namespace\f584((0 - ((int)(($l32 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l33 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l34 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l35 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l36 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l37 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l38 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l39 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l40 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l41 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l42 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l43 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l44 === $l5)))) & 0xFFFFFFFF);
$t120 = namespace\f584((0 - ((int)(($l13 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l14 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l15 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === $l5)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === $l5)))) & 0xFFFFFFFF);
$l4 = ((($t119 | (($t120 << (16 & 31)) & 0xFFFFFFFF))) << (32 & 63)) | (($l2 | (($l45 << (16 & 31)) & 0xFFFFFFFF)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B351; }
$l6 = namespace\__add64((namespace\__ctz64($l4)), $l11);
if (((($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B165; }
if (((($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B165; }
F710::run(($l3 + 96) & 0xFFFFFFFF, ($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l6 - $l7) ? $v64 : namespace\__sub64($l6, $l7)), 1562390989);
$l7 = (namespace\__loadI64($l3 + 96));
$l61 = (namespace\__loadI64($l3 + 104));
$l62 = (namespace\__loadI64($l3 + 112));
$l2 = (namespace\f69(($l3 + 360) & 0xFFFFFFFF, 24, 1562390989));
namespace\__storeI64($l2 + 16, $l62);
namespace\__storeI64($l2 + 8, $l61);
namespace\__storeI64($l2, $l7);
$l7 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l4 = ((\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1))) & $l4;
continue 1;
}
B351:
$l11 = (\is_int($v64 = $l11 + 64) ? $v64 : namespace\__add64($l11, 64));
continue 1;
}
B170:
F49::run(781195494);
namespace\__trap();
B167:
$l5 = (namespace\__loadI32($l1));
namespace\f73(($l3 + 216) & 0xFFFFFFFF, 0, 0, 0, 24, (((31 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? 8 : 4, 0, 2426699135);
namespace\__storeI64($l3 + 296, 0);
namespace\__storeI32($l3 + 292, 0);
namespace\__storeI64($l3 + 304, (namespace\__loadI64($l3 + 232)));
namespace\__storeI6432($l3 + 288, (namespace\__loadI64($l3 + 216)));
if (((($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B164; }
$l10 = (($l7 < -6917529027641081856)) ? $l1 : $l5;
F710::run(($l3 + 192) & 0xFFFFFFFF, $l10, $l4, 2426699135);
$l7 = (namespace\__loadI64($l3 + 192));
$l61 = (namespace\__loadI64($l3 + 200));
$l62 = (namespace\__loadI64($l3 + 208));
$l5 = (namespace\f69(($l3 + 288) & 0xFFFFFFFF, 24, 2426699135));
namespace\__storeI64($l5 + 16, $l62);
namespace\__storeI64($l5 + 8, $l61);
namespace\__storeI64($l5, $l7);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = (\is_int($v64 = $l4 + $l6) ? $v64 : namespace\__add64($l4, $l6));
$l4 = (F2786::run($l1, $l7, $l8, $l2, 0, $l9));
if (((($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B163; }
if (((($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B163; }
F710::run(($l3 + 168) & 0xFFFFFFFF, ($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l4 - $l7) ? $v64 : namespace\__sub64($l4, $l7)), 2426699135);
$l7 = (namespace\__loadI64($l3 + 168));
$l61 = (namespace\__loadI64($l3 + 176));
$l62 = (namespace\__loadI64($l3 + 184));
$l5 = (namespace\f69(($l3 + 288) & 0xFFFFFFFF, 24, 2426699135));
namespace\__storeI64($l5 + 16, $l62);
namespace\__storeI64($l5 + 8, $l61);
namespace\__storeI64($l5, $l7);
if ((($l4 !== $l8))) { continue 1; }
break;
}
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 304)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 296)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 288)));
goto B62;
B166:
namespace\f48(781195494, 39);
namespace\__trap();
B165:
namespace\f48(781195494, 103);
namespace\__trap();
B164:
namespace\f48(1213349567, 78);
namespace\__trap();
B163:
namespace\f48(1213349567, 101);
namespace\__trap();
B162:
namespace\f48(781195494, 20);
namespace\__trap();
B161:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B457; }
$l4 = (F2787::run($l1, $l11, $l8, $l9));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B457; }
if (((($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B61; }
F710::run(($l3 + 48) & 0xFFFFFFFF, ($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l4 - $l7) ? $v64 : namespace\__sub64($l4, $l7)), 1562390989);
$l7 = (namespace\__loadI64($l3 + 48));
$l6 = (namespace\__loadI64($l3 + 56));
$l61 = (namespace\__loadI64($l3 + 64));
$l2 = (namespace\f69(($l3 + 360) & 0xFFFFFFFF, 24, 1562390989));
namespace\__storeI64($l2 + 16, $l61);
namespace\__storeI64($l2 + 8, $l6);
namespace\__storeI64($l2, $l7);
$l11 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l7 = $l11;
continue 1;
}
B457:
if ((!(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B485; }
namespace\f48(781195494, 173);
namespace\__trap();
B485:
F710::run(($l3 + 72) & 0xFFFFFFFF, ($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l8 - $l7) ? $v64 : namespace\__sub64($l8, $l7)), 1562390989);
$l4 = (namespace\__loadI64($l3 + 72));
$l7 = (namespace\__loadI64($l3 + 80));
$l6 = (namespace\__loadI64($l3 + 88));
$l2 = (namespace\f69(($l3 + 360) & 0xFFFFFFFF, 24, 1562390989));
namespace\__storeI64($l2 + 16, $l6);
namespace\__storeI64($l2 + 8, $l7);
namespace\__storeI64($l2, $l4);
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 360)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 368)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 376)));
B62:
$__bloodpdfEngineG0 = ($l3 + 384) & 0xFFFFFFFF;
return;
B61:
namespace\f48(781195494, 153);
namespace\__trap();
}
}
