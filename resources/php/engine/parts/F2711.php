<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2711 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l3 = 0;
do {
$t0 = __ltu64($l1, $l2);
if ($t0) { break 1; }
$t1 = __ltu64((__sub64($l1, $l2)), 5);
if ($t1) { break 1; }
$l0 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t2 = __loadI328U($l0);
$t3 = ($t2 !== 102);
if ($t3) { break 1; }
$t4 = __loadI32((($l0 + 1) & 0xFFFFFFFF));
$l3 = (int)(($t4 === 1702063201));
} while (false);
return $l3;
}
}
