<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F943 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
if (($addr = $l0 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t0);
if (($addr = $l0 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t1);
if (($addr = $l0 + 2712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t2);
if (($addr = $l0 + 2720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 24, $t3);
if (($addr = $l0 + 2728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 32, $t4);
if (($addr = $l0 + 2736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 40, $t5);
if (($addr = $l0 + 2744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 48, $t6);
if (($addr = $l0 + 2752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 56, $t7);
$l2 = 0;
$l0 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t8 = ($l2 !== 4);
if ($t8) { break 1; }
$l2 = 4;
break 2;
} while (false);
do {
$t9 = __loadI328U((($l0 + 12) & 0xFFFFFFFF));
$t10 = $t9;
if ($t10 === 0) { break 3; } elseif ($t10 === 1) { break 2; } else { break 1; }
} while (false);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t12 = (((int)(($t11 > (0.0)))) === 0);
if ($t12) { break 2; }
} while (false);
$s0 = (int)((($l2 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)));
return $s0;
} while (false);
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l0 = ($l0 + 16) & 0xFFFFFFFF;
continue 1;
}
return $s0;
}
}
