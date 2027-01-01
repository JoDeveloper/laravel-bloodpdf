<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F100 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
do {
$t0 = __loadI32($l0 + 200);
$l1 = $t0;
$l2 = ($l1 + 1) & 0xFFFFFFFF;
$t1 = $l2;
if ($t1) { break 1; }
F45::run(2061116049, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l0 + 200, $l2);
return $l1;
}
}
