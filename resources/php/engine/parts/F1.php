<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1 {
public static function run() {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l0 = 0;
do {
$t0 = __loadI32(0 + 1294468);
$l0 = $t0;
$t1 = (($l0 & 3) === 0);
if ($t1) { break 1; }
__storeI32(0 + 1294468, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32(0 + 1294468, $l0 | 1);
}
}
