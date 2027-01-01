<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2222 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l5 = ($__bloodpdfEngineG0 - 672) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F726::run(($l5 + 640) & 0xFFFFFFFF, $l1, $l2, 1233016);
$l6 = 0;
$l7 = 1097744;
if ((((namespace\__loadI328U($l5 + 640)) === 0))) { goto B19; }
namespace\__storeI64($l5 + 632, (namespace\__loadI64($l5 + 664)));
namespace\__storeI64($l5 + 624, (namespace\__loadI64($l5 + 656)));
namespace\__storeI64($l5 + 616, (namespace\__loadI64($l5 + 648)));
namespace\f65(($l5 + 152) & 0xFFFFFFFF, ($l5 + 616) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l5 + 168));
namespace\__storeI64($l5 + 608, $l8);
$l9 = (namespace\__loadI64($l5 + 160));
namespace\__storeI64($l5 + 600, $l9);
namespace\__storeI64($l5 + 592, (namespace\__loadI64($l5 + 152)));
if ((((namespace\__loadI64($l5 + 632)) < 1))) { goto B38; }
namespace\f64(($l5 + 616) & 0xFFFFFFFF);
B38:
$l10 = 0;
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l9) !== 0))) { goto B45; }
if ((($l8 < 1))) { goto B18; }
namespace\f64(($l5 + 592) & 0xFFFFFFFF);
goto B19;
B45:
if (((namespace\__loadI328U($l4)))) { goto B53; }
$l11 = ($l5 + 544) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64($l1 + 152));
$l7 = 0;
$l6 = 26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B62; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l1 + 144)) + $l6) & 0xFFFFFFFF))) !== 1))) { goto B67; }
F726::run(($l5 + 536) & 0xFFFFFFFF, $l1, $l7, 1235304);
if ((((namespace\__loadI328U($l5 + 536)) === 0))) { goto B67; }
namespace\__storeI64($l5 + 584, (namespace\__loadI64($l11 + 16)));
namespace\__storeI64($l5 + 576, (namespace\__loadI64($l11 + 8)));
namespace\__storeI64($l5 + 568, (namespace\__loadI64($l11)));
namespace\f65(($l5 + 128) & 0xFFFFFFFF, ($l5 + 568) & 0xFFFFFFFF);
$l10 = (namespace\__loadI64($l5 + 144));
$l12 = (namespace\__loadI64($l5 + 136));
$l13 = (namespace\__loadI32($l5 + 132));
$l14 = (namespace\__loadI32($l5 + 128));
if ((((namespace\__loadI64($l5 + 584)) < 1))) { goto B91; }
namespace\f64(($l5 + 568) & 0xFFFFFFFF);
B91:
namespace\__storeI32($l5 + 516, $l13);
namespace\__storeI32($l5 + 512, $l14);
namespace\__storeI64($l5 + 528, $l10);
namespace\__storeI64($l5 + 520, $l12);
if (((((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $l12) === 0))) { goto B102; }
if (((((int)((((F380::run($l3, ($l5 + 512) & 0xFFFFFFFF)) & 255) === 0))) === 0))) { goto B101; }
F384::run($l3, $l14, $l13, $l12, $l10, $l7);
goto B67;
B102:
if ((($l10 < 1))) { goto B67; }
namespace\f64(($l5 + 512) & 0xFFFFFFFF);
goto B67;
B101:
if ((($l10 < 1))) { goto B67; }
namespace\f64(($l5 + 512) & 0xFFFFFFFF);
B67:
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l6 = ($l6 + 28) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
B62:
namespace\__storeI328($l4, 1);
B53:
$l9 = 0;
namespace\__zero24($l5 + 488);
F1031::run(($l5 + 464) & 0xFFFFFFFF, ($l5 + 592) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B133; }
namespace\f64(($l5 + 592) & 0xFFFFFFFF);
B133:
$l14 = ($l5 + 392) & 0xFFFFFFFF;
$l11 = (namespace\__loadI32($l5 + 464));
$l10 = (namespace\__loadI64($l5 + 472));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B143; }
$l6 = ($l11 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 !== $l9))) { goto B154; }
$l8 = $l10;
$l9 = $l8;
goto B153;
B154:
$l7 = (namespace\__loadI328U($l6));
if ((($l7 === 32))) { goto B152; }
if ((($l7 === 9))) { goto B152; }
if ((($l7 === 10))) { goto B152; }
if ((($l7 === 13))) { goto B152; }
$l8 = $l9;
B153:
$l12 = ((($l10 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : $l10;
$l13 = ($l8 & 0xFFFFFFFF);
$l7 = ($l11 + $l13) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 !== $l9))) { goto B178; }
$l9 = $l10;
goto B149;
B178:
$l6 = (namespace\__loadI328U($l7));
if ((($l6 === 32))) { goto B149; }
if ((($l6 === 9))) { goto B149; }
if ((($l6 === 10))) { goto B149; }
if ((($l6 === 13))) { goto B149; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
B152:
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
B149:
if ((!(($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { continue 1; }
if (((((int)(($l10 === 0))) === 0))) { goto B207; }
$l6 = 1299072;
goto B206;
B207:
$l6 = ($l11 + $l13) & 0xFFFFFFFF;
B206:
F2292::run(($l5 + 280) & 0xFFFFFFFF, $l6, (\is_int($v64 = $l9 - $l8) ? $v64 : namespace\__sub64($l9, $l8)));
if ((((namespace\__loadI328U($l5 + 280)) === 0))) { goto B217; }
$l8 = 0;
$l6 = 0;
$l7 = 1097744;
$l12 = 0;
goto B216;
B217:
$l12 = (namespace\__loadI64($l5 + 304));
$l8 = (namespace\__loadI64($l5 + 296));
$l6 = (namespace\__loadI32($l5 + 292));
$l7 = (namespace\__loadI32($l5 + 288));
B216:
namespace\__storeI64($l5 + 448, $l8);
namespace\__storeI32($l5 + 444, $l6);
namespace\__storeI32($l5 + 440, $l7);
namespace\__storeI64($l5 + 456, $l12);
$l8 = (F380::run($l3, ($l5 + 440) & 0xFFFFFFFF));
if ((($l12 < 1))) { goto B242; }
namespace\f64(($l5 + 440) & 0xFFFFFFFF);
B242:
if (((($l8 & 255) !== 1))) { continue 1; }
$l6 = (((($l8 >> 32) & 4294967295)) & 0xFFFFFFFF);
F726::run(($l5 + 384) & 0xFFFFFFFF, $l1, $l6, 1232992);
if ((((namespace\__loadI328U($l5 + 384)) === 0))) { goto B253; }
namespace\__storeI64($l5 + 432, (namespace\__loadI64($l14 + 16)));
namespace\__storeI64($l5 + 424, (namespace\__loadI64($l14 + 8)));
namespace\__storeI64($l5 + 416, (namespace\__loadI64($l14)));
namespace\f65(($l5 + 104) & 0xFFFFFFFF, ($l5 + 416) & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l5 + 120));
namespace\__storeI64($l5 + 352, $l12);
$l8 = (namespace\__loadI64($l5 + 112));
namespace\__storeI64($l5 + 344, $l8);
namespace\__storeI64($l5 + 336, (namespace\__loadI64($l5 + 104)));
$l8 = (($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $l8;
if ((($l12 < 1))) { goto B273; }
namespace\f64(($l5 + 336) & 0xFFFFFFFF);
B273:
if ((($l8 === 0))) { goto B278; }
namespace\f65(($l5 + 80) & 0xFFFFFFFF, ($l5 + 416) & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l5 + 96));
$l8 = (namespace\__loadI64($l5 + 88));
$l6 = (namespace\__loadI32($l5 + 84));
$l7 = (namespace\__loadI32($l5 + 80));
if ((((namespace\__loadI64($l5 + 432)) < 1))) { goto B251; }
$l13 = ($l5 + 416) & 0xFFFFFFFF;
goto B252;
B278:
if ((((namespace\__loadI64($l5 + 432)) < 1))) { goto B253; }
namespace\f64(($l5 + 416) & 0xFFFFFFFF);
B253:
F870::run(($l5 + 56) & 0xFFFFFFFF, $l1, $l6);
namespace\__storeI32($l5 + 316, 0);
namespace\__storeI64($l5 + 328, (namespace\__loadI64($l5 + 72)));
namespace\__storeI64($l5 + 320, (namespace\__loadI64($l5 + 64)));
namespace\__storeI32($l5 + 312, (namespace\__loadI32($l5 + 56)));
namespace\f65(($l5 + 32) & 0xFFFFFFFF, ($l5 + 312) & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l5 + 48));
$l8 = (namespace\__loadI64($l5 + 40));
$l6 = (namespace\__loadI32($l5 + 36));
$l7 = (namespace\__loadI32($l5 + 32));
if ((((namespace\__loadI64($l5 + 328)) < 1))) { goto B251; }
$l13 = ($l5 + 312) & 0xFFFFFFFF;
B252:
namespace\f64($l13);
B251:
namespace\__storeI32($l5 + 360, $l7);
namespace\__storeI32($l5 + 364, $l6);
namespace\__storeI64($l5 + 368, $l8);
namespace\__storeI64($l5 + 376, $l12);
if (((((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $l8) === 0))) { goto B330; }
if ((((namespace\__loadI64($l5 + 496)) === 0))) { goto B333; }
namespace\f99(($l5 + 488) & 0xFFFFFFFF, 32);
B333:
namespace\f188(($l5 + 488) & 0xFFFFFFFF, ($l5 + 360) & 0xFFFFFFFF);
if ((($l12 < 1))) { continue 1; }
goto B329;
B330:
if ((($l12 < 1))) { continue 1; }
B329:
namespace\f64(($l5 + 360) & 0xFFFFFFFF);
continue 1;
}
B143:
if ((((namespace\__loadI64($l5 + 480)) === 0))) { goto B351; }
namespace\f85($l11);
B351:
$l11 = (namespace\__loadI32($l5 + 488));
$t97 = namespace\__loadI64($l5 + 496);
F233::run(($l5 + 280) & 0xFFFFFFFF, $l11, $t97);
if (((namespace\__loadI328U($l5 + 280)))) { goto B362; }
$l9 = (namespace\__loadI64($l5 + 304));
$l10 = (namespace\__loadI64($l5 + 296));
$l6 = (namespace\__loadI32($l5 + 292));
$l7 = (namespace\__loadI32($l5 + 288));
if (((((int)(((namespace\__loadI64($l5 + 504)) === 0))) === 0))) { goto B361; }
goto B17;
B362:
$l10 = 0;
$l6 = 0;
$l7 = 1097744;
$l9 = 0;
if ((((namespace\__loadI64($l5 + 504)) === 0))) { goto B17; }
B361:
namespace\f85($l11);
goto B17;
B19:
$l10 = 0;
B18:
$l9 = 0;
B17:
namespace\__storeI32($l5 + 256, $l7);
namespace\__storeI32($l5 + 260, $l6);
namespace\__storeI64($l5 + 264, $l10);
namespace\__storeI64($l5 + 272, $l9);
if (((((int)((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $l10) === 0))) === 0))) { goto B398; }
if ((($l9 < 1))) { goto B401; }
namespace\f64(($l5 + 256) & 0xFFFFFFFF);
B401:
F726::run(($l5 + 200) & 0xFFFFFFFF, $l1, $l2, 1232992);
$l6 = 0;
$l7 = 1097744;
if ((((namespace\__loadI328U($l5 + 200)) === 0))) { goto B410; }
namespace\__storeI64($l5 + 248, (namespace\__loadI64($l5 + 224)));
namespace\__storeI64($l5 + 240, (namespace\__loadI64($l5 + 216)));
namespace\__storeI64($l5 + 232, (namespace\__loadI64($l5 + 208)));
namespace\f65(($l5 + 8) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l5 + 24));
namespace\__storeI64($l5 + 192, $l9);
$l10 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l5 + 184, $l10);
$l11 = (namespace\__loadI32($l5 + 12));
namespace\__storeI32($l5 + 180, $l11);
$l13 = (namespace\__loadI32($l5 + 8));
namespace\__storeI32($l5 + 176, $l13);
if ((((namespace\__loadI64($l5 + 248)) < 1))) { goto B433; }
namespace\f64(($l5 + 232) & 0xFFFFFFFF);
B433:
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $l10) === 0))) { goto B439; }
$l7 = $l13;
$l6 = $l11;
goto B398;
B439:
$l10 = 0;
if ((($l9 < 1))) { goto B409; }
namespace\f64(($l5 + 176) & 0xFFFFFFFF);
B410:
$l10 = 0;
B409:
$l9 = 0;
B398:
namespace\__storeI32($l0, $l7);
namespace\__storeI32($l0 + 4, $l6);
namespace\__storeI64($l0 + 8, $l10);
namespace\__storeI64($l0 + 16, $l9);
$__bloodpdfEngineG0 = ($l5 + 672) & 0xFFFFFFFF;
}
}
