<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F789 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l2 = 0;
do {
$t0 = __loadF64($l0);
$t1 = __loadF64($l1);
$t2 = ($t0 != $t1);
if ($t2) { break 1; }
$t3 = __loadI328U($l0 + 12);
$t4 = __loadI328U($l1 + 12);
$t5 = ($t3 !== $t4);
if ($t5) { break 1; }
$t6 = F104::run(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 1; }
$t8 = __loadI328U($l0 + 13);
$t9 = __loadI328U($l1 + 13);
$t10 = ($t8 !== $t9);
if ($t10) { break 1; }
$t11 = __loadI328U($l0 + 14);
$t12 = __loadI328U($l1 + 14);
$l2 = (int)(($t11 === $t12));
} while (false);
return $l2;
}
}
