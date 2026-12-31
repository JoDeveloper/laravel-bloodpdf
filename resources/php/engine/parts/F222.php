<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F222 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
do {
$t0 = (($l1 & 65535) !== 65535);
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t1 = __loadI32($l0 + 40);
$t2 = __loadI64($l0 + 48);
$l2 = $t2;
$t3 = __loadI6432U($l0 + 632);
$t4 = __loadI6416U($l0 + 698);
$t5 = __loadI6416U($l0 + 696);
$t6 = F734::run((($l2 === 0)) ? 437376 : $t1, $l2, $t3, $t4, $t5, $l1 & 65535);
return $t6;
}
}
