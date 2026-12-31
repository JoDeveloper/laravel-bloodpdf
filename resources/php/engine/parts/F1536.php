<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1536 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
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
$l3 = ($__bloodpdfEngineG0 - 848) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
__fill($__bloodpdfEngineM, ($l3 + 632) & 0xFFFFFFFF, 0, 48);
__fill($__bloodpdfEngineM, ($l3 + 512) & 0xFFFFFFFF, 0, 48);
__fill($__bloodpdfEngineM, ($l3 + 464) & 0xFFFFFFFF, 0, 48);
F59::run(($l3 + 256) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l3 + 272);
__storeI64($l3 + 840, $t0);
$t1 = __loadI64($l3 + 264);
__storeI64($l3 + 832, $t1);
$t2 = __loadI64($l3 + 256);
__storeI64($l3 + 824, $t2);
F60::run(($l3 + 232) & 0xFFFFFFFF, ($l3 + 824) & 0xFFFFFFFF);
$t3 = __loadI64($l3 + 248);
$l5 = $t3;
__storeI64($l3 + 816, $l5);
$t4 = __loadI64($l3 + 240);
$l6 = $t4;
__storeI64($l3 + 808, $l6);
$t5 = __loadI32($l3 + 236);
__storeI32($l3 + 804, $t5);
$t6 = __loadI32($l3 + 232);
$l1 = $t6;
__storeI32($l3 + 800, $l1);
do {
$l7 = (int)(($l5 < -6917529027641081856));
$t7 = ((($l7) ? ((__shru64($l5, 56)) & 31) : $l6) !== 4);
if ($t7) { break 1; }
$t8 = __loadI32((($l7) ? (($l3 + 800) & 0xFFFFFFFF) : $l1));
$l4 = (int)(($t8 === 1701736302));
} while (false);
do {
$t9 = ($l5 < 1);
if ($t9) { break 1; }
F61::run(($l3 + 800) & 0xFFFFFFFF);
} while (false);
do {
do {
$t10 = ($l4 === 0);
if ($t10) { break 1; }
do {
$t11 = __loadI64($l3 + 840);
$t12 = ($t11 < 1);
if ($t12) { break 1; }
F61::run(($l3 + 824) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 1968) & 0xFFFFFFFF;
do {
$t13 = __loadI64($l0 + 1984);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = __loadI6432U($l4);
F70::run($t15);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$l4 = ($l0 + 1944) & 0xFFFFFFFF;
do {
$t16 = __loadI64($l0 + 1960);
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$t18 = __loadI6432U($l4);
F70::run($t18);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$t19 = __loadI32($l0 + 2064);
$t20 = __loadI64($l0 + 2072);
$t21 = __loadI64($l0 + 2080);
F1537::run($t19, $t20, $t21);
__storeI64($l0 + 2080, 0);
__storeI64($l0 + 2072, 0);
__storeI64($l0 + 2064, 0);
$l4 = 1;
break 2;
} while (false);
__storeI64($l3 + 456, 0);
__storeI64($l3 + 448, 1);
__storeI32($l3 + 444, 0);
__storeI32($l3 + 440, 303938);
do {
do {
do {
do {
$t22 = F210::run(($l3 + 824) & 0xFFFFFFFF, ($l3 + 440) & 0xFFFFFFFF);
$t23 = $t22 & 1;
if ($t23) { break 1; }
__storeI64($l3 + 432, 0);
__storeI64($l3 + 424, 1);
__storeI32($l3 + 420, 0);
__storeI32($l3 + 416, 302830);
$t24 = F210::run(($l3 + 824) & 0xFFFFFFFF, ($l3 + 416) & 0xFFFFFFFF);
$t25 = (($t24 & 1) === 0);
if ($t25) { break 2; }
} while (false);
F687::run(($l3 + 392) & 0xFFFFFFFF, ($l3 + 824) & 0xFFFFFFFF, 47);
do {
$t26 = __loadI64($l3 + 840);
$t27 = ($t26 < 1);
if ($t27) { break 1; }
F61::run(($l3 + 824) & 0xFFFFFFFF);
} while (false);
do {
$t28 = __loadI64($l3 + 400);
$l8 = $t28;
$t29 = ($l8 === 0);
if ($t29) { break 1; }
$t30 = __loadI64($l3 + 408);
$l9 = $t30;
$t31 = __loadI32($l3 + 392);
$l10 = $t31;
F59::run(($l3 + 112) & 0xFFFFFFFF, $l10);
$t32 = __loadI64($l3 + 128);
$l11 = $t32;
__storeI64($l3 + 792, $l11);
$t33 = __loadI64($l3 + 120);
$l5 = $t33;
__storeI64($l3 + 784, $l5);
$t34 = __loadI32($l3 + 116);
__storeI32($l3 + 780, $t34);
$t35 = __loadI32($l3 + 112);
$l4 = $t35;
__storeI32($l3 + 776, $l4);
$l12 = (($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $l5;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l6 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = (($l11 < -6917529027641081856)) ? (($l3 + 776) & 0xFFFFFFFF) : $l4;
$l21 = ($l20 + 1) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = !__ltu64($l6, $l12);
if ($t36) { break 3; }
$l4 = ($l6 & 0xFFFFFFFF);
$l1 = ($l21 + $l4) & 0xFFFFFFFF;
$l7 = ($l20 + $l4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = $l7;
$l22 = $l1;
$l5 = $l6;
$t37 = ($l12 === $l5);
if ($t37) { break 3; }
$l6 = __add64($l5, 1);
do {
$t38 = __loadI328U($l4);
$l23 = $t38;
$t39 = ($l23 > 32);
if ($t39) { break 1; }
$l1 = ($l22 + 1) & 0xFFFFFFFF;
$l7 = ($l4 + 1) & 0xFFFFFFFF;
$t40 = (((__shru64(4294981120, $l23)) & 0xFFFFFFFF)) & 1;
if ($t40) { continue 2; }
} while (false);
break;
}
do {
do {
$t41 = ($l23 === 91);
if ($t41) { break 1; }
$t42 = ($l23 === 34);
if ($t42) { break 2; }
$t43 = ($l23 === 39);
if ($t43) { break 2; }
$l6 = __add64($l5, 1);
continue 3;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t44 = __ltu64($l5, $l12);
if ($t44) { break 1; }
$l6 = $l12;
break 3;
} while (false);
do {
$t45 = __loadI328U($l4);
$t46 = ($t45 === 93);
if ($t46) { break 1; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 2;
} while (false);
break;
}
$l6 = $l5;
} while (false);
$l6 = __add64($l6, (((int)(__ltu64($l5, $l12)))));
continue 2;
} while (false);
break;
}
$l11 = (__ltu64($l6, $l12)) ? $l12 : $l6;
$l5 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t47 = !__ltu64($l5, $l12);
if ($t47) { break 1; }
$t48 = __loadI328U($l22);
$t49 = ($t48 !== $l23);
if ($t49) { break 2; }
$l11 = $l5;
} while (false);
F78::run(($l3 + 88) & 0xFFFFFFFF, ($l3 + 776) & 0xFFFFFFFF, $l6, $l11);
$t50 = __loadI64($l3 + 104);
__storeI64($l3 + 768, $t50);
$t51 = __loadI64($l3 + 96);
__storeI64($l3 + 760, $t51);
$t52 = __loadI64($l3 + 88);
__storeI64($l3 + 752, $t52);
$l4 = (int)(__ltu64($l5, $l12));
$l5 = $l4;
F64::run(($l3 + 728) & 0xFFFFFFFF, ($l3 + 752) & 0xFFFFFFFF);
do {
$t53 = __loadI64($l3 + 768);
$t54 = ($t53 < 1);
if ($t54) { break 1; }
F61::run(($l3 + 752) & 0xFFFFFFFF);
} while (false);
$l5 = __add64($l11, $l5);
do {
do {
$t55 = __loadI64($l3 + 736);
$t56 = ($t55 === 0);
if ($t56) { break 1; }
do {
$t57 = __ltu64($l16, $l15);
if ($t57) { break 1; }
F68::run(($l3 + 72) & 0xFFFFFFFF, $l13, $l16, $l15, 24, 219832361);
$t58 = __loadI32($l3 + 72);
$l13 = $t58;
$t59 = __loadI64($l3 + 80);
$l15 = $t59;
} while (false);
$t60 = __loadI64($l3 + 728);
$l6 = $t60;
$t61 = __loadI64($l3 + 736);
$l24 = $t61;
$l1 = ($l13 + (__mul32((($l16 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t62 = __loadI64($l3 + 744);
__storeI64($l1 + 16, $t62);
__storeI64($l1 + 8, $l24);
__storeI64($l1, $l6);
$l16 = __add64($l16, 1);
$l14 = $l13;
break 2;
} while (false);
$t63 = __loadI32($l3 + 728);
$t64 = __loadI64($l3 + 744);
F69::run($t63, 0, $t64);
} while (false);
$t65 = __loadI32($l3 + 776);
$t66 = __loadI64($l3 + 792);
$l4 = (((((($t66 < -6917529027641081856)) ? (($l3 + 776) & 0xFFFFFFFF) : $t65) + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF;
$l6 = (__ltu64($l5, $l12)) ? $l12 : $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t67 = ($l6 === $l5);
if ($t67) { break 10; }
do {
$t68 = __loadI328U($l4);
$l1 = $t68;
$t69 = ($l1 > 32);
if ($t69) { break 1; }
$t70 = (((((__shru64(4294981120, $l1)) & 0xFFFFFFFF)) & 1) === 0);
if ($t70) { break 1; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 2;
} while (false);
break;
}
$t71 = ($l1 === 34);
if ($t71) { break 8; }
$t72 = ($l1 === 39);
if ($t72) { break 8; }
$t73 = ($l1 === 91);
if ($t73) { break 8; }
$l11 = (__ltu64($l5, $l12)) ? $l12 : $l5;
$l1 = 0;
$l6 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t74 = __ltu64($l6, $l12);
if ($t74) { break 1; }
$l6 = $l11;
break 9;
} while (false);
do {
do {
do {
do {
$t75 = __loadI328U($l4);
$l7 = $t75;
$t76 = ($l7 !== 40);
if ($t76) { break 1; }
$l7 = ($l1 + 1) & 0xFFFFFFFF;
$t77 = (__s32($l7) < __s32($l1));
if ($t77) { break 2; }
$l1 = $l7;
break 4;
} while (false);
do {
$t78 = ($l7 !== 41);
if ($t78) { break 1; }
$t79 = (__s32($l1) > __s32(0));
if ($t79) { break 3; }
} while (false);
$t80 = $l1;
if ($t80) { break 3; }
do {
$t81 = ($l7 > 32);
if ($t81) { break 1; }
$t82 = (((__shru64(4294981120, $l7)) & 0xFFFFFFFF)) & 1;
if ($t82) { break 12; }
} while (false);
$t83 = ($l7 === 34);
if ($t83) { break 11; }
$t84 = ($l7 === 39);
if ($t84) { break 11; }
$l1 = 0;
$t85 = ($l7 === 91);
if ($t85) { break 11; }
break 3;
} while (false);
F38::run(109916180, 257);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 1;
}
} while (false);
$l22 = ($l22 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
$t86 = ($l11 >= 1);
if ($t86) { break 2; }
break 3;
} while (false);
$t87 = ($l11 < 1);
if ($t87) { break 2; }
} while (false);
F61::run(($l3 + 776) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t88 = ($l16 === 0);
if ($t88) { break 1; }
$t89 = F1538::run($l14, $l16);
$t90 = (($t89 & 1) === 0);
if ($t90) { break 1; }
$t91 = __loadI32($l0 + 2064);
$t92 = __loadI64($l0 + 2072);
$t93 = __loadI64($l0 + 2080);
F1537::run($t91, $t92, $t93);
__storeI64($l0 + 2080, $l15);
__storeI64($l0 + 2072, $l16);
__storeI32($l0 + 2068, 0);
__storeI32($l0 + 2064, $l13);
do {
$t94 = __loadI64($l0 + 1984);
$t95 = ($t94 === 0);
if ($t95) { break 1; }
$t96 = __loadI6432U($l0 + 1968);
F70::run($t96);
} while (false);
__storeI64($l0 + 1984, $l18);
__storeI64($l0 + 1976, $l17);
__storeI32($l0 + 1972, 0);
__storeI32($l0 + 1968, $l19);
__storeI3216($l0 + 2891, 0);
$t97 = ($l8 === 1);
if ($t97) { break 2; }
F1539::run(($l3 + 632) & 0xFFFFFFFF, ($l10 + 24) & 0xFFFFFFFF, $l2);
F69::run($l10, $l8, $l9);
$l4 = ($l0 + 1944) & 0xFFFFFFFF;
$l1 = ((($l3 + 632) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
do {
$t98 = __loadI64($l0 + 1960);
$t99 = ($t98 === 0);
if ($t99) { break 1; }
$t100 = __loadI6432U($l4);
F70::run($t100);
} while (false);
$t101 = __loadI64($l3 + 648);
__storeI64($l4 + 16, $t101);
$t102 = __loadI64($l3 + 640);
__storeI64($l4 + 8, $t102);
$t103 = __loadI64($l3 + 632);
__storeI64($l4, $t103);
$t104 = __loadI32($l0 + 1992);
$t105 = __loadI64($l0 + 2000);
$t106 = __loadI64($l0 + 2008);
F1537::run($t104, $t105, $t106);
$t107 = __loadI64($l1 + 16);
__storeI64($l0 + 2008, $t107);
$t108 = __loadI64($l1 + 8);
__storeI64($l0 + 2000, $t108);
$t109 = __loadI64($l1);
__storeI64($l0 + 1992, $t109);
break 3;
} while (false);
do {
$t110 = ($l18 === 0);
if ($t110) { break 1; }
F70::run($l19);
} while (false);
F1537::run($l13, $l16, $l15);
F69::run($l10, $l8, $l9);
break 11;
} while (false);
F69::run($l10, 1, $l9);
$l4 = ($l0 + 1944) & 0xFFFFFFFF;
do {
$t111 = __loadI64($l0 + 1960);
$t112 = ($t111 === 0);
if ($t112) { break 1; }
$t113 = __loadI6432U($l4);
F70::run($t113);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$t114 = __loadI32($l0 + 1992);
$t115 = __loadI64($l0 + 2000);
$t116 = __loadI64($l0 + 2008);
F1537::run($t114, $t115, $t116);
__storeI64($l0 + 2008, 0);
__storeI64($l0 + 2000, 0);
__storeI64($l0 + 1992, 0);
} while (false);
$t117 = __loadI32($l0 + 2016);
$t118 = __loadI64($l0 + 2024);
$t119 = __loadI64($l0 + 2032);
F1537::run($t117, $t118, $t119);
__storeI64($l0 + 2032, 0);
__storeI64($l0 + 2024, 0);
__storeI64($l0 + 2016, 0);
$l4 = 1;
break 11;
} while (false);
F78::run(($l3 + 48) & 0xFFFFFFFF, ($l3 + 776) & 0xFFFFFFFF, $l5, $l6);
$t120 = __loadI64($l3 + 64);
__storeI64($l3 + 720, $t120);
$t121 = __loadI64($l3 + 56);
__storeI64($l3 + 712, $t121);
$t122 = __loadI64($l3 + 48);
__storeI64($l3 + 704, $t122);
F1540::run(($l3 + 680) & 0xFFFFFFFF, ($l3 + 704) & 0xFFFFFFFF, $l2);
do {
$t123 = __loadI64($l3 + 720);
$t124 = ($t123 < 1);
if ($t124) { break 1; }
F61::run(($l3 + 704) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
$t125 = __loadI64($l3 + 688);
$t126 = ($t125 === 0);
if ($t126) { break 1; }
$t127 = __loadI32($l3 + 680);
$l4 = $t127;
__copy($__bloodpdfEngineM, ($l3 + 328) & 0xFFFFFFFF, $l4, 64);
do {
$t128 = __loadI64($l3 + 696);
$t129 = ($t128 === 0);
if ($t129) { break 1; }
F70::run($l4);
} while (false);
do {
$t130 = __ltu64($l17, $l18);
if ($t130) { break 1; }
$t131 = ($l17 === -1);
if ($t131) { break 3; }
F180::run(($l3 + 32) & 0xFFFFFFFF, $l19, $l17, $l18, 64, 219832361);
$t132 = __loadI32($l3 + 32);
$l19 = $t132;
$t133 = __loadI64($l3 + 40);
$l18 = $t133;
} while (false);
__copy($__bloodpdfEngineM, ($l19 + (((($l17 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l3 + 328) & 0xFFFFFFFF, 64);
break 8;
} while (false);
do {
$t134 = __loadI64($l3 + 696);
$t135 = ($t134 === 0);
if ($t135) { break 1; }
$t136 = __loadI6432U($l3 + 680);
F70::run($t136);
} while (false);
$t137 = !__ltu64($l17, $l18);
if ($t137) { break 2; }
break 3;
} while (false);
F44::run(109916180, 316);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t138 = ($l17 === -1);
if ($t138) { break 2; }
F180::run(($l3 + 16) & 0xFFFFFFFF, $l19, $l17, $l18, 64, 219832361);
$t139 = __loadI32($l3 + 16);
$l19 = $t139;
$t140 = __loadI64($l3 + 24);
$l18 = $t140;
} while (false);
$l4 = ($l19 + (((($l17 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
__storeI328($l4 + 56, 0);
__storeI64($l4 + 48, 72339069014638592);
__storeI64($l4 + 24, 0);
__storeI64($l4 + 32, 0);
__storeI64($l4 + 40, 0);
break 4;
} while (false);
F44::run(109916180, 321);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = $l5;
} while (false);
do {
$t141 = __ltu64($l17, $l18);
if ($t141) { break 1; }
$t142 = ($l17 === -1);
if ($t142) { break 3; }
F180::run($l3, $l19, $l17, $l18, 64, 219832361);
$t143 = __loadI32($l3);
$l19 = $t143;
$t144 = __loadI64($l3 + 8);
$l18 = $t144;
} while (false);
$l4 = ($l19 + (((($l17 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
__storeI328($l4 + 56, 0);
__storeI64($l4 + 48, 72339069014638592);
__storeI64($l4 + 24, 0);
__storeI64($l4 + 32, 0);
__storeI64($l4 + 40, 0);
} while (false);
$l17 = __add64($l17, 1);
$t145 = __loadI64($l3 + 792);
$l11 = $t145;
$t146 = __loadI32($l3 + 776);
$l4 = $t146;
continue 2;
} while (false);
break;
}
F44::run(109916180, 329);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(109916180, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F687::run(($l3 + 608) & 0xFFFFFFFF, ($l3 + 824) & 0xFFFFFFFF, 47);
do {
$t147 = __loadI64($l3 + 840);
$t148 = ($t147 < 1);
if ($t148) { break 1; }
F61::run(($l3 + 824) & 0xFFFFFFFF);
} while (false);
$t149 = __loadI32($l3 + 608);
$l4 = $t149;
$t150 = __loadI64($l3 + 616);
$l5 = $t150;
$t151 = ($l5 === 2);
if ($t151) { break 2; }
$t152 = __loadI64($l3 + 624);
F69::run($l4, $l5, $t152);
} while (false);
$l4 = 0;
break 2;
} while (false);
F59::run(($l3 + 208) & 0xFFFFFFFF, $l4);
$t153 = __loadI64($l3 + 224);
$l6 = $t153;
__storeI64($l3 + 600, $l6);
$t154 = __loadI64($l3 + 216);
__storeI64($l3 + 592, $t154);
$t155 = __loadI64($l3 + 208);
__storeI64($l3 + 584, $t155);
F59::run(($l3 + 184) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t156 = __loadI64($l3 + 200);
$l12 = $t156;
__storeI64($l3 + 576, $l12);
$t157 = __loadI64($l3 + 192);
__storeI64($l3 + 568, $t157);
$t158 = __loadI64($l3 + 184);
__storeI64($l3 + 560, $t158);
$t159 = __loadI64($l3 + 624);
F69::run($l4, 2, $t159);
F60::run(($l3 + 160) & 0xFFFFFFFF, ($l3 + 584) & 0xFFFFFFFF);
$t160 = __loadI64($l3 + 176);
$l5 = $t160;
__storeI64($l3 + 320, $l5);
$t161 = __loadI64($l3 + 168);
$l11 = $t161;
__storeI64($l3 + 312, $l11);
$t162 = __loadI32($l3 + 164);
__storeI32($l3 + 308, $t162);
$t163 = __loadI32($l3 + 160);
$l1 = $t163;
__storeI32($l3 + 304, $l1);
$l4 = 0;
do {
$l7 = (int)(($l5 < -6917529027641081856));
$t164 = ((($l7) ? ((__shru64($l5, 56)) & 31) : $l11) !== 4);
if ($t164) { break 1; }
$t165 = __loadI32((($l7) ? (($l3 + 304) & 0xFFFFFFFF) : $l1));
$l4 = (int)(($t165 === 1701736302));
} while (false);
do {
$t166 = ($l5 < 1);
if ($t166) { break 1; }
F61::run(($l3 + 304) & 0xFFFFFFFF);
} while (false);
do {
do {
$t167 = ($l4 === 0);
if ($t167) { break 1; }
do {
$t168 = ($l6 < 1);
if ($t168) { break 1; }
F61::run(($l3 + 584) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l3 + 512) & 0xFFFFFFFF, 0, 48);
break 2;
} while (false);
F1539::run(($l3 + 512) & 0xFFFFFFFF, ($l3 + 584) & 0xFFFFFFFF, $l2);
$t169 = ($l6 <= 0);
if ($t169) { break 1; }
F61::run(($l3 + 584) & 0xFFFFFFFF);
} while (false);
F60::run(($l3 + 136) & 0xFFFFFFFF, ($l3 + 560) & 0xFFFFFFFF);
$t170 = __loadI64($l3 + 152);
$l5 = $t170;
__storeI64($l3 + 296, $l5);
$t171 = __loadI64($l3 + 144);
$l6 = $t171;
__storeI64($l3 + 288, $l6);
$t172 = __loadI32($l3 + 140);
__storeI32($l3 + 284, $t172);
$t173 = __loadI32($l3 + 136);
$l1 = $t173;
__storeI32($l3 + 280, $l1);
$l4 = 0;
do {
$l7 = (int)(($l5 < -6917529027641081856));
$t174 = ((($l7) ? ((__shru64($l5, 56)) & 31) : $l6) !== 4);
if ($t174) { break 1; }
$t175 = __loadI32((($l7) ? (($l3 + 280) & 0xFFFFFFFF) : $l1));
$l4 = (int)(($t175 === 1701736302));
} while (false);
do {
$t176 = ($l5 < 1);
if ($t176) { break 1; }
F61::run(($l3 + 280) & 0xFFFFFFFF);
} while (false);
do {
do {
$t177 = ($l4 === 0);
if ($t177) { break 1; }
do {
$t178 = ($l12 < 1);
if ($t178) { break 1; }
F61::run(($l3 + 560) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l3 + 464) & 0xFFFFFFFF, 0, 48);
break 2;
} while (false);
F1539::run(($l3 + 464) & 0xFFFFFFFF, ($l3 + 560) & 0xFFFFFFFF, $l2);
$t179 = ($l12 <= 0);
if ($t179) { break 1; }
F61::run(($l3 + 560) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 1968) & 0xFFFFFFFF;
do {
$t180 = __loadI64($l0 + 1984);
$t181 = ($t180 === 0);
if ($t181) { break 1; }
$t182 = __loadI6432U($l4);
F70::run($t182);
} while (false);
$l1 = ((($l3 + 464) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l7 = ((($l3 + 512) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$t183 = __loadI64($l3 + 528);
__storeI64($l4 + 16, $t183);
$t184 = __loadI64($l3 + 520);
__storeI64($l4 + 8, $t184);
$t185 = __loadI64($l3 + 512);
__storeI64($l4, $t185);
$l4 = ($l0 + 1944) & 0xFFFFFFFF;
do {
$t186 = __loadI64($l0 + 1960);
$t187 = ($t186 === 0);
if ($t187) { break 1; }
$t188 = __loadI6432U($l4);
F70::run($t188);
} while (false);
$t189 = __loadI64($l3 + 480);
__storeI64($l4 + 16, $t189);
$t190 = __loadI64($l3 + 472);
__storeI64($l4 + 8, $t190);
$t191 = __loadI64($l3 + 464);
__storeI64($l4, $t191);
$t192 = __loadI32($l0 + 2016);
$t193 = __loadI64($l0 + 2024);
$t194 = __loadI64($l0 + 2032);
F1537::run($t192, $t193, $t194);
$t195 = __loadI64($l7 + 16);
__storeI64($l0 + 2032, $t195);
$t196 = __loadI64($l7 + 8);
__storeI64($l0 + 2024, $t196);
$t197 = __loadI64($l7);
__storeI64($l0 + 2016, $t197);
$t198 = __loadI32($l0 + 1992);
$t199 = __loadI64($l0 + 2000);
$t200 = __loadI64($l0 + 2008);
F1537::run($t198, $t199, $t200);
__storeI3216($l0 + 2891, 0);
$t201 = __loadI64($l1 + 16);
__storeI64($l0 + 2008, $t201);
$t202 = __loadI64($l1 + 8);
__storeI64($l0 + 2000, $t202);
$t203 = __loadI64($l1);
__storeI64($l0 + 1992, $t203);
$t204 = __loadI32($l0 + 2064);
$t205 = __loadI64($l0 + 2072);
$t206 = __loadI64($l0 + 2080);
F1537::run($t204, $t205, $t206);
__storeI64($l0 + 2080, 0);
__storeI64($l0 + 2072, 0);
__storeI64($l0 + 2064, 0);
$l4 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 848) & 0xFFFFFFFF;
return $l4;
}
}
