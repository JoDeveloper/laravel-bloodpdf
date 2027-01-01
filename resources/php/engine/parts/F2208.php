<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2208 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F1563::run(($l6 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 0.0, 0.0);
if (($addr = $l6 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t0;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1;
F1567::run($l0, (($l8 === 0)) ? 1298688 : $l7, $l8, $l5);
do {
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = ($t2 === 0);
if ($t3) { break 1; }
F85::run($l7);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
