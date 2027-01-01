<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1545 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 688) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
if ((((namespace\__loadI328U($l3 + 3057)) !== 1))) { goto B33; }
$t2 = namespace\__loadI328U($l3 + 3055);
$l5 = 44 >> ($t2 & 31);
B33:
$l6 = (namespace\__loadI328U($l3 + 3053));
if (($l6)) { goto B41; }
$l7 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l4 + 496, $l7);
namespace\__storeI64($l4 + 488, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l4 + 480, (namespace\__loadI64($l2)));
if ((($l7 > 0))) { goto B53; }
if ((($l7 !== -5764607523034234880))) { goto B40; }
B53:
namespace\f73(($l4 + 480) & 0xFFFFFFFF);
goto B40;
B41:
F923::run(($l4 + 96) & 0xFFFFFFFF, $l2, $l6, 1245680);
namespace\__storeI64($l4 + 496, (namespace\__loadI64($l4 + 112)));
namespace\__storeI64($l4 + 488, (namespace\__loadI64($l4 + 104)));
namespace\__storeI64($l4 + 480, (namespace\__loadI64($l4 + 96)));
B40:
namespace\__storeI64($l4 + 680, (namespace\__loadI64($l4 + 496)));
namespace\__storeI64($l4 + 672, (namespace\__loadI64($l4 + 488)));
namespace\__storeI64($l4 + 664, (namespace\__loadI64($l4 + 480)));
if (((($l5 & 1) === 0))) { goto B78; }
$l8 = (namespace\__loadI328U($l3 + 3055));
F1372::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 664) & 0xFFFFFFFF, $l8);
$l7 = (namespace\__loadI64($l4 + 64));
$l9 = (namespace\__loadI64($l4 + 56));
$l2 = (namespace\__loadI32($l4 + 52));
$l6 = (namespace\__loadI32($l4 + 48));
if ((((namespace\__loadI64($l4 + 680)) >= 1))) { goto B77; }
goto B76;
B78:
$l8 = (namespace\__loadI328U($l3 + 3055));
$t25 = namespace\__loadF64($l3 + 2848);
F1373::run(($l4 + 72) & 0xFFFFFFFF, ($l4 + 664) & 0xFFFFFFFF, $l8, $t25);
$l7 = (namespace\__loadI64($l4 + 88));
$l9 = (namespace\__loadI64($l4 + 80));
$l2 = (namespace\__loadI32($l4 + 76));
$l6 = (namespace\__loadI32($l4 + 72));
if ((((namespace\__loadI64($l4 + 680)) < 1))) { goto B76; }
B77:
namespace\f64(($l4 + 664) & 0xFFFFFFFF);
B76:
namespace\__storeI32($l4 + 640, $l6);
namespace\__storeI32($l4 + 644, $l2);
namespace\__storeI64($l4 + 648, $l9);
namespace\__storeI64($l4 + 656, $l7);
if (((((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $l9) !== 0))) { goto B120; }
if ((($l7 < 1))) { goto B123; }
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
B123:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 40);
goto B119;
B120:
$l10 = (F1374::run($l1, $l3));
if (((($l5 & 1) === 0))) { goto B133; }
if (((((namespace\f322(($l4 + 640) & 0xFFFFFFFF, 1234136)) & 1) === 0))) { goto B133; }
$l11 = (namespace\__loadF64($l3 + 2848));
F1240::run(($l4 + 456) & 0xFFFFFFFF, ($l4 + 640) & 0xFFFFFFFF, 10);
if ((((namespace\__loadI64($l4 + 656)) < 1))) { goto B142; }
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
B142:
$l12 = 0.0;
$l13 = 0;
$l14 = (namespace\__loadI64($l4 + 472));
$l15 = (namespace\__loadI64($l4 + 464));
$l16 = (namespace\__loadI32($l4 + 456));
$l17 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l15))) { goto B160; }
$l5 = ($l16 + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64($l5 + 16));
$t46 = namespace\__loadI64($l5 + 8);
$l18 = (($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t46;
$l19 = 0.0;
$l7 = 0;
goto B159;
B160:
namespace\f325($l16, $l15, $l14);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, $l17);
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI328($l0 + 32, 0);
namespace\__storeF64($l0, ((($l8 & 255) === 2)) ? $l17 : $l12);
goto B119;
B159:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = $l7;
$l2 = ($l20 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = $l7;
if ((($l18 === $l9))) { goto B184; }
$l7 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$t48 = namespace\__loadI32($l5);
$l6 = (((((namespace\__loadI64($l5 + 16)) < -6917529027641081856)) ? $l5 : $t48) + $l2) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l6)) !== 9))) { continue 1; }
break;
}
if ((!(($l20 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B200; }
namespace\f564(($l4 + 24) & 0xFFFFFFFF, $l5, $l20, $l9, 1, 2881453821);
namespace\__storeI64($l4 + 632, (namespace\__loadI64($l4 + 40)));
namespace\__storeI64($l4 + 624, (namespace\__loadI64($l4 + 32)));
namespace\__storeI64($l4 + 616, (namespace\__loadI64($l4 + 24)));
$l21 = (F1628::run($l1, $l10, $l3, ($l4 + 616) & 0xFFFFFFFF));
$l19 = $l19 + $l21;
if ((($l12 > $l21))) { goto B200; }
if ((($l21 != $l21))) { goto B200; }
if ((($l12 == $l21))) { goto B217; }
$l12 = $l21;
goto B200;
B217:
$l12 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l21))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1];
B200:
if (((((int)(($l11 > (0.001)))) === 0))) { continue 1; }
$l19 = $l11 * ((\floor((namespace\__fdiv(($l19 + (0.001)), $l11)))) + (1.0));
continue 1;
B184:
break;
}
if ((!(($l20 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B232; }
namespace\f564($l4, $l5, $l20, $l18, 1, 2881453821);
namespace\__storeI64($l4 + 608, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l4 + 600, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l4 + 592, (namespace\__loadI64($l4)));
$l21 = (F1628::run($l1, $l10, $l3, ($l4 + 592) & 0xFFFFFFFF));
$l19 = $l19 + $l21;
if ((($l12 > $l21))) { goto B232; }
if ((($l21 != $l21))) { goto B232; }
if ((($l12 == $l21))) { goto B249; }
$l12 = $l21;
goto B232;
B249:
$l12 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l21))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1];
B232:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
if ((($l17 > $l19))) { continue 1; }
if ((($l19 != $l19))) { continue 1; }
$l17 = (($l17 == $l19)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l17))[1]))))[1]) : $l19;
continue 1;
}
B133:
$t71 = (($l8 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t71 === 0) { goto B268; } elseif ($t71 === 1) { goto B267; } else { goto B266; }
B268:
$l19 = (F1628::run($l1, $l10, $l3, ($l4 + 640) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l4 + 656)) < 1))) { goto B274; }
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
B274:
if ((($l10 < 14))) { goto B280; }
$t76 = namespace\__loadI64($l1 + 32);
if ((!namespace\__ltu64(((($l10 + 4294967282) & 0xFFFFFFFF)), $t76))) { goto B280; }
$l19 = (($l19 <= (0.0))) ? $l19 : ((\ceil((($l19 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
B280:
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, $l19);
namespace\__storeF64($l0, $l19);
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI328($l0 + 32, 0);
goto B119;
B267:
F1240::run(($l4 + 568) & 0xFFFFFFFF, ($l4 + 640) & 0xFFFFFFFF, 10);
if ((((namespace\__loadI64($l4 + 656)) < 1))) { goto B296; }
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
B296:
$l12 = 0.0;
$l7 = 0;
$l2 = (namespace\__loadI32($l4 + 568));
$l9 = (namespace\__loadI64($l4 + 576));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ($l2 + (namespace\__mul32((($l7 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l7))) { goto B311; }
$l19 = (F1628::run($l1, $l10, $l3, $l5));
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
if ((($l12 > $l19))) { continue 1; }
if ((($l19 != $l19))) { continue 1; }
break;
}
$l12 = (($l12 == $l19)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1]) : $l19;
continue 1;
B311:
break;
}
$t86 = namespace\__loadI64($l4 + 584);
namespace\f325($l2, $l9, $t86);
if ((($l10 < 14))) { goto B333; }
$t88 = namespace\__loadI64($l1 + 32);
if ((!namespace\__ltu64(((($l10 + 4294967282) & 0xFFFFFFFF)), $t88))) { goto B333; }
$l12 = (($l12 <= (0.0))) ? $l12 : ((\ceil((($l12 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
B333:
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, $l12);
namespace\__storeF64($l0, $l12);
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI328($l0 + 32, 0);
goto B119;
B266:
$l22 = -1.0;
$l15 = 0;
$l23 = 0;
$l24 = 0.0;
$l17 = 0.0;
$l12 = 0.0;
$l21 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = (namespace\__loadI64($l4 + 656));
$t91 = namespace\__loadI64($l4 + 648);
$l5 = (int)(($l7 < -6917529027641081856));
$l9 = ($l5) ? (((($l7 >> 56) & 255)) & 31) : $t91;
if (((($l9 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B364; }
$l7 = (F2348::run(($l4 + 640) & 0xFFFFFFFF, $l15, 10));
if (((($l7 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B361; }
if (((($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B361; }
$t96 = namespace\__loadI32($l4 + 640);
$l5 = ($l5) ? (($l4 + 640) & 0xFFFFFFFF) : $t96;
if ((($l15 === $l9))) { goto B380; }
$t98 = namespace\__loadI328S((($l5 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t98 >= 0x80000000 ? $t98 - 0x100000000 : $t98) <= namespace\__s32(4294967231)))) { goto B360; }
B380:
$l25 = (int)(($l7 === $l9));
if (($l25)) { goto B387; }
$t101 = namespace\__loadI328S((($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t101 >= 0x80000000 ? $t101 - 0x100000000 : $t101) <= namespace\__s32(4294967231)))) { goto B359; }
B387:
namespace\__storeI64($l4 + 448, -5764607523034234880);
namespace\__storeI32($l4 + 436, 0);
$l18 = (\is_int($v64 = $l7 - $l15) ? $v64 : namespace\__sub64($l7, $l15));
namespace\__storeI64($l4 + 440, $l18);
$l5 = ($l5 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI32($l4 + 432, $l5);
$l26 = (F1376::run($l1, $l10, ($l4 + 432) & 0xFFFFFFFF)) & 1;
if ((($l26 === 0))) { goto B363; }
namespace\__storeI64($l4 + 400, -5764607523034234880);
namespace\__storeI64($l4 + 392, $l18);
namespace\__storeI32($l4 + 388, 0);
namespace\__storeI32($l4 + 384, $l5);
$t105 = namespace\__loadF64($l3 + 2808);
$t106 = namespace\__loadF64($l3 + 2824);
$t107 = namespace\__loadI328U($l3 + 3102);
$t108 = namespace\__loadI328U($l3 + 3103);
$l19 = (F1187::run($l1, $l10, ($l4 + 384) & 0xFFFFFFFF, $t105, $t106, $t107, $t108));
goto B362;
B364:
if ((($l7 < 1))) { goto B417; }
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
B417:
if ((($l10 < 14))) { goto B422; }
$t112 = namespace\__loadI64($l1 + 32);
if ((!namespace\__ltu64(((($l10 + 4294967282) & 0xFFFFFFFF)), $t112))) { goto B422; }
$l21 = (($l21 <= (0.0))) ? $l21 : ((\ceil((($l21 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
B422:
namespace\__storeF64($l0 + 24, $l24);
namespace\__storeF64($l0 + 16, $l17);
namespace\__storeF64($l0 + 8, $l21);
namespace\__storeF64($l0, $l12);
namespace\__storeI328($l0 + 32, $l23 & 1);
goto B119;
B363:
namespace\__storeI64($l4 + 424, -5764607523034234880);
namespace\__storeI64($l4 + 416, $l18);
namespace\__storeI32($l4 + 412, 0);
namespace\__storeI32($l4 + 408, $l5);
$l19 = (F1628::run($l1, $l10, $l3, ($l4 + 408) & 0xFFFFFFFF));
B362:
if ((($l21 > $l19))) { goto B358; }
if ((($l19 != $l19))) { goto B358; }
$l11 = $l19;
if ((($l21 != $l19))) { goto B357; }
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l21))[1]))))[1];
goto B357;
B361:
namespace\f48(1440726910, 290);
namespace\__trap();
B360:
namespace\f52(1440726910, 290);
namespace\__trap();
B359:
namespace\f52(1440726910, 290);
namespace\__trap();
B358:
$l11 = $l21;
B357:
$l14 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l2 = (F1627::run($l5, $l18));
if (((namespace\__loadI328U($l3 + 3067)))) { goto B469; }
if (((namespace\__loadI328U($l3 + 3062)))) { goto B469; }
$l27 = 0;
$l28 = $l2 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = $l27;
if (((($l18 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B468; }
namespace\__storeI64($l4 + 328, -5764607523034234880);
namespace\__storeI64($l4 + 320, $l18);
namespace\__storeI32($l4 + 316, 0);
namespace\__storeI32($l4 + 312, $l5);
$l9 = (F2348::run(($l4 + 312) & 0xFFFFFFFF, $l7, 32));
if (((($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B478; }
if (((($l18 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B478; }
if ((($l7 === $l18))) { goto B496; }
$t128 = namespace\__loadI328S((($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t128 >= 0x80000000 ? $t128 - 0x100000000 : $t128) <= namespace\__s32(4294967231)))) { goto B479; }
B496:
$l2 = (int)(($l9 === $l18));
if (($l2)) { goto B503; }
$t131 = namespace\__loadI328S((($l5 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t131 >= 0x80000000 ? $t131 - 0x100000000 : $t131) <= namespace\__s32(4294967231)))) { goto B480; }
B503:
$l27 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
if ((($l9 === $l7))) { continue 1; }
$l29 = $l7 | $l15;
$l9 = (\is_int($v64 = $l9 - $l7) ? $v64 : namespace\__sub64($l9, $l7));
$l6 = ($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = 0;
$l30 = ($l2 & $l25) ^ 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l13 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { continue 2; }
$l7 = ($l28) ? $l9 : $l13;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B530; }
namespace\__storeI64($l4 + 304, -5764607523034234880);
namespace\__storeI64($l4 + 296, $l9);
namespace\__storeI32($l4 + 292, 0);
namespace\__storeI32($l4 + 288, $l6);
F159::run(($l4 + 536) & 0xFFFFFFFF, ($l4 + 288) & 0xFFFFFFFF, $l7);
$l20 = (namespace\__loadI64($l4 + 544));
$l2 = (namespace\__loadI32($l4 + 536));
if ((($l2 === 8212))) { goto B549; }
if ((($l2 !== 173))) { goto B548; }
if (((namespace\__loadI328U($l3 + 3064)))) { goto B548; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B527; }
$l16 = 1;
if ((($l22 < (0.0)))) { goto B547; }
$l2 = $l8;
$l31 = $l22;
goto B528;
B549:
namespace\__storeI64($l4 + 280, -5764607523034234880);
namespace\__storeI64($l4 + 272, $l9);
namespace\__storeI32($l4 + 268, 0);
namespace\__storeI32($l4 + 264, $l6);
if (((F1354::run(($l4 + 264) & 0xFFFFFFFF, $l7, $l13)) & 1)) { goto B530; }
B548:
$l16 = (namespace\__loadI328U($l3 + 3063));
if ((((($l2 + 4294963643) & 0xFFFFFFFF) < 4294967291))) { goto B581; }
if (($l16 & 1)) { goto B581; }
if ((($l8 === 3660))) { goto B580; }
if (((($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B530; }
goto B580;
B581:
if (($l16 & 1)) { goto B579; }
B580:
if (((F160::run($l2)) & 1)) { goto B578; }
goto B545;
B579:
if ((((($l2 + 4294955007) & 0xFFFFFFFF) < 2))) { goto B578; }
if ((($l2 !== 65292))) { goto B545; }
B578:
if ((!(($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B605; }
if (((((F163::run($l2)) & 1) === 0))) { goto B530; }
B605:
$l20 = (\is_int($v64 = $l7 + $l20) ? $v64 : namespace\__add64($l7, $l20));
if (((($l20 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B543; }
if (((F161::run($l2)) & 1)) { goto B546; }
if ((!(($l20 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B546; }
namespace\__storeI64($l4 + 256, -5764607523034234880);
namespace\__storeI64($l4 + 248, $l9);
namespace\__storeI32($l4 + 244, 0);
namespace\__storeI32($l4 + 240, $l6);
F159::run(($l4 + 520) & 0xFFFFFFFF, ($l4 + 240) & 0xFFFFFFFF, $l20);
$l16 = (namespace\__loadI32($l4 + 520));
if ((($l16 === 8288))) { goto B546; }
$l7 = $l20;
if (((F163::run($l16)) & 1)) { goto B544; }
$l7 = $l20;
goto B529;
B547:
$l2 = $l8;
$t167 = namespace\__loadF64($l3 + 2808);
$t168 = namespace\__loadF64($l3 + 2824);
$t169 = namespace\__loadI328U($l3 + 3102);
$t170 = namespace\__loadI328U($l3 + 3103);
$l31 = (F1187::run($l1, $l10, 1233992, $t167, $t168, $t169, $t170));
$l22 = $l31;
goto B528;
B546:
$l7 = $l20;
goto B544;
B545:
$l20 = (\is_int($v64 = $l7 + $l20) ? $v64 : namespace\__add64($l7, $l20));
if (((($l20 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B543; }
$l7 = $l20;
B544:
if ((((($l2 + 4294959085) & 0xFFFFFFFF) < 2))) { goto B655; }
if ((($l2 === 45))) { goto B654; }
$l8 = $l2;
if ((($l2 !== 63))) { continue 1; }
B655:
namespace\__storeI64($l4 + 232, -5764607523034234880);
namespace\__storeI64($l4 + 224, $l9);
namespace\__storeI32($l4 + 220, 0);
namespace\__storeI32($l4 + 216, $l6);
$l8 = $l2;
if (((((F1353::run(($l4 + 216) & 0xFFFFFFFF, $l7)) & 1) === 0))) { continue 1; }
goto B529;
B654:
$l20 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
if (((($l7 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B531; }
namespace\__storeI64($l4 + 208, -5764607523034234880);
namespace\__storeI64($l4 + 200, $l9);
namespace\__storeI32($l4 + 196, 0);
namespace\__storeI32($l4 + 192, $l6);
$l8 = 45;
$l2 = 45;
if (((((F1375::run(($l4 + 192) & 0xFFFFFFFF, $l13, $l20)) & 1) === 0))) { continue 1; }
goto B529;
B543:
break;
}
namespace\f45(1440726910, 551);
namespace\__trap();
B531:
namespace\f45(1440726910, 610);
namespace\__trap();
B530:
$l2 = $l8;
B529:
if (((($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B698; }
$l20 = 0;
goto B525;
B698:
$l31 = 0.0;
$l16 = 0;
B528:
$l21 = $l19;
$l20 = (\is_int($v64 = $l7 - $l13) ? $v64 : namespace\__sub64($l7, $l13));
if ((($l20 === $l18))) { goto B716; }
$l8 = ((int)((($l7 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) | ((int)((($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))));
if (($l26)) { goto B721; }
if (($l8)) { goto B710; }
$l2 = ($l6 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t185 = namespace\__loadI328S($l2);
if (((($t185 >= 0x80000000 ? $t185 - 0x100000000 : $t185) <= namespace\__s32(4294967231)))) { goto B715; }
if ((($l7 === $l9))) { goto B730; }
$t188 = namespace\__loadI328S((($l6 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t188 >= 0x80000000 ? $t188 - 0x100000000 : $t188) <= namespace\__s32(4294967231)))) { goto B714; }
B730:
namespace\__storeI64($l4 + 184, -5764607523034234880);
namespace\__storeI64($l4 + 176, $l20);
namespace\__storeI32($l4 + 172, 0);
namespace\__storeI32($l4 + 168, $l2);
$l21 = (F1628::run($l1, $l10, $l3, ($l4 + 168) & 0xFFFFFFFF));
goto B716;
B721:
if (($l8)) { goto B713; }
$l8 = ($l6 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t192 = namespace\__loadI328S($l8);
if (((($t192 >= 0x80000000 ? $t192 - 0x100000000 : $t192) <= namespace\__s32(4294967231)))) { goto B712; }
if ((($l7 === $l9))) { goto B751; }
$t195 = namespace\__loadI328S((($l6 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t195 >= 0x80000000 ? $t195 - 0x100000000 : $t195) <= namespace\__s32(4294967231)))) { goto B711; }
B751:
namespace\__storeI64($l4 + 160, -5764607523034234880);
namespace\__storeI64($l4 + 152, $l20);
namespace\__storeI32($l4 + 148, 0);
namespace\__storeI32($l4 + 144, $l8);
$l32 = (namespace\__loadF64($l3 + 2808));
$t198 = namespace\__loadF64($l3 + 2824);
$t199 = namespace\__loadI328U($l3 + 3102);
$t200 = namespace\__loadI328U($l3 + 3103);
$l21 = (F1187::run($l1, $l10, ($l4 + 144) & 0xFFFFFFFF, $l32, $t198, $t199, $t200));
if (($l16)) { goto B716; }
if ((($l2 === 0))) { goto B716; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B716; }
namespace\__storeI64($l4 + 136, -5764607523034234880);
namespace\__storeI64($l4 + 128, $l9);
namespace\__storeI32($l4 + 124, 0);
namespace\__storeI32($l4 + 120, $l6);
F159::run(($l4 + 504) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF, $l7);
$t205 = namespace\__loadI32($l4 + 504);
$t206 = F94::run($l1, $l10, $l2, $t205, $l32);
$l21 = $l21 + $t206;
B716:
$l21 = $l31 + $l21;
if ((($l12 > $l21))) { goto B709; }
if ((($l21 != $l21))) { goto B709; }
$l31 = $l21;
if ((($l12 != $l21))) { goto B708; }
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l21))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1];
goto B708;
B715:
namespace\f52(1440726910, 706);
namespace\__trap();
B714:
namespace\f52(1440726910, 706);
namespace\__trap();
B713:
namespace\f48(1440726910, 665);
namespace\__trap();
B712:
namespace\f52(1440726910, 665);
namespace\__trap();
B711:
namespace\f52(1440726910, 665);
namespace\__trap();
B710:
namespace\f48(1440726910, 706);
namespace\__trap();
B709:
$l31 = $l12;
B708:
$l17 = ((($l29 | $l13) === 0)) ? $l21 : $l17;
if ((((int)(($l7 !== $l9))) | $l30)) { goto B816; }
$l7 = (namespace\__loadI64($l4 + 656));
$t212 = namespace\__loadI64($l4 + 648);
$l23 = ((int)(($l13 === 0))) & ((int)(($l9 === ((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t212))));
if ((($l16 === 0))) { goto B823; }
$l12 = $l31;
$l24 = $l21;
$l7 = $l9;
goto B527;
B823:
$l20 = 0;
$l12 = $l31;
$l24 = $l21;
$l7 = $l9;
goto B525;
B816:
if ((($l16 === 0))) { goto B526; }
$l12 = $l31;
B527:
$l20 = 2;
goto B525;
B526:
$l20 = 0;
$l12 = $l31;
B525:
$l13 = (\is_int($v64 = $l7 + $l20) ? $v64 : namespace\__add64($l7, $l20));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
break;
}
namespace\f45(1440726910, 750);
namespace\__trap();
B480:
namespace\f52(1440726910, 403);
namespace\__trap();
B479:
namespace\f52(1440726910, 403);
namespace\__trap();
B478:
namespace\f48(1440726910, 403);
namespace\__trap();
B469:
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l7 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B468; }
namespace\__storeI64($l4 + 376, -5764607523034234880);
namespace\__storeI64($l4 + 368, $l18);
namespace\__storeI32($l4 + 364, 0);
namespace\__storeI32($l4 + 360, $l5);
F159::run(($l4 + 552) & 0xFFFFFFFF, ($l4 + 360) & 0xFFFFFFFF, $l7);
$t217 = namespace\__loadI64($l4 + 560);
$l9 = (\is_int($v64 = $l7 + $t217) ? $v64 : namespace\__add64($l7, $t217));
if (((($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B879; }
if (((($l18 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B869; }
$l2 = ($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t220 = namespace\__loadI328S($l2);
if (((($t220 >= 0x80000000 ? $t220 - 0x100000000 : $t220) <= namespace\__s32(4294967231)))) { goto B868; }
if ((($l9 === $l18))) { goto B890; }
$t223 = namespace\__loadI328S((($l5 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t223 >= 0x80000000 ? $t223 - 0x100000000 : $t223) <= namespace\__s32(4294967231)))) { goto B867; }
B890:
namespace\__storeI64($l4 + 352, -5764607523034234880);
namespace\__storeI32($l4 + 340, 0);
namespace\__storeI32($l4 + 336, $l2);
namespace\__storeI64($l4 + 344, (\is_int($v64 = $l9 - $l7) ? $v64 : namespace\__sub64($l9, $l7)));
$l7 = $l9;
$l19 = (F1628::run($l1, $l10, $l3, ($l4 + 336) & 0xFFFFFFFF));
if ((($l12 > $l19))) { continue 1; }
$l7 = $l9;
if ((($l19 != $l19))) { continue 1; }
$l12 = (($l12 == $l19)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1]) : $l19;
$l7 = $l9;
continue 1;
B879:
break;
}
namespace\f45(1440726910, 375);
namespace\__trap();
B869:
namespace\f48(1440726910, 372);
namespace\__trap();
B868:
namespace\f52(1440726910, 372);
namespace\__trap();
B867:
namespace\f52(1440726910, 372);
namespace\__trap();
B468:
$l15 = $l14;
$l21 = $l11;
continue 1;
}
B119:
$__bloodpdfEngineG0 = ($l4 + 688) & 0xFFFFFFFF;
}
}
