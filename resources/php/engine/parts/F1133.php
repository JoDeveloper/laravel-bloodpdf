<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1133 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l26 = 0.0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0;
$l38 = 0;
$l39 = 0.0;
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
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l73 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0.0;
$l77 = 0.0;
$l78 = 0.0;
$l14 = ($__bloodpdfEngineG0 - 1680) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
$t0 = __loadI328U($l3 + 2869);
$l15 = ($l3 + 2208) & 0xFFFFFFFF;
F1477::run(($l14 + 472) & 0xFFFFFFFF, $l2, $t0, $l15, $l13);
$t1 = __loadI64($l14 + 488);
$l16 = $t1;
__storeI64($l14 + 928, $l16);
$t2 = __loadI64($l14 + 480);
$l17 = $t2;
__storeI64($l14 + 920, $l17);
$t3 = __loadI64($l14 + 472);
__storeI64($l14 + 912, $t3);
do {
do {
do {
do {
do {
$t4 = __loadI328U($l3 + 2871);
$l18 = $t4;
$t5 = ($l18 > 5);
if ($t5) { break 1; }
$t6 = ((((1 << ($l18 & 31)) & 0xFFFFFFFF) & 44) === 0);
if ($t6) { break 1; }
do {
$t7 = (((int)((((($l16 < -6917529027641081856)) ? ((__shru64($l16, 56)) & 31) : $l17) === 0))) === 0);
if ($t7) { break 1; }
$l17 = 0;
$l13 = 0;
$l2 = 309776;
$l16 = 0;
break 4;
} while (false);
do {
$t8 = ($l18 > 5);
if ($t8) { break 1; }
$t9 = ((((1 << ($l18 & 31)) & 0xFFFFFFFF) & 44) === 0);
if ($t9) { break 1; }
__storeI64($l14 + 1552, 0);
__storeI64($l14 + 1544, 1);
__storeI32($l14 + 1540, 0);
__storeI32($l14 + 1536, 306683);
do {
$t10 = F210::run(($l14 + 912) & 0xFFFFFFFF, ($l14 + 1536) & 0xFFFFFFFF);
$t11 = $t10 & 1;
if ($t11) { break 1; }
$t12 = __loadI64($l14 + 928);
$l16 = $t12;
__storeI64($l14 + 1248, $l16);
$t13 = __loadI64($l14 + 920);
__storeI64($l14 + 1240, $t13);
$t14 = __loadI64($l14 + 912);
__storeI64($l14 + 1232, $t14);
do {
do {
$t15 = ($l16 > 0);
if ($t15) { break 1; }
$t16 = ($l16 !== -5764607523034234880);
if ($t16) { break 2; }
} while (false);
F179::run(($l14 + 1232) & 0xFFFFFFFF);
$t17 = __loadI64($l14 + 1248);
$l16 = $t17;
} while (false);
$t18 = __loadI64($l14 + 1240);
$l17 = $t18;
$t19 = __loadI32($l14 + 1236);
$l13 = $t19;
$t20 = __loadI32($l14 + 1232);
$l2 = $t20;
break 5;
} while (false);
$t21 = __loadI64($l14 + 928);
$l16 = $t21;
$t22 = __loadI64($l14 + 920);
$l13 = (int)(($l16 < -6917529027641081856));
$l16 = ($l13) ? ((__shru64($l16, 56)) & 31) : $t22;
F520::run(($l14 + 1008) & 0xFFFFFFFF, $l16);
$t23 = __loadI32($l14 + 912);
$l13 = ($l13) ? (($l14 + 912) & 0xFFFFFFFF) : $t23;
do {
$t24 = ($l16 !== 0);
if ($t24) { break 1; }
__storeI64($l14 + 1240, 0);
__storeI32($l14 + 1232, $l13);
__storeI64($l14 + 1248, 0);
break 4;
} while (false);
do {
$t25 = __loadI328S($l13);
$t26 = (__s32($t25) < __s32(4294967232));
if ($t26) { break 1; }
__storeI64($l14 + 1248, 0);
__storeI64($l14 + 1240, $l16);
__storeI32($l14 + 1232, $l13);
break 4;
} while (false);
F46::run(1936762861, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1227::run(($l14 + 424) & 0xFFFFFFFF, ($l14 + 912) & 0xFFFFFFFF, $l18, 8.0);
$t27 = __loadI64($l14 + 440);
$l16 = $t27;
$t28 = __loadI64($l14 + 432);
$l17 = $t28;
$t29 = __loadI32($l14 + 428);
$l13 = $t29;
$t30 = __loadI32($l14 + 424);
$l2 = $t30;
break 3;
} while (false);
$t31 = __loadF64($l3 + 2672);
F1227::run(($l14 + 400) & 0xFFFFFFFF, ($l14 + 912) & 0xFFFFFFFF, $l18, $t31);
$l19 = 0;
$t32 = __loadI64($l14 + 416);
$l16 = $t32;
$t33 = __loadI64($l14 + 408);
$l17 = $t33;
$t34 = __loadI32($l14 + 404);
$l13 = $t34;
$t35 = __loadI32($l14 + 400);
$l2 = $t35;
$t36 = __loadI64($l14 + 928);
$t37 = ($t36 < 1);
if ($t37) { break 4; }
break 3;
} while (false);
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t38 = F112::run(($l14 + 1232) & 0xFFFFFFFF);
$l2 = $t38;
$t39 = ($l2 + 4294967286) & 0xFFFFFFFF;
if ($t39 === 0) { break 4; } elseif ($t39 === 1) { break 3; } elseif ($t39 === 2) { break 3; } elseif ($t39 === 3) { break 1; } else { break 2; }
} while (false);
F88::run(($l14 + 1008) & 0xFFFFFFFF, 10);
$l13 = 1;
continue 4;
} while (false);
$t40 = ($l2 === 1114112);
if ($t40) { break 4; }
} while (false);
F1299::run(($l14 + 1008) & 0xFFFFFFFF, $l2);
$l13 = 0;
continue 2;
} while (false);
$l2 = $l13 & 1;
$l13 = 0;
$t41 = $l2;
if ($t41) { continue 1; }
F88::run(($l14 + 1008) & 0xFFFFFFFF, 10);
$l13 = 0;
continue 1;
}
} while (false);
F567::run(($l14 + 448) & 0xFFFFFFFF, ($l14 + 1008) & 0xFFFFFFFF);
$t42 = __loadI64($l14 + 464);
$l16 = $t42;
$t43 = __loadI64($l14 + 456);
$l17 = $t43;
$t44 = __loadI32($l14 + 452);
$l13 = $t44;
$t45 = __loadI32($l14 + 448);
$l2 = $t45;
} while (false);
$l19 = 1;
$t46 = __loadI64($l14 + 928);
$t47 = ($t46 < 1);
if ($t47) { break 2; }
} while (false);
F61::run(($l14 + 912) & 0xFFFFFFFF);
} while (false);
__storeI32($l14 + 888, $l2);
__storeI32($l14 + 892, $l13);
__storeI64($l14 + 896, $l17);
__storeI64($l14 + 904, $l16);
do {
do {
$t48 = (((($l16 < -6917529027641081856)) ? ((__shru64($l16, 56)) & 31) : $l17) !== 0);
if ($t48) { break 1; }
$t49 = ($l16 < 1);
if ($t49) { break 2; }
F61::run(($l14 + 888) & 0xFFFFFFFF);
break 2;
} while (false);
$t50 = __loadI32($l3 + 1848);
$l13 = $t50;
$t51 = __loadI64((($l3 + 1856) & 0xFFFFFFFF));
$l16 = $t51;
$t52 = __loadI3216U($l3 + 2828);
$l20 = $t52;
$t53 = __loadI328U($l3 + 2865);
$l21 = $t53;
$t54 = __loadF64($l3 + 2784);
$t55 = F158::run($l1, $l13, $l16, $l20, $l21, $t54);
$l22 = $t55;
$t56 = __loadF64($l3 + 2632);
$l23 = $t56;
$t57 = F235::run($l1, $l22, $l23);
$l24 = $t57;
$t58 = F236::run($l1, $l22, $l23);
$l25 = $t58;
$t59 = F159::run($l1, $l22, $l3);
$l26 = $t59;
$t60 = F1146::run($l1, $l22, $l13, $l16, $l20, $l21, 32);
$l27 = $t60;
$l28 = $l23;
do {
$t61 = __loadI328U($l3 + 2915);
$t62 = ($t61 !== 2);
if ($t62) { break 1; }
$l28 = 0.0;
$t63 = ($l23 <= (0.0));
if ($t63) { break 1; }
$l28 = (\floor(((($l23 * (1.3333333333333333)) * (0.7)) + (0.5)))) * (0.75);
} while (false);
__storeI64($l14 + 664, 0);
__storeI64($l14 + 656, 1);
__storeI32($l14 + 652, 0);
__storeI32($l14 + 648, 306681);
$t64 = __loadF64($l3 + 2648);
$l29 = $t64;
$t65 = __loadI328U($l3 + 2916);
$l30 = $t65;
$t66 = F160::run($l1, $l27, ($l14 + 648) & 0xFFFFFFFF, $l28, $l29, $l30);
$l31 = $t66;
$t67 = __loadF64($l3 + 2656);
$l32 = $t67;
F1719::run(($l14 + 816) & 0xFFFFFFFF, $l1, $l22, $l3);
do {
$t68 = (($l8 & 1) === 0);
if ($t68) { break 1; }
__storeI64($l14 + 816, 0);
__storeI328($l14 + 875, 0);
__storeI64($l14 + 824, 0);
__storeI328($l14 + 832, 0);
} while (false);
$l13 = (int)(($l18 === 4));
__copy($__bloodpdfEngineM, ($l14 + 744) & 0xFFFFFFFF, ($l14 + 816) & 0xFFFFFFFF, 72);
__storeF64($l14 + 768, $l28);
$t69 = F268::run($l3);
$l2 = $t69 & 1;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
do {
$l37 = $l7 & 1;
$t70 = ($l37 === 0);
if ($t70) { break 1; }
$t71 = F934::run(($l3 + 1632) & 0xFFFFFFFF, 0.0);
$t72 = __loadF64($l3 + 2568);
$t73 = __loadI328U((($l3 + 2580) & 0xFFFFFFFF));
$t74 = F944::run($t72, $t73);
$l34 = $t71 + $t74;
$t75 = F934::run(($l3 + 1584) & 0xFFFFFFFF, 0.0);
$t76 = __loadF64($l3 + 2536);
$t77 = __loadI328U((($l3 + 2548) & 0xFFFFFFFF));
$t78 = F944::run($t76, $t77);
$l35 = $t75 + $t78;
$t79 = F934::run(($l3 + 1560) & 0xFFFFFFFF, 0.0);
$t80 = __loadF64($l3 + 2520);
$t81 = __loadI328U((($l3 + 2532) & 0xFFFFFFFF));
$t82 = F944::run($t80, $t81);
$l33 = $t79 + $t82;
$t83 = F934::run(($l3 + 1608) & 0xFFFFFFFF, 0.0);
$t84 = __loadF64($l3 + 2552);
$t85 = __loadI328U((($l3 + 2564) & 0xFFFFFFFF));
$t86 = F944::run($t84, $t85);
$l36 = $t83 + $t86;
} while (false);
$l38 = ($l14 + 1240) & 0xFFFFFFFF;
$l8 = $l19 | $l13;
$l28 = -$l25;
$l39 = $l31 + $l32;
$l40 = ($l37) ? $l4 : 4294967295;
$l41 = ($l2) ? $l4 : 4294967295;
$t87 = __loadI64($l14 + 904);
$l16 = $t87;
$t88 = __loadI64($l14 + 896);
$l17 = (($l16 < -6917529027641081856)) ? ((__shru64($l16, 56)) & 31) : $t88;
$l42 = $l7 & 1;
$l43 = ($l14 + 1488) & 0xFFFFFFFF;
$l44 = ($l14 + 1456) & 0xFFFFFFFF;
$l45 = ((($l14 + 1232) & 0xFFFFFFFF) + 128) & 0xFFFFFFFF;
$l46 = ($l14 + 1312) & 0xFFFFFFFF;
$l47 = ((($l14 + 1536) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l48 = ((($l14 + 1232) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t89 = __loadI64($l0 + 8);
$l49 = $t89;
$l50 = (int)(($l18 === 5));
$l51 = ($l3 + 1856) & 0xFFFFFFFF;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t90 = !__ltu64($l16, $l17);
if ($t90) { break 1; }
$t91 = __loadI32($l14 + 888);
$t92 = __loadI64($l14 + 904);
$l52 = $t92;
$l4 = (int)(($l52 < -6917529027641081856));
$l18 = ($l4) ? (($l14 + 888) & 0xFFFFFFFF) : $t91;
$l37 = ($l16 & 0xFFFFFFFF);
$l13 = ($l18 + $l37) & 0xFFFFFFFF;
$t93 = __loadI328U($l13);
$l2 = $t93;
$t94 = (($l8 & ((int)(($l2 === 10)))) === 0);
if ($t94) { break 2; }
__storeI328($l14 + 1232, 4);
F1141::run($l0, ($l14 + 1232) & 0xFFFFFFFF, ($l14 + 816) & 0xFFFFFFFF, $l22, 0.0, $l24, $l28, $l26, $l6);
$l16 = __add64($l16, 1);
continue 8;
} while (false);
do {
$t95 = __loadI64($l14 + 904);
$t96 = ($t95 < 1);
if ($t96) { break 1; }
F61::run(($l14 + 888) & 0xFFFFFFFF);
} while (false);
$t97 = ($l5 === 0);
if ($t97) { break 2; }
$t98 = __loadI64($l0 + 8);
$l16 = $t98;
do {
$t99 = __loadI64($l0 + 16);
$t100 = ($t99 !== 0);
if ($t100) { break 1; }
$t101 = !__ltu64($l49, $l16);
if ($t101) { break 3; }
__storeI64($l14 + 984, 0);
__storeI64($l14 + 1000, 0);
__storeI64($l14 + 992, $l16);
$t102 = __loadI32($l0);
__storeI32($l14 + 984, $t102);
F1137::run(($l14 + 984) & 0xFFFFFFFF, $l16, $l16, 1901842959);
$t103 = __loadI32($l14 + 984);
__storeI32($l0, $t103);
$t104 = __loadI64($l14 + 992);
__storeI64($l0 + 8, $t104);
$t105 = __loadI64($l14 + 1000);
__storeI64($l0 + 16, $t105);
} while (false);
$l17 = __sub64($l16, $l49);
$l16 = (__ltu64($l16, $l17)) ? 0 : $l17;
$t106 = __loadI32($l0);
$l13 = ((((__mul32((($l49 & 0xFFFFFFFF)), 304)) + $t106) & 0xFFFFFFFF) + 284) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t107 = ($l16 === 0);
if ($t107) { break 3; }
__storeI32($l13, $l5);
$l16 = __add64($l16, -1);
$l13 = ($l13 + 304) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t108 = ($l19 ^ 1) | ((int)(($l2 !== 9)));
if ($t108) { break 1; }
$t109 = __loadF64($l3 + 2672);
$l25 = $t109;
$t110 = __loadI328U($l3 + 2873);
__storeI328($l14 + 1248, $t110);
__storeF64($l14 + 1240, $l25);
__storeI328($l14 + 1232, 2);
F1473::run($l0, ($l14 + 1232) & 0xFFFFFFFF, ($l14 + 816) & 0xFFFFFFFF, $l40, $l41, $l27, 0.0, $l24, $l28, $l26, $l9, $l10, $l11, $l12, $l6, $l7, $l33, $l36);
$l16 = __add64($l16, 1);
continue 7;
} while (false);
$t111 = ($l2 === 9);
if ($t111) { break 3; }
$t112 = ($l2 === 32);
if ($t112) { break 3; }
$l2 = 1;
$l53 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l37 = 0;
$t113 = !__ltu64($l53, $l17);
if ($t113) { break 5; }
$t114 = __loadI32($l14 + 888);
$t115 = __loadI64($l14 + 904);
$l18 = (($t115 < -6917529027641081856)) ? (($l14 + 888) & 0xFFFFFFFF) : $t114;
$t116 = __loadI328U((($l18 + (($l53 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l13 = $t116;
$t117 = ($l13 === 9);
if ($t117) { break 5; }
$t118 = ($l13 === 32);
if ($t118) { break 5; }
$l13 = __s8_32($l13 & 255);
$t119 = $l8 & ((int)(($l13 === 10)));
if ($t119) { break 5; }
do {
$l4 = (int)(!__ltu64($l16, $l53));
$t120 = $l4;
if ($t120) { break 1; }
$t121 = ($l13 !== 45);
if ($t121) { break 1; }
$l2 = 1;
$l53 = __add64($l53, 1);
$t122 = !__ltu64($l53, $l17);
if ($t122) { continue 2; }
$t123 = __loadI328U((($l18 + (($l53 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l13 = $t123;
$l18 = __s8_32($l13 & 255);
$l2 = 1;
$t124 = ((($l13 + 4294967287) & 0xFFFFFFFF) < 2);
if ($t124) { continue 2; }
$l2 = 1;
$t125 = ($l13 === 32);
if ($t125) { continue 2; }
$l2 = 1;
$t126 = ($l13 === 45);
if ($t126) { continue 2; }
$t127 = (__s32($l18) > __s32(4294967295));
if ($t127) { break 6; }
F273::run(($l14 + 1232) & 0xFFFFFFFF, ($l14 + 888) & 0xFFFFFFFF, $l53);
$l2 = 1;
$l54 = 0;
$l55 = 0;
$t128 = __loadI32($l14 + 1232);
$t129 = ($t128 === 8288);
if ($t129) { continue 2; }
break 7;
} while (false);
do {
$t130 = ($l13 !== 63);
if ($t130) { break 1; }
$l2 = 1;
$l54 = 0;
$l55 = 1;
$l53 = __add64($l53, 1);
$t131 = F1100::run(($l14 + 888) & 0xFFFFFFFF, $l53);
$t132 = (($t131 & 1) === 0);
if ($t132) { continue 2; }
break 7;
} while (false);
do {
$t133 = (__s32($l13) < __s32(0));
if ($t133) { break 1; }
$l53 = __add64($l53, 1);
$l2 = 1;
continue 2;
} while (false);
F273::run(($l14 + 1232) & 0xFFFFFFFF, ($l14 + 888) & 0xFFFFFFFF, $l53);
$t134 = __loadI64($l14 + 1240);
$l52 = $t134;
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
$t135 = __loadI32($l14 + 1232);
$l13 = $t135;
$t136 = ($l13 === 173);
if ($t136) { break 1; }
$t137 = ($l13 === 8212);
if ($t137) { break 2; }
do {
$t138 = ($l13 === 8288);
if ($t138) { break 1; }
$t139 = ($l13 !== 8203);
if ($t139) { break 4; }
$l54 = 1;
$l55 = 1;
break 17;
} while (false);
$l52 = __add64($l53, $l52);
$t140 = __ltu64($l52, $l53);
if ($t140) { break 6; }
$l2 = 0;
$l53 = $l52;
continue 11;
} while (false);
$l55 = 1;
do {
$t141 = __loadI328U($l3 + 2880);
$t142 = ($t141 === 1);
if ($t142) { break 1; }
$l54 = 0;
$l37 = 1;
break 16;
} while (false);
$l52 = __add64($l53, $l52);
$t143 = __ltu64($l52, $l53);
if ($t143) { break 6; }
$l2 = 1;
$l53 = $l52;
continue 10;
} while (false);
$l55 = 1;
$t144 = F1463::run(($l14 + 888) & 0xFFFFFFFF, $l53, $l16);
$t145 = (($t144 & 1) === 0);
if ($t145) { break 2; }
break 11;
} while (false);
$t146 = ((($l13 + 4294959085) & 0xFFFFFFFF) > 1);
if ($t146) { break 2; }
} while (false);
$l52 = __add64($l53, $l52);
$t147 = __ltu64($l52, $l53);
if ($t147) { break 4; }
$l2 = 1;
$l53 = $l52;
$l54 = 0;
$l55 = 1;
$t148 = F1100::run(($l14 + 888) & 0xFFFFFFFF, $l52);
$t149 = (($t148 & 1) === 0);
if ($t149) { continue 7; }
break 12;
} while (false);
do {
do {
$t150 = __loadI328U($l3 + 2879);
$t151 = $t150;
if ($t151) { break 1; }
$t152 = F274::run($l13);
$t153 = $t152 & 1;
if ($t153) { break 2; }
break 7;
} while (false);
$t154 = ((($l13 + 4294955007) & 0xFFFFFFFF) < 2);
if ($t154) { break 1; }
$t155 = ($l13 !== 65292);
if ($t155) { break 6; }
} while (false);
do {
$t156 = (($l2 ^ 4294967295) | $l4) & 1;
if ($t156) { break 1; }
$l55 = 1;
$t157 = F276::run($l13);
$t158 = (($t157 & 1) === 0);
if ($t158) { break 9; }
} while (false);
$l52 = __add64($l53, $l52);
$t159 = __ltu64($l52, $l53);
if ($t159) { break 4; }
$l2 = 1;
$l53 = $l52;
$t160 = F275::run($l13);
$t161 = $t160 & 1;
if ($t161) { continue 6; }
$t162 = !__ltu64($l52, $l17);
if ($t162) { continue 6; }
do {
$t163 = __loadI32($l14 + 888);
$t164 = __loadI64($l14 + 904);
$t165 = __loadI328U(((((($t164 < -6917529027641081856)) ? (($l14 + 888) & 0xFFFFFFFF) : $t163) + (($l52 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l13 = ($t165 + 4294967287) & 0xFFFFFFFF;
$t166 = ($l13 > 23);
if ($t166) { break 1; }
$t167 = ((1 << ($l13 & 31)) & 0xFFFFFFFF) & 8388611;
if ($t167) { continue 7; }
} while (false);
F273::run(($l14 + 1232) & 0xFFFFFFFF, ($l14 + 888) & 0xFFFFFFFF, $l53);
$t168 = __loadI32($l14 + 1232);
$l13 = $t168;
$t169 = ($l13 === 8288);
if ($t169) { continue 6; }
$l2 = 1;
$l54 = 0;
$l55 = 1;
$t170 = F276::run($l13);
$t171 = $t170 & 1;
if ($t171) { continue 6; }
break 11;
} while (false);
F38::run(950921479, 578);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(950921479, 604);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(950921479, 636);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(950921479, 698);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l52 = __add64($l53, $l52);
$t172 = __ltu64($l52, $l53);
if ($t172) { break 1; }
$l2 = 1;
$l53 = $l52;
continue 2;
} while (false);
break;
}
F38::run(950921479, 756);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t173 = (($l7 & 1) === 0);
if ($t173) { break 6; }
$t174 = __loadI64($l0 + 8);
$l16 = $t174;
$t175 = !__ltu64($l49, $l16);
if ($t175) { break 6; }
$t176 = __loadI32($l0);
$l13 = $t176;
do {
$t177 = __loadI64($l0 + 16);
$t178 = ($t177 !== 0);
if ($t178) { break 1; }
__storeI64($l14 + 960, 0);
__storeI64($l14 + 976, 0);
__storeI64($l14 + 968, $l16);
__storeI32($l14 + 960, $l13);
F1137::run(($l14 + 960) & 0xFFFFFFFF, $l16, $l16, 1901842959);
$t179 = __loadI64($l14 + 968);
$l16 = $t179;
__storeI64($l0 + 8, $l16);
$t180 = __loadI32($l14 + 960);
$l13 = $t180;
__storeI32($l0, $l13);
$t181 = __loadI64($l14 + 976);
__storeI64($l0 + 16, $t181);
} while (false);
__storeF64((($l13 + (__mul32((($l49 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF) + 224, $l34);
do {
$l17 = __add64($l16, -1);
$t182 = !__ltu64($l49, $l17);
if ($t182) { break 1; }
$t183 = __loadI328U((($l13 + (__mul32((($l17 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF) + 72);
$l17 = (($t183 === 5)) ? (__add64($l16, -2)) : $l17;
} while (false);
do {
$t184 = __loadI64($l0 + 16);
$t185 = ($t184 !== 0);
if ($t185) { break 1; }
__storeI64($l14 + 936, 0);
__storeI64($l14 + 952, 0);
__storeI64($l14 + 944, $l16);
__storeI32($l14 + 936, $l13);
F1137::run(($l14 + 936) & 0xFFFFFFFF, $l16, $l16, 1901842959);
$t186 = __loadI32($l14 + 936);
$l13 = $t186;
__storeI32($l0, $l13);
$t187 = __loadI64($l14 + 944);
__storeI64($l0 + 8, $t187);
$t188 = __loadI64($l14 + 952);
__storeI64($l0 + 16, $t188);
} while (false);
__storeF64((($l13 + (__mul32((($l17 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF) + 232, $l35);
break 6;
} while (false);
$l54 = 0;
break 3;
} while (false);
do {
do {
do {
do {
$t189 = ($l19 === 0);
if ($t189) { break 1; }
$t190 = $l50;
if ($t190) { break 2; }
$l56 = __sub64($l17, $l16);
$l13 = ($l18 + $l37) & 0xFFFFFFFF;
$l53 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t191 = ($l56 !== $l53);
if ($t191) { break 1; }
$l53 = $l56;
$l56 = $l17;
break 6;
} while (false);
do {
$t192 = __loadI328U($l13);
$t193 = ($t192 !== 32);
if ($t193) { break 1; }
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l53 = __add64($l53, 1);
continue 2;
} while (false);
break;
}
$l56 = __add64($l16, $l53);
break 4;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t194 = ($l17 !== $l16);
if ($t194) { break 1; }
$l16 = $l17;
break 4;
} while (false);
do {
$t195 = __loadI328U($l13);
$l2 = $t195;
$t196 = ($l2 === 32);
if ($t196) { break 1; }
$t197 = ($l2 !== 9);
if ($t197) { break 4; }
} while (false);
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l16 = __add64($l16, 1);
continue 1;
}
} while (false);
$l56 = __add64($l16, 1);
$l53 = ((int)(($l2 === 32)));
break 2;
} while (false);
__storeI328($l14 + 1264, 1);
__storeI64($l14 + 1256, 0);
__storeI64($l14 + 1248, 1);
__storeI32($l14 + 1244, 0);
__storeI32($l14 + 1240, 306681);
__storeI328($l14 + 1232, 1);
F1473::run($l0, ($l14 + 1232) & 0xFFFFFFFF, ($l14 + 744) & 0xFFFFFFFF, $l40, $l41, $l27, $l39, $l24, $l28, $l26, $l9, $l10, $l11, $l12, $l6, $l7, $l33, $l36);
continue 4;
} while (false);
__storeI32($l14 + 604, 0);
__storeI32($l14 + 600, $l18);
__storeI64($l14 + 616, (($l52 === 0)) ? 0 : -5764607523034234880);
$t198 = __loadI64($l14 + 896);
$l52 = ($l4) ? ((__shru64($l52, 56)) & 31) : $t198;
__storeI64($l14 + 608, $l52);
do {
$t199 = __ltu64($l56, $l16);
if ($t199) { break 1; }
$t200 = __ltu64($l52, $l56);
if ($t200) { break 1; }
F308::run(($l14 + 376) & 0xFFFFFFFF, ($l14 + 600) & 0xFFFFFFFF, $l16, $l56, 0, 1901842959);
$t201 = __loadI64($l14 + 376);
$l52 = $t201;
__storeI64($l14 + 720, $l52);
$t202 = __loadI64($l14 + 392);
$l16 = $t202;
__storeI64($l14 + 736, $l16);
$t203 = __loadI64($l14 + 384);
$l57 = $t203;
__storeI64($l14 + 728, $l57);
__storeI64($l14 + 592, $l16);
__storeI64($l14 + 576, $l52);
__storeI64($l14 + 584, $l57);
do {
do {
$t204 = ($l16 > 0);
if ($t204) { break 1; }
$t205 = ($l16 !== -5764607523034234880);
if ($t205) { break 2; }
} while (false);
F179::run(($l14 + 576) & 0xFFFFFFFF);
} while (false);
do {
$t206 = ($l16 < 1);
if ($t206) { break 1; }
F61::run(($l14 + 720) & 0xFFFFFFFF);
} while (false);
$t207 = __loadI64($l14 + 592);
__storeI64($l38 + 16, $t207);
$t208 = __loadI64($l14 + 584);
__storeI64($l38 + 8, $t208);
$t209 = __loadI64($l14 + 576);
__storeI64($l38, $t209);
$t210 = F160::run($l1, $l27, ($l14 + 576) & 0xFFFFFFFF, $l23, $l29, $l30);
$l25 = $t210;
__storeI328($l14 + 1264, 0);
__storeI328($l14 + 1232, 1);
F1473::run($l0, ($l14 + 1232) & 0xFFFFFFFF, ($l14 + 816) & 0xFFFFFFFF, $l40, $l41, $l27, $l25 + ($l32 * (__u64tof($l53))), $l24, $l28, $l26, $l9, $l10, $l11, $l12, $l6, $l7, $l33, $l36);
$l16 = $l56;
continue 4;
} while (false);
F41::run(950921479, 339);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l54 = 0;
$l55 = 0;
} while (false);
do {
$t211 = !__ltu64($l16, $l53);
if ($t211) { break 1; }
__storeI32($l14 + 556, 0);
$t212 = __loadI64($l14 + 904);
$l52 = $t212;
__storeI64($l14 + 568, (($l52 === 0)) ? 0 : -5764607523034234880);
$t213 = __loadI32($l14 + 888);
$l13 = (int)(($l52 < -6917529027641081856));
__storeI32($l14 + 552, ($l13) ? (($l14 + 888) & 0xFFFFFFFF) : $t213);
$t214 = __loadI64($l14 + 896);
$l52 = ($l13) ? ((__shru64($l52, 56)) & 31) : $t214;
__storeI64($l14 + 560, $l52);
do {
do {
do {
do {
do {
$t215 = __ltu64($l52, $l53);
if ($t215) { break 1; }
F308::run(($l14 + 352) & 0xFFFFFFFF, ($l14 + 552) & 0xFFFFFFFF, $l16, $l53, 0, 1901842959);
$t216 = __loadI64($l14 + 352);
$l52 = $t216;
__storeI64($l14 + 696, $l52);
$t217 = __loadI64($l14 + 368);
$l16 = $t217;
__storeI64($l14 + 712, $l16);
$t218 = __loadI64($l14 + 360);
$l56 = $t218;
__storeI64($l14 + 704, $l56);
__storeI64($l14 + 688, $l16);
__storeI64($l14 + 672, $l52);
__storeI64($l14 + 680, $l56);
do {
do {
$t219 = ($l16 > 0);
if ($t219) { break 1; }
$t220 = ($l16 !== -5764607523034234880);
if ($t220) { break 2; }
} while (false);
F179::run(($l14 + 672) & 0xFFFFFFFF);
} while (false);
do {
$t221 = ($l16 < 1);
if ($t221) { break 1; }
F61::run(($l14 + 696) & 0xFFFFFFFF);
} while (false);
$t222 = __loadI64($l14 + 672);
$l52 = $t222;
$t223 = __loadI64($l14 + 680);
$l16 = $t223;
$t224 = __loadI64($l14 + 688);
$l56 = $t224;
__storeI64($l14 + 1224, $l56);
__storeI64($l14 + 1216, $l16);
__storeI64($l14 + 1208, $l52);
$t225 = __loadI328U($l3 + 2881);
$t226 = ($t225 !== 1);
if ($t226) { break 5; }
$t227 = __loadI328U($l3 + 2880);
$t228 = $t227;
if ($t228) { break 5; }
F59::run(($l14 + 328) & 0xFFFFFFFF, $l15);
$t229 = __loadI64($l14 + 344);
$l58 = $t229;
__storeI64($l14 + 1552, $l58);
$t230 = __loadI64($l14 + 336);
__storeI64($l14 + 1544, $t230);
$t231 = __loadI64($l14 + 328);
__storeI64($l14 + 1536, $t231);
F60::run(($l14 + 304) & 0xFFFFFFFF, ($l14 + 1536) & 0xFFFFFFFF);
$t232 = __loadI64($l14 + 320);
$l52 = $t232;
$t233 = __loadI64($l14 + 312);
$l57 = $t233;
$t234 = __loadI32($l14 + 308);
$l2 = $t234;
$t235 = __loadI32($l14 + 304);
$l13 = $t235;
do {
$t236 = ($l58 < 1);
if ($t236) { break 1; }
F61::run(($l14 + 1536) & 0xFFFFFFFF);
} while (false);
__storeI32($l14 + 1236, $l2);
__storeI32($l14 + 1232, $l13);
__storeI64($l14 + 1248, $l52);
__storeI64($l14 + 1240, $l57);
do {
$l58 = __shru64($l52, 56);
$l2 = (int)(($l52 < -6917529027641081856));
$t237 = __ltu64(1, (($l2) ? ($l58 & 30) : $l57));
if ($t237) { break 1; }
$t238 = ($l52 >= 1);
if ($t238) { break 4; }
break 6;
} while (false);
__storeI64($l14 + 1672, 0);
__storeI64($l14 + 1664, 2);
__storeI32($l14 + 1660, 0);
__storeI32($l14 + 1656, 267575);
$t239 = F165::run(($l14 + 1232) & 0xFFFFFFFF, ($l14 + 1656) & 0xFFFFFFFF);
$t240 = (($t239 & 1) === 0);
if ($t240) { break 2; }
do {
do {
do {
do {
$t241 = ((($l2) ? ($l58 & 31) : $l57) !== 2);
if ($t241) { break 1; }
$t242 = ($l52 >= 1);
if ($t242) { break 2; }
break 4;
} while (false);
$t243 = __loadI328U((((($l2) ? (($l14 + 1232) & 0xFFFFFFFF) : $l13) + 2) & 0xFFFFFFFF));
$l13 = $t243;
$t244 = ($l13 !== 45);
if ($t244) { break 2; }
$t245 = ($l52 < 1);
if ($t245) { break 3; }
} while (false);
F61::run(($l14 + 1232) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t246 = ($l52 < 1);
if ($t246) { break 1; }
F61::run(($l14 + 1232) & 0xFFFFFFFF);
} while (false);
$t247 = ($l13 !== 95);
if ($t247) { break 6; }
} while (false);
$t248 = __ltu64(((($l56 < -6917529027641081856)) ? ((__shru64($l56, 56)) & 31) : $l16), 5);
if ($t248) { break 5; }
$t249 = F1219::run($l1, $l22, ($l14 + 1208) & 0xFFFFFFFF);
$t250 = (($t249 & 1) === 0);
if ($t250) { break 5; }
$t251 = __loadI64($l14 + 1224);
$l57 = $t251;
$t252 = __loadI64($l14 + 1216);
$l13 = (int)(($l57 < -6917529027641081856));
$l56 = ($l13) ? ((__shru64($l57, 56)) & 31) : $t252;
$l58 = 0;
$t253 = __loadI32($l14 + 1208);
$l18 = ($l13) ? (($l14 + 1208) & 0xFFFFFFFF) : $t253;
$l13 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t254 = ($l56 !== $l58);
if ($t254) { break 1; }
$l58 = $l56;
break 6;
} while (false);
$t255 = __loadI328U($l13);
$t256 = ((((($t255 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t256) { break 5; }
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l58 = __add64($l58, 1);
continue 1;
}
} while (false);
F41::run(950921479, 778);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t257 = ($l52 < 1);
if ($t257) { break 3; }
} while (false);
F61::run(($l14 + 1232) & 0xFFFFFFFF);
break 2;
} while (false);
$l13 = ((($l18 + (($l56 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l16 = $l56;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l52 = $l16;
$t258 = !__ltu64($l58, $l52);
if ($t258) { break 2; }
$l16 = __add64($l52, -1);
$t259 = __loadI328U($l13);
$l2 = $t259;
$l13 = ($l13 + 4294967295) & 0xFFFFFFFF;
$t260 = ((((($l2 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t260) { continue 1; }
break;
}
$t261 = __ltu64((__sub64($l52, $l58)), 5);
if ($t261) { break 1; }
__storeI64($l14 + 1120, $l56);
__storeI32($l14 + 1116, 0);
__storeI32($l14 + 1112, $l18);
__storeI64($l14 + 1128, (($l57 === 0)) ? 0 : -5764607523034234880);
F308::run(($l14 + 280) & 0xFFFFFFFF, ($l14 + 1112) & 0xFFFFFFFF, $l58, $l52, 0, 73452479);
$t262 = __loadI64($l14 + 280);
$l52 = $t262;
__storeI64($l14 + 1184, $l52);
$t263 = __loadI64($l14 + 296);
$l16 = $t263;
__storeI64($l14 + 1200, $l16);
$t264 = __loadI64($l14 + 288);
$l56 = $t264;
__storeI64($l14 + 1192, $l56);
__storeI64($l14 + 1176, $l16);
__storeI64($l14 + 1160, $l52);
__storeI64($l14 + 1168, $l56);
do {
do {
$t265 = ($l16 > 0);
if ($t265) { break 1; }
$t266 = ($l16 !== -5764607523034234880);
if ($t266) { break 2; }
} while (false);
F179::run(($l14 + 1160) & 0xFFFFFFFF);
} while (false);
do {
$t267 = ($l16 < 1);
if ($t267) { break 1; }
F61::run(($l14 + 1184) & 0xFFFFFFFF);
} while (false);
$l59 = 1;
$l56 = 0;
$l60 = 0;
do {
$t268 = __loadI64($l14 + 1176);
$l16 = $t268;
$t269 = __loadI64($l14 + 1168);
$l13 = (int)(($l16 < -6917529027641081856));
$l61 = ($l13) ? ((__shru64($l16, 56)) & 31) : $t269;
$t270 = __ltu64($l61, 5);
if ($t270) { break 1; }
F654::run(($l14 + 1232) & 0xFFFFFFFF, __add64($l61, 2));
$t271 = __loadI32($l14 + 1232);
$l62 = $t271;
do {
$t272 = __loadI64($l14 + 1240);
$l57 = $t272;
$t273 = __loadI64($l14 + 1248);
$l63 = $t273;
$t274 = __ltu64($l57, $l63);
if ($t274) { break 1; }
F68::run(($l14 + 264) & 0xFFFFFFFF, $l62, $l57, $l63, 1, 949930561);
__storeI64($l14 + 1232, 0);
$t275 = __loadI32($l14 + 264);
$l62 = $t275;
__storeI32($l14 + 1232, $l62);
$t276 = __loadI64($l14 + 272);
$l63 = $t276;
} while (false);
$l2 = ($l57 & 0xFFFFFFFF);
__storeI328((($l62 + $l2) & 0xFFFFFFFF), 46);
$l18 = ($l2 + 1) & 0xFFFFFFFF;
$l64 = __add64((__add64($l57, $l61)), 3);
$t277 = __loadI32($l14 + 1160);
$l2 = ($l13) ? (($l14 + 1160) & 0xFFFFFFFF) : $t277;
$l52 = $l61;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = __add64($l57, 1);
do {
do {
do {
do {
do {
do {
$t278 = ($l52 === 0);
if ($t278) { break 1; }
do {
do {
$t279 = __loadI328U($l2);
$l13 = $t279;
$t280 = (((($l13 + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t280) { break 1; }
$l4 = $l13 & 255;
$t281 = ($l4 <= 96);
if ($t281) { break 4; }
$t282 = ($l4 >= 123);
if ($t282) { break 2; }
$t283 = __ltu64($l16, $l63);
if ($t283) { break 8; }
break 7;
} while (false);
$l13 = $l13 | 32;
$t284 = !__ltu64($l16, $l63);
if ($t284) { break 6; }
break 7;
} while (false);
$t285 = (((int)(($l63 === 0))) === 0);
if ($t285) { break 3; }
break 8;
} while (false);
__storeI64($l14 + 1248, $l63);
$l65 = 0;
do {
$t286 = __ltu64($l16, $l63);
if ($t286) { break 1; }
F68::run(($l14 + 232) & 0xFFFFFFFF, $l62, $l16, $l63, 1, 949930561);
__storeI64($l14 + 1232, 0);
$t287 = __loadI32($l14 + 232);
$l62 = $t287;
__storeI32($l14 + 1232, $l62);
$t288 = __loadI64($l14 + 240);
$l52 = $t288;
__storeI64($l14 + 1248, $l52);
$l65 = (int)(($l52 === 0));
} while (false);
__storeI328((($l62 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF), 46);
$l66 = __add64($l57, 2);
__storeI64($l14 + 1240, $l66);
$l16 = 1;
$t289 = F721::run(__add64($l57, 3), 1, 949930561);
$l67 = $t289;
F654::run(($l14 + 1536) & 0xFFFFFFFF, 16);
F654::run(($l14 + 1656) & 0xFFFFFFFF, 17);
$l68 = ($l67 & 0xFFFFFFFF);
$t290 = __loadI64($l14 + 1552);
$l69 = $t290;
$t291 = __loadI64($l14 + 1672);
$l70 = $t291;
$t292 = __loadI64($l14 + 1664);
$l71 = $t292;
$t293 = __loadI64($l14 + 1544);
$l56 = $t293;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t294 = __ltu64(1288, $l16);
if ($t294) { break 4; }
$l13 = ((($l16 & 0xFFFFFFFF)) + 298535) & 0xFFFFFFFF;
$l52 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l72 = 1289;
do {
do {
$t295 = ($l52 === 1289);
if ($t295) { break 1; }
$t296 = __loadI328U($l13);
$t297 = ($t296 !== 59);
if ($t297) { break 2; }
$l72 = $l52;
} while (false);
$t298 = __loadI32($l14 + 1536);
$l73 = $t298;
do {
$t299 = __loadI32($l14 + 1656);
$l74 = $t299;
$l57 = ($l74) ? 0 : $l71;
$t300 = __ltu64($l57, $l70);
if ($t300) { break 1; }
F68::run(($l14 + 200) & 0xFFFFFFFF, $l74, $l57, $l70, 1, 949930561);
__storeI64($l14 + 1656, 0);
$t301 = __loadI32($l14 + 200);
$l74 = $t301;
__storeI32($l14 + 1656, $l74);
$t302 = __loadI64($l14 + 208);
$l70 = $t302;
} while (false);
$l56 = ($l73) ? 0 : $l56;
__storeI328((($l74 + (($l57 & 0xFFFFFFFF))) & 0xFFFFFFFF), 0);
$l52 = (__ltu64($l72, $l16)) ? $l16 : $l72;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = ((($l16 & 0xFFFFFFFF)) + 298535) & 0xFFFFFFFF;
$l71 = __add64($l57, 1);
$l60 = ($l71 & 0xFFFFFFFF);
$l18 = ((($l74 + $l60) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t303 = ($l52 === $l16);
if ($t303) { break 2; }
do {
$t304 = __loadI328U($l13);
$l4 = $t304;
$l2 = ($l4 + 4294967248) & 0xFFFFFFFF;
$t305 = (($l2 & 255) >= 10);
if ($t305) { break 1; }
__storeI328($l18, $l2);
$l16 = __add64($l16, 1);
$l13 = ($l13 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t306 = __ltu64($l56, $l69);
if ($t306) { break 1; }
F68::run(($l14 + 184) & 0xFFFFFFFF, $l73, $l56, $l69, 1, 949930561);
__storeI64($l14 + 1536, 0);
$t307 = __loadI32($l14 + 184);
$l73 = $t307;
__storeI32($l14 + 1536, $l73);
$t308 = __loadI64($l14 + 192);
$l69 = $t308;
} while (false);
__storeI328((($l73 + (($l56 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l4);
$t309 = __loadI32($l14 + 1656);
$l74 = $t309;
do {
$t310 = __ltu64($l71, $l70);
if ($t310) { break 1; }
F68::run(($l14 + 168) & 0xFFFFFFFF, $l74, $l71, $l70, 1, 949930561);
__storeI64($l14 + 1656, 0);
$t311 = __loadI32($l14 + 168);
$l74 = $t311;
__storeI32($l14 + 1656, $l74);
$t312 = __loadI64($l14 + 176);
$l70 = $t312;
} while (false);
$l16 = __add64($l16, 1);
$l56 = __add64($l56, 1);
__storeI328((($l74 + $l60) & 0xFFFFFFFF), 0);
$l57 = $l71;
continue 2;
} while (false);
break;
}
do {
$t313 = !__ltu64((__add64($l56, -1)), $l66);
if ($t313) { break 1; }
$l75 = __sub64($l66, $l56);
$l63 = 0;
$l59 = $l68;
$l60 = $l62;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t314 = __ltu64($l75, $l63);
if ($t314) { break 2; }
$l63 = __add64($l63, 1);
$l16 = $l56;
$l13 = $l60;
$l2 = $l73;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t315 = ($l16 === 0);
if ($t315) { break 2; }
$l16 = __add64($l16, -1);
$t316 = __loadI328U($l2);
$l18 = $t316;
$t317 = __loadI328U($l13);
$l4 = $t317;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t318 = ($l4 === $l18);
if ($t318) { continue 1; }
break 3;
}
} while (false);
$l16 = -1;
$l2 = $l74;
$l13 = $l59;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l52 = __add64($l16, 1);
$t319 = __ltu64($l56, $l52);
if ($t319) { break 2; }
do {
$t320 = ($l57 === $l16);
if ($t320) { break 1; }
do {
$t321 = __loadI328U($l2);
$l18 = $t321;
$t322 = __loadI328U($l13);
$t323 = ($l18 <= $t322);
if ($t323) { break 1; }
__storeI328($l13, $l18);
} while (false);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l16 = $l52;
continue 2;
} while (false);
break;
}
F41::run(474965280, 197);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l59 = ($l59 + 1) & 0xFFFFFFFF;
$l60 = ($l60 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l16 = __add64($l72, 1);
continue 3;
} while (false);
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l52 = __add64($l52, 1);
continue 1;
}
break;
}
} while (false);
$t324 = ($l63 === 0);
if ($t324) { break 6; }
} while (false);
F70::run($l62);
break 5;
} while (false);
do {
$t325 = ($l70 === 0);
if ($t325) { break 1; }
$t326 = __loadI6432U($l14 + 1656);
F70::run($t326);
} while (false);
do {
$t327 = ($l69 === 0);
if ($t327) { break 1; }
$t328 = __loadI6432U($l14 + 1536);
F70::run($t328);
} while (false);
do {
$t329 = $l65;
if ($t329) { break 1; }
F70::run($l62);
} while (false);
$l18 = ($l68 + 1) & 0xFFFFFFFF;
$l57 = __add64($l61, -2);
$l63 = __add64(((__ltu64(3, $l64)) ? $l64 : 3), -1);
$l60 = 0;
$l56 = 0;
$l52 = 2;
$l72 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = ($l18 + (($l52 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = $l52;
$t330 = ($l57 === $l16);
if ($t330) { break 2; }
$t331 = ($l63 === $l16);
if ($t331) { break 4; }
$l52 = __add64($l16, 1);
$t332 = __loadI328U($l13);
$l2 = $t332;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$t333 = (($l2 & 1) === 0);
if ($t333) { continue 1; }
break;
}
do {
$t334 = __ltu64($l56, $l72);
if ($t334) { break 1; }
$t335 = ($l56 === -1);
if ($t335) { break 5; }
F68::run(($l14 + 216) & 0xFFFFFFFF, $l60, $l56, $l72, 8, 949930561);
$t336 = __loadI32($l14 + 216);
$l60 = $t336;
$t337 = __loadI64($l14 + 224);
$l72 = $t337;
} while (false);
__storeI64((($l60 + (((($l56 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l16);
$l56 = __add64($l56, 1);
continue 2;
} while (false);
break;
}
F70::run($l67 & 4294967295);
$l59 = (int)(($l72 === 0));
break 6;
} while (false);
F41::run(474965280, 242);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(474965280, 249);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F68::run(($l14 + 248) & 0xFFFFFFFF, $l62, $l16, $l63, 1, 949930561);
__storeI64($l14 + 1232, 0);
$t338 = __loadI32($l14 + 248);
$l62 = $t338;
__storeI32($l14 + 1232, $l62);
$t339 = __loadI64($l14 + 256);
$l63 = $t339;
} while (false);
__storeI328((($l62 + $l18) & 0xFFFFFFFF), $l13);
$l52 = __add64($l52, -1);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l57 = $l16;
continue 1;
}
} while (false);
do {
$t340 = __loadI64($l14 + 1176);
$t341 = ($t340 < 1);
if ($t341) { break 1; }
F61::run(($l14 + 1160) & 0xFFFFFFFF);
} while (false);
do {
$t342 = ($l56 === 0);
if ($t342) { break 1; }
$l57 = 0;
$t343 = __loadI32($l3 + 1848);
$t344 = __loadI64($l51);
$t345 = __loadI3216U($l3 + 2828);
$t346 = __loadI328U($l3 + 2865);
$t347 = F1146::run($l1, $l22, $t343, $t344, $t345, $t346, 45);
$l2 = $t347;
__storeI64($l14 + 1152, 0);
__storeI64($l14 + 1144, 1);
__storeI32($l14 + 1140, 0);
__storeI32($l14 + 1136, 301597);
$t348 = __loadF64($l3 + 2632);
$l25 = $t348;
$t349 = __loadF64($l3 + 2648);
$l31 = $t349;
$t350 = __loadI328U($l3 + 2916);
$l4 = $t350;
$t351 = F160::run($l1, $l2, ($l14 + 1136) & 0xFFFFFFFF, $l25, $l31, $l4);
$l76 = $t351;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t352 = __loadI64($l14 + 1224);
$l72 = $t352;
$l75 = (__shru64($l72, 56)) & 31;
$t353 = __loadI64($l14 + 1216);
$l71 = $t353;
$l18 = (int)(($l72 < -6917529027641081856));
$l63 = ($l18) ? $l75 : $l71;
$l13 = ($l60 + (((($l16 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t354 = ($l56 === $l16);
if ($t354) { break 1; }
$t355 = __loadI64($l13);
$l52 = __add64($l58, $t355);
$t356 = !__ltu64($l52, $l58);
if ($t356) { break 2; }
F38::run(36726239, 159);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t357 = $l59;
if ($t357) { break 1; }
F70::run($l60);
$t358 = __loadI64($l14 + 1224);
$l72 = $t358;
$l75 = (__shru64($l72, 56)) & 31;
$t359 = __loadI64($l14 + 1216);
$l71 = $t359;
} while (false);
$l13 = (int)(($l72 < -6917529027641081856));
$l16 = ($l13) ? $l75 : $l71;
$t360 = !__ltu64($l57, $l16);
if ($t360) { break 3; }
__storeI64($l14 + 1048, $l16);
__storeI32($l14 + 1044, 0);
__storeI64($l14 + 1056, (($l72 === 0)) ? 0 : -5764607523034234880);
$t361 = __loadI32($l14 + 1208);
__storeI32($l14 + 1040, ($l13) ? (($l14 + 1208) & 0xFFFFFFFF) : $t361);
F308::run(($l14 + 120) & 0xFFFFFFFF, ($l14 + 1040) & 0xFFFFFFFF, $l57, $l16, 0, 73452479);
$t362 = __loadI64($l14 + 120);
$l52 = $t362;
__storeI64($l14 + 1632, $l52);
$t363 = __loadI64($l14 + 136);
$l16 = $t363;
__storeI64($l14 + 1648, $l16);
$t364 = __loadI64($l14 + 128);
$l56 = $t364;
__storeI64($l14 + 1640, $l56);
__storeI64($l14 + 1624, $l16);
__storeI64($l14 + 1608, $l52);
__storeI64($l14 + 1616, $l56);
do {
do {
$t365 = ($l16 > 0);
if ($t365) { break 1; }
$t366 = ($l16 !== -5764607523034234880);
if ($t366) { break 2; }
} while (false);
F179::run(($l14 + 1608) & 0xFFFFFFFF);
} while (false);
do {
$t367 = ($l16 < 1);
if ($t367) { break 1; }
F61::run(($l14 + 1632) & 0xFFFFFFFF);
} while (false);
do {
$t368 = __loadI64($l14 + 1224);
$t369 = ($t368 < 1);
if ($t369) { break 1; }
F61::run(($l14 + 1208) & 0xFFFFFFFF);
} while (false);
$t370 = F1371::run($l1, $l22, ($l14 + 1608) & 0xFFFFFFFF, $l25, $l31, $l4);
$l25 = $t370;
$t371 = __loadI64($l14 + 1624);
__storeI64($l48 + 16, $t371);
$t372 = __loadI64($l14 + 1616);
__storeI64($l48 + 8, $t372);
$t373 = __loadI64($l14 + 1608);
__storeI64($l48, $t373);
__storeI328($l14 + 1232, 0);
F1473::run($l0, ($l14 + 1232) & 0xFFFFFFFF, ($l14 + 816) & 0xFFFFFFFF, $l40, $l41, $l22, $l25, $l24, $l28, $l26, $l9, $l10, $l11, $l12, $l6, $l7, $l33, $l36);
break 7;
} while (false);
$l13 = ($l13 + 8) & 0xFFFFFFFF;
$l16 = __add64($l16, 1);
$t374 = !__ltu64($l57, $l52);
if ($t374) { continue 1; }
$t375 = !__ltu64($l52, $l63);
if ($t375) { continue 1; }
break;
}
__storeI64($l14 + 1096, $l63);
__storeI32($l14 + 1092, 0);
__storeI64($l14 + 1104, (($l72 === 0)) ? 0 : -5764607523034234880);
$t376 = __loadI32($l14 + 1208);
__storeI32($l14 + 1088, ($l18) ? (($l14 + 1208) & 0xFFFFFFFF) : $t376);
F308::run(($l14 + 144) & 0xFFFFFFFF, ($l14 + 1088) & 0xFFFFFFFF, $l57, $l52, 0, 73452479);
$t377 = __loadI64($l14 + 144);
$l63 = $t377;
__storeI64($l14 + 1536, $l63);
$t378 = __loadI64($l14 + 160);
$l57 = $t378;
__storeI64($l14 + 1552, $l57);
$t379 = __loadI64($l14 + 152);
$l72 = $t379;
__storeI64($l14 + 1544, $l72);
__storeI64($l14 + 1080, $l57);
__storeI64($l14 + 1064, $l63);
__storeI64($l14 + 1072, $l72);
do {
do {
$t380 = ($l57 > 0);
if ($t380) { break 1; }
$t381 = ($l57 !== -5764607523034234880);
if ($t381) { break 2; }
} while (false);
F179::run(($l14 + 1064) & 0xFFFFFFFF);
} while (false);
do {
$t382 = ($l57 < 1);
if ($t382) { break 1; }
F61::run(($l14 + 1536) & 0xFFFFFFFF);
} while (false);
$t383 = __loadI64($l14 + 1080);
__storeI64($l14 + 1672, $t383);
$t384 = __loadI64($l14 + 1072);
__storeI64($l14 + 1664, $t384);
$t385 = __loadI64($l14 + 1064);
__storeI64($l14 + 1656, $t385);
$t386 = F1371::run($l1, $l22, ($l14 + 1656) & 0xFFFFFFFF, $l25, $l31, $l4);
$l77 = $t386;
$t387 = __loadI64($l14 + 1672);
__storeI64($l48 + 16, $t387);
$t388 = __loadI64($l14 + 1664);
__storeI64($l48 + 8, $t388);
$t389 = __loadI64($l14 + 1656);
__storeI64($l48, $t389);
__storeI328($l14 + 1232, 0);
F1473::run($l0, ($l14 + 1232) & 0xFFFFFFFF, ($l14 + 816) & 0xFFFFFFFF, $l40, $l41, $l22, $l77, $l24, $l28, $l26, $l9, $l10, $l11, $l12, $l6, $l7, $l33, $l36);
__storeI328($l14 + 1232, 5);
F1473::run($l0, ($l14 + 1232) & 0xFFFFFFFF, ($l14 + 816) & 0xFFFFFFFF, $l40, $l41, $l2, $l76, $l24, $l28, $l26, $l9, $l10, $l11, $l12, $l6, $l7, $l33, $l36);
$l57 = $l52;
continue 2;
} while (false);
break;
}
$t390 = ($l72 < 1);
if ($t390) { break 3; }
F61::run(($l14 + 1208) & 0xFFFFFFFF);
break 3;
} while (false);
$t391 = $l59;
if ($t391) { break 1; }
F70::run($l60);
} while (false);
do {
do {
$t392 = F1219::run($l1, $l22, ($l14 + 1208) & 0xFFFFFFFF);
$t393 = (($t392 & 1) === 0);
if ($t393) { break 1; }
do {
$t394 = __loadI328U($l3 + 2915);
$l68 = $t394;
$t395 = ($l68 === 0);
if ($t395) { break 1; }
F1362::run(($l14 + 1656) & 0xFFFFFFFF, ($l14 + 1208) & 0xFFFFFFFF);
$t396 = __loadI64($l0 + 16);
$l72 = $t396;
$t397 = __loadI64($l0 + 8);
$l63 = $t397;
$l52 = 0;
$t398 = __loadI64($l14 + 1664);
$l56 = $t398;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t399 = !__ltu64($l52, $l56);
if ($t399) { break 4; }
$t400 = __loadI32($l14 + 1656);
$l74 = ((($l52 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t401 = __loadI32((($t400 + $l74) & 0xFFFFFFFF));
$l13 = $t401;
$t402 = F1720::run($l13);
$l59 = $t402;
$l62 = $l59;
do {
$l65 = $l59 & 1;
$t403 = $l65;
if ($t403) { break 1; }
$l62 = $l59;
$t404 = ($l68 !== 2);
if ($t404) { break 1; }
$t405 = F1721::run($l13);
$l62 = $t405;
} while (false);
F68::run(($l14 + 80) & 0xFFFFFFFF, 0, 0, 0, 4, 2338211961);
$t406 = __loadI64($l14 + 88);
$l57 = $t406;
$t407 = __loadI32($l14 + 80);
$l73 = $t407;
__storeI32($l73, $l13);
$l60 = $l62 ^ 1;
$l16 = 1;
$l13 = 4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l58 = __add64($l52, $l16);
$t408 = !__ltu64($l58, $l56);
if ($t408) { break 2; }
$l2 = $l60;
do {
$t409 = __loadI32($l14 + 1656);
$t410 = __loadI32((((($t409 + $l74) & 0xFFFFFFFF) + $l13) & 0xFFFFFFFF));
$l18 = $t410;
$t411 = F1720::run($l18);
$l4 = $t411;
$t412 = $l4 & 1;
if ($t412) { break 1; }
$l2 = $l62;
$t413 = ($l68 !== 2);
if ($t413) { break 1; }
$l2 = $l62;
$t414 = F1721::run($l18);
$t415 = (($t414 & 1) === 0);
if ($t415) { break 1; }
$l2 = $l60;
} while (false);
$t416 = ($l59 ^ $l4) & 1;
if ($t416) { break 2; }
$t417 = $l2 & 1;
if ($t417) { break 2; }
do {
$t418 = __ltu64($l16, $l57);
if ($t418) { break 1; }
F68::run(($l14 + 64) & 0xFFFFFFFF, $l73, $l16, $l57, 4, 2338211961);
$t419 = __loadI32($l14 + 64);
$l73 = $t419;
$t420 = __loadI64($l14 + 72);
$l57 = $t420;
} while (false);
__storeI32((($l73 + $l13) & 0xFFFFFFFF), $l18);
$l13 = ($l13 + 4) & 0xFFFFFFFF;
$l16 = __add64($l16, 1);
continue 1;
}
} while (false);
F1663::run(($l14 + 40) & 0xFFFFFFFF, $l73, $l16);
$t421 = __loadI64($l14 + 56);
$l16 = $t421;
$t422 = __loadI64($l14 + 48);
$l52 = $t422;
$t423 = __loadI32($l14 + 40);
$l13 = $t423;
do {
$t424 = ($l57 === 0);
if ($t424) { break 1; }
F70::run($l73);
} while (false);
__storeI64($l14 + 1648, $l16);
__storeI64($l14 + 1640, $l52);
$l2 = 0;
__storeI32($l14 + 1636, 0);
__storeI32($l14 + 1632, $l13);
do {
$t425 = ($l65 === 0);
if ($t425) { break 1; }
F1226::run(($l14 + 16) & 0xFFFFFFFF, ($l14 + 1632) & 0xFFFFFFFF, 1, $l15);
$t426 = __loadI64($l14 + 32);
$l16 = $t426;
$t427 = __loadI64($l14 + 24);
$l52 = $t427;
$t428 = __loadI32($l14 + 20);
$l2 = $t428;
$t429 = __loadI32($l14 + 16);
$l13 = $t429;
$t430 = __loadI64($l14 + 1648);
$t431 = ($t430 < 1);
if ($t431) { break 1; }
F61::run(($l14 + 1632) & 0xFFFFFFFF);
} while (false);
__storeI64($l14 + 1624, $l16);
__storeI64($l14 + 1616, $l52);
__storeI32($l14 + 1612, $l2);
__storeI32($l14 + 1608, $l13);
$t432 = __loadF64($l3 + 2632);
$l31 = $t432;
$l25 = $l31;
do {
$t433 = (($l62 & 1) === 0);
if ($t433) { break 1; }
$l25 = 0.0;
$t434 = ($l31 <= (0.0));
if ($t434) { break 1; }
$l25 = (\floor(((($l31 * (1.3333333333333333)) * (0.7)) + (0.5)))) * (0.75);
} while (false);
F1719::run(($l14 + 1536) & 0xFFFFFFFF, $l1, $l22, $l3);
__storeF64($l14 + 1560, $l25);
$t435 = F235::run($l1, $l22, $l31);
$l76 = $t435;
$t436 = F236::run($l1, $l22, $l31);
$l77 = $t436;
$t437 = F159::run($l1, $l22, $l3);
$l31 = $t437;
$t438 = __loadF64($l3 + 2648);
$t439 = __loadI328U($l3 + 2916);
$t440 = F1371::run($l1, $l22, ($l14 + 1608) & 0xFFFFFFFF, $l25, $t438, $t439);
$l25 = $t440;
$t441 = __loadI64($l6 + 16);
__storeI64($l45 + 16, $t441);
$t442 = __loadI64($l14 + 1624);
__storeI64($l46 + 16, $t442);
$t443 = __loadI64($l14 + 1616);
__storeI64($l46 + 8, $t443);
$t444 = __loadI64($l14 + 1608);
__storeI64($l46, $t444);
$t445 = __loadI64($l6);
__storeI64($l45, $t445);
$t446 = __loadI64($l6 + 8);
__storeI64($l45 + 8, $t446);
__storeI328($l14 + 1304, 0);
$l77 = -$l77;
do {
do {
$t447 = __loadI64($l14 + 1376);
$l16 = $t447;
$t448 = ($l16 > 0);
if ($t448) { break 1; }
$t449 = ($l16 !== -5764607523034234880);
if ($t449) { break 2; }
} while (false);
F179::run($l45);
} while (false);
__copy($__bloodpdfEngineM, ($l14 + 1232) & 0xFFFFFFFF, ($l14 + 1536) & 0xFFFFFFFF, 72);
__storeI64($l44, 0);
__storeI64($l44 + 8, 0);
__storeI64($l43, 0);
__storeI64($l43 + 8, 0);
__storeF64($l14 + 1432, $l10);
__storeF64($l14 + 1424, $l9);
__storeI64($l14 + 1524, -1);
__storeI64($l14 + 1516, -4294967296);
__storeI32($l14 + 1512, $l22);
__storeI32($l14 + 1508, $l41);
__storeI32($l14 + 1504, $l40);
__storeI328($l14 + 1532, $l42);
__storeF64($l14 + 1416, $l31);
__storeF64($l14 + 1408, $l31);
__storeF64($l14 + 1400, $l77);
__storeF64($l14 + 1392, $l76);
__storeF64($l14 + 1384, $l25);
__storeF64($l14 + 1480, $l36);
__storeF64($l14 + 1472, $l33);
__storeF64($l14 + 1440, $l11);
__storeF64($l14 + 1448, $l12);
$t450 = __loadI32($l0);
$l13 = $t450;
do {
$t451 = __ltu64($l63, $l72);
if ($t451) { break 1; }
F68::run($l14, $l13, $l63, $l72, 304, 2338211961);
$t452 = __loadI32($l14);
$l13 = $t452;
$t453 = __loadI64($l14 + 8);
$l72 = $t453;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l72);
__storeI32($l0, $l13);
} while (false);
__copy($__bloodpdfEngineM, ($l13 + (__mul32((($l63 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF, ($l14 + 1232) & 0xFFFFFFFF, 304);
$l63 = __add64($l63, 1);
__storeI64($l0 + 8, $l63);
$l52 = $l58;
continue 1;
}
} while (false);
$t454 = __loadF64($l3 + 2632);
$t455 = __loadF64($l3 + 2648);
$t456 = __loadI328U($l3 + 2916);
$t457 = F1371::run($l1, $l22, ($l14 + 1208) & 0xFFFFFFFF, $t454, $t455, $t456);
$l25 = $t457;
$t458 = __loadI64($l14 + 1224);
__storeI64($l48 + 16, $t458);
$t459 = __loadI64($l14 + 1216);
__storeI64($l48 + 8, $t459);
$t460 = __loadI64($l14 + 1208);
__storeI64($l48, $t460);
__storeI328($l14 + 1232, 0);
F1473::run($l0, ($l14 + 1232) & 0xFFFFFFFF, ($l14 + 816) & 0xFFFFFFFF, $l40, $l41, $l22, $l25, $l24, $l28, $l26, $l9, $l10, $l11, $l12, $l6, $l7, $l33, $l36);
break 3;
} while (false);
$t461 = __loadI64($l14 + 1224);
$l16 = $t461;
$t462 = __loadI64($l14 + 1216);
$l56 = (($l16 < -6917529027641081856)) ? ((__shru64($l16, 56)) & 31) : $t462;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l52 = $l16;
$t463 = !__ltu64($l52, $l56);
if ($t463) { break 1; }
F238::run(($l14 + 1536) & 0xFFFFFFFF, ($l14 + 1208) & 0xFFFFFFFF, $l52);
$t464 = __loadI64($l14 + 1544);
$l16 = $t464;
$t465 = __loadI32($l14 + 1536);
$l13 = $t465;
$t466 = ((($l13 + 4294839301) & 0xFFFFFFFF) < 5);
if ($t466) { continue 3; }
$t467 = ($l13 === 8419);
if ($t467) { continue 3; }
F1722::run(($l14 + 1536) & 0xFFFFFFFF, $l1, $l22, $l3, ($l14 + 1208) & 0xFFFFFFFF, $l52);
__storeI32($l14 + 1612, 0);
$t468 = __loadI64($l14 + 1224);
$l16 = $t468;
__storeI64($l14 + 1624, (($l16 === 0)) ? 0 : -5764607523034234880);
$t469 = __loadI32($l14 + 1208);
$l13 = (int)(($l16 < -6917529027641081856));
__storeI32($l14 + 1608, ($l13) ? (($l14 + 1208) & 0xFFFFFFFF) : $t469);
$t470 = __loadI64($l14 + 1216);
$l57 = ($l13) ? ((__shru64($l16, 56)) & 31) : $t470;
__storeI64($l14 + 1616, $l57);
do {
$t471 = __loadI64($l14 + 1544);
$l16 = $t471;
$t472 = __ltu64($l16, $l52);
if ($t472) { break 1; }
$t473 = !__ltu64($l57, $l16);
if ($t473) { break 3; }
} while (false);
F41::run(36726239, 373);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t474 = __loadI64($l14 + 1224);
$t475 = ($t474 < 1);
if ($t475) { break 4; }
F61::run(($l14 + 1208) & 0xFFFFFFFF);
break 4;
} while (false);
$t476 = __loadI3216U($l14 + 1552);
$l2 = $t476;
$t477 = __loadI32($l14 + 1536);
$l13 = $t477;
F308::run(($l14 + 96) & 0xFFFFFFFF, ($l14 + 1608) & 0xFFFFFFFF, $l52, $l16, 0, 73452479);
$t478 = __loadI64($l14 + 96);
$l57 = $t478;
__storeI64($l14 + 1656, $l57);
$t479 = __loadI64($l14 + 112);
$l52 = $t479;
__storeI64($l14 + 1672, $l52);
$t480 = __loadI64($l14 + 104);
$l58 = $t480;
__storeI64($l14 + 1664, $l58);
__storeI64($l14 + 1152, $l52);
__storeI64($l14 + 1136, $l57);
__storeI64($l14 + 1144, $l58);
do {
do {
$t481 = ($l52 > 0);
if ($t481) { break 1; }
$t482 = ($l52 !== -5764607523034234880);
if ($t482) { break 2; }
} while (false);
F179::run(($l14 + 1136) & 0xFFFFFFFF);
} while (false);
do {
$t483 = ($l52 < 1);
if ($t483) { break 1; }
F61::run(($l14 + 1656) & 0xFFFFFFFF);
} while (false);
$t484 = __loadI64($l14 + 1152);
__storeI64($l14 + 1648, $t484);
$t485 = __loadI64($l14 + 1144);
__storeI64($l14 + 1640, $t485);
$t486 = __loadI64($l14 + 1136);
__storeI64($l14 + 1632, $t486);
$t487 = __loadF64($l3 + 2632);
$l25 = $t487;
$l31 = $l28;
$l76 = $l24;
$l77 = $l26;
do {
$t488 = __loadI328U($l3 + 2867);
$t489 = ($t488 !== 1);
if ($t489) { break 1; }
$l31 = $l28;
$l76 = $l24;
$l77 = $l26;
$t490 = ($l13 === $l22);
if ($t490) { break 1; }
$t491 = F235::run($l1, $l13, $l25);
$l76 = $t491;
$t492 = F236::run($l1, $l13, $l25);
$l31 = -$t492;
$t493 = F1723::run($l1, $l13, $l25);
$l77 = $t493;
} while (false);
__copy($__bloodpdfEngineM, ($l14 + 1232) & 0xFFFFFFFF, ($l14 + 816) & 0xFFFFFFFF, 72);
__storeI3216($l14 + 1280, $l2);
$t494 = __loadF64($l3 + 2648);
$l78 = $t494;
do {
do {
$t495 = (($l2 & 65535) === 0);
if ($t495) { break 1; }
$t496 = F241::run($l1, $l13, $l2, $l25, $l78);
$l25 = $t496;
break 2;
} while (false);
$t497 = __loadI328U($l3 + 2916);
$t498 = F1371::run($l1, $l13, ($l14 + 1632) & 0xFFFFFFFF, $l25, $l78, $t497);
$l25 = $t498;
} while (false);
$t499 = __loadI64($l14 + 1648);
__storeI64($l47 + 16, $t499);
$t500 = __loadI64($l14 + 1640);
__storeI64($l47 + 8, $t500);
$t501 = __loadI64($l14 + 1632);
__storeI64($l47, $t501);
__storeI328($l14 + 1536, 0);
F1473::run($l0, ($l14 + 1536) & 0xFFFFFFFF, ($l14 + 1232) & 0xFFFFFFFF, $l40, $l41, $l13, $l25, $l76, $l31, $l77, $l9, $l10, $l11, $l12, $l6, $l7, $l33, $l36);
continue 1;
}
} while (false);
do {
$t502 = __loadI64($l14 + 1672);
$t503 = ($t502 === 0);
if ($t503) { break 1; }
$t504 = __loadI6432U($l14 + 1656);
F70::run($t504);
} while (false);
$t505 = __loadI64($l14 + 1224);
$t506 = ($t505 < 1);
if ($t506) { break 1; }
F61::run(($l14 + 1208) & 0xFFFFFFFF);
} while (false);
$l16 = $l53;
$t507 = ($l55 === 0);
if ($t507) { continue 1; }
do {
do {
do {
do {
do {
do {
$t508 = ($l37 === 0);
if ($t508) { break 1; }
$t509 = __loadI32($l14 + 888);
$t510 = __loadI64($l14 + 904);
$l13 = (((($t510 < -6917529027641081856)) ? (($l14 + 888) & 0xFFFFFFFF) : $t509) + (($l53 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = $l53;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l53 = __add64($l16, 1);
$t511 = ($l53 === 0);
if ($t511) { break 4; }
$t512 = !__ltu64($l53, $l17);
if ($t512) { break 3; }
$t513 = __loadI328U($l13);
$t514 = ($t513 !== 194);
if ($t514) { break 3; }
$t515 = __loadI328U((($l13 + 1) & 0xFFFFFFFF));
$t516 = ($t515 !== 173);
if ($t516) { break 3; }
$l13 = ($l13 + 2) & 0xFFFFFFFF;
$l16 = __add64($l16, 2);
continue 1;
}
} while (false);
$l25 = 0.0;
$l2 = 4294967295;
$t517 = ($l54 === 0);
if ($t517) { break 4; }
$t518 = __loadI32($l14 + 888);
$t519 = __loadI64($l14 + 904);
$l13 = (((($t519 < -6917529027641081856)) ? (($l14 + 888) & 0xFFFFFFFF) : $t518) + (($l53 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = __add64($l53, 2);
$t520 = __ltu64($l16, $l53);
if ($t520) { break 4; }
$t521 = !__ltu64($l16, $l17);
if ($t521) { break 5; }
$t522 = __loadI328U($l13);
$t523 = ($t522 !== 226);
if ($t523) { break 5; }
$t524 = __loadI328U((($l13 + 1) & 0xFFFFFFFF));
$t525 = ($t524 !== 128);
if ($t525) { break 5; }
$t526 = __loadI328U((($l13 + 2) & 0xFFFFFFFF));
$t527 = ($t526 !== 139);
if ($t527) { break 5; }
$l13 = ($l13 + 3) & 0xFFFFFFFF;
$l53 = __add64($l53, 3);
continue 1;
}
} while (false);
$t528 = __loadI32($l3 + 1848);
$t529 = __loadI64($l51);
$t530 = F1146::run($l1, $l22, $t528, $t529, $l20, $l21, 45);
$l13 = $t530;
__storeI64($l14 + 640, 0);
__storeI64($l14 + 632, 1);
__storeI32($l14 + 628, 0);
__storeI32($l14 + 624, 301597);
$t531 = F160::run($l1, $l13, ($l14 + 624) & 0xFFFFFFFF, $l23, $l29, $l30);
$l25 = $t531;
$l2 = $l41;
$l18 = $l40;
break 4;
} while (false);
F38::run(950921479, 820);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(950921479, 877);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = 4294967295;
$l13 = $l22;
$l16 = $l53;
} while (false);
__storeI328($l14 + 496, 5);
F1473::run($l0, ($l14 + 496) & 0xFFFFFFFF, ($l14 + 816) & 0xFFFFFFFF, $l18, $l2, $l13, $l25, $l24, $l28, $l26, $l9, $l10, $l11, $l12, $l6, $l7 & $l37, $l33, $l36);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l14 + 1680) & 0xFFFFFFFF;
}
}
