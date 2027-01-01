<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F945 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0.0;
$l2 = 0;
$l1 = 0.0;
do {
if (($addr = $l0 + 20) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
if (($addr = $l0 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t2;
$t3 = ($l2 === 0);
if ($t3) { break 1; }
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = (($l2 === 1)) ? (0.0) : $t4;
} while (false);
return $l1;
}
}
