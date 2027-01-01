<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2674 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = (($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
__storeI328($l4 + 24, 1);
__storeI64($l4 + 8, 0);
__storeI64($l4, $l2);
$s0 = 0;
return $s0;
} while (false);
$t2 = F2605::run($l0, $l1, (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1)));
return $t2;
}
}
