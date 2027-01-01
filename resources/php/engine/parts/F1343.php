<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1343 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
do {
$t0 = ($l2 < 14);
if ($t0) { break 1; }
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = ($l2 + 4294967282) & 0xFFFFFFFF;
$t2 = !(($l3 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, $l0, ($t3 + ((($l3 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF, 40);
return;
} while (false);
F713::run($l0, (((($l2 + 4294967295) & 0xFFFFFFFF) < 13)) ? $l2 : 0);
}
}
