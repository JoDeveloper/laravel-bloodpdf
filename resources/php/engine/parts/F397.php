<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F397 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l19 = 0;
$l20 = 0;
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
$l59 = 0;
$l60 = 0;
$l19 = ($__bloodpdfEngineG0 - 22000) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l19;
$l20 = 0;
__fill($__bloodpdfEngineM, ($l19 + 18032) & 0xFFFFFFFF, 0, 3672);
__fill($__bloodpdfEngineM, ($l19 + 14184) & 0xFFFFFFFF, 0, 48);
__fill($__bloodpdfEngineM, ($l19 + 13424) & 0xFFFFFFFF, 0, 48);
$t0 = F359::run($l12);
$l12 = $t0;
$t1 = F316::run($l1);
$l21 = $t1;
F444::run(($l19 + 21704) & 0xFFFFFFFF);
$t2 = __loadI32($l2 + 256);
$l22 = ($t2 + 3103) & 0xFFFFFFFF;
$t3 = __loadI64($l2 + 264);
$l23 = $t3;
$t4 = __loadI328U($l19 + 21946);
$l24 = $t4;
$l25 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l23 === 0);
if ($t5) { break 2; }
$t6 = __loadI64((($l22 + 4294966561) & 0xFFFFFFFF));
$l24 = (($t6 === 0)) ? $l24 : 1;
$l23 = __add64($l23, -1);
$t7 = __loadI328U($l22);
$l20 = ((int)(($t7 === 3))) | $l20;
$t8 = __loadI328U((($l22 + 4294967295) & 0xFFFFFFFF));
$l25 = ((int)(($t8 === 2))) | $l25;
$l22 = ($l22 + 3128) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI328($l19 + 21946, $l24);
__copy($__bloodpdfEngineM, ($l19 + 4952) & 0xFFFFFFFF, $l1, 280);
__copy($__bloodpdfEngineM, ($l19 + 5232) & 0xFFFFFFFF, $l4, 96);
__fill($__bloodpdfEngineM, $l4, 0, 80);
__storeI64($l4 + 88, 4194304);
__storeI64($l4 + 80, 32);
F317::run(($l19 + 1280) & 0xFFFFFFFF, ($l19 + 4952) & 0xFFFFFFFF, $l2, ($l19 + 5232) & 0xFFFFFFFF, $l7, $l8);
__copy($__bloodpdfEngineM, ($l19 + 18032) & 0xFFFFFFFF, ($l19 + 1280) & 0xFFFFFFFF, 3672);
__storeI64($l19 + 21056, 0);
__storeI64($l19 + 21064, 0);
$t9 = __loadF64($l9 + 16);
$l26 = $t9;
__storeF64($l19 + 21080, (\floor((__fdiv((__fdiv($l26, $l12)), (0.75))))) * (0.75));
$t10 = __loadF64($l9 + 8);
$l27 = $t10;
__storeF64($l19 + 21072, (\floor((__fdiv((__fdiv($l27, $l12)), (0.75))))) * (0.75));
do {
$t11 = (($l25 & 1) === 0);
if ($t11) { break 1; }
F346::run(($l19 + 21376) & 0xFFFFFFFF, 1052960, 0, 64, 0);
} while (false);
do {
$t12 = (($l20 & 1) === 0);
if ($t12) { break 1; }
F346::run(($l19 + 21376) & 0xFFFFFFFF, 1052798, 0, 61, 0);
} while (false);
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
$t13 = __loadI64($l19 + 18296);
$l57 = $t13;
$l58 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l58 === $l57);
if ($t14) { break 2; }
do {
$t15 = __loadI32($l19 + 18288);
$l20 = ($t15 + (__mul32((($l58 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
$t16 = __loadI64((($l20 + 1296) & 0xFFFFFFFF));
$l23 = $t16;
$t17 = __loadI64((($l20 + 1288) & 0xFFFFFFFF));
$t18 = (((($l23 < -6917529027641081856)) ? ((__shru64($l23, 56)) & 31) : $t17) === 0);
if ($t18) { break 1; }
__storeI64($l19 + 18024, 0);
__storeI64($l19 + 18016, 26);
__storeI32($l19 + 18012, 0);
__storeI32($l19 + 18008, 1092063);
F193::run(($l20 + 1280) & 0xFFFFFFFF, ($l19 + 18008) & 0xFFFFFFFF);
$t19 = __loadI32($l19 + 18008);
$t20 = __loadI32($l19 + 18012);
$t21 = __loadI64($l19 + 18016);
$t22 = __loadI64($l19 + 18024);
F492::run(($l19 + 18032) & 0xFFFFFFFF, $t19, $t20, $t21, $t22);
} while (false);
$l58 = __add64($l58, 1);
$t23 = __loadI328U($l20 + 3036);
$t24 = (($t23 & 6) === 2);
if ($t24) { continue 1; }
$t25 = __loadI64($l20 + 1336);
$l23 = $t25;
$l22 = 24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t26 = ($l23 === 0);
if ($t26) { continue 2; }
do {
$t27 = __loadI32($l20 + 1328);
$t28 = F344::run(($t27 + $l22) & 0xFFFFFFFF, 1218480);
$t29 = (($t28 & 1) === 0);
if ($t29) { break 1; }
F492::run(($l19 + 18032) & 0xFFFFFFFF, 1056791, 0, 47, 0);
} while (false);
$l23 = __add64($l23, -1);
$l22 = ($l22 + 80) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$l17 = ($l19 + 19784) & 0xFFFFFFFF;
F445::run($l17);
__copy($__bloodpdfEngineM, $l17, ($l19 + 21704) & 0xFFFFFFFF, 248);
$t30 = __loadI328U($l9);
__storeI328($l19 + 21691, $t30);
$t31 = __loadI32($l19 + 21136);
$t32 = __loadI64($l19 + 21144);
$t33 = __loadI64($l19 + 21152);
F322::run($t31, $t32, $t33);
__storeI328($l19 + 21698, $l29);
$t34 = __loadI64($l10 + 16);
__storeI64($l19 + 21152, $t34);
$t35 = __loadI64($l10 + 8);
__storeI64($l19 + 21144, $t35);
$t36 = __loadI64($l10);
__storeI64($l19 + 21136, $t36);
$t37 = __loadI32($l19 + 21400);
$t38 = __loadI64($l19 + 21408);
$t39 = __loadI64($l19 + 21416);
F326::run($t37, $t38, $t39);
__storeI328($l19 + 21695, $l28);
__storeI328($l19 + 21692, ($l13 & ($l11 ^ 4294967295)) & 1);
__storeF64($l19 + 21568, $l14);
$t40 = __loadI64($l18 + 16);
__storeI64($l19 + 21416, $t40);
$t41 = __loadI64($l18 + 8);
__storeI64($l19 + 21408, $t41);
$t42 = __loadI64($l18);
__storeI64($l19 + 21400, $t42);
$l2 = ($l19 + 20336) & 0xFFFFFFFF;
F319::run($l2);
__copy($__bloodpdfEngineM, $l2, $l15, 128);
F493::run(($l19 + 17904) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF, $l3, $l21, $l5, $l6);
F321::run(($l19 + 56) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF, $l3, $l21, ($l19 + 17904) & 0xFFFFFFFF);
$l22 = ($l19 + 21400) & 0xFFFFFFFF;
$l9 = ($l19 + 21136) & 0xFFFFFFFF;
$t43 = __loadI64($l19 + 56);
$l23 = $t43;
$t44 = F494::run(($l19 + 17904) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF);
$l6 = $t44;
do {
do {
do {
$l20 = (int)(($l5 > (0.0)));
$t45 = ($l20 === 0);
if ($t45) { break 1; }
$t46 = ($l6 > ($l5 + (0.01171875)));
if ($t46) { break 2; }
} while (false);
$t47 = ($l20 === 0);
if ($t47) { break 2; }
$t48 = (((int)(($l27 > (0.0)))) === 0);
if ($t48) { break 2; }
$t49 = F495::run(($l19 + 17904) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF, $l27, $l5, 0);
$l5 = $t49;
$t50 = (((int)(($l5 < (1.0)))) === 0);
if ($t50) { break 2; }
$l12 = $l12 * $l5;
break 2;
} while (false);
$t51 = F152::run(0.6666666666666666, __fdiv($l5, $l6));
$l5 = $t51;
$l20 = ((($l19 + 18032) & 0xFFFFFFFF) + 1472) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l19 + 4952) & 0xFFFFFFFF, $l20, 280);
__fill($__bloodpdfEngineM, $l20, 0, 280);
__copy($__bloodpdfEngineM, ($l19 + 1280) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF, 1472);
__fill($__bloodpdfEngineM, ($l19 + 18032) & 0xFFFFFFFF, 0, 1472);
$l20 = ($l19 + 20720) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l19 + 5232) & 0xFFFFFFFF, $l20, 96);
__fill($__bloodpdfEngineM, $l20, 0, 96);
F317::run(($l19 + 14232) & 0xFFFFFFFF, ($l19 + 4952) & 0xFFFFFFFF, ($l19 + 1280) & 0xFFFFFFFF, ($l19 + 5232) & 0xFFFFFFFF, $l7, $l8);
__storeI64($l19 + 17256, 0);
__storeI64($l19 + 17264, 0);
__storeI328($l19 + 17890, 1);
$l12 = $l12 * $l5;
$l5 = __fdiv($l26, $l12);
__storeF64($l19 + 17280, (\floor((__fdiv($l5, (0.75))))) * (0.75));
$l6 = __fdiv($l27, $l12);
__storeF64($l19 + 17272, (\floor((__fdiv($l6, (0.75))))) * (0.75));
$t52 = __loadI328U($l19 + 21692);
__storeI328($l19 + 17892, $t52);
$t53 = __loadI328U($l19 + 21695);
__storeI328($l19 + 17895, $t53);
$t54 = __loadI328U($l19 + 20026);
__storeI328($l19 + 16226, $t54);
$t55 = __loadI64($l9);
$l23 = $t55;
__storeI64($l9, 0);
$t56 = __loadI64($l9 + 8);
$l58 = $t56;
__storeI64($l9 + 8, 0);
$t57 = __loadI64($l9 + 16);
$l57 = $t57;
__storeI64($l9 + 16, 0);
__storeI64($l19 + 1296, $l57);
__storeI64($l19 + 1288, $l58);
__storeI64($l19 + 1280, $l23);
$t58 = __loadI32($l19 + 17336);
$t59 = __loadI64($l19 + 17344);
$t60 = __loadI64($l19 + 17352);
F322::run($t58, $t59, $t60);
$t61 = __loadI64($l19 + 1296);
__storeI64($l19 + 17352, $t61);
$t62 = __loadI64($l19 + 1288);
__storeI64($l19 + 17344, $t62);
$t63 = __loadI64($l19 + 1280);
__storeI64($l19 + 17336, $t63);
__storeI328($l19 + 17898, $l29);
$t64 = __loadI64($l22);
$l23 = $t64;
__storeI64($l22, 0);
$t65 = __loadI64($l22 + 8);
$l58 = $t65;
__storeI64($l22 + 8, 0);
$t66 = __loadI64($l22 + 16);
$l57 = $t66;
__storeI64($l22 + 16, 0);
__storeI64($l19 + 1296, $l57);
__storeI64($l19 + 1288, $l58);
__storeI64($l19 + 1280, $l23);
$t67 = __loadI32($l19 + 17600);
$t68 = __loadI64($l19 + 17608);
$t69 = __loadI64($l19 + 17616);
F326::run($t67, $t68, $t69);
$t70 = __loadI64($l19 + 1296);
__storeI64($l19 + 17616, $t70);
$t71 = __loadI64($l19 + 1288);
__storeI64($l19 + 17608, $t71);
$t72 = __loadI64($l19 + 1280);
__storeI64($l19 + 17600, $t72);
$t73 = __loadI64($l19 + 21160);
$l23 = $t73;
__storeI64($l19 + 21160, 0);
$t74 = __loadI64($l19 + 21168);
$l58 = $t74;
__storeI64($l19 + 21168, 0);
$t75 = __loadI64($l19 + 21176);
$l57 = $t75;
__storeI64($l19 + 21176, 0);
__storeI64($l19 + 1296, $l57);
__storeI64($l19 + 1288, $l58);
__storeI64($l19 + 1280, $l23);
$t76 = __loadI32($l19 + 17360);
$t77 = __loadI64($l19 + 17368);
$t78 = __loadI64($l19 + 17376);
F318::run($t76, $t77, $t78);
$t79 = __loadI64($l19 + 1296);
__storeI64($l19 + 17376, $t79);
$t80 = __loadI64($l19 + 1288);
__storeI64($l19 + 17368, $t80);
$t81 = __loadI64($l19 + 1280);
__storeI64($l19 + 17360, $t81);
$l20 = ((($l19 + 18032) & 0xFFFFFFFF) + 2176) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l19 + 1280) & 0xFFFFFFFF, $l20, 128);
__fill($__bloodpdfEngineM, $l20, 0, 128);
$l20 = ((($l19 + 14232) & 0xFFFFFFFF) + 2176) & 0xFFFFFFFF;
F319::run($l20);
__copy($__bloodpdfEngineM, $l20, ($l19 + 1280) & 0xFFFFFFFF, 128);
$t82 = __loadI64($l19 + 21376);
$l23 = $t82;
__storeI64($l19 + 21376, 0);
$t83 = __loadI64($l19 + 21384);
$l58 = $t83;
__storeI64($l19 + 21384, 0);
$t84 = __loadI64($l19 + 21392);
$l57 = $t84;
__storeI64($l19 + 21392, 0);
__storeI64($l19 + 1296, $l57);
__storeI64($l19 + 1288, $l58);
__storeI64($l19 + 1280, $l23);
$t85 = __loadI32($l19 + 17576);
$t86 = __loadI64($l19 + 17584);
$t87 = __loadI64($l19 + 17592);
F347::run($t85, $t86, $t87);
$t88 = __loadI64($l19 + 1296);
__storeI64($l19 + 17592, $t88);
$t89 = __loadI64($l19 + 1288);
__storeI64($l19 + 17584, $t89);
$t90 = __loadI64($l19 + 1280);
__storeI64($l19 + 17576, $t90);
__copy($__bloodpdfEngineM, ($l19 + 1280) & 0xFFFFFFFF, $l2, 128);
__fill($__bloodpdfEngineM, $l2, 0, 128);
$l20 = ($l19 + 16536) & 0xFFFFFFFF;
F319::run($l20);
__copy($__bloodpdfEngineM, $l20, ($l19 + 1280) & 0xFFFFFFFF, 128);
$t91 = __loadF64($l19 + 21568);
__storeF64($l19 + 17768, $t91);
F342::run(($l19 + 18032) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l19 + 18032) & 0xFFFFFFFF, ($l19 + 14232) & 0xFFFFFFFF, 3672);
$l6 = (\ceil((($l6 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
F493::run(($l19 + 1280) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF, $l3, $l21, $l6, (\ceil((($l5 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75));
$t92 = __loadI32($l19 + 17936);
$t93 = __loadI64($l19 + 17944);
$t94 = __loadI64($l19 + 17952);
F476::run($t92, $t93, $t94);
__copy($__bloodpdfEngineM, ($l19 + 17904) & 0xFFFFFFFF, ($l19 + 1280) & 0xFFFFFFFF, 104);
F321::run(($l19 + 40) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF, $l3, $l21, ($l19 + 17904) & 0xFFFFFFFF);
$t95 = __loadI64($l19 + 40);
$l23 = $t95;
$t96 = F494::run(($l19 + 17904) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF);
$l5 = $t96;
$t97 = (((int)(($l5 > ($l6 + (0.01171875))))) === 0);
if ($t97) { break 1; }
$t98 = (((int)((($l12 * $l5) > (((\ceil((($l27 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75)) + (0.01171875))))) === 0);
if ($t98) { break 1; }
F346::run(($l19 + 21376) & 0xFFFFFFFF, 1051573, 0, 62, 0);
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t99 = ($l12 == (1.0));
if ($t99) { break 1; }
$t100 = F147::run(($l19 + 17904) & 0xFFFFFFFF, ($l19 + 21112) & 0xFFFFFFFF);
$l58 = $t100;
$t101 = __loadI64($l19 + 21120);
$l57 = $t101;
$t102 = !__ltu64($l58, $l57);
if ($t102) { break 2; }
$t103 = __loadI32($l19 + 21112);
$l20 = $t103;
do {
$t104 = __loadI64($l19 + 21128);
$t105 = ($t104 !== 0);
if ($t105) { break 1; }
__storeI64($l19 + 1296, 0);
__storeI64($l19 + 1288, $l57);
__storeI32($l19 + 1284, 0);
__storeI32($l19 + 1280, $l20);
F148::run(($l19 + 1280) & 0xFFFFFFFF, $l57, $l57, 3216604467);
__storeI32($l19 + 21116, 0);
$t106 = __loadI64($l19 + 1296);
__storeI64($l19 + 21128, $t106);
$t107 = __loadI64($l19 + 1288);
__storeI64($l19 + 21120, $t107);
$t108 = __loadI32($l19 + 1280);
$l20 = $t108;
__storeI32($l19 + 21112, $l20);
} while (false);
__storeF64((((($l20 + (__mul32((($l58 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 552) & 0xFFFFFFFF), $l12);
} while (false);
do {
$t109 = (($l23 & 255) !== 1);
if ($t109) { break 1; }
$l23 = __shru64($l23, 32);
break 4;
} while (false);
F485::run(($l19 + 24) & 0xFFFFFFFF, ($l19 + 19504) & 0xFFFFFFFF, $l21);
$t110 = __loadI64($l19 + 24);
$l23 = $t110;
$t111 = (($l23 & 255) === 1);
if ($t111) { break 2; }
break 4;
} while (false);
F48::run(1608302233, 412);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l23 = __shru64($l23, 32);
$t112 = __loadI64($l19 + 19656);
$t113 = !__ltu64($l23, $t112);
if ($t113) { break 13; }
$t114 = __loadI32($l19 + 19648);
$t115 = __loadI328U((((($t114 + (__mul32((($l23 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t116 = $t115;
if ($t116) { break 2; }
} while (false);
$l20 = 0;
do {
$t117 = __loadI64($l19 + 19456);
$t118 = !__ltu64($l23, $t117);
if ($t118) { break 1; }
$t119 = __loadI32($l19 + 19448);
$t120 = __loadI32((($t119 + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l20 = $t120;
} while (false);
$t121 = __loadI64($l19 + 18296);
$t122 = !__ltu64($l20, $t121);
if ($t122) { break 2; }
$t123 = __loadI32($l19 + 18288);
$t124 = F496::run(($t123 + (__mul32($l20, 3128))) & 0xFFFFFFFF);
$t125 = (($t124 & 1) === 0);
if ($t125) { break 1; }
$l21 = ($l19 + 21112) & 0xFFFFFFFF;
$t126 = F147::run(($l19 + 17904) & 0xFFFFFFFF, $l21);
$l23 = $t126;
$t127 = __loadI64($l19 + 21120);
$l58 = $t127;
$t128 = !__ltu64($l23, $l58);
if ($t128) { break 3; }
$t129 = __loadI32($l19 + 21112);
$l18 = $t129;
do {
$t130 = __loadI64($l19 + 21128);
$t131 = ($t130 !== 0);
if ($t131) { break 1; }
__storeI64($l19 + 1296, 0);
__storeI64($l19 + 1288, $l58);
__storeI32($l19 + 1284, 0);
__storeI32($l19 + 1280, $l18);
F148::run(($l19 + 1280) & 0xFFFFFFFF, $l58, $l58, 3216604467);
__storeI32($l19 + 21116, 0);
$t132 = __loadI64($l19 + 1296);
__storeI64($l19 + 21128, $t132);
$t133 = __loadI64($l19 + 1288);
__storeI64($l19 + 21120, $t133);
$t134 = __loadI32($l19 + 1280);
$l18 = $t134;
__storeI32($l19 + 21112, $l18);
} while (false);
$l11 = ($l23 & 0xFFFFFFFF);
__storeI32((((($l18 + (__mul32($l11, 696))) & 0xFFFFFFFF) + 676) & 0xFFFFFFFF), $l20);
$t135 = __loadF64($l19 + 21080);
$l12 = $t135;
$t136 = __loadF64($l19 + 21072);
$l5 = $t136;
__fill($__bloodpdfEngineM, ($l19 + 5424) & 0xFFFFFFFF, 0, 96);
F497::run(($l19 + 14184) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF, $l3, $l20, $l5, $l12, ($l19 + 5424) & 0xFFFFFFFF);
$t137 = __loadI32($l19 + 14188);
$l3 = $t137;
$t138 = __loadI32($l19 + 14184);
$l20 = $t138;
__storeI64($l19 + 14184, 0);
$t139 = __loadI64($l19 + 14192);
$l58 = $t139;
__storeI64($l19 + 14192, 0);
$t140 = __loadI64($l19 + 14200);
$l57 = $t140;
__storeI64($l19 + 14200, 0);
$t141 = __loadI32($l19 + 14220);
$l18 = $t141;
$t142 = __loadI64($l19 + 14212);
$l59 = $t142;
__storeI64($l19 + 14216, 0);
$t143 = __loadI32($l19 + 14208);
$l10 = $t143;
__storeI64($l19 + 14208, 0);
__storeI64($l19 + 14168, $l59);
__storeI32($l19 + 14176, $l18);
$t144 = __loadI64($l19 + 14224);
$l59 = $t144;
__storeI64($l19 + 14224, 0);
do {
$t145 = ($l58 === 0);
if ($t145) { break 1; }
F484::run(($l19 + 13472) & 0xFFFFFFFF);
$t146 = __loadI32($l19 + 13664);
$t147 = __loadI64($l19 + 13672);
$t148 = __loadI64($l19 + 13680);
F498::run($t146, $t147, $t148);
__storeI64($l19 + 13680, $l57);
__storeI64($l19 + 13672, $l58);
__storeI32($l19 + 13668, $l3);
__storeI32($l19 + 13664, $l20);
do {
$t149 = __loadI64($l19 + 13704);
$t150 = ($t149 === 0);
if ($t150) { break 1; }
$t151 = __loadI6432U($l19 + 13688);
F85::run($t151);
} while (false);
__storeI32($l19 + 13688, $l10);
$t152 = __loadI64($l19 + 14168);
__storeI64($l19 + 13692, $t152);
$t153 = __loadI32($l19 + 14176);
__storeI32($l19 + 13700, $t153);
__storeI64($l19 + 13704, $l59);
$t154 = __loadI64($l19 + 21120);
$l58 = $t154;
$t155 = F74::run($l21, 696, 3216604467);
__copy($__bloodpdfEngineM, $t155, ($l19 + 13472) & 0xFFFFFFFF, 696);
$t156 = __loadI64($l19 + 21120);
$t157 = !__ltu64($l23, $t156);
if ($t157) { break 5; }
$t158 = __loadI32($l19 + 21112);
__storeI6432((((($t158 + (__mul32($l11, 696))) & 0xFFFFFFFF) + 680) & 0xFFFFFFFF), $l58);
break 10;
} while (false);
do {
$t159 = ($l59 === 0);
if ($t159) { break 1; }
F85::run($l10);
} while (false);
F498::run($l20, 0, $l57);
break 9;
} while (false);
$t160 = __loadI64($l19 + 18296);
$t161 = __loadI32($l19 + 17988);
$l20 = $t161;
$t162 = !__ltu64($l20, $t160);
if ($t162) { break 4; }
do {
do {
do {
$t163 = __loadI32($l19 + 18288);
$t164 = F496::run(($t163 + (__mul32($l20, 3128))) & 0xFFFFFFFF);
$t165 = (($t164 & 1) === 0);
if ($t165) { break 1; }
$l11 = ($l19 + 21112) & 0xFFFFFFFF;
$t166 = F147::run(($l19 + 17904) & 0xFFFFFFFF, $l11);
$l23 = $t166;
$t167 = __loadI64($l19 + 21120);
$l58 = $t167;
$t168 = !__ltu64($l23, $l58);
if ($t168) { break 8; }
$t169 = __loadI32($l19 + 21112);
$l10 = $t169;
do {
$t170 = __loadI64($l19 + 21128);
$t171 = ($t170 !== 0);
if ($t171) { break 1; }
__storeI64($l19 + 1296, 0);
__storeI64($l19 + 1288, $l58);
__storeI32($l19 + 1284, 0);
__storeI32($l19 + 1280, $l10);
F148::run(($l19 + 1280) & 0xFFFFFFFF, $l58, $l58, 3216604467);
__storeI32($l19 + 21116, 0);
$t172 = __loadI64($l19 + 1296);
__storeI64($l19 + 21128, $t172);
$t173 = __loadI64($l19 + 1288);
__storeI64($l19 + 21120, $t173);
$t174 = __loadI32($l19 + 1280);
$l10 = $t174;
__storeI32($l19 + 21112, $l10);
} while (false);
$l18 = ($l23 & 0xFFFFFFFF);
__storeI32((((($l10 + (__mul32($l18, 696))) & 0xFFFFFFFF) + 676) & 0xFFFFFFFF), $l20);
$t175 = __loadF64($l19 + 21080);
$l12 = $t175;
$t176 = __loadF64($l19 + 21072);
$l5 = $t176;
__fill($__bloodpdfEngineM, ($l19 + 5328) & 0xFFFFFFFF, 0, 96);
F497::run(($l19 + 13424) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF, $l3, $l20, $l5, $l12, ($l19 + 5328) & 0xFFFFFFFF);
$t177 = __loadI32($l19 + 13428);
$l29 = $t177;
$t178 = __loadI32($l19 + 13424);
$l10 = $t178;
__storeI64($l19 + 13424, 0);
$t179 = __loadI64($l19 + 13432);
$l58 = $t179;
__storeI64($l19 + 13432, 0);
$t180 = __loadI64($l19 + 13440);
$l57 = $t180;
__storeI64($l19 + 13440, 0);
$t181 = __loadI32($l19 + 13460);
$l3 = $t181;
$t182 = __loadI64($l19 + 13452);
$l59 = $t182;
__storeI64($l19 + 13456, 0);
$t183 = __loadI32($l19 + 13448);
$l21 = $t183;
__storeI64($l19 + 13448, 0);
__storeI64($l19 + 13408, $l59);
__storeI32($l19 + 13416, $l3);
$t184 = __loadI64($l19 + 13464);
$l59 = $t184;
__storeI64($l19 + 13464, 0);
$t185 = ($l58 === 0);
if ($t185) { break 2; }
F484::run(($l19 + 12712) & 0xFFFFFFFF);
$t186 = __loadI32($l19 + 12904);
$t187 = __loadI64($l19 + 12912);
$t188 = __loadI64($l19 + 12920);
F498::run($t186, $t187, $t188);
__storeI64($l19 + 12920, $l57);
__storeI64($l19 + 12912, $l58);
__storeI32($l19 + 12908, $l29);
__storeI32($l19 + 12904, $l10);
do {
$t189 = __loadI64($l19 + 12944);
$t190 = ($t189 === 0);
if ($t190) { break 1; }
$t191 = __loadI6432U($l19 + 12928);
F85::run($t191);
} while (false);
__storeI32($l19 + 12928, $l21);
$t192 = __loadI64($l19 + 13408);
__storeI64($l19 + 12932, $t192);
$t193 = __loadI32($l19 + 13416);
__storeI32($l19 + 12940, $t193);
__storeI64($l19 + 12944, $l59);
$t194 = __loadI64($l19 + 21120);
$l58 = $t194;
$t195 = F74::run($l11, 696, 3216604467);
__copy($__bloodpdfEngineM, $t195, ($l19 + 12712) & 0xFFFFFFFF, 696);
$t196 = __loadI64($l19 + 21120);
$t197 = !__ltu64($l23, $t196);
if ($t197) { break 9; }
$t198 = __loadI32($l19 + 21112);
__storeI6432((((($t198 + (__mul32($l18, 696))) & 0xFFFFFFFF) + 680) & 0xFFFFFFFF), $l58);
break 3;
} while (false);
$l20 = ($l19 + 21088) & 0xFFFFFFFF;
do {
$t199 = __loadI64($l19 + 21104);
$t200 = ($t199 === 0);
if ($t200) { break 1; }
$t201 = __loadI6432U($l19 + 21088);
F85::run($t201);
} while (false);
__storeI64($l20 + 16, 0);
__storeI64($l20 + 8, 0);
__storeI64($l20, 0);
$l20 = ($l19 + 18344) & 0xFFFFFFFF;
do {
$t202 = __loadI328U($l19 + 18344);
$t203 = ($t202 !== 1);
if ($t203) { break 1; }
F499::run($l20);
} while (false);
__fill($__bloodpdfEngineM, $l20, 0, 176);
$t204 = __loadI32($l19 + 21208);
$t205 = __loadI64($l19 + 21216);
$t206 = __loadI64($l19 + 21224);
F323::run($t204, $t205, $t206);
__storeI64($l19 + 21224, 0);
__storeI64($l19 + 21216, 0);
__storeI64($l19 + 21208, 0);
$t207 = __loadI32($l19 + 21232);
$t208 = __loadI64($l19 + 21240);
$t209 = __loadI64($l19 + 21248);
F323::run($t207, $t208, $t209);
__storeI64($l19 + 21248, 0);
__storeI64($l19 + 21240, 0);
__storeI64($l19 + 21232, 0);
$l20 = ($l19 + 21256) & 0xFFFFFFFF;
do {
$t210 = __loadI64($l19 + 21272);
$t211 = ($t210 === 0);
if ($t211) { break 1; }
$t212 = __loadI6432U($l19 + 21256);
F85::run($t212);
} while (false);
__storeI64($l20 + 16, 0);
__storeI64($l20 + 8, 0);
__storeI64($l20, 0);
$l20 = ($l19 + 21280) & 0xFFFFFFFF;
do {
$t213 = __loadI64($l19 + 21296);
$t214 = ($t213 === 0);
if ($t214) { break 1; }
$t215 = __loadI6432U($l19 + 21280);
F85::run($t215);
} while (false);
__storeI64($l20 + 16, 0);
__storeI64($l20 + 8, 0);
__storeI64($l20, 0);
$t216 = __loadI32($l19 + 21304);
$t217 = __loadI64($l19 + 21312);
$t218 = __loadI64($l19 + 21320);
F324::run($t216, $t217, $t218);
__storeI64($l19 + 21320, 0);
__storeI64($l19 + 21312, 0);
__storeI64($l19 + 21304, 0);
$t219 = __loadI32($l19 + 21328);
$t220 = __loadI64($l19 + 21336);
$t221 = __loadI64($l19 + 21344);
F325::run($t219, $t220, $t221);
__storeI64($l19 + 21344, 0);
__storeI64($l19 + 21336, 0);
__storeI64($l19 + 21328, 0);
$l20 = ($l19 + 21352) & 0xFFFFFFFF;
$t222 = __loadI64($l19 + 21368);
$t223 = (((int)(($t222 === 0))) === 0);
if ($t223) { break 11; }
break 12;
} while (false);
do {
$t224 = ($l59 === 0);
if ($t224) { break 1; }
F85::run($l21);
} while (false);
F498::run($l10, 0, $l57);
} while (false);
F500::run(($l19 + 9584) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF, $l20);
__storeI32($l19 + 12608, 0);
do {
$t225 = __loadI328U($l19 + 10184);
$t226 = ($t225 !== 1);
if ($t226) { break 1; }
F136::run(($l19 + 10184) & 0xFFFFFFFF);
} while (false);
__storeI328($l19 + 10184, 0);
do {
$t227 = __loadI328U($l19 + 9760);
$t228 = ($t227 !== 1);
if ($t228) { break 1; }
F137::run(($l19 + 9760) & 0xFFFFFFFF);
} while (false);
__storeI328($l19 + 9760, 0);
do {
$t229 = __loadI328U($l19 + 10600);
$t230 = ($t229 !== 1);
if ($t230) { break 1; }
F501::run(($l19 + 10600) & 0xFFFFFFFF);
} while (false);
__storeI328($l19 + 10600, 0);
do {
$t231 = __loadI64($l19 + 12104);
$t232 = ($t231 < 1);
if ($t232) { break 1; }
F64::run(($l19 + 12088) & 0xFFFFFFFF);
} while (false);
__storeI64($l19 + 12092, 0);
__storeI32($l19 + 12088, 1097345);
__storeI64($l19 + 12100, 0);
__storeI32($l19 + 12108, 0);
$t233 = __loadI32($l19 + 12112);
$t234 = __loadI64($l19 + 12120);
$t235 = __loadI64($l19 + 12128);
F138::run($t233, $t234, $t235);
__storeI64($l19 + 12128, 0);
__storeI64($l19 + 12120, 0);
__storeI64($l19 + 12112, 0);
$t236 = F139::run(($l19 + 18032) & 0xFFFFFFFF, ($l19 + 9584) & 0xFFFFFFFF);
__storeI32($l19 + 17988, $t236);
$t237 = __loadI64($l19 + 21120);
$l58 = $t237;
$t238 = !__ltu64($l23, $l58);
if ($t238) { break 7; }
$t239 = __loadI32($l19 + 21112);
$l20 = $t239;
do {
$t240 = __loadI64($l19 + 21128);
$t241 = ($t240 !== 0);
if ($t241) { break 1; }
__storeI64($l19 + 1296, 0);
__storeI64($l19 + 1288, $l58);
__storeI32($l19 + 1284, 0);
__storeI32($l19 + 1280, $l20);
F148::run(($l19 + 1280) & 0xFFFFFFFF, $l58, $l58, 3216604467);
__storeI32($l19 + 21116, 0);
$t242 = __loadI64($l19 + 1296);
__storeI64($l19 + 21128, $t242);
$t243 = __loadI64($l19 + 1288);
__storeI64($l19 + 21120, $t243);
$t244 = __loadI32($l19 + 1280);
$l20 = $t244;
__storeI32($l19 + 21112, $l20);
} while (false);
$l18 = __mul32($l18, 696);
$l20 = ($l20 + $l18) & 0xFFFFFFFF;
$l10 = ($l20 + 192) & 0xFFFFFFFF;
$t245 = __loadI32($l10);
$l3 = ($l20 + 200) & 0xFFFFFFFF;
$t246 = __loadI64($l3);
$l20 = ($l20 + 208) & 0xFFFFFFFF;
$t247 = __loadI64($l20);
F498::run($t245, $t246, $t247);
__storeI64($l20, 0);
__storeI64($l3, 0);
__storeI64($l10, 0);
$t248 = __loadI32($l19 + 21112);
$l18 = ($t248 + $l18) & 0xFFFFFFFF;
$l20 = ($l18 + 216) & 0xFFFFFFFF;
do {
$t249 = __loadI64((($l18 + 232) & 0xFFFFFFFF));
$t250 = ($t249 === 0);
if ($t250) { break 1; }
$t251 = __loadI6432U($l20);
F85::run($t251);
} while (false);
__storeI64($l20 + 16, 0);
__storeI64($l20 + 8, 0);
__storeI64($l20, 0);
$l20 = ($l19 + 21088) & 0xFFFFFFFF;
do {
$t252 = __loadI64($l19 + 21104);
$t253 = ($t252 === 0);
if ($t253) { break 1; }
$t254 = __loadI6432U($l19 + 21088);
F85::run($t254);
} while (false);
__storeI64($l20 + 16, 0);
__storeI64($l20 + 8, 0);
__storeI64($l20, 0);
$l20 = ($l19 + 18344) & 0xFFFFFFFF;
do {
$t255 = __loadI328U($l19 + 18344);
$t256 = ($t255 !== 1);
if ($t256) { break 1; }
F499::run($l20);
} while (false);
__fill($__bloodpdfEngineM, $l20, 0, 176);
$t257 = __loadI32($l19 + 21208);
$t258 = __loadI64($l19 + 21216);
$t259 = __loadI64($l19 + 21224);
F323::run($t257, $t258, $t259);
__storeI64($l19 + 21224, 0);
__storeI64($l19 + 21216, 0);
__storeI64($l19 + 21208, 0);
$t260 = __loadI32($l19 + 21232);
$t261 = __loadI64($l19 + 21240);
$t262 = __loadI64($l19 + 21248);
F323::run($t260, $t261, $t262);
__storeI64($l19 + 21248, 0);
__storeI64($l19 + 21240, 0);
__storeI64($l19 + 21232, 0);
$l20 = ($l19 + 21256) & 0xFFFFFFFF;
do {
$t263 = __loadI64($l19 + 21272);
$t264 = ($t263 === 0);
if ($t264) { break 1; }
$t265 = __loadI6432U($l19 + 21256);
F85::run($t265);
} while (false);
__storeI64($l20 + 16, 0);
__storeI64($l20 + 8, 0);
__storeI64($l20, 0);
$l20 = ($l19 + 21280) & 0xFFFFFFFF;
do {
$t266 = __loadI64($l19 + 21296);
$t267 = ($t266 === 0);
if ($t267) { break 1; }
$t268 = __loadI6432U($l19 + 21280);
F85::run($t268);
} while (false);
__storeI64($l20 + 16, 0);
__storeI64($l20 + 8, 0);
__storeI64($l20, 0);
$t269 = __loadI32($l19 + 21304);
$t270 = __loadI64($l19 + 21312);
$t271 = __loadI64($l19 + 21320);
F324::run($t269, $t270, $t271);
__storeI64($l19 + 21320, 0);
__storeI64($l19 + 21312, 0);
__storeI64($l19 + 21304, 0);
$t272 = __loadI32($l19 + 21328);
$t273 = __loadI64($l19 + 21336);
$t274 = __loadI64($l19 + 21344);
F325::run($t272, $t273, $t274);
__storeI64($l19 + 21344, 0);
__storeI64($l19 + 21336, 0);
__storeI64($l19 + 21328, 0);
$l20 = ($l19 + 21352) & 0xFFFFFFFF;
$t275 = __loadI64($l19 + 21368);
$t276 = ($t275 === 0);
if ($t276) { break 10; }
break 9;
} while (false);
F48::run(1608302233, 458);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1608302233, 476);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1608302233, 522);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1608302233, 539);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1608302233, 553);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1608302233, 600);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1608302233, 647);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l20 = ($l19 + 21088) & 0xFFFFFFFF;
do {
$t277 = __loadI64($l19 + 21104);
$t278 = ($t277 === 0);
if ($t278) { break 1; }
$t279 = __loadI6432U($l19 + 21088);
F85::run($t279);
} while (false);
__storeI64($l20 + 16, 0);
__storeI64($l20 + 8, 0);
__storeI64($l20, 0);
$l20 = ($l19 + 18344) & 0xFFFFFFFF;
do {
$t280 = __loadI328U($l19 + 18344);
$t281 = ($t280 !== 1);
if ($t281) { break 1; }
F499::run($l20);
} while (false);
__fill($__bloodpdfEngineM, $l20, 0, 176);
$t282 = __loadI32($l19 + 21208);
$t283 = __loadI64($l19 + 21216);
$t284 = __loadI64($l19 + 21224);
F323::run($t282, $t283, $t284);
__storeI64($l19 + 21224, 0);
__storeI64($l19 + 21216, 0);
__storeI64($l19 + 21208, 0);
$t285 = __loadI32($l19 + 21232);
$t286 = __loadI64($l19 + 21240);
$t287 = __loadI64($l19 + 21248);
F323::run($t285, $t286, $t287);
__storeI64($l19 + 21248, 0);
__storeI64($l19 + 21240, 0);
__storeI64($l19 + 21232, 0);
$l20 = ($l19 + 21256) & 0xFFFFFFFF;
do {
$t288 = __loadI64($l19 + 21272);
$t289 = ($t288 === 0);
if ($t289) { break 1; }
$t290 = __loadI6432U($l19 + 21256);
F85::run($t290);
} while (false);
__storeI64($l20 + 16, 0);
__storeI64($l20 + 8, 0);
__storeI64($l20, 0);
$l20 = ($l19 + 21280) & 0xFFFFFFFF;
do {
$t291 = __loadI64($l19 + 21296);
$t292 = ($t291 === 0);
if ($t292) { break 1; }
$t293 = __loadI6432U($l19 + 21280);
F85::run($t293);
} while (false);
__storeI64($l20 + 16, 0);
__storeI64($l20 + 8, 0);
__storeI64($l20, 0);
$t294 = __loadI32($l19 + 21304);
$t295 = __loadI64($l19 + 21312);
$t296 = __loadI64($l19 + 21320);
F324::run($t294, $t295, $t296);
__storeI64($l19 + 21320, 0);
__storeI64($l19 + 21312, 0);
__storeI64($l19 + 21304, 0);
$t297 = __loadI32($l19 + 21328);
$t298 = __loadI64($l19 + 21336);
$t299 = __loadI64($l19 + 21344);
F325::run($t297, $t298, $t299);
__storeI64($l19 + 21344, 0);
__storeI64($l19 + 21336, 0);
__storeI64($l19 + 21328, 0);
$l20 = ($l19 + 21352) & 0xFFFFFFFF;
$t300 = __loadI64($l19 + 21368);
$t301 = ($t300 === 0);
if ($t301) { break 2; }
} while (false);
$t302 = __loadI32($l19 + 21352);
F85::run($t302);
} while (false);
$l60 = 0;
__storeI64($l20 + 16, 0);
__storeI64($l20 + 8, 0);
__storeI64($l20, 0);
$t303 = __loadI32($l19 + 21400);
$t304 = __loadI64($l19 + 21408);
$t305 = __loadI64($l19 + 21416);
F326::run($t303, $t304, $t305);
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
$l22 = ($l19 + 20720) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l19 + 1280) & 0xFFFFFFFF, $l22, 96);
$l3 = 0;
__fill($__bloodpdfEngineM, $l22, 0, 96);
F339::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l19 + 1280) & 0xFFFFFFFF, 96);
$t306 = __loadI328U($l19 + 21688);
$t307 = __loadI328U($l19 + 21689);
$l18 = ($l19 + 21376) & 0xFFFFFFFF;
F337::run($t306, $t307, $l18);
__storeI328($l19 + 8664, 0);
$l10 = ($l19 + 21520) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$t308 = __loadI64($l19 + 21528);
$t309 = ($t308 === 0);
if ($t309) { break 1; }
__copy($__bloodpdfEngineM, $l56, ($l19 + 19504) & 0xFFFFFFFF, 280);
F502::run($l56);
$t310 = __loadI64($l19 + 19464);
__storeI64($l25 + 16, $t310);
$t311 = __loadI64($l19 + 19456);
__storeI64($l25 + 8, $t311);
$t312 = __loadI64($l19 + 19448);
__storeI64($l25, $t312);
F503::run($l25);
__copy($__bloodpdfEngineM, $l54, ($l19 + 18520) & 0xFFFFFFFF, 128);
F504::run($l54);
__copy($__bloodpdfEngineM, $l53, ($l19 + 18648) & 0xFFFFFFFF, 128);
F504::run($l53);
__copy($__bloodpdfEngineM, $l52, $l2, 128);
F505::run($l52);
$t313 = __loadI64($l1 + 24);
__storeI64($l24 + 24, $t313);
$t314 = __loadI64($l1 + 16);
__storeI64($l24 + 16, $t314);
$t315 = __loadI64($l1 + 8);
__storeI64($l24 + 8, $t315);
$t316 = __loadI64($l1);
__storeI64($l24, $t316);
$l23 = 0;
do {
$t317 = __loadI64($l19 + 21168);
$l59 = $t317;
$t318 = ($l59 === 0);
if ($t318) { break 1; }
F285::run(($l19 + 8) & 0xFFFFFFFF, 96, $l59, 3739929251);
$t319 = __loadI64($l19 + 21168);
$l60 = $t319;
$t320 = __loadI32($l19 + 8);
$l3 = $t320;
$t321 = __loadI64($l19 + 16);
$l23 = $t321;
} while (false);
__storeI64($l19 + 5248, $l23);
__storeI64($l19 + 5240, 0);
$l20 = 0;
__storeI32($l19 + 5236, 0);
__storeI32($l19 + 5232, $l3);
$t322 = __loadI32($l19 + 21164);
$l3 = $t322;
$t323 = __loadI32($l19 + 21160);
$l25 = $t323;
$t324 = __loadI64($l19 + 21176);
$l58 = $t324;
$l57 = $l59;
$l23 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t325 = ($l59 === $l23);
if ($t325) { break 2; }
$t326 = !__ltu64($l23, $l57);
if ($t326) { break 5; }
do {
$t327 = ($l58 !== 0);
if ($t327) { break 1; }
__storeI64($l19 + 4968, 0);
__storeI64($l19 + 4960, $l57);
$l3 = 0;
__storeI32($l19 + 4956, 0);
__storeI32($l19 + 4952, $l25);
F506::run(($l19 + 4952) & 0xFFFFFFFF, $l57, $l57, 3739929251);
$t328 = __loadI64($l19 + 4968);
$l58 = $t328;
$t329 = __loadI32($l19 + 4952);
$l25 = $t329;
$t330 = __loadI64($l19 + 4960);
$l60 = $t330;
$l57 = $l60;
} while (false);
$l22 = ($l25 + $l20) & 0xFFFFFFFF;
$t331 = __loadI64($l22 + 16);
__storeI64($l19 + 21992, $t331);
$t332 = __loadI64($l22 + 8);
__storeI64($l19 + 21984, $t332);
$t333 = __loadI64($l22);
__storeI64($l19 + 21976, $t333);
__storeI64($l22, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22 + 16, 0);
$t334 = !__ltu64($l23, $l57);
if ($t334) { break 6; }
do {
$t335 = ($l58 !== 0);
if ($t335) { break 1; }
__storeI64($l19 + 4968, 0);
__storeI64($l19 + 4960, $l57);
$l3 = 0;
__storeI32($l19 + 4956, 0);
__storeI32($l19 + 4952, $l25);
F506::run(($l19 + 4952) & 0xFFFFFFFF, $l57, $l57, 3739929251);
$t336 = __loadI64($l19 + 4968);
$l58 = $t336;
$t337 = __loadI32($l19 + 4952);
$l25 = $t337;
$t338 = __loadI64($l19 + 4960);
$l60 = $t338;
$l57 = $l60;
} while (false);
$l22 = ($l25 + $l20) & 0xFFFFFFFF;
$l24 = ($l22 + 40) & 0xFFFFFFFF;
$t339 = __loadI64($l24);
__storeI64($l19 + 21968, $t339);
$l4 = ($l22 + 32) & 0xFFFFFFFF;
$t340 = __loadI64($l4);
__storeI64($l19 + 21960, $t340);
$l2 = ($l22 + 24) & 0xFFFFFFFF;
$t341 = __loadI64($l2);
__storeI64($l19 + 21952, $t341);
__storeI64($l2, 0);
__storeI64($l4, 0);
__storeI64($l24, 0);
$t342 = !__ltu64($l23, $l57);
if ($t342) { break 7; }
__copy($__bloodpdfEngineM, ($l19 + 1280) & 0xFFFFFFFF, $l22, 96);
F507::run(($l19 + 1280) & 0xFFFFFFFF);
$t343 = F68::run(($l19 + 5232) & 0xFFFFFFFF, 96, 3739929251);
__copy($__bloodpdfEngineM, $t343, ($l19 + 1280) & 0xFFFFFFFF, 96);
do {
$t344 = ($l58 !== 0);
if ($t344) { break 1; }
__storeI64($l19 + 4968, 0);
__storeI64($l19 + 4960, $l57);
$l3 = 0;
__storeI32($l19 + 4956, 0);
__storeI32($l19 + 4952, $l25);
F506::run(($l19 + 4952) & 0xFFFFFFFF, $l57, $l57, 3739929251);
$t345 = __loadI64($l19 + 4968);
$l58 = $t345;
$t346 = __loadI32($l19 + 4952);
$l25 = $t346;
$t347 = __loadI64($l19 + 4960);
$l60 = $t347;
$l57 = $l60;
} while (false);
do {
$l22 = ($l25 + $l20) & 0xFFFFFFFF;
$t348 = __loadI64((($l22 + 16) & 0xFFFFFFFF));
$t349 = ($t348 === 0);
if ($t349) { break 1; }
$t350 = __loadI6432U($l22);
F85::run($t350);
} while (false);
$t351 = __loadI64($l19 + 21992);
__storeI64($l22 + 16, $t351);
$t352 = __loadI64($l19 + 21984);
__storeI64($l22 + 8, $t352);
$t353 = __loadI64($l19 + 21976);
__storeI64($l22, $t353);
$l24 = ($l22 + 24) & 0xFFFFFFFF;
do {
$t354 = __loadI64((($l22 + 40) & 0xFFFFFFFF));
$t355 = ($t354 === 0);
if ($t355) { break 1; }
$t356 = __loadI6432U($l24);
F85::run($t356);
} while (false);
$t357 = __loadI64($l19 + 21968);
__storeI64($l24 + 16, $t357);
$t358 = __loadI64($l19 + 21960);
__storeI64($l24 + 8, $t358);
$t359 = __loadI64($l19 + 21952);
__storeI64($l24, $t359);
$l23 = __add64($l23, 1);
$l20 = ($l20 + 96) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t360 = __loadI64($l19 + 5232);
__storeI64($l55, $t360);
$t361 = __loadI64($l19 + 5240);
__storeI64($l55 + 8, $t361);
$t362 = __loadI64($l19 + 5248);
__storeI64($l55 + 16, $t362);
__storeI64($l19 + 21176, $l58);
__storeI64($l19 + 21168, $l60);
__storeI32($l19 + 21164, $l3);
__storeI32($l19 + 21160, $l25);
__copy($__bloodpdfEngineM, $l51, ($l19 + 20208) & 0xFFFFFFFF, 128);
F505::run($l51);
$t363 = __loadI64($l10 + 16);
__storeI64($l50 + 16, $t363);
$t364 = __loadI64($l10 + 8);
__storeI64($l50 + 8, $t364);
$t365 = __loadI64($l10);
__storeI64($l50, $t365);
__storeI64($l10, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10 + 16, 0);
__storeF64($l19 + 1272, $l8);
__storeF64($l19 + 1264, $l7);
__storeI328($l19 + 360, 1);
do {
$t366 = __loadI328U($l19 + 8664);
$t367 = ($t366 !== 1);
if ($t367) { break 1; }
F449::run(($l19 + 8664) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l19 + 8664) & 0xFFFFFFFF, ($l19 + 360) & 0xFFFFFFFF, 920);
break 2;
} while (false);
$t368 = __loadI32($l19 + 21520);
$t369 = __loadI64($l19 + 21536);
F330::run($t368, 0, $t369);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10, 0);
} while (false);
$l20 = 1;
$l22 = ($l19 + 21424) & 0xFFFFFFFF;
do {
do {
do {
$t370 = $l16 & 1;
if ($t370) { break 1; }
$t371 = __loadI64($l19 + 21432);
$t372 = ($t371 === 0);
if ($t372) { break 2; }
} while (false);
$t373 = __loadI32($l19 + 21136);
$t374 = __loadI64($l19 + 21144);
$t375 = __loadI64($l19 + 21152);
F322::run($t373, $t374, $t375);
__storeI64($l9 + 16, 0);
__storeI64($l9 + 8, 0);
__storeI64($l9, 0);
__storeI64($l49, 0);
__storeI64($l49 + 8, 0);
__storeI64($l49 + 16, 0);
__storeI64($l48, 0);
__storeI64($l48 + 8, 0);
__storeI64($l48 + 16, 0);
$l24 = 0;
__storeI3216($l19 + 8656, 0);
F508::run($l47);
__storeI328($l19 + 5864, 1);
$t376 = __loadI64($l19 + 21480);
$l23 = $t376;
$t377 = __loadI64($l19 + 21504);
$l58 = $t377;
__fill($__bloodpdfEngineM, $l46, 0, 96);
__fill($__bloodpdfEngineM, $l45, 0, 128);
$l25 = ($l19 + 19504) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l44, $l25, 280);
__fill($__bloodpdfEngineM, $l25, 0, 280);
$t378 = __loadI64($l19 + 19464);
__storeI64($l43 + 16, $t378);
$t379 = __loadI64($l19 + 19456);
__storeI64($l43 + 8, $t379);
$t380 = __loadI64($l19 + 19448);
__storeI64($l43, $t380);
__storeI64($l19 + 19448, 0);
__storeI64($l19 + 19456, 0);
__storeI64($l19 + 19464, 0);
$l25 = ($l19 + 18520) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l42, $l25, 128);
__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 18648) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l41, $l25, 128);
__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 18776) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l40, $l25, 128);
__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 18904) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l39, $l25, 128);
__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 19032) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l38, $l25, 128);
__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 19160) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l37, $l25, 128);
__fill($__bloodpdfEngineM, $l25, 0, 128);
$l25 = ($l19 + 19288) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l36, $l25, 128);
__fill($__bloodpdfEngineM, $l25, 0, 128);
$t381 = __loadI64($l19 + 19488);
__storeI64($l35 + 16, $t381);
$t382 = __loadI64($l19 + 19480);
__storeI64($l35 + 8, $t382);
$t383 = __loadI64($l19 + 19472);
__storeI64($l35, $t383);
$t384 = __loadI64($l1);
__storeI64($l34, $t384);
$t385 = __loadI64($l1 + 8);
__storeI64($l34 + 8, $t385);
$t386 = __loadI64($l1 + 16);
__storeI64($l34 + 16, $t386);
$t387 = __loadI64($l1 + 24);
__storeI64($l34 + 24, $t387);
$t388 = __loadI64($l22 + 16);
__storeI64($l33 + 16, $t388);
$t389 = __loadI64($l22 + 8);
__storeI64($l33 + 8, $t389);
$t390 = __loadI64($l22);
__storeI64($l33, $t390);
__storeI64($l19 + 19472, 0);
__storeI64($l19 + 19480, 0);
__storeI64($l19 + 19488, 0);
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
$t391 = __loadI64($l19 + 21448);
__storeI64($l32, $t391);
$t392 = __loadI64($l19 + 21456);
__storeI64($l32 + 8, $t392);
$t393 = __loadI64($l19 + 21464);
__storeI64($l32 + 16, $t393);
__storeI64($l19 + 21448, 0);
__storeI64($l19 + 21456, 0);
__storeI64($l19 + 21464, 0);
__copy($__bloodpdfEngineM, $l31, ($l19 + 20816) & 0xFFFFFFFF, 96);
$t394 = __loadI32($l19 + 21648);
$l22 = $t394;
__copy($__bloodpdfEngineM, $l30, ($l19 + 20912) & 0xFFFFFFFF, 96);
__storeI6432($l19 + 8644, $l58);
__storeI6432($l19 + 8640, $l23);
__storeI32($l19 + 8632, $l22);
__storeF64($l19 + 8616, $l8);
__storeF64($l19 + 8608, $l7);
__storeI328($l19 + 8658, $l28);
__storeF64($l19 + 8624, $l14);
__storeI32($l19 + 8652, 0);
$t395 = __loadI32($l19 + 21660);
__storeI32($l19 + 8648, $t395);
$t396 = __loadI32($l19 + 21652);
__storeI32($l19 + 8636, $t396);
break 2;
} while (false);
$t397 = __loadI32($l19 + 19472);
$t398 = __loadI64($l19 + 19480);
$t399 = __loadI64($l19 + 19488);
F509::run($t397, $t398, $t399);
__storeI64($l19 + 19488, 0);
__storeI64($l19 + 19480, 0);
__storeI64($l19 + 19472, 0);
$t400 = __loadI32($l19 + 21424);
$t401 = __loadI64($l19 + 21432);
$t402 = __loadI64($l19 + 21440);
F327::run($t400, $t401, $t402);
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
$l22 = ($l19 + 21448) & 0xFFFFFFFF;
do {
$t403 = __loadI64($l19 + 21464);
$t404 = ($t403 === 0);
if ($t404) { break 1; }
$t405 = __loadI6432U($l19 + 21448);
F85::run($t405);
} while (false);
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
$l24 = 1;
do {
$t406 = __loadI328U($l19 + 21692);
$t407 = ($t406 !== 1);
if ($t407) { break 1; }
$l22 = ($l19 + 19504) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l19 + 80) & 0xFFFFFFFF, $l22, 280);
$l20 = 0;
__fill($__bloodpdfEngineM, $l22, 0, 280);
$t408 = __loadI64($l19 + 19464);
__storeI64($l19 + 5560, $t408);
$t409 = __loadI64($l19 + 19456);
__storeI64($l19 + 5552, $t409);
$t410 = __loadI64($l19 + 19448);
__storeI64($l19 + 5544, $t410);
__storeI64($l19 + 19448, 0);
__storeI64($l19 + 19456, 0);
__storeI64($l19 + 19464, 0);
$l22 = ($l19 + 18520) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l19 + 5728) & 0xFFFFFFFF, $l22, 128);
__fill($__bloodpdfEngineM, $l22, 0, 128);
$l22 = ($l19 + 18648) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l19 + 5600) & 0xFFFFFFFF, $l22, 128);
__fill($__bloodpdfEngineM, $l22, 0, 128);
$t411 = __loadI64($l9);
$l23 = $t411;
__storeI64($l9, 0);
$t412 = __loadI64($l9 + 8);
$l58 = $t412;
__storeI64($l9 + 8, 0);
$t413 = __loadI64($l9 + 16);
$l57 = $t413;
__storeI64($l9 + 16, 0);
$t414 = __loadI64($l1 + 24);
__storeI64($l19 + 5592, $t414);
$t415 = __loadI64($l1 + 16);
__storeI64($l19 + 5584, $t415);
$t416 = __loadI64($l1 + 8);
__storeI64($l19 + 5576, $t416);
$t417 = __loadI64($l1);
__storeI64($l19 + 5568, $t417);
__storeI64($l19 + 5520, $l23);
__storeI64($l19 + 5528, $l58);
__storeI64($l19 + 5536, $l57);
break 2;
} while (false);
$l22 = ($l19 + 19448) & 0xFFFFFFFF;
do {
$t418 = __loadI64($l19 + 19464);
$t419 = ($t418 === 0);
if ($t419) { break 1; }
$t420 = __loadI6432U($l19 + 19448);
F85::run($t420);
} while (false);
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
$t421 = __loadI32($l19 + 21136);
$t422 = __loadI64($l19 + 21144);
$t423 = __loadI64($l19 + 21152);
F322::run($t421, $t422, $t423);
__storeI64($l9 + 16, 0);
__storeI64($l9 + 8, 0);
__storeI64($l9, 0);
$l20 = 0;
$l24 = 0;
} while (false);
__copy($__bloodpdfEngineM, ($l0 + 5104) & 0xFFFFFFFF, ($l19 + 17904) & 0xFFFFFFFF, 104);
$t424 = __loadI64($l19 + 21200);
__storeI64($l0 + 5224, $t424);
$t425 = __loadI64($l19 + 21192);
__storeI64($l0 + 5216, $t425);
$t426 = __loadI64($l19 + 21184);
__storeI64($l0 + 5208, $t426);
__storeI64($l19 + 21184, 0);
__storeI64($l19 + 21192, 0);
__storeI64($l19 + 21200, 0);
__copy($__bloodpdfEngineM, ($l0 + 4368) & 0xFFFFFFFF, ($l19 + 18032) & 0xFFFFFFFF, 312);
__fill($__bloodpdfEngineM, ($l19 + 18032) & 0xFFFFFFFF, 0, 312);
$l22 = ($l19 + 20032) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l0 + 4928) & 0xFFFFFFFF, $l22, 176);
__fill($__bloodpdfEngineM, $l22, 0, 176);
__copy($__bloodpdfEngineM, ($l0 + 4680) & 0xFFFFFFFF, $l17, 248);
__fill($__bloodpdfEngineM, $l17, 0, 248);
$t427 = __loadI64($l19 + 21128);
__storeI64($l0 + 5248, $t427);
$t428 = __loadI64($l19 + 21120);
__storeI64($l0 + 5240, $t428);
$t429 = __loadI64($l19 + 21112);
__storeI64($l0 + 5232, $t429);
$t430 = __loadI64($l19 + 21160);
__storeI64($l0 + 5256, $t430);
$t431 = __loadI64($l19 + 21168);
__storeI64($l0 + 5264, $t431);
$t432 = __loadI64($l19 + 21176);
__storeI64($l0 + 5272, $t432);
$t433 = __loadI64($l18 + 16);
__storeI64($l0 + 5296, $t433);
$t434 = __loadI64($l18 + 8);
__storeI64($l0 + 5288, $t434);
$t435 = __loadI64($l18);
__storeI64($l0 + 5280, $t435);
__storeI64($l19 + 21112, 0);
__storeI64($l19 + 21120, 0);
__storeI64($l19 + 21128, 0);
__storeI64($l19 + 21160, 0);
__storeI64($l19 + 21168, 0);
__storeI64($l19 + 21176, 0);
__storeI64($l18 + 16, 0);
__storeI64($l18 + 8, 0);
__storeI64($l18, 0);
$t436 = __loadI64($l19 + 21488);
__storeI64($l0 + 5320, $t436);
$t437 = __loadI64($l19 + 21480);
__storeI64($l0 + 5312, $t437);
$t438 = __loadI64($l19 + 21472);
__storeI64($l0 + 5304, $t438);
__storeI64($l19 + 21488, 0);
__storeI64($l19 + 21480, 0);
__storeI64($l19 + 21472, 0);
$t439 = __loadI64($l19 + 21512);
__storeI64($l0 + 5344, $t439);
$t440 = __loadI64($l19 + 21504);
__storeI64($l0 + 5336, $t440);
$t441 = __loadI64($l19 + 21496);
__storeI64($l0 + 5328, $t441);
__storeI64($l19 + 21512, 0);
__storeI64($l19 + 21504, 0);
__storeI64($l19 + 21496, 0);
__storeI328($l0, $l20);
__copy($__bloodpdfEngineM, ($l0 + 1) & 0xFFFFFFFF, (($l19 + 5856) & 0xFFFFFFFF) | 1, 2807);
__storeI328($l0 + 3728, $l24);
__copy($__bloodpdfEngineM, ($l0 + 3729) & 0xFFFFFFFF, ($l19 + 73) & 0xFFFFFFFF, 287);
__copy($__bloodpdfEngineM, ($l0 + 4016) & 0xFFFFFFFF, ($l19 + 5728) & 0xFFFFFFFF, 128);
__copy($__bloodpdfEngineM, ($l0 + 4144) & 0xFFFFFFFF, ($l19 + 5600) & 0xFFFFFFFF, 128);
$t442 = __loadI64($l19 + 5592);
__storeI64($l0 + 4296, $t442);
$t443 = __loadI64($l19 + 5584);
__storeI64($l0 + 4288, $t443);
$t444 = __loadI64($l19 + 5576);
__storeI64($l0 + 4280, $t444);
$t445 = __loadI64($l19 + 5568);
__storeI64($l0 + 4272, $t445);
$t446 = __loadI64($l19 + 5544);
__storeI64($l0 + 4304, $t446);
$t447 = __loadI64($l19 + 5552);
__storeI64($l0 + 4312, $t447);
$t448 = __loadI64($l19 + 5560);
__storeI64($l0 + 4320, $t448);
$t449 = __loadI64($l19 + 5520);
__storeI64($l0 + 4328, $t449);
$t450 = __loadI64($l19 + 5528);
__storeI64($l0 + 4336, $t450);
$t451 = __loadI64($l19 + 5536);
__storeI64($l0 + 4344, $t451);
__storeF64($l0 + 4360, $l8);
__storeF64($l0 + 4352, $l7);
__copy($__bloodpdfEngineM, ($l0 + 2808) & 0xFFFFFFFF, ($l19 + 8664) & 0xFFFFFFFF, 920);
F342::run(($l19 + 18032) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l19 + 22000) & 0xFFFFFFFF;
return;
} while (false);
__storeI64($l19 + 21176, $l58);
__storeI64($l19 + 21168, $l60);
__storeI32($l19 + 21164, $l3);
__storeI32($l19 + 21160, $l25);
F48::run(1869964625, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l19 + 21176, $l58);
__storeI64($l19 + 21168, $l60);
__storeI32($l19 + 21164, $l3);
__storeI32($l19 + 21160, $l25);
F48::run(1869964625, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l19 + 21176, $l58);
__storeI64($l19 + 21168, $l60);
__storeI32($l19 + 21164, $l3);
__storeI32($l19 + 21160, $l25);
F48::run(1869964625, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1608302233, 435);
throw new \RuntimeException('wasm trap: unreachable');
}
}
