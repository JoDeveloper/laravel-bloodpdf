<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F203 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2;
if (($addr = $l0 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = __fdiv(($l1 - $l2), ($t3 - $l2));
$l1 = (($l1 < (0.0))) ? (0.0) : ((($l1 > (1.0))) ? (1.0) : $l1);
if (($addr = $l0 + 81) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
return $t0 + ($t1 * (($t4) ? $l1 : ((1.0) - $l1)));
}
}
