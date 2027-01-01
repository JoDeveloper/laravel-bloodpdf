<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F567 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = __loadI64($l1 + 136);
$t1 = __ltu64($l0, $t0);
if ($t1) { break 1; }
F48::run(1240786188, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = __loadI32($l1 + 128);
$t3 = __loadF64((($t2 + (__mul32($l0, 96))) & 0xFFFFFFFF));
return $t3;
}
}
