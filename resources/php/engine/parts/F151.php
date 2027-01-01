<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F151 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 480) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = (namespace\__loadF64($l5));
if (((($l3 & 1) === 0))) { goto B27; }
$t2 = namespace\__loadF64($l2 + 112);
$l10 = $l10 + $t2;
$t3 = namespace\__loadF64($l2 + 120);
namespace\__storeF64($l5, $l10 + $t3);
B27:
$l11 = (namespace\__loadI64($l2 + 240));
namespace\__storeI64($l2 + 240, 0);
$l12 = (namespace\__loadI64($l2 + 248));
namespace\__storeI64($l2 + 248, 0);
$l13 = (namespace\__loadI64($l2 + 256));
namespace\__storeI64($l2 + 256, 0);
namespace\__storeI64($l9 + 8, $l11);
namespace\__storeI64($l9 + 16, $l12);
namespace\__storeI64($l9 + 24, $l13);
$l14 = (namespace\__loadF64($l2 + 264));
$l15 = (namespace\__loadI328U($l2 + 272));
$l16 = $l3 & $l15;
if (($l16 & 1)) { goto B50; }
$l17 = (namespace\__loadI32($l2 + 228));
$l5 = (F152::run($l0, $l17, $l15 ^ 1, $l3 ^ 1));
goto B49;
B50:
$l17 = (namespace\__loadI32($l2 + 228));
$l5 = $l17;
B49:
$t13 = namespace\__loadI64($l0 + 264);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t13 ^ \PHP_INT_MIN)))) { goto B71; }
$l18 = ((namespace\__loadI32($l0 + 256)) + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t16 = namespace\__loadF64($l4 + 40);
F143::run(($l9 + 256) & 0xFFFFFFFF, $l18, $t16);
F144::run(($l9 + 424) & 0xFFFFFFFF, $l18);
namespace\__zero24($l9 + 232);
namespace\__storeI64($l9 + 224, 0);
namespace\__storeI64($l9 + 288, (namespace\__loadI64($l9 + 424)));
namespace\__storeI64($l9 + 296, (namespace\__loadI64($l9 + 432)));
namespace\__storeI64($l9 + 304, (namespace\__loadI64($l9 + 440)));
namespace\__storeI64($l9 + 312, (namespace\__loadI64($l9 + 448)));
$l19 = ($l0 + 2000) & 0xFFFFFFFF;
$l20 = (F145::run($l19, ($l9 + 224) & 0xFFFFFFFF));
$l21 = 0;
$l22 = (namespace\__loadI32($l2 + 232));
if ((($l22 < 14))) { goto B96; }
$t24 = namespace\__loadI64($l1 + 32);
$l21 = (int)(namespace\__ltu64(((($l22 + 4294967282) & 0xFFFFFFFF)), $t24));
B96:
$l23 = (namespace\__loadF64($l2 + 144));
$l24 = (namespace\__loadF64($l2 + 152));
$t27 = namespace\__loadF64($l2 + 160);
$t28 = namespace\__loadF64($l2 + 168);
$t29 = namespace\__loadF64($l2 + 176);
$t30 = namespace\__loadF64($l2 + 184);
$t31 = namespace\__loadF64($l2 + 192);
$t32 = namespace\__loadF64($l2 + 200);
$l25 = (F119::run($l21, $l2, $l23, $l24, $t27, $t28, $t29, $t30, $t31, $t32, $l4));
$l26 = (namespace\__loadF64($l4 + 16));
$l27 = 0.0;
$l28 = 0.0;
$l10 = $l10 - $l14;
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B120; }
$l28 = $l10;
if ((($l10 != (0.0)))) { goto B120; }
$l28 = 0.0;
B120:
$l10 = $l25 + $l26;
$l25 = (namespace\__loadF64($l2 + 216));
$t38 = namespace\__loadF64($l2 + 96);
$l26 = ($l15 & 1) ? $t38 : (0.0);
$t39 = namespace\__loadF64($l2 + 112);
$l29 = ($l28 - $l26) - (($l3 & 1) ? $t39 : (0.0));
if (((((int)(($l29 >= (0.0)))) === 0))) { goto B132; }
$l27 = $l29;
if ((($l29 != (0.0)))) { goto B132; }
$l27 = 0.0;
B132:
$l10 = $l10 + $l25;
$l3 = 0;
$l4 = 0;
if ((((namespace\__loadI64($l9 + 16)) !== 1))) { goto B147; }
$l3 = 0;
$l4 = 0;
$l15 = (namespace\__loadI32($l9 + 8));
if ((((namespace\__loadI328U($l15 + 102)) !== 1))) { goto B147; }
$l3 = 0;
$l4 = 0;
if ((((namespace\__loadI64((($l15 + 40) & 0xFFFFFFFF))) !== 0))) { goto B147; }
$l21 = (namespace\__loadI3216U($l15 + 100));
if (($l21)) { goto B163; }
$l3 = 0;
$l4 = 0;
goto B147;
B163:
$l3 = 0;
$l4 = 0;
$t51 = namespace\__loadI32($l15 + 84);
$t52 = namespace\__loadI32($l0 + 304);
if ((($t51 !== $t52))) { goto B147; }
$l3 = 0;
$l4 = 0;
if (((F153::run($l18)) & 1)) { goto B147; }
$l4 = (namespace\__loadI32($l15 + 96));
$t57 = namespace\__loadI64($l9 + 24);
namespace\f154($l15, 1, $t57);
namespace\__zero24($l9 + 8);
$l3 = $l21;
B147:
namespace\__storeF64($l9 + 208, $l28);
$l28 = $l10 - $l23;
$l10 = (namespace\__loadF64($l2 + 128));
namespace\__storeF64($l9 + 200, $l28 - $l10);
$l25 = (namespace\__loadF64($l2 + 208));
namespace\__storeF64($l9 + 192, $l14 + $l25);
$l23 = $l23 + $l24;
$t60 = namespace\__loadF64($l2 + 136);
namespace\__storeF64($l9 + 216, ($l10 + $l23) + $t60);
F146::run(($l9 + 320) & 0xFFFFFFFF, 1, ($l9 + 192) & 0xFFFFFFFF, $l5, $l20, $l4, $l3, ($l9 + 8) & 0xFFFFFFFF);
namespace\__storeF64($l9 + 184, $l23);
namespace\__storeF64($l9 + 176, $l27);
namespace\__storeF64($l9 + 168, $l28);
namespace\__storeF64($l9 + 160, $l25 + ($l14 + $l26));
$l5 = ($l0 + 3080) & 0xFFFFFFFF;
F147::run(($l9 + 320) & 0xFFFFFFFF, ($l9 + 160) & 0xFFFFFFFF, $l19, $l5);
$t61 = namespace\__loadI328U($l2 + 236);
if ((($l16 | $t61) & 1)) { goto B210; }
$l11 = (F148::run(($l9 + 320) & 0xFFFFFFFF, $l5));
$l12 = (namespace\__loadI64($l0 + 3088));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B70; }
$l3 = (namespace\__loadI32($l0 + 3080));
$l4 = (namespace\__loadI32($l2 + 224));
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B224; }
namespace\__store24($l9 + 456, 0, $l12, $l3);
namespace\f149(($l9 + 456) & 0xFFFFFFFF, $l12, $l12, 2835302127);
$l3 = (namespace\__loadI32($l9 + 456));
$l12 = (namespace\__loadI64($l9 + 464));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l9 + 472)), $l12, $l3);
B224:
namespace\__storeI32((((($l3 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 664) & 0xFFFFFFFF), $l4);
B210:
$l11 = (namespace\__loadI64($l2 + 88));
$t74 = namespace\__loadI64($l2 + 80);
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t74) === 0))) { goto B245; }
$l11 = (F148::run(($l9 + 320) & 0xFFFFFFFF, $l5));
$l12 = (namespace\__loadI64($l2 + 88));
namespace\__storeI64($l9 + 152, $l12);
namespace\__storeI64($l9 + 144, (namespace\__loadI64($l2 + 80)));
namespace\__storeI64($l9 + 136, (namespace\__loadI64($l2 + 72)));
if ((($l12 > 0))) { goto B261; }
if ((($l12 !== -5764607523034234880))) { goto B260; }
B261:
namespace\f73(($l9 + 136) & 0xFFFFFFFF);
B260:
$l12 = (namespace\__loadI64($l0 + 3088));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B69; }
$l3 = (namespace\__loadI32($l0 + 3080));
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B275; }
namespace\__store24($l9 + 456, 0, $l12, $l3);
namespace\f149(($l9 + 456) & 0xFFFFFFFF, $l12, $l12, 2835302127);
$l3 = (namespace\__loadI32($l9 + 456));
$l12 = (namespace\__loadI64($l9 + 464));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l9 + 472)), $l12, $l3);
B275:
$l4 = ($l3 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l3 = ($l4 + 264) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l4 + 280) & 0xFFFFFFFF))) < 1))) { goto B296; }
namespace\f64($l3);
B296:
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l9 + 152)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l9 + 144)));
namespace\__storeI64($l3, (namespace\__loadI64($l9 + 136)));
B245:
$t95 = namespace\__loadI64($l0 + 264);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t95 ^ \PHP_INT_MIN)))) { goto B68; }
$l3 = ((namespace\__loadI32($l0 + 256)) + ((($l17 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l3 + 3036)) === 0))) { goto B312; }
if ((((namespace\__loadI32($l3 + 2984)) === 2294967296))) { goto B312; }
$l11 = (F148::run(($l9 + 320) & 0xFFFFFFFF, $l5));
$l12 = (namespace\__loadI64($l0 + 3088));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B67; }
$l5 = (namespace\__loadI32($l0 + 3080));
$l4 = (namespace\__loadI32($l3 + 2984));
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B331; }
namespace\__store24($l9 + 456, 0, $l12, $l5);
namespace\f149(($l9 + 456) & 0xFFFFFFFF, $l12, $l12, 2835302127);
$l5 = (namespace\__loadI32($l9 + 456));
$l12 = (namespace\__loadI64($l9 + 464));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l9 + 472)), $l12, $l5);
B331:
namespace\__storeI32((((($l5 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF), $l4);
B312:
if (((((F155::run($l3)) & 1) === 0))) { goto B352; }
$l14 = (namespace\__loadF64($l9 + 424));
$l10 = 0.0;
$l23 = 0.0;
$t115 = namespace\__loadF64($l9 + 336);
$l28 = (namespace\__loadF64($l9 + 448));
$t117 = namespace\__loadF64($l9 + 432);
$l27 = ($t115 - $l28) - $t117;
if (((((int)(($l27 >= (0.0)))) === 0))) { goto B360; }
$l23 = $l27;
if ((($l27 != (0.0)))) { goto B360; }
$l23 = 0.0;
B360:
$l27 = (namespace\__loadF64($l9 + 328));
$l24 = (namespace\__loadF64($l9 + 320));
$t122 = namespace\__loadF64($l9 + 344);
$t123 = namespace\__loadF64($l9 + 440);
$l25 = ($t122 - $l14) - $t123;
if (((((int)(($l25 >= (0.0)))) === 0))) { goto B377; }
$l10 = $l25;
if ((($l25 != (0.0)))) { goto B377; }
$l10 = 0.0;
B377:
$l14 = $l27 + $l14;
$l28 = $l24 + $l28;
$l21 = ($l0 + 3248) & 0xFFFFFFFF;
$l17 = (F156::run($l3)) & 1;
$l4 = (namespace\__loadI32($l2 + 224));
$l12 = (namespace\__loadI64($l0 + 3256));
$l15 = (namespace\__loadI328U($l3 + 3104));
$l11 = 0;
$l5 = 0;
$l18 = (namespace\__loadI32($l0 + 3248));
$l3 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l11))) { goto B405; }
if ((((namespace\__loadI32($l3)) !== $l4))) { goto B410; }
$l25 = (namespace\__loadF64($l3 + 16));
$l26 = (namespace\__loadF64($l3 + 8));
$l27 = $l26;
if ((($l26 < $l28))) { goto B419; }
$l27 = $l26;
if ((($l28 != $l28))) { goto B419; }
$l27 = $l28;
if ((($l26 != $l28))) { goto B419; }
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l28))[1]) | (\unpack('q', \pack('e', $l26))[1]))))[1];
B419:
$l29 = (namespace\__loadF64($l3 + 24));
$l24 = $l25;
if ((($l25 < $l14))) { goto B433; }
$l24 = $l25;
if ((($l14 != $l14))) { goto B433; }
$l24 = $l14;
if ((($l25 != $l14))) { goto B433; }
$l24 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l25))[1]))))[1];
B433:
$l30 = (namespace\__loadF64($l3 + 32));
$l26 = $l26 + $l29;
$l28 = $l28 + $l23;
if ((($l26 > $l28))) { goto B446; }
if ((($l28 != $l28))) { goto B446; }
if ((($l26 == $l28))) { goto B453; }
$l26 = $l28;
goto B446;
B453:
$l26 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l28))[1]) & (\unpack('q', \pack('e', $l26))[1]))))[1];
B446:
$l28 = $l25 + $l30;
$l14 = $l14 + $l10;
if ((($l28 > $l14))) { goto B461; }
if ((($l14 != $l14))) { goto B461; }
if ((($l28 == $l14))) { goto B468; }
$l28 = $l14;
goto B461;
B468:
$l28 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
B461:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B66; }
if ((((namespace\__loadI64($l0 + 3264)) !== 0))) { goto B478; }
namespace\__store24($l9 + 456, 0, $l12, $l18);
F157::run(($l9 + 456) & 0xFFFFFFFF, $l12, $l12);
$l18 = (namespace\__loadI32($l9 + 456));
$l11 = (namespace\__loadI64($l9 + 464));
namespace\__store24($l0 + 3248, (namespace\__loadI64($l9 + 472)), $l11, $l18);
B478:
$l10 = $l28 - $l24;
$l23 = $l26 - $l27;
$l3 = ($l18 + ((($l5 * 48) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI32($l3, $l4);
goto B404;
B410:
$l3 = ($l3 + 48) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
B405:
$l3 = (namespace\f74($l21, 48, 2835302127));
namespace\__storeI32($l3, $l4);
$l27 = $l28;
$l24 = $l14;
B404:
namespace\__storeI328($l3 + 41, $l17);
namespace\__storeI328($l3 + 40, $l15);
namespace\__storeF64($l3 + 32, $l10);
namespace\__storeF64($l3 + 24, $l23);
namespace\__storeF64($l3 + 16, $l24);
namespace\__storeF64($l3 + 8, $l27);
B352:
namespace\__copy($__bloodpdfEngineM, ($l9 + 32) & 0xFFFFFFFF, ($l9 + 320) & 0xFFFFFFFF, 104);
namespace\f64(($l2 + 72) & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 240);
namespace\f114((($l7 === 0)) ? $l8 : (((($l6 + (namespace\__mul32((($l7 & 0xFFFFFFFF)), 280))) & 0xFFFFFFFF) + 4294967256) & 0xFFFFFFFF), ($l9 + 32) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l9 + 480) & 0xFFFFFFFF;
return;
B71:
namespace\f48(1417651063, 20);
namespace\__trap();
B70:
namespace\f48(1417651063, 230);
namespace\__trap();
B69:
namespace\f48(1417651063, 249);
namespace\__trap();
B68:
namespace\f48(1417651063, 260);
namespace\__trap();
B67:
namespace\f48(1417651063, 284);
namespace\__trap();
B66:
namespace\f48(1417651063, 399);
namespace\__trap();
}
}
