<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F538 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0.0;
$l55 = 0.0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l5 = ($__bloodpdfEngineG0 - 14960) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = ($l0 + 256) & 0xFFFFFFFF;
$l7 = ($l0 + 2712) & 0xFFFFFFFF;
$l8 = ($l0 + 2688) & 0xFFFFFFFF;
$l9 = ($l0 + 2664) & 0xFFFFFFFF;
$l10 = ($l0 + 2640) & 0xFFFFFFFF;
$l11 = ($l0 + 2616) & 0xFFFFFFFF;
$l12 = ($l0 + 2592) & 0xFFFFFFFF;
$l13 = ($l0 + 2568) & 0xFFFFFFFF;
$l14 = ($l0 + 2544) & 0xFFFFFFFF;
$l15 = ($l0 + 2520) & 0xFFFFFFFF;
$l16 = ($l0 + 2496) & 0xFFFFFFFF;
$l17 = ($l0 + 2472) & 0xFFFFFFFF;
$l18 = ($l0 + 2448) & 0xFFFFFFFF;
$l19 = ($l0 + 2424) & 0xFFFFFFFF;
$l20 = ($l0 + 2400) & 0xFFFFFFFF;
$l21 = ($l0 + 2376) & 0xFFFFFFFF;
$l22 = ($l0 + 2352) & 0xFFFFFFFF;
$l23 = ($l0 + 2328) & 0xFFFFFFFF;
$l24 = ($l0 + 2304) & 0xFFFFFFFF;
$l25 = ($l0 + 2280) & 0xFFFFFFFF;
$l26 = ($l0 + 2128) & 0xFFFFFFFF;
$l27 = ($l0 + 464) & 0xFFFFFFFF;
$l28 = ($l0 + 2000) & 0xFFFFFFFF;
$l29 = ($l0 + 1872) & 0xFFFFFFFF;
$l30 = ($l0 + 1744) & 0xFFFFFFFF;
$l31 = ($l0 + 1616) & 0xFFFFFFFF;
$l32 = ($l0 + 1488) & 0xFFFFFFFF;
$l33 = ($l0 + 1360) & 0xFFFFFFFF;
$l34 = ($l0 + 1232) & 0xFFFFFFFF;
$l35 = ($l0 + 2768) & 0xFFFFFFFF;
$l36 = ($l0 + 2760) & 0xFFFFFFFF;
$l37 = ($l0 + 2256) & 0xFFFFFFFF;
$t0 = __loadI64($l1 + 152);
$l38 = $t0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t1 = __loadI64($l4 + 8);
$l39 = $t1;
$t2 = ($l39 === 0);
if ($t2) { break 1; }
$t3 = __loadI32($l4);
$l40 = $t3;
$l39 = __add64($l39, -1);
$l41 = ($l40 + (((($l39 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t4 = __loadI32($l41);
$l42 = $t4;
do {
$t5 = ($l40 === 0);
if ($t5) { break 1; }
$t6 = __loadI64($l4 + 8);
$t7 = !__ltu64($l39, $t6);
if ($t7) { break 1; }
__storeI64($l4 + 8, $l39);
} while (false);
$l43 = $l42;
$t8 = !__ltu64($l43, $l38);
if ($t8) { continue 4; }
$t9 = __loadI32($l41 + 12);
$l44 = $t9;
$t10 = __loadI32($l41 + 8);
$l45 = $t10;
$t11 = __loadI32($l41 + 4);
$l41 = $t11;
do {
$t12 = __loadI32($l1 + 144);
$l46 = $t12;
$l47 = ($l46 + (__mul32($l42, 28))) & 0xFFFFFFFF;
$t13 = __loadI328U($l47 + 26);
$t14 = $t13;
if ($t14 === 0) { break 1; } elseif ($t14 === 1) { break 3; } else { break 4; }
} while (false);
$l48 = ($l46 + 24) & 0xFFFFFFFF;
$l49 = 0;
$l39 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l41 = ($l48 + (__mul32((($l39 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ($l38 === $l39);
if ($t15) { break 2; }
do {
$t16 = __loadI328U((($l41 + 2) & 0xFFFFFFFF));
$t17 = ($t16 !== 1);
if ($t17) { break 1; }
$t18 = __loadI64($l1 + 224);
$t19 = __loadI3216U($l41);
$l40 = $t19;
$t20 = !__ltu64($l40, $t18);
if ($t20) { break 4; }
$t21 = __loadI32($l1 + 216);
$l40 = ($t21 + (__mul32($l40, 24))) & 0xFFFFFFFF;
$t22 = __loadI64($l40 + 16);
$l50 = $t22;
$t23 = __loadI64($l40 + 8);
$l51 = (int)(($l50 < -6917529027641081856));
$l50 = ($l51) ? ((__shru64($l50, 56)) & 31) : $t23;
$t24 = ($l50 === 0);
if ($t24) { break 1; }
$t25 = __loadI32($l40);
$l40 = ($l51) ? $l40 : $t25;
$t26 = __loadI328S($l40);
$t27 = (__s32($t26) <= __s32(4294967231));
if ($t27) { break 5; }
$t28 = ($l50 !== 4);
if ($t28) { break 1; }
$t29 = __loadI32($l40);
$t30 = ($t29 === 1819112552);
if ($t30) { break 17; }
$t31 = __loadI32($l40);
$t32 = ($t31 === 1280136264);
if ($t32) { break 17; }
$t33 = __loadI32($l40);
$t34 = ($t33 === 2036625250);
if ($t34) { break 14; }
$t35 = __loadI32($l40);
$t36 = ($t35 === 1497648962);
if ($t36) { break 14; }
} while (false);
$l39 = __add64($l39, 1);
$l41 = ($l41 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F181::run(($l5 + 3000) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l5 + 11952) & 0xFFFFFFFF, ($l5 + 3000) & 0xFFFFFFFF, 2936);
__storeI328($l5 + 14803, 0);
do {
$l49 = $l49 & 1;
$t37 = $l49;
if ($t37) { break 1; }
__storeI64($l5 + 11944, 0);
__storeI64($l5 + 11936, 0);
__storeI64($l5 + 11928, 0);
__storeI64($l5 + 8912, 0);
__storeI64($l5 + 8904, 4);
__storeI32($l5 + 8900, 0);
__storeI32($l5 + 8896, 268280);
do {
$t38 = F492::run($l6, ($l5 + 8896) & 0xFFFFFFFF);
$l39 = $t38;
$t39 = (($l39 & 255) !== 1);
if ($t39) { break 1; }
$l39 = __shru64($l39, 32);
$t40 = __loadI64($l0 + 416);
$t41 = !__ltu64($l39, $t40);
if ($t41) { break 5; }
$t42 = __loadI32($l0 + 408);
$l40 = ($t42 + (__mul32((($l39 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t43 = __loadI32($l40);
$l41 = $t43;
$t44 = __loadI64($l40 + 8);
$l39 = $t44;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t45 = ($l39 === 0);
if ($t45) { break 2; }
$t46 = __loadI64($l0 + 392);
$t47 = __loadI32($l41);
$l40 = $t47;
$t48 = !__ltu64($l40, $t46);
if ($t48) { break 7; }
do {
$t49 = __loadI32($l0 + 384);
$l40 = ($t49 + (__mul32($l40, 144))) & 0xFFFFFFFF;
$t50 = __loadI328U($l40 + 136);
$t51 = $t50;
if ($t51) { break 1; }
$t52 = __loadI64($l40 + 8);
$t53 = ($t52 !== 1);
if ($t53) { break 1; }
$t54 = __loadI32($l40);
$t55 = F1374::run($t54);
$t56 = (($t55 & 1) === 0);
if ($t56) { break 1; }
F1375::run(($l5 + 11928) & 0xFFFFFFFF, $l40);
} while (false);
$l39 = __add64($l39, -1);
$l41 = ($l41 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t57 = __loadI32($l0 + 432);
$l41 = $t57;
$t58 = __loadI64($l0 + 440);
$l39 = $t58;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t59 = ($l39 === 0);
if ($t59) { break 2; }
$t60 = __loadI64($l0 + 392);
$t61 = __loadI32($l41);
$l40 = $t61;
$t62 = !__ltu64($l40, $t60);
if ($t62) { break 8; }
do {
$t63 = __loadI32($l0 + 384);
$l40 = ($t63 + (__mul32($l40, 144))) & 0xFFFFFFFF;
$t64 = __loadI328U($l40 + 136);
$t65 = $t64;
if ($t65) { break 1; }
$t66 = __loadI64($l40 + 8);
$t67 = ($t66 !== 1);
if ($t67) { break 1; }
$t68 = __loadI32($l40);
$l51 = $t68;
$t69 = __loadI64($l51 + 104);
$t70 = ($t69 !== 1);
if ($t70) { break 1; }
$t71 = __loadI32($l51 + 96);
$t72 = __loadI328U($t71);
$t73 = ($t72 !== 10);
if ($t73) { break 1; }
$t74 = __loadI64((($l51 + 32) & 0xFFFFFFFF));
$t75 = ($t74 !== 0);
if ($t75) { break 1; }
$t76 = __loadI64((($l51 + 56) & 0xFFFFFFFF));
$t77 = ($t76 !== 0);
if ($t77) { break 1; }
F1375::run(($l5 + 11928) & 0xFFFFFFFF, $l40);
} while (false);
$l39 = __add64($l39, -1);
$l41 = ($l41 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t78 = __loadI64($l5 + 11936);
$t79 = ($t78 === 0);
if ($t79) { break 1; }
__storeI64($l5 + 11920, 0);
__storeI64($l5 + 11912, 0);
__storeI64($l5 + 11904, 0);
F181::run(($l5 + 3000) & 0xFFFFFFFF);
$t80 = __loadF64($l0 + 2784);
$l52 = $t80;
$t81 = __loadF64($l0 + 2776);
$l53 = $t81;
$t82 = __loadF64($l0 + 2768);
$l54 = $t82;
$t83 = __loadF64($l0 + 2760);
$l55 = $t83;
__copy($__bloodpdfEngineM, ($l5 + 5960) & 0xFFFFFFFF, ($l5 + 3000) & 0xFFFFFFFF, 2936);
$t84 = F1072::run(($l5 + 11952) & 0xFFFFFFFF, ($l5 + 5960) & 0xFFFFFFFF, ($l5 + 11928) & 0xFFFFFFFF, $l1, $l42, $l27, $l55, $l54, $l53, $l52, $l53, $l52, ($l5 + 11904) & 0xFFFFFFFF, 0);
$l41 = $t84;
F918::run(($l5 + 5960) & 0xFFFFFFFF);
$t85 = __loadI32($l5 + 11904);
$t86 = __loadI64($l5 + 11912);
$t87 = __loadI64($l5 + 11920);
F417::run($t85, $t86, $t87);
$t88 = __loadI32($l5 + 11928);
$t89 = __loadI64($l5 + 11936);
$t90 = __loadI64($l5 + 11944);
F1176::run($t88, $t89, $t90);
$t91 = __loadF64($l5 + 14584);
$l52 = $t91;
__storeF64($l0 + 2760, $l52);
$t92 = __loadF64($l5 + 14592);
$l53 = $t92;
$t93 = __loadI328U($l5 + 14818);
__storeF64($l0 + 2768, ($t93) ? ($l52 * $l53) : $l53);
$l44 = ($l41 & 1) ? $l42 : $l44;
break 2;
} while (false);
$t94 = __loadI32($l5 + 11928);
$t95 = __loadI64($l5 + 11944);
F1176::run($t94, 0, $t95);
} while (false);
$l39 = 0;
__storeI64($l5 + 11896, 0);
__storeI64($l5 + 11888, 0);
__storeI64($l5 + 11880, 0);
__storeI64($l5 + 5952, 0);
__storeI64($l5 + 5944, 4);
$l41 = 0;
__storeI32($l5 + 5940, 0);
__storeI32($l5 + 5936, 263056);
$l50 = 0;
do {
$t96 = F492::run($l6, ($l5 + 5936) & 0xFFFFFFFF);
$l56 = $t96;
$t97 = (($l56 & 255) !== 1);
if ($t97) { break 1; }
$l39 = __shru64($l56, 32);
$t98 = __loadI64($l0 + 416);
$t99 = !__ltu64($l39, $t98);
if ($t99) { break 7; }
$t100 = __loadI32($l0 + 408);
$l41 = ($t100 + (__mul32((($l39 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t101 = __loadI32($l41);
$l57 = $t101;
$t102 = __loadI64($l41 + 8);
$l58 = $t102;
$l59 = 0;
$l39 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l41 = ($l57 + (((($l39 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t103 = ($l58 === $l39);
if ($t103) { break 2; }
$t104 = __loadI64($l0 + 392);
$t105 = __loadI32($l41);
$l40 = $t105;
$t106 = !__ltu64($l40, $t104);
if ($t106) { break 11; }
$t107 = __loadI32($l0 + 384);
$l40 = ($t107 + (__mul32($l40, 144))) & 0xFFFFFFFF;
$t108 = __loadI64($l40 + 8);
$l56 = $t108;
$l50 = __add64($l56, -1);
$t109 = __ltu64($l56, $l50);
if ($t109) { break 12; }
do {
do {
$t110 = __loadI32($l40);
$l51 = $t110;
$l48 = ($l50 & 0xFFFFFFFF);
$t111 = F1374::run(($l51 + (($l48 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$t112 = (($t111 & 1) === 0);
if ($t112) { break 1; }
$t113 = __ltu64(1, $l50);
if ($t113) { break 1; }
do {
$t114 = $l48;
if ($t114 === 0) { break 3; } elseif ($t114 === 1) { break 1; } else { break 3; }
} while (false);
$t115 = __loadI64($l51 + 16);
$l50 = $t115;
$t116 = __loadI64($l51 + 8);
$l48 = (int)(($l50 < -6917529027641081856));
$t117 = ((($l48) ? ((__shru64($l50, 56)) & 31) : $t116) !== 4);
if ($t117) { break 1; }
$t118 = __loadI32($l51);
$t119 = __loadI32((($l48) ? $l51 : $t118));
$t120 = ($t119 !== 1819112552);
if ($t120) { break 1; }
$t121 = F1374::run($l51);
$t122 = $t121 & 1;
if ($t122) { break 2; }
} while (false);
$l39 = __add64($l39, 1);
$l41 = ($l41 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l39 = __add64($l39, 1);
$t123 = __loadI328U($l40 + 136);
$l41 = $t123;
F1375::run(($l5 + 11880) & 0xFFFFFFFF, $l40);
$l59 = ($l41 ^ 1) | $l59;
continue 2;
} while (false);
break;
}
$t124 = $l59 & 1;
if ($t124) { break 10; }
$t125 = __loadI64($l5 + 11896);
$l39 = $t125;
$t126 = __loadI64($l5 + 11888);
$l50 = $t126;
$t127 = __loadI32($l5 + 11880);
$l41 = $t127;
} while (false);
F1176::run($l41, $l50, $l39);
$t128 = ($l49 === 0);
if ($t128) { break 10; }
F918::run(($l5 + 11952) & 0xFFFFFFFF);
break 11;
} while (false);
F41::run(203952207, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(203952207, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(203952207, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(203952207, 127);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(203952207, 161);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(203952207, 279);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(203952207, 286);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(203952207, 304);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__bloodpdfEngineM, ($l5 + 64) & 0xFFFFFFFF, ($l5 + 11952) & 0xFFFFFFFF, 2936);
F167::run(($l5 + 64) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l5 + 8944) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF, 2936);
__storeI64($l5 + 8936, 0);
__storeI64($l5 + 8928, 0);
__storeI64($l5 + 8920, 0);
$t129 = __loadF64($l0 + 2760);
$t130 = __loadF64($l0 + 2768);
$t131 = __loadF64($l0 + 2776);
$l52 = $t131;
$t132 = __loadF64($l0 + 2784);
$l53 = $t132;
$t133 = F1072::run(($l5 + 11952) & 0xFFFFFFFF, ($l5 + 8944) & 0xFFFFFFFF, ($l5 + 11880) & 0xFFFFFFFF, $l1, $l42, $l27, $t129, $t130, $l52, $l53, $l52, $l53, ($l5 + 8920) & 0xFFFFFFFF, 0);
$l41 = $t133;
$t134 = __loadI32($l5 + 8920);
$t135 = __loadI64($l5 + 8928);
$t136 = __loadI64($l5 + 8936);
F417::run($t134, $t135, $t136);
F918::run(($l5 + 8944) & 0xFFFFFFFF);
$t137 = __loadI32($l5 + 11880);
$t138 = __loadI64($l5 + 11888);
$t139 = __loadI64($l5 + 11896);
F1176::run($t137, $t138, $t139);
$l44 = ($l41 & 1) ? $l42 : $l44;
} while (false);
__copy($__bloodpdfEngineM, ($l5 + 3000) & 0xFFFFFFFF, ($l5 + 11952) & 0xFFFFFFFF, 2936);
$t140 = F168::run($l3, ($l5 + 3000) & 0xFFFFFFFF);
$l40 = $t140;
$t141 = __loadI64($l0 + 2264);
$l39 = $t141;
$t142 = !__ltu64($l43, $l39);
if ($t142) { break 2; }
$t143 = __loadI32($l0 + 2256);
$l41 = $t143;
do {
$t144 = __loadI64($l0 + 2272);
$t145 = ($t144 !== 0);
if ($t145) { break 1; }
__storeI64($l5 + 14936, 0);
__storeI64($l5 + 14952, 0);
__storeI64($l5 + 14944, $l39);
__storeI32($l5 + 14936, $l41);
F169::run(($l5 + 14936) & 0xFFFFFFFF, $l39, $l39, 407904415);
$t146 = __loadI32($l5 + 14936);
$l41 = $t146;
__storeI32($l37, $l41);
$t147 = __loadI64($l5 + 14944);
__storeI64($l37 + 8, $t147);
$t148 = __loadI64($l5 + 14952);
__storeI64($l37 + 16, $t148);
} while (false);
__storeI32((($l41 + (($l42 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l40);
} while (false);
$t149 = ($l45 > 127);
if ($t149) { continue 8; }
do {
$t150 = __loadI32($l0 + 2736);
$t151 = ($t150 === 0);
if ($t151) { break 1; }
$t152 = __loadI64($l0 + 2744);
$t153 = ($t152 === 0);
if ($t153) { break 1; }
__storeI64($l0 + 2744, 0);
} while (false);
$l41 = ($l47 + 4) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t154 = __loadI32($l41);
$l41 = $t154;
$t155 = ($l41 === 4294967295);
if ($t155) { break 2; }
$t156 = __loadI32($l0 + 2736);
$l40 = $t156;
do {
$t157 = __loadI64($l0 + 2744);
$l39 = $t157;
$t158 = __loadI64($l0 + 2752);
$l50 = $t158;
$t159 = __ltu64($l39, $l50);
if ($t159) { break 1; }
F68::run(($l5 + 16) & 0xFFFFFFFF, $l40, $l39, $l50, 4, 407904415);
$t160 = __loadI32($l5 + 16);
$l40 = $t160;
$t161 = __loadI64($l5 + 24);
$l50 = $t161;
__storeI64($l0 + 2736, 0);
__storeI64($l0 + 2752, $l50);
__storeI32($l0 + 2736, $l40);
} while (false);
__storeI32((($l40 + (((($l39 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l41);
__storeI64($l0 + 2744, __add64($l39, 1));
$t162 = !__ltu64($l41, $l38);
if ($t162) { break 4; }
$l41 = ((($l46 + (__mul32($l41, 28))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l48 = ($l45 + 1) & 0xFFFFFFFF;
$t163 = __loadI64($l4 + 8);
$l50 = $t163;
$l40 = ((($l50 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
$t164 = __loadI64($l0 + 2744);
$l39 = $t164;
$l46 = ((((($l39 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t165 = __loadI64($l4 + 16);
$l56 = $t165;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t166 = ($l39 === 0);
if ($t166) { continue 9; }
$t167 = __loadI32($l0 + 2736);
$t168 = __loadI32((($t167 + $l46) & 0xFFFFFFFF));
$l51 = $t168;
$t169 = __loadI32($l4);
$l41 = $t169;
do {
$t170 = __ltu64($l50, $l56);
if ($t170) { break 1; }
F68::run($l5, $l41, $l50, $l56, 16, 407904415);
$t171 = __loadI32($l5);
$l41 = $t171;
$t172 = __loadI64($l5 + 8);
$l56 = $t172;
__storeI64($l4, 0);
__storeI64($l4 + 16, $l56);
__storeI32($l4, $l41);
} while (false);
$l41 = ($l41 + $l40) & 0xFFFFFFFF;
__storeI32($l41, $l51);
$l50 = __add64($l50, 1);
__storeI64($l4 + 8, $l50);
__storeI32((($l41 + 12) & 0xFFFFFFFF), $l44);
__storeI32((($l41 + 8) & 0xFFFFFFFF), $l48);
__storeI32((($l41 + 4) & 0xFFFFFFFF), $l42);
$l39 = __add64($l39, -1);
$l46 = ($l46 + 4294967292) & 0xFFFFFFFF;
$l40 = ($l40 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(203952207, 386);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(203952207, 425);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l39 = __add64($l39, 1);
$l49 = 1;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l5 + 14960) & 0xFFFFFFFF;
return;
} while (false);
$t173 = __loadF64($l0 + 2776);
$t174 = __loadF64($l0 + 2784);
$t175 = F1181::run($l1, $l2, $l0, $l42, $l41, $l44, 437376, 0, $l36, $l35, $t173, $t174, $l3, $l37, $l34, $l33, $l32, $l31, $l30, $l29, $l28, $l27, $l26, $l25, $l24, $l23, $l22, $l21, $l20, $l19, $l18, $l17, $l16, $l15, $l14, $l13, $l12, $l11, $l10, $l9, $l8, $l7);
$l41 = $t175;
F447::run(0, 0, 0);
$t176 = ($l45 > 127);
if ($t176) { continue 2; }
$l44 = ($l41 & 1) ? $l42 : $l44;
$t177 = __loadI32($l47 + 4);
$l41 = $t177;
$t178 = ($l41 === 4294967295);
if ($t178) { continue 2; }
do {
$t179 = __loadI64($l0 + 2264);
$t180 = !__ltu64($l43, $t179);
if ($t180) { break 1; }
$t181 = __loadI32($l0 + 2256);
$t182 = __loadI32((($t181 + (($l42 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l48 = $t182;
do {
$t183 = __loadI32($l0 + 2736);
$t184 = ($t183 === 0);
if ($t184) { break 1; }
$t185 = __loadI64($l0 + 2744);
$t186 = ($t185 === 0);
if ($t186) { break 1; }
__storeI64($l0 + 2744, 0);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t187 = ($l41 === 4294967295);
if ($t187) { break 1; }
$l39 = $l41;
$t188 = !__ltu64($l39, $l38);
if ($t188) { break 2; }
do {
$l40 = ($l46 + (__mul32($l41, 28))) & 0xFFFFFFFF;
$t189 = __loadI328U($l40 + 26);
$t190 = ($t189 !== 1);
if ($t190) { break 1; }
$t191 = __loadI32($l0 + 2736);
$l51 = $t191;
do {
$t192 = __loadI64($l0 + 2744);
$l39 = $t192;
$t193 = __loadI64($l0 + 2752);
$l50 = $t193;
$t194 = __ltu64($l39, $l50);
if ($t194) { break 1; }
F68::run(($l5 + 48) & 0xFFFFFFFF, $l51, $l39, $l50, 4, 407904415);
$t195 = __loadI32($l5 + 48);
$l51 = $t195;
$t196 = __loadI64($l5 + 56);
$l50 = $t196;
__storeI64($l0 + 2736, 0);
__storeI64($l0 + 2752, $l50);
__storeI32($l0 + 2736, $l51);
} while (false);
__storeI32((($l51 + (((($l39 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l41);
__storeI64($l0 + 2744, __add64($l39, 1));
break 5;
} while (false);
$t197 = __loadI64($l0 + 2264);
$l50 = $t197;
$t198 = __ltu64($l39, $l50);
if ($t198) { break 3; }
F41::run(203952207, 627);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l48 = ($l45 + 1) & 0xFFFFFFFF;
$t199 = __loadI64($l4 + 8);
$l50 = $t199;
$l40 = ((($l50 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
$t200 = __loadI64($l0 + 2744);
$l39 = $t200;
$l46 = ((((($l39 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t201 = __loadI64($l4 + 16);
$l56 = $t201;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t202 = ($l39 === 0);
if ($t202) { continue 8; }
$t203 = __loadI32($l0 + 2736);
$t204 = __loadI32((($t203 + $l46) & 0xFFFFFFFF));
$l51 = $t204;
$t205 = __loadI32($l4);
$l41 = $t205;
do {
$t206 = __ltu64($l50, $l56);
if ($t206) { break 1; }
F68::run(($l5 + 32) & 0xFFFFFFFF, $l41, $l50, $l56, 16, 407904415);
$t207 = __loadI32($l5 + 32);
$l41 = $t207;
$t208 = __loadI64($l5 + 40);
$l56 = $t208;
__storeI64($l4, 0);
__storeI64($l4 + 16, $l56);
__storeI32($l4, $l41);
} while (false);
$l41 = ($l41 + $l40) & 0xFFFFFFFF;
__storeI32($l41, $l51);
$l50 = __add64($l50, 1);
__storeI64($l4 + 8, $l50);
__storeI32((($l41 + 12) & 0xFFFFFFFF), $l44);
__storeI32((($l41 + 8) & 0xFFFFFFFF), $l48);
__storeI32((($l41 + 4) & 0xFFFFFFFF), $l42);
$l39 = __add64($l39, -1);
$l46 = ($l46 + 4294967292) & 0xFFFFFFFF;
$l40 = ($l40 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(203952207, 621);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t209 = __loadI32($l0 + 2256);
$l51 = $t209;
do {
$t210 = __loadI64($l0 + 2272);
$t211 = ($t210 !== 0);
if ($t211) { break 1; }
__storeI64($l5 + 14888, 0);
__storeI64($l5 + 14904, 0);
__storeI64($l5 + 14896, $l50);
__storeI32($l5 + 14888, $l51);
F169::run(($l5 + 14888) & 0xFFFFFFFF, $l50, $l50, 407904415);
$t212 = __loadI32($l5 + 14888);
$l51 = $t212;
__storeI32($l37, $l51);
$t213 = __loadI64($l5 + 14896);
__storeI64($l37 + 8, $t213);
$t214 = __loadI64($l5 + 14904);
__storeI64($l37 + 16, $t214);
} while (false);
__storeI32((($l51 + (($l41 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l48);
} while (false);
$t215 = __loadI32($l40 + 8);
$l41 = $t215;
continue 1;
}
} while (false);
F41::run(203952207, 594);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t216 = __loadI64($l0 + 2264);
$l39 = $t216;
$t217 = !__ltu64($l41, $l39);
if ($t217) { break 1; }
$t218 = !__ltu64($l43, $l39);
if ($t218) { break 3; }
$t219 = __loadI32($l0 + 2256);
$l40 = $t219;
$t220 = __loadI32((($l40 + (($l41 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l41 = $t220;
do {
$t221 = __loadI64($l0 + 2272);
$t222 = ($t221 !== 0);
if ($t222) { break 1; }
__storeI64($l5 + 14912, 0);
__storeI64($l5 + 14928, 0);
__storeI64($l5 + 14920, $l39);
__storeI32($l5 + 14912, $l40);
F169::run(($l5 + 14912) & 0xFFFFFFFF, $l39, $l39, 407904415);
$t223 = __loadI32($l5 + 14912);
$l40 = $t223;
__storeI32($l37, $l40);
$t224 = __loadI64($l5 + 14920);
__storeI64($l37 + 8, $t224);
$t225 = __loadI64($l5 + 14928);
__storeI64($l37 + 16, $t225);
} while (false);
__storeI32((($l40 + (($l42 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l41);
continue 2;
} while (false);
break;
}
F41::run(203952207, 479);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(203952207, 474);
throw new \RuntimeException('wasm trap: unreachable');
}
}
