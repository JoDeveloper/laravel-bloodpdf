<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F120 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
do {
$t0 = __loadI64($l1 + 24);
$l2 = $t0;
$t1 = __loadI64($l1 + 8);
$l3 = $t1;
$t2 = !__ltu64($l3, $l2);
if ($t2) { break 1; }
F41::run(1800536326, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l0 + 8, $l2);
$t3 = __loadI32($l1);
__storeI32($l0, (($l3 === 0)) ? 437376 : $t3);
}
}
