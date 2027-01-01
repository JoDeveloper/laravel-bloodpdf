<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F409 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l4 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F799::run($l0, $l1, $l2, $l3);
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
$t1 = ($l5 === 4294967295);
if ($t1) { break 1; }
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $l5;
$t3 = !(($l6 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
F800::run($l0, $l1, $l2, $l3);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $l2;
$t5 = !(($l7 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = !(($l6 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN));
if ($t7) { break 3; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t8 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t9;
if (($addr = $l1 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t10;
do {
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t11 + ((($l5 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t12 = __loadI64((($l1 + 536) & 0xFFFFFFFF));
$t13 = ($t12 === 0);
if ($t13) { break 1; }
if (($addr = $l0 + 3032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$t16 = __loadI64((($l1 + 544) & 0xFFFFFFFF));
__storeI64($l4 + 112, $t16);
$t17 = __loadI64((($l1 + 536) & 0xFFFFFFFF));
__storeI64($l4 + 104, $t17);
$t18 = __loadI64((($l1 + 528) & 0xFFFFFFFF));
__storeI64($l4 + 96, $t18);
F500::run(($l4 + 96) & 0xFFFFFFFF);
if (($addr = $l4 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t19;
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t20;
F552::run($l0, (($l10 === 0)) ? 1298688 : $l1, $l10, $l2, 0);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = ($t21 === 0);
if ($t22) { break 1; }
F85::run($l1);
} while (false);
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = !(($l6 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN));
if ($t24) { break 4; }
do {
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t26 = __loadI32((((($t25 + ((($l5 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 684) & 0xFFFFFFFF));
$l1 = $t26;
$t27 = ($l1 === 4294967295);
if ($t27) { break 1; }
if (($addr = $l0 + 3080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = !(($l1 ^ \PHP_INT_MIN) < ($t28 ^ \PHP_INT_MIN));
if ($t29) { break 1; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t30;
$t31 = !(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t31) { break 1; }
if (($addr = $l0 + 3072) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($t32 + ((($l1 * 136) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t33 = __loadI64((($l12 + 104) & 0xFFFFFFFF));
__storeI64($l4 + 72, $t33);
$t34 = __loadI64((($l12 + 112) & 0xFFFFFFFF));
__storeI64($l4 + 80, $t34);
$t35 = __loadI64((($l12 + 120) & 0xFFFFFFFF));
$l10 = $t35;
__storeI64($l4 + 88, $l10);
do {
do {
$t36 = ($l10 > 0);
if ($t36) { break 1; }
$t37 = ($l10 !== -5764607523034234880);
if ($t37) { break 2; }
} while (false);
F73::run(($l4 + 72) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t38;
$l13 = ($l12 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t39 = __loadI32((($l13 + 688) & 0xFFFFFFFF));
$t40 = __loadI64((($l13 + 696) & 0xFFFFFFFF));
$l10 = $t40;
$t41 = F801::run((($l10 === 0)) ? 1298688 : $t39, $l10, ($l4 + 72) & 0xFFFFFFFF);
$t42 = $t41 & 1;
if ($t42) { break 1; }
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t44 = ($t43 !== 0);
if ($t44) { break 1; }
__storeI64($l4 + 136, 0);
__storeI64($l4 + 128, $l11);
__storeI32($l4 + 124, 0);
__storeI32($l4 + 120, $l12);
F559::run(($l4 + 120) & 0xFFFFFFFF, $l11, $l11, 1492305251);
if (($addr = $l4 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t45;
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t46;
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t47);
__storeI64($l0 + 2648, $l11);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l12);
} while (false);
F71::run(((($l12 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 688) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF, $l1);
} while (false);
$t48 = !(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t48) { break 6; }
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t50 = ($t49 !== 0);
if ($t50) { break 1; }
__storeI64($l4 + 136, 0);
__storeI64($l4 + 128, $l11);
__storeI32($l4 + 124, 0);
__storeI32($l4 + 120, $l12);
F559::run(($l4 + 120) & 0xFFFFFFFF, $l11, $l11, 1492305251);
if (($addr = $l4 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t51;
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t52;
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t53);
__storeI64($l0 + 2648, $l7);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l12);
} while (false);
F71::run(((($l12 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 712) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF, $l1);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t55 = ($t54 < 1);
if ($t55) { break 1; }
F64::run(($l4 + 72) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t56;
$t57 = !(($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t57) { break 6; }
$l9 = ((1.0) - $l8) * $l9;
do {
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t58 + ((($l5 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t59 = __loadI64((($l1 + 304) & 0xFFFFFFFF));
$l10 = $t59;
$t60 = __loadI64((($l1 + 296) & 0xFFFFFFFF));
$t61 = (((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $t60) === 0);
if ($t61) { break 1; }
$l12 = ($l0 + 2488) & 0xFFFFFFFF;
$t62 = F802::run($l12, ($l1 + 288) & 0xFFFFFFFF);
$t63 = $t62 & 1;
if ($t63) { break 1; }
if (($addr = $l0 + 2744) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t64;
$t65 = F74::run(($l0 + 2736) & 0xFFFFFFFF, 16, 1492305251);
$l1 = $t65;
__storeI32($l1 + 8, $l2);
__storeF64($l1, ($l3 * $l8) + $l9);
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t67 = !(($l6 ^ \PHP_INT_MIN) < ($t66 ^ \PHP_INT_MIN));
if ($t67) { break 8; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t68 + ((($l5 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t69 = __loadI64((($l1 + 288) & 0xFFFFFFFF));
__storeI64($l4 + 48, $t69);
$t70 = __loadI64((($l1 + 296) & 0xFFFFFFFF));
__storeI64($l4 + 56, $t70);
$t71 = __loadI64((($l1 + 304) & 0xFFFFFFFF));
$l7 = $t71;
__storeI64($l4 + 64, $l7);
do {
do {
$t72 = ($l7 > 0);
if ($t72) { break 1; }
$t73 = ($l7 !== -5764607523034234880);
if ($t73) { break 2; }
} while (false);
F73::run(($l4 + 48) & 0xFFFFFFFF);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t74;
} while (false);
if (($addr = $l4 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F381::run($l12, $t75, $t76, $t77, $l7, $l13);
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t78;
} while (false);
$t79 = !(($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t79) { break 8; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t80 + ((($l5 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 690) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t81 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t81;
$t82 = ($l5 === 0);
if ($t82) { break 1; }
$l12 = ($l1 + 376) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t83;
$l13 = ($l1 + 368) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t85 = (((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t84) === 0);
if ($t85) { break 1; }
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t86;
__storeI64($l4 + 24, $l6);
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t87);
$t88 = __loadI64((($l1 + 360) & 0xFFFFFFFF));
__storeI64($l4 + 8, $t88);
$l3 = ($l3 * $l8) + $l9;
do {
do {
$t89 = ($l6 > 0);
if ($t89) { break 1; }
$t90 = ($l6 !== -5764607523034234880);
if ($t90) { break 2; }
} while (false);
F73::run(($l4 + 8) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 45, $l5);
__storeI32($l4 + 40, $l2);
__storeF64($l4 + 32, $l3);
$t91 = __loadI328U((($l1 + 689) & 0xFFFFFFFF));
__storeI328($l4 + 44, $t91);
$t92 = F74::run(($l0 + 2760) & 0xFFFFFFFF, 40, 1492305251);
__copy($__bloodpdfEngineM, $t92, ($l4 + 8) & 0xFFFFFFFF, 40);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 144) & 0xFFFFFFFF;
return;
} while (false);
F48::run(746152625, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(746152625, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(746152625, 62);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(746152625, 121);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(746152625, 129);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(746152625, 165);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(746152625, 174);
throw new \RuntimeException('wasm trap: unreachable');
}
}
