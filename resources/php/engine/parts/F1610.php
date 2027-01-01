<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1610 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l7 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
namespace\__zero24($l7 + 216);
namespace\__storeI64($l7 + 208, 0);
namespace\__storeI64($l7 + 176, 0);
namespace\__storeI64($l7 + 184, 0);
namespace\__storeI64($l7 + 192, 0);
namespace\__storeI64($l7 + 200, 0);
$l9 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l10 = ($l7 + 392) & 0xFFFFFFFF;
$l11 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = $l8;
if ((($l12 !== $l4))) { goto B36; }
$l12 = $l4;
goto B33;
B36:
$l8 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l13 = ($l3 + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t2 = (namespace\__loadI328U($l13));
if ($t2 === 0) { goto B72; } elseif ($t2 === 1) { goto B84; } elseif ($t2 === 2) { goto B71; } elseif ($t2 === 3) { goto B70; } elseif ($t2 === 4) { goto B83; } elseif ($t2 === 5) { goto B69; } elseif ($t2 === 6) { goto B82; } elseif ($t2 === 7) { goto B81; } elseif ($t2 === 8) { goto B80; } elseif ($t2 === 9) { goto B79; } elseif ($t2 === 10) { goto B68; } elseif ($t2 === 11) { goto B67; } elseif ($t2 === 12) { goto B78; } elseif ($t2 === 13) { goto B77; } elseif ($t2 === 14) { goto B66; } elseif ($t2 === 15) { goto B65; } elseif ($t2 === 16) { goto B64; } elseif ($t2 === 17) { goto B76; } elseif ($t2 === 18) { goto B62; } elseif ($t2 === 19) { goto B63; } elseif ($t2 === 20) { goto B61; } elseif ($t2 === 21) { goto B75; } elseif ($t2 === 22) { goto B60; } elseif ($t2 === 23) { goto B74; } elseif ($t2 === 24) { goto B74; } elseif ($t2 === 25) { goto B73; } elseif ($t2 === 26) { goto B33; } elseif ($t2 === 27) { goto B33; } else { goto B72; }
B84:
$t3 = namespace\__loadI64($l1 + 8);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B33; }
$l14 = (namespace\__loadI32((((namespace\__loadI32($l1)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l14 === 0))) { goto B33; }
$t8 = namespace\__loadI64($l1 + 32);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN)))) { goto B59; }
$t11 = namespace\__loadI32((((namespace\__loadI32($l1 + 24)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
if ((($l14 === $t11))) { continue 1; }
goto B33;
B83:
$t13 = namespace\__loadI64($l1 + 80);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t13 ^ \PHP_INT_MIN)))) { goto B33; }
$l14 = (namespace\__loadI32((((namespace\__loadI32($l1 + 72)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l14 === 0))) { goto B33; }
$t18 = namespace\__loadI64($l1 + 104);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t18 ^ \PHP_INT_MIN)))) { goto B58; }
$t21 = namespace\__loadI32((((namespace\__loadI32($l1 + 96)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
if ((($l14 === $t21))) { continue 1; }
goto B33;
B82:
$l15 = (namespace\__loadI32($l13 + 12));
$l16 = (namespace\__loadI32($l13 + 8));
$l17 = (namespace\__loadI64($l13 + 24));
if ((($l17 === 0))) { goto B44; }
$l18 = (namespace\__loadI32($l13 + 16));
if (((((F1612::run($l0, $l1, $l2, $l18, $l17, $l5, $l6)) & 1) === 0))) { goto B33; }
$l19 = (namespace\__loadI64($l0 + 152));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B138; }
$l20 = (namespace\__loadI32($l0 + 144));
$l14 = (namespace\__loadI32((($l20 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l14 === 4294967295))) { goto B33; }
if (((($l14 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B137; }
namespace\f48(512215226, 153);
namespace\__trap();
B138:
namespace\f48(512215226, 140);
namespace\__trap();
B137:
$l14 = ((($l20 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l21 = (namespace\__loadI32($l6));
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = (namespace\__loadI32($l14));
if ((($l14 === 4294967295))) { goto B162; }
if ((($l21 === 0))) { goto B162; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B57; }
$l13 = ($l20 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l13 + 26) & 0xFFFFFFFF))) !== 1))) { goto B173; }
if ((($l14 !== $l2))) { goto B178; }
$l22 = ($l22 + 1) & 0xFFFFFFFF;
if (($l22)) { goto B161; }
namespace\f45(512215226, 187);
namespace\__trap();
B178:
$l14 = (F1612::run($l0, $l1, $l14, $l18, $l17, $l5, $l6));
$l21 = (namespace\__loadI32($l6));
if (((($l14 & 1) === 0))) { goto B173; }
$l22 = ($l22 + 1) & 0xFFFFFFFF;
if ((($l22 === 0))) { goto B56; }
B173:
$l14 = ($l13 + 8) & 0xFFFFFFFF;
continue 1;
}
B162:
if ((($l22 === 0))) { goto B33; }
B161:
if (((F1613::run($l22, $l16, $l15)) & 1)) { continue 1; }
goto B33;
B81:
$l22 = (namespace\__loadI32($l13 + 12));
$l20 = (namespace\__loadI32($l13 + 8));
$l17 = (namespace\__loadI64($l13 + 24));
if ((($l17 === 0))) { goto B45; }
$l16 = (namespace\__loadI32($l13 + 16));
if (((((F1612::run($l0, $l1, $l2, $l16, $l17, $l5, $l6)) & 1) === 0))) { goto B33; }
$l19 = (namespace\__loadI64($l0 + 152));
if (((($l11 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B222; }
namespace\f48(512215226, 275);
namespace\__trap();
B222:
$l21 = (namespace\__loadI32($l6));
$l13 = (namespace\__loadI32($l0 + 144));
$l18 = 1;
$l14 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = (namespace\__loadI32((((($l13 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
if ((($l14 === 4294967295))) { goto B236; }
if ((($l21 === 0))) { goto B236; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B55; }
if ((((namespace\__loadI328U((((($l13 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) !== 1))) { continue 1; }
$l15 = (F1612::run($l0, $l1, $l14, $l16, $l17, $l5, $l6));
$l21 = (namespace\__loadI32($l6));
if (((($l15 & 1) === 0))) { continue 1; }
$l18 = ($l18 + 1) & 0xFFFFFFFF;
if (($l18)) { continue 1; }
break;
}
namespace\f45(512215226, 311);
namespace\__trap();
B236:
if (((F1613::run($l18, $l20, $l22)) & 1)) { continue 1; }
goto B33;
B80:
$t75 = namespace\__loadI64($l1 + 80);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t75 ^ \PHP_INT_MIN)))) { goto B33; }
$l14 = (namespace\__loadI32((((namespace\__loadI32($l1 + 72)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l14 === 0))) { goto B33; }
$t80 = namespace\__loadI32($l13 + 8);
$t81 = namespace\__loadI32($l13 + 12);
if (((F1613::run($l14, $t80, $t81)) & 1)) { continue 1; }
goto B33;
B79:
$t84 = namespace\__loadI64($l1 + 80);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t84 ^ \PHP_INT_MIN)))) { goto B33; }
$l14 = (namespace\__loadI32((((namespace\__loadI32($l1 + 72)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l14 === 0))) { goto B33; }
$t89 = namespace\__loadI64($l1 + 104);
if (((($l11 ^ \PHP_INT_MIN) < ($t89 ^ \PHP_INT_MIN)))) { goto B46; }
namespace\f48(512215226, 368);
namespace\__trap();
B78:
if (((F1609::run($l0, $l2, 1248368)) & 1)) { goto B298; }
if (((((F1609::run($l0, $l2, 1221744)) & 1) === 0))) { goto B33; }
B298:
if (((F982::run($l0, $l2, 1233480)) & 1)) { continue 1; }
goto B33;
B77:
if (((F1609::run($l0, $l2, 1244672)) & 1)) { goto B49; }
if (((((F1609::run($l0, $l2, 1248464)) & 1) === 0))) { goto B33; }
if (((F982::run($l0, $l2, 1239224)) & 1)) { continue 1; }
goto B33;
B76:
if (((F1614::run($l0, $l2)) & 1)) { goto B322; }
if (((((F1609::run($l0, $l2, 1244672)) & 1) === 0))) { goto B33; }
F720::run(($l7 + 176) & 0xFFFFFFFF, $l0, $l2, 1246832);
if (((namespace\__loadI328U($l7 + 176)))) { goto B331; }
$l19 = 4;
$l14 = 0;
$l13 = 1050532;
$l17 = 0;
goto B330;
B331:
$l17 = (namespace\__loadI64($l7 + 200));
$l19 = (namespace\__loadI64($l7 + 192));
$l14 = (namespace\__loadI32($l7 + 188));
$l13 = (namespace\__loadI32($l7 + 184));
B330:
namespace\__zero24($l7 + 184);
namespace\__storeI64($l7 + 176, 0);
namespace\__storeI64($l7 + 304, $l17);
namespace\__storeI64($l7 + 296, $l19);
namespace\__storeI32($l7 + 292, $l14);
namespace\__storeI32($l7 + 288, $l13);
namespace\f65(($l7 + 80) & 0xFFFFFFFF, ($l7 + 288) & 0xFFFFFFFF);
$l17 = (namespace\__loadI64($l7 + 96));
$l19 = (namespace\__loadI64($l7 + 88));
$l14 = (namespace\__loadI32($l7 + 84));
$l13 = (namespace\__loadI32($l7 + 80));
if ((((namespace\__loadI64($l7 + 304)) < 1))) { goto B367; }
namespace\f64(($l7 + 288) & 0xFFFFFFFF);
B367:
namespace\__storeI64($l7 + 272, $l19);
namespace\__storeI32($l7 + 268, $l14);
namespace\__storeI32($l7 + 264, $l13);
namespace\__storeI64($l7 + 280, $l17);
F887::run(($l7 + 56) & 0xFFFFFFFF, ($l7 + 264) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l7 + 72));
namespace\__storeI64($l7 + 168, $l19);
$l23 = (namespace\__loadI64($l7 + 64));
namespace\__storeI64($l7 + 160, $l23);
namespace\__storeI32($l7 + 156, (namespace\__loadI32($l7 + 60)));
$l14 = (namespace\__loadI32($l7 + 56));
namespace\__storeI32($l7 + 152, $l14);
if ((($l17 < 1))) { goto B389; }
namespace\f64(($l7 + 264) & 0xFFFFFFFF);
B389:
$l13 = (int)(($l19 < -6917529027641081856));
if ((((($l13) ? (((($l19 >> 56) & 255)) & 31) : $l23) !== 6))) { goto B394; }
$l14 = (namespace\f21(($l13) ? (($l7 + 152) & 0xFFFFFFFF) : $l14, 1055132, 6));
if ((($l19 < 1))) { goto B400; }
namespace\f64(($l7 + 152) & 0xFFFFFFFF);
B400:
if (($l14)) { goto B322; }
goto B33;
B394:
if ((($l19 < 1))) { goto B322; }
namespace\f64(($l7 + 152) & 0xFFFFFFFF);
B322:
if (((((F982::run($l0, $l2, 1221600)) & 1) === 0))) { continue 1; }
goto B33;
B75:
$l21 = ($l13 + 8) & 0xFFFFFFFF;
$l14 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 4294967295))) { goto B33; }
F720::run(($l7 + 384) & 0xFFFFFFFF, $l0, $l14, 1233408);
if ((((namespace\__loadI328U($l7 + 384)) === 0))) { goto B425; }
namespace\__storeI64($l7 + 432, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l7 + 424, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l7 + 416, (namespace\__loadI64($l10)));
namespace\f65(($l7 + 128) & 0xFFFFFFFF, ($l7 + 416) & 0xFFFFFFFF);
$l17 = (namespace\__loadI64($l7 + 144));
$l19 = (namespace\__loadI64($l7 + 136));
$l14 = (namespace\__loadI32($l7 + 132));
$l20 = (namespace\__loadI32($l7 + 128));
if ((((namespace\__loadI64($l7 + 432)) < 1))) { goto B444; }
namespace\f64(($l7 + 416) & 0xFFFFFFFF);
B444:
namespace\__storeI64($l7 + 248, $l19);
namespace\__storeI32($l7 + 244, $l14);
namespace\__storeI32($l7 + 240, $l20);
namespace\__storeI64($l7 + 256, $l17);
F887::run(($l7 + 104) & 0xFFFFFFFF, ($l7 + 240) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l7 + 120));
$l23 = (namespace\__loadI64($l7 + 112));
$l20 = (namespace\__loadI32($l7 + 108));
$l14 = (namespace\__loadI32($l7 + 104));
if ((($l17 < 1))) { goto B463; }
namespace\f64(($l7 + 240) & 0xFFFFFFFF);
B463:
namespace\__storeI32($l7 + 364, $l20);
$l17 = (namespace\__loadI64($l13 + 24));
$l24 = (namespace\__loadI64($l13 + 16));
namespace\__storeI64($l7 + 376, $l19);
namespace\__storeI64($l7 + 368, $l23);
$l20 = (namespace\__loadI32($l13 + 8));
namespace\__storeI32($l7 + 360, $l14);
$l13 = (int)(($l19 < -6917529027641081856));
$l14 = ($l13) ? (($l7 + 360) & 0xFFFFFFFF) : $l14;
$l23 = ($l13) ? (((($l19 >> 56) & 255)) & 31) : $l23;
$l13 = (int)(($l17 < -6917529027641081856));
$l17 = ($l13) ? (((($l17 >> 56) & 255)) & 31) : $l24;
if ((($l23 !== $l17))) { goto B480; }
if ((($l23 === 0))) { goto B486; }
if (((namespace\f21($l14, ($l13) ? $l21 : $l20, ($l23 & 0xFFFFFFFF))))) { goto B480; }
B486:
$l14 = ($l7 + 360) & 0xFFFFFFFF;
if ((($l19 < 1))) { continue 2; }
goto B48;
B480:
if (((((namespace\f66(($l7 + 360) & 0xFFFFFFFF, $l21)) & 1) === 0))) { goto B499; }
if ((!(($l17 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B498; }
$l14 = (namespace\__loadI328U((($l14 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l19 < 1))) { goto B507; }
namespace\f64(($l7 + 360) & 0xFFFFFFFF);
B507:
if (((($l14 & 255) === 45))) { continue 2; }
goto B33;
B499:
if ((($l19 < 1))) { goto B33; }
goto B51;
B498:
if ((($l19 >= 1))) { goto B51; }
goto B33;
B425:
$t164 = namespace\__loadI64($l0 + 152);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t164 ^ \PHP_INT_MIN)))) { goto B54; }
$l14 = (namespace\__loadI32((((namespace\__loadI32($l0 + 144)) + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
continue 1;
}
B74:
$t168 = namespace\__loadI32($l13 + 8);
$l19 = (namespace\__loadI64($l13 + 16));
if (((F1612::run($l0, $l1, $l2, (($l19 === 0)) ? 1299392 : $t168, $l19, $l5, $l6)) & 1)) { continue 1; }
goto B33;
B73:
$l19 = (namespace\__loadI64($l13 + 16));
$l14 = 80;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l19 === 0))) { goto B33; }
if ((((namespace\__loadI32($l6)) === 0))) { goto B33; }
$l21 = (namespace\__loadI32($l13 + 8));
$l20 = ($l21 + $l14) & 0xFFFFFFFF;
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : namespace\__add64($l19, -1));
$l22 = ($l14 + 88) & 0xFFFFFFFF;
$l14 = $l22;
$t177 = namespace\__loadI328U($l20);
if (((F1615::run($l0, $l1, $l2, $t177, ((($l21 + $l22) & 0xFFFFFFFF) + 4294967128) & 0xFFFFFFFF, 0, $l9, $l6)) & 1)) { continue 2; }
continue 1;
}
B72:
$t180 = namespace\__loadI64($l1 + 8);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t180 ^ \PHP_INT_MIN)))) { goto B33; }
if ((((namespace\__loadI32((((namespace\__loadI32($l1)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === 1))) { continue 1; }
goto B33;
B71:
$t185 = namespace\__loadI64($l1 + 32);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t185 ^ \PHP_INT_MIN)))) { goto B33; }
if ((((namespace\__loadI32((((namespace\__loadI32($l1 + 24)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === 1))) { continue 1; }
goto B33;
B70:
$t190 = namespace\__loadI64($l1 + 80);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t190 ^ \PHP_INT_MIN)))) { goto B33; }
if ((((namespace\__loadI32((((namespace\__loadI32($l1 + 72)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === 1))) { continue 1; }
goto B33;
B69:
$t195 = namespace\__loadI64($l1 + 104);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t195 ^ \PHP_INT_MIN)))) { goto B33; }
if ((((namespace\__loadI32((((namespace\__loadI32($l1 + 96)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === 1))) { continue 1; }
goto B33;
B68:
$l19 = (namespace\__loadI64($l0 + 152));
if (((($l11 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B47; }
namespace\f48(512215226, 382);
namespace\__trap();
B67:
$l19 = (namespace\__loadI64($l0 + 152));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B53; }
$l20 = (namespace\__loadI32($l0 + 144));
$l13 = ((($l20 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = (namespace\__loadI32($l13));
if ((($l14 === 4294967295))) { continue 2; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B52; }
$l14 = ($l20 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l21 = (namespace\__loadI328U($l14 + 26));
if ((($l21 === 1))) { goto B33; }
$l13 = ($l14 + 8) & 0xFFFFFFFF;
if ((($l21 !== 2))) { continue 1; }
if ((((namespace\__loadI32($l14 + 16)) === 0))) { continue 1; }
goto B33;
}
B66:
if (((F1616::run($l0, $l2)) & 1)) { continue 1; }
goto B33;
B65:
if (((((F1617::run($l0, $l2)) & 1) === 0))) { goto B33; }
if (((((F1616::run($l0, $l2)) & 1) === 0))) { continue 1; }
goto B33;
B64:
if (((((F1614::run($l0, $l2)) & 1) === 0))) { goto B33; }
if (((F982::run($l0, $l2, 1221600)) & 1)) { continue 1; }
goto B33;
B63:
if (((F1618::run($l0, $l2)) & 1)) { continue 1; }
goto B33;
B62:
if (((((F1618::run($l0, $l2)) & 1) === 0))) { continue 1; }
goto B33;
B61:
$l19 = (namespace\__loadI64($l0 + 152));
if (((($l11 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B50; }
namespace\f48(512215226, 505);
namespace\__trap();
B60:
$t229 = namespace\__loadI32($l13 + 8);
$l19 = (namespace\__loadI64($l13 + 16));
if (((((F1612::run($l0, $l1, $l2, (($l19 === 0)) ? 1299392 : $t229, $l19, $l5, $l6)) & 1) === 0))) { continue 1; }
goto B33;
B59:
namespace\f48(512215226, 43);
namespace\__trap();
B58:
namespace\f48(512215226, 89);
namespace\__trap();
B57:
namespace\f48(512215226, 172);
namespace\__trap();
B56:
namespace\f45(512215226, 204);
namespace\__trap();
B55:
namespace\f48(512215226, 293);
namespace\__trap();
B54:
namespace\f48(512215226, 574);
namespace\__trap();
B53:
namespace\f48(213691075, 1);
namespace\__trap();
B52:
namespace\f48(213691075, 14);
namespace\__trap();
B51:
namespace\f64(($l7 + 360) & 0xFFFFFFFF);
goto B33;
B50:
$l13 = (namespace\__loadI32($l0 + 144));
$l14 = (namespace\__loadI32((($l13 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l14 === 4294967295))) { continue 1; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B715; }
if ((((namespace\__loadI328U((((($l13 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) === 0))) { continue 1; }
goto B33;
B715:
namespace\f48(512215226, 515);
namespace\__trap();
B49:
if (((((F982::run($l0, $l2, 1239296)) & 1) === 0))) { goto B33; }
F720::run(($l7 + 208) & 0xFFFFFFFF, $l0, $l2, 1246832);
if (((namespace\__loadI328U($l7 + 208)))) { goto B731; }
$l19 = 4;
$l14 = 0;
$l13 = 1050532;
$l17 = 0;
goto B730;
B731:
$l17 = (namespace\__loadI64($l7 + 232));
$l19 = (namespace\__loadI64($l7 + 224));
$l14 = (namespace\__loadI32($l7 + 220));
$l13 = (namespace\__loadI32($l7 + 216));
B730:
namespace\__zero24($l7 + 216);
namespace\__storeI64($l7 + 208, 0);
namespace\__storeI64($l7 + 352, $l17);
namespace\__storeI64($l7 + 344, $l19);
namespace\__storeI32($l7 + 340, $l14);
namespace\__storeI32($l7 + 336, $l13);
namespace\f65(($l7 + 32) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF);
$l17 = (namespace\__loadI64($l7 + 48));
$l19 = (namespace\__loadI64($l7 + 40));
$l14 = (namespace\__loadI32($l7 + 36));
$l13 = (namespace\__loadI32($l7 + 32));
if ((((namespace\__loadI64($l7 + 352)) < 1))) { goto B767; }
namespace\f64(($l7 + 336) & 0xFFFFFFFF);
B767:
namespace\__storeI64($l7 + 320, $l19);
namespace\__storeI32($l7 + 316, $l14);
namespace\__storeI32($l7 + 312, $l13);
namespace\__storeI64($l7 + 328, $l17);
F887::run(($l7 + 8) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l7 + 24));
$l23 = (namespace\__loadI64($l7 + 16));
$l13 = (namespace\__loadI32($l7 + 12));
$l14 = (namespace\__loadI32($l7 + 8));
if ((($l17 < 1))) { goto B786; }
namespace\f64(($l7 + 312) & 0xFFFFFFFF);
B786:
namespace\__storeI32($l7 + 444, $l13);
namespace\__storeI32($l7 + 440, $l14);
namespace\__storeI64($l7 + 456, $l19);
namespace\__storeI64($l7 + 448, $l23);
$l13 = 0;
$l17 = namespace\__add64(((($l19 < -6917529027641081856)) ? (((($l19 >> 56) & 255)) & 31) : $l23), -5);
if ((((3 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B796; }
$t259 = ($l17 & 0xFFFFFFFF);
if ($t259 === 0) { goto B800; } elseif ($t259 === 1) { goto B796; } elseif ($t259 === 2) { goto B796; } elseif ($t259 === 3) { goto B801; } else { goto B800; }
B801:
if ((((namespace\__loadI64(((($l19 < -6917529027641081856)) ? (($l7 + 440) & 0xFFFFFFFF) : $l14))) !== 8678263220334848099))) { goto B796; }
$l14 = ($l7 + 440) & 0xFFFFFFFF;
if ((($l19 < 1))) { continue 1; }
goto B48;
B800:
$l13 = (int)(((namespace\f21((($l19 < -6917529027641081856)) ? (($l7 + 440) & 0xFFFFFFFF) : $l14, 1054600, 5)) === 0));
B796:
if ((($l19 < 1))) { goto B816; }
namespace\f64(($l7 + 440) & 0xFFFFFFFF);
B816:
if (($l13)) { continue 1; }
goto B33;
B48:
namespace\f64($l14);
continue 1;
B47:
$l13 = (namespace\__loadI32($l0 + 144));
$l14 = (namespace\__loadI32((($l13 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l14 === 4294967295))) { continue 1; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B834; }
if ((((namespace\__loadI328U((((($l13 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) === 0))) { continue 1; }
goto B33;
B834:
namespace\f48(512215226, 392);
namespace\__trap();
B46:
$l21 = (namespace\__loadI32((((namespace\__loadI32($l1 + 96)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l14 = ($l21 - $l14) & 0xFFFFFFFF;
if ((($l14 > $l21))) { goto B846; }
$l14 = ($l14 + 1) & 0xFFFFFFFF;
if ((($l14 === 0))) { goto B845; }
$t276 = namespace\__loadI32($l13 + 8);
$t277 = namespace\__loadI32($l13 + 12);
if (((F1613::run($l14, $t276, $t277)) & 1)) { continue 1; }
goto B33;
B846:
namespace\f45(512215226, 367);
namespace\__trap();
B845:
namespace\f45(512215226, 366);
namespace\__trap();
B45:
$t280 = namespace\__loadI64($l1 + 8);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t280 ^ \PHP_INT_MIN)))) { goto B33; }
$l14 = (namespace\__loadI32((((namespace\__loadI32($l1)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l14 === 0))) { goto B33; }
$t285 = namespace\__loadI64($l1 + 32);
if (((($l11 ^ \PHP_INT_MIN) < ($t285 ^ \PHP_INT_MIN)))) { goto B877; }
namespace\f48(512215226, 248);
namespace\__trap();
B877:
$l13 = (namespace\__loadI32((((namespace\__loadI32($l1 + 24)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l14 = ($l13 - $l14) & 0xFFFFFFFF;
if ((($l14 > $l13))) { goto B885; }
$l14 = ($l14 + 1) & 0xFFFFFFFF;
if ((($l14 === 0))) { goto B884; }
if (((F1613::run($l14, $l20, $l22)) & 1)) { continue 1; }
goto B33;
B885:
namespace\f45(512215226, 247);
namespace\__trap();
B884:
namespace\f45(512215226, 246);
namespace\__trap();
B44:
$t293 = namespace\__loadI64($l1 + 8);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t293 ^ \PHP_INT_MIN)))) { goto B33; }
$l14 = (namespace\__loadI32((((namespace\__loadI32($l1)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l14 === 0))) { goto B33; }
if (((F1613::run($l14, $l16, $l15)) & 1)) { continue 1; }
break;
}
B33:
$__bloodpdfEngineG0 = ($l7 + 464) & 0xFFFFFFFF;
return (int)(!(($l12 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)));
}
}
