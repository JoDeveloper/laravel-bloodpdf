<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1280 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = (($l1 & 65535) !== 65535);
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
$t1 = __loadI64($l0 + 480);
$t2 = !__ltu64(($l1 & 65535), $t1);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 472);
$t4 = __loadI3216U((($t3 + ((($l1 & 65535) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$s0 = $t4;
return $s0;
} while (false);
do {
$t5 = __loadI3216U($l0 + 772);
$t6 = (($l1 & 65535) >= $t5);
if ($t6) { break 1; }
$t7 = F278::run($l0, $l1);
$s0 = $t7;
return $s0;
} while (false);
$t8 = __loadI3216U($l0 + 768);
return $t8 >> (1 & 31);
}
}
