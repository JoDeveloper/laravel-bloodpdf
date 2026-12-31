<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F943 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0.0;
$l2 = 0;
$l1 = 0.0;
do {
$t0 = __loadI328U($l0 + 20);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI328U($l0 + 12);
$l2 = $t2;
$t3 = ($l2 === 0);
if ($t3) { break 1; }
$t4 = __loadF64($l0);
$l1 = (($l2 === 1)) ? (0.0) : $t4;
} while (false);
return $l1;
}
}
