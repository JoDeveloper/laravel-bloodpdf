<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F838 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l10 = 0;
$l11 = 0;
if (($addr = $l0 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t0;
$t1 = F74::run(($l0 + 80) & 0xFFFFFFFF, 24, 3678439839);
$l11 = $t1;
__storeI64($l11 + 16, $l8);
__storeI64($l11 + 8, $l7);
__storeI32($l11 + 4, $l6);
__storeI32($l11, $l5);
$t2 = F74::run(($l0 + 104) & 0xFFFFFFFF, 4, 3678439839);
__storeI32($t2, $l9);
do {
$t3 = F540::run($l0, $l1, $l2, $l3, $l4, $l10);
$t4 = (($t3 & 1) === 0);
if ($t4) { break 1; }
F840::run($l0);
} while (false);
return $l10;
}
}
