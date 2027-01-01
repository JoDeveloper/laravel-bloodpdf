<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F463 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($l0 + 632) & 0xFFFFFFFF;
$l7 = ($l0 + 568) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1;
if (($addr = $l0 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1117::run(($l0 + 280) & 0xFFFFFFFF, $l0, $l6, $l7, (($l8 === 0)) ? 1298688 : $t0, $l8, 0, $l8, $l1, $l2, 1298688, 0, 1298688, 0, 1298688, 0, 1298688, 0, 1298688, 0, $l4, 0, $t2);
F1118::run(0, 0, 0);
do {
$t3 = (($l5 & 1) === 0);
if ($t3) { break 1; }
F1119::run($l7, $l6);
} while (false);
F452::run($l3, 0);
}
}
