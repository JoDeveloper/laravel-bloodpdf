<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2383 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = (((int)(($l3 > (0.0)))) === 0);
if ($t0) { break 1; }
F2384::run($l0);
F2385::run($l0, $l1, $l2);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1396::run($l0, $t1, $t2, $l3, $t3, 0.0, $l4);
F2386::run($l0);
} while (false);
}
}
