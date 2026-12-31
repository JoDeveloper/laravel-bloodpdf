<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F825 {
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
$l4 = ($__bloodpdfEngineG0 - 1056) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F826::run(($l4 + 648) & 0xFFFFFFFF, $l1, $l3, $l2);
do {
do {
$t0 = __loadI328U($l4 + 648);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
__storeI328($l0 + 16, 0);
__copy($__bloodpdfEngineM, ($l0 + 24) & 0xFFFFFFFF, ((($l4 + 648) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 96);
__storeI328($l0, 0);
__storeI328($l0 + 8, 1);
break 2;
} while (false);
F827::run(($l4 + 616) & 0xFFFFFFFF, $l1, $l3);
do {
$t2 = __loadI328U($l4 + 616);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
__storeI328($l0 + 16, 1);
$t4 = __loadI64($l4 + 624);
__storeI64($l0 + 24, $t4);
$t5 = __loadI64($l4 + 632);
__storeI64($l0 + 32, $t5);
$t6 = __loadI64($l4 + 640);
__storeI64($l0 + 40, $t6);
__storeI328($l0 + 8, 1);
__storeI328($l0, 0);
break 2;
} while (false);
F59::run(($l4 + 80) & 0xFFFFFFFF, $l3);
$t7 = __loadI64($l4 + 96);
$l5 = $t7;
__storeI64($l4 + 608, $l5);
$t8 = __loadI64($l4 + 88);
$l6 = $t8;
__storeI64($l4 + 600, $l6);
$t9 = __loadI32($l4 + 84);
__storeI32($l4 + 596, $t9);
$t10 = __loadI32($l4 + 80);
$l3 = $t10;
__storeI32($l4 + 592, $l3);
do {
$l7 = (int)(($l5 < -6917529027641081856));
$l6 = ($l7) ? ((__shru64($l5, 56)) & 31) : $l6;
$t11 = __ltu64(4, $l6);
if ($t11) { break 1; }
do {
$t12 = ($l5 < 1);
if ($t12) { break 1; }
F61::run(($l4 + 592) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
__storeI328($l0 + 8, 0);
break 2;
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
do {
do {
$l7 = ($l7) ? (($l4 + 592) & 0xFFFFFFFF) : $l3;
$t13 = __loadI328S($l7);
$t14 = (__s32($t13) <= __s32(4294967231));
if ($t14) { break 1; }
do {
$t15 = ($l6 === 5);
if ($t15) { break 1; }
$t16 = __loadI328S(((((($l5 < -6917529027641081856)) ? (($l4 + 592) & 0xFFFFFFFF) : $l3) + 5) & 0xFFFFFFFF));
$t17 = (__s32($t16) <= __s32(4294967231));
if ($t17) { break 3; }
} while (false);
__storeI64($l4 + 120, -5764607523034234880);
__storeI32($l4 + 108, 0);
__storeI32($l4 + 104, $l7);
__storeI64($l4 + 112, 5);
F828::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 104) & 0xFFFFFFFF);
__storeI32($l4 + 268, 0);
$t18 = __loadI64($l4 + 72);
$l5 = $t18;
__storeI64($l4 + 280, $l5);
$t19 = __loadI64($l4 + 64);
$l6 = $t19;
__storeI64($l4 + 272, $l6);
$t20 = __loadI32($l4 + 56);
$l7 = $t20;
__storeI32($l4 + 264, $l7);
$l3 = 1;
do {
$l8 = (int)(($l5 < -6917529027641081856));
$t21 = ((($l8) ? ((__shru64($l5, 56)) & 31) : $l6) !== 5);
if ($t21) { break 1; }
$t22 = F20::run(($l8) ? (($l4 + 264) & 0xFFFFFFFF) : $l7, 300373, 5);
$l3 = (int)(($t22 !== 0));
} while (false);
do {
$t23 = ($l5 < 1);
if ($t23) { break 1; }
F61::run(($l4 + 264) & 0xFFFFFFFF);
} while (false);
do {
$t24 = ($l3 === 0);
if ($t24) { break 1; }
do {
$t25 = __loadI64($l4 + 608);
$t26 = ($t25 < 1);
if ($t26) { break 1; }
F61::run(($l4 + 592) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
__storeI328($l0 + 8, 0);
break 17;
} while (false);
$t27 = __loadI64($l4 + 600);
$l6 = $t27;
$t28 = __loadI64($l4 + 608);
$l5 = $t28;
$t29 = F829::run(($l4 + 592) & 0xFFFFFFFF);
$l9 = $t29;
F830::run(($l4 + 488) & 0xFFFFFFFF, $l1, $l9, ($l4 + 592) & 0xFFFFFFFF, $l2);
do {
$t30 = __loadI328U($l4 + 488);
$t31 = ($t30 === 0);
if ($t31) { break 1; }
do {
$t32 = __loadI64($l4 + 608);
$t33 = ($t32 < 1);
if ($t33) { break 1; }
F61::run(($l4 + 592) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 16, 0);
__copy($__bloodpdfEngineM, ($l0 + 24) & 0xFFFFFFFF, ($l4 + 496) & 0xFFFFFFFF, 96);
__storeI328($l0, 0);
__storeI328($l0 + 8, 1);
break 17;
} while (false);
F831::run(($l4 + 904) & 0xFFFFFFFF, $l2, ($l4 + 592) & 0xFFFFFFFF);
$t34 = __loadI328U($l4 + 904);
$t35 = $t34;
if ($t35) { break 9; }
$t36 = __loadI328U($l4 + 912);
$l2 = $t36;
__copy($__bloodpdfEngineM, ($l4 + 129) & 0xFFFFFFFF, ($l4 + 913) & 0xFFFFFFFF, 103);
do {
$t37 = $l2;
if ($t37) { break 1; }
$l10 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l6;
__copy($__bloodpdfEngineM, ($l4 + 392) & 0xFFFFFFFF, ($l4 + 136) & 0xFFFFFFFF, 96);
do {
$t38 = __loadI328U($l4 + 476);
$t39 = ($t38 === 0);
if ($t39) { break 1; }
do {
$t40 = __loadI328U($l4 + 479);
$t41 = $t40;
if ($t41) { break 1; }
$t42 = __loadI32($l4 + 392);
$l3 = $t42;
$t43 = __loadI64($l4 + 400);
$l5 = $t43;
F832::run(($l4 + 904) & 0xFFFFFFFF, (($l5 === 0)) ? 437376 : $l3, $l5);
do {
$t44 = __loadI64($l4 + 408);
$t45 = ($t44 === 0);
if ($t45) { break 1; }
F70::run($l3);
} while (false);
$t46 = __loadI64($l4 + 920);
__storeI64($l4 + 408, $t46);
$t47 = __loadI64($l4 + 912);
__storeI64($l4 + 400, $t47);
$t48 = __loadI64($l4 + 904);
__storeI64($l4 + 392, $t48);
__storeI328($l4 + 479, 1);
} while (false);
$t49 = __loadI64($l4 + 424);
$l5 = $t49;
$t50 = ($l5 === 0);
if ($t50) { break 1; }
$t51 = __loadI328U($l4 + 480);
$t52 = $t51;
if ($t52) { break 1; }
$l3 = ($l4 + 416) & 0xFFFFFFFF;
$t53 = __loadI32($l4 + 416);
$l7 = $t53;
F832::run(($l4 + 904) & 0xFFFFFFFF, $l7, $l5);
do {
$t54 = __loadI64($l4 + 432);
$t55 = ($t54 === 0);
if ($t55) { break 1; }
F70::run($l7);
} while (false);
$t56 = __loadI64($l4 + 920);
__storeI64($l3 + 16, $t56);
$t57 = __loadI64($l4 + 912);
__storeI64($l3 + 8, $t57);
$t58 = __loadI64($l4 + 904);
__storeI64($l3, $t58);
__storeI328($l4 + 480, 1);
} while (false);
do {
$t59 = __loadI64($l1 + 88);
$l11 = $t59;
$t60 = __ltu64($l11, $l10);
if ($t60) { break 1; }
$l3 = ((($l4 + 232) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t61 = __loadI64($l4 + 608);
__storeI64($l3 + 16, $t61);
$t62 = __loadI64($l4 + 600);
__storeI64($l3 + 8, $t62);
$t63 = __loadI64($l4 + 592);
__storeI64($l3, $t63);
do {
do {
$t64 = __loadI64($l4 + 256);
$l5 = $t64;
$t65 = ($l5 > 0);
if ($t65) { break 1; }
$t66 = ($l5 !== -5764607523034234880);
if ($t66) { break 2; }
} while (false);
F179::run($l3);
} while (false);
do {
$t67 = __loadI64($l4 + 608);
$t68 = ($t67 < 1);
if ($t68) { break 1; }
F61::run(($l4 + 592) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 232, 1);
$t69 = __loadI64($l4 + 400);
$l5 = __add64($l10, $t69);
$t70 = __ltu64($l5, $l10);
if ($t70) { break 5; }
$t71 = __loadI64($l4 + 424);
$l6 = __add64($l5, $t71);
$t72 = __ltu64($l6, $l5);
if ($t72) { break 6; }
$t73 = __loadI64($l4 + 448);
$l12 = __add64($l6, $t73);
$t74 = __ltu64($l12, $l6);
if ($t74) { break 7; }
$t75 = __loadI64($l1 + 80);
$l13 = $t75;
$t76 = ($l13 === 0);
if ($t76) { break 8; }
$t77 = __ltu64($l11, $l12);
if ($t77) { break 8; }
$l14 = ($l1 + 48) & 0xFFFFFFFF;
$t78 = __loadI32($l1 + 48);
$l7 = $t78;
$l3 = ($l7 + 144) & 0xFFFFFFFF;
$t79 = __loadI64($l1 + 72);
$l5 = $t79;
$l15 = 0;
$t80 = __loadI64($l1 + 56);
$l16 = $t80;
$l6 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t81 = (((int)(($l6 === 0))) === 0);
if ($t81) { break 1; }
$l15 = $l16;
break 14;
} while (false);
do {
$t82 = !__ltu64($l6, $l13);
if ($t82) { break 1; }
$l17 = __add64($l5, $l12);
$t83 = __ltu64($l17, $l5);
if ($t83) { break 11; }
$t84 = !__ltu64($l11, $l17);
if ($t84) { break 14; }
} while (false);
$t85 = __loadI64($l3);
$l17 = __sub64($l5, $t85);
$t86 = __ltu64($l5, $l17);
if ($t86) { break 11; }
__storeI64($l1 + 72, $l17);
$l6 = __add64($l6, -1);
$l3 = ($l3 + 152) & 0xFFFFFFFF;
$l15 = __add64($l15, 1);
$l5 = $l17;
continue 1;
}
} while (false);
$t87 = __loadI64($l4 + 608);
$t88 = ($t87 < 1);
if ($t88) { break 12; }
F61::run(($l4 + 592) & 0xFFFFFFFF);
break 12;
} while (false);
do {
$t89 = __loadI64($l4 + 608);
$t90 = ($t89 < 1);
if ($t90) { break 1; }
F61::run(($l4 + 592) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 289) & 0xFFFFFFFF, ($l4 + 129) & 0xFFFFFFFF, 103);
break 12;
} while (false);
F46::run(2118311486, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(2118311486, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(180054727, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(180054727, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(180054727, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F833::run(($l4 + 232) & 0xFFFFFFFF);
break 5;
} while (false);
F38::run(180054727, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(180054727, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ($l0 + 8) & 0xFFFFFFFF;
$l1 = ($l4 + 912) & 0xFFFFFFFF;
$t91 = __loadI64($l1 + 16);
__storeI64($l3 + 16, $t91);
$t92 = __loadI64($l1 + 8);
__storeI64($l3 + 8, $t92);
$t93 = __loadI64($l1);
__storeI64($l3, $t93);
do {
$t94 = __loadI64($l4 + 608);
$t95 = ($t94 < 1);
if ($t95) { break 1; }
F61::run(($l4 + 592) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 1);
break 7;
} while (false);
do {
do {
$t96 = (((int)(($l15 === 0))) === 0);
if ($t96) { break 1; }
$l17 = $l16;
$l8 = $l7;
break 2;
} while (false);
$l6 = __sub64($l16, $l15);
$t97 = __ltu64($l16, $l6);
if ($t97) { break 4; }
F138::run(($l4 + 32) & 0xFFFFFFFF, 0, 0, 0, 152, __add64($l6, 1), 0, 360109455);
$t98 = __loadI64($l1 + 64);
$l13 = $t98;
$t99 = __loadI64($l4 + 48);
$l11 = $t99;
$t100 = __loadI32($l4 + 32);
$l8 = $t100;
__storeI64($l14 + 16, 0);
__storeI64($l14, 0);
__storeI64($l14 + 8, 0);
$l17 = 0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = ($l7 + (__mul32((($l6 & 0xFFFFFFFF)), 152))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t101 = ($l16 === $l6);
if ($t101) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 904) & 0xFFFFFFFF, $l3, 152);
do {
$t102 = ($l13 !== 0);
if ($t102) { break 1; }
F834::run(($l4 + 904) & 0xFFFFFFFF);
} while (false);
do {
$t103 = ($l15 === 0);
if ($t103) { break 1; }
$l6 = __add64($l6, 1);
$l3 = ($l3 + 152) & 0xFFFFFFFF;
$l15 = __add64($l15, -1);
F835::run(($l4 + 904) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
do {
$t104 = __ltu64($l17, $l11);
if ($t104) { break 1; }
$t105 = ($l17 === -1);
if ($t105) { break 8; }
F68::run(($l4 + 16) & 0xFFFFFFFF, $l8, $l17, $l11, 152, 360109455);
$t106 = __loadI32($l4 + 16);
$l8 = $t106;
$t107 = __loadI64($l4 + 24);
$l11 = $t107;
} while (false);
$l6 = __add64($l6, 1);
__copy($__bloodpdfEngineM, ($l8 + (__mul32((($l17 & 0xFFFFFFFF)), 152))) & 0xFFFFFFFF, ($l4 + 904) & 0xFFFFFFFF, 152);
$l17 = __add64($l17, 1);
$l15 = 0;
continue 2;
} while (false);
break;
}
$t108 = __loadI64(0 + 437080);
$l6 = $t108;
$l15 = $l6 & 4294967295;
__storeI64(0 + 437080, ((($l15 === 4294967295)) ? 4294967295 : (__add64($l15, 1))) | ($l6 & -4294967296));
F836::run($l7, ($l7) ? ((($l13 === 0)) ? $l16 : 0) : $l16, $l13);
__storeI6432(0 + 437080, $l6);
$t109 = __loadI32($l1 + 48);
$t110 = __loadI64($l1 + 56);
$t111 = __loadI64($l1 + 64);
F836::run($t109, $t110, $t111);
__storeI64($l1 + 64, $l11);
__storeI64($l1 + 56, $l17);
__storeI32($l1 + 52, 0);
__storeI32($l1 + 48, $l8);
} while (false);
$l6 = __add64($l5, $l12);
$t112 = __ltu64($l6, $l5);
if ($t112) { break 5; }
__storeI64($l1 + 72, $l6);
F837::run(($l4 + 752) & 0xFFFFFFFF, ($l4 + 392) & 0xFFFFFFFF, 0);
__storeI64($l4 + 896, $l12);
__storeI64($l4 + 888, $l10);
__storeI64($l4 + 880, $l9);
$t113 = __loadI64($l4 + 256);
__storeI64($l4 + 872, $t113);
$t114 = __loadI64($l4 + 248);
__storeI64($l4 + 864, $t114);
$t115 = __loadI64($l4 + 240);
__storeI64($l4 + 856, $t115);
$t116 = __loadI64($l4 + 232);
__storeI64($l4 + 848, $t116);
do {
$t117 = __loadI64($l1 + 64);
$l5 = $t117;
$t118 = __ltu64($l17, $l5);
if ($t118) { break 1; }
F68::run($l4, $l8, $l17, $l5, 152, 360109455);
$t119 = __loadI32($l4);
$l8 = $t119;
$t120 = __loadI64($l4 + 8);
$l5 = $t120;
__storeI64($l1 + 48, 0);
__storeI64($l1 + 64, $l5);
__storeI32($l1 + 48, $l8);
} while (false);
__copy($__bloodpdfEngineM, ($l8 + (__mul32((($l17 & 0xFFFFFFFF)), 152))) & 0xFFFFFFFF, ($l4 + 752) & 0xFFFFFFFF, 152);
__storeI64($l1 + 56, __add64($l17, 1));
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 296) & 0xFFFFFFFF, ($l4 + 392) & 0xFFFFFFFF, 96);
} while (false);
__storeI328($l0 + 16, $l2);
__storeI328($l0 + 8, 1);
__storeI328($l0, 0);
__copy($__bloodpdfEngineM, ($l0 + 17) & 0xFFFFFFFF, ($l4 + 289) & 0xFFFFFFFF, 103);
break 4;
} while (false);
F38::run(180054727, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(180054727, 108);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(180054727, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 1056) & 0xFFFFFFFF;
}
}
