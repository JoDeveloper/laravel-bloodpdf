<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F770 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
if (($addr = $l0 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t0;
$t1 = F74::run(($l0 + 80) & 0xFFFFFFFF, 4, 3678439839);
__storeI32($t1, $l5);
$t2 = F74::run(($l0 + 104) & 0xFFFFFFFF, 24, 3678439839);
$l5 = $t2;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 16, $t3);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 8, $t4);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5, $t5);
do {
$t6 = F540::run($l0, $l1, $l2, $l3, $l4, $l7);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 1; }
F2008::run($l0);
} while (false);
return $l7;
}
}
