<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F769 {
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
$l26 = 0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 4080) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$t0 = __loadI328U($l1);
$l11 = $t0;
__storeI328($l1, 0);
do {
$t1 = ($l11 === 0);
if ($t1) { break 1; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l10 + 3952) & 0xFFFFFFFF, $l1, 104);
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
$t2 = __loadI64($l0 + 3728);
$t3 = __loadI32($l10 + 4036);
$l12 = $t3;
$t4 = !__ltu64($l12, $t2);
if ($t4) { break 1; }
$t5 = __loadF64($l0 + 5144);
$l13 = $t5;
$t6 = __loadF64($l0 + 5136);
$l14 = $t6;
$t7 = __loadI32($l0 + 5176);
$l15 = $t7;
$t8 = __loadI32($l0 + 3720);
$l11 = $t8;
F797::run(($l10 + 3928) & 0xFFFFFFFF, $l0, $l1);
$l16 = ($l11 + (__mul32($l12, 2936))) & 0xFFFFFFFF;
$t9 = __loadI328U($l10 + 3928);
$t10 = ($t9 !== 1);
if ($t10) { break 2; }
$t11 = __loadF64($l10 + 3944);
$l4 = $t11;
$t12 = __loadI32($l10 + 3936);
$l17 = $t12;
break 3;
} while (false);
F41::run(1007760662, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t13 = (($l3 & 255) === 0);
if ($t13) { break 1; }
$t14 = __loadI328U((($l16 + 1240) & 0xFFFFFFFF));
$t15 = $t14;
if ($t15) { break 1; }
$t16 = __loadI328U((($l16 + 1288) & 0xFFFFFFFF));
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$t18 = __loadI32($l0 + 5168);
$l1 = $t18;
$t19 = __loadI32($l0 + 5176);
$l18 = $t19;
$l17 = (($l1 < $l18)) ? $l1 : $l18;
$l11 = ((__mul32($l1, 896)) + 816) & 0xFFFFFFFF;
$t20 = __loadF64($l10 + 3960);
$l14 = $t20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l1 <= $l18);
if ($t21) { break 3; }
do {
$t22 = __loadI64($l0 + 4760);
$t23 = !__ltu64($l1, $t22);
if ($t23) { break 1; }
do {
$t24 = __loadI32($l0 + 4752);
$l3 = ($t24 + $l11) & 0xFFFFFFFF;
$t25 = __loadF64($l3);
$l13 = $t25;
$t26 = (($l4 + $l14) < ($l13 + (-0.01)));
if ($t26) { break 1; }
$l17 = $l1;
break 5;
} while (false);
$t27 = __loadF64((($l3 + 4294966400) & 0xFFFFFFFF));
$t28 = __loadF64((($l3 + 4294966424) & 0xFFFFFFFF));
$l4 = $l4 + (($t27 + $t28) - $l13);
$l11 = ($l11 + 4294966400) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F41::run(1007760662, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l14 - $l13;
$l19 = __mul32($l15, 896);
$l17 = ($l15 + 128) & 0xFFFFFFFF;
$l20 = ($l0 + 3776) & 0xFFFFFFFF;
$l21 = ($l0 + 4608) & 0xFFFFFFFF;
$l22 = $l15;
$l1 = 4294852608;
$t29 = __loadF64($l10 + 3960);
$l14 = $t29;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l1 === 0);
if ($t30) { break 2; }
$t31 = __loadI64($l0 + 4760);
$l23 = $t31;
$t32 = !__ltu64($l22, $l23);
if ($t32) { break 3; }
do {
$t33 = __loadI32($l0 + 4752);
$l18 = $t33;
$l3 = ((($l18 + $l19) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$t34 = __loadF64((($l3 + 115504) & 0xFFFFFFFF));
$t35 = __loadF64((($l3 + 115528) & 0xFFFFFFFF));
$l13 = $t34 + $t35;
$t36 = (($l4 + $l14) < ($l13 + (-0.01)));
if ($t36) { break 1; }
$t37 = (($l15 ^ $l11) === 4294967295);
if ($t37) { break 5; }
do {
$l24 = ((($l15 + $l11) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l25 = $l24;
$t38 = __ltu64($l25, $l23);
if ($t38) { break 1; }
$t39 = __loadI64((($l3 + 115272) & 0xFFFFFFFF));
$l23 = $t39;
__storeI64($l10 + 64, $l23);
$t40 = __loadI64((($l3 + 115264) & 0xFFFFFFFF));
__storeI64($l10 + 56, $t40);
$t41 = __loadI64((($l3 + 115256) & 0xFFFFFFFF));
__storeI64($l10 + 48, $t41);
do {
do {
$t42 = ($l23 > 0);
if ($t42) { break 1; }
$t43 = ($l23 !== -5764607523034234880);
if ($t43) { break 2; }
} while (false);
F179::run(($l10 + 48) & 0xFFFFFFFF);
$t44 = __loadI32($l0 + 4752);
$l18 = $t44;
$t45 = __loadI64($l10 + 64);
$l23 = $t45;
} while (false);
$t46 = __loadI328U($l0 + 5208);
$t47 = __loadF64($l18 + 848);
F558::run(($l10 + 3032) & 0xFFFFFFFF, $l21, $l20, $l24, ($l10 + 48) & 0xFFFFFFFF, $t46, $t47, 0);
do {
$t48 = ($l23 < 1);
if ($t48) { break 1; }
F61::run(($l10 + 48) & 0xFFFFFFFF);
} while (false);
$t49 = __loadI32($l0 + 4752);
$l3 = $t49;
do {
$t50 = __loadI64($l0 + 4760);
$l23 = $t50;
$t51 = __loadI64($l0 + 4768);
$l26 = $t51;
$t52 = __ltu64($l23, $l26);
if ($t52) { break 1; }
F180::run(($l10 + 8) & 0xFFFFFFFF, $l3, $l23, $l26, 896, 2015521325);
$t53 = __loadI32($l10 + 8);
$l3 = $t53;
$t54 = __loadI64($l10 + 16);
$l26 = $t54;
__storeI64($l0 + 4752, 0);
__storeI64($l0 + 4768, $l26);
__storeI32($l0 + 4752, $l3);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + (__mul32((($l23 & 0xFFFFFFFF)), 896))) & 0xFFFFFFFF, ($l10 + 3032) & 0xFFFFFFFF, 896);
__storeI64($l0 + 4760, __add64($l23, 1));
$t55 = __ltu64($l23, $l25);
if ($t55) { break 7; }
$t56 = __loadI32($l0 + 4752);
$l18 = $t56;
} while (false);
$l22 = __add64($l22, 1);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t57 = __loadF64((((((($l18 + $l19) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF) + 116400) & 0xFFFFFFFF));
$l4 = ($l4 + $t57) - $l13;
$l1 = ($l1 + 896) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l17 = ($l15 + $l11) & 0xFFFFFFFF;
} while (false);
$t58 = __loadI64($l0 + 4760);
$l22 = $l17;
$t59 = !__ltu64($l22, $t58);
if ($t59) { break 4; }
$t60 = __loadF64($l10 + 3960);
$l13 = $t60;
$t61 = __loadI32($l0 + 4752);
$l1 = ($t61 + (__mul32($l17, 896))) & 0xFFFFFFFF;
$t62 = __loadF64($l1 + 816);
$l14 = $t62;
$t63 = __loadF64($l1 + 840);
$l27 = $t63;
$l11 = 1;
do {
$t64 = F279::run($l16);
$t65 = $t64 & 1;
if ($t65) { break 1; }
$t66 = __loadI328U($l16 + 2854);
$t67 = $t66;
if ($t67) { break 1; }
$t68 = __loadF64($l16 + 2616);
$t69 = ($t68 < (0.999));
if ($t69) { break 1; }
$t70 = __loadI64((($l16 + 1832) & 0xFFFFFFFF));
$t71 = ($t70 !== 0);
if ($t71) { break 1; }
$l11 = 1;
$t72 = F756::run($l16);
$t73 = $t72 & 1;
if ($t73) { break 1; }
$t74 = __loadI328U($l16 + 2860);
$l11 = (int)(($t74 !== 0));
} while (false);
$t75 = __loadI328U($l10 + 4054);
$l18 = $t75;
$t76 = F782::run($l18);
$l3 = $t76;
do {
$t77 = $l11;
if ($t77) { break 1; }
$t78 = $l3 & 1;
if ($t78) { break 1; }
$t79 = __loadI328U($l16 + 2898);
$t80 = ($t79 === 2);
if ($t80) { break 1; }
$t81 = __loadI32($l0 + 5180);
$t82 = ($t81 > 127);
if ($t82) { break 1; }
do {
$t83 = __loadI64($l10 + 3992);
$t84 = ($t83 !== 0);
if ($t84) { break 1; }
$t85 = $l18 & 255;
if ($t85) { break 2; }
} while (false);
$l13 = ($l4 + $l13) - $l14;
$t86 = (((int)(($l13 >= (-0.5)))) === 0);
if ($t86) { break 1; }
$t87 = __loadF64($l10 + 3976);
$t88 = (((int)((($l13 + $t87) > ($l27 + (0.5))))) === 0);
if ($t88) { break 1; }
$l1 = ($l0 + 3464) & 0xFFFFFFFF;
$t89 = __loadI64($l0 + 4800);
__storeI64($l10 + 3008, $t89);
$t90 = __loadI64($l0 + 4808);
__storeI64($l10 + 3016, $t90);
$t91 = __loadI64($l0 + 4816);
$l23 = $t91;
__storeI64($l10 + 3024, $l23);
$t92 = __loadI32($l0 + 5168);
$l3 = $t92;
do {
do {
$t93 = ($l23 > 0);
if ($t93) { break 1; }
$t94 = ($l23 !== -5764607523034234880);
if ($t94) { break 2; }
} while (false);
F179::run(($l10 + 3008) & 0xFFFFFFFF);
} while (false);
$t95 = __loadF64($l0 + 5136);
$l4 = $t95;
$t96 = __loadF64($l0 + 5128);
$l14 = $t96;
$t97 = __loadF64($l0 + 5120);
$l27 = $t97;
$t98 = __loadF64($l0 + 5112);
$l28 = $t98;
$t99 = __loadI328U($l0 + 5206);
$l18 = $t99;
$t100 = __loadF64($l0 + 5144);
$l29 = $t100;
$t101 = __loadI32($l0 + 5176);
$l15 = $t101;
$t102 = __loadI328U($l0 + 5204);
$l19 = $t102;
$t103 = __loadI328U($l0 + 5205);
$l24 = $t103;
F365::run(($l10 + 72) & 0xFFFFFFFF, $l1, $l12);
__storeI328($l10 + 2924, 1);
$t104 = F168::run($l1, ($l10 + 72) & 0xFFFFFFFF);
$l1 = $t104;
__storeI32($l0 + 5168, $l17);
__storeI32($l10 + 4036, $l1);
$t105 = __loadI64($l0 + 4760);
$t106 = !__ltu64($l22, $t105);
if ($t106) { break 6; }
$t107 = __loadI32($l0 + 4752);
$l1 = ($t107 + (__mul32($l17, 896))) & 0xFFFFFFFF;
$t108 = __loadI64($l1 + 568);
__storeI64($l10 + 24, $t108);
$t109 = __loadI64($l1 + 576);
__storeI64($l10 + 32, $t109);
$t110 = __loadI64($l1 + 584);
$l22 = $t110;
__storeI64($l10 + 40, $l22);
do {
do {
$t111 = ($l22 > 0);
if ($t111) { break 1; }
$t112 = ($l22 !== -5764607523034234880);
if ($t112) { break 2; }
} while (false);
F179::run(($l10 + 24) & 0xFFFFFFFF);
} while (false);
$l1 = ($l0 + 4800) & 0xFFFFFFFF;
$l11 = ($l0 + 5120) & 0xFFFFFFFF;
do {
$t113 = __loadI64($l0 + 4816);
$t114 = ($t113 < 1);
if ($t114) { break 1; }
F61::run($l1);
} while (false);
$t115 = __loadI64($l10 + 40);
__storeI64($l1 + 16, $t115);
$t116 = __loadI64($l10 + 32);
__storeI64($l1 + 8, $t116);
$t117 = __loadI64($l10 + 24);
__storeI64($l1, $t117);
__storeI328($l0 + 5206, 0);
__storeI328($l0 + 5204, 1);
__storeI64($l11, 0);
__storeI64($l11 + 8, 0);
__storeI328($l0 + 5205, (int)(($l13 <= (0.5))));
__storeF64($l0 + 5112, (($l13 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l13))[1]) & 9223372036854775807))) ? (0.0) : $l13) : (0.0));
$t118 = __loadI32($l0 + 5180);
$l11 = ($t118 + 1) & 0xFFFFFFFF;
$t119 = ($l11 === 0);
if ($t119) { break 7; }
__storeI32($l0 + 5180, $l11);
F383::run($l0, ($l10 + 3952) & 0xFFFFFFFF, $l2, $l5, $l6, $l7, $l8, $l9);
$t120 = __loadI32($l0 + 5180);
$l11 = $t120;
$l17 = ($l11 + 4294967295) & 0xFFFFFFFF;
$t121 = ($l17 > $l11);
if ($t121) { break 8; }
__storeI32($l0 + 5168, $l3);
__storeI32($l0 + 5180, $l17);
do {
$t122 = __loadI64($l0 + 4816);
$t123 = ($t122 < 1);
if ($t123) { break 1; }
F61::run($l1);
} while (false);
__storeF64($l0 + 5112, $l28);
$t124 = __loadI64($l10 + 3024);
__storeI64($l1 + 16, $t124);
$t125 = __loadI64($l10 + 3016);
__storeI64($l1 + 8, $t125);
$t126 = __loadI64($l10 + 3008);
__storeI64($l1, $t126);
__storeI328($l0 + 5205, $l24);
__storeI328($l0 + 5204, $l19);
__storeI32($l0 + 5176, $l15);
__storeI328($l0 + 5206, $l18);
__storeF64($l0 + 5144, $l29);
__storeF64($l0 + 5120, $l27);
__storeF64($l0 + 5128, $l14);
__storeF64($l0 + 5136, $l4);
break 10;
} while (false);
$t127 = __loadF64($l1 + 808);
F360::run(($l10 + 3952) & 0xFFFFFFFF, $l2 + $t127, $l4, ($l0 + 4056) & 0xFFFFFFFF, ($l0 + 4728) & 0xFFFFFFFF);
F361::run($l0, ($l10 + 3952) & 0xFFFFFFFF, $l17);
$t128 = __loadI64($l0 + 4760);
$l23 = $t128;
$t129 = !__ltu64($l22, $l23);
if ($t129) { break 8; }
$t130 = __loadI32($l0 + 4752);
$l1 = $t130;
do {
$t131 = __loadI64($l0 + 4768);
$t132 = ($t131 !== 0);
if ($t132) { break 1; }
__storeI64($l10 + 4056, 0);
__storeI64($l10 + 4072, 0);
__storeI64($l10 + 4064, $l23);
__storeI32($l10 + 4056, $l1);
F363::run(($l10 + 4056) & 0xFFFFFFFF, $l23, $l23, 2015521325);
$t133 = __loadI32($l10 + 4056);
$l1 = $t133;
__storeI32($l0 + 4752, $l1);
$t134 = __loadI64($l10 + 4064);
__storeI64($l0 + 4760, $t134);
$t135 = __loadI64($l10 + 4072);
__storeI64($l0 + 4768, $t135);
} while (false);
F272::run(((($l1 + (__mul32($l17, 896))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l10 + 3952) & 0xFFFFFFFF);
break 9;
} while (false);
F41::run(1007760662, 123);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1007760662, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1007760662, 197);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1007760662, 222);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1007760662, 363);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1007760662, 400);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1007760662, 414);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1007760662, 491);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l10 + 4080) & 0xFFFFFFFF;
}
}
