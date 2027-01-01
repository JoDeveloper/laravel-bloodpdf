<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1087 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
do {
do {
$l3 = __shru64($l2, 9);
$t0 = __loadI64($l1 + 8);
$t1 = !__ltu64($l3, $t0);
if ($t1) { break 1; }
$l2 = $l2 & 511;
$t2 = __loadI32($l1);
$l1 = ($t2 + (__mul32((($l3 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t3 = __loadI64($l1 + 8);
$t4 = !__ltu64($l2, $t3);
if ($t4) { break 2; }
$t5 = __loadI32($l1);
$l1 = ($t5 + (((($l2 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t6 = __loadI64($l1);
__storeI64($l0, $t6);
$t7 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t7);
$t8 = __loadI64($l1 + 16);
__storeI64($l0 + 16, $t8);
$t9 = __loadI64($l1 + 24);
__storeI64($l0 + 24, $t9);
return;
} while (false);
F48::run(1688829087, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1688829087, 0);
throw new \RuntimeException('wasm trap: unreachable');
}
}
