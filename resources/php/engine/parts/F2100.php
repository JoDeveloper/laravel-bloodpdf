<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2100 {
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
$l23 = 0.0;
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
$l38 = 0;
$l4 = ($__bloodpdfEngineG0 - 3488) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 1376, 0);
__storeI64($l4 + 1368, 0);
__storeI64($l4 + 1360, 0);
__storeI64($l4 + 1352, 0);
__storeI64($l4 + 1320, 0);
__storeI64($l4 + 1328, 0);
__storeI64($l4 + 1336, 0);
__storeI64($l4 + 1344, 0);
__storeI64($l4 + 1264, 0);
__storeI64($l4 + 1272, 0);
__storeI64($l4 + 1280, 0);
__storeI64($l4 + 1288, 0);
do {
do {
$t0 = __loadI64($l0 + 152);
$l5 = $t0;
$t1 = !__ltu64($l1, $l5);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 144);
$l6 = $t2;
$l7 = ($l6 + (__mul32($l1, 28))) & 0xFFFFFFFF;
$t3 = __loadI328U($l7 + 27);
$l8 = $t3;
$t4 = __loadI32($l7 + 16);
$l9 = $t4;
$t5 = __loadI32($l7 + 12);
$l10 = $t5;
$t6 = __loadI32($l7);
$l11 = $t6;
$t7 = __loadI3216U($l7 + 24);
$l12 = $t7;
$t8 = F2101::run($l0, $l1);
$t9 = (($t8 & 1) === 0);
if ($t9) { break 2; }
__storeI64($l4 + 3400, 0);
__storeI64($l4 + 3392, 6);
__storeI32($l4 + 3388, 0);
__storeI32($l4 + 3384, 1051721);
__storeI64($l4 + 3376, 0);
__storeI64($l4 + 3368, 5);
__storeI32($l4 + 3364, 0);
__storeI32($l4 + 3360, 1056482);
$l13 = (($l4 + 3312) & 0xFFFFFFFF) | 4;
$l7 = ($l4 + 3360) & 0xFFFFFFFF;
$l14 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t10 = ($l14 === 0);
if ($t10) { break 1; }
F673::run(($l4 + 1352) & 0xFFFFFFFF, $l0, $l1, $l7);
do {
do {
$t11 = __loadI328U($l4 + 1352);
$t12 = $t11;
if ($t12) { break 1; }
$l15 = 0;
$l16 = 0;
$l17 = 1097345;
$l18 = 0;
break 2;
} while (false);
$t13 = __loadI64($l4 + 1376);
$l18 = $t13;
$t14 = __loadI64($l4 + 1368);
$l15 = $t14;
$t15 = __loadI32($l4 + 1364);
$l16 = $t15;
$t16 = __loadI32($l4 + 1360);
$l17 = $t16;
} while (false);
__storeI64($l4 + 1376, 0);
__storeI64($l4 + 1368, 0);
__storeI64($l4 + 1360, 0);
__storeI64($l4 + 1352, 0);
__storeI64($l4 + 2048, $l18);
__storeI64($l4 + 2040, $l15);
__storeI32($l4 + 2036, $l16);
__storeI32($l4 + 2032, $l17);
F65::run(($l4 + 1072) & 0xFFFFFFFF, ($l4 + 2032) & 0xFFFFFFFF);
$t17 = __loadI64($l4 + 1088);
$l15 = $t17;
$t18 = __loadI64($l4 + 1080);
$l18 = $t18;
$t19 = __loadI32($l4 + 1076);
$l16 = $t19;
$t20 = __loadI32($l4 + 1072);
$l17 = $t20;
do {
$t21 = __loadI64($l4 + 2048);
$t22 = ($t21 < 1);
if ($t22) { break 1; }
F64::run(($l4 + 2032) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 3340, $l16);
__storeI32($l4 + 3336, $l17);
__storeI64($l4 + 3352, $l15);
__storeI64($l4 + 3344, $l18);
do {
do {
$t23 = (((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $l18) === 0);
if ($t23) { break 1; }
$t24 = F66::run(($l4 + 3336) & 0xFFFFFFFF, 1235032);
$t25 = (($t24 & 1) === 0);
if ($t25) { break 2; }
} while (false);
$t26 = ($l15 < 1);
if ($t26) { break 4; }
$l16 = ($l4 + 3336) & 0xFFFFFFFF;
break 3;
} while (false);
F834::run(($l4 + 1056) & 0xFFFFFFFF, ($l4 + 3336) & 0xFFFFFFFF);
do {
do {
$t27 = __loadI64($l4 + 1056);
$t28 = (((int)(($t27 === 0))) === 0);
if ($t28) { break 1; }
$l16 = ($l4 + 3336) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l13, 0);
__storeI64($l13 + 8, 0);
__storeI32($l13 + 16, 0);
__storeI32($l4 + 3312, 1097345);
F193::run(($l4 + 3336) & 0xFFFFFFFF, ($l4 + 3312) & 0xFFFFFFFF);
do {
$t29 = __loadI64($l4 + 3352);
$t30 = ($t29 < 1);
if ($t30) { break 1; }
F64::run(($l4 + 3336) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 3312) & 0xFFFFFFFF, 1050208, 2, 1879813331);
$l16 = ($l4 + 3312) & 0xFFFFFFFF;
} while (false);
$t31 = __loadI64($l16 + 16);
$l15 = $t31;
__storeI64($l4 + 2096, $l15);
$t32 = __loadI64($l16 + 8);
$l18 = $t32;
__storeI64($l4 + 2088, $l18);
$t33 = __loadI64($l16);
$l19 = $t33;
__storeI64($l4 + 2080, $l19);
__storeI64($l4 + 3288, $l19);
__storeI64($l4 + 3296, $l18);
__storeI64($l4 + 3304, $l15);
F2102::run($l3, $l7, ($l4 + 2080) & 0xFFFFFFFF, 0);
$t34 = __loadI64($l4 + 3304);
$t35 = ($t34 <= 0);
if ($t35) { break 3; }
$l16 = ($l4 + 3288) & 0xFFFFFFFF;
break 2;
} while (false);
F2103::run(($l4 + 3360) & 0xFFFFFFFF);
break 5;
} while (false);
F64::run($l16);
} while (false);
$l14 = __add64($l14, -1);
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(939906665, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t36 = (($l8 & 1) === 0);
if ($t36) { break 1; }
$l1 = ($l4 + 3456) & 0xFFFFFFFF;
$l13 = (($l4 + 3216) & 0xFFFFFFFF) | 4;
$l14 = $l9;
$l15 = $l10;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t37 = ($l14 === 0);
if ($t37) { break 3; }
F2104::run(($l4 + 136) & 0xFFFFFFFF, $l0, $l15);
$t38 = __loadI64($l4 + 152);
$l19 = $t38;
__storeI64($l4 + 2024, $l19);
$t39 = __loadI64($l4 + 144);
__storeI64($l4 + 2016, $t39);
$t40 = __loadI64($l4 + 136);
__storeI64($l4 + 2008, $t40);
F831::run(($l4 + 112) & 0xFFFFFFFF, ($l4 + 2008) & 0xFFFFFFFF);
$t41 = __loadI64($l4 + 128);
$l18 = $t41;
$t42 = __loadI64($l4 + 120);
$l5 = $t42;
$t43 = __loadI32($l4 + 116);
$l16 = $t43;
$t44 = __loadI32($l4 + 112);
$l17 = $t44;
do {
$t45 = ($l19 < 1);
if ($t45) { break 1; }
F64::run(($l4 + 2008) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3280, $l18);
__storeI64($l4 + 3272, $l5);
__storeI32($l4 + 3268, $l16);
__storeI32($l4 + 3264, $l17);
__storeI64($l4 + 2000, 0);
__storeI64($l4 + 1992, 118);
__storeI32($l4 + 1984, 1085400);
__storeI32($l4 + 1988, 0);
do {
do {
do {
$t46 = F63::run(($l4 + 1984) & 0xFFFFFFFF, ($l4 + 3264) & 0xFFFFFFFF);
$l17 = $t46;
$t47 = (__s32($l17) < __s32(0));
if ($t47) { break 1; }
F2009::run(($l4 + 40) & 0xFFFFFFFF, $l0, $l15);
$t48 = __loadI64($l4 + 56);
__storeI64($l4 + 1976, $t48);
$t49 = __loadI64($l4 + 48);
__storeI64($l4 + 1968, $t49);
$t50 = __loadI64($l4 + 40);
__storeI64($l4 + 1960, $t50);
F65::run(($l4 + 16) & 0xFFFFFFFF, ($l4 + 1960) & 0xFFFFFFFF);
$t51 = __loadI64($l4 + 32);
$l19 = $t51;
$t52 = __loadI64($l4 + 24);
$l5 = $t52;
$t53 = __loadI32($l4 + 20);
$l16 = $t53;
$t54 = __loadI32($l4 + 16);
$l11 = $t54;
do {
$t55 = __loadI64($l4 + 1976);
$t56 = ($t55 < 1);
if ($t56) { break 1; }
F64::run(($l4 + 1960) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3256, $l19);
__storeI64($l4 + 3248, $l5);
__storeI32($l4 + 3244, $l16);
__storeI32($l4 + 3240, $l11);
$l11 = ($l4 + 3240) & 0xFFFFFFFF;
do {
$t57 = ($l17 >= 3);
if ($t57) { break 1; }
F834::run($l4, ($l4 + 3240) & 0xFFFFFFFF);
do {
$t58 = __loadI64($l4);
$t59 = ($t58 !== 0);
if ($t59) { break 1; }
$t60 = __loadI64($l4 + 3256);
$l19 = $t60;
$t61 = __loadI64($l4 + 3248);
$l5 = $t61;
$t62 = __loadI32($l4 + 3244);
$l16 = $t62;
break 2;
} while (false);
__storeI64($l13, 0);
__storeI64($l13 + 8, 0);
__storeI32($l13 + 16, 0);
__storeI32($l4 + 3216, 1097345);
F193::run(($l4 + 3240) & 0xFFFFFFFF, ($l4 + 3216) & 0xFFFFFFFF);
do {
$t63 = __loadI64($l4 + 3256);
$t64 = ($t63 < 1);
if ($t64) { break 1; }
F64::run(($l4 + 3240) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 3216) & 0xFFFFFFFF, 1050208, 2, 1879813331);
$l11 = ($l4 + 3216) & 0xFFFFFFFF;
$t65 = __loadI64($l4 + 3232);
$l19 = $t65;
$t66 = __loadI64($l4 + 3224);
$l5 = $t66;
$t67 = __loadI32($l4 + 3220);
$l16 = $t67;
} while (false);
$t68 = __loadI32($l11);
$l17 = $t68;
$t69 = __loadI64($l4 + 3280);
$l20 = $t69;
__storeI64($l4 + 3424, $l20);
$t70 = __loadI64($l4 + 3272);
__storeI64($l4 + 3416, $t70);
$t71 = __loadI64($l4 + 3264);
__storeI64($l4 + 3408, $t71);
do {
do {
$t72 = ($l20 > 0);
if ($t72) { break 1; }
$t73 = ($l20 !== -5764607523034234880);
if ($t73) { break 2; }
} while (false);
F73::run(($l4 + 3408) & 0xFFFFFFFF);
} while (false);
__storeI64($l1, 0);
__storeI64($l1 + 8, 0);
__storeI32($l1 + 16, 0);
__storeI328($l4 + 3480, 1);
__storeI64($l4 + 3448, $l19);
__storeI64($l4 + 3440, $l5);
__storeI32($l4 + 3436, $l16);
__storeI32($l4 + 3432, $l17);
__storeI32($l4 + 3476, $l7);
$t74 = F74::run($l3, 80, 1820341023);
__copy($__bloodpdfEngineM, $t74, ($l4 + 3408) & 0xFFFFFFFF, 80);
$t75 = ($l18 >= 1);
if ($t75) { break 2; }
break 3;
} while (false);
__storeI64($l4 + 1952, 0);
__storeI64($l4 + 1944, 400);
__storeI32($l4 + 1940, 0);
__storeI32($l4 + 1936, 1074350);
do {
$t76 = F386::run(($l4 + 1936) & 0xFFFFFFFF, ($l4 + 3264) & 0xFFFFFFFF);
$t77 = $t76 & 1;
if ($t77) { break 1; }
$t78 = ($l18 >= 1);
if ($t78) { break 2; }
break 3;
} while (false);
F2009::run(($l4 + 88) & 0xFFFFFFFF, $l0, $l15);
$t79 = __loadI64($l4 + 104);
__storeI64($l4 + 1928, $t79);
$t80 = __loadI64($l4 + 96);
__storeI64($l4 + 1920, $t80);
$t81 = __loadI64($l4 + 88);
__storeI64($l4 + 1912, $t81);
F65::run(($l4 + 64) & 0xFFFFFFFF, ($l4 + 1912) & 0xFFFFFFFF);
$t82 = __loadI64($l4 + 80);
$l19 = $t82;
$t83 = __loadI64($l4 + 72);
$l5 = $t83;
$t84 = __loadI32($l4 + 68);
$l16 = $t84;
$t85 = __loadI32($l4 + 64);
$l17 = $t85;
do {
$t86 = __loadI64($l4 + 1928);
$t87 = ($t86 < 1);
if ($t87) { break 1; }
F64::run(($l4 + 1912) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 3196, $l16);
__storeI32($l4 + 3192, $l17);
__storeI64($l4 + 3208, $l19);
__storeI64($l4 + 3200, $l5);
do {
$t88 = (((($l19 < -6917529027641081856)) ? ((__shru64($l19, 56)) & 31) : $l5) === 0);
if ($t88) { break 1; }
F2102::run($l3, ($l4 + 3264) & 0xFFFFFFFF, ($l4 + 3192) & 0xFFFFFFFF, $l7);
do {
$t89 = ($l19 < 1);
if ($t89) { break 1; }
F64::run(($l4 + 3192) & 0xFFFFFFFF);
} while (false);
$t90 = ($l18 >= 1);
if ($t90) { break 2; }
break 3;
} while (false);
do {
$t91 = ($l19 < 1);
if ($t91) { break 1; }
F64::run(($l4 + 3192) & 0xFFFFFFFF);
} while (false);
$t92 = ($l18 < 1);
if ($t92) { break 2; }
} while (false);
F64::run(($l4 + 3264) & 0xFFFFFFFF);
} while (false);
$l15 = __add64($l15, 1);
$l14 = __add64($l14, -1);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$t93 = __loadI64($l0 + 224);
$l20 = $t93;
$t94 = !__ltu64($l12, $l20);
if ($t94) { break 1; }
$l21 = 0;
__storeI32($l4 + 3188, 0);
__storeI64($l4 + 3164, 0);
__storeI32($l4 + 3160, 1097345);
__storeI64($l4 + 3172, 0);
__storeI32($l4 + 3180, 0);
__storeI64($l4 + 3140, 0);
__storeI32($l4 + 3136, 1097345);
__storeI64($l4 + 3148, 0);
__storeI32($l4 + 3156, 0);
__storeI64($l4 + 1256, -5764607523034234880);
__storeI32($l4 + 1244, 0);
$t95 = __loadI32($l0 + 216);
$l13 = $t95;
$l7 = ($l13 + (__mul32($l12, 24))) & 0xFFFFFFFF;
$t96 = __loadI32($l7);
$t97 = __loadI64($l7 + 16);
$l15 = $t97;
$l16 = (int)(($l15 < -6917529027641081856));
$l12 = ($l16) ? $l7 : $t96;
__storeI32($l4 + 1240, $l12);
$t98 = __loadI64($l7 + 8);
$l19 = ($l16) ? ((__shru64($l15, 56)) & 31) : $t98;
__storeI64($l4 + 1248, $l19);
$l22 = 1;
do {
$t99 = F386::run(1229832, ($l4 + 1240) & 0xFFFFFFFF);
$t100 = $t99 & 1;
if ($t100) { break 1; }
$l22 = 0;
$t101 = ($l19 !== 5);
if ($t101) { break 1; }
$l22 = 0;
$t102 = F21::run($l12, 1050608, 5);
$t103 = $t102;
if ($t103) { break 1; }
F673::run(($l4 + 1320) & 0xFFFFFFFF, $l0, $l1, 1246104);
do {
do {
$t104 = __loadI328U($l4 + 1320);
$t105 = $t104;
if ($t105) { break 1; }
$l7 = 0;
$l16 = 1097345;
$l15 = 0;
$l14 = 0;
break 2;
} while (false);
$t106 = __loadI64($l4 + 1344);
$l14 = $t106;
$t107 = __loadI64($l4 + 1336);
$l15 = $t107;
$t108 = __loadI32($l4 + 1332);
$l7 = $t108;
$t109 = __loadI32($l4 + 1328);
$l16 = $t109;
} while (false);
__storeI64($l4 + 1344, 0);
__storeI64($l4 + 1336, 0);
__storeI64($l4 + 1328, 0);
__storeI64($l4 + 1320, 0);
__storeI64($l4 + 1904, $l14);
__storeI64($l4 + 1896, $l15);
__storeI32($l4 + 1892, $l7);
__storeI32($l4 + 1888, $l16);
F65::run(($l4 + 1032) & 0xFFFFFFFF, ($l4 + 1888) & 0xFFFFFFFF);
$t110 = __loadI64($l4 + 1048);
$l14 = $t110;
__storeI64($l4 + 1880, $l14);
$t111 = __loadI64($l4 + 1040);
__storeI64($l4 + 1872, $t111);
$t112 = __loadI64($l4 + 1032);
__storeI64($l4 + 1864, $t112);
do {
$t113 = __loadI64($l4 + 1904);
$t114 = ($t113 < 1);
if ($t114) { break 1; }
F64::run(($l4 + 1888) & 0xFFFFFFFF);
} while (false);
F831::run(($l4 + 1008) & 0xFFFFFFFF, ($l4 + 1864) & 0xFFFFFFFF);
$t115 = __loadI64($l4 + 1024);
$l15 = $t115;
__storeI64($l4 + 1312, $l15);
$t116 = __loadI64($l4 + 1016);
$l18 = $t116;
__storeI64($l4 + 1304, $l18);
$t117 = __loadI32($l4 + 1012);
__storeI32($l4 + 1300, $t117);
$t118 = __loadI32($l4 + 1008);
$l7 = $t118;
__storeI32($l4 + 1296, $l7);
do {
$t119 = ($l14 < 1);
if ($t119) { break 1; }
F64::run(($l4 + 1864) & 0xFFFFFFFF);
} while (false);
$l22 = 0;
do {
$l16 = (int)(($l15 < -6917529027641081856));
$t120 = ((($l16) ? ((__shru64($l15, 56)) & 31) : $l18) !== 5);
if ($t120) { break 1; }
$t121 = F21::run(($l16) ? (($l4 + 1296) & 0xFFFFFFFF) : $l7, 1058916, 5);
$l22 = (int)(($t121 === 0));
} while (false);
$t122 = ($l15 < 1);
if ($t122) { break 1; }
F64::run(($l4 + 1296) & 0xFFFFFFFF);
} while (false);
do {
$t123 = $l9;
if ($t123) { break 1; }
$l23 = 0.0;
$l7 = 0;
$l10 = 0;
$l9 = 0;
break 3;
} while (false);
$l16 = __mul32($l10, 12);
$l24 = ($l2 + 2312) & 0xFFFFFFFF;
$l25 = ((($l4 + 2624) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l8 = ($l20 & 0xFFFFFFFF);
$l26 = (($l4 + 2920) & 0xFFFFFFFF) | 4;
$l27 = (($l4 + 2824) & 0xFFFFFFFF) | 4;
$l28 = (($l4 + 2776) & 0xFFFFFFFF) | 4;
$l29 = (($l4 + 2576) & 0xFFFFFFFF) | 4;
$l14 = $l9;
$l15 = $l10;
$l30 = __add64($l19, -2);
$l21 = 0;
$l31 = 0;
$l32 = 0;
$l10 = 0;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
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
do {
do {
do {
do {
do {
do {
do {
$t124 = ($l14 === 0);
if ($t124) { break 1; }
$t125 = __loadI64($l0 + 176);
$t126 = !__ltu64($l15, $t125);
if ($t126) { break 1; }
$t127 = __loadI32($l0 + 168);
$t128 = __loadI32((($t127 + $l16) & 0xFFFFFFFF));
$l7 = $t128;
$t129 = ($l7 >= $l8);
if ($t129) { break 2; }
__storeI64($l4 + 1856, 0);
__storeI64($l4 + 1848, 165);
__storeI32($l4 + 1844, 0);
__storeI32($l4 + 1840, 1084470);
__storeI64($l4 + 1232, -5764607523034234880);
__storeI32($l4 + 1220, 0);
$l7 = ($l13 + (__mul32($l7, 24))) & 0xFFFFFFFF;
$t130 = __loadI32($l7);
$t131 = __loadI64($l7 + 16);
$l18 = $t131;
$l17 = (int)(($l18 < -6917529027641081856));
__storeI32($l4 + 1216, ($l17) ? $l7 : $t130);
$t132 = __loadI64($l7 + 8);
__storeI64($l4 + 1224, ($l17) ? ((__shru64($l18, 56)) & 31) : $t132);
$t133 = F63::run(($l4 + 1840) & 0xFFFFFFFF, ($l4 + 1216) & 0xFFFFFFFF);
$l7 = $t133;
$t134 = (__s32($l7) < __s32(0));
if ($t134) { break 39; }
F2009::run(($l4 + 984) & 0xFFFFFFFF, $l0, $l15);
$t135 = __loadI64($l4 + 1000);
$l18 = $t135;
__storeI64($l4 + 3128, $l18);
$t136 = __loadI64($l4 + 992);
__storeI64($l4 + 3120, $t136);
$t137 = __loadI64($l4 + 984);
__storeI64($l4 + 3112, $t137);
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
do {
do {
do {
do {
$t138 = $l7;
if ($t138 === 0) { break 1; } elseif ($t138 === 1) { break 2; } elseif ($t138 === 2) { break 15; } elseif ($t138 === 3) { break 3; } elseif ($t138 === 4) { break 4; } elseif ($t138 === 5) { break 5; } elseif ($t138 === 6) { break 6; } elseif ($t138 === 7) { break 8; } elseif ($t138 === 8) { break 7; } elseif ($t138 === 9) { break 10; } elseif ($t138 === 10) { break 16; } elseif ($t138 === 11) { break 17; } elseif ($t138 === 12) { break 18; } elseif ($t138 === 13) { break 11; } elseif ($t138 === 14) { break 12; } elseif ($t138 === 15) { break 12; } elseif ($t138 === 16) { break 12; } elseif ($t138 === 17) { break 12; } elseif ($t138 === 18) { break 13; } elseif ($t138 === 19) { break 13; } elseif ($t138 === 20) { break 19; } elseif ($t138 === 21) { break 14; } else { break 20; }
} while (false);
F65::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$t139 = __loadI64($l4 + 384);
$l18 = $t139;
__storeI64($l4 + 3104, $l18);
$t140 = __loadI64($l4 + 376);
$l33 = $t140;
__storeI64($l4 + 3096, $l33);
$t141 = __loadI64($l4 + 368);
__storeI64($l4 + 3088, $t141);
do {
$t142 = __loadI64($l4 + 3128);
$t143 = ($t142 < 1);
if ($t143) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
do {
$t144 = (((($l18 < -6917529027641081856)) ? ((__shru64($l18, 56)) & 31) : $l33) === 0);
if ($t144) { break 1; }
do {
$t145 = __loadI64($l2 + 2328);
$t146 = ($t145 < 1);
if ($t146) { break 1; }
F64::run($l24);
} while (false);
$t147 = __loadI64($l4 + 3104);
__storeI64($l24 + 16, $t147);
$t148 = __loadI64($l4 + 3096);
__storeI64($l24 + 8, $t148);
$t149 = __loadI64($l4 + 3088);
__storeI64($l24, $t149);
break 59;
} while (false);
$t150 = ($l18 < 1);
if ($t150) { break 58; }
F64::run(($l4 + 3088) & 0xFFFFFFFF);
break 58;
} while (false);
F65::run(($l4 + 416) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$t151 = __loadI64($l4 + 432);
$l33 = $t151;
$t152 = __loadI64($l4 + 424);
$l18 = $t152;
$t153 = __loadI32($l4 + 420);
$l7 = $t153;
$t154 = __loadI32($l4 + 416);
$l17 = $t154;
do {
$t155 = __loadI64($l4 + 3128);
$t156 = ($t155 < 1);
if ($t156) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1824, $l18);
__storeI32($l4 + 1820, $l7);
__storeI32($l4 + 1816, $l17);
__storeI64($l4 + 1832, $l33);
F831::run(($l4 + 392) & 0xFFFFFFFF, ($l4 + 1816) & 0xFFFFFFFF);
$t157 = __loadI64($l4 + 408);
$l18 = $t157;
$t158 = __loadI64($l4 + 400);
$l34 = $t158;
$t159 = __loadI32($l4 + 396);
$l17 = $t159;
$t160 = __loadI32($l4 + 392);
$l7 = $t160;
do {
$t161 = ($l33 < 1);
if ($t161) { break 1; }
F64::run(($l4 + 1816) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 3068, $l17);
__storeI32($l4 + 3064, $l7);
__storeI64($l4 + 3080, $l18);
__storeI64($l4 + 3072, $l34);
$l17 = 0;
do {
$l35 = (int)(($l18 < -6917529027641081856));
$l33 = __add64((($l35) ? ((__shru64($l18, 56)) & 31) : $l34), -3);
$t162 = __ltu64(1, $l33);
if ($t162) { break 1; }
do {
do {
$t163 = ($l33 & 0xFFFFFFFF);
if ($t163 === 0) { break 1; } elseif ($t163 === 1) { break 2; } else { break 1; }
} while (false);
do {
$l7 = ($l35) ? (($l4 + 3064) & 0xFFFFFFFF) : $l7;
$t164 = F21::run($l7, 1055395, 3);
$t165 = ($t164 === 0);
if ($t165) { break 1; }
$t166 = F21::run($l7, 1053247, 3);
$t167 = $t166;
if ($t167) { break 3; }
do {
$t168 = ($l18 < 1);
if ($t168) { break 1; }
F64::run(($l4 + 3064) & 0xFFFFFFFF);
} while (false);
__storeI3216($l2 + 3104, 0);
$l10 = 1;
break 60;
} while (false);
do {
$t169 = ($l18 < 1);
if ($t169) { break 1; }
F64::run(($l4 + 3064) & 0xFFFFFFFF);
} while (false);
$l10 = 1;
__storeI3216($l2 + 3104, 1);
break 59;
} while (false);
$t170 = __loadI32((($l35) ? (($l4 + 3064) & 0xFFFFFFFF) : $l7));
$l17 = (int)(($t170 === 1869903201));
} while (false);
do {
$t171 = ($l18 < 1);
if ($t171) { break 1; }
F64::run(($l4 + 3064) & 0xFFFFFFFF);
} while (false);
$t172 = ($l17 === 0);
if ($t172) { break 57; }
$l10 = 1;
__storeI328($l2 + 3105, 1);
break 57;
} while (false);
F65::run(($l4 + 576) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$t173 = __loadI64($l4 + 592);
$l33 = $t173;
$t174 = __loadI64($l4 + 584);
$l18 = $t174;
$t175 = __loadI32($l4 + 580);
$l7 = $t175;
$t176 = __loadI32($l4 + 576);
$l17 = $t176;
do {
$t177 = __loadI64($l4 + 3128);
$t178 = ($t177 < 1);
if ($t178) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1752, $l18);
__storeI32($l4 + 1748, $l7);
__storeI32($l4 + 1744, $l17);
__storeI64($l4 + 1760, $l33);
F831::run(($l4 + 552) & 0xFFFFFFFF, ($l4 + 1744) & 0xFFFFFFFF);
$t179 = __loadI64($l4 + 568);
$l18 = $t179;
$t180 = __loadI64($l4 + 560);
$l34 = $t180;
$t181 = __loadI32($l4 + 556);
$l17 = $t181;
$t182 = __loadI32($l4 + 552);
$l7 = $t182;
do {
$t183 = ($l33 < 1);
if ($t183) { break 1; }
F64::run(($l4 + 1744) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3008, $l18);
__storeI64($l4 + 3000, $l34);
__storeI32($l4 + 2996, $l17);
__storeI32($l4 + 2992, $l7);
$t184 = __ltu64(5, $l30);
if ($t184) { break 49; }
do {
do {
do {
$t185 = ($l30 & 0xFFFFFFFF);
if ($t185 === 0) { break 1; } elseif ($t185 === 1) { break 52; } elseif ($t185 === 2) { break 52; } elseif ($t185 === 3) { break 2; } elseif ($t185 === 4) { break 52; } elseif ($t185 === 5) { break 3; } else { break 1; }
} while (false);
$t186 = __loadI3216U($l12);
$t187 = ($t186 !== 29288);
if ($t187) { break 51; }
do {
$t188 = __loadI64($l4 + 3152);
$t189 = ($t188 < 1);
if ($t189) { break 1; }
F64::run(($l4 + 3136) & 0xFFFFFFFF);
} while (false);
$t190 = __loadI64($l4 + 3008);
__storeI64($l4 + 3152, $t190);
$t191 = __loadI64($l4 + 3000);
__storeI64($l4 + 3144, $t191);
$t192 = __loadI64($l4 + 2992);
__storeI64($l4 + 3136, $t192);
break 58;
} while (false);
$t193 = F21::run($l12, 1058726, 5);
$t194 = ($t193 === 0);
if ($t194) { break 51; }
break 50;
} while (false);
$t195 = F21::run($l12, 1054473, 7);
$t196 = $t195;
if ($t196) { break 49; }
$l17 = (int)(($l18 < -6917529027641081856));
$l33 = __add64((($l17) ? ((__shru64($l18, 56)) & 31) : $l34), -3);
$t197 = __ltu64(3, $l33);
if ($t197) { break 49; }
$l17 = ($l17) ? (($l4 + 2992) & 0xFFFFFFFF) : $l7;
do {
do {
do {
$t198 = ($l33 & 0xFFFFFFFF);
if ($t198 === 0) { break 1; } elseif ($t198 === 1) { break 52; } elseif ($t198 === 2) { break 52; } elseif ($t198 === 3) { break 2; } else { break 1; }
} while (false);
$t199 = F21::run($l17, 1054172, 3);
$t200 = $t199;
if ($t200) { break 51; }
break 2;
} while (false);
$t201 = F21::run($l17, 1055137, 6);
$t202 = $t201;
if ($t202) { break 50; }
} while (false);
F2105::run($l3, 1230048, ($l4 + 2992) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t203 = ($l18 < 1);
if ($t203) { break 56; }
F64::run(($l4 + 2992) & 0xFFFFFFFF);
break 56;
} while (false);
__storeI64($l4 + 1208, -5764607523034234880);
__storeI64($l4 + 1200, $l19);
__storeI32($l4 + 1196, 0);
__storeI32($l4 + 1192, $l12);
$t204 = F386::run(1229520, ($l4 + 1192) & 0xFFFFFFFF);
$t205 = $t204 & 1;
if ($t205) { break 47; }
$t206 = __loadI64($l4 + 3128);
$t207 = ($t206 < 1);
if ($t207) { break 55; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 55;
} while (false);
__storeI64($l4 + 1184, -5764607523034234880);
__storeI64($l4 + 1176, $l19);
__storeI32($l4 + 1172, 0);
__storeI32($l4 + 1168, $l12);
$t208 = F386::run(1229664, ($l4 + 1168) & 0xFFFFFFFF);
$t209 = $t208 & 1;
if ($t209) { break 45; }
$t210 = __loadI64($l4 + 3128);
$t211 = ($t210 < 1);
if ($t211) { break 54; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 54;
} while (false);
$t212 = ($l19 === 5);
if ($t212) { break 40; }
break 41;
} while (false);
__storeI64($l4 + 1160, -5764607523034234880);
__storeI64($l4 + 1152, $l19);
__storeI32($l4 + 1148, 0);
__storeI32($l4 + 1144, $l12);
$t213 = F386::run(1229904, ($l4 + 1144) & 0xFFFFFFFF);
$t214 = (($t213 & 1) === 0);
if ($t214) { break 2; }
break 38;
} while (false);
__storeI64($l4 + 1136, -5764607523034234880);
__storeI64($l4 + 1128, $l19);
__storeI32($l4 + 1124, 0);
__storeI32($l4 + 1120, $l12);
$t215 = F386::run(1229376, ($l4 + 1120) & 0xFFFFFFFF);
$t216 = $t215 & 1;
if ($t216) { break 37; }
} while (false);
$t217 = __loadI64($l4 + 3128);
$t218 = ($t217 < 1);
if ($t218) { break 50; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 50;
} while (false);
$t219 = ($l19 === 5);
if ($t219) { break 30; }
$t220 = ($l19 !== 3);
if ($t220) { break 32; }
$t221 = F21::run($l12, 1056982, 3);
$t222 = $t221;
if ($t222) { break 32; }
$l23 = 0.0;
break 31;
} while (false);
$t223 = ($l19 === 5);
if ($t223) { break 16; }
break 17;
} while (false);
do {
do {
do {
do {
$t224 = ($l19 !== 4);
if ($t224) { break 1; }
$t225 = __loadI32($l12);
$t226 = ($t225 !== 2036625250);
if ($t226) { break 1; }
F2106::run(($l4 + 896) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$t227 = __loadI64($l4 + 912);
$l18 = $t227;
$t228 = __loadI64($l4 + 904);
$l33 = $t228;
$t229 = __loadI32($l4 + 900);
$l17 = $t229;
$t230 = __loadI32($l4 + 896);
$l35 = $t230;
do {
$t231 = __loadI64($l4 + 3128);
$t232 = ($t231 < 1);
if ($t232) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 2604, $l17);
__storeI32($l4 + 2600, $l35);
__storeI64($l4 + 2616, $l18);
__storeI64($l4 + 2608, $l33);
$t233 = (((($l18 < -6917529027641081856)) ? ((__shru64($l18, 56)) & 31) : $l33) === 0);
if ($t233) { break 2; }
$t234 = ($l7 + 4294967282) & 0xFFFFFFFF;
if ($t234 === 0) { break 4; } elseif ($t234 === 1) { break 3; } elseif ($t234 === 2) { break 4; } else { break 3; }
} while (false);
$t235 = ($l18 < 1);
if ($t235) { break 50; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 50;
} while (false);
$t236 = ($l18 < 1);
if ($t236) { break 49; }
F64::run(($l4 + 2600) & 0xFFFFFFFF);
break 49;
} while (false);
F2105::run($l3, 1229616, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
F2105::run($l3, 1229880, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t237 = ($l18 < 1);
if ($t237) { break 48; }
F64::run(($l4 + 2600) & 0xFFFFFFFF);
break 48;
} while (false);
F2105::run($l3, 1229976, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
F2105::run($l3, 1229088, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t238 = ($l18 < 1);
if ($t238) { break 47; }
F64::run(($l4 + 2600) & 0xFFFFFFFF);
break 47;
} while (false);
do {
do {
$t239 = ($l22 === 0);
if ($t239) { break 1; }
F2107::run(($l4 + 944) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$t240 = __loadI64($l4 + 952);
$l33 = $t240;
$t241 = __loadI64($l4 + 944);
$l18 = $t241;
do {
$t242 = __loadI64($l4 + 3128);
$t243 = ($t242 < 1);
if ($t243) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
$t244 = ($l18 !== 1);
if ($t244) { break 48; }
__storeI64($l29, 0);
__storeI64($l29 + 8, 0);
__storeI32($l29 + 16, 0);
__storeI32($l4 + 2576, 1097345);
F2108::run(($l4 + 920) & 0xFFFFFFFF, \unpack('e', \pack('q', $l33))[1]);
$t245 = __loadI64($l4 + 936);
__storeI64($l4 + 1544, $t245);
$t246 = __loadI64($l4 + 928);
__storeI64($l4 + 1536, $t246);
$t247 = __loadI64($l4 + 920);
__storeI64($l4 + 1528, $t247);
F193::run(($l4 + 1528) & 0xFFFFFFFF, ($l4 + 2576) & 0xFFFFFFFF);
do {
$t248 = __loadI64($l4 + 1544);
$t249 = ($t248 < 1);
if ($t249) { break 1; }
F64::run(($l4 + 1528) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 2576) & 0xFFFFFFFF, 1050208, 2, 1879813331);
$t250 = __loadI64($l4 + 2592);
$l18 = $t250;
$t251 = ($l7 !== 18);
if ($t251) { break 2; }
F2105::run($l3, 1229976, ($l4 + 2576) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
F2105::run($l3, 1229088, ($l4 + 2576) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t252 = ($l18 < 1);
if ($t252) { break 48; }
F64::run(($l4 + 2576) & 0xFFFFFFFF);
break 48;
} while (false);
$t253 = ($l18 < 1);
if ($t253) { break 47; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 47;
} while (false);
F2105::run($l3, 1229616, ($l4 + 2576) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
F2105::run($l3, 1229880, ($l4 + 2576) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t254 = ($l18 < 1);
if ($t254) { break 46; }
F64::run(($l4 + 2576) & 0xFFFFFFFF);
break 46;
} while (false);
$t255 = ($l19 === 4);
if ($t255) { break 9; }
break 10;
} while (false);
$t256 = ($l19 !== 2);
if ($t256) { break 40; }
do {
$t257 = __loadI3216U($l12);
$t258 = ($t257 === 27759);
if ($t258) { break 1; }
$t259 = __loadI3216U($l12);
$t260 = ($t259 !== 26988);
if ($t260) { break 40; }
} while (false);
F65::run(($l4 + 440) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$t261 = __loadI64($l4 + 456);
$l18 = $t261;
__storeI64($l4 + 1808, $l18);
$t262 = __loadI64($l4 + 448);
__storeI64($l4 + 1800, $t262);
$t263 = __loadI64($l4 + 440);
__storeI64($l4 + 1792, $t263);
do {
$t264 = __loadI64($l4 + 3128);
$t265 = ($t264 < 1);
if ($t265) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
$t266 = F63::run(1229328, ($l4 + 1792) & 0xFFFFFFFF);
$l7 = $t266;
do {
$t267 = ($l18 < 1);
if ($t267) { break 1; }
F64::run(($l4 + 1792) & 0xFFFFFFFF);
} while (false);
$t268 = ($l7 <= 8);
if ($t268) { break 42; }
$l18 = 0;
$l7 = 1097345;
break 43;
} while (false);
$t269 = __ltu64(2, $l30);
if ($t269) { break 18; }
$t270 = ($l30 & 0xFFFFFFFF);
if ($t270 === 0) { break 16; } elseif ($t270 === 1) { break 18; } elseif ($t270 === 2) { break 17; } else { break 16; }
} while (false);
do {
$t271 = ($l18 < 1);
if ($t271) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
$t272 = ($l19 !== 2);
if ($t272) { break 42; }
$t273 = __loadI3216U($l12);
$l21 = ((int)(($t273 === 29288))) | $l21;
break 42;
} while (false);
$t274 = ($l19 !== 2);
if ($t274) { break 11; }
$t275 = __loadI3216U($l12);
$t276 = ($t275 !== 29288);
if ($t276) { break 12; }
break 13;
} while (false);
do {
$t277 = ($l18 < 1);
if ($t277) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
$t278 = ($l19 === 2);
if ($t278) { break 7; }
break 40;
} while (false);
$t279 = ($l18 < 1);
if ($t279) { break 39; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 39;
} while (false);
$l7 = (int)((($l31 & 255) === 1));
$l23 = \unpack('e', \pack('q', $l32))[1];
break 41;
} while (false);
F48::run(939906665, 219);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t280 = __loadI32($l12);
$t281 = ($t280 !== 1953394534);
if ($t281) { break 1; }
F65::run(($l4 + 960) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$t282 = __loadI64($l4 + 976);
$l18 = $t282;
$t283 = __loadI64($l4 + 968);
$l33 = $t283;
$t284 = __loadI32($l4 + 964);
$l7 = $t284;
$t285 = __loadI32($l4 + 960);
$l17 = $t285;
do {
$t286 = __loadI64($l4 + 3128);
$t287 = ($t286 < 1);
if ($t287) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 2556, $l7);
__storeI32($l4 + 2552, $l17);
__storeI64($l4 + 2568, $l18);
__storeI64($l4 + 2560, $l33);
$t288 = (((($l18 < -6917529027641081856)) ? ((__shru64($l18, 56)) & 31) : $l33) === 0);
if ($t288) { break 2; }
F2105::run($l3, 1229712, ($l4 + 2552) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t289 = ($l18 < 1);
if ($t289) { break 36; }
F64::run(($l4 + 2552) & 0xFFFFFFFF);
break 36;
} while (false);
$t290 = ($l18 < 1);
if ($t290) { break 35; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 35;
} while (false);
$t291 = ($l18 < 1);
if ($t291) { break 34; }
F64::run(($l4 + 2552) & 0xFFFFFFFF);
break 34;
} while (false);
do {
$t292 = __loadI3216U($l12);
$t293 = ($t292 === 25716);
if ($t293) { break 1; }
$t294 = __loadI3216U($l12);
$t295 = ($t294 !== 26740);
if ($t295) { break 34; }
} while (false);
F2105::run($l3, 1228872, 1229808, ($l4 + 3188) & 0xFFFFFFFF);
break 33;
} while (false);
$t296 = F21::run($l12, 1058726, 5);
$t297 = $t296;
if ($t297) { break 1; }
F65::run(($l4 + 872) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$t298 = __loadI64($l4 + 888);
$l18 = $t298;
$t299 = __loadI64($l4 + 880);
$l33 = $t299;
$t300 = __loadI32($l4 + 876);
$l7 = $t300;
$t301 = __loadI32($l4 + 872);
$l17 = $t301;
do {
$t302 = __loadI64($l4 + 3128);
$t303 = ($t302 < 1);
if ($t303) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1560, $l33);
__storeI32($l4 + 1556, $l7);
__storeI32($l4 + 1552, $l17);
__storeI64($l4 + 1568, $l18);
F831::run(($l4 + 848) & 0xFFFFFFFF, ($l4 + 1552) & 0xFFFFFFFF);
$t304 = __loadI64($l4 + 864);
$l33 = $t304;
$t305 = __loadI64($l4 + 856);
$l34 = $t305;
$t306 = __loadI32($l4 + 852);
$l7 = $t306;
$t307 = __loadI32($l4 + 848);
$l17 = $t307;
do {
$t308 = ($l18 < 1);
if ($t308) { break 1; }
F64::run(($l4 + 1552) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2688, $l34);
__storeI32($l4 + 2684, $l7);
__storeI32($l4 + 2680, $l17);
__storeI64($l4 + 2696, $l33);
$t309 = F386::run(1228848, ($l4 + 2680) & 0xFFFFFFFF);
$l7 = $t309;
do {
$t310 = ($l33 < 1);
if ($t310) { break 1; }
F64::run(($l4 + 2680) & 0xFFFFFFFF);
} while (false);
$t311 = (($l7 & 1) === 0);
if ($t311) { break 32; }
F2105::run($l3, 1230000, 1228944, ($l4 + 3188) & 0xFFFFFFFF);
F673::run(($l4 + 2624) & 0xFFFFFFFF, $l0, $l1, 1241032);
do {
$t312 = __loadI328U($l4 + 2624);
$t313 = ($t312 === 0);
if ($t313) { break 1; }
$t314 = __loadI64($l25 + 16);
__storeI64($l4 + 2672, $t314);
$t315 = __loadI64($l25 + 8);
__storeI64($l4 + 2664, $t315);
$t316 = __loadI64($l25);
__storeI64($l4 + 2656, $t316);
$t317 = F2109::run(($l4 + 2656) & 0xFFFFFFFF, 1.0);
$l23 = $t317;
do {
$t318 = __loadI64($l4 + 2672);
$t319 = ($t318 < 1);
if ($t319) { break 1; }
F64::run(($l4 + 2656) & 0xFFFFFFFF);
} while (false);
$t320 = ($l23 > (0.0));
if ($t320) { break 33; }
} while (false);
F2105::run($l3, 1229112, 1231616, ($l4 + 3188) & 0xFFFFFFFF);
break 32;
} while (false);
$t321 = ($l18 < 1);
if ($t321) { break 31; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 31;
} while (false);
$t322 = ($l19 !== 4);
if ($t322) { break 1; }
$t323 = __loadI32($l12);
$t324 = ($t323 === 1953394534);
if ($t324) { break 2; }
} while (false);
$t325 = ($l18 < 1);
if ($t325) { break 29; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 29;
} while (false);
F65::run(($l4 + 824) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$t326 = __loadI64($l4 + 840);
$l18 = $t326;
$t327 = __loadI64($l4 + 832);
$l33 = $t327;
$t328 = __loadI32($l4 + 828);
$l7 = $t328;
$t329 = __loadI32($l4 + 824);
$l17 = $t329;
do {
$t330 = __loadI64($l4 + 3128);
$t331 = ($t330 < 1);
if ($t331) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 2708, $l7);
__storeI32($l4 + 2704, $l17);
__storeI64($l4 + 2720, $l18);
__storeI64($l4 + 2712, $l33);
do {
$t332 = (((($l18 < -6917529027641081856)) ? ((__shru64($l18, 56)) & 31) : $l33) === 0);
if ($t332) { break 1; }
do {
$t333 = ($l19 !== 2);
if ($t333) { break 1; }
$t334 = __loadI3216U($l12);
$t335 = ($t334 !== 29288);
if ($t335) { break 1; }
do {
$t336 = __loadI64($l4 + 3176);
$t337 = ($t336 < 1);
if ($t337) { break 1; }
F64::run(($l4 + 3160) & 0xFFFFFFFF);
} while (false);
$t338 = __loadI64($l4 + 2720);
__storeI64($l4 + 3176, $t338);
$t339 = __loadI64($l4 + 2712);
__storeI64($l4 + 3168, $t339);
$t340 = __loadI64($l4 + 2704);
__storeI64($l4 + 3160, $t340);
break 30;
} while (false);
F2105::run($l3, 1245240, ($l4 + 2704) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t341 = ($l18 < 1);
if ($t341) { break 29; }
F64::run(($l4 + 2704) & 0xFFFFFFFF);
break 29;
} while (false);
$t342 = ($l18 < 1);
if ($t342) { break 28; }
F64::run(($l4 + 2704) & 0xFFFFFFFF);
break 28;
} while (false);
$t343 = __loadI3216U($l12);
$t344 = ($t343 === 29288);
if ($t344) { break 7; }
break 2;
} while (false);
$t345 = __loadI32($l12);
$t346 = ($t345 !== 1953394534);
if ($t346) { break 1; }
F65::run(($l4 + 800) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$t347 = __loadI64($l4 + 816);
$l18 = $t347;
$t348 = __loadI64($l4 + 808);
$l33 = $t348;
$t349 = __loadI32($l4 + 804);
$l7 = $t349;
$t350 = __loadI32($l4 + 800);
$l17 = $t350;
do {
$t351 = __loadI64($l4 + 3128);
$t352 = ($t351 < 1);
if ($t352) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 2756, $l7);
__storeI32($l4 + 2752, $l17);
__storeI64($l4 + 2768, $l18);
__storeI64($l4 + 2760, $l33);
$t353 = (((($l18 < -6917529027641081856)) ? ((__shru64($l18, 56)) & 31) : $l33) === 0);
if ($t353) { break 2; }
$l7 = 1;
do {
$t354 = F66::run(($l4 + 2752) & 0xFFFFFFFF, 1235752);
$t355 = $t354 & 1;
if ($t355) { break 1; }
$t356 = F66::run(($l4 + 2752) & 0xFFFFFFFF, 1235032);
$l7 = $t356;
} while (false);
$t357 = F949::run(($l4 + 2752) & 0xFFFFFFFF);
$l18 = $t357;
do {
$t358 = __loadI64($l4 + 2768);
$t359 = ($t358 < 1);
if ($t359) { break 1; }
F64::run(($l4 + 2752) & 0xFFFFFFFF);
} while (false);
$t360 = (($l18 & 255) !== 1);
if ($t360) { break 26; }
$l17 = ((__shru64($l18, 32)) & 0xFFFFFFFF);
$t361 = $l7 & 1;
if ($t361) { break 3; }
$l7 = $l17;
break 4;
} while (false);
$t362 = ($l18 < 1);
if ($t362) { break 25; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 25;
} while (false);
$t363 = ($l18 < 1);
if ($t363) { break 24; }
F64::run(($l4 + 2752) & 0xFFFFFFFF);
break 24;
} while (false);
$l7 = ($l17 + 3) & 0xFFFFFFFF;
$t364 = (__s32($l7) < __s32($l17));
if ($t364) { break 2; }
} while (false);
do {
do {
$t365 = (__s32($l7) <= __s32(6));
if ($t365) { break 1; }
$l18 = 9;
$l7 = 1058802;
break 2;
} while (false);
$l7 = ((((__s32($l7) > __s32(1))) ? $l7 : 1) + 4294967295) & 0xFFFFFFFF;
$t366 = __loadI64((($l7 << (3 & 31)) & 0xFFFFFFFF) + 1230312);
$l18 = $t366;
$t367 = __loadI32((($l7 << (2 & 31)) & 0xFFFFFFFF) + 1230288);
$l7 = $t367;
} while (false);
__storeI64($l4 + 2744, 0);
__storeI64($l4 + 2736, $l18);
__storeI32($l4 + 2732, 0);
__storeI32($l4 + 2728, $l7);
F2105::run($l3, 1229448, ($l4 + 2728) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
break 22;
} while (false);
F45::run(939906665, 727);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F65::run(($l4 + 776) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$t368 = __loadI64($l4 + 792);
$l18 = $t368;
$t369 = __loadI64($l4 + 784);
$l33 = $t369;
$t370 = __loadI32($l4 + 780);
$l7 = $t370;
$t371 = __loadI32($l4 + 776);
$l17 = $t371;
do {
$t372 = __loadI64($l4 + 3128);
$t373 = ($t372 < 1);
if ($t373) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1592, $l18);
__storeI64($l4 + 1584, $l33);
__storeI32($l4 + 1580, $l7);
__storeI32($l4 + 1576, $l17);
F834::run(($l4 + 760) & 0xFFFFFFFF, ($l4 + 1576) & 0xFFFFFFFF);
$t374 = __loadI64($l4 + 768);
$l18 = $t374;
$t375 = __loadI64($l4 + 760);
$l33 = $t375;
do {
$t376 = __loadI64($l4 + 1592);
$t377 = ($t376 < 1);
if ($t377) { break 1; }
F64::run(($l4 + 1576) & 0xFFFFFFFF);
} while (false);
$l7 = ((int)(($l33 === 1))) & ((int)(((\unpack('e', \pack('q', $l18))[1]) > (0.0))));
$l32 = ($l7) ? $l18 : $l32;
$l31 = ($l7) ? 1 : $l31;
break 20;
} while (false);
$t378 = F21::run($l12, 1058726, 5);
$t379 = $t378;
if ($t379) { break 2; }
$l23 = 1.0;
} while (false);
$t380 = F2109::run(($l4 + 3112) & 0xFFFFFFFF, $l23);
$l23 = $t380;
do {
$t381 = __loadI64($l4 + 3128);
$t382 = ($t381 < 1);
if ($t382) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
$t383 = (((int)(($l23 > (0.0)))) === 0);
if ($t383) { break 18; }
__storeI64($l28, 0);
__storeI64($l28 + 8, 0);
__storeI32($l28 + 16, 0);
__storeI32($l4 + 2776, 1097345);
F2108::run(($l4 + 736) & 0xFFFFFFFF, $l23);
$t384 = __loadI64($l4 + 752);
__storeI64($l4 + 1640, $t384);
$t385 = __loadI64($l4 + 744);
__storeI64($l4 + 1632, $t385);
$t386 = __loadI64($l4 + 736);
__storeI64($l4 + 1624, $t386);
F193::run(($l4 + 1624) & 0xFFFFFFFF, ($l4 + 2776) & 0xFFFFFFFF);
do {
$t387 = __loadI64($l4 + 1640);
$t388 = ($t387 < 1);
if ($t388) { break 1; }
F64::run(($l4 + 1624) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 2776) & 0xFFFFFFFF, 1050208, 2, 1879813331);
F2105::run($l3, 1229280, ($l4 + 2776) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
do {
$t389 = __loadI64($l4 + 2792);
$t390 = ($t389 < 1);
if ($t390) { break 1; }
F64::run(($l4 + 2776) & 0xFFFFFFFF);
} while (false);
$t391 = ($l19 !== 5);
if ($t391) { break 2; }
$t392 = F21::run($l12, 1058726, 5);
$t393 = $t392;
if ($t393) { break 2; }
$l18 = 6;
$l7 = 1051842;
break 3;
} while (false);
$t394 = ($l18 < 1);
if ($t394) { break 17; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 17;
} while (false);
$l18 = 5;
$l7 = 1059456;
} while (false);
__storeI64($l4 + 1616, 0);
__storeI64($l4 + 1608, $l18);
__storeI32($l4 + 1604, 0);
__storeI32($l4 + 1600, $l7);
F2105::run($l3, 1229112, ($l4 + 1600) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
break 15;
} while (false);
F2106::run(($l4 + 712) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$t395 = __loadI64($l4 + 728);
$l18 = $t395;
$t396 = __loadI64($l4 + 720);
$l33 = $t396;
$t397 = __loadI32($l4 + 716);
$l17 = $t397;
$t398 = __loadI32($l4 + 712);
$l35 = $t398;
do {
$t399 = __loadI64($l4 + 3128);
$t400 = ($t399 < 1);
if ($t400) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 2804, $l17);
__storeI32($l4 + 2800, $l35);
__storeI64($l4 + 2816, $l18);
__storeI64($l4 + 2808, $l33);
do {
$t401 = (((int)((((($l18 < -6917529027641081856)) ? ((__shru64($l18, 56)) & 31) : $l33) === 0))) === 0);
if ($t401) { break 1; }
$t402 = ($l18 < 1);
if ($t402) { break 15; }
F64::run(($l4 + 2800) & 0xFFFFFFFF);
break 15;
} while (false);
__storeI64($l4 + 1664, 0);
__storeI32($l4 + 1652, 0);
$l7 = (int)(($l7 === 7));
__storeI64($l4 + 1656, ($l7) ? 5 : 6);
__storeI32($l4 + 1648, ($l7) ? 1056482 : 1051721);
F2105::run($l3, ($l4 + 1648) & 0xFFFFFFFF, ($l4 + 2800) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t403 = ($l18 < 1);
if ($t403) { break 14; }
F64::run(($l4 + 2800) & 0xFFFFFFFF);
break 14;
} while (false);
$t404 = F21::run($l12, 1058726, 5);
$t405 = $t404;
if ($t405) { break 1; }
F65::run(($l4 + 688) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$t406 = __loadI64($l4 + 704);
$l18 = $t406;
$t407 = __loadI64($l4 + 696);
$l33 = $t407;
$t408 = __loadI32($l4 + 692);
$l7 = $t408;
$t409 = __loadI32($l4 + 688);
$l17 = $t409;
do {
$t410 = __loadI64($l4 + 3128);
$t411 = ($t410 < 1);
if ($t411) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2864, $l18);
__storeI64($l4 + 2856, $l33);
__storeI32($l4 + 2852, $l7);
__storeI32($l4 + 2848, $l17);
F834::run(($l4 + 672) & 0xFFFFFFFF, ($l4 + 2848) & 0xFFFFFFFF);
$t412 = __loadI64($l4 + 672);
$t413 = ($t412 !== 1);
if ($t413) { break 2; }
$t414 = __loadI64($l4 + 680);
$t415 = (((int)(((\unpack('e', \pack('q', $t414))[1]) >= (0.0)))) === 0);
if ($t415) { break 3; }
__storeI64($l27, 0);
__storeI64($l27 + 8, 0);
__storeI32($l27 + 16, 0);
__storeI32($l4 + 2824, 1097345);
F193::run(($l4 + 2848) & 0xFFFFFFFF, ($l4 + 2824) & 0xFFFFFFFF);
do {
$t416 = __loadI64($l4 + 2864);
$t417 = ($t416 < 1);
if ($t417) { break 1; }
F64::run(($l4 + 2848) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 2824) & 0xFFFFFFFF, 1050208, 2, 1879813331);
F2105::run($l3, 1228920, ($l4 + 2824) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t418 = __loadI64($l4 + 2840);
$t419 = ($t418 < 1);
if ($t419) { break 13; }
F64::run(($l4 + 2824) & 0xFFFFFFFF);
break 13;
} while (false);
$t420 = ($l18 < 1);
if ($t420) { break 12; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 12;
} while (false);
$t421 = __loadI64($l4 + 2864);
$t422 = ($t421 < 1);
if ($t422) { break 11; }
F64::run(($l4 + 2848) & 0xFFFFFFFF);
break 11;
} while (false);
$t423 = __loadI64($l4 + 2864);
$t424 = ($t423 < 1);
if ($t424) { break 10; }
F64::run(($l4 + 2848) & 0xFFFFFFFF);
break 10;
} while (false);
F65::run(($l4 + 648) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$t425 = __loadI64($l4 + 664);
$l18 = $t425;
$t426 = __loadI64($l4 + 656);
$l33 = $t426;
$t427 = __loadI32($l4 + 652);
$l7 = $t427;
$t428 = __loadI32($l4 + 648);
$l17 = $t428;
do {
$t429 = __loadI64($l4 + 3128);
$t430 = ($t429 < 1);
if ($t430) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 2876, $l7);
__storeI32($l4 + 2872, $l17);
__storeI64($l4 + 2888, $l18);
__storeI64($l4 + 2880, $l33);
do {
$t431 = (((($l18 < -6917529027641081856)) ? ((__shru64($l18, 56)) & 31) : $l33) === 0);
if ($t431) { break 1; }
F2105::run($l3, 1229568, ($l4 + 2872) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t432 = ($l18 < 1);
if ($t432) { break 10; }
F64::run(($l4 + 2872) & 0xFFFFFFFF);
break 10;
} while (false);
$t433 = ($l18 < 1);
if ($t433) { break 9; }
F64::run(($l4 + 2872) & 0xFFFFFFFF);
break 9;
} while (false);
F65::run(($l4 + 624) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$t434 = __loadI64($l4 + 640);
$l18 = $t434;
$t435 = __loadI64($l4 + 632);
$l33 = $t435;
$t436 = __loadI32($l4 + 628);
$l7 = $t436;
$t437 = __loadI32($l4 + 624);
$l17 = $t437;
do {
$t438 = __loadI64($l4 + 3128);
$t439 = ($t438 < 1);
if ($t439) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1680, $l33);
__storeI32($l4 + 1676, $l7);
__storeI32($l4 + 1672, $l17);
__storeI64($l4 + 1688, $l18);
F831::run(($l4 + 600) & 0xFFFFFFFF, ($l4 + 1672) & 0xFFFFFFFF);
$t440 = __loadI64($l4 + 616);
$l33 = $t440;
$t441 = __loadI64($l4 + 608);
$l34 = $t441;
$t442 = __loadI32($l4 + 604);
$l7 = $t442;
$t443 = __loadI32($l4 + 600);
$l17 = $t443;
do {
$t444 = ($l18 < 1);
if ($t444) { break 1; }
F64::run(($l4 + 1672) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2912, $l33);
__storeI64($l4 + 2904, $l34);
__storeI32($l4 + 2900, $l7);
__storeI32($l4 + 2896, $l17);
do {
$t445 = F386::run(1228896, ($l4 + 2896) & 0xFFFFFFFF);
$t446 = (($t445 & 1) === 0);
if ($t446) { break 1; }
F2105::run($l3, 1229952, ($l4 + 2896) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$l9 = 1;
$t447 = ($l33 < 1);
if ($t447) { break 9; }
F64::run(($l4 + 2896) & 0xFFFFFFFF);
break 9;
} while (false);
$t448 = ($l33 < 1);
if ($t448) { break 8; }
F64::run(($l4 + 2896) & 0xFFFFFFFF);
break 8;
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
$t449 = ($l22 === 0);
if ($t449) { break 1; }
$t450 = F63::run(1229208, ($l4 + 2992) & 0xFFFFFFFF);
$l36 = $t450;
do {
$t451 = ($l18 < 1);
if ($t451) { break 1; }
F64::run(($l4 + 2992) & 0xFFFFFFFF);
} while (false);
$l37 = 1097345;
$l33 = 0;
$l35 = 1;
$l7 = 1058519;
$l18 = 6;
$l38 = 0;
$l17 = 0;
$t452 = $l36;
if ($t452 === 0) { break 3; } elseif ($t452 === 1) { break 4; } elseif ($t452 === 2) { break 5; } elseif ($t452 === 3) { break 6; } elseif ($t452 === 4) { break 13; } elseif ($t452 === 5) { break 13; } elseif ($t452 === 6) { break 13; } elseif ($t452 === 7) { break 2; } elseif ($t452 === 8) { break 2; } elseif ($t452 === 9) { break 7; } elseif ($t452 === 10) { break 8; } else { break 9; }
} while (false);
$l17 = (int)(($l18 < -6917529027641081856));
$t453 = ((($l17) ? ((__shru64($l18, 56)) & 31) : $l34) !== 6);
if ($t453) { break 9; }
$t454 = F21::run(($l17) ? (($l4 + 2992) & 0xFFFFFFFF) : $l7, 1053570, 6);
$t455 = $t454;
if ($t455) { break 9; }
do {
$t456 = ($l18 < 1);
if ($t456) { break 1; }
F64::run(($l4 + 2992) & 0xFFFFFFFF);
} while (false);
F2105::run($l3, 1229040, 1229592, ($l4 + 3188) & 0xFFFFFFFF);
break 19;
} while (false);
$l7 = 1058114;
break 10;
} while (false);
$l37 = 1051826;
$l33 = 4;
break 8;
} while (false);
$l37 = 1051657;
$l33 = 5;
break 7;
} while (false);
$l7 = 1054172;
$l18 = 3;
$l17 = 0;
break 8;
} while (false);
$l7 = 1058502;
$l18 = 23;
$l17 = 1;
$l35 = 1;
break 7;
} while (false);
$l7 = 1054144;
break 5;
} while (false);
$l7 = 1055137;
$l17 = 0;
break 5;
} while (false);
$l7 = 1097345;
$l18 = 0;
$l35 = 1;
$l17 = 0;
$l38 = 1;
$l33 = 0;
$l37 = 1097345;
break 4;
} while (false);
do {
$t457 = F386::run(1229232, ($l4 + 2992) & 0xFFFFFFFF);
$t458 = (($t457 & 1) === 0);
if ($t458) { break 1; }
F2105::run($l3, 1229040, ($l4 + 2992) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t459 = ($l18 < 1);
if ($t459) { break 11; }
F64::run(($l4 + 2992) & 0xFFFFFFFF);
break 11;
} while (false);
$t460 = ($l18 < 1);
if ($t460) { break 10; }
F64::run(($l4 + 2992) & 0xFFFFFFFF);
break 10;
} while (false);
$l7 = 1054172;
$l18 = 3;
$l17 = 0;
$l38 = 0;
$l35 = 0;
break 2;
} while (false);
$l18 = 8;
$l17 = 0;
} while (false);
__storeI64($l4 + 2984, 0);
__storeI64($l4 + 2976, $l33);
__storeI32($l4 + 2972, 0);
__storeI32($l4 + 2968, $l37);
__storeI64($l4 + 2960, 0);
__storeI64($l4 + 2952, $l18);
__storeI32($l4 + 2948, 0);
__storeI32($l4 + 2944, $l7);
do {
$t461 = $l35;
if ($t461) { break 1; }
F2105::run($l3, 1228992, ($l4 + 2968) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t462 = ($l17 === 0);
if ($t462) { break 1; }
$t463 = F21::run($l7, 1058502, 23);
$t464 = $t463;
if ($t464) { break 1; }
F673::run(($l4 + 1264) & 0xFFFFFFFF, $l0, $l1, 1240288);
$t465 = __loadI328U($l4 + 1264);
$t466 = $t465;
if ($t466) { break 2; }
$l18 = 0;
$l7 = 0;
$l17 = 1097345;
$l33 = 0;
break 3;
} while (false);
$t467 = $l38;
if ($t467) { break 9; }
F2105::run($l3, 1229952, ($l4 + 2944) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
break 9;
} while (false);
$t468 = __loadI64($l4 + 1288);
$l33 = $t468;
$t469 = __loadI64($l4 + 1280);
$l18 = $t469;
$t470 = __loadI32($l4 + 1276);
$l7 = $t470;
$t471 = __loadI32($l4 + 1272);
$l17 = $t471;
} while (false);
__storeI64($l4 + 1288, 0);
__storeI64($l4 + 1280, 0);
__storeI64($l4 + 1272, 0);
__storeI64($l4 + 1264, 0);
__storeI64($l4 + 1736, $l33);
__storeI64($l4 + 1728, $l18);
__storeI32($l4 + 1724, $l7);
__storeI32($l4 + 1720, $l17);
F2107::run(($l4 + 536) & 0xFFFFFFFF, ($l4 + 1720) & 0xFFFFFFFF);
$t472 = __loadI64($l4 + 544);
$l33 = $t472;
$t473 = __loadI64($l4 + 536);
$l18 = $t473;
do {
$t474 = __loadI64($l4 + 1736);
$t475 = ($t474 < 1);
if ($t475) { break 1; }
F64::run(($l4 + 1720) & 0xFFFFFFFF);
} while (false);
do {
$t476 = ($l18 !== 1);
if ($t476) { break 1; }
__storeI64($l26, 0);
__storeI64($l26 + 8, 0);
__storeI32($l26 + 16, 0);
__storeI32($l4 + 2920, 1097345);
F2108::run(($l4 + 512) & 0xFFFFFFFF, ((\unpack('e', \pack('q', $l33))[1]) * (-0.5)) + (0.0));
$t477 = __loadI64($l4 + 528);
__storeI64($l4 + 1712, $t477);
$t478 = __loadI64($l4 + 520);
__storeI64($l4 + 1704, $t478);
$t479 = __loadI64($l4 + 512);
__storeI64($l4 + 1696, $t479);
F193::run(($l4 + 1696) & 0xFFFFFFFF, ($l4 + 2920) & 0xFFFFFFFF);
do {
$t480 = __loadI64($l4 + 1712);
$t481 = ($t480 < 1);
if ($t481) { break 1; }
F64::run(($l4 + 1696) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 2920) & 0xFFFFFFFF, 1050208, 2, 1879813331);
F2105::run($l3, 1229952, ($l4 + 2920) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t482 = __loadI64($l4 + 2936);
$t483 = ($t482 < 1);
if ($t483) { break 8; }
F64::run(($l4 + 2920) & 0xFFFFFFFF);
break 8;
} while (false);
F2105::run($l3, 1229952, 1247136, ($l4 + 3188) & 0xFFFFFFFF);
break 7;
} while (false);
do {
$l17 = (int)(($l18 < -6917529027641081856));
$l33 = __add64((($l17) ? ((__shru64($l18, 56)) & 31) : $l34), -4);
$t484 = __ltu64(2, $l33);
if ($t484) { break 1; }
$l7 = ($l17) ? (($l4 + 2992) & 0xFFFFFFFF) : $l7;
do {
do {
do {
do {
$t485 = ($l33 & 0xFFFFFFFF);
if ($t485 === 0) { break 3; } elseif ($t485 === 1) { break 2; } elseif ($t485 === 2) { break 1; } else { break 3; }
} while (false);
$t486 = F21::run($l7, 1053570, 6);
$t487 = $t486;
if ($t487) { break 4; }
do {
$t488 = ($l18 < 1);
if ($t488) { break 1; }
F64::run(($l4 + 2992) & 0xFFFFFFFF);
} while (false);
F2105::run($l3, 1229976, 1229256, ($l4 + 3188) & 0xFFFFFFFF);
F2105::run($l3, 1229088, 1229256, ($l4 + 3188) & 0xFFFFFFFF);
break 10;
} while (false);
$t489 = F21::run($l7, 1051657, 5);
$t490 = ($t489 === 0);
if ($t490) { break 2; }
break 3;
} while (false);
$t491 = __loadI32($l7);
$t492 = ($t491 !== 1952867692);
if ($t492) { break 2; }
} while (false);
F2105::run($l3, 1228992, ($l4 + 2992) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t493 = ($l18 < 1);
if ($t493) { break 7; }
F64::run(($l4 + 2992) & 0xFFFFFFFF);
break 7;
} while (false);
$t494 = ($l18 < 1);
if ($t494) { break 6; }
F64::run(($l4 + 2992) & 0xFFFFFFFF);
break 6;
} while (false);
$t495 = __loadI3216U($l12);
$t496 = ($t495 === 27765);
if ($t496) { break 2; }
} while (false);
$t497 = ($l18 < 1);
if ($t497) { break 4; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 4;
} while (false);
F65::run(($l4 + 488) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
$t498 = __loadI64($l4 + 504);
$l33 = $t498;
$t499 = __loadI64($l4 + 496);
$l18 = $t499;
$t500 = __loadI32($l4 + 492);
$l7 = $t500;
$t501 = __loadI32($l4 + 488);
$l17 = $t501;
do {
$t502 = __loadI64($l4 + 3128);
$t503 = ($t502 < 1);
if ($t503) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1776, $l18);
__storeI32($l4 + 1772, $l7);
__storeI32($l4 + 1768, $l17);
__storeI64($l4 + 1784, $l33);
F831::run(($l4 + 464) & 0xFFFFFFFF, ($l4 + 1768) & 0xFFFFFFFF);
$t504 = __loadI64($l4 + 480);
$l18 = $t504;
$t505 = __loadI64($l4 + 472);
$l34 = $t505;
$t506 = __loadI32($l4 + 468);
$l7 = $t506;
$t507 = __loadI32($l4 + 464);
$l17 = $t507;
do {
$t508 = ($l33 < 1);
if ($t508) { break 1; }
F64::run(($l4 + 1768) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3032, $l18);
__storeI64($l4 + 3024, $l34);
__storeI32($l4 + 3020, $l7);
__storeI32($l4 + 3016, $l17);
do {
$t509 = F386::run(1229544, ($l4 + 3016) & 0xFFFFFFFF);
$t510 = (($t509 & 1) === 0);
if ($t510) { break 1; }
F2105::run($l3, 1229784, ($l4 + 3016) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t511 = ($l18 < 1);
if ($t511) { break 4; }
F64::run(($l4 + 3016) & 0xFFFFFFFF);
break 4;
} while (false);
$t512 = ($l18 < 1);
if ($t512) { break 3; }
F64::run(($l4 + 3016) & 0xFFFFFFFF);
break 3;
} while (false);
$t513 = __loadI64((($l7 << (3 & 31)) & 0xFFFFFFFF) + 1230216);
$l18 = $t513;
$t514 = __loadI32((($l7 << (2 & 31)) & 0xFFFFFFFF) + 1230180);
$l7 = $t514;
} while (false);
__storeI64($l4 + 3056, 0);
__storeI32($l4 + 3044, 0);
__storeI32($l4 + 3040, $l7);
__storeI64($l4 + 3048, $l18);
$t515 = ($l18 === 0);
if ($t515) { break 1; }
F2105::run($l3, 1229784, ($l4 + 3040) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
} while (false);
$l14 = __add64($l14, -1);
$l16 = ($l16 + 12) & 0xFFFFFFFF;
$l15 = __add64($l15, 1);
continue 1;
}
} while (false);
F48::run(939906665, 145);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t516 = ($l19 !== 2);
if ($t516) { break 1; }
$t517 = __loadI3216U($l12);
$t518 = ($t517 !== 29288);
if ($t518) { break 1; }
$t519 = __loadI64($l4 + 3176);
$l15 = $t519;
$t520 = __loadI64($l4 + 3168);
$l14 = (($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $t520;
$t521 = (((((int)(($l14 !== 0))) | $l21) & 1) === 0);
if ($t521) { break 2; }
$t522 = ($l14 === 0);
if ($t522) { break 3; }
$t523 = __loadI64($l4 + 3176);
$l14 = $t523;
__storeI64($l4 + 2072, $l14);
$t524 = __loadI64($l4 + 3168);
__storeI64($l4 + 2064, $t524);
$t525 = __loadI64($l4 + 3160);
__storeI64($l4 + 2056, $t525);
do {
do {
$t526 = ($l14 > 0);
if ($t526) { break 1; }
$t527 = ($l14 !== -5764607523034234880);
if ($t527) { break 2; }
} while (false);
F73::run(($l4 + 2056) & 0xFFFFFFFF);
} while (false);
$t528 = ($l15 < 1);
if ($t528) { break 4; }
F64::run(($l4 + 3160) & 0xFFFFFFFF);
break 4;
} while (false);
do {
$t529 = __loadI64($l4 + 3152);
$t530 = ($t529 < 1);
if ($t530) { break 1; }
F64::run(($l4 + 3136) & 0xFFFFFFFF);
} while (false);
do {
$t531 = __loadI64($l4 + 3176);
$t532 = ($t531 < 1);
if ($t532) { break 1; }
F64::run(($l4 + 3160) & 0xFFFFFFFF);
} while (false);
$l7 = 0;
$t533 = ($l19 !== 3);
if ($t533) { break 6; }
$l7 = 1;
$t534 = F21::run($l12, 1056082, 3);
$t535 = (((int)(($t534 !== 0))) | $l10) & 1;
if ($t535) { break 6; }
$l7 = 1;
__storeI328($l2 + 3105, 1);
break 6;
} while (false);
$t536 = ($l15 < 1);
if ($t536) { break 4; }
$l16 = ($l4 + 3160) & 0xFFFFFFFF;
break 3;
} while (false);
do {
$t537 = ($l15 < 1);
if ($t537) { break 1; }
F64::run(($l4 + 3160) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2072, 0);
__storeI64($l4 + 2064, 7);
__storeI32($l4 + 2060, 0);
__storeI32($l4 + 2056, 1088362);
} while (false);
$t538 = __loadI64($l4 + 2072);
__storeI64($l4 + 2544, $t538);
$t539 = __loadI64($l4 + 2064);
__storeI64($l4 + 2536, $t539);
$t540 = __loadI64($l4 + 2056);
__storeI64($l4 + 2528, $t540);
F2105::run($l3, 1229112, 1229160, ($l4 + 3188) & 0xFFFFFFFF);
F2105::run($l3, 1229424, ($l4 + 2056) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
F2105::run($l3, 1229568, ($l4 + 2056) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t541 = __loadI64($l4 + 2544);
$t542 = ($t541 < 1);
if ($t542) { break 2; }
$l16 = ($l4 + 2528) & 0xFFFFFFFF;
} while (false);
F64::run($l16);
} while (false);
do {
$t543 = ($l7 === 0);
if ($t543) { break 1; }
do {
$t544 = (((int)(($l23 <= (1.0)))) === 0);
if ($t544) { break 1; }
F2105::run($l3, 1229760, 1229472, ($l4 + 3188) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 2508, 0);
__storeI32($l4 + 2504, 1097345);
__storeI64($l4 + 2516, 0);
__storeI32($l4 + 2524, 0);
F2108::run(($l4 + 344) & 0xFFFFFFFF, $l23 + (-2.0));
$t545 = __loadI64($l4 + 360);
__storeI64($l4 + 1520, $t545);
$t546 = __loadI64($l4 + 352);
__storeI64($l4 + 1512, $t546);
$t547 = __loadI64($l4 + 344);
__storeI64($l4 + 1504, $t547);
F193::run(($l4 + 1504) & 0xFFFFFFFF, ($l4 + 2504) & 0xFFFFFFFF);
do {
$t548 = __loadI64($l4 + 1520);
$t549 = ($t548 < 1);
if ($t549) { break 1; }
F64::run(($l4 + 1504) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 2504) & 0xFFFFFFFF, 1050208, 2, 1879813331);
F2105::run($l3, 1240288, ($l4 + 2504) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t550 = __loadI64($l4 + 2520);
$t551 = ($t550 < 1);
if ($t551) { break 1; }
F64::run(($l4 + 2504) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t552 = __loadI64($l4 + 3152);
$l15 = $t552;
$t553 = __loadI64($l4 + 3144);
$l18 = (($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $t553;
$l14 = __add64($l18, -4);
$t554 = __ltu64(2, $l14);
if ($t554) { break 1; }
do {
do {
do {
$t555 = ($l14 & 0xFFFFFFFF);
if ($t555 === 0) { break 1; } elseif ($t555 === 1) { break 2; } elseif ($t555 === 2) { break 3; } else { break 1; }
} while (false);
$t556 = __loadI32($l4 + 3136);
$l7 = $t556;
$t557 = __loadI32(((($l15 < -6917529027641081856)) ? (($l4 + 3136) & 0xFFFFFFFF) : $l7));
$t558 = ($t557 !== 1952867692);
if ($t558) { break 3; }
$l14 = 3;
$l17 = 1050207;
break 5;
} while (false);
$t559 = __loadI32($l4 + 3136);
$l7 = $t559;
$t560 = F21::run((($l15 < -6917529027641081856)) ? (($l4 + 3136) & 0xFFFFFFFF) : $l7, 1051657, 5);
$t561 = $t560;
if ($t561) { break 2; }
break 3;
} while (false);
$t562 = __loadI32($l4 + 3136);
$l7 = $t562;
$t563 = F21::run((($l15 < -6917529027641081856)) ? (($l4 + 3136) & 0xFFFFFFFF) : $l7, 1053570, 6);
$t564 = ($t563 === 0);
if ($t564) { break 2; }
} while (false);
$l7 = 0;
$t565 = ($l15 < 1);
if ($t565) { break 3; }
F64::run(($l4 + 3136) & 0xFFFFFFFF);
break 3;
} while (false);
$l14 = 4;
$l17 = 1054303;
} while (false);
__storeI64($l4 + 1496, 0);
__storeI64($l4 + 1488, $l14);
$l16 = 0;
__storeI32($l4 + 1484, 0);
__storeI32($l4 + 1480, $l17);
F2105::run($l3, 1229976, ($l4 + 1480) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
do {
$t566 = ($l18 !== 5);
if ($t566) { break 1; }
$t567 = F21::run((($l15 < -6917529027641081856)) ? (($l4 + 3136) & 0xFFFFFFFF) : $l7, 1051657, 5);
$l16 = (int)(($t567 === 0));
} while (false);
do {
$t568 = ($l15 < 1);
if ($t568) { break 1; }
F64::run(($l4 + 3136) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1472, 0);
$l7 = 0;
__storeI32($l4 + 1460, 0);
__storeI64($l4 + 1464, ($l16) ? 3 : 4);
__storeI32($l4 + 1456, ($l16) ? 1050207 : 1054303);
F2105::run($l3, 1229088, ($l4 + 1456) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
} while (false);
do {
$t569 = (($l10 & 1) === 0);
if ($t569) { break 1; }
do {
$t570 = ($l7 === 0);
if ($t570) { break 1; }
$t571 = F21::run($l12, 1056082, 3);
$t572 = ($t571 === 0);
if ($t572) { break 2; }
$t573 = F21::run($l12, 1054377, 3);
$t574 = ($t573 === 0);
if ($t574) { break 2; }
} while (false);
do {
$t575 = ($l19 !== 6);
if ($t575) { break 1; }
$t576 = F21::run($l12, 1050551, 6);
$t577 = ($t576 === 0);
if ($t577) { break 3; }
} while (false);
F2105::run($l3, 1229496, 1229640, ($l4 + 3188) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t578 = ($l19 !== 2);
if ($t578) { break 1; }
$t579 = __loadI3216U($l12);
$t580 = ($t579 === 25716);
if ($t580) { break 2; }
$t581 = __loadI3216U($l12);
$t582 = ($t581 === 26740);
if ($t582) { break 2; }
$t583 = __loadI6416U($l12);
$t584 = ($t583 !== 29300);
if ($t584) { break 4; }
break 3;
} while (false);
$t585 = ($l19 !== 5);
if ($t585) { break 3; }
$t586 = __loadI6432U((($l12 + 1) & 0xFFFFFFFF));
$t587 = __loadI6432U($l12);
$l15 = ($t586 << (32 & 63)) | $t587;
$t588 = ($l15 === 7233173975518767220);
if ($t588) { break 2; }
$t589 = ($l15 === 8390047116561442420);
if ($t589) { break 2; }
$t590 = ($l15 !== 8747238844642845300);
if ($t590) { break 3; }
break 2;
} while (false);
$l12 = ($l4 + 2456) & 0xFFFFFFFF;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t591 = ($l11 === 4294967295);
if ($t591) { break 3; }
$t592 = ($l16 > 3);
if ($t592) { break 3; }
do {
do {
do {
do {
$t593 = !__ltu64($l11, $l5);
if ($t593) { break 1; }
$l7 = ($l6 + (__mul32($l11, 28))) & 0xFFFFFFFF;
$t594 = __loadI328U($l7 + 26);
$t595 = ($t594 !== 1);
if ($t595) { break 7; }
$t596 = __loadI3216U($l7 + 24);
$l17 = $t596;
$t597 = !__ltu64($l17, $l20);
if ($t597) { break 2; }
$t598 = __loadI32($l7);
$l8 = $t598;
$l7 = ($l13 + (__mul32($l17, 24))) & 0xFFFFFFFF;
$t599 = __loadI32($l7);
$t600 = __loadI64($l7 + 16);
$l15 = $t600;
$l17 = (int)(($l15 < -6917529027641081856));
$l1 = ($l17) ? $l7 : $t599;
$t601 = __loadI64($l7 + 8);
$l15 = ($l17) ? ((__shru64($l15, 56)) & 31) : $t601;
$l7 = 1;
$t602 = $l9 & 1;
if ($t602) { break 4; }
__storeI64($l4 + 1112, -5764607523034234880);
__storeI64($l4 + 1104, $l15);
__storeI32($l4 + 1100, 0);
__storeI32($l4 + 1096, $l1);
$t603 = F386::run(1229856, ($l4 + 1096) & 0xFFFFFFFF);
$t604 = (($t603 & 1) === 0);
if ($t604) { break 3; }
F673::run(($l4 + 2448) & 0xFFFFFFFF, $l0, $l11, 1234912);
$t605 = __loadI328U($l4 + 2448);
$t606 = ($t605 === 0);
if ($t606) { break 3; }
$t607 = __loadI64($l12 + 16);
__storeI64($l4 + 2496, $t607);
$t608 = __loadI64($l12 + 8);
__storeI64($l4 + 2488, $t608);
$t609 = __loadI64($l12);
__storeI64($l4 + 2480, $t609);
F65::run(($l4 + 272) & 0xFFFFFFFF, ($l4 + 2480) & 0xFFFFFFFF);
$t610 = __loadI64($l4 + 288);
$l18 = $t610;
$t611 = __loadI64($l4 + 280);
$l14 = $t611;
$t612 = __loadI32($l4 + 276);
$l17 = $t612;
$t613 = __loadI32($l4 + 272);
$l9 = $t613;
do {
$t614 = __loadI64($l4 + 2496);
$t615 = ($t614 < 1);
if ($t615) { break 1; }
F64::run(($l4 + 2480) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1440, $l14);
__storeI32($l4 + 1436, $l17);
__storeI32($l4 + 1432, $l9);
__storeI64($l4 + 1448, $l18);
F831::run(($l4 + 248) & 0xFFFFFFFF, ($l4 + 1432) & 0xFFFFFFFF);
$t616 = __loadI64($l4 + 264);
$l14 = $t616;
$t617 = __loadI64($l4 + 256);
$l19 = $t617;
$t618 = __loadI32($l4 + 252);
$l17 = $t618;
$t619 = __loadI32($l4 + 248);
$l9 = $t619;
do {
$t620 = ($l18 < 1);
if ($t620) { break 1; }
F64::run(($l4 + 1432) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2440, $l14);
__storeI64($l4 + 2432, $l19);
__storeI32($l4 + 2428, $l17);
__storeI32($l4 + 2424, $l9);
do {
do {
$t621 = F386::run(1228896, ($l4 + 2424) & 0xFFFFFFFF);
$l17 = $t621;
$t622 = (($l17 & 1) === 0);
if ($t622) { break 1; }
F2105::run($l3, 1229952, ($l4 + 2424) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t623 = ($l14 >= 1);
if ($t623) { break 2; }
break 6;
} while (false);
$l7 = 0;
$t624 = ($l14 < 1);
if ($t624) { break 5; }
} while (false);
F64::run(($l4 + 2424) & 0xFFFFFFFF);
$l7 = $l17;
break 4;
} while (false);
F48::run(939906665, 1140);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(939906665, 1155);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 0;
} while (false);
do {
do {
$t625 = ($l15 !== 5);
if ($t625) { break 1; }
$t626 = F21::run($l1, 1058726, 5);
$t627 = ($t626 === 0);
if ($t627) { break 2; }
} while (false);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l9 = $l7;
$l11 = $l8;
continue 2;
} while (false);
break;
}
F673::run(($l4 + 2368) & 0xFFFFFFFF, $l0, $l11, 1234816);
do {
$t628 = __loadI328U($l4 + 2368);
$t629 = ($t628 === 0);
if ($t629) { break 1; }
$t630 = __loadI64($l4 + 2392);
__storeI64($l4 + 2416, $t630);
$t631 = __loadI64($l4 + 2384);
__storeI64($l4 + 2408, $t631);
$t632 = __loadI64($l4 + 2376);
__storeI64($l4 + 2400, $t632);
F65::run(($l4 + 224) & 0xFFFFFFFF, ($l4 + 2400) & 0xFFFFFFFF);
$t633 = __loadI64($l4 + 240);
__storeI64($l4 + 2360, $t633);
$t634 = __loadI64($l4 + 232);
__storeI64($l4 + 2352, $t634);
$t635 = __loadI64($l4 + 224);
__storeI64($l4 + 2344, $t635);
do {
$t636 = __loadI64($l4 + 2416);
$t637 = ($t636 < 1);
if ($t637) { break 1; }
F64::run(($l4 + 2400) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t638 = F832::run(($l4 + 2344) & 0xFFFFFFFF, 1229352);
$t639 = $t638 & 1;
if ($t639) { break 1; }
$t640 = F832::run(($l4 + 2344) & 0xFFFFFFFF, 1229304);
$t641 = $t640 & 1;
if ($t641) { break 1; }
$t642 = F832::run(($l4 + 2344) & 0xFFFFFFFF, 1246560);
$t643 = (($t642 & 1) === 0);
if ($t643) { break 2; }
} while (false);
F2105::run($l3, 1245120, ($l4 + 2344) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t644 = __loadI64($l4 + 2360);
$t645 = ($t644 < 1);
if ($t645) { break 3; }
$l7 = ($l4 + 2344) & 0xFFFFFFFF;
break 2;
} while (false);
F834::run(($l4 + 208) & 0xFFFFFFFF, ($l4 + 2344) & 0xFFFFFFFF);
do {
do {
$t646 = __loadI64($l4 + 208);
$t647 = ($t646 !== 1);
if ($t647) { break 1; }
$t648 = __loadI64($l4 + 216);
$t649 = (((int)(((\unpack('e', \pack('q', $t648))[1]) >= (0.0)))) === 0);
if ($t649) { break 2; }
__storeI64($l4 + 2324, 0);
__storeI32($l4 + 2320, 1097345);
__storeI64($l4 + 2332, 0);
__storeI32($l4 + 2340, 0);
F193::run(($l4 + 2344) & 0xFFFFFFFF, ($l4 + 2320) & 0xFFFFFFFF);
do {
$t650 = __loadI64($l4 + 2360);
$t651 = ($t650 < 1);
if ($t651) { break 1; }
F64::run(($l4 + 2344) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 2320) & 0xFFFFFFFF, 1050208, 2, 1879813331);
F2105::run($l3, 1245120, ($l4 + 2320) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t652 = __loadI64($l4 + 2336);
$t653 = ($t652 < 1);
if ($t653) { break 4; }
$l7 = ($l4 + 2320) & 0xFFFFFFFF;
break 3;
} while (false);
$t654 = __loadI64($l4 + 2360);
$t655 = ($t654 < 1);
if ($t655) { break 3; }
$l7 = ($l4 + 2344) & 0xFFFFFFFF;
break 2;
} while (false);
$t656 = __loadI64($l4 + 2360);
$t657 = ($t656 < 1);
if ($t657) { break 2; }
$l7 = ($l4 + 2344) & 0xFFFFFFFF;
} while (false);
F64::run($l7);
} while (false);
F673::run(($l4 + 2264) & 0xFFFFFFFF, $l0, $l11, 1241032);
do {
$t658 = __loadI328U($l4 + 2264);
$t659 = ($t658 === 0);
if ($t659) { break 1; }
$t660 = __loadI64($l4 + 2288);
__storeI64($l4 + 2312, $t660);
$t661 = __loadI64($l4 + 2280);
__storeI64($l4 + 2304, $t661);
$t662 = __loadI64($l4 + 2272);
__storeI64($l4 + 2296, $t662);
$t663 = F2109::run(($l4 + 2296) & 0xFFFFFFFF, 1.0);
$l23 = $t663;
do {
$t664 = __loadI64($l4 + 2312);
$t665 = ($t664 < 1);
if ($t665) { break 1; }
F64::run(($l4 + 2296) & 0xFFFFFFFF);
} while (false);
$t666 = (((int)(($l23 > (0.0)))) === 0);
if ($t666) { break 1; }
F2105::run($l3, 1229280, 1229736, ($l4 + 3188) & 0xFFFFFFFF);
F2105::run($l3, 1229112, 1229400, ($l4 + 3188) & 0xFFFFFFFF);
} while (false);
F673::run(($l4 + 2208) & 0xFFFFFFFF, $l0, $l11, 1234792);
$t667 = __loadI328U($l4 + 2208);
$t668 = ($t667 === 0);
if ($t668) { break 2; }
$t669 = __loadI64($l4 + 2232);
__storeI64($l4 + 2256, $t669);
$t670 = __loadI64($l4 + 2224);
__storeI64($l4 + 2248, $t670);
$t671 = __loadI64($l4 + 2216);
__storeI64($l4 + 2240, $t671);
F65::run(($l4 + 184) & 0xFFFFFFFF, ($l4 + 2240) & 0xFFFFFFFF);
$t672 = __loadI64($l4 + 200);
$l18 = $t672;
__storeI64($l4 + 1424, $l18);
$t673 = __loadI64($l4 + 192);
__storeI64($l4 + 1416, $t673);
$t674 = __loadI64($l4 + 184);
__storeI64($l4 + 1408, $t674);
do {
$t675 = __loadI64($l4 + 2256);
$t676 = ($t675 < 1);
if ($t676) { break 1; }
F64::run(($l4 + 2240) & 0xFFFFFFFF);
} while (false);
F831::run(($l4 + 160) & 0xFFFFFFFF, ($l4 + 1408) & 0xFFFFFFFF);
$t677 = __loadI64($l4 + 176);
$l15 = $t677;
$t678 = __loadI64($l4 + 168);
$l14 = $t678;
$t679 = __loadI32($l4 + 164);
$l7 = $t679;
$t680 = __loadI32($l4 + 160);
$l0 = $t680;
do {
$t681 = ($l18 < 1);
if ($t681) { break 1; }
F64::run(($l4 + 1408) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 2188, $l7);
__storeI32($l4 + 2184, $l0);
__storeI64($l4 + 2200, $l15);
__storeI64($l4 + 2192, $l14);
$l7 = 0;
do {
do {
$l14 = __add64(((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $l14), -3);
$t682 = __ltu64(1, $l14);
if ($t682) { break 1; }
do {
do {
$t683 = ($l14 & 0xFFFFFFFF);
if ($t683 === 0) { break 1; } elseif ($t683 === 1) { break 2; } else { break 1; }
} while (false);
$t684 = F21::run((($l15 < -6917529027641081856)) ? (($l4 + 2184) & 0xFFFFFFFF) : $l0, 1055687, 3);
$t685 = $t684;
if ($t685) { break 2; }
do {
$t686 = ($l15 < 1);
if ($t686) { break 1; }
F64::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
F2105::run($l3, 1229280, 1229736, ($l4 + 3188) & 0xFFFFFFFF);
F2105::run($l3, 1229112, 1229160, ($l4 + 3188) & 0xFFFFFFFF);
break 5;
} while (false);
$l0 = (($l15 < -6917529027641081856)) ? (($l4 + 2184) & 0xFFFFFFFF) : $l0;
$t687 = __loadI32($l0);
$t688 = ($t687 === 1936486243);
if ($t688) { break 2; }
$t689 = __loadI32($l0);
$l7 = (int)(($t689 === 1701736302));
} while (false);
do {
$t690 = ($l15 < 1);
if ($t690) { break 1; }
F64::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
$t691 = ($l7 === 0);
if ($t691) { break 3; }
F2105::run($l3, 1229112, 1232000, ($l4 + 3188) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t692 = ($l15 < 1);
if ($t692) { break 1; }
F64::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
F2105::run($l3, 1229064, 1229736, ($l4 + 3188) & 0xFFFFFFFF);
F2105::run($l3, 1229688, 1229736, ($l4 + 3188) & 0xFFFFFFFF);
F2105::run($l3, 1229184, 1229160, ($l4 + 3188) & 0xFFFFFFFF);
F2105::run($l3, 1230072, 1229160, ($l4 + 3188) & 0xFFFFFFFF);
break 2;
} while (false);
$l7 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t693 = ($l11 === 4294967295);
if ($t693) { break 6; }
$t694 = ($l7 > 2);
if ($t694) { break 6; }
$t695 = !__ltu64($l11, $l5);
if ($t695) { break 2; }
$l16 = ($l6 + (__mul32($l11, 28))) & 0xFFFFFFFF;
$t696 = __loadI328U($l16 + 26);
$t697 = ($t696 !== 1);
if ($t697) { break 6; }
$t698 = __loadI3216U($l16 + 24);
$l17 = $t698;
$t699 = !__ltu64($l17, $l20);
if ($t699) { break 3; }
$t700 = __loadI32($l16);
$l1 = $t700;
do {
do {
$l16 = ($l13 + (__mul32($l17, 24))) & 0xFFFFFFFF;
$t701 = __loadI64($l16 + 16);
$l15 = $t701;
$t702 = __loadI64($l16 + 8);
$l17 = (int)(($l15 < -6917529027641081856));
$t703 = ((($l17) ? ((__shru64($l15, 56)) & 31) : $t702) !== 5);
if ($t703) { break 1; }
$t704 = __loadI32($l16);
$t705 = F21::run(($l17) ? $l16 : $t704, 1058726, 5);
$t706 = ($t705 === 0);
if ($t706) { break 2; }
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l11 = $l1;
continue 2;
} while (false);
break;
}
F673::run(($l4 + 2128) & 0xFFFFFFFF, $l0, $l11, 1234792);
$t707 = __loadI328U($l4 + 2128);
$t708 = ($t707 === 0);
if ($t708) { break 5; }
$t709 = __loadI64($l4 + 2152);
__storeI64($l4 + 2176, $t709);
$t710 = __loadI64($l4 + 2144);
__storeI64($l4 + 2168, $t710);
$t711 = __loadI64($l4 + 2136);
__storeI64($l4 + 2160, $t711);
F65::run(($l4 + 320) & 0xFFFFFFFF, ($l4 + 2160) & 0xFFFFFFFF);
$t712 = __loadI64($l4 + 336);
$l18 = $t712;
__storeI64($l4 + 1400, $l18);
$t713 = __loadI64($l4 + 328);
__storeI64($l4 + 1392, $t713);
$t714 = __loadI64($l4 + 320);
__storeI64($l4 + 1384, $t714);
$t715 = __loadI64($l4 + 2176);
$t716 = ($t715 >= 1);
if ($t716) { break 3; }
break 4;
} while (false);
F48::run(939906665, 1392);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(939906665, 1407);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l4 + 2160) & 0xFFFFFFFF);
} while (false);
F831::run(($l4 + 296) & 0xFFFFFFFF, ($l4 + 1384) & 0xFFFFFFFF);
$t717 = __loadI64($l4 + 312);
$l15 = $t717;
$t718 = __loadI64($l4 + 304);
$l14 = $t718;
$t719 = __loadI32($l4 + 300);
$l7 = $t719;
$t720 = __loadI32($l4 + 296);
$l0 = $t720;
do {
$t721 = ($l18 < 1);
if ($t721) { break 1; }
F64::run(($l4 + 1384) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2120, $l15);
__storeI64($l4 + 2112, $l14);
__storeI32($l4 + 2108, $l7);
__storeI32($l4 + 2104, $l0);
do {
do {
do {
do {
do {
$t722 = ($l19 !== 2);
if ($t722) { break 1; }
$t723 = __loadI3216U($l12);
$t724 = ($t723 !== 29300);
if ($t724) { break 2; }
$l7 = (int)(($l15 < -6917529027641081856));
$t725 = ((($l7) ? ((__shru64($l15, 56)) & 31) : $l14) !== 4);
if ($t725) { break 2; }
$t726 = __loadI32((($l7) ? (($l4 + 2104) & 0xFFFFFFFF) : $l0));
$t727 = ($t726 !== 1937207154);
if ($t727) { break 2; }
$t728 = ($l15 < 1);
if ($t728) { break 4; }
F64::run(($l4 + 2104) & 0xFFFFFFFF);
break 4;
} while (false);
$t729 = ($l19 !== 5);
if ($t729) { break 1; }
$t730 = F21::run($l12, 1050011, 5);
$t731 = ($t730 === 0);
if ($t731) { break 2; }
$t732 = F21::run($l12, 1059871, 5);
$t733 = ($t732 === 0);
if ($t733) { break 2; }
$t734 = F21::run($l12, 1050892, 5);
$t735 = ($t734 === 0);
if ($t735) { break 2; }
} while (false);
$t736 = ($l15 < 1);
if ($t736) { break 4; }
F64::run(($l4 + 2104) & 0xFFFFFFFF);
break 4;
} while (false);
$l7 = (int)(($l15 < -6917529027641081856));
$t737 = ((($l7) ? ((__shru64($l15, 56)) & 31) : $l14) !== 6);
if ($t737) { break 2; }
$t738 = F21::run(($l7) ? (($l4 + 2104) & 0xFFFFFFFF) : $l0, 1052563, 6);
$l0 = $t738;
do {
$t739 = ($l15 < 1);
if ($t739) { break 1; }
F64::run(($l4 + 2104) & 0xFFFFFFFF);
} while (false);
$t740 = $l0;
if ($t740) { break 3; }
} while (false);
F2105::run($l3, 1230024, 1229736, ($l4 + 3188) & 0xFFFFFFFF);
F2105::run($l3, 1229760, 1229736, ($l4 + 3188) & 0xFFFFFFFF);
F2105::run($l3, 1229016, 1229160, ($l4 + 3188) & 0xFFFFFFFF);
F2105::run($l3, 1229136, 1229160, ($l4 + 3188) & 0xFFFFFFFF);
break 2;
} while (false);
$t741 = ($l15 < 1);
if ($t741) { break 1; }
F64::run(($l4 + 2104) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 3488) & 0xFFFFFFFF;
}
}
