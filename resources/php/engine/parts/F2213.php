<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2213 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l9 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = (namespace\__loadI328U((($l4 + 109) & 0xFFFFFFFF)));
$l11 = (namespace\__loadI32((($l4 + 104) & 0xFFFFFFFF)));
$l12 = (namespace\__loadF64($l4 + 432));
$l13 = (namespace\__loadI32($l4 + 474));
$t4 = namespace\__loadI32((($l4 + 72) & 0xFFFFFFFF));
$l14 = ((namespace\__loadI328U((($l4 + 77) & 0xFFFFFFFF)))) ? $l13 : $t4;
$t6 = namespace\__loadF64($l4 + 424);
$l15 = $l7 * $t6;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 1097352;
$l20 = (namespace\__loadI64((($l4 + 64) & 0xFFFFFFFF)));
$t8 = namespace\__loadI64((($l4 + 56) & 0xFFFFFFFF));
$l21 = (int)((((($l20 < -6917529027641081856)) ? (((($l20 >> 56) & 255)) & 31) : $t8) === 0));
if (($l21)) { goto B40; }
if ((($l15 <= (0.0)))) { goto B40; }
$l17 = (namespace\__loadI64($l4 + 64));
namespace\__storeI64($l9 + 376, $l17);
namespace\__storeI64($l9 + 368, (namespace\__loadI64($l4 + 56)));
namespace\__storeI64($l9 + 360, (namespace\__loadI64($l4 + 48)));
if ((($l17 > 0))) { goto B57; }
if ((($l17 !== -5764607523034234880))) { goto B56; }
B57:
namespace\f73(($l9 + 360) & 0xFFFFFFFF);
B56:
if (((((F1564::run($l1, $l2, 1, ($l9 + 360) & 0xFFFFFFFF)) & 255) !== 1))) { goto B66; }
$l17 = (namespace\__loadI64($l9 + 376));
goto B65;
B66:
$l16 = (F1564::run($l1, $l2, 4, ($l9 + 360) & 0xFFFFFFFF));
$l17 = (namespace\__loadI64($l9 + 376));
if (((($l16 & 255) === 1))) { goto B65; }
$l16 = 0;
$l18 = 0;
$l19 = 1097352;
if ((($l17 < 1))) { goto B83; }
namespace\f64(($l9 + 360) & 0xFFFFFFFF);
B83:
$l17 = 0;
goto B40;
B65:
$l16 = (namespace\__loadI64($l9 + 368));
$l18 = (namespace\__loadI32($l9 + 364));
$l19 = (namespace\__loadI32($l9 + 360));
B40:
$l10 = ($l10) ? $l13 : $l11;
$l11 = $l14 >> (24 & 31);
namespace\__storeI32($l9 + 336, $l19);
namespace\__storeI32($l9 + 340, $l18);
namespace\__storeI64($l9 + 344, $l16);
namespace\__storeI64($l9 + 352, $l17);
if (((namespace\__loadI328U($l4 + 76)))) { goto B105; }
$l18 = 1;
if (((((($l17 < -6917529027641081856)) ? (((($l17 >> 56) & 255)) & 31) : $l16) !== 0))) { goto B104; }
if (($l21)) { goto B104; }
B105:
$l18 = ((int)(($l11 === 0))) | (((int)(($l15 > (0.0)))) ^ 1);
B104:
$l2 = $l10 >> (24 & 31);
$l7 = $l7 * $l12;
$l19 = 1;
if ((((namespace\__loadI328U($l4 + 108)) !== 1))) { goto B120; }
if ((($l2 === 0))) { goto B120; }
if (((((int)(($l7 > (0.0)))) === 0))) { goto B120; }
if (((((int)(((namespace\__loadF64($l4 + 400)) > (0.0)))) === 0))) { goto B120; }
$l19 = 0;
B120:
$l20 = (namespace\__loadI64($l3 + 16));
$t37 = namespace\__loadI64($l3 + 8);
if (((((($l20 < -6917529027641081856)) ? (((($l20 >> 56) & 255)) & 31) : $t37) === 0))) { goto B141; }
$l12 = (namespace\__loadF64($l4 + 440));
if ((($l12 <= (0.0)))) { goto B141; }
$l1 = 0;
$l22 = 0;
if (((($l18 & $l19) === 0))) { goto B153; }
$l22 = (int)((((($l17 < -6917529027641081856)) ? (((($l17 >> 56) & 255)) & 31) : $l16) === 0));
B153:
$t42 = namespace\__loadI32($l4 + 136);
$t43 = namespace\__loadI64((($l4 + 144) & 0xFFFFFFFF));
$t44 = namespace\__loadI3216U($l4 + 472);
$t45 = namespace\__loadI328U($l4 + 482);
$l21 = (F1173::run($l8, $t42, $t43, $t44, $t45, 100.0));
if (($l18)) { goto B164; }
$l1 = (((F2044::run($l15 * ((float)$l11))) << (24 & 31)) & 0xFFFFFFFF) | ($l14 & 16777215);
B164:
namespace\__storeI32($l9 + 332, $l1);
$l1 = 0;
$l23 = 0;
if (($l19)) { goto B173; }
$l23 = (((F2044::run($l7 * ((float)$l2))) << (24 & 31)) & 0xFFFFFFFF) | ($l10 & 16777215);
$l1 = 1;
B173:
$l7 = 0.0;
$t52 = (namespace\f63(1244064, ($l4 + 184) & 0xFFFFFFFF));
if ($t52 === 0) { goto B138; } elseif ($t52 === 1) { goto B137; } elseif ($t52 === 2) { goto B136; } elseif ($t52 === 3) { goto B140; } elseif ($t52 === 4) { goto B140; } elseif ($t52 === 5) { goto B139; } elseif ($t52 === 6) { goto B139; } elseif ($t52 === 7) { goto B139; } elseif ($t52 === 8) { goto B135; } else { goto B134; }
B141:
$l7 = 0.0;
$l4 = 0;
if ((($l17 < 1))) { goto B133; }
namespace\f64(($l9 + 336) & 0xFFFFFFFF);
goto B133;
B140:
$l7 = (F116::run($l8, $l21, $l12));
goto B134;
B139:
$l7 = (F117::run($l8, $l21, $l12));
goto B134;
B138:
$l7 = (F1725::run($l8, $l21, $l12)) * (0.5);
goto B134;
B137:
$t57 = F116::run($l8, $l21, $l12);
$t58 = F117::run($l8, $l21, $l12);
$l7 = ($t57 + $t58) * (0.5);
goto B134;
B136:
$l7 = (F116::run($l8, $l21, $l12)) * (0.8);
goto B134;
B135:
$l7 = (F116::run($l8, $l21, $l12)) * (0.5);
B134:
if (((((int)(((\abs((namespace\__loadF64($l4 + 8)))) < (1.0E-5)))) === 0))) { goto B217; }
if (((((int)(((\abs((namespace\__loadF64($l4 + 16)))) < (1.0E-5)))) === 0))) { goto B217; }
$l24 = (namespace\__loadF64($l4));
if (((((int)(($l24 > (0.0)))) === 0))) { goto B217; }
$t67 = namespace\__loadF64($l4 + 24);
if (((((int)(((\abs(($l24 - $t67))) < (1.0E-5)))) === 0))) { goto B217; }
$l25 = $l6 + $l7;
F912::run($l9, $l4, $l5, $l25);
$l26 = 1;
$l27 = 0;
$l7 = (namespace\__loadF64($l9 + 8));
$l28 = (namespace\__loadF64($l9));
goto B216;
B217:
$l26 = 0;
$l27 = 1;
$l24 = 1.0;
$l28 = $l5;
$l25 = $l6 + $l7;
$l7 = $l25;
B216:
$l6 = $l12 * $l24;
if (((((int)(($l6 <= (0.05)))) === 0))) { goto B248; }
$l7 = 0.0;
$l4 = 0;
if ((($l17 < 1))) { goto B133; }
namespace\f64(($l9 + 336) & 0xFFFFFFFF);
goto B133;
B248:
$l29 = (namespace\__loadF64($l4 + 448));
$l30 = (namespace\__loadF64($l4 + 456));
$t75 = namespace\__loadI328U($l4 + 483);
$t76 = namespace\__loadI328U($l4 + 484);
F1313::run(($l9 + 16) & 0xFFFFFFFF, $l8, $l21, $l3, $l6, ($l9 + 332) & 0xFFFFFFFF, $l28, $l7, $l24 * $l29, $l24 * $l30, $t75, $t76);
$l31 = (namespace\__loadF64($l9 + 272));
$l32 = 0.0;
if ((($l29 < (0.0)))) { goto B270; }
$l33 = $l31;
if (((((int)(($l30 < (0.0)))) === 0))) { goto B269; }
B270:
$l17 = 0;
namespace\__storeI64($l9 + 440, 0);
namespace\__storeI64($l9 + 448, 0);
namespace\__storeI64($l9 + 456, 0);
$l34 = 0;
$l35 = 0;
$l36 = (namespace\__loadI64($l9 + 168));
if ((($l36 !== 0))) { goto B283; }
namespace\__storeI64($l9 + 432, 0);
$t82 = namespace\__loadI32($l9 + 136);
$l16 = (namespace\__loadI64($l9 + 152));
$l3 = (int)(($l16 < -6917529027641081856));
namespace\__storeI32($l9 + 416, ($l3) ? (($l9 + 136) & 0xFFFFFFFF) : $t82);
$t84 = namespace\__loadI64($l9 + 144);
namespace\__storeI64($l9 + 424, ($l3) ? (((($l16 >> 56) & 255)) & 31) : $t84);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (F719::run(($l9 + 416) & 0xFFFFFFFF));
if ((($l3 === 1114112))) { goto B296; }
namespace\__storeI32((namespace\f74(($l9 + 440) & 0xFFFFFFFF, 4, 579217643)), $l3);
continue 1;
}
B296:
$l34 = (namespace\__loadI32($l9 + 440));
$l36 = (namespace\__loadI64($l9 + 168));
$l35 = (namespace\__loadI64($l9 + 448));
B283:
$l37 = (\is_int($v64 = $l36 + $l35) ? $v64 : namespace\__add64($l36, $l35));
$l38 = (namespace\__loadI32($l8 + 24));
$l39 = (namespace\__loadI64($l8 + 32));
$l18 = 0;
$l3 = $l34;
$l10 = 0;
$l33 = 0.0;
$l32 = 0.0;
$l7 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l37 === $l17))) { goto B338; }
if ((((namespace\__loadI64($l9 + 168)) === 0))) { goto B337; }
if (((($l17 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B336; }
namespace\f48(289608821, 56);
namespace\__trap();
B338:
if ((((namespace\__loadI64($l9 + 456)) === 0))) { goto B269; }
namespace\f85($l34);
goto B269;
B337:
if ((!(($l17 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B334; }
$t100 = namespace\__loadI32($l9 + 296);
$t101 = namespace\__loadI32($l3);
$l29 = (namespace\__loadF64($l9 + 248));
$l6 = (F1305::run($l8, $t100, $t101, $l29, 1, 0));
$l2 = $l3;
goto B335;
B336:
$l2 = (namespace\__loadI32($l9 + 296));
$l21 = ((namespace\__loadI32($l9 + 160)) + $l18) & 0xFFFFFFFF;
$t106 = namespace\__loadI3216U($l21);
F1379::run(($l9 + 360) & 0xFFFFFFFF, $l8, $l2, $t106);
$l20 = $l2;
$l16 = (\is_int($v64 = $l20 + -14) ? $v64 : namespace\__add64($l20, -14));
if (((($l20 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B326; }
if ((!(($l16 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B333; }
$l2 = ($l38 + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF;
$t109 = namespace\__loadI64((($l2 + 1216) & 0xFFFFFFFF));
$l21 = (namespace\__loadI3216U($l21));
if ((!(($l21 ^ \PHP_INT_MIN) < ($t109 ^ \PHP_INT_MIN)))) { goto B332; }
$t112 = namespace\__loadF64($l9 + 368);
$t113 = namespace\__loadI328U($l9 + 360);
$l29 = (namespace\__loadF64($l9 + 248));
$l6 = namespace\__fdiv((((($t113 === 1)) ? $t112 : (0.0)) * $l29), (1000.0));
$l2 = ((namespace\__loadI32((($l2 + 1208) & 0xFFFFFFFF))) + (($l21 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
B335:
$l2 = (int)(((namespace\__loadI32($l2)) === 32));
if (($l2)) { goto B329; }
if ((($l32 < $l7))) { goto B331; }
if ((($l7 != $l7))) { goto B331; }
$l30 = $l7;
if ((($l32 != $l7))) { goto B330; }
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) | (\unpack('q', \pack('e', $l32))[1]))))[1];
goto B330;
B334:
namespace\f48(289608821, 41);
namespace\__trap();
B333:
namespace\f48(289608821, 70);
namespace\__trap();
B332:
namespace\f48(289608821, 70);
namespace\__trap();
B331:
$l30 = $l32;
B330:
$l28 = $l7 + $l6;
if ((($l33 > $l28))) { goto B417; }
if ((($l28 != $l28))) { goto B417; }
if ((($l33 == $l28))) { goto B423; }
$l33 = $l28;
goto B417;
B423:
$l33 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l28))[1]) & (\unpack('q', \pack('e', $l33))[1]))))[1];
B417:
$l32 = $l30;
B329:
$l28 = 0.0;
$t124 = namespace\__loadI64($l9 + 192);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t124 ^ \PHP_INT_MIN)))) { goto B434; }
$t127 = namespace\__loadF64((((namespace\__loadI32($l9 + 184)) + $l10) & 0xFFFFFFFF));
$l28 = namespace\__fdiv(($l29 * $t127), (1000.0));
B434:
$t128 = namespace\__loadF64($l9 + 256);
$t129 = namespace\__loadF64($l9 + 264);
$l7 = $l7 + ((($l6 + $l28) + $t128) + (($l2) ? $t129 : (0.0)));
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
$l18 = ($l18 + 2) & 0xFFFFFFFF;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
B326:
namespace\f45(289608821, 75);
namespace\__trap();
B269:
$l17 = ($l23 << (8 & 63)) | $l1;
$l3 = (namespace\__loadI328U($l4 + 488));
if (((($l27 & $l3) === 1))) { goto B457; }
$l28 = ($l3) ? (0.75) : $l24;
goto B456;
B457:
$l6 = 1.0E-6;
$l7 = (F2046::run($l4));
if ((($l7 < (1.0E-6)))) { goto B466; }
if ((($l7 != $l7))) { goto B466; }
$l6 = $l7;
if ((($l7 != (1.0E-6)))) { goto B466; }
$l6 = 1.0E-6;
B466:
$l28 = namespace\__fdiv((0.75), $l6);
B456:
$l3 = ($l0 + 320) & 0xFFFFFFFF;
$l18 = ($l0 + 8) & 0xFFFFFFFF;
$l7 = namespace\__fdiv($l31, $l24);
namespace\__storeI6432($l9 + 304, $l17);
namespace\__storeI648((($l9 + 308) & 0xFFFFFFFF), (($l17 >> 32) & 4294967295));
$l6 = 0.0;
if (($l19)) { goto B486; }
$t137 = namespace\__loadF64($l4 + 400);
$l6 = $l28 * $t137;
B486:
namespace\__storeF64($l9 + 280, $l6);
namespace\__storeI328($l9 + 317, (namespace\__loadI328U($l4 + 480)));
namespace\__storeI328($l9 + 318, (namespace\__loadI328U($l4 + 489)));
namespace\__copy($__bloodpdfEngineM, $l18, ($l9 + 16) & 0xFFFFFFFF, 312);
namespace\__copy($__bloodpdfEngineM, $l3, $l4, 48);
namespace\__storeI328($l0 + 464, $l26);
namespace\__storeI32($l0 + 456, $l13);
namespace\__storeF64($l0 + 432, $l7);
namespace\__storeF64($l0 + 424, $l25);
namespace\__storeF64($l0 + 416, $l5);
namespace\__storeF64($l0 + 408, $l24);
namespace\__storeF64($l0 + 440, $l12);
namespace\__storeF64($l0 + 400, namespace\__fdiv($l33, $l24));
namespace\__storeF64($l0 + 392, namespace\__fdiv($l32, $l24));
namespace\__storeI32($l0 + 460, ($l11) ? $l14 : 4278190080);
namespace\__storeI328($l0 + 465, $l22);
namespace\__storeF64($l0 + 448, $l15);
namespace\__storeI64($l0 + 368, (namespace\__loadI64($l9 + 336)));
namespace\__storeI64($l0 + 376, (namespace\__loadI64($l9 + 344)));
namespace\__storeI64($l0 + 384, (namespace\__loadI64($l9 + 352)));
$l4 = 1;
B133:
namespace\__storeF64($l0 + 472, $l7);
namespace\__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l9 + 464) & 0xFFFFFFFF;
}
}
