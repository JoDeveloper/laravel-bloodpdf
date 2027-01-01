<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2265 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l10 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = (namespace\__loadI64($l1 + 2864));
if ((($l11 === 0))) { goto B44; }
$l12 = 0;
$l13 = (namespace\__loadI64($l1 + 4696));
$l14 = (namespace\__loadI32($l1 + 2856));
if ((((namespace\__loadI64($l1 + 2872)) !== 0))) { goto B54; }
namespace\__store24($l10 + 88, 0, $l11, $l14);
F738::run(($l10 + 88) & 0xFFFFFFFF, $l11, $l11, 1494678983);
$l14 = (namespace\__loadI32($l10 + 88));
$l11 = (namespace\__loadI64($l10 + 96));
namespace\__store24($l1 + 2856, (namespace\__loadI64($l10 + 104)), $l11, $l14);
B54:
namespace\__storeI64($l10 + 368, 0);
$l15 = 0;
namespace\__storeI32($l10 + 376, 0);
$l16 = (namespace\__loadI64($l14 + 2560));
if (((($l13 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B77; }
$l17 = 0;
$l18 = 0;
goto B76;
B77:
$l19 = ($l13 & 0xFFFFFFFF);
$l20 = (namespace\__loadI32($l14 + 2552));
if ((((namespace\__loadI64($l14 + 2568)) !== 0))) { goto B89; }
namespace\__store24($l10 + 88, 0, $l16, $l20);
F960::run(($l10 + 88) & 0xFFFFFFFF, $l16, $l16, 832343781);
$l20 = (namespace\__loadI32($l10 + 88));
$l16 = (namespace\__loadI64($l10 + 96));
namespace\__store24($l14 + 2552, (namespace\__loadI64($l10 + 104)), $l16, $l20);
B89:
$l20 = ($l20 + ((($l19 * 584) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (namespace\__loadI32((($l20 + 252) & 0xFFFFFFFF)));
$l19 = ($l20 + 248) & 0xFFFFFFFF;
$l18 = (namespace\__loadI32($l19));
namespace\__storeI64($l19, 0);
$l19 = ($l20 + 256) & 0xFFFFFFFF;
$l12 = (namespace\__loadI64($l19));
namespace\__storeI64($l19, 0);
$l20 = ($l20 + 264) & 0xFFFFFFFF;
$l17 = (namespace\__loadI64($l20));
namespace\__storeI64($l20, 0);
B76:
namespace\__storeI64($l10 + 400, $l17);
namespace\__storeI64($l10 + 392, $l12);
namespace\__storeI32($l10 + 388, $l15);
namespace\__storeI32($l10 + 384, $l18);
$l21 = (namespace\__loadI64($l3 + 8));
$l22 = (namespace\__loadI32($l3));
namespace\__storeI64($l10 + 680, 0);
namespace\__storeI64($l10 + 688, 0);
namespace\__storeI64($l10 + 696, 0);
$l20 = 4294967295;
$l23 = (namespace\__loadI64($l2 + 152));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B136; }
$l20 = (namespace\__loadI32((((((namespace\__loadI32($l2 + 144)) + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B136:
$l24 = (namespace\__loadI32($l1 + 1560));
$l25 = (namespace\__loadI64($l1 + 1568));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = $l20;
if ((($l6 === 4294967295))) { goto B149; }
$l11 = $l6;
if ((!(($l11 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B155; }
if ((((namespace\__loadI328U((((((namespace\__loadI32($l2 + 144)) + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) !== 1))) { goto B155; }
$l26 = 0;
if ((!(($l11 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B164; }
$l26 = (namespace\__loadI6432U((($l22 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B164:
if ((!(($l26 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B155; }
if ((((namespace\__loadI328U((((($l24 + (namespace\__mul32((($l26 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF))) !== 13))) { goto B155; }
namespace\f134(($l10 + 680) & 0xFFFFFFFF, $l6);
$l23 = (namespace\__loadI64($l2 + 152));
B155:
$l20 = 4294967295;
if ((!(($l11 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { continue 1; }
$l20 = (namespace\__loadI32((((((namespace\__loadI32($l2 + 144)) + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
continue 1;
}
B149:
$l20 = (int)(($l21 === 0));
$l6 = 0;
$l11 = 0;
$l27 = (namespace\__loadI64($l10 + 688));
if ((($l27 === 0))) { goto B191; }
F257::run(($l10 + 72) & 0xFFFFFFFF, 32, $l27, 1051462785);
$l6 = (namespace\__loadI32($l10 + 72));
$l11 = (namespace\__loadI64($l10 + 80));
B191:
$l28 = ($l20) ? 1299392 : $l22;
namespace\__store24($l10 + 656, $l11, 0, $l6);
namespace\__storeI64($l10 + 632, 0);
namespace\__storeI64($l10 + 640, 0);
namespace\__storeI64($l10 + 648, 0);
$l29 = ((($l10 + 88) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === $l11))) { goto B215; }
$t48 = namespace\__loadI64($l10 + 688);
if (((($l11 ^ \PHP_INT_MIN) < ($t48 ^ \PHP_INT_MIN)))) { goto B214; }
namespace\f48(525731392, 84);
namespace\__trap();
B215:
if ((((namespace\__loadI64($l10 + 696)) === 0))) { goto B224; }
namespace\f85((namespace\__loadI6432U($l10 + 680)));
B224:
namespace\__storeI64($l10 + 368, (namespace\__loadI64($l10 + 636)));
namespace\__storeI32($l10 + 376, (namespace\__loadI32($l10 + 644)));
$l30 = (namespace\__loadI32($l10 + 632));
$l12 = (namespace\__loadI64($l10 + 672));
$l11 = (namespace\__loadI64($l10 + 664));
$l31 = (namespace\__loadI32($l10 + 660));
$l6 = (namespace\__loadI32($l10 + 656));
$l23 = (namespace\__loadI64($l10 + 648));
namespace\__storeI32($l10 + 480, (namespace\__loadI32($l10 + 376)));
namespace\__storeI64($l10 + 472, (namespace\__loadI64($l10 + 368)));
namespace\__storeI32($l10 + 376, 0);
namespace\__storeI64($l10 + 368, 0);
if ((!(($l13 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B43; }
$l20 = (namespace\__loadI32($l14 + 2552));
if ((((namespace\__loadI64($l14 + 2568)) !== 0))) { goto B257; }
namespace\__store24($l10 + 88, 0, $l16, $l20);
F960::run(($l10 + 88) & 0xFFFFFFFF, $l16, $l16, 832343781);
$l20 = (namespace\__loadI32($l10 + 88));
$l16 = (namespace\__loadI64($l10 + 96));
namespace\__store24($l14 + 2552, (namespace\__loadI64($l10 + 104)), $l16, $l20);
B257:
$l19 = ($l20 + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
$l20 = ($l19 + 248) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l19 + 264) & 0xFFFFFFFF))) === 0))) { goto B278; }
namespace\f85((namespace\__loadI6432U($l20)));
B278:
namespace\__storeI64($l20 + 16, (namespace\__loadI64($l10 + 400)));
namespace\__storeI64($l20 + 8, (namespace\__loadI64($l10 + 392)));
namespace\__storeI64($l20, (namespace\__loadI64($l10 + 384)));
goto B42;
B214:
$l23 = 0;
$t76 = namespace\__loadI32($l10 + 680);
$l32 = ($l11 & 0xFFFFFFFF);
$l33 = (namespace\__loadI32((($t76 + (($l32 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l26 = $l33;
if ((!(($l26 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B294; }
$l23 = (namespace\__loadI6432U((($l22 + (($l33 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B294:
$l34 = 0;
if ((!(($l23 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B306; }
$l34 = (int)(((namespace\__loadI328U((((($l24 + (namespace\__mul32((($l23 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF) + 3041) & 0xFFFFFFFF))) === 2));
B306:
namespace\__zero24($l10 + 608);
$l6 = 4294967295;
$l23 = (namespace\__loadI64($l2 + 152));
if ((!(($l26 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B316; }
$l6 = (namespace\__loadI32((((((namespace\__loadI32($l2 + 144)) + ((($l33 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B316:
$l35 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l36 = (\is_int($v64 = $l27 - $l11) ? $v64 : namespace\__sub64($l27, $l11));
$l37 = (namespace\__loadI32($l1 + 1560));
$l11 = 0;
$l38 = (namespace\__loadI64($l10 + 640));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = $l6;
if ((($l20 === 4294967295))) { goto B337; }
$l26 = $l20;
if ((!(($l26 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B334; }
$t92 = ((namespace\__loadI328U((((((namespace\__loadI32($l2 + 144)) + ((($l20 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) + 4294967295) & 0xFFFFFFFF;
if ($t92 === 0) { goto B344; } elseif ($t92 === 1) { goto B336; } else { goto B334; }
B344:
$l23 = 0;
if ((!(($l26 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B351; }
$l23 = (namespace\__loadI6432U((($l22 + (($l20 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B351:
if (((($l23 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B358; }
$l31 = 3;
$l6 = 0;
goto B357;
B358:
$l6 = ($l37 + (namespace\__mul32((($l23 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
$l31 = (namespace\__loadI328U((($l6 + 3058) & 0xFFFFFFFF)));
$l6 = (namespace\__loadI328U((($l6 + 3035) & 0xFFFFFFFF)));
B357:
if (((F528::run($l2, $l20, 1249208)) & 1)) { goto B375; }
if (((((F528::run($l2, $l20, 1248680)) & 1) === 0))) { goto B374; }
if (((((($l6 + 4294967292) & 0xFFFFFFFF) & 255) >= 4))) { goto B374; }
goto B373;
B375:
if (((((($l6 + 4294967292) & 0xFFFFFFFF) & 255) < 4))) { goto B373; }
B374:
if ((0)) { goto B373; }
$l6 = $l6 & 255;
if ((($l6 !== 14))) { goto B372; }
B373:
$l39 = (namespace\__loadI64($l10 + 640));
if (((($l38 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B371; }
$l39 = $l38;
goto B335;
B372:
if ((($l6 === 20))) { goto B334; }
namespace\f134(($l10 + 632) & 0xFFFFFFFF, $l20);
goto B334;
B371:
$l23 = ((($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l12;
$l19 = ($l11 & 0xFFFFFFFF);
$l6 = ($l18 + (($l19 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 !== $l11))) { goto B415; }
$l19 = ($l23 & 0xFFFFFFFF);
goto B414;
B415:
if (((namespace\__loadI3216U($l6)))) { goto B413; }
$l23 = $l11;
B414:
namespace\__storeI32($l10 + 524, 65537);
namespace\__storeI32($l10 + 508, $l19);
namespace\__storeI3216($l10 + 528, 259);
namespace\__storeI32($l10 + 512, $l32);
namespace\__storeI6432($l10 + 520, (\is_int($v64 = $l39 - $l38) ? $v64 : namespace\__sub64($l39, $l38)));
$l6 = ($l38 & 0xFFFFFFFF);
namespace\__storeI32($l10 + 516, $l6);
namespace\__storeI32($l10 + 504, (namespace\__loadI32((((namespace\__loadI32($l10 + 632)) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))));
F1905::run(($l10 + 608) & 0xFFFFFFFF, ($l10 + 504) & 0xFFFFFFFF);
$l11 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
if ((($l11 === 0))) { goto B410; }
goto B335;
B413:
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
B410:
namespace\f45(525731392, 270);
namespace\__trap();
B337:
$l23 = (namespace\__loadI64($l10 + 640));
if ((!(($l38 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B451; }
$l6 = ($l11 & 0xFFFFFFFF);
$l20 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l26 = ((($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l12;
$l11 = (\is_int($v64 = $l26 - $l11) ? $v64 : namespace\__sub64($l26, $l11));
$l6 = ($l18 + (($l6 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 !== 0))) { goto B464; }
$l20 = ($l26 & 0xFFFFFFFF);
goto B461;
B464:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l20 = ($l20 + 1) & 0xFFFFFFFF;
$l19 = (namespace\__loadI3216U($l6));
$l6 = ($l6 + 2) & 0xFFFFFFFF;
if (($l19)) { continue 1; }
break;
}
B461:
namespace\__storeI32($l10 + 464, 65537);
namespace\__storeI32($l10 + 448, $l20);
namespace\__storeI3216($l10 + 468, 259);
namespace\__storeI32($l10 + 452, $l32);
namespace\__storeI6432($l10 + 460, (\is_int($v64 = $l23 - $l38) ? $v64 : namespace\__sub64($l23, $l38)));
$l6 = ($l38 & 0xFFFFFFFF);
namespace\__storeI32($l10 + 456, $l6);
namespace\__storeI32($l10 + 444, (namespace\__loadI32((((namespace\__loadI32($l10 + 632)) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))));
F1905::run(($l10 + 608) & 0xFFFFFFFF, ($l10 + 444) & 0xFFFFFFFF);
B451:
$l11 = 0;
$l23 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = ($l11 & 0xFFFFFFFF);
$l20 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l6 = ($l18 + (($l6 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l11))) { goto B499; }
$l20 = ($l20 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l19 = (namespace\__loadI3216U($l6));
$l6 = ($l6 + 2) & 0xFFFFFFFF;
if ((($l19 === 0))) { continue 1; }
break;
}
if ((($l17 !== 0))) { goto B513; }
namespace\__storeI64($l10 + 424, 0);
namespace\__storeI64($l10 + 416, $l23);
$l15 = 0;
namespace\__storeI32($l10 + 412, 0);
namespace\__storeI32($l10 + 408, $l18);
F1333::run(($l10 + 408) & 0xFFFFFFFF, $l23, $l23, 1051462785);
$l17 = (namespace\__loadI64($l10 + 424));
$l23 = (namespace\__loadI64($l10 + 416));
$l18 = (namespace\__loadI32($l10 + 408));
B513:
namespace\__storeI3216((($l18 + (($l20 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), ($l19 + 4294967295) & 0xFFFFFFFF);
continue 1;
B499:
break;
}
namespace\__storeI64($l10 + 400, $l17);
namespace\__storeI32($l10 + 384, $l18);
namespace\__storeI64($l10 + 392, $l23);
namespace\__storeI32($l10 + 388, $l15);
namespace\__storeI64($l10 + 424, (namespace\__loadI64($l10 + 624)));
namespace\__storeI64($l10 + 416, (namespace\__loadI64($l10 + 616)));
namespace\__storeI64($l10 + 408, (namespace\__loadI64($l10 + 608)));
namespace\__storeI328($l10 + 436, $l34);
namespace\__storeI32($l10 + 432, $l33);
F1818::run(($l10 + 656) & 0xFFFFFFFF, ($l10 + 408) & 0xFFFFFFFF);
$l12 = $l23;
$l11 = $l35;
continue 2;
B336:
F517::run(($l10 + 48) & 0xFFFFFFFF, $l2, $l20);
$l23 = (namespace\__loadI64($l10 + 64));
namespace\__storeI64($l10 + 552, $l23);
namespace\__storeI64($l10 + 544, (namespace\__loadI64($l10 + 56)));
namespace\__storeI64($l10 + 536, (namespace\__loadI64($l10 + 48)));
$l6 = (F1495::run(($l10 + 536) & 0xFFFFFFFF));
if ((($l23 < 1))) { goto B561; }
namespace\f64(($l10 + 536) & 0xFFFFFFFF);
B561:
if (($l6 & 1)) { goto B334; }
namespace\f134(($l10 + 632) & 0xFFFFFFFF, $l20);
goto B334;
B335:
$l23 = ((($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l12;
$l6 = ($l18 + (((($l11 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === $l11))) { goto B578; }
if (((namespace\__loadI3216U($l6)))) { goto B577; }
$l23 = $l11;
B578:
$l40 = (F2029::run($l2, $l20, 1249256));
F720::run(($l10 + 88) & 0xFFFFFFFF, $l2, $l20, 1248848);
if (((namespace\__loadI328U($l10 + 88)))) { goto B590; }
$l41 = 1;
goto B589;
B590:
namespace\__storeI64($l10 + 600, (namespace\__loadI64($l29 + 16)));
namespace\__storeI64($l10 + 592, (namespace\__loadI64($l29 + 8)));
namespace\__storeI64($l10 + 584, (namespace\__loadI64($l29)));
namespace\f65(($l10 + 24) & 0xFFFFFFFF, ($l10 + 584) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l10 + 40));
$l38 = (namespace\__loadI64($l10 + 32));
$l6 = (namespace\__loadI32($l10 + 28));
$l19 = (namespace\__loadI32($l10 + 24));
if ((((namespace\__loadI64($l10 + 600)) < 1))) { goto B612; }
namespace\f64(($l10 + 584) & 0xFFFFFFFF);
B612:
namespace\__storeI64($l10 + 568, $l38);
namespace\__storeI32($l10 + 564, $l6);
namespace\__storeI32($l10 + 560, $l19);
namespace\__storeI64($l10 + 576, $l11);
F2032::run(($l10 + 8) & 0xFFFFFFFF, ($l10 + 560) & 0xFFFFFFFF);
$l38 = (namespace\__loadI64($l10 + 16));
$l42 = (namespace\__loadI64($l10 + 8));
if ((($l11 < 1))) { goto B627; }
namespace\f64(($l10 + 560) & 0xFFFFFFFF);
B627:
$l41 = 1;
if ((($l42 !== 1))) { goto B589; }
$l41 = $l36;
if ((($l38 === 0))) { goto B637; }
$l42 = 65534;
$l41 = $l38;
if ((((65534 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B636; }
B637:
$l42 = $l41;
if (((($l41 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B589; }
B636:
$l11 = (\is_int($v64 = $l23 + $l40) ? $v64 : namespace\__add64($l23, $l40));
if (((($l11 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B574; }
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B652; }
F1011::run(($l10 + 384) & 0xFFFFFFFF, (\is_int($v64 = $l11 - $l12) ? $v64 : namespace\__sub64($l11, $l12)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = (namespace\__loadI64($l10 + 392));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B656; }
namespace\__storeI3216((namespace\f74(($l10 + 384) & 0xFFFFFFFF, 2, 1051462785)), 0);
continue 1;
}
B656:
$l15 = (namespace\__loadI32($l10 + 388));
$l17 = (namespace\__loadI64($l10 + 400));
$l18 = (namespace\__loadI32($l10 + 384));
B652:
$l38 = ((($l11 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN))) ? $l23 : $l11;
$l41 = ((($l42 ^ \PHP_INT_MIN) < (65534 ^ \PHP_INT_MIN))) ? $l42 : 65534;
$l43 = ($l41 & 0xFFFFFFFF);
$l30 = $l43 & 65535;
$l11 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = ($l11 & 0xFFFFFFFF);
$l19 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l6 = ($l18 + (($l6 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l38 === $l11))) { goto B685; }
if ((!(($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B573; }
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l44 = (namespace\__loadI3216U($l6));
$l6 = ($l6 + 2) & 0xFFFFFFFF;
if ((($l44 >= $l30))) { continue 1; }
break;
}
if ((($l17 !== 0))) { goto B701; }
namespace\__storeI64($l10 + 424, 0);
namespace\__storeI64($l10 + 416, $l12);
$l15 = 0;
namespace\__storeI32($l10 + 412, 0);
namespace\__storeI32($l10 + 408, $l18);
F1333::run(($l10 + 408) & 0xFFFFFFFF, $l12, $l12, 1051462785);
$l17 = (namespace\__loadI64($l10 + 424));
$l12 = (namespace\__loadI64($l10 + 416));
$l18 = (namespace\__loadI32($l10 + 408));
B701:
namespace\__storeI3216((($l18 + (($l19 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l43);
continue 1;
B685:
break;
}
namespace\__storeI64($l10 + 400, $l17);
namespace\__storeI64($l10 + 392, $l12);
namespace\__storeI32($l10 + 384, $l18);
namespace\__storeI32($l10 + 388, $l15);
B589:
namespace\__storeI6416($l10 + 494, $l41);
namespace\__storeI32($l10 + 472, $l20);
namespace\__storeI328($l10 + 497, 0);
namespace\__storeI328($l10 + 496, $l31);
namespace\__storeI32($l10 + 480, $l32);
namespace\__storeI64($l10 + 484, 0);
namespace\__storeI6432($l10 + 476, $l23);
namespace\__storeI6416($l10 + 492, $l40);
F1905::run(($l10 + 608) & 0xFFFFFFFF, ($l10 + 472) & 0xFFFFFFFF);
$l11 = (\is_int($v64 = $l23 + $l40) ? $v64 : namespace\__add64($l23, $l40));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B736; }
namespace\f45(525731392, 406);
namespace\__trap();
B736:
$l38 = $l39;
goto B334;
B577:
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
B574:
namespace\f45(525731392, 337);
namespace\__trap();
B573:
namespace\f48(525731392, 378);
namespace\__trap();
B334:
$l6 = 4294967295;
$l23 = (namespace\__loadI64($l2 + 152));
if ((!(($l26 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { continue 1; }
$l6 = (namespace\__loadI32((((((namespace\__loadI32($l2 + 144)) + ((($l20 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
continue 1;
}
break;
}
B44:
if ((((namespace\__loadI64($l8 + 16)) === 0))) { goto B770; }
namespace\f85((namespace\__loadI6432U($l8)));
B770:
if ((((namespace\__loadI64($l7 + 16)) === 0))) { goto B777; }
namespace\f85((namespace\__loadI6432U($l7)));
B777:
namespace\f665($l5);
namespace\f665($l4);
if ((((namespace\__loadI64($l3 + 16)) === 0))) { goto B786; }
namespace\f85((namespace\__loadI6432U($l3)));
B786:
F318::run($l2);
namespace\__zero24($l0);
goto B41;
B43:
if ((($l17 === 0))) { goto B42; }
namespace\f85($l18);
B42:
if ((!(($l13 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B808; }
$l20 = (namespace\__loadI32($l14 + 2552));
$l44 = ($l13 & 0xFFFFFFFF);
$l19 = ($l20 + ((($l44 * 584) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l18 = (namespace\__loadI328U((($l19 + 576) & 0xFFFFFFFF)));
$l38 = (namespace\__loadI64((($l19 + 136) & 0xFFFFFFFF)));
if ((($l11 === 0))) { goto B820; }
if (((($l18 & 1) === 0))) { goto B820; }
$t197 = namespace\__loadI32($l1 + 1560);
$t198 = namespace\__loadI64($l1 + 1568);
F565::run(($l10 + 408) & 0xFFFFFFFF, $l6, $l11, (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1)), $l38, $l28, $l21, $t197, $t198, 1);
$l18 = 1;
goto B819;
B820:
namespace\__zero24($l10 + 408);
B819:
$l40 = (namespace\__loadI64($l7 + 8));
$l26 = (namespace\__loadI64($l14 + 2568));
if ((($l26 === 0))) { goto B838; }
$l19 = (namespace\__loadI32($l14 + 2552));
goto B837;
B838:
namespace\__store24($l10 + 88, 0, $l16, $l20);
F960::run(($l10 + 88) & 0xFFFFFFFF, $l16, $l16, 832343781);
$l19 = (namespace\__loadI32($l10 + 88));
$l41 = (namespace\__loadI64($l10 + 96));
$l26 = (namespace\__loadI64($l10 + 104));
namespace\__store24($l14 + 2552, $l26, $l41, $l19);
$l20 = $l19;
B837:
$l29 = (($l44 * 584) & 0xFFFFFFFF);
namespace\__storeI328((((($l20 + $l29) & 0xFFFFFFFF) + 578) & 0xFFFFFFFF), (int)(($l40 !== 0)));
$l29 = ($l19 + $l29) & 0xFFFFFFFF;
$l20 = ($l29 + 344) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l29 + 360) & 0xFFFFFFFF))) === 0))) { goto B868; }
namespace\f85((namespace\__loadI6432U($l20)));
B868:
namespace\__storeI64($l20 + 16, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l20 + 8, (namespace\__loadI64($l7 + 8)));
namespace\__storeI64($l20, (namespace\__loadI64($l7)));
if (((($l9 ^ 4294967295) & ((int)(((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))))) & $l18)) { goto B807; }
if (((((int)(((namespace\__loadI64($l8 + 8)) === 0))) === 0))) { goto B805; }
if ((((namespace\__loadI64($l8 + 16)) === 0))) { goto B886; }
namespace\f85((namespace\__loadI6432U($l8)));
B886:
$l38 = (namespace\__loadI64($l14 + 2560));
if (((($l13 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B806; }
namespace\f48(416171890, 171);
namespace\__trap();
B808:
namespace\__zero24($l10 + 408);
if ((($l23 === 0))) { goto B903; }
namespace\f85($l30);
B903:
F1158::run($l6, $l11, $l12);
if ((((namespace\__loadI64($l8 + 16)) === 0))) { goto B909; }
namespace\f85((namespace\__loadI6432U($l8)));
B909:
if ((((namespace\__loadI64($l7 + 16)) === 0))) { goto B803; }
namespace\f85((namespace\__loadI6432U($l7)));
goto B803;
B807:
if ((((namespace\__loadI64($l8 + 16)) === 0))) { goto B923; }
namespace\f85((namespace\__loadI6432U($l8)));
B923:
$t230 = namespace\__loadI32($l1 + 1560);
$t231 = namespace\__loadI64($l1 + 1568);
F565::run(($l10 + 504) & 0xFFFFFFFF, $l6, $l11, (\is_int($v64 = $l11 + -2) ? $v64 : namespace\__add64($l11, -2)), $l38, $l28, $l21, $t230, $t231, 0);
$l38 = (namespace\__loadI64($l14 + 2560));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B40; }
$l26 = (namespace\__loadI64($l14 + 2568));
if ((($l26 !== 0))) { goto B937; }
namespace\__store24($l10 + 88, 0, $l38, $l19);
F960::run(($l10 + 88) & 0xFFFFFFFF, $l38, $l38, 832343781);
$l19 = (namespace\__loadI32($l10 + 88));
$l38 = (namespace\__loadI64($l10 + 96));
$l26 = (namespace\__loadI64($l10 + 104));
namespace\__store24($l14 + 2552, $l26, $l38, $l19);
B937:
$l18 = ($l19 + ((($l44 * 584) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI328((($l18 + 579) & 0xFFFFFFFF), 1);
$l20 = ($l18 + 368) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l18 + 384) & 0xFFFFFFFF))) === 0))) { goto B961; }
namespace\f85((namespace\__loadI6432U($l20)));
B961:
$l40 = (namespace\__loadI64($l10 + 504));
$l41 = (namespace\__loadI64($l10 + 512));
namespace\__storeI64($l20 + 16, (namespace\__loadI64($l10 + 520)));
namespace\__storeI64($l20 + 8, $l41);
namespace\__storeI64($l20, $l40);
goto B804;
B806:
if ((($l26 !== 0))) { goto B978; }
namespace\__store24($l10 + 88, 0, $l38, $l19);
F960::run(($l10 + 88) & 0xFFFFFFFF, $l38, $l38, 832343781);
$l19 = (namespace\__loadI32($l10 + 88));
$l38 = (namespace\__loadI64($l10 + 96));
$l26 = (namespace\__loadI64($l10 + 104));
namespace\__store24($l14 + 2552, $l26, $l38, $l19);
B978:
$l18 = ($l19 + ((($l44 * 584) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI328((($l18 + 579) & 0xFFFFFFFF), 0);
$l20 = ($l18 + 368) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l18 + 384) & 0xFFFFFFFF))) === 0))) { goto B1000; }
namespace\f85((namespace\__loadI6432U($l20)));
B1000:
namespace\__zero24($l20);
goto B804;
B805:
$l38 = (namespace\__loadI64($l14 + 2560));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B39; }
if ((($l26 !== 0))) { goto B1016; }
namespace\__store24($l10 + 88, 0, $l38, $l19);
F960::run(($l10 + 88) & 0xFFFFFFFF, $l38, $l38, 832343781);
$l19 = (namespace\__loadI32($l10 + 88));
$l38 = (namespace\__loadI64($l10 + 96));
$l26 = (namespace\__loadI64($l10 + 104));
namespace\__store24($l14 + 2552, $l26, $l38, $l19);
B1016:
$l18 = ($l19 + ((($l44 * 584) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI328((($l18 + 579) & 0xFFFFFFFF), 1);
$l20 = ($l18 + 368) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l18 + 384) & 0xFFFFFFFF))) === 0))) { goto B1038; }
namespace\f85((namespace\__loadI6432U($l20)));
B1038:
namespace\__storeI64($l20 + 16, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l20 + 8, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l20, (namespace\__loadI64($l8)));
B804:
if ((!(($l13 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B38; }
if ((($l26 !== 0))) { goto B1054; }
namespace\__store24($l10 + 88, 0, $l38, $l19);
F960::run(($l10 + 88) & 0xFFFFFFFF, $l38, $l38, 832343781);
$l19 = (namespace\__loadI32($l10 + 88));
$l26 = (namespace\__loadI64($l10 + 96));
namespace\__store24($l14 + 2552, (namespace\__loadI64($l10 + 104)), $l26, $l19);
B1054:
$l44 = (($l44 * 584) & 0xFFFFFFFF);
$l20 = ($l19 + $l44) & 0xFFFFFFFF;
$l19 = ($l20 + 80) & 0xFFFFFFFF;
$t269 = namespace\__loadI32($l19);
$l18 = ($l20 + 88) & 0xFFFFFFFF;
$t270 = namespace\__loadI64($l18);
$l29 = ($l20 + 96) & 0xFFFFFFFF;
$t271 = namespace\__loadI64($l29);
F1158::run($t269, $t270, $t271);
namespace\__storeI64($l29, $l12);
namespace\__storeI64($l18, $l11);
namespace\__storeI32((($l20 + 84) & 0xFFFFFFFF), $l31);
namespace\__storeI32($l19, $l6);
$l6 = ((namespace\__loadI32($l14 + 2552)) + $l44) & 0xFFFFFFFF;
$l20 = ($l6 + 240) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l20)) === 0))) { goto B1085; }
namespace\f85((namespace\__loadI6432U((($l6 + 224) & 0xFFFFFFFF))));
B1085:
namespace\__storeI32((($l6 + 224) & 0xFFFFFFFF), $l30);
$t276 = namespace\__loadI64($l10 + 472);
namespace\__storeI64((($l6 + 228) & 0xFFFFFFFF), $t276);
$t277 = namespace\__loadI32($l10 + 480);
namespace\__storeI32((($l6 + 236) & 0xFFFFFFFF), $t277);
namespace\__storeI64($l20, $l23);
if ((((namespace\__loadI328U($l6)) !== 1))) { goto B1101; }
F954::run($l6);
B1101:
namespace\__storeI328($l6, 0);
namespace\__storeI64((($l6 + 480) & 0xFFFFFFFF), 0);
namespace\__storeI64((($l6 + 488) & 0xFFFFFFFF), 0);
B803:
namespace\__copy($__bloodpdfEngineM, ($l10 + 88) & 0xFFFFFFFF, $l2, 280);
$l6 = ($l14 + 976) & 0xFFFFFFFF;
F318::run($l6);
namespace\__copy($__bloodpdfEngineM, $l6, ($l10 + 88) & 0xFFFFFFFF, 280);
$l6 = ($l14 + 2528) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l14 + 2544)) === 0))) { goto B1116; }
namespace\f85((namespace\__loadI6432U($l6)));
B1116:
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l6, (namespace\__loadI64($l3)));
$l6 = ($l14 + 1256) & 0xFFFFFFFF;
namespace\f665($l6);
namespace\__copy($__bloodpdfEngineM, $l6, $l4, 128);
$l6 = ($l14 + 1384) & 0xFFFFFFFF;
namespace\f665($l6);
namespace\__copy($__bloodpdfEngineM, $l6, $l5, 128);
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l10 + 424)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l10 + 416)));
namespace\__storeI64($l0, (namespace\__loadI64($l10 + 408)));
B41:
$__bloodpdfEngineG0 = ($l10 + 704) & 0xFFFFFFFF;
return;
B40:
namespace\f48(416171890, 135);
namespace\__trap();
B39:
namespace\f48(416171890, 155);
namespace\__trap();
B38:
namespace\f48(416171890, 185);
namespace\__trap();
}
}
