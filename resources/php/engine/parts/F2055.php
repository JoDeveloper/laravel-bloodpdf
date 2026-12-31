<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2055 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
do {
$t0 = !__ltu64($l2, $l1);
if ($t0) { break 1; }
do {
$t1 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l0 = $t1;
$l3 = ($l0 + 4294967283) & 0xFFFFFFFF;
$t2 = ($l3 > 31);
if ($t2) { break 1; }
$t3 = ((1 << ($l3 & 31)) & 0xFFFFFFFF) & 2148007937;
if ($t3) { break 2; }
} while (false);
$t4 = ((($l0 + 4294967287) & 0xFFFFFFFF) < 2);
if ($t4) { break 1; }
$t5 = ($l0 === 93);
if ($t5) { break 1; }
$t6 = ($l0 === 125);
if ($t6) { break 1; }
$s0 = 0;
return $s0;
} while (false);
return 1;
}
}
