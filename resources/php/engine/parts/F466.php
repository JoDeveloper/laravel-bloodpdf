<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F466 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($l0 + 632) & 0xFFFFFFFF;
$l7 = ($l0 + 568) & 0xFFFFFFFF;
$t0 = __loadI32($l3);
$t1 = __loadI64($l3 + 8);
$l8 = $t1;
$t2 = __loadI32($l0 + 656);
F1070::run(($l0 + 280) & 0xFFFFFFFF, $l0, $l6, $l7, (($l8 === 0)) ? 1298368 : $t0, $l8, 0, $l8, $l1, $l2, 1298368, 0, 1298368, 0, 1298368, 0, 1298368, 0, 1298368, 0, $l4, 0, $t2);
F1071::run(0, 0, 0);
do {
$t3 = (($l5 & 1) === 0);
if ($t3) { break 1; }
F1072::run($l7, $l6);
} while (false);
F455::run($l3, 0);
}
}
