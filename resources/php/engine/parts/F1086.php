<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1086 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l3 = 1;
do {
do {
$t0 = __loadI64($l0 + 2560);
$t1 = !__ltu64($l1, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 2552);
$l0 = ($t2 + (__mul32((($l1 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
$t3 = __loadI64((($l0 + 88) & 0xFFFFFFFF));
$l1 = $t3;
$t4 = !__ltu64($l2, $l1);
if ($t4) { break 1; }
$t5 = __loadI32((($l0 + 80) & 0xFFFFFFFF));
$t6 = F1094::run($t5, $l1, $l2);
$l1 = $t6;
$l3 = __sub64($l1, $l2);
$t7 = __ltu64($l1, $l3);
if ($t7) { break 2; }
} while (false);
$s0 = $l3;
return $s0;
} while (false);
F45::run(1559070336, 19);
throw new \RuntimeException('wasm trap: unreachable');
}
}
