<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2176 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
$t0 = __loadI328U($l3 + 3);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadF64($l1 + 16);
$l6 = $t2;
$t3 = ($l6 <= (0.0));
if ($t3) { break 1; }
$t4 = __loadF64($l1 + 24);
$l7 = $t4;
$t5 = ($l7 <= (0.0));
if ($t5) { break 1; }
do {
$t6 = (((int)(($l4 <= (0.25)))) === 0);
if ($t6) { break 1; }
$t7 = __loadI32($l3);
F1506::run($l0, $l1, $l2, $t7);
break 2;
} while (false);
F1503::run($l5, $l2, $l6, $l7);
$t8 = __loadI32($l3);
F1814::run($l0, $l1, $l5, $t8, $l4);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
}
}
