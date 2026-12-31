<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F959 {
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
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l4 = ($__bloodpdfEngineG0 - 4288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __loadI64($l0 + 264);
$t1 = __loadI32($l1 + 84);
$l5 = $t1;
$l6 = $l5;
$t2 = !__ltu64($l6, $t0);
if ($t2) { break 1; }
do {
do {
$t3 = __loadI32($l0 + 256);
$l7 = ($t3 + (__mul32($l5, 2936))) & 0xFFFFFFFF;
$t4 = __loadI328U($l7 + 2852);
$t5 = $t4;
if ($t5) { break 1; }
$l8 = 2294967296;
break 2;
} while (false);
$t6 = __loadI32($l7 + 2800);
$l8 = $t6;
} while (false);
$l9 = ($l0 + 1360) & 0xFFFFFFFF;
$l10 = 0;
$l11 = 0;
do {
$t7 = __loadI64($l0 + 1512);
$t8 = !__ltu64($l2, $t7);
if ($t8) { break 1; }
$t9 = __loadI32($l0 + 1504);
$l12 = ($t9 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t10 = __loadI32($l12 + 20);
__storeI32($l1 + 80, $t10);
$l11 = 0;
$t11 = __loadI328U($l12 + 26);
$t12 = ($t11 !== 1);
if ($t12) { break 1; }
$t13 = __loadI32($l12 + 16);
$l11 = (int)(($t13 !== 0));
} while (false);
F189::run(($l4 + 456) & 0xFFFFFFFF, $l9, $l2);
$t14 = __loadI64($l4 + 472);
$l13 = $t14;
__storeI64($l4 + 3968, $l13);
$t15 = __loadI64($l4 + 464);
$l14 = $t15;
__storeI64($l4 + 3960, $l14);
$t16 = __loadI32($l4 + 460);
__storeI32($l4 + 3956, $t16);
$t17 = __loadI32($l4 + 456);
$l15 = $t17;
__storeI32($l4 + 3952, $l15);
do {
$t18 = __loadI328S($l7 + 2933);
$l12 = $t18;
$t19 = ($l12 === 0);
if ($t19) { break 1; }
$l10 = $l12;
$t20 = (__s32($l12) > __s32(0));
if ($t20) { break 1; }
do {
$l12 = (int)(($l13 < -6917529027641081856));
$t21 = ((($l12) ? ((__shru64($l13, 56)) & 31) : $l14) === 2);
if ($t21) { break 1; }
$l10 = 0;
break 2;
} while (false);
$l10 = 0;
$t22 = __loadI328U((($l12) ? (($l4 + 3952) & 0xFFFFFFFF) : $l15));
$t23 = ($t22 !== 104);
if ($t23) { break 1; }
$t24 = __loadI328U(((((($l13 < -6917529027641081856)) ? (($l4 + 3952) & 0xFFFFFFFF) : $l15) + 1) & 0xFFFFFFFF));
$l12 = $t24;
$l10 = ((((($l12 + 4294967247) & 0xFFFFFFFF) & 255) < 6)) ? (($l12 + 4294967248) & 0xFFFFFFFF) : 0;
} while (false);
do {
$t25 = __loadI64((($l7 + 2264) & 0xFFFFFFFF));
$l16 = $t25;
$l17 = (int)(($l16 === 0));
$t26 = ($l17 === 0);
if ($t26) { break 1; }
$l18 = 0;
$l19 = 0;
break 3;
} while (false);
$t27 = __loadI32($l7 + 2256);
$l20 = $t27;
$l18 = 0;
$l21 = 0;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t28 = ($l21 === $l16);
if ($t28) { break 3; }
$l22 = ($l20 + (__mul32((($l21 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t29 = __loadI64($l22 + 32);
$l23 = $t29;
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = __mul32((($l24 & 0xFFFFFFFF)), 112);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l23 === $l24);
if ($t30) { break 3; }
do {
do {
$t31 = __loadI32($l22 + 24);
$l25 = ($t31 + $l12) & 0xFFFFFFFF;
$t32 = __loadI328U($l25);
$t33 = $t32;
if ($t33) { break 1; }
$t34 = __loadI64((($l25 + 24) & 0xFFFFFFFF));
$l26 = $t34;
$t35 = __loadI64((($l25 + 16) & 0xFFFFFFFF));
$l27 = (int)(($l26 < -6917529027641081856));
$l26 = __add64((($l27) ? ((__shru64($l26, 56)) & 31) : $t35), -17);
$t36 = __ltu64(1, $l26);
if ($t36) { break 1; }
$l24 = __add64($l24, 1);
$t37 = ($l26 & 0xFFFFFFFF);
if ($t37 === 0) { break 2; } elseif ($t37 === 1) { break 4; } else { break 2; }
} while (false);
$l24 = __add64($l24, 1);
$l12 = ($l12 + 112) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t38 = __loadI32($l25 + 8);
$t39 = F20::run(($l27) ? (($l25 + 8) & 0xFFFFFFFF) : $t38, 272617, 17);
$l18 = ((int)(($t39 === 0))) | $l18;
continue 3;
} while (false);
$t40 = __loadI32($l25 + 8);
$t41 = F20::run(($l27) ? (($l25 + 8) & 0xFFFFFFFF) : $t40, 272655, 18);
$l19 = ((int)(($t41 === 0))) | $l19;
continue 2;
} while (false);
break;
}
$l21 = __add64($l21, 1);
continue 1;
}
} while (false);
F41::run(1183932733, 1);
throw new \RuntimeException('wasm trap: unreachable');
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
$t42 = __loadI64($l0 + 264);
$t43 = !__ltu64($l6, $t42);
if ($t43) { break 1; }
do {
$t44 = __loadI32($l0 + 256);
$l12 = ($t44 + (__mul32($l5, 2936))) & 0xFFFFFFFF;
$t45 = __loadI64((($l12 + 1192) & 0xFFFFFFFF));
$l24 = $t45;
$t46 = __loadI64((($l12 + 1184) & 0xFFFFFFFF));
$t47 = (((($l24 < -6917529027641081856)) ? ((__shru64($l24, 56)) & 31) : $t46) === 0);
if ($t47) { break 1; }
$t48 = F254::run($l1, ($l0 + 2808) & 0xFFFFFFFF);
} while (false);
do {
$t49 = ((int)(($l8 !== 2294967296))) | $l11;
if ($t49) { break 1; }
$t50 = $l10 & 255;
if ($t50) { break 1; }
$t51 = __loadI64($l3 + 16);
$l24 = $t51;
$t52 = __loadI64($l3 + 8);
$t53 = (($l16 | ((($l24 < -6917529027641081856)) ? ((__shru64($l24, 56)) & 31) : $t52)) !== 0);
if ($t53) { break 1; }
$t54 = ($l13 < 1);
if ($t54) { break 10; }
F61::run(($l4 + 3952) & 0xFFFFFFFF);
break 10;
} while (false);
do {
$t55 = ($l11 === 0);
if ($t55) { break 1; }
$l26 = 0;
__storeI64($l4 + 800, 0);
__storeI64($l4 + 792, 2);
__storeI32($l4 + 788, 0);
__storeI32($l4 + 784, 271830);
F157::run(($l4 + 3896) & 0xFFFFFFFF, $l9, $l2, ($l4 + 784) & 0xFFFFFFFF);
$t56 = __loadI328U($l4 + 3896);
$t57 = ($t56 === 0);
if ($t57) { break 3; }
$t58 = __loadI64($l4 + 3920);
__storeI64($l4 + 3944, $t58);
$t59 = __loadI64($l4 + 3912);
__storeI64($l4 + 3936, $t59);
$t60 = __loadI64($l4 + 3904);
__storeI64($l4 + 3928, $t60);
F59::run(($l4 + 432) & 0xFFFFFFFF, ($l4 + 3928) & 0xFFFFFFFF);
$t61 = __loadI64($l4 + 448);
$l24 = $t61;
__storeI64($l4 + 3888, $l24);
$t62 = __loadI64($l4 + 440);
$l26 = $t62;
__storeI64($l4 + 3880, $l26);
$t63 = __loadI64($l4 + 432);
__storeI64($l4 + 3872, $t63);
$t64 = __loadI64($l4 + 3944);
$t65 = ($t64 < 1);
if ($t65) { break 5; }
F61::run(($l4 + 3928) & 0xFFFFFFFF);
break 5;
} while (false);
$l26 = 0;
__storeI64($l4 + 3876, 0);
__storeI32($l4 + 3872, 309776);
__storeI64($l4 + 3884, 0);
__storeI32($l4 + 3892, 0);
$t66 = ($l13 < 1);
if ($t66) { break 3; }
F61::run(($l4 + 3952) & 0xFFFFFFFF);
break 3;
} while (false);
F41::run(1183932733, 116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l4 + 3876, 0);
__storeI32($l4 + 3872, 309776);
__storeI64($l4 + 3884, 0);
__storeI32($l4 + 3892, 0);
$l24 = 0;
break 2;
} while (false);
$l24 = 0;
break 2;
} while (false);
$l12 = 0;
do {
$l25 = (int)(($l13 < -6917529027641081856));
$t67 = ((($l25) ? ((__shru64($l13, 56)) & 31) : $l14) !== 1);
if ($t67) { break 1; }
$t68 = __loadI328U((($l25) ? (($l4 + 3952) & 0xFFFFFFFF) : $l15));
$l12 = (int)(($t68 === 97));
} while (false);
do {
$t69 = ($l13 < 1);
if ($t69) { break 1; }
F61::run(($l4 + 3952) & 0xFFFFFFFF);
} while (false);
$t70 = ($l12 === 0);
if ($t70) { break 1; }
__storeI64($l4 + 776, 0);
__storeI64($l4 + 768, 4);
__storeI32($l4 + 764, 0);
__storeI32($l4 + 760, 269604);
F157::run(($l4 + 3816) & 0xFFFFFFFF, $l9, $l2, ($l4 + 760) & 0xFFFFFFFF);
$t71 = __loadI328U($l4 + 3816);
$t72 = ($t71 === 0);
if ($t72) { break 2; }
$t73 = __loadI64($l4 + 3840);
__storeI64($l4 + 3864, $t73);
$t74 = __loadI64($l4 + 3832);
__storeI64($l4 + 3856, $t74);
$t75 = __loadI64($l4 + 3824);
__storeI64($l4 + 3848, $t75);
F59::run(($l4 + 408) & 0xFFFFFFFF, ($l4 + 3848) & 0xFFFFFFFF);
$t76 = __loadI64($l4 + 424);
__storeI64($l4 + 3808, $t76);
$t77 = __loadI64($l4 + 416);
__storeI64($l4 + 3800, $t77);
$t78 = __loadI64($l4 + 408);
__storeI64($l4 + 3792, $t78);
$t79 = __loadI64($l4 + 3864);
$t80 = ($t79 < 1);
if ($t80) { break 4; }
F61::run(($l4 + 3848) & 0xFFFFFFFF);
break 4;
} while (false);
$t81 = __loadI64($l3 + 16);
$l23 = $t81;
$t82 = __loadI64($l3 + 8);
$t83 = (((($l23 < -6917529027641081856)) ? ((__shru64($l23, 56)) & 31) : $t82) === 0);
if ($t83) { break 2; }
$t84 = __loadI64($l3 + 16);
$l23 = $t84;
__storeI64($l4 + 3808, $l23);
$t85 = __loadI64($l3 + 8);
__storeI64($l4 + 3800, $t85);
$t86 = __loadI64($l3);
__storeI64($l4 + 3792, $t86);
do {
$t87 = ($l23 > 0);
if ($t87) { break 1; }
$t88 = ($l23 !== -5764607523034234880);
if ($t88) { break 4; }
} while (false);
F179::run(($l4 + 3792) & 0xFFFFFFFF);
break 3;
} while (false);
$t89 = __loadI64($l3 + 16);
$l23 = $t89;
__storeI64($l4 + 3808, $l23);
$t90 = __loadI64($l3 + 8);
__storeI64($l4 + 3800, $t90);
$t91 = __loadI64($l3);
__storeI64($l4 + 3792, $t91);
do {
$t92 = ($l23 > 0);
if ($t92) { break 1; }
$t93 = ($l23 !== -5764607523034234880);
if ($t93) { break 3; }
} while (false);
F179::run(($l4 + 3792) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 3796, 0);
__storeI32($l4 + 3792, 309776);
__storeI64($l4 + 3804, 0);
__storeI32($l4 + 3812, 0);
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t94 = ($l8 !== 2294967296);
if ($t94) { break 1; }
$t95 = (((($l24 < -6917529027641081856)) ? ((__shru64($l24, 56)) & 31) : $l26) !== 0);
if ($t95) { break 1; }
$t96 = $l10 & 255;
if ($t96) { break 1; }
$t97 = __loadI64($l4 + 3808);
$l23 = $t97;
$t98 = __loadI64($l4 + 3800);
$t99 = (($l16 | ((($l23 < -6917529027641081856)) ? ((__shru64($l23, 56)) & 31) : $t98)) === 0);
if ($t99) { break 2; }
} while (false);
$l20 = ($l0 + 2808) & 0xFFFFFFFF;
$t100 = F254::run($l1, $l20);
$l23 = $t100;
$t101 = __loadI64($l0 + 2816);
$l21 = $t101;
$t102 = !__ltu64($l23, $l21);
if ($t102) { break 5; }
$t103 = __loadI32($l0 + 2808);
$l12 = $t103;
do {
$t104 = __loadI64($l0 + 2824);
$t105 = ($t104 !== 0);
if ($t105) { break 1; }
__storeI64($l4 + 4264, 0);
__storeI64($l4 + 4280, 0);
__storeI64($l4 + 4272, $l21);
__storeI32($l4 + 4264, $l12);
F255::run(($l4 + 4264) & 0xFFFFFFFF, $l21, $l21, 2367865467);
$t106 = __loadI32($l4 + 4264);
$l12 = $t106;
__storeI32($l20, $l12);
$t107 = __loadI64($l4 + 4272);
__storeI64($l20 + 8, $t107);
$t108 = __loadI64($l4 + 4280);
__storeI64($l20 + 16, $t108);
} while (false);
$l25 = ($l23 & 0xFFFFFFFF);
__storeI32((($l12 + (__mul32($l25, 672))) & 0xFFFFFFFF) + 640, $l8);
$t109 = (((int)((((($l24 < -6917529027641081856)) ? ((__shru64($l24, 56)) & 31) : $l26) === 0))) === 0);
if ($t109) { break 2; }
$t110 = ($l24 < 1);
if ($t110) { break 3; }
F61::run(($l4 + 3872) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t111 = ($l23 < 1);
if ($t111) { break 1; }
F61::run(($l4 + 3792) & 0xFFFFFFFF);
} while (false);
$t112 = ($l24 < 1);
if ($t112) { break 6; }
F61::run(($l4 + 3872) & 0xFFFFFFFF);
break 6;
} while (false);
$t113 = __loadI64($l0 + 2816);
$l24 = $t113;
$t114 = !__ltu64($l23, $l24);
if ($t114) { break 2; }
$t115 = __loadI32($l0 + 2808);
$l12 = $t115;
do {
$t116 = __loadI64($l0 + 2824);
$t117 = ($t116 !== 0);
if ($t117) { break 1; }
__storeI64($l4 + 4240, 0);
__storeI64($l4 + 4256, 0);
__storeI64($l4 + 4248, $l24);
__storeI32($l4 + 4240, $l12);
F255::run(($l4 + 4240) & 0xFFFFFFFF, $l24, $l24, 2367865467);
$t118 = __loadI32($l4 + 4240);
$l12 = $t118;
__storeI32($l20, $l12);
$t119 = __loadI64($l4 + 4248);
__storeI64($l20 + 8, $t119);
$t120 = __loadI64($l4 + 4256);
__storeI64($l20 + 16, $t120);
} while (false);
$l22 = ($l12 + (__mul32($l25, 672))) & 0xFFFFFFFF;
$l12 = ($l22 + 288) & 0xFFFFFFFF;
do {
$t121 = __loadI64($l22 + 304);
$t122 = ($t121 < 1);
if ($t122) { break 1; }
F61::run($l12);
} while (false);
$t123 = __loadI64($l4 + 3888);
__storeI64($l12 + 16, $t123);
$t124 = __loadI64($l4 + 3880);
__storeI64($l12 + 8, $t124);
$t125 = __loadI64($l4 + 3872);
__storeI64($l12, $t125);
} while (false);
do {
do {
do {
$t126 = __loadI64($l4 + 3808);
$l24 = $t126;
$t127 = __loadI64($l4 + 3800);
$t128 = (((($l24 < -6917529027641081856)) ? ((__shru64($l24, 56)) & 31) : $t127) === 0);
if ($t128) { break 1; }
$t129 = __loadI64($l0 + 2816);
$l24 = $t129;
$t130 = !__ltu64($l23, $l24);
if ($t130) { break 3; }
$t131 = __loadI32($l0 + 2808);
$l12 = $t131;
do {
$t132 = __loadI64($l0 + 2824);
$t133 = ($t132 !== 0);
if ($t133) { break 1; }
__storeI64($l4 + 4216, 0);
__storeI64($l4 + 4232, 0);
__storeI64($l4 + 4224, $l24);
__storeI32($l4 + 4216, $l12);
F255::run(($l4 + 4216) & 0xFFFFFFFF, $l24, $l24, 2367865467);
$t134 = __loadI32($l4 + 4216);
$l12 = $t134;
__storeI32($l20, $l12);
$t135 = __loadI64($l4 + 4224);
__storeI64($l20 + 8, $t135);
$t136 = __loadI64($l4 + 4232);
__storeI64($l20 + 16, $t136);
} while (false);
$l22 = ($l12 + (__mul32($l25, 672))) & 0xFFFFFFFF;
$l12 = ($l22 + 264) & 0xFFFFFFFF;
do {
$t137 = __loadI64($l22 + 280);
$t138 = ($t137 < 1);
if ($t138) { break 1; }
F61::run($l12);
} while (false);
$t139 = __loadI64($l4 + 3808);
__storeI64($l12 + 16, $t139);
$t140 = __loadI64($l4 + 3800);
__storeI64($l12 + 8, $t140);
$t141 = __loadI64($l4 + 3792);
__storeI64($l12, $t141);
break 2;
} while (false);
$t142 = ($l24 < 1);
if ($t142) { break 1; }
F61::run(($l4 + 3792) & 0xFFFFFFFF);
} while (false);
do {
do {
$t143 = $l17;
if ($t143) { break 1; }
F1190::run(($l4 + 384) & 0xFFFFFFFF, $l9, $l2);
__storeI32($l4 + 740, 0);
$t144 = __loadI64($l4 + 400);
__storeI64($l4 + 752, $t144);
$t145 = __loadI64($l4 + 392);
__storeI64($l4 + 744, $t145);
$t146 = __loadI32($l4 + 384);
__storeI32($l4 + 736, $t146);
F59::run(($l4 + 360) & 0xFFFFFFFF, ($l4 + 736) & 0xFFFFFFFF);
$t147 = __loadI64($l4 + 376);
$l24 = $t147;
$t148 = __loadI64($l4 + 368);
$l26 = $t148;
$t149 = __loadI32($l4 + 364);
$l22 = $t149;
$t150 = __loadI32($l4 + 360);
$l27 = $t150;
do {
$t151 = __loadI64($l4 + 752);
$t152 = ($t151 < 1);
if ($t152) { break 1; }
F61::run(($l4 + 736) & 0xFFFFFFFF);
} while (false);
$t153 = __loadI64($l0 + 2816);
$l21 = $t153;
$t154 = !__ltu64($l23, $l21);
if ($t154) { break 2; }
$t155 = __loadI32($l0 + 2808);
$l12 = $t155;
do {
$t156 = __loadI64($l0 + 2824);
$t157 = ($t156 !== 0);
if ($t157) { break 1; }
__storeI64($l4 + 4192, 0);
__storeI64($l4 + 4208, 0);
__storeI64($l4 + 4200, $l21);
__storeI32($l4 + 4192, $l12);
F255::run(($l4 + 4192) & 0xFFFFFFFF, $l21, $l21, 2367865467);
$t158 = __loadI32($l4 + 4192);
$l12 = $t158;
__storeI32($l20, $l12);
$t159 = __loadI64($l4 + 4200);
__storeI64($l20 + 8, $t159);
$t160 = __loadI64($l4 + 4208);
__storeI64($l20 + 16, $t160);
} while (false);
do {
$l12 = ($l12 + (__mul32($l25, 672))) & 0xFFFFFFFF;
$t161 = __loadI64($l12 + 400);
$t162 = ($t161 < 1);
if ($t162) { break 1; }
F61::run(($l12 + 384) & 0xFFFFFFFF);
} while (false);
__storeI64($l12 + 400, $l24);
__storeI64($l12 + 392, $l26);
__storeI32($l12 + 388, $l22);
__storeI32($l12 + 384, $l27);
} while (false);
do {
do {
$t163 = (($l19 & 1) === 0);
if ($t163) { break 1; }
F1943::run(($l4 + 336) & 0xFFFFFFFF, $l0, $l2, 1);
$t164 = __loadI64($l0 + 2816);
$l21 = $t164;
$t165 = !__ltu64($l23, $l21);
if ($t165) { break 2; }
$t166 = __loadI32($l0 + 2808);
$l12 = $t166;
$t167 = __loadI64($l4 + 352);
$l24 = $t167;
$t168 = __loadI64($l4 + 344);
$l26 = $t168;
$t169 = __loadI32($l4 + 340);
$l22 = $t169;
$t170 = __loadI32($l4 + 336);
$l27 = $t170;
do {
$t171 = __loadI64($l0 + 2824);
$t172 = ($t171 !== 0);
if ($t172) { break 1; }
__storeI64($l4 + 4168, 0);
__storeI64($l4 + 4184, 0);
__storeI64($l4 + 4176, $l21);
__storeI32($l4 + 4168, $l12);
F255::run(($l4 + 4168) & 0xFFFFFFFF, $l21, $l21, 2367865467);
$t173 = __loadI32($l4 + 4168);
$l12 = $t173;
__storeI32($l20, $l12);
$t174 = __loadI64($l4 + 4176);
__storeI64($l20 + 8, $t174);
$t175 = __loadI64($l4 + 4184);
__storeI64($l20 + 16, $t175);
} while (false);
do {
$l12 = ($l12 + (__mul32($l25, 672))) & 0xFFFFFFFF;
$t176 = __loadI64($l12 + 424);
$t177 = ($t176 < 1);
if ($t177) { break 1; }
F61::run(($l12 + 408) & 0xFFFFFFFF);
} while (false);
__storeI64($l12 + 424, $l24);
__storeI64($l12 + 416, $l26);
__storeI32($l12 + 412, $l22);
__storeI32($l12 + 408, $l27);
} while (false);
do {
do {
$t178 = (($l18 & 1) === 0);
if ($t178) { break 1; }
F1943::run(($l4 + 312) & 0xFFFFFFFF, $l0, $l2, 0);
$t179 = __loadI64($l0 + 2816);
$l21 = $t179;
$t180 = !__ltu64($l23, $l21);
if ($t180) { break 2; }
$t181 = __loadI32($l0 + 2808);
$l12 = $t181;
$t182 = __loadI64($l4 + 328);
$l24 = $t182;
$t183 = __loadI64($l4 + 320);
$l26 = $t183;
$t184 = __loadI32($l4 + 316);
$l22 = $t184;
$t185 = __loadI32($l4 + 312);
$l27 = $t185;
do {
$t186 = __loadI64($l0 + 2824);
$t187 = ($t186 !== 0);
if ($t187) { break 1; }
__storeI64($l4 + 4144, 0);
__storeI64($l4 + 4160, 0);
__storeI64($l4 + 4152, $l21);
__storeI32($l4 + 4144, $l12);
F255::run(($l4 + 4144) & 0xFFFFFFFF, $l21, $l21, 2367865467);
$t188 = __loadI32($l4 + 4144);
$l12 = $t188;
__storeI32($l20, $l12);
$t189 = __loadI64($l4 + 4152);
__storeI64($l20 + 8, $t189);
$t190 = __loadI64($l4 + 4160);
__storeI64($l20 + 16, $t190);
} while (false);
do {
$l12 = ($l12 + (__mul32($l25, 672))) & 0xFFFFFFFF;
$t191 = __loadI64($l12 + 448);
$t192 = ($t191 < 1);
if ($t192) { break 1; }
F61::run(($l12 + 432) & 0xFFFFFFFF);
} while (false);
__storeI64($l12 + 448, $l24);
__storeI64($l12 + 440, $l26);
__storeI32($l12 + 436, $l22);
__storeI32($l12 + 432, $l27);
} while (false);
$t193 = (($l10 & 255) === 0);
if ($t193) { break 8; }
do {
$t194 = __loadI64($l0 + 2816);
$l24 = $t194;
$t195 = !__ltu64($l23, $l24);
if ($t195) { break 1; }
$t196 = __loadI32($l0 + 2808);
$l12 = $t196;
do {
$t197 = __loadI64($l0 + 2824);
$t198 = ($t197 !== 0);
if ($t198) { break 1; }
__storeI64($l4 + 4120, 0);
__storeI64($l4 + 4136, 0);
__storeI64($l4 + 4128, $l24);
__storeI32($l4 + 4120, $l12);
F255::run(($l4 + 4120) & 0xFFFFFFFF, $l24, $l24, 2367865467);
$t199 = __loadI32($l4 + 4120);
$l12 = $t199;
__storeI32($l20, $l12);
$t200 = __loadI64($l4 + 4128);
__storeI64($l20 + 8, $t200);
$t201 = __loadI64($l4 + 4136);
__storeI64($l20 + 16, $t201);
} while (false);
__storeI328((($l12 + (__mul32($l25, 672))) & 0xFFFFFFFF) + 669, $l10);
F1190::run(($l4 + 288) & 0xFFFFFFFF, $l9, $l2);
__storeI32($l4 + 716, 0);
$t202 = __loadI64($l4 + 304);
__storeI64($l4 + 728, $t202);
$t203 = __loadI64($l4 + 296);
__storeI64($l4 + 720, $t203);
$t204 = __loadI32($l4 + 288);
__storeI32($l4 + 712, $t204);
F59::run(($l4 + 264) & 0xFFFFFFFF, ($l4 + 712) & 0xFFFFFFFF);
$t205 = __loadI64($l4 + 280);
$l26 = $t205;
$t206 = __loadI64($l4 + 272);
$l21 = $t206;
$t207 = __loadI32($l4 + 268);
$l22 = $t207;
$t208 = __loadI32($l4 + 264);
$l27 = $t208;
do {
$t209 = __loadI64($l4 + 728);
$t210 = ($t209 < 1);
if ($t210) { break 1; }
F61::run(($l4 + 712) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3784, $l26);
__storeI64($l4 + 3776, $l21);
__storeI32($l4 + 3772, $l22);
__storeI32($l4 + 3768, $l27);
$t211 = __loadI64((($l7 + 2504) & 0xFFFFFFFF));
$t212 = ($t211 === 0);
if ($t212) { break 8; }
$t213 = __loadI64($l7 + 2512);
__storeI64($l4 + 704, $t213);
$t214 = __loadI64($l7 + 2504);
__storeI64($l4 + 696, $t214);
$t215 = __loadI64($l7 + 2496);
__storeI64($l4 + 688, $t215);
F1926::run(($l4 + 688) & 0xFFFFFFFF);
$t216 = __loadI64($l4 + 704);
$l28 = $t216;
$t217 = __loadI64($l4 + 696);
$l29 = $t217;
$t218 = __loadI32($l4 + 688);
$l3 = $t218;
__copy($__bloodpdfEngineM, ($l4 + 832) & 0xFFFFFFFF, $l7, 2936);
F167::run(($l4 + 832) & 0xFFFFFFFF);
__storeI64($l4 + 812, 0);
$l27 = 309776;
__storeI32($l4 + 808, 309776);
__storeI64($l4 + 820, 0);
__storeI32($l4 + 828, 0);
$l30 = (($l4 + 4096) & 0xFFFFFFFF);
$l31 = (($l4 + 4072) & 0xFFFFFFFF);
$l32 = (($l4 + 4048) & 0xFFFFFFFF);
$l33 = (($l4 + 4000) & 0xFFFFFFFF);
$l34 = (($l4 + 4024) & 0xFFFFFFFF);
$l26 = $l29;
$l12 = $l3;
$l35 = 0;
$l36 = 0;
$l21 = 0;
$l24 = 0;
$l16 = 0;
$l13 = 0;
$l18 = 0;
$l14 = 0;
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
$t219 = ($l26 === 0);
if ($t219) { break 1; }
$t220 = __loadI328U($l12);
$t221 = $t220;
if ($t221) { break 8; }
$t222 = __loadI64((($l12 + 24) & 0xFFFFFFFF));
$l6 = $t222;
$t223 = __loadI64((($l12 + 16) & 0xFFFFFFFF));
$l22 = (int)(($l6 < -6917529027641081856));
$l6 = ($l22) ? ((__shru64($l6, 56)) & 31) : $t223;
$l37 = __add64($l6, -17);
$t224 = !__ltu64(1, $l37);
if ($t224) { break 2; }
$t225 = ($l6 !== 11);
if ($t225) { break 6; }
$l19 = ($l12 + 8) & 0xFFFFFFFF;
$t226 = __loadI32($l19);
$t227 = F20::run(($l22) ? $l19 : $t226, 272580, 11);
$t228 = $t227;
if ($t228) { break 8; }
$t229 = __loadI64($l4 + 3784);
$l6 = $t229;
$t230 = __loadI64($l4 + 3776);
$l22 = (int)(($l6 < -6917529027641081856));
$l6 = ($l22) ? ((__shru64($l6, 56)) & 31) : $t230;
$t231 = ($l6 === 0);
if ($t231) { break 13; }
$t232 = __loadI32($l4 + 3768);
$l22 = ($l22) ? (($l4 + 3768) & 0xFFFFFFFF) : $t232;
$t233 = ($l27 === 0);
if ($t233) { break 3; }
$t234 = ($l35 < 1);
if ($t234) { break 3; }
$t235 = __ltu64($l35, $l21);
if ($t235) { break 3; }
$t236 = __ltu64((__sub64($l35, $l21)), $l6);
if ($t236) { break 3; }
do {
$l19 = ($l6 & 0xFFFFFFFF);
$t237 = ($l19 === 0);
if ($t237) { break 1; }
__copy($__bloodpdfEngineM, ($l27 + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l22, $l19);
} while (false);
$l21 = __add64($l21, $l6);
__storeI64($l4 + 816, $l21);
break 11;
} while (false);
F918::run(($l4 + 832) & 0xFFFFFFFF);
F1134::run($l3, $l29, $l28);
do {
$t238 = __loadI64($l4 + 3784);
$t239 = ($t238 < 1);
if ($t239) { break 1; }
F61::run(($l4 + 3768) & 0xFFFFFFFF);
} while (false);
F59::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 808) & 0xFFFFFFFF);
$t240 = __loadI64($l4 + 24);
$l26 = $t240;
$t241 = __loadI64($l4 + 16);
$l21 = $t241;
$t242 = __loadI32($l4 + 12);
$l22 = $t242;
$t243 = __loadI32($l4 + 8);
$l27 = $t243;
$t244 = ($l24 < 1);
if ($t244) { break 21; }
F61::run(($l4 + 808) & 0xFFFFFFFF);
break 21;
} while (false);
$t245 = ($l37 & 0xFFFFFFFF);
if ($t245 === 0) { break 3; } elseif ($t245 === 1) { break 2; } else { break 3; }
} while (false);
__storeI64($l4 + 4112, $l35);
__storeI64($l4 + 4104, $l21);
__storeI32($l4 + 4100, $l18);
__storeI32($l4 + 4096, $l27);
F265::run(($l4 + 96) & 0xFFFFFFFF, $l30, $l22, $l6, 2367865467);
$t246 = __loadI64($l4 + 112);
$l35 = $t246;
__storeI64($l4 + 824, $l35);
$t247 = __loadI64($l4 + 104);
$l21 = $t247;
__storeI64($l4 + 816, $l21);
$t248 = __loadI32($l4 + 100);
$l18 = $t248;
__storeI32($l4 + 812, $l18);
$t249 = __loadI32($l4 + 96);
$l27 = $t249;
__storeI32($l4 + 808, $l27);
break 8;
} while (false);
$l19 = ($l12 + 8) & 0xFFFFFFFF;
$t250 = __loadI32($l19);
$t251 = F20::run(($l22) ? $l19 : $t250, 272655, 18);
$t252 = $t251;
if ($t252) { break 4; }
F1943::run(($l4 + 144) & 0xFFFFFFFF, $l0, $l2, 1);
$t253 = __loadI64($l4 + 160);
$l24 = $t253;
__storeI64($l4 + 680, $l24);
$t254 = __loadI64($l4 + 152);
$l16 = $t254;
__storeI64($l4 + 672, $l16);
$t255 = __loadI32($l4 + 148);
$l19 = $t255;
__storeI32($l4 + 668, $l19);
$t256 = __loadI32($l4 + 144);
$l22 = $t256;
__storeI32($l4 + 664, $l22);
do {
$t257 = ((int)(($l36 !== (PHP_INT_MIN)))) & ((int)((($l36 | $l21) !== 0)));
if ($t257) { break 1; }
$t258 = __ltu64(-6917529027641081857, $l24);
if ($t258) { break 1; }
__storeI64($l4 + 824, $l24);
__storeI64($l4 + 816, $l16);
__storeI32($l4 + 812, $l19);
__storeI32($l4 + 808, $l22);
$l35 = $l24;
$l27 = $l22;
$l36 = $l24;
$l21 = $l16;
$l13 = $l16;
$l18 = $l19;
$l14 = $l16;
break 10;
} while (false);
do {
$l19 = (int)(($l24 < -6917529027641081856));
$l16 = ($l19) ? ((__shru64($l24, 56)) & 31) : $l16;
$t259 = ($l16 === 0);
if ($t259) { break 1; }
$l22 = ($l19) ? (($l4 + 664) & 0xFFFFFFFF) : $l22;
do {
$t260 = __ltu64($l36, $l21);
if ($t260) { break 1; }
$t261 = __ltu64((__sub64($l36, $l21)), $l16);
if ($t261) { break 1; }
$t262 = ($l36 < 1);
if ($t262) { break 1; }
$t263 = ($l27 === 0);
if ($t263) { break 1; }
do {
$l19 = ($l16 & 0xFFFFFFFF);
$t264 = ($l19 === 0);
if ($t264) { break 1; }
__copy($__bloodpdfEngineM, ($l27 + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l22, $l19);
} while (false);
$l21 = __add64($l21, $l16);
__storeI64($l4 + 816, $l21);
break 2;
} while (false);
__storeI64($l4 + 4088, $l36);
__storeI64($l4 + 4080, $l21);
__storeI32($l4 + 4076, $l18);
__storeI32($l4 + 4072, $l27);
F265::run(($l4 + 120) & 0xFFFFFFFF, $l31, $l22, $l16, 2367865467);
$t265 = __loadI64($l4 + 136);
$l35 = $t265;
__storeI64($l4 + 824, $l35);
$t266 = __loadI64($l4 + 128);
$l21 = $t266;
__storeI64($l4 + 816, $l21);
$t267 = __loadI32($l4 + 124);
$l18 = $t267;
__storeI32($l4 + 812, $l18);
$t268 = __loadI32($l4 + 120);
$l27 = $t268;
__storeI32($l4 + 808, $l27);
$l36 = $l35;
} while (false);
$t269 = ($l24 < 1);
if ($t269) { break 6; }
$t270 = __loadI64($l4 + 680);
$t271 = ($t270 < 1);
if ($t271) { break 6; }
F61::run(($l4 + 664) & 0xFFFFFFFF);
break 6;
} while (false);
$l19 = ($l12 + 8) & 0xFFFFFFFF;
$t272 = __loadI32($l19);
$t273 = F20::run(($l22) ? $l19 : $t272, 272617, 17);
$t274 = $t273;
if ($t274) { break 3; }
F1943::run(($l4 + 192) & 0xFFFFFFFF, $l0, $l2, 0);
$t275 = __loadI64($l4 + 208);
$l6 = $t275;
__storeI64($l4 + 656, $l6);
$t276 = __loadI64($l4 + 200);
$l13 = $t276;
__storeI64($l4 + 648, $l13);
$t277 = __loadI32($l4 + 196);
$l19 = $t277;
__storeI32($l4 + 644, $l19);
$t278 = __loadI32($l4 + 192);
$l22 = $t278;
__storeI32($l4 + 640, $l22);
do {
$t279 = ((int)(($l24 !== (PHP_INT_MIN)))) & ((int)((($l24 | $l16) !== 0)));
if ($t279) { break 1; }
$t280 = __ltu64(-6917529027641081857, $l6);
if ($t280) { break 1; }
__storeI64($l4 + 824, $l6);
__storeI64($l4 + 816, $l13);
__storeI32($l4 + 812, $l19);
__storeI32($l4 + 808, $l22);
$l35 = $l6;
$l27 = $l22;
$l36 = $l6;
$l21 = $l13;
$l24 = $l6;
$l16 = $l13;
$l18 = $l19;
break 3;
} while (false);
do {
$l19 = (int)(($l6 < -6917529027641081856));
$l13 = ($l19) ? ((__shru64($l6, 56)) & 31) : $l13;
$t281 = ($l13 === 0);
if ($t281) { break 1; }
$l22 = ($l19) ? (($l4 + 640) & 0xFFFFFFFF) : $l22;
do {
do {
$t282 = __ltu64($l24, $l16);
if ($t282) { break 1; }
$t283 = __ltu64((__sub64($l24, $l16)), $l13);
if ($t283) { break 1; }
$t284 = ($l24 < 1);
if ($t284) { break 1; }
$t285 = ($l27 === 0);
if ($t285) { break 1; }
do {
$l19 = ($l13 & 0xFFFFFFFF);
$t286 = ($l19 === 0);
if ($t286) { break 1; }
__copy($__bloodpdfEngineM, ($l27 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l22, $l19);
} while (false);
$l21 = __add64($l16, $l13);
__storeI64($l4 + 816, $l21);
break 2;
} while (false);
__storeI64($l4 + 4064, $l24);
__storeI64($l4 + 4056, $l16);
__storeI32($l4 + 4052, $l18);
__storeI32($l4 + 4048, $l27);
F265::run(($l4 + 168) & 0xFFFFFFFF, $l32, $l22, $l13, 2367865467);
$t287 = __loadI64($l4 + 184);
$l35 = $t287;
__storeI64($l4 + 824, $l35);
$t288 = __loadI64($l4 + 176);
$l21 = $t288;
__storeI64($l4 + 816, $l21);
$t289 = __loadI32($l4 + 172);
$l18 = $t289;
__storeI32($l4 + 812, $l18);
$t290 = __loadI32($l4 + 168);
$l27 = $t290;
__storeI32($l4 + 808, $l27);
$l36 = $l35;
$l24 = $l35;
} while (false);
$l16 = $l21;
} while (false);
$t291 = ($l6 < 1);
if ($t291) { break 4; }
$t292 = __loadI64($l4 + 656);
$t293 = ($t292 < 1);
if ($t293) { break 4; }
F61::run(($l4 + 640) & 0xFFFFFFFF);
break 4;
} while (false);
$t294 = ($l6 !== 24);
if ($t294) { break 2; }
$l19 = ($l12 + 8) & 0xFFFFFFFF;
$t295 = __loadI32($l19);
$t296 = F20::run(($l22) ? $l19 : $t295, 272592, 24);
$t297 = $t296;
if ($t297) { break 2; }
F875::run(($l4 + 240) & 0xFFFFFFFF, ($l4 + 3768) & 0xFFFFFFFF);
$t298 = __loadI64($l4 + 256);
$l6 = $t298;
__storeI64($l4 + 632, $l6);
$t299 = __loadI64($l4 + 248);
$l14 = $t299;
__storeI64($l4 + 624, $l14);
$t300 = __loadI32($l4 + 244);
$l19 = $t300;
__storeI32($l4 + 620, $l19);
$t301 = __loadI32($l4 + 240);
$l22 = $t301;
__storeI32($l4 + 616, $l22);
do {
$t302 = ((int)(($l24 !== (PHP_INT_MIN)))) & ((int)((($l24 | $l13) !== 0)));
if ($t302) { break 1; }
$t303 = __ltu64(-6917529027641081857, $l6);
if ($t303) { break 1; }
__storeI64($l4 + 824, $l6);
__storeI64($l4 + 816, $l14);
__storeI32($l4 + 812, $l19);
__storeI32($l4 + 808, $l22);
$l35 = $l6;
$l27 = $l22;
$l36 = $l6;
$l21 = $l14;
$l24 = $l6;
$l16 = $l14;
$l13 = $l14;
$l18 = $l19;
break 8;
} while (false);
do {
$l19 = (int)(($l6 < -6917529027641081856));
$l14 = ($l19) ? ((__shru64($l6, 56)) & 31) : $l14;
$t304 = ($l14 === 0);
if ($t304) { break 1; }
$l22 = ($l19) ? (($l4 + 616) & 0xFFFFFFFF) : $l22;
do {
do {
$t305 = __ltu64($l24, $l13);
if ($t305) { break 1; }
$t306 = __ltu64((__sub64($l24, $l13)), $l14);
if ($t306) { break 1; }
$t307 = ($l24 < 1);
if ($t307) { break 1; }
$t308 = ($l27 === 0);
if ($t308) { break 1; }
do {
$l19 = ($l14 & 0xFFFFFFFF);
$t309 = ($l19 === 0);
if ($t309) { break 1; }
__copy($__bloodpdfEngineM, ($l27 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l22, $l19);
} while (false);
$l21 = __add64($l13, $l14);
__storeI64($l4 + 816, $l21);
break 2;
} while (false);
__storeI64($l4 + 4016, $l24);
__storeI64($l4 + 4008, $l13);
__storeI32($l4 + 4004, $l18);
__storeI32($l4 + 4000, $l27);
F265::run(($l4 + 216) & 0xFFFFFFFF, $l33, $l22, $l14, 2367865467);
$t310 = __loadI64($l4 + 232);
$l35 = $t310;
__storeI64($l4 + 824, $l35);
$t311 = __loadI64($l4 + 224);
$l21 = $t311;
__storeI64($l4 + 816, $l21);
$t312 = __loadI32($l4 + 220);
$l18 = $t312;
__storeI32($l4 + 812, $l18);
$t313 = __loadI32($l4 + 216);
$l27 = $t313;
__storeI32($l4 + 808, $l27);
$l36 = $l35;
$l24 = $l35;
} while (false);
$l16 = $l21;
$l13 = $l21;
} while (false);
$t314 = ($l6 < 1);
if ($t314) { break 1; }
$t315 = __loadI64($l4 + 632);
$t316 = ($t315 < 1);
if ($t316) { break 1; }
F61::run(($l4 + 616) & 0xFFFFFFFF);
} while (false);
$l14 = $l13;
break 6;
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 504) & 0xFFFFFFFF, $l12, 112);
F1115::run(($l4 + 504) & 0xFFFFFFFF);
F68::run(($l4 + 80) & 0xFFFFFFFF, 0, 0, 0, 112, 2367865467);
$t317 = __loadI64($l4 + 88);
$l6 = $t317;
$t318 = __loadI32($l4 + 80);
$l22 = $t318;
__copy($__bloodpdfEngineM, $l22, ($l4 + 504) & 0xFFFFFFFF, 112);
F147::run(($l4 + 56) & 0xFFFFFFFF, $l0, ($l4 + 832) & 0xFFFFFFFF, $l22, 1, $l2);
$t319 = __loadI64($l4 + 72);
__storeI64($l4 + 496, $t319);
$t320 = __loadI64($l4 + 64);
__storeI64($l4 + 488, $t320);
$t321 = __loadI64($l4 + 56);
__storeI64($l4 + 480, $t321);
F1134::run($l22, 1, $l6);
$t322 = __loadI64($l4 + 496);
$l6 = $t322;
do {
$t323 = ((int)(($l24 !== (PHP_INT_MIN)))) & ((int)((($l24 | $l14) !== 0)));
if ($t323) { break 1; }
$t324 = __ltu64(-6917529027641081857, $l6);
if ($t324) { break 1; }
__storeI64($l4 + 824, $l6);
$t325 = __loadI64($l4 + 488);
$l21 = $t325;
__storeI64($l4 + 816, $l21);
$t326 = __loadI32($l4 + 484);
$l18 = $t326;
__storeI32($l4 + 812, $l18);
$t327 = __loadI32($l4 + 480);
$l27 = $t327;
__storeI32($l4 + 808, $l27);
$l35 = $l6;
$l36 = $l6;
$l24 = $l6;
break 5;
} while (false);
do {
$t328 = __loadI64($l4 + 488);
$l22 = (int)(($l6 < -6917529027641081856));
$l37 = ($l22) ? ((__shru64($l6, 56)) & 31) : $t328;
$t329 = ($l37 === 0);
if ($t329) { break 1; }
$t330 = __loadI32($l4 + 480);
$l22 = ($l22) ? (($l4 + 480) & 0xFFFFFFFF) : $t330;
do {
do {
$t331 = __ltu64($l24, $l14);
if ($t331) { break 1; }
$t332 = __ltu64((__sub64($l24, $l14)), $l37);
if ($t332) { break 1; }
$t333 = ($l24 < 1);
if ($t333) { break 1; }
$t334 = ($l27 === 0);
if ($t334) { break 1; }
do {
$l19 = ($l37 & 0xFFFFFFFF);
$t335 = ($l19 === 0);
if ($t335) { break 1; }
__copy($__bloodpdfEngineM, ($l27 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l22, $l19);
} while (false);
$l21 = __add64($l37, $l14);
__storeI64($l4 + 816, $l21);
break 2;
} while (false);
__storeI64($l4 + 4040, $l24);
__storeI64($l4 + 4032, $l14);
__storeI32($l4 + 4028, $l18);
__storeI32($l4 + 4024, $l27);
F265::run(($l4 + 32) & 0xFFFFFFFF, $l34, $l22, $l37, 2367865467);
$t336 = __loadI64($l4 + 48);
$l35 = $t336;
__storeI64($l4 + 824, $l35);
$t337 = __loadI64($l4 + 40);
$l21 = $t337;
__storeI64($l4 + 816, $l21);
$t338 = __loadI32($l4 + 36);
$l18 = $t338;
__storeI32($l4 + 812, $l18);
$t339 = __loadI32($l4 + 32);
$l27 = $t339;
__storeI32($l4 + 808, $l27);
$l36 = $l35;
$l24 = $l35;
} while (false);
$l16 = $l21;
$l13 = $l21;
$l14 = $l21;
} while (false);
$t340 = ($l6 < 1);
if ($t340) { break 5; }
$t341 = __loadI64($l4 + 496);
$t342 = ($t341 < 1);
if ($t342) { break 5; }
F61::run(($l4 + 480) & 0xFFFFFFFF);
break 5;
} while (false);
$l13 = $l16;
$l14 = $l16;
break 4;
} while (false);
$l24 = $l36;
break 2;
} while (false);
$l36 = $l35;
$l24 = $l35;
} while (false);
$l16 = $l21;
$l13 = $l21;
$l14 = $l21;
} while (false);
$l26 = __add64($l26, -1);
$l12 = ($l12 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(1183932733, 292);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1183932733, 276);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1183932733, 263);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1183932733, 249);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1183932733, 239);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1183932733, 227);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1183932733, 216);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t343 = __loadI64($l0 + 2816);
$l24 = $t343;
$t344 = !__ltu64($l23, $l24);
if ($t344) { break 1; }
$t345 = __loadI32($l0 + 2808);
$l12 = $t345;
do {
$t346 = __loadI64($l0 + 2824);
$t347 = ($t346 !== 0);
if ($t347) { break 1; }
__storeI64($l4 + 3976, 0);
__storeI64($l4 + 3992, 0);
__storeI64($l4 + 3984, $l24);
__storeI32($l4 + 3976, $l12);
F255::run(($l4 + 3976) & 0xFFFFFFFF, $l24, $l24, 2367865467);
$t348 = __loadI32($l4 + 3976);
$l12 = $t348;
__storeI32($l20, $l12);
$t349 = __loadI64($l4 + 3984);
__storeI64($l20 + 8, $t349);
$t350 = __loadI64($l4 + 3992);
__storeI64($l20 + 16, $t350);
} while (false);
do {
$l25 = __mul32($l25, 672);
$l12 = ($l12 + $l25) & 0xFFFFFFFF;
$t351 = __loadI64($l12 + 376);
$t352 = ($t351 < 1);
if ($t352) { break 1; }
F61::run(($l12 + 360) & 0xFFFFFFFF);
} while (false);
__storeI64($l12 + 376, $l26);
__storeI64($l12 + 368, $l21);
__storeI32($l12 + 364, $l22);
__storeI32($l12 + 360, $l27);
$t353 = __loadI32($l20);
$t354 = __loadI328U($l7 + 2931);
__storeI328((($t353 + $l25) & 0xFFFFFFFF) + 668, $t354);
break 2;
} while (false);
F41::run(1183932733, 398);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 4288) & 0xFFFFFFFF;
}
}
