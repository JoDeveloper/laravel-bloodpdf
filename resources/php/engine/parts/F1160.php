<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1160 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l45 = 0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0.0;
$l55 = 0.0;
$l56 = 0.0;
$l57 = 0.0;
$l58 = 0.0;
$l59 = 0.0;
$l60 = 0.0;
$l61 = 0.0;
$l62 = 0.0;
$l63 = 0.0;
$l64 = 0.0;
$l14 = ($__bloodpdfEngineG0 - 13664) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
if ((((namespace\__loadI32($l1 + 4948)) <= 255))) { goto B60; }
F703::run($l0, 0, 0);
goto B59;
B60:
$l15 = 0;
$l16 = (namespace\__loadI64($l1 + 2432));
$l17 = $l3;
if ((!(($l17 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B68; }
$l15 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B68:
namespace\__fill($__bloodpdfEngineM, ($l14 + 10088) & 0xFFFFFFFF, 0, 272);
$l18 = (namespace\__loadI64($l1 + 736));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B80; }
$l19 = ($l1 + 472) & 0xFFFFFFFF;
$l20 = (namespace\__loadI32($l1 + 728));
if (((((int)(((namespace\__loadI64((((($l20 + ((($l15 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1336) & 0xFFFFFFFF))) === 0))) === 0))) { goto B86; }
$l21 = 1;
$l20 = $l15;
goto B79;
B86:
$l22 = ($l14 + 9944) & 0xFFFFFFFF;
$l23 = ($l14 + 9920) & 0xFFFFFFFF;
$l24 = ($l14 + 9888) & 0xFFFFFFFF;
F554::run(($l14 + 10464) & 0xFFFFFFFF, $l20, $l18, $l15);
$l25 = (namespace\__loadI32($l14 + 11792));
namespace\__storeI64($l14 + 11792, 0);
$l26 = (namespace\__loadI64($l14 + 11800));
namespace\__storeI64($l14 + 11800, 0);
$l27 = (namespace\__loadI64($l14 + 11808));
namespace\__storeI64($l14 + 11808, 0);
$l28 = ($l4 + 16) & 0xFFFFFFFF;
$l29 = ($l4 + 24) & 0xFFFFFFFF;
$l30 = (($l14 + 10360) & 0xFFFFFFFF) | 2;
$l31 = (($l14 + 10360) & 0xFFFFFFFF) | 1;
$l32 = ($l14 + 10200) & 0xFFFFFFFF;
$l33 = ($l14 + 10336) & 0xFFFFFFFF;
$l34 = ($l14 + 10304) & 0xFFFFFFFF;
$l35 = ($l14 + 10240) & 0xFFFFFFFF;
$l36 = ($l14 + 10177) & 0xFFFFFFFF;
$l37 = ($l14 + 9992) & 0xFFFFFFFF;
$l20 = ((($l14 + 10384) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l16 = $l26;
$l38 = $l25;
$l39 = 0;
$l40 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B128; }
namespace\__copy($__bloodpdfEngineM, ($l14 + 10384) & 0xFFFFFFFF, $l38, 80);
if ((($l27 !== 0))) { goto B132; }
F963::run(($l14 + 10384) & 0xFFFFFFFF);
B132:
$l18 = (namespace\__loadI64($l14 + 10400));
namespace\__storeI64($l14 + 10376, $l18);
$l41 = (namespace\__loadI64($l14 + 10392));
namespace\__storeI64($l14 + 10368, $l41);
$l42 = (namespace\__loadI64($l14 + 10384));
namespace\__storeI64($l14 + 10360, $l42);
namespace\__storeI64($l14 + 10384, 0);
namespace\__storeI64($l14 + 10392, 0);
namespace\__storeI64($l14 + 10400, 0);
$l43 = ($l42 & 0xFFFFFFFF);
$l44 = (int)(($l18 < -6917529027641081856));
$l21 = ($l44) ? (($l14 + 10360) & 0xFFFFFFFF) : $l43;
$l18 = ($l44) ? (((($l18 >> 56) & 255)) & 31) : $l41;
$l41 = (\is_int($v64 = $l18 + -6) ? $v64 : namespace\__add64($l18, -6));
if ((!((4 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B154; }
if ((($l18 !== 3))) { goto B153; }
$l45 = $l29;
$t21 = namespace\__loadI648U((($l44) ? $l31 : (($l43 + 1) & 0xFFFFFFFF)));
$t22 = namespace\__loadI648U($l21);
$t23 = namespace\__loadI648U((($l44) ? $l30 : (($l43 + 2) & 0xFFFFFFFF)));
if (((((($t21 << (8 & 63)) | $t22) | ($t23 << (16 & 63))) !== 7368564))) { goto B153; }
goto B152;
B154:
$t25 = ($l41 & 0xFFFFFFFF);
if ($t25 === 0) { goto B170; } elseif ($t25 === 1) { goto B153; } elseif ($t25 === 2) { goto B153; } elseif ($t25 === 3) { goto B153; } elseif ($t25 === 4) { goto B169; } else { goto B170; }
B170:
$l45 = $l29;
$t26 = namespace\__loadI6432U((($l44) ? $l30 : (($l43 + 2) & 0xFFFFFFFF)));
$t27 = namespace\__loadI6432U($l21);
$l41 = ($t26 << (32 & 63)) | $t27;
if ((($l41 === 7885649516067843938))) { goto B152; }
$l45 = $l29;
if ((($l41 !== 8388068008381736296))) { goto B153; }
goto B152;
B169:
$l45 = (namespace\__loadI328U((($l44) ? $l31 : (($l43 + 1) & 0xFFFFFFFF))));
if ((($l45 === 97))) { goto B185; }
if ((($l45 !== 105))) { goto B153; }
$l45 = $l29;
if (((namespace\f21($l21, 1051872, 10)))) { goto B153; }
goto B152;
B185:
$l45 = $l29;
if ((((namespace\f21($l21, 1051861, 10)) === 0))) { goto B152; }
B153:
$l45 = $l28;
B152:
$l41 = (namespace\__loadI64($l20));
namespace\__storeI64($l20, 0);
namespace\__storeI64($l37, $l41);
$l41 = (namespace\__loadI64($l20 + 8));
namespace\__storeI64($l20 + 8, 0);
namespace\__storeI64($l37 + 8, $l41);
$l41 = (namespace\__loadI64($l20 + 16));
namespace\__storeI64($l20 + 16, 0);
namespace\__storeI64($l37 + 16, $l41);
namespace\__storeI328($l14 + 10176, 0);
namespace\__storeI328($l14 + 10088, 0);
$l46 = (namespace\__loadF64($l1 + 4840));
$l47 = (namespace\__loadF64($l1 + 4848));
$l41 = (namespace\__loadI64($l45));
$l48 = (namespace\__loadF64($l14 + 10448));
$l49 = (namespace\__loadF64($l14 + 10456));
$l50 = (namespace\__loadF64($l14 + 13296));
$l51 = (namespace\__loadF64($l14 + 10432));
$l52 = (namespace\__loadF64($l14 + 10440));
namespace\__copy($__bloodpdfEngineM, $l36, ($l14 + 9969) & 0xFFFFFFFF, 47);
namespace\__storeI64($l35, 0);
namespace\__storeI64($l35 + 8, 0);
namespace\__storeI64($l35 + 16, 0);
namespace\__storeI64($l34, 0);
namespace\__storeI64($l34 + 8, 0);
namespace\__storeI64($l33, 0);
namespace\__storeI64($l33 + 8, 0);
namespace\__storeI64($l33 + 13, 0);
namespace\__storeI64($l14 + 10232, $l41);
namespace\__storeI64($l14 + 10224, 1);
namespace\__storeF64($l14 + 10296, $l52);
namespace\__storeF64($l14 + 10288, $l47);
namespace\__storeF64($l14 + 10280, $l46);
namespace\__storeF64($l14 + 10272, $l51);
namespace\__storeF64($l14 + 10264, $l50);
namespace\__storeF64($l14 + 10328, $l49);
namespace\__storeF64($l14 + 10320, $l48);
$l18 = (\is_int($v64 = $l18 + -3) ? $v64 : namespace\__add64($l18, -3));
if ((((3 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B253; }
$t49 = ($l18 & 0xFFFFFFFF);
if ($t49 === 0) { goto B261; } elseif ($t49 === 1) { goto B258; } elseif ($t49 === 2) { goto B260; } elseif ($t49 === 3) { goto B259; } else { goto B261; }
B261:
$t50 = namespace\__loadI648U((($l44) ? $l31 : (($l43 + 1) & 0xFFFFFFFF)));
$t51 = namespace\__loadI648U($l21);
$t52 = namespace\__loadI648U((($l44) ? $l30 : (($l43 + 2) & 0xFFFFFFFF)));
if (((((($t50 << (8 & 63)) | $t51) | ($t52 << (16 & 63))) === 7368564))) { goto B257; }
goto B253;
B260:
$t54 = namespace\__loadI6432U((($l44) ? $l31 : (($l43 + 1) & 0xFFFFFFFF)));
$t55 = namespace\__loadI6432U($l21);
if ((((($t54 << (32 & 63)) | $t55) === 8388068008398383474))) { goto B257; }
goto B253;
B259:
$t57 = namespace\__loadI6432U((($l44) ? $l30 : (($l43 + 2) & 0xFFFFFFFF)));
$t58 = namespace\__loadI6432U($l21);
if ((((($t57 << (32 & 63)) | $t58) === 7885649516067843938))) { goto B257; }
goto B253;
B258:
if ((((namespace\__loadI32($l21)) !== 1952867692))) { goto B253; }
B257:
namespace\__zero24($l14 + 10064);
F2052::run($l19, $l6, $l7, ($l14 + 10064) & 0xFFFFFFFF, 0);
namespace\__storeI64($l23 + 16, (namespace\__loadI64($l14 + 10376)));
namespace\__storeI64($l23 + 8, (namespace\__loadI64($l14 + 10368)));
namespace\__storeI64($l23, (namespace\__loadI64($l14 + 10360)));
$l18 = (namespace\__loadI64($l14 + 9936));
if ((($l18 > 0))) { goto B299; }
if ((($l18 !== -5764607523034234880))) { goto B298; }
B299:
namespace\f115($l23);
B298:
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l14 + 10080)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l14 + 10072)));
namespace\__storeI64($l22, (namespace\__loadI64($l14 + 10064)));
namespace\__storeI64($l24, (namespace\__loadI64($l4)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l24 + 16, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l24 + 24, (namespace\__loadI64($l4 + 24)));
namespace\__storeI328($l14 + 9880, 1);
if ((((namespace\__loadI328U($l14 + 10088)) !== 1))) { goto B324; }
F2053::run(($l14 + 10088) & 0xFFFFFFFF);
B324:
namespace\__copy($__bloodpdfEngineM, ($l14 + 10088) & 0xFFFFFFFF, ($l14 + 9880) & 0xFFFFFFFF, 88);
B253:
F1832::run(($l14 + 6728) & 0xFFFFFFFF, ($l14 + 10088) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l14 + 6728)) !== 1))) { goto B127; }
$t79 = namespace\__loadI64($l14 + 10256);
$l18 = (namespace\__loadI64($l14 + 10216));
$t81 = namespace\__loadI64($l14 + 10208);
if ((($t79 !== ((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t81)))) { goto B127; }
$l46 = (namespace\__loadF64($l14 + 6736));
if ((((namespace\__loadI328U($l14 + 10088)) !== 1))) { goto B344; }
F2053::run(($l14 + 10088) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l14 + 10216));
B344:
namespace\__fill($__bloodpdfEngineM, ($l14 + 10088) & 0xFFFFFFFF, 0, 88);
if ((($l18 < 1))) { goto B353; }
namespace\f64($l32);
B353:
namespace\__zero24($l32);
$l44 = 1;
goto B126;
B128:
$l16 = (namespace\__loadI64(0 + 1299352));
$l18 = $l16 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l18 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1)))) | ($l16 & -4294967296));
F965::run($l25, ($l25) ? ((($l27 === 0)) ? $l26 : 0) : $l26, $l27);
namespace\__storeI6432(0 + 1299352, $l16);
$l20 = (namespace\__loadI328U($l14 + 11856));
$l44 = ($l20) ? (($l14 + 13641) & 0xFFFFFFFF) : (($l14 + 13618) & 0xFFFFFFFF);
$l38 = (namespace\__loadI32($l44 + 7));
$l53 = (namespace\__loadF64($l44 + 15));
namespace\__copy($__bloodpdfEngineM, ($l14 + 6728) & 0xFFFFFFFF, ($l14 + 10464) & 0xFFFFFFFF, 3152);
$l21 = (int)((((($l20) ? $l40 : $l39) & 255) !== 1));
$l20 = (F134::run($l19, ($l14 + 6728) & 0xFFFFFFFF));
$l16 = (namespace\__loadI64($l1 + 2432));
goto B79;
B127:
namespace\__storeI328($l14 + 10176, 0);
if ((((namespace\__loadI328U($l14 + 10088)) !== 1))) { goto B386; }
F2053::run(($l14 + 10088) & 0xFFFFFFFF);
B386:
namespace\__fill($__bloodpdfEngineM, ($l14 + 10088) & 0xFFFFFFFF, 0, 88);
if ((((namespace\__loadI64($l14 + 10216)) < 1))) { goto B393; }
namespace\f64($l32);
B393:
namespace\__zero24($l32);
namespace\__storeI64($l14 + 10056, 0);
namespace\__storeI64($l14 + 10048, 48);
$l44 = 0;
namespace\__storeI32($l14 + 10044, 0);
namespace\__storeI32($l14 + 10040, 1092967);
namespace\f184(($l14 + 10360) & 0xFFFFFFFF, ($l14 + 10040) & 0xFFFFFFFF);
namespace\f179(($l14 + 10040) & 0xFFFFFFFF, 1054626, 12, 2183022735);
$t98 = namespace\__loadI32($l14 + 10040);
$t99 = namespace\__loadI32($l14 + 10044);
$t100 = namespace\__loadI64($l14 + 10048);
$t101 = namespace\__loadI64($l14 + 10056);
F544::run($l1, $t98, $t99, $t100, $t101);
$l46 = 0.0;
B126:
namespace\__storeI328($l14 + 10032, $l44);
namespace\__storeI64($l14 + 10024, 0);
namespace\__storeF64($l14 + 10016, $l46);
$l18 = (namespace\__loadI64($l14 + 10376));
$t103 = namespace\__loadI64($l14 + 10368);
$l44 = (int)(($l18 < -6917529027641081856));
$l18 = namespace\__add64((($l44) ? (((($l18 >> 56) & 255)) & 31) : $t103), -3);
if ((((3 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B419; }
$t105 = namespace\__loadI32($l14 + 10360);
$l44 = ($l44) ? (($l14 + 10360) & 0xFFFFFFFF) : $t105;
$t106 = ($l18 & 0xFFFFFFFF);
if ($t106 === 0) { goto B431; } elseif ($t106 === 1) { goto B419; } elseif ($t106 === 2) { goto B419; } elseif ($t106 === 3) { goto B430; } else { goto B431; }
B431:
if (((namespace\f21($l44, 1054498, 3)))) { goto B419; }
$l44 = ($l14 + 13641) & 0xFFFFFFFF;
$l40 = (namespace\__loadI328U($l14 + 10176));
goto B429;
B430:
if (((namespace\f21($l44, 1055486, 6)))) { goto B419; }
$l44 = ($l14 + 13618) & 0xFFFFFFFF;
$l39 = (namespace\__loadI328U($l14 + 10176));
B429:
namespace\__storeI64($l44 + 15, (namespace\__loadI64($l36 + 15)));
namespace\__storeI64($l44 + 8, (namespace\__loadI64($l36 + 8)));
namespace\__storeI64($l44, (namespace\__loadI64($l36)));
B419:
F2050::run(($l14 + 10464) & 0xFFFFFFFF, ($l14 + 10360) & 0xFFFFFFFF, ($l14 + 10016) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l14 + 10376)) < 1))) { goto B458; }
namespace\f64(($l14 + 10360) & 0xFFFFFFFF);
B458:
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l38 = ($l38 + 80) & 0xFFFFFFFF;
continue 1;
}
B80:
namespace\f48(1091511367, 2);
namespace\__trap();
B79:
if ((!(($l17 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B477; }
$l44 = (namespace\__loadI32($l1 + 2424));
if ((((namespace\__loadI64($l1 + 2440)) !== 0))) { goto B482; }
namespace\__store24($l14 + 10464, 0, $l16, $l44);
namespace\f579(($l14 + 10464) & 0xFFFFFFFF, $l16, $l16, 1043307385);
$l44 = (namespace\__loadI32($l14 + 10464));
$l16 = (namespace\__loadI64($l14 + 10472));
namespace\__store24($l1 + 2424, (namespace\__loadI64($l14 + 10480)), $l16, $l44);
B482:
namespace\__storeI32((($l44 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l20);
$t125 = namespace\__loadI64($l1 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t125 ^ \PHP_INT_MIN)))) { goto B476; }
$t127 = namespace\__loadI32($l1 + 728);
namespace\__copy($__bloodpdfEngineM, ($l14 + 3576) & 0xFFFFFFFF, ($t127 + ((($l20 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3152);
F130::run(($l14 + 3576) & 0xFFFFFFFF);
$l46 = (namespace\__loadF64($l4 + 16));
F138::run(($l14 + 3544) & 0xFFFFFFFF, ($l14 + 3576) & 0xFFFFFFFF, $l46);
F139::run(($l14 + 3512) & 0xFFFFFFFF, ($l14 + 3576) & 0xFFFFFFFF);
F561::run(($l14 + 3480) & 0xFFFFFFFF, ($l14 + 3576) & 0xFFFFFFFF, $l46);
namespace\__storeI64($l14 + 3472, (namespace\__loadI64($l14 + 5040)));
namespace\__storeI64($l14 + 3464, (namespace\__loadI64($l14 + 5032)));
namespace\__storeI64($l14 + 3456, (namespace\__loadI64($l14 + 5024)));
namespace\__storeI64($l14 + 3432, (namespace\__loadI64($l14 + 4976)));
namespace\__storeI64($l14 + 3440, (namespace\__loadI64($l14 + 4984)));
namespace\__storeI64($l14 + 3448, (namespace\__loadI64($l14 + 4992)));
namespace\__storeI64($l14 + 3408, (namespace\__loadI64($l14 + 4952)));
namespace\__storeI64($l14 + 3416, (namespace\__loadI64($l14 + 4960)));
namespace\__storeI64($l14 + 3424, (namespace\__loadI64($l14 + 4968)));
namespace\__storeI64($l14 + 3400, (namespace\__loadI64($l14 + 5016)));
namespace\__storeI64($l14 + 3392, (namespace\__loadI64($l14 + 5008)));
namespace\__storeI64($l14 + 3384, (namespace\__loadI64($l14 + 5000)));
$l47 = (namespace\__loadF64($l14 + 3520));
$l48 = (namespace\__loadF64($l14 + 3536));
$l49 = (namespace\__loadF64($l14 + 3568));
$l50 = (namespace\__loadF64($l14 + 3552));
$l54 = (namespace\__loadF64($l14 + 3528));
$l55 = (namespace\__loadF64($l14 + 3512));
$l56 = (namespace\__loadF64($l14 + 3544));
$l57 = (namespace\__loadF64($l14 + 3560));
$l58 = (namespace\__loadF64($l14 + 3504));
$l35 = (namespace\__loadI328U($l14 + 5280));
$l59 = (namespace\__loadF64($l14 + 3488));
$l37 = (namespace\__loadI328U($l14 + 5232));
$l51 = (namespace\__loadF64($l14 + 3480));
$l32 = (namespace\__loadI328U($l14 + 5208));
$l52 = (namespace\__loadF64($l14 + 3496));
$l33 = (namespace\__loadI328U($l14 + 5256));
F906::run(($l14 + 56) & 0xFFFFFFFF, ($l1 + 2496) & 0xFFFFFFFF, $l3);
$l16 = (namespace\__loadI64($l14 + 72));
namespace\__storeI64($l14 + 3376, $l16);
namespace\__storeI64($l14 + 3368, (namespace\__loadI64($l14 + 64)));
namespace\__storeI64($l14 + 3360, (namespace\__loadI64($l14 + 56)));
$t160 = namespace\__loadI64($l1 + 2648);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t160 ^ \PHP_INT_MIN)))) { goto B475; }
$l60 = ($l56 + $l57) + $l55;
$t163 = namespace\__loadI328U((((namespace\__loadI32($l1 + 2640)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 27);
$l43 = (F1232::run(($l14 + 3360) & 0xFFFFFFFF, $t163));
if ((($l16 < 1))) { goto B585; }
namespace\f64(($l14 + 3360) & 0xFFFFFFFF);
B585:
$l61 = ($l33) ? $l52 : (0.0);
$l62 = ($l32) ? $l51 : (0.0);
$l63 = $l60 + $l54;
$l45 = (namespace\__loadI328U($l14 + 6635));
if ((($l45 !== 8))) { goto B593; }
$l34 = ($l14 + 5048) & 0xFFFFFFFF;
$l60 = 0.0;
$l16 = 0;
$l24 = 1;
$l36 = (namespace\__loadI328U($l14 + 5064));
$l45 = 1;
$l44 = 1;
goto B472;
B593:
$l44 = 1;
$l34 = ($l14 + 5048) & 0xFFFFFFFF;
$l60 = 0.0;
$l16 = 0;
$l36 = (namespace\__loadI328U($l14 + 5064));
$l45 = (int)(($l45 === 9));
if ((((($l43 | $l45) & 1) === 0))) { goto B614; }
$l24 = 1;
goto B472;
B614:
$l51 = (namespace\__loadF64($l4 + 24));
namespace\f562(($l14 + 40) & 0xFFFFFFFF, ($l14 + 5072) & 0xFFFFFFFF, $l51);
$l16 = 0;
$l24 = 0;
if ((((namespace\__loadI64($l14 + 40)) !== 0))) { goto B473; }
if (((((namespace\__loadI328U($l14 + 3424)) & 255) === 0))) { goto B473; }
if (((((namespace\__loadI328U($l14 + 3400)) & 255) === 0))) { goto B473; }
$l52 = 0.0;
$t178 = namespace\f245(($l14 + 3408) & 0xFFFFFFFF, $l51);
$t179 = namespace\f245(($l14 + 3384) & 0xFFFFFFFF, $l51);
$l60 = (((($l51 - $t178) - $t179) - $l62) - $l61) - $l63;
if (((((int)(($l60 >= (0.0)))) === 0))) { goto B636; }
$l52 = $l60;
if ((($l60 != (0.0)))) { goto B636; }
$l52 = 0.0;
B636:
$l51 = (F1161::run(($l14 + 3576) & 0xFFFFFFFF, $l52, $l51, $l56, $l57, $l55, $l54));
$t183 = namespace\__loadI32($l1 + 728);
$t184 = namespace\__loadI64($l1 + 736);
F554::run(($l14 + 208) & 0xFFFFFFFF, $t183, $t184, $l20);
namespace\__storeI328($l14 + 1720, 1);
namespace\__storeI64($l14 + 1712, 0);
$l60 = $l63 + $l51;
namespace\__storeF64($l14 + 1704, ((namespace\__loadI328U($l14 + 3269))) ? $l60 : $l51);
$l43 = (F134::run($l19, ($l14 + 208) & 0xFFFFFFFF));
$l16 = (namespace\__loadI64($l1 + 2432));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B474; }
$l44 = (namespace\__loadI32($l1 + 2424));
if ((((namespace\__loadI64($l1 + 2440)) !== 0))) { goto B665; }
namespace\__store24($l14 + 10464, 0, $l16, $l44);
namespace\f579(($l14 + 10464) & 0xFFFFFFFF, $l16, $l16, 1043307385);
$l44 = (namespace\__loadI32($l14 + 10464));
$l16 = (namespace\__loadI64($l14 + 10472));
namespace\__store24($l1 + 2424, (namespace\__loadI64($l14 + 10480)), $l16, $l44);
B665:
namespace\__storeI32((($l44 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l43);
$l16 = 1;
$l24 = 0;
$l45 = 0;
$l44 = 0;
goto B472;
B477:
namespace\f48(521653692, 23);
namespace\__trap();
B476:
namespace\f48(521653692, 32);
namespace\__trap();
B475:
namespace\f48(521653692, 137);
namespace\__trap();
B474:
namespace\f48(521653692, 229);
namespace\__trap();
B473:
$l45 = 0;
B472:
$l64 = $l49 + $l50;
$l51 = ($l37) ? $l59 : (0.0);
$l52 = ($l35) ? $l58 : (0.0);
namespace\__storeF64($l14 + 200, $l60);
namespace\__storeI64($l14 + 192, $l16);
$l43 = (namespace\__loadI328U($l14 + 3472));
if (($l43)) { goto B711; }
if (((($l9 & 1) === 0))) { goto B711; }
if (((namespace\__loadI328U($l14 + 3448)) & 255)) { goto B711; }
if (((($l8 & 1) === 0))) { goto B723; }
if (((((int)(($l12 >= (0.99)))) === 0))) { goto B721; }
$l59 = 0.0;
$t202 = namespace\__loadF64($l4);
$l58 = (($l10 - $t202) - $l52) - $l51;
if (((((int)(($l58 >= (0.0)))) === 0))) { goto B710; }
$l59 = $l58;
if ((($l58 == (0.0)))) { goto B722; }
goto B710;
B723:
if (((((int)(($l12 <= (0.01)))) === 0))) { goto B721; }
$l59 = 0.0;
$t206 = namespace\__loadF64($l4);
$l58 = ((($l46 + $t206) - $l10) - $l52) - $l51;
if (((((int)(($l58 >= (0.0)))) === 0))) { goto B710; }
$l59 = $l58;
if ((($l58 != (0.0)))) { goto B710; }
B722:
$l59 = 0.0;
goto B710;
B721:
$l59 = ($l46 - $l52) - $l51;
goto B710;
B711:
$t209 = namespace\f245(($l14 + 3456) & 0xFFFFFFFF, $l46);
$t210 = namespace\f245(($l14 + 3432) & 0xFFFFFFFF, $l46);
$l59 = ((($l46 - $t209) - $t210) - $l52) - $l51;
B710:
$l58 = $l64 + $l48;
if (($l44)) { goto B761; }
$l56 = 0.0;
$l23 = 0;
$l54 = $l60 - $l63;
if (((((int)(($l54 >= (0.0)))) === 0))) { goto B760; }
$l56 = 0.0;
if ((($l54 == (0.0)))) { goto B760; }
$l56 = $l54;
goto B760;
B761:
$l60 = (namespace\__loadF64($l4 + 24));
namespace\f562(($l14 + 24) & 0xFFFFFFFF, ($l14 + 5072) & 0xFFFFFFFF, $l60);
if ((((namespace\__loadI64($l14 + 24)) === 1))) { goto B778; }
$l23 = 1;
$l56 = 0.0;
goto B760;
B778:
$l23 = 0;
$t217 = namespace\__loadI328U($l14 + 6637);
$t218 = namespace\__loadI64($l14 + 32);
$t219 = F1254::run($t217, \unpack('e', \pack('q', $t218))[1], $l56, $l57, $l55, $l54);
$l56 = (F1161::run(($l14 + 3576) & 0xFFFFFFFF, $t219, $l60, $l56, $l57, $l55, $l54));
B760:
$l54 = $l58 + $l47;
namespace\f562(($l14 + 8) & 0xFFFFFFFF, $l34, $l46);
if ((((namespace\__loadI64($l14 + 8)) !== 1))) { goto B797; }
$t223 = namespace\__loadI328U($l14 + 6637);
$t224 = namespace\__loadI64($l14 + 16);
$l55 = (F563::run($t223, \unpack('e', \pack('q', $t224))[1], $l50, $l49, $l47, $l48));
goto B796;
B797:
if ((($l24 === 0))) { goto B807; }
$l48 = 0.0;
$l34 = 0;
goto B795;
B807:
if ((($l43 === 0))) { goto B819; }
if (((namespace\__loadI328U($l14 + 3448)) & 255)) { goto B818; }
B819:
$l57 = (namespace\__loadF64($l14 + 6528));
if (((($l23 | (((int)(($l57 > (0.001)))) ^ 1)) === 0))) { goto B815; }
F977::run(($l14 + 10464) & 0xFFFFFFFF, $l1, $l2, $l3, 0);
$l55 = 0.0;
$l56 = 0.0;
if (((((int)(($l52 >= (0.0)))) === 0))) { goto B833; }
$l56 = $l52;
if ((($l52 != (0.0)))) { goto B833; }
$l56 = 0.0;
B833:
if (((((int)(($l51 >= (0.0)))) === 0))) { goto B841; }
$l55 = $l51;
if ((($l51 != (0.0)))) { goto B841; }
$l55 = 0.0;
B841:
$t236 = namespace\__loadF64($l14 + 10472);
$l55 = $l56 + $l55;
$l56 = $t236 - $l55;
$l55 = (namespace\__loadF64($l14 + 10464)) - $l55;
if ((($l55 > $l59))) { goto B816; }
if ((($l59 != $l59))) { goto B816; }
if ((($l55 == $l59))) { goto B817; }
$l55 = $l59;
goto B816;
B818:
$l55 = 0.0;
$l56 = $l59 - $l54;
if (((((int)(($l56 >= (0.0)))) === 0))) { goto B796; }
$l55 = $l56;
if ((($l56 != (0.0)))) { goto B796; }
goto B814;
B817:
$l55 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l59))[1]) & (\unpack('q', \pack('e', $l55))[1]))))[1];
B816:
if ((($l56 < $l55))) { goto B874; }
if ((($l55 != $l55))) { goto B874; }
if ((($l56 == $l55))) { goto B879; }
$l56 = $l55;
goto B874;
B879:
$l56 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l55))[1]) | (\unpack('q', \pack('e', $l56))[1]))))[1];
B874:
$l55 = $l56 - $l54;
goto B796;
B815:
if ((((namespace\__loadI328U($l14 + 6637)) === 0))) { goto B890; }
$l55 = 0.0;
$l56 = (($l63 + $l56) * $l57) - $l54;
if (((((int)(($l56 >= (0.0)))) === 0))) { goto B796; }
$l55 = $l56;
if ((($l56 == (0.0)))) { goto B814; }
goto B796;
B890:
$l55 = $l56 * $l57;
goto B796;
B814:
$l55 = 0.0;
B796:
$t250 = F564::run(($l14 + 3576) & 0xFFFFFFFF, $l55, $l46, $l50, $l49, $l47, $l48);
$l48 = $l54 + $t250;
$l34 = 1;
B795:
$l47 = $l46;
if ((($l43 === 0))) { goto B913; }
$l47 = $l46;
if (((($l45 & ((int)((($l36 & 255) === 0)))) === 0))) { goto B913; }
$l47 = $l46;
if (((((namespace\__loadI328U($l14 + 3448)) & 255) === 0))) { goto B913; }
$l47 = 0.0;
$t255 = namespace\f245(($l14 + 3456) & 0xFFFFFFFF, $l46);
$t256 = namespace\f245(($l14 + 3432) & 0xFFFFFFFF, $l46);
$l49 = ($l46 - $t255) - $t256;
if (((((int)(($l49 >= (0.0)))) === 0))) { goto B913; }
$l47 = $l49;
if ((($l49 != (0.0)))) { goto B913; }
$l47 = 0.0;
B913:
$l43 = (namespace\__loadI32($l1 + 4952));
$l45 = ($l43 + 14) & 0xFFFFFFFF;
if ((($l45 < $l43))) { goto B58; }
namespace\__storeI32($l1 + 4952, $l45);
$l49 = (namespace\__loadF64($l4 + 24));
F566::run(($l14 + 80) & 0xFFFFFFFF, $l1, $l2, $l3, $l47, $l49, $l5, $l34, $l48, ($l14 + 192) & 0xFFFFFFFF);
$l43 = (namespace\__loadI32($l1 + 4952));
$l45 = ($l43 + 4294967282) & 0xFFFFFFFF;
if ((($l45 > $l43))) { goto B57; }
namespace\__storeI32($l1 + 4952, $l45);
$l16 = (namespace\__loadI64($l1 + 2432));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B56; }
$l43 = (namespace\__loadI32($l1 + 2424));
if ((((namespace\__loadI64($l1 + 2440)) !== 0))) { goto B955; }
namespace\__store24($l14 + 10464, 0, $l16, $l43);
namespace\f579(($l14 + 10464) & 0xFFFFFFFF, $l16, $l16, 1043307385);
$l43 = (namespace\__loadI32($l14 + 10464));
$l16 = (namespace\__loadI64($l14 + 10472));
namespace\__store24($l1 + 2424, (namespace\__loadI64($l14 + 10480)), $l16, $l43);
B955:
namespace\__storeI32((($l43 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
if (($l44)) { goto B975; }
namespace\__storeI32($l14 + 164, $l20);
B975:
$t273 = namespace\__loadF64($l4);
$t274 = namespace\__loadF64($l14 + 96);
$t275 = namespace\__loadI328U($l14 + 6692);
$l47 = (F1163::run(($l14 + 3456) & 0xFFFFFFFF, ($l14 + 3432) & 0xFFFFFFFF, (int)(($l35 === 0)), (int)(($l37 === 0)), $l52, $l51, $t273, $l46, $t274, $l8, $l9, $l10, $l12, $t275));
$t277 = namespace\__loadF64($l4 + 8);
$t278 = namespace\__loadF64($l14 + 104);
$t279 = namespace\__loadI328U($l14 + 6674);
$l46 = (F1164::run(($l14 + 3408) & 0xFFFFFFFF, ($l14 + 3384) & 0xFFFFFFFF, (int)(($l32 === 0)), (int)(($l33 === 0)), $l62, $l61, $t277, $l49, $t278, $l9, $l11, $l13, $t279));
namespace\f888(($l14 + 3576) & 0xFFFFFFFF);
$t281 = namespace\__loadF64($l14 + 80);
$t282 = namespace\__loadF64($l14 + 88);
F580::run($l1, ($l14 + 80) & 0xFFFFFFFF, $l47 - $t281, $l46 - $t282);
if (($l21 | ((int)(($l38 === 4294967295))))) { goto B994; }
$l16 = (F143::run(($l14 + 80) & 0xFFFFFFFF, ($l1 + 4352) & 0xFFFFFFFF));
$l18 = (namespace\__loadI64($l1 + 4360));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B55; }
$l46 = $l46 - $l53;
$l20 = (namespace\__loadI32($l1 + 4352));
if ((((namespace\__loadI64($l1 + 4368)) !== 0))) { goto B1006; }
namespace\__store24($l14 + 10464, 0, $l18, $l20);
namespace\f144(($l14 + 10464) & 0xFFFFFFFF, $l18, $l18, 1043307385);
$l20 = (namespace\__loadI32($l14 + 10464));
$l18 = (namespace\__loadI64($l14 + 10472));
namespace\__store24($l1 + 4352, (namespace\__loadI64($l14 + 10480)), $l18, $l20);
B1006:
$l20 = ($l20 + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
namespace\__storeF64($l20 + 352, $l46);
namespace\__storeI32($l20 + 344, $l38);
namespace\__storeI328($l20 + 336, 1);
B994:
namespace\__copy($__bloodpdfEngineM, $l0, ($l14 + 80) & 0xFFFFFFFF, 112);
B59:
$__bloodpdfEngineG0 = ($l14 + 13664) & 0xFFFFFFFF;
return;
B58:
namespace\f45(521653692, 507);
namespace\__trap();
B57:
namespace\f45(521653692, 526);
namespace\__trap();
B56:
namespace\f48(521653692, 530);
namespace\__trap();
B55:
namespace\f48(521653692, 613);
namespace\__trap();
}
}
