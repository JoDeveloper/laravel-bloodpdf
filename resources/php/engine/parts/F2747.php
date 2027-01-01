<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2747 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l2 = ((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l3 : $l2;
$l1 = ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l2 === $l3);
if ($t0) { break 2; }
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l6 = ($t1 + 4294967248) & 0xFFFFFFFF;
$t2 = (($l6 & 255) < 10);
if ($t2) { break 1; }
$l2 = 1;
break 4;
} while (false);
$l4 = (($l4 < 1000000000000)) ? (__add64(((\is_int($v64 = $l4 * 10) ? $v64 : __mul64($l4, 10))), ($l6 & 255))) : $l4;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 1;
}
} while (false);
$l2 = 0;
$l4 = (($l4 < 1000000000000)) ? $l4 : 1000000000000;
$l3 = ($l5 & 1) ? ((\is_int($v64 = 0 - $l4) ? $v64 : __sub64(0, $l4))) : $l4;
} while (false);
__storeI64($l0 + 8, $l3);
__storeI64($l0, $l2);
}
}
