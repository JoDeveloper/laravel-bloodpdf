<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F558 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
do {
$t0 = __loadI64($l0 + 5456);
$t1 = __loadI32($l0 + 5992);
$l1 = $t1;
$t2 = __ltu64($l1, $t0);
if ($t2) { break 1; }
F48::run(2096706506, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = __loadI32($l0 + 5448);
$t4 = __loadF64((((($t3 + (__mul32($l1, 920))) & 0xFFFFFFFF) + 808) & 0xFFFFFFFF));
return $t4;
}
}
