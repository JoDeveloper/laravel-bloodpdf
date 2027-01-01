<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F563 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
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
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 4272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$t0 = __loadI328U($l1);
$l11 = $t0;
__storeI328($l1, 0);
do {
$t1 = ($l11 === 0);
if ($t1) { break 1; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l10 + 4144) & 0xFFFFFFFF, $l1, 104);
do {
$t2 = __loadI64($l0 + 5256);
$t3 = __loadI32($l10 + 4228);
$l12 = $t3;
$t4 = __ltu64($l12, $t2);
if ($t4) { break 1; }
F48::run(1007760662, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t5 = __loadF64($l0 + 6824);
$l13 = $t5;
$t6 = __loadF64($l0 + 6816);
$l14 = $t6;
$t7 = __loadI32($l0 + 6856);
$l15 = $t7;
$t8 = __loadI32($l0 + 5248);
$l11 = $t8;
F614::run(($l10 + 4120) & 0xFFFFFFFF, $l0, $l1);
$l16 = ($l11 + (__mul32($l12, 3128))) & 0xFFFFFFFF;
do {
do {
$t9 = __loadI328U($l10 + 4120);
$t10 = ($t9 === 1);
if ($t10) { break 1; }
do {
$t11 = (($l3 & 255) === 0);
if ($t11) { break 1; }
$t12 = __loadI328U((($l16 + 1368) & 0xFFFFFFFF));
$t13 = $t12;
if ($t13) { break 1; }
$t14 = __loadI328U((($l16 + 1416) & 0xFFFFFFFF));
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$t16 = __loadI32($l0 + 6848);
$l11 = $t16;
$t17 = __loadI32($l0 + 6856);
$l3 = $t17;
$l17 = (($l11 < $l3)) ? $l11 : $l3;
$t18 = __loadI32($l0 + 6328);
$l1 = ((((__mul32($l11, 920)) + $t18) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF;
$t19 = __loadI32($l0 + 6336);
$l18 = $t19;
$t20 = __loadF64($l10 + 4152);
$l14 = $t20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l11 <= $l3);
if ($t21) { break 4; }
do {
$t22 = ($l11 >= $l18);
if ($t22) { break 1; }
do {
$t23 = __loadF64((($l1 + 920) & 0xFFFFFFFF));
$l13 = $t23;
$t24 = (($l4 + $l14) < ($l13 + (-0.01)));
if ($t24) { break 1; }
$l17 = $l11;
break 6;
} while (false);
$l11 = ($l11 + 4294967295) & 0xFFFFFFFF;
$t25 = __loadF64($l1);
$t26 = __loadF64((($l1 + 40) & 0xFFFFFFFF));
$l4 = $l4 + (($t25 + $t26) - $l13);
$l1 = ($l1 + 4294966376) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1007760662, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l14 - $l13;
$l19 = __mul32($l15, 920);
$l17 = ($l15 + 128) & 0xFFFFFFFF;
$l20 = ($l0 + 5304) & 0xFFFFFFFF;
$l21 = ($l0 + 6008) & 0xFFFFFFFF;
$l22 = $l15;
$l1 = 4294849536;
$t27 = __loadF64($l10 + 4152);
$l14 = $t27;
$l11 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t28 = ($l1 === 0);
if ($t28) { break 6; }
$t29 = __loadI64($l0 + 6336);
$l23 = $t29;
$t30 = !__ltu64($l22, $l23);
if ($t30) { break 2; }
do {
$t31 = __loadI32($l0 + 6328);
$l18 = $t31;
$l3 = ((($l18 + $l19) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$t32 = __loadF64((($l3 + 118576) & 0xFFFFFFFF));
$t33 = __loadF64((($l3 + 118616) & 0xFFFFFFFF));
$l13 = $t32 + $t33;
$t34 = (($l4 + $l14) < ($l13 + (-0.01)));
if ($t34) { break 1; }
$t35 = (($l15 ^ $l11) === 4294967295);
if ($t35) { break 4; }
do {
$l24 = ((($l15 + $l11) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l25 = $l24;
$t36 = __ltu64($l25, $l23);
if ($t36) { break 1; }
$t37 = __loadI64((($l3 + 118344) & 0xFFFFFFFF));
$l23 = $t37;
__storeI64($l10 + 40, $l23);
$t38 = __loadI64((($l3 + 118336) & 0xFFFFFFFF));
__storeI64($l10 + 32, $t38);
$t39 = __loadI64((($l3 + 118328) & 0xFFFFFFFF));
__storeI64($l10 + 24, $t39);
do {
do {
$t40 = ($l23 > 0);
if ($t40) { break 1; }
$t41 = ($l23 !== -5764607523034234880);
if ($t41) { break 2; }
} while (false);
F73::run(($l10 + 24) & 0xFFFFFFFF);
$t42 = __loadI32($l0 + 6328);
$l18 = $t42;
$t43 = __loadI64($l10 + 40);
$l23 = $t43;
} while (false);
$t44 = __loadI328U($l0 + 6898);
$t45 = __loadF64($l18 + 864);
F550::run(($l10 + 3200) & 0xFFFFFFFF, $l21, $l20, $l24, ($l10 + 24) & 0xFFFFFFFF, $t44, $t45, 0);
do {
$t46 = ($l23 < 1);
if ($t46) { break 1; }
F64::run(($l10 + 24) & 0xFFFFFFFF);
} while (false);
F551::run($l0, ($l10 + 3200) & 0xFFFFFFFF);
$t47 = __loadI64($l0 + 6336);
$t48 = !__ltu64($l25, $t47);
if ($t48) { break 6; }
$t49 = __loadI32($l0 + 6328);
$l18 = $t49;
} while (false);
$l22 = __add64($l22, 1);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t50 = __loadF64((((((($l18 + $l19) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF) + 119496) & 0xFFFFFFFF));
$l4 = ($l4 + $t50) - $l13;
$l1 = ($l1 + 920) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l17 = ($l15 + $l11) & 0xFFFFFFFF;
break 5;
} while (false);
F48::run(1007760662, 123);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1007760662, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1007760662, 196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t51 = __loadI32($l10 + 4128);
$l17 = $t51;
$t52 = __loadF64($l10 + 4136);
$l4 = $t52;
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
$t53 = __loadI64($l0 + 6336);
$l22 = $l17;
$t54 = !__ltu64($l22, $t53);
if ($t54) { break 1; }
$t55 = __loadF64($l10 + 4152);
$l13 = $t55;
$t56 = __loadI32($l0 + 6328);
$l1 = ($t56 + (__mul32($l17, 920))) & 0xFFFFFFFF;
$t57 = __loadF64($l1 + 816);
$l14 = $t57;
$t58 = __loadF64($l1 + 856);
$l26 = $t58;
$l11 = 1;
do {
$t59 = F170::run($l16);
$t60 = $t59 & 1;
if ($t60) { break 1; }
$t61 = __loadI328U($l16 + 3038);
$t62 = $t61;
if ($t62) { break 1; }
$t63 = __loadF64($l16 + 2792);
$t64 = ($t63 < (0.999));
if ($t64) { break 1; }
$t65 = __loadI64((($l16 + 1936) & 0xFFFFFFFF));
$t66 = ($t65 !== 0);
if ($t66) { break 1; }
$l11 = 1;
$t67 = F548::run($l16);
$t68 = $t67 & 1;
if ($t68) { break 1; }
$t69 = __loadI328U($l16 + 3044);
$l11 = (int)(($t69 !== 0));
} while (false);
$t70 = __loadI328U($l10 + 4246);
$l18 = $t70;
$t71 = F582::run($l18);
$l3 = $t71;
do {
$t72 = $l11;
if ($t72) { break 1; }
$t73 = $l3 & 1;
if ($t73) { break 1; }
$t74 = __loadI328U($l16 + 3084);
$t75 = ($t74 === 2);
if ($t75) { break 1; }
$t76 = __loadI32($l0 + 6860);
$t77 = ($t76 > 255);
if ($t77) { break 1; }
do {
$t78 = __loadI64($l10 + 4184);
$t79 = ($t78 !== 0);
if ($t79) { break 1; }
$t80 = $l18 & 255;
if ($t80) { break 2; }
} while (false);
$l13 = ($l4 + $l13) - $l14;
$t81 = (((int)(($l13 >= (-0.5)))) === 0);
if ($t81) { break 1; }
$t82 = __loadF64($l10 + 4168);
$t83 = (((int)((($l13 + $t82) > ($l26 + (0.02))))) === 0);
if ($t83) { break 1; }
$t84 = __loadI64($l0 + 6376);
__storeI64($l10 + 3176, $t84);
$t85 = __loadI64($l0 + 6384);
__storeI64($l10 + 3184, $t85);
$t86 = __loadI64($l0 + 6392);
$l23 = $t86;
__storeI64($l10 + 3192, $l23);
$t87 = __loadI32($l0 + 6848);
$l18 = $t87;
do {
do {
$t88 = ($l23 > 0);
if ($t88) { break 1; }
$t89 = ($l23 !== -5764607523034234880);
if ($t89) { break 2; }
} while (false);
F73::run(($l10 + 3176) & 0xFFFFFFFF);
} while (false);
$l1 = ($l0 + 4992) & 0xFFFFFFFF;
$l3 = 2294967296;
do {
$t90 = __loadI32($l10 + 4236);
$l11 = $t90;
$t91 = ($l11 === 4294967295);
if ($t91) { break 1; }
$t92 = __loadI64($l0 + 6312);
$t93 = !__ltu64($l11, $t92);
if ($t93) { break 1; }
$t94 = __loadI32($l0 + 6304);
$t95 = __loadI32((((($t94 + (__mul32($l11, 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF));
$l3 = $t95;
} while (false);
$t96 = __loadF64($l0 + 6808);
$l4 = $t96;
$t97 = __loadI328U($l0 + 6895);
$l15 = $t97;
$t98 = __loadF64($l0 + 6824);
$l14 = $t98;
$t99 = __loadF64($l0 + 6816);
$l26 = $t99;
$t100 = __loadI32($l0 + 6856);
$l19 = $t100;
$t101 = __loadF64($l0 + 6800);
$l27 = $t101;
$t102 = __loadF64($l0 + 6792);
$l28 = $t102;
$t103 = __loadI328U($l0 + 6893);
$l24 = $t103;
$t104 = __loadI328U($l0 + 6894);
$l16 = $t104;
$t105 = __loadF64($l0 + 6784);
$l29 = $t105;
F500::run(($l10 + 48) & 0xFFFFFFFF, $l1, $l12);
__storeI328($l10 + 3084, 1);
$t106 = F139::run($l1, ($l10 + 48) & 0xFFFFFFFF);
$l1 = $t106;
__storeI32($l0 + 6848, $l17);
__storeI32($l10 + 4228, $l1);
$t107 = __loadI64($l0 + 6336);
$t108 = !__ltu64($l22, $t107);
if ($t108) { break 3; }
$t109 = __loadI32($l0 + 6328);
$l1 = ($t109 + (__mul32($l17, 920))) & 0xFFFFFFFF;
$t110 = __loadI64((($l1 + 568) & 0xFFFFFFFF));
__storeI64($l10, $t110);
$t111 = __loadI64((($l1 + 576) & 0xFFFFFFFF));
__storeI64($l10 + 8, $t111);
$t112 = __loadI64((($l1 + 584) & 0xFFFFFFFF));
$l23 = $t112;
__storeI64($l10 + 16, $l23);
do {
do {
$t113 = ($l23 > 0);
if ($t113) { break 1; }
$t114 = ($l23 !== -5764607523034234880);
if ($t114) { break 2; }
} while (false);
F73::run($l10);
} while (false);
$l1 = ($l0 + 6376) & 0xFFFFFFFF;
$l11 = ($l0 + 6792) & 0xFFFFFFFF;
do {
$t115 = __loadI64($l0 + 6392);
$t116 = ($t115 < 1);
if ($t116) { break 1; }
F64::run($l1);
} while (false);
$t117 = __loadI64($l10 + 16);
__storeI64($l1 + 16, $t117);
$t118 = __loadI64($l10 + 8);
__storeI64($l1 + 8, $t118);
$t119 = __loadI64($l10);
__storeI64($l1, $t119);
__storeI328($l0 + 6894, (int)(($l13 <= (0.5))));
$t120 = F152::run(0.0, $l13);
__storeF64($l0 + 6784, $t120);
__storeI328($l0 + 6895, 0);
__storeI328($l0 + 6893, 1);
__storeI64($l11, 0);
__storeI64($l11 + 8, 0);
$t121 = __loadI32($l0 + 6872);
$l11 = ($t121 + 1) & 0xFFFFFFFF;
$t122 = ($l11 === 0);
if ($t122) { break 4; }
__storeI32($l0 + 6872, $l11);
$t123 = __loadI32($l0 + 6876);
$l11 = ($t123 + 1) & 0xFFFFFFFF;
$t124 = ($l11 === 0);
if ($t124) { break 5; }
__storeI32($l0 + 6876, $l11);
$t125 = __loadI32($l0 + 6860);
$l11 = ($t125 + 1) & 0xFFFFFFFF;
$t126 = ($l11 === 0);
if ($t126) { break 6; }
__storeI32($l0 + 6860, $l11);
F410::run($l0, ($l10 + 4144) & 0xFFFFFFFF, $l2, $l5, $l6, $l7, $l8, $l9);
$t127 = __loadI32($l0 + 6860);
$l11 = $t127;
$l17 = ($l11 + 4294967295) & 0xFFFFFFFF;
$t128 = ($l17 > $l11);
if ($t128) { break 7; }
__storeI32($l0 + 6860, $l17);
$t129 = __loadI32($l0 + 6876);
$l11 = $t129;
$l17 = ($l11 + 4294967295) & 0xFFFFFFFF;
$t130 = ($l17 > $l11);
if ($t130) { break 8; }
__storeI32($l0 + 6876, $l17);
$t131 = __loadI32($l0 + 6872);
$l11 = $t131;
$l17 = ($l11 + 4294967295) & 0xFFFFFFFF;
$t132 = ($l17 > $l11);
if ($t132) { break 9; }
__storeI32($l0 + 6872, $l17);
F727::run($l0, $l22, $l3, $l7, $l8, $l9);
__storeI32($l0 + 6848, $l18);
do {
$t133 = __loadI64($l0 + 6392);
$t134 = ($t133 < 1);
if ($t134) { break 1; }
F64::run($l1);
} while (false);
$t135 = __loadI64($l10 + 3192);
__storeI64($l1 + 16, $t135);
$t136 = __loadI64($l10 + 3184);
__storeI64($l1 + 8, $t136);
$t137 = __loadI64($l10 + 3176);
__storeI64($l1, $t137);
__storeI328($l0 + 6894, $l16);
__storeF64($l0 + 6784, $l29);
__storeI328($l0 + 6893, $l24);
__storeI32($l0 + 6856, $l19);
__storeF64($l0 + 6800, $l27);
__storeF64($l0 + 6792, $l28);
__storeI328($l0 + 6895, $l15);
__storeF64($l0 + 6824, $l14);
__storeF64($l0 + 6816, $l26);
__storeF64($l0 + 6808, $l4);
break 11;
} while (false);
$t138 = __loadF64((($l1 + 808) & 0xFFFFFFFF));
$l3 = ($l0 + 6304) & 0xFFFFFFFF;
F558::run(($l10 + 4144) & 0xFFFFFFFF, $l2 + $t138, $l4, ($l0 + 5584) & 0xFFFFFFFF, $l3);
F559::run($l0, ($l10 + 4144) & 0xFFFFFFFF, $l17);
$l1 = 2294967296;
do {
$t139 = __loadI32($l10 + 4236);
$l11 = $t139;
$t140 = ($l11 === 4294967295);
if ($t140) { break 1; }
$t141 = __loadI64($l0 + 6312);
$t142 = !__ltu64($l11, $t141);
if ($t142) { break 1; }
$t143 = __loadI32($l3);
$t144 = __loadI32((((($t143 + (__mul32($l11, 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF));
$l1 = $t144;
} while (false);
$t145 = __loadI64($l0 + 6336);
$l23 = $t145;
$t146 = !__ltu64($l22, $l23);
if ($t146) { break 9; }
$t147 = __loadI32($l0 + 6328);
$l11 = $t147;
do {
$t148 = __loadI64($l0 + 6344);
$t149 = ($t148 !== 0);
if ($t149) { break 1; }
__storeI64($l10 + 4264, 0);
__storeI64($l10 + 4256, $l23);
__storeI32($l10 + 4252, 0);
__storeI32($l10 + 4248, $l11);
F561::run(($l10 + 4248) & 0xFFFFFFFF, $l23, $l23, 2015521325);
$t150 = __loadI32($l10 + 4248);
$l11 = $t150;
$t151 = __loadI64($l10 + 4256);
$l23 = $t151;
$t152 = __loadI64($l10 + 4264);
__storeI64($l0 + 6344, $t152);
__storeI64($l0 + 6336, $l23);
__storeI32($l0 + 6332, 0);
__storeI32($l0 + 6328, $l11);
} while (false);
F409::run(((($l11 + (__mul32($l17, 920))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l10 + 4144) & 0xFFFFFFFF);
F727::run($l0, $l22, $l1, $l7, $l8, $l9);
break 10;
} while (false);
F48::run(1007760662, 221);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1007760662, 371);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1007760662, 408);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1007760662, 415);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1007760662, 422);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1007760662, 436);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1007760662, 443);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1007760662, 450);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1007760662, 544);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l10 + 4272) & 0xFFFFFFFF;
}
}
