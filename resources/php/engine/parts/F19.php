<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F19 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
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
$l2 = 0;
do {
do {
$t0 = (($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < __s32(0));
if ($t0) { break 1; }
do {
$t1 = $l0;
if ($t1) { break 1; }
$t2 = F3::run($l1, 16);
$s0 = $t2;
return $s0;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t3 = F11::run($l0);
$l3 = $t3;
$t4 = ($l3 === 0);
if ($t4) { break 1; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t5;
$l5 = $l4 & 4294967280;
$l6 = ($l5 + 4294967288) & 0xFFFFFFFF;
$t6 = ($l1 === 0);
if ($t6) { break 5; }
$t7 = ($l1 > 2147483631);
if ($t7) { break 8; }
$l7 = $l4 & 3;
$l8 = (($l1 + 23) & 0xFFFFFFFF) & 4294967280;
do {
$t8 = ($l1 > $l6);
if ($t8) { break 1; }
$l1 = ($l5 - $l8) & 0xFFFFFFFF;
$t9 = ($l1 === 0);
if ($t9) { break 10; }
__storeI32($l3, $l7 | $l8);
$l2 = ($l3 + $l8) & 0xFFFFFFFF;
do {
$l3 = ($l5 + $l3) & 0xFFFFFFFF;
$t10 = __loadI32(0 + 1292740);
$t11 = ($l3 >= $t10);
if ($t11) { break 1; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t12;
$t13 = $l6 & 1;
if ($t13) { break 1; }
$l6 = $l6 & 4294967280;
F7::run($l3, $l6);
$l1 = ($l6 + $l1) & 0xFFFFFFFF;
} while (false);
F8::run($l2, $l1);
break 10;
} while (false);
$l9 = 0;
do {
$l10 = ($l5 + $l3) & 0xFFFFFFFF;
$t14 = __loadI32(0 + 1292740);
$l11 = $t14;
$t15 = ($l10 >= $l11);
if ($t15) { break 1; }
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t16;
$l9 = ($l9 & 1) ? 0 : ($l9 & 4294967280);
} while (false);
do {
$l5 = ($l9 + $l5) & 0xFFFFFFFF;
$t17 = ($l5 < $l8);
if ($t17) { break 1; }
F7::run($l10, $l9);
do {
$t18 = ($l5 === $l8);
if ($t18) { break 1; }
__storeI32($l3, $l7 | $l8);
F8::run(($l3 + $l8) & 0xFFFFFFFF, ($l5 - $l8) & 0xFFFFFFFF);
break 11;
} while (false);
__storeI32($l3, $l8 | $l7);
do {
$l1 = ($l8 + $l3) & 0xFFFFFFFF;
$t19 = __loadI32(0 + 1292740);
$t20 = ($l1 !== $t19);
if ($t20) { break 1; }
__storeI32(0 + 1292744, 0);
break 11;
} while (false);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l1, $t21 | 2);
break 10;
} while (false);
$l12 = ($l5 + $l3) & 0xFFFFFFFF;
do {
$l13 = $l4 & 2;
$t22 = $l13;
if ($t22) { break 1; }
$t23 = __loadI32((($l3 + 4294967292) & 0xFFFFFFFF));
$l14 = $t23;
$l4 = ($l3 - $l14) & 0xFFFFFFFF;
$l15 = ($l14 + $l5) & 0xFFFFFFFF;
do {
$t24 = ((($l8 - $l5) & 0xFFFFFFFF) < ($l6 >> (1 & 31)));
if ($t24) { break 1; }
$t25 = ($l15 >= $l8);
if ($t25) { break 5; }
} while (false);
do {
$t26 = ($l12 !== $l11);
if ($t26) { break 1; }
$l5 = (int)(($l15 >= $l8));
break 4;
} while (false);
$t27 = ($l15 < $l8);
if ($t27) { break 6; }
$t28 = F3::run($l1, 16);
$l5 = $t28;
$t29 = $l5;
if ($t29) { break 7; }
break 4;
} while (false);
$l5 = 0;
$l15 = 0;
$l14 = 0;
$l4 = 0;
$t30 = ($l12 === $l11);
if ($t30) { break 2; }
break 5;
} while (false);
F12::run(1097356);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = $l8;
$l17 = (\is_int($v64 = $l3 + $l16) ? $v64 : __add64($l3, $l16));
$t31 = F6::run($l17);
$t32 = $t31 & 1;
if ($t32) { break 2; }
$t33 = $l5;
if ($t33) { break 1; }
$t34 = $l13;
if ($t34) { break 3; }
$l17 = (\is_int($v64 = $l4 + $l16) ? $v64 : __add64($l4, $l16));
$t35 = F6::run($l17);
$t36 = (($t35 & 1) === 0);
if ($t36) { break 3; }
__storeI6432(0 + 1292740, $l17);
$l15 = $l8;
} while (false);
F7::run($l4, $l14);
do {
$t37 = ($l9 === 0);
if ($t37) { break 1; }
F7::run($l10, $l9);
} while (false);
__storeI64($l3, 0);
$l2 = ($l4 + 8) & 0xFFFFFFFF;
do {
$t38 = ($l6 === 0);
if ($t38) { break 1; }
__copy($__bloodpdfEngineM, $l2, $l0, $l6);
} while (false);
__storeI32($l4 + 4, 1110589772);
__storeI32($l4, $l8 | 3);
do {
$t39 = ($l15 === $l8);
if ($t39) { break 1; }
F8::run(($l4 + $l8) & 0xFFFFFFFF, ($l15 - $l8) & 0xFFFFFFFF);
break 6;
} while (false);
do {
$l1 = ($l8 + $l4) & 0xFFFFFFFF;
$t40 = __loadI32(0 + 1292740);
$t41 = ($l1 !== $t40);
if ($t41) { break 1; }
__storeI32(0 + 1292744, 0);
$s0 = $l2;
return $s0;
} while (false);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l1, $t42 | 2);
$s0 = $l2;
return $s0;
} while (false);
__storeI6432(0 + 1292740, $l17);
__storeI32(0 + 1292744, 0);
__storeI32($l3, $l7 | $l8);
break 5;
} while (false);
$t43 = F3::run($l1, 16);
$l5 = $t43;
$t44 = ($l5 === 0);
if ($t44) { break 3; }
$t45 = ($l1 === 0);
if ($t45) { break 2; }
} while (false);
$l1 = (($l6 < $l1)) ? $l6 : $l1;
$t46 = ($l1 === 0);
if ($t46) { break 1; }
__copy($__bloodpdfEngineM, $l5, $l0, $l1);
} while (false);
F10::run($l0);
$s0 = $l5;
return $s0;
} while (false);
$s0 = $l2;
return $s0;
} while (false);
return $l0;
}
}
