<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1904 {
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
$l24 = 0.0;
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
$l4 = ($__bloodpdfEngineG0 - 4000) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
$t0 = __loadI64($l0 + 152);
$l5 = $t0;
$t1 = !__ltu64($l1, $l5);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 144);
$l6 = $t2;
$l7 = ($l6 + (__mul32($l1, 28))) & 0xFFFFFFFF;
$t3 = __loadI328U($l7 + 27);
$l8 = $t3;
$t4 = __loadI32($l7 + 16);
$l9 = $t4;
$t5 = __loadI32($l7 + 12);
$l10 = $t5;
$t6 = __loadI32($l7);
$l11 = $t6;
$t7 = __loadI3216U($l7 + 24);
$l12 = $t7;
do {
$t8 = F1900::run($l0, $l1);
$t9 = (($t8 & 1) === 0);
if ($t9) { break 1; }
__storeI64($l4 + 3824, 0);
__storeI64($l4 + 3816, 6);
__storeI32($l4 + 3812, 0);
__storeI32($l4 + 3808, 264658);
__storeI64($l4 + 3800, 0);
__storeI64($l4 + 3792, 5);
__storeI32($l4 + 3788, 0);
__storeI32($l4 + 3784, 269094);
$l13 = (($l4 + 3736) & 0xFFFFFFFF) | 4;
$l7 = ($l4 + 3784) & 0xFFFFFFFF;
$l14 = (($l4 + 3976) & 0xFFFFFFFF);
$l15 = 2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = ($l15 === 0);
if ($t10) { break 2; }
F157::run(($l4 + 1376) & 0xFFFFFFFF, $l0, $l1, $l7);
do {
do {
$t11 = __loadI328U($l4 + 1376);
$t12 = $t11;
if ($t12) { break 1; }
$l16 = 0;
$l17 = 0;
$l18 = 309776;
$l19 = 0;
break 2;
} while (false);
$t13 = __loadI64($l4 + 1400);
$l19 = $t13;
$t14 = __loadI64($l4 + 1392);
$l16 = $t14;
$t15 = __loadI32($l4 + 1388);
$l17 = $t15;
$t16 = __loadI32($l4 + 1384);
$l18 = $t16;
} while (false);
__storeI64($l4 + 2576, $l19);
__storeI64($l4 + 2568, $l16);
__storeI32($l4 + 2564, $l17);
__storeI32($l4 + 2560, $l18);
F59::run(($l4 + 1232) & 0xFFFFFFFF, ($l4 + 2560) & 0xFFFFFFFF);
$t17 = __loadI64($l4 + 1248);
$l16 = $t17;
$t18 = __loadI64($l4 + 1240);
$l19 = $t18;
$t19 = __loadI32($l4 + 1236);
$l17 = $t19;
$t20 = __loadI32($l4 + 1232);
$l18 = $t20;
do {
$t21 = __loadI64($l4 + 2576);
$t22 = ($t21 < 1);
if ($t22) { break 1; }
F61::run(($l4 + 2560) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 3764, $l17);
__storeI32($l4 + 3760, $l18);
__storeI64($l4 + 3776, $l16);
__storeI64($l4 + 3768, $l19);
do {
do {
do {
do {
$t23 = (((($l16 < -6917529027641081856)) ? ((__shru64($l16, 56)) & 31) : $l19) === 0);
if ($t23) { break 1; }
__storeI64($l4 + 2552, 0);
__storeI64($l4 + 2544, 1);
__storeI32($l4 + 2540, 0);
__storeI32($l4 + 2536, 301597);
$t24 = F165::run(($l4 + 3760) & 0xFFFFFFFF, ($l4 + 2536) & 0xFFFFFFFF);
$t25 = (($t24 & 1) === 0);
if ($t25) { break 2; }
} while (false);
$t26 = ($l16 < 1);
if ($t26) { break 3; }
$l17 = ($l4 + 3760) & 0xFFFFFFFF;
break 2;
} while (false);
F77::run(($l4 + 1216) & 0xFFFFFFFF, ($l4 + 3760) & 0xFFFFFFFF);
do {
do {
$t27 = __loadI64($l4 + 1216);
$t28 = (((int)(($t27 === 0))) === 0);
if ($t28) { break 1; }
$l17 = ($l4 + 3760) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l13, 0);
__storeI64($l13 + 8, 0);
__storeI32($l13 + 16, 0);
__storeI32($l4 + 3736, 309776);
F300::run(($l4 + 3760) & 0xFFFFFFFF, ($l4 + 3736) & 0xFFFFFFFF);
do {
$t29 = __loadI64($l4 + 3776);
$t30 = ($t29 < 1);
if ($t30) { break 1; }
F61::run(($l4 + 3760) & 0xFFFFFFFF);
} while (false);
$t31 = __loadI64($l4 + 3744);
$l16 = $t31;
do {
$t32 = __loadI64($l4 + 3752);
$l19 = $t32;
$t33 = ($l19 < 1);
if ($t33) { break 1; }
$l20 = __add64($l16, 2);
$t34 = __ltu64($l19, $l20);
if ($t34) { break 1; }
$t35 = __loadI32($l4 + 3736);
__storeI3216((($t35 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF), 30832);
__storeI64($l4 + 3744, $l20);
$l17 = ($l4 + 3736) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l4 + 3992, $l19);
__storeI64($l4 + 3984, $l16);
$t36 = __loadI64($l4 + 3736);
__storeI64($l4 + 3976, $t36);
F301::run(($l4 + 1192) & 0xFFFFFFFF, $l14, 263190, 2, 1879813331);
$t37 = __loadI64($l4 + 1208);
__storeI64($l4 + 3752, $t37);
$t38 = __loadI64($l4 + 1200);
__storeI64($l4 + 3744, $t38);
$t39 = __loadI64($l4 + 1192);
__storeI64($l4 + 3736, $t39);
$l17 = ($l4 + 3736) & 0xFFFFFFFF;
} while (false);
$t40 = __loadI64($l17 + 16);
$l16 = $t40;
__storeI64($l4 + 2624, $l16);
$t41 = __loadI64($l17 + 8);
$l19 = $t41;
__storeI64($l4 + 2616, $l19);
$t42 = __loadI64($l17);
$l20 = $t42;
__storeI64($l4 + 2608, $l20);
__storeI64($l4 + 3712, $l20);
__storeI64($l4 + 3720, $l19);
__storeI64($l4 + 3728, $l16);
F1944::run($l3, $l7, ($l4 + 2608) & 0xFFFFFFFF, 0);
$t43 = __loadI64($l4 + 3728);
$t44 = ($t43 <= 0);
if ($t44) { break 2; }
$l17 = ($l4 + 3712) & 0xFFFFFFFF;
} while (false);
F61::run($l17);
} while (false);
$l15 = __add64($l15, -1);
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1945::run(($l4 + 3784) & 0xFFFFFFFF);
} while (false);
$t45 = (($l8 & 1) === 0);
if ($t45) { break 2; }
$l11 = (($l4 + 3640) & 0xFFFFFFFF) | 4;
$l15 = $l9;
$l16 = $l10;
$l21 = (($l4 + 3952) & 0xFFFFFFFF);
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t46 = ($l15 === 0);
if ($t46) { break 4; }
F967::run(($l4 + 160) & 0xFFFFFFFF, $l0, $l16);
$t47 = __loadI64($l4 + 176);
$l20 = $t47;
__storeI64($l4 + 2528, $l20);
$t48 = __loadI64($l4 + 168);
__storeI64($l4 + 2520, $t48);
$t49 = __loadI64($l4 + 160);
__storeI64($l4 + 2512, $t49);
F60::run(($l4 + 136) & 0xFFFFFFFF, ($l4 + 2512) & 0xFFFFFFFF);
$t50 = __loadI64($l4 + 152);
$l19 = $t50;
$t51 = __loadI64($l4 + 144);
$l5 = $t51;
$t52 = __loadI32($l4 + 140);
$l17 = $t52;
$t53 = __loadI32($l4 + 136);
$l18 = $t53;
do {
$t54 = ($l20 < 1);
if ($t54) { break 1; }
F61::run(($l4 + 2512) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3704, $l19);
__storeI64($l4 + 3696, $l5);
__storeI32($l4 + 3692, $l17);
__storeI32($l4 + 3688, $l18);
__storeI64($l4 + 2504, 0);
__storeI64($l4 + 2496, 97);
__storeI32($l4 + 2488, 283750);
__storeI32($l4 + 2492, 0);
do {
do {
do {
$t55 = F58::run(($l4 + 2488) & 0xFFFFFFFF, ($l4 + 3688) & 0xFFFFFFFF);
$l18 = $t55;
$t56 = (__s32($l18) < __s32(0));
if ($t56) { break 1; }
F1007::run(($l4 + 64) & 0xFFFFFFFF, $l0, $l16);
$t57 = __loadI64($l4 + 80);
__storeI64($l4 + 2480, $t57);
$t58 = __loadI64($l4 + 72);
__storeI64($l4 + 2472, $t58);
$t59 = __loadI64($l4 + 64);
__storeI64($l4 + 2464, $t59);
F59::run(($l4 + 40) & 0xFFFFFFFF, ($l4 + 2464) & 0xFFFFFFFF);
$t60 = __loadI64($l4 + 56);
$l20 = $t60;
$t61 = __loadI64($l4 + 48);
$l5 = $t61;
$t62 = __loadI32($l4 + 44);
$l17 = $t62;
$t63 = __loadI32($l4 + 40);
$l1 = $t63;
do {
$t64 = __loadI64($l4 + 2480);
$t65 = ($t64 < 1);
if ($t65) { break 1; }
F61::run(($l4 + 2464) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3680, $l20);
__storeI64($l4 + 3672, $l5);
__storeI32($l4 + 3668, $l17);
__storeI32($l4 + 3664, $l1);
$l17 = ($l4 + 3664) & 0xFFFFFFFF;
do {
$t66 = ($l18 >= 3);
if ($t66) { break 1; }
F77::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 3664) & 0xFFFFFFFF);
$t67 = __loadI64($l4 + 24);
$t68 = ($t67 === 0);
if ($t68) { break 1; }
__storeI64($l11, 0);
__storeI64($l11 + 8, 0);
__storeI32($l11 + 16, 0);
__storeI32($l4 + 3640, 309776);
F300::run(($l4 + 3664) & 0xFFFFFFFF, ($l4 + 3640) & 0xFFFFFFFF);
do {
$t69 = __loadI64($l4 + 3680);
$t70 = ($t69 < 1);
if ($t70) { break 1; }
F61::run(($l4 + 3664) & 0xFFFFFFFF);
} while (false);
$t71 = __loadI64($l4 + 3648);
$l20 = $t71;
do {
$t72 = __loadI64($l4 + 3656);
$l5 = $t72;
$t73 = ($l5 < 1);
if ($t73) { break 1; }
$l14 = __add64($l20, 2);
$t74 = __ltu64($l5, $l14);
if ($t74) { break 1; }
$t75 = __loadI32($l4 + 3640);
__storeI3216((($t75 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF), 30832);
__storeI64($l4 + 3648, $l14);
$l17 = ($l4 + 3640) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l4 + 3968, $l5);
__storeI64($l4 + 3960, $l20);
$t76 = __loadI64($l4 + 3640);
__storeI64($l4 + 3952, $t76);
F301::run($l4, $l21, 263190, 2, 1879813331);
$t77 = __loadI64($l4 + 16);
__storeI64($l4 + 3656, $t77);
$t78 = __loadI64($l4 + 8);
__storeI64($l4 + 3648, $t78);
$t79 = __loadI64($l4);
__storeI64($l4 + 3640, $t79);
$l17 = ($l4 + 3640) & 0xFFFFFFFF;
} while (false);
$t80 = __loadI64($l17 + 16);
$l20 = $t80;
__storeI64($l4 + 2600, $l20);
$t81 = __loadI64($l17 + 8);
$l5 = $t81;
__storeI64($l4 + 2592, $l5);
$t82 = __loadI64($l17);
$l14 = $t82;
__storeI64($l4 + 2584, $l14);
__storeI64($l4 + 3616, $l14);
__storeI64($l4 + 3624, $l5);
__storeI64($l4 + 3632, $l20);
F1944::run($l3, ($l4 + 3688) & 0xFFFFFFFF, ($l4 + 2584) & 0xFFFFFFFF, $l7);
do {
$t83 = __loadI64($l4 + 3632);
$t84 = ($t83 < 1);
if ($t84) { break 1; }
F61::run(($l4 + 3616) & 0xFFFFFFFF);
} while (false);
$t85 = ($l19 >= 1);
if ($t85) { break 2; }
break 3;
} while (false);
__storeI64($l4 + 2456, 0);
__storeI64($l4 + 2448, 393);
__storeI32($l4 + 2444, 0);
__storeI32($l4 + 2440, 291132);
do {
$t86 = F1018::run(($l4 + 2440) & 0xFFFFFFFF, ($l4 + 3688) & 0xFFFFFFFF);
$t87 = $t86 & 1;
if ($t87) { break 1; }
$t88 = ($l19 >= 1);
if ($t88) { break 2; }
break 3;
} while (false);
F1007::run(($l4 + 112) & 0xFFFFFFFF, $l0, $l16);
$t89 = __loadI64($l4 + 128);
__storeI64($l4 + 2432, $t89);
$t90 = __loadI64($l4 + 120);
__storeI64($l4 + 2424, $t90);
$t91 = __loadI64($l4 + 112);
__storeI64($l4 + 2416, $t91);
F59::run(($l4 + 88) & 0xFFFFFFFF, ($l4 + 2416) & 0xFFFFFFFF);
$t92 = __loadI64($l4 + 104);
$l20 = $t92;
$t93 = __loadI64($l4 + 96);
$l5 = $t93;
$t94 = __loadI32($l4 + 92);
$l17 = $t94;
$t95 = __loadI32($l4 + 88);
$l18 = $t95;
do {
$t96 = __loadI64($l4 + 2432);
$t97 = ($t96 < 1);
if ($t97) { break 1; }
F61::run(($l4 + 2416) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 3596, $l17);
__storeI32($l4 + 3592, $l18);
__storeI64($l4 + 3608, $l20);
__storeI64($l4 + 3600, $l5);
do {
$t98 = (((($l20 < -6917529027641081856)) ? ((__shru64($l20, 56)) & 31) : $l5) === 0);
if ($t98) { break 1; }
F1944::run($l3, ($l4 + 3688) & 0xFFFFFFFF, ($l4 + 3592) & 0xFFFFFFFF, $l7);
do {
$t99 = ($l20 < 1);
if ($t99) { break 1; }
F61::run(($l4 + 3592) & 0xFFFFFFFF);
} while (false);
$t100 = ($l19 >= 1);
if ($t100) { break 2; }
break 3;
} while (false);
do {
$t101 = ($l20 < 1);
if ($t101) { break 1; }
F61::run(($l4 + 3592) & 0xFFFFFFFF);
} while (false);
$t102 = ($l19 < 1);
if ($t102) { break 2; }
} while (false);
F61::run(($l4 + 3688) & 0xFFFFFFFF);
} while (false);
$l16 = __add64($l16, 1);
$l15 = __add64($l15, -1);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(939906665, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t103 = __loadI64($l0 + 224);
$l14 = $t103;
$t104 = !__ltu64($l12, $l14);
if ($t104) { break 1; }
$t105 = __loadI32($l0 + 216);
$l8 = $t105;
$l7 = ($l8 + (__mul32($l12, 24))) & 0xFFFFFFFF;
$t106 = __loadI32($l7);
$t107 = __loadI64($l7 + 16);
$l16 = $t107;
$l17 = (int)(($l16 < -6917529027641081856));
$l22 = ($l17) ? $l7 : $t106;
do {
do {
$t108 = __loadI64($l7 + 8);
$l20 = ($l17) ? ((__shru64($l16, 56)) & 31) : $t108;
$t109 = ($l20 === 0);
if ($t109) { break 1; }
$t110 = __loadI328S($l22);
$t111 = (__s32($t110) <= __s32(4294967231));
if ($t111) { break 2; }
} while (false);
__storeI64($l4 + 3572, 0);
__storeI32($l4 + 3568, 309776);
__storeI64($l4 + 3580, 0);
$l23 = 0;
__storeI32($l4 + 3588, 0);
__storeI64($l4 + 3548, 0);
__storeI32($l4 + 3544, 309776);
__storeI64($l4 + 3556, 0);
__storeI32($l4 + 3564, 0);
do {
$t112 = $l9;
if ($t112) { break 1; }
$l7 = 1;
$l24 = 0.0;
$l17 = 0;
$l9 = 0;
$l10 = 0;
break 4;
} while (false);
$l17 = __mul32($l10, 12);
$l25 = ($l2 + 2208) & 0xFFFFFFFF;
$l26 = ((($l4 + 3104) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l12 = ($l14 & 0xFFFFFFFF);
$l27 = (($l4 + 3352) & 0xFFFFFFFF) | 4;
$l28 = (($l4 + 3280) & 0xFFFFFFFF) | 4;
$l29 = (($l4 + 3232) & 0xFFFFFFFF) | 4;
$l15 = $l9;
$l16 = $l10;
$l30 = (($l4 + 3928) & 0xFFFFFFFF);
$l31 = (($l4 + 3904) & 0xFFFFFFFF);
$l32 = (($l4 + 3880) & 0xFFFFFFFF);
$l21 = __add64($l20, -2);
$l23 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l9 = 0;
$l10 = 0;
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
$t113 = ($l15 === 0);
if ($t113) { break 1; }
$t114 = __loadI64($l0 + 176);
$t115 = !__ltu64($l16, $t114);
if ($t115) { break 1; }
$t116 = __loadI32($l0 + 168);
$t117 = __loadI32((($t116 + $l17) & 0xFFFFFFFF));
$l7 = $t117;
$t118 = ($l7 >= $l12);
if ($t118) { break 2; }
$l7 = ($l8 + (__mul32($l7, 24))) & 0xFFFFFFFF;
$t119 = __loadI32($l7);
$t120 = __loadI64($l7 + 16);
$l19 = $t120;
$l13 = (int)(($l19 < -6917529027641081856));
$l18 = ($l13) ? $l7 : $t119;
do {
$t121 = __loadI64($l7 + 8);
$l19 = ($l13) ? ((__shru64($l19, 56)) & 31) : $t121;
$t122 = ($l19 === 0);
if ($t122) { break 1; }
$t123 = __loadI328S($l18);
$t124 = (__s32($t123) <= __s32(4294967231));
if ($t124) { break 4; }
} while (false);
__storeI64($l4 + 2408, 0);
__storeI64($l4 + 2400, 93);
__storeI32($l4 + 2396, 0);
__storeI32($l4 + 2392, 283848);
__storeI64($l4 + 1368, -5764607523034234880);
__storeI64($l4 + 1360, $l19);
__storeI32($l4 + 1356, 0);
__storeI32($l4 + 1352, $l18);
$t125 = F58::run(($l4 + 2392) & 0xFFFFFFFF, ($l4 + 1352) & 0xFFFFFFFF);
$l7 = $t125;
$t126 = (__s32($l7) < __s32(0));
if ($t126) { break 41; }
F1007::run(($l4 + 1168) & 0xFFFFFFFF, $l0, $l16);
$t127 = __loadI64($l4 + 1184);
$l19 = $t127;
__storeI64($l4 + 3536, $l19);
$t128 = __loadI64($l4 + 1176);
__storeI64($l4 + 3528, $t128);
$t129 = __loadI64($l4 + 1168);
__storeI64($l4 + 3520, $t129);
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
do {
$t130 = $l7;
if ($t130 === 0) { break 1; } elseif ($t130 === 1) { break 2; } elseif ($t130 === 2) { break 3; } elseif ($t130 === 3) { break 4; } elseif ($t130 === 4) { break 5; } elseif ($t130 === 5) { break 6; } elseif ($t130 === 6) { break 7; } elseif ($t130 === 7) { break 8; } elseif ($t130 === 8) { break 9; } elseif ($t130 === 9) { break 11; } elseif ($t130 === 10) { break 12; } elseif ($t130 === 11) { break 15; } elseif ($t130 === 12) { break 13; } elseif ($t130 === 13) { break 14; } else { break 16; }
} while (false);
F59::run(($l4 + 520) & 0xFFFFFFFF, ($l4 + 3520) & 0xFFFFFFFF);
$t131 = __loadI64($l4 + 536);
$l19 = $t131;
__storeI64($l4 + 3512, $l19);
$t132 = __loadI64($l4 + 528);
$l36 = $t132;
__storeI64($l4 + 3504, $l36);
$t133 = __loadI64($l4 + 520);
__storeI64($l4 + 3496, $t133);
do {
$t134 = __loadI64($l4 + 3536);
$t135 = ($t134 < 1);
if ($t135) { break 1; }
F61::run(($l4 + 3520) & 0xFFFFFFFF);
} while (false);
do {
$t136 = (((($l19 < -6917529027641081856)) ? ((__shru64($l19, 56)) & 31) : $l36) === 0);
if ($t136) { break 1; }
do {
$t137 = __loadI64($l2 + 2224);
$t138 = ($t137 < 1);
if ($t138) { break 1; }
F61::run($l25);
} while (false);
$t139 = __loadI64($l4 + 3512);
__storeI64($l25 + 16, $t139);
$t140 = __loadI64($l4 + 3504);
__storeI64($l25 + 8, $t140);
$t141 = __loadI64($l4 + 3496);
__storeI64($l25, $t141);
break 57;
} while (false);
$t142 = ($l19 < 1);
if ($t142) { break 56; }
F61::run(($l4 + 3496) & 0xFFFFFFFF);
break 56;
} while (false);
F59::run(($l4 + 568) & 0xFFFFFFFF, ($l4 + 3520) & 0xFFFFFFFF);
$t143 = __loadI64($l4 + 584);
$l36 = $t143;
$t144 = __loadI64($l4 + 576);
$l19 = $t144;
$t145 = __loadI32($l4 + 572);
$l7 = $t145;
$t146 = __loadI32($l4 + 568);
$l18 = $t146;
do {
$t147 = __loadI64($l4 + 3536);
$t148 = ($t147 < 1);
if ($t148) { break 1; }
F61::run(($l4 + 3520) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2376, $l19);
__storeI32($l4 + 2372, $l7);
__storeI32($l4 + 2368, $l18);
__storeI64($l4 + 2384, $l36);
F60::run(($l4 + 544) & 0xFFFFFFFF, ($l4 + 2368) & 0xFFFFFFFF);
$t149 = __loadI64($l4 + 560);
$l19 = $t149;
$t150 = __loadI64($l4 + 552);
$l37 = $t150;
$t151 = __loadI32($l4 + 548);
$l18 = $t151;
$t152 = __loadI32($l4 + 544);
$l7 = $t152;
do {
$t153 = ($l36 < 1);
if ($t153) { break 1; }
F61::run(($l4 + 2368) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 3476, $l18);
__storeI32($l4 + 3472, $l7);
__storeI64($l4 + 3488, $l19);
__storeI64($l4 + 3480, $l37);
$l18 = 0;
do {
$l13 = (int)(($l19 < -6917529027641081856));
$l36 = __add64((($l13) ? ((__shru64($l19, 56)) & 31) : $l37), -3);
$t154 = __ltu64(1, $l36);
if ($t154) { break 1; }
do {
do {
$t155 = ($l36 & 0xFFFFFFFF);
if ($t155 === 0) { break 1; } elseif ($t155 === 1) { break 2; } else { break 1; }
} while (false);
do {
$l7 = ($l13) ? (($l4 + 3472) & 0xFFFFFFFF) : $l7;
$t156 = F20::run($l7, 268031, 3);
$t157 = ($t156 === 0);
if ($t157) { break 1; }
$t158 = F20::run($l7, 266017, 3);
$t159 = $t158;
if ($t159) { break 3; }
do {
$t160 = ($l19 < 1);
if ($t160) { break 1; }
F61::run(($l4 + 3472) & 0xFFFFFFFF);
} while (false);
__storeI3216($l2 + 2917, 0);
$l35 = 1;
break 58;
} while (false);
do {
$t161 = ($l19 < 1);
if ($t161) { break 1; }
F61::run(($l4 + 3472) & 0xFFFFFFFF);
} while (false);
$l35 = 1;
__storeI3216($l2 + 2917, 1);
break 57;
} while (false);
$t162 = __loadI32((($l13) ? (($l4 + 3472) & 0xFFFFFFFF) : $l7));
$l18 = (int)(($t162 === 1869903201));
} while (false);
do {
$t163 = ($l19 < 1);
if ($t163) { break 1; }
F61::run(($l4 + 3472) & 0xFFFFFFFF);
} while (false);
$t164 = ($l18 === 0);
if ($t164) { break 55; }
$l35 = 1;
__storeI328($l2 + 2918, 1);
break 55;
} while (false);
$t165 = ($l20 === 2);
if ($t165) { break 47; }
break 48;
} while (false);
F59::run(($l4 + 640) & 0xFFFFFFFF, ($l4 + 3520) & 0xFFFFFFFF);
$t166 = __loadI64($l4 + 656);
$l36 = $t166;
$t167 = __loadI64($l4 + 648);
$l19 = $t167;
$t168 = __loadI32($l4 + 644);
$l7 = $t168;
$t169 = __loadI32($l4 + 640);
$l18 = $t169;
do {
$t170 = __loadI64($l4 + 3536);
$t171 = ($t170 < 1);
if ($t171) { break 1; }
F61::run(($l4 + 3520) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2304, $l19);
__storeI32($l4 + 2300, $l7);
__storeI32($l4 + 2296, $l18);
__storeI64($l4 + 2312, $l36);
F60::run(($l4 + 616) & 0xFFFFFFFF, ($l4 + 2296) & 0xFFFFFFFF);
$t172 = __loadI64($l4 + 632);
$l19 = $t172;
$t173 = __loadI64($l4 + 624);
$l37 = $t173;
$t174 = __loadI32($l4 + 620);
$l18 = $t174;
$t175 = __loadI32($l4 + 616);
$l7 = $t175;
do {
$t176 = ($l36 < 1);
if ($t176) { break 1; }
F61::run(($l4 + 2296) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3464, $l19);
__storeI64($l4 + 3456, $l37);
__storeI32($l4 + 3452, $l18);
__storeI32($l4 + 3448, $l7);
do {
$t177 = __ltu64(3, $l21);
if ($t177) { break 1; }
do {
do {
$t178 = ($l21 & 0xFFFFFFFF);
if ($t178 === 0) { break 1; } elseif ($t178 === 1) { break 3; } elseif ($t178 === 2) { break 3; } elseif ($t178 === 3) { break 2; } else { break 1; }
} while (false);
$t179 = __loadI3216U($l22);
$t180 = ($t179 !== 29288);
if ($t180) { break 2; }
do {
$t181 = __loadI64($l4 + 3560);
$t182 = ($t181 < 1);
if ($t182) { break 1; }
F61::run(($l4 + 3544) & 0xFFFFFFFF);
} while (false);
$t183 = __loadI64($l4 + 3464);
__storeI64($l4 + 3560, $t183);
$t184 = __loadI64($l4 + 3456);
__storeI64($l4 + 3552, $t184);
$t185 = __loadI64($l4 + 3448);
__storeI64($l4 + 3544, $t185);
break 55;
} while (false);
$t186 = F20::run($l22, 271143, 5);
$t187 = ($t186 === 0);
if ($t187) { break 46; }
} while (false);
do {
$l18 = (int)(($l19 < -6917529027641081856));
$t188 = ((($l18) ? ((__shru64($l19, 56)) & 31) : $l37) !== 6);
if ($t188) { break 1; }
$t189 = F20::run(($l18) ? (($l4 + 3448) & 0xFFFFFFFF) : $l7, 266334, 6);
$t190 = $t189;
if ($t190) { break 1; }
do {
$t191 = ($l19 < 1);
if ($t191) { break 1; }
F61::run(($l4 + 3448) & 0xFFFFFFFF);
} while (false);
F1946::run($l3, 267506, 0, 10, 0, 266326, 0, 14, 0, $l10);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$t192 = $l10;
if ($t192) { break 54; }
F38::run(939906665, 385);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l4 + 2288, 0);
__storeI64($l4 + 2280, 20);
__storeI32($l4 + 2276, 0);
__storeI32($l4 + 2272, 279313);
do {
$t193 = F1018::run(($l4 + 2272) & 0xFFFFFFFF, ($l4 + 3448) & 0xFFFFFFFF);
$t194 = (($t193 & 1) === 0);
if ($t194) { break 1; }
F1947::run($l3, 267506, 0, 10, 0, ($l4 + 3448) & 0xFFFFFFFF, $l10);
do {
$t195 = ($l19 < 1);
if ($t195) { break 1; }
F61::run(($l4 + 3448) & 0xFFFFFFFF);
} while (false);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$t196 = $l10;
if ($t196) { break 54; }
F38::run(939906665, 400);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t197 = ($l19 < 1);
if ($t197) { break 53; }
F61::run(($l4 + 3448) & 0xFFFFFFFF);
break 53;
} while (false);
__storeI64($l4 + 2264, 0);
__storeI64($l4 + 2256, 28);
__storeI32($l4 + 2252, 0);
__storeI32($l4 + 2248, 282116);
__storeI64($l4 + 1344, -5764607523034234880);
__storeI64($l4 + 1336, $l20);
__storeI32($l4 + 1332, 0);
__storeI32($l4 + 1328, $l22);
do {
do {
$t198 = F1018::run(($l4 + 2248) & 0xFFFFFFFF, ($l4 + 1328) & 0xFFFFFFFF);
$t199 = (($t198 & 1) === 0);
if ($t199) { break 1; }
F59::run(($l4 + 688) & 0xFFFFFFFF, ($l4 + 3520) & 0xFFFFFFFF);
$t200 = __loadI64($l4 + 704);
$l19 = $t200;
$t201 = __loadI64($l4 + 696);
$l36 = $t201;
$t202 = __loadI32($l4 + 692);
$l7 = $t202;
$t203 = __loadI32($l4 + 688);
$l18 = $t203;
do {
$t204 = __loadI64($l4 + 3536);
$t205 = ($t204 < 1);
if ($t205) { break 1; }
F61::run(($l4 + 3520) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2232, $l36);
__storeI32($l4 + 2228, $l7);
__storeI32($l4 + 2224, $l18);
__storeI64($l4 + 2240, $l19);
F60::run(($l4 + 664) & 0xFFFFFFFF, ($l4 + 2224) & 0xFFFFFFFF);
$t206 = __loadI64($l4 + 680);
$l36 = $t206;
$t207 = __loadI64($l4 + 672);
$l37 = $t207;
$t208 = __loadI32($l4 + 668);
$l7 = $t208;
$t209 = __loadI32($l4 + 664);
$l18 = $t209;
do {
$t210 = ($l19 < 1);
if ($t210) { break 1; }
F61::run(($l4 + 2224) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3440, $l36);
__storeI64($l4 + 3432, $l37);
__storeI32($l4 + 3428, $l7);
__storeI32($l4 + 3424, $l18);
__storeI64($l4 + 2216, 0);
__storeI64($l4 + 2208, 28);
__storeI32($l4 + 2204, 0);
__storeI32($l4 + 2200, 291989);
$t211 = F1018::run(($l4 + 2200) & 0xFFFFFFFF, ($l4 + 3424) & 0xFFFFFFFF);
$t212 = (($t211 & 1) === 0);
if ($t212) { break 2; }
F1947::run($l3, 267517, 0, 14, 0, ($l4 + 3424) & 0xFFFFFFFF, $l10);
do {
$t213 = ($l36 < 1);
if ($t213) { break 1; }
F61::run(($l4 + 3424) & 0xFFFFFFFF);
} while (false);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$t214 = ($l10 === 0);
if ($t214) { break 17; }
$l9 = 1;
break 54;
} while (false);
$t215 = __loadI64($l4 + 3536);
$t216 = ($t215 < 1);
if ($t216) { break 53; }
F61::run(($l4 + 3520) & 0xFFFFFFFF);
break 53;
} while (false);
$t217 = ($l36 < 1);
if ($t217) { break 52; }
F61::run(($l4 + 3424) & 0xFFFFFFFF);
break 52;
} while (false);
F59::run(($l4 + 712) & 0xFFFFFFFF, ($l4 + 3520) & 0xFFFFFFFF);
$t218 = __loadI64($l4 + 728);
$l19 = $t218;
$t219 = __loadI64($l4 + 720);
$l36 = $t219;
$t220 = __loadI32($l4 + 716);
$l7 = $t220;
$t221 = __loadI32($l4 + 712);
$l18 = $t221;
do {
$t222 = __loadI64($l4 + 3536);
$t223 = ($t222 < 1);
if ($t223) { break 1; }
F61::run(($l4 + 3520) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 3404, $l7);
__storeI32($l4 + 3400, $l18);
__storeI64($l4 + 3416, $l19);
__storeI64($l4 + 3408, $l36);
do {
$t224 = (((($l19 < -6917529027641081856)) ? ((__shru64($l19, 56)) & 31) : $l36) === 0);
if ($t224) { break 1; }
F1947::run($l3, 266131, 0, 16, 0, ($l4 + 3400) & 0xFFFFFFFF, $l10);
do {
$t225 = ($l19 < 1);
if ($t225) { break 1; }
F61::run(($l4 + 3400) & 0xFFFFFFFF);
} while (false);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$t226 = $l10;
if ($t226) { break 52; }
F38::run(939906665, 447);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t227 = ($l19 < 1);
if ($t227) { break 51; }
F61::run(($l4 + 3400) & 0xFFFFFFFF);
break 51;
} while (false);
$t228 = ($l20 === 5);
if ($t228) { break 35; }
break 36;
} while (false);
__storeI64($l4 + 2168, 0);
__storeI64($l4 + 2160, 24);
__storeI32($l4 + 2156, 0);
__storeI32($l4 + 2152, 284661);
__storeI64($l4 + 1296, -5764607523034234880);
__storeI64($l4 + 1288, $l20);
__storeI32($l4 + 1284, 0);
__storeI32($l4 + 1280, $l22);
$t229 = F1018::run(($l4 + 2152) & 0xFFFFFFFF, ($l4 + 1280) & 0xFFFFFFFF);
$t230 = (($t229 & 1) === 0);
if ($t230) { break 2; }
break 33;
} while (false);
__storeI64($l4 + 2144, 0);
__storeI64($l4 + 2136, 20);
__storeI32($l4 + 2132, 0);
__storeI32($l4 + 2128, 290410);
__storeI64($l4 + 1320, -5764607523034234880);
__storeI64($l4 + 1312, $l20);
__storeI32($l4 + 1308, 0);
__storeI32($l4 + 1304, $l22);
$t231 = F1018::run(($l4 + 2128) & 0xFFFFFFFF, ($l4 + 1304) & 0xFFFFFFFF);
$t232 = $t231 & 1;
if ($t232) { break 32; }
} while (false);
$t233 = __loadI64($l4 + 3536);
$t234 = ($t233 < 1);
if ($t234) { break 47; }
F61::run(($l4 + 3520) & 0xFFFFFFFF);
break 47;
} while (false);
$t235 = ($l20 === 5);
if ($t235) { break 21; }
break 22;
} while (false);
$t236 = ($l20 === 2);
if ($t236) { break 18; }
break 19;
} while (false);
$t237 = ($l20 === 2);
if ($t237) { break 14; }
break 15;
} while (false);
$t238 = ($l20 === 5);
if ($t238) { break 7; }
break 8;
} while (false);
do {
$t239 = ($l19 < 1);
if ($t239) { break 1; }
F61::run(($l4 + 3520) & 0xFFFFFFFF);
} while (false);
$t240 = ($l20 !== 2);
if ($t240) { break 42; }
$t241 = __loadI3216U($l22);
$l23 = ((int)(($t241 === 29288))) | $l23;
break 42;
} while (false);
$t242 = ($l19 < 1);
if ($t242) { break 41; }
F61::run(($l4 + 3520) & 0xFFFFFFFF);
break 41;
} while (false);
$l7 = $l35 ^ 1;
$l17 = (int)((($l33 & 255) === 1));
$l24 = \unpack('e', \pack('q', $l34))[1];
break 44;
} while (false);
F41::run(939906665, 200);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(939906665, 200);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 424);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t243 = F20::run($l22, 271143, 5);
$t244 = $t243;
if ($t244) { break 1; }
F59::run(($l4 + 1144) & 0xFFFFFFFF, ($l4 + 3520) & 0xFFFFFFFF);
$t245 = __loadI64($l4 + 1160);
$l19 = $t245;
$t246 = __loadI64($l4 + 1152);
$l36 = $t246;
$t247 = __loadI32($l4 + 1148);
$l7 = $t247;
$t248 = __loadI32($l4 + 1144);
$l18 = $t248;
do {
$t249 = __loadI64($l4 + 3536);
$t250 = ($t249 < 1);
if ($t250) { break 1; }
F61::run(($l4 + 3520) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1944, $l36);
__storeI32($l4 + 1940, $l7);
__storeI32($l4 + 1936, $l18);
__storeI64($l4 + 1952, $l19);
F60::run(($l4 + 1120) & 0xFFFFFFFF, ($l4 + 1936) & 0xFFFFFFFF);
$t251 = __loadI64($l4 + 1136);
$l36 = $t251;
$t252 = __loadI64($l4 + 1128);
$l37 = $t252;
$t253 = __loadI32($l4 + 1124);
$l7 = $t253;
$t254 = __loadI32($l4 + 1120);
$l18 = $t254;
do {
$t255 = ($l19 < 1);
if ($t255) { break 1; }
F61::run(($l4 + 1936) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3168, $l37);
__storeI32($l4 + 3164, $l7);
__storeI32($l4 + 3160, $l18);
__storeI64($l4 + 1928, 0);
__storeI64($l4 + 1920, 27);
__storeI32($l4 + 1916, 0);
__storeI32($l4 + 1912, 291781);
__storeI64($l4 + 3176, $l36);
$t256 = F1018::run(($l4 + 1912) & 0xFFFFFFFF, ($l4 + 3160) & 0xFFFFFFFF);
$l7 = $t256;
do {
$t257 = ($l36 < 1);
if ($t257) { break 1; }
F61::run(($l4 + 3160) & 0xFFFFFFFF);
} while (false);
$t258 = (($l7 & 1) === 0);
if ($t258) { break 36; }
F1946::run($l3, 270274, 0, 15, 0, 270281, 0, 8, 0, $l10);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$t259 = ($l10 === 0);
if ($t259) { break 4; }
__storeI64($l4 + 1904, 0);
__storeI64($l4 + 1896, 6);
__storeI32($l4 + 1892, 0);
__storeI32($l4 + 1888, 266528);
F157::run(($l4 + 3104) & 0xFFFFFFFF, $l0, $l1, ($l4 + 1888) & 0xFFFFFFFF);
$t260 = __loadI328U($l4 + 3104);
$t261 = ($t260 === 0);
if ($t261) { break 3; }
$t262 = __loadI64($l26 + 16);
__storeI64($l4 + 3152, $t262);
$t263 = __loadI64($l26 + 8);
__storeI64($l4 + 3144, $t263);
$t264 = __loadI64($l26);
__storeI64($l4 + 3136, $t264);
F59::run(($l4 + 1096) & 0xFFFFFFFF, ($l4 + 3136) & 0xFFFFFFFF);
$t265 = __loadI64($l4 + 1112);
$l19 = $t265;
$t266 = __loadI64($l4 + 1104);
$l36 = $t266;
$t267 = __loadI32($l4 + 1100);
$l7 = $t267;
$t268 = __loadI32($l4 + 1096);
$l18 = $t268;
do {
$t269 = __loadI64($l4 + 3152);
$t270 = ($t269 < 1);
if ($t270) { break 1; }
F61::run(($l4 + 3136) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 3084, $l7);
__storeI32($l4 + 3080, $l18);
__storeI64($l4 + 3096, $l19);
__storeI64($l4 + 3088, $l36);
$l37 = (($l19 < -6917529027641081856)) ? ((__shru64($l19, 56)) & 31) : $l36;
$t271 = (((int)(($l37 === 0))) === 0);
if ($t271) { break 2; }
$t272 = ($l19 < 1);
if ($t272) { break 36; }
F61::run(($l4 + 3080) & 0xFFFFFFFF);
break 36;
} while (false);
$t273 = ($l19 < 1);
if ($t273) { break 35; }
F61::run(($l4 + 3520) & 0xFFFFFFFF);
break 35;
} while (false);
__storeI64($l4 + 1880, 0);
__storeI64($l4 + 1872, 2);
__storeI32($l4 + 1868, 0);
__storeI32($l4 + 1864, 263190);
do {
$t274 = F76::run(($l4 + 3080) & 0xFFFFFFFF, ($l4 + 1864) & 0xFFFFFFFF);
$t275 = (($t274 & 1) === 0);
if ($t275) { break 1; }
$l19 = __add64($l37, -2);
$t276 = __ltu64($l37, $l19);
if ($t276) { break 4; }
F78::run(($l4 + 1072) & 0xFFFFFFFF, ($l4 + 3080) & 0xFFFFFFFF, 0, $l19);
$t277 = __loadI64($l4 + 1088);
$l19 = $t277;
$t278 = __loadI64($l4 + 1080);
$l36 = $t278;
$t279 = __loadI32($l4 + 1076);
$l7 = $t279;
$t280 = __loadI32($l4 + 1072);
$l18 = $t280;
$t281 = __loadI64($l4 + 3096);
$t282 = ($t281 < 1);
if ($t282) { break 1; }
F61::run(($l4 + 3080) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1856, $l19);
__storeI64($l4 + 1848, $l36);
__storeI32($l4 + 1844, $l7);
__storeI32($l4 + 1840, $l18);
F77::run(($l4 + 1056) & 0xFFFFFFFF, ($l4 + 1840) & 0xFFFFFFFF);
$t283 = __loadI64($l4 + 1064);
$l36 = $t283;
$t284 = __loadI64($l4 + 1056);
$l19 = $t284;
do {
$t285 = __loadI64($l4 + 1856);
$t286 = ($t285 < 1);
if ($t286) { break 1; }
F61::run(($l4 + 1840) & 0xFFFFFFFF);
} while (false);
$t287 = ($l19 === 0);
if ($t287) { break 1; }
$t288 = ((\unpack('e', \pack('q', $l36))[1]) > (0.0));
if ($t288) { break 34; }
} while (false);
F1946::run($l3, 270727, 0, 12, 0, 267571, 0, 6, 0, $l10);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$t289 = $l10;
if ($t289) { break 33; }
F38::run(939906665, 749);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 704);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 730);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t290 = __loadI3216U($l22);
$t291 = ($t290 !== 29288);
if ($t291) { break 1; }
F59::run(($l4 + 1032) & 0xFFFFFFFF, ($l4 + 3520) & 0xFFFFFFFF);
$t292 = __loadI64($l4 + 1048);
$l19 = $t292;
__storeI64($l4 + 3200, $l19);
$t293 = __loadI64($l4 + 1040);
$l36 = $t293;
__storeI64($l4 + 3192, $l36);
$t294 = __loadI64($l4 + 1032);
__storeI64($l4 + 3184, $t294);
do {
$t295 = __loadI64($l4 + 3536);
$t296 = ($t295 < 1);
if ($t296) { break 1; }
F61::run(($l4 + 3520) & 0xFFFFFFFF);
} while (false);
$t297 = (((($l19 < -6917529027641081856)) ? ((__shru64($l19, 56)) & 31) : $l36) === 0);
if ($t297) { break 2; }
do {
$t298 = __loadI64($l4 + 3584);
$t299 = ($t298 < 1);
if ($t299) { break 1; }
F61::run(($l4 + 3568) & 0xFFFFFFFF);
} while (false);
$t300 = __loadI64($l4 + 3200);
__storeI64($l4 + 3584, $t300);
$t301 = __loadI64($l4 + 3192);
__storeI64($l4 + 3576, $t301);
$t302 = __loadI64($l4 + 3184);
__storeI64($l4 + 3568, $t302);
break 30;
} while (false);
$t303 = ($l19 < 1);
if ($t303) { break 29; }
F61::run(($l4 + 3520) & 0xFFFFFFFF);
break 29;
} while (false);
$t304 = ($l19 < 1);
if ($t304) { break 28; }
F61::run(($l4 + 3184) & 0xFFFFFFFF);
break 28;
} while (false);
$t305 = __loadI3216U($l22);
$t306 = ($t305 !== 29288);
if ($t306) { break 1; }
F59::run(($l4 + 1008) & 0xFFFFFFFF, ($l4 + 3520) & 0xFFFFFFFF);
$t307 = __loadI64($l4 + 1024);
$l19 = $t307;
$t308 = __loadI64($l4 + 1016);
$l36 = $t308;
$t309 = __loadI32($l4 + 1012);
$l7 = $t309;
$t310 = __loadI32($l4 + 1008);
$l18 = $t310;
do {
$t311 = __loadI64($l4 + 3536);
$t312 = ($t311 < 1);
if ($t312) { break 1; }
F61::run(($l4 + 3520) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3224, $l19);
__storeI64($l4 + 3216, $l36);
__storeI32($l4 + 3212, $l7);
__storeI32($l4 + 3208, $l18);
F77::run(($l4 + 992) & 0xFFFFFFFF, ($l4 + 3208) & 0xFFFFFFFF);
$t313 = __loadI64($l4 + 1000);
$l19 = $t313;
$t314 = __loadI64($l4 + 992);
$l36 = $t314;
do {
$t315 = __loadI64($l4 + 3224);
$t316 = ($t315 < 1);
if ($t316) { break 1; }
F61::run(($l4 + 3208) & 0xFFFFFFFF);
} while (false);
$t317 = ($l36 !== 1);
if ($t317) { break 27; }
$l7 = (int)(((\unpack('e', \pack('q', $l19))[1]) > (0.0)));
$l34 = ($l7) ? $l19 : $l34;
$l33 = ($l7) ? 1 : $l33;
break 27;
} while (false);
$t318 = ($l19 < 1);
if ($t318) { break 26; }
F61::run(($l4 + 3520) & 0xFFFFFFFF);
break 26;
} while (false);
$t319 = F20::run($l22, 271143, 5);
$t320 = $t319;
if ($t320) { break 1; }
F59::run(($l4 + 968) & 0xFFFFFFFF, ($l4 + 3520) & 0xFFFFFFFF);
$t321 = __loadI64($l4 + 984);
$l19 = $t321;
$t322 = __loadI64($l4 + 976);
$l36 = $t322;
$t323 = __loadI32($l4 + 972);
$l7 = $t323;
$t324 = __loadI32($l4 + 968);
$l18 = $t324;
do {
$t325 = __loadI64($l4 + 3536);
$t326 = ($t325 < 1);
if ($t326) { break 1; }
F61::run(($l4 + 3520) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 3260, $l7);
__storeI32($l4 + 3256, $l18);
__storeI64($l4 + 3272, $l19);
__storeI64($l4 + 3264, $l36);
$l36 = (($l19 < -6917529027641081856)) ? ((__shru64($l19, 56)) & 31) : $l36;
$t327 = ($l36 === 0);
if ($t327) { break 2; }
__storeI64($l4 + 2048, 0);
__storeI64($l4 + 2040, 2);
__storeI32($l4 + 2036, 0);
__storeI32($l4 + 2032, 263190);
$t328 = F76::run(($l4 + 3256) & 0xFFFFFFFF, ($l4 + 2032) & 0xFFFFFFFF);
$t329 = $t328 & 1;
if ($t329) { break 3; }
F77::run(($l4 + 952) & 0xFFFFFFFF, ($l4 + 3256) & 0xFFFFFFFF);
$t330 = __loadI64($l4 + 960);
$l19 = $t330;
$t331 = __loadI64($l4 + 952);
$l36 = $t331;
do {
$t332 = __loadI64($l4 + 3272);
$t333 = ($t332 < 1);
if ($t333) { break 1; }
F61::run(($l4 + 3256) & 0xFFFFFFFF);
} while (false);
$t334 = (((int)(($l36 === 0))) === 0);
if ($t334) { break 4; }
break 25;
} while (false);
$t335 = ($l19 < 1);
if ($t335) { break 24; }
F61::run(($l4 + 3520) & 0xFFFFFFFF);
break 24;
} while (false);
$l24 = 1.0;
$t336 = ($l19 < 1);
if ($t336) { break 3; }
F61::run(($l4 + 3256) & 0xFFFFFFFF);
break 3;
} while (false);
$l19 = __add64($l36, -2);
$t337 = __ltu64($l36, $l19);
if ($t337) { break 3; }
F78::run(($l4 + 928) & 0xFFFFFFFF, ($l4 + 3256) & 0xFFFFFFFF, 0, $l19);
$t338 = __loadI64($l4 + 944);
$l19 = $t338;
$t339 = __loadI64($l4 + 936);
$l36 = $t339;
$t340 = __loadI32($l4 + 932);
$l7 = $t340;
$t341 = __loadI32($l4 + 928);
$l18 = $t341;
do {
$t342 = __loadI64($l4 + 3272);
$t343 = ($t342 < 1);
if ($t343) { break 1; }
F61::run(($l4 + 3256) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2024, $l19);
__storeI64($l4 + 2016, $l36);
__storeI32($l4 + 2012, $l7);
__storeI32($l4 + 2008, $l18);
F77::run(($l4 + 912) & 0xFFFFFFFF, ($l4 + 2008) & 0xFFFFFFFF);
$t344 = __loadI64($l4 + 920);
$l19 = $t344;
$t345 = __loadI64($l4 + 912);
$l36 = $t345;
do {
$t346 = __loadI64($l4 + 2024);
$t347 = ($t346 < 1);
if ($t347) { break 1; }
F61::run(($l4 + 2008) & 0xFFFFFFFF);
} while (false);
$t348 = ($l36 === 0);
if ($t348) { break 22; }
} while (false);
$l24 = \unpack('e', \pack('q', $l19))[1];
$t349 = (((int)(($l24 > (0.0)))) === 0);
if ($t349) { break 21; }
} while (false);
__storeI64($l29, 0);
__storeI64($l29 + 8, 0);
__storeI32($l29 + 16, 0);
__storeI32($l4 + 3232, 309776);
F1627::run(($l4 + 888) & 0xFFFFFFFF, $l24);
$t350 = __loadI64($l4 + 904);
__storeI64($l4 + 2000, $t350);
$t351 = __loadI64($l4 + 896);
__storeI64($l4 + 1992, $t351);
$t352 = __loadI64($l4 + 888);
__storeI64($l4 + 1984, $t352);
F300::run(($l4 + 1984) & 0xFFFFFFFF, ($l4 + 3232) & 0xFFFFFFFF);
do {
$t353 = __loadI64($l4 + 2000);
$t354 = ($t353 < 1);
if ($t354) { break 1; }
F61::run(($l4 + 1984) & 0xFFFFFFFF);
} while (false);
$t355 = __loadI64($l4 + 3240);
$l19 = $t355;
do {
do {
do {
$t356 = __loadI64($l4 + 3248);
$l36 = $t356;
$t357 = ($l36 < 1);
if ($t357) { break 1; }
$l37 = __add64($l19, 2);
$t358 = __ltu64($l36, $l37);
if ($t358) { break 1; }
$t359 = __loadI32($l4 + 3232);
__storeI3216((($t359 + (($l19 & 0xFFFFFFFF))) & 0xFFFFFFFF), 30832);
__storeI64($l4 + 3240, $l37);
__storeI64($l4 + 1976, 0);
__storeI64($l4 + 1968, 12);
__storeI32($l4 + 1964, 0);
__storeI32($l4 + 1960, 269040);
F1944::run($l3, ($l4 + 1960) & 0xFFFFFFFF, ($l4 + 3232) & 0xFFFFFFFF, $l10);
break 2;
} while (false);
__storeI64($l4 + 3896, $l36);
__storeI64($l4 + 3888, $l19);
$t360 = __loadI64($l4 + 3232);
__storeI64($l4 + 3880, $t360);
F301::run(($l4 + 864) & 0xFFFFFFFF, $l32, 263190, 2, 1879813331);
__storeI64($l4 + 1976, 0);
__storeI64($l4 + 1968, 12);
__storeI32($l4 + 1964, 0);
__storeI32($l4 + 1960, 269040);
$t361 = __loadI64($l4 + 880);
$l19 = $t361;
__storeI64($l4 + 3248, $l19);
$t362 = __loadI64($l4 + 872);
__storeI64($l4 + 3240, $t362);
$t363 = __loadI64($l4 + 864);
__storeI64($l4 + 3232, $t363);
F1944::run($l3, ($l4 + 1960) & 0xFFFFFFFF, ($l4 + 3232) & 0xFFFFFFFF, $l10);
$t364 = ($l19 < 1);
if ($t364) { break 2; }
} while (false);
F61::run(($l4 + 3232) & 0xFFFFFFFF);
} while (false);
$l7 = ($l10 + 1) & 0xFFFFFFFF;
$t365 = ($l7 === 0);
if ($t365) { break 2; }
F1946::run($l3, 270727, 0, 12, 0, 264778, 0, 6, 0, $l7);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t366 = ($l7 === 0);
if ($t366) { break 3; }
F1946::run($l3, 266107, 0, 12, 0, 301294, 0, 7, 0, $l7);
$l10 = ($l7 + 1) & 0xFFFFFFFF;
$t367 = $l10;
if ($t367) { break 20; }
F38::run(939906665, 633);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 582);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 613);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 623);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l4 + 3344, 0);
__storeI32($l4 + 3332, 0);
$l7 = (int)(($l7 === 7));
__storeI64($l4 + 3336, ($l7) ? 5 : 6);
__storeI32($l4 + 3328, ($l7) ? 269094 : 264658);
F59::run(($l4 + 840) & 0xFFFFFFFF, ($l4 + 3520) & 0xFFFFFFFF);
$t368 = __loadI64($l4 + 856);
$l19 = $t368;
$t369 = __loadI64($l4 + 848);
$l36 = $t369;
$t370 = __loadI32($l4 + 844);
$l7 = $t370;
$t371 = __loadI32($l4 + 840);
$l18 = $t371;
do {
$t372 = __loadI64($l4 + 3536);
$t373 = ($t372 < 1);
if ($t373) { break 1; }
F61::run(($l4 + 3520) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3320, $l19);
__storeI64($l4 + 3312, $l36);
__storeI32($l4 + 3308, $l7);
__storeI32($l4 + 3304, $l18);
__storeI64($l4 + 2120, 0);
__storeI64($l4 + 2112, 1);
__storeI32($l4 + 2108, 0);
__storeI32($l4 + 2104, 302843);
do {
do {
$t374 = F76::run(($l4 + 3304) & 0xFFFFFFFF, ($l4 + 2104) & 0xFFFFFFFF);
$t375 = $t374 & 1;
if ($t375) { break 1; }
__storeI64($l4 + 2096, 0);
__storeI64($l4 + 2088, 2);
__storeI32($l4 + 2084, 0);
__storeI32($l4 + 2080, 263190);
$t376 = F76::run(($l4 + 3304) & 0xFFFFFFFF, ($l4 + 2080) & 0xFFFFFFFF);
$t377 = $t376 & 1;
if ($t377) { break 1; }
__storeI64($l4 + 2072, 0);
__storeI64($l4 + 2064, 2);
__storeI32($l4 + 2060, 0);
__storeI32($l4 + 2056, 263825);
$t378 = F76::run(($l4 + 3304) & 0xFFFFFFFF, ($l4 + 2056) & 0xFFFFFFFF);
$t379 = (($t378 & 1) === 0);
if ($t379) { break 2; }
} while (false);
F1944::run($l3, ($l4 + 3328) & 0xFFFFFFFF, ($l4 + 3304) & 0xFFFFFFFF, $l10);
do {
$t380 = __loadI64($l4 + 3320);
$t381 = ($t380 < 1);
if ($t381) { break 1; }
F61::run(($l4 + 3304) & 0xFFFFFFFF);
} while (false);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$t382 = $l10;
if ($t382) { break 17; }
F38::run(939906665, 532);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F77::run(($l4 + 824) & 0xFFFFFFFF, ($l4 + 3304) & 0xFFFFFFFF);
do {
$t383 = __loadI64($l4 + 824);
$t384 = ($t383 === 1);
if ($t384) { break 1; }
$t385 = __loadI64($l4 + 3320);
$t386 = ($t385 < 1);
if ($t386) { break 17; }
F61::run(($l4 + 3304) & 0xFFFFFFFF);
break 17;
} while (false);
__storeI64($l28, 0);
__storeI64($l28 + 8, 0);
__storeI32($l28 + 16, 0);
__storeI32($l4 + 3280, 309776);
F300::run(($l4 + 3304) & 0xFFFFFFFF, ($l4 + 3280) & 0xFFFFFFFF);
do {
$t387 = __loadI64($l4 + 3320);
$t388 = ($t387 < 1);
if ($t388) { break 1; }
F61::run(($l4 + 3304) & 0xFFFFFFFF);
} while (false);
$t389 = __loadI64($l4 + 3288);
$l19 = $t389;
do {
do {
do {
$t390 = __loadI64($l4 + 3296);
$l36 = $t390;
$t391 = ($l36 < 1);
if ($t391) { break 1; }
$l37 = __add64($l19, 2);
$t392 = __ltu64($l36, $l37);
if ($t392) { break 1; }
$t393 = __loadI32($l4 + 3280);
__storeI3216((($t393 + (($l19 & 0xFFFFFFFF))) & 0xFFFFFFFF), 30832);
__storeI64($l4 + 3288, $l37);
F1944::run($l3, ($l4 + 3328) & 0xFFFFFFFF, ($l4 + 3280) & 0xFFFFFFFF, $l10);
break 2;
} while (false);
__storeI64($l4 + 3920, $l36);
__storeI64($l4 + 3912, $l19);
$t394 = __loadI64($l4 + 3280);
__storeI64($l4 + 3904, $t394);
F301::run(($l4 + 800) & 0xFFFFFFFF, $l31, 263190, 2, 1879813331);
$t395 = __loadI64($l4 + 816);
$l19 = $t395;
__storeI64($l4 + 3296, $l19);
$t396 = __loadI64($l4 + 808);
__storeI64($l4 + 3288, $t396);
$t397 = __loadI64($l4 + 800);
__storeI64($l4 + 3280, $t397);
F1944::run($l3, ($l4 + 3328) & 0xFFFFFFFF, ($l4 + 3280) & 0xFFFFFFFF, $l10);
$t398 = ($l19 < 1);
if ($t398) { break 2; }
} while (false);
F61::run(($l4 + 3280) & 0xFFFFFFFF);
} while (false);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$t399 = $l10;
if ($t399) { break 16; }
F38::run(939906665, 556);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t400 = F20::run($l22, 271143, 5);
$t401 = $t400;
if ($t401) { break 1; }
F59::run(($l4 + 776) & 0xFFFFFFFF, ($l4 + 3520) & 0xFFFFFFFF);
$t402 = __loadI64($l4 + 792);
$l19 = $t402;
$t403 = __loadI64($l4 + 784);
$l36 = $t403;
$t404 = __loadI32($l4 + 780);
$l7 = $t404;
$t405 = __loadI32($l4 + 776);
$l18 = $t405;
do {
$t406 = __loadI64($l4 + 3536);
$t407 = ($t406 < 1);
if ($t407) { break 1; }
F61::run(($l4 + 3520) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3392, $l19);
__storeI64($l4 + 3384, $l36);
__storeI32($l4 + 3380, $l7);
__storeI32($l4 + 3376, $l18);
F77::run(($l4 + 760) & 0xFFFFFFFF, ($l4 + 3376) & 0xFFFFFFFF);
$t408 = __loadI64($l4 + 760);
$t409 = ($t408 !== 1);
if ($t409) { break 2; }
$t410 = __loadI64($l4 + 768);
$t411 = (((int)(((\unpack('e', \pack('q', $t410))[1]) >= (0.0)))) === 0);
if ($t411) { break 6; }
__storeI64($l27, 0);
__storeI64($l27 + 8, 0);
__storeI32($l27 + 16, 0);
__storeI32($l4 + 3352, 309776);
F300::run(($l4 + 3376) & 0xFFFFFFFF, ($l4 + 3352) & 0xFFFFFFFF);
do {
$t412 = __loadI64($l4 + 3392);
$t413 = ($t412 < 1);
if ($t413) { break 1; }
F61::run(($l4 + 3376) & 0xFFFFFFFF);
} while (false);
$t414 = __loadI64($l4 + 3360);
$l19 = $t414;
$t415 = __loadI64($l4 + 3368);
$l36 = $t415;
$t416 = ($l36 < 1);
if ($t416) { break 3; }
$l37 = __add64($l19, 2);
$t417 = __ltu64($l36, $l37);
if ($t417) { break 3; }
$t418 = __loadI32($l4 + 3352);
__storeI3216((($t418 + (($l19 & 0xFFFFFFFF))) & 0xFFFFFFFF), 30832);
__storeI64($l4 + 3360, $l37);
__storeI64($l4 + 2192, 0);
__storeI64($l4 + 2184, 14);
__storeI32($l4 + 2180, 0);
__storeI32($l4 + 2176, 269519);
F1944::run($l3, ($l4 + 2176) & 0xFFFFFFFF, ($l4 + 3352) & 0xFFFFFFFF, $l10);
break 4;
} while (false);
$t419 = ($l19 < 1);
if ($t419) { break 14; }
F61::run(($l4 + 3520) & 0xFFFFFFFF);
break 14;
} while (false);
$t420 = __loadI64($l4 + 3392);
$t421 = ($t420 < 1);
if ($t421) { break 13; }
F61::run(($l4 + 3376) & 0xFFFFFFFF);
break 13;
} while (false);
__storeI64($l4 + 3944, $l36);
__storeI64($l4 + 3936, $l19);
$t422 = __loadI64($l4 + 3352);
__storeI64($l4 + 3928, $t422);
F301::run(($l4 + 736) & 0xFFFFFFFF, $l30, 263190, 2, 1879813331);
__storeI64($l4 + 2192, 0);
__storeI64($l4 + 2184, 14);
__storeI32($l4 + 2180, 0);
__storeI32($l4 + 2176, 269519);
$t423 = __loadI64($l4 + 752);
$l19 = $t423;
__storeI64($l4 + 3368, $l19);
$t424 = __loadI64($l4 + 744);
__storeI64($l4 + 3360, $t424);
$t425 = __loadI64($l4 + 736);
__storeI64($l4 + 3352, $t425);
F1944::run($l3, ($l4 + 2176) & 0xFFFFFFFF, ($l4 + 3352) & 0xFFFFFFFF, $l10);
$t426 = ($l19 < 1);
if ($t426) { break 2; }
} while (false);
F61::run(($l4 + 3352) & 0xFFFFFFFF);
} while (false);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$t427 = $l10;
if ($t427) { break 10; }
F38::run(939906665, 483);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t428 = __loadI64($l4 + 3392);
$t429 = ($t428 < 1);
if ($t429) { break 9; }
F61::run(($l4 + 3376) & 0xFFFFFFFF);
break 9;
} while (false);
do {
$l18 = (int)(($l19 < -6917529027641081856));
$l36 = __add64((($l18) ? ((__shru64($l19, 56)) & 31) : $l37), -4);
$t430 = __ltu64(2, $l36);
if ($t430) { break 1; }
$l7 = ($l18) ? (($l4 + 3448) & 0xFFFFFFFF) : $l7;
do {
do {
do {
do {
do {
$t431 = ($l36 & 0xFFFFFFFF);
if ($t431 === 0) { break 3; } elseif ($t431 === 1) { break 2; } elseif ($t431 === 2) { break 1; } else { break 3; }
} while (false);
$t432 = F20::run($l7, 266334, 6);
$t433 = $t432;
if ($t433) { break 5; }
do {
$t434 = ($l19 < 1);
if ($t434) { break 1; }
F61::run(($l4 + 3448) & 0xFFFFFFFF);
} while (false);
F1946::run($l3, 264755, 0, 11, 0, 267030, 0, 4, 0, $l10);
$l7 = ($l10 + 1) & 0xFFFFFFFF;
$t435 = ($l7 === 0);
if ($t435) { break 4; }
F1946::run($l3, 264587, 0, 12, 0, 267030, 0, 4, 0, $l7);
$l10 = ($l7 + 1) & 0xFFFFFFFF;
$t436 = $l10;
if ($t436) { break 13; }
F38::run(939906665, 343);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t437 = F20::run($l7, 264594, 5);
$t438 = ($t437 === 0);
if ($t438) { break 2; }
break 4;
} while (false);
$t439 = __loadI32($l7);
$t440 = ($t439 !== 1952867692);
if ($t440) { break 3; }
} while (false);
F1947::run($l3, 264993, 0, 5, 0, ($l4 + 3448) & 0xFFFFFFFF, $l10);
do {
$t441 = ($l19 < 1);
if ($t441) { break 1; }
F61::run(($l4 + 3448) & 0xFFFFFFFF);
} while (false);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$t442 = $l10;
if ($t442) { break 10; }
F38::run(939906665, 362);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 333);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t443 = ($l19 < 1);
if ($t443) { break 8; }
F61::run(($l4 + 3448) & 0xFFFFFFFF);
break 8;
} while (false);
$t444 = __loadI3216U($l22);
$t445 = ($t444 !== 27759);
if ($t445) { break 1; }
__storeI64($l4 + 2360, 0);
__storeI64($l4 + 2352, 11);
__storeI32($l4 + 2348, 0);
__storeI32($l4 + 2344, 299873);
F59::run(($l4 + 592) & 0xFFFFFFFF, ($l4 + 3520) & 0xFFFFFFFF);
$t446 = __loadI64($l4 + 608);
$l19 = $t446;
__storeI64($l4 + 2336, $l19);
$t447 = __loadI64($l4 + 600);
__storeI64($l4 + 2328, $t447);
$t448 = __loadI64($l4 + 592);
__storeI64($l4 + 2320, $t448);
do {
$t449 = __loadI64($l4 + 3536);
$t450 = ($t449 < 1);
if ($t450) { break 1; }
F61::run(($l4 + 3520) & 0xFFFFFFFF);
} while (false);
$t451 = F58::run(($l4 + 2344) & 0xFFFFFFFF, ($l4 + 2320) & 0xFFFFFFFF);
$l7 = $t451;
do {
$t452 = ($l19 < 1);
if ($t452) { break 1; }
F61::run(($l4 + 2320) & 0xFFFFFFFF);
} while (false);
$t453 = $l7;
if ($t453 === 0) { break 2; } elseif ($t453 === 1) { break 3; } elseif ($t453 === 2) { break 4; } elseif ($t453 === 3) { break 5; } elseif ($t453 === 4) { break 6; } else { break 7; }
} while (false);
$t454 = ($l19 < 1);
if ($t454) { break 6; }
F61::run(($l4 + 3520) & 0xFFFFFFFF);
break 6;
} while (false);
__storeI328($l2 + 2884, 6);
break 5;
} while (false);
__storeI328($l2 + 2884, 7);
break 4;
} while (false);
__storeI328($l2 + 2884, 8);
break 3;
} while (false);
__storeI328($l2 + 2884, 9);
break 2;
} while (false);
__storeI328($l2 + 2884, 4);
} while (false);
$l15 = __add64($l15, -1);
$l17 = ($l17 + 12) & 0xFFFFFFFF;
$l16 = __add64($l16, 1);
continue 1;
}
} while (false);
F46::run(939906665, 145);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(939906665, 145);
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
do {
do {
do {
do {
do {
do {
do {
$t455 = ($l20 !== 2);
if ($t455) { break 1; }
$t456 = __loadI3216U($l22);
$t457 = ($t456 !== 29288);
if ($t457) { break 1; }
$t458 = __loadI64($l4 + 3584);
$l16 = $t458;
$t459 = __loadI64($l4 + 3576);
$t460 = (((int)((((($l16 < -6917529027641081856)) ? ((__shru64($l16, 56)) & 31) : $t459) === 0))) === 0);
if ($t460) { break 2; }
do {
$t461 = ($l16 < 1);
if ($t461) { break 1; }
F61::run(($l4 + 3568) & 0xFFFFFFFF);
} while (false);
$t462 = (($l23 & 1) === 0);
if ($t462) { break 9; }
F1946::run($l3, 270727, 0, 12, 0, 271794, 0, 5, 0, $l10);
$l7 = ($l10 + 1) & 0xFFFFFFFF;
$t463 = ($l7 === 0);
if ($t463) { break 6; }
F1946::run($l3, 266107, 0, 12, 0, 301294, 0, 7, 0, $l7);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t464 = ($l7 === 0);
if ($t464) { break 7; }
F1946::run($l3, 266131, 0, 16, 0, 301294, 0, 7, 0, $l7);
$l10 = ($l7 + 1) & 0xFFFFFFFF;
$t465 = ($l10 === 0);
if ($t465) { break 8; }
break 9;
} while (false);
do {
$t466 = __loadI64($l4 + 3560);
$t467 = ($t466 < 1);
if ($t467) { break 1; }
F61::run(($l4 + 3544) & 0xFFFFFFFF);
} while (false);
do {
$t468 = __loadI64($l4 + 3584);
$t469 = ($t468 < 1);
if ($t469) { break 1; }
F61::run(($l4 + 3568) & 0xFFFFFFFF);
} while (false);
$t470 = ($l20 !== 3);
if ($t470) { break 2; }
$t471 = F20::run($l22, 268767, 3);
$t472 = ((((int)(($t471 === 0))) & $l7) !== 1);
if ($t472) { break 31; }
__storeI328($l2 + 2918, 1);
break 31;
} while (false);
F1946::run($l3, 270727, 0, 12, 0, 271794, 0, 5, 0, $l10);
$l7 = ($l10 + 1) & 0xFFFFFFFF;
$t473 = ($l7 === 0);
if ($t473) { break 2; }
F1947::run($l3, 266107, 0, 12, 0, ($l4 + 3568) & 0xFFFFFFFF, $l7);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t474 = ($l7 === 0);
if ($t474) { break 3; }
F1947::run($l3, 266131, 0, 16, 0, ($l4 + 3568) & 0xFFFFFFFF, $l7);
do {
$t475 = ($l16 < 1);
if ($t475) { break 1; }
F61::run(($l4 + 3568) & 0xFFFFFFFF);
} while (false);
$l10 = ($l7 + 1) & 0xFFFFFFFF;
$t476 = $l10;
if ($t476) { break 7; }
F38::run(939906665, 803);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t477 = ($l20 === 2);
if ($t477) { break 7; }
$t478 = ($l20 !== 5);
if ($t478) { break 29; }
$t479 = __loadI6432U((($l22 + 1) & 0xFFFFFFFF));
$t480 = __loadI6432U($l22);
$l16 = ($t479 << (32 & 63)) | $t480;
$t481 = ($l16 === 7233173975518767220);
if ($t481) { break 8; }
$t482 = ($l16 === 8390047116561442420);
if ($t482) { break 8; }
$t483 = ($l16 !== 8747238844642845300);
if ($t483) { break 29; }
break 8;
} while (false);
F38::run(939906665, 783);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 793);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 816);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 826);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 836);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t484 = ($l17 === 0);
if ($t484) { break 1; }
do {
$t485 = (((int)(($l24 <= (1.0)))) === 0);
if ($t485) { break 1; }
F1946::run($l3, 269080, 0, 19, 0, 263189, 0, 3, 0, $l10);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$t486 = $l10;
if ($t486) { break 2; }
F38::run(939906665, 855);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l4 + 1808, 0);
__storeI64($l4 + 1800, 6);
__storeI32($l4 + 1796, 0);
__storeI32($l4 + 1792, 264658);
__storeI64($l4 + 3060, 0);
__storeI32($l4 + 3056, 309776);
__storeI64($l4 + 3068, 0);
__storeI32($l4 + 3076, 0);
F1627::run(($l4 + 496) & 0xFFFFFFFF, $l24 + (-2.0));
$t487 = __loadI64($l4 + 512);
__storeI64($l4 + 1832, $t487);
$t488 = __loadI64($l4 + 504);
__storeI64($l4 + 1824, $t488);
$t489 = __loadI64($l4 + 496);
__storeI64($l4 + 1816, $t489);
F300::run(($l4 + 1816) & 0xFFFFFFFF, ($l4 + 3056) & 0xFFFFFFFF);
do {
$t490 = __loadI64($l4 + 1832);
$t491 = ($t490 < 1);
if ($t491) { break 1; }
F61::run(($l4 + 1816) & 0xFFFFFFFF);
} while (false);
$t492 = __loadI64($l4 + 3064);
$l16 = $t492;
do {
do {
do {
$t493 = __loadI64($l4 + 3072);
$l15 = $t493;
$t494 = ($l15 < 1);
if ($t494) { break 1; }
$l19 = __add64($l16, 2);
$t495 = __ltu64($l15, $l19);
if ($t495) { break 1; }
$t496 = __loadI32($l4 + 3056);
__storeI3216((($t496 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF), 30832);
__storeI64($l4 + 3064, $l19);
F1944::run($l3, ($l4 + 1792) & 0xFFFFFFFF, ($l4 + 3056) & 0xFFFFFFFF, $l10);
break 2;
} while (false);
__storeI64($l4 + 3872, $l15);
__storeI64($l4 + 3864, $l16);
$t497 = __loadI64($l4 + 3056);
__storeI64($l4 + 3856, $t497);
F301::run(($l4 + 472) & 0xFFFFFFFF, (($l4 + 3856) & 0xFFFFFFFF), 263190, 2, 1879813331);
$t498 = __loadI64($l4 + 488);
$l16 = $t498;
__storeI64($l4 + 3072, $l16);
$t499 = __loadI64($l4 + 480);
__storeI64($l4 + 3064, $t499);
$t500 = __loadI64($l4 + 472);
__storeI64($l4 + 3056, $t500);
F1944::run($l3, ($l4 + 1792) & 0xFFFFFFFF, ($l4 + 3056) & 0xFFFFFFFF, $l10);
$t501 = ($l16 < 1);
if ($t501) { break 2; }
} while (false);
F61::run(($l4 + 3056) & 0xFFFFFFFF);
} while (false);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$t502 = ($l10 === 0);
if ($t502) { break 2; }
} while (false);
$l7 = 0;
$t503 = __loadI64($l4 + 3560);
$l16 = $t503;
$t504 = __loadI64($l4 + 3552);
$l15 = __add64(((($l16 < -6917529027641081856)) ? ((__shru64($l16, 56)) & 31) : $t504), -4);
$t505 = __ltu64(2, $l15);
if ($t505) { break 2; }
do {
do {
do {
do {
do {
$t506 = ($l15 & 0xFFFFFFFF);
if ($t506 === 0) { break 1; } elseif ($t506 === 1) { break 3; } elseif ($t506 === 2) { break 2; } else { break 1; }
} while (false);
$t507 = __loadI32($l4 + 3544);
$t508 = __loadI32(((($l16 < -6917529027641081856)) ? (($l4 + 3544) & 0xFFFFFFFF) : $t507));
$t509 = ($t508 !== 1952867692);
if ($t509) { break 6; }
do {
$t510 = ($l16 < 1);
if ($t510) { break 1; }
F61::run(($l4 + 3544) & 0xFFFFFFFF);
} while (false);
F1946::run($l3, 264755, 0, 11, 0, 263189, 0, 3, 0, $l10);
$l7 = ($l10 + 1) & 0xFFFFFFFF;
$t511 = ($l7 === 0);
if ($t511) { break 3; }
F1946::run($l3, 264587, 0, 12, 0, 267030, 0, 4, 0, $l7);
$l10 = ($l7 + 1) & 0xFFFFFFFF;
$t512 = $l10;
if ($t512) { break 7; }
F38::run(939906665, 906);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t513 = __loadI32($l4 + 3544);
$t514 = F20::run((($l16 < -6917529027641081856)) ? (($l4 + 3544) & 0xFFFFFFFF) : $t513, 266334, 6);
$l7 = (int)(($t514 === 0));
break 5;
} while (false);
$t515 = __loadI32($l4 + 3544);
$t516 = F20::run((($l16 < -6917529027641081856)) ? (($l4 + 3544) & 0xFFFFFFFF) : $t515, 264594, 5);
$t517 = $t516;
if ($t517) { break 4; }
do {
$t518 = ($l16 < 1);
if ($t518) { break 1; }
F61::run(($l4 + 3544) & 0xFFFFFFFF);
} while (false);
F1946::run($l3, 264755, 0, 11, 0, 267030, 0, 4, 0, $l10);
$l7 = ($l10 + 1) & 0xFFFFFFFF;
$t519 = ($l7 === 0);
if ($t519) { break 2; }
F1946::run($l3, 264587, 0, 12, 0, 263189, 0, 3, 0, $l7);
$l10 = ($l7 + 1) & 0xFFFFFFFF;
$t520 = $l10;
if ($t520) { break 5; }
F38::run(939906665, 931);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 896);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 921);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 880);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t521 = ($l16 < 1);
if ($t521) { break 1; }
F61::run(($l4 + 3544) & 0xFFFFFFFF);
} while (false);
$t522 = ($l7 === 0);
if ($t522) { break 1; }
F1946::run($l3, 264755, 0, 11, 0, 267030, 0, 4, 0, $l10);
$l7 = ($l10 + 1) & 0xFFFFFFFF;
$t523 = ($l7 === 0);
if ($t523) { break 5; }
F1946::run($l3, 264587, 0, 12, 0, 267030, 0, 4, 0, $l7);
$l10 = ($l7 + 1) & 0xFFFFFFFF;
$t524 = $l10;
if ($t524) { break 1; }
F38::run(939906665, 956);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t525 = __loadI3216U($l22);
$t526 = ($t525 === 25716);
if ($t526) { break 2; }
$t527 = __loadI3216U($l22);
$t528 = ($t527 === 26740);
if ($t528) { break 2; }
$t529 = __loadI6416U($l22);
$t530 = ($t529 !== 29300);
if ($t530) { break 22; }
} while (false);
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t531 = ($l11 === 4294967295);
if ($t531) { break 22; }
$t532 = ($l17 > 2);
if ($t532) { break 22; }
$t533 = !__ltu64($l11, $l5);
if ($t533) { break 17; }
$l7 = ($l6 + (__mul32($l11, 28))) & 0xFFFFFFFF;
$t534 = __loadI328U($l7 + 26);
$t535 = ($t534 !== 1);
if ($t535) { break 22; }
$t536 = __loadI3216U($l7 + 24);
$l18 = $t536;
$t537 = !__ltu64($l18, $l14);
if ($t537) { break 18; }
$t538 = __loadI32($l7);
$l1 = $t538;
do {
$l7 = ($l8 + (__mul32($l18, 24))) & 0xFFFFFFFF;
$t539 = __loadI64($l7 + 16);
$l16 = $t539;
$t540 = __loadI64($l7 + 8);
$l18 = (int)(($l16 < -6917529027641081856));
$l16 = ($l18) ? ((__shru64($l16, 56)) & 31) : $t540;
$t541 = ($l16 === 0);
if ($t541) { break 1; }
$t542 = __loadI32($l7);
$l7 = ($l18) ? $l7 : $t542;
$t543 = __loadI328S($l7);
$t544 = (__s32($t543) <= __s32(4294967231));
if ($t544) { break 20; }
$t545 = ($l16 !== 5);
if ($t545) { break 1; }
$t546 = F20::run($l7, 271143, 5);
$t547 = ($t546 === 0);
if ($t547) { break 4; }
} while (false);
$l17 = ($l17 + 1) & 0xFFFFFFFF;
$l11 = $l1;
continue 1;
}
} while (false);
$l12 = ($l4 + 3008) & 0xFFFFFFFF;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t548 = ($l11 === 4294967295);
if ($t548) { break 21; }
$t549 = ($l17 > 3);
if ($t549) { break 21; }
$t550 = !__ltu64($l11, $l5);
if ($t550) { break 4; }
$l7 = ($l6 + (__mul32($l11, 28))) & 0xFFFFFFFF;
$t551 = __loadI328U($l7 + 26);
$t552 = ($t551 !== 1);
if ($t552) { break 21; }
$t553 = __loadI3216U($l7 + 24);
$l18 = $t553;
$t554 = !__ltu64($l18, $l14);
if ($t554) { break 5; }
$t555 = __loadI32($l7);
$l13 = $t555;
$l7 = ($l8 + (__mul32($l18, 24))) & 0xFFFFFFFF;
$t556 = __loadI32($l7);
$t557 = __loadI64($l7 + 16);
$l16 = $t557;
$l1 = (int)(($l16 < -6917529027641081856));
$l18 = ($l1) ? $l7 : $t556;
do {
$t558 = __loadI64($l7 + 8);
$l16 = ($l1) ? ((__shru64($l16, 56)) & 31) : $t558;
$t559 = ($l16 === 0);
if ($t559) { break 1; }
$t560 = __loadI328S($l18);
$t561 = (__s32($t560) <= __s32(4294967231));
if ($t561) { break 7; }
} while (false);
do {
do {
do {
$t562 = $l9 & 1;
if ($t562) { break 1; }
__storeI64($l4 + 1784, 0);
__storeI64($l4 + 1776, 22);
$l9 = 0;
__storeI32($l4 + 1772, 0);
__storeI32($l4 + 1768, 282145);
__storeI64($l4 + 1272, -5764607523034234880);
__storeI64($l4 + 1264, $l16);
__storeI32($l4 + 1260, 0);
__storeI32($l4 + 1256, $l18);
$t563 = F1018::run(($l4 + 1768) & 0xFFFFFFFF, ($l4 + 1256) & 0xFFFFFFFF);
$t564 = (($t563 & 1) === 0);
if ($t564) { break 3; }
__storeI64($l4 + 1760, 0);
__storeI64($l4 + 1752, 6);
$l9 = 0;
__storeI32($l4 + 1748, 0);
__storeI32($l4 + 1744, 267499);
F157::run(($l4 + 3000) & 0xFFFFFFFF, $l0, $l11, ($l4 + 1744) & 0xFFFFFFFF);
$t565 = __loadI328U($l4 + 3000);
$t566 = ($t565 === 0);
if ($t566) { break 3; }
$t567 = __loadI64($l12 + 16);
__storeI64($l4 + 3048, $t567);
$t568 = __loadI64($l12 + 8);
__storeI64($l4 + 3040, $t568);
$t569 = __loadI64($l12);
__storeI64($l4 + 3032, $t569);
F59::run(($l4 + 400) & 0xFFFFFFFF, ($l4 + 3032) & 0xFFFFFFFF);
$t570 = __loadI64($l4 + 416);
$l19 = $t570;
$t571 = __loadI64($l4 + 408);
$l15 = $t571;
$t572 = __loadI32($l4 + 404);
$l7 = $t572;
$t573 = __loadI32($l4 + 400);
$l1 = $t573;
do {
$t574 = __loadI64($l4 + 3048);
$t575 = ($t574 < 1);
if ($t575) { break 1; }
F61::run(($l4 + 3032) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1728, $l15);
__storeI32($l4 + 1724, $l7);
__storeI32($l4 + 1720, $l1);
__storeI64($l4 + 1736, $l19);
F60::run(($l4 + 376) & 0xFFFFFFFF, ($l4 + 1720) & 0xFFFFFFFF);
$t576 = __loadI64($l4 + 392);
$l15 = $t576;
$t577 = __loadI64($l4 + 384);
$l20 = $t577;
$t578 = __loadI32($l4 + 380);
$l7 = $t578;
$t579 = __loadI32($l4 + 376);
$l1 = $t579;
do {
$t580 = ($l19 < 1);
if ($t580) { break 1; }
F61::run(($l4 + 1720) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2992, $l15);
__storeI64($l4 + 2984, $l20);
__storeI32($l4 + 2980, $l7);
__storeI32($l4 + 2976, $l1);
__storeI64($l4 + 1712, 0);
__storeI64($l4 + 1704, 28);
__storeI32($l4 + 1700, 0);
__storeI32($l4 + 1696, 291989);
$t581 = F1018::run(($l4 + 1696) & 0xFFFFFFFF, ($l4 + 2976) & 0xFFFFFFFF);
$t582 = (($t581 & 1) === 0);
if ($t582) { break 2; }
F1947::run($l3, 267517, 0, 14, 0, ($l4 + 2976) & 0xFFFFFFFF, $l10);
do {
$t583 = ($l15 < 1);
if ($t583) { break 1; }
F61::run(($l4 + 2976) & 0xFFFFFFFF);
} while (false);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$t584 = ($l10 === 0);
if ($t584) { break 10; }
} while (false);
$l9 = 1;
break 2;
} while (false);
$t585 = ($l15 < 1);
if ($t585) { break 1; }
F61::run(($l4 + 2976) & 0xFFFFFFFF);
} while (false);
do {
do {
$t586 = ($l16 !== 5);
if ($t586) { break 1; }
$t587 = F20::run($l18, 271143, 5);
$t588 = ($t587 === 0);
if ($t588) { break 2; }
} while (false);
$l17 = ($l17 + 1) & 0xFFFFFFFF;
$l11 = $l13;
continue 2;
} while (false);
break;
}
__storeI64($l4 + 1688, 0);
__storeI64($l4 + 1680, 11);
__storeI32($l4 + 1676, 0);
__storeI32($l4 + 1672, 269464);
F157::run(($l4 + 2920) & 0xFFFFFFFF, $l0, $l11, ($l4 + 1672) & 0xFFFFFFFF);
do {
$t589 = __loadI328U($l4 + 2920);
$t590 = ($t589 === 0);
if ($t590) { break 1; }
$t591 = __loadI64($l4 + 2944);
__storeI64($l4 + 2968, $t591);
$t592 = __loadI64($l4 + 2936);
__storeI64($l4 + 2960, $t592);
$t593 = __loadI64($l4 + 2928);
__storeI64($l4 + 2952, $t593);
F59::run(($l4 + 352) & 0xFFFFFFFF, ($l4 + 2952) & 0xFFFFFFFF);
$t594 = __loadI64($l4 + 368);
__storeI64($l4 + 2912, $t594);
$t595 = __loadI64($l4 + 360);
__storeI64($l4 + 2904, $t595);
$t596 = __loadI64($l4 + 352);
__storeI64($l4 + 2896, $t596);
do {
$t597 = __loadI64($l4 + 2968);
$t598 = ($t597 < 1);
if ($t598) { break 1; }
F61::run(($l4 + 2952) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1664, 0);
__storeI64($l4 + 1656, 2);
__storeI32($l4 + 1652, 0);
__storeI32($l4 + 1648, 263190);
do {
do {
$t599 = F76::run(($l4 + 2896) & 0xFFFFFFFF, ($l4 + 1648) & 0xFFFFFFFF);
$t600 = $t599 & 1;
if ($t600) { break 1; }
__storeI64($l4 + 1640, 0);
__storeI64($l4 + 1632, 2);
__storeI32($l4 + 1628, 0);
__storeI32($l4 + 1624, 263825);
$t601 = F76::run(($l4 + 2896) & 0xFFFFFFFF, ($l4 + 1624) & 0xFFFFFFFF);
$t602 = $t601 & 1;
if ($t602) { break 1; }
__storeI64($l4 + 1616, 0);
__storeI64($l4 + 1608, 1);
__storeI32($l4 + 1604, 0);
__storeI32($l4 + 1600, 302843);
$t603 = F76::run(($l4 + 2896) & 0xFFFFFFFF, ($l4 + 1600) & 0xFFFFFFFF);
$t604 = (($t603 & 1) === 0);
if ($t604) { break 2; }
} while (false);
F1947::run($l3, 269503, 0, 7, 0, ($l4 + 2896) & 0xFFFFFFFF, $l10);
do {
$t605 = __loadI64($l4 + 2912);
$t606 = ($t605 < 1);
if ($t606) { break 1; }
F61::run(($l4 + 2896) & 0xFFFFFFFF);
} while (false);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$t607 = $l10;
if ($t607) { break 2; }
F38::run(939906665, 1104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F77::run(($l4 + 336) & 0xFFFFFFFF, ($l4 + 2896) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
$t608 = __loadI64($l4 + 336);
$t609 = ($t608 !== 1);
if ($t609) { break 1; }
$t610 = __loadI64($l4 + 344);
$t611 = (((int)(((\unpack('e', \pack('q', $t610))[1]) >= (0.0)))) === 0);
if ($t611) { break 5; }
__storeI64($l4 + 1592, 0);
__storeI64($l4 + 1584, 7);
__storeI32($l4 + 1580, 0);
__storeI32($l4 + 1576, 269503);
__storeI64($l4 + 2876, 0);
__storeI32($l4 + 2872, 309776);
__storeI64($l4 + 2884, 0);
__storeI32($l4 + 2892, 0);
F300::run(($l4 + 2896) & 0xFFFFFFFF, ($l4 + 2872) & 0xFFFFFFFF);
do {
$t612 = __loadI64($l4 + 2912);
$t613 = ($t612 < 1);
if ($t613) { break 1; }
F61::run(($l4 + 2896) & 0xFFFFFFFF);
} while (false);
$t614 = __loadI64($l4 + 2880);
$l16 = $t614;
$t615 = __loadI64($l4 + 2888);
$l15 = $t615;
$t616 = ($l15 < 1);
if ($t616) { break 2; }
$l19 = __add64($l16, 2);
$t617 = __ltu64($l15, $l19);
if ($t617) { break 2; }
$t618 = __loadI32($l4 + 2872);
__storeI3216((($t618 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF), 30832);
__storeI64($l4 + 2880, $l19);
F1944::run($l3, ($l4 + 1576) & 0xFFFFFFFF, ($l4 + 2872) & 0xFFFFFFFF, $l10);
break 3;
} while (false);
$t619 = __loadI64($l4 + 2912);
$t620 = ($t619 < 1);
if ($t620) { break 5; }
F61::run(($l4 + 2896) & 0xFFFFFFFF);
break 5;
} while (false);
__storeI64($l4 + 3848, $l15);
__storeI64($l4 + 3840, $l16);
$t621 = __loadI64($l4 + 2872);
__storeI64($l4 + 3832, $t621);
F301::run(($l4 + 312) & 0xFFFFFFFF, (($l4 + 3832) & 0xFFFFFFFF), 263190, 2, 1879813331);
$t622 = __loadI64($l4 + 328);
$l16 = $t622;
__storeI64($l4 + 2888, $l16);
$t623 = __loadI64($l4 + 320);
__storeI64($l4 + 2880, $t623);
$t624 = __loadI64($l4 + 312);
__storeI64($l4 + 2872, $t624);
F1944::run($l3, ($l4 + 1576) & 0xFFFFFFFF, ($l4 + 2872) & 0xFFFFFFFF, $l10);
$t625 = ($l16 < 1);
if ($t625) { break 2; }
} while (false);
F61::run(($l4 + 2872) & 0xFFFFFFFF);
} while (false);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$t626 = $l10;
if ($t626) { break 2; }
F38::run(939906665, 1132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t627 = __loadI64($l4 + 2912);
$t628 = ($t627 < 1);
if ($t628) { break 1; }
F61::run(($l4 + 2896) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1568, 0);
__storeI64($l4 + 1560, 6);
__storeI32($l4 + 1556, 0);
__storeI32($l4 + 1552, 266528);
F157::run(($l4 + 2816) & 0xFFFFFFFF, $l0, $l11, ($l4 + 1552) & 0xFFFFFFFF);
do {
$t629 = __loadI328U($l4 + 2816);
$t630 = ($t629 === 0);
if ($t630) { break 1; }
$t631 = __loadI64($l4 + 2840);
__storeI64($l4 + 2864, $t631);
$t632 = __loadI64($l4 + 2832);
__storeI64($l4 + 2856, $t632);
$t633 = __loadI64($l4 + 2824);
__storeI64($l4 + 2848, $t633);
F59::run(($l4 + 288) & 0xFFFFFFFF, ($l4 + 2848) & 0xFFFFFFFF);
$t634 = __loadI64($l4 + 304);
$l16 = $t634;
$t635 = __loadI64($l4 + 296);
$l15 = $t635;
$t636 = __loadI32($l4 + 292);
$l7 = $t636;
$t637 = __loadI32($l4 + 288);
$l17 = $t637;
do {
$t638 = __loadI64($l4 + 2864);
$t639 = ($t638 < 1);
if ($t639) { break 1; }
F61::run(($l4 + 2848) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 2796, $l7);
__storeI32($l4 + 2792, $l17);
__storeI64($l4 + 2808, $l16);
__storeI64($l4 + 2800, $l15);
do {
do {
do {
do {
$l15 = (($l16 < -6917529027641081856)) ? ((__shru64($l16, 56)) & 31) : $l15;
$t640 = ($l15 === 0);
if ($t640) { break 1; }
__storeI64($l4 + 1544, 0);
__storeI64($l4 + 1536, 2);
__storeI32($l4 + 1532, 0);
__storeI32($l4 + 1528, 263190);
$t641 = F76::run(($l4 + 2792) & 0xFFFFFFFF, ($l4 + 1528) & 0xFFFFFFFF);
$t642 = $t641 & 1;
if ($t642) { break 2; }
F77::run(($l4 + 272) & 0xFFFFFFFF, ($l4 + 2792) & 0xFFFFFFFF);
$t643 = __loadI64($l4 + 280);
$l16 = $t643;
$t644 = __loadI64($l4 + 272);
$l15 = $t644;
do {
$t645 = __loadI64($l4 + 2808);
$t646 = ($t645 < 1);
if ($t646) { break 1; }
F61::run(($l4 + 2792) & 0xFFFFFFFF);
} while (false);
$t647 = (((int)(($l15 === 0))) === 0);
if ($t647) { break 3; }
break 5;
} while (false);
$t648 = ($l16 < 1);
if ($t648) { break 3; }
F61::run(($l4 + 2792) & 0xFFFFFFFF);
break 3;
} while (false);
$l16 = __add64($l15, -2);
$t649 = __ltu64($l15, $l16);
if ($t649) { break 10; }
F78::run(($l4 + 248) & 0xFFFFFFFF, ($l4 + 2792) & 0xFFFFFFFF, 0, $l16);
$t650 = __loadI64($l4 + 264);
__storeI64($l4 + 1520, $t650);
$t651 = __loadI64($l4 + 256);
__storeI64($l4 + 1512, $t651);
$t652 = __loadI64($l4 + 248);
__storeI64($l4 + 1504, $t652);
do {
$t653 = __loadI64($l4 + 2808);
$t654 = ($t653 < 1);
if ($t654) { break 1; }
F61::run(($l4 + 2792) & 0xFFFFFFFF);
} while (false);
F77::run(($l4 + 232) & 0xFFFFFFFF, ($l4 + 1504) & 0xFFFFFFFF);
$t655 = __loadI64($l4 + 240);
$l16 = $t655;
$t656 = __loadI64($l4 + 232);
$l15 = $t656;
do {
$t657 = __loadI64($l4 + 1520);
$t658 = ($t657 < 1);
if ($t658) { break 1; }
F61::run(($l4 + 1504) & 0xFFFFFFFF);
} while (false);
$t659 = ($l15 === 0);
if ($t659) { break 3; }
} while (false);
$t660 = (((int)(((\unpack('e', \pack('q', $l16))[1]) > (0.0)))) === 0);
if ($t660) { break 2; }
} while (false);
F1946::run($l3, 269040, 0, 12, 0, 263180, 0, 3, 0, $l10);
$l7 = ($l10 + 1) & 0xFFFFFFFF;
$t661 = ($l7 === 0);
if ($t661) { break 9; }
F1946::run($l3, 270727, 0, 12, 0, 264791, 0, 5, 0, $l7);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t662 = ($l7 === 0);
if ($t662) { break 10; }
F1946::run($l3, 266107, 0, 12, 0, 301294, 0, 7, 0, $l7);
$l10 = ($l7 + 1) & 0xFFFFFFFF;
$t663 = ($l10 === 0);
if ($t663) { break 11; }
} while (false);
__storeI64($l4 + 1496, 0);
__storeI64($l4 + 1488, 5);
__storeI32($l4 + 1484, 0);
__storeI32($l4 + 1480, 265819);
F157::run(($l4 + 2736) & 0xFFFFFFFF, $l0, $l11, ($l4 + 1480) & 0xFFFFFFFF);
$t664 = __loadI328U($l4 + 2736);
$t665 = ($t664 === 0);
if ($t665) { break 20; }
$t666 = __loadI64($l4 + 2760);
__storeI64($l4 + 2784, $t666);
$t667 = __loadI64($l4 + 2752);
__storeI64($l4 + 2776, $t667);
$t668 = __loadI64($l4 + 2744);
__storeI64($l4 + 2768, $t668);
F59::run(($l4 + 208) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF);
$t669 = __loadI64($l4 + 224);
$l19 = $t669;
__storeI64($l4 + 1472, $l19);
$t670 = __loadI64($l4 + 216);
__storeI64($l4 + 1464, $t670);
$t671 = __loadI64($l4 + 208);
__storeI64($l4 + 1456, $t671);
do {
$t672 = __loadI64($l4 + 2784);
$t673 = ($t672 < 1);
if ($t673) { break 1; }
F61::run(($l4 + 2768) & 0xFFFFFFFF);
} while (false);
F60::run(($l4 + 184) & 0xFFFFFFFF, ($l4 + 1456) & 0xFFFFFFFF);
$t674 = __loadI64($l4 + 200);
$l16 = $t674;
$t675 = __loadI64($l4 + 192);
$l15 = $t675;
$t676 = __loadI32($l4 + 188);
$l7 = $t676;
$t677 = __loadI32($l4 + 184);
$l0 = $t677;
do {
$t678 = ($l19 < 1);
if ($t678) { break 1; }
F61::run(($l4 + 1456) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 2716, $l7);
__storeI32($l4 + 2712, $l0);
__storeI64($l4 + 2728, $l16);
__storeI64($l4 + 2720, $l15);
$l7 = 0;
do {
do {
$l15 = __add64(((($l16 < -6917529027641081856)) ? ((__shru64($l16, 56)) & 31) : $l15), -3);
$t679 = __ltu64(1, $l15);
if ($t679) { break 1; }
do {
do {
$t680 = ($l15 & 0xFFFFFFFF);
if ($t680 === 0) { break 1; } elseif ($t680 === 1) { break 2; } else { break 1; }
} while (false);
$t681 = F20::run((($l16 < -6917529027641081856)) ? (($l4 + 2712) & 0xFFFFFFFF) : $l0, 268339, 3);
$t682 = $t681;
if ($t682) { break 2; }
do {
$t683 = ($l16 < 1);
if ($t683) { break 1; }
F61::run(($l4 + 2712) & 0xFFFFFFFF);
} while (false);
F1946::run($l3, 269040, 0, 12, 0, 263180, 0, 3, 0, $l10);
$l0 = ($l10 + 1) & 0xFFFFFFFF;
$t684 = ($l0 === 0);
if ($t684) { break 14; }
F1946::run($l3, 270727, 0, 12, 0, 271794, 0, 5, 0, $l0);
$t685 = ($l0 !== 4294967295);
if ($t685) { break 23; }
F38::run(939906665, 1243);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = (($l16 < -6917529027641081856)) ? (($l4 + 2712) & 0xFFFFFFFF) : $l0;
$t686 = __loadI32($l0);
$t687 = ($t686 === 1936486243);
if ($t687) { break 2; }
$t688 = __loadI32($l0);
$l7 = (int)(($t688 === 1701736302));
} while (false);
do {
$t689 = ($l16 < 1);
if ($t689) { break 1; }
F61::run(($l4 + 2712) & 0xFFFFFFFF);
} while (false);
$t690 = ($l7 === 0);
if ($t690) { break 21; }
F1946::run($l3, 270727, 0, 12, 0, 270540, 0, 4, 0, $l10);
$t691 = ($l10 !== 4294967295);
if ($t691) { break 21; }
F38::run(939906665, 1303);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t692 = ($l16 < 1);
if ($t692) { break 1; }
F61::run(($l4 + 2712) & 0xFFFFFFFF);
} while (false);
F1946::run($l3, 269022, 0, 17, 0, 263180, 0, 3, 0, $l10);
$l0 = ($l10 + 1) & 0xFFFFFFFF;
$t693 = ($l0 === 0);
if ($t693) { break 12; }
F1946::run($l3, 269003, 0, 18, 0, 263180, 0, 3, 0, $l0);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t694 = ($l0 === 0);
if ($t694) { break 13; }
F1946::run($l3, 270709, 0, 17, 0, 271794, 0, 5, 0, $l0);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t695 = ($l0 === 0);
if ($t695) { break 14; }
F1946::run($l3, 270690, 0, 18, 0, 271794, 0, 5, 0, $l0);
$t696 = ($l0 !== 4294967295);
if ($t696) { break 20; }
F38::run(939906665, 1288);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l4 + 1448, 0);
__storeI64($l4 + 1440, 5);
__storeI32($l4 + 1436, 0);
__storeI32($l4 + 1432, 265819);
F157::run(($l4 + 2656) & 0xFFFFFFFF, $l0, $l11, ($l4 + 1432) & 0xFFFFFFFF);
$t697 = __loadI328U($l4 + 2656);
$t698 = ($t697 === 0);
if ($t698) { break 19; }
$t699 = __loadI64($l4 + 2680);
__storeI64($l4 + 2704, $t699);
$t700 = __loadI64($l4 + 2672);
__storeI64($l4 + 2696, $t700);
$t701 = __loadI64($l4 + 2664);
__storeI64($l4 + 2688, $t701);
F59::run(($l4 + 448) & 0xFFFFFFFF, ($l4 + 2688) & 0xFFFFFFFF);
$t702 = __loadI64($l4 + 464);
$l19 = $t702;
__storeI64($l4 + 1424, $l19);
$t703 = __loadI64($l4 + 456);
__storeI64($l4 + 1416, $t703);
$t704 = __loadI64($l4 + 448);
__storeI64($l4 + 1408, $t704);
$t705 = __loadI64($l4 + 2704);
$t706 = ($t705 >= 1);
if ($t706) { break 17; }
break 18;
} while (false);
F38::run(939906665, 946);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(939906665, 1006);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(939906665, 1021);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(939906665, 1021);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 1057);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 1165);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 1186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 1196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 1206);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 1233);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 1258);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 1268);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 1278);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(939906665, 1355);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(939906665, 1370);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(939906665, 1370);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F61::run(($l4 + 2688) & 0xFFFFFFFF);
} while (false);
F60::run(($l4 + 424) & 0xFFFFFFFF, ($l4 + 1408) & 0xFFFFFFFF);
$t707 = __loadI64($l4 + 440);
$l16 = $t707;
$t708 = __loadI64($l4 + 432);
$l15 = $t708;
$t709 = __loadI32($l4 + 428);
$l7 = $t709;
$t710 = __loadI32($l4 + 424);
$l0 = $t710;
do {
$t711 = ($l19 < 1);
if ($t711) { break 1; }
F61::run(($l4 + 1408) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2648, $l16);
__storeI64($l4 + 2640, $l15);
__storeI32($l4 + 2636, $l7);
__storeI32($l4 + 2632, $l0);
do {
do {
do {
do {
do {
$t712 = ($l20 !== 2);
if ($t712) { break 1; }
$t713 = __loadI3216U($l22);
$t714 = ($t713 !== 29300);
if ($t714) { break 2; }
$l7 = (int)(($l16 < -6917529027641081856));
$t715 = ((($l7) ? ((__shru64($l16, 56)) & 31) : $l15) !== 4);
if ($t715) { break 2; }
$t716 = __loadI32((($l7) ? (($l4 + 2632) & 0xFFFFFFFF) : $l0));
$t717 = ($t716 !== 1937207154);
if ($t717) { break 2; }
$t718 = ($l16 < 1);
if ($t718) { break 4; }
F61::run(($l4 + 2632) & 0xFFFFFFFF);
break 4;
} while (false);
$t719 = ($l20 !== 5);
if ($t719) { break 1; }
$t720 = F20::run($l22, 263055, 5);
$t721 = ($t720 === 0);
if ($t721) { break 2; }
$t722 = F20::run($l22, 272204, 5);
$t723 = ($t722 === 0);
if ($t723) { break 2; }
$t724 = F20::run($l22, 263840, 5);
$t725 = ($t724 === 0);
if ($t725) { break 2; }
} while (false);
$t726 = ($l16 < 1);
if ($t726) { break 4; }
F61::run(($l4 + 2632) & 0xFFFFFFFF);
break 4;
} while (false);
$l7 = (int)(($l16 < -6917529027641081856));
$t727 = ((($l7) ? ((__shru64($l16, 56)) & 31) : $l15) !== 6);
if ($t727) { break 2; }
$t728 = F20::run(($l7) ? (($l4 + 2632) & 0xFFFFFFFF) : $l0, 265467, 6);
$l0 = $t728;
do {
$t729 = ($l16 < 1);
if ($t729) { break 1; }
F61::run(($l4 + 2632) & 0xFFFFFFFF);
} while (false);
$t730 = $l0;
if ($t730) { break 3; }
} while (false);
F1946::run($l3, 269053, 0, 16, 0, 263180, 0, 3, 0, $l10);
do {
do {
do {
$l0 = ($l10 + 1) & 0xFFFFFFFF;
$t731 = ($l0 === 0);
if ($t731) { break 1; }
F1946::run($l3, 269080, 0, 19, 0, 263180, 0, 3, 0, $l0);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t732 = ($l0 === 0);
if ($t732) { break 2; }
F1946::run($l3, 270740, 0, 16, 0, 271794, 0, 5, 0, $l0);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t733 = ($l0 === 0);
if ($t733) { break 3; }
F1946::run($l3, 270773, 0, 19, 0, 271794, 0, 5, 0, $l0);
$t734 = ($l0 !== 4294967295);
if ($t734) { break 5; }
F38::run(939906665, 1454);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 1424);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 1434);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(939906665, 1444);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t735 = ($l16 < 1);
if ($t735) { break 1; }
F61::run(($l4 + 2632) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 4000) & 0xFFFFFFFF;
}
}
