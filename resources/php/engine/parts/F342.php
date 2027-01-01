<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F342 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$l6 = ($l5 & 0xFFFFFFFF);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($l4) ? $l1 : $t2;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t4;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l3 === 0);
if ($t5) { break 2; }
do {
$t6 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l8 = $t6;
$t7 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
$l9 = (int)(($l8 < -6917529027641081856));
$t8 = ((($l9) ? (((($l8 >> 56) & 255)) & 31) : $t7) !== $l5);
if ($t8) { break 1; }
$t9 = ($l5 === 0);
if ($t9) { break 4; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t11 = F21::run(($l9) ? $l4 : $t10, $l7, $l6);
$t12 = ($t11 === 0);
if ($t12) { break 4; }
} while (false);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t13;
__storeI64($l2 + 24, $l3);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t14);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t15);
do {
do {
$t16 = ($l3 > 0);
if ($t16) { break 1; }
$t17 = ($l3 !== -5764607523034234880);
if ($t17) { break 2; }
} while (false);
F73::run(($l2 + 8) & 0xFFFFFFFF);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t18;
} while (false);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F343::run($l0, $t19, $t20, $t21, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
