<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1543 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l6 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t0;
$t1 = ($l7 <= (0.0));
if ($t1) { break 1; }
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2;
$t3 = ($l8 <= (0.0));
if ($t3) { break 1; }
F974::run($l0, $l3, $l4);
$l9 = ($l5 + 3032) & 0xFFFFFFFF;
$l10 = ($l5 + 1232) & 0xFFFFFFFF;
$l11 = ($l5 + 1080) & 0xFFFFFFFF;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t4;
$l13 = $l12 + (0.01);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t5;
$l15 = $l14 + (0.01);
$l16 = ($l8 + $l12) + (-0.01);
$l17 = ($l7 + $l14) + (-0.01);
$l18 = ($l6 + 96) & 0xFFFFFFFF;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t6;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t7;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t8;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t9;
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t10;
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t11 = ($l24 === $l23);
if ($t11) { break 1; }
$l25 = $l24 ^ -1;
$l26 = (\is_int($v64 = $l24 + 1) ? $v64 : __add64($l24, 1));
$l24 = $l26;
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = (\is_int($v64 = $l23 + $l25) ? $v64 : __add64($l23, $l25));
$t14 = __loadI32((($t13 + (((($l25 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $t14;
$t15 = !(($l3 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN));
if ($t15) { continue 4; }
$l24 = $l26;
if (($addr = $l1 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t16 + ((($l3 * 48) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t17;
$t18 = ($l7 <= (0.0));
if ($t18) { continue 4; }
$l24 = $l26;
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t19;
$t20 = ($l8 <= (0.0));
if ($t20) { continue 4; }
do {
do {
$t21 = ($l25 === 0);
if ($t21) { break 1; }
$l24 = (\is_int($v64 = $l25 + -1) ? $v64 : __add64($l25, -1));
if (($addr = $l5 + 2536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t23 = !(($l24 ^ \PHP_INT_MIN) < ($t22 ^ \PHP_INT_MIN));
if ($t23) { break 4; }
if (($addr = $l5 + 2528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t24 + (__mul32((($l24 & 0xFFFFFFFF)), 440))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l6 + 120) & 0xFFFFFFFF, ($l3 + 304) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, ($l6 + 72) & 0xFFFFFFFF, ($l3 + 360) & 0xFFFFFFFF, 48);
$l3 = ($l3 + 432) & 0xFFFFFFFF;
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l6 + 120) & 0xFFFFFFFF, $l11, 56);
__copy($__bloodpdfEngineM, ($l6 + 72) & 0xFFFFFFFF, $l10, 48);
$l3 = $l9;
} while (false);
if (($addr = $l3) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l6 + 68, $t25);
$t26 = __loadI328U((($l3 + 2) & 0xFFFFFFFF));
__storeI328($l6 + 70, $t26);
F1544::run($l6, ($l6 + 68) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF, $l22, $l21, $l7, $l8);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t27;
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t28;
F1545::run(($l6 + 66) & 0xFFFFFFFF, ($l6 + 68) & 0xFFFFFFFF);
if (($addr = $l6 + 67) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t29;
if (($addr = $l6 + 66) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
F1546::run(($l6 + 40) & 0xFFFFFFFF, $t30, $l20, $l22, $l14, $l28, ($l6 + 72) & 0xFFFFFFFF);
if (($addr = $l6 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
$l29 = $t31;
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t32;
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t33;
F1546::run(($l6 + 16) & 0xFFFFFFFF, $l3, $l19, $l21, $l12, $l27, $l18);
$l24 = $l26;
$t34 = (($l28 + $l31) <= $l15);
if ($t34) { continue 4; }
$l24 = $l26;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t35;
$t36 = (($l27 + $l8) <= $l13);
if ($t36) { continue 4; }
$l24 = $l26;
$t37 = ($l31 >= $l17);
if ($t37) { continue 4; }
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t38;
$l3 = 0;
$l29 = $l29 & 1;
if (($addr = $l6 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
$l33 = $t39 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t40 = (((int)(($l8 < $l16))) === 0);
if ($t40) { break 4; }
$t41 = ($l3 > 255);
if ($t41) { break 4; }
$l7 = $l31;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = (((int)(($l7 < $l17))) === 0);
if ($t42) { break 2; }
$t43 = ($l3 > 255);
if ($t43) { break 2; }
F1547::run($l0, $l4, $l2, $l7, $l8, $l28, $l27);
do {
$t44 = ($l29 === 0);
if ($t44) { break 1; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l7 = $l30 + $l7;
continue 2;
} while (false);
break;
}
$l3 = ($l3 + 1) & 0xFFFFFFFF;
} while (false);
$t45 = ($l33 === 0);
if ($t45) { break 4; }
$l8 = $l32 + $l8;
continue 1;
}
} while (false);
F1409::run($l0);
break 4;
} while (false);
F48::run(646540957, 72);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l24 = $l26;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 176) & 0xFFFFFFFF;
}
}
