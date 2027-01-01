<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F640 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l3 < -6917529027641081856));
$l3 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
F97::run(($l2 + 24) & 0xFFFFFFFF, $l3);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($l4) ? $l1 : $t2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l3 === 0);
if ($t3) { break 2; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t4;
F99::run(($l2 + 24) & 0xFFFFFFFF, ((((($l4 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? ($l4 | 32) : $l4);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l2 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t6;
F639::run($l2, (($l3 === 0)) ? 1298688 : $l5, $l3);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t7;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t8;
if (($addr = $l2 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t9;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t10;
do {
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 === 0);
if ($t12) { break 1; }
F85::run($l5);
} while (false);
__storeI32($l0, $l4);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l6);
__storeI64($l0 + 16, $l3);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
