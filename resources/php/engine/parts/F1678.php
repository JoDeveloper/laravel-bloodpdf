<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1678 {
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
if ((($l12 !== $l4))) { goto B35; }
$l12 = $l4;
goto B32;
B35:
$l8 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l13 = ($l3 + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t2 = (namespace\__loadI328U($l13));
if ($t2 === 0) { goto B71; } elseif ($t2 === 1) { goto B83; } elseif ($t2 === 2) { goto B70; } elseif ($t2 === 3) { goto B69; } elseif ($t2 === 4) { goto B82; } elseif ($t2 === 5) { goto B68; } elseif ($t2 === 6) { goto B81; } elseif ($t2 === 7) { goto B80; } elseif ($t2 === 8) { goto B79; } elseif ($t2 === 9) { goto B78; } elseif ($t2 === 10) { goto B67; } elseif ($t2 === 11) { goto B66; } elseif ($t2 === 12) { goto B77; } elseif ($t2 === 13) { goto B76; } elseif ($t2 === 14) { goto B65; } elseif ($t2 === 15) { goto B64; } elseif ($t2 === 16) { goto B63; } elseif ($t2 === 17) { goto B75; } elseif ($t2 === 18) { goto B61; } elseif ($t2 === 19) { goto B62; } elseif ($t2 === 20) { goto B60; } elseif ($t2 === 21) { goto B74; } elseif ($t2 === 22) { goto B59; } elseif ($t2 === 23) { goto B73; } elseif ($t2 === 24) { goto B73; } elseif ($t2 === 25) { goto B72; } elseif ($t2 === 26) { goto B32; } elseif ($t2 === 27) { goto B32; } else { goto B71; }
B83:
$t3 = namespace\__loadI64($l1 + 8);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B32; }
$l14 = (namespace\__loadI32((((namespace\__loadI32($l1)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l14 === 0))) { goto B32; }
$t8 = namespace\__loadI64($l1 + 32);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN)))) { goto B58; }
$t11 = namespace\__loadI32((((namespace\__loadI32($l1 + 24)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
if ((($l14 === $t11))) { continue 1; }
goto B32;
B82:
$t13 = namespace\__loadI64($l1 + 80);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t13 ^ \PHP_INT_MIN)))) { goto B32; }
$l14 = (namespace\__loadI32((((namespace\__loadI32($l1 + 72)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l14 === 0))) { goto B32; }
$t18 = namespace\__loadI64($l1 + 104);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t18 ^ \PHP_INT_MIN)))) { goto B57; }
$t21 = namespace\__loadI32((((namespace\__loadI32($l1 + 96)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
if ((($l14 === $t21))) { continue 1; }
goto B32;
B81:
$l15 = (namespace\__loadI32($l13 + 12));
$l16 = (namespace\__loadI32($l13 + 8));
$l17 = (namespace\__loadI64($l13 + 24));
if ((($l17 === 0))) { goto B43; }
$l18 = (namespace\__loadI32($l13 + 16));
if (((((F1680::run($l0, $l1, $l2, $l18, $l17, $l5, $l6)) & 1) === 0))) { goto B32; }
$l19 = (namespace\__loadI64($l0 + 152));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B137; }
$l20 = (namespace\__loadI32($l0 + 144));
$l14 = (namespace\__loadI32((($l20 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l14 === 4294967295))) { goto B32; }
if (((($l14 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B136; }
namespace\f48(512215226, 153);
namespace\__trap();
B137:
namespace\f48(512215226, 140);
namespace\__trap();
B136:
$l14 = ((($l20 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l21 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = (namespace\__loadI32($l14));
if ((($l14 === 4294967295))) { goto B159; }
if ((((namespace\__loadI32($l6)) === 0))) { goto B159; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B56; }
$l13 = ($l20 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l13 + 26)) !== 1))) { goto B171; }
if ((($l14 !== $l2))) { goto B176; }
$l21 = ($l21 + 1) & 0xFFFFFFFF;
if (($l21)) { goto B158; }
namespace\f45(512215226, 187);
namespace\__trap();
B176:
if (((((F1680::run($l0, $l1, $l14, $l18, $l17, $l5, $l6)) & 1) === 0))) { goto B171; }
$l21 = ($l21 + 1) & 0xFFFFFFFF;
if ((($l21 === 0))) { goto B55; }
B171:
$l14 = ($l13 + 8) & 0xFFFFFFFF;
continue 1;
}
B159:
if ((($l21 === 0))) { goto B32; }
B158:
if (((F1681::run($l21, $l16, $l15)) & 1)) { continue 1; }
goto B32;
B80:
$l18 = (namespace\__loadI32($l13 + 12));
$l21 = (namespace\__loadI32($l13 + 8));
$l17 = (namespace\__loadI64($l13 + 24));
if ((($l17 === 0))) { goto B44; }
$l20 = (namespace\__loadI32($l13 + 16));
if (((((F1680::run($l0, $l1, $l2, $l20, $l17, $l5, $l6)) & 1) === 0))) { goto B32; }
$l19 = (namespace\__loadI64($l0 + 152));
if (((($l11 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B217; }
namespace\f48(512215226, 275);
namespace\__trap();
B217:
$l13 = (namespace\__loadI32($l0 + 144));
$l16 = 1;
$l14 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = (namespace\__loadI32((($l13 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8));
if ((($l14 === 4294967295))) { goto B229; }
if ((((namespace\__loadI32($l6)) === 0))) { goto B229; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B54; }
if ((((namespace\__loadI328U((($l13 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26)) !== 1))) { continue 1; }
if (((((F1680::run($l0, $l1, $l14, $l20, $l17, $l5, $l6)) & 1) === 0))) { continue 1; }
$l16 = ($l16 + 1) & 0xFFFFFFFF;
if (($l16)) { continue 1; }
break;
}
namespace\f45(512215226, 311);
namespace\__trap();
B229:
if (((F1681::run($l16, $l21, $l18)) & 1)) { continue 1; }
goto B32;
B79:
$t73 = namespace\__loadI64($l1 + 80);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t73 ^ \PHP_INT_MIN)))) { goto B32; }
$l14 = (namespace\__loadI32((((namespace\__loadI32($l1 + 72)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l14 === 0))) { goto B32; }
$t78 = namespace\__loadI32($l13 + 8);
$t79 = namespace\__loadI32($l13 + 12);
if (((F1681::run($l14, $t78, $t79)) & 1)) { continue 1; }
goto B32;
B78:
$t82 = namespace\__loadI64($l1 + 80);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t82 ^ \PHP_INT_MIN)))) { goto B32; }
$l14 = (namespace\__loadI32((((namespace\__loadI32($l1 + 72)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l14 === 0))) { goto B32; }
$t87 = namespace\__loadI64($l1 + 104);
if (((($l11 ^ \PHP_INT_MIN) < ($t87 ^ \PHP_INT_MIN)))) { goto B45; }
namespace\f48(512215226, 368);
namespace\__trap();
B77:
if (((F1677::run($l0, $l2, 1248608)) & 1)) { goto B289; }
if (((((F1677::run($l0, $l2, 1221936)) & 1) === 0))) { goto B32; }
B289:
if (((F1019::run($l0, $l2, 1231032)) & 1)) { continue 1; }
goto B32;
B76:
if (((F1677::run($l0, $l2, 1244912)) & 1)) { goto B48; }
if (((((F1677::run($l0, $l2, 1248704)) & 1) === 0))) { goto B32; }
if (((F1019::run($l0, $l2, 1239440)) & 1)) { continue 1; }
goto B32;
B75:
if (((F1682::run($l0, $l2)) & 1)) { goto B313; }
if (((((F1677::run($l0, $l2, 1244912)) & 1) === 0))) { goto B32; }
F285::run(($l7 + 176) & 0xFFFFFFFF, $l0, $l2, 1247072);
if (((namespace\__loadI328U($l7 + 176)))) { goto B322; }
$l19 = 4;
$l14 = 0;
$l13 = 1050546;
$l17 = 0;
goto B321;
B322:
$l17 = (namespace\__loadI64($l7 + 200));
$l19 = (namespace\__loadI64($l7 + 192));
$l14 = (namespace\__loadI32($l7 + 188));
$l13 = (namespace\__loadI32($l7 + 184));
B321:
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
if ((((namespace\__loadI64($l7 + 304)) < 1))) { goto B358; }
namespace\f64(($l7 + 288) & 0xFFFFFFFF);
B358:
namespace\__storeI64($l7 + 272, $l19);
namespace\__storeI32($l7 + 268, $l14);
namespace\__storeI32($l7 + 264, $l13);
namespace\__storeI64($l7 + 280, $l17);
F284::run(($l7 + 56) & 0xFFFFFFFF, ($l7 + 264) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l7 + 72));
namespace\__storeI64($l7 + 168, $l19);
$l22 = (namespace\__loadI64($l7 + 64));
namespace\__storeI64($l7 + 160, $l22);
namespace\__storeI32($l7 + 156, (namespace\__loadI32($l7 + 60)));
$l14 = (namespace\__loadI32($l7 + 56));
namespace\__storeI32($l7 + 152, $l14);
if ((($l17 < 1))) { goto B380; }
namespace\f64(($l7 + 264) & 0xFFFFFFFF);
B380:
$l13 = (int)(($l19 < -6917529027641081856));
if ((((($l13) ? (((($l19 >> 56) & 255)) & 31) : $l22) !== 6))) { goto B385; }
$l14 = (namespace\f21(($l13) ? (($l7 + 152) & 0xFFFFFFFF) : $l14, 1055235, 6));
if ((($l19 < 1))) { goto B391; }
namespace\f64(($l7 + 152) & 0xFFFFFFFF);
B391:
if (($l14)) { goto B313; }
goto B32;
B385:
if ((($l19 < 1))) { goto B313; }
namespace\f64(($l7 + 152) & 0xFFFFFFFF);
B313:
if (((((F1019::run($l0, $l2, 1221792)) & 1) === 0))) { continue 1; }
goto B32;
B74:
$l20 = ($l13 + 8) & 0xFFFFFFFF;
$l14 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 4294967295))) { goto B32; }
F285::run(($l7 + 384) & 0xFFFFFFFF, $l0, $l14, 1230960);
if ((((namespace\__loadI328U($l7 + 384)) === 0))) { goto B416; }
namespace\__storeI64($l7 + 432, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l7 + 424, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l7 + 416, (namespace\__loadI64($l10)));
namespace\f65(($l7 + 128) & 0xFFFFFFFF, ($l7 + 416) & 0xFFFFFFFF);
$l17 = (namespace\__loadI64($l7 + 144));
$l19 = (namespace\__loadI64($l7 + 136));
$l14 = (namespace\__loadI32($l7 + 132));
$l21 = (namespace\__loadI32($l7 + 128));
if ((((namespace\__loadI64($l7 + 432)) < 1))) { goto B435; }
namespace\f64(($l7 + 416) & 0xFFFFFFFF);
B435:
namespace\__storeI64($l7 + 248, $l19);
namespace\__storeI32($l7 + 244, $l14);
namespace\__storeI32($l7 + 240, $l21);
namespace\__storeI64($l7 + 256, $l17);
F284::run(($l7 + 104) & 0xFFFFFFFF, ($l7 + 240) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l7 + 120));
$l22 = (namespace\__loadI64($l7 + 112));
$l21 = (namespace\__loadI32($l7 + 108));
$l14 = (namespace\__loadI32($l7 + 104));
if ((($l17 < 1))) { goto B454; }
namespace\f64(($l7 + 240) & 0xFFFFFFFF);
B454:
namespace\__storeI32($l7 + 364, $l21);
$l17 = (namespace\__loadI64($l13 + 24));
$l23 = (namespace\__loadI64($l13 + 16));
namespace\__storeI64($l7 + 376, $l19);
namespace\__storeI64($l7 + 368, $l22);
$l21 = (namespace\__loadI32($l13 + 8));
namespace\__storeI32($l7 + 360, $l14);
$l13 = (int)(($l19 < -6917529027641081856));
$l14 = ($l13) ? (($l7 + 360) & 0xFFFFFFFF) : $l14;
$l22 = ($l13) ? (((($l19 >> 56) & 255)) & 31) : $l22;
$l13 = (int)(($l17 < -6917529027641081856));
$l17 = ($l13) ? (((($l17 >> 56) & 255)) & 31) : $l23;
if ((($l22 !== $l17))) { goto B471; }
if ((($l22 === 0))) { goto B477; }
if (((namespace\f21($l14, ($l13) ? $l20 : $l21, ($l22 & 0xFFFFFFFF))))) { goto B471; }
B477:
$l14 = ($l7 + 360) & 0xFFFFFFFF;
if ((($l19 < 1))) { continue 2; }
goto B47;
B471:
if (((((namespace\f66(($l7 + 360) & 0xFFFFFFFF, $l20)) & 1) === 0))) { goto B490; }
if ((!(($l17 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B489; }
$l14 = (namespace\__loadI328U((($l14 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l19 < 1))) { goto B498; }
namespace\f64(($l7 + 360) & 0xFFFFFFFF);
B498:
if (((($l14 & 255) === 45))) { continue 2; }
goto B32;
B490:
if ((($l19 < 1))) { goto B32; }
goto B50;
B489:
if ((($l19 >= 1))) { goto B50; }
goto B32;
B416:
$t162 = namespace\__loadI64($l0 + 152);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t162 ^ \PHP_INT_MIN)))) { goto B53; }
$l14 = (namespace\__loadI32((((namespace\__loadI32($l0 + 144)) + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
continue 1;
}
B73:
$t166 = namespace\__loadI32($l13 + 8);
$l19 = (namespace\__loadI64($l13 + 16));
if (((F1680::run($l0, $l1, $l2, (($l19 === 0)) ? 1299584 : $t166, $l19, $l5, $l6)) & 1)) { continue 1; }
goto B32;
B72:
$l19 = (namespace\__loadI64($l13 + 16));
$l14 = 80;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l19 === 0))) { goto B32; }
if ((((namespace\__loadI32($l6)) === 0))) { goto B32; }
$l20 = (namespace\__loadI32($l13 + 8));
$l21 = ($l20 + $l14) & 0xFFFFFFFF;
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : namespace\__add64($l19, -1));
$l18 = ($l14 + 88) & 0xFFFFFFFF;
$l14 = $l18;
$t175 = namespace\__loadI328U($l21);
if (((F1683::run($l0, $l1, $l2, $t175, ((($l20 + $l18) & 0xFFFFFFFF) + 4294967128) & 0xFFFFFFFF, 0, $l9, $l6)) & 1)) { continue 2; }
continue 1;
}
B71:
$t178 = namespace\__loadI64($l1 + 8);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t178 ^ \PHP_INT_MIN)))) { goto B32; }
if ((((namespace\__loadI32((((namespace\__loadI32($l1)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === 1))) { continue 1; }
goto B32;
B70:
$t183 = namespace\__loadI64($l1 + 32);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t183 ^ \PHP_INT_MIN)))) { goto B32; }
if ((((namespace\__loadI32((((namespace\__loadI32($l1 + 24)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === 1))) { continue 1; }
goto B32;
B69:
$t188 = namespace\__loadI64($l1 + 80);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t188 ^ \PHP_INT_MIN)))) { goto B32; }
if ((((namespace\__loadI32((((namespace\__loadI32($l1 + 72)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === 1))) { continue 1; }
goto B32;
B68:
$t193 = namespace\__loadI64($l1 + 104);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t193 ^ \PHP_INT_MIN)))) { goto B32; }
if ((((namespace\__loadI32((((namespace\__loadI32($l1 + 96)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === 1))) { continue 1; }
goto B32;
B67:
$l19 = (namespace\__loadI64($l0 + 152));
if (((($l11 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B46; }
namespace\f48(512215226, 382);
namespace\__trap();
B66:
$l19 = (namespace\__loadI64($l0 + 152));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B52; }
$l21 = (namespace\__loadI32($l0 + 144));
$l13 = ((($l21 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = (namespace\__loadI32($l13));
if ((($l14 === 4294967295))) { continue 2; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B51; }
$l14 = ($l21 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l20 = (namespace\__loadI328U($l14 + 26));
if ((($l20 === 1))) { goto B32; }
$l13 = ($l14 + 8) & 0xFFFFFFFF;
if ((($l20 !== 2))) { continue 1; }
if ((((namespace\__loadI32($l14 + 16)) === 0))) { continue 1; }
goto B32;
}
B65:
if (((F1684::run($l0, $l2)) & 1)) { continue 1; }
goto B32;
B64:
if (((((F1685::run($l0, $l2)) & 1) === 0))) { goto B32; }
if (((((F1684::run($l0, $l2)) & 1) === 0))) { continue 1; }
goto B32;
B63:
if (((((F1682::run($l0, $l2)) & 1) === 0))) { goto B32; }
if (((F1019::run($l0, $l2, 1221792)) & 1)) { continue 1; }
goto B32;
B62:
if (((F1686::run($l0, $l2)) & 1)) { continue 1; }
goto B32;
B61:
if (((((F1686::run($l0, $l2)) & 1) === 0))) { continue 1; }
goto B32;
B60:
$l19 = (namespace\__loadI64($l0 + 152));
if (((($l11 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B49; }
namespace\f48(512215226, 505);
namespace\__trap();
B59:
$t227 = namespace\__loadI32($l13 + 8);
$l19 = (namespace\__loadI64($l13 + 16));
if (((((F1680::run($l0, $l1, $l2, (($l19 === 0)) ? 1299584 : $t227, $l19, $l5, $l6)) & 1) === 0))) { continue 1; }
goto B32;
B58:
namespace\f48(512215226, 43);
namespace\__trap();
B57:
namespace\f48(512215226, 89);
namespace\__trap();
B56:
namespace\f48(512215226, 172);
namespace\__trap();
B55:
namespace\f45(512215226, 204);
namespace\__trap();
B54:
namespace\f48(512215226, 293);
namespace\__trap();
B53:
namespace\f48(512215226, 574);
namespace\__trap();
B52:
namespace\f48(213691075, 1);
namespace\__trap();
B51:
namespace\f48(213691075, 14);
namespace\__trap();
B50:
namespace\f64(($l7 + 360) & 0xFFFFFFFF);
goto B32;
B49:
$l13 = (namespace\__loadI32($l0 + 144));
$l14 = (namespace\__loadI32((($l13 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l14 === 4294967295))) { continue 1; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B706; }
if ((((namespace\__loadI328U((($l13 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26)) === 0))) { continue 1; }
goto B32;
B706:
namespace\f48(512215226, 515);
namespace\__trap();
B48:
if (((((F1019::run($l0, $l2, 1239512)) & 1) === 0))) { goto B32; }
F285::run(($l7 + 208) & 0xFFFFFFFF, $l0, $l2, 1247072);
if (((namespace\__loadI328U($l7 + 208)))) { goto B722; }
$l19 = 4;
$l14 = 0;
$l13 = 1050546;
$l17 = 0;
goto B721;
B722:
$l17 = (namespace\__loadI64($l7 + 232));
$l19 = (namespace\__loadI64($l7 + 224));
$l14 = (namespace\__loadI32($l7 + 220));
$l13 = (namespace\__loadI32($l7 + 216));
B721:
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
if ((((namespace\__loadI64($l7 + 352)) < 1))) { goto B758; }
namespace\f64(($l7 + 336) & 0xFFFFFFFF);
B758:
namespace\__storeI64($l7 + 320, $l19);
namespace\__storeI32($l7 + 316, $l14);
namespace\__storeI32($l7 + 312, $l13);
namespace\__storeI64($l7 + 328, $l17);
F284::run(($l7 + 8) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l7 + 24));
$l22 = (namespace\__loadI64($l7 + 16));
$l13 = (namespace\__loadI32($l7 + 12));
$l14 = (namespace\__loadI32($l7 + 8));
if ((($l17 < 1))) { goto B777; }
namespace\f64(($l7 + 312) & 0xFFFFFFFF);
B777:
namespace\__storeI32($l7 + 444, $l13);
namespace\__storeI32($l7 + 440, $l14);
namespace\__storeI64($l7 + 456, $l19);
namespace\__storeI64($l7 + 448, $l22);
$l13 = 0;
$l17 = namespace\__add64(((($l19 < -6917529027641081856)) ? (((($l19 >> 56) & 255)) & 31) : $l22), -5);
if ((((3 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B787; }
$t257 = ($l17 & 0xFFFFFFFF);
if ($t257 === 0) { goto B791; } elseif ($t257 === 1) { goto B787; } elseif ($t257 === 2) { goto B787; } elseif ($t257 === 3) { goto B792; } else { goto B791; }
B792:
if (((namespace\f21((($l19 < -6917529027641081856)) ? (($l7 + 440) & 0xFFFFFFFF) : $l14, 1050228, 8)))) { goto B787; }
$l14 = ($l7 + 440) & 0xFFFFFFFF;
if ((($l19 < 1))) { continue 1; }
goto B47;
B791:
$l13 = (int)(((namespace\f21((($l19 < -6917529027641081856)) ? (($l7 + 440) & 0xFFFFFFFF) : $l14, 1054693, 5)) === 0));
B787:
if ((($l19 < 1))) { goto B807; }
namespace\f64(($l7 + 440) & 0xFFFFFFFF);
B807:
if (($l13)) { continue 1; }
goto B32;
B47:
namespace\f64($l14);
continue 1;
B46:
$l13 = (namespace\__loadI32($l0 + 144));
$l14 = (namespace\__loadI32((($l13 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l14 === 4294967295))) { continue 1; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B825; }
if ((((namespace\__loadI328U((($l13 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26)) === 0))) { continue 1; }
goto B32;
B825:
namespace\f48(512215226, 392);
namespace\__trap();
B45:
$l20 = (namespace\__loadI32((((namespace\__loadI32($l1 + 96)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l14 = ($l20 - $l14) & 0xFFFFFFFF;
if ((($l14 > $l20))) { goto B837; }
$l14 = ($l14 + 1) & 0xFFFFFFFF;
if ((($l14 === 0))) { goto B836; }
$t274 = namespace\__loadI32($l13 + 8);
$t275 = namespace\__loadI32($l13 + 12);
if (((F1681::run($l14, $t274, $t275)) & 1)) { continue 1; }
goto B32;
B837:
namespace\f45(512215226, 367);
namespace\__trap();
B836:
namespace\f45(512215226, 366);
namespace\__trap();
B44:
$t278 = namespace\__loadI64($l1 + 8);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t278 ^ \PHP_INT_MIN)))) { goto B32; }
$l14 = (namespace\__loadI32((((namespace\__loadI32($l1)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l14 === 0))) { goto B32; }
$t283 = namespace\__loadI64($l1 + 32);
if (((($l11 ^ \PHP_INT_MIN) < ($t283 ^ \PHP_INT_MIN)))) { goto B868; }
namespace\f48(512215226, 248);
namespace\__trap();
B868:
$l13 = (namespace\__loadI32((((namespace\__loadI32($l1 + 24)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l14 = ($l13 - $l14) & 0xFFFFFFFF;
if ((($l14 > $l13))) { goto B876; }
$l14 = ($l14 + 1) & 0xFFFFFFFF;
if ((($l14 === 0))) { goto B875; }
if (((F1681::run($l14, $l21, $l18)) & 1)) { continue 1; }
goto B32;
B876:
namespace\f45(512215226, 247);
namespace\__trap();
B875:
namespace\f45(512215226, 246);
namespace\__trap();
B43:
$t291 = namespace\__loadI64($l1 + 8);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t291 ^ \PHP_INT_MIN)))) { goto B32; }
$l14 = (namespace\__loadI32((((namespace\__loadI32($l1)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l14 === 0))) { goto B32; }
if (((F1681::run($l14, $l16, $l15)) & 1)) { continue 1; }
break;
}
B32:
$__bloodpdfEngineG0 = ($l7 + 464) & 0xFFFFFFFF;
return (int)(!(($l12 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)));
}
}
