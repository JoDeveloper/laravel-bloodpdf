<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F800 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
if (($addr = $l1 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 3);
if ($t1) { break 1; }
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
$t4 = !(($l5 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t4) { break 2; }
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t5 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t6 = __loadI64((($l5 + 1320) & 0xFFFFFFFF));
$l6 = $t6;
$t7 = __loadI64((($l5 + 1312) & 0xFFFFFFFF));
$t8 = (((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t7) === 0);
if ($t8) { break 1; }
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t9;
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t10;
$t11 = !(($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t11) { break 3; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t12;
$t13 = __loadI328U((((($l5 + ((($l1 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 312) & 0xFFFFFFFF));
$t14 = $t13;
if ($t14) { break 1; }
do {
if (($addr = $l0 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t16 = ($t15 !== 0);
if ($t16) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l6);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l5);
F148::run(($l4 + 8) & 0xFFFFFFFF, $l6, $l6, 3798015147);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t17;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t18;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2632, $t19);
__storeI64($l0 + 2624, $l6);
__storeI32($l0 + 2620, 0);
__storeI32($l0 + 2616, $l5);
} while (false);
$l1 = ($l5 + ((($l1 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeF64((($l1 + 328) & 0xFFFFFFFF), $l3);
__storeI32((($l1 + 320) & 0xFFFFFFFF), $l2);
__storeI328((($l1 + 312) & 0xFFFFFFFF), 1);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1899007573, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1899007573, 17);
throw new \RuntimeException('wasm trap: unreachable');
}
}
