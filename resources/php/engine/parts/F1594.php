<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1594 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l0 + 3024) & 0xFFFFFFFF;
$t0 = namespace\__loadI32($l0 + 4352);
$l6 = (namespace\__loadI64($l0 + 4360));
F446::run(($l4 + 32) & 0xFFFFFFFF, $l2, $l5, (($l6 === 0)) ? 1299584 : $t0, $l6);
$l7 = (namespace\__loadF64($l2 + 24));
namespace\__storeF64($l2 + 24, $l3);
$l8 = ($l0 + 4352) & 0xFFFFFFFF;
$l9 = 0.0;
$l10 = $l3 - $l7;
$t3 = namespace\__loadF64($l4 + 56);
$l3 = $l10 + $t3;
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B40; }
$l9 = $l3;
if ((($l3 != (0.0)))) { goto B40; }
$l9 = 0.0;
B40:
namespace\__storeF64($l4 + 24, $l9);
namespace\__storeF64($l4 + 16, (namespace\__loadF64($l4 + 48)));
namespace\__storeF64($l4 + 8, (namespace\__loadF64($l4 + 40)));
namespace\__storeF64($l4, (namespace\__loadF64($l4 + 32)));
$t9 = namespace\__loadI32($l0 + 3152);
$t10 = namespace\__loadI64($l0 + 3160);
F142::run($l2, $l4, $t9, $t10, $l8);
if ((($l10 == (0.0)))) { goto B68; }
$t12 = namespace\__loadI64($l0 + 736);
$l8 = (namespace\__loadI32($l2 + 84));
if ((!(($l8 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN)))) { goto B67; }
$l8 = ((namespace\__loadI32($l0 + 728)) + ((($l8 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64((($l8 + 2544) & 0xFFFFFFFF)));
$t17 = namespace\__loadI64((($l8 + 2536) & 0xFFFFFFFF));
if (((((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t17) === 0))) { goto B68; }
F999::run($l0, $l1, $l2);
B68:
if ((($l10 <= (0.01)))) { goto B61; }
if (((((namespace\__loadI328U($l2 + 106)) & 255) !== 4))) { goto B61; }
$t22 = namespace\__loadI64($l0 + 736);
$l8 = (namespace\__loadI32($l2 + 84));
if ((!(($l8 ^ \PHP_INT_MIN) < ($t22 ^ \PHP_INT_MIN)))) { goto B61; }
$l11 = (namespace\__loadI64($l2 + 40));
if ((($l11 === 0))) { goto B61; }
$l12 = ((namespace\__loadI32($l0 + 728)) + ((($l8 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l12 + 3094)) <= 1))) { goto B99; }
$t30 = namespace\__loadI32($l0 + 4352);
$l6 = (namespace\__loadI64($l0 + 4360));
F446::run(($l4 + 32) & 0xFFFFFFFF, $l2, $l5, (($l6 === 0)) ? 1299584 : $t30, $l6);
namespace\__storeI64($l4 + 88, 0);
namespace\__storeI64($l4 + 96, 0);
namespace\__storeI64($l4 + 104, 0);
namespace\__storeI64($l4 + 64, 0);
namespace\__storeI64($l4 + 72, 0);
namespace\__storeI64($l4 + 80, 0);
$l7 = (namespace\__loadF64($l4 + 56));
$l13 = (namespace\__loadI32($l2 + 32));
$l14 = ($l13 + 84) & 0xFFFFFFFF;
$l6 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ($l14 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$l18 = (namespace\__loadI32($l0 + 736));
$l19 = (namespace\__loadI32($l0 + 728));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = $l5;
if ((($l11 === $l6))) { goto B62; }
$l20 = (namespace\__loadI32($l8));
if ((($l20 >= $l18))) { goto B66; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l8 + 112) & 0xFFFFFFFF;
$l20 = ($l19 + ((($l20 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l20 + 3060)) & 6) === 2))) { continue 1; }
break;
}
if (((namespace\__loadI328U((($l20 + 1632) & 0xFFFFFFFF))))) { goto B148; }
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
if ((($l15 === 0))) { goto B65; }
B148:
if (((namespace\__loadI328U((($l20 + 1680) & 0xFFFFFFFF))))) { goto B156; }
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
if ((($l15 === 0))) { goto B64; }
B156:
$l3 = 0.0;
$l8 = ($l8 + 4294967212) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l8 + 106)) === 14))) { goto B165; }
$l3 = (namespace\__loadF64($l20 + 2880));
B165:
$t50 = namespace\__loadI64($l0 + 3160);
$l5 = (namespace\__loadI32($l8 + 88));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t50 ^ \PHP_INT_MIN)))) { goto B63; }
$t53 = namespace\__loadF64($l8 + 24);
$l5 = ((namespace\__loadI32($l0 + 3152)) + ((($l5 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = (namespace\__loadF64($l5 + 32));
$l21 = (namespace\__loadF64($l5 + 48));
$l22 = (namespace\__loadF64($l5 + 64));
$l23 = (namespace\__loadF64($l5 + 80));
$l24 = (($l9 + $l21) + $l22) + $l23;
$l9 = (F1161::run($l20, ($l10 + $t53) - $l24, $l7, $l9, $l21, $l22, $l23));
F984::run(($l4 + 88) & 0xFFFFFFFF, $l3);
$t60 = namespace\__loadF64($l8 + 24);
$l9 = ($l24 + $l9) - $t60;
if (((((int)(($l9 >= (0.0)))) === 0))) { goto B194; }
if ((($l9 != (0.0)))) { goto B193; }
B194:
$l9 = 0.0;
B193:
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
F984::run(($l4 + 64) & 0xFFFFFFFF, $l9);
$l17 = $l17 + $l3;
continue 1;
}
B99:
$l8 = (namespace\__loadI32($l2 + 32));
if (((((int)(((namespace\__loadI64($l2 + 48)) === 0))) === 0))) { goto B212; }
namespace\__store24($l4 + 32, 0, $l11, $l8);
namespace\f528(($l4 + 32) & 0xFFFFFFFF, $l11, $l11, 229264745);
$l8 = (namespace\__loadI32($l4 + 32));
$l6 = (namespace\__loadI64($l4 + 40));
namespace\__store24($l2 + 32, (namespace\__loadI64($l4 + 48)), $l6, $l8);
B212:
$l3 = $l10 * (0.5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B61; }
$t70 = namespace\__loadI64($l0 + 736);
$l5 = (namespace\__loadI32((($l8 + 84) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t70 ^ \PHP_INT_MIN)))) { goto B236; }
$l5 = ((namespace\__loadI32($l0 + 728)) + ((($l5 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l5 + 3060)) & 6) === 2))) { goto B236; }
if ((((namespace\__loadI328U((($l5 + 1632) & 0xFFFFFFFF))) === 0))) { goto B236; }
if ((((namespace\__loadI328U((($l5 + 1680) & 0xFFFFFFFF))) === 0))) { goto B236; }
$t80 = namespace\__loadI328U($l12 + 3097);
$t81 = namespace\__loadI328U($l5 + 3098);
$t83 = (F673::run($t80, $t81)) & 255;
if ($t83 === 0) { goto B255; } elseif ($t83 === 1) { goto B255; } elseif ($t83 === 2) { goto B236; } elseif ($t83 === 3) { goto B253; } elseif ($t83 === 4) { goto B236; } elseif ($t83 === 5) { goto B253; } elseif ($t83 === 6) { goto B254; } else { goto B236; }
B255:
if (((namespace\__loadI328U((($l5 + 1512) & 0xFFFFFFFF))))) { goto B236; }
$t86 = namespace\__loadF64((($l8 + 24) & 0xFFFFFFFF));
F1594::run($l0, $l1, $l8, $l10 + $t86);
goto B236;
B254:
F580::run($l0, $l8, 0.0, $l3);
goto B236;
B253:
F580::run($l0, $l8, 0.0, $l10);
B236:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l8 = ($l8 + 112) & 0xFFFFFFFF;
continue 1;
}
B67:
namespace\f48(1642415027, 45);
namespace\__trap();
B66:
namespace\f48(114632372, 80);
namespace\__trap();
B65:
namespace\f45(114632372, 112);
namespace\__trap();
B64:
namespace\f45(114632372, 122);
namespace\__trap();
B63:
namespace\f48(114632372, 136);
namespace\__trap();
B62:
$l3 = 1.0;
if ((($l17 > (1.0)))) { goto B295; }
if ((($l17 != $l17))) { goto B295; }
$l3 = $l17;
if ((($l17 != (1.0)))) { goto B295; }
$l3 = 1.0;
B295:
$l21 = $l10 * $l3;
$l18 = (namespace\__loadI32($l4 + 64));
$l25 = (namespace\__loadI64($l4 + 72));
$l20 = (namespace\__loadI32($l4 + 88));
$l26 = (namespace\__loadI64($l4 + 96));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l17 > (0.0)))) === 0))) { goto B320; }
$l9 = namespace\__fdiv($l21, $l17);
$l19 = 0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = ((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === $l6))) { goto B331; }
if ((($l26 === $l6))) { goto B319; }
$l5 = ($l20 + $l8) & 0xFFFFFFFF;
$l3 = (namespace\__loadF64($l5));
if (((((int)(($l3 > (0.0)))) === 0))) { goto B339; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B318; }
$l7 = (namespace\__loadF64((($l18 + $l8) & 0xFFFFFFFF)));
if (((($l9 * $l3) > $l7))) { goto B338; }
B339:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
B338:
break;
}
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
namespace\__storeI64($l5, 0);
$l17 = $l17 - $l3;
$l21 = $l21 - $l7;
$l19 = 1;
continue 1;
B331:
break;
}
if (($l19 & 1)) { continue 1; }
break;
}
B320:
$l6 = 0;
$l27 = 1;
if ((((namespace\__loadI64($l2 + 48)) === 0))) { goto B375; }
$l28 = $l11;
goto B374;
B375:
namespace\__storeI64($l4 + 40, $l11);
namespace\__storeI32($l4 + 36, 0);
namespace\__storeI32($l4 + 32, $l13);
namespace\__storeI64($l4 + 48, 0);
namespace\f528(($l4 + 32) & 0xFFFFFFFF, $l11, $l11, 229264745);
$l13 = (namespace\__loadI32($l4 + 32));
$l28 = (namespace\__loadI64($l4 + 40));
$l29 = (namespace\__loadI64($l4 + 48));
namespace\__store24($l2 + 32, $l29, $l28, $l13);
$l27 = (int)(($l29 !== 0));
B374:
$l30 = ($l13 + 84) & 0xFFFFFFFF;
$l29 = 0;
$l3 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ($l30 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$l14 = (namespace\__loadI32($l0 + 736));
$l31 = (namespace\__loadI32($l0 + 728));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = $l5;
if ((($l11 === $l6))) { goto B414; }
$l19 = (namespace\__loadI32($l8));
if ((($l19 < $l14))) { goto B413; }
namespace\f48(114632372, 274);
namespace\__trap();
B414:
if ((((namespace\__loadI64($l4 + 80)) === 0))) { goto B424; }
namespace\f80($l18);
B424:
if ((((namespace\__loadI64($l4 + 104)) === 0))) { goto B430; }
namespace\f80($l20);
B430:
$l3 = $l10 - $l3;
if (((((int)(($l3 <= (0.01)))) === 0))) { goto B409; }
goto B61;
B413:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l8 + 112) & 0xFFFFFFFF;
$l19 = ($l31 + ((($l19 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l19 + 3060)) & 6) === 2))) { continue 1; }
break;
}
if ((($l29 === $l26))) { goto B317; }
$l8 = ($l8 + 4294967212) & 0xFFFFFFFF;
$l5 = ((($l29 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l9 = (namespace\__loadF64((($l20 + $l5) & 0xFFFFFFFF)));
if (((((int)(($l9 > (0.0)))) === 0))) { goto B453; }
$l9 = namespace\__fdiv(($l21 * $l9), $l17);
goto B452;
B453:
$l9 = 0.0;
if (((((int)(((namespace\__loadF64($l19 + 2880)) > (0.0)))) === 0))) { goto B452; }
if ((((namespace\__loadI328U($l8 + 106)) === 14))) { goto B452; }
if ((!(($l29 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B316; }
$l9 = (namespace\__loadF64((($l18 + $l5) & 0xFFFFFFFF)));
B452:
$l7 = (namespace\__loadF64($l8 + 24));
if (((((int)(($l3 > (0.0)))) === 0))) { goto B476; }
F580::run($l0, $l8, 0.0, $l3);
B476:
if (((((int)(($l9 > (0.0)))) === 0))) { goto B481; }
F1594::run($l0, $l1, $l8, $l9 + $l7);
B481:
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
$l3 = $l3 + $l9;
continue 1;
B409:
break;
}
if ((($l15 === 0))) { goto B492; }
$l9 = namespace\__u64tof($l15);
$l8 = (int)(($l28 === 0));
if ((((($l8 | $l27) & 1) === 0))) { goto B497; }
$l8 = ($l8) ? 1299584 : $l13;
goto B496;
B497:
namespace\__store24($l4 + 32, 0, $l28, $l13);
namespace\f528(($l4 + 32) & 0xFFFFFFFF, $l28, $l28, 229264745);
$l8 = (namespace\__loadI32($l4 + 32));
$l6 = (namespace\__loadI64($l4 + 40));
namespace\__store24($l2 + 32, (namespace\__loadI64($l4 + 48)), $l6, $l8);
B496:
$l9 = namespace\__fdiv($l3, $l9);
$l19 = ($l8 + 84) & 0xFFFFFFFF;
$l6 = 0;
$l3 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ($l19 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$l18 = (namespace\__loadI32($l0 + 736));
$l2 = (namespace\__loadI32($l0 + 728));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = $l5;
if ((($l28 === $l6))) { goto B61; }
$l20 = (namespace\__loadI32($l8));
if ((($l20 >= $l18))) { goto B315; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l8 + 112) & 0xFFFFFFFF;
$l20 = ($l2 + ((($l20 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l20 + 3060)) & 6) === 2))) { continue 1; }
break;
}
$l3 = ((namespace\__loadI328U((($l20 + 1632) & 0xFFFFFFFF)))) ? $l3 : ($l9 + $l3);
if (((((int)(($l3 > (0.0)))) === 0))) { goto B547; }
F580::run($l0, ($l8 + 4294967212) & 0xFFFFFFFF, 0.0, $l3);
B547:
$l3 = ((namespace\__loadI328U((($l20 + 1680) & 0xFFFFFFFF)))) ? $l3 : ($l9 + $l3);
continue 1;
}
B492:
$l9 = namespace\__u64tof($l16);
$l5 = (namespace\__loadI328U($l12 + 3094));
$l8 = (int)(($l28 === 0));
if ((((($l8 | $l27) & 1) === 0))) { goto B563; }
$l8 = ($l8) ? 1299584 : $l13;
goto B562;
B563:
namespace\__store24($l4 + 32, 0, $l28, $l13);
namespace\f528(($l4 + 32) & 0xFFFFFFFF, $l28, $l28, 229264745);
$l8 = (namespace\__loadI32($l4 + 32));
$l6 = (namespace\__loadI64($l4 + 40));
namespace\__store24($l2 + 32, (namespace\__loadI64($l4 + 48)), $l6, $l8);
B562:
$l19 = ($l8 + 84) & 0xFFFFFFFF;
$l17 = $l3 * (0.5);
$l22 = $l9 + (-1.0);
$l10 = namespace\__fdiv($l3, $l9);
$l21 = namespace\__fdiv($l3, ($l9 + (1.0)));
$l6 = 0;
$l14 = (int)((($l5 & 255) === 3));
$l26 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ($l19 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$l18 = (namespace\__loadI32($l0 + 736));
$l2 = (namespace\__loadI32($l0 + 728));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = $l5;
if ((($l28 === $l6))) { goto B61; }
$l20 = (namespace\__loadI32($l8));
if ((($l20 >= $l18))) { goto B314; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l8 + 112) & 0xFFFFFFFF;
if (((((namespace\__loadI328U((($l2 + ((($l20 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3060)) & 6) === 2))) { continue 1; }
break;
}
$l7 = namespace\__u64tof($l26);
$l9 = $l3;
$t160 = (namespace\__loadI328U($l12 + 3096));
if ($t160 === 0) { goto B625; } elseif ($t160 === 1) { goto B625; } elseif ($t160 === 2) { goto B625; } elseif ($t160 === 3) { goto B624; } elseif ($t160 === 4) { goto B618; } elseif ($t160 === 5) { goto B619; } elseif ($t160 === 6) { goto B618; } elseif ($t160 === 7) { goto B618; } elseif ($t160 === 8) { goto B623; } elseif ($t160 === 9) { goto B622; } elseif ($t160 === 10) { goto B621; } elseif ($t160 === 11) { goto B620; } else { goto B625; }
B625:
$l9 = $l3;
if (($l14)) { goto B619; }
goto B618;
B624:
$l9 = $l3;
if ((($l14 === 0))) { goto B619; }
goto B618;
B623:
$l9 = $l17;
goto B619;
B622:
if ((!((1 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B618; }
$l9 = namespace\__fdiv(($l3 * $l7), $l22);
goto B619;
B621:
$l9 = $l10 * ($l7 + (0.5));
goto B619;
B620:
$l9 = $l21 * ($l7 + (1.0));
B619:
if (((((int)(($l9 > (0.0)))) === 0))) { goto B618; }
F580::run($l0, ($l8 + 4294967212) & 0xFFFFFFFF, 0.0, $l9);
B618:
$l26 = (\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1));
continue 1;
}
B319:
namespace\f48(114632372, 219);
namespace\__trap();
B318:
namespace\f48(114632372, 229);
namespace\__trap();
B317:
namespace\f48(114632372, 298);
namespace\__trap();
B316:
namespace\f48(114632372, 319);
namespace\__trap();
B315:
namespace\f48(114632372, 388);
namespace\__trap();
B314:
namespace\f48(114632372, 456);
namespace\__trap();
B61:
$__bloodpdfEngineG0 = ($l4 + 112) & 0xFFFFFFFF;
}
}
