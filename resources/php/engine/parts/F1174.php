<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1174 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
if (($addr = $l2 + 3051) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
if (($addr = $l2 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t3 = F1342::run($l0, $l1, $t2);
$s0 = $t3;
return $s0;
} while (false);
do {
if (($addr = $l2 + 3050) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
if (($addr = $l2 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$s0 = ((\floor((($t6 * (\floor(((($t7 * (1.3333333333333333)) * (64.0)) + (0.5))))) + (1.0E-9)))) * (0.015625)) * (0.75);
return $s0;
} while (false);
if (($addr = $l2 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
return ((\floor(((($t8 * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75);
}
}
