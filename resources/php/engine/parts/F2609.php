<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2609 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l3 = 1;
do {
$t0 = !(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l0 = $t1;
$t2 = ($l0 === 44);
if ($t2) { break 1; }
$t3 = ($l0 === 93);
if ($t3) { break 1; }
$t4 = ($l0 === 125);
if ($t4) { break 1; }
$l3 = ((int)(($l0 < 33))) & (((__shru64(4294977024, $l0)) & 0xFFFFFFFF));
} while (false);
return $l3;
}
}
