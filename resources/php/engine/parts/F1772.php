<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1772 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 1040) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
do {
do {
do {
do {
$t0 = ($l1 >= 65);
if ($t0) { break 1; }
F59::run(($l2 + 296) & 0xFFFFFFFF, $l0);
$t1 = __loadI64($l2 + 312);
$l4 = $t1;
__storeI64($l2 + 1032, $l4);
$t2 = __loadI64($l2 + 304);
$l5 = $t2;
__storeI64($l2 + 1024, $l5);
$t3 = __loadI64($l2 + 296);
__storeI64($l2 + 1016, $t3);
do {
$t4 = (((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5) !== 0);
if ($t4) { break 1; }
$t5 = ($l4 < 1);
if ($t5) { break 2; }
F61::run(($l2 + 1016) & 0xFFFFFFFF);
break 2;
} while (false);
F64::run(($l2 + 992) & 0xFFFFFFFF, ($l2 + 1016) & 0xFFFFFFFF);
$t6 = __loadI32($l2 + 992);
$l0 = $t6;
do {
$t7 = __loadI64($l2 + 1000);
$l5 = $t7;
$t8 = ($l5 !== 0);
if ($t8) { break 1; }
$t9 = __loadI64($l2 + 1008);
F69::run($l0, 0, $t9);
$t10 = __loadI64($l2 + 1032);
$t11 = ($t10 < 1);
if ($t11) { break 2; }
F61::run(($l2 + 1016) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l2 + 808, 0);
__storeI64($l2 + 800, 2);
__storeI32($l2 + 796, 0);
__storeI32($l2 + 792, 266194);
do {
$t12 = F1773::run($l0, $l5, ($l2 + 792) & 0xFFFFFFFF, 1, $l1);
$l3 = $t12 & 255;
$t13 = ($l3 === 2);
if ($t13) { break 1; }
$t14 = __loadI64($l2 + 1008);
F69::run($l0, $l5, $t14);
$t15 = __loadI64($l2 + 1032);
$t16 = ($t15 < 1);
if ($t16) { break 2; }
F61::run(($l2 + 1016) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l2 + 784, 0);
__storeI64($l2 + 776, 3);
__storeI32($l2 + 772, 0);
__storeI32($l2 + 768, 271681);
do {
$t17 = F1773::run($l0, $l5, ($l2 + 768) & 0xFFFFFFFF, 0, $l1);
$l3 = $t17 & 255;
$t18 = ($l3 === 2);
if ($t18) { break 1; }
$t19 = __loadI64($l2 + 1008);
F69::run($l0, $l5, $t19);
$t20 = __loadI64($l2 + 1032);
$t21 = ($t20 < 1);
if ($t21) { break 2; }
F61::run(($l2 + 1016) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l2 + 760, 0);
__storeI64($l2 + 752, 3);
__storeI32($l2 + 748, 0);
__storeI32($l2 + 744, 263852);
$t22 = F674::run($l0, ($l2 + 744) & 0xFFFFFFFF);
$l3 = $t22;
do {
$t23 = ($l5 === 1);
if ($t23) { break 1; }
$t24 = (($l3 & 1) === 0);
if ($t24) { break 1; }
do {
$t25 = __loadI64($l2 + 1032);
$t26 = ($t25 < 1);
if ($t26) { break 1; }
F61::run(($l2 + 1016) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 984, 0);
__storeI64($l2 + 976, 0);
__storeI64($l2 + 968, 0);
__storeI64($l2 + 960, 0);
$l3 = ($l0 + 24) & 0xFFFFFFFF;
$l4 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l5 === $l4);
if ($t27) { break 2; }
do {
$t28 = !__ltu64(1, $l4);
if ($t28) { break 1; }
F88::run(($l2 + 960) & 0xFFFFFFFF, 32);
} while (false);
$l4 = __add64($l4, 1);
F89::run(($l2 + 960) & 0xFFFFFFFF, $l3);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t29 = __loadI64($l2 + 1008);
F69::run($l0, $l5, $t29);
F120::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 960) & 0xFFFFFFFF);
$t30 = __loadI32($l2 + 24);
$t31 = __loadI64($l2 + 32);
F598::run($l2, $t30, $t31);
$t32 = __loadI64($l2 + 16);
$l4 = $t32;
__storeI64($l2 + 736, $l4);
$t33 = __loadI64($l2 + 8);
__storeI64($l2 + 728, $t33);
$t34 = __loadI64($l2);
__storeI64($l2 + 720, $t34);
F118::run(($l2 + 960) & 0xFFFFFFFF);
$t35 = F1772::run(($l2 + 720) & 0xFFFFFFFF, ($l1 + 1) & 0xFFFFFFFF);
$l3 = $t35;
do {
$t36 = ($l4 < 1);
if ($t36) { break 1; }
F61::run(($l2 + 720) & 0xFFFFFFFF);
} while (false);
$l3 = $l3 ^ 1;
break 2;
} while (false);
$t37 = __loadI64($l2 + 1008);
F69::run($l0, $l5, $t37);
F60::run(($l2 + 272) & 0xFFFFFFFF, ($l2 + 1016) & 0xFFFFFFFF);
__storeI64($l2 + 712, 0);
__storeI64($l2 + 704, 9);
__storeI32($l2 + 700, 0);
__storeI32($l2 + 696, 302524);
$t38 = __loadI64($l2 + 288);
$l4 = $t38;
__storeI64($l2 + 952, $l4);
$t39 = __loadI64($l2 + 280);
__storeI64($l2 + 944, $t39);
$t40 = __loadI64($l2 + 272);
__storeI64($l2 + 936, $t40);
$t41 = F165::run(($l2 + 936) & 0xFFFFFFFF, ($l2 + 696) & 0xFFFFFFFF);
$l3 = $t41;
do {
$t42 = ($l4 < 1);
if ($t42) { break 1; }
F61::run(($l2 + 936) & 0xFFFFFFFF);
} while (false);
do {
$t43 = (($l3 & 1) === 0);
if ($t43) { break 1; }
__storeI64($l2 + 688, 0);
__storeI64($l2 + 680, 1);
__storeI32($l2 + 676, 0);
__storeI32($l2 + 672, 302356);
$t44 = F76::run(($l2 + 1016) & 0xFFFFFFFF, ($l2 + 672) & 0xFFFFFFFF);
$t45 = (($t44 & 1) === 0);
if ($t45) { break 1; }
$t46 = __loadI64($l2 + 1032);
$l4 = $t46;
$t47 = __loadI64($l2 + 1024);
$l4 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t47;
$l5 = __add64($l4, -1);
$t48 = __ltu64($l4, $l5);
if ($t48) { break 3; }
F78::run(($l2 + 64) & 0xFFFFFFFF, ($l2 + 1016) & 0xFFFFFFFF, 9, $l5);
$t49 = __loadI64($l2 + 80);
$l4 = $t49;
__storeI64($l2 + 664, $l4);
$t50 = __loadI64($l2 + 72);
__storeI64($l2 + 656, $t50);
$t51 = __loadI64($l2 + 64);
__storeI64($l2 + 648, $t51);
do {
$t52 = __loadI64($l2 + 1032);
$t53 = ($t52 < 1);
if ($t53) { break 1; }
F61::run(($l2 + 1016) & 0xFFFFFFFF);
} while (false);
F59::run(($l2 + 40) & 0xFFFFFFFF, ($l2 + 648) & 0xFFFFFFFF);
$t54 = __loadI64($l2 + 56);
$l5 = $t54;
__storeI64($l2 + 928, $l5);
$t55 = __loadI64($l2 + 48);
__storeI64($l2 + 920, $t55);
$t56 = __loadI64($l2 + 40);
__storeI64($l2 + 912, $t56);
do {
$t57 = ($l4 < 1);
if ($t57) { break 1; }
F61::run(($l2 + 648) & 0xFFFFFFFF);
} while (false);
F1265::run(($l2 + 560) & 0xFFFFFFFF, ($l2 + 912) & 0xFFFFFFFF);
do {
$t58 = ($l5 < 1);
if ($t58) { break 1; }
F61::run(($l2 + 912) & 0xFFFFFFFF);
} while (false);
do {
$t59 = __loadI328U($l2 + 560);
$t60 = $t59;
if ($t60) { break 1; }
$l3 = 0;
break 3;
} while (false);
F1774::run(($l2 + 560) & 0xFFFFFFFF);
$l3 = 1;
break 2;
} while (false);
__storeI64($l2 + 552, 0);
__storeI64($l2 + 544, 1);
$l3 = 0;
__storeI32($l2 + 540, 0);
__storeI32($l2 + 536, 302742);
do {
do {
$t61 = F165::run(($l2 + 1016) & 0xFFFFFFFF, ($l2 + 536) & 0xFFFFFFFF);
$t62 = (($t61 & 1) === 0);
if ($t62) { break 1; }
__storeI64($l2 + 528, 0);
__storeI64($l2 + 520, 1);
$l3 = 0;
__storeI32($l2 + 516, 0);
__storeI32($l2 + 512, 302356);
$t63 = F76::run(($l2 + 1016) & 0xFFFFFFFF, ($l2 + 512) & 0xFFFFFFFF);
$t64 = $t63 & 1;
if ($t64) { break 2; }
$t65 = __loadI64($l2 + 1032);
$t66 = ($t65 < 1);
if ($t66) { break 3; }
F61::run(($l2 + 1016) & 0xFFFFFFFF);
break 3;
} while (false);
$t67 = __loadI64($l2 + 1032);
$t68 = ($t67 < 1);
if ($t68) { break 2; }
F61::run(($l2 + 1016) & 0xFFFFFFFF);
break 2;
} while (false);
$t69 = __loadI64($l2 + 1032);
$l4 = $t69;
$t70 = __loadI64($l2 + 1024);
$l4 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t70;
$l5 = __add64($l4, -1);
$t71 = __ltu64($l4, $l5);
if ($t71) { break 3; }
F78::run(($l2 + 248) & 0xFFFFFFFF, ($l2 + 1016) & 0xFFFFFFFF, 1, $l5);
$t72 = __loadI64($l2 + 264);
$l4 = $t72;
__storeI64($l2 + 504, $l4);
$t73 = __loadI64($l2 + 256);
__storeI64($l2 + 496, $t73);
$t74 = __loadI64($l2 + 248);
__storeI64($l2 + 488, $t74);
do {
$t75 = __loadI64($l2 + 1032);
$t76 = ($t75 < 1);
if ($t76) { break 1; }
F61::run(($l2 + 1016) & 0xFFFFFFFF);
} while (false);
F59::run(($l2 + 224) & 0xFFFFFFFF, ($l2 + 488) & 0xFFFFFFFF);
$t77 = __loadI64($l2 + 240);
$l5 = $t77;
$t78 = __loadI64($l2 + 232);
$l6 = $t78;
$t79 = __loadI32($l2 + 228);
$l3 = $t79;
$t80 = __loadI32($l2 + 224);
$l0 = $t80;
do {
$t81 = ($l4 < 1);
if ($t81) { break 1; }
F61::run(($l2 + 488) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 904, $l5);
__storeI64($l2 + 896, $l6);
__storeI32($l2 + 892, $l3);
__storeI32($l2 + 888, $l0);
F60::run(($l2 + 200) & 0xFFFFFFFF, ($l2 + 888) & 0xFFFFFFFF);
__storeI64($l2 + 480, 0);
__storeI64($l2 + 472, 1);
__storeI32($l2 + 468, 0);
__storeI32($l2 + 464, 302742);
$t82 = __loadI64($l2 + 216);
$l4 = $t82;
__storeI64($l2 + 880, $l4);
$t83 = __loadI64($l2 + 208);
__storeI64($l2 + 872, $t83);
$t84 = __loadI64($l2 + 200);
__storeI64($l2 + 864, $t84);
do {
do {
do {
do {
do {
$t85 = F165::run(($l2 + 888) & 0xFFFFFFFF, ($l2 + 464) & 0xFFFFFFFF);
$t86 = (($t85 & 1) === 0);
if ($t86) { break 1; }
$t87 = ($l4 >= 1);
if ($t87) { break 2; }
break 4;
} while (false);
__storeI64($l2 + 456, 0);
__storeI64($l2 + 448, 4);
__storeI32($l2 + 444, 0);
__storeI32($l2 + 440, 304134);
do {
$t88 = F165::run(($l2 + 864) & 0xFFFFFFFF, ($l2 + 440) & 0xFFFFFFFF);
$t89 = (($t88 & 1) === 0);
if ($t89) { break 1; }
$t90 = ($l4 >= 1);
if ($t90) { break 2; }
break 4;
} while (false);
__storeI64($l2 + 432, 0);
__storeI64($l2 + 424, 4);
__storeI32($l2 + 420, 0);
__storeI32($l2 + 416, 302395);
$t91 = F165::run(($l2 + 864) & 0xFFFFFFFF, ($l2 + 416) & 0xFFFFFFFF);
$t92 = (($t91 & 1) === 0);
if ($t92) { break 2; }
$t93 = ($l4 < 1);
if ($t93) { break 3; }
} while (false);
F61::run(($l2 + 864) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l2 + 408, 0);
__storeI64($l2 + 400, 9);
__storeI32($l2 + 396, 0);
__storeI32($l2 + 392, 302524);
$t94 = F165::run(($l2 + 864) & 0xFFFFFFFF, ($l2 + 392) & 0xFFFFFFFF);
$l3 = $t94;
do {
$t95 = ($l4 < 1);
if ($t95) { break 1; }
F61::run(($l2 + 864) & 0xFFFFFFFF);
} while (false);
$t96 = (($l3 & 1) === 0);
if ($t96) { break 2; }
} while (false);
$t97 = F1772::run(($l2 + 888) & 0xFFFFFFFF, ($l1 + 1) & 0xFFFFFFFF);
$l3 = $t97;
$t98 = __loadI64($l2 + 904);
$t99 = ($t98 < 1);
if ($t99) { break 2; }
F61::run(($l2 + 888) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l2 + 376, 1);
$l3 = 0;
__storeI32($l2 + 372, 0);
__storeI32($l2 + 368, 300383);
__storeI64($l2 + 384, 0);
F1507::run(($l2 + 184) & 0xFFFFFFFF, ($l2 + 888) & 0xFFFFFFFF, ($l2 + 368) & 0xFFFFFFFF);
do {
$t100 = __loadI64($l2 + 184);
$t101 = ($t100 !== 0);
if ($t101) { break 1; }
$t102 = __loadI64($l2 + 192);
$l5 = $t102;
F78::run(($l2 + 160) & 0xFFFFFFFF, ($l2 + 888) & 0xFFFFFFFF, 0, $l5);
$t103 = __loadI64($l2 + 176);
$l6 = $t103;
__storeI64($l2 + 360, $l6);
$t104 = __loadI64($l2 + 168);
__storeI64($l2 + 352, $t104);
$t105 = __loadI64($l2 + 160);
__storeI64($l2 + 344, $t105);
F59::run(($l2 + 136) & 0xFFFFFFFF, ($l2 + 344) & 0xFFFFFFFF);
$t106 = __loadI64($l2 + 152);
$l4 = $t106;
__storeI64($l2 + 856, $l4);
$t107 = __loadI64($l2 + 144);
__storeI64($l2 + 848, $t107);
$t108 = __loadI64($l2 + 136);
__storeI64($l2 + 840, $t108);
do {
$t109 = ($l6 < 1);
if ($t109) { break 1; }
F61::run(($l2 + 344) & 0xFFFFFFFF);
} while (false);
$l5 = __add64($l5, 1);
$t110 = ($l5 === 0);
if ($t110) { break 5; }
$t111 = __loadI64($l2 + 904);
$l6 = $t111;
$t112 = __loadI64($l2 + 896);
F78::run(($l2 + 112) & 0xFFFFFFFF, ($l2 + 888) & 0xFFFFFFFF, $l5, (($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t112);
$t113 = __loadI64($l2 + 128);
$l5 = $t113;
__storeI64($l2 + 336, $l5);
$t114 = __loadI64($l2 + 120);
__storeI64($l2 + 328, $t114);
$t115 = __loadI64($l2 + 112);
__storeI64($l2 + 320, $t115);
do {
$t116 = __loadI64($l2 + 904);
$t117 = ($t116 < 1);
if ($t117) { break 1; }
F61::run(($l2 + 888) & 0xFFFFFFFF);
} while (false);
F59::run(($l2 + 88) & 0xFFFFFFFF, ($l2 + 320) & 0xFFFFFFFF);
$t118 = __loadI64($l2 + 104);
$l6 = $t118;
__storeI64($l2 + 832, $l6);
$t119 = __loadI64($l2 + 96);
__storeI64($l2 + 824, $t119);
$t120 = __loadI64($l2 + 88);
__storeI64($l2 + 816, $t120);
do {
$t121 = ($l5 < 1);
if ($t121) { break 1; }
F61::run(($l2 + 320) & 0xFFFFFFFF);
} while (false);
$t122 = F1775::run(($l2 + 840) & 0xFFFFFFFF, ($l2 + 816) & 0xFFFFFFFF);
$l3 = $t122;
do {
$t123 = ($l6 < 1);
if ($t123) { break 1; }
F61::run(($l2 + 816) & 0xFFFFFFFF);
$t124 = __loadI64($l2 + 856);
$l4 = $t124;
} while (false);
$t125 = ($l4 < 1);
if ($t125) { break 2; }
F61::run(($l2 + 840) & 0xFFFFFFFF);
break 2;
} while (false);
$t126 = __loadI64($l2 + 904);
$t127 = ($t126 < 1);
if ($t127) { break 1; }
F61::run(($l2 + 888) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 1040) & 0xFFFFFFFF;
$s0 = $l3;
return $s0;
} while (false);
F38::run(269109559, 109);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(269109559, 131);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(269109559, 180);
throw new \RuntimeException('wasm trap: unreachable');
}
}
