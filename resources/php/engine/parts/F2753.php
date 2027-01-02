<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2753 {
public static function run($l0, $l1, $l2, $l3) {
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
$l4 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l3 + 16));
$t1 = namespace\__loadI64($l3 + 8);
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1;
if (((($l6 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B38; }
$l7 = (namespace\__loadI64($l1 + 16));
$t4 = namespace\__loadI64($l1 + 8);
$l8 = (($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t4;
if ((($l8 !== 0))) { goto B46; }
$l9 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 112, $l9);
namespace\__storeI64($l4 + 104, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 96, (namespace\__loadI64($l1)));
if ((($l9 > 0))) { goto B61; }
if ((($l9 !== -5764607523034234880))) { goto B60; }
B61:
namespace\f115(($l4 + 96) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l4 + 112));
B60:
$l10 = (namespace\__loadI64($l4 + 104));
$l1 = (namespace\__loadI32($l4 + 100));
$l11 = (namespace\__loadI32($l4 + 96));
goto B45;
B46:
$l12 = (namespace\__loadI32($l3));
$t16 = namespace\__loadI32($l1);
$l13 = (($l7 < -6917529027641081856)) ? $l1 : $t16;
$l14 = (F2705::run($l13, $l8, 0, $l8, $l2));
if ((($l14 !== $l8))) { goto B81; }
$l9 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 88, $l9);
namespace\__storeI64($l4 + 80, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 72, (namespace\__loadI64($l1)));
if ((($l9 > 0))) { goto B96; }
if ((($l9 !== -5764607523034234880))) { goto B95; }
B96:
namespace\f115(($l4 + 72) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l4 + 88));
B95:
$l10 = (namespace\__loadI64($l4 + 80));
$l1 = (namespace\__loadI32($l4 + 76));
$l11 = (namespace\__loadI32($l4 + 72));
goto B45;
B81:
if ((!(($l14 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B37; }
$l15 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l7 = (F2469::run(($l13 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l8 - $l15) ? $v64 : namespace\__sub64($l8, $l15)), $l2));
namespace\f20(($l4 + 48) & 0xFFFFFFFF, (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1)), 0, (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1)), 0);
if (((((int)(((namespace\__loadI64($l4 + 56)) === 0))) === 0))) { goto B36; }
$t32 = namespace\__loadI64($l4 + 48);
$l10 = (\is_int($v64 = $l8 + $t32) ? $v64 : namespace\__add64($l8, $t32));
if (((($l10 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B35; }
$l12 = (($l5 < -6917529027641081856)) ? $l3 : $l12;
if ((((23 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B128; }
namespace\__zero24($l4 + 136);
F2758::run(($l4 + 136) & 0xFFFFFFFF, 0, $l13, $l8, 0, $l14);
F2758::run(($l4 + 136) & 0xFFFFFFFF, $l14, $l12, $l6, 0, $l6);
$l7 = (\is_int($v64 = $l14 + $l6) ? $v64 : namespace\__add64($l14, $l6));
$l5 = namespace\__add64(($l14 ^ -1), $l8);
$l1 = ((((($l14 & 0xFFFFFFFF)) + $l13) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l11 = $l2 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B140; }
$l3 = (namespace\__loadI328U($l1));
if ((($l3 !== $l11))) { goto B146; }
F2758::run(($l4 + 136) & 0xFFFFFFFF, $l7, $l12, $l6, 0, $l6);
$l14 = $l6;
goto B145;
B146:
if ((((23 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B34; }
namespace\__storeI328((((($l4 + 136) & 0xFFFFFFFF) + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l3);
$l14 = 1;
B145:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l14 + $l7) ? $v64 : namespace\__add64($l14, $l7));
continue 1;
}
B140:
F710::run($l4, ($l4 + 136) & 0xFFFFFFFF, $l10, 2797943111);
$l9 = (namespace\__loadI64($l4 + 16));
$l10 = (namespace\__loadI64($l4 + 8));
$l1 = (namespace\__loadI32($l4 + 4));
$l11 = (namespace\__loadI32($l4));
goto B45;
B128:
namespace\f73(($l4 + 24) & 0xFFFFFFFF, 0, 0, 0, 0, $l10, 1, 2797943111);
namespace\__storeI64($l4 + 128, $l10);
$l11 = (namespace\__loadI32($l4 + 24));
namespace\__storeI32($l4 + 120, $l11);
$l9 = (namespace\__loadI64($l4 + 40));
F2714::run($l11, $l10, 0, $l13, $l8, 0, $l14);
F2714::run($l11, $l10, $l14, $l12, $l6, 0, $l6);
$l5 = (\is_int($v64 = $l14 + $l6) ? $v64 : namespace\__add64($l14, $l6));
if ((namespace\__ltu64((namespace\__shru64((namespace\__add64($l8, ($l14 ^ -1))), 4)), $l7))) { goto B188; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = (F2705::run($l13, $l8, $l15, $l8, $l2));
if ((($l7 === $l15))) { goto B193; }
$l14 = (\is_int($v64 = $l7 - $l15) ? $v64 : namespace\__sub64($l7, $l15));
F2714::run($l11, $l10, $l5, $l13, $l8, $l15, $l14);
$l5 = (\is_int($v64 = $l14 + $l5) ? $v64 : namespace\__add64($l14, $l5));
B193:
if ((($l7 === $l8))) { goto B187; }
F2714::run($l11, $l10, $l5, $l12, $l6, 0, $l6);
$l15 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l5 = (\is_int($v64 = $l5 + $l6) ? $v64 : namespace\__add64($l5, $l6));
continue 1;
}
B188:
$l1 = $l2 & 255;
$l14 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((namespace\__ltu64(63, ((\is_int($v64 = $l8 - $l15) ? $v64 : namespace\__sub64($l8, $l15)))))) { goto B215; }
$l2 = $l2 & 255;
goto B212;
B215:
$l3 = ($l13 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = (namespace\__loadI328U($l3 + 16));
$l17 = (namespace\__loadI328U($l3 + 17));
$l18 = (namespace\__loadI328U($l3 + 18));
$l19 = (namespace\__loadI328U($l3 + 19));
$l20 = (namespace\__loadI328U($l3 + 20));
$l21 = (namespace\__loadI328U($l3 + 21));
$l22 = (namespace\__loadI328U($l3 + 22));
$l23 = (namespace\__loadI328U($l3 + 23));
$l24 = (namespace\__loadI328U($l3 + 24));
$l25 = (namespace\__loadI328U($l3 + 25));
$l26 = (namespace\__loadI328U($l3 + 26));
$l27 = (namespace\__loadI328U($l3 + 27));
$l28 = (namespace\__loadI328U($l3 + 28));
$l29 = (namespace\__loadI328U($l3 + 29));
$l30 = (namespace\__loadI328U($l3 + 30));
$l31 = (namespace\__loadI328U($l3 + 31));
$t66 = namespace\__loadI328U($l3);
$t67 = namespace\__loadI328U($l3 + 1);
$t68 = namespace\__loadI328U($l3 + 2);
$t69 = namespace\__loadI328U($l3 + 3);
$t70 = namespace\__loadI328U($l3 + 4);
$t71 = namespace\__loadI328U($l3 + 5);
$t72 = namespace\__loadI328U($l3 + 6);
$t73 = namespace\__loadI328U($l3 + 7);
$t74 = namespace\__loadI328U($l3 + 8);
$t75 = namespace\__loadI328U($l3 + 9);
$t76 = namespace\__loadI328U($l3 + 10);
$t77 = namespace\__loadI328U($l3 + 11);
$t78 = namespace\__loadI328U($l3 + 12);
$t79 = namespace\__loadI328U($l3 + 13);
$t80 = namespace\__loadI328U($l3 + 14);
$t81 = namespace\__loadI328U($l3 + 15);
$l32 = (namespace\f584((0 - ((int)(($t66 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t67 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t68 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t69 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t70 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t71 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t72 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t73 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t74 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t75 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t76 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t77 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t78 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t79 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t80 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t81 === $l1)))) & 0xFFFFFFFF));
$l16 = (namespace\f584((0 - ((int)(($l16 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === $l1)))) & 0xFFFFFFFF));
$l17 = (namespace\__loadI328U((($l3 + 63) & 0xFFFFFFFF)));
$l18 = (namespace\__loadI328U((($l3 + 62) & 0xFFFFFFFF)));
$l19 = (namespace\__loadI328U((($l3 + 61) & 0xFFFFFFFF)));
$l20 = (namespace\__loadI328U((($l3 + 60) & 0xFFFFFFFF)));
$l21 = (namespace\__loadI328U((($l3 + 59) & 0xFFFFFFFF)));
$l22 = (namespace\__loadI328U((($l3 + 58) & 0xFFFFFFFF)));
$l23 = (namespace\__loadI328U((($l3 + 57) & 0xFFFFFFFF)));
$l24 = (namespace\__loadI328U((($l3 + 56) & 0xFFFFFFFF)));
$l25 = (namespace\__loadI328U((($l3 + 55) & 0xFFFFFFFF)));
$l26 = (namespace\__loadI328U((($l3 + 54) & 0xFFFFFFFF)));
$l27 = (namespace\__loadI328U((($l3 + 53) & 0xFFFFFFFF)));
$l28 = (namespace\__loadI328U((($l3 + 52) & 0xFFFFFFFF)));
$l29 = (namespace\__loadI328U((($l3 + 51) & 0xFFFFFFFF)));
$l30 = (namespace\__loadI328U((($l3 + 50) & 0xFFFFFFFF)));
$l31 = (namespace\__loadI328U((($l3 + 49) & 0xFFFFFFFF)));
$l33 = (namespace\__loadI328U((($l3 + 48) & 0xFFFFFFFF)));
$t100 = namespace\__loadI328U((($l3 + 32) & 0xFFFFFFFF));
$t101 = namespace\__loadI328U((($l3 + 33) & 0xFFFFFFFF));
$t102 = namespace\__loadI328U((($l3 + 34) & 0xFFFFFFFF));
$t103 = namespace\__loadI328U((($l3 + 35) & 0xFFFFFFFF));
$t104 = namespace\__loadI328U((($l3 + 36) & 0xFFFFFFFF));
$t105 = namespace\__loadI328U((($l3 + 37) & 0xFFFFFFFF));
$t106 = namespace\__loadI328U((($l3 + 38) & 0xFFFFFFFF));
$t107 = namespace\__loadI328U((($l3 + 39) & 0xFFFFFFFF));
$t108 = namespace\__loadI328U((($l3 + 40) & 0xFFFFFFFF));
$t109 = namespace\__loadI328U((($l3 + 41) & 0xFFFFFFFF));
$t110 = namespace\__loadI328U((($l3 + 42) & 0xFFFFFFFF));
$t111 = namespace\__loadI328U((($l3 + 43) & 0xFFFFFFFF));
$t112 = namespace\__loadI328U((($l3 + 44) & 0xFFFFFFFF));
$t113 = namespace\__loadI328U((($l3 + 45) & 0xFFFFFFFF));
$t114 = namespace\__loadI328U((($l3 + 46) & 0xFFFFFFFF));
$t115 = namespace\__loadI328U((($l3 + 47) & 0xFFFFFFFF));
$t116 = namespace\f584((0 - ((int)(($t100 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t101 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t102 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t103 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t104 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t105 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t106 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t107 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t108 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t109 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t110 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t111 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t112 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t113 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t114 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($t115 === $l1)))) & 0xFFFFFFFF);
$t117 = namespace\f584((0 - ((int)(($l33 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === $l1)))) & 0xFFFFFFFF);
$l7 = ((($t116 | (($t117 << (16 & 31)) & 0xFFFFFFFF))) << (32 & 63)) | (($l32 | (($l16 << (16 & 31)) & 0xFFFFFFFF)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B325; }
$l34 = namespace\__add64((namespace\__ctz64($l7)), $l15);
if ((($l34 === $l14))) { goto B330; }
$l35 = (\is_int($v64 = $l34 - $l14) ? $v64 : namespace\__sub64($l34, $l14));
F2714::run($l11, $l10, $l5, $l13, $l8, $l14, $l35);
$l5 = (\is_int($v64 = $l35 + $l5) ? $v64 : namespace\__add64($l35, $l5));
B330:
F2759::run(($l4 + 120) & 0xFFFFFFFF, $l5, $l12, $l6, $l6);
$l14 = (\is_int($v64 = $l34 + 1) ? $v64 : namespace\__add64($l34, 1));
$l5 = (\is_int($v64 = $l5 + $l6) ? $v64 : namespace\__add64($l5, $l6));
$l7 = ((\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1))) & $l7;
continue 1;
}
B325:
$l15 = (\is_int($v64 = $l15 + 64) ? $v64 : namespace\__add64($l15, 64));
continue 1;
}
B212:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l34 = ((($l15 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : $l15;
$l1 = ($l13 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = $l15;
if ((($l34 === $l7))) { goto B353; }
$l15 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l3 = (namespace\__loadI328U($l1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
if ((($l3 !== $l2))) { continue 1; }
break;
}
if ((($l7 === $l14))) { goto B367; }
$l7 = (\is_int($v64 = $l7 - $l14) ? $v64 : namespace\__sub64($l7, $l14));
F2714::run($l11, $l10, $l5, $l13, $l8, $l14, $l7);
$l5 = (\is_int($v64 = $l5 + $l7) ? $v64 : namespace\__add64($l5, $l7));
B367:
F2759::run(($l4 + 120) & 0xFFFFFFFF, $l5, $l12, $l6, $l6);
$l5 = (\is_int($v64 = $l5 + $l6) ? $v64 : namespace\__add64($l5, $l6));
$l14 = $l15;
continue 1;
B353:
break;
}
if ((!(($l14 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B187; }
F2714::run($l11, $l10, $l5, $l13, $l8, $l14, (\is_int($v64 = $l8 - $l14) ? $v64 : namespace\__sub64($l8, $l14)));
B187:
$l1 = 0;
B45:
namespace\__storeI32($l0, $l11);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI64($l0 + 8, $l10);
namespace\__storeI64($l0 + 16, $l9);
$__bloodpdfEngineG0 = ($l4 + 160) & 0xFFFFFFFF;
return;
B38:
F49::run(1398971555);
namespace\__trap();
B37:
namespace\f48(1398971555, 48);
namespace\__trap();
B36:
namespace\f45(549893764, 2);
namespace\__trap();
B35:
namespace\f45(549893764, 0);
namespace\__trap();
B34:
namespace\f48(1398971555, 117);
namespace\__trap();
}
}
