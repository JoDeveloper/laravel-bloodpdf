<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F613 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l9 = ($__bloodpdfEngineG0 - 3072) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
__fill($__bloodpdfEngineM, ($l9 + 2040) & 0xFFFFFFFF, 0, 624);
__fill($__bloodpdfEngineM, ($l9 + 33) & 0xFFFFFFFF, 0, 111);
__storeI64($l9 + 2680, 0);
__storeI64($l9 + 2672, 0);
__storeI64($l9 + 2664, 0);
__storeI328($l9 + 792, 0);
do {
do {
$t0 = F563::run($l0, $l1, $l2, $l3, ($l9 + 2664) & 0xFFFFFFFF, ($l9 + 792) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, $l8);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$t2 = __loadI64($l9 + 2672);
$l10 = $t2;
break 2;
} while (false);
$l11 = ($l0 + 5784) & 0xFFFFFFFF;
$l12 = ($l0 + 5496) & 0xFFFFFFFF;
$l13 = ($l0 + 4952) & 0xFFFFFFFF;
$l14 = ($l0 + 4112) & 0xFFFFFFFF;
$l15 = ($l9 + 40) & 0xFFFFFFFF;
$l16 = (($l9 + 2040) & 0xFFFFFFFF) | 1;
$l17 = ((($l9 + 168) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l18 = ($l9 + 2200) & 0xFFFFFFFF;
$l19 = ($l9 + 2392) & 0xFFFFFFFF;
$l20 = ($l9 + 2320) & 0xFFFFFFFF;
$l21 = ($l9 + 2272) & 0xFFFFFFFF;
$l22 = ($l9 + 2344) & 0xFFFFFFFF;
$l23 = ((($l9 + 2040) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF;
$l24 = ($l9 + 2296) & 0xFFFFFFFF;
$l25 = ($l9 + 2248) & 0xFFFFFFFF;
$l26 = ($l9 + 2224) & 0xFFFFFFFF;
$l27 = ((($l9 + 2040) & 0xFFFFFFFF) + 568) & 0xFFFFFFFF;
$l28 = ($l9 + 2368) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t3 = __loadI64($l9 + 2672);
$l10 = $t3;
$t4 = (((int)(($l10 === 0))) === 0);
if ($t4) { break 1; }
$l10 = 0;
break 3;
} while (false);
$l10 = __add64($l10, -1);
__storeI64($l9 + 2672, $l10);
$t5 = __loadI32($l9 + 2664);
__copy($__bloodpdfEngineM, ($l9 + 2040) & 0xFFFFFFFF, ($t5 + (__mul32((($l10 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF, 624);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = __loadI64($l9 + 2616);
$l29 = $t6;
$t7 = __loadI64($l9 + 2624);
$l30 = $t7;
$t8 = !__ltu64($l29, $l30);
if ($t8) { break 2; }
do {
do {
do {
$t9 = __loadI64($l9 + 2376);
$l31 = $t9;
$t10 = !__ltu64($l29, $l31);
if ($t10) { break 1; }
$t11 = __loadI32($l9 + 2368);
$l32 = $t11;
$l33 = ($l29 & 0xFFFFFFFF);
$l34 = __mul32($l33, 112);
$l1 = ($l32 + $l34) & 0xFFFFFFFF;
$t12 = __loadI328U($l1);
$t13 = ($t12 === 0);
if ($t13) { break 2; }
$t14 = __loadI328U($l1 + 110);
$t15 = ($t14 !== 3);
if ($t15) { break 2; }
do {
$t16 = __loadI64($l9 + 2512);
$t17 = __ltu64(1, $t16);
if ($t17) { break 1; }
$t18 = __loadI64($l9 + 2520);
$t19 = __ltu64($t18, 2);
if ($t19) { break 3; }
} while (false);
$l35 = __add64($l30, -1);
$l36 = __add64((__sub64($l29, $l30)), 1);
$l37 = __add64((__sub64($l29, $l31)), 1);
$l3 = ($l1 + 222) & 0xFFFFFFFF;
$l38 = 0;
$l39 = $l29;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = $l38;
$t20 = ((__add64($l36, $l10)) === 0);
if ($t20) { break 2; }
$t21 = ((__add64($l37, $l10)) === 0);
if ($t21) { break 3; }
$l40 = __add64($l39, 1);
do {
$t22 = __loadI328U((($l3 + 4294967186) & 0xFFFFFFFF));
$t23 = $t22;
if ($t23) { break 1; }
$l35 = $l39;
$l30 = $l40;
break 3;
} while (false);
$l38 = __add64($l10, 1);
$t24 = __loadI328U($l3);
$l41 = $t24;
$l3 = ($l3 + 112) & 0xFFFFFFFF;
$l39 = $l40;
$t25 = ($l41 === 3);
if ($t25) { continue 1; }
break;
}
$l35 = __add64($l29, $l10);
$l30 = __add64($l35, 1);
} while (false);
$l10 = __sub64($l30, $l29);
$t26 = __ltu64($l10, 2);
if ($t26) { break 3; }
__storeI64($l9 + 2616, $l30);
F78::run(($l9 + 8) & 0xFFFFFFFF, 0, 0, 0, 8, $l10, 0, 648522105);
__storeI64($l9 + 3056, 0);
__storeI32($l9 + 3052, 0);
$t27 = __loadI64($l9 + 24);
__storeI64($l9 + 3064, $t27);
$t28 = __loadI64($l9 + 8);
__storeI6432($l9 + 3048, $t28);
$l3 = ($l33 << (3 & 31)) & 0xFFFFFFFF;
$l10 = $l29;
$l1 = $l27;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = __loadF64($l1);
$l2 = $t29;
$t30 = __ltu64($l35, $l10);
if ($t30) { break 2; }
$t31 = __loadI64($l9 + 2232);
$t32 = !__ltu64($l10, $t31);
if ($t32) { break 4; }
$t33 = __loadI32($l9 + 2224);
$t34 = __loadF64((($t33 + $l3) & 0xFFFFFFFF));
$t35 = F152::run(0.0, $t34 - $l2);
$l2 = $t35;
$t36 = F74::run(($l9 + 3048) & 0xFFFFFFFF, 8, 648522105);
__storeF64($t36, $l2);
$t37 = __loadI64($l9 + 2256);
$t38 = !__ltu64($l10, $t37);
if ($t38) { break 3; }
$l10 = __add64($l10, 1);
$t39 = __loadI32($l9 + 2248);
$l1 = ($t39 + $l3) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeF64($l9 + 2608, $l2);
$l42 = __sub64(0, $l29);
$t40 = __loadI32($l9 + 3048);
$l43 = $t40;
$l33 = ($l43 - (($l33 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t41 = __loadI64($l9 + 3056);
$l36 = $t41;
$l40 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = __ltu64($l35, $l40);
if ($t42) { break 7; }
$l37 = __add64($l42, $l40);
$l3 = ($l40 & 0xFFFFFFFF);
$l44 = ($l3 << (3 & 31)) & 0xFFFFFFFF;
$l34 = __mul32($l3, 112);
$l31 = __sub64($l40, $l29);
$l32 = ($l43 + (((($l31 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t43 = F417::run($l0);
$l45 = $t43;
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
$t44 = __loadI64($l0 + 5456);
$t45 = __loadI32($l0 + 5992);
$l3 = $t45;
$t46 = !__ltu64($l3, $t44);
if ($t46) { break 1; }
$t47 = __loadI32($l0 + 5448);
$l41 = ($t47 + (__mul32($l3, 920))) & 0xFFFFFFFF;
$t48 = __loadI64($l41 + 744);
$l39 = $t48;
$t49 = __loadF64($l41 + 896);
$l46 = $t49;
$l47 = 0.0;
$l10 = 0;
$l3 = $l44;
$l1 = $l34;
$t50 = __loadF64($l41 + 888);
$l48 = $t50;
$l49 = $l48;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l38 = __add64($l40, $l10);
$l41 = (int)(__ltu64($l35, $l38));
$t51 = $l41;
if ($t51) { break 2; }
do {
do {
$t52 = ($l10 !== 0);
if ($t52) { break 1; }
$l2 = 0.0;
$t53 = __loadI328U($l0 + 6038);
$t54 = $t53 & 1;
if ($t54) { break 2; }
} while (false);
$t55 = !__ltu64((__add64($l37, $l10)), $l36);
if ($t55) { break 5; }
$t56 = __loadF64((($l33 + $l3) & 0xFFFFFFFF));
$l2 = $t56;
} while (false);
$t57 = __loadI64($l9 + 2256);
$t58 = !__ltu64($l38, $t57);
if ($t58) { break 5; }
$t59 = __loadI64($l9 + 2232);
$t60 = !__ltu64($l38, $t59);
if ($t60) { break 6; }
$t61 = __loadI64($l9 + 2376);
$t62 = !__ltu64($l38, $t61);
if ($t62) { break 7; }
$t63 = __loadI32($l9 + 2224);
$t64 = __loadF64((($t63 + $l3) & 0xFFFFFFFF));
$l50 = $t64;
$t65 = __loadI32($l9 + 2248);
$t66 = __loadF64((($t65 + $l3) & 0xFFFFFFFF));
$l51 = $t66;
$t67 = __loadI32($l9 + 2368);
F577::run(($l9 + 2800) & 0xFFFFFFFF, $l0, ($t67 + $l1) & 0xFFFFFFFF, $l49, $l46, $l39);
$t68 = __loadI64($l9 + 2816);
$l39 = $t68;
$t69 = __loadF64($l9 + 2808);
$l46 = $t69;
$l47 = ($l47 + $l2) + ($l51 - $l50);
$t70 = __loadF64($l9 + 2800);
$l49 = $t70;
$t71 = F152::run(0.0, $l45 - ($l49 - $l48));
$t72 = (((int)(($l47 <= ($t71 + (0.02))))) === 0);
if ($t72) { break 2; }
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 112) & 0xFFFFFFFF;
$l10 = __add64($l10, 1);
continue 1;
}
} while (false);
$t73 = __loadI328U($l0 + 6038);
$l3 = $t73;
$t74 = __loadI64($l9 + 2512);
$l38 = $t74;
do {
$t75 = $l41;
if ($t75) { break 1; }
$t76 = !__ltu64($l10, $l38);
if ($t76) { break 1; }
$t77 = $l3 & 1;
if ($t77) { break 1; }
$t78 = !__ltu64($l31, $l36);
if ($t78) { break 7; }
break 13;
} while (false);
do {
$l1 = (int)(($l10 !== 0));
$t79 = $l1;
if ($t79) { break 1; }
$t80 = $l3 & 1;
if ($t80) { break 1; }
$t81 = __ltu64($l31, $l36);
if ($t81) { break 13; }
F48::run(324261052, 293);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l39 = ($l1) ? $l10 : 1;
$l10 = __add64($l40, $l39);
$t82 = __ltu64($l10, $l40);
if ($t82) { break 7; }
$l10 = __sub64($l30, $l10);
$t83 = __ltu64($l30, $l10);
if ($t83) { break 8; }
do {
$t84 = ($l10 === 0);
if ($t84) { break 1; }
$t85 = !__ltu64($l38, $l39);
if ($t85) { break 1; }
$t86 = __loadI64($l9 + 2520);
$l31 = $t86;
$t87 = !__ltu64($l10, $l31);
if ($t87) { break 1; }
$l10 = __sub64($l31, $l10);
$l31 = __sub64($l39, $l10);
$l31 = (__ltu64($l38, $l31)) ? $l31 : $l38;
$l39 = (__ltu64($l10, $l39)) ? ((__ltu64($l31, $l39)) ? $l31 : $l39) : $l38;
} while (false);
$l3 = ($l33 + $l44) & 0xFFFFFFFF;
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t88 = ($l39 === $l10);
if ($t88) { break 2; }
do {
do {
$t89 = ($l10 !== 0);
if ($t89) { break 1; }
$t90 = __loadI328U($l0 + 6038);
$t91 = $t90 & 1;
if ($t91) { break 2; }
} while (false);
$t92 = !__ltu64((__add64($l37, $l10)), $l36);
if ($t92) { break 12; }
$t93 = __loadF64($l3);
$l2 = $t93;
$t94 = (((int)(($l2 > (0.0)))) === 0);
if ($t94) { break 1; }
$t95 = F417::run($l0);
$t96 = (((int)(($l2 <= $t95))) === 0);
if ($t96) { break 1; }
$t97 = __loadF64($l0 + 5928);
__storeF64($l0 + 5928, $l2 + $t97);
} while (false);
$t98 = __loadI64($l9 + 2376);
$l38 = $t98;
$t99 = !__ltu64((__add64($l40, $l10)), $l38);
if ($t99) { break 12; }
$t100 = __loadI32($l9 + 2368);
$l1 = $t100;
$t101 = __loadF64($l9 + 2464);
$l2 = $t101;
do {
$t102 = __loadI64($l9 + 2384);
$t103 = ($t102 !== 0);
if ($t103) { break 1; }
__storeI64($l9 + 2816, 0);
__storeI64($l9 + 2808, $l38);
__storeI32($l9 + 2804, 0);
__storeI32($l9 + 2800, $l1);
F586::run(($l9 + 2800) & 0xFFFFFFFF, $l38, $l38, 648522105);
__storeI32($l9 + 2372, 0);
$t104 = __loadI64($l9 + 2816);
__storeI64($l9 + 2384, $t104);
$t105 = __loadI64($l9 + 2808);
__storeI64($l9 + 2376, $t105);
$t106 = __loadI32($l9 + 2800);
$l1 = $t106;
__storeI32($l9 + 2368, $l1);
} while (false);
F579::run($l0, ($l1 + $l34) & 0xFFFFFFFF, $l2);
$l10 = __add64($l10, 1);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l34 = ($l34 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$t107 = __loadI32($l0 + 5992);
$l3 = $t107;
$t108 = __loadI32($l9 + 2648);
$t109 = ($l3 === $t108);
if ($t109) { break 1; }
__storeI32($l9 + 2648, $l3);
$t110 = __loadF64($l0 + 5928);
$l2 = $t110;
break 2;
} while (false);
$t111 = __loadF64($l9 + 2632);
$t112 = __loadF64($l0 + 5928);
$t113 = F152::run($t111, $t112);
$l2 = $t113;
} while (false);
__storeF64($l9 + 2632, $l2);
$l40 = __add64($l39, $l40);
$t114 = __ltu64($l35, $l40);
if ($t114) { continue 14; }
$l10 = __sub64($l40, $l29);
$t115 = !__ltu64($l10, $l36);
if ($t115) { break 11; }
__storeI64((($l43 + (((($l10 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
F420::run($l0);
continue 14;
} while (false);
F48::run(324261052, 130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 177);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 201);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 272);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(324261052, 311);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(324261052, 309);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 368);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 395);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 438);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l32, 0);
F420::run($l0);
continue 1;
}
break;
}
} while (false);
F48::run(324261052, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = __add64($l29, 1);
__storeI64($l9 + 2616, $l10);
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
$t116 = __loadI328U($l1);
$l43 = $t116;
$t117 = $l43;
if ($t117) { break 1; }
$l44 = 0;
$l46 = 0.0;
$l2 = 0.0;
$l41 = 0;
$l3 = 0;
break 2;
} while (false);
$t118 = __loadI64($l0 + 4376);
$t119 = __loadI32($l1 + 92);
$l3 = $t119;
$t120 = !__ltu64($l3, $t118);
if ($t120) { break 2; }
$t121 = __loadI32($l0 + 4368);
$l41 = ($t121 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
$t122 = __loadI328U($l41 + 3036);
$l3 = (int)((($t122 & 6) === 2));
$t123 = __loadI328U($l41 + 3088);
$l44 = $t123;
$t124 = __loadI328U($l41 + 3087);
$l41 = $t124;
$t125 = __loadF64($l1 + 32);
$l46 = $t125;
$t126 = __loadF64($l1 + 16);
$l2 = $t126;
} while (false);
$t127 = __loadI64($l9 + 2304);
$t128 = !__ltu64($l29, $t127);
if ($t128) { break 2; }
$t129 = __loadI32($l9 + 2296);
$t130 = __loadI328U((($t129 + $l33) & 0xFFFFFFFF));
$l1 = $t130;
$t131 = $l3;
if ($t131) { break 10; }
do {
$t132 = (($l41 & 255) === 0);
if ($t132) { break 1; }
do {
$t133 = __loadI64($l9 + 2384);
$t134 = ($t133 !== 0);
if ($t134) { break 1; }
__storeI64($l9 + 2816, 0);
__storeI64($l9 + 2808, $l31);
__storeI32($l9 + 2804, 0);
__storeI32($l9 + 2800, $l32);
F586::run(($l9 + 2800) & 0xFFFFFFFF, $l31, $l31, 648522105);
__storeI32($l9 + 2372, 0);
$t135 = __loadI64($l9 + 2816);
__storeI64($l9 + 2384, $t135);
$t136 = __loadI64($l9 + 2808);
__storeI64($l9 + 2376, $t136);
$t137 = __loadI32($l9 + 2800);
$l32 = $t137;
__storeI32($l9 + 2368, $l32);
$t138 = __loadI328U((($l32 + $l34) & 0xFFFFFFFF));
$l43 = $t138;
} while (false);
$l3 = ($l32 + $l34) & 0xFFFFFFFF;
__storeI328($l3, 0);
$t139 = (($l43 & 255) === 0);
if ($t139) { continue 19; }
__copy($__bloodpdfEngineM, ($l9 + 2944) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, 104);
$t140 = __loadF64($l9 + 2464);
$t141 = __loadF64($l9 + 2608);
F415::run($l0, ($l9 + 2944) & 0xFFFFFFFF, $t140, $l41, $l44, $l2, $l46, $l1, $t141, (int)(($l29 === 0)), $l23, $l4, $l5, $l6, $l7, $l8);
continue 19;
} while (false);
$t142 = F418::run($l0, $l23, $l44, $l2, $l1);
$t143 = $t142 & 1;
if ($t143) { break 8; }
$t144 = __loadF64($l9 + 2608);
$l47 = $l2 - $t144;
$t145 = __loadI328U($l0 + 6038);
$l41 = $t145;
$t146 = ($l41 === 1);
if ($t146) { break 7; }
$t147 = F419::run($l1);
$t148 = $t147 & 1;
if ($t148) { break 7; }
do {
$t149 = F417::run($l0);
$l49 = $t149;
$t150 = (((int)(($l47 > ($l49 + (0.02))))) === 0);
if ($t150) { break 1; }
F420::run($l0);
$t151 = __loadI328U($l9 + 2416);
$l41 = $t151;
$t152 = ($l41 !== 1);
if ($t152) { break 10; }
$t153 = __loadI64($l9 + 2376);
$t154 = !__ltu64($l29, $t153);
if ($t154) { break 4; }
$t155 = __loadI32($l9 + 2368);
$l41 = ($t155 + $l34) & 0xFFFFFFFF;
$t156 = __loadI328U($l41);
$t157 = ($t156 === 0);
if ($t157) { break 9; }
$t158 = __loadI64($l0 + 4376);
$t159 = __loadI32($l41 + 92);
$l44 = $t159;
$t160 = !__ltu64($l44, $t158);
if ($t160) { break 5; }
$t161 = __loadF64($l9 + 2424);
$l50 = (($l29 === 0)) ? $l47 : ($l47 - $t161);
do {
do {
$t162 = __loadI32($l0 + 4368);
$t163 = __loadI328U((((($t162 + (__mul32($l44, 3128))) & 0xFFFFFFFF) + 1608) & 0xFFFFFFFF));
$t164 = $t163;
if ($t164) { break 1; }
$t165 = __loadF64($l9 + 2456);
$t166 = __loadI328U($l9 + 2448);
$l41 = $t166;
$l51 = $l50 - (($l41) ? $t165 : (0.0));
break 2;
} while (false);
$t167 = __loadI64($l0 + 5088);
$t168 = __loadI32($l41 + 96);
$l41 = $t168;
$t169 = !__ltu64($l41, $t167);
if ($t169) { break 7; }
$t170 = __loadI32($l0 + 5080);
$t171 = __loadF64((($t170 + (__mul32($l41, 96))) & 0xFFFFFFFF));
$l51 = $t171;
$t172 = __loadI328U($l9 + 2448);
$l41 = $t172;
} while (false);
do {
$t173 = (($l41 & 255) !== 1);
if ($t173) { break 1; }
$t174 = __loadF64($l9 + 2456);
$t175 = F157::run($l50, $l51 + $t174);
$l50 = $t175;
} while (false);
$t176 = F157::run($l51, $l47 - $l49);
$t177 = F152::run($l50 - $l49, $t176);
$l47 = $t177;
$t178 = (((int)(($l47 > (0.0)))) === 0);
if ($t178) { break 9; }
$t179 = F417::run($l0);
$l49 = $t179;
__storeI328($l0 + 6038, 0);
$t180 = F157::run($l47, $l49);
$t181 = __loadF64($l0 + 5928);
__storeF64($l0 + 5928, $t180 + $t181);
break 9;
} while (false);
$t182 = ($l47 > (0.0));
if ($t182) { break 6; }
$t183 = (((int)(($l47 < (0.0)))) === 0);
if ($t183) { break 8; }
$t184 = __loadF64($l0 + 5928);
$l49 = $t184;
$l47 = $l47 + $l49;
do {
$t185 = ($l49 < (0.0));
if ($t185) { break 1; }
$t186 = F152::run(0.0, $l47);
$l47 = $t186;
} while (false);
__storeF64($l0 + 5928, $l47);
break 8;
} while (false);
F48::run(324261052, 484);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 518);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 617);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 631);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 649);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t187 = __loadF64($l0 + 5928);
__storeF64($l0 + 5928, $l47 + $t187);
break 2;
} while (false);
$t188 = ($l29 !== 0);
if ($t188) { break 1; }
$t189 = ($l41 === 0);
if ($t189) { break 1; }
$t190 = (((int)(($l47 > (0.0)))) === 0);
if ($t190) { break 1; }
$t191 = F417::run($l0);
$t192 = (((int)(($l47 <= $t191))) === 0);
if ($t192) { break 1; }
$t193 = __loadF64($l0 + 5928);
__storeF64($l0 + 5928, $l47 + $t193);
} while (false);
$t194 = __loadI328U($l9 + 2416);
$l41 = $t194;
} while (false);
__storeF64($l9 + 2608, $l46 + $l2);
$t195 = (($l41 & 255) === 0);
if ($t195) { break 1; }
$t196 = __loadI64($l9 + 2376);
$t197 = !__ltu64($l29, $t196);
if ($t197) { break 3; }
$t198 = __loadI32($l9 + 2368);
$l41 = ($t198 + $l34) & 0xFFFFFFFF;
$t199 = __loadI328U($l41);
$t200 = ($t199 === 0);
if ($t200) { break 1; }
do {
do {
do {
$t201 = __loadI64($l0 + 4376);
$t202 = __loadI32($l41 + 92);
$l44 = $t202;
$t203 = !__ltu64($l44, $t201);
if ($t203) { break 1; }
$t204 = __loadI32($l0 + 4368);
$t205 = __loadI328U((((($t204 + (__mul32($l44, 3128))) & 0xFFFFFFFF) + 1656) & 0xFFFFFFFF));
$t206 = $t205;
if ($t206) { break 2; }
$l38 = 0;
$l39 = 0;
break 3;
} while (false);
F48::run(324261052, 776);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t207 = __loadI64($l0 + 5088);
$t208 = __loadI32($l41 + 96);
$l41 = $t208;
$t209 = !__ltu64($l41, $t207);
if ($t209) { break 3; }
$t210 = __loadI32($l0 + 5080);
$t211 = __loadI64((((($t210 + (__mul32($l41, 96))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$l39 = $t211;
$l38 = 1;
} while (false);
__storeI64($l9 + 2456, $l39);
__storeI64($l9 + 2448, $l38);
} while (false);
do {
do {
$t212 = __loadI328U($l0 + 6038);
$t213 = $t212;
if ($t213) { break 1; }
$t214 = __loadI64($l9 + 2352);
$l38 = $t214;
$t215 = !__ltu64($l29, $l38);
if ($t215) { break 2; }
$t216 = __loadI32($l9 + 2344);
$l41 = $t216;
$t217 = __loadI328U((($l41 + $l33) & 0xFFFFFFFF));
$t218 = ($t217 !== 1);
if ($t218) { break 1; }
$t219 = F419::run($l1);
$t220 = $t219 & 1;
if ($t220) { break 1; }
$t221 = __loadI64($l9 + 2624);
$t222 = __loadI32($l9 + 2224);
$t223 = __loadI64($l9 + 2232);
$l39 = $t223;
$t224 = __loadI32($l9 + 2248);
$t225 = __loadI64($l9 + 2256);
$l40 = $t225;
$t226 = __loadI32($l9 + 2272);
$t227 = __loadI64($l9 + 2280);
$l35 = $t227;
$t228 = __loadI32($l9 + 2296);
$t229 = __loadI64($l9 + 2304);
$l36 = $t229;
$t230 = __loadI32($l9 + 2320);
$t231 = __loadI64($l9 + 2328);
$l37 = $t231;
$t232 = F422::run($l29, $t221, (($l39 === 0)) ? 1298624 : $t222, $l39, (($l40 === 0)) ? 1298624 : $t224, $l40, (($l35 === 0)) ? 1298624 : $t226, $l35, (($l36 === 0)) ? 1298624 : $t228, $l36, (($l37 === 0)) ? 1298624 : $t230, $l37, $l41, $l38);
$l2 = $t232;
$t233 = (((int)(($l2 > (0.0)))) === 0);
if ($t233) { break 1; }
$t234 = F417::run($l0);
$t235 = (((int)(($l2 > ($t234 + (0.02))))) === 0);
if ($t235) { break 1; }
$t236 = F406::run($l0);
$t237 = (((int)(($l2 <= ($t236 + (0.02))))) === 0);
if ($t237) { break 1; }
F420::run($l0);
} while (false);
$t238 = __loadI328U($l0 + 6038);
$t239 = $t238;
if ($t239) { break 7; }
$t240 = __loadF64($l9 + 2496);
$t241 = (((int)(($t240 > (0.0)))) === 0);
if ($t241) { break 7; }
$t242 = __loadI328U($l9 + 2659);
$t243 = $t242 & 1;
if ($t243) { break 7; }
$t244 = __loadI328U($l9 + 2653);
$t245 = $t244 & 1;
if ($t245) { break 7; }
do {
$t246 = __loadI64($l9 + 2352);
$l38 = $t246;
$t247 = !__ltu64($l29, $l38);
if ($t247) { break 1; }
$t248 = __loadI32($l9 + 2344);
$l41 = $t248;
$t249 = __loadI328U((($l41 + $l33) & 0xFFFFFFFF));
$t250 = ($t249 !== 1);
if ($t250) { break 8; }
$t251 = F419::run($l1);
$t252 = $t251 & 1;
if ($t252) { break 8; }
$t253 = __loadI64($l9 + 2624);
$t254 = F730::run($l41, $l38, $l10, $t253);
$t255 = __loadI64($l9 + 2624);
$t256 = ($t254 !== $t255);
if ($t256) { break 8; }
$l52 = 1;
do {
$t257 = __loadI32($l0 + 5992);
$t258 = __loadI32($l9 + 2640);
$t259 = ($t257 !== $t258);
if ($t259) { break 1; }
$t260 = __loadF64($l0 + 5928);
$t261 = __loadF64($l9 + 2560);
$t262 = __loadF64($l9 + 2488);
$t263 = (((int)(($t260 <= (($t261 + $t262) + (0.5))))) === 0);
if ($t263) { break 1; }
$l52 = 0;
} while (false);
$t264 = F417::run($l0);
$l2 = $t264;
do {
$t265 = __loadI64($l9 + 2376);
$t266 = !__ltu64($l29, $t265);
if ($t266) { break 1; }
$t267 = __loadI32($l9 + 2368);
$t268 = F581::run($l0, ($t267 + $l34) & 0xFFFFFFFF);
$l47 = $l2 - $t268;
$l2 = $l47 + (0.02);
$t269 = (((int)(($l46 <= $l2))) === 0);
if ($t269) { break 9; }
$t270 = __loadF64($l9 + 2592);
$l49 = $l46 + $t270;
$t271 = __loadF64($l9 + 2496);
$t272 = (((int)((($l49 + $t271) > $l2))) === 0);
if ($t272) { break 9; }
do {
$t273 = __loadI328U($l9 + 2654);
$t274 = ($t273 !== 1);
if ($t274) { break 1; }
$t275 = __loadI328U($l9 + 2416);
$t276 = $t275 & 255;
if ($t276) { break 1; }
$t277 = (((int)(($l49 <= $l2))) === 0);
if ($t277) { break 10; }
} while (false);
do {
$t278 = __loadI64($l9 + 2376);
$t279 = !__ltu64($l29, $t278);
if ($t279) { break 1; }
$t280 = __loadI32($l9 + 2368);
$l1 = ($t280 + $l34) & 0xFFFFFFFF;
$t281 = __loadI328U($l1);
$t282 = ($t281 === 0);
if ($t282) { break 9; }
$t283 = __loadI32($l0 + 4376);
$l32 = $t283;
$l53 = 0;
$l54 = ($l1 + 8) & 0xFFFFFFFF;
$l33 = $l54;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t284 = __loadI32($l33 + 84);
$l41 = $t284;
$t285 = ($l41 >= $l32);
if ($t285) { break 2; }
$l44 = ($l33 + 40) & 0xFFFFFFFF;
$t286 = __loadI64($l44);
$t287 = ($t286 === 0);
if ($t287) { break 11; }
$t288 = __loadI328U($l33 + 102);
$l1 = $t288;
$t289 = ($l1 === 5);
if ($t289) { break 11; }
$t290 = ($l1 === 10);
if ($t290) { break 11; }
$t291 = __loadI32($l0 + 4368);
$l43 = $t291;
$l41 = ($l43 + (__mul32($l41, 3128))) & 0xFFFFFFFF;
$t292 = F567::run($l41);
$t293 = $t292 & 1;
if ($t293) { break 11; }
$t294 = ($l53 > 255);
if ($t294) { break 11; }
$t295 = __loadI328U($l41 + 3084);
$t296 = (($t295 & 255) === 2);
if ($t296) { break 11; }
do {
$t297 = F606::run($l33, $l14);
$t298 = (($t297 & 1) === 0);
if ($t298) { break 1; }
$t299 = F731::run($l33, $l14);
$t300 = (($t299 & 1) === 0);
if ($t300) { break 12; }
break 11;
} while (false);
$t301 = F575::run($l33);
$l55 = $t301;
$t302 = __loadI64($l44);
$l38 = $t302;
$t303 = $l55 & 1;
if ($t303) { break 9; }
$l39 = 0;
$l55 = 1;
$l44 = (int)(($l1 !== 6));
$l40 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ((__mul32((($l39 & 0xFFFFFFFF)), 104)) + 84) & 0xFFFFFFFF;
$l10 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t304 = ($l38 === $l10);
if ($t304) { break 1; }
$t305 = __loadI32($l33 + 32);
$l41 = $t305;
do {
$t306 = $l44;
if ($t306) { break 1; }
$t307 = __loadI328U((((($l41 + $l1) & 0xFFFFFFFF) + 18) & 0xFFFFFFFF));
$t308 = ($t307 + 4294967288) & 0xFFFFFFFF;
if ($t308 === 0) { break 1; } elseif ($t308 === 1) { break 5; } elseif ($t308 === 2) { break 1; } else { break 5; }
} while (false);
$l41 = ($l41 + $l1) & 0xFFFFFFFF;
$t309 = __loadI32($l41);
$t310 = F732::run($t309, $l14);
$t311 = $t310 & 1;
if ($t311) { break 4; }
$t312 = __loadI32($l41);
$l41 = $t312;
$t313 = ($l41 >= $l32);
if ($t313) { break 2; }
$t314 = __loadI328U((((($l43 + (__mul32($l41, 3128))) & 0xFFFFFFFF) + 3087) & 0xFFFFFFFF));
$t315 = $t314;
if ($t315) { break 4; }
$l39 = __add64($l10, 1);
$l1 = $l55 & 1;
$l55 = 0;
$l40 = $l10;
$t316 = $l1;
if ($t316) { continue 6; }
break 16;
} while (false);
$t317 = $l55 & 1;
if ($t317) { break 16; }
$t318 = __ltu64($l40, $l38);
if ($t318) { break 2; }
F48::run(954090649, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(954090649, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l53 = ($l53 + 1) & 0xFFFFFFFF;
$t319 = __loadI32($l33 + 32);
$l33 = ($t319 + (__mul32((($l40 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
continue 4;
} while (false);
$l10 = __add64($l10, 1);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
break;
}
break;
}
} while (false);
F48::run(954090649, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 966);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 922);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 881);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 809);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 792);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(324261052, 771);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t320 = __loadI6432U($l41 + 3000);
$t321 = __loadI6432U($l41 + 2996);
$t322 = __ltu64($l38, (__add64($t320, $t321)));
if ($t322) { break 2; }
} while (false);
$t323 = F733::run($l54, $l14, $l13, 0);
$l2 = $t323;
$t324 = __loadI32($l0 + 5992);
$l1 = $t324;
__storeI32($l9 + 2432, $l1);
$l2 = ($l47 - ($l46 - $l2)) + (0.1);
__storeF64($l9 + 2440, $l2);
do {
$t325 = __loadI64($l0 + 5456);
$l10 = $t325;
$t326 = !__ltu64($l1, $l10);
if ($t326) { break 1; }
$t327 = __loadI32($l0 + 5448);
$l41 = $t327;
$l1 = __mul32($l1, 920);
$t328 = __loadF64((((($l41 + $l1) & 0xFFFFFFFF) + 904) & 0xFFFFFFFF));
$l2 = $l2 + $t328;
do {
$t329 = __loadI64($l0 + 5464);
$t330 = ($t329 !== 0);
if ($t330) { break 1; }
__storeI64($l9 + 2816, 0);
__storeI64($l9 + 2808, $l10);
__storeI32($l9 + 2804, 0);
__storeI32($l9 + 2800, $l41);
F562::run(($l9 + 2800) & 0xFFFFFFFF, $l10, $l10, 648522105);
$t331 = __loadI32($l9 + 2800);
$l41 = $t331;
$t332 = __loadI64($l9 + 2808);
$l10 = $t332;
$t333 = __loadI64($l9 + 2816);
__storeI64($l0 + 5464, $t333);
__storeI64($l0 + 5456, $l10);
__storeI32($l0 + 5452, 0);
__storeI32($l0 + 5448, $l41);
} while (false);
__storeF64((((($l41 + $l1) & 0xFFFFFFFF) + 904) & 0xFFFFFFFF), $l2);
break 3;
} while (false);
F48::run(324261052, 1008);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t334 = $l52;
if ($t334) { break 1; }
$t335 = F629::run($l0);
$t336 = (($t335 & 1) === 0);
if ($t336) { break 2; }
$t337 = __loadI328U($l0 + 6038);
$t338 = $t337 & 1;
if ($t338) { break 2; }
} while (false);
F420::run($l0);
} while (false);
do {
$t339 = __loadI64($l9 + 2376);
$l10 = $t339;
$t340 = !__ltu64($l29, $l10);
if ($t340) { break 1; }
$t341 = __loadI32($l9 + 2368);
$l1 = $t341;
do {
$t342 = __loadI64($l9 + 2384);
$t343 = ($t342 !== 0);
if ($t343) { break 1; }
__storeI64($l9 + 2816, 0);
__storeI64($l9 + 2808, $l10);
__storeI32($l9 + 2804, 0);
__storeI32($l9 + 2800, $l1);
F586::run(($l9 + 2800) & 0xFFFFFFFF, $l10, $l10, 648522105);
__storeI32($l9 + 2372, 0);
$t344 = __loadI64($l9 + 2816);
__storeI64($l9 + 2384, $t344);
$t345 = __loadI64($l9 + 2808);
__storeI64($l9 + 2376, $t345);
$t346 = __loadI32($l9 + 2800);
$l1 = $t346;
__storeI32($l9 + 2368, $l1);
} while (false);
$l1 = ($l1 + $l34) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l9 + 2800) & 0xFFFFFFFF, $l1, 112);
__storeI328($l1, 0);
__copy($__bloodpdfEngineM, ($l9 + 168) & 0xFFFFFFFF, ($l9 + 2800) & 0xFFFFFFFF, 112);
do {
$t347 = ($l3 === 0);
if ($t347) { break 1; }
__copy($__bloodpdfEngineM, ($l9 + 2688) & 0xFFFFFFFF, ($l9 + 168) & 0xFFFFFFFF, 112);
$t348 = F74::run($l19, 112, 648522105);
__copy($__bloodpdfEngineM, $t348, ($l9 + 2688) & 0xFFFFFFFF, 112);
continue 4;
} while (false);
$t349 = __loadI328U($l9 + 2660);
__storeI328($l9 + 2936, $t349);
$t350 = __loadF64($l9 + 2536);
__storeF64($l9 + 2928, $t350);
$t351 = __loadF64($l9 + 2544);
__storeF64($l9 + 2920, $t351);
__storeI328($l9 + 2912, 1);
$t352 = __loadF64($l9 + 2464);
$t353 = __loadI328U($l9 + 2416);
$t354 = F563::run($l0, ($l9 + 168) & 0xFFFFFFFF, $t352, $t353, ($l9 + 2664) & 0xFFFFFFFF, ($l9 + 2912) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, $l8);
$l3 = $t354;
do {
$t355 = __loadI328U($l9 + 168);
$t356 = ($t355 !== 1);
if ($t356) { break 1; }
F574::run(($l9 + 168) & 0xFFFFFFFF);
} while (false);
do {
$t357 = (($l3 & 1) === 0);
if ($t357) { break 1; }
$t358 = __loadI64($l9 + 2672);
$l10 = $t358;
$t359 = ($l10 === 0);
if ($t359) { break 5; }
$l10 = __add64($l10, -1);
__storeI64($l9 + 2672, $l10);
$t360 = __loadI32($l9 + 2664);
__copy($__bloodpdfEngineM, ($l9 + 1416) & 0xFFFFFFFF, ($t360 + (__mul32((($l10 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF, 624);
__copy($__bloodpdfEngineM, ($l9 + 168) & 0xFFFFFFFF, ($l9 + 2040) & 0xFFFFFFFF, 624);
__fill($__bloodpdfEngineM, ($l9 + 2040) & 0xFFFFFFFF, 0, 624);
F621::run(($l9 + 2664) & 0xFFFFFFFF, ($l9 + 168) & 0xFFFFFFFF);
F621::run(($l9 + 2664) & 0xFFFFFFFF, ($l9 + 1416) & 0xFFFFFFFF);
continue 6;
} while (false);
do {
$t361 = __loadI32($l0 + 5992);
$l3 = $t361;
$t362 = __loadI32($l9 + 2648);
$t363 = ($l3 === $t362);
if ($t363) { break 1; }
__storeI32($l9 + 2648, $l3);
$t364 = __loadF64($l0 + 5928);
__storeF64($l9 + 2632, $t364);
continue 4;
} while (false);
$t365 = __loadF64($l9 + 2632);
$t366 = __loadF64($l0 + 5928);
$t367 = F152::run($t365, $t366);
__storeF64($l9 + 2632, $t367);
continue 3;
} while (false);
F48::run(324261052, 1035);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t368 = __loadI64($l9 + 3064);
$t369 = ($t368 === 0);
if ($t369) { continue 1; }
F85::run($l43);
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
$t370 = __loadI64($l0 + 5456);
$l10 = $t370;
$t371 = __loadI32($l9 + 2432);
$l1 = $t371;
$t372 = !__ltu64($l1, $l10);
if ($t372) { break 1; }
$t373 = __loadI32($l0 + 5448);
$l3 = $t373;
$l1 = __mul32($l1, 920);
$t374 = __loadF64((((($l3 + $l1) & 0xFFFFFFFF) + 904) & 0xFFFFFFFF));
$t375 = __loadF64($l9 + 2440);
$l2 = $t374 - $t375;
do {
$t376 = __loadI64($l0 + 5464);
$t377 = ($t376 !== 0);
if ($t377) { break 1; }
__storeI64($l9 + 184, 0);
__storeI64($l9 + 176, $l10);
__storeI32($l9 + 172, 0);
__storeI32($l9 + 168, $l3);
F562::run(($l9 + 168) & 0xFFFFFFFF, $l10, $l10, 1665775623);
$t378 = __loadI32($l9 + 168);
$l3 = $t378;
$t379 = __loadI64($l9 + 176);
$l10 = $t379;
$t380 = __loadI64($l9 + 184);
__storeI64($l0 + 5464, $t380);
__storeI64($l0 + 5456, $l10);
__storeI32($l0 + 5452, 0);
__storeI32($l0 + 5448, $l3);
} while (false);
__storeF64((((($l3 + $l1) & 0xFFFFFFFF) + 904) & 0xFFFFFFFF), $l2);
do {
do {
$t381 = __loadI328U($l9 + 2655);
$t382 = ($t381 !== 1);
if ($t382) { break 1; }
$t383 = __loadI32($l9 + 2640);
$t384 = __loadF64($l9 + 2504);
$t385 = __loadF64($l9 + 2496);
$t386 = F152::run(0.0, $t384 - $t385);
$t387 = __loadF64($l9 + 2560);
F604::run($l0, $t383, $t386 + $t387);
__storeI64($l9 + 2592, 0);
do {
$t388 = __loadI64($l9 + 2240);
$t389 = ($t388 === 0);
if ($t389) { break 1; }
$t390 = __loadI6432U($l9 + 2224);
F85::run($t390);
} while (false);
__storeI64($l26 + 16, 0);
__storeI64($l26 + 8, 0);
__storeI64($l26, 0);
do {
$t391 = __loadI64($l9 + 2264);
$t392 = ($t391 === 0);
if ($t392) { break 1; }
$t393 = __loadI6432U($l9 + 2248);
F85::run($t393);
} while (false);
__storeI64($l25 + 16, 0);
__storeI64($l25 + 8, 0);
__storeI64($l25, 0);
do {
$t394 = __loadI64($l9 + 2288);
$t395 = ($t394 === 0);
if ($t395) { break 1; }
$t396 = __loadI6432U($l9 + 2272);
F85::run($t396);
} while (false);
__storeI64($l21 + 16, 0);
__storeI64($l21 + 8, 0);
__storeI64($l21, 0);
do {
$t397 = __loadI64($l9 + 2312);
$t398 = ($t397 === 0);
if ($t398) { break 1; }
$t399 = __loadI6432U($l9 + 2296);
F85::run($t399);
} while (false);
__storeI64($l24 + 16, 0);
__storeI64($l24 + 8, 0);
__storeI64($l24, 0);
do {
$t400 = __loadI64($l9 + 2336);
$t401 = ($t400 === 0);
if ($t401) { break 1; }
$t402 = __loadI6432U($l9 + 2320);
F85::run($t402);
} while (false);
__storeI64($l20 + 16, 0);
__storeI64($l20 + 8, 0);
__storeI64($l20, 0);
do {
$t403 = __loadI64($l9 + 2360);
$t404 = ($t403 === 0);
if ($t404) { break 1; }
$t405 = __loadI6432U($l9 + 2344);
F85::run($t405);
} while (false);
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
$t406 = __loadI32($l9 + 2368);
$t407 = __loadI64($l9 + 2376);
$t408 = __loadI64($l9 + 2384);
F603::run($t406, $t407, $t408);
__storeI64($l28 + 16, 0);
__storeI64($l28 + 8, 0);
__storeI64($l28, 0);
break 2;
} while (false);
do {
$t409 = __loadI64($l9 + 2240);
$t410 = ($t409 === 0);
if ($t410) { break 1; }
$t411 = __loadI6432U($l9 + 2224);
F85::run($t411);
} while (false);
__storeI64($l26 + 16, 0);
__storeI64($l26 + 8, 0);
__storeI64($l26, 0);
do {
$t412 = __loadI64($l9 + 2264);
$t413 = ($t412 === 0);
if ($t413) { break 1; }
$t414 = __loadI6432U($l9 + 2248);
F85::run($t414);
} while (false);
__storeI64($l25 + 16, 0);
__storeI64($l25 + 8, 0);
__storeI64($l25, 0);
do {
$t415 = __loadI64($l9 + 2288);
$t416 = ($t415 === 0);
if ($t416) { break 1; }
$t417 = __loadI6432U($l9 + 2272);
F85::run($t417);
} while (false);
__storeI64($l21 + 16, 0);
__storeI64($l21 + 8, 0);
__storeI64($l21, 0);
do {
$t418 = __loadI64($l9 + 2312);
$t419 = ($t418 === 0);
if ($t419) { break 1; }
$t420 = __loadI6432U($l9 + 2296);
F85::run($t420);
} while (false);
__storeI64($l24 + 16, 0);
__storeI64($l24 + 8, 0);
__storeI64($l24, 0);
do {
$t421 = __loadI64($l9 + 2336);
$t422 = ($t421 === 0);
if ($t422) { break 1; }
$t423 = __loadI6432U($l9 + 2320);
F85::run($t423);
} while (false);
__storeI64($l20 + 16, 0);
__storeI64($l20 + 8, 0);
__storeI64($l20, 0);
do {
$t424 = __loadI64($l9 + 2360);
$t425 = ($t424 === 0);
if ($t425) { break 1; }
$t426 = __loadI6432U($l9 + 2344);
F85::run($t426);
} while (false);
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
$t427 = __loadI32($l9 + 2368);
$t428 = __loadI64($l9 + 2376);
$t429 = __loadI64($l9 + 2384);
F603::run($t427, $t428, $t429);
__storeI64($l28 + 16, 0);
__storeI64($l28 + 8, 0);
__storeI64($l28, 0);
$t430 = __loadI32($l0 + 5992);
$t431 = __loadI32($l9 + 2648);
$t432 = ($t430 !== $t431);
if ($t432) { break 1; }
$t433 = __loadF64($l9 + 2632);
$l2 = $t433;
$t434 = __loadF64($l0 + 5928);
$t435 = (((int)(($l2 > $t434))) === 0);
if ($t435) { break 1; }
__storeF64($l0 + 5928, $l2);
} while (false);
F725::run(($l9 + 1392) & 0xFFFFFFFF, $l23, 3);
do {
$t436 = __loadI328U($l9 + 1392);
$t437 = ($t436 !== 1);
if ($t437) { break 1; }
$t438 = __loadF64($l9 + 1408);
$t439 = __loadF64($l9 + 2552);
$t440 = (((int)(($t438 <= ($t439 + (0.5))))) === 0);
if ($t440) { break 1; }
$t441 = __loadF64($l9 + 1400);
$l2 = $t441;
do {
$t442 = __loadI32($l9 + 1396);
$l3 = $t442;
$t443 = __loadI32($l0 + 5992);
$l1 = $t443;
$t444 = ($l3 > $l1);
if ($t444) { break 1; }
$t445 = ($l3 !== $l1);
if ($t445) { break 2; }
$t446 = __loadF64($l0 + 5928);
$t447 = (((int)(($l2 > ($t446 + (0.01))))) === 0);
if ($t447) { break 2; }
} while (false);
__storeI32($l0 + 5992, $l3);
$t448 = __loadI64($l0 + 5456);
$t449 = !__ltu64($l3, $t448);
if ($t449) { break 3; }
$t450 = __loadI32($l0 + 5448);
$l3 = ($t450 + (__mul32($l3, 920))) & 0xFFFFFFFF;
$t451 = __loadI64((($l3 + 568) & 0xFFFFFFFF));
__storeI64($l9 + 144, $t451);
$t452 = __loadI64((($l3 + 576) & 0xFFFFFFFF));
__storeI64($l9 + 152, $t452);
$t453 = __loadI64((($l3 + 584) & 0xFFFFFFFF));
$l10 = $t453;
__storeI64($l9 + 160, $l10);
do {
do {
$t454 = ($l10 > 0);
if ($t454) { break 1; }
$t455 = ($l10 !== -5764607523034234880);
if ($t455) { break 2; }
} while (false);
F73::run(($l9 + 144) & 0xFFFFFFFF);
} while (false);
do {
$t456 = __loadI64($l0 + 5512);
$t457 = ($t456 < 1);
if ($t457) { break 1; }
F64::run($l12);
} while (false);
$t458 = __loadI64($l9 + 160);
__storeI64($l12 + 16, $t458);
$t459 = __loadI64($l9 + 152);
__storeI64($l12 + 8, $t459);
$t460 = __loadI64($l9 + 144);
__storeI64($l12, $t460);
__storeI328($l0 + 6038, 0);
__storeF64($l0 + 5928, $l2);
} while (false);
$t461 = __loadI328U($l9 + 2653);
$t462 = __loadI328U($l9 + 2654);
$l3 = $t461 | $t462;
do {
$t463 = __loadI328U($l0 + 6038);
$t464 = $t463;
if ($t464) { break 1; }
$t465 = __loadF64($l9 + 2592);
$t466 = F417::run($l0);
$t467 = F157::run($t465, $t466);
$l2 = $t467;
$t468 = __loadF64($l0 + 5928);
__storeF64($l0 + 5928, $l2 + $t468);
$t469 = __loadF64($l9 + 2592);
$t470 = F152::run(0.0, $t469 - $l2);
$t471 = __loadF64($l0 + 5952);
__storeF64($l0 + 5952, $t470 + $t471);
} while (false);
do {
do {
$t472 = $l3 & 1;
if ($t472) { break 1; }
$t473 = __loadF64($l0 + 5952);
$l46 = $t473;
$t474 = __loadF64($l9 + 2600);
$l2 = $t474;
break 2;
} while (false);
$t475 = __loadF64($l9 + 2600);
$l2 = $t475;
__storeF64($l0 + 5952, $l2);
$l46 = $l2;
} while (false);
$t476 = __loadF64($l9 + 2504);
$t477 = __loadF64($l9 + 2496);
$t478 = F152::run(0.0, ($t476 - $t477) - ($l46 - $l2));
$l47 = $t478;
$t479 = (((int)(($l47 > (0.5)))) === 0);
if ($t479) { break 7; }
$t480 = __loadI32($l0 + 5992);
$l33 = $t480;
$t481 = __loadI32($l9 + 2640);
$l1 = $t481;
$l41 = (int)(($l33 === $l1));
$t482 = ((($l3 | $l41) & 1) === 0);
if ($t482) { break 7; }
do {
$t483 = ($l41 === 0);
if ($t483) { break 1; }
$t484 = __loadF64($l0 + 5928);
$t485 = __loadF64($l9 + 2560);
$t486 = F152::run(0.0, $t484 - $t485);
$l2 = $t486;
break 5;
} while (false);
$t487 = __loadI64($l0 + 5456);
$l10 = $t487;
$t488 = __ltu64($l1, $l10);
if ($t488) { break 3; }
F48::run(832887811, 259);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(832887811, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(832887811, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l41 = ($l1 + 1) & 0xFFFFFFFF;
$t489 = ($l41 === 0);
if ($t489) { break 2; }
$l39 = $l41;
$l38 = __sub64($l10, $l39);
$l38 = (__ltu64($l10, $l38)) ? 0 : $l38;
$t490 = __loadI32($l0 + 5448);
$l1 = ($t490 + (__mul32($l1, 920))) & 0xFFFFFFFF;
$l3 = ($l1 + 1776) & 0xFFFFFFFF;
$l10 = __sub64((((($l33 > $l41)) ? $l33 : $l41)), $l39);
$t491 = __loadF64((($l1 + 856) & 0xFFFFFFFF));
$t492 = __loadF64($l0 + 5944);
$l46 = $t492;
$t493 = __loadF64($l9 + 2560);
$t494 = F152::run(0.0, ($t491 - $l46) - $t493);
$l2 = $t494;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t495 = ($l10 === 0);
if ($t495) { break 2; }
$t496 = ($l38 === 0);
if ($t496) { break 5; }
$l10 = __add64($l10, -1);
$l38 = __add64($l38, -1);
$t497 = __loadF64($l3);
$t498 = __loadF64($l0 + 5936);
$t499 = F152::run(0.0, ($t497 - $l46) - $t498);
$l2 = $l2 + $t499;
$l3 = ($l3 + 920) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t500 = __loadF64($l0 + 5928);
$t501 = __loadF64($l0 + 5936);
$t502 = F152::run(0.0, $t500 - $t501);
$l2 = $l2 + $t502;
} while (false);
$t503 = (((int)(($l47 > ($l2 + (0.02))))) === 0);
if ($t503) { break 3; }
$t504 = F417::run($l0);
$l46 = $t504;
$t505 = __loadF64($l0 + 5928);
$l49 = $t505;
do {
$l2 = $l47 - $l2;
$t506 = (((int)(($l2 <= ($l46 + (0.02))))) === 0);
if ($t506) { break 1; }
__storeI328($l0 + 6038, 0);
__storeF64($l0 + 5928, $l2 + $l49);
break 4;
} while (false);
$l3 = 0;
__storeI328($l0 + 6038, 0);
__storeF64($l0 + 5928, $l46 + $l49);
$l2 = $l2 - $l46;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t507 = (((int)(($l2 > (0.02)))) === 0);
if ($t507) { break 4; }
$t508 = ($l3 > 255);
if ($t508) { break 4; }
$t509 = F406::run($l0);
$t510 = (((int)(($t509 >= (1.0)))) === 0);
if ($t510) { break 4; }
F420::run($l0);
$t511 = F417::run($l0);
$l46 = $t511;
__storeI328($l0 + 6038, 0);
$t512 = F157::run($l2, $l46);
$l46 = $t512;
$t513 = __loadF64($l0 + 5928);
__storeF64($l0 + 5928, $l46 + $t513);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l2 = $l2 - $l46;
continue 1;
}
} while (false);
F45::run(832887811, 278);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(832887811, 286);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t514 = __loadF64($l9 + 2472);
__storeF64($l0 + 5936, $t514);
$t515 = __loadF64($l9 + 2480);
__storeF64($l0 + 5944, $t515);
do {
$t516 = __loadF64($l9 + 2496);
$t517 = (((int)(($t516 > (0.0)))) === 0);
if ($t517) { break 1; }
$t518 = F417::run($l0);
$l46 = $t518;
do {
$t519 = __loadF64($l9 + 2496);
$l2 = $t519;
$t520 = (((int)(($l2 > ($l46 + (0.02))))) === 0);
if ($t520) { break 1; }
$t521 = __loadI328U($l0 + 6038);
$t522 = $t521 & 1;
if ($t522) { break 1; }
F420::run($l0);
$t523 = __loadF64($l9 + 2496);
$l2 = $t523;
} while (false);
__storeI328($l0 + 6038, 0);
$t524 = __loadF64($l0 + 5928);
__storeF64($l0 + 5928, $t524 + $l2);
} while (false);
do {
do {
$t525 = __loadI64($l9 + 2400);
$l39 = $t525;
$t526 = ($l39 === 0);
if ($t526) { break 1; }
$l2 = 0.0;
$l1 = 0;
do {
$t527 = __loadI328U($l9 + 2657);
$t528 = ($t527 === 0);
if ($t528) { break 1; }
$t529 = __loadI32($l0 + 5992);
$t530 = __loadI32($l0 + 6000);
$t531 = ($t529 <= $t530);
if ($t531) { break 1; }
$t532 = __loadI328U($l9 + 2040);
$t533 = (($t532 & 255) === 0);
if ($t533) { break 1; }
$t534 = F411::run($l0);
$t535 = __loadF64($l0 + 5928);
$t536 = __loadF64($l9 + 2056);
$t537 = __loadF64($l9 + 2072);
$l2 = ($t534 + $t535) - ($t536 + $t537);
$l1 = 1;
$t538 = __loadI64($l9 + 2400);
$l39 = $t538;
} while (false);
$t539 = __loadI32($l9 + 2392);
$l41 = $t539;
__storeI64($l19, 0);
__storeI64($l19 + 8, 0);
$t540 = __loadI64($l9 + 2408);
$l38 = $t540;
__storeI64($l19 + 16, 0);
F603::run(0, 0, 0);
__storeI64($l19 + 16, 0);
__storeI64($l19 + 8, 0);
__storeI64($l19, 0);
$l10 = $l39;
$l3 = $l41;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t541 = ($l10 === 0);
if ($t541) { break 2; }
__copy($__bloodpdfEngineM, ($l9 + 1168) & 0xFFFFFFFF, $l3, 112);
do {
$t542 = ($l38 !== 0);
if ($t542) { break 1; }
$t543 = __loadI328U($l9 + 1168);
$t544 = ($t543 !== 1);
if ($t544) { break 1; }
F734::run(($l9 + 1168) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 1280) & 0xFFFFFFFF, ($l9 + 1168) & 0xFFFFFFFF, 112);
$t545 = __loadF64($l9 + 2464);
F564::run($l0, ($l9 + 1280) & 0xFFFFFFFF, $t545, $l1, $l2, $l4, $l5, $l6, $l7, $l8);
do {
$t546 = __loadI328U($l9 + 1280);
$t547 = ($t546 !== 1);
if ($t547) { break 1; }
F574::run(($l9 + 1280) & 0xFFFFFFFF);
} while (false);
$l10 = __add64($l10, -1);
$l3 = ($l3 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t548 = __loadI64(0 + 1298392);
$l10 = $t548;
$l40 = $l10 & 4294967295;
__storeI64(0 + 1298392, ((($l40 === 4294967295)) ? 4294967295 : (__add64($l40, 1))) | ($l10 & -4294967296));
F603::run($l41, ($l41) ? ((($l38 === 0)) ? $l39 : 0) : $l39, $l38);
__storeI6432(0 + 1298392, $l10);
break 2;
} while (false);
$t549 = __loadI32($l9 + 2392);
$t550 = __loadI64($l9 + 2408);
F603::run($t549, 0, $t550);
__storeI64($l19 + 16, 0);
__storeI64($l19 + 8, 0);
__storeI64($l19, 0);
} while (false);
$t551 = __loadI32($l9 + 2644);
__storeI32($l0 + 6000, $t551);
$t552 = __loadF64($l9 + 2576);
__storeF64($l0 + 5960, $t552);
$t553 = __loadF64($l9 + 2584);
__storeF64($l0 + 5968, $t553);
do {
do {
do {
do {
$t554 = __loadI328U($l9 + 2656);
$t555 = ($t554 !== 1);
if ($t555) { break 1; }
$t556 = __loadI32($l9 + 2640);
$l3 = $t556;
do {
$t557 = __loadI328U($l9 + 2662);
$t558 = ($t557 === 0);
if ($t558) { break 1; }
F686::run(($l9 + 168) & 0xFFFFFFFF, $l11);
$t559 = __loadI328U($l9 + 168);
$t560 = $t559;
if ($t560) { break 1; }
__copy($__bloodpdfEngineM, ($l9 + 928) & 0xFFFFFFFF, $l17, 240);
$t561 = __loadI32($l9 + 1156);
$l1 = $t561;
$l3 = (($l1 > $l3)) ? $l1 : $l3;
F687::run(($l9 + 928) & 0xFFFFFFFF);
} while (false);
$t562 = __loadI328U($l9 + 2040);
$l1 = $t562;
__copy($__bloodpdfEngineM, ($l9 + 33) & 0xFFFFFFFF, $l16, 111);
__fill($__bloodpdfEngineM, ($l9 + 2040) & 0xFFFFFFFF, 0, 112);
$t563 = ($l1 === 0);
if ($t563) { break 2; }
__copy($__bloodpdfEngineM, ($l9 + 824) & 0xFFFFFFFF, $l15, 104);
__fill($__bloodpdfEngineM, ($l9 + 33) & 0xFFFFFFFF, 0, 111);
$t564 = __loadF64($l9 + 2464);
$t565 = __loadI32($l9 + 2640);
$t566 = __loadF64($l9 + 2560);
$t567 = __loadI64($l9 + 2568);
$t568 = __loadI32($l9 + 2200);
$t569 = __loadI64($l9 + 2208);
$l10 = $t569;
$t570 = __loadF64($l9 + 2488);
$t571 = __loadF64($l9 + 2496);
$t572 = __loadI328U($l9 + 2658);
$t573 = __loadF64($l9 + 2528);
$t574 = __loadF64($l9 + 2544);
F688::run($l0, ($l9 + 824) & 0xFFFFFFFF, $t564, $t565, $t566, $t567, (($l10 === 0)) ? 1298624 : $t568, $l10, $t570, $t571, $t572, $t573, (int)(($t574 >= (0.0))), $l3);
$t575 = __loadI32($l9 + 856);
$t576 = __loadI64($l9 + 864);
$t577 = __loadI64($l9 + 872);
F476::run($t575, $t576, $t577);
$t578 = __loadI64($l9 + 2216);
$t579 = (((int)(($t578 === 0))) === 0);
if ($t579) { break 3; }
break 4;
} while (false);
do {
$t580 = __loadI328U($l9 + 2040);
$t581 = ($t580 !== 1);
if ($t581) { break 1; }
F574::run(($l9 + 2040) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l9 + 2040) & 0xFFFFFFFF, 0, 112);
$t582 = __loadI64($l9 + 2216);
$t583 = (((int)(($t582 === 0))) === 0);
if ($t583) { break 2; }
break 3;
} while (false);
__fill($__bloodpdfEngineM, ($l9 + 33) & 0xFFFFFFFF, 0, 111);
$t584 = __loadI64($l9 + 2216);
$t585 = ($t584 === 0);
if ($t585) { break 2; }
} while (false);
$t586 = __loadI6432U($l9 + 2200);
F85::run($t586);
} while (false);
__storeI64($l18 + 16, 0);
__storeI64($l18 + 8, 0);
__storeI64($l18, 0);
do {
$t587 = __loadI328U($l9 + 2661);
$t588 = ($t587 !== 1);
if ($t588) { break 1; }
$t589 = __loadI32($l0 + 6016);
$l3 = $t589;
$t590 = ($l3 === 0);
if ($t590) { break 1; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
__storeI32($l0 + 6016, $l3);
$t591 = $l3;
if ($t591) { break 1; }
$t592 = __loadI6432U($l0 + 5992);
F423::run($l0, $l4, $l5, $l6, $l7, $l8, $t592);
} while (false);
$t593 = __loadI328U($l9 + 2652);
F571::run($l0, $t593);
$t594 = __loadI64($l9 + 2672);
$l10 = $t594;
$t595 = ($l10 === 0);
if ($t595) { continue 1; }
do {
$t596 = __loadI32($l0 + 5992);
$l1 = $t596;
$t597 = __loadI32($l9 + 2664);
$l3 = ($t597 + (__mul32((($l10 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF;
$l41 = ($l3 + 4294967280) & 0xFFFFFFFF;
$t598 = __loadI32($l41);
$t599 = ($l1 === $t598);
if ($t599) { break 1; }
__storeI32($l41, $l1);
$t600 = __loadF64($l0 + 5928);
__storeF64((($l3 + 4294967264) & 0xFFFFFFFF), $t600);
continue 2;
} while (false);
$l3 = ($l3 + 4294967264) & 0xFFFFFFFF;
$t601 = __loadF64($l3);
$t602 = __loadF64($l0 + 5928);
$t603 = F152::run($t601, $t602);
__storeF64($l3, $t603);
continue 1;
}
} while (false);
$t604 = __loadI32($l9 + 2664);
$t605 = __loadI64($l9 + 2680);
F735::run($t604, $l10, $t605);
$__bloodpdfEngineG0 = ($l9 + 3072) & 0xFFFFFFFF;
}
}
