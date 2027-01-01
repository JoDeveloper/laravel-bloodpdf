<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1596 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t1;
$l7 = ($l6 & 0xFFFFFFFF);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l5) ? $l3 : $t2;
$l8 = ($l0 + 8) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t3 = (((int)(($l2 === 0))) === 0);
if ($t3) { break 1; }
$l1 = 0;
break 3;
} while (false);
do {
do {
$t4 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l4 = $t4;
$t5 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l3 = (int)(($l4 < -6917529027641081856));
$t6 = ((($l3) ? (((($l4 >> 56) & 255)) & 31) : $t5) !== $l6);
if ($t6) { break 1; }
$t7 = ($l6 === 0);
if ($t7) { break 2; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t9 = F21::run(($l3) ? $l1 : $t8, $l5, $l7);
$t10 = ($t9 === 0);
if ($t10) { break 2; }
} while (false);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l1 = ($l1 + 48) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t11);
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t12);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t13);
$l1 = 1;
do {
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t14;
$t15 = ($l2 > 0);
if ($t15) { break 1; }
$t16 = ($l2 !== -5764607523034234880);
if ($t16) { break 2; }
} while (false);
F73::run($l8);
} while (false);
__storeI328($l0, $l1);
}
}
