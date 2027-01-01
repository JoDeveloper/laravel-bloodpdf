<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1775 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l3 = 0;
$l4 = 0.0;
$t0 = F1511::run($l0);
$l2 = $t0;
$l3 = (int)(($l2 > (0.0)));
$l2 = ($l3) ? $l2 : (0.0);
do {
$t1 = (($l1 & 1) === 0);
if ($t1) { break 1; }
$t2 = $l3;
if ($t2) { break 1; }
$l2 = 0.0;
$t3 = __loadI328U($l0 + 12);
$t4 = ($t3 !== 2);
if ($t4) { break 1; }
$t5 = __loadI328U($l0 + 11);
$t6 = (($t5 & 255) === 0);
if ($t6) { break 1; }
$l2 = 0.0;
$t7 = __loadF64($l0);
$l4 = $t7;
$t8 = (((int)(($l4 > (0.0)))) === 0);
if ($t8) { break 1; }
$t9 = F1517::run($l4);
$l2 = $t9 * (0.5);
} while (false);
return $l2;
}
}
