<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1139 {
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
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l4 = ($__bloodpdfEngineG0 - 832) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
if (($addr = $l0 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
$t1 = (((int)(($l5 === 0))) === 0);
if ($t1) { break 1; }
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
break 2;
} while (false);
$l10 = 0;
$l9 = 0;
do {
do {
do {
do {
do {
if (($addr = $l0 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t2;
$t3 = __loadI64((($l12 + 2632) & 0xFFFFFFFF));
$l13 = $t3;
$t4 = (((int)(($l13 === 0))) === 0);
if ($t4) { break 1; }
$l7 = 0;
$l14 = 0;
$l8 = 0;
break 2;
} while (false);
do {
if (($addr = $l0 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t6 = ($t5 !== 0);
if ($t6) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l5);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l12);
F749::run(($l4 + 8) & 0xFFFFFFFF, $l5, $l5, 1061456041);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t7;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t8;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2872, $t9);
__storeI64($l0 + 2864, $l5);
__storeI32($l0 + 2860, 0);
__storeI32($l0 + 2856, $l12);
} while (false);
if (($addr = $l12 + 2624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t10;
__storeI64($l12 + 2624, 0);
if (($addr = $l12 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t11;
__storeI64($l12 + 2632, 0);
if (($addr = $l12 + 2640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t12;
__storeI64($l12 + 2640, 0);
F153::run(0, 0, 0);
if (($addr = $l0 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t13;
$t14 = ($l5 === 0);
if ($t14) { break 2; }
} while (false);
do {
do {
if (($addr = $l0 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t15;
$t16 = __loadI64((($l12 + 2656) & 0xFFFFFFFF));
$t17 = (((int)(($t16 === 0))) === 0);
if ($t17) { break 1; }
$l6 = (int)(($l13 !== 0));
$l11 = 0;
break 2;
} while (false);
do {
if (($addr = $l0 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 !== 0);
if ($t19) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l5);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l12);
F749::run(($l4 + 8) & 0xFFFFFFFF, $l5, $l5, 1061456041);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t20;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t21;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2872, $t22);
__storeI64($l0 + 2864, $l5);
__storeI32($l0 + 2860, 0);
__storeI32($l0 + 2856, $l12);
} while (false);
if (($addr = $l12 + 2648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t23;
__storeI64($l12 + 2648, 0);
if (($addr = $l12 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t24;
__storeI64($l12 + 2656, 0);
if (($addr = $l12 + 2664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t25;
__storeI64($l12 + 2664, 0);
F153::run(0, 0, 0);
$l6 = 1;
if (($addr = $l0 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t26;
$t27 = ($l5 === 0);
if ($t27) { break 3; }
} while (false);
do {
do {
do {
do {
do {
if (($addr = $l0 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t28;
$t29 = __loadI64((($l12 + 2680) & 0xFFFFFFFF));
$l15 = (int)(($t29 === 0));
$t30 = $l15;
if ($t30) { break 1; }
do {
if (($addr = $l0 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = ($t31 !== 0);
if ($t32) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l5);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l12);
F749::run(($l4 + 8) & 0xFFFFFFFF, $l5, $l5, 1061456041);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t33;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t34;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2872, $t35);
__storeI64($l0 + 2864, $l5);
__storeI32($l0 + 2860, 0);
__storeI32($l0 + 2856, $l12);
} while (false);
if (($addr = $l12 + 2672) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t36;
__storeI64($l12 + 2672, 0);
if (($addr = $l12 + 2680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t37;
__storeI64($l12 + 2680, 0);
if (($addr = $l12 + 2688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t38;
__storeI64($l12 + 2688, 0);
$l17 = ($l0 + 3024) & 0xFFFFFFFF;
$l5 = $l16;
$l12 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t39 = ($l5 === 0);
if ($t39) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 608) & 0xFFFFFFFF, $l12, 224);
do {
$t40 = ($l13 !== 0);
if ($t40) { break 1; }
F400::run(($l4 + 608) & 0xFFFFFFFF);
} while (false);
$t41 = F280::run($l17, 232, 1061456041);
$l18 = $t41;
__storeI328($l18, 1);
__copy($__bloodpdfEngineM, ($l18 + 8) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 224);
if (($addr = $l0 + 3032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3032, (\is_int($v64 = $t42 + 1) ? $v64 : __add64($t42, 1)));
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l12 = ($l12 + 224) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t43 = __loadI64(0 + 1298456);
$l5 = $t43;
$l19 = $l5 & 4294967295;
__storeI64(0 + 1298456, ((($l19 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l19 + 1) ? $v64 : __add64($l19, 1)))) | ($l5 & -4294967296));
F325::run($l6, ($l6) ? ((($l13 === 0)) ? $l16 : 0) : $l16, $l13);
__storeI6432(0 + 1298456, $l5);
if (($addr = $l0 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t44;
$t45 = ($l5 === 0);
if ($t45) { break 8; }
if (($addr = $l0 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t46;
$t47 = __loadI64((($l12 + 2704) & 0xFFFFFFFF));
$t48 = (((int)(($t47 === 0))) === 0);
if ($t48) { break 2; }
$t49 = ($l15 === 0);
if ($t49) { break 3; }
break 4;
} while (false);
if (($addr = $l0 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t50;
$t51 = __loadI64((($l12 + 2704) & 0xFFFFFFFF));
$t52 = ($t51 === 0);
if ($t52) { break 4; }
} while (false);
do {
if (($addr = $l0 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t54 = ($t53 !== 0);
if ($t54) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l5);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l12);
F749::run(($l4 + 8) & 0xFFFFFFFF, $l5, $l5, 1061456041);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t55;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t56;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2872, $t57);
__storeI64($l0 + 2864, $l5);
__storeI32($l0 + 2860, 0);
__storeI32($l0 + 2856, $l12);
} while (false);
if (($addr = $l12 + 2696) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t58;
__storeI64($l12 + 2696, 0);
if (($addr = $l12 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t59;
__storeI64($l12 + 2704, 0);
if (($addr = $l12 + 2712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t60;
__storeI64($l12 + 2712, 0);
$l18 = ($l0 + 3072) & 0xFFFFFFFF;
$l5 = $l16;
$l12 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t61 = ($l5 === 0);
if ($t61) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 472) & 0xFFFFFFFF, $l12, 136);
do {
$t62 = ($l13 !== 0);
if ($t62) { break 1; }
F1151::run(($l4 + 472) & 0xFFFFFFFF);
} while (false);
$t63 = F74::run($l18, 136, 1061456041);
__copy($__bloodpdfEngineM, $t63, ($l4 + 472) & 0xFFFFFFFF, 136);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l12 = ($l12 + 136) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t64 = __loadI64(0 + 1298456);
$l5 = $t64;
$l19 = $l5 & 4294967295;
__storeI64(0 + 1298456, ((($l19 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l19 + 1) ? $v64 : __add64($l19, 1)))) | ($l5 & -4294967296));
F326::run($l17, ($l17) ? ((($l13 === 0)) ? $l16 : 0) : $l16, $l13);
__storeI6432(0 + 1298456, $l5);
} while (false);
if (($addr = $l0 + 2048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 4336, $t65);
if (($addr = $l0 + 2024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 4328, $t66);
if (($addr = $l0 + 2000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 4320, $t67);
if (($addr = $l0 + 1976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 4312, $t68);
if (($addr = $l0 + 2128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 4304, $t69);
if (($addr = $l0 + 2120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 4296, $t70);
if (($addr = $l0 + 2112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 4288, $t71);
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 4648, $t72);
} while (false);
$l6 = 1;
} while (false);
$t73 = ($l14 === 0);
if ($t73) { break 4; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t74;
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = (int)(($t75 === 0));
$t76 = __loadF64((($l18) ? (($l0 + 1840) & 0xFFFFFFFF) : (($l12 + 472) & 0xFFFFFFFF)));
$l20 = $t76;
$t77 = __loadF64((($l18) ? (($l0 + 1832) & 0xFFFFFFFF) : (($l12 + 464) & 0xFFFFFFFF)));
$l21 = $t77;
$l22 = ($l0 + 4488) & 0xFFFFFFFF;
$l23 = ($l0 + 2144) & 0xFFFFFFFF;
$l24 = ($l0 + 1304) & 0xFFFFFFFF;
$l25 = ($l0 + 1896) & 0xFFFFFFFF;
$l18 = ($l0 + 2808) & 0xFFFFFFFF;
$l17 = ($l0 + 2616) & 0xFFFFFFFF;
$l5 = $l14;
$l12 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t78 = ($l5 === 0);
if ($t78) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 368) & 0xFFFFFFFF, $l12, 104);
do {
$t79 = ($l8 !== 0);
if ($t79) { break 1; }
F329::run(($l4 + 368) & 0xFFFFFFFF);
} while (false);
$l15 = 2294967296;
do {
if (($addr = $l4 + 460) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t80;
$t81 = ($l26 === 4294967295);
if ($t81) { break 1; }
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t83 = !(($l26 ^ \PHP_INT_MIN) < ($t82 ^ \PHP_INT_MIN));
if ($t83) { break 1; }
if (($addr = $l17) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t85 = __loadI32((((($t84 + ((($l26 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF));
$l15 = $t85;
} while (false);
F452::run($l18, 0);
__storeI64($l4 + 120, 0);
__storeI64($l4 + 128, 0);
__storeI64($l4 + 144, -4616189618054758400);
__storeI64($l4 + 136, -4616189618054758400);
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t86;
if (($addr = $l0 + 2112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t87;
F756::run($l18, ($l4 + 368) & 0xFFFFFFFF, $l24, $l23, $l25, $l17, $l1, $l2, $l3, ($l4 + 120) & 0xFFFFFFFF);
do {
if (($addr = $l0 + 2888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t88;
$t89 = ($l19 === 0);
if ($t89) { break 1; }
$l26 = ((int)(($l15 !== 2294967296))) & ((int)((($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15) < __s32(0))));
if (($addr = $l0 + 3260) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t90 = \ord($__bloodpdfEngineM[$addr]);
$l27 = $t90;
if (($addr = $l0 + 2880) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t91;
do {
if (($addr = $l0 + 2896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t93 = ($t92 !== 0);
if ($t93) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l19);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l15);
F757::run(($l4 + 8) & 0xFFFFFFFF, $l19, $l19, 1061456041);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t94;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t95;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2896, $t96);
__storeI64($l0 + 2888, $l19);
__storeI32($l0 + 2884, 0);
__storeI32($l0 + 2880, $l15);
} while (false);
$t97 = F758::run($l0, $l15, $l21, $l20, $l18, $l1, $l27);
$l27 = $t97;
$t98 = F74::run($l22, 24, 1061456041);
$l15 = $t98;
__storeI328($l15 + 16, $l26);
__storeF64($l15 + 8, $l20);
__storeI32($l15, $l27);
} while (false);
F761::run($l25, $l16);
F458::run($l17, $l13);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l12 = ($l12 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t99 = __loadI64(0 + 1298456);
$l5 = $t99;
$l13 = $l5 & 4294967295;
__storeI64(0 + 1298456, ((($l13 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1)))) | ($l5 & -4294967296));
F153::run($l7, ($l7) ? ((($l8 === 0)) ? $l14 : 0) : $l14, $l8);
__storeI6432(0 + 1298456, $l5);
break 5;
} while (false);
F48::run(530728020, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(530728020, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(530728020, 97);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F153::run($l7, 0, $l8);
} while (false);
$l18 = (($l4 + 152) & 0xFFFFFFFF) | 1;
$l17 = ($l4 + 15) & 0xFFFFFFFF;
$l5 = $l10;
$l12 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t100 = ($l5 === 0);
if ($t100) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 264) & 0xFFFFFFFF, $l12, 104);
do {
$t101 = ($l11 !== 0);
if ($t101) { break 1; }
F329::run(($l4 + 264) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l17, ($l4 + 264) & 0xFFFFFFFF, 104);
__storeI328($l4 + 152, 1);
__copy($__bloodpdfEngineM, $l18, ($l4 + 8) & 0xFFFFFFFF, 111);
if (($addr = $l0 + 4344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t103;
F561::run($l0, ($l4 + 152) & 0xFFFFFFFF, 0.0, 0, 0.0, (($l13 === 0)) ? 1298688 : $t102, $l13, $l1, $l2, $l3);
do {
if (($addr = $l4 + 152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t104 = \ord($__bloodpdfEngineM[$addr]);
$t105 = ($t104 !== 1);
if ($t105) { break 1; }
F571::run(($l4 + 152) & 0xFFFFFFFF);
} while (false);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l12 = ($l12 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t106 = __loadI64(0 + 1298456);
$l5 = $t106;
$l13 = $l5 & 4294967295;
__storeI64(0 + 1298456, ((($l13 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1)))) | ($l5 & -4294967296));
F153::run($l9, ($l9) ? ((($l11 === 0)) ? $l10 : 0) : $l10, $l11);
__storeI6432(0 + 1298456, $l5);
$__bloodpdfEngineG0 = ($l4 + 832) & 0xFFFFFFFF;
return $l6;
}
}
