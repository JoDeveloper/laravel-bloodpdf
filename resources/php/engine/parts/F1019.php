<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1019 {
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
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 592) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 504, 0);
__storeI64($l2 + 496, 4607182418800017408);
__storeI64($l2 + 512, 0);
__storeI64($l2 + 528, 0);
__storeI64($l2 + 520, 4607182418800017408);
__storeI64($l2 + 536, 0);
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? ((__shru64($l3, 56)) & 31) : $t1;
$t2 = __loadI32($l1);
$l6 = ($l4) ? $l1 : $t2;
$l7 = ($l6 + 1) & 0xFFFFFFFF;
$l8 = ((($l2 + 184) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l9 = ((($l2 + 280) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l10 = ((($l2 + 400) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l11 = ((($l2 + 352) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l12 = ((($l2 + 352) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l3 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = !__ltu64($l3, $l5);
if ($t3) { break 2; }
$l4 = ($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l5 === $l3);
if ($t4) { break 3; }
do {
do {
do {
$t5 = __loadI328U($l4);
$l13 = $t5;
$l14 = ($l13 + 4294967287) & 0xFFFFFFFF;
$t6 = ($l14 > 23);
if ($t6) { break 1; }
$t7 = ((1 << ($l14 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t7) { break 2; }
} while (false);
$t8 = ($l13 === 44);
if ($t8) { break 1; }
$l15 = __s8_32($l13 & 255);
$l14 = $l4;
$l16 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t9 = __ltu64($l16, $l5);
if ($t9) { break 1; }
$l16 = $l5;
break 4;
} while (false);
do {
$t10 = __loadI328U($l14);
$l13 = ($t10 + 4294967287) & 0xFFFFFFFF;
$t11 = ($l13 > 31);
if ($t11) { break 1; }
$t12 = ((1 << ($l13 & 31)) & 0xFFFFFFFF) & 2155872283;
if ($t12) { break 4; }
} while (false);
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l16 = __add64($l16, 1);
continue 1;
}
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = __add64($l3, 1);
continue 2;
} while (false);
break;
}
do {
do {
$t13 = (__s32($l15) <= __s32(4294967231));
if ($t13) { break 1; }
do {
do {
$t14 = ($l16 === $l5);
if ($t14) { break 1; }
$t15 = __loadI328S((($l6 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t16 = (__s32($t15) <= __s32(4294967231));
if ($t16) { break 2; }
} while (false);
__storeI64($l2 + 128, -5764607523034234880);
__storeI32($l2 + 116, 0);
__storeI32($l2 + 112, $l4);
__storeI64($l2 + 120, __sub64($l16, $l3));
F1006::run(($l2 + 88) & 0xFFFFFFFF, ($l2 + 112) & 0xFFFFFFFF);
__storeI32($l2 + 476, 0);
$t17 = __loadI64($l2 + 104);
$l17 = $t17;
__storeI64($l2 + 488, $l17);
$t18 = __loadI64($l2 + 96);
$l18 = $t18;
__storeI64($l2 + 480, $l18);
$t19 = __loadI32($l2 + 88);
$l15 = $t19;
__storeI32($l2 + 472, $l15);
$l4 = ($l16 & 0xFFFFFFFF);
$l14 = ($l7 + $l4) & 0xFFFFFFFF;
$l4 = ($l6 + $l4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t20 = ($l5 === $l16);
if ($t20) { break 1; }
$t21 = __loadI328U($l4);
$l13 = ($t21 + 4294967287) & 0xFFFFFFFF;
$t22 = ($l13 > 31);
if ($t22) { break 1; }
$t23 = ((1 << ($l13 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t23) { break 3; }
$t24 = ($l13 === 31);
if ($t24) { break 2; }
} while (false);
$t25 = ($l17 < 1);
if ($t25) { break 8; }
F61::run(($l2 + 472) & 0xFFFFFFFF);
break 8;
} while (false);
$l16 = __add64($l16, 1);
$l3 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t26 = __ltu64($l3, $l5);
if ($t26) { break 1; }
$l19 = $l5;
break 2;
} while (false);
$t27 = __loadI328U($l14);
$t28 = ($t27 !== 41);
if ($t28) { break 2; }
$l19 = $l3;
} while (false);
F308::run(($l2 + 64) & 0xFFFFFFFF, $l1, $l16, $l19, 1, 192324439);
$t29 = __loadI64($l2 + 80);
$l16 = $t29;
__storeI64($l2 + 464, $l16);
$t30 = __loadI64($l2 + 72);
$l20 = $t30;
__storeI64($l2 + 456, $l20);
$t31 = __loadI32($l2 + 68);
__storeI32($l2 + 452, $t31);
$t32 = __loadI32($l2 + 64);
$l4 = $t32;
__storeI32($l2 + 448, $l4);
$l3 = ((int)(__ltu64($l3, $l5)));
do {
do {
$l14 = (int)(($l17 < -6917529027641081856));
$l18 = __add64((($l14) ? ((__shru64($l17, 56)) & 31) : $l18), -5);
$t33 = __ltu64(1, $l18);
if ($t33) { break 1; }
do {
do {
$t34 = ($l18 & 0xFFFFFFFF);
if ($t34 === 0) { break 2; } elseif ($t34 === 1) { break 1; } else { break 2; }
} while (false);
$t35 = F20::run(($l14) ? (($l2 + 472) & 0xFFFFFFFF) : $l15, 270181, 6);
$t36 = $t35;
if ($t36) { break 2; }
$l21 = 1;
break 3;
} while (false);
$l21 = 1;
$l14 = ($l14) ? (($l2 + 472) & 0xFFFFFFFF) : $l15;
$t37 = F20::run($l14, 263121, 5);
$t38 = ($t37 === 0);
if ($t38) { break 2; }
$t39 = F20::run($l14, 262894, 5);
$t40 = ($t39 === 0);
if ($t40) { break 2; }
} while (false);
$l21 = 0;
} while (false);
$l3 = __add64($l19, $l3);
$l14 = (int)(($l16 < -6917529027641081856));
$l22 = ($l14) ? ((__shru64($l16, 56)) & 31) : $l20;
$l13 = ($l14) ? (($l2 + 448) & 0xFFFFFFFF) : $l4;
$l23 = 0;
$l18 = 0;
$l20 = 0;
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t41 = !__ltu64($l18, $l22);
if ($t41) { break 8; }
F1338::run(($l2 + 136) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, $l18);
$t42 = __loadI328U($l2 + 136);
$t43 = ($t42 !== 1);
if ($t43) { break 8; }
$t44 = __loadF64($l2 + 144);
$l25 = $t44;
$t45 = __loadI64($l2 + 152);
$l19 = $t45;
$l18 = (__ltu64($l19, $l22)) ? $l22 : $l19;
$l15 = ($l19 & 0xFFFFFFFF);
$l4 = ($l13 + $l15) & 0xFFFFFFFF;
$l16 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t46 = ($l18 === $l16);
if ($t46) { break 1; }
do {
do {
$t47 = __loadI328U($l4);
$l14 = $t47;
$t48 = ($l14 < 65);
if ($t48) { break 1; }
$t49 = ($l14 < 91);
if ($t49) { break 4; }
$t50 = (((($l14 + 4294967199) & 0xFFFFFFFF) & 255) >= 26);
if ($t50) { break 2; }
break 4;
} while (false);
$t51 = ($l14 === 37);
if ($t51) { break 3; }
} while (false);
$l18 = $l16;
} while (false);
do {
do {
do {
do {
$t52 = !__ltu64($l19, $l18);
if ($t52) { break 1; }
$t53 = __ltu64($l22, $l18);
if ($t53) { break 2; }
$l4 = ($l13 + $l15) & 0xFFFFFFFF;
$t54 = __loadI328S($l4);
$t55 = (__s32($t54) <= __s32(4294967231));
if ($t55) { break 3; }
do {
$t56 = ($l18 === $l22);
if ($t56) { break 1; }
$t57 = __loadI328S((($l13 + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t58 = (__s32($t57) <= __s32(4294967231));
if ($t58) { break 5; }
} while (false);
__storeI64($l2 + 560, -5764607523034234880);
__storeI32($l2 + 548, 0);
__storeI32($l2 + 544, $l4);
__storeI64($l2 + 552, __sub64($l18, $l19));
F1006::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 544) & 0xFFFFFFFF);
__storeI32($l2 + 572, 0);
$t59 = __loadI64($l2 + 40);
$l16 = $t59;
__storeI64($l2 + 584, $l16);
$t60 = __loadI64($l2 + 32);
$l19 = $t60;
__storeI64($l2 + 576, $l19);
$t61 = __loadI32($l2 + 24);
$l4 = $t61;
__storeI32($l2 + 568, $l4);
$l14 = (int)(($l16 < -6917529027641081856));
$l19 = ($l14) ? ((__shru64($l16, 56)) & 31) : $l19;
do {
do {
do {
do {
$t62 = $l21 & ((int)(($l20 === 0)));
if ($t62) { break 1; }
$l15 = 0;
do {
$t63 = ($l19 !== 2);
if ($t63) { break 1; }
$l4 = ($l14) ? (($l2 + 568) & 0xFFFFFFFF) : $l4;
$t64 = __loadI3216U($l4);
$t65 = ($t64 === 29808);
if ($t65) { break 3; }
$t66 = __loadI3216U($l4);
$t67 = ($t66 === 28265);
if ($t67) { break 4; }
$t68 = __loadI3216U($l4);
$t69 = ($t68 === 28003);
if ($t69) { break 5; }
$t70 = __loadI3216U($l4);
$l15 = (int)(($t70 === 28013));
} while (false);
do {
$t71 = ($l16 < 1);
if ($t71) { break 1; }
F61::run(($l2 + 568) & 0xFFFFFFFF);
} while (false);
$l25 = ($l15) ? ($l25 * (3.7795275590551185)) : $l25;
break 5;
} while (false);
$l15 = 0;
do {
do {
$l19 = __add64($l19, -3);
$t72 = __ltu64(1, $l19);
if ($t72) { break 1; }
do {
do {
$t73 = ($l19 & 0xFFFFFFFF);
if ($t73 === 0) { break 1; } elseif ($t73 === 1) { break 2; } else { break 1; }
} while (false);
$t74 = F20::run(($l14) ? (($l2 + 568) & 0xFFFFFFFF) : $l4, 272196, 3);
$t75 = $t74;
if ($t75) { break 2; }
do {
$t76 = ($l16 < 1);
if ($t76) { break 1; }
F61::run(($l2 + 568) & 0xFFFFFFFF);
} while (false);
$l25 = $l25 * (57.29577951308232);
break 7;
} while (false);
$l4 = ($l14) ? (($l2 + 568) & 0xFFFFFFFF) : $l4;
$t77 = __loadI32($l4);
$t78 = ($t77 === 1852994932);
if ($t78) { break 2; }
$t79 = __loadI32($l4);
$l15 = (int)(($t79 === 1684107879));
} while (false);
do {
$t80 = ($l16 < 1);
if ($t80) { break 1; }
F61::run(($l2 + 568) & 0xFFFFFFFF);
} while (false);
$l25 = ($l15) ? ($l25 * (0.9)) : $l25;
break 5;
} while (false);
do {
$t81 = ($l16 < 1);
if ($t81) { break 1; }
F61::run(($l2 + 568) & 0xFFFFFFFF);
} while (false);
$l25 = $l25 * (360.0);
break 4;
} while (false);
do {
$t82 = ($l16 < 1);
if ($t82) { break 1; }
F61::run(($l2 + 568) & 0xFFFFFFFF);
} while (false);
$l25 = $l25 * (1.3333333333333333);
break 3;
} while (false);
do {
$t83 = ($l16 < 1);
if ($t83) { break 1; }
F61::run(($l2 + 568) & 0xFFFFFFFF);
} while (false);
$l25 = $l25 * (96.0);
break 2;
} while (false);
do {
$t84 = ($l16 < 1);
if ($t84) { break 1; }
F61::run(($l2 + 568) & 0xFFFFFFFF);
} while (false);
$l25 = $l25 * (37.79527559055118);
} while (false);
do {
$t85 = __ltu64($l20, $l24);
if ($t85) { break 1; }
F68::run(($l2 + 8) & 0xFFFFFFFF, $l23, $l20, $l24, 8, 575607891);
$t86 = __loadI32($l2 + 8);
$l23 = $t86;
$t87 = __loadI64($l2 + 16);
$l24 = $t87;
} while (false);
__storeF64((($l23 + (((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l25);
$l20 = __add64($l20, 1);
continue 6;
} while (false);
F41::run(287803945, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(287803945, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(287803945, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l16 = __add64($l16, 1);
continue 1;
}
break;
}
} while (false);
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l3 = __add64($l3, 1);
continue 1;
}
} while (false);
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l16 = __add64($l16, 1);
continue 1;
}
} while (false);
F46::run(96162219, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(96162219, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l2 + 344, 0);
__storeI64($l2 + 336, 79);
__storeI32($l2 + 332, 0);
__storeI32($l2 + 328, 279377);
$t88 = F58::run(($l2 + 328) & 0xFFFFFFFF, ($l2 + 472) & 0xFFFFFFFF);
$l4 = $t88;
do {
$t89 = ($l17 < 1);
if ($t89) { break 1; }
F61::run(($l2 + 472) & 0xFFFFFFFF);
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
$t90 = $l4;
if ($t90 === 0) { break 8; } elseif ($t90 === 1) { break 9; } elseif ($t90 === 2) { break 10; } elseif ($t90 === 3) { break 1; } elseif ($t90 === 4) { break 2; } elseif ($t90 === 5) { break 3; } elseif ($t90 === 6) { break 4; } elseif ($t90 === 7) { break 5; } elseif ($t90 === 8) { break 6; } elseif ($t90 === 9) { break 7; } else { break 11; }
} while (false);
do {
$t91 = ($l20 === 0);
if ($t91) { break 1; }
$t92 = __loadF64($l23);
$l25 = $t92;
do {
$t93 = ($l24 === 0);
if ($t93) { break 1; }
F70::run($l23);
} while (false);
$t94 = F1649::run($l25 * (0.017453292519943295));
$l25 = $t94;
__storeI64($l11, 0);
__storeI64($l11 + 8, 0);
__storeI64($l2 + 376, 4607182418800017408);
__storeF64($l2 + 368, $l25);
__storeI64($l2 + 360, 0);
__storeI64($l2 + 352, 4607182418800017408);
break 25;
} while (false);
$t95 = ($l24 === 0);
if ($t95) { break 22; }
F70::run($l23);
break 22;
} while (false);
do {
$t96 = ($l20 === 0);
if ($t96) { break 1; }
$t97 = __loadF64($l23);
$l25 = $t97;
do {
$t98 = ($l24 === 0);
if ($t98) { break 1; }
F70::run($l23);
} while (false);
$t99 = F1649::run($l25 * (0.017453292519943295));
$l25 = $t99;
__storeI64($l11, 0);
__storeI64($l11 + 8, 0);
__storeI64($l2 + 376, 4607182418800017408);
__storeI64($l2 + 368, 0);
__storeF64($l2 + 360, $l25);
__storeI64($l2 + 352, 4607182418800017408);
break 24;
} while (false);
$t100 = ($l24 === 0);
if ($t100) { break 21; }
F70::run($l23);
break 21;
} while (false);
$t101 = __ltu64(5, $l20);
if ($t101) { break 9; }
$t102 = ($l24 === 0);
if ($t102) { break 20; }
F70::run($l23);
break 20;
} while (false);
do {
$t103 = ($l20 === 0);
if ($t103) { break 1; }
$t104 = __loadF64($l23);
$l25 = $t104;
do {
$t105 = ($l24 === 0);
if ($t105) { break 1; }
F70::run($l23);
} while (false);
__storeI64($l12, 0);
__storeI64($l12 + 8, 0);
__storeI64($l2 + 352, 4607182418800017408);
__storeI64($l2 + 392, 0);
__storeF64($l2 + 384, $l25);
break 21;
} while (false);
$t106 = ($l24 === 0);
if ($t106) { break 19; }
F70::run($l23);
break 19;
} while (false);
do {
$t107 = ($l20 === 0);
if ($t107) { break 1; }
$t108 = __loadF64($l23);
$l25 = $t108;
do {
$t109 = ($l24 === 0);
if ($t109) { break 1; }
F70::run($l23);
} while (false);
__storeI64($l12, 0);
__storeI64($l12 + 8, 0);
__storeI64($l2 + 352, 4607182418800017408);
__storeF64($l2 + 392, $l25);
__storeI64($l2 + 384, 0);
break 20;
} while (false);
$t110 = ($l24 === 0);
if ($t110) { break 18; }
F70::run($l23);
break 18;
} while (false);
do {
$t111 = ($l20 === 0);
if ($t111) { break 1; }
$t112 = __loadF64($l23);
$l25 = $t112;
do {
$t113 = ($l24 === 0);
if ($t113) { break 1; }
F70::run($l23);
} while (false);
__storeI64($l12, 0);
__storeI64($l12 + 8, 0);
__storeI64($l11, 0);
__storeI64($l11 + 8, 0);
__storeF64($l2 + 352, $l25);
break 19;
} while (false);
$t114 = ($l24 === 0);
if ($t114) { break 17; }
F70::run($l23);
break 17;
} while (false);
do {
$t115 = ($l20 === 0);
if ($t115) { break 1; }
$t116 = __loadF64($l23);
$l25 = $t116;
do {
$t117 = ($l24 === 0);
if ($t117) { break 1; }
F70::run($l23);
} while (false);
__storeI64($l12, 0);
__storeI64($l12 + 8, 0);
__storeI64($l11, 0);
__storeI64($l11 + 8, 0);
__storeI64($l2 + 352, 4607182418800017408);
__storeF64($l2 + 376, $l25);
break 19;
} while (false);
$t118 = ($l24 === 0);
if ($t118) { break 16; }
F70::run($l23);
break 16;
} while (false);
$t119 = ($l20 === 0);
if ($t119) { break 14; }
$t120 = __loadF64($l23);
$l25 = $t120;
$t121 = ($l20 === 1);
if ($t121) { break 11; }
$t122 = __loadF64((($l23 + 8) & 0xFFFFFFFF));
$l26 = $t122;
$t123 = (((int)(($l24 === 0))) === 0);
if ($t123) { break 12; }
break 13;
} while (false);
$t124 = ($l20 === 0);
if ($t124) { break 9; }
$t125 = __loadF64($l23);
$l25 = $t125;
$t126 = ($l20 === 1);
if ($t126) { break 6; }
$t127 = __loadF64((($l23 + 8) & 0xFFFFFFFF));
$l26 = $t127;
$t128 = (((int)(($l24 === 0))) === 0);
if ($t128) { break 7; }
break 8;
} while (false);
$t129 = ($l20 === 0);
if ($t129) { break 4; }
$t130 = __loadF64($l23);
F1398::run(($l2 + 48) & 0xFFFFFFFF, $t130 * (0.017453292519943295));
$t131 = __loadF64($l2 + 48);
$l25 = $t131;
$t132 = __loadF64($l2 + 56);
$l26 = $t132;
__storeI64($l10, 0);
__storeI64($l10 + 8, 0);
__storeF64($l2 + 424, $l26);
__storeF64($l2 + 408, $l25);
__storeF64($l2 + 400, $l26);
__storeF64($l2 + 416, -$l25);
$t133 = !__ltu64(2, $l20);
if ($t133) { break 3; }
__storeI64($l9, 0);
__storeI64($l9 + 8, 0);
__storeI64($l2 + 304, 4607182418800017408);
__storeI64($l2 + 280, 4607182418800017408);
$t134 = __loadF64((($l23 + 16) & 0xFFFFFFFF));
$l25 = $t134;
__storeF64($l2 + 320, $l25);
$t135 = __loadF64((($l23 + 8) & 0xFFFFFFFF));
$l26 = $t135;
__storeF64($l2 + 312, $l26);
$l26 = -$l26;
F1020::run(($l2 + 136) & 0xFFFFFFFF, ($l2 + 280) & 0xFFFFFFFF, ($l2 + 400) & 0xFFFFFFFF);
do {
$t136 = ($l24 === 0);
if ($t136) { break 1; }
F70::run($l23);
} while (false);
__storeI64($l8 + 8, 0);
__storeI64($l8, 0);
__copy($__bloodpdfEngineM, ($l2 + 232) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF, 48);
__storeF64($l2 + 224, -$l25);
__storeF64($l2 + 216, $l26);
__storeI64($l2 + 208, 4607182418800017408);
__storeI64($l2 + 184, 4607182418800017408);
F1020::run(($l2 + 352) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF, ($l2 + 184) & 0xFFFFFFFF);
break 15;
} while (false);
$t137 = ($l24 === 0);
if ($t137) { break 12; }
F70::run($l23);
break 12;
} while (false);
$t138 = __loadF64($l23 + 40);
$l25 = $t138;
$t139 = __loadF64($l23 + 32);
$l26 = $t139;
$t140 = __loadF64($l23 + 24);
$l27 = $t140;
$t141 = __loadF64($l23 + 16);
$l28 = $t141;
$t142 = __loadF64($l23 + 8);
$l29 = $t142;
$t143 = __loadF64($l23);
$l30 = $t143;
do {
$t144 = ($l24 === 0);
if ($t144) { break 1; }
F70::run($l23);
} while (false);
__storeF64($l2 + 352, $l30);
__storeF64($l2 + 360, $l29);
__storeF64($l2 + 368, $l28);
__storeF64($l2 + 376, $l27);
__storeF64($l2 + 384, $l26);
__storeF64($l2 + 392, $l25);
break 13;
} while (false);
do {
$t145 = ($l24 === 0);
if ($t145) { break 1; }
F70::run($l23);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 352) & 0xFFFFFFFF, ($l2 + 400) & 0xFFFFFFFF, 48);
break 12;
} while (false);
$t146 = ($l24 === 0);
if ($t146) { break 9; }
F70::run($l23);
break 9;
} while (false);
$l26 = $l25;
$t147 = ($l24 === 0);
if ($t147) { break 2; }
} while (false);
F70::run($l23);
} while (false);
__storeI64($l12, 0);
__storeI64($l12 + 8, 0);
__storeI64($l11, 0);
__storeI64($l11 + 8, 0);
__storeF64($l2 + 352, $l25);
__storeF64($l2 + 376, $l26);
break 8;
} while (false);
$t148 = ($l24 === 0);
if ($t148) { break 5; }
F70::run($l23);
break 5;
} while (false);
$l26 = 0.0;
$t149 = ($l24 === 0);
if ($t149) { break 2; }
} while (false);
F70::run($l23);
} while (false);
__storeI64($l12, 0);
__storeI64($l12 + 8, 0);
__storeI64($l2 + 352, 4607182418800017408);
__storeF64($l2 + 392, $l26);
__storeF64($l2 + 384, $l25);
break 3;
} while (false);
$t150 = ($l24 === 0);
if ($t150) { break 1; }
F70::run($l23);
} while (false);
__storeI64($l12, 0);
__storeI64($l12 + 8, 0);
__storeI64($l11, 0);
__storeI64($l11 + 8, 0);
__storeI64($l2 + 352, 4607182418800017408);
} while (false);
__storeI64($l2 + 376, 4607182418800017408);
} while (false);
F1020::run(($l2 + 136) & 0xFFFFFFFF, ($l2 + 496) & 0xFFFFFFFF, ($l2 + 352) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l2 + 496) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF, 48);
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l2 + 496) & 0xFFFFFFFF, 48);
$__bloodpdfEngineG0 = ($l2 + 592) & 0xFFFFFFFF;
}
}
