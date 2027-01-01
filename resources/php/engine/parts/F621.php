<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F621 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0.0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0.0;
$l55 = 0.0;
$l56 = 0;
$l8 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = (namespace\__loadI328U($l1));
namespace\__storeI328($l1, 0);
if ((($l9 === 0))) { goto B55; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 56) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
if ((((namespace\__loadI328U($l0 + 3271)) !== 1))) { goto B60; }
$l10 = (namespace\__loadI64($l8 + 104));
$l11 = (namespace\__loadI64($l8 + 96));
$l1 = (namespace\__loadI32($l8 + 88));
goto B59;
B60:
$l9 = ($l8 + 88) & 0xFFFFFFFF;
namespace\__storeI64($l9, 0);
namespace\__storeI64($l9 + 8, 0);
namespace\__storeI64($l9 + 16, 0);
$t7 = namespace\__loadI64($l0 + 1568);
$l9 = (namespace\__loadI32($l8 + 140));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B77; }
$t10 = namespace\__loadI64($l0 + 2280);
$l12 = (namespace\__loadI32($l8 + 144));
if (((($l12 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN)))) { goto B83; }
namespace\f48(1174255896, 46);
namespace\__trap();
B83:
$l13 = (namespace\__loadI64($l1 + 48));
$l14 = (namespace\__loadI32($l1 + 40));
$l9 = ((namespace\__loadI32($l0 + 1560)) + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (namespace\__loadI32($l9 + 2996));
$l15 = (($l15 > 1)) ? $l15 : 1;
$l16 = (namespace\__loadI32((($l9 + 3000) & 0xFFFFFFFF)));
$l16 = (($l16 > 1)) ? $l16 : 1;
$l17 = (namespace\__loadI328U($l9 + 3085));
$l9 = ((namespace\__loadI32($l0 + 2272)) + ((($l12 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l18 = (namespace\__loadF64($l9 + 64));
$l19 = (namespace\__loadF64($l9 + 32));
$l20 = (namespace\__loadF64($l9 + 80));
$l21 = (namespace\__loadF64($l9 + 48));
$l22 = ($l0 + 2144) & 0xFFFFFFFF;
$t24 = namespace\__loadI32($l0 + 2616);
$l10 = (namespace\__loadI64($l0 + 2624));
F459::run(($l8 + 672) & 0xFFFFFFFF, ($l8 + 56) & 0xFFFFFFFF, $l22, (($l10 === 0)) ? 1299392 : $t24, $l10);
$l21 = $l21 + $l20;
$l23 = $l19 + $l18;
$l10 = 0;
$l9 = 0;
$l12 = 0;
$l11 = 0;
$l24 = (int)(($l13 === 0));
if (($l24)) { goto B127; }
namespace\f78(($l8 + 32) & 0xFFFFFFFF, 0, 0, 0, 8, $l13, 0, 2348511793);
$l12 = (namespace\__loadI32($l8 + 32));
$l11 = (namespace\__loadI64($l8 + 48));
B127:
$l25 = ($l0 + 1304) & 0xFFFFFFFF;
$l26 = ($l1 + 40) & 0xFFFFFFFF;
$l27 = $l15;
$l28 = $l16;
$l29 = ($l0 + 2616) & 0xFFFFFFFF;
namespace\__store24($l8 + 648, $l11, 0, $l12);
$l1 = ($l14 + 24) & 0xFFFFFFFF;
$l19 = $l23 + $l21;
$l18 = (namespace\__loadF64($l8 + 680));
goto B76;
B77:
namespace\f48(1174255896, 19);
namespace\__trap();
B76:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l10))) { goto B159; }
$l12 = ($l1 + 4294967280) & 0xFFFFFFFF;
$l18 = (namespace\__loadF64($l12)) - $l18;
if (((((int)(($l18 >= (0.0)))) === 0))) { goto B165; }
if ((($l18 != (0.0)))) { goto B164; }
B165:
$l18 = 0.0;
B164:
namespace\__storeF64((namespace\f74(($l8 + 648) & 0xFFFFFFFF, 8, 2348511793)), $l18);
$t35 = namespace\__loadI64($l8 + 656);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t35 ^ \PHP_INT_MIN)))) { goto B158; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l20 = (namespace\__loadF64($l1));
$t38 = namespace\__loadF64($l12);
$l18 = $l20 + $t38;
$t40 = namespace\__loadF64((((namespace\__loadI32($l8 + 648)) + $l9) & 0xFFFFFFFF));
$l19 = ($l19 + $t40) + $l20;
$l1 = ($l1 + 104) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
B159:
F623::run(($l8 + 160) & 0xFFFFFFFF, $l26);
$l18 = (namespace\__loadF64($l8 + 80));
$l30 = $l18;
if ((($l18 > $l19))) { goto B198; }
$l30 = $l18;
if ((($l19 != $l19))) { goto B198; }
$l30 = $l19;
if ((($l18 != $l19))) { goto B198; }
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l18))[1]))))[1];
B198:
$l31 = (namespace\__loadI32($l0 + 3224));
$l32 = (namespace\__loadI64($l8 + 176));
$l33 = (namespace\__loadI64($l8 + 168));
$l34 = (namespace\__loadI32($l8 + 160));
$l35 = (($l18 > ($l19 + (0.5)))) ? $l18 : (($l24) ? ((($l18 > (0.5))) ? $l18 : (0.0)) : (0.0));
$l36 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l37 = ($l0 + 1896) & 0xFFFFFFFF;
$l38 = ($l8 + 384) & 0xFFFFFFFF;
$l39 = 0.0;
$l40 = 0;
$l41 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l40 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B239; }
if (((((int)(($l35 > (0.02)))) === 0))) { goto B156; }
B239:
$l42 = (namespace\__loadI64($l8 + 656));
$l10 = (\is_int($v64 = $l42 - $l40) ? $v64 : namespace\__sub64($l42, $l40));
$l43 = ((($l42 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? 0 : $l10;
$l10 = (\is_int($v64 = $l33 - $l40) ? $v64 : namespace\__sub64($l33, $l40));
$l44 = ((($l33 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? 0 : $l10;
$l10 = (\is_int($v64 = $l13 - $l40) ? $v64 : namespace\__sub64($l13, $l40));
$l45 = ((($l13 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? 0 : $l10;
$l46 = (\is_int($v64 = $l36 - $l40) ? $v64 : namespace\__sub64($l36, $l40));
$l1 = ($l40 & 0xFFFFFFFF);
$l26 = ($l34 + ((($l1 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l47 = (namespace\__loadI32($l8 + 648));
$l15 = ($l47 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l1 = (namespace\__loadI328U($l0 + 3271));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (($l1 & 1)) { goto B157; }
$l14 = $l17 & 1;
$l48 = $l41 & 1;
$l49 = ($l48) ? $l23 : (($l14) ? $l23 : (0.0));
$l16 = $l24 & $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l50 = (namespace\f464($l0));
if ((($l16 === 0))) { goto B274; }
if (((((int)(($l49 > ($l50 + (0.02))))) === 0))) { goto B274; }
if (((namespace\__loadI328U($l0 + 3270)) & 1)) { goto B274; }
F467::run($l0);
if ((((namespace\__loadI328U($l0 + 3271)) !== 1))) { continue 1; }
F638::run($l34, $l33, $l32);
$l1 = 0;
if ((((namespace\__loadI64($l8 + 664)) === 0))) { goto B155; }
namespace\f85($l47);
goto B155;
B274:
$t64 = namespace\__loadI64($l0 + 2648);
$l1 = (namespace\__loadI32($l0 + 3224));
if ((!(($l1 ^ \PHP_INT_MIN) < ($t64 ^ \PHP_INT_MIN)))) { goto B224; }
$l51 = $l50 + (0.02);
$l12 = ((namespace\__loadI32($l0 + 2640)) + ((($l1 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l12 + 744));
$l18 = (namespace\__loadF64($l12 + 896));
$l10 = 0;
$l1 = $l26;
$l9 = $l15;
$l52 = (namespace\__loadF64($l12 + 888));
$l20 = $l52;
$l19 = $l49;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l45 !== $l10))) { goto B316; }
$l1 = 1;
$l10 = $l45;
goto B313;
B316:
if ((($l44 === $l10))) { goto B225; }
if (((namespace\__loadI328U($l1)))) { goto B326; }
$l53 = 0.0;
goto B325;
B326:
$l53 = (namespace\__loadF64((($l1 + 32) & 0xFFFFFFFF)));
B325:
if ((($l43 === $l10))) { goto B226; }
$l54 = (namespace\__loadF64($l9));
F616::run(($l8 + 616) & 0xFFFFFFFF, $l0, $l1, $l20, $l18, $l11);
$l18 = ($l14) ? $l21 : (0.0);
$l12 = (int)(($l46 !== $l10));
$l55 = ($l12) ? $l18 : ((($l35 <= $l51)) ? $l21 : $l18);
$l53 = $l53 + $l54;
$l20 = (namespace\__loadF64($l8 + 616));
$l18 = $l50 - ($l20 - $l52);
if (((((int)(($l18 >= (0.0)))) === 0))) { goto B346; }
if ((($l18 != (0.0)))) { goto B345; }
B346:
$l18 = 0.0;
B345:
$l19 = $l19 + $l53;
$l18 = $l18 + (0.02);
if (((((int)((($l55 + $l19) <= $l18))) === 0))) { goto B357; }
$l11 = (namespace\__loadI64($l8 + 632));
$l18 = (namespace\__loadF64($l8 + 624));
$l1 = ($l1 + 112) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
B357:
break;
}
$l1 = (($l12 | $l17) | (((int)(($l21 > (0.0)))) ^ 1)) | (((int)(($l19 <= $l18))) ^ 1);
B313:
if ((!(($l10 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B375; }
if ((!namespace\__ltu64(((\is_int($v64 = $l10 + $l40) ? $v64 : namespace\__add64($l10, $l40))), $l13))) { goto B375; }
if (((namespace\__loadI328U($l0 + 3270)) & 1)) { goto B375; }
if ((((($l1 | ((int)(($l10 === 0)))) & 1) === 0))) { goto B375; }
if ((!(($l40 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN)))) { goto B227; }
namespace\__storeI64($l15, 0);
F467::run($l0);
if ((((namespace\__loadI328U($l0 + 3271)) !== 1))) { continue 1; }
F638::run($l34, $l33, $l32);
$l1 = 0;
if ((((namespace\__loadI64($l8 + 664)) === 0))) { goto B155; }
namespace\f85($l47);
goto B155;
B375:
if ((!(($l40 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B402; }
if ((($l10 !== 0))) { goto B402; }
if ((((namespace\__loadI328U($l0 + 3270)) !== 1))) { goto B401; }
if ((!(($l40 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN)))) { goto B228; }
if ((((namespace\__loadF64($l15)) > (0.0)))) { goto B400; }
$l10 = 1;
B402:
$l11 = (\is_int($v64 = $l40 + $l10) ? $v64 : namespace\__add64($l40, $l10));
if (((($l11 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B230; }
$l11 = (\is_int($v64 = $l13 - $l11) ? $v64 : namespace\__sub64($l13, $l11));
if (((($l13 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B231; }
if ((($l11 === 0))) { goto B423; }
if ((!(($l11 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B423; }
if ((!(($l27 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B423; }
$l11 = (\is_int($v64 = $l28 - $l11) ? $v64 : namespace\__sub64($l28, $l11));
$l56 = (\is_int($v64 = $l10 - $l11) ? $v64 : namespace\__sub64($l10, $l11));
$l56 = ((($l27 ^ \PHP_INT_MIN) < ($l56 ^ \PHP_INT_MIN))) ? $l56 : $l27;
$l10 = ((($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? (((($l56 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? $l56 : $l10) : $l27;
B423:
if ((($l48 === 0))) { goto B261; }
if (((((F669::run($l0)) & 1) === 0))) { goto B261; }
if (((namespace\__loadI328U($l0 + 3270)) & 1)) { goto B261; }
$l11 = (\is_int($v64 = $l10 + $l40) ? $v64 : namespace\__add64($l10, $l40));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B261; }
if ((!namespace\__ltu64(((\is_int($v64 = $l13 - $l11) ? $v64 : namespace\__sub64($l13, $l11))), $l28))) { goto B261; }
if ((!(($l40 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN)))) { goto B232; }
namespace\__storeI64($l15, 0);
F467::run($l0);
$l41 = 1;
$l1 = 0;
if ((((namespace\__loadI328U($l0 + 3271)) !== 1))) { continue 2; }
F638::run($l34, $l33, $l32);
$l1 = 0;
if ((((namespace\__loadI64($l8 + 664)) === 0))) { goto B155; }
namespace\f85($l47);
goto B155;
B401:
if ((!(($l40 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN)))) { goto B229; }
B400:
namespace\__storeI64($l15, 0);
F467::run($l0);
if ((((namespace\__loadI328U($l0 + 3271)) !== 1))) { continue 1; }
break;
}
break;
}
F638::run($l34, $l33, $l32);
$l1 = 0;
if ((((namespace\__loadI64($l8 + 664)) === 0))) { goto B155; }
namespace\f85($l47);
goto B155;
B261:
$l1 = 0;
$l16 = 0;
$l45 = (\is_int($v64 = $l10 + $l40) ? $v64 : namespace\__add64($l10, $l40));
$l47 = (int)((($l45 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)));
if (($l47)) { goto B487; }
$l16 = 1;
if ((($l35 <= $l51))) { goto B487; }
if ((((F451::run($l0)) < (1.0)))) { goto B487; }
$l9 = (namespace\__loadI32($l0 + 3224));
$l12 = ($l9 - $l31) & 0xFFFFFFFF;
if ((($l12 > $l9))) { goto B233; }
$l16 = (int)(($l12 > 9999));
B487:
$l26 = (namespace\__loadI32($l0 + 3224));
$l18 = (F597::run($l0));
$t131 = F457::run($l0);
$t132 = namespace\__loadF64($l0 + 3144);
$l53 = $t131 + $t132;
$l11 = 0;
$l44 = 0;
if ((($l10 === 0))) { goto B514; }
namespace\f78(($l8 + 8) & 0xFFFFFFFF, 0, 0, 0, 104, $l10, 0, 2348511793);
$l1 = (namespace\__loadI32($l8 + 8));
$l44 = (namespace\__loadI64($l8 + 24));
B514:
$l54 = ($l16) ? $l21 : (($l14) ? $l21 : (0.0));
$l18 = $l2 + $l18;
namespace\__store24($l8 + 592, $l44, 0, $l1);
$l19 = 0.0;
$l55 = $l49 + $l53;
$l20 = $l55;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = (((\is_int($v64 = $l40 + $l11) ? $v64 : namespace\__add64($l40, $l11))) & 0xFFFFFFFF);
$l1 = (($l9 * 112) & 0xFFFFFFFF);
$l12 = ($l9 + 4294967295) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l11))) { goto B540; }
if ((!namespace\__ltu64(((\is_int($v64 = $l40 + $l11) ? $v64 : namespace\__add64($l40, $l11))), $l33))) { goto B539; }
if ((($l32 !== 0))) { goto B547; }
namespace\__store24($l8 + 616, 0, $l33, $l34);
F625::run(($l8 + 616) & 0xFFFFFFFF, $l33, $l33, 2348511793);
$l32 = (namespace\__loadI64($l8 + 632));
$l33 = (namespace\__loadI64($l8 + 624));
$l34 = (namespace\__loadI32($l8 + 616));
B547:
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l9 = ($l34 + $l1) & 0xFFFFFFFF;
$l15 = (namespace\__loadI328U($l9));
namespace\__copy($__bloodpdfEngineM, ($l8 + 377) & 0xFFFFFFFF, ($l9 + 1) & 0xFFFFFFFF, 111);
namespace\__storeI328($l9, 0);
$l1 = ($l1 + 112) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
if ((($l15 === 0))) { continue 1; }
break;
}
namespace\__copy($__bloodpdfEngineM, ($l8 + 488) & 0xFFFFFFFF, $l38, 104);
$t144 = namespace\__loadI64($l8 + 656);
if ((namespace\__ltu64((namespace\__add64(((\is_int($v64 = $l40 + $l11) ? $v64 : namespace\__add64($l40, $l11))), -1)), $t144))) { goto B538; }
namespace\f48(1174255896, 609);
namespace\__trap();
B540:
$l20 = $l54 + ($l49 + $l19);
if (($l16)) { goto B582; }
$l54 = (namespace\f464($l0));
$t148 = namespace\__loadI64($l0 + 2648);
if ((!(($l26 ^ \PHP_INT_MIN) < ($t148 ^ \PHP_INT_MIN)))) { goto B537; }
$t151 = namespace\__loadF64((((((namespace\__loadI32($l0 + 2640)) + ((($l26 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 904) & 0xFFFFFFFF));
$l54 = $l54 + $t151;
if ((($l20 > $l54))) { goto B582; }
if ((($l54 != $l54))) { goto B582; }
if ((($l20 == $l54))) { goto B597; }
$l20 = $l54;
goto B582;
B597:
$l20 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l54))[1]) & (\unpack('q', \pack('e', $l20))[1]))))[1];
B582:
if (((((int)(($l35 > (0.02)))) === 0))) { goto B605; }
$l54 = $l35;
$l50 = (namespace\f464($l0));
if ((($l35 < $l50))) { goto B609; }
$l54 = $l35;
if ((($l50 != $l50))) { goto B609; }
if ((($l35 == $l50))) { goto B617; }
$l54 = $l50;
goto B609;
B617:
$l54 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l50))[1]) | (\unpack('q', \pack('e', $l35))[1]))))[1];
B609:
if ((($l20 > $l54))) { goto B625; }
if ((($l54 != $l54))) { goto B625; }
if ((($l20 == $l54))) { goto B630; }
$l20 = $l54;
goto B625;
B630:
$l20 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l54))[1]) & (\unpack('q', \pack('e', $l20))[1]))))[1];
B625:
$l35 = ($l16) ? (0.0) : ($l35 - $l20);
B605:
namespace\__storeF64($l8 + 368, $l20);
namespace\__storeF64($l8 + 360, (namespace\__loadF64($l8 + 72)));
namespace\__storeF64($l8 + 352, $l53);
namespace\__storeF64($l8 + 336, $l19);
namespace\__storeF64($l8 + 328, (namespace\__loadF64($l8 + 688)));
namespace\__storeF64($l8 + 320, $l55);
$t165 = namespace\__loadF64($l8 + 56);
namespace\__storeF64($l8 + 344, $l18 + $t165);
$t166 = namespace\__loadF64($l8 + 672);
namespace\__storeF64($l8 + 312, $l18 + $t166);
if ((($l48 === 0))) { goto B652; }
F458::run($l0, ($l8 + 56) & 0xFFFFFFFF, $l26, $l53);
B652:
F639::run(($l8 + 208) & 0xFFFFFFFF, ($l8 + 56) & 0xFFFFFFFF, ($l8 + 344) & 0xFFFFFFFF, ($l8 + 312) & 0xFFFFFFFF, $l41, $l16, ($l8 + 592) & 0xFFFFFFFF, $l25, $l22, $l29);
if (($l14)) { goto B658; }
if (($l41 & $l16)) { goto B658; }
$l10 = (F148::run(($l8 + 208) & 0xFFFFFFFF, $l29));
$l11 = (namespace\__loadI64($l0 + 2624));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B236; }
$l12 = (($l16) ? 0 : 2) | (($l41 ^ 4294967295) & 1);
$l9 = (namespace\__loadI32($l0 + 2616));
if ((((namespace\__loadI64($l0 + 2632)) !== 0))) { goto B672; }
namespace\__store24($l8 + 616, 0, $l11, $l9);
namespace\f149(($l8 + 616) & 0xFFFFFFFF, $l11, $l11, 2348511793);
$l9 = (namespace\__loadI32($l8 + 616));
$l11 = (namespace\__loadI64($l8 + 624));
namespace\__store24($l0 + 2616, (namespace\__loadI64($l8 + 632)), $l11, $l9);
B672:
$l1 = namespace\__mul32((($l10 & 0xFFFFFFFF)), 696);
namespace\__storeF64((((($l9 + $l1) & 0xFFFFFFFF) + 576) & 0xFFFFFFFF), $l39);
namespace\__storeF64((((((namespace\__loadI32($l29)) + $l1) & 0xFFFFFFFF) + 584) & 0xFFFFFFFF), $l30);
namespace\__storeI328((((((namespace\__loadI32($l29)) + $l1) & 0xFFFFFFFF) + 691) & 0xFFFFFFFF), $l12);
B658:
if ((($l48 === 0))) { goto B698; }
$l1 = (namespace\__loadI3216U($l8 + 156));
if ((($l1 === 0))) { goto B701; }
$l10 = $l1;
$t184 = namespace\__loadF64($l8 + 64);
$l19 = $l53 - $t184;
$l9 = (namespace\__loadI32($l8 + 152));
$l11 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B712; }
F670::run($l37, $l11, $l18, $l19);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
B712:
namespace\__storeI3216($l8 + 308, $l1);
namespace\__storeI32($l8 + 304, $l9);
B701:
$l1 = (namespace\__loadI32($l8 + 148));
if ((($l1 === 4294967295))) { goto B698; }
$l10 = (namespace\__loadI64($l0 + 2624));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B698; }
$l9 = (namespace\__loadI32($l29));
$l1 = (($l1 * 696) & 0xFFFFFFFF);
if ((((namespace\__loadI64((((($l9 + $l1) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF))) === 0))) { goto B698; }
if ((((namespace\__loadI64($l0 + 2632)) !== 0))) { goto B740; }
namespace\__store24($l8 + 616, 0, $l10, $l9);
namespace\f149(($l8 + 616) & 0xFFFFFFFF, $l10, $l10, 2348511793);
$l9 = (namespace\__loadI32($l8 + 616));
$l10 = (namespace\__loadI64($l8 + 624));
namespace\__store24($l0 + 2616, (namespace\__loadI64($l8 + 632)), $l10, $l9);
B740:
$l1 = ($l9 + $l1) & 0xFFFFFFFF;
$l9 = ($l1 + 240) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l9));
namespace\__storeI64($l9, 0);
$l9 = ($l1 + 248) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l9));
namespace\__storeI64($l9, 0);
$l1 = ($l1 + 256) & 0xFFFFFFFF;
$l44 = (namespace\__loadI64($l1));
namespace\__storeI64($l1, 0);
namespace\__storeI64($l8 + 200, $l44);
namespace\__storeI64($l8 + 192, $l11);
namespace\__storeI64($l8 + 184, $l10);
$l10 = (F148::run(($l8 + 208) & 0xFFFFFFFF, $l29));
$l11 = (namespace\__loadI64($l0 + 2624));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B235; }
$l1 = (namespace\__loadI32($l0 + 2616));
if ((((namespace\__loadI64($l0 + 2632)) !== 0))) { goto B783; }
namespace\__store24($l8 + 616, 0, $l11, $l1);
namespace\f149(($l8 + 616) & 0xFFFFFFFF, $l11, $l11, 2348511793);
$l1 = (namespace\__loadI32($l8 + 616));
$l11 = (namespace\__loadI64($l8 + 624));
namespace\__store24($l0 + 2616, (namespace\__loadI64($l8 + 632)), $l11, $l1);
B783:
$l1 = ($l1 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l9 = ($l1 + 240) & 0xFFFFFFFF;
$t211 = namespace\__loadI32($l9);
$l12 = ($l1 + 248) & 0xFFFFFFFF;
$t212 = namespace\__loadI64($l12);
$l1 = ($l1 + 256) & 0xFFFFFFFF;
$t213 = namespace\__loadI64($l1);
F330::run($t211, $t212, $t213);
namespace\__storeI64($l1, (namespace\__loadI64($l8 + 200)));
namespace\__storeI64($l12, (namespace\__loadI64($l8 + 192)));
namespace\__storeI64($l9, (namespace\__loadI64($l8 + 184)));
B698:
$l39 = $l39 + $l20;
F600::run($l0, $l26, ($l8 + 208) & 0xFFFFFFFF);
$l41 = 0;
namespace\__storeI328($l0 + 3270, 0);
$t217 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l20 + $t217);
if (($l47)) { goto B823; }
$l40 = $l45;
if (((((int)(($l35 > (0.02)))) === 0))) { continue 2; }
B823:
if ((!(($l45 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B830; }
$t221 = namespace\__loadI64($l8 + 656);
if ((!(($l45 ^ \PHP_INT_MIN) < ($t221 ^ \PHP_INT_MIN)))) { goto B234; }
namespace\__storeI64((((namespace\__loadI32($l8 + 648)) + (((($l45 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
B830:
F467::run($l0);
if ((((namespace\__loadI328U($l0 + 3271)) !== 1))) { goto B840; }
F638::run($l34, $l33, $l32);
$l1 = 0;
if ((((namespace\__loadI64($l8 + 664)) === 0))) { goto B155; }
namespace\f85((namespace\__loadI6432U($l8 + 648)));
$l10 = 0;
$l11 = 0;
goto B59;
B840:
$t229 = namespace\__loadI6432U($l0 + 3224);
F469::run($l0, $l3, $l4, $l5, $l6, $l7, $t229);
$l40 = $l45;
continue 2;
B539:
namespace\f48(1174255896, 599);
namespace\__trap();
B538:
$l50 = (namespace\__loadF64((((namespace\__loadI32($l8 + 648)) + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l20 = $l20 + $l50;
$t232 = namespace\__loadF64($l8 + 496);
F598::run(($l8 + 488) & 0xFFFFFFFF, $l18, $l20 - $t232, $l37, $l29);
F599::run($l0, ($l8 + 488) & 0xFFFFFFFF, $l26);
$t233 = namespace\__loadF64($l8 + 512);
$t234 = $l19 + $l50;
$l50 = $t233;
$l19 = $t234 + $l50;
$l20 = $l20 + $l50;
namespace\f454(($l8 + 592) & 0xFFFFFFFF, ($l8 + 488) & 0xFFFFFFFF);
continue 1;
B537:
break;
}
break;
}
namespace\f48(1174255896, 677);
namespace\__trap();
B236:
namespace\f48(1174255896, 781);
namespace\__trap();
B235:
namespace\f48(1174255896, 886);
namespace\__trap();
B234:
namespace\f48(1174255896, 933);
namespace\__trap();
B233:
namespace\f45(1174255896, 557);
namespace\__trap();
B232:
namespace\f48(1174255896, 523);
namespace\__trap();
B231:
namespace\f45(1174255896, 457);
namespace\__trap();
B230:
namespace\f45(1174255896, 459);
namespace\__trap();
B229:
namespace\f48(1174255896, 437);
namespace\__trap();
B228:
namespace\f48(1174255896, 432);
namespace\__trap();
B227:
namespace\f48(1174255896, 402);
namespace\__trap();
B226:
namespace\f48(1174255896, 264);
namespace\__trap();
B225:
namespace\f48(1174255896, 271);
namespace\__trap();
B224:
namespace\f48(1174255896, 228);
namespace\__trap();
B158:
namespace\f48(1174255896, 108);
namespace\__trap();
B157:
F638::run($l34, $l33, $l32);
$l1 = 0;
if ((((namespace\__loadI64($l8 + 664)) === 0))) { goto B155; }
namespace\f85($l47);
goto B155;
B156:
F638::run($l34, $l33, $l32);
$l1 = 0;
if ((((namespace\__loadI64($l8 + 664)) === 0))) { goto B155; }
namespace\f85((namespace\__loadI6432U($l8 + 648)));
B155:
$l11 = 0;
$l10 = 0;
B59:
namespace\f456($l1, $l11, $l10);
B55:
$__bloodpdfEngineG0 = ($l8 + 704) & 0xFFFFFFFF;
}
}
