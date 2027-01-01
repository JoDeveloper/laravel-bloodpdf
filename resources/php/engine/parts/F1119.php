<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1119 {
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
$l45 = 0.0;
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
$l14 = ($__bloodpdfEngineG0 - 13552) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
if ((((namespace\__loadI32($l1 + 3616)) <= 255))) { goto B59; }
F691::run($l0, 0, 0);
goto B58;
B59:
$l15 = 0;
$l16 = (namespace\__loadI64($l1 + 1424));
$l17 = $l3;
if ((!(($l17 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B67; }
$l15 = (namespace\__loadI32((((namespace\__loadI32($l1 + 1416)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B67:
namespace\__fill($__bloodpdfEngineM, ($l14 + 10000) & 0xFFFFFFFF, 0, 272);
$t6 = namespace\__loadI64($l1 + 264);
if ((!(($l15 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN)))) { goto B79; }
if (((((int)(((namespace\__loadI64((((((namespace\__loadI32($l1 + 256)) + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1336) & 0xFFFFFFFF))) === 0))) === 0))) { goto B83; }
$l18 = 1;
$l19 = $l15;
goto B78;
B83:
$l20 = ($l14 + 9856) & 0xFFFFFFFF;
$l21 = ($l14 + 9832) & 0xFFFFFFFF;
$l22 = ($l14 + 9800) & 0xFFFFFFFF;
F561::run(($l14 + 10376) & 0xFFFFFFFF, $l1, $l15);
$l23 = (namespace\__loadI32($l14 + 11704));
namespace\__storeI64($l14 + 11704, 0);
$l24 = (namespace\__loadI64($l14 + 11712));
namespace\__storeI64($l14 + 11712, 0);
$l25 = (namespace\__loadI64($l14 + 11720));
namespace\__storeI64($l14 + 11720, 0);
$l26 = ($l4 + 16) & 0xFFFFFFFF;
$l27 = ($l4 + 24) & 0xFFFFFFFF;
$l28 = (($l14 + 10272) & 0xFFFFFFFF) | 2;
$l29 = (($l14 + 10272) & 0xFFFFFFFF) | 1;
$l30 = ($l14 + 10112) & 0xFFFFFFFF;
$l31 = ($l14 + 10248) & 0xFFFFFFFF;
$l32 = ($l14 + 10216) & 0xFFFFFFFF;
$l33 = ($l14 + 10152) & 0xFFFFFFFF;
$l34 = ($l14 + 10089) & 0xFFFFFFFF;
$l35 = ($l14 + 9904) & 0xFFFFFFFF;
$l19 = ((($l14 + 10296) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l16 = $l24;
$l36 = $l23;
$l37 = 0;
$l38 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B124; }
namespace\__copy($__bloodpdfEngineM, ($l14 + 10296) & 0xFFFFFFFF, $l36, 80);
if ((($l25 !== 0))) { goto B128; }
F926::run(($l14 + 10296) & 0xFFFFFFFF);
B128:
$l39 = (namespace\__loadI64($l14 + 10312));
namespace\__storeI64($l14 + 10288, $l39);
$l40 = (namespace\__loadI64($l14 + 10304));
namespace\__storeI64($l14 + 10280, $l40);
$l41 = (namespace\__loadI64($l14 + 10296));
namespace\__storeI64($l14 + 10272, $l41);
namespace\__storeI64($l14 + 10296, 0);
namespace\__storeI64($l14 + 10304, 0);
namespace\__storeI64($l14 + 10312, 0);
$l42 = ($l41 & 0xFFFFFFFF);
$l43 = (int)(($l39 < -6917529027641081856));
$l18 = ($l43) ? (($l14 + 10272) & 0xFFFFFFFF) : $l42;
$l39 = ($l43) ? (((($l39 >> 56) & 255)) & 31) : $l40;
$l40 = (\is_int($v64 = $l39 + -6) ? $v64 : namespace\__add64($l39, -6));
if ((!((4 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B150; }
if ((($l39 !== 3))) { goto B149; }
$l44 = $l27;
$t21 = namespace\__loadI648U((($l43) ? $l29 : (($l42 + 1) & 0xFFFFFFFF)));
$t22 = namespace\__loadI648U($l18);
$t23 = namespace\__loadI648U((($l43) ? $l28 : (($l42 + 2) & 0xFFFFFFFF)));
if (((((($t21 << (8 & 63)) | $t22) | ($t23 << (16 & 63))) !== 7368564))) { goto B149; }
goto B148;
B150:
$t25 = ($l40 & 0xFFFFFFFF);
if ($t25 === 0) { goto B166; } elseif ($t25 === 1) { goto B149; } elseif ($t25 === 2) { goto B149; } elseif ($t25 === 3) { goto B149; } elseif ($t25 === 4) { goto B165; } else { goto B166; }
B166:
$l44 = $l27;
$t26 = namespace\__loadI6432U((($l43) ? $l28 : (($l42 + 2) & 0xFFFFFFFF)));
$t27 = namespace\__loadI6432U($l18);
$l40 = ($t26 << (32 & 63)) | $t27;
if ((($l40 === 7885649516067843938))) { goto B148; }
$l44 = $l27;
if ((($l40 !== 8388068008381736296))) { goto B149; }
goto B148;
B165:
$l44 = (namespace\__loadI328U((($l43) ? $l29 : (($l42 + 1) & 0xFFFFFFFF))));
if ((($l44 === 97))) { goto B181; }
if ((($l44 !== 105))) { goto B149; }
$l44 = $l27;
if (((namespace\f21($l18, 1051904, 10)))) { goto B149; }
goto B148;
B181:
$l44 = $l27;
if ((((namespace\f21($l18, 1051893, 10)) === 0))) { goto B148; }
B149:
$l44 = $l26;
B148:
$l40 = (namespace\__loadI64($l19));
namespace\__storeI64($l19, 0);
namespace\__storeI64($l35, $l40);
$l40 = (namespace\__loadI64($l19 + 8));
namespace\__storeI64($l19 + 8, 0);
namespace\__storeI64($l35 + 8, $l40);
$l40 = (namespace\__loadI64($l19 + 16));
namespace\__storeI64($l19 + 16, 0);
namespace\__storeI64($l35 + 16, $l40);
namespace\__storeI328($l14 + 10088, 0);
namespace\__storeI328($l14 + 10000, 0);
$l45 = (namespace\__loadF64($l1 + 3520));
$l46 = (namespace\__loadF64($l1 + 3528));
$l40 = (namespace\__loadI64($l44));
$l47 = (namespace\__loadF64($l14 + 10360));
$l48 = (namespace\__loadF64($l14 + 10368));
$l49 = (namespace\__loadF64($l14 + 13184));
$l50 = (namespace\__loadF64($l14 + 10344));
$l51 = (namespace\__loadF64($l14 + 10352));
namespace\__copy($__bloodpdfEngineM, $l34, ($l14 + 9881) & 0xFFFFFFFF, 47);
namespace\__storeI64($l33, 0);
namespace\__storeI64($l33 + 8, 0);
namespace\__storeI64($l33 + 16, 0);
namespace\__storeI64($l32, 0);
namespace\__storeI64($l32 + 8, 0);
namespace\__storeI64($l31, 0);
namespace\__storeI64($l31 + 8, 0);
namespace\__storeI64($l31 + 13, 0);
namespace\__storeI64($l14 + 10144, $l40);
namespace\__storeI64($l14 + 10136, 1);
namespace\__storeF64($l14 + 10208, $l51);
namespace\__storeF64($l14 + 10200, $l46);
namespace\__storeF64($l14 + 10192, $l45);
namespace\__storeF64($l14 + 10184, $l50);
namespace\__storeF64($l14 + 10176, $l49);
namespace\__storeF64($l14 + 10240, $l48);
namespace\__storeF64($l14 + 10232, $l47);
$l39 = (\is_int($v64 = $l39 + -3) ? $v64 : namespace\__add64($l39, -3));
if ((((3 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B249; }
$t49 = ($l39 & 0xFFFFFFFF);
if ($t49 === 0) { goto B257; } elseif ($t49 === 1) { goto B254; } elseif ($t49 === 2) { goto B256; } elseif ($t49 === 3) { goto B255; } else { goto B257; }
B257:
$t50 = namespace\__loadI648U((($l43) ? $l29 : (($l42 + 1) & 0xFFFFFFFF)));
$t51 = namespace\__loadI648U($l18);
$t52 = namespace\__loadI648U((($l43) ? $l28 : (($l42 + 2) & 0xFFFFFFFF)));
if (((((($t50 << (8 & 63)) | $t51) | ($t52 << (16 & 63))) === 7368564))) { goto B253; }
goto B249;
B256:
$t54 = namespace\__loadI6432U((($l43) ? $l29 : (($l42 + 1) & 0xFFFFFFFF)));
$t55 = namespace\__loadI6432U($l18);
if ((((($t54 << (32 & 63)) | $t55) === 8388068008398383474))) { goto B253; }
goto B249;
B255:
$t57 = namespace\__loadI6432U((($l43) ? $l28 : (($l42 + 2) & 0xFFFFFFFF)));
$t58 = namespace\__loadI6432U($l18);
if ((((($t57 << (32 & 63)) | $t58) === 7885649516067843938))) { goto B253; }
goto B249;
B254:
if ((((namespace\__loadI32($l18)) !== 1952867692))) { goto B249; }
B253:
namespace\__zero24($l14 + 9976);
F2020::run($l1, $l6, $l7, ($l14 + 9976) & 0xFFFFFFFF, 0);
namespace\__storeI64($l21 + 16, (namespace\__loadI64($l14 + 10288)));
namespace\__storeI64($l21 + 8, (namespace\__loadI64($l14 + 10280)));
namespace\__storeI64($l21, (namespace\__loadI64($l14 + 10272)));
$l39 = (namespace\__loadI64($l14 + 9848));
if ((($l39 > 0))) { goto B295; }
if ((($l39 !== -5764607523034234880))) { goto B294; }
B295:
namespace\f73($l21);
B294:
namespace\__storeI64($l20 + 16, (namespace\__loadI64($l14 + 9992)));
namespace\__storeI64($l20 + 8, (namespace\__loadI64($l14 + 9984)));
namespace\__storeI64($l20, (namespace\__loadI64($l14 + 9976)));
namespace\__storeI64($l22, (namespace\__loadI64($l4)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l22 + 24, (namespace\__loadI64($l4 + 24)));
namespace\__storeI328($l14 + 9792, 1);
if ((((namespace\__loadI328U($l14 + 10000)) !== 1))) { goto B320; }
F2021::run(($l14 + 10000) & 0xFFFFFFFF);
B320:
namespace\__copy($__bloodpdfEngineM, ($l14 + 10000) & 0xFFFFFFFF, ($l14 + 9792) & 0xFFFFFFFF, 88);
B249:
F1002::run(($l14 + 6664) & 0xFFFFFFFF, ($l14 + 10000) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l14 + 6664)) !== 1))) { goto B123; }
$t79 = namespace\__loadI64($l14 + 10168);
$l39 = (namespace\__loadI64($l14 + 10128));
$t81 = namespace\__loadI64($l14 + 10120);
if ((($t79 !== ((($l39 < -6917529027641081856)) ? (((($l39 >> 56) & 255)) & 31) : $t81)))) { goto B123; }
$l45 = (namespace\__loadF64($l14 + 6672));
if ((((namespace\__loadI328U($l14 + 10000)) !== 1))) { goto B340; }
F2021::run(($l14 + 10000) & 0xFFFFFFFF);
$l39 = (namespace\__loadI64($l14 + 10128));
B340:
namespace\__fill($__bloodpdfEngineM, ($l14 + 10000) & 0xFFFFFFFF, 0, 88);
if ((($l39 < 1))) { goto B349; }
namespace\f64($l30);
B349:
namespace\__zero24($l30);
$l43 = 1;
goto B122;
B124:
$l16 = (namespace\__loadI64(0 + 1298840));
$l39 = $l16 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l39 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1)))) | ($l16 & -4294967296));
F928::run($l23, ($l23) ? ((($l25 === 0)) ? $l24 : 0) : $l24, $l25);
namespace\__storeI6432(0 + 1298840, $l16);
$l19 = (namespace\__loadI328U($l14 + 11744));
$l43 = ($l19) ? (($l14 + 13529) & 0xFFFFFFFF) : (($l14 + 13506) & 0xFFFFFFFF);
$l36 = (namespace\__loadI32($l43 + 7));
$l52 = (namespace\__loadF64($l43 + 15));
namespace\__copy($__bloodpdfEngineM, ($l14 + 6664) & 0xFFFFFFFF, ($l14 + 10376) & 0xFFFFFFFF, 3128);
$l18 = (int)((((($l19) ? $l38 : $l37) & 255) !== 1));
$l19 = (F140::run($l1, ($l14 + 6664) & 0xFFFFFFFF));
$l16 = (namespace\__loadI64($l1 + 1424));
goto B78;
B123:
namespace\__storeI328($l14 + 10088, 0);
if ((((namespace\__loadI328U($l14 + 10000)) !== 1))) { goto B382; }
F2021::run(($l14 + 10000) & 0xFFFFFFFF);
B382:
namespace\__fill($__bloodpdfEngineM, ($l14 + 10000) & 0xFFFFFFFF, 0, 88);
if ((((namespace\__loadI64($l14 + 10128)) < 1))) { goto B389; }
namespace\f64($l30);
B389:
namespace\__zero24($l30);
namespace\__storeI64($l14 + 9968, 0);
namespace\__storeI64($l14 + 9960, 48);
$l43 = 0;
namespace\__storeI32($l14 + 9956, 0);
namespace\__storeI32($l14 + 9952, 1092418);
namespace\f192(($l14 + 10272) & 0xFFFFFFFF, ($l14 + 9952) & 0xFFFFFFFF);
namespace\f187(($l14 + 9952) & 0xFFFFFFFF, 1054494, 12, 2183022735);
$t98 = namespace\__loadI32($l14 + 9952);
$t99 = namespace\__loadI32($l14 + 9956);
$t100 = namespace\__loadI64($l14 + 9960);
$t101 = namespace\__loadI64($l14 + 9968);
F554::run($l1, $t98, $t99, $t100, $t101);
$l45 = 0.0;
B122:
namespace\__storeI328($l14 + 9944, $l43);
namespace\__storeI64($l14 + 9936, 0);
namespace\__storeF64($l14 + 9928, $l45);
$l39 = (namespace\__loadI64($l14 + 10288));
$t103 = namespace\__loadI64($l14 + 10280);
$l43 = (int)(($l39 < -6917529027641081856));
$l39 = namespace\__add64((($l43) ? (((($l39 >> 56) & 255)) & 31) : $t103), -3);
if ((((3 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B415; }
$t105 = namespace\__loadI32($l14 + 10272);
$l43 = ($l43) ? (($l14 + 10272) & 0xFFFFFFFF) : $t105;
$t106 = ($l39 & 0xFFFFFFFF);
if ($t106 === 0) { goto B427; } elseif ($t106 === 1) { goto B415; } elseif ($t106 === 2) { goto B415; } elseif ($t106 === 3) { goto B426; } else { goto B427; }
B427:
if (((namespace\f21($l43, 1054371, 3)))) { goto B415; }
$l43 = ($l14 + 13529) & 0xFFFFFFFF;
$l38 = (namespace\__loadI328U($l14 + 10088));
goto B425;
B426:
if (((namespace\f21($l43, 1055336, 6)))) { goto B415; }
$l43 = ($l14 + 13506) & 0xFFFFFFFF;
$l37 = (namespace\__loadI328U($l14 + 10088));
B425:
namespace\__storeI64($l43 + 15, (namespace\__loadI64($l34 + 15)));
namespace\__storeI64($l43 + 8, (namespace\__loadI64($l34 + 8)));
namespace\__storeI64($l43, (namespace\__loadI64($l34)));
B415:
F1004::run(($l14 + 10376) & 0xFFFFFFFF, ($l14 + 10272) & 0xFFFFFFFF, ($l14 + 9928) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l14 + 10288)) < 1))) { goto B454; }
namespace\f64(($l14 + 10272) & 0xFFFFFFFF);
B454:
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l36 = ($l36 + 80) & 0xFFFFFFFF;
continue 1;
}
B79:
namespace\f48(1091511367, 2);
namespace\__trap();
B78:
if ((!(($l17 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B473; }
$l43 = (namespace\__loadI32($l1 + 1416));
if ((((namespace\__loadI64($l1 + 1432)) !== 0))) { goto B478; }
namespace\__store24($l14 + 10376, 0, $l16, $l43);
F586::run(($l14 + 10376) & 0xFFFFFFFF, $l16, $l16, 1043307385);
$l43 = (namespace\__loadI32($l14 + 10376));
$l16 = (namespace\__loadI64($l14 + 10384));
namespace\__store24($l1 + 1416, (namespace\__loadI64($l14 + 10392)), $l16, $l43);
B478:
namespace\__storeI32((($l43 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l19);
$t125 = namespace\__loadI64($l1 + 264);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t125 ^ \PHP_INT_MIN)))) { goto B472; }
$t127 = namespace\__loadI32($l1 + 256);
namespace\__copy($__bloodpdfEngineM, ($l14 + 3536) & 0xFFFFFFFF, ($t127 + ((($l19 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F136::run(($l14 + 3536) & 0xFFFFFFFF);
$l45 = (namespace\__loadF64($l4 + 16));
F143::run(($l14 + 3504) & 0xFFFFFFFF, ($l14 + 3536) & 0xFFFFFFFF, $l45);
F144::run(($l14 + 3472) & 0xFFFFFFFF, ($l14 + 3536) & 0xFFFFFFFF);
F568::run(($l14 + 3440) & 0xFFFFFFFF, ($l14 + 3536) & 0xFFFFFFFF, $l45);
namespace\__storeI64($l14 + 3432, (namespace\__loadI64($l14 + 4976)));
namespace\__storeI64($l14 + 3424, (namespace\__loadI64($l14 + 4968)));
namespace\__storeI64($l14 + 3416, (namespace\__loadI64($l14 + 4960)));
namespace\__storeI64($l14 + 3392, (namespace\__loadI64($l14 + 4912)));
namespace\__storeI64($l14 + 3400, (namespace\__loadI64($l14 + 4920)));
namespace\__storeI64($l14 + 3408, (namespace\__loadI64($l14 + 4928)));
namespace\__storeI64($l14 + 3368, (namespace\__loadI64($l14 + 4888)));
namespace\__storeI64($l14 + 3376, (namespace\__loadI64($l14 + 4896)));
namespace\__storeI64($l14 + 3384, (namespace\__loadI64($l14 + 4904)));
namespace\__storeI64($l14 + 3360, (namespace\__loadI64($l14 + 4952)));
namespace\__storeI64($l14 + 3352, (namespace\__loadI64($l14 + 4944)));
namespace\__storeI64($l14 + 3344, (namespace\__loadI64($l14 + 4936)));
$l46 = (namespace\__loadF64($l14 + 3480));
$l47 = (namespace\__loadF64($l14 + 3496));
$l48 = (namespace\__loadF64($l14 + 3528));
$l49 = (namespace\__loadF64($l14 + 3512));
$l53 = (namespace\__loadF64($l14 + 3488));
$l54 = (namespace\__loadF64($l14 + 3472));
$l55 = (namespace\__loadF64($l14 + 3504));
$l56 = (namespace\__loadF64($l14 + 3520));
$l57 = (namespace\__loadF64($l14 + 3464));
$l33 = (namespace\__loadI328U($l14 + 5216));
$l58 = (namespace\__loadF64($l14 + 3448));
$l35 = (namespace\__loadI328U($l14 + 5168));
$l50 = (namespace\__loadF64($l14 + 3440));
$l30 = (namespace\__loadI328U($l14 + 5144));
$l51 = (namespace\__loadF64($l14 + 3456));
$l31 = (namespace\__loadI328U($l14 + 5192));
F869::run(($l14 + 48) & 0xFFFFFFFF, ($l1 + 1472) & 0xFFFFFFFF, $l3);
$l16 = (namespace\__loadI64($l14 + 64));
namespace\__storeI64($l14 + 3336, $l16);
namespace\__storeI64($l14 + 3328, (namespace\__loadI64($l14 + 56)));
namespace\__storeI64($l14 + 3320, (namespace\__loadI64($l14 + 48)));
$t160 = namespace\__loadI64($l1 + 1624);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t160 ^ \PHP_INT_MIN)))) { goto B471; }
$l59 = ($l55 + $l56) + $l54;
$t163 = namespace\__loadI328U((((((namespace\__loadI32($l1 + 1616)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$l42 = (F1165::run(($l14 + 3320) & 0xFFFFFFFF, $t163));
if ((($l16 < 1))) { goto B581; }
namespace\f64(($l14 + 3320) & 0xFFFFFFFF);
B581:
$l60 = ($l31) ? $l51 : (0.0);
$l61 = ($l30) ? $l50 : (0.0);
$l62 = $l59 + $l53;
$l44 = (namespace\__loadI328U($l14 + 6571));
if ((($l44 !== 8))) { goto B589; }
$l32 = ($l14 + 4984) & 0xFFFFFFFF;
$l59 = 0.0;
$l16 = 0;
$l22 = 1;
$l34 = (namespace\__loadI328U($l14 + 5000));
$l44 = 1;
$l43 = 1;
goto B468;
B589:
$l43 = 1;
$l32 = ($l14 + 4984) & 0xFFFFFFFF;
$l59 = 0.0;
$l16 = 0;
$l34 = (namespace\__loadI328U($l14 + 5000));
$l44 = (int)(($l44 === 9));
if ((((($l42 | $l44) & 1) === 0))) { goto B610; }
$l22 = 1;
goto B468;
B610:
$l50 = (namespace\__loadF64($l4 + 24));
namespace\f569(($l14 + 32) & 0xFFFFFFFF, ($l14 + 5008) & 0xFFFFFFFF, $l50);
$l16 = 0;
$l22 = 0;
if ((((namespace\__loadI64($l14 + 32)) !== 0))) { goto B469; }
if (((((namespace\__loadI328U($l14 + 3384)) & 255) === 0))) { goto B469; }
if (((((namespace\__loadI328U($l14 + 3360)) & 255) === 0))) { goto B469; }
$l51 = 0.0;
$t178 = namespace\f253(($l14 + 3368) & 0xFFFFFFFF, $l50);
$t179 = namespace\f253(($l14 + 3344) & 0xFFFFFFFF, $l50);
$l59 = (((($l50 - $t178) - $t179) - $l61) - $l60) - $l62;
if (((((int)(($l59 >= (0.0)))) === 0))) { goto B632; }
$l51 = $l59;
if ((($l59 != (0.0)))) { goto B632; }
$l51 = 0.0;
B632:
$l50 = (F1120::run(($l14 + 3536) & 0xFFFFFFFF, $l51, $l50, $l55, $l56, $l54, $l53));
F561::run(($l14 + 192) & 0xFFFFFFFF, $l1, $l19);
namespace\__storeI328($l14 + 1680, 1);
namespace\__storeI64($l14 + 1672, 0);
$l59 = $l62 + $l50;
namespace\__storeF64($l14 + 1664, ((namespace\__loadI328U($l14 + 3229))) ? $l59 : $l50);
$l42 = (F140::run($l1, ($l14 + 192) & 0xFFFFFFFF));
$l16 = (namespace\__loadI64($l1 + 1424));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B470; }
$l43 = (namespace\__loadI32($l1 + 1416));
if ((((namespace\__loadI64($l1 + 1432)) !== 0))) { goto B659; }
namespace\__store24($l14 + 10376, 0, $l16, $l43);
F586::run(($l14 + 10376) & 0xFFFFFFFF, $l16, $l16, 1043307385);
$l43 = (namespace\__loadI32($l14 + 10376));
$l16 = (namespace\__loadI64($l14 + 10384));
namespace\__store24($l1 + 1416, (namespace\__loadI64($l14 + 10392)), $l16, $l43);
B659:
namespace\__storeI32((($l43 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l42);
$l16 = 1;
$l22 = 0;
$l44 = 0;
$l43 = 0;
goto B468;
B473:
namespace\f48(521653692, 23);
namespace\__trap();
B472:
namespace\f48(521653692, 32);
namespace\__trap();
B471:
namespace\f48(521653692, 137);
namespace\__trap();
B470:
namespace\f48(521653692, 229);
namespace\__trap();
B469:
$l44 = 0;
B468:
$l63 = $l48 + $l49;
$l50 = ($l35) ? $l58 : (0.0);
$l51 = ($l33) ? $l57 : (0.0);
namespace\__storeF64($l14 + 184, $l59);
namespace\__storeI64($l14 + 176, $l16);
$l42 = (namespace\__loadI328U($l14 + 3432));
if (($l42)) { goto B705; }
if (((($l9 & 1) === 0))) { goto B705; }
if (((namespace\__loadI328U($l14 + 3408)) & 255)) { goto B705; }
if (((($l8 & 1) === 0))) { goto B717; }
if (((((int)(($l12 >= (0.99)))) === 0))) { goto B715; }
$l58 = 0.0;
$t200 = namespace\__loadF64($l4);
$l57 = (($l10 - $t200) - $l51) - $l50;
if (((((int)(($l57 >= (0.0)))) === 0))) { goto B704; }
$l58 = $l57;
if ((($l57 == (0.0)))) { goto B716; }
goto B704;
B717:
if (((((int)(($l12 <= (0.01)))) === 0))) { goto B715; }
$l58 = 0.0;
$t204 = namespace\__loadF64($l4);
$l57 = ((($l45 + $t204) - $l10) - $l51) - $l50;
if (((((int)(($l57 >= (0.0)))) === 0))) { goto B704; }
$l58 = $l57;
if ((($l57 != (0.0)))) { goto B704; }
B716:
$l58 = 0.0;
goto B704;
B715:
$l58 = ($l45 - $l51) - $l50;
goto B704;
B705:
$t207 = namespace\f253(($l14 + 3416) & 0xFFFFFFFF, $l45);
$t208 = namespace\f253(($l14 + 3392) & 0xFFFFFFFF, $l45);
$l58 = ((($l45 - $t207) - $t208) - $l51) - $l50;
B704:
$l57 = $l63 + $l47;
if (($l43)) { goto B755; }
$l55 = 0.0;
$l21 = 0;
$l53 = $l59 - $l62;
if (((((int)(($l53 >= (0.0)))) === 0))) { goto B754; }
$l55 = 0.0;
if ((($l53 == (0.0)))) { goto B754; }
$l55 = $l53;
goto B754;
B755:
$l59 = (namespace\__loadF64($l4 + 24));
namespace\f569(($l14 + 16) & 0xFFFFFFFF, ($l14 + 5008) & 0xFFFFFFFF, $l59);
if ((((namespace\__loadI64($l14 + 16)) === 1))) { goto B772; }
$l21 = 1;
$l55 = 0.0;
goto B754;
B772:
$l21 = 0;
$t215 = namespace\__loadI328U($l14 + 6573);
$t216 = namespace\__loadI64($l14 + 24);
$t217 = F1187::run($t215, \unpack('e', \pack('q', $t216))[1], $l55, $l56, $l54, $l53);
$l55 = (F1120::run(($l14 + 3536) & 0xFFFFFFFF, $t217, $l59, $l55, $l56, $l54, $l53));
B754:
$l53 = $l57 + $l46;
namespace\f569($l14, $l32, $l45);
if ((((namespace\__loadI64($l14)) !== 1))) { goto B791; }
$t221 = namespace\__loadI328U($l14 + 6573);
$t222 = namespace\__loadI64($l14 + 8);
$l54 = (F570::run($t221, \unpack('e', \pack('q', $t222))[1], $l49, $l48, $l46, $l47));
goto B790;
B791:
if ((($l22 === 0))) { goto B801; }
$l47 = 0.0;
$l32 = 0;
goto B789;
B801:
if ((($l42 === 0))) { goto B814; }
if (((namespace\__loadI328U($l14 + 3408)) & 255)) { goto B813; }
B814:
$l56 = (namespace\__loadF64($l14 + 6464));
if (((($l21 | (((int)(($l56 > (0.001)))) ^ 1)) === 0))) { goto B810; }
F940::run(($l14 + 10376) & 0xFFFFFFFF, $l1, $l2, $l3, 0);
$l54 = 0.0;
$l55 = 0.0;
if (((((int)(($l51 >= (0.0)))) === 0))) { goto B828; }
$l55 = $l51;
if ((($l51 != (0.0)))) { goto B828; }
$l55 = 0.0;
B828:
if (((((int)(($l50 >= (0.0)))) === 0))) { goto B836; }
$l54 = $l50;
if ((($l50 != (0.0)))) { goto B836; }
$l54 = 0.0;
B836:
$t234 = namespace\__loadF64($l14 + 10384);
$l54 = $l55 + $l54;
$l55 = $t234 - $l54;
$l54 = (namespace\__loadF64($l14 + 10376)) - $l54;
if ((($l54 > $l58))) { goto B811; }
if ((($l58 != $l58))) { goto B811; }
if ((($l54 == $l58))) { goto B812; }
$l54 = $l58;
goto B811;
B813:
$l54 = 0.0;
$l55 = $l58 - $l53;
if (((((int)(($l55 >= (0.0)))) === 0))) { goto B790; }
$l54 = $l55;
if ((($l55 == (0.0)))) { goto B809; }
goto B790;
B812:
$l54 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l58))[1]) & (\unpack('q', \pack('e', $l54))[1]))))[1];
B811:
if ((($l55 < $l54))) { goto B869; }
if ((($l54 != $l54))) { goto B869; }
if ((($l55 == $l54))) { goto B874; }
$l55 = $l54;
goto B869;
B874:
$l55 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l54))[1]) | (\unpack('q', \pack('e', $l55))[1]))))[1];
B869:
$l54 = $l55 - $l53;
goto B790;
B810:
if ((((namespace\__loadI328U($l14 + 6573)) === 0))) { goto B808; }
$l54 = 0.0;
$l55 = (($l62 + $l55) * $l56) - $l53;
if (((((int)(($l55 >= (0.0)))) === 0))) { goto B790; }
$l54 = $l55;
if ((($l55 != (0.0)))) { goto B790; }
B809:
$l54 = 0.0;
goto B790;
B808:
$l54 = $l55 * $l56;
B790:
$t248 = F571::run(($l14 + 3536) & 0xFFFFFFFF, $l54, $l45, $l49, $l48, $l46, $l47);
$l47 = $l53 + $t248;
$l32 = 1;
B789:
$l46 = $l45;
if ((($l42 === 0))) { goto B906; }
$l46 = $l45;
if (((($l44 & ((int)((($l34 & 255) === 0)))) === 0))) { goto B906; }
$l46 = $l45;
if (((((namespace\__loadI328U($l14 + 3408)) & 255) === 0))) { goto B906; }
$l46 = 0.0;
$t253 = namespace\f253(($l14 + 3416) & 0xFFFFFFFF, $l45);
$t254 = namespace\f253(($l14 + 3392) & 0xFFFFFFFF, $l45);
$l48 = ($l45 - $t253) - $t254;
if (((((int)(($l48 >= (0.0)))) === 0))) { goto B906; }
$l46 = $l48;
if ((($l48 != (0.0)))) { goto B906; }
$l46 = 0.0;
B906:
$l42 = (namespace\__loadI32($l1 + 3620));
$l44 = ($l42 + 14) & 0xFFFFFFFF;
if ((($l44 < $l42))) { goto B57; }
namespace\__storeI32($l1 + 3620, $l44);
$l48 = (namespace\__loadF64($l4 + 24));
F573::run(($l14 + 72) & 0xFFFFFFFF, $l1, $l2, $l3, $l46, $l48, $l5, $l32, $l47, ($l14 + 176) & 0xFFFFFFFF);
$l42 = (namespace\__loadI32($l1 + 3620));
$l44 = ($l42 + 4294967282) & 0xFFFFFFFF;
if ((($l44 > $l42))) { goto B56; }
namespace\__storeI32($l1 + 3620, $l44);
$l16 = (namespace\__loadI64($l1 + 1424));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B55; }
$l42 = (namespace\__loadI32($l1 + 1416));
if ((((namespace\__loadI64($l1 + 1432)) !== 0))) { goto B948; }
namespace\__store24($l14 + 10376, 0, $l16, $l42);
F586::run(($l14 + 10376) & 0xFFFFFFFF, $l16, $l16, 1043307385);
$l42 = (namespace\__loadI32($l14 + 10376));
$l16 = (namespace\__loadI64($l14 + 10384));
namespace\__store24($l1 + 1416, (namespace\__loadI64($l14 + 10392)), $l16, $l42);
B948:
namespace\__storeI32((($l42 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
if (($l43)) { goto B968; }
namespace\__storeI32($l14 + 156, $l19);
B968:
$t271 = namespace\__loadF64($l4);
$t272 = namespace\__loadF64($l14 + 88);
$t273 = namespace\__loadI328U($l14 + 6628);
$l46 = (F1122::run(($l14 + 3416) & 0xFFFFFFFF, ($l14 + 3392) & 0xFFFFFFFF, (int)(($l33 === 0)), (int)(($l35 === 0)), $l51, $l50, $t271, $l45, $t272, $l8, $l9, $l10, $l12, $t273));
$t275 = namespace\__loadF64($l4 + 8);
$t276 = namespace\__loadF64($l14 + 96);
$t277 = namespace\__loadI328U($l14 + 6610);
$l45 = (F1123::run(($l14 + 3368) & 0xFFFFFFFF, ($l14 + 3344) & 0xFFFFFFFF, (int)(($l30 === 0)), (int)(($l31 === 0)), $l61, $l60, $t275, $l48, $t276, $l9, $l11, $l13, $t277));
namespace\f860(($l14 + 3536) & 0xFFFFFFFF);
$t279 = namespace\__loadF64($l14 + 72);
$t280 = namespace\__loadF64($l14 + 80);
F113::run($l1, ($l14 + 72) & 0xFFFFFFFF, $l46 - $t279, $l45 - $t280);
if (($l18 | ((int)(($l36 === 4294967295))))) { goto B987; }
$l16 = (F148::run(($l14 + 72) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF));
$l39 = (namespace\__loadI64($l1 + 3088));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B54; }
$l45 = $l45 - $l52;
$l19 = (namespace\__loadI32($l1 + 3080));
if ((((namespace\__loadI64($l1 + 3096)) !== 0))) { goto B999; }
namespace\__store24($l14 + 10376, 0, $l39, $l19);
namespace\f149(($l14 + 10376) & 0xFFFFFFFF, $l39, $l39, 1043307385);
$l19 = (namespace\__loadI32($l14 + 10376));
$l39 = (namespace\__loadI64($l14 + 10384));
namespace\__store24($l1 + 3080, (namespace\__loadI64($l14 + 10392)), $l39, $l19);
B999:
$l19 = ($l19 + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
namespace\__storeF64((($l19 + 352) & 0xFFFFFFFF), $l45);
namespace\__storeI32((($l19 + 344) & 0xFFFFFFFF), $l36);
namespace\__storeI328((($l19 + 336) & 0xFFFFFFFF), 1);
B987:
namespace\__copy($__bloodpdfEngineM, $l0, ($l14 + 72) & 0xFFFFFFFF, 104);
B58:
$__bloodpdfEngineG0 = ($l14 + 13552) & 0xFFFFFFFF;
return;
B57:
namespace\f45(521653692, 507);
namespace\__trap();
B56:
namespace\f45(521653692, 526);
namespace\__trap();
B55:
namespace\f48(521653692, 530);
namespace\__trap();
B54:
namespace\f48(521653692, 613);
namespace\__trap();
}
}
