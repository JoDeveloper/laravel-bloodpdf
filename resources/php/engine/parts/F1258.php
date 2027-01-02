<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1258 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l38 = 0.0;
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
$l58 = 0.0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0.0;
$l65 = 0.0;
$l66 = 0.0;
$l67 = 0.0;
$l68 = 0.0;
$l69 = 0.0;
$l70 = 0.0;
$l71 = 0;
$l72 = 0.0;
$l73 = 0.0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l79 = 0;
$l80 = 0;
$l81 = 0;
$l82 = 0;
$l83 = 0.0;
$l84 = 0.0;
$l85 = 0;
$l86 = 0;
$l87 = 0.0;
$l88 = 0.0;
$l89 = 0.0;
$l90 = 0;
$l91 = 0.0;
$l92 = 0.0;
$l93 = 0;
$l94 = 0;
$l95 = 0.0;
$l96 = 0.0;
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
$l111 = 0;
$l112 = 0;
$l113 = 0.0;
$l114 = 0.0;
$l115 = 0;
$l116 = 0.0;
$l117 = 0.0;
$l118 = 0.0;
$l119 = 0;
$l120 = 0;
$l121 = 0.0;
$l122 = 0.0;
$l123 = 0.0;
$l124 = 0;
$l125 = 0;
$l126 = 0;
$l127 = 0;
$l128 = 0;
$l129 = 0;
$l130 = 0;
$l131 = 0.0;
$l132 = 0;
$l133 = 0;
$l134 = 0;
$l135 = 0.0;
$l136 = 0.0;
$l137 = 0;
$l138 = 0;
$l139 = 0;
$l140 = 0;
$l141 = 0;
$l142 = 0;
$l143 = 0.0;
$l144 = 0;
$l145 = 0;
$l146 = 0;
$l147 = 0.0;
$l15 = ($__bloodpdfEngineG0 - 14032) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l15;
namespace\__fill($__bloodpdfEngineM, ($l15 + 10944) & 0xFFFFFFFF, 0, 160);
$l16 = (namespace\__loadI64($l3 + 8));
if (((((int)(($l16 === 0))) === 0))) { goto B139; }
$t2 = namespace\__loadI32($l3);
$t3 = namespace\__loadI64($l3 + 8);
$t4 = namespace\__loadI64($l3 + 16);
F1244::run($t2, $t3, $t4);
namespace\__zero24($l0 + 8);
namespace\__storeI64($l0, 0);
goto B138;
B139:
if (((namespace\__loadI32($l1 + 4944)))) { goto B154; }
$t7 = namespace\__loadI32($l3);
$t8 = namespace\__loadI64($l3 + 8);
$t9 = namespace\__loadI64($l3 + 16);
F1244::run($t7, $t8, $t9);
namespace\__zero24($l0 + 8);
namespace\__storeI64($l0, 0);
goto B138;
B154:
$t10 = namespace\__loadI64($l1 + 736);
$l17 = $l10;
if ((!(($l17 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN)))) { goto B169; }
$l18 = ((namespace\__loadI32($l1 + 728)) + ((($l10 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l19 = (namespace\__loadI32($l3));
$l20 = ($l19 + 4294966944) & 0xFFFFFFFF;
$l21 = 0;
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = ($l20 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l24 = $l22;
if ((($l16 === $l24))) { goto B168; }
$l22 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l23 = ($l23 + 352) & 0xFFFFFFFF;
$t16 = (namespace\__loadI328U($l23));
if ($t16 === 0) { goto B187; } elseif ($t16 === 1) { goto B185; } elseif ($t16 === 2) { goto B186; } elseif ($t16 === 3) { goto B186; } elseif ($t16 === 4) { goto B194; } elseif ($t16 === 5) { continue 1; } elseif ($t16 === 6) { continue 1; } elseif ($t16 === 7) { continue 1; } elseif ($t16 === 8) { goto B186; } else { continue 1; }
B194:
break;
}
$l23 = $l21 & 1;
$l21 = 0;
if ((($l23 === 0))) { continue 1; }
goto B184;
B187:
$l25 = $l21 & 1;
$l21 = 0;
if ((($l25 === 0))) { continue 1; }
$l21 = (F1245::run(($l23 + 8) & 0xFFFFFFFF));
continue 1;
B186:
$l21 = 0;
continue 1;
B185:
$l23 = (namespace\__loadI328U($l23 + 32));
$l25 = $l21 & $l23;
$l21 = $l23;
if (((($l25 & 1) === 0))) { continue 1; }
B184:
break;
}
if ((!(($l24 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B168; }
F251::run(($l15 + 576) & 0xFFFFFFFF, 352, $l16, 1890506353);
namespace\__storeI64($l15 + 13472, 0);
$l21 = 0;
namespace\__storeI32($l15 + 13468, 0);
namespace\__storeI64($l15 + 13480, (namespace\__loadI64($l15 + 584)));
namespace\__storeI6432($l15 + 13464, (namespace\__loadI64($l15 + 576)));
$l20 = ($l15 + 624) & 0xFFFFFFFF;
$l26 = (namespace\__loadI64($l3 + 16));
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === $l16))) { goto B254; }
namespace\__copy($__bloodpdfEngineM, ($l15 + 12400) & 0xFFFFFFFF, ($l19 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF, 352);
if ((($l26 !== 0))) { goto B258; }
F1243::run(($l15 + 12400) & 0xFFFFFFFF);
B258:
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
namespace\__copy($__bloodpdfEngineM, ($l15 + 616) & 0xFFFFFFFF, ($l15 + 12400) & 0xFFFFFFFF, 352);
$t29 = (namespace\__loadI328U($l15 + 616));
if ($t29 === 0) { goto B265; } elseif ($t29 === 1) { goto B266; } elseif ($t29 === 2) { goto B267; } elseif ($t29 === 3) { goto B267; } elseif ($t29 === 4) { goto B268; } elseif ($t29 === 5) { goto B269; } elseif ($t29 === 6) { goto B269; } elseif ($t29 === 7) { goto B269; } elseif ($t29 === 8) { goto B267; } elseif ($t29 === 9) { goto B269; } else { goto B267; }
B269:
F1242::run(($l15 + 13464) & 0xFFFFFFFF, ($l15 + 12400) & 0xFFFFFFFF);
continue 1;
B268:
$t30 = namespace\__loadI32($l15 + 13464);
$l22 = (namespace\__loadI64($l15 + 13472));
$l23 = ((($t30 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 4294966944) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l22 === 0))) === 0))) { goto B283; }
$l22 = 0;
goto B246;
B283:
if ((((namespace\__loadI328U($l23)) !== 1))) { goto B246; }
if ((((namespace\__loadI328U((($l23 + 32) & 0xFFFFFFFF))) !== 1))) { goto B246; }
namespace\__copy($__bloodpdfEngineM, ($l15 + 12048) & 0xFFFFFFFF, $l23, 352);
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l23 = ($l23 + 4294966944) & 0xFFFFFFFF;
F1432::run(($l15 + 12048) & 0xFFFFFFFF);
continue 1;
}
B267:
F1242::run(($l15 + 13464) & 0xFFFFFFFF, ($l15 + 12400) & 0xFFFFFFFF);
goto B245;
B266:
if ((((namespace\__loadI328U($l15 + 648)) === 0))) { goto B247; }
$l3 = (namespace\__loadI328U($l15 + 747));
if (((($l23 & 1) === 0))) { goto B250; }
if (((($l21 & 1) === 0))) { goto B252; }
if (((((($l3 + 4294967295) & 0xFFFFFFFF) & 255) < 2))) { goto B253; }
namespace\__copy($__bloodpdfEngineM, ($l15 + 11696) & 0xFFFFFFFF, ($l15 + 12400) & 0xFFFFFFFF, 352);
$l23 = (namespace\__loadI328U($l15 + 11696));
if ((($l23 > 7))) { goto B318; }
if ((((1 << ($l23 & 31)) & 0xFFFFFFFF) & 180)) { goto B317; }
B318:
F1249::run(($l15 + 12400) & 0xFFFFFFFF);
B317:
namespace\__storeI64($l15 + 11888, 0);
namespace\__storeI328($l15 + 11696, 5);
F1242::run(($l15 + 13464) & 0xFFFFFFFF, ($l15 + 11696) & 0xFFFFFFFF);
goto B251;
B265:
$l3 = (F1245::run($l20));
$l23 = $l3 & $l23;
$l21 = $l3 & $l21;
F1242::run(($l15 + 13464) & 0xFFFFFFFF, ($l15 + 12400) & 0xFFFFFFFF);
continue 1;
B254:
$l22 = (namespace\__loadI64(0 + 1299352));
$l24 = $l22 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l24 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1)))) | ($l22 & -4294967296));
F1244::run($l19, (($l26 === 0)) ? $l16 : 0, $l26);
namespace\__storeI6432(0 + 1299352, $l22);
$l3 = ($l15 + 13464) & 0xFFFFFFFF;
goto B168;
B253:
F1432::run(($l15 + 12400) & 0xFFFFFFFF);
$l21 = 1;
$l23 = 1;
continue 1;
B252:
F1432::run(($l15 + 12400) & 0xFFFFFFFF);
B251:
$l23 = 1;
$l21 = 0;
continue 1;
B250:
$l21 = (int)((((($l3 + 4294967295) & 0xFFFFFFFF) & 255) < 2));
F1242::run(($l15 + 13464) & 0xFFFFFFFF, ($l15 + 12400) & 0xFFFFFFFF);
$l23 = 1;
continue 1;
}
B247:
F1242::run(($l15 + 13464) & 0xFFFFFFFF, ($l15 + 12400) & 0xFFFFFFFF);
goto B245;
B246:
namespace\__storeI64($l15 + 13472, $l22);
F1242::run(($l15 + 13464) & 0xFFFFFFFF, ($l15 + 12400) & 0xFFFFFFFF);
B245:
$l21 = 0;
continue 1;
}
B169:
namespace\f48(508481133, 20);
namespace\__trap();
B168:
namespace\__storeI64($l15 + 11672, (namespace\__loadI64($l3)));
$l27 = (namespace\__loadI64($l3 + 8));
namespace\__storeI64($l15 + 11680, $l27);
namespace\__storeI64($l15 + 11688, (namespace\__loadI64($l3 + 16)));
$l28 = 0;
if ((($l27 !== 0))) { goto B387; }
$t52 = namespace\__loadI32($l15 + 11672);
$t53 = namespace\__loadI64($l15 + 11688);
F1244::run($t52, 0, $t53);
namespace\__zero24($l0 + 8);
namespace\__storeI64($l0, 0);
goto B138;
B387:
if (((($l11 & 255) !== 1))) { goto B400; }
$l22 = (namespace\__loadI64($l1 + 736));
$l29 = $l12;
if ((!(($l29 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B404; }
$l24 = (namespace\__loadI64($l15 + 11688));
$l3 = (namespace\__loadI32($l15 + 11672));
$l23 = (namespace\__loadI32($l1 + 728));
if ((((namespace\__loadI328U((($l23 + ((($l12 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3125)) === 1))) { goto B414; }
$l21 = (namespace\__loadI32($l15 + 11676));
goto B403;
B414:
if ((!(($l17 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B424; }
$l30 = ($l15 + 11704) & 0xFFFFFFFF;
F251::run(($l15 + 560) & 0xFFFFFFFF, 352, $l27, 4101765481);
namespace\__storeI64($l15 + 13472, 0);
namespace\__storeI32($l15 + 13468, 0);
namespace\__storeI64($l15 + 13480, (namespace\__loadI64($l15 + 568)));
namespace\__storeI6432($l15 + 13464, (namespace\__loadI64($l15 + 560)));
$l25 = ($l23 + ((($l10 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l31 = ((($l15 + 12400) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l32 = ((($l15 + 616) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === $l27))) { goto B444; }
namespace\__copy($__bloodpdfEngineM, ($l15 + 12400) & 0xFFFFFFFF, ($l3 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF, 352);
if ((($l24 !== 0))) { goto B448; }
F1243::run(($l15 + 12400) & 0xFFFFFFFF);
B448:
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
namespace\__copy($__bloodpdfEngineM, ($l15 + 616) & 0xFFFFFFFF, ($l15 + 12400) & 0xFFFFFFFF, 352);
if (((namespace\__loadI328U($l15 + 616)))) { goto B441; }
$t70 = namespace\__loadF64($l15 + 712);
$t71 = namespace\__loadF64($l25 + 2832);
if ((((\abs(($t70 - $t71))) > (0.01)))) { goto B441; }
$l16 = (namespace\__loadI64($l15 + 640));
$t74 = namespace\__loadI64($l15 + 632);
if (((((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $t74) === 0))) { goto B441; }
F1067::run(($l15 + 13336) & 0xFFFFFFFF, $l32);
$l16 = (namespace\__loadI64($l15 + 13344));
if ((((1 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B468; }
if ((((namespace\__loadI64($l15 + 13352)) === 0))) { goto B441; }
$l19 = (namespace\__loadI32($l15 + 13336));
goto B442;
B468:
$l19 = (namespace\__loadI32($l15 + 13336));
$l23 = ($l19 + 4) & 0xFFFFFFFF;
$l20 = (F1071::run((namespace\__loadI32($l19))));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
if ((($l16 === 0))) { goto B443; }
$l21 = (namespace\__loadI32($l23));
$l23 = ($l23 + 4) & 0xFFFFFFFF;
$t86 = F1071::run($l21);
if ((((($l20 ^ $t86) & 1) === 0))) { continue 1; }
break;
}
if ((((namespace\__loadI64($l15 + 13352)) === 0))) { goto B499; }
namespace\f80($l19);
B499:
$l16 = (namespace\__loadI64($l31 + 16));
namespace\__storeI64($l15 + 12912, $l16);
namespace\__storeI64($l15 + 12904, (namespace\__loadI64($l31 + 8)));
namespace\__storeI64($l15 + 12896, (namespace\__loadI64($l31)));
if ((($l16 > 0))) { goto B513; }
if ((($l16 !== -5764607523034234880))) { goto B512; }
B513:
namespace\f115(($l15 + 12896) & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l15 + 12912));
B512:
F1067::run(($l15 + 13096) & 0xFFFFFFFF, ($l15 + 12896) & 0xFFFFFFFF);
if ((($l16 < 1))) { goto B524; }
namespace\f64(($l15 + 12896) & 0xFFFFFFFF);
B524:
$l33 = (namespace\__loadI32($l15 + 13096));
$l34 = ($l33 + 4) & 0xFFFFFFFF;
$l16 = 0;
$l19 = 0;
$l26 = (namespace\__loadI64($l15 + 13104));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l16 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B539; }
$l23 = ((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l21 = (namespace\__loadI32((($l33 + $l23) & 0xFFFFFFFF)));
$l20 = (F1071::run($l21));
namespace\f70(($l15 + 544) & 0xFFFFFFFF, 0, 0, 0, 4, 4101765481);
$l35 = (namespace\__loadI64($l15 + 552));
$l36 = (namespace\__loadI32($l15 + 544));
namespace\__storeI32($l36, $l21);
namespace\__storeI32($l15 + 13228, 0);
namespace\__storeI64($l15 + 13240, $l35);
namespace\__storeI32($l15 + 13224, $l36);
$l23 = ($l34 + $l23) & 0xFFFFFFFF;
namespace\__storeI64($l15 + 13232, 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
if ((($l26 !== $l16))) { goto B560; }
$l16 = $l26;
goto B538;
B560:
$l21 = (namespace\__loadI32($l23));
$t106 = F1071::run($l21);
if ((($l20 ^ $t106) & 1)) { goto B538; }
namespace\f128(($l15 + 13224) & 0xFFFFFFFF, $l21);
$l23 = ($l23 + 4) & 0xFFFFFFFF;
continue 1;
}
B539:
if ((((namespace\__loadI64($l15 + 13112)) === 0))) { goto B577; }
namespace\f80($l33);
B577:
F1432::run(($l15 + 12400) & 0xFFFFFFFF);
continue 2;
B538:
$l21 = (namespace\__loadI32($l15 + 13224));
$t111 = namespace\__loadI64($l15 + 13232);
F1069::run(($l15 + 520) & 0xFFFFFFFF, $l21, $t111);
$l35 = (namespace\__loadI64($l15 + 536));
$l37 = (namespace\__loadI64($l15 + 528));
$l23 = (namespace\__loadI32($l15 + 520));
if ((((namespace\__loadI64($l15 + 13240)) === 0))) { goto B596; }
namespace\f80($l21);
B596:
namespace\__store24($l15 + 12936, $l35, $l37, $l23);
namespace\__copy($__bloodpdfEngineM, ($l15 + 12048) & 0xFFFFFFFF, ($l15 + 12400) & 0xFFFFFFFF, 352);
F1243::run(($l15 + 12048) & 0xFFFFFFFF);
namespace\__storeI64($l30 + 16, (namespace\__loadI64($l15 + 12952)));
namespace\__storeI64($l30 + 8, (namespace\__loadI64($l15 + 12944)));
namespace\__storeI64($l30, (namespace\__loadI64($l15 + 12936)));
$l37 = (namespace\__loadI64($l15 + 11720));
if ((($l37 > 0))) { goto B615; }
if ((($l37 !== -5764607523034234880))) { goto B614; }
B615:
namespace\f115($l30);
B614:
namespace\__storeI328($l15 + 11696, 0);
$l23 = (namespace\__loadI328U($l15 + 12048));
if ((($l23 > 7))) { goto B627; }
if ((((1 << ($l23 & 31)) & 0xFFFFFFFF) & 180)) { goto B626; }
B627:
F1249::run(($l15 + 12048) & 0xFFFFFFFF);
B626:
namespace\__copy($__bloodpdfEngineM, ($l15 + 12048) & 0xFFFFFFFF, ($l15 + 11696) & 0xFFFFFFFF, 72);
$t126 = namespace\__loadI32($l15 + 12372);
$t127 = namespace\__loadF64($l15 + 12144);
$t128 = namespace\__loadF64($l15 + 12152);
$t129 = namespace\__loadI328U($l15 + 12177);
$t130 = namespace\__loadI328U($l15 + 12178);
$l38 = (F1250::run($l2, $t126, ($l15 + 12936) & 0xFFFFFFFF, $t127, $t128, $t129, $t130));
if ((($l35 < 1))) { goto B645; }
namespace\f64(($l15 + 12936) & 0xFFFFFFFF);
B645:
namespace\__storeF64($l15 + 12240, $l38);
if (((($l19 & 1) === 0))) { goto B651; }
namespace\__storeI64($l15 + 12312, 0);
B651:
if ((!(($l16 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B656; }
namespace\__storeI64($l15 + 12320, 0);
B656:
F1242::run(($l15 + 13464) & 0xFFFFFFFF, ($l15 + 12048) & 0xFFFFFFFF);
$l19 = 1;
continue 1;
}
B444:
$l22 = (namespace\__loadI64(0 + 1299352));
$l16 = $l22 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l16 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1)))) | ($l22 & -4294967296));
F1244::run($l3, ($l3) ? ((($l24 === 0)) ? $l27 : 0) : $l27, $l24);
namespace\__storeI6432(0 + 1299352, $l22);
$l22 = (namespace\__loadI64($l1 + 736));
$l23 = (namespace\__loadI32($l1 + 728));
$l24 = (namespace\__loadI64($l15 + 13480));
$l27 = (namespace\__loadI64($l15 + 13472));
$l21 = (namespace\__loadI32($l15 + 13468));
$l3 = (namespace\__loadI32($l15 + 13464));
goto B403;
B443:
if ((((namespace\__loadI64($l15 + 13352)) === 0))) { goto B441; }
B442:
namespace\f80($l19);
B441:
F1242::run(($l15 + 13464) & 0xFFFFFFFF, ($l15 + 12400) & 0xFFFFFFFF);
continue 1;
}
B424:
namespace\f48(2050882740, 19);
namespace\__trap();
B404:
namespace\f48(2050882740, 1);
namespace\__trap();
B403:
namespace\__storeI64($l15 + 11688, $l24);
namespace\__storeI32($l15 + 11676, $l21);
namespace\__storeI32($l15 + 11672, $l3);
namespace\__storeI64($l15 + 11680, $l27);
if ((!(($l29 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B706; }
if ((!(($l17 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B709; }
$l39 = (int)(($l27 === 0));
$l34 = ($l23 + ((($l10 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t146 = namespace\__loadI32($l34 + 1976);
$t147 = namespace\__loadI64((($l34 + 1984) & 0xFFFFFFFF));
$t148 = namespace\__loadI3216U($l34 + 3036);
$t149 = namespace\__loadI328U($l34 + 3073);
$l40 = (F1239::run($l2, $t146, $t147, $t148, $t149, 100.0));
$l23 = ($l23 + ((($l12 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t151 = namespace\__loadI32($l23 + 1976);
$t152 = namespace\__loadI64((($l23 + 1984) & 0xFFFFFFFF));
$t153 = namespace\__loadI3216U($l23 + 3036);
$t154 = namespace\__loadI328U($l23 + 3073);
$l41 = (F1239::run($l2, $t151, $t152, $t153, $t154, 100.0));
F1272::run(($l15 + 12048) & 0xFFFFFFFF, $l23);
$l21 = ($l23 + 3051) & 0xFFFFFFFF;
$l42 = 1;
if (((namespace\__loadI328U($l23 + 3083)))) { goto B730; }
if (((namespace\__loadI328U($l23 + 3084)))) { goto B730; }
$l42 = (namespace\__loadI328U($l23 + 3085));
B730:
$l43 = (namespace\__loadI328U($l21));
$l31 = (namespace\__loadI328U($l23 + 3125));
$l20 = 0;
$l22 = 0;
if (($l39)) { goto B746; }
F251::run(($l15 + 504) & 0xFFFFFFFF, 352, $l27, 2152128517);
$l20 = (namespace\__loadI32($l15 + 504));
$l22 = (namespace\__loadI64($l15 + 512));
B746:
$l21 = ($l39) ? 1299584 : $l3;
$l36 = ($l15 + 11704) & 0xFFFFFFFF;
namespace\__store24($l15 + 13464, $l22, 0, $l20);
$l44 = ($l23 + 2336) & 0xFFFFFFFF;
$l45 = ($l34 + 3052) & 0xFFFFFFFF;
$l46 = ($l15 + 784) & 0xFFFFFFFF;
$l47 = ($l15 + 753) & 0xFFFFFFFF;
$l48 = ($l15 + 12113) & 0xFFFFFFFF;
$l49 = ($l15 + 751) & 0xFFFFFFFF;
$l30 = ($l15 + 744) & 0xFFFFFFFF;
$l25 = ($l15 + 720) & 0xFFFFFFFF;
$l50 = ($l15 + 12111) & 0xFFFFFFFF;
$l32 = ($l15 + 12104) & 0xFFFFFFFF;
$l19 = ($l15 + 12080) & 0xFFFFFFFF;
$l51 = ($l15 + 740) & 0xFFFFFFFF;
$l3 = ((($l15 + 616) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF;
$l33 = ($l15 + 624) & 0xFFFFFFFF;
$l52 = $l31 & 255;
$l53 = ($l23 + 1984) & 0xFFFFFFFF;
$l22 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === 0))) { goto B784; }
namespace\__copy($__bloodpdfEngineM, ($l15 + 12400) & 0xFFFFFFFF, $l21, 352);
F1243::run(($l15 + 12400) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l15 + 616) & 0xFFFFFFFF, ($l15 + 12400) & 0xFFFFFFFF, 352);
$t168 = (namespace\__loadI328U($l15 + 616));
if ($t168 === 0) { goto B791; } elseif ($t168 === 1) { goto B790; } else { goto B780; }
B791:
$l20 = (F101::run($l51, $l45));
$l38 = (namespace\__loadF64($l15 + 712));
$t171 = namespace\__loadF64($l34 + 2832);
$l31 = (int)(((\abs(($l38 - $t171))) > (0.01)));
if (($l31)) { goto B798; }
$l38 = (namespace\__loadF64($l23 + 2832));
B798:
$l54 = (namespace\__loadI32($l15 + 940));
if (($l20 & 1)) { goto B811; }
$l55 = (namespace\__loadI32($l15 + 740));
goto B810;
B811:
$l55 = (namespace\__loadI32($l23 + 3052));
B810:
$l20 = (namespace\__loadI328U($l23 + 3077));
if ((($l20 === 0))) { goto B821; }
F1373::run(($l15 + 480) & 0xFFFFFFFF, $l33, $l20, $l44);
namespace\__storeI64($l15 + 12952, (namespace\__loadI64($l15 + 496)));
namespace\__storeI64($l15 + 12944, (namespace\__loadI64($l15 + 488)));
namespace\__storeI64($l15 + 12936, (namespace\__loadI64($l15 + 480)));
goto B782;
B821:
$l24 = (namespace\__loadI64($l33 + 16));
namespace\__storeI64($l15 + 12952, $l24);
namespace\__storeI64($l15 + 12944, (namespace\__loadI64($l33 + 8)));
namespace\__storeI64($l15 + 12936, (namespace\__loadI64($l33)));
if ((($l24 > 0))) { goto B783; }
if ((($l24 === -5764607523034234880))) { goto B783; }
goto B782;
B790:
$l31 = (F101::run($l51, $l45));
$l38 = (namespace\__loadF64($l15 + 712));
$t190 = namespace\__loadF64($l34 + 2832);
$l54 = (int)(((\abs(($l38 - $t190))) > (0.01)));
if (($l54)) { goto B850; }
$l38 = (namespace\__loadF64($l23 + 2832));
B850:
$l20 = (namespace\__loadI32($l15 + 940));
if (($l31 & 1)) { goto B863; }
$l31 = (namespace\__loadI32($l15 + 740));
goto B862;
B863:
$l31 = (namespace\__loadI32($l23 + 3052));
B862:
$l20 = (($l20 === $l40)) ? $l41 : $l20;
$l55 = (namespace\__loadI3216U($l15 + 12108));
if ((((namespace\__loadI328U($l15 + 750)) === 0))) { goto B877; }
$l56 = 1;
goto B876;
B877:
$t200 = namespace\__loadI3216U($l23 + 3036);
$l56 = (F1375::run($l2, $l20, $t200));
B876:
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l15 + 12064)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l15 + 12056)));
namespace\__storeI64($l3, (namespace\__loadI64($l15 + 12048)));
namespace\__storeI64($l25, (namespace\__loadI64($l19)));
namespace\__storeI64($l25 + 8, (namespace\__loadI64($l19 + 8)));
namespace\__storeI32($l25 + 16, (namespace\__loadI32($l19 + 16)));
namespace\__storeI3216($l30, (namespace\__loadI3216U($l32)));
namespace\__storeI328($l30 + 2, (namespace\__loadI328U($l32 + 2)));
namespace\__storeF64($l15 + 712, $l38);
namespace\__storeI32($l15 + 740, $l31);
namespace\__storeI64($l49, (namespace\__loadI64($l50)));
namespace\__storeI328($l49 + 8, (namespace\__loadI328U($l50 + 8)));
namespace\__storeI328($l15 + 750, $l56 & 1);
namespace\__storeI3216($l15 + 748, $l55);
namespace\__storeI32($l15 + 940, $l20);
$t212 = namespace\__loadF64($l23 + 2848);
$t213 = namespace\__loadI328U($l23 + 3126);
$t214 = namespace\__loadI328U($l23 + 3127);
$t215 = F1250::run($l2, $l20, $l33, $l38, $t212, $t213, $t214);
$t216 = namespace\__loadF64($l23 + 2856);
namespace\__storeF64($l15 + 808, $t215 + $t216);
if (($l54)) { goto B919; }
namespace\__storeF64($l15 + 816, (F110::run($l2, $l20, $l38)));
$t219 = F111::run($l2, $l20, $l38);
namespace\__storeF64($l15 + 824, -$t219);
$l38 = (F1240::run($l2, $l20, $l23));
namespace\__storeF64($l15 + 840, $l38);
namespace\__storeF64($l15 + 832, $l38);
B919:
$t221 = namespace\__loadI32($l15 + 936);
if (((($l42 & ((int)(($t221 === 4294967295)))) !== 1))) { goto B931; }
namespace\__storeI32($l15 + 936, $l12);
B931:
if (((($l43 & 255) === 0))) { goto B780; }
if (((namespace\__loadI328U($l15 + 960)) & 1)) { goto B780; }
goto B781;
B784:
$l24 = (namespace\__loadI64($l15 + 13480));
$l16 = (namespace\__loadI64($l15 + 13472));
$l22 = $l16;
$l3 = (namespace\__loadI32($l15 + 13464));
$l23 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === 0))) { goto B952; }
namespace\__copy($__bloodpdfEngineM, ($l15 + 11320) & 0xFFFFFFFF, $l23, 352);
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l23 = ($l23 + 352) & 0xFFFFFFFF;
F1242::run(($l15 + 11672) & 0xFFFFFFFF, ($l15 + 11320) & 0xFFFFFFFF);
continue 1;
}
B952:
$l23 = 0;
$l22 = (namespace\__loadI64(0 + 1299352));
$l26 = $l22 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l26 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1)))) | ($l22 & -4294967296));
$l26 = 0;
F1244::run($l3, ($l3) ? ((($l24 === 0)) ? $l16 : 0) : $l16, $l24);
namespace\__storeI6432(0 + 1299352, $l22);
$l28 = $l27;
if (($l39)) { goto B399; }
goto B400;
B783:
namespace\f115(($l15 + 12936) & 0xFFFFFFFF);
B782:
namespace\__storeI64($l15 + 13352, (namespace\__loadI64($l15 + 12952)));
namespace\__storeI64($l15 + 13344, (namespace\__loadI64($l15 + 12944)));
namespace\__storeI64($l15 + 13336, (namespace\__loadI64($l15 + 12936)));
$l20 = (int)(($l54 === $l40));
$l54 = (namespace\__loadI32($l15 + 940));
if ((($l52 === 0))) { goto B992; }
if (($l31)) { goto B992; }
$l24 = (namespace\__loadI64($l15 + 12952));
$t239 = namespace\__loadI64($l15 + 12944);
if (((((($l24 < -6917529027641081856)) ? (((($l24 >> 56) & 255)) & 31) : $t239) !== 0))) { goto B991; }
B992:
$l57 = ((int)(($l52 === 2))) & ($l31 ^ 1);
goto B990;
B991:
F155::run(($l15 + 12856) & 0xFFFFFFFF, ($l15 + 12936) & 0xFFFFFFFF, 0);
$l56 = (F1071::run((namespace\__loadI32($l15 + 12856))));
if (($l56 & 1)) { goto B1007; }
$l57 = ((int)(($l52 === 2))) | $l56;
goto B990;
B1007:
$l56 = 1;
F1373::run(($l15 + 456) & 0xFFFFFFFF, ($l15 + 13336) & 0xFFFFFFFF, 1, $l44);
$l24 = (namespace\__loadI64($l15 + 456));
namespace\__storeI64($l15 + 12896, $l24);
$l16 = (namespace\__loadI64($l15 + 472));
namespace\__storeI64($l15 + 12912, $l16);
$l26 = (namespace\__loadI64($l15 + 464));
namespace\__storeI64($l15 + 12904, $l26);
namespace\__storeI64($l15 + 13096, $l24);
namespace\__storeI64($l15 + 13104, $l26);
namespace\__storeI64($l15 + 13112, $l16);
goto B989;
B990:
$l24 = (namespace\__loadI64($l15 + 13352));
namespace\__storeI64($l15 + 12912, $l24);
namespace\__storeI64($l15 + 12904, (namespace\__loadI64($l15 + 13344)));
namespace\__storeI64($l15 + 12896, (namespace\__loadI64($l15 + 13336)));
if ((($l24 > 0))) { goto B1039; }
if ((($l24 === -5764607523034234880))) { goto B1039; }
namespace\__storeI64($l15 + 13112, (namespace\__loadI64($l15 + 13352)));
namespace\__storeI64($l15 + 13104, (namespace\__loadI64($l15 + 13344)));
namespace\__storeI64($l15 + 13096, (namespace\__loadI64($l15 + 13336)));
$l56 = 0;
$l58 = $l38;
if (($l57 & 1)) { goto B989; }
goto B988;
B1039:
namespace\f115(($l15 + 12896) & 0xFFFFFFFF);
namespace\__storeI64($l15 + 13112, (namespace\__loadI64($l15 + 12912)));
namespace\__storeI64($l15 + 13104, (namespace\__loadI64($l15 + 12904)));
namespace\__storeI64($l15 + 13096, (namespace\__loadI64($l15 + 12896)));
$l56 = 0;
$l58 = $l38;
if (((($l57 & 1) === 0))) { goto B988; }
B989:
$l58 = 0.0;
if ((($l38 <= (0.0)))) { goto B988; }
$l58 = (\floor(((($l38 * (1.3333333333333333)) * (0.7)) + (0.5)))) * (0.75);
B988:
$l20 = ($l20) ? $l41 : $l54;
$l24 = (namespace\__loadI64($l15 + 13112));
$t262 = namespace\__loadI64($l15 + 13104);
if (((((($l24 < -6917529027641081856)) ? (((($l24 >> 56) & 255)) & 31) : $t262) === 0))) { goto B1074; }
F155::run(($l15 + 13712) & 0xFFFFFFFF, ($l15 + 13096) & 0xFFFFFFFF, 0);
$t264 = namespace\__loadI32($l23 + 1976);
$t265 = namespace\__loadI64($l53);
$t266 = namespace\__loadI3216U($l23 + 3036);
$t267 = namespace\__loadI328U($l23 + 3073);
$t268 = namespace\__loadI32($l15 + 13712);
$l20 = (F1286::run($l2, $l20, $t264, $t265, $t266, $t267, $t268));
B1074:
namespace\__storeI64($l15 + 13224, (namespace\__loadI64($l3)));
namespace\__storeI64($l15 + 13232, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l15 + 13240, (namespace\__loadI64($l3 + 16)));
$l54 = (namespace\__loadI328U($l15 + 748));
$l57 = (namespace\__loadI328U($l15 + 749));
$l59 = (namespace\__loadI328U($l15 + 752));
$l60 = (namespace\__loadI328U($l15 + 747));
$l61 = (namespace\__loadI328U($l15 + 12111));
if ((((namespace\__loadI328U($l15 + 750)) === 0))) { goto B1106; }
$l62 = 1;
goto B1105;
B1106:
$t280 = namespace\__loadI3216U($l23 + 3036);
$l62 = (F1375::run($l2, $l20, $t280));
B1105:
namespace\__storeI64($l36 + 16, (namespace\__loadI64($l15 + 13112)));
namespace\__storeI64($l36 + 8, (namespace\__loadI64($l15 + 13104)));
namespace\__storeI64($l36, (namespace\__loadI64($l15 + 13096)));
$l16 = (namespace\__loadI64($l15 + 11720));
if ((($l16 > 0))) { goto B1124; }
if ((($l16 !== -5764607523034234880))) { goto B1123; }
B1124:
namespace\f115($l36);
B1123:
$l62 = $l62 & 1;
namespace\__storeI328($l15 + 11696, 0);
$l63 = (namespace\__loadI328U($l15 + 616));
if ((($l63 > 7))) { goto B1137; }
if ((((1 << ($l63 & 31)) & 0xFFFFFFFF) & 180)) { goto B1136; }
B1137:
F1249::run(($l15 + 616) & 0xFFFFFFFF);
B1136:
namespace\__copy($__bloodpdfEngineM, ($l15 + 616) & 0xFFFFFFFF, ($l15 + 11696) & 0xFFFFFFFF, 72);
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l15 + 13240)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l15 + 13232)));
namespace\__storeI64($l3, (namespace\__loadI64($l15 + 13224)));
namespace\__storeI64($l25, (namespace\__loadI64($l19)));
namespace\__storeI64($l25 + 8, (namespace\__loadI64($l19 + 8)));
namespace\__storeI32($l25 + 16, (namespace\__loadI32($l19 + 16)));
namespace\__storeI3216($l30, (namespace\__loadI3216U($l32)));
namespace\__storeI328($l30 + 2, (namespace\__loadI328U($l32 + 2)));
namespace\__storeF64($l15 + 712, $l58);
namespace\__storeI32($l15 + 740, $l55);
namespace\__storeI32($l47, (namespace\__loadI32($l48)));
namespace\__storeI32($l47 + 3, (namespace\__loadI32($l48 + 3)));
namespace\__storeI328($l15 + 752, $l59);
namespace\__storeI328($l15 + 751, $l61);
namespace\__storeI328($l15 + 750, $l62);
namespace\__storeI328($l15 + 749, $l57);
namespace\__storeI328($l15 + 748, $l54);
namespace\__storeI328($l15 + 747, $l60);
namespace\__storeI32($l15 + 940, $l20);
if ((($l56 === 0))) { goto B1178; }
$l16 = (namespace\__loadI64($l15 + 13352));
$l26 = (namespace\__loadI64($l15 + 13344));
$l54 = (namespace\__loadI32($l15 + 13340));
$l55 = (namespace\__loadI32($l15 + 13336));
goto B1177;
B1178:
$l55 = 1098293;
$l54 = 0;
$l16 = 0;
if ((((namespace\__loadI64($l15 + 13352)) < 1))) { goto B1194; }
namespace\f64(($l15 + 13336) & 0xFFFFFFFF);
B1194:
$l26 = 0;
B1177:
if ((((namespace\__loadI64($l15 + 800)) < 1))) { goto B1202; }
namespace\f64($l46);
B1202:
namespace\__storeI64($l15 + 800, $l16);
namespace\__storeI64($l15 + 792, $l26);
namespace\__storeI32($l15 + 788, $l54);
namespace\__storeI32($l15 + 784, $l55);
$t310 = namespace\__loadF64($l23 + 2848);
$t311 = namespace\__loadI328U($l23 + 3126);
$t312 = namespace\__loadI328U($l23 + 3127);
$l58 = (F1250::run($l2, $l20, ($l15 + 13096) & 0xFFFFFFFF, $l58, $t310, $t311, $t312));
if ((($l24 < 1))) { goto B1217; }
namespace\f64(($l15 + 13096) & 0xFFFFFFFF);
B1217:
namespace\__storeF64($l15 + 808, $l58);
if (($l31)) { goto B1223; }
namespace\__storeF64($l15 + 816, (F110::run($l2, $l20, $l38)));
$t317 = F111::run($l2, $l20, $l38);
namespace\__storeF64($l15 + 824, -$t317);
$l38 = (F1240::run($l2, $l20, $l23));
namespace\__storeF64($l15 + 840, $l38);
namespace\__storeF64($l15 + 832, $l38);
B1223:
$t319 = namespace\__loadI32($l15 + 936);
if (((($l42 & ((int)(($t319 === 4294967295)))) !== 1))) { goto B1235; }
namespace\__storeI32($l15 + 936, $l12);
B1235:
if (((($l43 & 255) === 0))) { goto B780; }
if (((namespace\__loadI328U($l15 + 960)) & 1)) { goto B780; }
B781:
namespace\__storeI32($l15 + 928, $l12);
namespace\__storeI328($l15 + 960, 1);
B780:
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l21 = ($l21 + 352) & 0xFFFFFFFF;
F1242::run(($l15 + 13464) & 0xFFFFFFFF, ($l15 + 616) & 0xFFFFFFFF);
continue 1;
}
B709:
namespace\f48(1076064258, 9);
namespace\__trap();
B706:
namespace\f48(1076064258, 1);
namespace\__trap();
B400:
namespace\f73(($l15 + 432) & 0xFFFFFFFF, 0, 0, 0, 8, $l27, 0, 1016962267);
$l23 = (namespace\__loadI32($l15 + 432));
$l26 = (namespace\__loadI64($l15 + 448));
B399:
namespace\__store24($l15 + 11296, $l26, 0, $l23);
$t326 = namespace\__loadF64($l18 + 2864);
$t327 = namespace\__loadF64($l18 + 2992);
$l64 = $t326 + ($l6 * (namespace\__fdiv($t327, (100.0))));
$l65 = $l6;
if ((((namespace\__loadI328U($l18 + 3080)) !== 1))) { goto B1276; }
$l65 = $l6;
if ((($l64 != (0.0)))) { goto B1276; }
$l65 = $l6;
if (($l11 & 255)) { goto B1276; }
$l65 = $l6;
if ((((namespace\__loadI64($l13 + 8)) !== 0))) { goto B1276; }
$l65 = $l6;
if (((namespace\__loadI328U($l18 + 3086)))) { goto B1276; }
$l65 = $l6;
if (((namespace\__loadI328U($l18 + 3090)))) { goto B1276; }
$l65 = $l6;
$t338 = namespace\__loadI32($l15 + 11672);
$l24 = (namespace\__loadI64($l15 + 11680));
$l3 = (($l24 === 0)) ? 1299584 : $t338;
$l21 = (F1433::run($l3, $l24, $l6));
if ((((($l21 + 4294967289) & 0xFFFFFFFF) < 4294967291))) { goto B1276; }
$l38 = 0.0;
$l22 = 0;
$l65 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((((15 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B1276; }
if (((($l65 - $l38) < (0.125)))) { goto B1276; }
$l58 = ($l65 + $l38) * (0.5);
$l23 = (int)(((F1433::run($l3, $l24, $l58)) > $l21));
$l38 = ($l23) ? $l58 : $l38;
$l65 = ($l23) ? $l65 : $l58;
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
continue 1;
}
B1276:
$l50 = (namespace\__loadI328U($l18 + 3146));
$l49 = (namespace\__loadI328U($l18 + 3145));
$t347 = namespace\__loadI32($l18 + 1976);
$t348 = namespace\__loadI64((($l18 + 1984) & 0xFFFFFFFF));
$t349 = namespace\__loadI3216U($l18 + 3036);
$t350 = namespace\__loadI328U($l18 + 3073);
$l57 = (F1239::run($l2, $t347, $t348, $t349, $t350, 100.0));
$t352 = namespace\__loadF64($l18 + 2832);
$l66 = (F110::run($l2, $l57, $t352));
$t354 = namespace\__loadF64($l18 + 2832);
$l67 = (F111::run($l2, $l57, $t354));
$l68 = 1.0;
$l69 = (F1240::run($l2, $l57, $l18));
if ((($l69 < (1.0)))) { goto B1342; }
$l68 = 1.0;
if ((($l69 != $l69))) { goto B1342; }
$l68 = $l69;
if ((($l69 != (1.0)))) { goto B1342; }
$l68 = 1.0;
B1342:
$l70 = -$l67;
namespace\__storeI64($l15 + 11272, 0);
namespace\__storeI64($l15 + 11280, 0);
namespace\__storeI64($l15 + 11288, 0);
namespace\__storeI64($l15 + 11248, 0);
namespace\__storeI64($l15 + 11256, 0);
namespace\__storeI64($l15 + 11264, 0);
$l11 = (namespace\__loadI328U($l18 + 3129));
$l71 = (namespace\__loadI328U($l18 + 3127));
$l72 = (namespace\__loadF64($l18 + 2856));
$l73 = (namespace\__loadF64($l18 + 2832));
$l46 = (namespace\__loadI328U($l18 + 3128));
$l63 = (namespace\__loadI328U($l18 + 3063));
$l44 = (namespace\__loadI328U($l18 + 3062));
$l53 = (namespace\__loadI328U($l18 + 3121));
$l60 = (namespace\__loadI328U($l18 + 3130));
$l51 = (namespace\__loadI328U($l18 + 3090));
$l55 = (namespace\__loadI328U($l18 + 3086));
$l62 = (namespace\__loadI328U($l18 + 3076));
$l61 = (namespace\__loadI328U($l18 + 3122));
namespace\__zero24($l15 + 11224);
namespace\__storeI64($l15 + 11200, 0);
namespace\__storeI64($l15 + 11208, 0);
namespace\__storeI64($l15 + 11216, 0);
$l39 = ((int)(($l62 === 3))) | ((int)(($l61 === 6)));
$l74 = ($l60 + 4294967293) & 0xFFFFFFFF;
$l52 = (int)((($l74 & 255) < 2));
$l75 = ((($l15 + 7848) & 0xFFFFFFFF) + 360) & 0xFFFFFFFF;
$l76 = ((($l15 + 7848) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l77 = ((($l15 + 9264) & 0xFFFFFFFF) + 360) & 0xFFFFFFFF;
$l78 = ((($l15 + 9264) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l79 = \unpack('q', \pack('e', $l68))[1];
$l59 = ($l15 + 10424) & 0xFFFFFFFF;
$l80 = \unpack('q', \pack('e', $l65))[1];
$l19 = ((($l15 + 10944) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF;
$l56 = ($l51 | $l55) & 255;
$l81 = 0;
$l43 = 0;
$l82 = 0;
$l34 = 0;
$l83 = $l68;
$l84 = $l5;
$l85 = 0;
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l47 = (int)(($l85 === 0));
$l86 = ($l47) ? $l28 : 0;
$l48 = (($l34 > 8)) ? $l34 : 8;
$l54 = namespace\__mul32((($l81 & 0xFFFFFFFF)), 352);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = $l43 & 255;
if (($l21)) { goto B1433; }
if ((!(($l35 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B1432; }
B1433:
if (($l21)) { goto B1440; }
if (($l34)) { goto B1440; }
$l22 = ((($l27 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? $l35 : $l27;
$l23 = ((namespace\__loadI32($l15 + 11672)) + (namespace\__mul32((($l35 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
$l24 = (namespace\__loadI64($l15 + 11680));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 !== $l35))) { goto B1452; }
$l35 = $l22;
goto B1440;
B1452:
if ((!(($l35 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B1459; }
$t382 = ((namespace\__loadI328U($l23)) + 4294967295) & 0xFFFFFFFF;
if ($t382 === 0) { goto B1462; } elseif ($t382 === 1) { goto B1440; } elseif ($t382 === 2) { goto B1440; } elseif ($t382 === 3) { goto B1440; } elseif ($t382 === 4) { goto B1458; } else { goto B1440; }
B1462:
if (((namespace\__loadI328U((($l23 + 32) & 0xFFFFFFFF))))) { goto B1458; }
goto B1440;
B1459:
namespace\f48(508481133, 257);
namespace\__trap();
B1458:
$l23 = ($l23 + 352) & 0xFFFFFFFF;
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
continue 1;
}
B1440:
if (($l21)) { goto B1480; }
if ((!(($l35 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B1432; }
B1480:
namespace\__storeI64($l15 + 11192, (namespace\__loadI64($l15 + 11216)));
namespace\__storeI64($l15 + 11184, (namespace\__loadI64($l15 + 11208)));
namespace\__storeI64($l15 + 11176, (namespace\__loadI64($l15 + 11200)));
F1434::run(($l15 + 11176) & 0xFFFFFFFF);
namespace\__storeI64($l15 + 11152, (namespace\__loadI64($l15 + 11200)));
namespace\__storeI64($l15 + 11160, (namespace\__loadI64($l15 + 11208)));
namespace\__storeI64($l15 + 11168, (namespace\__loadI64($l15 + 11216)));
$l29 = (namespace\__loadI64($l15 + 11304));
F1434::run(($l15 + 11152) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l15 + 11280));
if (((((int)(($l22 === 0))) === 0))) { goto B1503; }
$l23 = 0;
goto B1502;
B1503:
$l23 = (namespace\__loadI328U((((((namespace\__loadI32($l15 + 11272)) + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF) + 4294967256) & 0xFFFFFFFF))) & $l50;
B1502:
$t398 = namespace\__loadI32($l13);
$l16 = (namespace\__loadI64($l13 + 8));
$l3 = (($l16 === 0)) ? 1299584 : $t398;
F1003::run(($l15 + 416) & 0xFFFFFFFF, $l3, $l16, $l4, $l6, $l84, $l83 + $l84);
$l87 = ((($l47 | $l23) ^ $l49) & 1) ? $l64 : (0.0);
$t400 = namespace\__loadF64($l15 + 424);
$l88 = (namespace\__loadF64($l15 + 416));
$l89 = $t400 - $l88;
if (((((int)(($l89 < $l6))) === 0))) { goto B1427; }
if ((($l21 === 1))) { goto B1430; }
$l22 = (\is_int($v64 = $l27 - $l35) ? $v64 : namespace\__sub64($l27, $l35));
$l22 = ((($l27 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN))) ? 0 : $l22;
$t404 = namespace\__loadI32($l15 + 11672);
$l24 = (\is_int($v64 = $l86 + $l35) ? $v64 : namespace\__add64($l86, $l35));
$l23 = ($t404 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
$l38 = 0.0;
$l26 = (namespace\__loadI64($l15 + 11680));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === 0))) { goto B1428; }
if ((!(($l24 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B1431; }
$t409 = (namespace\__loadI328U($l23));
if ($t409 === 0) { goto B1546; } elseif ($t409 === 1) { goto B1545; } elseif ($t409 === 2) { goto B1545; } elseif ($t409 === 3) { goto B1545; } elseif ($t409 === 4) { goto B1545; } elseif ($t409 === 5) { goto B1543; } elseif ($t409 === 6) { goto B1544; } elseif ($t409 === 7) { goto B1543; } elseif ($t409 === 8) { goto B1545; } elseif ($t409 === 9) { goto B1428; } else { goto B1545; }
B1546:
$t410 = namespace\__loadF64($l23 + 192);
$l38 = $l38 + $t410;
goto B1429;
B1545:
$t411 = namespace\__loadF64($l23 + 192);
$l38 = $l38 + $t411;
goto B1428;
B1544:
$l21 = (F1435::run((namespace\__loadI32((($l23 + 8) & 0xFFFFFFFF)))));
$l20 = (namespace\__loadI328U($l21 + 237));
$t415 = namespace\__loadF64((($l21 + (($l20) ? 120 : 104)) & 0xFFFFFFFF));
$t416 = namespace\__loadF64((($l21 + (($l20) ? 112 : 96)) & 0xFFFFFFFF));
$l38 = $l38 + ($t415 + $t416);
B1543:
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l23 = ($l23 + 352) & 0xFFFFFFFF;
continue 1;
}
B1432:
$t417 = namespace\__loadI32($l15 + 11200);
$t418 = namespace\__loadI64($l15 + 11208);
$t419 = namespace\__loadI64($l15 + 11216);
F1436::run($t417, $t418, $t419);
$l90 = (namespace\__loadI64($l15 + 11280));
if ((($l90 !== 0))) { goto B1578; }
$t422 = namespace\__loadI32($l15 + 11224);
$t423 = namespace\__loadI64($l15 + 11232);
$t424 = namespace\__loadI64($l15 + 11240);
F1437::run($t422, $t423, $t424);
$t425 = namespace\__loadI32($l15 + 11248);
$t426 = namespace\__loadI64($l15 + 11256);
$t427 = namespace\__loadI64($l15 + 11264);
F1437::run($t425, $t426, $t427);
if ((((namespace\__loadI64($l15 + 11288)) === 0))) { goto B1591; }
namespace\f80((namespace\__loadI6432U($l15 + 11272)));
B1591:
if ((((namespace\__loadI64($l15 + 11312)) === 0))) { goto B1598; }
namespace\f80((namespace\__loadI6432U($l15 + 11296)));
B1598:
$t434 = namespace\__loadI32($l15 + 11672);
$t435 = namespace\__loadI64($l15 + 11680);
$t436 = namespace\__loadI64($l15 + 11688);
F1244::run($t434, $t435, $t436);
namespace\__zero24($l0 + 8);
namespace\__storeI64($l0, 0);
goto B138;
B1578:
$l43 = 0;
$l82 = $l90;
$l23 = (namespace\__loadI32($l1 + 4944));
if (((($l23 >= 0x80000000 ? $l23 - 0x100000000 : $l23) < namespace\__s32(0)))) { goto B1617; }
$l22 = $l23;
$l43 = (int)((($l22 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN)));
namespace\__storeI32($l1 + 4944, ($l43) ? 0 : (($l23 - (($l90 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l82 = ((($l90 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN))) ? $l90 : $l22;
if ((($l82 !== 0))) { goto B1617; }
$t440 = namespace\__loadI32($l15 + 11224);
$t441 = namespace\__loadI64($l15 + 11232);
$t442 = namespace\__loadI64($l15 + 11240);
F1437::run($t440, $t441, $t442);
$t443 = namespace\__loadI32($l15 + 11248);
$t444 = namespace\__loadI64($l15 + 11256);
$t445 = namespace\__loadI64($l15 + 11264);
F1437::run($t443, $t444, $t445);
if ((((namespace\__loadI64($l15 + 11288)) === 0))) { goto B1636; }
namespace\f80((namespace\__loadI6432U($l15 + 11272)));
B1636:
if ((((namespace\__loadI64($l15 + 11312)) === 0))) { goto B1643; }
namespace\f80((namespace\__loadI6432U($l15 + 11296)));
B1643:
$t452 = namespace\__loadI32($l15 + 11672);
$t453 = namespace\__loadI64($l15 + 11680);
$t454 = namespace\__loadI64($l15 + 11688);
F1244::run($t452, $t453, $t454);
namespace\__zero24($l0 + 8);
namespace\__storeI64($l0, 0);
goto B138;
B1617:
namespace\f73(($l15 + 312) & 0xFFFFFFFF, 0, 0, 0, 112, $l82, 0, 1016962267);
namespace\__storeI64($l15 + 7664, 0);
namespace\__storeI32($l15 + 7660, 0);
namespace\__storeI64($l15 + 7672, (namespace\__loadI64($l15 + 328)));
namespace\__storeI6432($l15 + 7656, (namespace\__loadI64($l15 + 312)));
if (((($l60 & 255) === 5))) { goto B1671; }
if (($l11 & 1)) { goto B1670; }
B1671:
$l33 = (int)((($l46 & 255) !== 0));
goto B1669;
B1670:
$l22 = 0;
namespace\__zero24($l15 + 7632);
$l21 = (namespace\__loadI32($l15 + 11672));
$l26 = (namespace\__loadI64($l15 + 11680));
$l23 = (namespace\__loadI32($l15 + 11296));
$l24 = (namespace\__loadI64($l15 + 11304));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === $l22))) { goto B1692; }
if ((!(($l22 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B1667; }
$l16 = (namespace\__loadI64($l23));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B1668; }
$l3 = ($l21 + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l3)))) { goto B1703; }
F1438::run(($l15 + 7632) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
B1703:
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l23 = ($l23 + 8) & 0xFFFFFFFF;
continue 1;
}
B1692:
$l23 = (namespace\__loadI32($l15 + 7632));
$l22 = (namespace\__loadI64($l15 + 7640));
$l33 = (F1235::run((($l22 === 0)) ? 1299584 : $l23, $l22));
if ((((namespace\__loadI64($l15 + 7648)) === 0))) { goto B1669; }
namespace\f80($l23);
B1669:
$l3 = $l44 | $l63;
$t474 = namespace\__loadI64($l2 + 32);
F135::run(($l15 + 296) & 0xFFFFFFFF, ((int)(($l57 > 13))) & ((int)(namespace\__ltu64(((($l57 + 4294967282) & 0xFFFFFFFF)), $t474))), $l69, $l66, $l70);
$l23 = $l33 & 1;
$l91 = (namespace\__loadF64($l15 + 304)) - $l67;
$t476 = namespace\__loadF64($l15 + 296);
$l92 = $l66 + $t476;
if ((($l43 === 0))) { goto B1734; }
$l22 = (namespace\__loadI64($l1 + 4608));
$t479 = namespace\__loadI64($l1 + 4600);
if (((((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $t479) === 0))) { goto B1734; }
$t481 = namespace\__loadI32($l15 + 11672);
$l22 = (namespace\__loadI64($l15 + 11680));
$t483 = namespace\__loadI32($l15 + 11296);
$l24 = (namespace\__loadI64($l15 + 11304));
$t485 = namespace\__loadI32($l15 + 11272);
F1439::run($l1, $l2, (($l22 === 0)) ? 1299584 : $t481, $l22, (($l24 === 0)) ? 1299584 : $t483, $l24, ($t485 + (namespace\__mul32((($l82 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF, (\is_int($v64 = $l90 - $l82) ? $v64 : namespace\__sub64($l90, $l82)), $l4, $l6, $l92, $l91, $l69, $l39, $l62, $l61, $l33);
B1734:
$l21 = $l53 & 255;
$l3 = $l3 & 255;
$l38 = namespace\__fdiv($l73, (3.0));
if (($l23)) { goto B1755; }
$l54 = ((namespace\f266($l82, 1, 1016962267)) & 0xFFFFFFFF);
goto B1754;
B1755:
$l54 = ((F265::run($l82, 1, 1016962267)) & 0xFFFFFFFF);
$l20 = ($l82 & 0xFFFFFFFF);
if ((($l20 === 0))) { goto B1754; }
namespace\__fill($__bloodpdfEngineM, $l54, $l23, $l20);
B1754:
$l23 = (int)(($l21 !== 0));
$l3 = (int)(($l3 !== 0));
$l58 = $l73 * (0.2);
$l38 = $l38 + (0.75);
namespace\__zero24($l15 + 7608);
$l30 = 0;
$l55 = 1299584;
$l93 = (namespace\__loadI64($l15 + 11304));
$l94 = (int)(($l93 === 0));
if (($l94)) { goto B1778; }
$l55 = ((F265::run($l93, 8, 1016962267)) & 0xFFFFFFFF);
$l21 = ((($l93 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
if ((($l21 === 0))) { goto B1786; }
namespace\__fill($__bloodpdfEngineM, $l55, 255, $l21);
B1786:
$l30 = $l55;
B1778:
$l11 = $l23 & $l3;
$l95 = $l58 + (0.75);
$l96 = -$l38;
$l97 = (\is_int($v64 = $l82 + -1) ? $v64 : namespace\__add64($l82, -1));
$l25 = (namespace\__loadI32($l15 + 11272));
$l36 = ($l25 + 16) & 0xFFFFFFFF;
$l21 = (namespace\__loadI32($l15 + 11672));
$l29 = (namespace\__loadI64($l15 + 11680));
$l13 = (namespace\__loadI32($l15 + 11296));
$l35 = (namespace\__loadI64($l15 + 11304));
$l19 = (int)((($l60 & 255) !== 5));
$l12 = (int)((((($l60 + 4294967293) & 0xFFFFFFFF) & 255) > 1));
$l98 = 0;
$l46 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l99 = $l98;
if ((!(($l99 ^ \PHP_INT_MIN) < ($l82 ^ \PHP_INT_MIN)))) { goto B1821; }
$l31 = ($l99 & 0xFFFFFFFF);
$l23 = ($l36 + ((($l31 * 56) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l98 = $l99;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l97 !== $l98))) { goto B1833; }
$l37 = $l97;
$l98 = $l82;
goto B1830;
B1833:
$l98 = (\is_int($v64 = $l98 + 1) ? $v64 : namespace\__add64($l98, 1));
$l3 = (namespace\__loadI328U($l23));
$l23 = ($l23 + 56) & 0xFFFFFFFF;
if ((($l3 !== 1))) { continue 1; }
break;
}
$l37 = (\is_int($v64 = $l98 + -1) ? $v64 : namespace\__add64($l98, -1));
B1830:
namespace\__zero24($l15 + 7584);
$l27 = ((($l90 ^ \PHP_INT_MIN) < ($l99 ^ \PHP_INT_MIN))) ? $l99 : $l90;
$l22 = $l99;
$l20 = $l52;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l37 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B1856; }
if ((($l22 === $l27))) { goto B1813; }
$l86 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l23 = ($l25 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$l22 = (namespace\__loadI64($l23));
$l24 = (namespace\__loadI64($l23 + 8));
$l16 = ((($l24 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN))) ? $l22 : $l24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l26 = ((($l35 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN))) ? $l22 : $l35;
$l23 = ($l13 + (((($l22 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 !== $l22))) { goto B1876; }
$l22 = $l86;
continue 3;
B1876:
if ((($l26 === $l22))) { goto B1814; }
$l24 = (namespace\__loadI64($l23));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B1815; }
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l23 = ($l23 + 8) & 0xFFFFFFFF;
$l3 = ($l21 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l3)))) { continue 1; }
break;
}
$l23 = ($l3 + 8) & 0xFFFFFFFF;
$l3 = $l20 & 1;
$l20 = 1;
if (($l3)) { goto B1899; }
$l20 = 1;
if (((F1440::run($l23)) & 1)) { goto B1899; }
$l20 = (F1441::run($l23));
B1899:
if (($l19)) { continue 1; }
F1438::run(($l15 + 7584) & 0xFFFFFFFF, $l23);
continue 1;
}
break;
}
B1856:
if (($l19)) { goto B1919; }
$l23 = (namespace\__loadI32($l15 + 7584));
$l22 = (namespace\__loadI64($l15 + 7592));
$l32 = (F1235::run((($l22 === 0)) ? 1299584 : $l23, $l22));
if (((((int)(((namespace\__loadI64($l15 + 7600)) === 0))) === 0))) { goto B1918; }
goto B1917;
B1919:
$l32 = $l33;
if ((((namespace\__loadI64($l15 + 7600)) === 0))) { goto B1917; }
$l23 = (namespace\__loadI32($l15 + 7584));
$l32 = $l33;
B1918:
namespace\f80($l23);
B1917:
$l23 = ($l54 + $l31) & 0xFFFFFFFF;
$l3 = $l32 & 1;
$l22 = $l99;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l37 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B1946; }
if ((($l82 === $l22))) { goto B1816; }
namespace\__storeI328($l23, $l3);
$l23 = ($l23 + 1) & 0xFFFFFFFF;
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
continue 1;
}
B1946:
if ((((($l32 | $l20) & 1) === 0))) { continue 1; }
namespace\__zero24($l15 + 7560);
$l86 = (namespace\__loadI64($l15 + 7616));
if (($l12)) { goto B1966; }
namespace\f128(($l15 + 7560) & 0xFFFFFFFF, ($l3) ? 8238 : 8237);
B1966:
$l22 = $l99;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l37 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B1972; }
if ((!(($l99 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B1977; }
namespace\f128(($l15 + 7560) & 0xFFFFFFFF, 32);
B1977:
if ((($l22 === $l27))) { goto B1817; }
$l100 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l23 = ($l25 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$l22 = (namespace\__loadI64($l23));
$l26 = ((($l93 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN))) ? $l22 : $l93;
$l24 = (namespace\__loadI64($l23 + 8));
$l16 = ((($l24 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN))) ? $l22 : $l24;
$l23 = ((($l22 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 !== $l22))) { goto B1995; }
$l22 = $l100;
continue 2;
B1995:
if ((($l26 === $l22))) { goto B1818; }
$t539 = namespace\__loadI64($l15 + 7568);
namespace\__storeI64((($l30 + $l23) & 0xFFFFFFFF), (\is_int($v64 = $t539 + $l86) ? $v64 : namespace\__add64($t539, $l86)));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B1819; }
$l24 = (namespace\__loadI64((($l13 + $l23) & 0xFFFFFFFF)));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B1820; }
$l3 = ($l21 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
$t544 = (namespace\__loadI328U($l3));
if ($t544 === 0) { goto B2014; } elseif ($t544 === 1) { goto B2014; } elseif ($t544 === 2) { goto B2012; } elseif ($t544 === 3) { goto B2013; } elseif ($t544 === 4) { goto B2011; } elseif ($t544 === 5) { goto B2011; } elseif ($t544 === 6) { goto B2011; } elseif ($t544 === 7) { goto B2011; } elseif ($t544 === 8) { goto B2013; } else { goto B2011; }
B2014:
F1438::run(($l15 + 7560) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
goto B2011;
B2013:
namespace\f128(($l15 + 7560) & 0xFFFFFFFF, 65532);
goto B2011;
B2012:
namespace\f128(($l15 + 7560) & 0xFFFFFFFF, 9);
B2011:
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l23 = ($l23 + 8) & 0xFFFFFFFF;
continue 1;
}
break;
}
B1972:
if (($l12)) { goto B2035; }
namespace\f128(($l15 + 7560) & 0xFFFFFFFF, 8236);
B2035:
$l23 = (namespace\__loadI32($l15 + 7560));
$l22 = (namespace\__loadI64($l15 + 7568));
F1057::run(($l15 + 7536) & 0xFFFFFFFF, (($l22 === 0)) ? 1299584 : $l23, $l22, $l32);
if ((((namespace\__loadI64($l15 + 7576)) === 0))) { goto B2045; }
namespace\f80($l23);
B2045:
$l22 = (namespace\__loadI64($l15 + 7544));
$l20 = (namespace\__loadI32($l15 + 7536));
$l23 = $l20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === 0))) { goto B2056; }
$l3 = (namespace\__loadI328U($l23));
namespace\__storeI328((namespace\f69(($l15 + 7608) & 0xFFFFFFFF, 1, 1016962267)), $l3);
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l23 = ($l23 + 1) & 0xFFFFFFFF;
continue 1;
}
B2056:
$l46 = 0;
if ((((namespace\__loadI64($l15 + 7552)) === 0))) { continue 1; }
namespace\f80($l20);
continue 1;
}
B1821:
$l101 = (int)(($l61 === 6));
$l56 = ($l1 + 4352) & 0xFFFFFFFF;
$l40 = ($l1 + 2776) & 0xFFFFFFFF;
$l102 = ($l15 + 7020) & 0xFFFFFFFF;
$l18 = ((($l15 + 11696) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF;
$l34 = ($l15 + 12638) & 0xFFFFFFFF;
$l41 = ($l15 + 912) & 0xFFFFFFFF;
$l103 = ((($l15 + 616) & 0xFFFFFFFF) + 144) & 0xFFFFFFFF;
$l104 = ($l15 + 730) & 0xFFFFFFFF;
$l76 = ((($l15 + 616) & 0xFFFFFFFF) + 64) & 0xFFFFFFFF;
$l105 = ((($l15 + 616) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l78 = (($l15 + 13616) & 0xFFFFFFFF) | 4;
$l77 = (($l15 + 13640) & 0xFFFFFFFF) | 4;
$l53 = ((($l15 + 12936) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l59 = ((($l15 + 12896) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l47 = ((($l15 + 616) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF;
$l106 = ((($l15 + 616) & 0xFFFFFFFF) + 168) & 0xFFFFFFFF;
$l107 = ((($l15 + 12048) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l108 = ((($l15 + 12776) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l109 = (($l15 + 12776) & 0xFFFFFFFF) | 4;
$l48 = ($l15 + 11748) & 0xFFFFFFFF;
$l52 = (($l15 + 12936) & 0xFFFFFFFF) | 4;
$l63 = (($l15 + 13224) & 0xFFFFFFFF) | 4;
$l110 = ((($l15 + 13464) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l111 = ((($l15 + 13464) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l112 = \unpack('q', \pack('e', $l69))[1];
$l80 = 0;
$l38 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l80 === $l82))) { goto B2122; }
$t558 = namespace\__loadI32($l15 + 11272);
$l3 = ($l80 & 0xFFFFFFFF);
$l23 = ($t558 + ((($l3 * 56) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l21 = (int)(($l80 === 0));
if ((($l21 === 0))) { goto B2121; }
$l13 = 0;
goto B2120;
B2122:
if (($l94)) { goto B2134; }
namespace\f80($l30);
B2134:
if ((((namespace\__loadI64($l15 + 7624)) === 0))) { goto B2139; }
namespace\f80((namespace\__loadI6432U($l15 + 7608)));
B2139:
namespace\f80($l54);
$t564 = namespace\__loadI32($l15 + 11224);
$t565 = namespace\__loadI64($l15 + 11232);
$t566 = namespace\__loadI64($l15 + 11240);
F1437::run($t564, $t565, $t566);
$t567 = namespace\__loadI32($l15 + 11248);
$t568 = namespace\__loadI64($l15 + 11256);
$t569 = namespace\__loadI64($l15 + 11264);
F1437::run($t567, $t568, $t569);
if ((((namespace\__loadI64($l15 + 11288)) === 0))) { goto B2155; }
namespace\f80((namespace\__loadI6432U($l15 + 11272)));
B2155:
if ((((namespace\__loadI64($l15 + 11312)) === 0))) { goto B2162; }
namespace\f80((namespace\__loadI6432U($l15 + 11296)));
B2162:
$t576 = namespace\__loadI32($l15 + 11672);
$t577 = namespace\__loadI64($l15 + 11680);
$t578 = namespace\__loadI64($l15 + 11688);
F1244::run($t576, $t577, $t578);
if ((((namespace\__loadI64($l1 + 4528)) === 0))) { goto B2173; }
$l23 = (namespace\__loadI32($l1 + 4952));
$l3 = ($l23 + 19) & 0xFFFFFFFF;
if ((($l3 < $l23))) { goto B2119; }
namespace\__storeI32($l1 + 4952, $l3);
F1158::run($l1, $l2, ($l15 + 7656) & 0xFFFFFFFF);
$l23 = (namespace\__loadI32($l1 + 4952));
$l3 = ($l23 + 4294967277) & 0xFFFFFFFF;
if ((($l3 > $l23))) { goto B2118; }
namespace\__storeI32($l1 + 4952, $l3);
B2173:
$l24 = (namespace\__loadI64($l15 + 7664));
if (((($l24 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B2114; }
$l3 = (namespace\__loadI32($l15 + 7656));
namespace\__zero24($l15 + 616);
namespace\__storeI64($l15 + 12400, 0);
namespace\__storeI64($l15 + 12408, 0);
namespace\__storeI64($l15 + 12416, 0);
$t588 = namespace\__loadI32($l1 + 4352);
$l16 = (namespace\__loadI64($l1 + 4360));
$l21 = (($l16 === 0)) ? 1299584 : $t588;
$l22 = $l24;
$l23 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === 0))) { goto B2115; }
F1442::run($l23, $l21, $l16, ($l15 + 616) & 0xFFFFFFFF, ($l15 + 12400) & 0xFFFFFFFF);
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l23 = ($l23 + 112) & 0xFFFFFFFF;
continue 1;
}
B2121:
$l13 = (namespace\__loadI328U((($l23 + 4294967256) & 0xFFFFFFFF))) & $l50;
B2120:
$t592 = namespace\__loadI64($l15 + 11256);
if ((!(($l80 ^ \PHP_INT_MIN) < ($t592 ^ \PHP_INT_MIN)))) { goto B2116; }
$t594 = namespace\__loadI64($l15 + 11232);
if ((!(($l80 ^ \PHP_INT_MIN) < ($t594 ^ \PHP_INT_MIN)))) { goto B2117; }
$l58 = (namespace\__loadF64($l23 + 40));
$l113 = (($l58 > $l38)) ? $l58 : $l38;
$l80 = (\is_int($v64 = $l80 + 1) ? $v64 : namespace\__add64($l80, 1));
$l20 = (int)(($l80 === $l82));
$t597 = namespace\__loadI328U($l23 + 16);
$l25 = $l20 | $t597;
$l44 = $l43 & $l20;
$l20 = (namespace\__loadI328U((($l54 + $l3) & 0xFFFFFFFF)));
$l58 = (namespace\__loadF64($l23 + 48));
$l67 = (namespace\__loadF64($l23 + 32));
$l114 = (namespace\__loadF64($l23 + 24));
$l115 = (namespace\__loadI64($l23 + 8));
$l99 = (namespace\__loadI64($l23));
$l89 = ((($l21 | $l13) ^ $l49) & 1) ? $l64 : (0.0);
$t604 = namespace\__loadI32($l15 + 11248);
$l3 = (($l3 * 24) & 0xFFFFFFFF);
$l23 = ($t604 + $l3) & 0xFFFFFFFF;
$t605 = namespace\__loadI32($l23);
$l22 = (namespace\__loadI64((($l23 + 8) & 0xFFFFFFFF)));
$l23 = (($l22 === 0)) ? 1299584 : $t605;
$l13 = ($l23 + 236) & 0xFFFFFFFF;
$l3 = ((namespace\__loadI32($l15 + 11224)) + $l3) & 0xFFFFFFFF;
$l19 = (namespace\__loadI32($l3));
$l16 = (namespace\__loadI64((($l3 + 8) & 0xFFFFFFFF)));
$l38 = 0.0;
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = ($l13 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 240))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = $l21;
if ((($l22 !== $l24))) { goto B2272; }
$l13 = (((($l16 === 0)) ? 1299584 : $l19) + 236) & 0xFFFFFFFF;
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = ($l13 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 240))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = $l21;
if ((($l16 === $l24))) { goto B2268; }
$l21 = ($l3 + 240) & 0xFFFFFFFF;
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
if ((((namespace\__loadI328U($l3)) !== 1))) { continue 1; }
break;
}
$l3 = ($l3 + 4294967060) & 0xFFFFFFFF;
$l21 = (namespace\__loadI328U($l3 + 237));
$t615 = namespace\__loadF64((($l3 + (($l21) ? 104 : 112)) & 0xFFFFFFFF));
$t616 = namespace\__loadF64((($l3 + (($l21) ? 96 : 120)) & 0xFFFFFFFF));
$l38 = $l38 + ($t615 + $t616);
continue 1;
}
B2272:
$l21 = ($l3 + 240) & 0xFFFFFFFF;
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
if ((((namespace\__loadI328U($l3)) !== 1))) { continue 1; }
break;
}
$l3 = ($l3 + 4294967060) & 0xFFFFFFFF;
$l21 = (namespace\__loadI328U($l3 + 237));
$t620 = namespace\__loadF64((($l3 + (($l21) ? 120 : 104)) & 0xFFFFFFFF));
$t621 = namespace\__loadF64((($l3 + (($l21) ? 112 : 96)) & 0xFFFFFFFF));
$l38 = $l38 + ($t620 + $t621);
continue 1;
B2268:
break;
}
$t622 = namespace\__loadI32($l15 + 11296);
$l24 = (namespace\__loadI64($l15 + 11304));
$l3 = (($l24 === 0)) ? 1299584 : $t622;
$t624 = namespace\__loadI32($l15 + 11672);
$l16 = (namespace\__loadI64($l15 + 11680));
$l21 = (($l16 === 0)) ? 1299584 : $t624;
$l84 = $l69;
if ((($l69 > $l58))) { goto B2327; }
$l84 = $l69;
if ((($l58 != $l58))) { goto B2327; }
if ((($l69 == $l58))) { goto B2333; }
$l84 = $l58;
goto B2327;
B2333:
$l84 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l58))[1]) & $l112)))[1];
B2327:
F1443::run(($l15 + 616) & 0xFFFFFFFF, $l2, $l21, $l16, $l3, $l24, $l99, $l115, $l38, $l92, $l91, $l84, $l39);
$l116 = (namespace\__loadF64($l15 + 640));
$l58 = (namespace\__loadF64($l15 + 624));
$t631 = namespace\__loadF64($l15 + 632);
$l38 = $l58 + $t631;
if ((($l116 > $l38))) { goto B2342; }
if ((($l38 != $l38))) { goto B2342; }
if ((($l116 == $l38))) { goto B2353; }
$l116 = $l38;
goto B2342;
B2353:
$l116 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l38))[1]) & (\unpack('q', \pack('e', $l116))[1]))))[1];
B2342:
$l79 = (namespace\__loadI64($l15 + 664));
$l27 = (namespace\__loadI64($l15 + 656));
$l98 = (namespace\__loadI64($l15 + 648));
$l117 = (namespace\__loadF64($l15 + 616));
$l36 = (namespace\__loadI328U($l15 + 672));
$l75 = (F1165::run($l62, $l61, $l44 ^ $l25, $l20));
$l118 = $l67 - $l89;
if (((((int)(($l118 >= (0.0)))) === 0))) { goto B2374; }
if ((($l118 != (0.0)))) { goto B2373; }
B2374:
$l118 = 0.0;
B2373:
$l3 = (int)((($l75 & 255) !== 3));
$l21 = $l44 | $l3;
if (($l21)) { goto B2385; }
$l31 = $l101;
if ((((($l25 ^ 1) & 1) === 0))) { goto B2384; }
B2385:
$l31 = $l21 ^ 1;
if (($l3)) { goto B2383; }
B2384:
$l75 = ($l20 << (1 & 31)) & 0xFFFFFFFF;
B2383:
$l32 = ((int)((($l74 & 255) < 2))) | $l20;
if ((($l46 | $l32) & 1)) { goto B2113; }
$l37 = ((($l93 ^ \PHP_INT_MIN) < ($l99 ^ \PHP_INT_MIN))) ? $l99 : $l93;
$l26 = ((($l115 ^ \PHP_INT_MIN) < ($l99 ^ \PHP_INT_MIN))) ? $l99 : $l115;
$l3 = ((($l99 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l25 = (namespace\__loadI32($l15 + 11672));
$l35 = (namespace\__loadI64($l15 + 11680));
$l13 = (namespace\__loadI32($l15 + 11296));
$l29 = (namespace\__loadI64($l15 + 11304));
$l19 = (namespace\__loadI32($l15 + 7608));
$l86 = (namespace\__loadI64($l15 + 7616));
$l24 = $l99;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l26 !== $l24))) { goto B2421; }
$l32 = 0;
goto B2113;
B2421:
if ((!(($l24 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B2430; }
$l16 = (namespace\__loadI64((($l13 + $l3) & 0xFFFFFFFF)));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B2429; }
$l21 = ($l25 + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l21)))) { goto B2437; }
$l32 = 1;
$l21 = ($l21 + 8) & 0xFFFFFFFF;
if (((F1440::run($l21)) & 1)) { goto B2113; }
$l32 = 1;
if (((F1441::run($l21)) & 1)) { goto B2113; }
B2437:
if ((($l37 === $l24))) { goto B2428; }
$l16 = (namespace\__loadI64((($l30 + $l3) & 0xFFFFFFFF)));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l86 ^ \PHP_INT_MIN)))) { goto B2427; }
if ((((namespace\__loadI328U((($l19 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 0))) { goto B2427; }
$l32 = 1;
goto B2113;
B2430:
namespace\f48(508481133, 2976);
namespace\__trap();
B2429:
namespace\f48(508481133, 2973);
namespace\__trap();
B2428:
namespace\f48(508481133, 2992);
namespace\__trap();
B2427:
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
B2119:
namespace\f45(508481133, 3843);
namespace\__trap();
B2118:
namespace\f45(508481133, 3854);
namespace\__trap();
B2117:
namespace\f48(508481133, 2776);
namespace\__trap();
B2116:
namespace\f48(508481133, 2771);
namespace\__trap();
B2115:
$l22 = (namespace\__loadI64($l15 + 624));
if ((($l22 !== 0))) { goto B2491; }
if ((((namespace\__loadI64($l15 + 12416)) === 0))) { goto B2496; }
namespace\f80((namespace\__loadI6432U($l15 + 12400)));
B2496:
if ((((namespace\__loadI64($l15 + 632)) === 0))) { goto B2114; }
$l23 = (namespace\__loadI32($l15 + 616));
goto B2490;
B2491:
$l26 = (namespace\f266($l22, 8, 1980215607));
namespace\__storeI64($l15 + 12064, $l22);
namespace\__storeI64($l15 + 12056, $l22);
namespace\__storeI6432($l15 + 12048, $l26);
namespace\__storeI32($l15 + 12052, 0);
$l1 = (namespace\__loadI32($l15 + 12400));
$l16 = (namespace\__loadI64($l15 + 12408));
$l21 = (($l16 === 0)) ? 1299584 : $l1;
$l23 = (namespace\__loadI32($l15 + 616));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === 0))) { goto B2523; }
F1444::run($l3, $l56, $l23, $l22, $l21, $l16, ($l15 + 12048) & 0xFFFFFFFF);
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
$l3 = ($l3 + 112) & 0xFFFFFFFF;
continue 1;
}
B2523:
namespace\f80($l26 & 4294967295);
if ((((namespace\__loadI64($l15 + 12416)) === 0))) { goto B2535; }
namespace\f80($l1);
B2535:
if ((((namespace\__loadI64($l15 + 632)) === 0))) { goto B2114; }
B2490:
namespace\f80($l23);
B2114:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l15 + 7672)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l15 + 7664)));
namespace\__storeI64($l0, (namespace\__loadI64($l15 + 7656)));
namespace\__storeF64($l0 + 24, $l38 - $l5);
goto B138;
B2113:
$l37 = (\is_int($v64 = $l98 + $l27) ? $v64 : namespace\__add64($l98, $l27));
if (((($l37 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN)))) { goto B2563; }
$l119 = $l20 & 1;
$l66 = $l114 + (($l119) ? (0.0) : $l89);
$l3 = (int)(($l117 < $l118));
$l120 = ($l31 & ((int)(($l37 !== 0)))) & $l3;
if ((($l120 !== 1))) { goto B2557; }
$l3 = ((namespace\__loadI32($l15 + 11296)) + (((($l99 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l26 = (namespace\__loadI64($l15 + 11680));
$l13 = (namespace\__loadI32($l15 + 11672));
$l16 = (namespace\__loadI64($l15 + 11304));
$l24 = $l99;
$l38 = $l117;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l29 = $l24;
$l24 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
if ((($l24 === 0))) { goto B2562; }
if ((!(($l24 ^ \PHP_INT_MIN) < ($l115 ^ \PHP_INT_MIN)))) { goto B2589; }
if ((!(($l29 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B2561; }
$l29 = (namespace\__loadI64($l3));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B2560; }
if ((!(($l24 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B2559; }
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l35 = (namespace\__loadI64($l3));
if ((!(($l35 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B2558; }
$l21 = ($l13 + (namespace\__mul32((($l29 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l21)))) { continue 1; }
$l19 = ($l21 + 8) & 0xFFFFFFFF;
$l25 = ($l13 + (namespace\__mul32((($l35 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
$t705 = (namespace\__loadI328U($l25));
if ($t705 === 0) { goto B2610; } elseif ($t705 === 1) { goto B2611; } else { continue 1; }
B2611:
$t706 = namespace\__loadI32($l21 + 324);
$t707 = namespace\__loadI32($l25 + 324);
if ((($t706 !== $t707))) { continue 1; }
$t709 = namespace\__loadF64($l21 + 96);
$t710 = namespace\__loadF64($l25 + 96);
if ((($t709 != $t710))) { continue 1; }
$l29 = (namespace\__loadI64((($l21 + 24) & 0xFFFFFFFF)));
$t713 = namespace\__loadI64((($l21 + 16) & 0xFFFFFFFF));
$l25 = (int)(($l29 < -6917529027641081856));
$l29 = ($l25) ? (((($l29 >> 56) & 255)) & 31) : $t713;
if ((($l29 === 0))) { continue 1; }
$t715 = namespace\__loadI32($l19);
if (((((((namespace\__loadI328U((((((($l25) ? $l19 : $t715) + (($l29 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF))) + 4294967263) & 0xFFFFFFFF) & 255) > 93))) { continue 1; }
namespace\f574(($l15 + 8) & 0xFFFFFFFF, $l19, (\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1)), $l29, 0, 1016962267);
$l35 = (namespace\__loadI64($l15 + 8));
namespace\__storeI64($l15 + 7512, $l35);
$l29 = (namespace\__loadI64($l15 + 24));
namespace\__storeI64($l15 + 7528, $l29);
$l86 = (namespace\__loadI64($l15 + 16));
namespace\__storeI64($l15 + 7520, $l86);
namespace\__storeI64($l15 + 3880, $l29);
namespace\__storeI64($l15 + 3864, $l35);
namespace\__storeI64($l15 + 3872, $l86);
if ((($l29 > 0))) { goto B2650; }
if ((($l29 !== -5764607523034234880))) { goto B2649; }
B2650:
namespace\f115(($l15 + 3864) & 0xFFFFFFFF);
B2649:
if ((($l29 < 1))) { goto B2658; }
namespace\f64(($l15 + 7512) & 0xFFFFFFFF);
B2658:
namespace\__storeI64($l15 + 3840, (namespace\__loadI64($l15 + 3864)));
namespace\__storeI64($l15 + 3848, (namespace\__loadI64($l15 + 3872)));
$l29 = (namespace\__loadI64($l15 + 3880));
namespace\__storeI64($l15 + 3856, $l29);
if ((($l29 > 0))) { goto B2671; }
if ((($l29 !== -5764607523034234880))) { goto B2670; }
B2671:
namespace\f115(($l15 + 3840) & 0xFFFFFFFF);
B2670:
namespace\__storeI64($l15 + 7504, (namespace\__loadI64($l15 + 3856)));
namespace\__storeI64($l15 + 7496, (namespace\__loadI64($l15 + 3848)));
namespace\__storeI64($l15 + 7488, (namespace\__loadI64($l15 + 3840)));
namespace\f179(($l15 + 7488) & 0xFFFFFFFF, 1094853, 1, 1016962267);
$l25 = (namespace\__loadI32($l21 + 324));
$l84 = (namespace\__loadF64($l21 + 96));
$l89 = (namespace\__loadF64($l21 + 104));
$l19 = (namespace\__loadI328U($l21 + 129));
$l21 = (namespace\__loadI328U($l21 + 130));
$l121 = (F1250::run($l2, $l25, ($l15 + 7488) & 0xFFFFFFFF, $l84, $l89, $l19, $l21));
if ((((namespace\__loadI64($l15 + 7504)) < 1))) { goto B2698; }
namespace\f64(($l15 + 7488) & 0xFFFFFFFF);
B2698:
$l4 = (F1250::run($l2, $l25, ($l15 + 3864) & 0xFFFFFFFF, $l84, $l89, $l19, $l21));
if ((($l29 < 1))) { goto B2706; }
namespace\f64(($l15 + 3864) & 0xFFFFFFFF);
B2706:
$t742 = F1250::run($l2, $l25, 1245176, $l84, $l89, $l19, $l21);
$l38 = $l38 + (($l121 - $l4) - $t742);
continue 1;
B2610:
if (((((F160::run($l25, $l21)) & 1) === 0))) { continue 1; }
$l29 = (namespace\__loadI64((($l21 + 24) & 0xFFFFFFFF)));
$t746 = namespace\__loadI64((($l21 + 16) & 0xFFFFFFFF));
$l31 = (int)(($l29 < -6917529027641081856));
$l29 = ($l31) ? (((($l29 >> 56) & 255)) & 31) : $t746;
if ((($l29 === 0))) { continue 1; }
$l35 = (namespace\__loadI64((($l25 + 24) & 0xFFFFFFFF)));
$t749 = namespace\__loadI64((($l25 + 16) & 0xFFFFFFFF));
$l33 = (int)(($l35 < -6917529027641081856));
if ((((($l33) ? (((($l35 >> 56) & 255)) & 31) : $t749) === 0))) { continue 1; }
$t751 = namespace\__loadI32($l19);
if (((((((namespace\__loadI328U((((((($l31) ? $l19 : $t751) + (($l29 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF))) + 4294967263) & 0xFFFFFFFF) & 255) > 93))) { continue 1; }
$l25 = ($l25 + 8) & 0xFFFFFFFF;
$t754 = namespace\__loadI32($l25);
if (((((((namespace\__loadI328U((($l33) ? $l25 : $t754))) + 4294967263) & 0xFFFFFFFF) & 255) > 93))) { continue 1; }
namespace\f574(($l15 + 56) & 0xFFFFFFFF, $l19, (\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1)), $l29, 0, 1016962267);
$l35 = (namespace\__loadI64($l15 + 56));
namespace\__storeI64($l15 + 7464, $l35);
$l29 = (namespace\__loadI64($l15 + 72));
namespace\__storeI64($l15 + 7480, $l29);
$l86 = (namespace\__loadI64($l15 + 64));
namespace\__storeI64($l15 + 7472, $l86);
namespace\__storeI64($l15 + 3832, $l29);
namespace\__storeI64($l15 + 3816, $l35);
namespace\__storeI64($l15 + 3824, $l86);
if ((($l29 > 0))) { goto B2754; }
if ((($l29 !== -5764607523034234880))) { goto B2753; }
B2754:
namespace\f115(($l15 + 3816) & 0xFFFFFFFF);
B2753:
if ((($l29 < 1))) { goto B2762; }
namespace\f64(($l15 + 7464) & 0xFFFFFFFF);
B2762:
$l35 = (namespace\__loadI64($l15 + 3832));
namespace\f574(($l15 + 32) & 0xFFFFFFFF, $l25, 0, 1, 0, 1016962267);
$l86 = (namespace\__loadI64($l15 + 32));
namespace\__storeI64($l15 + 7440, $l86);
$l29 = (namespace\__loadI64($l15 + 48));
namespace\__storeI64($l15 + 7456, $l29);
$l98 = (namespace\__loadI64($l15 + 40));
namespace\__storeI64($l15 + 7448, $l98);
namespace\__storeI64($l15 + 3808, $l29);
namespace\__storeI64($l15 + 3792, $l86);
namespace\__storeI64($l15 + 3800, $l98);
if ((($l29 > 0))) { goto B2783; }
if ((($l29 !== -5764607523034234880))) { goto B2782; }
B2783:
namespace\f115(($l15 + 3792) & 0xFFFFFFFF);
B2782:
if ((($l29 < 1))) { goto B2791; }
namespace\f64(($l15 + 7440) & 0xFFFFFFFF);
B2791:
namespace\__storeI64($l15 + 7432, (namespace\__loadI64($l15 + 3808)));
namespace\__storeI64($l15 + 7424, (namespace\__loadI64($l15 + 3800)));
namespace\__storeI64($l15 + 7416, (namespace\__loadI64($l15 + 3792)));
namespace\__storeI64($l15 + 3768, (namespace\__loadI64($l15 + 3816)));
namespace\__storeI64($l15 + 3776, (namespace\__loadI64($l15 + 3824)));
$l29 = (namespace\__loadI64($l15 + 3832));
namespace\__storeI64($l15 + 3784, $l29);
if ((($l29 > 0))) { goto B2810; }
if ((($l29 !== -5764607523034234880))) { goto B2809; }
B2810:
namespace\f115(($l15 + 3768) & 0xFFFFFFFF);
B2809:
namespace\__storeI64($l15 + 7408, (namespace\__loadI64($l15 + 3784)));
namespace\__storeI64($l15 + 7400, (namespace\__loadI64($l15 + 3776)));
namespace\__storeI64($l15 + 7392, (namespace\__loadI64($l15 + 3768)));
$t781 = namespace\__loadI32($l15 + 7416);
$l29 = (namespace\__loadI64($l15 + 7432));
$l25 = (int)(($l29 < -6917529027641081856));
$t783 = namespace\__loadI64($l15 + 7424);
F88::run(($l15 + 7392) & 0xFFFFFFFF, ($l25) ? (($l15 + 7416) & 0xFFFFFFFF) : $t781, ($l25) ? (((($l29 >> 56) & 255)) & 31) : $t783, 1016962267);
$l25 = (namespace\__loadI32($l21 + 324));
$l84 = (namespace\__loadF64($l21 + 96));
$l89 = (namespace\__loadF64($l21 + 104));
$l19 = (namespace\__loadI328U($l21 + 129));
$l21 = (namespace\__loadI328U($l21 + 130));
$l121 = (F1250::run($l2, $l25, ($l15 + 7392) & 0xFFFFFFFF, $l84, $l89, $l19, $l21));
if ((((namespace\__loadI64($l15 + 7408)) < 1))) { goto B2842; }
namespace\f64(($l15 + 7392) & 0xFFFFFFFF);
B2842:
$l4 = (F1250::run($l2, $l25, ($l15 + 3816) & 0xFFFFFFFF, $l84, $l89, $l19, $l21));
if ((($l35 < 1))) { goto B2850; }
namespace\f64(($l15 + 3816) & 0xFFFFFFFF);
B2850:
$l84 = (F1250::run($l2, $l25, ($l15 + 7416) & 0xFFFFFFFF, $l84, $l89, $l19, $l21));
if ((((namespace\__loadI64($l15 + 7432)) < 1))) { goto B2857; }
namespace\f64(($l15 + 7416) & 0xFFFFFFFF);
B2857:
$l38 = $l38 + (($l121 - $l4) - $l84);
continue 1;
B2589:
break;
}
$l38 = $l118 - $l38;
if (((((int)(($l38 >= (0.0)))) === 0))) { goto B2869; }
if ((($l38 != (0.0)))) { goto B2868; }
B2869:
$l38 = 0.0;
B2868:
$l83 = namespace\__fdiv($l38, (namespace\__u64tof($l37)));
$l122 = (($l27 === 0)) ? (0.0) : $l83;
$l7 = $l66;
goto B2556;
B2563:
namespace\f45(508481133, 3015);
namespace\__trap();
B2562:
namespace\f45(508481133, 3039);
namespace\__trap();
B2561:
namespace\f48(508481133, 3046);
namespace\__trap();
B2560:
namespace\f48(508481133, 3044);
namespace\__trap();
B2559:
namespace\f48(508481133, 3052);
namespace\__trap();
B2558:
namespace\f48(508481133, 3050);
namespace\__trap();
B2557:
if ((($l119 === 0))) { goto B2903; }
if ((($l117 > $l118))) { goto B2902; }
B2903:
$l122 = 0.0;
$l21 = (1 << (($l75 & 255) & 31)) & 0xFFFFFFFF;
if (((($l21 & 25) === 0))) { goto B2910; }
$l7 = $l66;
goto B2901;
B2910:
if (($l21 & 36)) { goto B2917; }
$l7 = ($l3) ? ($l66 + (($l118 - $l117) * (0.5))) : $l66;
goto B2901;
B2917:
$l7 = ($l3) ? ($l66 + ($l118 - $l117)) : $l66;
goto B2901;
B2902:
$l7 = $l114 + ($l118 - $l117);
$l122 = 0.0;
B2901:
$l83 = 0.0;
B2556:
$l123 = $l113 + $l58;
if (((((int)(($l79 === 0))) === 0))) { goto B2933; }
$l65 = 0.0;
goto B2932;
B2933:
$l122 = 0.0;
$l38 = 0.0;
$l58 = $l118 - $l117;
if (((((int)(($l58 >= (0.0)))) === 0))) { goto B2941; }
$l38 = $l58;
if ((($l58 != (0.0)))) { goto B2941; }
$l38 = 0.0;
B2941:
$l65 = namespace\__fdiv($l38, (namespace\__u64tof($l79)));
$l7 = $l66;
$l83 = 0.0;
B2932:
namespace\__zero24($l15 + 7368);
namespace\__storeI64($l15 + 7344, 0);
namespace\__storeI64($l15 + 7352, 0);
namespace\__storeI64($l15 + 7360, 0);
namespace\__storeI328($l15 + 7337, $l36);
namespace\__storeI328($l15 + 7336, $l71);
namespace\__storeF64($l15 + 7328, $l96);
namespace\__storeF64($l15 + 7320, $l95);
namespace\__storeF64($l15 + 7312, $l72);
namespace\__storeF64($l15 + 7304, $l73);
namespace\__storeF64($l15 + 7296, $l6);
namespace\__storeF64($l15 + 7288, $l118);
namespace\__storeF64($l15 + 7280, $l114);
namespace\__storeF64($l15 + 7272, $l123);
namespace\__storeF64($l15 + 7264, $l116);
namespace\__storeF64($l15 + 7256, $l113);
namespace\__storeI328($l15 + 7338, $l11 | $l44);
$t806 = namespace\__loadI32($l15 + 11296);
$l100 = (namespace\__loadI64($l15 + 11304));
$l45 = (($l100 === 0)) ? 1299584 : $t806;
$t808 = namespace\__loadI32($l15 + 11672);
$l90 = (namespace\__loadI64($l15 + 11680));
$l42 = (($l90 === 0)) ? 1299584 : $t808;
if (((($l32 & 1) === 0))) { goto B2982; }
$t811 = namespace\__loadI32($l15 + 7608);
$l29 = (namespace\__loadI64($l15 + 7616));
$l32 = (($l29 === 0)) ? 1299584 : $t811;
$l25 = ($l45 + 4294967288) & 0xFFFFFFFF;
$l98 = -1;
$l24 = $l115;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l35 = $l98;
$l3 = ($l24 & 0xFFFFFFFF);
$l21 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l25 + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l99 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B2994; }
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l100 ^ \PHP_INT_MIN)))) { goto B3004; }
$l16 = (namespace\__loadI64($l3));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN)))) { goto B3003; }
$l13 = ($l42 + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
$t818 = (namespace\__loadI328U($l13));
if ($t818 === 0) { goto B3005; } elseif ($t818 === 1) { goto B3017; } elseif ($t818 === 2) { goto B3017; } elseif ($t818 === 3) { goto B2994; } elseif ($t818 === 4) { goto B3018; } elseif ($t818 === 5) { goto B3018; } elseif ($t818 === 6) { goto B3018; } elseif ($t818 === 7) { goto B3018; } elseif ($t818 === 8) { goto B2994; } elseif ($t818 === 9) { goto B3018; } else { goto B3005; }
B3018:
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l21 = ($l21 + 4294967295) & 0xFFFFFFFF;
continue 1;
B3017:
break;
}
if ((!(($l24 ^ \PHP_INT_MIN) < ($l93 ^ \PHP_INT_MIN)))) { goto B3002; }
$l98 = (namespace\__loadI64((($l55 + (($l21 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
continue 1;
B3005:
if (((($l24 ^ \PHP_INT_MIN) < ($l93 ^ \PHP_INT_MIN)))) { goto B3001; }
namespace\f48(1019665126, 42);
namespace\__trap();
B3004:
namespace\f48(1019665126, 25);
namespace\__trap();
B3003:
namespace\f48(1019665126, 22);
namespace\__trap();
B3002:
namespace\f48(1019665126, 31);
namespace\__trap();
B3001:
$l16 = (namespace\__loadI64($l13 + 24));
$t823 = namespace\__loadI64($l13 + 16);
$l86 = (($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $t823;
$l13 = ($l13 + 8) & 0xFFFFFFFF;
$l19 = 0;
$l16 = 0;
$l98 = (namespace\__loadI64((($l55 + (($l21 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l27 = $l98;
$l26 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l16 ^ \PHP_INT_MIN) < ($l86 ^ \PHP_INT_MIN)))) { goto B3061; }
F155::run(($l15 + 13992) & 0xFFFFFFFF, $l13, $l16);
$t826 = namespace\__loadI64($l15 + 14000);
$l37 = (\is_int($v64 = $l16 + $t826) ? $v64 : namespace\__add64($l16, $t826));
if (((($l37 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B2992; }
$l26 = (\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1));
if ((($l26 === 0))) { goto B2993; }
$l3 = (namespace\__loadI32($l15 + 13992));
if ((($l3 === 32))) { goto B3074; }
if ((($l3 === 9))) { goto B3074; }
$l19 = 1;
$l27 = $l26;
B3074:
$l16 = $l37;
continue 1;
}
B3061:
if (((($l19 & 1) === 0))) { continue 1; }
break;
}
$l35 = ((($l27 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN))) ? $l27 : $l35;
B2994:
namespace\__zero24($l15 + 13968);
namespace\__storeI64($l15 + 13944, 0);
namespace\__storeI64($l15 + 13952, 0);
namespace\__storeI64($l15 + 13960, 0);
namespace\__storeI64($l15 + 13920, 0);
namespace\__storeI64($l15 + 13928, 0);
namespace\__storeI64($l15 + 13936, 0);
namespace\__storeI64($l15 + 13896, 0);
namespace\__storeI64($l15 + 13904, 0);
namespace\__storeI64($l15 + 13912, 0);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === 0))) { goto B3106; }
namespace\__copy($__bloodpdfEngineM, ($l15 + 616) & 0xFFFFFFFF, $l23, 240);
namespace\f115($l47);
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l23 = ($l23 + 240) & 0xFFFFFFFF;
F1445::run(($l15 + 13896) & 0xFFFFFFFF, ($l15 + 616) & 0xFFFFFFFF);
continue 1;
}
B3106:
namespace\__storeI64($l15 + 12848, (namespace\__loadI64($l15 + 13912)));
namespace\__storeI64($l15 + 12840, (namespace\__loadI64($l15 + 13904)));
namespace\__storeI64($l15 + 12832, (namespace\__loadI64($l15 + 13896)));
F1434::run(($l15 + 12832) & 0xFFFFFFFF);
F1446::run(($l15 + 13920) & 0xFFFFFFFF, ($l15 + 12832) & 0xFFFFFFFF);
$l22 = (\is_int($v64 = $l115 - $l99) ? $v64 : namespace\__sub64($l115, $l99));
if (((($l115 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B3127; }
if (((((int)(($l22 === 0))) === 0))) { goto B3132; }
$l22 = 0;
$l23 = 0;
goto B3131;
B3132:
namespace\f73(($l15 + 272) & 0xFFFFFFFF, 0, 0, 0, 40, $l22, 0, 2039330253);
$l23 = (namespace\__loadI32($l15 + 272));
$l22 = (namespace\__loadI64($l15 + 288));
B3131:
namespace\__store24($l15 + 13872, $l22, 0, $l23);
namespace\__storeI64($l15 + 13848, 0);
namespace\__storeI64($l15 + 13856, 0);
namespace\__storeI64($l15 + 13864, 0);
$l28 = (namespace\__loadI64($l15 + 13904));
if ((($l28 !== 0))) { goto B3153; }
namespace\__storeI64($l15 + 13824, 0);
$l31 = 0;
goto B3152;
B3153:
$l31 = ((F265::run($l28, 1, 2039330253)) & 0xFFFFFFFF);
$l23 = ($l28 & 0xFFFFFFFF);
if ((($l23 === 0))) { goto B3164; }
namespace\__fill($__bloodpdfEngineM, $l31, 1, $l23);
B3164:
namespace\__storeI32($l15 + 13828, 0);
B3152:
namespace\__storeI64($l15 + 13840, $l28);
namespace\__storeI64($l15 + 13832, $l28);
namespace\__storeI32($l15 + 13824, $l31);
$l81 = ((($l100 ^ \PHP_INT_MIN) < ($l99 ^ \PHP_INT_MIN))) ? $l99 : $l100;
$l124 = ((($l99 ^ \PHP_INT_MIN) < ($l93 ^ \PHP_INT_MIN))) ? $l93 : $l99;
$l125 = ((($l99 ^ \PHP_INT_MIN) < ($l115 ^ \PHP_INT_MIN))) ? $l115 : $l99;
$l98 = ((($l35 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN))) ? $l35 : $l29;
$l19 = ($l32 + 1) & 0xFFFFFFFF;
$l27 = 0;
$l97 = $l99;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l85 = (namespace\__loadI64($l15 + 13832));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l86 = $l97;
if ((($l86 === $l125))) { goto B3192; }
if ((($l86 !== $l124))) { goto B3191; }
namespace\__storeI64($l15 + 13832, $l85);
namespace\f48(1019665126, 153);
namespace\__trap();
B3192:
namespace\__storeI64($l15 + 13832, $l85);
if ((((namespace\__loadI64($l15 + 13840)) === 0))) { goto B3203; }
namespace\f80($l31);
B3203:
$t850 = namespace\__loadI32($l15 + 13896);
$t851 = namespace\__loadI64($l15 + 13904);
$t852 = namespace\__loadI64($l15 + 13912);
F1436::run($t850, $t851, $t852);
$l24 = 0;
$l23 = 0;
$l22 = 0;
$l97 = (namespace\__loadI64($l15 + 13856));
$l29 = (namespace\__loadI64($l15 + 13880));
$l16 = (\is_int($v64 = $l97 + $l29) ? $v64 : namespace\__add64($l97, $l29));
if ((($l16 === 0))) { goto B3216; }
namespace\f73(($l15 + 248) & 0xFFFFFFFF, 0, 0, 0, 328, $l16, 0, 2039330253);
$l23 = (namespace\__loadI32($l15 + 248));
$l22 = (namespace\__loadI64($l15 + 264));
B3216:
namespace\__store24($l15 + 13768, $l22, 0, $l23);
goto B3190;
B3191:
if ((($l86 === $l81))) { goto B3236; }
$l23 = ((($l86 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l22 = (namespace\__loadI64((($l45 + $l23) & 0xFFFFFFFF)));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN)))) { goto B3239; }
$l97 = (\is_int($v64 = $l86 + 1) ? $v64 : namespace\__add64($l86, 1));
$l24 = (namespace\__loadI64((($l55 + $l23) & 0xFFFFFFFF)));
$l25 = ($l42 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
$t863 = (namespace\__loadI328U($l25));
if ($t863 === 0) { goto B3248; } elseif ($t863 === 1) { goto B3248; } elseif ($t863 === 2) { goto B3249; } elseif ($t863 === 3) { goto B3249; } elseif ($t863 === 4) { continue 1; } elseif ($t863 === 5) { continue 1; } elseif ($t863 === 6) { goto B3189; } elseif ($t863 === 7) { goto B3251; } elseif ($t863 === 8) { goto B3250; } else { continue 1; }
B3251:
$l23 = (namespace\__loadI32($l25 + 8));
namespace\f128(($l15 + 13944) & 0xFFFFFFFF, $l23);
$l3 = (int)(($l28 === 0));
if (($l3)) { goto B3260; }
if (((namespace\__loadI328U((((($l31 + (($l28 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF))))) { goto B3260; }
namespace\__storeI64($l108 + 16, (namespace\__loadI64($l15 + 13912)));
namespace\__storeI64($l108 + 8, (namespace\__loadI64($l15 + 13904)));
namespace\__storeI64($l108, (namespace\__loadI64($l15 + 13896)));
F1434::run($l108);
namespace\__storeI328($l15 + 12776, $l20);
$l21 = (F247::run(($l15 + 13848) & 0xFFFFFFFF, 32, 2039330253));
namespace\__storeI64($l21 + 24, (namespace\__loadI64($l15 + 12800)));
namespace\__storeI64($l21 + 16, (namespace\__loadI64($l15 + 12792)));
namespace\__storeI64($l21 + 8, (namespace\__loadI64($l15 + 12784)));
namespace\__storeI64($l21, (namespace\__loadI64($l15 + 12776)));
B3260:
$l22 = (namespace\__loadI64($l15 + 13904));
if ((($l22 === 0))) { goto B3286; }
$l21 = (namespace\__loadI32($l15 + 13896));
if ((((namespace\__loadI32((((($l21 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 240))) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF))) !== $l23))) { goto B3286; }
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
namespace\__storeI64($l15 + 13904, $l22);
namespace\__copy($__bloodpdfEngineM, $l107, ($l21 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 240))) & 0xFFFFFFFF, 240);
namespace\__storeI328($l15 + 12048, 1);
$l22 = (\is_int($v64 = $l28 + -1) ? $v64 : namespace\__add64($l28, -1));
$l28 = ($l3) ? 0 : $l22;
$l85 = ($l3) ? $l85 : $l22;
F1447::run(($l15 + 12048) & 0xFFFFFFFF);
B3286:
namespace\__storeI64($l15 + 12752, (namespace\__loadI64($l15 + 13896)));
namespace\__storeI64($l15 + 12760, (namespace\__loadI64($l15 + 13904)));
namespace\__storeI64($l15 + 12768, (namespace\__loadI64($l15 + 13912)));
$l27 = (namespace\__loadI64($l15 + 13928));
F1434::run(($l15 + 12752) & 0xFFFFFFFF);
F1446::run(($l15 + 13920) & 0xFFFFFFFF, ($l15 + 12752) & 0xFFFFFFFF);
continue 1;
B3250:
$l22 = $l28;
$l23 = $l31;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === 0))) { goto B3319; }
namespace\__storeI328($l23, 1);
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l23 = ($l23 + 1) & 0xFFFFFFFF;
continue 1;
}
B3319:
$l23 = $l20;
if ((!(($l24 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN)))) { goto B3331; }
$l23 = (namespace\__loadI328U((($l32 + (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
B3331:
namespace\__storeI64($l53, 0);
namespace\__storeI64($l53 + 8, 0);
namespace\__storeI64($l15 + 12936, $l86);
namespace\__storeI328($l15 + 12968, $l23);
namespace\__storeI64($l15 + 12960, $l27);
$l23 = ($l15 + 12936) & 0xFFFFFFFF;
goto B3188;
B3249:
$l22 = $l28;
$l23 = $l31;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === 0))) { goto B3347; }
namespace\__storeI328($l23, 1);
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l23 = ($l23 + 1) & 0xFFFFFFFF;
continue 1;
}
B3347:
$l23 = $l20;
if ((!(($l24 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN)))) { goto B3359; }
$l23 = (namespace\__loadI328U((($l32 + (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
B3359:
namespace\__storeI64($l59, 0);
namespace\__storeI64($l59 + 8, 0);
namespace\__storeI64($l15 + 12896, $l86);
namespace\__storeI328($l15 + 12928, $l23);
namespace\__storeI64($l15 + 12920, $l27);
$l23 = ($l15 + 12896) & 0xFFFFFFFF;
goto B3188;
B3248:
$l13 = ($l25 + 8) & 0xFFFFFFFF;
$l22 = (namespace\__loadI64($l25 + 24));
$t892 = namespace\__loadI64($l25 + 16);
$l26 = (($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $t892;
if ((($l26 === 0))) { continue 1; }
$l22 = $l28;
$l23 = $l31;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 !== 0))) { goto B3387; }
$l37 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l37 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { continue 3; }
$l21 = $l20;
if ((!(($l24 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN)))) { goto B3396; }
$l21 = (namespace\__loadI328U((($l32 + (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
B3396:
F155::run(($l15 + 13808) & 0xFFFFFFFF, $l13, $l37);
$t898 = namespace\__loadI64($l15 + 13816);
$l22 = (\is_int($v64 = $l37 + $t898) ? $v64 : namespace\__add64($l37, $t898));
if (((($l22 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B3384; }
$l16 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
if ((($l16 === 0))) { goto B3383; }
$l23 = ($l19 + (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l24 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l22 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B3412; }
if ((!(($l24 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B3412; }
$l3 = $l20;
if ((!(($l24 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B3420; }
$l3 = (namespace\__loadI328U($l23));
B3420:
if (((($l3 & 255) === ($l21 & 255)))) { goto B3426; }
if ((((namespace\__loadI3216U($l25 + 120)) === 0))) { goto B3412; }
B3426:
F155::run(($l15 + 13792) & 0xFFFFFFFF, $l13, $l22);
$t908 = namespace\__loadI64($l15 + 13800);
$l16 = (\is_int($v64 = $l22 + $t908) ? $v64 : namespace\__add64($l22, $t908));
if (((($l16 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B3382; }
$l23 = ($l23 + 1) & 0xFFFFFFFF;
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l22 = $l16;
continue 1;
}
B3412:
namespace\__storeI328($l15 + 12888, $l21);
namespace\__storeI64($l15 + 12880, $l27);
namespace\__storeI64($l15 + 12872, $l22);
namespace\__storeI64($l15 + 12864, $l37);
namespace\__storeI64($l15 + 12856, $l86);
F1448::run(($l15 + 13872) & 0xFFFFFFFF, ($l15 + 12856) & 0xFFFFFFFF);
$l37 = $l22;
continue 1;
}
B3387:
namespace\__storeI328($l23, 1);
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l23 = ($l23 + 1) & 0xFFFFFFFF;
continue 1;
}
B3384:
namespace\__storeI64($l15 + 13832, $l85);
namespace\f45(1019665126, 367);
namespace\__trap();
B3383:
namespace\__storeI64($l15 + 13832, $l85);
namespace\f45(1019665126, 372);
namespace\__trap();
B3382:
namespace\__storeI64($l15 + 13832, $l85);
namespace\f45(1019665126, 419);
namespace\__trap();
B3239:
namespace\__storeI64($l15 + 13832, $l85);
namespace\f48(1019665126, 157);
namespace\__trap();
B3236:
namespace\__storeI64($l15 + 13832, $l85);
namespace\f48(1019665126, 160);
namespace\__trap();
B3190:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l24 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B3491; }
$l23 = ((namespace\__loadI32($l15 + 13872)) + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l22 = (namespace\__loadI64($l23));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l100 ^ \PHP_INT_MIN)))) { goto B3485; }
$l16 = (namespace\__loadI64((($l45 + (((($l22 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN)))) { goto B3486; }
$l26 = (namespace\__loadI64($l23 + 24));
$l35 = (namespace\__loadI64($l15 + 13928));
if ((!(($l26 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B3487; }
$l19 = (namespace\__loadI328U($l23 + 32));
$l37 = (namespace\__loadI64($l23 + 8));
$l23 = ((namespace\__loadI32($l15 + 13920)) + (namespace\__mul32((($l26 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
namespace\__storeI64($l15 + 13744, (namespace\__loadI64($l23)));
namespace\__storeI64($l15 + 13752, (namespace\__loadI64($l23 + 8)));
namespace\__storeI64($l15 + 13760, (namespace\__loadI64($l23 + 16)));
F1434::run(($l15 + 13744) & 0xFFFFFFFF);
$l25 = ($l42 + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
$l23 = (namespace\__loadI328U($l25));
$t926 = ($l23 + 4294967294) & 0xFFFFFFFF;
if ($t926 === 0) { goto B3490; } elseif ($t926 === 1) { goto B3489; } elseif ($t926 === 2) { goto B3488; } elseif ($t926 === 3) { goto B3488; } elseif ($t926 === 4) { goto B3488; } elseif ($t926 === 5) { goto B3488; } elseif ($t926 === 6) { goto B3523; } else { goto B3488; }
B3523:
namespace\__storeI64($l41, (namespace\__loadI64($l15 + 13744)));
namespace\__storeI64($l41 + 8, (namespace\__loadI64($l15 + 13752)));
namespace\__storeI64($l41 + 16, (namespace\__loadI64($l15 + 13760)));
namespace\__storeI328($l15 + 936, $l19);
namespace\__storeI64($l15 + 624, $l22);
namespace\__storeI328($l15 + 616, 0);
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
F1449::run(($l15 + 13768) & 0xFFFFFFFF, ($l15 + 616) & 0xFFFFFFFF);
continue 1;
B3491:
if ((((namespace\__loadI64($l15 + 13888)) === 0))) { goto B3543; }
namespace\f80((namespace\__loadI6432U($l15 + 13872)));
B3543:
$t933 = namespace\__loadI32($l15 + 13920);
$t934 = namespace\__loadI64($l15 + 13928);
$t935 = namespace\__loadI64($l15 + 13936);
F1437::run($t933, $t934, $t935);
$l24 = (namespace\__loadI64($l15 + 13864));
$l22 = $l97;
$l21 = (namespace\__loadI32($l15 + 13848));
$l23 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === 0))) { goto B3484; }
$l3 = (namespace\__loadI328U($l23));
namespace\__storeI64($l41, (namespace\__loadI64((($l23 + 8) & 0xFFFFFFFF))));
namespace\__storeI64($l41 + 8, (namespace\__loadI64((($l23 + 16) & 0xFFFFFFFF))));
namespace\__storeI64($l41 + 16, (namespace\__loadI64((($l23 + 24) & 0xFFFFFFFF))));
namespace\__storeI328($l15 + 616, 3);
namespace\__storeI328($l15 + 936, $l3);
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l23 = ($l23 + 32) & 0xFFFFFFFF;
F1449::run(($l15 + 13768) & 0xFFFFFFFF, ($l15 + 616) & 0xFFFFFFFF);
continue 1;
}
B3490:
$l38 = (namespace\__loadF64($l25 + 192));
namespace\__storeI64($l41, (namespace\__loadI64($l15 + 13744)));
namespace\__storeI64($l41 + 8, (namespace\__loadI64($l15 + 13752)));
namespace\__storeI64($l41 + 16, (namespace\__loadI64($l15 + 13760)));
namespace\__storeI328($l15 + 936, $l19);
namespace\__storeF64($l15 + 624, $l38);
namespace\__storeI328($l15 + 616, 2);
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
F1449::run(($l15 + 13768) & 0xFFFFFFFF, ($l15 + 616) & 0xFFFFFFFF);
continue 1;
B3489:
namespace\__storeI64($l41, (namespace\__loadI64($l15 + 13744)));
namespace\__storeI64($l41 + 8, (namespace\__loadI64($l15 + 13752)));
namespace\__storeI64($l41 + 16, (namespace\__loadI64($l15 + 13760)));
namespace\__storeI328($l15 + 936, $l19);
namespace\__storeI64($l15 + 624, $l22);
namespace\__storeI328($l15 + 616, 1);
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
F1449::run(($l15 + 13768) & 0xFFFFFFFF, ($l15 + 616) & 0xFFFFFFFF);
continue 1;
B3488:
$l3 = (int)(($l83 > (0.0)));
if ((($l3 === 0))) { goto B3608; }
if ((($l23 !== 1))) { goto B3608; }
if (((namespace\__loadI328U($l25 + 344)))) { goto B3608; }
if ((((namespace\__loadI64($l15 + 13752)) !== 0))) { goto B3608; }
$l38 = (namespace\__loadF64($l25 + 192));
namespace\__storeI64($l41, (namespace\__loadI64($l15 + 13744)));
namespace\__storeI64($l41 + 8, (namespace\__loadI64($l15 + 13752)));
namespace\__storeI64($l41 + 16, (namespace\__loadI64($l15 + 13760)));
namespace\__storeI328($l15 + 936, $l19);
namespace\__storeF64($l15 + 624, $l83 + $l38);
namespace\__storeI328($l15 + 616, 2);
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
F1449::run(($l15 + 13768) & 0xFFFFFFFF, ($l15 + 616) & 0xFFFFFFFF);
continue 1;
B3608:
namespace\__storeI64($l15 + 13712, (namespace\__loadI64($l25 + 72)));
namespace\__storeI64($l15 + 13720, (namespace\__loadI64($l25 + 80)));
namespace\__storeI64($l15 + 13728, (namespace\__loadI64($l25 + 88)));
namespace\__storeI64($l15 + 13736, (namespace\__loadI64($l25 + 96)));
namespace\__storeI64($l15 + 13688, (namespace\__loadI64($l25 + 122)));
namespace\__storeI64($l15 + 13696, (namespace\__loadI64($l25 + 130)));
namespace\__storeI64($l15 + 13702, (namespace\__loadI64($l25 + 136)));
$l38 = (namespace\__loadF64($l25 + 112));
$l12 = (namespace\__loadI3216U($l25 + 120));
$l32 = $l12 & 65535;
$l58 = (namespace\__loadF64($l25 + 104));
$l9 = (namespace\__loadI32($l25 + 324));
if (((((int)(($l122 > (0.0)))) === 0))) { goto B3658; }
if (($l32)) { goto B3658; }
if (($l23 | ($l19 & 1))) { goto B3658; }
if (((F158::run($l25)) & 1)) { goto B3665; }
if (((((F154::run($l25)) & 1) === 0))) { goto B3658; }
B3665:
$l22 = (namespace\__loadI64($l15 + 13776));
if ((($l22 === 0))) { goto B3673; }
if (((((namespace\__loadI328U((((((namespace\__loadI32($l15 + 13768)) + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 328))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF))) & 1) === 0))) { goto B3673; }
namespace\__storeI64($l41, (namespace\__loadI64($l15 + 13744)));
namespace\__storeI64($l41 + 8, (namespace\__loadI64($l15 + 13752)));
namespace\__storeI64($l41 + 16, (namespace\__loadI64($l15 + 13760)));
namespace\__storeF64($l15 + 624, $l122);
namespace\__storeI328($l15 + 616, 2);
F1434::run($l41);
namespace\__storeI328($l15 + 936, $l19);
F1449::run(($l15 + 13768) & 0xFFFFFFFF, ($l15 + 616) & 0xFFFFFFFF);
B3673:
$l58 = $l122 + $l58;
B3658:
$l84 = $l83 + $l38;
namespace\__storeI64($l15 + 13664, (namespace\__loadI64($l25 + 144)));
namespace\__storeI64($l15 + 13672, (namespace\__loadI64($l25 + 152)));
$l22 = (namespace\__loadI64($l25 + 160));
namespace\__storeI64($l15 + 13680, $l22);
$l14 = (namespace\__loadI32($l25 + 320));
$l51 = (namespace\__loadI32($l25 + 312));
if ((($l22 > 0))) { goto B3709; }
if ((($l22 !== -5764607523034234880))) { goto B3708; }
B3709:
namespace\f115(($l15 + 13664) & 0xFFFFFFFF);
B3708:
$l84 = ($l32) ? $l38 : $l84;
$l36 = (namespace\__loadI328U($l25 + 344));
$l121 = 0.0;
$l89 = 0.0;
if ((($l37 !== 0))) { goto B3722; }
$l89 = (namespace\__loadF64($l25 + 264));
B3722:
$l4 = ($l3) ? $l84 : $l38;
namespace\__storeI64($l77, 0);
namespace\__storeI64($l77 + 8, 0);
$l33 = 0;
namespace\__storeI32($l77 + 16, 0);
namespace\__storeI64($l78, 0);
namespace\__storeI64($l78 + 8, 0);
namespace\__storeI32($l78 + 16, 0);
namespace\__storeI32($l15 + 13640, 1098293);
namespace\__storeI32($l15 + 13616, 1098293);
$l37 = (namespace\__loadI64($l15 + 13752));
$l98 = (\is_int($v64 = $l37 + 1) ? $v64 : namespace\__add64($l37, 1));
$l31 = 1;
$l38 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 !== $l29))) { goto B3745; }
$l3 = $l31;
$l24 = $l29;
goto B3482;
B3745:
$l23 = ((namespace\__loadI32($l15 + 13872)) + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l23 + 32)) !== ($l19 & 255)))) { goto B3483; }
$l22 = (namespace\__loadI64($l23 + 24));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B3767; }
$l3 = ((namespace\__loadI32($l15 + 13920)) + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l22 = (namespace\__loadI64((($l3 + 8) & 0xFFFFFFFF)));
if ((($l22 !== $l37))) { goto B3483; }
$l26 = (namespace\__loadI64($l23 + 16));
$l16 = (namespace\__loadI64($l23 + 8));
$l86 = (namespace\__loadI64($l23));
$t1009 = namespace\__loadI32($l3);
$l23 = (((($l22 === 0)) ? 1299584 : $t1009) + 224) & 0xFFFFFFFF;
$t1010 = namespace\__loadI32($l15 + 13744);
$l3 = (((($l37 === 0)) ? 1299584 : $t1010) + 224) & 0xFFFFFFFF;
$l22 = $l98;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
if ((($l22 === 0))) { goto B3789; }
$l21 = (namespace\__loadI32($l3));
$l13 = (namespace\__loadI32($l23));
$l23 = ($l23 + 240) & 0xFFFFFFFF;
$l3 = ($l3 + 240) & 0xFFFFFFFF;
if ((($l13 !== $l21))) { goto B3483; }
continue 1;
}
B3789:
if ((!(($l86 ^ \PHP_INT_MIN) < ($l100 ^ \PHP_INT_MIN)))) { goto B3766; }
$l22 = (namespace\__loadI64((($l45 + (((($l86 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN)))) { goto B3765; }
$l23 = ($l42 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
$l3 = (namespace\__loadI328U($l23));
if ((($l3 > 8))) { goto B3812; }
if ((((1 << ($l3 & 31)) & 0xFFFFFFFF) & 268)) { goto B3483; }
B3812:
$l22 = (namespace\__loadI64($l15 + 13656));
$t1022 = namespace\__loadI64($l15 + 13648);
$l60 = (int)((((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $t1022) === 0));
if (($l60)) { goto B3821; }
if (($l32)) { goto B3483; }
if (((namespace\__loadI328U($l23 + 345)))) { goto B3483; }
if (((namespace\__loadI328U($l25 + 345)))) { goto B3483; }
B3821:
if (((((F160::run($l23, $l25)) & 1) === 0))) { goto B3483; }
$l21 = 1;
if ((($l16 !== 0))) { goto B3841; }
$l21 = ((int)(((namespace\__loadF64($l23 + 264)) > (0.0)))) ^ 1;
B3841:
$l13 = $l36 & 1;
if ((($l13 === 0))) { goto B3848; }
if ((((($l60 | $l21) & 1) === 0))) { goto B3483; }
if ((($l3 >= 2))) { goto B3483; }
goto B3847;
B3848:
if ((($l3 > 1))) { goto B3483; }
B3847:
$l3 = ($l23 + 8) & 0xFFFFFFFF;
$l22 = (namespace\__loadI64($l23 + 24));
$l86 = (namespace\__loadI64($l23 + 16));
if ((($l16 === 0))) { goto B3868; }
$l27 = ((($l22 >> 56) & 255)) & 31;
goto B3867;
B3868:
$l27 = ((($l22 >> 56) & 255)) & 31;
$l21 = (int)(($l22 < -6917529027641081856));
if ((($l26 === (($l21) ? $l27 : $l86)))) { goto B3866; }
B3867:
if (((($l26 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B3879; }
$l21 = (int)(($l22 < -6917529027641081856));
$l27 = ($l21) ? $l27 : $l86;
if ((!(($l27 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B3764; }
B3879:
namespace\f48(1019665126, 836);
namespace\__trap();
B3866:
$l126 = (namespace\__loadI32($l23 + 8));
F88::run(($l15 + 13640) & 0xFFFFFFFF, ($l21) ? $l3 : $l126, $l26, 2039330253);
$t1044 = namespace\__loadF64($l23 + 192);
$l121 = $l121 + $t1044;
$l21 = 1;
goto B3763;
B3767:
namespace\f48(1019665126, 728);
namespace\__trap();
B3766:
namespace\f48(1019665126, 741);
namespace\__trap();
B3765:
namespace\f48(1019665126, 739);
namespace\__trap();
B3764:
$l126 = (namespace\__loadI32($l3));
$l21 = ($l21) ? $l3 : $l126;
if ((($l16 === $l27))) { goto B3910; }
$t1047 = namespace\__loadI328S((($l21 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t1047 >= 0x80000000 ? $t1047 - 0x100000000 : $t1047) <= namespace\__s32(4294967231)))) { goto B3762; }
B3910:
if ((($l26 === $l27))) { goto B3917; }
$t1050 = namespace\__loadI328S((($l21 + (($l26 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t1050 >= 0x80000000 ? $t1050 - 0x100000000 : $t1050) <= namespace\__s32(4294967231)))) { goto B3761; }
B3917:
F88::run(($l15 + 13640) & 0xFFFFFFFF, ($l21 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l26 - $l16) ? $v64 : namespace\__sub64($l26, $l16)), 2039330253);
$l21 = 0;
B3763:
$l27 = (namespace\__loadI64((($l23 + 184) & 0xFFFFFFFF)));
$t1053 = namespace\__loadI64((($l23 + 176) & 0xFFFFFFFF));
$l60 = (int)(($l27 < -6917529027641081856));
$l27 = ($l60) ? (((($l27 >> 56) & 255)) & 31) : $t1053;
if ((($l27 !== 0))) { goto B3927; }
$l27 = ((($l22 >> 56) & 255)) & 31;
if ((($l21 === 0))) { goto B3937; }
namespace\__storeI32($l15 + 13004, 0);
$l21 = (int)(($l22 === 0));
namespace\__storeI64($l15 + 13016, ($l21) ? 0 : -5764607523034234880);
$l60 = (int)(($l22 < -6917529027641081856));
namespace\__storeI64($l15 + 13008, ($l60) ? $l27 : $l86);
namespace\__storeI32($l15 + 13000, ($l60) ? $l3 : $l126);
if (($l21)) { goto B3936; }
namespace\f115(($l15 + 13000) & 0xFFFFFFFF);
goto B3936;
B3937:
if (((($l26 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B3760; }
if ((namespace\__ltu64(((($l22 < -6917529027641081856)) ? $l27 : $l86), $l26))) { goto B3760; }
namespace\f574(($l15 + 80) & 0xFFFFFFFF, $l3, $l16, $l26, 0, 2039330253);
namespace\__storeI64($l15 + 13016, (namespace\__loadI64($l15 + 96)));
namespace\__storeI64($l15 + 13008, (namespace\__loadI64($l15 + 88)));
namespace\__storeI64($l15 + 13000, (namespace\__loadI64($l15 + 80)));
B3936:
$l16 = (namespace\__loadI64($l15 + 13632));
if ((($l16 === (PHP_INT_MIN)))) { goto B3963; }
$t1064 = namespace\__loadI64($l15 + 13624);
if (((($l16 | $t1064) === 0))) { goto B3963; }
$l16 = (namespace\__loadI64($l15 + 13016));
$l27 = (namespace\__loadI64($l15 + 13008));
$l3 = (namespace\__loadI32($l15 + 13000));
goto B3759;
B3963:
$l27 = (namespace\__loadI64($l15 + 13008));
$l3 = (namespace\__loadI32($l15 + 13000));
$l16 = (namespace\__loadI64($l15 + 13016));
if ((namespace\__ltu64(-6917529027641081857, $l16))) { goto B3759; }
namespace\__storeI64($l15 + 13632, $l16);
namespace\__storeI64($l15 + 13624, $l27);
namespace\__storeI32($l15 + 13620, (namespace\__loadI32($l15 + 13004)));
namespace\__storeI32($l15 + 13616, $l3);
goto B3758;
B3927:
$l3 = 0;
if ((($l21 === 0))) { goto B3757; }
$l3 = ($l23 + 168) & 0xFFFFFFFF;
$t1075 = namespace\__loadI32($l3);
F88::run(($l15 + 13616) & 0xFFFFFFFF, ($l60) ? $l3 : $t1075, $l27, 2039330253);
$l33 = 1;
goto B3758;
B3762:
namespace\f52(1019665126, 836);
namespace\__trap();
B3761:
namespace\f52(1019665126, 836);
namespace\__trap();
B3760:
namespace\f48(1019665126, 851);
namespace\__trap();
B3759:
$l21 = (int)(($l16 < -6917529027641081856));
F88::run(($l15 + 13616) & 0xFFFFFFFF, ($l21) ? (($l15 + 13000) & 0xFFFFFFFF) : $l3, ($l21) ? (((($l16 >> 56) & 255)) & 31) : $l27, 2039330253);
if ((($l16 < 1))) { goto B3758; }
if ((((namespace\__loadI64($l15 + 13016)) < 1))) { goto B3758; }
namespace\f64(($l15 + 13000) & 0xFFFFFFFF);
B3758:
$l3 = $l31;
B3757:
$l84 = 0.0;
if ((($l26 !== ((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $l86)))) { goto B4024; }
$l84 = (namespace\__loadF64($l23 + 272));
B4024:
$l23 = (int)(($l84 > (0.0)));
$l38 = ($l23) ? $l84 : $l38;
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l31 = $l3;
if ((($l13 === 0))) { continue 1; }
$l31 = $l3;
if ((($l23 === 0))) { continue 1; }
goto B3482;
}
B3487:
namespace\f48(1019665126, 472);
namespace\__trap();
B3486:
namespace\f48(1019665126, 465);
namespace\__trap();
B3485:
namespace\f48(1019665126, 467);
namespace\__trap();
B3484:
$l19 = 0;
$l16 = (namespace\__loadI64(0 + 1299352));
$l22 = $l16 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l22 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1)))) | ($l16 & -4294967296));
$l22 = 0;
F1450::run($l21, ($l21) ? ((($l24 === 0)) ? $l97 : 0) : $l97, $l24);
namespace\__storeI6432(0 + 1299352, $l16);
$l23 = 0;
$l24 = 0;
$l29 = (namespace\__loadI64($l15 + 13776));
if ((($l29 === 0))) { goto B4061; }
namespace\f73(($l15 + 224) & 0xFFFFFFFF, 0, 0, 0, 8, $l29, 0, 2039330253);
$l23 = (namespace\__loadI32($l15 + 224));
$l24 = (namespace\__loadI64($l15 + 240));
B4061:
namespace\__store24($l15 + 13592, $l24, 0, $l23);
$l21 = (namespace\__loadI32($l15 + 13768));
$l23 = ($l21 + 320) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 !== $l22))) { goto B4082; }
$l12 = (namespace\__loadI32($l15 + 13592));
$l25 = ($l12 + 4294967288) & 0xFFFFFFFF;
$l35 = (namespace\__loadI64($l15 + 13600));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = $l19 & 255;
if ((($l13 === 0))) { goto B4079; }
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l22 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B4104; }
if ((!(($l22 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B4103; }
$l23 = ($l12 + (((($l22 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l24 = (namespace\__loadI64($l23));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B4102; }
if ((((namespace\__loadI328U((($l21 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 328))) & 0xFFFFFFFF) + 320)) < $l13))) { goto B4101; }
$l3 = $l23;
$l16 = $l22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 !== $l16))) { goto B4121; }
$l16 = $l29;
goto B4098;
B4121:
if ((($l35 === $l16))) { goto B4100; }
$l24 = (namespace\__loadI64($l3));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B4099; }
if ((((namespace\__loadI328U((($l21 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 328))) & 0xFFFFFFFF) + 320)) < $l13))) { goto B4098; }
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
continue 1;
}
B4104:
$l19 = ($l19 + 4294967295) & 0xFFFFFFFF;
continue 2;
B4103:
namespace\f48(1019665126, 1011);
namespace\__trap();
B4102:
namespace\f48(1019665126, 1008);
namespace\__trap();
B4101:
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
continue 1;
B4100:
namespace\f48(1019665126, 1036);
namespace\__trap();
B4099:
namespace\f48(1019665126, 1033);
namespace\__trap();
B4098:
$l24 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
if (((($l16 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B4159; }
$l3 = ($l25 + (((($l16 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l22 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B4166; }
$l22 = $l16;
continue 2;
B4166:
$l26 = (namespace\__loadI64($l23));
namespace\__storeI64($l23, (namespace\__loadI64($l3)));
namespace\__storeI64($l3, $l26);
$l23 = ($l23 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
continue 1;
}
B4159:
break;
}
break;
}
namespace\f45(1019665126, 1052);
namespace\__trap();
B4082:
F836::run(($l15 + 13592) & 0xFFFFFFFF, $l22);
$l3 = (namespace\__loadI328U($l23));
$l13 = $l19 & 255;
$l19 = (($l3 > $l13)) ? $l3 : $l13;
$l23 = ($l23 + 328) & 0xFFFFFFFF;
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
continue 1;
}
B4079:
namespace\__fill($__bloodpdfEngineM, ($l15 + 13464) & 0xFFFFFFFF, 0, 128);
namespace\__fill($__bloodpdfEngineM, ($l15 + 13336) & 0xFFFFFFFF, 0, 128);
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === $l29))) { goto B4206; }
if ((($l24 === $l35))) { goto B4204; }
$l13 = ($l24 & 0xFFFFFFFF);
$l22 = (namespace\__loadI64((($l12 + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B4205; }
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l23 = ($l21 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 328))) & 0xFFFFFFFF;
$t1114 = namespace\__loadI32($l23 + 296);
$l22 = (namespace\__loadI64((($l23 + 304) & 0xFFFFFFFF)));
$l23 = (((($l22 === 0)) ? 1299584 : $t1114) + 224) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === 0))) { continue 2; }
$l3 = (namespace\__loadI32($l23));
F597::run(($l15 + 208) & 0xFFFFFFFF, ($l15 + 13464) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI648U($l15 + 208)) !== 0))) { goto B4231; }
F264::run(($l15 + 13464) & 0xFFFFFFFF, $l3, $l13);
B4231:
F264::run(($l15 + 13336) & 0xFFFFFFFF, $l3, $l13);
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l23 = ($l23 + 240) & 0xFFFFFFFF;
continue 1;
}
break;
}
B4206:
$l127 = 0;
namespace\__storeI328($l15 + 13327, 0);
namespace\__storeF64($l15 + 13328, $l7);
$l24 = 0;
namespace\__storeI64($l15 + 13296, 0);
namespace\__storeI64($l15 + 13304, 0);
namespace\__storeI64($l15 + 13312, 0);
$l84 = 0.0;
$l60 = ((int)(($l83 == (0.0)))) & ((int)(($l122 == (0.0))));
$l126 = 4294967295;
$l27 = (namespace\__loadI64($l15 + 13976));
$l97 = (namespace\__loadI64($l15 + 13952));
$l9 = (namespace\__loadI32($l15 + 13944));
$l14 = (namespace\__loadI32($l15 + 13968));
$l22 = 0;
$l128 = 0;
$l129 = 0;
$l38 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l124 = ((($l35 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN))) ? $l24 : $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === $l29))) { goto B4273; }
if ((($l24 !== $l124))) { goto B4272; }
namespace\f48(1019665126, 1183);
namespace\__trap();
B4273:
namespace\f689(($l15 + 13336) & 0xFFFFFFFF);
namespace\f689(($l15 + 13464) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l15 + 13608)) === 0))) { goto B4283; }
namespace\f80($l12);
B4283:
$t1128 = namespace\__loadI64($l15 + 13784);
F1451::run($l21, $l29, $t1128);
F162::run($l60, ($l15 + 13327) & 0xFFFFFFFF, $l38, ($l15 + 13328) & 0xFFFFFFFF);
$l24 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l21 = (namespace\__loadI32($l15 + 13296));
$l23 = ((($l21 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 280))) & 0xFFFFFFFF) + 4294967016) & 0xFFFFFFFF;
$l22 = (namespace\__loadI64($l2 + 32));
$l16 = (namespace\__loadI64($l15 + 13952));
$l26 = (namespace\__loadI64($l15 + 13976));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 !== -1))) { goto B4304; }
$t1134 = namespace\__loadI64($l15 + 13312);
F1452::run($l21, 0, $t1134);
if ((((namespace\__loadI64($l15 + 13960)) === 0))) { goto B4309; }
namespace\f80($l9);
B4309:
if ((((namespace\__loadI64($l15 + 13984)) === 0))) { goto B4315; }
namespace\f80($l14);
B4315:
$l38 = (namespace\__loadF64($l15 + 13328));
goto B2981;
B4304:
namespace\__copy($__bloodpdfEngineM, ($l15 + 616) & 0xFFFFFFFF, $l23, 280);
$l3 = 1;
if (((namespace\__loadI328U($l15 + 852)))) { goto B4327; }
$l3 = (namespace\__loadI328U($l15 + 853));
$t1143 = namespace\__loadI32($l15 + 840);
$l3 = (F1453::run(($l3) ? $l14 : $l9, ($l3) ? $l26 : $l16, $t1143));
B4327:
F147::run($l1, $l22, ($l15 + 616) & 0xFFFFFFFF, $l3, ($l15 + 7256) & 0xFFFFFFFF, ($l15 + 13328) & 0xFFFFFFFF, $l21, $l24, ($l15 + 7344) & 0xFFFFFFFF);
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
$l23 = ($l23 + 4294967016) & 0xFFFFFFFF;
continue 1;
}
B4272:
$l16 = (namespace\__loadI64((($l12 + (((($l24 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B4347; }
$l125 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l51 = ($l21 + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 328))) & 0xFFFFFFFF;
$l86 = (namespace\__loadI64($l51 + 304));
$l37 = ((($l86 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN))) ? $l86 : $l22;
$l32 = (namespace\__loadI32($l15 + 13296));
$l23 = ($l32 + 224) & 0xFFFFFFFF;
$l33 = (namespace\__loadI32($l51 + 296));
$l3 = ($l33 + 224) & 0xFFFFFFFF;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l37 === $l16))) { goto B4367; }
$t1151 = namespace\__loadI32($l23);
$t1152 = namespace\__loadI32($l3);
if ((($t1151 === $t1152))) { goto B4366; }
$l37 = $l16;
B4367:
if (((($l37 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B4377; }
if ((!(($l22 ^ \PHP_INT_MIN) < ($l86 ^ \PHP_INT_MIN)))) { goto B4376; }
B4377:
F162::run($l60, ($l15 + 13327) & 0xFFFFFFFF, $l38, ($l15 + 13328) & 0xFFFFFFFF);
B4376:
$l3 = namespace\__mul32((($l22 & 0xFFFFFFFF)), 280);
$l98 = (namespace\__loadI64($l2 + 32));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l37 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B4388; }
$l23 = ($l32 + $l3) & 0xFFFFFFFF;
$l13 = (namespace\__loadI328U((($l23 + 4294967253) & 0xFFFFFFFF)));
$l16 = (namespace\__loadI64((($l23 + 4294967244) & 0xFFFFFFFF)));
$l25 = (namespace\__loadI32((($l23 + 4294967240) & 0xFFFFFFFF)));
F597::run(($l15 + 128) & 0xFFFFFFFF, ($l15 + 13336) & 0xFFFFFFFF, $l25);
$l26 = (namespace\__loadI64($l15 + 128));
$l26 = ((($l26 & 255) === 0)) ? 0 : ((($l26 >> 32) & 4294967295));
$l31 = ($l23 + 4294967254) & 0xFFFFFFFF;
$l36 = ($l23 + 4294967016) & 0xFFFFFFFF;
$l19 = 1;
$l23 = (namespace\__loadI328U((($l23 + 4294967252) & 0xFFFFFFFF)));
if (($l23 & 1)) { goto B4407; }
$l19 = $l13 & 1;
$l19 = (F1453::run(($l19) ? $l14 : $l9, ($l19) ? $l27 : $l97, $l25));
B4407:
namespace\__copy($__bloodpdfEngineM, ($l15 + 12400) & 0xFFFFFFFF, $l36, 224);
namespace\__storeI328($l15 + 12637, $l13);
namespace\__storeI328($l15 + 12636, $l23);
namespace\__storeI64($l15 + 12628, $l16);
namespace\__storeI32($l15 + 12624, $l25);
namespace\__copy($__bloodpdfEngineM, $l34, $l31, 42);
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
F147::run($l1, $l98, ($l15 + 12400) & 0xFFFFFFFF, ((int)((($l26 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) & $l19, ($l15 + 7256) & 0xFFFFFFFF, ($l15 + 13328) & 0xFFFFFFFF, $l32, $l22, ($l15 + 7344) & 0xFFFFFFFF);
$l3 = ($l3 + 4294967016) & 0xFFFFFFFF;
continue 1;
}
B4388:
namespace\__storeI64($l15 + 13304, $l22);
$l16 = $l24 & 4294967295;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l22 ^ \PHP_INT_MIN) < ($l86 ^ \PHP_INT_MIN)))) { goto B4430; }
$l23 = ($l33 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 240))) & 0xFFFFFFFF;
$l13 = (namespace\__loadI32($l23 + 224));
F597::run(($l15 + 144) & 0xFFFFFFFF, ($l15 + 13464) & 0xFFFFFFFF, $l13);
$l22 = (namespace\__loadI64($l15 + 144));
$l22 = ((($l22 & 255) === 0)) ? $l16 : ((($l22 >> 32) & 4294967295));
$l3 = 1;
if (((namespace\__loadI328U($l23 + 236)))) { goto B4443; }
$l3 = (namespace\__loadI328U($l23 + 237));
$l3 = (F1453::run(($l3) ? $l9 : $l14, ($l3) ? $l97 : $l27, $l13));
B4443:
namespace\__copy($__bloodpdfEngineM, ($l15 + 11696) & 0xFFFFFFFF, $l23, 240);
namespace\f115($l18);
F146::run(($l15 + 11696) & 0xFFFFFFFF, ((int)(($l22 === $l24))) & $l3, ($l15 + 13328) & 0xFFFFFFFF, ($l15 + 13296) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l15 + 13304));
continue 1;
}
B4430:
$t1174 = (namespace\__loadI328U($l51));
if ($t1174 === 0) { goto B4462; } elseif ($t1174 === 1) { goto B4461; } elseif ($t1174 === 2) { goto B4460; } elseif ($t1174 === 3) { goto B4463; } elseif ($t1174 === 4) { goto B4464; } else { goto B4462; }
B4464:
$l25 = (namespace\__loadI32($l51 + 56));
namespace\__copy($__bloodpdfEngineM, ($l15 + 13224) & 0xFFFFFFFF, ($l51 + 64) & 0xFFFFFFFF, 72);
$l3 = (namespace\__loadI32($l51 + 140));
$l13 = (namespace\__loadI32($l51 + 136));
namespace\__copy($__bloodpdfEngineM, ($l15 + 13096) & 0xFFFFFFFF, ($l51 + 168) & 0xFFFFFFFF, 128);
$l23 = ($l51 + 8) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l15 + 13220)))) { goto B4478; }
$l24 = (namespace\__loadI64((($l51 + 160) & 0xFFFFFFFF)));
$t1181 = namespace\__loadI64((($l51 + 152) & 0xFFFFFFFF));
if (((((($l24 < -6917529027641081856)) ? (((($l24 >> 56) & 255)) & 31) : $t1181) !== 0))) { goto B4478; }
$l24 = $l125;
if (((F1245::run($l23)) & 1)) { continue 2; }
B4478:
if ((($l60 === 0))) { goto B4346; }
if ((((namespace\__loadI328U($l15 + 13327)) !== 1))) { goto B4495; }
$l58 = (namespace\__loadF64($l15 + 13248));
$l31 = (namespace\__loadI328U($l51 + 320));
if ((($l31 !== ($l129 & 255)))) { goto B4503; }
if ((($l13 !== $l128))) { goto B4503; }
if ((($l3 === $l126))) { goto B4502; }
B4503:
$l32 = (namespace\__loadI328U($l15 + 13284));
goto B4501;
B4502:
$l32 = (namespace\__loadI328U($l15 + 13284));
if ((((((int)(($l58 == $l84))) | ((int)(($l126 !== 4294967295)))) !== 1))) { goto B4501; }
if (((($l32 & 255) === ($l127 & 255)))) { goto B4346; }
B4501:
$l84 = (namespace\__loadF64($l15 + 13328)) - $l38;
$l38 = $l38 + ((($l84 <= (0.0))) ? $l84 : ((\ceil((($l84 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875)));
namespace\__storeF64($l15 + 13328, $l38);
goto B4494;
B4495:
namespace\__storeI328($l15 + 13327, 1);
$l31 = (namespace\__loadI328U($l51 + 320));
$l32 = (namespace\__loadI328U($l15 + 13284));
$l58 = (namespace\__loadF64($l15 + 13248));
$l38 = (namespace\__loadF64($l15 + 13328));
B4494:
$l128 = $l13;
goto B4345;
B4463:
F162::run($l60, ($l15 + 13327) & 0xFFFFFFFF, $l38, ($l15 + 13328) & 0xFFFFFFFF);
$l24 = $l125;
continue 2;
B4462:
$l24 = (namespace\__loadI64($l51 + 8));
F162::run($l60, ($l15 + 13327) & 0xFFFFFFFF, $l38, ($l15 + 13328) & 0xFFFFFFFF);
if (((($l24 ^ \PHP_INT_MIN) < ($l100 ^ \PHP_INT_MIN)))) { goto B4343; }
namespace\f48(1019665126, 1373);
namespace\__trap();
B4461:
$l24 = (namespace\__loadI64($l51 + 8));
F162::run($l60, ($l15 + 13327) & 0xFFFFFFFF, $l38, ($l15 + 13328) & 0xFFFFFFFF);
if (((($l24 ^ \PHP_INT_MIN) < ($l100 ^ \PHP_INT_MIN)))) { goto B4344; }
namespace\f48(1019665126, 1389);
namespace\__trap();
B4460:
$l58 = (namespace\__loadF64($l51 + 8));
F162::run($l60, ($l15 + 13327) & 0xFFFFFFFF, $l38, ($l15 + 13328) & 0xFFFFFFFF);
$t1207 = namespace\__loadF64($l15 + 13328);
namespace\__storeF64($l15 + 13328, $l58 + $t1207);
$l24 = $l125;
continue 2;
B4366:
$l23 = ($l23 + 280) & 0xFFFFFFFF;
$l3 = ($l3 + 240) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
continue 1;
}
B4347:
namespace\f48(1019665126, 1181);
namespace\__trap();
B4346:
$l32 = $l127;
$l58 = $l84;
$l3 = $l126;
$l31 = $l129;
B4345:
$l19 = (F1440::run($l23));
if ((((namespace\__loadI3216U($l15 + 13272)) === 0))) { goto B4588; }
$l24 = (namespace\__loadI64($l23 + 16));
namespace\__storeI64($l15 + 12992, $l24);
namespace\__storeI64($l15 + 12984, (namespace\__loadI64($l23 + 8)));
namespace\__storeI64($l15 + 12976, (namespace\__loadI64($l23)));
if ((($l24 > 0))) { goto B4599; }
if ((($l24 !== -5764607523034234880))) { goto B4587; }
B4599:
namespace\f115(($l15 + 12976) & 0xFFFFFFFF);
goto B4587;
B4588:
if (((((namespace\__loadI328U($l51 + 320)) & 1) === 0))) { goto B4611; }
if (($l19 & 1)) { goto B4616; }
$l24 = (namespace\__loadI64($l51 + 24));
$t1220 = namespace\__loadI64($l51 + 16);
$l19 = (int)(($l24 < -6917529027641081856));
$l24 = ($l19) ? (((($l24 >> 56) & 255)) & 31) : $t1220;
if ((($l24 !== 1))) { goto B4615; }
$t1222 = namespace\__loadI32($l23);
if ((((namespace\__loadI328U((($l19) ? $l23 : $t1222))) !== 32))) { goto B4615; }
$l24 = (namespace\__loadI64($l23 + 16));
namespace\__storeI64($l15 + 12992, $l24);
namespace\__storeI64($l15 + 12984, (namespace\__loadI64($l23 + 8)));
namespace\__storeI64($l15 + 12976, (namespace\__loadI64($l23)));
if ((($l24 > 0))) { goto B4637; }
if ((($l24 !== -5764607523034234880))) { goto B4587; }
B4637:
namespace\f115(($l15 + 12976) & 0xFFFFFFFF);
goto B4587;
B4616:
$l24 = (namespace\__loadI64($l23 + 16));
namespace\__storeI64($l15 + 12992, $l24);
namespace\__storeI64($l15 + 12984, (namespace\__loadI64($l23 + 8)));
namespace\__storeI64($l15 + 12976, (namespace\__loadI64($l23)));
if ((($l24 > 0))) { goto B4653; }
if ((($l24 !== -5764607523034234880))) { goto B4587; }
B4653:
namespace\f115(($l15 + 12976) & 0xFFFFFFFF);
goto B4587;
B4615:
if ((($l25 < 14))) { goto B4662; }
if ((!namespace\__ltu64(((($l25 + 4294967282) & 0xFFFFFFFF)), $l98))) { goto B4662; }
namespace\__store24($l15 + 13072, 0, 3, 1048865);
$t1237 = namespace\__loadI32($l23);
F88::run(($l15 + 13072) & 0xFFFFFFFF, ($l19) ? $l23 : $t1237, $l24, 2039330253);
namespace\f179(($l15 + 13072) & 0xFFFFFFFF, 1048883, 6, 2039330253);
namespace\__storeI64($l15 + 12992, (namespace\__loadI64($l15 + 13088)));
namespace\__storeI64($l15 + 12984, (namespace\__loadI64($l15 + 13080)));
namespace\__storeI64($l15 + 12976, (namespace\__loadI64($l15 + 13072)));
goto B4587;
B4662:
F1067::run(($l15 + 616) & 0xFFFFFFFF, $l23);
$l26 = (namespace\__loadI64($l15 + 624));
if ((($l26 !== 0))) { goto B4683; }
if (((((int)(((namespace\__loadI64($l15 + 632)) === 0))) === 0))) { goto B4688; }
$l24 = 0;
$l23 = 1098293;
$l16 = 0;
goto B4608;
B4688:
$l16 = 0;
$l23 = 1098293;
$l19 = (namespace\__loadI32($l15 + 616));
$l24 = 0;
goto B4609;
B4683:
namespace\f73(($l15 + 184) & 0xFFFFFFFF, 0, 0, 0, 4, $l26, 0, 523964149);
namespace\__storeI64($l15 + 14016, 0);
namespace\__storeI32($l15 + 14012, 0);
namespace\__storeI64($l15 + 14024, (namespace\__loadI64($l15 + 200)));
namespace\__storeI6432($l15 + 14008, (namespace\__loadI64($l15 + 184)));
$l126 = (namespace\__loadI32($l15 + 616));
$l36 = ($l126 + 4) & 0xFFFFFFFF;
$l33 = ($l126 + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l26 === 0))) { goto B4610; }
$l23 = ($l33 + (((($l26 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l16 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 !== 1))) { goto B4724; }
$l19 = (namespace\__loadI32($l126));
$l16 = 0;
goto B4721;
B4724:
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l19 = (namespace\__loadI32($l23));
$l23 = ($l23 + 4294967292) & 0xFFFFFFFF;
if (((F75::run($l19)) & 1)) { continue 1; }
break;
}
B4721:
$l24 = $l16;
if (((F77::run($l19)) & 1)) { goto B4744; }
$l130 = (F1454::run($l19));
$l24 = $l16;
$l23 = 0;
goto B4743;
B4744:
$l23 = 1;
B4743:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$t1258 = $l23;
if ($t1258 === 0) { goto B4759; } elseif ($t1258 === 1) { goto B4758; } else { goto B4758; }
B4759:
namespace\f128(($l15 + 14008) & 0xFFFFFFFF, $l130);
$l23 = 1;
continue 1;
B4758:
$l23 = ($l36 + (((($l24 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
if (((($l24 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B4770; }
$l26 = $l16;
continue 3;
B4770:
$l130 = (namespace\__loadI32($l23));
$l23 = ($l23 + 4) & 0xFFFFFFFF;
if (((F77::run($l130)) & 1)) { continue 1; }
break;
}
$l23 = 0;
continue 1;
}
break;
}
B4611:
if (($l19 & 1)) { goto B4792; }
$l24 = (namespace\__loadI64($l23 + 16));
namespace\__storeI64($l15 + 12992, $l24);
namespace\__storeI64($l15 + 12984, (namespace\__loadI64($l23 + 8)));
namespace\__storeI64($l15 + 12976, (namespace\__loadI64($l23)));
if ((($l24 > 0))) { goto B4791; }
if ((($l24 === -5764607523034234880))) { goto B4791; }
goto B4587;
B4792:
namespace\__store24($l15 + 13048, 0, 3, 1048879);
$t1269 = namespace\__loadI32($l51 + 8);
$l24 = (namespace\__loadI64($l51 + 24));
$l19 = (int)(($l24 < -6917529027641081856));
$t1271 = namespace\__loadI64($l51 + 16);
F88::run(($l15 + 13048) & 0xFFFFFFFF, ($l19) ? $l23 : $t1269, ($l19) ? (((($l24 >> 56) & 255)) & 31) : $t1271, 2039330253);
namespace\f179(($l15 + 13048) & 0xFFFFFFFF, 1048886, 3, 2039330253);
namespace\__storeI64($l15 + 12992, (namespace\__loadI64($l15 + 13064)));
namespace\__storeI64($l15 + 12984, (namespace\__loadI64($l15 + 13056)));
namespace\__storeI64($l15 + 12976, (namespace\__loadI64($l15 + 13048)));
goto B4587;
B4791:
namespace\f115(($l15 + 12976) & 0xFFFFFFFF);
goto B4587;
B4610:
if ((((namespace\__loadI64($l15 + 632)) === 0))) { goto B4830; }
namespace\f80($l126);
B4830:
$l19 = (namespace\__loadI32($l15 + 14008));
$t1278 = namespace\__loadI64($l15 + 14016);
F1069::run(($l15 + 160) & 0xFFFFFFFF, $l19, $t1278);
$l16 = (namespace\__loadI64($l15 + 176));
$l24 = (namespace\__loadI64($l15 + 168));
$l23 = (namespace\__loadI32($l15 + 160));
if ((((namespace\__loadI64($l15 + 14024)) === 0))) { goto B4608; }
B4609:
namespace\f80($l19);
B4608:
namespace\__storeI32($l15 + 12980, 0);
namespace\__storeI32($l15 + 12976, $l23);
namespace\__storeI64($l15 + 12984, $l24);
namespace\__storeI64($l15 + 12992, $l16);
B4587:
namespace\__storeI64($l15 + 13040, (namespace\__loadI64($l15 + 12992)));
namespace\__storeI64($l15 + 13032, (namespace\__loadI64($l15 + 12984)));
namespace\__storeI64($l15 + 13024, (namespace\__loadI64($l15 + 12976)));
$t1287 = namespace\__loadF64($l15 + 13328);
$t1288 = namespace\__loadI32($l15 + 13296);
$l84 = (F108::run($l1, $l2, $l25, ($l15 + 13024) & 0xFFFFFFFF, ($l51 + 32) & 0xFFFFFFFF, ($l15 + 13224) & 0xFFFFFFFF, $l13, ($l51 + 144) & 0xFFFFFFFF, ($l15 + 13096) & 0xFFFFFFFF, $t1287, ($l15 + 7256) & 0xFFFFFFFF, $t1288, $l22, ($l15 + 7344) & 0xFFFFFFFF, ($l15 + 7368) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l15 + 13040)) < 1))) { goto B4867; }
namespace\f64(($l15 + 13024) & 0xFFFFFFFF);
B4867:
namespace\__storeF64($l15 + 13328, $l84);
$l24 = $l125;
$l127 = $l32;
$l84 = $l58;
$l126 = $l3;
$l129 = $l31;
continue 2;
B4344:
$l24 = (namespace\__loadI64((($l45 + (((($l24 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN)))) { goto B4881; }
$l23 = ($l42 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l23)) !== 3))) { goto B4886; }
$t1296 = namespace\__loadF64($l15 + 13328);
$t1297 = namespace\__loadI32($l15 + 13296);
namespace\__storeF64($l15 + 13328, (F107::run($l1, $l2, $l23, ($l23 + 8) & 0xFFFFFFFF, $t1296, $l65, ($l15 + 7256) & 0xFFFFFFFF, $t1297, $l22, ($l15 + 7344) & 0xFFFFFFFF, ($l15 + 7368) & 0xFFFFFFFF)));
$l24 = $l125;
continue 1;
B4886:
$t1299 = namespace\__loadF64($l15 + 13328);
$t1300 = namespace\__loadF64($l23 + 192);
namespace\__storeF64($l15 + 13328, $l65 + ($t1299 + $t1300));
$l24 = $l125;
continue 1;
B4881:
namespace\f48(1019665126, 1387);
namespace\__trap();
B4343:
$l24 = (namespace\__loadI64((($l45 + (((($l24 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN)))) { goto B4907; }
$t1303 = namespace\__loadF64($l15 + 13328);
$t1304 = namespace\__loadI32($l15 + 13296);
namespace\__storeF64($l15 + 13328, (F105::run($l1, ($l42 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF, $t1303, ($l15 + 7256) & 0xFFFFFFFF, $t1304, $l22, ($l15 + 7344) & 0xFFFFFFFF)));
$l24 = $l125;
continue 1;
B4907:
break;
}
break;
}
namespace\f48(1019665126, 1373);
namespace\__trap();
B4205:
namespace\f48(1019665126, 1117);
namespace\__trap();
B4204:
namespace\f48(1019665126, 1121);
namespace\__trap();
B3483:
$l3 = $l31;
B3482:
$l22 = (namespace\__loadI64($l15 + 13656));
$t1307 = namespace\__loadI64($l15 + 13648);
if (((((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $t1307) === 0))) { goto B4938; }
$l22 = (namespace\__loadI64($l15 + 13752));
if (((($l33 & 1) === 0))) { goto B4937; }
if (((($l3 & 1) === 0))) { goto B4936; }
$l16 = (namespace\__loadI64($l15 + 13632));
$l26 = (namespace\__loadI64($l15 + 13624));
$l23 = (namespace\__loadI32($l15 + 13620));
$l3 = (namespace\__loadI32($l15 + 13616));
goto B4934;
B4938:
if ((((namespace\__loadI64($l15 + 13632)) < 1))) { goto B4960; }
namespace\f64(($l15 + 13616) & 0xFFFFFFFF);
B4960:
if ((($l22 < 1))) { goto B4966; }
namespace\f64(($l15 + 13640) & 0xFFFFFFFF);
B4966:
if ((((namespace\__loadI64($l15 + 13680)) < 1))) { goto B4971; }
namespace\f64(($l15 + 13664) & 0xFFFFFFFF);
B4971:
$t1321 = namespace\__loadI32($l15 + 13744);
$t1322 = namespace\__loadI64($l15 + 13752);
$t1323 = namespace\__loadI64($l15 + 13760);
F1436::run($t1321, $t1322, $t1323);
continue 1;
B4937:
$l3 = 1098293;
$l23 = 0;
$l16 = 0;
if ((((namespace\__loadI64($l15 + 13632)) < 1))) { goto B4935; }
namespace\f64(($l15 + 13616) & 0xFFFFFFFF);
goto B4935;
B4936:
$l3 = 1098293;
$l23 = 0;
$l16 = 0;
if ((((namespace\__loadI64($l15 + 13632)) < 1))) { goto B4935; }
namespace\f64(($l15 + 13616) & 0xFFFFFFFF);
B4935:
$l26 = 0;
B4934:
F109::run($l106, $l25, $l36, $l14, (int)(($l22 !== 0)), $l89, $l38, $l121);
namespace\__storeI64($l105, (namespace\__loadI64($l15 + 13640)));
namespace\__storeI64($l105 + 8, (namespace\__loadI64($l15 + 13648)));
namespace\__storeI64($l105 + 16, (namespace\__loadI64($l15 + 13656)));
namespace\__storeI64($l76, (namespace\__loadI64($l15 + 13712)));
namespace\__storeI64($l76 + 8, (namespace\__loadI64($l15 + 13720)));
namespace\__storeI64($l76 + 16, (namespace\__loadI64($l15 + 13728)));
namespace\__storeI64($l76 + 24, (namespace\__loadI64($l15 + 13736)));
namespace\__storeI328($l15 + 616, 4);
namespace\__storeI32($l15 + 672, $l9);
namespace\__storeI64($l15 + 664, $l16);
namespace\__storeI64($l15 + 656, $l26);
namespace\__storeI32($l15 + 652, $l23);
namespace\__storeI32($l15 + 648, $l3);
$l23 = (namespace\__loadI32($l25 + 316));
namespace\__storeI64($l104, (namespace\__loadI64($l15 + 13688)));
namespace\__storeI64($l104 + 8, (namespace\__loadI64($l15 + 13696)));
namespace\__storeI64($l104 + 14, (namespace\__loadI64($l15 + 13702)));
namespace\__storeI64($l103, (namespace\__loadI64($l15 + 13664)));
namespace\__storeI64($l103 + 8, (namespace\__loadI64($l15 + 13672)));
namespace\__storeI64($l103 + 16, (namespace\__loadI64($l15 + 13680)));
namespace\__storeI3216($l15 + 728, $l12);
namespace\__storeF64($l15 + 720, $l4);
namespace\__storeF64($l15 + 712, $l58);
namespace\__storeI32($l15 + 752, $l51);
namespace\__storeI32($l15 + 756, $l23);
namespace\__storeI328($l15 + 936, $l19);
namespace\__storeI64($l41 + 16, (namespace\__loadI64($l15 + 13760)));
namespace\__storeI64($l41 + 8, (namespace\__loadI64($l15 + 13752)));
namespace\__storeI64($l41, (namespace\__loadI64($l15 + 13744)));
F1449::run(($l15 + 13768) & 0xFFFFFFFF, ($l15 + 616) & 0xFFFFFFFF);
continue 1;
}
B3189:
namespace\__storeI64($l15 + 13832, $l85);
$t1347 = namespace\__loadI32((F1435::run((namespace\__loadI32($l25 + 8)))) + 224);
namespace\f128(($l15 + 13968) & 0xFFFFFFFF, $t1347);
$t1348 = namespace\__loadI32($l25 + 8);
F163::run(($l15 + 616) & 0xFFFFFFFF, $t1348);
F1445::run(($l15 + 13896) & 0xFFFFFFFF, ($l15 + 616) & 0xFFFFFFFF);
F1000::run(($l15 + 13824) & 0xFFFFFFFF, 0);
namespace\__storeI64($l15 + 12808, (namespace\__loadI64($l15 + 13896)));
namespace\__storeI64($l15 + 12816, (namespace\__loadI64($l15 + 13904)));
namespace\__storeI64($l15 + 12824, (namespace\__loadI64($l15 + 13912)));
$l27 = (namespace\__loadI64($l15 + 13928));
F1434::run(($l15 + 12808) & 0xFFFFFFFF);
F1446::run(($l15 + 13920) & 0xFFFFFFFF, ($l15 + 12808) & 0xFFFFFFFF);
$l31 = (namespace\__loadI32($l15 + 13824));
$l28 = (namespace\__loadI64($l15 + 13832));
continue 2;
B3188:
F1448::run(($l15 + 13872) & 0xFFFFFFFF, $l23);
continue 1;
}
break;
}
B3127:
namespace\f45(1019665126, 138);
namespace\__trap();
B2993:
namespace\f45(1019665126, 65);
namespace\__trap();
B2992:
namespace\f45(1019665126, 60);
namespace\__trap();
B2982:
namespace\__storeF64($l15 + 13920, $l7);
namespace\__storeI328($l15 + 13896, 0);
namespace\__storeI64($l15 + 13336, 0);
namespace\__storeI64($l15 + 13344, 0);
namespace\__storeI64($l15 + 13352, 0);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 !== 0))) { goto B5100; }
$l131 = 0.0;
$l132 = ((int)(($l83 > (0.0)))) | ((int)(($l122 > (0.0))));
$l31 = ((int)(($l83 == (0.0)))) & ((int)(($l122 == (0.0))));
$l27 = -1;
$l133 = 4294967295;
$l134 = 0;
$l135 = 0.0;
$l136 = 0.0;
$l137 = 0;
$l19 = 0;
$l138 = 0;
$l139 = 0;
$l140 = 0;
$l88 = $l7;
$l24 = $l99;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l24 ^ \PHP_INT_MIN) < ($l115 ^ \PHP_INT_MIN)))) { goto B5135; }
if ((!(($l24 ^ \PHP_INT_MIN) < ($l100 ^ \PHP_INT_MIN)))) { goto B5138; }
$l22 = (namespace\__loadI64((($l45 + (((($l24 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN)))) { goto B5141; }
$l21 = ($l42 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
$l23 = (namespace\__loadI328U($l21));
$t1361 = ($l23 + 4294967294) & 0xFFFFFFFF;
if ($t1361 === 0) { goto B5132; } elseif ($t1361 === 1) { goto B5133; } elseif ($t1361 === 2) { goto B5147; } elseif ($t1361 === 3) { goto B5147; } elseif ($t1361 === 4) { goto B5131; } elseif ($t1361 === 5) { goto B5148; } elseif ($t1361 === 6) { goto B5134; } elseif ($t1361 === 7) { goto B5147; } else { goto B5146; }
B5148:
F162::run($l31, ($l15 + 13896) & 0xFFFFFFFF, $l88, ($l15 + 13920) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l15 + 13344));
if ((($l22 === 0))) { goto B5120; }
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
namespace\__storeI64($l15 + 13344, $l22);
$l23 = (namespace\__loadI32($l15 + 13336));
namespace\__copy($__bloodpdfEngineM, ($l15 + 616) & 0xFFFFFFFF, ($l23 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 280))) & 0xFFFFFFFF, 280);
$t1365 = namespace\__loadI64($l2 + 32);
F147::run($l1, $t1365, ($l15 + 616) & 0xFFFFFFFF, 1, ($l15 + 7256) & 0xFFFFFFFF, ($l15 + 13920) & 0xFFFFFFFF, $l23, $l22, ($l15 + 7344) & 0xFFFFFFFF);
goto B5120;
B5147:
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
continue 1;
B5146:
$l141 = (int)(($l122 > (0.0)));
if ((($l141 === 0))) { goto B5174; }
if (($l23)) { goto B5174; }
if ((($l27 === -1))) { goto B5174; }
if ((!(($l27 ^ \PHP_INT_MIN) < ($l100 ^ \PHP_INT_MIN)))) { goto B5172; }
$l22 = (namespace\__loadI64((($l45 + (((($l27 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN)))) { goto B5173; }
if (((F154::run(($l42 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF)) & 1)) { goto B5188; }
if (((((F158::run($l21)) & 1) === 0))) { goto B5174; }
B5188:
$t1376 = namespace\__loadF64($l15 + 13920);
namespace\__storeF64($l15 + 13920, $l122 + $t1376);
B5174:
$l38 = (namespace\__loadF64($l15 + 13920));
namespace\__copy($__bloodpdfEngineM, ($l15 + 11696) & 0xFFFFFFFF, ($l21 + 72) & 0xFFFFFFFF, 72);
$l22 = (namespace\__loadI64($l21 + 160));
namespace\__storeI64($l15 + 14024, $l22);
namespace\__storeI64($l15 + 14008, (namespace\__loadI64($l21 + 144)));
namespace\__storeI64($l15 + 14016, (namespace\__loadI64($l21 + 152)));
$l13 = (namespace\__loadI32($l21 + 324));
$l142 = (namespace\__loadI32($l21 + 320));
$l14 = (namespace\__loadI32($l21 + 312));
if ((($l22 > 0))) { goto B5216; }
if ((($l22 !== -5764607523034234880))) { goto B5215; }
B5216:
namespace\f115(($l15 + 14008) & 0xFFFFFFFF);
B5215:
namespace\__storeI64($l15 + 13112, (namespace\__loadI64($l15 + 14024)));
namespace\__storeI64($l15 + 13104, (namespace\__loadI64($l15 + 14016)));
namespace\__storeI64($l15 + 13096, (namespace\__loadI64($l15 + 14008)));
$l143 = (namespace\__loadF64($l21 + 264));
$l32 = (namespace\__loadI328U($l21 + 344));
$l89 = (namespace\__loadF64($l21 + 224));
if ((($l89 > (0.0)))) { goto B5234; }
$l89 = (namespace\__loadF64($l21 + 216));
B5234:
namespace\__storeI64($l63, 0);
namespace\__storeI64($l63 + 8, 0);
$l12 = 0;
namespace\__storeI32($l63 + 16, 0);
namespace\__storeI64($l52, 0);
namespace\__storeI64($l52 + 8, 0);
namespace\__storeI32($l52 + 16, 0);
namespace\__storeI32($l15 + 13224, 1098293);
namespace\__storeI32($l15 + 12936, 1098293);
namespace\__storeI64($l15 + 12896, 0);
namespace\__storeI64($l15 + 12904, 0);
namespace\__storeI64($l15 + 12912, 0);
$l33 = $l32 ^ 1;
$l144 = $l32 & 1;
$l58 = ($l144) ? $l143 : (0.0);
$l36 = 0;
if ((($l23 !== 1))) { goto B5258; }
$l36 = 0;
if ((($l24 !== $l99))) { goto B5258; }
$l36 = 0;
if (((($l31 & $l33) === 0))) { goto B5258; }
$t1397 = namespace\__loadI328U($l15 + 11755);
$l36 = 44 >> ($t1397 & 31);
B5258:
$l121 = $l38 + $l58;
$l8 = 0.0;
$l129 = ((int)(($l83 > (0.0)))) & $l32;
$l128 = (namespace\__loadI3216U($l15 + 11744)) & 65535;
$l145 = $l32 & ((int)(($l128 === 0)));
$l146 = $l145 & $l132;
$l147 = 0.0;
$l87 = $l38;
$l22 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l127 = (int)(($l83 > (0.0)));
$l9 = ($l127 ^ 1) & ($l12 ^ 1);
$l86 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l84 = $l38;
$l58 = $l87;
$l27 = $l22;
$l22 = $l24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = $l143 + $l58;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l24 = (namespace\__loadI64($l15 + 13240));
$t1400 = namespace\__loadI64($l15 + 13232);
$l24 = (($l24 < -6917529027641081856)) ? (((($l24 >> 56) & 255)) & 31) : $t1400;
$l126 = $l9 | ((int)(($l24 === 0)));
$l51 = (int)((($l24 | $l86) === 0));
$l60 = ($l33 | $l51) & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l38 = $l84;
$l87 = $l58;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l26 = ((($l100 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN))) ? $l22 : $l100;
$l16 = ((($l115 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN))) ? $l22 : $l115;
$l23 = ($l45 + (((($l22 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 !== $l22))) { goto B5319; }
$l22 = $l16;
goto B5130;
B5319:
if ((($l26 === $l22))) { goto B5316; }
$l24 = (namespace\__loadI64($l23));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN)))) { goto B5315; }
$l3 = ($l42 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
$l25 = (namespace\__loadI328U($l3));
if ((($l25 !== 5))) { goto B5331; }
$l23 = ($l23 + 8) & 0xFFFFFFFF;
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
continue 1;
B5331:
break;
}
if (($l51)) { goto B5343; }
if (($l128)) { goto B5130; }
if (((namespace\__loadI328U($l3 + 345)))) { goto B5130; }
if (((namespace\__loadI328U($l21 + 345)))) { goto B5130; }
B5343:
if (((((F160::run($l3, $l21)) & 1) === 0))) { goto B5130; }
if (($l60)) { goto B5358; }
if ((((namespace\__loadF64($l3 + 264)) > (0.0)))) { goto B5130; }
B5358:
if (((($l36 & 1) === 0))) { goto B5365; }
if ((($l25 !== 1))) { goto B5130; }
goto B5312;
B5365:
$t1420 = $l25;
if ($t1420 === 0) { goto B5373; } elseif ($t1420 === 1) { goto B5312; } elseif ($t1420 === 2) { goto B5130; } elseif ($t1420 === 3) { goto B5130; } elseif ($t1420 === 4) { goto B5130; } elseif ($t1420 === 5) { goto B5372; } else { goto B5130; }
B5373:
if ((($l141 === 0))) { goto B5377; }
if (($l51)) { goto B5377; }
if ((($l27 === -1))) { goto B5377; }
if ((!(($l27 ^ \PHP_INT_MIN) < ($l100 ^ \PHP_INT_MIN)))) { goto B5314; }
$l24 = (namespace\__loadI64((($l45 + (((($l27 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN)))) { goto B5313; }
if (((F154::run(($l42 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF)) & 1)) { goto B5390; }
if (((((F158::run($l3)) & 1) === 0))) { goto B5377; }
B5390:
if ((($l145 === 0))) { goto B5130; }
$l121 = $l122 + $l121;
B5377:
$l51 = ($l3 + 184) & 0xFFFFFFFF;
$l24 = (namespace\__loadI64($l51));
$l60 = ($l3 + 176) & 0xFFFFFFFF;
$t1433 = namespace\__loadI64($l60);
if (((((($l24 < -6917529027641081856)) ? (((($l24 >> 56) & 255)) & 31) : $t1433) === 0))) { goto B5402; }
$l24 = (namespace\__loadI64($l15 + 13240));
$t1436 = namespace\__loadI64($l15 + 13232);
if (((((int)((((($l24 < -6917529027641081856)) ? (((($l24 >> 56) & 255)) & 31) : $t1436) === 0))) | $l12) & 1)) { goto B5402; }
$l12 = 0;
goto B5130;
B5402:
$l25 = ($l3 + 8) & 0xFFFFFFFF;
$l23 = ($l3 + 168) & 0xFFFFFFFF;
if (($l146)) { goto B5422; }
$t1439 = namespace\__loadI32($l3 + 8);
$l24 = (namespace\__loadI64($l3 + 24));
$l9 = (int)(($l24 < -6917529027641081856));
$l126 = ($l9) ? $l25 : $t1439;
$t1441 = namespace\__loadI64($l3 + 16);
$l16 = ($l9) ? (((($l24 >> 56) & 255)) & 31) : $t1441;
F88::run(($l15 + 13224) & 0xFFFFFFFF, $l126, $l16, 2993177813);
$l24 = (namespace\__loadI64($l51));
$t1443 = namespace\__loadI64($l60);
$l25 = (int)(($l24 < -6917529027641081856));
$l24 = ($l25) ? (((($l24 >> 56) & 255)) & 31) : $t1443;
if (((((int)(($l24 === 0))) === 0))) { goto B5421; }
F88::run(($l15 + 12936) & 0xFFFFFFFF, $l126, $l16, 2993177813);
goto B5420;
B5422:
namespace\__storeI64($l111 + 16, (namespace\__loadI64($l25 + 16)));
namespace\__storeI64($l111 + 8, (namespace\__loadI64($l25 + 8)));
namespace\__storeI64($l111, (namespace\__loadI64($l25)));
$l24 = (namespace\__loadI64($l15 + 13488));
if ((($l24 > 0))) { goto B5450; }
if ((($l24 !== -5764607523034234880))) { goto B5449; }
B5450:
namespace\f115($l111);
B5449:
namespace\__storeI64($l110 + 16, (namespace\__loadI64($l23 + 16)));
namespace\__storeI64($l110 + 8, (namespace\__loadI64($l23 + 8)));
namespace\__storeI64($l110, (namespace\__loadI64($l23)));
$l24 = (namespace\__loadI64($l15 + 13512));
if ((($l24 > 0))) { goto B5467; }
if ((($l24 !== -5764607523034234880))) { goto B5466; }
B5467:
namespace\f115($l110);
B5466:
namespace\__storeF64($l15 + 13464, $l121);
$t1457 = namespace\f69(($l15 + 12896) & 0xFFFFFFFF, 56, 2993177813);
namespace\__copy($__bloodpdfEngineM, $t1457, ($l15 + 13464) & 0xFFFFFFFF, 56);
$t1458 = namespace\__loadF64($l3 + 192);
$l121 = $l121 + $t1458;
$l8 = $l121 - ($l143 + $l87);
$l24 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l86 = (namespace\__loadI64($l15 + 12904));
$l58 = (namespace\__loadF64($l3 + 272));
if (((((int)(($l58 > (0.0)))) === 0))) { continue 5; }
$l147 = $l58;
$l27 = $l22;
$l22 = $l24;
goto B5130;
B5421:
$t1462 = namespace\__loadI32($l23);
F88::run(($l15 + 12936) & 0xFFFFFFFF, ($l25) ? $l23 : $t1462, $l24, 2993177813);
$l12 = 1;
B5420:
$l24 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$t1463 = namespace\__loadF64($l3 + 192);
$l8 = $l8 + $t1463;
$l84 = (namespace\__loadF64($l3 + 272));
if (($l144)) { goto B5504; }
$l147 = (($l84 > (0.0))) ? $l84 : $l147;
continue 6;
B5504:
if (((((int)(($l84 > (0.0)))) === 0))) { continue 6; }
namespace\__storeF64($l15 + 13920, $l38);
$l27 = $l22;
goto B5129;
B5372:
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l84 = $l38;
$l58 = $l87;
continue 4;
B5316:
namespace\f48(1496588906, 329);
namespace\__trap();
B5315:
namespace\f48(1496588906, 327);
namespace\__trap();
B5314:
namespace\f48(1496588906, 428);
namespace\__trap();
B5313:
namespace\f48(1496588906, 428);
namespace\__trap();
B5312:
if ((($l129 === 0))) { goto B5533; }
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$t1468 = namespace\__loadF64($l3 + 192);
$l121 = $l83 + ($l121 + $t1468);
$l8 = $l121 - $l4;
$l27 = -1;
$l68 = (namespace\__loadF64($l3 + 272));
if (((((int)(($l68 > (0.0)))) === 0))) { continue 2; }
$l38 = $l84;
$l87 = $l58;
$l147 = $l68;
goto B5130;
B5533:
if (($l126)) { goto B5550; }
$l27 = -1;
goto B5130;
B5550:
if ((($l127 === 0))) { goto B5556; }
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l27 = -1;
$t1473 = namespace\__loadF64($l3 + 192);
$l38 = $l83 + ($l38 + $t1473);
$l87 = $l38;
continue 1;
B5556:
break;
}
break;
}
$t1474 = namespace\__loadI32($l3 + 8);
$l24 = (namespace\__loadI64($l3 + 24));
$l23 = (int)(($l24 < -6917529027641081856));
$l25 = ($l23) ? (($l3 + 8) & 0xFFFFFFFF) : $t1474;
$t1476 = namespace\__loadI64($l3 + 16);
$l24 = ($l23) ? (((($l24 >> 56) & 255)) & 31) : $t1476;
F88::run(($l15 + 13224) & 0xFFFFFFFF, $l25, $l24, 2993177813);
F88::run(($l15 + 12936) & 0xFFFFFFFF, $l25, $l24, 2993177813);
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$t1477 = namespace\__loadF64($l3 + 192);
$l8 = $l8 + $t1477;
$l68 = (namespace\__loadF64($l3 + 272));
if (($l144)) { goto B5584; }
$l147 = (($l68 > (0.0))) ? $l68 : $l147;
$l27 = -1;
continue 1;
B5584:
$l27 = -1;
if (((((int)(($l68 > (0.0)))) === 0))) { continue 1; }
break;
}
break;
}
break;
}
break;
}
$l38 = $l84;
$l87 = $l58;
$l147 = $l68;
goto B5130;
B5173:
namespace\f48(1496588906, 228);
namespace\__trap();
B5172:
namespace\f48(1496588906, 228);
namespace\__trap();
B5141:
namespace\f48(1496588906, 62);
namespace\__trap();
B5138:
namespace\f48(1496588906, 64);
namespace\__trap();
B5135:
F162::run($l31, ($l15 + 13896) & 0xFFFFFFFF, $l88, ($l15 + 13920) & 0xFFFFFFFF);
$l24 = (namespace\__loadI64($l15 + 13344));
$l22 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
$l3 = (namespace\__loadI32($l15 + 13336));
$l23 = ((($l3 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 280))) & 0xFFFFFFFF) + 4294967016) & 0xFFFFFFFF;
$l24 = (namespace\__loadI64($l2 + 32));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === -1))) { goto B5628; }
namespace\__copy($__bloodpdfEngineM, ($l15 + 12400) & 0xFFFFFFFF, $l23, 280);
$t1485 = namespace\__loadI328U($l15 + 12636);
F147::run($l1, $l24, ($l15 + 12400) & 0xFFFFFFFF, $t1485, ($l15 + 7256) & 0xFFFFFFFF, ($l15 + 13920) & 0xFFFFFFFF, $l3, $l22, ($l15 + 7344) & 0xFFFFFFFF);
$l23 = ($l23 + 4294967016) & 0xFFFFFFFF;
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
continue 1;
}
B5628:
$t1486 = namespace\__loadI64($l15 + 13352);
F1452::run($l3, 0, $t1486);
$l38 = (namespace\__loadF64($l15 + 13920));
goto B2981;
B5134:
F162::run($l31, ($l15 + 13896) & 0xFFFFFFFF, $l88, ($l15 + 13920) & 0xFFFFFFFF);
$t1488 = namespace\__loadF64($l15 + 13920);
$t1489 = namespace\__loadI32($l15 + 13336);
$t1490 = namespace\__loadI64($l15 + 13344);
namespace\__storeF64($l15 + 13920, (F105::run($l1, $l21, $t1488, ($l15 + 7256) & 0xFFFFFFFF, $t1489, $t1490, ($l15 + 7344) & 0xFFFFFFFF)));
goto B5125;
B5133:
F162::run($l31, ($l15 + 13896) & 0xFFFFFFFF, $l88, ($l15 + 13920) & 0xFFFFFFFF);
$t1492 = namespace\__loadF64($l15 + 13920);
$t1493 = namespace\__loadI32($l15 + 13336);
$t1494 = namespace\__loadI64($l15 + 13344);
namespace\__storeF64($l15 + 13920, (F107::run($l1, $l2, $l21, ($l21 + 8) & 0xFFFFFFFF, $t1492, $l65, ($l15 + 7256) & 0xFFFFFFFF, $t1493, $t1494, ($l15 + 7344) & 0xFFFFFFFF, ($l15 + 7368) & 0xFFFFFFFF)));
goto B5125;
B5132:
F162::run($l31, ($l15 + 13896) & 0xFFFFFFFF, $l88, ($l15 + 13920) & 0xFFFFFFFF);
$t1496 = namespace\__loadF64($l15 + 13920);
$t1497 = namespace\__loadF64($l21 + 192);
namespace\__storeF64($l15 + 13920, $t1496 + $t1497);
goto B5125;
B5131:
F162::run($l31, ($l15 + 13896) & 0xFFFFFFFF, $l88, ($l15 + 13920) & 0xFFFFFFFF);
$t1498 = namespace\__loadI32($l21 + 8);
F163::run(($l15 + 12400) & 0xFFFFFFFF, $t1498);
F146::run(($l15 + 12400) & 0xFFFFFFFF, 1, ($l15 + 13920) & 0xFFFFFFFF, ($l15 + 13336) & 0xFFFFFFFF);
goto B5120;
B5130:
namespace\__storeF64($l15 + 13920, $l38);
if (((((int)(($l86 === 0))) === 0))) { goto B5128; }
$l24 = $l22;
$l84 = $l147;
B5129:
$t1500 = namespace\__loadI32($l15 + 12896);
$t1501 = namespace\__loadI64($l15 + 12912);
F1455::run($t1500, 0, $t1501);
$l22 = (namespace\__loadI64($l15 + 13240));
$t1503 = namespace\__loadI64($l15 + 13232);
if (((((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $t1503) === 0))) { goto B5126; }
if (($l31)) { goto B5127; }
goto B5122;
B5128:
if ((((namespace\__loadI64($l15 + 12952)) < 1))) { goto B5693; }
namespace\f64(($l15 + 12936) & 0xFFFFFFFF);
B5693:
if ((((namespace\__loadI64($l15 + 13240)) < 1))) { goto B5699; }
namespace\f64(($l15 + 13224) & 0xFFFFFFFF);
B5699:
$l84 = (namespace\__loadF64($l15 + 11720));
$l68 = (F110::run($l2, $l13, $l84));
$l38 = (F111::run($l2, $l13, $l84));
$t1513 = namespace\__loadI64($l2 + 32);
$l98 = (($l13 + 4294967282) & 0xFFFFFFFF);
$l70 = -$l38;
$t1514 = namespace\__loadF64($l21 + 216);
$t1515 = namespace\__loadF64($l21 + 232);
$t1516 = namespace\__loadF64($l21 + 240);
$t1517 = namespace\__loadF64($l21 + 248);
$t1518 = namespace\__loadF64($l21 + 256);
$t1519 = F112::run(((int)(($l13 > 13))) & ((int)((($l98 ^ \PHP_INT_MIN) < ($t1513 ^ \PHP_INT_MIN)))), ($l15 + 11696) & 0xFFFFFFFF, $l68, $l70, $t1514, $l89, $t1515, $t1516, $t1517, $t1518, ($l15 + 7256) & 0xFFFFFFFF);
$t1520 = namespace\__loadF64($l21 + 304);
$l89 = ($t1519 + $l123) + $t1520;
$l36 = ((((($l86 ^ \PHP_INT_MIN) < (65535 ^ \PHP_INT_MIN))) ? $l86 : 65535) & 0xFFFFFFFF);
$l58 = (namespace\__loadF64($l21 + 296));
$l33 = (namespace\__loadI32($l1 + 2992));
$l16 = 0;
$l3 = 0;
$l19 = (namespace\__loadI328U($l15 + 11754));
$l32 = (namespace\__loadI328U($l15 + 11753));
$l121 = (namespace\__loadF64($l15 + 11736));
$l4 = (namespace\__loadF64($l15 + 11728));
$l97 = (namespace\__loadI64($l15 + 12912));
$l25 = (namespace\__loadI32($l15 + 12896));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l86 === $l16))) { goto B5746; }
$l23 = ($l25 + $l3) & 0xFFFFFFFF;
$l38 = (namespace\__loadF64($l23));
$l29 = (namespace\__loadI64((($l23 + 32) & 0xFFFFFFFF)));
$l26 = (namespace\__loadI64((($l23 + 40) & 0xFFFFFFFF)));
$l24 = (namespace\__loadI64((($l23 + 48) & 0xFFFFFFFF)));
$l35 = (namespace\__loadI64((($l23 + 8) & 0xFFFFFFFF)));
$l37 = (namespace\__loadI64((($l23 + 16) & 0xFFFFFFFF)));
namespace\__storeI64($l15 + 12872, (namespace\__loadI64((($l23 + 24) & 0xFFFFFFFF))));
namespace\__storeI64($l15 + 12864, $l37);
namespace\__storeI64($l15 + 12856, $l35);
namespace\__storeI64($l15 + 13728, $l24);
namespace\__storeI64($l15 + 13720, $l26);
namespace\__storeI64($l15 + 13712, $l29);
$l23 = (F121::run($l2, $l40, $l13, ($l15 + 12856) & 0xFFFFFFFF, $l84, $l48, $l38 + $l58, $l89, $l4, $l121, 1, $l32, $l19, 0));
if ((((namespace\__loadI64($l15 + 12872)) < 1))) { goto B5771; }
namespace\f64(($l15 + 12856) & 0xFFFFFFFF);
B5771:
$t1540 = namespace\__loadI32($l21 + 328);
F102::run($l40, $l23, $t1540);
if (((((($l24 < -6917529027641081856)) ? (((($l24 >> 56) & 255)) & 31) : $l26) === 0))) { goto B5745; }
if ((($l13 < 14))) { goto B5781; }
$t1543 = namespace\__loadI64($l2 + 32);
if ((!(($l98 ^ \PHP_INT_MIN) < ($t1543 ^ \PHP_INT_MIN)))) { goto B5781; }
F124::run($l40, $l23, ($l15 + 13712) & 0xFFFFFFFF);
if ((($l24 >= 1))) { goto B5744; }
goto B5743;
B5781:
if ((($l24 < 1))) { goto B5743; }
goto B5744;
B5746:
$l24 = (namespace\__loadI64(0 + 1299352));
$l16 = $l24 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l16 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1)))) | ($l24 & -4294967296));
F1455::run($l25, ($l25) ? ((($l97 === 0)) ? $l86 : 0) : $l86, $l97);
namespace\__storeI6432(0 + 1299352, $l24);
$l84 = $l87 + $l58;
$l58 = ($l143 + $l87) + $l58;
$l38 = ($l143 + $l8) + $l147;
$l121 = (namespace\__loadF64($l21 + 288));
$l4 = (namespace\__loadF64($l21 + 280));
$l24 = (namespace\__loadI64($l15 + 13344));
if ((($l24 === 0))) { goto B5811; }
$t1552 = namespace\__loadI32($l15 + 13336);
F127::run($l1, $l14, ($l15 + 13096) & 0xFFFFFFFF, $l84, $l58, $l89, $l68, $l70, $l4, $l121, $l38, $l8, $l33, $l36, $l6, ((($t1552 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 280))) & 0xFFFFFFFF) + 4294967256) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l15 + 13112)) >= 1))) { goto B5810; }
goto B5809;
B5811:
F127::run($l1, $l14, ($l15 + 13096) & 0xFFFFFFFF, $l84, $l58, $l89, $l68, $l70, $l4, $l121, $l38, $l8, $l33, $l36, $l6, ($l15 + 7344) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l15 + 13112)) < 1))) { goto B5809; }
B5810:
namespace\f64(($l15 + 13096) & 0xFFFFFFFF);
B5809:
namespace\__storeF64($l15 + 13920, $l87 + $l38);
$l19 = 0;
$l24 = $l22;
continue 2;
B5745:
if ((($l24 < 1))) { goto B5743; }
B5744:
namespace\f64(($l15 + 13712) & 0xFFFFFFFF);
B5743:
$l3 = ($l3 + 56) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
if ((($l16 !== 65536))) { continue 1; }
break;
}
namespace\f45(1496588906, 792);
namespace\__trap();
B5127:
$l58 = (namespace\__loadF64($l15 + 11720));
if ((((($l19 & $l33) & 1) === 0))) { goto B5851; }
if ((((($l36 ^ 1) & 1) === 0))) { goto B5851; }
if ((($l13 !== $l134))) { goto B5851; }
if ((($l58 != $l136))) { goto B5851; }
if ((((namespace\__loadF64($l15 + 11728)) != $l135))) { goto B5851; }
if (($l128)) { goto B5851; }
F155::run(($l15 + 13968) & 0xFFFFFFFF, ($l15 + 13224) & 0xFFFFFFFF, 0);
$t1567 = namespace\__loadI32($l15 + 13968);
$l89 = (F90::run($l2, $l134, $l137, $t1567, $l58));
if (((((int)(((\abs($l89)) > (1.0E-6)))) === 0))) { goto B5851; }
$l38 = $l89 + $l38;
$l87 = $l38;
B5851:
$l23 = (namespace\__loadI32($l21 + 316));
if ((((namespace\__loadI328U($l15 + 13896)) !== 1))) { goto B5877; }
if ((($l14 !== $l140))) { goto B5883; }
if ((($l23 !== $l133))) { goto B5883; }
if ((($l142 === $l139))) { goto B5882; }
B5883:
$l3 = (namespace\__loadI328U($l15 + 11756));
goto B5881;
B5882:
$l3 = (namespace\__loadI328U($l15 + 11756));
if ((((((int)(($l23 !== 4294967295))) | ((int)(($l58 == $l131)))) !== 1))) { goto B5881; }
if (((($l3 & 255) === ($l138 & 255)))) { goto B5122; }
B5881:
$l38 = $l38 - $l88;
$l87 = $l88 + ((($l38 <= (0.0))) ? $l38 : ((\ceil((($l38 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875)));
namespace\__storeF64($l15 + 13920, $l87);
goto B5876;
B5877:
namespace\__storeI328($l15 + 13896, 1);
$l3 = (namespace\__loadI328U($l15 + 11756));
B5876:
$l139 = $l142;
$l140 = $l14;
$l88 = $l87;
goto B5121;
B5126:
if ((((namespace\__loadI64($l15 + 12952)) < 1))) { goto B5916; }
namespace\f64(($l15 + 12936) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l15 + 13240));
B5916:
if ((($l22 < 1))) { goto B5924; }
namespace\f64(($l15 + 13224) & 0xFFFFFFFF);
B5924:
if ((((namespace\__loadI64($l15 + 13112)) < 1))) { goto B5929; }
namespace\f64(($l15 + 13096) & 0xFFFFFFFF);
B5929:
if ((!(($l24 ^ \PHP_INT_MIN) < ($l115 ^ \PHP_INT_MIN)))) { continue 1; }
if ((!(($l24 ^ \PHP_INT_MIN) < ($l100 ^ \PHP_INT_MIN)))) { goto B5124; }
$l22 = (namespace\__loadI64((($l45 + (((($l24 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN)))) { goto B5123; }
$l23 = ($l42 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l23)) !== 1))) { continue 1; }
$t1593 = namespace\__loadF64($l23 + 192);
namespace\__storeF64($l15 + 13920, $l83 + ($l38 + $t1593));
B5125:
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l19 = 0;
$l27 = -1;
continue 1;
B5124:
namespace\f48(1496588906, 1159);
namespace\__trap();
B5123:
namespace\f48(1496588906, 1156);
namespace\__trap();
B5122:
$l3 = $l138;
$l58 = $l131;
$l23 = $l133;
B5121:
$l22 = (namespace\__loadI64($l15 + 13344));
F109::run(($l15 + 12048) & 0xFFFFFFFF, $l21, $l32, $l142, (int)(($l22 !== 0)), $l143, $l84, $l8);
if (((($l12 & 1) === 0))) { goto B5969; }
$l16 = (namespace\__loadI64($l15 + 12952));
namespace\__storeI64($l15 + 12792, $l16);
namespace\__storeI64($l15 + 12784, (namespace\__loadI64($l15 + 12944)));
namespace\__storeI64($l15 + 12776, (namespace\__loadI64($l15 + 12936)));
if ((($l16 > 0))) { goto B5980; }
if ((($l16 !== -5764607523034234880))) { goto B5979; }
B5980:
namespace\f115(($l15 + 12776) & 0xFFFFFFFF);
B5979:
if ((((namespace\__loadI64($l15 + 12952)) < 1))) { goto B5988; }
namespace\f64(($l15 + 12936) & 0xFFFFFFFF);
B5988:
$l16 = (namespace\__loadI64($l15 + 12792));
goto B5968;
B5969:
if ((((namespace\__loadI64($l15 + 12952)) < 1))) { goto B5998; }
namespace\f64(($l15 + 12936) & 0xFFFFFFFF);
B5998:
$l16 = 0;
namespace\__storeI64($l109, 0);
namespace\__storeI64($l109 + 8, 0);
namespace\__storeI32($l109 + 16, 0);
namespace\__storeI32($l15 + 12776, 1098293);
B5968:
$t1606 = namespace\__loadI32($l15 + 13336);
$l38 = (F108::run($l1, $l2, $l13, ($l15 + 13224) & 0xFFFFFFFF, ($l15 + 12776) & 0xFFFFFFFF, ($l15 + 11696) & 0xFFFFFFFF, $l14, ($l15 + 13096) & 0xFFFFFFFF, ($l15 + 12048) & 0xFFFFFFFF, $l87, ($l15 + 7256) & 0xFFFFFFFF, $t1606, $l22, ($l15 + 7344) & 0xFFFFFFFF, ($l15 + 7368) & 0xFFFFFFFF));
if ((($l16 < 1))) { goto B6013; }
namespace\f64(($l15 + 12776) & 0xFFFFFFFF);
B6013:
if ((((namespace\__loadI64($l15 + 13112)) < 1))) { goto B6018; }
namespace\f64(($l15 + 13096) & 0xFFFFFFFF);
B6018:
namespace\__storeF64($l15 + 13920, $l38);
if (((($l36 & 1) === 0))) { goto B6026; }
if ((((namespace\__loadI64($l15 + 13240)) < 1))) { goto B6029; }
namespace\f64(($l15 + 13224) & 0xFFFFFFFF);
B6029:
$l19 = 0;
namespace\__storeI328($l15 + 13896, 0);
$l38 = $l38 - $l87;
namespace\__storeF64($l15 + 13920, $l87 + ((($l38 <= (0.0))) ? $l38 : ((\ceil((($l38 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875))));
goto B6025;
B6026:
if (($l144)) { goto B6042; }
if ((($l128 === 0))) { goto B6041; }
$l19 = 0;
$l138 = $l3;
$l131 = $l58;
$l133 = $l23;
if ((((namespace\__loadI64($l15 + 13240)) < 1))) { continue 1; }
namespace\f64(($l15 + 13224) & 0xFFFFFFFF);
goto B6025;
B6042:
$l19 = 0;
$l138 = $l3;
$l131 = $l58;
$l133 = $l23;
if ((((namespace\__loadI64($l15 + 13240)) < 1))) { continue 1; }
namespace\f64(($l15 + 13224) & 0xFFFFFFFF);
goto B6025;
B6041:
$l16 = (namespace\__loadI64($l15 + 13240));
$l26 = (namespace\__loadI64($l15 + 13232));
if (((((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $l26) === 0))) { goto B6068; }
$l22 = 0;
$l137 = 0;
goto B6067;
B6068:
$l19 = 0;
$l138 = $l3;
$l131 = $l58;
$l133 = $l23;
if ((($l16 < 1))) { continue 1; }
namespace\f64(($l15 + 13224) & 0xFFFFFFFF);
goto B6025;
B6067:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!namespace\__ltu64($l22, ((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $l26)))) { goto B6088; }
F155::run(($l15 + 13944) & 0xFFFFFFFF, ($l15 + 13224) & 0xFFFFFFFF, $l22);
$t1625 = namespace\__loadI64($l15 + 13952);
$l29 = (\is_int($v64 = $l22 + $t1625) ? $v64 : namespace\__add64($l22, $t1625));
if (((($l29 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B6094; }
$l16 = (namespace\__loadI64($l15 + 13240));
$l26 = (namespace\__loadI64($l15 + 13232));
$l137 = (namespace\__loadI32($l15 + 13944));
$l22 = $l29;
continue 1;
B6094:
break;
}
namespace\f45(1496588906, 1123);
namespace\__trap();
B6088:
if ((($l16 < 1))) { goto B6113; }
namespace\f64(($l15 + 13224) & 0xFFFFFFFF);
B6113:
$l19 = (int)(($l137 !== 0));
$l135 = (namespace\__loadF64($l15 + 11728));
$l136 = (namespace\__loadF64($l15 + 11720));
$l134 = $l13;
B6025:
$l138 = $l3;
$l131 = $l58;
$l133 = $l23;
continue 1;
B5120:
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l19 = 0;
continue 1;
}
B5100:
namespace\__copy($__bloodpdfEngineM, ($l15 + 616) & 0xFFFFFFFF, $l23, 240);
namespace\f115($l47);
$t1633 = namespace\__loadI328U((($l23 + 236) & 0xFFFFFFFF));
F146::run(($l15 + 616) & 0xFFFFFFFF, $t1633, ($l15 + 13920) & 0xFFFFFFFF, ($l15 + 13336) & 0xFFFFFFFF);
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l23 = ($l23 + 240) & 0xFFFFFFFF;
continue 1;
}
B2981:
if (($l120 | ((int)(($l79 !== 0))))) { goto B6152; }
$l22 = (namespace\__loadI64($l15 + 7376));
$t1636 = namespace\__loadI64($l15 + 7352);
if (((($l22 | $t1636) === 0))) { goto B6152; }
if (($l20 & ((int)(($l117 > $l118))))) { goto B6160; }
if (((((($l75 + 4294967295) & 0xFFFFFFFF) & 255) > 1))) { goto B6152; }
B6160:
$l58 = $l38 - $l7;
if ((($l119 === 0))) { goto B6169; }
if ((($l58 > $l118))) { goto B6168; }
B6169:
$l84 = (F1456::run($l66, $l118, $l58, $l75));
goto B6167;
B6168:
$l84 = $l114 + ($l118 - $l58);
B6167:
if (((((int)(($l58 > (0.0)))) === 0))) { goto B6152; }
$l38 = $l84 - $l7;
if (((((int)(((\abs($l38)) > (1.0E-5)))) === 0))) { goto B6152; }
$l23 = (namespace\__loadI32($l15 + 7368));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === 0))) { goto B6188; }
$t1647 = namespace\__loadI6432U($l23);
F694::run($l40, $t1647, $l38, 0.0);
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l23 = ($l23 + 4) & 0xFFFFFFFF;
continue 1;
}
B6188:
$l22 = 0;
$l23 = 0;
$l21 = (namespace\__loadI32($l15 + 7348));
$l16 = (namespace\__loadI64($l15 + 7360));
$l26 = (namespace\__loadI64($l15 + 7352));
$l24 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l26 === $l22))) { goto B6209; }
if ((!(($l22 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B6151; }
$l3 = (namespace\__loadI32($l15 + 7344));
if ((($l16 !== 0))) { goto B6218; }
namespace\__storeI64($l15 + 632, 0);
namespace\__storeI64($l15 + 624, $l24);
$l21 = 0;
namespace\__storeI32($l15 + 620, 0);
namespace\__storeI32($l15 + 616, $l3);
namespace\f528(($l15 + 616) & 0xFFFFFFFF, $l24, $l24, 1016962267);
$l3 = (namespace\__loadI32($l15 + 616));
namespace\__storeI32($l15 + 7344, $l3);
$l16 = (namespace\__loadI64($l15 + 632));
$l24 = (namespace\__loadI64($l15 + 624));
B6218:
F612::run(($l3 + $l23) & 0xFFFFFFFF, $l38, 0.0, $l40, $l56);
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l23 = ($l23 + 112) & 0xFFFFFFFF;
continue 1;
}
B6209:
namespace\__storeI64($l15 + 7360, $l16);
namespace\__storeI64($l15 + 7352, $l24);
namespace\__storeI32($l15 + 7348, $l21);
$l7 = $l84;
$l117 = $l58;
B6152:
if (($l44)) { goto B6248; }
if (((($l11 & ((int)(($l117 > ($l118 + (0.01)))))) !== 1))) { goto B6247; }
B6248:
$t1660 = namespace\__loadI64($l1 + 736);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t1660 ^ \PHP_INT_MIN)))) { goto B6150; }
$t1662 = namespace\__loadI32($l1 + 728);
namespace\__copy($__bloodpdfEngineM, ($l15 + 616) & 0xFFFFFFFF, ($t1662 + ((($l10 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3152);
F130::run(($l15 + 616) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l15 + 3968) & 0xFFFFFFFF, ($l15 + 616) & 0xFFFFFFFF, 3152);
$l23 = (F1457::run($l2, $l57));
namespace\__store24($l15 + 12400, 0, 3, $l23);
$l83 = (namespace\__loadF64($l15 + 6800));
$l88 = (namespace\__loadF64($l15 + 6816));
$l13 = (namespace\__loadI328U($l15 + 7094));
$l20 = (namespace\__loadI328U($l15 + 7095));
$l4 = (F1250::run($l2, $l57, ($l15 + 12400) & 0xFFFFFFFF, $l83, $l88, $l13, $l20));
$l87 = (namespace\__loadF64($l15 + 6824));
if (($l119)) { goto B6281; }
$l38 = $l118 - $l4;
if (((((int)(($l38 >= (0.0)))) === 0))) { goto B6285; }
if ((($l38 != (0.0)))) { goto B6284; }
B6285:
$l38 = 0.0;
B6284:
namespace\__storeF64($l15 + 13464, $l7);
$l3 = 0;
namespace\__storeI328($l15 + 13336, 0);
$l4 = $l114 + $l38;
$l84 = $l7;
$l24 = (namespace\__loadI64($l15 + 7376));
if ((($l24 === 0))) { goto B6299; }
$l22 = 0;
namespace\__zero24($l15 + 12048);
$l121 = $l4 + (0.01);
$l89 = $l4 + (-0.01);
$l3 = 0;
$l25 = (namespace\__loadI32($l15 + 7368));
$l84 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = ($l25 + (((($l22 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === $l22))) { goto B6315; }
$l21 = (namespace\__loadI32($l23));
F1285::run(($l15 + 616) & 0xFFFFFFFF, $l40, $l21);
$l58 = (namespace\__loadF64($l15 + 832));
if (((((int)(($l58 >= $l89))) === 0))) { goto B6327; }
if (((($l3 & 1) === 0))) { goto B6327; }
namespace\__storeF64($l15 + 13464, $l84);
$l3 = 1;
namespace\__storeI328($l15 + 13336, 1);
F120::run(($l15 + 616) & 0xFFFFFFFF);
goto B6314;
B6327:
$t1681 = namespace\__loadF64($l15 + 872);
$l38 = $l58 + $t1681;
if (((((int)(($l38 <= $l121))) === 0))) { goto B6319; }
namespace\f128(($l15 + 12048) & 0xFFFFFFFF, $l21);
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l23 = ($l23 + 4) & 0xFFFFFFFF;
F120::run(($l15 + 616) & 0xFFFFFFFF);
$l3 = 1;
if ((($l84 > $l38))) { continue 1; }
if ((($l38 != $l38))) { continue 1; }
break;
}
$l84 = (($l84 == $l38)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l38))[1]) & (\unpack('q', \pack('e', $l84))[1]))))[1]) : $l38;
$l3 = 1;
continue 1;
B6319:
break;
}
namespace\__storeF64($l15 + 13464, $l84);
namespace\__storeI328($l15 + 13336, $l3);
$l38 = $l4 - $l58;
if (((((int)(($l38 >= (0.0)))) === 0))) { goto B6364; }
if ((($l38 != (0.0)))) { goto B6363; }
B6364:
$l38 = 0.0;
B6363:
$l58 = (namespace\__loadF64($l15 + 864));
F1458::run(($l15 + 11696) & 0xFFFFFFFF, $l1, $l2, ($l15 + 616) & 0xFFFFFFFF, $l38, (($l58 != (0.0))) ? $l58 : $l87, $l20, 0);
F120::run(($l15 + 616) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l15 + 11696)) !== 1))) { goto B6314; }
$l38 = (namespace\__loadF64($l15 + 11712));
$t1691 = namespace\__loadI32($l15 + 11704);
namespace\f128(($l15 + 12048) & 0xFFFFFFFF, $t1691);
namespace\__storeI328($l15 + 13336, 1);
if ((($l84 > $l38))) { goto B6385; }
if ((($l38 != $l38))) { goto B6385; }
if ((($l84 == $l38))) { goto B6390; }
$l84 = $l38;
goto B6385;
B6390:
$l84 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l38))[1]) & (\unpack('q', \pack('e', $l84))[1]))))[1];
B6385:
namespace\__storeF64($l15 + 13464, $l84);
$l3 = 1;
goto B6314;
B6315:
namespace\__storeF64($l15 + 13464, $l84);
namespace\__storeI328($l15 + 13336, $l3);
B6314:
if ((((namespace\__loadI64($l15 + 7384)) === 0))) { goto B6405; }
namespace\f80($l25);
B6405:
namespace\__storeI64($l15 + 7384, (namespace\__loadI64($l15 + 12064)));
namespace\__storeI64($l15 + 7376, (namespace\__loadI64($l15 + 12056)));
namespace\__storeI64($l15 + 7368, (namespace\__loadI64($l15 + 12048)));
B6299:
if ((((namespace\__loadI64($l15 + 7352)) === 0))) { goto B6418; }
F1459::run($l1, $l2, ($l15 + 7344) & 0xFFFFFFFF, $l4, $l87, $l20, ($l15 + 13336) & 0xFFFFFFFF, ($l15 + 13464) & 0xFFFFFFFF);
$l3 = (namespace\__loadI328U($l15 + 13336));
$l84 = (namespace\__loadF64($l15 + 13464));
B6418:
$l23 = (F121::run($l2, $l40, $l57, ($l15 + 12400) & 0xFFFFFFFF, $l83, $l102, ($l3 & 1) ? $l84 : $l114, $l123, $l88, 0.0, 1, $l13, $l20, 0));
if ((((namespace\__loadI64($l15 + 12416)) >= 1))) { goto B6280; }
goto B6279;
B6281:
$l3 = 0;
namespace\__storeI328($l15 + 13096, 0);
$l118 = $l114 + $l118;
namespace\__storeF64($l15 + 13336, $l118);
$l143 = $l114 + $l4;
$l58 = $l118;
$l22 = (namespace\__loadI64($l15 + 7376));
if ((($l22 === 0))) { goto B6441; }
namespace\__zero24($l15 + 12048);
$l19 = (namespace\__loadI32($l15 + 7368));
$l25 = ($l19 + 4294967292) & 0xFFFFFFFF;
$l89 = $l143 + (-0.01);
$l84 = $l143 + (0.01);
$l3 = 0;
$l58 = $l118;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = ($l25 + (((($l22 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === 0))) { goto B6457; }
$l21 = (namespace\__loadI32($l23));
F1285::run(($l15 + 616) & 0xFFFFFFFF, $l40, $l21);
$l38 = (namespace\__loadF64($l15 + 832));
$t1713 = namespace\__loadF64($l15 + 872);
$l121 = $l38 + $t1713;
if (((((int)(($l121 <= $l84))) === 0))) { goto B6469; }
if (((($l3 & 1) === 0))) { goto B6469; }
namespace\__storeF64($l15 + 13336, $l58);
$l3 = 1;
namespace\__storeI328($l15 + 13096, 1);
F120::run(($l15 + 616) & 0xFFFFFFFF);
goto B6456;
B6469:
if (((((int)(($l38 >= $l89))) === 0))) { goto B6461; }
namespace\f128(($l15 + 12048) & 0xFFFFFFFF, $l21);
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l23 = ($l23 + 4294967292) & 0xFFFFFFFF;
F120::run(($l15 + 616) & 0xFFFFFFFF);
$l3 = 1;
if ((($l58 < $l38))) { continue 1; }
if ((($l38 != $l38))) { continue 1; }
break;
}
$l58 = (($l58 == $l38)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l38))[1]) | (\unpack('q', \pack('e', $l58))[1]))))[1]) : $l38;
$l3 = 1;
continue 1;
B6461:
break;
}
namespace\__storeF64($l15 + 13336, $l58);
namespace\__storeI328($l15 + 13096, $l3);
$l38 = $l121 - $l143;
if (((((int)(($l38 >= (0.0)))) === 0))) { goto B6506; }
if ((($l38 != (0.0)))) { goto B6505; }
B6506:
$l38 = 0.0;
B6505:
$l84 = (namespace\__loadF64($l15 + 864));
F1458::run(($l15 + 11696) & 0xFFFFFFFF, $l1, $l2, ($l15 + 616) & 0xFFFFFFFF, $l38, (($l84 != (0.0))) ? $l84 : $l87, $l20, 1);
F120::run(($l15 + 616) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l15 + 11696)) !== 1))) { goto B6456; }
$l38 = (namespace\__loadF64($l15 + 11712));
$t1725 = namespace\__loadI32($l15 + 11704);
namespace\f128(($l15 + 12048) & 0xFFFFFFFF, $t1725);
namespace\__storeI328($l15 + 13096, 1);
if ((($l58 < $l38))) { goto B6527; }
if ((($l38 != $l38))) { goto B6527; }
if ((($l58 == $l38))) { goto B6532; }
$l58 = $l38;
goto B6527;
B6532:
$l58 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l38))[1]) | (\unpack('q', \pack('e', $l58))[1]))))[1];
B6527:
namespace\__storeF64($l15 + 13336, $l58);
$l3 = 1;
goto B6456;
B6457:
namespace\__storeF64($l15 + 13336, $l58);
namespace\__storeI328($l15 + 13096, $l3);
B6456:
$l22 = (namespace\__loadI64($l15 + 12056));
if (((((int)(($l22 === 0))) === 0))) { goto B6548; }
$l24 = 0;
$l23 = 0;
goto B6547;
B6548:
namespace\f73(($l15 + 104) & 0xFFFFFFFF, 0, 0, 0, 4, $l22, 0, 1280790501);
$l23 = (namespace\__loadI32($l15 + 104));
$l24 = (namespace\__loadI64($l15 + 120));
B6547:
namespace\__store24($l15 + 13464, $l24, 0, $l23);
$l21 = (namespace\__loadI32($l15 + 12048));
$l23 = ((($l21 + (((($l22 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === 0))) { goto B6570; }
$t1735 = namespace\__loadI32($l23);
namespace\f128(($l15 + 13464) & 0xFFFFFFFF, $t1735);
$l23 = ($l23 + 4294967292) & 0xFFFFFFFF;
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
continue 1;
}
B6570:
if ((((namespace\__loadI64($l15 + 12064)) === 0))) { goto B6582; }
namespace\f80($l21);
B6582:
if ((((namespace\__loadI64($l15 + 7384)) === 0))) { goto B6588; }
namespace\f80($l19);
B6588:
namespace\__storeI64($l15 + 7384, (namespace\__loadI64($l15 + 13480)));
namespace\__storeI64($l15 + 7376, (namespace\__loadI64($l15 + 13472)));
namespace\__storeI64($l15 + 7368, (namespace\__loadI64($l15 + 13464)));
B6441:
if ((((namespace\__loadI64($l15 + 7352)) === 0))) { goto B6601; }
F1460::run($l1, $l2, ($l15 + 7344) & 0xFFFFFFFF, $l143, $l87, $l20, ($l15 + 13096) & 0xFFFFFFFF, ($l15 + 13336) & 0xFFFFFFFF);
$l3 = (namespace\__loadI328U($l15 + 13096));
$l58 = (namespace\__loadF64($l15 + 13336));
B6601:
$l23 = (F121::run($l2, $l40, $l57, ($l15 + 12400) & 0xFFFFFFFF, $l83, $l102, (($l3 & 1) ? $l58 : $l118) - $l4, $l123, $l88, 0.0, 1, $l13, $l20, 0));
if ((((namespace\__loadI64($l15 + 12416)) < 1))) { goto B6279; }
B6280:
namespace\f64(($l15 + 12400) & 0xFFFFFFFF);
B6279:
namespace\f128(($l15 + 7368) & 0xFFFFFFFF, $l23);
namespace\f888(($l15 + 3968) & 0xFFFFFFFF);
B6247:
$l16 = (namespace\__loadI64($l15 + 7376));
if ((($l16 === 0))) { goto B6147; }
$l25 = (namespace\__loadI32($l15 + 7368));
$l3 = ($l25 + 4) & 0xFFFFFFFF;
$l13 = (namespace\__loadI32($l25));
$l22 = 1;
$l23 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === $l22))) { goto B6633; }
$l21 = ($l13 + $l23) & 0xFFFFFFFF;
if ((($l21 < $l13))) { goto B6149; }
$l23 = ($l23 + 1) & 0xFFFFFFFF;
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l20 = (namespace\__loadI32($l3));
$l3 = ($l3 + 4) & 0xFFFFFFFF;
if ((($l20 === $l21))) { continue 1; }
break;
}
$l13 = (namespace\__loadI32($l1 + 2992));
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === $l16))) { goto B6148; }
$t1760 = namespace\__loadI64($l15 + 7376);
if (((($l24 ^ \PHP_INT_MIN) < ($t1760 ^ \PHP_INT_MIN)))) { goto B6657; }
namespace\f48(508481133, 3644);
namespace\__trap();
B6657:
$l21 = (namespace\__loadI32((((namespace\__loadI32($l15 + 7368)) + (((($l24 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l20 = (F1223::run($l40, $l21));
$l26 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l24 = $l26;
$l22 = (namespace\__loadI64($l1 + 4768));
if ((($l22 === 0))) { continue 1; }
$l23 = 220;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l22 === 0))) === 0))) { goto B6678; }
$l24 = $l26;
continue 2;
B6678:
$l3 = (namespace\__loadI32($l1 + 4760));
if ((((namespace\__loadI32((((($l3 + $l23) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF))) !== $l21))) { goto B6684; }
if ((((namespace\__loadI64($l1 + 4776)) !== 0))) { goto B6690; }
$l24 = (namespace\__loadI64($l1 + 4768));
namespace\__store24($l15 + 616, 0, $l24, $l3);
F125::run(($l15 + 616) & 0xFFFFFFFF, $l24, $l24, 1016962267);
$l3 = (namespace\__loadI32($l15 + 616));
$l24 = (namespace\__loadI64($l15 + 624));
namespace\__store24($l1 + 4760, (namespace\__loadI64($l15 + 632)), $l24, $l3);
B6690:
namespace\__storeI32((((($l3 + $l23) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF), $l20);
$l3 = (namespace\__loadI32($l1 + 4760));
B6684:
if ((((namespace\__loadI32((($l3 + $l23) & 0xFFFFFFFF))) !== $l21))) { goto B6715; }
if ((((namespace\__loadI64($l1 + 4776)) !== 0))) { goto B6719; }
$l24 = (namespace\__loadI64($l1 + 4768));
namespace\__store24($l15 + 616, 0, $l24, $l3);
F125::run(($l15 + 616) & 0xFFFFFFFF, $l24, $l24, 1016962267);
$l3 = (namespace\__loadI32($l15 + 616));
$l24 = (namespace\__loadI64($l15 + 624));
namespace\__store24($l1 + 4760, (namespace\__loadI64($l15 + 632)), $l24, $l3);
B6719:
namespace\__storeI32((($l3 + $l23) & 0xFFFFFFFF), $l20);
B6715:
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l23 = ($l23 + 232) & 0xFFFFFFFF;
continue 1;
}
break;
}
B6633:
if ((((namespace\__loadI64($l15 + 7384)) === 0))) { goto B6144; }
goto B6145;
B6151:
namespace\f48(508481133, 3540);
namespace\__trap();
B6150:
namespace\f48(508481133, 3570);
namespace\__trap();
B6149:
namespace\f45(508481133, 3615);
namespace\__trap();
B6148:
if (((((int)(((namespace\__loadI64($l15 + 7384)) === 0))) === 0))) { goto B6146; }
goto B6144;
B6147:
$l13 = 0;
if ((((namespace\__loadI64($l15 + 7384)) === 0))) { goto B6144; }
B6146:
$l25 = (namespace\__loadI32($l15 + 7368));
B6145:
namespace\f80($l25);
B6144:
namespace\__storeF64($l15 + 3960, $l116);
namespace\__storeF64($l15 + 3952, $l67);
namespace\__storeF64($l15 + 3944, $l113);
namespace\__storeF64($l15 + 3936, $l114);
$t1793 = namespace\__loadI32($l1 + 776);
F141::run(($l15 + 7144) & 0xFFFFFFFF, 3, ($l15 + 3936) & 0xFFFFFFFF, $t1793, 0, $l13, ($l16 & 0xFFFFFFFF), ($l15 + 7344) & 0xFFFFFFFF);
namespace\__storeF64($l15 + 7208, $l7 - $l114);
if (((((int)(($l117 >= (0.0)))) === 0))) { goto B6786; }
if ((($l117 != (0.0)))) { goto B6785; }
B6786:
$l117 = 0.0;
B6785:
namespace\__storeF64($l15 + 7216, $l117);
namespace\__storeF64($l15 + 7200, $l123 - $l113);
if ((((namespace\__loadI64($l1 + 4768)) === 0))) { goto B6797; }
namespace\__zero24($l15 + 7120);
$l16 = ((($l115 ^ \PHP_INT_MIN) < ($l99 ^ \PHP_INT_MIN))) ? $l99 : $l115;
$l13 = (namespace\__loadI32($l15 + 11672));
$l29 = (namespace\__loadI64($l15 + 11680));
$l20 = (namespace\__loadI32($l15 + 11296));
$l26 = (namespace\__loadI64($l15 + 11304));
$l24 = $l99;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === $l16))) { goto B6814; }
if ((!(($l24 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B6796; }
$l22 = (namespace\__loadI64((($l20 + (((($l24 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B2110; }
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l21 = (namespace\__loadI32((($l13 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 332));
if ((($l21 === 4294967295))) { continue 1; }
$t1808 = namespace\__loadI64($l15 + 7128);
$l22 = (\is_int($v64 = $t1808 + 1) ? $v64 : namespace\__add64($t1808, 1));
$l23 = (namespace\__loadI32($l15 + 7120));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
if ((($l22 === 0))) { goto B6834; }
$l3 = (namespace\__loadI32($l23));
$l23 = ($l23 + 4) & 0xFFFFFFFF;
if ((($l3 === $l21))) { continue 2; }
continue 1;
}
B6834:
namespace\f128(($l15 + 7120) & 0xFFFFFFFF, $l21);
continue 1;
}
B6814:
if ((((namespace\__loadI64($l15 + 7128)) === 0))) { goto B6852; }
$l22 = (F143::run(($l15 + 7144) & 0xFFFFFFFF, $l56));
$l24 = (namespace\__loadI64($l1 + 4360));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B2109; }
$l23 = (namespace\__loadI32($l1 + 4352));
if ((((namespace\__loadI64($l1 + 4368)) !== 0))) { goto B6864; }
namespace\__store24($l15 + 616, 0, $l24, $l23);
namespace\f144(($l15 + 616) & 0xFFFFFFFF, $l24, $l24, 1016962267);
$l23 = (namespace\__loadI32($l15 + 616));
$l24 = (namespace\__loadI64($l15 + 624));
namespace\__store24($l1 + 4352, (namespace\__loadI64($l15 + 632)), $l24, $l23);
B6864:
$l3 = ($l23 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l23 = ($l3 + 528) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l3 + 544)) === 0))) { goto B6885; }
namespace\f80((namespace\__loadI6432U($l23)));
B6885:
namespace\__storeI64($l23 + 16, (namespace\__loadI64($l15 + 7136)));
namespace\__storeI64($l23 + 8, (namespace\__loadI64($l15 + 7128)));
namespace\__storeI64($l23, (namespace\__loadI64($l15 + 7120)));
goto B6797;
B6852:
if ((((namespace\__loadI64($l15 + 7136)) === 0))) { goto B6797; }
namespace\f80((namespace\__loadI6432U($l15 + 7120)));
B6797:
if ((((namespace\__loadI64($l1 + 4792)) === 0))) { goto B6906; }
$l24 = ((($l115 ^ \PHP_INT_MIN) < ($l99 ^ \PHP_INT_MIN))) ? $l99 : $l115;
$l23 = ((namespace\__loadI32($l15 + 11296)) + (((($l99 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l20 = (namespace\__loadI32($l15 + 11672));
$l26 = (namespace\__loadI64($l15 + 11680));
$l16 = (namespace\__loadI64($l15 + 11304));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === $l99))) { goto B6906; }
if ((!(($l99 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B2108; }
$l22 = (namespace\__loadI64($l23));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B2107; }
$l3 = (namespace\__loadI32((($l20 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 340));
if ((($l3 === 4294967295))) { goto B6929; }
$l22 = (F143::run(($l15 + 7144) & 0xFFFFFFFF, $l56));
$l29 = (namespace\__loadI64($l1 + 4360));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B2106; }
$l21 = (namespace\__loadI32($l1 + 4352));
if ((((namespace\__loadI64($l1 + 4368)) !== 0))) { goto B6942; }
namespace\__store24($l15 + 616, 0, $l29, $l21);
namespace\f144(($l15 + 616) & 0xFFFFFFFF, $l29, $l29, 1016962267);
$l21 = (namespace\__loadI32($l15 + 616));
$l29 = (namespace\__loadI64($l15 + 624));
namespace\__store24($l1 + 4352, (namespace\__loadI64($l15 + 632)), $l29, $l21);
B6942:
namespace\__storeI32((($l21 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 684, $l3);
B6929:
$l99 = (\is_int($v64 = $l99 + 1) ? $v64 : namespace\__add64($l99, 1));
$l23 = ($l23 + 8) & 0xFFFFFFFF;
continue 1;
}
B6906:
$l38 = $l113 + $l116;
namespace\f145(($l15 + 7656) & 0xFFFFFFFF, ($l15 + 7144) & 0xFFFFFFFF);
continue 1;
B6796:
break;
}
namespace\f48(508481133, 3748);
namespace\__trap();
B2110:
namespace\f48(508481133, 3745);
namespace\__trap();
B2109:
namespace\f48(508481133, 3783);
namespace\__trap();
B2108:
namespace\f48(508481133, 3805);
namespace\__trap();
B2107:
namespace\f48(508481133, 3802);
namespace\__trap();
B2106:
namespace\f48(508481133, 3817);
namespace\__trap();
B1820:
namespace\f48(508481133, 2658);
namespace\__trap();
B1819:
namespace\f48(508481133, 2661);
namespace\__trap();
B1818:
namespace\f48(508481133, 2649);
namespace\__trap();
B1817:
namespace\f48(508481133, 2642);
namespace\__trap();
B1816:
namespace\f48(508481133, 2599);
namespace\__trap();
B1815:
namespace\f48(508481133, 2559);
namespace\__trap();
B1814:
namespace\f48(508481133, 2562);
namespace\__trap();
B1813:
namespace\f48(508481133, 2551);
namespace\__trap();
B1668:
namespace\f48(508481133, 2418);
namespace\__trap();
B1667:
namespace\f48(508481133, 2421);
namespace\__trap();
B1431:
namespace\f48(508481133, 396);
namespace\__trap();
B1430:
$t1854 = namespace\__loadI64($l15 + 11680);
if (((($l81 ^ \PHP_INT_MIN) < ($t1854 ^ \PHP_INT_MIN)))) { goto B7025; }
namespace\f48(508481133, 381);
namespace\__trap();
B7025:
$l38 = (namespace\__loadF64((((namespace\__loadI32($l15 + 11672)) + $l54) & 0xFFFFFFFF) + 192));
B1429:
$l38 = ($l56) ? (0.0) : $l38;
B1428:
$l58 = ($l87 + $l38) + (-0.01);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l89 < $l6))) === 0))) { goto B1427; }
if ((($l89 <= (0.001)))) { goto B7043; }
if (((((int)(($l89 < $l58))) === 0))) { goto B1427; }
B7043:
$l38 = (F1461::run($l3, $l16, $l84, $l83 + $l84));
if ((($l38 <= $l84))) { goto B1427; }
F1003::run(($l15 + 336) & 0xFFFFFFFF, $l3, $l16, $l4, $l6, $l38, $l83 + $l38);
$t1863 = namespace\__loadF64($l15 + 344);
$l88 = (namespace\__loadF64($l15 + 336));
$l89 = $t1863 - $l88;
$l84 = $l38;
continue 1;
}
B1427:
$l38 = $l89;
if ((($l89 < $l65))) { goto B7063; }
$l38 = $l89;
if ((($l65 != $l65))) { goto B7063; }
$l38 = $l65;
if ((($l89 != $l65))) { goto B7063; }
$l38 = \unpack('e', \pack('q', ($l80 | (\unpack('q', \pack('e', $l89))[1]))))[1];
B7063:
$l113 = $l38 - $l87;
if ((($l113 < (1.0)))) { goto B7075; }
if ((($l113 != $l113))) { goto B7075; }
if ((($l113 != (1.0)))) { goto B7074; }
B7075:
$l113 = 1.0;
B7074:
$l45 = (namespace\__loadI32($l15 + 11200));
$l21 = ($l45 + 236) & 0xFFFFFFFF;
$l116 = 0.0;
$l22 = 0;
$l37 = (namespace\__loadI64($l15 + 11208));
$l118 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = ($l21 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 240))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = $l3;
if ((($l37 === $l22))) { goto B7097; }
$l3 = ($l23 + 240) & 0xFFFFFFFF;
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
if ((((namespace\__loadI328U($l23)) !== 1))) { continue 1; }
break;
}
$l23 = ($l23 + 4294967060) & 0xFFFFFFFF;
$l3 = (namespace\__loadI328U($l23 + 237));
$t1877 = namespace\__loadF64((($l23 + (($l3) ? 104 : 112)) & 0xFFFFFFFF));
$t1878 = namespace\__loadF64((($l23 + (($l3) ? 96 : 120)) & 0xFFFFFFFF));
$l116 = $l116 + ($t1877 + $t1878);
$t1879 = namespace\__loadF64((($l23 + (($l3) ? 120 : 104)) & 0xFFFFFFFF));
$t1880 = namespace\__loadF64((($l23 + (($l3) ? 112 : 96)) & 0xFFFFFFFF));
$l118 = $l118 + ($t1879 + $t1880);
continue 1;
B7097:
break;
}
namespace\__storeI64($l15 + 11144, (namespace\__loadI64($l15 + 11216)));
namespace\__storeI64($l15 + 11136, (namespace\__loadI64($l15 + 11208)));
namespace\__storeI64($l15 + 11128, (namespace\__loadI64($l15 + 11200)));
F1434::run(($l15 + 11128) & 0xFFFFFFFF);
namespace\__zero24($l15 + 11104);
$l100 = (\is_int($v64 = 1 - $l29) ? $v64 : namespace\__sub64(1, $l29));
$l123 = $l84 + (0.01);
$l95 = $l83 + $l84;
$l18 = ((($l29 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l124 = -1;
$l93 = $l81;
$l12 = $l43;
$l125 = $l35;
$l115 = $l29;
$l99 = $l82;
$l90 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = (namespace\__loadI32($l15 + 11672));
$l40 = ($l21 + 704) & 0xFFFFFFFF;
$l41 = ($l21 + 352) & 0xFFFFFFFF;
$l16 = (namespace\__loadI64($l15 + 11680));
$l97 = $l37;
$l122 = $l116;
$l91 = $l118;
$l143 = $l113;
$l114 = $l89;
$l117 = $l88;
$l82 = $l99;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = $l12 & 255;
$l42 = (int)(($l20 === 0));
$l26 = $l90;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l33 = ((namespace\__loadI32($l15 + 11296)) + $l18) & 0xFFFFFFFF;
$l147 = $l87 + $l91;
$l96 = $l122 + $l147;
$l22 = (namespace\__loadI64($l15 + 11304));
$l98 = namespace\__add64($l100, (((($l29 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN))) ? $l22 : $l29));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (($l20)) { goto B7194; }
if (((($l26 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B7194; }
namespace\__storeI64($l15 + 11208, $l97);
$t1890 = namespace\__loadI32($l15 + 11128);
$t1891 = namespace\__loadI64($l15 + 11136);
$t1892 = namespace\__loadI64($l15 + 11144);
F1436::run($t1890, $t1891, $t1892);
$l12 = 0;
$l121 = 0.0;
$l20 = 0;
$l125 = $l26;
goto B7144;
B7194:
if (($l20)) { goto B7213; }
$l22 = (\is_int($v64 = $l86 + $l26) ? $v64 : namespace\__add64($l86, $l26));
if (((($l22 ^ \PHP_INT_MIN) < ($l86 ^ \PHP_INT_MIN)))) { goto B7186; }
if ((!(($l22 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B7212; }
$l23 = ($l21 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
$t1897 = ((namespace\__loadI328U($l23)) + 4294967294) & 0xFFFFFFFF;
if ($t1897 === 0) { goto B7184; } elseif ($t1897 === 1) { goto B7185; } elseif ($t1897 === 2) { goto B7210; } elseif ($t1897 === 3) { goto B7191; } elseif ($t1897 === 4) { goto B7170; } elseif ($t1897 === 5) { goto B7180; } elseif ($t1897 === 6) { goto B7185; } elseif ($t1897 === 7) { goto B7211; } else { goto B7185; }
B7213:
if (((($l93 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B7183; }
B7212:
namespace\f48(508481133, 649);
namespace\__trap();
B7211:
if (((($l26 ^ \PHP_INT_MIN) < ($l82 ^ \PHP_INT_MIN)))) { goto B7232; }
$l26 = (\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1));
if ((($l26 === 0))) { goto B7187; }
$l3 = (namespace\__loadI32($l1 + 4952));
$l30 = ($l3 + 19) & 0xFFFFFFFF;
if ((($l30 < $l3))) { goto B7188; }
$l32 = ($l23 + 16) & 0xFFFFFFFF;
$l3 = (namespace\__loadI32($l23 + 40));
$l25 = (namespace\__loadI328U($l23 + 13));
$l36 = (namespace\__loadI328U($l23 + 12));
$l31 = (namespace\__loadI32($l23 + 8));
namespace\__storeI32($l1 + 4952, $l30);
if ((($l3 === 4294967295))) { goto B7254; }
F1271::run(($l15 + 10944) & 0xFFFFFFFF, $l1, $l2, $l3, $l31, ($l23 + 48) & 0xFFFFFFFF, $l32, $l6, $l7);
goto B7253;
B7254:
F1462::run(($l15 + 10944) & 0xFFFFFFFF, $l1, $l2, $l31, $l6, $l7, $l32);
B7253:
namespace\__copy($__bloodpdfEngineM, ($l15 + 10832) & 0xFFFFFFFF, ($l15 + 10944) & 0xFFFFFFFF, 112);
namespace\__fill($__bloodpdfEngineM, ($l15 + 10944) & 0xFFFFFFFF, 0, 112);
$l23 = (namespace\__loadI32($l1 + 4952));
$l3 = ($l23 + 4294967277) & 0xFFFFFFFF;
if ((($l3 > $l23))) { goto B7189; }
$l82 = $l26;
$l121 = (namespace\__loadF64($l15 + 11096));
$l92 = (namespace\__loadF64($l15 + 11088));
namespace\__storeI32($l1 + 4952, $l3);
$l22 = $l98;
$l23 = $l33;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
if ((($l22 === 0))) { goto B7278; }
$l24 = (namespace\__loadI64($l23));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B7190; }
$l23 = ($l23 + 8) & 0xFFFFFFFF;
if (((((((namespace\__loadI328U((($l21 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF))) + 4294967291) & 0xFFFFFFFF) & 255) < 3))) { continue 1; }
break;
}
$l32 = (namespace\__loadI32($l13));
$l30 = ($l32 + 8) & 0xFFFFFFFF;
$l24 = (namespace\__loadI64($l13 + 8));
$l22 = 0;
$l58 = $l84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = ($l30 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === $l22))) { goto B7277; }
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l38 = (namespace\__loadF64($l23));
$l3 = ($l23 + 40) & 0xFFFFFFFF;
$l23 = $l3;
if ((($l58 > $l38))) { continue 1; }
$l23 = $l3;
if ((($l38 != $l38))) { continue 1; }
break;
}
$l58 = (($l58 == $l38)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l38))[1]) & (\unpack('q', \pack('e', $l58))[1]))))[1]) : $l38;
continue 1;
}
B7278:
F1001::run($l1, ($l15 + 10832) & 0xFFFFFFFF, $l19, $l36, $l25, $l4, $l6, $l8, $l9, $l84, $l13, $l14);
$t1923 = namespace\__loadI32($l13);
$l22 = (namespace\__loadI64($l13 + 8));
F1003::run(($l15 + 368) & 0xFFFFFFFF, (($l22 === 0)) ? 1299584 : $t1923, $l22, $l4, $l6, $l84, $l95);
$l143 = 1.0;
$t1925 = namespace\__loadF64($l15 + 376);
$l117 = (namespace\__loadF64($l15 + 368));
$l114 = $t1925 - $l117;
$l38 = $l114 - $l87;
if ((($l38 < (1.0)))) { continue 1; }
if ((($l38 != $l38))) { continue 1; }
if ((($l38 == (1.0)))) { continue 1; }
$l143 = $l38;
continue 1;
B7277:
$l23 = (($l24 === 0)) ? 1299584 : $l32;
$l38 = (F1002::run($l23, $l24, $l25, $l84));
if ((($l121 < (1.0)))) { goto B7348; }
if ((($l121 != $l121))) { goto B7348; }
if ((($l121 != (1.0)))) { goto B7347; }
B7348:
$l121 = 1.0;
B7347:
F1003::run(($l15 + 400) & 0xFFFFFFFF, $l23, $l24, $l4, $l6, $l84, $l84 + $l121);
if (((((int)(($l58 <= $l123))) === 0))) { goto B7359; }
if (((((int)(($l38 <= $l123))) === 0))) { goto B7359; }
$t1936 = namespace\__loadF64($l15 + 408);
$t1937 = namespace\__loadF64($l15 + 400);
if (((((int)(((($t1936 - $t1937) + (0.5)) >= ($l96 + $l92)))) === 0))) { goto B7359; }
F1001::run($l1, ($l15 + 10832) & 0xFFFFFFFF, $l19, $l36, $l25, $l4, $l6, $l8, $l9, $l84, $l13, $l14);
$t1939 = namespace\__loadI32($l13);
$l22 = (namespace\__loadI64($l13 + 8));
F1003::run(($l15 + 384) & 0xFFFFFFFF, (($l22 === 0)) ? 1299584 : $t1939, $l22, $l4, $l6, $l84, $l95);
$l143 = 1.0;
$t1941 = namespace\__loadF64($l15 + 392);
$l117 = (namespace\__loadF64($l15 + 384));
$l114 = $t1941 - $l117;
$l38 = $l114 - $l87;
if ((($l38 < (1.0)))) { continue 1; }
if ((($l38 != $l38))) { continue 1; }
if ((($l38 == (1.0)))) { continue 1; }
$l143 = $l38;
continue 1;
B7359:
$l23 = (namespace\f249(($l15 + 11104) & 0xFFFFFFFF, 152, 1016962267));
namespace\__storeI64($l23 + 136, (namespace\__loadI64($l19 + 24)));
namespace\__storeI64($l23 + 128, (namespace\__loadI64($l19 + 16)));
namespace\__storeI64($l23 + 120, (namespace\__loadI64($l19 + 8)));
namespace\__storeI64($l23 + 112, (namespace\__loadI64($l19)));
namespace\__copy($__bloodpdfEngineM, $l23, ($l15 + 10832) & 0xFFFFFFFF, 112);
namespace\__storeI328($l23 + 145, $l25);
namespace\__storeI328($l23 + 144, $l36);
$t1951 = namespace\__loadI64($l15 + 11112);
namespace\__storeI64($l15 + 11112, (\is_int($v64 = $t1951 + 1) ? $v64 : namespace\__add64($t1951, 1)));
continue 1;
B7232:
$l26 = (\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1));
continue 1;
B7210:
break;
}
namespace\__storeI64($l15 + 11208, $l97);
$t1952 = namespace\__loadI32($l15 + 11128);
$t1953 = namespace\__loadI64($l15 + 11136);
$t1954 = namespace\__loadI64($l15 + 11144);
F1436::run($t1952, $t1953, $t1954);
$l125 = (\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1));
if (((((int)(($l125 === 0))) === 0))) { goto B7145; }
namespace\f45(508481133, 907);
namespace\__trap();
B7191:
namespace\__storeI64($l15 + 11208, $l97);
$l20 = (namespace\__loadI328U($l23 + 131));
$l3 = 1;
$l38 = (namespace\__loadF64($l23 + 192));
$l30 = (int)(($l38 > (0.0)));
if ((($l30 === 0))) { goto B7167; }
$l3 = 1;
if ((((namespace\__loadI328U($l23 + 133)) !== 1))) { goto B7167; }
if ((!(($l29 ^ \PHP_INT_MIN) < ($l115 ^ \PHP_INT_MIN)))) { goto B7167; }
if ((($l124 !== -1))) { goto B7167; }
$l22 = (\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1));
if ((($l22 === 0))) { goto B7438; }
$l3 = namespace\__mul32((($l26 & 0xFFFFFFFF)), 352);
$l23 = ($l40 + $l3) & 0xFFFFFFFF;
$l25 = ($l41 + $l3) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = 0;
if ((!(($l22 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B7167; }
if ((!(($l22 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B7452; }
$t1967 = ((namespace\__loadI328U($l25)) + 4294967295) & 0xFFFFFFFF;
if ($t1967 === 0) { goto B7455; } elseif ($t1967 === 1) { goto B7455; } elseif ($t1967 === 2) { goto B7450; } elseif ($t1967 === 3) { goto B7167; } else { goto B7450; }
B7455:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B7167; }
if ((!(($l22 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B7451; }
$l25 = (namespace\__loadI328U($l23));
$l32 = ($l23 + 352) & 0xFFFFFFFF;
$l23 = $l32;
$t1971 = ($l25 + 4294967292) & 0xFFFFFFFF;
if ($t1971 === 0) { goto B7167; } elseif ($t1971 === 1) { continue 1; } elseif ($t1971 === 2) { continue 1; } elseif ($t1971 === 3) { continue 1; } elseif ($t1971 === 4) { goto B7471; } else { goto B7472; }
B7472:
$l23 = $l32;
if (($l25)) { continue 1; }
B7471:
break;
}
$l3 = 1;
goto B7167;
B7452:
namespace\f48(508481133, 963);
namespace\__trap();
B7451:
namespace\f48(508481133, 981);
namespace\__trap();
B7450:
$l23 = ($l23 + 352) & 0xFFFFFFFF;
$l25 = ($l25 + 352) & 0xFFFFFFFF;
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
continue 1;
}
B7438:
namespace\f45(508481133, 952);
namespace\__trap();
B7190:
namespace\f48(508481133, 715);
namespace\__trap();
B7189:
namespace\f45(508481133, 704);
namespace\__trap();
B7188:
namespace\f45(508481133, 675);
namespace\__trap();
B7187:
namespace\f45(508481133, 669);
namespace\__trap();
B7186:
namespace\f45(508481133, 645);
namespace\__trap();
B7185:
namespace\__storeI64($l15 + 11208, $l97);
$l32 = 1;
$l37 = $l97;
$l116 = $l122;
$l118 = $l91;
$l113 = $l143;
$l89 = $l114;
$l88 = $l117;
$l99 = $l82;
$l90 = $l26;
goto B7181;
B7184:
namespace\__storeI64($l15 + 11208, $l97);
$l37 = $l97;
$l116 = $l122;
$l118 = $l91;
$l113 = $l143;
$l89 = $l114;
$l88 = $l117;
$l99 = $l82;
$l90 = $l26;
goto B7182;
B7183:
namespace\__storeI64($l15 + 11208, $l37);
$l32 = 0;
$l22 = $l93;
$l23 = ($l21 + (namespace\__mul32((($l93 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l23)) !== 2))) { goto B7181; }
B7182:
$l38 = (namespace\__loadF64($l23 + 8));
if (((namespace\__loadI328U($l23 + 16)))) { goto B7548; }
$t1978 = namespace\__loadI32($l23 + 324);
$t1979 = namespace\__loadF64($l23 + 96);
$t1980 = namespace\__loadF64($l23 + 104);
$t1981 = namespace\__loadI328U($l23 + 129);
$t1982 = namespace\__loadI328U($l23 + 130);
$t1983 = F1250::run($l2, $t1978, 1245176, $t1979, $t1980, $t1981, $t1982);
$t1984 = namespace\__loadF64($l23 + 112);
$l38 = $l38 * ($t1983 + $t1984);
B7548:
namespace\__copy($__bloodpdfEngineM, ($l15 + 10000) & 0xFFFFFFFF, $l23, 352);
F1243::run(($l15 + 10000) & 0xFFFFFFFF);
$l58 = 0.0;
if ((($l38 <= (0.001)))) { goto B7564; }
$l58 = ($l38 * ((\floor((namespace\__fdiv(($l147 + (0.001)), $l38)))) + (1.0))) - $l147;
if (((((int)(($l58 >= (0.0)))) === 0))) { goto B7567; }
if ((($l58 != (0.0)))) { goto B7564; }
B7567:
$l58 = 0.0;
B7564:
namespace\__storeF64($l15 + 10192, $l58);
$l22 = (namespace\__loadI64($l15 + 11680));
F1242::run(($l15 + 11672) & 0xFFFFFFFF, ($l15 + 10000) & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l15 + 11680));
$l32 = $l42;
B7181:
if ((!(($l22 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B7603; }
$l23 = (namespace\__loadI32($l15 + 11672));
$t1992 = namespace\__loadI32($l15 + 11296);
$l82 = (namespace\__loadI64($l15 + 11304));
$l25 = ($l23 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
$l33 = (((namespace\__loadI328U($l25 + 131)) + 4294967293) & 0xFFFFFFFF) & 255;
$t1995 = $l23;
$l23 = (int)(($l33 < 254));
$l40 = (F1463::run($t1995, $l16, (($l82 === 0)) ? 1299584 : $t1992, $l82, $l29, $l25, $l23));
if (((($l40 & 1) === 0))) { goto B7606; }
$l124 = -1;
$l24 = (namespace\__loadI64($l15 + 11136));
if (((($l37 | $l24) === 0))) { goto B7622; }
namespace\__storeI64($l15 + 632, (namespace\__loadI64($l15 + 11216)));
namespace\__storeI64($l15 + 624, (namespace\__loadI64($l15 + 11208)));
namespace\__storeI64($l15 + 616, (namespace\__loadI64($l15 + 11200)));
F1434::run(($l15 + 616) & 0xFFFFFFFF);
$t2003 = namespace\__loadI32($l15 + 11128);
$t2004 = namespace\__loadI64($l15 + 11144);
F1436::run($t2003, $l24, $t2004);
namespace\__storeI64($l15 + 11144, (namespace\__loadI64($l15 + 632)));
namespace\__storeI64($l15 + 11136, (namespace\__loadI64($l15 + 624)));
namespace\__storeI64($l15 + 11128, (namespace\__loadI64($l15 + 616)));
B7622:
$l125 = $l90;
$l115 = $l82;
B7606:
$l38 = 0.0;
$l58 = 0.0;
$l36 = (int)(!(($l29 ^ \PHP_INT_MIN) < ($l82 ^ \PHP_INT_MIN)));
if (($l36)) { goto B7649; }
$l24 = (\is_int($v64 = $l82 + -1) ? $v64 : namespace\__add64($l82, -1));
$t2009 = namespace\__loadI64($l15 + 11304);
if ((!(($l24 ^ \PHP_INT_MIN) < ($t2009 ^ \PHP_INT_MIN)))) { goto B7602; }
$l24 = (namespace\__loadI64((((namespace\__loadI32($l15 + 11296)) + (((($l24 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$t2013 = namespace\__loadI64($l15 + 11680);
if ((!(($l24 ^ \PHP_INT_MIN) < ($t2013 ^ \PHP_INT_MIN)))) { goto B7601; }
$l58 = 0.0;
$l3 = ((namespace\__loadI32($l15 + 11672)) + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
$t2016 = namespace\__loadI32($l3 + 324);
$t2017 = namespace\__loadI32($l25 + 324);
if ((($t2016 !== $t2017))) { goto B7649; }
$l58 = 0.0;
$t2019 = namespace\__loadF64($l3 + 96);
$t2020 = namespace\__loadF64($l25 + 96);
if ((($t2019 != $t2020))) { goto B7649; }
$l58 = 0.0;
if (((namespace\__loadI328U($l3)))) { goto B7649; }
$l58 = 0.0;
$l24 = (namespace\__loadI64((($l3 + 24) & 0xFFFFFFFF)));
$t2025 = namespace\__loadI64((($l3 + 16) & 0xFFFFFFFF));
$l21 = (int)(($l24 < -6917529027641081856));
$l24 = ($l21) ? (((($l24 >> 56) & 255)) & 31) : $t2025;
if ((($l24 === 0))) { goto B7649; }
$l58 = 0.0;
$t2027 = namespace\__loadI32($l3 + 8);
if ((((namespace\__loadI328U((((((($l21) ? (($l3 + 8) & 0xFFFFFFFF) : $t2027) + (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF))) !== 45))) { goto B7649; }
$l58 = 0.0;
if (((namespace\__loadI328U($l25)))) { goto B7649; }
$l58 = 0.0;
$l20 = ($l25 + 24) & 0xFFFFFFFF;
$l24 = (namespace\__loadI64($l20));
$l30 = ($l25 + 16) & 0xFFFFFFFF;
$t2033 = namespace\__loadI64($l30);
$l3 = (int)(($l24 < -6917529027641081856));
$l24 = ($l3) ? (((($l24 >> 56) & 255)) & 31) : $t2033;
if ((($l24 === 0))) { goto B7649; }
$l21 = ($l25 + 8) & 0xFFFFFFFF;
$t2035 = namespace\__loadI32($l21);
$l3 = ($l3) ? $l21 : $t2035;
$l31 = (int)(($l24 === 1));
if (($l31)) { goto B7709; }
$l58 = 0.0;
$t2037 = namespace\__loadI328S($l3);
if (((($t2037 >= 0x80000000 ? $t2037 - 0x100000000 : $t2037) < namespace\__s32(0)))) { goto B7649; }
B7709:
namespace\__storeI64($l15 + 9992, 0);
namespace\__storeI32($l15 + 9980, 0);
namespace\__storeI32($l15 + 9976, 1089550);
namespace\__storeI64($l15 + 9984, 1);
if (($l31)) { goto B7722; }
$t2040 = namespace\__loadI328S((($l3 + 1) & 0xFFFFFFFF));
if (((($t2040 >= 0x80000000 ? $t2040 - 0x100000000 : $t2040) <= namespace\__s32(4294967231)))) { goto B7600; }
B7722:
F88::run(($l15 + 9976) & 0xFFFFFFFF, $l3, 1, 1016962267);
$t2042 = namespace\__loadI32($l25 + 324);
$t2043 = namespace\__loadF64($l25 + 96);
$t2044 = namespace\__loadF64($l25 + 104);
$t2045 = namespace\__loadI328U($l25 + 129);
$t2046 = namespace\__loadI328U($l25 + 130);
$l58 = (F1250::run($l2, $t2042, ($l15 + 9976) & 0xFFFFFFFF, $t2043, $t2044, $t2045, $t2046));
if ((((namespace\__loadI64($l15 + 9992)) < 1))) { goto B7737; }
namespace\f64(($l15 + 9976) & 0xFFFFFFFF);
B7737:
$t2050 = namespace\__loadI32($l25 + 324);
$t2051 = namespace\__loadF64($l25 + 96);
$t2052 = namespace\__loadF64($l25 + 104);
$t2053 = namespace\__loadI328U($l25 + 129);
$t2054 = namespace\__loadI328U($l25 + 130);
$l121 = (F1250::run($l2, $t2050, 1233424, $t2051, $t2052, $t2053, $t2054));
$t2056 = namespace\__loadI32($l25 + 8);
$l24 = (namespace\__loadI64($l20));
$l20 = (int)(($l24 < -6917529027641081856));
$l3 = ($l20) ? $l21 : $t2056;
$l21 = (namespace\__loadI32($l25 + 324));
$t2059 = namespace\__loadI64($l30);
if ((((($l20) ? (((($l24 >> 56) & 255)) & 31) : $t2059) === 1))) { goto B7757; }
$t2061 = namespace\__loadI328S((($l3 + 1) & 0xFFFFFFFF));
if (((($t2061 >= 0x80000000 ? $t2061 - 0x100000000 : $t2061) <= namespace\__s32(4294967231)))) { goto B7599; }
B7757:
namespace\__storeI64($l15 + 608, -5764607523034234880);
namespace\__storeI64($l15 + 600, 1);
namespace\__storeI32($l15 + 596, 0);
namespace\__storeI32($l15 + 592, $l3);
$t2063 = namespace\__loadF64($l25 + 96);
$t2064 = namespace\__loadF64($l25 + 104);
$t2065 = namespace\__loadI328U($l25 + 129);
$t2066 = namespace\__loadI328U($l25 + 130);
$t2067 = F1250::run($l2, $l21, ($l15 + 592) & 0xFFFFFFFF, $t2063, $t2064, $t2065, $t2066);
$l58 = ($l58 - $l121) - $t2067;
B7649:
$t2068 = namespace\__loadF64($l25 + 192);
$l121 = $l58 + $t2068;
if ((((namespace\__loadI328U($l25 + 344)) !== 1))) { goto B7778; }
$t2071 = namespace\__loadF64($l25 + 264);
$t2072 = namespace\__loadF64($l25 + 272);
$l38 = $t2071 + $t2072;
B7778:
$l38 = $l121 + $l38;
$l42 = (namespace\__loadI328U($l25 + 136));
$l31 = (int)(((namespace\__loadI328U($l25 + 131)) === 3));
if (((($l32 & $l31) !== 1))) { goto B7789; }
$t2076 = namespace\__loadF64($l1 + 4840);
if (((((int)(($l38 > ($t2076 * (1.5))))) === 0))) { goto B7794; }
$l31 = 1;
goto B7789;
B7794:
if ((((namespace\__loadI328U($l1 + 4998)) === 1))) { goto B7801; }
$l31 = 0;
goto B7789;
B7801:
$t2080 = namespace\__loadF64($l1 + 4312);
$l31 = ((int)(($l118 > (0.0)))) | ((int)(($l38 > $t2080)));
B7789:
if (($l23)) { goto B7811; }
if ((!(($l29 ^ \PHP_INT_MIN) < ($l115 ^ \PHP_INT_MIN)))) { goto B7584; }
B7811:
$l117 = $l118 + $l38;
$l122 = (\floor((($l113 * (85.33333333333333)) + (1.0E-6)))) + (1.0);
$l23 = (int)(((\ceil(((($l116 + $l117) * (85.33333333333333)) + (-1.0E-6)))) <= $l122));
if (($l23)) { goto B7818; }
if (((((int)(($l38 > (0.0)))) === 0))) { goto B7818; }
F836::run(($l15 + 11296) & 0xFFFFFFFF, $l22);
$l26 = (namespace\__loadI64($l15 + 11304));
if (((($l26 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B7598; }
$t2087 = namespace\__loadI32($l15 + 11672);
$l16 = (namespace\__loadI64($l15 + 11680));
$l3 = (($l16 === 0)) ? 1299584 : $t2087;
$l24 = (\is_int($v64 = $l26 - $l29) ? $v64 : namespace\__sub64($l26, $l29));
$l24 = namespace\__add64(((((1 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN))) ? $l24 : 1), -1);
$t2089 = namespace\__loadI32($l15 + 11296);
$l23 = (($l26 === 0)) ? 1299584 : (($t2089 + $l18) & 0xFFFFFFFF);
$l114 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === 0))) { goto B7840; }
$l26 = (namespace\__loadI64($l23));
if ((!(($l26 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B7597; }
$l23 = ($l23 + 8) & 0xFFFFFFFF;
$l98 = (namespace\__loadI64($l23));
if ((!(($l98 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B7596; }
$l21 = ($l3 + (namespace\__mul32((($l26 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
$l30 = (namespace\__loadI32($l21 + 324));
$l20 = ($l3 + (namespace\__mul32((($l98 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
$t2096 = namespace\__loadI32($l20 + 324);
if ((($l30 !== $t2096))) { goto B7854; }
$t2098 = namespace\__loadI32($l21 + 312);
$t2099 = namespace\__loadI32($l20 + 312);
if ((($t2098 !== $t2099))) { goto B7854; }
$l121 = (namespace\__loadF64($l21 + 96));
$t2102 = namespace\__loadF64($l20 + 96);
if ((($l121 != $t2102))) { goto B7854; }
$l143 = (namespace\__loadF64($l21 + 104));
$t2105 = namespace\__loadF64($l20 + 104);
if ((($l143 != $t2105))) { goto B7854; }
$t2108 = (namespace\__loadI328U($l21));
if ($t2108 === 0) { goto B7878; } elseif ($t2108 === 1) { goto B7877; } else { goto B7854; }
B7878:
$l26 = (namespace\__loadI64((($l21 + 24) & 0xFFFFFFFF)));
$t2110 = namespace\__loadI64((($l21 + 16) & 0xFFFFFFFF));
$l41 = (int)(($l26 < -6917529027641081856));
$l26 = ($l41) ? (((($l26 >> 56) & 255)) & 31) : $t2110;
if ((($l26 === 0))) { goto B7854; }
if ((((namespace\__loadI328U($l20)) !== 1))) { goto B7854; }
$l20 = ($l21 + 8) & 0xFFFFFFFF;
$t2114 = namespace\__loadI32($l20);
$l20 = (namespace\__loadI328U((((((($l41) ? $l20 : $t2114) + (($l26 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF)));
$l41 = 32;
goto B7876;
B7877:
if (((namespace\__loadI328U($l20)))) { goto B7854; }
$l26 = (namespace\__loadI64((($l20 + 24) & 0xFFFFFFFF)));
$t2119 = namespace\__loadI64((($l20 + 16) & 0xFFFFFFFF));
$l41 = (int)(($l26 < -6917529027641081856));
if ((((($l41) ? (((($l26 >> 56) & 255)) & 31) : $t2119) === 0))) { goto B7854; }
$t2121 = namespace\__loadI32($l20 + 8);
$l41 = (namespace\__loadI328U((($l41) ? (($l20 + 8) & 0xFFFFFFFF) : $t2121)));
$l20 = 32;
B7876:
if (((namespace\__s32((namespace\__s8_32($l20 & 255))) < namespace\__s32(0)))) { goto B7854; }
if (((namespace\__s32((namespace\__s8_32($l41 & 255))) < namespace\__s32(0)))) { goto B7854; }
$t2125 = namespace\__loadI328U($l21 + 129);
$t2126 = namespace\__loadI328U($l21 + 130);
$t2127 = F91::run($l2, $l30, $l20 & 255, $l41 & 255, $l121, ((int)(($l143 == (0.0)))) & ((int)(($t2125 !== 1))), $t2126);
$l114 = $l114 + $t2127;
B7854:
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
continue 1;
}
B7840:
$l24 = (namespace\__loadI64($l15 + 11304));
if ((($l24 === 0))) { goto B7927; }
namespace\__storeI64($l15 + 11304, (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1)));
B7927:
if (((((int)(((\ceil(((($l116 + ($l117 + $l114)) * (85.33333333333333)) + (-1.0E-6)))) <= $l122))) === 0))) { goto B7817; }
goto B7584;
B7818:
if (($l23)) { goto B7584; }
B7817:
if (($l36)) { goto B7941; }
if ((($l33 > 253))) { goto B7941; }
if ((((namespace\__loadI328U($l25)) !== 1))) { goto B7941; }
if (((namespace\__loadI328U($l25 + 32)))) { goto B7949; }
if ((((namespace\__loadI328U($l25 + 131)) !== 3))) { goto B7941; }
B7949:
$t2140 = namespace\__loadI32($l15 + 11128);
$t2141 = namespace\__loadI64($l15 + 11136);
$t2142 = namespace\__loadI64($l15 + 11144);
F1436::run($t2140, $t2141, $t2142);
$l20 = 0;
$l121 = 0.0;
if (($l32)) { goto B7963; }
$l93 = 0;
$l114 = $l89;
$l117 = $l88;
$l82 = $l99;
$l12 = 0;
$l125 = $l90;
goto B7144;
B7963:
$l125 = (\is_int($v64 = $l90 + 1) ? $v64 : namespace\__add64($l90, 1));
if ((($l125 === 0))) { goto B7595; }
goto B7585;
B7941:
$l23 = (int)(($l33 > 253));
if (($l23)) { goto B7981; }
if (((((($l42 & 1) | $l55) & 255) === 0))) { goto B7981; }
if (((namespace\__loadI328U($l25)))) { goto B7981; }
F1464::run(($l15 + 9264) & 0xFFFFFFFF, $l2, $l25, (($l113 - $l118) - $l116) - $l58, (int)(($l82 === $l29)));
if ((((namespace\__loadI328U($l15 + 9264)) === 0))) { goto B7980; }
$t2151 = namespace\__loadI32($l15 + 11128);
$t2152 = namespace\__loadI64($l15 + 11136);
$t2153 = namespace\__loadI64($l15 + 11144);
F1436::run($t2151, $t2152, $t2153);
$t2154 = namespace\__loadI64($l15 + 11680);
F836::run(($l15 + 11296) & 0xFFFFFFFF, $t2154);
F1242::run(($l15 + 11672) & 0xFFFFFFFF, $l78);
if (($l32)) { goto B8002; }
$l125 = $l90;
goto B8001;
B8002:
$l125 = (\is_int($v64 = $l90 + 1) ? $v64 : namespace\__add64($l90, 1));
if ((($l125 === 0))) { goto B7594; }
B8001:
$l93 = (namespace\__loadI64($l15 + 11680));
F1242::run(($l15 + 11672) & 0xFFFFFFFF, $l77);
goto B7586;
B7981:
if ((($l36 | ($l40 ^ 4294967295)) & 1)) { goto B7979; }
$t2159 = namespace\__loadI32($l15 + 11128);
$t2160 = namespace\__loadI64($l15 + 11136);
$t2161 = namespace\__loadI64($l15 + 11144);
F1436::run($t2159, $t2160, $t2161);
goto B7587;
B7980:
if (((($l29 ^ \PHP_INT_MIN) < ($l82 ^ \PHP_INT_MIN)))) { goto B7588; }
B7979:
if ((!(($l29 ^ \PHP_INT_MIN) < ($l115 ^ \PHP_INT_MIN)))) { goto B8028; }
$l22 = (namespace\__loadI64($l15 + 11304));
namespace\__storeI64($l15 + 11304, ((($l115 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN))) ? $l115 : $l22);
namespace\__storeI64($l15 + 632, (namespace\__loadI64($l15 + 11144)));
namespace\__storeI64($l15 + 624, (namespace\__loadI64($l15 + 11136)));
namespace\__storeI64($l15 + 616, (namespace\__loadI64($l15 + 11128)));
F1434::run(($l15 + 616) & 0xFFFFFFFF);
$t2168 = namespace\__loadI32($l15 + 11128);
$t2169 = namespace\__loadI64($l15 + 11136);
$t2170 = namespace\__loadI64($l15 + 11144);
F1436::run($t2168, $t2169, $t2170);
$t2171 = namespace\__loadI64($l15 + 11216);
F1436::run($l45, $l37, $t2171);
namespace\__storeI64($l15 + 11216, (namespace\__loadI64($l15 + 632)));
namespace\__storeI64($l15 + 11208, (namespace\__loadI64($l15 + 624)));
namespace\__storeI64($l15 + 11200, (namespace\__loadI64($l15 + 616)));
$l121 = 0.0;
$l93 = 0;
if ((($l124 === -1))) { goto B7589; }
$t2176 = namespace\__loadI64($l15 + 11680);
if ((!(($l124 ^ \PHP_INT_MIN) < ($t2176 ^ \PHP_INT_MIN)))) { goto B7593; }
$t2178 = namespace\__loadI32($l15 + 11672);
namespace\__copy($__bloodpdfEngineM, ($l15 + 8912) & 0xFFFFFFFF, ($t2178 + (namespace\__mul32((($l124 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF, 352);
F1243::run(($l15 + 8912) & 0xFFFFFFFF);
$l23 = (namespace\__loadI32($l15 + 9236));
$l3 = (F1342::run($l2, $l23, 8208)) & 1;
$l22 = ($l3) ? 3 : 1;
$l3 = ($l3) ? 1049185 : 1089550;
$l21 = (namespace\__loadI328U($l15 + 8912));
if ((($l21 > 7))) { goto B8070; }
if ((((1 << ($l21 & 31)) & 0xFFFFFFFF) & 180)) { goto B8069; }
B8070:
F1249::run(($l15 + 8912) & 0xFFFFFFFF);
B8069:
namespace\__store24($l15 + 8920, 0, $l22, $l3);
namespace\__storeI328($l15 + 8912, 0);
namespace\__storeI328($l15 + 9257, (int)(($l23 > 13)));
$l22 = (namespace\__loadI64($l15 + 11304));
$l24 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
if (((($l22 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B7592; }
$t2186 = namespace\__loadI32($l15 + 11296);
$l3 = ((($l24 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l24 = (namespace\__loadI64((($t2186 + $l3) & 0xFFFFFFFF)));
$l22 = (namespace\__loadI64($l15 + 11680));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B7591; }
$l23 = ((namespace\__loadI32($l15 + 11672)) + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l23 + 344)) !== 1))) { goto B8099; }
$t2193 = namespace\__loadI32($l23 + 312);
$t2194 = namespace\__loadI32($l15 + 9224);
if ((($t2193 !== $t2194))) { goto B8099; }
namespace\__copy($__bloodpdfEngineM, ($l15 + 8560) & 0xFFFFFFFF, $l23, 352);
F1243::run(($l15 + 8560) & 0xFFFFFFFF);
$t2196 = namespace\__loadI32($l15 + 11296);
$t2197 = namespace\__loadI64($l15 + 11680);
namespace\__storeI64((($t2196 + $l3) & 0xFFFFFFFF), $t2197);
namespace\__storeF64($l15 + 9184, (namespace\__loadF64($l15 + 8832)));
namespace\__storeI64($l15 + 8832, 0);
F1242::run(($l15 + 11672) & 0xFFFFFFFF, ($l15 + 8560) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l15 + 11680));
B8099:
F836::run(($l15 + 11296) & 0xFFFFFFFF, $l22);
F1242::run(($l15 + 11672) & 0xFFFFFFFF, ($l15 + 8912) & 0xFFFFFFFF);
goto B7589;
B8028:
if ((($l23 | (($l31 | ((($l42 & 2) >> (1 & 31)) | $l51)) ^ 4294967295)) & 1)) { goto B7584; }
if (((namespace\__loadI328U($l25)))) { goto B8127; }
F1464::run(($l15 + 7848) & 0xFFFFFFFF, $l2, $l25, (($l113 - $l118) - $l116) - $l58, (int)(($l82 === $l29)));
if ((((namespace\__loadI328U($l15 + 7848)) === 0))) { goto B8127; }
$t2205 = namespace\__loadI32($l15 + 11128);
$t2206 = namespace\__loadI64($l15 + 11136);
$t2207 = namespace\__loadI64($l15 + 11144);
F1436::run($t2205, $t2206, $t2207);
$t2208 = namespace\__loadI64($l15 + 11680);
F836::run(($l15 + 11296) & 0xFFFFFFFF, $t2208);
F1242::run(($l15 + 11672) & 0xFFFFFFFF, $l76);
if (($l32)) { goto B8143; }
$l125 = $l90;
goto B8142;
B8143:
$l125 = (\is_int($v64 = $l90 + 1) ? $v64 : namespace\__add64($l90, 1));
if ((($l125 === 0))) { goto B7590; }
B8142:
$l93 = (namespace\__loadI64($l15 + 11680));
F1242::run(($l15 + 11672) & 0xFFFFFFFF, $l75);
goto B7586;
B8127:
if (($l36)) { goto B7584; }
$t2213 = namespace\__loadI32($l15 + 11128);
$t2214 = namespace\__loadI64($l15 + 11136);
$t2215 = namespace\__loadI64($l15 + 11144);
F1436::run($t2213, $t2214, $t2215);
goto B7587;
B7603:
namespace\f48(508481133, 1447);
namespace\__trap();
B7602:
namespace\f48(508481133, 1511);
namespace\__trap();
B7601:
namespace\f48(508481133, 1509);
namespace\__trap();
B7600:
namespace\f52(508481133, 1572);
namespace\__trap();
B7599:
namespace\f52(508481133, 1617);
namespace\__trap();
B7598:
namespace\f48(508481133, 1745);
namespace\__trap();
B7597:
namespace\f48(1133300638, 8);
namespace\__trap();
B7596:
namespace\f48(1133300638, 16);
namespace\__trap();
B7595:
namespace\f45(508481133, 1799);
namespace\__trap();
B7594:
namespace\f45(508481133, 1850);
namespace\__trap();
B7593:
namespace\f48(508481133, 1905);
namespace\__trap();
B7592:
namespace\f45(508481133, 1932);
namespace\__trap();
B7591:
namespace\f48(508481133, 1937);
namespace\__trap();
B7590:
namespace\f45(508481133, 2028);
namespace\__trap();
B7589:
$l12 = 0;
$l114 = $l89;
$l117 = $l88;
$l82 = $l99;
$l20 = 0;
goto B7144;
B7588:
$t2216 = namespace\__loadI32($l15 + 11128);
$t2217 = namespace\__loadI64($l15 + 11136);
$t2218 = namespace\__loadI64($l15 + 11144);
F1436::run($t2216, $t2217, $t2218);
B7587:
$l20 = 0;
$l121 = 0.0;
$l114 = $l89;
$l117 = $l88;
$l82 = $l99;
$l125 = $l90;
goto B7144;
B7586:
$l20 = 0;
$l121 = 0.0;
$l12 = 1;
B7585:
$l114 = $l89;
$l117 = $l88;
$l82 = $l99;
goto B7144;
B7584:
F836::run(($l15 + 11296) & 0xFFFFFFFF, $l22);
if (($l32)) { goto B8240; }
$l12 = 0;
$l93 = 0;
goto B8239;
B8240:
$l90 = (\is_int($v64 = $l90 + 1) ? $v64 : namespace\__add64($l90, 1));
if ((($l90 === 0))) { goto B8238; }
B8239:
$l118 = $l118 + $l38;
continue 3;
B8238:
namespace\f45(508481133, 2063);
namespace\__trap();
B7180:
$l3 = (namespace\__loadI328U($l23 + 49));
$t2222 = namespace\__loadF64((($l23 + (($l3) ? 40 : 24)) & 0xFFFFFFFF));
$t2223 = namespace\__loadF64((($l23 + (($l3) ? 32 : 16)) & 0xFFFFFFFF));
$l38 = $t2222 + $t2223;
$l3 = (namespace\__loadI32($l23 + 8));
$l23 = (namespace\__loadI328U($l23 + 48));
if (($l23)) { goto B8264; }
if ((((\ceil(((($l122 + ($l91 + $l38)) * (85.33333333333333)) + (-1.0E-6)))) <= ((\floor((($l143 * (85.33333333333333)) + (1.0E-6)))) + (1.0))))) { goto B8264; }
if ((!(($l29 ^ \PHP_INT_MIN) < ($l115 ^ \PHP_INT_MIN)))) { goto B8264; }
$l22 = (namespace\__loadI64($l15 + 11304));
namespace\__storeI64($l15 + 11304, ((($l115 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN))) ? $l115 : $l22);
namespace\__storeI64($l15 + 632, (namespace\__loadI64($l15 + 11144)));
namespace\__storeI64($l15 + 624, (namespace\__loadI64($l15 + 11136)));
namespace\__storeI64($l15 + 616, (namespace\__loadI64($l15 + 11128)));
F1434::run(($l15 + 616) & 0xFFFFFFFF);
$t2233 = namespace\__loadI32($l15 + 11128);
$t2234 = namespace\__loadI64($l15 + 11136);
$t2235 = namespace\__loadI64($l15 + 11144);
F1436::run($t2233, $t2234, $t2235);
$t2236 = namespace\__loadI64($l15 + 11216);
F1436::run($l45, $l97, $t2236);
namespace\__storeI64($l15 + 11216, (namespace\__loadI64($l15 + 632)));
namespace\__storeI64($l15 + 11208, (namespace\__loadI64($l15 + 624)));
namespace\__storeI64($l15 + 11200, (namespace\__loadI64($l15 + 616)));
goto B7169;
B8264:
F836::run(($l15 + 11296) & 0xFFFFFFFF, $l22);
if (((((int)(($l97 === 0))) === 0))) { goto B8299; }
$l97 = 0;
goto B8298;
B8299:
if ((((namespace\__loadI32((((($l45 + (namespace\__mul32((($l97 & 0xFFFFFFFF)), 240))) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF))) !== $l3))) { goto B8298; }
$l97 = (\is_int($v64 = $l97 + -1) ? $v64 : namespace\__add64($l97, -1));
namespace\__copy($__bloodpdfEngineM, ($l15 + 10352) & 0xFFFFFFFF, ($l45 + (namespace\__mul32((($l97 & 0xFFFFFFFF)), 240))) & 0xFFFFFFFF, 240);
namespace\f64($l59);
B8298:
if ((($l23 === 0))) { goto B8312; }
$l122 = $l122 - $l38;
if (((((int)(($l122 >= (0.0)))) === 0))) { goto B8315; }
if ((($l122 != (0.0)))) { goto B8312; }
B8315:
$l122 = 0.0;
B8312:
$l26 = (\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1));
if ((($l26 === 0))) { goto B8324; }
$l91 = $l91 + $l38;
continue 1;
B8324:
break;
}
namespace\f45(508481133, 1364);
namespace\__trap();
B7170:
namespace\__storeI64($l15 + 11208, $l97);
$l25 = (F1435::run((namespace\__loadI32($l23 + 8))));
$l98 = (namespace\__loadI64($l15 + 11304));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN)))) { goto B8344; }
$l3 = ((((namespace\__loadI32($l15 + 11296)) + (((($l98 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l37 = (namespace\__loadI64($l15 + 11680));
$l21 = (namespace\__loadI32($l15 + 11672));
$l24 = $l98;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l29 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B8344; }
$l16 = (namespace\__loadI64($l3));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B8343; }
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
$l20 = ($l21 + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
$t2258 = ((namespace\__loadI328U($l20)) + 4294967295) & 0xFFFFFFFF;
if ($t2258 === 0) { goto B8365; } elseif ($t2258 === 1) { goto B8344; } elseif ($t2258 === 2) { goto B8344; } elseif ($t2258 === 3) { goto B8344; } elseif ($t2258 === 4) { goto B8365; } elseif ($t2258 === 5) { goto B8366; } elseif ($t2258 === 6) { goto B8366; } else { goto B8344; }
B8366:
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
B8365:
break;
}
$l3 = (namespace\__loadI328U($l20 + 131));
if ((($l3 === 1))) { goto B8344; }
if ((!(($l24 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN)))) { goto B8342; }
if ((($l3 === 2))) { goto B8344; }
$l124 = -1;
$l24 = (namespace\__loadI64($l15 + 11136));
if (((($l97 | $l24) === 0))) { goto B8386; }
namespace\__storeI64($l15 + 632, (namespace\__loadI64($l15 + 11216)));
namespace\__storeI64($l15 + 624, (namespace\__loadI64($l15 + 11208)));
namespace\__storeI64($l15 + 616, (namespace\__loadI64($l15 + 11200)));
F1434::run(($l15 + 616) & 0xFFFFFFFF);
$t2268 = namespace\__loadI32($l15 + 11128);
$t2269 = namespace\__loadI64($l15 + 11144);
F1436::run($t2268, $l24, $t2269);
namespace\__storeI64($l15 + 11144, (namespace\__loadI64($l15 + 632)));
namespace\__storeI64($l15 + 11136, (namespace\__loadI64($l15 + 624)));
namespace\__storeI64($l15 + 11128, (namespace\__loadI64($l15 + 616)));
B8386:
$l125 = $l26;
$l115 = $l98;
B8344:
$l3 = (namespace\__loadI328U($l25 + 236));
if ((((namespace\__loadI328U($l25 + 237)) !== 1))) { goto B8414; }
$t2276 = namespace\__loadF64($l25 + 120);
$t2277 = namespace\__loadF64($l25 + 112);
$l58 = $t2276 + $t2277;
if (((($l3 & 1) === 0))) { goto B8341; }
$l3 = 96;
$l21 = 104;
goto B8413;
B8414:
$t2279 = namespace\__loadF64($l25 + 104);
$t2280 = namespace\__loadF64($l25 + 96);
$l58 = $t2279 + $t2280;
if (((($l3 & 1) === 0))) { goto B8341; }
$l3 = 120;
$l21 = 112;
B8413:
$t2282 = namespace\__loadF64((($l25 + $l21) & 0xFFFFFFFF));
$t2283 = namespace\__loadF64((($l25 + $l3) & 0xFFFFFFFF));
$l38 = $t2282 + $t2283;
goto B8340;
B8343:
namespace\f48(508481133, 1119);
namespace\__trap();
B8342:
namespace\f48(508481133, 1144);
namespace\__trap();
B8341:
$l38 = 0.0;
B8340:
$l118 = $l91 + $l58;
if ((((\ceil(((($l38 + ($l122 + $l118)) * (85.33333333333333)) + (-1.0E-6)))) <= ((\floor((($l143 * (85.33333333333333)) + (1.0E-6)))) + (1.0))))) { goto B7168; }
if ((!(($l29 ^ \PHP_INT_MIN) < ($l115 ^ \PHP_INT_MIN)))) { goto B7168; }
$l22 = (namespace\__loadI64($l15 + 11304));
namespace\__storeI64($l15 + 11304, ((($l115 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN))) ? $l115 : $l22);
namespace\__storeI64($l15 + 632, (namespace\__loadI64($l15 + 11144)));
namespace\__storeI64($l15 + 624, (namespace\__loadI64($l15 + 11136)));
namespace\__storeI64($l15 + 616, (namespace\__loadI64($l15 + 11128)));
F1434::run(($l15 + 616) & 0xFFFFFFFF);
$t2290 = namespace\__loadI32($l15 + 11128);
$t2291 = namespace\__loadI64($l15 + 11136);
$t2292 = namespace\__loadI64($l15 + 11144);
F1436::run($t2290, $t2291, $t2292);
$t2293 = namespace\__loadI64($l15 + 11216);
F1436::run($l45, $l97, $t2293);
namespace\__storeI64($l15 + 11216, (namespace\__loadI64($l15 + 632)));
namespace\__storeI64($l15 + 11208, (namespace\__loadI64($l15 + 624)));
namespace\__storeI64($l15 + 11200, (namespace\__loadI64($l15 + 616)));
B7169:
$l12 = 0;
$l121 = 0.0;
$l93 = 0;
$l20 = 0;
goto B7144;
B7168:
$t2297 = namespace\__loadI32($l23 + 8);
F163::run(($l15 + 10592) & 0xFFFFFFFF, $t2297);
F836::run(($l15 + 11296) & 0xFFFFFFFF, $l22);
F1445::run(($l15 + 11200) & 0xFFFFFFFF, ($l15 + 10592) & 0xFFFFFFFF);
$l90 = (\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1));
if ((($l90 === 0))) { goto B8486; }
$l116 = $l122 + $l38;
$l12 = 0;
$l37 = (namespace\__loadI64($l15 + 11208));
$l45 = (namespace\__loadI32($l15 + 11200));
$l113 = $l143;
$l89 = $l114;
$l88 = $l117;
$l99 = $l82;
continue 2;
B8486:
namespace\f45(508481133, 1269);
namespace\__trap();
B7167:
if (((((($l20 + 4294967293) & 0xFFFFFFFF) & 255) > 253))) { goto B8506; }
if ((($l3 === 0))) { goto B8506; }
$l22 = (namespace\__loadI64($l15 + 11304));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B8506; }
if ((($l38 == (0.0)))) { goto B8515; }
if ((((\ceil(((($l122 + ($l91 + $l38)) * (85.33333333333333)) + (-1.0E-6)))) <= ((\floor((($l143 * (85.33333333333333)) + (1.0E-6)))) + (1.0))))) { goto B8515; }
if ((($l115 !== $l29))) { goto B8506; }
B8515:
$l125 = (\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1));
if ((($l125 === 0))) { goto B8505; }
$l124 = ($l30) ? $l26 : -1;
$l24 = (namespace\__loadI64($l15 + 11136));
if (((($l97 | $l24) === 0))) { goto B8527; }
namespace\__storeI64($l15 + 632, (namespace\__loadI64($l15 + 11216)));
namespace\__storeI64($l15 + 624, (namespace\__loadI64($l15 + 11208)));
namespace\__storeI64($l15 + 616, (namespace\__loadI64($l15 + 11200)));
F1434::run(($l15 + 616) & 0xFFFFFFFF);
$t2314 = namespace\__loadI32($l15 + 11128);
$t2315 = namespace\__loadI64($l15 + 11144);
F1436::run($t2314, $l24, $t2315);
namespace\__storeI64($l15 + 11144, (namespace\__loadI64($l15 + 632)));
namespace\__storeI64($l15 + 11136, (namespace\__loadI64($l15 + 624)));
namespace\__storeI64($l15 + 11128, (namespace\__loadI64($l15 + 616)));
B8527:
$l115 = $l22;
B8506:
$l90 = (\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1));
if ((($l90 === 0))) { goto B7146; }
$l12 = 0;
$l37 = $l97;
$l116 = $l122;
$l118 = $l91;
$l113 = $l143;
$l89 = $l114;
$l88 = $l117;
$l99 = $l82;
continue 1;
B8505:
break;
}
break;
}
namespace\f45(508481133, 1054);
namespace\__trap();
B7146:
namespace\f45(508481133, 1082);
namespace\__trap();
B7145:
$l121 = (namespace\__loadF64($l23 + 216));
if (((((int)(($l121 >= (0.0)))) === 0))) { goto B8575; }
if ((($l121 != (0.0)))) { goto B8574; }
B8575:
$l121 = 0.0;
B8574:
$l20 = 1;
$l12 = 0;
B7144:
namespace\__storeI64($l15 + 7824, 0);
namespace\__storeI64($l15 + 7832, 0);
namespace\__storeI64($l15 + 7840, 0);
$t2323 = namespace\__loadI32($l15 + 11296);
$l26 = (namespace\__loadI64($l15 + 11304));
$l23 = ((($t2323 + (((($l26 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l21 = (namespace\__loadI32($l15 + 11672));
$l37 = (namespace\__loadI64($l15 + 11680));
$l24 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = $l24;
if ((!(($l29 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B8606; }
$l24 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B8612; }
$l22 = (namespace\__loadI64($l23));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B8611; }
$l3 = ($l21 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
$t2332 = ((namespace\__loadI328U($l3)) + 4294967295) & 0xFFFFFFFF;
if ($t2332 === 0) { goto B8620; } elseif ($t2332 === 1) { goto B8606; } elseif ($t2332 === 2) { goto B8606; } elseif ($t2332 === 3) { goto B8606; } elseif ($t2332 === 4) { goto B8605; } elseif ($t2332 === 5) { goto B8606; } elseif ($t2332 === 6) { goto B8621; } else { goto B8606; }
B8621:
F836::run(($l15 + 7824) & 0xFFFFFFFF, $l22);
goto B8605;
B8620:
if ((((namespace\__loadI328U($l3 + 32)) !== 1))) { goto B8610; }
goto B8605;
B8612:
namespace\f48(508481133, 2090);
namespace\__trap();
B8611:
namespace\f48(508481133, 2087);
namespace\__trap();
B8610:
if (($l20)) { goto B8606; }
if ((((namespace\__loadI328U($l3 + 131)) === 3))) { goto B8605; }
B8606:
$l22 = (namespace\__loadI64($l15 + 7832));
if ((($l22 === 0))) { goto B8602; }
$l24 = (namespace\__loadI64($l15 + 11304));
namespace\__storeI64($l15 + 11304, ((($l16 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN))) ? $l16 : $l24);
$l3 = (namespace\__loadI32($l15 + 7824));
$l23 = ((($l3 + (((($l22 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === 0))) { goto B8601; }
$t2343 = namespace\__loadI64($l23);
F836::run(($l15 + 11296) & 0xFFFFFFFF, $t2343);
$l23 = ($l23 + 4294967288) & 0xFFFFFFFF;
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
continue 1;
}
B8605:
$l23 = ($l23 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
B8602:
if ((((namespace\__loadI64($l15 + 7840)) === 0))) { goto B8600; }
namespace\f80((namespace\__loadI6432U($l15 + 7824)));
goto B8600;
B8601:
if ((((namespace\__loadI64($l15 + 7840)) === 0))) { goto B8679; }
namespace\f80($l3);
B8679:
$l16 = (namespace\__loadI64($l15 + 11304));
B8600:
if ((($l20 ^ 4294967295) & ((int)(!(($l29 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))))) { goto B8689; }
$l58 = $l68;
if ((($l68 > $l121))) { goto B8693; }
$l58 = $l121;
if ((($l68 != $l121))) { goto B8693; }
$l58 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l121))[1]) & $l79)))[1];
B8693:
$l22 = (namespace\__loadI64($l15 + 11304));
$l37 = ((($l22 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN))) ? $l29 : $l22;
$l26 = ((($l29 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN))) ? $l16 : $l29;
$l98 = (namespace\__loadI64($l15 + 11680));
$l3 = (namespace\__loadI32($l15 + 11672));
$l21 = (namespace\__loadI32($l15 + 11296));
$l22 = $l29;
goto B8688;
B8689:
$t2357 = namespace\__loadI32($l15 + 11152);
$t2358 = namespace\__loadI64($l15 + 11160);
$t2359 = namespace\__loadI64($l15 + 11168);
F1436::run($t2357, $t2358, $t2359);
$t2360 = namespace\__loadI32($l15 + 11176);
$t2361 = namespace\__loadI64($l15 + 11184);
$t2362 = namespace\__loadI64($l15 + 11192);
F1436::run($t2360, $t2361, $t2362);
goto B1424;
B8688:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = ($l21 + (((($l22 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l26 === $l22))) { goto B8727; }
if ((($l37 === $l22))) { goto B1423; }
$l24 = (namespace\__loadI64($l23));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN)))) { goto B1422; }
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l23 = ($l23 + 8) & 0xFFFFFFFF;
$l38 = (namespace\__loadF64((($l3 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 216));
if ((($l58 > $l38))) { continue 1; }
if ((($l38 != $l38))) { continue 1; }
break;
}
$l58 = (($l58 == $l38)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l38))[1]) & (\unpack('q', \pack('e', $l58))[1]))))[1]) : $l38;
continue 1;
B8727:
break;
}
$l22 = (namespace\__loadI64($l13 + 8));
if ((($l22 === 0))) { goto B8753; }
if (((((int)(($l58 > ($l83 + (0.01))))) === 0))) { goto B8753; }
if ((($l34 === $l48))) { goto B8753; }
if ((((namespace\__loadI64($l15 + 11112)) !== 0))) { goto B8753; }
$t2376 = namespace\__loadI32($l13);
F1003::run(($l15 + 352) & 0xFFFFFFFF, $t2376, $l22, $l4, $l6, $l84, $l84 + $l58);
if ((((namespace\__loadF64($l15 + 352)) > ($l117 + (0.01))))) { goto B8767; }
if (((((int)(((namespace\__loadF64($l15 + 360)) < (($l114 + $l117) + (-0.01))))) === 0))) { goto B8753; }
B8767:
$t2381 = namespace\__loadI32($l15 + 11104);
$t2382 = namespace\__loadI64($l15 + 11120);
F1465::run($t2381, 0, $t2382);
$t2383 = namespace\__loadI32($l15 + 11152);
$t2384 = namespace\__loadI64($l15 + 11160);
$t2385 = namespace\__loadI64($l15 + 11168);
F1436::run($t2383, $t2384, $t2385);
$l22 = (namespace\__loadI64($l15 + 11304));
namespace\__storeI64($l15 + 11304, ((($l29 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN))) ? $l29 : $l22);
$t2387 = namespace\__loadI32($l15 + 11200);
$t2388 = namespace\__loadI64($l15 + 11208);
$t2389 = namespace\__loadI64($l15 + 11216);
F1436::run($t2387, $t2388, $t2389);
namespace\__storeI64($l15 + 11216, (namespace\__loadI64($l15 + 11192)));
namespace\__storeI64($l15 + 11208, (namespace\__loadI64($l15 + 11184)));
namespace\__storeI64($l15 + 11200, (namespace\__loadI64($l15 + 11176)));
$l34 = ($l34 + 1) & 0xFFFFFFFF;
$l83 = $l58;
continue 1;
B8753:
break;
}
$t2393 = namespace\__loadI32($l15 + 11176);
$t2394 = namespace\__loadI64($l15 + 11184);
$t2395 = namespace\__loadI64($l15 + 11192);
F1436::run($t2393, $t2394, $t2395);
$l23 = (namespace\f69(($l15 + 11272) & 0xFFFFFFFF, 56, 1016962267));
namespace\__storeF64($l23 + 48, $l121);
namespace\__storeF64($l23 + 40, $l84);
namespace\__storeF64($l23 + 32, $l114);
namespace\__storeF64($l23 + 24, $l117);
namespace\__storeI328($l23 + 16, $l20);
namespace\__storeI64($l23 + 8, $l16);
namespace\__storeI64($l23, $l29);
$l23 = (namespace\f69(($l15 + 11248) & 0xFFFFFFFF, 24, 1016962267));
namespace\__storeI64($l23 + 16, (namespace\__loadI64($l15 + 11168)));
namespace\__storeI64($l23 + 8, (namespace\__loadI64($l15 + 11160)));
namespace\__storeI64($l23, (namespace\__loadI64($l15 + 11152)));
namespace\__storeI64($l15 + 3888, (namespace\__loadI64($l15 + 11200)));
namespace\__storeI64($l15 + 3896, (namespace\__loadI64($l15 + 11208)));
namespace\__storeI64($l15 + 3904, (namespace\__loadI64($l15 + 11216)));
F1434::run(($l15 + 3888) & 0xFFFFFFFF);
$l23 = (namespace\f69(($l15 + 11224) & 0xFFFFFFFF, 24, 1016962267));
namespace\__storeI64($l23 + 16, (namespace\__loadI64($l15 + 3904)));
namespace\__storeI64($l23 + 8, (namespace\__loadI64($l15 + 3896)));
namespace\__storeI64($l23, (namespace\__loadI64($l15 + 3888)));
$l85 = (\is_int($v64 = $l85 + 1) ? $v64 : namespace\__add64($l85, 1));
if ((($l85 === 0))) { goto B1421; }
$l84 = $l84 + $l58;
$l34 = 0;
$l83 = $l68;
B1424:
$l20 = (namespace\__loadI32($l15 + 11104));
$l24 = (namespace\__loadI64($l15 + 11112));
if ((($l24 === 0))) { goto B8847; }
$l16 = (namespace\__loadI64($l15 + 11120));
$l22 = $l24;
$l23 = $l20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === 0))) { goto B8846; }
$l3 = (namespace\__loadI328U((($l23 + 145) & 0xFFFFFFFF)));
$l21 = (namespace\__loadI328U((($l23 + 144) & 0xFFFFFFFF)));
namespace\__copy($__bloodpdfEngineM, ($l15 + 7712) & 0xFFFFFFFF, $l23, 112);
namespace\__storeI64($l15 + 7704, (namespace\__loadI64((($l23 + 136) & 0xFFFFFFFF))));
namespace\__storeI64($l15 + 7696, (namespace\__loadI64((($l23 + 128) & 0xFFFFFFFF))));
namespace\__storeI64($l15 + 7688, (namespace\__loadI64((($l23 + 120) & 0xFFFFFFFF))));
namespace\__storeI64($l15 + 7680, (namespace\__loadI64((($l23 + 112) & 0xFFFFFFFF))));
F1001::run($l1, ($l15 + 7712) & 0xFFFFFFFF, ($l15 + 7680) & 0xFFFFFFFF, $l21, $l3, $l4, $l6, $l8, $l9, $l84, $l13, $l14);
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l23 = ($l23 + 152) & 0xFFFFFFFF;
continue 1;
}
B8847:
$t2420 = namespace\__loadI64($l15 + 11120);
F1465::run($l20, 0, $t2420);
goto B1420;
B8846:
$l22 = (namespace\__loadI64(0 + 1299352));
$l26 = $l22 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l26 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1)))) | ($l22 & -4294967296));
F1465::run($l20, ($l20) ? ((($l16 === 0)) ? $l24 : 0) : $l24, $l16);
namespace\__storeI6432(0 + 1299352, $l22);
goto B1420;
B1423:
namespace\f48(508481133, 2199);
namespace\__trap();
B1422:
namespace\f48(508481133, 2196);
namespace\__trap();
B1421:
namespace\f45(508481133, 2292);
namespace\__trap();
B1420:
$l81 = $l93;
$l43 = $l12;
$l35 = $l125;
continue 1;
}
B138:
$__bloodpdfEngineG0 = ($l15 + 14032) & 0xFFFFFFFF;
}
}
