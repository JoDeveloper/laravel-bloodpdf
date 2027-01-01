<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2216 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0;
$l33 = 0.0;
$l18 = ($__bloodpdfEngineG0 - 2288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l18;
__fill($__bloodpdfEngineM, ($l18 + 1712) & 0xFFFFFFFF, 0, 480);
do {
$t0 = ($l8 >= 17);
if ($t0) { break 1; }
do {
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t1;
$t2 = !(($l1 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l20 = ($l8 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t3;
$t4 = __loadI32((((($l21 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l1 = $t4;
$l22 = ($l18 + 191) & 0xFFFFFFFF;
$l23 = (($l18 + 1712) & 0xFFFFFFFF) | 1;
$l24 = ($l18 + 912) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = $l1;
$t5 = ($l8 === 4294967295);
if ($t5) { break 3; }
do {
do {
$t6 = !(($l8 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
$l25 = ($l21 + ((($l8 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l25 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t7;
do {
do {
if (($addr = $l25 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = ($t8 + 4294967295) & 0xFFFFFFFF;
if ($t9 === 0) { break 2; } elseif ($t9 === 1) { break 1; } else { continue 5; }
} while (false);
F471::run(($l18 + 56) & 0xFFFFFFFF, $l0, $l8);
if (($addr = $l18 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 744, $t10);
if (($addr = $l18 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 736, $t11);
if (($addr = $l18 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 728, $t12);
F2212::run(($l18 + 32) & 0xFFFFFFFF, ($l18 + 728) & 0xFFFFFFFF);
if (($addr = $l18 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t13;
if (($addr = $l18 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t14;
if (($addr = $l18 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t15;
if (($addr = $l18 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t16;
do {
if (($addr = $l18 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = ($t17 < 1);
if ($t18) { break 1; }
F64::run(($l18 + 728) & 0xFFFFFFFF);
} while (false);
__storeI32($l18 + 2268, $l8);
__storeI32($l18 + 2264, $l25);
__storeI64($l18 + 2280, $l26);
__storeI64($l18 + 2272, $l27);
do {
do {
$t19 = (((($l26 < -6917529027641081856)) ? (((($l26 >> 56) & 255)) & 31) : $l27) === 0);
if ($t19) { break 1; }
F65::run(($l18 + 8) & 0xFFFFFFFF, ($l18 + 2264) & 0xFFFFFFFF);
if (($addr = $l18 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t20;
__storeI64($l18 + 2256, $l26);
if (($addr = $l18 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t21;
__storeI64($l18 + 2248, $l27);
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 2240, $t22);
$t23 = (((int)((((($l26 < -6917529027641081856)) ? (((($l26 >> 56) & 255)) & 31) : $l27) === 0))) === 0);
if ($t23) { break 2; }
do {
$t24 = ($l26 < 1);
if ($t24) { break 1; }
F64::run(($l18 + 2240) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l18 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = ($t25 < 1);
if ($t26) { break 1; }
F64::run(($l18 + 2264) & 0xFFFFFFFF);
} while (false);
if (($addr = $l11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$t28 = ($t27 === 0);
if ($t28) { continue 6; }
__storeI328($l12, 1);
continue 6;
} while (false);
$t29 = ($l26 < 1);
if ($t29) { continue 5; }
F64::run(($l18 + 2264) & 0xFFFFFFFF);
continue 5;
} while (false);
$t30 = F66::run(($l18 + 2264) & 0xFFFFFFFF, 1244232);
$l28 = $t30;
$t31 = F887::run(($l18 + 2264) & 0xFFFFFFFF, 1244232);
$l25 = $t31;
do {
if (($addr = $l18 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = ($t32 < 1);
if ($t33) { break 1; }
F64::run(($l18 + 2264) & 0xFFFFFFFF);
} while (false);
$l8 = ($l18 + 2240) & 0xFFFFFFFF;
do {
if (($addr = $l11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t34 = \ord($__bloodpdfEngineM[$addr]);
$t35 = ($t34 !== 1);
if ($t35) { break 1; }
if (($addr = $l12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$t37 = ((($l28 | $t36) & 1) === 0);
if ($t37) { break 1; }
__storeI64($l18 + 2232, 0);
__storeI32($l18 + 2220, 0);
__storeI32($l18 + 2216, 1093912);
__storeI64($l18 + 2224, 1);
F191::run(($l18 + 2240) & 0xFFFFFFFF, ($l18 + 2216) & 0xFFFFFFFF);
$l8 = ($l18 + 2216) & 0xFFFFFFFF;
if (($addr = $l18 + 2256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t39 = ($t38 < 1);
if ($t39) { break 1; }
F64::run(($l18 + 2240) & 0xFFFFFFFF);
} while (false);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 2208, $t40);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 2200, $t41);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 2192, $t42);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t43;
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 485) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t45 = \ord($__bloodpdfEngineM[$addr]);
F2213::run(($l18 + 1712) & 0xFFFFFFFF, $l0, $l5, ($l18 + 2192) & 0xFFFFFFFF, $l2, $l29, $t44, ($t45) ? $l7 : (0.0), $l16);
do {
if (($addr = $l18 + 2208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t47 = ($t46 < 1);
if ($t47) { break 1; }
F64::run(($l18 + 2192) & 0xFFFFFFFF);
} while (false);
$l8 = $l25 & 1;
if (($addr = $l18 + 1712) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t48 = \ord($__bloodpdfEngineM[$addr]);
$l25 = $t48;
__copy($__bloodpdfEngineM, ($l18 + 184) & 0xFFFFFFFF, $l23, 471);
__fill($__bloodpdfEngineM, ($l18 + 1712) & 0xFFFFFFFF, 0, 472);
if (($addr = $l18 + 2184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t49;
do {
$t50 = ($l25 === 0);
if ($t50) { break 1; }
__copy($__bloodpdfEngineM, ($l18 + 1248) & 0xFFFFFFFF, $l22, 464);
F2214::run($l13, ($l18 + 1248) & 0xFFFFFFFF, $l2);
} while (false);
__storeI328($l11, 1);
__storeI328($l12, $l8);
__storeF64($l9, $l29 + $l30);
continue 4;
} while (false);
F873::run(($l18 + 136) & 0xFFFFFFFF, $l0, $l8);
if (($addr = $l18 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t51;
__storeI64($l18 + 720, $l27);
if (($addr = $l18 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 712, $t52);
if (($addr = $l18 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 704, $t53);
F1744::run(($l18 + 112) & 0xFFFFFFFF, ($l18 + 704) & 0xFFFFFFFF);
__storeI32($l18 + 684, 0);
if (($addr = $l18 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t54;
__storeI64($l18 + 696, $l26);
if (($addr = $l18 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t55;
__storeI64($l18 + 688, $l31);
if (($addr = $l18 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t56;
__storeI32($l18 + 680, $l28);
do {
$t57 = ($l27 < 1);
if ($t57) { break 1; }
F64::run(($l18 + 704) & 0xFFFFFFFF);
} while (false);
$l25 = 0;
do {
$l32 = (int)(($l26 < -6917529027641081856));
$t58 = ((($l32) ? (((($l26 >> 56) & 255)) & 31) : $l31) !== 5);
if ($t58) { break 1; }
$t59 = F21::run(($l32) ? (($l18 + 680) & 0xFFFFFFFF) : $l28, 1054911, 5);
$l25 = (int)(($t59 === 0));
} while (false);
do {
$t60 = ($l26 < 1);
if ($t60) { break 1; }
F64::run(($l18 + 680) & 0xFFFFFFFF);
} while (false);
$t61 = ($l25 === 0);
if ($t61) { continue 3; }
$t62 = F1897::run($l0, $l8);
$t63 = (($t62 & 1) === 0);
if ($t63) { continue 3; }
F2205::run(($l18 + 184) & 0xFFFFFFFF, $l2);
__copy($__bloodpdfEngineM, ($l18 + 752) & 0xFFFFFFFF, ($l18 + 184) & 0xFFFFFFFF, 496);
F1979::run(($l18 + 752) & 0xFFFFFFFF, $l0, $l8, $l3, $l4, $l6, 0);
if (($addr = $l18 + 1238) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t64 = \ord($__bloodpdfEngineM[$addr]);
$t65 = $t64;
if ($t65) { break 2; }
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t66;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t67;
if (($addr = $l18 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1893::run(($l18 + 96) & 0xFFFFFFFF, $l0, $l8, 1243920, $l3, $t68);
if (($addr = $l18 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t69;
if (($addr = $l18 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t70;
if (($addr = $l18 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1893::run(($l18 + 80) & 0xFFFFFFFF, $l0, $l8, 1243992, $l4, $t71);
if (($addr = $l18 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t72;
do {
do {
if (($addr = $l18 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = (int)(($t73 === 1));
$t74 = $l25;
if ($t74) { break 1; }
$t75 = ($l26 !== 1);
if ($t75) { break 2; }
} while (false);
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2215::run($l13, $l14, $t76, $l17);
$l30 = (($l26 === 1)) ? (\unpack('e', \pack('q', $l27))[1]) : $l30;
__storeF64($l15, $l30);
if (($addr = $l24 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t77;
__storeI64($l18 + 176, $l26);
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 160, $t78);
if (($addr = $l24 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 168, $t79);
do {
do {
$t80 = ($l26 > 0);
if ($t80) { break 1; }
$t81 = ($l26 !== -5764607523034234880);
if ($t81) { break 2; }
} while (false);
F73::run(($l18 + 160) & 0xFFFFFFFF);
} while (false);
$l33 = \unpack('e', \pack('q', $l31))[1];
do {
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t83 = ($t82 < 1);
if ($t83) { break 1; }
F64::run($l14);
} while (false);
$l29 = ($l25) ? $l33 : $l29;
if (($addr = $l18 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 16, $t84);
if (($addr = $l18 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 8, $t85);
if (($addr = $l18 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14, $t86);
__storeI328($l12, 0);
} while (false);
if (($addr = $l18 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t88 = F1892::run($l0, $l8, 1243944, $l3, $t87);
__storeF64($l9, $t88 + $l30);
if (($addr = $l18 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t90 = F1892::run($l0, $l8, 1244016, $l4, $t89);
__storeF64($l10, $t90 + $l29);
if (($addr = $l18 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2216::run($l0, $l8, ($l18 + 752) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l7 * $t91, $l20, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17);
F1569::run(($l18 + 752) & 0xFFFFFFFF);
continue 3;
} while (false);
F48::run(1530788020, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1569::run(($l18 + 752) & 0xFFFFFFFF);
continue 1;
}
} while (false);
F48::run(1530788020, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l18 + 2288) & 0xFFFFFFFF;
}
}
