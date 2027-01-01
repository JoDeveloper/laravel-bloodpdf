<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1829 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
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
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l73 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l79 = 0;
$l80 = 0;
$l81 = 0;
$l82 = 0;
$l83 = 0;
$l84 = 0;
$l85 = 0;
$l86 = 0;
$l87 = 0;
$l88 = 0;
$l89 = 0;
$l90 = 0;
$l91 = 0;
$l92 = 0;
$l3 = ($__bloodpdfEngineG0 - 688) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l1 + 8));
if ((($l4 === 0))) { goto B93; }
namespace\__storeI64($l1 + 8, 0);
$l5 = (namespace\__loadI32($l1));
namespace\__storeI64($l1, 0);
$l6 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l1 + 16, 0);
$l7 = ($l3 + 136) & 0xFFFFFFFF;
$l8 = ($l3 + 120) & 0xFFFFFFFF;
$l9 = ($l3 + 104) & 0xFFFFFFFF;
$l10 = ($l3 + 88) & 0xFFFFFFFF;
$l1 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B110; }
namespace\__copy($__bloodpdfEngineM, ($l3 + 56) & 0xFFFFFFFF, $l1, 96);
F1851::run(($l3 + 664) & 0xFFFFFFFF, $l10);
F1851::run(($l3 + 640) & 0xFFFFFFFF, $l9);
F1851::run(($l3 + 616) & 0xFFFFFFFF, $l8);
F1851::run(($l3 + 592) & 0xFFFFFFFF, $l7);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $l11 + $t6;
if (($addr = $l3 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l14 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (((((int)(($l14 > (0.0)))) === 0))) { goto B130; }
$t10 = namespace\f1590($l12 + ($l14 * (-0.5)));
$l15 = $l14 + $t10;
goto B129;
B130:
$l15 = (namespace\f1590($l12));
B129:
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $l16 + $t13;
if (($addr = $l3 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l18 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l19 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (((((int)(($l19 > (0.0)))) === 0))) { goto B153; }
$t17 = namespace\f1590($l17 + ($l19 * (-0.5)));
$l20 = $l19 + $t17;
goto B152;
B153:
$l20 = (namespace\f1590($l17));
B152:
$l21 = $l18 * (0.5);
$l22 = $l16 - $l21;
$l16 = (namespace\f1590((($l18 > (0.0))) ? $l22 : $l16));
$l23 = 0.0;
$l24 = $l13 * (0.5);
$l25 = $l11 - $l24;
$l11 = (namespace\f1590((($l13 > (0.0))) ? $l25 : $l11));
$l26 = $l15 - $l11;
if (((((int)(($l26 >= (0.0)))) === 0))) { goto B171; }
$l23 = $l26;
if ((($l26 != (0.0)))) { goto B171; }
$l23 = 0.0;
B171:
$l26 = $l20 - $l16;
if (((((int)(($l26 >= (0.0)))) === 0))) { goto B185; }
if ((($l26 != (0.0)))) { goto B184; }
B185:
$l26 = 0.0;
B184:
namespace\__storeF64($l3 + 272, $l18);
namespace\__storeF64($l3 + 264, $l23);
$l18 = (namespace\f1590($l22));
namespace\__storeF64($l3 + 256, $l18);
namespace\__storeF64($l3 + 248, $l11);
$l18 = $l21 + $l18;
F2344::run($l0, ($l3 + 664) & 0xFFFFFFFF, ($l3 + 248) & 0xFFFFFFFF, $l11, $l18, $l15, $l18);
namespace\__storeF64($l3 + 240, $l19);
namespace\__storeF64($l3 + 232, $l23);
$l18 = $l19 * (0.5);
$l19 = (namespace\f1590($l17 - $l18));
namespace\__storeF64($l3 + 224, $l19);
namespace\__storeF64($l3 + 216, $l11);
$l18 = $l19 + $l18;
F2344::run($l0, ($l3 + 616) & 0xFFFFFFFF, ($l3 + 216) & 0xFFFFFFFF, $l11, $l18, $l15, $l18);
namespace\__storeF64($l3 + 208, $l26);
namespace\__storeF64($l3 + 200, $l13);
namespace\__storeF64($l3 + 192, $l16);
$l11 = (namespace\f1590($l25));
namespace\__storeF64($l3 + 184, $l11);
$l11 = $l24 + $l11;
F2344::run($l0, ($l3 + 592) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF, $l11, $l16, $l11, $l20);
namespace\__storeF64($l3 + 176, $l26);
namespace\__storeF64($l3 + 168, $l14);
namespace\__storeF64($l3 + 160, $l16);
$l11 = $l14 * (0.5);
$l26 = (namespace\f1590($l12 - $l11));
namespace\__storeF64($l3 + 152, $l26);
$l11 = $l26 + $l11;
F2344::run($l0, ($l3 + 640) & 0xFFFFFFFF, ($l3 + 152) & 0xFFFFFFFF, $l11, $l16, $l11, $l20);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l1 = ($l1 + 96) & 0xFFFFFFFF;
continue 1;
}
B110:
$l27 = (namespace\__loadI64(0 + 1298456));
$l4 = $l27 & 4294967295;
$l27 = ((($l4 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1)))) | ($l27 & -4294967296);
namespace\__storeI64(0 + 1298456, $l27);
if ((($l6 === 0))) { goto B238; }
namespace\f85($l5);
$l27 = (namespace\__loadI64(0 + 1298456));
B238:
namespace\__storeI64(0 + 1298456, ($l27 & -4294967296) | $l4);
B93:
$l28 = (namespace\__loadI64($l2 + 8));
if ((($l28 === 0))) { goto B247; }
$l29 = (\is_int($v64 = $l28 + -1) ? $v64 : namespace\__add64($l28, -1));
$l30 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l31 = $l30;
if ((!(($l31 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B254; }
$l32 = (namespace\__loadI32($l2));
$l33 = ($l31 & 0xFFFFFFFF);
$l34 = (($l33 * 120) & 0xFFFFFFFF);
$l7 = $l34;
$l30 = $l31;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 !== $l30))) { goto B274; }
$l6 = $l29;
$l30 = $l28;
goto B271;
B274:
$l9 = 0;
$l1 = ($l32 + $l7) & 0xFFFFFFFF;
$l4 = (namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF)));
$t38 = namespace\__loadI64((($l1 + 128) & 0xFFFFFFFF));
if ((($l4 !== $t38))) { goto B282; }
if ((($l4 === 0))) { goto B282; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = (namespace\__loadI32((($l1 + 120) & 0xFFFFFFFF)));
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (((((int)(((\abs(($t42 - $t44))) < (0.5)))) === 0))) { goto B282; }
$l5 = ((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t46 = namespace\__loadF64((((($l8 + $l5) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$t47 = namespace\__loadF64((((($l10 + $l5) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
if (((((int)(((\abs(($t46 - $t47))) < (0.5)))) === 0))) { goto B282; }
$l9 = 1;
B282:
$t49 = namespace\__loadF64((($l1 + 224) & 0xFFFFFFFF));
$t50 = namespace\__loadF64((($l1 + 112) & 0xFFFFFFFF));
$l16 = \abs(($t49 - $t50));
$l8 = 1;
if ((((namespace\__loadI328U((($l1 + 98) & 0xFFFFFFFF))) !== 1))) { goto B313; }
$l8 = (namespace\__loadI328U((($l1 + 218) & 0xFFFFFFFF)));
B313:
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
if (((($l9 & ((int)(($l16 < (1.0))))) !== 1))) { goto B321; }
if (((($l8 & 1) === 0))) { goto B321; }
$l7 = ($l7 + 120) & 0xFFFFFFFF;
$t56 = namespace\__loadI328U((($l1 + 99) & 0xFFFFFFFF));
$t57 = namespace\__loadI328U((($l1 + 219) & 0xFFFFFFFF));
if (((($t56 & 255) === ($t57 & 255)))) { continue 1; }
B321:
break;
}
$l6 = (\is_int($v64 = $l30 + -1) ? $v64 : namespace\__add64($l30, -1));
B271:
$l35 = (\is_int($v64 = $l30 - $l31) ? $v64 : namespace\__sub64($l30, $l31));
if (((($l30 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B255; }
if ((($l35 === 0))) { continue 1; }
$l36 = ($l32 + ((($l33 * 120) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l37 = (namespace\__loadI64((($l36 + 8) & 0xFFFFFFFF)));
if (((($l37 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { continue 1; }
$l38 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
if ((($l38 === 0))) { goto B256; }
$t64 = namespace\__loadI32($l36);
$l39 = (($l37 === 0)) ? 1298688 : $t64;
$l27 = (\is_int($v64 = $l37 + -1) ? $v64 : namespace\__add64($l37, -1));
$l18 = (namespace\__loadF64((($l39 + (((($l27 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l19 = (namespace\__loadF64($l39));
namespace\f78(($l3 + 32) & 0xFFFFFFFF, 0, 0, 0, 8, $l38, 0, 2304671213);
namespace\__storeI64($l3 + 192, 0);
namespace\__storeI32($l3 + 188, 0);
namespace\__storeI64($l3 + 200, (namespace\__loadI64($l3 + 48)));
namespace\__storeI6432($l3 + 184, (namespace\__loadI64($l3 + 32)));
$l1 = ((($l32 + $l34) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$l4 = $l31;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l4))) { goto B365; }
if ((($l28 === $l4))) { goto B257; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeF64((namespace\f74(($l3 + 184) & 0xFFFFFFFF, 8, 2304671213)), $l16);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l1 = ($l1 + 120) & 0xFFFFFFFF;
continue 1;
}
B365:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B258; }
$l40 = ($l32 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
$l16 = (namespace\__loadF64($l40 + 112));
namespace\__storeF64((namespace\f74(($l3 + 184) & 0xFFFFFFFF, 8, 2304671213)), $l16);
namespace\f20(($l3 + 16) & 0xFFFFFFFF, $l38, 0, $l27, 0);
if (((((int)(((namespace\__loadI64($l3 + 24)) === 0))) === 0))) { goto B259; }
$l41 = 0;
$l4 = (namespace\__loadI64($l3 + 16));
$l42 = (int)(($l4 === 0));
if (($l42)) { goto B394; }
$l41 = ((F292::run($l4, 24, 2304671213)) & 0xFFFFFFFF);
$l1 = $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\__storeI64($l1 + 7, 0);
namespace\__storeI64($l1, 0);
namespace\__storeI32((($l1 + 16) & 0xFFFFFFFF), 4294967295);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
if ((($l4 !== 0))) { continue 1; }
break;
}
B394:
namespace\f20($l3, $l35, 0, $l37, 0);
if (((((int)(((namespace\__loadI64($l3 + 8)) === 0))) === 0))) { goto B416; }
$l1 = 0;
$l43 = 0;
$l4 = (namespace\__loadI64($l3));
$l44 = (int)(($l4 === 0));
if (($l44)) { goto B422; }
$l43 = ((F292::run($l4, 24, 2304671213)) & 0xFFFFFFFF);
$l7 = $l43;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\__storeI64($l7 + 7, 0);
namespace\__storeI64($l7, 0);
namespace\__storeI32((($l7 + 16) & 0xFFFFFFFF), 4294967295);
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
if ((($l4 !== 0))) { continue 1; }
break;
}
B422:
$l45 = ($l37 & 0xFFFFFFFF);
$l46 = ($l45 + 4294967295) & 0xFFFFFFFF;
$l9 = ($l41 + (namespace\__mul32((namespace\__mul32((((($l30 & 0xFFFFFFFF)) - $l33) & 0xFFFFFFFF), $l46)), 24))) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 !== $l4))) { goto B450; }
$l47 = (($l45 * 24) & 0xFFFFFFFF);
$l48 = ($l47 + 4294967272) & 0xFFFFFFFF;
$l49 = ($l41 + $l47) & 0xFFFFFFFF;
$l6 = 1;
goto B447;
B450:
$t89 = namespace\__loadI64($l36 + 32);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t89 ^ \PHP_INT_MIN)))) { goto B459; }
$l7 = ((namespace\__loadI32($l36 + 24)) + $l1) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l7));
$l38 = (namespace\__loadI64($l7 + 8));
$l8 = ($l41 + $l1) & 0xFFFFFFFF;
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l8 + 8, $l38);
namespace\__storeI64($l8, $l6);
B459:
$t95 = namespace\__loadI64($l40 + 56);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t95 ^ \PHP_INT_MIN)))) { goto B475; }
$l7 = ((namespace\__loadI32($l40 + 48)) + $l1) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l7));
$l38 = (namespace\__loadI64($l7 + 8));
$l8 = ($l9 + $l1) & 0xFFFFFFFF;
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l8 + 8, $l38);
namespace\__storeI64($l8, $l6);
B475:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B447:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 !== $l35))) { goto B500; }
$l50 = 0;
$l8 = $l43;
goto B499;
B500:
$l51 = ($l32 + (namespace\__mul32(((((\is_int($v64 = $l6 + $l31) ? $v64 : namespace\__add64($l6, $l31))) & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
$l52 = ($l51 + 4294967224) & 0xFFFFFFFF;
$l53 = ($l51 + 4294967232) & 0xFFFFFFFF;
$l4 = 0;
$l1 = 4294967272;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === $l4))) { goto B498; }
$l10 = 4294967295;
$l5 = 0;
$l16 = 0.0;
$l11 = 0.0;
$l9 = 0;
$l8 = 0;
$l33 = 0;
$l34 = 0;
$l54 = 4294967295;
if (($addr = $l53) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l4 ^ \PHP_INT_MIN) < ($t103 ^ \PHP_INT_MIN)))) { goto B525; }
if (($addr = $l52) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l1) & 0xFFFFFFFF;
$l55 = (namespace\__loadI32((($l7 + 44) & 0xFFFFFFFF)));
$l54 = (namespace\__loadI32((($l7 + 40) & 0xFFFFFFFF)));
$l56 = (namespace\__loadI328U((($l7 + 39) & 0xFFFFFFFF)));
$l34 = (namespace\__loadI328U((($l7 + 38) & 0xFFFFFFFF)));
$l33 = (namespace\__loadI328U((($l7 + 37) & 0xFFFFFFFF)));
$l8 = (namespace\__loadI328U((($l7 + 36) & 0xFFFFFFFF)));
$l9 = (namespace\__loadI32((($l7 + 32) & 0xFFFFFFFF)));
$l11 = (namespace\__loadF64((($l7 + 24) & 0xFFFFFFFF)));
B525:
namespace\__storeI32($l3 + 172, $l55);
namespace\__storeI32($l3 + 168, $l54);
namespace\__storeI328($l3 + 167, $l56);
namespace\__storeI328($l3 + 166, $l34);
namespace\__storeI328($l3 + 165, $l33);
namespace\__storeI328($l3 + 164, $l8);
namespace\__storeI32($l3 + 160, $l9);
namespace\__storeF64($l3 + 152, $l11);
$l9 = 0;
$l33 = 0;
$l34 = 0;
$t114 = namespace\__loadI64((($l51 + 32) & 0xFFFFFFFF));
if ((!(($l4 ^ \PHP_INT_MIN) < ($t114 ^ \PHP_INT_MIN)))) { goto B561; }
$l7 = ((namespace\__loadI32((($l51 + 24) & 0xFFFFFFFF))) + $l1) & 0xFFFFFFFF;
$l57 = (namespace\__loadI32((($l7 + 44) & 0xFFFFFFFF)));
$l10 = (namespace\__loadI32((($l7 + 40) & 0xFFFFFFFF)));
$l58 = (namespace\__loadI328U((($l7 + 39) & 0xFFFFFFFF)));
$l34 = (namespace\__loadI328U((($l7 + 38) & 0xFFFFFFFF)));
$l33 = (namespace\__loadI328U((($l7 + 37) & 0xFFFFFFFF)));
$l9 = (namespace\__loadI328U((($l7 + 36) & 0xFFFFFFFF)));
$l5 = (namespace\__loadI32((($l7 + 32) & 0xFFFFFFFF)));
$l16 = (namespace\__loadF64((($l7 + 24) & 0xFFFFFFFF)));
B561:
namespace\__storeI32($l3 + 684, $l57);
namespace\__storeI32($l3 + 680, $l10);
namespace\__storeI328($l3 + 679, $l58);
namespace\__storeI328($l3 + 678, $l34);
namespace\__storeI328($l3 + 677, $l33);
namespace\__storeI328($l3 + 676, $l9);
namespace\__storeI32($l3 + 672, $l5);
namespace\__storeF64($l3 + 664, $l16);
if (((($l8 & 255) !== 1))) { goto B593; }
$l7 = ($l3 + 152) & 0xFFFFFFFF;
goto B592;
B593:
if (((($l9 & 255) !== 1))) { goto B599; }
$l7 = ($l3 + 664) & 0xFFFFFFFF;
goto B592;
B599:
$t127 = F2499::run(($l3 + 664) & 0xFFFFFFFF, ($l3 + 152) & 0xFFFFFFFF);
$l7 = ((($t127 >= 0x80000000 ? $t127 - 0x100000000 : $t127) > namespace\__s32(0))) ? (($l3 + 664) & 0xFFFFFFFF) : (($l3 + 152) & 0xFFFFFFFF);
B592:
$l8 = ($l49 + $l1) & 0xFFFFFFFF;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l8 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l8 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B499:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l50 === $l35))) { goto B626; }
$l1 = ($l32 + (namespace\__mul32(((((\is_int($v64 = $l50 + $l31) ? $v64 : namespace\__add64($l50, $l31))) & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64((($l1 + 80) & 0xFFFFFFFF)));
$l4 = ((($l6 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN))) ? $l6 : $l37;
$t133 = namespace\__loadI32((($l1 + 72) & 0xFFFFFFFF));
$l1 = (($l6 === 0)) ? 1298688 : $t133;
$l7 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B625; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l38 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l7 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
namespace\__storeI64($l7 + 8, $l38);
namespace\__storeI64($l7, $l6);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B626:
$l53 = ($l41 + 4294967272) & 0xFFFFFFFF;
$l59 = ($l35 & 0xFFFFFFFF);
$l32 = (namespace\__loadI328U($l40 + 97));
$l52 = (namespace\__loadI328U($l36 + 96));
$l38 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l35 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B670; }
$l36 = ($l43 + 4294967272) & 0xFFFFFFFF;
$l38 = 0;
$l8 = 0;
goto B669;
B670:
$l60 = (\is_int($v64 = $l38 * $l37) ? $v64 : namespace\__mul64($l38, $l37));
$l50 = (\is_int($v64 = $l38 + 1) ? $v64 : namespace\__add64($l38, 1));
$l31 = namespace\__mul64(((\is_int($v64 = $l38 + 4294967295) ? $v64 : namespace\__add64($l38, 4294967295))), $l37);
$l61 = (\is_int($v64 = $l38 * $l27) ? $v64 : namespace\__mul64($l38, $l27));
$l62 = (\is_int($v64 = $l61 + 4294967295) ? $v64 : namespace\__add64($l61, 4294967295));
$l63 = ((int)(($l38 === $l35))) & $l32;
$l9 = (int)(($l38 === 0));
$l47 = $l9 & $l52;
$l4 = 0;
$l64 = ((($l38 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l53 + (namespace\__mul32((($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = $l4;
if ((($l27 === $l6))) { goto B667; }
$l4 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
if (((((F2500::run($l1)) & 1) === 0))) { continue 1; }
break;
}
if (($addr = $l1 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l48 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l1 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l65 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l10 = 4294967295;
$l5 = 0;
$l11 = 0.0;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (F1557::run((\unpack('e', $__bloodpdfEngineM, $addr)[1])));
if (((((int)(($l6 === 0))) === 0))) { goto B717; }
$l33 = 0;
$l26 = 0.0;
$l34 = 0;
$l54 = 0;
$l51 = 0;
$l49 = 4294967295;
goto B716;
B717:
$l7 = ($l41 + (namespace\__mul32(((((\is_int($v64 = $l62 + $l6) ? $v64 : namespace\__add64($l62, $l6))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l66 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l49 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l67 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l51 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l54 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l34 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l33 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l26 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
B716:
namespace\__storeI32($l3 + 660, $l66);
namespace\__storeI32($l3 + 656, $l49);
namespace\__storeI328($l3 + 655, $l67);
namespace\__storeI328($l3 + 654, $l51);
namespace\__storeI328($l3 + 653, $l54);
namespace\__storeI328($l3 + 652, $l34);
namespace\__storeI32($l3 + 648, $l33);
namespace\__storeF64($l3 + 640, $l26);
if ((($l9 === 0))) { goto B763; }
$l33 = 0;
$l34 = 0;
$l54 = 0;
goto B762;
B763:
$l7 = ($l43 + (namespace\__mul32(((((\is_int($v64 = $l6 + $l31) ? $v64 : namespace\__add64($l6, $l31))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l68 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l69 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l33 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l34 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l54 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
B762:
namespace\__storeI32($l3 + 636, $l68);
namespace\__storeI32($l3 + 632, $l10);
namespace\__storeI328($l3 + 631, $l69);
namespace\__storeI328($l3 + 630, $l5);
namespace\__storeI328($l3 + 629, $l33);
namespace\__storeI328($l3 + 628, $l34);
namespace\__storeI32($l3 + 624, $l54);
namespace\__storeF64($l3 + 616, $l11);
$l11 = 0.0;
$l10 = 0;
$l5 = 4294967295;
$l33 = 4294967295;
$l34 = 0;
$l54 = 0;
$l51 = 0;
$l49 = 0;
$l26 = 0.0;
$l36 = (int)(!(($l38 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)));
if (($l36)) { goto B814; }
$l7 = ($l43 + (namespace\__mul32(((((\is_int($v64 = $l6 + $l60) ? $v64 : namespace\__add64($l6, $l60))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l70 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l33 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l71 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l34 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l54 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l51 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l49 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l26 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
B814:
namespace\__storeI32($l3 + 612, $l70);
namespace\__storeI32($l3 + 608, $l33);
namespace\__storeI328($l3 + 607, $l71);
namespace\__storeI328($l3 + 606, $l34);
namespace\__storeI328($l3 + 605, $l54);
namespace\__storeI328($l3 + 604, $l51);
namespace\__storeI32($l3 + 600, $l49);
namespace\__storeF64($l3 + 592, $l26);
F2501::run(($l3 + 576) & 0xFFFFFFFF, ($l3 + 640) & 0xFFFFFFFF, $l1, ($l3 + 616) & 0xFFFFFFFF, ($l3 + 592) & 0xFFFFFFFF, 1, 0, 0);
if (($addr = $l3 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l26 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 576) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l51 = (\ord($__bloodpdfEngineM[$addr]));
if (((($l4 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B860; }
$l33 = 0;
$l34 = 0;
$l54 = 0;
goto B859;
B860:
$l7 = ($l41 + (namespace\__mul32(((((\is_int($v64 = $l4 + $l61) ? $v64 : namespace\__add64($l4, $l61))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l72 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l73 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l33 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l34 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l54 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
B859:
namespace\__storeI32($l3 + 572, $l72);
namespace\__storeI32($l3 + 568, $l5);
namespace\__storeI328($l3 + 567, $l73);
namespace\__storeI328($l3 + 566, $l10);
namespace\__storeI328($l3 + 565, $l33);
namespace\__storeI328($l3 + 564, $l34);
namespace\__storeI32($l3 + 560, $l54);
namespace\__storeF64($l3 + 552, $l11);
$l11 = 0.0;
$l10 = 0;
$l5 = 4294967295;
if ((($l9 === 0))) { goto B906; }
$l33 = 4294967295;
$l34 = 0;
$l54 = 0;
$l49 = 0;
$l40 = 0;
$l13 = 0.0;
goto B905;
B906:
$l7 = ($l43 + (namespace\__mul32(((((\is_int($v64 = $l4 + $l31) ? $v64 : namespace\__add64($l4, $l31))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l74 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l33 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l75 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l34 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l54 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l49 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l40 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
B905:
namespace\__storeI32($l3 + 548, $l74);
namespace\__storeI32($l3 + 544, $l33);
namespace\__storeI328($l3 + 543, $l75);
namespace\__storeI328($l3 + 542, $l34);
namespace\__storeI328($l3 + 541, $l54);
namespace\__storeI328($l3 + 540, $l49);
namespace\__storeI32($l3 + 536, $l40);
namespace\__storeF64($l3 + 528, $l13);
$l33 = 0;
$l34 = 0;
$l54 = 0;
if (($l36)) { goto B954; }
$l7 = ($l43 + (namespace\__mul32(((((\is_int($v64 = $l4 + $l60) ? $v64 : namespace\__add64($l4, $l60))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l76 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l77 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l33 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l34 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l54 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
B954:
namespace\__storeI32($l3 + 524, $l76);
namespace\__storeI32($l3 + 520, $l5);
namespace\__storeI328($l3 + 519, $l77);
namespace\__storeI328($l3 + 518, $l10);
namespace\__storeI328($l3 + 517, $l33);
namespace\__storeI328($l3 + 516, $l34);
namespace\__storeI32($l3 + 512, $l54);
namespace\__storeF64($l3 + 504, $l11);
F2501::run(($l3 + 488) & 0xFFFFFFFF, $l1, ($l3 + 552) & 0xFFFFFFFF, ($l3 + 528) & 0xFFFFFFFF, ($l3 + 504) & 0xFFFFFFFF, 1, 1, 0);
if (($addr = $l3 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 488) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\ord($__bloodpdfEngineM[$addr]));
if (((((int)(($l26 > (0.0)))) === 0))) { goto B999; }
$l11 = (namespace\__loadF64((($l39 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) + ($l26 * (-0.5));
goto B998;
B999:
$l11 = (namespace\__loadF64((($l39 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B998:
$l11 = (namespace\f1590($l11));
if (((((int)(($l13 > (0.0)))) === 0))) { goto B1012; }
$l14 = (namespace\__loadF64((($l39 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) + ($l13 * (-0.5));
goto B1011;
B1012:
$l14 = (namespace\__loadF64((($l39 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1011:
$l15 = $l26 + $l11;
$l7 = $l51 & 1;
$l26 = (namespace\f1590($l14));
$l13 = $l13 + $l26;
$l1 = $l1 & 1;
$l10 = (int)(($l19 > $l18));
$l14 = ($l10) ? (($l7) ? $l15 : $l11) : (($l1) ? $l13 : $l26);
$l11 = ($l10) ? (($l1) ? $l26 : $l13) : (($l7) ? $l11 : $l15);
if ((($l14 <= ($l11 + (0.001))))) { continue 1; }
if (($addr = $l3 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l38 ^ \PHP_INT_MIN) < ($t215 ^ \PHP_INT_MIN)))) { goto B668; }
$l13 = $l16 * (0.5);
$l1 = (int)(($l16 > (1.0)));
if (($l47 & $l1)) { goto B1039; }
if (($addr = $l3 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l26 = (namespace\f1590((namespace\__loadF64((($l7 + $l64) & 0xFFFFFFFF))) - $l13));
if (((($l63 & $l1) === 0))) { goto B1038; }
$l16 = (namespace\f1590($l13));
if ((($l16 < (0.75)))) { goto B1052; }
if ((($l16 != $l16))) { goto B1052; }
if ((($l16 != (0.75)))) { goto B1051; }
B1052:
$l16 = 0.75;
B1051:
$l26 = (namespace\f1590((namespace\__loadF64((($l7 + (($l59 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))))) - $l16;
goto B1038;
B1039:
$l16 = (namespace\f1590($l13));
if ((($l16 < (0.75)))) { goto B1070; }
if ((($l16 != $l16))) { goto B1070; }
if ((($l16 != (0.75)))) { goto B1069; }
B1070:
$l16 = 0.75;
B1069:
$l26 = (namespace\f1590((namespace\__loadF64((namespace\__loadI32($l3 + 184))))));
B1038:
namespace\__storeI3216($l3 + 485, 0);
namespace\__storeI328($l3 + 484, $l48);
namespace\__storeI32($l3 + 480, $l65);
namespace\__storeF64($l3 + 472, $l16);
namespace\__storeF64($l3 + 272, $l16);
namespace\__storeF64($l3 + 248, $l11);
namespace\__storeF64($l3 + 264, $l14 - $l11);
namespace\__storeF64($l3 + 256, $l26);
$l16 = $l26 + ($l16 * (0.5));
F2344::run($l0, ($l3 + 472) & 0xFFFFFFFF, ($l3 + 248) & 0xFFFFFFFF, $l11, $l16, $l14, $l16);
continue 1;
}
B669:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l38 === $l35))) { goto B1103; }
$l31 = (\is_int($v64 = $l38 + 1) ? $v64 : namespace\__add64($l38, 1));
$l78 = (\is_int($v64 = $l31 * $l37) ? $v64 : namespace\__mul64($l31, $l37));
$l79 = (\is_int($v64 = $l38 * $l27) ? $v64 : namespace\__mul64($l38, $l27));
$l60 = (\is_int($v64 = $l79 + 4294967295) ? $v64 : namespace\__add64($l79, 4294967295));
$l62 = namespace\__mul64(((\is_int($v64 = $l38 + 4294967295) ? $v64 : namespace\__add64($l38, 4294967295))), $l37);
$l40 = (int)(($l38 === 0));
$l9 = $l40 & $l52;
$l80 = (\is_int($v64 = $l31 * $l27) ? $v64 : namespace\__mul64($l31, $l27));
$l61 = (\is_int($v64 = $l80 + 4294967295) ? $v64 : namespace\__add64($l80, 4294967295));
$l10 = ((int)(($l31 === $l35))) & $l32;
$l63 = ($l31 & 0xFFFFFFFF);
$l65 = ($l38 & 0xFFFFFFFF);
$l6 = 0;
goto B1102;
B1103:
if (($l44)) { goto B1121; }
namespace\f85($l43);
B1121:
if (($l42)) { goto B1126; }
namespace\f85($l41);
B1126:
if ((((namespace\__loadI64($l3 + 200)) === 0))) { continue 5; }
namespace\f85((namespace\__loadI6432U($l3 + 184)));
continue 5;
B1102:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l36 + (namespace\__mul32((($l8 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = $l6;
if ((($l37 === $l4))) { goto B1138; }
$l6 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
if (((((F2500::run($l1)) & 1) === 0))) { continue 1; }
break;
}
$l7 = (namespace\__loadI32($l1 + 8));
$l33 = (namespace\__loadI328U($l1 + 12));
$l16 = (namespace\__loadF64($l1));
$l5 = 0;
namespace\__storeI3216($l3 + 469, 0);
namespace\__storeI328($l3 + 468, $l33);
namespace\__storeI32($l3 + 464, $l7);
$l13 = (F1557::run($l16));
namespace\__storeF64($l3 + 456, $l13);
$l16 = 0.0;
$l33 = 4294967295;
if ((($l40 === 0))) { goto B1175; }
$l34 = 4294967295;
$l54 = 0;
$l51 = 0;
$l49 = 0;
$l53 = 0;
$l11 = 0.0;
goto B1174;
B1175:
$l7 = ($l43 + (namespace\__mul32(((((\is_int($v64 = $l4 + $l62) ? $v64 : namespace\__add64($l4, $l62))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l81 = (namespace\__loadI32($l7 + 20));
$l34 = (namespace\__loadI32($l7 + 16));
$l82 = (namespace\__loadI328U($l7 + 15));
$l54 = (namespace\__loadI328U($l7 + 14));
$l51 = (namespace\__loadI328U($l7 + 13));
$l49 = (namespace\__loadI328U($l7 + 12));
$l53 = (namespace\__loadI32($l7 + 8));
$l11 = (namespace\__loadF64($l7));
B1174:
namespace\__storeI32($l3 + 452, $l81);
namespace\__storeI32($l3 + 448, $l34);
namespace\__storeI328($l3 + 447, $l82);
namespace\__storeI328($l3 + 446, $l54);
namespace\__storeI328($l3 + 445, $l51);
namespace\__storeI328($l3 + 444, $l49);
namespace\__storeI32($l3 + 440, $l53);
namespace\__storeF64($l3 + 432, $l11);
$l47 = (int)(($l4 === 0));
if ((($l47 === 0))) { goto B1213; }
$l34 = 0;
$l54 = 0;
$l51 = 0;
goto B1212;
B1213:
$l7 = ($l41 + (namespace\__mul32(((((\is_int($v64 = $l60 + $l4) ? $v64 : namespace\__add64($l60, $l4))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l83 = (namespace\__loadI32($l7 + 20));
$l33 = (namespace\__loadI32($l7 + 16));
$l84 = (namespace\__loadI328U($l7 + 15));
$l5 = (namespace\__loadI328U($l7 + 14));
$l34 = (namespace\__loadI328U($l7 + 13));
$l54 = (namespace\__loadI328U($l7 + 12));
$l51 = (namespace\__loadI32($l7 + 8));
$l16 = (namespace\__loadF64($l7));
B1212:
namespace\__storeI32($l3 + 428, $l83);
namespace\__storeI32($l3 + 424, $l33);
namespace\__storeI328($l3 + 423, $l84);
namespace\__storeI328($l3 + 422, $l5);
namespace\__storeI328($l3 + 421, $l34);
namespace\__storeI328($l3 + 420, $l54);
namespace\__storeI32($l3 + 416, $l51);
namespace\__storeF64($l3 + 408, $l16);
$l16 = 0.0;
$l5 = 0;
$l33 = 4294967295;
$l34 = 4294967295;
$l54 = 0;
$l51 = 0;
$l49 = 0;
$l53 = 0;
$l11 = 0.0;
$l48 = (int)(!(($l4 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)));
if (($l48)) { goto B1257; }
$l7 = ($l41 + (namespace\__mul32(((((\is_int($v64 = $l4 + $l79) ? $v64 : namespace\__add64($l4, $l79))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l85 = (namespace\__loadI32($l7 + 20));
$l34 = (namespace\__loadI32($l7 + 16));
$l86 = (namespace\__loadI328U($l7 + 15));
$l54 = (namespace\__loadI328U($l7 + 14));
$l51 = (namespace\__loadI328U($l7 + 13));
$l49 = (namespace\__loadI328U($l7 + 12));
$l53 = (namespace\__loadI32($l7 + 8));
$l11 = (namespace\__loadF64($l7));
B1257:
namespace\__storeI32($l3 + 404, $l85);
namespace\__storeI32($l3 + 400, $l34);
namespace\__storeI328($l3 + 399, $l86);
namespace\__storeI328($l3 + 398, $l54);
namespace\__storeI328($l3 + 397, $l51);
namespace\__storeI328($l3 + 396, $l49);
namespace\__storeI32($l3 + 392, $l53);
namespace\__storeF64($l3 + 384, $l11);
F2501::run(($l3 + 368) & 0xFFFFFFFF, ($l3 + 408) & 0xFFFFFFFF, ($l3 + 384) & 0xFFFFFFFF, ($l3 + 432) & 0xFFFFFFFF, $l1, 0, 0, $l9);
$l11 = (namespace\__loadF64($l3 + 376));
$l64 = (namespace\__loadI328U($l3 + 368));
if (((($l31 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B1293; }
$l34 = 0;
$l54 = 0;
$l51 = 0;
goto B1292;
B1293:
$l7 = ($l43 + (namespace\__mul32(((((\is_int($v64 = $l4 + $l78) ? $v64 : namespace\__add64($l4, $l78))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l87 = (namespace\__loadI32($l7 + 20));
$l33 = (namespace\__loadI32($l7 + 16));
$l88 = (namespace\__loadI328U($l7 + 15));
$l5 = (namespace\__loadI328U($l7 + 14));
$l34 = (namespace\__loadI328U($l7 + 13));
$l54 = (namespace\__loadI328U($l7 + 12));
$l51 = (namespace\__loadI32($l7 + 8));
$l16 = (namespace\__loadF64($l7));
B1292:
namespace\__storeI32($l3 + 364, $l87);
namespace\__storeI32($l3 + 360, $l33);
namespace\__storeI328($l3 + 359, $l88);
namespace\__storeI328($l3 + 358, $l5);
namespace\__storeI328($l3 + 357, $l34);
namespace\__storeI328($l3 + 356, $l54);
namespace\__storeI32($l3 + 352, $l51);
namespace\__storeF64($l3 + 344, $l16);
$l16 = 0.0;
$l5 = 0;
$l33 = 4294967295;
if ((($l47 === 0))) { goto B1331; }
$l34 = 4294967295;
$l54 = 0;
$l51 = 0;
$l49 = 0;
$l53 = 0;
$l26 = 0.0;
goto B1330;
B1331:
$l7 = ($l41 + (namespace\__mul32(((((\is_int($v64 = $l61 + $l4) ? $v64 : namespace\__add64($l61, $l4))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l89 = (namespace\__loadI32($l7 + 20));
$l34 = (namespace\__loadI32($l7 + 16));
$l90 = (namespace\__loadI328U($l7 + 15));
$l54 = (namespace\__loadI328U($l7 + 14));
$l51 = (namespace\__loadI328U($l7 + 13));
$l49 = (namespace\__loadI328U($l7 + 12));
$l53 = (namespace\__loadI32($l7 + 8));
$l26 = (namespace\__loadF64($l7));
B1330:
namespace\__storeI32($l3 + 340, $l89);
namespace\__storeI32($l3 + 336, $l34);
namespace\__storeI328($l3 + 335, $l90);
namespace\__storeI328($l3 + 334, $l54);
namespace\__storeI328($l3 + 333, $l51);
namespace\__storeI328($l3 + 332, $l49);
namespace\__storeI32($l3 + 328, $l53);
namespace\__storeF64($l3 + 320, $l26);
$l34 = 0;
$l54 = 0;
$l51 = 0;
if (($l48)) { goto B1371; }
$l7 = ($l41 + (namespace\__mul32(((((\is_int($v64 = $l4 + $l80) ? $v64 : namespace\__add64($l4, $l80))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l91 = (namespace\__loadI32($l7 + 20));
$l33 = (namespace\__loadI32($l7 + 16));
$l92 = (namespace\__loadI328U($l7 + 15));
$l5 = (namespace\__loadI328U($l7 + 14));
$l34 = (namespace\__loadI328U($l7 + 13));
$l54 = (namespace\__loadI328U($l7 + 12));
$l51 = (namespace\__loadI32($l7 + 8));
$l16 = (namespace\__loadF64($l7));
B1371:
namespace\__storeI32($l3 + 316, $l91);
namespace\__storeI32($l3 + 312, $l33);
namespace\__storeI328($l3 + 311, $l92);
namespace\__storeI328($l3 + 310, $l5);
namespace\__storeI328($l3 + 309, $l34);
namespace\__storeI328($l3 + 308, $l54);
namespace\__storeI32($l3 + 304, $l51);
namespace\__storeF64($l3 + 296, $l16);
F2501::run(($l3 + 280) & 0xFFFFFFFF, ($l3 + 320) & 0xFFFFFFFF, ($l3 + 296) & 0xFFFFFFFF, $l1, ($l3 + 344) & 0xFFFFFFFF, 0, 1, $l10);
$l26 = (namespace\__loadF64($l3 + 288));
$l7 = (namespace\__loadI328U($l3 + 280));
if ((($l9 === 0))) { goto B1407; }
$l50 = (namespace\__loadI64($l3 + 192));
if ((($l50 === 0))) { goto B1405; }
$l1 = (namespace\__loadI32($l3 + 184));
$l16 = (namespace\f1590((namespace\__loadF64($l1))));
goto B1406;
B1407:
$l50 = (namespace\__loadI64($l3 + 192));
if (((((int)(($l11 > (0.0)))) === 0))) { goto B1424; }
if ((!(($l38 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B1143; }
$l1 = (namespace\__loadI32($l3 + 184));
$l16 = (namespace\__loadF64((($l1 + (($l65 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) + ($l11 * (-0.5));
goto B1423;
B1424:
if ((!(($l38 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B1142; }
$l1 = (namespace\__loadI32($l3 + 184));
$l16 = (namespace\__loadF64((($l1 + (($l65 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1423:
$l16 = (namespace\f1590($l16));
$l16 = ($l64 & 1) ? $l16 : ($l11 + $l16);
B1406:
if ((($l10 === 0))) { goto B1447; }
if ((!(($l35 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B1141; }
$l11 = (namespace\f1590((namespace\__loadF64((($l1 + (($l59 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)))));
goto B1446;
B1447:
if (((((int)(($l26 > (0.0)))) === 0))) { goto B1458; }
if ((!(($l31 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B1140; }
$l11 = (namespace\__loadF64((($l1 + (($l63 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) + ($l26 * (-0.5));
goto B1457;
B1458:
if ((!(($l31 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B1139; }
$l11 = (namespace\__loadF64((($l1 + (($l63 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1457:
$l11 = (namespace\f1590($l11));
$l11 = ($l7 & 1) ? ($l26 + $l11) : $l11;
B1446:
if ((($l11 <= ($l16 + (0.001))))) { continue 1; }
$l26 = (namespace\__loadF64((($l39 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
namespace\__storeF64($l3 + 240, $l11 - $l16);
namespace\__storeF64($l3 + 232, $l13);
namespace\__storeF64($l3 + 224, $l16);
$l13 = $l13 * (0.5);
$l26 = (namespace\f1590($l26 - $l13));
namespace\__storeF64($l3 + 216, $l26);
$l26 = $l13 + $l26;
F2344::run($l0, ($l3 + 456) & 0xFFFFFFFF, ($l3 + 216) & 0xFFFFFFFF, $l26, $l16, $l26, $l11);
continue 1;
B1405:
break;
}
namespace\f48(1152335606, 739);
namespace\__trap();
B1143:
namespace\f48(1152335606, 749);
namespace\__trap();
B1142:
namespace\f48(1152335606, 756);
namespace\__trap();
B1141:
namespace\f48(1152335606, 769);
namespace\__trap();
B1140:
namespace\f48(1152335606, 779);
namespace\__trap();
B1139:
namespace\f48(1152335606, 788);
namespace\__trap();
B1138:
$l8 = ($l8 + $l45) & 0xFFFFFFFF;
$l38 = $l31;
continue 1;
}
B668:
namespace\f48(1152335606, 495);
namespace\__trap();
B667:
$l8 = ($l8 + $l46) & 0xFFFFFFFF;
$l38 = $l50;
continue 1;
}
B625:
$l8 = ($l8 + $l47) & 0xFFFFFFFF;
$l50 = (\is_int($v64 = $l50 + 1) ? $v64 : namespace\__add64($l50, 1));
continue 1;
}
B498:
$l49 = ($l49 + $l48) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
}
B416:
break;
}
namespace\f45(1152335606, 80);
namespace\__trap();
B259:
namespace\f45(1152335606, 72);
namespace\__trap();
B258:
namespace\f48(1152335606, 64);
namespace\__trap();
B257:
namespace\f48(1152335606, 56);
namespace\__trap();
B256:
namespace\f45(1152335606, 47);
namespace\__trap();
B255:
namespace\f45(1152335606, 1);
namespace\__trap();
B254:
$t334 = namespace\__loadI32($l2);
$t335 = namespace\__loadI64($l2 + 8);
$t336 = namespace\__loadI64($l2 + 16);
F1830::run($t334, $t335, $t336);
namespace\__zero24($l2);
B247:
$__bloodpdfEngineG0 = ($l3 + 688) & 0xFFFFFFFF;
}
}
