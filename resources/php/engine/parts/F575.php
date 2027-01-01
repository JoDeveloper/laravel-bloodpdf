<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F575 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
do {
$l3 = ($l0 + 1304) & 0xFFFFFFFF;
$t0 = F608::run($l1, $l3);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l4 = 0;
do {
$t2 = F609::run($l1, $l3, 0);
$t3 = (((int)(($t2 > ($l2 + (0.02))))) === 0);
if ($t3) { break 1; }
do {
if (($addr = $l0 + 3256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t6 = F625::run($l1, $l2, $l3, 0);
$l4 = $t6;
} while (false);
return $l4;
}
}
