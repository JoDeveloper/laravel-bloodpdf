<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F636 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1 = $t0;
if ($t1) { break 1; }
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
$t3 = F414::run($l0);
$t4 = (((int)((($l3 + $l5) <= ($t3 + (0.02))))) === 0);
if ($t4) { break 1; }
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3144, $l5 + $t5);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t6;
$l7 = __add64(((((1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : 1), -1);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t7;
$l9 = 440;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l7 === 0);
if ($t8) { break 2; }
$t9 = __loadF64((($l8 + $l9) & 0xFFFFFFFF));
$l3 = $l5 + $t9;
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = ($t10 !== 0);
if ($t11) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l6);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l8);
F741::run(($l4 + 8) & 0xFFFFFFFF, $l6, $l6, 834448785);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t12;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t13;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t14);
__storeI64($l1 + 8, $l6);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l8);
} while (false);
__storeF64((($l8 + $l9) & 0xFFFFFFFF), $l3);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l9 = ($l9 + 264) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l0 + 3000) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t15;
$l9 = 168;
if (($addr = $l0 + 3008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t16;
$l6 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = ($l7 === 0);
if ($t17) { break 2; }
$t18 = __loadF64((($l8 + $l9) & 0xFFFFFFFF));
$l3 = $l5 + $t18;
do {
if (($addr = $l0 + 3016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t20 = ($t19 !== 0);
if ($t20) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l6);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l8);
F795::run(($l4 + 8) & 0xFFFFFFFF, $l6, $l6, 834448785);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t21;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t22;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3016, $t23);
__storeI64($l0 + 3008, $l6);
__storeI32($l0 + 3004, 0);
__storeI32($l0 + 3000, $l8);
} while (false);
__storeF64((($l8 + $l9) & 0xFFFFFFFF), $l3);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l9 = ($l9 + 240) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l2, 0);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
