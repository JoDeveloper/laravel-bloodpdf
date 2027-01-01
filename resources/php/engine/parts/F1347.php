<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1347 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0.0;
$l4 = 0.0;
do {
$t0 = ($l1 < 14);
if ($t0) { break 1; }
$t1 = (($l2 & 255) === 0);
if ($t1) { break 1; }
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = ($l1 + 4294967282) & 0xFFFFFFFF;
$t3 = !(($l1 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = __loadI328U((((($t4 + ((($l1 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1612) & 0xFFFFFFFF));
$t6 = $t5;
if ($t6) { break 1; }
$l4 = (($l3 < (0.0))) ? (((($l2 & 255) === 2)) ? (0.0) : (0.25)) : (0.25);
} while (false);
return $l4;
}
}
