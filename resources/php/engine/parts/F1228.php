<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1228 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l9 = ($__bloodpdfEngineG0 - 800) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = 0;
$t0 = namespace\__loadI64($l1 + 2432);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B25; }
$l10 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B25:
$t4 = namespace\__loadI64($l1 + 736);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B34; }
$l11 = ((namespace\__loadI32($l1 + 728)) + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = (F1723::run($l2, $l11));
$t8 = namespace\__loadF64($l11 + 2808);
F1724::run(($l9 + 408) & 0xFFFFFFFF, ($l1 + 2496) & 0xFFFFFFFF, $l3, $l2, $l12, $t8);
if (((namespace\__loadI328U($l9 + 456)))) { goto B44; }
F324::run(($l1 + 4368) & 0xFFFFFFFF, 1051377, 0, 65, 0);
B44:
F143::run(($l9 + 376) & 0xFFFFFFFF, $l11, $l4);
F144::run(($l9 + 344) & 0xFFFFFFFF, $l11);
F551::run(($l9 + 312) & 0xFFFFFFFF, $l11, $l4);
$l13 = 1.0;
$l14 = (namespace\__loadF64($l9 + 400));
$l15 = (namespace\__loadF64($l9 + 384));
$l16 = (namespace\__loadF64($l9 + 368));
$l17 = (namespace\__loadF64($l9 + 352));
$l18 = (($l14 + $l15) + $l16) + $l17;
$t15 = namespace\__loadF64($l9 + 336);
$t16 = namespace\__loadF64($l9 + 320);
$l19 = (($l4 - $l18) - $t15) - $t16;
if ((($l19 < (1.0)))) { goto B54; }
if ((($l19 != $l19))) { goto B54; }
$l13 = $l19;
if ((($l19 != (1.0)))) { goto B54; }
$l13 = 1.0;
B54:
if (((($l7 & 255) !== 1))) { goto B77; }
$l13 = 0.0;
$l19 = $l8 - $l18;
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B76; }
$l13 = $l19;
if ((($l19 != (0.0)))) { goto B76; }
$l13 = 0.0;
goto B76;
B77:
namespace\f552(($l9 + 40) & 0xFFFFFFFF, ($l11 + 1448) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l9 + 40)) !== 1))) { goto B91; }
$t25 = namespace\__loadI328U((($l11 + 3037) & 0xFFFFFFFF));
$t26 = namespace\__loadI64($l9 + 48);
$l13 = (F553::run($t25, \unpack('e', \pack('q', $t26))[1], $l15, $l14, $l17, $l16));
goto B76;
B91:
$l19 = (namespace\__loadF64($l9 + 432));
if ((($l13 < $l19))) { goto B76; }
if ((($l19 != $l19))) { goto B76; }
if ((($l13 == $l19))) { goto B107; }
$l13 = $l19;
goto B76;
B107:
$l13 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) | (\unpack('q', \pack('e', $l13))[1]))))[1];
B76:
$l19 = 0.01;
$l20 = (F554::run($l11, $l13, $l4, $l15, $l14, $l17, $l16));
$l16 = (namespace\__loadF64($l9 + 432));
if ((($l16 < (0.01)))) { goto B118; }
if ((($l16 != $l16))) { goto B118; }
$l19 = $l16;
if ((($l16 != (0.01)))) { goto B118; }
$l19 = 0.01;
B118:
$l8 = 1.0;
$l13 = namespace\__fdiv($l20, $l19);
if ((($l13 > (1.0)))) { goto B131; }
if ((($l13 != $l13))) { goto B131; }
$l8 = $l13;
if ((($l13 != (1.0)))) { goto B131; }
$l8 = 1.0;
B131:
$l21 = ($l9 + 176) & 0xFFFFFFFF;
$l22 = ($l9 + 144) & 0xFFFFFFFF;
namespace\f552(($l9 + 24) & 0xFFFFFFFF, ($l11 + 1472) & 0xFFFFFFFF, $l5);
$l17 = (namespace\__loadF64($l9 + 440));
$t41 = namespace\__loadF64($l9 + 448);
$l13 = $l17 + $t41;
if ((((namespace\__loadI64($l9 + 24)) !== 1))) { goto B150; }
$l23 = $l8 * $l13;
$t44 = namespace\__loadI328U((($l11 + 3037) & 0xFFFFFFFF));
$t45 = namespace\__loadI64($l9 + 32);
$l14 = (namespace\__loadF64($l9 + 376));
$l24 = (namespace\__loadF64($l9 + 392));
$l15 = (namespace\__loadF64($l9 + 344));
$l25 = (namespace\__loadF64($l9 + 360));
$l19 = (F1191::run($t44, \unpack('e', \pack('q', $t45))[1], $l14, $l24, $l15, $l25));
goto B149;
B150:
$l25 = (namespace\__loadF64($l9 + 360));
$l15 = (namespace\__loadF64($l9 + 344));
$l24 = (namespace\__loadF64($l9 + 392));
$l14 = (namespace\__loadF64($l9 + 376));
$l23 = $l8 * $l13;
$l19 = $l23;
B149:
$l19 = (F1124::run($l11, $l19, $l5, $l14, $l24, $l15, $l25));
$l5 = $l18 + $l20;
F1964::run($l11, $l4, $l5, $l7, ($l9 + 312) & 0xFFFFFFFF);
namespace\__storeI64($l22, (namespace\__loadI64($l9 + 376)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l9 + 384)));
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l9 + 392)));
namespace\__storeI64($l22 + 24, (namespace\__loadI64($l9 + 400)));
namespace\__storeI64($l21, (namespace\__loadI64($l9 + 344)));
namespace\__storeI64($l21 + 8, (namespace\__loadI64($l9 + 352)));
namespace\__storeI64($l21 + 16, (namespace\__loadI64($l9 + 360)));
namespace\__storeI64($l21 + 24, (namespace\__loadI64($l9 + 368)));
namespace\__storeI64($l9 + 136, (namespace\__loadI64($l9 + 336)));
namespace\__storeI64($l9 + 128, (namespace\__loadI64($l9 + 328)));
namespace\__storeI64($l9 + 120, (namespace\__loadI64($l9 + 320)));
namespace\__storeI64($l9 + 112, (namespace\__loadI64($l9 + 312)));
$l21 = (F145::run(($l1 + 3024) & 0xFFFFFFFF, ($l9 + 112) & 0xFFFFFFFF));
namespace\__storeI64($l9 + 88, 0);
namespace\__storeI64($l9 + 80, 0);
namespace\__storeF64($l9 + 104, ((($l19 + $l14) + $l24) + $l15) + $l25);
namespace\__storeF64($l9 + 96, $l5);
namespace\__storeI64($l9 + 56, 0);
namespace\__storeI64($l9 + 64, 0);
namespace\__storeI64($l9 + 72, 0);
F146::run(($l9 + 208) & 0xFFFFFFFF, 13, ($l9 + 80) & 0xFFFFFFFF, $l10, $l21, 0, 0, ($l9 + 56) & 0xFFFFFFFF);
$l4 = (($l19 < $l23)) ? (namespace\__fdiv($l19, $l13)) : $l8;
$l8 = ($l19 - ($l13 * $l4)) * (0.5);
if (((((int)(($l4 > (0.0)))) === 0))) { goto B220; }
$l26 = (F148::run(($l9 + 208) & 0xFFFFFFFF, ($l1 + 4104) & 0xFFFFFFFF));
namespace\__storeI64($l9 + 776, 0);
namespace\__storeI64($l9 + 784, 0);
namespace\__storeI64($l9 + 792, 0);
$l27 = ($l11 + 3028) & 0xFFFFFFFF;
$l20 = ($l20 - ($l4 * $l16)) * (0.5);
$l7 = (namespace\__loadI32($l11 + 3028));
$l21 = (namespace\__loadI32($l9 + 408));
$l28 = (namespace\__loadI64($l9 + 416));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l28 === 0))) { goto B236; }
$t75 = namespace\__loadF64((($l21 + 24) & 0xFFFFFFFF));
$l13 = $l20 + ($l4 * $t75);
$t76 = namespace\__loadF64((($l21 + 32) & 0xFFFFFFFF));
$l19 = $l8 + ($l4 * ($l17 + $t76));
if ((((namespace\__loadI328U((($l21 + 64) & 0xFFFFFFFF))) !== 1))) { goto B246; }
$l15 = (namespace\__loadF64((($l21 + 40) & 0xFFFFFFFF)));
$l16 = (namespace\__loadF64((($l21 + 56) & 0xFFFFFFFF)));
$l14 = (namespace\__loadF64((($l21 + 48) & 0xFFFFFFFF)));
namespace\f75(($l9 + 8) & 0xFFFFFFFF, 0, 12, 0, 56, 2799636351);
$l29 = (namespace\__loadI64($l9 + 16));
$l22 = (namespace\__loadI32($l9 + 8));
namespace\__storeF64($l22 + 8, $l13);
namespace\__storeI328($l22, 0);
namespace\__storeI328((($l22 + 672) & 0xFFFFFFFF), 3);
$l14 = $l4 * $l14;
namespace\__storeF64((($l22 + 624) & 0xFFFFFFFF), $l13 + ($l14 * (0.02)));
namespace\__storeI328((($l22 + 616) & 0xFFFFFFFF), 1);
namespace\__storeF64((($l22 + 568) & 0xFFFFFFFF), $l13 + ($l14 * (0.14)));
namespace\__storeI328((($l22 + 560) & 0xFFFFFFFF), 1);
$l5 = $l4 * $l16;
$l16 = $l19 + $l5;
namespace\__storeF64((($l22 + 520) & 0xFFFFFFFF), $l16);
namespace\__storeF64((($l22 + 512) & 0xFFFFFFFF), $l13 + ($l14 * (0.41)));
namespace\__storeI328((($l22 + 504) & 0xFFFFFFFF), 1);
namespace\__storeF64((($l22 + 464) & 0xFFFFFFFF), $l16);
namespace\__storeF64((($l22 + 456) & 0xFFFFFFFF), $l13 + ($l14 * (0.47)));
namespace\__storeI328((($l22 + 448) & 0xFFFFFFFF), 1);
$l15 = $l4 * $l15;
$l24 = $l19 + ($l15 * (0.065));
namespace\__storeF64((($l22 + 408) & 0xFFFFFFFF), $l24);
namespace\__storeF64((($l22 + 400) & 0xFFFFFFFF), $l13 + ($l14 * (0.92)));
namespace\__storeI328((($l22 + 392) & 0xFFFFFFFF), 1);
namespace\__storeF64((($l22 + 352) & 0xFFFFFFFF), $l24);
$l24 = $l13 + $l14;
namespace\__storeF64((($l22 + 344) & 0xFFFFFFFF), $l24);
namespace\__storeI328((($l22 + 336) & 0xFFFFFFFF), 1);
namespace\__storeF64((($l22 + 296) & 0xFFFFFFFF), $l19);
namespace\__storeF64((($l22 + 288) & 0xFFFFFFFF), $l24);
namespace\__storeI328((($l22 + 280) & 0xFFFFFFFF), 1);
namespace\__storeF64((($l22 + 240) & 0xFFFFFFFF), $l19);
namespace\__storeF64((($l22 + 232) & 0xFFFFFFFF), $l13 + ($l14 * (0.87)));
namespace\__storeI328((($l22 + 224) & 0xFFFFFFFF), 1);
namespace\__storeF64((($l22 + 184) & 0xFFFFFFFF), $l16 + ($l15 * (-0.19)));
namespace\__storeF64((($l22 + 176) & 0xFFFFFFFF), $l13 + ($l14 * (0.45)));
namespace\__storeI328((($l22 + 168) & 0xFFFFFFFF), 1);
namespace\__storeF64((($l22 + 120) & 0xFFFFFFFF), $l13 + ($l14 * (0.22)));
namespace\__storeI328((($l22 + 112) & 0xFFFFFFFF), 1);
namespace\__storeF64((($l22 + 64) & 0xFFFFFFFF), $l13 + ($l14 * (0.17)));
namespace\__storeI328((($l22 + 56) & 0xFFFFFFFF), 1);
$l13 = $l19 + ($l5 * (0.57));
namespace\__storeF64((($l22 + 632) & 0xFFFFFFFF), $l13 + ($l15 * (0.12)));
namespace\__storeF64((($l22 + 576) & 0xFFFFFFFF), $l13 + ($l15 * (0.05)));
$l19 = $l13 + ($l15 * (-0.03));
namespace\__storeF64((($l22 + 128) & 0xFFFFFFFF), $l19);
namespace\__storeF64((($l22 + 72) & 0xFFFFFFFF), $l19);
namespace\__storeF64($l22 + 16, $l13 + ($l15 * (0.08)));
$l10 = (namespace\f255(($l9 + 776) & 0xFFFFFFFF, 624, 3735265531));
namespace\__storeI64($l10 + 552, 0);
namespace\__store24($l10 + 528, $l29, 13, $l22);
namespace\__storeI328($l10 + 488, 0);
namespace\__storeI328($l10 + 408, 0);
namespace\__storeI328($l10 + 328, 0);
namespace\__storeI328($l10 + 168, 0);
namespace\__storeI328($l10 + 8, 0);
namespace\__storeI328($l10, 24);
namespace\__storeI64($l10 + 560, 0);
namespace\__storeI64($l10 + 568, 0);
namespace\__storeI32($l10 + 609, $l7);
namespace\__storeI328($l10 + 608, 1);
namespace\__storeI64($l10 + 600, 4607182418800017408);
namespace\__storeI64($l10 + 592, 4607182418800017408);
namespace\__storeI64($l10 + 584, 0);
namespace\__storeI64($l10 + 576, 4607182418800017408);
namespace\__storeI328($l10 + 621, 0);
namespace\__storeI64($l10 + 613, 0);
goto B245;
B246:
$l29 = (namespace\__loadI64((($l21 + 16) & 0xFFFFFFFF)));
$t86 = namespace\__loadI64((($l21 + 8) & 0xFFFFFFFF));
if (((((($l29 < -6917529027641081856)) ? (((($l29 >> 56) & 255)) & 31) : $t86) !== 0))) { goto B331; }
$l14 = (namespace\__loadF64((($l21 + 48) & 0xFFFFFFFF)));
$l15 = (namespace\__loadF64((($l21 + 56) & 0xFFFFFFFF)));
$l16 = (namespace\__loadF64((($l21 + 40) & 0xFFFFFFFF)));
$l22 = (namespace\f255(($l9 + 776) & 0xFFFFFFFF, 624, 3735265531));
namespace\__storeI328($l22 + 56, 2);
namespace\__storeF64($l22 + 48, $l4 * $l16);
namespace\__storeF64($l22 + 16, $l19);
namespace\__storeF64($l22 + 8, $l13);
namespace\__storeI328($l22, 22);
namespace\__storeI32($l22 + 40, $l7);
namespace\__storeF64($l22 + 32, $l19 + ($l4 * $l15));
namespace\__storeF64($l22 + 24, $l13 + ($l4 * $l14));
goto B245;
B331:
$t92 = namespace\__loadF64((($l21 + 40) & 0xFFFFFFFF));
F1318::run(($l9 + 464) & 0xFFFFFFFF, $l2, $l12, $l21, $l4 * $t92, $l27, $l13, $l19, 0.0, 0.0, 0, 0);
$l22 = (namespace\f255(($l9 + 776) & 0xFFFFFFFF, 624, 3735265531));
namespace\__storeI328($l22, 25);
namespace\__copy($__bloodpdfEngineM, ($l22 + 8) & 0xFFFFFFFF, ($l9 + 464) & 0xFFFFFFFF, 312);
B245:
$t94 = namespace\__loadI64($l9 + 784);
namespace\__storeI64($l9 + 784, (\is_int($v64 = $t94 + 1) ? $v64 : namespace\__add64($t94, 1)));
$l28 = (\is_int($v64 = $l28 + -1) ? $v64 : namespace\__add64($l28, -1));
$l21 = ($l21 + 72) & 0xFFFFFFFF;
continue 1;
}
B236:
$l28 = (namespace\__loadI64($l1 + 4112));
if ((!(($l26 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B33; }
$l21 = (namespace\__loadI32($l1 + 4104));
if ((((namespace\__loadI64($l1 + 4120)) !== 0))) { goto B375; }
namespace\__store24($l9 + 464, 0, $l28, $l21);
namespace\f149(($l9 + 464) & 0xFFFFFFFF, $l28, $l28, 2902859115);
$l21 = (namespace\__loadI32($l9 + 464));
$l28 = (namespace\__loadI64($l9 + 472));
namespace\__store24($l1 + 4104, (namespace\__loadI64($l9 + 480)), $l28, $l21);
B375:
$l21 = ($l21 + (namespace\__mul32((($l26 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l22 = ($l21 + 240) & 0xFFFFFFFF;
$t103 = namespace\__loadI32($l22);
$l10 = ($l21 + 248) & 0xFFFFFFFF;
$t104 = namespace\__loadI64($l10);
$l21 = ($l21 + 256) & 0xFFFFFFFF;
$t105 = namespace\__loadI64($l21);
F330::run($t103, $t104, $t105);
namespace\__storeI64($l21, (namespace\__loadI64($l9 + 792)));
namespace\__storeI64($l10, (namespace\__loadI64($l9 + 784)));
namespace\__storeI64($l22, (namespace\__loadI64($l9 + 776)));
$l17 = (namespace\__loadF64($l9 + 440));
$t110 = namespace\__loadF64($l9 + 448);
$l13 = $l17 + $t110;
$l14 = (namespace\__loadF64($l9 + 376));
$l15 = (namespace\__loadF64($l9 + 344));
B220:
F871::run($l1, ($l9 + 208) & 0xFFFFFFFF, $l3, $l6);
$l19 = ((namespace\__loadF64($l11 + 2808)) * (0.258)) + $l17;
if ((($l13 < $l19))) { goto B418; }
if ((($l19 != $l19))) { goto B418; }
if ((($l13 == $l19))) { goto B425; }
$l13 = $l19;
goto B418;
B425:
$l13 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) | (\unpack('q', \pack('e', $l13))[1]))))[1];
B418:
$t117 = namespace\__loadI32($l9 + 408);
$t118 = namespace\__loadI64($l9 + 416);
$t119 = namespace\__loadI64($l9 + 424);
F1726::run($t117, $t118, $t119);
namespace\__copy($__bloodpdfEngineM, $l0, ($l9 + 208) & 0xFFFFFFFF, 104);
namespace\__storeF64($l0 + 104, ($l8 + ($l15 + $l14)) + ($l4 * $l13));
$__bloodpdfEngineG0 = ($l9 + 800) & 0xFFFFFFFF;
return;
B34:
namespace\f48(1451429557, 6);
namespace\__trap();
B33:
namespace\f48(1451429557, 219);
namespace\__trap();
}
}
