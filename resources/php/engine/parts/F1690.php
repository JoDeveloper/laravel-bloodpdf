<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1690 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0.0;
$l15 = ($__bloodpdfEngineG0 - 736) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l15;
__fill($__bloodpdfEngineM, ($l15 + 320) & 0xFFFFFFFF, 0, 208);
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t0;
$t1 = ($l16 === 0);
if ($t1) { break 1; }
__storeI64($l1 + 8, 0);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t2;
__storeI64($l1, 0);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t3;
__storeI64($l1 + 16, 0);
do {
do {
$t4 = (($l9 & 1) === 0);
if ($t4) { break 1; }
$l19 = ((__u64tof($l3)) + (-1.0)) - (__u64tof($l2));
break 2;
} while (false);
$l19 = __u64tof($l2);
} while (false);
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t5;
$l21 = ((($l20 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : $l20;
$l22 = $l8 + (0.5);
$l23 = ($l0 + 2000) & 0xFFFFFFFF;
$l24 = $l6 + (($l4 + $l5) * $l19);
$l25 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l26 = (int)(($l25 === 0));
$l27 = ((($l15 + 320) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t6;
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t7;
$l28 = $l10 & 1;
$l2 = $l16;
$l10 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t8 = ($l2 === 0);
if ($t8) { break 1; }
__copy($__bloodpdfEngineM, ($l15 + 528) & 0xFFFFFFFF, $l10, 104);
do {
$t9 = ($l18 !== 0);
if ($t9) { break 1; }
F329::run(($l15 + 528) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l15 + 632) & 0xFFFFFFFF, ($l15 + 528) & 0xFFFFFFFF, 104);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t10;
if (($addr = $l15 + 716) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t11;
$t12 = !(($l9 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t12) { break 2; }
if (($addr = $l15 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t13;
do {
do {
if (($addr = $l15 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 === 0);
if ($t15) { break 1; }
if (($addr = $l15 + 664) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t16;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = ($t17 + $t18) - $t19;
break 2;
} while (false);
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t23 = F1688::run(($l15 + 528) & 0xFFFFFFFF, ($t20 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $t21, $t22);
$l29 = $t23;
} while (false);
do {
$t24 = $l28;
if ($t24) { break 1; }
$t25 = $l26;
if ($t25) { break 4; }
$t26 = !(($l25 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t26) { break 5; }
} while (false);
$t27 = (((int)(($l19 > $l22))) === 0);
if ($t27) { break 4; }
$t28 = (((int)(($l29 <= $l22))) === 0);
if ($t28) { break 4; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t30 = F1687::run(($l15 + 528) & 0xFFFFFFFF, $t29, $l20);
$t31 = (($t30 & 1) === 0);
if ($t31) { break 4; }
__copy($__bloodpdfEngineM, ($l15 + 8) & 0xFFFFFFFF, ($l15 + 528) & 0xFFFFFFFF, 104);
F1691::run(($l15 + 320) & 0xFFFFFFFF, $l0, ($l15 + 8) & 0xFFFFFFFF, $l8);
__copy($__bloodpdfEngineM, ($l15 + 216) & 0xFFFFFFFF, ($l15 + 320) & 0xFFFFFFFF, 104);
__fill($__bloodpdfEngineM, ($l15 + 320) & 0xFFFFFFFF, 0, 104);
__copy($__bloodpdfEngineM, ($l15 + 112) & 0xFFFFFFFF, $l27, 104);
__fill($__bloodpdfEngineM, $l27, 0, 104);
if (($addr = $l15 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t32;
if (($addr = $l15 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l0, ($l15 + 216) & 0xFFFFFFFF, ($l24 + ($l19 - $l6)) - $l19, $l7 - $t33);
do {
if (($addr = $l15 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $l7 + $t34;
$t35 = ($l5 > $l19);
if ($t35) { break 1; }
$t36 = ($l19 != $l19);
if ($t36) { break 1; }
do {
$t37 = ($l5 == $l19);
if ($t37) { break 1; }
$l5 = $l19;
break 2;
} while (false);
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
} while (false);
__storeF64($l11, $l5);
do {
$l19 = $l5 - $l7;
$t38 = ($l4 > $l19);
if ($t38) { break 1; }
$t39 = ($l19 != $l19);
if ($t39) { break 1; }
do {
$t40 = ($l4 == $l19);
if ($t40) { break 1; }
$l4 = $l19;
break 2;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
} while (false);
__storeI64($l13, $l21);
__storeF64($l12, $l4);
F113::run($l14, ($l15 + 216) & 0xFFFFFFFF);
F113::run($l1, ($l15 + 112) & 0xFFFFFFFF);
break 5;
} while (false);
$t41 = __loadI64(0 + 1298456);
$l2 = $t41;
$l20 = $l2 & 4294967295;
__storeI64(0 + 1298456, ((($l20 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1)))) | ($l2 & -4294967296));
F153::run($l17, ($l17) ? ((($l18 === 0)) ? $l16 : 0) : $l16, $l18);
__storeI6432(0 + 1298456, $l2);
break 6;
} while (false);
F48::run(1623540528, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1623540528, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l15 + 720) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F110::run(($l15 + 8) & 0xFFFFFFFF, $t42, $l23);
if (($addr = $l15 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t43;
if (($addr = $l15 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l0, ($l15 + 632) & 0xFFFFFFFF, ($l24 + ($l19 - $l6)) - $l19, $l7 - $t44);
if (($addr = $l15 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $l7 + $t45;
do {
do {
if (($addr = $l15 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t46;
$t47 = (((int)(($l19 >= (0.0)))) === 0);
if ($t47) { break 1; }
$t48 = ($l19 != (0.0));
if ($t48) { break 2; }
} while (false);
$l19 = 0.0;
} while (false);
do {
$l19 = $l29 + $l19;
$t49 = ($l5 > $l19);
if ($t49) { break 1; }
$t50 = ($l19 != $l19);
if ($t50) { break 1; }
do {
$t51 = ($l5 == $l19);
if ($t51) { break 1; }
$l5 = $l19;
break 2;
} while (false);
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
} while (false);
__storeF64($l11, $l5);
do {
$l19 = $l5 - $l7;
$t52 = ($l4 > $l19);
if ($t52) { break 1; }
$t53 = ($l19 != $l19);
if ($t53) { break 1; }
do {
$t54 = ($l4 == $l19);
if ($t54) { break 1; }
$l4 = $l19;
break 2;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
} while (false);
__storeI64($l13, $l21);
__storeF64($l12, $l4);
F113::run($l14, ($l15 + 632) & 0xFFFFFFFF);
} while (false);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l10 = ($l10 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l15 + 736) & 0xFFFFFFFF;
}
}
