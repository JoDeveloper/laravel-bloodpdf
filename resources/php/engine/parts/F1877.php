<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1877 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l7 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
$t0 = (($l5 & 1) === 0);
if ($t0) { break 1; }
F1535::run(($l7 + 8) & 0xFFFFFFFF, $l3, $l4, $l6);
$t1 = __loadI32($l7 + 8);
$l5 = $t1;
$t2 = __loadI64($l7 + 16);
$l4 = $t2;
F2308::run($l0, $l1, $l2, (($l4 === 0)) ? 1298368 : $l5, $l4, 1);
$t3 = __loadI64($l7 + 24);
$t4 = ($t3 === 0);
if ($t4) { break 2; }
F85::run($l5);
break 2;
} while (false);
F2308::run($l0, $l1, $l2, $l3, $l4, 0);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 32) & 0xFFFFFFFF;
}
}
