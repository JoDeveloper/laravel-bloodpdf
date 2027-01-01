<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1704 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
do {
$t0 = ($l8 >= 256);
if ($t0) { break 1; }
$l10 = 0;
do {
do {
$t1 = ($l1 !== 0);
if ($t1) { break 1; }
$l11 = 0;
break 2;
} while (false);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l11 = (int)(($t3 === 11));
$l10 = ($l11) ? $t2 : 0;
} while (false);
$l12 = ($l8 + 1) & 0xFFFFFFFF;
$l13 = ((($l9 + 96) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t4;
$l15 = ($l5 + 216) & 0xFFFFFFFF;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l17 = $l16;
$t5 = ($l17 === $l1);
if ($t5) { break 2; }
do {
do {
do {
do {
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = ($l0 + (__mul32((($l17 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
if (($addr = $l18 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t7;
$t8 = !(($l8 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
$l16 = (\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1));
if (($addr = $l2 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t9 + ((($l8 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t10 = F1193::run($l18, $l8);
$t11 = $t10 & 1;
if ($t11) { continue 5; }
$t12 = F1666::run($l18, $l8);
$l19 = $t12;
do {
if (($addr = $l8 + 3041) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = $t13;
if ($t14) { break 1; }
if (($addr = $l18 + 103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = $t15 & 4;
if ($t16) { break 1; }
if (($addr = $l18 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t17;
$t18 = ($l20 <= (0.0));
if ($t18) { break 1; }
if (($addr = $l18 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t19;
$t20 = ($l21 <= (0.0));
if ($t20) { break 1; }
do {
if (($addr = $l8 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t21;
if (($addr = $l8 + 2728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t22;
$t23 = ($l22 > $l23);
if ($t23) { break 1; }
$t24 = ($l23 != $l23);
if ($t24) { break 1; }
do {
$t25 = ($l22 == $l23);
if ($t25) { break 1; }
$l22 = $l23;
break 2;
} while (false);
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l23))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
} while (false);
do {
if (($addr = $l8 + 2744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t26;
if (($addr = $l8 + 2712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t27;
$t28 = ($l23 > $l24);
if ($t28) { break 1; }
$t29 = ($l24 != $l24);
if ($t29) { break 1; }
do {
$t30 = ($l23 == $l24);
if ($t30) { break 1; }
$l23 = $l24;
break 2;
} while (false);
$l23 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l24))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1];
} while (false);
do {
$t31 = ($l22 > $l23);
if ($t31) { break 1; }
$t32 = ($l23 != $l23);
if ($t32) { break 1; }
do {
$t33 = ($l22 == $l23);
if ($t33) { break 1; }
$l22 = $l23;
break 2;
} while (false);
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l23))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
} while (false);
do {
$t34 = __loadI328U((($l8 + 3027) & 0xFFFFFFFF));
$t35 = $t34;
if ($t35) { break 1; }
do {
$t36 = ($l22 <= (0.0));
if ($t36) { break 1; }
if (($addr = $l18 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
$t38 = (((($t37 + 4294967289) & 0xFFFFFFFF) & 255) > 3);
if ($t38) { break 2; }
} while (false);
$t39 = __loadI64((($l8 + 1792) & 0xFFFFFFFF));
$t40 = ($t39 !== 0);
if ($t40) { break 1; }
$t41 = __loadI64((($l8 + 2520) & 0xFFFFFFFF));
$l25 = $t41;
$t42 = __loadI64((($l8 + 2512) & 0xFFFFFFFF));
$t43 = (((($l25 < -6917529027641081856)) ? (((($l25 >> 56) & 255)) & 31) : $t42) !== 0);
if ($t43) { break 1; }
if (($addr = $l8 + 600) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t44 = \ord($__bloodpdfEngineM[$addr]);
$t45 = $t44;
if ($t45) { break 1; }
if (($addr = $l8 + 176) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t46 = \ord($__bloodpdfEngineM[$addr]);
$t47 = $t46;
if ($t47) { break 1; }
if (($addr = $l8 + 1016) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t48 = \ord($__bloodpdfEngineM[$addr]);
$t49 = $t48;
if ($t49) { break 1; }
$t50 = __loadI64((($l8 + 2536) & 0xFFFFFFFF));
$t51 = ($t50 !== 0);
if ($t51) { break 1; }
if (($addr = $l18 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t52;
$t53 = ($l26 === 4294967295);
if ($t53) { break 2; }
$t54 = !(($l26 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t54) { break 2; }
$t55 = __loadI64((((($l3 + ((($l26 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 512) & 0xFFFFFFFF));
$t56 = ($t55 === 0);
if ($t56) { break 2; }
} while (false);
$l23 = 0.0;
do {
if (($addr = $l18 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t57 = \ord($__bloodpdfEngineM[$addr]);
$t58 = ($t57 !== 11);
if ($t58) { break 1; }
if (($addr = $l8 + 3079) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t59 = \ord($__bloodpdfEngineM[$addr]);
$l23 = ($t59) ? ($l22 * (0.5)) : (0.0);
} while (false);
if (($addr = $l8 + 1792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t60;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l26 = ((__mul32((($l25 & 0xFFFFFFFF)), 40)) + 36) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t61 = ($l27 === $l25);
if ($t61) { break 2; }
$l25 = (\is_int($v64 = $l25 + 1) ? $v64 : __add64($l25, 1));
if (($addr = $l8 + 1784) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t62;
$l29 = ($l28 + $l26) & 0xFFFFFFFF;
$l30 = ($l26 + 40) & 0xFFFFFFFF;
$l26 = $l30;
if (($addr = $l29) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t63 = \ord($__bloodpdfEngineM[$addr]);
$t64 = $t63 & 1;
if ($t64) { continue 1; }
break;
}
do {
$l26 = ((($l28 + $l30) & 0xFFFFFFFF) + 4294967220) & 0xFFFFFFFF;
if (($addr = $l26) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = \abs($t65);
if (($addr = $l26 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t66;
$l31 = \abs($l24);
$t67 = ($l22 > $l31);
if ($t67) { break 1; }
$t68 = ($l24 != $l24);
if ($t68) { break 1; }
do {
$t69 = ($l22 == $l31);
if ($t69) { break 1; }
$l22 = $l31;
break 2;
} while (false);
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l31))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
} while (false);
if (($addr = $l26 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l26 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t70 + ($t71 + $l22);
$t72 = ($l23 > $l22);
if ($t72) { continue 2; }
$t73 = ($l22 != $l22);
if ($t73) { continue 2; }
$l23 = (($l23 == $l22)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1]) : $l22;
continue 2;
} while (false);
break;
}
$l22 = $l23 + $l23;
__storeF64($l9 + 232, $l21 + $l22);
__storeF64($l9 + 224, $l20 + $l22);
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 216, $t74 - $l23);
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 208, $t75 - $l23);
do {
$t76 = (($l19 & 1) === 0);
if ($t76) { break 1; }
F2352::run($l7, ($l9 + 208) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
$t77 = ($l10 !== 0);
if ($t77) { break 1; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t79;
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t81 = F2353::run($t78, $l25, ($l9 + 208) & 0xFFFFFFFF, 0, $l25, $t80);
$t82 = $t81 & 1;
if ($t82) { break 2; }
break 3;
} while (false);
$l29 = 1;
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t83;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t85 = F2353::run($l8, $t84, ($l9 + 208) & 0xFFFFFFFF, 0, $l10, $l14);
$t86 = $t85 & 1;
if ($t86) { break 9; }
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t87;
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t89 = F2353::run($l8, $l25, ($l9 + 208) & 0xFFFFFFFF, $l10, $l25, $t88);
$t90 = (($t89 & 1) === 0);
if ($t90) { break 2; }
} while (false);
$t91 = ($l11 === 0);
if ($t91) { break 5; }
$l25 = 0;
$l8 = $l0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t92 = ($l1 === $l25);
if ($t92) { break 4; }
$t93 = F1870::run($l8, $l2, $l3, $l4);
$l26 = $t93;
do {
$t94 = ($l17 === $l25);
if ($t94) { break 1; }
$l8 = ($l8 + 104) & 0xFFFFFFFF;
$l25 = (\is_int($v64 = $l25 + 1) ? $v64 : __add64($l25, 1));
$t95 = $l26 & 1;
if ($t95) { continue 2; }
} while (false);
break;
}
$l29 = 1;
$t96 = (($l26 & 1) === 0);
if ($t96) { break 8; }
} while (false);
$l8 = $l18;
do {
do {
do {
if (($addr = $l18 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t97 = \ord($__bloodpdfEngineM[$addr]);
$t98 = ($t97 + 4294967284) & 0xFFFFFFFF;
if ($t98 === 0) { break 1; } elseif ($t98 === 1) { break 2; } else { break 3; }
} while (false);
if (($addr = $l18 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 48, $t99);
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 40, $t100);
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 32, $t101);
if (($addr = $l18 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 56, $t102 + (0.5));
$l8 = ($l9 + 32) & 0xFFFFFFFF;
} while (false);
F2352::run($l7, $l8);
} while (false);
$t103 = __loadI6416U($l18 + 100);
$l25 = $t103;
$t104 = __loadI6432U($l18 + 96);
$l17 = $t104;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t105 = ($l25 === 0);
if ($t105) { break 2; }
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t107 = !(($l17 ^ \PHP_INT_MIN) < ($t106 ^ \PHP_INT_MIN));
if ($t107) { break 2; }
F1158::run(($l9 + 176) & 0xFFFFFFFF, $l5, $l17);
if (($addr = $l9 + 206) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l8 = $t108;
do {
do {
if (($addr = $l7 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t109 = \ord($__bloodpdfEngineM[$addr]);
$t110 = ($t109 !== 1);
if ($t110) { break 1; }
if (($addr = $l7 + 50) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t112 = (($t111 & 65535) !== ($l8 & 65535));
if ($t112) { break 1; }
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t113;
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t114;
break 2;
} while (false);
F141::run(($l9 + 156) & 0xFFFFFFFF, $l5, $l8);
__storeI3216($l7 + 50, $l8);
__storeI3216($l7 + 48, 1);
if (($addr = $l9 + 164) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l8 = $t115;
$t116 = __loadF32($l9 + 156);
$l22 = $t116;
$t117 = F116::run($l6, $l8, $l22);
$l23 = $t117;
__storeF64($l7 + 32, $l23);
$t118 = F117::run($l6, $l8, $l22);
$l22 = $t118;
__storeF64($l7 + 40, $l22);
} while (false);
__storeF64($l9 + 24, $l23 - $l22);
$t119 = __loadF32($l9 + 188);
__storeF64($l9 + 16, $t119);
if (($addr = $l9 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 8, $t120 - $l23);
$t121 = __loadF32($l9 + 184);
__storeF64($l9, $t121);
F2352::run($l7, $l9);
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1));
$l25 = (\is_int($v64 = $l25 + -1) ? $v64 : __add64($l25, -1));
continue 1;
}
} while (false);
$t122 = __loadI64((($l18 + 40) & 0xFFFFFFFF));
$l17 = $t122;
$t123 = ($l17 === 0);
if ($t123) { continue 5; }
if (($addr = $l18 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t124;
$t125 = (($l19 & 1) === 0);
if ($t125) { break 3; }
__storeI64($l13, 0);
__storeI64($l13 + 8, 0);
__storeI32($l13 + 16, 0);
__storeI64($l9 + 112, 0);
__storeI64($l9 + 104, 0);
__storeI64($l9 + 96, 0);
__storeI64($l9 + 120, -4436860832214679552);
do {
$t126 = F1704::run($l8, $l17, $l2, $l3, $l4, $l5, $l6, ($l9 + 96) & 0xFFFFFFFF, $l12);
$t127 = (($t126 & 1) === 0);
if ($t127) { break 1; }
if (($addr = $l9 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1705::run($t128, $t129);
break 5;
} while (false);
if (($addr = $l9 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t130;
if (($addr = $l9 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t131;
$l8 = $l18;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t132 = ($l17 === 0);
if ($t132) { break 2; }
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 88, $t133);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 80, $t134);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 72, $t135);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 64, $t136);
F2352::run($l7, ($l9 + 64) & 0xFFFFFFFF);
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : __add64($l17, -1));
$l8 = ($l8 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l9 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1705::run($l18, $t137);
continue 5;
} while (false);
F48::run(1161508915, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(498211994, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l29 = 1;
$t138 = F1704::run($l8, $l17, $l2, $l3, $l4, $l5, $l6, $l7, $l12);
$t139 = $t138 & 1;
if ($t139) { break 4; }
continue 2;
} while (false);
break;
}
$l29 = 1;
break 2;
} while (false);
$l29 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l9 + 240) & 0xFFFFFFFF;
return $l29;
}
}
