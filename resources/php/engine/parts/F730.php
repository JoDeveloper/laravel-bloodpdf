<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F730 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = __loadI64($l1 + 264);
$t1 = __ltu64($l0, $t0);
if ($t1) { break 1; }
F48::run(432700318, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = __loadI32($l1 + 256);
$t3 = __loadI328U((((($t2 + (__mul32($l0, 3128))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
return (int)((($t3 & 6) === 2));
}
}
