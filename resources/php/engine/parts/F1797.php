<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1797 {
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
$l25 = 0.0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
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
$l74 = 0.0;
$l75 = 0.0;
$l76 = 0;
$l77 = 0;
$l78 = 0.0;
$l79 = 0.0;
$l80 = 0;
$l81 = 0.0;
$l82 = 0.0;
$l83 = 0.0;
$l84 = 0.0;
$l85 = 0.0;
$l86 = 0.0;
$l87 = 0;
$l88 = 0.0;
$l89 = 0.0;
$l90 = 0.0;
$l91 = 0.0;
$l92 = 0;
$l93 = 0;
$l94 = 0;
$l95 = 0;
$l96 = 0;
$l97 = 0;
$l98 = 0;
$l99 = 0.0;
$l100 = 0;
$l101 = 0;
$l102 = 0;
$l103 = 0;
$l104 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 11952) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
namespace\__zero24($l11 + 4672);
namespace\__storeI64($l11 + 4664, 0);
$l12 = 0;
$t0 = namespace\__loadI64($l1 + 2432);
$l13 = $l3;
if ((!(($l13 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B103; }
$l12 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B103:
$t4 = namespace\__loadI64($l1 + 736);
$l14 = $l12;
if ((!(($l14 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B114; }
$l15 = ((namespace\__loadI32($l1 + 728)) + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F143::run(($l11 + 11920) & 0xFFFFFFFF, $l15, $l4);
F144::run(($l11 + 11888) & 0xFFFFFFFF, $l15);
F551::run(($l11 + 11856) & 0xFFFFFFFF, $l15, $l4);
$l16 = (namespace\__loadF64($l11 + 11904));
$l17 = (namespace\__loadF64($l11 + 11888));
$l18 = (namespace\__loadF64($l11 + 11936));
$l19 = (namespace\__loadF64($l11 + 11920));
$l20 = ($l1 + 2496) & 0xFFFFFFFF;
F938::run(($l11 + 560) & 0xFFFFFFFF, $l20, $l3, $l6);
namespace\__storeI64($l11 + 11848, (namespace\__loadI64($l11 + 576)));
namespace\__storeI64($l11 + 11840, (namespace\__loadI64($l11 + 568)));
namespace\__storeI64($l11 + 11832, (namespace\__loadI64($l11 + 560)));
F1484::run(($l11 + 544) & 0xFFFFFFFF, $l1, $l2, $l3, $l15, ($l11 + 11920) & 0xFFFFFFFF, ($l11 + 11888) & 0xFFFFFFFF, $l4, $l5, $l7, $l8, ($l11 + 11856) & 0xFFFFFFFF);
$l21 = $l16 + ($l17 + ($l19 + $l18));
$l22 = 1;
$l23 = (namespace\__loadF64($l11 + 552));
$l24 = (namespace\__loadF64($l11 + 544));
if (((($l9 & 255) !== 1))) { goto B148; }
$l25 = 0.0;
$l26 = 0;
$l27 = $l10 - $l21;
if (((((int)(($l27 >= (0.0)))) === 0))) { goto B113; }
$l25 = 0.0;
$l22 = 1;
if ((($l27 == (0.0)))) { goto B113; }
goto B147;
B148:
namespace\f552(($l11 + 528) & 0xFFFFFFFF, ($l15 + 1472) & 0xFFFFFFFF, $l5);
if ((((namespace\__loadI64($l11 + 528)) !== 1))) { goto B163; }
$l22 = 1;
$l26 = 0;
$t21 = namespace\__loadI328U((($l15 + 3037) & 0xFFFFFFFF));
$t22 = namespace\__loadI64($l11 + 536);
$t23 = F1191::run($t21, \unpack('e', \pack('q', $t22))[1], $l19, $l18, $l17, $l16);
$l27 = (F1124::run($l15, $t23, $l5, $l19, $l18, $l17, $l16));
goto B147;
B163:
$t25 = namespace\__loadF64($l11 + 11928);
$t26 = namespace\__loadF64($l11 + 11944);
$t27 = namespace\__loadF64($l11 + 11896);
$t28 = namespace\__loadF64($l11 + 11912);
F1485::run(($l11 + 512) & 0xFFFFFFFF, $l15, $l24, $t25, $t26, $t27, $t28);
if ((((namespace\__loadI64($l11 + 512)) === 1))) { goto B181; }
$l25 = 0.0;
$l22 = 0;
$l26 = 1;
$l27 = -1.0;
goto B112;
B181:
$l22 = 1;
$l26 = 0;
$t31 = namespace\__loadI328U((($l15 + 3037) & 0xFFFFFFFF));
$t32 = namespace\__loadI64($l11 + 520);
$t33 = F1191::run($t31, \unpack('e', \pack('q', $t32))[1], $l19, $l18, $l17, $l16);
$l27 = (F1124::run($l15, $t33, $l5, $l19, $l18, $l17, $l16));
B147:
$l25 = $l27;
goto B112;
B114:
namespace\f48(269434734, 6);
namespace\__trap();
B113:
$l27 = 0.0;
B112:
$l9 = (namespace\__loadI328U($l15 + 3070));
if (($l9)) { goto B210; }
$l28 = (namespace\__loadI328U($l15 + 3104));
goto B209;
B210:
$l28 = (namespace\__loadI328U($l15 + 3104));
if ((($l9 !== 1))) { goto B208; }
B209:
$l29 = $l28 ^ ((int)(($l9 !== 0)));
$l6 = 1;
goto B207;
B208:
$l29 = (int)(($l9 === 3));
$l6 = 0;
B207:
$t40 = namespace\__loadF64($l15 + 2880);
$t41 = namespace\__loadF64($l15 + 2896);
$l4 = $t40 + ($l24 * (namespace\__fdiv($t41, (100.0))));
if ((($l22 === 0))) { goto B235; }
$t43 = namespace\__loadF64($l15 + 2872);
$t44 = namespace\__loadF64($l15 + 2888);
$l16 = $t43 + ($l25 * (namespace\__fdiv($t44, (100.0))));
goto B234;
B235:
$l16 = (namespace\__loadF64($l15 + 2872));
B234:
$l30 = 0;
$l31 = (F662::run(($l6) ? $l4 : $l16));
$l32 = (F662::run(($l6) ? $l16 : $l4));
if ((($l26 === 0))) { goto B252; }
if (((namespace\__loadI328U($l15 + 336)))) { goto B252; }
namespace\f552(($l11 + 496) & 0xFFFFFFFF, ($l15 + 1568) & 0xFFFFFFFF, $l5);
$l33 = (int)(((namespace\__loadI64($l11 + 496)) !== 0));
if (($l6 | $l33)) { goto B251; }
namespace\f552(($l11 + 480) & 0xFFFFFFFF, ($l15 + 1544) & 0xFFFFFFFF, $l5);
$l30 = (int)(((namespace\__loadI64($l11 + 480)) === 0));
$l33 = 0;
goto B251;
B252:
$l33 = 1;
B251:
$l34 = (namespace\__loadI328U($l15 + 3072));
$l35 = (namespace\__loadI328U($l15 + 3090));
$l36 = (namespace\__loadI328U($l15 + 3073));
$l37 = (namespace\__loadI328U($l15 + 3071));
$l38 = (F155::run($l15));
namespace\__zero24($l11 + 11808);
namespace\__storeI64($l11 + 11784, 0);
namespace\__storeI64($l11 + 11792, 0);
namespace\__storeI64($l11 + 11800, 0);
namespace\__storeI64($l11 + 11760, 0);
namespace\__storeI64($l11 + 11768, 0);
namespace\__storeI64($l11 + 11776, 0);
namespace\__storeI64($l11 + 11752, 0);
$t59 = namespace\__loadI64($l1 + 736);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t59 ^ \PHP_INT_MIN)))) { goto B291; }
$l39 = ($l11 + 816) & 0xFFFFFFFF;
$l8 = ($l6) ? $l24 : $l25;
$l40 = ($l1 + 4224) & 0xFFFFFFFF;
$l41 = ($l1 + 4200) & 0xFFFFFFFF;
$l42 = $l6 ^ 1;
$l43 = (namespace\__loadI64($l1 + 4232));
$l44 = (namespace\__loadI64($l1 + 4208));
$t63 = namespace\__loadI32($l1 + 728);
$l45 = (($l12 * 3128) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l11 + 8624) & 0xFFFFFFFF, ($t63 + $l45) & 0xFFFFFFFF, 3128);
F136::run(($l11 + 8624) & 0xFFFFFFFF);
$l46 = (F1491::run($l1, $l3, ($l11 + 8624) & 0xFFFFFFFF, $l24, $l22, $l25));
$l47 = (F1357::run($l1, ($l11 + 8624) & 0xFFFFFFFF, $l3));
namespace\f854(($l11 + 8624) & 0xFFFFFFFF);
F1794::run($l1, $l2, $l3, 1, $l6, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF, ($l11 + 11752) & 0xFFFFFFFF, ($l11 + 11808) & 0xFFFFFFFF);
F1494::run(($l11 + 8600) & 0xFFFFFFFF, $l1, $l3);
$l17 = (($l24 < (1.0))) ? (1.0) : ((($l24 != $l24)) ? (1.0) : $l24);
$l48 = $l30 ^ 1;
$l49 = ($l1 + 2776) & 0xFFFFFFFF;
$l50 = ($l1 + 4104) & 0xFFFFFFFF;
$l51 = ((int)((($l37 & 255) === 0))) & $l22;
$l52 = \unpack('q', \pack('e', $l24))[1];
$l53 = ($l11 + 872) & 0xFFFFFFFF;
$l54 = ((($l11 + 776) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF;
$l55 = ($l11 + 844) & 0xFFFFFFFF;
$l56 = (($l11 + 776) & 0xFFFFFFFF) | 4;
$l57 = ($l11 + 6784) & 0xFFFFFFFF;
$l58 = ($l11 + 6808) & 0xFFFFFFFF;
$l59 = ($l11 + 5096) & 0xFFFFFFFF;
$l60 = ($l11 + 6736) & 0xFFFFFFFF;
$l61 = ($l11 + 6856) & 0xFFFFFFFF;
$l62 = ($l11 + 6832) & 0xFFFFFFFF;
$l63 = ($l11 + 6760) & 0xFFFFFFFF;
$l64 = ($l11 + 7312) & 0xFFFFFFFF;
$l65 = (namespace\__loadI64($l11 + 8608));
$l66 = ($l11 + 6896) & 0xFFFFFFFF;
$l67 = ($l11 + 6968) & 0xFFFFFFFF;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l65 === 0))) { goto B357; }
$t68 = namespace\__loadI64($l1 + 2648);
$l9 = (namespace\__loadI32((((namespace\__loadI32($l11 + 8600)) + $l15) & 0xFFFFFFFF)));
$l68 = $l9;
if (((($l68 ^ \PHP_INT_MIN) < ($t68 ^ \PHP_INT_MIN)))) { goto B356; }
namespace\f48(269434734, 280);
namespace\__trap();
B357:
if ((((namespace\__loadI64($l11 + 8616)) === 0))) { goto B370; }
namespace\f85((namespace\__loadI6432U($l11 + 8600)));
B370:
$l54 = 0;
F1794::run($l1, $l2, $l3, 0, $l6, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF, ($l11 + 11752) & 0xFFFFFFFF, ($l11 + 11808) & 0xFFFFFFFF);
$l69 = (namespace\__loadI32($l11 + 11808));
$l70 = (namespace\__loadI64($l11 + 11816));
if ((($l30 === 0))) { goto B354; }
$l4 = (((1 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN))) ? ($l31 * (namespace\__u64tof(((\is_int($v64 = $l70 + -1) ? $v64 : namespace\__add64($l70, -1)))))) : (0.0);
$l15 = ($l69 + 104) & 0xFFFFFFFF;
$l65 = $l70;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l65 === 0))) { goto B355; }
$t79 = namespace\__loadF64((($l15 + 4294967264) & 0xFFFFFFFF));
$t80 = namespace\__loadF64((($l15 + 4294967288) & 0xFFFFFFFF));
$t81 = namespace\__loadF64($l15);
$l4 = $l4 + (($t79 + $t80) + $t81);
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l15 = ($l15 + 160) & 0xFFFFFFFF;
continue 1;
}
B356:
$l7 = ((namespace\__loadI32($l1 + 2640)) + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l69 = (namespace\__loadI328U($l7 + 26));
$t84 = ($l69 + 4294967294) & 0xFFFFFFFF;
if ($t84 === 0) { goto B402; } elseif ($t84 === 1) { goto B340; } else { goto B401; }
B402:
F517::run(($l11 + 456) & 0xFFFFFFFF, $l20, $l9);
$l68 = (namespace\__loadI64($l11 + 472));
namespace\__storeI64($l11 + 8592, $l68);
namespace\__storeI64($l11 + 8584, (namespace\__loadI64($l11 + 464)));
namespace\__storeI64($l11 + 8576, (namespace\__loadI64($l11 + 456)));
if (((((F1495::run(($l11 + 8576) & 0xFFFFFFFF)) & 1) === 0))) { goto B418; }
if ((($l68 < 1))) { goto B340; }
namespace\f64(($l11 + 8576) & 0xFFFFFFFF);
goto B340;
B418:
$t91 = namespace\__loadI64($l1 + 736);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t91 ^ \PHP_INT_MIN)))) { goto B350; }
$l7 = ((namespace\__loadI32($l1 + 728)) + $l45) & 0xFFFFFFFF;
$t94 = namespace\__loadI328U($l7 + 3055);
F1492::run(($l11 + 432) & 0xFFFFFFFF, ($l11 + 8576) & 0xFFFFFFFF, $t94);
$l68 = (namespace\__loadI64($l11 + 448));
$l71 = (namespace\__loadI64($l11 + 440));
$l69 = (namespace\__loadI32($l11 + 436));
$l72 = (namespace\__loadI32($l11 + 432));
if ((((namespace\__loadI64($l11 + 8592)) < 1))) { goto B442; }
namespace\f64(($l11 + 8576) & 0xFFFFFFFF);
B442:
namespace\__storeI64($l11 + 8568, $l68);
namespace\__storeI64($l11 + 8560, $l71);
namespace\__storeI32($l11 + 8556, $l69);
namespace\__storeI32($l11 + 8552, $l72);
if ((($l6 === 0))) { goto B453; }
F1545::run(($l11 + 776) & 0xFFFFFFFF, $l2, ($l11 + 8552) & 0xFFFFFFFF, $l7);
$l4 = (namespace\__loadF64($l11 + 784));
goto B452;
B453:
namespace\__zero24($l11 + 8528);
F1216::run(($l11 + 8528) & 0xFFFFFFFF, $l2, ($l11 + 8552) & 0xFFFFFFFF, $l7, $l12, 0, ($l11 + 11832) & 0xFFFFFFFF);
namespace\__storeI64($l11 + 8520, (namespace\__loadI64($l1 + 2928)));
namespace\__storeI64($l11 + 8512, (namespace\__loadI64($l1 + 2904)));
namespace\__storeI64($l11 + 8504, (namespace\__loadI64($l1 + 2880)));
namespace\__storeI64($l11 + 8496, (namespace\__loadI64($l1 + 2856)));
namespace\__storeI64($l11 + 8488, (namespace\__loadI64($l1 + 3008)));
namespace\__storeI64($l11 + 8480, (namespace\__loadI64($l1 + 3000)));
namespace\__storeI64($l11 + 8472, (namespace\__loadI64($l1 + 2992)));
$l68 = (namespace\__loadI64($l1 + 4112));
namespace\__storeI64($l11 + 792, (namespace\__loadI64($l11 + 8544)));
namespace\__storeI64($l11 + 784, (namespace\__loadI64($l11 + 8536)));
namespace\__storeI64($l11 + 776, (namespace\__loadI64($l11 + 8528)));
F1190::run(($l11 + 8440) & 0xFFFFFFFF, $l1, $l2, ($l11 + 776) & 0xFFFFFFFF, 0.0, 0.0, $l17, $l12);
$l4 = (namespace\__loadF64($l11 + 8464));
$t115 = namespace\__loadI32($l11 + 8440);
$t116 = namespace\__loadI64($l11 + 8448);
$t117 = namespace\__loadI64($l11 + 8456);
F2352::run($t115, $t116, $t117);
F503::run($l49, ($l11 + 8472) & 0xFFFFFFFF);
F504::run($l50, $l68);
B452:
$l16 = 0.0;
$l7 = (F1496::run($l1, $l12));
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B500; }
$l16 = $l4;
if ((($l4 != (0.0)))) { goto B500; }
$l16 = 0.0;
B500:
namespace\__storeI64($l54, 0);
namespace\__storeI64($l54 + 8, 0);
namespace\__storeI32($l54 + 16, 0);
namespace\__storeI64($l11 + 792, (namespace\__loadI64($l11 + 8568)));
namespace\__storeI64($l11 + 784, (namespace\__loadI64($l11 + 8560)));
namespace\__storeI64($l11 + 776, (namespace\__loadI64($l11 + 8552)));
namespace\__storeI32($l11 + 912, $l9);
namespace\__storeI32($l11 + 800, 1098060);
namespace\__storeI32($l11 + 916, $l7);
namespace\__storeI64($l11 + 920, 4294967296);
namespace\__storeI64($l11 + 864, 4741671816366391296);
namespace\__storeI64($l11 + 856, 0);
namespace\__storeF64($l11 + 848, $l4);
namespace\__storeF64($l11 + 840, $l16);
namespace\__storeF64($l11 + 832, $l4);
$l68 = (namespace\__loadI64($l11 + 11752));
namespace\__storeI64($l11 + 824, $l68);
namespace\__zero24($l53);
namespace\__storeI3216($l11 + 928, 0);
namespace\__storeI64($l11 + 896, 4607182418800017408);
namespace\__storeI64($l11 + 904, 0);
F1795::run(($l11 + 11808) & 0xFFFFFFFF, ($l11 + 776) & 0xFFFFFFFF);
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : namespace\__add64($l68, 1));
if ((($l68 === 0))) { goto B351; }
namespace\__storeI64($l11 + 11752, $l68);
goto B340;
B401:
$l72 = (namespace\__loadI328U($l7 + 27));
F872::run(($l11 + 408) & 0xFFFFFFFF, $l20, $l9);
$l71 = (namespace\__loadI64($l11 + 424));
namespace\__storeI64($l11 + 8432, $l71);
namespace\__storeI64($l11 + 8424, (namespace\__loadI64($l11 + 416)));
namespace\__storeI64($l11 + 8416, (namespace\__loadI64($l11 + 408)));
if ((($l69 !== 1))) { goto B553; }
if (((((F1356::run(($l11 + 8416) & 0xFFFFFFFF)) & 1) === 0))) { goto B552; }
B553:
if ((($l71 < 1))) { goto B340; }
namespace\f64(($l11 + 8416) & 0xFFFFFFFF);
goto B340;
B552:
$l7 = 0;
$t134 = namespace\__loadI64($l1 + 2432);
if ((!(($l68 ^ \PHP_INT_MIN) < ($t134 ^ \PHP_INT_MIN)))) { goto B566; }
$l7 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B566:
$l69 = (F1004::run($l1, $l7, $l24, $l27, $l42));
if ((($l69 === $l7))) { goto B574; }
$l73 = (namespace\__loadI64($l1 + 2432));
if ((!(($l68 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B352; }
$l7 = (namespace\__loadI32($l1 + 2424));
if ((((namespace\__loadI64($l1 + 2440)) !== 0))) { goto B585; }
namespace\__store24($l11 + 776, 0, $l73, $l7);
F569::run(($l11 + 776) & 0xFFFFFFFF, $l73, $l73, 538869469);
$l7 = (namespace\__loadI32($l11 + 776));
$l68 = (namespace\__loadI64($l11 + 784));
namespace\__store24($l1 + 2424, (namespace\__loadI64($l11 + 792)), $l68, $l7);
B585:
namespace\__storeI32((($l7 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l69);
$l7 = $l69;
B574:
$t148 = namespace\__loadI64($l1 + 736);
$l68 = $l7;
if ((!(($l68 ^ \PHP_INT_MIN) < ($t148 ^ \PHP_INT_MIN)))) { goto B353; }
$t150 = namespace\__loadI32($l1 + 728);
$l69 = (($l7 * 3128) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l11 + 776) & 0xFFFFFFFF, ($t150 + $l69) & 0xFFFFFFFF, 3128);
F136::run(($l11 + 776) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l11 + 5288) & 0xFFFFFFFF, ($l11 + 776) & 0xFFFFFFFF, 3128);
if ((((namespace\__loadI328U($l11 + 8323)) !== 20))) { goto B616; }
namespace\f854(($l11 + 5288) & 0xFFFFFFFF);
if ((($l71 < 1))) { goto B340; }
namespace\f64(($l11 + 8416) & 0xFFFFFFFF);
goto B340;
B616:
$t155 = ((namespace\__loadI328U($l11 + 8324)) + 4294967294) & 0xFFFFFFFF;
if ($t155 === 0) { goto B627; } elseif ($t155 === 1) { goto B628; } else { goto B626; }
B628:
namespace\f854(($l11 + 5288) & 0xFFFFFFFF);
if ((($l71 < 1))) { goto B634; }
namespace\f64(($l11 + 8416) & 0xFFFFFFFF);
B634:
$l68 = (namespace\__loadI64($l1 + 4232));
namespace\__storeI64($l39 + 16, (namespace\__loadI64($l11 + 11848)));
namespace\__storeI64($l39, (namespace\__loadI64($l11 + 11832)));
namespace\__storeI64($l39 + 8, (namespace\__loadI64($l11 + 11840)));
namespace\__storeI328($l11 + 776, 0);
$l71 = (namespace\__loadI64($l11 + 832));
if ((($l71 > 0))) { goto B649; }
if ((($l71 !== -5764607523034234880))) { goto B648; }
B649:
namespace\f73($l39);
B648:
namespace\__storeI32($l11 + 896, $l9);
namespace\__storeI3216($l11 + 908, 0);
namespace\__storeI32($l11 + 840, 1098060);
namespace\__storeI64($l11 + 900, 0);
namespace\__fill($__bloodpdfEngineM, $l55, 0, 52);
F530::run($l40, ($l11 + 776) & 0xFFFFFFFF);
$l7 = (namespace\f74(($l11 + 11760) & 0xFFFFFFFF, 16, 538869469));
namespace\__storeI32($l7 + 8, $l9);
namespace\__storeI64($l7, $l68);
goto B340;
B627:
namespace\f854(($l11 + 5288) & 0xFFFFFFFF);
if ((($l71 < 1))) { goto B672; }
namespace\f64(($l11 + 8416) & 0xFFFFFFFF);
B672:
$l68 = (namespace\__loadI64($l1 + 4208));
namespace\__storeI64($l39 + 16, (namespace\__loadI64($l11 + 11848)));
namespace\__storeI64($l39, (namespace\__loadI64($l11 + 11832)));
namespace\__storeI64($l39 + 8, (namespace\__loadI64($l11 + 11840)));
namespace\__storeI328($l11 + 776, 0);
$l71 = (namespace\__loadI64($l11 + 832));
if ((($l71 > 0))) { goto B687; }
if ((($l71 !== -5764607523034234880))) { goto B686; }
B687:
namespace\f73($l39);
B686:
namespace\__storeI32($l11 + 896, $l9);
namespace\__storeI3216($l11 + 908, 0);
namespace\__storeI32($l11 + 840, 1098060);
namespace\__storeI64($l11 + 900, 0);
namespace\__fill($__bloodpdfEngineM, $l55, 0, 52);
F530::run($l41, ($l11 + 776) & 0xFFFFFFFF);
$l7 = (namespace\f74(($l11 + 11784) & 0xFFFFFFFF, 16, 538869469));
namespace\__storeI32($l7 + 8, $l9);
namespace\__storeI64($l7, $l68);
goto B340;
B626:
F143::run(($l11 + 5256) & 0xFFFFFFFF, ($l11 + 5288) & 0xFFFFFFFF, $l24);
F144::run(($l11 + 5224) & 0xFFFFFFFF, ($l11 + 5288) & 0xFFFFFFFF);
F551::run(($l11 + 776) & 0xFFFFFFFF, ($l11 + 5288) & 0xFFFFFFFF, $l24);
$l74 = (namespace\__loadF64($l11 + 792));
$l75 = (namespace\__loadF64($l11 + 784));
$l76 = $l6 & 1;
$l77 = (namespace\__loadI328U((((($l11 + 5288) & 0xFFFFFFFF) + (($l76) ? 1632 : 1656)) & 0xFFFFFFFF)));
$l78 = (namespace\__loadF64($l11 + 776));
$l79 = (namespace\__loadF64($l11 + 800));
$l80 = (namespace\__loadI328U((($l76) ? $l67 : $l66)));
$l81 = (namespace\__loadF64($l11 + 5256));
$l82 = (namespace\__loadF64($l11 + 5272));
$l83 = (namespace\__loadF64($l11 + 5224));
$l84 = (namespace\__loadF64($l11 + 5240));
$l10 = (($l81 + $l82) + $l83) + $l84;
$l85 = (namespace\__loadF64($l11 + 8152));
$l86 = (namespace\__loadF64($l11 + 8144));
$l87 = (namespace\__loadI32($l11 + 8280));
if ((($l6 === 0))) { goto B747; }
$l88 = (namespace\__loadF64($l11 + 5280));
$l89 = (namespace\__loadF64($l11 + 5264));
$l4 = $l88 + $l89;
$l90 = (namespace\__loadF64($l11 + 5248));
$l91 = (namespace\__loadF64($l11 + 5232));
if (((F528::run($l20, $l9, 1234088)) & 1)) { goto B746; }
if (((((F1229::run(($l11 + 8416) & 0xFFFFFFFF, $l72)) & 1) === 0))) { goto B345; }
if (((((namespace\__loadI328U($l11 + 6752)) & 255) === 0))) { goto B745; }
goto B345;
B747:
if ((($l71 < 1))) { goto B770; }
namespace\f64(($l11 + 8416) & 0xFFFFFFFF);
B770:
$l92 = (namespace\__loadI328U($l11 + 8325));
namespace\f552(($l11 + 392) & 0xFFFFFFFF, $l64, $l27);
$l4 = (namespace\__loadF64($l11 + 400));
$l93 = (namespace\__loadI64($l11 + 392));
$l94 = (namespace\__loadI328U($l11 + 7328));
namespace\f552(($l11 + 376) & 0xFFFFFFFF, $l63, $l27);
$l95 = (namespace\__loadI64($l11 + 384));
$l71 = (namespace\__loadI64($l11 + 376));
namespace\f552(($l11 + 360) & 0xFFFFFFFF, $l62, $l27);
$l73 = (namespace\__loadI64($l11 + 360));
$l96 = (namespace\__loadI64($l11 + 368));
namespace\f552(($l11 + 344) & 0xFFFFFFFF, $l61, $l27);
$l97 = (namespace\__loadI64($l11 + 352));
$l70 = (namespace\__loadI64($l11 + 344));
if (((namespace\__loadI328U($l11 + 6848)))) { goto B744; }
if (((F922::run(($l11 + 5288) & 0xFFFFFFFF)) & 1)) { goto B744; }
if ((($l93 === 0))) { goto B743; }
$l98 = 1;
goto B348;
B746:
if (((namespace\__loadI328U($l11 + 6752)))) { goto B345; }
B745:
$l68 = (namespace\__loadI64($l1 + 4112));
if (((((F528::run($l20, $l9, 1234088)) & 1) === 0))) { goto B817; }
F1231::run(($l11 + 5120) & 0xFFFFFFFF, $l1, $l2, $l9, $l24, $l27, 1245680, 0, 0.0);
goto B816;
B817:
F1230::run(($l11 + 5120) & 0xFFFFFFFF, $l1, $l2, $l9, $l24, $l27, 1245680, 0, 0.0);
B816:
F504::run($l50, $l68);
$l16 = 0.0;
$l18 = 0.0;
if (((((int)(($l79 >= (0.0)))) === 0))) { goto B829; }
$l18 = $l79;
if ((($l79 != (0.0)))) { goto B829; }
$l18 = 0.0;
B829:
$l19 = (namespace\__loadF64($l11 + 5136));
$t222 = namespace\__loadI32($l11 + 5152);
$t223 = namespace\__loadI64($l11 + 5160);
$t224 = namespace\__loadI64($l11 + 5168);
namespace\f456($t222, $t223, $t224);
$l18 = $l18 + $l19;
if (((((int)(($l75 >= (0.0)))) === 0))) { goto B844; }
$l16 = $l75;
if ((($l75 != (0.0)))) { goto B844; }
$l16 = 0.0;
B844:
namespace\__storeI64($l59, 0);
namespace\__storeI64($l59 + 8, 0);
namespace\__storeI328($l59 + 16, 0);
$l16 = $l18 + $l16;
namespace\__storeF64($l11 + 5088, $l16);
namespace\__storeF64($l11 + 5080, $l16);
goto B344;
B744:
if (((($l94 & 255) !== 9))) { goto B742; }
$l98 = 0;
goto B348;
B743:
$l98 = $l33 & ((int)(($l85 > (0.0))));
if (((($l94 & 255) === 9))) { goto B740; }
if (($l98)) { goto B740; }
if ((($l71 === 0))) { goto B741; }
goto B349;
B742:
if (((((int)((($l93 | $l71) === 0))) === 0))) { goto B349; }
B741:
$l98 = 0;
B740:
if (($l98 | $l48)) { goto B348; }
if (((($l94 & 255) === 9))) { goto B348; }
$l98 = 0;
if ((($l73 !== 0))) { goto B348; }
if ((($l70 !== 0))) { goto B348; }
if (((namespace\__loadI328U($l11 + 5624)) & 255)) { goto B348; }
$l18 = (namespace\__loadF64($l11 + 8216));
namespace\f854(($l11 + 5288) & 0xFFFFFFFF);
$l72 = 1;
$l98 = 0;
$l16 = $l10;
if ((($l18 <= (0.001)))) { goto B346; }
goto B347;
B355:
if (((((int)(($l4 < (0.0)))) === 0))) { goto B354; }
$l15 = ($l69 + 153) & 0xFFFFFFFF;
$l65 = $l70;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l65 === 0))) { goto B354; }
if ((((namespace\__loadI328U($l15)) !== 1))) { goto B909; }
$l9 = ($l15 + 4294967199) & 0xFFFFFFFF;
$l16 = (namespace\__loadF64($l9));
$t245 = namespace\__loadI32((($l15 + 4294967279) & 0xFFFFFFFF));
$l4 = (F2112::run($l1, $l2, $t245, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF));
namespace\__storeF64($l9, $l4);
$l17 = $l4 - $l16;
if (((((int)(($l17 >= (0.0)))) === 0))) { goto B921; }
if ((($l17 != (0.0)))) { goto B920; }
B921:
$l17 = 0.0;
B920:
namespace\__storeF64((($l15 + 4294967207) & 0xFFFFFFFF), $l17);
if ((($l16 > $l4))) { goto B931; }
if ((($l4 != $l4))) { goto B931; }
if ((($l16 == $l4))) { goto B936; }
$l16 = $l4;
goto B931;
B936:
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
B931:
namespace\__storeF64((($l15 + 4294967215) & 0xFFFFFFFF), $l16);
B909:
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l15 = ($l15 + 160) & 0xFFFFFFFF;
continue 1;
}
B354:
$l73 = (((1 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN))) ? $l70 : 1;
$l71 = -1;
$l68 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l68 === $l73))) { goto B957; }
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : namespace\__add64($l68, 1));
$l65 = $l71;
$l9 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l65 === 0))) { goto B956; }
$l15 = ($l69 + $l9) & 0xFFFFFFFF;
$t254 = namespace\__loadI32((($l15 + 144) & 0xFFFFFFFF));
$t255 = namespace\__loadI32((($l15 + 304) & 0xFFFFFFFF));
if (((($t254 >= 0x80000000 ? $t254 - 0x100000000 : $t254) <= ($t255 >= 0x80000000 ? $t255 - 0x100000000 : $t255)))) { goto B956; }
$l7 = ($l15 + 160) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l11 + 4888) & 0xFFFFFFFF, $l7, 160);
F2360::run(($l11 + 4888) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l11 + 616) & 0xFFFFFFFF, $l15, 160);
F2360::run(($l11 + 616) & 0xFFFFFFFF);
F2361::run($l7);
namespace\__copy($__bloodpdfEngineM, $l7, ($l11 + 616) & 0xFFFFFFFF, 160);
F2361::run($l15);
namespace\__copy($__bloodpdfEngineM, $l15, ($l11 + 4888) & 0xFFFFFFFF, 160);
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
$l9 = ($l9 + 4294967136) & 0xFFFFFFFF;
continue 1;
}
B957:
if ((($l6 === 0))) { goto B990; }
$l99 = $l25;
$l25 = $l24;
goto B989;
B990:
if (($l26)) { goto B997; }
$l99 = $l25;
goto B989;
B997:
$l4 = (((1 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN))) ? ($l31 * (namespace\__u64tof(((\is_int($v64 = $l70 + -1) ? $v64 : namespace\__add64($l70, -1)))))) : (0.0);
$l15 = ($l69 + 104) & 0xFFFFFFFF;
$l65 = $l70;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l65 === 0))) { goto B1006; }
$t260 = namespace\__loadF64((($l15 + 4294967264) & 0xFFFFFFFF));
$t261 = namespace\__loadF64((($l15 + 4294967288) & 0xFFFFFFFF));
$t262 = namespace\__loadF64($l15);
$l4 = $l4 + (($t260 + $t261) + $t262);
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l15 = ($l15 + 160) & 0xFFFFFFFF;
continue 1;
}
B1006:
$t263 = namespace\__loadI64($l1 + 736);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t263 ^ \PHP_INT_MIN)))) { goto B988; }
$l15 = ((namespace\__loadI32($l1 + 728)) + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1524::run(($l11 + 216) & 0xFFFFFFFF, $l15, $l4, $l5, $l21);
$l16 = (namespace\__loadF64($l11 + 11904));
$l17 = (namespace\__loadF64($l11 + 11888));
$l18 = (namespace\__loadF64($l11 + 11936));
$l19 = (namespace\__loadF64($l11 + 11920));
$l10 = $l4;
$l65 = (namespace\__loadI64($l11 + 216));
if ((($l65 !== 1))) { goto B1035; }
$t272 = namespace\__loadI328U((($l15 + 3037) & 0xFFFFFFFF));
$t273 = namespace\__loadI64($l11 + 224);
$l10 = (F1191::run($t272, \unpack('e', \pack('q', $t273))[1], $l19, $l18, $l17, $l16));
B1035:
$l99 = (F1124::run($l15, $l10, $l5, $l19, $l18, $l17, $l16));
if ((($l65 !== 0))) { goto B1047; }
if ((($l99 != $l4))) { goto B1047; }
$l99 = $l25;
$l25 = $l8;
goto B989;
B1047:
$l27 = (($l65 === 0)) ? $l27 : $l99;
$l22 = 1;
$l25 = $l99;
B989:
namespace\__zero24($l11 + 4864);
if ((($l70 === 0))) { goto B986; }
if (((($l37 & 255) === 0))) { goto B1065; }
if (((($l22 | $l6) === 0))) { goto B1065; }
$l7 = ($l69 + 104) & 0xFFFFFFFF;
$l17 = $l25 + (0.01);
$l68 = 0;
$l4 = 0.0;
$l71 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l73 = ((($l70 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN))) ? $l68 : $l70;
$l15 = ($l7 + (namespace\__mul32((($l68 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l65 = $l68;
if ((($l70 === $l65))) { goto B1083; }
if ((($l73 === $l65))) { goto B1082; }
$l68 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
$t283 = namespace\__loadF64((($l15 + 4294967264) & 0xFFFFFFFF));
$t284 = namespace\__loadF64((($l15 + 4294967288) & 0xFFFFFFFF));
$t285 = namespace\__loadF64($l15);
$l16 = ($t283 + $t284) + $t285;
$l9 = (int)((($l71 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN)));
if ((($l9 === 0))) { goto B1081; }
if (((((int)(((($l31 + $l4) + $l16) > $l17))) === 0))) { goto B1081; }
namespace\__storeI64($l11 + 4032, $l65);
namespace\__storeI64($l11 + 4024, $l71);
F1022::run(($l11 + 4864) & 0xFFFFFFFF, ($l11 + 4024) & 0xFFFFFFFF);
$l4 = $l16;
$l71 = $l65;
continue 2;
B1083:
if ((!(($l71 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B986; }
namespace\__storeI64($l11 + 4008, $l71);
$l15 = ($l11 + 4008) & 0xFFFFFFFF;
goto B987;
B1082:
namespace\f48(269434734, 1589);
namespace\__trap();
B1081:
$l15 = ($l15 + 160) & 0xFFFFFFFF;
$l4 = ($l4 + (($l9) ? $l31 : (0.0))) + $l16;
continue 1;
}
break;
}
B1065:
namespace\__storeI64($l11 + 4040, 0);
$l15 = ($l11 + 4040) & 0xFFFFFFFF;
goto B987;
B988:
namespace\f48(269434734, 1500);
namespace\__trap();
B987:
namespace\__storeI64($l15 + 8, $l70);
F1022::run(($l11 + 4864) & 0xFFFFFFFF, $l15);
B986:
$l15 = $l37 & 255;
$l4 = (namespace\__loadF64($l11 + 11920));
$l16 = (namespace\__loadF64($l11 + 11888));
$l17 = (namespace\__loadF64($l11 + 11944));
$l18 = (namespace\__loadF64($l11 + 11912));
$l100 = (namespace\__loadI64($l11 + 4872));
if ((($l100 !== 1))) { goto B1143; }
$l30 = ((int)(($l15 === 0))) | ((int)(($l35 < 2)));
goto B1142;
B1143:
$l30 = 0;
if (((((int)(($l100 === 0))) === 0))) { goto B1142; }
$l65 = 0;
$l58 = 1;
$l7 = 0;
goto B1141;
B1142:
$l58 = 0;
namespace\f78(($l11 + 192) & 0xFFFFFFFF, 0, 0, 0, 24, $l100, 0, 538869469);
$l7 = (namespace\__loadI32($l11 + 192));
$l65 = (namespace\__loadI64($l11 + 208));
B1141:
namespace\__storeI64($l11 + 4856, $l65);
$l65 = 0;
namespace\__storeI64($l11 + 4848, 0);
$l9 = 0;
namespace\__storeI32($l11 + 4844, 0);
namespace\__storeI32($l11 + 4840, $l7);
$l7 = 0;
$l68 = 0;
if (($l58)) { goto B1174; }
namespace\f78(($l11 + 168) & 0xFFFFFFFF, 0, 0, 0, 8, $l100, 0, 538869469);
$l7 = (namespace\__loadI32($l11 + 168));
$l68 = (namespace\__loadI64($l11 + 184));
B1174:
namespace\__store24($l11 + 4816, $l68, 0, $l7);
if (($l58)) { goto B1187; }
namespace\f78(($l11 + 144) & 0xFFFFFFFF, 0, 0, 0, 8, $l100, 0, 538869469);
$l9 = (namespace\__loadI32($l11 + 144));
$l65 = (namespace\__loadI64($l11 + 160));
B1187:
namespace\__storeI64($l11 + 4808, $l65);
$l65 = 0;
namespace\__storeI64($l11 + 4800, 0);
$l7 = 0;
namespace\__storeI32($l11 + 4796, 0);
namespace\__storeI32($l11 + 4792, $l9);
$l9 = 0;
$l68 = 0;
if (($l58)) { goto B1204; }
namespace\f78(($l11 + 120) & 0xFFFFFFFF, 0, 0, 0, 8, $l100, 0, 538869469);
$l9 = (namespace\__loadI32($l11 + 120));
$l68 = (namespace\__loadI64($l11 + 136));
B1204:
$l63 = $l28 & $l42;
$l15 = (int)(($l15 === 2));
namespace\__store24($l11 + 4768, $l68, 0, $l9);
if (($l58)) { goto B1219; }
namespace\f78(($l11 + 96) & 0xFFFFFFFF, 0, 0, 0, 8, $l100, 0, 538869469);
$l7 = (namespace\__loadI32($l11 + 96));
$l65 = (namespace\__loadI64($l11 + 112));
B1219:
$l67 = $l63 ^ $l15;
$l85 = $l16 + $l4;
$l74 = $l18 + $l17;
namespace\__store24($l11 + 4744, $l65, 0, $l7);
$l66 = $l22 & $l30;
$l57 = $l6 | $l22;
$l53 = ($l1 + 3024) & 0xFFFFFFFF;
$l26 = $l36 & 255;
$l64 = $l30 & ((int)(($l26 === 0)));
$l72 = (($l12 * 3128) & 0xFFFFFFFF);
$l101 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l101 === $l100))) { goto B1267; }
$t311 = namespace\__loadI64($l11 + 4872);
if ((!(($l101 ^ \PHP_INT_MIN) < ($t311 ^ \PHP_INT_MIN)))) { goto B1266; }
$l15 = ((namespace\__loadI32($l11 + 4864)) + (((($l101 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l65 = (namespace\__loadI64($l15 + 8));
$l71 = (namespace\__loadI64($l15));
$l96 = (\is_int($v64 = $l65 - $l71) ? $v64 : namespace\__sub64($l65, $l71));
if (((($l65 ^ \PHP_INT_MIN) < ($l96 ^ \PHP_INT_MIN)))) { goto B1265; }
$l101 = (\is_int($v64 = $l101 + 1) ? $v64 : namespace\__add64($l101, 1));
$l68 = ((($l65 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN))) ? $l71 : $l65;
$l65 = $l68;
$l97 = (namespace\__loadI64($l11 + 11816));
$l73 = ((($l97 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN))) ? $l71 : $l97;
$l70 = $l73;
$l54 = (namespace\__loadI32($l11 + 11808));
$l45 = ($l71 & 0xFFFFFFFF);
$l7 = (($l45 * 160) & 0xFFFFFFFF);
$l9 = ($l54 + $l7) & 0xFFFFFFFF;
$l15 = $l9;
$l10 = (((1 ^ \PHP_INT_MIN) < ($l96 ^ \PHP_INT_MIN))) ? ($l31 * (namespace\__u64tof(((\is_int($v64 = $l96 + -1) ? $v64 : namespace\__add64($l96, -1)))))) : (0.0);
$l4 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l71 === $l65))) { goto B1297; }
if ((($l71 === $l70))) { goto B1264; }
namespace\__storeI328((($l15 + 152) & 0xFFFFFFFF), 0);
$t321 = namespace\__loadF64((($l15 + 72) & 0xFFFFFFFF));
$t322 = namespace\__loadF64((($l15 + 96) & 0xFFFFFFFF));
$t323 = namespace\__loadF64((($l15 + 104) & 0xFFFFFFFF));
$l4 = (($l4 + $t321) + $t322) + $t323;
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l70 = (\is_int($v64 = $l70 + -1) ? $v64 : namespace\__add64($l70, -1));
$l15 = ($l15 + 160) & 0xFFFFFFFF;
continue 1;
}
B1297:
$l17 = $l25 - $l4;
$l15 = $l45;
$l65 = $l71;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l68 === $l65))) { goto B1318; }
if (((((int)(($l17 > (0.01)))) === 0))) { goto B1325; }
if ((!(($l65 ^ \PHP_INT_MIN) < ($l97 ^ \PHP_INT_MIN)))) { goto B1263; }
$l69 = ($l65 & 0xFFFFFFFF);
if ((((namespace\__loadF64((($l9 + 112) & 0xFFFFFFFF))) <= (0.0)))) { goto B1324; }
$t329 = namespace\__loadF64((($l9 + 56) & 0xFFFFFFFF));
$t330 = namespace\__loadF64((($l9 + 72) & 0xFFFFFFFF));
if ((($t329 > $t330))) { goto B1324; }
goto B1323;
B1325:
if ((!(($l65 ^ \PHP_INT_MIN) < ($l97 ^ \PHP_INT_MIN)))) { goto B1262; }
$l69 = $l15;
if ((((namespace\__loadF64((($l9 + 120) & 0xFFFFFFFF))) <= (0.0)))) { goto B1324; }
$l69 = $l15;
$t335 = namespace\__loadF64((($l9 + 56) & 0xFFFFFFFF));
$t336 = namespace\__loadF64((($l9 + 72) & 0xFFFFFFFF));
if (((((int)(($t335 < $t336))) === 0))) { goto B1323; }
B1324:
namespace\__storeI328((((($l54 + ((($l69 * 160) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 152) & 0xFFFFFFFF), 1);
B1323:
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
$l9 = ($l9 + 160) & 0xFFFFFFFF;
$l15 = ($l15 + 1) & 0xFFFFFFFF;
continue 1;
}
B1318:
if ((($l57 === 0))) { goto B1249; }
$l18 = 0.0;
$l65 = $l71;
$l4 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = ($l54 + (namespace\__mul32((($l65 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l68 === $l65))) { goto B1368; }
if ((($l73 === $l65))) { goto B1261; }
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
$t341 = namespace\__loadF64((($l15 + 96) & 0xFFFFFFFF));
$t342 = namespace\__loadF64((($l15 + 104) & 0xFFFFFFFF));
$l16 = $t341 + $t342;
if ((((namespace\__loadI328U((($l15 + 152) & 0xFFFFFFFF))) !== 1))) { goto B1379; }
$t345 = namespace\__loadF64((($l15 + 72) & 0xFFFFFFFF));
$l4 = $l16 + ($l4 + $t345);
$l15 = ($l15 + 160) & 0xFFFFFFFF;
continue 1;
B1379:
break;
}
$t346 = namespace\__loadF64($l15 + 56);
$l18 = $l16 + ($l18 + $t346);
continue 1;
B1368:
break;
}
$l102 = (\is_int($v64 = $l96 + 2) ? $v64 : namespace\__add64($l96, 2));
if (((($l102 ^ \PHP_INT_MIN) < ($l96 ^ \PHP_INT_MIN)))) { goto B1260; }
$l4 = ($l25 - $l4) - $l18;
$l91 = (($l4 < (0.0))) ? (-$l4) : (0.0);
$l90 = (($l4 > (0.0))) ? $l4 : (0.0);
$l55 = ($l54 + 152) & 0xFFFFFFFF;
$l103 = 0;
$l93 = (\is_int($v64 = 0 - $l68) ? $v64 : namespace\__sub64(0, $l68));
$l59 = (0 - (($l45 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l103 === $l102))) { goto B1249; }
$l103 = (\is_int($v64 = $l103 + 1) ? $v64 : namespace\__add64($l103, 1));
$l70 = 0;
$l8 = 0.0;
$l65 = $l71;
$l75 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l4 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = ($l54 + (namespace\__mul32((($l65 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l68 === $l65))) { goto B1421; }
if ((($l73 === $l65))) { goto B1259; }
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
$t351 = namespace\__loadF64((($l15 + 96) & 0xFFFFFFFF));
$t352 = namespace\__loadF64((($l15 + 104) & 0xFFFFFFFF));
$l16 = $t351 + $t352;
if ((((namespace\__loadI328U((($l15 + 152) & 0xFFFFFFFF))) !== 1))) { goto B1432; }
$t355 = namespace\__loadF64((($l15 + 72) & 0xFFFFFFFF));
$l4 = $l16 + ($l4 + $t355);
$l15 = ($l15 + 160) & 0xFFFFFFFF;
continue 1;
B1432:
break;
}
$l70 = (\is_int($v64 = $l70 + 1) ? $v64 : namespace\__add64($l70, 1));
$l79 = (namespace\__loadF64($l15 + 120));
$l75 = $l75 + $l79;
$t357 = namespace\__loadF64($l15 + 112);
$l18 = $l18 + $t357;
$t358 = namespace\__loadF64($l15 + 64);
$l8 = $l8 + ($l79 * $t358);
$t359 = namespace\__loadF64($l15 + 56);
$l19 = $l16 + ($l19 + $t359);
continue 1;
B1421:
break;
}
if ((($l70 === 0))) { goto B1249; }
$l56 = (int)(($l96 === 0));
if ((($l56 === 0))) { goto B1460; }
$l45 = 0;
goto B1459;
B1460:
$l45 = ((namespace\f272($l96, 8, 538869469)) & 0xFFFFFFFF);
B1459:
$l16 = ($l25 - $l4) - $l19;
if (((((int)(($l17 > (0.01)))) === 0))) { goto B1472; }
if (((((int)(($l16 > (0.01)))) === 0))) { goto B1475; }
if (((((int)(($l18 > (0.0)))) === 0))) { goto B1475; }
if (((((int)(($l18 < (1.0)))) === 0))) { goto B1480; }
$l4 = $l18 * $l90;
if ((($l16 < $l4))) { goto B1480; }
if ((($l16 == $l4))) { goto B1486; }
$l16 = $l4;
goto B1480;
B1486:
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l16))[1]))))[1];
B1480:
$l4 = 0.0;
$l65 = $l71;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l70 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l95 = namespace\__sub64(0, (((($l97 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN))) ? $l65 : $l97));
$l9 = ($l55 + (namespace\__mul32((($l65 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = $l9;
$l65 = $l70;
if (((((\is_int($v64 = $l93 + $l65) ? $v64 : namespace\__add64($l93, $l65))) === -1))) { goto B1471; }
if (((((\is_int($v64 = $l95 + $l65) ? $v64 : namespace\__add64($l95, $l65))) === -1))) { goto B1258; }
$l9 = ($l15 + 160) & 0xFFFFFFFF;
$l70 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
if (((namespace\__loadI328U($l15)))) { continue 1; }
break;
}
$l15 = ($l15 + 4294967144) & 0xFFFFFFFF;
$t373 = namespace\__loadF64($l15 + 56);
$t374 = namespace\__loadF64($l15 + 112);
$l79 = $t373 + ($l16 * (namespace\__fdiv($t374, $l18)));
$l19 = (namespace\__loadF64($l15 + 80));
$l75 = $l19;
$l8 = (namespace\__loadF64($l15 + 88));
if ((($l19 > $l8))) { goto B1523; }
$l75 = $l19;
if ((($l8 != $l8))) { goto B1523; }
if ((($l19 == $l8))) { goto B1531; }
$l75 = $l8;
goto B1523;
B1531:
$l75 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
B1523:
$l65 = (\is_int($v64 = $l65 + 2) ? $v64 : namespace\__add64($l65, 2));
$l19 = (namespace\f353($l79, $l19, $l75));
namespace\__storeF64((($l15 + 72) & 0xFFFFFFFF), $l19);
$l19 = $l19 - $l79;
namespace\__storeF64((($l45 + ((((((\is_int($v64 = $l70 - $l71) ? $v64 : namespace\__sub64($l70, $l71))) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l19);
$l4 = $l4 + $l19;
continue 1;
}
B1475:
if ((($l56 === 0))) { goto B1247; }
goto B1245;
B1472:
if (((((int)(($l16 < (-0.01)))) === 0))) { goto B1248; }
if (((((int)(($l8 > (0.0)))) === 0))) { goto B1248; }
$l79 = -$l16;
if (((((int)(($l75 < (1.0)))) === 0))) { goto B1558; }
$l4 = $l75 * $l91;
if ((($l4 > $l79))) { goto B1558; }
if ((($l4 != $l4))) { goto B1558; }
if ((($l4 == $l79))) { goto B1566; }
$l79 = $l4;
goto B1558;
B1566:
$l79 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l79))[1]))))[1];
B1558:
$l4 = 0.0;
$l65 = $l71;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l70 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l95 = namespace\__sub64(0, (((($l97 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN))) ? $l65 : $l97));
$l9 = ($l55 + (namespace\__mul32((($l65 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = $l9;
$l65 = $l70;
if (((((\is_int($v64 = $l93 + $l65) ? $v64 : namespace\__add64($l93, $l65))) === -1))) { goto B1471; }
if (((((\is_int($v64 = $l95 + $l65) ? $v64 : namespace\__add64($l95, $l65))) === -1))) { goto B1257; }
$l9 = ($l15 + 160) & 0xFFFFFFFF;
$l70 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
if (((namespace\__loadI328U($l15)))) { continue 1; }
break;
}
$l15 = ($l15 + 4294967144) & 0xFFFFFFFF;
$t392 = namespace\__loadF64($l15 + 56);
$t393 = namespace\__loadF64($l15 + 120);
$t394 = namespace\__loadF64($l15 + 64);
$l75 = $t392 - ($l79 * (namespace\__fdiv(($t393 * $t394), $l8)));
$l16 = (namespace\__loadF64($l15 + 80));
$l19 = $l16;
$l18 = (namespace\__loadF64($l15 + 88));
if ((($l16 > $l18))) { goto B1604; }
$l19 = $l16;
if ((($l18 != $l18))) { goto B1604; }
if ((($l16 == $l18))) { goto B1612; }
$l19 = $l18;
goto B1604;
B1612:
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
B1604:
$l65 = (\is_int($v64 = $l65 + 2) ? $v64 : namespace\__add64($l65, 2));
$l16 = (namespace\f353($l75, $l16, $l19));
namespace\__storeF64((($l15 + 72) & 0xFFFFFFFF), $l16);
$l16 = $l16 - $l75;
namespace\__storeF64((($l45 + ((((((\is_int($v64 = $l70 - $l71) ? $v64 : namespace\__sub64($l70, $l71))) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l16);
$l4 = $l4 + $l16;
continue 1;
}
B1471:
if ((((\abs($l4)) < (0.01)))) { goto B1248; }
$l42 = ($l45 + $l59) & 0xFFFFFFFF;
$l39 = 0;
$l65 = $l71;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l70 = ((($l97 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN))) ? $l65 : $l97;
$l9 = ($l65 & 0xFFFFFFFF);
$l15 = ($l54 + ((($l9 * 160) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = ($l42 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l68 === $l65))) { goto B1644; }
if ((($l70 !== $l65))) { goto B1643; }
namespace\f48(269434734, 2192);
namespace\__trap();
B1644:
if (($l56)) { goto B1652; }
namespace\f85($l45);
B1652:
if (($l39 & 1)) { continue 3; }
goto B1249;
B1643:
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
$l69 = ($l15 + 152) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l69)))) { goto B1663; }
$l16 = (namespace\__loadF64($l9));
if ((((int)(($l4 > (0.0)))) & ((int)(($l16 > (0.01)))))) { goto B1662; }
if ((((int)(($l4 < (0.0)))) & ((int)(($l16 < (-0.01)))))) { goto B1662; }
B1663:
$l15 = ($l15 + 160) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
B1662:
break;
}
$l39 = 1;
namespace\__storeI328($l69, 1);
continue 1;
}
break;
}
B1267:
$l17 = namespace\__u64tof(((\is_int($v64 = $l100 + -1) ? $v64 : namespace\__add64($l100, -1))));
$l4 = (((1 ^ \PHP_INT_MIN) < ($l100 ^ \PHP_INT_MIN))) ? ($l32 * $l17) : (0.0);
$l65 = 0;
$l71 = (namespace\__loadI64($l11 + 4824));
$l9 = (namespace\__loadI32($l11 + 4816));
$l15 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l100 === $l65))) { goto B1696; }
if ((($l71 === $l65))) { goto B1256; }
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
$t415 = namespace\__loadF64($l15);
$l4 = $l4 + $t415;
$l15 = ($l15 + 8) & 0xFFFFFFFF;
continue 1;
}
B1696:
if ((($l6 === 0))) { goto B1711; }
if (($l22)) { goto B1714; }
$t418 = namespace\__loadI64($l1 + 736);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t418 ^ \PHP_INT_MIN)))) { goto B1718; }
$l15 = ((namespace\__loadI32($l1 + 728)) + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\f552(($l11 + 16) & 0xFFFFFFFF, ($l15 + 1544) & 0xFFFFFFFF, $l5);
if ((((namespace\__loadI64($l11 + 16)) === 1))) { goto B1717; }
goto B1252;
B1718:
namespace\f48(269434734, 3201);
namespace\__trap();
B1717:
$l84 = 0.0;
$t423 = namespace\__loadI328U((($l15 + 3037) & 0xFFFFFFFF));
$t424 = namespace\__loadI64($l11 + 24);
$t425 = namespace\__loadF64($l11 + 11920);
$t426 = namespace\__loadF64($l11 + 11936);
$t427 = namespace\__loadF64($l11 + 11888);
$t428 = namespace\__loadF64($l11 + 11904);
$l18 = (F1191::run($t423, \unpack('e', \pack('q', $t424))[1], $t425, $t426, $t427, $t428));
$l15 = (int)(($l18 > $l4));
$l16 = ($l15) ? $l18 : (0.0);
if ((($l100 !== 1))) { goto B1253; }
$l15 = $l22;
$l104 = 0.0;
if ((($l18 > $l4))) { goto B1710; }
goto B1250;
B1714:
$l15 = 1;
$l16 = $l99;
if ((($l100 !== 1))) { goto B1253; }
$l16 = $l99;
$l15 = $l22;
goto B1710;
B1711:
$l15 = 1;
$l16 = $l24;
if ((($l100 !== 1))) { goto B1253; }
B1710:
if ((($l15 === 0))) { goto B1775; }
if (((($l37 & 255) === 0))) { goto B1774; }
B1775:
if (((($l37 & 255) === 0))) { goto B1772; }
if ((($l35 < 2))) { goto B1772; }
if (((((int)(($l71 === 0))) === 0))) { goto B1773; }
namespace\f48(269434734, 3285);
namespace\__trap();
B1774:
if ((($l71 === 0))) { goto B1255; }
namespace\__storeF64($l9, $l16);
goto B1252;
B1773:
$t440 = namespace\__loadF64($l9);
$l4 = $l16 - $t440;
$t441 = ($l35 + 4294967294) & 0xFFFFFFFF;
if ($t441 === 0) { goto B1770; } elseif ($t441 === 1) { goto B1769; } elseif ($t441 === 2) { goto B1768; } elseif ($t441 === 3) { goto B1767; } elseif ($t441 === 4) { goto B1766; } elseif ($t441 === 5) { goto B1765; } elseif ($t441 === 6) { goto B1771; } elseif ($t441 === 7) { goto B1771; } else { goto B1770; }
B1772:
if ((($l71 === 0))) { goto B1254; }
$l4 = (namespace\__loadF64($l9));
if ((($l4 > $l16))) { goto B1802; }
if ((($l16 != $l16))) { goto B1802; }
if ((($l4 == $l16))) { goto B1809; }
$l4 = $l16;
goto B1802;
B1809:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
B1802:
namespace\__storeF64($l9, $l4);
goto B1252;
B1771:
$l84 = 0.0;
if (((((int)(($l4 > (0.0)))) === 0))) { goto B1821; }
$l104 = $l4 * (0.5);
goto B1250;
B1821:
$l104 = ($l67) ? ((($l4 < (0.0))) ? $l4 : (0.0)) : (0.0);
goto B1250;
B1770:
$l84 = 0.0;
$l104 = ($l67) ? $l4 : (0.0);
goto B1250;
B1769:
$l84 = 0.0;
$l104 = ($l67) ? (0.0) : $l4;
goto B1250;
B1768:
$l84 = 0.0;
$l104 = ($l63) ? $l4 : (0.0);
goto B1250;
B1767:
$l84 = 0.0;
$l104 = ($l63) ? (0.0) : $l4;
goto B1250;
B1766:
$l104 = $l4 * (0.5);
$l84 = 0.0;
goto B1250;
B1765:
$l84 = 0.0;
$l104 = ($l67) ? ((($l4 < (0.0))) ? $l4 : (0.0)) : (0.0);
goto B1250;
B1266:
namespace\f48(269434734, 1716);
namespace\__trap();
B1265:
namespace\f45(269434734, 1720);
namespace\__trap();
B1264:
namespace\f48(269434734, 1742);
namespace\__trap();
B1263:
namespace\f48(269434734, 1782);
namespace\__trap();
B1262:
namespace\f48(269434734, 1801);
namespace\__trap();
B1261:
namespace\f48(269434734, 1837);
namespace\__trap();
B1260:
namespace\f45(269434734, 1877);
namespace\__trap();
B1259:
namespace\f48(269434734, 1901);
namespace\__trap();
B1258:
namespace\f48(269434734, 2017);
namespace\__trap();
B1257:
namespace\f48(269434734, 2108);
namespace\__trap();
B1256:
namespace\f48(269434734, 3187);
namespace\__trap();
B1255:
namespace\f48(269434734, 3256);
namespace\__trap();
B1254:
namespace\f48(269434734, 3278);
namespace\__trap();
B1253:
$l84 = 0.0;
if (((($l100 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B1251; }
$l104 = 0.0;
if ((($l15 === 0))) { goto B1250; }
$l18 = 0.0;
$l4 = $l16 - $l4;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B1900; }
$l18 = $l4;
if ((($l4 != (0.0)))) { goto B1900; }
$l18 = 0.0;
B1900:
$t452 = $l35;
if ($t452 === 0) { goto B1919; } elseif ($t452 === 1) { goto B1919; } elseif ($t452 === 2) { goto B1918; } elseif ($t452 === 3) { goto B1917; } elseif ($t452 === 4) { goto B1916; } elseif ($t452 === 5) { goto B1915; } elseif ($t452 === 6) { goto B1914; } elseif ($t452 === 7) { goto B1913; } elseif ($t452 === 8) { goto B1912; } elseif ($t452 === 9) { goto B1911; } else { goto B1919; }
B1919:
$l84 = 0.0;
if (((((int)(($l18 > (0.0)))) === 0))) { goto B1909; }
$l4 = namespace\__fdiv($l18, (namespace\__u64tof($l100)));
$l65 = $l100;
$l68 = $l71;
$l15 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l65 === 0))) { goto B1252; }
if ((($l68 === 0))) { goto B1910; }
$t456 = namespace\__loadF64($l15);
namespace\__storeF64($l15, $l4 + $t456);
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l68 = (\is_int($v64 = $l68 + -1) ? $v64 : namespace\__add64($l68, -1));
$l15 = ($l15 + 8) & 0xFFFFFFFF;
continue 1;
}
B1918:
$l84 = 0.0;
goto B1909;
B1917:
$l84 = 0.0;
$l104 = ($l67) ? (0.0) : $l4;
goto B1250;
B1916:
$l84 = 0.0;
$l104 = ($l63) ? $l4 : (0.0);
goto B1250;
B1915:
$l84 = 0.0;
$l104 = ($l63) ? (0.0) : $l4;
goto B1250;
B1914:
$l104 = $l4 * (0.5);
$l84 = 0.0;
goto B1250;
B1913:
$l84 = 0.0;
if (((((int)(($l4 > (0.0)))) === 0))) { goto B1909; }
$l84 = namespace\__fdiv($l18, $l17);
goto B1251;
B1912:
$l84 = 0.0;
if (((((int)(($l4 > (0.0)))) === 0))) { goto B1909; }
$l84 = namespace\__fdiv($l18, (namespace\__u64tof($l100)));
$l104 = $l84 * (0.5);
goto B1250;
B1911:
$l84 = 0.0;
if (((((int)(($l4 > (0.0)))) === 0))) { goto B1909; }
$l84 = namespace\__fdiv($l18, (namespace\__u64tof(((\is_int($v64 = $l100 + 1) ? $v64 : namespace\__add64($l100, 1))))));
$l104 = $l84;
goto B1250;
B1910:
namespace\f48(269434734, 3384);
namespace\__trap();
B1909:
$l104 = ($l67) ? $l4 : $l84;
goto B1250;
B1252:
$l84 = 0.0;
B1251:
$l104 = 0.0;
B1250:
if ((($l58 === 0))) { goto B1994; }
$l33 = 1;
$l59 = 0;
goto B1993;
B1994:
$l59 = ((namespace\f272($l100, 8, 538869469)) & 0xFFFFFFFF);
$l33 = (int)(($l100 === 0));
B1993:
$l65 = (\is_int($v64 = $l100 + -1) ? $v64 : namespace\__add64($l100, -1));
$l68 = 0;
$l78 = $l104;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l65 === -1))) { goto B2009; }
$l73 = ($l67) ? $l65 : $l68;
$l15 = ((($l73 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
namespace\__storeF64((($l59 + $l15) & 0xFFFFFFFF), $l78);
if ((!(($l73 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { goto B2008; }
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : namespace\__add64($l68, 1));
$t464 = namespace\__loadF64((($l9 + $l15) & 0xFFFFFFFF));
$l78 = $l84 + ($l32 + ($l78 + $t464));
continue 1;
}
B2009:
namespace\__zero24($l11 + 4264);
$l75 = ($l22) ? $l99 : (-1.0);
$l20 = ($l6) ? 24 : 32;
$l62 = $l6 & $l28;
$l61 = (($l3 * 28) & 0xFFFFFFFF);
$l73 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l73 === $l100))) { goto B2052; }
$t466 = namespace\__loadI64($l11 + 4872);
if (((($l73 ^ \PHP_INT_MIN) < ($t466 ^ \PHP_INT_MIN)))) { goto B2051; }
namespace\f48(269434734, 3534);
namespace\__trap();
B2052:
if (($l33)) { goto B2061; }
namespace\f85($l59);
B2061:
if ((((namespace\__loadI64($l11 + 4760)) === 0))) { goto B2066; }
namespace\f85((namespace\__loadI6432U($l11 + 4744)));
B2066:
if ((((namespace\__loadI64($l11 + 4784)) === 0))) { goto B2073; }
namespace\f85((namespace\__loadI6432U($l11 + 4768)));
B2073:
if ((((namespace\__loadI64($l11 + 4808)) === 0))) { goto B2080; }
namespace\f85((namespace\__loadI6432U($l11 + 4792)));
B2080:
if ((((namespace\__loadI64($l11 + 4832)) === 0))) { goto B2087; }
namespace\f85((namespace\__loadI6432U($l11 + 4816)));
B2087:
$t481 = namespace\__loadI32($l11 + 4840);
$t482 = namespace\__loadI64($l11 + 4848);
$t483 = namespace\__loadI64($l11 + 4856);
F2362::run($t481, $t482, $t483);
if ((((namespace\__loadI64($l11 + 4880)) === 0))) { goto B2098; }
namespace\f85((namespace\__loadI6432U($l11 + 4864)));
B2098:
$t487 = namespace\__loadI32($l11 + 11808);
$t488 = namespace\__loadI64($l11 + 11816);
$t489 = namespace\__loadI64($l11 + 11824);
F2363::run($t487, $t488, $t489);
if ((($l6 === 0))) { goto B2050; }
$l27 = ($l58) ? $l104 : (($l78 - $l32) - $l84);
goto B2049;
B2051:
$t491 = namespace\__loadI32($l11 + 4864);
$l9 = ($l73 & 0xFFFFFFFF);
$l15 = ($t491 + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l96 = (namespace\__loadI64($l15 + 8));
$l70 = (namespace\__loadI64($l15));
$l65 = (\is_int($v64 = $l96 - $l70) ? $v64 : namespace\__sub64($l96, $l70));
if (((($l96 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN)))) { goto B2045; }
$t495 = namespace\__loadI64($l11 + 4824);
if ((!(($l73 ^ \PHP_INT_MIN) < ($t495 ^ \PHP_INT_MIN)))) { goto B2046; }
$t497 = namespace\__loadI64($l11 + 4776);
if ((!(($l73 ^ \PHP_INT_MIN) < ($t497 ^ \PHP_INT_MIN)))) { goto B2047; }
$t499 = namespace\__loadI64($l11 + 4752);
if ((!(($l73 ^ \PHP_INT_MIN) < ($t499 ^ \PHP_INT_MIN)))) { goto B2048; }
$t501 = namespace\__loadI32($l11 + 4744);
$l15 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$l68 = (namespace\__loadI64((($t501 + $l15) & 0xFFFFFFFF)));
if ((($l57 === 0))) { goto B2140; }
$t505 = namespace\__loadF64((((namespace\__loadI32($l11 + 4768)) + $l15) & 0xFFFFFFFF));
$l4 = $l25 - $t505;
if (((((int)(($l68 === 0))) === 0))) { goto B2139; }
$l16 = 0.0;
$l7 = 1;
goto B2137;
B2140:
$l4 = 0.0;
if ((($l68 === 0))) { goto B2153; }
$l16 = 0.0;
goto B2138;
B2153:
$l7 = 1;
$l16 = 0.0;
goto B2137;
B2139:
$l16 = 0.0;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B2138; }
if ((($l4 == (0.0)))) { goto B2138; }
$l16 = $l4;
B2138:
$l16 = namespace\__fdiv($l16, (namespace\__u64tof($l68)));
$l7 = 0;
B2137:
$l69 = ($l59 + $l15) & 0xFFFFFFFF;
$l54 = ((namespace\__loadI32($l11 + 4816)) + $l15) & 0xFFFFFFFF;
$l18 = 0.0;
$l17 = ($l7) ? $l4 : ((($l4 > (0.0))) ? (0.0) : $l4);
if (((((int)(($l17 >= (0.0)))) === 0))) { goto B2177; }
$l18 = $l17;
if ((($l17 != (0.0)))) { goto B2177; }
$l18 = 0.0;
B2177:
$l90 = (namespace\__loadF64($l69));
$l10 = (namespace\__loadF64($l54));
if ((($l7 ^ 4294967295) & ((int)(($l4 <= (0.0)))))) { goto B2190; }
$l4 = 0.0;
$l8 = 0.0;
$t516 = $l34;
if ($t516 === 0) { goto B2197; } elseif ($t516 === 1) { goto B2197; } elseif ($t516 === 2) { goto B2197; } elseif ($t516 === 3) { goto B2203; } elseif ($t516 === 4) { goto B2202; } elseif ($t516 === 5) { goto B2201; } elseif ($t516 === 6) { goto B2039; } elseif ($t516 === 7) { goto B2200; } elseif ($t516 === 8) { goto B2199; } elseif ($t516 === 9) { goto B2198; } elseif ($t516 === 10) { goto B2196; } elseif ($t516 === 11) { goto B2195; } else { goto B2197; }
B2203:
$l8 = 0.0;
$l4 = ($l29) ? (0.0) : $l17;
goto B2039;
B2202:
$l8 = 0.0;
$l4 = ($l62) ? $l17 : (0.0);
goto B2039;
B2201:
$l8 = 0.0;
$l4 = ($l62) ? (0.0) : $l17;
goto B2039;
B2200:
$l8 = 0.0;
$l4 = ($l6) ? $l17 : (0.0);
goto B2039;
B2199:
$l4 = $l17 * (0.5);
$l8 = 0.0;
goto B2039;
B2198:
if (((($l65 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B2197; }
if ((($l18 > (0.0)))) { goto B2040; }
B2197:
$l8 = 0.0;
$l4 = ($l29) ? $l17 : (0.0);
goto B2039;
B2196:
if ((($l65 === 0))) { goto B2236; }
if ((($l18 > (0.0)))) { goto B2041; }
B2236:
$l8 = 0.0;
$l4 = ($l29) ? ((($l17 < (0.0))) ? $l17 : (0.0)) : (0.0);
goto B2039;
B2195:
if ((($l18 > (0.0)))) { goto B2042; }
$l8 = 0.0;
$l4 = ($l29) ? ((($l17 < (0.0))) ? $l17 : (0.0)) : (0.0);
goto B2039;
B2190:
$l8 = 0.0;
$l4 = ($l29) ? $l4 : (0.0);
goto B2039;
B2050:
$l69 = ((namespace\__loadI32($l11 + 4264)) + 88) & 0xFFFFFFFF;
$l65 = 0;
$l68 = (namespace\__loadI64($l11 + 4272));
$l16 = $l85;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = ($l69 + (namespace\__mul32((($l65 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l68 === $l65))) { goto B2265; }
$t525 = namespace\__loadI32($l15);
F111::run(($l11 + 776) & 0xFFFFFFFF, $t525, $l53);
$l9 = ($l15 + 4294967232) & 0xFFFFFFFF;
$l7 = ($l15 + 4294967216) & 0xFFFFFFFF;
$l15 = ($l15 + 104) & 0xFFFFFFFF;
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
$t526 = namespace\__loadF64($l7);
$t527 = namespace\__loadF64($l9);
$t528 = namespace\__loadF64($l11 + 792);
$l4 = ($t526 + $t527) + $t528;
if ((($l16 > $l4))) { continue 1; }
if ((($l4 != $l4))) { continue 1; }
break;
}
$l16 = (($l16 == $l4)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1]) : $l4;
continue 1;
B2265:
break;
}
$l27 = 0.0;
$l4 = $l16 - $l85;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B2049; }
$l27 = $l4;
if ((($l4 != (0.0)))) { goto B2049; }
$l27 = 0.0;
B2049:
$l65 = (namespace\__loadI64($l11 + 11792));
$t534 = namespace\__loadI64($l11 + 11768);
if (((($l65 | $t534) === 0))) { goto B2303; }
$t536 = namespace\__loadI64($l1 + 736);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t536 ^ \PHP_INT_MIN)))) { goto B2300; }
$l18 = $l99;
if (($l22)) { goto B2301; }
$l15 = ((namespace\__loadI32($l1 + 728)) + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1524::run($l11, $l15, $l27, $l5, $l21);
if ((((namespace\__loadI64($l11)) !== 1))) { goto B2302; }
$t542 = namespace\__loadI328U((($l15 + 3037) & 0xFFFFFFFF));
$t543 = namespace\__loadI64($l11 + 8);
$l4 = (namespace\__loadF64($l11 + 11920));
$l16 = (namespace\__loadF64($l11 + 11936));
$l17 = (namespace\__loadF64($l11 + 11888));
$l18 = (namespace\__loadF64($l11 + 11904));
$t548 = F1191::run($t542, \unpack('e', \pack('q', $t543))[1], $l4, $l16, $l17, $l18);
$l18 = (F1124::run($l15, $t548, $l5, $l4, $l16, $l17, $l18));
goto B2301;
B2303:
if ((((namespace\__loadI64($l11 + 11776)) === 0))) { goto B2336; }
namespace\f85((namespace\__loadI6432U($l11 + 11760)));
B2336:
if ((((namespace\__loadI64($l11 + 11800)) === 0))) { goto B2043; }
$l69 = (namespace\__loadI32($l11 + 11784));
goto B2044;
B2302:
$t556 = namespace\__loadF64($l11 + 11920);
$t557 = namespace\__loadF64($l11 + 11936);
$t558 = namespace\__loadF64($l11 + 11888);
$t559 = namespace\__loadF64($l11 + 11904);
$l18 = (F1124::run($l15, $l27, $l5, $t556, $t557, $t558, $t559));
B2301:
$l4 = 0.5;
$t561 = ($l34 + 4294967293) & 0xFFFFFFFF;
if ($t561 === 0) { goto B2364; } elseif ($t561 === 1) { goto B2362; } elseif ($t561 === 2) { goto B2363; } elseif ($t561 === 3) { goto B2361; } elseif ($t561 === 4) { goto B2360; } elseif ($t561 === 5) { goto B2358; } elseif ($t561 === 6) { goto B2359; } elseif ($t561 === 7) { goto B2358; } elseif ($t561 === 8) { goto B2358; } else { goto B2359; }
B2364:
$l4 = ($l29) ? (0.0) : (1.0);
goto B2358;
B2363:
$l4 = ($l62) ? (0.0) : (1.0);
goto B2358;
B2362:
$l4 = ($l62) ? (1.0) : (0.0);
goto B2358;
B2361:
$l4 = 0.0;
goto B2358;
B2360:
$l4 = ($l6) ? (1.0) : (0.0);
goto B2358;
B2359:
$l4 = ($l29) ? (1.0) : (0.0);
B2358:
$l79 = ($l67) ? (1.0) : (0.0);
$l8 = ($l67) ? (0.0) : (1.0);
$l10 = ($l63) ? (1.0) : (0.0);
$l75 = ($l63) ? (0.0) : (1.0);
$l69 = (namespace\__loadI32($l11 + 11784));
$l15 = $l69;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l65 === 0))) { goto B2402; }
$l68 = (namespace\__loadI64($l15));
$l71 = (namespace\__loadI64($l1 + 4208));
if ((!(($l68 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { goto B2394; }
$l9 = 0;
$t567 = namespace\__loadI64($l1 + 2432);
$l7 = (namespace\__loadI32((($l15 + 8) & 0xFFFFFFFF)));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t567 ^ \PHP_INT_MIN)))) { goto B2412; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B2412:
$t572 = namespace\__loadI64($l1 + 736);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t572 ^ \PHP_INT_MIN)))) { goto B2401; }
$l16 = 0.5;
$t575 = namespace\__loadI328U((((((namespace\__loadI32($l1 + 728)) + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3074) & 0xFFFFFFFF));
$t577 = (((F650::run($l36, $t575)) & 255) + 4294967293) & 0xFFFFFFFF;
if ($t577 === 0) { goto B2396; } elseif ($t577 === 1) { goto B2397; } elseif ($t577 === 2) { goto B2398; } elseif ($t577 === 3) { goto B2395; } else { goto B2399; }
B2402:
if ((((namespace\__loadI64($l11 + 11800)) === 0))) { goto B2432; }
namespace\f85($l69);
B2432:
$l65 = (namespace\__loadI64($l11 + 11768));
$l69 = (namespace\__loadI32($l11 + 11760));
$l15 = $l69;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l65 === 0))) { goto B2443; }
$l68 = (namespace\__loadI64($l15));
$l71 = (namespace\__loadI64($l1 + 4232));
if ((!(($l68 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { goto B2448; }
$l9 = 0;
$t586 = namespace\__loadI64($l1 + 2432);
$l7 = (namespace\__loadI32((($l15 + 8) & 0xFFFFFFFF)));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t586 ^ \PHP_INT_MIN)))) { goto B2456; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B2456:
$t591 = namespace\__loadI64($l1 + 736);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t591 ^ \PHP_INT_MIN)))) { goto B2400; }
$l16 = 0.5;
$t594 = namespace\__loadI328U((((((namespace\__loadI32($l1 + 728)) + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3074) & 0xFFFFFFFF));
$t596 = (((F650::run($l36, $t594)) & 255) + 4294967293) & 0xFFFFFFFF;
if ($t596 === 0) { goto B2474; } elseif ($t596 === 1) { goto B2473; } elseif ($t596 === 2) { goto B2472; } elseif ($t596 === 3) { goto B2470; } else { goto B2471; }
B2474:
$l16 = $l8;
goto B2470;
B2473:
$l16 = $l10;
goto B2470;
B2472:
$l16 = $l75;
goto B2470;
B2471:
$l16 = $l79;
B2470:
$l17 = ($l6) ? $l16 : $l4;
$l16 = ($l6) ? $l4 : $l16;
$l19 = $l74 + ($l24 * $l16);
$l7 = (namespace\__loadI32($l1 + 4224));
if ((((namespace\__loadI64($l1 + 4240)) !== 0))) { goto B2497; }
namespace\__store24($l11 + 776, 0, $l71, $l7);
F173::run(($l11 + 776) & 0xFFFFFFFF, $l71, $l71, 538869469);
$l7 = (namespace\__loadI32($l11 + 776));
$l71 = (namespace\__loadI64($l11 + 784));
namespace\__store24($l1 + 4224, (namespace\__loadI64($l11 + 792)), $l71, $l7);
B2497:
$l9 = namespace\__mul32((($l68 & 0xFFFFFFFF)), 136);
namespace\__storeF64((((($l7 + $l9) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF), $l19);
namespace\__storeF64((((((namespace\__loadI32($l40)) + $l9) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF), $l85 + ($l18 * $l17));
namespace\__storeF64((((((namespace\__loadI32($l40)) + $l9) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF), $l16);
namespace\__storeF64((((((namespace\__loadI32($l40)) + $l9) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF), $l17);
namespace\__storeI328((((((namespace\__loadI32($l40)) + $l9) & 0xFFFFFFFF) + 133) & 0xFFFFFFFF), 1);
B2448:
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l15 = ($l15 + 16) & 0xFFFFFFFF;
continue 1;
}
B2443:
if ((((namespace\__loadI64($l11 + 11776)) === 0))) { goto B2043; }
goto B2044;
B2401:
namespace\f48(269434734, 4488);
namespace\__trap();
B2400:
namespace\f48(269434734, 4593);
namespace\__trap();
B2399:
$l16 = $l79;
goto B2395;
B2398:
$l16 = $l75;
goto B2395;
B2397:
$l16 = $l10;
goto B2395;
B2396:
$l16 = $l8;
B2395:
$l17 = ($l6) ? $l16 : $l4;
$l16 = ($l6) ? $l4 : $l16;
$l19 = $l74 + ($l24 * $l16);
$l7 = (namespace\__loadI32($l1 + 4200));
if ((((namespace\__loadI64($l1 + 4216)) !== 0))) { goto B2559; }
namespace\__store24($l11 + 776, 0, $l71, $l7);
F173::run(($l11 + 776) & 0xFFFFFFFF, $l71, $l71, 538869469);
$l7 = (namespace\__loadI32($l11 + 776));
$l71 = (namespace\__loadI64($l11 + 784));
namespace\__store24($l1 + 4200, (namespace\__loadI64($l11 + 792)), $l71, $l7);
B2559:
$l9 = namespace\__mul32((($l68 & 0xFFFFFFFF)), 136);
namespace\__storeF64((((($l7 + $l9) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF), $l19);
namespace\__storeF64((((((namespace\__loadI32($l41)) + $l9) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF), $l85 + ($l18 * $l17));
namespace\__storeF64((((((namespace\__loadI32($l41)) + $l9) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF), $l16);
namespace\__storeF64((((((namespace\__loadI32($l41)) + $l9) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF), $l17);
namespace\__storeI328((((((namespace\__loadI32($l41)) + $l9) & 0xFFFFFFFF) + 133) & 0xFFFFFFFF), 1);
B2394:
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l15 = ($l15 + 16) & 0xFFFFFFFF;
continue 1;
}
B2300:
namespace\f48(269434734, 4406);
namespace\__trap();
B2048:
namespace\f48(269434734, 3554);
namespace\__trap();
B2047:
namespace\f48(269434734, 3550);
namespace\__trap();
B2046:
namespace\f48(269434734, 3542);
namespace\__trap();
B2045:
namespace\f45(269434734, 3538);
namespace\__trap();
B2044:
namespace\f85($l69);
B2043:
namespace\__storeI64($l11 + 792, (namespace\__loadI64($l11 + 4280)));
namespace\__storeI64($l11 + 784, (namespace\__loadI64($l11 + 4272)));
namespace\__storeI64($l11 + 776, (namespace\__loadI64($l11 + 4264)));
F1528::run($l0, $l1, $l2, 4, $l3, $l12, ($l11 + 11920) & 0xFFFFFFFF, ($l11 + 11888) & 0xFFFFFFFF, ($l11 + 11856) & 0xFFFFFFFF, $l23, $l27, $l22, $l99, $l5, $l21, $l38, $l44, $l43, ($l11 + 11832) & 0xFFFFFFFF, ($l11 + 776) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l11 + 11848)) < 1))) { goto B2618; }
namespace\f64(($l11 + 11832) & 0xFFFFFFFF);
B2618:
F1359::run($l1, $l47);
F1529::run($l1, $l46);
$__bloodpdfEngineG0 = ($l11 + 11952) & 0xFFFFFFFF;
return;
B2042:
$l68 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
if ((($l68 === 0))) { goto B2629; }
$l8 = namespace\__fdiv($l18, (namespace\__u64tof($l68)));
$l4 = $l8;
goto B2039;
B2629:
namespace\f45(269434734, 3722);
namespace\__trap();
B2041:
$l8 = namespace\__fdiv($l18, (namespace\__u64tof($l65)));
$l4 = $l8 * (0.5);
goto B2039;
B2040:
$l8 = namespace\__fdiv($l18, (namespace\__u64tof(((\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1))))));
B2039:
$t625 = namespace\__loadI64($l11 + 4800);
if ((!(($l73 ^ \PHP_INT_MIN) < ($t625 ^ \PHP_INT_MIN)))) { goto B2034; }
$l83 = (namespace\__loadF64((((namespace\__loadI32($l11 + 4792)) + $l15) & 0xFFFFFFFF)));
$l37 = (int)(($l65 === 0));
if ((($l37 === 0))) { goto B2653; }
$l26 = 0;
goto B2652;
B2653:
$l26 = ((namespace\f272($l65, 8, 538869469)) & 0xFFFFFFFF);
B2652:
$l103 = (\is_int($v64 = $l73 + 1) ? $v64 : namespace\__add64($l73, 1));
$l65 = namespace\__add64(($l70 ^ -1), $l96);
$l72 = (namespace\__loadI32($l11 + 4840));
$l45 = (($l9 * 24) & 0xFFFFFFFF);
$l9 = ($l72 + $l45) & 0xFFFFFFFF;
$l68 = 0;
$l93 = (namespace\__loadI64($l11 + 4848));
$l54 = (namespace\__loadI32($l11 + 11808));
$l95 = (namespace\__loadI64($l11 + 11816));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l65 !== -1))) { goto B2678; }
$l71 = (\is_int($v64 = $l70 - $l96) ? $v64 : namespace\__sub64($l70, $l96));
$l79 = $l85 + $l90;
$l90 = $l74 + $l90;
$l69 = namespace\__mul32((($l70 & 0xFFFFFFFF)), 160);
$l65 = 0;
$l7 = 8;
$l35 = (namespace\__loadI32($l11 + 4844));
$l97 = (namespace\__loadI64($l11 + 4856));
$l54 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((\is_int($v64 = $l71 + $l65) ? $v64 : namespace\__add64($l71, $l65))) === 0))) { goto B2695; }
$t639 = namespace\__loadI64($l11 + 11816);
if ((namespace\__ltu64(((\is_int($v64 = $l70 + $l65) ? $v64 : namespace\__add64($l70, $l65))), $t639))) { goto B2694; }
namespace\f48(269434734, 3835);
namespace\__trap();
B2695:
namespace\__storeI64($l11 + 4856, $l97);
namespace\__storeI64($l11 + 4848, $l93);
namespace\__storeI32($l11 + 4840, $l72);
namespace\__storeI32($l11 + 4844, $l35);
$l73 = $l103;
if (($l37)) { continue 3; }
namespace\f85($l26);
$l73 = $l103;
continue 3;
B2694:
if ((!(($l73 ^ \PHP_INT_MIN) < ($l93 ^ \PHP_INT_MIN)))) { goto B2725; }
$l68 = (namespace\__loadI64((((($l72 + $l45) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
if ((!(($l65 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B2724; }
$l42 = (namespace\__loadI32($l11 + 11808));
if ((($l97 !== 0))) { goto B2734; }
namespace\__storeI64($l11 + 792, 0);
namespace\__storeI64($l11 + 784, $l93);
$l35 = 0;
namespace\__storeI32($l11 + 780, 0);
namespace\__storeI32($l11 + 776, $l72);
F2364::run(($l11 + 776) & 0xFFFFFFFF, $l93, $l93);
$l97 = (namespace\__loadI64($l11 + 792));
$l93 = (namespace\__loadI64($l11 + 784));
$l72 = (namespace\__loadI32($l11 + 776));
$l68 = (namespace\__loadI64((($l72 + $l45) & 0xFFFFFFFF) + 8));
B2734:
if ((!(($l65 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B2723; }
$l15 = ($l72 + $l45) & 0xFFFFFFFF;
$l9 = (namespace\__loadI32($l15));
if ((((namespace\__loadI64($l15 + 16)) !== 0))) { goto B2757; }
namespace\__store24($l11 + 776, 0, $l68, $l9);
F625::run(($l11 + 776) & 0xFFFFFFFF, $l68, $l68, 538869469);
$l9 = (namespace\__loadI32($l11 + 776));
$l68 = (namespace\__loadI64($l11 + 784));
namespace\__store24($l15, (namespace\__loadI64($l11 + 792)), $l68, $l9);
B2757:
$l39 = ($l9 + $l7) & 0xFFFFFFFF;
$l15 = ($l39 + 4294967288) & 0xFFFFFFFF;
$l9 = (namespace\__loadI328U($l15));
namespace\__storeI328($l15, 0);
if ((($l9 === 0))) { goto B2716; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 4160) & 0xFFFFFFFF, $l39, 104);
$t660 = namespace\__loadI32($l11 + 4248);
F111::run(($l11 + 776) & 0xFFFFFFFF, $t660, $l53);
$t661 = namespace\__loadI64($l1 + 736);
$l9 = ($l42 + $l69) & 0xFFFFFFFF;
$l56 = ($l9 + 140) & 0xFFFFFFFF;
$l15 = (namespace\__loadI32($l56));
if ((!(($l15 ^ \PHP_INT_MIN) < ($t661 ^ \PHP_INT_MIN)))) { goto B2786; }
$l19 = (namespace\__loadF64($l11 + 800));
$l18 = (namespace\__loadF64($l11 + 792));
$l8 = (namespace\__loadF64($l11 + 784));
$l4 = (namespace\__loadF64($l11 + 776));
$t668 = namespace\__loadF64((($l9 + 96) & 0xFFFFFFFF));
$t669 = namespace\__loadI328U((($l9 + 150) & 0xFFFFFFFF));
$l17 = $t668 + (($t669) ? $l16 : (0.0));
$l15 = ((namespace\__loadI32($l1 + 728)) + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l39 = (namespace\__loadI32($l15 + 2984));
$l30 = (namespace\__loadI328U($l15 + 3036));
$t673 = namespace\__loadI328U($l15 + 3074);
$l42 = (F650::run($l36, $t673)) & 255;
if ((($l6 === 0))) { goto B2819; }
$l55 = ($l15 + 1656) & 0xFFFFFFFF;
$l56 = (namespace\__loadI328U((($l15 + 1608) & 0xFFFFFFFF)));
$l66 = 0;
$l64 = (namespace\__loadI328U((($l9 + 148) & 0xFFFFFFFF)));
if (($l64)) { goto B2826; }
if (((namespace\__loadI328U((($l9 + 149) & 0xFFFFFFFF))))) { goto B2826; }
if (((((namespace\__loadI328U($l11 + 4262)) & 255) !== 4))) { goto B2826; }
if (($l22)) { goto B2826; }
$l66 = (int)(((namespace\__loadI328U($l15 + 3070)) > 1));
B2826:
$l55 = (namespace\__loadI328U($l55));
$l56 = $l56 & 255;
if ((($l56 === 0))) { goto B2719; }
if (((($l55 & 255) === 0))) { goto B2719; }
if ((((namespace\__loadI328U((($l15 + 1488) & 0xFFFFFFFF))) | ((($l42 === 1)) ? 0 : $l42)) & 255)) { goto B2720; }
F143::run(($l11 + 776) & 0xFFFFFFFF, $l15, $l24);
$l86 = (namespace\__loadF64($l11 + 792));
$l88 = (namespace\__loadF64($l11 + 776));
F144::run(($l11 + 776) & 0xFFFFFFFF, $l15);
$l89 = (namespace\__loadF64($l11 + 776));
$l81 = (namespace\__loadF64($l11 + 792));
$l82 = (($l88 + $l86) + $l89) + $l81;
$l91 = (($l10 - $l4) - $l18) - $l82;
if (((((int)(($l91 >= (0.0)))) === 0))) { goto B2859; }
if ((($l91 != (0.0)))) { goto B2858; }
B2859:
$l91 = 0.0;
B2858:
$l19 = (namespace\__loadF64($l11 + 4184));
$l8 = $l19;
$t697 = F1124::run($l15, $l91, $l27, $l88, $l86, $l89, $l81);
$l91 = $l82 + $t697;
if ((($l19 > $l91))) { goto B2817; }
$l8 = $l19;
if ((($l91 != $l91))) { goto B2817; }
if ((($l19 == $l91))) { goto B2818; }
$l8 = $l91;
goto B2817;
B2819:
$l55 = (namespace\__loadI328U((($l15 + 1680) & 0xFFFFFFFF)));
$l66 = (namespace\__loadI328U((($l15 + 1632) & 0xFFFFFFFF)));
if ((($l66 === 0))) { goto B2814; }
if ((($l42 > 1))) { goto B2814; }
if (((($l55 & 255) === 0))) { goto B2814; }
if (((namespace\__loadI328U((($l15 + 1464) & 0xFFFFFFFF))))) { goto B2814; }
if (((namespace\__loadI328U((($l9 + 148) & 0xFFFFFFFF))))) { goto B2814; }
F143::run(($l11 + 776) & 0xFFFFFFFF, $l15, $l24);
$l18 = (namespace\__loadF64($l11 + 800));
$l91 = (namespace\__loadF64($l11 + 784));
F144::run(($l11 + 776) & 0xFFFFFFFF, $l15);
$l86 = (namespace\__loadF64($l11 + 800));
$l88 = (namespace\__loadF64($l11 + 784));
$l89 = (($l18 + $l91) + $l86) + $l88;
$l4 = (($l10 - $l19) - $l8) - $l89;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B2911; }
if ((($l4 != (0.0)))) { goto B2910; }
B2911:
$l4 = 0.0;
B2910:
$l64 = ($l9 + 149) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l64)) !== 1))) { goto B2816; }
$l4 = (F554::run($l15, $l4, $l24, $l91, $l18, $l88, $l86));
goto B2815;
B2818:
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l91))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
B2817:
if (($l64)) { goto B2721; }
if (((namespace\__loadI328U((($l9 + 149) & 0xFFFFFFFF))))) { goto B2721; }
if (($l66)) { goto B2940; }
$l66 = (namespace\__loadI328U($l11 + 4262));
if ((($l66 !== 5))) { goto B2943; }
if ((((namespace\__loadI328U($l15 + 1584)) !== 4))) { goto B2940; }
B2943:
if (((((int)(($l8 > ($l19 + (0.01))))) === 0))) { goto B2721; }
if ((((($l66 + 4294967292) & 0xFFFFFFFF) < 3))) { goto B2940; }
$t729 = namespace\__loadI32((($l9 + 136) & 0xFFFFFFFF));
if (((((F2365::run($l1, $t729, 0)) & 1) === 0))) { goto B2721; }
B2940:
namespace\__storeF64($l11 + 3928, $l8);
namespace\__storeI64($l11 + 3920, 1);
$t732 = namespace\__loadI32((($l9 + 136) & 0xFFFFFFFF));
$t733 = namespace\__loadF64((($l9 + 72) & 0xFFFFFFFF));
F556::run(($l11 + 776) & 0xFFFFFFFF, $l1, $l2, $t732, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF, 1, $t733, ($l11 + 3920) & 0xFFFFFFFF);
$t734 = namespace\__loadI32($l11 + 4192);
$t735 = namespace\__loadI64($l11 + 4200);
$t736 = namespace\__loadI64($l11 + 4208);
namespace\f456($t734, $t735, $t736);
namespace\__copy($__bloodpdfEngineM, ($l11 + 4160) & 0xFFFFFFFF, ($l11 + 776) & 0xFFFFFFFF, 104);
goto B2720;
B2816:
$t737 = namespace\__loadI32((($l9 + 136) & 0xFFFFFFFF));
$l4 = (F1537::run($l1, $l2, $t737, $l15, $l4, $l24, $l91, $l18, $l88, $l86, $l8, $l19));
B2815:
$l4 = $l89 + $l4;
$t739 = namespace\__loadF64($l11 + 4176);
if (((((int)(((\abs(($l4 - $t739))) > (0.01)))) === 0))) { goto B2814; }
$l18 = (namespace\__loadF64($l11 + 4184));
if ((((namespace\__loadI328U($l64)) !== 1))) { goto B2983; }
$t744 = namespace\__loadI64($l1 + 2648);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t744 ^ \PHP_INT_MIN)))) { goto B2722; }
$t746 = namespace\__loadI32($l56);
$t748 = namespace\__loadI32((((((namespace\__loadI32($l1 + 2640)) + $l61) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1125::run(($l11 + 776) & 0xFFFFFFFF, $l1, $l2, $t746, $t748, ($l9 + 24) & 0xFFFFFFFF, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF, 1, $l4, 1, $l18);
$t749 = namespace\__loadI32($l11 + 4192);
$t750 = namespace\__loadI64($l11 + 4200);
$t751 = namespace\__loadI64($l11 + 4208);
namespace\f456($t749, $t750, $t751);
namespace\__copy($__bloodpdfEngineM, ($l11 + 4160) & 0xFFFFFFFF, ($l11 + 776) & 0xFFFFFFFF, 104);
goto B2814;
B2983:
namespace\__storeF64($l11 + 3912, $l18);
namespace\__storeI64($l11 + 3904, 1);
$t752 = namespace\__loadI32((($l9 + 136) & 0xFFFFFFFF));
F556::run(($l11 + 776) & 0xFFFFFFFF, $l1, $l2, $t752, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF, 1, $l4, ($l11 + 3904) & 0xFFFFFFFF);
$t753 = namespace\__loadI32($l11 + 4192);
$t754 = namespace\__loadI64($l11 + 4200);
$t755 = namespace\__loadI64($l11 + 4208);
namespace\f456($t753, $t754, $t755);
namespace\__copy($__bloodpdfEngineM, ($l11 + 4160) & 0xFFFFFFFF, ($l11 + 776) & 0xFFFFFFFF, 104);
B2814:
$t756 = namespace\__loadF64($l11 + 4176);
$t757 = F1534::run((int)((($l55 & 255) === 0)), (int)(($l66 === 0)), $l42, $l10, $t756, $l19, $l8, $l67, $l63);
$l18 = $l90 + $t757;
$t758 = namespace\__loadF64($l54);
$l4 = $l17 + ($l85 + $t758);
goto B2717;
B2786:
namespace\f48(269434734, 3852);
namespace\__trap();
B2725:
namespace\f48(269434734, 3844);
namespace\__trap();
B2724:
namespace\f48(269434734, 3844);
namespace\__trap();
B2723:
namespace\f48(269434734, 3839);
namespace\__trap();
B2722:
namespace\f48(269434734, 4219);
namespace\__trap();
B2721:
if (((((int)(($l8 > ($l19 + (0.01))))) === 0))) { goto B2720; }
F1522::run($l1, $l2, ($l11 + 4160) & 0xFFFFFFFF, $l8);
B2720:
if ((($l42 !== 7))) { goto B2719; }
$t761 = namespace\__loadI32($l1 + 728);
$l68 = (namespace\__loadI64($l1 + 736));
$t763 = F87::run(($l11 + 4160) & 0xFFFFFFFF, $l18, $l49, (($l68 === 0)) ? 1299392 : $t761, $l68);
$l18 = $l83 - $t763;
if ((($l4 > $l18))) { goto B2718; }
if ((($l18 != $l18))) { goto B2718; }
if ((($l4 == $l18))) { goto B3048; }
$l4 = $l18;
goto B2718;
B3048:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
goto B2718;
B2719:
$t767 = namespace\__loadF64($l11 + 4184);
$l4 = (F1534::run((int)(($l56 === 0)), (int)((($l55 & 255) === 0)), $l42, $l10, $t767, $l4, $l18, $l67, $l63));
B2718:
$l4 = $l79 + $l4;
$t769 = namespace\__loadF64($l54);
$l18 = $l17 + ($l74 + $t769);
B2717:
$t770 = namespace\__loadF64($l11 + 4160);
$t771 = namespace\__loadF64($l11 + 4168);
F113::run($l1, ($l11 + 4160) & 0xFFFFFFFF, $l18 - $t770, $l4 - $t771);
if (($l30 & 255)) { goto B3068; }
if ((($l39 === 2294967296))) { goto B3068; }
$l68 = (F148::run(($l11 + 4160) & 0xFFFFFFFF, $l50));
$l95 = (namespace\__loadI64($l1 + 4112));
if ((!(($l68 ^ \PHP_INT_MIN) < ($l95 ^ \PHP_INT_MIN)))) { goto B2715; }
$l15 = (namespace\__loadI32($l1 + 4104));
if ((((namespace\__loadI64($l1 + 4120)) !== 0))) { goto B3081; }
namespace\__store24($l11 + 776, 0, $l95, $l15);
namespace\f149(($l11 + 776) & 0xFFFFFFFF, $l95, $l95, 538869469);
$l15 = (namespace\__loadI32($l11 + 776));
$l95 = (namespace\__loadI64($l11 + 784));
namespace\__store24($l1 + 4104, (namespace\__loadI64($l11 + 792)), $l95, $l15);
B3081:
namespace\__storeI32((((($l15 + (namespace\__mul32((($l68 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF), $l39);
B3068:
$l17 = (namespace\__loadF64($l11 + 4184));
$l4 = (namespace\__loadF64((($l9 + 128) & 0xFFFFFFFF)));
if ((($l17 > $l4))) { goto B3102; }
if ((($l4 != $l4))) { goto B3102; }
if ((($l17 == $l4))) { goto B3111; }
$l17 = $l4;
goto B3102;
B3111:
$l17 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l17))[1]))))[1];
B3102:
namespace\__storeF64($l11 + 4184, $l17);
F926::run($l1, ($l11 + 4160) & 0xFFFFFFFF, $l24, $l75, $l28);
namespace\f114(($l11 + 4264) & 0xFFFFFFFF, ($l11 + 4160) & 0xFFFFFFFF);
B2716:
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
$l69 = ($l69 + 160) & 0xFFFFFFFF;
$l7 = ($l7 + 112) & 0xFFFFFFFF;
$l54 = ($l54 + 8) & 0xFFFFFFFF;
continue 1;
B2715:
break;
}
namespace\f48(269434734, 4317);
namespace\__trap();
B2678:
$l71 = ($l29) ? $l65 : $l68;
$l97 = (\is_int($v64 = $l71 + $l70) ? $v64 : namespace\__add64($l71, $l70));
if ((!(($l97 ^ \PHP_INT_MIN) < ($l95 ^ \PHP_INT_MIN)))) { goto B3134; }
$l15 = ($l54 + (namespace\__mul32((($l97 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
$l17 = (namespace\__loadF64($l15 + 96));
$l7 = (namespace\__loadI328U($l15 + 150));
$l18 = (namespace\__loadF64($l15 + 104));
$l15 = (namespace\__loadI328U($l15 + 151));
$l69 = ($l71 & 0xFFFFFFFF);
namespace\__storeF64((($l26 + (($l69 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
if ((!(($l73 ^ \PHP_INT_MIN) < ($l93 ^ \PHP_INT_MIN)))) { goto B2036; }
$t794 = namespace\__loadI64($l9 + 8);
if ((!(($l71 ^ \PHP_INT_MIN) < ($t794 ^ \PHP_INT_MIN)))) { goto B2035; }
$l18 = $l18 + (($l15) ? $l16 : (0.0));
$l17 = $l17 + (($l7) ? $l16 : (0.0));
$l15 = ((namespace\__loadI32($l9)) + ((($l69 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l15)))) { goto B3158; }
$l19 = 0.0;
goto B3157;
B3158:
$l19 = (namespace\__loadF64((($l15 + $l20) & 0xFFFFFFFF)));
B3157:
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : namespace\__add64($l68, 1));
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l4 = $l8 + ($l31 + ($l18 + (($l4 + $l17) + $l19)));
continue 1;
B3134:
break;
}
break;
}
namespace\f48(269434734, 3770);
namespace\__trap();
B2036:
namespace\f48(269434734, 3800);
namespace\__trap();
B2035:
namespace\f48(269434734, 3800);
namespace\__trap();
B2034:
namespace\f48(269434734, 3743);
namespace\__trap();
B2008:
namespace\f48(269434734, 3522);
namespace\__trap();
B1249:
if ((($l96 === 0))) { goto B1245; }
goto B1246;
B1248:
if (($l56)) { goto B1245; }
B1247:
namespace\f85($l45);
B1246:
namespace\f78(($l11 + 72) & 0xFFFFFFFF, 0, 0, 0, 112, $l96, 0, 538869469);
$l15 = (namespace\__loadI32($l11 + 72));
$l65 = (namespace\__loadI64($l11 + 88));
goto B1244;
B1245:
$l65 = 0;
$l15 = 0;
B1244:
namespace\__storeI64($l11 + 4736, $l65);
$l65 = 0;
namespace\__storeI64($l11 + 4728, 0);
namespace\__storeI32($l11 + 4724, 0);
namespace\__storeI32($l11 + 4720, $l15);
$l91 = 0.0;
$l90 = 0.0;
$l17 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l68 === $l71))) { goto B3243; }
$t805 = namespace\__loadI64($l11 + 11816);
if ((!(($l71 ^ \PHP_INT_MIN) < ($t805 ^ \PHP_INT_MIN)))) { goto B3242; }
$l69 = (namespace\__loadI32($l11 + 11808));
$l15 = ($l69 + $l7) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l15 + 150) & 0xFFFFFFFF))) !== 1))) { goto B3249; }
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
if ((($l65 === 0))) { goto B3241; }
B3249:
if ((((namespace\__loadI328U((($l15 + 151) & 0xFFFFFFFF))) !== 1))) { goto B3260; }
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
if ((($l65 === 0))) { goto B3240; }
B3260:
$l54 = ($l15 + 148) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l54)) !== 1))) { goto B3268; }
namespace\__zero24($l11 + 4696);
$t816 = namespace\__loadI64($l1 + 736);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t816 ^ \PHP_INT_MIN)))) { goto B3239; }
$t818 = namespace\__loadI64($l1 + 2648);
$l9 = (namespace\__loadI32((($l15 + 136) & 0xFFFFFFFF)));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t818 ^ \PHP_INT_MIN)))) { goto B3238; }
$t821 = namespace\__loadI32($l1 + 728);
$t823 = namespace\__loadI32((((((namespace\__loadI32($l1 + 2640)) + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1216::run(($l11 + 4696) & 0xFFFFFFFF, $l2, $l15, ($t821 + $l72) & 0xFFFFFFFF, $l12, $t823, ($l11 + 11832) & 0xFFFFFFFF);
if ((($l6 === 0))) { goto B3289; }
$l4 = (namespace\__loadF64((($l15 + 72) & 0xFFFFFFFF)));
goto B3288;
B3289:
if ((($l26 === 1))) { goto B3297; }
$l4 = $l24;
if ((($l64 === 0))) { goto B3296; }
goto B3288;
B3297:
$l4 = $l24;
if (($l30)) { goto B3288; }
B3296:
$t829 = namespace\__loadI64($l1 + 736);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t829 ^ \PHP_INT_MIN)))) { goto B3237; }
$t831 = namespace\__loadI32($l1 + 728);
F1545::run(($l11 + 776) & 0xFFFFFFFF, $l2, $l15, ($t831 + $l72) & 0xFFFFFFFF);
$l16 = $l24;
$l4 = (namespace\__loadF64($l11 + 784));
if ((($l24 < $l4))) { goto B3315; }
$l16 = $l24;
if ((($l4 != $l4))) { goto B3315; }
if ((($l24 == $l4))) { goto B3323; }
$l16 = $l4;
goto B3315;
B3323:
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | $l52)))[1];
B3315:
$l4 = (namespace\__loadF64($l11 + 776));
if ((($l4 > $l16))) { goto B3288; }
if ((($l16 != $l16))) { goto B3288; }
if ((($l4 == $l16))) { goto B3337; }
$l4 = $l16;
goto B3288;
B3337:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
B3288:
namespace\__storeI64($l11 + 792, (namespace\__loadI64($l11 + 4712)));
namespace\__storeI64($l11 + 784, (namespace\__loadI64($l11 + 4704)));
namespace\__storeI64($l11 + 776, (namespace\__loadI64($l11 + 4696)));
$l16 = 1.0;
if ((($l4 < (1.0)))) { goto B3352; }
if ((($l4 != $l4))) { goto B3352; }
$l16 = $l4;
if ((($l4 != (1.0)))) { goto B3352; }
$l16 = 1.0;
B3352:
$l19 = 0.0;
F1190::run(($l11 + 4664) & 0xFFFFFFFF, $l1, $l2, ($l11 + 776) & 0xFFFFFFFF, 0.0, 0.0, $l16, $l12);
namespace\__storeI64($l11 + 3976, 0);
namespace\__storeI64($l11 + 3984, 0);
namespace\__storeF64($l11 + 3992, $l4);
$l73 = (namespace\__loadI64($l11 + 4664));
namespace\__storeI64($l11 + 4664, 0);
namespace\__storeI64($l11 + 4640, $l73);
$l73 = (namespace\__loadI64($l11 + 4672));
namespace\__storeI64($l11 + 4672, 0);
namespace\__storeI64($l11 + 4648, $l73);
$l73 = (namespace\__loadI64($l11 + 4680));
namespace\__storeI64($l11 + 4680, 0);
namespace\__storeI64($l11 + 4656, $l73);
namespace\__storeF64($l11 + 4000, (namespace\__loadF64($l11 + 4688)));
$t850 = namespace\__loadI32((($l15 + 140) & 0xFFFFFFFF));
F146::run(($l11 + 4056) & 0xFFFFFFFF, 14, ($l11 + 3976) & 0xFFFFFFFF, $t850, 0, 0, 0, ($l11 + 4640) & 0xFFFFFFFF);
goto B3223;
B3268:
$l9 = (namespace\__loadI32((($l15 + 140) & 0xFFFFFFFF)));
$l73 = $l9;
$l70 = (namespace\__loadI64($l1 + 736));
$l42 = ($l15 + 149) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l42)))) { goto B3224; }
if (($l6)) { goto B3395; }
if (((($l73 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B3394; }
namespace\f48(269434734, 2614);
namespace\__trap();
B3395:
if ((!(($l73 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B3236; }
$l19 = 0.0;
$l73 = 0;
$l9 = ((namespace\__loadI32($l1 + 728)) + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t859 = namespace\__loadI328U($l9 + 3074);
if ((((((int)((((F650::run($l36, $t859)) & 255) < 2))) & $l66) === 0))) { goto B3226; }
if (((namespace\__loadI328U((($l9 + 1488) & 0xFFFFFFFF))))) { goto B3226; }
if ((((namespace\__loadI328U((($l9 + 1608) & 0xFFFFFFFF))) === 0))) { goto B3226; }
$l4 = 0.0;
if ((((namespace\__loadI328U((($l9 + 1656) & 0xFFFFFFFF))) === 0))) { goto B3225; }
F551::run(($l11 + 776) & 0xFFFFFFFF, $l9, $l24);
F143::run(($l11 + 584) & 0xFFFFFFFF, $l9, $l24);
$l16 = (namespace\__loadF64($l11 + 600));
$l18 = (namespace\__loadF64($l11 + 584));
F144::run(($l11 + 584) & 0xFFFFFFFF, $l9);
$t870 = namespace\__loadF64($l11 + 776);
$t871 = namespace\__loadF64($l11 + 792);
$l8 = (namespace\__loadF64($l11 + 584));
$l75 = (namespace\__loadF64($l11 + 600));
$l79 = (($l18 + $l16) + $l8) + $l75;
$l4 = (($l99 - $t870) - $t871) - $l79;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B3431; }
if ((($l4 != (0.0)))) { goto B3430; }
B3431:
$l4 = 0.0;
B3430:
$t876 = F1124::run($l9, $l4, $l99, $l18, $l16, $l8, $l75);
$l4 = $l79 + $t876;
$l73 = 1;
goto B3225;
B3394:
$l18 = 0.0;
$l45 = 0;
$l9 = ((namespace\__loadI32($l1 + 728)) + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l9 + 1464) & 0xFFFFFFFF))))) { goto B3232; }
$t880 = namespace\__loadI328U($l9 + 3074);
$l39 = (F650::run($l36, $t880));
F551::run(($l11 + 776) & 0xFFFFFFFF, $l9, $l24);
$l4 = (namespace\__loadF64($l11 + 800));
$l16 = (namespace\__loadF64($l11 + 784));
F143::run(($l11 + 4592) & 0xFFFFFFFF, $l9, $l24);
F144::run(($l11 + 4560) & 0xFFFFFFFF, $l9);
$l8 = (namespace\__loadF64($l11 + 4616));
$l75 = (namespace\__loadF64($l11 + 4600));
$l79 = (namespace\__loadF64($l11 + 4584));
$l78 = (namespace\__loadF64($l11 + 4568));
$l19 = (($l8 + $l75) + $l79) + $l78;
$l39 = $l39 & 255;
if ((($l39 === 1))) { goto B3478; }
if (((($l30 & ((int)(($l39 === 0)))) === 0))) { goto B3234; }
goto B3235;
B3478:
if (($l30)) { goto B3235; }
goto B3234;
B3243:
if ((($l6 === 0))) { goto B3490; }
if ((($l90 > (0.0)))) { goto B3493; }
if (((((int)(($l91 > (0.0)))) === 0))) { goto B3490; }
B3493:
$l4 = $l91 + $l90;
if ((($l17 > $l4))) { goto B3490; }
if ((($l4 != $l4))) { goto B3490; }
if ((($l17 == $l4))) { goto B3504; }
$l17 = $l4;
goto B3490;
B3504:
$l17 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l17))[1]))))[1];
B3490:
$l15 = (namespace\f74(($l11 + 4840) & 0xFFFFFFFF, 24, 538869469));
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l11 + 4736)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l11 + 4728)));
namespace\__storeI64($l15, (namespace\__loadI64($l11 + 4720)));
F949::run(($l11 + 4816) & 0xFFFFFFFF, $l17);
F949::run(($l11 + 4792) & 0xFFFFFFFF, $l90);
F949::run(($l11 + 4768) & 0xFFFFFFFF, $l10);
F802::run(($l11 + 4744) & 0xFFFFFFFF, $l65);
continue 2;
B3242:
namespace\f48(269434734, 2255);
namespace\__trap();
B3241:
namespace\f45(269434734, 2266);
namespace\__trap();
B3240:
namespace\f45(269434734, 2275);
namespace\__trap();
B3239:
namespace\f48(269434734, 2291);
namespace\__trap();
B3238:
namespace\f48(269434734, 2299);
namespace\__trap();
B3237:
namespace\f48(269434734, 2321);
namespace\__trap();
B3236:
namespace\f48(269434734, 2520);
namespace\__trap();
B3235:
if ((((namespace\__loadI328U((($l9 + 1680) & 0xFFFFFFFF))) === 0))) { goto B3234; }
if ((((namespace\__loadI328U((($l9 + 1632) & 0xFFFFFFFF))) === 0))) { goto B3234; }
$l18 = (($l24 - $l4) - $l16) - $l19;
if (((((int)(($l18 >= (0.0)))) === 0))) { goto B3554; }
if ((($l18 != (0.0)))) { goto B3553; }
B3554:
$l18 = 0.0;
B3553:
$t907 = namespace\__loadI32((($l15 + 136) & 0xFFFFFFFF));
$t908 = F1537::run($l1, $l2, $t907, $l9, $l18, $l24, $l75, $l8, $l78, $l79, $l16, $l4);
$l18 = $l19 + $t908;
goto B3233;
B3234:
$l55 = ($l15 + 136) & 0xFFFFFFFF;
$l39 = (namespace\__loadI32($l55));
if (((F528::run($l20, $l39, 1234088)) & 1)) { goto B3232; }
$t912 = namespace\__loadI64($l1 + 2648);
if ((!(($l39 ^ \PHP_INT_MIN) < ($t912 ^ \PHP_INT_MIN)))) { goto B3231; }
$l56 = ((namespace\__loadI32($l1 + 2640)) + ((($l39 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l56 + 26)) !== 1))) { goto B3577; }
$l56 = (namespace\__loadI328U($l56 + 27));
F872::run(($l11 + 48) & 0xFFFFFFFF, $l20, $l39);
$l73 = (namespace\__loadI64($l11 + 64));
namespace\__storeI64($l11 + 600, $l73);
namespace\__storeI64($l11 + 592, (namespace\__loadI64($l11 + 56)));
namespace\__storeI64($l11 + 584, (namespace\__loadI64($l11 + 48)));
$l56 = (F1229::run(($l11 + 584) & 0xFFFFFFFF, $l56));
if ((($l73 < 1))) { goto B3595; }
namespace\f64(($l11 + 584) & 0xFFFFFFFF);
B3595:
if (((($l56 & 1) === 0))) { goto B3577; }
F1390::run(($l11 + 776) & 0xFFFFFFFF, $l20, $l39, 0);
if ((((namespace\__loadI328U($l11 + 3306)) !== 1))) { goto B3603; }
if (((namespace\__loadI328U($l11 + 3304)) & 1)) { goto B3603; }
$l39 = (namespace\__loadI328U($l11 + 3305));
F1391::run(($l11 + 776) & 0xFFFFFFFF);
if (($l39)) { goto B3577; }
if (((namespace\__loadI328U((($l9 + 1488) & 0xFFFFFFFF))))) { goto B3577; }
if (((((int)(((namespace\__loadF64($l9 + 2928)) <= (0.001)))) === 0))) { goto B3577; }
goto B3232;
B3603:
F1391::run(($l11 + 776) & 0xFFFFFFFF);
B3577:
if (((((int)(((namespace\__loadF64($l9 + 2928)) > (0.001)))) === 0))) { goto B3626; }
$l18 = (namespace\__loadF64((($l15 + 72) & 0xFFFFFFFF)));
if (((namespace\__loadI328U($l9 + 3037)))) { goto B3632; }
$t939 = namespace\__loadF64($l11 + 4592);
$t940 = namespace\__loadF64($l11 + 4608);
$t941 = namespace\__loadF64($l11 + 4560);
$t942 = namespace\__loadF64($l11 + 4576);
$l18 = ((($l18 - $t939) - $t940) - $t941) - $t942;
if (((((int)(($l18 >= (0.0)))) === 0))) { goto B3636; }
if ((($l18 != (0.0)))) { goto B3632; }
B3636:
$l18 = 0.0;
B3632:
$t945 = namespace\__loadI32($l55);
$t946 = F1041::run($l9, $l18, ($l11 + 4592) & 0xFFFFFFFF, ($l11 + 4560) & 0xFFFFFFFF);
$l4 = (F1537::run($l1, $l2, $t945, $l9, $t946, $l24, $l75, $l8, $l78, $l79, $l16, $l4));
goto B3625;
B3626:
$t948 = namespace\__loadI32($l55);
F943::run(($l11 + 776) & 0xFFFFFFFF, $l1, $l2, $t948, 0);
$l86 = 0.0;
$l88 = 0.0;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B3659; }
$l88 = $l4;
if ((($l4 != (0.0)))) { goto B3659; }
$l88 = 0.0;
B3659:
if (((((int)(($l16 >= (0.0)))) === 0))) { goto B3667; }
$l86 = $l16;
if ((($l16 != (0.0)))) { goto B3667; }
$l86 = 0.0;
B3667:
$l18 = 0.0;
$t953 = namespace\__loadF64($l11 + 784);
$l86 = $l88 + $l86;
$l88 = $t953 - $l86;
if (((((int)(($l88 >= (0.0)))) === 0))) { goto B3676; }
$l18 = $l88;
if ((($l88 != (0.0)))) { goto B3676; }
$l18 = 0.0;
B3676:
$l86 = $l24 - $l86;
if (((((int)(($l86 >= (0.0)))) === 0))) { goto B3688; }
if ((($l86 != (0.0)))) { goto B3687; }
B3688:
$l86 = 0.0;
B3687:
if ((($l18 < $l86))) { goto B3697; }
if ((($l18 == $l86))) { goto B3700; }
$l18 = $l86;
goto B3697;
B3700:
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l86))[1]) | (\unpack('q', \pack('e', $l18))[1]))))[1];
B3697:
$l45 = (namespace\__loadI32($l55));
$l18 = $l18 - $l19;
if (((((int)(($l18 >= (0.0)))) === 0))) { goto B3711; }
if ((($l18 != (0.0)))) { goto B3710; }
B3711:
$l18 = 0.0;
B3710:
$l4 = (F1537::run($l1, $l2, $l45, $l9, $l18, $l24, $l75, $l8, $l78, $l79, $l16, $l4));
B3625:
$l18 = $l19 + $l4;
B3233:
$l45 = 1;
B3232:
$l39 = ($l69 + (namespace\__mul32((($l71 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
namespace\f552(($l11 + 32) & 0xFFFFFFFF, ($l9 + 2024) & 0xFFFFFFFF, $l27);
if ((((namespace\__loadI64($l11 + 32)) !== 0))) { goto B3230; }
$l55 = ($l15 + 72) & 0xFFFFFFFF;
$t966 = namespace\__loadF64($l55);
$t967 = namespace\__loadF64((($l15 + 56) & 0xFFFFFFFF));
if ((((\abs(($t966 - $t967))) > (0.001)))) { goto B3230; }
if ((((namespace\__loadF64((($l15 + 112) & 0xFFFFFFFF))) > (0.0)))) { goto B3737; }
if ((((namespace\__loadF64((($l15 + 120) & 0xFFFFFFFF))) > (0.0)))) { goto B3737; }
if ((((namespace\__loadI328U($l9 + 1584)) === 4))) { goto B3744; }
$t975 = namespace\__loadI32((($l15 + 136) & 0xFFFFFFFF));
if (((F2046::run($l1, $t975, 0)) & 1)) { goto B3737; }
B3744:
$l69 = (namespace\__loadI32($l1 + 4668));
$l56 = (namespace\__loadI32((($l15 + 136) & 0xFFFFFFFF)));
namespace\__storeI32($l1 + 4668, $l56);
$l39 = ($l39 + 136) & 0xFFFFFFFF;
goto B3228;
B3737:
$l69 = (namespace\__loadI32($l1 + 4668));
$l39 = ($l15 + 136) & 0xFFFFFFFF;
$l56 = (namespace\__loadI32($l39));
namespace\__storeI32($l1 + 4668, $l56);
if ((($l22 === 0))) { goto B3228; }
goto B3229;
B3231:
namespace\f48(1303717084, 1);
namespace\__trap();
B3230:
$l69 = (namespace\__loadI32($l1 + 4668));
namespace\__storeI32($l1 + 4668, (namespace\__loadI32((($l15 + 136) & 0xFFFFFFFF))));
$l39 = ($l39 + 136) & 0xFFFFFFFF;
B3229:
F143::run(($l11 + 4528) & 0xFFFFFFFF, $l9, $l24);
F144::run(($l11 + 4496) & 0xFFFFFFFF, $l9);
$l42 = ($l15 + 72) & 0xFFFFFFFF;
$l4 = (namespace\__loadF64($l42));
if (((namespace\__loadI328U($l9 + 3037)))) { goto B3785; }
$t988 = namespace\__loadF64($l11 + 4528);
$t989 = namespace\__loadF64($l11 + 4544);
$t990 = namespace\__loadF64($l11 + 4496);
$t991 = namespace\__loadF64($l11 + 4512);
$l4 = ((($l4 - $t988) - $t989) - $t990) - $t991;
B3785:
$l54 = (F2111::run($l1, $l15, $l27));
$l9 = (namespace\__loadI32($l39));
if (((($l54 & 1) === 0))) { goto B3799; }
namespace\__storeI64($l11 + 3960, 1);
namespace\__storeI64($l11 + 3968, (namespace\__loadI64((($l15 + 56) & 0xFFFFFFFF))));
F556::run(($l11 + 4392) & 0xFFFFFFFF, $l1, $l2, $l9, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF, $l45, $l18, ($l11 + 3960) & 0xFFFFFFFF);
$l4 = (namespace\__loadF64($l11 + 4416));
namespace\__storeF64($l11 + 4416, (namespace\__loadF64($l42)));
$l9 = (namespace\__loadI328U($l11 + 4494));
namespace\__copy($__bloodpdfEngineM, ($l11 + 4056) & 0xFFFFFFFF, ($l11 + 4392) & 0xFFFFFFFF, 104);
$l19 = ($l9) ? $l4 : (0.0);
goto B3227;
B3799:
$l19 = 0.0;
$l16 = 0.0;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B3818; }
$l16 = $l4;
if ((($l4 != (0.0)))) { goto B3818; }
$l16 = 0.0;
B3818:
namespace\__storeI328($l11 + 3952, 1);
namespace\__storeI64($l11 + 3944, 0);
namespace\__storeF64($l11 + 3936, $l16);
F917::run(($l11 + 4056) & 0xFFFFFFFF, $l1, $l2, $l9, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF, $l45, $l18, ($l11 + 3936) & 0xFFFFFFFF);
goto B3227;
B3228:
F298::run(($l11 + 4288) & 0xFFFFFFFF, $l1, $l2, $l56, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF, $l45, $l18);
$l19 = 0.0;
if (((((int)(($l27 < (0.0)))) === 0))) { goto B3834; }
if (((namespace\__loadI328U((($l15 + 153) & 0xFFFFFFFF))))) { goto B3834; }
if (((namespace\__loadI328U($l42)))) { goto B3834; }
if (((namespace\__loadI328U($l54)))) { goto B3834; }
$l4 = (namespace\__loadF64($l11 + 4312));
$t1009 = namespace\__loadF64($l55);
if (((((int)(($l4 > ($t1009 + (0.01))))) === 0))) { goto B3834; }
$t1011 = namespace\__loadI32($l39);
if (((((F2046::run($l1, $t1011, 0)) & 1) === 0))) { goto B3834; }
namespace\__storeF64($l11 + 4312, (namespace\__loadF64($l55)));
$l19 = $l4;
B3834:
namespace\__copy($__bloodpdfEngineM, ($l11 + 4056) & 0xFFFFFFFF, ($l11 + 4288) & 0xFFFFFFFF, 104);
B3227:
namespace\__storeI32($l1 + 4668, $l69);
goto B3223;
B3226:
$l4 = 0.0;
B3225:
namespace\__storeF64($l11 + 4632, $l4);
namespace\__storeI64($l11 + 4624, $l73);
$t1015 = namespace\__loadI32((($l15 + 136) & 0xFFFFFFFF));
$t1016 = namespace\__loadF64((($l15 + 72) & 0xFFFFFFFF));
F556::run(($l11 + 4056) & 0xFFFFFFFF, $l1, $l2, $t1015, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF, 1, $t1016, ($l11 + 4624) & 0xFFFFFFFF);
goto B3223;
B3224:
if ((!(($l73 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B3877; }
$l69 = ((namespace\__loadI32($l1 + 728)) + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t1019 = namespace\__loadI328U($l69 + 3074);
$l54 = (F650::run($l36, $t1019)) & 255;
if ((($l6 === 0))) { goto B3887; }
$l19 = 0.0;
$l45 = 0;
if ((((int)(($l54 < 2))) & $l66)) { goto B3886; }
goto B3874;
B3887:
$l19 = 0.0;
$l45 = 0;
if ((((namespace\__loadI328U((($l69 + 1464) & 0xFFFFFFFF))) === 0))) { goto B3885; }
goto B3876;
B3886:
if (((namespace\__loadI328U((($l69 + 1488) & 0xFFFFFFFF))))) { goto B3874; }
if ((((namespace\__loadI328U((($l69 + 1608) & 0xFFFFFFFF))) === 0))) { goto B3874; }
$l4 = 0.0;
if ((((namespace\__loadI328U((($l69 + 1656) & 0xFFFFFFFF))) === 0))) { goto B3873; }
F551::run(($l11 + 776) & 0xFFFFFFFF, $l69, $l24);
F143::run(($l11 + 584) & 0xFFFFFFFF, $l69, $l24);
$l16 = (namespace\__loadF64($l11 + 600));
$l18 = (namespace\__loadF64($l11 + 584));
F144::run(($l11 + 584) & 0xFFFFFFFF, $l69);
$t1033 = namespace\__loadF64($l11 + 776);
$t1034 = namespace\__loadF64($l11 + 792);
$l8 = (namespace\__loadF64($l11 + 584));
$l75 = (namespace\__loadF64($l11 + 600));
$l79 = (($l18 + $l16) + $l8) + $l75;
$l4 = (($l99 - $t1033) - $t1034) - $l79;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B3921; }
if ((($l4 != (0.0)))) { goto B3920; }
B3921:
$l4 = 0.0;
B3920:
$t1039 = F1124::run($l69, $l4, $l99, $l18, $l16, $l8, $l75);
$l4 = $l79 + $t1039;
$l45 = 1;
goto B3873;
B3885:
if ((($l54 === 1))) { goto B3943; }
if (((($l30 & ((int)(($l54 === 0)))) === 0))) { goto B3876; }
goto B3942;
B3943:
if ((($l30 === 0))) { goto B3876; }
B3942:
if ((((namespace\__loadI328U((($l69 + 1680) & 0xFFFFFFFF))) === 0))) { goto B3876; }
$l4 = 0.0;
if ((((namespace\__loadI328U((($l69 + 1632) & 0xFFFFFFFF))) === 0))) { goto B3875; }
F551::run(($l11 + 776) & 0xFFFFFFFF, $l69, $l24);
$l4 = 0.0;
$l45 = 1;
$t1047 = namespace\__loadF64($l11 + 800);
$t1048 = namespace\__loadF64($l11 + 784);
$l16 = ($l24 - $t1047) - $t1048;
if (((((int)(($l16 >= (0.0)))) === 0))) { goto B3875; }
if ((($l16 == (0.0)))) { goto B3875; }
$l4 = $l16;
goto B3875;
B3877:
namespace\f48(269434734, 2367);
namespace\__trap();
B3876:
$l4 = 0.0;
B3875:
$t1051 = namespace\__loadI32((($l15 + 136) & 0xFFFFFFFF));
$t1052 = namespace\__loadF64((($l15 + 72) & 0xFFFFFFFF));
F1536::run(($l11 + 4056) & 0xFFFFFFFF, $l1, $l2, $l9, $t1051, ($l15 + 24) & 0xFFFFFFFF, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF, $l45, $l4, 1, $t1052);
goto B3223;
B3874:
$l4 = 0.0;
B3873:
$t1053 = namespace\__loadI32((($l15 + 136) & 0xFFFFFFFF));
$t1054 = namespace\__loadF64((($l15 + 72) & 0xFFFFFFFF));
F1536::run(($l11 + 4056) & 0xFFFFFFFF, $l1, $l2, $l9, $t1053, ($l15 + 24) & 0xFFFFFFFF, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF, 1, $t1054, $l45, $l4);
B3223:
$l18 = (namespace\__loadF64($l11 + 4080));
$l16 = (namespace\__loadF64($l11 + 4072));
$t1057 = namespace\__loadI32($l11 + 4144);
F111::run(($l11 + 776) & 0xFFFFFFFF, $t1057, $l53);
$l75 = (namespace\__loadF64($l11 + 776));
$l79 = (namespace\__loadF64($l11 + 792));
$t1060 = namespace\__loadF64($l11 + 800);
$t1061 = namespace\__loadF64($l11 + 784);
$l4 = ($l6) ? (($l18 + $l75) + $l79) : (($l16 + $t1060) + $t1061);
if ((($l17 > $l4))) { goto B3996; }
if ((($l4 != $l4))) { goto B3996; }
$l8 = $l4;
if ((($l17 != $l4))) { goto B3995; }
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l17))[1]))))[1];
goto B3995;
B3996:
$l8 = $l17;
B3995:
if (($l6)) { goto B4017; }
$l16 = $l18;
goto B4016;
B4017:
$l73 = (namespace\__loadI64($l1 + 736));
$l9 = (namespace\__loadI32((($l15 + 140) & 0xFFFFFFFF)));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B4025; }
$l69 = (namespace\__loadI32($l1 + 728));
$l9 = ($l69 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t1070 = namespace\__loadI328U($l9 + 3074);
if (((((F650::run($l36, $t1070)) & 255) !== 7))) { goto B4016; }
if ((((namespace\__loadI328U((($l9 + 1608) & 0xFFFFFFFF))) === 0))) { goto B4016; }
if ((((namespace\__loadI328U((($l9 + 1656) & 0xFFFFFFFF))) === 0))) { goto B4016; }
$l17 = (F87::run(($l11 + 4056) & 0xFFFFFFFF, $l79, $l49, $l69, $l73)) + $l75;
if ((($l90 > $l17))) { goto B4024; }
if ((($l17 != $l17))) { goto B4024; }
$l18 = $l17;
if ((($l90 != $l17))) { goto B4023; }
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l90))[1]))))[1];
goto B4023;
B4025:
namespace\f48(269434734, 3042);
namespace\__trap();
B4024:
$l18 = $l90;
B4023:
$l4 = $l4 - $l17;
if ((($l91 > $l4))) { goto B4062; }
if ((($l4 != $l4))) { goto B4062; }
if ((($l91 == $l4))) { goto B4068; }
$l91 = $l4;
goto B4062;
B4068:
$l91 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l91))[1]))))[1];
B4062:
$l90 = $l18;
B4016:
$l4 = (namespace\__loadF64((($l15 + 96) & 0xFFFFFFFF))) + ($l10 + $l16);
$l16 = (namespace\__loadF64((($l15 + 104) & 0xFFFFFFFF)));
if (((((int)(($l19 > (0.0)))) === 0))) { goto B4082; }
namespace\__storeF64((((((namespace\__loadI32($l11 + 11808)) + $l7) & 0xFFFFFFFF) + 128) & 0xFFFFFFFF), $l19);
B4082:
$l10 = $l16 + $l4;
$l15 = (namespace\f255(($l11 + 4720) & 0xFFFFFFFF, 112, 538869469));
namespace\__copy($__bloodpdfEngineM, ($l15 + 8) & 0xFFFFFFFF, ($l11 + 4056) & 0xFFFFFFFF, 104);
namespace\__storeI328($l15, 1);
$t1089 = namespace\__loadI64($l11 + 4728);
namespace\__storeI64($l11 + 4728, (\is_int($v64 = $t1089 + 1) ? $v64 : namespace\__add64($t1089, 1)));
$l71 = (\is_int($v64 = $l71 + 1) ? $v64 : namespace\__add64($l71, 1));
$l7 = ($l7 + 160) & 0xFFFFFFFF;
$l17 = $l8;
continue 1;
}
break;
}
B956:
$l71 = (\is_int($v64 = $l71 + -1) ? $v64 : namespace\__add64($l71, -1));
$l54 = ($l54 + 160) & 0xFFFFFFFF;
continue 1;
}
B353:
namespace\f48(269434734, 453);
namespace\__trap();
B352:
namespace\f48(269434734, 440);
namespace\__trap();
B351:
namespace\f45(269434734, 400);
namespace\__trap();
B350:
namespace\f48(269434734, 311);
namespace\__trap();
B349:
namespace\f854(($l11 + 5288) & 0xFFFFFFFF);
$l72 = 0;
$l98 = 0;
$l16 = $l10;
goto B346;
B348:
namespace\f854(($l11 + 5288) & 0xFFFFFFFF);
B347:
$l72 = 0;
$l16 = (F2112::run($l1, $l2, $l9, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF));
B346:
$t1091 = namespace\__loadI64($l1 + 736);
if ((!(($l68 ^ \PHP_INT_MIN) < ($t1091 ^ \PHP_INT_MIN)))) { goto B4134; }
$l69 = ((namespace\__loadI32($l1 + 728)) + $l69) & 0xFFFFFFFF;
if ((($l71 === 1))) { goto B4141; }
F1524::run(($l11 + 328) & 0xFFFFFFFF, $l69, $l16 - $l10, $l27, $l10);
$l18 = $l16;
if ((((namespace\__loadI64($l11 + 328)) !== 1))) { goto B4140; }
$l95 = (namespace\__loadI64($l11 + 336));
B4141:
$t1099 = F1191::run((namespace\__loadI328U((($l69 + 3037) & 0xFFFFFFFF))), \unpack('e', \pack('q', $l95))[1], $l81, $l82, $l83, $l84);
$l18 = $l10 + $t1099;
B4140:
$l19 = $l16;
if (((($l94 & 255) === 9))) { goto B4157; }
$l19 = $l18;
if ((($l93 !== 1))) { goto B4157; }
$t1103 = F1191::run((namespace\__loadI328U((($l69 + 3037) & 0xFFFFFFFF))), $l4, $l81, $l82, $l83, $l84);
$l19 = $l10 + $t1103;
B4157:
$l4 = $l10;
if ((($l98 === 0))) { goto B4132; }
if ((($l16 < $l18))) { goto B4133; }
if ((($l18 != $l18))) { goto B4133; }
if ((($l16 == $l18))) { goto B4174; }
$l4 = $l18;
goto B4132;
B4174:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) | (\unpack('q', \pack('e', $l16))[1]))))[1];
goto B4132;
B4134:
namespace\f48(269434734, 1158);
namespace\__trap();
B4133:
$l4 = $l16;
B4132:
$l16 = \unpack('e', \pack('q', $l97))[1];
if ((($l73 !== 1))) { goto B4194; }
$l4 = \unpack('e', \pack('q', $l96))[1];
if (((($l92 & 255) === 0))) { goto B4193; }
if ((($l10 < $l4))) { goto B4194; }
if ((($l10 != $l10))) { goto B4194; }
$l94 = (int)(($l10 != $l4));
$l4 = $l10;
if (($l94)) { goto B4194; }
$l4 = \unpack('e', \pack('q', ($l96 & (\unpack('q', \pack('e', $l10))[1]))))[1];
B4194:
if ((($l70 === 1))) { goto B4192; }
goto B4190;
B4193:
$l4 = $l10 + $l4;
if ((($l70 !== 1))) { goto B4190; }
goto B4191;
B4192:
if (((($l92 & 255) === 0))) { goto B4191; }
if ((($l10 < $l16))) { goto B4189; }
if ((($l10 != $l10))) { goto B4189; }
if ((($l10 == $l16))) { goto B4225; }
$l16 = $l10;
goto B4189;
B4225:
$l16 = \unpack('e', \pack('q', ($l97 & (\unpack('q', \pack('e', $l10))[1]))))[1];
goto B4189;
B4191:
$l16 = $l10 + $l16;
goto B4189;
B4190:
$l16 = 1000000000.0;
B4189:
if (((namespace\__loadI328U((($l69 + 1560) & 0xFFFFFFFF))))) { goto B4239; }
if ((($l4 < $l16))) { goto B4239; }
if ((($l16 != $l16))) { goto B4239; }
if ((($l4 == $l16))) { goto B4247; }
$l18 = $l10;
goto B343;
B4247:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) | (\unpack('q', \pack('e', $l4))[1]))))[1];
B4239:
$l18 = $l10;
goto B341;
B345:
F1629::run(($l11 + 5080) & 0xFFFFFFFF, $l1, $l2, $l9, 0, 1);
B344:
$l4 = $l4 + $l90;
F551::run(($l11 + 776) & 0xFFFFFFFF, ($l11 + 5288) & 0xFFFFFFFF, 0.0);
$l19 = 0.0;
$l16 = (namespace\__loadF64($l11 + 800));
if (((((int)(($l16 >= (0.0)))) === 0))) { goto B4263; }
$l19 = $l16;
if ((($l16 != (0.0)))) { goto B4263; }
$l19 = 0.0;
B4263:
$l18 = $l4 + $l91;
$l4 = (namespace\__loadF64($l11 + 784));
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B4275; }
if ((($l4 != (0.0)))) { goto B4274; }
B4275:
$l4 = 0.0;
B4274:
$l16 = $l18;
$t1130 = namespace\__loadF64($l11 + 5080);
$l19 = $l19 + $l4;
$l4 = $t1130 - $l19;
if ((($l18 > $l4))) { goto B4286; }
$l16 = $l18;
if ((($l4 != $l4))) { goto B4286; }
if ((($l18 == $l4))) { goto B4295; }
$l16 = $l4;
goto B4286;
B4295:
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l18))[1]))))[1];
B4286:
$l4 = $l16;
$l19 = (namespace\__loadF64($l11 + 5088)) - $l19;
if ((($l16 > $l19))) { goto B4304; }
$l4 = $l16;
if ((($l19 != $l19))) { goto B4304; }
if ((($l16 == $l19))) { goto B4312; }
$l4 = $l19;
goto B4304;
B4312:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
B4304:
$t1138 = namespace\__loadI32($l11 + 7240);
$t1139 = namespace\__loadI64($l11 + 7248);
$t1140 = namespace\__loadI3216U($l11 + 8300);
$t1141 = namespace\__loadI328U($l11 + 8337);
$l69 = (F1176::run($l2, $t1138, $t1139, $t1140, $t1141, 100.0));
if ((($l69 < 14))) { goto B4320; }
$t1144 = namespace\__loadI64($l2 + 32);
if ((!namespace\__ltu64(((($l69 + 4294967282) & 0xFFFFFFFF)), $t1144))) { goto B4320; }
$l4 = (($l4 <= (0.0))) ? $l4 : ((\ceil((($l4 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
B4320:
$l98 = 0;
$l99 = 0.0;
$l69 = (int)(((namespace\__loadF64($l11 + 8216)) > (0.001)));
if ((($l69 === 0))) { goto B4337; }
namespace\f552(($l11 + 312) & 0xFFFFFFFF, $l63, $l27);
if ((((namespace\__loadI64($l11 + 312)) !== 1))) { goto B4344; }
$l94 = (namespace\__loadI328U($l11 + 8325));
$t1151 = namespace\__loadI64($l11 + 320);
$t1152 = F1191::run($l94, \unpack('e', \pack('q', $t1151))[1], $l81, $l82, $l83, $l84);
$l19 = (F1124::run(($l11 + 5288) & 0xFFFFFFFF, $t1152, $l27, $l81, $l82, $l83, $l84));
goto B4343;
B4344:
if ((($l51 === 0))) { goto B4337; }
$t1155 = namespace\__loadI328U($l11 + 8362);
if (((((F650::run($l36, $t1155)) & 255) > 1))) { goto B4337; }
if ((((namespace\__loadI328U($l11 + 6896)) === 0))) { goto B4337; }
$l19 = $l4;
if (((((namespace\__loadI328U($l11 + 6944)) & 255) === 0))) { goto B4336; }
$l19 = (($l25 - $l78) - $l74) - $l10;
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B4370; }
if ((($l19 != (0.0)))) { goto B4369; }
B4370:
$l19 = 0.0;
B4369:
$l19 = (F1124::run(($l11 + 5288) & 0xFFFFFFFF, $l19, $l25, $l81, $l82, $l83, $l84));
$l94 = (namespace\__loadI328U($l11 + 8325));
B4343:
$l98 = 1;
$t1166 = F1041::run(($l11 + 5288) & 0xFFFFFFFF, ($l94 & 255) ? ($l10 + $l19) : $l19, ($l11 + 5256) & 0xFFFFFFFF, ($l11 + 5224) & 0xFFFFFFFF);
$l99 = $l18 + $t1166;
$l19 = $l99;
goto B4336;
B4337:
$l19 = $l4;
B4336:
if ((((namespace\__loadI328U($l11 + 7328)) === 9))) { goto B4392; }
F1637::run(($l11 + 296) & 0xFFFFFFFF, $l1, $l2, $l9, ($l11 + 5288) & 0xFFFFFFFF, $l64, $l24, $l89, $l88, $l91, $l90, $l75, $l79);
if ((((namespace\__loadI64($l11 + 296)) !== 1))) { goto B4397; }
$t1171 = namespace\__loadI64($l11 + 304);
$l19 = (F662::run($l18 + (\unpack('e', \pack('q', $t1171))[1])));
goto B4392;
B4397:
F1637::run(($l11 + 280) & 0xFFFFFFFF, $l1, $l2, $l9, ($l11 + 5288) & 0xFFFFFFFF, $l60, $l24, $l89, $l88, $l91, $l90, $l75, $l79);
if ((((namespace\__loadI64($l11 + 280)) !== 1))) { goto B4407; }
$t1175 = namespace\__loadI64($l11 + 288);
$l19 = (F662::run($l18 + (\unpack('e', \pack('q', $t1175))[1])));
goto B4392;
B4407:
$l19 = $l99;
if (($l98)) { goto B4392; }
$l94 = (F1374::run($l2, ($l11 + 5288) & 0xFFFFFFFF));
$l10 = $l4 - $l18;
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B4422; }
if ((($l10 != (0.0)))) { goto B4421; }
B4422:
$l10 = 0.0;
B4421:
if ((($l94 < 14))) { goto B4431; }
$t1182 = namespace\__loadI64($l2 + 32);
if ((!namespace\__ltu64(((($l94 + 4294967282) & 0xFFFFFFFF)), $t1182))) { goto B4431; }
$l19 = $l4;
if (((((int)(($l10 > (0.0)))) === 0))) { goto B4392; }
$l19 = $l18 + ((\ceil((($l10 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
goto B4392;
B4431:
$l19 = $l4;
B4392:
F1637::run(($l11 + 264) & 0xFFFFFFFF, $l1, $l2, $l9, ($l11 + 5288) & 0xFFFFFFFF, $l58, $l24, $l89, $l88, $l91, $l90, $l75, $l79);
$l4 = (namespace\__loadF64($l11 + 272));
$l68 = (namespace\__loadI64($l11 + 264));
F1637::run(($l11 + 248) & 0xFFFFFFFF, $l1, $l2, $l9, ($l11 + 5288) & 0xFFFFFFFF, $l57, $l24, $l89, $l88, $l91, $l90, $l75, $l79);
$l94 = (int)(($l68 === 1));
$l10 = $l18 + $l4;
if ((((namespace\__loadI64($l11 + 248)) !== 1))) { goto B4454; }
$l4 = (namespace\__loadF64($l11 + 256));
if ((($l71 < 1))) { goto B4460; }
namespace\f64(($l11 + 8416) & 0xFFFFFFFF);
B4460:
$l4 = $l18 + $l4;
goto B4453;
B4454:
if (((((F922::run(($l11 + 5288) & 0xFFFFFFFF)) & 1) === 0))) { goto B4468; }
$l4 = $l18;
if ((($l71 < 1))) { goto B4453; }
namespace\f64(($l11 + 8416) & 0xFFFFFFFF);
$l4 = $l18;
goto B4453;
B4468:
$l72 = (F1229::run(($l11 + 8416) & 0xFFFFFFFF, $l72));
if ((($l71 < 1))) { goto B4481; }
namespace\f64(($l11 + 8416) & 0xFFFFFFFF);
B4481:
$l4 = $l18;
$t1196 = namespace\__loadI328U($l11 + 8326);
if (($l72 & ((int)(($t1196 !== 0))))) { goto B4453; }
F1637::run(($l11 + 232) & 0xFFFFFFFF, $l1, $l2, $l9, ($l11 + 5288) & 0xFFFFFFFF, $l60, $l24, $l89, $l88, $l91, $l90, $l75, $l79);
if ((((namespace\__loadI64($l11 + 232)) !== 1))) { goto B4492; }
$t1200 = namespace\__loadI64($l11 + 240);
$l4 = $l18 + (\unpack('e', \pack('q', $t1200))[1]);
if ((($l16 < $l4))) { goto B4491; }
if ((($l4 != $l4))) { goto B4491; }
if ((($l16 != $l4))) { goto B4453; }
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l16))[1]))))[1];
goto B4453;
B4492:
if ((($l98 === 0))) { goto B4491; }
if ((($l16 < $l99))) { goto B4491; }
if ((($l99 != $l99))) { goto B4491; }
if ((($l16 == $l99))) { goto B4513; }
$l4 = $l99;
goto B4453;
B4513:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l99))[1]) | (\unpack('q', \pack('e', $l16))[1]))))[1];
goto B4453;
B4491:
$l4 = $l16;
B4453:
$l16 = ($l94) ? $l10 : (1000000000.0);
if ((($l69 === 0))) { goto B4525; }
if (((namespace\__loadI328U($l11 + 6752)) & 255)) { goto B4525; }
if (((namespace\__loadI328U($l11 + 6776)) & 255)) { goto B4525; }
F1040::run(($l11 + 5048) & 0xFFFFFFFF, ($l11 + 5288) & 0xFFFFFFFF, $l24, $l27, ($l11 + 5256) & 0xFFFFFFFF, ($l11 + 5224) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l11 + 5064)) !== 1))) { goto B4535; }
$t1215 = namespace\__loadF64($l11 + 5072);
$l10 = $l18 + $t1215;
if ((($l16 < $l10))) { goto B4535; }
if ((($l10 != $l10))) { goto B4535; }
if ((($l16 == $l10))) { goto B4545; }
$l16 = $l10;
goto B4535;
B4545:
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) | (\unpack('q', \pack('e', $l16))[1]))))[1];
B4535:
if (((((namespace\__loadI328U($l11 + 5048)) & 255) !== 1))) { goto B4525; }
$t1221 = namespace\__loadF64($l11 + 5056);
$l10 = $l18 + $t1221;
if ((($l4 > $l10))) { goto B4525; }
if ((($l10 != $l10))) { goto B4525; }
if ((($l4 == $l10))) { goto B4562; }
$l4 = $l10;
goto B4525;
B4562:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
B4525:
$l69 = (namespace\__loadI328U($l11 + 6800));
namespace\f854(($l11 + 5288) & 0xFFFFFFFF);
$l72 = 0;
if (($l69)) { goto B341; }
if ((($l4 < $l16))) { goto B341; }
if ((($l16 != $l16))) { goto B341; }
if ((($l4 == $l16))) { goto B342; }
B343:
$l4 = $l16;
goto B341;
B342:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) | (\unpack('q', \pack('e', $l4))[1]))))[1];
B341:
$l75 = ($l76) ? $l75 : $l74;
$l79 = ($l76) ? $l79 : $l78;
$l10 = $l19 - $l18;
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B4591; }
if ((($l10 != (0.0)))) { goto B4590; }
B4591:
$l10 = 0.0;
B4590:
$l75 = ($l77) ? $l75 : (0.0);
$l79 = ($l80) ? $l79 : (0.0);
$l69 = (int)(($l77 === 0));
$l76 = (int)(($l80 === 0));
$l18 = $l4;
if ((($l4 > $l16))) { goto B4605; }
$l18 = $l4;
if ((($l16 != $l16))) { goto B4605; }
$l18 = $l16;
if ((($l4 != $l16))) { goto B4605; }
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
B4605:
$l18 = (namespace\f353($l19, $l4, $l18));
$l68 = (namespace\__loadI64($l11 + 11752));
namespace\__storeI64($l56, 0);
namespace\__storeI64($l56 + 8, 0);
namespace\__storeI32($l56 + 16, 0);
namespace\__storeI64($l54, 0);
namespace\__storeI64($l54 + 8, 0);
namespace\__storeI32($l54 + 16, 0);
namespace\__storeI32($l11 + 912, $l9);
namespace\__storeI3216($l11 + 924, 0);
namespace\__storeI32($l11 + 776, 1098060);
namespace\__storeI32($l11 + 800, 1098060);
namespace\__storeI32($l11 + 920, $l87);
namespace\__storeI32($l11 + 916, $l7);
namespace\__storeI328($l11 + 927, $l69);
namespace\__storeI328($l11 + 926, $l76);
namespace\__storeF64($l11 + 880, $l75);
namespace\__storeF64($l11 + 872, $l79);
namespace\__storeF64($l11 + 864, $l16);
namespace\__storeF64($l11 + 856, $l4);
namespace\__storeF64($l11 + 848, $l18);
namespace\__storeF64($l11 + 840, $l10);
namespace\__storeF64($l11 + 832, $l19);
namespace\__storeI64($l11 + 824, $l68);
namespace\__storeI328($l11 + 929, $l72);
namespace\__storeI328($l11 + 928, 0);
namespace\__storeF64($l11 + 896, $l85);
namespace\__storeF64($l11 + 888, $l86);
namespace\__storeI64($l11 + 904, 0);
F1795::run(($l11 + 11808) & 0xFFFFFFFF, ($l11 + 776) & 0xFFFFFFFF);
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : namespace\__add64($l68, 1));
if ((($l68 === 0))) { goto B4648; }
namespace\__storeI64($l11 + 11752, $l68);
goto B340;
B4648:
namespace\f45(269434734, 1303);
namespace\__trap();
B340:
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : namespace\__add64($l65, -1));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 1;
}
B291:
namespace\f48(269434734, 234);
namespace\__trap();
}
}
