<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2172 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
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
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 2064) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = 0;
do {
$t0 = F1524::run($l0, $l7, 5, ($l4 + 232) & 0xFFFFFFFF);
$l14 = $t0;
$t1 = (($l14 & 255) !== 1);
if ($t1) { break 1; }
$l15 = ((__shru64($l14, 32)) & 0xFFFFFFFF);
F2171::run(($l12 + 144) & 0xFFFFFFFF, $l0, $l15, 1239888, 1239528);
__storeI32($l12 + 1028, 0);
$t2 = __loadI64($l12 + 160);
$l14 = $t2;
__storeI64($l12 + 1040, $l14);
$t3 = __loadI64($l12 + 152);
$l16 = $t3;
__storeI64($l12 + 1032, $l16);
$t4 = __loadI32($l12 + 144);
$l13 = $t4;
__storeI32($l12 + 1024, $l13);
F2171::run(($l12 + 120) & 0xFFFFFFFF, $l0, $l15, 1239672, 1239432);
__storeI32($l12 + 1004, 0);
$t5 = __loadI64($l12 + 136);
$l17 = $t5;
__storeI64($l12 + 1016, $l17);
$t6 = __loadI64($l12 + 128);
$l18 = $t6;
__storeI64($l12 + 1008, $l18);
$t7 = __loadI32($l12 + 120);
$l19 = $t7;
__storeI32($l12 + 1000, $l19);
F2463::run(($l12 + 96) & 0xFFFFFFFF, $l0, $l1, 1239816, $l8);
$t8 = __loadI64($l12 + 112);
$l20 = $t8;
__storeI64($l12 + 992, $l20);
$t9 = __loadI64($l12 + 104);
$l21 = $t9;
__storeI64($l12 + 984, $l21);
$t10 = __loadI64($l12 + 96);
__storeI64($l12 + 976, $t10);
do {
do {
$t11 = (((($l20 < -6917529027641081856)) ? ((__shru64($l20, 56)) & 31) : $l21) === 0);
if ($t11) { break 1; }
$t12 = __loadI64($l12 + 992);
$l20 = $t12;
__storeI64($l12 + 304, $l20);
$t13 = __loadI64($l12 + 984);
$l21 = $t13;
__storeI64($l12 + 296, $l21);
$t14 = __loadI64($l12 + 976);
__storeI64($l12 + 288, $t14);
break 2;
} while (false);
do {
$t15 = ($l20 < 1);
if ($t15) { break 1; }
F64::run(($l12 + 976) & 0xFFFFFFFF);
} while (false);
F2463::run(($l12 + 72) & 0xFFFFFFFF, $l0, $l15, 1240008, $l8);
$t16 = __loadI64($l12 + 88);
$l20 = $t16;
__storeI64($l12 + 304, $l20);
$t17 = __loadI64($l12 + 80);
$l21 = $t17;
__storeI64($l12 + 296, $l21);
$t18 = __loadI64($l12 + 72);
__storeI64($l12 + 288, $t18);
} while (false);
$l22 = 0;
do {
$l23 = (int)(($l20 < -6917529027641081856));
$t19 = ((($l23) ? ((__shru64($l20, 56)) & 31) : $l21) !== 5);
if ($t19) { break 1; }
$t20 = __loadI32($l12 + 288);
$t21 = F21::run(($l23) ? (($l12 + 288) & 0xFFFFFFFF) : $t20, 1060163, 5);
$l22 = (int)(($t21 === 0));
} while (false);
do {
$t22 = ($l20 < 1);
if ($t22) { break 1; }
F64::run(($l12 + 288) & 0xFFFFFFFF);
} while (false);
do {
do {
$l23 = (int)(($l14 < -6917529027641081856));
$l20 = ($l23) ? ((__shru64($l14, 56)) & 31) : $l16;
$t23 = ($l20 !== 14);
if ($t23) { break 1; }
$t24 = F21::run(($l23) ? (($l12 + 1024) & 0xFFFFFFFF) : $l13, 1057747, 14);
$t25 = $t24;
if ($t25) { break 1; }
do {
$l23 = (int)(($l17 < -6917529027641081856));
$t26 = ((($l23) ? ((__shru64($l17, 56)) & 31) : $l18) !== 17);
if ($t26) { break 1; }
$t27 = F21::run(($l23) ? (($l12 + 1000) & 0xFFFFFFFF) : $l19, 1050228, 17);
$t28 = ($t27 === 0);
if ($t28) { break 2; }
} while (false);
__storeI64($l12 + 968, 0);
__storeI64($l12 + 960, 0);
__storeI64($l12 + 952, 0);
__storeI64($l12 + 944, 0);
break 2;
} while (false);
F2464::run(($l12 + 944) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10);
} while (false);
__copy($__bloodpdfEngineM, ($l12 + 896) & 0xFFFFFFFF, $l4, 48);
do {
$t29 = __loadI64($l2 + 16);
$l16 = $t29;
$t30 = __loadI64($l2 + 8);
$l3 = (int)(($l16 < -6917529027641081856));
$t31 = ((($l3) ? ((__shru64($l16, 56)) & 31) : $t30) !== 3);
if ($t31) { break 1; }
$t32 = __loadI32($l2);
$t33 = F21::run(($l3) ? $l2 : $t32, 1057758, 3);
$t34 = $t33;
if ($t34) { break 1; }
$t35 = __loadF64($l4 + 440);
$l24 = $t35;
$t36 = F1854::run($l0, $l1, 1243640, $l5, $l24);
$l25 = $t36;
$t37 = F1854::run($l0, $l1, 1243712, $l6, $l24);
$l24 = $t37;
__storeI64($l12 + 248, 0);
__storeI64($l12 + 240, 4607182418800017408);
__storeI64($l12 + 256, 0);
__storeF64($l12 + 280, $l24);
__storeF64($l12 + 272, $l25);
__storeI64($l12 + 264, 4607182418800017408);
F1389::run(($l12 + 896) & 0xFFFFFFFF, $l4, ($l12 + 240) & 0xFFFFFFFF);
$t38 = __loadF64($l12 + 944);
__storeF64($l12 + 944, $t38 - $l25);
$t39 = __loadF64($l12 + 952);
__storeF64($l12 + 952, $t39 - $l24);
} while (false);
$l2 = 0;
do {
$t40 = ($l20 !== 14);
if ($t40) { break 1; }
$t41 = F21::run((($l14 < -6917529027641081856)) ? (($l12 + 1024) & 0xFFFFFFFF) : $l13, 1057747, 14);
$l2 = (int)(($t41 === 0));
} while (false);
do {
$t42 = ($l14 < 1);
if ($t42) { break 1; }
F64::run(($l12 + 1024) & 0xFFFFFFFF);
} while (false);
do {
do {
$t43 = ($l2 === 0);
if ($t43) { break 1; }
$t44 = __loadF64($l4 + 440);
$l25 = $t44;
F1855::run(($l12 + 56) & 0xFFFFFFFF, $l0, $l15, 1243640, $l5, $l25);
$t45 = __loadF64($l12 + 64);
$l24 = $t45;
$t46 = __loadI64($l12 + 56);
$l14 = $t46;
F1855::run(($l12 + 40) & 0xFFFFFFFF, $l0, $l15, 1243712, $l6, $l25);
$t47 = __loadF64($l12 + 48);
$l26 = $t47;
$t48 = __loadI64($l12 + 40);
$l20 = $t48;
F1855::run(($l12 + 24) & 0xFFFFFFFF, $l0, $l15, 1246712, $l5, $l25);
$t49 = __loadF64($l12 + 32);
$l27 = $t49;
$t50 = __loadI64($l12 + 24);
$l16 = $t50;
F1855::run(($l12 + 8) & 0xFFFFFFFF, $l0, $l15, 1240032, $l6, $l25);
$l28 = (($l14 === 0)) ? ($l5 * (-0.1)) : $l24;
$l26 = (($l20 === 0)) ? ($l6 * (-0.1)) : $l26;
$l25 = (($l16 === 0)) ? ($l5 * (1.2)) : $l27;
$t51 = __loadF64($l12 + 16);
$t52 = __loadI64($l12 + 8);
$l24 = (($t52 === 0)) ? ($l6 * (1.2)) : $t51;
break 2;
} while (false);
$t53 = F2004::run($l0, $l15, 1243640, -0.1);
$l25 = $t53;
$t54 = __loadF64($l12 + 944);
$t55 = __loadF64($l12 + 960);
$l26 = $t55;
$l28 = $t54 + ($l25 * $l26);
$t56 = F2004::run($l0, $l15, 1243712, -0.1);
$l27 = $t56;
$t57 = __loadF64($l12 + 952);
$l29 = $t57;
$t58 = __loadF64($l12 + 968);
$l24 = $t58;
$t59 = F2004::run($l0, $l15, 1246712, 1.2);
$l25 = $l26 * $t59;
$l26 = $l29 + ($l27 * $l24);
$t60 = F2004::run($l0, $l15, 1240032, 1.2);
$l24 = $l24 * $t60;
} while (false);
do {
do {
do {
$t61 = ($l25 <= (1.0E-9));
if ($t61) { break 1; }
$t62 = ($l24 <= (1.0E-9));
if ($t62) { break 1; }
$l4 = 0;
do {
$l2 = (int)(($l17 < -6917529027641081856));
$t63 = ((($l2) ? ((__shru64($l17, 56)) & 31) : $l18) !== 17);
if ($t63) { break 1; }
$t64 = F21::run(($l2) ? (($l12 + 1000) & 0xFFFFFFFF) : $l19, 1050228, 17);
$l4 = (int)(($t64 === 0));
} while (false);
do {
$t65 = ($l17 < 1);
if ($t65) { break 1; }
F64::run(($l12 + 1000) & 0xFFFFFFFF);
} while (false);
$t66 = ($l4 === 0);
if ($t66) { break 2; }
__storeI64($l12 + 200, 0);
$t67 = __loadF64($l12 + 960);
__storeF64($l12 + 192, $t67);
__storeI64($l12 + 208, 0);
$t68 = __loadF64($l12 + 952);
__storeF64($l12 + 232, $t68);
$t69 = __loadF64($l12 + 944);
__storeF64($l12 + 224, $t69);
$t70 = __loadF64($l12 + 968);
__storeF64($l12 + 216, $t70);
F1389::run(($l12 + 832) & 0xFFFFFFFF, ($l12 + 896) & 0xFFFFFFFF, ($l12 + 192) & 0xFFFFFFFF);
$l27 = 1.0;
$l29 = 1.0;
break 3;
} while (false);
$l13 = 2;
$t71 = ($l17 < 1);
if ($t71) { break 3; }
F64::run(($l12 + 1000) & 0xFFFFFFFF);
break 3;
} while (false);
__copy($__bloodpdfEngineM, ($l12 + 832) & 0xFFFFFFFF, ($l12 + 896) & 0xFFFFFFFF, 48);
$l27 = $l5;
$l29 = $l6;
} while (false);
__storeF64($l12 + 888, $l29);
__storeF64($l12 + 880, $l27);
__storeI64($l12 + 808, 0);
__storeI64($l12 + 816, 0);
__storeI64($l12 + 824, 0);
F2173::run(($l12 + 168) & 0xFFFFFFFF, $l28, $l26, $l25, $l24, ($l12 + 896) & 0xFFFFFFFF);
F1803::run(($l12 + 808) & 0xFFFFFFFF, ($l12 + 168) & 0xFFFFFFFF, 0);
__storeI64($l12 + 2040, 0);
__storeI64($l12 + 2048, 0);
__storeI64($l12 + 2056, 0);
$l4 = $l15;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = 4294967295;
$t72 = ($l4 === 4294967295);
if ($t72) { break 3; }
do {
$t73 = __loadI64($l0 + 152);
$t74 = !__ltu64($l4, $t73);
if ($t74) { break 1; }
$t75 = __loadI32($l0 + 144);
$l2 = ($t75 + (__mul32($l4, 28))) & 0xFFFFFFFF;
$t76 = __loadI328U((($l2 + 27) & 0xFFFFFFFF));
$t77 = ($t76 !== 1);
if ($t77) { break 3; }
$t78 = __loadI64($l12 + 2048);
$t79 = __ltu64(127, $t78);
if ($t79) { break 3; }
$t80 = F74::run(($l12 + 2040) & 0xFFFFFFFF, 4, 1898507093);
__storeI32($t80, $l4);
$t81 = __loadI32($l2);
$l4 = $t81;
continue 2;
} while (false);
break;
}
F48::run(949253546, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = $l4;
} while (false);
$t82 = __loadI32($l7 + 368);
F1526::run(($l12 + 1544) & 0xFFFFFFFF, ($l12 + 832) & 0xFFFFFFFF, $t82);
do {
do {
do {
do {
$t83 = __loadI64($l8 + 1424);
$l14 = $l2;
$t84 = !__ltu64($l14, $t83);
if ($t84) { break 1; }
$t85 = __loadI64($l0 + 152);
$t86 = !__ltu64($l14, $t85);
if ($t86) { break 2; }
$t87 = __loadI32($l0 + 144);
$t88 = __loadI328U((((($t87 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t89 = ($t88 !== 1);
if ($t89) { break 1; }
$t90 = __loadI64($l8 + 264);
$t91 = __loadI32($l8 + 1416);
$t92 = __loadI32((($t91 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t92;
$t93 = !__ltu64($l4, $t90);
if ($t93) { break 3; }
$t94 = __loadI32($l8 + 256);
$l4 = ($t94 + (__mul32($l4, 3128))) & 0xFFFFFFFF;
$t95 = __loadI32($l4 + 3028);
__storeI32($l12 + 2018, $t95);
$t96 = __loadI328U($l4 + 3041);
__storeI328($l12 + 2029, (int)(($t96 === 0)));
} while (false);
__storeI328($l12 + 2034, 1);
do {
$t97 = __loadI64($l12 + 2048);
$l14 = $t97;
$t98 = __ltu64(1, $l14);
if ($t98) { break 1; }
$t99 = __loadI32($l12 + 2040);
$l1 = $t99;
break 4;
} while (false);
$t100 = __loadI32($l12 + 2040);
$l1 = $t100;
$l20 = __shru64($l14, 1);
$t101 = __ltu64((__add64($l14, -1)), $l20);
if ($t101) { break 3; }
$l4 = ((((((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l2 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t102 = ($l20 === 0);
if ($t102) { break 4; }
$t103 = __loadI32($l2);
$l13 = $t103;
$t104 = __loadI32($l4);
__storeI32($l2, $t104);
__storeI32($l4, $l13);
$l20 = __add64($l20, -1);
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l2 = ($l2 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(949253546, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(949253546, 60);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l25 = 1.0;
$l4 = $l1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t105 = ($l14 === 0);
if ($t105) { break 2; }
$t106 = __loadI32($l4);
F1942::run(($l12 + 1544) & 0xFFFFFFFF, $l0, $t106, $l5, $l6, $l8, 0);
$t107 = __loadF64($l12 + 1960);
$l25 = $t107;
F2170::run(($l12 + 1048) & 0xFFFFFFFF, ($l12 + 1544) & 0xFFFFFFFF);
F1529::run(($l12 + 1544) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l12 + 1544) & 0xFFFFFFFF, ($l12 + 1048) & 0xFFFFFFFF, 496);
__copy($__bloodpdfEngineM, ($l12 + 1544) & 0xFFFFFFFF, ($l12 + 832) & 0xFFFFFFFF, 48);
$l14 = __add64($l14, -1);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t108 = __loadI64($l12 + 2056);
$t109 = ($t108 === 0);
if ($t109) { break 1; }
F85::run($l1);
} while (false);
__storeF64($l12 + 2008, $l25);
__copy($__bloodpdfEngineM, ($l12 + 312) & 0xFFFFFFFF, ($l12 + 1544) & 0xFFFFFFFF, 496);
$l13 = 1;
F2165::run($l0, $l15, ($l12 + 312) & 0xFFFFFFFF, $l27, $l29, $l7, $l8, ($l9 + 1) & 0xFFFFFFFF, $l10, ($l12 + 808) & 0xFFFFFFFF);
F1529::run(($l12 + 312) & 0xFFFFFFFF);
F1369::run(($l12 + 808) & 0xFFFFFFFF);
F1705::run($l11, $l22, ($l12 + 808) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l12 + 2064) & 0xFFFFFFFF;
return $l13;
}
}
