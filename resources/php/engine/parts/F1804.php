<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1804 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l10 = ($__bloodpdfEngineG0 - 3920) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
if (((($l3 & 1) === 0))) { goto B21; }
F916::run(($l10 + 184) & 0xFFFFFFFF, $l0, $l2);
$l11 = (namespace\__loadI64($l10 + 184));
if (((($l11 & 255) === 1))) { goto B20; }
goto B19;
B21:
F917::run(($l10 + 200) & 0xFFFFFFFF, $l0, $l2);
$l11 = (namespace\__loadI64($l10 + 200));
if (((($l11 & 255) !== 1))) { goto B19; }
F1265::run($l0, $l2);
B20:
$l11 = (($l11 >> 32) & 4294967295);
$t5 = namespace\__loadI64($l0 + 736);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B43; }
$t7 = namespace\__loadI32($l0 + 728);
$l12 = ($l11 & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l10 + 768) & 0xFFFFFFFF, ($t7 + ((($l12 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3152);
F130::run(($l10 + 768) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l10 + 3878)) !== 1))) { goto B53; }
if (((((namespace\__loadI328U($l10 + 3827)) & 255) !== 20))) { goto B52; }
B53:
namespace\f888(($l10 + 768) & 0xFFFFFFFF);
goto B19;
B52:
$l13 = ($l10 + 280) & 0xFFFFFFFF;
$l3 = ($l10 + 256) & 0xFFFFFFFF;
$t12 = namespace\__loadI32($l10 + 2936);
$l11 = (namespace\__loadI64($l10 + 2944));
F1261::run(($l10 + 160) & 0xFFFFFFFF, $l0, ($l10 + 768) & 0xFFFFFFFF, (($l11 === 0)) ? 1299584 : $t12, $l11, $l2);
namespace\__storeI64($l10 + 760, (namespace\__loadI64($l10 + 176)));
namespace\__storeI64($l10 + 752, (namespace\__loadI64($l10 + 168)));
namespace\__storeI64($l10 + 744, (namespace\__loadI64($l10 + 160)));
$t18 = ((namespace\__loadI328U($l10 + 3828)) + 4294967294) & 0xFFFFFFFF;
if ($t18 === 0) { goto B77; } elseif ($t18 === 1) { goto B78; } else { goto B76; }
B78:
namespace\f888(($l10 + 768) & 0xFFFFFFFF);
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l3, (namespace\__loadI64($l7)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l7 + 8)));
namespace\__storeI328($l10 + 216, 0);
$l11 = (namespace\__loadI64($l10 + 272));
if ((($l11 > 0))) { goto B92; }
if ((($l11 !== -5764607523034234880))) { goto B91; }
B92:
namespace\f115($l3);
B91:
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l10 + 760)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l10 + 752)));
namespace\__storeI64($l13, (namespace\__loadI64($l10 + 744)));
namespace\__storeI32($l10 + 336, $l2);
namespace\__storeI3216($l10 + 348, 1);
namespace\__storeI32($l10 + 340, $l12);
namespace\__storeI32($l10 + 344, 0);
namespace\__storeI64($l10 + 304, 0);
namespace\__storeI64($l10 + 312, 0);
namespace\__storeI64($l10 + 320, 0);
namespace\__storeI64($l10 + 328, 0);
F539::run(($l0 + 4472) & 0xFFFFFFFF, ($l10 + 216) & 0xFFFFFFFF);
goto B19;
B77:
namespace\f888(($l10 + 768) & 0xFFFFFFFF);
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l3, (namespace\__loadI64($l7)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l7 + 8)));
namespace\__storeI328($l10 + 216, 0);
$l11 = (namespace\__loadI64($l10 + 272));
if ((($l11 > 0))) { goto B128; }
if ((($l11 !== -5764607523034234880))) { goto B127; }
B128:
namespace\f115($l3);
B127:
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l10 + 760)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l10 + 752)));
namespace\__storeI64($l13, (namespace\__loadI64($l10 + 744)));
namespace\__storeI32($l10 + 336, $l2);
namespace\__storeI3216($l10 + 348, 1);
namespace\__storeI32($l10 + 340, $l12);
namespace\__storeI32($l10 + 344, 0);
namespace\__storeI64($l10 + 304, 0);
namespace\__storeI64($l10 + 312, 0);
namespace\__storeI64($l10 + 320, 0);
namespace\__storeI64($l10 + 328, 0);
F539::run(($l0 + 4448) & 0xFFFFFFFF, ($l10 + 216) & 0xFFFFFFFF);
goto B19;
B76:
$t37 = namespace\__loadI328U($l10 + 3847);
F1563::run(($l10 + 136) & 0xFFFFFFFF, ($l10 + 744) & 0xFFFFFFFF, $t37);
namespace\__storeI64($l10 + 736, (namespace\__loadI64($l10 + 152)));
namespace\__storeI64($l10 + 728, (namespace\__loadI64($l10 + 144)));
namespace\__storeI64($l10 + 720, (namespace\__loadI64($l10 + 136)));
if ((((namespace\__loadI64($l10 + 760)) < 1))) { goto B163; }
namespace\f64(($l10 + 744) & 0xFFFFFFFF);
B163:
F138::run(($l10 + 688) & 0xFFFFFFFF, ($l10 + 768) & 0xFFFFFFFF, $l5);
F139::run(($l10 + 656) & 0xFFFFFFFF, ($l10 + 768) & 0xFFFFFFFF);
F561::run(($l10 + 624) & 0xFFFFFFFF, ($l10 + 768) & 0xFFFFFFFF, $l5);
$l3 = $l4 & 1;
$l4 = (namespace\__loadI328U((((($l10 + 768) & 0xFFFFFFFF) + (($l3) ? 1656 : 1680)) & 0xFFFFFFFF)));
$l14 = (namespace\__loadF64((($l3) ? (($l10 + 632) & 0xFFFFFFFF) : (($l10 + 640) & 0xFFFFFFFF))));
$l13 = (namespace\__loadI328U((((($l10 + 768) & 0xFFFFFFFF) + (($l3) ? 1704 : 1632)) & 0xFFFFFFFF)));
$l15 = (namespace\__loadF64((($l3) ? (($l10 + 648) & 0xFFFFFFFF) : (($l10 + 624) & 0xFFFFFFFF))));
if ((($l3 === 0))) { goto B181; }
$l16 = (namespace\__loadF64($l10 + 712));
$l17 = (namespace\__loadF64($l10 + 696));
$l18 = (namespace\__loadF64($l10 + 680));
$l19 = ($l16 + $l17) + $l18;
$l6 = (namespace\__loadF64($l10 + 664));
$l11 = (namespace\__loadI64($l10 + 736));
$t53 = namespace\__loadI64($l10 + 728);
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t53) === 0))) { goto B194; }
F1617::run(($l10 + 576) & 0xFFFFFFFF, $l1, ($l10 + 720) & 0xFFFFFFFF, ($l10 + 768) & 0xFFFFFFFF);
goto B193;
B194:
namespace\__fill($__bloodpdfEngineM, ($l10 + 576) & 0xFFFFFFFF, 0, 48);
B193:
$l20 = $l19 + $l6;
namespace\f562(($l10 + 56) & 0xFFFFFFFF, ($l10 + 2240) & 0xFFFFFFFF, $l5);
if ((((namespace\__loadI64($l10 + 56)) !== 1))) { goto B208; }
$t57 = namespace\__loadI328U($l10 + 3829);
$t58 = namespace\__loadI64($l10 + 64);
$l19 = (F563::run($t57, \unpack('e', \pack('q', $t58))[1], $l17, $l16, $l6, $l18));
goto B207;
B208:
$l19 = (namespace\__loadF64($l10 + 584));
B207:
namespace\f562(($l10 + 40) & 0xFFFFFFFF, ($l10 + 2816) & 0xFFFFFFFF, $l5);
$l21 = $l20 + $l19;
$l22 = $l21;
if ((((namespace\__loadI64($l10 + 40)) !== 1))) { goto B224; }
$t63 = namespace\__loadI328U($l10 + 3829);
$t64 = namespace\__loadI64($l10 + 48);
$t65 = F563::run($t63, \unpack('e', \pack('q', $t64))[1], $l17, $l16, $l6, $l18);
$l22 = $l20 + $t65;
B224:
namespace\f562(($l10 + 24) & 0xFFFFFFFF, ($l10 + 2312) & 0xFFFFFFFF, $l5);
$l19 = 1000000000.0;
if ((((namespace\__loadI64($l10 + 24)) !== 1))) { goto B235; }
$t68 = namespace\__loadI328U($l10 + 3829);
$t69 = namespace\__loadI64($l10 + 32);
$t70 = F563::run($t68, \unpack('e', \pack('q', $t69))[1], $l17, $l16, $l6, $l18);
$l19 = $l20 + $t70;
B235:
namespace\f562(($l10 + 8) & 0xFFFFFFFF, ($l10 + 2288) & 0xFFFFFFFF, $l5);
if ((((namespace\__loadI64($l10 + 8)) !== 1))) { goto B245; }
$t73 = namespace\__loadI328U($l10 + 3829);
$t74 = namespace\__loadI64($l10 + 16);
$t75 = F563::run($t73, \unpack('e', \pack('q', $t74))[1], $l17, $l16, $l6, $l18);
$l5 = $l20 + $t75;
goto B38;
B245:
if ((((namespace\__loadI328U($l10 + 3830)) === 0))) { goto B255; }
$l5 = $l20;
goto B38;
B255:
$t78 = namespace\__loadF64($l10 + 576);
$l5 = $l20 + $t78;
if ((((namespace\__loadI328U($l10 + 2256)) === 0))) { goto B264; }
if ((($l5 < $l21))) { goto B264; }
if ((($l21 != $l21))) { goto B264; }
if ((($l5 == $l21))) { goto B272; }
$l5 = $l21;
goto B264;
B272:
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l21))[1]) | (\unpack('q', \pack('e', $l5))[1]))))[1];
B264:
if ((($l19 < $l5))) { goto B39; }
if ((($l5 != $l5))) { goto B39; }
if ((($l19 != $l5))) { goto B38; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l19))[1]))))[1];
goto B38;
B181:
$l16 = (namespace\__loadF64($l10 + 688));
$l17 = (namespace\__loadF64($l10 + 704));
$l18 = (namespace\__loadF64($l10 + 656));
$l21 = (namespace\__loadF64($l10 + 672));
$l20 = (($l16 + $l17) + $l18) + $l21;
namespace\f562(($l10 + 120) & 0xFFFFFFFF, ($l10 + 2816) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l10 + 120)) === 1))) { goto B41; }
$l3 = (namespace\__loadI328U($l10 + 2832));
if ((($l3 === 2))) { goto B42; }
if ((($l3 !== 3))) { goto B306; }
if ((((namespace\__loadF64($l10 + 2824)) != (0.0)))) { goto B42; }
B306:
namespace\f562(($l10 + 104) & 0xFFFFFFFF, ($l10 + 2264) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l10 + 104)) !== 1))) { goto B42; }
$t100 = namespace\__loadI328U($l10 + 3829);
$t101 = namespace\__loadI64($l10 + 112);
$t102 = F1254::run($t100, \unpack('e', \pack('q', $t101))[1], $l16, $l17, $l18, $l21);
$l22 = $l20 + $t102;
goto B40;
B43:
namespace\f48(576290715, 24);
namespace\__trap();
B42:
namespace\__storeI64($l10 + 568, (namespace\__loadI64($l0 + 2928)));
namespace\__storeI64($l10 + 560, (namespace\__loadI64($l0 + 2904)));
namespace\__storeI64($l10 + 552, (namespace\__loadI64($l0 + 2880)));
namespace\__storeI64($l10 + 544, (namespace\__loadI64($l0 + 2856)));
namespace\__storeI64($l10 + 536, (namespace\__loadI64($l0 + 3008)));
namespace\__storeI64($l10 + 528, (namespace\__loadI64($l0 + 3000)));
namespace\__storeI64($l10 + 520, (namespace\__loadI64($l0 + 2992)));
$l23 = ($l0 + 4352) & 0xFFFFFFFF;
$l24 = ($l0 + 2776) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l0 + 4360));
$l3 = $l12;
if ((((namespace\__loadI328U($l10 + 2280)) === 0))) { goto B345; }
namespace\__storeI328($l10 + 400, 0);
namespace\__storeI64($l10 + 392, 0);
namespace\__storeI64($l10 + 384, 0);
$l3 = (F1775::run($l0, $l12, ($l10 + 384) & 0xFFFFFFFF));
B345:
F1609::run(($l10 + 408) & 0xFFFFFFFF, $l0, $l1, $l3, $l2, ($l10 + 720) & 0xFFFFFFFF, $l5, $l6, $l7, 0, 0.0, 0, 0.0);
F493::run($l24, ($l10 + 520) & 0xFFFFFFFF);
F494::run($l23, $l11);
$l22 = (namespace\__loadF64($l10 + 432));
$t115 = namespace\__loadI32($l10 + 440);
$t116 = namespace\__loadI64($l10 + 448);
$t117 = namespace\__loadI64($l10 + 456);
namespace\f442($t115, $t116, $t117);
goto B40;
B41:
$t118 = namespace\__loadI328U($l10 + 3829);
$t119 = namespace\__loadI64($l10 + 128);
$t120 = F1254::run($t118, \unpack('e', \pack('q', $t119))[1], $l16, $l17, $l18, $l21);
$l22 = $l20 + $t120;
B40:
namespace\f562(($l10 + 88) & 0xFFFFFFFF, ($l10 + 2360) & 0xFFFFFFFF, $l6);
$l19 = 1000000000.0;
if ((((namespace\__loadI64($l10 + 88)) !== 1))) { goto B373; }
$t123 = namespace\__loadI328U($l10 + 3829);
$t124 = namespace\__loadI64($l10 + 96);
$t125 = F1254::run($t123, \unpack('e', \pack('q', $t124))[1], $l16, $l17, $l18, $l21);
$l19 = $l20 + $t125;
B373:
namespace\f562(($l10 + 72) & 0xFFFFFFFF, ($l10 + 2336) & 0xFFFFFFFF, $l6);
$l5 = 0.0;
if ((((namespace\__loadI64($l10 + 72)) !== 1))) { goto B38; }
$t128 = namespace\__loadI328U($l10 + 3829);
$t129 = namespace\__loadI64($l10 + 80);
$t130 = F1254::run($t128, \unpack('e', \pack('q', $t129))[1], $l16, $l17, $l18, $l21);
$l5 = $l20 + $t130;
goto B38;
B39:
$l5 = $l19;
B38:
$l6 = $l5;
if ((($l5 > $l19))) { goto B396; }
$l6 = $l5;
if ((($l19 != $l19))) { goto B396; }
$l6 = $l19;
if ((($l5 != $l19))) { goto B396; }
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
B396:
$l0 = ($l10 + 240) & 0xFFFFFFFF;
$l16 = ($l4) ? $l14 : (0.0);
$l15 = ($l13) ? $l15 : (0.0);
$l3 = (int)(($l4 === 0));
$l7 = (int)(($l13 === 0));
$l14 = 0.0;
$l6 = (namespace\f290($l22, $l5, $l6));
$l20 = $l22 - $l20;
if (((((int)(($l20 >= (0.0)))) === 0))) { goto B415; }
$l14 = $l20;
if ((($l20 != (0.0)))) { goto B415; }
$l14 = 0.0;
B415:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l10 + 736)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l10 + 728)));
namespace\__storeI64($l0, (namespace\__loadI64($l10 + 720)));
$l11 = (namespace\__loadI64($l8));
$l20 = (namespace\__loadF64($l10 + 3648));
$l17 = (namespace\__loadF64($l10 + 3656));
$l0 = (namespace\__loadI32($l10 + 3784));
namespace\f888(($l10 + 768) & 0xFFFFFFFF);
namespace\__storeI32($l10 + 360, $l2);
namespace\__storeI64($l10 + 220, 0);
namespace\__storeI32($l10 + 216, 1098293);
namespace\__storeI64($l10 + 228, 0);
namespace\__storeI32($l10 + 236, 0);
namespace\__storeI3216($l10 + 372, 256);
namespace\__storeI32($l10 + 368, $l0);
namespace\__storeI32($l10 + 364, $l12);
namespace\__storeI328($l10 + 375, $l3);
namespace\__storeI328($l10 + 374, $l7);
namespace\__storeF64($l10 + 320, $l16);
namespace\__storeF64($l10 + 312, $l15);
namespace\__storeF64($l10 + 304, $l19);
namespace\__storeF64($l10 + 296, $l5);
namespace\__storeF64($l10 + 288, $l6);
namespace\__storeF64($l10 + 280, $l14);
namespace\__storeF64($l10 + 272, $l22);
namespace\__storeI64($l10 + 264, $l11);
namespace\__storeI3216($l10 + 376, 0);
namespace\__storeF64($l10 + 336, $l17);
namespace\__storeF64($l10 + 328, $l20);
namespace\__storeI64($l10 + 352, 0);
namespace\__storeI64($l10 + 344, -4616189618054758400);
F1805::run($l9, ($l10 + 216) & 0xFFFFFFFF);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if ((($l11 === 0))) { goto B18; }
namespace\__storeI64($l8, $l11);
B19:
$__bloodpdfEngineG0 = ($l10 + 3920) & 0xFFFFFFFF;
return;
B18:
namespace\f45(576290715, 444);
namespace\__trap();
}
}
