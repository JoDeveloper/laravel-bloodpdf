<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2188 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
$t0 = (($l1 & 1) === 0);
if ($t0) { break 1; }
F1945::run($l7, $l0, $l2, $l5, $l6);
$t1 = __loadF64($l7 + 8);
$t2 = __loadI64($l7);
$l6 = (($t2 === 0)) ? (0.0) : $t1;
break 2;
} while (false);
$t3 = F2005::run($l0, 0.0);
$l6 = $l3 + ($l4 * $t3);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 16) & 0xFFFFFFFF;
return $l6;
}
}
