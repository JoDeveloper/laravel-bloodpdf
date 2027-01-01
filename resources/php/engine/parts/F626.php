<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F626 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (((($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B2; }
namespace\f48(694808922, 1);
namespace\__trap();
B2:
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
return (int)(((namespace\__loadF64((((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l1 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 904) & 0xFFFFFFFF))) > (0.02)));
}
}
