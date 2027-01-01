<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1393 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = 0;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l2 < -6917529027641081856));
$l2 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$t2 = (($l2 ^ \PHP_INT_MIN) < (5 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($l3) ? $l0 : $t3;
$l2 = (\is_int($v64 = $l2 + -3) ? $v64 : __add64($l2, -3));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l2 === 0);
if ($t4) { break 2; }
do {
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = (($t5 & 223) !== 86);
if ($t6) { break 1; }
$t7 = __loadI328U((($l0 + 1) & 0xFFFFFFFF));
$t8 = (($t7 & 223) !== 65);
if ($t8) { break 1; }
$t9 = __loadI328U((($l0 + 2) & 0xFFFFFFFF));
$t10 = (($t9 & 223) !== 82);
if ($t10) { break 1; }
$t11 = __loadI328U((($l0 + 3) & 0xFFFFFFFF));
$t12 = (($t11 & 255) !== 40);
if ($t12) { break 1; }
$l1 = 1;
break 3;
} while (false);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l0 = ($l0 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return $l1;
}
}
