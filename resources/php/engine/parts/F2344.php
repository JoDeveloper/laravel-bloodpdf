<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2344 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0.0;
$l8 = 0;
do {
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t0;
$t1 = ($l7 <= (0.0));
if ($t1) { break 1; }
if (($addr = $l1 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t2;
$t3 = ($l8 < 2);
if ($t3) { break 1; }
if (($addr = $l1 + 11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = (($t4 & 255) === 0);
if ($t5) { break 1; }
if (($addr = $l1 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t6;
do {
$t7 = ($l8 !== 2);
if ($t7) { break 1; }
F1853::run($l0, $l2, $l1);
return;
} while (false);
F1970::run($l0, $l3, $l4, $l5, $l6, $l1, $l7, $l8);
} while (false);
}
}
