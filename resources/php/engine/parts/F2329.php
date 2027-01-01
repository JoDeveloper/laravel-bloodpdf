<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2329 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
if (($addr = $l0 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 !== 0);
if ($t1) { break 1; }
$l0 = ($l0 + 632) & 0xFFFFFFFF;
F98::run($l0, 1093816, 32);
F2106::run($l0, $l1 * (4.166666667249075E-8));
F98::run($l0, 1094045, 4);
} while (false);
}
}
