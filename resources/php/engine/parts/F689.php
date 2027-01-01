<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F689 {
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
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l3 = ($__bloodpdfEngineG0 - 16336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F424::run($l0);
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = __loadI64($l0 + 6696);
$t1 = ($t0 === 0);
if ($t1) { break 2; }
$t2 = ($l4 > 999);
if ($t2) { break 2; }
F420::run($l0);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$t3 = __loadI64($l0 + 6336);
$l5 = $t3;
$l6 = __add64($l5, -1);
$t4 = __ltu64($l5, $l6);
if ($t4) { break 1; }
$l7 = ($l0 + 6328) & 0xFFFFFFFF;
do {
do {
$t5 = __ltu64($l5, 2);
if ($t5) { break 1; }
$t6 = __loadI64($l0 + 6832);
$t7 = __ltu64($l6, $t6);
if ($t7) { break 1; }
$t8 = __loadI32($l7);
$l4 = ($t8 + (__mul32((($l6 & 0xFFFFFFFF)), 920))) & 0xFFFFFFFF;
$t9 = __loadI64((($l4 + 600) & 0xFFFFFFFF));
$t10 = ($t9 !== 0);
if ($t10) { break 1; }
$t11 = !__ltu64($l6, $l5);
if ($t11) { break 2; }
$t12 = __loadI64((($l4 + 744) & 0xFFFFFFFF));
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
F425::run(($l3 + 12664) & 0xFFFFFFFF, $l7);
do {
do {
$t14 = __loadI328U($l3 + 12664);
$t15 = $t14;
if ($t15) { break 1; }
__copy($__bloodpdfEngineM, $l3, ($l3 + 12672) & 0xFFFFFFFF, 920);
break 2;
} while (false);
F426::run($l3, ($l0 + 6008) & 0xFFFFFFFF, ($l0 + 5304) & 0xFFFFFFFF);
} while (false);
F427::run($l3);
$t16 = __loadI64($l0 + 6336);
$l5 = $t16;
} while (false);
__storeI32($l0 + 6872, 0);
$t17 = __loadI32($l0 + 7984);
$t18 = __loadI64($l0 + 7992);
$l6 = $t18;
$t19 = __loadI32($l2);
$t20 = __loadI64($l2 + 8);
$l8 = $t20;
F423::run($l0, (($l6 === 0)) ? 1298368 : $t17, $l6, $l1, (($l8 === 0)) ? 1298368 : $t19, $l8, $l5);
$t21 = __loadI64($l0 + 8184);
$t22 = ($t21 === 0);
if ($t22) { break 3; }
$l9 = ($l0 + 8176) & 0xFFFFFFFF;
__fill($__bloodpdfEngineM, ($l3 + 8728) & 0xFFFFFFFF, 0, 128);
F437::run(($l3 + 8704) & 0xFFFFFFFF, ($l0 + 6176) & 0xFFFFFFFF);
$t23 = __loadI64($l3 + 8712);
$l8 = $t23;
$l5 = $l8;
$t24 = __loadI32($l3 + 8704);
$l10 = $t24;
$l4 = $l10;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l5 === 0);
if ($t25) { break 2; }
do {
$t26 = __loadI64($l0 + 6432);
$t27 = __loadI32((($l4 + 24) & 0xFFFFFFFF));
$l11 = $t27;
$t28 = !__ltu64($l11, $t26);
if ($t28) { break 1; }
$t29 = __loadI64($l4 + 16);
$l6 = $t29;
__storeI64($l3 + 4776, $l6);
$t30 = __loadI64($l4 + 8);
__storeI64($l3 + 4768, $t30);
$t31 = __loadI64($l4);
__storeI64($l3 + 4760, $t31);
do {
do {
$t32 = ($l6 > 0);
if ($t32) { break 1; }
$t33 = ($l6 !== -5764607523034234880);
if ($t33) { break 2; }
} while (false);
F73::run(($l3 + 4760) & 0xFFFFFFFF);
} while (false);
$t34 = __loadI32($l0 + 6424);
$t35 = __loadI32((((($t34 + (($l11 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l11 = ($t35 + 1) & 0xFFFFFFFF;
$t36 = ($l11 === 0);
if ($t36) { break 4; }
$t37 = __loadI32($l3 + 4760);
$t38 = __loadI32($l3 + 4764);
$t39 = __loadI64($l3 + 4768);
$t40 = __loadI64($l3 + 4776);
F384::run(($l3 + 8728) & 0xFFFFFFFF, $t37, $t38, $t39, $t40, $l11);
} while (false);
$l5 = __add64($l5, -1);
$l4 = ($l4 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t41 = __loadI64($l3 + 8720);
F438::run($l10, $l8, $t41);
$t42 = __loadI32($l0 + 8176);
$l10 = $t42;
__storeI64($l9, 0);
$t43 = __loadI64($l0 + 8184);
$l8 = $t43;
__storeI64($l9 + 8, 0);
$t44 = __loadI64($l0 + 8192);
$l12 = $t44;
__storeI64($l9 + 16, 0);
$l13 = ($l0 + 2816) & 0xFFFFFFFF;
$l14 = ($l0 + 8) & 0xFFFFFFFF;
$l15 = ($l0 + 2809) & 0xFFFFFFFF;
$l16 = ($l0 + 3688) & 0xFFFFFFFF;
$l17 = ($l0 + 2808) & 0xFFFFFFFF;
$l18 = ($l0 + 6496) & 0xFFFFFFFF;
$l19 = ($l0 + 1) & 0xFFFFFFFF;
$l20 = ($l0 + 4992) & 0xFFFFFFFF;
$l21 = ($l0 + 5832) & 0xFFFFFFFF;
$l22 = ($l0 + 5584) & 0xFFFFFFFF;
$l23 = ($l0 + 6304) & 0xFFFFFFFF;
$l24 = ((($l3 + 5689) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l25 = ((($l3 + 920) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l26 = ((($l3 + 946) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l27 = ((($l3 + 1825) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l28 = ((($l3 + 8857) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l29 = ($l3 + 15096) & 0xFFFFFFFF;
$l30 = ($l3 + 7416) & 0xFFFFFFFF;
$l31 = ($l3 + 14968) & 0xFFFFFFFF;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t45 = ($l6 === $l8);
if ($t45) { break 1; }
$l4 = ($l10 + (__mul32((($l6 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t46 = __loadI32($l4 + 36);
$l9 = $t46;
$t47 = __loadI32($l4 + 32);
$l11 = $t47;
$t48 = __loadF64($l4 + 24);
$l32 = $t48;
$t49 = __loadF64($l4 + 16);
$l33 = $t49;
$t50 = __loadF64($l4 + 8);
$l34 = $t50;
$t51 = __loadF64($l4);
$l35 = $t51;
$t52 = __loadI328U($l0);
$l4 = $t52;
__storeI328($l0, 0);
$l6 = __add64($l6, 1);
$t53 = ($l4 === 0);
if ($t53) { continue 4; }
__copy($__bloodpdfEngineM, ($l3 + 5904) & 0xFFFFFFFF, $l14, 2800);
__copy($__bloodpdfEngineM, ($l3 + 4632) & 0xFFFFFFFF, ($l3 + 8728) & 0xFFFFFFFF, 128);
F505::run(($l3 + 4632) & 0xFFFFFFFF);
do {
do {
$t54 = ($l11 === 4294967295);
if ($t54) { break 1; }
$t55 = __loadI64($l3 + 7032);
$t56 = __ltu64($l11, $t55);
if ($t56) { break 2; }
} while (false);
F319::run(($l3 + 4632) & 0xFFFFFFFF);
$l4 = 1;
break 4;
} while (false);
F690::run(($l3 + 12664) & 0xFFFFFFFF, ($l3 + 5904) & 0xFFFFFFFF, $l20, $l21, $l22, $l23, $l2, 0);
F319::run($l31);
__copy($__bloodpdfEngineM, $l31, ($l3 + 4632) & 0xFFFFFFFF, 128);
__copy($__bloodpdfEngineM, ($l3 + 8968) & 0xFFFFFFFF, $l30, 128);
F691::run(($l3 + 8968) & 0xFFFFFFFF);
F692::run($l29);
__copy($__bloodpdfEngineM, $l29, ($l3 + 8968) & 0xFFFFFFFF, 128);
__storeI64($l3 + 12640, 0);
__storeI64($l3 + 12648, 0);
__storeI64($l3 + 12656, 0);
F693::run(($l3 + 12664) & 0xFFFFFFFF, $l1, $l11, $l33, $l32, 1244696, 0, 0.0, ($l3 + 12640) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l3 + 8968) & 0xFFFFFFFF, ($l3 + 12664) & 0xFFFFFFFF, 3672);
F694::run(($l3 + 8968) & 0xFFFFFFFF, ($l3 + 5904) & 0xFFFFFFFF, $l20, $l21, $l22, $l23, $l2, $l1);
$t57 = __loadI64($l3 + 12656);
$l36 = $t57;
$t58 = __loadI32($l3 + 12640);
$l11 = $t58;
do {
$t59 = __loadI64($l3 + 12648);
$l5 = $t59;
$t60 = ($l5 === 0);
if ($t60) { break 1; }
__copy($__bloodpdfEngineM, $l28, $l11, 104);
$t61 = __loadI64(0 + 1298136);
$l37 = $t61;
$l38 = $l37 & 4294967295;
__storeI64(0 + 1298136, ((($l38 === 4294967295)) ? 4294967295 : (__add64($l38, 1))) | ($l37 & -4294967296));
$t62 = ($l36 === 0);
if ($t62) { break 3; }
$l5 = __add64($l5, -1);
$l4 = ($l11 + 136) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t63 = (((int)(($l5 === 0))) === 0);
if ($t63) { break 1; }
$l5 = 0;
break 5;
} while (false);
$t64 = __loadI32($l4);
$t65 = __loadI64($l4 + 8);
$t66 = __loadI64($l4 + 16);
F476::run($t64, $t65, $t66);
$l5 = __add64($l5, -1);
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t67 = __loadI64(0 + 1298136);
$l5 = $t67;
$l38 = $l5 & 4294967295;
__storeI64(0 + 1298136, ((($l38 === 4294967295)) ? 4294967295 : (__add64($l38, 1))) | ($l5 & -4294967296));
F154::run($l11, 0, $l36);
__storeI6432(0 + 1298136, $l5);
$l4 = 1;
break 3;
} while (false);
F319::run(($l3 + 8728) & 0xFFFFFFFF);
$t68 = __loadI64(0 + 1298136);
$l6 = $t68;
$l5 = $l6 & 4294967295;
$l6 = ((($l5 === 4294967295)) ? 4294967295 : (__add64($l5, 1))) | ($l6 & -4294967296);
__storeI64(0 + 1298136, $l6);
do {
$t69 = ($l12 === 0);
if ($t69) { break 1; }
F85::run($l10);
$t70 = __loadI64(0 + 1298136);
$l6 = $t70;
} while (false);
__storeI64(0 + 1298136, ($l6 & -4294967296) | $l5);
break 8;
} while (false);
F154::run($l11, $l5, $l36);
$l4 = 0;
__storeI6432(0 + 1298136, $l38);
__copy($__bloodpdfEngineM, ($l3 + 5689) & 0xFFFFFFFF, ($l3 + 8857) & 0xFFFFFFFF, 111);
} while (false);
__copy($__bloodpdfEngineM, $l27, ($l3 + 5904) & 0xFFFFFFFF, 2800);
do {
$t71 = __loadI328U($l0);
$t72 = ($t71 !== 1);
if ($t72) { break 1; }
F430::run($l0);
} while (false);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l19, ($l3 + 1825) & 0xFFFFFFFF, 2807);
$t73 = $l4;
if ($t73) { continue 1; }
__copy($__bloodpdfEngineM, ($l3 + 5800) & 0xFFFFFFFF, $l24, 104);
do {
do {
$t74 = __loadI64($l0 + 6600);
$l5 = $l9;
$t75 = !__ltu64($l5, $t74);
if ($t75) { break 1; }
$t76 = __loadI32($l0 + 6592);
$l4 = __mul32($l9, 248);
$t77 = __loadF64((((($t76 + $l4) & 0xFFFFFFFF) + 184) & 0xFFFFFFFF));
$t78 = __loadF64($l3 + 5800);
$t79 = __loadF64($l3 + 5808);
F558::run(($l3 + 5800) & 0xFFFFFFFF, ($l35 + $t77) - $t78, $l34 - $t79, $l22, $l23);
F455::run($l18, 0);
$t80 = __loadI64($l0 + 6312);
$l38 = $t80;
$t81 = __loadI64($l0 + 5800);
$l37 = $t81;
do {
do {
$t82 = __loadI64($l0 + 6336);
$t83 = !__ltu64($l5, $t82);
if ($t83) { break 1; }
$t84 = __loadI32($l7);
F695::run(($l3 + 5656) & 0xFFFFFFFF, ($t84 + (__mul32($l9, 920))) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l3 + 5664, 0);
__storeI64($l3 + 5656, 0);
__storeI64($l3 + 5680, -4616189618054758400);
__storeI64($l3 + 5672, -4616189618054758400);
} while (false);
$t85 = __loadI32($l2);
$t86 = __loadI64($l2 + 8);
$l36 = $t86;
F696::run($l18, ($l3 + 5800) & 0xFFFFFFFF, $l20, $l21, $l22, $l23, $l1, (($l36 === 0)) ? 1298368 : $t85, $l36, ($l3 + 5656) & 0xFFFFFFFF);
$t87 = __loadI328U($l17);
$l11 = $t87;
__storeI328($l17, 0);
do {
$t88 = ($l11 === 0);
if ($t88) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 4784) & 0xFFFFFFFF, $l13, 872);
$t89 = __loadI64($l0 + 6600);
$t90 = !__ltu64($l5, $t89);
if ($t90) { break 5; }
$t91 = __loadI32($l0 + 6592);
$l11 = ($t91 + $l4) & 0xFFFFFFFF;
$t92 = __loadF64($l11 + 168);
$t93 = __loadF64($l11 + 176);
$t94 = __loadI328U($l0 + 6900);
$t95 = F697::run($l16, ($l3 + 4784) & 0xFFFFFFFF, $t92, $t93, $l18, $l1, $t94);
$l11 = $t95;
__copy($__bloodpdfEngineM, $l26, ($l3 + 4784) & 0xFFFFFFFF, 872);
do {
$t96 = __loadI328U($l0 + 2808);
$t97 = ($t96 !== 1);
if ($t97) { break 1; }
F431::run($l17);
} while (false);
__storeI328($l0 + 2808, 1);
__copy($__bloodpdfEngineM, $l15, ($l3 + 946) & 0xFFFFFFFF, 879);
$t98 = __loadI64($l0 + 6600);
$l36 = $t98;
$t99 = !__ltu64($l5, $l36);
if ($t99) { break 3; }
__storeI64($l25, 0);
__storeI64($l25 + 8, 0);
__storeI32($l3 + 920, $l11);
$t100 = __loadI32($l0 + 6592);
$l11 = $t100;
do {
$t101 = __loadI64($l0 + 6608);
$t102 = ($t101 !== 0);
if ($t102) { break 1; }
__storeI64($l3 + 12680, 0);
__storeI64($l3 + 12672, $l36);
__storeI32($l3 + 12668, 0);
__storeI32($l3 + 12664, $l11);
F698::run(($l3 + 12664) & 0xFFFFFFFF, $l36, $l36, 2904265227);
$t103 = __loadI32($l3 + 12664);
$l11 = $t103;
$t104 = __loadI64($l3 + 12672);
$l5 = $t104;
$t105 = __loadI64($l3 + 12680);
__storeI64($l0 + 6608, $t105);
__storeI64($l0 + 6600, $l5);
__storeI32($l0 + 6596, 0);
__storeI32($l0 + 6592, $l11);
} while (false);
F699::run(((($l11 + $l4) & 0xFFFFFFFF) + 144) & 0xFFFFFFFF, ($l3 + 920) & 0xFFFFFFFF);
} while (false);
F700::run($l22, $l37);
F461::run($l23, $l38);
continue 3;
} while (false);
$t106 = __loadI32($l3 + 5832);
$t107 = __loadI64($l3 + 5840);
$t108 = __loadI64($l3 + 5848);
F476::run($t106, $t107, $t108);
continue 2;
} while (false);
break;
}
F48::run(1452132613, 230);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1452132613, 198);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1452132613, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1229170683, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1229170683, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t109 = __loadI328U($l0);
$t110 = ($t109 !== 1);
if ($t110) { break 1; }
F430::run($l0);
} while (false);
$l4 = ($l0 + 7984) & 0xFFFFFFFF;
__storeI328($l0, 0);
do {
$t111 = __loadI64($l0 + 6720);
$t112 = ($t111 !== 0);
if ($t112) { break 1; }
$t113 = __loadI328U($l0 + 6904);
$t114 = $t113 & 255;
if ($t114) { break 1; }
F440::run(($l3 + 12664) & 0xFFFFFFFF);
$l11 = ($l0 + 4992) & 0xFFFFFFFF;
F441::run($l11);
__copy($__bloodpdfEngineM, $l11, ($l3 + 12664) & 0xFFFFFFFF, 312);
F442::run(($l3 + 12664) & 0xFFFFFFFF);
$l11 = ($l0 + 5832) & 0xFFFFFFFF;
F443::run($l11);
__copy($__bloodpdfEngineM, $l11, ($l3 + 12664) & 0xFFFFFFFF, 176);
F444::run(($l3 + 12664) & 0xFFFFFFFF);
$l11 = ($l0 + 5584) & 0xFFFFFFFF;
F445::run($l11);
__copy($__bloodpdfEngineM, $l11, ($l3 + 12664) & 0xFFFFFFFF, 248);
$t115 = __loadI32($l0 + 6304);
$t116 = __loadI64($l0 + 6312);
$t117 = __loadI64($l0 + 6320);
F334::run($t115, $t116, $t117);
__storeI64($l0 + 6320, 0);
__storeI64($l0 + 6312, 0);
__storeI64($l0 + 6304, 0);
} while (false);
$t118 = __loadI32($l0 + 6328);
$t119 = __loadI64($l0 + 6336);
$t120 = __loadI64($l0 + 6344);
F450::run($t118, $t119, $t120);
__storeI64($l7 + 16, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7, 0);
$t121 = __loadI32($l0 + 8008);
$t122 = __loadI64($l0 + 8016);
$t123 = __loadI64($l0 + 8024);
F154::run($t121, $t122, $t123);
__storeI64($l0 + 8024, 0);
__storeI64($l0 + 8016, 0);
__storeI64($l0 + 8008, 0);
$t124 = __loadI32($l0 + 8032);
$t125 = __loadI64($l0 + 8040);
$t126 = __loadI64($l0 + 8048);
F154::run($t124, $t125, $t126);
__storeI64($l0 + 8048, 0);
__storeI64($l0 + 8040, 0);
__storeI64($l0 + 8032, 0);
$t127 = __loadI32($l0 + 7984);
$t128 = __loadI64($l0 + 7992);
$t129 = __loadI64($l0 + 8000);
F154::run($t127, $t128, $t129);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$__bloodpdfEngineG0 = ($l3 + 16336) & 0xFFFFFFFF;
}
}
