<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2438 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F2441::run(($l6 + 8) & 0xFFFFFFFF, $l1, $l2);
$t0 = __loadI32($l6 + 8);
$l2 = $t0;
$t1 = __loadI64($l6 + 16);
$l7 = $t1;
F2442::run($l0, $l1, (($l7 === 0)) ? 1298368 : $l2, $l7, $l3, $l4, $l5);
do {
$t2 = __loadI64($l6 + 24);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
F85::run($l2);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
