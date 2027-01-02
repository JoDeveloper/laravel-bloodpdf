<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1844 {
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
$l93 = 0;
$l3 = ($__bloodpdfEngineG0 - 688) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l1 + 8));
if ((($l4 === 0))) { goto B94; }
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
if ((($l4 === 0))) { goto B111; }
namespace\__copy($__bloodpdfEngineM, ($l3 + 56) & 0xFFFFFFFF, $l1, 96);
F1867::run(($l3 + 664) & 0xFFFFFFFF, $l10);
F1867::run(($l3 + 640) & 0xFFFFFFFF, $l9);
F1867::run(($l3 + 616) & 0xFFFFFFFF, $l8);
F1867::run(($l3 + 592) & 0xFFFFFFFF, $l7);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $l11 + $t6;
if (($addr = $l3 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l14 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (((((int)(($l14 > (0.0)))) === 0))) { goto B131; }
$t10 = namespace\f1665($l12 + ($l14 * (-0.5)));
$l15 = $l14 + $t10;
goto B130;
B131:
$l15 = (namespace\f1665($l12));
B130:
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $l16 + $t13;
if (($addr = $l3 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l18 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l19 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (((((int)(($l19 > (0.0)))) === 0))) { goto B154; }
$t17 = namespace\f1665($l17 + ($l19 * (-0.5)));
$l20 = $l19 + $t17;
goto B153;
B154:
$l20 = (namespace\f1665($l17));
B153:
$l21 = $l18 * (0.5);
$l22 = $l16 - $l21;
$l16 = (namespace\f1665((($l18 > (0.0))) ? $l22 : $l16));
$l23 = 0.0;
$l24 = $l13 * (0.5);
$l25 = $l11 - $l24;
$l11 = (namespace\f1665((($l13 > (0.0))) ? $l25 : $l11));
$l26 = $l15 - $l11;
if (((((int)(($l26 >= (0.0)))) === 0))) { goto B172; }
$l23 = $l26;
if ((($l26 != (0.0)))) { goto B172; }
$l23 = 0.0;
B172:
$l26 = $l20 - $l16;
if (((((int)(($l26 >= (0.0)))) === 0))) { goto B186; }
if ((($l26 != (0.0)))) { goto B185; }
B186:
$l26 = 0.0;
B185:
namespace\__storeF64($l3 + 272, $l18);
namespace\__storeF64($l3 + 264, $l23);
$l18 = (namespace\f1665($l22));
namespace\__storeF64($l3 + 256, $l18);
namespace\__storeF64($l3 + 248, $l11);
$l18 = $l21 + $l18;
F2418::run($l0, ($l3 + 664) & 0xFFFFFFFF, ($l3 + 248) & 0xFFFFFFFF, $l11, $l18, $l15, $l18);
namespace\__storeF64($l3 + 240, $l19);
namespace\__storeF64($l3 + 232, $l23);
$l18 = $l19 * (0.5);
$l19 = (namespace\f1665($l17 - $l18));
namespace\__storeF64($l3 + 224, $l19);
namespace\__storeF64($l3 + 216, $l11);
$l18 = $l19 + $l18;
F2418::run($l0, ($l3 + 616) & 0xFFFFFFFF, ($l3 + 216) & 0xFFFFFFFF, $l11, $l18, $l15, $l18);
namespace\__storeF64($l3 + 208, $l26);
namespace\__storeF64($l3 + 200, $l13);
namespace\__storeF64($l3 + 192, $l16);
$l11 = (namespace\f1665($l25));
namespace\__storeF64($l3 + 184, $l11);
$l11 = $l24 + $l11;
F2418::run($l0, ($l3 + 592) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF, $l11, $l16, $l11, $l20);
namespace\__storeF64($l3 + 176, $l26);
namespace\__storeF64($l3 + 168, $l14);
namespace\__storeF64($l3 + 160, $l16);
$l11 = $l14 * (0.5);
$l26 = (namespace\f1665($l12 - $l11));
namespace\__storeF64($l3 + 152, $l26);
$l11 = $l26 + $l11;
F2418::run($l0, ($l3 + 640) & 0xFFFFFFFF, ($l3 + 152) & 0xFFFFFFFF, $l11, $l16, $l11, $l20);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l1 = ($l1 + 96) & 0xFFFFFFFF;
continue 1;
}
B111:
$l27 = (namespace\__loadI64(0 + 1299352));
$l4 = $l27 & 4294967295;
$l27 = ((($l4 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1)))) | ($l27 & -4294967296);
namespace\__storeI64(0 + 1299352, $l27);
if ((($l6 === 0))) { goto B239; }
namespace\f80($l5);
$l27 = (namespace\__loadI64(0 + 1299352));
B239:
namespace\__storeI64(0 + 1299352, ($l27 & -4294967296) | $l4);
B94:
$l28 = (namespace\__loadI64($l2 + 8));
if ((($l28 === 0))) { goto B248; }
$l29 = (\is_int($v64 = $l28 + -1) ? $v64 : namespace\__add64($l28, -1));
$l30 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l31 = $l30;
if ((!(($l31 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B255; }
$l32 = (namespace\__loadI32($l2));
$l33 = ($l31 & 0xFFFFFFFF);
$l34 = (($l33 * 120) & 0xFFFFFFFF);
$l7 = $l34;
$l30 = $l31;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 !== $l30))) { goto B275; }
$l35 = $l29;
$l30 = $l28;
goto B272;
B275:
$l9 = 0;
$l1 = ($l32 + $l7) & 0xFFFFFFFF;
$l4 = (namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF)));
$t38 = namespace\__loadI64((($l1 + 128) & 0xFFFFFFFF));
if ((($l4 !== $t38))) { goto B283; }
if ((($l4 === 0))) { goto B283; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = (namespace\__loadI32((($l1 + 120) & 0xFFFFFFFF)));
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (((((int)(((\abs(($t42 - $t44))) < (0.5)))) === 0))) { goto B283; }
$l5 = ((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t46 = namespace\__loadF64((((($l8 + $l5) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$t47 = namespace\__loadF64((((($l10 + $l5) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
if (((((int)(((\abs(($t46 - $t47))) < (0.5)))) === 0))) { goto B283; }
$l9 = 1;
B283:
$t49 = namespace\__loadF64((($l1 + 224) & 0xFFFFFFFF));
$t50 = namespace\__loadF64((($l1 + 112) & 0xFFFFFFFF));
$l16 = \abs(($t49 - $t50));
$l8 = 1;
if ((((namespace\__loadI328U((($l1 + 98) & 0xFFFFFFFF))) !== 1))) { goto B314; }
$l8 = (namespace\__loadI328U((($l1 + 218) & 0xFFFFFFFF)));
B314:
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
if (((($l9 & ((int)(($l16 < (1.0))))) !== 1))) { goto B322; }
if (((($l8 & 1) === 0))) { goto B322; }
$l7 = ($l7 + 120) & 0xFFFFFFFF;
$t56 = namespace\__loadI328U((($l1 + 99) & 0xFFFFFFFF));
$t57 = namespace\__loadI328U((($l1 + 219) & 0xFFFFFFFF));
if (((($t56 & 255) === ($t57 & 255)))) { continue 1; }
B322:
break;
}
$l35 = (\is_int($v64 = $l30 + -1) ? $v64 : namespace\__add64($l30, -1));
B272:
$l36 = (\is_int($v64 = $l30 - $l31) ? $v64 : namespace\__sub64($l30, $l31));
if (((($l30 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B256; }
if ((($l36 === 0))) { continue 1; }
$l37 = ($l32 + ((($l33 * 120) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l38 = (namespace\__loadI64((($l37 + 8) & 0xFFFFFFFF)));
if (((($l38 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { continue 1; }
$l39 = (\is_int($v64 = $l36 + 1) ? $v64 : namespace\__add64($l36, 1));
if ((($l39 === 0))) { goto B257; }
$t64 = namespace\__loadI32($l37);
$l40 = (($l38 === 0)) ? 1299584 : $t64;
$l27 = (\is_int($v64 = $l38 + -1) ? $v64 : namespace\__add64($l38, -1));
$l18 = (namespace\__loadF64((($l40 + (((($l27 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l19 = (namespace\__loadF64($l40));
namespace\f73(($l3 + 32) & 0xFFFFFFFF, 0, 0, 0, 8, $l39, 0, 2304671213);
namespace\__storeI64($l3 + 192, 0);
namespace\__storeI32($l3 + 188, 0);
namespace\__storeI64($l3 + 200, (namespace\__loadI64($l3 + 48)));
namespace\__storeI6432($l3 + 184, (namespace\__loadI64($l3 + 32)));
$l6 = (\is_int($v64 = $l28 - $l31) ? $v64 : namespace\__sub64($l28, $l31));
$l1 = ((($l32 + $l34) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$l4 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B367; }
if ((($l6 === 0))) { goto B258; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeF64((namespace\f69(($l3 + 184) & 0xFFFFFFFF, 8, 2304671213)), $l16);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l1 = ($l1 + 120) & 0xFFFFFFFF;
continue 1;
}
B367:
if ((!(($l35 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B259; }
$l41 = ($l32 + (namespace\__mul32((($l35 & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
$l16 = (namespace\__loadF64($l41 + 112));
namespace\__storeF64((namespace\f69(($l3 + 184) & 0xFFFFFFFF, 8, 2304671213)), $l16);
namespace\f20(($l3 + 16) & 0xFFFFFFFF, $l39, 0, $l27, 0);
if (((((int)(((namespace\__loadI64($l3 + 24)) === 0))) === 0))) { goto B260; }
$l42 = 0;
$l4 = (namespace\__loadI64($l3 + 16));
$l43 = (int)(($l4 === 0));
if (($l43)) { goto B397; }
$l42 = ((F265::run($l4, 24, 2304671213)) & 0xFFFFFFFF);
$l1 = $l42;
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
B397:
namespace\f20($l3, $l36, 0, $l38, 0);
if (((((int)(((namespace\__loadI64($l3 + 8)) === 0))) === 0))) { goto B419; }
$l1 = 0;
$l44 = 0;
$l4 = (namespace\__loadI64($l3));
$l45 = (int)(($l4 === 0));
if (($l45)) { goto B425; }
$l44 = ((F265::run($l4, 24, 2304671213)) & 0xFFFFFFFF);
$l7 = $l44;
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
B425:
$l46 = ($l38 & 0xFFFFFFFF);
$l47 = ($l46 + 4294967295) & 0xFFFFFFFF;
$l9 = ($l42 + (namespace\__mul32((namespace\__mul32((((($l30 & 0xFFFFFFFF)) - $l33) & 0xFFFFFFFF), $l47)), 24))) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 !== $l4))) { goto B453; }
$l48 = (($l46 * 24) & 0xFFFFFFFF);
$l49 = ($l48 + 4294967272) & 0xFFFFFFFF;
$l50 = ($l42 + $l48) & 0xFFFFFFFF;
$l6 = 1;
goto B450;
B453:
$t89 = namespace\__loadI64($l37 + 32);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t89 ^ \PHP_INT_MIN)))) { goto B462; }
$l7 = ((namespace\__loadI32($l37 + 24)) + $l1) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l7));
$l35 = (namespace\__loadI64($l7 + 8));
$l8 = ($l42 + $l1) & 0xFFFFFFFF;
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l8 + 8, $l35);
namespace\__storeI64($l8, $l6);
B462:
$t95 = namespace\__loadI64($l41 + 56);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t95 ^ \PHP_INT_MIN)))) { goto B478; }
$l7 = ((namespace\__loadI32($l41 + 48)) + $l1) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l7));
$l35 = (namespace\__loadI64($l7 + 8));
$l8 = ($l9 + $l1) & 0xFFFFFFFF;
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l8 + 8, $l35);
namespace\__storeI64($l8, $l6);
B478:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B450:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 !== $l36))) { goto B503; }
$l39 = 0;
$l8 = $l44;
goto B502;
B503:
$l51 = ($l32 + (namespace\__mul32(((((\is_int($v64 = $l6 + $l31) ? $v64 : namespace\__add64($l6, $l31))) & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
$l52 = ($l51 + 4294967224) & 0xFFFFFFFF;
$l53 = ($l51 + 4294967232) & 0xFFFFFFFF;
$l4 = 0;
$l1 = 4294967272;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === $l4))) { goto B501; }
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
if ((!(($l4 ^ \PHP_INT_MIN) < ($t103 ^ \PHP_INT_MIN)))) { goto B528; }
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
B528:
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
if (($addr = $l51 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l4 ^ \PHP_INT_MIN) < ($t114 ^ \PHP_INT_MIN)))) { goto B564; }
if (($addr = $l51 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l1) & 0xFFFFFFFF;
$l57 = (namespace\__loadI32((($l7 + 44) & 0xFFFFFFFF)));
$l10 = (namespace\__loadI32((($l7 + 40) & 0xFFFFFFFF)));
$l58 = (namespace\__loadI328U((($l7 + 39) & 0xFFFFFFFF)));
$l34 = (namespace\__loadI328U((($l7 + 38) & 0xFFFFFFFF)));
$l33 = (namespace\__loadI328U((($l7 + 37) & 0xFFFFFFFF)));
$l9 = (namespace\__loadI328U((($l7 + 36) & 0xFFFFFFFF)));
$l5 = (namespace\__loadI32((($l7 + 32) & 0xFFFFFFFF)));
$l16 = (namespace\__loadF64((($l7 + 24) & 0xFFFFFFFF)));
B564:
namespace\__storeI32($l3 + 684, $l57);
namespace\__storeI32($l3 + 680, $l10);
namespace\__storeI328($l3 + 679, $l58);
namespace\__storeI328($l3 + 678, $l34);
namespace\__storeI328($l3 + 677, $l33);
namespace\__storeI328($l3 + 676, $l9);
namespace\__storeI32($l3 + 672, $l5);
namespace\__storeF64($l3 + 664, $l16);
if (((($l8 & 255) !== 1))) { goto B598; }
$l7 = ($l3 + 152) & 0xFFFFFFFF;
goto B597;
B598:
if (((($l9 & 255) !== 1))) { goto B604; }
$l7 = ($l3 + 664) & 0xFFFFFFFF;
goto B597;
B604:
$t127 = F2611::run(($l3 + 664) & 0xFFFFFFFF, ($l3 + 152) & 0xFFFFFFFF);
$l7 = ((($t127 >= 0x80000000 ? $t127 - 0x100000000 : $t127) > namespace\__s32(0))) ? (($l3 + 664) & 0xFFFFFFFF) : (($l3 + 152) & 0xFFFFFFFF);
B597:
$l8 = ($l50 + $l1) & 0xFFFFFFFF;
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
B502:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l39 === $l36))) { goto B631; }
$l1 = ($l32 + (namespace\__mul32(((((\is_int($v64 = $l39 + $l31) ? $v64 : namespace\__add64($l39, $l31))) & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
if (($addr = $l1 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l4 = ((($l6 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN))) ? $l6 : $l38;
if (($addr = $l1 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t133 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = (($l6 === 0)) ? 1299584 : $t133;
$l7 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B630; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l35 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l7 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
namespace\__storeI64($l7 + 8, $l35);
namespace\__storeI64($l7, $l6);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B631:
$l32 = ($l42 + 4294967272) & 0xFFFFFFFF;
$l9 = (namespace\__loadI32($l3 + 184));
$l59 = ($l9 + (((($l36 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l52 = (namespace\__loadI328U($l41 + 97));
$l37 = (namespace\__loadI328U($l37 + 96));
$l35 = 0;
$l8 = 0;
$l39 = (namespace\__loadI64($l3 + 192));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l36 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B681; }
$l41 = ($l44 + 4294967272) & 0xFFFFFFFF;
$l35 = 0;
$l8 = 0;
goto B680;
B681:
$l60 = (\is_int($v64 = $l35 * $l38) ? $v64 : namespace\__mul64($l35, $l38));
$l61 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
$l31 = namespace\__mul64(((\is_int($v64 = $l35 + 4294967295) ? $v64 : namespace\__add64($l35, 4294967295))), $l38);
$l62 = (\is_int($v64 = $l35 * $l27) ? $v64 : namespace\__mul64($l35, $l27));
$l63 = (\is_int($v64 = $l62 + 4294967295) ? $v64 : namespace\__add64($l62, 4294967295));
$l64 = ((int)(($l35 === $l36))) & $l52;
$l10 = (int)(($l35 === 0));
$l49 = $l10 & $l37;
$l65 = ($l9 + (((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l32 + (namespace\__mul32((($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = $l4;
if ((($l27 === $l6))) { goto B678; }
$l4 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
if (((((F2612::run($l1)) & 1) === 0))) { continue 1; }
break;
}
if (($addr = $l1 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l66 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l1 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l67 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l5 = 4294967295;
$l33 = 0;
$l11 = 0.0;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (F854::run((\unpack('e', $__bloodpdfEngineM, $addr)[1])));
if (((((int)(($l6 === 0))) === 0))) { goto B728; }
$l34 = 0;
$l26 = 0.0;
$l54 = 0;
$l51 = 0;
$l50 = 0;
$l53 = 4294967295;
goto B727;
B728:
$l7 = ($l42 + (namespace\__mul32(((((\is_int($v64 = $l63 + $l6) ? $v64 : namespace\__add64($l63, $l6))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l68 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l53 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l69 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l50 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l51 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l54 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l34 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l26 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
B727:
namespace\__storeI32($l3 + 660, $l68);
namespace\__storeI32($l3 + 656, $l53);
namespace\__storeI328($l3 + 655, $l69);
namespace\__storeI328($l3 + 654, $l50);
namespace\__storeI328($l3 + 653, $l51);
namespace\__storeI328($l3 + 652, $l54);
namespace\__storeI32($l3 + 648, $l34);
namespace\__storeF64($l3 + 640, $l26);
if ((($l10 === 0))) { goto B774; }
$l34 = 0;
$l54 = 0;
$l51 = 0;
goto B773;
B774:
$l7 = ($l44 + (namespace\__mul32(((((\is_int($v64 = $l6 + $l31) ? $v64 : namespace\__add64($l6, $l31))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l70 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l71 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l33 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l34 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l54 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l51 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
B773:
namespace\__storeI32($l3 + 636, $l70);
namespace\__storeI32($l3 + 632, $l5);
namespace\__storeI328($l3 + 631, $l71);
namespace\__storeI328($l3 + 630, $l33);
namespace\__storeI328($l3 + 629, $l34);
namespace\__storeI328($l3 + 628, $l54);
namespace\__storeI32($l3 + 624, $l51);
namespace\__storeF64($l3 + 616, $l11);
$l11 = 0.0;
$l5 = 0;
$l33 = 4294967295;
$l34 = 4294967295;
$l54 = 0;
$l51 = 0;
$l50 = 0;
$l53 = 0;
$l26 = 0.0;
$l41 = (int)(!(($l35 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)));
if (($l41)) { goto B825; }
$l7 = ($l44 + (namespace\__mul32(((((\is_int($v64 = $l6 + $l60) ? $v64 : namespace\__add64($l6, $l60))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l72 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l34 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l73 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l54 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l51 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l50 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l53 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l26 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
B825:
namespace\__storeI32($l3 + 612, $l72);
namespace\__storeI32($l3 + 608, $l34);
namespace\__storeI328($l3 + 607, $l73);
namespace\__storeI328($l3 + 606, $l54);
namespace\__storeI328($l3 + 605, $l51);
namespace\__storeI328($l3 + 604, $l50);
namespace\__storeI32($l3 + 600, $l53);
namespace\__storeF64($l3 + 592, $l26);
F2613::run(($l3 + 576) & 0xFFFFFFFF, ($l3 + 640) & 0xFFFFFFFF, $l1, ($l3 + 616) & 0xFFFFFFFF, ($l3 + 592) & 0xFFFFFFFF, 1, 0, 0);
if (($addr = $l3 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l26 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 576) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l50 = (\ord($__bloodpdfEngineM[$addr]));
if (((($l4 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B871; }
$l34 = 0;
$l54 = 0;
$l51 = 0;
goto B870;
B871:
$l7 = ($l42 + (namespace\__mul32(((((\is_int($v64 = $l4 + $l62) ? $v64 : namespace\__add64($l4, $l62))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l74 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l33 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l75 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l34 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l54 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l51 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
B870:
namespace\__storeI32($l3 + 572, $l74);
namespace\__storeI32($l3 + 568, $l33);
namespace\__storeI328($l3 + 567, $l75);
namespace\__storeI328($l3 + 566, $l5);
namespace\__storeI328($l3 + 565, $l34);
namespace\__storeI328($l3 + 564, $l54);
namespace\__storeI32($l3 + 560, $l51);
namespace\__storeF64($l3 + 552, $l11);
$l11 = 0.0;
$l5 = 0;
$l33 = 4294967295;
if ((($l10 === 0))) { goto B917; }
$l34 = 4294967295;
$l54 = 0;
$l51 = 0;
$l53 = 0;
$l48 = 0;
$l13 = 0.0;
goto B916;
B917:
$l7 = ($l44 + (namespace\__mul32(((((\is_int($v64 = $l4 + $l31) ? $v64 : namespace\__add64($l4, $l31))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l76 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l34 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l77 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l54 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l51 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l53 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l48 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
B916:
namespace\__storeI32($l3 + 548, $l76);
namespace\__storeI32($l3 + 544, $l34);
namespace\__storeI328($l3 + 543, $l77);
namespace\__storeI328($l3 + 542, $l54);
namespace\__storeI328($l3 + 541, $l51);
namespace\__storeI328($l3 + 540, $l53);
namespace\__storeI32($l3 + 536, $l48);
namespace\__storeF64($l3 + 528, $l13);
$l34 = 0;
$l54 = 0;
$l51 = 0;
if (($l41)) { goto B965; }
$l7 = ($l44 + (namespace\__mul32(((((\is_int($v64 = $l4 + $l60) ? $v64 : namespace\__add64($l4, $l60))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l78 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l33 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l79 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l34 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l54 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l51 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
B965:
namespace\__storeI32($l3 + 524, $l78);
namespace\__storeI32($l3 + 520, $l33);
namespace\__storeI328($l3 + 519, $l79);
namespace\__storeI328($l3 + 518, $l5);
namespace\__storeI328($l3 + 517, $l34);
namespace\__storeI328($l3 + 516, $l54);
namespace\__storeI32($l3 + 512, $l51);
namespace\__storeF64($l3 + 504, $l11);
F2613::run(($l3 + 488) & 0xFFFFFFFF, $l1, ($l3 + 552) & 0xFFFFFFFF, ($l3 + 528) & 0xFFFFFFFF, ($l3 + 504) & 0xFFFFFFFF, 1, 1, 0);
if (($addr = $l3 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 488) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\ord($__bloodpdfEngineM[$addr]));
if (((((int)(($l26 > (0.0)))) === 0))) { goto B1010; }
$l11 = (namespace\__loadF64((($l40 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) + ($l26 * (-0.5));
goto B1009;
B1010:
$l11 = (namespace\__loadF64((($l40 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1009:
$l11 = (namespace\f1665($l11));
if (((((int)(($l13 > (0.0)))) === 0))) { goto B1023; }
$l14 = (namespace\__loadF64((($l40 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) + ($l13 * (-0.5));
goto B1022;
B1023:
$l14 = (namespace\__loadF64((($l40 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1022:
$l15 = $l26 + $l11;
$l7 = $l50 & 1;
$l26 = (namespace\f1665($l14));
$l13 = $l13 + $l26;
$l1 = $l1 & 1;
$l5 = (int)(($l19 > $l18));
$l14 = ($l5) ? (($l7) ? $l15 : $l11) : (($l1) ? $l13 : $l26);
$l11 = ($l5) ? (($l1) ? $l26 : $l13) : (($l7) ? $l11 : $l15);
if ((($l14 <= ($l11 + (0.001))))) { continue 1; }
if ((!(($l35 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B679; }
$l13 = $l16 * (0.5);
$l1 = (int)(($l16 > (1.0)));
if (($l49 & $l1)) { goto B1048; }
if (($addr = $l65) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l26 = (namespace\f1665((\unpack('e', $__bloodpdfEngineM, $addr)[1]) - $l13));
if (((($l64 & $l1) === 0))) { goto B1047; }
$l16 = (namespace\f1665($l13));
if ((($l16 < (0.75)))) { goto B1059; }
if ((($l16 != $l16))) { goto B1059; }
if ((($l16 != (0.75)))) { goto B1058; }
B1059:
$l16 = 0.75;
B1058:
$l26 = (namespace\f1665((namespace\__loadF64($l59)))) - $l16;
goto B1047;
B1048:
$l16 = (namespace\f1665($l13));
if ((($l16 < (0.75)))) { goto B1077; }
if ((($l16 != $l16))) { goto B1077; }
if ((($l16 != (0.75)))) { goto B1076; }
B1077:
$l16 = 0.75;
B1076:
$l26 = (namespace\f1665((namespace\__loadF64($l9))));
B1047:
namespace\__storeI3216($l3 + 485, 0);
namespace\__storeI328($l3 + 484, $l66);
namespace\__storeI32($l3 + 480, $l67);
namespace\__storeF64($l3 + 472, $l16);
namespace\__storeF64($l3 + 272, $l16);
namespace\__storeF64($l3 + 248, $l11);
namespace\__storeF64($l3 + 264, $l14 - $l11);
namespace\__storeF64($l3 + 256, $l26);
$l16 = $l26 + ($l16 * (0.5));
F2418::run($l0, ($l3 + 472) & 0xFFFFFFFF, ($l3 + 248) & 0xFFFFFFFF, $l11, $l16, $l14, $l16);
continue 1;
}
B680:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l35 === $l36))) { goto B1109; }
$l31 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
$l62 = (\is_int($v64 = $l31 * $l38) ? $v64 : namespace\__mul64($l31, $l38));
$l80 = (\is_int($v64 = $l35 * $l27) ? $v64 : namespace\__mul64($l35, $l27));
$l61 = (\is_int($v64 = $l80 + 4294967295) ? $v64 : namespace\__add64($l80, 4294967295));
$l60 = namespace\__mul64(((\is_int($v64 = $l35 + 4294967295) ? $v64 : namespace\__add64($l35, 4294967295))), $l38);
$l48 = (int)(($l35 === 0));
$l10 = $l48 & $l37;
$l67 = ($l9 + (((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l81 = (\is_int($v64 = $l31 * $l27) ? $v64 : namespace\__mul64($l31, $l27));
$l63 = (\is_int($v64 = $l81 + 4294967295) ? $v64 : namespace\__add64($l81, 4294967295));
$l5 = ((int)(($l31 === $l36))) & $l52;
$l64 = ($l9 + (((($l31 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l6 = 0;
goto B1108;
B1109:
if (($l45)) { goto B1127; }
namespace\f80($l44);
B1127:
if (($l43)) { goto B1132; }
namespace\f80($l42);
B1132:
if ((((namespace\__loadI64($l3 + 200)) === 0))) { continue 5; }
namespace\f80($l9);
continue 5;
B1108:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l41 + (namespace\__mul32((($l8 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = $l6;
if ((($l38 === $l4))) { goto B1143; }
$l6 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
if (((((F2612::run($l1)) & 1) === 0))) { continue 1; }
break;
}
$l7 = (namespace\__loadI32($l1 + 8));
$l34 = (namespace\__loadI328U($l1 + 12));
$l16 = (namespace\__loadF64($l1));
$l33 = 0;
namespace\__storeI3216($l3 + 469, 0);
namespace\__storeI328($l3 + 468, $l34);
namespace\__storeI32($l3 + 464, $l7);
$l13 = (F854::run($l16));
namespace\__storeF64($l3 + 456, $l13);
$l16 = 0.0;
$l34 = 4294967295;
if ((($l48 === 0))) { goto B1180; }
$l54 = 4294967295;
$l51 = 0;
$l50 = 0;
$l53 = 0;
$l32 = 0;
$l11 = 0.0;
goto B1179;
B1180:
$l7 = ($l44 + (namespace\__mul32(((((\is_int($v64 = $l4 + $l60) ? $v64 : namespace\__add64($l4, $l60))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l82 = (namespace\__loadI32($l7 + 20));
$l54 = (namespace\__loadI32($l7 + 16));
$l83 = (namespace\__loadI328U($l7 + 15));
$l51 = (namespace\__loadI328U($l7 + 14));
$l50 = (namespace\__loadI328U($l7 + 13));
$l53 = (namespace\__loadI328U($l7 + 12));
$l32 = (namespace\__loadI32($l7 + 8));
$l11 = (namespace\__loadF64($l7));
B1179:
namespace\__storeI32($l3 + 452, $l82);
namespace\__storeI32($l3 + 448, $l54);
namespace\__storeI328($l3 + 447, $l83);
namespace\__storeI328($l3 + 446, $l51);
namespace\__storeI328($l3 + 445, $l50);
namespace\__storeI328($l3 + 444, $l53);
namespace\__storeI32($l3 + 440, $l32);
namespace\__storeF64($l3 + 432, $l11);
$l49 = (int)(($l4 === 0));
if ((($l49 === 0))) { goto B1218; }
$l54 = 0;
$l51 = 0;
$l50 = 0;
goto B1217;
B1218:
$l7 = ($l42 + (namespace\__mul32(((((\is_int($v64 = $l61 + $l4) ? $v64 : namespace\__add64($l61, $l4))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l84 = (namespace\__loadI32($l7 + 20));
$l34 = (namespace\__loadI32($l7 + 16));
$l85 = (namespace\__loadI328U($l7 + 15));
$l33 = (namespace\__loadI328U($l7 + 14));
$l54 = (namespace\__loadI328U($l7 + 13));
$l51 = (namespace\__loadI328U($l7 + 12));
$l50 = (namespace\__loadI32($l7 + 8));
$l16 = (namespace\__loadF64($l7));
B1217:
namespace\__storeI32($l3 + 428, $l84);
namespace\__storeI32($l3 + 424, $l34);
namespace\__storeI328($l3 + 423, $l85);
namespace\__storeI328($l3 + 422, $l33);
namespace\__storeI328($l3 + 421, $l54);
namespace\__storeI328($l3 + 420, $l51);
namespace\__storeI32($l3 + 416, $l50);
namespace\__storeF64($l3 + 408, $l16);
$l16 = 0.0;
$l33 = 0;
$l34 = 4294967295;
$l54 = 4294967295;
$l51 = 0;
$l50 = 0;
$l53 = 0;
$l32 = 0;
$l11 = 0.0;
$l66 = (int)(!(($l4 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)));
if (($l66)) { goto B1262; }
$l7 = ($l42 + (namespace\__mul32(((((\is_int($v64 = $l4 + $l80) ? $v64 : namespace\__add64($l4, $l80))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l86 = (namespace\__loadI32($l7 + 20));
$l54 = (namespace\__loadI32($l7 + 16));
$l87 = (namespace\__loadI328U($l7 + 15));
$l51 = (namespace\__loadI328U($l7 + 14));
$l50 = (namespace\__loadI328U($l7 + 13));
$l53 = (namespace\__loadI328U($l7 + 12));
$l32 = (namespace\__loadI32($l7 + 8));
$l11 = (namespace\__loadF64($l7));
B1262:
namespace\__storeI32($l3 + 404, $l86);
namespace\__storeI32($l3 + 400, $l54);
namespace\__storeI328($l3 + 399, $l87);
namespace\__storeI328($l3 + 398, $l51);
namespace\__storeI328($l3 + 397, $l50);
namespace\__storeI328($l3 + 396, $l53);
namespace\__storeI32($l3 + 392, $l32);
namespace\__storeF64($l3 + 384, $l11);
F2613::run(($l3 + 368) & 0xFFFFFFFF, ($l3 + 408) & 0xFFFFFFFF, ($l3 + 384) & 0xFFFFFFFF, ($l3 + 432) & 0xFFFFFFFF, $l1, 0, 0, $l10);
$l11 = (namespace\__loadF64($l3 + 376));
$l65 = (namespace\__loadI328U($l3 + 368));
if (((($l31 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B1298; }
$l54 = 0;
$l51 = 0;
$l50 = 0;
goto B1297;
B1298:
$l7 = ($l44 + (namespace\__mul32(((((\is_int($v64 = $l4 + $l62) ? $v64 : namespace\__add64($l4, $l62))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l88 = (namespace\__loadI32($l7 + 20));
$l34 = (namespace\__loadI32($l7 + 16));
$l89 = (namespace\__loadI328U($l7 + 15));
$l33 = (namespace\__loadI328U($l7 + 14));
$l54 = (namespace\__loadI328U($l7 + 13));
$l51 = (namespace\__loadI328U($l7 + 12));
$l50 = (namespace\__loadI32($l7 + 8));
$l16 = (namespace\__loadF64($l7));
B1297:
namespace\__storeI32($l3 + 364, $l88);
namespace\__storeI32($l3 + 360, $l34);
namespace\__storeI328($l3 + 359, $l89);
namespace\__storeI328($l3 + 358, $l33);
namespace\__storeI328($l3 + 357, $l54);
namespace\__storeI328($l3 + 356, $l51);
namespace\__storeI32($l3 + 352, $l50);
namespace\__storeF64($l3 + 344, $l16);
$l16 = 0.0;
$l33 = 0;
$l34 = 4294967295;
if ((($l49 === 0))) { goto B1336; }
$l54 = 4294967295;
$l51 = 0;
$l50 = 0;
$l53 = 0;
$l32 = 0;
$l26 = 0.0;
goto B1335;
B1336:
$l7 = ($l42 + (namespace\__mul32(((((\is_int($v64 = $l63 + $l4) ? $v64 : namespace\__add64($l63, $l4))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l90 = (namespace\__loadI32($l7 + 20));
$l54 = (namespace\__loadI32($l7 + 16));
$l91 = (namespace\__loadI328U($l7 + 15));
$l51 = (namespace\__loadI328U($l7 + 14));
$l50 = (namespace\__loadI328U($l7 + 13));
$l53 = (namespace\__loadI328U($l7 + 12));
$l32 = (namespace\__loadI32($l7 + 8));
$l26 = (namespace\__loadF64($l7));
B1335:
namespace\__storeI32($l3 + 340, $l90);
namespace\__storeI32($l3 + 336, $l54);
namespace\__storeI328($l3 + 335, $l91);
namespace\__storeI328($l3 + 334, $l51);
namespace\__storeI328($l3 + 333, $l50);
namespace\__storeI328($l3 + 332, $l53);
namespace\__storeI32($l3 + 328, $l32);
namespace\__storeF64($l3 + 320, $l26);
$l54 = 0;
$l51 = 0;
$l50 = 0;
if (($l66)) { goto B1376; }
$l7 = ($l42 + (namespace\__mul32(((((\is_int($v64 = $l4 + $l81) ? $v64 : namespace\__add64($l4, $l81))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l92 = (namespace\__loadI32($l7 + 20));
$l34 = (namespace\__loadI32($l7 + 16));
$l93 = (namespace\__loadI328U($l7 + 15));
$l33 = (namespace\__loadI328U($l7 + 14));
$l54 = (namespace\__loadI328U($l7 + 13));
$l51 = (namespace\__loadI328U($l7 + 12));
$l50 = (namespace\__loadI32($l7 + 8));
$l16 = (namespace\__loadF64($l7));
B1376:
namespace\__storeI32($l3 + 316, $l92);
namespace\__storeI32($l3 + 312, $l34);
namespace\__storeI328($l3 + 311, $l93);
namespace\__storeI328($l3 + 310, $l33);
namespace\__storeI328($l3 + 309, $l54);
namespace\__storeI328($l3 + 308, $l51);
namespace\__storeI32($l3 + 304, $l50);
namespace\__storeF64($l3 + 296, $l16);
F2613::run(($l3 + 280) & 0xFFFFFFFF, ($l3 + 320) & 0xFFFFFFFF, ($l3 + 296) & 0xFFFFFFFF, $l1, ($l3 + 344) & 0xFFFFFFFF, 0, 1, $l5);
$l26 = (namespace\__loadF64($l3 + 288));
$l1 = (namespace\__loadI328U($l3 + 280));
if ((($l10 === 0))) { goto B1412; }
if ((($l39 === 0))) { goto B1410; }
$l16 = (namespace\f1665((namespace\__loadF64($l9))));
goto B1411;
B1412:
if (((((int)(($l11 > (0.0)))) === 0))) { goto B1423; }
if ((!(($l35 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B1148; }
$l16 = (namespace\__loadF64($l67)) + ($l11 * (-0.5));
goto B1422;
B1423:
if ((!(($l35 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B1147; }
$l16 = (namespace\__loadF64($l67));
B1422:
$l16 = (namespace\f1665($l16));
$l16 = ($l65 & 1) ? $l16 : ($l11 + $l16);
B1411:
if ((($l5 === 0))) { goto B1442; }
if ((!(($l36 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B1146; }
$l11 = (namespace\f1665((namespace\__loadF64($l59))));
goto B1441;
B1442:
if (((((int)(($l26 > (0.0)))) === 0))) { goto B1453; }
if ((!(($l31 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B1145; }
$l11 = (namespace\__loadF64($l64)) + ($l26 * (-0.5));
goto B1452;
B1453:
if ((!(($l31 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B1144; }
$l11 = (namespace\__loadF64($l64));
B1452:
$l11 = (namespace\f1665($l11));
$l11 = ($l1 & 1) ? ($l26 + $l11) : $l11;
B1441:
if ((($l11 <= ($l16 + (0.001))))) { continue 1; }
$l26 = (namespace\__loadF64((($l40 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
namespace\__storeF64($l3 + 240, $l11 - $l16);
namespace\__storeF64($l3 + 232, $l13);
namespace\__storeF64($l3 + 224, $l16);
$l13 = $l13 * (0.5);
$l26 = (namespace\f1665($l26 - $l13));
namespace\__storeF64($l3 + 216, $l26);
$l26 = $l13 + $l26;
F2418::run($l0, ($l3 + 456) & 0xFFFFFFFF, ($l3 + 216) & 0xFFFFFFFF, $l26, $l16, $l26, $l11);
continue 1;
B1410:
break;
}
namespace\f48(1152335606, 739);
namespace\__trap();
B1148:
namespace\f48(1152335606, 749);
namespace\__trap();
B1147:
namespace\f48(1152335606, 756);
namespace\__trap();
B1146:
namespace\f48(1152335606, 769);
namespace\__trap();
B1145:
namespace\f48(1152335606, 779);
namespace\__trap();
B1144:
namespace\f48(1152335606, 788);
namespace\__trap();
B1143:
$l8 = ($l8 + $l46) & 0xFFFFFFFF;
$l35 = $l31;
continue 1;
}
B679:
namespace\f48(1152335606, 495);
namespace\__trap();
B678:
$l8 = ($l8 + $l47) & 0xFFFFFFFF;
$l35 = $l61;
continue 1;
}
B630:
$l8 = ($l8 + $l48) & 0xFFFFFFFF;
$l39 = (\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1));
continue 1;
}
B501:
$l50 = ($l50 + $l49) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
}
B419:
break;
}
namespace\f45(1152335606, 80);
namespace\__trap();
B260:
namespace\f45(1152335606, 72);
namespace\__trap();
B259:
namespace\f48(1152335606, 64);
namespace\__trap();
B258:
namespace\f48(1152335606, 56);
namespace\__trap();
B257:
namespace\f45(1152335606, 47);
namespace\__trap();
B256:
namespace\f45(1152335606, 1);
namespace\__trap();
B255:
$t327 = namespace\__loadI32($l2);
$t328 = namespace\__loadI64($l2 + 8);
$t329 = namespace\__loadI64($l2 + 16);
F1845::run($t327, $t328, $t329);
namespace\__zero24($l2);
B248:
$__bloodpdfEngineG0 = ($l3 + 688) & 0xFFFFFFFF;
}
}
