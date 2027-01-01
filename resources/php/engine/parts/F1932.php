<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1932 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = __loadI64((($l0 + 3556) & 0xFFFFFFFF));
$t1 = __loadI32((($l0 + 3564) & 0xFFFFFFFF));
$t2 = F1933::run($t0, $t1, $l1);
$l2 = $t2;
$t3 = (($l2 & 255) !== 1);
if ($t3) { break 1; }
$s0 = (((($l2 >> 32) & 4294967295)) & 0xFFFFFFFF);
return $s0;
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t4;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t5;
$l5 = ($l4 & 0xFFFFFFFF);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($l3) ? $l1 : $t6;
if (($addr = $l0 + 3280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t7;
$l1 = ((((($l2 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t8 = (((int)(($l2 === 0))) === 0);
if ($t8) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
do {
if (($addr = $l0 + 3272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t9 + $l1) & 0xFFFFFFFF;
$t10 = __loadI64((($l3 + 16) & 0xFFFFFFFF));
$l7 = $t10;
$t11 = __loadI64((($l3 + 8) & 0xFFFFFFFF));
$l8 = (int)(($l7 < -6917529027641081856));
$t12 = ((($l8) ? (((($l7 >> 56) & 255)) & 31) : $t11) !== $l4);
if ($t12) { break 1; }
$t13 = ($l4 === 0);
if ($t13) { break 2; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t15 = F21::run(($l8) ? $l3 : $t14, $l6, $l5);
$t16 = ($t15 === 0);
if ($t16) { break 2; }
} while (false);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l1 = ($l1 + 4294967264) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t17 = __loadI32((($l3 + 24) & 0xFFFFFFFF));
return $t17;
}
}
