<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1541 {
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
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l4 = ($__bloodpdfEngineG0 - 1264) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
__fill($__bloodpdfEngineM, ($l4 + 752) & 0xFFFFFFFF, 0, 48);
F68::run(($l4 + 504) & 0xFFFFFFFF, 0, 0, 0, 24, 1994294689);
$t0 = __loadI64($l4 + 512);
$l6 = $t0;
$t1 = __loadI32($l4 + 504);
$l7 = $t1;
__storeI64($l7 + 16, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7, 0);
F59::run(($l4 + 480) & 0xFFFFFFFF, $l1);
$t2 = __loadI64($l4 + 496);
$l8 = $t2;
__storeI64($l4 + 984, $l8);
$t3 = __loadI64($l4 + 488);
__storeI64($l4 + 976, $t3);
$t4 = __loadI64($l4 + 480);
__storeI64($l4 + 968, $t4);
F60::run(($l4 + 456) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF);
$t5 = __loadI64($l4 + 472);
$l9 = $t5;
__storeI64($l4 + 960, $l9);
$t6 = __loadI64($l4 + 464);
$l10 = $t6;
__storeI64($l4 + 952, $l10);
$t7 = __loadI32($l4 + 460);
__storeI32($l4 + 948, $t7);
$t8 = __loadI32($l4 + 456);
$l1 = $t8;
__storeI32($l4 + 944, $l1);
do {
$l11 = (int)(($l9 < -6917529027641081856));
$t9 = ((($l11) ? ((__shru64($l9, 56)) & 31) : $l10) !== 4);
if ($t9) { break 1; }
$t10 = __loadI32((($l11) ? (($l4 + 944) & 0xFFFFFFFF) : $l1));
$l5 = (int)(($t10 === 1701736302));
} while (false);
do {
$t11 = ($l9 < 1);
if ($t11) { break 1; }
F61::run(($l4 + 944) & 0xFFFFFFFF);
$t12 = __loadI64($l4 + 984);
$l8 = $t12;
} while (false);
do {
do {
do {
$t13 = $l5;
if ($t13) { break 1; }
$l10 = 0;
$t14 = __loadI64($l4 + 976);
$l5 = (int)(($l8 < -6917529027641081856));
$l12 = ($l5) ? ((__shru64($l8, 56)) & 31) : $t14;
$t15 = ($l12 !== 0);
if ($t15) { break 2; }
} while (false);
do {
$t16 = ($l8 < 1);
if ($t16) { break 1; }
F61::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
F1537::run($l7, 1, $l6);
__fill($__bloodpdfEngineM, $l0, 0, 48);
break 2;
} while (false);
$l13 = ($l0 + 24) & 0xFFFFFFFF;
$t17 = __loadI32($l4 + 968);
$l14 = ($l5) ? (($l4 + 968) & 0xFFFFFFFF) : $t17;
$l15 = ($l14 + 1) & 0xFFFFFFFF;
$l16 = 0;
$l17 = 0;
$l18 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t18 = !__ltu64($l10, $l12);
if ($t18) { break 1; }
$l9 = __add64($l10, 1);
$l5 = ($l10 & 0xFFFFFFFF);
$l1 = ($l15 + $l5) & 0xFFFFFFFF;
$l11 = ($l14 + $l5) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = $l11;
$l19 = $l9;
$l20 = $l1;
$l8 = $l10;
$t19 = ($l12 === $l8);
if ($t19) { break 2; }
$l10 = __add64($l8, 1);
do {
$t20 = __loadI328U($l5);
$l21 = $t20;
$t21 = ($l21 > 32);
if ($t21) { break 1; }
$l1 = ($l20 + 1) & 0xFFFFFFFF;
$l9 = __add64($l19, 1);
$l11 = ($l5 + 1) & 0xFFFFFFFF;
$t22 = (((__shru64(4294981120, $l21)) & 0xFFFFFFFF)) & 1;
if ($t22) { continue 2; }
} while (false);
break;
}
$t23 = ($l21 === 91);
if ($t23) { break 5; }
$l10 = (__ltu64($l8, $l12)) ? $l12 : $l8;
$l1 = 0;
$l9 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = !__ltu64($l9, $l12);
if ($t24) { break 5; }
do {
do {
$t25 = __loadI328U($l5);
$l11 = $t25;
$t26 = ($l11 !== 40);
if ($t26) { break 1; }
$l11 = ($l1 + 1) & 0xFFFFFFFF;
$t27 = (__s32($l11) < __s32($l1));
if ($t27) { break 5; }
$l1 = $l11;
break 2;
} while (false);
do {
do {
$t28 = ($l11 !== 41);
if ($t28) { break 1; }
$t29 = (__s32($l1) > __s32(0));
if ($t29) { break 2; }
} while (false);
$t30 = $l1;
if ($t30) { break 2; }
$t31 = ($l11 === 91);
if ($t31) { break 6; }
$l1 = 0;
$t32 = ((int)(($l11 < 33))) & (((__shru64(4294981120, $l11)) & 0xFFFFFFFF));
if ($t32) { break 6; }
break 2;
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
do {
$t33 = __loadI64($l4 + 984);
$t34 = ($t33 < 1);
if ($t34) { break 1; }
F61::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
$l22 = ((($l4 + 752) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l23 = $l3 & 1;
$l19 = 1;
$l9 = 0;
$l12 = 0;
$l24 = 0;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t35 = ($l9 === $l16);
if ($t35) { break 1; }
$t36 = __ltu64(255, $l12);
if ($t36) { break 1; }
$l25 = __add64($l9, 1);
__storeI64($l4 + 744, 0);
__storeI64($l4 + 736, 1);
__storeI32($l4 + 732, 0);
__storeI32($l4 + 728, 273345);
do {
$l5 = ($l18 + (__mul32((($l9 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t37 = F165::run($l5, ($l4 + 728) & 0xFFFFFFFF);
$t38 = (($t37 & 1) === 0);
if ($t38) { break 1; }
__storeI64($l4 + 720, 0);
__storeI64($l4 + 712, 1);
__storeI32($l4 + 708, 0);
__storeI32($l4 + 704, 272768);
$t39 = F76::run($l5, ($l4 + 704) & 0xFFFFFFFF);
$t40 = (($t39 & 1) === 0);
if ($t40) { break 1; }
$t41 = __loadI64($l5 + 16);
$l9 = $t41;
$t42 = __loadI64($l5 + 8);
$l9 = (($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t42;
$l10 = __add64($l9, -1);
$t43 = __ltu64($l9, $l10);
if ($t43) { break 3; }
F78::run(($l4 + 24) & 0xFFFFFFFF, $l5, 1, $l10);
$t44 = __loadI64($l4 + 40);
__storeI64($l4 + 936, $t44);
$t45 = __loadI64($l4 + 32);
__storeI64($l4 + 928, $t45);
$t46 = __loadI64($l4 + 24);
__storeI64($l4 + 920, $t46);
F64::run(($l4 + 896) & 0xFFFFFFFF, ($l4 + 920) & 0xFFFFFFFF);
do {
$t47 = __loadI64($l4 + 936);
$t48 = ($t47 < 1);
if ($t48) { break 1; }
F61::run(($l4 + 920) & 0xFFFFFFFF);
} while (false);
$l20 = ($l7 + (__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t49 = __loadI64($l4 + 912);
$l26 = $t49;
$t50 = __loadI64($l4 + 904);
$l27 = $t50;
$l10 = $l27;
$t51 = __loadI32($l4 + 896);
$l21 = $t51;
$l5 = $l21;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t52 = ($l10 === 0);
if ($t52) { break 2; }
F59::run($l4, $l5);
$t53 = __loadI64($l4 + 16);
$l9 = $t53;
__storeI64($l4 + 888, $l9);
$t54 = __loadI64($l4 + 8);
$l8 = $t54;
__storeI64($l4 + 880, $l8);
$t55 = __loadI32($l4 + 4);
$l1 = $t55;
__storeI32($l4 + 876, $l1);
$t56 = __loadI32($l4);
$l11 = $t56;
__storeI32($l4 + 872, $l11);
do {
do {
$t57 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $l8) === 0);
if ($t57) { break 1; }
$t58 = !__ltu64($l12, $l19);
if ($t58) { break 8; }
F1542::run($l20, $l11, $l1, $l8, $l9);
break 2;
} while (false);
$t59 = ($l9 < 1);
if ($t59) { break 1; }
F61::run(($l4 + 872) & 0xFFFFFFFF);
} while (false);
$l10 = __add64($l10, -1);
$l5 = ($l5 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F69::run($l21, $l27, $l26);
break 8;
} while (false);
F60::run(($l4 + 368) & 0xFFFFFFFF, $l5);
__storeI64($l4 + 696, 0);
__storeI64($l4 + 688, 7);
__storeI32($l4 + 684, 0);
__storeI32($l4 + 680, 302500);
$t60 = __loadI64($l4 + 384);
$l9 = $t60;
__storeI64($l4 + 864, $l9);
$t61 = __loadI64($l4 + 376);
__storeI64($l4 + 856, $t61);
$t62 = __loadI64($l4 + 368);
__storeI64($l4 + 848, $t62);
$t63 = F165::run(($l4 + 848) & 0xFFFFFFFF, ($l4 + 680) & 0xFFFFFFFF);
$t64 = $t63 & 1;
if ($t64) { break 5; }
$t65 = ($l9 < 1);
if ($t65) { break 6; }
F61::run(($l4 + 848) & 0xFFFFFFFF);
break 6;
} while (false);
F69::run($l18, $l16, $l17);
$l9 = __add64($l19, 1);
$l5 = ($l7 + 8) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = __add64($l9, -1);
$t66 = ($l9 === 0);
if ($t66) { break 4; }
$t67 = __loadI64($l5);
$l10 = $t67;
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$t68 = ($l10 === 0);
if ($t68) { continue 1; }
break;
}
__storeI64($l0 + 40, $l6);
__storeI64($l0 + 32, $l19);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l7);
__storeI64($l0 + 16, $l24);
__storeI64($l0 + 8, $l12);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l3);
break 16;
} while (false);
F38::run(997147344, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(997147344, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1537::run($l7, $l19, $l6);
__storeI64($l13 + 16, 0);
__storeI64($l13 + 8, 0);
__storeI64($l13, 0);
__storeI64($l0 + 16, $l24);
__storeI64($l0 + 8, $l12);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l3);
break 13;
} while (false);
__storeI64($l4 + 672, 0);
__storeI32($l4 + 660, 0);
__storeI32($l4 + 656, 302356);
__storeI64($l4 + 664, 1);
$t69 = F76::run(($l4 + 848) & 0xFFFFFFFF, ($l4 + 656) & 0xFFFFFFFF);
$l1 = $t69;
do {
$t70 = ($l9 < 1);
if ($t70) { break 1; }
F61::run(($l4 + 848) & 0xFFFFFFFF);
} while (false);
$t71 = (($l1 & 1) === 0);
if ($t71) { break 1; }
do {
$t72 = ($l23 === 0);
if ($t72) { break 1; }
F69::run($l18, $l16, $l17);
F1537::run($l7, $l19, $l6);
do {
$t73 = ($l24 === 0);
if ($t73) { break 1; }
F70::run($l3);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 48);
break 13;
} while (false);
do {
do {
do {
$t74 = __loadI64($l5 + 16);
$l9 = $t74;
$t75 = __loadI64($l5 + 8);
$l9 = (($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t75;
$l10 = __add64($l9, -1);
$t76 = __ltu64($l9, $l10);
if ($t76) { break 1; }
F78::run(($l4 + 176) & 0xFFFFFFFF, $l5, 7, $l10);
$t77 = __loadI64($l4 + 192);
__storeI64($l4 + 840, $t77);
$t78 = __loadI64($l4 + 184);
__storeI64($l4 + 832, $t78);
$t79 = __loadI64($l4 + 176);
__storeI64($l4 + 824, $t79);
F687::run(($l4 + 1160) & 0xFFFFFFFF, ($l4 + 824) & 0xFFFFFFFF, 44);
do {
$t80 = __loadI64($l4 + 840);
$t81 = ($t80 < 1);
if ($t81) { break 1; }
F61::run(($l4 + 824) & 0xFFFFFFFF);
} while (false);
$t82 = __loadI64($l4 + 1176);
$l9 = $t82;
$t83 = __loadI32($l4 + 1160);
$l5 = $t83;
$t84 = __loadI64($l4 + 1168);
$l10 = $t84;
$t85 = __ltu64($l10, 2);
if ($t85) { break 2; }
F59::run(($l4 + 152) & 0xFFFFFFFF, $l5);
$t86 = __loadI64($l4 + 168);
$l8 = $t86;
__storeI64($l4 + 648, $l8);
$t87 = __loadI64($l4 + 160);
__storeI64($l4 + 640, $t87);
$t88 = __loadI64($l4 + 152);
__storeI64($l4 + 632, $t88);
F60::run(($l4 + 128) & 0xFFFFFFFF, ($l4 + 632) & 0xFFFFFFFF);
$t89 = __loadI64($l4 + 144);
$l26 = $t89;
$t90 = __loadI64($l4 + 136);
$l27 = $t90;
$t91 = __loadI32($l4 + 132);
$l1 = $t91;
$t92 = __loadI32($l4 + 128);
$l11 = $t92;
do {
$t93 = ($l8 < 1);
if ($t93) { break 1; }
F61::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 816, $l26);
__storeI64($l4 + 808, $l27);
__storeI32($l4 + 804, $l1);
__storeI32($l4 + 800, $l11);
F1541::run(($l4 + 752) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, $l2, 1);
F69::run($l5, $l10, $l9);
$t94 = __loadI32($l4 + 776);
$l14 = $t94;
__storeI64($l22, 0);
$t95 = __loadI64($l4 + 784);
$l27 = $t95;
__storeI64($l22 + 8, 0);
$t96 = __loadI64($l4 + 792);
$l28 = $t96;
__storeI64($l22 + 16, 0);
$t97 = __loadI32($l4 + 752);
$l15 = $t97;
__storeI64($l4 + 752, 0);
$t98 = __loadI64($l4 + 760);
$l9 = $t98;
__storeI64($l4 + 760, 0);
$t99 = __loadI64($l4 + 768);
$l29 = $t99;
__storeI64($l4 + 768, 0);
do {
$t100 = (((int)(($l9 === 0))) === 0);
if ($t100) { break 1; }
F1537::run($l14, $l27, $l28);
do {
$t101 = ($l29 === 0);
if ($t101) { break 1; }
F70::run($l15);
} while (false);
$l9 = $l25;
$t102 = __loadI64($l4 + 816);
$t103 = ($t102 < 1);
if ($t103) { continue 7; }
F61::run(($l4 + 800) & 0xFFFFFFFF);
break 6;
} while (false);
$t104 = __loadI64($l4 + 816);
$l10 = $t104;
$t105 = __loadI64($l4 + 808);
$l5 = (int)(($l10 < -6917529027641081856));
$l10 = __add64((($l5) ? ((__shru64($l10, 56)) & 31) : $t105), -8);
$t106 = __ltu64(1, $l10);
if ($t106) { break 3; }
$t107 = __loadI32($l4 + 800);
$l5 = ($l5) ? (($l4 + 800) & 0xFFFFFFFF) : $t107;
do {
do {
do {
$t108 = ($l10 & 0xFFFFFFFF);
if ($t108 === 0) { break 1; } elseif ($t108 === 1) { break 2; } else { break 1; }
} while (false);
$t109 = __loadI64($l5);
$t110 = ($t109 === 8388348126283724129);
if ($t110) { break 2; }
break 5;
} while (false);
$t111 = F20::run($l5, 268292, 9);
$t112 = $t111;
if ($t112) { break 4; }
} while (false);
F1537::run($l14, $l27, $l28);
$l30 = 0;
do {
$t113 = __loadI64($l4 + 816);
$l10 = $t113;
$t114 = __loadI64($l4 + 808);
$l5 = (int)(($l10 < -6917529027641081856));
$t115 = ((($l5) ? ((__shru64($l10, 56)) & 31) : $t114) !== 9);
if ($t115) { break 1; }
$t116 = __loadI32($l4 + 800);
$t117 = F20::run(($l5) ? (($l4 + 800) & 0xFFFFFFFF) : $t116, 268292, 9);
$l30 = (int)(($t117 === 0));
} while (false);
do {
$t118 = ($l10 < 1);
if ($t118) { break 1; }
F61::run(($l4 + 800) & 0xFFFFFFFF);
} while (false);
$l31 = $l30 ^ 1;
$l32 = ((($l12 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF;
$l11 = __mul32((($l19 & 0xFFFFFFFF)), 24);
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t119 = ($l9 === 0);
if ($t119) { break 1; }
$t120 = ($l12 !== 256);
if ($t120) { break 2; }
$l9 = $l25;
$t121 = ($l29 === 0);
if ($t121) { continue 9; }
F70::run($l15);
break 8;
} while (false);
$l9 = $l25;
$t122 = ($l29 === 0);
if ($t122) { continue 8; }
F70::run($l15);
break 7;
} while (false);
$l5 = ($l15 + $l1) & 0xFFFFFFFF;
$t123 = __loadF64($l5 + 40);
$l33 = $t123;
$t124 = __loadF64($l5 + 32);
$l34 = $t124;
$t125 = __loadF64($l5 + 24);
$l35 = $t125;
$t126 = __loadF64($l5 + 16);
$l36 = $t126;
$t127 = __loadF64($l5 + 8);
$l37 = $t127;
$t128 = __loadF64($l5);
$l38 = $t128;
$t129 = __loadI328U((($l5 + 55) & 0xFFFFFFFF));
$l20 = $t129;
$t130 = __loadI328U((($l5 + 54) & 0xFFFFFFFF));
$l21 = $t130;
$t131 = __loadI328U((($l5 + 48) & 0xFFFFFFFF));
$l14 = $t131;
$t132 = __loadI328U((($l5 + 49) & 0xFFFFFFFF));
$l39 = $t132;
$t133 = __loadI328U((($l5 + 52) & 0xFFFFFFFF));
$l40 = $t133;
$t134 = __loadI328U((($l5 + 53) & 0xFFFFFFFF));
$l41 = $t134;
$t135 = __loadI328U((($l5 + 56) & 0xFFFFFFFF));
$l42 = $t135;
do {
$t136 = __ltu64($l12, $l24);
if ($t136) { break 1; }
F180::run(($l4 + 112) & 0xFFFFFFFF, $l3, $l12, $l24, 64, 1994294689);
$t137 = __loadI32($l4 + 112);
$l3 = $t137;
$t138 = __loadI64($l4 + 120);
$l24 = $t138;
} while (false);
$l5 = ((($l3 + $l32) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
__storeF64($l5 + 16, $l36);
__storeF64($l5 + 8, $l37);
__storeF64($l5, $l38);
__storeF64($l5 + 24, $l35);
__storeI328((($l5 + 56) & 0xFFFFFFFF), $l42 & 1);
__storeI328((($l5 + 55) & 0xFFFFFFFF), $l20);
__storeI328((($l5 + 54) & 0xFFFFFFFF), $l21);
__storeI328((($l5 + 53) & 0xFFFFFFFF), $l41 & 1);
__storeI328((($l5 + 52) & 0xFFFFFFFF), $l40 & 1);
__storeI328((($l5 + 51) & 0xFFFFFFFF), $l31);
__storeI328((($l5 + 50) & 0xFFFFFFFF), $l30);
__storeI328((($l5 + 49) & 0xFFFFFFFF), $l39 & 1);
__storeI328((($l5 + 48) & 0xFFFFFFFF), $l14);
__storeF64($l5 + 32, $l34);
__storeF64($l5 + 40, $l33);
do {
$t139 = __ltu64($l19, $l6);
if ($t139) { break 1; }
F68::run(($l4 + 96) & 0xFFFFFFFF, $l7, $l19, $l6, 24, 1994294689);
$t140 = __loadI32($l4 + 96);
$l7 = $t140;
$t141 = __loadI64($l4 + 104);
$l6 = $t141;
} while (false);
$l5 = ($l7 + $l11) & 0xFFFFFFFF;
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5, 0);
$l12 = __add64($l12, 1);
$l9 = __add64($l9, -1);
$l1 = ($l1 + 64) & 0xFFFFFFFF;
$l11 = ($l11 + 24) & 0xFFFFFFFF;
$l19 = __add64($l19, 1);
continue 1;
}
} while (false);
F38::run(997147344, 102);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F69::run($l5, $l10, $l9);
break 3;
} while (false);
$t142 = F1085::run(($l4 + 800) & 0xFFFFFFFF);
$l10 = $t142;
$l5 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
do {
$t143 = __loadI64($l4 + 816);
$t144 = ($t143 < 1);
if ($t144) { break 1; }
F61::run(($l4 + 800) & 0xFFFFFFFF);
} while (false);
$l5 = ((__s32($l5) > __s32(1))) ? $l5 : 1;
$l43 = ((($l10 & 255) === 0)) ? 1 : ((((__s32($l5) < __s32(64))) ? $l5 : 64));
$l44 = 0;
$l45 = __sub64(0, $l9);
$l39 = ($l14 + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t145 = ($l44 === $l43);
if ($t145) { break 1; }
$t146 = !__ltu64(255, $l12);
if ($t146) { break 2; }
F1537::run($l14, $l27, $l28);
$l9 = $l25;
$t147 = ($l29 === 0);
if ($t147) { continue 6; }
F70::run($l15);
break 5;
} while (false);
F1537::run($l14, $l27, $l28);
$l9 = $l25;
$t148 = ($l29 === 0);
if ($t148) { continue 5; }
F70::run($l15);
break 4;
} while (false);
do {
do {
do {
$t149 = ($l27 === 0);
if ($t149) { break 1; }
$l11 = ($l7 + (__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t150 = __loadI64($l14 + 8);
$l10 = $t150;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t151 = ($l10 === 0);
if ($t151) { break 2; }
$t152 = !__ltu64($l12, $l19);
if ($t152) { break 3; }
$t153 = __loadI32($l14);
$l1 = ($t153 + $l5) & 0xFFFFFFFF;
$t154 = __loadI64($l1);
__storeI64($l4 + 608, $t154);
$t155 = __loadI64($l1 + 8);
__storeI64($l4 + 616, $t155);
$t156 = __loadI64($l1 + 16);
$l9 = $t156;
__storeI64($l4 + 624, $l9);
do {
do {
$t157 = ($l9 > 0);
if ($t157) { break 1; }
$t158 = ($l9 !== -5764607523034234880);
if ($t158) { break 2; }
} while (false);
F179::run(($l4 + 608) & 0xFFFFFFFF);
$t159 = __loadI64($l4 + 624);
$l9 = $t159;
} while (false);
$t160 = __loadI32($l4 + 608);
$t161 = __loadI32($l4 + 612);
$t162 = __loadI64($l4 + 616);
F1542::run($l11, $t160, $t161, $t162, $l9);
$l10 = __add64($l10, -1);
$l5 = ($l5 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l44 = __add64($l44, 1);
$l11 = ((($l12 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF;
$l1 = __mul32((($l19 & 0xFFFFFFFF)), 24);
$l9 = 1;
$l5 = $l39;
$l20 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l26 = __add64($l12, $l9);
$l10 = __add64($l26, -1);
$l8 = __add64((__add64($l19, $l9)), -1);
$t163 = ((__add64($l45, $l9)) === 1);
if ($t163) { break 3; }
$t164 = ($l26 === 257);
if ($t164) { break 3; }
__copy($__bloodpdfEngineM, ($l4 + 544) & 0xFFFFFFFF, $l20, 64);
do {
$t165 = __ltu64($l10, $l24);
if ($t165) { break 1; }
F180::run(($l4 + 80) & 0xFFFFFFFF, $l3, $l10, $l24, 64, 1994294689);
$t166 = __loadI32($l4 + 80);
$l3 = $t166;
$t167 = __loadI64($l4 + 88);
$l24 = $t167;
} while (false);
__copy($__bloodpdfEngineM, ($l3 + $l11) & 0xFFFFFFFF, ($l4 + 544) & 0xFFFFFFFF, 64);
do {
do {
$t168 = !__ltu64($l9, $l27);
if ($t168) { break 1; }
$t169 = __loadI64($l5 + 16);
__storeI64($l4 + 536, $t169);
$t170 = __loadI64($l5 + 8);
__storeI64($l4 + 528, $t170);
$t171 = __loadI64($l5);
__storeI64($l4 + 520, $t171);
F601::run(($l4 + 520) & 0xFFFFFFFF);
do {
$t172 = __ltu64($l8, $l6);
if ($t172) { break 1; }
F68::run(($l4 + 48) & 0xFFFFFFFF, $l7, $l8, $l6, 24, 1994294689);
$t173 = __loadI32($l4 + 48);
$l7 = $t173;
$t174 = __loadI64($l4 + 56);
$l6 = $t174;
} while (false);
$l21 = ($l7 + $l1) & 0xFFFFFFFF;
$t175 = __loadI64($l4 + 536);
__storeI64($l21 + 16, $t175);
$t176 = __loadI64($l4 + 528);
__storeI64($l21 + 8, $t176);
$t177 = __loadI64($l4 + 520);
__storeI64($l21, $t177);
break 2;
} while (false);
do {
$t178 = __ltu64($l8, $l6);
if ($t178) { break 1; }
F68::run(($l4 + 64) & 0xFFFFFFFF, $l7, $l8, $l6, 24, 1994294689);
$t179 = __loadI32($l4 + 64);
$l7 = $t179;
$t180 = __loadI64($l4 + 72);
$l6 = $t180;
} while (false);
$l21 = ($l7 + $l1) & 0xFFFFFFFF;
__storeI64($l21 + 16, 0);
__storeI64($l21 + 8, 0);
__storeI64($l21, 0);
} while (false);
$l11 = ($l11 + 64) & 0xFFFFFFFF;
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l20 = ($l20 + 64) & 0xFFFFFFFF;
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
F41::run(997147344, 236);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l19 = $l8;
$l12 = $l10;
continue 1;
}
} while (false);
F59::run(($l4 + 344) & 0xFFFFFFFF, $l5);
$t181 = __loadI64($l4 + 360);
__storeI64($l4 + 1256, $t181);
$t182 = __loadI64($l4 + 352);
__storeI64($l4 + 1248, $t182);
$t183 = __loadI64($l4 + 344);
__storeI64($l4 + 1240, $t183);
F60::run(($l4 + 320) & 0xFFFFFFFF, ($l4 + 1240) & 0xFFFFFFFF);
$t184 = __loadI64($l4 + 336);
$l9 = $t184;
__storeI64($l4 + 1232, $l9);
$t185 = __loadI64($l4 + 328);
$l10 = $t185;
__storeI64($l4 + 1224, $l10);
$t186 = __loadI32($l4 + 324);
__storeI32($l4 + 1220, $t186);
$t187 = __loadI32($l4 + 320);
$l5 = $t187;
__storeI32($l4 + 1216, $l5);
$l1 = (int)(($l9 < -6917529027641081856));
$l5 = ($l1) ? (($l4 + 1216) & 0xFFFFFFFF) : $l5;
do {
do {
do {
do {
do {
do {
$l26 = (__shru64($l9, 56)) & 31;
$l8 = ($l1) ? $l26 : $l10;
$t188 = ($l8 === 11);
if ($t188) { break 1; }
$t189 = ($l8 !== 4);
if ($t189) { break 2; }
$t190 = __loadI32($l5);
$t191 = ($t190 !== 1869903201);
if ($t191) { break 2; }
do {
$t192 = ($l9 < 1);
if ($t192) { break 1; }
F61::run(($l4 + 1216) & 0xFFFFFFFF);
} while (false);
$l9 = 0;
$l34 = 0.0;
$t193 = __loadI64($l4 + 1256);
$t194 = ($t193 < 1);
if ($t194) { break 5; }
F61::run(($l4 + 1240) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$t195 = F20::run($l5, 264108, 11);
$t196 = $t195;
if ($t196) { break 1; }
do {
$t197 = ($l9 < 1);
if ($t197) { break 1; }
F61::run(($l4 + 1216) & 0xFFFFFFFF);
} while (false);
$l20 = 6;
$l9 = 0;
$l34 = 0.0;
$t198 = __loadI64($l4 + 1256);
$t199 = ($t198 < 1);
if ($t199) { break 4; }
F61::run(($l4 + 1240) & 0xFFFFFFFF);
break 4;
} while (false);
$t200 = F20::run($l5, 264084, 11);
$t201 = $t200;
if ($t201) { break 1; }
do {
$t202 = ($l9 < 1);
if ($t202) { break 1; }
F61::run(($l4 + 1216) & 0xFFFFFFFF);
} while (false);
$l20 = 7;
$l9 = 0;
$l34 = 0.0;
$t203 = __loadI64($l4 + 1256);
$t204 = ($t203 < 1);
if ($t204) { break 2; }
F61::run(($l4 + 1240) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 1128, 0);
__storeI64($l4 + 1120, 12);
__storeI32($l4 + 1116, 0);
__storeI32($l4 + 1112, 302400);
do {
do {
do {
do {
do {
$t205 = F165::run(($l4 + 1216) & 0xFFFFFFFF, ($l4 + 1112) & 0xFFFFFFFF);
$t206 = (($t205 & 1) === 0);
if ($t206) { break 1; }
__storeI64($l4 + 1104, 0);
__storeI64($l4 + 1096, 1);
__storeI32($l4 + 1092, 0);
__storeI32($l4 + 1088, 302356);
$t207 = F76::run(($l4 + 1216) & 0xFFFFFFFF, ($l4 + 1088) & 0xFFFFFFFF);
$t208 = (($t207 & 1) === 0);
if ($t208) { break 1; }
do {
$t209 = ($l9 < 1);
if ($t209) { break 1; }
F61::run(($l4 + 1216) & 0xFFFFFFFF);
} while (false);
$t210 = __loadI64($l4 + 1256);
$l9 = $t210;
$t211 = __loadI64($l4 + 1248);
$l9 = (($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t211;
$l10 = __add64($l9, -1);
$t212 = __ltu64($l9, $l10);
if ($t212) { break 3; }
F78::run(($l4 + 232) & 0xFFFFFFFF, ($l4 + 1240) & 0xFFFFFFFF, 12, $l10);
$t213 = __loadI64($l4 + 248);
$l9 = $t213;
__storeI64($l4 + 1208, $l9);
$t214 = __loadI64($l4 + 240);
__storeI64($l4 + 1200, $t214);
$t215 = __loadI64($l4 + 232);
__storeI64($l4 + 1192, $t215);
do {
$t216 = __loadI64($l4 + 1256);
$t217 = ($t216 < 1);
if ($t217) { break 1; }
F61::run(($l4 + 1240) & 0xFFFFFFFF);
} while (false);
$t218 = __loadF64($l2);
$t219 = __loadF64($l2 + 8);
$t220 = __loadF64($l2 + 16);
$t221 = __loadF64($l2 + 24);
$t222 = __loadF64($l2 + 40);
$t223 = __loadF64($l2 + 48);
$t224 = __loadF64($l2 + 56);
$t225 = __loadF64($l2 + 64);
$t226 = __loadF64($l2 + 72);
F214::run(($l4 + 1160) & 0xFFFFFFFF, ($l4 + 1192) & 0xFFFFFFFF, $t218, $t219, $t220, $t221, $t222, $t223, $t224, $t225, $t226);
do {
$t227 = ($l9 < 1);
if ($t227) { break 1; }
F61::run(($l4 + 1192) & 0xFFFFFFFF);
} while (false);
$t228 = __loadI328U($l4 + 1160);
$t229 = ($t228 !== 1);
if ($t229) { break 10; }
$t230 = __loadF64($l4 + 1176);
$l33 = $t230;
$t231 = __loadF64($l4 + 1168);
$l34 = $t231;
do {
do {
do {
$t232 = __loadI328U($l4 + 1184);
$l5 = $t232 & 255;
$t233 = ($l5 !== 1);
if ($t233) { break 1; }
$t234 = (((int)(($l34 >= (0.0)))) === 0);
if ($t234) { break 1; }
$l9 = \unpack('q', \pack('e', $l34))[1];
$l41 = 1;
$l11 = 0;
$l20 = 8;
$l34 = 0.0;
$l35 = 0.0;
$l33 = 0.0;
$l36 = 0.0;
break 2;
} while (false);
do {
$t235 = ($l5 !== 2);
if ($t235) { break 1; }
$t236 = (((int)(($l33 >= (0.0)))) === 0);
if ($t236) { break 1; }
$l9 = \unpack('q', \pack('e', $l33))[1];
$l41 = 2;
$l21 = 0;
$l20 = 8;
$l11 = 1;
$l34 = 0.0;
$l35 = 0.0;
$l33 = 0.0;
$l36 = 0.0;
break 3;
} while (false);
$t237 = ($l5 !== 3);
if ($t237) { break 12; }
$l9 = \unpack('q', \pack('e', $l34))[1];
$l41 = 3;
$l11 = 0;
$l20 = 8;
$l34 = 0.0;
$l35 = 0.0;
$l36 = $l33;
} while (false);
$l21 = 0;
} while (false);
$l14 = 0;
$l15 = 0;
$l39 = 0;
$l40 = 0;
$l1 = 0;
break 2;
} while (false);
__storeI64($l4 + 1080, 0);
__storeI64($l4 + 1072, 7);
__storeI32($l4 + 1068, 0);
__storeI32($l4 + 1064, 302369);
do {
$t238 = F165::run(($l4 + 1216) & 0xFFFFFFFF, ($l4 + 1064) & 0xFFFFFFFF);
$t239 = (($t238 & 1) === 0);
if ($t239) { break 1; }
__storeI64($l4 + 1056, 0);
__storeI64($l4 + 1048, 1);
__storeI32($l4 + 1044, 0);
__storeI32($l4 + 1040, 302356);
$t240 = F76::run(($l4 + 1216) & 0xFFFFFFFF, ($l4 + 1040) & 0xFFFFFFFF);
$t241 = (($t240 & 1) === 0);
if ($t241) { break 1; }
do {
$t242 = ($l9 < 1);
if ($t242) { break 1; }
F61::run(($l4 + 1216) & 0xFFFFFFFF);
} while (false);
$t243 = __loadI64($l4 + 1256);
$l9 = $t243;
$t244 = __loadI64($l4 + 1248);
$l9 = (($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t244;
$l10 = __add64($l9, -1);
$t245 = __ltu64($l9, $l10);
if ($t245) { break 4; }
F78::run(($l4 + 256) & 0xFFFFFFFF, ($l4 + 1240) & 0xFFFFFFFF, 7, $l10);
$t246 = __loadI64($l4 + 272);
$l9 = $t246;
__storeI64($l4 + 1152, $l9);
$t247 = __loadI64($l4 + 264);
__storeI64($l4 + 1144, $t247);
$t248 = __loadI64($l4 + 256);
__storeI64($l4 + 1136, $t248);
do {
$t249 = __loadI64($l4 + 1256);
$t250 = ($t249 < 1);
if ($t250) { break 1; }
F61::run(($l4 + 1240) & 0xFFFFFFFF);
} while (false);
F687::run(($l4 + 1160) & 0xFFFFFFFF, ($l4 + 1136) & 0xFFFFFFFF, 44);
do {
$t251 = ($l9 < 1);
if ($t251) { break 1; }
F61::run(($l4 + 1136) & 0xFFFFFFFF);
} while (false);
$t252 = __loadI64($l4 + 1176);
$l9 = $t252;
$t253 = __loadI32($l4 + 1160);
$l5 = $t253;
do {
do {
$t254 = __loadI64($l4 + 1168);
$l10 = $t254;
$t255 = ($l10 !== 2);
if ($t255) { break 1; }
F1543::run(($l4 + 1160) & 0xFFFFFFFF, $l5, $l2, 0);
$t256 = __loadI328U($l4 + 1160);
$t257 = ($t256 !== 1);
if ($t257) { break 2; }
$t258 = __loadF64($l4 + 1184);
$l35 = $t258;
$t259 = __loadF64($l4 + 1176);
$l34 = $t259;
$t260 = __loadI328U($l4 + 1168);
$l1 = $t260;
F1543::run(($l4 + 1160) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, $l2, 1);
F69::run($l5, 2, $l9);
$t261 = __loadI328U($l4 + 1160);
$t262 = ($t261 !== 1);
if ($t262) { break 12; }
$t263 = __loadF64($l4 + 1184);
$l33 = $t263;
$t264 = __loadI64($l4 + 1176);
$l9 = $t264;
$t265 = __loadI328U($l4 + 1168);
$l41 = $t265;
$l5 = $l41 & 255;
$l40 = (int)(($l5 === 2));
$l39 = (int)((($l1 & 255) === 2));
$l21 = (int)(($l5 === 4));
$l11 = 0;
$l20 = 5;
$l10 = 0;
$l36 = 0.0;
$l14 = 0;
$l15 = 0;
break 11;
} while (false);
F69::run($l5, $l10, $l9);
break 11;
} while (false);
F69::run($l5, 2, $l9);
break 10;
} while (false);
__storeI64($l4 + 1032, 0);
__storeI64($l4 + 1024, 2);
__storeI32($l4 + 1020, 0);
__storeI32($l4 + 1016, 266224);
do {
$t266 = F76::run(($l4 + 1216) & 0xFFFFFFFF, ($l4 + 1016) & 0xFFFFFFFF);
$t267 = (($t266 & 1) === 0);
if ($t267) { break 1; }
do {
$t268 = __loadI64($l4 + 1256);
$t269 = ($t268 < 1);
if ($t269) { break 1; }
F61::run(($l4 + 1240) & 0xFFFFFFFF);
$t270 = __loadI64($l4 + 1232);
$l9 = $t270;
$l26 = (__shru64($l9, 56)) & 31;
$t271 = __loadI64($l4 + 1224);
$l10 = $t271;
} while (false);
$l9 = (($l9 < -6917529027641081856)) ? $l26 : $l10;
$l10 = __add64($l9, -2);
$t272 = __ltu64($l9, $l10);
if ($t272) { break 5; }
F78::run(($l4 + 296) & 0xFFFFFFFF, ($l4 + 1216) & 0xFFFFFFFF, 0, $l10);
$t273 = __loadI64($l4 + 312);
$l10 = $t273;
__storeI64($l4 + 1008, $l10);
$t274 = __loadI64($l4 + 304);
__storeI64($l4 + 1000, $t274);
$t275 = __loadI64($l4 + 296);
__storeI64($l4 + 992, $t275);
do {
$t276 = __loadI64($l4 + 1232);
$t277 = ($t276 < 1);
if ($t277) { break 1; }
F61::run(($l4 + 1216) & 0xFFFFFFFF);
} while (false);
F77::run(($l4 + 280) & 0xFFFFFFFF, ($l4 + 992) & 0xFFFFFFFF);
$t278 = __loadI64($l4 + 288);
$l9 = $t278;
$t279 = __loadI64($l4 + 280);
$l8 = $t279;
do {
$t280 = ($l10 < 1);
if ($t280) { break 1; }
F61::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
$t281 = ($l8 !== 1);
if ($t281) { break 10; }
$t282 = (((int)(((\unpack('e', \pack('q', $l9))[1]) >= (0.0)))) === 0);
if ($t282) { break 10; }
$l20 = 4;
$l11 = 0;
$l21 = 1;
$l34 = 0.0;
$l35 = 0.0;
$l33 = 0.0;
$l36 = 0.0;
$l14 = 0;
$l15 = 0;
$l39 = 0;
$l40 = 0;
$l1 = 0;
$l41 = 4;
break 2;
} while (false);
do {
$t283 = ($l9 < 1);
if ($t283) { break 1; }
F61::run(($l4 + 1216) & 0xFFFFFFFF);
} while (false);
$t284 = __loadF64($l2);
$t285 = __loadF64($l2 + 8);
$t286 = __loadF64($l2 + 16);
$t287 = __loadF64($l2 + 24);
$t288 = __loadF64($l2 + 40);
$t289 = __loadF64($l2 + 48);
$t290 = __loadF64($l2 + 56);
$t291 = __loadF64($l2 + 64);
$t292 = __loadF64($l2 + 72);
F214::run(($l4 + 1160) & 0xFFFFFFFF, ($l4 + 1240) & 0xFFFFFFFF, $t284, $t285, $t286, $t287, $t288, $t289, $t290, $t291, $t292);
do {
$t293 = __loadI64($l4 + 1256);
$t294 = ($t293 < 1);
if ($t294) { break 1; }
F61::run(($l4 + 1240) & 0xFFFFFFFF);
} while (false);
$t295 = __loadI328U($l4 + 1160);
$t296 = ($t295 !== 1);
if ($t296) { break 9; }
$t297 = __loadF64($l4 + 1176);
$l33 = $t297;
$t298 = __loadF64($l4 + 1168);
$l34 = $t298;
do {
$t299 = __loadI328U($l4 + 1184);
$l5 = $t299 & 255;
$t300 = ($l5 !== 1);
if ($t300) { break 1; }
$t301 = (((int)(($l34 >= (0.0)))) === 0);
if ($t301) { break 1; }
$l9 = \unpack('q', \pack('e', $l34))[1];
$l20 = 1;
$l11 = 0;
$l35 = 0.0;
$l33 = 0.0;
$l36 = 0.0;
$l21 = 0;
$l14 = 0;
$l15 = 0;
$l39 = 0;
$l40 = 0;
$l1 = 1;
$l41 = 1;
break 2;
} while (false);
do {
$t302 = ($l5 !== 2);
if ($t302) { break 1; }
$t303 = (((int)(($l33 >= (0.0)))) === 0);
if ($t303) { break 1; }
$l9 = \unpack('q', \pack('e', $l33))[1];
$l20 = 2;
$l11 = 1;
$l21 = 0;
$l35 = 0.0;
$l34 = $l33;
$l33 = 0.0;
$l36 = 0.0;
$l14 = 0;
$l15 = 0;
$l39 = 1;
$l40 = 1;
$l1 = 2;
$l41 = 2;
break 2;
} while (false);
$t304 = ($l5 !== 3);
if ($t304) { break 9; }
$l9 = \unpack('q', \pack('e', $l34))[1];
$l41 = 3;
$l40 = 0;
$l35 = $l33;
$l36 = $l33;
$l11 = 0;
$l20 = 3;
$l21 = 0;
$l14 = 0;
$l15 = 0;
$l39 = 0;
$l1 = 3;
} while (false);
$l10 = $l9;
break 7;
} while (false);
F38::run(1262399412, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1262399412, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1262399412, 246);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 6;
$l11 = 0;
$l35 = 0.0;
$l33 = 0.0;
$l36 = 0.0;
$l21 = 0;
$l14 = 0;
$l15 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 6;
$l10 = 0;
break 3;
} while (false);
$l1 = 5;
$l11 = 0;
$l35 = 0.0;
$l33 = 0.0;
$l36 = 0.0;
$l21 = 0;
$l14 = 0;
$l15 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 5;
$l10 = 0;
break 2;
} while (false);
$l11 = 0;
$l35 = 0.0;
$l33 = 0.0;
$l36 = 0.0;
$l20 = 0;
$l21 = 0;
$l14 = 0;
$l15 = 0;
$l39 = 0;
$l40 = 0;
$l1 = 0;
$l41 = 0;
$l10 = 0;
} while (false);
do {
$t305 = __ltu64($l12, $l24);
if ($t305) { break 1; }
F180::run(($l4 + 216) & 0xFFFFFFFF, $l3, $l12, $l24, 64, 1994294689);
$t306 = __loadI32($l4 + 216);
$l3 = $t306;
$t307 = __loadI64($l4 + 224);
$l24 = $t307;
} while (false);
$l5 = ($l3 + (((($l12 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI328($l5 + 51, $l15);
__storeI328($l5 + 50, $l14);
__storeI328($l5 + 49, $l21);
__storeI328($l5 + 48, $l20);
__storeI328($l5 + 56, $l11);
__storeF64($l5 + 40, $l36);
__storeF64($l5 + 32, $l33);
__storeF64($l5 + 24, $l35);
__storeI64($l5 + 16, $l9);
__storeF64($l5 + 8, $l34);
__storeI64($l5, $l10);
__storeI328($l5 + 52, $l39);
__storeI328($l5 + 53, $l40);
__storeI328($l5 + 54, $l1);
__storeI328($l5 + 55, $l41);
do {
$t308 = __ltu64($l19, $l6);
if ($t308) { break 1; }
F68::run(($l4 + 200) & 0xFFFFFFFF, $l7, $l19, $l6, 24, 1994294689);
$t309 = __loadI32($l4 + 200);
$l7 = $t309;
$t310 = __loadI64($l4 + 208);
$l6 = $t310;
} while (false);
$l12 = __add64($l12, 1);
$l5 = ($l7 + (__mul32((($l19 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5, 0);
$l19 = __add64($l19, 1);
} while (false);
$l9 = $l25;
continue 1;
}
} while (false);
F38::run(1424731586, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = $l9;
} while (false);
$t311 = !__ltu64($l8, $l10);
if ($t311) { continue 4; }
F78::run(($l4 + 432) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, $l8, $l10);
$t312 = __loadI64($l4 + 448);
$l9 = $t312;
$t313 = __loadI64($l4 + 440);
$l8 = $t313;
$t314 = __loadI32($l4 + 436);
$l1 = $t314;
$t315 = __loadI32($l4 + 432);
$l11 = $t315;
$t316 = __ltu64($l16, $l17);
if ($t316) { break 3; }
$t317 = ($l16 !== -1);
if ($t317) { break 2; }
F44::run(1424731586, 154);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = (__ltu64($l10, $l12)) ? $l12 : $l10;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l19;
$t318 = !__ltu64($l9, $l12);
if ($t318) { break 2; }
$l19 = __add64($l9, 1);
$t319 = __loadI328U($l20);
$l5 = $t319;
$l20 = ($l20 + 1) & 0xFFFFFFFF;
$t320 = ($l5 !== 93);
if ($t320) { continue 1; }
break;
}
$l10 = __add64($l19, -1);
} while (false);
$l10 = (__ltu64($l9, $l12)) ? (__add64((__add64($l9, -1)), 2)) : $l10;
F78::run(($l4 + 408) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, $l8, $l10);
$t321 = __loadI64($l4 + 424);
$l9 = $t321;
$t322 = __loadI64($l4 + 416);
$l8 = $t322;
$t323 = __loadI32($l4 + 412);
$l1 = $t323;
$t324 = __loadI32($l4 + 408);
$l11 = $t324;
$t325 = __ltu64($l16, $l17);
if ($t325) { break 2; }
$t326 = ($l16 === -1);
if ($t326) { break 4; }
} while (false);
F68::run(($l4 + 392) & 0xFFFFFFFF, $l18, $l16, $l17, 24, 2849463173);
$t327 = __loadI32($l4 + 392);
$l18 = $t327;
$t328 = __loadI64($l4 + 400);
$l17 = $t328;
} while (false);
$l5 = ($l18 + (__mul32((($l16 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l5 + 16, $l9);
__storeI64($l5 + 8, $l8);
__storeI32($l5 + 4, $l1);
__storeI32($l5, $l11);
$l16 = __add64($l16, 1);
continue 1;
}
} while (false);
F44::run(1424731586, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 1264) & 0xFFFFFFFF;
}
}
