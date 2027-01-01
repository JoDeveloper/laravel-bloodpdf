<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1606 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l7 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
__storeI64($l7 + 232, 0);
__storeI64($l7 + 224, 0);
__storeI64($l7 + 216, 0);
__storeI64($l7 + 208, 0);
__storeI64($l7 + 176, 0);
__storeI64($l7 + 184, 0);
__storeI64($l7 + 192, 0);
__storeI64($l7 + 200, 0);
$l9 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$l10 = ($l7 + 392) & 0xFFFFFFFF;
$l11 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l12 = $l8;
$t0 = ($l12 !== $l4);
if ($t0) { break 1; }
$l12 = $l4;
break 3;
} while (false);
$l8 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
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
$l13 = ($l3 + (__mul32((($l12 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = $t1;
if ($t2 === 0) { break 13; } elseif ($t2 === 1) { break 1; } elseif ($t2 === 2) { break 14; } elseif ($t2 === 3) { break 15; } elseif ($t2 === 4) { break 2; } elseif ($t2 === 5) { break 16; } elseif ($t2 === 6) { break 3; } elseif ($t2 === 7) { break 4; } elseif ($t2 === 8) { break 5; } elseif ($t2 === 9) { break 6; } elseif ($t2 === 10) { break 17; } elseif ($t2 === 11) { break 18; } elseif ($t2 === 12) { break 7; } elseif ($t2 === 13) { break 8; } elseif ($t2 === 14) { break 19; } elseif ($t2 === 15) { break 20; } elseif ($t2 === 16) { break 21; } elseif ($t2 === 17) { break 9; } elseif ($t2 === 18) { break 23; } elseif ($t2 === 19) { break 22; } elseif ($t2 === 20) { break 24; } elseif ($t2 === 21) { break 10; } elseif ($t2 === 22) { break 25; } elseif ($t2 === 23) { break 11; } elseif ($t2 === 24) { break 11; } elseif ($t2 === 25) { break 12; } elseif ($t2 === 26) { break 43; } elseif ($t2 === 27) { break 43; } else { break 13; }
} while (false);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = !(($l11 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN));
if ($t4) { break 42; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t6 = __loadI32((($t5 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t6;
$t7 = ($l14 === 0);
if ($t7) { break 42; }
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = !(($l11 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN));
if ($t9) { break 25; }
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t11 = __loadI32((($t10 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t12 = ($l14 === $t11);
if ($t12) { continue 41; }
break 42;
} while (false);
if (($addr = $l1 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = !(($l11 ^ \PHP_INT_MIN) < ($t13 ^ \PHP_INT_MIN));
if ($t14) { break 41; }
if (($addr = $l1 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t16 = __loadI32((($t15 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t16;
$t17 = ($l14 === 0);
if ($t17) { break 41; }
if (($addr = $l1 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = !(($l11 ^ \PHP_INT_MIN) < ($t18 ^ \PHP_INT_MIN));
if ($t19) { break 25; }
if (($addr = $l1 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t21 = __loadI32((($t20 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t22 = ($l14 === $t21);
if ($t22) { continue 40; }
break 41;
} while (false);
if (($addr = $l13 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t23;
if (($addr = $l13 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t24;
if (($addr = $l13 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t25;
$t26 = ($l17 === 0);
if ($t26) { break 38; }
if (($addr = $l13 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t27;
$t28 = F1608::run($l0, $l1, $l2, $l18, $l17, $l5, $l6);
$t29 = (($t28 & 1) === 0);
if ($t29) { break 40; }
do {
do {
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t30;
$t31 = !(($l11 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t31) { break 1; }
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t32;
$t33 = __loadI32((($l20 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l14 = $t33;
$t34 = ($l14 === 4294967295);
if ($t34) { break 42; }
$t35 = (($l14 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t35) { break 2; }
F48::run(512215226, 153);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(512215226, 140);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = ((($l20 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t36;
$l22 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t37;
$t38 = ($l14 === 4294967295);
if ($t38) { break 2; }
$t39 = ($l21 === 0);
if ($t39) { break 2; }
$t40 = !(($l14 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t40) { break 28; }
do {
$l13 = ($l20 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t41 = __loadI328U((($l13 + 26) & 0xFFFFFFFF));
$t42 = ($t41 !== 1);
if ($t42) { break 1; }
do {
$t43 = ($l14 !== $l2);
if ($t43) { break 1; }
$l22 = ($l22 + 1) & 0xFFFFFFFF;
$t44 = $l22;
if ($t44) { break 5; }
F45::run(512215226, 187);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t45 = F1608::run($l0, $l1, $l14, $l18, $l17, $l5, $l6);
$l14 = $t45;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t46;
$t47 = (($l14 & 1) === 0);
if ($t47) { break 1; }
$l22 = ($l22 + 1) & 0xFFFFFFFF;
$t48 = ($l22 === 0);
if ($t48) { break 30; }
} while (false);
$l14 = ($l13 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t49 = ($l22 === 0);
if ($t49) { break 41; }
} while (false);
$t50 = F1609::run($l22, $l16, $l15);
$t51 = $t50 & 1;
if ($t51) { continue 39; }
break 40;
} while (false);
if (($addr = $l13 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t52;
if (($addr = $l13 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t53;
if (($addr = $l13 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t54;
$t55 = ($l17 === 0);
if ($t55) { break 36; }
if (($addr = $l13 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t56;
$t57 = F1608::run($l0, $l1, $l2, $l16, $l17, $l5, $l6);
$t58 = (($t57 & 1) === 0);
if ($t58) { break 39; }
do {
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t59;
$t60 = (($l11 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t60) { break 1; }
F48::run(512215226, 275);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t61;
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t62;
$l18 = 1;
$l14 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t63 = __loadI32((((($l13 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l14 = $t63;
$t64 = ($l14 === 4294967295);
if ($t64) { break 2; }
$t65 = ($l21 === 0);
if ($t65) { break 2; }
$t66 = !(($l14 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t66) { break 28; }
$t67 = __loadI328U((((($l13 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t68 = ($t67 !== 1);
if ($t68) { continue 1; }
$t69 = F1608::run($l0, $l1, $l14, $l16, $l17, $l5, $l6);
$l15 = $t69;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t70;
$t71 = (($l15 & 1) === 0);
if ($t71) { continue 1; }
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$t72 = $l18;
if ($t72) { continue 1; }
break;
}
F45::run(512215226, 311);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t73 = F1609::run($l18, $l20, $l22);
$t74 = $t73 & 1;
if ($t74) { continue 38; }
break 39;
} while (false);
if (($addr = $l1 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t76 = !(($l11 ^ \PHP_INT_MIN) < ($t75 ^ \PHP_INT_MIN));
if ($t76) { break 38; }
if (($addr = $l1 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t78 = __loadI32((($t77 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t78;
$t79 = ($l14 === 0);
if ($t79) { break 38; }
if (($addr = $l13 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l13 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t82 = F1609::run($l14, $t80, $t81);
$t83 = $t82 & 1;
if ($t83) { continue 37; }
break 38;
} while (false);
if (($addr = $l1 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t85 = !(($l11 ^ \PHP_INT_MIN) < ($t84 ^ \PHP_INT_MIN));
if ($t85) { break 37; }
if (($addr = $l1 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t87 = __loadI32((($t86 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t87;
$t88 = ($l14 === 0);
if ($t88) { break 37; }
if (($addr = $l1 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t90 = (($l11 ^ \PHP_INT_MIN) < ($t89 ^ \PHP_INT_MIN));
if ($t90) { break 33; }
F48::run(512215226, 368);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t91 = F1605::run($l0, $l2, 1247664);
$t92 = $t91 & 1;
if ($t92) { break 1; }
$t93 = F1605::run($l0, $l2, 1221352);
$t94 = (($t93 & 1) === 0);
if ($t94) { break 37; }
} while (false);
$t95 = F672::run($l0, $l2, 1232176);
$t96 = $t95 & 1;
if ($t96) { continue 35; }
break 36;
} while (false);
$t97 = F1605::run($l0, $l2, 1243968);
$t98 = $t97 & 1;
if ($t98) { break 28; }
$t99 = F1605::run($l0, $l2, 1247760);
$t100 = (($t99 & 1) === 0);
if ($t100) { break 35; }
$t101 = F672::run($l0, $l2, 1238520);
$t102 = $t101 & 1;
if ($t102) { continue 34; }
break 35;
} while (false);
do {
$t103 = F1610::run($l0, $l2);
$t104 = $t103 & 1;
if ($t104) { break 1; }
$t105 = F1605::run($l0, $l2, 1243968);
$t106 = (($t105 & 1) === 0);
if ($t106) { break 35; }
F666::run(($l7 + 176) & 0xFFFFFFFF, $l0, $l2, 1246128);
do {
do {
if (($addr = $l7 + 176) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t107 = \ord($__bloodpdfEngineM[$addr]);
$t108 = $t107;
if ($t108) { break 1; }
$l19 = 4;
$l14 = 0;
$l13 = 1050532;
$l17 = 0;
break 2;
} while (false);
if (($addr = $l7 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t109;
if (($addr = $l7 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t110;
if (($addr = $l7 + 188) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t111;
if (($addr = $l7 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t112;
} while (false);
__storeI64($l7 + 200, 0);
__storeI64($l7 + 192, 0);
__storeI64($l7 + 184, 0);
__storeI64($l7 + 176, 0);
__storeI64($l7 + 304, $l17);
__storeI64($l7 + 296, $l19);
__storeI32($l7 + 292, $l14);
__storeI32($l7 + 288, $l13);
F65::run(($l7 + 80) & 0xFFFFFFFF, ($l7 + 288) & 0xFFFFFFFF);
if (($addr = $l7 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t113;
if (($addr = $l7 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t114;
if (($addr = $l7 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t115;
if (($addr = $l7 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t116;
do {
if (($addr = $l7 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t118 = ($t117 < 1);
if ($t118) { break 1; }
F64::run(($l7 + 288) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 272, $l19);
__storeI32($l7 + 268, $l14);
__storeI32($l7 + 264, $l13);
__storeI64($l7 + 280, $l17);
F670::run(($l7 + 56) & 0xFFFFFFFF, ($l7 + 264) & 0xFFFFFFFF);
if (($addr = $l7 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t119;
__storeI64($l7 + 168, $l19);
if (($addr = $l7 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t120;
__storeI64($l7 + 160, $l23);
if (($addr = $l7 + 60) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 156, $t121);
if (($addr = $l7 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t122;
__storeI32($l7 + 152, $l14);
do {
$t123 = ($l17 < 1);
if ($t123) { break 1; }
F64::run(($l7 + 264) & 0xFFFFFFFF);
} while (false);
do {
$l13 = (int)(($l19 < -6917529027641081856));
$t124 = ((($l13) ? (((($l19 >> 56) & 255)) & 31) : $l23) !== 6);
if ($t124) { break 1; }
$t125 = F21::run(($l13) ? (($l7 + 152) & 0xFFFFFFFF) : $l14, 1054891, 6);
$l14 = $t125;
do {
$t126 = ($l19 < 1);
if ($t126) { break 1; }
F64::run(($l7 + 152) & 0xFFFFFFFF);
} while (false);
$t127 = $l14;
if ($t127) { break 2; }
break 36;
} while (false);
$t128 = ($l19 < 1);
if ($t128) { break 1; }
F64::run(($l7 + 152) & 0xFFFFFFFF);
} while (false);
$t129 = F672::run($l0, $l2, 1221184);
$t130 = (($t129 & 1) === 0);
if ($t130) { continue 33; }
break 34;
} while (false);
$l21 = ($l13 + 8) & 0xFFFFFFFF;
$l14 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t131 = ($l14 === 4294967295);
if ($t131) { break 34; }
F666::run(($l7 + 384) & 0xFFFFFFFF, $l0, $l14, 1221328);
do {
if (($addr = $l7 + 384) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t132 = \ord($__bloodpdfEngineM[$addr]);
$t133 = ($t132 === 0);
if ($t133) { break 1; }
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 432, $t134);
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 424, $t135);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 416, $t136);
F65::run(($l7 + 128) & 0xFFFFFFFF, ($l7 + 416) & 0xFFFFFFFF);
if (($addr = $l7 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t137;
if (($addr = $l7 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t138;
if (($addr = $l7 + 132) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t139;
if (($addr = $l7 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t140;
do {
if (($addr = $l7 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t142 = ($t141 < 1);
if ($t142) { break 1; }
F64::run(($l7 + 416) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 248, $l19);
__storeI32($l7 + 244, $l14);
__storeI32($l7 + 240, $l20);
__storeI64($l7 + 256, $l17);
F670::run(($l7 + 104) & 0xFFFFFFFF, ($l7 + 240) & 0xFFFFFFFF);
if (($addr = $l7 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t143;
if (($addr = $l7 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t144;
if (($addr = $l7 + 108) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t145;
if (($addr = $l7 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t146;
do {
$t147 = ($l17 < 1);
if ($t147) { break 1; }
F64::run(($l7 + 240) & 0xFFFFFFFF);
} while (false);
__storeI32($l7 + 364, $l20);
if (($addr = $l13 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t148;
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t149;
__storeI64($l7 + 376, $l19);
__storeI64($l7 + 368, $l23);
if (($addr = $l13 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t150;
__storeI32($l7 + 360, $l14);
$l13 = (int)(($l19 < -6917529027641081856));
$l14 = ($l13) ? (($l7 + 360) & 0xFFFFFFFF) : $l14;
do {
$l23 = ($l13) ? (((($l19 >> 56) & 255)) & 31) : $l23;
$l13 = (int)(($l17 < -6917529027641081856));
$l17 = ($l13) ? (((($l17 >> 56) & 255)) & 31) : $l24;
$t151 = ($l23 !== $l17);
if ($t151) { break 1; }
do {
$t152 = ($l23 === 0);
if ($t152) { break 1; }
$t153 = F21::run($l14, ($l13) ? $l21 : $l20, ($l23 & 0xFFFFFFFF));
$t154 = $t153;
if ($t154) { break 2; }
} while (false);
$l14 = ($l7 + 360) & 0xFFFFFFFF;
$t155 = ($l19 < 1);
if ($t155) { continue 35; }
break 30;
} while (false);
do {
do {
$t156 = F66::run(($l7 + 360) & 0xFFFFFFFF, $l21);
$t157 = (($t156 & 1) === 0);
if ($t157) { break 1; }
$t158 = !(($l17 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t158) { break 2; }
$t159 = __loadI328U((($l14 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l14 = $t159;
do {
$t160 = ($l19 < 1);
if ($t160) { break 1; }
F64::run(($l7 + 360) & 0xFFFFFFFF);
} while (false);
$t161 = (($l14 & 255) === 45);
if ($t161) { continue 36; }
break 37;
} while (false);
$t162 = ($l19 < 1);
if ($t162) { break 36; }
break 27;
} while (false);
$t163 = ($l19 >= 1);
if ($t163) { break 26; }
break 35;
} while (false);
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t165 = !(($l14 ^ \PHP_INT_MIN) < ($t164 ^ \PHP_INT_MIN));
if ($t165) { break 22; }
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t167 = __loadI32((($t166 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l14 = $t167;
continue 1;
}
} while (false);
if (($addr = $l13 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t169;
$t170 = F1608::run($l0, $l1, $l2, (($l19 === 0)) ? 1298688 : $t168, $l19, $l5, $l6);
$t171 = $t170 & 1;
if ($t171) { continue 31; }
break 32;
} while (false);
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t172;
$l14 = 80;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t173 = ($l19 === 0);
if ($t173) { break 32; }
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t175 = ($t174 === 0);
if ($t175) { break 32; }
if (($addr = $l13 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t176;
$l20 = ($l21 + $l14) & 0xFFFFFFFF;
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : __add64($l19, -1));
$l22 = ($l14 + 88) & 0xFFFFFFFF;
$l14 = $l22;
if (($addr = $l20) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t177 = \ord($__bloodpdfEngineM[$addr]);
$t178 = F1611::run($l0, $l1, $l2, $t177, ((($l21 + $l22) & 0xFFFFFFFF) + 4294967128) & 0xFFFFFFFF, 0, $l9, $l6);
$t179 = $t178 & 1;
if ($t179) { continue 31; }
continue 1;
}
} while (false);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t181 = !(($l11 ^ \PHP_INT_MIN) < ($t180 ^ \PHP_INT_MIN));
if ($t181) { break 30; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t183 = __loadI32((($t182 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t184 = ($t183 === 1);
if ($t184) { continue 29; }
break 30;
} while (false);
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t186 = !(($l11 ^ \PHP_INT_MIN) < ($t185 ^ \PHP_INT_MIN));
if ($t186) { break 29; }
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t188 = __loadI32((($t187 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t189 = ($t188 === 1);
if ($t189) { continue 28; }
break 29;
} while (false);
if (($addr = $l1 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t191 = !(($l11 ^ \PHP_INT_MIN) < ($t190 ^ \PHP_INT_MIN));
if ($t191) { break 28; }
if (($addr = $l1 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t193 = __loadI32((($t192 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t194 = ($t193 === 1);
if ($t194) { continue 27; }
break 28;
} while (false);
if (($addr = $l1 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t196 = !(($l11 ^ \PHP_INT_MIN) < ($t195 ^ \PHP_INT_MIN));
if ($t196) { break 27; }
if (($addr = $l1 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t198 = __loadI32((($t197 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t199 = ($t198 === 1);
if ($t199) { continue 26; }
break 27;
} while (false);
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t200;
$t201 = (($l11 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t201) { break 21; }
F48::run(512215226, 382);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t202;
$t203 = !(($l11 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t203) { break 14; }
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t204;
$l13 = ((($l20 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t205;
$t206 = ($l14 === 4294967295);
if ($t206) { continue 25; }
$t207 = !(($l14 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t207) { break 16; }
$l14 = ($l20 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l14 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t208 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t208;
$t209 = ($l21 === 1);
if ($t209) { break 26; }
$l13 = ($l14 + 8) & 0xFFFFFFFF;
$t210 = ($l21 !== 2);
if ($t210) { continue 1; }
if (($addr = $l14 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t212 = ($t211 === 0);
if ($t212) { continue 1; }
break 26;
}
} while (false);
$t213 = F1612::run($l0, $l2);
$t214 = $t213 & 1;
if ($t214) { continue 23; }
break 24;
} while (false);
$t215 = F1613::run($l0, $l2);
$t216 = (($t215 & 1) === 0);
if ($t216) { break 23; }
$t217 = F1612::run($l0, $l2);
$t218 = (($t217 & 1) === 0);
if ($t218) { continue 22; }
break 23;
} while (false);
$t219 = F1610::run($l0, $l2);
$t220 = (($t219 & 1) === 0);
if ($t220) { break 22; }
$t221 = F672::run($l0, $l2, 1221184);
$t222 = $t221 & 1;
if ($t222) { continue 21; }
break 22;
} while (false);
$t223 = F1614::run($l0, $l2);
$t224 = $t223 & 1;
if ($t224) { continue 20; }
break 21;
} while (false);
$t225 = F1614::run($l0, $l2);
$t226 = (($t225 & 1) === 0);
if ($t226) { continue 19; }
break 20;
} while (false);
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t227;
$t228 = (($l11 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t228) { break 11; }
F48::run(512215226, 505);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l13 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t230;
$t231 = F1608::run($l0, $l1, $l2, (($l19 === 0)) ? 1298688 : $t229, $l19, $l5, $l6);
$t232 = (($t231 & 1) === 0);
if ($t232) { continue 17; }
break 18;
} while (false);
F48::run(512215226, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(512215226, 89);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(512215226, 172);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(512215226, 204);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(512215226, 293);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(512215226, 574);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(213691075, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(213691075, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l7 + 360) & 0xFFFFFFFF);
break 9;
} while (false);
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t233;
$t234 = __loadI32((($l13 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l14 = $t234;
$t235 = ($l14 === 4294967295);
if ($t235) { continue 7; }
do {
$t236 = !(($l14 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t236) { break 1; }
$t237 = __loadI328U((((($l13 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t238 = ($t237 === 0);
if ($t238) { continue 8; }
break 9;
} while (false);
F48::run(512215226, 515);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t239 = F672::run($l0, $l2, 1238592);
$t240 = (($t239 & 1) === 0);
if ($t240) { break 7; }
F666::run(($l7 + 208) & 0xFFFFFFFF, $l0, $l2, 1246128);
do {
do {
if (($addr = $l7 + 208) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t241 = \ord($__bloodpdfEngineM[$addr]);
$t242 = $t241;
if ($t242) { break 1; }
$l19 = 4;
$l14 = 0;
$l13 = 1050532;
$l17 = 0;
break 2;
} while (false);
if (($addr = $l7 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t243;
if (($addr = $l7 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t244;
if (($addr = $l7 + 220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t245;
if (($addr = $l7 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t246;
} while (false);
__storeI64($l7 + 232, 0);
__storeI64($l7 + 224, 0);
__storeI64($l7 + 216, 0);
__storeI64($l7 + 208, 0);
__storeI64($l7 + 352, $l17);
__storeI64($l7 + 344, $l19);
__storeI32($l7 + 340, $l14);
__storeI32($l7 + 336, $l13);
F65::run(($l7 + 32) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF);
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t247;
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t248;
if (($addr = $l7 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t249;
if (($addr = $l7 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t250;
do {
if (($addr = $l7 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t252 = ($t251 < 1);
if ($t252) { break 1; }
F64::run(($l7 + 336) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 320, $l19);
__storeI32($l7 + 316, $l14);
__storeI32($l7 + 312, $l13);
__storeI64($l7 + 328, $l17);
F670::run(($l7 + 8) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF);
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t253;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t254 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t254;
if (($addr = $l7 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t255;
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t256;
do {
$t257 = ($l17 < 1);
if ($t257) { break 1; }
F64::run(($l7 + 312) & 0xFFFFFFFF);
} while (false);
__storeI32($l7 + 444, $l13);
__storeI32($l7 + 440, $l14);
__storeI64($l7 + 456, $l19);
__storeI64($l7 + 448, $l23);
$l13 = 0;
do {
$l17 = __add64(((($l19 < -6917529027641081856)) ? (((($l19 >> 56) & 255)) & 31) : $l23), -5);
$t258 = ((3 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t258) { break 1; }
do {
do {
$t259 = ($l17 & 0xFFFFFFFF);
if ($t259 === 0) { break 2; } elseif ($t259 === 1) { break 3; } elseif ($t259 === 2) { break 3; } elseif ($t259 === 3) { break 1; } else { break 2; }
} while (false);
$t260 = __loadI64(((($l19 < -6917529027641081856)) ? (($l7 + 440) & 0xFFFFFFFF) : $l14));
$t261 = ($t260 !== 8678263220334848099);
if ($t261) { break 2; }
$l14 = ($l7 + 440) & 0xFFFFFFFF;
$t262 = ($l19 < 1);
if ($t262) { continue 8; }
break 3;
} while (false);
$t263 = F21::run((($l19 < -6917529027641081856)) ? (($l7 + 440) & 0xFFFFFFFF) : $l14, 1054359, 5);
$l13 = (int)(($t263 === 0));
} while (false);
do {
$t264 = ($l19 < 1);
if ($t264) { break 1; }
F64::run(($l7 + 440) & 0xFFFFFFFF);
} while (false);
$t265 = $l13;
if ($t265) { continue 6; }
break 7;
} while (false);
F64::run($l14);
continue 5;
} while (false);
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t266;
$t267 = __loadI32((($l13 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l14 = $t267;
$t268 = ($l14 === 4294967295);
if ($t268) { continue 4; }
do {
$t269 = !(($l14 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t269) { break 1; }
$t270 = __loadI328U((((($l13 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t271 = ($t270 === 0);
if ($t271) { continue 5; }
break 6;
} while (false);
F48::run(512215226, 392);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
if (($addr = $l1 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t272 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t273 = __loadI32((($t272 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l21 = $t273;
$l14 = ($l21 - $l14) & 0xFFFFFFFF;
$t274 = ($l14 > $l21);
if ($t274) { break 1; }
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$t275 = ($l14 === 0);
if ($t275) { break 2; }
if (($addr = $l13 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l13 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t278 = F1609::run($l14, $t276, $t277);
$t279 = $t278 & 1;
if ($t279) { continue 5; }
break 6;
} while (false);
F45::run(512215226, 367);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(512215226, 366);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t281 = !(($l11 ^ \PHP_INT_MIN) < ($t280 ^ \PHP_INT_MIN));
if ($t281) { break 3; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t283 = __loadI32((($t282 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t283;
$t284 = ($l14 === 0);
if ($t284) { break 3; }
do {
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t286 = (($l11 ^ \PHP_INT_MIN) < ($t285 ^ \PHP_INT_MIN));
if ($t286) { break 1; }
F48::run(512215226, 248);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t288 = __loadI32((($t287 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t288;
$l14 = ($l13 - $l14) & 0xFFFFFFFF;
$t289 = ($l14 > $l13);
if ($t289) { break 1; }
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$t290 = ($l14 === 0);
if ($t290) { break 2; }
$t291 = F1609::run($l14, $l20, $l22);
$t292 = $t291 & 1;
if ($t292) { continue 4; }
break 5;
} while (false);
F45::run(512215226, 247);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(512215226, 246);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t294 = !(($l11 ^ \PHP_INT_MIN) < ($t293 ^ \PHP_INT_MIN));
if ($t294) { break 2; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t295 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t296 = __loadI32((($t295 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t296;
$t297 = ($l14 === 0);
if ($t297) { break 2; }
$t298 = F1609::run($l14, $l16, $l15);
$t299 = $t298 & 1;
if ($t299) { continue 1; }
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l7 + 464) & 0xFFFFFFFF;
return (int)(!(($l12 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)));
}
}
