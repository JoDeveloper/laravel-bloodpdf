<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F417 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
do {
$t0 = __loadI64($l0 + 5456);
$t1 = __loadI32($l0 + 5992);
$l1 = $t1;
$t2 = __ltu64($l1, $t0);
if ($t2) { break 1; }
F48::run(239149404, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = __loadI32($l0 + 5448);
$l1 = ($t3 + (__mul32($l1, 920))) & 0xFFFFFFFF;
$t4 = __loadF64($l1 + 856);
$t5 = __loadF64($l1 + 888);
$t6 = __loadF64($l1 + 904);
$t7 = __loadF64($l0 + 5944);
$t8 = __loadF64($l0 + 5928);
$t9 = F152::run(0.0, ((($t4 - $t5) - $t6) - $t7) - $t8);
return $t9;
}
}
