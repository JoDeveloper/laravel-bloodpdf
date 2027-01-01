<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1089 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = __loadI64($l0 + 2560);
$t1 = __ltu64($l1, $t0);
if ($t1) { break 1; }
F48::run(75403080, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = __loadI32($l0 + 2552);
$t3 = __loadI64((((($t2 + (__mul32((($l1 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF) + 488) & 0xFFFFFFFF));
return (int)(!__ltu64($l2, $t3));
}
}
