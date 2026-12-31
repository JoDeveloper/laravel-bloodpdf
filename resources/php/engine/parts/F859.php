<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F859 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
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
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0.0;
$l44 = 0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0;
$l48 = 0.0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 3184) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__fill($__bloodpdfEngineM, ($l8 + 2888) & 0xFFFFFFFF, 0, 224);
__fill($__bloodpdfEngineM, ($l8 + 1760) & 0xFFFFFFFF, 0, 224);
$l9 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
$t0 = __loadF64($l2 + 24);
$l10 = $l3 + (0.05);
$t1 = (((int)((($l4 + $t0) <= $l10))) === 0);
if ($t1) { break 1; }
__copy($__bloodpdfEngineM, $l9, $l2, 104);
__storeI328($l0 + 112, 0);
__storeI328($l0, 1);
break 2;
} while (false);
$t2 = F860::run($l1, $l2);
$l11 = $t2;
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
$t3 = __loadI64($l1 + 3728);
$t4 = __loadI32($l2 + 84);
$l12 = $t4;
$l13 = $l12;
$t5 = !__ltu64($l13, $t3);
if ($t5) { break 1; }
$l14 = ($l0 + 120) & 0xFFFFFFFF;
do {
do {
$t6 = ($l7 > 23);
if ($t6) { break 1; }
$t7 = ($l11 === 0);
if ($t7) { break 1; }
$t8 = __loadI32($l1 + 3720);
$l15 = ($t8 + (__mul32($l12, 2936))) & 0xFFFFFFFF;
$t9 = __loadI328U($l15 + 2898);
$l16 = $t9;
$t10 = __loadI328U($l2 + 102);
$t11 = F782::run($t10);
$t12 = $t11 & 1;
if ($t12) { break 1; }
$t13 = (($l16 & 255) !== 2);
if ($t13) { break 2; }
$t14 = ($l7 === 0);
if ($t14) { break 2; }
$t15 = $l5 & 1;
if ($t15) { break 2; }
break 16;
} while (false);
$t16 = (($l5 & 1) === 0);
if ($t16) { break 15; }
__copy($__bloodpdfEngineM, $l9, $l2, 104);
__storeI328($l0 + 112, 0);
__storeI328($l0, 1);
break 16;
} while (false);
$l17 = ($l2 + 32) & 0xFFFFFFFF;
do {
$t17 = __loadI64($l2 + 40);
$l18 = $t17;
$t18 = !__ltu64($l11, $l18);
if ($t18) { break 1; }
$l19 = ($l0 + 112) & 0xFFFFFFFF;
$l20 = __sub64($l11, $l18);
$l21 = __sub64($l18, $l11);
$l14 = __mul32((($l11 & 0xFFFFFFFF)), 104);
$l16 = ((($l8 + 496) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l15 = 0;
$l12 = 0;
$l13 = 0;
$l18 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ((__add64($l20, $l13)) === 0);
if ($t19) { break 2; }
$t20 = __loadI64($l2 + 40);
$l22 = $t20;
$t21 = !__ltu64((__add64($l11, $l13)), $l22);
if ($t21) { break 5; }
__storeI64($l16, 0);
__storeI64($l16 + 8, 0);
__storeI64($l16 + 16, 0);
__storeI64($l8 + 520, 0);
__storeI64($l8 + 512, 0);
__storeI64($l8 + 504, 0);
__storeI64($l8 + 496, 0);
$t22 = __loadI32($l2 + 32);
$l9 = $t22;
do {
$t23 = __loadI64($l2 + 48);
$t24 = ($t23 !== 0);
if ($t24) { break 1; }
__storeI64($l8 + 3160, 0);
__storeI64($l8 + 3176, 0);
__storeI64($l8 + 3168, $l22);
__storeI32($l8 + 3160, $l9);
F353::run(($l8 + 3160) & 0xFFFFFFFF, $l22, $l22, 3862193907);
$t25 = __loadI32($l8 + 3160);
$l9 = $t25;
__storeI32($l17, $l9);
$t26 = __loadI64($l8 + 3168);
__storeI64($l17 + 8, $t26);
$t27 = __loadI64($l8 + 3176);
__storeI64($l17 + 16, $t27);
} while (false);
$l9 = ((($l9 + $l14) & 0xFFFFFFFF) + $l12) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 600) & 0xFFFFFFFF, $l9, 104);
__copy($__bloodpdfEngineM, $l9, ($l8 + 496) & 0xFFFFFFFF, 56);
__storeI64((($l9 + 96) & 0xFFFFFFFF), 0);
__storeI64((($l9 + 88) & 0xFFFFFFFF), -4294967296);
__storeI64((($l9 + 80) & 0xFFFFFFFF), 0);
__storeI64((($l9 + 72) & 0xFFFFFFFF), -4167731427214848790);
__storeI64((($l9 + 64) & 0xFFFFFFFF), 0);
__storeI64((($l9 + 56) & 0xFFFFFFFF), -4167731427214848790);
do {
$t28 = __ltu64($l13, $l18);
if ($t28) { break 1; }
F68::run(($l8 + 32) & 0xFFFFFFFF, $l15, $l13, $l18, 104, 3862193907);
$t29 = __loadI32($l8 + 32);
$l15 = $t29;
$t30 = __loadI64($l8 + 40);
$l18 = $t30;
} while (false);
__copy($__bloodpdfEngineM, ($l15 + $l12) & 0xFFFFFFFF, ($l8 + 600) & 0xFFFFFFFF, 104);
$l12 = ($l12 + 104) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
continue 1;
}
} while (false);
F796::run($l17, $l11);
$t31 = __loadF64($l2 + 24);
$l23 = $t31;
$t32 = __loadF64($l2 + 8);
$l10 = $t32;
__copy($__bloodpdfEngineM, ($l8 + 496) & 0xFFFFFFFF, $l2, 104);
F859::run(($l8 + 2888) & 0xFFFFFFFF, $l1, ($l8 + 496) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l7);
__copy($__bloodpdfEngineM, ($l8 + 2776) & 0xFFFFFFFF, ($l8 + 2888) & 0xFFFFFFFF, 112);
__fill($__bloodpdfEngineM, ($l8 + 2888) & 0xFFFFFFFF, 0, 112);
$l2 = ((($l8 + 2888) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 2664) & 0xFFFFFFFF, $l2, 112);
__fill($__bloodpdfEngineM, $l2, 0, 112);
$t33 = __loadF64($l8 + 2680);
$l4 = $t33;
$t34 = __loadF64($l8 + 2696);
$l24 = $t34;
$l25 = ($l4 + $l24) - ($l10 + $l23);
$l17 = ($l1 + 4728) & 0xFFFFFFFF;
$l26 = ($l1 + 4056) & 0xFFFFFFFF;
$l23 = $l3 + $l10;
$l27 = ($l4 - $l10) - $l3;
$l28 = (($l8 + 2776) & 0xFFFFFFFF) | 1;
$l6 = ((($l8 + 418) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l14 = ((($l8 + 457) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$t35 = __loadF64($l8 + 2688);
$l3 = $t35;
$t36 = __loadF64($l8 + 2672);
$l10 = $t36;
$t37 = __loadI64($l8 + 2720);
$l22 = $t37;
$t38 = __loadI64($l8 + 2712);
$l11 = $t38;
$t39 = __loadI32($l8 + 2708);
$l29 = $t39;
$t40 = __loadI32($l8 + 2704);
$l30 = $t40;
$t41 = __loadI64($l8 + 2832);
$l31 = $t41;
$t42 = __loadI64($l8 + 2824);
$l20 = $t42;
$t43 = __loadI32($l8 + 2820);
$l32 = $t43;
$t44 = __loadI32($l8 + 2816);
$l33 = $t44;
$t45 = __loadI328U($l8 + 2664);
$l9 = $t45;
$t46 = __loadI328U($l8 + 2776);
$l5 = $t46;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l15 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l7 = $l5 & 255;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t47 = ($l21 === $l13);
if ($t47) { break 3; }
__copy($__bloodpdfEngineM, ($l8 + 2456) & 0xFFFFFFFF, $l2, 104);
do {
$t48 = ($l18 !== 0);
if ($t48) { break 1; }
F140::run(($l8 + 2456) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 2560) & 0xFFFFFFFF, ($l8 + 2456) & 0xFFFFFFFF, 104);
$t49 = __loadI64($l1 + 3728);
$t50 = __loadI32($l8 + 2644);
$l12 = $t50;
$t51 = !__ltu64($l12, $t49);
if ($t51) { break 8; }
$l16 = 0;
do {
$t52 = __loadI32($l1 + 3720);
$l12 = ($t52 + (__mul32($l12, 2936))) & 0xFFFFFFFF;
$t53 = __loadI328U((($l12 + 1240) & 0xFFFFFFFF));
$t54 = $t53;
if ($t54) { break 1; }
$t55 = __loadI328U((($l12 + 1288) & 0xFFFFFFFF));
$l16 = (int)(($t55 !== 0));
} while (false);
do {
$t56 = $l7;
if ($t56) { break 1; }
__storeI328($l8 + 2664, 0);
$t57 = $l9 & 255;
if ($t57) { break 3; }
$t58 = __loadI32($l8 + 2592);
$t59 = __loadI64($l8 + 2600);
$t60 = __loadI64($l8 + 2608);
F141::run($t58, $t59, $t60);
$l13 = __add64($l13, 1);
$l2 = ($l2 + 104) & 0xFFFFFFFF;
$l9 = 0;
continue 2;
} while (false);
break;
}
do {
do {
$t61 = (($l9 & 255) === 0);
if ($t61) { break 1; }
$t62 = __loadF64($l8 + 2568);
$t63 = $l16 | (((int)(($t62 < $l23))) ^ 1);
if ($t63) { break 2; }
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 457) & 0xFFFFFFFF, $l28, 39);
__storeI328($l8 + 2776, 0);
do {
$t64 = __ltu64($l20, $l31);
if ($t64) { break 1; }
$t65 = ($l20 === -1);
if ($t65) { break 10; }
F68::run(($l8 + 16) & 0xFFFFFFFF, $l33, $l20, $l31, 104, 3862193907);
$l32 = 0;
$t66 = __loadI32($l8 + 16);
$l33 = $t66;
$t67 = __loadI64($l8 + 24);
$l31 = $t67;
} while (false);
$l13 = __add64($l13, 1);
__copy($__bloodpdfEngineM, ($l33 + (__mul32((($l20 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l8 + 2456) & 0xFFFFFFFF, 104);
$t68 = __loadI64($l14 + 24);
__storeI64($l6 + 24, $t68);
$t69 = __loadI64($l14 + 16);
__storeI64($l6 + 16, $t69);
$t70 = __loadI64($l14 + 8);
__storeI64($l6 + 8, $t70);
$t71 = __loadI64($l14);
__storeI64($l6, $t71);
$l5 = 1;
__storeI328($l8 + 2776, 1);
__copy($__bloodpdfEngineM, $l28, ($l8 + 418) & 0xFFFFFFFF, 39);
__storeI64($l8 + 2832, $l31);
$l20 = __add64($l20, 1);
__storeI64($l8 + 2824, $l20);
__storeI32($l8 + 2820, $l32);
__storeI32($l8 + 2816, $l33);
continue 4;
} while (false);
__storeI328($l8 + 2664, 0);
F360::run(($l8 + 2560) & 0xFFFFFFFF, 0.0, ($l16) ? $l25 : $l27, $l26, $l17);
} while (false);
do {
$t72 = __ltu64($l11, $l22);
if ($t72) { break 1; }
$t73 = ($l11 === -1);
if ($t73) { break 9; }
F68::run($l8, $l30, $l11, $l22, 104, 3862193907);
$l29 = 0;
$t74 = __loadI32($l8);
$l30 = $t74;
$t75 = __loadI64($l8 + 8);
$l22 = $t75;
} while (false);
$l13 = __add64($l13, 1);
__copy($__bloodpdfEngineM, ($l30 + (__mul32((($l11 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l8 + 2560) & 0xFFFFFFFF, 104);
__storeF64($l8 + 2696, $l24);
__storeF64($l8 + 2688, $l3);
__storeF64($l8 + 2680, $l4);
__storeF64($l8 + 2672, $l10);
__storeI64($l8 + 2720, $l22);
$l11 = __add64($l11, 1);
__storeI64($l8 + 2712, $l11);
__storeI32($l8 + 2708, $l29);
__storeI32($l8 + 2704, $l30);
$l9 = 1;
__storeI328($l8 + 2664, 1);
continue 2;
} while (false);
break;
}
$t76 = __loadI64(0 + 437080);
$l13 = $t76;
$l11 = $l13 & 4294967295;
__storeI64(0 + 437080, ((($l11 === 4294967295)) ? 4294967295 : (__add64($l11, 1))) | ($l13 & -4294967296));
F142::run($l15, ($l15) ? ((($l18 === 0)) ? $l21 : 0) : $l21, $l18);
__storeI6432(0 + 437080, $l13);
__copy($__bloodpdfEngineM, $l0, ($l8 + 2776) & 0xFFFFFFFF, 112);
__copy($__bloodpdfEngineM, $l19, ($l8 + 2664) & 0xFFFFFFFF, 112);
break 16;
} while (false);
$t77 = __loadI64($l1 + 4440);
$t78 = __loadI32($l2 + 88);
$l16 = $t78;
$t79 = !__ltu64($l16, $t77);
if ($t79) { break 6; }
$l34 = ($l1 + 3464) & 0xFFFFFFFF;
$t80 = __loadI32($l1 + 4432);
$l16 = ($t80 + (__mul32($l16, 96))) & 0xFFFFFFFF;
$t81 = __loadF64($l16 + 64);
$l25 = $t81;
$t82 = __loadF64($l16 + 32);
$l27 = $t82;
$t83 = __loadF64($l16 + 80);
$l23 = $t83;
$t84 = __loadF64($l16 + 48);
$l24 = $t84;
$t85 = __loadI328U($l15 + 2899);
$l35 = $t85;
$l36 = ($l1 + 4304) & 0xFFFFFFFF;
$t86 = __loadI32($l1 + 4728);
$t87 = __loadI64($l1 + 4736);
$l18 = $t87;
F175::run(($l8 + 2424) & 0xFFFFFFFF, $l2, $l36, (($l18 === 0)) ? 437376 : $t86, $l18);
$l37 = $l24 + $l23;
$l38 = ($l35) ? $l37 : (0.0);
$l23 = $l4 + ($l37 - $l38);
$l26 = ($l1 + 4728) & 0xFFFFFFFF;
$t88 = F777::run($l2);
$l16 = $t88;
do {
$t89 = (($l6 & 1) === 0);
if ($t89) { break 1; }
$t90 = $l16 & 1;
if ($t90) { break 1; }
$t91 = $l35;
if ($t91) { break 1; }
$t92 = ($l23 != (0.0));
if ($t92) { break 1; }
$t93 = __loadI64($l1 + 3728);
$t94 = !__ltu64($l13, $t93);
if ($t94) { break 8; }
$t95 = __loadI32($l1 + 3720);
$t96 = __loadI328U((($t95 + (__mul32($l12, 2936))) & 0xFFFFFFFF) + 2851);
$t97 = ($t96 !== 1);
if ($t97) { break 1; }
$l11 = __add64($l11, -1);
$t98 = __loadI64($l2 + 40);
$t99 = !__ltu64($l11, $t98);
if ($t99) { break 9; }
$t100 = __loadI64($l1 + 4440);
$t101 = __loadI32($l2 + 32);
$l15 = ($t101 + (__mul32((($l11 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t102 = __loadI32($l15 + 88);
$l30 = $t102;
$t103 = !__ltu64($l30, $t100);
if ($t103) { break 10; }
$t104 = __loadF64($l15 + 8);
$t105 = __loadF64($l15 + 24);
$t106 = __loadF64($l2 + 8);
$l4 = $t106;
$l24 = ($t104 + $t105) - $l4;
$t107 = (((int)(($l24 <= $l10))) === 0);
if ($t107) { break 1; }
$t108 = __loadI32($l1 + 4432);
$t109 = __loadF64((($t108 + (__mul32($l30, 96))) & 0xFFFFFFFF) + 16);
$l10 = $t109;
$t110 = (((int)(($l10 > (0.0)))) === 0);
if ($t110) { break 1; }
$t111 = __loadF64($l2 + 24);
$t112 = $l24 + $l10;
$l10 = $t111;
$t113 = (((int)(((\abs(($t112 - $l10))) < (0.05)))) === 0);
if ($t113) { break 1; }
__storeF64($l8 + 744, $l4);
$t114 = __loadF64($l8 + 2440);
__storeF64($l8 + 720, $t114);
__storeF64($l8 + 712, $l4);
$t115 = __loadF64($l8 + 2424);
__storeF64($l8 + 704, $t115);
$l4 = $l10 - $l3;
__storeF64($l8 + 760, $l4);
$t116 = __loadF64($l2 + 16);
__storeF64($l8 + 752, $t116);
$t117 = __loadF64($l2);
__storeF64($l8 + 736, $t117);
__storeF64($l8 + 728, $l4);
__storeI64($l8 + 512, 0);
__storeI64($l8 + 504, 0);
__storeI64($l8 + 496, 0);
F789::run(($l8 + 2320) & 0xFFFFFFFF, $l2, ($l8 + 736) & 0xFFFFFFFF, ($l8 + 704) & 0xFFFFFFFF, 0, 1, ($l8 + 496) & 0xFFFFFFFF, $l34, $l36, $l26);
F861::run($l1, $l2, 1, 0, $l3);
__copy($__bloodpdfEngineM, $l9, $l2, 104);
__storeI328($l0 + 112, 1);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l14, ($l8 + 2320) & 0xFFFFFFFF, 104);
break 16;
} while (false);
$l39 = $l27 + $l25;
$l25 = $l3 - $l38;
$t118 = __loadI32($l2 + 36);
$l15 = $t118;
$t119 = __loadI32($l2 + 32);
$l32 = $t119;
__storeI64($l17, 0);
$t120 = __loadI64($l2 + 40);
$l11 = $t120;
__storeI64($l17 + 8, 0);
$t121 = __loadI64($l2 + 48);
$l20 = $t121;
__storeI64($l17 + 16, 0);
__storeI64($l8 + 2296, 0);
__storeI64($l8 + 2304, 0);
__storeI64($l8 + 2312, 0);
$t122 = $l16 & 1;
if ($t122) { break 10; }
$l22 = __add64($l11, -1);
$t123 = !__ltu64($l11, $l22);
if ($t123) { break 11; }
F38::run(1931096953, 661);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1931096953, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1931096953, 91);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1931096953, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1931096953, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1931096953, 205);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1931096953, 222);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1931096953, 299);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1931096953, 306);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1931096953, 325);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t124 = __loadI64($l1 + 3728);
$t125 = !__ltu64($l13, $t124);
if ($t125) { break 1; }
$t126 = __loadI32($l1 + 3720);
$l12 = ($t126 + (__mul32($l12, 2936))) & 0xFFFFFFFF;
$t127 = __loadI32($l12 + 2816);
$l16 = $t127;
$l31 = ((($l16 > 1)) ? $l16 : 1);
$t128 = __loadI32($l12 + 2812);
$l12 = $t128;
$l21 = ((($l12 > 1)) ? $l12 : 1);
$l12 = ($l32 + 24) & 0xFFFFFFFF;
$l18 = __add64($l11, -1);
$l24 = $l25 + (0.05);
$l13 = 0;
$l4 = $l39;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t129 = ($l11 !== $l13);
if ($t129) { break 1; }
$l13 = $l11;
break 3;
} while (false);
$l16 = (int)(($l18 === $l13));
$t130 = __loadF64($l12);
$l10 = $t130;
$l12 = ($l12 + 104) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
$l4 = $l4 + $l10;
$t131 = (((($l16) ? $l23 : (0.0)) + $l4) <= $l24);
if ($t131) { continue 1; }
break;
}
$l13 = __add64($l13, -1);
} while (false);
do {
$t132 = $l5 & 1;
if ($t132) { break 1; }
$t133 = ((int)(($l13 !== 0))) & (((int)(!__ltu64($l13, $l21))) | ((int)(!__ltu64($l13, $l11))));
if ($t133) { break 1; }
F142::run(0, 0, 0);
F142::run(0, 0, 0);
$t134 = __loadI32($l2 + 32);
$t135 = __loadI64($l2 + 40);
$t136 = __loadI64($l2 + 48);
F142::run($t134, $t135, $t136);
__storeI64($l2 + 48, $l20);
__storeI64($l2 + 40, $l11);
__storeI32($l2 + 36, $l15);
__storeI32($l2 + 32, $l32);
__storeI328($l0, 0);
__copy($__bloodpdfEngineM, $l14, $l2, 104);
__storeI328($l0 + 112, 1);
break 9;
} while (false);
$l22 = (__ltu64(1, $l13)) ? $l13 : 1;
$l18 = __sub64($l11, $l22);
$t137 = __ltu64($l11, $l18);
if ($t137) { break 2; }
do {
$t138 = ($l18 === 0);
if ($t138) { break 1; }
$t139 = !__ltu64($l18, $l31);
if ($t139) { break 1; }
$l18 = __sub64($l31, $l18);
$t140 = !__ltu64($l18, $l13);
if ($t140) { break 1; }
$l13 = __sub64($l22, $l18);
$l22 = (__ltu64($l13, $l21)) ? $l22 : $l13;
} while (false);
do {
$t141 = __ltu64($l22, $l11);
if ($t141) { break 1; }
F142::run(0, 0, 0);
F142::run(0, 0, 0);
$t142 = __loadI32($l2 + 32);
$t143 = __loadI64($l2 + 40);
$t144 = __loadI64($l2 + 48);
F142::run($t142, $t143, $t144);
__storeI64($l2 + 48, $l20);
__storeI64($l2 + 40, $l11);
__storeI32($l2 + 36, $l15);
__storeI32($l2 + 32, $l32);
__copy($__bloodpdfEngineM, $l9, $l2, 104);
__storeI328($l0 + 112, 0);
__storeI328($l0, 1);
break 9;
} while (false);
$l29 = 0;
$l31 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l21 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = __mul32((($l21 & 0xFFFFFFFF)), 104);
$l12 = ($l32 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t145 = ($l11 === $l13);
if ($t145) { break 2; }
__copy($__bloodpdfEngineM, ($l8 + 2192) & 0xFFFFFFFF, $l12, 104);
do {
$t146 = ($l20 !== 0);
if ($t146) { break 1; }
F140::run(($l8 + 2192) & 0xFFFFFFFF);
} while (false);
$l18 = __add64($l13, 1);
do {
$t147 = !__ltu64($l13, $l22);
if ($t147) { break 1; }
do {
$t148 = __ltu64($l31, $l40);
if ($t148) { break 1; }
F68::run(($l8 + 104) & 0xFFFFFFFF, $l41, $l31, $l40, 104, 3862193907);
__storeI64($l8 + 2296, 0);
$t149 = __loadI32($l8 + 104);
$l41 = $t149;
__storeI32($l8 + 2296, $l41);
$t150 = __loadI64($l8 + 112);
$l40 = $t150;
} while (false);
__copy($__bloodpdfEngineM, ($l41 + (__mul32((($l31 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l8 + 2192) & 0xFFFFFFFF, 104);
$l31 = __add64($l31, 1);
$l13 = $l18;
continue 4;
} while (false);
do {
$t151 = __ltu64($l21, $l42);
if ($t151) { break 1; }
F68::run(($l8 + 120) & 0xFFFFFFFF, $l29, $l21, $l42, 104, 3862193907);
$t152 = __loadI32($l8 + 120);
$l29 = $t152;
$t153 = __loadI64($l8 + 128);
$l42 = $t153;
} while (false);
__copy($__bloodpdfEngineM, ($l29 + $l16) & 0xFFFFFFFF, ($l8 + 2192) & 0xFFFFFFFF, 104);
$l12 = ($l12 + 104) & 0xFFFFFFFF;
$l16 = ($l16 + 104) & 0xFFFFFFFF;
$l21 = __add64($l21, 1);
$l13 = $l18;
continue 1;
}
} while (false);
break;
}
$t154 = __loadI64(0 + 437080);
$l13 = $t154;
$l18 = $l13 & 4294967295;
__storeI64(0 + 437080, ((($l18 === 4294967295)) ? 4294967295 : (__add64($l18, 1))) | ($l13 & -4294967296));
__storeI64($l8 + 2304, $l31);
__storeI64($l8 + 2312, $l40);
F142::run($l32, ($l32) ? ((($l20 === 0)) ? $l11 : 0) : $l11, $l20);
__storeI6432(0 + 437080, $l13);
$l13 = __add64($l22, -1);
$t155 = __ltu64($l22, $l13);
if ($t155) { break 3; }
do {
$t156 = __ltu64($l13, $l31);
if ($t156) { break 1; }
F41::run(1931096953, 614);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t157 = ($l21 === 0);
if ($t157) { break 6; }
$l43 = 0.0;
$t158 = __loadF64((($l41 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 8);
$t159 = __loadF64((((($l41 + (__mul32((($l22 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 4294967216) & 0xFFFFFFFF));
$t160 = __loadF64($l2 + 8);
$l4 = ($t158 + $t159) - ($l39 + $t160);
$l24 = $l39 + ((($l4 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0));
$l44 = 0;
$l45 = 0.0;
break 5;
} while (false);
F41::run(1931096953, 434);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1931096953, 536);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1931096953, 618);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t161 = __loadF64($l2 + 8);
$l10 = $t161;
$t162 = __loadF64($l2 + 24);
$t163 = __loadF64((($l32 + (__mul32((($l22 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 8);
$t164 = __loadF64((((($l32 + (__mul32((($l11 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 4294967216) & 0xFFFFFFFF));
$l4 = (($l10 + $t162) - $l37) - ($t163 + $t164);
$l45 = (($l4 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0);
$l46 = $l23 + $l45;
$l30 = ($l7 + 1) & 0xFFFFFFFF;
$l47 = ($l1 + 4056) & 0xFFFFFFFF;
$l48 = $l25 + (0.05);
$l27 = $l39 + $l10;
$l49 = ((($l8 + 1649) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l50 = ((($l8 + 201) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l33 = ($l8 + 1873) & 0xFFFFFFFF;
$l28 = ((($l8 + 1760) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF;
$l19 = (($l8 + 1760) & 0xFFFFFFFF) | 1;
$l43 = 0.0;
$l44 = 0;
$l51 = 0;
$l31 = 0;
$l29 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l21 = 0;
$l18 = 0;
$l16 = 0;
$l24 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = $l5 & ((int)(($l31 === 0)));
$l12 = ($l32 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t165 = ($l11 === $l13);
if ($t165) { break 5; }
__copy($__bloodpdfEngineM, ($l8 + 1984) & 0xFFFFFFFF, $l12, 104);
do {
$t166 = ($l20 !== 0);
if ($t166) { break 1; }
F140::run(($l8 + 1984) & 0xFFFFFFFF);
} while (false);
$l18 = __add64($l13, 1);
__copy($__bloodpdfEngineM, ($l8 + 2088) & 0xFFFFFFFF, ($l8 + 1984) & 0xFFFFFFFF, 104);
do {
$t167 = (($l16 & 1) === 0);
if ($t167) { break 1; }
$l12 = ($l8 + 1984) & 0xFFFFFFFF;
$t168 = __ltu64($l21, $l42);
if ($t168) { break 5; }
break 4;
} while (false);
do {
$l10 = (($l22 === $l13)) ? $l46 : (0.0);
$t169 = __loadF64($l8 + 2112);
$l52 = $t169;
$t170 = __loadF64($l8 + 2096);
$l53 = $t170;
$l54 = $l53 - $l27;
$l4 = $l24 + $l54;
$l23 = $l52 + $l4;
$t171 = (((int)((($l10 + $l23) <= $l48))) === 0);
if ($t171) { break 1; }
do {
$t172 = __loadF64($l2 + 8);
$l4 = ($l54 + ($l24 + $t172)) - $l53;
$t173 = (((int)(((\abs($l4)) > (0.001)))) === 0);
if ($t173) { break 1; }
F360::run(($l8 + 2088) & 0xFFFFFFFF, 0.0, $l4, $l47, $l26);
} while (false);
do {
$t174 = __ltu64($l31, $l40);
if ($t174) { break 1; }
F68::run(($l8 + 184) & 0xFFFFFFFF, $l41, $l31, $l40, 104, 3862193907);
__storeI64($l8 + 2296, 0);
$t175 = __loadI32($l8 + 184);
$l41 = $t175;
__storeI32($l8 + 2296, $l41);
$t176 = __loadI64($l8 + 192);
$l51 = $t176;
$l40 = $l51;
} while (false);
__copy($__bloodpdfEngineM, ($l41 + (__mul32((($l31 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l8 + 2088) & 0xFFFFFFFF, 104);
$l31 = __add64($l31, 1);
break 7;
} while (false);
do {
$l23 = $l25 - $l4;
$t177 = ((int)(($l23 > (0.5)))) | $l7;
if ($t177) { break 1; }
$l12 = ($l8 + 2088) & 0xFFFFFFFF;
$t178 = !__ltu64($l21, $l42);
if ($t178) { break 4; }
break 5;
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 312) & 0xFFFFFFFF, ($l8 + 1984) & 0xFFFFFFFF, 104);
F859::run(($l8 + 1760) & 0xFFFFFFFF, $l1, ($l8 + 312) & 0xFFFFFFFF, $l23, $l10, $l7, $l6 | ((int)(__ltu64($l18, $l11))), $l30);
$t179 = __loadI328U($l8 + 1760);
$l16 = $t179;
__copy($__bloodpdfEngineM, ($l8 + 201) & 0xFFFFFFFF, $l19, 111);
__fill($__bloodpdfEngineM, ($l8 + 1760) & 0xFFFFFFFF, 0, 112);
$t180 = __loadI328U($l8 + 1872);
$l15 = $t180;
__copy($__bloodpdfEngineM, ($l8 + 1649) & 0xFFFFFFFF, $l33, 111);
__fill($__bloodpdfEngineM, $l28, 0, 112);
do {
$t181 = $l16;
if ($t181) { break 1; }
$l12 = ($l12 + 104) & 0xFFFFFFFF;
$l16 = 0;
$l13 = $l18;
$t182 = $l15 & 255;
if ($t182) { break 3; }
continue 2;
} while (false);
break;
}
__copy($__bloodpdfEngineM, ($l8 + 1544) & 0xFFFFFFFF, $l50, 104);
do {
$t183 = __loadF64($l2 + 8);
$t184 = __loadF64($l8 + 1552);
$l10 = ($l54 + ($l24 + $t183)) - $t184;
$t185 = (((int)(((\abs($l10)) > (0.001)))) === 0);
if ($t185) { break 1; }
F360::run(($l8 + 1544) & 0xFFFFFFFF, 0.0, $l10, $l47, $l26);
} while (false);
$t186 = __loadF64($l8 + 1568);
$l10 = $t186;
do {
$t187 = __ltu64($l31, $l40);
if ($t187) { break 1; }
F68::run(($l8 + 168) & 0xFFFFFFFF, $l41, $l31, $l40, 104, 3862193907);
__storeI64($l8 + 2296, 0);
$t188 = __loadI32($l8 + 168);
$l41 = $t188;
__storeI32($l8 + 2296, $l41);
$t189 = __loadI64($l8 + 176);
$l51 = $t189;
$l40 = $l51;
} while (false);
$l23 = $l4 + $l10;
__copy($__bloodpdfEngineM, ($l41 + (__mul32((($l31 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l8 + 1544) & 0xFFFFFFFF, 104);
$l31 = __add64($l31, 1);
$t190 = (($l15 & 255) === 0);
if ($t190) { break 5; }
__copy($__bloodpdfEngineM, ($l8 + 1440) & 0xFFFFFFFF, $l49, 104);
do {
$t191 = __ltu64($l21, $l42);
if ($t191) { break 1; }
F68::run(($l8 + 152) & 0xFFFFFFFF, $l29, $l21, $l42, 104, 3862193907);
$t192 = __loadI32($l8 + 152);
$l29 = $t192;
$t193 = __loadI64($l8 + 160);
$l42 = $t193;
} while (false);
$l43 = $l53 + $l52;
__copy($__bloodpdfEngineM, ($l29 + (__mul32((($l21 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l8 + 1440) & 0xFFFFFFFF, 104);
$l21 = __add64($l21, 1);
$l44 = 1;
$l16 = 1;
$l24 = $l23;
continue 7;
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 1336) & 0xFFFFFFFF, $l49, 104);
$l12 = ($l8 + 1336) & 0xFFFFFFFF;
$t194 = __ltu64($l21, $l42);
if ($t194) { break 2; }
} while (false);
F68::run(($l8 + 136) & 0xFFFFFFFF, $l29, $l21, $l42, 104, 3862193907);
$t195 = __loadI32($l8 + 136);
$l29 = $t195;
$t196 = __loadI64($l8 + 144);
$l42 = $t196;
} while (false);
__copy($__bloodpdfEngineM, ($l29 + (__mul32((($l21 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, $l12, 104);
$l21 = __add64($l21, 1);
$l16 = 1;
continue 4;
} while (false);
$t197 = __loadI64(0 + 437080);
$l13 = $t197;
$l18 = $l13 & 4294967295;
__storeI64(0 + 437080, ((($l18 === 4294967295)) ? 4294967295 : (__add64($l18, 1))) | ($l13 & -4294967296));
__storeI64($l8 + 2312, $l51);
__storeI64($l8 + 2304, $l31);
F142::run($l32, ($l32) ? ((($l20 === 0)) ? $l11 : 0) : $l11, $l20);
__storeI6432(0 + 437080, $l13);
$t198 = ($l21 === 0);
if ($t198) { break 5; }
$t199 = ($l31 !== 0);
if ($t199) { break 4; }
F142::run($l41, 0, $l51);
$t200 = __loadI32($l2 + 32);
$t201 = __loadI64($l2 + 40);
$t202 = __loadI64($l2 + 48);
F142::run($t200, $t201, $t202);
__storeI64($l2 + 48, $l42);
__storeI64($l2 + 40, $l21);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, $l29);
__storeI328($l0, 0);
__copy($__bloodpdfEngineM, $l14, $l2, 104);
__storeI328($l0 + 112, 1);
break 7;
} while (false);
$l27 = $l53 + $l52;
$l16 = 0;
$l13 = $l18;
$l24 = $l23;
continue 1;
}
break;
}
} while (false);
do {
do {
do {
do {
$t203 = __loadI328U($l2 + 102);
$t204 = ($t203 !== 6);
if ($t204) { break 1; }
$t205 = $l5 & 1;
if ($t205) { break 1; }
$l12 = ($l41 + 102) & 0xFFFFFFFF;
$l13 = -1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = __add64($l13, 1);
$t206 = ($l31 === $l13);
if ($t206) { break 2; }
$t207 = __loadI328U($l12);
$l16 = $t207;
$l12 = ($l12 + 104) & 0xFFFFFFFF;
$t208 = ($l16 + 4294967288) & 0xFFFFFFFF;
if ($t208 === 0) { break 3; } elseif ($t208 === 1) { continue 1; } elseif ($t208 === 2) { break 3; } else { continue 1; }
}
} while (false);
$l9 = 0;
F138::run(($l8 + 80) & 0xFFFFFFFF, 0, 0, 0, 104, __add64($l21, $l31), 0, 3862193907);
$t209 = __loadI32($l8 + 80);
$l1 = $t209;
$t210 = __loadI64($l8 + 96);
$l11 = $t210;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t211 = ($l31 === $l13);
if ($t211) { break 2; }
__copy($__bloodpdfEngineM, ($l8 + 1232) & 0xFFFFFFFF, ($l41 + $l9) & 0xFFFFFFFF, 104);
do {
$t212 = ($l40 !== 0);
if ($t212) { break 1; }
F140::run(($l8 + 1232) & 0xFFFFFFFF);
} while (false);
do {
$t213 = __ltu64($l13, $l11);
if ($t213) { break 1; }
$t214 = ($l13 === -1);
if ($t214) { break 5; }
F68::run(($l8 + 64) & 0xFFFFFFFF, $l1, $l13, $l11, 104, 3862193907);
$t215 = __loadI32($l8 + 64);
$l1 = $t215;
$t216 = __loadI64($l8 + 72);
$l11 = $t216;
} while (false);
__copy($__bloodpdfEngineM, ($l1 + $l9) & 0xFFFFFFFF, ($l8 + 1232) & 0xFFFFFFFF, 104);
$l13 = __add64($l13, 1);
$l9 = ($l9 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l9 = 0;
$t217 = __loadI64(0 + 437080);
$l13 = $t217;
$l18 = $l13 & 4294967295;
__storeI64(0 + 437080, ((($l18 === 4294967295)) ? 4294967295 : (__add64($l18, 1))) | ($l13 & -4294967296));
F142::run($l41, ($l41) ? ((($l40 === 0)) ? $l31 : 0) : $l31, $l40);
__storeI6432(0 + 437080, $l13);
$l12 = __mul32((($l31 & 0xFFFFFFFF)), 104);
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = __add64($l31, $l13);
$t218 = ($l21 === $l13);
if ($t218) { break 2; }
__copy($__bloodpdfEngineM, ($l8 + 1128) & 0xFFFFFFFF, ($l29 + $l9) & 0xFFFFFFFF, 104);
do {
$t219 = ($l42 !== 0);
if ($t219) { break 1; }
F140::run(($l8 + 1128) & 0xFFFFFFFF);
} while (false);
do {
$t220 = __ltu64($l18, $l11);
if ($t220) { break 1; }
$t221 = ((__add64($l18, 1)) === 0);
if ($t221) { break 6; }
F68::run(($l8 + 48) & 0xFFFFFFFF, $l1, $l18, $l11, 104, 3862193907);
$t222 = __loadI32($l8 + 48);
$l1 = $t222;
$t223 = __loadI64($l8 + 56);
$l11 = $t223;
} while (false);
__copy($__bloodpdfEngineM, ((($l1 + $l12) & 0xFFFFFFFF) + $l9) & 0xFFFFFFFF, ($l8 + 1128) & 0xFFFFFFFF, 104);
$l13 = __add64($l13, 1);
$l9 = ($l9 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t224 = __loadI64(0 + 437080);
$l13 = $t224;
$l20 = $l13 & 4294967295;
__storeI64(0 + 437080, ((($l20 === 4294967295)) ? 4294967295 : (__add64($l20, 1))) | ($l13 & -4294967296));
F142::run($l29, ($l29) ? ((($l42 === 0)) ? $l21 : 0) : $l21, $l42);
__storeI6432(0 + 437080, $l13);
$t225 = __loadI32($l2 + 32);
$t226 = __loadI64($l2 + 40);
$t227 = __loadI64($l2 + 48);
F142::run($t225, $t226, $t227);
__storeI64($l2 + 48, $l11);
__storeI64($l2 + 40, $l18);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, $l1);
__storeI328($l0, 0);
__copy($__bloodpdfEngineM, $l14, $l2, 104);
__storeI328($l0 + 112, 1);
break 7;
} while (false);
do {
$t228 = ($l35 === 0);
if ($t228) { break 1; }
$t229 = F55::run($l37 + $l24, $l3);
$l24 = $t229;
} while (false);
$t230 = __loadF64($l8 + 2440);
$l25 = $t230;
__storeF64($l8 + 1080, $l25);
$t231 = __loadF64($l8 + 2424);
$l27 = $t231;
__storeF64($l8 + 1064, $l27);
$t232 = __loadF64($l2 + 16);
__storeF64($l8 + 1112, $t232);
$t233 = __loadF64($l2 + 8);
$l3 = $t233;
__storeF64($l8 + 1104, $l3);
$t234 = __loadF64($l2);
__storeF64($l8 + 1096, $t234);
__storeF64($l8 + 1072, $l39 + $l3);
__storeF64($l8 + 1120, $l24);
$l3 = ($l24 - $l39) - $l38;
__storeF64($l8 + 1088, (($l3 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l3))[1]) & 9223372036854775807))) ? (0.0) : $l3) : (0.0));
F789::run(($l8 + 960) & 0xFFFFFFFF, $l2, ($l8 + 1096) & 0xFFFFFFFF, ($l8 + 1064) & 0xFFFFFFFF, 1, 0, ($l8 + 2296) & 0xFFFFFFFF, $l34, $l36, $l26);
$t235 = __loadI32($l2 + 96);
__storeI32($l8 + 1056, $t235);
$t236 = __loadI3216U($l2 + 100);
__storeI3216($l8 + 1060, $t236);
do {
$t237 = __loadI32($l2 + 92);
$l12 = $t237;
$t238 = ($l12 === 4294967295);
if ($t238) { break 1; }
$t239 = __loadI64($l1 + 4736);
$l13 = $t239;
$t240 = !__ltu64($l12, $l13);
if ($t240) { break 1; }
$t241 = __loadI32($l26);
$l16 = $t241;
$t242 = __loadI64((((($l16 + (__mul32($l12, 672))) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF));
$t243 = ($t242 === 0);
if ($t243) { break 1; }
do {
$t244 = __loadI64($l1 + 4744);
$t245 = ($t244 !== 0);
if ($t245) { break 1; }
__storeI64($l8 + 3136, 0);
__storeI64($l8 + 3152, 0);
__storeI64($l8 + 3144, $l13);
__storeI32($l8 + 3136, $l16);
F255::run(($l8 + 3136) & 0xFFFFFFFF, $l13, $l13, 3862193907);
$t246 = __loadI32($l8 + 3136);
$l16 = $t246;
__storeI32($l26, $l16);
$t247 = __loadI64($l8 + 3144);
__storeI64($l26 + 8, $t247);
$t248 = __loadI64($l8 + 3152);
__storeI64($l26 + 16, $t248);
} while (false);
$l12 = ($l16 + (__mul32($l12, 672))) & 0xFFFFFFFF;
$t249 = __loadI64($l12 + 240);
$l13 = $t249;
__storeI64($l12 + 240, 0);
$t250 = __loadI64($l12 + 248);
$l11 = $t250;
__storeI64($l12 + 248, 0);
$t251 = __loadI64($l12 + 256);
$l18 = $t251;
__storeI64($l12 + 256, 0);
__storeI64($l8 + 952, $l18);
__storeI64($l8 + 944, $l11);
__storeI64($l8 + 936, $l13);
$t252 = F254::run(($l8 + 960) & 0xFFFFFFFF, $l26);
$l13 = $t252;
$t253 = __loadI64($l1 + 4736);
$l11 = $t253;
$t254 = !__ltu64($l13, $l11);
if ($t254) { break 4; }
$t255 = __loadI32($l1 + 4728);
$l12 = $t255;
do {
$t256 = __loadI64($l1 + 4744);
$t257 = ($t256 !== 0);
if ($t257) { break 1; }
__storeI64($l8 + 3112, 0);
__storeI64($l8 + 3128, 0);
__storeI64($l8 + 3120, $l11);
__storeI32($l8 + 3112, $l12);
F255::run(($l8 + 3112) & 0xFFFFFFFF, $l11, $l11, 3862193907);
$t258 = __loadI32($l8 + 3112);
$l12 = $t258;
__storeI32($l26, $l12);
$t259 = __loadI64($l8 + 3120);
__storeI64($l26 + 8, $t259);
$t260 = __loadI64($l8 + 3128);
__storeI64($l26 + 16, $t260);
} while (false);
$l12 = ($l12 + (__mul32((($l13 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF;
$t261 = __loadI32($l12 + 240);
$t262 = __loadI64($l12 + 248);
$t263 = __loadI64($l12 + 256);
F420::run($t261, $t262, $t263);
$t264 = __loadI64($l8 + 952);
__storeI64($l12 + 256, $t264);
$t265 = __loadI64($l8 + 944);
__storeI64($l12 + 248, $t265);
$t266 = __loadI64($l8 + 936);
__storeI64($l12 + 240, $t266);
} while (false);
$l24 = ($l35) ? $l39 : (0.0);
$t267 = __loadF64($l2 + 8);
$l23 = $l24 + $t267;
$t268 = __loadF64($l29 + 8);
$l10 = $l23 - $t268;
$l4 = $l10;
do {
$t269 = (($l44 & 1) === 0);
if ($t269) { break 1; }
$t270 = __loadF64($l29 + 24);
$l4 = ($l23 + $t270) - $l43;
} while (false);
$l12 = ($l1 + 4056) & 0xFFFFFFFF;
$l13 = 0;
$l1 = $l29;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t271 = ($l21 === $l13);
if ($t271) { break 2; }
do {
$l3 = (($l13 === 0)) ? $l10 : $l4;
$t272 = (((int)(((\abs($l3)) > (0.001)))) === 0);
if ($t272) { break 1; }
F360::run($l1, 0.0, $l3, $l12, $l26);
} while (false);
$l13 = __add64($l13, 1);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l1 = ($l29 + (__mul32((($l21 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t273 = __loadF64((($l1 + 4294967216) & 0xFFFFFFFF));
$l3 = $t273;
$t274 = __loadF64((($l1 + 4294967200) & 0xFFFFFFFF));
$l4 = $t274;
$t275 = __loadF64($l2 + 16);
__storeF64($l8 + 920, $t275);
$t276 = __loadF64($l2 + 8);
__storeF64($l8 + 912, $t276);
$t277 = __loadF64($l2);
__storeF64($l8 + 904, $t277);
__storeF64($l8 + 888, $l25);
__storeF64($l8 + 872, $l27);
__storeF64($l8 + 880, $l23);
$l3 = ($l4 + $l3) - $l23;
$l3 = $l45 + ((($l3 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l3))[1]) & 9223372036854775807))) ? (0.0) : $l3) : (0.0));
__storeF64($l8 + 896, $l3);
__storeF64($l8 + 928, $l37 + ($l24 + $l3));
__storeI64($l8 + 512, $l42);
__storeI64($l8 + 504, $l21);
__storeI32($l8 + 500, 0);
__storeI32($l8 + 496, $l29);
F789::run(($l8 + 768) & 0xFFFFFFFF, $l2, ($l8 + 904) & 0xFFFFFFFF, ($l8 + 872) & 0xFFFFFFFF, 0, 1, ($l8 + 496) & 0xFFFFFFFF, $l34, $l36, $l26);
__copy($__bloodpdfEngineM, $l9, ($l8 + 960) & 0xFFFFFFFF, 104);
__storeI328($l0 + 112, 1);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l14, ($l8 + 768) & 0xFFFFFFFF, 104);
$t278 = __loadI32($l2 + 32);
$t279 = __loadI64($l2 + 40);
$t280 = __loadI64($l2 + 48);
F141::run($t278, $t279, $t280);
break 6;
} while (false);
F44::run(1931096953, 965);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1931096953, 970);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1931096953, 1084);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F142::run($l29, 0, $l42);
$t281 = __loadI32($l2 + 32);
$t282 = __loadI64($l2 + 40);
$t283 = __loadI64($l2 + 48);
F142::run($t281, $t282, $t283);
$t284 = __loadI64($l8 + 2312);
__storeI64($l17 + 16, $t284);
$t285 = __loadI64($l8 + 2304);
__storeI64($l17 + 8, $t285);
$t286 = __loadI64($l8 + 2296);
__storeI64($l17, $t286);
__copy($__bloodpdfEngineM, $l9, $l2, 104);
__storeI328($l0 + 112, 0);
__storeI328($l0, 1);
break 2;
} while (false);
__storeI328($l0, 0);
__copy($__bloodpdfEngineM, $l14, $l2, 104);
__storeI328($l0 + 112, 1);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 3184) & 0xFFFFFFFF;
}
}
