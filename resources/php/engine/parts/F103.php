<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F103 {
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
$l8 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
if (($addr = $l0 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t0;
do {
do {
if (($addr = $l0 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t1;
if (($addr = $l0 + 240) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2;
$t3 = !(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$l12 = ($l9 + ((($l11 * 20) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 24, $t4);
if (($addr = $l12 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 40, $t5);
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t6;
__storeI64($l8 + 32, $l13);
$t7 = (((($l13 & 0xFFFFFFFF)) & 65535) !== ($l3 & 65535));
if ($t7) { break 1; }
$t8 = __loadF32($l8 + 24);
$t9 = ($t8 != $l1);
if ($t9) { break 1; }
$t10 = F104::run(($l8 + 38) & 0xFFFFFFFF, $l2);
$t11 = (($t10 & 1) === 0);
if ($t11) { break 1; }
if (($addr = $l8 + 34) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t13 = (($t12 & 65535) !== ($l4 & 65535));
if ($t13) { break 1; }
if (($addr = $l8 + 36) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t15 = (($t14 & 65535) !== ($l5 & 65535));
if ($t15) { break 1; }
$t16 = __loadF32($l8 + 28);
$t17 = ($t16 != $l6);
if ($t17) { break 1; }
if (($addr = $l8 + 42) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = (($t18 & 255) === ($l7 & 255));
if ($t19) { break 2; }
} while (false);
$l12 = ($l0 + 192) & 0xFFFFFFFF;
$l11 = ($l8 + 14) & 0xFFFFFFFF;
$l13 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l10 === $l13);
if ($t20) { break 2; }
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t21);
if (($addr = $l9 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 16, $t22);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t23;
__storeI64($l8 + 8, $l14);
do {
do {
$t24 = (((($l14 & 0xFFFFFFFF)) & 65535) !== ($l3 & 65535));
if ($t24) { break 1; }
$t25 = __loadF32($l8);
$t26 = ($t25 != $l1);
if ($t26) { break 1; }
$t27 = F104::run($l11, $l2);
$t28 = (($t27 & 1) === 0);
if ($t28) { break 1; }
if (($addr = $l8 + 10) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t30 = (($t29 & 65535) !== ($l4 & 65535));
if ($t30) { break 1; }
if (($addr = $l8 + 12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t32 = (($t31 & 65535) !== ($l5 & 65535));
if ($t32) { break 1; }
$t33 = __loadF32($l8 + 4);
$t34 = ($t33 != $l6);
if ($t34) { break 1; }
if (($addr = $l8 + 18) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t35 = \ord($__bloodpdfEngineM[$addr]);
$t36 = (($t35 & 255) === ($l7 & 255));
if ($t36) { break 2; }
} while (false);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$l9 = ($l9 + 20) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l10 = $l13;
break 2;
} while (false);
$l11 = 0;
$t37 = ((65534 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t37) { break 2; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t38;
$t39 = F74::run($l12, 20, 1214218441);
$l9 = $t39;
__storeI328($l9 + 18, $l7);
__storeI32($l9 + 14, $l2);
__storeI3216($l9 + 12, $l5);
__storeI3216($l9 + 10, $l4);
__storeI3216($l9 + 8, $l3);
__storeF32($l9 + 4, $l6);
__storeF32($l9, $l1);
} while (false);
$l11 = ($l10 & 0xFFFFFFFF);
__storeI3216($l0 + 240, $l11);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 48) & 0xFFFFFFFF;
return $l11;
}
}
