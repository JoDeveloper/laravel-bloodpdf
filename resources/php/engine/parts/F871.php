<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F871 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l1 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = 0;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$t2 = !((15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l6 = $l5 ^ -6884282663029611473;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l4) ? $l0 : $t3;
$t4 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F20::run(($l1 + 32) & 0xFFFFFFFF, $l6 ^ $t4, 0, $t5 ^ -6884282663029611473, 0);
$l0 = ($l4 + 16) & 0xFFFFFFFF;
$l3 = 16;
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t6;
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = $l2 ^ $l7;
$l8 = (\is_int($v64 = $l3 + 8) ? $v64 : __add64($l3, 8));
$t8 = (($l5 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F20::run(($l1 + 16) & 0xFFFFFFFF, ($t9 ^ $l2) ^ -6884282663029611473, 0, $l3 ^ $l6, 0);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t10;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t11;
$l3 = $l8;
continue 1;
}
} while (false);
$t12 = !(($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t12) { break 1; }
$t13 = __loadI64((((($l4 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
F20::run($l1, ($t13 ^ $l2) ^ -6884282663029611473, 0, ($l5 ^ $l3) ^ -6884282663029611473, 0);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t14 ^ $t15;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 48) & 0xFFFFFFFF;
return $l2;
}
}
