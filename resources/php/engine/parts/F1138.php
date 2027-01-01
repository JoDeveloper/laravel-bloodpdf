<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1138 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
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
$l67 = 0.0;
$l68 = 0.0;
$l69 = 0.0;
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
$l84 = 0.0;
$l85 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 10448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = (namespace\__loadI64($l1 + 2864));
if ((($l11 === 0))) { goto B80; }
$l12 = (namespace\__loadI32($l1 + 2856));
if ((((namespace\__loadI64($l1 + 2872)) !== 0))) { goto B87; }
namespace\__store24($l10 + 5096, 0, $l11, $l12);
F738::run(($l10 + 5096) & 0xFFFFFFFF, $l11, $l11, 814964079);
$l12 = (namespace\__loadI32($l10 + 5096));
$l11 = (namespace\__loadI64($l10 + 5104));
namespace\__store24($l1 + 2856, (namespace\__loadI64($l10 + 5112)), $l11, $l12);
B87:
$t8 = namespace\__loadI64($l12 + 2560);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN)))) { goto B106; }
$t10 = namespace\__loadI32($l12 + 2552);
$l13 = namespace\__mul32((($l2 & 0xFFFFFFFF)), 584);
$l14 = (namespace\__loadI64((((($t10 + $l13) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF)));
if (((($l3 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B110; }
namespace\__zero24($l0);
goto B79;
B110:
$l15 = ($l1 + 1304) & 0xFFFFFFFF;
$l16 = ($l1 + 2144) & 0xFFFFFFFF;
$l17 = ($l1 + 1896) & 0xFFFFFFFF;
$l18 = ($l1 + 2616) & 0xFFFFFFFF;
F739::run(($l10 + 5096) & 0xFFFFFFFF, $l12, $l15, $l16, $l17, $l18, $l9, 1);
namespace\__zero24($l10 + 5072);
namespace\f78(($l10 + 56) & 0xFFFFFFFF, 0, 0, 0, 104, 48, 0, 3925885365);
namespace\__storeI64($l10 + 5056, 0);
namespace\__storeI32($l10 + 5052, 0);
namespace\__storeI64($l10 + 5064, (namespace\__loadI64($l10 + 72)));
namespace\__storeI6432($l10 + 5048, (namespace\__loadI64($l10 + 56)));
$l19 = (($l6 > (0.0))) ? $l5 : (0.0);
$l20 = ($l12 + 2576) & 0xFFFFFFFF;
$l21 = $l4 + (0.02);
$l22 = ((($l10 + 10368) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l23 = ($l10 + 9464) & 0xFFFFFFFF;
$l24 = ((($l10 + 80) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l25 = ($l10 + 9200) & 0xFFFFFFFF;
$l26 = ($l10 + 7872) & 0xFFFFFFFF;
$l27 = $l3;
$l28 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = $l27;
if ((!(($l11 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B160; }
$t16 = namespace\__loadI64($l12 + 2560);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t16 ^ \PHP_INT_MIN)))) { goto B158; }
$l29 = ((namespace\__loadI32($l12 + 2552)) + $l13) & 0xFFFFFFFF;
$l30 = (namespace\__loadI64((($l29 + 88) & 0xFFFFFFFF)));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B157; }
$l1 = 0;
$t21 = namespace\__loadI64($l10 + 7528);
$l29 = (namespace\__loadI32((($l29 + 80) & 0xFFFFFFFF)));
$l31 = ((($l11 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
$l32 = (namespace\__loadI32((((($l29 + $l31) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF)));
if ((!(($l32 ^ \PHP_INT_MIN) < ($t21 ^ \PHP_INT_MIN)))) { goto B174; }
$l1 = (namespace\__loadI32((((namespace\__loadI32($l10 + 7520)) + (($l32 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B174:
$t27 = namespace\__loadI64($l10 + 5832);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t27 ^ \PHP_INT_MIN)))) { goto B156; }
$t30 = namespace\__loadI328U((((((namespace\__loadI32($l10 + 5824)) + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3082) & 0xFFFFFFFF));
$l33 = 122 >> ($t30 & 31);
$l34 = (int)(!(($l3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)));
if (($l34)) { goto B159; }
if (((($l33 & 1) === 0))) { goto B159; }
if ((((namespace\__loadI64($l10 + 5088)) === 0))) { goto B150; }
namespace\f85((namespace\__loadI6432U($l10 + 5072)));
goto B150;
B160:
if ((((namespace\__loadI64($l10 + 5088)) === 0))) { goto B150; }
namespace\f85((namespace\__loadI6432U($l10 + 5072)));
goto B150;
B159:
$l27 = (F1145::run($l29, $l30, $l11));
namespace\__storeI64($l10 + 5040, (namespace\__loadI64($l10 + 8024)));
namespace\__storeI64($l10 + 5032, (namespace\__loadI64($l10 + 8000)));
namespace\__storeI64($l10 + 5024, (namespace\__loadI64($l10 + 7976)));
namespace\__storeI64($l10 + 5016, (namespace\__loadI64($l10 + 7952)));
namespace\__storeI64($l10 + 5008, (namespace\__loadI64($l10 + 8104)));
namespace\__storeI64($l10 + 5000, (namespace\__loadI64($l10 + 8096)));
namespace\__storeI64($l10 + 4992, (namespace\__loadI64($l10 + 8088)));
$l35 = (namespace\__loadI64($l10 + 9304));
$l36 = (namespace\__loadI64($l10 + 9328));
$l37 = (namespace\__loadI64($l10 + 9280));
$l38 = (namespace\__loadI64($l10 + 9208));
$l30 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if (((($l30 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B155; }
F1146::run(($l10 + 4784) & 0xFFFFFFFF, ($l10 + 5096) & 0xFFFFFFFF, $l12, $l2, $l11, $l8, ($l10 + 5072) & 0xFFFFFFFF);
$l39 = (namespace\__loadI64($l12 + 2560));
if (((($l2 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B154; }
namespace\f48(1962942682, 319);
namespace\__trap();
B158:
namespace\f48(1962942682, 44);
namespace\__trap();
B157:
namespace\f48(1962942682, 44);
namespace\__trap();
B156:
namespace\f48(1962942682, 53);
namespace\__trap();
B155:
namespace\__storeI64($l10 + 10248, 0);
namespace\__storeI64($l10 + 10256, 0);
namespace\__storeI64($l10 + 10264, 0);
namespace\__storeI64($l10 + 10272, 0);
F1147::run(($l10 + 5096) & 0xFFFFFFFF, $l12, $l2);
$l40 = (\is_int($v64 = $l27 - $l11) ? $v64 : namespace\__sub64($l27, $l11));
if (((($l27 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B261; }
$l30 = (namespace\__loadI64($l12 + 2560));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B265; }
$l1 = (namespace\__loadI32($l12 + 2552));
if ((((namespace\__loadI64($l12 + 2568)) !== 0))) { goto B272; }
namespace\__store24($l10 + 9824, 0, $l30, $l1);
F960::run(($l10 + 9824) & 0xFFFFFFFF, $l30, $l30, 2696491695);
$l1 = (namespace\__loadI32($l10 + 9824));
$l30 = (namespace\__loadI64($l10 + 9832));
namespace\__store24($l12 + 2552, (namespace\__loadI64($l10 + 9840)), $l30, $l1);
B272:
$l1 = ($l1 + $l13) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l10 + 10368) & 0xFFFFFFFF, $l1, 80);
namespace\__storeI328($l1, 0);
$t63 = namespace\__loadI64($l12 + 2560);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t63 ^ \PHP_INT_MIN)))) { goto B294; }
$l1 = ((namespace\__loadI32($l12 + 2552)) + $l13) & 0xFFFFFFFF;
$l29 = ($l1 + 104) & 0xFFFFFFFF;
$l41 = (namespace\__loadI64((($l1 + 112) & 0xFFFFFFFF)));
$l32 = ($l1 + 80) & 0xFFFFFFFF;
$l31 = ($l1 + 88) & 0xFFFFFFFF;
$l42 = (namespace\__loadI64((($l1 + 136) & 0xFFFFFFFF)));
$l43 = $l42;
$t68 = namespace\__loadI32((($l1 + 128) & 0xFFFFFFFF));
$l44 = (($l42 === 0)) ? 1299392 : $t68;
$l45 = $l44;
$l30 = (namespace\__loadI64((($l1 + 160) & 0xFFFFFFFF)));
if ((($l30 === 0))) { goto B311; }
$l45 = (namespace\__loadI32((($l1 + 152) & 0xFFFFFFFF)));
$l43 = $l30;
B311:
$l46 = (namespace\__loadI32($l29));
$l47 = (int)(($l41 === 0));
$l29 = (namespace\__loadI32($l32));
$l39 = (namespace\__loadI64($l31));
namespace\__storeI64($l10 + 10352, (namespace\__loadI64((($l1 + 416) & 0xFFFFFFFF))));
namespace\__storeI64($l10 + 10360, (namespace\__loadI64((($l1 + 424) & 0xFFFFFFFF))));
$l48 = (namespace\__loadI64((($l1 + 208) & 0xFFFFFFFF)));
$l49 = (namespace\__loadI64((($l1 + 352) & 0xFFFFFFFF)));
$l31 = (namespace\__loadI32((($l1 + 176) & 0xFFFFFFFF)));
$l50 = (namespace\__loadI64((($l1 + 184) & 0xFFFFFFFF)));
$l51 = (namespace\__loadI32((($l1 + 224) & 0xFFFFFFFF)));
$l52 = (namespace\__loadI64((($l1 + 232) & 0xFFFFFFFF)));
$l53 = (namespace\__loadI32((($l1 + 368) & 0xFFFFFFFF)));
$l54 = (namespace\__loadI64((($l1 + 376) & 0xFFFFFFFF)));
$l55 = (namespace\__loadI328U($l1 + 579));
$l56 = (namespace\__loadI328U($l1 + 578));
$l57 = (namespace\__loadI328U($l1 + 577));
$l58 = (namespace\__loadI328U($l1 + 576));
$l59 = (namespace\__loadF64($l1 + 528));
$l4 = (namespace\__loadF64($l1 + 520));
$l60 = (namespace\__loadI32($l1 + 560));
$l61 = (namespace\__loadI32($l1 + 344));
namespace\__storeI64($l10 + 10344, (namespace\__loadI64((($l1 + 440) & 0xFFFFFFFF))));
namespace\__storeI64($l10 + 10336, (namespace\__loadI64((($l1 + 432) & 0xFFFFFFFF))));
namespace\__storeI64($l10 + 10320, (namespace\__loadI64((($l1 + 448) & 0xFFFFFFFF))));
namespace\__storeI64($l10 + 10328, (namespace\__loadI64((($l1 + 456) & 0xFFFFFFFF))));
namespace\__storeI64($l10 + 10304, (namespace\__loadI64((($l1 + 464) & 0xFFFFFFFF))));
namespace\__storeI64($l10 + 10312, (namespace\__loadI64((($l1 + 472) & 0xFFFFFFFF))));
$l62 = (int)(($l54 === 0));
$l63 = (int)(($l52 === 0));
$l64 = (int)(($l50 === 0));
$l65 = (int)(($l49 === 0));
$l66 = (namespace\__loadI328U($l1 + 572));
$l67 = (namespace\__loadF64($l1 + 552));
$l68 = (namespace\__loadF64($l1 + 544));
$l69 = (namespace\__loadF64($l1 + 536));
$l30 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l32 = 0;
$l73 = 0;
$l74 = (int)(($l40 === 0));
if (($l74)) { goto B393; }
$l73 = (namespace\f272($l40, 8, 2696491695));
$l75 = (namespace\f272($l40, 1, 2696491695));
$l76 = (namespace\f272($l40, 1, 2696491695));
namespace\f78(($l10 + 32) & 0xFFFFFFFF, 0, 0, 0, 24, $l40, 0, 2696491695);
$l71 = ($l73 & 0xFFFFFFFF);
$l72 = ($l75 & 0xFFFFFFFF);
$l70 = ($l76 & 0xFFFFFFFF);
$l32 = (namespace\__loadI32($l10 + 32));
$l73 = (namespace\__loadI64($l10 + 48));
B393:
$l77 = ($l47) ? 1299392 : $l46;
$l62 = ($l62) ? 1299392 : $l53;
$l63 = ($l63) ? 1299392 : $l51;
$l64 = ($l64) ? 1299392 : $l31;
$l61 = ($l65) ? 1299392 : $l61;
$l53 = ($l1 + 392) & 0xFFFFFFFF;
namespace\__store24($l10 + 10280, $l73, 0, $l32);
$l73 = (\is_int($v64 = $l39 - $l11) ? $v64 : namespace\__sub64($l39, $l11));
$l78 = ((($l39 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN))) ? 0 : $l73;
$l79 = (namespace\__loadI64($l10 + 9472));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l40))) { goto B429; }
if ((($l30 === $l78))) { goto B426; }
$l76 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
$l73 = (\is_int($v64 = $l30 + $l11) ? $v64 : namespace\__add64($l30, $l11));
$l31 = ($l29 + (((($l73 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l31 + 28)) !== 1))) { goto B437; }
namespace\__storeI64((($l71 + (((($l30 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
$l1 = (namespace\f74(($l10 + 10280) & 0xFFFFFFFF, 24, 2696491695));
namespace\__zero24($l1);
$l30 = $l76;
continue 1;
B437:
namespace\__zero24($l10 + 10016);
F1148::run(($l10 + 10248) & 0xFFFFFFFF, ($l10 + 5096) & 0xFFFFFFFF, $l8, $l29, $l39, $l73, $l77, $l41, $l44, $l42, $l45, $l43, $l64, $l50, $l48, $l63, $l52, $l60, $l4, $l58, $l57, 1, $l56, $l55, $l61, $l49, $l62, $l54, ($l10 + 10352) & 0xFFFFFFFF, ($l10 + 10336) & 0xFFFFFFFF, ($l10 + 10320) & 0xFFFFFFFF, ($l10 + 10304) & 0xFFFFFFFF, $l68, $l53, $l20, ($l10 + 10368) & 0xFFFFFFFF, $l73, $l66, ($l10 + 10016) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l10 + 10032)) === 0))) { goto B456; }
namespace\f85((namespace\__loadI6432U($l10 + 10016)));
B456:
$l1 = ($l30 & 0xFFFFFFFF);
$t118 = namespace\__loadF64($l10 + 10272);
namespace\__storeF64((($l71 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $t118);
namespace\__storeI64($l10 + 10240, (namespace\__loadI64($l10 + 10264)));
namespace\__storeI64($l10 + 10232, (namespace\__loadI64($l10 + 10256)));
namespace\__storeI64($l10 + 10224, (namespace\__loadI64($l10 + 10248)));
namespace\__storeI64($l10 + 10248, 0);
namespace\__storeI64($l10 + 10256, 0);
namespace\__storeI64($l10 + 10264, 0);
$l46 = (namespace\__loadI32($l31 + 24));
if ((($l46 === 4294967295))) { goto B475; }
$l32 = 0;
$t124 = namespace\__loadI64($l10 + 7528);
if ((!(($l46 ^ \PHP_INT_MIN) < ($t124 ^ \PHP_INT_MIN)))) { goto B481; }
$l32 = (namespace\__loadI32((((namespace\__loadI32($l10 + 7520)) + (($l46 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B481:
$t128 = namespace\__loadI64($l10 + 5832);
if ((!(($l32 ^ \PHP_INT_MIN) < ($t128 ^ \PHP_INT_MIN)))) { goto B427; }
if ((((namespace\__loadI328U((((((namespace\__loadI32($l10 + 5824)) + ((($l32 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1488) & 0xFFFFFFFF))) !== 1))) { goto B475; }
namespace\__storeI328((($l72 + $l1) & 0xFFFFFFFF), 1);
B475:
$l47 = ($l70 + $l1) & 0xFFFFFFFF;
$l51 = ($l72 + $l1) & 0xFFFFFFFF;
$l73 = (\is_int($v64 = $l27 - $l73) ? $v64 : namespace\__sub64($l27, $l73));
$l30 = (namespace\__loadI64($l31 + 8));
$l1 = 25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === 0))) { goto B504; }
$l32 = ((namespace\__loadI32($l31)) + $l1) & 0xFFFFFFFF;
$l75 = (namespace\__loadI6416U((($l32 + 4294967293) & 0xFFFFFFFF)));
if ((namespace\__ltu64((((($l73 ^ \PHP_INT_MIN) < ($l75 ^ \PHP_INT_MIN))) ? $l73 : $l75), 2))) { goto B510; }
namespace\__storeI328($l47, 1);
goto B509;
B510:
if (((namespace\__loadI328U($l32)) & 1)) { goto B509; }
$l46 = 0;
$t140 = namespace\__loadI64($l10 + 7528);
$l32 = (namespace\__loadI32((($l32 + 4294967271) & 0xFFFFFFFF)));
if ((!(($l32 ^ \PHP_INT_MIN) < ($t140 ^ \PHP_INT_MIN)))) { goto B524; }
$l46 = (namespace\__loadI32((((namespace\__loadI32($l10 + 7520)) + (($l32 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B524:
$t145 = namespace\__loadI64($l10 + 5832);
if ((!(($l46 ^ \PHP_INT_MIN) < ($t145 ^ \PHP_INT_MIN)))) { goto B428; }
if ((((namespace\__loadI328U((((((namespace\__loadI32($l10 + 5824)) + ((($l46 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1488) & 0xFFFFFFFF))) !== 1))) { goto B509; }
namespace\__storeI328($l51, 1);
B509:
$l30 = (\is_int($v64 = $l30 + -1) ? $v64 : namespace\__add64($l30, -1));
$l1 = ($l1 + 28) & 0xFFFFFFFF;
continue 1;
}
B504:
$l1 = (namespace\f74(($l10 + 10280) & 0xFFFFFFFF, 24, 2696491695));
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l10 + 10240)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l10 + 10232)));
namespace\__storeI64($l1, (namespace\__loadI64($l10 + 10224)));
$l30 = $l76;
continue 1;
}
B429:
$l50 = 0;
namespace\__zero24($l10 + 10200);
$l45 = (namespace\__loadI32($l10 + 10280));
$l54 = (namespace\__loadI64($l10 + 10288));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l76 = $l50;
if ((($l40 === $l76))) { goto B570; }
if ((($l76 === $l78))) { goto B568; }
$l50 = (\is_int($v64 = $l76 + 1) ? $v64 : namespace\__add64($l76, 1));
$l31 = ($l29 + ((((((\is_int($v64 = $l76 + $l11) ? $v64 : namespace\__add64($l76, $l11))) & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l31 + 28)))) { continue 1; }
$l73 = (\is_int($v64 = $l40 - $l76) ? $v64 : namespace\__sub64($l40, $l76));
$l32 = 24;
$l47 = ($l45 + (namespace\__mul32((($l76 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l49 = (namespace\__loadI64($l31 + 8));
$l30 = 0;
$l1 = 22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l49 === $l30))) { continue 2; }
$l75 = (namespace\__loadI6416U((((namespace\__loadI32($l31)) + $l1) & 0xFFFFFFFF)));
$l75 = ((($l73 ^ \PHP_INT_MIN) < ($l75 ^ \PHP_INT_MIN))) ? $l73 : $l75;
if (((($l75 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B594; }
if ((!(($l76 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN)))) { goto B569; }
$t166 = namespace\__loadI64($l47 + 8);
if ((!(($l30 ^ \PHP_INT_MIN) < ($t166 ^ \PHP_INT_MIN)))) { goto B594; }
$l4 = (namespace\__loadF64((((namespace\__loadI32($l47)) + $l32) & 0xFFFFFFFF)));
$l46 = (F68::run(($l10 + 10200) & 0xFFFFFFFF, 32, 2696491695));
namespace\__storeF64($l46 + 24, $l4);
namespace\__storeI64($l46 + 16, $l75);
namespace\__storeI64($l46 + 8, (\is_int($v64 = $l75 + $l76) ? $v64 : namespace\__add64($l75, $l76)));
namespace\__storeI64($l46, $l76);
B594:
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
$l1 = ($l1 + 28) & 0xFFFFFFFF;
$l32 = ($l32 + 104) & 0xFFFFFFFF;
continue 1;
}
break;
}
B570:
$l30 = 1;
$l80 = (namespace\__loadI64($l10 + 10208));
$l52 = (((1 ^ \PHP_INT_MIN) < ($l80 ^ \PHP_INT_MIN))) ? $l80 : 1;
$l46 = 0;
$l31 = (namespace\__loadI32($l10 + 10200));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 !== $l52))) { goto B633; }
$l46 = ($l70 + 1) & 0xFFFFFFFF;
$l47 = ($l71 + 8) & 0xFFFFFFFF;
$l43 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l43 === $l80))) { goto B665; }
$l1 = ($l31 + (((($l43 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l52 = (namespace\__loadI64($l1));
$l50 = (namespace\__loadI64($l1 + 8));
$l76 = ((($l50 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN))) ? $l52 : $l50;
$l43 = (\is_int($v64 = $l43 + 1) ? $v64 : namespace\__add64($l43, 1));
$l68 = (namespace\__loadF64($l1 + 24));
$l4 = 0.0;
$l49 = 0;
$l75 = $l52;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l30 = $l75;
if ((($l76 === $l30))) { goto B660; }
$l73 = (\is_int($v64 = $l11 + $l30) ? $v64 : namespace\__add64($l11, $l30));
if (((($l73 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B662; }
if ((!(($l73 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B663; }
$l75 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
if (((namespace\__loadI328U((((($l29 + (((($l73 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF))))) { continue 1; }
if ((!(($l30 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B664; }
$l49 = (\is_int($v64 = $l49 + 1) ? $v64 : namespace\__add64($l49, 1));
$t184 = namespace\__loadF64((($l71 + (((($l30 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t184;
continue 1;
}
B665:
if ((((namespace\__loadI64($l10 + 10216)) === 0))) { goto B702; }
namespace\f85($l31);
B702:
$l50 = 0;
$l1 = 0;
$l30 = 0;
if (($l74)) { goto B711; }
namespace\f85($l70);
namespace\f85($l72);
namespace\f78(($l10 + 8) & 0xFFFFFFFF, 0, 0, 0, 104, $l40, 0, 2696491695);
$l1 = (namespace\__loadI32($l10 + 8));
$l30 = (namespace\__loadI64($l10 + 24));
B711:
namespace\__store24($l10 + 10176, $l30, 0, $l1);
$l72 = ($l29 + 28) & 0xFFFFFFFF;
$l81 = (namespace\__loadI64($l10 + 10296));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l50 === $l54))) { goto B740; }
if ((($l50 !== $l78))) { goto B739; }
namespace\f48(1348245847, 809);
namespace\__trap();
B740:
if (($l74)) { goto B748; }
namespace\f85($l71);
B748:
$l30 = (namespace\__loadI64(0 + 1299160));
$l73 = $l30 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l73 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l73 + 1) ? $v64 : namespace\__add64($l73, 1)))) | ($l30 & -4294967296));
F1149::run($l45, ($l45) ? ((($l81 === 0)) ? $l54 : 0) : $l54, $l81);
namespace\__storeI6432(0 + 1299160, $l30);
$l30 = (namespace\__loadI64($l12 + 2560));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B733; }
$l1 = (namespace\__loadI32($l12 + 2552));
if ((((namespace\__loadI64($l12 + 2568)) !== 0))) { goto B765; }
namespace\__store24($l10 + 9824, 0, $l30, $l1);
F960::run(($l10 + 9824) & 0xFFFFFFFF, $l30, $l30, 2696491695);
$l1 = (namespace\__loadI32($l10 + 9824));
$l30 = (namespace\__loadI64($l10 + 9832));
namespace\__store24($l12 + 2552, (namespace\__loadI64($l10 + 9840)), $l30, $l1);
B765:
$l1 = ($l1 + $l13) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1)) !== 1))) { goto B784; }
F954::run($l1);
B784:
namespace\__copy($__bloodpdfEngineM, $l1, ($l10 + 10368) & 0xFFFFFFFF, 80);
$l1 = (namespace\__loadI32($l12 + 2552));
if (((((namespace\__loadI64((((($l1 + $l13) & 0xFFFFFFFF) + 480) & 0xFFFFFFFF))) ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B738; }
F399::run($l23, $l79);
goto B661;
B739:
if ((($l50 === $l40))) { goto B737; }
$l31 = ($l50 & 0xFFFFFFFF);
$l1 = ($l45 + ((($l31 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l51 = 0;
$l82 = (\is_int($v64 = $l50 + $l11) ? $v64 : namespace\__add64($l50, $l11));
$l46 = ($l29 + (((($l82 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l32 = (namespace\__loadI32($l46 + 24));
if ((($l32 === 4294967295))) { goto B805; }
$t211 = namespace\__loadI64($l10 + 7528);
if ((!(($l32 ^ \PHP_INT_MIN) < ($t211 ^ \PHP_INT_MIN)))) { goto B805; }
$l51 = (namespace\__loadI32((((namespace\__loadI32($l10 + 7520)) + (($l32 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B805:
$l83 = (\is_int($v64 = $l50 + 1) ? $v64 : namespace\__add64($l50, 1));
$l43 = (namespace\__loadI64($l1 + 16));
$l76 = (namespace\__loadI64($l1 + 8));
$l47 = (namespace\__loadI32($l1));
if ((((namespace\__loadI328U($l46 + 28)) !== 1))) { goto B826; }
namespace\f154($l47, $l76, $l43);
namespace\__zero24($l10 + 9928);
namespace\__storeI64($l10 + 10008, 0);
namespace\__storeF64($l10 + 10000, $l69);
namespace\__storeI64($l10 + 9992, 0);
namespace\__storeF64($l10 + 9984, $l67);
F146::run(($l10 + 9824) & 0xFFFFFFFF, 10, ($l10 + 9984) & 0xFFFFFFFF, $l51, 0, 0, 0, ($l10 + 9928) & 0xFFFFFFFF);
namespace\f114(($l10 + 10176) & 0xFFFFFFFF, ($l10 + 9824) & 0xFFFFFFFF);
$l50 = $l83;
continue 1;
B826:
$l70 = (namespace\__loadI32($l1 + 4));
$l68 = (namespace\__loadF64((($l71 + (($l31 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l73 = 0;
$l52 = $l76;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l75 = ((($l73 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN))) ? $l52 : $l73;
$l1 = ($l73 & 0xFFFFFFFF);
$l32 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l1 = ((($l47 + ((($l1 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 103) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l30 = $l73;
if ((($l76 === $l30))) { goto B855; }
if ((($l75 === $l30))) { goto B736; }
$l32 = ($l32 + 1) & 0xFFFFFFFF;
$l73 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
$l31 = (namespace\__loadI328U($l1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
if (($l31 & 4)) { continue 1; }
break;
}
$t226 = namespace\__loadI64($l46 + 8);
if ((!(($l30 ^ \PHP_INT_MIN) < ($t226 ^ \PHP_INT_MIN)))) { goto B735; }
$l1 = ((namespace\__loadI32($l46)) + ((($l32 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l10 + 10160, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l10 + 10144, (namespace\__loadI64($l1)));
namespace\__storeI64($l10 + 10152, (namespace\__loadI64($l1 + 8)));
namespace\__storeI32($l10 + 10168, (namespace\__loadI32($l1 + 24)));
$t233 = namespace\__loadI6416U($l10 + 10166);
$l30 = (\is_int($v64 = $l50 + $t233) ? $v64 : namespace\__add64($l50, $t233));
$l48 = ((($l40 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN))) ? $l40 : $l30;
$l4 = 0.0;
$l80 = 0;
$l75 = $l50;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l49 = ((($l48 ^ \PHP_INT_MIN) < ($l75 ^ \PHP_INT_MIN))) ? $l75 : $l48;
$l1 = ($l72 + ((((((\is_int($v64 = $l11 + $l75) ? $v64 : namespace\__add64($l11, $l75))) & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l30 = $l75;
if ((($l49 === $l30))) { goto B895; }
if ((!namespace\__ltu64(((\is_int($v64 = $l11 + $l30) ? $v64 : namespace\__add64($l11, $l30))), $l39))) { goto B734; }
$l75 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
$l31 = (namespace\__loadI328U($l1));
$l1 = ($l1 + 32) & 0xFFFFFFFF;
if (($l31)) { continue 1; }
break;
}
$l80 = (\is_int($v64 = $l80 + 1) ? $v64 : namespace\__add64($l80, 1));
$t238 = namespace\__loadF64((($l71 + (((($l30 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t238;
continue 1;
B895:
break;
}
$l4 = (((1 ^ \PHP_INT_MIN) < ($l80 ^ \PHP_INT_MIN))) ? ($l4 + ($l59 * (namespace\__u64tof(((\is_int($v64 = $l80 + -1) ? $v64 : namespace\__add64($l80, -1))))))) : $l4;
if ((($l43 !== 0))) { goto B919; }
namespace\__storeI64($l10 + 9840, 0);
namespace\__storeI64($l10 + 9832, $l52);
$l70 = 0;
namespace\__storeI32($l10 + 9828, 0);
namespace\__storeI32($l10 + 9824, $l47);
namespace\f519(($l10 + 9824) & 0xFFFFFFFF, $l52, $l52, 2696491695);
$l43 = (namespace\__loadI64($l10 + 9840));
$l52 = (namespace\__loadI64($l10 + 9832));
$l47 = (namespace\__loadI32($l10 + 9824));
B919:
F1150::run(($l10 + 5096) & 0xFFFFFFFF, $l8, ($l47 + ((($l32 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l10 + 10144) & 0xFFFFFFFF, $l42, $l77, $l41, $l57, $l4, 0.0);
continue 1;
B855:
break;
}
namespace\__storeI64($l10 + 9816, $l43);
namespace\__storeI64($l10 + 9808, $l52);
namespace\__storeI32($l10 + 9804, $l70);
namespace\__storeI32($l10 + 9800, $l47);
namespace\__storeF64($l10 + 9976, $l68);
namespace\__storeF64($l10 + 9968, $l69);
namespace\__storeI64($l10 + 9960, 0);
namespace\__storeF64($l10 + 9952, $l67);
F146::run(($l10 + 10040) & 0xFFFFFFFF, 10, ($l10 + 9952) & 0xFFFFFFFF, $l51, 0, 0, 0, ($l10 + 9800) & 0xFFFFFFFF);
$l30 = (F148::run(($l10 + 10040) & 0xFFFFFFFF, $l25));
if (((namespace\__loadI328U($l10 + 10368)))) { goto B732; }
goto B731;
B738:
if (((((int)(((namespace\__loadI64($l12 + 2568)) === 0))) === 0))) { goto B956; }
$l30 = (namespace\__loadI64($l12 + 2560));
namespace\__store24($l10 + 9824, 0, $l30, $l1);
F960::run(($l10 + 9824) & 0xFFFFFFFF, $l30, $l30, 2696491695);
$l1 = (namespace\__loadI32($l10 + 9824));
$l30 = (namespace\__loadI64($l10 + 9832));
namespace\__store24($l12 + 2552, (namespace\__loadI64($l10 + 9840)), $l30, $l1);
B956:
namespace\__storeI64((((($l1 + $l13) & 0xFFFFFFFF) + 480) & 0xFFFFFFFF), $l27);
goto B661;
B737:
namespace\f48(1348245847, 813);
namespace\__trap();
B736:
namespace\f48(1348245847, 862);
namespace\__trap();
B735:
namespace\f48(1348245847, 871);
namespace\__trap();
B734:
namespace\f48(1348245847, 893);
namespace\__trap();
B733:
namespace\f48(1348245847, 1010);
namespace\__trap();
B732:
F1151::run($l24, $l22, $l82, $l77, $l41, $l44, $l42, $l57);
namespace\__storeI328($l10 + 80, 1);
$l73 = (namespace\__loadI64($l10 + 9208));
if (((($l30 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B997; }
namespace\f48(1348245847, 962);
namespace\__trap();
B997:
$l1 = (namespace\__loadI32($l10 + 9200));
if ((((namespace\__loadI64($l10 + 9216)) !== 0))) { goto B1007; }
namespace\__store24($l10 + 9824, 0, $l73, $l1);
namespace\f149(($l10 + 9824) & 0xFFFFFFFF, $l73, $l73, 2696491695);
namespace\__storeI32($l10 + 9204, 0);
namespace\__storeI64($l10 + 9216, (namespace\__loadI64($l10 + 9840)));
namespace\__storeI64($l10 + 9208, (namespace\__loadI64($l10 + 9832)));
$l1 = (namespace\__loadI32($l10 + 9824));
namespace\__storeI32($l10 + 9200, $l1);
B1007:
$l1 = ($l1 + (namespace\__mul32((($l30 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1)) !== 1))) { goto B1025; }
F755::run($l1);
B1025:
namespace\__copy($__bloodpdfEngineM, $l1, ($l10 + 80) & 0xFFFFFFFF, 112);
B731:
$l1 = (namespace\__loadI32($l46 + 24));
if ((($l1 === 4294967295))) { goto B1034; }
F871::run(($l10 + 5096) & 0xFFFFFFFF, ($l10 + 10040) & 0xFFFFFFFF, $l1, $l53);
F962::run(($l10 + 5096) & 0xFFFFFFFF, $l8, ($l10 + 10040) & 0xFFFFFFFF);
B1034:
$t264 = namespace\__loadI64($l12 + 2560);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t264 ^ \PHP_INT_MIN)))) { goto B1042; }
$l1 = ((namespace\__loadI32($l12 + 2552)) + $l13) & 0xFFFFFFFF;
$t267 = namespace\__loadI32((($l1 + 320) & 0xFFFFFFFF));
$l30 = (namespace\__loadI64((($l1 + 328) & 0xFFFFFFFF)));
F1152::run(($l10 + 5096) & 0xFFFFFFFF, ($l10 + 10040) & 0xFFFFFFFF, (($l30 === 0)) ? 1299392 : $t267, $l30);
namespace\f114(($l10 + 10176) & 0xFFFFFFFF, ($l10 + 10040) & 0xFFFFFFFF);
$l50 = $l83;
continue 1;
B1042:
break;
}
namespace\f48(1348245847, 996);
namespace\__trap();
B664:
namespace\f48(1348245847, 522);
namespace\__trap();
B663:
namespace\f48(1348245847, 511);
namespace\__trap();
B662:
namespace\f45(1348245847, 514);
namespace\__trap();
B661:
$l31 = (namespace\__loadI32($l10 + 10176));
$l46 = ($l31 + 24) & 0xFFFFFFFF;
$l73 = (namespace\__loadI64($l10 + 10184));
$l71 = ((($l31 + (namespace\__mul32((($l73 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 4294967276) & 0xFFFFFFFF;
$l75 = (namespace\__loadI64($l10 + 10192));
$l32 = ((namespace\__loadI32($l12 + 2552)) + $l13) & 0xFFFFFFFF;
$l39 = (namespace\__loadI64($l12 + 2560));
$l4 = 0.0;
$l47 = 0;
$l30 = 0;
$l51 = (namespace\__loadI32($l10 + 5832));
$l45 = (namespace\__loadI32($l10 + 5824));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l46 + (namespace\__mul32((($l30 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l29 = ((((((\is_int($v64 = $l11 + $l30) ? $v64 : namespace\__add64($l11, $l30))) & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF) | 28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l73 === $l30))) { goto B1097; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B1092; }
$t278 = namespace\__loadI64((($l32 + 88) & 0xFFFFFFFF));
if ((!namespace\__ltu64(((\is_int($v64 = $l11 + $l30) ? $v64 : namespace\__add64($l11, $l30))), $t278))) { goto B1091; }
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
$t280 = namespace\__loadF64($l1);
$l4 = ((namespace\__loadI328U((((namespace\__loadI32((($l32 + 80) & 0xFFFFFFFF))) + $l29) & 0xFFFFFFFF))) & 1) ? $l4 : ((((($l30 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN))) ? $l5 : (0.0)) + ($l4 + $t280));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
$l29 = ($l29 + 32) & 0xFFFFFFFF;
if ((($l73 !== $l30))) { continue 1; }
break;
}
$l1 = (namespace\__loadI32($l71));
if ((($l1 >= $l51))) { goto B1090; }
$l47 = (namespace\__loadI328U((((($l45 + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3083) & 0xFFFFFFFF)));
$l30 = $l73;
continue 1;
B1097:
break;
}
$l68 = $l28 + $l4;
$l4 = $l6 + ($l19 + $l68);
$l11 = $l73;
$l1 = $l31;
if (($l34)) { goto B1133; }
$l11 = $l73;
$l1 = $l31;
if ((($l4 <= $l21))) { goto B1133; }
namespace\f154($l31, $l73, $l75);
$l1 = ($l10 + 9296) & 0xFFFFFFFF;
$l29 = ($l10 + 9320) & 0xFFFFFFFF;
$l32 = ($l10 + 9272) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l10 + 5088)) === 0))) { goto B1144; }
namespace\f85((namespace\__loadI6432U($l10 + 5072)));
B1144:
F503::run($l26, ($l10 + 4992) & 0xFFFFFFFF);
F504::run($l25, $l38);
F518::run($l32, $l37);
F171::run($l29, $l36);
F171::run($l1, $l35);
goto B150;
B1133:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B1158; }
namespace\__copy($__bloodpdfEngineM, ($l10 + 4888) & 0xFFFFFFFF, $l1, 104);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
namespace\f114(($l10 + 5048) & 0xFFFFFFFF, ($l10 + 4888) & 0xFFFFFFFF);
continue 1;
}
B1158:
$l11 = (namespace\__loadI64(0 + 1299160));
$l30 = $l11 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l30 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1)))) | ($l11 & -4294967296));
namespace\f154($l31, ($l31) ? ((($l75 === 0)) ? $l73 : 0) : $l73, $l75);
namespace\__storeI6432(0 + 1299160, $l11);
$l1 = $l47 & 255;
if ((($l1 > 6))) { goto B1177; }
if ((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 122)) { goto B1176; }
B1177:
$l11 = (\is_int($v64 = $l27 - $l3) ? $v64 : namespace\__sub64($l27, $l3));
if (((($l27 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B1089; }
$l28 = $l5 + $l68;
if (((($l7 & 1) === 0))) { continue 3; }
if ((($l3 !== ((\is_int($v64 = $l27 - $l11) ? $v64 : namespace\__sub64($l27, $l11)))))) { continue 3; }
if ((((($l33 | (((int)(($l4 <= $l21))) ^ 1)) & 1) === 0))) { continue 3; }
B1176:
if ((((namespace\__loadI64($l10 + 5088)) === 0))) { goto B150; }
namespace\f85((namespace\__loadI6432U($l10 + 5072)));
goto B150;
B1092:
namespace\f48(1962942682, 151);
namespace\__trap();
B1091:
namespace\f48(1962942682, 151);
namespace\__trap();
B1090:
namespace\f48(1962942682, 189);
namespace\__trap();
B1089:
namespace\f45(1962942682, 299);
namespace\__trap();
B660:
if ((!(($l52 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { continue 1; }
$l4 = (((1 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN))) ? ($l4 + ($l59 * (namespace\__u64tof(((\is_int($v64 = $l49 + -1) ? $v64 : namespace\__add64($l49, -1))))))) : $l4;
if ((($l68 <= ($l4 + (0.001))))) { continue 1; }
$l68 = $l68 - $l4;
$l48 = 0;
$l75 = (\is_int($v64 = $l52 + 1) ? $v64 : namespace\__add64($l52, 1));
$l49 = $l75;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l30 = $l49;
if ((($l50 === $l30))) { goto B1224; }
$l73 = (\is_int($v64 = $l11 + $l30) ? $v64 : namespace\__add64($l11, $l30));
if (((($l73 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B1223; }
if ((!(($l73 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B657; }
$l49 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
if (((namespace\__loadI328U((((($l29 + (((($l73 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF))))) { continue 1; }
if ((!(($l30 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B656; }
$t311 = namespace\__loadI648U((($l70 + (($l30 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l48 = (\is_int($v64 = $l48 + $t311) ? $v64 : namespace\__add64($l48, $t311));
continue 1;
}
B1224:
if ((($l48 !== 0))) { goto B1247; }
$l84 = 0.0;
$l30 = $l52;
$l85 = 0.0;
goto B1246;
B1247:
$l32 = ($l52 & 0xFFFFFFFF);
$l1 = ($l46 + $l32) & 0xFFFFFFFF;
$l4 = namespace\__fdiv($l68, (namespace\__u64tof($l48)));
$l32 = ($l47 + (($l32 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l50 === $l75))) { continue 2; }
$l30 = (\is_int($v64 = $l11 + $l75) ? $v64 : namespace\__add64($l11, $l75));
if (((($l30 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B655; }
if ((!(($l30 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B654; }
if (((namespace\__loadI328U((((($l29 + (((($l30 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF))))) { goto B1268; }
if ((!(($l75 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B653; }
if ((((namespace\__loadI328U($l1)) !== 1))) { goto B1268; }
$t321 = namespace\__loadF64($l32);
namespace\__storeF64($l32, $l4 + $t321);
B1268:
$l75 = (\is_int($v64 = $l75 + 1) ? $v64 : namespace\__add64($l75, 1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l32 = ($l32 + 8) & 0xFFFFFFFF;
continue 1;
}
B1246:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l32 = ($l30 & 0xFFFFFFFF);
$l1 = ($l71 + (($l32 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l76 === $l30))) { goto B1290; }
$l73 = (\is_int($v64 = $l11 + $l30) ? $v64 : namespace\__add64($l11, $l30));
if (((($l73 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B652; }
if ((!(($l73 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B651; }
$l75 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
if (((namespace\__loadI328U((((($l29 + (((($l73 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF))))) { goto B1302; }
if ((!(($l30 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B650; }
$l4 = (namespace\__loadF64($l1));
if ((($l4 > (0.001)))) { goto B1301; }
B1302:
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l32 = ($l32 + 1) & 0xFFFFFFFF;
$l30 = $l75;
continue 1;
B1301:
break;
}
$l85 = ((namespace\__loadI328U((($l72 + $l32) & 0xFFFFFFFF)))) ? $l85 : ($l85 + $l4);
$l84 = $l84 + $l4;
$l30 = $l75;
continue 1;
B1290:
break;
}
if (((((int)(($l85 > (0.001)))) === 0))) { goto B1328; }
$l32 = ($l52 & 0xFFFFFFFF);
$l1 = ($l72 + $l32) & 0xFFFFFFFF;
$l32 = ($l71 + (($l32 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l76 === $l52))) { continue 2; }
$l30 = (\is_int($v64 = $l11 + $l52) ? $v64 : namespace\__add64($l11, $l52));
if (((($l30 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B649; }
if ((!(($l30 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B648; }
if (((namespace\__loadI328U((((($l29 + (((($l30 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF))))) { goto B1343; }
if ((!(($l52 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B647; }
if (((namespace\__loadI328U($l1)))) { goto B1343; }
$l4 = (namespace\__loadF64($l32));
if (((((int)(($l4 > (0.001)))) === 0))) { goto B1343; }
namespace\__storeF64($l32, $l4 + ($l68 * (namespace\__fdiv($l4, $l85))));
B1343:
$l52 = (\is_int($v64 = $l52 + 1) ? $v64 : namespace\__add64($l52, 1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l32 = ($l32 + 8) & 0xFFFFFFFF;
continue 1;
}
B1328:
if ((($l84 <= (0.001)))) { goto B1364; }
$l1 = ($l71 + (((($l52 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l76 === $l52))) { continue 2; }
$l30 = (\is_int($v64 = $l11 + $l52) ? $v64 : namespace\__add64($l11, $l52));
if (((($l30 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B641; }
if ((!(($l30 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B640; }
if (((namespace\__loadI328U((((($l29 + (((($l30 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF))))) { goto B1377; }
if ((!(($l52 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B639; }
$l4 = (namespace\__loadF64($l1));
if (((((int)(($l4 > (0.001)))) === 0))) { goto B1377; }
namespace\__storeF64($l1, $l4 + ($l68 * (namespace\__fdiv($l4, $l84))));
B1377:
$l52 = (\is_int($v64 = $l52 + 1) ? $v64 : namespace\__add64($l52, 1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
B1364:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l50 = (\is_int($v64 = $l50 + -1) ? $v64 : namespace\__add64($l50, -1));
if (((($l52 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B1397; }
$l30 = (\is_int($v64 = $l11 + $l52) ? $v64 : namespace\__add64($l11, $l52));
$l1 = (int)((($l30 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)));
goto B1394;
B1397:
$l30 = (\is_int($v64 = $l11 + $l50) ? $v64 : namespace\__add64($l11, $l50));
if (((($l30 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B646; }
if ((!(($l30 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B645; }
if (((namespace\__loadI328U((((($l29 + (((($l30 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF))))) { continue 1; }
break;
}
$l1 = (int)((($l30 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)));
$l52 = $l50;
B1394:
if (($l1 & 1)) { goto B644; }
if ((!(($l30 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B643; }
if (((namespace\__loadI328U((((($l29 + (((($l30 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF))))) { continue 1; }
if ((!(($l52 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B642; }
$l1 = ($l71 + (((($l52 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t361 = namespace\__loadF64($l1);
namespace\__storeF64($l1, $l68 + $t361);
continue 1;
B1223:
break;
}
namespace\f45(1348245847, 576);
namespace\__trap();
B657:
namespace\f48(1348245847, 573);
namespace\__trap();
B656:
namespace\f48(1348245847, 579);
namespace\__trap();
B655:
namespace\f45(1348245847, 609);
namespace\__trap();
B654:
namespace\f48(1348245847, 606);
namespace\__trap();
B653:
namespace\f48(1348245847, 612);
namespace\__trap();
B652:
namespace\f45(1348245847, 640);
namespace\__trap();
B651:
namespace\f48(1348245847, 637);
namespace\__trap();
B650:
namespace\f48(1348245847, 647);
namespace\__trap();
B649:
namespace\f45(1348245847, 687);
namespace\__trap();
B648:
namespace\f48(1348245847, 684);
namespace\__trap();
B647:
namespace\f48(1348245847, 691);
namespace\__trap();
B646:
namespace\f45(1348245847, 733);
namespace\__trap();
B645:
namespace\f48(1348245847, 730);
namespace\__trap();
B644:
namespace\f45(1348245847, 750);
namespace\__trap();
B643:
namespace\f48(1348245847, 747);
namespace\__trap();
B642:
namespace\f48(1348245847, 758);
namespace\__trap();
B641:
namespace\f45(1348245847, 772);
namespace\__trap();
B640:
namespace\f48(1348245847, 769);
namespace\__trap();
B639:
namespace\f48(1348245847, 776);
namespace\__trap();
B633:
$l49 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
$l1 = ($l31 + (((($l30 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = (namespace\__loadF64($l1 + 24));
$l76 = (namespace\__loadI64($l1 + 16));
$l73 = (namespace\__loadI64($l1 + 8));
$l50 = (namespace\__loadI64($l1));
$l32 = $l46;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l30 === 0))) === 0))) { goto B1508; }
$l30 = 0;
goto B1505;
B1508:
$l1 = ($l31 + $l32) & 0xFFFFFFFF;
$l75 = (namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF)));
if (((($l73 ^ \PHP_INT_MIN) < ($l75 ^ \PHP_INT_MIN)))) { goto B1514; }
if ((($l75 !== $l73))) { goto B1505; }
$t370 = namespace\__loadI64((($l1 + 16) & 0xFFFFFFFF));
if ((!(($l76 ^ \PHP_INT_MIN) < ($t370 ^ \PHP_INT_MIN)))) { goto B1505; }
B1514:
$t372 = namespace\__loadI64($l1);
namespace\__storeI64((($l1 + 32) & 0xFFFFFFFF), $t372);
$t373 = namespace\__loadI64($l1 + 8);
namespace\__storeI64((($l1 + 40) & 0xFFFFFFFF), $t373);
$t374 = namespace\__loadI64($l1 + 16);
namespace\__storeI64((($l1 + 48) & 0xFFFFFFFF), $t374);
$t375 = namespace\__loadI64($l1 + 24);
namespace\__storeI64((($l1 + 56) & 0xFFFFFFFF), $t375);
$l30 = (\is_int($v64 = $l30 + -1) ? $v64 : namespace\__add64($l30, -1));
$l32 = ($l32 + 4294967264) & 0xFFFFFFFF;
continue 1;
}
B1505:
$l1 = ($l31 + (((($l30 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeF64($l1 + 24, $l4);
namespace\__storeI64($l1 + 16, $l76);
namespace\__storeI64($l1 + 8, $l73);
namespace\__storeI64($l1, $l50);
$l46 = ($l46 + 32) & 0xFFFFFFFF;
$l30 = $l49;
continue 1;
}
B569:
namespace\f48(1348245847, 404);
namespace\__trap();
B568:
namespace\f48(1348245847, 368);
namespace\__trap();
B428:
namespace\f48(1348245847, 334);
namespace\__trap();
B427:
namespace\f48(1348245847, 278);
namespace\__trap();
B426:
namespace\f48(1348245847, 215);
namespace\__trap();
B294:
namespace\f48(1348245847, 17);
namespace\__trap();
B265:
namespace\f48(1348245847, 15);
namespace\__trap();
B261:
namespace\f45(1348245847, 6);
namespace\__trap();
B154:
$l32 = (namespace\__loadI32($l12 + 2552));
$l1 = ($l32 + $l13) & 0xFFFFFFFF;
$l73 = (namespace\__loadI64((($l1 + 88) & 0xFFFFFFFF)));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B149; }
$t379 = namespace\__loadF64($l10 + 4808);
$l46 = (namespace\__loadI32((($l1 + 80) & 0xFFFFFFFF)));
$l29 = (namespace\__loadI328U((((($l46 + $l31) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF)));
$l68 = $l28 + (($l29) ? (0.0) : $t379);
$l4 = $l6 + ($l19 + $l68);
if (($l34)) { goto B1587; }
if ((($l4 <= $l21))) { goto B1587; }
$t384 = namespace\__loadI32($l10 + 4816);
$t385 = namespace\__loadI64($l10 + 4824);
$t386 = namespace\__loadI64($l10 + 4832);
namespace\f456($t384, $t385, $t386);
$l1 = ($l10 + 9296) & 0xFFFFFFFF;
$l29 = ($l10 + 9320) & 0xFFFFFFFF;
$l32 = ($l10 + 9272) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l10 + 5088)) === 0))) { goto B1599; }
namespace\f85((namespace\__loadI6432U($l10 + 5072)));
B1599:
F503::run($l26, ($l10 + 4992) & 0xFFFFFFFF);
F504::run($l25, $l38);
F518::run($l32, $l37);
F171::run($l29, $l36);
F171::run($l1, $l35);
goto B150;
B1587:
if (((($l11 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B1613; }
if (((namespace\__loadI328U((($l1 + 573) & 0xFFFFFFFF))))) { goto B1613; }
if ((((namespace\__loadI64($l12 + 2568)) !== 0))) { goto B1619; }
namespace\__store24($l10 + 80, 0, $l39, $l32);
F960::run(($l10 + 80) & 0xFFFFFFFF, $l39, $l39, 3925885365);
$l32 = (namespace\__loadI32($l10 + 80));
$l73 = (namespace\__loadI64($l10 + 88));
namespace\__store24($l12 + 2552, (namespace\__loadI64($l10 + 96)), $l73, $l32);
$l1 = ($l32 + $l13) & 0xFFFFFFFF;
$l73 = (namespace\__loadI64((($l1 + 88) & 0xFFFFFFFF)));
$l46 = (namespace\__loadI32((($l1 + 80) & 0xFFFFFFFF)));
B1619:
$l39 = (\is_int($v64 = $l11 + -2) ? $v64 : namespace\__add64($l11, -2));
if ((!(($l39 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B148; }
$l1 = ($l32 + $l13) & 0xFFFFFFFF;
$l32 = ($l1 + 96) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l32)) !== 0))) { goto B1646; }
namespace\__store24($l10 + 80, 0, $l73, $l46);
F1153::run(($l10 + 80) & 0xFFFFFFFF, $l73, $l73, 3925885365);
$l46 = (namespace\__loadI32($l10 + 80));
$l73 = (namespace\__loadI64($l10 + 88));
namespace\__storeI64($l32, (namespace\__loadI64($l10 + 96)));
namespace\__storeI64((($l1 + 88) & 0xFFFFFFFF), $l73);
namespace\__storeI32((($l1 + 84) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l1 + 80) & 0xFFFFFFFF), $l46);
B1646:
$l1 = ($l46 + (((($l39 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B1667; }
namespace\f85((namespace\__loadI6432U($l1)));
B1667:
namespace\__zero24($l1);
namespace\__storeI64((((((namespace\__loadI32($l12 + 2552)) + $l13) & 0xFFFFFFFF) + 488) & 0xFFFFFFFF), (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1)));
B1613:
$t410 = namespace\__loadI64($l10 + 5832);
$l1 = (namespace\__loadI32($l10 + 4868));
if ((!(($l1 ^ \PHP_INT_MIN) < ($t410 ^ \PHP_INT_MIN)))) { goto B147; }
$l1 = (namespace\__loadI328U((((((namespace\__loadI32($l10 + 5824)) + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3083) & 0xFFFFFFFF)));
if ((($l1 > 5))) { goto B1687; }
if ((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 58)) { goto B1686; }
B1687:
namespace\f114(($l10 + 5048) & 0xFFFFFFFF, ($l10 + 4784) & 0xFFFFFFFF);
if ((($l1 === 6))) { goto B151; }
$l28 = ($l29) ? $l28 : ($l5 + $l68);
$l27 = $l30;
if (((($l7 & 1) === 0))) { continue 1; }
$l27 = $l30;
if ((($l11 !== $l3))) { continue 1; }
$l27 = $l30;
if ((((($l33 | (((int)(($l4 <= $l21))) ^ 1)) & 1) === 0))) { continue 1; }
goto B151;
B1686:
break;
}
namespace\f114(($l10 + 5048) & 0xFFFFFFFF, ($l10 + 4784) & 0xFFFFFFFF);
B151:
if ((((namespace\__loadI64($l10 + 5088)) === 0))) { goto B150; }
namespace\f85((namespace\__loadI6432U($l10 + 5072)));
B150:
namespace\__copy($__bloodpdfEngineM, ($l10 + 80) & 0xFFFFFFFF, ($l10 + 5096) & 0xFFFFFFFF, 4704);
F743::run(($l10 + 80) & 0xFFFFFFFF, $l12, $l15, $l16, $l17, $l18, $l9, $l8);
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l10 + 5064)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l10 + 5056)));
namespace\__storeI64($l0, (namespace\__loadI64($l10 + 5048)));
goto B79;
B149:
namespace\f48(1962942682, 319);
namespace\__trap();
B148:
namespace\f48(1962942682, 395);
namespace\__trap();
B147:
namespace\f48(1962942682, 418);
namespace\__trap();
B106:
namespace\f48(1962942682, 1);
namespace\__trap();
B80:
namespace\__zero24($l0);
B79:
$__bloodpdfEngineG0 = ($l10 + 10448) & 0xFFFFFFFF;
}
}
