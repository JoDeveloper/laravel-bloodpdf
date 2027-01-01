<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F581 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
$t0 = __loadI64($l0 + 5456);
$t1 = __loadI32($l0 + 5992);
$l3 = $t1;
$t2 = __ltu64($l3, $t0);
if ($t2) { break 1; }
F48::run(1824182690, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = __loadI32($l0 + 5448);
$l3 = ($t3 + (__mul32($l3, 920))) & 0xFFFFFFFF;
$t4 = __loadF64($l3 + 888);
$t5 = __loadF64($l3 + 896);
$t6 = __loadI64($l3 + 744);
F577::run($l2, $l0, $l1, $t4, $t5, $t6);
$t7 = __loadF64($l2);
$t8 = __loadF64($l3 + 888);
$t9 = F152::run(0.0, $t7 - $t8);
$l4 = $t9;
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l4;
}
}
