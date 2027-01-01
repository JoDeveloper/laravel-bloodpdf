<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1377 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l5 = 1;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
$t1 = (((int)(($l6 >= (0.0)))) === 0);
if ($t1) { break 1; }
$l5 = 0;
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
$t3 = (((int)(($l1 >= $l7))) === 0);
if ($t3) { break 1; }
$t4 = (((int)(($l3 <= ($l7 + $l6)))) === 0);
if ($t4) { break 1; }
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = $t5;
$t6 = (((int)(($l2 >= $l1))) === 0);
if ($t6) { break 1; }
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t8 = (((int)(($l4 <= ($l1 + $t7)))) === 0);
if ($t8) { break 1; }
$l5 = 1;
} while (false);
return $l5;
}
}
