<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1294 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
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
$l94 = 0;
$l95 = 0;
$l96 = 0;
$l97 = 0;
$l98 = 0;
$l99 = 0;
$l100 = 0;
$l101 = 0;
$l102 = 0;
$l103 = 0;
$l104 = 0;
$l105 = 0;
$l106 = 0;
$l107 = 0;
$l108 = 0;
$l109 = 0;
$l110 = 0;
$l111 = 0.0;
$l112 = 0.0;
$l113 = 0.0;
$l114 = 0.0;
$l115 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 21600) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = 0;
namespace\__fill($__bloodpdfEngineM, ($l9 + 14928) & 0xFFFFFFFF, 0, 288);
namespace\__fill($__bloodpdfEngineM, ($l9 + 12024) & 0xFFFFFFFF, 0, 56);
namespace\__fill($__bloodpdfEngineM, ($l9 + 6440) & 0xFFFFFFFF, 0, 2800);
namespace\__zero24($l9 + 5776);
namespace\__storeI64($l9 + 5768, 0);
$t0 = namespace\__loadI64($l1 + 2432);
$l11 = $l3;
if ((!(($l11 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B118; }
$l10 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B118:
$t4 = namespace\__loadI64($l1 + 736);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B139; }
$l12 = ((namespace\__loadI32($l1 + 728)) + ((($l10 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F138::run(($l9 + 15672) & 0xFFFFFFFF, $l12, $l4);
F139::run(($l9 + 15640) & 0xFFFFFFFF, $l12);
F561::run(($l9 + 15608) & 0xFFFFFFFF, $l12, $l4);
$l13 = ($l1 + 2496) & 0xFFFFFFFF;
F285::run(($l9 + 5768) & 0xFFFFFFFF, $l13, $l3, 1223744);
if (((namespace\__loadI328U($l9 + 5768)))) { goto B151; }
$l14 = 0;
$l15 = 1098293;
$l16 = 0;
$l17 = 0;
goto B150;
B151:
$l17 = (namespace\__loadI64($l9 + 5792));
$l16 = (namespace\__loadI64($l9 + 5784));
$l14 = (namespace\__loadI32($l9 + 5780));
$l15 = (namespace\__loadI32($l9 + 5776));
B150:
namespace\__zero24($l9 + 5776);
namespace\__storeI64($l9 + 5768, 0);
namespace\__storeI64($l9 + 15600, $l17);
namespace\__storeI64($l9 + 15592, $l16);
namespace\__storeI32($l9 + 15588, $l14);
namespace\__storeI32($l9 + 15584, $l15);
F1972::run(($l9 + 15544) & 0xFFFFFFFF, $l1, ($l9 + 15584) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 15600)) < 1))) { goto B179; }
namespace\f64(($l9 + 15584) & 0xFFFFFFFF);
B179:
$l18 = 0;
if (((namespace\__loadI328U($l9 + 15544)))) { goto B186; }
$l15 = 0;
goto B128;
B186:
$l19 = (namespace\__loadI32($l9 + 15576));
$l20 = (namespace\__loadF64($l9 + 15568));
$l21 = (namespace\__loadF64($l9 + 15560));
if ((((namespace\__loadI328U($l9 + 15552)) === 0))) { goto B138; }
namespace\__storeI32($l9 + 15236, (namespace\__loadI32($l9 + 15580)));
namespace\__storeI32($l9 + 15232, $l19);
namespace\__storeF64($l9 + 15224, $l20);
namespace\__storeF64($l9 + 15216, $l21);
F1386::run(($l9 + 14928) & 0xFFFFFFFF, ($l9 + 15216) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 15232)) >= 1))) { goto B137; }
goto B136;
B139:
namespace\f48(1783214370, 6);
namespace\__trap();
B138:
$l22 = ($l9 + 15352) & 0xFFFFFFFF;
$t25 = namespace\__loadI32($l12 + 1952);
$l16 = (namespace\__loadI64($l12 + 1960));
$l14 = (($l16 === 0)) ? 1299584 : $t25;
$l23 = $l20 * (0.75);
$l24 = $l21 * (0.75);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l25 = 0;
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
if ((($l16 === 0))) { goto B224; }
$l15 = (namespace\__loadI328U($l14));
$l14 = ($l14 + 40) & 0xFFFFFFFF;
if (((((($l15 + 4294967295) & 0xFFFFFFFF) & 255) >= 7))) { continue 1; }
break;
}
$t30 = namespace\__loadI64($l1 + 4408);
$l16 = (\is_int($v64 = $t30 + 1) ? $v64 : namespace\__add64($t30, 1));
$l14 = ((namespace\__loadI32($l1 + 4400)) + 72) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
if ((($l16 === 0))) { goto B243; }
$l15 = (namespace\__loadI32($l14));
$l26 = ($l14 + 96) & 0xFFFFFFFF;
$l14 = $l26;
if ((($l15 !== $l19))) { continue 1; }
break;
}
$l15 = (namespace\__loadI32($l1 + 3864));
$l16 = (namespace\__loadI64($l1 + 3872));
$l14 = ($l26 + 4294967128) & 0xFFFFFFFF;
F1973::run(($l9 + 104) & 0xFFFFFFFF, (($l16 === 0)) ? 1299584 : $l15, $l16, $l14);
if ((((namespace\__loadI64($l9 + 104)) !== 1))) { goto B263; }
$l17 = (namespace\__loadI64($l9 + 112));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B242; }
$l14 = ($l15 + (namespace\__mul32((($l17 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF;
B263:
namespace\__copy($__bloodpdfEngineM, $l22, $l14, 96);
F385::run($l22);
namespace\__storeI328($l9 + 15344, 1);
namespace\__copy($__bloodpdfEngineM, ($l9 + 15448) & 0xFFFFFFFF, $l22, 96);
$l15 = ((namespace\__loadI32($l1 + 4400)) + 72) & 0xFFFFFFFF;
$l16 = (namespace\__loadI64($l1 + 4408));
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B282; }
$l26 = (namespace\__loadI32($l15));
$l14 = (($l26 > $l14)) ? $l26 : $l14;
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l15 = ($l15 + 96) & 0xFFFFFFFF;
continue 1;
}
B282:
$l27 = ($l14 + 1) & 0xFFFFFFFF;
if ((($l27 === 0))) { goto B295; }
$l14 = (namespace\__loadI32($l12 + 1952));
$l16 = (namespace\__loadI64($l12 + 1960));
namespace\__fill($__bloodpdfEngineM, ($l9 + 15784) & 0xFFFFFFFF, 0, 40);
$l28 = (namespace\__loadI32($l9 + 15524));
if ((($l28 === 0))) { goto B305; }
$l29 = (namespace\__loadI32($l9 + 15528));
if (($l29)) { goto B304; }
B305:
namespace\__storeI328($l9 + 15240, 0);
goto B131;
B304:
$l14 = (($l16 === 0)) ? 1299584 : $l14;
$l30 = ($l9 + 15272) & 0xFFFFFFFF;
$l31 = ($l9 + 15296) & 0xFFFFFFFF;
$l32 = ($l9 + 15248) & 0xFFFFFFFF;
namespace\__zero24($l9 + 19552);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B325; }
$t54 = ((namespace\__loadI328U($l14)) + 4294967295) & 0xFFFFFFFF;
if ($t54 === 0) { goto B337; } elseif ($t54 === 1) { goto B333; } elseif ($t54 === 2) { goto B332; } elseif ($t54 === 3) { goto B335; } elseif ($t54 === 4) { goto B334; } elseif ($t54 === 5) { goto B336; } elseif ($t54 === 6) { goto B331; } else { goto B330; }
B337:
$t56 = namespace\f290((namespace\__loadF64((($l14 + 8) & 0xFFFFFFFF))), 0.0, 1.0);
F1974::run(($l9 + 19552) & 0xFFFFFFFF, (1.0) - $t56);
goto B330;
B336:
$l21 = (namespace\__loadF64((($l14 + 8) & 0xFFFFFFFF)));
if (((((int)(($l21 >= (0.0)))) === 0))) { goto B348; }
if ((($l21 != (0.0)))) { goto B347; }
B348:
$l21 = 0.0;
B347:
F1974::run(($l9 + 19552) & 0xFFFFFFFF, $l21);
goto B330;
B335:
$t61 = namespace\f290((namespace\__loadF64((($l14 + 8) & 0xFFFFFFFF))), 0.0, 1.0);
$l21 = (1.0) - $t61;
F1975::run(($l9 + 19552) & 0xFFFFFFFF, ($l21 * (0.607)) + (0.393), (0.769) - ($l21 * (0.769)), (0.189) - ($l21 * (0.189)), 0.0, (0.349) - ($l21 * (0.349)), ($l21 * (0.314)) + (0.686), (0.168) - ($l21 * (0.168)), 0.0, (0.272) - ($l21 * (0.272)), (0.534) - ($l21 * (0.534)), ($l21 * (0.869)) + (0.131), 0.0);
goto B330;
B334:
$l21 = (namespace\f290((namespace\__loadF64((($l14 + 8) & 0xFFFFFFFF))), 0.0, 1.0));
F1976::run(($l9 + 19552) & 0xFFFFFFFF, (1.0) - ($l21 + $l21), $l21);
goto B330;
B333:
$l21 = (namespace\__loadF64((($l14 + 8) & 0xFFFFFFFF)));
if (((((int)(($l21 >= (0.0)))) === 0))) { goto B374; }
if ((($l21 != (0.0)))) { goto B373; }
B374:
$l21 = 0.0;
B373:
F1976::run(($l9 + 19552) & 0xFFFFFFFF, $l21, 0.0);
goto B330;
B332:
$l21 = (namespace\__loadF64((($l14 + 8) & 0xFFFFFFFF)));
if (((((int)(($l21 >= (0.0)))) === 0))) { goto B388; }
if ((($l21 != (0.0)))) { goto B387; }
B388:
$l21 = 0.0;
B387:
F1976::run(($l9 + 19552) & 0xFFFFFFFF, $l21, (0.5) - ($l21 * (0.5)));
goto B330;
B331:
$l21 = (namespace\__loadF64((($l14 + 8) & 0xFFFFFFFF))) * (0.017453292519943295);
$l20 = (F211::run($l21));
$l21 = (F212::run($l21));
$l33 = (0.715) - ($l20 * (0.715));
$l34 = $l21 * (0.715);
$l35 = (0.072) - ($l20 * (0.072));
$l36 = (0.213) - ($l20 * (0.213));
F1975::run(($l9 + 19552) & 0xFFFFFFFF, (($l20 * (0.787)) + (0.213)) - ($l21 * (0.213)), $l33 - $l34, $l35 + ($l21 * (0.928)), 0.0, $l36 + ($l21 * (0.143)), (($l20 * (0.285)) + (0.715)) + ($l21 * (0.14)), $l35 + ($l21 * (-0.283)), 0.0, $l36 - ($l21 * (0.787)), $l33 + $l34, (($l20 * (0.928)) + (0.072)) + ($l21 * (0.072)), 0.0);
B330:
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l14 = ($l14 + 40) & 0xFFFFFFFF;
continue 1;
}
B325:
$l18 = (namespace\__loadI64($l9 + 19568));
$l37 = (namespace\__loadI32($l9 + 19552));
$l17 = (namespace\__loadI64($l9 + 19560));
if ((($l17 !== 0))) { goto B422; }
if ((($l18 === 0))) { goto B427; }
namespace\f80($l37);
B427:
namespace\__storeI328($l9 + 15240, 0);
goto B131;
B422:
$l38 = (\is_int($v64 = $l29 * $l28) ? $v64 : namespace\__mul64($l29, $l28));
if ((namespace\__ltu64(-4194305, ((\is_int($v64 = $l38 + -4194305) ? $v64 : namespace\__add64($l38, -4194305)))))) { goto B435; }
if ((($l18 === 0))) { goto B439; }
namespace\f80($l37);
B439:
namespace\__storeI328($l9 + 15240, 0);
goto B131;
B435:
$l26 = (namespace\__loadI328U($l9 + 15536));
if (($l26)) { goto B135; }
$l39 = (namespace\__loadI64($l9 + 15456));
if (((($l39 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN)))) { goto B133; }
$t84 = namespace\__loadI32($l9 + 15448);
$l40 = (($l39 === 0)) ? 1299584 : $t84;
if ((((namespace\__loadI328U($l40)) !== 255))) { goto B133; }
$l41 = ($l40 + 1) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l41)) !== 216))) { goto B133; }
namespace\__fill($__bloodpdfEngineM, ($l9 + 19552) & 0xFFFFFFFF, 0, 1024);
F1977::run(($l9 + 18624) & 0xFFFFFFFF);
F1977::run(((($l9 + 18624) & 0xFFFFFFFF) + 232) & 0xFFFFFFFF);
F1977::run(((($l9 + 18624) & 0xFFFFFFFF) + 464) & 0xFFFFFFFF);
F1977::run(((($l9 + 18624) & 0xFFFFFFFF) + 696) & 0xFFFFFFFF);
F1977::run(($l9 + 17696) & 0xFFFFFFFF);
F1977::run(((($l9 + 17696) & 0xFFFFFFFF) + 232) & 0xFFFFFFFF);
F1977::run(((($l9 + 17696) & 0xFFFFFFFF) + 464) & 0xFFFFFFFF);
F1977::run(((($l9 + 17696) & 0xFFFFFFFF) + 696) & 0xFFFFFFFF);
namespace\__storeI64($l9 + 17680, 1);
namespace\__storeI64($l9 + 17672, 1);
namespace\__storeI64($l9 + 17664, 1);
namespace\__storeI64($l9 + 17656, 1);
namespace\__storeI64($l9 + 17648, 1);
namespace\__storeI64($l9 + 17640, 1);
namespace\__storeI64($l9 + 17632, 1);
namespace\__storeI64($l9 + 17624, 1);
namespace\__storeI32($l9 + 17692, 0);
namespace\__storeI64($l9 + 17592, 0);
namespace\__storeI64($l9 + 17600, 0);
namespace\__storeI64($l9 + 17608, 0);
namespace\__storeI64($l9 + 17616, 0);
namespace\__storeI64($l9 + 17560, 0);
namespace\__storeI64($l9 + 17568, 0);
namespace\__storeI64($l9 + 17576, 0);
namespace\__storeI64($l9 + 17584, 0);
namespace\__storeI64($l9 + 17528, 0);
namespace\__storeI64($l9 + 17536, 0);
namespace\__storeI64($l9 + 17544, 0);
namespace\__storeI64($l9 + 17552, 0);
$l42 = ($l40 + 2) & 0xFFFFFFFF;
$l43 = ($l40 + 17) & 0xFFFFFFFF;
$l44 = ($l9 + 17264) & 0xFFFFFFFF;
$l45 = 2;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = (\is_int($v64 = $l45 + 2) ? $v64 : namespace\__add64($l45, 2));
if (((($l16 ^ \PHP_INT_MIN) < ($l45 ^ \PHP_INT_MIN)))) { goto B510; }
if (((($l39 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B508; }
$l14 = ($l40 + (($l45 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l14)) !== 255))) { goto B516; }
$l51 = ((($l39 ^ \PHP_INT_MIN) < ($l45 ^ \PHP_INT_MIN))) ? $l45 : $l39;
$l16 = $l45;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l51 === $l16))) { goto B508; }
$l15 = (namespace\__loadI328U($l14));
if ((($l15 === 255))) { goto B527; }
if ((($l15 === 217))) { goto B508; }
$l22 = $l15 & 248;
$l45 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
if ((($l15 < 2))) { continue 2; }
if ((($l22 === 208))) { continue 2; }
$l52 = (\is_int($v64 = $l16 + 3) ? $v64 : namespace\__add64($l16, 3));
if (((($l39 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) { goto B508; }
$t100 = namespace\__loadI648U((($l40 + (($l45 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t101 = namespace\__loadI648U((($l14 + 2) & 0xFFFFFFFF));
$l51 = ($t100 << (8 & 63)) | $t101;
if (((($l51 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B509; }
$l45 = (\is_int($v64 = $l51 + $l45) ? $v64 : namespace\__add64($l51, $l45));
if (((($l39 ^ \PHP_INT_MIN) < ($l45 ^ \PHP_INT_MIN)))) { goto B509; }
if (((($l15 & 254) !== 192))) { goto B557; }
if ((!(($l51 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B556; }
F1978::run(($l9 + 17696) & 0xFFFFFFFF);
F1978::run(($l9 + 18624) & 0xFFFFFFFF);
goto B133;
B557:
$t106 = ($l15 + 4294967078) & 0xFFFFFFFF;
if ($t106 === 0) { goto B507; } elseif ($t106 === 1) { goto B554; } elseif ($t106 === 2) { continue 2; } elseif ($t106 === 3) { goto B506; } else { goto B566; }
B566:
$t107 = ($l15 + 4294967102) & 0xFFFFFFFF;
if ($t107 === 0) { goto B555; } elseif ($t107 === 1) { continue 2; } elseif ($t107 === 2) { goto B505; } else { continue 2; }
B556:
if ((((namespace\__loadI328U((($l40 + (($l52 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 8))) { goto B573; }
F1978::run(($l9 + 17696) & 0xFFFFFFFF);
F1978::run(($l9 + 18624) & 0xFFFFFFFF);
goto B133;
B573:
$t110 = namespace\__loadI328U((($l14 + 6) & 0xFFFFFFFF));
$t111 = namespace\__loadI328U((($l14 + 7) & 0xFFFFFFFF));
$l50 = (($t110 << (8 & 31)) & 0xFFFFFFFF) | $t111;
if ((($l50 === 0))) { goto B551; }
$t113 = namespace\__loadI328U((($l14 + 4) & 0xFFFFFFFF));
$t114 = namespace\__loadI328U((($l14 + 5) & 0xFFFFFFFF));
$l49 = (($t113 << (8 & 31)) & 0xFFFFFFFF) | $t114;
if ((($l49 === 0))) { goto B551; }
$l15 = (namespace\__loadI328U((($l14 + 8) & 0xFFFFFFFF)));
if ((((($l15 & 4294967293) & 255) !== 1))) { goto B551; }
if ((((namespace\__mul32($l50, $l49)) <= 4194304))) { goto B595; }
F1978::run(($l9 + 17696) & 0xFFFFFFFF);
F1978::run(($l9 + 18624) & 0xFFFFFFFF);
goto B133;
B595:
$l48 = $l15 & 255;
if ((namespace\__ltu64($l45, (namespace\__add64((namespace\__add64($l16, ((\is_int($v64 = $l48 * 3) ? $v64 : namespace\__mul64($l48, 3))))), 9))))) { goto B552; }
$l16 = 0;
$l53 = ($l9 + 17592) & 0xFFFFFFFF;
$l54 = ($l9 + 17624) & 0xFFFFFFFF;
$l55 = ($l9 + 17656) & 0xFFFFFFFF;
$l22 = ($l9 + 17692) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l48 !== $l16))) { goto B612; }
$l46 = 1;
continue 3;
B612:
if ((($l16 === 4))) { goto B553; }
namespace\__storeI328($l22, (namespace\__loadI328U((($l14 + 9) & 0xFFFFFFFF))));
$l15 = (namespace\__loadI328U((($l14 + 10) & 0xFFFFFFFF)));
$l56 = $l15 & 15;
if ((($l56 === 0))) { goto B623; }
if ((($l15 > 79))) { goto B623; }
$l15 = $l15 >> (4 & 31);
if ((($l15 === 0))) { goto B623; }
if ((($l56 < 5))) { goto B622; }
B623:
F1978::run(($l9 + 17696) & 0xFFFFFFFF);
F1978::run(($l9 + 18624) & 0xFFFFFFFF);
goto B133;
B622:
namespace\__storeI64($l54, $l56);
namespace\__storeI64($l55, $l15);
$l51 = (namespace\__loadI648U((($l14 + 11) & 0xFFFFFFFF)));
if (((($l51 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B643; }
F1978::run(($l9 + 17696) & 0xFFFFFFFF);
F1978::run(($l9 + 18624) & 0xFFFFFFFF);
goto B133;
B643:
namespace\__storeI64($l53, $l51);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l14 = ($l14 + 3) & 0xFFFFFFFF;
$l22 = ($l22 + 1) & 0xFFFFFFFF;
$l55 = ($l55 + 8) & 0xFFFFFFFF;
$l54 = ($l54 + 8) & 0xFFFFFFFF;
$l53 = ($l53 + 8) & 0xFFFFFFFF;
continue 1;
}
B555:
F1978::run(($l9 + 17696) & 0xFFFFFFFF);
F1978::run(($l9 + 18624) & 0xFFFFFFFF);
goto B133;
B554:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l52 ^ \PHP_INT_MIN) < ($l45 ^ \PHP_INT_MIN)))) { continue 3; }
$l15 = ($l52 & 0xFFFFFFFF);
$l14 = (namespace\__loadI328U((($l40 + $l15) & 0xFFFFFFFF)));
if (((($l14 & 236) === 0))) { goto B670; }
F1978::run(($l9 + 17696) & 0xFFFFFFFF);
F1978::run(($l9 + 18624) & 0xFFFFFFFF);
goto B133;
B670:
$l54 = (int)(($l14 < 16));
$l57 = namespace\__add64((($l54) ? 64 : 128), ((\is_int($v64 = $l52 + 1) ? $v64 : namespace\__add64($l52, 1))));
if ((!(($l45 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B680; }
F1978::run(($l9 + 17696) & 0xFFFFFFFF);
F1978::run(($l9 + 18624) & 0xFFFFFFFF);
goto B133;
B680:
$l22 = ($l41 + $l15) & 0xFFFFFFFF;
$l15 = ($l42 + $l15) & 0xFFFFFFFF;
$l14 = ((($l9 + 19552) & 0xFFFFFFFF) + ((($l14 << (8 & 31)) & 0xFFFFFFFF) & 768)) & 0xFFFFFFFF;
$l16 = 0;
$l51 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 !== 128))) { goto B696; }
$l52 = $l57;
continue 2;
B696:
if (($l54)) { goto B705; }
$l58 = (\is_int($v64 = $l52 + $l16) ? $v64 : namespace\__add64($l52, $l16));
if ((namespace\__ltu64(((\is_int($v64 = $l58 + 1) ? $v64 : namespace\__add64($l58, 1))), $l39))) { goto B704; }
namespace\f48(1641701901, 498);
namespace\__trap();
B705:
if ((!namespace\__ltu64(((\is_int($v64 = $l52 + $l51) ? $v64 : namespace\__add64($l52, $l51))), $l39))) { goto B714; }
$l56 = (namespace\__loadI328U($l22));
goto B703;
B714:
namespace\f48(1641701901, 490);
namespace\__trap();
B704:
if ((!namespace\__ltu64(((\is_int($v64 = $l58 + 2) ? $v64 : namespace\__add64($l58, 2))), $l39))) { goto B702; }
$t140 = namespace\__loadI328U((($l15 + 4294967295) & 0xFFFFFFFF));
$t141 = namespace\__loadI328U($l15);
$l56 = (($t140 << (8 & 31)) & 0xFFFFFFFF) | $t141;
B703:
namespace\__storeI32($l14, $l56);
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l51 = (\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1));
$l22 = ($l22 + 1) & 0xFFFFFFFF;
$l15 = ($l15 + 2) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 2) ? $v64 : namespace\__add64($l16, 2));
continue 1;
B702:
break;
}
break;
}
namespace\f48(1641701901, 507);
namespace\__trap();
B553:
namespace\f48(1641701901, 328);
namespace\__trap();
B552:
F1978::run(($l9 + 17696) & 0xFFFFFFFF);
F1978::run(($l9 + 18624) & 0xFFFFFFFF);
goto B133;
B551:
F1978::run(($l9 + 17696) & 0xFFFFFFFF);
F1978::run(($l9 + 18624) & 0xFFFFFFFF);
goto B133;
B527:
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
continue 1;
}
B516:
$l45 = (\is_int($v64 = $l45 + 1) ? $v64 : namespace\__add64($l45, 1));
continue 1;
B510:
namespace\f45(1641701901, 76);
namespace\__trap();
B509:
F1978::run(($l9 + 17696) & 0xFFFFFFFF);
F1978::run(($l9 + 18624) & 0xFFFFFFFF);
goto B133;
B508:
F1978::run(($l9 + 17696) & 0xFFFFFFFF);
F1978::run(($l9 + 18624) & 0xFFFFFFFF);
goto B133;
B507:
if (($l46 & ((int)(((5 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))))) { goto B775; }
F1978::run(($l9 + 17696) & 0xFFFFFFFF);
F1978::run(($l9 + 18624) & 0xFFFFFFFF);
goto B133;
B775:
$t143 = namespace\__loadI648U((($l40 + (($l52 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if ((($l48 !== $t143))) { goto B782; }
if ((namespace\__ltu64($l45, (namespace\__add64((namespace\__add64($l16, ($l48 << (1 & 63)))), 7))))) { goto B782; }
$l59 = (\is_int($v64 = $l16 + 4) ? $v64 : namespace\__add64($l16, 4));
$l60 = (\is_int($v64 = $l16 + 5) ? $v64 : namespace\__add64($l16, 5));
$l51 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l51 !== $l48))) { goto B798; }
$l16 = 0;
$l14 = 0;
$l61 = 1;
$l62 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l48 === $l16))) { goto B797; }
if ((($l16 === 4))) { goto B796; }
$l51 = (namespace\__loadI64((((($l9 + 17624) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF)));
$l61 = ((($l61 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN))) ? $l51 : $l61;
$l51 = (namespace\__loadI64((((($l9 + 17656) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF)));
$l62 = ((($l62 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN))) ? $l51 : $l62;
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
continue 1;
}
B798:
$l52 = $l51 << (1 & 63);
$l14 = (namespace\__loadI328U((($l40 + ((((\is_int($v64 = $l60 + $l52) ? $v64 : namespace\__add64($l60, $l52))) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l14 > 63))) { goto B794; }
$l15 = $l14 & 15;
if ((($l15 > 3))) { goto B794; }
$l58 = (\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1));
$l57 = $l15;
$l63 = ($l14 >> (4 & 31));
$l16 = 0;
$l14 = 0;
$l22 = (namespace\__loadI328U((($l40 + ((((\is_int($v64 = $l52 + $l59) ? $v64 : namespace\__add64($l52, $l59))) & 0xFFFFFFFF))) & 0xFFFFFFFF))) & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l48 === $l16))) { goto B837; }
if ((($l16 === 4))) { goto B795; }
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l15 = ((($l9 + 17692) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF;
$l56 = ($l14 + 1) & 0xFFFFFFFF;
$l14 = $l56;
if ((((namespace\__loadI328U($l15)) !== $l22))) { continue 1; }
break;
}
$l14 = ($l56 + 4294967295) & 0xFFFFFFFF;
goto B793;
B837:
if ((((3 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B856; }
$l14 = ($l51 & 0xFFFFFFFF);
goto B793;
B856:
namespace\f48(1641701901, 854);
namespace\__trap();
B797:
if ((!namespace\__ltu64($l62, 2305843009213693952))) { goto B865; }
if ((!namespace\__ltu64($l61, 2305843009213693952))) { goto B868; }
$l64 = $l50;
$l65 = $l62 << (3 & 63);
$l16 = (\is_int($v64 = $l64 + $l65) ? $v64 : namespace\__add64($l64, $l65));
if (((($l16 ^ \PHP_INT_MIN) < ($l64 ^ \PHP_INT_MIN)))) { goto B871; }
$l51 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
if (((($l16 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B877; }
$l66 = namespace\__divu64($l51, $l65);
$l67 = $l49;
$l68 = $l61 << (3 & 63);
$l16 = (\is_int($v64 = $l67 + $l68) ? $v64 : namespace\__add64($l67, $l68));
if (((($l16 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN)))) { goto B882; }
$l52 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
if (((($l16 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) { goto B888; }
namespace\__fill($__bloodpdfEngineM, ($l9 + 21088) & 0xFFFFFFFF, 0, 512);
$l51 = 0;
$l15 = ($l9 + 21088) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l51 === 8))) { goto B898; }
$l20 = (($l51 === 0)) ? (0.7071067811865475) : (1.0);
$l33 = namespace\__u64tof($l51);
$l16 = 0;
$l14 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 8))) { goto B897; }
$l21 = namespace\__u64tof($l16);
$t168 = F211::run(((($l21 + $l21) + (1.0)) * $l33) * (0.19634954084936207));
namespace\__storeF64($l14, ($l20 * $t168) * (0.5));
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
continue 1;
}
B898:
namespace\__copy($__bloodpdfEngineM, ($l9 + 16656) & 0xFFFFFFFF, ($l9 + 21088) & 0xFFFFFFFF, 512);
$l69 = namespace\__divu64($l52, $l68);
$l55 = 0;
$l63 = 0;
$l52 = 0;
$l70 = 0;
$l16 = (\is_int($v64 = $l64 * $l67) ? $v64 : namespace\__mul64($l64, $l67));
if ((($l16 === 0))) { goto B923; }
$l52 = (\is_int($v64 = $l16 * 3) ? $v64 : namespace\__mul64($l16, 3));
$l70 = ((namespace\f266($l52, 1, 3283403803)) & 0xFFFFFFFF);
B923:
namespace\__storeI64($l9 + 16640, 0);
namespace\__storeI64($l9 + 16632, $l45);
namespace\__storeI328($l9 + 16648, 0);
namespace\__storeI64($l9 + 16616, 0);
namespace\__storeI64($l9 + 16624, 0);
$l71 = (namespace\__loadI64($l9 + 17624));
$l72 = (namespace\__loadI64($l9 + 17656));
$l16 = (\is_int($v64 = $l71 * $l72) ? $v64 : namespace\__mul64($l71, $l72));
if ((($l16 === 0))) { goto B936; }
$l63 = $l16 << (6 & 63);
$l55 = ((namespace\f266($l63, 8, 3283403803)) & 0xFFFFFFFF);
B936:
$l53 = 0;
$l41 = 0;
$l73 = (namespace\__loadI64($l9 + 17664));
$l74 = (namespace\__loadI64($l9 + 17632));
$l60 = (((1 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN))) ? (((\is_int($v64 = $l73 * $l74) ? $v64 : namespace\__mul64($l73, $l74))) << (6 & 63)) : 1;
$l75 = (int)(($l60 === 0));
if (($l75)) { goto B950; }
$l41 = ((F265::run($l60, 8, 3283403803)) & 0xFFFFFFFF);
$l14 = $l41;
$l16 = $l60;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\__storeI64($l14, 4638707616191610880);
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
if ((($l16 !== 0))) { continue 1; }
break;
}
B950:
$l76 = (namespace\__loadI64($l9 + 17672));
$l77 = (namespace\__loadI64($l9 + 17640));
$l15 = (int)(((2 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN)));
$l59 = ($l15) ? (((\is_int($v64 = $l76 * $l77) ? $v64 : namespace\__mul64($l76, $l77))) << (6 & 63)) : 1;
$l78 = (int)(($l59 === 0));
if (($l78)) { goto B973; }
$l53 = ((F265::run($l59, 8, 3283403803)) & 0xFFFFFFFF);
$l14 = $l53;
$l16 = $l59;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\__storeI64($l14, 4638707616191610880);
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
if ((($l16 !== 0))) { continue 1; }
break;
}
B973:
$l79 = ($l15) ? ($l76 << (3 & 63)) : 1;
$l80 = (((1 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN))) ? ($l73 << (3 & 63)) : 1;
$l81 = (($l50 * 3) & 0xFFFFFFFF);
$l82 = $l72 << (3 & 63);
$l83 = namespace\__mul32((($l62 & 0xFFFFFFFF)), 24);
$l84 = namespace\__mul32((namespace\__mul32($l50, (($l61 & 0xFFFFFFFF)))), 24);
$l85 = ((($l9 + 16360) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l86 = $l70;
$l87 = 0;
$l88 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l87 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { goto B1010; }
$l89 = (\is_int($v64 = $l87 * $l68) ? $v64 : namespace\__mul64($l87, $l68));
$l87 = (\is_int($v64 = $l87 + 1) ? $v64 : namespace\__add64($l87, 1));
$l90 = ($l88 ^ 4294967295);
$l91 = 0;
$l92 = $l86;
$l93 = 0;
goto B1009;
B1010:
if (($l78)) { goto B1021; }
namespace\f80($l53);
B1021:
if (($l75)) { goto B1026; }
namespace\f80($l41);
B1026:
if ((($l63 === 0))) { goto B1031; }
namespace\f80($l55);
B1031:
F1978::run(($l9 + 17696) & 0xFFFFFFFF);
F1978::run(($l9 + 18624) & 0xFFFFFFFF);
namespace\__store24($l9 + 15800, $l52, $l52, $l70);
namespace\__storeI32($l9 + 15796, $l49);
namespace\__storeI32($l9 + 15792, $l50);
namespace\__storeI328($l9 + 15784, 1);
$l51 = (namespace\__loadI64($l9 + 15808));
$l54 = (namespace\__loadI32($l9 + 15800));
namespace\__zero24($l9 + 15800);
goto B134;
B1009:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l93 ^ \PHP_INT_MIN) < ($l66 ^ \PHP_INT_MIN)))) { goto B1054; }
if ((($l47 === 0))) { goto B1059; }
if ((($l88 === 0))) { goto B1059; }
if ((namespace\__remu($l88, $l47))) { goto B1059; }
namespace\__storeI328($l9 + 16648, 0);
namespace\__storeI32($l9 + 16644, 0);
$l16 = (namespace\__loadI64($l9 + 16632));
$l51 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l45 = namespace\__add64((((($l51 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? $l39 : $l51), -1);
$l14 = ($l40 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l51 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
if ((($l51 === 0))) { goto B1074; }
if (((($l51 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B1080; }
$l16 = $l45;
goto B1073;
B1080:
if ((((namespace\__loadI328U($l14)) === 255))) { goto B1073; }
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l16 = $l51;
continue 1;
}
B1074:
namespace\f45(1641701901, 1055);
namespace\__trap();
B1073:
$l51 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l45 = namespace\__add64((((($l51 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? $l39 : $l51), -1);
$l14 = ($l40 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l51 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
if ((($l51 === 0))) { goto B1101; }
if (((($l51 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B1107; }
$l16 = $l45;
goto B1100;
B1107:
if ((((namespace\__loadI328U($l14)) !== 255))) { goto B1100; }
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l16 = $l51;
continue 1;
}
B1101:
namespace\f45(1641701901, 1081);
namespace\__trap();
B1100:
namespace\__storeI64($l9 + 16632, $l16);
if ((!(($l16 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B1125; }
if (((((namespace\__loadI328U((($l40 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF))) & 248) !== 208))) { goto B1125; }
namespace\__storeI64($l9 + 16632, (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1)));
B1125:
namespace\__storeI64($l9 + 16624, 0);
namespace\__storeI64($l9 + 16616, 0);
B1059:
$l94 = (\is_int($v64 = $l93 + 1) ? $v64 : namespace\__add64($l93, 1));
$l57 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l57 === $l48))) { goto B1138; }
if ((($l57 === 4))) { goto B1143; }
$l95 = (\is_int($v64 = $l57 + 1) ? $v64 : namespace\__add64($l57, 1));
$l54 = ($l57 & 0xFFFFFFFF);
$l14 = ($l54 << (3 & 31)) & 0xFFFFFFFF;
$l96 = (namespace\__loadI64((((($l9 + 17656) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF)));
$l97 = $l96 << (6 & 63);
$l98 = $l96 << (3 & 63);
$l15 = ($l96 & 0xFFFFFFFF);
$l43 = ($l15 << (6 & 31)) & 0xFFFFFFFF;
$l99 = ($l15 << (9 & 31)) & 0xFFFFFFFF;
$l44 = ((($l9 + 17528) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF;
$l46 = ((($l9 + 16616) & 0xFFFFFFFF) + (($l54 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l100 = ((($l9 + 17560) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF;
$l101 = (namespace\__loadI64((((($l9 + 17624) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF)));
$l102 = (namespace\__loadI64((((($l9 + 17592) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF))) << (6 & 63);
$l103 = ((($l9 + 19552) & 0xFFFFFFFF) + (((($l102 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l104 = 0;
$l105 = 0;
$l106 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l106 !== $l101))) { goto B1169; }
$l57 = $l95;
continue 2;
B1169:
$l106 = (\is_int($v64 = $l106 + 1) ? $v64 : namespace\__add64($l106, 1));
$l107 = 0;
$l108 = $l105;
$l109 = $l104;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l107 === $l96))) { goto B1179; }
namespace\__fill($__bloodpdfEngineM, $l85, 0, 252);
$l16 = 0;
$t214 = namespace\__loadI32($l100);
$l14 = (F1979::run($l40, $l39, ($l9 + 16632) & 0xFFFFFFFF, ((($l9 + 18624) & 0xFFFFFFFF) + ((($t214 * 232) & 0xFFFFFFFF))) & 0xFFFFFFFF));
if ((((($l14 + 4294967295) & 0xFFFFFFFF) > 15))) { goto B1186; }
$t218 = F1981::run((F1980::run($l40, $l39, ($l9 + 16632) & 0xFFFFFFFF, $l14)), $l14);
$l16 = ($t218 >= 0x80000000 ? $t218 - 0x100000000 : $t218);
B1186:
$t219 = namespace\__loadI6432S($l46);
$l16 = (\is_int($v64 = $l16 + $t219) ? $v64 : namespace\__add64($l16, $t219));
$l51 = (namespace\__loadI6432S($l103));
namespace\f20(($l9 + 80) & 0xFFFFFFFF, $l16, $l16 >> (63 & 63), $l51, $l51 >> (63 & 63));
$t221 = namespace\__loadI64($l9 + 88);
$l51 = (namespace\__loadI64($l9 + 80));
if ((($t221 !== ($l51 >> (63 & 63))))) { goto B1202; }
if ((namespace\__ltu64(((\is_int($v64 = $l16 + -2147483648) ? $v64 : namespace\__add64($l16, -2147483648))), -4294967296))) { goto B1209; }
if ((namespace\__ltu64(-4294967297, ((\is_int($v64 = $l51 + -2147483648) ? $v64 : namespace\__add64($l51, -2147483648)))))) { goto B1208; }
B1209:
if (($l78)) { goto B1215; }
namespace\f80($l53);
B1215:
if (($l75)) { goto B1220; }
namespace\f80($l41);
B1220:
if ((($l63 === 0))) { goto B1225; }
namespace\f80($l55);
B1225:
if ((($l52 === 0))) { goto B1230; }
namespace\f80($l70);
B1230:
F1978::run(($l9 + 17696) & 0xFFFFFFFF);
F1978::run(($l9 + 18624) & 0xFFFFFFFF);
goto B133;
B1208:
$l107 = (\is_int($v64 = $l107 + 1) ? $v64 : namespace\__add64($l107, 1));
namespace\__storeI6432($l46, $l16);
namespace\__storeI6432($l9 + 16360, $l51);
$l16 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((((63 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B1246; }
$t231 = namespace\__loadI32($l44);
$l14 = (F1979::run($l40, $l39, ($l9 + 16632) & 0xFFFFFFFF, ((($l9 + 17696) & 0xFFFFFFFF) + ((($t231 * 232) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l15 = $l14 >> (4 & 31);
$l14 = $l14 & 15;
if (($l14)) { goto B1253; }
if ((($l15 !== 15))) { goto B1246; }
$l16 = (\is_int($v64 = $l16 + 16) ? $v64 : namespace\__add64($l16, 16));
continue 1;
B1253:
$l16 = (\is_int($v64 = $l16 + $l15) ? $v64 : namespace\__add64($l16, $l15));
if ((!((63 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B1245; }
B1246:
$l22 = 0;
namespace\__fill($__bloodpdfEngineM, ($l9 + 21088) & 0xFFFFFFFF, 0, 512);
$l110 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l110 === 8))) { goto B1272; }
$l58 = $l110 << (3 & 63);
$l45 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l45 === 8))) { goto B1271; }
$l21 = 0.0;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = ((($l9 + 16360) & 0xFFFFFFFF) + (((($l22 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l51 = $l16;
if ((($l51 === 8))) { goto B1286; }
$l16 = (\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1));
$l15 = (namespace\__loadI32($l14));
$l14 = ($l14 + 4) & 0xFFFFFFFF;
if ((($l15 === 0))) { continue 1; }
break;
}
$t241 = namespace\__loadF64((((($l9 + 16656) & 0xFFFFFFFF) + (((((namespace\__add64(($l51 << (3 & 63)), $l45)) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l21 = $l21 + ($t241 * ((float)($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15)));
continue 1;
B1286:
break;
}
namespace\__storeF64((((($l9 + 21088) & 0xFFFFFFFF) + ((((($l45 | $l58) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l21);
$l45 = (\is_int($v64 = $l45 + 1) ? $v64 : namespace\__add64($l45, 1));
continue 1;
}
B1272:
namespace\__fill($__bloodpdfEngineM, ($l9 + 20576) & 0xFFFFFFFF, 0, 512);
$l45 = 0;
$l56 = ($l9 + 21088) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l45 === 8))) { goto B1317; }
$l51 = 0;
$l22 = ($l9 + 16656) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l51 === 8))) { goto B1316; }
$l21 = 0.0;
$l16 = 8;
$l14 = $l56;
$l15 = $l22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B1330; }
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$t245 = namespace\__loadF64($l14);
$t246 = namespace\__loadF64($l15);
$l21 = $l21 + ($t245 * $t246);
$l14 = ($l14 + 64) & 0xFFFFFFFF;
$l15 = ($l15 + 64) & 0xFFFFFFFF;
continue 1;
}
B1330:
$t247 = namespace\f290($l21 + (128.0), 0.0, 255.0);
namespace\__storeF64((((($l9 + 20576) & 0xFFFFFFFF) + (((((namespace\__add64(($l51 << (3 & 63)), $l45)) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $t247);
$l22 = ($l22 + 8) & 0xFFFFFFFF;
$l51 = (\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1));
continue 1;
}
B1317:
namespace\__copy($__bloodpdfEngineM, ($l9 + 15848) & 0xFFFFFFFF, ($l9 + 20576) & 0xFFFFFFFF, 512);
$l58 = 0;
$l56 = ($l9 + 15848) & 0xFFFFFFFF;
$l45 = $l108;
$l42 = $l109;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l58 === 8))) { goto B1201; }
$l58 = (\is_int($v64 = $l58 + 1) ? $v64 : namespace\__add64($l58, 1));
$l16 = 0;
$l15 = $l42;
$l14 = $l56;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 8))) { goto B1364; }
$l51 = (\is_int($v64 = $l45 + $l16) ? $v64 : namespace\__add64($l45, $l16));
$l21 = (namespace\__loadF64($l14));
if ((((1 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B1374; }
$t252 = $l54;
if ($t252 === 0) { goto B1378; } elseif ($t252 === 1) { goto B1377; } else { goto B1378; }
B1378:
$l22 = $l55;
if (((($l51 ^ \PHP_INT_MIN) < ($l63 ^ \PHP_INT_MIN)))) { goto B1373; }
namespace\f48(1641701901, 1360);
namespace\__trap();
B1377:
$l22 = $l41;
if (((($l51 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN)))) { goto B1373; }
namespace\f48(1641701901, 1369);
namespace\__trap();
B1374:
$l22 = $l53;
if ((!(($l51 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN)))) { goto B1372; }
B1373:
namespace\__storeF64((($l22 + $l15) & 0xFFFFFFFF), $l21);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l15 = ($l15 + 8) & 0xFFFFFFFF;
$l14 = ($l14 + 8) & 0xFFFFFFFF;
continue 1;
B1372:
break;
}
namespace\f48(1641701901, 1374);
namespace\__trap();
B1364:
$l45 = (\is_int($v64 = $l45 + $l98) ? $v64 : namespace\__add64($l45, $l98));
$l42 = ($l42 + $l43) & 0xFFFFFFFF;
$l56 = ($l56 + 64) & 0xFFFFFFFF;
continue 1;
}
B1316:
$l56 = ($l56 + 8) & 0xFFFFFFFF;
$l45 = (\is_int($v64 = $l45 + 1) ? $v64 : namespace\__add64($l45, 1));
continue 1;
}
B1271:
$l22 = ($l22 + 8) & 0xFFFFFFFF;
$l110 = (\is_int($v64 = $l110 + 1) ? $v64 : namespace\__add64($l110, 1));
continue 1;
}
B1245:
$t257 = F1981::run((F1980::run($l40, $l39, ($l9 + 16632) & 0xFFFFFFFF, $l14)), $l14);
$t258 = namespace\__loadI6432S((((($l9 + 19552) & 0xFFFFFFFF) + ((((($l16 | $l102) & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l51 = namespace\__mul64((($t257 >= 0x80000000 ? $t257 - 0x100000000 : $t257)), $t258);
$l14 = ($l51 & 0xFFFFFFFF);
if (((((((($l51 >> 32) & 4294967295)) & 0xFFFFFFFF)) !== ((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) >> (31 & 31)) & 0xFFFFFFFF)))) { goto B1425; }
$t260 = namespace\__loadI328U((((($l16 & 0xFFFFFFFF)) + 1239280) & 0xFFFFFFFF));
namespace\__storeI32((((($l9 + 16360) & 0xFFFFFFFF) + (($t260 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l14);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
continue 1;
B1425:
break;
}
namespace\f45(1641701901, 1305);
namespace\__trap();
B1202:
namespace\f45(1641701901, 1196);
namespace\__trap();
B1201:
$l108 = (\is_int($v64 = $l108 + 8) ? $v64 : namespace\__add64($l108, 8));
$l109 = ($l109 + 64) & 0xFFFFFFFF;
continue 1;
}
B1179:
$l105 = (\is_int($v64 = $l105 + $l97) ? $v64 : namespace\__add64($l105, $l97));
$l104 = ($l104 + $l99) & 0xFFFFFFFF;
continue 1;
}
B1143:
break;
}
namespace\f48(1641701901, 1139);
namespace\__trap();
B1138:
if ((($l93 === $l90))) { goto B1462; }
$l88 = ($l88 + 1) & 0xFFFFFFFF;
$l16 = 0;
$l54 = $l92;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === $l68))) { goto B1461; }
if ((!namespace\__ltu64(((\is_int($v64 = $l16 + $l89) ? $v64 : namespace\__add64($l16, $l89))), $l67))) { goto B1461; }
$l96 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l108 = (\is_int($v64 = $l16 * $l77) ? $v64 : namespace\__mul64($l16, $l77));
$l107 = (\is_int($v64 = $l16 * $l74) ? $v64 : namespace\__mul64($l16, $l74));
$l98 = (\is_int($v64 = $l16 * $l71) ? $v64 : namespace\__mul64($l16, $l71));
$l45 = 0;
$l16 = $l65;
$l51 = $l91;
$l14 = $l54;
$l57 = 0;
$l58 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B1484; }
if ((!(($l51 ^ \PHP_INT_MIN) < ($l64 ^ \PHP_INT_MIN)))) { goto B1484; }
$l110 = namespace\__add64((namespace\__mul64($l82, (namespace\__divu64($l98, $l61)))), (namespace\__divu64($l45, $l62)));
if ((!(($l110 ^ \PHP_INT_MIN) < ($l63 ^ \PHP_INT_MIN)))) { goto B1494; }
$l21 = (namespace\__loadF64((($l55 + (((($l110 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l48 !== 1))) { goto B1500; }
if (((((int)(($l21 <= (0.0)))) === 0))) { goto B1503; }
$l15 = 0;
$l22 = 0;
$l56 = 0;
goto B1492;
B1503:
$l20 = \floor(($l21 + (0.5)));
$l15 = (($l21 >= (255.0))) ? 4294967295 : ((($l20 > (255.0))) ? 255 : ((($l20 >= (0.0))) ? (namespace\__sat_u32($l20)) : 0));
$l22 = $l15;
$l56 = $l15;
goto B1492;
B1500:
$l110 = namespace\__add64((namespace\__mul64((namespace\__divu64($l107, $l61)), $l80)), (namespace\__divu64($l58, $l62)));
if (((($l110 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN)))) { goto B1493; }
namespace\f48(1641701901, 1518);
namespace\__trap();
B1494:
namespace\f48(1641701901, 1465);
namespace\__trap();
B1493:
$l102 = namespace\__add64((namespace\__mul64((namespace\__divu64($l108, $l61)), $l79)), (namespace\__divu64($l57, $l62)));
if ((!(($l102 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN)))) { goto B1491; }
$l20 = (namespace\__loadF64((($l41 + (((($l110 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) + (-128.0);
$l22 = 0;
$l56 = 0;
$l33 = (namespace\__loadF64((($l53 + (((($l102 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) + (-128.0);
$l34 = $l21 + ($l33 * (1.402));
if ((($l34 <= (0.0)))) { goto B1533; }
$l35 = \floor(($l34 + (0.5)));
$l56 = (($l34 >= (255.0))) ? 4294967295 : ((($l35 > (255.0))) ? 255 : ((($l35 >= (0.0))) ? (namespace\__sat_u32($l35)) : 0));
B1533:
$l33 = ($l21 + ($l20 * (-0.344136))) + ($l33 * (-0.714136));
if ((($l33 <= (0.0)))) { goto B1542; }
$l34 = \floor(($l33 + (0.5)));
$l22 = (($l33 >= (255.0))) ? 4294967295 : ((($l34 > (255.0))) ? 255 : ((($l34 >= (0.0))) ? (namespace\__sat_u32($l34)) : 0));
B1542:
$l21 = $l21 + ($l20 * (1.772));
if (((((int)(($l21 <= (0.0)))) === 0))) { goto B1549; }
$l15 = 0;
goto B1492;
B1549:
$l20 = \floor(($l21 + (0.5)));
$l15 = (($l21 >= (255.0))) ? 4294967295 : ((($l20 > (255.0))) ? 255 : ((($l20 >= (0.0))) ? (namespace\__sat_u32($l20)) : 0));
B1492:
namespace\__storeI328($l14, $l56);
namespace\__storeI328((($l14 + 2) & 0xFFFFFFFF), $l15);
namespace\__storeI328((($l14 + 1) & 0xFFFFFFFF), $l22);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l51 = (\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1));
$l14 = ($l14 + 3) & 0xFFFFFFFF;
$l45 = (\is_int($v64 = $l45 + $l72) ? $v64 : namespace\__add64($l45, $l72));
$l57 = (\is_int($v64 = $l57 + $l76) ? $v64 : namespace\__add64($l57, $l76));
$l58 = (\is_int($v64 = $l58 + $l73) ? $v64 : namespace\__add64($l58, $l73));
continue 1;
B1491:
break;
}
namespace\f48(1641701901, 1528);
namespace\__trap();
B1484:
$l54 = ($l54 + $l81) & 0xFFFFFFFF;
$l16 = $l96;
continue 1;
}
B1462:
namespace\f45(1641701901, 1381);
namespace\__trap();
B1461:
$l91 = (\is_int($v64 = $l91 + $l65) ? $v64 : namespace\__add64($l91, $l65));
$l92 = ($l92 + $l83) & 0xFFFFFFFF;
$l93 = $l94;
continue 1;
}
B1054:
$l86 = ($l86 + $l84) & 0xFFFFFFFF;
continue 1;
}
B897:
$l15 = ($l15 + 64) & 0xFFFFFFFF;
$l51 = (\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1));
continue 1;
}
B888:
namespace\f45(1641701901, 940);
namespace\__trap();
B882:
namespace\f45(1641701901, 941);
namespace\__trap();
B877:
namespace\f45(1641701901, 931);
namespace\__trap();
B871:
namespace\f45(1641701901, 932);
namespace\__trap();
B868:
namespace\f45(1641701901, 926);
namespace\__trap();
B865:
namespace\f45(1641701901, 922);
namespace\__trap();
B796:
namespace\f48(1641701901, 899);
namespace\__trap();
B795:
namespace\f48(1641701901, 843);
namespace\__trap();
B794:
F1978::run(($l9 + 17696) & 0xFFFFFFFF);
F1978::run(($l9 + 18624) & 0xFFFFFFFF);
goto B133;
B793:
$l14 = ($l14 << (3 & 31)) & 0xFFFFFFFF;
namespace\__storeI64((((($l9 + 17528) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF), $l57);
namespace\__storeI64((((($l9 + 17560) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF), $l63);
$l51 = $l58;
continue 1;
}
B782:
F1978::run(($l9 + 17696) & 0xFFFFFFFF);
F1978::run(($l9 + 18624) & 0xFFFFFFFF);
goto B133;
B506:
if (((($l51 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { continue 1; }
$t278 = namespace\__loadI328U((($l40 + (($l52 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t279 = namespace\__loadI328U((($l14 + 4) & 0xFFFFFFFF));
$l47 = (($t278 << (8 & 31)) & 0xFFFFFFFF) | $t279;
continue 1;
B505:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l52 ^ \PHP_INT_MIN) < ($l45 ^ \PHP_INT_MIN)))) { continue 2; }
$l22 = ($l52 & 0xFFFFFFFF);
$l109 = (namespace\__loadI328U((($l40 + $l22) & 0xFFFFFFFF)));
if ((($l109 > 31))) { goto B1649; }
$l100 = $l109 & 15;
if ((($l100 > 3))) { goto B1649; }
$l58 = (\is_int($v64 = $l52 + 17) ? $v64 : namespace\__add64($l52, 17));
if (((($l45 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN)))) { goto B1649; }
namespace\__fill($__bloodpdfEngineM, ($l9 + 17400) & 0xFFFFFFFF, 0, 128);
$l14 = ($l41 + $l22) & 0xFFFFFFFF;
$l16 = 0;
$l15 = ($l9 + 17400) & 0xFFFFFFFF;
$l51 = 16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l51 === 0))) { goto B1666; }
$l52 = (namespace\__loadI648U($l14));
namespace\__storeI64($l15, $l52);
$l51 = (\is_int($v64 = $l51 + -1) ? $v64 : namespace\__add64($l51, -1));
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l15 = ($l15 + 8) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + $l52) ? $v64 : namespace\__add64($l16, $l52));
continue 1;
}
B1666:
$l52 = (\is_int($v64 = $l16 + $l58) ? $v64 : namespace\__add64($l16, $l58));
if ((!(($l45 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) { goto B1681; }
F1978::run(($l9 + 17696) & 0xFFFFFFFF);
F1978::run(($l9 + 18624) & 0xFFFFFFFF);
goto B133;
B1681:
F1977::run(($l9 + 17168) & 0xFFFFFFFF);
namespace\__storeI328($l9 + 17396, 1);
namespace\f93(($l9 + 15824) & 0xFFFFFFFF, $l16);
if ((((namespace\__loadI64($l9 + 17184)) === 0))) { goto B1692; }
namespace\f80((namespace\__loadI6432U($l9 + 17168)));
B1692:
namespace\__storeI64($l9 + 17184, (namespace\__loadI64($l9 + 15840)));
namespace\__storeI64($l9 + 17176, (namespace\__loadI64($l9 + 15832)));
namespace\__storeI64($l9 + 17168, (namespace\__loadI64($l9 + 15824)));
$l14 = ($l43 + $l22) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 !== 0))) { goto B1710; }
$l55 = 0;
$l22 = ($l9 + 17400) & 0xFFFFFFFF;
$l16 = 16;
$l14 = $l44;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B1648; }
$l56 = (namespace\__loadI32($l22));
if (((($l56 >= 0x80000000 ? $l56 - 0x100000000 : $l56) < namespace\__s32(1)))) { goto B1723; }
namespace\__storeI32((($l14 + 4294967228) & 0xFFFFFFFF), $l15);
namespace\__storeI32((($l14 + 68) & 0xFFFFFFFF), $l55);
$l53 = (int)((($l56 >= 0x80000000 ? $l56 - 0x100000000 : $l56) < namespace\__s32(0)));
$l54 = ($l15 + $l56) & 0xFFFFFFFF;
if ((($l53 !== ((int)((($l54 >= 0x80000000 ? $l54 - 0x100000000 : $l54) < ($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15))))))) { goto B1707; }
namespace\__storeI32($l14, ($l54 + 4294967295) & 0xFFFFFFFF);
$l15 = ($l55 + $l56) & 0xFFFFFFFF;
if ((($l53 !== ((int)((($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15) < ($l55 >= 0x80000000 ? $l55 - 0x100000000 : $l55))))))) { goto B1706; }
$l55 = $l15;
goto B1722;
B1723:
namespace\__storeI32($l14, 4294967295);
$l54 = $l15;
B1722:
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l22 = ($l22 + 8) & 0xFFFFFFFF;
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l15 = ($l54 << (1 & 31)) & 0xFFFFFFFF;
continue 1;
}
B1710:
$l15 = (namespace\__loadI328U($l14));
namespace\__storeI328((namespace\f69(($l9 + 17168) & 0xFFFFFFFF, 1, 3283403803)), $l15);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l14 = ($l14 + 1) & 0xFFFFFFFF;
continue 1;
}
B1707:
namespace\f45(1641701901, 682);
namespace\__trap();
B1706:
namespace\f45(1641701901, 688);
namespace\__trap();
B1649:
F1978::run(($l9 + 17696) & 0xFFFFFFFF);
F1978::run(($l9 + 18624) & 0xFFFFFFFF);
goto B133;
B1648:
$l14 = (((($l109 < 16)) ? (($l9 + 18624) & 0xFFFFFFFF) : (($l9 + 17696) & 0xFFFFFFFF)) + ((($l100 * 232) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F408::run($l14);
namespace\__copy($__bloodpdfEngineM, $l14, ($l9 + 17168) & 0xFFFFFFFF, 232);
continue 1;
}
break;
}
B295:
namespace\f45(1783214370, 147);
namespace\__trap();
B243:
$l54 = 0;
namespace\__storeI328($l9 + 15344, 0);
goto B130;
B242:
namespace\f48(1783214370, 107);
namespace\__trap();
B224:
$l27 = $l19;
$l54 = 0;
goto B129;
B137:
namespace\f64(($l9 + 15216) & 0xFFFFFFFF);
B136:
namespace\__copy($__bloodpdfEngineM, ($l9 + 14648) & 0xFFFFFFFF, ($l9 + 14928) & 0xFFFFFFFF, 280);
$l15 = 0;
namespace\__fill($__bloodpdfEngineM, ($l9 + 14928) & 0xFFFFFFFF, 0, 280);
$l16 = (namespace\__loadI64($l9 + 15208));
if (((($l16 & 255) === 1))) { goto B1797; }
F382::run(($l9 + 14648) & 0xFFFFFFFF);
goto B128;
B1797:
$l25 = 1;
$l26 = (((($l16 >> 32) & 4294967295)) & 0xFFFFFFFF);
F1387::run(($l9 + 12112) & 0xFFFFFFFF, ($l9 + 14648) & 0xFFFFFFFF, $l26, 1);
$l111 = (namespace\__loadF64($l9 + 14632));
$l21 = (namespace\__loadF64($l9 + 14616));
$l20 = (namespace\__loadF64($l9 + 14624));
namespace\__copy($__bloodpdfEngineM, ($l9 + 2976) & 0xFFFFFFFF, ($l9 + 12112) & 0xFFFFFFFF, 2504);
$l54 = 0;
namespace\__storeI328($l9 + 12112, 0);
F1388::run(($l9 + 12112) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l9 + 5488) & 0xFFFFFFFF, ($l9 + 14648) & 0xFFFFFFFF, 280);
$l23 = (($l20 > (0.0))) ? $l20 : (100.0);
$l24 = (($l21 > (0.0))) ? $l21 : (100.0);
$l15 = 1;
$l14 = 1;
$l22 = 1;
goto B127;
B135:
if ((($l26 !== 1))) { goto B132; }
if (((((namespace\__loadI328U($l9 + 15541)) & 255) !== 8))) { goto B132; }
if (((((int)(((namespace\__loadI64($l9 + 15504)) === 0))) === 0))) { goto B132; }
$l14 = (namespace\__loadI328U($l9 + 15537));
if ((($l14 !== 1))) { goto B1835; }
$l16 = 3;
goto B1834;
B1835:
if (($l14)) { goto B132; }
$l16 = 1;
B1834:
F1971::run(($l9 + 15752) & 0xFFFFFFFF, $l22, $l38, $l16);
if ((((namespace\__loadI328U($l9 + 15752)) === 0))) { goto B132; }
$l52 = (namespace\__loadI64($l9 + 15776));
$l51 = (namespace\__loadI64($l9 + 15768));
$l54 = (namespace\__loadI32($l9 + 15760));
if ((($l14 === 1))) { goto B134; }
namespace\f93(($l9 + 15728) & 0xFFFFFFFF, (\is_int($v64 = $l38 * 3) ? $v64 : namespace\__mul64($l38, 3)));
$l16 = $l38;
$l15 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B1865; }
if (((((int)(($l51 === 0))) === 0))) { goto B1864; }
namespace\f48(805025521, 113);
namespace\__trap();
B1865:
if ((($l52 === 0))) { goto B1873; }
namespace\f80($l54);
B1873:
$l52 = (namespace\__loadI64($l9 + 15744));
$l51 = (namespace\__loadI64($l9 + 15736));
$l54 = (namespace\__loadI32($l9 + 15728));
goto B134;
B1864:
$l14 = (namespace\__loadI328U($l15));
namespace\__storeI328((namespace\f69(($l9 + 15728) & 0xFFFFFFFF, 1, 1610051043)), $l14);
namespace\__storeI328((namespace\f69(($l9 + 15728) & 0xFFFFFFFF, 1, 1610051043)), $l14);
namespace\__storeI328((namespace\f69(($l9 + 15728) & 0xFFFFFFFF, 1, 1610051043)), $l14);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l51 = (\is_int($v64 = $l51 + -1) ? $v64 : namespace\__add64($l51, -1));
$l15 = ($l15 + 1) & 0xFFFFFFFF;
continue 1;
}
B134:
if ((!namespace\__ltu64($l51, ((\is_int($v64 = $l38 * 3) ? $v64 : namespace\__mul64($l38, 3)))))) { goto B1900; }
if ((($l52 === 0))) { goto B1903; }
namespace\f80($l54);
B1903:
if ((($l18 === 0))) { goto B1908; }
namespace\f80($l37);
B1908:
namespace\__storeI328($l9 + 15240, 0);
if (($l26)) { goto B131; }
F1982::run(($l9 + 15784) & 0xFFFFFFFF);
goto B131;
B1900:
$l39 = namespace\__divu64($l17, 12);
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === $l38))) { goto B1924; }
$l55 = namespace\__mul32((($l17 & 0xFFFFFFFF)), 3);
$t336 = namespace\__loadI328U((($l54 + $l55) & 0xFFFFFFFF));
$l21 = namespace\__fdiv(((float)$t336), (255.0));
$l53 = ($l55 + 2) & 0xFFFFFFFF;
$t337 = namespace\__loadI328U((($l54 + $l53) & 0xFFFFFFFF));
$l20 = namespace\__fdiv(((float)$t337), (255.0));
$l40 = ($l55 + 1) & 0xFFFFFFFF;
$t338 = namespace\__loadI328U((($l54 + $l40) & 0xFFFFFFFF));
$l33 = namespace\__fdiv(((float)$t338), (255.0));
$l16 = $l39;
$l14 = $l37;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B1923; }
$t340 = namespace\__loadF64($l14);
$t341 = namespace\__loadF64((($l14 + 8) & 0xFFFFFFFF));
$t342 = namespace\__loadF64((($l14 + 16) & 0xFFFFFFFF));
$t343 = namespace\__loadF64((($l14 + 24) & 0xFFFFFFFF));
$l34 = (namespace\f290(((($l21 * $t340) + ($l33 * $t341)) + ($l20 * $t342)) + $t343, 0.0, 1.0));
$l15 = ($l14 + 72) & 0xFFFFFFFF;
$t345 = namespace\__loadF64((($l14 + 32) & 0xFFFFFFFF));
$t346 = namespace\__loadF64((($l14 + 40) & 0xFFFFFFFF));
$t347 = namespace\__loadF64((($l14 + 48) & 0xFFFFFFFF));
$t348 = namespace\__loadF64((($l14 + 56) & 0xFFFFFFFF));
$l35 = (namespace\f290(((($l21 * $t345) + ($l33 * $t346)) + ($l20 * $t347)) + $t348, 0.0, 1.0));
$l26 = ($l14 + 64) & 0xFFFFFFFF;
$l22 = ($l14 + 80) & 0xFFFFFFFF;
$l56 = ($l14 + 88) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l14 = ($l14 + 96) & 0xFFFFFFFF;
$t350 = namespace\__loadF64($l26);
$t351 = namespace\__loadF64($l15);
$t352 = namespace\__loadF64($l22);
$t353 = namespace\__loadF64($l56);
$l20 = (namespace\f290(((($l21 * $t350) + ($l33 * $t351)) + ($l20 * $t352)) + $t353, 0.0, 1.0));
$l33 = $l35;
$l21 = $l34;
continue 1;
}
B1924:
if ((($l18 === 0))) { goto B1971; }
namespace\f80($l37);
B1971:
F277::run(($l9 + 15704) & 0xFFFFFFFF, (($l51 === 0)) ? 1299584 : $l54, $l51);
if ((($l52 === 0))) { goto B1977; }
namespace\f80($l54);
B1977:
namespace\__zero24($l31);
namespace\__storeI64($l30, (namespace\__loadI64($l9 + 15472)));
namespace\__storeI64($l30 + 8, (namespace\__loadI64($l9 + 15480)));
namespace\__storeI64($l30 + 16, (namespace\__loadI64($l9 + 15488)));
F254::run($l30);
namespace\__storeI64($l32, (namespace\__loadI64($l9 + 15704)));
namespace\__storeI64($l32 + 8, (namespace\__loadI64($l9 + 15712)));
namespace\__storeI64($l32 + 16, (namespace\__loadI64($l9 + 15720)));
namespace\__storeI32($l9 + 15320, $l27);
namespace\__storeI328($l9 + 15341, 8);
namespace\__storeI32($l9 + 15328, $l29);
namespace\__storeI32($l9 + 15324, $l28);
namespace\__storeI3216($l9 + 15342, 0);
namespace\__storeI64($l9 + 15332, 72058697844523008);
namespace\__storeI328($l9 + 15340, (namespace\__loadI328U($l9 + 15540)));
$l54 = 1;
namespace\__storeI328($l9 + 15240, 1);
if ((((namespace\__loadI328U($l9 + 15784)) !== 1))) { goto B2008; }
F1982::run(($l9 + 15784) & 0xFFFFFFFF);
B2008:
F336::run(($l9 + 15448) & 0xFFFFFFFF);
if (((F688::run($l1, $l32)) & 1)) { goto B129; }
$l54 = 0;
F327::run(($l1 + 4664) & 0xFFFFFFFF, 1060384, 0, 28, 0);
goto B130;
B1923:
$l14 = 0;
$l21 = $l21 * (255.0);
if ((($l21 <= (0.0)))) { goto B2023; }
$l34 = \floor(($l21 + (0.5)));
$l14 = (($l21 >= (255.0))) ? 4294967295 : ((($l34 > (255.0))) ? 255 : ((($l34 >= (0.0))) ? (namespace\__sat_u32($l34)) : 0));
B2023:
if ((($l52 !== 0))) { goto B2030; }
namespace\__store24($l9 + 19552, 0, $l51, $l54);
F1983::run(($l9 + 19552) & 0xFFFFFFFF, $l51, $l51, 1610051043);
$l52 = (namespace\__loadI64($l9 + 19568));
$l51 = (namespace\__loadI64($l9 + 19560));
$l54 = (namespace\__loadI32($l9 + 19552));
B2030:
namespace\__storeI328((($l54 + $l55) & 0xFFFFFFFF), $l14);
$l14 = 0;
$l15 = 0;
$l21 = $l33 * (255.0);
if ((($l21 <= (0.0)))) { goto B2048; }
$l33 = \floor(($l21 + (0.5)));
$l15 = (($l21 >= (255.0))) ? 4294967295 : ((($l33 > (255.0))) ? 255 : ((($l33 >= (0.0))) ? (namespace\__sat_u32($l33)) : 0));
B2048:
namespace\__storeI328((($l54 + $l40) & 0xFFFFFFFF), $l15);
$l21 = $l20 * (255.0);
if ((($l21 <= (0.0)))) { goto B2056; }
$l20 = \floor(($l21 + (0.5)));
$l14 = (($l21 >= (255.0))) ? 4294967295 : ((($l20 > (255.0))) ? 255 : ((($l20 >= (0.0))) ? (namespace\__sat_u32($l20)) : 0));
B2056:
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
namespace\__storeI328((($l54 + $l53) & 0xFFFFFFFF), $l14);
continue 1;
}
B133:
namespace\__storeI328($l9 + 15784, 0);
B132:
if ((($l18 !== 0))) { goto B2070; }
namespace\__storeI328($l9 + 15240, 0);
goto B131;
B2070:
namespace\f80($l37);
namespace\__storeI328($l9 + 15240, 0);
B131:
F336::run(($l9 + 15448) & 0xFFFFFFFF);
$l54 = 0;
B130:
$l27 = $l19;
B129:
$l18 = ($l27 << (32 & 63)) | 1;
$l14 = 1;
$l15 = 0;
$l22 = 0;
$l111 = 0.0;
goto B127;
B128:
$l25 = 1;
$l14 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l22 = 0;
$l111 = 0.0;
$l54 = 0;
B127:
$l21 = (namespace\__loadF64($l1 + 4848));
$l19 = (namespace\__loadI328U($l1 + 5005));
namespace\f562(($l9 + 64) & 0xFFFFFFFF, ($l12 + 1472) & 0xFFFFFFFF, $l4);
$l52 = (namespace\__loadI64($l9 + 72));
$l51 = (namespace\__loadI64($l9 + 64));
namespace\f562(($l9 + 48) & 0xFFFFFFFF, ($l12 + 1496) & 0xFFFFFFFF, $l5);
$l38 = (namespace\__loadI64($l9 + 56));
$l17 = (namespace\__loadI64($l9 + 48));
F1692::run(($l9 + 32) & 0xFFFFFFFF, $l13, $l3, 1247936);
$l39 = (namespace\__loadI64($l9 + 40));
$l45 = (namespace\__loadI64($l9 + 32));
F1692::run(($l9 + 16) & 0xFFFFFFFF, $l13, $l3, 1241232);
$l19 = $l19 & 1;
$l16 = (namespace\__loadI64($l9 + 24));
$l58 = (namespace\__loadI64($l9 + 16));
if ((($l51 !== 1))) { goto B2125; }
$l13 = 1;
$t387 = namespace\__loadI328U((($l12 + 3061) & 0xFFFFFFFF));
$t388 = namespace\__loadF64($l9 + 15680);
$t389 = namespace\__loadF64($l9 + 15696);
$t390 = namespace\__loadF64($l9 + 15648);
$t391 = namespace\__loadF64($l9 + 15664);
$l20 = (F563::run($t387, \unpack('e', \pack('q', $l52))[1], $t388, $t389, $t390, $t391));
goto B2124;
B2125:
$l13 = ($l45 & 0xFFFFFFFF);
$l20 = \unpack('e', \pack('q', $l39))[1];
B2124:
$l21 = ($l19) ? $l5 : $l21;
$l19 = (int)(($l5 < (0.0)));
$l51 = 1;
if ((($l17 !== 1))) { goto B2145; }
$t394 = namespace\__loadI328U((($l12 + 3061) & 0xFFFFFFFF));
$t395 = namespace\__loadF64($l9 + 15672);
$t396 = namespace\__loadF64($l9 + 15688);
$t397 = namespace\__loadF64($l9 + 15640);
$t398 = namespace\__loadF64($l9 + 15656);
$t399 = F1254::run($t394, \unpack('e', \pack('q', $l38))[1], $t395, $t396, $t397, $t398);
$l16 = \unpack('q', \pack('e', $t399))[1];
goto B2144;
B2145:
if ((((namespace\__loadI328U($l1 + 5005)) === 1))) { goto B2157; }
$l51 = $l58;
goto B2144;
B2157:
$l56 = (namespace\__loadI328U((($l12 + 1512) & 0xFFFFFFFF)));
$l16 = ($l56) ? 0 : $l16;
$l51 = ($l56) ? 0 : $l58;
B2144:
$l21 = ($l19) ? $l21 : $l5;
namespace\__storeI328($l9 + 12080, 0);
if ((($l14 === 0))) { goto B2172; }
$l19 = ($l17 & 0xFFFFFFFF);
$l56 = ($l51 & 0xFFFFFFFF);
$l5 = (namespace\__loadF64($l12 + 2952));
$l27 = (int)(($l5 > (0.001)));
if (((($l22 | $l27) === 0))) { goto B2178; }
$l5 = ($l27) ? $l5 : $l111;
goto B2177;
B2178:
$l5 = (($l23 > (0.001))) ? (namespace\__fdiv($l24, $l23)) : (1.0);
B2177:
F1984::run($l9, $l12, $l7, $l8, $l13, $l20, $l56, \unpack('e', \pack('q', $l16))[1], $l19, \unpack('e', \pack('q', $l38))[1], $l24, $l23, $l5, $l4, $l21, ($l9 + 15672) & 0xFFFFFFFF, ($l9 + 15640) & 0xFFFFFFFF);
$l28 = 0;
$l112 = 0.0;
$l34 = (namespace\__loadF64($l9 + 15672));
$l35 = (namespace\__loadF64($l9 + 15640));
$l20 = (namespace\__loadF64($l9 + 15696));
$l33 = (namespace\__loadF64($l9 + 15664));
$l21 = (namespace\__loadF64($l9 + 8));
$l5 = (namespace\__loadF64($l9));
goto B2171;
B2172:
F1746::run(($l9 + 12024) & 0xFFFFFFFF, $l1, $l2, $l3, $l12);
namespace\__storeI64($l9 + 12080, (namespace\__loadI64($l9 + 12040)));
namespace\__storeI64($l9 + 12088, (namespace\__loadI64($l9 + 12048)));
namespace\__storeI64($l9 + 12096, (namespace\__loadI64($l9 + 12056)));
namespace\__storeI64($l9 + 12104, (namespace\__loadI64($l9 + 12064)));
if (((($l7 & 255) !== 1))) { goto B2216; }
$l5 = 0.0;
$l20 = (namespace\__loadF64($l9 + 15696));
$l34 = (namespace\__loadF64($l9 + 15680));
$l33 = (namespace\__loadF64($l9 + 15664));
$l35 = (namespace\__loadF64($l9 + 15648));
$l8 = ((($l8 - $l20) - $l34) - $l33) - $l35;
if (((((int)(($l8 >= (0.0)))) === 0))) { goto B2215; }
$l5 = 0.0;
if ((($l8 == (0.0)))) { goto B2215; }
$l5 = $l8;
goto B2215;
B2216:
$t423 = namespace\__loadF64($l9 + 12024);
$l5 = ((($l13 & 255) === 1)) ? $l20 : $t423;
$l33 = (namespace\__loadF64($l9 + 15664));
$l35 = (namespace\__loadF64($l9 + 15648));
$l20 = (namespace\__loadF64($l9 + 15696));
$l34 = (namespace\__loadF64($l9 + 15680));
B2215:
$l28 = (namespace\__loadI32($l9 + 12072));
$l112 = (namespace\__loadF64($l9 + 12032));
$l5 = (F564::run($l12, $l5, $l4, $l34, $l20, $l35, $l33));
if ((($l51 !== 1))) { goto B2254; }
$l34 = (namespace\__loadF64($l9 + 15672));
$t433 = namespace\__loadF64($l9 + 15688);
$l35 = (namespace\__loadF64($l9 + 15640));
$t435 = namespace\__loadF64($l9 + 15656);
$l21 = (F1161::run($l12, \unpack('e', \pack('q', $l16))[1], $l21, $l34, $t433, $l35, $t435));
goto B2171;
B2254:
$l34 = (namespace\__loadF64($l9 + 15672));
$t438 = namespace\__loadF64($l9 + 15688);
$l35 = (namespace\__loadF64($l9 + 15640));
$t440 = namespace\__loadF64($l9 + 15656);
$l21 = (F1161::run($l12, $l112, $l21, $l34, $t438, $l35, $t440));
B2171:
$l36 = $l35 + $l34;
$l8 = $l33 + $l20;
if (((((int)(($l5 > (0.0)))) === 0))) { goto B2279; }
if (((((int)(($l21 > (0.0)))) === 0))) { goto B2279; }
$l20 = $l21;
$l33 = $l5;
$l19 = (namespace\__loadI328U($l12 + 3113));
if ((($l19 === 0))) { goto B2286; }
$l20 = $l21;
$l33 = $l5;
if (($l22 & (((int)(($l111 > (0.001)))) ^ 1))) { goto B2286; }
$l111 = (($l23 > (0.001))) ? (namespace\__fdiv($l24, $l23)) : (1.0);
$l113 = namespace\__fdiv($l5, $l21);
$l20 = $l23;
$l33 = $l24;
$t447 = ($l19 + 4294967295) & 0xFFFFFFFF;
if ($t447 === 0) { goto B2303; } elseif ($t447 === 1) { goto B2302; } elseif ($t447 === 2) { goto B2286; } elseif ($t447 === 3) { goto B2300; } else { goto B2303; }
B2303:
if (((((int)(($l111 > $l113))) === 0))) { goto B2301; }
goto B2299;
B2302:
if (((((int)(($l111 > $l113))) === 0))) { goto B2299; }
B2301:
$l33 = $l111 * $l21;
$l20 = $l21;
goto B2286;
B2300:
$l19 = (int)(($l111 > $l113));
$l20 = ($l19) ? $l5 : ($l111 * $l21);
$t450 = $l20;
$t451 = ((int)(($l24 <= $l20))) ^ 1;
$l20 = ($l19) ? (namespace\__fdiv($l5, $l111)) : $l21;
$l19 = $t451 | (((int)(($l23 <= $l20))) ^ 1);
$l33 = ($l19) ? $t450 : $l24;
$l20 = ($l19) ? $l20 : $l23;
goto B2286;
B2299:
$l20 = namespace\__fdiv($l5, $l111);
$l33 = $l5;
B2286:
$t452 = F1943::run(($l12 + 1136) & 0xFFFFFFFF, $l5 - $l33);
$l8 = $l8 + $t452;
$t453 = F1943::run(($l12 + 1160) & 0xFFFFFFFF, $l21 - $l20);
$l23 = $l36 + $t453;
goto B2278;
B2279:
$l20 = $l21;
$l33 = $l5;
$l23 = $l36;
B2278:
namespace\__storeI328($l9 + 6440, $l15);
namespace\__copy($__bloodpdfEngineM, (($l9 + 6440) & 0xFFFFFFFF) | 1, ($l9 + 5481) & 0xFFFFFFFF, 287);
namespace\__storeI32($l9 + 6728, $l26);
namespace\__copy($__bloodpdfEngineM, ($l9 + 6732) & 0xFFFFFFFF, ($l9 + 2972) & 0xFFFFFFFF, 2508);
namespace\__copy($__bloodpdfEngineM, ($l9 + 168) & 0xFFFFFFFF, ($l9 + 6440) & 0xFFFFFFFF, 2800);
F1985::run(($l9 + 168) & 0xFFFFFFFF, ($l9 + 6440) & 0xFFFFFFFF);
$l13 = (namespace\__loadI328U($l9 + 168));
if (($l13)) { goto B2348; }
$l22 = 12;
$l16 = 0;
$l56 = 0;
$l27 = 0;
$l17 = 0;
goto B2347;
B2348:
$l15 = ($l9 + 6448) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l9 + 11744) & 0xFFFFFFFF, $l15, 280);
namespace\__fill($__bloodpdfEngineM, $l15, 0, 280);
$l15 = (namespace\__loadI32($l9 + 6728));
$l26 = ($l9 + 6736) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l9 + 9240) & 0xFFFFFFFF, $l26, 2504);
namespace\__fill($__bloodpdfEngineM, $l26, 0, 2504);
namespace\__storeI64($l9 + 5968, 0);
namespace\__storeI64($l9 + 5960, 0);
namespace\__storeF64($l9 + 5984, $l20);
namespace\__storeF64($l9 + 5976, $l33);
$t457 = namespace\__loadI32($l12 + 3052);
F1389::run(($l9 + 144) & 0xFFFFFFFF, $l1, $l2, ($l9 + 11744) & 0xFFFFFFFF, $l15, ($l9 + 5960) & 0xFFFFFFFF, $t457, ($l9 + 9240) & 0xFFFFFFFF);
F382::run(($l9 + 11744) & 0xFFFFFFFF);
F300::run(0, 0, 0);
$l22 = 13;
$l17 = (namespace\__loadI64($l9 + 160));
$l16 = (namespace\__loadI64($l9 + 152));
$l27 = (namespace\__loadI32($l9 + 148));
$l56 = (namespace\__loadI32($l9 + 144));
B2347:
$l24 = (namespace\__loadF64($l9 + 15656));
$l111 = (namespace\__loadF64($l9 + 15688));
$l114 = (namespace\__loadF64($l9 + 15696));
$t465 = namespace\__loadF64($l9 + 15680);
$l115 = (namespace\__loadF64($l9 + 15664));
$t467 = namespace\__loadF64($l9 + 15648);
$l113 = ((($l5 + $l114) + $t465) + $l115) + $t467;
F1986::run($l12, $l4, $l113, $l7, ($l9 + 15608) & 0xFFFFFFFF);
$l19 = (namespace\__loadI328U($l9 + 12080));
if (($l14)) { goto B2405; }
if (((((int)(($l5 > (0.0)))) === 0))) { goto B2404; }
if (((((int)(($l21 > (0.0)))) === 0))) { goto B2403; }
$l26 = 0;
$l15 = 0;
if (((($l19 & 255) === 0))) { goto B2400; }
namespace\__storeI64($l9 + 6432, (namespace\__loadI64($l9 + 12104)));
namespace\__storeI64($l9 + 6424, (namespace\__loadI64($l9 + 12096)));
namespace\__storeI64($l9 + 6416, (namespace\__loadI64($l9 + 12088)));
$t476 = namespace\__loadF64($l12 + 2832);
$l4 = (F110::run($l2, $l28, $t476));
$t478 = namespace\__loadF64($l12 + 2832);
$l5 = (F111::run($l2, $l28, $t478));
$t480 = namespace\__loadF64($l12 + 2832);
$t481 = namespace\__loadF64($l12 + 2848);
$t482 = namespace\__loadI328U($l12 + 3126);
$t483 = namespace\__loadI328U($l12 + 3127);
F1307::run(($l9 + 6104) & 0xFFFFFFFF, $l2, $l28, ($l9 + 6416) & 0xFFFFFFFF, $t480, ($l12 + 3052) & 0xFFFFFFFF, $l115 + $l114, ((($l4 + ((($l112 > (0.0))) ? $l112 : $l21)) - $l5) * (0.5)) + $l36, $t481, 0.0, $t482, $t483);
if ((((namespace\__loadI64($l9 + 6432)) < 1))) { goto B2433; }
namespace\f64(($l9 + 6416) & 0xFFFFFFFF);
B2433:
$l14 = ($l1 + 2776) & 0xFFFFFFFF;
$l15 = (F119::run($l14, ($l9 + 6104) & 0xFFFFFFFF));
F120::run(($l9 + 6104) & 0xFFFFFFFF);
$t487 = namespace\__loadI64($l1 + 2648);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t487 ^ \PHP_INT_MIN)))) { goto B2402; }
$l26 = 1;
$l12 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2640)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20));
if ((($l12 === 0))) { goto B2400; }
F102::run($l14, $l15, $l12);
goto B2400;
B2405:
$l26 = 0;
$l15 = 0;
if (((($l19 & 255) !== 1))) { goto B2400; }
F914::run(($l9 + 12080) & 0xFFFFFFFF);
goto B2401;
B2404:
$l26 = 0;
$l15 = 0;
if (((($l19 & 255) !== 1))) { goto B2400; }
F914::run(($l9 + 12080) & 0xFFFFFFFF);
goto B2401;
B2403:
$l26 = 0;
$l15 = 0;
if (((($l19 & 255) !== 1))) { goto B2400; }
F914::run(($l9 + 12080) & 0xFFFFFFFF);
goto B2401;
B2402:
namespace\f48(1783214370, 738);
namespace\__trap();
B2401:
$l26 = 0;
$l15 = 0;
B2400:
$l14 = ($l9 + 5896) & 0xFFFFFFFF;
namespace\__storeI64($l14, (namespace\__loadI64($l9 + 15672)));
namespace\__storeI64($l14 + 8, (namespace\__loadI64($l9 + 15680)));
namespace\__storeI64($l14 + 16, (namespace\__loadI64($l9 + 15688)));
namespace\__storeI64($l14 + 24, (namespace\__loadI64($l9 + 15696)));
$l14 = ($l9 + 5928) & 0xFFFFFFFF;
namespace\__storeI64($l14, (namespace\__loadI64($l9 + 15640)));
namespace\__storeI64($l14 + 8, (namespace\__loadI64($l9 + 15648)));
namespace\__storeI64($l14 + 16, (namespace\__loadI64($l9 + 15656)));
namespace\__storeI64($l14 + 24, (namespace\__loadI64($l9 + 15664)));
namespace\__storeI64($l9 + 5888, (namespace\__loadI64($l9 + 15632)));
namespace\__storeI64($l9 + 5880, (namespace\__loadI64($l9 + 15624)));
namespace\__storeI64($l9 + 5872, (namespace\__loadI64($l9 + 15616)));
namespace\__storeI64($l9 + 5864, (namespace\__loadI64($l9 + 15608)));
$l14 = (F140::run(($l1 + 3024) & 0xFFFFFFFF, ($l9 + 5864) & 0xFFFFFFFF));
namespace\__storeF64($l9 + 5856, ((($l21 + $l34) + $l111) + $l35) + $l24);
namespace\__storeF64($l9 + 5848, $l113);
namespace\__storeI64($l9 + 5840, 0);
namespace\__storeI64($l9 + 5832, 0);
namespace\__storeI64($l9 + 120, 0);
namespace\__storeI64($l9 + 128, 0);
namespace\__storeI64($l9 + 136, 0);
F141::run(($l9 + 5992) & 0xFFFFFFFF, $l22, ($l9 + 5832) & 0xFFFFFFFF, $l10, $l14, $l15, $l26, ($l9 + 120) & 0xFFFFFFFF);
if ((($l13 === 0))) { goto B2518; }
namespace\__storeI328($l9 + 6099, (namespace\__loadI328U($l9 + 6099)) | 8);
B2518:
namespace\__storeF64($l9 + 5824, $l20);
namespace\__storeF64($l9 + 5816, $l33);
namespace\__storeF64($l9 + 5808, $l23);
namespace\__storeF64($l9 + 5800, $l8);
$t510 = namespace\__loadI32($l1 + 3152);
$t511 = namespace\__loadI64($l1 + 3160);
$l14 = ($l1 + 4352) & 0xFFFFFFFF;
F142::run(($l9 + 5992) & 0xFFFFFFFF, ($l9 + 5800) & 0xFFFFFFFF, $t510, $t511, $l14);
if (($l25 & ((int)(($l16 === 0))))) { goto B2534; }
$l51 = (F143::run(($l9 + 5992) & 0xFFFFFFFF, $l14));
$l38 = (namespace\__loadI64($l1 + 4360));
if ((!(($l51 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B2532; }
$l12 = (namespace\__loadI32($l1 + 4352));
if ((((namespace\__loadI64($l1 + 4368)) !== 0))) { goto B2545; }
namespace\__store24($l9 + 19552, 0, $l38, $l12);
namespace\f144(($l9 + 19552) & 0xFFFFFFFF, $l38, $l38, 3566428741);
$l12 = (namespace\__loadI32($l9 + 19552));
$l38 = (namespace\__loadI64($l9 + 19560));
namespace\__store24($l1 + 4352, (namespace\__loadI64($l9 + 19568)), $l38, $l12);
B2545:
$l15 = namespace\__mul32((($l51 & 0xFFFFFFFF)), 696);
namespace\__storeI64((($l12 + $l15) & 0xFFFFFFFF) + 648, $l18);
namespace\__storeI328((((namespace\__loadI32($l14)) + $l15) & 0xFFFFFFFF) + 688, $l54);
$l14 = ((namespace\__loadI32($l14)) + $l15) & 0xFFFFFFFF;
$t524 = namespace\__loadI32($l14 + 240);
$t525 = namespace\__loadI64($l14 + 248);
$t526 = namespace\__loadI64($l14 + 256);
F300::run($t524, $t525, $t526);
namespace\__storeI64($l14 + 256, $l17);
namespace\__storeI64($l14 + 248, $l16);
namespace\__storeI32($l14 + 244, $l27);
namespace\__storeI32($l14 + 240, $l56);
goto B2533;
B2534:
F300::run($l56, 0, $l17);
B2533:
F905::run($l1, ($l9 + 5992) & 0xFFFFFFFF, $l3, $l6);
F999::run($l1, $l2, ($l9 + 5992) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l0, ($l9 + 5992) & 0xFFFFFFFF, 112);
if ((((namespace\__loadI328U($l9 + 6440)) !== 1))) { goto B2585; }
F1987::run(($l9 + 6440) & 0xFFFFFFFF);
B2585:
$__bloodpdfEngineG0 = ($l9 + 21600) & 0xFFFFFFFF;
return;
B2532:
namespace\f48(1783214370, 819);
namespace\__trap();
}
}
