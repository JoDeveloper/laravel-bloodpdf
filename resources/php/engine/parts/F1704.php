<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1704 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l2 = 0;
do {
$t0 = __loadF64($l0);
$t1 = __loadF64($l1);
$t2 = ($t0 != $t1);
if ($t2) { break 1; }
$t3 = __loadF64($l0 + 8);
$t4 = __loadF64($l1 + 8);
$t5 = ($t3 != $t4);
if ($t5) { break 1; }
$t6 = __loadF64($l0 + 16);
$t7 = __loadF64($l1 + 16);
$t8 = ($t6 != $t7);
if ($t8) { break 1; }
$t9 = __loadF64($l0 + 24);
$t10 = __loadF64($l1 + 24);
$t11 = ($t9 != $t10);
if ($t11) { break 1; }
$l2 = 1;
} while (false);
return $l2;
}
}
