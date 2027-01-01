<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2651 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = (($l3 ^ \PHP_INT_MIN) < (9 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = (($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l4 = (\is_int($v64 = $l1 - $l3) ? $v64 : __sub64($l1, $l3));
$l5 = 0;
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t2 & 255;
$l7 = ((($l3 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$t3 = __loadI328U((($l2 + $l7) & 0xFFFFFFFF));
$l8 = $t3 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = (($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t4) { break 2; }
do {
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = ($t5 !== $l6);
if ($t6) { break 1; }
$t7 = __loadI328U((($l0 + $l7) & 0xFFFFFFFF));
$t8 = ($t7 !== $l8);
if ($t8) { break 1; }
$t9 = F2650::run($l0, $l3, $l2, $l3);
$t10 = (($t9 & 1) === 0);
if ($t10) { break 1; }
$l1 = $l5;
break 3;
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 1;
}
} while (false);
return $l1;
}
}
