<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F690 {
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
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l3 = ($__bloodpdfEngineG0 - 14592) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F424::run($l0);
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = __loadI64($l0 + 5840);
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
$t3 = __loadI64($l0 + 5456);
$l5 = $t3;
$l6 = __add64($l5, -1);
$t4 = __ltu64($l5, $l6);
if ($t4) { break 1; }
$l7 = ($l0 + 5448) & 0xFFFFFFFF;
do {
do {
$t5 = __ltu64($l5, 2);
if ($t5) { break 1; }
$t6 = __loadI64($l0 + 5976);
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
F425::run(($l3 + 10920) & 0xFFFFFFFF, $l7);
do {
do {
$t14 = __loadI328U($l3 + 10920);
$t15 = $t14;
if ($t15) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, ($l3 + 10928) & 0xFFFFFFFF, 920);
break 2;
} while (false);
F426::run(($l3 + 8) & 0xFFFFFFFF, ($l0 + 5128) & 0xFFFFFFFF, ($l0 + 4424) & 0xFFFFFFFF);
} while (false);
F427::run(($l3 + 8) & 0xFFFFFFFF);
$t16 = __loadI64($l0 + 5456);
$l5 = $t16;
} while (false);
__storeI32($l0 + 6016, 0);
$t17 = __loadI32($l0 + 7128);
$t18 = __loadI64($l0 + 7136);
$l6 = $t18;
$t19 = __loadI32($l2);
$t20 = __loadI64($l2 + 8);
$l8 = $t20;
F423::run($l0, (($l6 === 0)) ? 1298624 : $t17, $l6, $l1, (($l8 === 0)) ? 1298624 : $t19, $l8, $l5);
$t21 = __loadI64($l0 + 7328);
$t22 = ($t21 === 0);
if ($t22) { break 3; }
$l9 = ($l0 + 7320) & 0xFFFFFFFF;
__fill($__bloodpdfEngineM, ($l3 + 6984) & 0xFFFFFFFF, 0, 128);
F437::run(($l3 + 6960) & 0xFFFFFFFF, ($l0 + 5296) & 0xFFFFFFFF);
$t23 = __loadI64($l3 + 6968);
$l8 = $t23;
$l5 = $l8;
$t24 = __loadI32($l3 + 6960);
$l10 = $t24;
$l4 = $l10;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l5 === 0);
if ($t25) { break 2; }
do {
$t26 = __loadI64($l0 + 5552);
$t27 = __loadI32((($l4 + 24) & 0xFFFFFFFF));
$l11 = $t27;
$t28 = !__ltu64($l11, $t26);
if ($t28) { break 1; }
$t29 = __loadI64($l4 + 16);
$l6 = $t29;
__storeI64($l3 + 3904, $l6);
$t30 = __loadI64($l4 + 8);
__storeI64($l3 + 3896, $t30);
$t31 = __loadI64($l4);
__storeI64($l3 + 3888, $t31);
do {
do {
$t32 = ($l6 > 0);
if ($t32) { break 1; }
$t33 = ($l6 !== -5764607523034234880);
if ($t33) { break 2; }
} while (false);
F73::run(($l3 + 3888) & 0xFFFFFFFF);
} while (false);
$t34 = __loadI32($l0 + 5544);
$t35 = __loadI32((((($t34 + (($l11 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l11 = ($t35 + 1) & 0xFFFFFFFF;
$t36 = ($l11 === 0);
if ($t36) { break 4; }
$t37 = __loadI32($l3 + 3888);
$t38 = __loadI32($l3 + 3892);
$t39 = __loadI64($l3 + 3896);
$t40 = __loadI64($l3 + 3904);
F384::run(($l3 + 6984) & 0xFFFFFFFF, $t37, $t38, $t39, $t40, $l11);
} while (false);
$l5 = __add64($l5, -1);
$l4 = ($l4 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t41 = __loadI64($l3 + 6976);
F438::run($l10, $l8, $t41);
$t42 = __loadI32($l0 + 7320);
$l10 = $t42;
__storeI64($l9, 0);
$t43 = __loadI64($l0 + 7328);
$l8 = $t43;
__storeI64($l9 + 8, 0);
$t44 = __loadI64($l0 + 7336);
$l12 = $t44;
__storeI64($l9 + 16, 0);
$l13 = ($l0 + 8) & 0xFFFFFFFF;
$l14 = ($l0 + 2808) & 0xFFFFFFFF;
$l15 = ($l0 + 5616) & 0xFFFFFFFF;
$l16 = ($l0 + 1) & 0xFFFFFFFF;
$l17 = ($l0 + 4112) & 0xFFFFFFFF;
$l18 = ($l0 + 4952) & 0xFFFFFFFF;
$l19 = ($l0 + 4704) & 0xFFFFFFFF;
$l20 = ($l0 + 5424) & 0xFFFFFFFF;
$l21 = ((($l3 + 3945) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l22 = ((($l3 + 928) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l23 = ((($l3 + 953) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l24 = ((($l3 + 7113) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l25 = ($l3 + 13352) & 0xFFFFFFFF;
$l26 = ($l3 + 5672) & 0xFFFFFFFF;
$l27 = ($l3 + 13224) & 0xFFFFFFFF;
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
$l28 = $t48;
$t49 = __loadF64($l4 + 16);
$l29 = $t49;
$t50 = __loadF64($l4 + 8);
$l30 = $t50;
$t51 = __loadF64($l4);
$l31 = $t51;
$t52 = __loadI328U($l0);
$l4 = $t52;
__storeI328($l0, 0);
$l6 = __add64($l6, 1);
$t53 = ($l4 === 0);
if ($t53) { continue 4; }
__copy($__bloodpdfEngineM, ($l3 + 4160) & 0xFFFFFFFF, $l13, 2800);
__copy($__bloodpdfEngineM, ($l3 + 3760) & 0xFFFFFFFF, ($l3 + 6984) & 0xFFFFFFFF, 128);
F505::run(($l3 + 3760) & 0xFFFFFFFF);
do {
do {
$t54 = ($l11 === 4294967295);
if ($t54) { break 1; }
$t55 = __loadI64($l3 + 5288);
$t56 = __ltu64($l11, $t55);
if ($t56) { break 2; }
} while (false);
F319::run(($l3 + 3760) & 0xFFFFFFFF);
$l4 = 1;
break 4;
} while (false);
F691::run(($l3 + 10920) & 0xFFFFFFFF, ($l3 + 4160) & 0xFFFFFFFF, $l17, $l18, $l19, $l20, $l2, 0);
F319::run($l27);
__copy($__bloodpdfEngineM, $l27, ($l3 + 3760) & 0xFFFFFFFF, 128);
__copy($__bloodpdfEngineM, ($l3 + 7224) & 0xFFFFFFFF, $l26, 128);
F692::run(($l3 + 7224) & 0xFFFFFFFF);
F693::run($l25);
__copy($__bloodpdfEngineM, $l25, ($l3 + 7224) & 0xFFFFFFFF, 128);
__storeI64($l3 + 10896, 0);
__storeI64($l3 + 10904, 0);
__storeI64($l3 + 10912, 0);
F694::run(($l3 + 10920) & 0xFFFFFFFF, $l1, $l11, $l29, $l28, 1244952, 0, 0.0, ($l3 + 10896) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l3 + 7224) & 0xFFFFFFFF, ($l3 + 10920) & 0xFFFFFFFF, 3672);
F695::run(($l3 + 7224) & 0xFFFFFFFF, ($l3 + 4160) & 0xFFFFFFFF, $l17, $l18, $l19, $l20, $l2, $l1);
$t57 = __loadI64($l3 + 10912);
$l32 = $t57;
$t58 = __loadI32($l3 + 10896);
$l11 = $t58;
do {
$t59 = __loadI64($l3 + 10904);
$l5 = $t59;
$t60 = ($l5 === 0);
if ($t60) { break 1; }
__copy($__bloodpdfEngineM, $l24, $l11, 104);
$t61 = __loadI64(0 + 1298392);
$l33 = $t61;
$l34 = $l33 & 4294967295;
__storeI64(0 + 1298392, ((($l34 === 4294967295)) ? 4294967295 : (__add64($l34, 1))) | ($l33 & -4294967296));
$t62 = ($l32 === 0);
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
$t67 = __loadI64(0 + 1298392);
$l5 = $t67;
$l34 = $l5 & 4294967295;
__storeI64(0 + 1298392, ((($l34 === 4294967295)) ? 4294967295 : (__add64($l34, 1))) | ($l5 & -4294967296));
F154::run($l11, 0, $l32);
__storeI6432(0 + 1298392, $l5);
$l4 = 1;
break 3;
} while (false);
F319::run(($l3 + 6984) & 0xFFFFFFFF);
$t68 = __loadI64(0 + 1298392);
$l6 = $t68;
$l5 = $l6 & 4294967295;
$l6 = ((($l5 === 4294967295)) ? 4294967295 : (__add64($l5, 1))) | ($l6 & -4294967296);
__storeI64(0 + 1298392, $l6);
do {
$t69 = ($l12 === 0);
if ($t69) { break 1; }
F85::run($l10);
$t70 = __loadI64(0 + 1298392);
$l6 = $t70;
} while (false);
__storeI64(0 + 1298392, ($l6 & -4294967296) | $l5);
break 8;
} while (false);
F154::run($l11, $l5, $l32);
$l4 = 0;
__storeI6432(0 + 1298392, $l34);
__copy($__bloodpdfEngineM, ($l3 + 3945) & 0xFFFFFFFF, ($l3 + 7113) & 0xFFFFFFFF, 111);
} while (false);
__copy($__bloodpdfEngineM, $l23, ($l3 + 4160) & 0xFFFFFFFF, 2800);
do {
$t71 = __loadI328U($l0);
$t72 = ($t71 !== 1);
if ($t72) { break 1; }
F430::run($l0);
} while (false);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l16, ($l3 + 953) & 0xFFFFFFFF, 2807);
$t73 = $l4;
if ($t73) { continue 1; }
__copy($__bloodpdfEngineM, ($l3 + 4056) & 0xFFFFFFFF, $l21, 104);
do {
do {
$t74 = __loadI64($l0 + 5744);
$l5 = $l9;
$t75 = !__ltu64($l5, $t74);
if ($t75) { break 1; }
$t76 = __loadI32($l0 + 5736);
$l4 = __mul32($l9, 248);
$t77 = __loadF64((((($t76 + $l4) & 0xFFFFFFFF) + 184) & 0xFFFFFFFF));
$t78 = __loadF64($l3 + 4056);
$t79 = __loadF64($l3 + 4064);
F559::run(($l3 + 4056) & 0xFFFFFFFF, ($l31 + $t77) - $t78, $l30 - $t79, $l19, $l20);
F455::run($l15, 0);
$t80 = __loadI64($l0 + 5432);
$l34 = $t80;
$t81 = __loadI64($l0 + 4920);
$l33 = $t81;
do {
do {
$t82 = __loadI64($l0 + 5456);
$t83 = !__ltu64($l5, $t82);
if ($t83) { break 1; }
$t84 = __loadI32($l7);
F696::run(($l3 + 3912) & 0xFFFFFFFF, ($t84 + (__mul32($l9, 920))) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l3 + 3920, 0);
__storeI64($l3 + 3912, 0);
__storeI64($l3 + 3936, -4616189618054758400);
__storeI64($l3 + 3928, -4616189618054758400);
} while (false);
$t85 = __loadI32($l2);
$t86 = __loadI64($l2 + 8);
$l32 = $t86;
F697::run($l15, ($l3 + 4056) & 0xFFFFFFFF, $l17, $l18, $l19, $l20, $l1, (($l32 === 0)) ? 1298624 : $t85, $l32, ($l3 + 3912) & 0xFFFFFFFF);
do {
$t87 = __loadI64($l0 + 5672);
$l32 = $t87;
$t88 = ($l32 === 0);
if ($t88) { break 1; }
$t89 = __loadI64($l0 + 5744);
$t90 = !__ltu64($l5, $t89);
if ($t90) { break 3; }
$t91 = __loadI32($l0 + 5664);
$l11 = $t91;
$t92 = __loadI32($l0 + 5736);
$l9 = ($t92 + $l4) & 0xFFFFFFFF;
$t93 = __loadF64($l9 + 176);
$l28 = $t93;
$t94 = __loadF64($l9 + 168);
$l29 = $t94;
$t95 = __loadI328U($l0 + 6044);
$l9 = $t95;
do {
$t96 = __loadI64($l0 + 5680);
$t97 = ($t96 !== 0);
if ($t97) { break 1; }
__storeI64($l3 + 10936, 0);
__storeI64($l3 + 10928, $l32);
__storeI32($l3 + 10924, 0);
__storeI32($l3 + 10920, $l11);
F698::run(($l3 + 10920) & 0xFFFFFFFF, $l32, $l32, 2904265227);
$t98 = __loadI32($l3 + 10920);
$l11 = $t98;
$t99 = __loadI64($l3 + 10928);
$l32 = $t99;
$t100 = __loadI64($l3 + 10936);
__storeI64($l0 + 5680, $t100);
__storeI64($l0 + 5672, $l32);
__storeI32($l0 + 5668, 0);
__storeI32($l0 + 5664, $l11);
} while (false);
$t101 = F699::run($l14, $l11, $l29, $l28, $l15, $l1, $l9);
$l11 = $t101;
$t102 = __loadI64($l0 + 5744);
$l32 = $t102;
$t103 = !__ltu64($l5, $l32);
if ($t103) { break 5; }
__storeI64($l22, 0);
__storeI64($l22 + 8, 0);
__storeI32($l3 + 928, $l11);
$t104 = __loadI32($l0 + 5736);
$l11 = $t104;
do {
$t105 = __loadI64($l0 + 5752);
$t106 = ($t105 !== 0);
if ($t106) { break 1; }
__storeI64($l3 + 10936, 0);
__storeI64($l3 + 10928, $l32);
__storeI32($l3 + 10924, 0);
__storeI32($l3 + 10920, $l11);
F700::run(($l3 + 10920) & 0xFFFFFFFF, $l32, $l32, 2904265227);
$t107 = __loadI32($l3 + 10920);
$l11 = $t107;
$t108 = __loadI64($l3 + 10928);
$l5 = $t108;
$t109 = __loadI64($l3 + 10936);
__storeI64($l0 + 5752, $t109);
__storeI64($l0 + 5744, $l5);
__storeI32($l0 + 5740, 0);
__storeI32($l0 + 5736, $l11);
} while (false);
F701::run(((($l11 + $l4) & 0xFFFFFFFF) + 144) & 0xFFFFFFFF, ($l3 + 928) & 0xFFFFFFFF);
} while (false);
F702::run($l19, $l33);
F461::run($l20, $l34);
continue 3;
} while (false);
$t110 = __loadI32($l3 + 4088);
$t111 = __loadI64($l3 + 4096);
$t112 = __loadI64($l3 + 4104);
F476::run($t110, $t111, $t112);
continue 2;
} while (false);
break;
}
F48::run(1452132613, 202);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1452132613, 227);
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
$t113 = __loadI328U($l0);
$t114 = ($t113 !== 1);
if ($t114) { break 1; }
F430::run($l0);
} while (false);
$l4 = ($l0 + 7128) & 0xFFFFFFFF;
__storeI328($l0, 0);
do {
$t115 = __loadI64($l0 + 5864);
$t116 = ($t115 !== 0);
if ($t116) { break 1; }
$t117 = __loadI328U($l0 + 6048);
$t118 = $t117 & 255;
if ($t118) { break 1; }
F440::run(($l3 + 10920) & 0xFFFFFFFF);
$l11 = ($l0 + 4112) & 0xFFFFFFFF;
F441::run($l11);
__copy($__bloodpdfEngineM, $l11, ($l3 + 10920) & 0xFFFFFFFF, 312);
F442::run(($l3 + 10920) & 0xFFFFFFFF);
$l11 = ($l0 + 4952) & 0xFFFFFFFF;
F443::run($l11);
__copy($__bloodpdfEngineM, $l11, ($l3 + 10920) & 0xFFFFFFFF, 176);
F444::run(($l3 + 10920) & 0xFFFFFFFF);
$l11 = ($l0 + 4704) & 0xFFFFFFFF;
F445::run($l11);
__copy($__bloodpdfEngineM, $l11, ($l3 + 10920) & 0xFFFFFFFF, 248);
$t119 = __loadI32($l0 + 5424);
$t120 = __loadI64($l0 + 5432);
$t121 = __loadI64($l0 + 5440);
F334::run($t119, $t120, $t121);
__storeI64($l0 + 5440, 0);
__storeI64($l0 + 5432, 0);
__storeI64($l0 + 5424, 0);
} while (false);
$t122 = __loadI32($l0 + 5448);
$t123 = __loadI64($l0 + 5456);
$t124 = __loadI64($l0 + 5464);
F450::run($t122, $t123, $t124);
__storeI64($l7 + 16, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7, 0);
$t125 = __loadI32($l0 + 7152);
$t126 = __loadI64($l0 + 7160);
$t127 = __loadI64($l0 + 7168);
F154::run($t125, $t126, $t127);
__storeI64($l0 + 7168, 0);
__storeI64($l0 + 7160, 0);
__storeI64($l0 + 7152, 0);
$t128 = __loadI32($l0 + 7176);
$t129 = __loadI64($l0 + 7184);
$t130 = __loadI64($l0 + 7192);
F154::run($t128, $t129, $t130);
__storeI64($l0 + 7192, 0);
__storeI64($l0 + 7184, 0);
__storeI64($l0 + 7176, 0);
$t131 = __loadI32($l0 + 7128);
$t132 = __loadI64($l0 + 7136);
$t133 = __loadI64($l0 + 7144);
F154::run($t131, $t132, $t133);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$__bloodpdfEngineG0 = ($l3 + 14592) & 0xFFFFFFFF;
}
}
