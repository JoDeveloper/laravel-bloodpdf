<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F671 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l2 < -6917529027641081856));
$l2 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$t2 = (((int)(($l2 === 0))) === 0);
if ($t2) { break 1; }
$l4 = 0;
break 2;
} while (false);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($l3) ? $l1 : $t3;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t4 = (((int)(($l2 === 0))) === 0);
if ($t4) { break 1; }
$l4 = 1;
$l6 = $l5;
break 4;
} while (false);
$l4 = 0;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t5;
$t6 = (((($l3 + 4294967238) & 0xFFFFFFFF) & 255) < 246);
if ($t6) { break 2; }
$l6 = 0;
$l7 = ((($l3 + 4294967248) & 0xFFFFFFFF)) & 255;
$t7 = __ltu64((__divu64(($l7 ^ -1), 10)), $l5);
if ($t7) { break 3; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = __add64(((\is_int($v64 = $l5 * 10) ? $v64 : __mul64($l5, 10))), $l7);
continue 1;
}
} while (false);
$l6 = 0;
} while (false);
__storeI64($l0 + 8, $l6);
__storeI64($l0, $l4);
}
}
