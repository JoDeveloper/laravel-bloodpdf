<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F364 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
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
$l59 = 0.0;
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
$l79 = 0.0;
$l80 = 0.0;
$l81 = 0.0;
$l82 = 0.0;
$l83 = 0.0;
$l84 = 0.0;
$l85 = 0;
$l86 = 0.0;
$l87 = 0.0;
$l88 = 0.0;
$l89 = 0.0;
$l90 = 0.0;
$l91 = 0.0;
$l92 = 0.0;
$l93 = 0.0;
$l94 = 0.0;
$l95 = 0.0;
$l96 = 0.0;
$l97 = 0.0;
$l98 = 0;
$l99 = 0.0;
$l100 = 0.0;
$l101 = 0;
$l102 = 0.0;
$l103 = 0.0;
$l104 = 0;
$l105 = 0;
$l106 = 0;
$l107 = 0;
$l108 = 0;
$l109 = 0;
$l110 = 0;
$l111 = 0;
$l112 = 0;
$l113 = 0;
$l114 = 0;
$l115 = 0;
$l116 = 0;
$l117 = 0;
$l118 = 0;
$l119 = 0;
$l120 = 0.0;
$l121 = 0;
$l122 = 0;
$l123 = 0;
$l124 = 0;
$l125 = 0;
$l126 = 0.0;
$l127 = 0;
$l128 = 0;
$l129 = 0;
$l130 = 0;
$l131 = 0;
$l132 = 0.0;
$l133 = 0;
$l134 = 0;
$l135 = 0;
$l136 = 0;
$l137 = 0;
$l138 = 0.0;
$l139 = 0.0;
$l140 = 0.0;
$l141 = 0.0;
$l142 = 0.0;
$l143 = 0;
$l144 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 12784) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
namespace\__fill($__bloodpdfEngineM, ($l8 + 12552) & 0xFFFFFFFF, 0, 40);
namespace\f65(($l8 + 600) & 0xFFFFFFFF, $l1);
$l9 = 0;
namespace\__storeI64($l8 + 12740, 0);
$l10 = 1097744;
namespace\__storeI32($l8 + 12736, 1097744);
namespace\__storeI64($l8 + 12748, 0);
namespace\__storeI32($l8 + 12756, 0);
$l11 = (namespace\__loadI64($l8 + 616));
namespace\__storeI64($l8 + 12776, $l11);
$l12 = (namespace\__loadI64($l8 + 608));
namespace\__storeI64($l8 + 12768, $l12);
namespace\__storeI32($l8 + 12764, (namespace\__loadI32($l8 + 604)));
$l13 = (namespace\__loadI32($l8 + 600));
namespace\__storeI32($l8 + 12760, $l13);
$l14 = (int)(($l11 < -6917529027641081856));
$l12 = ($l14) ? (((($l11 >> 56) & 255)) & 31) : $l12;
if ((($l12 === 0))) { goto B162; }
$l15 = ($l14) ? (($l8 + 12760) & 0xFFFFFFFF) : $l13;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = $l9;
$l13 = ($l15 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l9))) { goto B169; }
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l17 = (namespace\__loadI328U($l13));
$t7 = ($l17 + 4294967256) & 0xFFFFFFFF;
if ($t7 === 0) { goto B184; } elseif ($t7 === 1) { goto B183; } else { goto B182; }
B184:
$l13 = ($l14 + 1) & 0xFFFFFFFF;
if (((($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) < ($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14)))) { goto B176; }
$l14 = $l13;
continue 2;
B183:
$l14 = ($l14 - ((int)((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) > namespace\__s32(0))))) & 0xFFFFFFFF;
continue 2;
B182:
$l13 = ($l13 + 1) & 0xFFFFFFFF;
if (($l14)) { continue 1; }
break;
}
$l13 = ($l17 + 4294967283) & 0xFFFFFFFF;
if ((($l13 > 31))) { goto B175; }
if ((((((1 << ($l13 & 31)) & 0xFFFFFFFF) & 2148007937) === 0))) { goto B175; }
goto B174;
B176:
namespace\f45(502621601, 17);
namespace\__trap();
B175:
$l14 = 0;
if ((((($l17 + 4294967287) & 0xFFFFFFFF) >= 2))) { continue 1; }
B174:
break;
}
if ((!(($l16 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B169; }
$l18 = 0;
$l10 = 1097744;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
if ((($l11 >= 1))) { goto B161; }
goto B160;
B169:
F1081::run(($l8 + 584) & 0xFFFFFFFF, ($l8 + 12760) & 0xFFFFFFFF, 1241224);
if ((((namespace\__loadI64($l8 + 584)) !== 0))) { goto B238; }
$l9 = (namespace\__loadI64($l8 + 592));
goto B237;
B238:
$l9 = (namespace\__loadI64($l8 + 12776));
$t19 = namespace\__loadI64($l8 + 12768);
$l9 = (($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t19;
B237:
$l19 = 0;
$l20 = 0;
$l18 = 0;
$l10 = 1097744;
if ((($l9 === 0))) { goto B255; }
namespace\f67(($l8 + 560) & 0xFFFFFFFF, ($l8 + 12760) & 0xFFFFFFFF, 0, $l9);
$l19 = (namespace\__loadI64($l8 + 576));
$l20 = (namespace\__loadI64($l8 + 568));
$l18 = (namespace\__loadI32($l8 + 564));
$l10 = (namespace\__loadI32($l8 + 560));
B255:
$l12 = (namespace\__loadI64($l8 + 12776));
$t26 = namespace\__loadI64($l8 + 12768);
$l12 = (($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t26;
$l27 = ($l8 + 12568) & 0xFFFFFFFF;
$l15 = (($l8 + 12592) & 0xFFFFFFFF) | 4;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l9 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B283; }
$t28 = namespace\__loadI32($l8 + 12760);
$l16 = (namespace\__loadI64($l8 + 12776));
$l13 = (((($l16 < -6917529027641081856)) ? (($l8 + 12760) & 0xFFFFFFFF) : $t28) + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l13)) === 58))) { goto B286; }
$l26 = 0;
if ((($l16 >= 1))) { goto B161; }
goto B160;
B286:
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l14 = 0;
$l16 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l9 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 !== $l9))) { goto B305; }
$l9 = $l12;
goto B281;
B305:
$l17 = (namespace\__loadI328U($l13));
$t35 = ($l17 + 4294967256) & 0xFFFFFFFF;
if ($t35 === 0) { goto B314; } elseif ($t35 === 1) { goto B312; } else { goto B313; }
B314:
$l17 = ($l14 + 1) & 0xFFFFFFFF;
if (((($l17 >= 0x80000000 ? $l17 - 0x100000000 : $l17) < ($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14)))) { goto B282; }
$l14 = $l17;
goto B311;
B313:
if ((($l17 !== 58))) { goto B311; }
if ((($l14 === 0))) { goto B281; }
goto B311;
B312:
$l14 = ($l14 - ((int)((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) > namespace\__s32(0))))) & 0xFFFFFFFF;
B311:
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
B283:
$l26 = 1;
if ((((namespace\__loadI64($l8 + 12776)) >= 1))) { goto B161; }
goto B160;
B282:
namespace\f45(1547257062, 101);
namespace\__trap();
B281:
namespace\f67(($l8 + 536) & 0xFFFFFFFF, ($l8 + 12760) & 0xFFFFFFFF, $l16, $l9);
namespace\__storeI64($l8 + 12728, (namespace\__loadI64($l8 + 552)));
namespace\__storeI64($l8 + 12720, (namespace\__loadI64($l8 + 544)));
namespace\__storeI64($l8 + 12712, (namespace\__loadI64($l8 + 536)));
F884::run(($l8 + 512) & 0xFFFFFFFF, ($l8 + 12712) & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l8 + 528));
namespace\__storeI64($l8 + 12704, $l16);
namespace\__storeI64($l8 + 12696, (namespace\__loadI64($l8 + 520)));
namespace\__storeI64($l8 + 12688, (namespace\__loadI64($l8 + 512)));
if (((((namespace\f66(($l8 + 12688) & 0xFFFFFFFF, 1241080)) & 1) === 0))) { goto B370; }
if (((((namespace\f885(($l8 + 12688) & 0xFFFFFFFF, 1244712)) & 1) === 0))) { goto B365; }
if ((($l16 < 1))) { goto B377; }
namespace\f64(($l8 + 12688) & 0xFFFFFFFF);
B377:
$l16 = (namespace\__loadI64($l8 + 12728));
$t53 = namespace\__loadI64($l8 + 12720);
$l16 = (($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $t53;
$l11 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
if (((($l16 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B366; }
namespace\f67(($l8 + 488) & 0xFFFFFFFF, ($l8 + 12712) & 0xFFFFFFFF, 4, $l11);
$l16 = (namespace\__loadI64($l8 + 504));
$l11 = (namespace\__loadI64($l8 + 496));
$l13 = (namespace\__loadI32($l8 + 492));
$l14 = (namespace\__loadI32($l8 + 488));
if ((((namespace\__loadI64($l8 + 12728)) < 1))) { goto B398; }
namespace\f64(($l8 + 12712) & 0xFFFFFFFF);
B398:
namespace\__storeI64($l8 + 4600, $l16);
namespace\__storeI64($l8 + 4592, $l11);
namespace\__storeI32($l8 + 4588, $l13);
namespace\__storeI32($l8 + 4584, $l14);
namespace\f65(($l8 + 464) & 0xFFFFFFFF, ($l8 + 4584) & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l8 + 480));
$l11 = (namespace\__loadI64($l8 + 472));
$l13 = (namespace\__loadI32($l8 + 468));
$l14 = (namespace\__loadI32($l8 + 464));
if ((((namespace\__loadI64($l8 + 4600)) < 1))) { goto B417; }
namespace\f64(($l8 + 4584) & 0xFFFFFFFF);
B417:
namespace\__storeI64($l8 + 12680, $l16);
namespace\__storeI64($l8 + 12672, $l11);
namespace\__storeI32($l8 + 12668, $l13);
namespace\__storeI32($l8 + 12664, $l14);
F884::run(($l8 + 440) & 0xFFFFFFFF, ($l8 + 12664) & 0xFFFFFFFF);
$l28 = (namespace\__loadI64($l8 + 456));
namespace\__storeI64($l8 + 12656, $l28);
$l11 = (namespace\__loadI64($l8 + 448));
namespace\__storeI64($l8 + 12648, $l11);
namespace\__storeI32($l8 + 12644, (namespace\__loadI32($l8 + 444)));
$l13 = (namespace\__loadI32($l8 + 440));
namespace\__storeI32($l8 + 12640, $l13);
$l16 = (namespace\__loadI64($l8 + 12680));
namespace\__storeI64($l8 + 4432, $l16);
namespace\__storeI64($l8 + 4416, (namespace\__loadI64($l8 + 12664)));
namespace\__storeI64($l8 + 4424, (namespace\__loadI64($l8 + 12672)));
if ((($l16 > 0))) { goto B447; }
if ((($l16 !== -5764607523034234880))) { goto B446; }
B447:
namespace\f73(($l8 + 4416) & 0xFFFFFFFF);
B446:
namespace\__storeI64($l15, 0);
namespace\__storeI64($l15 + 8, 0);
namespace\__storeI32($l15 + 16, 0);
namespace\__storeI64($l8 + 12632, (namespace\__loadI64($l8 + 4432)));
namespace\__storeI64($l8 + 12624, (namespace\__loadI64($l8 + 4424)));
namespace\__storeI64($l8 + 12616, (namespace\__loadI64($l8 + 4416)));
namespace\__storeI32($l8 + 12592, 1097744);
$l16 = 1;
$l14 = (int)(($l28 < -6917529027641081856));
$l11 = ($l14) ? (((($l28 >> 56) & 255)) & 31) : $l11;
$l29 = (((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : 1;
$l13 = ($l14) ? (($l8 + 12640) & 0xFFFFFFFF) : $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === $l16))) { goto B369; }
$l30 = (\is_int($v64 = $l16 + 2) ? $v64 : namespace\__add64($l16, 2));
if ((!(($l30 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B474; }
$l14 = ((namespace\__loadI328U($l13)) + 4294967287) & 0xFFFFFFFF;
if ((($l14 > 23))) { goto B474; }
if ((((((1 << ($l14 & 31)) & 0xFFFFFFFF) & 8388635) === 0))) { goto B474; }
if ((((namespace\__loadI328U((($l13 + 1) & 0xFFFFFFFF))) !== 111))) { goto B474; }
if ((((namespace\__loadI328U((($l13 + 2) & 0xFFFFFFFF))) !== 102))) { goto B474; }
$l14 = ((namespace\__loadI328U((($l13 + 3) & 0xFFFFFFFF))) + 4294967287) & 0xFFFFFFFF;
if ((($l14 > 23))) { goto B474; }
if ((((1 << ($l14 & 31)) & 0xFFFFFFFF) & 8388635)) { goto B368; }
B474:
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l13 = ($l13 + 1) & 0xFFFFFFFF;
continue 1;
}
B370:
if ((((namespace\__loadI64($l8 + 12728)) < 1))) { goto B363; }
goto B364;
B369:
if ((($l28 < 1))) { goto B507; }
namespace\f64(($l8 + 12640) & 0xFFFFFFFF);
B507:
$l31 = 1;
if ((((namespace\__loadI64($l8 + 12680)) < 1))) { goto B367; }
namespace\f64(($l8 + 12664) & 0xFFFFFFFF);
goto B367;
B368:
if ((($l28 < 1))) { goto B519; }
namespace\f64(($l8 + 12640) & 0xFFFFFFFF);
B519:
namespace\f67(($l8 + 416) & 0xFFFFFFFF, ($l8 + 12664) & 0xFFFFFFFF, 0, $l16);
namespace\__storeI64($l8 + 4576, (namespace\__loadI64($l8 + 432)));
namespace\__storeI64($l8 + 4568, (namespace\__loadI64($l8 + 424)));
namespace\__storeI64($l8 + 4560, (namespace\__loadI64($l8 + 416)));
namespace\f65(($l8 + 392) & 0xFFFFFFFF, ($l8 + 4560) & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l8 + 408));
$l29 = (namespace\__loadI64($l8 + 400));
$l13 = (namespace\__loadI32($l8 + 396));
$l14 = (namespace\__loadI32($l8 + 392));
if ((((namespace\__loadI64($l8 + 4576)) < 1))) { goto B540; }
namespace\f64(($l8 + 4560) & 0xFFFFFFFF);
B540:
if ((((namespace\__loadI64($l8 + 12632)) < 1))) { goto B546; }
namespace\f64(($l8 + 12616) & 0xFFFFFFFF);
B546:
namespace\__storeI64($l8 + 12632, $l16);
namespace\__storeI64($l8 + 12624, $l29);
namespace\__storeI32($l8 + 12620, $l13);
namespace\__storeI32($l8 + 12616, $l14);
namespace\f67(($l8 + 368) & 0xFFFFFFFF, ($l8 + 12664) & 0xFFFFFFFF, $l30, $l11);
$l16 = (namespace\__loadI64($l8 + 384));
$l11 = (namespace\__loadI64($l8 + 376));
$l13 = (namespace\__loadI32($l8 + 372));
$l14 = (namespace\__loadI32($l8 + 368));
if ((((namespace\__loadI64($l8 + 12680)) < 1))) { goto B565; }
namespace\f64(($l8 + 12664) & 0xFFFFFFFF);
B565:
namespace\__storeI64($l8 + 4552, $l16);
namespace\__storeI64($l8 + 4544, $l11);
namespace\__storeI32($l8 + 4540, $l13);
namespace\__storeI32($l8 + 4536, $l14);
namespace\f65(($l8 + 344) & 0xFFFFFFFF, ($l8 + 4536) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l8 + 360));
$l16 = (namespace\__loadI64($l8 + 352));
$l14 = (namespace\__loadI32($l8 + 348));
$l13 = (namespace\__loadI32($l8 + 344));
if ((((namespace\__loadI64($l8 + 4552)) < 1))) { goto B584; }
namespace\f64(($l8 + 4536) & 0xFFFFFFFF);
B584:
namespace\__storeI32($l8 + 12596, $l14);
namespace\__storeI32($l8 + 12592, $l13);
namespace\__storeI64($l8 + 12608, $l11);
namespace\__storeI64($l8 + 12600, $l16);
$l14 = (int)(($l11 < -6917529027641081856));
$l16 = ($l14) ? (((($l11 >> 56) & 255)) & 31) : $l16;
if ((($l16 === 0))) { goto B595; }
$l13 = ($l14) ? (($l8 + 12592) & 0xFFFFFFFF) : $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B594; }
$l14 = (namespace\__loadI328U($l13));
$l17 = ($l14 + 4294967287) & 0xFFFFFFFF;
if ((($l17 > 23))) { goto B605; }
if ((((1 << ($l17 & 31)) & 0xFFFFFFFF) & 8388635)) { goto B595; }
B605:
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l13 = ($l13 + 1) & 0xFFFFFFFF;
if (((($l14 & 254) !== 40))) { continue 1; }
break;
}
B595:
if ((($l11 < 1))) { goto B621; }
namespace\f64(($l8 + 12592) & 0xFFFFFFFF);
B621:
if ((((namespace\__loadI64($l8 + 12632)) < 1))) { goto B626; }
namespace\f64(($l8 + 12616) & 0xFFFFFFFF);
B626:
$l26 = 0;
if ((((namespace\__loadI64($l8 + 12776)) >= 1))) { goto B161; }
goto B160;
B594:
$l31 = (int)(($l11 < 1));
B367:
F2094::run(($l8 + 12552) & 0xFFFFFFFF, ($l8 + 12616) & 0xFFFFFFFF, 0);
if ((((namespace\__loadI64($l8 + 12632)) < 1))) { goto B641; }
namespace\f64(($l8 + 12616) & 0xFFFFFFFF);
B641:
if ((((namespace\__loadI328U($l8 + 12552)) !== 1))) { goto B648; }
$l13 = (namespace\__loadI32($l8 + 12568));
namespace\__storeI64($l27, 0);
$l16 = (namespace\__loadI64($l8 + 12576));
namespace\__storeI64($l27 + 8, 0);
$l11 = (namespace\__loadI64($l8 + 12584));
namespace\__storeI64($l27 + 16, 0);
$l14 = (namespace\__loadI32($l8 + 12564));
$l17 = (namespace\__loadI32($l8 + 12560));
F2103::run($l13, $l16, $l11);
if (((((int)(($l16 === 0))) === 0))) { goto B647; }
if ((((namespace\__loadI64($l8 + 12752)) < 1))) { goto B668; }
namespace\f64(($l8 + 12736) & 0xFFFFFFFF);
B668:
namespace\__storeI64($l8 + 12752, (namespace\__loadI64($l8 + 12608)));
namespace\__storeI64($l8 + 12744, (namespace\__loadI64($l8 + 12600)));
namespace\__storeI64($l8 + 12736, (namespace\__loadI64($l8 + 12592)));
$l23 = 1;
$l21 = $l14;
$l22 = $l17;
continue 1;
B648:
if (($l31)) { goto B685; }
namespace\f64(($l8 + 12592) & 0xFFFFFFFF);
B685:
$l26 = 0;
if ((((namespace\__loadI64($l8 + 12776)) >= 1))) { goto B161; }
goto B160;
B647:
if (($l31)) { goto B696; }
namespace\f64(($l8 + 12592) & 0xFFFFFFFF);
B696:
$l26 = 0;
if ((((namespace\__loadI64($l8 + 12776)) >= 1))) { goto B161; }
goto B160;
B366:
namespace\f45(1547257062, 159);
namespace\__trap();
B365:
if ((((namespace\__loadI64($l8 + 12728)) < 1))) { goto B363; }
B364:
namespace\f64(($l8 + 12712) & 0xFFFFFFFF);
B363:
$l13 = (namespace\f63(1241248, ($l8 + 12688) & 0xFFFFFFFF));
if ((($l16 < 1))) { goto B718; }
namespace\f64(($l8 + 12688) & 0xFFFFFFFF);
B718:
$t156 = $l13;
if ($t156 === 0) { goto B727; } elseif ($t156 === 1) { goto B726; } elseif ($t156 === 2) { goto B725; } elseif ($t156 === 3) { goto B724; } else { goto B723; }
B727:
$l24 = 1;
$l25 = $l25 | 1;
continue 1;
B726:
$l24 = ($l24 & 255) ? $l24 : 4;
$l25 = $l25 | 2;
continue 1;
B725:
$l24 = ($l24 & 255) ? $l24 : 2;
$l25 = $l25 | 4;
continue 1;
B724:
$l24 = ($l24 & 255) ? $l24 : 3;
$l25 = $l25 | 8;
continue 1;
B723:
break;
}
$l26 = 0;
if ((((namespace\__loadI64($l8 + 12776)) < 1))) { goto B160; }
goto B161;
B162:
$l26 = 1;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
if ((($l11 < 1))) { goto B160; }
B161:
namespace\f64(($l8 + 12760) & 0xFFFFFFFF);
B160:
$l32 = ($l0 + 736) & 0xFFFFFFFF;
$l33 = ($l0 + 712) & 0xFFFFFFFF;
$l34 = ($l0 + 864) & 0xFFFFFFFF;
$l35 = ($l0 + 848) & 0xFFFFFFFF;
$l36 = ($l0 + 832) & 0xFFFFFFFF;
$l37 = ($l0 + 816) & 0xFFFFFFFF;
namespace\__zero24($l8 + 12448);
namespace\__storeI64($l8 + 12200, 0);
namespace\__storeI64($l8 + 12207, 0);
namespace\__storeI64($l8 + 12184, 0);
namespace\__storeI64($l8 + 12191, 0);
namespace\__storeI64($l8 + 12168, 0);
namespace\__storeI64($l8 + 12175, 0);
namespace\__storeI64($l8 + 12152, 0);
namespace\__storeI64($l8 + 12159, 0);
namespace\__storeI64($l8 + 12128, 0);
namespace\__storeI64($l8 + 12136, 0);
namespace\__storeI64($l8 + 12144, 0);
$l9 = (namespace\__loadI64($l2 + 16));
$t161 = namespace\__loadI64($l2 + 8);
$l13 = (int)(($l9 < -6917529027641081856));
$l12 = ($l13) ? (((($l9 >> 56) & 255)) & 31) : $t161;
$t162 = namespace\__loadI32($l2);
$l27 = ($l13) ? $l2 : $t162;
$l38 = ((($l8 + 4616) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l39 = ((($l8 + 4648) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l40 = ((($l8 + 4672) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l41 = ((($l8 + 4696) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l42 = ((($l8 + 4720) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l43 = ((($l8 + 4744) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l44 = ((($l8 + 4768) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l45 = ((($l8 + 4792) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l46 = ((($l8 + 4816) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l47 = ($l8 + 8949) & 0xFFFFFFFF;
$l48 = ($l8 + 8849) & 0xFFFFFFFF;
$l49 = ($l8 + 8825) & 0xFFFFFFFF;
$l50 = ($l8 + 8801) & 0xFFFFFFFF;
$l51 = ($l8 + 8777) & 0xFFFFFFFF;
$l52 = ($l8 + 8753) & 0xFFFFFFFF;
$l53 = ($l8 + 8729) & 0xFFFFFFFF;
$l54 = ($l8 + 8705) & 0xFFFFFFFF;
$l55 = ($l8 + 8681) & 0xFFFFFFFF;
$l56 = ($l8 + 8657) & 0xFFFFFFFF;
$l31 = ($l8 + 8856) & 0xFFFFFFFF;
$l29 = 0;
$l57 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l29 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B821; }
$l13 = ($l27 + (($l29 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l9))) { goto B821; }
$l17 = (namespace\__loadI328U($l13));
$l14 = ($l17 + 4294967287) & 0xFFFFFFFF;
if ((($l14 > 23))) { goto B820; }
if ((((((1 << ($l14 & 31)) & 0xFFFFFFFF) & 8388635) === 0))) { goto B820; }
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
B821:
$l13 = (namespace\__loadI32($l8 + 12128));
$l9 = (namespace\__loadI64($l8 + 12136));
F698::run(($l8 + 152) & 0xFFFFFFFF, (($l9 === 0)) ? 1299072 : $l13, $l9);
$l9 = (namespace\__loadI64($l8 + 168));
namespace\__storeI64($l8 + 4480, $l9);
namespace\__storeI64($l8 + 4472, (namespace\__loadI64($l8 + 160)));
namespace\__storeI64($l8 + 4464, (namespace\__loadI64($l8 + 152)));
if ((((namespace\__loadI64($l8 + 12144)) === 0))) { goto B854; }
namespace\f85($l13);
B854:
F985::run(($l8 + 1288) & 0xFFFFFFFF, ($l8 + 4464) & 0xFFFFFFFF);
if ((($l9 < 1))) { goto B861; }
namespace\f64(($l8 + 4464) & 0xFFFFFFFF);
B861:
$l58 = (namespace\__loadI64($l8 + 1304));
$l12 = (namespace\__loadI64($l8 + 1296));
$l17 = (namespace\__loadI32($l8 + 1288));
if ((($l4 === 0))) { goto B872; }
$l13 = ($l17 + 24) & 0xFFFFFFFF;
$l9 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B872; }
if (((((F1393::run($l13)) & 1) === 0))) { goto B881; }
F2483::run(($l8 + 128) & 0xFFFFFFFF, $l13, $l3, $l4);
$l16 = (namespace\__loadI64($l8 + 144));
$l11 = (namespace\__loadI64($l8 + 136));
$l14 = (namespace\__loadI32($l8 + 132));
$l15 = (namespace\__loadI32($l8 + 128));
$l27 = ($l13 + 16) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l27)) < 1))) { goto B894; }
namespace\f64($l13);
B894:
namespace\__storeI32($l13, $l15);
namespace\__storeI64($l27, $l16);
namespace\__storeI64((($l13 + 8) & 0xFFFFFFFF), $l11);
namespace\__storeI32((($l13 + 4) & 0xFFFFFFFF), $l14);
B881:
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l13 = ($l13 + 56) & 0xFFFFFFFF;
continue 1;
}
B872:
namespace\__zero24($l8 + 8536);
namespace\__storeI64($l8 + 8480, 0);
namespace\__storeF64($l8 + 8464, $l5);
namespace\__storeF64($l8 + 8456, $l7);
namespace\__storeF64($l8 + 8448, $l6);
namespace\__storeF64($l8 + 8440, $l5);
namespace\__storeF64($l8 + 8432, $l5);
namespace\__storeI64($l8 + 8488, 0);
namespace\__storeI64($l8 + 8512, 0);
namespace\__storeI64($l8 + 8504, 4624971637328130867);
namespace\__storeI64($l8 + 8496, 4624971637328130867);
namespace\__storeI64($l8 + 8520, 0);
$l27 = 0;
namespace\__storeI328($l8 + 8528, 0);
namespace\__storeF64($l8 + 8472, $l5 * (0.5));
$l3 = 255;
$l9 = $l12;
$l13 = $l17;
$l31 = 0;
$l48 = 0;
$l59 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B934; }
if (((((namespace\f386(1241536, $l13)) & 1) === 0))) { goto B939; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 624) & 0xFFFFFFFF, $l13, 56);
F986::run(($l8 + 624) & 0xFFFFFFFF);
$t192 = namespace\f74(($l8 + 8536) & 0xFFFFFFFF, 56, 3094514125);
namespace\__copy($__bloodpdfEngineM, $t192, ($l8 + 624) & 0xFFFFFFFF, 56);
B939:
$l16 = (namespace\__loadI64((($l13 + 16) & 0xFFFFFFFF)));
$t194 = namespace\__loadI64((($l13 + 8) & 0xFFFFFFFF));
$l14 = (int)(($l16 < -6917529027641081856));
$l16 = namespace\__add64((($l14) ? (((($l16 >> 56) & 255)) & 31) : $t194), -4);
if ((((5 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B948; }
$t196 = ($l16 & 0xFFFFFFFF);
if ($t196 === 0) { goto B956; } elseif ($t196 === 1) { goto B957; } elseif ($t196 === 2) { goto B948; } elseif ($t196 === 3) { goto B948; } elseif ($t196 === 4) { goto B948; } elseif ($t196 === 5) { goto B958; } else { goto B956; }
B958:
$t197 = namespace\__loadI32($l13);
if (((namespace\f21(($l14) ? $l13 : $t197, 1057286, 9)))) { goto B948; }
F1025::run(($l8 + 112) & 0xFFFFFFFF, ($l13 + 24) & 0xFFFFFFFF, ($l8 + 8432) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 112)) !== 1))) { goto B948; }
$t202 = namespace\__loadI64($l8 + 120);
$l59 = \unpack('e', \pack('q', $t202))[1];
goto B948;
B957:
$t203 = namespace\__loadI32($l13);
if (((namespace\f21(($l14) ? $l13 : $t203, 1053571, 5)))) { goto B948; }
$l16 = (F2408::run(($l13 + 24) & 0xFFFFFFFF));
if (((($l16 & 255) !== 1))) { goto B948; }
$l3 = (((($l16 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l27 = (((($l16 >> 24) & 1099511627775)) & 0xFFFFFFFF);
$l31 = (((($l16 >> 16) & 281474976710655)) & 0xFFFFFFFF);
$l48 = (((($l16 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
goto B948;
B956:
$t208 = namespace\__loadI32($l13);
if ((((namespace\__loadI32((($l14) ? $l13 : $t208))) !== 1953394534))) { goto B948; }
F837::run(($l8 + 5304) & 0xFFFFFFFF);
namespace\__storeF64($l8 + 8112, $l5);
if (((((F1022::run(($l8 + 5304) & 0xFFFFFFFF, ($l13 + 24) & 0xFFFFFFFF, ($l8 + 8432) & 0xFFFFFFFF, 400)) & 1) === 0))) { goto B994; }
$l59 = (namespace\__loadF64($l8 + 8112));
namespace\f860(($l8 + 5304) & 0xFFFFFFFF);
goto B948;
B994:
namespace\f860(($l8 + 5304) & 0xFFFFFFFF);
B948:
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l13 = ($l13 + 56) & 0xFFFFFFFF;
continue 1;
}
B934:
namespace\__storeI64($l8 + 5248, 0);
namespace\__storeF64($l8 + 5232, $l5);
namespace\__storeF64($l8 + 5224, $l7);
namespace\__storeF64($l8 + 5216, $l6);
namespace\__storeF64($l8 + 5208, $l5);
namespace\__storeI64($l8 + 5256, 0);
namespace\__storeI64($l8 + 5280, 0);
namespace\__storeI64($l8 + 5272, 4624971637328130867);
namespace\__storeI64($l8 + 5264, 4624971637328130867);
namespace\__storeI64($l8 + 5288, 0);
namespace\__storeI328($l8 + 5296, 0);
namespace\__storeF64($l8 + 5200, $l59);
namespace\__storeF64($l8 + 5240, $l59 * (0.5));
$l60 = 2;
$l9 = 0;
$l28 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = namespace\__mul32((($l9 & 0xFFFFFFFF)), 56);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l9))) { goto B1032; }
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l14 = ($l17 + $l13) & 0xFFFFFFFF;
$l16 = (namespace\__loadI64((($l14 + 16) & 0xFFFFFFFF)));
$t216 = namespace\__loadI64((($l14 + 8) & 0xFFFFFFFF));
$l15 = (int)(($l16 < -6917529027641081856));
if ((((($l15) ? (((($l16 >> 56) & 255)) & 31) : $t216) !== 4))) { goto B1039; }
$t218 = namespace\__loadI32($l14);
if ((((namespace\__loadI32((($l15) ? $l14 : $t218))) === 1702521203))) { goto B1038; }
B1039:
$l13 = ($l13 + 56) & 0xFFFFFFFF;
continue 1;
B1038:
break;
}
namespace\__zero24($l8 + 5176);
namespace\f931(($l8 + 5152) & 0xFFFFFFFF, ($l14 + 24) & 0xFFFFFFFF);
$l64 = (namespace\__loadI64($l8 + 5160));
$l16 = $l64;
$l15 = (namespace\__loadI32($l8 + 5152));
$l13 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B1088; }
F884::run(($l8 + 88) & 0xFFFFFFFF, $l13);
$l11 = (namespace\__loadI64($l8 + 104));
namespace\__storeI64($l8 + 5144, $l11);
namespace\__storeI64($l8 + 5136, (namespace\__loadI64($l8 + 96)));
namespace\__storeI64($l8 + 5128, (namespace\__loadI64($l8 + 88)));
$l14 = (namespace\f63(1240984, ($l8 + 5128) & 0xFFFFFFFF));
if ((($l11 < 1))) { goto B1101; }
namespace\f64(($l8 + 5128) & 0xFFFFFFFF);
B1101:
$l11 = 4648447354073241354;
$l4 = 4650616558573448069;
$l30 = 1;
$l29 = 1;
$t229 = $l14;
if ($t229 === 0) { goto B1069; } elseif ($t229 === 1) { goto B1087; } elseif ($t229 === 2) { goto B1086; } elseif ($t229 === 3) { goto B1085; } elseif ($t229 === 4) { goto B1084; } elseif ($t229 === 5) { goto B1083; } elseif ($t229 === 6) { goto B1082; } elseif ($t229 === 7) { goto B1081; } elseif ($t229 === 8) { goto B1080; } elseif ($t229 === 9) { goto B1079; } elseif ($t229 === 10) { goto B1078; } elseif ($t229 === 11) { goto B1077; } else { goto B1076; }
B1088:
$t230 = namespace\__loadI64($l8 + 5168);
namespace\f346($l15, $l64, $t230);
$l16 = (namespace\__loadI64($l8 + 5184));
if ((((1 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B1074; }
$t233 = ($l16 & 0xFFFFFFFF);
if ($t233 === 0) { goto B1073; } elseif ($t233 === 1) { goto B1075; } else { goto B1073; }
B1087:
$l11 = 4648594424748572672;
$l4 = 4650177721492570112;
$l29 = 1;
goto B1069;
B1086:
$l11 = 4648594424748572672;
$l4 = 4652077677585367040;
$l29 = 1;
goto B1069;
B1085:
$l11 = 4650616558573448069;
$l4 = 4652950909720146739;
$l29 = 1;
goto B1069;
B1084:
$l11 = 4646088066002824724;
$l4 = 4648447354073241354;
$l29 = 1;
goto B1069;
B1083:
$l11 = 4647484316252825036;
$l4 = 4649444667567002794;
$l29 = 1;
goto B1069;
B1082:
$l11 = 4649444667567002794;
$l4 = 4652012849687187618;
$l29 = 1;
goto B1069;
B1081:
$l11 = 4647749168691540968;
$l4 = 4649619204215947393;
$l29 = 1;
goto B1069;
B1080:
$l11 = 4649619204215947393;
$l4 = 4652252768318911464;
$l29 = 1;
goto B1069;
B1079:
$l11 = 4650177721492570112;
$l4 = 4653098024375943168;
$l29 = 1;
goto B1069;
B1078:
$l60 = 1;
goto B1070;
B1077:
$l60 = 0;
goto B1070;
B1076:
F1080::run(($l8 + 72) & 0xFFFFFFFF, $l13, ($l8 + 5200) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 72)) === 1))) { goto B1071; }
goto B1070;
B1075:
$l28 = 1;
$l62 = 1;
$l13 = (namespace\__loadI32($l8 + 5176));
$l61 = (namespace\__loadI64($l13));
$l63 = $l61;
if ((((namespace\__loadI64($l8 + 5192)) === 0))) { continue 2; }
goto B1072;
B1074:
$l13 = (namespace\__loadI32($l8 + 5176));
$l61 = (namespace\__loadI64((($l13 + 8) & 0xFFFFFFFF)));
$l63 = (namespace\__loadI64($l13));
$l28 = 1;
$l62 = 1;
if ((((namespace\__loadI64($l8 + 5192)) === 0))) { continue 2; }
goto B1072;
B1073:
if ((((namespace\__loadI64($l8 + 5192)) === 0))) { continue 2; }
$l13 = (namespace\__loadI32($l8 + 5176));
B1072:
namespace\f85($l13);
continue 2;
B1071:
$l11 = (namespace\__loadI64($l8 + 80));
namespace\__storeI64((namespace\f74(($l8 + 5176) & 0xFFFFFFFF, 8, 3094514125)), $l11);
B1070:
$l30 = $l28;
$l4 = $l61;
$l29 = $l62;
$l11 = $l63;
B1069:
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l13 = ($l13 + 24) & 0xFFFFFFFF;
$l63 = $l11;
$l62 = $l29;
$l61 = $l4;
$l28 = $l30;
continue 1;
}
B1032:
break;
}
$l3 = (((($l3 << (24 & 31)) & 0xFFFFFFFF) | ((($l27 & 255) << (16 & 31)) & 0xFFFFFFFF)) | ((($l31 & 255) << (8 & 31)) & 0xFFFFFFFF)) | ($l48 & 255);
$l48 = ($l8 + 1385) & 0xFFFFFFFF;
$l49 = ($l8 + 1361) & 0xFFFFFFFF;
$l50 = ($l8 + 1337) & 0xFFFFFFFF;
$l27 = ($l8 + 1313) & 0xFFFFFFFF;
$l65 = ((($l8 + 5008) & 0xFFFFFFFF) + 17) & 0xFFFFFFFF;
$l66 = ((($l8 + 5040) & 0xFFFFFFFF) + 17) & 0xFFFFFFFF;
$l67 = ((($l8 + 4896) & 0xFFFFFFFF) + 17) & 0xFFFFFFFF;
$l68 = ((($l8 + 4928) & 0xFFFFFFFF) + 17) & 0xFFFFFFFF;
$l9 = 0;
$l31 = 0;
$l15 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 2;
$l72 = 0;
$l73 = 0;
$l46 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l54 = 0;
$l38 = 0;
$l77 = 0;
$l78 = 0;
$l55 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l12))) { goto B1266; }
$l13 = ($l17 + (namespace\__mul32((($l9 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
F2393::run(($l8 + 48) & 0xFFFFFFFF, $l13, 0, 0);
$l16 = (namespace\__loadI64($l8 + 64));
namespace\__storeI64($l8 + 5120, $l16);
namespace\__storeI64($l8 + 5112, (namespace\__loadI64($l8 + 56)));
namespace\__storeI64($l8 + 5104, (namespace\__loadI64($l8 + 48)));
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l13 = ($l13 + 24) & 0xFFFFFFFF;
if (((((namespace\f66(($l8 + 5104) & 0xFFFFFFFF, 1241440)) & 1) === 0))) { goto B1265; }
if (((((F1050::run(($l8 + 12200) & 0xFFFFFFFF, ($l8 + 12184) & 0xFFFFFFFF, ($l8 + 12168) & 0xFFFFFFFF, ($l8 + 12152) & 0xFFFFFFFF, ($l8 + 5104) & 0xFFFFFFFF, $l13, $l3, ($l8 + 5200) & 0xFFFFFFFF, 0)) & 1) === 0))) { goto B1265; }
$l31 = 1;
if ((($l16 < 1))) { continue 1; }
namespace\f64(($l8 + 5104) & 0xFFFFFFFF);
continue 1;
B1266:
F252::run($l17, $l12, $l58);
namespace\__storeI64($l37 + 8, (namespace\__loadI64($l8 + 12208)));
namespace\__storeI64($l37, (namespace\__loadI64($l8 + 12200)));
namespace\__storeI64($l36, (namespace\__loadI64($l8 + 12184)));
namespace\__storeI64($l36 + 8, (namespace\__loadI64($l8 + 12192)));
namespace\__storeI64($l35, (namespace\__loadI64($l8 + 12168)));
namespace\__storeI64($l35 + 8, (namespace\__loadI64($l8 + 12176)));
namespace\__storeI64($l34, (namespace\__loadI64($l8 + 12152)));
namespace\__storeI64($l34 + 8, (namespace\__loadI64($l8 + 12160)));
namespace\__storeI64($l33 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l33 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l33, (namespace\__loadI64($l1)));
$l9 = $l69 & 255;
$l12 = $l70 << (8 & 63);
$l16 = (namespace\__loadI64($l0 + 728));
if ((($l16 > 0))) { goto B1318; }
if ((($l16 !== -5764607523034234880))) { goto B1317; }
B1318:
namespace\f73($l33);
B1317:
$l9 = $l12 | $l9;
namespace\__storeI64($l32 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l32 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l32, (namespace\__loadI64($l2)));
$l12 = (namespace\__loadI64($l0 + 752));
if ((($l12 > 0))) { goto B1336; }
if ((($l12 !== -5764607523034234880))) { goto B1335; }
B1336:
namespace\f73($l32);
B1335:
namespace\__storeF64($l0 + 328, $l79);
namespace\__storeF64($l0 + 360, $l80);
namespace\__storeI328($l0 + 902, $l60);
namespace\__storeI64($l0 + 808, $l61);
namespace\__storeI64($l0 + 800, $l28);
namespace\__storeI64($l0 + 792, $l63);
namespace\__storeI64($l0 + 784, $l62);
namespace\__storeI328($l0 + 901, $l24);
namespace\__storeI328($l0 + 344, $l40);
namespace\__storeI328($l0 + 320, $l53);
namespace\__storeI32($l0 + 345, (namespace\__loadI32($l8 + 12544)));
namespace\__storeI32($l0 + 348, (namespace\__loadI32($l8 + 12547)));
namespace\__storeI328($l0 + 376, $l39);
namespace\__storeI328($l0 + 352, $l52);
namespace\__storeI32($l0 + 377, (namespace\__loadI32($l8 + 12536)));
namespace\__storeI32($l0 + 380, (namespace\__loadI32($l8 + 12539)));
namespace\__storeF64($l0 + 336, $l81);
namespace\__storeF64($l0 + 368, $l82);
namespace\__storeI648((($l0 + 900) & 0xFFFFFFFF), (($l9 >> 32) & 4294967295));
namespace\__storeI6432($l0 + 896, $l9);
namespace\__storeF64($l0 + 400, $l83);
namespace\__storeF64($l0 + 392, $l84);
namespace\__storeI328($l0 + 408, $l85);
namespace\__storeI328($l0 + 384, $l51);
namespace\__storeI328($l0 + 440, $l41);
namespace\__storeF64($l0 + 432, $l86);
namespace\__storeF64($l0 + 424, $l87);
namespace\__storeI328($l0 + 416, $l55);
namespace\__storeI32($l0 + 409, (namespace\__loadI32($l8 + 12528)));
namespace\__storeI32($l0 + 412, (namespace\__loadI32($l8 + 12531)));
namespace\__storeI32($l0 + 441, (namespace\__loadI32($l8 + 12520)));
namespace\__storeI32($l0 + 444, (namespace\__loadI32($l8 + 12523)));
namespace\__storeI64($l0 + 656, (namespace\__loadI64($l8 + 12464)));
namespace\__storeI64($l0 + 648, (namespace\__loadI64($l8 + 12456)));
namespace\__storeI64($l0 + 640, (namespace\__loadI64($l8 + 12448)));
namespace\__storeI328($l0 + 903, $l31 & 1);
namespace\__storeI64($l0 + 680, $l19);
namespace\__storeI64($l0 + 672, $l20);
namespace\__storeI32($l0 + 668, $l18);
namespace\__storeI32($l0 + 664, $l10);
namespace\__storeI328($l0 + 912, $l25);
namespace\__storeF64($l0 + 880, $l5);
namespace\__storeI328($l0 + 904, $l26);
namespace\__storeF64($l0 + 456, $l88);
namespace\__storeF64($l0 + 464, $l89);
namespace\__storeI328($l0 + 472, $l45);
namespace\__storeI328($l0 + 448, $l76);
namespace\__storeI64($l0 + 688, (namespace\__loadI64($l8 + 8536)));
namespace\__storeI64($l0 + 696, (namespace\__loadI64($l8 + 8544)));
namespace\__storeI64($l0 + 704, (namespace\__loadI64($l8 + 8552)));
namespace\__storeI32($l0 + 476, (namespace\__loadI32($l8 + 12515)));
namespace\__storeI32($l0 + 473, (namespace\__loadI32($l8 + 12512)));
namespace\__storeF64($l0 + 496, $l90);
namespace\__storeF64($l0 + 488, $l91);
namespace\__storeI328($l0 + 504, $l44);
namespace\__storeI328($l0 + 480, $l75);
namespace\__storeI32($l0 + 508, (namespace\__loadI32($l8 + 12507)));
namespace\__storeI32($l0 + 505, (namespace\__loadI32($l8 + 12504)));
namespace\__storeF64($l0 + 528, $l92);
namespace\__storeF64($l0 + 520, $l93);
namespace\__storeI328($l0 + 536, $l43);
namespace\__storeI328($l0 + 512, $l74);
namespace\__storeI32($l0 + 540, (namespace\__loadI32($l8 + 12499)));
namespace\__storeI32($l0 + 537, (namespace\__loadI32($l8 + 12496)));
namespace\__storeF64($l0 + 560, $l94);
namespace\__storeF64($l0 + 552, $l95);
namespace\__storeI328($l0 + 568, $l42);
namespace\__storeI328($l0 + 544, $l46);
namespace\__storeI32($l0 + 572, (namespace\__loadI32($l8 + 12491)));
namespace\__storeI32($l0 + 569, (namespace\__loadI32($l8 + 12488)));
namespace\__storeF64($l0 + 592, $l96);
namespace\__storeF64($l0 + 584, $l97);
namespace\__storeI328($l0 + 600, $l98);
namespace\__storeI328($l0 + 576, $l73);
namespace\__storeI32($l0 + 604, (namespace\__loadI32($l8 + 12483)));
namespace\__storeI32($l0 + 601, (namespace\__loadI32($l8 + 12480)));
namespace\__storeF64($l0 + 624, $l99);
namespace\__storeF64($l0 + 616, $l100);
namespace\__storeI328($l0 + 632, $l101);
namespace\__storeI328($l0 + 608, $l72);
namespace\__storeI32($l0 + 636, (namespace\__loadI32($l8 + 12475)));
namespace\__storeI32($l0 + 633, (namespace\__loadI32($l8 + 12472)));
namespace\__storeI328($l0 + 909, $l54 & 1);
namespace\__storeI328($l0 + 908, $l38 & 1);
namespace\__storeI328($l0 + 907, $l77 & 1);
namespace\__storeI328($l0 + 906, $l78 & 1);
namespace\__storeI328($l0 + 905, $l71);
namespace\__storeF64($l0 + 16, $l102);
namespace\__storeF64($l0 + 8, $l103);
namespace\__storeI328($l0 + 24, $l104);
namespace\__storeI328($l0, $l57);
namespace\__storeI64($l0 + 40, (namespace\__loadI64($l8 + 12439)));
namespace\__storeI64($l0 + 33, (namespace\__loadI64($l8 + 12432)));
namespace\__storeI64($l0 + 25, (namespace\__loadI64($l8 + 12424)));
namespace\__storeI328($l0 + 48, $l105);
namespace\__storeI64($l0 + 64, (namespace\__loadI64($l8 + 12415)));
namespace\__storeI64($l0 + 57, (namespace\__loadI64($l8 + 12408)));
namespace\__storeI64($l0 + 49, (namespace\__loadI64($l8 + 12400)));
namespace\__storeI328($l0 + 72, $l106);
namespace\__storeI64($l0 + 88, (namespace\__loadI64($l8 + 12391)));
namespace\__storeI64($l0 + 81, (namespace\__loadI64($l8 + 12384)));
namespace\__storeI64($l0 + 73, (namespace\__loadI64($l8 + 12376)));
namespace\__storeI328($l0 + 96, $l107);
namespace\__storeI64($l0 + 112, (namespace\__loadI64($l8 + 12367)));
namespace\__storeI64($l0 + 105, (namespace\__loadI64($l8 + 12360)));
namespace\__storeI64($l0 + 97, (namespace\__loadI64($l8 + 12352)));
namespace\__storeI328($l0 + 120, $l108);
namespace\__storeI64($l0 + 136, (namespace\__loadI64($l8 + 12343)));
namespace\__storeI64($l0 + 129, (namespace\__loadI64($l8 + 12336)));
namespace\__storeI64($l0 + 121, (namespace\__loadI64($l8 + 12328)));
namespace\__storeI328($l0 + 144, $l109);
namespace\__storeI64($l0 + 160, (namespace\__loadI64($l8 + 12319)));
namespace\__storeI64($l0 + 153, (namespace\__loadI64($l8 + 12312)));
namespace\__storeI64($l0 + 145, (namespace\__loadI64($l8 + 12304)));
namespace\__storeI328($l0 + 168, $l110);
namespace\__storeI64($l0 + 184, (namespace\__loadI64($l8 + 12295)));
namespace\__storeI64($l0 + 177, (namespace\__loadI64($l8 + 12288)));
namespace\__storeI64($l0 + 169, (namespace\__loadI64($l8 + 12280)));
namespace\__storeI328($l0 + 192, $l111);
namespace\__storeI64($l0 + 208, (namespace\__loadI64($l8 + 12271)));
namespace\__storeI64($l0 + 201, (namespace\__loadI64($l8 + 12264)));
namespace\__storeI64($l0 + 193, (namespace\__loadI64($l8 + 12256)));
namespace\__storeI328($l0 + 216, $l112);
namespace\__storeI64($l0 + 240, (namespace\__loadI64($l8 + 12247)));
namespace\__storeI64($l0 + 233, (namespace\__loadI64($l8 + 12240)));
namespace\__storeI64($l0 + 225, (namespace\__loadI64($l8 + 12232)));
namespace\__storeI64($l0 + 217, (namespace\__loadI64($l8 + 12224)));
namespace\__storeI328($l0 + 316, $l113);
namespace\__storeI32($l0 + 312, $l114);
namespace\__storeI328($l0 + 311, $l115);
namespace\__storeI328($l0 + 310, $l116);
namespace\__storeI328($l0 + 309, $l117);
namespace\__storeI328($l0 + 308, $l118);
namespace\__storeI32($l0 + 304, $l119);
namespace\__storeF64($l0 + 296, $l120);
namespace\__storeI328($l0 + 295, $l121);
namespace\__storeI328($l0 + 294, $l122);
namespace\__storeI328($l0 + 293, $l123);
namespace\__storeI328($l0 + 292, $l124);
namespace\__storeI32($l0 + 288, $l125);
namespace\__storeF64($l0 + 280, $l126);
namespace\__storeI328($l0 + 279, $l127);
namespace\__storeI328($l0 + 278, $l128);
namespace\__storeI328($l0 + 277, $l129);
namespace\__storeI328($l0 + 276, $l130);
namespace\__storeI32($l0 + 272, $l131);
namespace\__storeF64($l0 + 264, $l132);
namespace\__storeI328($l0 + 263, $l133);
namespace\__storeI328($l0 + 262, $l134);
namespace\__storeI328($l0 + 261, $l135);
namespace\__storeI328($l0 + 260, $l136);
namespace\__storeI32($l0 + 256, $l137);
namespace\__storeF64($l0 + 248, $l138);
namespace\__storeI328($l0 + 911, $l23 & 1);
namespace\__storeI328($l0 + 910, $l15 & 1);
namespace\__storeI32($l0 + 888, $l22);
namespace\__storeI32($l0 + 892, $l21);
namespace\__storeI328($l0 + 319, (namespace\__loadI328U($l8 + 12222)));
namespace\__storeI3216($l0 + 317, (namespace\__loadI3216U($l8 + 12220)));
namespace\__storeI64($l0 + 760, (namespace\__loadI64($l8 + 12736)));
namespace\__storeI64($l0 + 768, (namespace\__loadI64($l8 + 12744)));
namespace\__storeI64($l0 + 776, (namespace\__loadI64($l8 + 12752)));
if ((((namespace\__loadI328U($l8 + 12552)) !== 1))) { goto B1567; }
$t340 = namespace\__loadI32($l8 + 12568);
$t341 = namespace\__loadI64($l8 + 12576);
$t342 = namespace\__loadI64($l8 + 12584);
F2484::run(1, $t340, $t341, $t342);
B1567:
$__bloodpdfEngineG0 = ($l8 + 12784) & 0xFFFFFFFF;
return;
B1265:
$l14 = (F1046::run(($l8 + 5104) & 0xFFFFFFFF));
if ((($l16 < 1))) { goto B1581; }
namespace\f64(($l8 + 5104) & 0xFFFFFFFF);
B1581:
$t345 = ($l14 + 4294967283) & 0xFFFFFFFF;
if ($t345 === 0) { goto B1590; } elseif ($t345 === 1) { goto B1590; } elseif ($t345 === 2) { continue 1; } elseif ($t345 === 3) { continue 1; } elseif ($t345 === 4) { continue 1; } elseif ($t345 === 5) { continue 1; } elseif ($t345 === 6) { goto B1596; } elseif ($t345 === 7) { goto B1594; } elseif ($t345 === 8) { goto B1594; } elseif ($t345 === 9) { goto B1594; } elseif ($t345 === 10) { goto B1594; } elseif ($t345 === 11) { goto B1592; } elseif ($t345 === 12) { goto B1590; } elseif ($t345 === 13) { goto B1590; } elseif ($t345 === 14) { goto B1590; } elseif ($t345 === 15) { goto B1590; } elseif ($t345 === 16) { continue 1; } elseif ($t345 === 17) { continue 1; } elseif ($t345 === 18) { continue 1; } elseif ($t345 === 19) { continue 1; } elseif ($t345 === 20) { continue 1; } elseif ($t345 === 21) { goto B1593; } elseif ($t345 === 22) { continue 1; } elseif ($t345 === 23) { continue 1; } elseif ($t345 === 24) { continue 1; } elseif ($t345 === 25) { continue 1; } elseif ($t345 === 26) { goto B1593; } else { goto B1597; }
B1597:
$t346 = ($l14 + 4294967150) & 0xFFFFFFFF;
if ($t346 === 0) { goto B1595; } elseif ($t346 === 1) { goto B1595; } elseif ($t346 === 2) { goto B1591; } elseif ($t346 === 3) { goto B1591; } else { goto B1601; }
B1601:
if ((($l14 === 2))) { goto B1589; }
if ((($l14 !== 132))) { continue 1; }
namespace\f931(($l8 + 4840) & 0xFFFFFFFF, $l13);
$l11 = (namespace\__loadI64($l8 + 4848));
$l16 = $l11;
$l14 = (namespace\__loadI32($l8 + 4840));
$l13 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B1588; }
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l15 = (F300::run($l13, 1241176)) | $l15;
$l13 = ($l13 + 24) & 0xFFFFFFFF;
continue 1;
}
B1596:
F1056::run(($l8 + 1288) & 0xFFFFFFFF, $l13, ($l8 + 5200) & 0xFFFFFFFF);
namespace\__storeI32($l8 + 5096, (namespace\__loadI32($l27)));
namespace\__storeI32($l8 + 5099, (namespace\__loadI32($l27 + 3)));
namespace\__storeI32($l8 + 5088, (namespace\__loadI32($l50)));
namespace\__storeI32($l8 + 5091, (namespace\__loadI32($l50 + 3)));
namespace\__storeI32($l8 + 5083, (namespace\__loadI32($l49 + 3)));
namespace\__storeI32($l8 + 5080, (namespace\__loadI32($l49)));
$l59 = (namespace\__loadF64($l8 + 1304));
$l7 = (namespace\__loadF64($l8 + 1296));
$l139 = (namespace\__loadF64($l8 + 1328));
$l140 = (namespace\__loadF64($l8 + 1320));
$l141 = (namespace\__loadF64($l8 + 1352));
$l142 = (namespace\__loadF64($l8 + 1344));
$l14 = (namespace\__loadI328U($l8 + 1312));
$l56 = (namespace\__loadI328U($l8 + 1336));
$l143 = (namespace\__loadI328U($l8 + 1360));
$l13 = (namespace\__loadI328U($l8 + 1288));
namespace\__storeI32($l8 + 5072, (namespace\__loadI32($l48)));
namespace\__storeI32($l8 + 5075, (namespace\__loadI32($l48 + 3)));
if ((($l13 !== 1))) { continue 1; }
$l52 = 0;
$l53 = 0;
$l13 = $l14 & 255;
if ((($l13 === 0))) { goto B1668; }
namespace\__storeI32($l8 + 12547, (namespace\__loadI32($l8 + 5099)));
namespace\__storeI32($l8 + 12544, (namespace\__loadI32($l8 + 5096)));
$l53 = 1;
$l79 = $l7;
$l81 = $l59;
$l40 = $l14;
B1668:
$l14 = $l56 & 255;
if ((($l14 === 0))) { goto B1681; }
namespace\__storeI32($l8 + 12539, (namespace\__loadI32($l8 + 5091)));
namespace\__storeI32($l8 + 12536, (namespace\__loadI32($l8 + 5088)));
$l52 = 1;
$l80 = $l140;
$l82 = $l139;
$l39 = $l56;
B1681:
$l55 = 0;
$l51 = 0;
$l54 = $l143 & 255;
if ((($l54 === 0))) { goto B1696; }
namespace\__storeI32($l8 + 12531, (namespace\__loadI32($l8 + 5083)));
namespace\__storeI32($l8 + 12528, (namespace\__loadI32($l8 + 5080)));
$l51 = 1;
$l84 = $l142;
$l83 = $l141;
$l85 = $l143;
B1696:
$l59 = (namespace\__loadF64($l8 + 1376));
$l7 = (namespace\__loadF64($l8 + 1368));
$l78 = (int)(($l13 === 0));
$l77 = (int)(($l14 === 0));
$l38 = (int)(($l54 === 0));
$l54 = 1;
$l13 = (namespace\__loadI328U($l8 + 1384));
if (((($l13 & 255) === 0))) { continue 1; }
namespace\__storeI32($l8 + 12523, (namespace\__loadI32($l8 + 5075)));
namespace\__storeI32($l8 + 12520, (namespace\__loadI32($l8 + 5072)));
$l55 = 1;
$l54 = 0;
$l87 = $l7;
$l86 = $l59;
$l41 = $l13;
continue 1;
B1595:
namespace\__storeI328($l8 + 5056, 0);
namespace\__storeI64($l8 + 5048, 0);
namespace\__storeI64($l8 + 5040, 0);
namespace\__storeI64($l8 + 5008, 0);
namespace\__storeI64($l8 + 5016, 0);
namespace\__storeI328($l8 + 5024, 0);
F2482::run(($l8 + 5040) & 0xFFFFFFFF, ($l8 + 5008) & 0xFFFFFFFF, $l13, ($l8 + 5200) & 0xFFFFFFFF);
$l13 = (namespace\__loadI328U($l8 + 5056));
$l56 = (int)(($l13 === 0));
if ((($l14 !== 147))) { goto B1742; }
$l51 = 0;
$l53 = 0;
if ((($l13 === 0))) { goto B1747; }
namespace\__storeI32($l8 + 12544, (namespace\__loadI32($l66)));
namespace\__storeI32($l8 + 12547, (namespace\__loadI32($l66 + 3)));
$l81 = (namespace\__loadF64($l8 + 5048));
$l79 = (namespace\__loadF64($l8 + 5040));
$l53 = 1;
$l40 = $l13;
B1747:
$l38 = 1;
$l78 = $l56;
$l13 = (namespace\__loadI328U($l8 + 5024));
if ((($l13 === 0))) { continue 1; }
namespace\__storeI32($l8 + 12528, (namespace\__loadI32($l65)));
namespace\__storeI32($l8 + 12531, (namespace\__loadI32($l65 + 3)));
$l83 = (namespace\__loadF64($l8 + 5016));
$l84 = (namespace\__loadF64($l8 + 5008));
$l51 = 1;
$l38 = 0;
$l85 = $l13;
$l78 = $l56;
continue 1;
B1742:
$l52 = 0;
$l55 = 0;
if ((($l13 === 0))) { goto B1783; }
namespace\__storeI32($l8 + 12520, (namespace\__loadI32($l66)));
namespace\__storeI32($l8 + 12523, (namespace\__loadI32($l66 + 3)));
$l86 = (namespace\__loadF64($l8 + 5048));
$l87 = (namespace\__loadF64($l8 + 5040));
$l55 = 1;
$l41 = $l13;
B1783:
$l77 = 1;
$l54 = $l56;
$l13 = (namespace\__loadI328U($l8 + 5024));
if ((($l13 === 0))) { continue 1; }
namespace\__storeI32($l8 + 12536, (namespace\__loadI32($l65)));
namespace\__storeI32($l8 + 12539, (namespace\__loadI32($l65 + 3)));
$l82 = (namespace\__loadF64($l8 + 5016));
$l80 = (namespace\__loadF64($l8 + 5008));
$l52 = 1;
$l77 = 0;
$l39 = $l13;
$l54 = $l56;
continue 1;
B1594:
F889::run(($l8 + 1288) & 0xFFFFFFFF, $l13, ($l8 + 5200) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l8 + 1288)) !== 1))) { continue 1; }
namespace\__storeI32($l8 + 5000, (namespace\__loadI32($l27)));
namespace\__storeI32($l8 + 5003, (namespace\__loadI32($l27 + 3)));
$l13 = (namespace\__loadI328U($l8 + 1312));
if (($l13)) { goto B1826; }
$l56 = 0;
goto B1825;
B1826:
$l144 = (namespace\__loadF64($l8 + 1304));
$l6 = (namespace\__loadF64($l8 + 1296));
namespace\__storeI32($l8 + 4995, (namespace\__loadI32($l8 + 5003)));
namespace\__storeI32($l8 + 4992, (namespace\__loadI32($l8 + 5000)));
$l56 = 1;
$l47 = $l13;
B1825:
$l13 = (int)(($l13 === 0));
$t421 = ($l14 + 4294967276) & 0xFFFFFFFF;
if ($t421 === 0) { goto B1849; } elseif ($t421 === 1) { goto B1848; } elseif ($t421 === 2) { goto B1847; } else { goto B1846; }
B1849:
namespace\__storeI32($l8 + 12547, (namespace\__loadI32($l8 + 4995)));
namespace\__storeI32($l8 + 12544, (namespace\__loadI32($l8 + 4992)));
$l79 = $l6;
$l81 = $l144;
$l40 = $l47;
$l78 = $l13;
$l53 = $l56;
continue 1;
B1848:
namespace\__storeI32($l8 + 12539, (namespace\__loadI32($l8 + 4995)));
namespace\__storeI32($l8 + 12536, (namespace\__loadI32($l8 + 4992)));
$l80 = $l6;
$l82 = $l144;
$l39 = $l47;
$l77 = $l13;
$l52 = $l56;
continue 1;
B1847:
namespace\__storeI32($l8 + 12531, (namespace\__loadI32($l8 + 4995)));
namespace\__storeI32($l8 + 12528, (namespace\__loadI32($l8 + 4992)));
$l84 = $l6;
$l83 = $l144;
$l85 = $l47;
$l38 = $l13;
$l51 = $l56;
continue 1;
B1846:
namespace\__storeI32($l8 + 12523, (namespace\__loadI32($l8 + 4995)));
namespace\__storeI32($l8 + 12520, (namespace\__loadI32($l8 + 4992)));
$l87 = $l6;
$l86 = $l144;
$l41 = $l47;
$l54 = $l13;
$l55 = $l56;
continue 1;
B1593:
$l16 = (F2408::run($l13));
if (((($l16 & 255) !== 1))) { continue 1; }
$l70 = (((($l16 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
$l69 = 1;
continue 1;
B1592:
F1056::run(($l8 + 1288) & 0xFFFFFFFF, $l13, ($l8 + 5200) & 0xFFFFFFFF);
namespace\__storeI32($l8 + 4984, (namespace\__loadI32($l27)));
namespace\__storeI32($l8 + 4987, (namespace\__loadI32($l27 + 3)));
namespace\__storeI32($l8 + 4976, (namespace\__loadI32($l50)));
namespace\__storeI32($l8 + 4979, (namespace\__loadI32($l50 + 3)));
namespace\__storeI32($l8 + 4971, (namespace\__loadI32($l49 + 3)));
namespace\__storeI32($l8 + 4968, (namespace\__loadI32($l49)));
$l59 = (namespace\__loadF64($l8 + 1304));
$l7 = (namespace\__loadF64($l8 + 1296));
$l139 = (namespace\__loadF64($l8 + 1328));
$l140 = (namespace\__loadF64($l8 + 1320));
$l141 = (namespace\__loadF64($l8 + 1352));
$l142 = (namespace\__loadF64($l8 + 1344));
$l14 = (namespace\__loadI328U($l8 + 1312));
$l56 = (namespace\__loadI328U($l8 + 1336));
$l143 = (namespace\__loadI328U($l8 + 1360));
$l13 = (namespace\__loadI328U($l8 + 1288));
namespace\__storeI32($l8 + 4960, (namespace\__loadI32($l48)));
namespace\__storeI32($l8 + 4963, (namespace\__loadI32($l48 + 3)));
if ((($l13 !== 1))) { continue 1; }
if (((($l14 & 255) === 0))) { goto B1944; }
namespace\__storeI32($l8 + 12515, (namespace\__loadI32($l8 + 4987)));
namespace\__storeI32($l8 + 12512, (namespace\__loadI32($l8 + 4984)));
$l76 = 1;
$l88 = $l7;
$l89 = $l59;
$l45 = $l14;
B1944:
if (((($l56 & 255) === 0))) { goto B1956; }
namespace\__storeI32($l8 + 12507, (namespace\__loadI32($l8 + 4979)));
namespace\__storeI32($l8 + 12504, (namespace\__loadI32($l8 + 4976)));
$l75 = 1;
$l91 = $l140;
$l90 = $l139;
$l44 = $l56;
B1956:
if (((($l143 & 255) === 0))) { goto B1968; }
namespace\__storeI32($l8 + 12499, (namespace\__loadI32($l8 + 4971)));
namespace\__storeI32($l8 + 12496, (namespace\__loadI32($l8 + 4968)));
$l74 = 1;
$l93 = $l142;
$l92 = $l141;
$l43 = $l143;
B1968:
$l59 = (namespace\__loadF64($l8 + 1376));
$l7 = (namespace\__loadF64($l8 + 1368));
$l13 = (namespace\__loadI328U($l8 + 1384));
if (((($l13 & 255) === 0))) { continue 1; }
namespace\__storeI32($l8 + 12491, (namespace\__loadI32($l8 + 4963)));
namespace\__storeI32($l8 + 12488, (namespace\__loadI32($l8 + 4960)));
$l46 = 1;
$l95 = $l7;
$l94 = $l59;
$l42 = $l13;
continue 1;
B1591:
namespace\__storeI328($l8 + 4944, 0);
namespace\__storeI64($l8 + 4936, 0);
namespace\__storeI64($l8 + 4928, 0);
namespace\__storeI64($l8 + 4896, 0);
namespace\__storeI64($l8 + 4904, 0);
namespace\__storeI328($l8 + 4912, 0);
F2482::run(($l8 + 4928) & 0xFFFFFFFF, ($l8 + 4896) & 0xFFFFFFFF, $l13, ($l8 + 5200) & 0xFFFFFFFF);
$l13 = (namespace\__loadI328U($l8 + 4944));
if ((($l14 !== 149))) { goto B2007; }
if (((($l13 & 255) === 0))) { goto B2010; }
namespace\__storeI32($l8 + 12512, (namespace\__loadI32($l68)));
namespace\__storeI32($l8 + 12515, (namespace\__loadI32($l68 + 3)));
$l89 = (namespace\__loadF64($l8 + 4936));
$l88 = (namespace\__loadF64($l8 + 4928));
$l76 = 1;
$l45 = $l13;
B2010:
$l13 = (namespace\__loadI328U($l8 + 4912));
if ((($l13 === 0))) { continue 1; }
namespace\__storeI32($l8 + 12496, (namespace\__loadI32($l67)));
namespace\__storeI32($l8 + 12499, (namespace\__loadI32($l67 + 3)));
$l92 = (namespace\__loadF64($l8 + 4904));
$l93 = (namespace\__loadF64($l8 + 4896));
$l74 = 1;
$l43 = $l13;
continue 1;
B2007:
if (((($l13 & 255) === 0))) { goto B2040; }
namespace\__storeI32($l8 + 12488, (namespace\__loadI32($l68)));
namespace\__storeI32($l8 + 12491, (namespace\__loadI32($l68 + 3)));
$l94 = (namespace\__loadF64($l8 + 4936));
$l95 = (namespace\__loadF64($l8 + 4928));
$l46 = 1;
$l42 = $l13;
B2040:
$l13 = (namespace\__loadI328U($l8 + 4912));
if ((($l13 === 0))) { continue 1; }
namespace\__storeI32($l8 + 12504, (namespace\__loadI32($l67)));
namespace\__storeI32($l8 + 12507, (namespace\__loadI32($l67 + 3)));
$l90 = (namespace\__loadF64($l8 + 4904));
$l91 = (namespace\__loadF64($l8 + 4896));
$l75 = 1;
$l44 = $l13;
continue 1;
B1590:
F889::run(($l8 + 1288) & 0xFFFFFFFF, $l13, ($l8 + 5200) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l8 + 1288)) !== 1))) { continue 1; }
namespace\__storeI32($l8 + 4888, (namespace\__loadI32($l27)));
namespace\__storeI32($l8 + 4891, (namespace\__loadI32($l27 + 3)));
$l59 = (namespace\__loadF64($l8 + 1304));
$l7 = (namespace\__loadF64($l8 + 1296));
$l13 = (namespace\__loadI328U($l8 + 1312));
if ((($l13 === 0))) { continue 1; }
$t498 = ($l14 + 4294967271) & 0xFFFFFFFF;
if ($t498 === 0) { goto B2090; } elseif ($t498 === 1) { goto B2089; } elseif ($t498 === 2) { goto B2088; } elseif ($t498 === 3) { goto B2087; } else { goto B2086; }
B2090:
namespace\__storeI32($l8 + 12515, (namespace\__loadI32($l8 + 4891)));
namespace\__storeI32($l8 + 12512, (namespace\__loadI32($l8 + 4888)));
$l76 = 1;
$l88 = $l7;
$l89 = $l59;
$l45 = $l13;
continue 1;
B2089:
namespace\__storeI32($l8 + 12507, (namespace\__loadI32($l8 + 4891)));
namespace\__storeI32($l8 + 12504, (namespace\__loadI32($l8 + 4888)));
$l75 = 1;
$l91 = $l7;
$l90 = $l59;
$l44 = $l13;
continue 1;
B2088:
namespace\__storeI32($l8 + 12499, (namespace\__loadI32($l8 + 4891)));
namespace\__storeI32($l8 + 12496, (namespace\__loadI32($l8 + 4888)));
$l74 = 1;
$l93 = $l7;
$l92 = $l59;
$l43 = $l13;
continue 1;
B2087:
namespace\__storeI32($l8 + 12491, (namespace\__loadI32($l8 + 4891)));
namespace\__storeI32($l8 + 12488, (namespace\__loadI32($l8 + 4888)));
$l46 = 1;
$l95 = $l7;
$l94 = $l59;
$l42 = $l13;
continue 1;
B2086:
if ((($l14 === 13))) { goto B1586; }
namespace\__storeI32($l8 + 12475, (namespace\__loadI32($l8 + 4891)));
namespace\__storeI32($l8 + 12472, (namespace\__loadI32($l8 + 4888)));
$l72 = 1;
$l100 = $l7;
$l99 = $l59;
$l101 = $l13;
continue 1;
B1589:
namespace\f65(($l8 + 24) & 0xFFFFFFFF, $l13);
$l4 = (namespace\__loadI64($l8 + 40));
namespace\__storeI64($l8 + 4456, $l4);
namespace\__storeI64($l8 + 4448, (namespace\__loadI64($l8 + 32)));
namespace\__storeI64($l8 + 4440, (namespace\__loadI64($l8 + 24)));
F884::run($l8, ($l8 + 4440) & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l8 + 16));
$l11 = (namespace\__loadI64($l8 + 8));
$l14 = (namespace\__loadI32($l8 + 4));
$l13 = (namespace\__loadI32($l8));
if ((($l4 < 1))) { goto B2163; }
namespace\f64(($l8 + 4440) & 0xFFFFFFFF);
B2163:
namespace\__storeI32($l8 + 4868, $l14);
namespace\__storeI32($l8 + 4864, $l13);
namespace\__storeI64($l8 + 4880, $l16);
namespace\__storeI64($l8 + 4872, $l11);
$l14 = (int)(($l16 < -6917529027641081856));
$l11 = namespace\__add64((($l14) ? (((($l16 >> 56) & 255)) & 31) : $l11), -10);
if ((((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B1587; }
$t519 = ($l11 & 0xFFFFFFFF);
if ($t519 === 0) { goto B2176; } elseif ($t519 === 1) { goto B2177; } else { goto B2176; }
B2177:
$l71 = ((namespace\f21(($l14) ? (($l8 + 4864) & 0xFFFFFFFF) : $l13, 1050246, 11))) ? $l71 : 0;
goto B1587;
B2176:
if (((namespace\f21(($l14) ? (($l8 + 4864) & 0xFFFFFFFF) : $l13, 1050258, 10)))) { goto B1587; }
$l71 = 1;
if ((($l16 < 1))) { continue 1; }
namespace\f64(($l8 + 4864) & 0xFFFFFFFF);
continue 1;
B1588:
$t524 = namespace\__loadI64($l8 + 4856);
namespace\f346($l14, $l11, $t524);
continue 1;
B1587:
if ((($l16 < 1))) { continue 1; }
namespace\f64(($l8 + 4864) & 0xFFFFFFFF);
continue 1;
B1586:
namespace\__storeI32($l8 + 12483, (namespace\__loadI32($l8 + 4891)));
namespace\__storeI32($l8 + 12480, (namespace\__loadI32($l8 + 4888)));
$l73 = 1;
$l97 = $l7;
$l96 = $l59;
$l98 = $l13;
continue 1;
}
B820:
$l16 = $l9;
if ((($l17 === 64))) { goto B2218; }
$l17 = 0;
$l29 = $l9;
goto B2217;
B2218:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l16 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B2228; }
$l11 = $l12;
goto B2225;
B2228:
if (((((namespace\__loadI328U($l13)) | 64) === 123))) { goto B2234; }
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
continue 1;
B2234:
break;
}
$l11 = $l16;
B2225:
namespace\f67(($l8 + 320) & 0xFFFFFFFF, $l2, $l9, $l11);
namespace\__storeI64($l8 + 4528, (namespace\__loadI64($l8 + 336)));
namespace\__storeI64($l8 + 4520, (namespace\__loadI64($l8 + 328)));
namespace\__storeI64($l8 + 4512, (namespace\__loadI64($l8 + 320)));
namespace\f65(($l8 + 296) & 0xFFFFFFFF, ($l8 + 4512) & 0xFFFFFFFF);
$l29 = (namespace\__loadI64($l8 + 312));
$l9 = (namespace\__loadI64($l8 + 304));
$l13 = (namespace\__loadI32($l8 + 300));
$l14 = (namespace\__loadI32($l8 + 296));
if ((((namespace\__loadI64($l8 + 4528)) < 1))) { goto B2262; }
namespace\f64(($l8 + 4512) & 0xFFFFFFFF);
B2262:
namespace\__storeI64($l8 + 4496, $l9);
namespace\__storeI32($l8 + 4492, $l13);
namespace\__storeI32($l8 + 4488, $l14);
namespace\__storeI64($l8 + 4504, $l29);
F884::run(($l8 + 272) & 0xFFFFFFFF, ($l8 + 4488) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l8 + 288));
$l30 = (namespace\__loadI64($l8 + 280));
$l14 = (namespace\__loadI32($l8 + 276));
$l13 = (namespace\__loadI32($l8 + 272));
if ((($l29 < 1))) { goto B2281; }
namespace\f64(($l8 + 4488) & 0xFFFFFFFF);
B2281:
namespace\__storeI64($l8 + 12120, $l9);
namespace\__storeI64($l8 + 12112, $l30);
namespace\__storeI32($l8 + 12108, $l14);
namespace\__storeI32($l8 + 12104, $l13);
$l14 = (int)((($l16 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)));
if ((($l14 === 0))) { goto B2296; }
if ((((namespace\__loadI328U((($l27 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 123))) { goto B2295; }
$l29 = (F1756::run($l2, $l11));
namespace\f67(($l8 + 248) & 0xFFFFFFFF, $l2, (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1)), $l29);
$l16 = (namespace\__loadI64($l8 + 264));
namespace\__storeI64($l8 + 12096, $l16);
namespace\__storeI64($l8 + 12088, (namespace\__loadI64($l8 + 256)));
namespace\__storeI64($l8 + 12080, (namespace\__loadI64($l8 + 248)));
$l74 = (namespace\f63(1241464, ($l8 + 12104) & 0xFFFFFFFF));
if ((($l74 >= 16))) { goto B2294; }
if ((($l9 < 1))) { goto B2317; }
namespace\f64(($l8 + 12104) & 0xFFFFFFFF);
B2317:
F985::run(($l8 + 1288) & 0xFFFFFFFF, ($l8 + 12080) & 0xFFFFFFFF);
if ((($l16 < 1))) { goto B2323; }
namespace\f64(($l8 + 12080) & 0xFFFFFFFF);
B2323:
$l75 = (namespace\__loadI32($l8 + 1288));
$l13 = ($l75 + 24) & 0xFFFFFFFF;
$l30 = (namespace\__loadI64($l8 + 1304));
$l76 = (namespace\__loadI32($l8 + 1292));
$l28 = (namespace\__loadI64($l8 + 1296));
$l9 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B2293; }
if (((((F1393::run($l13)) & 1) === 0))) { goto B2342; }
F2483::run(($l8 + 200) & 0xFFFFFFFF, $l13, $l3, $l4);
$l16 = (namespace\__loadI64($l8 + 216));
$l11 = (namespace\__loadI64($l8 + 208));
$l14 = (namespace\__loadI32($l8 + 204));
$l17 = (namespace\__loadI32($l8 + 200));
$l15 = ($l13 + 16) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l15)) < 1))) { goto B2355; }
namespace\f64($l13);
B2355:
namespace\__storeI32($l13, $l17);
namespace\__storeI64($l15, $l16);
namespace\__storeI64((($l13 + 8) & 0xFFFFFFFF), $l11);
namespace\__storeI32((($l13 + 4) & 0xFFFFFFFF), $l14);
B2342:
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l13 = ($l13 + 56) & 0xFFFFFFFF;
continue 1;
}
B2296:
if ((($l9 < 1))) { goto B2215; }
goto B2216;
B2295:
if ((($l9 >= 1))) { goto B2216; }
goto B2215;
B2294:
$l14 = 0;
$l17 = (int)(($l9 < -6917529027641081856));
if ((((($l17) ? (((($l9 >> 56) & 255)) & 31) : $l30) !== 9))) { goto B2381; }
$l14 = (int)(((namespace\f21(($l17) ? (($l8 + 12104) & 0xFFFFFFFF) : $l13, 1057867, 9)) === 0));
B2381:
if ((($l9 < 1))) { goto B2388; }
namespace\f64(($l8 + 12104) & 0xFFFFFFFF);
B2388:
if ((($l14 === 0))) { goto B2292; }
F985::run(($l8 + 1288) & 0xFFFFFFFF, ($l8 + 12080) & 0xFFFFFFFF);
if ((($l16 < 1))) { goto B2396; }
namespace\f64(($l8 + 12080) & 0xFFFFFFFF);
B2396:
$l74 = (namespace\__loadI32($l8 + 1288));
$l13 = ($l74 + 24) & 0xFFFFFFFF;
$l28 = (namespace\__loadI64($l8 + 1304));
$l30 = (namespace\__loadI64($l8 + 1296));
$l9 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B2291; }
if (((((F1393::run($l13)) & 1) === 0))) { goto B2413; }
F2483::run(($l8 + 224) & 0xFFFFFFFF, $l13, $l3, $l4);
$l16 = (namespace\__loadI64($l8 + 240));
$l11 = (namespace\__loadI64($l8 + 232));
$l14 = (namespace\__loadI32($l8 + 228));
$l17 = (namespace\__loadI32($l8 + 224));
$l15 = ($l13 + 16) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l15)) < 1))) { goto B2426; }
namespace\f64($l13);
B2426:
namespace\__storeI32($l13, $l17);
namespace\__storeI64($l15, $l16);
namespace\__storeI64((($l13 + 8) & 0xFFFFFFFF), $l11);
namespace\__storeI32((($l13 + 4) & 0xFFFFFFFF), $l14);
B2413:
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l13 = ($l13 + 56) & 0xFFFFFFFF;
continue 1;
}
B2293:
F837::run(($l8 + 1288) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l8 + 8952) & 0xFFFFFFFF, ($l8 + 1288) & 0xFFFFFFFF, 3128);
namespace\__storeF64($l8 + 11760, $l5);
namespace\__storeI64($l8 + 1304, $l30);
namespace\__storeI64($l8 + 1296, $l28);
namespace\__storeI32($l8 + 1292, $l76);
namespace\__storeI32($l8 + 1288, $l75);
F1647::run(($l8 + 680) & 0xFFFFFFFF, $l74, ($l8 + 1288) & 0xFFFFFFFF, ($l8 + 8952) & 0xFFFFFFFF, $l5, $l6, $l7);
namespace\f860(($l8 + 8952) & 0xFFFFFFFF);
$t589 = F68::run(($l8 + 12448) & 0xFFFFFFFF, 608, 3094514125);
namespace\__copy($__bloodpdfEngineM, $t589, ($l8 + 680) & 0xFFFFFFFF, 608);
goto B2290;
B2292:
if ((($l16 < 1))) { goto B2290; }
namespace\f64(($l8 + 12080) & 0xFFFFFFFF);
goto B2290;
B2291:
if (((($l57 & 255) !== 1))) { goto B2462; }
namespace\__storeI64($l8 + 4831, (namespace\__loadI64($l8 + 12439)));
namespace\__storeI64($l8 + 4824, (namespace\__loadI64($l8 + 12432)));
namespace\__storeI64($l8 + 4816, (namespace\__loadI64($l8 + 12424)));
namespace\__storeI64($l8 + 4792, (namespace\__loadI64($l8 + 12400)));
namespace\__storeI64($l8 + 4800, (namespace\__loadI64($l8 + 12408)));
namespace\__storeI64($l8 + 4807, (namespace\__loadI64($l8 + 12415)));
namespace\__storeI64($l8 + 4768, (namespace\__loadI64($l8 + 12376)));
namespace\__storeI64($l8 + 4776, (namespace\__loadI64($l8 + 12384)));
namespace\__storeI64($l8 + 4783, (namespace\__loadI64($l8 + 12391)));
namespace\__storeI64($l8 + 4759, (namespace\__loadI64($l8 + 12367)));
namespace\__storeI64($l8 + 4752, (namespace\__loadI64($l8 + 12360)));
namespace\__storeI64($l8 + 4744, (namespace\__loadI64($l8 + 12352)));
namespace\__storeI64($l8 + 4735, (namespace\__loadI64($l8 + 12343)));
namespace\__storeI64($l8 + 4728, (namespace\__loadI64($l8 + 12336)));
namespace\__storeI64($l8 + 4720, (namespace\__loadI64($l8 + 12328)));
namespace\__storeI64($l8 + 4711, (namespace\__loadI64($l8 + 12319)));
namespace\__storeI64($l8 + 4704, (namespace\__loadI64($l8 + 12312)));
namespace\__storeI64($l8 + 4696, (namespace\__loadI64($l8 + 12304)));
namespace\__storeI64($l8 + 4687, (namespace\__loadI64($l8 + 12295)));
namespace\__storeI64($l8 + 4680, (namespace\__loadI64($l8 + 12288)));
namespace\__storeI64($l8 + 4672, (namespace\__loadI64($l8 + 12280)));
namespace\__storeI64($l8 + 4663, (namespace\__loadI64($l8 + 12271)));
namespace\__storeI64($l8 + 4656, (namespace\__loadI64($l8 + 12264)));
namespace\__storeI64($l8 + 4648, (namespace\__loadI64($l8 + 12256)));
namespace\__storeI64($l8 + 4639, (namespace\__loadI64($l8 + 12247)));
namespace\__storeI64($l8 + 4632, (namespace\__loadI64($l8 + 12240)));
namespace\__storeI64($l8 + 4624, (namespace\__loadI64($l8 + 12232)));
namespace\__storeI64($l8 + 4616, (namespace\__loadI64($l8 + 12224)));
namespace\__storeI328($l8 + 4614, (namespace\__loadI328U($l8 + 12222)));
namespace\__storeI3216($l8 + 4612, (namespace\__loadI3216U($l8 + 12220)));
$l77 = $l133;
$l78 = $l127;
$l60 = $l121;
$l85 = $l115;
goto B2461;
B2462:
namespace\__storeI64($l46 + 8, 0);
namespace\__storeI64($l46, 0);
namespace\__storeI64($l45, 0);
namespace\__storeI64($l45 + 8, 0);
namespace\__storeI64($l44, 0);
namespace\__storeI64($l44 + 8, 0);
namespace\__storeI64($l43, 0);
namespace\__storeI64($l43 + 8, 0);
namespace\__storeI64($l42, 0);
namespace\__storeI64($l42 + 8, 0);
namespace\__storeI64($l41, 0);
namespace\__storeI64($l41 + 8, 0);
namespace\__storeI64($l40, 0);
namespace\__storeI64($l40 + 8, 0);
namespace\__storeI64($l39 + 8, 0);
namespace\__storeI64($l39, 0);
namespace\__zero24($l38);
$l103 = 0.0;
$l112 = 4;
$l114 = 0;
$l113 = 1;
$l102 = 0.0;
$l116 = 0;
$l117 = 0;
$l118 = 0;
$l119 = 0;
$l120 = 0.0;
$l122 = 0;
$l123 = 0;
$l124 = 0;
$l125 = 0;
$l126 = 0.0;
$l128 = 0;
$l129 = 0;
$l130 = 0;
$l131 = 0;
$l132 = 0.0;
$l134 = 0;
$l135 = 0;
$l136 = 0;
$l137 = 0;
$l138 = 0.0;
$l111 = 1;
$l110 = 1;
$l109 = 1;
$l108 = 1;
$l107 = 1;
$l106 = 1;
$l105 = 1;
$l104 = 1;
B2461:
namespace\__storeI64($l56, (namespace\__loadI64($l8 + 4816)));
namespace\__storeI64($l56 + 8, (namespace\__loadI64($l8 + 4824)));
namespace\__storeI64($l56 + 15, (namespace\__loadI64($l8 + 4831)));
namespace\__storeI64($l55, (namespace\__loadI64($l8 + 4792)));
namespace\__storeI64($l55 + 8, (namespace\__loadI64($l8 + 4800)));
namespace\__storeI64($l55 + 15, (namespace\__loadI64($l8 + 4807)));
namespace\__storeI64($l54, (namespace\__loadI64($l8 + 4768)));
namespace\__storeI64($l54 + 8, (namespace\__loadI64($l8 + 4776)));
namespace\__storeI64($l54 + 15, (namespace\__loadI64($l8 + 4783)));
namespace\__storeF64($l8 + 8640, $l103);
namespace\__storeI328($l8 + 8656, $l104);
namespace\__storeI328($l8 + 8680, $l105);
namespace\__storeI328($l8 + 8704, $l106);
namespace\__storeF64($l8 + 8648, $l102);
namespace\__storeI64($l53, (namespace\__loadI64($l8 + 4744)));
namespace\__storeI64($l53 + 8, (namespace\__loadI64($l8 + 4752)));
namespace\__storeI64($l53 + 15, (namespace\__loadI64($l8 + 4759)));
namespace\__storeI64($l52, (namespace\__loadI64($l8 + 4720)));
namespace\__storeI64($l52 + 8, (namespace\__loadI64($l8 + 4728)));
namespace\__storeI64($l52 + 15, (namespace\__loadI64($l8 + 4735)));
namespace\__storeI64($l51, (namespace\__loadI64($l8 + 4696)));
namespace\__storeI64($l51 + 8, (namespace\__loadI64($l8 + 4704)));
namespace\__storeI64($l51 + 15, (namespace\__loadI64($l8 + 4711)));
namespace\__storeI328($l8 + 8728, $l107);
namespace\__storeI328($l8 + 8752, $l108);
namespace\__storeI328($l8 + 8776, $l109);
namespace\__storeI64($l50, (namespace\__loadI64($l8 + 4672)));
namespace\__storeI64($l50 + 8, (namespace\__loadI64($l8 + 4680)));
namespace\__storeI64($l50 + 15, (namespace\__loadI64($l8 + 4687)));
namespace\__storeI64($l49, (namespace\__loadI64($l8 + 4648)));
namespace\__storeI64($l49 + 8, (namespace\__loadI64($l8 + 4656)));
namespace\__storeI64($l49 + 15, (namespace\__loadI64($l8 + 4663)));
namespace\__storeI64($l48, (namespace\__loadI64($l8 + 4616)));
namespace\__storeI64($l48 + 8, (namespace\__loadI64($l8 + 4624)));
namespace\__storeI64($l48 + 16, (namespace\__loadI64($l8 + 4632)));
namespace\__storeI64($l48 + 23, (namespace\__loadI64($l8 + 4639)));
namespace\__storeI328($l8 + 8800, $l110);
namespace\__storeI328($l8 + 8824, $l111);
namespace\__storeI328($l8 + 8848, $l112);
namespace\__storeI328($l8 + 8948, $l113);
namespace\__storeI32($l8 + 8944, $l114);
namespace\__storeI328($l8 + 8943, $l85);
namespace\__storeI328($l8 + 8942, $l116);
namespace\__storeI328($l8 + 8941, $l117);
namespace\__storeI328($l8 + 8940, $l118);
namespace\__storeI32($l8 + 8936, $l119);
namespace\__storeF64($l8 + 8928, $l120);
namespace\__storeI328($l8 + 8927, $l60);
namespace\__storeI328($l8 + 8926, $l122);
namespace\__storeI328($l8 + 8925, $l123);
namespace\__storeI328($l8 + 8924, $l124);
namespace\__storeI32($l8 + 8920, $l125);
namespace\__storeF64($l8 + 8912, $l126);
namespace\__storeI328($l8 + 8911, $l78);
namespace\__storeI328($l8 + 8910, $l128);
namespace\__storeI328($l8 + 8909, $l129);
namespace\__storeI328($l8 + 8908, $l130);
namespace\__storeI32($l8 + 8904, $l131);
namespace\__storeF64($l8 + 8896, $l132);
namespace\__storeI328($l8 + 8895, $l77);
namespace\__storeI328($l8 + 8894, $l134);
namespace\__storeI328($l8 + 8893, $l135);
namespace\__storeI328($l8 + 8892, $l136);
namespace\__storeI32($l8 + 8888, $l137);
namespace\__storeF64($l8 + 8880, $l138);
namespace\__storeI328($l47 + 2, (namespace\__loadI328U($l8 + 4614)));
namespace\__storeI3216($l47, (namespace\__loadI3216U($l8 + 4612)));
F1677::run(($l8 + 8640) & 0xFFFFFFFF, (($l30 === 0)) ? 1299072 : $l74, $l30, $l5, $l6, $l7);
$l9 = $l30;
$l13 = $l74;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B2684; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 8584) & 0xFFFFFFFF, $l13, 56);
$t653 = namespace\f74($l31, 56, 3094514125);
namespace\__copy($__bloodpdfEngineM, $t653, ($l8 + 8584) & 0xFFFFFFFF, 56);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l13 = ($l13 + 56) & 0xFFFFFFFF;
continue 1;
}
B2684:
$l9 = (namespace\__loadI64(0 + 1298840));
$l16 = $l9 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l16 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1)))) | ($l9 & -4294967296));
F252::run($l74, ($l74) ? ((($l28 === 0)) ? $l30 : 0) : $l30, $l28);
namespace\__storeI6432(0 + 1298840, $l9);
namespace\__storeI64($l8 + 12424, (namespace\__loadI64($l56)));
namespace\__storeI64($l8 + 12432, (namespace\__loadI64($l56 + 8)));
namespace\__storeI64($l8 + 12439, (namespace\__loadI64($l56 + 15)));
namespace\__storeI64($l8 + 12400, (namespace\__loadI64($l55)));
namespace\__storeI64($l8 + 12408, (namespace\__loadI64($l55 + 8)));
namespace\__storeI64($l8 + 12415, (namespace\__loadI64($l55 + 15)));
namespace\__storeI64($l8 + 12376, (namespace\__loadI64($l54)));
namespace\__storeI64($l8 + 12384, (namespace\__loadI64($l54 + 8)));
namespace\__storeI64($l8 + 12391, (namespace\__loadI64($l54 + 15)));
$l102 = (namespace\__loadF64($l8 + 8648));
$l103 = (namespace\__loadF64($l8 + 8640));
$l104 = (namespace\__loadI328U($l8 + 8656));
$l105 = (namespace\__loadI328U($l8 + 8680));
$l106 = (namespace\__loadI328U($l8 + 8704));
namespace\__storeI64($l8 + 12352, (namespace\__loadI64($l53)));
namespace\__storeI64($l8 + 12360, (namespace\__loadI64($l53 + 8)));
namespace\__storeI64($l8 + 12367, (namespace\__loadI64($l53 + 15)));
namespace\__storeI64($l8 + 12328, (namespace\__loadI64($l52)));
namespace\__storeI64($l8 + 12336, (namespace\__loadI64($l52 + 8)));
namespace\__storeI64($l8 + 12343, (namespace\__loadI64($l52 + 15)));
namespace\__storeI64($l8 + 12304, (namespace\__loadI64($l51)));
namespace\__storeI64($l8 + 12312, (namespace\__loadI64($l51 + 8)));
namespace\__storeI64($l8 + 12319, (namespace\__loadI64($l51 + 15)));
$l107 = (namespace\__loadI328U($l8 + 8728));
$l108 = (namespace\__loadI328U($l8 + 8752));
$l109 = (namespace\__loadI328U($l8 + 8776));
namespace\__storeI64($l8 + 12280, (namespace\__loadI64($l50)));
namespace\__storeI64($l8 + 12288, (namespace\__loadI64($l50 + 8)));
namespace\__storeI64($l8 + 12295, (namespace\__loadI64($l50 + 15)));
namespace\__storeI64($l8 + 12256, (namespace\__loadI64($l49)));
namespace\__storeI64($l8 + 12264, (namespace\__loadI64($l49 + 8)));
namespace\__storeI64($l8 + 12271, (namespace\__loadI64($l49 + 15)));
namespace\__storeI64($l8 + 12224, (namespace\__loadI64($l48)));
namespace\__storeI64($l8 + 12232, (namespace\__loadI64($l48 + 8)));
namespace\__storeI64($l8 + 12240, (namespace\__loadI64($l48 + 16)));
namespace\__storeI64($l8 + 12247, (namespace\__loadI64($l48 + 23)));
$l110 = (namespace\__loadI328U($l8 + 8800));
$l111 = (namespace\__loadI328U($l8 + 8824));
$l112 = (namespace\__loadI328U($l8 + 8848));
$l113 = (namespace\__loadI328U($l8 + 8948));
$l114 = (namespace\__loadI32($l8 + 8944));
$l115 = (namespace\__loadI328U($l8 + 8943));
$l116 = (namespace\__loadI328U($l8 + 8942));
$l117 = (namespace\__loadI328U($l8 + 8941));
$l118 = (namespace\__loadI328U($l8 + 8940));
$l119 = (namespace\__loadI32($l8 + 8936));
$l120 = (namespace\__loadF64($l8 + 8928));
$l121 = (namespace\__loadI328U($l8 + 8927));
$l122 = (namespace\__loadI328U($l8 + 8926));
$l123 = (namespace\__loadI328U($l8 + 8925));
$l124 = (namespace\__loadI328U($l8 + 8924));
$l125 = (namespace\__loadI32($l8 + 8920));
$l126 = (namespace\__loadF64($l8 + 8912));
$l127 = (namespace\__loadI328U($l8 + 8911));
$l128 = (namespace\__loadI328U($l8 + 8910));
$l129 = (namespace\__loadI328U($l8 + 8909));
$l130 = (namespace\__loadI328U($l8 + 8908));
$l131 = (namespace\__loadI32($l8 + 8904));
$l132 = (namespace\__loadF64($l8 + 8896));
$l133 = (namespace\__loadI328U($l8 + 8895));
$l134 = (namespace\__loadI328U($l8 + 8894));
$l135 = (namespace\__loadI328U($l8 + 8893));
$l136 = (namespace\__loadI328U($l8 + 8892));
$l137 = (namespace\__loadI32($l8 + 8888));
$l138 = (namespace\__loadF64($l8 + 8880));
namespace\__storeI328($l8 + 12222, (namespace\__loadI328U($l47 + 2)));
namespace\__storeI3216($l8 + 12220, (namespace\__loadI3216U($l47)));
$l57 = 1;
B2290:
$l29 = ((($l29 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? ((\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1))) : $l12;
continue 1;
B2217:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = ($l27 + (($l29 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l16 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B2853; }
$l29 = $l16;
goto B2849;
B2853:
$l14 = (namespace\__loadI328U($l13));
$l15 = $l17 & 255;
if ((($l15 === 0))) { goto B2850; }
$l11 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
if ((($l14 !== 92))) { goto B2865; }
if ((!(($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B2865; }
$l13 = ($l13 + 2) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 2) ? $v64 : namespace\__add64($l16, 2));
continue 1;
B2865:
break;
}
$l17 = (($l14 === $l15)) ? 0 : $l17;
$l29 = $l11;
continue 1;
B2850:
if ((($l14 === 34))) { goto B2847; }
if ((($l14 === 39))) { goto B2847; }
if ((($l14 === 64))) { goto B2849; }
if ((($l14 !== 59))) { goto B2848; }
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
B2849:
namespace\f67(($l8 + 176) & 0xFFFFFFFF, $l2, $l9, $l29);
$l9 = (namespace\__loadI64($l8 + 192));
namespace\__storeI64($l8 + 8576, $l9);
$l16 = (namespace\__loadI64($l8 + 184));
namespace\__storeI64($l8 + 8568, $l16);
namespace\__storeI32($l8 + 8564, (namespace\__loadI32($l8 + 180)));
$l13 = (namespace\__loadI32($l8 + 176));
namespace\__storeI32($l8 + 8560, $l13);
$l14 = (int)(($l9 < -6917529027641081856));
namespace\f98(($l8 + 12128) & 0xFFFFFFFF, ($l14) ? (($l8 + 8560) & 0xFFFFFFFF) : $l13, ($l14) ? (((($l9 >> 56) & 255)) & 31) : $l16);
if ((((namespace\__loadI64($l8 + 8576)) < 1))) { goto B2904; }
namespace\f64(($l8 + 8560) & 0xFFFFFFFF);
B2904:
namespace\f99(($l8 + 12128) & 0xFFFFFFFF, 59);
continue 2;
B2848:
$l17 = 0;
goto B2846;
B2847:
$l17 = $l14;
B2846:
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
continue 1;
}
B2216:
namespace\f64(($l8 + 12104) & 0xFFFFFFFF);
B2215:
$l29 = (\is_int($v64 = $l11 + $l14) ? $v64 : namespace\__add64($l11, $l14));
continue 1;
}
}
}
