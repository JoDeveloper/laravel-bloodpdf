<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2558 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
do {
$t0 = !__ltu64($l2, 281474976710655);
if ($t0) { break 1; }
$l7 = 4;
do {
$t1 = __ltu64($l2, 4);
if ($t1) { break 1; }
$l7 = (__ltu64(140737488355327, $l2)) ? 281474976710655 : (1 << ((__sub64(64, (__clz64($l2)))) & 63));
} while (false);
$t2 = F2559::run($l1, $l3, __mul64($l4, $l2), $l7, $l4, $l5, $l6);
$l2 = $t2;
__storeI64($l0 + 8, $l7);
__storeI64($l0, $l2);
return;
} while (false);
F24::run(7, $l6);
throw new \RuntimeException('wasm trap: unreachable');
}
}
