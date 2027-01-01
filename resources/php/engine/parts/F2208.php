<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2208 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0.0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l8 = ($__bloodpdfEngineG0 - 82208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__fill($__bloodpdfEngineM, ($l8 + 81104) & 0xFFFFFFFF, 0, 688);
__fill($__bloodpdfEngineM, ($l8 + 70800) & 0xFFFFFFFF, 0, 5352);
__fill($__bloodpdfEngineM, ($l8 + 50088) & 0xFFFFFFFF, 0, 568);
__fill($__bloodpdfEngineM, ($l8 + 37128) & 0xFFFFFFFF, 0, 568);
__fill($__bloodpdfEngineM, ($l8 + 28649) & 0xFFFFFFFF, 0, 2535);
__fill($__bloodpdfEngineM, ($l8 + 28425) & 0xFFFFFFFF, 0, 224);
do {
do {
$t0 = (($l4 & 1) === 0);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 13968);
$l9 = $t1;
$t2 = __loadI64($l0 + 13960);
$l10 = (int)(($l9 < -6917529027641081856));
$l11 = ($l10) ? ((__shru64($l9, 56)) & 31) : $t2;
$l12 = ($l0 + 13952) & 0xFFFFFFFF;
$t3 = __loadI64($l0 + 14048);
$l9 = $t3;
$l13 = 0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t4 = !__ltu64($l9, $l11);
if ($t4) { break 1; }
do {
$t5 = __loadI32($l12);
$l15 = ($l10) ? $l12 : $t5;
$l16 = ($l15 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t6 = __loadI328U($l16);
$t7 = ($t6 === 60);
if ($t7) { break 1; }
$l9 = __add64($l9, 1);
continue 8;
} while (false);
do {
$l17 = __add64($l9, 3);
$t8 = !__ltu64($l17, $l11);
if ($t8) { break 1; }
$t9 = __loadI328U((($l16 + 1) & 0xFFFFFFFF));
$t10 = ($t9 !== 33);
if ($t10) { break 1; }
$t11 = __loadI328U((($l16 + 2) & 0xFFFFFFFF));
$t12 = ($t11 !== 45);
if ($t12) { break 1; }
$t13 = __loadI328U((($l15 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t14 = ($t13 !== 45);
if ($t14) { break 1; }
$l17 = __add64($l9, 6);
$l17 = __add64(((__ltu64($l17, $l11)) ? $l11 : $l17), -2);
$l9 = __add64($l9, 4);
$l16 = ($l16 + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t15 = !__ltu64((__add64($l9, 2)), $l11);
if ($t15) { break 1; }
$t16 = __loadI328U($l16);
$t17 = ($t16 !== 45);
if ($t17) { break 2; }
$t18 = __loadI328U((($l16 + 1) & 0xFFFFFFFF));
$t19 = ($t18 !== 45);
if ($t19) { break 2; }
$t20 = __loadI328U((($l16 + 2) & 0xFFFFFFFF));
$t21 = ($t20 !== 62);
if ($t21) { break 2; }
$l17 = $l9;
} while (false);
$l9 = __add64($l17, 3);
continue 10;
} while (false);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
$l18 = 0;
$l19 = __add64($l9, 1);
$l20 = $l19;
do {
$t22 = !__ltu64($l19, $l11);
if ($t22) { break 1; }
$t23 = __loadI328U((($l15 + (($l19 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l18 = (int)(($t23 === 47));
$l20 = ($l18) ? (__add64($l9, 2)) : $l19;
} while (false);
$l17 = (__ltu64($l20, $l11)) ? $l11 : $l20;
$l21 = ($l20 & 0xFFFFFFFF);
$l16 = ($l15 + $l21) & 0xFFFFFFFF;
$l9 = $l20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = ($l17 === $l9);
if ($t24) { break 2; }
do {
$t25 = __loadI328S($l16);
$l22 = $t25;
$t26 = F2251::run($l22);
$t27 = (($t26 & 1) === 0);
if ($t27) { break 1; }
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 2;
} while (false);
break;
}
do {
$t28 = ($l20 === $l11);
if ($t28) { break 1; }
$t29 = __loadI328S((($l15 + $l21) & 0xFFFFFFFF));
$t30 = (__s32($t29) <= __s32(4294967231));
if ($t30) { break 3; }
} while (false);
$t31 = (__s32($l22) <= __s32(4294967231));
if ($t31) { break 3; }
__storeI64($l8 + 24800, -5764607523034234880);
__storeI32($l8 + 24788, 0);
$l17 = __sub64($l9, $l20);
__storeI64($l8 + 24792, $l17);
$l15 = ($l15 + $l21) & 0xFFFFFFFF;
__storeI32($l8 + 24784, $l15);
do {
do {
do {
$t32 = F302::run(($l8 + 24784) & 0xFFFFFFFF, 1247792);
$t33 = (($t32 & 1) === 0);
if ($t33) { break 1; }
$t34 = ($l18 === 0);
if ($t34) { break 2; }
$t35 = ($l13 === 0);
if ($t35) { break 12; }
$l13 = ($l13 + 4294967295) & 0xFFFFFFFF;
break 9;
} while (false);
$t36 = $l13;
if ($t36) { break 8; }
$t37 = ($l18 === 0);
if ($t37) { break 2; }
break 7;
} while (false);
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$t38 = $l13;
if ($t38) { break 7; }
F45::run(920717665, 194);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l8 + 28024, -5764607523034234880);
__storeI64($l8 + 28016, $l17);
__storeI32($l8 + 28012, 0);
__storeI32($l8 + 28008, $l15);
$t39 = F302::run(($l8 + 28008) & 0xFFFFFFFF, 1247960);
$t40 = (($t39 & 1) === 0);
if ($t40) { break 5; }
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$t41 = ($l14 === 0);
if ($t41) { break 4; }
$l13 = 0;
$t42 = ($l14 > 511);
if ($t42) { break 9; }
break 6;
} while (false);
$l14 = (($l14 > 1)) ? $l14 : 1;
break 8;
} while (false);
F52::run(920717665, 168);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(920717665, 168);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(920717665, 211);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l8 + 23880, -5764607523034234880);
__storeI64($l8 + 23872, $l17);
__storeI32($l8 + 23868, 0);
__storeI32($l8 + 23864, $l15);
$t43 = F302::run(($l8 + 23864) & 0xFFFFFFFF, 1247696);
$t44 = $t43 & 1;
if ($t44) { break 4; }
__storeI64($l8 + 27600, -5764607523034234880);
__storeI64($l8 + 27592, $l17);
__storeI32($l8 + 27588, 0);
__storeI32($l8 + 27584, $l15);
$t45 = F302::run(($l8 + 27584) & 0xFFFFFFFF, 1247600);
$t46 = $t45 & 1;
if ($t46) { break 4; }
__storeI64($l8 + 27848, -5764607523034234880);
__storeI64($l8 + 27840, $l17);
$l13 = 0;
__storeI32($l8 + 27836, 0);
__storeI32($l8 + 27832, $l15);
$t47 = F302::run(($l8 + 27832) & 0xFFFFFFFF, 1247816);
$t48 = $t47 & 1;
if ($t48) { break 4; }
} while (false);
$l17 = (__ltu64($l9, $l11)) ? $l11 : $l9;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t49 = !__ltu64($l9, $l11);
if ($t49) { break 1; }
$t50 = __loadI328U($l16);
$l22 = $t50;
do {
$l18 = $l15 & 255;
$t51 = ($l18 === 0);
if ($t51) { break 1; }
$l15 = (($l22 === $l18)) ? 0 : $l15;
break 5;
} while (false);
$t52 = ($l22 === 34);
if ($t52) { break 3; }
$t53 = ($l22 === 39);
if ($t53) { break 3; }
$t54 = ($l22 !== 62);
if ($t54) { break 2; }
$l17 = __add64($l9, 1);
} while (false);
$l9 = (__ltu64($l19, $l17)) ? $l17 : $l19;
continue 5;
} while (false);
$l15 = 0;
break 2;
} while (false);
$l15 = $l22;
} while (false);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
break;
}
} while (false);
$t55 = __loadI64($l0 + 13968);
$l9 = $t55;
$t56 = __loadI64($l0 + 13960);
$l10 = (int)(($l9 < -6917529027641081856));
$l11 = ($l10) ? ((__shru64($l9, 56)) & 31) : $t56;
$l15 = ($l0 + 13952) & 0xFFFFFFFF;
$t57 = __loadI64($l0 + 14048);
$l9 = $t57;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t58 = __ltu64($l9, $l11);
if ($t58) { break 1; }
$l14 = 0;
break 3;
} while (false);
do {
$t59 = __loadI32($l15);
$l22 = ($l10) ? $l15 : $t59;
$l12 = ($l22 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t60 = __loadI328U($l12);
$l18 = $t60;
$l16 = ($l18 + 4294967287) & 0xFFFFFFFF;
$t61 = ($l16 > 23);
if ($t61) { break 1; }
$t62 = ((((1 << ($l16 & 31)) & 0xFFFFFFFF) & 8388635) === 0);
if ($t62) { break 1; }
$l9 = __add64($l9, 1);
continue 2;
} while (false);
$l14 = 1;
$t63 = ($l18 !== 60);
if ($t63) { break 2; }
do {
$l17 = __add64($l9, 3);
$t64 = !__ltu64($l17, $l11);
if ($t64) { break 1; }
$t65 = __loadI328U((($l12 + 1) & 0xFFFFFFFF));
$t66 = ($t65 !== 33);
if ($t66) { break 1; }
$t67 = __loadI328U((($l12 + 2) & 0xFFFFFFFF));
$t68 = ($t67 !== 45);
if ($t68) { break 1; }
$t69 = __loadI328U((($l22 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t70 = ($t69 !== 45);
if ($t70) { break 1; }
$l17 = __add64($l9, 6);
$l17 = __add64(((__ltu64($l17, $l11)) ? $l11 : $l17), -2);
$l9 = __add64($l9, 4);
$l16 = ($l12 + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t71 = !__ltu64((__add64($l9, 2)), $l11);
if ($t71) { break 1; }
$t72 = __loadI328U($l16);
$t73 = ($t72 !== 45);
if ($t73) { break 2; }
$t74 = __loadI328U((($l16 + 1) & 0xFFFFFFFF));
$t75 = ($t74 !== 45);
if ($t75) { break 2; }
$t76 = __loadI328U((($l16 + 2) & 0xFFFFFFFF));
$t77 = ($t76 !== 62);
if ($t77) { break 2; }
$l17 = $l9;
} while (false);
$l9 = __add64($l17, 3);
continue 4;
} while (false);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
$l17 = __add64($l9, 1);
$t78 = !__ltu64($l17, $l11);
if ($t78) { break 2; }
$t79 = __loadI328U((($l22 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t80 = ($t79 !== 47);
if ($t80) { break 2; }
$l16 = ($l12 + 2) & 0xFFFFFFFF;
$l17 = __add64($l9, 2);
$l9 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t81 = ($l11 !== $l9);
if ($t81) { break 1; }
$l9 = $l11;
break 3;
} while (false);
$t82 = __loadI328U($l16);
$t83 = F2251::run($t82);
$t84 = (($t83 & 1) === 0);
if ($t84) { break 2; }
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
do {
$t85 = ($l17 === $l11);
if ($t85) { break 1; }
$t86 = __loadI328S((($l22 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t87 = (__s32($t86) > __s32(4294967231));
if ($t87) { break 1; }
F52::run(256496657, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t88 = ($l9 === $l11);
if ($t88) { break 1; }
$t89 = __loadI328S((($l22 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t90 = (__s32($t89) <= __s32(4294967231));
if ($t90) { break 2; }
} while (false);
__storeI64($l8 + 24800, -5764607523034234880);
$l14 = 0;
__storeI32($l8 + 24788, 0);
$l20 = __sub64($l9, $l17);
__storeI64($l8 + 24792, $l20);
$l16 = ($l22 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI32($l8 + 24784, $l16);
$t91 = F302::run(($l8 + 24784) & 0xFFFFFFFF, 1247984);
$t92 = $t91 & 1;
if ($t92) { break 3; }
__storeI64($l8 + 23880, -5764607523034234880);
__storeI64($l8 + 23872, $l20);
$l14 = 0;
__storeI32($l8 + 23868, 0);
__storeI32($l8 + 23864, $l16);
$t93 = F302::run(($l8 + 23864) & 0xFFFFFFFF, 1247768);
$t94 = $t93 & 1;
if ($t94) { break 3; }
$l17 = (__ltu64($l9, $l11)) ? $l11 : $l9;
$l16 = ($l22 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t95 = ($l17 === $l9);
if ($t95) { break 1; }
$t96 = __loadI328U($l16);
$t97 = ($t96 !== 62);
if ($t97) { break 2; }
$l17 = $l9;
} while (false);
$l9 = __add64($l17, 1);
continue 4;
} while (false);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
break;
}
F52::run(256496657, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l21 = ($l0 + 13296) & 0xFFFFFFFF;
$l22 = ($l14) ? $l1 : 4294967295;
do {
do {
do {
do {
do {
do {
do {
do {
$t98 = __loadI328U($l0 + 16041);
$t99 = $t98;
if ($t99) { break 1; }
$l12 = ($l8 + 77560) & 0xFFFFFFFF;
$l18 = ($l8 + 77616) & 0xFFFFFFFF;
$l2 = ($l8 + 76488) & 0xFFFFFFFF;
$l3 = ($l8 + 77432) & 0xFFFFFFFF;
$l13 = ($l8 + 77304) & 0xFFFFFFFF;
$l23 = ($l8 + 77176) & 0xFFFFFFFF;
$l24 = ($l8 + 77048) & 0xFFFFFFFF;
$l25 = ($l8 + 76920) & 0xFFFFFFFF;
$l26 = ($l8 + 76792) & 0xFFFFFFFF;
$l27 = ($l8 + 76664) & 0xFFFFFFFF;
$l10 = ($l8 + 77592) & 0xFFFFFFFF;
__storeI64($l8 + 81808, 0);
__storeI64($l8 + 81800, 0);
__storeI64($l8 + 81792, 0);
$t100 = __loadI32($l0 + 13808);
$l16 = $t100;
$t101 = __loadI64($l0 + 13816);
$l9 = $t101;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t102 = ($l9 === 0);
if ($t102) { break 2; }
$t103 = __loadI64($l16 + 16);
$l11 = $t103;
__storeI64($l8 + 31200, $l11);
$t104 = __loadI64($l16 + 8);
__storeI64($l8 + 31192, $t104);
$t105 = __loadI64($l16);
__storeI64($l8 + 31184, $t105);
do {
do {
$t106 = ($l11 > 0);
if ($t106) { break 1; }
$t107 = ($l11 !== -5764607523034234880);
if ($t107) { break 2; }
} while (false);
F73::run(($l8 + 31184) & 0xFFFFFFFF);
} while (false);
$t108 = F74::run(($l8 + 81792) & 0xFFFFFFFF, 24, 551279577);
$l15 = $t108;
$t109 = __loadI64($l8 + 31200);
__storeI64($l15 + 16, $t109);
$t110 = __loadI64($l8 + 31192);
__storeI64($l15 + 8, $t110);
$t111 = __loadI64($l8 + 31184);
__storeI64($l15, $t111);
$l9 = __add64($l9, -1);
$l16 = ($l16 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l28 = ($l0 + 15080) & 0xFFFFFFFF;
F354::run(($l8 + 81104) & 0xFFFFFFFF, ($l8 + 81792) & 0xFFFFFFFF, $l28, ($l0 + 14096) & 0xFFFFFFFF);
$l16 = ((($l8 + 81104) & 0xFFFFFFFF) + 464) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 80936) & 0xFFFFFFFF, $l16, 168);
$t112 = __loadI64($l8 + 81752);
$l9 = $t112;
$t113 = __loadI64($l8 + 81744);
$l11 = $t113;
$t114 = __loadI32($l8 + 81736);
$l15 = $t114;
$t115 = __loadF64($l8 + 81768);
$l29 = $t115;
$t116 = __loadF64($l8 + 81760);
$l30 = $t116;
$t117 = __loadF64($l8 + 81776);
$l31 = $t117;
$t118 = __loadF64($l8 + 81784);
$l32 = $t118;
__fill($__bloodpdfEngineM, $l16, 0, 224);
__copy($__bloodpdfEngineM, ($l8 + 80768) & 0xFFFFFFFF, ($l8 + 80936) & 0xFFFFFFFF, 168);
__fill($__bloodpdfEngineM, ($l8 + 80936) & 0xFFFFFFFF, 0, 168);
$t119 = __loadI32($l0 + 13664);
$t120 = __loadI64($l0 + 13672);
$l17 = $t120;
F641::run(($l8 + 224) & 0xFFFFFFFF, (($l17 === 0)) ? 1298368 : $t119, $l17);
__storeI64($l8 + 80728, 0);
__storeI64($l8 + 80736, 0);
__storeI64($l8 + 80744, 0);
$t121 = __loadI64($l8 + 240);
__storeI64($l8 + 80696, $t121);
$t122 = __loadI64($l8 + 232);
__storeI64($l8 + 80688, $t122);
$t123 = __loadI64($l8 + 224);
__storeI64($l8 + 80680, $t123);
$t124 = __loadI64($l0 + 13568);
__storeI64($l8 + 80632, $t124);
$t125 = __loadI64($l0 + 13576);
__storeI64($l8 + 80640, $t125);
$t126 = __loadI64($l0 + 13584);
__storeI64($l8 + 80648, $t126);
F2252::run(((($l8 + 80488) & 0xFFFFFFFF) + 144) & 0xFFFFFFFF);
$t127 = __loadI64($l0 + 13656);
__storeI64($l8 + 80672, $t127);
$t128 = __loadI64($l0 + 13648);
__storeI64($l8 + 80664, $t128);
$t129 = __loadI64($l0 + 13640);
__storeI64($l8 + 80656, $t129);
F2253::run(((($l8 + 80488) & 0xFFFFFFFF) + 168) & 0xFFFFFFFF);
$t130 = __loadI64($l0 + 13704);
__storeI64($l8 + 80720, $t130);
$t131 = __loadI64($l0 + 13696);
__storeI64($l8 + 80712, $t131);
$t132 = __loadI64($l0 + 13688);
__storeI64($l8 + 80704, $t132);
F940::run(($l8 + 80704) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l8 + 80488) & 0xFFFFFFFF, $l21, 144);
F371::run(($l8 + 80488) & 0xFFFFFFFF);
__storeI64($l8 + 80752, 4625196817309499392);
__storeI64($l8 + 80760, -4294967296);
$l33 = ($l0 + 15944) & 0xFFFFFFFF;
F387::run($l28, ($l8 + 80768) & 0xFFFFFFFF, $l6, $l33);
$t133 = __loadI32($l6 + 24);
$t134 = __loadI64($l6 + 32);
$t135 = __loadI328U($l0 + 15353);
F297::run($t133, $t134, (int)(($t135 !== 0)));
$t136 = __loadI328U($l0 + 15353);
$l16 = $t136;
__storeI328($l6 + 96, (int)(($l16 !== 0)));
$t137 = __loadI32($l6 + 24);
$t138 = __loadI64($l6 + 32);
F298::run($t137, $t138, 236 >> ($l16 & 31));
F370::run(($l8 + 24784) & 0xFFFFFFFF, ($l8 + 80488) & 0xFFFFFFFF, $l28);
$l34 = ($l0 + 15592) & 0xFFFFFFFF;
F2249::run($l34);
__copy($__bloodpdfEngineM, $l34, ($l8 + 24784) & 0xFFFFFFFF, 144);
__storeF64($l0 + 16024, $l32);
__storeF64($l0 + 16016, $l31);
__copy($__bloodpdfEngineM, ($l8 + 24784) & 0xFFFFFFFF, ($l8 + 81104) & 0xFFFFFFFF, 464);
__fill($__bloodpdfEngineM, ($l8 + 81104) & 0xFFFFFFFF, 0, 464);
F2211::run(($l8 + 77648) & 0xFFFFFFFF, ($l8 + 80768) & 0xFFFFFFFF, $l30, $l29, ($l8 + 24784) & 0xFFFFFFFF);
__storeI32($l8 + 80484, $l14);
__storeI32($l8 + 80480, $l22);
F284::run(($l8 + 24784) & 0xFFFFFFFF, $l6);
$t139 = __loadI32($l8 + 79888);
$t140 = __loadI64($l8 + 79896);
$t141 = __loadI64($l8 + 79904);
F2077::run($t139, $t140, $t141);
$t142 = __loadI64($l8 + 24808);
__storeI64($l8 + 79912, $t142);
$t143 = __loadI64($l8 + 24800);
__storeI64($l8 + 79904, $t143);
$t144 = __loadI64($l8 + 24792);
__storeI64($l8 + 79896, $t144);
$t145 = __loadI64($l8 + 24784);
__storeI64($l8 + 79888, $t145);
F2212::run(($l8 + 77648) & 0xFFFFFFFF, ($l8 + 80488) & 0xFFFFFFFF);
F347::run($l15, $l11, $l9);
$t146 = __loadI32($l8 + 78368);
$t147 = __loadI64($l8 + 78376);
$t148 = __loadI32($l8 + 79944);
$t149 = __loadI64($l8 + 79952);
$l9 = $t149;
F391::run(($l8 + 80768) & 0xFFFFFFFF, ($l8 + 80488) & 0xFFFFFFFF, $t146, $t147, (($l9 === 0)) ? 1298368 : $t148, $l9);
__storeI32($l8 + 80480, 4294967295);
$t150 = __loadI32($l8 + 80768);
$t151 = __loadI64($l8 + 80776);
$t152 = __loadI64($l8 + 80784);
F369::run($t150, $t151, $t152);
__storeI64($l8 + 80784, 0);
__storeI64($l8 + 80776, 0);
__storeI64($l8 + 80768, 0);
F440::run(($l8 + 24784) & 0xFFFFFFFF);
$l16 = ((($l8 + 77648) & 0xFFFFFFFF) + 464) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 76176) & 0xFFFFFFFF, $l16, 312);
__copy($__bloodpdfEngineM, $l16, ($l8 + 24784) & 0xFFFFFFFF, 312);
$t153 = __loadI64($l8 + 79960);
__storeI64($l10 + 16, $t153);
$t154 = __loadI64($l8 + 79952);
__storeI64($l10 + 8, $t154);
$t155 = __loadI64($l8 + 79944);
__storeI64($l10, $t155);
__storeI64($l8 + 79944, 0);
__storeI64($l8 + 79952, 0);
__storeI64($l8 + 79960, 0);
$l35 = ($l8 + 78864) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l27, $l35, 128);
__fill($__bloodpdfEngineM, $l35, 0, 128);
$l27 = ($l8 + 78992) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l26, $l27, 128);
__fill($__bloodpdfEngineM, $l27, 0, 128);
$l16 = ($l8 + 79120) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l25, $l16, 128);
__fill($__bloodpdfEngineM, $l16, 0, 128);
$l16 = ($l8 + 79248) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l24, $l16, 128);
__fill($__bloodpdfEngineM, $l16, 0, 128);
$l16 = ($l8 + 79376) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l23, $l16, 128);
__fill($__bloodpdfEngineM, $l16, 0, 128);
$l16 = ($l8 + 79504) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l13, $l16, 128);
__fill($__bloodpdfEngineM, $l16, 0, 128);
$l16 = ($l8 + 79632) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l3, $l16, 128);
__fill($__bloodpdfEngineM, $l16, 0, 128);
__copy($__bloodpdfEngineM, $l2, ($l8 + 78688) & 0xFFFFFFFF, 176);
$l16 = ($l8 + 79888) & 0xFFFFFFFF;
do {
$t156 = __loadI328U($l8 + 76488);
$t157 = ($t156 !== 1);
if ($t157) { break 1; }
F2254::run($l2);
} while (false);
$t158 = __loadI64($l8 + 79936);
__storeI64($l18 + 16, $t158);
$t159 = __loadI64($l8 + 79928);
__storeI64($l18 + 8, $t159);
$t160 = __loadI64($l8 + 79920);
__storeI64($l18, $t160);
F2255::run($l18);
$t161 = __loadI64($l16 + 24);
__storeI64($l12 + 24, $t161);
$t162 = __loadI64($l16 + 16);
__storeI64($l12 + 16, $t162);
$t163 = __loadI64($l16 + 8);
__storeI64($l12 + 8, $t163);
$t164 = __loadI64($l16);
__storeI64($l12, $t164);
F2071::run($l12);
$t165 = __loadF64($l8 + 80448);
__storeF64($l8 + 77640, $t165);
$t166 = __loadI32($l8 + 76432);
$t167 = __loadI64($l8 + 76440);
$t168 = F394::run($t166, $t167);
$l25 = $t168;
do {
$t169 = __loadI328U($l0 + 15352);
$t170 = ($t169 !== 1);
if ($t170) { break 1; }
F353::run(($l8 + 24784) & 0xFFFFFFFF);
$l16 = ($l0 + 15840) & 0xFFFFFFFF;
F2213::run($l16);
__copy($__bloodpdfEngineM, $l16, ($l8 + 24784) & 0xFFFFFFFF, 48);
$t171 = __loadI32($l8 + 77592);
$t172 = __loadI64($l8 + 77600);
$l9 = $t172;
F2214::run($l16, ($l8 + 80488) & 0xFFFFFFFF, 0, ($l8 + 76176) & 0xFFFFFFFF, (($l9 === 0)) ? 1298368 : $t171, $l9);
} while (false);
$t173 = (($l4 & 1) === 0);
if ($t173) { break 2; }
__storeI64($l8 + 24784, 0);
__storeI64($l8 + 24792, 0);
__storeI64($l8 + 24800, 0);
$t174 = __loadI64($l0 + 14048);
$l17 = $t174;
$t175 = __loadI64($l0 + 13960);
$l11 = $t175;
$t176 = __loadI64($l0 + 13968);
$l9 = $t176;
__storeI64($l8 + 82048, 0);
__storeI64($l8 + 82040, 0);
__storeI64($l8 + 82032, 0);
$l14 = (int)(($l9 < -6917529027641081856));
$l11 = ($l14) ? ((__shru64($l9, 56)) & 31) : $l11;
$l10 = ($l0 + 13952) & 0xFFFFFFFF;
$l26 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 1;
$l39 = 0;
$l24 = 0;
$l23 = 0;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t177 = !__ltu64($l17, $l11);
if ($t177) { break 1; }
$t178 = __loadI32($l10);
$l18 = ($l14) ? $l10 : $t178;
$l16 = ($l18 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t179 = __loadI328U($l16);
$l15 = $t179;
$t180 = ($l15 !== 60);
if ($t180) { break 4; }
do {
$l9 = __add64($l17, 3);
$t181 = !__ltu64($l9, $l11);
if ($t181) { break 1; }
$t182 = __loadI328U((($l16 + 1) & 0xFFFFFFFF));
$t183 = ($t182 !== 33);
if ($t183) { break 1; }
$t184 = __loadI328U((($l16 + 2) & 0xFFFFFFFF));
$t185 = ($t184 !== 45);
if ($t185) { break 1; }
$t186 = __loadI328U((($l18 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t187 = ($t186 !== 45);
if ($t187) { break 1; }
$l9 = __add64($l17, 6);
$l20 = __add64(((__ltu64($l9, $l11)) ? $l11 : $l9), -2);
$l9 = __add64($l17, 4);
$l16 = ($l16 + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t188 = !__ltu64((__add64($l9, 2)), $l11);
if ($t188) { break 1; }
$t189 = __loadI328U($l16);
$t190 = ($t189 !== 45);
if ($t190) { break 2; }
$t191 = __loadI328U((($l16 + 1) & 0xFFFFFFFF));
$t192 = ($t191 !== 45);
if ($t192) { break 2; }
$t193 = __loadI328U((($l16 + 2) & 0xFFFFFFFF));
$t194 = ($t193 !== 62);
if ($t194) { break 2; }
$l20 = $l9;
} while (false);
$l9 = __add64($l20, 3);
$l17 = (__ltu64($l9, $l11)) ? $l9 : $l11;
continue 8;
} while (false);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
$l3 = 1;
do {
$l19 = __add64($l17, 1);
$t195 = !__ltu64($l19, $l11);
if ($t195) { break 1; }
$t196 = __loadI328U((($l18 + (($l19 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l3 = (int)(($t196 !== 47));
$l19 = ($l3) ? $l19 : (__add64($l17, 2));
} while (false);
$l17 = __sub64(0, $l19);
$l20 = (__ltu64($l19, $l11)) ? $l11 : $l19;
$l40 = __sub64(0, $l20);
$l9 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t197 = ($l9 === $l20);
if ($t197) { break 1; }
$t198 = __loadI328U((($l18 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t199 = F2251::run($t198);
$t200 = $t199 & 1;
if ($t200) { break 2; }
$l40 = $l17;
$l20 = $l9;
} while (false);
$l17 = (__ltu64($l20, $l11)) ? $l11 : $l20;
$l13 = ($l20 & 0xFFFFFFFF);
$l16 = ($l18 + $l13) & 0xFFFFFFFF;
$l15 = 0;
$l9 = $l20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t201 = ($l17 === $l9);
if ($t201) { break 1; }
$t202 = __loadI328U($l16);
$l22 = $t202;
do {
$l12 = $l15 & 255;
$t203 = ($l12 === 0);
if ($t203) { break 1; }
$l15 = (($l22 === $l12)) ? 0 : $l15;
break 6;
} while (false);
$t204 = ($l22 === 34);
if ($t204) { break 4; }
$t205 = ($l22 === 39);
if ($t205) { break 4; }
$t206 = ($l22 !== 62);
if ($t206) { break 2; }
$l17 = __add64($l9, 1);
} while (false);
$t207 = ($l19 === $l11);
if ($t207) { break 2; }
$t208 = __loadI328S((($l18 + (($l19 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t209 = (__s32($t208) > __s32(4294967231));
if ($t209) { break 2; }
F52::run(1352471565, 234);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = 0;
break 3;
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
$l15 = (int)(($l20 === $l11));
$t210 = $l15;
if ($t210) { break 1; }
$t211 = __loadI328S((($l18 + $l13) & 0xFFFFFFFF));
$t212 = (__s32($t211) <= __s32(4294967231));
if ($t212) { break 2; }
} while (false);
__storeI64($l8 + 82024, -5764607523034234880);
__storeI32($l8 + 82012, 0);
$l9 = __sub64($l20, $l19);
__storeI64($l8 + 82016, $l9);
$l16 = ($l18 + (($l19 & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI32($l8 + 82008, $l16);
do {
$t213 = F302::run(($l8 + 82008) & 0xFFFFFFFF, 1247792);
$t214 = (($t213 & 1) === 0);
if ($t214) { break 1; }
do {
do {
$t215 = $l3;
if ($t215) { break 1; }
$t216 = $l2;
if ($t216) { break 2; }
$t217 = __loadI64($l8 + 82048);
$t218 = (((int)(($t217 === 0))) === 0);
if ($t218) { break 21; }
break 22;
} while (false);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t219 = $l2;
if ($t219) { continue 23; }
F45::run(1352471565, 260);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
continue 22;
} while (false);
$t220 = $l2;
if ($t220) { continue 21; }
__storeI64($l8 + 82000, -5764607523034234880);
__storeI64($l8 + 81992, $l9);
__storeI32($l8 + 81988, 0);
__storeI32($l8 + 81984, $l16);
do {
do {
$t221 = F302::run(($l8 + 81984) & 0xFFFFFFFF, 1247696);
$t222 = $t221 & 1;
if ($t222) { break 1; }
__storeI64($l8 + 81952, -5764607523034234880);
__storeI64($l8 + 81944, $l9);
__storeI32($l8 + 81940, 0);
__storeI32($l8 + 81936, $l16);
$t223 = F302::run(($l8 + 81936) & 0xFFFFFFFF, 1247600);
$t224 = $t223 & 1;
if ($t224) { break 1; }
__storeI64($l8 + 81928, -5764607523034234880);
__storeI64($l8 + 81920, $l9);
__storeI32($l8 + 81916, 0);
__storeI32($l8 + 81912, $l16);
$t225 = F302::run(($l8 + 81912) & 0xFFFFFFFF, 1247816);
$t226 = (($t225 & 1) === 0);
if ($t226) { break 2; }
} while (false);
$l16 = $l3 & $l23;
$l2 = 0;
$l23 = 1;
$t227 = $l16;
if ($t227) { continue 22; }
$t228 = __loadI64($l8 + 82048);
$t229 = (((int)(($t228 === 0))) === 0);
if ($t229) { break 19; }
break 20;
} while (false);
__storeI64($l8 + 81976, -5764607523034234880);
__storeI64($l8 + 81968, $l9);
$l12 = 0;
__storeI32($l8 + 81964, 0);
__storeI32($l8 + 81960, $l16);
do {
do {
do {
do {
do {
$t230 = F302::run(($l8 + 81960) & 0xFFFFFFFF, 1247960);
$t231 = (($t230 & 1) === 0);
if ($t231) { break 1; }
$l23 = $l3;
break 2;
} while (false);
__storeI64($l8 + 81904, -5764607523034234880);
__storeI64($l8 + 81896, $l9);
__storeI32($l8 + 81892, 0);
__storeI32($l8 + 81888, $l16);
do {
$t232 = F302::run(($l8 + 81888) & 0xFFFFFFFF, 1248200);
$t233 = $t232 & 1;
if ($t233) { break 1; }
__storeI64($l8 + 81880, -5764607523034234880);
__storeI64($l8 + 81872, $l9);
__storeI32($l8 + 81868, 0);
__storeI32($l8 + 81864, $l16);
$t234 = F302::run(($l8 + 81864) & 0xFFFFFFFF, 1247720);
$t235 = (($t234 & 1) === 0);
if ($t235) { break 4; }
} while (false);
do {
$t236 = $l3;
if ($t236) { break 1; }
$l12 = 0;
$l3 = 0;
break 2;
} while (false);
$t237 = __ltu64($l17, $l20);
if ($t237) { break 6; }
$t238 = __ltu64($l11, $l17);
if ($t238) { break 6; }
do {
$t239 = $l15;
if ($t239) { break 1; }
$t240 = __loadI328S((($l18 + $l13) & 0xFFFFFFFF));
$t241 = (__s32($t240) <= __s32(4294967231));
if ($t241) { break 8; }
} while (false);
do {
$t242 = ($l17 === $l11);
if ($t242) { break 1; }
$t243 = __loadI328S((($l18 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t244 = (__s32($t243) <= __s32(4294967231));
if ($t244) { break 9; }
} while (false);
__storeI64($l8 + 81856, -5764607523034234880);
$l3 = 0;
__storeI32($l8 + 81844, 0);
$l20 = __sub64($l17, $l20);
__storeI64($l8 + 81848, $l20);
__storeI32($l8 + 81840, ($l18 + $l13) & 0xFFFFFFFF);
F1027::run(($l8 + 192) & 0xFFFFFFFF, ($l8 + 81840) & 0xFFFFFFFF, 1232984);
$t245 = __loadI64($l8 + 200);
$t246 = __loadI64($l8 + 192);
$l19 = (($t246 === 0)) ? $t245 : $l20;
$t247 = __ltu64($l19, $l20);
if ($t247) { break 2; }
$l12 = 1;
$l23 = 1;
} while (false);
$t248 = (($l24 & 1) === 0);
if ($t248) { break 3; }
$l41 = 1;
break 9;
} while (false);
$l40 = __add64($l17, $l40);
$l9 = __add64($l19, 7);
$l41 = (__ltu64($l9, $l40)) ? $l40 : $l9;
$l16 = ((($l18 + (((($l19 & 0xFFFFFFFF)) + $l13) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t249 = __ltu64($l9, $l20);
if ($t249) { break 1; }
$l9 = $l41;
break 9;
} while (false);
do {
do {
$t250 = __loadI328U($l16);
$l15 = $t250;
$t251 = ($l15 + 4294967264) & 0xFFFFFFFF;
if ($t251 === 0) { break 2; } elseif ($t251 === 1) { break 10; } elseif ($t251 === 2) { break 2; } else { break 1; }
} while (false);
$t252 = ($l15 === 61);
if ($t252) { break 1; }
$t253 = ($l15 !== 39);
if ($t253) { break 9; }
} while (false);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
$l2 = 0;
$t254 = (($l24 & $l3) === 0);
if ($t254) { continue 22; }
__storeI64($l8 + 81832, -5764607523034234880);
__storeI64($l8 + 81824, $l9);
$l2 = 0;
__storeI32($l8 + 81820, 0);
__storeI32($l8 + 81816, $l16);
$l24 = 1;
$t255 = F302::run(($l8 + 81816) & 0xFFFFFFFF, 1217368);
$t256 = (($t255 & 1) === 0);
if ($t256) { continue 22; }
F99::run(($l8 + 82032) & 0xFFFFFFFF, 32);
continue 22;
} while (false);
$l41 = 1;
$t257 = ($l3 === 0);
if ($t257) { break 7; }
break 8;
} while (false);
F52::run(1352471565, 234);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1352471565, 371);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1352471565, 371);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1352471565, 371);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l20 = 0;
$l19 = __sub64($l40, $l9);
$l19 = (__ltu64($l40, $l19)) ? 0 : $l19;
$l16 = ($l18 + (($l13 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t258 = ($l19 === 0);
if ($t258) { break 2; }
$t259 = __loadI328U($l16);
$l15 = ($t259 + 4294967248) & 0xFFFFFFFF;
$t260 = (($l15 & 255) > 9);
if ($t260) { break 2; }
$l20 = (__ltu64($l20, 1001)) ? (__add64((__mul64($l20, 10)), ($l15 & 255))) : $l20;
$l19 = __add64($l19, -1);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l41 = (__ltu64((__add64($l20, -1)), 64)) ? $l20 : 1;
$l23 = 1;
$t261 = (($l24 & 1) === 0);
if ($t261) { break 5; }
$l3 = 0;
$l12 = 1;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t262 = ($l38 !== 1);
if ($t262) { break 1; }
$t263 = !__ltu64($l39, 64);
if ($t263) { break 2; }
$t264 = __loadI64($l8 + 82040);
$t265 = ($t264 === 0);
if ($t265) { break 3; }
F267::run(($l8 + 168) & 0xFFFFFFFF, ($l8 + 82032) & 0xFFFFFFFF);
__storeI32($l8 + 27588, 0);
$t266 = __loadI64($l8 + 184);
__storeI64($l8 + 27600, $t266);
$t267 = __loadI64($l8 + 176);
__storeI64($l8 + 27592, $t267);
$t268 = __loadI32($l8 + 168);
__storeI32($l8 + 27584, $t268);
F65::run(($l8 + 144) & 0xFFFFFFFF, ($l8 + 27584) & 0xFFFFFFFF);
$t269 = __loadI64($l8 + 160);
$l9 = $t269;
$t270 = __loadI64($l8 + 152);
$l20 = $t270;
$t271 = __loadI32($l8 + 148);
$l16 = $t271;
$t272 = __loadI32($l8 + 144);
$l15 = $t272;
do {
$t273 = __loadI64($l8 + 27600);
$t274 = ($t273 < 1);
if ($t274) { break 1; }
F64::run(($l8 + 27584) & 0xFFFFFFFF);
} while (false);
__storeI32($l8 + 23868, $l16);
__storeI32($l8 + 23864, $l15);
__storeI64($l8 + 23880, $l9);
__storeI64($l8 + 23872, $l20);
$l19 = (__shru64($l9, 56)) & 31;
$t275 = (((($l9 < -6917529027641081856)) ? $l19 : $l20) === 0);
if ($t275) { break 4; }
$t276 = __ltu64($l39, $l37);
if ($t276) { break 6; }
do {
$t277 = __loadI64($l8 + 24800);
$l9 = $t277;
$t278 = __ltu64($l39, $l9);
if ($t278) { break 1; }
$l20 = __add64($l39, 1);
$l19 = $l9 << (1 & 63);
F78::run(($l8 + 120) & 0xFFFFFFFF, $l26, $l37, $l9, 48, (__ltu64($l19, $l20)) ? $l20 : $l19, 0, 1164100693);
__storeI32($l8 + 24788, 0);
$t279 = __loadI64($l8 + 136);
__storeI64($l8 + 24800, $t279);
$t280 = __loadI64($l8 + 120);
__storeI6432($l8 + 24784, $t280);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t281 = __ltu64($l39, $l36);
if ($t281) { break 6; }
$t282 = F74::run(($l8 + 24784) & 0xFFFFFFFF, 48, 2704943131);
$l16 = $t282;
__storeI64($l16 + 4, 0);
__storeI32($l16, 1097374);
__storeI64($l16 + 12, 0);
__storeI32($l16 + 20, 0);
__storeI64($l16 + 28, 0);
__storeI32($l16 + 24, 1097374);
__storeI64($l16 + 36, 0);
__storeI32($l16 + 44, 0);
$t283 = __loadI64($l8 + 24792);
$l36 = $t283;
continue 1;
}
} while (false);
$t284 = __loadI64($l8 + 82048);
$t285 = ($t284 === 0);
if ($t285) { break 6; }
$t286 = __loadI6432U($l8 + 82032);
F85::run($t286);
break 6;
} while (false);
$t287 = __loadI64($l8 + 82048);
$t288 = ($t287 === 0);
if ($t288) { break 5; }
$t289 = __loadI6432U($l8 + 82032);
F85::run($t289);
break 5;
} while (false);
$t290 = __loadI64($l8 + 82048);
$t291 = ($t290 === 0);
if ($t291) { break 4; }
$t292 = __loadI6432U($l8 + 82032);
F85::run($t292);
break 4;
} while (false);
$t293 = ($l9 < 1);
if ($t293) { break 3; }
F64::run(($l8 + 23864) & 0xFFFFFFFF);
break 3;
} while (false);
$t294 = __loadI64($l8 + 23880);
$l9 = $t294;
$l19 = (__shru64($l9, 56)) & 31;
$t295 = __loadI64($l8 + 23872);
$l20 = $t295;
$t296 = __loadI32($l8 + 24784);
$l26 = $t296;
$l37 = $l36;
} while (false);
do {
$l16 = __mul32((($l39 & 0xFFFFFFFF)), 48);
$l15 = ($l26 + $l16) & 0xFFFFFFFF;
$l22 = ($l15 + 40) & 0xFFFFFFFF;
$t297 = __loadI64($l22);
$l40 = $t297;
$t298 = __loadI64((($l15 + 32) & 0xFFFFFFFF));
$t299 = !__ltu64(((($l40 < -6917529027641081856)) ? ((__shru64($l40, 56)) & 31) : $t298), ((($l9 < -6917529027641081856)) ? $l19 : $l20));
if ($t299) { break 1; }
$t300 = __loadI64($l8 + 23880);
$l9 = $t300;
__storeI64($l8 + 27848, $l9);
$t301 = __loadI64($l8 + 23872);
__storeI64($l8 + 27840, $t301);
$t302 = __loadI64($l8 + 23864);
__storeI64($l8 + 27832, $t302);
do {
do {
$t303 = ($l9 > 0);
if ($t303) { break 1; }
$t304 = ($l9 !== -5764607523034234880);
if ($t304) { break 2; }
} while (false);
F73::run(($l8 + 27832) & 0xFFFFFFFF);
$t305 = __loadI64($l22);
$l40 = $t305;
} while (false);
$l15 = ($l15 + 24) & 0xFFFFFFFF;
do {
$t306 = ($l40 < 1);
if ($t306) { break 1; }
F64::run($l15);
} while (false);
$t307 = __loadI64($l8 + 27848);
__storeI64($l15 + 16, $t307);
$t308 = __loadI64($l8 + 27840);
__storeI64($l15 + 8, $t308);
$t309 = __loadI64($l8 + 27832);
__storeI64($l15, $t309);
$t310 = __loadI64($l8 + 23880);
$l9 = $t310;
$l19 = (__shru64($l9, 56)) & 31;
$t311 = __loadI32($l8 + 24784);
$l26 = $t311;
$t312 = __loadI64($l8 + 23872);
$l20 = $t312;
} while (false);
$l20 = (($l9 < -6917529027641081856)) ? $l19 : $l20;
$l18 = ($l26 + $l16) & 0xFFFFFFFF;
$l2 = ($l26 + $l16) & 0xFFFFFFFF;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t313 = !__ltu64($l19, $l20);
if ($t313) { break 1; }
$t314 = __loadI32($l8 + 23864);
$t315 = __loadI64($l8 + 23880);
$l22 = (($t315 < -6917529027641081856)) ? (($l8 + 23864) & 0xFFFFFFFF) : $t314;
$l16 = ($l22 + (($l19 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t316 = ($l20 !== $l9);
if ($t316) { break 1; }
$l9 = $l20;
break 4;
} while (false);
$t317 = __loadI328U($l16);
$l15 = ($t317 + 4294967287) & 0xFFFFFFFF;
$t318 = ($l15 > 23);
if ($t318) { break 3; }
$t319 = ((((1 << ($l15 & 31)) & 0xFFFFFFFF) & 8388627) === 0);
if ($t319) { break 3; }
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
$t320 = __loadI64($l8 + 23880);
$t321 = ($t320 < 1);
if ($t321) { break 3; }
F64::run(($l8 + 23864) & 0xFFFFFFFF);
break 3;
} while (false);
$l40 = (__ltu64($l9, $l20)) ? $l20 : $l9;
$l16 = ($l22 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l19 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t322 = ($l40 !== $l19);
if ($t322) { break 1; }
$l19 = $l40;
break 3;
} while (false);
do {
$t323 = __loadI328U($l16);
$l15 = ($t323 + 4294967287) & 0xFFFFFFFF;
$t324 = ($l15 > 23);
if ($t324) { break 1; }
$t325 = ((1 << ($l15 & 31)) & 0xFFFFFFFF) & 8388627;
if ($t325) { break 3; }
} while (false);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l19 = __add64($l19, 1);
continue 1;
}
} while (false);
$t326 = !__ltu64($l9, $l19);
if ($t326) { continue 1; }
$t327 = __loadI64($l2 + 16);
$l40 = $t327;
$t328 = __loadI64($l2 + 8);
$t329 = !__ltu64(((($l40 < -6917529027641081856)) ? ((__shru64($l40, 56)) & 31) : $t328), (__sub64($l19, $l9)));
if ($t329) { continue 1; }
F531::run(($l8 + 96) & 0xFFFFFFFF, ($l8 + 23864) & 0xFFFFFFFF, $l9, $l19, 0, 2704943131);
$t330 = __loadI64($l8 + 96);
$l40 = $t330;
__storeI64($l8 + 28008, $l40);
$t331 = __loadI64($l8 + 112);
$l9 = $t331;
__storeI64($l8 + 28024, $l9);
$t332 = __loadI64($l8 + 104);
$l42 = $t332;
__storeI64($l8 + 28016, $l42);
__storeI64($l8 + 28336, $l9);
__storeI64($l8 + 28320, $l40);
__storeI64($l8 + 28328, $l42);
do {
do {
$t333 = ($l9 > 0);
if ($t333) { break 1; }
$t334 = ($l9 !== -5764607523034234880);
if ($t334) { break 2; }
} while (false);
F73::run(($l8 + 28320) & 0xFFFFFFFF);
} while (false);
do {
$t335 = ($l9 < 1);
if ($t335) { break 1; }
F64::run(($l8 + 28008) & 0xFFFFFFFF);
} while (false);
do {
$t336 = __loadI64($l18 + 16);
$t337 = ($t336 < 1);
if ($t337) { break 1; }
F64::run($l18);
} while (false);
$t338 = __loadI64($l8 + 28336);
__storeI64($l18 + 16, $t338);
$t339 = __loadI64($l8 + 28328);
__storeI64($l18 + 8, $t339);
$t340 = __loadI64($l8 + 28320);
__storeI64($l18, $t340);
continue 1;
}
} while (false);
__storeI64($l8 + 82048, 0);
__storeI64($l8 + 82040, 0);
__storeI64($l8 + 82032, 0);
$l9 = __add64($l39, $l38);
$t341 = __ltu64($l9, $l39);
if ($t341) { break 5; }
$l38 = 1;
$l39 = $l9;
$t342 = $l3;
if ($t342) { break 2; }
} while (false);
$l24 = 0;
break 2;
} while (false);
$l24 = 0;
$l39 = 0;
} while (false);
$l2 = 0;
$t343 = ($l12 === 0);
if ($t343) { continue 12; }
} while (false);
$l2 = 0;
$l24 = 1;
$l38 = $l41;
continue 11;
} while (false);
F45::run(1352471565, 704);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = $l22;
} while (false);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
$l17 = __add64($l17, -1);
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
$t344 = __loadI64($l8 + 82048);
$t345 = ($t344 === 0);
if ($t345) { break 2; }
} while (false);
$t346 = __loadI6432U($l8 + 82032);
F85::run($t346);
} while (false);
$t347 = __loadI64($l8 + 24800);
__storeI64($l8 + 76168, $t347);
$t348 = __loadI64($l8 + 24792);
__storeI64($l8 + 76160, $t348);
$t349 = __loadI64($l8 + 24784);
__storeI64($l8 + 76152, $t349);
__copy($__bloodpdfEngineM, ($l8 + 24784) & 0xFFFFFFFF, ($l8 + 80488) & 0xFFFFFFFF, 280);
__fill($__bloodpdfEngineM, ($l8 + 23864) & 0xFFFFFFFF, 0, 128);
F396::run(($l8 + 28008) & 0xFFFFFFFF, ($l8 + 80768) & 0xFFFFFFFF, $l28);
$t350 = F250::run(($l8 + 80768) & 0xFFFFFFFF, $l28);
$l43 = $t350;
F251::run(($l8 + 80) & 0xFFFFFFFF, ($l8 + 80768) & 0xFFFFFFFF, $l28, 0, 1244696);
__storeI328($l8 + 27584, 1);
$t351 = __loadF64($l8 + 88);
__storeF64($l8 + 27600, $t351);
$t352 = __loadF64($l8 + 80);
__storeF64($l8 + 27592, $t352);
$t353 = __loadF64($l0 + 15344);
F397::run(($l8 + 31776) & 0xFFFFFFFF, ($l8 + 24784) & 0xFFFFFFFF, ($l8 + 76176) & 0xFFFFFFFF, $l6, $l7, $l31, $l32, $l30, $l29, ($l8 + 27584) & 0xFFFFFFFF, ($l8 + 28008) & 0xFFFFFFFF, 1, $t353, 0, $l43, ($l8 + 23864) & 0xFFFFFFFF, 0, $l25, ($l8 + 76152) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$t354 = (($l24 & ((int)(($l2 === 0)))) !== 1);
if ($t354) { break 1; }
$t355 = __loadI64($l8 + 82040);
$t356 = !__ltu64($t355, 512);
if ($t356) { break 1; }
do {
$t357 = ($l15 > 13);
if ($t357) { break 1; }
$t358 = ((((1 << ($l15 & 31)) & 0xFFFFFFFF) & 9728) === 0);
if ($t358) { break 1; }
$l15 = 32;
} while (false);
F99::run(($l8 + 82032) & 0xFFFFFFFF, $l15);
} while (false);
$l17 = __add64($l17, 1);
continue 1;
}
} while (false);
F2209::run(($l8 + 49808) & 0xFFFFFFFF, $l21);
$t359 = __loadI328U($l0 + 8392);
$l16 = $t359;
__storeI328($l0 + 8392, 0);
do {
$t360 = ($l16 === 0);
if ($t360) { break 1; }
__copy($__bloodpdfEngineM, ($l8 + 46968) & 0xFFFFFFFF, ($l0 + 8400) & 0xFFFFFFFF, 2840);
$t361 = __loadI328U($l0);
$l16 = $t361;
__storeI328($l0, 0);
$t362 = __loadF64($l8 + 49768);
__storeF64($l8 + 50072, __fdiv($t362, (0.75)));
do {
do {
do {
do {
$t363 = ($l16 === 0);
if ($t363) { break 1; }
__copy($__bloodpdfEngineM, ($l8 + 38584) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF, 8384);
__storeI32($l8 + 49804, $l14);
__storeI32($l8 + 49800, $l22);
$t364 = __loadI64($l8 + 49960);
$l9 = $t364;
F1598::run(($l8 + 24784) & 0xFFFFFFFF, ($l8 + 46968) & 0xFFFFFFFF, ($l8 + 49808) & 0xFFFFFFFF, $l1, $l3);
$t365 = F1599::run(($l8 + 46968) & 0xFFFFFFFF, ($l8 + 49808) & 0xFFFFFFFF, $l1);
$l12 = $t365;
__storeI64($l8 + 23880, 0);
__storeI64($l8 + 23872, 0);
__storeI64($l8 + 23864, 0);
do {
$t366 = !__ltu64($l1, $l9);
if ($t366) { break 1; }
do {
$t367 = __loadI64($l8 + 49752);
$t368 = ($t367 === 0);
if ($t368) { break 1; }
__storeI64($l8 + 49752, 0);
} while (false);
$l18 = ($l8 + 49744) & 0xFFFFFFFF;
$l15 = 4;
$t369 = __loadI32($l8 + 49952);
$l22 = $t369;
$l16 = $l1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t370 = __loadI32((((($l22 + (__mul32($l16, 28))) & 0xFFFFFFFF) + $l15) & 0xFFFFFFFF));
$l16 = $t370;
$t371 = ($l16 === 4294967295);
if ($t371) { break 2; }
$t372 = F74::run($l18, 4, 935690579);
__storeI32($t372, $l16);
$l15 = 8;
$t373 = __ltu64($l16, $l9);
if ($t373) { continue 1; }
break;
}
F48::run(467845289, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t374 = __loadI64($l8 + 49752);
$l9 = $t374;
$t375 = __loadI32($l8 + 49744);
$l15 = ((((((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $t375) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t376 = ($l9 === 0);
if ($t376) { break 2; }
$t377 = __loadI32($l15);
$l22 = $t377;
$t378 = F74::run(($l8 + 23864) & 0xFFFFFFFF, 16, 935690579);
$l16 = $t378;
__storeI32($l16 + 12, $l12);
__storeI32($l16 + 8, 4);
__storeI32($l16 + 4, $l1);
__storeI32($l16, $l22);
$l15 = ($l15 + 4294967292) & 0xFFFFFFFF;
$l9 = __add64($l9, -1);
continue 1;
}
} while (false);
F1600::run(($l8 + 46968) & 0xFFFFFFFF, ($l8 + 49808) & 0xFFFFFFFF, ($l8 + 24784) & 0xFFFFFFFF, ($l8 + 43576) & 0xFFFFFFFF, ($l8 + 23864) & 0xFFFFFFFF);
do {
$t379 = __loadI64($l8 + 23880);
$t380 = ($t379 === 0);
if ($t380) { break 1; }
$t381 = __loadI6432U($l8 + 23864);
F85::run($t381);
} while (false);
F1601::run(($l8 + 24784) & 0xFFFFFFFF);
__storeI32($l8 + 49800, 4294967295);
$t382 = __loadI32($l8 + 49264);
$t383 = __loadI64($l8 + 49272);
F2239::run(($l8 + 38584) & 0xFFFFFFFF, ($l0 + 15840) & 0xFFFFFFFF, ($l8 + 49808) & 0xFFFFFFFF, $l2, $t382, $t383);
F2240::run(($l8 + 38584) & 0xFFFFFFFF, ($l8 + 46968) & 0xFFFFFFFF);
$t384 = __loadI64($l8 + 49280);
__storeI64($l8 + 38576, $t384);
$t385 = __loadI64($l8 + 49272);
__storeI64($l8 + 38568, $t385);
$t386 = __loadI64($l8 + 49264);
__storeI64($l8 + 38560, $t386);
__storeI64($l8 + 49264, 0);
__storeI64($l8 + 49272, 0);
__storeI64($l8 + 49280, 0);
$l16 = ($l8 + 48184) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 38432) & 0xFFFFFFFF, $l16, 128);
__fill($__bloodpdfEngineM, $l16, 0, 128);
$l15 = ($l8 + 48312) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 38304) & 0xFFFFFFFF, $l15, 128);
__fill($__bloodpdfEngineM, $l15, 0, 128);
$t387 = __loadI328U($l0 + 16042);
$t388 = ($t387 === 0);
if ($t388) { break 2; }
__copy($__bloodpdfEngineM, ($l8 + 24784) & 0xFFFFFFFF, ($l8 + 49808) & 0xFFFFFFFF, 280);
F2242::run(($l8 + 38584) & 0xFFFFFFFF, ($l8 + 24784) & 0xFFFFFFFF, ($l8 + 38560) & 0xFFFFFFFF, ($l8 + 38432) & 0xFFFFFFFF, ($l8 + 38304) & 0xFFFFFFFF);
F2243::run(($l8 + 38584) & 0xFFFFFFFF, $l2);
F635::run(($l8 + 38584) & 0xFFFFFFFF, $l7);
$t389 = __loadF64($l0 + 16016);
$t390 = __loadF64($l0 + 16024);
F1606::run(($l8 + 38584) & 0xFFFFFFFF, $l1, $l2, $t389, $t390, $l6, ($l0 + 15920) & 0xFFFFFFFF);
break 3;
} while (false);
F340::run(($l8 + 49808) & 0xFFFFFFFF);
break 3;
} while (false);
$t391 = __loadI64($l0 + 15968);
$l9 = $t391;
__storeI64($l0 + 15968, 0);
$t392 = __loadI64($l0 + 15976);
$l11 = $t392;
__storeI64($l0 + 15976, 0);
$t393 = __loadI64($l0 + 15984);
$l17 = $t393;
__storeI64($l0 + 15984, 0);
__storeI64($l8 + 38256, 0);
__storeI64($l8 + 38264, 0);
__storeI64($l8 + 38272, 0);
__storeI64($l8 + 38296, $l17);
__storeI64($l8 + 38288, $l11);
__storeI64($l8 + 38280, $l9);
__copy($__bloodpdfEngineM, ($l8 + 24784) & 0xFFFFFFFF, ($l8 + 49808) & 0xFFFFFFFF, 280);
F2246::run(($l8 + 23864) & 0xFFFFFFFF, ($l8 + 38584) & 0xFFFFFFFF, ($l8 + 24784) & 0xFFFFFFFF, ($l8 + 38560) & 0xFFFFFFFF, ($l8 + 38432) & 0xFFFFFFFF, ($l8 + 38304) & 0xFFFFFFFF, $l1, ($l8 + 38280) & 0xFFFFFFFF, ($l8 + 38256) & 0xFFFFFFFF, 0);
$l22 = ($l0 + 15968) & 0xFFFFFFFF;
do {
$t394 = __loadI64($l0 + 15984);
$t395 = ($t394 === 0);
if ($t395) { break 1; }
$t396 = __loadI6432U($l22);
F85::run($t396);
} while (false);
$t397 = __loadI64($l8 + 23880);
__storeI64($l22 + 16, $t397);
$t398 = __loadI64($l8 + 23872);
__storeI64($l22 + 8, $t398);
$t399 = __loadI64($l8 + 23864);
__storeI64($l22, $t399);
F2243::run(($l8 + 38584) & 0xFFFFFFFF, $l2);
F635::run(($l8 + 38584) & 0xFFFFFFFF, $l7);
F2247::run(($l8 + 38584) & 0xFFFFFFFF, $l6, ($l0 + 15920) & 0xFFFFFFFF);
} while (false);
F635::run(($l8 + 38584) & 0xFFFFFFFF, $l7);
F2245::run(($l8 + 38584) & 0xFFFFFFFF, ($l0 + 15944) & 0xFFFFFFFF);
F2256::run(($l8 + 37128) & 0xFFFFFFFF, ($l8 + 38584) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l8 + 11488) & 0xFFFFFFFF, ($l8 + 37128) & 0xFFFFFFFF, 568);
F2257::run(($l8 + 11488) & 0xFFFFFFFF, ($l8 + 37128) & 0xFFFFFFFF);
do {
$t400 = __loadI328U($l8 + 11488);
$t401 = ($t400 === 0);
if ($t401) { break 1; }
$l22 = ($l8 + 49264) & 0xFFFFFFFF;
$l12 = ($l8 + 37136) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 37976) & 0xFFFFFFFF, $l12, 280);
__fill($__bloodpdfEngineM, $l12, 0, 280);
$t402 = __loadI64($l8 + 37432);
__storeI64($l8 + 37968, $t402);
$t403 = __loadI64($l8 + 37424);
__storeI64($l8 + 37960, $t403);
$t404 = __loadI64($l8 + 37416);
__storeI64($l8 + 37952, $t404);
__storeI64($l8 + 37416, 0);
__storeI64($l8 + 37424, 0);
__storeI64($l8 + 37432, 0);
$l12 = ($l8 + 37440) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 37824) & 0xFFFFFFFF, $l12, 128);
__fill($__bloodpdfEngineM, $l12, 0, 128);
$l12 = ($l8 + 37568) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 37696) & 0xFFFFFFFF, $l12, 128);
__fill($__bloodpdfEngineM, $l12, 0, 128);
F2258::run($l21, ($l8 + 37976) & 0xFFFFFFFF, $l5);
do {
$t405 = __loadI64($l8 + 49280);
$t406 = ($t405 === 0);
if ($t406) { break 1; }
$t407 = __loadI6432U($l8 + 49264);
F85::run($t407);
} while (false);
$t408 = __loadI64($l8 + 37968);
__storeI64($l22 + 16, $t408);
$t409 = __loadI64($l8 + 37960);
__storeI64($l22 + 8, $t409);
$t410 = __loadI64($l8 + 37952);
__storeI64($l22, $t410);
F624::run($l16);
__copy($__bloodpdfEngineM, $l16, ($l8 + 37824) & 0xFFFFFFFF, 128);
F624::run($l15);
__copy($__bloodpdfEngineM, $l15, ($l8 + 37696) & 0xFFFFFFFF, 128);
$t411 = __loadI64($l5);
$l9 = $t411;
F2259::run(($l8 + 46968) & 0xFFFFFFFF, $l9);
F2260::run(($l8 + 38584) & 0xFFFFFFFF, $l9);
} while (false);
$l16 = ($l0 + 1) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 3104) & 0xFFFFFFFF, ($l8 + 38584) & 0xFFFFFFFF, 8384);
do {
$t412 = __loadI328U($l0);
$t413 = ($t412 !== 1);
if ($t413) { break 1; }
F2237::run($l0);
} while (false);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l16, ($l8 + 3097) & 0xFFFFFFFF, 8391);
} while (false);
$l16 = ($l0 + 8393) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 257) & 0xFFFFFFFF, ($l8 + 46968) & 0xFFFFFFFF, 2840);
do {
$l15 = ($l0 + 8392) & 0xFFFFFFFF;
$t414 = __loadI328U($l15);
$t415 = ($t414 !== 1);
if ($t415) { break 1; }
F2261::run($l15);
} while (false);
__storeI328($l0 + 8392, 1);
__copy($__bloodpdfEngineM, $l16, ($l8 + 250) & 0xFFFFFFFF, 2847);
$t416 = __loadI64($l5);
__storeI64($l0 + 15888, $t416);
$t417 = __loadI64($l5 + 8);
__storeI64($l0 + 15896, $t417);
$t418 = __loadI64($l5 + 16);
__storeI64($l0 + 15904, $t418);
$t419 = __loadI64($l5 + 24);
__storeI64($l0 + 15912, $t419);
$t420 = __loadI328U($l8 + 37128);
$t421 = ($t420 !== 1);
if ($t421) { break 4; }
F2262::run(($l8 + 37128) & 0xFFFFFFFF);
break 4;
} while (false);
F340::run(($l8 + 49808) & 0xFFFFFFFF);
$t422 = __loadI64($l5 + 24);
__storeI64($l0 + 15912, $t422);
$t423 = __loadI64($l5 + 16);
__storeI64($l0 + 15904, $t423);
$t424 = __loadI64($l5 + 8);
__storeI64($l0 + 15896, $t424);
$t425 = __loadI64($l5);
__storeI64($l0 + 15888, $t425);
break 3;
} while (false);
__storeI64($l8 + 76168, 0);
__storeI64($l8 + 76160, 0);
__storeI64($l8 + 76152, 0);
F326::run(0, 0, 0);
__copy($__bloodpdfEngineM, ($l8 + 24784) & 0xFFFFFFFF, ($l8 + 80488) & 0xFFFFFFFF, 280);
__fill($__bloodpdfEngineM, ($l8 + 23864) & 0xFFFFFFFF, 0, 128);
F396::run(($l8 + 28008) & 0xFFFFFFFF, ($l8 + 80768) & 0xFFFFFFFF, $l28);
$t426 = F250::run(($l8 + 80768) & 0xFFFFFFFF, $l28);
$l43 = $t426;
F251::run(($l8 + 208) & 0xFFFFFFFF, ($l8 + 80768) & 0xFFFFFFFF, $l28, 0, 1244696);
__storeI328($l8 + 27584, 1);
__storeI64($l8 + 27832, 0);
__storeI64($l8 + 27840, 0);
__storeI64($l8 + 27848, 0);
$t427 = __loadF64($l8 + 216);
__storeF64($l8 + 27600, $t427);
$t428 = __loadF64($l8 + 208);
__storeF64($l8 + 27592, $t428);
$t429 = __loadF64($l0 + 15344);
F397::run(($l8 + 31776) & 0xFFFFFFFF, ($l8 + 24784) & 0xFFFFFFFF, ($l8 + 76176) & 0xFFFFFFFF, $l6, $l7, $l31, $l32, $l30, $l29, ($l8 + 27584) & 0xFFFFFFFF, ($l8 + 28008) & 0xFFFFFFFF, 0, $t429, 0, $l43, ($l8 + 23864) & 0xFFFFFFFF, 1, $l25, ($l8 + 27832) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 70800) & 0xFFFFFFFF, ($l8 + 31776) & 0xFFFFFFFF, 5352);
$l16 = ($l8 + 74528) & 0xFFFFFFFF;
do {
$t430 = __loadI328U($l8 + 74528);
$t431 = ($t430 !== 1);
if ($t431) { break 1; }
F402::run($l16);
} while (false);
__fill($__bloodpdfEngineM, $l16, 0, 640);
$t432 = __loadI64($l8 + 76080);
$l9 = $t432;
__storeI64($l8 + 76080, 0);
$t433 = __loadI64($l8 + 76088);
$l11 = $t433;
__storeI64($l8 + 76088, 0);
$t434 = __loadI64($l8 + 76096);
$l17 = $t434;
__storeI64($l8 + 76096, 0);
__storeI64($l8 + 24800, $l17);
__storeI64($l8 + 24792, $l11);
__storeI64($l8 + 24784, $l9);
F338::run($l33, ($l8 + 24784) & 0xFFFFFFFF);
do {
$t435 = __loadI64($l8 + 76040);
$t436 = __loadI32($l8 + 75996);
$l16 = $t436;
$t437 = !__ltu64($l16, $t435);
if ($t437) { break 1; }
$t438 = __loadI32($l8 + 76032);
$t439 = __loadF64((((($t438 + (__mul32($l16, 696))) & 0xFFFFFFFF) + 552) & 0xFFFFFFFF));
$l29 = $t439;
$t440 = __loadF64($l0 + 15344);
$t441 = F359::run($t440);
$t442 = ($l29 == $t441);
if ($t442) { break 1; }
F251::run(($l8 + 64) & 0xFFFFFFFF, ($l8 + 80768) & 0xFFFFFFFF, $l28, 0, 1244696);
$t443 = __loadF64($l8 + 64);
$l30 = $t443;
$t444 = __loadF64($l8 + 72);
__storeF64($l0 + 16024, (\ceil((((__fdiv($t444, $l29)) * (1.3333333333333333)) + (-1.0E-6)))) * (0.75));
__storeF64($l0 + 16016, (\ceil((((__fdiv($l30, $l29)) * (1.3333333333333333)) + (-1.0E-6)))) * (0.75));
} while (false);
$l2 = ($l8 + 76032) & 0xFFFFFFFF;
$l3 = ($l8 + 76056) & 0xFFFFFFFF;
F377::run(($l8 + 80768) & 0xFFFFFFFF, $l3, $l7, $l33);
F360::run(($l8 + 31208) & 0xFFFFFFFF, ($l8 + 80768) & 0xFFFFFFFF, $l28);
F348::run(($l8 + 24784) & 0xFFFFFFFF, $l28, $l34, ($l8 + 31208) & 0xFFFFFFFF, $l6, $l7, $l33);
F361::run(($l8 + 31208) & 0xFFFFFFFF);
$l16 = ($l0 + 11240) & 0xFFFFFFFF;
F2217::run($l16);
__copy($__bloodpdfEngineM, $l16, ($l8 + 24784) & 0xFFFFFFFF, 2056);
$t445 = __loadI328U($l8 + 70800);
$l16 = $t445;
__copy($__bloodpdfEngineM, ($l8 + 28649) & 0xFFFFFFFF, (($l8 + 70800) & 0xFFFFFFFF) | 1, 2535);
$t446 = __loadI64($l8 + 73376);
$l42 = $t446;
$t447 = __loadI64($l8 + 73368);
$l37 = $t447;
$t448 = __loadI32($l8 + 73364);
$l15 = $t448;
$t449 = __loadI32($l8 + 73360);
$l24 = $t449;
$t450 = __loadI64($l8 + 73352);
$l44 = $t450;
$t451 = __loadI64($l8 + 73344);
$l45 = $t451;
$t452 = __loadI32($l8 + 73340);
$l26 = $t452;
$t453 = __loadI32($l8 + 73336);
$l25 = $t453;
__copy($__bloodpdfEngineM, ($l8 + 28425) & 0xFFFFFFFF, ($l8 + 73384) & 0xFFFFFFFF, 224);
__fill($__bloodpdfEngineM, ($l8 + 70800) & 0xFFFFFFFF, 0, 2808);
do {
do {
do {
do {
$t454 = ($l16 === 0);
if ($t454) { break 1; }
$l34 = ($l8 + 75904) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 68272) & 0xFFFFFFFF, ($l8 + 28656) & 0xFFFFFFFF, 2528);
__copy($__bloodpdfEngineM, ($l8 + 68048) & 0xFFFFFFFF, ($l8 + 28425) & 0xFFFFFFFF, 224);
__fill($__bloodpdfEngineM, ($l8 + 28649) & 0xFFFFFFFF, 0, 2535);
__fill($__bloodpdfEngineM, ($l8 + 28425) & 0xFFFFFFFF, 0, 224);
$t455 = $l4 & 1;
if ($t455) { break 2; }
$t456 = __loadI64($l3);
$l9 = $t456;
__storeI64($l3, 0);
$t457 = __loadI64($l3 + 8);
$l11 = $t457;
__storeI64($l3 + 8, 0);
$t458 = __loadI64($l3 + 16);
$l17 = $t458;
__storeI64($l3 + 16, 0);
__storeI64($l8 + 68040, $l17);
__storeI64($l8 + 68032, $l11);
__storeI64($l8 + 68024, $l9);
__copy($__bloodpdfEngineM, ($l8 + 28320) & 0xFFFFFFFF, $l34, 104);
__fill($__bloodpdfEngineM, $l34, 0, 104);
$t459 = __loadI64($l8 + 76008);
$l9 = $t459;
__storeI64($l8 + 76008, 0);
$t460 = __loadI64($l8 + 76016);
$l11 = $t460;
__storeI64($l8 + 76016, 0);
$t461 = __loadI64($l8 + 76024);
$l17 = $t461;
__storeI64($l8 + 76024, 0);
__storeI64($l8 + 82024, $l17);
__storeI64($l8 + 82016, $l11);
__storeI64($l8 + 82008, $l9);
$l16 = ($l8 + 75168) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 28008) & 0xFFFFFFFF, $l16, 312);
__fill($__bloodpdfEngineM, $l16, 0, 312);
$l16 = ($l8 + 75728) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 27832) & 0xFFFFFFFF, $l16, 176);
__fill($__bloodpdfEngineM, $l16, 0, 176);
$l16 = ($l8 + 75480) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 27584) & 0xFFFFFFFF, $l16, 248);
__fill($__bloodpdfEngineM, $l16, 0, 248);
$t462 = __loadI64($l2);
$l9 = $t462;
__storeI64($l2, 0);
$t463 = __loadI64($l2 + 8);
$l11 = $t463;
__storeI64($l2 + 8, 0);
$t464 = __loadI64($l2 + 16);
$l17 = $t464;
__storeI64($l2 + 16, 0);
__storeI64($l8 + 82000, $l17);
__storeI64($l8 + 81992, $l11);
__storeI64($l8 + 81984, $l9);
__copy($__bloodpdfEngineM, ($l8 + 24784) & 0xFFFFFFFF, ($l8 + 68272) & 0xFFFFFFFF, 2528);
__storeI64($l8 + 27352, $l42);
__storeI64($l8 + 27344, $l37);
__storeI32($l8 + 27340, $l15);
__storeI32($l8 + 27336, $l24);
__storeI64($l8 + 27328, $l44);
__storeI64($l8 + 27320, $l45);
__storeI32($l8 + 27316, $l26);
__storeI32($l8 + 27312, $l25);
__copy($__bloodpdfEngineM, ($l8 + 27360) & 0xFFFFFFFF, ($l8 + 68048) & 0xFFFFFFFF, 224);
$t465 = __loadI64($l8 + 76104);
$l9 = $t465;
__storeI64($l8 + 76104, 0);
$t466 = __loadI64($l8 + 76112);
$l11 = $t466;
__storeI64($l8 + 76112, 0);
$t467 = __loadI64($l8 + 76120);
$l17 = $t467;
__storeI64($l8 + 76120, 0);
__storeI64($l8 + 81976, $l17);
__storeI64($l8 + 81968, $l11);
__storeI64($l8 + 81960, $l9);
$t468 = __loadI64($l8 + 76128);
$l9 = $t468;
__storeI64($l8 + 76128, 0);
$t469 = __loadI64($l8 + 76136);
$l11 = $t469;
__storeI64($l8 + 76136, 0);
$t470 = __loadI64($l8 + 76144);
$l17 = $t470;
__storeI64($l8 + 76144, 0);
__storeI64($l8 + 81952, $l17);
__storeI64($l8 + 81944, $l11);
__storeI64($l8 + 81936, $l9);
$l16 = ($l8 + 73608) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 23864) & 0xFFFFFFFF, $l16, 920);
__fill($__bloodpdfEngineM, $l16, 0, 920);
$t471 = __loadI32($l8 + 68024);
$t472 = __loadI64($l8 + 68032);
F630::run(($l8 + 51248) & 0xFFFFFFFF, ($l8 + 28320) & 0xFFFFFFFF, ($l8 + 82008) & 0xFFFFFFFF, ($l8 + 28008) & 0xFFFFFFFF, ($l8 + 27832) & 0xFFFFFFFF, ($l8 + 27584) & 0xFFFFFFFF, ($l8 + 81984) & 0xFFFFFFFF, ($l8 + 24784) & 0xFFFFFFFF, ($l8 + 80768) & 0xFFFFFFFF, $l28, $l6, $t471, $t472, $l7, ($l8 + 81960) & 0xFFFFFFFF, ($l8 + 81936) & 0xFFFFFFFF, ($l8 + 23864) & 0xFFFFFFFF);
break 3;
} while (false);
$t473 = __loadI32($l8 + 76008);
$t474 = __loadI64($l8 + 76016);
$t475 = __loadI64($l8 + 76024);
F154::run($t473, $t474, $t475);
__storeI64($l8 + 76024, 0);
__storeI64($l8 + 76016, 0);
__storeI64($l8 + 76008, 0);
$t476 = __loadI32($l8 + 76032);
$t477 = __loadI64($l8 + 76040);
$t478 = __loadI64($l8 + 76048);
F334::run($t476, $t477, $t478);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
$t479 = __loadI32($l8 + 76056);
$t480 = __loadI64($l8 + 76064);
$t481 = __loadI64($l8 + 76072);
F318::run($t479, $t480, $t481);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$t482 = __loadI32($l8 + 76104);
$t483 = __loadI64($l8 + 76112);
$t484 = __loadI64($l8 + 76120);
F328::run($t482, $t483, $t484);
__storeI64($l8 + 76120, 0);
__storeI64($l8 + 76112, 0);
__storeI64($l8 + 76104, 0);
$t485 = __loadI32($l8 + 76128);
$t486 = __loadI64($l8 + 76136);
$t487 = __loadI64($l8 + 76144);
F329::run($t485, $t486, $t487);
__storeI64($l8 + 76144, 0);
__storeI64($l8 + 76136, 0);
__storeI64($l8 + 76128, 0);
$l16 = ((($l8 + 70800) & 0xFFFFFFFF) + 2808) & 0xFFFFFFFF;
do {
$t488 = __loadI328U($l8 + 73608);
$t489 = ($t488 !== 1);
if ($t489) { break 1; }
F449::run($l16);
} while (false);
__fill($__bloodpdfEngineM, $l16, 0, 920);
F1747::run(($l8 + 77648) & 0xFFFFFFFF);
F362::run(($l8 + 80768) & 0xFFFFFFFF);
break 3;
} while (false);
$l9 = 0;
do {
do {
$t490 = ($l37 !== 0);
if ($t490) { break 1; }
__storeI64($l8 + 24800, 0);
__storeI64($l8 + 24792, 0);
__storeI64($l8 + 24784, 0);
break 2;
} while (false);
$t491 = __loadI64($l24 + 136);
$l46 = $t491;
do {
do {
$t492 = __loadI64((($l24 + 88) & 0xFFFFFFFF));
$l39 = $t492;
$t493 = __ltu64($l39, 2);
if ($t493) { break 1; }
$t494 = __loadI328U($l24 + 576);
$t495 = ($t494 !== 1);
if ($t495) { break 1; }
$l47 = 0;
$t496 = __loadI32($l24 + 80);
$t497 = __loadI32($l8 + 75424);
$t498 = __loadI64($l8 + 75432);
F523::run(($l8 + 23864) & 0xFFFFFFFF, $t496, $l39, __add64($l39, -2), $l46, (($l45 === 0)) ? 1298368 : $l25, $l45, $t497, $t498, 0);
do {
do {
$t499 = ($l42 === 0);
if ($t499) { break 1; }
$l47 = $l15;
break 2;
} while (false);
__storeI64($l8 + 24800, 0);
__storeI64($l8 + 24792, $l37);
__storeI32($l8 + 24788, 0);
__storeI32($l8 + 24784, $l24);
F905::run(($l8 + 24784) & 0xFFFFFFFF, $l37, $l37, 749658649);
$t500 = __loadI64($l8 + 24800);
$l42 = $t500;
$t501 = __loadI64($l8 + 24792);
$l37 = $t501;
$t502 = __loadI32($l8 + 24784);
$l24 = $t502;
} while (false);
__storeI328((($l24 + 579) & 0xFFFFFFFF), 1);
$l16 = ($l24 + 368) & 0xFFFFFFFF;
do {
$t503 = __loadI64((($l24 + 384) & 0xFFFFFFFF));
$t504 = ($t503 === 0);
if ($t504) { break 1; }
$t505 = __loadI6432U($l16);
F85::run($t505);
} while (false);
$t506 = __loadI64($l8 + 23880);
__storeI64($l16 + 16, $t506);
$t507 = __loadI64($l8 + 23872);
__storeI64($l16 + 8, $t507);
$t508 = __loadI64($l8 + 23864);
__storeI64($l16, $t508);
break 2;
} while (false);
$l47 = $l15;
} while (false);
__storeI64($l8 + 82072, 0);
__storeI64($l8 + 82064, 0);
__storeI64($l8 + 82056, 0);
$l13 = ($l24 + 88) & 0xFFFFFFFF;
$l23 = ($l24 + 80) & 0xFFFFFFFF;
$l14 = 0;
$l40 = 0;
$l38 = 0;
$l19 = 0;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t509 = ($l19 === $l39);
if ($t509) { break 2; }
$t510 = ($l37 === 0);
if ($t510) { break 3; }
$t511 = __loadI64($l13);
$t512 = !__ltu64($l19, $t511);
if ($t512) { break 4; }
$l36 = __add64($l19, 1);
$t513 = __loadI32($l23);
$l12 = ($t513 + (((($l19 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t514 = __loadI64($l12 + 8);
$l20 = $t514;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = ((__mul32((($l9 & 0xFFFFFFFF)), 28)) + 22) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t515 = ($l20 !== $l9);
if ($t515) { break 1; }
$l19 = $l36;
continue 4;
} while (false);
$l9 = __add64($l9, 1);
$t516 = __loadI32($l12);
$l18 = $t516;
$l15 = ($l18 + $l16) & 0xFFFFFFFF;
$l22 = ($l16 + 28) & 0xFFFFFFFF;
$l16 = $l22;
$t517 = __loadI6416U($l15);
$l11 = $t517;
$t518 = __ltu64($l11, 2);
if ($t518) { continue 1; }
$l16 = $l22;
$l11 = __add64($l19, $l11);
$t519 = !__ltu64($l39, $l11);
if ($t519) { continue 1; }
break;
}
$l11 = __sub64($l11, $l39);
$l10 = (((__ltu64($l11, 65534)) ? $l11 : 65534) & 0xFFFFFFFF);
do {
$l16 = ((($l18 + $l22) & 0xFFFFFFFF) + 4294967246) & 0xFFFFFFFF;
$t520 = __loadI32($l16 + 4);
$l15 = $t520;
$l41 = $l15;
$t521 = __loadI6416U($l16 + 20);
$l11 = $t521;
$l17 = __add64($l41, $l11);
$t522 = !__ltu64($l38, $l17);
if ($t522) { break 1; }
F952::run(($l8 + 82056) & 0xFFFFFFFF, __sub64($l17, $l38));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t523 = __loadI64($l8 + 82064);
$l40 = $t523;
$t524 = !__ltu64($l40, $l17);
if ($t524) { break 2; }
$t525 = F74::run(($l8 + 82056) & 0xFFFFFFFF, 2, 749658649);
__storeI3216($t525, 0);
continue 1;
}
} while (false);
$t526 = __loadI32($l8 + 82056);
$l14 = $t526;
} while (false);
$l17 = __sub64($l40, $l41);
$l17 = (__ltu64($l40, $l17)) ? 0 : $l17;
$l16 = ($l14 + (($l15 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l15 = $l10 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t527 = (((int)(($l11 === 0))) === 0);
if ($t527) { break 1; }
$l38 = $l40;
continue 3;
} while (false);
$t528 = ($l17 === 0);
if ($t528) { break 7; }
do {
$t529 = __loadI3216U($l16);
$t530 = ($t529 >= $l15);
if ($t530) { break 1; }
__storeI3216($l16, $l10);
} while (false);
$l11 = __add64($l11, -1);
$l17 = __add64($l17, -1);
$l16 = ($l16 + 2) & 0xFFFFFFFF;
continue 1;
}
break;
}
break;
}
} while (false);
$t531 = ($l37 === 0);
if ($t531) { break 4; }
do {
do {
$t532 = ($l42 === 0);
if ($t532) { break 1; }
$l9 = $l37;
$l15 = $l47;
break 2;
} while (false);
__storeI64($l8 + 24800, 0);
__storeI64($l8 + 24792, $l37);
$l15 = 0;
__storeI32($l8 + 24788, 0);
__storeI32($l8 + 24784, $l24);
F905::run(($l8 + 24784) & 0xFFFFFFFF, $l37, $l37, 749658649);
$t533 = __loadI64($l8 + 24800);
$l42 = $t533;
$t534 = __loadI64($l8 + 24792);
$l9 = $t534;
$t535 = __loadI32($l8 + 24784);
$l24 = $t535;
} while (false);
$l16 = ($l24 + 248) & 0xFFFFFFFF;
do {
$t536 = __loadI64((($l24 + 264) & 0xFFFFFFFF));
$t537 = ($t536 === 0);
if ($t537) { break 1; }
$t538 = __loadI6432U($l16);
F85::run($t538);
} while (false);
$t539 = __loadI64($l8 + 82056);
$l11 = $t539;
$t540 = __loadI64($l8 + 82064);
$l17 = $t540;
$t541 = __loadI64($l8 + 82072);
__storeI64($l16 + 16, $t541);
__storeI64($l16 + 8, $l17);
__storeI64($l16, $l11);
$t542 = ($l39 === 0);
if ($t542) { break 5; }
$t543 = __loadI328U($l24 + 576);
$t544 = ($t543 !== 1);
if ($t544) { break 5; }
$t545 = __loadI32($l24 + 80);
$t546 = __loadI64((($l24 + 88) & 0xFFFFFFFF));
$l11 = $t546;
$t547 = __loadI32($l8 + 75424);
$t548 = __loadI64($l8 + 75432);
F523::run(($l8 + 24784) & 0xFFFFFFFF, (($l11 === 0)) ? 1298368 : $t545, $l11, __add64($l39, -1), $l46, (($l45 === 0)) ? 1298368 : $l25, $l45, $t547, $t548, 1);
break 6;
} while (false);
F48::run(374829324, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(374829324, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(374829324, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(374829324, 170);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l8 + 24800, 0);
__storeI64($l8 + 24792, 0);
__storeI64($l8 + 24784, 0);
} while (false);
$l22 = ($l8 + 75168) & 0xFFFFFFFF;
$l16 = ($l0 + 15968) & 0xFFFFFFFF;
do {
$t549 = __loadI64($l0 + 15984);
$t550 = ($t549 === 0);
if ($t550) { break 1; }
$t551 = __loadI6432U($l16);
F85::run($t551);
} while (false);
$t552 = __loadI64($l8 + 24800);
__storeI64($l16 + 16, $t552);
$t553 = __loadI64($l8 + 24792);
__storeI64($l16 + 8, $t553);
$t554 = __loadI64($l8 + 24784);
__storeI64($l16, $t554);
$t555 = __loadI64($l3);
$l11 = $t555;
__storeI64($l3, 0);
$t556 = __loadI64($l3 + 8);
$l17 = $t556;
__storeI64($l3 + 8, 0);
$t557 = __loadI64($l3 + 16);
$l20 = $t557;
__storeI64($l3 + 16, 0);
__storeI64($l8 + 68024, $l11);
__storeI64($l8 + 68032, $l17);
__storeI64($l8 + 68040, $l20);
__copy($__bloodpdfEngineM, ($l8 + 28320) & 0xFFFFFFFF, $l34, 104);
__fill($__bloodpdfEngineM, $l34, 0, 104);
$t558 = __loadI64($l8 + 76008);
$l11 = $t558;
__storeI64($l8 + 76008, 0);
$t559 = __loadI64($l8 + 76016);
$l17 = $t559;
__storeI64($l8 + 76016, 0);
$t560 = __loadI64($l8 + 76024);
$l20 = $t560;
__storeI64($l8 + 76024, 0);
__storeI64($l8 + 82024, $l20);
__storeI64($l8 + 82016, $l17);
__storeI64($l8 + 82008, $l11);
__copy($__bloodpdfEngineM, ($l8 + 28008) & 0xFFFFFFFF, $l22, 312);
__fill($__bloodpdfEngineM, $l22, 0, 312);
$l16 = ($l8 + 75728) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 27832) & 0xFFFFFFFF, $l16, 176);
__fill($__bloodpdfEngineM, $l16, 0, 176);
$l16 = ($l8 + 75480) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 27584) & 0xFFFFFFFF, $l16, 248);
__fill($__bloodpdfEngineM, $l16, 0, 248);
$t561 = __loadI64($l2);
$l11 = $t561;
__storeI64($l2, 0);
$t562 = __loadI64($l2 + 8);
$l17 = $t562;
__storeI64($l2 + 8, 0);
$t563 = __loadI64($l2 + 16);
$l20 = $t563;
__storeI64($l2 + 16, 0);
__storeI64($l8 + 82000, $l20);
__storeI64($l8 + 81992, $l17);
__storeI64($l8 + 81984, $l11);
__copy($__bloodpdfEngineM, ($l8 + 24784) & 0xFFFFFFFF, ($l8 + 68272) & 0xFFFFFFFF, 2528);
__storeI64($l8 + 27352, $l42);
__storeI64($l8 + 27344, $l9);
__storeI32($l8 + 27340, $l15);
__storeI32($l8 + 27336, $l24);
__storeI64($l8 + 27328, $l44);
__storeI64($l8 + 27320, $l45);
__storeI32($l8 + 27316, $l26);
__storeI32($l8 + 27312, $l25);
__copy($__bloodpdfEngineM, ($l8 + 27360) & 0xFFFFFFFF, ($l8 + 68048) & 0xFFFFFFFF, 224);
$t564 = __loadI64($l8 + 76104);
$l9 = $t564;
__storeI64($l8 + 76104, 0);
$t565 = __loadI64($l8 + 76112);
$l11 = $t565;
__storeI64($l8 + 76112, 0);
$t566 = __loadI64($l8 + 76120);
$l17 = $t566;
__storeI64($l8 + 76120, 0);
__storeI64($l8 + 81976, $l17);
__storeI64($l8 + 81968, $l11);
__storeI64($l8 + 81960, $l9);
$t567 = __loadI64($l8 + 76128);
$l9 = $t567;
__storeI64($l8 + 76128, 0);
$t568 = __loadI64($l8 + 76136);
$l11 = $t568;
__storeI64($l8 + 76136, 0);
$t569 = __loadI64($l8 + 76144);
$l17 = $t569;
__storeI64($l8 + 76144, 0);
__storeI64($l8 + 81952, $l17);
__storeI64($l8 + 81944, $l11);
__storeI64($l8 + 81936, $l9);
$l16 = ($l8 + 73608) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 23864) & 0xFFFFFFFF, $l16, 920);
__fill($__bloodpdfEngineM, $l16, 0, 920);
F1081::run(($l8 + 51248) & 0xFFFFFFFF, ($l8 + 28320) & 0xFFFFFFFF, ($l8 + 82008) & 0xFFFFFFFF, ($l8 + 28008) & 0xFFFFFFFF, ($l8 + 27832) & 0xFFFFFFFF, ($l8 + 27584) & 0xFFFFFFFF, ($l8 + 81984) & 0xFFFFFFFF, ($l8 + 24784) & 0xFFFFFFFF, ($l8 + 80768) & 0xFFFFFFFF, $l28, $l6, ($l8 + 68024) & 0xFFFFFFFF, $l7, ($l8 + 81960) & 0xFFFFFFFF, ($l8 + 81936) & 0xFFFFFFFF, ($l8 + 23864) & 0xFFFFFFFF);
} while (false);
F362::run(($l8 + 80768) & 0xFFFFFFFF);
do {
$t570 = __loadI328U($l8 + 51248);
$t571 = ($t570 === 0);
if ($t571) { break 1; }
__copy($__bloodpdfEngineM, ($l8 + 59640) & 0xFFFFFFFF, ((($l8 + 51248) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 8384);
F2243::run(($l8 + 59640) & 0xFFFFFFFF, 0);
F2245::run(($l8 + 59640) & 0xFFFFFFFF, $l33);
$t572 = __loadI64($l5 + 24);
__storeI64($l8 + 51240, $t572);
$t573 = __loadI64($l5 + 16);
__storeI64($l8 + 51232, $t573);
$t574 = __loadI64($l5 + 8);
__storeI64($l8 + 51224, $t574);
$t575 = __loadI64($l5);
__storeI64($l8 + 51216, $t575);
F2256::run(($l8 + 50088) & 0xFFFFFFFF, ($l8 + 59640) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l8 + 23296) & 0xFFFFFFFF, ($l8 + 50088) & 0xFFFFFFFF, 568);
F2257::run(($l8 + 23296) & 0xFFFFFFFF, ($l8 + 50088) & 0xFFFFFFFF);
do {
$t576 = __loadI328U($l8 + 23296);
$t577 = ($t576 === 0);
if ($t577) { break 1; }
$l16 = ((($l8 + 50088) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 50936) & 0xFFFFFFFF, $l16, 280);
__fill($__bloodpdfEngineM, $l16, 0, 280);
$t578 = __loadI64($l8 + 50392);
__storeI64($l8 + 50928, $t578);
$t579 = __loadI64($l8 + 50384);
__storeI64($l8 + 50920, $t579);
$t580 = __loadI64($l8 + 50376);
__storeI64($l8 + 50912, $t580);
__storeI64($l8 + 50376, 0);
__storeI64($l8 + 50384, 0);
__storeI64($l8 + 50392, 0);
$l16 = ($l8 + 50400) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 50784) & 0xFFFFFFFF, $l16, 128);
__fill($__bloodpdfEngineM, $l16, 0, 128);
$l16 = ($l8 + 50528) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 50656) & 0xFFFFFFFF, $l16, 128);
__fill($__bloodpdfEngineM, $l16, 0, 128);
do {
$t581 = $l4 & 1;
if ($t581) { break 1; }
$t582 = __loadI64($l8 + 67824);
$t583 = ($t582 === 0);
if ($t583) { break 1; }
$t584 = __loadI64($l8 + 51088);
$l9 = $t584;
__storeI64($l0 + 13920, $l9);
$t585 = __loadI64($l8 + 51112);
$l11 = $t585;
__storeI64($l0 + 13928, $l11);
$t586 = __loadI64($l8 + 51144);
$l17 = $t586;
$t587 = __loadI64($l8 + 51136);
$l17 = (($l17 < -6917529027641081856)) ? ((__shru64($l17, 56)) & 31) : $t587;
__storeI64($l0 + 13936, $l17);
$t588 = __loadI32($l5 + 24);
__storeI32($l8 + 51240, $t588);
$t589 = __loadI64($l8 + 51240);
__storeI64($l0 + 13944, $t589);
__storeI64($l8 + 51224, $l11);
__storeI64($l8 + 51216, $l9);
__storeI64($l8 + 51232, $l17);
} while (false);
$l16 = ($l8 + 79944) & 0xFFFFFFFF;
F2258::run($l21, ($l8 + 50936) & 0xFFFFFFFF, ($l8 + 51216) & 0xFFFFFFFF);
do {
$t590 = __loadI64($l8 + 79960);
$t591 = ($t590 === 0);
if ($t591) { break 1; }
$t592 = __loadI6432U($l8 + 79944);
F85::run($t592);
} while (false);
$t593 = __loadI64($l8 + 50928);
__storeI64($l16 + 16, $t593);
$t594 = __loadI64($l8 + 50920);
__storeI64($l16 + 8, $t594);
$t595 = __loadI64($l8 + 50912);
__storeI64($l16, $t595);
F624::run($l35);
__copy($__bloodpdfEngineM, $l35, ($l8 + 50784) & 0xFFFFFFFF, 128);
F624::run($l27);
__copy($__bloodpdfEngineM, $l27, ($l8 + 50656) & 0xFFFFFFFF, 128);
$t596 = __loadI64($l8 + 51216);
$l9 = $t596;
F2259::run(($l8 + 77648) & 0xFFFFFFFF, $l9);
F2260::run(($l8 + 59640) & 0xFFFFFFFF, $l9);
} while (false);
__copy($__bloodpdfEngineM, ((($l8 + 20449) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF, ($l8 + 77648) & 0xFFFFFFFF, 2840);
do {
$t597 = __loadI328U($l0 + 8392);
$t598 = ($t597 !== 1);
if ($t598) { break 1; }
F2261::run(($l0 + 8392) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 8392, 1);
__copy($__bloodpdfEngineM, ($l0 + 8393) & 0xFFFFFFFF, ($l8 + 20449) & 0xFFFFFFFF, 2847);
__copy($__bloodpdfEngineM, ((($l8 + 12058) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF, ($l8 + 59640) & 0xFFFFFFFF, 8384);
do {
$t599 = __loadI328U($l0);
$t600 = ($t599 !== 1);
if ($t600) { break 1; }
F2237::run($l0);
} while (false);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, ($l0 + 1) & 0xFFFFFFFF, ($l8 + 12058) & 0xFFFFFFFF, 8391);
$t601 = __loadI32($l0 + 15920);
$t602 = __loadI64($l0 + 15928);
$t603 = __loadI64($l0 + 15936);
F318::run($t601, $t602, $t603);
__storeI328($l0 + 16042, ($l4 ^ 4294967295) & 1);
__storeI32($l0 + 16032, $l1);
$t604 = __loadI64($l8 + 68040);
__storeI64($l0 + 15936, $t604);
$t605 = __loadI64($l8 + 68032);
__storeI64($l0 + 15928, $t605);
$t606 = __loadI64($l8 + 68024);
__storeI64($l0 + 15920, $t606);
$t607 = __loadI64($l8 + 51216);
__storeI64($l0 + 15888, $t607);
$t608 = __loadI64($l8 + 51224);
__storeI64($l0 + 15896, $t608);
$t609 = __loadI64($l8 + 51232);
__storeI64($l0 + 15904, $t609);
$t610 = __loadI64($l8 + 51240);
__storeI64($l0 + 15912, $t610);
do {
$t611 = __loadI64($l0 + 15168);
$t612 = ($t611 < 1);
if ($t612) { break 1; }
F64::run(($l0 + 15152) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 15156, 0);
__storeI32($l0 + 15152, 1097374);
__storeI64($l0 + 15164, 0);
__storeI32($l0 + 15172, 0);
__storeI328($l0 + 16041, 1);
break 2;
} while (false);
$t613 = __loadI32($l8 + 68024);
$t614 = __loadI64($l8 + 68032);
$t615 = __loadI64($l8 + 68040);
F318::run($t613, $t614, $t615);
F1747::run(($l8 + 77648) & 0xFFFFFFFF);
} while (false);
do {
$t616 = __loadI328U($l0 + 16041);
$t617 = $t616;
if ($t617) { break 1; }
do {
$t618 = __loadI328U($l0 + 15360);
$t619 = ($t618 !== 1);
if ($t619) { break 1; }
F2241::run(($l0 + 15360) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 15360, 0);
$l9 = 0;
F1099::run($l33, 0);
__storeI328($l6 + 96, 0);
__storeI328($l0 + 14095, 1);
$t620 = __loadI32($l6);
$l16 = $t620;
$t621 = __loadI64($l6 + 8);
$l11 = $t621;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t622 = ($l9 === 14);
if ($t622) { break 2; }
$t623 = ($l11 === $l9);
if ($t623) { break 5; }
__storeI328($l16, 0);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
do {
$t624 = __loadI64($l6 + 80);
$t625 = ($t624 === 0);
if ($t625) { break 1; }
__storeI64($l6 + 80, 0);
} while (false);
$t626 = __loadI32($l6 + 24);
$l14 = $t626;
$t627 = __loadI64($l6 + 32);
$l17 = $t627;
$l15 = ($l14 + (__mul32((($l17 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF;
$l19 = 0;
$l9 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = $l15;
$l11 = $l9;
$l20 = __add64($l17, $l11);
$t628 = ($l20 === 0);
if ($t628) { break 2; }
$l9 = __add64($l11, -1);
$l15 = ($l16 + 4294965672) & 0xFFFFFFFF;
$t629 = __loadI328U((($l16 + 4294967287) & 0xFFFFFFFF));
$t630 = $t629;
if ($t630) { continue 1; }
break;
}
$l19 = __add64((__add64($l17, $l9)), 1);
} while (false);
do {
$t631 = !__ltu64($l19, $l17);
if ($t631) { break 1; }
$l9 = __sub64(0, $l11);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t632 = ($l9 === 0);
if ($t632) { break 2; }
$l9 = __add64($l9, -1);
F2263::run($l16);
$l16 = ($l16 + 1624) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l6 + 32, $l19);
$t633 = __loadI64($l6 + 56);
$l11 = $t633;
$l9 = __add64($l11, -1);
$t634 = __loadI32($l6 + 48);
$l16 = ((((__mul32((($l11 & 0xFFFFFFFF)), 56)) + $t634) & 0xFFFFFFFF) + 4294967240) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t635 = ($l9 === -1);
if ($t635) { break 2; }
$t636 = __loadI64($l16);
$t637 = __ltu64($t636, $l19);
if ($t637) { break 2; }
__storeI64($l6 + 56, $l9);
$l16 = ($l16 + 4294967240) & 0xFFFFFFFF;
$l9 = __add64($l9, -1);
continue 1;
}
} while (false);
$l17 = (__ltu64($l17, $l20)) ? $l17 : $l20;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = (__ltu64($l17, $l11)) ? $l11 : $l17;
$l15 = ($l14 + (__mul32((($l11 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = $l15;
$l9 = $l11;
$t638 = ($l17 === $l9);
if ($t638) { break 3; }
$t639 = ($l20 === $l9);
if ($t639) { break 6; }
__storeI3216((($l16 + 1610) & 0xFFFFFFFF), 0);
do {
$l22 = ($l16 + 1616) & 0xFFFFFFFF;
$t640 = __loadI328U($l22);
$t641 = $t640;
if ($t641) { break 1; }
$l11 = __add64($l9, 1);
$l15 = ($l16 + 1624) & 0xFFFFFFFF;
$t642 = __loadI64((($l16 + 1168) & 0xFFFFFFFF));
$t643 = !__ltu64(1, $t642);
if ($t643) { continue 2; }
} while (false);
break;
}
$l11 = __add64($l9, 1);
__fill($__bloodpdfEngineM, ($l8 + 82080) & 0xFFFFFFFF, 0, 128);
F294::run(($l8 + 82080) & 0xFFFFFFFF, 0, 0);
$l15 = ($l16 + 792) & 0xFFFFFFFF;
F624::run($l15);
__copy($__bloodpdfEngineM, $l15, ($l8 + 82080) & 0xFFFFFFFF, 128);
F75::run(($l8 + 48) & 0xFFFFFFFF, 0, 0, 0, 2, 651248161);
$t644 = __loadI64($l8 + 56);
$l9 = $t644;
$t645 = __loadI32($l8 + 48);
$l15 = $t645;
__storeI3216($l15, 0);
do {
$l12 = ($l16 + 1176) & 0xFFFFFFFF;
$t646 = __loadI64($l12);
$t647 = ($t646 === 0);
if ($t647) { break 1; }
$t648 = __loadI6432U((($l16 + 1160) & 0xFFFFFFFF));
F85::run($t648);
} while (false);
__storeI64($l12, $l9);
__storeI64((($l16 + 1168) & 0xFFFFFFFF), 1);
__storeI32((($l16 + 1164) & 0xFFFFFFFF), 0);
__storeI32((($l16 + 1160) & 0xFFFFFFFF), $l15);
F75::run(($l8 + 32) & 0xFFFFFFFF, 0, 0, 0, 2, 651248161);
$t649 = __loadI64($l8 + 40);
$l9 = $t649;
$t650 = __loadI32($l8 + 32);
$l15 = $t650;
__storeI3216($l15, 65535);
do {
$l12 = ($l16 + 1200) & 0xFFFFFFFF;
$t651 = __loadI64($l12);
$t652 = ($t651 === 0);
if ($t652) { break 1; }
$t653 = __loadI6432U((($l16 + 1184) & 0xFFFFFFFF));
F85::run($t653);
} while (false);
__storeI328((($l16 + 1608) & 0xFFFFFFFF), 0);
__storeI64($l12, $l9);
__storeI64((($l16 + 1192) & 0xFFFFFFFF), 1);
__storeI32((($l16 + 1188) & 0xFFFFFFFF), 0);
__storeI32((($l16 + 1184) & 0xFFFFFFFF), $l15);
F75::run(($l8 + 16) & 0xFFFFFFFF, 0, 0, 0, 4, 651248161);
$t654 = __loadI64($l8 + 24);
$l9 = $t654;
$t655 = __loadI32($l8 + 16);
$l15 = $t655;
__storeI32($l15, 0);
do {
$l12 = ($l16 + 1224) & 0xFFFFFFFF;
$t656 = __loadI64($l12);
$t657 = ($t656 === 0);
if ($t657) { break 1; }
$t658 = __loadI6432U((($l16 + 1208) & 0xFFFFFFFF));
F85::run($t658);
} while (false);
__storeI64($l12, $l9);
__storeI64((($l16 + 1216) & 0xFFFFFFFF), 1);
__storeI32((($l16 + 1212) & 0xFFFFFFFF), 0);
__storeI32((($l16 + 1208) & 0xFFFFFFFF), $l15);
$l15 = ($l16 + 1232) & 0xFFFFFFFF;
do {
$t659 = __loadI64((($l16 + 1248) & 0xFFFFFFFF));
$t660 = ($t659 === 0);
if ($t660) { break 1; }
$t661 = __loadI6432U($l15);
F85::run($t661);
} while (false);
__storeI64($l15 + 16, 0);
__storeI64($l15 + 8, 0);
__storeI64($l15, 0);
$l15 = ($l16 + 1256) & 0xFFFFFFFF;
do {
$t662 = __loadI64((($l16 + 1272) & 0xFFFFFFFF));
$t663 = ($t662 === 0);
if ($t663) { break 1; }
$t664 = __loadI6432U($l15);
F85::run($t664);
} while (false);
__storeI64($l15 + 16, 0);
__storeI64($l15 + 8, 0);
__storeI64($l15, 0);
$l15 = ($l16 + 1280) & 0xFFFFFFFF;
do {
$t665 = __loadI64((($l16 + 1296) & 0xFFFFFFFF));
$t666 = ($t665 === 0);
if ($t666) { break 1; }
$t667 = __loadI6432U($l15);
F85::run($t667);
} while (false);
__storeI64($l15 + 16, 0);
__storeI64($l15 + 8, 0);
__storeI64($l15, 0);
$l15 = ($l16 + 1304) & 0xFFFFFFFF;
do {
$t668 = __loadI64((($l16 + 1320) & 0xFFFFFFFF));
$t669 = ($t668 === 0);
if ($t669) { break 1; }
$t670 = __loadI6432U($l15);
F85::run($t670);
} while (false);
__storeI64($l15 + 16, 0);
__storeI64($l15 + 8, 0);
__storeI64($l15, 0);
$l15 = ($l16 + 1328) & 0xFFFFFFFF;
$t671 = __loadI32($l15);
$l12 = ($l16 + 1336) & 0xFFFFFFFF;
$t672 = __loadI64($l12);
$l18 = ($l16 + 1344) & 0xFFFFFFFF;
$t673 = __loadI64($l18);
F347::run($t671, $t672, $t673);
__storeI64($l18, 0);
__storeI64($l12, 0);
__storeI64($l15, 0);
F75::run($l8, 0, 0, 0, 1, 651248161);
$t674 = __loadI64($l8 + 8);
$l9 = $t674;
$t675 = __loadI32($l8);
$l12 = $t675;
__storeI328($l12, 0);
do {
$l15 = ($l16 + 1368) & 0xFFFFFFFF;
$t676 = __loadI64($l15);
$t677 = ($t676 === 0);
if ($t677) { break 1; }
$t678 = __loadI6432U((($l16 + 1352) & 0xFFFFFFFF));
F85::run($t678);
} while (false);
__storeI64($l15, $l9);
__storeI64((($l16 + 1360) & 0xFFFFFFFF), 1);
$l15 = 0;
__storeI32((($l16 + 1356) & 0xFFFFFFFF), 0);
__storeI32((($l16 + 1352) & 0xFFFFFFFF), $l12);
$l12 = ($l16 + 920) & 0xFFFFFFFF;
F319::run($l12);
__fill($__bloodpdfEngineM, $l12, 0, 128);
$l9 = 0;
$l18 = ($l16 + 1384) & 0xFFFFFFFF;
$l10 = ($l16 + 1376) & 0xFFFFFFFF;
$l0 = ($l16 + 1392) & 0xFFFFFFFF;
$l1 = ($l16 + 1380) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t679 = ($l9 === 128);
if ($t679) { break 2; }
$t680 = __loadI64($l18);
$l20 = $t680;
$t681 = !__ltu64($l9, $l20);
if ($t681) { break 8; }
$t682 = __loadI32($l10);
$l12 = $t682;
do {
$t683 = __loadI64($l0);
$t684 = ($t683 !== 0);
if ($t684) { break 1; }
__storeI64($l8 + 24800, 0);
__storeI64($l8 + 24792, $l20);
__storeI32($l8 + 24788, 0);
__storeI32($l8 + 24784, $l12);
F1287::run(($l8 + 24784) & 0xFFFFFFFF, $l20, $l20, 651248161);
$t685 = __loadI32($l8 + 24784);
$l12 = $t685;
$t686 = __loadI64($l8 + 24792);
$l20 = $t686;
$t687 = __loadI64($l8 + 24800);
__storeI64($l0, $t687);
__storeI64($l18, $l20);
__storeI32($l1, 0);
__storeI32($l10, $l12);
} while (false);
__storeI3216((($l12 + $l15) & 0xFFFFFFFF), 0);
$l9 = __add64($l9, 1);
$l15 = ($l15 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l12 = ($l16 + 1408) & 0xFFFFFFFF;
$t688 = __loadI64($l12);
$l20 = $t688;
$l9 = 0;
$l15 = 0;
$l18 = ($l16 + 1400) & 0xFFFFFFFF;
$l10 = ($l16 + 1416) & 0xFFFFFFFF;
$l0 = ($l16 + 1404) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t689 = ($l20 === $l9);
if ($t689) { break 2; }
$t690 = __loadI64($l12);
$l19 = $t690;
$t691 = !__ltu64($l9, $l19);
if ($t691) { break 9; }
$t692 = __loadI32($l18);
$l16 = $t692;
do {
$t693 = __loadI64($l10);
$t694 = ($t693 !== 0);
if ($t694) { break 1; }
__storeI64($l8 + 24800, 0);
__storeI64($l8 + 24792, $l19);
__storeI32($l8 + 24788, 0);
__storeI32($l8 + 24784, $l16);
F1287::run(($l8 + 24784) & 0xFFFFFFFF, $l19, $l19, 651248161);
$t695 = __loadI32($l8 + 24784);
$l16 = $t695;
$t696 = __loadI64($l8 + 24792);
$l19 = $t696;
$t697 = __loadI64($l8 + 24800);
__storeI64($l10, $t697);
__storeI64($l12, $l19);
__storeI32($l0, 0);
__storeI32($l18, $l16);
} while (false);
__storeI3216((($l16 + $l15) & 0xFFFFFFFF), 0);
$l9 = __add64($l9, 1);
$l15 = ($l15 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI328($l22, 0);
continue 1;
}
} while (false);
F2221::run(($l8 + 70800) & 0xFFFFFFFF);
$t698 = __loadI328U($l8 + 50088);
$t699 = ($t698 !== 1);
if ($t699) { break 1; }
F2262::run(($l8 + 50088) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 82208) & 0xFFFFFFFF;
return;
} while (false);
F48::run(325624080, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(325624080, 93);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(325624080, 220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(325624080, 237);
throw new \RuntimeException('wasm trap: unreachable');
}
}
