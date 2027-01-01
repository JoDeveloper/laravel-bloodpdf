<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2336 {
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
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
if (($addr = $l0 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$l5 = -1;
if (($addr = $l0 + 2808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
$l7 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$t4 = ($l4 === $l5);
if ($t4) { break 2; }
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t5;
$l7 = ($l7 + 624) & 0xFFFFFFFF;
$t6 = ($l8 !== 26);
if ($t6) { continue 1; }
break;
}
__storeI64($l3 + 88, 0);
__storeI64($l3 + 80, 0);
__storeI64($l3 + 72, 0);
$l9 = ($l1 + 72) & 0xFFFFFFFF;
$l10 = ($l0 + 3096) & 0xFFFFFFFF;
$l11 = ($l0 + 3120) & 0xFFFFFFFF;
$l12 = ($l3 + 24) & 0xFFFFFFFF;
$l13 = $l4;
$l14 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l5 = $l14;
$t7 = ($l5 === $l4);
if ($t7) { break 1; }
$t8 = (($l5 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
F48::run(946600649, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 === 0);
if ($t10) { break 8; }
$t11 = __loadI6432U($l3 + 72);
F85::run($t11);
break 8;
} while (false);
$l14 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
do {
do {
do {
do {
do {
$l16 = __mul32((($l5 & 0xFFFFFFFF)), 624);
$l8 = ($l6 + $l16) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t12;
$t13 = ($l7 + 4294967294) & 0xFFFFFFFF;
if ($t13 === 0) { break 2; } elseif ($t13 === 1) { break 3; } else { break 1; }
} while (false);
$t14 = ($l7 === 11);
if ($t14) { break 3; }
$t15 = ($l7 !== 26);
if ($t15) { continue 5; }
$t16 = $l15;
if ($t16) { continue 5; }
if (($addr = $l8 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t17;
$t18 = ($l17 <= (0.0));
if ($t18) { continue 5; }
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t19;
$t20 = ($l18 <= (0.0));
if ($t20) { continue 5; }
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t21;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t22;
if (($addr = $l8 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t23;
$l15 = 0;
$t24 = ($l5 === 0);
if ($t24) { continue 5; }
do {
$t25 = __loadI328U((($l8 + 4294966672) & 0xFFFFFFFF));
$l7 = $t25;
$t26 = ($l7 !== 12);
if ($t26) { break 1; }
$l7 = 4294966704;
$l15 = 4294966696;
$l22 = 4294966688;
$l23 = 4294966680;
break 5;
} while (false);
$l15 = 0;
$t27 = ($l5 === 1);
if ($t27) { continue 5; }
$l15 = 0;
$t28 = $l7;
if ($t28) { continue 5; }
$l15 = 0;
$t29 = __loadI328U((($l8 + 4294966048) & 0xFFFFFFFF));
$t30 = ($t29 !== 12);
if ($t30) { continue 5; }
$l7 = 4294966080;
$l15 = 4294966072;
$l22 = 4294966064;
$l23 = 4294966056;
break 4;
} while (false);
$t31 = F74::run(($l3 + 72) & 0xFFFFFFFF, 4, 1893201299);
__storeI32($t31, $l15);
continue 4;
} while (false);
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t32;
$t33 = ($l5 === 0);
if ($t33) { continue 3; }
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
__storeI64($l3 + 80, $l5);
if (($addr = $l3 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t35 = __loadI32((($t34 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t35;
continue 3;
} while (false);
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$t36 = $l15;
if ($t36) { continue 2; }
F45::run(946600649, 65);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t37 = __loadF64((($l8 + $l22) & 0xFFFFFFFF));
$l24 = $t37;
$t38 = __loadF64((($l8 + $l15) & 0xFFFFFFFF));
$l25 = $t38;
$t39 = __loadF64((($l8 + $l7) & 0xFFFFFFFF));
$l26 = $t39;
do {
$t40 = __loadF64((($l8 + $l23) & 0xFFFFFFFF));
$l27 = $t40;
$t41 = (((int)(($l20 >= ($l27 + (-0.5))))) === 0);
if ($t41) { break 1; }
$t42 = (((int)(($l19 >= ($l24 + (-0.5))))) === 0);
if ($t42) { break 1; }
$t43 = (((int)((($l20 + $l17) <= (($l25 + $l27) + (0.5))))) === 0);
if ($t43) { break 1; }
$l15 = 0;
$t44 = (($l19 + $l18) <= (($l26 + $l24) + (0.5)));
if ($t44) { continue 2; }
} while (false);
$l28 = -1;
$l7 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = ($l7 + 96) & 0xFFFFFFFF;
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : __add64($l28, 1));
$t45 = ($l2 === $l28);
if ($t45) { continue 3; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t46;
$l7 = $l8;
$t47 = ($l15 !== $l21);
if ($t47) { continue 1; }
break;
}
$l15 = 0;
$l8 = ($l8 + 4294967128) & 0xFFFFFFFF;
if (($addr = $l8 + 88) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t48 = \ord($__bloodpdfEngineM[$addr]);
$t49 = ($t48 !== 1);
if ($t49) { continue 1; }
$l15 = 0;
if (($addr = $l8 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t50;
$t51 = ($l22 === 0);
if ($t51) { continue 1; }
if (($addr = $l8 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t52;
$l29 = $l22;
$l30 = (\is_int($v64 = $l23 * $l29) ? $v64 : __mul64($l23, $l29));
$l15 = 0;
$t53 = ($l23 === 0);
if ($t53) { continue 1; }
$l15 = 0;
$t54 = ((524288 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t54) { continue 1; }
$l31 = (float)$l22;
$l32 = __fdiv($l31, $l17);
$t55 = F372::run(\floor(((($l27 - $l20) * $l32) + (1.0E-6))), 0.0, $l31);
$l33 = $t55;
$l34 = (float)$l23;
$l35 = __fdiv($l34, $l18);
$t56 = F372::run(\floor(((($l24 - $l19) * $l35) + (1.0E-6))), 0.0, $l34);
$l36 = $t56;
$t57 = F372::run(\ceil((((($l25 + $l27) - $l20) * $l32) + (-1.0E-6))), 0.0, $l31);
$l27 = $t57;
$t58 = F372::run(\ceil((((($l26 + $l24) - $l19) * $l35) + (-1.0E-6))), 0.0, $l34);
$l24 = $t58;
$l15 = 0;
$l7 = __sat_u32($l27);
$l37 = __sat_u32($l33);
$t59 = ($l7 <= $l37);
if ($t59) { continue 1; }
$l15 = 0;
$l38 = __sat_u32($l24);
$l39 = __sat_u32($l36);
$t60 = ($l38 <= $l39);
if ($t60) { continue 1; }
$l40 = ($l38 - $l39) & 0xFFFFFFFF;
do {
$l38 = ($l7 - $l37) & 0xFFFFFFFF;
$t61 = ($l38 !== $l22);
if ($t61) { break 1; }
$l15 = 0;
$t62 = ($l40 === $l23);
if ($t62) { continue 2; }
} while (false);
break;
}
if (($addr = $l0 + 3120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t63;
if (($addr = $l0 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t64;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t65 = ($l28 === 0);
if ($t65) { break 2; }
do {
do {
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t67 = ($t66 !== $l21);
if ($t67) { break 1; }
$t68 = __loadI32((($l7 + 4) & 0xFFFFFFFF));
$t69 = ($t68 !== $l37);
if ($t69) { break 1; }
$t70 = __loadI32((($l7 + 8) & 0xFFFFFFFF));
$t71 = ($t70 !== $l39);
if ($t71) { break 1; }
$t72 = __loadI32((($l7 + 12) & 0xFFFFFFFF));
$t73 = ($t72 !== $l38);
if ($t73) { break 1; }
$t74 = __loadI32((($l7 + 16) & 0xFFFFFFFF));
$t75 = ($t74 === $l40);
if ($t75) { break 2; }
} while (false);
$l28 = (\is_int($v64 = $l28 + -1) ? $v64 : __add64($l28, -1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l7 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t76;
$t77 = $l15;
if ($t77) { break 2; }
} while (false);
$t78 = F375::run($l1, $l2);
$l7 = ($t78 + 1) & 0xFFFFFFFF;
$t79 = ($l7 === 0);
if ($t79) { break 2; }
do {
if (($addr = $l0 + 3244) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t80;
$t81 = ($l15 >= $l7);
if ($t81) { break 1; }
__storeI32($l0 + 3244, $l7);
$l15 = $l7;
} while (false);
if (($addr = $l8 + 93) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t82 = \ord($__bloodpdfEngineM[$addr]);
$t83 = ($t82 !== 8);
if ($t83) { continue 3; }
$t84 = __loadI64((($l8 + 56) & 0xFFFFFFFF));
$t85 = ($t84 !== 0);
if ($t85) { continue 3; }
$t86 = __loadI64((($l8 + 32) & 0xFFFFFFFF));
$t87 = ($t86 !== 0);
if ($t87) { continue 3; }
if (($addr = $l8 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t89 = $t88;
if ($t89) { continue 3; }
if (($addr = $l8 + 89) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t90 = \ord($__bloodpdfEngineM[$addr]);
$l41 = $t90;
$t91 = ($l41 > 1);
if ($t91) { continue 3; }
$l7 = ($l37 + $l38) & 0xFFFFFFFF;
$t92 = ($l7 < $l37);
if ($t92) { break 4; }
$t93 = ($l7 > $l22);
if ($t93) { continue 3; }
$l7 = ($l39 + $l40) & 0xFFFFFFFF;
$t94 = ($l7 < $l39);
if ($t94) { break 5; }
$t95 = ($l7 > $l23);
if ($t95) { continue 3; }
$t96 = ((int)(($l38 === $l22))) & ((int)(($l40 === $l23)));
if ($t96) { continue 3; }
$l28 = (($l41 === 1)) ? 3 : 1;
F1943::run(($l3 + 144) & 0xFFFFFFFF, $l8, $l30, $l28);
if (($addr = $l3 + 144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t97 = \ord($__bloodpdfEngineM[$addr]);
$t98 = ($t97 === 0);
if ($t98) { continue 3; }
if (($addr = $l3 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l42 = $t99;
if (($addr = $l3 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t100;
if (($addr = $l3 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t101;
$l43 = $l38;
$l44 = (\is_int($v64 = $l28 * $l43) ? $v64 : __mul64($l28, $l43));
$l13 = $l40;
F97::run(($l3 + 120) & 0xFFFFFFFF, (\is_int($v64 = $l44 * $l13) ? $v64 : __mul64($l44, $l13)));
$l45 = (\is_int($v64 = $l28 * $l29) ? $v64 : __mul64($l28, $l29));
$l7 = ($l28 & 0xFFFFFFFF);
$l8 = __mul32($l22, $l7);
$l7 = ($l6 + (__mul32((($l37 + (__mul32($l39, $l22))) & 0xFFFFFFFF), $l7))) & 0xFFFFFFFF;
$l28 = __mul64($l28, (__add64((__add64(((\is_int($v64 = $l39 * $l29) ? $v64 : __mul64($l39, $l29))), $l37)), $l43)));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t102 = ($l13 === 0);
if ($t102) { break 2; }
do {
$t103 = (($l30 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN));
if ($t103) { break 1; }
F1246::run(($l3 + 120) & 0xFFFFFFFF, (($l30 === 0)) ? 1298688 : $l7, $l44);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l28 = (\is_int($v64 = $l28 + $l45) ? $v64 : __add64($l28, $l45));
$l7 = ($l7 + $l8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1609232908, 163);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t104 = ($l42 === 0);
if ($t104) { break 1; }
F85::run($l6);
} while (false);
if (($addr = $l3 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t105;
if (($addr = $l3 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t106;
F303::run(($l3 + 96) & 0xFFFFFFFF, (($l13 === 0)) ? 1298688 : $l7, $l13);
do {
if (($addr = $l3 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t108 = ($t107 === 0);
if ($t108) { break 1; }
F85::run($l7);
} while (false);
__fill($__bloodpdfEngineM, $l12, 0, 48);
if (($addr = $l3 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t109);
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t110);
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t111);
$l7 = ($l15 + 1) & 0xFFFFFFFF;
$t112 = ($l7 === 0);
if ($t112) { break 6; }
__storeI32($l0 + 3244, $l7);
do {
if (($addr = $l0 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t113;
$t114 = ($l13 === 0);
if ($t114) { break 1; }
if (($addr = $l0 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t115;
if (($addr = $l8 + 2788) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t117 = ($t116 >= $l7);
if ($t117) { break 1; }
do {
if (($addr = $l0 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t119 = ($t118 !== 0);
if ($t119) { break 1; }
__storeI64($l3 + 160, 0);
__storeI64($l3 + 152, $l13);
__storeI32($l3 + 148, 0);
__storeI32($l3 + 144, $l8);
F749::run(($l3 + 144) & 0xFFFFFFFF, $l13, $l13, 1893201299);
if (($addr = $l3 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t120;
if (($addr = $l3 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t121;
if (($addr = $l3 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2872, $t122);
__storeI64($l0 + 2864, $l13);
__storeI32($l0 + 2860, 0);
__storeI32($l0 + 2856, $l8);
} while (false);
__storeI32($l8 + 2788, $l7);
} while (false);
$t123 = F74::run($l11, 24, 1893201299);
$l7 = $t123;
__storeI32($l7 + 20, $l15);
__storeI32($l7 + 16, $l40);
__storeI32($l7 + 12, $l38);
__storeI32($l7 + 8, $l39);
__storeI32($l7 + 4, $l37);
__storeI32($l7, $l21);
$t124 = F68::run($l10, 96, 1893201299);
$l7 = $t124;
__copy($__bloodpdfEngineM, $l7, $l3, 72);
__storeI3216($l7 + 94, 0);
__storeI32($l7 + 90, 134217984);
__storeI328($l7 + 89, $l41);
__storeI328($l7 + 88, 1);
__storeI32($l7 + 84, 0);
__storeI32($l7 + 80, $l40);
__storeI32($l7 + 76, $l38);
__storeI32($l7 + 72, $l15);
if (($addr = $l0 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t125;
if (($addr = $l0 + 2808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t126;
} while (false);
$t127 = !(($l5 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t127) { break 6; }
$l18 = __fdiv($l18, $l34);
$l24 = $l18 * ((float)$l40);
$l17 = __fdiv($l17, $l31);
$l27 = $l17 * ((float)$l38);
$l18 = $l19 + ($l18 * ((float)$l39));
$l17 = $l20 + ($l17 * ((float)$l37));
do {
if (($addr = $l0 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t129 = ($t128 !== 0);
if ($t129) { break 1; }
__storeI64($l3 + 160, 0);
__storeI64($l3 + 152, $l13);
__storeI32($l3 + 148, 0);
__storeI32($l3 + 144, $l6);
F332::run(($l3 + 144) & 0xFFFFFFFF, $l13, $l13, 1893201299);
if (($addr = $l3 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t130;
if (($addr = $l3 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t131;
if (($addr = $l3 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2824, $t132);
__storeI64($l0 + 2816, $l13);
__storeI32($l0 + 2812, 0);
__storeI32($l0 + 2808, $l6);
} while (false);
$l7 = ($l6 + $l16) & 0xFFFFFFFF;
F333::run($l7);
__storeF64($l7 + 40, $l24);
__storeF64($l7 + 32, $l27);
__storeF64($l7 + 24, $l18);
__storeF64($l7 + 16, $l17);
__storeI32($l7 + 8, $l15);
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
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
}
}
