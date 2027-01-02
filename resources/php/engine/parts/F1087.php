<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1087 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l9 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
namespace\__storeI64($l9 + 208, 0);
namespace\__storeI64($l9 + 200, 463);
$l10 = 0;
namespace\__storeI32($l9 + 196, 0);
namespace\__storeI32($l9 + 192, 1074061);
$l4 = (namespace\f63(($l9 + 192) & 0xFFFFFFFF, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) <= namespace\__s32(4294967295)))) { goto B17; }
$t2 = $l4;
if ($t2 === 0) { goto B41; } elseif ($t2 === 1) { goto B41; } elseif ($t2 === 2) { goto B41; } elseif ($t2 === 3) { goto B41; } elseif ($t2 === 4) { goto B41; } elseif ($t2 === 5) { goto B41; } elseif ($t2 === 6) { goto B41; } elseif ($t2 === 7) { goto B38; } elseif ($t2 === 8) { goto B37; } elseif ($t2 === 9) { goto B36; } elseif ($t2 === 10) { goto B40; } elseif ($t2 === 11) { goto B40; } elseif ($t2 === 12) { goto B40; } elseif ($t2 === 13) { goto B40; } elseif ($t2 === 14) { goto B40; } elseif ($t2 === 15) { goto B40; } elseif ($t2 === 16) { goto B40; } elseif ($t2 === 17) { goto B40; } elseif ($t2 === 18) { goto B40; } elseif ($t2 === 19) { goto B40; } elseif ($t2 === 20) { goto B40; } elseif ($t2 === 21) { goto B40; } elseif ($t2 === 22) { goto B39; } elseif ($t2 === 23) { goto B39; } elseif ($t2 === 24) { goto B39; } elseif ($t2 === 25) { goto B39; } elseif ($t2 === 26) { goto B39; } elseif ($t2 === 27) { goto B39; } else { goto B17; }
B41:
F1143::run(($l9 + 384) & 0xFFFFFFFF, $l5, $l6, $l7);
$t3 = $l4;
if ($t3 === 0) { goto B52; } elseif ($t3 === 1) { goto B51; } elseif ($t3 === 2) { goto B50; } elseif ($t3 === 3) { goto B49; } elseif ($t3 === 4) { goto B48; } elseif ($t3 === 5) { goto B47; } else { goto B46; }
B52:
$l11 = (namespace\__loadI64($l9 + 392));
namespace\__storeI64($l0 + 8, $l11);
$l12 = (namespace\__loadI64($l9 + 384));
namespace\__storeI64($l0, $l12);
namespace\__storeI64($l1, $l12);
namespace\__storeI64($l1 + 8, $l11);
namespace\__storeI64($l2, $l12);
namespace\__storeI64($l2 + 8, $l11);
namespace\__storeI64($l3, $l12);
namespace\__storeI64($l3 + 8, $l11);
goto B22;
B51:
$l11 = (namespace\__loadI64($l9 + 392));
namespace\__storeI64($l3 + 8, $l11);
$l12 = (namespace\__loadI64($l9 + 384));
namespace\__storeI64($l3, $l12);
namespace\__storeI64($l1, $l12);
namespace\__storeI64($l1 + 8, $l11);
goto B22;
B50:
$l11 = (namespace\__loadI64($l9 + 392));
namespace\__storeI64($l0 + 8, $l11);
$l12 = (namespace\__loadI64($l9 + 384));
namespace\__storeI64($l0, $l12);
namespace\__storeI64($l2, $l12);
namespace\__storeI64($l2 + 8, $l11);
goto B22;
B49:
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l9 + 392)));
namespace\__storeI64($l0, (namespace\__loadI64($l9 + 384)));
goto B22;
B48:
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l9 + 392)));
namespace\__storeI64($l1, (namespace\__loadI64($l9 + 384)));
goto B22;
B47:
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l9 + 392)));
namespace\__storeI64($l2, (namespace\__loadI64($l9 + 384)));
goto B22;
B46:
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l9 + 392)));
namespace\__storeI64($l3, (namespace\__loadI64($l9 + 384)));
goto B22;
B40:
$l10 = ($l4 + 4294967286) & 0xFFFFFFFF;
$l4 = $l10 >> (2 & 31);
$t18 = $l10 & 3;
if ($t18 === 0) { goto B119; } elseif ($t18 === 1) { goto B118; } elseif ($t18 === 2) { goto B117; } elseif ($t18 === 3) { goto B116; } else { goto B119; }
B119:
F2598::run($l0, $l4, $l5, $l6, $l7);
goto B22;
B118:
F2598::run($l1, $l4, $l5, $l6, $l7);
goto B22;
B117:
F2598::run($l2, $l4, $l5, $l6, $l7);
goto B22;
B116:
F2598::run($l3, $l4, $l5, $l6, $l7);
goto B22;
B39:
namespace\f968(($l9 + 72) & 0xFFFFFFFF, $l5);
$l12 = (namespace\__loadI64($l9 + 88));
$l5 = (namespace\__loadI32($l9 + 72));
$l11 = (namespace\__loadI64($l9 + 80));
if ((namespace\__ltu64(-3, ((\is_int($v64 = $l11 + -3) ? $v64 : namespace\__add64($l11, -3)))))) { goto B140; }
namespace\f315($l5, $l11, $l12);
goto B17;
B140:
if ((((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B150; }
$t24 = ($l11 & 0xFFFFFFFF);
if ($t24 === 0) { goto B154; } elseif ($t24 === 1) { goto B150; } elseif ($t24 === 2) { goto B153; } else { goto B154; }
B154:
namespace\f48(327239350, 392);
namespace\__trap();
B153:
$l13 = (namespace\__loadI64((($l5 + 40) & 0xFFFFFFFF)));
namespace\__storeI64($l9 + 232, $l13);
namespace\__storeI64($l9 + 224, (namespace\__loadI64((($l5 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l9 + 216, (namespace\__loadI64((($l5 + 24) & 0xFFFFFFFF))));
if ((($l13 > 0))) { goto B149; }
if ((($l13 === -5764607523034234880))) { goto B149; }
goto B148;
B150:
$l13 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l9 + 232, $l13);
namespace\__storeI64($l9 + 224, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l9 + 216, (namespace\__loadI64($l5)));
if ((($l13 > 0))) { goto B149; }
if ((($l13 !== -5764607523034234880))) { goto B148; }
B149:
namespace\f115(($l9 + 216) & 0xFFFFFFFF);
B148:
namespace\__storeI64($l9 + 256, (namespace\__loadI64($l9 + 232)));
namespace\__storeI64($l9 + 248, (namespace\__loadI64($l9 + 224)));
namespace\__storeI64($l9 + 240, (namespace\__loadI64($l9 + 216)));
if ((($l4 >= 25))) { goto B195; }
$l10 = ($l4 + 4294967274) & 0xFFFFFFFF;
if (((($l8 & 1) === 0))) { goto B194; }
F2598::run($l1, $l10, $l5, $l6, $l7);
F2598::run($l3, $l10, ($l9 + 240) & 0xFFFFFFFF, $l6, $l7);
if ((((namespace\__loadI64($l9 + 256)) < 1))) { goto B23; }
namespace\f64(($l9 + 240) & 0xFFFFFFFF);
goto B23;
B195:
$l10 = ($l4 + 4294967271) & 0xFFFFFFFF;
F2598::run($l0, $l10, $l5, $l6, $l7);
F2598::run($l2, $l10, ($l9 + 240) & 0xFFFFFFFF, $l6, $l7);
if ((((namespace\__loadI64($l9 + 256)) < 1))) { goto B23; }
namespace\f64(($l9 + 240) & 0xFFFFFFFF);
goto B23;
B194:
F2598::run($l3, $l10, $l5, $l6, $l7);
F2598::run($l1, $l10, ($l9 + 240) & 0xFFFFFFFF, $l6, $l7);
if ((((namespace\__loadI64($l9 + 256)) < 1))) { goto B23; }
namespace\f64(($l9 + 240) & 0xFFFFFFFF);
goto B23;
B38:
$l11 = 0;
namespace\__zero24($l9 + 360);
namespace\__storeI64($l9 + 352, 0);
namespace\f968(($l9 + 144) & 0xFFFFFFFF, $l5);
$l14 = (namespace\__loadI64($l9 + 160));
$l12 = (namespace\__loadI64($l9 + 152));
$l4 = (namespace\__loadI32($l9 + 144));
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = ($l4 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l11))) { goto B242; }
F1142::run(($l9 + 8) & 0xFFFFFFFF, $l10, $l7);
$l10 = ($l10 + 24) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if ((((namespace\__loadI64($l9 + 8)) !== 1))) { continue 1; }
if ((!(($l13 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
$t53 = namespace\__loadI64($l9 + 16);
namespace\__storeI64((((($l9 + 352) & 0xFFFFFFFF) + (((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $t53);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
continue 1;
B242:
break;
}
namespace\f315($l4, $l12, $l14);
if ((($l13 === 0))) { goto B22; }
F969::run(($l9 + 320) & 0xFFFFFFFF, $l13);
$l14 = (namespace\__loadI64($l9 + 320));
if ((!(($l14 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B35; }
$l13 = (namespace\__loadI64($l9 + 344));
$l12 = (namespace\__loadI64($l9 + 336));
$l11 = (namespace\__loadI64($l9 + 328));
namespace\__storeI328($l0 + 13, 1);
namespace\__storeF64($l0, (namespace\__loadF64((((($l9 + 352) & 0xFFFFFFFF) + (((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))));
if ((!(($l11 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B34; }
namespace\__storeI328($l1 + 13, 1);
namespace\__storeF64($l1, (namespace\__loadF64((((($l9 + 352) & 0xFFFFFFFF) + (((($l11 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))));
if ((!(($l12 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B33; }
$l10 = 1;
namespace\__storeI328($l2 + 13, 1);
namespace\__storeF64($l2, (namespace\__loadF64((((($l9 + 352) & 0xFFFFFFFF) + (((($l12 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))));
if ((!(($l13 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B32; }
namespace\__storeI328($l3 + 13, 1);
namespace\__storeF64($l3, (namespace\__loadF64((((($l9 + 352) & 0xFFFFFFFF) + (((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))));
goto B17;
B37:
namespace\__storeI32($l9 + 316, 0);
namespace\f968(($l9 + 120) & 0xFFFFFFFF, $l5);
$l11 = 0;
$l15 = (namespace\__loadI64($l9 + 136));
$l13 = (namespace\__loadI64($l9 + 128));
$l4 = (namespace\__loadI32($l9 + 120));
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = ($l4 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l11))) { goto B312; }
F284::run(($l9 + 24) & 0xFFFFFFFF, $l10);
$l12 = (namespace\__loadI64($l9 + 40));
namespace\__storeI64($l9 + 184, $l12);
namespace\__storeI64($l9 + 176, (namespace\__loadI64($l9 + 32)));
namespace\__storeI64($l9 + 168, (namespace\__loadI64($l9 + 24)));
$l7 = (F1141::run(($l9 + 168) & 0xFFFFFFFF)) & 255;
if ((($l12 < 1))) { goto B327; }
namespace\f64(($l9 + 168) & 0xFFFFFFFF);
B327:
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l10 = ($l10 + 24) & 0xFFFFFFFF;
if ((($l7 === 10))) { continue 1; }
if ((((3 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
namespace\__storeI328((((($l9 + 316) & 0xFFFFFFFF) + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l7);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
B312:
break;
}
namespace\f315($l4, $l13, $l15);
$l10 = 1;
if ((($l14 === 0))) { goto B17; }
F969::run(($l9 + 320) & 0xFFFFFFFF, $l14);
$l14 = (namespace\__loadI64($l9 + 320));
if ((!(($l14 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B31; }
$l13 = (namespace\__loadI64($l9 + 344));
$l12 = (namespace\__loadI64($l9 + 336));
$l11 = (namespace\__loadI64($l9 + 328));
namespace\__storeI328($l0 + 12, (namespace\__loadI328U((((($l9 + 316) & 0xFFFFFFFF) + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF))));
if ((!(($l11 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B30; }
namespace\__storeI328($l1 + 12, (namespace\__loadI328U((((($l9 + 316) & 0xFFFFFFFF) + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF))));
if ((!(($l12 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B29; }
namespace\__storeI328($l2 + 12, (namespace\__loadI328U((((($l9 + 316) & 0xFFFFFFFF) + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF))));
if ((!(($l13 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B28; }
namespace\__storeI328($l3 + 12, (namespace\__loadI328U((((($l9 + 316) & 0xFFFFFFFF) + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF))));
goto B17;
B36:
$l11 = 0;
namespace\__storeI64($l9 + 304, 0);
namespace\__storeI64($l9 + 296, 0);
namespace\__storeI32($l9 + 292, 0);
namespace\f968(($l9 + 96) & 0xFFFFFFFF, $l5);
$l16 = (namespace\__loadI64($l9 + 112));
$l14 = (namespace\__loadI64($l9 + 104));
$l8 = (namespace\__loadI32($l9 + 96));
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = ($l8 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l11))) { goto B392; }
F284::run(($l9 + 48) & 0xFFFFFFFF, $l10);
$l12 = (namespace\__loadI64($l9 + 64));
namespace\__storeI64($l9 + 280, $l12);
$l13 = (namespace\__loadI64($l9 + 56));
namespace\__storeI64($l9 + 272, $l13);
namespace\__storeI32($l9 + 268, (namespace\__loadI32($l9 + 52)));
$l4 = (namespace\__loadI32($l9 + 48));
namespace\__storeI32($l9 + 264, $l4);
$l7 = 0;
$l5 = (int)(($l12 < -6917529027641081856));
if ((((($l5) ? (((($l12 >> 56) & 255)) & 31) : $l13) !== 12))) { goto B411; }
$l7 = (int)(((namespace\f21(($l5) ? (($l9 + 264) & 0xFFFFFFFF) : $l4, 1053640, 12)) === 0));
B411:
if ((($l12 < 1))) { goto B418; }
namespace\f64(($l9 + 264) & 0xFFFFFFFF);
B418:
$l12 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if ((($l7 === 0))) { goto B426; }
if ((!(($l15 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B425; }
$l10 = 0;
$l11 = $l12;
$l7 = $l6;
goto B393;
B426:
$l13 = (F1135::run($l10, $l6));
if (((($l13 & 255) !== 1))) { goto B425; }
if (((($l15 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B424; }
B425:
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l10 = ($l10 + 24) & 0xFFFFFFFF;
continue 1;
B424:
break;
}
$l7 = (((($l13 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
$l10 = 1;
$l11 = $l12;
B393:
$l4 = ($l15 & 0xFFFFFFFF);
namespace\__storeI328((((($l9 + 292) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF), $l10);
namespace\__storeI32((((($l9 + 296) & 0xFFFFFFFF) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l7);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
continue 1;
B392:
break;
}
namespace\f315($l8, $l14, $l16);
$l10 = 1;
if ((($l15 === 0))) { goto B17; }
F969::run(($l9 + 320) & 0xFFFFFFFF, $l15);
$l14 = (namespace\__loadI64($l9 + 320));
if ((!(($l14 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B27; }
$l13 = (namespace\__loadI64($l9 + 344));
$l12 = (namespace\__loadI64($l9 + 336));
$l11 = (namespace\__loadI64($l9 + 328));
$l7 = ($l14 & 0xFFFFFFFF);
namespace\__storeI328($l0 + 14, (namespace\__loadI328U((((($l9 + 292) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF))));
namespace\__storeI32($l0 + 8, (namespace\__loadI32((((($l9 + 296) & 0xFFFFFFFF) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))));
if ((!(($l11 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B26; }
$l7 = ($l11 & 0xFFFFFFFF);
namespace\__storeI328($l1 + 14, (namespace\__loadI328U((((($l9 + 292) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF))));
namespace\__storeI32($l1 + 8, (namespace\__loadI32((((($l9 + 296) & 0xFFFFFFFF) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))));
if ((!(($l12 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B25; }
$l7 = ($l12 & 0xFFFFFFFF);
namespace\__storeI328($l2 + 14, (namespace\__loadI328U((((($l9 + 292) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF))));
namespace\__storeI32($l2 + 8, (namespace\__loadI32((((($l9 + 296) & 0xFFFFFFFF) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))));
if ((!(($l13 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B24; }
$l7 = ($l13 & 0xFFFFFFFF);
namespace\__storeI328($l3 + 14, (namespace\__loadI328U((((($l9 + 292) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF))));
namespace\__storeI32($l3 + 8, (namespace\__loadI32((((($l9 + 296) & 0xFFFFFFFF) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))));
goto B17;
B35:
namespace\f48(327239350, 102);
namespace\__trap();
B34:
namespace\f48(327239350, 112);
namespace\__trap();
B33:
namespace\f48(327239350, 122);
namespace\__trap();
B32:
namespace\f48(327239350, 132);
namespace\__trap();
B31:
namespace\f48(327239350, 182);
namespace\__trap();
B30:
namespace\f48(327239350, 188);
namespace\__trap();
B29:
namespace\f48(327239350, 194);
namespace\__trap();
B28:
namespace\f48(327239350, 200);
namespace\__trap();
B27:
namespace\f48(327239350, 282);
namespace\__trap();
B26:
namespace\f48(327239350, 294);
namespace\__trap();
B25:
namespace\f48(327239350, 306);
namespace\__trap();
B24:
namespace\f48(327239350, 318);
namespace\__trap();
B23:
namespace\f315($l5, $l11, $l12);
B22:
$l10 = 1;
B17:
$__bloodpdfEngineG0 = ($l9 + 400) & 0xFFFFFFFF;
return $l10;
}
}
