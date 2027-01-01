<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2494 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
do {
$t0 = (($l0 & 255) === 0);
if ($t0) { break 1; }
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$l3 = ($l0 + 4294967295) & 0xFFFFFFFF;
$t2 = !__ltu64(($l3 & 255), $l2);
if ($t2) { break 1; }
$t3 = __loadI328U((($l1 + ($l3 & 255)) & 0xFFFFFFFF));
$l0 = $t3;
} while (false);
return $l0;
}
}
