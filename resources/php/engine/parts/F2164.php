<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2164 {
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
$l31 = 0;
$l32 = 0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0;
$l36 = 0;
$l37 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 640) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = 0;
$t0 = namespace\__loadI64($l0 + 2432);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B30; }
$l13 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B30:
namespace\__zero24($l12 + 232);
$l14 = (namespace\__loadI64($l3 + 168));
if (((($l14 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B41; }
$l15 = (namespace\__loadI64($l10 + 8));
if ((($l15 === 0))) { goto B41; }
$l16 = (namespace\__loadF64((($l3 + 48) & 0xFFFFFFFF)));
$l17 = (namespace\__loadF64((($l3 + 16) & 0xFFFFFFFF)));
$l18 = (namespace\__loadF64($l3 + 32));
$l19 = (namespace\__loadF64($l3));
$l20 = (namespace\__loadF64($l3 + 184));
$l21 = (namespace\__loadF64($l3 + 176));
$l6 = (namespace\__loadF64($l3 + 136));
$l22 = (namespace\__loadF64($l3 + 128));
$l23 = (namespace\__loadI64($l0 + 736));
$l24 = (namespace\__loadI32($l0 + 728));
$l25 = $l15;
$l26 = (namespace\__loadI32($l10));
$l27 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l25 === 0))) { goto B78; }
$l28 = (namespace\__loadI32((($l27 + 84) & 0xFFFFFFFF)));
if ((!(($l28 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B77; }
if (((namespace\__loadI328U((($l24 + ((($l28 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3119)))) { goto B88; }
if (((F2175::run($l27, $l24, $l23, 0)) & 1)) { goto B87; }
B88:
$l25 = (\is_int($v64 = $l25 + -1) ? $v64 : namespace\__add64($l25, -1));
$l27 = ($l27 + 112) & 0xFFFFFFFF;
continue 1;
B87:
break;
}
namespace\__zero24($l12 + 616);
$l25 = (namespace\__loadI64($l10));
namespace\__storeI64($l10, 0);
$l15 = (namespace\__loadI64($l10 + 8));
namespace\__storeI64($l10 + 8, 0);
$l29 = (namespace\__loadI64($l10 + 16));
namespace\__storeI64($l10 + 16, 0);
namespace\__storeI64($l12 + 304, $l29);
namespace\__storeI64($l12 + 296, $l15);
namespace\__storeI64($l12 + 288, $l25);
F2176::run($l24, $l23, ($l12 + 288) & 0xFFFFFFFF, ($l12 + 616) & 0xFFFFFFFF, 0);
$t29 = namespace\__loadI32($l10);
$t30 = namespace\__loadI64($l10 + 8);
$t31 = namespace\__loadI64($l10 + 16);
namespace\f150($t29, $t30, $t31);
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l12 + 632)));
$l15 = (namespace\__loadI64($l12 + 624));
namespace\__storeI64($l10 + 8, $l15);
$l25 = (namespace\__loadI64($l12 + 616));
namespace\__storeI64($l10, $l25);
$l26 = ($l25 & 0xFFFFFFFF);
B78:
$l27 = ($l26 + 84) & 0xFFFFFFFF;
$l30 = ($l23 & 0xFFFFFFFF);
$l25 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l25 = (\is_int($v64 = $l25 + 1) ? $v64 : namespace\__add64($l25, 1));
if ((($l15 === $l25))) { goto B74; }
$l28 = (namespace\__loadI32($l27));
if ((($l28 >= $l30))) { goto B76; }
$l27 = ($l27 + 112) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l24 + ((($l28 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3119)) === 0))) { continue 1; }
break;
}
namespace\__storeI64($l10, 0);
namespace\__storeI64($l10 + 8, 0);
$l29 = (namespace\__loadI64($l10 + 16));
namespace\__storeI64($l10 + 16, 0);
$l31 = 0;
$l27 = 0;
$l25 = 0;
if ((($l15 === 0))) { goto B158; }
namespace\f73(($l12 + 48) & 0xFFFFFFFF, 0, 0, 0, 112, $l15, 0, 680815549);
$l27 = (namespace\__loadI32($l12 + 48));
$l25 = (namespace\__loadI64($l12 + 64));
$l31 = $l15;
B158:
namespace\__store24($l12 + 568, $l25, 0, $l27);
namespace\__storeI64($l12 + 544, 0);
namespace\__storeI64($l12 + 552, 0);
namespace\__storeI64($l12 + 560, 0);
$l32 = ($l0 + 3024) & 0xFFFFFFFF;
$l25 = 0;
$l30 = 1;
$l33 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l27 = ($l26 + (namespace\__mul32((($l25 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l25))) { goto B182; }
namespace\__copy($__bloodpdfEngineM, ($l12 + 320) & 0xFFFFFFFF, $l27, 112);
if ((($l29 !== 0))) { goto B188; }
F424::run(($l12 + 320) & 0xFFFFFFFF);
B188:
namespace\__copy($__bloodpdfEngineM, ($l12 + 432) & 0xFFFFFFFF, ($l12 + 320) & 0xFFFFFFFF, 112);
$l28 = (namespace\__loadI32($l12 + 516));
if ((!(($l28 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B75; }
$l25 = (\is_int($v64 = $l25 + 1) ? $v64 : namespace\__add64($l25, 1));
if ((((namespace\__loadI328U((($l24 + ((($l28 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3119)) === 1))) { goto B199; }
$l27 = ($l27 + 112) & 0xFFFFFFFF;
namespace\f145(($l12 + 544) & 0xFFFFFFFF, ($l12 + 320) & 0xFFFFFFFF);
continue 1;
B199:
break;
}
$l23 = (namespace\__loadI64($l12 + 552));
if (((((int)(($l23 === 0))) === 0))) { goto B210; }
$l34 = $l33;
goto B209;
B210:
$t53 = namespace\__loadI32((((((namespace\__loadI32($l12 + 544)) + (namespace\__mul32((($l23 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF));
F537::run(($l12 + 256) & 0xFFFFFFFF, $t53, $l32);
$l23 = (namespace\__loadI64($l12 + 544));
namespace\__storeI64($l12 + 544, 0);
$l35 = (namespace\__loadI64($l12 + 552));
namespace\__storeI64($l12 + 552, 0);
$l36 = (namespace\__loadI64($l12 + 560));
namespace\__storeI64($l12 + 560, 0);
$l34 = (namespace\__loadF64($l12 + 272));
namespace\__storeI64($l12 + 272, $l36);
namespace\__storeI64($l12 + 264, $l35);
namespace\__storeI64($l12 + 256, $l23);
$l6 = ($l30 & 1) ? $l6 : ((($l33 > (0.0))) ? ($l33 + $l6) : $l6);
$l37 = (F1708::run($l0, ($l12 + 256) & 0xFFFFFFFF, $l13, $l19, $l17, $l18, $l16, $l5, $l22, $l6, $l14, $l21, $l20, $l30, 1, ($l12 + 568) & 0xFFFFFFFF, ($l12 + 232) & 0xFFFFFFFF));
$l33 = 0.0;
if (((((int)(($l34 >= (0.0)))) === 0))) { goto B239; }
$l33 = $l34;
if ((($l34 != (0.0)))) { goto B239; }
$l33 = 0.0;
B239:
$l33 = $l37 - $l33;
if (((((int)(($l33 >= (0.0)))) === 0))) { goto B248; }
if ((($l33 != (0.0)))) { goto B247; }
B248:
$l33 = 0.0;
B247:
$l6 = $l6 + $l33;
$l30 = 0;
B209:
$t63 = namespace\__loadI32($l12 + 520);
F537::run(($l12 + 288) & 0xFFFFFFFF, $t63, $l32);
$l33 = (namespace\__loadF64($l12 + 288));
if (((($l30 & 1) === 0))) { goto B265; }
if (((((int)(($l33 >= (0.0)))) === 0))) { goto B268; }
if ((($l33 != (0.0)))) { goto B264; }
B268:
$l33 = 0.0;
goto B264;
B265:
$l33 = (F450::run($l34, $l33));
B264:
$t69 = namespace\__loadF64($l12 + 312);
$t70 = namespace\__loadF64($l12 + 432);
$l33 = $l6 + $l33;
$t71 = namespace\__loadF64($l12 + 440);
F580::run($l0, ($l12 + 432) & 0xFFFFFFFF, ($l22 + $t69) - $t70, $l33 - $t71);
$t72 = namespace\__loadF64($l12 + 456);
$l6 = $l33 + $t72;
$l33 = (namespace\__loadF64($l12 + 304));
namespace\f145(($l12 + 568) & 0xFFFFFFFF, ($l12 + 432) & 0xFFFFFFFF);
$l24 = (namespace\__loadI32($l0 + 728));
$l23 = (namespace\__loadI64($l0 + 736));
$l30 = 0;
continue 1;
B182:
break;
}
$l25 = (namespace\__loadI64(0 + 1299352));
$l23 = $l25 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l23 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1)))) | ($l25 & -4294967296));
namespace\f150($l26, ($l26) ? ((($l29 === 0)) ? $l31 : 0) : $l31, $l29);
namespace\__storeI6432(0 + 1299352, $l25);
if ((((namespace\__loadI64($l12 + 552)) === 0))) { goto B306; }
$l33 = ($l30 & 1) ? $l6 : ((($l33 > (0.0))) ? ($l33 + $l6) : $l6);
$t79 = F1708::run($l0, ($l12 + 544) & 0xFFFFFFFF, $l13, $l19, $l17, $l18, $l16, $l5, $l22, $l33, $l14, $l21, $l20, $l30, 1, ($l12 + 568) & 0xFFFFFFFF, ($l12 + 232) & 0xFFFFFFFF);
$l6 = $l33 + $t79;
goto B305;
B306:
$t80 = namespace\__loadI32($l12 + 544);
$t81 = namespace\__loadI64($l12 + 560);
namespace\f150($t80, 0, $t81);
if (((((int)(($l33 > (0.0)))) === 0))) { goto B305; }
$l6 = $l33 + $l6;
B305:
$t83 = namespace\__loadI32($l10);
$t84 = namespace\__loadI64($l10 + 8);
$t85 = namespace\__loadI64($l10 + 16);
namespace\f150($t83, $t84, $t85);
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l12 + 584)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l12 + 576)));
namespace\__storeI64($l10, (namespace\__loadI64($l12 + 568)));
goto B41;
B77:
namespace\f48(340407774, 13);
namespace\__trap();
B76:
namespace\f48(340407774, 61);
namespace\__trap();
B75:
namespace\f48(340407774, 135);
namespace\__trap();
B74:
$l23 = (namespace\__loadI64($l10));
namespace\__storeI64($l10, 0);
$l25 = (namespace\__loadI64($l10 + 8));
namespace\__storeI64($l10 + 8, 0);
$l15 = (namespace\__loadI64($l10 + 16));
namespace\__storeI64($l10 + 16, 0);
namespace\__storeI64($l12 + 304, $l15);
namespace\__storeI64($l12 + 296, $l25);
namespace\__storeI64($l12 + 288, $l23);
$l27 = 0;
$l23 = 0;
if ((($l25 === 0))) { goto B357; }
namespace\f73(($l12 + 24) & 0xFFFFFFFF, 0, 0, 0, 112, $l25, 0, 680815549);
$l27 = (namespace\__loadI32($l12 + 24));
$l23 = (namespace\__loadI64($l12 + 40));
B357:
namespace\__store24($l12 + 592, $l23, 0, $l27);
$l33 = (F1708::run($l0, ($l12 + 288) & 0xFFFFFFFF, $l13, $l19, $l17, $l18, $l16, $l5, $l22, $l6, $l14, $l21, $l20, 1, 0, ($l12 + 592) & 0xFFFFFFFF, ($l12 + 232) & 0xFFFFFFFF));
$t96 = namespace\__loadI32($l10);
$t97 = namespace\__loadI64($l10 + 8);
$t98 = namespace\__loadI64($l10 + 16);
namespace\f150($t96, $t97, $t98);
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l12 + 608)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l12 + 600)));
namespace\__storeI64($l10, (namespace\__loadI64($l12 + 592)));
$l6 = $l6 + $l33;
B41:
$l33 = 0.0;
$t102 = namespace\__loadF64($l3 + 136);
$l6 = $l6 - $t102;
if (((((int)(($l6 >= (0.0)))) === 0))) { goto B385; }
$l33 = $l6;
if ((($l6 != (0.0)))) { goto B385; }
$l33 = 0.0;
B385:
$t105 = namespace\__loadI64($l0 + 736);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t105 ^ \PHP_INT_MIN)))) { goto B397; }
$l24 = ((namespace\__loadI32($l0 + 728)) + ((($l13 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l27 = (namespace\__loadI328U((($l24 + 3059) & 0xFFFFFFFF)));
if ((((namespace\__loadI328U($l3 + 96)) !== 1))) { goto B410; }
$l5 = 0.0;
$t111 = namespace\__loadF64($l3 + 104);
$t112 = namespace\__loadF64($l3 + 144);
$l6 = $t111 - $t112;
if ((($l6 > (0.0)))) { goto B409; }
goto B408;
B410:
$t114 = namespace\__loadF64($l3 + 112);
$l6 = (F991::run((int)((($l27 & 255) === 14)), $l24, $l33, $t114, $l5, $l3, ($l3 + 32) & 0xFFFFFFFF));
B409:
if (((($l27 & 255) !== 14))) { goto B426; }
if ((($l6 > $l33))) { goto B407; }
B426:
$l5 = $l6;
B408:
$l27 = (F536::run(($l0 + 2496) & 0xFFFFFFFF, $l2, 1226992));
if (((((int)(($l5 > ($l33 + (0.01))))) === 0))) { goto B396; }
if (((($l27 & 1) === 0))) { goto B396; }
$l33 = $l5 - $l33;
$l25 = (namespace\__loadI64($l10 + 8));
if (((((int)(($l25 === 0))) === 0))) { goto B406; }
$l27 = 1299584;
goto B405;
B407:
$l33 = $l6 - $l33;
$t124 = ((namespace\__loadI328U($l24 + 3082)) + 4294967293) & 0xFFFFFFFF;
if ($t124 === 0) { goto B450; } elseif ($t124 === 1) { goto B449; } else { goto B395; }
B450:
$l33 = $l33 * (0.5);
B449:
if (((((int)(($l33 > (0.0)))) === 0))) { goto B395; }
$l25 = (namespace\__loadI64($l10 + 8));
if (((((int)(($l25 === 0))) === 0))) { goto B460; }
$l27 = 1299584;
goto B459;
B460:
$l27 = (namespace\__loadI32($l10));
if ((((namespace\__loadI64($l10 + 16)) !== 0))) { goto B459; }
namespace\__store24($l12 + 288, 0, $l25, $l27);
namespace\f528(($l12 + 288) & 0xFFFFFFFF, $l25, $l25, 3353133041);
$l27 = (namespace\__loadI32($l12 + 288));
$l23 = (namespace\__loadI64($l12 + 296));
namespace\__store24($l10, (namespace\__loadI64($l12 + 304)), $l23, $l27);
B459:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l25 === 0))) { goto B395; }
F580::run($l0, $l27, 0.0, $l33);
$l25 = (\is_int($v64 = $l25 + -1) ? $v64 : namespace\__add64($l25, -1));
$l27 = ($l27 + 112) & 0xFFFFFFFF;
continue 1;
}
B406:
$l27 = (namespace\__loadI32($l10));
if ((((namespace\__loadI64($l10 + 16)) !== 0))) { goto B405; }
namespace\__store24($l12 + 288, 0, $l25, $l27);
namespace\f528(($l12 + 288) & 0xFFFFFFFF, $l25, $l25, 3353133041);
$l27 = (namespace\__loadI32($l12 + 288));
$l23 = (namespace\__loadI64($l12 + 296));
namespace\__store24($l10, (namespace\__loadI64($l12 + 304)), $l23, $l27);
B405:
$l33 = $l33 * (0.5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l25 === 0))) { goto B396; }
F580::run($l0, $l27, 0.0, $l33);
$l25 = (\is_int($v64 = $l25 + -1) ? $v64 : namespace\__add64($l25, -1));
$l27 = ($l27 + 112) & 0xFFFFFFFF;
continue 1;
}
B397:
namespace\f48(1676566520, 49);
namespace\__trap();
B396:
$l6 = $l5;
B395:
namespace\__storeI64($l12 + 72, (namespace\__loadI64($l10)));
namespace\__storeI64($l12 + 80, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l12 + 88, (namespace\__loadI64($l10 + 16)));
$t145 = namespace\__loadF64($l3 + 120);
$t146 = namespace\__loadF64($l3 + 144);
$t147 = namespace\__loadI328U($l3 + 193);
F1777::run(($l12 + 120) & 0xFFFFFFFF, $l0, $l1, 0, $l2, $l13, $l3, ($l3 + 32) & 0xFFFFFFFF, $l4, $t145, $l6 + $t146, $t147, $l7, $l8, $l9, ($l12 + 72) & 0xFFFFFFFF);
if (((($l14 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B548; }
$l24 = ($l0 + 4352) & 0xFFFFFFFF;
$l23 = (F143::run(($l12 + 120) & 0xFFFFFFFF, $l24));
$l25 = (namespace\__loadI64($l0 + 4360));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B545; }
$l10 = ($l14 & 0xFFFFFFFF);
$l28 = (namespace\__loadI32($l0 + 4352));
$l15 = 0;
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B562; }
namespace\__store24($l12 + 288, 0, $l25, $l28);
namespace\f144(($l12 + 288) & 0xFFFFFFFF, $l25, $l25, 3353133041);
$l28 = (namespace\__loadI32($l12 + 288));
$l25 = (namespace\__loadI64($l12 + 296));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l12 + 304)), $l25, $l28);
B562:
$l30 = ($l23 & 0xFFFFFFFF);
$l27 = (($l30 * 696) & 0xFFFFFFFF);
namespace\__storeI32((($l28 + $l27) & 0xFFFFFFFF) + 660, $l10);
$t158 = namespace\__loadI32($l24);
$t159 = namespace\__loadF64($l3 + 176);
namespace\__storeF64((($t158 + $l27) & 0xFFFFFFFF) + 560, $t159);
$t160 = namespace\__loadI32($l24);
$t161 = namespace\__loadF64($l3 + 184);
namespace\__storeF64((($t160 + $l27) & 0xFFFFFFFF) + 568, $t161);
$l27 = 0;
$l25 = (namespace\__loadI64($l12 + 240));
if ((($l25 === 0))) { goto B591; }
namespace\f73($l12, 0, 0, 0, 8, $l25, 0, 3353133041);
$l27 = (namespace\__loadI32($l12));
$l15 = (namespace\__loadI64($l12 + 16));
B591:
namespace\__store24($l12 + 96, $l15, 0, $l27);
$l27 = (namespace\__loadI32($l12 + 232));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l25 === 0))) { goto B547; }
$t168 = namespace\__loadF64($l27);
F984::run(($l12 + 96) & 0xFFFFFFFF, $t168);
$l25 = (\is_int($v64 = $l25 + -1) ? $v64 : namespace\__add64($l25, -1));
$l27 = ($l27 + 24) & 0xFFFFFFFF;
continue 1;
}
B548:
if ((((namespace\__loadI64($l12 + 248)) === 0))) { goto B546; }
namespace\f80((namespace\__loadI6432U($l12 + 232)));
goto B546;
B547:
$l25 = (namespace\__loadI64($l0 + 4360));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B544; }
$l27 = (namespace\__loadI32($l0 + 4352));
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B632; }
namespace\__store24($l12 + 288, 0, $l25, $l27);
namespace\f144(($l12 + 288) & 0xFFFFFFFF, $l25, $l25, 3353133041);
$l27 = (namespace\__loadI32($l12 + 288));
$l25 = (namespace\__loadI64($l12 + 296));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l12 + 304)), $l25, $l27);
B632:
$l0 = (($l30 * 696) & 0xFFFFFFFF);
$l3 = ($l27 + $l0) & 0xFFFFFFFF;
$l27 = ($l3 + 456) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l3 + 472)) === 0))) { goto B654; }
namespace\f80((namespace\__loadI6432U($l27)));
B654:
namespace\__storeI64($l27 + 16, (namespace\__loadI64($l12 + 112)));
namespace\__storeI64($l27 + 8, (namespace\__loadI64($l12 + 104)));
namespace\__storeI64($l27, (namespace\__loadI64($l12 + 96)));
$l0 = ((namespace\__loadI32($l24)) + $l0) & 0xFFFFFFFF;
$l27 = ($l0 + 480) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 496)) === 0))) { goto B670; }
namespace\f80((namespace\__loadI6432U($l27)));
B670:
namespace\__storeI64($l27 + 16, (namespace\__loadI64($l12 + 248)));
namespace\__storeI64($l27 + 8, (namespace\__loadI64($l12 + 240)));
namespace\__storeI64($l27, (namespace\__loadI64($l12 + 232)));
B546:
namespace\f145($l11, ($l12 + 120) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l12 + 640) & 0xFFFFFFFF;
return;
B545:
namespace\f48(1676566520, 175);
namespace\__trap();
B544:
namespace\f48(1676566520, 211);
namespace\__trap();
}
}
