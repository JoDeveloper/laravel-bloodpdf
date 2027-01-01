<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F850 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l2 = 0;
do {
if (($addr = $l0 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2 = ($t0 !== $t1);
if ($t2) { break 1; }
if (($addr = $l0 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = ($t3 !== $t4);
if ($t5) { break 1; }
if (($addr = $l0 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t8 = ($t6 !== $t7);
if ($t8) { break 1; }
$t9 = F835::run($l0, $l1);
$t10 = (($t9 & 1) === 0);
if ($t10) { break 1; }
$t11 = F835::run(($l0 + 24) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t12 = (($t11 & 1) === 0);
if ($t12) { break 1; }
$t13 = F835::run(($l0 + 48) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF);
$l2 = $t13;
} while (false);
return $l2;
}
}
