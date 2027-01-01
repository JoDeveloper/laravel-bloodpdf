<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F579 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0.0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0.0;
$l55 = 0;
$l56 = 0;
$l8 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t0;
__storeI328($l1, 0);
do {
$t1 = ($l9 === 0);
if ($t1) { break 1; }
__copy($__bloodpdfEngineM, ($l8 + 56) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
__storeI64($l8 + 88, 0);
__storeI64($l8 + 96, 0);
__storeI64($l8 + 104, 0);
do {
do {
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 140) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t3;
$t4 = !(($l9 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
do {
if (($addr = $l0 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t6;
$t7 = (($l10 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
F48::run(1174255896, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t8;
if (($addr = $l1 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t9;
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t10 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 2996) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t11;
$l13 = (($l13 > 1)) ? $l13 : 1;
$t12 = __loadI32((($l9 + 3000) & 0xFFFFFFFF));
$l14 = $t12;
$l14 = (($l14 > 1)) ? $l14 : 1;
if (($addr = $l9 + 3085) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$l15 = $t13;
if (($addr = $l0 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t14 + ((($l10 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t15;
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t16;
if (($addr = $l9 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t17;
if (($addr = $l9 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t18;
$l20 = ($l0 + 2144) & 0xFFFFFFFF;
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t20;
F410::run(($l8 + 672) & 0xFFFFFFFF, ($l8 + 56) & 0xFFFFFFFF, $l20, (($l21 === 0)) ? 1298688 : $t19, $l21);
$l19 = $l19 + $l18;
$l22 = $l17 + $l16;
$l21 = 0;
$l9 = 0;
$l10 = 0;
$l23 = 0;
do {
$l24 = (int)(($l11 === 0));
$t21 = $l24;
if ($t21) { break 1; }
F78::run(($l8 + 32) & 0xFFFFFFFF, 0, 0, 0, 8, $l11, 0, 2348511793);
if (($addr = $l8 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t22;
if (($addr = $l8 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t23;
} while (false);
$l25 = ($l0 + 1304) & 0xFFFFFFFF;
$l26 = ($l1 + 40) & 0xFFFFFFFF;
$l27 = $l13;
$l28 = $l14;
$l29 = ($l0 + 2616) & 0xFFFFFFFF;
__storeI64($l8 + 664, $l23);
__storeI64($l8 + 656, 0);
__storeI32($l8 + 652, 0);
__storeI32($l8 + 648, $l10);
$l1 = ($l12 + 24) & 0xFFFFFFFF;
$l17 = $l22 + $l19;
if (($addr = $l8 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t24;
break 2;
} while (false);
F48::run(1174255896, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l11 === $l21);
if ($t25) { break 2; }
do {
do {
$l10 = ($l1 + 4294967280) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t26 - $l16;
$t27 = (((int)(($l16 >= (0.0)))) === 0);
if ($t27) { break 1; }
$t28 = ($l16 != (0.0));
if ($t28) { break 2; }
} while (false);
$l16 = 0.0;
} while (false);
$t29 = F74::run(($l8 + 648) & 0xFFFFFFFF, 8, 2348511793);
__storeF64($t29, $l16);
if (($addr = $l8 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t31 = !(($l21 ^ \PHP_INT_MIN) < ($t30 ^ \PHP_INT_MIN));
if ($t31) { break 3; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t32;
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $l18 + $t33;
if (($addr = $l8 + 648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t35 = __loadF64((($t34 + $l9) & 0xFFFFFFFF));
$l17 = ($l17 + $t35) + $l18;
$l1 = ($l1 + 104) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F581::run(($l8 + 160) & 0xFFFFFFFF, $l26);
if (($addr = $l8 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t36;
$l30 = $l16;
do {
$t37 = ($l16 > $l17);
if ($t37) { break 1; }
$l30 = $l16;
$t38 = ($l17 != $l17);
if ($t38) { break 1; }
$l30 = $l17;
$t39 = ($l16 != $l17);
if ($t39) { break 1; }
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
} while (false);
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t40;
if (($addr = $l8 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l32 = $t41;
if (($addr = $l8 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t42;
if (($addr = $l8 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t43;
$l35 = (($l16 > ($l17 + (0.5)))) ? $l16 : (($l24) ? ((($l16 > (0.5))) ? $l16 : (0.0)) : (0.0));
$l36 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l37 = ($l0 + 1896) & 0xFFFFFFFF;
$l38 = ($l8 + 384) & 0xFFFFFFFF;
$l39 = 0.0;
$l40 = 0;
$l41 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t44 = (($l40 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t44) { break 1; }
$t45 = (((int)(($l35 > (0.02)))) === 0);
if ($t45) { break 4; }
} while (false);
if (($addr = $l8 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l42 = $t46;
$l21 = (\is_int($v64 = $l42 - $l40) ? $v64 : __sub64($l42, $l40));
$l43 = ((($l42 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? 0 : $l21;
$l21 = (\is_int($v64 = $l33 - $l40) ? $v64 : __sub64($l33, $l40));
$l44 = ((($l33 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? 0 : $l21;
$l21 = (\is_int($v64 = $l11 - $l40) ? $v64 : __sub64($l11, $l40));
$l45 = ((($l11 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? 0 : $l21;
$l46 = (\is_int($v64 = $l36 - $l40) ? $v64 : __sub64($l36, $l40));
$l1 = ($l40 & 0xFFFFFFFF);
$l26 = ($l34 + ((($l1 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l8 + 648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t47 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = $l15 & 1;
$l47 = $l41 & 1;
$l48 = ($l47) ? $l22 : (($l12) ? $l22 : (0.0));
$l14 = $l24 & $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t48 = F414::run($l0);
$l49 = $t48;
do {
do {
$t49 = ($l14 === 0);
if ($t49) { break 1; }
$t50 = (((int)(($l48 > ($l49 + (0.02))))) === 0);
if ($t50) { break 1; }
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t51 = \ord($__bloodpdfEngineM[$addr]);
$t52 = (($t51 & 1) === 0);
if ($t52) { break 2; }
} while (false);
do {
do {
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t54;
$t55 = !(($l1 ^ \PHP_INT_MIN) < ($t53 ^ \PHP_INT_MIN));
if ($t55) { break 1; }
$l50 = $l49 + (0.02);
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($t56 + ((($l1 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l10 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t57;
if (($addr = $l10 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t58;
$l21 = 0;
$l1 = $l26;
$l9 = $l13;
if (($addr = $l10 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l51 = $t59;
$l18 = $l51;
$l17 = $l48;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t60 = ($l45 !== $l21);
if ($t60) { break 1; }
$l1 = 1;
$l21 = $l45;
break 3;
} while (false);
$t61 = ($l44 === $l21);
if ($t61) { break 4; }
do {
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t62 = \ord($__bloodpdfEngineM[$addr]);
$t63 = $t62;
if ($t63) { break 1; }
$l52 = 0.0;
break 2;
} while (false);
$t64 = __loadF64((($l1 + 32) & 0xFFFFFFFF));
$l52 = $t64;
} while (false);
$t65 = ($l43 === $l21);
if ($t65) { break 3; }
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l53 = $t66;
F574::run(($l8 + 616) & 0xFFFFFFFF, $l0, $l1, $l18, $l16, $l23);
$l16 = ($l12) ? $l19 : (0.0);
$l10 = (int)(($l46 !== $l21));
$l54 = ($l10) ? $l16 : ((($l35 <= $l50)) ? $l19 : $l16);
$l52 = $l52 + $l53;
do {
do {
if (($addr = $l8 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t67;
$l16 = $l49 - ($l18 - $l51);
$t68 = (((int)(($l16 >= (0.0)))) === 0);
if ($t68) { break 1; }
$t69 = ($l16 != (0.0));
if ($t69) { break 2; }
} while (false);
$l16 = 0.0;
} while (false);
do {
$l17 = $l17 + $l52;
$l16 = $l16 + (0.02);
$t70 = (((int)((($l54 + $l17) <= $l16))) === 0);
if ($t70) { break 1; }
if (($addr = $l8 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t71;
if (($addr = $l8 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t72;
$l1 = ($l1 + 112) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
continue 2;
} while (false);
break;
}
$l1 = (($l10 | $l15) | (((int)(($l19 > (0.0)))) ^ 1)) | (((int)(($l17 <= $l16))) ^ 1);
} while (false);
do {
$t73 = !(($l21 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t73) { break 1; }
$t74 = !__ltu64(((\is_int($v64 = $l21 + $l40) ? $v64 : __add64($l21, $l40))), $l11);
if ($t74) { break 1; }
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t75 = \ord($__bloodpdfEngineM[$addr]);
$t76 = $t75 & 1;
if ($t76) { break 1; }
$t77 = ((($l1 | ((int)(($l21 === 0)))) & 1) === 0);
if ($t77) { break 1; }
$t78 = (($l40 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN));
if ($t78) { break 5; }
F48::run(1174255896, 385);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t79 = !(($l40 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t79) { break 1; }
$t80 = ($l21 !== 0);
if ($t80) { break 1; }
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t81 = \ord($__bloodpdfEngineM[$addr]);
$t82 = ($t81 !== 1);
if ($t82) { break 2; }
$t83 = !(($l40 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN));
if ($t83) { break 7; }
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t85 = ($t84 > (0.0));
if ($t85) { break 11; }
$l21 = 1;
} while (false);
$l23 = (\is_int($v64 = $l40 + $l21) ? $v64 : __add64($l40, $l21));
$t86 = (($l23 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t86) { break 5; }
$l23 = (\is_int($v64 = $l11 - $l23) ? $v64 : __sub64($l11, $l23));
$t87 = (($l11 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t87) { break 4; }
do {
$t88 = ($l23 === 0);
if ($t88) { break 1; }
$t89 = !(($l23 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN));
if ($t89) { break 1; }
$t90 = !(($l27 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t90) { break 1; }
$l23 = (\is_int($v64 = $l28 - $l23) ? $v64 : __sub64($l28, $l23));
$l55 = (\is_int($v64 = $l21 - $l23) ? $v64 : __sub64($l21, $l23));
$l55 = ((($l27 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN))) ? $l55 : $l27;
$l21 = ((($l23 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? (((($l55 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? $l55 : $l21) : $l27;
} while (false);
$t91 = ($l47 === 0);
if ($t91) { break 2; }
$t92 = F626::run($l0);
$t93 = (($t92 & 1) === 0);
if ($t93) { break 2; }
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t94 = \ord($__bloodpdfEngineM[$addr]);
$t95 = $t94 & 1;
if ($t95) { break 2; }
$l23 = (\is_int($v64 = $l21 + $l40) ? $v64 : __add64($l21, $l40));
$t96 = !(($l23 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t96) { break 2; }
$t97 = !__ltu64(((\is_int($v64 = $l11 - $l23) ? $v64 : __sub64($l11, $l23))), $l28);
if ($t97) { break 2; }
$t98 = !(($l40 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN));
if ($t98) { break 3; }
__storeI64($l13, 0);
F417::run($l0);
$l41 = 1;
continue 13;
} while (false);
$t99 = (($l40 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN));
if ($t99) { break 9; }
F48::run(1174255896, 414);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 0;
$l14 = 0;
do {
do {
$l45 = (\is_int($v64 = $l21 + $l40) ? $v64 : __add64($l21, $l40));
$l56 = (int)((($l45 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)));
$t100 = $l56;
if ($t100) { break 1; }
$l14 = 1;
$t101 = ($l35 <= $l50);
if ($t101) { break 1; }
$t102 = F403::run($l0);
$t103 = ($t102 < (1.0));
if ($t103) { break 1; }
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t104;
$l10 = ($l9 - $l31) & 0xFFFFFFFF;
$t105 = ($l10 > $l9);
if ($t105) { break 2; }
$l14 = (int)(($l10 > 9999));
} while (false);
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t106;
$t107 = F555::run($l0);
$l16 = $t107;
$t108 = F408::run($l0);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l52 = $t108 + $t109;
$l23 = 0;
$l44 = 0;
do {
$t110 = ($l21 === 0);
if ($t110) { break 1; }
F78::run(($l8 + 8) & 0xFFFFFFFF, 0, 0, 0, 104, $l21, 0, 2348511793);
if (($addr = $l8 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t111;
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l44 = $t112;
} while (false);
$l53 = ($l14) ? $l19 : (($l12) ? $l19 : (0.0));
$l16 = $l2 + $l16;
__storeI64($l8 + 608, $l44);
__storeI64($l8 + 600, 0);
__storeI32($l8 + 596, 0);
__storeI32($l8 + 592, $l1);
$l17 = 0.0;
$l54 = $l48 + $l52;
$l18 = $l54;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = (((\is_int($v64 = $l40 + $l23) ? $v64 : __add64($l40, $l23))) & 0xFFFFFFFF);
$l1 = (($l9 * 112) & 0xFFFFFFFF);
$l10 = ($l9 + 4294967295) & 0xFFFFFFFF;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t113 = ($l21 === $l23);
if ($t113) { break 2; }
$t114 = !__ltu64(((\is_int($v64 = $l40 + $l23) ? $v64 : __add64($l40, $l23))), $l33);
if ($t114) { break 3; }
do {
$t115 = ($l32 !== 0);
if ($t115) { break 1; }
__storeI64($l8 + 632, 0);
__storeI64($l8 + 624, $l33);
__storeI32($l8 + 620, 0);
__storeI32($l8 + 616, $l34);
F583::run(($l8 + 616) & 0xFFFFFFFF, $l33, $l33, 2348511793);
if (($addr = $l8 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l32 = $t116;
if (($addr = $l8 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t117;
if (($addr = $l8 + 616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t118;
} while (false);
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
$l9 = ($l34 + $l1) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t119 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t119;
__copy($__bloodpdfEngineM, ($l8 + 377) & 0xFFFFFFFF, ($l9 + 1) & 0xFFFFFFFF, 111);
__storeI328($l9, 0);
$l1 = ($l1 + 112) & 0xFFFFFFFF;
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$t120 = ($l13 === 0);
if ($t120) { continue 1; }
break;
}
__copy($__bloodpdfEngineM, ($l8 + 488) & 0xFFFFFFFF, $l38, 104);
if (($addr = $l8 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t122 = __ltu64((__add64(((\is_int($v64 = $l40 + $l23) ? $v64 : __add64($l40, $l23))), -1)), $t121);
if ($t122) { break 3; }
F48::run(1174255896, 574);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = $l53 + ($l48 + $l17);
do {
$t123 = $l14;
if ($t123) { break 1; }
$t124 = F414::run($l0);
$l53 = $t124;
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t126 = !(($l26 ^ \PHP_INT_MIN) < ($t125 ^ \PHP_INT_MIN));
if ($t126) { break 4; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t128 = __loadF64((((($t127 + ((($l26 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 904) & 0xFFFFFFFF));
$l53 = $l53 + $t128;
$t129 = ($l18 > $l53);
if ($t129) { break 1; }
$t130 = ($l53 != $l53);
if ($t130) { break 1; }
do {
$t131 = ($l18 == $l53);
if ($t131) { break 1; }
$l18 = $l53;
break 2;
} while (false);
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l53))[1]) & (\unpack('q', \pack('e', $l18))[1]))))[1];
} while (false);
do {
$t132 = (((int)(($l35 > (0.02)))) === 0);
if ($t132) { break 1; }
$l53 = $l35;
do {
$t133 = F414::run($l0);
$l49 = $t133;
$t134 = ($l35 < $l49);
if ($t134) { break 1; }
$l53 = $l35;
$t135 = ($l49 != $l49);
if ($t135) { break 1; }
do {
$t136 = ($l35 == $l49);
if ($t136) { break 1; }
$l53 = $l49;
break 2;
} while (false);
$l53 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l49))[1]) | (\unpack('q', \pack('e', $l35))[1]))))[1];
} while (false);
do {
$t137 = ($l18 > $l53);
if ($t137) { break 1; }
$t138 = ($l53 != $l53);
if ($t138) { break 1; }
do {
$t139 = ($l18 == $l53);
if ($t139) { break 1; }
$l18 = $l53;
break 2;
} while (false);
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l53))[1]) & (\unpack('q', \pack('e', $l18))[1]))))[1];
} while (false);
$l35 = ($l14) ? (0.0) : ($l35 - $l18);
} while (false);
__storeF64($l8 + 368, $l18);
if (($addr = $l8 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 360, $t140);
__storeF64($l8 + 352, $l52);
__storeF64($l8 + 336, $l17);
if (($addr = $l8 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 328, $t141);
__storeF64($l8 + 320, $l54);
if (($addr = $l8 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 344, $l16 + $t142);
if (($addr = $l8 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 312, $l16 + $t143);
do {
$t144 = ($l47 === 0);
if ($t144) { break 1; }
F409::run($l0, ($l8 + 56) & 0xFFFFFFFF, $l26, $l52);
} while (false);
F596::run(($l8 + 208) & 0xFFFFFFFF, ($l8 + 56) & 0xFFFFFFFF, ($l8 + 344) & 0xFFFFFFFF, ($l8 + 312) & 0xFFFFFFFF, $l41, $l14, ($l8 + 592) & 0xFFFFFFFF, $l25, $l20, $l29);
do {
$t145 = $l12;
if ($t145) { break 1; }
$t146 = $l41 & $l14;
if ($t146) { break 1; }
$t147 = F147::run(($l8 + 208) & 0xFFFFFFFF, $l29);
$l21 = $t147;
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t148;
$t149 = !(($l21 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t149) { break 6; }
$l10 = (($l14) ? 0 : 2) | (($l41 ^ 4294967295) & 1);
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t150;
do {
if (($addr = $l0 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t152 = ($t151 !== 0);
if ($t152) { break 1; }
__storeI64($l8 + 632, 0);
__storeI64($l8 + 624, $l23);
__storeI32($l8 + 620, 0);
__storeI32($l8 + 616, $l9);
F148::run(($l8 + 616) & 0xFFFFFFFF, $l23, $l23, 2348511793);
if (($addr = $l8 + 616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t153;
if (($addr = $l8 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t154;
if (($addr = $l8 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2632, $t155);
__storeI64($l0 + 2624, $l23);
__storeI32($l0 + 2620, 0);
__storeI32($l0 + 2616, $l9);
} while (false);
$l1 = __mul32((($l21 & 0xFFFFFFFF)), 696);
__storeF64((((($l9 + $l1) & 0xFFFFFFFF) + 576) & 0xFFFFFFFF), $l39);
if (($addr = $l29) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeF64((((($t156 + $l1) & 0xFFFFFFFF) + 584) & 0xFFFFFFFF), $l30);
if (($addr = $l29) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI328((((($t157 + $l1) & 0xFFFFFFFF) + 691) & 0xFFFFFFFF), $l10);
} while (false);
do {
$t158 = ($l47 === 0);
if ($t158) { break 1; }
do {
if (($addr = $l8 + 156) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l1 = $t159;
$t160 = ($l1 === 0);
if ($t160) { break 1; }
$l21 = $l1;
if (($addr = $l8 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $l52 - $t161;
if (($addr = $l8 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t162;
$l23 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t163 = ($l21 === 0);
if ($t163) { break 2; }
F627::run($l37, $l23, $l16, $l17);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
continue 1;
}
} while (false);
__storeI3216($l8 + 308, $l1);
__storeI32($l8 + 304, $l9);
} while (false);
if (($addr = $l8 + 148) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t164;
$t165 = ($l1 === 4294967295);
if ($t165) { break 1; }
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t166;
$t167 = !(($l1 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t167) { break 1; }
if (($addr = $l29) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t168;
$l1 = (($l1 * 696) & 0xFFFFFFFF);
$t169 = __loadI64((((($l9 + $l1) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF));
$t170 = ($t169 === 0);
if ($t170) { break 1; }
do {
if (($addr = $l0 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t172 = ($t171 !== 0);
if ($t172) { break 1; }
__storeI64($l8 + 632, 0);
__storeI64($l8 + 624, $l21);
__storeI32($l8 + 620, 0);
__storeI32($l8 + 616, $l9);
F148::run(($l8 + 616) & 0xFFFFFFFF, $l21, $l21, 2348511793);
if (($addr = $l8 + 616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t173;
if (($addr = $l8 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t174;
if (($addr = $l8 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2632, $t175);
__storeI64($l0 + 2624, $l21);
__storeI32($l0 + 2620, 0);
__storeI32($l0 + 2616, $l9);
} while (false);
$l1 = ($l9 + $l1) & 0xFFFFFFFF;
$l9 = ($l1 + 240) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t176;
__storeI64($l9, 0);
$l9 = ($l1 + 248) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t177;
__storeI64($l9, 0);
$l1 = ($l1 + 256) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l44 = $t178;
__storeI64($l1, 0);
__storeI64($l8 + 200, $l44);
__storeI64($l8 + 192, $l23);
__storeI64($l8 + 184, $l21);
$t179 = F147::run(($l8 + 208) & 0xFFFFFFFF, $l29);
$l21 = $t179;
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t180;
$t181 = !(($l21 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t181) { break 7; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t182;
do {
if (($addr = $l0 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t184 = ($t183 !== 0);
if ($t184) { break 1; }
__storeI64($l8 + 632, 0);
__storeI64($l8 + 624, $l23);
__storeI32($l8 + 620, 0);
__storeI32($l8 + 616, $l1);
F148::run(($l8 + 616) & 0xFFFFFFFF, $l23, $l23, 2348511793);
if (($addr = $l8 + 616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t185;
if (($addr = $l8 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t186;
if (($addr = $l8 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2632, $t187);
__storeI64($l0 + 2624, $l23);
__storeI32($l0 + 2620, 0);
__storeI32($l0 + 2616, $l1);
} while (false);
$l1 = ($l1 + (__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l9 = ($l1 + 240) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($l1 + 248) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = ($l1 + 256) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F349::run($t188, $t189, $t190);
if (($addr = $l8 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t191);
if (($addr = $l8 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t192);
if (($addr = $l8 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t193);
} while (false);
$l39 = $l39 + $l18;
F558::run($l0, $l26, ($l8 + 208) & 0xFFFFFFFF);
$l41 = 0;
__storeI328($l0 + 3254, 0);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3144, $l18 + $t194);
do {
$t195 = $l56;
if ($t195) { break 1; }
$l40 = $l45;
$t196 = (((int)(($l35 > (0.02)))) === 0);
if ($t196) { continue 21; }
} while (false);
do {
$t197 = !(($l45 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t197) { break 1; }
if (($addr = $l8 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t199 = !(($l45 ^ \PHP_INT_MIN) < ($t198 ^ \PHP_INT_MIN));
if ($t199) { break 8; }
if (($addr = $l8 + 648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI64((($t200 + (((($l45 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
} while (false);
F417::run($l0);
$t201 = __loadI6432U($l0 + 3208);
F420::run($l0, $l3, $l4, $l5, $l6, $l7, $t201);
$l40 = $l45;
continue 20;
} while (false);
F48::run(1174255896, 564);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l8 + 648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t203 = __loadF64((($t202 + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l49 = $t203;
$l18 = $l18 + $l49;
if (($addr = $l8 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F556::run(($l8 + 488) & 0xFFFFFFFF, $l16, $l18 - $t204, $l37, $l29);
F557::run($l0, ($l8 + 488) & 0xFFFFFFFF, $l26);
if (($addr = $l8 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t206 = $l17 + $l49;
$l49 = $t205;
$l17 = $t206 + $l49;
$l18 = $l18 + $l49;
F406::run(($l8 + 592) & 0xFFFFFFFF, ($l8 + 488) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
F48::run(1174255896, 642);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1174255896, 746);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1174255896, 851);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1174255896, 898);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1174255896, 522);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1174255896, 494);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1174255896, 428);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1174255896, 430);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1174255896, 409);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1174255896, 247);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1174255896, 254);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1174255896, 211);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l13, 0);
} while (false);
F417::run($l0);
continue 1;
}
break;
}
break;
}
} while (false);
F48::run(1174255896, 101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F600::run($l34, $l33, $l32);
do {
if (($addr = $l8 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t208 = ($t207 === 0);
if ($t208) { break 1; }
$t209 = __loadI6432U($l8 + 648);
F85::run($t209);
} while (false);
F473::run(0, 0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 704) & 0xFFFFFFFF;
}
}
