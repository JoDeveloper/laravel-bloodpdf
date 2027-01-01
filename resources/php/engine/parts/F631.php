<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F631 {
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
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = F403::run($l3);
$l5 = $t0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
$t1 = ($l2 === 0);
if ($t1) { break 1; }
F78::run(($l4 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l2, 0, 2157428637);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
F78::run($l4, 0, 0, 0, 8, $l2, 0, 2157428637);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t4;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t5;
} while (false);
$l5 = $l5 * (0.45);
__storeI64($l4 + 88, $l7);
__storeI64($l4 + 80, 0);
__storeI32($l4 + 76, 0);
__storeI32($l4 + 72, $l6);
__storeI64($l4 + 64, $l9);
__storeI64($l4 + 56, 0);
__storeI32($l4 + 52, 0);
__storeI32($l4 + 48, $l8);
$l6 = ($l3 + 2144) & 0xFFFFFFFF;
$l3 = ($l3 + 1304) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l2 === 0);
if ($t6) { break 2; }
$t7 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
F948::run(($l4 + 72) & 0xFFFFFFFF, $t7);
$t8 = F604::run($l1, $l3, $l6, $l5);
F948::run(($l4 + 48) & 0xFFFFFFFF, $t8);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t9);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t10);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t11);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t12);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 32, $t13);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 40, $t14);
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
}
}
