<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1123 {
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
$l14 = ($__bloodpdfEngineG0 - 13552) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
if ((((namespace\__loadI32($l1 + 4640)) <= 255))) { goto B60; }
F679::run($l0, 0, 0);
goto B59;
B60:
$l15 = 0;
$l16 = (namespace\__loadI64($l1 + 2432));
$l17 = $l3;
if ((!(($l17 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B68; }
$l15 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B68:
namespace\__fill($__bloodpdfEngineM, ($l14 + 10000) & 0xFFFFFFFF, 0, 272);
$t6 = namespace\__loadI64($l1 + 736);
if ((!(($l15 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN)))) { goto B80; }
$l18 = ($l1 + 472) & 0xFFFFFFFF;
if (((((int)(((namespace\__loadI64((((((namespace\__loadI32($l1 + 728)) + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1336) & 0xFFFFFFFF))) === 0))) === 0))) { goto B85; }
$l19 = 1;
$l20 = $l15;
goto B79;
B85:
$l21 = ($l14 + 9856) & 0xFFFFFFFF;
$l22 = ($l14 + 9832) & 0xFFFFFFFF;
$l23 = ($l14 + 9800) & 0xFFFFFFFF;
F544::run(($l14 + 10376) & 0xFFFFFFFF, $l18, $l15);
$l24 = (namespace\__loadI32($l14 + 11704));
namespace\__storeI64($l14 + 11704, 0);
$l25 = (namespace\__loadI64($l14 + 11712));
namespace\__storeI64($l14 + 11712, 0);
$l26 = (namespace\__loadI64($l14 + 11720));
namespace\__storeI64($l14 + 11720, 0);
$l27 = ($l4 + 16) & 0xFFFFFFFF;
$l28 = ($l4 + 24) & 0xFFFFFFFF;
$l29 = (($l14 + 10272) & 0xFFFFFFFF) | 2;
$l30 = (($l14 + 10272) & 0xFFFFFFFF) | 1;
$l31 = ($l14 + 10112) & 0xFFFFFFFF;
$l32 = ($l14 + 10248) & 0xFFFFFFFF;
$l33 = ($l14 + 10216) & 0xFFFFFFFF;
$l34 = ($l14 + 10152) & 0xFFFFFFFF;
$l35 = ($l14 + 10089) & 0xFFFFFFFF;
$l36 = ($l14 + 9904) & 0xFFFFFFFF;
$l20 = ((($l14 + 10296) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l16 = $l25;
$l37 = $l24;
$l38 = 0;
$l39 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B126; }
namespace\__copy($__bloodpdfEngineM, ($l14 + 10296) & 0xFFFFFFFF, $l37, 80);
if ((($l26 !== 0))) { goto B130; }
F929::run(($l14 + 10296) & 0xFFFFFFFF);
B130:
$l40 = (namespace\__loadI64($l14 + 10312));
namespace\__storeI64($l14 + 10288, $l40);
$l41 = (namespace\__loadI64($l14 + 10304));
namespace\__storeI64($l14 + 10280, $l41);
$l42 = (namespace\__loadI64($l14 + 10296));
namespace\__storeI64($l14 + 10272, $l42);
namespace\__storeI64($l14 + 10296, 0);
namespace\__storeI64($l14 + 10304, 0);
namespace\__storeI64($l14 + 10312, 0);
$l43 = ($l42 & 0xFFFFFFFF);
$l44 = (int)(($l40 < -6917529027641081856));
$l19 = ($l44) ? (($l14 + 10272) & 0xFFFFFFFF) : $l43;
$l40 = ($l44) ? (((($l40 >> 56) & 255)) & 31) : $l41;
$l41 = (\is_int($v64 = $l40 + -6) ? $v64 : namespace\__add64($l40, -6));
if ((!((4 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B152; }
if ((($l40 !== 3))) { goto B151; }
$l45 = $l28;
$t21 = namespace\__loadI648U((($l44) ? $l30 : (($l43 + 1) & 0xFFFFFFFF)));
$t22 = namespace\__loadI648U($l19);
$t23 = namespace\__loadI648U((($l44) ? $l29 : (($l43 + 2) & 0xFFFFFFFF)));
if (((((($t21 << (8 & 63)) | $t22) | ($t23 << (16 & 63))) !== 7368564))) { goto B151; }
goto B150;
B152:
$t25 = ($l41 & 0xFFFFFFFF);
if ($t25 === 0) { goto B168; } elseif ($t25 === 1) { goto B151; } elseif ($t25 === 2) { goto B151; } elseif ($t25 === 3) { goto B151; } elseif ($t25 === 4) { goto B167; } else { goto B168; }
B168:
$l45 = $l28;
$t26 = namespace\__loadI6432U((($l44) ? $l29 : (($l43 + 2) & 0xFFFFFFFF)));
$t27 = namespace\__loadI6432U($l19);
$l41 = ($t26 << (32 & 63)) | $t27;
if ((($l41 === 7885649516067843938))) { goto B150; }
$l45 = $l28;
if ((($l41 !== 8388068008381736296))) { goto B151; }
goto B150;
B167:
$l45 = (namespace\__loadI328U((($l44) ? $l30 : (($l43 + 1) & 0xFFFFFFFF))));
if ((($l45 === 97))) { goto B183; }
if ((($l45 !== 105))) { goto B151; }
$l45 = $l28;
if (((namespace\f21($l19, 1051820, 10)))) { goto B151; }
goto B150;
B183:
$l45 = $l28;
if ((((namespace\f21($l19, 1051809, 10)) === 0))) { goto B150; }
B151:
$l45 = $l27;
B150:
$l41 = (namespace\__loadI64($l20));
namespace\__storeI64($l20, 0);
namespace\__storeI64($l36, $l41);
$l41 = (namespace\__loadI64($l20 + 8));
namespace\__storeI64($l20 + 8, 0);
namespace\__storeI64($l36 + 8, $l41);
$l41 = (namespace\__loadI64($l20 + 16));
namespace\__storeI64($l20 + 16, 0);
namespace\__storeI64($l36 + 16, $l41);
namespace\__storeI328($l14 + 10088, 0);
namespace\__storeI328($l14 + 10000, 0);
$l46 = (namespace\__loadF64($l1 + 4544));
$l47 = (namespace\__loadF64($l1 + 4552));
$l41 = (namespace\__loadI64($l45));
$l48 = (namespace\__loadF64($l14 + 10360));
$l49 = (namespace\__loadF64($l14 + 10368));
$l50 = (namespace\__loadF64($l14 + 13184));
$l51 = (namespace\__loadF64($l14 + 10344));
$l52 = (namespace\__loadF64($l14 + 10352));
namespace\__copy($__bloodpdfEngineM, $l35, ($l14 + 9881) & 0xFFFFFFFF, 47);
namespace\__storeI64($l34, 0);
namespace\__storeI64($l34 + 8, 0);
namespace\__storeI64($l34 + 16, 0);
namespace\__storeI64($l33, 0);
namespace\__storeI64($l33 + 8, 0);
namespace\__storeI64($l32, 0);
namespace\__storeI64($l32 + 8, 0);
namespace\__storeI64($l32 + 13, 0);
namespace\__storeI64($l14 + 10144, $l41);
namespace\__storeI64($l14 + 10136, 1);
namespace\__storeF64($l14 + 10208, $l52);
namespace\__storeF64($l14 + 10200, $l47);
namespace\__storeF64($l14 + 10192, $l46);
namespace\__storeF64($l14 + 10184, $l51);
namespace\__storeF64($l14 + 10176, $l50);
namespace\__storeF64($l14 + 10240, $l49);
namespace\__storeF64($l14 + 10232, $l48);
$l40 = (\is_int($v64 = $l40 + -3) ? $v64 : namespace\__add64($l40, -3));
if ((((3 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B251; }
$t49 = ($l40 & 0xFFFFFFFF);
if ($t49 === 0) { goto B259; } elseif ($t49 === 1) { goto B256; } elseif ($t49 === 2) { goto B258; } elseif ($t49 === 3) { goto B257; } else { goto B259; }
B259:
$t50 = namespace\__loadI648U((($l44) ? $l30 : (($l43 + 1) & 0xFFFFFFFF)));
$t51 = namespace\__loadI648U($l19);
$t52 = namespace\__loadI648U((($l44) ? $l29 : (($l43 + 2) & 0xFFFFFFFF)));
if (((((($t50 << (8 & 63)) | $t51) | ($t52 << (16 & 63))) === 7368564))) { goto B255; }
goto B251;
B258:
$t54 = namespace\__loadI6432U((($l44) ? $l30 : (($l43 + 1) & 0xFFFFFFFF)));
$t55 = namespace\__loadI6432U($l19);
if ((((($t54 << (32 & 63)) | $t55) === 8388068008398383474))) { goto B255; }
goto B251;
B257:
$t57 = namespace\__loadI6432U((($l44) ? $l29 : (($l43 + 2) & 0xFFFFFFFF)));
$t58 = namespace\__loadI6432U($l19);
if ((((($t57 << (32 & 63)) | $t58) === 7885649516067843938))) { goto B255; }
goto B251;
B256:
if ((((namespace\__loadI32($l19)) !== 1952867692))) { goto B251; }
B255:
namespace\__zero24($l14 + 9976);
F2025::run($l18, $l6, $l7, ($l14 + 9976) & 0xFFFFFFFF, 0);
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l14 + 10288)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l14 + 10280)));
namespace\__storeI64($l22, (namespace\__loadI64($l14 + 10272)));
$l40 = (namespace\__loadI64($l14 + 9848));
if ((($l40 > 0))) { goto B297; }
if ((($l40 !== -5764607523034234880))) { goto B296; }
B297:
namespace\f73($l22);
B296:
namespace\__storeI64($l21 + 16, (namespace\__loadI64($l14 + 9992)));
namespace\__storeI64($l21 + 8, (namespace\__loadI64($l14 + 9984)));
namespace\__storeI64($l21, (namespace\__loadI64($l14 + 9976)));
namespace\__storeI64($l23, (namespace\__loadI64($l4)));
namespace\__storeI64($l23 + 8, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l23 + 16, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l23 + 24, (namespace\__loadI64($l4 + 24)));
namespace\__storeI328($l14 + 9792, 1);
if ((((namespace\__loadI328U($l14 + 10000)) !== 1))) { goto B322; }
F2026::run(($l14 + 10000) & 0xFFFFFFFF);
B322:
namespace\__copy($__bloodpdfEngineM, ($l14 + 10000) & 0xFFFFFFFF, ($l14 + 9792) & 0xFFFFFFFF, 88);
B251:
F1005::run(($l14 + 6664) & 0xFFFFFFFF, ($l14 + 10000) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l14 + 6664)) !== 1))) { goto B125; }
$t79 = namespace\__loadI64($l14 + 10168);
$l40 = (namespace\__loadI64($l14 + 10128));
$t81 = namespace\__loadI64($l14 + 10120);
if ((($t79 !== ((($l40 < -6917529027641081856)) ? (((($l40 >> 56) & 255)) & 31) : $t81)))) { goto B125; }
$l46 = (namespace\__loadF64($l14 + 6672));
if ((((namespace\__loadI328U($l14 + 10000)) !== 1))) { goto B342; }
F2026::run(($l14 + 10000) & 0xFFFFFFFF);
$l40 = (namespace\__loadI64($l14 + 10128));
B342:
namespace\__fill($__bloodpdfEngineM, ($l14 + 10000) & 0xFFFFFFFF, 0, 88);
if ((($l40 < 1))) { goto B351; }
namespace\f64($l31);
B351:
namespace\__zero24($l31);
$l44 = 1;
goto B124;
B126:
$l16 = (namespace\__loadI64(0 + 1299160));
$l40 = $l16 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l40 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l40 + 1) ? $v64 : namespace\__add64($l40, 1)))) | ($l16 & -4294967296));
F931::run($l24, ($l24) ? ((($l26 === 0)) ? $l25 : 0) : $l25, $l26);
namespace\__storeI6432(0 + 1299160, $l16);
$l20 = (namespace\__loadI328U($l14 + 11744));
$l44 = ($l20) ? (($l14 + 13529) & 0xFFFFFFFF) : (($l14 + 13506) & 0xFFFFFFFF);
$l37 = (namespace\__loadI32($l44 + 7));
$l53 = (namespace\__loadF64($l44 + 15));
namespace\__copy($__bloodpdfEngineM, ($l14 + 6664) & 0xFFFFFFFF, ($l14 + 10376) & 0xFFFFFFFF, 3128);
$l19 = (int)((((($l20) ? $l39 : $l38) & 255) !== 1));
$l20 = (F140::run($l18, ($l14 + 6664) & 0xFFFFFFFF));
$l16 = (namespace\__loadI64($l1 + 2432));
goto B79;
B125:
namespace\__storeI328($l14 + 10088, 0);
if ((((namespace\__loadI328U($l14 + 10000)) !== 1))) { goto B384; }
F2026::run(($l14 + 10000) & 0xFFFFFFFF);
B384:
namespace\__fill($__bloodpdfEngineM, ($l14 + 10000) & 0xFFFFFFFF, 0, 88);
if ((((namespace\__loadI64($l14 + 10128)) < 1))) { goto B391; }
namespace\f64($l31);
B391:
namespace\__zero24($l31);
namespace\__storeI64($l14 + 9968, 0);
namespace\__storeI64($l14 + 9960, 48);
$l44 = 0;
namespace\__storeI32($l14 + 9956, 0);
namespace\__storeI32($l14 + 9952, 1092734);
namespace\f192(($l14 + 10272) & 0xFFFFFFFF, ($l14 + 9952) & 0xFFFFFFFF);
namespace\f187(($l14 + 9952) & 0xFFFFFFFF, 1054536, 12, 2183022735);
$t98 = namespace\__loadI32($l14 + 9952);
$t99 = namespace\__loadI32($l14 + 9956);
$t100 = namespace\__loadI64($l14 + 9960);
$t101 = namespace\__loadI64($l14 + 9968);
F534::run($l1, $t98, $t99, $t100, $t101);
$l46 = 0.0;
B124:
namespace\__storeI328($l14 + 9944, $l44);
namespace\__storeI64($l14 + 9936, 0);
namespace\__storeF64($l14 + 9928, $l46);
$l40 = (namespace\__loadI64($l14 + 10288));
$t103 = namespace\__loadI64($l14 + 10280);
$l44 = (int)(($l40 < -6917529027641081856));
$l40 = namespace\__add64((($l44) ? (((($l40 >> 56) & 255)) & 31) : $t103), -3);
if ((((3 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B417; }
$t105 = namespace\__loadI32($l14 + 10272);
$l44 = ($l44) ? (($l14 + 10272) & 0xFFFFFFFF) : $t105;
$t106 = ($l40 & 0xFFFFFFFF);
if ($t106 === 0) { goto B429; } elseif ($t106 === 1) { goto B417; } elseif ($t106 === 2) { goto B417; } elseif ($t106 === 3) { goto B428; } else { goto B429; }
B429:
if (((namespace\f21($l44, 1054413, 3)))) { goto B417; }
$l44 = ($l14 + 13529) & 0xFFFFFFFF;
$l39 = (namespace\__loadI328U($l14 + 10088));
goto B427;
B428:
if (((namespace\f21($l44, 1055378, 6)))) { goto B417; }
$l44 = ($l14 + 13506) & 0xFFFFFFFF;
$l38 = (namespace\__loadI328U($l14 + 10088));
B427:
namespace\__storeI64($l44 + 15, (namespace\__loadI64($l35 + 15)));
namespace\__storeI64($l44 + 8, (namespace\__loadI64($l35 + 8)));
namespace\__storeI64($l44, (namespace\__loadI64($l35)));
B417:
F1007::run(($l14 + 10376) & 0xFFFFFFFF, ($l14 + 10272) & 0xFFFFFFFF, ($l14 + 9928) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l14 + 10288)) < 1))) { goto B456; }
namespace\f64(($l14 + 10272) & 0xFFFFFFFF);
B456:
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l37 = ($l37 + 80) & 0xFFFFFFFF;
continue 1;
}
B80:
namespace\f48(1091511367, 2);
namespace\__trap();
B79:
if ((!(($l17 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B475; }
$l44 = (namespace\__loadI32($l1 + 2424));
if ((((namespace\__loadI64($l1 + 2440)) !== 0))) { goto B480; }
namespace\__store24($l14 + 10376, 0, $l16, $l44);
F569::run(($l14 + 10376) & 0xFFFFFFFF, $l16, $l16, 1043307385);
$l44 = (namespace\__loadI32($l14 + 10376));
$l16 = (namespace\__loadI64($l14 + 10384));
namespace\__store24($l1 + 2424, (namespace\__loadI64($l14 + 10392)), $l16, $l44);
B480:
namespace\__storeI32((($l44 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l20);
$t125 = namespace\__loadI64($l1 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t125 ^ \PHP_INT_MIN)))) { goto B474; }
$t127 = namespace\__loadI32($l1 + 728);
namespace\__copy($__bloodpdfEngineM, ($l14 + 3536) & 0xFFFFFFFF, ($t127 + ((($l20 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F136::run(($l14 + 3536) & 0xFFFFFFFF);
$l46 = (namespace\__loadF64($l4 + 16));
F143::run(($l14 + 3504) & 0xFFFFFFFF, ($l14 + 3536) & 0xFFFFFFFF, $l46);
F144::run(($l14 + 3472) & 0xFFFFFFFF, ($l14 + 3536) & 0xFFFFFFFF);
F551::run(($l14 + 3440) & 0xFFFFFFFF, ($l14 + 3536) & 0xFFFFFFFF, $l46);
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
$l47 = (namespace\__loadF64($l14 + 3480));
$l48 = (namespace\__loadF64($l14 + 3496));
$l49 = (namespace\__loadF64($l14 + 3528));
$l50 = (namespace\__loadF64($l14 + 3512));
$l54 = (namespace\__loadF64($l14 + 3488));
$l55 = (namespace\__loadF64($l14 + 3472));
$l56 = (namespace\__loadF64($l14 + 3504));
$l57 = (namespace\__loadF64($l14 + 3520));
$l58 = (namespace\__loadF64($l14 + 3464));
$l34 = (namespace\__loadI328U($l14 + 5216));
$l59 = (namespace\__loadF64($l14 + 3448));
$l36 = (namespace\__loadI328U($l14 + 5168));
$l51 = (namespace\__loadF64($l14 + 3440));
$l31 = (namespace\__loadI328U($l14 + 5144));
$l52 = (namespace\__loadF64($l14 + 3456));
$l32 = (namespace\__loadI328U($l14 + 5192));
F872::run(($l14 + 48) & 0xFFFFFFFF, ($l1 + 2496) & 0xFFFFFFFF, $l3);
$l16 = (namespace\__loadI64($l14 + 64));
namespace\__storeI64($l14 + 3336, $l16);
namespace\__storeI64($l14 + 3328, (namespace\__loadI64($l14 + 56)));
namespace\__storeI64($l14 + 3320, (namespace\__loadI64($l14 + 48)));
$t160 = namespace\__loadI64($l1 + 2648);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t160 ^ \PHP_INT_MIN)))) { goto B473; }
$l60 = ($l56 + $l57) + $l55;
$t163 = namespace\__loadI328U((((((namespace\__loadI32($l1 + 2640)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$l43 = (F1169::run(($l14 + 3320) & 0xFFFFFFFF, $t163));
if ((($l16 < 1))) { goto B583; }
namespace\f64(($l14 + 3320) & 0xFFFFFFFF);
B583:
$l61 = ($l32) ? $l52 : (0.0);
$l62 = ($l31) ? $l51 : (0.0);
$l63 = $l60 + $l54;
$l45 = (namespace\__loadI328U($l14 + 6571));
if ((($l45 !== 8))) { goto B591; }
$l33 = ($l14 + 4984) & 0xFFFFFFFF;
$l60 = 0.0;
$l16 = 0;
$l23 = 1;
$l35 = (namespace\__loadI328U($l14 + 5000));
$l45 = 1;
$l44 = 1;
goto B470;
B591:
$l44 = 1;
$l33 = ($l14 + 4984) & 0xFFFFFFFF;
$l60 = 0.0;
$l16 = 0;
$l35 = (namespace\__loadI328U($l14 + 5000));
$l45 = (int)(($l45 === 9));
if ((((($l43 | $l45) & 1) === 0))) { goto B612; }
$l23 = 1;
goto B470;
B612:
$l51 = (namespace\__loadF64($l4 + 24));
namespace\f552(($l14 + 32) & 0xFFFFFFFF, ($l14 + 5008) & 0xFFFFFFFF, $l51);
$l16 = 0;
$l23 = 0;
if ((((namespace\__loadI64($l14 + 32)) !== 0))) { goto B471; }
if (((((namespace\__loadI328U($l14 + 3384)) & 255) === 0))) { goto B471; }
if (((((namespace\__loadI328U($l14 + 3360)) & 255) === 0))) { goto B471; }
$l52 = 0.0;
$t178 = namespace\f253(($l14 + 3368) & 0xFFFFFFFF, $l51);
$t179 = namespace\f253(($l14 + 3344) & 0xFFFFFFFF, $l51);
$l60 = (((($l51 - $t178) - $t179) - $l62) - $l61) - $l63;
if (((((int)(($l60 >= (0.0)))) === 0))) { goto B634; }
$l52 = $l60;
if ((($l60 != (0.0)))) { goto B634; }
$l52 = 0.0;
B634:
$l51 = (F1124::run(($l14 + 3536) & 0xFFFFFFFF, $l52, $l51, $l56, $l57, $l55, $l54));
F544::run(($l14 + 192) & 0xFFFFFFFF, $l18, $l20);
namespace\__storeI328($l14 + 1680, 1);
namespace\__storeI64($l14 + 1672, 0);
$l60 = $l63 + $l51;
namespace\__storeF64($l14 + 1664, ((namespace\__loadI328U($l14 + 3229))) ? $l60 : $l51);
$l43 = (F140::run($l18, ($l14 + 192) & 0xFFFFFFFF));
$l16 = (namespace\__loadI64($l1 + 2432));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B472; }
$l44 = (namespace\__loadI32($l1 + 2424));
if ((((namespace\__loadI64($l1 + 2440)) !== 0))) { goto B661; }
namespace\__store24($l14 + 10376, 0, $l16, $l44);
F569::run(($l14 + 10376) & 0xFFFFFFFF, $l16, $l16, 1043307385);
$l44 = (namespace\__loadI32($l14 + 10376));
$l16 = (namespace\__loadI64($l14 + 10384));
namespace\__store24($l1 + 2424, (namespace\__loadI64($l14 + 10392)), $l16, $l44);
B661:
namespace\__storeI32((($l44 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l43);
$l16 = 1;
$l23 = 0;
$l45 = 0;
$l44 = 0;
goto B470;
B475:
namespace\f48(521653692, 23);
namespace\__trap();
B474:
namespace\f48(521653692, 32);
namespace\__trap();
B473:
namespace\f48(521653692, 137);
namespace\__trap();
B472:
namespace\f48(521653692, 229);
namespace\__trap();
B471:
$l45 = 0;
B470:
$l64 = $l49 + $l50;
$l51 = ($l36) ? $l59 : (0.0);
$l52 = ($l34) ? $l58 : (0.0);
namespace\__storeF64($l14 + 184, $l60);
namespace\__storeI64($l14 + 176, $l16);
$l43 = (namespace\__loadI328U($l14 + 3432));
if (($l43)) { goto B707; }
if (((($l9 & 1) === 0))) { goto B707; }
if (((namespace\__loadI328U($l14 + 3408)) & 255)) { goto B707; }
if (((($l8 & 1) === 0))) { goto B719; }
if (((((int)(($l12 >= (0.99)))) === 0))) { goto B717; }
$l59 = 0.0;
$t200 = namespace\__loadF64($l4);
$l58 = (($l10 - $t200) - $l52) - $l51;
if (((((int)(($l58 >= (0.0)))) === 0))) { goto B706; }
$l59 = $l58;
if ((($l58 == (0.0)))) { goto B718; }
goto B706;
B719:
if (((((int)(($l12 <= (0.01)))) === 0))) { goto B717; }
$l59 = 0.0;
$t204 = namespace\__loadF64($l4);
$l58 = ((($l46 + $t204) - $l10) - $l52) - $l51;
if (((((int)(($l58 >= (0.0)))) === 0))) { goto B706; }
$l59 = $l58;
if ((($l58 != (0.0)))) { goto B706; }
B718:
$l59 = 0.0;
goto B706;
B717:
$l59 = ($l46 - $l52) - $l51;
goto B706;
B707:
$t207 = namespace\f253(($l14 + 3416) & 0xFFFFFFFF, $l46);
$t208 = namespace\f253(($l14 + 3392) & 0xFFFFFFFF, $l46);
$l59 = ((($l46 - $t207) - $t208) - $l52) - $l51;
B706:
$l58 = $l64 + $l48;
if (($l44)) { goto B757; }
$l56 = 0.0;
$l22 = 0;
$l54 = $l60 - $l63;
if (((((int)(($l54 >= (0.0)))) === 0))) { goto B756; }
$l56 = 0.0;
if ((($l54 == (0.0)))) { goto B756; }
$l56 = $l54;
goto B756;
B757:
$l60 = (namespace\__loadF64($l4 + 24));
namespace\f552(($l14 + 16) & 0xFFFFFFFF, ($l14 + 5008) & 0xFFFFFFFF, $l60);
if ((((namespace\__loadI64($l14 + 16)) === 1))) { goto B774; }
$l22 = 1;
$l56 = 0.0;
goto B756;
B774:
$l22 = 0;
$t215 = namespace\__loadI328U($l14 + 6573);
$t216 = namespace\__loadI64($l14 + 24);
$t217 = F1191::run($t215, \unpack('e', \pack('q', $t216))[1], $l56, $l57, $l55, $l54);
$l56 = (F1124::run(($l14 + 3536) & 0xFFFFFFFF, $t217, $l60, $l56, $l57, $l55, $l54));
B756:
$l54 = $l58 + $l47;
namespace\f552($l14, $l33, $l46);
if ((((namespace\__loadI64($l14)) !== 1))) { goto B793; }
$t221 = namespace\__loadI328U($l14 + 6573);
$t222 = namespace\__loadI64($l14 + 8);
$l55 = (F553::run($t221, \unpack('e', \pack('q', $t222))[1], $l50, $l49, $l47, $l48));
goto B792;
B793:
if ((($l23 === 0))) { goto B803; }
$l48 = 0.0;
$l33 = 0;
goto B791;
B803:
if ((($l43 === 0))) { goto B816; }
if (((namespace\__loadI328U($l14 + 3408)) & 255)) { goto B815; }
B816:
$l57 = (namespace\__loadF64($l14 + 6464));
if (((($l22 | (((int)(($l57 > (0.001)))) ^ 1)) === 0))) { goto B812; }
F943::run(($l14 + 10376) & 0xFFFFFFFF, $l1, $l2, $l3, 0);
$l55 = 0.0;
$l56 = 0.0;
if (((((int)(($l52 >= (0.0)))) === 0))) { goto B830; }
$l56 = $l52;
if ((($l52 != (0.0)))) { goto B830; }
$l56 = 0.0;
B830:
if (((((int)(($l51 >= (0.0)))) === 0))) { goto B838; }
$l55 = $l51;
if ((($l51 != (0.0)))) { goto B838; }
$l55 = 0.0;
B838:
$t234 = namespace\__loadF64($l14 + 10384);
$l55 = $l56 + $l55;
$l56 = $t234 - $l55;
$l55 = (namespace\__loadF64($l14 + 10376)) - $l55;
if ((($l55 > $l59))) { goto B813; }
if ((($l59 != $l59))) { goto B813; }
if ((($l55 == $l59))) { goto B814; }
$l55 = $l59;
goto B813;
B815:
$l55 = 0.0;
$l56 = $l59 - $l54;
if (((((int)(($l56 >= (0.0)))) === 0))) { goto B792; }
$l55 = $l56;
if ((($l56 == (0.0)))) { goto B811; }
goto B792;
B814:
$l55 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l59))[1]) & (\unpack('q', \pack('e', $l55))[1]))))[1];
B813:
if ((($l56 < $l55))) { goto B871; }
if ((($l55 != $l55))) { goto B871; }
if ((($l56 == $l55))) { goto B876; }
$l56 = $l55;
goto B871;
B876:
$l56 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l55))[1]) | (\unpack('q', \pack('e', $l56))[1]))))[1];
B871:
$l55 = $l56 - $l54;
goto B792;
B812:
if ((((namespace\__loadI328U($l14 + 6573)) === 0))) { goto B810; }
$l55 = 0.0;
$l56 = (($l63 + $l56) * $l57) - $l54;
if (((((int)(($l56 >= (0.0)))) === 0))) { goto B792; }
$l55 = $l56;
if ((($l56 != (0.0)))) { goto B792; }
B811:
$l55 = 0.0;
goto B792;
B810:
$l55 = $l56 * $l57;
B792:
$t248 = F554::run(($l14 + 3536) & 0xFFFFFFFF, $l55, $l46, $l50, $l49, $l47, $l48);
$l48 = $l54 + $t248;
$l33 = 1;
B791:
$l47 = $l46;
if ((($l43 === 0))) { goto B908; }
$l47 = $l46;
if (((($l45 & ((int)((($l35 & 255) === 0)))) === 0))) { goto B908; }
$l47 = $l46;
if (((((namespace\__loadI328U($l14 + 3408)) & 255) === 0))) { goto B908; }
$l47 = 0.0;
$t253 = namespace\f253(($l14 + 3416) & 0xFFFFFFFF, $l46);
$t254 = namespace\f253(($l14 + 3392) & 0xFFFFFFFF, $l46);
$l49 = ($l46 - $t253) - $t254;
if (((((int)(($l49 >= (0.0)))) === 0))) { goto B908; }
$l47 = $l49;
if ((($l49 != (0.0)))) { goto B908; }
$l47 = 0.0;
B908:
$l43 = (namespace\__loadI32($l1 + 4644));
$l45 = ($l43 + 14) & 0xFFFFFFFF;
if ((($l45 < $l43))) { goto B58; }
namespace\__storeI32($l1 + 4644, $l45);
$l49 = (namespace\__loadF64($l4 + 24));
F556::run(($l14 + 72) & 0xFFFFFFFF, $l1, $l2, $l3, $l47, $l49, $l5, $l33, $l48, ($l14 + 176) & 0xFFFFFFFF);
$l43 = (namespace\__loadI32($l1 + 4644));
$l45 = ($l43 + 4294967282) & 0xFFFFFFFF;
if ((($l45 > $l43))) { goto B57; }
namespace\__storeI32($l1 + 4644, $l45);
$l16 = (namespace\__loadI64($l1 + 2432));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B56; }
$l43 = (namespace\__loadI32($l1 + 2424));
if ((((namespace\__loadI64($l1 + 2440)) !== 0))) { goto B950; }
namespace\__store24($l14 + 10376, 0, $l16, $l43);
F569::run(($l14 + 10376) & 0xFFFFFFFF, $l16, $l16, 1043307385);
$l43 = (namespace\__loadI32($l14 + 10376));
$l16 = (namespace\__loadI64($l14 + 10384));
namespace\__store24($l1 + 2424, (namespace\__loadI64($l14 + 10392)), $l16, $l43);
B950:
namespace\__storeI32((($l43 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
if (($l44)) { goto B970; }
namespace\__storeI32($l14 + 156, $l20);
B970:
$t271 = namespace\__loadF64($l4);
$t272 = namespace\__loadF64($l14 + 88);
$t273 = namespace\__loadI328U($l14 + 6628);
$l47 = (F1126::run(($l14 + 3416) & 0xFFFFFFFF, ($l14 + 3392) & 0xFFFFFFFF, (int)(($l34 === 0)), (int)(($l36 === 0)), $l52, $l51, $t271, $l46, $t272, $l8, $l9, $l10, $l12, $t273));
$t275 = namespace\__loadF64($l4 + 8);
$t276 = namespace\__loadF64($l14 + 96);
$t277 = namespace\__loadI328U($l14 + 6610);
$l46 = (F1127::run(($l14 + 3368) & 0xFFFFFFFF, ($l14 + 3344) & 0xFFFFFFFF, (int)(($l31 === 0)), (int)(($l32 === 0)), $l62, $l61, $t275, $l49, $t276, $l9, $l11, $l13, $t277));
namespace\f854(($l14 + 3536) & 0xFFFFFFFF);
$t279 = namespace\__loadF64($l14 + 72);
$t280 = namespace\__loadF64($l14 + 80);
F113::run($l1, ($l14 + 72) & 0xFFFFFFFF, $l47 - $t279, $l46 - $t280);
if (($l19 | ((int)(($l37 === 4294967295))))) { goto B989; }
$l16 = (F148::run(($l14 + 72) & 0xFFFFFFFF, ($l1 + 4104) & 0xFFFFFFFF));
$l40 = (namespace\__loadI64($l1 + 4112));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B55; }
$l46 = $l46 - $l53;
$l20 = (namespace\__loadI32($l1 + 4104));
if ((((namespace\__loadI64($l1 + 4120)) !== 0))) { goto B1001; }
namespace\__store24($l14 + 10376, 0, $l40, $l20);
namespace\f149(($l14 + 10376) & 0xFFFFFFFF, $l40, $l40, 1043307385);
$l20 = (namespace\__loadI32($l14 + 10376));
$l40 = (namespace\__loadI64($l14 + 10384));
namespace\__store24($l1 + 4104, (namespace\__loadI64($l14 + 10392)), $l40, $l20);
B1001:
$l20 = ($l20 + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
namespace\__storeF64((($l20 + 352) & 0xFFFFFFFF), $l46);
namespace\__storeI32((($l20 + 344) & 0xFFFFFFFF), $l37);
namespace\__storeI328((($l20 + 336) & 0xFFFFFFFF), 1);
B989:
namespace\__copy($__bloodpdfEngineM, $l0, ($l14 + 72) & 0xFFFFFFFF, 104);
B59:
$__bloodpdfEngineG0 = ($l14 + 13552) & 0xFFFFFFFF;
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
