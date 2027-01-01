<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F394 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0.0;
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
$l19 = ($__bloodpdfEngineG0 - 22000) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l19;
$l20 = 0;
namespace\__fill($__bloodpdfEngineM, ($l19 + 18032) & 0xFFFFFFFF, 0, 3672);
namespace\__fill($__bloodpdfEngineM, ($l19 + 14184) & 0xFFFFFFFF, 0, 48);
namespace\__fill($__bloodpdfEngineM, ($l19 + 13424) & 0xFFFFFFFF, 0, 48);
$l12 = (F356::run($l12));
$l21 = (F313::run($l1));
F441::run(($l19 + 21704) & 0xFFFFFFFF);
$l22 = ((namespace\__loadI32($l2 + 256)) + 3103) & 0xFFFFFFFF;
$l23 = (namespace\__loadI64($l2 + 264));
$l24 = (namespace\__loadI328U($l19 + 21946));
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === 0))) { goto B62; }
$l24 = (((namespace\__loadI64((($l22 + 4294966561) & 0xFFFFFFFF))) === 0)) ? $l24 : 1;
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
$l20 = ((int)(((namespace\__loadI328U($l22)) === 3))) | $l20;
$l25 = ((int)(((namespace\__loadI328U((($l22 + 4294967295) & 0xFFFFFFFF))) === 2))) | $l25;
$l22 = ($l22 + 3128) & 0xFFFFFFFF;
continue 1;
}
B62:
namespace\__storeI328($l19 + 21946, $l24);
namespace\__copy($__bloodpdfEngineM, ($l19 + 4952) & 0xFFFFFFFF, $l1, 280);
namespace\__copy($__bloodpdfEngineM, ($l19 + 5232) & 0xFFFFFFFF, $l4, 96);
namespace\__fill($__bloodpdfEngineM, $l4, 0, 80);
namespace\__storeI64($l4 + 88, 4194304);
namespace\__storeI64($l4 + 80, 32);
F314::run(($l19 + 1280) & 0xFFFFFFFF, ($l19 + 4952) & 0xFFFFFFFF, $l2, ($l19 + 5232) & 0xFFFFFFFF, $l7, $l8);
namespace\__copy($__bloodpdfEngineM, ($l19 + 18032) & 0xFFFFFFFF, ($l19 + 1280) & 0xFFFFFFFF, 3672);
namespace\__storeI64($l19 + 21056, 0);
namespace\__storeI64($l19 + 21064, 0);
$l26 = (namespace\__loadF64($l9 + 16));
namespace\__storeF64($l19 + 21080, (\floor((namespace\__fdiv((namespace\__fdiv($l26, $l12)), (0.75))))) * (0.75));
$l27 = (namespace\__loadF64($l9 + 8));
namespace\__storeF64($l19 + 21072, (\floor((namespace\__fdiv((namespace\__fdiv($l27, $l12)), (0.75))))) * (0.75));
if (((($l25 & 1) === 0))) { goto B94; }
F343::run(($l19 + 21376) & 0xFFFFFFFF, 1052960, 0, 64, 0);
B94:
if (((($l20 & 1) === 0))) { goto B99; }
F343::run(($l19 + 21376) & 0xFFFFFFFF, 1052798, 0, 61, 0);
B99:
$l28 = $l17 & 1;
$l29 = $l11 & 1;
$l1 = ($l19 + 21056) & 0xFFFFFFFF;
$l30 = ($l19 + 8240) & 0xFFFFFFFF;
$l31 = ($l19 + 8144) & 0xFFFFFFFF;
$l32 = ($l19 + 8464) & 0xFFFFFFFF;
$l33 = ($l19 + 8416) & 0xFFFFFFFF;
$l34 = ($l19 + 8336) & 0xFFFFFFFF;
$l35 = ($l19 + 8584) & 0xFFFFFFFF;
$l36 = ($l19 + 8016) & 0xFFFFFFFF;
$l37 = ($l19 + 7888) & 0xFFFFFFFF;
$l38 = ($l19 + 7760) & 0xFFFFFFFF;
$l39 = ($l19 + 7632) & 0xFFFFFFFF;
$l40 = ($l19 + 7504) & 0xFFFFFFFF;
$l41 = ($l19 + 7248) & 0xFFFFFFFF;
$l42 = ($l19 + 7120) & 0xFFFFFFFF;
$l43 = ($l19 + 8392) & 0xFFFFFFFF;
$l44 = ($l19 + 6840) & 0xFFFFFFFF;
$l45 = ($l19 + 7376) & 0xFFFFFFFF;
$l46 = ($l19 + 8488) & 0xFFFFFFFF;
$l47 = ($l19 + 5872) & 0xFFFFFFFF;
$l48 = ($l19 + 8440) & 0xFFFFFFFF;
$l49 = ($l19 + 8368) & 0xFFFFFFFF;
$l50 = ($l19 + 1240) & 0xFFFFFFFF;
$l51 = ($l19 + 1032) & 0xFFFFFFFF;
$l24 = ($l19 + 1160) & 0xFFFFFFFF;
$l52 = ($l19 + 904) & 0xFFFFFFFF;
$l53 = ($l19 + 776) & 0xFFFFFFFF;
$l54 = ($l19 + 648) & 0xFFFFFFFF;
$l25 = ($l19 + 1192) & 0xFFFFFFFF;
$l55 = ($l19 + 1216) & 0xFFFFFFFF;
$l56 = ($l19 + 368) & 0xFFFFFFFF;
$l57 = (namespace\__loadI64($l19 + 18296));
$l58 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l58 === $l57))) { goto B139; }
$l20 = ((namespace\__loadI32($l19 + 18288)) + (namespace\__mul32((($l58 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
$l23 = (namespace\__loadI64((($l20 + 1296) & 0xFFFFFFFF)));
$t17 = namespace\__loadI64((($l20 + 1288) & 0xFFFFFFFF));
if (((((($l23 < -6917529027641081856)) ? (((($l23 >> 56) & 255)) & 31) : $t17) === 0))) { goto B144; }
namespace\__store24($l19 + 18008, 0, 26, 1092075);
namespace\f191(($l20 + 1280) & 0xFFFFFFFF, ($l19 + 18008) & 0xFFFFFFFF);
$t19 = namespace\__loadI32($l19 + 18008);
$t20 = namespace\__loadI32($l19 + 18012);
$t21 = namespace\__loadI64($l19 + 18016);
$t22 = namespace\__loadI64($l19 + 18024);
F489::run(($l19 + 18032) & 0xFFFFFFFF, $t19, $t20, $t21, $t22);
B144:
$l58 = (\is_int($v64 = $l58 + 1) ? $v64 : namespace\__add64($l58, 1));
if (((((namespace\__loadI328U($l20 + 3036)) & 6) === 2))) { continue 1; }
$l23 = (namespace\__loadI64($l20 + 1336));
$l22 = 24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === 0))) { continue 2; }
if (((((namespace\f341(((namespace\__loadI32($l20 + 1328)) + $l22) & 0xFFFFFFFF, 1219064)) & 1) === 0))) { goto B174; }
F489::run(($l19 + 18032) & 0xFFFFFFFF, 1056791, 0, 47, 0);
B174:
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
$l22 = ($l22 + 80) & 0xFFFFFFFF;
continue 1;
}
break;
}
B139:
$l17 = ($l19 + 19784) & 0xFFFFFFFF;
F442::run($l17);
namespace\__copy($__bloodpdfEngineM, $l17, ($l19 + 21704) & 0xFFFFFFFF, 248);
namespace\__storeI328($l19 + 21691, (namespace\__loadI328U($l9)));
$t31 = namespace\__loadI32($l19 + 21136);
$t32 = namespace\__loadI64($l19 + 21144);
$t33 = namespace\__loadI64($l19 + 21152);
F319::run($t31, $t32, $t33);
namespace\__storeI328($l19 + 21698, $l29);
namespace\__storeI64($l19 + 21152, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l19 + 21144, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l19 + 21136, (namespace\__loadI64($l10)));
$t37 = namespace\__loadI32($l19 + 21400);
$t38 = namespace\__loadI64($l19 + 21408);
$t39 = namespace\__loadI64($l19 + 21416);
F323::run($t37, $t38, $t39);
namespace\__storeI328($l19 + 21695, $l28);
namespace\__storeI328($l19 + 21692, ($l13 & ($l11 ^ 4294967295)) & 1);
namespace\__storeF64($l19 + 21568, $l14);
namespace\__storeI64($l19 + 21416, (namespace\__loadI64($l18 + 16)));
namespace\__storeI64($l19 + 21408, (namespace\__loadI64($l18 + 8)));
namespace\__storeI64($l19 + 21400, (namespace\__loadI64($l18)));
$l2 = ($l19 + 20336) & 0xFFFFFFFF;
F316::run($l2);
namespace\__copy($__bloodpdfEngineM, $l2, $l15, 128);
F490::run(($l19 + 17904) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF, $l3, $l21, $l5, $l6);
F318::run(($l19 + 56) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF, $l3, $l21, ($l19 + 17904) & 0xFFFFFFFF);
$l22 = ($l19 + 21400) & 0xFFFFFFFF;
$l9 = ($l19 + 21136) & 0xFFFFFFFF;
$l23 = (namespace\__loadI64($l19 + 56));
$l6 = (F491::run(($l19 + 17904) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF));
$l20 = (int)(($l5 > (0.0)));
if ((($l20 === 0))) { goto B230; }
if ((($l6 > ($l5 + (0.01171875))))) { goto B229; }
B230:
if ((($l20 === 0))) { goto B228; }
if (((((int)(($l27 > (0.0)))) === 0))) { goto B228; }
$l5 = (F492::run(($l19 + 17904) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF, $l27, $l5, 0));
if (((((int)(($l5 < (1.0)))) === 0))) { goto B228; }
$l12 = $l12 * $l5;
goto B228;
B229:
$l59 = 0.6666666666666666;
$l5 = namespace\__fdiv($l5, $l6);
if ((($l5 < (0.6666666666666666)))) { goto B249; }
if ((($l5 != $l5))) { goto B249; }
$l59 = $l5;
if ((($l5 != (0.6666666666666666)))) { goto B249; }
$l59 = 0.6666666666666666;
B249:
$l20 = ((($l19 + 18032) & 0xFFFFFFFF) + 1472) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l19 + 4952) & 0xFFFFFFFF, $l20, 280);
namespace\__fill($__bloodpdfEngineM, $l20, 0, 280);
namespace\__copy($__bloodpdfEngineM, ($l19 + 1280) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF, 1472);
namespace\__fill($__bloodpdfEngineM, ($l19 + 18032) & 0xFFFFFFFF, 0, 1472);
$l20 = ($l19 + 20720) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l19 + 5232) & 0xFFFFFFFF, $l20, 96);
namespace\__fill($__bloodpdfEngineM, $l20, 0, 96);
F314::run(($l19 + 14232) & 0xFFFFFFFF, ($l19 + 4952) & 0xFFFFFFFF, ($l19 + 1280) & 0xFFFFFFFF, ($l19 + 5232) & 0xFFFFFFFF, $l7, $l8);
namespace\__storeI64($l19 + 17256, 0);
namespace\__storeI64($l19 + 17264, 0);
namespace\__storeI328($l19 + 17890, 1);
$l12 = $l12 * $l59;
$l5 = namespace\__fdiv($l26, $l12);
namespace\__storeF64($l19 + 17280, (\floor((namespace\__fdiv($l5, (0.75))))) * (0.75));
$l6 = namespace\__fdiv($l27, $l12);
namespace\__storeF64($l19 + 17272, (\floor((namespace\__fdiv($l6, (0.75))))) * (0.75));
namespace\__storeI328($l19 + 17892, (namespace\__loadI328U($l19 + 21692)));
namespace\__storeI328($l19 + 17895, (namespace\__loadI328U($l19 + 21695)));
namespace\__storeI328($l19 + 16226, (namespace\__loadI328U($l19 + 20026)));
$l23 = (namespace\__loadI64($l9));
namespace\__storeI64($l9, 0);
$l58 = (namespace\__loadI64($l9 + 8));
namespace\__storeI64($l9 + 8, 0);
$l57 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l9 + 16, 0);
namespace\__storeI64($l19 + 1296, $l57);
namespace\__storeI64($l19 + 1288, $l58);
namespace\__storeI64($l19 + 1280, $l23);
$t60 = namespace\__loadI32($l19 + 17336);
$t61 = namespace\__loadI64($l19 + 17344);
$t62 = namespace\__loadI64($l19 + 17352);
F319::run($t60, $t61, $t62);
namespace\__storeI64($l19 + 17352, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 17344, (namespace\__loadI64($l19 + 1288)));
namespace\__storeI64($l19 + 17336, (namespace\__loadI64($l19 + 1280)));
namespace\__storeI328($l19 + 17898, $l29);
$l23 = (namespace\__loadI64($l22));
namespace\__storeI64($l22, 0);
$l58 = (namespace\__loadI64($l22 + 8));
namespace\__storeI64($l22 + 8, 0);
$l57 = (namespace\__loadI64($l22 + 16));
namespace\__storeI64($l22 + 16, 0);
namespace\__storeI64($l19 + 1296, $l57);
namespace\__storeI64($l19 + 1288, $l58);
namespace\__storeI64($l19 + 1280, $l23);
$t69 = namespace\__loadI32($l19 + 17600);
$t70 = namespace\__loadI64($l19 + 17608);
$t71 = namespace\__loadI64($l19 + 17616);
F323::run($t69, $t70, $t71);
namespace\__storeI64($l19 + 17616, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 17608, (namespace\__loadI64($l19 + 1288)));
namespace\__storeI64($l19 + 17600, (namespace\__loadI64($l19 + 1280)));
$l23 = (namespace\__loadI64($l19 + 21160));
namespace\__storeI64($l19 + 21160, 0);
$l58 = (namespace\__loadI64($l19 + 21168));
namespace\__storeI64($l19 + 21168, 0);
$l57 = (namespace\__loadI64($l19 + 21176));
namespace\__storeI64($l19 + 21176, 0);
namespace\__storeI64($l19 + 1296, $l57);
namespace\__storeI64($l19 + 1288, $l58);
namespace\__storeI64($l19 + 1280, $l23);
$t78 = namespace\__loadI32($l19 + 17360);
$t79 = namespace\__loadI64($l19 + 17368);
$t80 = namespace\__loadI64($l19 + 17376);
F315::run($t78, $t79, $t80);
namespace\__storeI64($l19 + 17376, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 17368, (namespace\__loadI64($l19 + 1288)));
namespace\__storeI64($l19 + 17360, (namespace\__loadI64($l19 + 1280)));
$l20 = ((($l19 + 18032) & 0xFFFFFFFF) + 2176) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l19 + 1280) & 0xFFFFFFFF, $l20, 128);
namespace\__fill($__bloodpdfEngineM, $l20, 0, 128);
$l20 = ((($l19 + 14232) & 0xFFFFFFFF) + 2176) & 0xFFFFFFFF;
F316::run($l20);
namespace\__copy($__bloodpdfEngineM, $l20, ($l19 + 1280) & 0xFFFFFFFF, 128);
$l23 = (namespace\__loadI64($l19 + 21376));
namespace\__storeI64($l19 + 21376, 0);
$l58 = (namespace\__loadI64($l19 + 21384));
namespace\__storeI64($l19 + 21384, 0);
$l57 = (namespace\__loadI64($l19 + 21392));
namespace\__storeI64($l19 + 21392, 0);
namespace\__storeI64($l19 + 1296, $l57);
namespace\__storeI64($l19 + 1288, $l58);
namespace\__storeI64($l19 + 1280, $l23);
$t87 = namespace\__loadI32($l19 + 17576);
$t88 = namespace\__loadI64($l19 + 17584);
$t89 = namespace\__loadI64($l19 + 17592);
namespace\f344($t87, $t88, $t89);
namespace\__storeI64($l19 + 17592, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 17584, (namespace\__loadI64($l19 + 1288)));
namespace\__storeI64($l19 + 17576, (namespace\__loadI64($l19 + 1280)));
namespace\__copy($__bloodpdfEngineM, ($l19 + 1280) & 0xFFFFFFFF, $l2, 128);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 128);
$l20 = ($l19 + 16536) & 0xFFFFFFFF;
F316::run($l20);
namespace\__copy($__bloodpdfEngineM, $l20, ($l19 + 1280) & 0xFFFFFFFF, 128);
namespace\__storeF64($l19 + 17768, (namespace\__loadF64($l19 + 21568)));
F339::run(($l19 + 18032) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l19 + 18032) & 0xFFFFFFFF, ($l19 + 14232) & 0xFFFFFFFF, 3672);
$l6 = (\ceil((($l6 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
F490::run(($l19 + 1280) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF, $l3, $l21, $l6, (\ceil((($l5 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75));
$t94 = namespace\__loadI32($l19 + 17936);
$t95 = namespace\__loadI64($l19 + 17944);
$t96 = namespace\__loadI64($l19 + 17952);
namespace\f473($t94, $t95, $t96);
namespace\__copy($__bloodpdfEngineM, ($l19 + 17904) & 0xFFFFFFFF, ($l19 + 1280) & 0xFFFFFFFF, 104);
F318::run(($l19 + 40) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF, $l3, $l21, ($l19 + 17904) & 0xFFFFFFFF);
$l23 = (namespace\__loadI64($l19 + 40));
$l5 = (F491::run(($l19 + 17904) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF));
if (((((int)(($l5 > ($l6 + (0.01171875))))) === 0))) { goto B228; }
if (((((int)((($l12 * $l5) > (((\ceil((($l27 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75)) + (0.01171875))))) === 0))) { goto B228; }
F343::run(($l19 + 21376) & 0xFFFFFFFF, 1051573, 0, 62, 0);
B228:
if ((($l12 == (1.0)))) { goto B420; }
$l58 = (F147::run(($l19 + 17904) & 0xFFFFFFFF, ($l19 + 21112) & 0xFFFFFFFF));
$l57 = (namespace\__loadI64($l19 + 21120));
if ((!(($l58 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B419; }
$l20 = (namespace\__loadI32($l19 + 21112));
if ((((namespace\__loadI64($l19 + 21128)) !== 0))) { goto B431; }
namespace\__store24($l19 + 1280, 0, $l57, $l20);
namespace\f148(($l19 + 1280) & 0xFFFFFFFF, $l57, $l57, 3216604467);
namespace\__storeI32($l19 + 21116, 0);
namespace\__storeI64($l19 + 21128, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 21120, (namespace\__loadI64($l19 + 1288)));
$l20 = (namespace\__loadI32($l19 + 1280));
namespace\__storeI32($l19 + 21112, $l20);
B431:
namespace\__storeF64((((($l20 + (namespace\__mul32((($l58 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 552) & 0xFFFFFFFF), $l12);
B420:
if (((($l23 & 255) !== 1))) { goto B451; }
$l23 = (($l23 >> 32) & 4294967295);
goto B417;
B451:
F482::run(($l19 + 24) & 0xFFFFFFFF, ($l19 + 19504) & 0xFFFFFFFF, $l21);
$l23 = (namespace\__loadI64($l19 + 24));
if (((($l23 & 255) === 1))) { goto B418; }
goto B416;
B419:
namespace\f48(1608302233, 412);
namespace\__trap();
B418:
$l23 = (($l23 >> 32) & 4294967295);
$t114 = namespace\__loadI64($l19 + 19656);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t114 ^ \PHP_INT_MIN)))) { goto B405; }
if (((namespace\__loadI328U((((((namespace\__loadI32($l19 + 19648)) + (namespace\__mul32((($l23 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))))) { goto B416; }
B417:
$l20 = 0;
$t119 = namespace\__loadI64($l19 + 19456);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t119 ^ \PHP_INT_MIN)))) { goto B477; }
$l20 = (namespace\__loadI32((((namespace\__loadI32($l19 + 19448)) + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B477:
$t123 = namespace\__loadI64($l19 + 18296);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t123 ^ \PHP_INT_MIN)))) { goto B415; }
if (((((F493::run(((namespace\__loadI32($l19 + 18288)) + ((($l20 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 1) === 0))) { goto B416; }
$l21 = ($l19 + 21112) & 0xFFFFFFFF;
$l23 = (F147::run(($l19 + 17904) & 0xFFFFFFFF, $l21));
$l58 = (namespace\__loadI64($l19 + 21120));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN)))) { goto B414; }
$l18 = (namespace\__loadI32($l19 + 21112));
if ((((namespace\__loadI64($l19 + 21128)) !== 0))) { goto B501; }
namespace\__store24($l19 + 1280, 0, $l58, $l18);
namespace\f148(($l19 + 1280) & 0xFFFFFFFF, $l58, $l58, 3216604467);
namespace\__storeI32($l19 + 21116, 0);
namespace\__storeI64($l19 + 21128, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 21120, (namespace\__loadI64($l19 + 1288)));
$l18 = (namespace\__loadI32($l19 + 1280));
namespace\__storeI32($l19 + 21112, $l18);
B501:
$l11 = ($l23 & 0xFFFFFFFF);
namespace\__storeI32((((($l18 + ((($l11 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 676) & 0xFFFFFFFF), $l20);
$l12 = (namespace\__loadF64($l19 + 21080));
$l5 = (namespace\__loadF64($l19 + 21072));
namespace\__fill($__bloodpdfEngineM, ($l19 + 5424) & 0xFFFFFFFF, 0, 96);
F494::run(($l19 + 14184) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF, $l3, $l20, $l5, $l12, ($l19 + 5424) & 0xFFFFFFFF);
$l3 = (namespace\__loadI32($l19 + 14188));
$l20 = (namespace\__loadI32($l19 + 14184));
namespace\__storeI64($l19 + 14184, 0);
$l58 = (namespace\__loadI64($l19 + 14192));
namespace\__storeI64($l19 + 14192, 0);
$l57 = (namespace\__loadI64($l19 + 14200));
namespace\__storeI64($l19 + 14200, 0);
$l18 = (namespace\__loadI32($l19 + 14220));
$l60 = (namespace\__loadI64($l19 + 14212));
namespace\__storeI64($l19 + 14216, 0);
$l10 = (namespace\__loadI32($l19 + 14208));
namespace\__storeI64($l19 + 14208, 0);
namespace\__storeI64($l19 + 14168, $l60);
namespace\__storeI32($l19 + 14176, $l18);
$l60 = (namespace\__loadI64($l19 + 14224));
namespace\__storeI64($l19 + 14224, 0);
if ((($l58 === 0))) { goto B551; }
F481::run(($l19 + 13472) & 0xFFFFFFFF);
$t148 = namespace\__loadI32($l19 + 13664);
$t149 = namespace\__loadI64($l19 + 13672);
$t150 = namespace\__loadI64($l19 + 13680);
F495::run($t148, $t149, $t150);
namespace\__storeI64($l19 + 13680, $l57);
namespace\__storeI64($l19 + 13672, $l58);
namespace\__storeI32($l19 + 13668, $l3);
namespace\__storeI32($l19 + 13664, $l20);
if ((((namespace\__loadI64($l19 + 13704)) === 0))) { goto B563; }
namespace\f85((namespace\__loadI6432U($l19 + 13688)));
B563:
namespace\__storeI32($l19 + 13688, $l10);
namespace\__storeI64($l19 + 13692, (namespace\__loadI64($l19 + 14168)));
namespace\__storeI32($l19 + 13700, (namespace\__loadI32($l19 + 14176)));
namespace\__storeI64($l19 + 13704, $l60);
$l58 = (namespace\__loadI64($l19 + 21120));
$t157 = namespace\f74($l21, 696, 3216604467);
namespace\__copy($__bloodpdfEngineM, $t157, ($l19 + 13472) & 0xFFFFFFFF, 696);
$t158 = namespace\__loadI64($l19 + 21120);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t158 ^ \PHP_INT_MIN)))) { goto B413; }
namespace\__storeI6432((((((namespace\__loadI32($l19 + 21112)) + ((($l11 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 680) & 0xFFFFFFFF), $l58);
goto B408;
B551:
if ((($l60 === 0))) { goto B587; }
namespace\f85($l10);
B587:
F495::run($l20, 0, $l57);
goto B408;
B416:
$t162 = namespace\__loadI64($l19 + 18296);
$l20 = (namespace\__loadI32($l19 + 17988));
if ((!(($l20 ^ \PHP_INT_MIN) < ($t162 ^ \PHP_INT_MIN)))) { goto B412; }
if (((((F493::run(((namespace\__loadI32($l19 + 18288)) + ((($l20 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 1) === 0))) { goto B602; }
$l11 = ($l19 + 21112) & 0xFFFFFFFF;
$l23 = (F147::run(($l19 + 17904) & 0xFFFFFFFF, $l11));
$l58 = (namespace\__loadI64($l19 + 21120));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN)))) { goto B411; }
$l10 = (namespace\__loadI32($l19 + 21112));
if ((((namespace\__loadI64($l19 + 21128)) !== 0))) { goto B616; }
namespace\__store24($l19 + 1280, 0, $l58, $l10);
namespace\f148(($l19 + 1280) & 0xFFFFFFFF, $l58, $l58, 3216604467);
namespace\__storeI32($l19 + 21116, 0);
namespace\__storeI64($l19 + 21128, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 21120, (namespace\__loadI64($l19 + 1288)));
$l10 = (namespace\__loadI32($l19 + 1280));
namespace\__storeI32($l19 + 21112, $l10);
B616:
$l18 = ($l23 & 0xFFFFFFFF);
namespace\__storeI32((((($l10 + ((($l18 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 676) & 0xFFFFFFFF), $l20);
$l12 = (namespace\__loadF64($l19 + 21080));
$l5 = (namespace\__loadF64($l19 + 21072));
namespace\__fill($__bloodpdfEngineM, ($l19 + 5328) & 0xFFFFFFFF, 0, 96);
F494::run(($l19 + 13424) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF, $l3, $l20, $l5, $l12, ($l19 + 5328) & 0xFFFFFFFF);
$l29 = (namespace\__loadI32($l19 + 13428));
$l10 = (namespace\__loadI32($l19 + 13424));
namespace\__storeI64($l19 + 13424, 0);
$l58 = (namespace\__loadI64($l19 + 13432));
namespace\__storeI64($l19 + 13432, 0);
$l57 = (namespace\__loadI64($l19 + 13440));
namespace\__storeI64($l19 + 13440, 0);
$l3 = (namespace\__loadI32($l19 + 13460));
$l60 = (namespace\__loadI64($l19 + 13452));
namespace\__storeI64($l19 + 13456, 0);
$l21 = (namespace\__loadI32($l19 + 13448));
namespace\__storeI64($l19 + 13448, 0);
namespace\__storeI64($l19 + 13408, $l60);
namespace\__storeI32($l19 + 13416, $l3);
$l60 = (namespace\__loadI64($l19 + 13464));
namespace\__storeI64($l19 + 13464, 0);
if ((($l58 === 0))) { goto B601; }
F481::run(($l19 + 12712) & 0xFFFFFFFF);
$t188 = namespace\__loadI32($l19 + 12904);
$t189 = namespace\__loadI64($l19 + 12912);
$t190 = namespace\__loadI64($l19 + 12920);
F495::run($t188, $t189, $t190);
namespace\__storeI64($l19 + 12920, $l57);
namespace\__storeI64($l19 + 12912, $l58);
namespace\__storeI32($l19 + 12908, $l29);
namespace\__storeI32($l19 + 12904, $l10);
if ((((namespace\__loadI64($l19 + 12944)) === 0))) { goto B677; }
namespace\f85((namespace\__loadI6432U($l19 + 12928)));
B677:
namespace\__storeI32($l19 + 12928, $l21);
namespace\__storeI64($l19 + 12932, (namespace\__loadI64($l19 + 13408)));
namespace\__storeI32($l19 + 12940, (namespace\__loadI32($l19 + 13416)));
namespace\__storeI64($l19 + 12944, $l60);
$l58 = (namespace\__loadI64($l19 + 21120));
$t197 = namespace\f74($l11, 696, 3216604467);
namespace\__copy($__bloodpdfEngineM, $t197, ($l19 + 12712) & 0xFFFFFFFF, 696);
$t198 = namespace\__loadI64($l19 + 21120);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t198 ^ \PHP_INT_MIN)))) { goto B410; }
namespace\__storeI6432((((((namespace\__loadI32($l19 + 21112)) + ((($l18 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 680) & 0xFFFFFFFF), $l58);
goto B600;
B602:
$l20 = ($l19 + 21088) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21104)) === 0))) { goto B702; }
namespace\f85((namespace\__loadI6432U($l19 + 21088)));
B702:
namespace\__zero24($l20);
$l20 = ($l19 + 18344) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19 + 18344)) !== 1))) { goto B713; }
F496::run($l20);
B713:
namespace\__fill($__bloodpdfEngineM, $l20, 0, 176);
$t206 = namespace\__loadI32($l19 + 21208);
$t207 = namespace\__loadI64($l19 + 21216);
$t208 = namespace\__loadI64($l19 + 21224);
F320::run($t206, $t207, $t208);
namespace\__zero24($l19 + 21208);
$t209 = namespace\__loadI32($l19 + 21232);
$t210 = namespace\__loadI64($l19 + 21240);
$t211 = namespace\__loadI64($l19 + 21248);
F320::run($t209, $t210, $t211);
namespace\__zero24($l19 + 21232);
$l20 = ($l19 + 21256) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21272)) === 0))) { goto B735; }
namespace\f85((namespace\__loadI6432U($l19 + 21256)));
B735:
namespace\__zero24($l20);
$l20 = ($l19 + 21280) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21296)) === 0))) { goto B746; }
namespace\f85((namespace\__loadI6432U($l19 + 21280)));
B746:
namespace\__zero24($l20);
$t218 = namespace\__loadI32($l19 + 21304);
$t219 = namespace\__loadI64($l19 + 21312);
$t220 = namespace\__loadI64($l19 + 21320);
F321::run($t218, $t219, $t220);
namespace\__zero24($l19 + 21304);
$t221 = namespace\__loadI32($l19 + 21328);
$t222 = namespace\__loadI64($l19 + 21336);
$t223 = namespace\__loadI64($l19 + 21344);
F322::run($t221, $t222, $t223);
namespace\__zero24($l19 + 21328);
$l20 = ($l19 + 21352) & 0xFFFFFFFF;
if (((((int)(((namespace\__loadI64($l19 + 21368)) === 0))) === 0))) { goto B407; }
goto B406;
B601:
if ((($l60 === 0))) { goto B776; }
namespace\f85($l21);
B776:
F495::run($l10, 0, $l57);
B600:
F497::run(($l19 + 9584) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF, $l20);
namespace\__storeI32($l19 + 12608, 0);
if ((((namespace\__loadI328U($l19 + 10184)) !== 1))) { goto B785; }
F136::run(($l19 + 10184) & 0xFFFFFFFF);
B785:
namespace\__storeI328($l19 + 10184, 0);
if ((((namespace\__loadI328U($l19 + 9760)) !== 1))) { goto B792; }
F137::run(($l19 + 9760) & 0xFFFFFFFF);
B792:
namespace\__storeI328($l19 + 9760, 0);
if ((((namespace\__loadI328U($l19 + 10600)) !== 1))) { goto B799; }
F498::run(($l19 + 10600) & 0xFFFFFFFF);
B799:
namespace\__storeI328($l19 + 10600, 0);
if ((((namespace\__loadI64($l19 + 12104)) < 1))) { goto B806; }
namespace\f64(($l19 + 12088) & 0xFFFFFFFF);
B806:
namespace\__storeI64($l19 + 12092, 0);
namespace\__storeI32($l19 + 12088, 1097352);
namespace\__storeI64($l19 + 12100, 0);
namespace\__storeI32($l19 + 12108, 0);
$t235 = namespace\__loadI32($l19 + 12112);
$t236 = namespace\__loadI64($l19 + 12120);
$t237 = namespace\__loadI64($l19 + 12128);
F138::run($t235, $t236, $t237);
namespace\__zero24($l19 + 12112);
namespace\__storeI32($l19 + 17988, (F139::run(($l19 + 18032) & 0xFFFFFFFF, ($l19 + 9584) & 0xFFFFFFFF)));
$l58 = (namespace\__loadI64($l19 + 21120));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN)))) { goto B409; }
$l20 = (namespace\__loadI32($l19 + 21112));
if ((((namespace\__loadI64($l19 + 21128)) !== 0))) { goto B831; }
namespace\__store24($l19 + 1280, 0, $l58, $l20);
namespace\f148(($l19 + 1280) & 0xFFFFFFFF, $l58, $l58, 3216604467);
namespace\__storeI32($l19 + 21116, 0);
namespace\__storeI64($l19 + 21128, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 21120, (namespace\__loadI64($l19 + 1288)));
$l20 = (namespace\__loadI32($l19 + 1280));
namespace\__storeI32($l19 + 21112, $l20);
B831:
$l18 = (($l18 * 696) & 0xFFFFFFFF);
$l20 = ($l20 + $l18) & 0xFFFFFFFF;
$l10 = ($l20 + 192) & 0xFFFFFFFF;
$t247 = namespace\__loadI32($l10);
$l3 = ($l20 + 200) & 0xFFFFFFFF;
$t248 = namespace\__loadI64($l3);
$l20 = ($l20 + 208) & 0xFFFFFFFF;
$t249 = namespace\__loadI64($l20);
F495::run($t247, $t248, $t249);
namespace\__storeI64($l20, 0);
namespace\__storeI64($l3, 0);
namespace\__storeI64($l10, 0);
$l18 = ((namespace\__loadI32($l19 + 21112)) + $l18) & 0xFFFFFFFF;
$l20 = ($l18 + 216) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l18 + 232) & 0xFFFFFFFF))) === 0))) { goto B864; }
namespace\f85((namespace\__loadI6432U($l20)));
B864:
namespace\__zero24($l20);
$l20 = ($l19 + 21088) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21104)) === 0))) { goto B875; }
namespace\f85((namespace\__loadI6432U($l19 + 21088)));
B875:
namespace\__zero24($l20);
$l20 = ($l19 + 18344) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19 + 18344)) !== 1))) { goto B886; }
F496::run($l20);
B886:
namespace\__fill($__bloodpdfEngineM, $l20, 0, 176);
$t259 = namespace\__loadI32($l19 + 21208);
$t260 = namespace\__loadI64($l19 + 21216);
$t261 = namespace\__loadI64($l19 + 21224);
F320::run($t259, $t260, $t261);
namespace\__zero24($l19 + 21208);
$t262 = namespace\__loadI32($l19 + 21232);
$t263 = namespace\__loadI64($l19 + 21240);
$t264 = namespace\__loadI64($l19 + 21248);
F320::run($t262, $t263, $t264);
namespace\__zero24($l19 + 21232);
$l20 = ($l19 + 21256) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21272)) === 0))) { goto B908; }
namespace\f85((namespace\__loadI6432U($l19 + 21256)));
B908:
namespace\__zero24($l20);
$l20 = ($l19 + 21280) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21296)) === 0))) { goto B919; }
namespace\f85((namespace\__loadI6432U($l19 + 21280)));
B919:
namespace\__zero24($l20);
$t271 = namespace\__loadI32($l19 + 21304);
$t272 = namespace\__loadI64($l19 + 21312);
$t273 = namespace\__loadI64($l19 + 21320);
F321::run($t271, $t272, $t273);
namespace\__zero24($l19 + 21304);
$t274 = namespace\__loadI32($l19 + 21328);
$t275 = namespace\__loadI64($l19 + 21336);
$t276 = namespace\__loadI64($l19 + 21344);
F322::run($t274, $t275, $t276);
namespace\__zero24($l19 + 21328);
$l20 = ($l19 + 21352) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21368)) === 0))) { goto B406; }
goto B407;
B415:
namespace\f48(1608302233, 458);
namespace\__trap();
B414:
namespace\f48(1608302233, 476);
namespace\__trap();
B413:
namespace\f48(1608302233, 522);
namespace\__trap();
B412:
namespace\f48(1608302233, 539);
namespace\__trap();
B411:
namespace\f48(1608302233, 553);
namespace\__trap();
B410:
namespace\f48(1608302233, 600);
namespace\__trap();
B409:
namespace\f48(1608302233, 647);
namespace\__trap();
B408:
$l20 = ($l19 + 21088) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21104)) === 0))) { goto B971; }
namespace\f85((namespace\__loadI6432U($l19 + 21088)));
B971:
namespace\__zero24($l20);
$l20 = ($l19 + 18344) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19 + 18344)) !== 1))) { goto B982; }
F496::run($l20);
B982:
namespace\__fill($__bloodpdfEngineM, $l20, 0, 176);
$t284 = namespace\__loadI32($l19 + 21208);
$t285 = namespace\__loadI64($l19 + 21216);
$t286 = namespace\__loadI64($l19 + 21224);
F320::run($t284, $t285, $t286);
namespace\__zero24($l19 + 21208);
$t287 = namespace\__loadI32($l19 + 21232);
$t288 = namespace\__loadI64($l19 + 21240);
$t289 = namespace\__loadI64($l19 + 21248);
F320::run($t287, $t288, $t289);
namespace\__zero24($l19 + 21232);
$l20 = ($l19 + 21256) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21272)) === 0))) { goto B1004; }
namespace\f85((namespace\__loadI6432U($l19 + 21256)));
B1004:
namespace\__zero24($l20);
$l20 = ($l19 + 21280) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21296)) === 0))) { goto B1015; }
namespace\f85((namespace\__loadI6432U($l19 + 21280)));
B1015:
namespace\__zero24($l20);
$t296 = namespace\__loadI32($l19 + 21304);
$t297 = namespace\__loadI64($l19 + 21312);
$t298 = namespace\__loadI64($l19 + 21320);
F321::run($t296, $t297, $t298);
namespace\__zero24($l19 + 21304);
$t299 = namespace\__loadI32($l19 + 21328);
$t300 = namespace\__loadI64($l19 + 21336);
$t301 = namespace\__loadI64($l19 + 21344);
F322::run($t299, $t300, $t301);
namespace\__zero24($l19 + 21328);
$l20 = ($l19 + 21352) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21368)) === 0))) { goto B406; }
B407:
namespace\f85((namespace\__loadI32($l19 + 21352)));
B406:
$l61 = 0;
namespace\__zero24($l20);
$t305 = namespace\__loadI32($l19 + 21400);
$t306 = namespace\__loadI64($l19 + 21408);
$t307 = namespace\__loadI64($l19 + 21416);
F323::run($t305, $t306, $t307);
namespace\__zero24($l22);
$l22 = ($l19 + 20720) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l19 + 1280) & 0xFFFFFFFF, $l22, 96);
$l3 = 0;
namespace\__fill($__bloodpdfEngineM, $l22, 0, 96);
F336::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l19 + 1280) & 0xFFFFFFFF, 96);
$t308 = namespace\__loadI328U($l19 + 21688);
$t309 = namespace\__loadI328U($l19 + 21689);
$l18 = ($l19 + 21376) & 0xFFFFFFFF;
F334::run($t308, $t309, $l18);
namespace\__storeI328($l19 + 8664, 0);
$l10 = ($l19 + 21520) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21528)) === 0))) { goto B1074; }
namespace\__copy($__bloodpdfEngineM, $l56, ($l19 + 19504) & 0xFFFFFFFF, 280);
F499::run($l56);
namespace\__storeI64($l25 + 16, (namespace\__loadI64($l19 + 19464)));
namespace\__storeI64($l25 + 8, (namespace\__loadI64($l19 + 19456)));
namespace\__storeI64($l25, (namespace\__loadI64($l19 + 19448)));
F500::run($l25);
namespace\__copy($__bloodpdfEngineM, $l54, ($l19 + 18520) & 0xFFFFFFFF, 128);
F501::run($l54);
namespace\__copy($__bloodpdfEngineM, $l53, ($l19 + 18648) & 0xFFFFFFFF, 128);
F501::run($l53);
namespace\__copy($__bloodpdfEngineM, $l52, $l2, 128);
F502::run($l52);
namespace\__storeI64($l24 + 24, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l24 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l24, (namespace\__loadI64($l1)));
$l23 = 0;
$l60 = (namespace\__loadI64($l19 + 21168));
if ((($l60 === 0))) { goto B1102; }
F282::run(($l19 + 8) & 0xFFFFFFFF, 96, $l60, 3739929251);
$l61 = (namespace\__loadI64($l19 + 21168));
$l3 = (namespace\__loadI32($l19 + 8));
$l23 = (namespace\__loadI64($l19 + 16));
B1102:
namespace\__storeI64($l19 + 5248, $l23);
namespace\__storeI64($l19 + 5240, 0);
$l20 = 0;
namespace\__storeI32($l19 + 5236, 0);
namespace\__storeI32($l19 + 5232, $l3);
$l3 = (namespace\__loadI32($l19 + 21164));
$l25 = (namespace\__loadI32($l19 + 21160));
$l58 = (namespace\__loadI64($l19 + 21176));
$l57 = $l60;
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === $l23))) { goto B1128; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B1072; }
if ((($l58 !== 0))) { goto B1135; }
namespace\__storeI64($l19 + 4968, 0);
namespace\__storeI64($l19 + 4960, $l57);
$l3 = 0;
namespace\__storeI32($l19 + 4956, 0);
namespace\__storeI32($l19 + 4952, $l25);
F503::run(($l19 + 4952) & 0xFFFFFFFF, $l57, $l57, 3739929251);
$l58 = (namespace\__loadI64($l19 + 4968));
$l25 = (namespace\__loadI32($l19 + 4952));
$l61 = (namespace\__loadI64($l19 + 4960));
$l57 = $l61;
B1135:
$l22 = ($l25 + $l20) & 0xFFFFFFFF;
namespace\__storeI64($l19 + 21992, (namespace\__loadI64($l22 + 16)));
namespace\__storeI64($l19 + 21984, (namespace\__loadI64($l22 + 8)));
namespace\__storeI64($l19 + 21976, (namespace\__loadI64($l22)));
namespace\__storeI64($l22, 0);
namespace\__storeI64($l22 + 8, 0);
namespace\__storeI64($l22 + 16, 0);
if ((!(($l23 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B1071; }
if ((($l58 !== 0))) { goto B1164; }
namespace\__storeI64($l19 + 4968, 0);
namespace\__storeI64($l19 + 4960, $l57);
$l3 = 0;
namespace\__storeI32($l19 + 4956, 0);
namespace\__storeI32($l19 + 4952, $l25);
F503::run(($l19 + 4952) & 0xFFFFFFFF, $l57, $l57, 3739929251);
$l58 = (namespace\__loadI64($l19 + 4968));
$l25 = (namespace\__loadI32($l19 + 4952));
$l61 = (namespace\__loadI64($l19 + 4960));
$l57 = $l61;
B1164:
$l22 = ($l25 + $l20) & 0xFFFFFFFF;
$l24 = ($l22 + 40) & 0xFFFFFFFF;
namespace\__storeI64($l19 + 21968, (namespace\__loadI64($l24)));
$l4 = ($l22 + 32) & 0xFFFFFFFF;
namespace\__storeI64($l19 + 21960, (namespace\__loadI64($l4)));
$l2 = ($l22 + 24) & 0xFFFFFFFF;
namespace\__storeI64($l19 + 21952, (namespace\__loadI64($l2)));
namespace\__storeI64($l2, 0);
namespace\__storeI64($l4, 0);
namespace\__storeI64($l24, 0);
if ((!(($l23 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B1070; }
namespace\__copy($__bloodpdfEngineM, ($l19 + 1280) & 0xFFFFFFFF, $l22, 96);
F504::run(($l19 + 1280) & 0xFFFFFFFF);
$t345 = F68::run(($l19 + 5232) & 0xFFFFFFFF, 96, 3739929251);
namespace\__copy($__bloodpdfEngineM, $t345, ($l19 + 1280) & 0xFFFFFFFF, 96);
if ((($l58 !== 0))) { goto B1200; }
namespace\__storeI64($l19 + 4968, 0);
namespace\__storeI64($l19 + 4960, $l57);
$l3 = 0;
namespace\__storeI32($l19 + 4956, 0);
namespace\__storeI32($l19 + 4952, $l25);
F503::run(($l19 + 4952) & 0xFFFFFFFF, $l57, $l57, 3739929251);
$l58 = (namespace\__loadI64($l19 + 4968));
$l25 = (namespace\__loadI32($l19 + 4952));
$l61 = (namespace\__loadI64($l19 + 4960));
$l57 = $l61;
B1200:
$l22 = ($l25 + $l20) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l22 + 16) & 0xFFFFFFFF))) === 0))) { goto B1217; }
namespace\f85((namespace\__loadI6432U($l22)));
B1217:
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l19 + 21992)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l19 + 21984)));
namespace\__storeI64($l22, (namespace\__loadI64($l19 + 21976)));
$l24 = ($l22 + 24) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l22 + 40) & 0xFFFFFFFF))) === 0))) { goto B1232; }
namespace\f85((namespace\__loadI6432U($l24)));
B1232:
namespace\__storeI64($l24 + 16, (namespace\__loadI64($l19 + 21968)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l19 + 21960)));
namespace\__storeI64($l24, (namespace\__loadI64($l19 + 21952)));
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l20 = ($l20 + 96) & 0xFFFFFFFF;
continue 1;
}
B1128:
namespace\__storeI64($l55, (namespace\__loadI64($l19 + 5232)));
namespace\__storeI64($l55 + 8, (namespace\__loadI64($l19 + 5240)));
namespace\__storeI64($l55 + 16, (namespace\__loadI64($l19 + 5248)));
namespace\__storeI64($l19 + 21176, $l58);
namespace\__storeI64($l19 + 21168, $l61);
namespace\__storeI32($l19 + 21164, $l3);
namespace\__storeI32($l19 + 21160, $l25);
namespace\__copy($__bloodpdfEngineM, $l51, ($l19 + 20208) & 0xFFFFFFFF, 128);
F502::run($l51);
namespace\__storeI64($l50 + 16, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l50 + 8, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l50, (namespace\__loadI64($l10)));
namespace\__storeI64($l10, 0);
namespace\__storeI64($l10 + 8, 0);
namespace\__storeI64($l10 + 16, 0);
namespace\__storeF64($l19 + 1272, $l8);
namespace\__storeF64($l19 + 1264, $l7);
namespace\__storeI328($l19 + 360, 1);
if ((((namespace\__loadI328U($l19 + 8664)) !== 1))) { goto B1274; }
F446::run(($l19 + 8664) & 0xFFFFFFFF);
B1274:
namespace\__copy($__bloodpdfEngineM, ($l19 + 8664) & 0xFFFFFFFF, ($l19 + 360) & 0xFFFFFFFF, 920);
goto B1073;
B1074:
$t370 = namespace\__loadI32($l19 + 21520);
$t371 = namespace\__loadI64($l19 + 21536);
F327::run($t370, 0, $t371);
namespace\__zero24($l10);
B1073:
$l20 = 1;
$l22 = ($l19 + 21424) & 0xFFFFFFFF;
if (($l16 & 1)) { goto B1294; }
if ((((namespace\__loadI64($l19 + 21432)) === 0))) { goto B1293; }
B1294:
$t375 = namespace\__loadI32($l19 + 21136);
$t376 = namespace\__loadI64($l19 + 21144);
$t377 = namespace\__loadI64($l19 + 21152);
F319::run($t375, $t376, $t377);
namespace\__zero24($l9);
namespace\__storeI64($l49, 0);
namespace\__storeI64($l49 + 8, 0);
namespace\__storeI64($l49 + 16, 0);
namespace\__storeI64($l48, 0);
namespace\__storeI64($l48 + 8, 0);
namespace\__storeI64($l48 + 16, 0);
$l24 = 0;
namespace\__storeI3216($l19 + 8656, 0);
F505::run($l47);
namespace\__storeI328($l19 + 5864, 1);
$l23 = (namespace\__loadI64($l19 + 21480));
$l58 = (namespace\__loadI64($l19 + 21504));
namespace\__fill($__bloodpdfEngineM, $l46, 0, 96);
namespace\__fill($__bloodpdfEngineM, $l45, 0, 128);
$l25 = ($l19 + 19504) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l44, $l25, 280);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 280);
namespace\__storeI64($l43 + 16, (namespace\__loadI64($l19 + 19464)));
namespace\__storeI64($l43 + 8, (namespace\__loadI64($l19 + 19456)));
namespace\__storeI64($l43, (namespace\__loadI64($l19 + 19448)));
namespace\__storeI64($l19 + 19448, 0);
namespace\__storeI64($l19 + 19456, 0);
namespace\__storeI64($l19 + 19464, 0);
$l25 = ($l19 + 18520) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l42, $l25, 128);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 18648) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l41, $l25, 128);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 18776) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l40, $l25, 128);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 18904) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l39, $l25, 128);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 19032) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l38, $l25, 128);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 19160) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l37, $l25, 128);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 19288) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l36, $l25, 128);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 128);
namespace\__storeI64($l35 + 16, (namespace\__loadI64($l19 + 19488)));
namespace\__storeI64($l35 + 8, (namespace\__loadI64($l19 + 19480)));
namespace\__storeI64($l35, (namespace\__loadI64($l19 + 19472)));
namespace\__storeI64($l34, (namespace\__loadI64($l1)));
namespace\__storeI64($l34 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l34 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l34 + 24, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l33 + 16, (namespace\__loadI64($l22 + 16)));
namespace\__storeI64($l33 + 8, (namespace\__loadI64($l22 + 8)));
namespace\__storeI64($l33, (namespace\__loadI64($l22)));
namespace\__storeI64($l19 + 19472, 0);
namespace\__storeI64($l19 + 19480, 0);
namespace\__storeI64($l19 + 19488, 0);
namespace\__zero24($l22);
namespace\__storeI64($l32, (namespace\__loadI64($l19 + 21448)));
namespace\__storeI64($l32 + 8, (namespace\__loadI64($l19 + 21456)));
namespace\__storeI64($l32 + 16, (namespace\__loadI64($l19 + 21464)));
namespace\__storeI64($l19 + 21448, 0);
namespace\__storeI64($l19 + 21456, 0);
namespace\__storeI64($l19 + 21464, 0);
namespace\__copy($__bloodpdfEngineM, $l31, ($l19 + 20816) & 0xFFFFFFFF, 96);
$l22 = (namespace\__loadI32($l19 + 21648));
namespace\__copy($__bloodpdfEngineM, $l30, ($l19 + 20912) & 0xFFFFFFFF, 96);
namespace\__storeI6432($l19 + 8644, $l58);
namespace\__storeI6432($l19 + 8640, $l23);
namespace\__storeI32($l19 + 8632, $l22);
namespace\__storeF64($l19 + 8616, $l8);
namespace\__storeF64($l19 + 8608, $l7);
namespace\__storeI328($l19 + 8658, $l28);
namespace\__storeF64($l19 + 8624, $l14);
namespace\__storeI32($l19 + 8652, 0);
namespace\__storeI32($l19 + 8648, (namespace\__loadI32($l19 + 21660)));
namespace\__storeI32($l19 + 8636, (namespace\__loadI32($l19 + 21652)));
goto B1292;
B1293:
$t399 = namespace\__loadI32($l19 + 19472);
$t400 = namespace\__loadI64($l19 + 19480);
$t401 = namespace\__loadI64($l19 + 19488);
F506::run($t399, $t400, $t401);
namespace\__zero24($l19 + 19472);
$t402 = namespace\__loadI32($l19 + 21424);
$t403 = namespace\__loadI64($l19 + 21432);
$t404 = namespace\__loadI64($l19 + 21440);
F324::run($t402, $t403, $t404);
namespace\__zero24($l22);
$l22 = ($l19 + 21448) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21464)) === 0))) { goto B1425; }
namespace\f85((namespace\__loadI6432U($l19 + 21448)));
B1425:
namespace\__zero24($l22);
$l24 = 1;
if ((((namespace\__loadI328U($l19 + 21692)) !== 1))) { goto B1436; }
$l22 = ($l19 + 19504) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l19 + 80) & 0xFFFFFFFF, $l22, 280);
$l20 = 0;
namespace\__fill($__bloodpdfEngineM, $l22, 0, 280);
namespace\__storeI64($l19 + 5560, (namespace\__loadI64($l19 + 19464)));
namespace\__storeI64($l19 + 5552, (namespace\__loadI64($l19 + 19456)));
namespace\__storeI64($l19 + 5544, (namespace\__loadI64($l19 + 19448)));
namespace\__storeI64($l19 + 19448, 0);
namespace\__storeI64($l19 + 19456, 0);
namespace\__storeI64($l19 + 19464, 0);
$l22 = ($l19 + 18520) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l19 + 5728) & 0xFFFFFFFF, $l22, 128);
namespace\__fill($__bloodpdfEngineM, $l22, 0, 128);
$l22 = ($l19 + 18648) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l19 + 5600) & 0xFFFFFFFF, $l22, 128);
namespace\__fill($__bloodpdfEngineM, $l22, 0, 128);
$l23 = (namespace\__loadI64($l9));
namespace\__storeI64($l9, 0);
$l58 = (namespace\__loadI64($l9 + 8));
namespace\__storeI64($l9 + 8, 0);
$l57 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l9 + 16, 0);
namespace\__storeI64($l19 + 5592, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l19 + 5584, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l19 + 5576, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l19 + 5568, (namespace\__loadI64($l1)));
namespace\__storeI64($l19 + 5520, $l23);
namespace\__storeI64($l19 + 5528, $l58);
namespace\__storeI64($l19 + 5536, $l57);
goto B1292;
B1436:
$l22 = ($l19 + 19448) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 19464)) === 0))) { goto B1482; }
namespace\f85((namespace\__loadI6432U($l19 + 19448)));
B1482:
namespace\__zero24($l22);
$t423 = namespace\__loadI32($l19 + 21136);
$t424 = namespace\__loadI64($l19 + 21144);
$t425 = namespace\__loadI64($l19 + 21152);
F319::run($t423, $t424, $t425);
namespace\__zero24($l9);
$l20 = 0;
$l24 = 0;
B1292:
namespace\__copy($__bloodpdfEngineM, ($l0 + 5104) & 0xFFFFFFFF, ($l19 + 17904) & 0xFFFFFFFF, 104);
namespace\__storeI64($l0 + 5224, (namespace\__loadI64($l19 + 21200)));
namespace\__storeI64($l0 + 5216, (namespace\__loadI64($l19 + 21192)));
namespace\__storeI64($l0 + 5208, (namespace\__loadI64($l19 + 21184)));
namespace\__storeI64($l19 + 21184, 0);
namespace\__storeI64($l19 + 21192, 0);
namespace\__storeI64($l19 + 21200, 0);
namespace\__copy($__bloodpdfEngineM, ($l0 + 4368) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF, 312);
namespace\__fill($__bloodpdfEngineM, ($l19 + 18032) & 0xFFFFFFFF, 0, 312);
$l22 = ($l19 + 20032) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l0 + 4928) & 0xFFFFFFFF, $l22, 176);
namespace\__fill($__bloodpdfEngineM, $l22, 0, 176);
namespace\__copy($__bloodpdfEngineM, ($l0 + 4680) & 0xFFFFFFFF, $l17, 248);
namespace\__fill($__bloodpdfEngineM, $l17, 0, 248);
namespace\__storeI64($l0 + 5248, (namespace\__loadI64($l19 + 21128)));
namespace\__storeI64($l0 + 5240, (namespace\__loadI64($l19 + 21120)));
namespace\__storeI64($l0 + 5232, (namespace\__loadI64($l19 + 21112)));
namespace\__storeI64($l0 + 5256, (namespace\__loadI64($l19 + 21160)));
namespace\__storeI64($l0 + 5264, (namespace\__loadI64($l19 + 21168)));
namespace\__storeI64($l0 + 5272, (namespace\__loadI64($l19 + 21176)));
namespace\__storeI64($l0 + 5296, (namespace\__loadI64($l18 + 16)));
namespace\__storeI64($l0 + 5288, (namespace\__loadI64($l18 + 8)));
namespace\__storeI64($l0 + 5280, (namespace\__loadI64($l18)));
namespace\__storeI64($l19 + 21112, 0);
namespace\__storeI64($l19 + 21120, 0);
namespace\__storeI64($l19 + 21128, 0);
namespace\__storeI64($l19 + 21160, 0);
namespace\__storeI64($l19 + 21168, 0);
namespace\__storeI64($l19 + 21176, 0);
namespace\__zero24($l18);
namespace\__storeI64($l0 + 5320, (namespace\__loadI64($l19 + 21488)));
namespace\__storeI64($l0 + 5312, (namespace\__loadI64($l19 + 21480)));
namespace\__storeI64($l0 + 5304, (namespace\__loadI64($l19 + 21472)));
namespace\__zero24($l19 + 21472);
namespace\__storeI64($l0 + 5344, (namespace\__loadI64($l19 + 21512)));
namespace\__storeI64($l0 + 5336, (namespace\__loadI64($l19 + 21504)));
namespace\__storeI64($l0 + 5328, (namespace\__loadI64($l19 + 21496)));
namespace\__zero24($l19 + 21496);
namespace\__storeI328($l0, $l20);
namespace\__copy($__bloodpdfEngineM, ($l0 + 1) & 0xFFFFFFFF, (($l19 + 5856) & 0xFFFFFFFF) | 1, 2807);
namespace\__storeI328($l0 + 3728, $l24);
namespace\__copy($__bloodpdfEngineM, ($l0 + 3729) & 0xFFFFFFFF, ($l19 + 73) & 0xFFFFFFFF, 287);
namespace\__copy($__bloodpdfEngineM, ($l0 + 4016) & 0xFFFFFFFF, ($l19 + 5728) & 0xFFFFFFFF, 128);
namespace\__copy($__bloodpdfEngineM, ($l0 + 4144) & 0xFFFFFFFF, ($l19 + 5600) & 0xFFFFFFFF, 128);
namespace\__storeI64($l0 + 4296, (namespace\__loadI64($l19 + 5592)));
namespace\__storeI64($l0 + 4288, (namespace\__loadI64($l19 + 5584)));
namespace\__storeI64($l0 + 4280, (namespace\__loadI64($l19 + 5576)));
namespace\__storeI64($l0 + 4272, (namespace\__loadI64($l19 + 5568)));
namespace\__storeI64($l0 + 4304, (namespace\__loadI64($l19 + 5544)));
namespace\__storeI64($l0 + 4312, (namespace\__loadI64($l19 + 5552)));
namespace\__storeI64($l0 + 4320, (namespace\__loadI64($l19 + 5560)));
namespace\__storeI64($l0 + 4328, (namespace\__loadI64($l19 + 5520)));
namespace\__storeI64($l0 + 4336, (namespace\__loadI64($l19 + 5528)));
namespace\__storeI64($l0 + 4344, (namespace\__loadI64($l19 + 5536)));
namespace\__storeF64($l0 + 4360, $l8);
namespace\__storeF64($l0 + 4352, $l7);
namespace\__copy($__bloodpdfEngineM, ($l0 + 2808) & 0xFFFFFFFF, ($l19 + 8664) & 0xFFFFFFFF, 920);
F339::run(($l19 + 18032) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l19 + 22000) & 0xFFFFFFFF;
return;
B1072:
namespace\__storeI64($l19 + 21176, $l58);
namespace\__storeI64($l19 + 21168, $l61);
namespace\__storeI32($l19 + 21164, $l3);
namespace\__storeI32($l19 + 21160, $l25);
namespace\f48(1869964625, 14);
namespace\__trap();
B1071:
namespace\__storeI64($l19 + 21176, $l58);
namespace\__storeI64($l19 + 21168, $l61);
namespace\__storeI32($l19 + 21164, $l3);
namespace\__storeI32($l19 + 21160, $l25);
namespace\f48(1869964625, 20);
namespace\__trap();
B1070:
namespace\__storeI64($l19 + 21176, $l58);
namespace\__storeI64($l19 + 21168, $l61);
namespace\__storeI32($l19 + 21164, $l3);
namespace\__storeI32($l19 + 21160, $l25);
namespace\f48(1869964625, 24);
namespace\__trap();
B405:
namespace\f48(1608302233, 435);
namespace\__trap();
}
}
