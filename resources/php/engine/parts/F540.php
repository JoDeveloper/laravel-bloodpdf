<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F540 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$t0 = __loadI64($l0 + 88);
$l7 = $t0;
$t1 = F74::run(($l0 + 80) & 0xFFFFFFFF, 4, 3678439839);
__storeI32($t1, $l5);
$t2 = F74::run(($l0 + 104) & 0xFFFFFFFF, 4, 3678439839);
__storeI32($t2, $l6);
do {
$t3 = F543::run($l0, $l1, $l2, $l3, $l4, $l7);
$t4 = (($t3 & 1) === 0);
if ($t4) { break 1; }
F544::run($l0);
} while (false);
return $l7;
}
}
