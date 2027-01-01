<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2008 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
if (($addr = $l0 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F542::run($l1, $l0, $t0);
do {
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t1;
$t2 = ($l2 === 0);
if ($t2) { break 1; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t3;
F543::run(($l0 + 80) & 0xFFFFFFFF, $l3);
F1697::run(($l0 + 104) & 0xFFFFFFFF, $l3);
F544::run($l0, $l2, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
}
}
