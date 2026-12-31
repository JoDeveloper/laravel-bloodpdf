<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F532 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($l0 + 392) & 0xFFFFFFFF;
$l7 = ($l0 + 264) & 0xFFFFFFFF;
$t0 = __loadI32($l3);
$t1 = __loadI64($l3 + 8);
$l8 = $t1;
$t2 = __loadI32($l0 + 424);
F521::run(($l0 + 152) & 0xFFFFFFFF, $l0, $l6, $l7, (($l8 === 0)) ? 437376 : $t0, $l8, 0, $l8, $l1, $l2, 437376, 0, 437376, 0, 437376, 0, 437376, 0, 437376, 0, $l4, 0, $t2);
F512::run(0, 0, 0);
do {
$t3 = (($l5 & 1) === 0);
if ($t3) { break 1; }
F99::run($l7, $l6);
} while (false);
F429::run($l3, 0);
}
}
