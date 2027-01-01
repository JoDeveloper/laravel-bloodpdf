<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F316 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
do {
$t0 = F392::run($l0, 1247984);
$l1 = $t0;
$t1 = (($l1 & 255) !== 1);
if ($t1) { break 1; }
$s0 = ((__shru64($l1, 32)) & 0xFFFFFFFF);
return $s0;
} while (false);
do {
$t2 = F392::run($l0, 1247768);
$l1 = $t2;
$t3 = (($l1 & 255) !== 1);
if ($t3) { break 1; }
$s0 = ((__shru64($l1, 32)) & 0xFFFFFFFF);
return $s0;
} while (false);
$t4 = __loadI32($l0 + 272);
return $t4;
}
}
