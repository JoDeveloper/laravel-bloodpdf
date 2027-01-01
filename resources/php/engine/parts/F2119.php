<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2119 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0;
$l36 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = 0;
$t0 = namespace\__loadI64($l0 + 1424);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B29; }
$l13 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1416)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B29:
namespace\__zero24($l12 + 232);
$l14 = (namespace\__loadI64($l3 + 168));
if (((($l14 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B40; }
$l15 = (namespace\__loadI64($l10 + 8));
if ((($l15 === 0))) { goto B40; }
$l16 = (namespace\__loadF64((($l3 + 48) & 0xFFFFFFFF)));
$l17 = (namespace\__loadF64((($l3 + 16) & 0xFFFFFFFF)));
$l18 = (namespace\__loadF64($l3 + 32));
$l19 = (namespace\__loadF64($l3));
$l20 = (namespace\__loadF64($l3 + 184));
$l21 = (namespace\__loadF64($l3 + 176));
$l6 = (namespace\__loadF64($l3 + 136));
$l22 = (namespace\__loadF64($l3 + 128));
$l23 = (namespace\__loadI64($l0 + 264));
$l24 = (namespace\__loadI32($l0 + 256));
$l25 = $l15;
$l26 = (namespace\__loadI32($l10));
$l27 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l25 === 0))) { goto B78; }
$l28 = (namespace\__loadI32((($l27 + 84) & 0xFFFFFFFF)));
if ((!(($l28 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B76; }
if (((namespace\__loadI328U((((($l24 + ((($l28 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF))))) { goto B88; }
if (((F2129::run($l27, $l24, $l23, 0)) & 1)) { goto B87; }
B88:
$l25 = (\is_int($v64 = $l25 + -1) ? $v64 : namespace\__add64($l25, -1));
$l27 = ($l27 + 104) & 0xFFFFFFFF;
continue 1;
B87:
break;
}
namespace\__zero24($l12 + 600);
$l25 = (namespace\__loadI64($l10));
namespace\__storeI64($l10, 0);
$l15 = (namespace\__loadI64($l10 + 8));
namespace\__storeI64($l10 + 8, 0);
$l29 = (namespace\__loadI64($l10 + 16));
namespace\__storeI64($l10 + 16, 0);
namespace\__storeI64($l12 + 304, $l29);
namespace\__storeI64($l12 + 296, $l15);
namespace\__storeI64($l12 + 288, $l25);
F2130::run($l24, $l23, ($l12 + 288) & 0xFFFFFFFF, ($l12 + 600) & 0xFFFFFFFF, 0);
$t29 = namespace\__loadI32($l10);
$t30 = namespace\__loadI64($l10 + 8);
$t31 = namespace\__loadI64($l10 + 16);
namespace\f153($t29, $t30, $t31);
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l12 + 616)));
$l15 = (namespace\__loadI64($l12 + 608));
namespace\__storeI64($l10 + 8, $l15);
$l25 = (namespace\__loadI64($l12 + 600));
namespace\__storeI64($l10, $l25);
$l26 = ($l25 & 0xFFFFFFFF);
goto B77;
B78:
$l24 = (namespace\__loadI32($l0 + 256));
$l23 = (namespace\__loadI64($l0 + 264));
B77:
$l27 = ($l26 + 84) & 0xFFFFFFFF;
$l30 = ($l23 & 0xFFFFFFFF);
$l25 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l25 = (\is_int($v64 = $l25 + 1) ? $v64 : namespace\__add64($l25, 1));
if ((($l15 === $l25))) { goto B73; }
$l28 = (namespace\__loadI32($l27));
if ((($l28 >= $l30))) { goto B75; }
$l27 = ($l27 + 104) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((((($l24 + ((($l28 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF))) === 0))) { continue 1; }
break;
}
namespace\__storeI64($l10, 0);
namespace\__storeI64($l10 + 8, 0);
$l23 = (namespace\__loadI64($l10 + 16));
namespace\__storeI64($l10 + 16, 0);
$l29 = 0;
$l27 = 0;
$l25 = 0;
if ((($l15 === 0))) { goto B164; }
namespace\f78(($l12 + 56) & 0xFFFFFFFF, 0, 0, 0, 104, $l15, 0, 680815549);
$l27 = (namespace\__loadI32($l12 + 56));
$l25 = (namespace\__loadI64($l12 + 72));
$l29 = $l15;
B164:
namespace\__store24($l12 + 552, $l25, 0, $l27);
namespace\__storeI64($l12 + 528, 0);
namespace\__storeI64($l12 + 536, 0);
namespace\__storeI64($l12 + 544, 0);
$l30 = ($l0 + 2000) & 0xFFFFFFFF;
$l25 = 0;
$l28 = 1;
$l31 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l27 = ($l26 + (namespace\__mul32((($l25 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l25))) { goto B188; }
namespace\__copy($__bloodpdfEngineM, ($l12 + 320) & 0xFFFFFFFF, $l27, 104);
if ((($l23 !== 0))) { goto B194; }
F329::run(($l12 + 320) & 0xFFFFFFFF);
B194:
namespace\__copy($__bloodpdfEngineM, ($l12 + 424) & 0xFFFFFFFF, ($l12 + 320) & 0xFFFFFFFF, 104);
$t48 = namespace\__loadI64($l0 + 264);
$l24 = (namespace\__loadI32($l12 + 508));
if ((!(($l24 ^ \PHP_INT_MIN) < ($t48 ^ \PHP_INT_MIN)))) { goto B74; }
$l25 = (\is_int($v64 = $l25 + 1) ? $v64 : namespace\__add64($l25, 1));
if ((((namespace\__loadI328U((((((namespace\__loadI32($l0 + 256)) + ((($l24 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF))) === 1))) { goto B206; }
$l27 = ($l27 + 104) & 0xFFFFFFFF;
namespace\f113(($l12 + 528) & 0xFFFFFFFF, ($l12 + 320) & 0xFFFFFFFF);
continue 1;
B206:
break;
}
$l32 = (namespace\__loadI64($l12 + 536));
if (((((int)(($l32 === 0))) === 0))) { goto B218; }
$l33 = $l31;
goto B217;
B218:
$t57 = namespace\__loadI32((((((namespace\__loadI32($l12 + 528)) + (namespace\__mul32((($l32 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF));
F110::run(($l12 + 256) & 0xFFFFFFFF, $t57, $l30);
$l32 = (namespace\__loadI64($l12 + 528));
namespace\__storeI64($l12 + 528, 0);
$l34 = (namespace\__loadI64($l12 + 536));
namespace\__storeI64($l12 + 536, 0);
$l35 = (namespace\__loadI64($l12 + 544));
namespace\__storeI64($l12 + 544, 0);
$l33 = (namespace\__loadF64($l12 + 272));
namespace\__storeI64($l12 + 272, $l35);
namespace\__storeI64($l12 + 264, $l34);
namespace\__storeI64($l12 + 256, $l32);
$l6 = ($l28 & 1) ? $l6 : ((($l31 > (0.0))) ? ($l31 + $l6) : $l6);
$l36 = (F1686::run($l0, ($l12 + 256) & 0xFFFFFFFF, $l13, $l19, $l17, $l18, $l16, $l5, $l22, $l6, $l14, $l21, $l20, $l28, 1, ($l12 + 552) & 0xFFFFFFFF, ($l12 + 232) & 0xFFFFFFFF));
$l31 = 0.0;
if (((((int)(($l33 >= (0.0)))) === 0))) { goto B247; }
$l31 = $l33;
if ((($l33 != (0.0)))) { goto B247; }
$l31 = 0.0;
B247:
$l31 = $l36 - $l31;
if (((((int)(($l31 >= (0.0)))) === 0))) { goto B256; }
if ((($l31 != (0.0)))) { goto B255; }
B256:
$l31 = 0.0;
B255:
$l6 = $l6 + $l31;
$l28 = 0;
B217:
$t67 = namespace\__loadI32($l12 + 512);
F110::run(($l12 + 288) & 0xFFFFFFFF, $t67, $l30);
$l31 = (namespace\__loadF64($l12 + 288));
if (((($l28 & 1) === 0))) { goto B273; }
if (((((int)(($l31 >= (0.0)))) === 0))) { goto B276; }
if ((($l31 != (0.0)))) { goto B272; }
B276:
$l31 = 0.0;
goto B272;
B273:
$l31 = (F413::run($l33, $l31));
B272:
$t73 = namespace\__loadF64($l12 + 312);
$t74 = namespace\__loadF64($l12 + 424);
$l31 = $l6 + $l31;
$t75 = namespace\__loadF64($l12 + 432);
F112::run($l0, ($l12 + 424) & 0xFFFFFFFF, ($l22 + $t73) - $t74, $l31 - $t75);
$t76 = namespace\__loadF64($l12 + 448);
$l6 = $l31 + $t76;
$l31 = (namespace\__loadF64($l12 + 304));
namespace\f113(($l12 + 552) & 0xFFFFFFFF, ($l12 + 424) & 0xFFFFFFFF);
$l28 = 0;
continue 1;
B188:
break;
}
$l25 = (namespace\__loadI64(0 + 1298456));
$l15 = $l25 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l15 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1)))) | ($l25 & -4294967296));
namespace\f153($l26, ($l26) ? ((($l23 === 0)) ? $l29 : 0) : $l29, $l23);
namespace\__storeI6432(0 + 1298456, $l25);
if ((((namespace\__loadI64($l12 + 536)) === 0))) { goto B310; }
$l31 = ($l28 & 1) ? $l6 : ((($l31 > (0.0))) ? ($l31 + $l6) : $l6);
$t81 = F1686::run($l0, ($l12 + 528) & 0xFFFFFFFF, $l13, $l19, $l17, $l18, $l16, $l5, $l22, $l31, $l14, $l21, $l20, $l28, 1, ($l12 + 552) & 0xFFFFFFFF, ($l12 + 232) & 0xFFFFFFFF);
$l6 = $l31 + $t81;
goto B309;
B310:
$t82 = namespace\__loadI32($l12 + 528);
$t83 = namespace\__loadI64($l12 + 544);
namespace\f153($t82, 0, $t83);
if (((((int)(($l31 > (0.0)))) === 0))) { goto B309; }
$l6 = $l31 + $l6;
B309:
$t85 = namespace\__loadI32($l10);
$t86 = namespace\__loadI64($l10 + 8);
$t87 = namespace\__loadI64($l10 + 16);
namespace\f153($t85, $t86, $t87);
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l12 + 568)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l12 + 560)));
namespace\__storeI64($l10, (namespace\__loadI64($l12 + 552)));
goto B40;
B76:
namespace\f48(340407774, 13);
namespace\__trap();
B75:
namespace\f48(340407774, 61);
namespace\__trap();
B74:
namespace\f48(340407774, 135);
namespace\__trap();
B73:
$l15 = (namespace\__loadI64($l10));
namespace\__storeI64($l10, 0);
$l25 = (namespace\__loadI64($l10 + 8));
namespace\__storeI64($l10 + 8, 0);
$l23 = (namespace\__loadI64($l10 + 16));
namespace\__storeI64($l10 + 16, 0);
namespace\__storeI64($l12 + 304, $l23);
namespace\__storeI64($l12 + 296, $l25);
namespace\__storeI64($l12 + 288, $l15);
$l27 = 0;
$l15 = 0;
if ((($l25 === 0))) { goto B361; }
namespace\f78(($l12 + 32) & 0xFFFFFFFF, 0, 0, 0, 104, $l25, 0, 680815549);
$l27 = (namespace\__loadI32($l12 + 32));
$l15 = (namespace\__loadI64($l12 + 48));
B361:
namespace\__store24($l12 + 576, $l15, 0, $l27);
$l31 = (F1686::run($l0, ($l12 + 288) & 0xFFFFFFFF, $l13, $l19, $l17, $l18, $l16, $l5, $l22, $l6, $l14, $l21, $l20, 1, 0, ($l12 + 576) & 0xFFFFFFFF, ($l12 + 232) & 0xFFFFFFFF));
$t98 = namespace\__loadI32($l10);
$t99 = namespace\__loadI64($l10 + 8);
$t100 = namespace\__loadI64($l10 + 16);
namespace\f153($t98, $t99, $t100);
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l12 + 592)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l12 + 584)));
namespace\__storeI64($l10, (namespace\__loadI64($l12 + 576)));
$l6 = $l6 + $l31;
B40:
$l31 = 0.0;
$t104 = namespace\__loadF64($l3 + 136);
$l6 = $l6 - $t104;
if (((((int)(($l6 >= (0.0)))) === 0))) { goto B389; }
$l31 = $l6;
if ((($l6 != (0.0)))) { goto B389; }
$l31 = 0.0;
B389:
$t107 = namespace\__loadI64($l0 + 264);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t107 ^ \PHP_INT_MIN)))) { goto B401; }
$l24 = ((namespace\__loadI32($l0 + 256)) + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l27 = (namespace\__loadI328U((($l24 + 3035) & 0xFFFFFFFF)));
if ((((namespace\__loadI328U($l3 + 96)) !== 1))) { goto B414; }
$l5 = 0.0;
$t113 = namespace\__loadF64($l3 + 104);
$t114 = namespace\__loadF64($l3 + 144);
$l6 = $t113 - $t114;
if ((($l6 > (0.0)))) { goto B413; }
goto B412;
B414:
$t116 = namespace\__loadF64($l3 + 112);
$l6 = (F955::run((int)((($l27 & 255) === 14)), $l24, $l31, $t116, $l5, $l3, ($l3 + 32) & 0xFFFFFFFF));
B413:
if (((($l27 & 255) !== 14))) { goto B430; }
if ((($l6 > $l31))) { goto B411; }
B430:
$l5 = $l6;
B412:
$l27 = (F483::run(($l0 + 1472) & 0xFFFFFFFF, $l2, 1229288));
if (((((int)(($l5 > ($l31 + (0.01))))) === 0))) { goto B400; }
if (((($l27 & 1) === 0))) { goto B400; }
$l31 = $l5 - $l31;
$l25 = (namespace\__loadI64($l10 + 8));
if (((((int)(($l25 === 0))) === 0))) { goto B410; }
$l27 = 1298688;
goto B409;
B411:
$l31 = $l6 - $l31;
$t126 = ((namespace\__loadI328U($l24 + 3058)) + 4294967293) & 0xFFFFFFFF;
if ($t126 === 0) { goto B454; } elseif ($t126 === 1) { goto B453; } else { goto B399; }
B454:
$l31 = $l31 * (0.5);
B453:
if (((((int)(($l31 > (0.0)))) === 0))) { goto B399; }
$l25 = (namespace\__loadI64($l10 + 8));
if (((((int)(($l25 === 0))) === 0))) { goto B464; }
$l27 = 1298688;
goto B463;
B464:
$l27 = (namespace\__loadI32($l10));
if ((((namespace\__loadI64($l10 + 16)) !== 0))) { goto B463; }
namespace\__store24($l12 + 288, 0, $l25, $l27);
namespace\f474(($l12 + 288) & 0xFFFFFFFF, $l25, $l25, 3353133041);
$l27 = (namespace\__loadI32($l12 + 288));
$l15 = (namespace\__loadI64($l12 + 296));
namespace\__store24($l10, (namespace\__loadI64($l12 + 304)), $l15, $l27);
B463:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l25 === 0))) { goto B399; }
F112::run($l0, $l27, 0.0, $l31);
$l25 = (\is_int($v64 = $l25 + -1) ? $v64 : namespace\__add64($l25, -1));
$l27 = ($l27 + 104) & 0xFFFFFFFF;
continue 1;
}
B410:
$l27 = (namespace\__loadI32($l10));
if ((((namespace\__loadI64($l10 + 16)) !== 0))) { goto B409; }
namespace\__store24($l12 + 288, 0, $l25, $l27);
namespace\f474(($l12 + 288) & 0xFFFFFFFF, $l25, $l25, 3353133041);
$l27 = (namespace\__loadI32($l12 + 288));
$l15 = (namespace\__loadI64($l12 + 296));
namespace\__store24($l10, (namespace\__loadI64($l12 + 304)), $l15, $l27);
B409:
$l31 = $l31 * (0.5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l25 === 0))) { goto B400; }
F112::run($l0, $l27, 0.0, $l31);
$l25 = (\is_int($v64 = $l25 + -1) ? $v64 : namespace\__add64($l25, -1));
$l27 = ($l27 + 104) & 0xFFFFFFFF;
continue 1;
}
B401:
namespace\f48(1676566520, 49);
namespace\__trap();
B400:
$l6 = $l5;
B399:
namespace\__storeI64($l12 + 80, (namespace\__loadI64($l10)));
namespace\__storeI64($l12 + 88, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l12 + 96, (namespace\__loadI64($l10 + 16)));
$t147 = namespace\__loadF64($l3 + 120);
$t148 = namespace\__loadF64($l3 + 144);
$t149 = namespace\__loadI328U($l3 + 193);
F1772::run(($l12 + 128) & 0xFFFFFFFF, $l0, $l1, 0, $l2, $l13, $l3, ($l3 + 32) & 0xFFFFFFFF, $l4, $t147, $l6 + $t148, $t149, $l7, $l8, $l9, ($l12 + 80) & 0xFFFFFFFF);
if (((($l14 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B552; }
$l24 = ($l0 + 3080) & 0xFFFFFFFF;
$l15 = (F147::run(($l12 + 128) & 0xFFFFFFFF, $l24));
$l25 = (namespace\__loadI64($l0 + 3088));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B549; }
$l10 = ($l14 & 0xFFFFFFFF);
$l28 = (namespace\__loadI32($l0 + 3080));
$l23 = 0;
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B566; }
namespace\__store24($l12 + 288, 0, $l25, $l28);
namespace\f148(($l12 + 288) & 0xFFFFFFFF, $l25, $l25, 3353133041);
$l28 = (namespace\__loadI32($l12 + 288));
$l25 = (namespace\__loadI64($l12 + 296));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l12 + 304)), $l25, $l28);
B566:
$l30 = ($l15 & 0xFFFFFFFF);
$l27 = (($l30 * 696) & 0xFFFFFFFF);
namespace\__storeI32((((($l28 + $l27) & 0xFFFFFFFF) + 660) & 0xFFFFFFFF), $l10);
$t160 = namespace\__loadI32($l24);
$t161 = namespace\__loadF64($l3 + 176);
namespace\__storeF64((((($t160 + $l27) & 0xFFFFFFFF) + 560) & 0xFFFFFFFF), $t161);
$t162 = namespace\__loadI32($l24);
$t163 = namespace\__loadF64($l3 + 184);
namespace\__storeF64((((($t162 + $l27) & 0xFFFFFFFF) + 568) & 0xFFFFFFFF), $t163);
$l27 = 0;
$l25 = (namespace\__loadI64($l12 + 240));
if ((($l25 === 0))) { goto B595; }
namespace\f78(($l12 + 8) & 0xFFFFFFFF, 0, 0, 0, 8, $l25, 0, 3353133041);
$l27 = (namespace\__loadI32($l12 + 8));
$l23 = (namespace\__loadI64($l12 + 24));
B595:
namespace\__store24($l12 + 104, $l23, 0, $l27);
$l27 = (namespace\__loadI32($l12 + 232));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l25 === 0))) { goto B551; }
$t170 = namespace\__loadF64($l27);
F948::run(($l12 + 104) & 0xFFFFFFFF, $t170);
$l25 = (\is_int($v64 = $l25 + -1) ? $v64 : namespace\__add64($l25, -1));
$l27 = ($l27 + 24) & 0xFFFFFFFF;
continue 1;
}
B552:
if ((((namespace\__loadI64($l12 + 248)) === 0))) { goto B550; }
namespace\f85((namespace\__loadI6432U($l12 + 232)));
goto B550;
B551:
$l25 = (namespace\__loadI64($l0 + 3088));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B548; }
$l27 = (namespace\__loadI32($l0 + 3080));
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B636; }
namespace\__store24($l12 + 288, 0, $l25, $l27);
namespace\f148(($l12 + 288) & 0xFFFFFFFF, $l25, $l25, 3353133041);
$l27 = (namespace\__loadI32($l12 + 288));
$l25 = (namespace\__loadI64($l12 + 296));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l12 + 304)), $l25, $l27);
B636:
$l0 = (($l30 * 696) & 0xFFFFFFFF);
$l3 = ($l27 + $l0) & 0xFFFFFFFF;
$l27 = ($l3 + 456) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l3 + 472) & 0xFFFFFFFF))) === 0))) { goto B658; }
namespace\f85((namespace\__loadI6432U($l27)));
B658:
namespace\__storeI64($l27 + 16, (namespace\__loadI64($l12 + 120)));
namespace\__storeI64($l27 + 8, (namespace\__loadI64($l12 + 112)));
namespace\__storeI64($l27, (namespace\__loadI64($l12 + 104)));
$l0 = ((namespace\__loadI32($l24)) + $l0) & 0xFFFFFFFF;
$l27 = ($l0 + 480) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l0 + 496) & 0xFFFFFFFF))) === 0))) { goto B674; }
namespace\f85((namespace\__loadI6432U($l27)));
B674:
namespace\__storeI64($l27 + 16, (namespace\__loadI64($l12 + 248)));
namespace\__storeI64($l27 + 8, (namespace\__loadI64($l12 + 240)));
namespace\__storeI64($l27, (namespace\__loadI64($l12 + 232)));
B550:
namespace\f113($l11, ($l12 + 128) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l12 + 624) & 0xFFFFFFFF;
return;
B549:
namespace\f48(1676566520, 175);
namespace\__trap();
B548:
namespace\f48(1676566520, 211);
namespace\__trap();
}
}
