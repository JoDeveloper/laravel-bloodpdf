<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1815 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l3 = 0;
$l4 = 0.0;
$t0 = F1551::run($l0);
$l2 = $t0;
$l3 = (int)(($l2 > (0.0)));
$l2 = ($l3) ? $l2 : (0.0);
do {
$t1 = (($l1 & 1) === 0);
if ($t1) { break 1; }
$t2 = $l3;
if ($t2) { break 1; }
$l2 = 0.0;
if (($addr = $l0 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = ($t3 !== 2);
if ($t4) { break 1; }
if (($addr = $l0 + 11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = (($t5 & 255) === 0);
if ($t6) { break 1; }
$l2 = 0.0;
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t7;
$t8 = (((int)(($l4 > (0.0)))) === 0);
if ($t8) { break 1; }
$t9 = F1557::run($l4);
$l2 = $t9 * (0.5);
} while (false);
return $l2;
}
}
