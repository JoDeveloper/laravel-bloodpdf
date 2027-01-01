<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2360 {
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
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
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
$l3 = ($__bloodpdfEngineG0 - 2944) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
$t0 = __loadI64($l0 + 5624);
$l4 = $t0;
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$l5 = -1;
$t3 = __loadI32($l0 + 5616);
$l6 = $t3;
$l7 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = __add64($l5, 1);
$t4 = ($l4 === $l5);
if ($t4) { break 2; }
$t5 = __loadI328U($l7);
$l8 = $t5;
$l7 = ($l7 + 624) & 0xFFFFFFFF;
$t6 = ($l8 !== 26);
if ($t6) { continue 1; }
break;
}
__storeI64($l3 + 2888, 0);
__storeI64($l3 + 2880, 0);
__storeI64($l3 + 2872, 0);
$l9 = ($l1 + 72) & 0xFFFFFFFF;
$l10 = ($l0 + 8) & 0xFFFFFFFF;
$l11 = ($l0 + 5880) & 0xFFFFFFFF;
$l12 = ($l0 + 1) & 0xFFFFFFFF;
$l13 = ($l0 + 5904) & 0xFFFFFFFF;
$l14 = ((($l3 + 2800) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l15 = ($l3 + 7) & 0xFFFFFFFF;
$l16 = $l4;
$l17 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l5 = $l17;
$t7 = ($l5 === $l4);
if ($t7) { break 1; }
$t8 = __ltu64($l5, $l16);
if ($t8) { break 2; }
F48::run(946600649, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = __loadI64($l3 + 2888);
$t10 = ($t9 === 0);
if ($t10) { break 8; }
$t11 = __loadI6432U($l3 + 2872);
F85::run($t11);
break 8;
} while (false);
$l17 = __add64($l5, 1);
do {
do {
do {
do {
do {
$l19 = __mul32((($l5 & 0xFFFFFFFF)), 624);
$l8 = ($l6 + $l19) & 0xFFFFFFFF;
$t12 = __loadI328U($l8);
$l7 = $t12;
$t13 = ($l7 + 4294967294) & 0xFFFFFFFF;
if ($t13 === 0) { break 2; } elseif ($t13 === 1) { break 3; } else { break 1; }
} while (false);
$t14 = ($l7 === 11);
if ($t14) { break 3; }
$t15 = ($l7 !== 26);
if ($t15) { continue 5; }
$t16 = $l18;
if ($t16) { continue 5; }
$t17 = __loadF64($l8 + 32);
$l20 = $t17;
$t18 = ($l20 <= (0.0));
if ($t18) { continue 5; }
$t19 = __loadF64($l8 + 40);
$l21 = $t19;
$t20 = ($l21 <= (0.0));
if ($t20) { continue 5; }
$t21 = __loadF64($l8 + 24);
$l22 = $t21;
$t22 = __loadF64($l8 + 16);
$l23 = $t22;
$t23 = __loadI32($l8 + 8);
$l24 = $t23;
$l18 = 0;
$t24 = ($l5 === 0);
if ($t24) { continue 5; }
do {
$t25 = __loadI328U((($l8 + 4294966672) & 0xFFFFFFFF));
$l7 = $t25;
$t26 = ($l7 !== 12);
if ($t26) { break 1; }
$l7 = 4294966704;
$l18 = 4294966696;
$l25 = 4294966688;
$l26 = 4294966680;
break 5;
} while (false);
$l18 = 0;
$t27 = ($l5 === 1);
if ($t27) { continue 5; }
$l18 = 0;
$t28 = $l7;
if ($t28) { continue 5; }
$l18 = 0;
$t29 = __loadI328U((($l8 + 4294966048) & 0xFFFFFFFF));
$t30 = ($t29 !== 12);
if ($t30) { continue 5; }
$l7 = 4294966080;
$l18 = 4294966072;
$l25 = 4294966064;
$l26 = 4294966056;
break 4;
} while (false);
$t31 = F74::run(($l3 + 2872) & 0xFFFFFFFF, 4, 1893201299);
__storeI32($t31, $l18);
continue 4;
} while (false);
$t32 = __loadI64($l3 + 2880);
$l5 = $t32;
$t33 = ($l5 === 0);
if ($t33) { continue 3; }
$l5 = __add64($l5, -1);
__storeI64($l3 + 2880, $l5);
$t34 = __loadI32($l3 + 2872);
$t35 = __loadI32((($t34 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l18 = $t35;
continue 3;
} while (false);
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$t36 = $l18;
if ($t36) { continue 2; }
F45::run(946600649, 65);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t37 = __loadF64((($l8 + $l25) & 0xFFFFFFFF));
$l27 = $t37;
$t38 = __loadF64((($l8 + $l18) & 0xFFFFFFFF));
$l28 = $t38;
$t39 = __loadF64((($l8 + $l7) & 0xFFFFFFFF));
$l29 = $t39;
do {
$t40 = __loadF64((($l8 + $l26) & 0xFFFFFFFF));
$l30 = $t40;
$t41 = (((int)(($l23 >= ($l30 + (-0.5))))) === 0);
if ($t41) { break 1; }
$t42 = (((int)(($l22 >= ($l27 + (-0.5))))) === 0);
if ($t42) { break 1; }
$t43 = (((int)((($l23 + $l20) <= (($l28 + $l30) + (0.5))))) === 0);
if ($t43) { break 1; }
$l18 = 0;
$t44 = (($l22 + $l21) <= (($l29 + $l27) + (0.5)));
if ($t44) { continue 2; }
} while (false);
$l31 = -1;
$l7 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = ($l7 + 96) & 0xFFFFFFFF;
$l31 = __add64($l31, 1);
$t45 = ($l2 === $l31);
if ($t45) { continue 3; }
$t46 = __loadI32($l7);
$l18 = $t46;
$l7 = $l8;
$t47 = ($l18 !== $l24);
if ($t47) { continue 1; }
break;
}
$l18 = 0;
$l8 = ($l8 + 4294967128) & 0xFFFFFFFF;
$t48 = __loadI328U($l8 + 88);
$t49 = ($t48 !== 1);
if ($t49) { continue 1; }
$l18 = 0;
$t50 = __loadI32($l8 + 76);
$l25 = $t50;
$t51 = ($l25 === 0);
if ($t51) { continue 1; }
$t52 = __loadI32($l8 + 80);
$l26 = $t52;
$l32 = $l25;
$l33 = __mul64($l26, $l32);
$l18 = 0;
$t53 = ($l26 === 0);
if ($t53) { continue 1; }
$l18 = 0;
$t54 = __ltu64(524288, $l33);
if ($t54) { continue 1; }
$l34 = (float)$l25;
$l35 = __fdiv($l34, $l20);
$t55 = F375::run(\floor(((($l30 - $l23) * $l35) + (1.0E-6))), 0.0, $l34);
$l36 = $t55;
$l37 = (float)$l26;
$l38 = __fdiv($l37, $l21);
$t56 = F375::run(\floor(((($l27 - $l22) * $l38) + (1.0E-6))), 0.0, $l37);
$l39 = $t56;
$t57 = F375::run(\ceil((((($l28 + $l30) - $l23) * $l35) + (-1.0E-6))), 0.0, $l34);
$l30 = $t57;
$t58 = F375::run(\ceil((((($l29 + $l27) - $l22) * $l38) + (-1.0E-6))), 0.0, $l37);
$l27 = $t58;
$l18 = 0;
$l7 = __sat_u32($l30);
$l40 = __sat_u32($l36);
$t59 = ($l7 <= $l40);
if ($t59) { continue 1; }
$l18 = 0;
$l41 = __sat_u32($l27);
$l42 = __sat_u32($l39);
$t60 = ($l41 <= $l42);
if ($t60) { continue 1; }
$l43 = ($l41 - $l42) & 0xFFFFFFFF;
do {
$l41 = ($l7 - $l40) & 0xFFFFFFFF;
$t61 = ($l41 !== $l25);
if ($t61) { break 1; }
$l18 = 0;
$t62 = ($l43 === $l26);
if ($t62) { continue 2; }
} while (false);
break;
}
$t63 = __loadI32($l0 + 5904);
$l7 = $t63;
$t64 = __loadI64($l0 + 5912);
$l31 = $t64;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t65 = ($l31 === 0);
if ($t65) { break 2; }
do {
do {
$t66 = __loadI32($l7);
$t67 = ($t66 !== $l24);
if ($t67) { break 1; }
$t68 = __loadI32((($l7 + 4) & 0xFFFFFFFF));
$t69 = ($t68 !== $l40);
if ($t69) { break 1; }
$t70 = __loadI32((($l7 + 8) & 0xFFFFFFFF));
$t71 = ($t70 !== $l42);
if ($t71) { break 1; }
$t72 = __loadI32((($l7 + 12) & 0xFFFFFFFF));
$t73 = ($t72 !== $l41);
if ($t73) { break 1; }
$t74 = __loadI32((($l7 + 16) & 0xFFFFFFFF));
$t75 = ($t74 === $l43);
if ($t75) { break 2; }
} while (false);
$l31 = __add64($l31, -1);
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t76 = __loadI32($l7 + 20);
$l18 = $t76;
$t77 = $l18;
if ($t77) { break 2; }
} while (false);
$t78 = F378::run($l1, $l2);
$l7 = ($t78 + 1) & 0xFFFFFFFF;
$t79 = ($l7 === 0);
if ($t79) { break 2; }
do {
$t80 = __loadI32($l0 + 6028);
$l18 = $t80;
$t81 = ($l18 >= $l7);
if ($t81) { break 1; }
__storeI32($l0 + 6028, $l7);
$l18 = $l7;
} while (false);
$t82 = __loadI328U($l8 + 93);
$t83 = ($t82 !== 8);
if ($t83) { continue 3; }
$t84 = __loadI64((($l8 + 56) & 0xFFFFFFFF));
$t85 = ($t84 !== 0);
if ($t85) { continue 3; }
$t86 = __loadI64((($l8 + 32) & 0xFFFFFFFF));
$t87 = ($t86 !== 0);
if ($t87) { continue 3; }
$t88 = __loadI32($l8 + 84);
$t89 = $t88;
if ($t89) { continue 3; }
$t90 = __loadI328U($l8 + 89);
$l44 = $t90;
$t91 = ($l44 > 1);
if ($t91) { continue 3; }
$l7 = ($l40 + $l41) & 0xFFFFFFFF;
$t92 = ($l7 < $l40);
if ($t92) { break 4; }
$t93 = ($l7 > $l25);
if ($t93) { continue 3; }
$l7 = ($l42 + $l43) & 0xFFFFFFFF;
$t94 = ($l7 < $l42);
if ($t94) { break 5; }
$t95 = ($l7 > $l26);
if ($t95) { continue 3; }
$t96 = ((int)(($l41 === $l25))) & ((int)(($l43 === $l26)));
if ($t96) { continue 3; }
$l31 = (($l44 === 1)) ? 3 : 1;
F1911::run($l3, $l8, $l33, $l31);
$t97 = __loadI328U($l3);
$t98 = ($t97 === 0);
if ($t98) { continue 3; }
$t99 = __loadI64($l3 + 24);
$l45 = $t99;
$t100 = __loadI64($l3 + 16);
$l33 = $t100;
$t101 = __loadI32($l3 + 8);
$l6 = $t101;
$l46 = $l41;
$l47 = __mul64($l31, $l46);
$l16 = $l43;
F97::run(($l3 + 2920) & 0xFFFFFFFF, __mul64($l47, $l16));
$l48 = __mul64($l31, $l32);
$l7 = ($l31 & 0xFFFFFFFF);
$l8 = __mul32($l25, $l7);
$l7 = ($l6 + (__mul32((($l40 + (__mul32($l42, $l25))) & 0xFFFFFFFF), $l7))) & 0xFFFFFFFF;
$l31 = __mul64($l31, (__add64((__add64((__mul64($l42, $l32)), $l40)), $l46)));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t102 = ($l16 === 0);
if ($t102) { break 2; }
do {
$t103 = __ltu64($l33, $l31);
if ($t103) { break 1; }
F1217::run(($l3 + 2920) & 0xFFFFFFFF, (($l33 === 0)) ? 1298624 : $l7, $l47);
$l16 = __add64($l16, -1);
$l31 = __add64($l31, $l48);
$l7 = ($l7 + $l8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1609232908, 163);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t104 = ($l45 === 0);
if ($t104) { break 1; }
F85::run($l6);
} while (false);
$t105 = __loadI32($l3 + 2920);
$l7 = $t105;
$t106 = __loadI64($l3 + 2928);
$l16 = $t106;
F306::run(($l3 + 2896) & 0xFFFFFFFF, (($l16 === 0)) ? 1298624 : $l7, $l16);
do {
$t107 = __loadI64($l3 + 2936);
$t108 = ($t107 === 0);
if ($t108) { break 1; }
F85::run($l7);
} while (false);
__fill($__bloodpdfEngineM, $l14, 0, 48);
$t109 = __loadI64($l3 + 2912);
__storeI64($l3 + 2816, $t109);
$t110 = __loadI64($l3 + 2904);
__storeI64($l3 + 2808, $t110);
$t111 = __loadI64($l3 + 2896);
__storeI64($l3 + 2800, $t111);
$l7 = ($l18 + 1) & 0xFFFFFFFF;
$t112 = ($l7 === 0);
if ($t112) { break 6; }
__storeI32($l0 + 6028, $l7);
$t113 = __loadI328U($l0);
$l8 = $t113;
__storeI328($l0, 0);
do {
$t114 = ($l8 === 0);
if ($t114) { break 1; }
$t115 = __loadI64($l0 + 2800);
$l16 = $t115;
$t116 = __loadI32($l0 + 2796);
$l8 = $t116;
__copy($__bloodpdfEngineM, $l15, $l10, 2788);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l12, $l3, 2795);
__storeI64($l0 + 2800, $l16);
__storeI32($l0 + 2796, (($l8 > $l7)) ? $l8 : $l7);
} while (false);
$t117 = F74::run($l13, 24, 1893201299);
$l7 = $t117;
__storeI32($l7 + 20, $l18);
__storeI32($l7 + 16, $l43);
__storeI32($l7 + 12, $l41);
__storeI32($l7 + 8, $l42);
__storeI32($l7 + 4, $l40);
__storeI32($l7, $l24);
$t118 = F68::run($l11, 96, 1893201299);
$l7 = $t118;
__copy($__bloodpdfEngineM, $l7, ($l3 + 2800) & 0xFFFFFFFF, 72);
__storeI3216($l7 + 94, 0);
__storeI32($l7 + 90, 134217984);
__storeI328($l7 + 89, $l44);
__storeI328($l7 + 88, 1);
__storeI32($l7 + 84, 0);
__storeI32($l7 + 80, $l43);
__storeI32($l7 + 76, $l41);
__storeI32($l7 + 72, $l18);
$t119 = __loadI64($l0 + 5624);
$l16 = $t119;
$t120 = __loadI32($l0 + 5616);
$l6 = $t120;
} while (false);
$t121 = !__ltu64($l5, $l16);
if ($t121) { break 6; }
$l21 = __fdiv($l21, $l37);
$l27 = $l21 * ((float)$l43);
$l20 = __fdiv($l20, $l34);
$l30 = $l20 * ((float)$l41);
$l21 = $l22 + ($l21 * ((float)$l42));
$l20 = $l23 + ($l20 * ((float)$l40));
do {
$t122 = __loadI64($l0 + 5632);
$t123 = ($t122 !== 0);
if ($t123) { break 1; }
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, $l16);
__storeI32($l3 + 4, 0);
__storeI32($l3, $l6);
F335::run($l3, $l16, $l16, 1893201299);
$t124 = __loadI32($l3);
$l6 = $t124;
$t125 = __loadI64($l3 + 8);
$l16 = $t125;
$t126 = __loadI64($l3 + 16);
__storeI64($l0 + 5632, $t126);
__storeI64($l0 + 5624, $l16);
__storeI32($l0 + 5620, 0);
__storeI32($l0 + 5616, $l6);
} while (false);
$l7 = ($l6 + $l19) & 0xFFFFFFFF;
F336::run($l7);
__storeF64($l7 + 40, $l27);
__storeF64($l7 + 32, $l30);
__storeF64($l7 + 24, $l21);
__storeF64($l7 + 16, $l20);
__storeI32($l7 + 8, $l18);
__storeI328($l7, 26);
continue 2;
} while (false);
break;
}
F45::run(946600649, 402);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1609232908, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1609232908, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(946600649, 433);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(946600649, 521);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l3 + 2944) & 0xFFFFFFFF;
}
}
