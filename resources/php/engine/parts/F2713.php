<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2713 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l3 = 0;
do {
$t0 = (($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = __ltu64(((\is_int($v64 = $l1 - $l2) ? $v64 : __sub64($l1, $l2))), 5);
if ($t1) { break 1; }
$l0 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = ($t2 !== 102);
if ($t3) { break 1; }
$t4 = __loadI32((($l0 + 1) & 0xFFFFFFFF));
$l3 = (int)(($t4 === 1702063201));
} while (false);
return $l3;
}
}
