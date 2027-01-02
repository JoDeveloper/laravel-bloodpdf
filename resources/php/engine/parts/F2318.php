<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2318 {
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
$l11 = (namespace\__loadI64($l1 + 3088));
if ((($l11 === 0))) { goto B43; }
$l12 = 0;
$l13 = (namespace\__loadI64($l1 + 4976));
$l14 = (namespace\__loadI32($l1 + 3080));
if ((((namespace\__loadI64($l1 + 3096)) !== 0))) { goto B53; }
namespace\__store24($l10 + 88, 0, $l11, $l14);
F767::run(($l10 + 88) & 0xFFFFFFFF, $l11, $l11, 1494678983);
$l14 = (namespace\__loadI32($l10 + 88));
$l11 = (namespace\__loadI64($l10 + 96));
namespace\__store24($l1 + 3080, (namespace\__loadI64($l10 + 104)), $l11, $l14);
B53:
namespace\__storeI64($l10 + 368, 0);
$l15 = 0;
namespace\__storeI32($l10 + 376, 0);
$l16 = (namespace\__loadI64($l14 + 2584));
if (((($l13 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B76; }
$l17 = 0;
$l18 = 0;
goto B75;
B76:
$l19 = ($l13 & 0xFFFFFFFF);
$l20 = (namespace\__loadI32($l14 + 2576));
if ((((namespace\__loadI64($l14 + 2592)) !== 0))) { goto B88; }
namespace\__store24($l10 + 88, 0, $l16, $l20);
F995::run(($l10 + 88) & 0xFFFFFFFF, $l16, $l16, 832343781);
$l20 = (namespace\__loadI32($l10 + 88));
$l16 = (namespace\__loadI64($l10 + 96));
namespace\__store24($l14 + 2576, (namespace\__loadI64($l10 + 104)), $l16, $l20);
B88:
$l20 = ($l20 + ((($l19 * 648) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (namespace\__loadI32($l20 + 252));
$l18 = (namespace\__loadI32($l20 + 248));
namespace\__storeI64($l20 + 248, 0);
$l12 = (namespace\__loadI64($l20 + 256));
namespace\__storeI64($l20 + 256, 0);
$l17 = (namespace\__loadI64($l20 + 264));
namespace\__storeI64($l20 + 264, 0);
B75:
namespace\__storeI64($l10 + 400, $l17);
namespace\__storeI64($l10 + 392, $l12);
namespace\__storeI32($l10 + 388, $l15);
namespace\__storeI32($l10 + 384, $l18);
$l21 = (namespace\__loadI64($l3 + 8));
$l22 = (namespace\__loadI32($l3));
namespace\__storeI64($l10 + 680, 0);
namespace\__storeI64($l10 + 688, 0);
namespace\__storeI64($l10 + 696, 0);
$l19 = 4294967295;
$l23 = (namespace\__loadI64($l2 + 152));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B132; }
$l19 = (namespace\__loadI32((((namespace\__loadI32($l2 + 144)) + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4));
B132:
$l24 = $l9 & 1;
$l25 = (namespace\__loadI32($l1 + 1584));
$l26 = (namespace\__loadI64($l1 + 1592));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = $l19;
if ((($l20 === 4294967295))) { goto B146; }
$l11 = $l20;
if ((!(($l11 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B152; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l2 + 144)) + ((($l20 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26)) !== 1))) { goto B152; }
$l27 = 0;
if ((!(($l11 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B161; }
$l27 = (namespace\__loadI6432U((($l22 + (($l20 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B161:
if ((!(($l27 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B152; }
if ((((namespace\__loadI328U((($l25 + (namespace\__mul32((($l27 & 0xFFFFFFFF)), 3152))) & 0xFFFFFFFF) + 3059)) !== 13))) { goto B152; }
namespace\f128(($l10 + 680) & 0xFFFFFFFF, $l20);
$l23 = (namespace\__loadI64($l2 + 152));
B152:
$l19 = 4294967295;
if ((!(($l11 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { continue 1; }
$l19 = (namespace\__loadI32((((namespace\__loadI32($l2 + 144)) + ((($l20 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8));
continue 1;
}
B146:
$l19 = (int)(($l21 === 0));
$l20 = 0;
$l11 = 0;
$l28 = (namespace\__loadI64($l10 + 688));
if ((($l28 === 0))) { goto B188; }
F251::run(($l10 + 72) & 0xFFFFFFFF, 32, $l28, 1051462785);
$l20 = (namespace\__loadI32($l10 + 72));
$l11 = (namespace\__loadI64($l10 + 80));
B188:
$l29 = ($l19) ? 1299584 : $l22;
namespace\__store24($l10 + 656, $l11, 0, $l20);
namespace\__storeI64($l10 + 632, 0);
namespace\__storeI64($l10 + 640, 0);
namespace\__storeI64($l10 + 648, 0);
$l30 = ($l10 + 96) & 0xFFFFFFFF;
$l31 = 0;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l28 === $l11))) { goto B42; }
$l23 = 0;
$t48 = namespace\__loadI32($l10 + 680);
$l32 = ($l11 & 0xFFFFFFFF);
$l33 = (namespace\__loadI32((($t48 + (($l32 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l27 = $l33;
if ((!(($l27 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B215; }
$l23 = (namespace\__loadI6432U((($l22 + (($l33 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B215:
$l34 = 0;
if ((!(($l23 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B227; }
$l34 = (int)(((namespace\__loadI328U((($l25 + (namespace\__mul32((($l23 & 0xFFFFFFFF)), 3152))) & 0xFFFFFFFF) + 3065)) === 2));
B227:
namespace\__zero24($l10 + 608);
$l20 = 4294967295;
$l23 = (namespace\__loadI64($l2 + 152));
if ((!(($l27 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B237; }
$l20 = (namespace\__loadI32((((namespace\__loadI32($l2 + 144)) + ((($l33 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4));
B237:
$l35 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l36 = (\is_int($v64 = $l28 - $l11) ? $v64 : namespace\__sub64($l28, $l11));
$l25 = (namespace\__loadI32($l1 + 1584));
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l19 = $l20;
if ((($l19 === 4294967295))) { goto B256; }
$l27 = $l19;
if ((!(($l27 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B253; }
$t63 = ((namespace\__loadI328U((((namespace\__loadI32($l2 + 144)) + ((($l19 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26)) + 4294967295) & 0xFFFFFFFF;
if ($t63 === 0) { goto B263; } elseif ($t63 === 1) { goto B255; } else { goto B253; }
B263:
$l23 = 0;
if ((!(($l27 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B270; }
$l23 = (namespace\__loadI6432U((($l22 + (($l19 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B270:
if (((($l23 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B277; }
$l37 = 3;
$l20 = 0;
goto B276;
B277:
$l20 = ($l25 + (namespace\__mul32((($l23 & 0xFFFFFFFF)), 3152))) & 0xFFFFFFFF;
$l37 = (namespace\__loadI328U($l20 + 3082));
$l20 = (namespace\__loadI328U($l20 + 3059));
B276:
if (((F536::run($l2, $l19, 1249424)) & 1)) { goto B294; }
if (((((F536::run($l2, $l19, 1248920)) & 1) === 0))) { goto B293; }
if (((((($l20 + 4294967292) & 0xFFFFFFFF) & 255) >= 4))) { goto B293; }
goto B292;
B294:
if (((((($l20 + 4294967292) & 0xFFFFFFFF) & 255) < 4))) { goto B292; }
B293:
if ((0)) { goto B292; }
$l20 = $l20 & 255;
if ((($l20 !== 14))) { goto B291; }
B292:
$l38 = (namespace\__loadI64($l10 + 640));
if (((($l31 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B290; }
$l38 = $l31;
goto B254;
B291:
if ((($l20 === 20))) { goto B253; }
namespace\f128(($l10 + 632) & 0xFFFFFFFF, $l19);
goto B253;
B290:
$l23 = ((($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l12;
$l6 = ($l11 & 0xFFFFFFFF);
$l20 = ($l18 + (($l6 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 !== $l11))) { goto B334; }
$l6 = ($l23 & 0xFFFFFFFF);
goto B333;
B334:
if (((namespace\__loadI3216U($l20)))) { goto B332; }
$l23 = $l11;
B333:
namespace\__storeI32($l10 + 524, 65537);
namespace\__storeI32($l10 + 508, $l6);
namespace\__storeI3216($l10 + 528, 259);
namespace\__storeI32($l10 + 512, $l32);
namespace\__storeI6432($l10 + 520, (\is_int($v64 = $l38 - $l31) ? $v64 : namespace\__sub64($l38, $l31)));
$l20 = ($l31 & 0xFFFFFFFF);
namespace\__storeI32($l10 + 516, $l20);
namespace\__storeI32($l10 + 504, (namespace\__loadI32((((namespace\__loadI32($l10 + 632)) + (($l20 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))));
F1925::run(($l10 + 608) & 0xFFFFFFFF, ($l10 + 504) & 0xFFFFFFFF);
$l11 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
if ((($l11 === 0))) { goto B329; }
goto B254;
B332:
$l20 = ($l20 + 2) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
B329:
namespace\f45(525731392, 270);
namespace\__trap();
B256:
$l27 = (namespace\__loadI64($l10 + 640));
if ((!(($l31 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B370; }
$l20 = ($l11 & 0xFFFFFFFF);
$l19 = ($l20 + 4294967295) & 0xFFFFFFFF;
$l23 = ((($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l12;
$l11 = (\is_int($v64 = $l23 - $l11) ? $v64 : namespace\__sub64($l23, $l11));
$l20 = ($l18 + (($l20 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 !== 0))) { goto B383; }
$l19 = ($l23 & 0xFFFFFFFF);
goto B380;
B383:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l6 = (namespace\__loadI3216U($l20));
$l20 = ($l20 + 2) & 0xFFFFFFFF;
if (($l6)) { continue 1; }
break;
}
B380:
namespace\__storeI32($l10 + 464, 65537);
namespace\__storeI32($l10 + 448, $l19);
namespace\__storeI3216($l10 + 468, 259);
namespace\__storeI32($l10 + 452, $l32);
namespace\__storeI6432($l10 + 460, (\is_int($v64 = $l27 - $l31) ? $v64 : namespace\__sub64($l27, $l31)));
$l20 = ($l31 & 0xFFFFFFFF);
namespace\__storeI32($l10 + 456, $l20);
namespace\__storeI32($l10 + 444, (namespace\__loadI32((((namespace\__loadI32($l10 + 632)) + (($l20 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))));
F1925::run(($l10 + 608) & 0xFFFFFFFF, ($l10 + 444) & 0xFFFFFFFF);
B370:
$l11 = 0;
$l23 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = ($l11 & 0xFFFFFFFF);
$l19 = ($l20 + 4294967295) & 0xFFFFFFFF;
$l20 = ($l18 + (($l20 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l11))) { goto B418; }
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l6 = (namespace\__loadI3216U($l20));
$l20 = ($l20 + 2) & 0xFFFFFFFF;
if ((($l6 === 0))) { continue 1; }
break;
}
if ((($l17 !== 0))) { goto B432; }
namespace\__storeI64($l10 + 424, 0);
namespace\__storeI64($l10 + 416, $l23);
$l15 = 0;
namespace\__storeI32($l10 + 412, 0);
namespace\__storeI32($l10 + 408, $l18);
F1325::run(($l10 + 408) & 0xFFFFFFFF, $l23, $l23, 1051462785);
$l17 = (namespace\__loadI64($l10 + 424));
$l23 = (namespace\__loadI64($l10 + 416));
$l18 = (namespace\__loadI32($l10 + 408));
B432:
namespace\__storeI3216((($l18 + (($l19 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), ($l6 + 4294967295) & 0xFFFFFFFF);
continue 1;
B418:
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
F1830::run(($l10 + 656) & 0xFFFFFFFF, ($l10 + 408) & 0xFFFFFFFF);
$l12 = $l23;
$l31 = $l27;
$l11 = $l35;
continue 2;
B255:
F526::run(($l10 + 48) & 0xFFFFFFFF, $l2, $l19);
$l23 = (namespace\__loadI64($l10 + 64));
namespace\__storeI64($l10 + 552, $l23);
namespace\__storeI64($l10 + 544, (namespace\__loadI64($l10 + 56)));
namespace\__storeI64($l10 + 536, (namespace\__loadI64($l10 + 48)));
$l20 = (F1566::run(($l10 + 536) & 0xFFFFFFFF));
if ((($l23 < 1))) { goto B481; }
namespace\f64(($l10 + 536) & 0xFFFFFFFF);
B481:
if (($l20 & 1)) { goto B253; }
namespace\f128(($l10 + 632) & 0xFFFFFFFF, $l19);
goto B253;
B254:
$l23 = ((($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l12;
$l20 = ($l18 + (((($l11 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === $l11))) { goto B498; }
if (((namespace\__loadI3216U($l20)))) { goto B497; }
$l23 = $l11;
B498:
$l39 = (F2056::run($l2, $l19, 1231440));
F285::run(($l10 + 88) & 0xFFFFFFFF, $l2, $l19, 1231296);
if (((namespace\__loadI328U($l10 + 88)))) { goto B510; }
$l40 = 1;
goto B509;
B510:
namespace\__storeI64($l10 + 600, (namespace\__loadI64($l30 + 16)));
namespace\__storeI64($l10 + 592, (namespace\__loadI64($l30 + 8)));
namespace\__storeI64($l10 + 584, (namespace\__loadI64($l30)));
namespace\f65(($l10 + 24) & 0xFFFFFFFF, ($l10 + 584) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l10 + 40));
$l31 = (namespace\__loadI64($l10 + 32));
$l20 = (namespace\__loadI32($l10 + 28));
$l6 = (namespace\__loadI32($l10 + 24));
if ((((namespace\__loadI64($l10 + 600)) < 1))) { goto B532; }
namespace\f64(($l10 + 584) & 0xFFFFFFFF);
B532:
namespace\__storeI64($l10 + 568, $l31);
namespace\__storeI32($l10 + 564, $l20);
namespace\__storeI32($l10 + 560, $l6);
namespace\__storeI64($l10 + 576, $l11);
F2059::run(($l10 + 8) & 0xFFFFFFFF, ($l10 + 560) & 0xFFFFFFFF);
$l31 = (namespace\__loadI64($l10 + 16));
$l41 = (namespace\__loadI64($l10 + 8));
if ((($l11 < 1))) { goto B547; }
namespace\f64(($l10 + 560) & 0xFFFFFFFF);
B547:
$l40 = 1;
if ((($l41 !== 1))) { goto B509; }
$l40 = $l36;
if ((($l31 === 0))) { goto B557; }
$l41 = 65534;
$l40 = $l31;
if ((((65534 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B556; }
B557:
$l41 = $l40;
if (((($l40 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B509; }
B556:
$l11 = (\is_int($v64 = $l23 + $l39) ? $v64 : namespace\__add64($l23, $l39));
if (((($l11 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B494; }
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B572; }
F1047::run(($l10 + 384) & 0xFFFFFFFF, (\is_int($v64 = $l11 - $l12) ? $v64 : namespace\__sub64($l11, $l12)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = (namespace\__loadI64($l10 + 392));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B576; }
namespace\__storeI3216((namespace\f69(($l10 + 384) & 0xFFFFFFFF, 2, 1051462785)), 0);
continue 1;
}
B576:
$l15 = (namespace\__loadI32($l10 + 388));
$l17 = (namespace\__loadI64($l10 + 400));
$l18 = (namespace\__loadI32($l10 + 384));
B572:
$l31 = ((($l11 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN))) ? $l23 : $l11;
$l40 = ((($l41 ^ \PHP_INT_MIN) < (65534 ^ \PHP_INT_MIN))) ? $l41 : 65534;
$l42 = ($l40 & 0xFFFFFFFF);
$l43 = $l42 & 65535;
$l11 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = ($l11 & 0xFFFFFFFF);
$l6 = ($l20 + 4294967295) & 0xFFFFFFFF;
$l20 = ($l18 + (($l20 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l31 === $l11))) { goto B605; }
if ((!(($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B493; }
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l44 = (namespace\__loadI3216U($l20));
$l20 = ($l20 + 2) & 0xFFFFFFFF;
if ((($l44 >= $l43))) { continue 1; }
break;
}
if ((($l17 !== 0))) { goto B621; }
namespace\__storeI64($l10 + 424, 0);
namespace\__storeI64($l10 + 416, $l12);
$l15 = 0;
namespace\__storeI32($l10 + 412, 0);
namespace\__storeI32($l10 + 408, $l18);
F1325::run(($l10 + 408) & 0xFFFFFFFF, $l12, $l12, 1051462785);
$l17 = (namespace\__loadI64($l10 + 424));
$l12 = (namespace\__loadI64($l10 + 416));
$l18 = (namespace\__loadI32($l10 + 408));
B621:
namespace\__storeI3216((($l18 + (($l6 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l42);
continue 1;
B605:
break;
}
namespace\__storeI64($l10 + 400, $l17);
namespace\__storeI64($l10 + 392, $l12);
namespace\__storeI32($l10 + 384, $l18);
namespace\__storeI32($l10 + 388, $l15);
B509:
namespace\__storeI6416($l10 + 494, $l40);
namespace\__storeI32($l10 + 472, $l19);
namespace\__storeI328($l10 + 497, 0);
namespace\__storeI328($l10 + 496, $l37);
namespace\__storeI32($l10 + 480, $l32);
namespace\__storeI64($l10 + 484, 0);
namespace\__storeI6432($l10 + 476, $l23);
namespace\__storeI6416($l10 + 492, $l39);
F1925::run(($l10 + 608) & 0xFFFFFFFF, ($l10 + 472) & 0xFFFFFFFF);
$l11 = (\is_int($v64 = $l23 + $l39) ? $v64 : namespace\__add64($l23, $l39));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B656; }
namespace\f45(525731392, 406);
namespace\__trap();
B656:
$l31 = $l38;
goto B253;
B497:
$l20 = ($l20 + 2) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
B494:
namespace\f45(525731392, 337);
namespace\__trap();
B493:
namespace\f48(525731392, 378);
namespace\__trap();
B253:
$l20 = 4294967295;
$l23 = (namespace\__loadI64($l2 + 152));
if ((!(($l27 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { continue 1; }
$l20 = (namespace\__loadI32((((namespace\__loadI32($l2 + 144)) + ((($l19 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8));
continue 1;
}
break;
}
B43:
if ((((namespace\__loadI64($l8 + 16)) === 0))) { goto B690; }
namespace\f80((namespace\__loadI6432U($l8)));
B690:
if ((((namespace\__loadI64($l7 + 16)) === 0))) { goto B697; }
namespace\f80((namespace\__loadI6432U($l7)));
B697:
namespace\f689($l5);
namespace\f689($l4);
if ((((namespace\__loadI64($l3 + 16)) === 0))) { goto B706; }
namespace\f80((namespace\__loadI6432U($l3)));
B706:
F382::run($l2);
namespace\__zero24($l0);
goto B41;
B42:
if ((((namespace\__loadI64($l10 + 696)) === 0))) { goto B719; }
namespace\f80((namespace\__loadI6432U($l10 + 680)));
B719:
namespace\__storeI64($l10 + 368, (namespace\__loadI64($l10 + 636)));
namespace\__storeI32($l10 + 376, (namespace\__loadI32($l10 + 644)));
$l43 = (namespace\__loadI32($l10 + 632));
$l23 = (namespace\__loadI64($l10 + 672));
$l11 = (namespace\__loadI64($l10 + 664));
$l37 = (namespace\__loadI32($l10 + 660));
$l19 = (namespace\__loadI32($l10 + 656));
$l12 = (namespace\__loadI64($l10 + 648));
namespace\__storeI32($l10 + 480, (namespace\__loadI32($l10 + 376)));
namespace\__storeI64($l10 + 472, (namespace\__loadI64($l10 + 368)));
namespace\__storeI32($l10 + 376, 0);
namespace\__storeI64($l10 + 368, 0);
if ((!(($l13 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B749; }
$l20 = (namespace\__loadI32($l14 + 2576));
if ((((namespace\__loadI64($l14 + 2592)) !== 0))) { goto B754; }
namespace\__store24($l10 + 88, 0, $l16, $l20);
F995::run(($l10 + 88) & 0xFFFFFFFF, $l16, $l16, 832343781);
$l20 = (namespace\__loadI32($l10 + 88));
$l16 = (namespace\__loadI64($l10 + 96));
namespace\__store24($l14 + 2576, (namespace\__loadI64($l10 + 104)), $l16, $l20);
B754:
$l6 = ($l20 + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 648))) & 0xFFFFFFFF;
$l20 = ($l6 + 248) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l6 + 264)) === 0))) { goto B775; }
namespace\f80((namespace\__loadI6432U($l20)));
B775:
namespace\__storeI64($l20 + 16, (namespace\__loadI64($l10 + 400)));
namespace\__storeI64($l20 + 8, (namespace\__loadI64($l10 + 392)));
namespace\__storeI64($l20, (namespace\__loadI64($l10 + 384)));
goto B748;
B749:
if ((($l17 === 0))) { goto B748; }
namespace\f80($l18);
B748:
if ((!(($l13 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B799; }
$l6 = (namespace\__loadI32($l14 + 2576));
$l44 = ($l13 & 0xFFFFFFFF);
$l20 = ($l6 + ((($l44 * 648) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l30 = (namespace\__loadI328U($l20 + 641));
$l31 = (namespace\__loadI64($l20 + 136));
if ((($l11 === 0))) { goto B811; }
if (((($l30 & 1) === 0))) { goto B811; }
$t194 = namespace\__loadI32($l1 + 1584);
$t195 = namespace\__loadI64($l1 + 1592);
F575::run(($l10 + 408) & 0xFFFFFFFF, $l19, $l11, (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1)), $l31, $l29, $l21, $t194, $t195, 1);
goto B810;
B811:
namespace\__zero24($l10 + 408);
B810:
$l39 = (namespace\__loadI64($l7 + 8));
$l27 = (namespace\__loadI64($l14 + 2592));
if ((($l27 !== 0))) { goto B827; }
namespace\__store24($l10 + 88, 0, $l16, $l6);
F995::run(($l10 + 88) & 0xFFFFFFFF, $l16, $l16, 832343781);
$l6 = (namespace\__loadI32($l10 + 88));
$l16 = (namespace\__loadI64($l10 + 96));
$l27 = (namespace\__loadI64($l10 + 104));
namespace\__store24($l14 + 2576, $l27, $l16, $l6);
B827:
$l18 = ($l6 + ((($l44 * 648) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI328($l18 + 643, (int)(($l39 !== 0)));
$l20 = ($l18 + 392) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l18 + 408)) === 0))) { goto B851; }
namespace\f80((namespace\__loadI6432U($l20)));
B851:
namespace\__storeI64($l20 + 16, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l20 + 8, (namespace\__loadI64($l7 + 8)));
namespace\__storeI64($l20, (namespace\__loadI64($l7)));
if (($l9 & 1)) { goto B864; }
if (((($l11 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B864; }
if (($l30 & 1)) { goto B798; }
B864:
if (((((int)(((namespace\__loadI64($l8 + 8)) === 0))) === 0))) { goto B796; }
if ((((namespace\__loadI64($l8 + 16)) === 0))) { goto B875; }
namespace\f80((namespace\__loadI6432U($l8)));
B875:
if (((($l13 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B797; }
namespace\f48(416171890, 171);
namespace\__trap();
B799:
namespace\__zero24($l10 + 408);
if ((($l12 === 0))) { goto B890; }
namespace\f80($l43);
B890:
F1219::run($l19, $l11, $l23);
if ((((namespace\__loadI64($l8 + 16)) === 0))) { goto B896; }
namespace\f80((namespace\__loadI6432U($l8)));
B896:
if ((((namespace\__loadI64($l7 + 16)) === 0))) { goto B794; }
namespace\f80((namespace\__loadI6432U($l7)));
goto B794;
B798:
if ((((namespace\__loadI64($l8 + 16)) === 0))) { goto B910; }
namespace\f80((namespace\__loadI6432U($l8)));
B910:
$t227 = namespace\__loadI32($l1 + 1584);
$t228 = namespace\__loadI64($l1 + 1592);
F575::run(($l10 + 504) & 0xFFFFFFFF, $l19, $l11, (\is_int($v64 = $l11 + -2) ? $v64 : namespace\__add64($l11, -2)), $l31, $l29, $l21, $t227, $t228, 0);
if ((!(($l13 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B40; }
if ((($l27 !== 0))) { goto B922; }
namespace\__store24($l10 + 88, 0, $l16, $l6);
F995::run(($l10 + 88) & 0xFFFFFFFF, $l16, $l16, 832343781);
$l6 = (namespace\__loadI32($l10 + 88));
$l16 = (namespace\__loadI64($l10 + 96));
$l27 = (namespace\__loadI64($l10 + 104));
namespace\__store24($l14 + 2576, $l27, $l16, $l6);
B922:
$l18 = ($l6 + ((($l44 * 648) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI328($l18 + 644, 1);
$l20 = ($l18 + 416) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l18 + 432)) === 0))) { goto B944; }
namespace\f80((namespace\__loadI6432U($l20)));
B944:
$l31 = (namespace\__loadI64($l10 + 504));
$l39 = (namespace\__loadI64($l10 + 512));
namespace\__storeI64($l20 + 16, (namespace\__loadI64($l10 + 520)));
namespace\__storeI64($l20 + 8, $l39);
namespace\__storeI64($l20, $l31);
goto B795;
B797:
if ((($l27 !== 0))) { goto B961; }
namespace\__store24($l10 + 88, 0, $l16, $l6);
F995::run(($l10 + 88) & 0xFFFFFFFF, $l16, $l16, 832343781);
$l6 = (namespace\__loadI32($l10 + 88));
$l16 = (namespace\__loadI64($l10 + 96));
$l27 = (namespace\__loadI64($l10 + 104));
namespace\__store24($l14 + 2576, $l27, $l16, $l6);
B961:
$l18 = ($l6 + ((($l44 * 648) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI328($l18 + 644, 0);
$l20 = ($l18 + 416) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l18 + 432)) === 0))) { goto B983; }
namespace\f80((namespace\__loadI6432U($l20)));
B983:
namespace\__zero24($l20);
goto B795;
B796:
if ((!(($l13 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B39; }
if ((($l27 !== 0))) { goto B997; }
namespace\__store24($l10 + 88, 0, $l16, $l6);
F995::run(($l10 + 88) & 0xFFFFFFFF, $l16, $l16, 832343781);
$l6 = (namespace\__loadI32($l10 + 88));
$l16 = (namespace\__loadI64($l10 + 96));
$l27 = (namespace\__loadI64($l10 + 104));
namespace\__store24($l14 + 2576, $l27, $l16, $l6);
B997:
$l18 = ($l6 + ((($l44 * 648) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI328($l18 + 644, 1);
$l20 = ($l18 + 416) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l18 + 432)) === 0))) { goto B1019; }
namespace\f80((namespace\__loadI6432U($l20)));
B1019:
namespace\__storeI64($l20 + 16, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l20 + 8, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l20, (namespace\__loadI64($l8)));
B795:
if ((!(($l13 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B38; }
if ((($l27 !== 0))) { goto B1035; }
namespace\__store24($l10 + 88, 0, $l16, $l6);
F995::run(($l10 + 88) & 0xFFFFFFFF, $l16, $l16, 832343781);
$l6 = (namespace\__loadI32($l10 + 88));
$l27 = (namespace\__loadI64($l10 + 96));
namespace\__store24($l14 + 2576, (namespace\__loadI64($l10 + 104)), $l27, $l6);
B1035:
$l20 = ($l6 + ((($l44 * 648) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t263 = namespace\__loadI32($l20 + 80);
$t264 = namespace\__loadI64($l20 + 88);
$t265 = namespace\__loadI64($l20 + 96);
F1219::run($t263, $t264, $t265);
namespace\__storeI64($l20 + 96, $l23);
namespace\__storeI64($l20 + 88, $l11);
namespace\__storeI32($l20 + 84, $l37);
namespace\__storeI32($l20 + 80, $l19);
if ((((namespace\__loadI64($l20 + 240)) === 0))) { goto B1062; }
namespace\f80((namespace\__loadI6432U($l20 + 224)));
B1062:
namespace\__storeI32($l20 + 224, $l43);
namespace\__storeI64($l20 + 228, (namespace\__loadI64($l10 + 472)));
namespace\__storeI32($l20 + 236, (namespace\__loadI32($l10 + 480)));
namespace\__storeI64($l20 + 240, $l12);
if ((((namespace\__loadI328U($l20)) !== 1))) { goto B1075; }
F989::run($l20);
B1075:
namespace\__storeI64($l20 + 528, 0);
namespace\__storeI328($l20, 0);
namespace\__storeI64($l20 + 536, 0);
namespace\__storeI328($l20 + 636, $l24);
B794:
namespace\__copy($__bloodpdfEngineM, ($l10 + 88) & 0xFFFFFFFF, $l2, 280);
$l20 = ($l14 + 1000) & 0xFFFFFFFF;
F382::run($l20);
namespace\__copy($__bloodpdfEngineM, $l20, ($l10 + 88) & 0xFFFFFFFF, 280);
$l20 = ($l14 + 2552) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l14 + 2568)) === 0))) { goto B1091; }
namespace\f80((namespace\__loadI6432U($l20)));
B1091:
namespace\__storeI64($l20 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l20 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l20, (namespace\__loadI64($l3)));
$l20 = ($l14 + 1280) & 0xFFFFFFFF;
namespace\f689($l20);
namespace\__copy($__bloodpdfEngineM, $l20, $l4, 128);
$l20 = ($l14 + 1408) & 0xFFFFFFFF;
namespace\f689($l20);
namespace\__copy($__bloodpdfEngineM, $l20, $l5, 128);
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
