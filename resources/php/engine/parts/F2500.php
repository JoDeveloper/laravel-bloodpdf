<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2500 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l1 = 0;
do {
if (($addr = $l0 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t0;
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = ($l2 === 1);
if ($t2) { break 1; }
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t4 = (((int)(($t3 > (0.0)))) === 0);
if ($t4) { break 1; }
if (($addr = $l0 + 11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l1 = (int)(($t5 !== 0));
} while (false);
return $l1;
}
}
