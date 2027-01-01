<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2173 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F1523::run(($l6 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 0.0, 0.0);
$t0 = __loadI32($l6 + 8);
$l7 = $t0;
$t1 = __loadI64($l6 + 16);
$l8 = $t1;
F1527::run($l0, (($l8 === 0)) ? 1298368 : $l7, $l8, $l5);
do {
$t2 = __loadI64($l6 + 24);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
F85::run($l7);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
