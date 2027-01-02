<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F444 {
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
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (($addr = $l0 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l6 = $l5;
if ((!(($l6 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B35; }
if (($addr = $l0 + 1584) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l5 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l7 + 2392) & 0xFFFFFFFF))) === 0))) { goto B32; }
$l8 = (namespace\__loadI64($l0 + 2872));
$l9 = $l2;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B32; }
$l10 = (namespace\__loadI32($l1 + 92));
$t9 = namespace\__loadI64($l0 + 2848);
$l11 = ((int)(($l10 !== 4294967295))) & ((int)((($l10 ^ \PHP_INT_MIN) < ($t9 ^ \PHP_INT_MIN))));
if ((($l11 !== 1))) { goto B56; }
$l12 = (namespace\__loadI32($l0 + 2840));
$l13 = ($l12 + ((($l10 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64((($l13 + 400) & 0xFFFFFFFF)));
$t13 = namespace\__loadI64((($l13 + 392) & 0xFFFFFFFF));
if (((((($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $t13) === 0))) { goto B56; }
$l14 = (namespace\__loadI64($l13 + 400));
namespace\__storeI64($l4 + 416, $l14);
namespace\__storeI64($l4 + 408, (namespace\__loadI64($l13 + 392)));
namespace\__storeI64($l4 + 400, (namespace\__loadI64($l13 + 384)));
if ((($l14 > 0))) { goto B79; }
if ((($l14 !== -5764607523034234880))) { goto B78; }
B79:
namespace\f115(($l4 + 400) & 0xFFFFFFFF);
B78:
namespace\__storeI64($l4 + 568, (namespace\__loadI64($l4 + 416)));
namespace\__storeI64($l4 + 560, (namespace\__loadI64($l4 + 408)));
namespace\__storeI64($l4 + 552, (namespace\__loadI64($l4 + 400)));
goto B55;
B56:
namespace\__storeI64($l4 + 580, 0);
namespace\__storeI32($l4 + 576, 1098293);
namespace\__storeI64($l4 + 588, 0);
namespace\__storeI32($l4 + 596, 0);
F822::run($l1, ($l0 + 1944) & 0xFFFFFFFF, ($l4 + 576) & 0xFFFFFFFF, 0);
namespace\f65(($l4 + 96) & 0xFFFFFFFF, ($l4 + 576) & 0xFFFFFFFF);
namespace\__storeI64($l4 + 416, (namespace\__loadI64($l4 + 112)));
namespace\__storeI64($l4 + 408, (namespace\__loadI64($l4 + 104)));
namespace\__storeI64($l4 + 400, (namespace\__loadI64($l4 + 96)));
if ((((namespace\__loadI64($l4 + 592)) < 1))) { goto B107; }
namespace\f64(($l4 + 576) & 0xFFFFFFFF);
B107:
namespace\__storeI64($l4 + 568, (namespace\__loadI64($l4 + 416)));
namespace\__storeI64($l4 + 560, (namespace\__loadI64($l4 + 408)));
namespace\__storeI64($l4 + 552, (namespace\__loadI64($l4 + 400)));
if ((($l11 === 0))) { goto B34; }
$l12 = (namespace\__loadI32($l0 + 2840));
B55:
$l10 = ($l12 + ((($l10 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l10 + 424));
namespace\__storeI64($l4 + 392, $l14);
namespace\__storeI64($l4 + 384, (namespace\__loadI64($l10 + 416)));
namespace\__storeI64($l4 + 376, (namespace\__loadI64($l10 + 408)));
if ((($l14 > 0))) { goto B133; }
if ((($l14 !== -5764607523034234880))) { goto B132; }
B133:
namespace\f115(($l4 + 376) & 0xFFFFFFFF);
B132:
namespace\__storeI64($l4 + 544, (namespace\__loadI64($l4 + 392)));
namespace\__storeI64($l4 + 536, (namespace\__loadI64($l4 + 384)));
namespace\__storeI64($l4 + 528, (namespace\__loadI64($l4 + 376)));
namespace\__storeI64($l4 + 352, (namespace\__loadI64($l10 + 432)));
namespace\__storeI64($l4 + 360, (namespace\__loadI64($l10 + 440)));
$l14 = (namespace\__loadI64($l10 + 448));
namespace\__storeI64($l4 + 368, $l14);
if ((($l14 > 0))) { goto B154; }
if ((($l14 !== -5764607523034234880))) { goto B33; }
B154:
namespace\f115(($l4 + 352) & 0xFFFFFFFF);
goto B33;
B35:
namespace\f48(1468380421, 6);
namespace\__trap();
B34:
namespace\__storeI64($l4 + 380, 0);
namespace\__storeI32($l4 + 376, 1098293);
namespace\__storeI64($l4 + 388, 0);
namespace\__storeI32($l4 + 396, 0);
namespace\__storeI64($l4 + 356, 0);
namespace\__storeI32($l4 + 352, 1098293);
namespace\__storeI64($l4 + 364, 0);
namespace\__storeI32($l4 + 372, 0);
namespace\__storeI64($l4 + 528, (namespace\__loadI64($l4 + 376)));
namespace\__storeI64($l4 + 536, (namespace\__loadI64($l4 + 384)));
namespace\__storeI64($l4 + 544, (namespace\__loadI64($l4 + 392)));
B33:
$l15 = ($l4 + 256) & 0xFFFFFFFF;
namespace\__storeI64($l4 + 520, (namespace\__loadI64($l4 + 368)));
namespace\__storeI64($l4 + 512, (namespace\__loadI64($l4 + 360)));
namespace\__storeI64($l4 + 504, (namespace\__loadI64($l4 + 352)));
$l16 = ($l2 + 1) & 0xFFFFFFFF;
$l17 = (int)(($l16 === 0));
$l18 = (namespace\__loadI64((($l7 + 2392) & 0xFFFFFFFF)));
$l19 = (namespace\__loadI64($l0 + 2880));
$l20 = ((($l4 + 424) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l21 = (namespace\__loadI32($l0 + 2864));
$l22 = (($l5 * 3152) & 0xFFFFFFFF);
$l23 = (($l2 * 920) & 0xFFFFFFFF);
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l18))) { goto B207; }
$t56 = namespace\__loadI64($l0 + 1592);
if (((($l6 ^ \PHP_INT_MIN) < ($t56 ^ \PHP_INT_MIN)))) { goto B206; }
namespace\f48(1468380421, 137);
namespace\__trap();
B207:
if ((((namespace\__loadI64($l4 + 520)) < 1))) { goto B216; }
namespace\f64(($l4 + 504) & 0xFFFFFFFF);
B216:
if ((((namespace\__loadI64($l4 + 544)) < 1))) { goto B222; }
namespace\f64(($l4 + 528) & 0xFFFFFFFF);
B222:
if ((((namespace\__loadI64($l4 + 568)) < 1))) { goto B32; }
namespace\f64(($l4 + 552) & 0xFFFFFFFF);
goto B32;
B206:
$l7 = ((namespace\__loadI32($l0 + 1584)) + $l22) & 0xFFFFFFFF;
$t65 = namespace\__loadI64($l7 + 2392);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t65 ^ \PHP_INT_MIN)))) { goto B200; }
$l24 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
namespace\__storeI64($l4 + 480, 0);
namespace\__storeI64($l4 + 488, 0);
namespace\__storeI64($l4 + 496, 0);
$l12 = ($l21 + $l23) & 0xFFFFFFFF;
$l13 = ((namespace\__loadI32($l7 + 2384)) + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$l25 = ($l13 + 32) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l25));
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B250; }
$l11 = 32;
$l10 = ((namespace\__loadI32($l13 + 24)) + $l7) & 0xFFFFFFFF;
$t72 = (namespace\__loadI328U($l10));
if ($t72 === 0) { goto B276; } elseif ($t72 === 1) { goto B273; } elseif ($t72 === 2) { goto B256; } elseif ($t72 === 3) { goto B274; } elseif ($t72 === 4) { goto B275; } elseif ($t72 === 5) { goto B277; } elseif ($t72 === 6) { goto B278; } elseif ($t72 === 7) { goto B256; } elseif ($t72 === 8) { goto B256; } elseif ($t72 === 9) { goto B256; } elseif ($t72 === 10) { goto B256; } elseif ($t72 === 11) { goto B256; } elseif ($t72 === 12) { goto B256; } elseif ($t72 === 13) { goto B256; } elseif ($t72 === 14) { goto B256; } elseif ($t72 === 15) { goto B256; } else { goto B276; }
B278:
$l11 = 56;
B277:
$l26 = (namespace\__loadI64((($l10 + 24) & 0xFFFFFFFF)));
$t74 = namespace\__loadI64((($l10 + 16) & 0xFFFFFFFF));
$l27 = (int)(($l26 < -6917529027641081856));
if ((((($l27) ? (((($l26 >> 56) & 255)) & 31) : $t74) !== 4))) { goto B256; }
$l11 = (namespace\__loadI328U((($l10 + $l11) & 0xFFFFFFFF)));
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$t77 = namespace\__loadI32($l10);
if (((namespace\f21(($l27) ? $l10 : $t77, 1059380, 4)))) { goto B256; }
if (($l17)) { goto B272; }
F618::run(($l4 + 72) & 0xFFFFFFFF, $l11, $l16);
namespace\__storeI64($l4 + 296, (namespace\__loadI64($l4 + 88)));
namespace\__storeI64($l4 + 288, (namespace\__loadI64($l4 + 80)));
namespace\__storeI64($l4 + 280, (namespace\__loadI64($l4 + 72)));
$l10 = (F823::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 280) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l4 + 296)) < 1))) { goto B261; }
namespace\f64(($l4 + 280) & 0xFFFFFFFF);
if (($l10 & 1)) { goto B250; }
goto B256;
B276:
$l11 = ($l10 + 8) & 0xFFFFFFFF;
$t88 = namespace\__loadI32($l11);
$l26 = (namespace\__loadI64((($l10 + 24) & 0xFFFFFFFF)));
$l27 = (int)(($l26 < -6917529027641081856));
$l28 = ($l27) ? $l11 : $t88;
$t90 = namespace\__loadI64((($l10 + 16) & 0xFFFFFFFF));
$l26 = ($l27) ? (((($l26 >> 56) & 255)) & 31) : $t90;
$l29 = (\is_int($v64 = $l26 + -17) ? $v64 : namespace\__add64($l26, -17));
if ((!((1 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B326; }
if ((($l26 !== 11))) { goto B325; }
if (((namespace\f21($l28, 1061071, 11)))) { goto B257; }
if (((((F823::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 552) & 0xFFFFFFFF)) & 1) === 0))) { goto B256; }
goto B250;
B326:
$t97 = ($l29 & 0xFFFFFFFF);
if ($t97 === 0) { goto B258; } elseif ($t97 === 1) { goto B259; } else { goto B258; }
B325:
if ((($l26 !== 24))) { goto B257; }
if (((namespace\f21($l28, 1061083, 24)))) { goto B257; }
F824::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 552) & 0xFFFFFFFF);
namespace\__storeI64($l4 + 344, (namespace\__loadI64($l4 + 40)));
namespace\__storeI64($l4 + 336, (namespace\__loadI64($l4 + 32)));
namespace\__storeI64($l4 + 328, (namespace\__loadI64($l4 + 24)));
$l10 = (F823::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 328) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l4 + 344)) < 1))) { goto B261; }
namespace\f64(($l4 + 328) & 0xFFFFFFFF);
if (((($l10 & 1) === 0))) { goto B256; }
goto B250;
B275:
$l11 = ($l10 + 8) & 0xFFFFFFFF;
$l26 = (namespace\__loadI64((($l10 + 24) & 0xFFFFFFFF)));
$t109 = namespace\__loadI64((($l10 + 16) & 0xFFFFFFFF));
$l10 = (int)(($l26 < -6917529027641081856));
$l26 = namespace\__add64((($l10) ? (((($l26 >> 56) & 255)) & 31) : $t109), -4);
if ((((5 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B264; }
$t111 = ($l26 & 0xFFFFFFFF);
if ($t111 === 0) { goto B266; } elseif ($t111 === 1) { goto B264; } elseif ($t111 === 2) { goto B264; } elseif ($t111 === 3) { goto B267; } elseif ($t111 === 4) { goto B264; } elseif ($t111 === 5) { goto B265; } else { goto B266; }
B274:
$l26 = (namespace\__loadI64((($l10 + 24) & 0xFFFFFFFF)));
$t113 = namespace\__loadI64((($l10 + 16) & 0xFFFFFFFF));
$l11 = (int)(($l26 < -6917529027641081856));
$l26 = namespace\__add64((($l11) ? (((($l26 >> 56) & 255)) & 31) : $t113), -4);
if ((((3 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B256; }
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$t115 = ($l26 & 0xFFFFFFFF);
if ($t115 === 0) { goto B270; } elseif ($t115 === 1) { goto B256; } elseif ($t115 === 2) { goto B256; } elseif ($t115 === 3) { goto B269; } else { goto B270; }
B273:
if ((($l17 === 0))) { goto B271; }
namespace\f45(1468380421, 237);
namespace\__trap();
B272:
namespace\f45(1468380421, 250);
namespace\__trap();
B271:
F825::run(($l4 + 48) & 0xFFFFFFFF, $l16);
namespace\__storeI64($l4 + 320, (namespace\__loadI64($l4 + 64)));
namespace\__storeI64($l4 + 312, (namespace\__loadI64($l4 + 56)));
namespace\__storeI64($l4 + 304, (namespace\__loadI64($l4 + 48)));
$l10 = (F823::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 304) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l4 + 320)) < 1))) { goto B261; }
namespace\f64(($l4 + 304) & 0xFFFFFFFF);
if (((($l10 & 1) === 0))) { goto B256; }
goto B250;
B270:
$t124 = namespace\__loadI32($l10);
if (((namespace\f21(($l11) ? $l10 : $t124, 1050546, 4)))) { goto B256; }
goto B268;
B269:
$t127 = namespace\__loadI32($l10);
if (((namespace\f21(($l11) ? $l10 : $t127, 1051196, 7)))) { goto B256; }
B268:
if (((((F823::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 552) & 0xFFFFFFFF)) & 1) === 0))) { goto B256; }
goto B250;
B267:
$t132 = namespace\__loadI32($l11);
if (((namespace\f21(($l10) ? $l11 : $t132, 1051196, 7)))) { goto B264; }
goto B263;
B266:
$t135 = namespace\__loadI32($l11);
if ((((namespace\f21(($l10) ? $l11 : $t135, 1050546, 4)) === 0))) { goto B263; }
goto B264;
B265:
$t138 = namespace\__loadI32($l11);
if ((((namespace\f21(($l10) ? $l11 : $t138, 1090499, 9)) === 0))) { goto B263; }
B264:
if (((($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B262; }
namespace\f48(1468380421, 209);
namespace\__trap();
B263:
if (((((F823::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 552) & 0xFFFFFFFF)) & 1) === 0))) { goto B256; }
goto B250;
B262:
$t144 = namespace\__loadI32($l12 + 640);
$l26 = (namespace\__loadI64($l12 + 648));
F826::run(($l4 + 424) & 0xFFFFFFFF, (($l26 === 0)) ? 1299584 : $t144, $l26, $l11);
if ((((namespace\__loadI328U($l4 + 424)) === 0))) { goto B256; }
namespace\__storeI64($l4 + 472, (namespace\__loadI64($l20 + 16)));
namespace\__storeI64($l4 + 464, (namespace\__loadI64($l20 + 8)));
namespace\__storeI64($l4 + 456, (namespace\__loadI64($l20)));
$l10 = (F823::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 456) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l4 + 472)) >= 1))) { goto B260; }
B261:
if (((($l10 & 1) === 0))) { goto B256; }
goto B250;
B260:
namespace\f64(($l4 + 456) & 0xFFFFFFFF);
if (((($l10 & 1) === 0))) { goto B256; }
goto B250;
B259:
if (((namespace\f21($l28, 1061146, 18)))) { goto B257; }
if (((((F823::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 528) & 0xFFFFFFFF)) & 1) === 0))) { goto B256; }
goto B250;
B258:
if (((namespace\f21($l28, 1061108, 17)))) { goto B257; }
if (((((F823::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 504) & 0xFFFFFFFF)) & 1) === 0))) { goto B256; }
goto B250;
B257:
if (((F823::run(($l4 + 480) & 0xFFFFFFFF, $l11)) & 1)) { goto B250; }
B256:
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l7 = ($l7 + 112) & 0xFFFFFFFF;
continue 1;
}
B250:
if ((((namespace\__loadI64($l25)) !== 0))) { goto B510; }
$t168 = F823::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 552) & 0xFFFFFFFF);
B510:
$l11 = (namespace\__loadI32($l4 + 480));
$l14 = (namespace\__loadI64($l4 + 488));
F706::run($l4, (($l14 === 0)) ? 1299584 : $l11, $l14);
$l14 = (namespace\__loadI64($l4 + 16));
$l26 = (namespace\__loadI64($l4 + 8));
$l7 = (namespace\__loadI32($l4 + 4));
$l10 = (namespace\__loadI32($l4));
if ((((namespace\__loadI64($l4 + 496)) === 0))) { goto B529; }
namespace\f80($l11);
B529:
$t177 = namespace\__loadI64($l0 + 2328);
$l27 = (namespace\__loadI32($l1 + 88));
if ((!(($l27 ^ \PHP_INT_MIN) < ($t177 ^ \PHP_INT_MIN)))) { goto B535; }
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B203; }
$l11 = 0;
if ((((namespace\__loadI64((($l12 + 600) & 0xFFFFFFFF))) !== 0))) { goto B544; }
$l30 = (namespace\__loadF64((((namespace\__loadI32($l0 + 2320)) + ((($l27 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((((int)(($l30 >= (0.0)))) === 0))) { goto B549; }
if ((($l30 != (0.0)))) { goto B548; }
B549:
$l30 = 0.0;
B548:
$t187 = namespace\__loadF64($l12 + 816);
if (((((int)((($l3 - $l30) <= ($t187 + (1.0))))) === 0))) { goto B544; }
$l11 = 1;
B544:
$t189 = namespace\__loadI32($l12 + 616);
$l29 = (namespace\__loadI64($l12 + 624));
if (((F827::run((($l29 === 0)) ? 1299584 : $t189, $l29, $l13)) & 1)) { goto B565; }
$l29 = (namespace\__loadI64($l13 + 16));
namespace\__storeI64($l4 + 248, $l29);
namespace\__storeI64($l4 + 240, (namespace\__loadI64($l13 + 8)));
namespace\__storeI64($l4 + 232, (namespace\__loadI64($l13)));
if ((($l29 > 0))) { goto B580; }
if ((($l29 !== -5764607523034234880))) { goto B579; }
B580:
namespace\f115(($l4 + 232) & 0xFFFFFFFF);
B579:
namespace\__storeI64($l4 + 264, $l26);
namespace\__storeI32($l4 + 260, $l7);
namespace\__storeI32($l4 + 256, $l10);
namespace\__storeI64($l4 + 272, $l14);
if ((($l14 > 0))) { goto B593; }
if ((($l14 !== -5764607523034234880))) { goto B592; }
B593:
namespace\f115($l15);
B592:
if ((($l19 !== 0))) { goto B601; }
namespace\__store24($l4 + 600, 0, $l8, $l21);
F619::run(($l4 + 600) & 0xFFFFFFFF, $l8, $l8, 2936760843);
$l21 = (namespace\__loadI32($l4 + 600));
$l8 = (namespace\__loadI64($l4 + 608));
$l19 = (namespace\__loadI64($l4 + 616));
namespace\__store24($l0 + 2864, $l19, $l8, $l21);
B601:
F828::run(((($l21 + $l23) & 0xFFFFFFFF) + 616) & 0xFFFFFFFF, ($l4 + 232) & 0xFFFFFFFF);
B565:
if ((($l11 === 0))) { goto B622; }
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B202; }
$l11 = ($l21 + $l23) & 0xFFFFFFFF;
$t206 = namespace\__loadI32($l11 + 664);
$l29 = (namespace\__loadI64($l11 + 672));
if (((F827::run((($l29 === 0)) ? 1299584 : $t206, $l29, $l13)) & 1)) { goto B622; }
$l29 = (namespace\__loadI64($l13 + 16));
namespace\__storeI64($l4 + 248, $l29);
namespace\__storeI64($l4 + 240, (namespace\__loadI64($l13 + 8)));
namespace\__storeI64($l4 + 232, (namespace\__loadI64($l13)));
if ((($l29 > 0))) { goto B642; }
if ((($l29 !== -5764607523034234880))) { goto B641; }
B642:
namespace\f115(($l4 + 232) & 0xFFFFFFFF);
B641:
namespace\__storeI64($l4 + 264, $l26);
namespace\__storeI32($l4 + 260, $l7);
namespace\__storeI32($l4 + 256, $l10);
namespace\__storeI64($l4 + 272, $l14);
if ((($l14 > 0))) { goto B655; }
if ((($l14 !== -5764607523034234880))) { goto B654; }
B655:
namespace\f115($l15);
B654:
if ((($l19 !== 0))) { goto B663; }
namespace\__store24($l4 + 600, 0, $l8, $l21);
F619::run(($l4 + 600) & 0xFFFFFFFF, $l8, $l8, 2936760843);
$l21 = (namespace\__loadI32($l4 + 600));
$l8 = (namespace\__loadI64($l4 + 608));
$l19 = (namespace\__loadI64($l4 + 616));
namespace\__store24($l0 + 2864, $l19, $l8, $l21);
B663:
F828::run(((($l21 + $l23) & 0xFFFFFFFF) + 664) & 0xFFFFFFFF, ($l4 + 232) & 0xFFFFFFFF);
B622:
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B201; }
if ((($l19 !== 0))) { goto B686; }
namespace\__store24($l4 + 600, 0, $l8, $l21);
F619::run(($l4 + 600) & 0xFFFFFFFF, $l8, $l8, 2936760843);
$l21 = (namespace\__loadI32($l4 + 600));
$l8 = (namespace\__loadI64($l4 + 608));
$l19 = (namespace\__loadI64($l4 + 616));
namespace\__store24($l0 + 2864, $l19, $l8, $l21);
B686:
F829::run(((($l21 + $l23) & 0xFFFFFFFF) + 640) & 0xFFFFFFFF, $l13, $l10, $l7, $l26, $l14);
$l14 = $l24;
continue 1;
B535:
break;
}
namespace\f48(1468380421, 277);
namespace\__trap();
B203:
namespace\f48(1468380421, 288);
namespace\__trap();
B202:
namespace\f48(1468380421, 337);
namespace\__trap();
B201:
namespace\f48(1468380421, 363);
namespace\__trap();
B200:
namespace\f48(1468380421, 131);
namespace\__trap();
B32:
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l7 === 4294967295))) { goto B735; }
if (($addr = $l0 + 2848) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l26 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l14 = $l7;
if ((!(($l14 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B735; }
if (($addr = $l1 + 106) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 3))) { goto B747; }
if (($addr = $l0 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t232 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l6 ^ \PHP_INT_MIN) < ($t232 ^ \PHP_INT_MIN)))) { goto B734; }
if (($addr = $l0 + 1584) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l5 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64((($l10 + 1320) & 0xFFFFFFFF)));
$t236 = namespace\__loadI64((($l10 + 1312) & 0xFFFFFFFF));
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t236) === 0))) { goto B747; }
$l10 = (namespace\__loadI32($l0 + 2840));
if (((namespace\__loadI328U((($l10 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 312)))) { goto B747; }
if ((((namespace\__loadI64($l0 + 2856)) !== 0))) { goto B769; }
namespace\__store24($l4 + 232, 0, $l26, $l10);
namespace\f144(($l4 + 232) & 0xFFFFFFFF, $l26, $l26, 3798015147);
$l10 = (namespace\__loadI32($l4 + 232));
$l26 = (namespace\__loadI64($l4 + 240));
namespace\__store24($l0 + 2840, (namespace\__loadI64($l4 + 248)), $l26, $l10);
B769:
$l10 = ($l10 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeF64($l10 + 328, $l3);
namespace\__storeI32($l10 + 320, $l2);
namespace\__storeI328($l10 + 312, 1);
B747:
if (($addr = $l0 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t246 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $l2;
if ((!(($l26 ^ \PHP_INT_MIN) < ($t246 ^ \PHP_INT_MIN)))) { goto B733; }
if (($addr = $l0 + 2848) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t248 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l14 ^ \PHP_INT_MIN) < ($t248 ^ \PHP_INT_MIN)))) { goto B732; }
if (($addr = $l0 + 2864) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l10 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l30 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l10 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l31 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 2840) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l10 + 536) & 0xFFFFFFFF))) === 0))) { goto B811; }
if ((((namespace\__loadI64($l0 + 3256)) === 0))) { goto B811; }
namespace\__storeI64($l4 + 224, (namespace\__loadI64($l10 + 544)));
namespace\__storeI64($l4 + 216, (namespace\__loadI64($l10 + 536)));
namespace\__storeI64($l4 + 208, (namespace\__loadI64($l10 + 528)));
F556::run(($l4 + 208) & 0xFFFFFFFF);
$l10 = (namespace\__loadI32($l4 + 208));
$l8 = (namespace\__loadI64($l4 + 216));
F608::run($l0, (($l8 === 0)) ? 1299584 : $l10, $l8, $l2, 0);
if ((((namespace\__loadI64($l4 + 224)) === 0))) { goto B811; }
namespace\f80($l10);
B811:
if (($addr = $l0 + 2848) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l14 ^ \PHP_INT_MIN) < ($t265 ^ \PHP_INT_MIN)))) { goto B731; }
if (($addr = $l0 + 2840) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 684));
if ((($l10 === 4294967295))) { goto B842; }
$t270 = namespace\__loadI64($l0 + 3304);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t270 ^ \PHP_INT_MIN)))) { goto B842; }
$l8 = (namespace\__loadI64($l0 + 2872));
if ((!(($l26 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B842; }
$l13 = ((namespace\__loadI32($l0 + 3296)) + ((($l10 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l4 + 184, (namespace\__loadI64($l13 + 112)));
namespace\__storeI64($l4 + 192, (namespace\__loadI64($l13 + 120)));
$l9 = (namespace\__loadI64($l13 + 128));
namespace\__storeI64($l4 + 200, $l9);
if ((($l9 > 0))) { goto B866; }
if ((($l9 !== -5764607523034234880))) { goto B865; }
B866:
namespace\f115(($l4 + 184) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l0 + 2872));
B865:
$l13 = (namespace\__loadI32($l0 + 2864));
$l11 = ($l13 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t282 = namespace\__loadI32($l11 + 688);
$l9 = (namespace\__loadI64($l11 + 696));
if (((F830::run((($l9 === 0)) ? 1299584 : $t282, $l9, ($l4 + 184) & 0xFFFFFFFF)) & 1)) { goto B876; }
if ((!(($l26 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B730; }
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B888; }
namespace\__store24($l4 + 232, 0, $l8, $l13);
F619::run(($l4 + 232) & 0xFFFFFFFF, $l8, $l8, 1492305251);
$l13 = (namespace\__loadI32($l4 + 232));
$l8 = (namespace\__loadI64($l4 + 240));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l4 + 248)), $l8, $l13);
B888:
F831::run(((($l13 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 688) & 0xFFFFFFFF, ($l4 + 184) & 0xFFFFFFFF, $l10);
$l8 = (namespace\__loadI64($l0 + 2872));
$l13 = (namespace\__loadI32($l0 + 2864));
B876:
if ((!(($l26 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B729; }
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B915; }
namespace\__store24($l4 + 232, 0, $l8, $l13);
F619::run(($l4 + 232) & 0xFFFFFFFF, $l8, $l8, 1492305251);
$l13 = (namespace\__loadI32($l4 + 232));
$l26 = (namespace\__loadI64($l4 + 240));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l4 + 248)), $l26, $l13);
B915:
F831::run(((($l13 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 712) & 0xFFFFFFFF, ($l4 + 184) & 0xFFFFFFFF, $l10);
if ((((namespace\__loadI64($l4 + 200)) < 1))) { goto B842; }
namespace\f64(($l4 + 184) & 0xFFFFFFFF);
B842:
if (($addr = $l0 + 2848) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l26 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l14 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B728; }
$l31 = ((1.0) - $l30) * $l31;
if (($addr = $l0 + 2840) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64((($l10 + 304) & 0xFFFFFFFF)));
$t306 = namespace\__loadI64((($l10 + 296) & 0xFFFFFFFF));
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t306) === 0))) { goto B946; }
$l13 = ($l0 + 2712) & 0xFFFFFFFF;
if (((F832::run($l13, ($l10 + 288) & 0xFFFFFFFF)) & 1)) { goto B946; }
$l11 = (namespace\__loadI32($l0 + 2968));
$l10 = (namespace\f69(($l0 + 2960) & 0xFFFFFFFF, 16, 1492305251));
namespace\__storeI32($l10 + 8, $l2);
namespace\__storeF64($l10, ($l3 * $l30) + $l31);
$t312 = namespace\__loadI64($l0 + 2848);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t312 ^ \PHP_INT_MIN)))) { goto B727; }
$l10 = ((namespace\__loadI32($l0 + 2840)) + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l4 + 160, (namespace\__loadI64($l10 + 288)));
namespace\__storeI64($l4 + 168, (namespace\__loadI64($l10 + 296)));
$l26 = (namespace\__loadI64($l10 + 304));
namespace\__storeI64($l4 + 176, $l26);
if ((($l26 > 0))) { goto B978; }
if ((($l26 !== -5764607523034234880))) { goto B977; }
B978:
namespace\f115(($l4 + 160) & 0xFFFFFFFF);
$l26 = (namespace\__loadI64($l4 + 176));
B977:
$t321 = namespace\__loadI32($l4 + 160);
$t322 = namespace\__loadI32($l4 + 164);
$t323 = namespace\__loadI64($l4 + 168);
F338::run($l13, $t321, $t322, $t323, $l26, $l11);
$l26 = (namespace\__loadI64($l0 + 2848));
B946:
if ((!(($l14 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B726; }
if (($addr = $l0 + 2840) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l10 = ($l13 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l10 + 690) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l11 === 0))) { goto B735; }
$l14 = (namespace\__loadI64((($l10 + 376) & 0xFFFFFFFF)));
$t330 = namespace\__loadI64((($l10 + 368) & 0xFFFFFFFF));
if (((((($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $t330) === 0))) { goto B735; }
$l14 = (namespace\__loadI64($l10 + 376));
namespace\__storeI64($l4 + 136, $l14);
namespace\__storeI64($l4 + 128, (namespace\__loadI64($l10 + 368)));
namespace\__storeI64($l4 + 120, (namespace\__loadI64($l10 + 360)));
$l30 = ($l3 * $l30) + $l31;
if ((($l14 > 0))) { goto B1020; }
if ((($l14 !== -5764607523034234880))) { goto B1019; }
B1020:
namespace\f115(($l4 + 120) & 0xFFFFFFFF);
$l13 = (namespace\__loadI32($l0 + 2840));
B1019:
namespace\__storeI328($l4 + 157, $l11);
namespace\__storeI32($l4 + 152, $l2);
namespace\__storeF64($l4 + 144, $l30);
namespace\__storeI328($l4 + 156, (namespace\__loadI328U((($l13 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 689)));
$t339 = namespace\f69(($l0 + 2984) & 0xFFFFFFFF, 40, 1492305251);
namespace\__copy($__bloodpdfEngineM, $t339, ($l4 + 120) & 0xFFFFFFFF, 40);
B735:
$__bloodpdfEngineG0 = ($l4 + 624) & 0xFFFFFFFF;
return;
B734:
namespace\f48(1899007573, 8);
namespace\__trap();
B733:
namespace\f48(746152625, 28);
namespace\__trap();
B732:
namespace\f48(746152625, 38);
namespace\__trap();
B731:
namespace\f48(746152625, 62);
namespace\__trap();
B730:
namespace\f48(746152625, 112);
namespace\__trap();
B729:
namespace\f48(746152625, 121);
namespace\__trap();
B728:
namespace\f48(746152625, 129);
namespace\__trap();
B727:
namespace\f48(746152625, 165);
namespace\__trap();
B726:
namespace\f48(746152625, 174);
namespace\__trap();
}
}
