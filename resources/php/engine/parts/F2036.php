<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2036 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = ($l3 >= 256);
if ($t0) { break 1; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
F799::run($l0, $l1, $l2, $l5);
do {
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
$t3 = ($l6 === 4294967295);
if ($t3) { break 1; }
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $l6;
$t5 = !(($l7 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
F800::run($l0, $l1, $l2, $l5);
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
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $l2;
$t7 = !(($l8 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = !(($l7 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN));
if ($t9) { break 2; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t10 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t11;
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t12;
if (($addr = $l9 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t13;
do {
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t14 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t15 = __loadI64((($l9 + 536) & 0xFFFFFFFF));
$t16 = ($t15 === 0);
if ($t16) { break 1; }
if (($addr = $l0 + 3032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = ($t17 === 0);
if ($t18) { break 1; }
$t19 = __loadI64((($l9 + 544) & 0xFFFFFFFF));
__storeI64($l4 + 200, $t19);
$t20 = __loadI64((($l9 + 536) & 0xFFFFFFFF));
__storeI64($l4 + 192, $t20);
$t21 = __loadI64((($l9 + 528) & 0xFFFFFFFF));
__storeI64($l4 + 184, $t21);
F500::run(($l4 + 184) & 0xFFFFFFFF);
if (($addr = $l4 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t22;
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t23;
F552::run($l0, (($l13 === 0)) ? 1298688 : $l9, $l13, $l2, 0);
if (($addr = $l4 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t25 = ($t24 === 0);
if ($t25) { break 1; }
F85::run($l9);
} while (false);
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t27 = !(($l7 ^ \PHP_INT_MIN) < ($t26 ^ \PHP_INT_MIN));
if ($t27) { break 3; }
do {
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t29 = __loadI32((((($t28 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 684) & 0xFFFFFFFF));
$l9 = $t29;
$t30 = ($l9 === 4294967295);
if ($t30) { break 1; }
if (($addr = $l0 + 3080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = !(($l9 ^ \PHP_INT_MIN) < ($t31 ^ \PHP_INT_MIN));
if ($t32) { break 1; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t33;
$t34 = !(($l8 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t34) { break 1; }
if (($addr = $l0 + 3072) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t35 + ((($l9 * 136) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t36 = __loadI64((($l15 + 104) & 0xFFFFFFFF));
__storeI64($l4 + 160, $t36);
$t37 = __loadI64((($l15 + 112) & 0xFFFFFFFF));
__storeI64($l4 + 168, $t37);
$t38 = __loadI64((($l15 + 120) & 0xFFFFFFFF));
$l13 = $t38;
__storeI64($l4 + 176, $l13);
do {
do {
$t39 = ($l13 > 0);
if ($t39) { break 1; }
$t40 = ($l13 !== -5764607523034234880);
if ($t40) { break 2; }
} while (false);
F73::run(($l4 + 160) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t41;
$l16 = ($l15 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t42 = __loadI32((($l16 + 688) & 0xFFFFFFFF));
$t43 = __loadI64((($l16 + 696) & 0xFFFFFFFF));
$l13 = $t43;
$t44 = F801::run((($l13 === 0)) ? 1298688 : $t42, $l13, ($l4 + 160) & 0xFFFFFFFF);
$t45 = $t44 & 1;
if ($t45) { break 1; }
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t47 = ($t46 !== 0);
if ($t47) { break 1; }
__storeI64($l4 + 80, 0);
__storeI64($l4 + 72, $l14);
__storeI32($l4 + 68, 0);
__storeI32($l4 + 64, $l15);
F559::run(($l4 + 64) & 0xFFFFFFFF, $l14, $l14, 2393348797);
if (($addr = $l4 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t48;
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t49;
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t50);
__storeI64($l0 + 2648, $l14);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l15);
} while (false);
F71::run(((($l15 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 688) & 0xFFFFFFFF, ($l4 + 160) & 0xFFFFFFFF, $l9);
} while (false);
$t51 = !(($l8 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t51) { break 5; }
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t53 = ($t52 !== 0);
if ($t53) { break 1; }
__storeI64($l4 + 80, 0);
__storeI64($l4 + 72, $l14);
__storeI32($l4 + 68, 0);
__storeI32($l4 + 64, $l15);
F559::run(($l4 + 64) & 0xFFFFFFFF, $l14, $l14, 2393348797);
if (($addr = $l4 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t54;
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t55;
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t56);
__storeI64($l0 + 2648, $l8);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l15);
} while (false);
F71::run(((($l15 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 712) & 0xFFFFFFFF, ($l4 + 160) & 0xFFFFFFFF, $l9);
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t58 = ($t57 < 1);
if ($t58) { break 1; }
F64::run(($l4 + 160) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t59;
$t60 = !(($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t60) { break 5; }
$l17 = (1.0) - $l10;
$l11 = $l17 * $l11;
do {
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t61 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t62 = __loadI64((($l9 + 304) & 0xFFFFFFFF));
$l13 = $t62;
$t63 = __loadI64((($l9 + 296) & 0xFFFFFFFF));
$t64 = (((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $t63) === 0);
if ($t64) { break 1; }
$l15 = ($l0 + 2488) & 0xFFFFFFFF;
$t65 = F802::run($l15, ($l9 + 288) & 0xFFFFFFFF);
$t66 = $t65 & 1;
if ($t66) { break 1; }
if (($addr = $l0 + 2744) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t67;
$t68 = F74::run(($l0 + 2736) & 0xFFFFFFFF, 16, 2393348797);
$l9 = $t68;
__storeI32($l9 + 8, $l2);
__storeF64($l9, ($l5 * $l10) + $l11);
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t70 = !(($l7 ^ \PHP_INT_MIN) < ($t69 ^ \PHP_INT_MIN));
if ($t70) { break 7; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t71 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t72 = __loadI64((($l9 + 288) & 0xFFFFFFFF));
__storeI64($l4 + 136, $t72);
$t73 = __loadI64((($l9 + 296) & 0xFFFFFFFF));
__storeI64($l4 + 144, $t73);
$t74 = __loadI64((($l9 + 304) & 0xFFFFFFFF));
$l8 = $t74;
__storeI64($l4 + 152, $l8);
do {
do {
$t75 = ($l8 > 0);
if ($t75) { break 1; }
$t76 = ($l8 !== -5764607523034234880);
if ($t76) { break 2; }
} while (false);
F73::run(($l4 + 136) & 0xFFFFFFFF);
if (($addr = $l4 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t77;
} while (false);
if (($addr = $l4 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 140) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F381::run($l15, $t78, $t79, $t80, $l8, $l16);
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t81;
} while (false);
$t82 = !(($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t82) { break 7; }
do {
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t83 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 690) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t84 = \ord($__bloodpdfEngineM[$addr]);
$l15 = $t84;
$t85 = ($l15 === 0);
if ($t85) { break 1; }
$l16 = ($l9 + 376) & 0xFFFFFFFF;
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t86;
$l18 = ($l9 + 368) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t88 = (((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $t87) === 0);
if ($t88) { break 1; }
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t89;
__storeI64($l4 + 112, $l8);
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 104, $t90);
$t91 = __loadI64((($l9 + 360) & 0xFFFFFFFF));
__storeI64($l4 + 96, $t91);
$l19 = ($l5 * $l10) + $l11;
do {
do {
$t92 = ($l8 > 0);
if ($t92) { break 1; }
$t93 = ($l8 !== -5764607523034234880);
if ($t93) { break 2; }
} while (false);
F73::run(($l4 + 96) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 133, $l15);
__storeI32($l4 + 128, $l2);
__storeF64($l4 + 120, $l19);
$t94 = __loadI328U((($l9 + 689) & 0xFFFFFFFF));
__storeI328($l4 + 132, $t94);
$t95 = F74::run(($l0 + 2760) & 0xFFFFFFFF, 40, 2393348797);
__copy($__bloodpdfEngineM, $t95, ($l4 + 96) & 0xFFFFFFFF, 40);
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t96;
} while (false);
$t97 = !(($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t97) { break 8; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t98 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t99 = __loadI64((($l6 + 272) & 0xFFFFFFFF));
$t100 = __loadI64((($l6 + 280) & 0xFFFFFFFF));
$t101 = F340::run($l1, $t99, $t100);
$t102 = (($t101 & 1) === 0);
if ($t102) { break 11; }
$l9 = ($l4 + 32) & 0xFFFFFFFF;
$l12 = $l12 * $l17;
if (($addr = $l1 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t104 = ($t103 === 0);
if ($t104) { break 9; }
if (($addr = $l0 + 2112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t106 = __loadI6432U($l1 + 96);
$l7 = $t106;
$t107 = !(($l7 ^ \PHP_INT_MIN) < ($t105 ^ \PHP_INT_MIN));
if ($t107) { break 9; }
F1158::run(($l4 + 64) & 0xFFFFFFFF, ($l0 + 1896) & 0xFFFFFFFF, $l7);
if (($addr = $l4 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t108;
break 10;
} while (false);
F48::run(1196674398, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1196674398, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1196674398, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1196674398, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1196674398, 140);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1196674398, 178);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1196674398, 187);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1196674398, 233);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t109;
} while (false);
$t110 = __loadI64((($l6 + 280) & 0xFFFFFFFF));
__storeI64($l9 + 16, $t110);
$t111 = __loadI64((($l6 + 264) & 0xFFFFFFFF));
__storeI64($l9, $t111);
$t112 = __loadI64((($l6 + 272) & 0xFFFFFFFF));
__storeI64($l9 + 8, $t112);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l4 + 24, $l10 * $t113);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l4 + 16, $l10 * $t114);
__storeF64($l4 + 8, ($l5 * $l10) + $l11);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l4, ($l10 * $t115) + $l12);
do {
do {
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t116;
$t117 = ($l7 > 0);
if ($t117) { break 1; }
$t118 = ($l7 !== -5764607523034234880);
if ($t118) { break 2; }
} while (false);
F73::run($l9);
} while (false);
__storeI32($l4 + 60, $l2);
__storeI32($l4 + 56, $l15);
$t119 = F68::run(($l0 + 2784) & 0xFFFFFFFF, 64, 2393348797);
__copy($__bloodpdfEngineM, $t119, $l4, 64);
} while (false);
$l6 = ($l3 + 1) & 0xFFFFFFFF;
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t120;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t121 = ($l7 === 0);
if ($t121) { break 2; }
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2036::run($l0, ($t122 + $l3) & 0xFFFFFFFF, $l2, $l6);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 208) & 0xFFFFFFFF;
}
}
