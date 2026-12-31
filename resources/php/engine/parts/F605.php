<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F605 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15) {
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
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l16 = ($__bloodpdfEngineG0 - 19536) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l16;
$l17 = 0;
__fill($__bloodpdfEngineM, ($l16 + 15816) & 0xFFFFFFFF, 0, 3304);
__fill($__bloodpdfEngineM, ($l16 + 12336) & 0xFFFFFFFF, 0, 48);
__fill($__bloodpdfEngineM, ($l16 + 11600) & 0xFFFFFFFF, 0, 48);
$l12 = (($l12 != $l12)) ? (1.0) : ((($l12 < (0.1))) ? (0.1) : ((($l12 > (2.0))) ? (2.0) : $l12));
$t0 = F581::run($l1);
$l18 = $t0;
F410::run(($l16 + 19120) & 0xFFFFFFFF);
$t1 = __loadI32($l2 + 256);
$l19 = ($t1 + 2916) & 0xFFFFFFFF;
$t2 = __loadI64($l2 + 264);
$l20 = $t2;
$t3 = __loadI328U($l16 + 19362);
$l21 = $t3;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l20 === 0);
if ($t4) { break 2; }
$t5 = __loadI64((($l19 + 4294966644) & 0xFFFFFFFF));
$l21 = (($t5 === 0)) ? $l21 : 1;
$l20 = __add64($l20, -1);
$t6 = __loadI328U($l19);
$l17 = ((int)(($t6 === 2))) | $l17;
$l19 = ($l19 + 2936) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI328($l16 + 19362, $l21);
__copy($__bloodpdfEngineM, ($l16 + 624) & 0xFFFFFFFF, $l4, 96);
__fill($__bloodpdfEngineM, $l4, 0, 80);
__storeI64($l4 + 88, 4194304);
__storeI64($l4 + 80, 32);
F438::run(($l16 + 896) & 0xFFFFFFFF, $l1, $l2, ($l16 + 624) & 0xFFFFFFFF, $l7, $l8);
__copy($__bloodpdfEngineM, ($l16 + 15816) & 0xFFFFFFFF, ($l16 + 896) & 0xFFFFFFFF, 3304);
do {
do {
$t7 = __loadI328U($l9);
$l22 = $t7;
$t8 = $l22;
if ($t8) { break 1; }
$l23 = $l5;
$l24 = $l6;
break 2;
} while (false);
$t9 = __loadF64($l9 + 16);
$l24 = (\floor((__fdiv((__fdiv($t9, $l12)), (0.75))))) * (0.75);
$t10 = __loadF64($l9 + 8);
$l23 = (\floor((__fdiv((__fdiv($t10, $l12)), (0.75))))) * (0.75);
} while (false);
__storeF64($l16 + 18608, $l23);
__storeI64($l16 + 18600, 0);
__storeI64($l16 + 18592, 0);
__storeF64($l16 + 18616, $l24);
do {
$t11 = (($l17 & 1) === 0);
if ($t11) { break 1; }
$t12 = __loadI32($l16 + 18864);
$l19 = $t12;
do {
$t13 = __loadI64($l16 + 18872);
$l20 = $t13;
$t14 = __loadI64($l16 + 18880);
$l25 = $t14;
$t15 = __ltu64($l20, $l25);
if ($t15) { break 1; }
F68::run(($l16 + 88) & 0xFFFFFFFF, $l19, $l20, $l25, 24, 3216604467);
__storeI64($l16 + 18864, 0);
$t16 = __loadI32($l16 + 88);
$l19 = $t16;
__storeI32($l16 + 18864, $l19);
$t17 = __loadI64($l16 + 96);
__storeI64($l16 + 18880, $t17);
} while (false);
$l19 = ($l19 + (__mul32((($l20 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l19 + 16, 0);
__storeI64($l19 + 8, 64);
__storeI32($l19 + 4, 0);
__storeI32($l19, 265754);
__storeI64($l16 + 18872, __add64($l20, 1));
} while (false);
$l2 = $l11 & 1;
$l26 = ($l16 + 7936) & 0xFFFFFFFF;
$l27 = ($l16 + 7728) & 0xFFFFFFFF;
$l21 = ($l16 + 7856) & 0xFFFFFFFF;
$l28 = ($l16 + 7600) & 0xFFFFFFFF;
$l29 = ($l16 + 7472) & 0xFFFFFFFF;
$l30 = ($l16 + 7344) & 0xFFFFFFFF;
$l31 = ($l16 + 7888) & 0xFFFFFFFF;
$l32 = ($l16 + 7072) & 0xFFFFFFFF;
$l1 = ($l16 + 18592) & 0xFFFFFFFF;
$t18 = __loadI64($l16 + 16080);
$l33 = $t18;
$l25 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l25 === $l33);
if ($t19) { break 2; }
do {
$t20 = __loadI32($l16 + 16072);
$l17 = ($t20 + (__mul32((($l25 & 0xFFFFFFFF)), 2936))) & 0xFFFFFFFF;
$t21 = __loadI64((($l17 + 1168) & 0xFFFFFFFF));
$l20 = $t21;
$t22 = __loadI64((($l17 + 1160) & 0xFFFFFFFF));
$t23 = (((($l20 < -6917529027641081856)) ? ((__shru64($l20, 56)) & 31) : $t22) === 0);
if ($t23) { break 1; }
__storeI64($l16 + 15808, 0);
__storeI64($l16 + 15800, 26);
__storeI32($l16 + 15796, 0);
__storeI32($l16 + 15792, 304876);
F300::run(($l17 + 1152) & 0xFFFFFFFF, ($l16 + 15792) & 0xFFFFFFFF);
$t24 = __loadI32($l16 + 15792);
$t25 = __loadI32($l16 + 15796);
$t26 = __loadI64($l16 + 15800);
$t27 = __loadI64($l16 + 15808);
F983::run(($l16 + 15816) & 0xFFFFFFFF, $t24, $t25, $t26, $t27);
} while (false);
$l25 = __add64($l25, 1);
$t28 = __loadI328U($l17 + 2852);
$t29 = (($t28 & 6) === 2);
if ($t29) { continue 1; }
$t30 = __loadI64($l17 + 1208);
$l20 = $t30;
$l19 = 24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l20 === 0);
if ($t31) { continue 2; }
__storeI64($l16 + 4496, 0);
__storeI64($l16 + 4488, 7);
__storeI32($l16 + 4484, 0);
__storeI32($l16 + 4480, 302541);
do {
$t32 = __loadI32($l17 + 1200);
$t33 = F210::run(($t32 + $l19) & 0xFFFFFFFF, ($l16 + 4480) & 0xFFFFFFFF);
$t34 = (($t33 & 1) === 0);
if ($t34) { break 1; }
F983::run(($l16 + 15816) & 0xFFFFFFFF, 269388, 0, 47, 0);
} while (false);
$l20 = __add64($l20, -1);
$l19 = ($l19 + 80) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$l34 = ($l16 + 17448) & 0xFFFFFFFF;
F411::run($l34);
__copy($__bloodpdfEngineM, $l34, ($l16 + 19120) & 0xFFFFFFFF, 248);
$t35 = __loadI32($l16 + 18648);
$t36 = __loadI64($l16 + 18656);
$t37 = __loadI64($l16 + 18664);
F445::run($t35, $t36, $t37);
__storeI328($l16 + 19108, $l2);
__storeI328($l16 + 19107, ($l13 & ($l11 ^ 4294967295)) & 1);
__storeF64($l16 + 19024, $l14);
$t38 = __loadI64($l10 + 16);
__storeI64($l16 + 18664, $t38);
$t39 = __loadI64($l10 + 8);
__storeI64($l16 + 18656, $t39);
$t40 = __loadI64($l10);
__storeI64($l16 + 18648, $t40);
$l17 = ($l16 + 18000) & 0xFFFFFFFF;
F440::run($l17);
__copy($__bloodpdfEngineM, $l17, $l15, 128);
$l19 = 0;
do {
$t41 = __loadI64($l16 + 17160);
$t42 = !__ltu64($l18, $t41);
if ($t42) { break 1; }
$t43 = __loadI32($l16 + 17152);
$t44 = __loadI32((($t43 + (($l18 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l19 = $t44;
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
$t45 = __loadI64($l16 + 16080);
$t46 = !__ltu64($l19, $t45);
if ($t46) { break 1; }
do {
do {
do {
$t47 = __loadI32($l16 + 16072);
$t48 = __loadI328U((($t47 + (__mul32($l19, 2936))) & 0xFFFFFFFF) + 2851);
$t49 = (($t48 & 30) !== 4);
if ($t49) { break 1; }
__storeI64($l16 + 4460, 0);
__storeI32($l16 + 4456, 309776);
__storeI64($l16 + 4468, 0);
__storeI32($l16 + 4476, 0);
__storeI64($l16 + 4440, 0);
__storeI64($l16 + 4448, 0);
F137::run(($l16 + 4504) & 0xFFFFFFFF, ($l16 + 15816) & 0xFFFFFFFF, $l3, $l18, $l5, $l6, ($l16 + 4456) & 0xFFFFFFFF, 0, 0.0, ($l16 + 4440) & 0xFFFFFFFF);
$t50 = __loadI64($l16 + 4472);
$t51 = ($t50 < 1);
if ($t51) { break 3; }
$l19 = ($l16 + 4456) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l16 + 4420, 0);
__storeI32($l16 + 4416, 309776);
__storeI64($l16 + 4428, 0);
__storeI32($l16 + 4436, 0);
F202::run(($l16 + 4504) & 0xFFFFFFFF, ($l16 + 15816) & 0xFFFFFFFF, $l3, $l18, $l5, $l6, ($l16 + 4416) & 0xFFFFFFFF, 0, 0.0);
$t52 = __loadI64($l16 + 4432);
$t53 = ($t52 < 1);
if ($t53) { break 2; }
$l19 = ($l16 + 4416) & 0xFFFFFFFF;
} while (false);
F61::run($l19);
} while (false);
$l11 = ($l16 + 18648) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l16 + 15688) & 0xFFFFFFFF, ($l16 + 4504) & 0xFFFFFFFF, 104);
do {
$t54 = ($l22 === 0);
if ($t54) { break 1; }
$t55 = __loadF64($l9 + 16);
$l23 = $t55;
$t56 = __loadF64($l9 + 8);
$l14 = $t56;
$t57 = __loadI32($l16 + 15776);
$l19 = ($l16 + 17696) & 0xFFFFFFFF;
F233::run(($l16 + 896) & 0xFFFFFFFF, $t57, $l19);
$t58 = F984::run(($l16 + 4504) & 0xFFFFFFFF, ($l16 + 15816) & 0xFFFFFFFF, 0);
$l6 = $t58;
$t59 = (((int)(($l5 > (0.0)))) === 0);
if ($t59) { break 1; }
$t60 = __loadF64($l16 + 920);
$l6 = $l6 + $t60;
$t61 = (((int)(($l6 > ($l5 + (0.001))))) === 0);
if ($t61) { break 1; }
$l24 = 0.6666666666666666;
do {
$l5 = __fdiv($l5, $l6);
$t62 = ($l5 < (0.6666666666666666));
if ($t62) { break 1; }
$l20 = \unpack('q', \pack('e', $l5))[1];
$t63 = __ltu64(9218868437227405312, ($l20 & 9223372036854775807));
if ($t63) { break 1; }
$l24 = (($l5 > (0.6666666666666666))) ? $l5 : (\unpack('e', \pack('q', ($l20 & 4604180019048437077)))[1]);
} while (false);
$l9 = ((($l16 + 15816) & 0xFFFFFFFF) + 1360) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l16 + 624) & 0xFFFFFFFF, $l9, 272);
__fill($__bloodpdfEngineM, $l9, 0, 272);
__copy($__bloodpdfEngineM, ($l16 + 896) & 0xFFFFFFFF, ($l16 + 15816) & 0xFFFFFFFF, 1360);
__fill($__bloodpdfEngineM, ($l16 + 15816) & 0xFFFFFFFF, 0, 1360);
$l9 = ($l16 + 18256) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l16 + 528) & 0xFFFFFFFF, $l9, 96);
__fill($__bloodpdfEngineM, $l9, 0, 96);
F438::run(($l16 + 12384) & 0xFFFFFFFF, ($l16 + 624) & 0xFFFFFFFF, ($l16 + 896) & 0xFFFFFFFF, ($l16 + 528) & 0xFFFFFFFF, $l7, $l8);
$t64 = __loadI64($l11);
$l20 = $t64;
__storeI64($l11, 0);
$t65 = __loadI64($l11 + 8);
$l25 = $t65;
__storeI64($l11 + 8, 0);
$t66 = __loadI64($l11 + 16);
$l33 = $t66;
__storeI64($l11 + 16, 0);
$l12 = $l12 * $l24;
$l5 = __fdiv($l23, $l12);
__storeF64($l16 + 15184, (\floor((__fdiv($l5, (0.75))))) * (0.75));
$l6 = __fdiv($l14, $l12);
__storeF64($l16 + 15176, (\floor((__fdiv($l6, (0.75))))) * (0.75));
__storeI64($l16 + 15160, 0);
__storeI64($l16 + 15168, 0);
__storeI328($l16 + 15674, 1);
$t67 = __loadI328U($l16 + 19107);
__storeI328($l16 + 15675, $t67);
$t68 = __loadI328U($l16 + 17690);
__storeI328($l16 + 14258, $t68);
__storeI64($l16 + 504, $l20);
__storeI64($l16 + 512, $l25);
__storeI64($l16 + 520, $l33);
$t69 = __loadI32($l16 + 15216);
$t70 = __loadI64($l16 + 15224);
$t71 = __loadI64($l16 + 15232);
F445::run($t69, $t70, $t71);
__storeI328($l16 + 15676, $l2);
$t72 = __loadI64($l16 + 520);
__storeI64($l16 + 15232, $t72);
$t73 = __loadI64($l16 + 512);
__storeI64($l16 + 15224, $t73);
$t74 = __loadI64($l16 + 504);
__storeI64($l16 + 15216, $t74);
$t75 = __loadI64($l16 + 18672);
$l20 = $t75;
__storeI64($l16 + 18672, 0);
__storeI64($l16 + 480, $l20);
$t76 = __loadI64($l16 + 18680);
$l20 = $t76;
__storeI64($l16 + 18680, 0);
__storeI64($l16 + 488, $l20);
$t77 = __loadI64($l16 + 18688);
$l20 = $t77;
__storeI64($l16 + 18688, 0);
__storeI64($l16 + 496, $l20);
$t78 = __loadI32($l16 + 15240);
$t79 = __loadI64($l16 + 15248);
$t80 = __loadI64($l16 + 15256);
F439::run($t78, $t79, $t80);
$t81 = __loadI64($l16 + 496);
__storeI64($l16 + 15256, $t81);
$t82 = __loadI64($l16 + 488);
__storeI64($l16 + 15248, $t82);
$t83 = __loadI64($l16 + 480);
__storeI64($l16 + 15240, $t83);
$l9 = ((($l16 + 15816) & 0xFFFFFFFF) + 2056) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l16 + 352) & 0xFFFFFFFF, $l9, 128);
__fill($__bloodpdfEngineM, $l9, 0, 128);
$l9 = ((($l16 + 12384) & 0xFFFFFFFF) + 2056) & 0xFFFFFFFF;
F440::run($l9);
__copy($__bloodpdfEngineM, $l9, ($l16 + 352) & 0xFFFFFFFF, 128);
$t84 = __loadI64($l16 + 18880);
__storeI64($l16 + 344, $t84);
$t85 = __loadI64($l16 + 18872);
__storeI64($l16 + 336, $t85);
$t86 = __loadI64($l16 + 18864);
__storeI64($l16 + 328, $t86);
__storeI64($l16 + 18864, 0);
__storeI64($l16 + 18872, 0);
__storeI64($l16 + 18880, 0);
$t87 = __loadI32($l16 + 15432);
$t88 = __loadI64($l16 + 15440);
$t89 = __loadI64($l16 + 15448);
F69::run($t87, $t88, $t89);
$t90 = __loadI64($l16 + 344);
__storeI64($l16 + 15448, $t90);
$t91 = __loadI64($l16 + 336);
__storeI64($l16 + 15440, $t91);
$t92 = __loadI64($l16 + 328);
__storeI64($l16 + 15432, $t92);
__copy($__bloodpdfEngineM, ($l16 + 200) & 0xFFFFFFFF, $l17, 128);
__fill($__bloodpdfEngineM, $l17, 0, 128);
$l9 = ($l16 + 14568) & 0xFFFFFFFF;
F440::run($l9);
__copy($__bloodpdfEngineM, $l9, ($l16 + 200) & 0xFFFFFFFF, 128);
$t93 = __loadF64($l16 + 19024);
__storeF64($l16 + 15592, $t93);
F452::run(($l16 + 15816) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l16 + 15816) & 0xFFFFFFFF, ($l16 + 12384) & 0xFFFFFFFF, 3304);
__storeI64($l16 + 4396, 0);
__storeI32($l16 + 4392, 309776);
__storeI64($l16 + 4404, 0);
__storeI32($l16 + 4412, 0);
$l6 = (\ceil((($l6 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
F202::run(($l16 + 896) & 0xFFFFFFFF, ($l16 + 15816) & 0xFFFFFFFF, $l3, $l18, $l6, (\ceil((($l5 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75), ($l16 + 4392) & 0xFFFFFFFF, 0, 0.0);
do {
$t94 = __loadI64($l16 + 4408);
$t95 = ($t94 < 1);
if ($t95) { break 1; }
F61::run(($l16 + 4392) & 0xFFFFFFFF);
} while (false);
$t96 = __loadI32($l16 + 15720);
$t97 = __loadI64($l16 + 15728);
$t98 = __loadI64($l16 + 15736);
F141::run($t96, $t97, $t98);
__copy($__bloodpdfEngineM, ($l16 + 15688) & 0xFFFFFFFF, ($l16 + 896) & 0xFFFFFFFF, 104);
$t99 = __loadI32($l16 + 15776);
F233::run(($l16 + 896) & 0xFFFFFFFF, $t99, $l19);
$t100 = F984::run(($l16 + 15688) & 0xFFFFFFFF, ($l16 + 15816) & 0xFFFFFFFF, 0);
$t101 = __loadF64($l16 + 920);
$l5 = $t100 + $t101;
$t102 = (((int)(($l5 > ($l6 + (0.001))))) === 0);
if ($t102) { break 1; }
$t103 = (((int)((($l12 * $l5) > (((\ceil((($l14 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75)) + (0.001))))) === 0);
if ($t103) { break 1; }
$t104 = __loadI32($l16 + 18864);
$l19 = $t104;
do {
$t105 = __loadI64($l16 + 18872);
$l20 = $t105;
$t106 = __loadI64($l16 + 18880);
$l25 = $t106;
$t107 = __ltu64($l20, $l25);
if ($t107) { break 1; }
F68::run(($l16 + 72) & 0xFFFFFFFF, $l19, $l20, $l25, 24, 3216604467);
__storeI64($l16 + 18864, 0);
$t108 = __loadI32($l16 + 72);
$l19 = $t108;
__storeI32($l16 + 18864, $l19);
$t109 = __loadI64($l16 + 80);
__storeI64($l16 + 18880, $t109);
} while (false);
$l19 = ($l19 + (__mul32((($l20 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l19 + 16, 0);
__storeI64($l19 + 8, 62);
__storeI32($l19 + 4, 0);
__storeI32($l19, 264511);
__storeI64($l16 + 18872, __add64($l20, 1));
} while (false);
do {
$t110 = ($l12 == (1.0));
if ($t110) { break 1; }
$t111 = F254::run(($l16 + 15688) & 0xFFFFFFFF, ($l16 + 18624) & 0xFFFFFFFF);
$l20 = $t111;
$t112 = __loadI64($l16 + 18632);
$l25 = $t112;
$t113 = !__ltu64($l20, $l25);
if ($t113) { break 3; }
$t114 = __loadI32($l16 + 18624);
$l19 = $t114;
do {
$t115 = __loadI64($l16 + 18640);
$t116 = ($t115 !== 0);
if ($t116) { break 1; }
__storeI64($l16 + 19440, 0);
__storeI64($l16 + 19456, 0);
__storeI64($l16 + 19448, $l25);
__storeI32($l16 + 19440, $l19);
F255::run(($l16 + 19440) & 0xFFFFFFFF, $l25, $l25, 3216604467);
__storeI64($l16 + 18624, 0);
$t117 = __loadI32($l16 + 19440);
$l19 = $t117;
__storeI32($l16 + 18624, $l19);
$t118 = __loadI64($l16 + 19456);
__storeI64($l16 + 18640, $t118);
$t119 = __loadI64($l16 + 19448);
__storeI64($l16 + 18632, $t119);
} while (false);
__storeF64((($l19 + (__mul32((($l20 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF) + 552, $l12);
} while (false);
do {
do {
$t120 = F588::run(($l16 + 15816) & 0xFFFFFFFF, $l3, $l18, ($l16 + 15688) & 0xFFFFFFFF);
$l20 = $t120;
$t121 = (($l20 & 255) === 1);
if ($t121) { break 1; }
$t122 = __loadI64($l16 + 16080);
$l20 = $t122;
break 2;
} while (false);
$l19 = 0;
do {
$t123 = __loadI64($l16 + 17160);
$l20 = __shru64($l20, 32);
$t124 = !__ltu64($l20, $t123);
if ($t124) { break 1; }
$t125 = __loadI32($l16 + 17152);
$t126 = __loadI32((($t125 + (((($l20 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l19 = $t126;
} while (false);
do {
$t127 = __loadI64($l16 + 16080);
$l20 = $t127;
$t128 = __ltu64($l19, $l20);
if ($t128) { break 1; }
F41::run(1608302233, 399);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t129 = __loadI32($l16 + 16072);
$t130 = F985::run(($t129 + (__mul32($l19, 2936))) & 0xFFFFFFFF);
$t131 = $t130 & 1;
if ($t131) { break 8; }
} while (false);
$t132 = __loadI32($l16 + 15772);
$l19 = $t132;
$t133 = !__ltu64($l19, $l20);
if ($t133) { break 3; }
do {
do {
do {
$t134 = __loadI32($l16 + 16072);
$t135 = F985::run(($t134 + (__mul32($l19, 2936))) & 0xFFFFFFFF);
$t136 = (($t135 & 1) === 0);
if ($t136) { break 1; }
$t137 = F254::run(($l16 + 15688) & 0xFFFFFFFF, ($l16 + 18624) & 0xFFFFFFFF);
$l20 = $t137;
$t138 = __loadI64($l16 + 18632);
$l25 = $t138;
$t139 = !__ltu64($l20, $l25);
if ($t139) { break 7; }
$t140 = __loadI32($l16 + 18624);
$l9 = $t140;
do {
$t141 = __loadI64($l16 + 18640);
$t142 = ($t141 !== 0);
if ($t142) { break 1; }
__storeI64($l16 + 19392, 0);
__storeI64($l16 + 19408, 0);
__storeI64($l16 + 19400, $l25);
__storeI32($l16 + 19392, $l9);
F255::run(($l16 + 19392) & 0xFFFFFFFF, $l25, $l25, 3216604467);
__storeI64($l16 + 18624, 0);
$t143 = __loadI32($l16 + 19392);
$l9 = $t143;
__storeI32($l16 + 18624, $l9);
$t144 = __loadI64($l16 + 19408);
__storeI64($l16 + 18640, $t144);
$t145 = __loadI64($l16 + 19400);
__storeI64($l16 + 18632, $t145);
} while (false);
$l18 = ($l20 & 0xFFFFFFFF);
__storeI32((($l9 + (__mul32($l18, 672))) & 0xFFFFFFFF) + 656, $l19);
$t146 = __loadF64($l16 + 18616);
$l12 = $t146;
$t147 = __loadF64($l16 + 18608);
$l5 = $t147;
__fill($__bloodpdfEngineM, ($l16 + 4200) & 0xFFFFFFFF, 0, 96);
F986::run(($l16 + 11600) & 0xFFFFFFFF, ($l16 + 15816) & 0xFFFFFFFF, $l3, $l19, $l5, $l12, ($l16 + 4200) & 0xFFFFFFFF);
$t148 = __loadI32($l16 + 11604);
$l3 = $t148;
$t149 = __loadI32($l16 + 11600);
$l2 = $t149;
__storeI64($l16 + 11600, 0);
$t150 = __loadI64($l16 + 11608);
$l25 = $t150;
__storeI64($l16 + 11608, 0);
$t151 = __loadI64($l16 + 11616);
$l35 = $t151;
__storeI64($l16 + 11616, 0);
$t152 = __loadI32($l16 + 11636);
$l9 = $t152;
$t153 = __loadI64($l16 + 11628);
$l33 = $t153;
__storeI64($l16 + 11632, 0);
$t154 = __loadI32($l16 + 11624);
$l10 = $t154;
__storeI64($l16 + 11624, 0);
__storeI64($l16 + 11584, $l33);
__storeI32($l16 + 11592, $l9);
$t155 = __loadI64($l16 + 11640);
$l33 = $t155;
__storeI64($l16 + 11640, 0);
$t156 = ($l25 === 0);
if ($t156) { break 2; }
F968::run(($l16 + 10912) & 0xFFFFFFFF);
$t157 = __loadI32($l16 + 11104);
$t158 = __loadI64($l16 + 11112);
$t159 = __loadI64($l16 + 11120);
F852::run($t157, $t158, $t159);
__storeI64($l16 + 11120, $l35);
__storeI64($l16 + 11112, $l25);
__storeI32($l16 + 11108, $l3);
__storeI32($l16 + 11104, $l2);
do {
$t160 = __loadI64($l16 + 11144);
$t161 = ($t160 === 0);
if ($t161) { break 1; }
$t162 = __loadI6432U($l16 + 11128);
F70::run($t162);
} while (false);
__storeI32($l16 + 11128, $l10);
$t163 = __loadI64($l16 + 11584);
__storeI64($l16 + 11132, $t163);
$t164 = __loadI32($l16 + 11592);
__storeI32($l16 + 11140, $t164);
__storeI64($l16 + 11144, $l33);
$t165 = __loadI64($l16 + 18632);
$l25 = $t165;
$l2 = ($l25 & 0xFFFFFFFF);
$t166 = __loadI32($l16 + 18624);
$l9 = $t166;
do {
$t167 = __loadI64($l16 + 18640);
$l33 = $t167;
$t168 = __ltu64($l25, $l33);
if ($t168) { break 1; }
F180::run(($l16 + 56) & 0xFFFFFFFF, $l9, $l25, $l33, 672, 3216604467);
__storeI64($l16 + 18624, 0);
$t169 = __loadI32($l16 + 56);
$l9 = $t169;
__storeI32($l16 + 18624, $l9);
$t170 = __loadI64($l16 + 64);
__storeI64($l16 + 18640, $t170);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + (__mul32($l2, 672))) & 0xFFFFFFFF, ($l16 + 10912) & 0xFFFFFFFF, 672);
__storeI64($l16 + 18632, __add64($l25, 1));
$t171 = __ltu64($l25, $l20);
if ($t171) { break 8; }
__storeI32((($l9 + (__mul32($l18, 672))) & 0xFFFFFFFF) + 660, $l2);
break 3;
} while (false);
$l19 = ($l16 + 17024) & 0xFFFFFFFF;
do {
$t172 = __loadI328U($l16 + 17024);
$t173 = ($t172 !== 1);
if ($t173) { break 1; }
F444::run($l19);
} while (false);
__fill($__bloodpdfEngineM, $l19, 0, 128);
$t174 = __loadI32($l16 + 18720);
$t175 = __loadI64($l16 + 18728);
$t176 = __loadI64($l16 + 18736);
F446::run($t174, $t175, $t176);
__storeI64($l16 + 18736, 0);
__storeI64($l16 + 18728, 0);
__storeI64($l16 + 18720, 0);
$t177 = __loadI32($l16 + 18744);
$t178 = __loadI64($l16 + 18752);
$t179 = __loadI64($l16 + 18760);
F446::run($t177, $t178, $t179);
__storeI64($l16 + 18760, 0);
__storeI64($l16 + 18752, 0);
__storeI64($l16 + 18744, 0);
$l19 = ($l16 + 18768) & 0xFFFFFFFF;
do {
$t180 = __loadI64($l16 + 18784);
$t181 = ($t180 === 0);
if ($t181) { break 1; }
$t182 = __loadI6432U($l16 + 18768);
F70::run($t182);
} while (false);
__storeI64($l19 + 16, 0);
__storeI64($l19 + 8, 0);
__storeI64($l19, 0);
$l19 = ($l16 + 18792) & 0xFFFFFFFF;
$t183 = __loadI64($l16 + 18808);
$t184 = (((int)(($t183 === 0))) === 0);
if ($t184) { break 10; }
break 11;
} while (false);
do {
$t185 = ($l33 === 0);
if ($t185) { break 1; }
F70::run($l10);
} while (false);
F852::run($l2, 0, $l35);
} while (false);
F365::run(($l16 + 7976) & 0xFFFFFFFF, ($l16 + 15816) & 0xFFFFFFFF, $l19);
__storeI32($l16 + 10816, 0);
do {
$t186 = __loadI328U($l16 + 8400);
$t187 = ($t186 !== 1);
if ($t187) { break 1; }
F249::run(($l16 + 8400) & 0xFFFFFFFF);
} while (false);
__storeI328($l16 + 8400, 0);
do {
$t188 = __loadI328U($l16 + 8152);
$t189 = ($t188 !== 1);
if ($t189) { break 1; }
F250::run(($l16 + 8152) & 0xFFFFFFFF);
} while (false);
__storeI328($l16 + 8152, 0);
do {
$t190 = __loadI328U($l16 + 8864);
$t191 = ($t190 !== 1);
if ($t191) { break 1; }
F987::run(($l16 + 8864) & 0xFFFFFFFF);
} while (false);
__storeI328($l16 + 8864, 0);
do {
$t192 = __loadI64($l16 + 10392);
$t193 = ($t192 < 1);
if ($t193) { break 1; }
F61::run(($l16 + 10376) & 0xFFFFFFFF);
} while (false);
__storeI64($l16 + 10380, 0);
__storeI32($l16 + 10376, 309776);
__storeI64($l16 + 10388, 0);
__storeI32($l16 + 10396, 0);
$t194 = __loadI32($l16 + 10400);
$t195 = __loadI64($l16 + 10408);
$t196 = __loadI64($l16 + 10416);
F251::run($t194, $t195, $t196);
__storeI64($l16 + 10416, 0);
__storeI64($l16 + 10408, 0);
__storeI64($l16 + 10400, 0);
$t197 = F168::run(($l16 + 15816) & 0xFFFFFFFF, ($l16 + 7976) & 0xFFFFFFFF);
__storeI32($l16 + 15772, $t197);
$t198 = __loadI64($l16 + 18632);
$l25 = $t198;
$t199 = !__ltu64($l20, $l25);
if ($t199) { break 6; }
$t200 = __loadI32($l16 + 18624);
$l19 = $t200;
do {
$t201 = __loadI64($l16 + 18640);
$t202 = ($t201 !== 0);
if ($t202) { break 1; }
__storeI64($l16 + 19368, 0);
__storeI64($l16 + 19384, 0);
__storeI64($l16 + 19376, $l25);
__storeI32($l16 + 19368, $l19);
F255::run(($l16 + 19368) & 0xFFFFFFFF, $l25, $l25, 3216604467);
__storeI64($l16 + 18624, 0);
$t203 = __loadI32($l16 + 19368);
$l19 = $t203;
__storeI32($l16 + 18624, $l19);
$t204 = __loadI64($l16 + 19384);
__storeI64($l16 + 18640, $t204);
$t205 = __loadI64($l16 + 19376);
__storeI64($l16 + 18632, $t205);
} while (false);
$l18 = __mul32($l18, 672);
$l19 = ($l19 + $l18) & 0xFFFFFFFF;
$t206 = __loadI32($l19 + 192);
$t207 = __loadI64($l19 + 200);
$t208 = __loadI64($l19 + 208);
F852::run($t206, $t207, $t208);
__storeI64($l19 + 208, 0);
__storeI64($l19 + 200, 0);
__storeI64($l19 + 192, 0);
$t209 = __loadI32($l16 + 18624);
$l18 = ($t209 + $l18) & 0xFFFFFFFF;
$l19 = ($l18 + 216) & 0xFFFFFFFF;
do {
$t210 = __loadI64($l18 + 232);
$t211 = ($t210 === 0);
if ($t211) { break 1; }
$t212 = __loadI6432U($l19);
F70::run($t212);
} while (false);
__storeI64($l19 + 16, 0);
__storeI64($l19 + 8, 0);
__storeI64($l19, 0);
$l19 = ($l16 + 17024) & 0xFFFFFFFF;
do {
$t213 = __loadI328U($l16 + 17024);
$t214 = ($t213 !== 1);
if ($t214) { break 1; }
F444::run($l19);
} while (false);
__fill($__bloodpdfEngineM, $l19, 0, 128);
$t215 = __loadI32($l16 + 18720);
$t216 = __loadI64($l16 + 18728);
$t217 = __loadI64($l16 + 18736);
F446::run($t215, $t216, $t217);
__storeI64($l16 + 18736, 0);
__storeI64($l16 + 18728, 0);
__storeI64($l16 + 18720, 0);
$t218 = __loadI32($l16 + 18744);
$t219 = __loadI64($l16 + 18752);
$t220 = __loadI64($l16 + 18760);
F446::run($t218, $t219, $t220);
__storeI64($l16 + 18760, 0);
__storeI64($l16 + 18752, 0);
__storeI64($l16 + 18744, 0);
$l19 = ($l16 + 18768) & 0xFFFFFFFF;
do {
$t221 = __loadI64($l16 + 18784);
$t222 = ($t221 === 0);
if ($t222) { break 1; }
$t223 = __loadI6432U($l16 + 18768);
F70::run($t223);
} while (false);
__storeI64($l19 + 16, 0);
__storeI64($l19 + 8, 0);
__storeI64($l19, 0);
$l19 = ($l16 + 18792) & 0xFFFFFFFF;
$t224 = __loadI64($l16 + 18808);
$t225 = ($t224 === 0);
if ($t225) { break 9; }
break 8;
} while (false);
F41::run(1608302233, 157);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1608302233, 373);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1608302233, 480);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1608302233, 494);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1608302233, 541);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1608302233, 588);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t226 = F254::run(($l16 + 15688) & 0xFFFFFFFF, ($l16 + 18624) & 0xFFFFFFFF);
$l20 = $t226;
$t227 = __loadI64($l16 + 18632);
$l25 = $t227;
$t228 = !__ltu64($l20, $l25);
if ($t228) { break 1; }
$t229 = __loadI32($l16 + 18624);
$l18 = $t229;
do {
$t230 = __loadI64($l16 + 18640);
$t231 = ($t230 !== 0);
if ($t231) { break 1; }
__storeI64($l16 + 19416, 0);
__storeI64($l16 + 19432, 0);
__storeI64($l16 + 19424, $l25);
__storeI32($l16 + 19416, $l18);
F255::run(($l16 + 19416) & 0xFFFFFFFF, $l25, $l25, 3216604467);
__storeI64($l16 + 18624, 0);
$t232 = __loadI32($l16 + 19416);
$l18 = $t232;
__storeI32($l16 + 18624, $l18);
$t233 = __loadI64($l16 + 19432);
__storeI64($l16 + 18640, $t233);
$t234 = __loadI64($l16 + 19424);
__storeI64($l16 + 18632, $t234);
} while (false);
$l10 = ($l20 & 0xFFFFFFFF);
__storeI32((($l18 + (__mul32($l10, 672))) & 0xFFFFFFFF) + 656, $l19);
$t235 = __loadF64($l16 + 18616);
$l12 = $t235;
$t236 = __loadF64($l16 + 18608);
$l5 = $t236;
__fill($__bloodpdfEngineM, ($l16 + 4296) & 0xFFFFFFFF, 0, 96);
F986::run(($l16 + 12336) & 0xFFFFFFFF, ($l16 + 15816) & 0xFFFFFFFF, $l3, $l19, $l5, $l12, ($l16 + 4296) & 0xFFFFFFFF);
$t237 = __loadI32($l16 + 12340);
$l2 = $t237;
$t238 = __loadI32($l16 + 12336);
$l19 = $t238;
__storeI64($l16 + 12336, 0);
$t239 = __loadI64($l16 + 12344);
$l25 = $t239;
__storeI64($l16 + 12344, 0);
$t240 = __loadI64($l16 + 12352);
$l33 = $t240;
__storeI64($l16 + 12352, 0);
$t241 = __loadI32($l16 + 12372);
$l18 = $t241;
$t242 = __loadI64($l16 + 12364);
$l35 = $t242;
__storeI64($l16 + 12368, 0);
$t243 = __loadI32($l16 + 12360);
$l9 = $t243;
__storeI64($l16 + 12360, 0);
__storeI64($l16 + 12320, $l35);
__storeI32($l16 + 12328, $l18);
$t244 = __loadI64($l16 + 12376);
$l35 = $t244;
__storeI64($l16 + 12376, 0);
do {
$t245 = ($l25 === 0);
if ($t245) { break 1; }
F968::run(($l16 + 11648) & 0xFFFFFFFF);
$t246 = __loadI32($l16 + 11840);
$t247 = __loadI64($l16 + 11848);
$t248 = __loadI64($l16 + 11856);
F852::run($t246, $t247, $t248);
__storeI64($l16 + 11856, $l33);
__storeI64($l16 + 11848, $l25);
__storeI32($l16 + 11844, $l2);
__storeI32($l16 + 11840, $l19);
do {
$t249 = __loadI64($l16 + 11880);
$t250 = ($t249 === 0);
if ($t250) { break 1; }
$t251 = __loadI6432U($l16 + 11864);
F70::run($t251);
} while (false);
__storeI32($l16 + 11864, $l9);
$t252 = __loadI64($l16 + 12320);
__storeI64($l16 + 11868, $t252);
$t253 = __loadI32($l16 + 12328);
__storeI32($l16 + 11876, $t253);
__storeI64($l16 + 11880, $l35);
$t254 = __loadI64($l16 + 18632);
$l25 = $t254;
$l18 = ($l25 & 0xFFFFFFFF);
$t255 = __loadI32($l16 + 18624);
$l19 = $t255;
do {
$t256 = __loadI64($l16 + 18640);
$l33 = $t256;
$t257 = __ltu64($l25, $l33);
if ($t257) { break 1; }
F180::run(($l16 + 40) & 0xFFFFFFFF, $l19, $l25, $l33, 672, 3216604467);
__storeI64($l16 + 18624, 0);
$t258 = __loadI32($l16 + 40);
$l19 = $t258;
__storeI32($l16 + 18624, $l19);
$t259 = __loadI64($l16 + 48);
__storeI64($l16 + 18640, $t259);
} while (false);
__copy($__bloodpdfEngineM, ($l19 + (__mul32($l18, 672))) & 0xFFFFFFFF, ($l16 + 11648) & 0xFFFFFFFF, 672);
__storeI64($l16 + 18632, __add64($l25, 1));
$t260 = __ltu64($l25, $l20);
if ($t260) { break 3; }
__storeI32((($l19 + (__mul32($l10, 672))) & 0xFFFFFFFF) + 660, $l18);
break 4;
} while (false);
do {
$t261 = ($l35 === 0);
if ($t261) { break 1; }
F70::run($l9);
} while (false);
F852::run($l19, 0, $l33);
break 3;
} while (false);
F41::run(1608302233, 417);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1608302233, 463);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l19 = ($l16 + 17024) & 0xFFFFFFFF;
do {
$t262 = __loadI328U($l16 + 17024);
$t263 = ($t262 !== 1);
if ($t263) { break 1; }
F444::run($l19);
} while (false);
__fill($__bloodpdfEngineM, $l19, 0, 128);
$t264 = __loadI32($l16 + 18720);
$t265 = __loadI64($l16 + 18728);
$t266 = __loadI64($l16 + 18736);
F446::run($t264, $t265, $t266);
__storeI64($l16 + 18736, 0);
__storeI64($l16 + 18728, 0);
__storeI64($l16 + 18720, 0);
$t267 = __loadI32($l16 + 18744);
$t268 = __loadI64($l16 + 18752);
$t269 = __loadI64($l16 + 18760);
F446::run($t267, $t268, $t269);
__storeI64($l16 + 18760, 0);
__storeI64($l16 + 18752, 0);
__storeI64($l16 + 18744, 0);
$l19 = ($l16 + 18768) & 0xFFFFFFFF;
do {
$t270 = __loadI64($l16 + 18784);
$t271 = ($t270 === 0);
if ($t271) { break 1; }
$t272 = __loadI6432U($l16 + 18768);
F70::run($t272);
} while (false);
__storeI64($l19 + 16, 0);
__storeI64($l19 + 8, 0);
__storeI64($l19, 0);
$l19 = ($l16 + 18792) & 0xFFFFFFFF;
$t273 = __loadI64($l16 + 18808);
$t274 = ($t273 === 0);
if ($t274) { break 2; }
} while (false);
$t275 = __loadI32($l16 + 18792);
F70::run($t275);
} while (false);
$l25 = 0;
__storeI64($l19 + 16, 0);
__storeI64($l19 + 8, 0);
__storeI64($l19, 0);
$t276 = __loadI32($l16 + 18816);
$t277 = __loadI64($l16 + 18824);
$t278 = __loadI64($l16 + 18832);
F443::run($t276, $t277, $t278);
__storeI64($l16 + 18832, 0);
__storeI64($l16 + 18824, 0);
__storeI64($l16 + 18816, 0);
$t279 = __loadI32($l16 + 18840);
$t280 = __loadI64($l16 + 18848);
$t281 = __loadI64($l16 + 18856);
F447::run($t279, $t280, $t281);
__storeI64($l16 + 18856, 0);
__storeI64($l16 + 18848, 0);
__storeI64($l16 + 18840, 0);
$l19 = ($l16 + 18256) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l16 + 104) & 0xFFFFFFFF, $l19, 96);
$l2 = 0;
__fill($__bloodpdfEngineM, $l19, 0, 96);
F593::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l16 + 104) & 0xFFFFFFFF, 96);
$t282 = __loadI328U($l16 + 19104);
$t283 = __loadI328U($l16 + 19105);
$l10 = ($l16 + 18864) & 0xFFFFFFFF;
F549::run($t282, $t283, $l10);
$l3 = ($l16 + 18984) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$t284 = __loadI64($l16 + 18992);
$t285 = ($t284 === 0);
if ($t285) { break 1; }
__copy($__bloodpdfEngineM, $l32, ($l16 + 17176) & 0xFFFFFFFF, 272);
F480::run($l32);
$t286 = __loadI64($l16 + 17168);
__storeI64($l31 + 16, $t286);
$t287 = __loadI64($l16 + 17160);
__storeI64($l31 + 8, $t287);
$t288 = __loadI64($l16 + 17152);
__storeI64($l31, $t288);
F853::run($l31);
__copy($__bloodpdfEngineM, $l30, ($l16 + 16128) & 0xFFFFFFFF, 128);
F988::run($l30);
__copy($__bloodpdfEngineM, $l29, ($l16 + 16256) & 0xFFFFFFFF, 128);
F988::run($l29);
__copy($__bloodpdfEngineM, $l28, $l17, 128);
F441::run($l28);
$t289 = __loadI64($l1 + 24);
__storeI64($l21 + 24, $t289);
$t290 = __loadI64($l1 + 16);
__storeI64($l21 + 16, $t290);
$t291 = __loadI64($l1 + 8);
__storeI64($l21 + 8, $t291);
$t292 = __loadI64($l1);
__storeI64($l21, $t292);
$l36 = 0;
do {
$t293 = __loadI64($l16 + 18680);
$l35 = $t293;
$t294 = ($l35 === 0);
if ($t294) { break 1; }
F414::run(($l16 + 24) & 0xFFFFFFFF, 96, $l35, 3739929251);
$t295 = __loadI64($l16 + 18680);
$l25 = $t295;
$t296 = __loadI32($l16 + 24);
$l2 = $t296;
$t297 = __loadI64($l16 + 32);
$l36 = $t297;
} while (false);
$l17 = 0;
$t298 = __loadI64($l16 + 18688);
$l33 = $t298;
$t299 = __loadI32($l16 + 18672);
$l4 = $t299;
$l20 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t300 = ($l35 === $l20);
if ($t300) { break 2; }
$t301 = !__ltu64($l20, $l25);
if ($t301) { break 5; }
do {
$t302 = ($l33 !== 0);
if ($t302) { break 1; }
__storeI64($l16 + 624, 0);
__storeI64($l16 + 640, 0);
__storeI64($l16 + 632, $l25);
__storeI32($l16 + 624, $l4);
F989::run(($l16 + 624) & 0xFFFFFFFF, $l25, $l25);
$t303 = __loadI64($l16 + 640);
$l33 = $t303;
__storeI64($l16 + 18688, $l33);
$t304 = __loadI64($l16 + 632);
$l25 = $t304;
__storeI64($l16 + 18680, $l25);
$t305 = __loadI32($l16 + 624);
$l4 = $t305;
__storeI32($l16 + 18672, $l4);
} while (false);
$l19 = ($l4 + $l17) & 0xFFFFFFFF;
$t306 = __loadI64($l19 + 16);
__storeI64($l16 + 19504, $t306);
$t307 = __loadI64($l19 + 8);
__storeI64($l16 + 19496, $t307);
$t308 = __loadI64($l19);
__storeI64($l16 + 19488, $t308);
__storeI64($l19, 0);
__storeI64($l19 + 8, 0);
__storeI64($l19 + 16, 0);
$t309 = !__ltu64($l20, $l25);
if ($t309) { break 6; }
do {
$t310 = ($l33 !== 0);
if ($t310) { break 1; }
__storeI64($l16 + 528, 0);
__storeI64($l16 + 544, 0);
__storeI64($l16 + 536, $l25);
__storeI32($l16 + 528, $l4);
F989::run(($l16 + 528) & 0xFFFFFFFF, $l25, $l25);
$t311 = __loadI64($l16 + 544);
$l33 = $t311;
__storeI64($l16 + 18688, $l33);
$t312 = __loadI64($l16 + 536);
$l25 = $t312;
__storeI64($l16 + 18680, $l25);
$t313 = __loadI32($l16 + 528);
$l4 = $t313;
__storeI32($l16 + 18672, $l4);
} while (false);
$l19 = ($l4 + $l17) & 0xFFFFFFFF;
$l21 = ($l19 + 40) & 0xFFFFFFFF;
$t314 = __loadI64($l21);
__storeI64($l16 + 19480, $t314);
$l18 = ($l19 + 32) & 0xFFFFFFFF;
$t315 = __loadI64($l18);
__storeI64($l16 + 19472, $t315);
$l9 = ($l19 + 24) & 0xFFFFFFFF;
$t316 = __loadI64($l9);
__storeI64($l16 + 19464, $t316);
__storeI64($l9, 0);
__storeI64($l18, 0);
__storeI64($l21, 0);
$t317 = !__ltu64($l20, $l25);
if ($t317) { break 7; }
__copy($__bloodpdfEngineM, ($l16 + 896) & 0xFFFFFFFF, $l19, 96);
F813::run(($l16 + 896) & 0xFFFFFFFF);
do {
$t318 = __ltu64($l20, $l36);
if ($t318) { break 1; }
F180::run(($l16 + 8) & 0xFFFFFFFF, $l2, $l20, $l36, 96, 3739929251);
$t319 = __loadI32($l16 + 8);
$l2 = $t319;
$t320 = __loadI64($l16 + 16);
$l36 = $t320;
} while (false);
__copy($__bloodpdfEngineM, ($l2 + $l17) & 0xFFFFFFFF, ($l16 + 896) & 0xFFFFFFFF, 96);
do {
$t321 = ($l33 !== 0);
if ($t321) { break 1; }
__storeI64($l16 + 19512, 0);
__storeI64($l16 + 19528, 0);
__storeI64($l16 + 19520, $l25);
__storeI32($l16 + 19512, $l4);
F989::run(($l16 + 19512) & 0xFFFFFFFF, $l25, $l25);
$t322 = __loadI64($l16 + 19528);
$l33 = $t322;
__storeI64($l16 + 18688, $l33);
$t323 = __loadI64($l16 + 19520);
$l25 = $t323;
__storeI64($l16 + 18680, $l25);
$t324 = __loadI32($l16 + 19512);
$l4 = $t324;
__storeI32($l16 + 18672, $l4);
} while (false);
do {
$l19 = ($l4 + $l17) & 0xFFFFFFFF;
$t325 = __loadI64((($l19 + 16) & 0xFFFFFFFF));
$t326 = ($t325 === 0);
if ($t326) { break 1; }
$t327 = __loadI6432U($l19);
F70::run($t327);
} while (false);
$t328 = __loadI64($l16 + 19504);
__storeI64($l19 + 16, $t328);
$t329 = __loadI64($l16 + 19496);
__storeI64($l19 + 8, $t329);
$t330 = __loadI64($l16 + 19488);
__storeI64($l19, $t330);
$l21 = ($l19 + 24) & 0xFFFFFFFF;
do {
$t331 = __loadI64((($l19 + 40) & 0xFFFFFFFF));
$t332 = ($t331 === 0);
if ($t332) { break 1; }
$t333 = __loadI6432U($l21);
F70::run($t333);
} while (false);
$t334 = __loadI64($l16 + 19480);
__storeI64($l21 + 16, $t334);
$t335 = __loadI64($l16 + 19472);
__storeI64($l21 + 8, $t335);
$t336 = __loadI64($l16 + 19464);
__storeI64($l21, $t336);
$l20 = __add64($l20, 1);
$l17 = ($l17 + 96) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l16 + 7928, $l36);
__storeI64($l16 + 7920, $l35);
__storeI32($l16 + 7916, 0);
__storeI32($l16 + 7912, $l2);
__copy($__bloodpdfEngineM, $l27, ($l16 + 17872) & 0xFFFFFFFF, 128);
F441::run($l27);
$t337 = __loadI64($l3 + 16);
__storeI64($l26 + 16, $t337);
$t338 = __loadI64($l3 + 8);
__storeI64($l26 + 8, $t338);
$t339 = __loadI64($l3);
__storeI64($l26, $t339);
__storeI64($l3, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3 + 16, 0);
__storeF64($l16 + 7968, $l8);
__storeF64($l16 + 7960, $l7);
$l21 = 1;
break 2;
} while (false);
$t340 = __loadI32($l16 + 18984);
$t341 = __loadI64($l16 + 19000);
F449::run($t340, 0, $t341);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l21 = 0;
} while (false);
$l19 = ($l16 + 18888) & 0xFFFFFFFF;
do {
do {
$t342 = __loadI64($l16 + 18896);
$t343 = ($t342 === 0);
if ($t343) { break 1; }
$t344 = __loadI32($l16 + 18648);
$t345 = __loadI64($l16 + 18656);
$t346 = __loadI64($l16 + 18664);
F445::run($t344, $t345, $t346);
__storeI64($l11 + 16, 0);
__storeI64($l11 + 8, 0);
__storeI64($l11, 0);
__storeI64($l16 + 5320, 0);
__storeI64($l16 + 5328, 0);
__storeI64($l16 + 5336, 0);
__storeI64($l16 + 5248, 0);
__storeI64($l16 + 5256, 0);
__storeI64($l16 + 5264, 0);
$l17 = 0;
__fill($__bloodpdfEngineM, ($l16 + 6304) & 0xFFFFFFFF, 0, 256);
__fill($__bloodpdfEngineM, ($l16 + 6936) & 0xFFFFFFFF, 0, 128);
__storeI64($l16 + 6792, 0);
__storeI64($l16 + 6784, 0);
__storeI64($l16 + 6776, 0);
__fill($__bloodpdfEngineM, ($l16 + 6800) & 0xFFFFFFFF, 0, 128);
__storeI32($l16 + 6768, 0);
__storeI64($l16 + 6760, 0);
__storeI64($l16 + 6752, 0);
__storeI64($l16 + 6744, 0);
__fill($__bloodpdfEngineM, ($l16 + 6568) & 0xFFFFFFFF, 0, 176);
__fill($__bloodpdfEngineM, ($l16 + 6096) & 0xFFFFFFFF, 0, 208);
$l4 = ($l16 + 17176) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l16 + 5824) & 0xFFFFFFFF, $l4, 272);
__fill($__bloodpdfEngineM, $l4, 0, 272);
$t347 = __loadI64($l16 + 17168);
__storeI64($l16 + 5312, $t347);
$t348 = __loadI64($l16 + 17160);
__storeI64($l16 + 5304, $t348);
$t349 = __loadI64($l16 + 17152);
__storeI64($l16 + 5296, $t349);
__storeI64($l16 + 17152, 0);
__storeI64($l16 + 17160, 0);
__storeI64($l16 + 17168, 0);
$l4 = ($l16 + 16128) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l16 + 5696) & 0xFFFFFFFF, $l4, 128);
__fill($__bloodpdfEngineM, $l4, 0, 128);
$l4 = ($l16 + 16256) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l16 + 5568) & 0xFFFFFFFF, $l4, 128);
__fill($__bloodpdfEngineM, $l4, 0, 128);
$t350 = __loadI64($l19);
$l20 = $t350;
__storeI64($l19, 0);
$t351 = __loadI64($l19 + 8);
$l25 = $t351;
__storeI64($l19 + 8, 0);
$t352 = __loadI64($l19 + 16);
$l33 = $t352;
__storeI64($l19 + 16, 0);
$t353 = __loadI64($l1 + 24);
__storeI64($l16 + 5368, $t353);
$t354 = __loadI64($l1 + 16);
__storeI64($l16 + 5360, $t354);
$t355 = __loadI64($l1 + 8);
__storeI64($l16 + 5352, $t355);
$t356 = __loadI64($l1);
__storeI64($l16 + 5344, $t356);
__storeI64($l16 + 5272, $l20);
__storeI64($l16 + 5280, $l25);
__storeI64($l16 + 5288, $l33);
$t357 = __loadI64($l16 + 18912);
__storeI64($l16 + 5224, $t357);
$t358 = __loadI64($l16 + 18920);
__storeI64($l16 + 5232, $t358);
$t359 = __loadI64($l16 + 18928);
__storeI64($l16 + 5240, $t359);
__storeI64($l16 + 18912, 0);
__storeI64($l16 + 18928, 0);
__storeI64($l16 + 18920, 0);
__copy($__bloodpdfEngineM, ($l16 + 5472) & 0xFFFFFFFF, ($l16 + 18352) & 0xFFFFFFFF, 96);
$t360 = __loadI32($l16 + 19076);
$l19 = $t360;
__copy($__bloodpdfEngineM, ($l16 + 5376) & 0xFFFFFFFF, ($l16 + 18448) & 0xFFFFFFFF, 96);
$l4 = 1;
$t361 = __loadI32($l16 + 19080);
$l18 = $t361;
break 2;
} while (false);
$t362 = __loadI32($l16 + 18888);
$t363 = __loadI64($l16 + 18904);
F448::run($t362, 0, $t363);
__storeI64($l19 + 16, 0);
__storeI64($l19 + 8, 0);
__storeI64($l19, 0);
$l19 = ($l16 + 18912) & 0xFFFFFFFF;
do {
$t364 = __loadI64($l16 + 18928);
$t365 = ($t364 === 0);
if ($t365) { break 1; }
$t366 = __loadI6432U($l16 + 18912);
F70::run($t366);
} while (false);
__storeI64($l19 + 16, 0);
__storeI64($l19 + 8, 0);
__storeI64($l19, 0);
$l17 = 1;
do {
$t367 = __loadI328U($l16 + 19107);
$t368 = ($t367 !== 1);
if ($t368) { break 1; }
$l19 = ($l16 + 17176) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l16 + 4952) & 0xFFFFFFFF, $l19, 272);
$l4 = 0;
__fill($__bloodpdfEngineM, $l19, 0, 272);
$t369 = __loadI64($l16 + 17168);
__storeI64($l16 + 4648, $t369);
$t370 = __loadI64($l16 + 17160);
__storeI64($l16 + 4640, $t370);
$t371 = __loadI64($l16 + 17152);
__storeI64($l16 + 4632, $t371);
__storeI64($l16 + 17152, 0);
__storeI64($l16 + 17160, 0);
__storeI64($l16 + 17168, 0);
$l19 = ($l16 + 16128) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l16 + 4816) & 0xFFFFFFFF, $l19, 128);
__fill($__bloodpdfEngineM, $l19, 0, 128);
$l19 = ($l16 + 16256) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l16 + 4688) & 0xFFFFFFFF, $l19, 128);
__fill($__bloodpdfEngineM, $l19, 0, 128);
$t372 = __loadI64($l11);
$l20 = $t372;
__storeI64($l11, 0);
$t373 = __loadI64($l11 + 8);
$l25 = $t373;
__storeI64($l11 + 8, 0);
$t374 = __loadI64($l11 + 16);
$l33 = $t374;
__storeI64($l11 + 16, 0);
$t375 = __loadI64($l1 + 24);
__storeI64($l16 + 4680, $t375);
$t376 = __loadI64($l1 + 16);
__storeI64($l16 + 4672, $t376);
$t377 = __loadI64($l1 + 8);
__storeI64($l16 + 4664, $t377);
$t378 = __loadI64($l1);
__storeI64($l16 + 4656, $t378);
__storeI64($l16 + 4608, $l20);
__storeI64($l16 + 4616, $l25);
__storeI64($l16 + 4624, $l33);
break 2;
} while (false);
$l19 = ($l16 + 17152) & 0xFFFFFFFF;
do {
$t379 = __loadI64($l16 + 17168);
$t380 = ($t379 === 0);
if ($t380) { break 1; }
$t381 = __loadI6432U($l16 + 17152);
F70::run($t381);
} while (false);
__storeI64($l19 + 16, 0);
__storeI64($l19 + 8, 0);
__storeI64($l19, 0);
$t382 = __loadI32($l16 + 18648);
$t383 = __loadI64($l16 + 18656);
$t384 = __loadI64($l16 + 18664);
F445::run($t382, $t383, $t384);
__storeI64($l11 + 16, 0);
__storeI64($l11 + 8, 0);
__storeI64($l11, 0);
$l4 = 0;
$l17 = 0;
} while (false);
__copy($__bloodpdfEngineM, ($l0 + 4168) & 0xFFFFFFFF, ($l16 + 15688) & 0xFFFFFFFF, 104);
$t385 = __loadI64($l16 + 18712);
__storeI64($l0 + 4288, $t385);
$t386 = __loadI64($l16 + 18704);
__storeI64($l0 + 4280, $t386);
$t387 = __loadI64($l16 + 18696);
__storeI64($l0 + 4272, $t387);
__storeI64($l16 + 18696, 0);
__storeI64($l16 + 18704, 0);
__storeI64($l16 + 18712, 0);
__copy($__bloodpdfEngineM, ($l0 + 3432) & 0xFFFFFFFF, ($l16 + 15816) & 0xFFFFFFFF, 312);
__fill($__bloodpdfEngineM, ($l16 + 15816) & 0xFFFFFFFF, 0, 312);
$l9 = ($l16 + 17696) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l0 + 3992) & 0xFFFFFFFF, $l9, 176);
__fill($__bloodpdfEngineM, $l9, 0, 176);
__copy($__bloodpdfEngineM, ($l0 + 3744) & 0xFFFFFFFF, $l34, 248);
__fill($__bloodpdfEngineM, $l34, 0, 248);
$t388 = __loadI64($l16 + 18640);
__storeI64($l0 + 4312, $t388);
$t389 = __loadI64($l16 + 18632);
__storeI64($l0 + 4304, $t389);
$t390 = __loadI64($l16 + 18624);
__storeI64($l0 + 4296, $t390);
$t391 = __loadI64($l16 + 18672);
__storeI64($l0 + 4320, $t391);
$t392 = __loadI64($l16 + 18680);
__storeI64($l0 + 4328, $t392);
$t393 = __loadI64($l16 + 18688);
__storeI64($l0 + 4336, $t393);
$t394 = __loadI64($l10);
__storeI64($l0 + 4344, $t394);
$t395 = __loadI64($l10 + 8);
__storeI64($l0 + 4352, $t395);
$t396 = __loadI64($l10 + 16);
__storeI64($l0 + 4360, $t396);
__storeI64($l16 + 18624, 0);
__storeI64($l16 + 18632, 0);
__storeI64($l16 + 18640, 0);
__storeI64($l16 + 18672, 0);
__storeI64($l16 + 18680, 0);
__storeI64($l16 + 18688, 0);
__storeI64($l10, 0);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 8, 0);
$t397 = __loadI64($l16 + 18952);
__storeI64($l0 + 4384, $t397);
$t398 = __loadI64($l16 + 18944);
__storeI64($l0 + 4376, $t398);
$t399 = __loadI64($l16 + 18936);
__storeI64($l0 + 4368, $t399);
__storeI64($l16 + 18952, 0);
__storeI64($l16 + 18944, 0);
__storeI64($l16 + 18936, 0);
$t400 = __loadI64($l16 + 18976);
__storeI64($l0 + 4408, $t400);
$t401 = __loadI64($l16 + 18968);
__storeI64($l0 + 4400, $t401);
$t402 = __loadI64($l16 + 18960);
__storeI64($l0 + 4392, $t402);
__storeI64($l16 + 18976, 0);
__storeI64($l16 + 18968, 0);
__storeI64($l16 + 18960, 0);
__storeI328($l0 + 8, 1);
__storeI328($l0, $l4);
__copy($__bloodpdfEngineM, ($l0 + 9) & 0xFFFFFFFF, ($l16 + 6929) & 0xFFFFFFFF, 135);
__copy($__bloodpdfEngineM, ($l0 + 144) & 0xFFFFFFFF, ($l16 + 6800) & 0xFFFFFFFF, 128);
$t403 = __loadI64($l16 + 6792);
__storeI64($l0 + 288, $t403);
$t404 = __loadI64($l16 + 6784);
__storeI64($l0 + 280, $t404);
$t405 = __loadI64($l16 + 6776);
__storeI64($l0 + 272, $t405);
$t406 = __loadI64($l16 + 6744);
__storeI64($l0 + 296, $t406);
$t407 = __loadI64($l16 + 6752);
__storeI64($l0 + 304, $t407);
$t408 = __loadI64($l16 + 6760);
__storeI64($l0 + 312, $t408);
$t409 = __loadI32($l16 + 6768);
__storeI32($l0 + 320, $t409);
__copy($__bloodpdfEngineM, ($l0 + 324) & 0xFFFFFFFF, ($l16 + 6564) & 0xFFFFFFFF, 180);
__copy($__bloodpdfEngineM, ($l0 + 504) & 0xFFFFFFFF, ($l16 + 6304) & 0xFFFFFFFF, 256);
__copy($__bloodpdfEngineM, ($l0 + 760) & 0xFFFFFFFF, ($l16 + 6096) & 0xFFFFFFFF, 208);
__storeI64($l0 + 976, 4194304);
__storeI64($l0 + 968, 32);
__copy($__bloodpdfEngineM, ($l0 + 984) & 0xFFFFFFFF, ($l16 + 5824) & 0xFFFFFFFF, 272);
__copy($__bloodpdfEngineM, ($l0 + 1256) & 0xFFFFFFFF, ($l16 + 5696) & 0xFFFFFFFF, 128);
__copy($__bloodpdfEngineM, ($l0 + 1384) & 0xFFFFFFFF, ($l16 + 5568) & 0xFFFFFFFF, 128);
__copy($__bloodpdfEngineM, ($l0 + 1512) & 0xFFFFFFFF, ($l16 + 5472) & 0xFFFFFFFF, 96);
__copy($__bloodpdfEngineM, ($l0 + 1608) & 0xFFFFFFFF, ($l16 + 5376) & 0xFFFFFFFF, 96);
$t410 = __loadI64($l16 + 5368);
__storeI64($l0 + 1728, $t410);
$t411 = __loadI64($l16 + 5360);
__storeI64($l0 + 1720, $t411);
$t412 = __loadI64($l16 + 5352);
__storeI64($l0 + 1712, $t412);
$t413 = __loadI64($l16 + 5344);
__storeI64($l0 + 1704, $t413);
$t414 = __loadI64($l16 + 5320);
__storeI64($l0 + 1736, $t414);
$t415 = __loadI64($l16 + 5328);
__storeI64($l0 + 1744, $t415);
$t416 = __loadI64($l16 + 5336);
__storeI64($l0 + 1752, $t416);
$t417 = __loadI64($l16 + 5296);
__storeI64($l0 + 1760, $t417);
$t418 = __loadI64($l16 + 5304);
__storeI64($l0 + 1768, $t418);
$t419 = __loadI64($l16 + 5312);
__storeI64($l0 + 1776, $t419);
$t420 = __loadI64($l16 + 5288);
__storeI64($l0 + 1800, $t420);
$t421 = __loadI64($l16 + 5280);
__storeI64($l0 + 1792, $t421);
$t422 = __loadI64($l16 + 5272);
__storeI64($l0 + 1784, $t422);
$t423 = __loadI64($l16 + 5248);
__storeI64($l0 + 1808, $t423);
$t424 = __loadI64($l16 + 5256);
__storeI64($l0 + 1816, $t424);
$t425 = __loadI64($l16 + 5264);
__storeI64($l0 + 1824, $t425);
$t426 = __loadI64($l16 + 5224);
__storeI64($l0 + 1832, $t426);
$t427 = __loadI64($l16 + 5232);
__storeI64($l0 + 1840, $t427);
$t428 = __loadI64($l16 + 5240);
__storeI64($l0 + 1848, $t428);
__storeI328($l0 + 2800, $l17);
__storeI3216($l0 + 1880, 0);
__storeI32($l0 + 1876, $l18);
__storeI32($l0 + 1872, $l19);
__storeF64($l0 + 1864, $l8);
__storeF64($l0 + 1856, $l7);
__copy($__bloodpdfEngineM, ($l0 + 2801) & 0xFFFFFFFF, ($l16 + 4945) & 0xFFFFFFFF, 279);
__copy($__bloodpdfEngineM, ($l0 + 3080) & 0xFFFFFFFF, ($l16 + 4816) & 0xFFFFFFFF, 128);
__copy($__bloodpdfEngineM, ($l0 + 3208) & 0xFFFFFFFF, ($l16 + 4688) & 0xFFFFFFFF, 128);
$t429 = __loadI64($l16 + 4680);
__storeI64($l0 + 3360, $t429);
$t430 = __loadI64($l16 + 4672);
__storeI64($l0 + 3352, $t430);
$t431 = __loadI64($l16 + 4664);
__storeI64($l0 + 3344, $t431);
$t432 = __loadI64($l16 + 4656);
__storeI64($l0 + 3336, $t432);
$t433 = __loadI64($l16 + 4632);
__storeI64($l0 + 3368, $t433);
$t434 = __loadI64($l16 + 4640);
__storeI64($l0 + 3376, $t434);
$t435 = __loadI64($l16 + 4648);
__storeI64($l0 + 3384, $t435);
$t436 = __loadI64($l16 + 4608);
__storeI64($l0 + 3392, $t436);
$t437 = __loadI64($l16 + 4616);
__storeI64($l0 + 3400, $t437);
$t438 = __loadI64($l16 + 4624);
__storeI64($l0 + 3408, $t438);
__storeF64($l0 + 3424, $l8);
__storeF64($l0 + 3416, $l7);
__storeI328($l0 + 1888, $l21);
__copy($__bloodpdfEngineM, ($l0 + 1889) & 0xFFFFFFFF, (($l16 + 7064) & 0xFFFFFFFF) | 1, 911);
F452::run(($l16 + 15816) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l16 + 19536) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1869964625, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1869964625, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1869964625, 24);
throw new \RuntimeException('wasm trap: unreachable');
}
}
