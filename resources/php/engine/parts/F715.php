<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F715 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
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
$l29 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 2816) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI64($l2 + 24);
$l5 = $t0;
__storeI64($l2 + 24, 0);
$t1 = __loadI64($l2 + 32);
$l6 = $t1;
__storeI64($l2 + 32, 0);
$t2 = __loadI64($l2 + 40);
$l7 = $t2;
__storeI64($l2 + 40, 0);
__storeI64($l4 + 1808, $l7);
__storeI64($l4 + 1800, $l6);
__storeI64($l4 + 1792, $l5);
F716::run(($l4 + 176) & 0xFFFFFFFF, ($l4 + 1792) & 0xFFFFFFFF);
$l8 = ((($l4 + 176) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$t3 = __loadI328U($l4 + 176);
$t4 = $t3;
if ($t4) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 2104) & 0xFFFFFFFF, $l8, 712);
$t5 = __loadI64($l1 + 32);
$l6 = $t5;
$l9 = ($l6 & 0xFFFFFFFF);
$l10 = ($l9 + 14) & 0xFFFFFFFF;
$t6 = ($l10 < $l9);
if ($t6) { break 4; }
F59::run(($l4 + 152) & 0xFFFFFFFF, $l2);
$t7 = __loadI64($l4 + 168);
$l5 = $t7;
__storeI64($l4 + 1832, $l5);
$t8 = __loadI64($l4 + 160);
$l7 = $t8;
__storeI64($l4 + 1824, $l7);
$t9 = __loadI64($l4 + 152);
__storeI64($l4 + 1816, $t9);
$l7 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l7;
do {
$t10 = ($l5 < 1);
if ($t10) { break 1; }
F61::run(($l4 + 1816) & 0xFFFFFFFF);
} while (false);
$l11 = (int)(($l7 === 0));
$t11 = $l11;
if ($t11) { break 2; }
F59::run(($l4 + 128) & 0xFFFFFFFF, $l2);
$t12 = __loadI64($l4 + 144);
__storeI64($l4 + 1856, $t12);
$t13 = __loadI64($l4 + 136);
__storeI64($l4 + 1848, $t13);
$t14 = __loadI64($l4 + 128);
__storeI64($l4 + 1840, $t14);
do {
$t15 = __loadI64($l2 + 16);
$t16 = ($t15 < 1);
if ($t16) { break 1; }
F61::run($l2);
} while (false);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
break 3;
} while (false);
$l1 = ($l0 + 8) & 0xFFFFFFFF;
$t17 = __loadI64($l8 + 16);
__storeI64($l1 + 16, $t17);
$t18 = __loadI64($l8 + 8);
__storeI64($l1 + 8, $t18);
$t19 = __loadI64($l8);
__storeI64($l1, $t19);
do {
$t20 = __loadI64($l2 + 16);
$t21 = ($t20 < 1);
if ($t21) { break 1; }
F61::run($l2);
} while (false);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
__storeI328($l0, 1);
break 4;
} while (false);
do {
$t22 = __loadI64($l2 + 16);
$t23 = ($t22 < 1);
if ($t23) { break 1; }
F61::run($l2);
} while (false);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
do {
$t24 = __loadI64($l4 + 2208);
$l5 = $t24;
$t25 = __loadI64($l4 + 2200);
$t26 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t25) === 0);
if ($t26) { break 1; }
$t27 = __loadI64($l4 + 2208);
$l5 = $t27;
__storeI64($l4 + 1856, $l5);
$t28 = __loadI64($l4 + 2200);
__storeI64($l4 + 1848, $t28);
$t29 = __loadI64($l4 + 2192);
__storeI64($l4 + 1840, $t29);
do {
$t30 = ($l5 > 0);
if ($t30) { break 1; }
$t31 = ($l5 !== -5764607523034234880);
if ($t31) { break 3; }
} while (false);
F179::run(($l4 + 1840) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 1856, 0);
__storeI64($l4 + 1848, 10);
__storeI32($l4 + 1844, 0);
__storeI32($l4 + 1840, 269565);
} while (false);
$t32 = __loadI64($l4 + 1856);
__storeI64($l4 + 2096, $t32);
$t33 = __loadI64($l4 + 1848);
__storeI64($l4 + 2088, $t33);
$t34 = __loadI64($l4 + 1840);
__storeI64($l4 + 2080, $t34);
F717::run(($l4 + 104) & 0xFFFFFFFF, ($l4 + 2080) & 0xFFFFFFFF);
$l12 = 0;
__storeI32($l4 + 2060, 0);
$t35 = __loadI64($l4 + 120);
__storeI64($l4 + 2072, $t35);
$t36 = __loadI64($l4 + 112);
__storeI64($l4 + 2064, $t36);
$t37 = __loadI32($l4 + 104);
__storeI32($l4 + 2056, $t37);
$l13 = 1;
$l14 = 0;
do {
$t38 = __loadI328U($l4 + 2112);
$t39 = $t38 & 1;
if ($t39) { break 1; }
$l13 = 1;
$l14 = 0;
$t40 = F718::run(($l4 + 2056) & 0xFFFFFFFF);
$t41 = $t40 & 1;
if ($t41) { break 1; }
$l13 = 0;
$t42 = F719::run(($l4 + 2056) & 0xFFFFFFFF);
$l14 = $t42;
} while (false);
$t43 = __loadI3216U($l2 + 56);
$l15 = $t43;
$t44 = __loadI328U($l2 + 58);
$l16 = $t44;
$t45 = __loadI3216U($l4 + 2804);
$l17 = $t45;
$t46 = __loadI328U($l4 + 2810);
$l8 = $t46;
__fill($__bloodpdfEngineM, ($l4 + 1928) & 0xFFFFFFFF, 0, 128);
F584::run(($l4 + 1928) & 0xFFFFFFFF, 0, 0);
$l5 = 0;
F68::run(($l4 + 88) & 0xFFFFFFFF, 0, 0, 0, 2, 962019231);
$t47 = __loadI64($l4 + 96);
$l18 = $t47;
$t48 = __loadI32($l4 + 88);
$l19 = $t48;
__storeI3216($l19, 0);
$l20 = ($l8 & 1) ? 1 : $l16;
$l21 = (($l15 === 400)) ? $l17 : $l15;
$l7 = 0;
$l22 = 0;
do {
$t49 = __loadI328U($l4 + 2812);
$t50 = ($t49 !== 1);
if ($t50) { break 1; }
$l5 = 9025;
$t51 = F720::run(9025, 2, 962019231);
$l12 = ($t51 & 0xFFFFFFFF);
$l8 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI3216($l8, 32768);
$l8 = ($l8 + 2) & 0xFFFFFFFF;
$l5 = __add64($l5, -1);
$t52 = ($l5 !== 0);
if ($t52) { continue 1; }
break;
}
$l7 = 256;
$t53 = F721::run(256, 8, 962019231);
$l22 = ($t53 & 0xFFFFFFFF);
$l5 = 9025;
} while (false);
$l8 = ($l16) ? $l16 : $l20;
$l20 = ($l11) ? $l21 : $l15;
F722::run(($l4 + 1864) & 0xFFFFFFFF, ($l4 + 2104) & 0xFFFFFFFF, $l6);
do {
$t54 = __loadI328U($l4 + 1864);
$l21 = $t54;
$t55 = ($l21 !== 1);
if ($t55) { break 1; }
$t56 = __loadI32($l1 + 48);
$l23 = $t56;
$l24 = ($l4 + 1872) & 0xFFFFFFFF;
do {
$t57 = __loadI64($l1 + 56);
$l25 = $t57;
$t58 = __loadI64($l1 + 64);
$l26 = $t58;
$t59 = __ltu64($l25, $l26);
if ($t59) { break 1; }
F68::run(($l4 + 72) & 0xFFFFFFFF, $l23, $l25, $l26, 56, 962019231);
$t60 = __loadI32($l4 + 72);
$l23 = $t60;
$t61 = __loadI64($l4 + 80);
$l26 = $t61;
__storeI64($l1 + 48, 0);
__storeI64($l1 + 64, $l26);
__storeI32($l1 + 48, $l23);
} while (false);
__copy($__bloodpdfEngineM, ($l23 + (__mul32((($l25 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF, $l24, 56);
__storeI64($l1 + 56, __add64($l25, 1));
} while (false);
$l3 = $l3 & 1;
$l16 = ($l11) ? $l8 : $l16;
$l15 = ($l15) ? $l20 : $l17;
$l11 = $l14 & 1;
F68::run(($l4 + 56) & 0xFFFFFFFF, 0, 0, 0, 2, 962019231);
$t62 = __loadI64($l4 + 64);
$l25 = $t62;
$t63 = __loadI32($l4 + 56);
$l17 = $t63;
__storeI3216($l17, 65535);
F68::run(($l4 + 40) & 0xFFFFFFFF, 0, 0, 0, 4, 962019231);
$t64 = __loadI64($l4 + 48);
$l26 = $t64;
$t65 = __loadI32($l4 + 40);
$l14 = $t65;
__storeI32($l14, 0);
F68::run(($l4 + 24) & 0xFFFFFFFF, 0, 0, 0, 1, 962019231);
$t66 = __loadI64($l4 + 32);
$l27 = $t66;
$t67 = __loadI32($l4 + 24);
$l20 = $t67;
__storeI328($l20, 0);
$t68 = F721::run(128, 2, 962019231);
$l28 = $t68;
$t69 = __loadI64($l4 + 2072);
__storeI64($l4 + 944, $t69);
$t70 = __loadI64($l4 + 2064);
__storeI64($l4 + 936, $t70);
$t71 = __loadI64($l4 + 2056);
__storeI64($l4 + 928, $t71);
$t72 = __loadI64($l4 + 2080);
__storeI64($l4 + 896, $t72);
$t73 = __loadI64($l4 + 2088);
__storeI64($l4 + 904, $t73);
$t74 = __loadI64($l4 + 2096);
__storeI64($l4 + 912, $t74);
$t75 = __loadF64($l2 + 48);
$l29 = $t75;
__copy($__bloodpdfEngineM, ($l4 + 952) & 0xFFFFFFFF, ($l4 + 2104) & 0xFFFFFFFF, 712);
__copy($__bloodpdfEngineM, ((($l4 + 952) & 0xFFFFFFFF) + 712) & 0xFFFFFFFF, ($l4 + 1928) & 0xFFFFFFFF, 128);
$l2 = ($l28 & 0xFFFFFFFF);
$t76 = __loadI32($l1 + 24);
$l8 = $t76;
do {
$t77 = __loadI64($l1 + 40);
$l28 = $t77;
$t78 = __ltu64($l6, $l28);
if ($t78) { break 1; }
F68::run(($l4 + 8) & 0xFFFFFFFF, $l8, $l6, $l28, 1384, 962019231);
$t79 = __loadI32($l4 + 8);
$l8 = $t79;
$t80 = __loadI64($l4 + 16);
$l28 = $t80;
__storeI64($l1 + 24, 0);
__storeI64($l1 + 40, $l28);
__storeI32($l1 + 24, $l8);
} while (false);
$l8 = ($l8 + (__mul32($l9, 1384))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l8, ($l4 + 952) & 0xFFFFFFFF, 840);
__fill($__bloodpdfEngineM, ($l8 + 840) & 0xFFFFFFFF, 0, 57);
__storeI64($l8 + 1016, $l26);
__storeI64($l8 + 1008, 1);
__storeI32($l8 + 1004, 0);
__storeI32($l8 + 1000, $l14);
__storeI64($l8 + 992, $l25);
__storeI64($l8 + 984, 1);
__storeI32($l8 + 980, 0);
__storeI32($l8 + 976, $l17);
__storeI64($l8 + 968, $l18);
__storeI64($l8 + 960, 1);
__storeI32($l8 + 956, 0);
__storeI32($l8 + 952, $l19);
$t81 = __loadI64($l4 + 944);
__storeI64($l8 + 920, $t81);
$t82 = __loadI64($l4 + 937);
__storeI64($l8 + 913, $t82);
$t83 = __loadI64($l4 + 929);
__storeI64($l8 + 905, $t83);
$t84 = __loadI64($l4 + 921);
__storeI64($l8 + 897, $t84);
$t85 = __loadI64($l4 + 896);
__storeI64($l8 + 928, $t85);
$t86 = __loadI64($l4 + 904);
__storeI64($l8 + 936, $t86);
$t87 = __loadI64($l4 + 912);
__storeI64($l8 + 944, $t87);
__fill($__bloodpdfEngineM, ($l8 + 1024) & 0xFFFFFFFF, 0, 120);
__storeI64($l8 + 1192, 0);
__storeI64($l8 + 1184, 128);
__storeI64($l8 + 1176, 128);
__storeI32($l8 + 1172, 0);
__storeI32($l8 + 1168, $l2);
__storeI64($l8 + 1160, $l27);
__storeI64($l8 + 1152, 1);
__storeI32($l8 + 1148, 0);
__storeI32($l8 + 1144, $l20);
__storeI64($l8 + 1200, 0);
__storeI64($l8 + 1208, 0);
__storeI64($l8 + 1256, $l7);
__storeI64($l8 + 1248, $l7);
__storeI32($l8 + 1244, 0);
__storeI32($l8 + 1240, $l22);
__storeI64($l8 + 1232, $l5);
__storeI64($l8 + 1224, $l5);
__storeI32($l8 + 1220, 0);
__storeI32($l8 + 1216, $l12);
__fill($__bloodpdfEngineM, ($l8 + 1264) & 0xFFFFFFFF, 0, 96);
__storeI328($l8 + 1382, 0);
__storeI328($l8 + 1381, $l3);
__storeI328($l8 + 1380, $l11);
__storeI328($l8 + 1379, $l13);
__storeI328($l8 + 1378, $l16);
__storeI3216($l8 + 1376, 0);
__storeI328($l8 + 1375, $l21);
__storeI328($l8 + 1374, 0);
__storeI3216($l8 + 1372, $l15);
__storeI32($l8 + 1368, $l10);
__storeF64($l8 + 1360, $l29);
__storeI64($l1 + 32, __add64($l6, 1));
__storeI32($l0 + 8, $l10);
__storeI328($l0, 0);
break 2;
} while (false);
F38::run(481009615, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 2816) & 0xFFFFFFFF;
}
}
