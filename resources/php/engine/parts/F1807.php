<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1807 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0;
$l31 = 0.0;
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
$l44 = 0.0;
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
$l74 = 0.0;
$l75 = 0.0;
$l76 = 0.0;
$l77 = 0.0;
$l78 = 0;
$l79 = 0;
$l80 = 0.0;
$l81 = 0.0;
$l82 = 0.0;
$l83 = 0.0;
$l84 = 0.0;
$l85 = 0.0;
$l86 = 0;
$l87 = 0.0;
$l88 = 0.0;
$l89 = 0.0;
$l90 = 0.0;
$l91 = 0;
$l92 = 0;
$l93 = 0;
$l94 = 0;
$l95 = 0;
$l96 = 0;
$l97 = 0;
$l98 = 0;
$l99 = 0;
$l100 = 0;
$l101 = 0;
$l102 = 0;
$l103 = 0.0;
$l104 = 0;
$l105 = 0;
$l106 = 0;
$l107 = 0;
$l108 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 9072) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
namespace\__zero24($l11 + 4840);
namespace\__storeI64($l11 + 4832, 0);
$l12 = 0;
$t0 = namespace\__loadI64($l1 + 2432);
$l13 = $l3;
if ((!(($l13 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B107; }
$l12 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B107:
$t4 = namespace\__loadI64($l1 + 736);
$l14 = $l12;
if ((!(($l14 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B118; }
$l15 = ((namespace\__loadI32($l1 + 728)) + ((($l12 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F138::run(($l11 + 9040) & 0xFFFFFFFF, $l15, $l4);
F139::run(($l11 + 9008) & 0xFFFFFFFF, $l15);
F561::run(($l11 + 8976) & 0xFFFFFFFF, $l15, $l4);
$l16 = (namespace\__loadF64($l11 + 9024));
$l17 = (namespace\__loadF64($l11 + 9008));
$l18 = (namespace\__loadF64($l11 + 9056));
$l19 = (namespace\__loadF64($l11 + 9040));
$l20 = ($l1 + 2496) & 0xFFFFFFFF;
F972::run(($l11 + 568) & 0xFFFFFFFF, $l20, $l3, $l6);
namespace\__storeI64($l11 + 8968, (namespace\__loadI64($l11 + 584)));
namespace\__storeI64($l11 + 8960, (namespace\__loadI64($l11 + 576)));
namespace\__storeI64($l11 + 8952, (namespace\__loadI64($l11 + 568)));
F1555::run(($l11 + 552) & 0xFFFFFFFF, $l1, $l2, $l3, $l15, ($l11 + 9040) & 0xFFFFFFFF, ($l11 + 9008) & 0xFFFFFFFF, $l4, $l5, $l7, $l8, ($l11 + 8976) & 0xFFFFFFFF);
$l21 = $l16 + ($l17 + ($l19 + $l18));
$l22 = 1;
$l23 = (namespace\__loadF64($l11 + 560));
$l24 = (namespace\__loadF64($l11 + 552));
if (((($l9 & 255) !== 1))) { goto B151; }
$l25 = 0;
$l26 = $l10 - $l21;
if (((((int)(($l26 >= (0.0)))) === 0))) { goto B117; }
$l22 = 1;
if ((($l26 == (0.0)))) { goto B117; }
goto B116;
B151:
namespace\f562(($l11 + 536) & 0xFFFFFFFF, ($l15 + 1496) & 0xFFFFFFFF, $l5);
if ((((namespace\__loadI64($l11 + 536)) !== 1))) { goto B164; }
$l22 = 1;
$l25 = 0;
$t21 = namespace\__loadI328U((($l15 + 3061) & 0xFFFFFFFF));
$t22 = namespace\__loadI64($l11 + 544);
$t23 = F1254::run($t21, \unpack('e', \pack('q', $t22))[1], $l19, $l18, $l17, $l16);
$l26 = (F1161::run($l15, $t23, $l5, $l19, $l18, $l17, $l16));
goto B116;
B164:
$t25 = namespace\__loadF64($l11 + 9048);
$t26 = namespace\__loadF64($l11 + 9064);
$t27 = namespace\__loadF64($l11 + 9016);
$t28 = namespace\__loadF64($l11 + 9032);
F1556::run(($l11 + 520) & 0xFFFFFFFF, $l15, $l24, $t25, $t26, $t27, $t28);
if ((((namespace\__loadI64($l11 + 520)) === 1))) { goto B182; }
$l26 = 0.0;
$l22 = 0;
$l25 = 1;
goto B116;
B182:
$l22 = 1;
$l25 = 0;
$t31 = namespace\__loadI328U((($l15 + 3061) & 0xFFFFFFFF));
$t32 = namespace\__loadI64($l11 + 528);
$t33 = F1254::run($t31, \unpack('e', \pack('q', $t32))[1], $l19, $l18, $l17, $l16);
$l26 = (F1161::run($l15, $t33, $l5, $l19, $l18, $l17, $l16));
goto B116;
B118:
namespace\f48(269434734, 6);
namespace\__trap();
B117:
$l26 = 0.0;
B116:
$l6 = (namespace\__loadI32($l1 + 4932));
$l9 = (namespace\__loadI328U($l15 + 3094));
if (($l9)) { goto B210; }
$l27 = (namespace\__loadI328U($l15 + 3128));
goto B209;
B210:
$l27 = (namespace\__loadI328U($l15 + 3128));
if ((($l9 !== 1))) { goto B208; }
B209:
$l28 = $l27 ^ ((int)(($l9 !== 0)));
$l7 = 1;
goto B207;
B208:
$l28 = (int)(($l9 === 3));
$l7 = 0;
B207:
$l17 = ($l25) ? (-1.0) : $l26;
$l9 = (int)(($l6 === $l3));
$t41 = namespace\__loadF64($l15 + 2904);
$t42 = namespace\__loadF64($l15 + 2920);
$l4 = $t41 + ($l24 * (namespace\__fdiv($t42, (100.0))));
if ((($l22 === 0))) { goto B237; }
$t44 = namespace\__loadF64($l15 + 2896);
$t45 = namespace\__loadF64($l15 + 2912);
$l16 = $t44 + ($l26 * (namespace\__fdiv($t45, (100.0))));
goto B236;
B237:
$l16 = (namespace\__loadF64($l15 + 2896));
B236:
$l29 = ($l9) ? (-1.0) : $l17;
$l30 = 0;
$l10 = (F686::run(($l7) ? $l4 : $l16));
$l31 = (F686::run(($l7) ? $l16 : $l4));
$l32 = 1;
$l33 = 0;
if ((($l25 === 0))) { goto B256; }
$l32 = 1;
$l33 = 0;
if (((namespace\__loadI328U($l15 + 336)))) { goto B256; }
namespace\f562(($l11 + 504) & 0xFFFFFFFF, ($l15 + 1592) & 0xFFFFFFFF, $l5);
$l33 = 0;
$l32 = (int)(((namespace\__loadI64($l11 + 504)) !== 0));
if (($l7 | $l32)) { goto B256; }
namespace\f562(($l11 + 488) & 0xFFFFFFFF, ($l15 + 1568) & 0xFFFFFFFF, $l5);
$t54 = namespace\__loadI64($l11 + 488);
$t55 = namespace\__loadF64($l11 + 496);
$l33 = ((int)(($t54 === 0))) | ((int)(($t55 <= (0.0))));
$l32 = 0;
B256:
$l19 = ($l25) ? (0.0) : $l26;
$l34 = (namespace\__loadI328U($l15 + 3096));
$l35 = (namespace\__loadI328U($l15 + 3114));
$l36 = (namespace\__loadI328U($l15 + 3097));
$l37 = (namespace\__loadI328U($l15 + 3095));
$l38 = (F151::run($l15));
namespace\__zero24($l11 + 8928);
namespace\__storeI64($l11 + 8904, 0);
namespace\__storeI64($l11 + 8912, 0);
namespace\__storeI64($l11 + 8920, 0);
namespace\__storeI64($l11 + 8880, 0);
namespace\__storeI64($l11 + 8888, 0);
namespace\__storeI64($l11 + 8896, 0);
namespace\__storeI64($l11 + 8872, 0);
$l39 = (namespace\__loadI64($l1 + 4456));
$l40 = (namespace\__loadI64($l1 + 4480));
F1562::run(($l11 + 8864) & 0xFFFFFFFF, $l1, $l3, $l12, $l24, $l22, $l26);
$l41 = (namespace\__loadI32($l11 + 8868));
$l42 = (namespace\__loadI328U($l11 + 8864));
F1804::run($l1, $l2, $l3, 1, $l7, $l24, $l29, ($l11 + 8952) & 0xFFFFFFFF, ($l11 + 8872) & 0xFFFFFFFF, ($l11 + 8928) & 0xFFFFFFFF);
F1565::run(($l11 + 8840) & 0xFFFFFFFF, $l1, $l3);
if (($l7)) { goto B308; }
$l30 = $l25 & ((int)((($l37 & 255) === 0)));
B308:
$l43 = ($l11 + 832) & 0xFFFFFFFF;
$l44 = ($l7) ? $l24 : $l19;
$l45 = ($l1 + 4472) & 0xFFFFFFFF;
$l46 = ($l1 + 4448) & 0xFFFFFFFF;
$l47 = $l7 ^ 1;
$l17 = (($l24 < (1.0))) ? (1.0) : ((($l24 != $l24)) ? (1.0) : $l24);
$l48 = ($l1 + 2776) & 0xFFFFFFFF;
$l49 = ($l1 + 4352) & 0xFFFFFFFF;
$l50 = $l37 & 255;
$l51 = ((int)(($l50 === 0))) & $l22;
$l52 = \unpack('q', \pack('e', $l24))[1];
$l53 = ($l11 + 5296) & 0xFFFFFFFF;
$l54 = ($l11 + 888) & 0xFFFFFFFF;
$l55 = ((($l11 + 792) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF;
$l56 = ($l11 + 860) & 0xFFFFFFFF;
$l57 = (($l11 + 792) & 0xFFFFFFFF) | 4;
$l58 = ($l11 + 7024) & 0xFFFFFFFF;
$l59 = ($l11 + 7048) & 0xFFFFFFFF;
$l60 = ($l11 + 6976) & 0xFFFFFFFF;
$l61 = ($l11 + 7096) & 0xFFFFFFFF;
$l62 = ($l11 + 7072) & 0xFFFFFFFF;
$l63 = ($l11 + 7000) & 0xFFFFFFFF;
$l64 = ($l11 + 7552) & 0xFFFFFFFF;
$l65 = (namespace\__loadI64($l11 + 8848));
$l66 = ($l7) ? (($l11 + 7160) & 0xFFFFFFFF) : (($l11 + 7184) & 0xFFFFFFFF);
$l67 = ($l7) ? (($l11 + 7208) & 0xFFFFFFFF) : (($l11 + 7136) & 0xFFFFFFFF);
$l15 = 0;
$l68 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l65 === 0))) { goto B358; }
$t68 = namespace\__loadI64($l1 + 2648);
$l9 = (namespace\__loadI32((((namespace\__loadI32($l11 + 8840)) + $l15) & 0xFFFFFFFF)));
$l69 = $l9;
if (((($l69 ^ \PHP_INT_MIN) < ($t68 ^ \PHP_INT_MIN)))) { goto B357; }
namespace\f48(269434734, 287);
namespace\__trap();
B358:
if ((((namespace\__loadI64($l11 + 8856)) === 0))) { goto B371; }
namespace\f80((namespace\__loadI6432U($l11 + 8840)));
B371:
$l55 = 0;
F1804::run($l1, $l2, $l3, 0, $l7, $l24, $l29, ($l11 + 8952) & 0xFFFFFFFF, ($l11 + 8872) & 0xFFFFFFFF, ($l11 + 8928) & 0xFFFFFFFF);
$l70 = (namespace\__loadI32($l11 + 8928));
$l71 = (namespace\__loadI64($l11 + 8936));
if ((($l33 === 0))) { goto B355; }
$l4 = (((1 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN))) ? ($l10 * (namespace\__u64tof(((\is_int($v64 = $l71 + -1) ? $v64 : namespace\__add64($l71, -1)))))) : (0.0);
$l15 = ($l70 + 104) & 0xFFFFFFFF;
$l65 = $l71;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l65 === 0))) { goto B356; }
$t79 = namespace\__loadF64((($l15 + 4294967264) & 0xFFFFFFFF));
$t80 = namespace\__loadF64((($l15 + 4294967288) & 0xFFFFFFFF));
$t81 = namespace\__loadF64($l15);
$l4 = $l4 + (($t79 + $t80) + $t81);
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l15 = ($l15 + 168) & 0xFFFFFFFF;
continue 1;
}
B357:
$l6 = ((namespace\__loadI32($l1 + 2640)) + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l70 = (namespace\__loadI328U($l6 + 26));
$t84 = ($l70 + 4294967294) & 0xFFFFFFFF;
if ($t84 === 0) { goto B403; } elseif ($t84 === 1) { goto B344; } else { goto B402; }
B403:
F526::run(($l11 + 464) & 0xFFFFFFFF, $l20, $l9);
$l69 = (namespace\__loadI64($l11 + 480));
namespace\__storeI64($l11 + 8832, $l69);
namespace\__storeI64($l11 + 8824, (namespace\__loadI64($l11 + 472)));
namespace\__storeI64($l11 + 8816, (namespace\__loadI64($l11 + 464)));
if (((((F1566::run(($l11 + 8816) & 0xFFFFFFFF)) & 1) === 0))) { goto B419; }
if ((($l69 < 1))) { goto B344; }
namespace\f64(($l11 + 8816) & 0xFFFFFFFF);
goto B344;
B419:
$t91 = namespace\__loadI64($l1 + 736);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t91 ^ \PHP_INT_MIN)))) { goto B350; }
$l6 = ((namespace\__loadI32($l1 + 728)) + ((($l12 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t94 = namespace\__loadI328U($l6 + 3079);
F1563::run(($l11 + 440) & 0xFFFFFFFF, ($l11 + 8816) & 0xFFFFFFFF, $t94);
$l69 = (namespace\__loadI64($l11 + 456));
$l71 = (namespace\__loadI64($l11 + 448));
$l70 = (namespace\__loadI32($l11 + 444));
$l72 = (namespace\__loadI32($l11 + 440));
if ((((namespace\__loadI64($l11 + 8832)) < 1))) { goto B443; }
namespace\f64(($l11 + 8816) & 0xFFFFFFFF);
B443:
namespace\__storeI64($l11 + 8808, $l69);
namespace\__storeI64($l11 + 8800, $l71);
namespace\__storeI32($l11 + 8796, $l70);
namespace\__storeI32($l11 + 8792, $l72);
if ((($l7 === 0))) { goto B454; }
F1617::run(($l11 + 792) & 0xFFFFFFFF, $l2, ($l11 + 8792) & 0xFFFFFFFF, $l6);
$l4 = (namespace\__loadF64($l11 + 800));
goto B453;
B454:
namespace\__zero24($l11 + 8768);
F1279::run(($l11 + 8768) & 0xFFFFFFFF, $l2, ($l11 + 8792) & 0xFFFFFFFF, $l6, $l12, 0, ($l11 + 8952) & 0xFFFFFFFF);
namespace\__storeI64($l11 + 8760, (namespace\__loadI64($l1 + 2928)));
namespace\__storeI64($l11 + 8752, (namespace\__loadI64($l1 + 2904)));
namespace\__storeI64($l11 + 8744, (namespace\__loadI64($l1 + 2880)));
namespace\__storeI64($l11 + 8736, (namespace\__loadI64($l1 + 2856)));
namespace\__storeI64($l11 + 8728, (namespace\__loadI64($l1 + 3008)));
namespace\__storeI64($l11 + 8720, (namespace\__loadI64($l1 + 3000)));
namespace\__storeI64($l11 + 8712, (namespace\__loadI64($l1 + 2992)));
$l69 = (namespace\__loadI64($l1 + 4360));
namespace\__storeI64($l11 + 808, (namespace\__loadI64($l11 + 8784)));
namespace\__storeI64($l11 + 800, (namespace\__loadI64($l11 + 8776)));
namespace\__storeI64($l11 + 792, (namespace\__loadI64($l11 + 8768)));
F1253::run(($l11 + 8680) & 0xFFFFFFFF, $l1, $l2, ($l11 + 792) & 0xFFFFFFFF, 0.0, 0.0, $l17, $l12);
$l4 = (namespace\__loadF64($l11 + 8704));
$t115 = namespace\__loadI32($l11 + 8680);
$t116 = namespace\__loadI64($l11 + 8688);
$t117 = namespace\__loadI64($l11 + 8696);
F2423::run($t115, $t116, $t117);
F493::run($l48, ($l11 + 8712) & 0xFFFFFFFF);
F494::run($l49, $l69);
B453:
$l16 = 0.0;
$l6 = (F1567::run($l1, $l12));
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B501; }
$l16 = $l4;
if ((($l4 != (0.0)))) { goto B501; }
$l16 = 0.0;
B501:
namespace\__storeI64($l55, 0);
namespace\__storeI64($l55 + 8, 0);
namespace\__storeI32($l55 + 16, 0);
namespace\__storeI64($l11 + 808, (namespace\__loadI64($l11 + 8808)));
namespace\__storeI64($l11 + 800, (namespace\__loadI64($l11 + 8800)));
namespace\__storeI64($l11 + 792, (namespace\__loadI64($l11 + 8792)));
namespace\__storeI32($l11 + 936, $l9);
namespace\__storeI32($l11 + 816, 1098293);
namespace\__storeI32($l11 + 940, $l6);
namespace\__storeI64($l11 + 944, 4294967296);
namespace\__storeI64($l11 + 880, 4741671816366391296);
namespace\__storeI64($l11 + 872, 0);
namespace\__storeF64($l11 + 864, $l4);
namespace\__storeF64($l11 + 856, $l16);
namespace\__storeF64($l11 + 848, $l4);
$l69 = (namespace\__loadI64($l11 + 8872));
namespace\__storeI64($l11 + 840, $l69);
namespace\__zero24($l54);
namespace\__storeI3216($l11 + 952, 0);
namespace\__storeI64($l11 + 912, 4607182418800017408);
namespace\__storeI64($l11 + 928, 0);
namespace\__storeI64($l11 + 920, -4616189618054758400);
F1805::run(($l11 + 8928) & 0xFFFFFFFF, ($l11 + 792) & 0xFFFFFFFF);
$l69 = (\is_int($v64 = $l69 + 1) ? $v64 : namespace\__add64($l69, 1));
if ((($l69 === 0))) { goto B351; }
namespace\__storeI64($l11 + 8872, $l69);
goto B344;
B402:
$l72 = (namespace\__loadI328U($l6 + 27));
F906::run(($l11 + 416) & 0xFFFFFFFF, $l20, $l9);
$l71 = (namespace\__loadI64($l11 + 432));
namespace\__storeI64($l11 + 8672, $l71);
namespace\__storeI64($l11 + 8664, (namespace\__loadI64($l11 + 424)));
namespace\__storeI64($l11 + 8656, (namespace\__loadI64($l11 + 416)));
if ((($l70 !== 1))) { goto B555; }
if (((((F1351::run(($l11 + 8656) & 0xFFFFFFFF)) & 1) === 0))) { goto B554; }
B555:
if ((($l71 < 1))) { goto B344; }
namespace\f64(($l11 + 8656) & 0xFFFFFFFF);
goto B344;
B554:
$l6 = 0;
$t134 = namespace\__loadI64($l1 + 2432);
if ((!(($l69 ^ \PHP_INT_MIN) < ($t134 ^ \PHP_INT_MIN)))) { goto B568; }
$l6 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B568:
$l70 = (F1042::run($l1, $l6, $l24, $l29, $l47));
if ((($l70 === $l6))) { goto B576; }
$l73 = (namespace\__loadI64($l1 + 2432));
if ((!(($l69 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B352; }
$l6 = (namespace\__loadI32($l1 + 2424));
if ((((namespace\__loadI64($l1 + 2440)) !== 0))) { goto B587; }
namespace\__store24($l11 + 792, 0, $l73, $l6);
namespace\f579(($l11 + 792) & 0xFFFFFFFF, $l73, $l73, 538869469);
$l6 = (namespace\__loadI32($l11 + 792));
$l69 = (namespace\__loadI64($l11 + 800));
namespace\__store24($l1 + 2424, (namespace\__loadI64($l11 + 808)), $l69, $l6);
B587:
namespace\__storeI32((($l6 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l70);
$l6 = $l70;
B576:
$t148 = namespace\__loadI64($l1 + 736);
$l69 = $l6;
if ((!(($l69 ^ \PHP_INT_MIN) < ($t148 ^ \PHP_INT_MIN)))) { goto B353; }
$t150 = namespace\__loadI32($l1 + 728);
$l70 = (($l6 * 3152) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l11 + 792) & 0xFFFFFFFF, ($t150 + $l70) & 0xFFFFFFFF, 3152);
F130::run(($l11 + 792) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l11 + 5504) & 0xFFFFFFFF, ($l11 + 792) & 0xFFFFFFFF, 3152);
if ((((namespace\__loadI328U($l11 + 8563)) !== 20))) { goto B618; }
namespace\f888(($l11 + 5504) & 0xFFFFFFFF);
if ((($l71 < 1))) { goto B344; }
namespace\f64(($l11 + 8656) & 0xFFFFFFFF);
goto B344;
B618:
$t155 = ((namespace\__loadI328U($l11 + 8564)) + 4294967294) & 0xFFFFFFFF;
if ($t155 === 0) { goto B629; } elseif ($t155 === 1) { goto B630; } else { goto B628; }
B630:
namespace\f888(($l11 + 5504) & 0xFFFFFFFF);
if ((($l71 < 1))) { goto B636; }
namespace\f64(($l11 + 8656) & 0xFFFFFFFF);
B636:
$l69 = (namespace\__loadI64($l1 + 4480));
namespace\__storeI64($l43 + 16, (namespace\__loadI64($l11 + 8968)));
namespace\__storeI64($l43, (namespace\__loadI64($l11 + 8952)));
namespace\__storeI64($l43 + 8, (namespace\__loadI64($l11 + 8960)));
namespace\__storeI328($l11 + 792, 0);
$l71 = (namespace\__loadI64($l11 + 848));
if ((($l71 > 0))) { goto B651; }
if ((($l71 !== -5764607523034234880))) { goto B650; }
B651:
namespace\f115($l43);
B650:
namespace\__storeI32($l11 + 912, $l9);
namespace\__storeI3216($l11 + 924, 0);
namespace\__storeI32($l11 + 856, 1098293);
namespace\__storeI64($l11 + 916, 0);
namespace\__fill($__bloodpdfEngineM, $l56, 0, 52);
F539::run($l45, ($l11 + 792) & 0xFFFFFFFF);
$l6 = (namespace\f69(($l11 + 8880) & 0xFFFFFFFF, 16, 538869469));
namespace\__storeI32($l6 + 8, $l9);
namespace\__storeI64($l6, $l69);
goto B344;
B629:
namespace\f888(($l11 + 5504) & 0xFFFFFFFF);
if ((($l71 < 1))) { goto B674; }
namespace\f64(($l11 + 8656) & 0xFFFFFFFF);
B674:
$l69 = (namespace\__loadI64($l1 + 4456));
namespace\__storeI64($l43 + 16, (namespace\__loadI64($l11 + 8968)));
namespace\__storeI64($l43, (namespace\__loadI64($l11 + 8952)));
namespace\__storeI64($l43 + 8, (namespace\__loadI64($l11 + 8960)));
namespace\__storeI328($l11 + 792, 0);
$l71 = (namespace\__loadI64($l11 + 848));
if ((($l71 > 0))) { goto B689; }
if ((($l71 !== -5764607523034234880))) { goto B688; }
B689:
namespace\f115($l43);
B688:
namespace\__storeI32($l11 + 912, $l9);
namespace\__storeI3216($l11 + 924, 0);
namespace\__storeI32($l11 + 856, 1098293);
namespace\__storeI64($l11 + 916, 0);
namespace\__fill($__bloodpdfEngineM, $l56, 0, 52);
F539::run($l46, ($l11 + 792) & 0xFFFFFFFF);
$l6 = (namespace\f69(($l11 + 8904) & 0xFFFFFFFF, 16, 538869469));
namespace\__storeI32($l6 + 8, $l9);
namespace\__storeI64($l6, $l69);
goto B344;
B628:
F138::run(($l11 + 5472) & 0xFFFFFFFF, ($l11 + 5504) & 0xFFFFFFFF, $l24);
F139::run(($l11 + 5440) & 0xFFFFFFFF, ($l11 + 5504) & 0xFFFFFFFF);
F561::run(($l11 + 792) & 0xFFFFFFFF, ($l11 + 5504) & 0xFFFFFFFF, $l24);
$l74 = (namespace\__loadF64($l11 + 808));
$l75 = (namespace\__loadF64($l11 + 800));
$l76 = (namespace\__loadF64($l11 + 816));
$l77 = (namespace\__loadF64($l11 + 792));
$l78 = (namespace\__loadI328U($l66));
$l79 = (namespace\__loadI328U($l67));
$l80 = (namespace\__loadF64($l11 + 5472));
$l81 = (namespace\__loadF64($l11 + 5488));
$l82 = (namespace\__loadF64($l11 + 5440));
$l83 = (namespace\__loadF64($l11 + 5456));
$l8 = (($l80 + $l81) + $l82) + $l83;
$l84 = (namespace\__loadF64($l11 + 8392));
$l85 = (namespace\__loadF64($l11 + 8384));
$l86 = (namespace\__loadI32($l11 + 8520));
if ((($l7 === 0))) { goto B744; }
$l87 = (namespace\__loadF64($l11 + 5496));
$l88 = (namespace\__loadF64($l11 + 5480));
$l4 = $l87 + $l88;
$l89 = (namespace\__loadF64($l11 + 5464));
$l90 = (namespace\__loadF64($l11 + 5448));
if (((F536::run($l20, $l9, 1241832)) & 1)) { goto B743; }
if (((((F1292::run(($l11 + 8656) & 0xFFFFFFFF, $l72)) & 1) === 0))) { goto B347; }
if (((((namespace\__loadI328U($l11 + 6992)) & 255) === 0))) { goto B742; }
goto B347;
B744:
if ((($l71 < 1))) { goto B767; }
namespace\f64(($l11 + 8656) & 0xFFFFFFFF);
B767:
$l91 = (namespace\__loadI328U($l11 + 8565));
namespace\f562(($l11 + 400) & 0xFFFFFFFF, $l64, $l29);
$l16 = (namespace\__loadF64($l11 + 408));
$l73 = (namespace\__loadI64($l11 + 400));
$l72 = (namespace\__loadI328U($l11 + 7568));
namespace\f562(($l11 + 384) & 0xFFFFFFFF, $l63, $l29);
$l92 = (namespace\__loadI64($l11 + 392));
$l71 = (namespace\__loadI64($l11 + 384));
namespace\f562(($l11 + 368) & 0xFFFFFFFF, $l62, $l29);
$l93 = (namespace\__loadI64($l11 + 368));
$l94 = (namespace\__loadI64($l11 + 376));
namespace\f562(($l11 + 352) & 0xFFFFFFFF, $l61, $l29);
$l95 = (namespace\__loadI64($l11 + 360));
$l96 = 0;
$l97 = (namespace\__loadI64($l11 + 352));
$l98 = 0;
$l99 = (namespace\__loadI328U($l11 + 7088));
if (($l99)) { goto B798; }
$l98 = 0;
if (((F956::run(($l11 + 5504) & 0xFFFFFFFF)) & 1)) { goto B798; }
$l98 = 1;
if ((($l73 !== 0))) { goto B798; }
$l98 = $l32 & ((int)(($l84 > (0.0))));
B798:
$l100 = (F1616::run($l36, ($l11 + 5504) & 0xFFFFFFFF));
if ((($l30 === 0))) { goto B348; }
$l101 = 1;
$l102 = $l72 & 255;
if ((($l102 === 2))) { goto B817; }
$t217 = namespace\__loadF64($l11 + 7560);
$l101 = ((int)(($l102 === 3))) & ((int)(($t217 != (0.0))));
B817:
if (((((int)(($l29 < (0.0)))) === 0))) { goto B348; }
if ((($l101 === 0))) { goto B348; }
if (((((int)(((namespace\__loadF64($l11 + 8456)) <= (0.001)))) === 0))) { goto B348; }
if ((((namespace\__loadI328U($l11 + 8563)) !== 4))) { goto B741; }
if (((((namespace\__loadI328U($l11 + 8599)) & 255) === 0))) { goto B741; }
$l101 = (namespace\__loadI328U($l11 + 8598));
$l96 = (int)(($l101 < 2));
if ((($l101 > 1))) { goto B348; }
goto B349;
B743:
if (((namespace\__loadI328U($l11 + 6992)))) { goto B347; }
B742:
$l69 = (namespace\__loadI64($l1 + 4360));
if (((((F536::run($l20, $l9, 1241832)) & 1) === 0))) { goto B851; }
F1294::run(($l11 + 5328) & 0xFFFFFFFF, $l1, $l2, $l9, $l24, $l29, 1245920, 0, 0.0);
goto B850;
B851:
F1293::run(($l11 + 5328) & 0xFFFFFFFF, $l1, $l2, $l9, $l24, $l29, 1245920, 0, 0.0);
B850:
F494::run($l49, $l69);
$l16 = 0.0;
$l18 = 0.0;
if (((((int)(($l76 >= (0.0)))) === 0))) { goto B863; }
$l18 = $l76;
if ((($l76 != (0.0)))) { goto B863; }
$l18 = 0.0;
B863:
$l103 = (namespace\__loadF64($l11 + 5344));
$t236 = namespace\__loadI32($l11 + 5360);
$t237 = namespace\__loadI64($l11 + 5368);
$t238 = namespace\__loadI64($l11 + 5376);
namespace\f442($t236, $t237, $t238);
$l18 = $l18 + $l103;
if (((((int)(($l75 >= (0.0)))) === 0))) { goto B878; }
$l16 = $l75;
if ((($l75 != (0.0)))) { goto B878; }
$l16 = 0.0;
B878:
namespace\__zero24($l53 + 8);
namespace\__storeI64($l53, 0);
$l16 = $l18 + $l16;
namespace\__storeF64($l11 + 5288, $l16);
namespace\__storeF64($l11 + 5280, $l16);
goto B346;
B741:
$l96 = 1;
goto B349;
B356:
if (((((int)(($l4 < (0.0)))) === 0))) { goto B355; }
$l65 = $l71;
$l15 = $l70;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l65 === 0))) { goto B355; }
if ((((namespace\__loadI328U((($l15 + 161) & 0xFFFFFFFF))) !== 1))) { goto B906; }
$t245 = namespace\__loadI64($l1 + 736);
$l9 = (namespace\__loadI32((($l15 + 148) & 0xFFFFFFFF)));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t245 ^ \PHP_INT_MIN)))) { goto B354; }
$l6 = ($l15 + 56) & 0xFFFFFFFF;
$l4 = (namespace\__loadF64($l6));
$t249 = namespace\__loadI32((($l15 + 144) & 0xFFFFFFFF));
$t250 = namespace\__loadI32($l1 + 728);
$t251 = F1616::run($l36, ($t250 + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l9 = ($l15 + 128) & 0xFFFFFFFF;
$t252 = namespace\__loadF64($l9);
$l16 = (F1802::run($l1, $l2, $t249, $l24, $l29, ($l11 + 8952) & 0xFFFFFFFF, $t251, (int)(($t252 >= (0.0)))));
namespace\__storeF64($l6, $l16);
$l4 = $l16 - $l4;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B927; }
if ((($l4 != (0.0)))) { goto B926; }
B927:
$l4 = 0.0;
B926:
namespace\__storeF64((($l15 + 64) & 0xFFFFFFFF), $l4);
$l4 = (namespace\__loadF64((($l15 + 80) & 0xFFFFFFFF)));
$l18 = $l4;
$l17 = (namespace\__loadF64((($l15 + 88) & 0xFFFFFFFF)));
if ((($l4 > $l17))) { goto B940; }
$l18 = $l4;
if ((($l17 != $l17))) { goto B940; }
if ((($l4 == $l17))) { goto B948; }
$l18 = $l17;
goto B940;
B948:
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
B940:
$t261 = namespace\f290($l16, $l4, $l18);
namespace\__storeF64((($l15 + 72) & 0xFFFFFFFF), $t261);
if (((((int)(((namespace\__loadF64($l9)) >= (0.0)))) === 0))) { goto B906; }
namespace\__storeF64($l9, $l16);
B906:
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l15 = ($l15 + 168) & 0xFFFFFFFF;
continue 1;
}
B355:
$l95 = (((1 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN))) ? $l71 : 1;
$l73 = -1;
$l69 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l69 === $l95))) { goto B974; }
$l69 = (\is_int($v64 = $l69 + 1) ? $v64 : namespace\__add64($l69, 1));
$l65 = $l73;
$l9 = $l55;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l65 === 0))) { goto B973; }
$l15 = ($l70 + $l9) & 0xFFFFFFFF;
$t266 = namespace\__loadI32((($l15 + 152) & 0xFFFFFFFF));
$t267 = namespace\__loadI32((($l15 + 320) & 0xFFFFFFFF));
if (((($t266 >= 0x80000000 ? $t266 - 0x100000000 : $t266) <= ($t267 >= 0x80000000 ? $t267 - 0x100000000 : $t267)))) { goto B973; }
$l6 = ($l15 + 168) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l11 + 5080) & 0xFFFFFFFF, $l6, 168);
F2446::run(($l11 + 5080) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l11 + 624) & 0xFFFFFFFF, $l15, 168);
F2446::run(($l11 + 624) & 0xFFFFFFFF);
F2447::run($l6);
namespace\__copy($__bloodpdfEngineM, $l6, ($l11 + 624) & 0xFFFFFFFF, 168);
F2447::run($l15);
namespace\__copy($__bloodpdfEngineM, $l15, ($l11 + 5080) & 0xFFFFFFFF, 168);
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
$l9 = ($l9 + 4294967128) & 0xFFFFFFFF;
continue 1;
}
B974:
$l66 = (int)(((namespace\__loadI32($l1 + 4932)) === $l3));
if ((($l7 === 0))) { goto B1012; }
$l44 = $l24;
goto B1011;
B1012:
if (($l25)) { goto B1018; }
$l44 = $l19;
goto B1011;
B1018:
$l4 = (((1 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN))) ? ($l10 * (namespace\__u64tof(((\is_int($v64 = $l71 + -1) ? $v64 : namespace\__add64($l71, -1)))))) : (0.0);
$l15 = ($l70 + 104) & 0xFFFFFFFF;
$l65 = $l71;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l65 === 0))) { goto B1027; }
$t273 = namespace\__loadF64((($l15 + 4294967264) & 0xFFFFFFFF));
$t274 = namespace\__loadF64((($l15 + 4294967288) & 0xFFFFFFFF));
$t275 = namespace\__loadF64($l15);
$l4 = $l4 + (($t273 + $t274) + $t275);
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l15 = ($l15 + 168) & 0xFFFFFFFF;
continue 1;
}
B1027:
$l65 = (namespace\__loadI64($l1 + 736));
if (((($l68 & 1) === 0))) { goto B1043; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN)))) { goto B1007; }
$t279 = namespace\__loadI32($l1 + 728);
$t280 = namespace\__loadF64($l11 + 9040);
$t281 = namespace\__loadF64($l11 + 9056);
$t282 = namespace\__loadF64($l11 + 9008);
$t283 = namespace\__loadF64($l11 + 9024);
if (((((int)(((F1161::run(($t279 + ((($l12 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l4, $l5, $t280, $t281, $t282, $t283)) < $l4))) === 0))) { goto B1043; }
$l6 = ($l70 + 128) & 0xFFFFFFFF;
$l65 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l69 = ((($l71 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN))) ? $l65 : $l71;
$l9 = ($l6 + (namespace\__mul32((($l65 & 0xFFFFFFFF)), 168))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = $l9;
if ((($l71 === $l65))) { goto B1062; }
if ((($l69 === $l65))) { goto B1008; }
$l9 = ($l15 + 168) & 0xFFFFFFFF;
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
if ((((namespace\__loadF64($l15)) < (0.0)))) { continue 1; }
break;
}
$t290 = namespace\__loadI64($l1 + 736);
$l15 = ($l15 + 4294967168) & 0xFFFFFFFF;
$l9 = (namespace\__loadI32($l15 + 148));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t290 ^ \PHP_INT_MIN)))) { goto B1009; }
$t293 = namespace\__loadI32($l15 + 144);
$t294 = namespace\__loadI32($l1 + 728);
$t295 = F1616::run($l36, ($t294 + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l17 = (F1801::run($l1, $l2, $t293, $l24, $l29, ($l11 + 8952) & 0xFFFFFFFF, $t295));
namespace\__storeI64($l15 + 128, -4616189618054758400);
$t297 = namespace\__loadF64($l15 + 64);
$t298 = namespace\__loadF64($l15 + 56);
$l16 = ($l17 + $t297) - $t298;
if (((((int)(($l16 >= (0.0)))) === 0))) { goto B1090; }
if ((($l16 != (0.0)))) { goto B1089; }
B1090:
$l16 = 0.0;
B1089:
namespace\__storeF64($l15 + 56, $l17);
namespace\__storeF64($l15 + 64, $l16);
$l8 = (namespace\__loadF64($l15 + 72));
$l16 = (namespace\__loadF64($l15 + 80));
$l19 = $l16;
$l18 = (namespace\__loadF64($l15 + 88));
if ((($l16 > $l18))) { goto B1108; }
$l19 = $l16;
if ((($l18 != $l18))) { goto B1108; }
if ((($l16 == $l18))) { goto B1116; }
$l19 = $l18;
goto B1108;
B1116:
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
B1108:
$l16 = (namespace\f290($l17, $l16, $l19));
namespace\__storeF64($l15 + 72, $l16);
$l4 = $l16 + ($l4 - $l8);
continue 1;
B1062:
break;
}
$l65 = (namespace\__loadI64($l1 + 736));
B1043:
if ((!(($l14 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN)))) { goto B1010; }
$l15 = ((namespace\__loadI32($l1 + 728)) + ((($l12 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1596::run(($l11 + 224) & 0xFFFFFFFF, $l15, $l4, $l5, $l21);
$l16 = (namespace\__loadF64($l11 + 9024));
$l17 = (namespace\__loadF64($l11 + 9008));
$l18 = (namespace\__loadF64($l11 + 9056));
$l19 = (namespace\__loadF64($l11 + 9040));
$l8 = $l4;
$l65 = (namespace\__loadI64($l11 + 224));
if ((($l65 !== 1))) { goto B1149; }
$t317 = namespace\__loadI328U((($l15 + 3061) & 0xFFFFFFFF));
$t318 = namespace\__loadI64($l11 + 232);
$l8 = (F1254::run($t317, \unpack('e', \pack('q', $t318))[1], $l19, $l18, $l17, $l16));
B1149:
$l16 = (F1161::run($l15, $l8, $l5, $l19, $l18, $l17, $l16));
if ((($l65 !== 0))) { goto B1162; }
if ((($l16 == $l4))) { goto B1161; }
B1162:
$l29 = (($l65 === 0)) ? $l29 : $l16;
$l22 = 1;
$l26 = $l16;
$l44 = $l16;
B1161:
if (((((int)(($l16 < $l4))) === 0))) { goto B1011; }
$l66 = 1;
B1011:
namespace\__zero24($l11 + 5056);
if ((($l71 === 0))) { goto B1005; }
if (((($l37 & 255) === 0))) { goto B1182; }
if (((($l22 | $l7) === 0))) { goto B1182; }
$l6 = ($l70 + 104) & 0xFFFFFFFF;
$l17 = $l44 + (0.01);
$l69 = 0;
$l16 = 0.0;
$l73 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l95 = ((($l71 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN))) ? $l69 : $l71;
$l15 = ($l6 + (namespace\__mul32((($l69 & 0xFFFFFFFF)), 168))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l65 = $l69;
if ((($l71 === $l65))) { goto B1200; }
if ((($l95 === $l65))) { goto B1199; }
$l69 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
$t329 = namespace\__loadF64((($l15 + 4294967264) & 0xFFFFFFFF));
$t330 = namespace\__loadF64((($l15 + 4294967288) & 0xFFFFFFFF));
$t331 = namespace\__loadF64($l15);
$l4 = ($t329 + $t330) + $t331;
$l9 = (int)((($l73 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN)));
if ((($l9 === 0))) { goto B1198; }
if (((((int)(((($l10 + $l16) + $l4) > $l17))) === 0))) { goto B1198; }
namespace\__storeI64($l11 + 4096, $l65);
namespace\__storeI64($l11 + 4088, $l73);
F1056::run(($l11 + 5056) & 0xFFFFFFFF, ($l11 + 4088) & 0xFFFFFFFF);
$l16 = $l4;
$l73 = $l65;
continue 2;
B1200:
if ((!(($l73 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { goto B1005; }
namespace\__storeI64($l11 + 4072, $l73);
$l15 = ($l11 + 4072) & 0xFFFFFFFF;
goto B1006;
B1199:
namespace\f48(269434734, 1860);
namespace\__trap();
B1198:
$l15 = ($l15 + 168) & 0xFFFFFFFF;
$l16 = ($l16 + (($l9) ? $l10 : (0.0))) + $l4;
continue 1;
}
break;
}
B1182:
namespace\__storeI64($l11 + 4104, 0);
$l15 = ($l11 + 4104) & 0xFFFFFFFF;
goto B1006;
B1010:
namespace\f48(269434734, 1762);
namespace\__trap();
B1009:
namespace\f48(269434734, 1669);
namespace\__trap();
B1008:
namespace\f48(269434734, 1661);
namespace\__trap();
B1007:
namespace\f48(269434734, 1643);
namespace\__trap();
B1006:
namespace\__storeI64($l15 + 8, $l71);
F1056::run(($l11 + 5056) & 0xFFFFFFFF, $l15);
B1005:
$l15 = $l37 & 255;
$l4 = (namespace\__loadF64($l11 + 9040));
$l16 = (namespace\__loadF64($l11 + 9008));
$l17 = (namespace\__loadF64($l11 + 9064));
$l18 = (namespace\__loadF64($l11 + 9032));
$l104 = (namespace\__loadI64($l11 + 5064));
if ((($l104 !== 1))) { goto B1269; }
$l67 = ((int)(($l15 === 0))) | ((int)(($l35 < 2)));
goto B1268;
B1269:
$l67 = 0;
if (((((int)(($l104 === 0))) === 0))) { goto B1268; }
$l65 = 0;
$l58 = 1;
$l6 = 0;
goto B1267;
B1268:
$l58 = 0;
namespace\f73(($l11 + 200) & 0xFFFFFFFF, 0, 0, 0, 24, $l104, 0, 538869469);
$l6 = (namespace\__loadI32($l11 + 200));
$l65 = (namespace\__loadI64($l11 + 216));
B1267:
namespace\__storeI64($l11 + 5048, $l65);
$l65 = 0;
namespace\__storeI64($l11 + 5040, 0);
$l9 = 0;
namespace\__storeI32($l11 + 5036, 0);
namespace\__storeI32($l11 + 5032, $l6);
namespace\f73(($l11 + 176) & 0xFFFFFFFF, 0, 0, 0, 216, (\is_int($v64 = $l71 + 1) ? $v64 : namespace\__add64($l71, 1)), 0, 538869469);
namespace\__storeI64($l11 + 5016, 0);
namespace\__storeI32($l11 + 5012, 0);
namespace\__storeI64($l11 + 5024, (namespace\__loadI64($l11 + 192)));
namespace\__storeI6432($l11 + 5008, (namespace\__loadI64($l11 + 176)));
$l32 = (namespace\__loadI32($l1 + 4940));
$l6 = 0;
$l69 = 0;
if (($l58)) { goto B1309; }
namespace\f73(($l11 + 152) & 0xFFFFFFFF, 0, 0, 0, 8, $l104, 0, 538869469);
$l6 = (namespace\__loadI32($l11 + 152));
$l69 = (namespace\__loadI64($l11 + 168));
B1309:
namespace\__store24($l11 + 4984, $l69, 0, $l6);
if (($l58)) { goto B1322; }
namespace\f73(($l11 + 128) & 0xFFFFFFFF, 0, 0, 0, 8, $l104, 0, 538869469);
$l9 = (namespace\__loadI32($l11 + 128));
$l65 = (namespace\__loadI64($l11 + 144));
B1322:
namespace\__storeI64($l11 + 4976, $l65);
$l65 = 0;
namespace\__storeI64($l11 + 4968, 0);
$l6 = 0;
namespace\__storeI32($l11 + 4964, 0);
namespace\__storeI32($l11 + 4960, $l9);
$l9 = 0;
$l69 = 0;
if (($l58)) { goto B1339; }
namespace\f73(($l11 + 104) & 0xFFFFFFFF, 0, 0, 0, 8, $l104, 0, 538869469);
$l9 = (namespace\__loadI32($l11 + 104));
$l69 = (namespace\__loadI64($l11 + 120));
B1339:
$l64 = $l27 & $l47;
$l15 = (int)(($l15 === 2));
namespace\__store24($l11 + 4936, $l69, 0, $l9);
if (($l58)) { goto B1354; }
namespace\f73(($l11 + 80) & 0xFFFFFFFF, 0, 0, 0, 8, $l104, 0, 538869469);
$l6 = (namespace\__loadI32($l11 + 80));
$l65 = (namespace\__loadI64($l11 + 96));
B1354:
$l63 = $l64 ^ $l15;
$l84 = $l16 + $l4;
$l74 = $l18 + $l17;
namespace\__store24($l11 + 4912, $l65, 0, $l6);
$l50 = ((((int)(($l26 > (0.0)))) | ((int)((($l37 & 255) === 0)))) & $l22) & $l67;
$l43 = $l67 & $l22;
$l53 = $l7 | $l22;
$l33 = ($l1 + 3024) & 0xFFFFFFFF;
$l68 = $l67 & ((int)((($l36 & 255) < 2)));
$l55 = (($l12 * 3152) & 0xFFFFFFFF);
$l105 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l105 === $l104))) { goto B1402; }
$t360 = namespace\__loadI64($l11 + 5064);
if ((!(($l105 ^ \PHP_INT_MIN) < ($t360 ^ \PHP_INT_MIN)))) { goto B1401; }
$l15 = ((namespace\__loadI32($l11 + 5056)) + (((($l105 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l65 = (namespace\__loadI64($l15 + 8));
$l71 = (namespace\__loadI64($l15));
$l94 = (\is_int($v64 = $l65 - $l71) ? $v64 : namespace\__sub64($l65, $l71));
if (((($l65 ^ \PHP_INT_MIN) < ($l94 ^ \PHP_INT_MIN)))) { goto B1400; }
$l105 = (\is_int($v64 = $l105 + 1) ? $v64 : namespace\__add64($l105, 1));
$l69 = ((($l65 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN))) ? $l71 : $l65;
$l65 = $l69;
$l97 = (namespace\__loadI64($l11 + 8936));
$l73 = ((($l97 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN))) ? $l71 : $l97;
$l95 = $l73;
$l70 = (namespace\__loadI32($l11 + 8928));
$l54 = ($l71 & 0xFFFFFFFF);
$l6 = (($l54 * 168) & 0xFFFFFFFF);
$l9 = ($l70 + $l6) & 0xFFFFFFFF;
$l15 = $l9;
$l103 = (((1 ^ \PHP_INT_MIN) < ($l94 ^ \PHP_INT_MIN))) ? ($l10 * (namespace\__u64tof(((\is_int($v64 = $l94 + -1) ? $v64 : namespace\__add64($l94, -1)))))) : (0.0);
$l4 = $l103;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l71 === $l65))) { goto B1432; }
if ((($l71 === $l95))) { goto B1399; }
namespace\__storeI328((($l15 + 160) & 0xFFFFFFFF), 0);
$t370 = namespace\__loadF64((($l15 + 72) & 0xFFFFFFFF));
$t371 = namespace\__loadF64((($l15 + 96) & 0xFFFFFFFF));
$t372 = namespace\__loadF64((($l15 + 104) & 0xFFFFFFFF));
$l4 = (($l4 + $t370) + $t371) + $t372;
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l95 = (\is_int($v64 = $l95 + -1) ? $v64 : namespace\__add64($l95, -1));
$l15 = ($l15 + 168) & 0xFFFFFFFF;
continue 1;
}
B1432:
$l17 = $l44 - $l4;
$l65 = $l71;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l69 === $l65))) { goto B1452; }
if (((((int)(($l17 > (0.01)))) === 0))) { goto B1459; }
if ((!(($l65 ^ \PHP_INT_MIN) < ($l97 ^ \PHP_INT_MIN)))) { goto B1398; }
if ((((namespace\__loadF64((($l9 + 112) & 0xFFFFFFFF))) <= (0.0)))) { goto B1458; }
$t378 = namespace\__loadF64((($l9 + 56) & 0xFFFFFFFF));
$t379 = namespace\__loadF64((($l9 + 72) & 0xFFFFFFFF));
if ((($t378 > $t379))) { goto B1458; }
goto B1457;
B1459:
if ((!(($l65 ^ \PHP_INT_MIN) < ($l97 ^ \PHP_INT_MIN)))) { goto B1397; }
if ((((namespace\__loadF64((($l9 + 120) & 0xFFFFFFFF))) <= (0.0)))) { goto B1458; }
$t384 = namespace\__loadF64((($l9 + 56) & 0xFFFFFFFF));
$t385 = namespace\__loadF64((($l9 + 72) & 0xFFFFFFFF));
if (((((int)(($t384 < $t385))) === 0))) { goto B1457; }
B1458:
namespace\__storeI328((($l9 + 160) & 0xFFFFFFFF), 1);
B1457:
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
$l9 = ($l9 + 168) & 0xFFFFFFFF;
continue 1;
}
B1452:
if ((($l53 === 0))) { goto B1384; }
$l18 = 0.0;
$l65 = $l71;
$l4 = $l103;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = ($l70 + (namespace\__mul32((($l65 & 0xFFFFFFFF)), 168))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l69 === $l65))) { goto B1498; }
if ((($l73 === $l65))) { goto B1396; }
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
$t390 = namespace\__loadF64((($l15 + 96) & 0xFFFFFFFF));
$t391 = namespace\__loadF64((($l15 + 104) & 0xFFFFFFFF));
$l16 = $t390 + $t391;
if ((((namespace\__loadI328U((($l15 + 160) & 0xFFFFFFFF))) !== 1))) { goto B1509; }
$t394 = namespace\__loadF64((($l15 + 72) & 0xFFFFFFFF));
$l4 = $l16 + ($l4 + $t394);
$l15 = ($l15 + 168) & 0xFFFFFFFF;
continue 1;
B1509:
break;
}
$t395 = namespace\__loadF64($l15 + 56);
$l18 = $l16 + ($l18 + $t395);
continue 1;
B1498:
break;
}
$l106 = (\is_int($v64 = $l94 + 2) ? $v64 : namespace\__add64($l94, 2));
if (((($l106 ^ \PHP_INT_MIN) < ($l94 ^ \PHP_INT_MIN)))) { goto B1395; }
$l4 = ($l44 - $l4) - $l18;
$l90 = (($l4 != (0.0))) ? ((($l4 <= (0.0))) ? (-$l4) : (0.0)) : (0.0);
$l89 = (($l4 > (0.0))) ? $l4 : (0.0);
$l47 = ($l70 + 160) & 0xFFFFFFFF;
$l107 = 0;
$l93 = (\is_int($v64 = 0 - $l69) ? $v64 : namespace\__sub64(0, $l69));
$l57 = (0 - (($l54 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l107 === $l106))) { goto B1384; }
$l107 = (\is_int($v64 = $l107 + 1) ? $v64 : namespace\__add64($l107, 1));
$l95 = 0;
$l8 = 0.0;
$l65 = $l71;
$l75 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l4 = $l103;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = ($l70 + (namespace\__mul32((($l65 & 0xFFFFFFFF)), 168))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l69 === $l65))) { goto B1551; }
if ((($l73 === $l65))) { goto B1394; }
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
$t400 = namespace\__loadF64((($l15 + 96) & 0xFFFFFFFF));
$t401 = namespace\__loadF64((($l15 + 104) & 0xFFFFFFFF));
$l16 = $t400 + $t401;
if ((((namespace\__loadI328U((($l15 + 160) & 0xFFFFFFFF))) !== 1))) { goto B1562; }
$t404 = namespace\__loadF64((($l15 + 72) & 0xFFFFFFFF));
$l4 = $l16 + ($l4 + $t404);
$l15 = ($l15 + 168) & 0xFFFFFFFF;
continue 1;
B1562:
break;
}
$l95 = (\is_int($v64 = $l95 + 1) ? $v64 : namespace\__add64($l95, 1));
$l76 = (namespace\__loadF64($l15 + 120));
$l75 = $l75 + $l76;
$t406 = namespace\__loadF64($l15 + 112);
$l18 = $l18 + $t406;
$t407 = namespace\__loadF64($l15 + 64);
$l8 = $l8 + ($l76 * $t407);
$t408 = namespace\__loadF64($l15 + 56);
$l19 = $l16 + ($l19 + $t408);
continue 1;
B1551:
break;
}
if ((($l95 === 0))) { goto B1384; }
$l56 = (int)(($l94 === 0));
if ((($l56 === 0))) { goto B1590; }
$l54 = 0;
goto B1589;
B1590:
$l54 = ((namespace\f266($l94, 8, 538869469)) & 0xFFFFFFFF);
B1589:
$l16 = ($l44 - $l4) - $l19;
if (((((int)(($l17 > (0.01)))) === 0))) { goto B1602; }
if (((((int)(($l16 > (0.01)))) === 0))) { goto B1605; }
if (((((int)(($l18 > (0.0)))) === 0))) { goto B1605; }
if (((((int)(($l18 < (1.0)))) === 0))) { goto B1610; }
$l4 = $l18 * $l89;
if ((($l16 < $l4))) { goto B1610; }
if ((($l16 == $l4))) { goto B1616; }
$l16 = $l4;
goto B1610;
B1616:
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l16))[1]))))[1];
B1610:
$l4 = 0.0;
$l65 = $l71;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l95 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l92 = namespace\__sub64(0, (((($l97 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN))) ? $l65 : $l97));
$l9 = ($l47 + (namespace\__mul32((($l65 & 0xFFFFFFFF)), 168))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = $l9;
$l65 = $l95;
if (((((\is_int($v64 = $l93 + $l65) ? $v64 : namespace\__add64($l93, $l65))) === -1))) { goto B1601; }
if (((((\is_int($v64 = $l92 + $l65) ? $v64 : namespace\__add64($l92, $l65))) === -1))) { goto B1393; }
$l9 = ($l15 + 168) & 0xFFFFFFFF;
$l95 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
if (((namespace\__loadI328U($l15)))) { continue 1; }
break;
}
$l15 = ($l15 + 4294967136) & 0xFFFFFFFF;
$t422 = namespace\__loadF64($l15 + 56);
$t423 = namespace\__loadF64($l15 + 112);
$l76 = $t422 + ($l16 * (namespace\__fdiv($t423, $l18)));
$l19 = (namespace\__loadF64($l15 + 80));
$l75 = $l19;
$l8 = (namespace\__loadF64($l15 + 88));
if ((($l19 > $l8))) { goto B1653; }
$l75 = $l19;
if ((($l8 != $l8))) { goto B1653; }
if ((($l19 == $l8))) { goto B1661; }
$l75 = $l8;
goto B1653;
B1661:
$l75 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
B1653:
$l65 = (\is_int($v64 = $l65 + 2) ? $v64 : namespace\__add64($l65, 2));
$l19 = (namespace\f290($l76, $l19, $l75));
namespace\__storeF64($l15 + 72, $l19);
$l19 = $l19 - $l76;
namespace\__storeF64((($l54 + ((((((\is_int($v64 = $l95 - $l71) ? $v64 : namespace\__sub64($l95, $l71))) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l19);
$l4 = $l4 + $l19;
continue 1;
}
B1605:
if ((($l56 === 0))) { goto B1382; }
goto B1380;
B1602:
if (((((int)(($l16 < (-0.01)))) === 0))) { goto B1383; }
if (((((int)(($l8 > (0.0)))) === 0))) { goto B1383; }
$l76 = -$l16;
if (((((int)(($l75 < (1.0)))) === 0))) { goto B1688; }
$l4 = $l75 * $l90;
if ((($l4 > $l76))) { goto B1688; }
if ((($l4 != $l4))) { goto B1688; }
if ((($l4 == $l76))) { goto B1696; }
$l76 = $l4;
goto B1688;
B1696:
$l76 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l76))[1]))))[1];
B1688:
$l4 = 0.0;
$l65 = $l71;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l95 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l92 = namespace\__sub64(0, (((($l97 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN))) ? $l65 : $l97));
$l9 = ($l47 + (namespace\__mul32((($l65 & 0xFFFFFFFF)), 168))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = $l9;
$l65 = $l95;
if (((((\is_int($v64 = $l93 + $l65) ? $v64 : namespace\__add64($l93, $l65))) === -1))) { goto B1601; }
if (((((\is_int($v64 = $l92 + $l65) ? $v64 : namespace\__add64($l92, $l65))) === -1))) { goto B1392; }
$l9 = ($l15 + 168) & 0xFFFFFFFF;
$l95 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
if (((namespace\__loadI328U($l15)))) { continue 1; }
break;
}
$l15 = ($l15 + 4294967136) & 0xFFFFFFFF;
$t441 = namespace\__loadF64($l15 + 56);
$t442 = namespace\__loadF64($l15 + 120);
$t443 = namespace\__loadF64($l15 + 64);
$l75 = $t441 - ($l76 * (namespace\__fdiv(($t442 * $t443), $l8)));
$l16 = (namespace\__loadF64($l15 + 80));
$l19 = $l16;
$l18 = (namespace\__loadF64($l15 + 88));
if ((($l16 > $l18))) { goto B1734; }
$l19 = $l16;
if ((($l18 != $l18))) { goto B1734; }
if ((($l16 == $l18))) { goto B1742; }
$l19 = $l18;
goto B1734;
B1742:
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
B1734:
$l65 = (\is_int($v64 = $l65 + 2) ? $v64 : namespace\__add64($l65, 2));
$l16 = (namespace\f290($l75, $l16, $l19));
namespace\__storeF64($l15 + 72, $l16);
$l16 = $l16 - $l75;
namespace\__storeF64((($l54 + ((((((\is_int($v64 = $l95 - $l71) ? $v64 : namespace\__sub64($l95, $l71))) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l16);
$l4 = $l4 + $l16;
continue 1;
}
B1601:
if ((((\abs($l4)) < (0.01)))) { goto B1383; }
$l72 = ($l54 + $l57) & 0xFFFFFFFF;
$l25 = 0;
$l65 = $l71;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l95 = ((($l97 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN))) ? $l65 : $l97;
$l9 = ($l65 & 0xFFFFFFFF);
$l15 = ($l70 + ((($l9 * 168) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = ($l72 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l69 === $l65))) { goto B1774; }
if ((($l95 !== $l65))) { goto B1773; }
namespace\f48(269434734, 2472);
namespace\__trap();
B1774:
if (($l56)) { goto B1782; }
namespace\f80($l54);
B1782:
if (($l25 & 1)) { continue 3; }
goto B1384;
B1773:
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
if (((namespace\__loadI328U((($l15 + 160) & 0xFFFFFFFF))))) { goto B1793; }
$l16 = (namespace\__loadF64($l9));
if ((((int)(($l4 > (0.0)))) & ((int)(($l16 > (0.01)))))) { goto B1792; }
if ((((int)(($l4 < (0.0)))) & ((int)(($l16 < (-0.01)))))) { goto B1792; }
B1793:
$l15 = ($l15 + 168) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
B1792:
break;
}
$l25 = 1;
namespace\__storeI328($l15 + 160, 1);
continue 1;
}
break;
}
B1402:
$l17 = namespace\__u64tof(((\is_int($v64 = $l104 + -1) ? $v64 : namespace\__add64($l104, -1))));
$l4 = (((1 ^ \PHP_INT_MIN) < ($l104 ^ \PHP_INT_MIN))) ? ($l31 * $l17) : (0.0);
$l65 = 0;
$l107 = (namespace\__loadI64($l11 + 4992));
$l9 = (namespace\__loadI32($l11 + 4984));
$l15 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l104 === $l65))) { goto B1825; }
if ((($l107 === $l65))) { goto B1391; }
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
$t464 = namespace\__loadF64($l15);
$l4 = $l4 + $t464;
$l15 = ($l15 + 8) & 0xFFFFFFFF;
continue 1;
}
B1825:
if ((($l7 === 0))) { goto B1841; }
if (($l22)) { goto B1840; }
$t467 = namespace\__loadI64($l1 + 736);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t467 ^ \PHP_INT_MIN)))) { goto B1847; }
$l15 = ((namespace\__loadI32($l1 + 728)) + ((($l12 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\f562(($l11 + 24) & 0xFFFFFFFF, ($l15 + 1568) & 0xFFFFFFFF, $l5);
if ((((namespace\__loadI64($l11 + 24)) === 1))) { goto B1846; }
goto B1387;
B1847:
namespace\f48(269434734, 3576);
namespace\__trap();
B1846:
$l90 = 0.0;
$t472 = namespace\__loadI328U((($l15 + 3061) & 0xFFFFFFFF));
$t473 = namespace\__loadI64($l11 + 32);
$t474 = namespace\__loadF64($l11 + 9040);
$t475 = namespace\__loadF64($l11 + 9056);
$t476 = namespace\__loadF64($l11 + 9008);
$t477 = namespace\__loadF64($l11 + 9024);
$l18 = (F1254::run($t472, \unpack('e', \pack('q', $t473))[1], $t474, $t475, $t476, $t477));
$l6 = (int)(($l18 > $l4));
$l16 = ($l6) ? $l18 : (0.0);
if ((($l104 !== 1))) { goto B1388; }
$l15 = $l22;
$l108 = 0.0;
if ((($l18 > $l4))) { goto B1839; }
goto B1385;
B1841:
$l6 = 1;
$l16 = $l24;
$l15 = 1;
if ((($l104 === 1))) { goto B1839; }
goto B1388;
B1840:
$l6 = 1;
$l16 = $l26;
$l15 = $l22;
if ((($l104 !== 1))) { goto B1388; }
B1839:
if ((($l15 === 0))) { goto B1904; }
if (((($l37 & 255) === 0))) { goto B1903; }
B1904:
if (((($l37 & 255) === 0))) { goto B1901; }
if ((($l35 < 2))) { goto B1901; }
if (((((int)(($l107 === 0))) === 0))) { goto B1902; }
namespace\f48(269434734, 3660);
namespace\__trap();
B1903:
if ((($l107 === 0))) { goto B1390; }
namespace\__storeF64($l9, $l16);
goto B1387;
B1902:
$t489 = namespace\__loadF64($l9);
$l4 = $l16 - $t489;
$t490 = ($l35 + 4294967294) & 0xFFFFFFFF;
if ($t490 === 0) { goto B1899; } elseif ($t490 === 1) { goto B1898; } elseif ($t490 === 2) { goto B1897; } elseif ($t490 === 3) { goto B1896; } elseif ($t490 === 4) { goto B1895; } elseif ($t490 === 5) { goto B1894; } elseif ($t490 === 6) { goto B1900; } elseif ($t490 === 7) { goto B1900; } else { goto B1899; }
B1901:
if ((($l107 === 0))) { goto B1389; }
$l4 = (namespace\__loadF64($l9));
if ((($l4 > $l16))) { goto B1931; }
if ((($l16 != $l16))) { goto B1931; }
if ((($l4 == $l16))) { goto B1938; }
$l4 = $l16;
goto B1931;
B1938:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
B1931:
namespace\__storeF64($l9, $l4);
goto B1387;
B1900:
$l90 = 0.0;
if (((((int)(($l4 > (0.0)))) === 0))) { goto B1950; }
$l108 = $l4 * (0.5);
goto B1385;
B1950:
$l108 = ($l63) ? ((($l4 < (0.0))) ? $l4 : (0.0)) : (0.0);
goto B1385;
B1899:
$l90 = 0.0;
$l108 = ($l63) ? $l4 : (0.0);
goto B1385;
B1898:
$l90 = 0.0;
$l108 = ($l63) ? (0.0) : $l4;
goto B1385;
B1897:
$l90 = 0.0;
$l108 = ($l64) ? $l4 : (0.0);
goto B1385;
B1896:
$l90 = 0.0;
$l108 = ($l64) ? (0.0) : $l4;
goto B1385;
B1895:
$l108 = $l4 * (0.5);
$l90 = 0.0;
goto B1385;
B1894:
$l90 = 0.0;
$l108 = ($l63) ? ((($l4 < (0.0))) ? $l4 : (0.0)) : (0.0);
goto B1385;
B1401:
namespace\f48(269434734, 1996);
namespace\__trap();
B1400:
namespace\f45(269434734, 2000);
namespace\__trap();
B1399:
namespace\f48(269434734, 2022);
namespace\__trap();
B1398:
namespace\f48(269434734, 2062);
namespace\__trap();
B1397:
namespace\f48(269434734, 2081);
namespace\__trap();
B1396:
namespace\f48(269434734, 2117);
namespace\__trap();
B1395:
namespace\f45(269434734, 2157);
namespace\__trap();
B1394:
namespace\f48(269434734, 2181);
namespace\__trap();
B1393:
namespace\f48(269434734, 2297);
namespace\__trap();
B1392:
namespace\f48(269434734, 2388);
namespace\__trap();
B1391:
namespace\f48(269434734, 3562);
namespace\__trap();
B1390:
namespace\f48(269434734, 3631);
namespace\__trap();
B1389:
namespace\f48(269434734, 3653);
namespace\__trap();
B1388:
$l90 = 0.0;
if (((($l104 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B1386; }
$l108 = 0.0;
if ((($l6 === 0))) { goto B1385; }
$l18 = 0.0;
$l4 = $l16 - $l4;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B2029; }
$l18 = $l4;
if ((($l4 != (0.0)))) { goto B2029; }
$l18 = 0.0;
B2029:
$t501 = $l35;
if ($t501 === 0) { goto B2048; } elseif ($t501 === 1) { goto B2048; } elseif ($t501 === 2) { goto B2047; } elseif ($t501 === 3) { goto B2046; } elseif ($t501 === 4) { goto B2045; } elseif ($t501 === 5) { goto B2044; } elseif ($t501 === 6) { goto B2043; } elseif ($t501 === 7) { goto B2042; } elseif ($t501 === 8) { goto B2041; } elseif ($t501 === 9) { goto B2040; } else { goto B2048; }
B2048:
$l90 = 0.0;
if (((((int)(($l18 > (0.0)))) === 0))) { goto B2038; }
$l4 = namespace\__fdiv($l18, (namespace\__u64tof($l104)));
$l65 = $l104;
$l69 = $l107;
$l15 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l65 === 0))) { goto B1387; }
if ((($l69 === 0))) { goto B2039; }
$t505 = namespace\__loadF64($l15);
namespace\__storeF64($l15, $l4 + $t505);
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l69 = (\is_int($v64 = $l69 + -1) ? $v64 : namespace\__add64($l69, -1));
$l15 = ($l15 + 8) & 0xFFFFFFFF;
continue 1;
}
B2047:
$l90 = 0.0;
goto B2038;
B2046:
$l90 = 0.0;
$l108 = ($l63) ? (0.0) : $l4;
goto B1385;
B2045:
$l90 = 0.0;
$l108 = ($l64) ? $l4 : (0.0);
goto B1385;
B2044:
$l90 = 0.0;
$l108 = ($l64) ? (0.0) : $l4;
goto B1385;
B2043:
$l108 = $l4 * (0.5);
$l90 = 0.0;
goto B1385;
B2042:
$l90 = 0.0;
if (((((int)(($l4 > (0.0)))) === 0))) { goto B2038; }
$l90 = namespace\__fdiv($l18, $l17);
goto B1386;
B2041:
$l90 = 0.0;
if (((((int)(($l4 > (0.0)))) === 0))) { goto B2038; }
$l90 = namespace\__fdiv($l18, (namespace\__u64tof($l104)));
$l108 = $l90 * (0.5);
goto B1385;
B2040:
$l90 = 0.0;
if (((((int)(($l4 > (0.0)))) === 0))) { goto B2038; }
$l90 = namespace\__fdiv($l18, (namespace\__u64tof(((\is_int($v64 = $l104 + 1) ? $v64 : namespace\__add64($l104, 1))))));
$l108 = $l90;
goto B1385;
B2039:
namespace\f48(269434734, 3759);
namespace\__trap();
B2038:
$l108 = ($l63) ? $l4 : $l90;
goto B1385;
B1387:
$l90 = 0.0;
B1386:
$l108 = 0.0;
B1385:
$l68 = 0;
F2049::run($l1, ($l11 + 5008) & 0xFFFFFFFF, $l32, 0, 0);
if ((((namespace\__loadI64($l11 + 5016)) === 0))) { goto B2124; }
$t511 = namespace\__loadI32($l11 + 5008);
F1054::run(($l11 + 4368) & 0xFFFFFFFF, $l1, $t511);
$l37 = 1;
if (($l58)) { goto B2131; }
$l68 = ((namespace\f266($l104, 8, 538869469)) & 0xFFFFFFFF);
$l37 = (int)(($l104 === 0));
B2131:
$l65 = (\is_int($v64 = $l104 + -1) ? $v64 : namespace\__add64($l104, -1));
$l69 = 0;
$l103 = $l108;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l65 === -1))) { goto B2142; }
$l71 = ($l63) ? $l65 : $l69;
$l15 = ((($l71 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
namespace\__storeF64((($l68 + $l15) & 0xFFFFFFFF), $l103);
if ((!(($l71 ^ \PHP_INT_MIN) < ($l107 ^ \PHP_INT_MIN)))) { goto B2141; }
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l69 = (\is_int($v64 = $l69 + 1) ? $v64 : namespace\__add64($l69, 1));
$t516 = namespace\__loadF64((($l9 + $l15) & 0xFFFFFFFF));
$l103 = $l90 + ($l31 + ($l103 + $t516));
continue 1;
}
B2142:
namespace\__zero24($l11 + 4344);
$l30 = ($l7) ? 24 : 32;
$l50 = $l7 & $l27;
$l35 = (($l3 * 28) & 0xFFFFFFFF);
$l73 = 0;
$l76 = $l84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l73 === $l104))) { goto B2196; }
$t518 = namespace\__loadI64($l11 + 5064);
if (((($l73 ^ \PHP_INT_MIN) < ($t518 ^ \PHP_INT_MIN)))) { goto B2195; }
namespace\f48(269434734, 3922);
namespace\__trap();
B2196:
if (($l37)) { goto B2205; }
namespace\f80($l68);
B2205:
F1588::run(($l11 + 4368) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l11 + 4928)) === 0))) { goto B2211; }
namespace\f80((namespace\__loadI6432U($l11 + 4912)));
B2211:
if ((((namespace\__loadI64($l11 + 4952)) === 0))) { goto B2218; }
namespace\f80((namespace\__loadI6432U($l11 + 4936)));
B2218:
if ((((namespace\__loadI64($l11 + 4976)) === 0))) { goto B2225; }
namespace\f80((namespace\__loadI6432U($l11 + 4960)));
B2225:
if ((((namespace\__loadI64($l11 + 5000)) === 0))) { goto B2232; }
namespace\f80((namespace\__loadI6432U($l11 + 4984)));
B2232:
$t533 = namespace\__loadI32($l11 + 5008);
$t534 = namespace\__loadI64($l11 + 5016);
$t535 = namespace\__loadI64($l11 + 5024);
F1589::run($t533, $t534, $t535);
$t536 = namespace\__loadI32($l11 + 5032);
$t537 = namespace\__loadI64($l11 + 5040);
$t538 = namespace\__loadI64($l11 + 5048);
F2448::run($t536, $t537, $t538);
if ((((namespace\__loadI64($l11 + 5072)) === 0))) { goto B2247; }
namespace\f80((namespace\__loadI6432U($l11 + 5056)));
B2247:
$t542 = namespace\__loadI32($l11 + 8928);
$t543 = namespace\__loadI64($l11 + 8936);
$t544 = namespace\__loadI64($l11 + 8944);
F2449::run($t542, $t543, $t544);
if ((($l7 === 0))) { goto B2194; }
$l29 = ($l58) ? $l108 : (($l103 - $l31) - $l90);
goto B2193;
B2195:
$t546 = namespace\__loadI32($l11 + 5056);
$l9 = ($l73 & 0xFFFFFFFF);
$l15 = ($t546 + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l94 = (namespace\__loadI64($l15 + 8));
$l95 = (namespace\__loadI64($l15));
$l65 = (\is_int($v64 = $l94 - $l95) ? $v64 : namespace\__sub64($l94, $l95));
if (((($l94 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN)))) { goto B2189; }
if ((($l73 === $l107))) { goto B2190; }
$t551 = namespace\__loadI64($l11 + 4944);
if ((!(($l73 ^ \PHP_INT_MIN) < ($t551 ^ \PHP_INT_MIN)))) { goto B2191; }
$t553 = namespace\__loadI64($l11 + 4920);
if ((!(($l73 ^ \PHP_INT_MIN) < ($t553 ^ \PHP_INT_MIN)))) { goto B2192; }
$t555 = namespace\__loadI32($l11 + 4912);
$l15 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$l69 = (namespace\__loadI64((($t555 + $l15) & 0xFFFFFFFF)));
if ((($l53 === 0))) { goto B2288; }
$t559 = namespace\__loadF64((((namespace\__loadI32($l11 + 4936)) + $l15) & 0xFFFFFFFF));
$l4 = $l44 - $t559;
if (((((int)(($l69 === 0))) === 0))) { goto B2287; }
$l16 = 0.0;
$l6 = 1;
goto B2285;
B2288:
$l4 = 0.0;
if ((($l69 === 0))) { goto B2301; }
$l16 = 0.0;
goto B2286;
B2301:
$l6 = 1;
$l16 = 0.0;
goto B2285;
B2287:
$l16 = 0.0;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B2286; }
if ((($l4 == (0.0)))) { goto B2286; }
$l16 = $l4;
B2286:
$l16 = namespace\__fdiv($l16, (namespace\__u64tof($l69)));
$l6 = 0;
B2285:
$l70 = ($l68 + $l15) & 0xFFFFFFFF;
$l55 = ((namespace\__loadI32($l11 + 4984)) + $l15) & 0xFFFFFFFF;
$l18 = 0.0;
$l17 = ($l6) ? $l4 : ((($l4 > (0.0))) ? (0.0) : $l4);
if (((((int)(($l17 >= (0.0)))) === 0))) { goto B2325; }
$l18 = $l17;
if ((($l17 != (0.0)))) { goto B2325; }
$l18 = 0.0;
B2325:
$l75 = (namespace\__loadF64($l70));
$l89 = (namespace\__loadF64($l55));
if ((($l6 ^ 4294967295) & ((int)(($l4 <= (0.0)))))) { goto B2338; }
$l4 = 0.0;
$l8 = 0.0;
$t570 = $l34;
if ($t570 === 0) { goto B2345; } elseif ($t570 === 1) { goto B2345; } elseif ($t570 === 2) { goto B2345; } elseif ($t570 === 3) { goto B2351; } elseif ($t570 === 4) { goto B2350; } elseif ($t570 === 5) { goto B2349; } elseif ($t570 === 6) { goto B2183; } elseif ($t570 === 7) { goto B2348; } elseif ($t570 === 8) { goto B2347; } elseif ($t570 === 9) { goto B2346; } elseif ($t570 === 10) { goto B2344; } elseif ($t570 === 11) { goto B2343; } else { goto B2345; }
B2351:
$l8 = 0.0;
$l4 = ($l28) ? (0.0) : $l17;
goto B2183;
B2350:
$l8 = 0.0;
$l4 = ($l50) ? $l17 : (0.0);
goto B2183;
B2349:
$l8 = 0.0;
$l4 = ($l50) ? (0.0) : $l17;
goto B2183;
B2348:
$l8 = 0.0;
$l4 = ($l7) ? $l17 : (0.0);
goto B2183;
B2347:
$l4 = $l17 * (0.5);
$l8 = 0.0;
goto B2183;
B2346:
if (((($l65 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B2345; }
if ((($l18 > (0.0)))) { goto B2184; }
B2345:
$l8 = 0.0;
$l4 = ($l28) ? $l17 : (0.0);
goto B2183;
B2344:
if ((($l65 === 0))) { goto B2384; }
if ((($l18 > (0.0)))) { goto B2185; }
B2384:
$l8 = 0.0;
$l4 = ($l28) ? ((($l17 < (0.0))) ? $l17 : (0.0)) : (0.0);
goto B2183;
B2343:
if ((($l18 > (0.0)))) { goto B2186; }
$l8 = 0.0;
$l4 = ($l28) ? ((($l17 < (0.0))) ? $l17 : (0.0)) : (0.0);
goto B2183;
B2338:
$l8 = 0.0;
$l4 = ($l28) ? $l4 : (0.0);
goto B2183;
B2194:
$l29 = 0.0;
$l4 = $l76 - $l84;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B2193; }
$l29 = $l4;
if ((($l4 != (0.0)))) { goto B2193; }
$l29 = 0.0;
B2193:
$l65 = (namespace\__loadI64($l11 + 8912));
$t579 = namespace\__loadI64($l11 + 8888);
if (((($l65 | $t579) === 0))) { goto B2416; }
$t581 = namespace\__loadI64($l1 + 736);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t581 ^ \PHP_INT_MIN)))) { goto B2413; }
$l18 = $l26;
if (($l22)) { goto B2414; }
$l15 = ((namespace\__loadI32($l1 + 728)) + ((($l12 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1596::run(($l11 + 8) & 0xFFFFFFFF, $l15, $l29, $l5, $l21);
if ((((namespace\__loadI64($l11 + 8)) !== 1))) { goto B2415; }
$t587 = namespace\__loadI328U((($l15 + 3061) & 0xFFFFFFFF));
$t588 = namespace\__loadI64($l11 + 16);
$l4 = (namespace\__loadF64($l11 + 9040));
$l16 = (namespace\__loadF64($l11 + 9056));
$l17 = (namespace\__loadF64($l11 + 9008));
$l18 = (namespace\__loadF64($l11 + 9024));
$t593 = F1254::run($t587, \unpack('e', \pack('q', $t588))[1], $l4, $l16, $l17, $l18);
$l18 = (F1161::run($l15, $t593, $l5, $l4, $l16, $l17, $l18));
goto B2414;
B2416:
if ((((namespace\__loadI64($l11 + 8896)) === 0))) { goto B2449; }
namespace\f80((namespace\__loadI6432U($l11 + 8880)));
B2449:
if ((((namespace\__loadI64($l11 + 8920)) === 0))) { goto B2187; }
$l70 = (namespace\__loadI32($l11 + 8904));
goto B2188;
B2415:
$t601 = namespace\__loadF64($l11 + 9040);
$t602 = namespace\__loadF64($l11 + 9056);
$t603 = namespace\__loadF64($l11 + 9008);
$t604 = namespace\__loadF64($l11 + 9024);
$l18 = (F1161::run($l15, $l29, $l5, $t601, $t602, $t603, $t604));
B2414:
$l4 = 0.5;
$t606 = ($l34 + 4294967293) & 0xFFFFFFFF;
if ($t606 === 0) { goto B2477; } elseif ($t606 === 1) { goto B2475; } elseif ($t606 === 2) { goto B2476; } elseif ($t606 === 3) { goto B2474; } elseif ($t606 === 4) { goto B2473; } elseif ($t606 === 5) { goto B2471; } elseif ($t606 === 6) { goto B2472; } elseif ($t606 === 7) { goto B2471; } elseif ($t606 === 8) { goto B2471; } else { goto B2472; }
B2477:
$l4 = ($l28) ? (0.0) : (1.0);
goto B2471;
B2476:
$l4 = ($l50) ? (0.0) : (1.0);
goto B2471;
B2475:
$l4 = ($l50) ? (1.0) : (0.0);
goto B2471;
B2474:
$l4 = 0.0;
goto B2471;
B2473:
$l4 = ($l7) ? (1.0) : (0.0);
goto B2471;
B2472:
$l4 = ($l28) ? (1.0) : (0.0);
B2471:
$l75 = ($l63) ? (1.0) : (0.0);
$l8 = ($l63) ? (0.0) : (1.0);
$l10 = ($l64) ? (1.0) : (0.0);
$l103 = ($l64) ? (0.0) : (1.0);
$l70 = (namespace\__loadI32($l11 + 8904));
$l15 = $l70;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l65 === 0))) { goto B2515; }
$l69 = (namespace\__loadI64($l15));
$l71 = (namespace\__loadI64($l1 + 4456));
if ((!(($l69 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { goto B2507; }
$l9 = 0;
$t612 = namespace\__loadI64($l1 + 2432);
$l6 = (namespace\__loadI32((($l15 + 8) & 0xFFFFFFFF)));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t612 ^ \PHP_INT_MIN)))) { goto B2525; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B2525:
$t617 = namespace\__loadI64($l1 + 736);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t617 ^ \PHP_INT_MIN)))) { goto B2514; }
$l16 = 0.5;
$t620 = namespace\__loadI328U((((namespace\__loadI32($l1 + 728)) + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3098);
$t622 = (((F673::run($l36, $t620)) & 255) + 4294967293) & 0xFFFFFFFF;
if ($t622 === 0) { goto B2509; } elseif ($t622 === 1) { goto B2510; } elseif ($t622 === 2) { goto B2511; } elseif ($t622 === 3) { goto B2508; } else { goto B2512; }
B2515:
if ((((namespace\__loadI64($l11 + 8920)) === 0))) { goto B2545; }
namespace\f80($l70);
B2545:
$l65 = (namespace\__loadI64($l11 + 8888));
$l70 = (namespace\__loadI32($l11 + 8880));
$l15 = $l70;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l65 === 0))) { goto B2556; }
$l69 = (namespace\__loadI64($l15));
$l71 = (namespace\__loadI64($l1 + 4480));
if ((!(($l69 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { goto B2561; }
$l9 = 0;
$t631 = namespace\__loadI64($l1 + 2432);
$l6 = (namespace\__loadI32((($l15 + 8) & 0xFFFFFFFF)));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t631 ^ \PHP_INT_MIN)))) { goto B2569; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B2569:
$t636 = namespace\__loadI64($l1 + 736);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t636 ^ \PHP_INT_MIN)))) { goto B2513; }
$l16 = 0.5;
$t639 = namespace\__loadI328U((((namespace\__loadI32($l1 + 728)) + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3098);
$t641 = (((F673::run($l36, $t639)) & 255) + 4294967293) & 0xFFFFFFFF;
if ($t641 === 0) { goto B2587; } elseif ($t641 === 1) { goto B2586; } elseif ($t641 === 2) { goto B2585; } elseif ($t641 === 3) { goto B2583; } else { goto B2584; }
B2587:
$l16 = $l8;
goto B2583;
B2586:
$l16 = $l10;
goto B2583;
B2585:
$l16 = $l103;
goto B2583;
B2584:
$l16 = $l75;
B2583:
$l17 = ($l7) ? $l16 : $l4;
$l16 = ($l7) ? $l4 : $l16;
$l19 = $l74 + ($l24 * $l16);
$l6 = (namespace\__loadI32($l1 + 4472));
if ((((namespace\__loadI64($l1 + 4488)) !== 0))) { goto B2610; }
namespace\__store24($l11 + 792, 0, $l71, $l6);
F1052::run(($l11 + 792) & 0xFFFFFFFF, $l71, $l71, 538869469);
$l6 = (namespace\__loadI32($l11 + 792));
$l71 = (namespace\__loadI64($l11 + 800));
namespace\__store24($l1 + 4472, (namespace\__loadI64($l11 + 808)), $l71, $l6);
B2610:
$l9 = namespace\__mul32((($l69 & 0xFFFFFFFF)), 136);
namespace\__storeF64((($l6 + $l9) & 0xFFFFFFFF) + 88, $l19);
namespace\__storeF64((((namespace\__loadI32($l45)) + $l9) & 0xFFFFFFFF) + 96, $l84 + ($l18 * $l17));
namespace\__storeF64((((namespace\__loadI32($l45)) + $l9) & 0xFFFFFFFF) + 104, $l16);
namespace\__storeF64((((namespace\__loadI32($l45)) + $l9) & 0xFFFFFFFF) + 112, $l17);
namespace\__storeI328((((namespace\__loadI32($l45)) + $l9) & 0xFFFFFFFF) + 133, 1);
B2561:
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l15 = ($l15 + 16) & 0xFFFFFFFF;
continue 1;
}
B2556:
if ((((namespace\__loadI64($l11 + 8896)) === 0))) { goto B2187; }
goto B2188;
B2514:
namespace\f48(269434734, 4900);
namespace\__trap();
B2513:
namespace\f48(269434734, 5005);
namespace\__trap();
B2512:
$l16 = $l75;
goto B2508;
B2511:
$l16 = $l103;
goto B2508;
B2510:
$l16 = $l10;
goto B2508;
B2509:
$l16 = $l8;
B2508:
$l17 = ($l7) ? $l16 : $l4;
$l16 = ($l7) ? $l4 : $l16;
$l19 = $l74 + ($l24 * $l16);
$l6 = (namespace\__loadI32($l1 + 4448));
if ((((namespace\__loadI64($l1 + 4464)) !== 0))) { goto B2672; }
namespace\__store24($l11 + 792, 0, $l71, $l6);
F1052::run(($l11 + 792) & 0xFFFFFFFF, $l71, $l71, 538869469);
$l6 = (namespace\__loadI32($l11 + 792));
$l71 = (namespace\__loadI64($l11 + 800));
namespace\__store24($l1 + 4448, (namespace\__loadI64($l11 + 808)), $l71, $l6);
B2672:
$l9 = namespace\__mul32((($l69 & 0xFFFFFFFF)), 136);
namespace\__storeF64((($l6 + $l9) & 0xFFFFFFFF) + 88, $l19);
namespace\__storeF64((((namespace\__loadI32($l46)) + $l9) & 0xFFFFFFFF) + 96, $l84 + ($l18 * $l17));
namespace\__storeF64((((namespace\__loadI32($l46)) + $l9) & 0xFFFFFFFF) + 104, $l16);
namespace\__storeF64((((namespace\__loadI32($l46)) + $l9) & 0xFFFFFFFF) + 112, $l17);
namespace\__storeI328((((namespace\__loadI32($l46)) + $l9) & 0xFFFFFFFF) + 133, 1);
B2507:
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l15 = ($l15 + 16) & 0xFFFFFFFF;
continue 1;
}
B2413:
namespace\f48(269434734, 4818);
namespace\__trap();
B2192:
namespace\f48(269434734, 3942);
namespace\__trap();
B2191:
namespace\f48(269434734, 3938);
namespace\__trap();
B2190:
namespace\f48(269434734, 3930);
namespace\__trap();
B2189:
namespace\f45(269434734, 3926);
namespace\__trap();
B2188:
namespace\f80($l70);
B2187:
namespace\__storeI64($l11 + 808, (namespace\__loadI64($l11 + 4360)));
namespace\__storeI64($l11 + 800, (namespace\__loadI64($l11 + 4352)));
namespace\__storeI64($l11 + 792, (namespace\__loadI64($l11 + 4344)));
F1600::run($l0, $l1, $l2, 4, $l3, $l12, ($l11 + 9040) & 0xFFFFFFFF, ($l11 + 9008) & 0xFFFFFFFF, ($l11 + 8976) & 0xFFFFFFFF, $l23, $l29, $l22, $l26, $l5, $l21, $l38, $l39, $l40, ($l11 + 8952) & 0xFFFFFFFF, ($l11 + 792) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l11 + 8968)) < 1))) { goto B2731; }
namespace\f64(($l11 + 8952) & 0xFFFFFFFF);
B2731:
F1354::run($l1, $l41);
F1602::run($l1, $l42);
$__bloodpdfEngineG0 = ($l11 + 9072) & 0xFFFFFFFF;
return;
B2186:
$l69 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
if ((($l69 === 0))) { goto B2742; }
$l8 = namespace\__fdiv($l18, (namespace\__u64tof($l69)));
$l4 = $l8;
goto B2183;
B2742:
namespace\f45(269434734, 4110);
namespace\__trap();
B2185:
$l8 = namespace\__fdiv($l18, (namespace\__u64tof($l65)));
$l4 = $l8 * (0.5);
goto B2183;
B2184:
$l8 = namespace\__fdiv($l18, (namespace\__u64tof(((\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1))))));
B2183:
$t670 = namespace\__loadI64($l11 + 4968);
if ((!(($l73 ^ \PHP_INT_MIN) < ($t670 ^ \PHP_INT_MIN)))) { goto B2180; }
$l85 = (namespace\__loadF64((((namespace\__loadI32($l11 + 4960)) + $l15) & 0xFFFFFFFF)));
$l66 = (int)(($l65 === 0));
if ((($l66 === 0))) { goto B2766; }
$l57 = 0;
goto B2765;
B2766:
$l57 = ((namespace\f266($l65, 8, 538869469)) & 0xFFFFFFFF);
B2765:
$l106 = (\is_int($v64 = $l73 + 1) ? $v64 : namespace\__add64($l73, 1));
$l65 = namespace\__add64(($l95 ^ -1), $l94);
$l70 = (namespace\__loadI32($l11 + 5032));
$l72 = (($l9 * 24) & 0xFFFFFFFF);
$l9 = ($l70 + $l72) & 0xFFFFFFFF;
$l69 = 0;
$l56 = (namespace\__loadI32($l11 + 8928));
$l97 = (namespace\__loadI64($l11 + 8936));
$l93 = (namespace\__loadI64($l11 + 5040));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l65 !== -1))) { goto B2792; }
$l92 = (\is_int($v64 = $l95 - $l94) ? $v64 : namespace\__sub64($l95, $l94));
$l105 = (\is_int($v64 = $l95 + 1) ? $v64 : namespace\__add64($l95, 1));
$l77 = $l84 + $l75;
$l75 = $l74 + $l75;
$l65 = 0;
$l67 = (namespace\__loadI32($l11 + 5036));
$l94 = (namespace\__loadI64($l11 + 5048));
goto B2789;
B2792:
$l71 = ($l28) ? $l65 : $l69;
$l92 = (\is_int($v64 = $l71 + $l95) ? $v64 : namespace\__add64($l71, $l95));
if ((!(($l92 ^ \PHP_INT_MIN) < ($l97 ^ \PHP_INT_MIN)))) { goto B2179; }
$l15 = ($l56 + (namespace\__mul32((($l92 & 0xFFFFFFFF)), 168))) & 0xFFFFFFFF;
$l17 = (namespace\__loadF64($l15 + 96));
$l6 = (namespace\__loadI328U($l15 + 158));
$l18 = (namespace\__loadF64($l15 + 104));
$l15 = (namespace\__loadI328U($l15 + 159));
$l55 = ($l71 & 0xFFFFFFFF);
namespace\__storeF64((($l57 + (($l55 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
if ((!(($l73 ^ \PHP_INT_MIN) < ($l93 ^ \PHP_INT_MIN)))) { goto B2178; }
$t689 = namespace\__loadI64($l9 + 8);
if ((!(($l71 ^ \PHP_INT_MIN) < ($t689 ^ \PHP_INT_MIN)))) { goto B2177; }
$l18 = $l18 + (($l15) ? $l16 : (0.0));
$l17 = $l17 + (($l6) ? $l16 : (0.0));
$l15 = ((namespace\__loadI32($l9)) + ((($l55 * 120) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l15)))) { goto B2829; }
$l19 = 0.0;
goto B2828;
B2829:
$l19 = (namespace\__loadF64((($l15 + $l30) & 0xFFFFFFFF)));
B2828:
$l69 = (\is_int($v64 = $l69 + 1) ? $v64 : namespace\__add64($l69, 1));
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l4 = $l8 + ($l10 + ($l18 + (($l4 + $l17) + $l19)));
continue 1;
}
B2789:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l65 & 0xFFFFFFFF);
$l15 = (($l9 * 120) & 0xFFFFFFFF);
$l54 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l9 = (((\is_int($v64 = $l95 + $l65) ? $v64 : namespace\__add64($l95, $l65))) & 0xFFFFFFFF);
$l55 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l6 = (namespace\__loadI32($l11 + 5008));
$l9 = ($l6 + ((($l9 * 216) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = ($l6 + (namespace\__mul32(((((\is_int($v64 = $l105 + $l65) ? $v64 : namespace\__add64($l105, $l65))) & 0xFFFFFFFF)), 216))) & 0xFFFFFFFF;
$l71 = (namespace\__loadI64($l11 + 5016));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((\is_int($v64 = $l92 + $l65) ? $v64 : namespace\__add64($l92, $l65))) === 0))) { goto B2863; }
$l69 = (\is_int($v64 = $l95 + $l65) ? $v64 : namespace\__add64($l95, $l65));
if (((($l69 ^ \PHP_INT_MIN) < ($l97 ^ \PHP_INT_MIN)))) { goto B2862; }
namespace\f48(269434734, 4223);
namespace\__trap();
B2863:
namespace\__storeI64($l11 + 5048, $l94);
namespace\__storeI32($l11 + 5032, $l70);
namespace\__storeI64($l11 + 5040, $l93);
namespace\__storeI32($l11 + 5036, $l67);
$l73 = $l106;
if (($l66)) { continue 3; }
namespace\f80($l57);
$l73 = $l106;
continue 3;
B2862:
if ((!(($l69 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { goto B2176; }
if ((!namespace\__ltu64(((\is_int($v64 = $l69 + 1) ? $v64 : namespace\__add64($l69, 1))), $l71))) { goto B2175; }
F1603::run($l1, ($l11 + 4368) & 0xFFFFFFFF, $l9, $l6);
if ((!(($l73 ^ \PHP_INT_MIN) < ($l93 ^ \PHP_INT_MIN)))) { goto B2174; }
$l69 = (namespace\__loadI64((($l70 + $l72) & 0xFFFFFFFF) + 8));
if ((!(($l65 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { goto B2173; }
if ((($l94 !== 0))) { goto B2894; }
namespace\__storeI64($l11 + 808, 0);
namespace\__storeI64($l11 + 800, $l93);
$l67 = 0;
namespace\__storeI32($l11 + 796, 0);
namespace\__storeI32($l11 + 792, $l70);
F2450::run(($l11 + 792) & 0xFFFFFFFF, $l93, $l93);
$l94 = (namespace\__loadI64($l11 + 808));
$l93 = (namespace\__loadI64($l11 + 800));
$l70 = (namespace\__loadI32($l11 + 792));
$l69 = (namespace\__loadI64((($l70 + $l72) & 0xFFFFFFFF) + 8));
B2894:
if ((!(($l65 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { goto B2172; }
$l47 = ($l70 + $l72) & 0xFFFFFFFF;
$l25 = (namespace\__loadI32($l47));
if ((((namespace\__loadI64($l47 + 16)) !== 0))) { goto B2917; }
namespace\__store24($l11 + 792, 0, $l69, $l25);
F646::run(($l11 + 792) & 0xFFFFFFFF, $l69, $l69, 538869469);
$l25 = (namespace\__loadI32($l11 + 792));
$l69 = (namespace\__loadI64($l11 + 800));
namespace\__store24($l47, (namespace\__loadI64($l11 + 808)), $l69, $l25);
B2917:
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
$l47 = ($l25 + $l15) & 0xFFFFFFFF;
$l43 = (namespace\__loadI328U($l47));
namespace\__storeI328($l47, 0);
$l9 = ($l9 + 216) & 0xFFFFFFFF;
$l55 = ($l55 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 216) & 0xFFFFFFFF;
$l54 = ($l54 + 1) & 0xFFFFFFFF;
$l15 = ($l15 + 120) & 0xFFFFFFFF;
if ((($l43 === 0))) { continue 1; }
break;
}
namespace\__storeI32($l11 + 5032, $l70);
namespace\__copy($__bloodpdfEngineM, ($l11 + 4232) & 0xFFFFFFFF, ((((($l25 + $l15) & 0xFFFFFFFF) + 4294967176) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 112);
$t719 = namespace\__loadI32($l11 + 4320);
F537::run(($l11 + 792) & 0xFFFFFFFF, $t719, $l33);
$t720 = namespace\__loadI64($l1 + 736);
$l9 = ($l56 + ((($l55 * 168) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (namespace\__loadI32($l9 + 148));
if ((!(($l15 ^ \PHP_INT_MIN) < ($t720 ^ \PHP_INT_MIN)))) { goto B2954; }
$l69 = namespace\__add64(((\is_int($v64 = $l95 + $l65) ? $v64 : namespace\__add64($l95, $l65))), -1);
$l19 = (namespace\__loadF64($l11 + 816));
$l18 = (namespace\__loadF64($l11 + 808));
$l8 = (namespace\__loadF64($l11 + 800));
$l4 = (namespace\__loadF64($l11 + 792));
$t727 = namespace\__loadF64($l9 + 96);
$t728 = namespace\__loadI328U($l9 + 158);
$l17 = $t727 + (($t728) ? $l16 : (0.0));
$l15 = ((namespace\__loadI32($l1 + 728)) + ((($l15 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l25 = (namespace\__loadI32($l15 + 3008));
$l47 = (namespace\__loadI328U($l15 + 3060));
$t732 = namespace\__loadI328U($l15 + 3098);
$l6 = (F673::run($l36, $t732)) & 255;
if ((($l7 === 0))) { goto B2992; }
$l43 = ($l15 + 1680) & 0xFFFFFFFF;
$l56 = (namespace\__loadI328U((($l15 + 1632) & 0xFFFFFFFF)));
$l20 = 0;
if (((namespace\__loadI328U($l9 + 156)))) { goto B2999; }
if (((namespace\__loadI328U($l9 + 157)))) { goto B2999; }
if (((((namespace\__loadI328U($l11 + 4338)) & 255) !== 4))) { goto B2999; }
if (($l22)) { goto B2999; }
$l20 = (int)(((namespace\__loadI328U($l15 + 3094)) > 1));
B2999:
$l43 = (namespace\__loadI328U($l43));
$l56 = $l56 & 255;
if ((($l56 === 0))) { goto B2988; }
if (((($l43 & 255) === 0))) { goto B2988; }
if (((namespace\__loadI328U((($l15 + 1512) & 0xFFFFFFFF))) & 255)) { goto B2989; }
if ((($l6 > 1))) { goto B2989; }
F138::run(($l11 + 792) & 0xFFFFFFFF, $l15, $l24);
$l88 = (namespace\__loadF64($l11 + 808));
$l80 = (namespace\__loadF64($l11 + 792));
F139::run(($l11 + 792) & 0xFFFFFFFF, $l15);
$l81 = (namespace\__loadF64($l11 + 792));
$l82 = (namespace\__loadF64($l11 + 808));
$l83 = (($l80 + $l88) + $l81) + $l82;
$l87 = (($l89 - $l4) - $l18) - $l83;
if (((((int)(($l87 >= (0.0)))) === 0))) { goto B3033; }
if ((($l87 != (0.0)))) { goto B3032; }
B3033:
$l87 = 0.0;
B3032:
$l19 = (namespace\__loadF64($l11 + 4256));
$l8 = $l19;
$t757 = F1161::run($l15, $l87, $l29, $l80, $l88, $l81, $l82);
$l87 = $l83 + $t757;
if ((($l19 > $l87))) { goto B2990; }
$l8 = $l19;
if ((($l87 != $l87))) { goto B2990; }
if ((($l19 == $l87))) { goto B2991; }
$l8 = $l87;
goto B2990;
B2992:
$l55 = (namespace\__loadI328U((($l15 + 1704) & 0xFFFFFFFF)));
$l43 = (namespace\__loadI328U((($l15 + 1656) & 0xFFFFFFFF)));
if ((($l43 === 0))) { goto B2983; }
if ((($l6 > 1))) { goto B2983; }
if (((($l55 & 255) === 0))) { goto B2983; }
if (((namespace\__loadI328U((($l15 + 1488) & 0xFFFFFFFF))))) { goto B2983; }
if (((namespace\__loadI328U($l9 + 156)))) { goto B2983; }
F138::run(($l11 + 792) & 0xFFFFFFFF, $l15, $l24);
$l18 = (namespace\__loadF64($l11 + 816));
$l87 = (namespace\__loadF64($l11 + 800));
F139::run(($l11 + 792) & 0xFFFFFFFF, $l15);
$l88 = (namespace\__loadF64($l11 + 816));
$l80 = (namespace\__loadF64($l11 + 800));
$l81 = (($l18 + $l87) + $l88) + $l80;
$l4 = (($l89 - $l19) - $l8) - $l81;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B3085; }
if ((($l4 != (0.0)))) { goto B3084; }
B3085:
$l4 = 0.0;
B3084:
if ((((namespace\__loadI328U($l9 + 157)) !== 1))) { goto B2985; }
$l4 = (F564::run($l15, $l4, $l24, $l87, $l18, $l80, $l88));
goto B2984;
B2991:
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l87))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
B2990:
if ((((namespace\__loadI328U($l9 + 156)) === 1))) { goto B3109; }
if (((namespace\__loadI328U($l9 + 157)))) { goto B3109; }
$l71 = (namespace\__loadI64($l11 + 5016));
if (($l20)) { goto B3108; }
if ((!(($l69 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { goto B2171; }
if (((namespace\__loadI328U((((namespace\__loadI32($l11 + 5008)) + ((($l55 * 216) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 212)))) { goto B3108; }
$l20 = (namespace\__loadI328U($l11 + 4338));
if ((($l20 !== 5))) { goto B3126; }
if ((((namespace\__loadI328U($l15 + 1608)) !== 4))) { goto B3108; }
B3126:
if (((((int)(($l8 > ($l19 + (0.01))))) === 0))) { goto B3109; }
if ((((($l20 + 4294967292) & 0xFFFFFFFF) < 3))) { goto B3108; }
$t795 = namespace\__loadI32($l9 + 144);
if (((F2451::run($l1, $t795, 0)) & 1)) { goto B3108; }
B3109:
if (((((int)(($l8 > ($l19 + (0.01))))) === 0))) { goto B2988; }
F1594::run($l1, $l2, ($l11 + 4232) & 0xFFFFFFFF, $l8);
goto B2988;
B3108:
if ((!(($l69 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { goto B2170; }
$l15 = (namespace\__loadI32($l11 + 5008));
if ((((namespace\__loadI328U((($l15 + ((($l55 * 216) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 212)) !== 1))) { goto B3151; }
$l55 = ((namespace\__loadI32($l1 + 4940)) + 1) & 0xFFFFFFFF;
if ((($l55 === 0))) { goto B2169; }
namespace\__storeI32($l1 + 4940, $l55);
B3151:
namespace\__storeF64($l11 + 3968, $l8);
namespace\__storeI64($l11 + 3960, 1);
$t805 = namespace\__loadI32($l9 + 144);
$t806 = namespace\__loadF64($l9 + 72);
F1466::run(($l11 + 792) & 0xFFFFFFFF, $l1, $l2, $t805, $l24, $l29, ($l11 + 8952) & 0xFFFFFFFF, 1, $t806, ($l11 + 3960) & 0xFFFFFFFF, $l15, $l71, $l69);
$t807 = namespace\__loadI32($l11 + 4264);
$t808 = namespace\__loadI64($l11 + 4272);
$t809 = namespace\__loadI64($l11 + 4280);
namespace\f442($t807, $t808, $t809);
namespace\__copy($__bloodpdfEngineM, ($l11 + 4232) & 0xFFFFFFFF, ($l11 + 792) & 0xFFFFFFFF, 112);
namespace\__storeI32($l1 + 4940, $l32);
goto B2988;
B2989:
if ((($l6 === 7))) { goto B2987; }
B2988:
$t811 = namespace\__loadF64($l11 + 4256);
$l4 = (F1607::run((int)(($l56 === 0)), (int)((($l43 & 255) === 0)), $l6, $l89, $t811, $l4, $l18, $l63, $l64));
goto B2986;
B2987:
$t813 = namespace\__loadI32($l1 + 728);
$l69 = (namespace\__loadI64($l1 + 736));
$t815 = F82::run(($l11 + 4232) & 0xFFFFFFFF, $l18, $l48, (($l69 === 0)) ? 1299584 : $t813, $l69);
$l18 = $l85 - $t815;
if ((($l4 > $l18))) { goto B2986; }
if ((($l18 != $l18))) { goto B2986; }
if ((($l4 == $l18))) { goto B3193; }
$l4 = $l18;
goto B2986;
B3193:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
B2986:
$l4 = $l77 + $l4;
$t819 = namespace\__loadF64((($l57 + (($l54 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l18 = $l17 + ($l74 + $t819);
goto B2982;
B2985:
$t820 = namespace\__loadI32($l9 + 144);
$l4 = (F1156::run($l1, $l2, $t820, $l15, $l4, $l24, $l87, $l18, $l80, $l88, $l8, $l19));
B2984:
$l4 = $l81 + $l4;
$t822 = namespace\__loadF64($l11 + 4248);
if (((((int)(((\abs(($l4 - $t822))) > (0.01)))) === 0))) { goto B2983; }
$l18 = (namespace\__loadF64($l11 + 4256));
if ((((namespace\__loadI328U($l9 + 157)) !== 1))) { goto B3216; }
$t827 = namespace\__loadI64($l1 + 2648);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t827 ^ \PHP_INT_MIN)))) { goto B2168; }
$t829 = namespace\__loadI32($l9 + 148);
$t831 = namespace\__loadI32((((namespace\__loadI32($l1 + 2640)) + $l35) & 0xFFFFFFFF) + 20);
F1162::run(($l11 + 792) & 0xFFFFFFFF, $l1, $l2, $t829, $t831, ($l9 + 24) & 0xFFFFFFFF, $l24, $l29, ($l11 + 8952) & 0xFFFFFFFF, 1, $l4, 1, $l18);
$t832 = namespace\__loadI32($l11 + 4264);
$t833 = namespace\__loadI64($l11 + 4272);
$t834 = namespace\__loadI64($l11 + 4280);
namespace\f442($t832, $t833, $t834);
namespace\__copy($__bloodpdfEngineM, ($l11 + 4232) & 0xFFFFFFFF, ($l11 + 792) & 0xFFFFFFFF, 112);
goto B2983;
B3216:
namespace\__storeF64($l11 + 3952, $l18);
namespace\__storeI64($l11 + 3944, 1);
$t835 = namespace\__loadI32($l9 + 144);
$t836 = namespace\__loadI32($l11 + 5008);
$l71 = (namespace\__loadI64($l11 + 5016));
F1466::run(($l11 + 792) & 0xFFFFFFFF, $l1, $l2, $t835, $l24, $l29, ($l11 + 8952) & 0xFFFFFFFF, 1, $l4, ($l11 + 3944) & 0xFFFFFFFF, (($l71 === 0)) ? 1299584 : $t836, $l71, $l69);
$t838 = namespace\__loadI32($l11 + 4264);
$t839 = namespace\__loadI64($l11 + 4272);
$t840 = namespace\__loadI64($l11 + 4280);
namespace\f442($t838, $t839, $t840);
namespace\__copy($__bloodpdfEngineM, ($l11 + 4232) & 0xFFFFFFFF, ($l11 + 792) & 0xFFFFFFFF, 112);
B2983:
$t841 = namespace\__loadF64($l11 + 4248);
$t842 = F1607::run((int)((($l55 & 255) === 0)), (int)(($l43 === 0)), $l6, $l89, $t841, $l19, $l8, $l63, $l64);
$l18 = $l75 + $t842;
$t843 = namespace\__loadF64((($l57 + (($l54 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l17 + ($l84 + $t843);
B2982:
$t844 = namespace\__loadF64($l11 + 4232);
$t845 = namespace\__loadF64($l11 + 4240);
F580::run($l1, ($l11 + 4232) & 0xFFFFFFFF, $l18 - $t844, $l4 - $t845);
if (($l47 & 255)) { goto B3256; }
if ((($l25 === 2294967296))) { goto B3256; }
$l69 = (F143::run(($l11 + 4232) & 0xFFFFFFFF, $l49));
$l71 = (namespace\__loadI64($l1 + 4360));
if ((!(($l69 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { goto B2167; }
$l15 = (namespace\__loadI32($l1 + 4352));
if ((((namespace\__loadI64($l1 + 4368)) !== 0))) { goto B3269; }
namespace\__store24($l11 + 792, 0, $l71, $l15);
namespace\f144(($l11 + 792) & 0xFFFFFFFF, $l71, $l71, 538869469);
$l15 = (namespace\__loadI32($l11 + 792));
$l71 = (namespace\__loadI64($l11 + 800));
namespace\__store24($l1 + 4352, (namespace\__loadI64($l11 + 808)), $l71, $l15);
B3269:
namespace\__storeI32((($l15 + (namespace\__mul32((($l69 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 656, $l25);
B3256:
$l4 = (namespace\__loadF64($l11 + 4256));
$l17 = (namespace\__loadF64($l9 + 136));
if ((($l4 > $l17))) { goto B3290; }
if ((($l17 != $l17))) { goto B3290; }
if ((($l4 == $l17))) { goto B3299; }
$l4 = $l17;
goto B3290;
B3299:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
B3290:
namespace\__storeF64($l11 + 4256, $l4);
$l17 = (namespace\__loadF64($l11 + 4240));
$t863 = namespace\__loadI32($l11 + 4320);
F537::run(($l11 + 792) & 0xFFFFFFFF, $t863, $l33);
$t864 = namespace\__loadF64($l11 + 808);
$l4 = ($l4 + $l17) + $t864;
if ((($l76 > $l4))) { goto B3312; }
if ((($l4 != $l4))) { goto B3312; }
if ((($l76 == $l4))) { goto B3319; }
$l76 = $l4;
goto B3312;
B3319:
$l76 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l76))[1]))))[1];
B3312:
F960::run($l1, ($l11 + 4232) & 0xFFFFFFFF, $l24, $l29, $l27);
namespace\f145(($l11 + 4344) & 0xFFFFFFFF, ($l11 + 4232) & 0xFFFFFFFF);
$l56 = (namespace\__loadI32($l11 + 8928));
$l97 = (namespace\__loadI64($l11 + 8936));
continue 1;
B2954:
break;
}
break;
}
namespace\f48(269434734, 4252);
namespace\__trap();
B2180:
namespace\f48(269434734, 4131);
namespace\__trap();
B2179:
namespace\f48(269434734, 4158);
namespace\__trap();
B2178:
namespace\f48(269434734, 4188);
namespace\__trap();
B2177:
namespace\f48(269434734, 4188);
namespace\__trap();
B2176:
namespace\f48(269434734, 4232);
namespace\__trap();
B2175:
namespace\f48(269434734, 4227);
namespace\__trap();
B2174:
namespace\f48(269434734, 4244);
namespace\__trap();
B2173:
namespace\f48(269434734, 4244);
namespace\__trap();
B2172:
namespace\f48(269434734, 4239);
namespace\__trap();
B2171:
namespace\f48(269434734, 4396);
namespace\__trap();
B2170:
namespace\f48(269434734, 4440);
namespace\__trap();
B2169:
namespace\f45(269434734, 4447);
namespace\__trap();
B2168:
namespace\f48(269434734, 4645);
namespace\__trap();
B2167:
namespace\f48(269434734, 4746);
namespace\__trap();
B2141:
namespace\f48(269434734, 3908);
namespace\__trap();
B2124:
namespace\f48(269434734, 3872);
namespace\__trap();
B1384:
if ((($l94 === 0))) { goto B1380; }
goto B1381;
B1383:
if (($l56)) { goto B1380; }
B1382:
namespace\f80($l54);
B1381:
namespace\f73(($l11 + 56) & 0xFFFFFFFF, 0, 0, 0, 120, $l94, 0, 538869469);
$l15 = (namespace\__loadI32($l11 + 56));
$l65 = (namespace\__loadI64($l11 + 72));
goto B1379;
B1380:
$l65 = 0;
$l15 = 0;
B1379:
namespace\__storeI64($l11 + 4904, $l65);
$l73 = 0;
namespace\__storeI64($l11 + 4896, 0);
namespace\__storeI32($l11 + 4892, 0);
namespace\__storeI32($l11 + 4888, $l15);
$l90 = 0.0;
$l89 = 0.0;
$l17 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l69 === $l71))) { goto B3433; }
$t875 = namespace\__loadI64($l11 + 8936);
if ((!(($l71 ^ \PHP_INT_MIN) < ($t875 ^ \PHP_INT_MIN)))) { goto B3432; }
$l15 = ((namespace\__loadI32($l11 + 8928)) + $l6) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l15 + 158) & 0xFFFFFFFF))) !== 1))) { goto B3439; }
$l73 = (\is_int($v64 = $l73 + 1) ? $v64 : namespace\__add64($l73, 1));
if ((($l73 === 0))) { goto B3431; }
B3439:
if ((((namespace\__loadI328U((($l15 + 159) & 0xFFFFFFFF))) !== 1))) { goto B3449; }
$l73 = (\is_int($v64 = $l73 + 1) ? $v64 : namespace\__add64($l73, 1));
if ((($l73 === 0))) { goto B3430; }
B3449:
$l65 = 0;
if ((($l7 === 0))) { goto B3458; }
if (((namespace\__loadI328U((($l15 + 156) & 0xFFFFFFFF))))) { goto B3458; }
$t887 = namespace\__loadI328U((($l15 + 157) & 0xFFFFFFFF));
if ((($l43 | $t887) & 1)) { goto B3458; }
$l65 = ((namespace\__loadI6432U((($l15 + 144) & 0xFFFFFFFF))) << (32 & 63)) | 1;
B3458:
F2049::run($l1, ($l11 + 5008) & 0xFFFFFFFF, $l32, ($l65 & 0xFFFFFFFF), (((($l65 >> 32) & 4294967295)) & 0xFFFFFFFF));
if ((((namespace\__loadI328U((($l15 + 156) & 0xFFFFFFFF))) !== 1))) { goto B3471; }
namespace\__zero24($l11 + 4864);
$t892 = namespace\__loadI64($l1 + 736);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t892 ^ \PHP_INT_MIN)))) { goto B3429; }
$t894 = namespace\__loadI64($l1 + 2648);
$l9 = (namespace\__loadI32((($l15 + 144) & 0xFFFFFFFF)));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t894 ^ \PHP_INT_MIN)))) { goto B3428; }
$t897 = namespace\__loadI32($l1 + 728);
$t899 = namespace\__loadI32((((namespace\__loadI32($l1 + 2640)) + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20);
F1279::run(($l11 + 4864) & 0xFFFFFFFF, $l2, $l15, ($t897 + $l55) & 0xFFFFFFFF, $l12, $t899, ($l11 + 8952) & 0xFFFFFFFF);
if ((($l7 === 0))) { goto B3491; }
$l4 = (namespace\__loadF64((($l15 + 72) & 0xFFFFFFFF)));
goto B3490;
B3491:
$l4 = $l24;
if (($l68)) { goto B3490; }
$t903 = namespace\__loadI64($l1 + 736);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t903 ^ \PHP_INT_MIN)))) { goto B3427; }
$t905 = namespace\__loadI32($l1 + 728);
F1617::run(($l11 + 792) & 0xFFFFFFFF, $l2, $l15, ($t905 + $l55) & 0xFFFFFFFF);
$l16 = $l24;
$l4 = (namespace\__loadF64($l11 + 800));
if ((($l24 < $l4))) { goto B3507; }
$l16 = $l24;
if ((($l4 != $l4))) { goto B3507; }
if ((($l24 == $l4))) { goto B3515; }
$l16 = $l4;
goto B3507;
B3515:
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | $l52)))[1];
B3507:
$l4 = (namespace\__loadF64($l11 + 792));
if ((($l4 > $l16))) { goto B3490; }
if ((($l16 != $l16))) { goto B3490; }
if ((($l4 == $l16))) { goto B3529; }
$l4 = $l16;
goto B3490;
B3529:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
B3490:
namespace\__storeI64($l11 + 808, (namespace\__loadI64($l11 + 4880)));
namespace\__storeI64($l11 + 800, (namespace\__loadI64($l11 + 4872)));
namespace\__storeI64($l11 + 792, (namespace\__loadI64($l11 + 4864)));
$l16 = 1.0;
if ((($l4 < (1.0)))) { goto B3544; }
if ((($l4 != $l4))) { goto B3544; }
$l16 = $l4;
if ((($l4 != (1.0)))) { goto B3544; }
$l16 = 1.0;
B3544:
$l18 = 0.0;
F1253::run(($l11 + 4832) & 0xFFFFFFFF, $l1, $l2, ($l11 + 792) & 0xFFFFFFFF, 0.0, 0.0, $l16, $l12);
namespace\__storeI64($l11 + 4040, 0);
namespace\__storeI64($l11 + 4048, 0);
namespace\__storeF64($l11 + 4056, $l4);
$l65 = (namespace\__loadI64($l11 + 4832));
namespace\__storeI64($l11 + 4832, 0);
namespace\__storeI64($l11 + 4808, $l65);
$l65 = (namespace\__loadI64($l11 + 4840));
namespace\__storeI64($l11 + 4840, 0);
namespace\__storeI64($l11 + 4816, $l65);
$l65 = (namespace\__loadI64($l11 + 4848));
namespace\__storeI64($l11 + 4848, 0);
namespace\__storeI64($l11 + 4824, $l65);
namespace\__storeF64($l11 + 4064, (namespace\__loadF64($l11 + 4856)));
$t924 = namespace\__loadI32((($l15 + 148) & 0xFFFFFFFF));
F141::run(($l11 + 4120) & 0xFFFFFFFF, 14, ($l11 + 4040) & 0xFFFFFFFF, $t924, 0, 0, 0, ($l11 + 4808) & 0xFFFFFFFF);
goto B3419;
B3471:
$l9 = (namespace\__loadI32((($l15 + 148) & 0xFFFFFFFF)));
$l65 = $l9;
$l95 = (namespace\__loadI64($l1 + 736));
if (((namespace\__loadI328U((($l15 + 157) & 0xFFFFFFFF))))) { goto B3420; }
if (($l7)) { goto B3589; }
if (((($l65 ^ \PHP_INT_MIN) < ($l95 ^ \PHP_INT_MIN)))) { goto B3592; }
namespace\f48(269434734, 2931);
namespace\__trap();
B3592:
$l16 = 0.0;
$l72 = 0;
$l9 = ((namespace\__loadI32($l1 + 728)) + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l9 + 1488) & 0xFFFFFFFF))))) { goto B3585; }
$t934 = namespace\__loadI328U($l9 + 3098);
$l70 = (F673::run($l36, $t934));
F561::run(($l11 + 792) & 0xFFFFFFFF, $l9, $l24);
$l75 = (namespace\__loadF64($l11 + 816));
$l76 = (namespace\__loadF64($l11 + 800));
F138::run(($l11 + 4760) & 0xFFFFFFFF, $l9, $l24);
F139::run(($l11 + 4728) & 0xFFFFFFFF, $l9);
$l4 = (namespace\__loadF64($l11 + 4768));
$l18 = (namespace\__loadF64($l11 + 4784));
$l19 = (namespace\__loadF64($l11 + 4752));
$l8 = (namespace\__loadF64($l11 + 4736));
if ((($l67 ^ 1) | ((int)((($l70 & 255) > 1))))) { goto B3588; }
if ((((namespace\__loadI328U((($l9 + 1704) & 0xFFFFFFFF))) === 0))) { goto B3588; }
if ((((namespace\__loadI328U((($l9 + 1656) & 0xFFFFFFFF))) === 0))) { goto B3588; }
$l70 = 1;
goto B3587;
B3589:
if ((!(($l65 ^ \PHP_INT_MIN) < ($l95 ^ \PHP_INT_MIN)))) { goto B3426; }
$l18 = 0.0;
$l65 = 0;
$l9 = ((namespace\__loadI32($l1 + 728)) + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t949 = namespace\__loadI328U($l9 + 3098);
if ((((((int)((((F673::run($l36, $t949)) & 255) < 2))) & $l50) === 0))) { goto B3422; }
if (((namespace\__loadI328U((($l9 + 1512) & 0xFFFFFFFF))))) { goto B3422; }
if ((((namespace\__loadI328U((($l9 + 1632) & 0xFFFFFFFF))) === 0))) { goto B3422; }
$l4 = 0.0;
if ((((namespace\__loadI328U((($l9 + 1680) & 0xFFFFFFFF))) === 0))) { goto B3421; }
F561::run(($l11 + 792) & 0xFFFFFFFF, $l9, $l24);
F138::run(($l11 + 592) & 0xFFFFFFFF, $l9, $l24);
$l16 = (namespace\__loadF64($l11 + 608));
$l19 = (namespace\__loadF64($l11 + 592));
F139::run(($l11 + 592) & 0xFFFFFFFF, $l9);
$t960 = namespace\__loadF64($l11 + 792);
$t961 = namespace\__loadF64($l11 + 808);
$l8 = (namespace\__loadF64($l11 + 592));
$l75 = (namespace\__loadF64($l11 + 608));
$l76 = (($l19 + $l16) + $l8) + $l75;
$l4 = (($l26 - $t960) - $t961) - $l76;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B3662; }
if ((($l4 != (0.0)))) { goto B3661; }
B3662:
$l4 = 0.0;
B3661:
$t966 = F1161::run($l9, $l4, $l26, $l19, $l16, $l8, $l75);
$l4 = $l76 + $t966;
$l65 = 1;
goto B3421;
B3588:
$l54 = ($l15 + 144) & 0xFFFFFFFF;
$l70 = (namespace\__loadI32($l54));
if (((F536::run($l20, $l70, 1241832)) & 1)) { goto B3585; }
if (((F1942::run($l1, $l70, $l9)) & 1)) { goto B3585; }
if ((((namespace\__loadF64($l9 + 2952)) > (0.001)))) { goto B3586; }
$l70 = 0;
B3587:
$l72 = 1;
$t974 = namespace\__loadI32((($l15 + 144) & 0xFFFFFFFF));
$l16 = (F1155::run($l1, $l2, $t974, $l9, $l24, $l70));
goto B3585;
B3586:
$l77 = (($l18 + $l4) + $l19) + $l8;
$l16 = (namespace\__loadF64((($l15 + 72) & 0xFFFFFFFF)));
if (((namespace\__loadI328U($l9 + 3061)))) { goto B3706; }
$t979 = namespace\__loadF64($l11 + 4760);
$t980 = namespace\__loadF64($l11 + 4776);
$t981 = namespace\__loadF64($l11 + 4728);
$t982 = namespace\__loadF64($l11 + 4744);
$l16 = ((($l16 - $t979) - $t980) - $t981) - $t982;
if (((((int)(($l16 >= (0.0)))) === 0))) { goto B3710; }
if ((($l16 != (0.0)))) { goto B3706; }
B3710:
$l16 = 0.0;
B3706:
$t985 = namespace\__loadI32($l54);
$t986 = F1074::run($l9, $l16, ($l11 + 4760) & 0xFFFFFFFF, ($l11 + 4728) & 0xFFFFFFFF);
$t987 = F1156::run($l1, $l2, $t985, $l9, $t986, $l24, $l4, $l18, $l8, $l19, $l76, $l75);
$l16 = $l77 + $t987;
$l72 = 1;
B3585:
namespace\f562(($l11 + 40) & 0xFFFFFFFF, ($l9 + 2048) & 0xFFFFFFFF, $l29);
$l65 = (namespace\__loadI64($l11 + 40));
if ((($l66 === 0))) { goto B3734; }
if ((((namespace\__loadI328U($l9 + 3059)) !== 4))) { goto B3734; }
if ((((namespace\__loadI328U((($l9 + 3094) & 0xFFFFFFFF))) < 2))) { goto B3734; }
if (((namespace\__loadI328U((($l9 + 1512) & 0xFFFFFFFF))))) { goto B3734; }
if ((($l65 !== 0))) { goto B3734; }
if (((namespace\__loadI328U($l9 + 336)))) { goto B3733; }
if (((((int)(((namespace\__loadF64($l9 + 2952)) <= (0.001)))) === 0))) { goto B3733; }
$t1001 = namespace\__loadF64((($l15 + 72) & 0xFFFFFFFF));
$t1002 = namespace\__loadF64((($l15 + 56) & 0xFFFFFFFF));
$l4 = \abs(($t1001 - $t1002));
if (((((int)(($l4 <= (0.001)))) === 0))) { goto B3732; }
goto B3424;
B3734:
if ((($l65 !== 0))) { goto B3425; }
B3733:
$t1005 = namespace\__loadF64((($l15 + 72) & 0xFFFFFFFF));
$t1006 = namespace\__loadF64((($l15 + 56) & 0xFFFFFFFF));
$l4 = \abs(($t1005 - $t1006));
B3732:
if ((($l4 > (0.001)))) { goto B3425; }
if ((((namespace\__loadF64((($l15 + 112) & 0xFFFFFFFF))) > (0.0)))) { goto B3770; }
if ((((namespace\__loadF64((($l15 + 120) & 0xFFFFFFFF))) > (0.0)))) { goto B3770; }
if ((((namespace\__loadI328U($l9 + 1608)) === 4))) { goto B3424; }
$l54 = 0;
$t1014 = namespace\__loadI32((($l15 + 144) & 0xFFFFFFFF));
if (((((F2075::run($l1, $t1014, 0)) & 1) === 0))) { goto B3423; }
B3770:
$l54 = $l22;
goto B3423;
B3433:
if ((($l7 === 0))) { goto B3789; }
if ((($l89 > (0.0)))) { goto B3792; }
if (((((int)(($l90 > (0.0)))) === 0))) { goto B3789; }
B3792:
$l4 = $l90 + $l89;
if ((($l17 > $l4))) { goto B3789; }
if ((($l4 != $l4))) { goto B3789; }
if ((($l17 == $l4))) { goto B3803; }
$l17 = $l4;
goto B3789;
B3803:
$l17 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l17))[1]))))[1];
B3789:
$l15 = (namespace\f69(($l11 + 5032) & 0xFFFFFFFF, 24, 538869469));
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l11 + 4904)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l11 + 4896)));
namespace\__storeI64($l15, (namespace\__loadI64($l11 + 4888)));
F984::run(($l11 + 4984) & 0xFFFFFFFF, $l17);
F984::run(($l11 + 4960) & 0xFFFFFFFF, $l89);
F984::run(($l11 + 4936) & 0xFFFFFFFF, $l103);
F836::run(($l11 + 4912) & 0xFFFFFFFF, $l73);
continue 2;
B3432:
namespace\f48(269434734, 2535);
namespace\__trap();
B3431:
namespace\f45(269434734, 2546);
namespace\__trap();
B3430:
namespace\f45(269434734, 2555);
namespace\__trap();
B3429:
namespace\f48(269434734, 2600);
namespace\__trap();
B3428:
namespace\f48(269434734, 2608);
namespace\__trap();
B3427:
namespace\f48(269434734, 2630);
namespace\__trap();
B3426:
namespace\f48(269434734, 2829);
namespace\__trap();
B3425:
$l54 = 1;
goto B3423;
B3424:
$l54 = 0;
B3423:
$l47 = (namespace\__loadI32($l1 + 4976));
$l70 = ($l15 + 144) & 0xFFFFFFFF;
$l56 = (namespace\__loadI32($l70));
namespace\__storeI32($l1 + 4976, $l56);
$l4 = (namespace\__loadF64((($l15 + 128) & 0xFFFFFFFF)));
if ((($l4 >= (1000000000.0)))) { goto B3859; }
if (((((int)(($l4 > (0.0)))) === 0))) { goto B3858; }
if (((((int)(((\abs(((namespace\__loadF64((($l15 + 72) & 0xFFFFFFFF))) - $l4))) <= (0.001)))) === 0))) { goto B3858; }
B3859:
$l30 = (namespace\__loadI328U($l1 + 5005));
namespace\__storeI328($l1 + 5005, 1);
$l56 = 0;
$t1035 = namespace\__loadI64($l1 + 2432);
$l57 = (namespace\__loadI32($l70));
if ((!(($l57 ^ \PHP_INT_MIN) < ($t1035 ^ \PHP_INT_MIN)))) { goto B3874; }
$l56 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l57 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B3874:
$l25 = (int)(($l4 >= (0.0)));
$l9 = 1;
$l56 = (F2144::run($l1, $l57, $l56, 1));
$t1041 = namespace\__loadI32($l70);
F1774::run(($l11 + 4440) & 0xFFFFFFFF, $l1, $l2, $t1041, $l56, $l24, $l29, ($l11 + 8952) & 0xFFFFFFFF, $l72, $l16);
namespace\__storeI328($l1 + 5005, $l30);
$l18 = 0.0;
goto B3857;
B3858:
$l25 = (int)(($l4 >= (0.0)));
if (((($l54 | $l25) !== 1))) { goto B3897; }
F138::run(($l11 + 4696) & 0xFFFFFFFF, $l9, $l24);
F139::run(($l11 + 4664) & 0xFFFFFFFF, $l9);
$l56 = ($l15 + 72) & 0xFFFFFFFF;
$l18 = (namespace\__loadF64($l56));
if (((namespace\__loadI328U($l9 + 3061)))) { goto B3906; }
$t1046 = namespace\__loadF64($l11 + 4696);
$t1047 = namespace\__loadF64($l11 + 4712);
$t1048 = namespace\__loadF64($l11 + 4664);
$t1049 = namespace\__loadF64($l11 + 4680);
$l18 = ((($l18 - $t1046) - $t1047) - $t1048) - $t1049;
B3906:
if (((((int)(($l18 >= (0.0)))) === 0))) { goto B3917; }
if ((($l18 != (0.0)))) { goto B3916; }
B3917:
$l18 = 0.0;
B3916:
if (((((F2142::run($l1, $l15, $l29)) & 1) === 0))) { goto B3925; }
namespace\__storeI64($l11 + 4024, 1);
namespace\__storeI64($l11 + 4032, (namespace\__loadI64((($l15 + 56) & 0xFFFFFFFF))));
$t1055 = namespace\__loadI32($l70);
F566::run(($l11 + 4552) & 0xFFFFFFFF, $l1, $l2, $t1055, $l24, $l29, ($l11 + 8952) & 0xFFFFFFFF, $l72, $l16, ($l11 + 4024) & 0xFFFFFFFF);
$l4 = (namespace\__loadF64($l11 + 4576));
namespace\__storeF64($l11 + 4576, (namespace\__loadF64($l56)));
$l9 = (namespace\__loadI328U($l11 + 4658));
namespace\__copy($__bloodpdfEngineM, ($l11 + 4440) & 0xFFFFFFFF, ($l11 + 4552) & 0xFFFFFFFF, 112);
$l18 = ($l9) ? $l4 : (0.0);
goto B3894;
B3925:
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B3896; }
if ((($l22 === 0))) { goto B3946; }
if (((((namespace\__loadI328U((($l9 + 3059) & 0xFFFFFFFF))) & 30) === 6))) { goto B3896; }
B3946:
$l25 = 1;
namespace\__storeI328($l11 + 4016, 1);
namespace\__storeI64($l11 + 4008, 0);
namespace\__storeF64($l11 + 4000, $l18);
$t1063 = namespace\__loadI32($l70);
F1773::run(($l11 + 4440) & 0xFFFFFFFF, $l1, $l2, $t1063, $l24, $l29, ($l11 + 8952) & 0xFFFFFFFF, $l72, $l16, ($l11 + 4000) & 0xFFFFFFFF);
goto B3895;
B3897:
F508::run(($l11 + 4440) & 0xFFFFFFFF, $l1, $l2, $l56, $l24, $l29, ($l11 + 8952) & 0xFFFFFFFF, $l72, $l16);
$l18 = 0.0;
$l9 = 0;
$l25 = 0;
goto B3857;
B3896:
namespace\__storeI328($l11 + 3992, 1);
namespace\__storeI64($l11 + 3984, 0);
namespace\__storeF64($l11 + 3976, $l18);
$t1064 = namespace\__loadI32($l70);
F952::run(($l11 + 4440) & 0xFFFFFFFF, $l1, $l2, $t1064, $l24, $l29, ($l11 + 8952) & 0xFFFFFFFF, $l72, $l16, ($l11 + 3976) & 0xFFFFFFFF);
B3895:
$l18 = 0.0;
B3894:
$l9 = 0;
B3857:
if (((($l9 | (($l54 | $l25) ^ 1)) !== 1))) { goto B3977; }
if (((((int)(($l29 < (0.0)))) === 0))) { goto B3977; }
if (((namespace\__loadI328U((($l15 + 161) & 0xFFFFFFFF))))) { goto B3977; }
$t1069 = namespace\__loadF64($l11 + 4464);
$l9 = ($l15 + 72) & 0xFFFFFFFF;
$t1070 = namespace\__loadF64($l9);
if (((((int)(($t1069 > ($t1070 + (0.01))))) === 0))) { goto B3977; }
$t1072 = namespace\__loadI32($l70);
if (((((F2075::run($l1, $t1072, 0)) & 1) === 0))) { goto B3977; }
$l18 = (namespace\__loadF64($l11 + 4464));
namespace\__storeF64($l11 + 4464, (namespace\__loadF64($l9)));
B3977:
namespace\__storeI32($l1 + 4976, $l47);
namespace\__copy($__bloodpdfEngineM, ($l11 + 4120) & 0xFFFFFFFF, ($l11 + 4440) & 0xFFFFFFFF, 112);
goto B3419;
B3422:
$l4 = 0.0;
B3421:
namespace\__storeF64($l11 + 4800, $l4);
namespace\__storeI64($l11 + 4792, $l65);
$t1077 = namespace\__loadI32((($l15 + 144) & 0xFFFFFFFF));
$t1078 = namespace\__loadF64((($l15 + 72) & 0xFFFFFFFF));
F566::run(($l11 + 4120) & 0xFFFFFFFF, $l1, $l2, $t1077, $l24, $l29, ($l11 + 8952) & 0xFFFFFFFF, 1, $t1078, ($l11 + 4792) & 0xFFFFFFFF);
goto B3419;
B3420:
if ((!(($l65 ^ \PHP_INT_MIN) < ($l95 ^ \PHP_INT_MIN)))) { goto B4016; }
$l70 = ((namespace\__loadI32($l1 + 728)) + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t1081 = namespace\__loadI328U($l70 + 3098);
$l54 = (F673::run($l36, $t1081)) & 255;
if ((($l7 === 0))) { goto B4025; }
$l18 = 0.0;
$l72 = 0;
if ((((int)(($l54 < 2))) & $l43)) { goto B4024; }
goto B4013;
B4025:
$l18 = 0.0;
$l72 = 0;
if (((namespace\__loadI328U((($l70 + 1488) & 0xFFFFFFFF))))) { goto B4015; }
if (((($l67 & ((int)(($l54 < 2)))) === 0))) { goto B4015; }
if ((((namespace\__loadI328U((($l70 + 1704) & 0xFFFFFFFF))) === 0))) { goto B4015; }
$l4 = 0.0;
if ((((namespace\__loadI328U((($l70 + 1656) & 0xFFFFFFFF))) === 0))) { goto B4014; }
F561::run(($l11 + 792) & 0xFFFFFFFF, $l70, $l24);
$l4 = 0.0;
$l72 = 1;
$t1092 = namespace\__loadF64($l11 + 816);
$t1093 = namespace\__loadF64($l11 + 800);
$l16 = ($l24 - $t1092) - $t1093;
if (((((int)(($l16 >= (0.0)))) === 0))) { goto B4014; }
if ((($l16 == (0.0)))) { goto B4014; }
$l4 = $l16;
goto B4014;
B4024:
if (((namespace\__loadI328U((($l70 + 1512) & 0xFFFFFFFF))))) { goto B4013; }
if ((((namespace\__loadI328U((($l70 + 1632) & 0xFFFFFFFF))) === 0))) { goto B4013; }
$l4 = 0.0;
if ((((namespace\__loadI328U((($l70 + 1680) & 0xFFFFFFFF))) === 0))) { goto B4012; }
F561::run(($l11 + 792) & 0xFFFFFFFF, $l70, $l24);
F138::run(($l11 + 592) & 0xFFFFFFFF, $l70, $l24);
$l16 = (namespace\__loadF64($l11 + 608));
$l19 = (namespace\__loadF64($l11 + 592));
F139::run(($l11 + 592) & 0xFFFFFFFF, $l70);
$t1104 = namespace\__loadF64($l11 + 792);
$t1105 = namespace\__loadF64($l11 + 808);
$l8 = (namespace\__loadF64($l11 + 592));
$l75 = (namespace\__loadF64($l11 + 608));
$l76 = (($l19 + $l16) + $l8) + $l75;
$l4 = (($l26 - $t1104) - $t1105) - $l76;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B4079; }
if ((($l4 != (0.0)))) { goto B4078; }
B4079:
$l4 = 0.0;
B4078:
$t1110 = F1161::run($l70, $l4, $l26, $l19, $l16, $l8, $l75);
$l4 = $l76 + $t1110;
$l72 = 1;
goto B4012;
B4016:
namespace\f48(269434734, 2676);
namespace\__trap();
B4015:
$l4 = 0.0;
B4014:
$t1111 = namespace\__loadI32((($l15 + 144) & 0xFFFFFFFF));
$t1112 = namespace\__loadF64((($l15 + 72) & 0xFFFFFFFF));
F1609::run(($l11 + 4120) & 0xFFFFFFFF, $l1, $l2, $l9, $t1111, ($l15 + 24) & 0xFFFFFFFF, $l24, $l29, ($l11 + 8952) & 0xFFFFFFFF, $l72, $l4, 1, $t1112);
goto B3419;
B4013:
$l4 = 0.0;
B4012:
$t1113 = namespace\__loadI32((($l15 + 144) & 0xFFFFFFFF));
$t1114 = namespace\__loadF64((($l15 + 72) & 0xFFFFFFFF));
F1609::run(($l11 + 4120) & 0xFFFFFFFF, $l1, $l2, $l9, $t1113, ($l15 + 24) & 0xFFFFFFFF, $l24, $l29, ($l11 + 8952) & 0xFFFFFFFF, 1, $t1114, $l72, $l4);
B3419:
$l19 = (namespace\__loadF64($l11 + 4144));
$l16 = (namespace\__loadF64($l11 + 4136));
$t1117 = namespace\__loadI32($l11 + 4208);
F537::run(($l11 + 792) & 0xFFFFFFFF, $t1117, $l33);
$l75 = (namespace\__loadF64($l11 + 792));
$l76 = (namespace\__loadF64($l11 + 808));
$t1120 = namespace\__loadF64($l11 + 816);
$t1121 = namespace\__loadF64($l11 + 800);
$l4 = ($l7) ? (($l19 + $l75) + $l76) : (($l16 + $t1120) + $t1121);
if ((($l17 > $l4))) { goto B4123; }
if ((($l4 != $l4))) { goto B4123; }
$l8 = $l4;
if ((($l17 != $l4))) { goto B4122; }
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l17))[1]))))[1];
goto B4122;
B4123:
$l8 = $l17;
B4122:
if (($l7)) { goto B4144; }
$l16 = $l19;
goto B4143;
B4144:
$l65 = (namespace\__loadI64($l1 + 736));
$l9 = (namespace\__loadI32((($l15 + 148) & 0xFFFFFFFF)));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN)))) { goto B4152; }
$l70 = (namespace\__loadI32($l1 + 728));
$l9 = ($l70 + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t1130 = namespace\__loadI328U($l9 + 3098);
if (((((F673::run($l36, $t1130)) & 255) !== 7))) { goto B4143; }
if ((((namespace\__loadI328U((($l9 + 1632) & 0xFFFFFFFF))) === 0))) { goto B4143; }
if ((((namespace\__loadI328U((($l9 + 1680) & 0xFFFFFFFF))) === 0))) { goto B4143; }
$l17 = (F82::run(($l11 + 4120) & 0xFFFFFFFF, $l76, $l48, $l70, $l65)) + $l75;
if ((($l89 > $l17))) { goto B4151; }
if ((($l17 != $l17))) { goto B4151; }
$l19 = $l17;
if ((($l89 != $l17))) { goto B4150; }
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l89))[1]))))[1];
goto B4150;
B4152:
namespace\f48(269434734, 3417);
namespace\__trap();
B4151:
$l19 = $l89;
B4150:
$l4 = $l4 - $l17;
if ((($l90 > $l4))) { goto B4189; }
if ((($l4 != $l4))) { goto B4189; }
if ((($l90 == $l4))) { goto B4195; }
$l90 = $l4;
goto B4189;
B4195:
$l90 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l90))[1]))))[1];
B4189:
$l89 = $l19;
B4143:
$l4 = (namespace\__loadF64((($l15 + 96) & 0xFFFFFFFF))) + ($l103 + $l16);
$l16 = (namespace\__loadF64((($l15 + 104) & 0xFFFFFFFF)));
if (((((int)(($l18 > (0.0)))) === 0))) { goto B4209; }
namespace\__storeF64((($l15 + 136) & 0xFFFFFFFF), $l18);
B4209:
$l103 = $l16 + $l4;
$l15 = (namespace\f249(($l11 + 4888) & 0xFFFFFFFF, 120, 538869469));
namespace\__copy($__bloodpdfEngineM, ($l15 + 8) & 0xFFFFFFFF, ($l11 + 4120) & 0xFFFFFFFF, 112);
namespace\__storeI328($l15, 1);
$t1148 = namespace\__loadI64($l11 + 4896);
namespace\__storeI64($l11 + 4896, (\is_int($v64 = $t1148 + 1) ? $v64 : namespace\__add64($t1148, 1)));
$l71 = (\is_int($v64 = $l71 + 1) ? $v64 : namespace\__add64($l71, 1));
$l6 = ($l6 + 168) & 0xFFFFFFFF;
$l17 = $l8;
continue 1;
}
break;
}
B973:
$l73 = (\is_int($v64 = $l73 + -1) ? $v64 : namespace\__add64($l73, -1));
$l55 = ($l55 + 168) & 0xFFFFFFFF;
continue 1;
}
B354:
namespace\f48(269434734, 1458);
namespace\__trap();
B353:
namespace\f48(269434734, 460);
namespace\__trap();
B352:
namespace\f48(269434734, 447);
namespace\__trap();
B351:
namespace\f45(269434734, 407);
namespace\__trap();
B350:
namespace\f48(269434734, 318);
namespace\__trap();
B349:
if (($l99)) { goto B348; }
$l96 = 1;
if (((F956::run(($l11 + 5504) & 0xFFFFFFFF)) & 1)) { goto B348; }
if (((namespace\__loadI328U($l11 + 7016)) & 255)) { goto B348; }
if (((namespace\__loadI328U($l11 + 5840)) & 255)) { goto B348; }
$l96 = (int)(((namespace\__loadI328U($l11 + 8636)) === 2));
B348:
$l101 = 1;
if (($l50)) { goto B4265; }
$l99 = $l72 & 255;
if ((($l99 === 2))) { goto B4269; }
if ((($l99 !== 3))) { goto B4265; }
if ((((namespace\__loadF64($l11 + 7560)) == (0.0)))) { goto B4265; }
if (((((namespace\__loadI328U($l11 + 8636)) & 255) === 2))) { goto B4268; }
goto B4265;
B4269:
if ((((namespace\__loadI328U($l11 + 8636)) !== 2))) { goto B4265; }
B4268:
if (((((int)(((namespace\__loadF64($l11 + 8456)) <= (0.001)))) === 0))) { goto B4265; }
$l101 = 0;
B4265:
$l99 = (int)((($l72 & 255) === 9));
if (($l99)) { goto B4299; }
if (($l98 | $l96)) { goto B4299; }
if (((($l73 | $l71) !== 0))) { goto B4298; }
B4299:
if ((($l33 === 0))) { goto B4297; }
if (($l98)) { goto B4296; }
if (($l99)) { goto B4295; }
if (((((int)(((namespace\__loadF64($l11 + 8456)) <= (0.001)))) === 0))) { goto B4294; }
if ((($l93 === 0))) { goto B4321; }
if (((($l96 & ((int)((($l94 & 9223372036854775807) === 0)))) === 0))) { goto B4324; }
if (((((int)(($l97 === 0))) === 0))) { goto B4320; }
goto B4318;
B4324:
namespace\f888(($l11 + 5504) & 0xFFFFFFFF);
$l72 = 0;
goto B4293;
B4321:
if ((($l97 === 0))) { goto B4319; }
B4320:
namespace\f888(($l11 + 5504) & 0xFFFFFFFF);
$l72 = 0;
goto B4293;
B4319:
if ((($l96 === 0))) { goto B4317; }
B4318:
namespace\f888(($l11 + 5504) & 0xFFFFFFFF);
$l72 = $l101;
goto B4293;
B4317:
$t1181 = namespace\__loadI328U($l11 + 5840);
$l72 = $l101 & ((int)(($t1181 === 0)));
namespace\f888(($l11 + 5504) & 0xFFFFFFFF);
goto B4293;
B4298:
namespace\f888(($l11 + 5504) & 0xFFFFFFFF);
$l72 = 0;
$l18 = $l8;
goto B4292;
B4297:
namespace\f888(($l11 + 5504) & 0xFFFFFFFF);
$l72 = 0;
goto B4293;
B4296:
namespace\f888(($l11 + 5504) & 0xFFFFFFFF);
$l72 = 0;
goto B4293;
B4295:
namespace\f888(($l11 + 5504) & 0xFFFFFFFF);
$l72 = 0;
goto B4293;
B4294:
namespace\f888(($l11 + 5504) & 0xFFFFFFFF);
$l72 = 0;
B4293:
$l18 = $l8;
if (((($l101 & ($l72 ^ 1)) !== 1))) { goto B4292; }
$l72 = 0;
$l18 = (F1802::run($l1, $l2, $l9, $l24, $l29, ($l11 + 8952) & 0xFFFFFFFF, $l100, $l96));
B4292:
$t1184 = namespace\__loadI64($l1 + 736);
if ((!(($l69 ^ \PHP_INT_MIN) < ($t1184 ^ \PHP_INT_MIN)))) { goto B4384; }
$l70 = ((namespace\__loadI32($l1 + 728)) + $l70) & 0xFFFFFFFF;
if ((($l71 === 1))) { goto B4391; }
F1596::run(($l11 + 336) & 0xFFFFFFFF, $l70, $l18 - $l8, $l29, $l8);
$l4 = $l18;
if ((((namespace\__loadI64($l11 + 336)) !== 1))) { goto B4390; }
$l92 = (namespace\__loadI64($l11 + 344));
B4391:
$t1192 = F1254::run((namespace\__loadI328U((($l70 + 3061) & 0xFFFFFFFF))), \unpack('e', \pack('q', $l92))[1], $l80, $l81, $l82, $l83);
$l4 = $l8 + $t1192;
B4390:
$l103 = $l18;
if (($l99 | $l96)) { goto B4407; }
$l103 = $l4;
if ((($l73 !== 1))) { goto B4407; }
$t1196 = F1254::run((namespace\__loadI328U((($l70 + 3061) & 0xFFFFFFFF))), $l16, $l80, $l81, $l82, $l83);
$l103 = $l8 + $t1196;
B4407:
$l89 = $l8;
if ((($l98 === 0))) { goto B4418; }
$l89 = $l18;
if ((($l18 < $l4))) { goto B4418; }
$l89 = $l18;
if ((($l4 != $l4))) { goto B4418; }
if ((($l18 == $l4))) { goto B4427; }
$l89 = $l4;
goto B4418;
B4427:
$l89 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l18))[1]))))[1];
B4418:
$l4 = \unpack('e', \pack('q', $l95))[1];
if ((($l93 !== 1))) { goto B4438; }
$l89 = \unpack('e', \pack('q', $l94))[1];
if (((($l91 & 255) === 0))) { goto B4437; }
if ((($l8 < $l89))) { goto B4438; }
if ((($l8 != $l8))) { goto B4438; }
$l98 = (int)(($l8 != $l89));
$l89 = $l8;
if (($l98)) { goto B4438; }
$l89 = \unpack('e', \pack('q', ($l94 & (\unpack('q', \pack('e', $l8))[1]))))[1];
B4438:
if ((($l97 === 1))) { goto B4436; }
goto B4382;
B4437:
$l89 = $l8 + $l89;
if ((($l97 !== 1))) { goto B4382; }
goto B4383;
B4436:
if (((($l91 & 255) === 0))) { goto B4383; }
if ((($l8 < $l4))) { goto B4381; }
if ((($l8 != $l8))) { goto B4381; }
if ((($l8 == $l4))) { goto B4469; }
$l4 = $l8;
goto B4381;
B4469:
$l4 = \unpack('e', \pack('q', ($l95 & (\unpack('q', \pack('e', $l8))[1]))))[1];
goto B4381;
B4384:
namespace\f48(269434734, 1211);
namespace\__trap();
B4383:
$l4 = $l8 + $l4;
goto B4381;
B4382:
$l4 = 1000000000.0;
B4381:
if (((namespace\__loadI328U((($l70 + 1584) & 0xFFFFFFFF))))) { goto B4487; }
if ((($l89 < $l4))) { goto B4487; }
if ((($l4 != $l4))) { goto B4487; }
$l16 = $l4;
if ((($l89 != $l4))) { goto B4486; }
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l89))[1]))))[1];
goto B4486;
B4487:
$l16 = $l89;
B4486:
$l89 = -1.0;
if ((($l96 === 0))) { goto B4504; }
if (((((int)(($l18 > ($l4 + (-0.01))))) === 0))) { goto B4507; }
$l103 = (F1801::run($l1, $l2, $l9, $l24, $l29, ($l11 + 8952) & 0xFFFFFFFF, $l100));
goto B4504;
B4507:
$l89 = ($l72) ? (1000000000.0) : $l18;
$l68 = 1;
B4504:
$l18 = $l8;
goto B345;
B347:
F1693::run(($l11 + 5280) & 0xFFFFFFFF, $l1, $l2, $l9, 0, 1);
B346:
$l4 = $l4 + $l89;
F561::run(($l11 + 792) & 0xFFFFFFFF, ($l11 + 5504) & 0xFFFFFFFF, 0.0);
$l103 = 0.0;
$l16 = (namespace\__loadF64($l11 + 816));
if (((((int)(($l16 >= (0.0)))) === 0))) { goto B4525; }
$l103 = $l16;
if ((($l16 != (0.0)))) { goto B4525; }
$l103 = 0.0;
B4525:
$l18 = $l4 + $l90;
$l16 = (namespace\__loadF64($l11 + 800));
if (((((int)(($l16 >= (0.0)))) === 0))) { goto B4537; }
if ((($l16 != (0.0)))) { goto B4536; }
B4537:
$l16 = 0.0;
B4536:
$l4 = $l18;
$t1226 = namespace\__loadF64($l11 + 5280);
$l103 = $l103 + $l16;
$l16 = $t1226 - $l103;
if ((($l18 > $l16))) { goto B4548; }
$l4 = $l18;
if ((($l16 != $l16))) { goto B4548; }
if ((($l18 == $l16))) { goto B4557; }
$l4 = $l16;
goto B4548;
B4557:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) & (\unpack('q', \pack('e', $l18))[1]))))[1];
B4548:
$l16 = $l4;
$l103 = (namespace\__loadF64($l11 + 5288)) - $l103;
if ((($l4 > $l103))) { goto B4566; }
$l16 = $l4;
if ((($l103 != $l103))) { goto B4566; }
if ((($l4 == $l103))) { goto B4574; }
$l16 = $l103;
goto B4566;
B4574:
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l103))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
B4566:
$t1234 = namespace\__loadI32($l11 + 7480);
$t1235 = namespace\__loadI64($l11 + 7488);
$t1236 = namespace\__loadI3216U($l11 + 8540);
$t1237 = namespace\__loadI328U($l11 + 8577);
$l70 = (F1239::run($l2, $t1234, $t1235, $t1236, $t1237, 100.0));
if ((($l70 < 14))) { goto B4582; }
$t1240 = namespace\__loadI64($l2 + 32);
if ((!namespace\__ltu64(((($l70 + 4294967282) & 0xFFFFFFFF)), $t1240))) { goto B4582; }
$l16 = (($l16 <= (0.0))) ? $l16 : ((\ceil((($l16 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
B4582:
$l96 = 0;
$l108 = 0.0;
if (((((int)(((namespace\__loadF64($l11 + 8456)) > (0.001)))) === 0))) { goto B4599; }
namespace\f562(($l11 + 320) & 0xFFFFFFFF, $l63, $l29);
if ((((namespace\__loadI64($l11 + 320)) !== 1))) { goto B4605; }
$l70 = (namespace\__loadI328U($l11 + 8565));
$t1247 = namespace\__loadI64($l11 + 328);
$t1248 = F1254::run($l70, \unpack('e', \pack('q', $t1247))[1], $l80, $l81, $l82, $l83);
$l103 = (F1161::run(($l11 + 5504) & 0xFFFFFFFF, $t1248, $l29, $l80, $l81, $l82, $l83));
goto B4604;
B4605:
if ((($l51 === 0))) { goto B4599; }
$t1251 = namespace\__loadI328U($l11 + 8602);
if (((((F673::run($l36, $t1251)) & 255) > 1))) { goto B4599; }
if ((((namespace\__loadI328U($l11 + 7136)) === 0))) { goto B4599; }
$l103 = $l16;
if (((((namespace\__loadI328U($l11 + 7184)) & 255) === 0))) { goto B4598; }
$l103 = (($l26 - $l77) - $l74) - $l8;
if (((((int)(($l103 >= (0.0)))) === 0))) { goto B4631; }
if ((($l103 != (0.0)))) { goto B4630; }
B4631:
$l103 = 0.0;
B4630:
$l103 = (F1161::run(($l11 + 5504) & 0xFFFFFFFF, $l103, $l26, $l80, $l81, $l82, $l83));
$l70 = (namespace\__loadI328U($l11 + 8565));
B4604:
$l96 = 1;
$t1262 = F1074::run(($l11 + 5504) & 0xFFFFFFFF, ($l70 & 255) ? ($l8 + $l103) : $l103, ($l11 + 5472) & 0xFFFFFFFF, ($l11 + 5440) & 0xFFFFFFFF);
$l108 = $l18 + $t1262;
$l103 = $l108;
goto B4598;
B4599:
$l103 = $l16;
B4598:
if ((((namespace\__loadI328U($l11 + 7568)) === 9))) { goto B4653; }
F1705::run(($l11 + 304) & 0xFFFFFFFF, $l1, $l2, $l9, ($l11 + 5504) & 0xFFFFFFFF, $l64, $l24, $l88, $l87, $l90, $l89, $l75, $l76);
if ((((namespace\__loadI64($l11 + 304)) !== 1))) { goto B4658; }
$t1267 = namespace\__loadI64($l11 + 312);
$l103 = (F686::run($l18 + (\unpack('e', \pack('q', $t1267))[1])));
goto B4653;
B4658:
F1705::run(($l11 + 288) & 0xFFFFFFFF, $l1, $l2, $l9, ($l11 + 5504) & 0xFFFFFFFF, $l60, $l24, $l88, $l87, $l90, $l89, $l75, $l76);
if ((((namespace\__loadI64($l11 + 288)) !== 1))) { goto B4668; }
$t1271 = namespace\__loadI64($l11 + 296);
$l103 = (F686::run($l18 + (\unpack('e', \pack('q', $t1271))[1])));
goto B4653;
B4668:
$l103 = $l108;
if (($l96)) { goto B4653; }
$l70 = (F1369::run($l2, ($l11 + 5504) & 0xFFFFFFFF));
$l8 = $l16 - $l18;
if (((((int)(($l8 >= (0.0)))) === 0))) { goto B4683; }
if ((($l8 != (0.0)))) { goto B4682; }
B4683:
$l8 = 0.0;
B4682:
if ((($l70 < 14))) { goto B4692; }
$t1278 = namespace\__loadI64($l2 + 32);
if ((!namespace\__ltu64(((($l70 + 4294967282) & 0xFFFFFFFF)), $t1278))) { goto B4692; }
$l103 = $l16;
if (((((int)(($l8 > (0.0)))) === 0))) { goto B4653; }
$l103 = $l18 + ((\ceil((($l8 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
goto B4653;
B4692:
$l103 = $l16;
B4653:
F1705::run(($l11 + 272) & 0xFFFFFFFF, $l1, $l2, $l9, ($l11 + 5504) & 0xFFFFFFFF, $l59, $l24, $l88, $l87, $l90, $l89, $l75, $l76);
$l16 = (namespace\__loadF64($l11 + 280));
$l69 = (namespace\__loadI64($l11 + 272));
F1705::run(($l11 + 256) & 0xFFFFFFFF, $l1, $l2, $l9, ($l11 + 5504) & 0xFFFFFFFF, $l58, $l24, $l88, $l87, $l90, $l89, $l75, $l76);
$l70 = (int)(($l69 === 1));
$l8 = $l18 + $l16;
if ((((namespace\__loadI64($l11 + 256)) !== 1))) { goto B4715; }
$l4 = (namespace\__loadF64($l11 + 264));
if ((($l71 < 1))) { goto B4721; }
namespace\f64(($l11 + 8656) & 0xFFFFFFFF);
B4721:
$l16 = $l18 + $l4;
goto B4714;
B4715:
if (((((F956::run(($l11 + 5504) & 0xFFFFFFFF)) & 1) === 0))) { goto B4729; }
$l16 = $l18;
if ((($l71 < 1))) { goto B4714; }
namespace\f64(($l11 + 8656) & 0xFFFFFFFF);
$l16 = $l18;
goto B4714;
B4729:
$l72 = (F1292::run(($l11 + 8656) & 0xFFFFFFFF, $l72));
if ((($l71 < 1))) { goto B4742; }
namespace\f64(($l11 + 8656) & 0xFFFFFFFF);
B4742:
$l16 = $l18;
$t1292 = namespace\__loadI328U($l11 + 8566);
if (($l72 & ((int)((($t1292 & 255) !== 0))))) { goto B4714; }
F1705::run(($l11 + 240) & 0xFFFFFFFF, $l1, $l2, $l9, ($l11 + 5504) & 0xFFFFFFFF, $l60, $l24, $l88, $l87, $l90, $l89, $l75, $l76);
if ((((namespace\__loadI64($l11 + 240)) !== 1))) { goto B4753; }
$t1296 = namespace\__loadI64($l11 + 248);
$l16 = $l18 + (\unpack('e', \pack('q', $t1296))[1]);
if ((($l4 < $l16))) { goto B4752; }
if ((($l16 != $l16))) { goto B4752; }
if ((($l4 != $l16))) { goto B4714; }
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) | (\unpack('q', \pack('e', $l4))[1]))))[1];
goto B4714;
B4753:
if ((($l96 === 0))) { goto B4752; }
if ((($l4 < $l108))) { goto B4752; }
if ((($l108 != $l108))) { goto B4752; }
if ((($l4 == $l108))) { goto B4774; }
$l16 = $l108;
goto B4714;
B4774:
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l108))[1]) | (\unpack('q', \pack('e', $l4))[1]))))[1];
goto B4714;
B4752:
$l16 = $l4;
B4714:
$l4 = ($l70) ? $l8 : (1000000000.0);
if (((((int)(((namespace\__loadF64($l11 + 8456)) > (0.001)))) === 0))) { goto B4786; }
if (((namespace\__loadI328U($l11 + 6992)) & 255)) { goto B4786; }
if (((namespace\__loadI328U($l11 + 7016)) & 255)) { goto B4786; }
F1073::run(($l11 + 5248) & 0xFFFFFFFF, ($l11 + 5504) & 0xFFFFFFFF, $l24, $l29, ($l11 + 5472) & 0xFFFFFFFF, ($l11 + 5440) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l11 + 5264)) !== 1))) { goto B4797; }
$t1312 = namespace\__loadF64($l11 + 5272);
$l8 = $l18 + $t1312;
if ((($l4 < $l8))) { goto B4797; }
if ((($l8 != $l8))) { goto B4797; }
if ((($l4 == $l8))) { goto B4807; }
$l4 = $l8;
goto B4797;
B4807:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) | (\unpack('q', \pack('e', $l4))[1]))))[1];
B4797:
if (((((namespace\__loadI328U($l11 + 5248)) & 255) !== 1))) { goto B4786; }
$t1318 = namespace\__loadF64($l11 + 5256);
$l8 = $l18 + $t1318;
if ((($l16 > $l8))) { goto B4786; }
if ((($l8 != $l8))) { goto B4786; }
if ((($l16 == $l8))) { goto B4824; }
$l16 = $l8;
goto B4786;
B4824:
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
B4786:
$l70 = (namespace\__loadI328U($l11 + 7040));
namespace\f888(($l11 + 5504) & 0xFFFFFFFF);
$l72 = 0;
$l89 = -1.0;
if (($l70)) { goto B345; }
if ((($l16 < $l4))) { goto B345; }
if ((($l4 != $l4))) { goto B345; }
if ((($l16 == $l4))) { goto B4843; }
$l16 = $l4;
goto B345;
B4843:
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l16))[1]))))[1];
B345:
$l75 = ($l7) ? $l75 : $l74;
$l76 = ($l7) ? $l76 : $l77;
$l8 = $l103 - $l18;
if (((((int)(($l8 >= (0.0)))) === 0))) { goto B4854; }
if ((($l8 != (0.0)))) { goto B4853; }
B4854:
$l8 = 0.0;
B4853:
$l75 = ($l78) ? $l75 : (0.0);
$l76 = ($l79) ? $l76 : (0.0);
$l70 = (int)(($l78 === 0));
$l78 = (int)(($l79 === 0));
$l18 = $l16;
if ((($l16 > $l4))) { goto B4868; }
$l18 = $l16;
if ((($l4 != $l4))) { goto B4868; }
$l18 = $l4;
if ((($l16 != $l4))) { goto B4868; }
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
B4868:
$l18 = (namespace\f290($l103, $l16, $l18));
$l69 = (namespace\__loadI64($l11 + 8872));
namespace\__storeI64($l57, 0);
namespace\__storeI64($l57 + 8, 0);
namespace\__storeI32($l57 + 16, 0);
namespace\__storeI64($l55, 0);
namespace\__storeI64($l55 + 8, 0);
namespace\__storeI32($l55 + 16, 0);
namespace\__storeI32($l11 + 936, $l9);
namespace\__storeI3216($l11 + 948, 0);
namespace\__storeI32($l11 + 792, 1098293);
namespace\__storeI32($l11 + 816, 1098293);
namespace\__storeI32($l11 + 944, $l86);
namespace\__storeI32($l11 + 940, $l6);
namespace\__storeI328($l11 + 951, $l70);
namespace\__storeI328($l11 + 950, $l78);
namespace\__storeF64($l11 + 896, $l75);
namespace\__storeF64($l11 + 888, $l76);
namespace\__storeF64($l11 + 880, $l4);
namespace\__storeF64($l11 + 872, $l16);
namespace\__storeF64($l11 + 864, $l18);
namespace\__storeF64($l11 + 856, $l8);
namespace\__storeF64($l11 + 848, $l103);
namespace\__storeI64($l11 + 840, $l69);
namespace\__storeI328($l11 + 953, $l72);
namespace\__storeI328($l11 + 952, 0);
namespace\__storeF64($l11 + 912, $l84);
namespace\__storeF64($l11 + 904, $l85);
namespace\__storeF64($l11 + 920, $l89);
namespace\__storeI64($l11 + 928, 0);
F1805::run(($l11 + 8928) & 0xFFFFFFFF, ($l11 + 792) & 0xFFFFFFFF);
$l69 = (\is_int($v64 = $l69 + 1) ? $v64 : namespace\__add64($l69, 1));
if ((($l69 === 0))) { goto B4912; }
namespace\__storeI64($l11 + 8872, $l69);
goto B344;
B4912:
namespace\f45(269434734, 1390);
namespace\__trap();
B344:
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 1;
}
}
}
