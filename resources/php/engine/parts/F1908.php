<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1908 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
do {
if (($addr = $l0 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !__ltu64(($l5 & 65535), $t0);
if ($t1) { break 1; }
if (($addr = $l0 + 496) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI328U((($t2 + ($l5 & 65535)) & 0xFFFFFFFF));
$s0 = $t3;
return $s0;
} while (false);
$l0 = 0;
do {
$t4 = ($l3 === 0);
if ($t4) { break 1; }
$t5 = (($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
$t6 = __ltu64($l4, ((\is_int($v64 = $l3 + 6) ? $v64 : __add64($l3, 6))));
if ($t6) { break 1; }
$t7 = F256::run($l1, $l2, (\is_int($v64 = $l3 + 4) ? $v64 : __add64($l3, 4)));
$l6 = $t7;
$t8 = (($l6 & 65535) === 0);
if ($t8) { break 1; }
$t9 = F1905::run($l1, $l2, __add64($l3, ($l6 & 65535)), $l4, $l5);
$l0 = $t9;
} while (false);
return $l0;
}
}
