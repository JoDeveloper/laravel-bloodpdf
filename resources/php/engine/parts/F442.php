<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F442 {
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
$l19 = ($__bloodpdfEngineG0 - 25104) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l19;
$l20 = 0;
namespace\__fill($__bloodpdfEngineM, ($l19 + 20104) & 0xFFFFFFFF, 0, 4704);
namespace\__fill($__bloodpdfEngineM, ($l19 + 15224) & 0xFFFFFFFF, 0, 48);
namespace\__fill($__bloodpdfEngineM, ($l19 + 14464) & 0xFFFFFFFF, 0, 48);
$l12 = (F337::run($l12));
$l21 = (F293::run($l1));
F490::run(($l19 + 24808) & 0xFFFFFFFF);
$l22 = ((namespace\__loadI32($l2 + 728)) + 3103) & 0xFFFFFFFF;
$l23 = (namespace\__loadI64($l2 + 736));
$l24 = (namespace\__loadI328U($l19 + 25050));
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
namespace\__storeI328($l19 + 25050, $l24);
namespace\__copy($__bloodpdfEngineM, ($l19 + 5984) & 0xFFFFFFFF, $l1, 280);
namespace\__copy($__bloodpdfEngineM, ($l19 + 6264) & 0xFFFFFFFF, $l4, 96);
namespace\__fill($__bloodpdfEngineM, $l4, 0, 80);
namespace\__storeI64($l4 + 88, 4194304);
namespace\__storeI64($l4 + 80, 32);
F294::run(($l19 + 1280) & 0xFFFFFFFF, ($l19 + 5984) & 0xFFFFFFFF, $l2, ($l19 + 6264) & 0xFFFFFFFF, $l7, $l8);
namespace\__copy($__bloodpdfEngineM, ($l19 + 20104) & 0xFFFFFFFF, ($l19 + 1280) & 0xFFFFFFFF, 4704);
namespace\__storeI64($l19 + 24152, 0);
namespace\__storeI64($l19 + 24160, 0);
$l26 = (namespace\__loadF64($l9 + 16));
namespace\__storeF64($l19 + 24176, (\floor((namespace\__fdiv((namespace\__fdiv($l26, $l12)), (0.75))))) * (0.75));
$l27 = (namespace\__loadF64($l9 + 8));
namespace\__storeF64($l19 + 24168, (\floor((namespace\__fdiv((namespace\__fdiv($l27, $l12)), (0.75))))) * (0.75));
if (((($l25 & 1) === 0))) { goto B94; }
F324::run(($l19 + 24472) & 0xFFFFFFFF, 1053201, 0, 64, 0);
B94:
if (((($l20 & 1) === 0))) { goto B99; }
F324::run(($l19 + 24472) & 0xFFFFFFFF, 1053039, 0, 61, 0);
B99:
$l28 = $l17 & 1;
$l29 = $l11 & 1;
$l1 = ($l19 + 24152) & 0xFFFFFFFF;
$l30 = ($l19 + 9272) & 0xFFFFFFFF;
$l31 = ($l19 + 9176) & 0xFFFFFFFF;
$l32 = ($l19 + 9496) & 0xFFFFFFFF;
$l33 = ($l19 + 9448) & 0xFFFFFFFF;
$l34 = ($l19 + 9368) & 0xFFFFFFFF;
$l35 = ($l19 + 9616) & 0xFFFFFFFF;
$l36 = ($l19 + 9048) & 0xFFFFFFFF;
$l37 = ($l19 + 8920) & 0xFFFFFFFF;
$l38 = ($l19 + 8792) & 0xFFFFFFFF;
$l39 = ($l19 + 8664) & 0xFFFFFFFF;
$l40 = ($l19 + 8536) & 0xFFFFFFFF;
$l41 = ($l19 + 8280) & 0xFFFFFFFF;
$l42 = ($l19 + 8152) & 0xFFFFFFFF;
$l43 = ($l19 + 9424) & 0xFFFFFFFF;
$l44 = ($l19 + 7872) & 0xFFFFFFFF;
$l45 = ($l19 + 8408) & 0xFFFFFFFF;
$l46 = ($l19 + 9520) & 0xFFFFFFFF;
$l47 = ($l19 + 6904) & 0xFFFFFFFF;
$l48 = ($l19 + 9472) & 0xFFFFFFFF;
$l49 = ($l19 + 9400) & 0xFFFFFFFF;
$l50 = ($l19 + 1240) & 0xFFFFFFFF;
$l51 = ($l19 + 1032) & 0xFFFFFFFF;
$l24 = ($l19 + 1160) & 0xFFFFFFFF;
$l52 = ($l19 + 904) & 0xFFFFFFFF;
$l53 = ($l19 + 776) & 0xFFFFFFFF;
$l54 = ($l19 + 648) & 0xFFFFFFFF;
$l25 = ($l19 + 1192) & 0xFFFFFFFF;
$l55 = ($l19 + 1216) & 0xFFFFFFFF;
$l56 = ($l19 + 368) & 0xFFFFFFFF;
$l57 = (namespace\__loadI64($l19 + 20840));
$l58 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l58 === $l57))) { goto B139; }
$l20 = ((namespace\__loadI32($l19 + 20832)) + (namespace\__mul32((($l58 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
$l23 = (namespace\__loadI64((($l20 + 1296) & 0xFFFFFFFF)));
$t17 = namespace\__loadI64((($l20 + 1288) & 0xFFFFFFFF));
if (((((($l23 < -6917529027641081856)) ? (((($l23 >> 56) & 255)) & 31) : $t17) === 0))) { goto B144; }
namespace\__store24($l19 + 20080, 0, 26, 1092783);
namespace\f192(($l20 + 1280) & 0xFFFFFFFF, ($l19 + 20080) & 0xFFFFFFFF);
$t19 = namespace\__loadI32($l19 + 20080);
$t20 = namespace\__loadI32($l19 + 20084);
$t21 = namespace\__loadI64($l19 + 20088);
$t22 = namespace\__loadI64($l19 + 20096);
F534::run(($l19 + 20104) & 0xFFFFFFFF, $t19, $t20, $t21, $t22);
B144:
$l58 = (\is_int($v64 = $l58 + 1) ? $v64 : namespace\__add64($l58, 1));
if (((((namespace\__loadI328U($l20 + 3036)) & 6) === 2))) { continue 1; }
$l23 = (namespace\__loadI64($l20 + 1336));
$l22 = 24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === 0))) { continue 2; }
if (((((namespace\f322(((namespace\__loadI32($l20 + 1328)) + $l22) & 0xFFFFFFFF, 1219504)) & 1) === 0))) { goto B174; }
F534::run(($l19 + 20104) & 0xFFFFFFFF, 1057068, 0, 47, 0);
B174:
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
$l22 = ($l22 + 80) & 0xFFFFFFFF;
continue 1;
}
break;
}
B139:
$l17 = ($l19 + 22880) & 0xFFFFFFFF;
F491::run($l17);
namespace\__copy($__bloodpdfEngineM, $l17, ($l19 + 24808) & 0xFFFFFFFF, 248);
namespace\__storeI328($l19 + 24795, (namespace\__loadI328U($l9)));
$t31 = namespace\__loadI32($l19 + 24232);
$t32 = namespace\__loadI64($l19 + 24240);
$t33 = namespace\__loadI64($l19 + 24248);
F300::run($t31, $t32, $t33);
namespace\__storeI328($l19 + 24802, $l29);
namespace\__storeI64($l19 + 24248, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l19 + 24240, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l19 + 24232, (namespace\__loadI64($l10)));
$t37 = namespace\__loadI32($l19 + 24496);
$t38 = namespace\__loadI64($l19 + 24504);
$t39 = namespace\__loadI64($l19 + 24512);
F304::run($t37, $t38, $t39);
namespace\__storeI328($l19 + 24799, $l28);
namespace\__storeI328($l19 + 24796, ($l13 & ($l11 ^ 4294967295)) & 1);
namespace\__storeF64($l19 + 24672, $l14);
namespace\__storeI64($l19 + 24512, (namespace\__loadI64($l18 + 16)));
namespace\__storeI64($l19 + 24504, (namespace\__loadI64($l18 + 8)));
namespace\__storeI64($l19 + 24496, (namespace\__loadI64($l18)));
$l2 = ($l19 + 23432) & 0xFFFFFFFF;
F297::run($l2);
namespace\__copy($__bloodpdfEngineM, $l2, $l15, 128);
F535::run(($l19 + 19976) & 0xFFFFFFFF, ($l19 + 20104) & 0xFFFFFFFF, $l3, $l21, $l5, $l6);
F299::run(($l19 + 56) & 0xFFFFFFFF, ($l19 + 20104) & 0xFFFFFFFF, $l3, $l21, ($l19 + 19976) & 0xFFFFFFFF);
$l22 = ($l19 + 24496) & 0xFFFFFFFF;
$l9 = ($l19 + 24232) & 0xFFFFFFFF;
$l23 = (namespace\__loadI64($l19 + 56));
$l6 = (F536::run(($l19 + 19976) & 0xFFFFFFFF, ($l19 + 20104) & 0xFFFFFFFF));
$l20 = (int)(($l5 > (0.0)));
if ((($l20 === 0))) { goto B230; }
if ((($l6 > ($l5 + (0.01171875))))) { goto B229; }
B230:
if ((($l20 === 0))) { goto B228; }
if (((((int)(($l27 > (0.0)))) === 0))) { goto B228; }
$l5 = (F537::run(($l19 + 19976) & 0xFFFFFFFF, ($l19 + 20104) & 0xFFFFFFFF, $l27, $l5, 0));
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
$l20 = ((($l19 + 20104) & 0xFFFFFFFF) + 2496) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l19 + 5984) & 0xFFFFFFFF, $l20, 280);
namespace\__fill($__bloodpdfEngineM, $l20, 0, 280);
namespace\__copy($__bloodpdfEngineM, ($l19 + 1280) & 0xFFFFFFFF, ($l19 + 20104) & 0xFFFFFFFF, 2496);
namespace\__fill($__bloodpdfEngineM, ($l19 + 20104) & 0xFFFFFFFF, 0, 2496);
$l20 = ($l19 + 23816) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l19 + 6264) & 0xFFFFFFFF, $l20, 96);
namespace\__fill($__bloodpdfEngineM, $l20, 0, 96);
F294::run(($l19 + 15272) & 0xFFFFFFFF, ($l19 + 5984) & 0xFFFFFFFF, ($l19 + 1280) & 0xFFFFFFFF, ($l19 + 6264) & 0xFFFFFFFF, $l7, $l8);
namespace\__storeI64($l19 + 19320, 0);
namespace\__storeI64($l19 + 19328, 0);
namespace\__storeI328($l19 + 19962, 1);
$l12 = $l12 * $l59;
$l5 = namespace\__fdiv($l26, $l12);
namespace\__storeF64($l19 + 19344, (\floor((namespace\__fdiv($l5, (0.75))))) * (0.75));
$l6 = namespace\__fdiv($l27, $l12);
namespace\__storeF64($l19 + 19336, (\floor((namespace\__fdiv($l6, (0.75))))) * (0.75));
namespace\__storeI328($l19 + 19964, (namespace\__loadI328U($l19 + 24796)));
namespace\__storeI328($l19 + 19967, (namespace\__loadI328U($l19 + 24799)));
namespace\__storeI328($l19 + 18290, (namespace\__loadI328U($l19 + 23122)));
$l23 = (namespace\__loadI64($l9));
namespace\__storeI64($l9, 0);
$l58 = (namespace\__loadI64($l9 + 8));
namespace\__storeI64($l9 + 8, 0);
$l57 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l9 + 16, 0);
namespace\__storeI64($l19 + 1296, $l57);
namespace\__storeI64($l19 + 1288, $l58);
namespace\__storeI64($l19 + 1280, $l23);
$t60 = namespace\__loadI32($l19 + 19400);
$t61 = namespace\__loadI64($l19 + 19408);
$t62 = namespace\__loadI64($l19 + 19416);
F300::run($t60, $t61, $t62);
namespace\__storeI64($l19 + 19416, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 19408, (namespace\__loadI64($l19 + 1288)));
namespace\__storeI64($l19 + 19400, (namespace\__loadI64($l19 + 1280)));
namespace\__storeI328($l19 + 19970, $l29);
$l23 = (namespace\__loadI64($l22));
namespace\__storeI64($l22, 0);
$l58 = (namespace\__loadI64($l22 + 8));
namespace\__storeI64($l22 + 8, 0);
$l57 = (namespace\__loadI64($l22 + 16));
namespace\__storeI64($l22 + 16, 0);
namespace\__storeI64($l19 + 1296, $l57);
namespace\__storeI64($l19 + 1288, $l58);
namespace\__storeI64($l19 + 1280, $l23);
$t69 = namespace\__loadI32($l19 + 19664);
$t70 = namespace\__loadI64($l19 + 19672);
$t71 = namespace\__loadI64($l19 + 19680);
F304::run($t69, $t70, $t71);
namespace\__storeI64($l19 + 19680, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 19672, (namespace\__loadI64($l19 + 1288)));
namespace\__storeI64($l19 + 19664, (namespace\__loadI64($l19 + 1280)));
$l23 = (namespace\__loadI64($l19 + 24256));
namespace\__storeI64($l19 + 24256, 0);
$l58 = (namespace\__loadI64($l19 + 24264));
namespace\__storeI64($l19 + 24264, 0);
$l57 = (namespace\__loadI64($l19 + 24272));
namespace\__storeI64($l19 + 24272, 0);
namespace\__storeI64($l19 + 1296, $l57);
namespace\__storeI64($l19 + 1288, $l58);
namespace\__storeI64($l19 + 1280, $l23);
$t78 = namespace\__loadI32($l19 + 19424);
$t79 = namespace\__loadI64($l19 + 19432);
$t80 = namespace\__loadI64($l19 + 19440);
F295::run($t78, $t79, $t80);
namespace\__storeI64($l19 + 19440, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 19432, (namespace\__loadI64($l19 + 1288)));
namespace\__storeI64($l19 + 19424, (namespace\__loadI64($l19 + 1280)));
namespace\__storeI64($l19 + 19832, (namespace\__loadI64($l19 + 24664)));
$l20 = ((($l19 + 20104) & 0xFFFFFFFF) + 3200) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l19 + 1280) & 0xFFFFFFFF, $l20, 128);
namespace\__fill($__bloodpdfEngineM, $l20, 0, 128);
$l20 = ((($l19 + 15272) & 0xFFFFFFFF) + 3200) & 0xFFFFFFFF;
F297::run($l20);
namespace\__copy($__bloodpdfEngineM, $l20, ($l19 + 1280) & 0xFFFFFFFF, 128);
$l23 = (namespace\__loadI64($l19 + 24472));
namespace\__storeI64($l19 + 24472, 0);
$l58 = (namespace\__loadI64($l19 + 24480));
namespace\__storeI64($l19 + 24480, 0);
$l57 = (namespace\__loadI64($l19 + 24488));
namespace\__storeI64($l19 + 24488, 0);
namespace\__storeI64($l19 + 1296, $l57);
namespace\__storeI64($l19 + 1288, $l58);
namespace\__storeI64($l19 + 1280, $l23);
$t88 = namespace\__loadI32($l19 + 19640);
$t89 = namespace\__loadI64($l19 + 19648);
$t90 = namespace\__loadI64($l19 + 19656);
namespace\f325($t88, $t89, $t90);
namespace\__storeI64($l19 + 19656, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 19648, (namespace\__loadI64($l19 + 1288)));
namespace\__storeI64($l19 + 19640, (namespace\__loadI64($l19 + 1280)));
namespace\__copy($__bloodpdfEngineM, ($l19 + 1280) & 0xFFFFFFFF, $l2, 128);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 128);
$l20 = ($l19 + 18600) & 0xFFFFFFFF;
F297::run($l20);
namespace\__copy($__bloodpdfEngineM, $l20, ($l19 + 1280) & 0xFFFFFFFF, 128);
namespace\__storeF64($l19 + 19840, (namespace\__loadF64($l19 + 24672)));
F320::run(($l19 + 20104) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l19 + 20104) & 0xFFFFFFFF, ($l19 + 15272) & 0xFFFFFFFF, 4704);
$l6 = (\ceil((($l6 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
F535::run(($l19 + 1280) & 0xFFFFFFFF, ($l19 + 20104) & 0xFFFFFFFF, $l3, $l21, $l6, (\ceil((($l5 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75));
$t95 = namespace\__loadI32($l19 + 20008);
$t96 = namespace\__loadI64($l19 + 20016);
$t97 = namespace\__loadI64($l19 + 20024);
namespace\f456($t95, $t96, $t97);
namespace\__copy($__bloodpdfEngineM, ($l19 + 19976) & 0xFFFFFFFF, ($l19 + 1280) & 0xFFFFFFFF, 104);
F299::run(($l19 + 40) & 0xFFFFFFFF, ($l19 + 20104) & 0xFFFFFFFF, $l3, $l21, ($l19 + 19976) & 0xFFFFFFFF);
$l23 = (namespace\__loadI64($l19 + 40));
$l5 = (F536::run(($l19 + 19976) & 0xFFFFFFFF, ($l19 + 20104) & 0xFFFFFFFF));
if (((((int)(($l5 > ($l6 + (0.01171875))))) === 0))) { goto B228; }
if (((((int)((($l12 * $l5) > (((\ceil((($l27 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75)) + (0.01171875))))) === 0))) { goto B228; }
F324::run(($l19 + 24472) & 0xFFFFFFFF, 1051688, 0, 62, 0);
B228:
if ((($l12 == (1.0)))) { goto B422; }
$l58 = (F148::run(($l19 + 19976) & 0xFFFFFFFF, ($l19 + 24208) & 0xFFFFFFFF));
$l57 = (namespace\__loadI64($l19 + 24216));
if ((!(($l58 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B421; }
$l20 = (namespace\__loadI32($l19 + 24208));
if ((((namespace\__loadI64($l19 + 24224)) !== 0))) { goto B433; }
namespace\__store24($l19 + 1280, 0, $l57, $l20);
namespace\f149(($l19 + 1280) & 0xFFFFFFFF, $l57, $l57, 3216604467);
namespace\__storeI32($l19 + 24212, 0);
namespace\__storeI64($l19 + 24224, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 24216, (namespace\__loadI64($l19 + 1288)));
$l20 = (namespace\__loadI32($l19 + 1280));
namespace\__storeI32($l19 + 24208, $l20);
B433:
namespace\__storeF64((((($l20 + (namespace\__mul32((($l58 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 552) & 0xFFFFFFFF), $l12);
B422:
$l11 = ($l19 + 20576) & 0xFFFFFFFF;
if (((($l23 & 255) !== 1))) { goto B454; }
$l23 = (($l23 >> 32) & 4294967295);
goto B419;
B454:
F527::run(($l19 + 24) & 0xFFFFFFFF, ($l19 + 22600) & 0xFFFFFFFF, $l21);
$l23 = (namespace\__loadI64($l19 + 24));
if (((($l23 & 255) === 1))) { goto B420; }
goto B418;
B421:
namespace\f48(1608302233, 417);
namespace\__trap();
B420:
$l23 = (($l23 >> 32) & 4294967295);
$t115 = namespace\__loadI64($l19 + 22752);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t115 ^ \PHP_INT_MIN)))) { goto B407; }
if (((namespace\__loadI328U((((((namespace\__loadI32($l19 + 22744)) + (namespace\__mul32((($l23 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))))) { goto B418; }
B419:
$l20 = 0;
$t120 = namespace\__loadI64($l19 + 22536);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t120 ^ \PHP_INT_MIN)))) { goto B480; }
$l20 = (namespace\__loadI32((((namespace\__loadI32($l19 + 22528)) + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B480:
$t124 = namespace\__loadI64($l19 + 20840);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t124 ^ \PHP_INT_MIN)))) { goto B417; }
if (((((F538::run(((namespace\__loadI32($l19 + 20832)) + ((($l20 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 1) === 0))) { goto B418; }
$l21 = ($l19 + 24208) & 0xFFFFFFFF;
$l23 = (F148::run(($l19 + 19976) & 0xFFFFFFFF, $l21));
$l58 = (namespace\__loadI64($l19 + 24216));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN)))) { goto B416; }
$l18 = (namespace\__loadI32($l19 + 24208));
if ((((namespace\__loadI64($l19 + 24224)) !== 0))) { goto B504; }
namespace\__store24($l19 + 1280, 0, $l58, $l18);
namespace\f149(($l19 + 1280) & 0xFFFFFFFF, $l58, $l58, 3216604467);
namespace\__storeI32($l19 + 24212, 0);
namespace\__storeI64($l19 + 24224, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 24216, (namespace\__loadI64($l19 + 1288)));
$l18 = (namespace\__loadI32($l19 + 1280));
namespace\__storeI32($l19 + 24208, $l18);
B504:
$l29 = ($l23 & 0xFFFFFFFF);
namespace\__storeI32((((($l18 + ((($l29 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 676) & 0xFFFFFFFF), $l20);
$l12 = (namespace\__loadF64($l19 + 24176));
$l5 = (namespace\__loadF64($l19 + 24168));
namespace\__fill($__bloodpdfEngineM, ($l19 + 6456) & 0xFFFFFFFF, 0, 96);
F539::run(($l19 + 15224) & 0xFFFFFFFF, ($l19 + 20104) & 0xFFFFFFFF, $l3, $l20, $l5, $l12, ($l19 + 6456) & 0xFFFFFFFF);
$l3 = (namespace\__loadI32($l19 + 15228));
$l20 = (namespace\__loadI32($l19 + 15224));
namespace\__storeI64($l19 + 15224, 0);
$l58 = (namespace\__loadI64($l19 + 15232));
namespace\__storeI64($l19 + 15232, 0);
$l57 = (namespace\__loadI64($l19 + 15240));
namespace\__storeI64($l19 + 15240, 0);
$l18 = (namespace\__loadI32($l19 + 15260));
$l60 = (namespace\__loadI64($l19 + 15252));
namespace\__storeI64($l19 + 15256, 0);
$l10 = (namespace\__loadI32($l19 + 15248));
namespace\__storeI64($l19 + 15248, 0);
namespace\__storeI64($l19 + 15208, $l60);
namespace\__storeI32($l19 + 15216, $l18);
$l60 = (namespace\__loadI64($l19 + 15264));
namespace\__storeI64($l19 + 15264, 0);
if ((($l58 === 0))) { goto B554; }
F526::run(($l19 + 14512) & 0xFFFFFFFF);
$t149 = namespace\__loadI32($l19 + 14704);
$t150 = namespace\__loadI64($l19 + 14712);
$t151 = namespace\__loadI64($l19 + 14720);
F540::run($t149, $t150, $t151);
namespace\__storeI64($l19 + 14720, $l57);
namespace\__storeI64($l19 + 14712, $l58);
namespace\__storeI32($l19 + 14708, $l3);
namespace\__storeI32($l19 + 14704, $l20);
if ((((namespace\__loadI64($l19 + 14744)) === 0))) { goto B566; }
namespace\f85((namespace\__loadI6432U($l19 + 14728)));
B566:
namespace\__storeI32($l19 + 14728, $l10);
namespace\__storeI64($l19 + 14732, (namespace\__loadI64($l19 + 15208)));
namespace\__storeI32($l19 + 14740, (namespace\__loadI32($l19 + 15216)));
namespace\__storeI64($l19 + 14744, $l60);
$l58 = (namespace\__loadI64($l19 + 24216));
$t158 = namespace\f74($l21, 696, 3216604467);
namespace\__copy($__bloodpdfEngineM, $t158, ($l19 + 14512) & 0xFFFFFFFF, 696);
$t159 = namespace\__loadI64($l19 + 24216);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t159 ^ \PHP_INT_MIN)))) { goto B415; }
namespace\__storeI6432((((((namespace\__loadI32($l19 + 24208)) + ((($l29 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 680) & 0xFFFFFFFF), $l58);
goto B410;
B554:
if ((($l60 === 0))) { goto B590; }
namespace\f85($l10);
B590:
F540::run($l20, 0, $l57);
goto B410;
B418:
$t163 = namespace\__loadI64($l19 + 20840);
$l20 = (namespace\__loadI32($l19 + 20060));
if ((!(($l20 ^ \PHP_INT_MIN) < ($t163 ^ \PHP_INT_MIN)))) { goto B414; }
if (((((F538::run(((namespace\__loadI32($l19 + 20832)) + ((($l20 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 1) === 0))) { goto B605; }
$l29 = ($l19 + 24208) & 0xFFFFFFFF;
$l23 = (F148::run(($l19 + 19976) & 0xFFFFFFFF, $l29));
$l58 = (namespace\__loadI64($l19 + 24216));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN)))) { goto B413; }
$l10 = (namespace\__loadI32($l19 + 24208));
if ((((namespace\__loadI64($l19 + 24224)) !== 0))) { goto B619; }
namespace\__store24($l19 + 1280, 0, $l58, $l10);
namespace\f149(($l19 + 1280) & 0xFFFFFFFF, $l58, $l58, 3216604467);
namespace\__storeI32($l19 + 24212, 0);
namespace\__storeI64($l19 + 24224, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 24216, (namespace\__loadI64($l19 + 1288)));
$l10 = (namespace\__loadI32($l19 + 1280));
namespace\__storeI32($l19 + 24208, $l10);
B619:
$l18 = ($l23 & 0xFFFFFFFF);
namespace\__storeI32((((($l10 + ((($l18 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 676) & 0xFFFFFFFF), $l20);
$l12 = (namespace\__loadF64($l19 + 24176));
$l5 = (namespace\__loadF64($l19 + 24168));
namespace\__fill($__bloodpdfEngineM, ($l19 + 6360) & 0xFFFFFFFF, 0, 96);
F539::run(($l19 + 14464) & 0xFFFFFFFF, ($l19 + 20104) & 0xFFFFFFFF, $l3, $l20, $l5, $l12, ($l19 + 6360) & 0xFFFFFFFF);
$l15 = (namespace\__loadI32($l19 + 14468));
$l10 = (namespace\__loadI32($l19 + 14464));
namespace\__storeI64($l19 + 14464, 0);
$l58 = (namespace\__loadI64($l19 + 14472));
namespace\__storeI64($l19 + 14472, 0);
$l57 = (namespace\__loadI64($l19 + 14480));
namespace\__storeI64($l19 + 14480, 0);
$l3 = (namespace\__loadI32($l19 + 14500));
$l60 = (namespace\__loadI64($l19 + 14492));
namespace\__storeI64($l19 + 14496, 0);
$l21 = (namespace\__loadI32($l19 + 14488));
namespace\__storeI64($l19 + 14488, 0);
namespace\__storeI64($l19 + 14448, $l60);
namespace\__storeI32($l19 + 14456, $l3);
$l60 = (namespace\__loadI64($l19 + 14504));
namespace\__storeI64($l19 + 14504, 0);
if ((($l58 === 0))) { goto B604; }
F526::run(($l19 + 13752) & 0xFFFFFFFF);
$t189 = namespace\__loadI32($l19 + 13944);
$t190 = namespace\__loadI64($l19 + 13952);
$t191 = namespace\__loadI64($l19 + 13960);
F540::run($t189, $t190, $t191);
namespace\__storeI64($l19 + 13960, $l57);
namespace\__storeI64($l19 + 13952, $l58);
namespace\__storeI32($l19 + 13948, $l15);
namespace\__storeI32($l19 + 13944, $l10);
if ((((namespace\__loadI64($l19 + 13984)) === 0))) { goto B680; }
namespace\f85((namespace\__loadI6432U($l19 + 13968)));
B680:
namespace\__storeI32($l19 + 13968, $l21);
namespace\__storeI64($l19 + 13972, (namespace\__loadI64($l19 + 14448)));
namespace\__storeI32($l19 + 13980, (namespace\__loadI32($l19 + 14456)));
namespace\__storeI64($l19 + 13984, $l60);
$l58 = (namespace\__loadI64($l19 + 24216));
$t198 = namespace\f74($l29, 696, 3216604467);
namespace\__copy($__bloodpdfEngineM, $t198, ($l19 + 13752) & 0xFFFFFFFF, 696);
$t199 = namespace\__loadI64($l19 + 24216);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t199 ^ \PHP_INT_MIN)))) { goto B412; }
namespace\__storeI6432((((((namespace\__loadI32($l19 + 24208)) + ((($l18 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 680) & 0xFFFFFFFF), $l58);
goto B603;
B605:
$l20 = ($l19 + 24184) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 24200)) === 0))) { goto B705; }
namespace\f85((namespace\__loadI6432U($l19 + 24184)));
B705:
namespace\__zero24($l20);
$l20 = ($l19 + 21424) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19 + 21424)) !== 1))) { goto B716; }
F395::run($l20);
B716:
namespace\__fill($__bloodpdfEngineM, $l20, 0, 176);
if ((((namespace\__loadI328U($l19 + 20104)) !== 1))) { goto B723; }
F541::run(($l19 + 20104) & 0xFFFFFFFF);
B723:
namespace\__fill($__bloodpdfEngineM, ($l19 + 20104) & 0xFFFFFFFF, 0, 472);
$l20 = ($l19 + 21176) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19 + 21176)) !== 1))) { goto B731; }
F542::run($l20);
B731:
namespace\__fill($__bloodpdfEngineM, $l20, 0, 248);
$l20 = ($l19 + 20888) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19 + 20888)) !== 1))) { goto B739; }
F543::run($l20);
B739:
namespace\__fill($__bloodpdfEngineM, $l20, 0, 288);
$t213 = namespace\__loadI32($l19 + 24304);
$t214 = namespace\__loadI64($l19 + 24312);
$t215 = namespace\__loadI64($l19 + 24320);
F301::run($t213, $t214, $t215);
namespace\__zero24($l19 + 24304);
$t216 = namespace\__loadI32($l19 + 24328);
$t217 = namespace\__loadI64($l19 + 24336);
$t218 = namespace\__loadI64($l19 + 24344);
F301::run($t216, $t217, $t218);
namespace\__zero24($l19 + 24328);
$l20 = ($l19 + 24352) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 24368)) === 0))) { goto B761; }
namespace\f85((namespace\__loadI6432U($l19 + 24352)));
B761:
namespace\__zero24($l20);
$l20 = ($l19 + 24376) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 24392)) === 0))) { goto B772; }
namespace\f85((namespace\__loadI6432U($l19 + 24376)));
B772:
namespace\__zero24($l20);
$t225 = namespace\__loadI32($l19 + 24400);
$t226 = namespace\__loadI64($l19 + 24408);
$t227 = namespace\__loadI64($l19 + 24416);
F302::run($t225, $t226, $t227);
namespace\__zero24($l19 + 24400);
$t228 = namespace\__loadI32($l19 + 24424);
$t229 = namespace\__loadI64($l19 + 24432);
$t230 = namespace\__loadI64($l19 + 24440);
F303::run($t228, $t229, $t230);
namespace\__zero24($l19 + 24424);
$l20 = ($l19 + 24448) & 0xFFFFFFFF;
if (((((int)(((namespace\__loadI64($l19 + 24464)) === 0))) === 0))) { goto B409; }
goto B408;
B604:
if ((($l60 === 0))) { goto B802; }
namespace\f85($l21);
B802:
F540::run($l10, 0, $l57);
B603:
F544::run(($l19 + 10624) & 0xFFFFFFFF, $l11, $l20);
namespace\__storeI32($l19 + 13648, 0);
if ((((namespace\__loadI328U($l19 + 11224)) !== 1))) { goto B811; }
F137::run(($l19 + 11224) & 0xFFFFFFFF);
B811:
namespace\__storeI328($l19 + 11224, 0);
if ((((namespace\__loadI328U($l19 + 10800)) !== 1))) { goto B818; }
F138::run(($l19 + 10800) & 0xFFFFFFFF);
B818:
namespace\__storeI328($l19 + 10800, 0);
if ((((namespace\__loadI328U($l19 + 11640)) !== 1))) { goto B825; }
F545::run(($l19 + 11640) & 0xFFFFFFFF);
B825:
namespace\__storeI328($l19 + 11640, 0);
if ((((namespace\__loadI64($l19 + 13144)) < 1))) { goto B832; }
namespace\f64(($l19 + 13128) & 0xFFFFFFFF);
B832:
namespace\__storeI64($l19 + 13132, 0);
namespace\__storeI32($l19 + 13128, 1098060);
namespace\__storeI64($l19 + 13140, 0);
namespace\__storeI32($l19 + 13148, 0);
$t242 = namespace\__loadI32($l19 + 13152);
$t243 = namespace\__loadI64($l19 + 13160);
$t244 = namespace\__loadI64($l19 + 13168);
F139::run($t242, $t243, $t244);
namespace\__zero24($l19 + 13152);
namespace\__storeI32($l19 + 20060, (F140::run($l11, ($l19 + 10624) & 0xFFFFFFFF)));
$l58 = (namespace\__loadI64($l19 + 24216));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN)))) { goto B411; }
$l20 = (namespace\__loadI32($l19 + 24208));
if ((((namespace\__loadI64($l19 + 24224)) !== 0))) { goto B857; }
namespace\__store24($l19 + 1280, 0, $l58, $l20);
namespace\f149(($l19 + 1280) & 0xFFFFFFFF, $l58, $l58, 3216604467);
namespace\__storeI32($l19 + 24212, 0);
namespace\__storeI64($l19 + 24224, (namespace\__loadI64($l19 + 1296)));
namespace\__storeI64($l19 + 24216, (namespace\__loadI64($l19 + 1288)));
$l20 = (namespace\__loadI32($l19 + 1280));
namespace\__storeI32($l19 + 24208, $l20);
B857:
$l18 = (($l18 * 696) & 0xFFFFFFFF);
$l20 = ($l20 + $l18) & 0xFFFFFFFF;
$l10 = ($l20 + 192) & 0xFFFFFFFF;
$t254 = namespace\__loadI32($l10);
$l3 = ($l20 + 200) & 0xFFFFFFFF;
$t255 = namespace\__loadI64($l3);
$l20 = ($l20 + 208) & 0xFFFFFFFF;
$t256 = namespace\__loadI64($l20);
F540::run($t254, $t255, $t256);
namespace\__storeI64($l20, 0);
namespace\__storeI64($l3, 0);
namespace\__storeI64($l10, 0);
$l18 = ((namespace\__loadI32($l19 + 24208)) + $l18) & 0xFFFFFFFF;
$l20 = ($l18 + 216) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l18 + 232) & 0xFFFFFFFF))) === 0))) { goto B890; }
namespace\f85((namespace\__loadI6432U($l20)));
B890:
namespace\__zero24($l20);
$l20 = ($l19 + 24184) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 24200)) === 0))) { goto B901; }
namespace\f85((namespace\__loadI6432U($l19 + 24184)));
B901:
namespace\__zero24($l20);
$l20 = ($l19 + 21424) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19 + 21424)) !== 1))) { goto B912; }
F395::run($l20);
B912:
namespace\__fill($__bloodpdfEngineM, $l20, 0, 176);
if ((((namespace\__loadI328U($l19 + 20104)) !== 1))) { goto B919; }
F541::run(($l19 + 20104) & 0xFFFFFFFF);
B919:
namespace\__fill($__bloodpdfEngineM, ($l19 + 20104) & 0xFFFFFFFF, 0, 472);
$l20 = ($l19 + 21176) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19 + 21176)) !== 1))) { goto B927; }
F542::run($l20);
B927:
namespace\__fill($__bloodpdfEngineM, $l20, 0, 248);
$l20 = ($l19 + 20888) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19 + 20888)) !== 1))) { goto B935; }
F543::run($l20);
B935:
namespace\__fill($__bloodpdfEngineM, $l20, 0, 288);
$t272 = namespace\__loadI32($l19 + 24304);
$t273 = namespace\__loadI64($l19 + 24312);
$t274 = namespace\__loadI64($l19 + 24320);
F301::run($t272, $t273, $t274);
namespace\__zero24($l19 + 24304);
$t275 = namespace\__loadI32($l19 + 24328);
$t276 = namespace\__loadI64($l19 + 24336);
$t277 = namespace\__loadI64($l19 + 24344);
F301::run($t275, $t276, $t277);
namespace\__zero24($l19 + 24328);
$l20 = ($l19 + 24352) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 24368)) === 0))) { goto B957; }
namespace\f85((namespace\__loadI6432U($l19 + 24352)));
B957:
namespace\__zero24($l20);
$l20 = ($l19 + 24376) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 24392)) === 0))) { goto B968; }
namespace\f85((namespace\__loadI6432U($l19 + 24376)));
B968:
namespace\__zero24($l20);
$t284 = namespace\__loadI32($l19 + 24400);
$t285 = namespace\__loadI64($l19 + 24408);
$t286 = namespace\__loadI64($l19 + 24416);
F302::run($t284, $t285, $t286);
namespace\__zero24($l19 + 24400);
$t287 = namespace\__loadI32($l19 + 24424);
$t288 = namespace\__loadI64($l19 + 24432);
$t289 = namespace\__loadI64($l19 + 24440);
F303::run($t287, $t288, $t289);
namespace\__zero24($l19 + 24424);
$l20 = ($l19 + 24448) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 24464)) === 0))) { goto B408; }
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
$l20 = ($l19 + 24184) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 24200)) === 0))) { goto B1020; }
namespace\f85((namespace\__loadI6432U($l19 + 24184)));
B1020:
namespace\__zero24($l20);
$l20 = ($l19 + 21424) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19 + 21424)) !== 1))) { goto B1031; }
F395::run($l20);
B1031:
namespace\__fill($__bloodpdfEngineM, $l20, 0, 176);
if ((((namespace\__loadI328U($l19 + 20104)) !== 1))) { goto B1038; }
F541::run(($l19 + 20104) & 0xFFFFFFFF);
B1038:
namespace\__fill($__bloodpdfEngineM, ($l19 + 20104) & 0xFFFFFFFF, 0, 472);
$l20 = ($l19 + 21176) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19 + 21176)) !== 1))) { goto B1046; }
F542::run($l20);
B1046:
namespace\__fill($__bloodpdfEngineM, $l20, 0, 248);
$l20 = ($l19 + 20888) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19 + 20888)) !== 1))) { goto B1054; }
F543::run($l20);
B1054:
namespace\__fill($__bloodpdfEngineM, $l20, 0, 288);
$t303 = namespace\__loadI32($l19 + 24304);
$t304 = namespace\__loadI64($l19 + 24312);
$t305 = namespace\__loadI64($l19 + 24320);
F301::run($t303, $t304, $t305);
namespace\__zero24($l19 + 24304);
$t306 = namespace\__loadI32($l19 + 24328);
$t307 = namespace\__loadI64($l19 + 24336);
$t308 = namespace\__loadI64($l19 + 24344);
F301::run($t306, $t307, $t308);
namespace\__zero24($l19 + 24328);
$l20 = ($l19 + 24352) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 24368)) === 0))) { goto B1076; }
namespace\f85((namespace\__loadI6432U($l19 + 24352)));
B1076:
namespace\__zero24($l20);
$l20 = ($l19 + 24376) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 24392)) === 0))) { goto B1087; }
namespace\f85((namespace\__loadI6432U($l19 + 24376)));
B1087:
namespace\__zero24($l20);
$t315 = namespace\__loadI32($l19 + 24400);
$t316 = namespace\__loadI64($l19 + 24408);
$t317 = namespace\__loadI64($l19 + 24416);
F302::run($t315, $t316, $t317);
namespace\__zero24($l19 + 24400);
$t318 = namespace\__loadI32($l19 + 24424);
$t319 = namespace\__loadI64($l19 + 24432);
$t320 = namespace\__loadI64($l19 + 24440);
F303::run($t318, $t319, $t320);
namespace\__zero24($l19 + 24424);
$l20 = ($l19 + 24448) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 24464)) === 0))) { goto B408; }
B409:
namespace\f85((namespace\__loadI32($l19 + 24448)));
B408:
$l61 = 0;
namespace\__zero24($l20);
$t324 = namespace\__loadI32($l19 + 24496);
$t325 = namespace\__loadI64($l19 + 24504);
$t326 = namespace\__loadI64($l19 + 24512);
F304::run($t324, $t325, $t326);
namespace\__zero24($l22);
$l22 = ($l19 + 23816) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l19 + 1280) & 0xFFFFFFFF, $l22, 96);
$l3 = 0;
namespace\__fill($__bloodpdfEngineM, $l22, 0, 96);
F317::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l19 + 1280) & 0xFFFFFFFF, 96);
$t327 = namespace\__loadI328U($l19 + 24792);
$t328 = namespace\__loadI328U($l19 + 24793);
$l18 = ($l19 + 24472) & 0xFFFFFFFF;
F315::run($t327, $t328, $l18);
namespace\__storeI328($l19 + 9704, 0);
$l10 = ($l19 + 24616) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 24624)) === 0))) { goto B1146; }
namespace\__copy($__bloodpdfEngineM, $l56, ($l19 + 22600) & 0xFFFFFFFF, 280);
F381::run($l56);
namespace\__storeI64($l25 + 16, (namespace\__loadI64($l19 + 22544)));
namespace\__storeI64($l25 + 8, (namespace\__loadI64($l19 + 22536)));
namespace\__storeI64($l25, (namespace\__loadI64($l19 + 22528)));
F546::run($l25);
namespace\__copy($__bloodpdfEngineM, $l54, ($l19 + 21600) & 0xFFFFFFFF, 128);
F547::run($l54);
namespace\__copy($__bloodpdfEngineM, $l53, ($l19 + 21728) & 0xFFFFFFFF, 128);
F547::run($l53);
namespace\__copy($__bloodpdfEngineM, $l52, $l2, 128);
F396::run($l52);
namespace\__storeI64($l24 + 24, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l24 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l24, (namespace\__loadI64($l1)));
$l23 = 0;
$l60 = (namespace\__loadI64($l19 + 24264));
if ((($l60 === 0))) { goto B1174; }
F257::run(($l19 + 8) & 0xFFFFFFFF, 96, $l60, 3739929251);
$l61 = (namespace\__loadI64($l19 + 24264));
$l3 = (namespace\__loadI32($l19 + 8));
$l23 = (namespace\__loadI64($l19 + 16));
B1174:
namespace\__storeI64($l19 + 6280, $l23);
namespace\__storeI64($l19 + 6272, 0);
$l20 = 0;
namespace\__storeI32($l19 + 6268, 0);
namespace\__storeI32($l19 + 6264, $l3);
$l3 = (namespace\__loadI32($l19 + 24260));
$l25 = (namespace\__loadI32($l19 + 24256));
$l58 = (namespace\__loadI64($l19 + 24272));
$l57 = $l60;
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === $l23))) { goto B1200; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B1144; }
if ((($l58 !== 0))) { goto B1207; }
namespace\__storeI64($l19 + 6000, 0);
namespace\__storeI64($l19 + 5992, $l57);
$l3 = 0;
namespace\__storeI32($l19 + 5988, 0);
namespace\__storeI32($l19 + 5984, $l25);
F548::run(($l19 + 5984) & 0xFFFFFFFF, $l57, $l57, 3739929251);
$l58 = (namespace\__loadI64($l19 + 6000));
$l25 = (namespace\__loadI32($l19 + 5984));
$l61 = (namespace\__loadI64($l19 + 5992));
$l57 = $l61;
B1207:
$l22 = ($l25 + $l20) & 0xFFFFFFFF;
namespace\__storeI64($l19 + 25096, (namespace\__loadI64($l22 + 16)));
namespace\__storeI64($l19 + 25088, (namespace\__loadI64($l22 + 8)));
namespace\__storeI64($l19 + 25080, (namespace\__loadI64($l22)));
namespace\__storeI64($l22, 0);
namespace\__storeI64($l22 + 8, 0);
namespace\__storeI64($l22 + 16, 0);
if ((!(($l23 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B1143; }
if ((($l58 !== 0))) { goto B1236; }
namespace\__storeI64($l19 + 6000, 0);
namespace\__storeI64($l19 + 5992, $l57);
$l3 = 0;
namespace\__storeI32($l19 + 5988, 0);
namespace\__storeI32($l19 + 5984, $l25);
F548::run(($l19 + 5984) & 0xFFFFFFFF, $l57, $l57, 3739929251);
$l58 = (namespace\__loadI64($l19 + 6000));
$l25 = (namespace\__loadI32($l19 + 5984));
$l61 = (namespace\__loadI64($l19 + 5992));
$l57 = $l61;
B1236:
$l22 = ($l25 + $l20) & 0xFFFFFFFF;
$l24 = ($l22 + 40) & 0xFFFFFFFF;
namespace\__storeI64($l19 + 25072, (namespace\__loadI64($l24)));
$l4 = ($l22 + 32) & 0xFFFFFFFF;
namespace\__storeI64($l19 + 25064, (namespace\__loadI64($l4)));
$l2 = ($l22 + 24) & 0xFFFFFFFF;
namespace\__storeI64($l19 + 25056, (namespace\__loadI64($l2)));
namespace\__storeI64($l2, 0);
namespace\__storeI64($l4, 0);
namespace\__storeI64($l24, 0);
if ((!(($l23 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B1142; }
namespace\__copy($__bloodpdfEngineM, ($l19 + 1280) & 0xFFFFFFFF, $l22, 96);
F404::run(($l19 + 1280) & 0xFFFFFFFF);
$t364 = F68::run(($l19 + 6264) & 0xFFFFFFFF, 96, 3739929251);
namespace\__copy($__bloodpdfEngineM, $t364, ($l19 + 1280) & 0xFFFFFFFF, 96);
if ((($l58 !== 0))) { goto B1272; }
namespace\__storeI64($l19 + 6000, 0);
namespace\__storeI64($l19 + 5992, $l57);
$l3 = 0;
namespace\__storeI32($l19 + 5988, 0);
namespace\__storeI32($l19 + 5984, $l25);
F548::run(($l19 + 5984) & 0xFFFFFFFF, $l57, $l57, 3739929251);
$l58 = (namespace\__loadI64($l19 + 6000));
$l25 = (namespace\__loadI32($l19 + 5984));
$l61 = (namespace\__loadI64($l19 + 5992));
$l57 = $l61;
B1272:
$l22 = ($l25 + $l20) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l22 + 16) & 0xFFFFFFFF))) === 0))) { goto B1289; }
namespace\f85((namespace\__loadI6432U($l22)));
B1289:
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l19 + 25096)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l19 + 25088)));
namespace\__storeI64($l22, (namespace\__loadI64($l19 + 25080)));
$l24 = ($l22 + 24) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l22 + 40) & 0xFFFFFFFF))) === 0))) { goto B1304; }
namespace\f85((namespace\__loadI6432U($l24)));
B1304:
namespace\__storeI64($l24 + 16, (namespace\__loadI64($l19 + 25072)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l19 + 25064)));
namespace\__storeI64($l24, (namespace\__loadI64($l19 + 25056)));
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l20 = ($l20 + 96) & 0xFFFFFFFF;
continue 1;
}
B1200:
namespace\__storeI64($l55, (namespace\__loadI64($l19 + 6264)));
namespace\__storeI64($l55 + 8, (namespace\__loadI64($l19 + 6272)));
namespace\__storeI64($l55 + 16, (namespace\__loadI64($l19 + 6280)));
namespace\__storeI64($l19 + 24272, $l58);
namespace\__storeI64($l19 + 24264, $l61);
namespace\__storeI32($l19 + 24260, $l3);
namespace\__storeI32($l19 + 24256, $l25);
namespace\__copy($__bloodpdfEngineM, $l51, ($l19 + 23304) & 0xFFFFFFFF, 128);
F396::run($l51);
namespace\__storeI64($l50 + 16, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l50 + 8, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l50, (namespace\__loadI64($l10)));
namespace\__storeI64($l10, 0);
namespace\__storeI64($l10 + 8, 0);
namespace\__storeI64($l10 + 16, 0);
namespace\__storeF64($l19 + 1272, $l8);
namespace\__storeF64($l19 + 1264, $l7);
namespace\__storeI328($l19 + 360, 1);
if ((((namespace\__loadI328U($l19 + 9704)) !== 1))) { goto B1346; }
F485::run(($l19 + 9704) & 0xFFFFFFFF);
B1346:
namespace\__copy($__bloodpdfEngineM, ($l19 + 9704) & 0xFFFFFFFF, ($l19 + 360) & 0xFFFFFFFF, 920);
goto B1145;
B1146:
$t389 = namespace\__loadI32($l19 + 24616);
$t390 = namespace\__loadI64($l19 + 24632);
F308::run($t389, 0, $t390);
namespace\__zero24($l10);
B1145:
$l20 = 1;
$l22 = ($l19 + 24520) & 0xFFFFFFFF;
if (($l16 & 1)) { goto B1366; }
if ((((namespace\__loadI64($l19 + 24528)) === 0))) { goto B1365; }
B1366:
$t394 = namespace\__loadI32($l19 + 24232);
$t395 = namespace\__loadI64($l19 + 24240);
$t396 = namespace\__loadI64($l19 + 24248);
F300::run($t394, $t395, $t396);
namespace\__zero24($l9);
namespace\__storeI64($l49, 0);
namespace\__storeI64($l49 + 8, 0);
namespace\__storeI64($l49 + 16, 0);
namespace\__storeI64($l48, 0);
namespace\__storeI64($l48 + 8, 0);
namespace\__storeI64($l48 + 16, 0);
$l24 = 0;
namespace\__storeI3216($l19 + 9696, 0);
F549::run($l47);
namespace\__storeI328($l19 + 6896, 1);
$l23 = (namespace\__loadI64($l19 + 24576));
$l58 = (namespace\__loadI64($l19 + 24600));
namespace\__fill($__bloodpdfEngineM, $l46, 0, 96);
namespace\__fill($__bloodpdfEngineM, $l45, 0, 128);
$l25 = ($l19 + 22600) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l44, $l25, 280);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 280);
namespace\__storeI64($l43 + 16, (namespace\__loadI64($l19 + 22544)));
namespace\__storeI64($l43 + 8, (namespace\__loadI64($l19 + 22536)));
namespace\__storeI64($l43, (namespace\__loadI64($l19 + 22528)));
namespace\__storeI64($l19 + 22528, 0);
namespace\__storeI64($l19 + 22536, 0);
namespace\__storeI64($l19 + 22544, 0);
$l25 = ($l19 + 21600) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l42, $l25, 128);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 21728) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l41, $l25, 128);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 21856) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l40, $l25, 128);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 21984) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l39, $l25, 128);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 22112) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l38, $l25, 128);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 22240) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l37, $l25, 128);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 22368) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l36, $l25, 128);
namespace\__fill($__bloodpdfEngineM, $l25, 0, 128);
namespace\__storeI64($l35 + 16, (namespace\__loadI64($l19 + 22568)));
namespace\__storeI64($l35 + 8, (namespace\__loadI64($l19 + 22560)));
namespace\__storeI64($l35, (namespace\__loadI64($l19 + 22552)));
namespace\__storeI64($l34, (namespace\__loadI64($l1)));
namespace\__storeI64($l34 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l34 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l34 + 24, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l33 + 16, (namespace\__loadI64($l22 + 16)));
namespace\__storeI64($l33 + 8, (namespace\__loadI64($l22 + 8)));
namespace\__storeI64($l33, (namespace\__loadI64($l22)));
namespace\__storeI64($l19 + 22552, 0);
namespace\__storeI64($l19 + 22560, 0);
namespace\__storeI64($l19 + 22568, 0);
namespace\__zero24($l22);
namespace\__storeI64($l32, (namespace\__loadI64($l19 + 24544)));
namespace\__storeI64($l32 + 8, (namespace\__loadI64($l19 + 24552)));
namespace\__storeI64($l32 + 16, (namespace\__loadI64($l19 + 24560)));
namespace\__storeI64($l19 + 24544, 0);
namespace\__storeI64($l19 + 24552, 0);
namespace\__storeI64($l19 + 24560, 0);
namespace\__copy($__bloodpdfEngineM, $l31, ($l19 + 23912) & 0xFFFFFFFF, 96);
$l22 = (namespace\__loadI32($l19 + 24752));
namespace\__copy($__bloodpdfEngineM, $l30, ($l19 + 24008) & 0xFFFFFFFF, 96);
namespace\__storeI6432($l19 + 9684, $l58);
namespace\__storeI6432($l19 + 9680, $l23);
namespace\__storeI32($l19 + 9672, $l22);
namespace\__storeF64($l19 + 9648, $l8);
namespace\__storeF64($l19 + 9640, $l7);
namespace\__storeI328($l19 + 9698, $l28);
namespace\__storeF64($l19 + 9656, $l14);
namespace\__storeI32($l19 + 9692, 0);
namespace\__storeI64($l19 + 9664, 0);
namespace\__storeI32($l19 + 9688, (namespace\__loadI32($l19 + 24764)));
namespace\__storeI32($l19 + 9676, (namespace\__loadI32($l19 + 24756)));
goto B1364;
B1365:
$t418 = namespace\__loadI32($l19 + 22552);
$t419 = namespace\__loadI64($l19 + 22560);
$t420 = namespace\__loadI64($l19 + 22568);
F550::run($t418, $t419, $t420);
namespace\__zero24($l19 + 22552);
$t421 = namespace\__loadI32($l19 + 24520);
$t422 = namespace\__loadI64($l19 + 24528);
$t423 = namespace\__loadI64($l19 + 24536);
F305::run($t421, $t422, $t423);
namespace\__zero24($l22);
$l22 = ($l19 + 24544) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 24560)) === 0))) { goto B1498; }
namespace\f85((namespace\__loadI6432U($l19 + 24544)));
B1498:
namespace\__zero24($l22);
$l24 = 1;
if ((((namespace\__loadI328U($l19 + 24796)) !== 1))) { goto B1509; }
$l22 = ($l19 + 22600) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l19 + 80) & 0xFFFFFFFF, $l22, 280);
$l20 = 0;
namespace\__fill($__bloodpdfEngineM, $l22, 0, 280);
namespace\__storeI64($l19 + 6592, (namespace\__loadI64($l19 + 22544)));
namespace\__storeI64($l19 + 6584, (namespace\__loadI64($l19 + 22536)));
namespace\__storeI64($l19 + 6576, (namespace\__loadI64($l19 + 22528)));
namespace\__storeI64($l19 + 22528, 0);
namespace\__storeI64($l19 + 22536, 0);
namespace\__storeI64($l19 + 22544, 0);
$l22 = ($l19 + 21600) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l19 + 6760) & 0xFFFFFFFF, $l22, 128);
namespace\__fill($__bloodpdfEngineM, $l22, 0, 128);
$l22 = ($l19 + 21728) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l19 + 6632) & 0xFFFFFFFF, $l22, 128);
namespace\__fill($__bloodpdfEngineM, $l22, 0, 128);
$l23 = (namespace\__loadI64($l9));
namespace\__storeI64($l9, 0);
$l58 = (namespace\__loadI64($l9 + 8));
namespace\__storeI64($l9 + 8, 0);
$l57 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l9 + 16, 0);
namespace\__storeI64($l19 + 6624, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l19 + 6616, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l19 + 6608, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l19 + 6600, (namespace\__loadI64($l1)));
namespace\__storeI64($l19 + 6552, $l23);
namespace\__storeI64($l19 + 6560, $l58);
namespace\__storeI64($l19 + 6568, $l57);
goto B1364;
B1509:
$l22 = ($l19 + 22528) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19 + 22544)) === 0))) { goto B1555; }
namespace\f85((namespace\__loadI6432U($l19 + 22528)));
B1555:
namespace\__zero24($l22);
$t442 = namespace\__loadI32($l19 + 24232);
$t443 = namespace\__loadI64($l19 + 24240);
$t444 = namespace\__loadI64($l19 + 24248);
F300::run($t442, $t443, $t444);
namespace\__zero24($l9);
$l20 = 0;
$l24 = 0;
B1364:
namespace\__copy($__bloodpdfEngineM, ($l0 + 5112) & 0xFFFFFFFF, ($l19 + 19976) & 0xFFFFFFFF, 104);
namespace\__storeI64($l0 + 5232, (namespace\__loadI64($l19 + 24296)));
namespace\__storeI64($l0 + 5224, (namespace\__loadI64($l19 + 24288)));
namespace\__storeI64($l0 + 5216, (namespace\__loadI64($l19 + 24280)));
namespace\__storeI64($l19 + 24280, 0);
namespace\__storeI64($l19 + 24288, 0);
namespace\__storeI64($l19 + 24296, 0);
namespace\__copy($__bloodpdfEngineM, ($l0 + 4376) & 0xFFFFFFFF, $l11, 312);
namespace\__fill($__bloodpdfEngineM, $l11, 0, 312);
$l22 = ($l19 + 23128) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l0 + 4936) & 0xFFFFFFFF, $l22, 176);
namespace\__fill($__bloodpdfEngineM, $l22, 0, 176);
namespace\__copy($__bloodpdfEngineM, ($l0 + 4688) & 0xFFFFFFFF, $l17, 248);
namespace\__fill($__bloodpdfEngineM, $l17, 0, 248);
namespace\__storeI64($l0 + 5256, (namespace\__loadI64($l19 + 24224)));
namespace\__storeI64($l0 + 5248, (namespace\__loadI64($l19 + 24216)));
namespace\__storeI64($l0 + 5240, (namespace\__loadI64($l19 + 24208)));
namespace\__storeI64($l0 + 5264, (namespace\__loadI64($l19 + 24256)));
namespace\__storeI64($l0 + 5272, (namespace\__loadI64($l19 + 24264)));
namespace\__storeI64($l0 + 5280, (namespace\__loadI64($l19 + 24272)));
namespace\__storeI64($l0 + 5304, (namespace\__loadI64($l18 + 16)));
namespace\__storeI64($l0 + 5296, (namespace\__loadI64($l18 + 8)));
namespace\__storeI64($l0 + 5288, (namespace\__loadI64($l18)));
namespace\__storeI64($l19 + 24208, 0);
namespace\__storeI64($l19 + 24216, 0);
namespace\__storeI64($l19 + 24224, 0);
namespace\__storeI64($l19 + 24256, 0);
namespace\__storeI64($l19 + 24264, 0);
namespace\__storeI64($l19 + 24272, 0);
namespace\__zero24($l18);
namespace\__storeI64($l0 + 5328, (namespace\__loadI64($l19 + 24584)));
namespace\__storeI64($l0 + 5320, (namespace\__loadI64($l19 + 24576)));
namespace\__storeI64($l0 + 5312, (namespace\__loadI64($l19 + 24568)));
namespace\__zero24($l19 + 24568);
namespace\__storeI64($l0 + 5352, (namespace\__loadI64($l19 + 24608)));
namespace\__storeI64($l0 + 5344, (namespace\__loadI64($l19 + 24600)));
namespace\__storeI64($l0 + 5336, (namespace\__loadI64($l19 + 24592)));
namespace\__zero24($l19 + 24592);
namespace\__storeI328($l0, $l20);
namespace\__copy($__bloodpdfEngineM, ($l0 + 1) & 0xFFFFFFFF, (($l19 + 6888) & 0xFFFFFFFF) | 1, 2815);
namespace\__storeI328($l0 + 3736, $l24);
namespace\__copy($__bloodpdfEngineM, ($l0 + 3737) & 0xFFFFFFFF, ($l19 + 73) & 0xFFFFFFFF, 287);
namespace\__copy($__bloodpdfEngineM, ($l0 + 4024) & 0xFFFFFFFF, ($l19 + 6760) & 0xFFFFFFFF, 128);
namespace\__copy($__bloodpdfEngineM, ($l0 + 4152) & 0xFFFFFFFF, ($l19 + 6632) & 0xFFFFFFFF, 128);
namespace\__storeI64($l0 + 4304, (namespace\__loadI64($l19 + 6624)));
namespace\__storeI64($l0 + 4296, (namespace\__loadI64($l19 + 6616)));
namespace\__storeI64($l0 + 4288, (namespace\__loadI64($l19 + 6608)));
namespace\__storeI64($l0 + 4280, (namespace\__loadI64($l19 + 6600)));
namespace\__storeI64($l0 + 4312, (namespace\__loadI64($l19 + 6576)));
namespace\__storeI64($l0 + 4320, (namespace\__loadI64($l19 + 6584)));
namespace\__storeI64($l0 + 4328, (namespace\__loadI64($l19 + 6592)));
namespace\__storeI64($l0 + 4336, (namespace\__loadI64($l19 + 6552)));
namespace\__storeI64($l0 + 4344, (namespace\__loadI64($l19 + 6560)));
namespace\__storeI64($l0 + 4352, (namespace\__loadI64($l19 + 6568)));
namespace\__storeF64($l0 + 4368, $l8);
namespace\__storeF64($l0 + 4360, $l7);
namespace\__copy($__bloodpdfEngineM, ($l0 + 2816) & 0xFFFFFFFF, ($l19 + 9704) & 0xFFFFFFFF, 920);
F320::run(($l19 + 20104) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l19 + 25104) & 0xFFFFFFFF;
return;
B1144:
namespace\__storeI64($l19 + 24272, $l58);
namespace\__storeI64($l19 + 24264, $l61);
namespace\__storeI32($l19 + 24260, $l3);
namespace\__storeI32($l19 + 24256, $l25);
namespace\f48(1869964625, 14);
namespace\__trap();
B1143:
namespace\__storeI64($l19 + 24272, $l58);
namespace\__storeI64($l19 + 24264, $l61);
namespace\__storeI32($l19 + 24260, $l3);
namespace\__storeI32($l19 + 24256, $l25);
namespace\f48(1869964625, 20);
namespace\__trap();
B1142:
namespace\__storeI64($l19 + 24272, $l58);
namespace\__storeI64($l19 + 24264, $l61);
namespace\__storeI32($l19 + 24260, $l3);
namespace\__storeI32($l19 + 24256, $l25);
namespace\f48(1869964625, 24);
namespace\__trap();
B407:
namespace\f48(1608302233, 440);
namespace\__trap();
}
}
