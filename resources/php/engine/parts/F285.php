<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F285 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F2569::run(($l4 + 8) & 0xFFFFFFFF, 0, 0, 0, $l1, $l2, 0, 8, $l3);
do {
$t0 = __loadI64($l4 + 8);
$l3 = $t0;
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l4 + 24);
$l1 = $t2;
$t3 = __ltu64($l1, $l2);
if ($t3) { break 1; }
__storeI64($l0 + 8, $l1);
__storeI64($l0, $l3);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
F50::run(1789127653, 0);
throw new \RuntimeException('wasm trap: unreachable');
}
}
