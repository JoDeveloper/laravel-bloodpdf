<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2555 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
do {
$t0 = __loadI64(0 + 1297048);
$l1 = $t0;
$t1 = ($l1 !== -1);
if ($t1) { break 1; }
F24::run(15, $l0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64(0 + 1297048, __add64($l1, 1));
}
}
