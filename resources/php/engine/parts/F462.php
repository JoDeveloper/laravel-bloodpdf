<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F462 {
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
$l19 = ($__bloodpdfEngineG0 - 22032) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l19;
$l20 = 0;
namespace\__fill($__bloodpdfEngineM, ($l19 + 18056) & 0xFFFFFFFF, 0, 3680);
namespace\__fill($__bloodpdfEngineM, ($l19 + 14200) & 0xFFFFFFFF, 0, 48);
namespace\__fill($__bloodpdfEngineM, ($l19 + 13440) & 0xFFFFFFFF, 0, 48);
$l12 = (F358::run($l12));
$l21 = (F314::run($l1));
F509::run(($l19 + 21736) & 0xFFFFFFFF);
$l22 = ((namespace\__loadI32($l2 + 256)) + 3103) & 0xFFFFFFFF;
$l23 = (namespace\__loadI64($l2 + 264));
$l24 = (namespace\__loadI328U($l19 + 21978));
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
namespace\__storeI328($l19 + 21978, $l24);
namespace\__copy($__bloodpdfEngineM, ($l19 + 4960) & 0xFFFFFFFF, $l1, 280);
namespace\__copy($__bloodpdfEngineM, ($l19 + 5240) & 0xFFFFFFFF, $l4, 96);
namespace\__fill($__bloodpdfEngineM, $l4, 0, 80);
namespace\__storeI64($l4 + 88, 4194304);
namespace\__storeI64($l4 + 80, 32);
F315::run(($l19 + 1280) & 0xFFFFFFFF, ($l19 + 4960) & 0xFFFFFFFF, $l2, ($l19 + 5240) & 0xFFFFFFFF, $l7, $l8);
namespace\__copy($__bloodpdfEngineM, ($l19 + 18056) & 0xFFFFFFFF, ($l19 + 1280) & 0xFFFFFFFF, 3680);
namespace\__storeI64($l19 + 21080, 0);
namespace\__storeI64($l19 + 21088, 0);
$l26 = (namespace\__loadF64($l9 + 16));
namespace\__storeF64($l19 + 21104, (\floor((namespace\__fdiv((namespace\__fdiv($l26, $l12)), (0.75))))) * (0.75));
$l27 = (namespace\__loadF64($l9 + 8));
namespace\__storeF64($l19 + 21096, (\floor((namespace\__fdiv((namespace\__fdiv($l27, $l12)), (0.75))))) * (0.75));
if (((($l25 & 1) === 0))) { goto B94; }
F345::run(($l19 + 21400) & 0xFFFFFFFF, 1053159, 0, 64, 0);
B94:
if (((($l20 & 1) === 0))) { goto B99; }
F345::run(($l19 + 21400) & 0xFFFFFFFF, 1052997, 0, 61, 0);
B99:
$l28 = $l17 & 1;
$l29 = $l11 & 1;
$l1 = ($l19 + 21080) & 0xFFFFFFFF;
$l30 = ($l19 + 8248) & 0xFFFFFFFF;
$l31 = ($l19 + 8152) & 0xFFFFFFFF;
$l32 = ($l19 + 8472) & 0xFFFFFFFF;
$l33 = ($l19 + 8424) & 0xFFFFFFFF;
$l34 = ($l19 + 8344) & 0xFFFFFFFF;
$l35 = ($l19 + 8592) & 0xFFFFFFFF;
$l36 = ($l19 + 8024) & 0xFFFFFFFF;
$l37 = ($l19 + 7896) & 0xFFFFFFFF;
$l38 = ($l19 + 7768) & 0xFFFFFFFF;
$l39 = ($l19 + 7640) & 0xFFFFFFFF;
$l40 = ($l19 + 7512) & 0xFFFFFFFF;
$l41 = ($l19 + 7256) & 0xFFFFFFFF;
$l42 = ($l19 + 7128) & 0xFFFFFFFF;
$l43 = ($l19 + 8400) & 0xFFFFFFFF;
$l44 = ($l19 + 6848) & 0xFFFFFFFF;
$l45 = ($l19 + 7384) & 0xFFFFFFFF;
$l46 = ($l19 + 8496) & 0xFFFFFFFF;
$l47 = ($l19 + 5880) & 0xFFFFFFFF;
$l48 = ($l19 + 8448) & 0xFFFFFFFF;
$l49 = ($l19 + 8376) & 0xFFFFFFFF;
$l50 = ($l19 + 1240) & 0xFFFFFFFF;
$l51 = ($l19 + 1032) & 0xFFFFFFFF;
$l24 = ($l19 + 1160) & 0xFFFFFFFF;
$l52 = ($l19 + 904) & 0xFFFFFFFF;
$l53 = ($l19 + 776) & 0xFFFFFFFF;
$l54 = ($l19 + 648) & 0xFFFFFFFF;
$l25 = ($l19 + 1192) & 0xFFFFFFFF;
$l55 = ($l19 + 1216) & 0xFFFFFFFF;
$l56 = ($l19 + 368) & 0xFFFFFFFF;
$l57 = (namespace\__loadI64($l19 + 18320));
$l58 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l58 === $l57))) { goto B139; }
$l20 = ((namespace\__loadI32($l19 + 18312)) + (namespace\__mul32((($l58 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
$l23 = (namespace\__loadI64((($l20 + 1296) & 0xFFFFFFFF)));
$t17 = namespace\__loadI64((($l20 + 1288) & 0xFFFFFFFF));
if (((((($l23 < -6917529027641081856)) ? (((($l23 >> 56) & 255)) & 31) : $t17) === 0))) { goto B144; }
namespace\__store24($l19 + 18032, 0, 26, 1092467);
namespace\f192(($l20 + 1280) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF);
$t19 = namespace\__loadI32($l19 + 18032);
$t20 = namespace\__loadI32($l19 + 18036);
$t21 = namespace\__loadI64($l19 + 18040);
$t22 = namespace\__loadI64($l19 + 18048);
F554::run(($l19 + 18056) & 0xFFFFFFFF, $t19, $t20, $t21, $t22);
B144:
$l58 = (\is_int($v64 = $l58 + 1) ? $v64 : namespace\__add64($l58, 1));
if (((((namespace\__loadI328U($l20 + 3036)) & 6) === 2))) { continue 1; }
$l23 = (namespace\__loadI64($l20 + 1336));
$l22 = 24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === 0))) { continue 2; }
if (((((namespace\f343(((namespace\__loadI32($l20 + 1328)) + $l22) & 0xFFFFFFFF, 1218944)) & 1) === 0))) { goto B174; }
F554::run(($l19 + 18056) & 0xFFFFFFFF, 1056990, 0, 47, 0);
B174:
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
$l22 = ($l22 + 80) & 0xFFFFFFFF;
continue 1;
}
break;
}
B139:
$l17 = ($l19 + 19808) & 0xFFFFFFFF;
F510::run($l17);
namespace\__copy($__bloodpdfEngineM, $l17, ($l19 + 21736) & 0xFFFFFFFF, 248);
namespace\__storeI328($l19 + 21723, (namespace\__loadI328U($l9)));
$t31 = namespace\__loadI32($l19 + 21160);
$t32 = namespace\__loadI64($l19 + 21168);
$t33 = namespace\__loadI64($l19 + 21176);
F321::run($t31, $t32, $t33);
namespace\__storeI328($l19 + 21730, $l29);
namespace\__storeI64($l19 + 21176, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l19 + 21168, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l19 + 21160, (namespace\__loadI64($l10)));
$t37 = namespace\__loadI32($l19 + 21424);
$t38 = namespace\__loadI64($l19 + 21432);
$t39 = namespace\__loadI64($l19 + 21440);
F325::run($t37, $t38, $t39);
namespace\__storeI328($l19 + 21727, $l28);
namespace\__storeI328($l19 + 21724, ($l13 & ($l11 ^ 4294967295)) & 1);
namespace\__storeF64($l19 + 21600, $l14);
namespace\__storeI64($l19 + 21440, (namespace\__loadI64($l18 + 16)));
namespace\__storeI64($l19 + 21432, (namespace\__loadI64($l18 + 8)));
namespace\__storeI64($l19 + 21424, (namespace\__loadI64($l18)));
$l2 = ($l19 + 20360) & 0xFFFFFFFF;
F318::run($l2);
namespace\__copy($__bloodpdfEngineM, $l2, $l15, 128);
F555::run(($l19 + 17928) & 0xFFFFFFFF, ($l19 + 18056) & 0xFFFFFFFF, $l3, $l21, $l5, $l6);
F320::run(($l19 + 56) & 0xFFFFFFFF, ($l19 + 18056) & 0xFFFFFFFF, $l3, $l21, ($l19 + 17928) & 0xFFFFFFFF);
$l22 = ($l19 + 21424) & 0xFFFFFFFF;
$l9 = ($l19 + 21160) & 0xFFFFFFFF;
$l23 = (namespace\__loadI64($l19 + 56));
$l6 = (F556::run(($l19 + 17928) & 0xFFFFFFFF, ($l19 + 18056) & 0xFFFFFFFF));
$l20 = (int)(($l5 > (0.0)));
if ((($l20 === 0))) { goto B230; }
if ((($l6 > ($l5 + (0.01171875))))) { goto B229; }
B230:
if ((($l20 === 0))) { goto B228; }
if (((((int)(($l27 > (0.0)))) === 0))) { goto B228; }
$l5 = (F557::run(($l19 + 17928) & 0xFFFFFFFF, ($l19 + 18056) & 0xFFFFFFFF, $l27, $l5, 0));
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
$l20 = ((($l19 + 18056) & 0xFFFFFFFF) + 1472) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l19 + 4960) & 0xFFFFFFFF, $l20, 280);
namespace\__fill($__bloodpdfEngineM, $l20, 0, 280);
namespace\__copy($__bloodpdfEngineM, ($l19 + 1280) & 0xFFFFFFFF, ($l19 + 18056) & 0xFFFFFFFF, 1472);
namespace\__fill($__bloodpdfEngineM, ($l19 + 18056) & 0xFFFFFFFF, 0, 1472);
$l20 = ($l19 + 20744) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l19 + 5240) & 0xFFFFFFFF, $l20, 96);
namespace\__fill($__bloodpdfEngineM, $l20, 0, 96);
F315::run(($l19 + 14248) & 0xFFFFFFFF, ($l19 + 4960) & 0xFFFFFFFF, ($l19 + 1280) & 0xFFFFFFFF, ($l19 + 5240) & 0xFFFFFFFF, $l7, $l8);
namespace\__storeI64($l19 + 17272, 0);
namespace\__storeI64($l19 + 17280, 0);
namespace\__storeI328($l19 + 17914, 1);
$l12 = $l12 * $l59;
$l5 = namespace\__fdiv($l26, $l12);
namespace\__storeF64($l19 + 17296, (\floor((namespace\__fdiv($l5, (0.75))))) * (0.75));
$l6 = namespace\__fdiv($l27, $l12);
namespace\__storeF64($l19 + 17288, (\floor((namespace\__fdiv($l6, (0.75))))) * (0.75));
namespace\__storeI328($l19 + 17916, (namespace\__loadI328U($l19 + 21724)));
namespace\__storeI328($l19 + 17919, (namespace\__loadI328U($l19 + 21727)));
namespace\__storeI328($l19 + 16242, (namespace\__loadI328U($l19 + 20050)));
$l23 = (namespace\__loadI64($l9));
namespace\__storeI64($l9, 0);
$l58 = (namespace\__loadI64($l9 + 8));
namespace\__storeI64($l9 + 8, 0);
$l57 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l9 + 16, 0);
namespace\__storeI64($l19 + 1296, $l57);
namespace\__storeI64($l19 + 1288, $l58);
namespace\__storeI64($l19 + 1280, $l23);
$t60 = namespace\__loadI32($l19 + 17352);
$t61 = namespace\__loadI64($l19 + 17360);
$t62 = namespace\__loadI64($l19 + 17368);
F321::run($t60, $t61, $t62);
namespace\__storeI64($l19 + 17368, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 17360, (namespace\__loadI64($l19 + 1288)));
namespace\__storeI64($l19 + 17352, (namespace\__loadI64($l19 + 1280)));
namespace\__storeI328($l19 + 17922, $l29);
$l23 = (namespace\__loadI64($l22));
namespace\__storeI64($l22, 0);
$l58 = (namespace\__loadI64($l22 + 8));
namespace\__storeI64($l22 + 8, 0);
$l57 = (namespace\__loadI64($l22 + 16));
namespace\__storeI64($l22 + 16, 0);
namespace\__storeI64($l19 + 1296, $l57);
namespace\__storeI64($l19 + 1288, $l58);
namespace\__storeI64($l19 + 1280, $l23);
$t69 = namespace\__loadI32($l19 + 17616);
$t70 = namespace\__loadI64($l19 + 17624);
$t71 = namespace\__loadI64($l19 + 17632);
F325::run($t69, $t70, $t71);
namespace\__storeI64($l19 + 17632, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 17624, (namespace\__loadI64($l19 + 1288)));
namespace\__storeI64($l19 + 17616, (namespace\__loadI64($l19 + 1280)));
$l23 = (namespace\__loadI64($l19 + 21184));
namespace\__storeI64($l19 + 21184, 0);
$l58 = (namespace\__loadI64($l19 + 21192));
namespace\__storeI64($l19 + 21192, 0);
$l57 = (namespace\__loadI64($l19 + 21200));
namespace\__storeI64($l19 + 21200, 0);
namespace\__storeI64($l19 + 1296, $l57);
namespace\__storeI64($l19 + 1288, $l58);
namespace\__storeI64($l19 + 1280, $l23);
$t78 = namespace\__loadI32($l19 + 17376);
$t79 = namespace\__loadI64($l19 + 17384);
$t80 = namespace\__loadI64($l19 + 17392);
F316::run($t78, $t79, $t80);
namespace\__storeI64($l19 + 17392, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 17384, (namespace\__loadI64($l19 + 1288)));
namespace\__storeI64($l19 + 17376, (namespace\__loadI64($l19 + 1280)));
namespace\__storeI64($l19 + 17784, (namespace\__loadI64($l19 + 21592)));
$l20 = ((($l19 + 18056) & 0xFFFFFFFF) + 2176) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l19 + 1280) & 0xFFFFFFFF, $l20, 128);
namespace\__fill($__bloodpdfEngineM, $l20, 0, 128);
$l20 = ((($l19 + 14248) & 0xFFFFFFFF) + 2176) & 0xFFFFFFFF;
F318::run($l20);
namespace\__copy($__bloodpdfEngineM, $l20, ($l19 + 1280) & 0xFFFFFFFF, 128);
$l23 = (namespace\__loadI64($l19 + 21400));
namespace\__storeI64($l19 + 21400, 0);
$l58 = (namespace\__loadI64($l19 + 21408));
namespace\__storeI64($l19 + 21408, 0);
$l57 = (namespace\__loadI64($l19 + 21416));
namespace\__storeI64($l19 + 21416, 0);
namespace\__storeI64($l19 + 1296, $l57);
namespace\__storeI64($l19 + 1288, $l58);
namespace\__storeI64($l19 + 1280, $l23);
$t88 = namespace\__loadI32($l19 + 17592);
$t89 = namespace\__loadI64($l19 + 17600);
$t90 = namespace\__loadI64($l19 + 17608);
namespace\f346($t88, $t89, $t90);
namespace\__storeI64($l19 + 17608, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 17600, (namespace\__loadI64($l19 + 1288)));
namespace\__storeI64($l19 + 17592, (namespace\__loadI64($l19 + 1280)));
namespace\__copy($__bloodpdfEngineM, ($l19 + 1280) & 0xFFFFFFFF, $l2, 128);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 128);
$l20 = ($l19 + 16552) & 0xFFFFFFFF;
F318::run($l20);
namespace\__copy($__bloodpdfEngineM, $l20, ($l19 + 1280) & 0xFFFFFFFF, 128);
namespace\__storeF64($l19 + 17792, (namespace\__loadF64($l19 + 21600)));
F341::run(($l19 + 18056) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l19 + 18056) & 0xFFFFFFFF, ($l19 + 14248) & 0xFFFFFFFF, 3680);
$l6 = (\ceil((($l6 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
F555::run(($l19 + 1280) & 0xFFFFFFFF, ($l19 + 18056) & 0xFFFFFFFF, $l3, $l21, $l6, (\ceil((($l5 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75));
$t95 = namespace\__loadI32($l19 + 17960);
$t96 = namespace\__loadI64($l19 + 17968);
$t97 = namespace\__loadI64($l19 + 17976);
namespace\f538($t95, $t96, $t97);
namespace\__copy($__bloodpdfEngineM, ($l19 + 17928) & 0xFFFFFFFF, ($l19 + 1280) & 0xFFFFFFFF, 104);
F320::run(($l19 + 40) & 0xFFFFFFFF, ($l19 + 18056) & 0xFFFFFFFF, $l3, $l21, ($l19 + 17928) & 0xFFFFFFFF);
$l23 = (namespace\__loadI64($l19 + 40));
$l5 = (F556::run(($l19 + 17928) & 0xFFFFFFFF, ($l19 + 18056) & 0xFFFFFFFF));
if (((((int)(($l5 > ($l6 + (0.01171875))))) === 0))) { goto B228; }
if (((((int)((($l12 * $l5) > (((\ceil((($l27 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75)) + (0.01171875))))) === 0))) { goto B228; }
F345::run(($l19 + 21400) & 0xFFFFFFFF, 1051772, 0, 62, 0);
B228:
if ((($l12 == (1.0)))) { goto B422; }
$l58 = (F148::run(($l19 + 17928) & 0xFFFFFFFF, ($l19 + 21136) & 0xFFFFFFFF));
$l57 = (namespace\__loadI64($l19 + 21144));
if ((!(($l58 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B421; }
$l20 = (namespace\__loadI32($l19 + 21136));
if ((((namespace\__loadI64($l19 + 21152)) !== 0))) { goto B433; }
namespace\__store24($l19 + 1280, 0, $l57, $l20);
namespace\f149(($l19 + 1280) & 0xFFFFFFFF, $l57, $l57, 3216604467);
namespace\__storeI32($l19 + 21140, 0);
namespace\__storeI64($l19 + 21152, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 21144, (namespace\__loadI64($l19 + 1288)));
$l20 = (namespace\__loadI32($l19 + 1280));
namespace\__storeI32($l19 + 21136, $l20);
B433:
namespace\__storeF64((((($l20 + (namespace\__mul32((($l58 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 552) & 0xFFFFFFFF), $l12);
B422:
if (((($l23 & 255) !== 1))) { goto B453; }
$l23 = (($l23 >> 32) & 4294967295);
goto B419;
B453:
F547::run(($l19 + 24) & 0xFFFFFFFF, ($l19 + 19528) & 0xFFFFFFFF, $l21);
$l23 = (namespace\__loadI64($l19 + 24));
if (((($l23 & 255) === 1))) { goto B420; }
goto B418;
B421:
namespace\f48(1608302233, 417);
namespace\__trap();
B420:
$l23 = (($l23 >> 32) & 4294967295);
$t115 = namespace\__loadI64($l19 + 19680);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t115 ^ \PHP_INT_MIN)))) { goto B407; }
if (((namespace\__loadI328U((((((namespace\__loadI32($l19 + 19672)) + (namespace\__mul32((($l23 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))))) { goto B418; }
B419:
$l20 = 0;
$t120 = namespace\__loadI64($l19 + 19480);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t120 ^ \PHP_INT_MIN)))) { goto B479; }
$l20 = (namespace\__loadI32((((namespace\__loadI32($l19 + 19472)) + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B479:
$t124 = namespace\__loadI64($l19 + 18320);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t124 ^ \PHP_INT_MIN)))) { goto B417; }
if (((((F558::run(((namespace\__loadI32($l19 + 18312)) + ((($l20 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 1) === 0))) { goto B418; }
$l21 = ($l19 + 21136) & 0xFFFFFFFF;
$l23 = (F148::run(($l19 + 17928) & 0xFFFFFFFF, $l21));
$l58 = (namespace\__loadI64($l19 + 21144));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN)))) { goto B416; }
$l18 = (namespace\__loadI32($l19 + 21136));
if ((((namespace\__loadI64($l19 + 21152)) !== 0))) { goto B503; }
namespace\__store24($l19 + 1280, 0, $l58, $l18);
namespace\f149(($l19 + 1280) & 0xFFFFFFFF, $l58, $l58, 3216604467);
namespace\__storeI32($l19 + 21140, 0);
namespace\__storeI64($l19 + 21152, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 21144, (namespace\__loadI64($l19 + 1288)));
$l18 = (namespace\__loadI32($l19 + 1280));
namespace\__storeI32($l19 + 21136, $l18);
B503:
$l11 = ($l23 & 0xFFFFFFFF);
namespace\__storeI32((((($l18 + ((($l11 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 676) & 0xFFFFFFFF), $l20);
$l12 = (namespace\__loadF64($l19 + 21104));
$l5 = (namespace\__loadF64($l19 + 21096));
namespace\__fill($__bloodpdfEngineM, ($l19 + 5432) & 0xFFFFFFFF, 0, 96);
F559::run(($l19 + 14200) & 0xFFFFFFFF, ($l19 + 18056) & 0xFFFFFFFF, $l3, $l20, $l5, $l12, ($l19 + 5432) & 0xFFFFFFFF);
$l3 = (namespace\__loadI32($l19 + 14204));
$l20 = (namespace\__loadI32($l19 + 14200));
namespace\__storeI64($l19 + 14200, 0);
$l58 = (namespace\__loadI64($l19 + 14208));
namespace\__storeI64($l19 + 14208, 0);
$l57 = (namespace\__loadI64($l19 + 14216));
namespace\__storeI64($l19 + 14216, 0);
$l18 = (namespace\__loadI32($l19 + 14236));
$l60 = (namespace\__loadI64($l19 + 14228));
namespace\__storeI64($l19 + 14232, 0);
$l10 = (namespace\__loadI32($l19 + 14224));
namespace\__storeI64($l19 + 14224, 0);
namespace\__storeI64($l19 + 14184, $l60);
namespace\__storeI32($l19 + 14192, $l18);
$l60 = (namespace\__loadI64($l19 + 14240));
namespace\__storeI64($l19 + 14240, 0);
if ((($l58 === 0))) { goto B553; }
F546::run(($l19 + 13488) & 0xFFFFFFFF);
$t149 = namespace\__loadI32($l19 + 13680);
$t150 = namespace\__loadI64($l19 + 13688);
$t151 = namespace\__loadI64($l19 + 13696);
F560::run($t149, $t150, $t151);
namespace\__storeI64($l19 + 13696, $l57);
namespace\__storeI64($l19 + 13688, $l58);
namespace\__storeI32($l19 + 13684, $l3);
namespace\__storeI32($l19 + 13680, $l20);
if ((((namespace\__loadI64($l19 + 13720)) === 0))) { goto B565; }
namespace\f85((namespace\__loadI6432U($l19 + 13704)));
B565:
namespace\__storeI32($l19 + 13704, $l10);
namespace\__storeI64($l19 + 13708, (namespace\__loadI64($l19 + 14184)));
namespace\__storeI32($l19 + 13716, (namespace\__loadI32($l19 + 14192)));
namespace\__storeI64($l19 + 13720, $l60);
$l58 = (namespace\__loadI64($l19 + 21144));
$t158 = namespace\f74($l21, 696, 3216604467);
namespace\__copy($__bloodpdfEngineM, $t158, ($l19 + 13488) & 0xFFFFFFFF, 696);
$t159 = namespace\__loadI64($l19 + 21144);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t159 ^ \PHP_INT_MIN)))) { goto B415; }
namespace\__storeI6432((((((namespace\__loadI32($l19 + 21136)) + ((($l11 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 680) & 0xFFFFFFFF), $l58);
goto B410;
B553:
if ((($l60 === 0))) { goto B589; }
namespace\f85($l10);
B589:
F560::run($l20, 0, $l57);
goto B410;
B418:
$t163 = namespace\__loadI64($l19 + 18320);
$l20 = (namespace\__loadI32($l19 + 18012));
if ((!(($l20 ^ \PHP_INT_MIN) < ($t163 ^ \PHP_INT_MIN)))) { goto B414; }
if (((((F558::run(((namespace\__loadI32($l19 + 18312)) + ((($l20 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 1) === 0))) { goto B604; }
$l11 = ($l19 + 21136) & 0xFFFFFFFF;
$l23 = (F148::run(($l19 + 17928) & 0xFFFFFFFF, $l11));
$l58 = (namespace\__loadI64($l19 + 21144));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN)))) { goto B413; }
$l10 = (namespace\__loadI32($l19 + 21136));
if ((((namespace\__loadI64($l19 + 21152)) !== 0))) { goto B618; }
namespace\__store24($l19 + 1280, 0, $l58, $l10);
namespace\f149(($l19 + 1280) & 0xFFFFFFFF, $l58, $l58, 3216604467);
namespace\__storeI32($l19 + 21140, 0);
namespace\__storeI64($l19 + 21152, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 21144, (namespace\__loadI64($l19 + 1288)));
$l10 = (namespace\__loadI32($l19 + 1280));
namespace\__storeI32($l19 + 21136, $l10);
B618:
$l18 = ($l23 & 0xFFFFFFFF);
namespace\__storeI32((((($l10 + ((($l18 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 676) & 0xFFFFFFFF), $l20);
$l12 = (namespace\__loadF64($l19 + 21104));
$l5 = (namespace\__loadF64($l19 + 21096));
namespace\__fill($__bloodpdfEngineM, ($l19 + 5336) & 0xFFFFFFFF, 0, 96);
F559::run(($l19 + 13440) & 0xFFFFFFFF, ($l19 + 18056) & 0xFFFFFFFF, $l3, $l20, $l5, $l12, ($l19 + 5336) & 0xFFFFFFFF);
$l29 = (namespace\__loadI32($l19 + 13444));
$l10 = (namespace\__loadI32($l19 + 13440));
namespace\__storeI64($l19 + 13440, 0);
$l58 = (namespace\__loadI64($l19 + 13448));
namespace\__storeI64($l19 + 13448, 0);
$l57 = (namespace\__loadI64($l19 + 13456));
namespace\__storeI64($l19 + 13456, 0);
$l3 = (namespace\__loadI32($l19 + 13476));
$l60 = (namespace\__loadI64($l19 + 13468));
namespace\__storeI64($l19 + 13472, 0);
$l21 = (namespace\__loadI32($l19 + 13464));
namespace\__storeI64($l19 + 13464, 0);
namespace\__storeI64($l19 + 13424, $l60);
namespace\__storeI32($l19 + 13432, $l3);
$l60 = (namespace\__loadI64($l19 + 13480));
namespace\__storeI64($l19 + 13480, 0);
if ((($l58 === 0))) { goto B603; }
F546::run(($l19 + 12728) & 0xFFFFFFFF);
$t189 = namespace\__loadI32($l19 + 12920);
$t190 = namespace\__loadI64($l19 + 12928);
$t191 = namespace\__loadI64($l19 + 12936);
F560::run($t189, $t190, $t191);
namespace\__storeI64($l19 + 12936, $l57);
namespace\__storeI64($l19 + 12928, $l58);
namespace\__storeI32($l19 + 12924, $l29);
namespace\__storeI32($l19 + 12920, $l10);
if ((((namespace\__loadI64($l19 + 12960)) === 0))) { goto B679; }
namespace\f85((namespace\__loadI6432U($l19 + 12944)));
B679:
namespace\__storeI32($l19 + 12944, $l21);
namespace\__storeI64($l19 + 12948, (namespace\__loadI64($l19 + 13424)));
namespace\__storeI32($l19 + 12956, (namespace\__loadI32($l19 + 13432)));
namespace\__storeI64($l19 + 12960, $l60);
$l58 = (namespace\__loadI64($l19 + 21144));
$t198 = namespace\f74($l11, 696, 3216604467);
namespace\__copy($__bloodpdfEngineM, $t198, ($l19 + 12728) & 0xFFFFFFFF, 696);
$t199 = namespace\__loadI64($l19 + 21144);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t199 ^ \PHP_INT_MIN)))) { goto B412; }
namespace\__storeI6432((((((namespace\__loadI32($l19 + 21136)) + ((($l18 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 680) & 0xFFFFFFFF), $l58);
goto B602;
B604:
$l20 = ($l19 + 21112) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21128)) === 0))) { goto B704; }
namespace\f85((namespace\__loadI6432U($l19 + 21112)));
B704:
namespace\__zero24($l20);
$l20 = ($l19 + 18368) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19 + 18368)) !== 1))) { goto B715; }
F416::run($l20);
B715:
namespace\__fill($__bloodpdfEngineM, $l20, 0, 176);
$t207 = namespace\__loadI32($l19 + 21232);
$t208 = namespace\__loadI64($l19 + 21240);
$t209 = namespace\__loadI64($l19 + 21248);
F322::run($t207, $t208, $t209);
namespace\__zero24($l19 + 21232);
$t210 = namespace\__loadI32($l19 + 21256);
$t211 = namespace\__loadI64($l19 + 21264);
$t212 = namespace\__loadI64($l19 + 21272);
F322::run($t210, $t211, $t212);
namespace\__zero24($l19 + 21256);
$l20 = ($l19 + 21280) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21296)) === 0))) { goto B737; }
namespace\f85((namespace\__loadI6432U($l19 + 21280)));
B737:
namespace\__zero24($l20);
$l20 = ($l19 + 21304) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21320)) === 0))) { goto B748; }
namespace\f85((namespace\__loadI6432U($l19 + 21304)));
B748:
namespace\__zero24($l20);
$t219 = namespace\__loadI32($l19 + 21328);
$t220 = namespace\__loadI64($l19 + 21336);
$t221 = namespace\__loadI64($l19 + 21344);
F323::run($t219, $t220, $t221);
namespace\__zero24($l19 + 21328);
$t222 = namespace\__loadI32($l19 + 21352);
$t223 = namespace\__loadI64($l19 + 21360);
$t224 = namespace\__loadI64($l19 + 21368);
F324::run($t222, $t223, $t224);
namespace\__zero24($l19 + 21352);
$l20 = ($l19 + 21376) & 0xFFFFFFFF;
if (((((int)(((namespace\__loadI64($l19 + 21392)) === 0))) === 0))) { goto B409; }
goto B408;
B603:
if ((($l60 === 0))) { goto B778; }
namespace\f85($l21);
B778:
F560::run($l10, 0, $l57);
B602:
F561::run(($l19 + 9600) & 0xFFFFFFFF, ($l19 + 18056) & 0xFFFFFFFF, $l20);
namespace\__storeI32($l19 + 12624, 0);
if ((((namespace\__loadI328U($l19 + 10200)) !== 1))) { goto B787; }
F137::run(($l19 + 10200) & 0xFFFFFFFF);
B787:
namespace\__storeI328($l19 + 10200, 0);
if ((((namespace\__loadI328U($l19 + 9776)) !== 1))) { goto B794; }
F138::run(($l19 + 9776) & 0xFFFFFFFF);
B794:
namespace\__storeI328($l19 + 9776, 0);
if ((((namespace\__loadI328U($l19 + 10616)) !== 1))) { goto B801; }
F562::run(($l19 + 10616) & 0xFFFFFFFF);
B801:
namespace\__storeI328($l19 + 10616, 0);
if ((((namespace\__loadI64($l19 + 12120)) < 1))) { goto B808; }
namespace\f64(($l19 + 12104) & 0xFFFFFFFF);
B808:
namespace\__storeI64($l19 + 12108, 0);
namespace\__storeI32($l19 + 12104, 1097744);
namespace\__storeI64($l19 + 12116, 0);
namespace\__storeI32($l19 + 12124, 0);
$t236 = namespace\__loadI32($l19 + 12128);
$t237 = namespace\__loadI64($l19 + 12136);
$t238 = namespace\__loadI64($l19 + 12144);
F139::run($t236, $t237, $t238);
namespace\__zero24($l19 + 12128);
namespace\__storeI32($l19 + 18012, (F140::run(($l19 + 18056) & 0xFFFFFFFF, ($l19 + 9600) & 0xFFFFFFFF)));
$l58 = (namespace\__loadI64($l19 + 21144));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN)))) { goto B411; }
$l20 = (namespace\__loadI32($l19 + 21136));
if ((((namespace\__loadI64($l19 + 21152)) !== 0))) { goto B833; }
namespace\__store24($l19 + 1280, 0, $l58, $l20);
namespace\f149(($l19 + 1280) & 0xFFFFFFFF, $l58, $l58, 3216604467);
namespace\__storeI32($l19 + 21140, 0);
namespace\__storeI64($l19 + 21152, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 21144, (namespace\__loadI64($l19 + 1288)));
$l20 = (namespace\__loadI32($l19 + 1280));
namespace\__storeI32($l19 + 21136, $l20);
B833:
$l18 = (($l18 * 696) & 0xFFFFFFFF);
$l20 = ($l20 + $l18) & 0xFFFFFFFF;
$l10 = ($l20 + 192) & 0xFFFFFFFF;
$t248 = namespace\__loadI32($l10);
$l3 = ($l20 + 200) & 0xFFFFFFFF;
$t249 = namespace\__loadI64($l3);
$l20 = ($l20 + 208) & 0xFFFFFFFF;
$t250 = namespace\__loadI64($l20);
F560::run($t248, $t249, $t250);
namespace\__storeI64($l20, 0);
namespace\__storeI64($l3, 0);
namespace\__storeI64($l10, 0);
$l18 = ((namespace\__loadI32($l19 + 21136)) + $l18) & 0xFFFFFFFF;
$l20 = ($l18 + 216) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l18 + 232) & 0xFFFFFFFF))) === 0))) { goto B866; }
namespace\f85((namespace\__loadI6432U($l20)));
B866:
namespace\__zero24($l20);
$l20 = ($l19 + 21112) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21128)) === 0))) { goto B877; }
namespace\f85((namespace\__loadI6432U($l19 + 21112)));
B877:
namespace\__zero24($l20);
$l20 = ($l19 + 18368) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19 + 18368)) !== 1))) { goto B888; }
F416::run($l20);
B888:
namespace\__fill($__bloodpdfEngineM, $l20, 0, 176);
$t260 = namespace\__loadI32($l19 + 21232);
$t261 = namespace\__loadI64($l19 + 21240);
$t262 = namespace\__loadI64($l19 + 21248);
F322::run($t260, $t261, $t262);
namespace\__zero24($l19 + 21232);
$t263 = namespace\__loadI32($l19 + 21256);
$t264 = namespace\__loadI64($l19 + 21264);
$t265 = namespace\__loadI64($l19 + 21272);
F322::run($t263, $t264, $t265);
namespace\__zero24($l19 + 21256);
$l20 = ($l19 + 21280) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21296)) === 0))) { goto B910; }
namespace\f85((namespace\__loadI6432U($l19 + 21280)));
B910:
namespace\__zero24($l20);
$l20 = ($l19 + 21304) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21320)) === 0))) { goto B921; }
namespace\f85((namespace\__loadI6432U($l19 + 21304)));
B921:
namespace\__zero24($l20);
$t272 = namespace\__loadI32($l19 + 21328);
$t273 = namespace\__loadI64($l19 + 21336);
$t274 = namespace\__loadI64($l19 + 21344);
F323::run($t272, $t273, $t274);
namespace\__zero24($l19 + 21328);
$t275 = namespace\__loadI32($l19 + 21352);
$t276 = namespace\__loadI64($l19 + 21360);
$t277 = namespace\__loadI64($l19 + 21368);
F324::run($t275, $t276, $t277);
namespace\__zero24($l19 + 21352);
$l20 = ($l19 + 21376) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21392)) === 0))) { goto B408; }
goto B409;
B417:
namespace\f48(1608302233, 463);
namespace\__trap();
B416:
namespace\f48(1608302233, 481);
namespace\__trap();
B415:
namespace\f48(1608302233, 527);
namespace\__trap();
B414:
namespace\f48(1608302233, 544);
namespace\__trap();
B413:
namespace\f48(1608302233, 558);
namespace\__trap();
B412:
namespace\f48(1608302233, 605);
namespace\__trap();
B411:
namespace\f48(1608302233, 652);
namespace\__trap();
B410:
$l20 = ($l19 + 21112) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21128)) === 0))) { goto B973; }
namespace\f85((namespace\__loadI6432U($l19 + 21112)));
B973:
namespace\__zero24($l20);
$l20 = ($l19 + 18368) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19 + 18368)) !== 1))) { goto B984; }
F416::run($l20);
B984:
namespace\__fill($__bloodpdfEngineM, $l20, 0, 176);
$t285 = namespace\__loadI32($l19 + 21232);
$t286 = namespace\__loadI64($l19 + 21240);
$t287 = namespace\__loadI64($l19 + 21248);
F322::run($t285, $t286, $t287);
namespace\__zero24($l19 + 21232);
$t288 = namespace\__loadI32($l19 + 21256);
$t289 = namespace\__loadI64($l19 + 21264);
$t290 = namespace\__loadI64($l19 + 21272);
F322::run($t288, $t289, $t290);
namespace\__zero24($l19 + 21256);
$l20 = ($l19 + 21280) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21296)) === 0))) { goto B1006; }
namespace\f85((namespace\__loadI6432U($l19 + 21280)));
B1006:
namespace\__zero24($l20);
$l20 = ($l19 + 21304) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21320)) === 0))) { goto B1017; }
namespace\f85((namespace\__loadI6432U($l19 + 21304)));
B1017:
namespace\__zero24($l20);
$t297 = namespace\__loadI32($l19 + 21328);
$t298 = namespace\__loadI64($l19 + 21336);
$t299 = namespace\__loadI64($l19 + 21344);
F323::run($t297, $t298, $t299);
namespace\__zero24($l19 + 21328);
$t300 = namespace\__loadI32($l19 + 21352);
$t301 = namespace\__loadI64($l19 + 21360);
$t302 = namespace\__loadI64($l19 + 21368);
F324::run($t300, $t301, $t302);
namespace\__zero24($l19 + 21352);
$l20 = ($l19 + 21376) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21392)) === 0))) { goto B408; }
B409:
namespace\f85((namespace\__loadI32($l19 + 21376)));
B408:
$l61 = 0;
namespace\__zero24($l20);
$t306 = namespace\__loadI32($l19 + 21424);
$t307 = namespace\__loadI64($l19 + 21432);
$t308 = namespace\__loadI64($l19 + 21440);
F325::run($t306, $t307, $t308);
namespace\__zero24($l22);
$l22 = ($l19 + 20744) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l19 + 1280) & 0xFFFFFFFF, $l22, 96);
$l3 = 0;
namespace\__fill($__bloodpdfEngineM, $l22, 0, 96);
F338::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l19 + 1280) & 0xFFFFFFFF, 96);
$t309 = namespace\__loadI328U($l19 + 21720);
$t310 = namespace\__loadI328U($l19 + 21721);
$l18 = ($l19 + 21400) & 0xFFFFFFFF;
F336::run($t309, $t310, $l18);
namespace\__storeI328($l19 + 8680, 0);
$l10 = ($l19 + 21544) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21552)) === 0))) { goto B1076; }
namespace\__copy($__bloodpdfEngineM, $l56, ($l19 + 19528) & 0xFFFFFFFF, 280);
F402::run($l56);
namespace\__storeI64($l25 + 16, (namespace\__loadI64($l19 + 19488)));
namespace\__storeI64($l25 + 8, (namespace\__loadI64($l19 + 19480)));
namespace\__storeI64($l25, (namespace\__loadI64($l19 + 19472)));
F563::run($l25);
namespace\__copy($__bloodpdfEngineM, $l54, ($l19 + 18544) & 0xFFFFFFFF, 128);
F564::run($l54);
namespace\__copy($__bloodpdfEngineM, $l53, ($l19 + 18672) & 0xFFFFFFFF, 128);
F564::run($l53);
namespace\__copy($__bloodpdfEngineM, $l52, $l2, 128);
F417::run($l52);
namespace\__storeI64($l24 + 24, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l24 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l24, (namespace\__loadI64($l1)));
$l23 = 0;
$l60 = (namespace\__loadI64($l19 + 21192));
if ((($l60 === 0))) { goto B1104; }
F283::run(($l19 + 8) & 0xFFFFFFFF, 96, $l60, 3739929251);
$l61 = (namespace\__loadI64($l19 + 21192));
$l3 = (namespace\__loadI32($l19 + 8));
$l23 = (namespace\__loadI64($l19 + 16));
B1104:
namespace\__storeI64($l19 + 5256, $l23);
namespace\__storeI64($l19 + 5248, 0);
$l20 = 0;
namespace\__storeI32($l19 + 5244, 0);
namespace\__storeI32($l19 + 5240, $l3);
$l3 = (namespace\__loadI32($l19 + 21188));
$l25 = (namespace\__loadI32($l19 + 21184));
$l58 = (namespace\__loadI64($l19 + 21200));
$l57 = $l60;
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === $l23))) { goto B1130; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B1074; }
if ((($l58 !== 0))) { goto B1137; }
namespace\__storeI64($l19 + 4976, 0);
namespace\__storeI64($l19 + 4968, $l57);
$l3 = 0;
namespace\__storeI32($l19 + 4964, 0);
namespace\__storeI32($l19 + 4960, $l25);
F565::run(($l19 + 4960) & 0xFFFFFFFF, $l57, $l57, 3739929251);
$l58 = (namespace\__loadI64($l19 + 4976));
$l25 = (namespace\__loadI32($l19 + 4960));
$l61 = (namespace\__loadI64($l19 + 4968));
$l57 = $l61;
B1137:
$l22 = ($l25 + $l20) & 0xFFFFFFFF;
namespace\__storeI64($l19 + 22024, (namespace\__loadI64($l22 + 16)));
namespace\__storeI64($l19 + 22016, (namespace\__loadI64($l22 + 8)));
namespace\__storeI64($l19 + 22008, (namespace\__loadI64($l22)));
namespace\__storeI64($l22, 0);
namespace\__storeI64($l22 + 8, 0);
namespace\__storeI64($l22 + 16, 0);
if ((!(($l23 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B1073; }
if ((($l58 !== 0))) { goto B1166; }
namespace\__storeI64($l19 + 4976, 0);
namespace\__storeI64($l19 + 4968, $l57);
$l3 = 0;
namespace\__storeI32($l19 + 4964, 0);
namespace\__storeI32($l19 + 4960, $l25);
F565::run(($l19 + 4960) & 0xFFFFFFFF, $l57, $l57, 3739929251);
$l58 = (namespace\__loadI64($l19 + 4976));
$l25 = (namespace\__loadI32($l19 + 4960));
$l61 = (namespace\__loadI64($l19 + 4968));
$l57 = $l61;
B1166:
$l22 = ($l25 + $l20) & 0xFFFFFFFF;
$l24 = ($l22 + 40) & 0xFFFFFFFF;
namespace\__storeI64($l19 + 22000, (namespace\__loadI64($l24)));
$l4 = ($l22 + 32) & 0xFFFFFFFF;
namespace\__storeI64($l19 + 21992, (namespace\__loadI64($l4)));
$l2 = ($l22 + 24) & 0xFFFFFFFF;
namespace\__storeI64($l19 + 21984, (namespace\__loadI64($l2)));
namespace\__storeI64($l2, 0);
namespace\__storeI64($l4, 0);
namespace\__storeI64($l24, 0);
if ((!(($l23 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B1072; }
namespace\__copy($__bloodpdfEngineM, ($l19 + 1280) & 0xFFFFFFFF, $l22, 96);
F425::run(($l19 + 1280) & 0xFFFFFFFF);
$t346 = F68::run(($l19 + 5240) & 0xFFFFFFFF, 96, 3739929251);
namespace\__copy($__bloodpdfEngineM, $t346, ($l19 + 1280) & 0xFFFFFFFF, 96);
if ((($l58 !== 0))) { goto B1202; }
namespace\__storeI64($l19 + 4976, 0);
namespace\__storeI64($l19 + 4968, $l57);
$l3 = 0;
namespace\__storeI32($l19 + 4964, 0);
namespace\__storeI32($l19 + 4960, $l25);
F565::run(($l19 + 4960) & 0xFFFFFFFF, $l57, $l57, 3739929251);
$l58 = (namespace\__loadI64($l19 + 4976));
$l25 = (namespace\__loadI32($l19 + 4960));
$l61 = (namespace\__loadI64($l19 + 4968));
$l57 = $l61;
B1202:
$l22 = ($l25 + $l20) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l22 + 16) & 0xFFFFFFFF))) === 0))) { goto B1219; }
namespace\f85((namespace\__loadI6432U($l22)));
B1219:
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l19 + 22024)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l19 + 22016)));
namespace\__storeI64($l22, (namespace\__loadI64($l19 + 22008)));
$l24 = ($l22 + 24) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l22 + 40) & 0xFFFFFFFF))) === 0))) { goto B1234; }
namespace\f85((namespace\__loadI6432U($l24)));
B1234:
namespace\__storeI64($l24 + 16, (namespace\__loadI64($l19 + 22000)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l19 + 21992)));
namespace\__storeI64($l24, (namespace\__loadI64($l19 + 21984)));
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l20 = ($l20 + 96) & 0xFFFFFFFF;
continue 1;
}
B1130:
namespace\__storeI64($l55, (namespace\__loadI64($l19 + 5240)));
namespace\__storeI64($l55 + 8, (namespace\__loadI64($l19 + 5248)));
namespace\__storeI64($l55 + 16, (namespace\__loadI64($l19 + 5256)));
namespace\__storeI64($l19 + 21200, $l58);
namespace\__storeI64($l19 + 21192, $l61);
namespace\__storeI32($l19 + 21188, $l3);
namespace\__storeI32($l19 + 21184, $l25);
namespace\__copy($__bloodpdfEngineM, $l51, ($l19 + 20232) & 0xFFFFFFFF, 128);
F417::run($l51);
namespace\__storeI64($l50 + 16, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l50 + 8, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l50, (namespace\__loadI64($l10)));
namespace\__storeI64($l10, 0);
namespace\__storeI64($l10 + 8, 0);
namespace\__storeI64($l10 + 16, 0);
namespace\__storeF64($l19 + 1272, $l8);
namespace\__storeF64($l19 + 1264, $l7);
namespace\__storeI328($l19 + 360, 1);
if ((((namespace\__loadI328U($l19 + 8680)) !== 1))) { goto B1276; }
F504::run(($l19 + 8680) & 0xFFFFFFFF);
B1276:
namespace\__copy($__bloodpdfEngineM, ($l19 + 8680) & 0xFFFFFFFF, ($l19 + 360) & 0xFFFFFFFF, 920);
goto B1075;
B1076:
$t371 = namespace\__loadI32($l19 + 21544);
$t372 = namespace\__loadI64($l19 + 21560);
F329::run($t371, 0, $t372);
namespace\__zero24($l10);
B1075:
$l20 = 1;
$l22 = ($l19 + 21448) & 0xFFFFFFFF;
if (($l16 & 1)) { goto B1296; }
if ((((namespace\__loadI64($l19 + 21456)) === 0))) { goto B1295; }
B1296:
$t376 = namespace\__loadI32($l19 + 21160);
$t377 = namespace\__loadI64($l19 + 21168);
$t378 = namespace\__loadI64($l19 + 21176);
F321::run($t376, $t377, $t378);
namespace\__zero24($l9);
namespace\__storeI64($l49, 0);
namespace\__storeI64($l49 + 8, 0);
namespace\__storeI64($l49 + 16, 0);
namespace\__storeI64($l48, 0);
namespace\__storeI64($l48 + 8, 0);
namespace\__storeI64($l48 + 16, 0);
$l24 = 0;
namespace\__storeI3216($l19 + 8672, 0);
F566::run($l47);
namespace\__storeI328($l19 + 5872, 1);
$l23 = (namespace\__loadI64($l19 + 21504));
$l58 = (namespace\__loadI64($l19 + 21528));
namespace\__fill($__bloodpdfEngineM, $l46, 0, 96);
namespace\__fill($__bloodpdfEngineM, $l45, 0, 128);
$l25 = ($l19 + 19528) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l44, $l25, 280);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 280);
namespace\__storeI64($l43 + 16, (namespace\__loadI64($l19 + 19488)));
namespace\__storeI64($l43 + 8, (namespace\__loadI64($l19 + 19480)));
namespace\__storeI64($l43, (namespace\__loadI64($l19 + 19472)));
namespace\__storeI64($l19 + 19472, 0);
namespace\__storeI64($l19 + 19480, 0);
namespace\__storeI64($l19 + 19488, 0);
$l25 = ($l19 + 18544) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l42, $l25, 128);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 18672) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l41, $l25, 128);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 18800) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l40, $l25, 128);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 18928) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l39, $l25, 128);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 19056) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l38, $l25, 128);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 19184) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l37, $l25, 128);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 19312) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l36, $l25, 128);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 128);
namespace\__storeI64($l35 + 16, (namespace\__loadI64($l19 + 19512)));
namespace\__storeI64($l35 + 8, (namespace\__loadI64($l19 + 19504)));
namespace\__storeI64($l35, (namespace\__loadI64($l19 + 19496)));
namespace\__storeI64($l34, (namespace\__loadI64($l1)));
namespace\__storeI64($l34 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l34 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l34 + 24, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l33 + 16, (namespace\__loadI64($l22 + 16)));
namespace\__storeI64($l33 + 8, (namespace\__loadI64($l22 + 8)));
namespace\__storeI64($l33, (namespace\__loadI64($l22)));
namespace\__storeI64($l19 + 19496, 0);
namespace\__storeI64($l19 + 19504, 0);
namespace\__storeI64($l19 + 19512, 0);
namespace\__zero24($l22);
namespace\__storeI64($l32, (namespace\__loadI64($l19 + 21472)));
namespace\__storeI64($l32 + 8, (namespace\__loadI64($l19 + 21480)));
namespace\__storeI64($l32 + 16, (namespace\__loadI64($l19 + 21488)));
namespace\__storeI64($l19 + 21472, 0);
namespace\__storeI64($l19 + 21480, 0);
namespace\__storeI64($l19 + 21488, 0);
namespace\__copy($__bloodpdfEngineM, $l31, ($l19 + 20840) & 0xFFFFFFFF, 96);
$l22 = (namespace\__loadI32($l19 + 21680));
namespace\__copy($__bloodpdfEngineM, $l30, ($l19 + 20936) & 0xFFFFFFFF, 96);
namespace\__storeI6432($l19 + 8660, $l58);
namespace\__storeI6432($l19 + 8656, $l23);
namespace\__storeI32($l19 + 8648, $l22);
namespace\__storeF64($l19 + 8624, $l8);
namespace\__storeF64($l19 + 8616, $l7);
namespace\__storeI328($l19 + 8674, $l28);
namespace\__storeF64($l19 + 8632, $l14);
namespace\__storeI32($l19 + 8668, 0);
namespace\__storeI64($l19 + 8640, 0);
namespace\__storeI32($l19 + 8664, (namespace\__loadI32($l19 + 21692)));
namespace\__storeI32($l19 + 8652, (namespace\__loadI32($l19 + 21684)));
goto B1294;
B1295:
$t400 = namespace\__loadI32($l19 + 19496);
$t401 = namespace\__loadI64($l19 + 19504);
$t402 = namespace\__loadI64($l19 + 19512);
F567::run($t400, $t401, $t402);
namespace\__zero24($l19 + 19496);
$t403 = namespace\__loadI32($l19 + 21448);
$t404 = namespace\__loadI64($l19 + 21456);
$t405 = namespace\__loadI64($l19 + 21464);
F326::run($t403, $t404, $t405);
namespace\__zero24($l22);
$l22 = ($l19 + 21472) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 21488)) === 0))) { goto B1428; }
namespace\f85((namespace\__loadI6432U($l19 + 21472)));
B1428:
namespace\__zero24($l22);
$l24 = 1;
if ((((namespace\__loadI328U($l19 + 21724)) !== 1))) { goto B1439; }
$l22 = ($l19 + 19528) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l19 + 80) & 0xFFFFFFFF, $l22, 280);
$l20 = 0;
namespace\__fill($__bloodpdfEngineM, $l22, 0, 280);
namespace\__storeI64($l19 + 5568, (namespace\__loadI64($l19 + 19488)));
namespace\__storeI64($l19 + 5560, (namespace\__loadI64($l19 + 19480)));
namespace\__storeI64($l19 + 5552, (namespace\__loadI64($l19 + 19472)));
namespace\__storeI64($l19 + 19472, 0);
namespace\__storeI64($l19 + 19480, 0);
namespace\__storeI64($l19 + 19488, 0);
$l22 = ($l19 + 18544) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l19 + 5736) & 0xFFFFFFFF, $l22, 128);
namespace\__fill($__bloodpdfEngineM, $l22, 0, 128);
$l22 = ($l19 + 18672) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l19 + 5608) & 0xFFFFFFFF, $l22, 128);
namespace\__fill($__bloodpdfEngineM, $l22, 0, 128);
$l23 = (namespace\__loadI64($l9));
namespace\__storeI64($l9, 0);
$l58 = (namespace\__loadI64($l9 + 8));
namespace\__storeI64($l9 + 8, 0);
$l57 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l9 + 16, 0);
namespace\__storeI64($l19 + 5600, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l19 + 5592, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l19 + 5584, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l19 + 5576, (namespace\__loadI64($l1)));
namespace\__storeI64($l19 + 5528, $l23);
namespace\__storeI64($l19 + 5536, $l58);
namespace\__storeI64($l19 + 5544, $l57);
goto B1294;
B1439:
$l22 = ($l19 + 19472) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 19488)) === 0))) { goto B1485; }
namespace\f85((namespace\__loadI6432U($l19 + 19472)));
B1485:
namespace\__zero24($l22);
$t424 = namespace\__loadI32($l19 + 21160);
$t425 = namespace\__loadI64($l19 + 21168);
$t426 = namespace\__loadI64($l19 + 21176);
F321::run($t424, $t425, $t426);
namespace\__zero24($l9);
$l20 = 0;
$l24 = 0;
B1294:
namespace\__copy($__bloodpdfEngineM, ($l0 + 5112) & 0xFFFFFFFF, ($l19 + 17928) & 0xFFFFFFFF, 104);
namespace\__storeI64($l0 + 5232, (namespace\__loadI64($l19 + 21224)));
namespace\__storeI64($l0 + 5224, (namespace\__loadI64($l19 + 21216)));
namespace\__storeI64($l0 + 5216, (namespace\__loadI64($l19 + 21208)));
namespace\__storeI64($l19 + 21208, 0);
namespace\__storeI64($l19 + 21216, 0);
namespace\__storeI64($l19 + 21224, 0);
namespace\__copy($__bloodpdfEngineM, ($l0 + 4376) & 0xFFFFFFFF, ($l19 + 18056) & 0xFFFFFFFF, 312);
namespace\__fill($__bloodpdfEngineM, ($l19 + 18056) & 0xFFFFFFFF, 0, 312);
$l22 = ($l19 + 20056) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l0 + 4936) & 0xFFFFFFFF, $l22, 176);
namespace\__fill($__bloodpdfEngineM, $l22, 0, 176);
namespace\__copy($__bloodpdfEngineM, ($l0 + 4688) & 0xFFFFFFFF, $l17, 248);
namespace\__fill($__bloodpdfEngineM, $l17, 0, 248);
namespace\__storeI64($l0 + 5256, (namespace\__loadI64($l19 + 21152)));
namespace\__storeI64($l0 + 5248, (namespace\__loadI64($l19 + 21144)));
namespace\__storeI64($l0 + 5240, (namespace\__loadI64($l19 + 21136)));
namespace\__storeI64($l0 + 5264, (namespace\__loadI64($l19 + 21184)));
namespace\__storeI64($l0 + 5272, (namespace\__loadI64($l19 + 21192)));
namespace\__storeI64($l0 + 5280, (namespace\__loadI64($l19 + 21200)));
namespace\__storeI64($l0 + 5304, (namespace\__loadI64($l18 + 16)));
namespace\__storeI64($l0 + 5296, (namespace\__loadI64($l18 + 8)));
namespace\__storeI64($l0 + 5288, (namespace\__loadI64($l18)));
namespace\__storeI64($l19 + 21136, 0);
namespace\__storeI64($l19 + 21144, 0);
namespace\__storeI64($l19 + 21152, 0);
namespace\__storeI64($l19 + 21184, 0);
namespace\__storeI64($l19 + 21192, 0);
namespace\__storeI64($l19 + 21200, 0);
namespace\__zero24($l18);
namespace\__storeI64($l0 + 5328, (namespace\__loadI64($l19 + 21512)));
namespace\__storeI64($l0 + 5320, (namespace\__loadI64($l19 + 21504)));
namespace\__storeI64($l0 + 5312, (namespace\__loadI64($l19 + 21496)));
namespace\__zero24($l19 + 21496);
namespace\__storeI64($l0 + 5352, (namespace\__loadI64($l19 + 21536)));
namespace\__storeI64($l0 + 5344, (namespace\__loadI64($l19 + 21528)));
namespace\__storeI64($l0 + 5336, (namespace\__loadI64($l19 + 21520)));
namespace\__zero24($l19 + 21520);
namespace\__storeI328($l0, $l20);
namespace\__copy($__bloodpdfEngineM, ($l0 + 1) & 0xFFFFFFFF, (($l19 + 5864) & 0xFFFFFFFF) | 1, 2815);
namespace\__storeI328($l0 + 3736, $l24);
namespace\__copy($__bloodpdfEngineM, ($l0 + 3737) & 0xFFFFFFFF, ($l19 + 73) & 0xFFFFFFFF, 287);
namespace\__copy($__bloodpdfEngineM, ($l0 + 4024) & 0xFFFFFFFF, ($l19 + 5736) & 0xFFFFFFFF, 128);
namespace\__copy($__bloodpdfEngineM, ($l0 + 4152) & 0xFFFFFFFF, ($l19 + 5608) & 0xFFFFFFFF, 128);
namespace\__storeI64($l0 + 4304, (namespace\__loadI64($l19 + 5600)));
namespace\__storeI64($l0 + 4296, (namespace\__loadI64($l19 + 5592)));
namespace\__storeI64($l0 + 4288, (namespace\__loadI64($l19 + 5584)));
namespace\__storeI64($l0 + 4280, (namespace\__loadI64($l19 + 5576)));
namespace\__storeI64($l0 + 4312, (namespace\__loadI64($l19 + 5552)));
namespace\__storeI64($l0 + 4320, (namespace\__loadI64($l19 + 5560)));
namespace\__storeI64($l0 + 4328, (namespace\__loadI64($l19 + 5568)));
namespace\__storeI64($l0 + 4336, (namespace\__loadI64($l19 + 5528)));
namespace\__storeI64($l0 + 4344, (namespace\__loadI64($l19 + 5536)));
namespace\__storeI64($l0 + 4352, (namespace\__loadI64($l19 + 5544)));
namespace\__storeF64($l0 + 4368, $l8);
namespace\__storeF64($l0 + 4360, $l7);
namespace\__copy($__bloodpdfEngineM, ($l0 + 2816) & 0xFFFFFFFF, ($l19 + 8680) & 0xFFFFFFFF, 920);
F341::run(($l19 + 18056) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l19 + 22032) & 0xFFFFFFFF;
return;
B1074:
namespace\__storeI64($l19 + 21200, $l58);
namespace\__storeI64($l19 + 21192, $l61);
namespace\__storeI32($l19 + 21188, $l3);
namespace\__storeI32($l19 + 21184, $l25);
namespace\f48(1869964625, 14);
namespace\__trap();
B1073:
namespace\__storeI64($l19 + 21200, $l58);
namespace\__storeI64($l19 + 21192, $l61);
namespace\__storeI32($l19 + 21188, $l3);
namespace\__storeI32($l19 + 21184, $l25);
namespace\f48(1869964625, 20);
namespace\__trap();
B1072:
namespace\__storeI64($l19 + 21200, $l58);
namespace\__storeI64($l19 + 21192, $l61);
namespace\__storeI32($l19 + 21188, $l3);
namespace\__storeI32($l19 + 21184, $l25);
namespace\f48(1869964625, 24);
namespace\__trap();
B407:
namespace\f48(1608302233, 440);
namespace\__trap();
}
}
