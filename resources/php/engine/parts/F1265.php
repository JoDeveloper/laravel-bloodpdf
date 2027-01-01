<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1265 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l3 = 0;
do {
$t0 = ($l1 < 14);
if ($t0) { break 1; }
$t1 = (($l2 & 65535) <= 599);
if ($t1) { break 1; }
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = ($l1 + 4294967282) & 0xFFFFFFFF;
$t3 = !(($l1 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t4 + ((($l1 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 1606) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l3 = $t5;
if (($addr = $l1 + 1604) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l1 = $t6;
$l3 = (int)((((($l3 > $l1)) ? $l3 : $l1) < 600));
} while (false);
return $l3;
}
}
