<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1319 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0.0;
$l4 = 0.0;
do {
$t0 = ($l1 < 14);
if ($t0) { break 1; }
$t1 = (($l2 & 255) === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 32);
$l1 = ($l1 + 4294967282) & 0xFFFFFFFF;
$t3 = !__ltu64($l1, $t2);
if ($t3) { break 1; }
$t4 = __loadI32($l0 + 24);
$t5 = __loadI328U((((($t4 + (__mul32($l1, 1624))) & 0xFFFFFFFF) + 1612) & 0xFFFFFFFF));
$t6 = $t5;
if ($t6) { break 1; }
$l4 = (($l3 < (0.0))) ? (((($l2 & 255) === 2)) ? (0.0) : (0.25)) : (0.25);
} while (false);
return $l4;
}
}
