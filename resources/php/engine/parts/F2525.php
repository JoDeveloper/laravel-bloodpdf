<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2525 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = __loadI64($l0 + 392);
$t1 = !__ltu64($l1, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 384);
$t3 = __loadI32((($t2 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t3;
$t4 = ($l1 === 0);
if ($t4) { break 1; }
$s0 = $l1;
return $s0;
} while (false);
$t5 = F100::run(($l0 + 280) & 0xFFFFFFFF);
return $t5;
}
}
