<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1069 {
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
$l22 = 0.0;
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
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0.0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0.0;
$l44 = 0.0;
$l45 = 0.0;
$l46 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 13392) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
do {
$t0 = __loadI328U($l0);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$l5 = 0;
$t2 = __loadI64($l0 + 7464);
$l6 = $t2;
$t3 = __loadI64($l0 + 2568);
$t4 = !__ltu64($l6, $t3);
if ($t4) { break 1; }
$t5 = __loadI32($l0 + 2560);
$t6 = __loadI64((((($t5 + (__mul32((($l6 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF));
$l5 = $t6;
} while (false);
$l7 = ($l0 + 8) & 0xFFFFFFFF;
$l8 = ($l0 + 1) & 0xFFFFFFFF;
$l9 = ($l0 + 5424) & 0xFFFFFFFF;
$l10 = ($l0 + 4704) & 0xFFFFFFFF;
$l11 = ($l0 + 4952) & 0xFFFFFFFF;
$l12 = ($l0 + 4112) & 0xFFFFFFFF;
$l13 = ($l0 + 7516) & 0xFFFFFFFF;
$l14 = ($l0 + 7512) & 0xFFFFFFFF;
$l15 = ($l0 + 7508) & 0xFFFFFFFF;
$l16 = ($l4 + 240) & 0xFFFFFFFF;
$l17 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = !__ltu64($l17, $l5);
if ($t7) { break 2; }
do {
do {
$t8 = __loadI64($l1 + 8);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$t10 = __loadI64($l1);
$l6 = $t10;
__storeI64($l1, 0);
$t11 = __loadI64($l1 + 8);
$l18 = $t11;
__storeI64($l1 + 8, 0);
$t12 = __loadI64($l1 + 16);
$l19 = $t12;
__storeI64($l1 + 16, 0);
__storeI64($l4 + 16, $l19);
__storeI64($l4 + 8, $l18);
__storeI64($l4, $l6);
break 2;
} while (false);
$t13 = __loadI64($l0 + 7456);
$l6 = $t13;
$t14 = __loadI328U($l0 + 7524);
$l20 = $t14;
$t15 = __loadI328U($l0 + 6038);
$l21 = $t15;
$t16 = F417::run($l0);
$l22 = $t16;
$t17 = __loadI64($l0 + 7464);
$t18 = __loadF64($l0 + 7384);
$t19 = __loadF64($l0 + 7408);
F1063::run($l4, $l0, $t17, $l17, $l22, $t18, $t19, ((int)(($l6 !== 0))) | (($l21 | $l20) ^ 1), $l2, $l3);
} while (false);
$t20 = __loadI64($l4 + 16);
$l23 = $t20;
$t21 = __loadI32($l4);
$l24 = $t21;
do {
$t22 = __loadI64($l4 + 8);
$l25 = $t22;
$t23 = ($l25 !== 0);
if ($t23) { break 1; }
F154::run($l24, 0, $l23);
$t24 = __loadI32($l1);
$t25 = __loadI64($l1 + 8);
$t26 = __loadI64($l1 + 16);
F154::run($t24, $t25, $t26);
$t27 = __loadI32($l3);
$t28 = __loadI64($l3 + 8);
$l6 = $t28;
$t29 = F1068::run($l0, $l2, (($l6 === 0)) ? 1298624 : $t27, $l6);
break 4;
} while (false);
$t30 = __loadI32($l3);
$t31 = __loadI64($l3 + 8);
$l6 = $t31;
$t32 = F1068::run($l0, $l2, (($l6 === 0)) ? 1298624 : $t30, $l6);
$l26 = $t32;
$l27 = ($l26 ^ 4294967295) & 1;
$l28 = __add64($l25, $l17);
$l29 = 0;
$l30 = 0;
$l31 = $l25;
$l32 = $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t33 = __ltu64($l30, $l25);
if ($t33) { break 1; }
$l17 = $l28;
break 2;
} while (false);
$l33 = __add64($l30, $l17);
do {
do {
$t34 = __loadI328U($l0);
$t35 = $t34;
if ($t35) { break 1; }
$l34 = 1;
break 2;
} while (false);
$t36 = __loadI64($l0 + 7464);
$t37 = F1062::run($l7, $t36, $l33);
$l34 = $t37;
} while (false);
$l6 = __sub64($l25, $l30);
$l35 = (__ltu64($l6, $l34)) ? $l6 : $l34;
$l36 = (__ltu64($l34, $l32)) ? $l34 : $l32;
$l21 = ($l24 + 40) & 0xFFFFFFFF;
$l22 = 0.0;
$l18 = 0;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = ($l21 + (__mul32((($l29 + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF), 104))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = $l18;
$t38 = ($l36 === $l6);
if ($t38) { break 2; }
$t39 = !__ltu64((__add64($l30, $l6)), $l31);
if ($t39) { break 4; }
do {
$t40 = __loadF64((($l20 + 4294967280) & 0xFFFFFFFF));
$l37 = $t40;
$t41 = ($l37 > (0.0));
if ($t41) { break 1; }
$l18 = __add64($l6, 1);
$t42 = __loadI64($l20);
$l19 = $t42;
$l20 = ($l20 + 104) & 0xFFFFFFFF;
$t43 = ($l19 === 0);
if ($t43) { continue 2; }
} while (false);
break;
}
$l18 = __add64($l6, 1);
$t44 = __loadF64($l0 + 7384);
$l22 = ($l22 + $l37) + $t44;
continue 2;
} while (false);
break;
}
$l6 = __add64($l35, $l30);
$l20 = ((($l24 + (__mul32((($l29 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF), 104))) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t45 = !__ltu64($l6, $l25);
if ($t45) { break 2; }
$t46 = F406::run($l0);
$t47 = (((int)(($l22 <= ($t46 + (0.02))))) === 0);
if ($t47) { break 2; }
$l18 = __add64($l6, -1);
$t48 = __ltu64($l6, $l18);
if ($t48) { break 4; }
$t49 = !__ltu64($l18, $l31);
if ($t49) { break 5; }
$t50 = __loadI64($l0 + 4376);
$l19 = $t50;
$t51 = __loadI32((((($l24 + (__mul32((($l18 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF));
$l21 = $t51;
$t52 = !__ltu64($l21, $l19);
if ($t52) { break 6; }
$t53 = !__ltu64($l6, $l31);
if ($t53) { break 7; }
$t54 = __loadI32($l20);
$l38 = $t54;
$t55 = !__ltu64($l38, $l19);
if ($t55) { break 8; }
do {
$t56 = __loadI32($l0 + 4368);
$l39 = $t56;
$t57 = __loadI328U((((($l39 + (__mul32($l21, 3128))) & 0xFFFFFFFF) + 3083) & 0xFFFFFFFF));
$t58 = (($t57 & 255) === 2);
if ($t58) { break 1; }
$t59 = __loadI328U((((($l39 + (__mul32($l38, 3128))) & 0xFFFFFFFF) + 3082) & 0xFFFFFFFF));
$t60 = ($t59 !== 2);
if ($t60) { break 3; }
} while (false);
do {
do {
$t61 = __loadF64((($l20 + 4294967236) & 0xFFFFFFFF));
$l37 = $t61;
$t62 = ($l37 > (0.0));
if ($t62) { break 1; }
$t63 = __loadI64((($l20 + 4294967252) & 0xFFFFFFFF));
$t64 = ($t63 === 0);
if ($t64) { break 2; }
} while (false);
$t65 = __loadF64($l0 + 7384);
$l22 = ($l22 + $l37) + $t65;
} while (false);
$l20 = ($l20 + 104) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 1;
}
} while (false);
$t66 = !__ltu64($l30, $l31);
if ($t66) { break 7; }
F635::run(($l4 + 9720) & 0xFFFFFFFF, 10, 0);
do {
$t67 = ($l23 !== 0);
if ($t67) { break 1; }
__storeI64($l4 + 5960, 0);
__storeI64($l4 + 5952, $l31);
__storeI32($l4 + 5948, 0);
__storeI32($l4 + 5944, $l24);
F477::run(($l4 + 5944) & 0xFFFFFFFF, $l31, $l31, 2528185329);
$t68 = __loadI64($l4 + 5960);
$l23 = $t68;
$t69 = __loadI64($l4 + 5952);
$l31 = $t69;
$t70 = __loadI32($l4 + 5944);
$l24 = $t70;
} while (false);
$l20 = ($l24 + (__mul32((($l30 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l4 + 5944) & 0xFFFFFFFF, $l20, 104);
__copy($__bloodpdfEngineM, $l20, ($l4 + 9720) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, ($l4 + 128) & 0xFFFFFFFF, ($l4 + 5944) & 0xFFFFFFFF, 104);
F1067::run($l0, ($l4 + 128) & 0xFFFFFFFF, $l13, $l15, $l14);
$t71 = __loadI64($l0 + 4376);
$t72 = __loadI32($l4 + 212);
$l20 = $t72;
$t73 = !__ltu64($l20, $t71);
if ($t73) { break 8; }
$t74 = __loadI32($l0 + 4368);
$l20 = ($t74 + (__mul32($l20, 3128))) & 0xFFFFFFFF;
$t75 = __loadI328U($l20 + 3083);
$l39 = $t75;
$t76 = __loadI328U($l20 + 3082);
$l40 = $t76;
$t77 = F419::run($l40);
$l20 = $t77;
$t78 = __loadF64($l4 + 152);
$l37 = $t78;
$l21 = (int)(($l37 <= (0.0)));
$t79 = __loadI64($l4 + 168);
$l38 = (int)(($t79 === 0));
$t80 = (((int)(($l22 > (0.0)))) === 0);
if ($t80) { break 9; }
$t81 = F406::run($l0);
$t82 = (((int)(($l22 <= ($t81 + (0.02))))) === 0);
if ($t82) { break 9; }
break 10;
} while (false);
F48::run(1264092664, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1264092664, 178);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1264092664, 175);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1264092664, 168);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1264092664, 189);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1264092664, 182);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1264092664, 243);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1264092664, 263);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t83 = __loadF64($l0 + 7384);
$l22 = $l37 + $t83;
} while (false);
$l21 = $l21 & $l38;
$l37 = 0.0;
do {
$t84 = __loadI328U($l0 + 6036);
$t85 = ($t84 !== 1);
if ($t85) { break 1; }
$t86 = __loadF64($l0 + 7408);
$t87 = ($t86 != (0.0));
if ($t87) { break 1; }
$l37 = 0.0;
$t88 = F417::run($l0);
$t89 = (((int)(($t88 > (0.0)))) === 0);
if ($t89) { break 1; }
$t90 = __loadF64($l0 + 7384);
$l37 = $t90;
} while (false);
$l38 = $l20;
do {
$t91 = $l21;
if ($t91) { break 1; }
$l38 = $l20;
$t92 = __loadF64($l0 + 7408);
$t93 = F417::run($l0);
$t94 = ((($l22 - $l37) + $t92) <= ($t93 + (0.02)));
if ($t94) { break 1; }
$l38 = 1;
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
$t95 = (($l38 & 1) === 0);
if ($t95) { break 1; }
$t96 = __loadI64($l0 + 7456);
$l6 = $t96;
$l41 = (int)(($l6 !== 0));
$t97 = __loadI328U($l0 + 6038);
$t98 = __loadI328U($l0 + 7524);
$t99 = ((($l41 | (($t97 | $t98) ^ 1)) & 1) === 0);
if ($t99) { break 1; }
$l38 = 0;
do {
$t100 = __loadI328U($l0 + 7520);
$t101 = ($t100 !== 1);
if ($t101) { break 1; }
$t102 = __loadF64($l0 + 7392);
$l38 = $l41 | ((int)(($t102 > (0.0))));
} while (false);
$t103 = __loadI328U($l0 + 7522);
F767::run($l0, ($l4 + 128) & 0xFFFFFFFF, $t103, $l6, $l38);
$t104 = __loadI32($l3);
$t105 = __loadI64($l3 + 8);
$l6 = $t105;
$t106 = F1081::run($l0, ($l20 & 1) ? $l40 : 0, $l38, $l27, ($l26 & 1) ? 0 : $l33, $l2, (($l6 === 0)) ? 1298624 : $t104, $l6);
$l20 = $t106;
__storeI328($l0 + 7524, 1);
$t107 = (($l20 & 1) === 0);
if ($t107) { break 1; }
$t108 = __ltu64(1, $l34);
if ($t108) { break 8; }
$t109 = __ltu64((__add64($l30, 1)), $l25);
if ($t109) { break 8; }
$t110 = __loadI64($l0 + 7464);
$l6 = $t110;
$t111 = __loadI328U($l0);
$l20 = $t111;
__storeI328($l0, 0);
$t112 = ($l20 === 0);
if ($t112) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 3144) & 0xFFFFFFFF, $l7, 2800);
F691::run(($l4 + 9720) & 0xFFFFFFFF, ($l4 + 3144) & 0xFFFFFFFF, $l12, $l11, $l10, $l9, $l3, 1);
F1071::run(($l4 + 9616) & 0xFFFFFFFF, ($l4 + 9720) & 0xFFFFFFFF, ($l4 + 3144) & 0xFFFFFFFF, $l6, $l33, $l2);
do {
$t113 = __ltu64($l33, 2);
if ($t113) { break 1; }
$t114 = __loadI64($l4 + 5704);
$l18 = $t114;
$t115 = !__ltu64($l6, $l18);
if ($t115) { break 7; }
$t116 = __loadI32($l4 + 5696);
$l20 = $t116;
$l38 = __mul32((($l6 & 0xFFFFFFFF)), 584);
$t117 = __loadI328U((((($l20 + $l38) & 0xFFFFFFFF) + 573) & 0xFFFFFFFF));
$t118 = $t117;
if ($t118) { break 1; }
$l6 = __add64($l33, -2);
do {
$t119 = __loadI64($l4 + 5712);
$t120 = ($t119 !== 0);
if ($t120) { break 1; }
__storeI64($l4 + 5960, 0);
__storeI64($l4 + 5952, $l18);
__storeI32($l4 + 5948, 0);
__storeI32($l4 + 5944, $l20);
F906::run(($l4 + 5944) & 0xFFFFFFFF, $l18, $l18, 1187237217);
__storeI32($l4 + 5700, 0);
$t121 = __loadI64($l4 + 5960);
__storeI64($l4 + 5712, $t121);
$t122 = __loadI64($l4 + 5952);
__storeI64($l4 + 5704, $t122);
$t123 = __loadI32($l4 + 5944);
$l20 = $t123;
__storeI32($l4 + 5696, $l20);
} while (false);
$l38 = ($l20 + $l38) & 0xFFFFFFFF;
$l40 = ($l38 + 88) & 0xFFFFFFFF;
$t124 = __loadI64($l40);
$l18 = $t124;
$t125 = !__ltu64($l6, $l18);
if ($t125) { break 8; }
$l41 = ($l38 + 80) & 0xFFFFFFFF;
$t126 = __loadI32($l41);
$l20 = $t126;
do {
$l42 = ($l38 + 96) & 0xFFFFFFFF;
$t127 = __loadI64($l42);
$t128 = ($t127 !== 0);
if ($t128) { break 1; }
__storeI64($l4 + 5960, 0);
__storeI64($l4 + 5952, $l18);
__storeI32($l4 + 5948, 0);
__storeI32($l4 + 5944, $l20);
F1079::run(($l4 + 5944) & 0xFFFFFFFF, $l18, $l18, 1187237217);
$t129 = __loadI32($l4 + 5944);
$l20 = $t129;
$t130 = __loadI64($l4 + 5952);
$l18 = $t130;
$t131 = __loadI64($l4 + 5960);
__storeI64($l42, $t131);
__storeI64($l40, $l18);
__storeI32((($l38 + 84) & 0xFFFFFFFF), 0);
__storeI32($l41, $l20);
} while (false);
do {
$l20 = ($l20 + (((($l6 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t132 = __loadI64($l20 + 16);
$t133 = ($t132 === 0);
if ($t133) { break 1; }
$t134 = __loadI6432U($l20);
F85::run($t134);
} while (false);
__storeI64($l20 + 16, 0);
__storeI64($l20 + 8, 0);
__storeI64($l20, 0);
__storeI64((($l38 + 488) & 0xFFFFFFFF), __add64($l33, -1));
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 5944) & 0xFFFFFFFF, ($l4 + 9720) & 0xFFFFFFFF, 3672);
F695::run(($l4 + 5944) & 0xFFFFFFFF, ($l4 + 3144) & 0xFFFFFFFF, $l12, $l11, $l10, $l9, $l3, $l2);
__copy($__bloodpdfEngineM, ($l4 + 3040) & 0xFFFFFFFF, ($l4 + 9616) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, $l16, ($l4 + 3144) & 0xFFFFFFFF, 2800);
do {
$t135 = __loadI328U($l0);
$t136 = ($t135 !== 1);
if ($t136) { break 1; }
F430::run($l0);
} while (false);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l8, ($l4 + 233) & 0xFFFFFFFF, 2807);
__copy($__bloodpdfEngineM, ($l4 + 24) & 0xFFFFFFFF, ($l4 + 3040) & 0xFFFFFFFF, 104);
$t137 = __loadI32($l3);
$t138 = __loadI64($l3 + 8);
$l6 = $t138;
$t139 = F1068::run($l0, $l2, (($l6 === 0)) ? 1298624 : $t137, $l6);
$t140 = __loadI32($l4 + 160);
$t141 = __loadI64($l4 + 168);
$t142 = __loadI64($l4 + 176);
F476::run($t140, $t141, $t142);
__copy($__bloodpdfEngineM, ($l4 + 128) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF, 104);
F1067::run($l0, ($l4 + 128) & 0xFFFFFFFF, $l13, $l15, $l14);
} while (false);
$t143 = $l21;
if ($t143) { break 8; }
$t144 = __loadI328U($l0 + 7523);
$t145 = __loadI64($l0 + 7456);
$t146 = __loadI328U($l0 + 7522);
$t147 = __loadF64($l0 + 7392);
F770::run($l0, ($l4 + 128) & 0xFFFFFFFF, $t144, $t145, $t146, $t147);
$t148 = F417::run($l0);
$l22 = $t148;
$t149 = __loadI328U($l0 + 6036);
$t150 = ($t149 === 0);
if ($t150) { break 4; }
$t151 = __loadF64($l0 + 7408);
$l22 = $l22 - $t151;
$t152 = __loadI64($l4 + 168);
$l6 = $t152;
$t153 = (((int)(($l6 === 0))) === 0);
if ($t153) { break 2; }
$l20 = 1298624;
break 3;
} while (false);
$t154 = __loadI32($l4 + 160);
$t155 = __loadI64($l4 + 168);
$t156 = __loadI64($l4 + 176);
F476::run($t154, $t155, $t156);
break 13;
} while (false);
$t157 = __loadI32($l4 + 160);
$l20 = $t157;
$t158 = __loadI64($l4 + 176);
$t159 = ($t158 !== 0);
if ($t159) { break 1; }
__storeI64($l4 + 5960, 0);
__storeI64($l4 + 5952, $l6);
__storeI32($l4 + 5948, 0);
__storeI32($l4 + 5944, $l20);
F477::run(($l4 + 5944) & 0xFFFFFFFF, $l6, $l6, 2528185329);
__storeI32($l4 + 164, 0);
$t160 = __loadI64($l4 + 5960);
__storeI64($l4 + 176, $t160);
$t161 = __loadI64($l4 + 5952);
__storeI64($l4 + 168, $t161);
$t162 = __loadI32($l4 + 5944);
$l20 = $t162;
__storeI32($l4 + 160, $l20);
} while (false);
$l22 = $l22 + (0.02);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t163 = ($l6 === 0);
if ($t163) { break 2; }
do {
$t164 = __loadF64((($l20 + 24) & 0xFFFFFFFF));
$t165 = (((int)(($t164 > $l22))) === 0);
if ($t165) { break 1; }
$t166 = __loadF64($l20);
$l37 = $t166;
$t167 = __loadF64($l20 + 8);
$l43 = $t167;
$t168 = __loadF64($l20 + 16);
$l44 = $t168;
$t169 = __loadF64($l20 + 24);
$l45 = $t169;
F769::run($l0, $l20, $l2);
__storeF64($l20 + 24, $l45);
__storeF64($l20 + 16, $l44);
__storeF64($l20 + 8, $l43);
__storeF64($l20, $l37);
} while (false);
$l6 = __add64($l6, -1);
$l20 = ($l20 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t170 = __loadI32($l0 + 5992);
$l40 = $t170;
$t171 = F558::run($l0);
$t172 = __loadF64($l0 + 7352);
$t173 = __loadF64($l0 + 7360);
$l22 = ($t171 + $t172) + $t173;
$t174 = F411::run($l0);
$t175 = __loadF64($l0 + 5928);
$t176 = __loadF64($l4 + 136);
$l43 = $t176;
$l37 = ($t174 + $t175) - $l43;
do {
do {
do {
$t177 = __loadI32($l4 + 220);
$t178 = ($t177 !== 4294967295);
if ($t178) { break 1; }
$t179 = __loadI3216U($l4 + 228);
$t180 = $t179 & 65535;
if ($t180) { break 1; }
$t181 = __loadI32($l4 + 160);
$l21 = $t181;
$l20 = ($l21 + 92) & 0xFFFFFFFF;
$l6 = -1;
$t182 = __loadI64($l4 + 168);
$l36 = $t182;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = __add64($l6, 1);
$t183 = ($l36 === $l6);
if ($t183) { break 3; }
$t184 = __loadI32($l20);
$t185 = ($t184 !== 4294967295);
if ($t185) { break 2; }
$l38 = ($l20 + 4294967244) & 0xFFFFFFFF;
$l20 = ($l20 + 104) & 0xFFFFFFFF;
$t186 = __loadI64($l38);
$t187 = ($t186 === 0);
if ($t187) { continue 1; }
break;
}
} while (false);
F559::run(($l4 + 128) & 0xFFFFFFFF, $l22, $l37, $l10, $l9);
F560::run($l0, ($l4 + 128) & 0xFFFFFFFF, $l40);
break 2;
} while (false);
__storeF64($l4 + 136, $l37 + $l43);
$t188 = __loadF64($l4 + 128);
__storeF64($l4 + 128, $l22 + $t188);
$l19 = 0;
$t189 = __loadI32($l4 + 164);
$l41 = $t189;
$t190 = __loadI64($l4 + 176);
$l35 = $t190;
$l34 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t191 = ($l19 === $l36);
if ($t191) { break 2; }
$t192 = !__ltu64($l19, $l34);
if ($t192) { break 8; }
$l38 = __mul32((($l19 & 0xFFFFFFFF)), 104);
$l20 = ($l21 + $l38) & 0xFFFFFFFF;
$t193 = __loadF64($l20 + 8);
$l43 = $l37 + $t193;
$t194 = __loadF64($l20);
$l44 = $l22 + $t194;
$t195 = __loadF64($l20 + 24);
$l45 = $t195;
$t196 = __loadF64($l20 + 16);
$l46 = $t196;
do {
$t197 = ($l35 !== 0);
if ($t197) { break 1; }
__storeI64($l4 + 5960, 0);
__storeI64($l4 + 5952, $l34);
$l41 = 0;
__storeI32($l4 + 5948, 0);
__storeI32($l4 + 5944, $l21);
F477::run(($l4 + 5944) & 0xFFFFFFFF, $l34, $l34, 2528185329);
$t198 = __loadI64($l4 + 5960);
$l35 = $t198;
$t199 = __loadI64($l4 + 5952);
$l34 = $t199;
$t200 = __loadI32($l4 + 5944);
$l21 = $t200;
} while (false);
$l19 = __add64($l19, 1);
$l20 = ($l21 + $l38) & 0xFFFFFFFF;
__storeF64($l20 + 24, $l45);
__storeF64($l20 + 16, $l46);
__storeF64($l20 + 8, $l43);
__storeF64($l20, $l44);
$t201 = __loadI6416U($l20 + 100);
$l6 = $t201;
$t202 = __loadI6432U($l20 + 96);
$l18 = $t202;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t203 = ($l6 === 0);
if ($t203) { continue 2; }
F630::run($l10, $l18, $l22, $l37);
$l6 = __add64($l6, -1);
$l18 = __add64($l18, 1);
continue 1;
}
break;
}
} while (false);
__storeI64($l4 + 176, $l35);
__storeI64($l4 + 168, $l34);
__storeI32($l4 + 160, $l21);
__storeI32($l4 + 164, $l41);
} while (false);
$t204 = __loadI64($l0 + 5456);
$l6 = $t204;
$t205 = !__ltu64($l40, $l6);
if ($t205) { break 6; }
$t206 = __loadF64($l4 + 152);
$l22 = $t206;
$t207 = __loadI32($l0 + 5448);
$l20 = $t207;
do {
$t208 = __loadI64($l0 + 5464);
$t209 = ($t208 !== 0);
if ($t209) { break 1; }
__storeI64($l4 + 5960, 0);
__storeI64($l4 + 5952, $l6);
__storeI32($l4 + 5948, 0);
__storeI32($l4 + 5944, $l20);
F562::run(($l4 + 5944) & 0xFFFFFFFF, $l6, $l6, 2528185329);
$t210 = __loadI32($l4 + 5944);
$l20 = $t210;
$t211 = __loadI64($l4 + 5952);
$l6 = $t211;
$t212 = __loadI64($l4 + 5960);
__storeI64($l0 + 5464, $t212);
__storeI64($l0 + 5456, $l6);
__storeI32($l0 + 5452, 0);
__storeI32($l0 + 5448, $l20);
} while (false);
F409::run(((($l20 + (__mul32($l40, 920))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l4 + 128) & 0xFFFFFFFF);
__storeI328($l0 + 6038, 0);
$t213 = __loadF64($l0 + 5928);
$t214 = __loadF64($l0 + 7384);
$l37 = $t214;
__storeF64($l0 + 5928, ($l22 + $t213) + $l37);
$t215 = __loadF64($l0 + 7488);
__storeF64($l0 + 7488, $l37 + ($l22 + $t215));
$t216 = __loadI64($l0 + 7456);
$l6 = __add64($t216, 1);
$t217 = ($l6 === 0);
if ($t217) { break 7; }
__storeI64($l0 + 7456, $l6);
break 8;
} while (false);
F48::run(593618608, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(593618608, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t218 = __loadI32($l4 + 160);
$t219 = __loadI64($l4 + 168);
$t220 = __loadI64($l4 + 176);
F476::run($t218, $t219, $t220);
$l17 = $l33;
break 6;
} while (false);
$t221 = __loadI32($l4 + 160);
$t222 = __loadI64($l4 + 168);
$t223 = __loadI64($l4 + 176);
F476::run($t221, $t222, $t223);
break 4;
} while (false);
F48::run(1264092664, 623);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1264092664, 694);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1264092664, 732);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t224 = F419::run($l39);
$t225 = (($t224 & 1) === 0);
if ($t225) { break 2; }
$t226 = __loadI328U($l0 + 7520);
$t227 = __loadI64($l0 + 7456);
$l18 = __add64($l33, 1);
$t228 = __loadI32($l3);
$t229 = __loadI64($l3 + 8);
$l6 = $t229;
$t230 = F1081::run($l0, $l39, $t226 & ((int)(($t227 !== 0))), 1, $l18, $l2, (($l6 === 0)) ? 1298624 : $t228, $l6);
$t231 = (($t230 & 1) === 0);
if ($t231) { break 2; }
$t232 = !__ltu64((__add64($l30, 1)), $l25);
if ($t232) { break 2; }
$l17 = $l18;
} while (false);
F154::run($l24, $l31, $l23);
continue 3;
} while (false);
$l30 = __add64($l30, 1);
$l29 = ($l29 + 1) & 0xFFFFFFFF;
$l32 = __add64($l32, -1);
continue 1;
}
break;
}
} while (false);
$t233 = __loadI32($l1);
$t234 = __loadI64($l1 + 8);
$t235 = __loadI64($l1 + 16);
F154::run($t233, $t234, $t235);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 13392) & 0xFFFFFFFF;
}
}
