<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F398 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l19 = ($__bloodpdfEngineG0 - 18192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l19;
__fill($__bloodpdfEngineM, ($l19 + 2640) & 0xFFFFFFFF, 0, 1736);
$t0 = __loadI32($l7);
$t1 = __loadI64($l7 + 8);
$l20 = $t1;
$l21 = (($l20 === 0)) ? 1298624 : $t0;
$t2 = __loadI32($l17);
$l22 = $t2;
$t3 = __loadI64($l17 + 8);
$l23 = $t3;
$l24 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t4 = ($l23 !== $l24);
if ($t4) { break 1; }
$l24 = $l23;
break 3;
} while (false);
__copy($__bloodpdfEngineM, ($l19 + 184) & 0xFFFFFFFF, $l22, 104);
F332::run(($l19 + 184) & 0xFFFFFFFF);
F75::run(($l19 + 64) & 0xFFFFFFFF, 0, 0, 0, 104, 3306154057);
$t5 = __loadI64($l19 + 72);
$l25 = $t5;
$t6 = __loadI32($l19 + 64);
$l26 = $t6;
__copy($__bloodpdfEngineM, $l26, ($l19 + 184) & 0xFFFFFFFF, 104);
$t7 = F399::run($l26, 1, $l4, $l21, $l20, 0);
$l27 = $t7;
F154::run($l26, 1, $l25);
$l22 = ($l22 + 136) & 0xFFFFFFFF;
$l24 = __add64($l24, 1);
$t8 = (($l27 & 1) === 0);
if ($t8) { continue 1; }
break;
}
$l24 = __add64($l24, -1);
} while (false);
__copy($__bloodpdfEngineM, ($l19 + 80) & 0xFFFFFFFF, $l1, 104);
$l26 = 1;
do {
$t9 = F400::run(($l9 + 168) & 0xFFFFFFFF);
$t10 = $t9 & 1;
if ($t10) { break 1; }
$t11 = F400::run(($l9 + 192) & 0xFFFFFFFF);
$l26 = ((int)(__ltu64($l24, $l23))) | $t11;
} while (false);
$l22 = 0;
__fill($__bloodpdfEngineM, ($l19 + 12144) & 0xFFFFFFFF, 0, 6048);
do {
$t12 = __loadI64($l4 + 264);
$t13 = __loadI32($l19 + 164);
$l27 = $t13;
$t14 = !__ltu64($l27, $t12);
if ($t14) { break 1; }
$t15 = __loadI32($l4 + 256);
$t16 = __loadI328U((((($t15 + (__mul32($l27, 3128))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$l22 = $t16;
} while (false);
$t17 = __loadI32($l19 + 172);
F401::run(($l19 + 4424) & 0xFFFFFFFF, $l8, $l9, $l4, $l5, $l6, $l7, $l22, $t17);
__copy($__bloodpdfEngineM, ($l19 + 12144) & 0xFFFFFFFF, ($l19 + 4424) & 0xFFFFFFFF, 6048);
$l6 = ($l19 + 15616) & 0xFFFFFFFF;
do {
$t18 = __loadI328U($l19 + 15616);
$t19 = ($t18 !== 1);
if ($t19) { break 1; }
F402::run($l6);
} while (false);
__copy($__bloodpdfEngineM, $l6, $l15, 640);
$t20 = __loadI32($l19 + 18000);
$t21 = __loadI64($l19 + 18008);
$t22 = __loadI64($l19 + 18016);
F329::run($t20, $t21, $t22);
$t23 = __loadI64($l17 + 16);
__storeI64($l19 + 18016, $t23);
$t24 = __loadI64($l17 + 8);
__storeI64($l19 + 18008, $t24);
$t25 = __loadI64($l17);
__storeI64($l19 + 18000, $t25);
do {
do {
$t26 = __loadI64($l16 + 8);
$l25 = $t26;
$t27 = ($l25 === 0);
if ($t27) { break 1; }
F78::run(($l19 + 40) & 0xFFFFFFFF, 0, 0, 0, 232, $l25, 0, 2089719357);
__storeI64($l19 + 12128, 0);
__storeI32($l19 + 12124, 0);
$t28 = __loadI64($l19 + 56);
__storeI64($l19 + 12136, $t28);
$t29 = __loadI64($l19 + 40);
__storeI6432($l19 + 12120, $t29);
$t30 = __loadI64($l16 + 16);
$l23 = $t30;
$l24 = $l25;
$t31 = __loadI32($l16);
$l4 = $t31;
$l22 = $l4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t32 = ($l24 === 0);
if ($t32) { break 2; }
__copy($__bloodpdfEngineM, ($l19 + 11896) & 0xFFFFFFFF, $l22, 224);
do {
$t33 = ($l23 !== 0);
if ($t33) { break 1; }
F403::run(($l19 + 11896) & 0xFFFFFFFF);
} while (false);
$t34 = F283::run(($l19 + 12120) & 0xFFFFFFFF, 232, 2089719357);
$l17 = $t34;
__storeI328($l17, 1);
__copy($__bloodpdfEngineM, ($l17 + 8) & 0xFFFFFFFF, ($l19 + 11896) & 0xFFFFFFFF, 224);
$t35 = __loadI64($l19 + 12128);
__storeI64($l19 + 12128, __add64($t35, 1));
$l24 = __add64($l24, -1);
$l22 = ($l22 + 224) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t36 = __loadI64(0 + 1298392);
$l24 = $t36;
$l20 = $l24 & 4294967295;
__storeI64(0 + 1298392, ((($l20 === 4294967295)) ? 4294967295 : (__add64($l20, 1))) | ($l24 & -4294967296));
F328::run($l4, ($l4) ? ((($l23 === 0)) ? $l25 : 0) : $l25, $l23);
__storeI6432(0 + 1298392, $l24);
$t37 = __loadI32($l19 + 17952);
$t38 = __loadI64($l19 + 17960);
$t39 = __loadI64($l19 + 17968);
F404::run($t37, $t38, $t39);
$t40 = __loadI64($l19 + 12136);
__storeI64($l19 + 17968, $t40);
$t41 = __loadI64($l19 + 12128);
__storeI64($l19 + 17960, $t41);
$t42 = __loadI64($l19 + 12120);
__storeI64($l19 + 17952, $t42);
break 2;
} while (false);
$t43 = __loadI32($l16);
$t44 = __loadI64($l16 + 8);
$t45 = __loadI64($l16 + 16);
F328::run($t43, $t44, $t45);
} while (false);
F405::run(($l19 + 12144) & 0xFFFFFFFF, ($l19 + 80) & 0xFFFFFFFF);
__storeI328($l19 + 18187, 1);
$t46 = __loadI328U($l9 + 277);
__storeI328($l19 + 18188, $t46);
$l22 = 1;
do {
$t47 = $l26 & 1;
if ($t47) { break 1; }
$t48 = __loadI32($l19 + 17568);
$t49 = __loadI64($l19 + 17576);
$l24 = $t49;
$t50 = F399::run($l2, $l3, ($l19 + 16256) & 0xFFFFFFFF, (($l24 === 0)) ? 1298624 : $t48, $l24, 0);
$l22 = $t50;
} while (false);
$l15 = ($l19 + 18000) & 0xFFFFFFFF;
__storeI328($l19 + 18189, $l22 & 1);
$t51 = __loadI64($l19 + 120);
$l24 = __add64($t51, 1);
$t52 = __loadI32($l19 + 112);
$l22 = ($t52 + 84) & 0xFFFFFFFF;
$l16 = ($l19 + 112) & 0xFFFFFFFF;
$t53 = __loadI32($l19 + 16520);
$l26 = $t53;
$t54 = __loadI32($l19 + 16512);
$l4 = $t54;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l24 = __add64($l24, -1);
$t55 = ($l24 === 0);
if ($t55) { break 2; }
$t56 = __loadI32($l22);
$l17 = $t56;
$t57 = ($l17 >= $l26);
if ($t57) { break 3; }
$l22 = ($l22 + 104) & 0xFFFFFFFF;
$t58 = __loadI328U((((($l4 + (__mul32($l17, 3128))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t59 = ($t58 !== 2);
if ($t59) { continue 1; }
break;
}
__storeI32($l19 + 18160, 1);
} while (false);
$t60 = __loadI64($l19 + 17232);
$t61 = __loadI32($l19 + 168);
$l22 = $t61;
$t62 = !__ltu64($l22, $t60);
if ($t62) { break 2; }
$t63 = __loadI32($l19 + 17224);
$l22 = ($t63 + (__mul32($l22, 96))) & 0xFFFFFFFF;
$t64 = __loadF64($l22 + 24);
$l28 = $t64;
$t65 = __loadF64($l22 + 64);
$l29 = $t65;
$t66 = __loadF64($l22 + 32);
$l30 = $t66;
$t67 = __loadF64($l22);
$l31 = $t67;
$t68 = F406::run(($l19 + 12144) & 0xFFFFFFFF);
$l32 = $t68;
$l5 = ($l19 + 16256) & 0xFFFFFFFF;
F407::run(($l19 + 80) & 0xFFFFFFFF, $l5, 0);
$l33 = (($l31 < ($l32 * (0.5)))) ? $l31 : (0.0);
do {
$l1 = ($l19 + 17096) & 0xFFFFFFFF;
$t69 = __loadI32($l19 + 17568);
$t70 = __loadI64($l19 + 17576);
$l24 = $t70;
$t71 = F408::run(($l19 + 80) & 0xFFFFFFFF, $l5, $l1, (($l24 === 0)) ? 1298624 : $t69, $l24);
$t72 = $t71 & 1;
if ($t72) { break 1; }
$t73 = __loadI3216U($l19 + 180);
$t74 = $t73 & 65535;
if ($t74) { break 1; }
$t75 = __loadI64($l19 + 16520);
$t76 = __loadI32($l19 + 164);
$l22 = $t76;
$t77 = !__ltu64($l22, $t75);
if ($t77) { break 4; }
$t78 = __loadI32($l19 + 16512);
$t79 = __loadI328U((((($t78 + (__mul32($l22, 3128))) & 0xFFFFFFFF) + 3085) & 0xFFFFFFFF));
$t80 = ($t79 !== 1);
if ($t80) { break 5; }
} while (false);
__storeI64($l19 + 11888, 0);
__storeI64($l19 + 11880, 0);
__storeI64($l19 + 11872, 0);
__storeI64($l19 + 11848, 0);
__storeI64($l19 + 11856, 0);
__storeI64($l19 + 11864, 0);
$t81 = __loadI64($l19 + 128);
$l23 = $t81;
$t82 = __loadI64($l19 + 120);
$l25 = $t82;
$l24 = $l25;
$t83 = __loadI32($l19 + 112);
$l17 = $t83;
$l22 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t84 = ($l24 === 0);
if ($t84) { break 2; }
__copy($__bloodpdfEngineM, ($l19 + 11600) & 0xFFFFFFFF, $l22, 104);
do {
$t85 = ($l23 !== 0);
if ($t85) { break 1; }
F332::run(($l19 + 11600) & 0xFFFFFFFF);
} while (false);
$t86 = __loadI328U($l19 + 11703);
F409::run(($t86 & 16) ? (($l19 + 11872) & 0xFFFFFFFF) : (($l19 + 11848) & 0xFFFFFFFF), ($l19 + 11600) & 0xFFFFFFFF);
$l24 = __add64($l24, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t87 = __loadI64(0 + 1298392);
$l24 = $t87;
$l20 = $l24 & 4294967295;
__storeI64(0 + 1298392, ((($l20 === 4294967295)) ? 4294967295 : (__add64($l20, 1))) | ($l24 & -4294967296));
F154::run($l17, ($l17) ? ((($l23 === 0)) ? $l25 : 0) : $l25, $l23);
__storeI6432(0 + 1298392, $l24);
$t88 = __loadI64($l19 + 11848);
__storeI64($l16, $t88);
$t89 = __loadI64($l19 + 11856);
__storeI64($l16 + 8, $t89);
$t90 = __loadI64($l19 + 11864);
__storeI64($l16 + 16, $t90);
F154::run(0, 0, 0);
$t91 = __loadF64($l19 + 18072);
__storeF64($l19 + 18072, $l33 + $t91);
__copy($__bloodpdfEngineM, ($l19 + 4424) & 0xFFFFFFFF, ($l19 + 80) & 0xFFFFFFFF, 104);
__fill($__bloodpdfEngineM, ($l19 + 80) & 0xFFFFFFFF, 0, 104);
F410::run(($l19 + 12144) & 0xFFFFFFFF, ($l19 + 4424) & 0xFFFFFFFF, $l28, $l2, $l3, $l11, $l12, $l13);
$t92 = __loadI64($l19 + 11888);
$l23 = $t92;
$t93 = __loadI64($l19 + 11880);
$l25 = $t93;
$l24 = $l25;
$t94 = __loadI32($l19 + 11872);
$l17 = $t94;
$l22 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t95 = ($l24 === 0);
if ($t95) { break 2; }
__copy($__bloodpdfEngineM, ($l19 + 11744) & 0xFFFFFFFF, $l22, 104);
F410::run(($l19 + 12144) & 0xFFFFFFFF, ($l19 + 11744) & 0xFFFFFFFF, 0.0, $l2, $l3, $l11, $l12, $l13);
$l24 = __add64($l24, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t96 = __loadI64(0 + 1298392);
$l24 = $t96;
$l20 = $l24 & 4294967295;
__storeI64(0 + 1298392, ((($l20 === 4294967295)) ? 4294967295 : (__add64($l20, 1))) | ($l24 & -4294967296));
F154::run($l17, ($l17) ? ((($l23 === 0)) ? $l25 : 0) : $l25, $l23);
__storeI6432(0 + 1298392, $l24);
break 5;
} while (false);
F48::run(1044859678, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1044859678, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1044859678, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l34 = ((int)(($l30 == (0.0)))) & ((int)(($l29 == (0.0))));
$t97 = F411::run(($l19 + 12144) & 0xFFFFFFFF);
F412::run(($l19 + 12144) & 0xFFFFFFFF, ($l19 + 80) & 0xFFFFFFFF, 0, $l33 + $t97);
$t98 = __loadI32($l19 + 17568);
$t99 = __loadI64($l19 + 17576);
$l24 = $t99;
F413::run(($l19 + 4424) & 0xFFFFFFFF, ($l19 + 80) & 0xFFFFFFFF, $l1, (($l24 === 0)) ? 1298624 : $t98, $l24);
$t100 = __loadF64($l19 + 4432);
$l35 = $t100;
$t101 = __loadI64($l19 + 128);
$l36 = $t101;
$t102 = __loadI32($l19 + 112);
$l37 = $t102;
$t103 = __loadI64($l19 + 120);
$l25 = $t103;
F154::run(0, 0, 0);
__storeI64($l16 + 16, 0);
__storeI64($l16 + 8, 0);
__storeI64($l16, 0);
F414::run(($l19 + 11600) & 0xFFFFFFFF, (($l25 === 0)) ? 1298624 : $l37, $l25, ($l19 + 12144) & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, ($l19 + 11744) & 0xFFFFFFFF, 0, 48);
$t104 = __loadI32($l19 + 11720);
$l38 = $t104;
$t105 = __loadI64($l19 + 11728);
$l39 = $t105;
$l40 = (($l39 === 0)) ? 1298624 : $l38;
$t106 = __loadI32($l19 + 11696);
$t107 = __loadI64($l19 + 11704);
$l41 = $t107;
$l42 = (($l41 === 0)) ? 1298624 : $t106;
$t108 = __loadI32($l19 + 11672);
$l21 = $t108;
$t109 = __loadI64($l19 + 11680);
$l43 = $t109;
$l44 = (($l43 === 0)) ? 1298624 : $l21;
$t110 = __loadI32($l19 + 11648);
$t111 = __loadI64($l19 + 11656);
$l45 = $t111;
$l46 = (($l45 === 0)) ? 1298624 : $t110;
$t112 = __loadI32($l19 + 11624);
$t113 = __loadI64($l19 + 11632);
$l47 = $t113;
$l48 = (($l47 === 0)) ? 1298624 : $t112;
$t114 = __loadI32($l19 + 11600);
$t115 = __loadI64($l19 + 11608);
$l49 = $t115;
$l50 = (($l49 === 0)) ? 1298624 : $t114;
$l30 = $l29 + ($l30 + $l33);
$l23 = 0;
$l51 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = (__ltu64($l43, $l23)) ? $l23 : $l43;
$l7 = $l51 ^ 1;
$l22 = ($l23 & 0xFFFFFFFF);
$l17 = ($l37 + (__mul32($l22, 104))) & 0xFFFFFFFF;
$l24 = $l23;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t116 = ($l25 === $l24);
if ($t116) { break 3; }
__copy($__bloodpdfEngineM, ($l19 + 11496) & 0xFFFFFFFF, $l17, 104);
do {
$t117 = ($l36 !== 0);
if ($t117) { break 1; }
F332::run(($l19 + 11496) & 0xFFFFFFFF);
} while (false);
$t118 = __loadI64($l19 + 16520);
$t119 = __loadI32($l19 + 11580);
$l26 = $t119;
$t120 = !__ltu64($l26, $t118);
if ($t120) { break 4; }
$t121 = ($l20 === $l24);
if ($t121) { break 5; }
$l23 = __add64($l24, 1);
$t122 = __loadI328U((($l21 + $l22) & 0xFFFFFFFF));
$l4 = $t122;
$t123 = __loadI328U($l19 + 11599);
$l27 = $t123;
$t124 = __loadI32($l19 + 16512);
$l26 = ($t124 + (__mul32($l26, 3128))) & 0xFFFFFFFF;
$t125 = __loadI328U($l26 + 3036);
$t126 = (($t125 & 6) === 2);
if ($t126) { break 8; }
$t127 = __loadI328U($l26 + 3088);
$l16 = $t127;
$t128 = __loadF64($l19 + 11504);
$l31 = $t128;
$t129 = __loadI328U($l26 + 3087);
$l26 = $t129;
$t130 = (($l26 & 255) === 0);
if ($t130) { break 2; }
$t131 = __loadF64($l19 + 11520);
$l32 = $t131;
do {
do {
$t132 = __loadI32($l19 + 18136);
$t133 = (($l7 & ((int)(($t132 === 0)))) !== 1);
if ($t133) { break 1; }
$t134 = __loadI328U($l19 + 18182);
$t135 = $t134 & 1;
if ($t135) { break 2; }
} while (false);
F415::run(($l19 + 12144) & 0xFFFFFFFF, ($l19 + 11496) & 0xFFFFFFFF, $l28, $l26, $l16, $l31, $l32, $l4, $l35, 0, ($l19 + 11744) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13);
$l17 = ($l17 + 104) & 0xFFFFFFFF;
$l22 = ($l22 + 1) & 0xFFFFFFFF;
$l24 = $l23;
continue 2;
} while (false);
break;
}
$l29 = $l31 - $l35;
do {
do {
$t136 = ($l34 === 0);
if ($t136) { break 1; }
$t137 = F416::run($l33, $l29);
$l29 = $t137;
break 2;
} while (false);
$l29 = $l30 + $l29;
} while (false);
do {
$t138 = F417::run(($l19 + 12144) & 0xFFFFFFFF);
$t139 = (((int)(($l29 <= $t138))) === 0);
if ($t139) { break 1; }
$t140 = __loadF64($l19 + 18072);
__storeF64($l19 + 18072, $l29 + $t140);
} while (false);
F415::run(($l19 + 12144) & 0xFFFFFFFF, ($l19 + 11496) & 0xFFFFFFFF, $l28, $l26, $l16, $l31, $l32, $l4, $l31, 0, ($l19 + 11744) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13);
$l51 = 1;
continue 8;
} while (false);
$t141 = F418::run(($l19 + 12144) & 0xFFFFFFFF, ($l19 + 11744) & 0xFFFFFFFF, $l16, $l31, $l4);
$t142 = $t141 & 1;
if ($t142) { break 4; }
$l32 = $l31 - $l35;
$t143 = __loadI328U($l19 + 18182);
$l17 = $t143;
do {
do {
do {
$t144 = __loadI32($l19 + 18136);
$t145 = (($l7 & ((int)(($t144 === 0)))) !== 1);
if ($t145) { break 1; }
$t146 = $l17 & 1;
if ($t146) { break 2; }
} while (false);
$t147 = $l17 & 1;
if ($t147) { break 7; }
$t148 = F419::run($l4);
$t149 = $t148 & 1;
if ($t149) { break 7; }
$t150 = F417::run(($l19 + 12144) & 0xFFFFFFFF);
$t151 = (((int)(($l32 > ($t150 + (0.02))))) === 0);
if ($t151) { break 2; }
F420::run(($l19 + 12144) & 0xFFFFFFFF);
break 7;
} while (false);
do {
do {
$t152 = ($l34 === 0);
if ($t152) { break 1; }
$t153 = F416::run($l33, $l32);
$l32 = $t153;
break 2;
} while (false);
$l32 = $l30 + $l32;
} while (false);
$t154 = F417::run(($l19 + 12144) & 0xFFFFFFFF);
$t155 = (((int)(($l32 <= $t154))) === 0);
if ($t155) { break 5; }
$t156 = __loadF64($l19 + 18072);
__storeF64($l19 + 18072, $l32 + $t156);
break 5;
} while (false);
do {
$t157 = (((int)(($l32 > (0.0)))) === 0);
if ($t157) { break 1; }
$t158 = __loadF64($l19 + 18072);
__storeF64($l19 + 18072, $l32 + $t158);
break 6;
} while (false);
$t159 = (((int)(($l32 < (0.0)))) === 0);
if ($t159) { break 5; }
$t160 = __loadF64($l19 + 18072);
$l35 = $t160;
$l32 = $l32 + $l35;
do {
$t161 = ($l35 < (0.0));
if ($t161) { break 1; }
$t162 = F152::run(0.0, $l32);
$l32 = $t162;
} while (false);
__storeF64($l19 + 18072, $l32);
break 5;
} while (false);
F421::run(($l19 + 11600) & 0xFFFFFFFF);
$t163 = __loadI64(0 + 1298392);
$l24 = $t163;
$l23 = $l24 & 4294967295;
__storeI64(0 + 1298392, ((($l23 === 4294967295)) ? 4294967295 : (__add64($l23, 1))) | ($l24 & -4294967296));
F154::run($l37, ($l37) ? ((($l36 === 0)) ? $l25 : 0) : $l25, $l36);
__storeI6432(0 + 1298392, $l24);
break 7;
} while (false);
F48::run(1044859678, 282);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1044859678, 297);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l51 = 1;
} while (false);
$t164 = __loadF64($l19 + 11520);
$l35 = $l31 + $t164;
} while (false);
do {
do {
$t165 = __loadI328U($l19 + 18182);
$t166 = $t165;
if ($t166) { break 1; }
$t167 = !__ltu64($l24, $l39);
if ($t167) { break 2; }
$t168 = __loadI328U((($l38 + $l22) & 0xFFFFFFFF));
$t169 = ($t168 !== 1);
if ($t169) { break 1; }
$t170 = F419::run($l4);
$t171 = $t170 & 1;
if ($t171) { break 1; }
$t172 = F422::run($l24, $l25, $l50, $l49, $l48, $l47, $l46, $l45, $l44, $l43, $l42, $l41, $l40, $l39);
$l31 = $t172;
$t173 = (((int)(($l31 > (0.0)))) === 0);
if ($t173) { break 1; }
$t174 = F417::run(($l19 + 12144) & 0xFFFFFFFF);
$t175 = (((int)(($l31 > ($t174 + (0.02))))) === 0);
if ($t175) { break 1; }
$t176 = F406::run(($l19 + 12144) & 0xFFFFFFFF);
$t177 = (((int)(($l31 <= ($t176 + (0.02))))) === 0);
if ($t177) { break 1; }
F420::run(($l19 + 12144) & 0xFFFFFFFF);
} while (false);
F410::run(($l19 + 12144) & 0xFFFFFFFF, ($l19 + 11496) & 0xFFFFFFFF, ($l27 & 16) ? (0.0) : $l28, $l2, $l3, $l11, $l12, $l13);
$t178 = __loadI6432U($l19 + 18136);
F423::run(($l19 + 12144) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13, $t178);
continue 2;
} while (false);
break;
}
F48::run(1044859678, 560);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l27 = ($l19 + 17568) & 0xFFFFFFFF;
F424::run(($l19 + 12144) & 0xFFFFFFFF);
$l22 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t179 = __loadI64($l19 + 17984);
$t180 = ($t179 === 0);
if ($t180) { break 2; }
$t181 = ($l22 > 999);
if ($t181) { break 2; }
$l22 = ($l22 + 1) & 0xFFFFFFFF;
F420::run(($l19 + 12144) & 0xFFFFFFFF);
continue 1;
}
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t182 = __loadI64($l19 + 17600);
$l24 = $t182;
$l23 = __add64($l24, -1);
$t183 = __ltu64($l24, $l23);
if ($t183) { break 1; }
$l7 = ($l19 + 17592) & 0xFFFFFFFF;
do {
$t184 = __ltu64($l24, 2);
if ($t184) { break 1; }
$t185 = __loadI328U($l19 + 18187);
$t186 = __loadI64($l19 + 18120);
$t187 = (((($t185 ^ 1) | ((int)(!__ltu64($l23, $t186)))) & 1) === 0);
if ($t187) { break 1; }
$t188 = __loadI32($l19 + 17592);
$l22 = ($t188 + (__mul32((($l23 & 0xFFFFFFFF)), 920))) & 0xFFFFFFFF;
$t189 = __loadI64((($l22 + 600) & 0xFFFFFFFF));
$t190 = ($t189 !== 0);
if ($t190) { break 1; }
$t191 = !__ltu64($l23, $l24);
if ($t191) { break 3; }
$t192 = __loadI64((($l22 + 744) & 0xFFFFFFFF));
$t193 = ($t192 !== 0);
if ($t193) { break 1; }
F425::run(($l19 + 4424) & 0xFFFFFFFF, $l7);
do {
do {
$t194 = __loadI328U($l19 + 4424);
$t195 = $t194;
if ($t195) { break 1; }
__copy($__bloodpdfEngineM, ($l19 + 10576) & 0xFFFFFFFF, ($l19 + 4432) & 0xFFFFFFFF, 920);
break 2;
} while (false);
F426::run(($l19 + 10576) & 0xFFFFFFFF, $l8, $l9);
} while (false);
F427::run(($l19 + 10576) & 0xFFFFFFFF);
$t196 = __loadI64($l19 + 17600);
$l24 = $t196;
} while (false);
__storeI32($l19 + 18160, 0);
F423::run(($l19 + 12144) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13, $l24);
$l22 = ($l19 + 17272) & 0xFFFFFFFF;
F362::run($l22);
__fill($__bloodpdfEngineM, $l22, 0, 168);
$t197 = __loadI32($l19 + 17616);
$t198 = __loadI64($l19 + 17624);
$t199 = __loadI64($l19 + 17632);
F428::run($t197, $t198, $t199);
__storeI64($l19 + 17632, 0);
__storeI64($l19 + 17624, 0);
__storeI64($l19 + 17616, 0);
$l22 = ($l19 + 17640) & 0xFFFFFFFF;
do {
$t200 = __loadI64($l19 + 17656);
$t201 = ($t200 < 1);
if ($t201) { break 1; }
F64::run($l22);
} while (false);
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
$t202 = __loadI32($l19 + 17664);
$t203 = __loadI64($l19 + 17672);
$t204 = __loadI64($l19 + 17680);
F429::run($t202, $t203, $t204);
__storeI64($l19 + 17680, 0);
__storeI64($l19 + 17672, 0);
__storeI64($l19 + 17664, 0);
do {
$t205 = __loadI328U($l19 + 12144);
$t206 = ($t205 !== 1);
if ($t206) { break 1; }
F430::run(($l19 + 12144) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l19 + 12144) & 0xFFFFFFFF, 0, 2808);
do {
$t207 = __loadI328U($l19 + 15616);
$t208 = ($t207 !== 1);
if ($t208) { break 1; }
F402::run($l6);
} while (false);
__fill($__bloodpdfEngineM, $l6, 0, 640);
$t209 = __loadI32($l19 + 17808);
$t210 = __loadI64($l19 + 17816);
$t211 = __loadI64($l19 + 17824);
F431::run($t209, $t210, $t211);
__storeI64($l19 + 17824, 0);
__storeI64($l19 + 17816, 0);
__storeI64($l19 + 17808, 0);
$t212 = __loadI32($l19 + 17832);
$t213 = __loadI64($l19 + 17840);
$t214 = __loadI64($l19 + 17848);
F432::run($t212, $t213, $t214);
__storeI64($l19 + 17848, 0);
__storeI64($l19 + 17840, 0);
__storeI64($l19 + 17832, 0);
$t215 = __loadI32($l19 + 17856);
$t216 = __loadI64($l19 + 17864);
$t217 = __loadI64($l19 + 17872);
F433::run($t215, $t216, $t217);
__storeI64($l19 + 17872, 0);
__storeI64($l19 + 17864, 0);
__storeI64($l19 + 17856, 0);
$t218 = __loadI32($l19 + 17880);
$t219 = __loadI64($l19 + 17888);
$t220 = __loadI64($l19 + 17896);
F434::run($t218, $t219, $t220);
__storeI64($l19 + 17896, 0);
__storeI64($l19 + 17888, 0);
__storeI64($l19 + 17880, 0);
$l22 = ($l19 + 17904) & 0xFFFFFFFF;
do {
$t221 = __loadI64($l19 + 17920);
$t222 = ($t221 === 0);
if ($t222) { break 1; }
$t223 = __loadI6432U($l19 + 17904);
F85::run($t223);
} while (false);
$l2 = ($l19 + 17976) & 0xFFFFFFFF;
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
$t224 = __loadI32($l19 + 17928);
$t225 = __loadI64($l19 + 17936);
$t226 = __loadI64($l19 + 17944);
F435::run($t224, $t225, $t226);
__storeI64($l19 + 17944, 0);
__storeI64($l19 + 17936, 0);
__storeI64($l19 + 17928, 0);
$t227 = __loadI32($l19 + 17952);
$t228 = __loadI64($l19 + 17960);
$t229 = __loadI64($l19 + 17968);
F404::run($t227, $t228, $t229);
__storeI64($l19 + 17968, 0);
__storeI64($l19 + 17960, 0);
__storeI64($l19 + 17952, 0);
do {
$t230 = __loadI64($l19 + 17992);
$t231 = ($t230 === 0);
if ($t231) { break 1; }
$t232 = __loadI6432U($l19 + 17976);
F85::run($t232);
} while (false);
$l24 = 0;
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
$l22 = ($l19 + 18048) & 0xFFFFFFFF;
do {
$t233 = __loadI64($l19 + 18064);
$t234 = ($t233 === 0);
if ($t234) { break 1; }
$t235 = __loadI6432U($l19 + 18048);
F85::run($t235);
} while (false);
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
$l22 = 0;
$l3 = 0;
do {
$t236 = __loadI64($l19 + 17600);
$l23 = $t236;
$t237 = ($l23 === 0);
if ($t237) { break 1; }
F78::run(($l19 + 16) & 0xFFFFFFFF, 0, 0, 0, 24, $l23, 0, 2089719357);
$t238 = __loadI64($l19 + 17600);
$l24 = $t238;
$t239 = __loadI32($l19 + 16);
$l22 = $t239;
$t240 = __loadI64($l19 + 32);
$l3 = $t240;
} while (false);
__storeI64($l19 + 10568, $l3);
__storeI64($l19 + 10560, 0);
__storeI32($l19 + 10556, 0);
__storeI32($l19 + 10552, $l22);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t241 = ($l24 === 0);
if ($t241) { break 2; }
$t242 = F74::run(($l19 + 10552) & 0xFFFFFFFF, 24, 2089719357);
$l22 = $t242;
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
$l24 = __add64($l24, -1);
continue 1;
}
} while (false);
$l4 = ($l19 + 10480) & 0xFFFFFFFF;
$l26 = ($l19 + 17440) & 0xFFFFFFFF;
$l6 = ($l19 + 17688) & 0xFFFFFFFF;
$l21 = ($l19 + 17736) & 0xFFFFFFFF;
$l24 = 0;
$l22 = 0;
$t243 = __loadI32($l19 + 10552);
$l16 = $t243;
$t244 = __loadI64($l19 + 10560);
$l23 = $t244;
$t245 = __loadI64($l19 + 17744);
$l3 = $t245;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t246 = ($l3 === $l24);
if ($t246) { break 2; }
$t247 = __loadI64($l19 + 17744);
$t248 = !__ltu64($l24, $t247);
if ($t248) { break 5; }
do {
$t249 = __loadI32($l19 + 17736);
$l2 = ($t249 + $l22) & 0xFFFFFFFF;
$t250 = __loadI32((($l2 + 60) & 0xFFFFFFFF));
$l17 = $t250;
$t251 = !__ltu64($l17, $l23);
if ($t251) { break 1; }
$t252 = __loadI32($l19 + 17688);
$t253 = __loadI64($l19 + 17696);
$l25 = $t253;
F436::run(($l19 + 10472) & 0xFFFFFFFF, $l2, $l26, (($l25 === 0)) ? 1298624 : $t252, $l25);
$t254 = __loadI328U($l19 + 10472);
$t255 = ($t254 === 0);
if ($t255) { break 1; }
$t256 = F74::run(($l16 + (__mul32($l17, 24))) & 0xFFFFFFFF, 72, 2263002861);
__copy($__bloodpdfEngineM, $t256, $l4, 72);
} while (false);
$l24 = __add64($l24, 1);
$l22 = ($l22 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t257 = __loadI32($l19 + 17736);
$t258 = __loadI64($l19 + 17744);
$t259 = __loadI64($l19 + 17752);
F351::run($t257, $t258, $t259);
__storeI64($l21 + 16, 0);
__storeI64($l21 + 8, 0);
__storeI64($l21, 0);
__fill($__bloodpdfEngineM, ($l19 + 4424) & 0xFFFFFFFF, 0, 128);
do {
$t260 = __loadI64($l19 + 17696);
$t261 = ($t260 === 0);
if ($t261) { break 1; }
F437::run(($l19 + 4400) & 0xFFFFFFFF, $l26);
$t262 = __loadI64($l19 + 4416);
$l23 = $t262;
$t263 = __loadI64($l19 + 4408);
$l25 = $t263;
$l24 = $l25;
$t264 = __loadI32($l19 + 4400);
$l17 = $t264;
$l22 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t265 = ($l24 === 0);
if ($t265) { break 6; }
do {
$t266 = __loadI64($l19 + 17696);
$t267 = __loadI32((($l22 + 24) & 0xFFFFFFFF));
$l2 = $t267;
$t268 = !__ltu64($l2, $t266);
if ($t268) { break 1; }
$t269 = __loadI64($l22 + 16);
$l3 = $t269;
__storeI64($l19 + 4392, $l3);
$t270 = __loadI64($l22 + 8);
__storeI64($l19 + 4384, $t270);
$t271 = __loadI64($l22);
__storeI64($l19 + 4376, $t271);
do {
do {
$t272 = ($l3 > 0);
if ($t272) { break 1; }
$t273 = ($l3 !== -5764607523034234880);
if ($t273) { break 2; }
} while (false);
F73::run(($l19 + 4376) & 0xFFFFFFFF);
} while (false);
$t274 = __loadI32($l19 + 17688);
$t275 = __loadI32((((($t274 + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l2 = ($t275 + 1) & 0xFFFFFFFF;
$t276 = ($l2 === 0);
if ($t276) { break 8; }
$t277 = __loadI32($l19 + 4376);
$t278 = __loadI32($l19 + 4380);
$t279 = __loadI64($l19 + 4384);
$t280 = __loadI64($l19 + 4392);
F384::run(($l19 + 4424) & 0xFFFFFFFF, $t277, $t278, $t279, $t280, $l2);
} while (false);
$l24 = __add64($l24, -1);
$l22 = ($l22 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t281 = __loadI64($l19 + 17704);
$t282 = ($t281 === 0);
if ($t282) { break 7; }
break 6;
} while (false);
F45::run(1044859678, 661);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1044859678, 693);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1044859678, 753);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F438::run($l17, $l25, $l23);
$t283 = __loadI64($l19 + 17704);
$t284 = (((int)(($t283 === 0))) === 0);
if ($t284) { break 2; }
break 3;
} while (false);
F45::run(1044859678, 807);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t285 = __loadI6432U($l19 + 17688);
F85::run($t285);
} while (false);
$l41 = 0;
__storeI64($l6 + 16, 0);
__storeI64($l6 + 8, 0);
__storeI64($l6, 0);
$t286 = __loadI64($l7);
$l24 = $t286;
__storeI64($l7, 0);
$t287 = __loadI64($l7 + 8);
$l3 = $t287;
__storeI64($l7 + 8, 0);
$t288 = __loadI64($l7 + 16);
$l23 = $t288;
__storeI64($l7 + 16, 0);
$t289 = __loadI64($l19 + 10552);
__storeI64($l19 + 4192, $t289);
$t290 = __loadI64($l19 + 10560);
__storeI64($l19 + 4200, $t290);
$t291 = __loadI64($l19 + 10568);
__storeI64($l19 + 4208, $t291);
__storeI64($l19 + 4168, $l24);
__storeI64($l19 + 4176, $l3);
__storeI64($l19 + 4184, $l23);
$t292 = __loadI64($l19 + 17728);
__storeI64($l19 + 4232, $t292);
$t293 = __loadI64($l19 + 17720);
__storeI64($l19 + 4224, $t293);
$t294 = __loadI64($l19 + 17712);
__storeI64($l19 + 4216, $t294);
__storeI64($l19 + 17728, 0);
__storeI64($l19 + 17720, 0);
__storeI64($l19 + 17712, 0);
$t295 = __loadI32($l19 + 18176);
__storeI32($l19 + 4368, $t295);
$t296 = __loadI64($l19 + 18152);
$l24 = $t296;
$l37 = ((($l19 + 2640) & 0xFFFFFFFF) + 664) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l37, $l5, 312);
$l17 = 0;
__fill($__bloodpdfEngineM, $l5, 0, 312);
$l51 = ($l19 + 3864) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l51, $l1, 176);
__fill($__bloodpdfEngineM, $l1, 0, 176);
$l16 = ($l19 + 3616) & 0xFFFFFFFF;
$l22 = ($l19 + 16848) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l16, $l22, 248);
__fill($__bloodpdfEngineM, $l22, 0, 248);
$t297 = __loadI64($l27);
$l3 = $t297;
__storeI64($l27, 0);
$t298 = __loadI64($l27 + 8);
$l23 = $t298;
__storeI64($l27 + 8, 0);
$t299 = __loadI64($l27 + 16);
$l25 = $t299;
__storeI64($l27 + 16, 0);
__storeI64($l19 + 4256, $l25);
__storeI64($l19 + 4248, $l23);
__storeI64($l19 + 4240, $l3);
$t300 = __loadI64($l19 + 17784);
$l3 = $t300;
__storeI64($l19 + 17784, 0);
__storeI64($l19 + 4264, $l3);
$t301 = __loadI64($l19 + 17792);
$l3 = $t301;
__storeI64($l19 + 17792, 0);
__storeI64($l19 + 4272, $l3);
$t302 = __loadI64($l19 + 17800);
$l3 = $t302;
__storeI64($l19 + 17800, 0);
__storeI64($l19 + 4280, $l3);
$l22 = ($l19 + 14952) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l19 + 2640) & 0xFFFFFFFF, $l22, 664);
__fill($__bloodpdfEngineM, $l22, 0, 664);
$t303 = __loadI64($l15);
$l3 = $t303;
__storeI64($l15, 0);
$t304 = __loadI64($l15 + 8);
$l23 = $t304;
__storeI64($l15 + 8, 0);
$t305 = __loadI64($l15 + 16);
$l25 = $t305;
__storeI64($l15 + 16, 0);
$t306 = __loadI64($l19 + 17776);
__storeI64($l19 + 4304, $t306);
$t307 = __loadI64($l19 + 17768);
__storeI64($l19 + 4296, $t307);
$t308 = __loadI64($l19 + 17760);
__storeI64($l19 + 4288, $t308);
__storeI64($l19 + 17760, 0);
__storeI64($l19 + 17768, 0);
__storeI64($l19 + 17776, 0);
__storeI64($l19 + 4312, $l3);
__storeI64($l19 + 4320, $l23);
__storeI64($l19 + 4328, $l25);
$l52 = ($l19 + 4040) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l52, ($l19 + 4424) & 0xFFFFFFFF, 128);
__storeI64($l19 + 4360, $l24);
$t309 = __loadI64($l19 + 18040);
__storeI64($l19 + 4352, $t309);
$t310 = __loadI64($l19 + 18032);
__storeI64($l19 + 4344, $t310);
$t311 = __loadI64($l19 + 18024);
__storeI64($l19 + 4336, $t311);
__storeI64($l19 + 18024, 0);
__storeI64($l19 + 18032, 0);
__storeI64($l19 + 18040, 0);
F439::run(($l19 + 12144) & 0xFFFFFFFF);
$l4 = ($l19 + 4240) & 0xFFFFFFFF;
do {
$t312 = __loadI64($l19 + 4320);
$t313 = ($t312 !== 0);
if ($t313) { break 1; }
F440::run(($l19 + 12144) & 0xFFFFFFFF);
F441::run($l37);
__copy($__bloodpdfEngineM, $l37, ($l19 + 12144) & 0xFFFFFFFF, 312);
F442::run(($l19 + 12144) & 0xFFFFFFFF);
F443::run($l51);
__copy($__bloodpdfEngineM, $l51, ($l19 + 12144) & 0xFFFFFFFF, 176);
F444::run(($l19 + 12144) & 0xFFFFFFFF);
F445::run($l16);
__copy($__bloodpdfEngineM, $l16, ($l19 + 12144) & 0xFFFFFFFF, 248);
$t314 = __loadI32($l19 + 4240);
$t315 = __loadI64($l19 + 4248);
$t316 = __loadI64($l19 + 4256);
F334::run($t314, $t315, $t316);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
} while (false);
$l22 = ($l19 + 4168) & 0xFFFFFFFF;
$t317 = __loadI64($l19 + 4176);
$l24 = $t317;
$t318 = F378::run($l12, $l13);
$l2 = $t318;
$t319 = __loadI32($l19 + 4336);
$t320 = __loadI64($l19 + 4344);
$l3 = $t320;
$t321 = F378::run((($l3 === 0)) ? 1298624 : $t319, $l3);
$l7 = $t321;
$l27 = (int)(($l7 > $l2));
$l3 = 0;
do {
$t322 = ($l24 === 0);
if ($t322) { break 1; }
F285::run($l19, 160, $l24, 3306154057);
$t323 = __loadI64($l19 + 4176);
$l41 = $t323;
$t324 = __loadI32($l19);
$l17 = $t324;
$t325 = __loadI64($l19 + 8);
$l3 = $t325;
} while (false);
$l40 = ($l19 + 4192) & 0xFFFFFFFF;
$l44 = ($l19 + 4216) & 0xFFFFFFFF;
$l53 = ($l19 + 4264) & 0xFFFFFFFF;
$l26 = ($l19 + 4288) & 0xFFFFFFFF;
$l50 = ($l19 + 4312) & 0xFFFFFFFF;
$l42 = ($l19 + 4336) & 0xFFFFFFFF;
$l48 = ($l27) ? $l7 : $l2;
$l7 = ($l24 & 0xFFFFFFFF);
$t326 = __loadI32($l19 + 4168);
$l38 = $t326;
__storeI64($l22 + 8, 0);
$t327 = __loadI64($l19 + 4184);
$l54 = $t327;
__storeI64($l22 + 16, 0);
__storeI64($l22, 0);
__storeI64($l19 + 2632, $l3);
__storeI64($l19 + 2624, 0);
__storeI32($l19 + 2620, 0);
__storeI32($l19 + 2616, $l17);
__storeI64($l19 + 2592, 0);
__storeI64($l19 + 2600, 0);
__storeI64($l19 + 2608, 0);
__storeI64($l19 + 2568, 0);
__storeI64($l19 + 2576, 0);
__storeI64($l19 + 2584, 0);
$l21 = ($l19 + 697) & 0xFFFFFFFF;
$l46 = ($l19 + 616) & 0xFFFFFFFF;
$l17 = ($l19 + 640) & 0xFFFFFFFF;
$t328 = __loadI3216U($l19 + 290);
$l34 = $t328;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t329 = ($l20 === $l41);
if ($t329) { break 1; }
$l2 = ($l20 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l19 + 728) & 0xFFFFFFFF, ($l38 + (__mul32($l2, 920))) & 0xFFFFFFFF, 920);
do {
$t330 = ($l54 !== 0);
if ($t330) { break 1; }
F446::run(($l19 + 728) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l19 + 1648) & 0xFFFFFFFF, ($l19 + 728) & 0xFFFFFFFF, 920);
$t331 = __loadI64($l19 + 4200);
$l24 = $t331;
$t332 = __ltu64($l20, $l24);
if ($t332) { break 2; }
__storeI3216($l19 + 290, $l34);
F48::run(1653077028, 116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI3216($l19 + 290, $l34);
$t333 = __loadI32($l19 + 2568);
$t334 = __loadI64($l19 + 2576);
$t335 = __loadI64($l19 + 2584);
F438::run($t333, $t334, $t335);
$t336 = __loadI32($l19 + 2592);
$t337 = __loadI64($l19 + 2600);
$t338 = __loadI64($l19 + 2608);
F326::run($t336, $t337, $t338);
$t339 = __loadI32($l19 + 4192);
$t340 = __loadI64($l19 + 4200);
$t341 = __loadI64($l19 + 4208);
F447::run($t339, $t340, $t341);
__storeI64($l40 + 16, 0);
__storeI64($l40 + 8, 0);
__storeI64($l40, 0);
$t342 = __loadI32($l19 + 4240);
$t343 = __loadI64($l19 + 4248);
$t344 = __loadI64($l19 + 4256);
F334::run($t342, $t343, $t344);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$t345 = __loadI32($l19 + 4264);
$t346 = __loadI64($l19 + 4272);
$t347 = __loadI64($l19 + 4280);
F448::run($t345, $t346, $t347);
__storeI64($l53 + 16, 0);
__storeI64($l53 + 8, 0);
__storeI64($l53, 0);
$t348 = __loadI32($l19 + 4288);
$t349 = __loadI64($l19 + 4296);
$t350 = __loadI64($l19 + 4304);
F352::run($t348, $t349, $t350);
__storeI64($l26 + 16, 0);
__storeI64($l26 + 8, 0);
__storeI64($l26, 0);
$t351 = __loadI32($l19 + 4312);
$t352 = __loadI64($l19 + 4320);
$t353 = __loadI64($l19 + 4328);
F329::run($t351, $t352, $t353);
__storeI64($l50 + 16, 0);
__storeI64($l50 + 8, 0);
__storeI64($l50, 0);
do {
$t354 = __loadI328U($l18);
$t355 = ($t354 !== 1);
if ($t355) { break 1; }
F449::run($l18);
} while (false);
$t356 = __loadI64(0 + 1298392);
$l24 = $t356;
$l3 = $l24 & 4294967295;
__storeI64(0 + 1298392, ((($l3 === 4294967295)) ? 4294967295 : (__add64($l3, 1))) | ($l24 & -4294967296));
F450::run($l38, ($l38) ? ((($l54 === 0)) ? $l41 : 0) : $l41, $l54);
__storeI6432(0 + 1298392, $l24);
$t357 = __loadI64($l44);
$l24 = $t357;
__storeI64($l44, 0);
__storeI64($l0 + 152, $l24);
$t358 = __loadI64($l44 + 8);
$l24 = $t358;
__storeI64($l44 + 8, 0);
__storeI64($l0 + 160, $l24);
$t359 = __loadI64($l44 + 16);
$l24 = $t359;
__storeI64($l44 + 16, 0);
__storeI64($l0 + 168, $l24);
__copy($__bloodpdfEngineM, $l0, $l52, 128);
__fill($__bloodpdfEngineM, $l52, 0, 128);
$t360 = __loadI64($l42 + 16);
__storeI64($l0 + 192, $t360);
$t361 = __loadI64($l42 + 8);
__storeI64($l0 + 184, $t361);
$t362 = __loadI64($l42);
__storeI64($l0 + 176, $t362);
__storeI64($l42, 0);
__storeI64($l42 + 8, 0);
__storeI64($l42 + 16, 0);
$t363 = __loadI64($l19 + 2616);
__storeI64($l0 + 128, $t363);
$t364 = __loadI64($l19 + 2624);
__storeI64($l0 + 136, $t364);
$t365 = __loadI64($l19 + 2632);
__storeI64($l0 + 144, $t365);
F451::run(($l19 + 2640) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l19 + 18192) & 0xFFFFFFFF;
return;
} while (false);
$t366 = __loadI32($l19 + 4192);
$l22 = $t366;
do {
$t367 = __loadI64($l19 + 4208);
$t368 = ($t367 !== 0);
if ($t368) { break 1; }
__storeI64($l19 + 12160, 0);
__storeI64($l19 + 12152, $l24);
__storeI32($l19 + 12148, 0);
__storeI32($l19 + 12144, $l22);
F452::run(($l19 + 12144) & 0xFFFFFFFF, $l24, $l24);
__storeI32($l19 + 4196, 0);
$t369 = __loadI64($l19 + 12160);
__storeI64($l19 + 4208, $t369);
$t370 = __loadI64($l19 + 12152);
__storeI64($l19 + 4200, $t370);
$t371 = __loadI32($l19 + 12144);
$l22 = $t371;
__storeI32($l19 + 4192, $l22);
} while (false);
$l22 = ($l22 + (__mul32($l2, 24))) & 0xFFFFFFFF;
$t372 = __loadI64($l22);
$l24 = $t372;
__storeI64($l22, 0);
$t373 = __loadI64($l22 + 8);
$l3 = $t373;
__storeI64($l22 + 8, 0);
$t374 = __loadI64($l22 + 16);
$l23 = $t374;
__storeI64($l22 + 16, 0);
__storeI64($l19 + 720, $l23);
__storeI64($l19 + 712, $l3);
__storeI64($l19 + 704, $l24);
do {
do {
$t375 = __loadI64($l19 + 4272);
$l24 = $t375;
$t376 = !__ltu64($l20, $l24);
if ($t376) { break 1; }
$t377 = __loadI32($l19 + 4264);
$l22 = $t377;
do {
$t378 = __loadI64($l19 + 4280);
$t379 = ($t378 !== 0);
if ($t379) { break 1; }
__storeI64($l19 + 12160, 0);
__storeI64($l19 + 12152, $l24);
__storeI32($l19 + 12148, 0);
__storeI32($l19 + 12144, $l22);
F453::run(($l19 + 12144) & 0xFFFFFFFF, $l24, $l24, 3306154057);
__storeI32($l19 + 4268, 0);
$t380 = __loadI64($l19 + 12160);
__storeI64($l19 + 4280, $t380);
$t381 = __loadI64($l19 + 12152);
__storeI64($l19 + 4272, $t381);
$t382 = __loadI32($l19 + 12144);
$l22 = $t382;
__storeI32($l19 + 4264, $l22);
} while (false);
$l22 = ($l22 + (__mul32($l2, 168))) & 0xFFFFFFFF;
$t383 = __loadI328U($l22);
$l2 = $t383;
__storeI328($l22, 0);
$t384 = ($l2 === 0);
if ($t384) { break 1; }
__copy($__bloodpdfEngineM, ($l19 + 296) & 0xFFFFFFFF, ($l22 + 8) & 0xFFFFFFFF, 120);
$t385 = __loadI3216U($l22 + 161);
__storeI3216($l19 + 292, $t385);
$t386 = __loadI328U($l22 + 163);
__storeI328($l19 + 294, $t386);
$t387 = __loadI3216U($l22 + 166);
$l34 = $t387;
$t388 = __loadI328U($l22 + 165);
$l15 = $t388;
$t389 = __loadI328U($l22 + 164);
$l2 = $t389;
$t390 = __loadI328U($l22 + 160);
$l27 = $t390;
$t391 = __loadI32($l22 + 156);
$l6 = $t391;
$t392 = __loadI32($l22 + 152);
$l5 = $t392;
$t393 = __loadI32($l22 + 148);
$l1 = $t393;
$t394 = __loadI32($l22 + 144);
$l8 = $t394;
$t395 = __loadF64($l22 + 136);
$l31 = $t395;
$t396 = __loadF64($l22 + 128);
$l32 = $t396;
break 2;
} while (false);
$l8 = 0;
__fill($__bloodpdfEngineM, ($l19 + 296) & 0xFFFFFFFF, 0, 120);
$l5 = 1;
$t397 = __loadF64($l19 + 2120);
$l31 = $t397;
$t398 = __loadF64($l19 + 2112);
$l32 = $t398;
$l1 = 0;
$l6 = 0;
$l27 = 0;
$l2 = 1;
$l15 = 0;
} while (false);
$l20 = __add64($l20, 1);
__copy($__bloodpdfEngineM, ($l19 + 544) & 0xFFFFFFFF, ($l19 + 296) & 0xFFFFFFFF, 120);
$t399 = __loadI3216U($l19 + 292);
__storeI3216($l21, $t399);
$t400 = __loadI328U($l19 + 294);
__storeI328($l21 + 2, $t400);
__storeI328($l19 + 696, $l27);
__storeI32($l19 + 692, $l6);
__storeI32($l19 + 688, $l5);
__storeI32($l19 + 684, $l1);
__storeI32($l19 + 680, $l8);
__storeF64($l19 + 672, $l31);
__storeF64($l19 + 664, $l32);
__storeI3216($l19 + 702, $l34);
__storeI328($l19 + 701, $l15);
__storeI328($l19 + 700, $l2);
$t401 = __loadI32($l19 + 640);
$t402 = __loadI64($l19 + 648);
$t403 = __loadI64($l19 + 656);
F454::run($t401, $t402, $t403);
$t404 = __loadI64($l19 + 720);
__storeI64($l17 + 16, $t404);
$t405 = __loadI64($l19 + 712);
__storeI64($l17 + 8, $t405);
$t406 = __loadI64($l19 + 704);
__storeI64($l17, $t406);
do {
do {
do {
do {
do {
$t407 = __loadI64($l19 + 1976);
$l3 = $t407;
$t408 = ($l3 !== 0);
if ($t408) { break 1; }
$t409 = F349::run($l9);
$t410 = (($t409 & 1) === 0);
if ($t410) { break 2; }
} while (false);
$l22 = ($l20 & 0xFFFFFFFF);
F455::run($l26, 0);
$t411 = __loadI64($l19 + 2320);
$l24 = $t411;
$t412 = (((int)(($l24 === 0))) === 0);
if ($t412) { break 2; }
$l39 = 0;
__storeI64($l19 + 536, 0);
__storeI64($l19 + 528, 0);
__storeI64($l19 + 520, 0);
$l2 = 0;
$t413 = __loadI32($l19 + 2592);
$l27 = $t413;
$t414 = __loadI64($l19 + 2600);
$l43 = $t414;
$l24 = 0;
break 3;
} while (false);
$t415 = (($l2 & 1) === 0);
if ($t415) { break 3; }
$t416 = (($l27 & 1) === 0);
if ($t416) { break 3; }
F455::run($l26, 0);
F456::run(($l19 + 2640) & 0xFFFFFFFF, ($l19 + 544) & 0xFFFFFFFF, $l26, $l11);
break 3;
} while (false);
$t417 = __loadI32($l19 + 2592);
$l27 = $t417;
$t418 = __loadI64($l19 + 2600);
$l43 = $t418;
$t419 = __loadI32($l19 + 2312);
F457::run(($l19 + 520) & 0xFFFFFFFF, (($l43 === 0)) ? 1298624 : $l27, $l43, $t419, $l24);
$t420 = __loadI64($l19 + 536);
$l39 = $t420;
$t421 = __loadI32($l19 + 520);
$l2 = $t421;
$t422 = __loadI64($l19 + 528);
$l24 = $t422;
} while (false);
$t423 = __loadI64($l19 + 3768);
__storeI64($l19 + 512, $t423);
$t424 = __loadI64($l19 + 3744);
__storeI64($l19 + 504, $t424);
$t425 = __loadI64($l19 + 3720);
__storeI64($l19 + 496, $t425);
$t426 = __loadI64($l19 + 3696);
__storeI64($l19 + 488, $t426);
$t427 = __loadI64($l19 + 3848);
__storeI64($l19 + 480, $t427);
$t428 = __loadI64($l19 + 3840);
__storeI64($l19 + 472, $t428);
$t429 = __loadI64($l19 + 3832);
__storeI64($l19 + 464, $t429);
$t430 = __loadI64($l19 + 4248);
$l49 = $t430;
$t431 = __loadI32($l19 + 1968);
$t432 = __loadI32($l19 + 2568);
$t433 = __loadI64($l19 + 2576);
$l23 = $t433;
$l15 = (($l23 === 0)) ? 1298624 : $t432;
$t434 = __loadI32($l19 + 2336);
$t435 = __loadI64($l19 + 2344);
$l25 = $t435;
$l6 = (($l25 === 0)) ? 1298624 : $t434;
$t436 = __loadI32($l19 + 2360);
$t437 = __loadI64($l19 + 2368);
$l36 = $t437;
$l5 = (($l36 === 0)) ? 1298624 : $t436;
F458::run($l18, (($l3 === 0)) ? 1298624 : $t431, $l3, $l22, $l7, $l15, $l23, $l6, $l25, $l5, $l36, $l50, $l37, $l51, $l16, $l4, $l11);
$t438 = __loadF64($l19 + 2472);
$t439 = __loadF64($l19 + 2480);
$t440 = __loadF64($l19 + 2520);
$t441 = __loadF64($l19 + 2528);
$l1 = (int)(($l24 === 0));
$l3 = ($l1) ? $l43 : $l24;
$t442 = __loadI32($l19 + 2264);
$t443 = __loadI64($l19 + 2272);
$l43 = $t443;
$t444 = __loadI32($l19 + 2288);
$t445 = __loadI64($l19 + 2296);
$l47 = $t445;
$t446 = __loadI32($l19 + 4312);
$t447 = __loadI64($l19 + 4320);
$l45 = $t447;
F459::run($l26, ($l19 + 728) & 0xFFFFFFFF, $t438, $t439, $t440, $t441, $l22, $l7, $l10, (($l3 === 0)) ? 1298624 : (($l1) ? $l27 : $l2), $l3, (($l43 === 0)) ? 1298624 : $t442, $l43, (($l47 === 0)) ? 1298624 : $t444, $l47, $l11, $l12, $l13, (($l45 === 0)) ? 1298624 : $t446, $l45, $l15, $l23, $l6, $l25, $l5, $l36, $l37, $l51, $l16, $l4);
F326::run($l2, $l24, $l39);
F460::run($l16, ($l19 + 464) & 0xFFFFFFFF);
F461::run($l4, $l49);
__storeI64($l19 + 456, 0);
__storeI64($l19 + 448, 0);
__storeI64($l19 + 440, 0);
F462::run($l14, ($l19 + 728) & 0xFFFFFFFF, $l22, $l7, $l48, $l11, $l26, ($l19 + 440) & 0xFFFFFFFF);
$t448 = __loadI64($l19 + 456);
$l36 = $t448;
$t449 = __loadI64($l19 + 448);
$l43 = $t449;
$l24 = $l43;
$t450 = __loadI32($l19 + 440);
$l27 = $t450;
$l22 = $l27;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t451 = ($l24 === 0);
if ($t451) { break 2; }
$t452 = __loadI64((($l22 + 32) & 0xFFFFFFFF));
$l3 = $t452;
$t453 = __loadI64((($l22 + 40) & 0xFFFFFFFF));
$l23 = $t453;
$t454 = __loadI64((($l22 + 48) & 0xFFFFFFFF));
$l25 = $t454;
$t455 = __loadF64($l22);
$l31 = $t455;
$t456 = __loadF64($l22 + 8);
$l32 = $t456;
$t457 = __loadF64($l22 + 16);
$l28 = $t457;
$t458 = __loadF64($l22 + 24);
$l35 = $t458;
$t459 = F283::run($l17, 72, 3306154057);
$l2 = $t459;
__storeF64($l2 + 24, $l35);
__storeF64($l2 + 16, $l28);
__storeF64($l2 + 8, $l32);
__storeF64($l2, $l31);
__storeI64($l2 + 56, $l25);
__storeI64($l2 + 48, $l23);
__storeI64($l2 + 40, $l3);
__storeI32($l2 + 64, 0);
__storeI328($l2 + 32, 0);
$t460 = __loadI64($l19 + 648);
__storeI64($l19 + 648, __add64($t460, 1));
$l24 = __add64($l24, -1);
$l22 = ($l22 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t461 = __loadI64(0 + 1298392);
$l24 = $t461;
$l3 = $l24 & 4294967295;
__storeI64(0 + 1298392, ((($l3 === 4294967295)) ? 4294967295 : (__add64($l3, 1))) | ($l24 & -4294967296));
F351::run($l27, ($l27) ? ((($l36 === 0)) ? $l43 : 0) : $l43, $l36);
__storeI6432(0 + 1298392, $l24);
do {
$t462 = __loadI328U($l19 + 700);
$t463 = ($t462 !== 1);
if ($t463) { break 1; }
F456::run(($l19 + 2640) & 0xFFFFFFFF, ($l19 + 544) & 0xFFFFFFFF, $l26, $l11);
break 2;
} while (false);
$t464 = __loadI64($l26);
$l24 = $t464;
__storeI64($l26, 0);
$t465 = __loadI64($l26 + 8);
$l3 = $t465;
__storeI64($l26 + 8, 0);
$t466 = __loadI64($l26 + 16);
$l23 = $t466;
__storeI64($l26 + 16, 0);
__storeI64($l19 + 432, $l23);
__storeI64($l19 + 424, $l3);
__storeI64($l19 + 416, $l24);
F463::run($l46, ($l19 + 416) & 0xFFFFFFFF);
} while (false);
$t467 = __loadI32($l19 + 2288);
$t468 = __loadI64($l19 + 2296);
$l24 = $t468;
$t469 = __loadI32($l19 + 2360);
$t470 = __loadI64($l19 + 2368);
$l3 = $t470;
F464::run(($l19 + 2592) & 0xFFFFFFFF, ($l19 + 2568) & 0xFFFFFFFF, (($l24 === 0)) ? 1298624 : $t467, $l24, (($l3 === 0)) ? 1298624 : $t469, $l3);
F427::run(($l19 + 1648) & 0xFFFFFFFF);
$t471 = F68::run(($l19 + 2616) & 0xFFFFFFFF, 160, 3306154057);
__copy($__bloodpdfEngineM, $t471, ($l19 + 544) & 0xFFFFFFFF, 160);
continue 1;
}
}
}
