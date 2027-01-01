<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1023 {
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
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l4 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((($l2 === 0))) { goto B36; }
if (($l3 & 1)) { goto B40; }
$l5 = ((namespace\f272($l2, 1, 1695933443)) & 0xFFFFFFFF);
goto B39;
B40:
$l5 = ((F271::run($l2, 1, 1695933443)) & 0xFFFFFFFF);
$l6 = ($l2 & 0xFFFFFFFF);
if ((($l6 === 0))) { goto B39; }
namespace\__fill($__bloodpdfEngineM, $l5, 1, $l6);
B39:
$l7 = $l3 & 1;
$l8 = (namespace\f272($l2, 1, 1695933443));
$l9 = ($l8 & 0xFFFFFFFF);
$l10 = (namespace\f272($l2, 1, 1695933443));
$l11 = ($l10 & 0xFFFFFFFF);
$l12 = 0;
$l13 = 0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = ($l13 & 0xFFFFFFFF);
$l15 = ($l1 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l13))) { goto B70; }
$l16 = (F1024::run((namespace\__loadI32($l15)))) & 255;
namespace\__storeI328((($l9 + $l6) & 0xFFFFFFFF), $l16);
namespace\__storeI328((($l11 + $l6) & 0xFFFFFFFF), $l16);
if ((($l16 === 10))) { goto B69; }
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
if ((((($l16 + 4294967284) & 0xFFFFFFFF) > 8))) { continue 1; }
break;
}
$l12 = ((int)(($l16 === 19))) | $l12;
goto B68;
B70:
if (($l14 & 1)) { goto B97; }
$l6 = 0;
namespace\f78(($l4 + 48) & 0xFFFFFFFF, 0, 0, 0, 4, $l2, 0, 1695933443);
namespace\__storeI64($l4 + 272, 0);
namespace\__storeI32($l4 + 268, 0);
namespace\__storeI64($l4 + 280, (namespace\__loadI64($l4 + 64)));
namespace\__storeI6432($l4 + 264, (namespace\__loadI64($l4 + 48)));
$l13 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B96; }
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
namespace\f134(($l4 + 264) & 0xFFFFFFFF, $l6);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
B97:
if (($l12 & 1)) { goto B95; }
$l15 = ($l2 & 0xFFFFFFFF);
$l17 = 0;
$l18 = 0;
goto B94;
B96:
$l16 = (namespace\__loadI32($l4 + 264));
$l13 = (namespace\__loadI64($l4 + 272));
$l6 = ($l3 & 1) ? 2 : 1;
F1025::run($l1, $l2, $l9, $l2, (($l13 === 0)) ? 1299392 : $l16, $l13, $l7, $l6, $l6, $l11, $l2, $l5, $l2);
if ((((namespace\__loadI64($l4 + 280)) === 0))) { goto B92; }
$l13 = $l16;
goto B93;
B95:
$l13 = (namespace\f272($l2, 1, 1695933443));
namespace\__zero24($l4 + 240);
$l18 = ($l13 & 0xFFFFFFFF);
$l15 = ($l2 & 0xFFFFFFFF);
$l6 = 0;
$l13 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B153; }
$l16 = (namespace\__loadI328U((($l9 + $l6) & 0xFFFFFFFF)));
if (((((($l16 + 4294967279) & 0xFFFFFFFF) & 255) >= 3))) { goto B152; }
namespace\f134(($l4 + 240) & 0xFFFFFFFF, $l6);
goto B151;
B153:
if ((((namespace\__loadI64($l4 + 256)) === 0))) { goto B147; }
namespace\f85((namespace\__loadI6432U($l4 + 240)));
goto B147;
B152:
$l12 = $l16 & 255;
if ((($l12 !== 20))) { goto B170; }
$l19 = (namespace\__loadI64($l4 + 248));
if ((($l19 === 0))) { goto B151; }
namespace\__storeI64($l4 + 248, (\is_int($v64 = $l19 + -1) ? $v64 : namespace\__add64($l19, -1)));
goto B151;
B170:
if (((((($l16 + 4294967295) & 0xFFFFFFFF) & 255) >= 3))) { goto B151; }
$l19 = (namespace\__loadI64($l4 + 248));
if ((($l19 === 0))) { goto B151; }
$l16 = (namespace\__loadI32((((((namespace\__loadI32($l4 + 240)) + (((($l19 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
if ((($l16 >= $l15))) { goto B148; }
if ((((namespace\__loadI328U((($l9 + $l16) & 0xFFFFFFFF))) !== 19))) { goto B151; }
$l16 = ($l18 + $l16) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l16)))) { goto B151; }
namespace\__storeI328($l16, (($l12 === 1)) ? 1 : 2);
B151:
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
B148:
namespace\f48(847966721, 182);
namespace\__trap();
B147:
$l17 = $l2;
B94:
namespace\f75(($l4 + 32) & 0xFFFFFFFF, 0, 0, 0, 4, 1695933443);
$l13 = (namespace\__loadI64($l4 + 40));
$l6 = (namespace\__loadI32($l4 + 32));
namespace\__storeI32($l6, $l3 & 1);
namespace\__storeI64($l4 + 224, 1);
namespace\__storeI32($l4 + 220, 0);
namespace\__storeI64($l4 + 192, 0);
namespace\__storeI64($l4 + 200, 0);
namespace\__storeI64($l4 + 208, 0);
namespace\__storeI64($l4 + 232, $l13);
namespace\__storeI32($l4 + 216, $l6);
$l20 = (F271::run($l2, 4, 1695933443));
$l21 = ($l20 & 0xFFFFFFFF);
$l6 = $l21;
$l13 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\__storeI32($l6, $l15);
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
if ((($l13 !== 0))) { continue 1; }
break;
}
$l22 = (namespace\f272($l2, 1, 1695933443));
$l23 = ($l22 & 0xFFFFFFFF);
$l24 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l2))) { goto B254; }
$l19 = (namespace\__loadI64($l4 + 224));
$l26 = (\is_int($v64 = $l19 + -1) ? $v64 : namespace\__add64($l19, -1));
if ((!(($l19 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B253; }
namespace\f45(847966721, 238);
namespace\__trap();
B254:
if ((((namespace\__loadI64($l4 + 208)) === 0))) { goto B265; }
namespace\f85((namespace\__loadI6432U($l4 + 192)));
B265:
if ((((namespace\__loadI64($l4 + 232)) === 0))) { goto B272; }
namespace\f85((namespace\__loadI6432U($l4 + 216)));
B272:
if ((($l17 === 0))) { goto B279; }
namespace\f85($l18);
B279:
$l6 = 0;
namespace\f78(($l4 + 8) & 0xFFFFFFFF, 0, 0, 0, 4, $l2, 0, 1695933443);
namespace\__storeI64($l4 + 176, 0);
namespace\__storeI32($l4 + 172, 0);
namespace\__storeI64($l4 + 184, (namespace\__loadI64($l4 + 24)));
namespace\__storeI6432($l4 + 168, (namespace\__loadI64($l4 + 8)));
$l13 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B296; }
$l16 = (namespace\__loadI328U((($l9 + $l6) & 0xFFFFFFFF)));
if ((($l16 > 16))) { goto B299; }
if ((((1 << ($l16 & 31)) & 0xFFFFFFFF) & 128000)) { goto B295; }
B299:
namespace\f134(($l4 + 168) & 0xFFFFFFFF, $l6);
goto B295;
B296:
namespace\__zero24($l4 + 144);
namespace\__storeI64($l4 + 120, 0);
namespace\__storeI64($l4 + 128, 0);
namespace\__storeI64($l4 + 136, 0);
$l27 = (F271::run($l2, 4, 1695933443));
$l12 = ($l27 & 0xFFFFFFFF);
$l6 = $l12;
$l13 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\__storeI32($l6, $l15);
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
if ((($l13 !== 0))) { continue 1; }
break;
}
$l3 = ($l2 & 0xFFFFFFFF);
$l13 = 0;
$l28 = (namespace\__loadI32($l4 + 168));
$l29 = (namespace\__loadI64($l4 + 176));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l19 = $l13;
if ((!(($l19 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B351; }
$l24 = ($l19 & 0xFFFFFFFF);
$l16 = ($l28 + (($l24 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l6 = (namespace\__loadI32($l16));
if ((($l6 >= $l3))) { goto B350; }
$l30 = (namespace\__loadI32($l4 + 152));
$l25 = (namespace\__loadI328U((($l5 + $l6) & 0xFFFFFFFF))) & 255;
$l13 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 !== $l13))) { goto B371; }
$l13 = $l29;
goto B368;
B371:
$l6 = (namespace\__loadI32($l16));
if ((($l6 >= $l3))) { goto B349; }
if ((((namespace\__loadI328U((($l5 + $l6) & 0xFFFFFFFF))) !== $l25))) { goto B368; }
if ((!(($l19 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B384; }
if (((namespace\__loadI328U((($l23 + $l6) & 0xFFFFFFFF))))) { goto B368; }
B384:
$l6 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
namespace\__storeI32((($l12 + $l6) & 0xFFFFFFFF), $l30);
$l16 = ($l16 + 4) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
if ((((namespace\__loadI32((($l21 + $l6) & 0xFFFFFFFF))) >= $l15))) { continue 1; }
break;
}
B368:
namespace\f134(($l4 + 144) & 0xFFFFFFFF, $l24);
namespace\f134(($l4 + 120) & 0xFFFFFFFF, ($l13 & 0xFFFFFFFF));
continue 1;
}
B351:
namespace\__store24($l4 + 96, $l2, $l2, $l5);
F260::run(($l4 + 96) & 0xFFFFFFFF);
$l31 = (namespace\__loadI64($l4 + 104));
$l32 = (namespace\__loadI32($l4 + 96));
$l30 = (namespace\__loadI32($l4 + 120));
$l17 = (namespace\__loadI64($l4 + 128));
$l25 = (namespace\__loadI32($l4 + 144));
$l26 = (namespace\__loadI64($l4 + 152));
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = $l33;
if ((($l13 === $l26))) { goto B427; }
$l16 = ((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l18 = ($l25 + $l16) & 0xFFFFFFFF;
$l6 = (namespace\__loadI32($l18));
if (((($l6 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B426; }
namespace\f48(847966721, 771);
namespace\__trap();
B427:
if ((((namespace\__loadI64($l4 + 112)) === 0))) { goto B440; }
namespace\f85($l32);
B440:
namespace\f85($l27 & 4294967295);
if ((((namespace\__loadI64($l4 + 136)) === 0))) { goto B447; }
namespace\f85($l30);
B447:
if ((((namespace\__loadI64($l4 + 160)) === 0))) { goto B453; }
namespace\f85($l25);
B453:
if ((((namespace\__loadI64($l4 + 184)) === 0))) { goto B459; }
namespace\f85($l28);
B459:
namespace\f85($l22 & 4294967295);
$l13 = $l20 & 4294967295;
goto B93;
B426:
$l24 = (namespace\__loadI32((($l28 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l34 = $l24;
if ((!(($l34 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B348; }
$l33 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
if (((namespace\__loadI328U((($l23 + $l24) & 0xFFFFFFFF))))) { continue 1; }
namespace\__zero24($l4 + 72);
if ((!(($l13 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B347; }
if ((((namespace\__loadI32((($l30 + $l16) & 0xFFFFFFFF))) === 0))) { goto B346; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l13 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B345; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B344; }
$l16 = ((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l6 = (namespace\__loadI32((($l25 + $l16) & 0xFFFFFFFF)));
$l13 = $l6;
$l19 = (\is_int($v64 = $l29 - $l13) ? $v64 : namespace\__sub64($l29, $l13));
$l19 = ((($l29 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN))) ? 0 : $l19;
$l3 = ($l30 + $l16) & 0xFFFFFFFF;
$l16 = (namespace\__loadI32($l3));
$l13 = namespace\__sub64((((($l6 > $l16)) ? $l6 : $l16)), $l13);
$l6 = ($l28 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B503; }
if ((($l19 === 0))) { goto B343; }
$t111 = namespace\__loadI32($l6);
namespace\f134(($l4 + 72) & 0xFFFFFFFF, $t111);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : namespace\__add64($l19, -1));
$l6 = ($l6 + 4) & 0xFFFFFFFF;
continue 1;
}
B503:
$l13 = (namespace\__loadI6432U($l3));
$l19 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
if (((($l13 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B342; }
if ((!(($l19 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B341; }
$l6 = (namespace\__loadI32((($l28 + (((($l19 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l15 <= $l6))) { goto B340; }
$l16 = (namespace\__loadI32((($l21 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l16 >= $l15))) { goto B529; }
$l13 = (namespace\__loadI6432U((($l12 + (($l16 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (((($l13 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { continue 1; }
B529:
break;
}
if ((!(($l34 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B339; }
$l3 = (namespace\__loadI328U((($l32 + $l24) & 0xFFFFFFFF)));
$l24 = $l7;
$l16 = (namespace\__loadI32($l18));
if ((($l16 === 0))) { goto B546; }
$l13 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B338; }
$l16 = (namespace\__loadI32((($l28 + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B337; }
$l24 = (namespace\__loadI328U((($l32 + $l16) & 0xFFFFFFFF)));
B546:
$l16 = $l7;
if (((((((namespace\__loadI328U((($l9 + $l6) & 0xFFFFFFFF))) + 4294967276) & 0xFFFFFFFF) & 255) > 252))) { goto B562; }
$l16 = $l7;
$l13 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B562; }
$l6 = (namespace\__loadI32((($l28 + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B336; }
$l16 = (namespace\__loadI328U((($l32 + $l6) & 0xFFFFFFFF)));
B562:
$l18 = (namespace\__loadI32($l4 + 72));
$l13 = (namespace\__loadI64($l4 + 80));
$l24 = $l24 & 255;
$l6 = $l3 & 255;
$l16 = $l16 & 255;
F1025::run($l1, $l2, $l9, $l2, (($l13 === 0)) ? 1299392 : $l18, $l13, $l3, ((((($l24 > $l6)) ? $l24 : $l6) & 1) + 1) & 0xFFFFFFFF, ((((($l16 > $l6)) ? $l16 : $l6) & 1) + 1) & 0xFFFFFFFF, $l11, $l2, $l5, $l2);
if ((((namespace\__loadI64($l4 + 88)) === 0))) { continue 1; }
namespace\f85($l18);
continue 1;
}
B350:
namespace\f48(847966721, 682);
namespace\__trap();
B349:
namespace\f48(847966721, 702);
namespace\__trap();
B348:
namespace\f48(847966721, 779);
namespace\__trap();
B347:
namespace\f48(847966721, 791);
namespace\__trap();
B346:
namespace\f45(847966721, 789);
namespace\__trap();
B345:
namespace\f48(847966721, 800);
namespace\__trap();
B344:
namespace\f48(847966721, 804);
namespace\__trap();
B343:
namespace\f48(847966721, 809);
namespace\__trap();
B342:
namespace\f45(847966721, 814);
namespace\__trap();
B341:
namespace\f48(847966721, 822);
namespace\__trap();
B340:
namespace\f48(847966721, 826);
namespace\__trap();
B339:
namespace\f48(847966721, 852);
namespace\__trap();
B338:
namespace\f48(847966721, 865);
namespace\__trap();
B337:
namespace\f48(847966721, 862);
namespace\__trap();
B336:
namespace\f48(847966721, 913);
namespace\__trap();
B295:
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
B253:
$l29 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l28 = (namespace\__loadI32($l4 + 216));
$l16 = (namespace\__loadI32((($l28 + (((($l26 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l12 = ($l13 & 0xFFFFFFFF);
$l6 = (namespace\__loadI328U((($l9 + $l12) & 0xFFFFFFFF)));
if ((($l6 > 16))) { goto B669; }
if ((((1 << ($l6 & 31)) & 0xFFFFFFFF) & 110592)) { goto B668; }
B669:
$l30 = ($l16 >> (8 & 31)) & 3;
if (((((($l6 + 4294967279) & 0xFFFFFFFF) & 255) >= 3))) { goto B667; }
namespace\__storeI328((($l5 + $l12) & 0xFFFFFFFF), $l16);
if ((($l30 === 0))) { goto B682; }
namespace\__storeI328((($l11 + $l12) & 0xFFFFFFFF), $l30);
B682:
$t146 = ($l6 + 4294967278) & 0xFFFFFFFF;
if ($t146 === 0) { goto B665; } elseif ($t146 === 1) { goto B666; } else { goto B664; }
B668:
namespace\__storeI328((($l5 + $l12) & 0xFFFFFFFF), $l16);
$t147 = ($l6 + 4294967283) & 0xFFFFFFFF;
if ($t147 === 0) { goto B691; } elseif ($t147 === 1) { goto B692; } elseif ($t147 === 2) { goto B692; } elseif ($t147 === 3) { goto B691; } else { goto B692; }
B692:
$l16 = (($l16 & 255) + 2) & 0xFFFFFFFF;
if (((($l16 & 255) === $l16))) { goto B648; }
namespace\f45(847966721, 295);
namespace\__trap();
B691:
$l16 = (($l16 & 255) + 1) & 0xFFFFFFFF;
if (((($l16 & 255) !== $l16))) { goto B659; }
$l16 = $l16 | 1;
goto B647;
B667:
$t150 = ($l6 + 4294967276) & 0xFFFFFFFF;
if ($t150 === 0) { goto B662; } elseif ($t150 === 1) { goto B660; } else { goto B661; }
B666:
if ((!(($l13 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B658; }
if ((((namespace\__loadI328U((($l18 + $l12) & 0xFFFFFFFF))) !== 2))) { goto B664; }
B665:
$l6 = (($l16 & 255) + 1) & 0xFFFFFFFF;
if (((($l6 & 255) !== $l6))) { goto B657; }
$l6 = $l6 | 1;
goto B663;
B664:
$l6 = (($l16 & 255) + 2) & 0xFFFFFFFF;
if (((($l6 & 255) !== $l6))) { goto B656; }
$l6 = $l6 & 510;
B663:
$l6 = $l6 & 255;
if ((($l6 > 125))) { goto B729; }
if (($l3)) { goto B729; }
if ((($l25 === 0))) { goto B728; }
B729:
$l3 = ($l3 + 1) & 0xFFFFFFFF;
if ((($l3 === 0))) { goto B655; }
goto B649;
B728:
$l24 = ($l24 + 1) & 0xFFFFFFFF;
if ((($l24 === 0))) { goto B654; }
namespace\f134(($l4 + 216) & 0xFFFFFFFF, $l6 | 1024);
namespace\f134(($l4 + 192) & 0xFFFFFFFF, $l12);
goto B650;
B662:
if ((($l3 === 0))) { goto B751; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
goto B750;
B751:
if (($l24)) { goto B758; }
$l24 = 0;
goto B757;
B758:
$l6 = ((($l28 + (((($l19 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l19 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B768; }
$l19 = 1;
goto B765;
B768:
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : namespace\__add64($l19, -1));
$l16 = (namespace\__loadI328U($l6 + 1));
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
if (((($l16 & 4) === 0))) { continue 1; }
break;
}
B765:
namespace\__storeI64($l4 + 224, $l19);
$l24 = ($l24 + 4294967295) & 0xFFFFFFFF;
$l25 = 0;
$l13 = (namespace\__loadI64($l4 + 200));
if ((($l13 === 0))) { goto B757; }
namespace\__storeI64($l4 + 200, (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1)));
$l6 = (namespace\__loadI32((((((namespace\__loadI32($l4 + 192)) + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
if ((($l15 <= $l6))) { goto B653; }
namespace\__storeI32((($l21 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l12);
namespace\__storeI328((($l23 + $l12) & 0xFFFFFFFF), 1);
B757:
$l3 = 0;
B750:
$l13 = (\is_int($v64 = $l19 + -1) ? $v64 : namespace\__add64($l19, -1));
if (((($l19 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B652; }
$l6 = (namespace\__loadI32((($l28 + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
namespace\__storeI328((($l5 + $l12) & 0xFFFFFFFF), $l6);
$l13 = $l29;
$l6 = ($l6 >> (8 & 31)) & 3;
if ((($l6 === 0))) { continue 1; }
namespace\__storeI328((($l11 + $l12) & 0xFFFFFFFF), $l6);
goto B649;
B661:
if ((($l6 === 14))) { goto B651; }
namespace\__storeI328((($l5 + $l12) & 0xFFFFFFFF), $l16);
$l13 = $l29;
if ((($l6 === 10))) { continue 1; }
$l13 = $l29;
if ((($l30 === 0))) { continue 1; }
namespace\__storeI328((($l11 + $l12) & 0xFFFFFFFF), $l30);
goto B649;
B660:
namespace\__storeI328((($l5 + $l12) & 0xFFFFFFFF), $l7);
if (((($l19 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B827; }
namespace\__storeI64($l4 + 224, 1);
B827:
namespace\__storeI64($l4 + 200, 0);
$l13 = $l29;
$l24 = 0;
continue 3;
B659:
namespace\f45(847966721, 290);
namespace\__trap();
B658:
namespace\f48(847966721, 379);
namespace\__trap();
B657:
namespace\f45(847966721, 387);
namespace\__trap();
B656:
namespace\f45(847966721, 392);
namespace\__trap();
B655:
namespace\f45(847966721, 426);
namespace\__trap();
B654:
namespace\f45(847966721, 411);
namespace\__trap();
B653:
namespace\f48(847966721, 514);
namespace\__trap();
B652:
namespace\f45(847966721, 530);
namespace\__trap();
B651:
namespace\__storeI328((($l5 + $l12) & 0xFFFFFFFF), $l16);
$l13 = $l29;
if (($l3)) { continue 1; }
if ((($l25 === 0))) { goto B865; }
$l25 = ($l25 + 4294967295) & 0xFFFFFFFF;
goto B249;
B865:
$l13 = $l29;
$l25 = 0;
$l3 = 0;
if (($l16 & 1024)) { continue 1; }
$l13 = $l29;
$l25 = 0;
$l3 = 0;
if (((($l19 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { continue 1; }
$l13 = $l29;
$l25 = 0;
$l3 = 0;
if ((!(($l26 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { continue 1; }
namespace\__storeI64($l4 + 224, $l26);
B650:
$l13 = $l29;
continue 3;
B649:
$l13 = $l29;
continue 1;
B648:
$l16 = $l16 & 510;
B647:
$l16 = $l16 & 255;
if ((($l16 > 125))) { goto B897; }
if ((($l3 === 0))) { goto B896; }
B897:
$l13 = $l29;
if (($l3)) { continue 1; }
goto B250;
B896:
break;
}
if (($l25)) { goto B250; }
$l25 = 0;
namespace\f134(($l4 + 216) & 0xFFFFFFFF, ((($l6 === 15)) ? 256 : ((($l6 === 16)) ? 512 : 0)) | $l16);
goto B249;
B250:
$l25 = ($l25 + 1) & 0xFFFFFFFF;
if (($l25)) { goto B249; }
namespace\f45(847966721, 337);
namespace\__trap();
B249:
$l13 = $l29;
continue 1;
}
break;
}
B93:
namespace\f85($l13);
B92:
namespace\f85($l10 & 4294967295);
if (((($l14 & 1) === 0))) { goto B933; }
$l13 = 0;
$l15 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l29 = ((($l2 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l13 : $l2;
$l6 = ($l13 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l13))) { goto B933; }
$l19 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l16 = (namespace\__loadI328U((($l9 + $l6) & 0xFFFFFFFF)));
if ((($l16 > 16))) { goto B948; }
if ((((1 << ($l16 & 31)) & 0xFFFFFFFF) & 128000)) { goto B947; }
B948:
if (((($l13 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B956; }
namespace\f48(847966721, 967);
namespace\__trap();
B956:
$l15 = (namespace\__loadI328U((($l5 + $l6) & 0xFFFFFFFF)));
$l13 = $l19;
continue 2;
B947:
if ((($l29 === $l13))) { goto B932; }
namespace\__storeI328((($l5 + $l6) & 0xFFFFFFFF), $l15);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l13 = $l19;
continue 1;
}
break;
}
B933:
$l15 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l11 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l17 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l26 = 0;
$l19 = -1;
$l29 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === $l17))) { goto B986; }
if ((($l29 === $l2))) { goto B989; }
if (((((((namespace\__loadI328U((($l9 + (($l29 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967275) & 0xFFFFFFFF) & 255) > 1))) { goto B985; }
B989:
if ((!(($l29 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B996; }
namespace\__storeI328((($l5 + (($l29 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l7);
B996:
$l13 = $l26;
$l6 = $l15;
$l16 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B985; }
if (((((((namespace\__loadI328U($l6)) + 4294967286) & 0xFFFFFFFF) & 255) > 10))) { goto B985; }
if ((!(($l19 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B1011; }
namespace\__storeI328($l16, $l7);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l16 = ($l16 + 4294967295) & 0xFFFFFFFF;
continue 1;
B1011:
break;
}
namespace\f48(847966721, 1029);
namespace\__trap();
B986:
namespace\f85($l8 & 4294967295);
namespace\__store24($l0, $l2, $l2, $l5);
goto B35;
B985:
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
$l26 = (\is_int($v64 = $l26 + -1) ? $v64 : namespace\__add64($l26, -1));
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
continue 1;
}
B932:
namespace\f48(847966721, 960);
namespace\__trap();
B69:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
B68:
$l14 = 1;
continue 1;
}
B36:
namespace\__zero24($l0);
B35:
$__bloodpdfEngineG0 = ($l4 + 288) & 0xFFFFFFFF;
}
}
