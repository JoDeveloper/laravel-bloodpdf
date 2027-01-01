<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F561 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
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
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 4272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t0;
__storeI328($l1, 0);
do {
$t1 = ($l11 === 0);
if ($t1) { break 1; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l10 + 4144) & 0xFFFFFFFF, $l1, 104);
do {
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 4228) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t3;
$t4 = (($l12 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
F48::run(1007760662, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t5;
if (($addr = $l0 + 3176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t6;
if (($addr = $l0 + 3216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t7;
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t8;
F612::run(($l10 + 4120) & 0xFFFFFFFF, $l0, $l1);
$l16 = ($l11 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
if (($addr = $l10 + 4120) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = ($t9 === 1);
if ($t10) { break 1; }
do {
$t11 = (($l3 & 255) === 0);
if ($t11) { break 1; }
$t12 = __loadI328U((($l16 + 1368) & 0xFFFFFFFF));
$t13 = $t12;
if ($t13) { break 1; }
$t14 = __loadI328U((($l16 + 1416) & 0xFFFFFFFF));
$t15 = ($t14 === 0);
if ($t15) { break 1; }
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t16;
if (($addr = $l0 + 3216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t17;
$l17 = (($l11 < $l3)) ? $l11 : $l3;
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = (((((($l11 * 920) & 0xFFFFFFFF)) + $t18) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF;
if (($addr = $l0 + 2648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t19;
if (($addr = $l10 + 4152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l11 <= $l3);
if ($t21) { break 4; }
do {
$t22 = ($l11 >= $l18);
if ($t22) { break 1; }
do {
$t23 = __loadF64((($l1 + 920) & 0xFFFFFFFF));
$l13 = $t23;
$t24 = (($l4 + $l14) < ($l13 + (-0.01)));
if ($t24) { break 1; }
$l17 = $l11;
break 6;
} while (false);
$l11 = ($l11 + 4294967295) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t26 = __loadF64((($l1 + 40) & 0xFFFFFFFF));
$l4 = $l4 + (($t25 + $t26) - $l13);
$l1 = ($l1 + 4294966376) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1007760662, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l14 - $l13;
$l19 = (($l15 * 920) & 0xFFFFFFFF);
$l17 = ($l15 + 128) & 0xFFFFFFFF;
$l20 = ($l0 + 1616) & 0xFFFFFFFF;
$l21 = ($l0 + 2320) & 0xFFFFFFFF;
$l22 = $l15;
$l1 = 4294849536;
if (($addr = $l10 + 4152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t27;
$l11 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t28 = ($l1 === 0);
if ($t28) { break 6; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t29;
$t30 = !(($l22 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t30) { break 2; }
do {
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t31;
$l3 = ((($l18 + $l19) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$t32 = __loadF64((($l3 + 118576) & 0xFFFFFFFF));
$t33 = __loadF64((($l3 + 118616) & 0xFFFFFFFF));
$l13 = $t32 + $t33;
$t34 = (($l4 + $l14) < ($l13 + (-0.01)));
if ($t34) { break 1; }
$t35 = (($l15 ^ $l11) === 4294967295);
if ($t35) { break 4; }
do {
$l24 = ((($l15 + $l11) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l25 = $l24;
$t36 = (($l25 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t36) { break 1; }
$t37 = __loadI64((($l3 + 118344) & 0xFFFFFFFF));
$l23 = $t37;
__storeI64($l10 + 40, $l23);
$t38 = __loadI64((($l3 + 118336) & 0xFFFFFFFF));
__storeI64($l10 + 32, $t38);
$t39 = __loadI64((($l3 + 118328) & 0xFFFFFFFF));
__storeI64($l10 + 24, $t39);
do {
do {
$t40 = ($l23 > 0);
if ($t40) { break 1; }
$t41 = ($l23 !== -5764607523034234880);
if ($t41) { break 2; }
} while (false);
F73::run(($l10 + 24) & 0xFFFFFFFF);
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t42;
if (($addr = $l10 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t43;
} while (false);
if (($addr = $l0 + 3258) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t44 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l18 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F548::run(($l10 + 3200) & 0xFFFFFFFF, $l21, $l20, $l24, ($l10 + 24) & 0xFFFFFFFF, $t44, $t45, 0);
do {
$t46 = ($l23 < 1);
if ($t46) { break 1; }
F64::run(($l10 + 24) & 0xFFFFFFFF);
} while (false);
F549::run($l0, ($l10 + 3200) & 0xFFFFFFFF);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t48 = !(($l25 ^ \PHP_INT_MIN) < ($t47 ^ \PHP_INT_MIN));
if ($t48) { break 6; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t49;
} while (false);
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : __add64($l22, 1));
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t50 = __loadF64((((((($l18 + $l19) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF) + 119496) & 0xFFFFFFFF));
$l4 = ($l4 + $t50) - $l13;
$l1 = ($l1 + 920) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l17 = ($l15 + $l11) & 0xFFFFFFFF;
break 5;
} while (false);
F48::run(1007760662, 123);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1007760662, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1007760662, 196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l10 + 4128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t51;
if (($addr = $l10 + 4136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t52;
} while (false);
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
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $l17;
$t54 = !(($l22 ^ \PHP_INT_MIN) < ($t53 ^ \PHP_INT_MIN));
if ($t54) { break 1; }
if (($addr = $l10 + 4152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t55;
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t56 + ((($l17 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t57;
if (($addr = $l1 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t58;
$l11 = 1;
do {
$t59 = F168::run($l16);
$t60 = $t59 & 1;
if ($t60) { break 1; }
if (($addr = $l16 + 3038) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t61 = \ord($__bloodpdfEngineM[$addr]);
$t62 = $t61;
if ($t62) { break 1; }
if (($addr = $l16 + 2792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t64 = ($t63 < (0.999));
if ($t64) { break 1; }
$t65 = __loadI64((($l16 + 1936) & 0xFFFFFFFF));
$t66 = ($t65 !== 0);
if ($t66) { break 1; }
$l11 = 1;
$t67 = F546::run($l16);
$t68 = $t67 & 1;
if ($t68) { break 1; }
if (($addr = $l16 + 3044) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t69 = \ord($__bloodpdfEngineM[$addr]);
$l11 = (int)(($t69 !== 0));
} while (false);
if (($addr = $l10 + 4246) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t70 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t70;
$t71 = F580::run($l18);
$l3 = $t71;
do {
$t72 = $l11;
if ($t72) { break 1; }
$t73 = $l3 & 1;
if ($t73) { break 1; }
if (($addr = $l16 + 3084) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t74 = \ord($__bloodpdfEngineM[$addr]);
$t75 = ($t74 === 2);
if ($t75) { break 1; }
if (($addr = $l0 + 3220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t77 = ($t76 > 255);
if ($t77) { break 1; }
do {
if (($addr = $l10 + 4184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t79 = ($t78 !== 0);
if ($t79) { break 1; }
$t80 = $l18 & 255;
if ($t80) { break 2; }
} while (false);
$l13 = ($l4 + $l13) - $l14;
$t81 = (((int)(($l13 >= (-0.5)))) === 0);
if ($t81) { break 1; }
if (($addr = $l10 + 4168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t83 = (((int)((($l13 + $t82) > ($l26 + (0.02))))) === 0);
if ($t83) { break 1; }
if (($addr = $l0 + 2688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 3176, $t84);
if (($addr = $l0 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 3184, $t85);
if (($addr = $l0 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t86;
__storeI64($l10 + 3192, $l23);
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t87;
do {
do {
$t88 = ($l23 > 0);
if ($t88) { break 1; }
$t89 = ($l23 !== -5764607523034234880);
if ($t89) { break 2; }
} while (false);
F73::run(($l10 + 3176) & 0xFFFFFFFF);
} while (false);
$l1 = ($l0 + 1304) & 0xFFFFFFFF;
$l3 = 2294967296;
do {
if (($addr = $l10 + 4236) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t90;
$t91 = ($l11 === 4294967295);
if ($t91) { break 1; }
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t93 = !(($l11 ^ \PHP_INT_MIN) < ($t92 ^ \PHP_INT_MIN));
if ($t93) { break 1; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t95 = __loadI32((((($t94 + ((($l11 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF));
$l3 = $t95;
} while (false);
if (($addr = $l0 + 3168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t96;
if (($addr = $l0 + 3255) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t97 = \ord($__bloodpdfEngineM[$addr]);
$l15 = $t97;
if (($addr = $l0 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t98;
if (($addr = $l0 + 3176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t99;
if (($addr = $l0 + 3216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t100;
if (($addr = $l0 + 3160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t101;
if (($addr = $l0 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t102;
if (($addr = $l0 + 3253) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t103 = \ord($__bloodpdfEngineM[$addr]);
$l24 = $t103;
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t104 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t104;
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t105;
F497::run(($l10 + 48) & 0xFFFFFFFF, $l1, $l12);
__storeI328($l10 + 3084, 1);
$t106 = F139::run($l1, ($l10 + 48) & 0xFFFFFFFF);
$l1 = $t106;
__storeI32($l0 + 3208, $l17);
__storeI32($l10 + 4228, $l1);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t108 = !(($l22 ^ \PHP_INT_MIN) < ($t107 ^ \PHP_INT_MIN));
if ($t108) { break 3; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t109 + ((($l17 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t110 = __loadI64((($l1 + 568) & 0xFFFFFFFF));
__storeI64($l10, $t110);
$t111 = __loadI64((($l1 + 576) & 0xFFFFFFFF));
__storeI64($l10 + 8, $t111);
$t112 = __loadI64((($l1 + 584) & 0xFFFFFFFF));
$l23 = $t112;
__storeI64($l10 + 16, $l23);
do {
do {
$t113 = ($l23 > 0);
if ($t113) { break 1; }
$t114 = ($l23 !== -5764607523034234880);
if ($t114) { break 2; }
} while (false);
F73::run($l10);
} while (false);
$l1 = ($l0 + 2688) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t116 = ($t115 < 1);
if ($t116) { break 1; }
F64::run($l1);
} while (false);
$l11 = ($l0 + 3152) & 0xFFFFFFFF;
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t117);
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t118);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t119);
$l4 = 0.0;
do {
$t120 = ($l13 < (0.0));
if ($t120) { break 1; }
$l4 = $l13;
$t121 = ($l13 != (0.0));
if ($t121) { break 1; }
$l4 = 0.0;
} while (false);
__storeF64($l0 + 3144, $l4);
__storeI328($l0 + 3255, 0);
__storeI328($l0 + 3253, 1);
__storeI64($l11, 0);
__storeI64($l11 + 8, 0);
__storeI328($l0 + 3254, (int)(($l13 <= (0.5))));
if (($addr = $l0 + 3232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = ($t122 + 1) & 0xFFFFFFFF;
$t123 = ($l11 === 0);
if ($t123) { break 4; }
__storeI32($l0 + 3232, $l11);
if (($addr = $l0 + 3236) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = ($t124 + 1) & 0xFFFFFFFF;
$t125 = ($l11 === 0);
if ($t125) { break 5; }
__storeI32($l0 + 3236, $l11);
if (($addr = $l0 + 3220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = ($t126 + 1) & 0xFFFFFFFF;
$t127 = ($l11 === 0);
if ($t127) { break 6; }
__storeI32($l0 + 3220, $l11);
F407::run($l0, ($l10 + 4144) & 0xFFFFFFFF, $l2, $l5, $l6, $l7, $l8, $l9);
if (($addr = $l0 + 3220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t128;
$l17 = ($l11 + 4294967295) & 0xFFFFFFFF;
$t129 = ($l17 > $l11);
if ($t129) { break 7; }
__storeI32($l0 + 3220, $l17);
if (($addr = $l0 + 3236) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t130;
$l17 = ($l11 + 4294967295) & 0xFFFFFFFF;
$t131 = ($l17 > $l11);
if ($t131) { break 8; }
__storeI32($l0 + 3236, $l17);
if (($addr = $l0 + 3232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t132;
$l17 = ($l11 + 4294967295) & 0xFFFFFFFF;
$t133 = ($l17 > $l11);
if ($t133) { break 9; }
__storeI32($l0 + 3232, $l17);
F788::run($l0, $l22, $l3, $l7, $l8, $l9);
__storeI32($l0 + 3208, $l18);
do {
if (($addr = $l0 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t135 = ($t134 < 1);
if ($t135) { break 1; }
F64::run($l1);
} while (false);
if (($addr = $l10 + 3192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t136);
if (($addr = $l10 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t137);
if (($addr = $l10 + 3176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t138);
__storeI328($l0 + 3254, $l16);
__storeF64($l0 + 3144, $l30);
__storeI328($l0 + 3253, $l24);
__storeI32($l0 + 3216, $l19);
__storeF64($l0 + 3160, $l28);
__storeF64($l0 + 3152, $l29);
__storeI328($l0 + 3255, $l15);
__storeF64($l0 + 3184, $l26);
__storeF64($l0 + 3176, $l27);
__storeF64($l0 + 3168, $l14);
break 11;
} while (false);
$t139 = __loadF64((($l1 + 808) & 0xFFFFFFFF));
$l3 = ($l0 + 2616) & 0xFFFFFFFF;
F556::run(($l10 + 4144) & 0xFFFFFFFF, $l2 + $t139, $l4, ($l0 + 1896) & 0xFFFFFFFF, $l3);
F557::run($l0, ($l10 + 4144) & 0xFFFFFFFF, $l17);
$l1 = 2294967296;
do {
if (($addr = $l10 + 4236) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t140;
$t141 = ($l11 === 4294967295);
if ($t141) { break 1; }
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t143 = !(($l11 ^ \PHP_INT_MIN) < ($t142 ^ \PHP_INT_MIN));
if ($t143) { break 1; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t145 = __loadI32((((($t144 + ((($l11 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF));
$l1 = $t145;
} while (false);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t146;
$t147 = !(($l22 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t147) { break 9; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t148;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t150 = ($t149 !== 0);
if ($t150) { break 1; }
__storeI64($l10 + 4264, 0);
__storeI64($l10 + 4256, $l23);
__storeI32($l10 + 4252, 0);
__storeI32($l10 + 4248, $l11);
F559::run(($l10 + 4248) & 0xFFFFFFFF, $l23, $l23, 2015521325);
if (($addr = $l10 + 4248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t151;
if (($addr = $l10 + 4256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t152;
if (($addr = $l10 + 4264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t153);
__storeI64($l0 + 2648, $l23);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l11);
} while (false);
F406::run(((($l11 + ((($l17 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l10 + 4144) & 0xFFFFFFFF);
F788::run($l0, $l22, $l1, $l7, $l8, $l9);
break 10;
} while (false);
F48::run(1007760662, 221);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1007760662, 371);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1007760662, 408);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1007760662, 415);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1007760662, 422);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1007760662, 436);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1007760662, 443);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1007760662, 450);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1007760662, 544);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l10 + 4272) & 0xFFFFFFFF;
}
}
