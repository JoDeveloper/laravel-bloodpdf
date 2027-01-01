<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2016 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = ($l4 > 255);
if ($t0) { break 1; }
$l6 = ($l5 + 24) & 0xFFFFFFFF;
$l7 = ($l4 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l2 === 0);
if ($t1) { break 2; }
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI32((($l1 + 84) & 0xFFFFFFFF));
$l4 = $t3;
$t4 = !(($l4 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t4) { break 3; }
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t5 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t6 = __loadI64((($l4 + 1320) & 0xFFFFFFFF));
$l8 = $t6;
$t7 = __loadI64((($l4 + 1312) & 0xFFFFFFFF));
$t8 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t7) === 0);
if ($t8) { break 1; }
$t9 = __loadI328U((($l1 + 102) & 0xFFFFFFFF));
$t10 = ($t9 === 3);
if ($t10) { break 1; }
$l4 = ($l4 + 1304) & 0xFFFFFFFF;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t11;
__storeI64($l5 + 16, $l8);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 8, $t12);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5, $t13);
do {
do {
$t14 = ($l8 > 0);
if ($t14) { break 1; }
$t15 = ($l8 !== -5764607523034234880);
if ($t15) { break 2; }
} while (false);
F73::run($l5);
} while (false);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 24, $t16);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t17);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t18);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t19);
$t20 = __loadI32((($l1 + 92) & 0xFFFFFFFF));
__storeI32($l5 + 56, $t20);
$t21 = F68::run($l3, 64, 1448219727);
__copy($__bloodpdfEngineM, $t21, $l5, 64);
} while (false);
$t22 = __loadI32((($l1 + 32) & 0xFFFFFFFF));
$t23 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
$l8 = $t23;
F2016::run($l0, (($l8 === 0)) ? 1298688 : $t22, $l8, $l3, $l7);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
return;
} while (false);
F48::run(724109863, 17);
throw new \RuntimeException('wasm trap: unreachable');
}
}
