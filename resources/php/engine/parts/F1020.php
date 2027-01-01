<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1020 {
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
$l4 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((($l2 === 0))) { goto B39; }
if (($l3 & 1)) { goto B43; }
$l5 = ((namespace\f268($l2, 1, 1695933443)) & 0xFFFFFFFF);
goto B42;
B43:
$l5 = ((F293::run($l2, 1, 1695933443)) & 0xFFFFFFFF);
$l6 = ($l2 & 0xFFFFFFFF);
if ((($l6 === 0))) { goto B42; }
namespace\__fill($__bloodpdfEngineM, $l5, 1, $l6);
B42:
$l7 = $l3 & 1;
$l8 = (namespace\f268($l2, 1, 1695933443));
$l9 = ($l8 & 0xFFFFFFFF);
$l10 = (namespace\f268($l2, 1, 1695933443));
$l11 = ($l10 & 0xFFFFFFFF);
$l12 = 0;
$l13 = $l2;
$l14 = $l1;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B68; }
$l15 = (F1019::run((namespace\__loadI32($l14)))) & 255;
namespace\__storeI328((($l9 + $l6) & 0xFFFFFFFF), $l15);
namespace\__storeI328((($l11 + $l6) & 0xFFFFFFFF), $l15);
$l12 = (((int)(($l15 === 10))) | ((int)(((($l15 + 4294967284) & 0xFFFFFFFF) < 9)))) | $l12;
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
B68:
if (($l12 & 1)) { goto B38; }
$l6 = 0;
namespace\f78(($l4 + 40) & 0xFFFFFFFF, 0, 0, 0, 4, $l2, 0, 1695933443);
namespace\__storeI64($l4 + 240, 0);
namespace\__storeI32($l4 + 236, 0);
namespace\__storeI64($l4 + 248, (namespace\__loadI64($l4 + 56)));
namespace\__storeI6432($l4 + 232, (namespace\__loadI64($l4 + 40)));
$l13 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B96; }
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
namespace\f134(($l4 + 232) & 0xFFFFFFFF, $l6);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
B96:
$l15 = (namespace\__loadI32($l4 + 232));
$l13 = (namespace\__loadI64($l4 + 240));
$l6 = ($l3 & 1) ? 2 : 1;
F1021::run($l1, $l2, $l9, $l2, (($l13 === 0)) ? 1299072 : $l15, $l13, $l7, $l6, $l6, $l11, $l2, $l5, $l2);
if ((((namespace\__loadI64($l4 + 248)) === 0))) { goto B36; }
$l13 = $l15;
goto B37;
B39:
namespace\__zero24($l0);
goto B35;
B38:
namespace\f75(($l4 + 24) & 0xFFFFFFFF, 0, 0, 0, 4, 1695933443);
$l13 = (namespace\__loadI64($l4 + 32));
$l6 = (namespace\__loadI32($l4 + 24));
namespace\__storeI32($l6, $l3 & 1);
namespace\__storeI64($l4 + 216, 1);
namespace\__storeI32($l4 + 212, 0);
namespace\__storeI64($l4 + 184, 0);
namespace\__storeI64($l4 + 192, 0);
namespace\__storeI64($l4 + 200, 0);
namespace\__storeI64($l4 + 224, $l13);
namespace\__storeI32($l4 + 208, $l6);
$l14 = ($l2 & 0xFFFFFFFF);
$l16 = (F293::run($l2, 4, 1695933443));
$l17 = ($l16 & 0xFFFFFFFF);
$l6 = $l17;
$l13 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\__storeI32($l6, $l14);
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
if ((($l13 !== 0))) { continue 1; }
break;
}
$l18 = (namespace\f268($l2, 1, 1695933443));
$l19 = ($l18 & 0xFFFFFFFF);
$l20 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = 0;
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l2))) { goto B164; }
$l23 = (namespace\__loadI64($l4 + 216));
$l24 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B163; }
namespace\f45(847966721, 128);
namespace\__trap();
B164:
if ((((namespace\__loadI64($l4 + 200)) === 0))) { goto B175; }
namespace\f85((namespace\__loadI6432U($l4 + 184)));
B175:
if ((((namespace\__loadI64($l4 + 224)) === 0))) { goto B182; }
namespace\f85((namespace\__loadI6432U($l4 + 208)));
B182:
$l6 = 0;
namespace\f78($l4, 0, 0, 0, 4, $l2, 0, 1695933443);
namespace\__storeI64($l4 + 168, 0);
namespace\__storeI32($l4 + 164, 0);
namespace\__storeI64($l4 + 176, (namespace\__loadI64($l4 + 16)));
namespace\__storeI6432($l4 + 160, (namespace\__loadI64($l4)));
$l13 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B201; }
$l15 = (namespace\__loadI328U((($l9 + $l6) & 0xFFFFFFFF)));
if ((($l15 > 16))) { goto B204; }
if ((((1 << ($l15 & 31)) & 0xFFFFFFFF) & 128000)) { goto B200; }
B204:
namespace\f134(($l4 + 160) & 0xFFFFFFFF, $l6);
goto B200;
B201:
namespace\__zero24($l4 + 136);
namespace\__storeI64($l4 + 112, 0);
namespace\__storeI64($l4 + 120, 0);
namespace\__storeI64($l4 + 128, 0);
$l25 = (F293::run($l2, 4, 1695933443));
$l3 = ($l25 & 0xFFFFFFFF);
$l6 = $l3;
$l13 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\__storeI32($l6, $l14);
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
if ((($l13 !== 0))) { continue 1; }
break;
}
$l13 = 0;
$l21 = (namespace\__loadI32($l4 + 160));
$l26 = (namespace\__loadI64($l4 + 168));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = $l13;
if ((!(($l23 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B255; }
$l27 = ($l23 & 0xFFFFFFFF);
$l15 = ($l21 + (($l27 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l6 = (namespace\__loadI32($l15));
if ((($l6 >= $l14))) { goto B254; }
$l28 = (namespace\__loadI32($l4 + 144));
$l22 = (namespace\__loadI328U((($l5 + $l6) & 0xFFFFFFFF))) & 255;
$l13 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l26 !== $l13))) { goto B275; }
$l13 = $l26;
goto B272;
B275:
$l6 = (namespace\__loadI32($l15));
if ((($l6 >= $l14))) { goto B253; }
if ((((namespace\__loadI328U((($l5 + $l6) & 0xFFFFFFFF))) !== $l22))) { goto B272; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B288; }
if (((namespace\__loadI328U((($l19 + $l6) & 0xFFFFFFFF))))) { goto B272; }
B288:
$l6 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
namespace\__storeI32((($l3 + $l6) & 0xFFFFFFFF), $l28);
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
if ((((namespace\__loadI32((($l17 + $l6) & 0xFFFFFFFF))) >= $l14))) { continue 1; }
break;
}
B272:
namespace\f134(($l4 + 136) & 0xFFFFFFFF, $l27);
namespace\f134(($l4 + 112) & 0xFFFFFFFF, ($l13 & 0xFFFFFFFF));
continue 1;
}
B255:
namespace\__store24($l4 + 88, $l2, $l2, $l5);
F285::run(($l4 + 88) & 0xFFFFFFFF);
$l29 = (namespace\__loadI64($l4 + 96));
$l30 = (namespace\__loadI32($l4 + 88));
$l27 = (namespace\__loadI32($l4 + 112));
$l31 = (namespace\__loadI64($l4 + 120));
$l28 = (namespace\__loadI32($l4 + 136));
$l24 = (namespace\__loadI64($l4 + 144));
$l32 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = $l32;
if ((($l13 === $l24))) { goto B331; }
$l15 = ((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l33 = ($l28 + $l15) & 0xFFFFFFFF;
$l6 = (namespace\__loadI32($l33));
if (((($l6 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B330; }
namespace\f48(847966721, 666);
namespace\__trap();
B331:
if ((((namespace\__loadI64($l4 + 104)) === 0))) { goto B344; }
namespace\f85($l30);
B344:
namespace\f85($l25 & 4294967295);
if ((((namespace\__loadI64($l4 + 128)) === 0))) { goto B351; }
namespace\f85($l27);
B351:
if ((((namespace\__loadI64($l4 + 152)) === 0))) { goto B357; }
namespace\f85($l28);
B357:
if ((((namespace\__loadI64($l4 + 176)) === 0))) { goto B363; }
namespace\f85($l21);
B363:
namespace\f85($l18 & 4294967295);
$l13 = $l16 & 4294967295;
goto B37;
B330:
$l20 = (namespace\__loadI32((($l21 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l34 = $l20;
if ((!(($l34 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B252; }
$l32 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
if (((namespace\__loadI328U((($l19 + $l20) & 0xFFFFFFFF))))) { continue 1; }
namespace\__zero24($l4 + 64);
if ((!(($l13 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B251; }
if ((((namespace\__loadI32((($l27 + $l15) & 0xFFFFFFFF))) === 0))) { goto B250; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l13 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B249; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B248; }
$l15 = ((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l6 = (namespace\__loadI32((($l28 + $l15) & 0xFFFFFFFF)));
$l13 = $l6;
$l23 = (\is_int($v64 = $l26 - $l13) ? $v64 : namespace\__sub64($l26, $l13));
$l23 = ((($l26 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN))) ? 0 : $l23;
$l22 = ($l27 + $l15) & 0xFFFFFFFF;
$l15 = (namespace\__loadI32($l22));
$l13 = namespace\__sub64((((($l6 > $l15)) ? $l6 : $l15)), $l13);
$l6 = ($l21 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B407; }
if ((($l23 === 0))) { goto B247; }
$t87 = namespace\__loadI32($l6);
namespace\f134(($l4 + 64) & 0xFFFFFFFF, $t87);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
$l6 = ($l6 + 4) & 0xFFFFFFFF;
continue 1;
}
B407:
$l13 = (namespace\__loadI6432U($l22));
$l23 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
if (((($l13 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B246; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B245; }
$l6 = (namespace\__loadI32((($l21 + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l6 >= $l14))) { goto B244; }
$l15 = (namespace\__loadI32((($l17 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l15 >= $l14))) { goto B433; }
$l13 = (namespace\__loadI6432U((($l3 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (((($l13 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { continue 1; }
B433:
break;
}
if ((!(($l34 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B243; }
$l22 = (namespace\__loadI328U((($l30 + $l20) & 0xFFFFFFFF)));
$l20 = $l7;
$l15 = (namespace\__loadI32($l33));
if ((($l15 === 0))) { goto B450; }
$l13 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B242; }
$l15 = (namespace\__loadI32((($l21 + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B241; }
$l20 = (namespace\__loadI328U((($l30 + $l15) & 0xFFFFFFFF)));
B450:
$l15 = $l7;
if (((((((namespace\__loadI328U((($l9 + $l6) & 0xFFFFFFFF))) + 4294967276) & 0xFFFFFFFF) & 255) > 252))) { goto B466; }
$l15 = $l7;
$l13 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B466; }
$l6 = (namespace\__loadI32((($l21 + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B240; }
$l15 = (namespace\__loadI328U((($l30 + $l6) & 0xFFFFFFFF)));
B466:
$l33 = (namespace\__loadI32($l4 + 64));
$l13 = (namespace\__loadI64($l4 + 72));
$l20 = $l20 & 255;
$l6 = $l22 & 255;
$l15 = $l15 & 255;
F1021::run($l1, $l2, $l9, $l2, (($l13 === 0)) ? 1299072 : $l33, $l13, $l22, ((((($l20 > $l6)) ? $l20 : $l6) & 1) + 1) & 0xFFFFFFFF, ((((($l15 > $l6)) ? $l15 : $l6) & 1) + 1) & 0xFFFFFFFF, $l11, $l2, $l5, $l2);
if ((((namespace\__loadI64($l4 + 80)) === 0))) { continue 1; }
namespace\f85($l33);
continue 1;
}
B254:
namespace\f48(847966721, 577);
namespace\__trap();
B253:
namespace\f48(847966721, 597);
namespace\__trap();
B252:
namespace\f48(847966721, 674);
namespace\__trap();
B251:
namespace\f48(847966721, 686);
namespace\__trap();
B250:
namespace\f45(847966721, 684);
namespace\__trap();
B249:
namespace\f48(847966721, 695);
namespace\__trap();
B248:
namespace\f48(847966721, 699);
namespace\__trap();
B247:
namespace\f48(847966721, 704);
namespace\__trap();
B246:
namespace\f45(847966721, 709);
namespace\__trap();
B245:
namespace\f48(847966721, 717);
namespace\__trap();
B244:
namespace\f48(847966721, 721);
namespace\__trap();
B243:
namespace\f48(847966721, 747);
namespace\__trap();
B242:
namespace\f48(847966721, 760);
namespace\__trap();
B241:
namespace\f48(847966721, 757);
namespace\__trap();
B240:
namespace\f48(847966721, 808);
namespace\__trap();
B200:
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
B163:
$l26 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l28 = (namespace\__loadI32($l4 + 208));
$l15 = (namespace\__loadI32((($l28 + (((($l24 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l3 = ($l13 & 0xFFFFFFFF);
$l6 = (namespace\__loadI328U((($l9 + $l3) & 0xFFFFFFFF)));
if ((($l6 > 16))) { goto B574; }
if ((((1 << ($l6 & 31)) & 0xFFFFFFFF) & 110592)) { goto B573; }
B574:
$l27 = ($l15 >> (8 & 31)) & 3;
if (((((($l6 + 4294967279) & 0xFFFFFFFF) & 255) >= 3))) { goto B572; }
namespace\__storeI328((($l5 + $l3) & 0xFFFFFFFF), $l15);
if ((($l27 === 0))) { goto B587; }
namespace\__storeI328((($l11 + $l3) & 0xFFFFFFFF), $l27);
B587:
$t122 = ($l6 + 4294967278) & 0xFFFFFFFF;
if ($t122 === 0) { goto B561; } elseif ($t122 === 1) { goto B571; } else { goto B570; }
B573:
namespace\__storeI328((($l5 + $l3) & 0xFFFFFFFF), $l15);
$t123 = ($l6 + 4294967283) & 0xFFFFFFFF;
if ($t123 === 0) { goto B596; } elseif ($t123 === 1) { goto B597; } elseif ($t123 === 2) { goto B597; } elseif ($t123 === 3) { goto B596; } else { goto B597; }
B597:
$l15 = (($l15 & 255) + 2) & 0xFFFFFFFF;
if (((($l15 & 255) === $l15))) { goto B553; }
namespace\f45(847966721, 185);
namespace\__trap();
B596:
$l15 = (($l15 & 255) + 1) & 0xFFFFFFFF;
if (((($l15 & 255) !== $l15))) { goto B566; }
$l15 = $l15 | 1;
goto B552;
B572:
$t126 = ($l6 + 4294967276) & 0xFFFFFFFF;
if ($t126 === 0) { goto B569; } elseif ($t126 === 1) { goto B567; } else { goto B568; }
B571:
if (((((F1018::run(($l1 + (((($l26 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, (\is_int($v64 = $l2 - $l26) ? $v64 : namespace\__sub64($l2, $l26)), 1)) & 255) === 1))) { goto B561; }
B570:
$l6 = (($l15 & 255) + 2) & 0xFFFFFFFF;
if (((($l6 & 255) !== $l6))) { goto B565; }
$l6 = $l6 & 510;
goto B560;
B569:
if ((($l22 === 0))) { goto B627; }
$l22 = ($l22 + 4294967295) & 0xFFFFFFFF;
goto B626;
B627:
if (($l20)) { goto B634; }
$l20 = 0;
goto B633;
B634:
$l6 = ((($l28 + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l23 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B644; }
$l23 = 1;
goto B641;
B644:
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
$l15 = (namespace\__loadI328U($l6 + 1));
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
if (((($l15 & 4) === 0))) { continue 1; }
break;
}
B641:
namespace\__storeI64($l4 + 216, $l23);
$l20 = ($l20 + 4294967295) & 0xFFFFFFFF;
$l21 = 0;
$l13 = (namespace\__loadI64($l4 + 192));
if ((($l13 === 0))) { goto B633; }
namespace\__storeI64($l4 + 192, (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1)));
$l6 = (namespace\__loadI32((((((namespace\__loadI32($l4 + 184)) + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
if ((($l6 >= $l14))) { goto B564; }
namespace\__storeI32((($l17 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l3);
namespace\__storeI328((($l19 + $l3) & 0xFFFFFFFF), 1);
B633:
$l22 = 0;
B626:
$l13 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
if (((($l23 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B563; }
$l6 = (namespace\__loadI32((($l28 + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
namespace\__storeI328((($l5 + $l3) & 0xFFFFFFFF), $l6);
$l13 = $l26;
$l6 = ($l6 >> (8 & 31)) & 3;
if ((($l6 === 0))) { continue 1; }
namespace\__storeI328((($l11 + $l3) & 0xFFFFFFFF), $l6);
goto B559;
B568:
if ((($l6 === 14))) { goto B562; }
namespace\__storeI328((($l5 + $l3) & 0xFFFFFFFF), $l15);
$l13 = $l26;
if ((($l6 === 10))) { continue 1; }
$l13 = $l26;
if ((($l27 === 0))) { continue 1; }
namespace\__storeI328((($l11 + $l3) & 0xFFFFFFFF), $l27);
goto B559;
B567:
namespace\__storeI328((($l5 + $l3) & 0xFFFFFFFF), $l7);
if (((($l23 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B703; }
namespace\__storeI64($l4 + 216, 1);
B703:
namespace\__storeI64($l4 + 192, 0);
$l13 = $l26;
$l20 = 0;
continue 2;
B566:
namespace\f45(847966721, 180);
namespace\__trap();
B565:
namespace\f45(847966721, 287);
namespace\__trap();
B564:
namespace\f48(847966721, 409);
namespace\__trap();
B563:
namespace\f45(847966721, 425);
namespace\__trap();
B562:
namespace\__storeI328((($l5 + $l3) & 0xFFFFFFFF), $l15);
$l13 = $l26;
if (($l22)) { continue 1; }
if ((($l21 === 0))) { goto B729; }
$l21 = ($l21 + 4294967295) & 0xFFFFFFFF;
goto B551;
B729:
$l13 = $l26;
$l21 = 0;
$l22 = 0;
if (($l15 & 1024)) { continue 1; }
$l13 = $l26;
$l21 = 0;
$l22 = 0;
if (((($l23 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { continue 1; }
$l13 = $l26;
$l21 = 0;
$l22 = 0;
if ((!(($l24 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { continue 1; }
namespace\__storeI64($l4 + 216, $l24);
goto B557;
B561:
$l6 = (($l15 & 255) + 1) & 0xFFFFFFFF;
if (((($l6 & 255) !== $l6))) { goto B556; }
$l6 = $l6 | 1;
B560:
$l6 = $l6 & 255;
if ((($l6 > 125))) { goto B758; }
if (($l22)) { goto B758; }
if ((($l21 === 0))) { goto B558; }
B758:
$l22 = ($l22 + 1) & 0xFFFFFFFF;
if ((($l22 === 0))) { goto B555; }
B559:
$l13 = $l26;
continue 1;
B558:
$l20 = ($l20 + 1) & 0xFFFFFFFF;
if ((($l20 === 0))) { goto B554; }
namespace\f134(($l4 + 208) & 0xFFFFFFFF, $l6 | 1024);
namespace\f134(($l4 + 184) & 0xFFFFFFFF, $l3);
B557:
$l13 = $l26;
continue 2;
B556:
namespace\f45(847966721, 282);
namespace\__trap();
B555:
namespace\f45(847966721, 321);
namespace\__trap();
B554:
namespace\f45(847966721, 306);
namespace\__trap();
B553:
$l15 = $l15 & 510;
B552:
$l15 = $l15 & 255;
if ((($l15 > 125))) { goto B796; }
if ((($l22 === 0))) { goto B795; }
B796:
$l13 = $l26;
if (($l22)) { continue 1; }
goto B794;
B795:
if (($l21)) { goto B794; }
$l21 = 0;
namespace\f134(($l4 + 208) & 0xFFFFFFFF, ((($l6 === 15)) ? 256 : ((($l6 === 16)) ? 512 : 0)) | $l15);
goto B551;
B794:
$l21 = ($l21 + 1) & 0xFFFFFFFF;
if (($l21)) { goto B551; }
namespace\f45(847966721, 227);
namespace\__trap();
B551:
$l13 = $l26;
$l22 = 0;
continue 1;
}
break;
}
B37:
namespace\f85($l13);
B36:
namespace\f85($l10 & 4294967295);
if (((($l12 & 1) === 0))) { goto B831; }
$l13 = 0;
$l14 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l26 = ((($l2 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l13 : $l2;
$l6 = ($l13 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l13))) { goto B831; }
$l23 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l15 = (namespace\__loadI328U((($l9 + $l6) & 0xFFFFFFFF)));
if ((($l15 > 16))) { goto B846; }
if ((((1 << ($l15 & 31)) & 0xFFFFFFFF) & 128000)) { goto B845; }
B846:
if (((($l13 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B854; }
namespace\f48(847966721, 862);
namespace\__trap();
B854:
$l14 = (namespace\__loadI328U((($l5 + $l6) & 0xFFFFFFFF)));
$l13 = $l23;
continue 2;
B845:
if ((($l26 === $l13))) { goto B830; }
namespace\__storeI328((($l5 + $l6) & 0xFFFFFFFF), $l14);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l13 = $l23;
continue 1;
}
break;
}
B831:
$l14 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l12 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l31 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l24 = 0;
$l23 = -1;
$l26 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l26 === $l31))) { goto B884; }
if ((($l26 === $l2))) { goto B887; }
if (((((((namespace\__loadI328U((($l9 + (($l26 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967275) & 0xFFFFFFFF) & 255) > 1))) { goto B883; }
B887:
if ((!(($l26 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B894; }
namespace\__storeI328((($l5 + (($l26 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l7);
B894:
$l13 = $l24;
$l6 = $l14;
$l15 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B883; }
if (((((((namespace\__loadI328U($l6)) + 4294967286) & 0xFFFFFFFF) & 255) > 10))) { goto B883; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B909; }
namespace\__storeI328($l15, $l7);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
continue 1;
B909:
break;
}
namespace\f48(847966721, 924);
namespace\__trap();
B884:
namespace\f85($l8 & 4294967295);
namespace\__store24($l0, $l2, $l2, $l5);
goto B35;
B883:
$l26 = (\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1));
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
continue 1;
}
B830:
namespace\f48(847966721, 855);
namespace\__trap();
B35:
$__bloodpdfEngineG0 = ($l4 + 256) & 0xFFFFFFFF;
}
}
