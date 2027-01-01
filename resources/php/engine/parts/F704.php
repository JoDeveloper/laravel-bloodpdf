<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F704 {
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
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
__storeI64($l2 + 40, 0);
__storeI64($l2 + 32, 0);
__storeI64($l2 + 24, 0);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t1;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($l5) ? $l1 : $t2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = !(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t3) { break 2; }
$l5 = ($l7 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l6 === $l4);
if ($t4) { break 3; }
do {
$t5 = __loadI648U($l5);
$l3 = $t5;
$t6 = ((32 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
$t7 = (((((__shru64(4294981120, $l3)) & 0xFFFFFFFF)) & 1) === 0);
if ($t7) { break 1; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 2;
} while (false);
break;
}
$t8 = F1684::run($l1, $l4, 0, 1);
$l3 = $t8;
F67::run($l2, $l1, $l4, $l3);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t9;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t10;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t11;
$t12 = F74::run(($l2 + 24) & 0xFFFFFFFF, 24, 1999189999);
$l5 = $t12;
__storeI64($l5 + 16, $l9);
__storeI64($l5 + 8, $l8);
__storeI64($l5, $l4);
continue 1;
}
} while (false);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t13);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t14);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t15);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
