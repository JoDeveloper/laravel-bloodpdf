<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F415 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
do {
do {
$t0 = (($l2 & 255) === 0);
if ($t0) { break 1; }
F784::run(($l5 + 24) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l5 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 !== 1);
if ($t2) { break 1; }
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t3;
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t4;
do {
if (($addr = $l5 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t5;
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t6;
$t7 = ($l2 > $l1);
if ($t7) { break 1; }
$t8 = ($l2 !== $l1);
if ($t8) { break 2; }
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t10 = (((int)(($l8 > ($t9 + (0.01))))) === 0);
if ($t10) { break 2; }
} while (false);
__storeI32($l0 + 3208, $l2);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = !(($l2 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN));
if ($t12) { break 2; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t13 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t14 = __loadI64((($l6 + 568) & 0xFFFFFFFF));
__storeI64($l5, $t14);
$t15 = __loadI64((($l6 + 576) & 0xFFFFFFFF));
__storeI64($l5 + 8, $t15);
$t16 = __loadI64((($l6 + 584) & 0xFFFFFFFF));
$l9 = $t16;
__storeI64($l5 + 16, $l9);
do {
do {
$t17 = ($l9 > 0);
if ($t17) { break 1; }
$t18 = ($l9 !== -5764607523034234880);
if ($t18) { break 2; }
} while (false);
F73::run($l5);
} while (false);
$l2 = ($l0 + 2688) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t20 = ($t19 < 1);
if ($t20) { break 1; }
F64::run($l2);
} while (false);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t21);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t22);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t23);
__storeF64($l0 + 3144, $l8);
$l2 = 0;
do {
if (($addr = $l0 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t25 = (((int)(($l8 <= ($t24 + (0.5))))) === 0);
if ($t25) { break 1; }
$t26 = __loadI64((($l6 + 600) & 0xFFFFFFFF));
$l2 = (int)(($t26 === 0));
} while (false);
__storeI328($l0 + 3254, $l2);
$l10 = 0.0;
do {
$l3 = $l3 - $l7;
$t27 = (((int)(($l3 >= (0.0)))) === 0);
if ($t27) { break 1; }
$l10 = $l3;
$t28 = ($l3 != (0.0));
if ($t28) { break 1; }
$l10 = 0.0;
} while (false);
$l6 = 1;
$t29 = $l2;
if ($t29) { break 1; }
$l6 = 1;
$t30 = F416::run($l4);
$t31 = $t30 & 1;
if ($t31) { break 1; }
do {
$t32 = F414::run($l0);
$t33 = (((int)(($l10 > ($t32 + (0.02))))) === 0);
if ($t33) { break 1; }
F417::run($l0);
break 2;
} while (false);
$t34 = (((int)(($l10 > (0.0)))) === 0);
if ($t34) { break 1; }
__storeF64($l0 + 3144, $l10 + $l8);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
$s0 = $l6;
return $s0;
} while (false);
F48::run(396281408, 44);
throw new \RuntimeException('wasm trap: unreachable');
}
}
