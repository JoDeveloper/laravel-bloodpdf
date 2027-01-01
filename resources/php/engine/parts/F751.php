<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F751 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
do {
$t0 = __loadI64($l1 + 136);
$t1 = __loadI32($l0 + 88);
$l2 = $t1;
$t2 = __ltu64($l2, $t0);
if ($t2) { break 1; }
F48::run(707554122, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = __loadI32($l1 + 128);
$l1 = ($t3 + (__mul32($l2, 96))) & 0xFFFFFFFF;
$t4 = __loadF64($l1);
$t5 = F152::run(0.0, $t4);
$t6 = __loadF64($l0 + 24);
$t7 = __loadF64($l1 + 16);
$t8 = F152::run(0.0, $t7);
return ($t5 + $t6) + $t8;
}
}
