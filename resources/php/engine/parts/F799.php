<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F799 {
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
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 512) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
do {
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$l6 = $l5;
$t2 = !(($l6 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t3 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t4 = __loadI64((($l7 + 2368) & 0xFFFFFFFF));
$t5 = ($t4 === 0);
if ($t5) { break 4; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
$l9 = $l2;
$t7 = !(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t7) { break 4; }
do {
do {
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t8;
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = ((int)(($l10 !== 4294967295))) & ((int)((($l10 ^ \PHP_INT_MIN) < ($t9 ^ \PHP_INT_MIN))));
$t10 = ($l11 !== 1);
if ($t10) { break 1; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t11;
$l13 = ($l12 + ((($l10 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = ($l13 + 400) & 0xFFFFFFFF;
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t12;
$l16 = ($l13 + 392) & 0xFFFFFFFF;
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = (((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t13) === 0);
if ($t14) { break 1; }
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t15;
__storeI64($l4 + 304, $l15);
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 296, $t16);
$t17 = __loadI64((($l13 + 384) & 0xFFFFFFFF));
__storeI64($l4 + 288, $t17);
do {
do {
$t18 = ($l15 > 0);
if ($t18) { break 1; }
$t19 = ($l15 !== -5764607523034234880);
if ($t19) { break 2; }
} while (false);
F73::run(($l4 + 288) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 456, $t20);
if (($addr = $l4 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 448, $t21);
if (($addr = $l4 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 440, $t22);
break 2;
} while (false);
__storeI64($l4 + 468, 0);
__storeI32($l4 + 464, 1097352);
__storeI64($l4 + 476, 0);
__storeI32($l4 + 484, 0);
F2379::run($l1, ($l0 + 1896) & 0xFFFFFFFF, ($l4 + 464) & 0xFFFFFFFF, 0);
F65::run(($l4 + 96) & 0xFFFFFFFF, ($l4 + 464) & 0xFFFFFFFF);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 304, $t23);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 296, $t24);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 288, $t25);
do {
if (($addr = $l4 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t27 = ($t26 < 1);
if ($t27) { break 1; }
F64::run(($l4 + 464) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 456, $t28);
if (($addr = $l4 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 448, $t29);
if (($addr = $l4 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 440, $t30);
$t31 = ($l11 === 0);
if ($t31) { break 3; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t32;
} while (false);
$l10 = ($l12 + ((($l10 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t33 = __loadI64((($l10 + 424) & 0xFFFFFFFF));
$l15 = $t33;
__storeI64($l4 + 280, $l15);
$t34 = __loadI64((($l10 + 416) & 0xFFFFFFFF));
__storeI64($l4 + 272, $t34);
$t35 = __loadI64((($l10 + 408) & 0xFFFFFFFF));
__storeI64($l4 + 264, $t35);
do {
do {
$t36 = ($l15 > 0);
if ($t36) { break 1; }
$t37 = ($l15 !== -5764607523034234880);
if ($t37) { break 2; }
} while (false);
F73::run(($l4 + 264) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 432, $t38);
if (($addr = $l4 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 424, $t39);
if (($addr = $l4 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 416, $t40);
$t41 = __loadI64((($l10 + 432) & 0xFFFFFFFF));
__storeI64($l4 + 240, $t41);
$t42 = __loadI64((($l10 + 440) & 0xFFFFFFFF));
__storeI64($l4 + 248, $t42);
$t43 = __loadI64((($l10 + 448) & 0xFFFFFFFF));
$l15 = $t43;
__storeI64($l4 + 256, $l15);
do {
$t44 = ($l15 > 0);
if ($t44) { break 1; }
$t45 = ($l15 !== -5764607523034234880);
if ($t45) { break 4; }
} while (false);
F73::run(($l4 + 240) & 0xFFFFFFFF);
break 3;
} while (false);
F48::run(1468380421, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l4 + 268, 0);
__storeI32($l4 + 264, 1097352);
__storeI64($l4 + 276, 0);
__storeI32($l4 + 284, 0);
__storeI64($l4 + 244, 0);
__storeI32($l4 + 240, 1097352);
__storeI64($l4 + 252, 0);
__storeI32($l4 + 260, 0);
if (($addr = $l4 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 416, $t46);
if (($addr = $l4 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 424, $t47);
if (($addr = $l4 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 432, $t48);
} while (false);
$l17 = ($l4 + 144) & 0xFFFFFFFF;
if (($addr = $l4 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 408, $t49);
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 400, $t50);
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 392, $t51);
$l18 = ($l2 + 1) & 0xFFFFFFFF;
$l19 = (int)(($l18 === 0));
$t52 = __loadI64((($l7 + 2368) & 0xFFFFFFFF));
$l20 = $t52;
$l21 = ((($l4 + 312) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t53;
$l22 = (($l5 * 3128) & 0xFFFFFFFF);
$l14 = (($l2 * 920) & 0xFFFFFFFF);
$l15 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t54 = ($l15 === $l20);
if ($t54) { break 1; }
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t56 = (($l6 ^ \PHP_INT_MIN) < ($t55 ^ \PHP_INT_MIN));
if ($t56) { break 2; }
F48::run(1468380421, 137);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l4 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t58 = ($t57 < 1);
if ($t58) { break 1; }
F64::run(($l4 + 392) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t60 = ($t59 < 1);
if ($t60) { break 1; }
F64::run(($l4 + 416) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t62 = ($t61 < 1);
if ($t62) { break 7; }
F64::run(($l4 + 440) & 0xFFFFFFFF);
break 7;
} while (false);
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t63 + $l22) & 0xFFFFFFFF;
$t64 = __loadI64((($l5 + 2368) & 0xFFFFFFFF));
$t65 = !(($l15 ^ \PHP_INT_MIN) < ($t64 ^ \PHP_INT_MIN));
if ($t65) { break 5; }
$l23 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
__storeI64($l4 + 368, 0);
__storeI64($l4 + 376, 0);
__storeI64($l4 + 384, 0);
$t66 = __loadI32((($l5 + 2360) & 0xFFFFFFFF));
$l7 = ($t66 + (__mul32((($l15 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$l24 = ($l7 + 32) & 0xFFFFFFFF;
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t67;
$l5 = 0;
$l11 = ($l13 + $l14) & 0xFFFFFFFF;
$l25 = ($l11 + 648) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t68 = ($l15 === 0);
if ($t68) { break 2; }
$l10 = 32;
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
if (($addr = $l7 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($t69 + $l5) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t70 = \ord($__bloodpdfEngineM[$addr]);
$t71 = $t70;
if ($t71 === 0) { break 3; } elseif ($t71 === 1) { break 6; } elseif ($t71 === 2) { break 23; } elseif ($t71 === 3) { break 5; } elseif ($t71 === 4) { break 4; } elseif ($t71 === 5) { break 2; } elseif ($t71 === 6) { break 1; } elseif ($t71 === 7) { break 23; } elseif ($t71 === 8) { break 23; } elseif ($t71 === 9) { break 23; } elseif ($t71 === 10) { break 23; } elseif ($t71 === 11) { break 23; } elseif ($t71 === 12) { break 23; } elseif ($t71 === 13) { break 23; } elseif ($t71 === 14) { break 23; } elseif ($t71 === 15) { break 23; } else { break 3; }
} while (false);
$l10 = 56;
} while (false);
$t72 = __loadI64((($l2 + 24) & 0xFFFFFFFF));
$l26 = $t72;
$t73 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l12 = (int)(($l26 < -6917529027641081856));
$t74 = ((($l12) ? (((($l26 >> 56) & 255)) & 31) : $t73) !== 4);
if ($t74) { break 21; }
$l16 = ($l2 + 8) & 0xFFFFFFFF;
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t76 = __loadI32((($l12) ? $l16 : $t75));
$t77 = ($t76 !== 1701273968);
if ($t77) { break 21; }
$t78 = $l19;
if ($t78) { break 5; }
$t79 = __loadI328U((($l2 + $l10) & 0xFFFFFFFF));
F807::run(($l4 + 72) & 0xFFFFFFFF, $t79, $l18);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 184, $t80);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 176, $t81);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 168, $t82);
$t83 = F1594::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF);
$l2 = $t83;
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t85 = ($t84 < 1);
if ($t85) { break 16; }
F64::run(($l4 + 168) & 0xFFFFFFFF);
$t86 = $l2 & 1;
if ($t86) { break 23; }
break 21;
} while (false);
$l10 = ($l2 + 8) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t88 = __loadI64((($l2 + 24) & 0xFFFFFFFF));
$l26 = $t88;
$l12 = (int)(($l26 < -6917529027641081856));
$l16 = ($l12) ? $l10 : $t87;
do {
do {
$t89 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l26 = ($l12) ? (((($l26 >> 56) & 255)) & 31) : $t89;
$l27 = (\is_int($v64 = $l26 + -17) ? $v64 : __add64($l26, -17));
$t90 = !((1 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t90) { break 1; }
$t91 = ($l26 !== 11);
if ($t91) { break 2; }
$t92 = F21::run($l16, 1060267, 11);
$t93 = $t92;
if ($t93) { break 21; }
$t94 = F1594::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 440) & 0xFFFFFFFF);
$t95 = (($t94 & 1) === 0);
if ($t95) { break 22; }
break 24;
} while (false);
$t96 = ($l27 & 0xFFFFFFFF);
if ($t96 === 0) { break 19; } elseif ($t96 === 1) { break 18; } else { break 19; }
} while (false);
$t97 = ($l26 !== 24);
if ($t97) { break 19; }
$t98 = F21::run($l16, 1060279, 24);
$t99 = $t98;
if ($t99) { break 19; }
F877::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 440) & 0xFFFFFFFF);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 232, $t100);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 224, $t101);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 216, $t102);
$t103 = F1594::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF);
$l2 = $t103;
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t105 = ($t104 < 1);
if ($t105) { break 15; }
F64::run(($l4 + 216) & 0xFFFFFFFF);
$t106 = (($l2 & 1) === 0);
if ($t106) { break 20; }
break 22;
} while (false);
$l10 = ($l2 + 8) & 0xFFFFFFFF;
$t107 = __loadI64((($l2 + 24) & 0xFFFFFFFF));
$l26 = $t107;
$t108 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l2 = (int)(($l26 < -6917529027641081856));
$l26 = __add64((($l2) ? (((($l26 >> 56) & 255)) & 31) : $t108), -4);
$t109 = ((5 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN));
if ($t109) { break 11; }
$t110 = ($l26 & 0xFFFFFFFF);
if ($t110 === 0) { break 9; } elseif ($t110 === 1) { break 11; } elseif ($t110 === 2) { break 11; } elseif ($t110 === 3) { break 8; } elseif ($t110 === 4) { break 11; } elseif ($t110 === 5) { break 10; } else { break 9; }
} while (false);
$t111 = __loadI64((($l2 + 24) & 0xFFFFFFFF));
$l26 = $t111;
$t112 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l10 = (int)(($l26 < -6917529027641081856));
$l26 = __add64((($l10) ? (((($l26 >> 56) & 255)) & 31) : $t112), -4);
$t113 = ((3 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN));
if ($t113) { break 18; }
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$t114 = ($l26 & 0xFFFFFFFF);
if ($t114 === 0) { break 4; } elseif ($t114 === 1) { break 18; } elseif ($t114 === 2) { break 18; } elseif ($t114 === 3) { break 5; } else { break 4; }
} while (false);
$t115 = ($l19 === 0);
if ($t115) { break 2; }
F45::run(1468380421, 237);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1468380421, 250);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1595::run(($l4 + 48) & 0xFFFFFFFF, $l18);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 208, $t116);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 200, $t117);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 192, $t118);
$t119 = F1594::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 192) & 0xFFFFFFFF);
$l2 = $t119;
if (($addr = $l4 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t121 = ($t120 < 1);
if ($t121) { break 10; }
F64::run(($l4 + 192) & 0xFFFFFFFF);
$t122 = (($l2 & 1) === 0);
if ($t122) { break 15; }
break 17;
} while (false);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t124 = __loadI32((($l10) ? $l2 : $t123));
$t125 = ($t124 !== 1954047348);
if ($t125) { break 14; }
break 2;
} while (false);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t127 = F21::run(($l10) ? $l2 : $t126, 1051173, 7);
$t128 = $t127;
if ($t128) { break 13; }
} while (false);
$t129 = F1594::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 440) & 0xFFFFFFFF);
$t130 = (($t129 & 1) === 0);
if ($t130) { break 12; }
break 14;
} while (false);
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t132 = F21::run(($l2) ? $l10 : $t131, 1051173, 7);
$t133 = $t132;
if ($t133) { break 3; }
break 4;
} while (false);
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t135 = __loadI32((($l2) ? $l10 : $t134));
$t136 = ($t135 === 1954047348);
if ($t136) { break 3; }
break 2;
} while (false);
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t138 = F21::run(($l2) ? $l10 : $t137, 1089558, 9);
$t139 = ($t138 === 0);
if ($t139) { break 2; }
} while (false);
$t140 = (($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t140) { break 2; }
F48::run(1468380421, 209);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t141 = F1594::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 440) & 0xFFFFFFFF);
$t142 = (($t141 & 1) === 0);
if ($t142) { break 7; }
break 9;
} while (false);
$t143 = __loadI32((($l11 + 640) & 0xFFFFFFFF));
if (($addr = $l25) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t144;
F1596::run(($l4 + 312) & 0xFFFFFFFF, (($l26 === 0)) ? 1298688 : $t143, $l26, $l10);
if (($addr = $l4 + 312) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t145 = \ord($__bloodpdfEngineM[$addr]);
$t146 = ($t145 === 0);
if ($t146) { break 6; }
if (($addr = $l21 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 360, $t147);
if (($addr = $l21 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 352, $t148);
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 344, $t149);
$t150 = F1594::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 344) & 0xFFFFFFFF);
$l2 = $t150;
if (($addr = $l4 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t152 = ($t151 >= 1);
if ($t152) { break 2; }
} while (false);
$t153 = (($l2 & 1) === 0);
if ($t153) { break 5; }
break 7;
} while (false);
F64::run(($l4 + 344) & 0xFFFFFFFF);
$t154 = (($l2 & 1) === 0);
if ($t154) { break 4; }
break 6;
} while (false);
$t155 = F21::run($l16, 1060342, 18);
$t156 = $t155;
if ($t156) { break 2; }
$t157 = F1594::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 416) & 0xFFFFFFFF);
$t158 = (($t157 & 1) === 0);
if ($t158) { break 3; }
break 5;
} while (false);
$t159 = F21::run($l16, 1060304, 17);
$t160 = $t159;
if ($t160) { break 1; }
$t161 = F1594::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 392) & 0xFFFFFFFF);
$t162 = (($t161 & 1) === 0);
if ($t162) { break 2; }
break 4;
} while (false);
$t163 = F1594::run(($l4 + 368) & 0xFFFFFFFF, $l10);
$t164 = $t163 & 1;
if ($t164) { break 3; }
} while (false);
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : __add64($l15, -1));
$l5 = ($l5 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t166 = ($t165 !== 0);
if ($t166) { break 1; }
$t167 = F1594::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 440) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 368) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t168;
if (($addr = $l4 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t169;
F639::run($l4, (($l15 === 0)) ? 1298688 : $l10, $l15);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t170;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t171;
if (($addr = $l4 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t172;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t173;
do {
if (($addr = $l4 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t175 = ($t174 === 0);
if ($t175) { break 1; }
F85::run($l10);
} while (false);
do {
if (($addr = $l0 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t177;
$t178 = !(($l12 ^ \PHP_INT_MIN) < ($t176 ^ \PHP_INT_MIN));
if ($t178) { break 1; }
$t179 = !(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t179) { break 3; }
$l10 = 0;
do {
$t180 = __loadI64((($l11 + 600) & 0xFFFFFFFF));
$t181 = ($t180 !== 0);
if ($t181) { break 1; }
do {
do {
if (($addr = $l0 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t183 = __loadF64((($t182 + ((($l12 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l28 = $t183;
$t184 = (((int)(($l28 >= (0.0)))) === 0);
if ($t184) { break 1; }
$t185 = ($l28 != (0.0));
if ($t185) { break 2; }
} while (false);
$l28 = 0.0;
} while (false);
$t186 = __loadF64((($l11 + 816) & 0xFFFFFFFF));
$t187 = (((int)((($l3 - $l28) <= ($t186 + (1.0))))) === 0);
if ($t187) { break 1; }
$l10 = 1;
} while (false);
do {
$t188 = __loadI32((($l11 + 616) & 0xFFFFFFFF));
$t189 = __loadI64((($l11 + 624) & 0xFFFFFFFF));
$l27 = $t189;
$t190 = F1597::run((($l27 === 0)) ? 1298688 : $t188, $l27, $l7);
$t191 = $t190 & 1;
if ($t191) { break 1; }
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t192;
__storeI64($l4 + 136, $l27);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 128, $t193);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 120, $t194);
do {
do {
$t195 = ($l27 > 0);
if ($t195) { break 1; }
$t196 = ($l27 !== -5764607523034234880);
if ($t196) { break 2; }
} while (false);
F73::run(($l4 + 120) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 152, $l26);
__storeI32($l4 + 148, $l5);
__storeI32($l4 + 144, $l2);
__storeI64($l4 + 160, $l15);
do {
do {
$t197 = ($l15 > 0);
if ($t197) { break 1; }
$t198 = ($l15 !== -5764607523034234880);
if ($t198) { break 2; }
} while (false);
F73::run($l17);
} while (false);
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t200 = ($t199 !== 0);
if ($t200) { break 1; }
__storeI64($l4 + 504, 0);
__storeI64($l4 + 496, $l8);
__storeI32($l4 + 492, 0);
__storeI32($l4 + 488, $l13);
F559::run(($l4 + 488) & 0xFFFFFFFF, $l8, $l8, 2936760843);
if (($addr = $l4 + 488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t201;
if (($addr = $l4 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t202;
if (($addr = $l4 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t203);
__storeI64($l0 + 2648, $l8);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l13);
} while (false);
F2380::run(((($l13 + $l14) & 0xFFFFFFFF) + 616) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF);
} while (false);
do {
$t204 = ($l10 === 0);
if ($t204) { break 1; }
$t205 = !(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t205) { break 5; }
$l10 = ($l13 + $l14) & 0xFFFFFFFF;
$t206 = __loadI32((($l10 + 664) & 0xFFFFFFFF));
$t207 = __loadI64((($l10 + 672) & 0xFFFFFFFF));
$l27 = $t207;
$t208 = F1597::run((($l27 === 0)) ? 1298688 : $t206, $l27, $l7);
$t209 = $t208 & 1;
if ($t209) { break 1; }
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t210;
__storeI64($l4 + 136, $l27);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 128, $t211);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 120, $t212);
do {
do {
$t213 = ($l27 > 0);
if ($t213) { break 1; }
$t214 = ($l27 !== -5764607523034234880);
if ($t214) { break 2; }
} while (false);
F73::run(($l4 + 120) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 152, $l26);
__storeI32($l4 + 148, $l5);
__storeI32($l4 + 144, $l2);
__storeI64($l4 + 160, $l15);
do {
do {
$t215 = ($l15 > 0);
if ($t215) { break 1; }
$t216 = ($l15 !== -5764607523034234880);
if ($t216) { break 2; }
} while (false);
F73::run($l17);
} while (false);
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t218 = ($t217 !== 0);
if ($t218) { break 1; }
__storeI64($l4 + 504, 0);
__storeI64($l4 + 496, $l8);
__storeI32($l4 + 492, 0);
__storeI32($l4 + 488, $l13);
F559::run(($l4 + 488) & 0xFFFFFFFF, $l8, $l8, 2936760843);
if (($addr = $l4 + 488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t219;
if (($addr = $l4 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t220;
if (($addr = $l4 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t221);
__storeI64($l0 + 2648, $l8);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l13);
} while (false);
F2380::run(((($l13 + $l14) & 0xFFFFFFFF) + 664) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF);
} while (false);
$t222 = !(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t222) { break 5; }
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t224 = ($t223 !== 0);
if ($t224) { break 1; }
__storeI64($l4 + 504, 0);
__storeI64($l4 + 496, $l8);
__storeI32($l4 + 492, 0);
__storeI32($l4 + 488, $l13);
F559::run(($l4 + 488) & 0xFFFFFFFF, $l8, $l8, 2936760843);
if (($addr = $l4 + 488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t225;
if (($addr = $l4 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t226;
if (($addr = $l4 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t227);
__storeI64($l0 + 2648, $l8);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l13);
} while (false);
F1577::run(((($l13 + $l14) & 0xFFFFFFFF) + 640) & 0xFFFFFFFF, $l7, $l2, $l5, $l26, $l15);
$l15 = $l23;
continue 2;
} while (false);
break;
}
F48::run(1468380421, 277);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1468380421, 288);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1468380421, 337);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1468380421, 363);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1468380421, 131);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 512) & 0xFFFFFFFF;
}
}
