<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F359 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
do {
$t0 = __loadI64($l0 + 4760);
$t1 = __loadI32($l0 + 5168);
$l1 = $t1;
$t2 = __ltu64($l1, $t0);
if ($t2) { break 1; }
F41::run(1928023046, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = __loadI32($l0 + 4752);
$t4 = __loadF64((($t3 + (__mul32($l1, 896))) & 0xFFFFFFFF) + 816);
return $t4;
}
}
