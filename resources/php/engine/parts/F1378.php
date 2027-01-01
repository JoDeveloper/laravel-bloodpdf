<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1378 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l5 = 1;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
$t1 = (((int)(($l6 >= (0.0)))) === 0);
if ($t1) { break 1; }
$l5 = 0;
$t2 = (((int)(($l6 > (0.0)))) === 0);
if ($t2) { break 1; }
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t3;
$t4 = (((int)(($l7 > (0.0)))) === 0);
if ($t4) { break 1; }
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t5;
$t6 = (((int)(($l3 > $l8))) === 0);
if ($t6) { break 1; }
$t7 = (((int)(($l1 < ($l6 + $l8)))) === 0);
if ($t7) { break 1; }
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t8;
$l5 = ((int)(($l4 > $l6))) & ((int)(($l2 < ($l7 + $l6))));
} while (false);
return $l5;
}
}
