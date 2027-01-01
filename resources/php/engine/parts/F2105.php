<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2105 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$t0 = __loadI32($l3);
$l4 = $t0;
F2102::run($l0, $l1, $l2, $l4);
do {
$l2 = ($l4 + 1) & 0xFFFFFFFF;
$t1 = $l2;
if ($t1) { break 1; }
F45::run(383570294, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l3, $l2);
}
}
