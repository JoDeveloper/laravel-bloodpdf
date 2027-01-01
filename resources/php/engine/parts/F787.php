<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F787 {
public static function run($l0, $l1, $l2, $l3) {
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
$l28 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 512) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l6 = $l5;
if ((!(($l6 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B32; }
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l7 + 2368) & 0xFFFFFFFF))) === 0))) { goto B29; }
$l8 = (namespace\__loadI64($l0 + 2648));
$l9 = $l2;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B29; }
$l10 = (namespace\__loadI32($l1 + 92));
$t9 = namespace\__loadI64($l0 + 2624);
$l11 = ((int)(($l10 !== 4294967295))) & ((int)((($l10 ^ \PHP_INT_MIN) < ($t9 ^ \PHP_INT_MIN))));
if ((($l11 !== 1))) { goto B53; }
$l12 = (namespace\__loadI32($l0 + 2616));
$l13 = ($l12 + ((($l10 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = ($l13 + 400) & 0xFFFFFFFF;
$l15 = (namespace\__loadI64($l14));
$l16 = ($l13 + 392) & 0xFFFFFFFF;
$t13 = namespace\__loadI64($l16);
if (((((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t13) === 0))) { goto B53; }
$l15 = (namespace\__loadI64($l14));
namespace\__storeI64($l4 + 304, $l15);
namespace\__storeI64($l4 + 296, (namespace\__loadI64($l16)));
namespace\__storeI64($l4 + 288, (namespace\__loadI64((($l13 + 384) & 0xFFFFFFFF))));
if ((($l15 > 0))) { goto B78; }
if ((($l15 !== -5764607523034234880))) { goto B77; }
B78:
namespace\f73(($l4 + 288) & 0xFFFFFFFF);
B77:
namespace\__storeI64($l4 + 456, (namespace\__loadI64($l4 + 304)));
namespace\__storeI64($l4 + 448, (namespace\__loadI64($l4 + 296)));
namespace\__storeI64($l4 + 440, (namespace\__loadI64($l4 + 288)));
goto B52;
B53:
namespace\__storeI64($l4 + 468, 0);
namespace\__storeI32($l4 + 464, 1098060);
namespace\__storeI64($l4 + 476, 0);
namespace\__storeI32($l4 + 484, 0);
F2388::run($l1, ($l0 + 1896) & 0xFFFFFFFF, ($l4 + 464) & 0xFFFFFFFF, 0);
namespace\f65(($l4 + 96) & 0xFFFFFFFF, ($l4 + 464) & 0xFFFFFFFF);
namespace\__storeI64($l4 + 304, (namespace\__loadI64($l4 + 112)));
namespace\__storeI64($l4 + 296, (namespace\__loadI64($l4 + 104)));
namespace\__storeI64($l4 + 288, (namespace\__loadI64($l4 + 96)));
if ((((namespace\__loadI64($l4 + 480)) < 1))) { goto B106; }
namespace\f64(($l4 + 464) & 0xFFFFFFFF);
B106:
namespace\__storeI64($l4 + 456, (namespace\__loadI64($l4 + 304)));
namespace\__storeI64($l4 + 448, (namespace\__loadI64($l4 + 296)));
namespace\__storeI64($l4 + 440, (namespace\__loadI64($l4 + 288)));
if ((($l11 === 0))) { goto B31; }
$l12 = (namespace\__loadI32($l0 + 2616));
B52:
$l10 = ($l12 + ((($l10 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (namespace\__loadI64((($l10 + 424) & 0xFFFFFFFF)));
namespace\__storeI64($l4 + 280, $l15);
namespace\__storeI64($l4 + 272, (namespace\__loadI64((($l10 + 416) & 0xFFFFFFFF))));
namespace\__storeI64($l4 + 264, (namespace\__loadI64((($l10 + 408) & 0xFFFFFFFF))));
if ((($l15 > 0))) { goto B132; }
if ((($l15 !== -5764607523034234880))) { goto B131; }
B132:
namespace\f73(($l4 + 264) & 0xFFFFFFFF);
B131:
namespace\__storeI64($l4 + 432, (namespace\__loadI64($l4 + 280)));
namespace\__storeI64($l4 + 424, (namespace\__loadI64($l4 + 272)));
namespace\__storeI64($l4 + 416, (namespace\__loadI64($l4 + 264)));
namespace\__storeI64($l4 + 240, (namespace\__loadI64((($l10 + 432) & 0xFFFFFFFF))));
namespace\__storeI64($l4 + 248, (namespace\__loadI64((($l10 + 440) & 0xFFFFFFFF))));
$l15 = (namespace\__loadI64((($l10 + 448) & 0xFFFFFFFF)));
namespace\__storeI64($l4 + 256, $l15);
if ((($l15 > 0))) { goto B153; }
if ((($l15 !== -5764607523034234880))) { goto B30; }
B153:
namespace\f73(($l4 + 240) & 0xFFFFFFFF);
goto B30;
B32:
namespace\f48(1468380421, 6);
namespace\__trap();
B31:
namespace\__storeI64($l4 + 268, 0);
namespace\__storeI32($l4 + 264, 1098060);
namespace\__storeI64($l4 + 276, 0);
namespace\__storeI32($l4 + 284, 0);
namespace\__storeI64($l4 + 244, 0);
namespace\__storeI32($l4 + 240, 1098060);
namespace\__storeI64($l4 + 252, 0);
namespace\__storeI32($l4 + 260, 0);
namespace\__storeI64($l4 + 416, (namespace\__loadI64($l4 + 264)));
namespace\__storeI64($l4 + 424, (namespace\__loadI64($l4 + 272)));
namespace\__storeI64($l4 + 432, (namespace\__loadI64($l4 + 280)));
B30:
$l17 = ($l4 + 144) & 0xFFFFFFFF;
namespace\__storeI64($l4 + 408, (namespace\__loadI64($l4 + 256)));
namespace\__storeI64($l4 + 400, (namespace\__loadI64($l4 + 248)));
namespace\__storeI64($l4 + 392, (namespace\__loadI64($l4 + 240)));
$l18 = ($l2 + 1) & 0xFFFFFFFF;
$l19 = (int)(($l18 === 0));
$l20 = (namespace\__loadI64((($l7 + 2368) & 0xFFFFFFFF)));
$l21 = ((($l4 + 312) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l13 = (namespace\__loadI32($l0 + 2640));
$l22 = (($l5 * 3128) & 0xFFFFFFFF);
$l14 = (($l2 * 920) & 0xFFFFFFFF);
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l20))) { goto B204; }
$t55 = namespace\__loadI64($l0 + 1568);
if (((($l6 ^ \PHP_INT_MIN) < ($t55 ^ \PHP_INT_MIN)))) { goto B203; }
namespace\f48(1468380421, 137);
namespace\__trap();
B204:
if ((((namespace\__loadI64($l4 + 408)) < 1))) { goto B213; }
namespace\f64(($l4 + 392) & 0xFFFFFFFF);
B213:
if ((((namespace\__loadI64($l4 + 432)) < 1))) { goto B219; }
namespace\f64(($l4 + 416) & 0xFFFFFFFF);
B219:
if ((((namespace\__loadI64($l4 + 456)) < 1))) { goto B29; }
namespace\f64(($l4 + 440) & 0xFFFFFFFF);
goto B29;
B203:
$l5 = ((namespace\__loadI32($l0 + 1560)) + $l22) & 0xFFFFFFFF;
$t64 = namespace\__loadI64((($l5 + 2368) & 0xFFFFFFFF));
if ((!(($l15 ^ \PHP_INT_MIN) < ($t64 ^ \PHP_INT_MIN)))) { goto B197; }
$l23 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
namespace\__storeI64($l4 + 368, 0);
namespace\__storeI64($l4 + 376, 0);
namespace\__storeI64($l4 + 384, 0);
$l7 = ((namespace\__loadI32((($l5 + 2360) & 0xFFFFFFFF))) + (namespace\__mul32((($l15 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$l24 = ($l7 + 32) & 0xFFFFFFFF;
$l15 = (namespace\__loadI64($l24));
$l5 = 0;
$l11 = ($l13 + $l14) & 0xFFFFFFFF;
$l25 = ($l11 + 648) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === 0))) { goto B248; }
$l10 = 32;
$l2 = ((namespace\__loadI32($l7 + 24)) + $l5) & 0xFFFFFFFF;
$t71 = (namespace\__loadI328U($l2));
if ($t71 === 0) { goto B274; } elseif ($t71 === 1) { goto B271; } elseif ($t71 === 2) { goto B254; } elseif ($t71 === 3) { goto B272; } elseif ($t71 === 4) { goto B273; } elseif ($t71 === 5) { goto B275; } elseif ($t71 === 6) { goto B276; } elseif ($t71 === 7) { goto B254; } elseif ($t71 === 8) { goto B254; } elseif ($t71 === 9) { goto B254; } elseif ($t71 === 10) { goto B254; } elseif ($t71 === 11) { goto B254; } elseif ($t71 === 12) { goto B254; } elseif ($t71 === 13) { goto B254; } elseif ($t71 === 14) { goto B254; } elseif ($t71 === 15) { goto B254; } else { goto B274; }
B276:
$l10 = 56;
B275:
$l26 = (namespace\__loadI64((($l2 + 24) & 0xFFFFFFFF)));
$t73 = namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF));
$l12 = (int)(($l26 < -6917529027641081856));
if ((((($l12) ? (((($l26 >> 56) & 255)) & 31) : $t73) !== 4))) { goto B254; }
$l16 = ($l2 + 8) & 0xFFFFFFFF;
$t75 = namespace\__loadI32($l16);
if ((((namespace\__loadI32((($l12) ? $l16 : $t75))) !== 1701273968))) { goto B254; }
if (($l19)) { goto B270; }
$t79 = namespace\__loadI328U((($l2 + $l10) & 0xFFFFFFFF));
F795::run(($l4 + 72) & 0xFFFFFFFF, $t79, $l18);
namespace\__storeI64($l4 + 184, (namespace\__loadI64($l4 + 88)));
namespace\__storeI64($l4 + 176, (namespace\__loadI64($l4 + 80)));
namespace\__storeI64($l4 + 168, (namespace\__loadI64($l4 + 72)));
$l2 = (F1598::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l4 + 184)) < 1))) { goto B259; }
namespace\f64(($l4 + 168) & 0xFFFFFFFF);
if (($l2 & 1)) { goto B248; }
goto B254;
B274:
$l10 = ($l2 + 8) & 0xFFFFFFFF;
$t87 = namespace\__loadI32($l10);
$l26 = (namespace\__loadI64((($l2 + 24) & 0xFFFFFFFF)));
$l12 = (int)(($l26 < -6917529027641081856));
$l16 = ($l12) ? $l10 : $t87;
$t89 = namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF));
$l26 = ($l12) ? (((($l26 >> 56) & 255)) & 31) : $t89;
$l27 = (\is_int($v64 = $l26 + -17) ? $v64 : namespace\__add64($l26, -17));
if ((!((1 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B323; }
if ((($l26 !== 11))) { goto B322; }
if (((namespace\f21($l16, 1060869, 11)))) { goto B255; }
if (((((F1598::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 440) & 0xFFFFFFFF)) & 1) === 0))) { goto B254; }
goto B248;
B323:
$t96 = ($l27 & 0xFFFFFFFF);
if ($t96 === 0) { goto B256; } elseif ($t96 === 1) { goto B257; } else { goto B256; }
B322:
if ((($l26 !== 24))) { goto B255; }
if (((namespace\f21($l16, 1060881, 24)))) { goto B255; }
F877::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 440) & 0xFFFFFFFF);
namespace\__storeI64($l4 + 232, (namespace\__loadI64($l4 + 40)));
namespace\__storeI64($l4 + 224, (namespace\__loadI64($l4 + 32)));
namespace\__storeI64($l4 + 216, (namespace\__loadI64($l4 + 24)));
$l2 = (F1598::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l4 + 232)) < 1))) { goto B259; }
namespace\f64(($l4 + 216) & 0xFFFFFFFF);
if (((($l2 & 1) === 0))) { goto B254; }
goto B248;
B273:
$l10 = ($l2 + 8) & 0xFFFFFFFF;
$l26 = (namespace\__loadI64((($l2 + 24) & 0xFFFFFFFF)));
$t108 = namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF));
$l2 = (int)(($l26 < -6917529027641081856));
$l26 = namespace\__add64((($l2) ? (((($l26 >> 56) & 255)) & 31) : $t108), -4);
if ((((5 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B262; }
$t110 = ($l26 & 0xFFFFFFFF);
if ($t110 === 0) { goto B264; } elseif ($t110 === 1) { goto B262; } elseif ($t110 === 2) { goto B262; } elseif ($t110 === 3) { goto B265; } elseif ($t110 === 4) { goto B262; } elseif ($t110 === 5) { goto B263; } else { goto B264; }
B272:
$l26 = (namespace\__loadI64((($l2 + 24) & 0xFFFFFFFF)));
$t112 = namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF));
$l10 = (int)(($l26 < -6917529027641081856));
$l26 = namespace\__add64((($l10) ? (((($l26 >> 56) & 255)) & 31) : $t112), -4);
if ((((3 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B254; }
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$t114 = ($l26 & 0xFFFFFFFF);
if ($t114 === 0) { goto B268; } elseif ($t114 === 1) { goto B254; } elseif ($t114 === 2) { goto B254; } elseif ($t114 === 3) { goto B267; } else { goto B268; }
B271:
if ((($l19 === 0))) { goto B269; }
namespace\f45(1468380421, 237);
namespace\__trap();
B270:
namespace\f45(1468380421, 250);
namespace\__trap();
B269:
F1599::run(($l4 + 48) & 0xFFFFFFFF, $l18);
namespace\__storeI64($l4 + 208, (namespace\__loadI64($l4 + 64)));
namespace\__storeI64($l4 + 200, (namespace\__loadI64($l4 + 56)));
namespace\__storeI64($l4 + 192, (namespace\__loadI64($l4 + 48)));
$l2 = (F1598::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 192) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l4 + 208)) < 1))) { goto B259; }
namespace\f64(($l4 + 192) & 0xFFFFFFFF);
if (((($l2 & 1) === 0))) { goto B254; }
goto B248;
B268:
$t123 = namespace\__loadI32($l2);
if ((((namespace\__loadI32((($l10) ? $l2 : $t123))) !== 1954047348))) { goto B254; }
goto B266;
B267:
$t126 = namespace\__loadI32($l2);
if (((namespace\f21(($l10) ? $l2 : $t126, 1051173, 7)))) { goto B254; }
B266:
if (((((F1598::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 440) & 0xFFFFFFFF)) & 1) === 0))) { goto B254; }
goto B248;
B265:
$t131 = namespace\__loadI32($l10);
if (((namespace\f21(($l2) ? $l10 : $t131, 1051173, 7)))) { goto B262; }
goto B261;
B264:
$t134 = namespace\__loadI32($l10);
if ((((namespace\__loadI32((($l2) ? $l10 : $t134))) === 1954047348))) { goto B261; }
goto B262;
B263:
$t137 = namespace\__loadI32($l10);
if ((((namespace\f21(($l2) ? $l10 : $t137, 1090266, 9)) === 0))) { goto B261; }
B262:
if (((($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B260; }
namespace\f48(1468380421, 209);
namespace\__trap();
B261:
if (((((F1598::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 440) & 0xFFFFFFFF)) & 1) === 0))) { goto B254; }
goto B248;
B260:
$t143 = namespace\__loadI32((($l11 + 640) & 0xFFFFFFFF));
$l26 = (namespace\__loadI64($l25));
F1600::run(($l4 + 312) & 0xFFFFFFFF, (($l26 === 0)) ? 1299392 : $t143, $l26, $l10);
if ((((namespace\__loadI328U($l4 + 312)) === 0))) { goto B254; }
namespace\__storeI64($l4 + 360, (namespace\__loadI64($l21 + 16)));
namespace\__storeI64($l4 + 352, (namespace\__loadI64($l21 + 8)));
namespace\__storeI64($l4 + 344, (namespace\__loadI64($l21)));
$l2 = (F1598::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 344) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l4 + 360)) >= 1))) { goto B258; }
B259:
if (((($l2 & 1) === 0))) { goto B254; }
goto B248;
B258:
namespace\f64(($l4 + 344) & 0xFFFFFFFF);
if (((($l2 & 1) === 0))) { goto B254; }
goto B248;
B257:
if (((namespace\f21($l16, 1060944, 18)))) { goto B255; }
if (((((F1598::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 416) & 0xFFFFFFFF)) & 1) === 0))) { goto B254; }
goto B248;
B256:
if (((namespace\f21($l16, 1060906, 17)))) { goto B255; }
if (((((F1598::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 392) & 0xFFFFFFFF)) & 1) === 0))) { goto B254; }
goto B248;
B255:
if (((F1598::run(($l4 + 368) & 0xFFFFFFFF, $l10)) & 1)) { goto B248; }
B254:
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
$l5 = ($l5 + 112) & 0xFFFFFFFF;
continue 1;
}
B248:
if ((((namespace\__loadI64($l24)) !== 0))) { goto B507; }
$t167 = F1598::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 440) & 0xFFFFFFFF);
B507:
$l10 = (namespace\__loadI32($l4 + 368));
$l15 = (namespace\__loadI64($l4 + 376));
F682::run($l4, (($l15 === 0)) ? 1299392 : $l10, $l15);
$l15 = (namespace\__loadI64($l4 + 16));
$l26 = (namespace\__loadI64($l4 + 8));
$l5 = (namespace\__loadI32($l4 + 4));
$l2 = (namespace\__loadI32($l4));
if ((((namespace\__loadI64($l4 + 384)) === 0))) { goto B526; }
namespace\f85($l10);
B526:
$t176 = namespace\__loadI64($l0 + 2280);
$l12 = (namespace\__loadI32($l1 + 88));
if ((!(($l12 ^ \PHP_INT_MIN) < ($t176 ^ \PHP_INT_MIN)))) { goto B532; }
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B200; }
$l10 = 0;
if ((((namespace\__loadI64((($l11 + 600) & 0xFFFFFFFF))) !== 0))) { goto B541; }
$l28 = (namespace\__loadF64((((namespace\__loadI32($l0 + 2272)) + ((($l12 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((((int)(($l28 >= (0.0)))) === 0))) { goto B546; }
if ((($l28 != (0.0)))) { goto B545; }
B546:
$l28 = 0.0;
B545:
$t186 = namespace\__loadF64((($l11 + 816) & 0xFFFFFFFF));
if (((((int)((($l3 - $l28) <= ($t186 + (1.0))))) === 0))) { goto B541; }
$l10 = 1;
B541:
$t188 = namespace\__loadI32((($l11 + 616) & 0xFFFFFFFF));
$l27 = (namespace\__loadI64((($l11 + 624) & 0xFFFFFFFF)));
if (((F1601::run((($l27 === 0)) ? 1299392 : $t188, $l27, $l7)) & 1)) { goto B562; }
$l27 = (namespace\__loadI64($l7 + 16));
namespace\__storeI64($l4 + 136, $l27);
namespace\__storeI64($l4 + 128, (namespace\__loadI64($l7 + 8)));
namespace\__storeI64($l4 + 120, (namespace\__loadI64($l7)));
if ((($l27 > 0))) { goto B577; }
if ((($l27 !== -5764607523034234880))) { goto B576; }
B577:
namespace\f73(($l4 + 120) & 0xFFFFFFFF);
B576:
namespace\__storeI64($l4 + 152, $l26);
namespace\__storeI32($l4 + 148, $l5);
namespace\__storeI32($l4 + 144, $l2);
namespace\__storeI64($l4 + 160, $l15);
if ((($l15 > 0))) { goto B590; }
if ((($l15 !== -5764607523034234880))) { goto B589; }
B590:
namespace\f73($l17);
B589:
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B598; }
namespace\__store24($l4 + 488, 0, $l8, $l13);
F601::run(($l4 + 488) & 0xFFFFFFFF, $l8, $l8, 2936760843);
$l13 = (namespace\__loadI32($l4 + 488));
$l8 = (namespace\__loadI64($l4 + 496));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l4 + 504)), $l8, $l13);
B598:
F2389::run(((($l13 + $l14) & 0xFFFFFFFF) + 616) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF);
B562:
if ((($l10 === 0))) { goto B619; }
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B199; }
$l10 = ($l13 + $l14) & 0xFFFFFFFF;
$t206 = namespace\__loadI32((($l10 + 664) & 0xFFFFFFFF));
$l27 = (namespace\__loadI64((($l10 + 672) & 0xFFFFFFFF)));
if (((F1601::run((($l27 === 0)) ? 1299392 : $t206, $l27, $l7)) & 1)) { goto B619; }
$l27 = (namespace\__loadI64($l7 + 16));
namespace\__storeI64($l4 + 136, $l27);
namespace\__storeI64($l4 + 128, (namespace\__loadI64($l7 + 8)));
namespace\__storeI64($l4 + 120, (namespace\__loadI64($l7)));
if ((($l27 > 0))) { goto B639; }
if ((($l27 !== -5764607523034234880))) { goto B638; }
B639:
namespace\f73(($l4 + 120) & 0xFFFFFFFF);
B638:
namespace\__storeI64($l4 + 152, $l26);
namespace\__storeI32($l4 + 148, $l5);
namespace\__storeI32($l4 + 144, $l2);
namespace\__storeI64($l4 + 160, $l15);
if ((($l15 > 0))) { goto B652; }
if ((($l15 !== -5764607523034234880))) { goto B651; }
B652:
namespace\f73($l17);
B651:
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B660; }
namespace\__store24($l4 + 488, 0, $l8, $l13);
F601::run(($l4 + 488) & 0xFFFFFFFF, $l8, $l8, 2936760843);
$l13 = (namespace\__loadI32($l4 + 488));
$l8 = (namespace\__loadI64($l4 + 496));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l4 + 504)), $l8, $l13);
B660:
F2389::run(((($l13 + $l14) & 0xFFFFFFFF) + 664) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF);
B619:
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B198; }
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B683; }
namespace\__store24($l4 + 488, 0, $l8, $l13);
F601::run(($l4 + 488) & 0xFFFFFFFF, $l8, $l8, 2936760843);
$l13 = (namespace\__loadI32($l4 + 488));
$l8 = (namespace\__loadI64($l4 + 496));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l4 + 504)), $l8, $l13);
B683:
F1581::run(((($l13 + $l14) & 0xFFFFFFFF) + 640) & 0xFFFFFFFF, $l7, $l2, $l5, $l26, $l15);
$l15 = $l23;
continue 1;
B532:
break;
}
namespace\f48(1468380421, 277);
namespace\__trap();
B200:
namespace\f48(1468380421, 288);
namespace\__trap();
B199:
namespace\f48(1468380421, 337);
namespace\__trap();
B198:
namespace\f48(1468380421, 363);
namespace\__trap();
B197:
namespace\f48(1468380421, 131);
namespace\__trap();
B29:
$__bloodpdfEngineG0 = ($l4 + 512) & 0xFFFFFFFF;
}
}
