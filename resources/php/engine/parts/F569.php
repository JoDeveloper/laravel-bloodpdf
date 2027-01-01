<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F569 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l2 = ($__bloodpdfEngineG0 - 1792) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = ($l0 + 6376) & 0xFFFFFFFF;
$t0 = __loadI32($l1);
$t1 = __loadI64($l1 + 16);
$l4 = $t1;
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? $l1 : $t0;
do {
do {
$t2 = __loadI64($l1 + 8);
$l4 = ($l5) ? ((__shru64($l4, 56)) & 31) : $t2;
$t3 = __loadI64($l0 + 6392);
$l7 = $t3;
$t4 = __loadI64($l0 + 6384);
$l5 = (int)(($l7 < -6917529027641081856));
$t5 = ($l4 !== (($l5) ? ((__shru64($l7, 56)) & 31) : $t4));
if ($t5) { break 1; }
$t6 = ($l4 === 0);
if ($t6) { break 2; }
$t7 = __loadI32($l0 + 6376);
$t8 = F21::run($l6, ($l5) ? $l3 : $t7, ($l4 & 0xFFFFFFFF));
$t9 = ($t8 === 0);
if ($t9) { break 2; }
} while (false);
do {
do {
do {
do {
$t10 = __loadI328U($l0 + 6894);
$t11 = $t10;
if ($t11) { break 1; }
$t12 = __loadI328U($l0 + 6893);
$t13 = $t12 & 1;
if ($t13) { break 2; }
} while (false);
$t14 = __loadI32($l0 + 6848);
$l5 = $t14;
F252::run(($l2 + 1224) & 0xFFFFFFFF, ($l0 + 6008) & 0xFFFFFFFF, ($l0 + 5304) & 0xFFFFFFFF, $l5, $l1, 1, 0);
F376::run($l2, ($l2 + 1224) & 0xFFFFFFFF);
$t15 = __loadF64($l2 + 8);
$l8 = $t15;
$t16 = __loadF64($l2);
$l9 = $t16;
$t17 = __loadF64($l2 + 1728);
$t18 = F621::run($t17);
$l10 = $t18;
$t19 = __loadF64($l2 + 1712);
$t20 = F621::run($t19);
$l11 = $t20;
$t21 = __loadI328U($l0 + 5580);
$l6 = $t21;
$t22 = __loadF64($l2 + 1688);
$l12 = $t22;
__copy($__bloodpdfEngineM, ($l2 + 88) & 0xFFFFFFFF, ($l2 + 1224) & 0xFFFFFFFF, 568);
F374::run(($l2 + 656) & 0xFFFFFFFF, $l6, ($l2 + 88) & 0xFFFFFFFF);
$t23 = __loadI64($l0 + 6336);
$l7 = $t23;
$l13 = $l5;
$t24 = __ltu64($l13, $l7);
if ($t24) { break 2; }
F48::run(35436421, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F549::run($l0, $l1);
$t25 = __loadI64($l0 + 6336);
$t26 = __loadI32($l0 + 6848);
$l5 = $t26;
$t27 = __ltu64($l5, $t25);
if ($t27) { break 2; }
F48::run(35436421, 240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t28 = __loadI32($l0 + 6328);
$l14 = $t28;
$l6 = ($l14 + (__mul32($l5, 920))) & 0xFFFFFFFF;
$t29 = __loadF64($l6 + 816);
$l15 = $t29;
$t30 = __loadF64($l6 + 808);
$l16 = $t30;
$t31 = __loadF64($l2 + 1072);
$t32 = __loadI328U($l2 + 1084);
$t33 = F622::run($t31, $t32);
$l17 = $t33;
$t34 = __loadF64($l2 + 1200);
$l18 = $t34;
$t35 = __loadF64($l2 + 1160);
$l19 = $t35;
$t36 = __loadF64($l2 + 1024);
$t37 = __loadI328U($l2 + 1036);
$t38 = F622::run($t36, $t37);
$l20 = $t38;
$t39 = __loadI64($l1 + 16);
$l4 = $t39;
__storeI64($l2 + 80, $l4);
$t40 = __loadI64($l1);
__storeI64($l2 + 64, $t40);
$t41 = __loadI64($l1 + 8);
__storeI64($l2 + 72, $t41);
$t42 = __loadF64($l2 + 1136);
$l21 = $t42;
$t43 = __loadF64($l2 + 1176);
$l22 = $t43;
do {
do {
$t44 = ($l4 > 0);
if ($t44) { break 1; }
$t45 = ($l4 !== -5764607523034234880);
if ($t45) { break 2; }
} while (false);
F73::run(($l2 + 64) & 0xFFFFFFFF);
} while (false);
$l17 = $l17 + $l19;
$l19 = $l20 + $l21;
$l23 = 0;
do {
$t46 = __loadI64($l0 + 6344);
$t47 = ($t46 !== 0);
if ($t47) { break 1; }
__storeI64($l2 + 104, 0);
__storeI64($l2 + 96, $l7);
__storeI32($l2 + 92, 0);
__storeI32($l2 + 88, $l14);
F561::run(($l2 + 88) & 0xFFFFFFFF, $l7, $l7, 70872843);
$t48 = __loadI32($l2 + 88);
$l14 = $t48;
$t49 = __loadI64($l2 + 96);
$l7 = $t49;
$t50 = __loadI64($l2 + 104);
$l4 = $t50;
__storeI64($l0 + 6344, $l4);
__storeI64($l0 + 6336, $l7);
__storeI32($l0 + 6332, 0);
__storeI32($l0 + 6328, $l14);
$l23 = (int)(($l4 === 0));
} while (false);
$l17 = $l17 + $l18;
$l18 = $l19 + $l22;
$l24 = ($l14 + (__mul32($l5, 920))) & 0xFFFFFFFF;
$l6 = ($l24 + 568) & 0xFFFFFFFF;
do {
$t51 = __loadI64((($l24 + 584) & 0xFFFFFFFF));
$t52 = ($t51 < 1);
if ($t52) { break 1; }
F64::run($l6);
} while (false);
$t53 = __loadI64($l2 + 80);
__storeI64($l6 + 16, $t53);
$t54 = __loadI64($l2 + 72);
__storeI64($l6 + 8, $t54);
$t55 = __loadI64($l2 + 64);
__storeI64($l6, $t55);
__storeF64((($l24 + 816) & 0xFFFFFFFF), $l18);
__storeF64((($l24 + 808) & 0xFFFFFFFF), $l17);
do {
do {
do {
do {
do {
do {
$t56 = !__ltu64($l13, $l7);
if ($t56) { break 1; }
$l19 = (\ceil((($l9 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
do {
$t57 = ($l23 === 0);
if ($t57) { break 1; }
__storeI64($l2 + 104, 0);
__storeI64($l2 + 96, $l7);
__storeI32($l2 + 92, 0);
__storeI32($l2 + 88, $l14);
F561::run(($l2 + 88) & 0xFFFFFFFF, $l7, $l7, 70872843);
$t58 = __loadI32($l2 + 88);
$l14 = $t58;
$t59 = __loadI64($l2 + 96);
$l4 = $t59;
$t60 = __loadI64($l2 + 104);
__storeI64($l0 + 6344, $t60);
__storeI64($l0 + 6336, $l4);
__storeI32($l0 + 6332, 0);
__storeI32($l0 + 6328, $l14);
} while (false);
__storeF64((((($l14 + (__mul32($l5, 920))) & 0xFFFFFFFF) + 824) & 0xFFFFFFFF), $l19);
$t61 = __loadI64($l0 + 6336);
$l4 = $t61;
$t62 = !__ltu64($l13, $l4);
if ($t62) { break 2; }
$l19 = $l12 - $l11;
$l20 = (\ceil((($l8 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
$t63 = __loadI32($l0 + 6328);
$l24 = $t63;
$l14 = 0;
do {
$t64 = __loadI64($l0 + 6344);
$t65 = ($t64 !== 0);
if ($t65) { break 1; }
__storeI64($l2 + 104, 0);
__storeI64($l2 + 96, $l4);
__storeI32($l2 + 92, 0);
__storeI32($l2 + 88, $l24);
F561::run(($l2 + 88) & 0xFFFFFFFF, $l4, $l4, 70872843);
$t66 = __loadI32($l2 + 88);
$l24 = $t66;
$t67 = __loadI64($l2 + 96);
$l4 = $t67;
$t68 = __loadI64($l2 + 104);
$l7 = $t68;
__storeI64($l0 + 6344, $l7);
__storeI64($l0 + 6336, $l4);
__storeI32($l0 + 6332, 0);
__storeI32($l0 + 6328, $l24);
$l14 = (int)(($l7 === 0));
} while (false);
$l6 = ($l24 + (__mul32($l5, 920))) & 0xFFFFFFFF;
__storeF64((($l6 + 880) & 0xFFFFFFFF), $l19);
__storeF64((($l6 + 872) & 0xFFFFFFFF), $l10);
__storeF64((($l6 + 848) & 0xFFFFFFFF), $l8);
__storeF64((($l6 + 840) & 0xFFFFFFFF), $l9);
__storeF64((($l6 + 832) & 0xFFFFFFFF), $l20);
$t69 = !__ltu64($l13, $l4);
if ($t69) { break 3; }
$t70 = __loadF64((($l6 + 864) & 0xFFFFFFFF));
$l8 = (\ceil((((__fdiv($l8, $t70)) * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
do {
$t71 = ($l14 === 0);
if ($t71) { break 1; }
__storeI64($l2 + 104, 0);
__storeI64($l2 + 96, $l4);
__storeI32($l2 + 92, 0);
__storeI32($l2 + 88, $l24);
F561::run(($l2 + 88) & 0xFFFFFFFF, $l4, $l4, 70872843);
$t72 = __loadI32($l2 + 88);
$l24 = $t72;
$t73 = __loadI64($l2 + 96);
$l4 = $t73;
$t74 = __loadI64($l2 + 104);
__storeI64($l0 + 6344, $t74);
__storeI64($l0 + 6336, $l4);
__storeI32($l0 + 6332, 0);
__storeI32($l0 + 6328, $l24);
} while (false);
$l6 = __mul32($l5, 920);
__storeF64((((($l24 + $l6) & 0xFFFFFFFF) + 856) & 0xFFFFFFFF), $l8);
$t75 = __loadI32($l0 + 6328);
$l6 = ($t75 + $l6) & 0xFFFFFFFF;
F361::run($l6);
__copy($__bloodpdfEngineM, $l6, ($l2 + 656) & 0xFFFFFFFF, 568);
$t76 = __loadI64($l1 + 16);
$l4 = $t76;
__storeI64($l2 + 56, $l4);
$t77 = __loadI64($l1 + 8);
__storeI64($l2 + 48, $t77);
$t78 = __loadI64($l1);
__storeI64($l2 + 40, $t78);
do {
do {
$t79 = ($l4 > 0);
if ($t79) { break 1; }
$t80 = ($l4 !== -5764607523034234880);
if ($t80) { break 2; }
} while (false);
F73::run(($l2 + 40) & 0xFFFFFFFF);
} while (false);
do {
$t81 = __loadI64($l0 + 6392);
$t82 = ($t81 < 1);
if ($t82) { break 1; }
F64::run($l3);
} while (false);
$l8 = $l17 - $l16;
$t83 = __loadI64($l2 + 56);
__storeI64($l3 + 16, $t83);
$t84 = __loadI64($l2 + 48);
__storeI64($l3 + 8, $t84);
$t85 = __loadI64($l2 + 40);
__storeI64($l3, $t85);
__storeI32($l0 + 6852, 0);
do {
$t86 = __loadI328U((($l6 + 563) & 0xFFFFFFFF));
$t87 = ($t86 !== 1);
if ($t87) { break 1; }
__storeI32($l0 + 6880, 0);
} while (false);
$l9 = $l18 - $l15;
do {
$t88 = ((\abs($l8)) > (0.01));
if ($t88) { break 1; }
$t89 = (((int)(((\abs($l9)) > (0.01)))) === 0);
if ($t89) { break 9; }
} while (false);
$l24 = ($l0 + 6304) & 0xFFFFFFFF;
$l14 = ($l0 + 5584) & 0xFFFFFFFF;
$t90 = __loadI64((($l6 + 600) & 0xFFFFFFFF));
$l25 = $t90;
$l3 = __mul32($l5, 920);
$l1 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t91 = ($l25 === $l4);
if ($t91) { break 9; }
$t92 = __loadI64($l0 + 6336);
$l26 = $t92;
$t93 = !__ltu64($l13, $l26);
if ($t93) { break 5; }
$t94 = __loadI32($l0 + 6328);
$l5 = $t94;
$t95 = __loadI64((((($l5 + $l3) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$l7 = $t95;
$t96 = !__ltu64($l4, $l7);
if ($t96) { break 6; }
do {
$t97 = __loadI64($l0 + 6344);
$t98 = ($t97 !== 0);
if ($t98) { break 1; }
__storeI64($l2 + 104, 0);
__storeI64($l2 + 96, $l26);
__storeI32($l2 + 92, 0);
__storeI32($l2 + 88, $l5);
F561::run(($l2 + 88) & 0xFFFFFFFF, $l26, $l26, 70872843);
$t99 = __loadI32($l2 + 88);
$l5 = $t99;
$t100 = __loadI64($l2 + 96);
$l7 = $t100;
$t101 = __loadI64($l2 + 104);
__storeI64($l0 + 6344, $t101);
__storeI64($l0 + 6336, $l7);
__storeI32($l0 + 6332, 0);
__storeI32($l0 + 6328, $l5);
$t102 = __loadI64((((($l5 + $l3) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$l7 = $t102;
} while (false);
$t103 = !__ltu64($l4, $l7);
if ($t103) { break 7; }
$l6 = ($l5 + $l3) & 0xFFFFFFFF;
$l23 = ($l6 + 592) & 0xFFFFFFFF;
$t104 = __loadI32($l23);
$l5 = $t104;
do {
$l27 = ($l6 + 608) & 0xFFFFFFFF;
$t105 = __loadI64($l27);
$t106 = ($t105 !== 0);
if ($t106) { break 1; }
__storeI64($l2 + 104, 0);
__storeI64($l2 + 96, $l7);
__storeI32($l2 + 92, 0);
__storeI32($l2 + 88, $l5);
F477::run(($l2 + 88) & 0xFFFFFFFF, $l7, $l7, 70872843);
$t107 = __loadI32($l2 + 88);
$l5 = $t107;
$t108 = __loadI64($l2 + 96);
$l7 = $t108;
$t109 = __loadI64($l2 + 104);
__storeI64($l27, $t109);
__storeI64((($l6 + 600) & 0xFFFFFFFF), $l7);
__storeI32((($l6 + 596) & 0xFFFFFFFF), 0);
__storeI32($l23, $l5);
} while (false);
F558::run(($l5 + $l1) & 0xFFFFFFFF, $l8, $l9, $l14, $l24);
$l4 = __add64($l4, 1);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(35436421, 116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(35436421, 124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(35436421, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(35436421, 227);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(35436421, 227);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(35436421, 220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t110 = __loadI32($l0 + 6328);
$l5 = ($t110 + (__mul32($l5, 920))) & 0xFFFFFFFF;
$t111 = __loadI64((($l5 + 568) & 0xFFFFFFFF));
__storeI64($l2 + 16, $t111);
$t112 = __loadI64((($l5 + 576) & 0xFFFFFFFF));
__storeI64($l2 + 24, $t112);
$t113 = __loadI64((($l5 + 584) & 0xFFFFFFFF));
$l7 = $t113;
__storeI64($l2 + 32, $l7);
do {
do {
$t114 = ($l7 > 0);
if ($t114) { break 1; }
$t115 = ($l7 !== -5764607523034234880);
if ($t115) { break 2; }
} while (false);
F73::run(($l2 + 16) & 0xFFFFFFFF);
$t116 = __loadI64($l2 + 32);
$l7 = $t116;
} while (false);
do {
do {
do {
$t117 = __loadI64($l2 + 24);
$l5 = (int)(($l7 < -6917529027641081856));
$t118 = ((($l5) ? ((__shru64($l7, 56)) & 31) : $t117) !== $l4);
if ($t118) { break 1; }
$t119 = ($l4 === 0);
if ($t119) { break 2; }
$t120 = __loadI32($l2 + 16);
$t121 = F21::run(($l5) ? (($l2 + 16) & 0xFFFFFFFF) : $t120, $l6, ($l4 & 0xFFFFFFFF));
$t122 = ($t121 === 0);
if ($t122) { break 2; }
} while (false);
do {
$t123 = __loadI64($l0 + 6392);
$t124 = ($t123 < 1);
if ($t124) { break 1; }
F64::run($l3);
} while (false);
$t125 = __loadI64($l2 + 32);
__storeI64($l3 + 16, $t125);
$t126 = __loadI64($l2 + 24);
__storeI64($l3 + 8, $t126);
$t127 = __loadI64($l2 + 16);
__storeI64($l3, $t127);
F569::run($l0, $l1);
break 2;
} while (false);
$t128 = ($l7 < 1);
if ($t128) { break 1; }
F64::run(($l2 + 16) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 6895, 1);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 1792) & 0xFFFFFFFF;
}
}
