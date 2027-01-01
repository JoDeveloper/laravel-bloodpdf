<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2073 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
$t0 = ($l1 < 14);
if ($t0) { break 1; }
$t1 = __loadI64((($l0 + 56) & 0xFFFFFFFF));
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$l3 = (\is_int($v64 = $l1 + -14) ? $v64 : __add64($l1, -14));
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = !(($l3 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$l2 = 1;
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t5 + (__mul32((($l3 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF;
if (($addr = $l1 + 1608) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = $t6;
if ($t7) { break 1; }
if (($addr = $l1 + 1609) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t8;
} while (false);
return $l2;
}
}
