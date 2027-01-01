<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F181 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F2274::run(($l2 + 16) & 0xFFFFFFFF);
$t0 = __loadI64($l2 + 16);
$t1 = __loadI64($l2 + 24);
F2282::run($l2, $l0, 2, $t0, $t1);
$t2 = __loadI64($l2 + 8);
$l0 = $t2;
$t3 = __loadI64($l2);
$l3 = $t3;
F2283::run((int)(__ltu64(1, $l3)));
do {
do {
$l4 = __add64($l3, 32);
$t4 = __ltu64($l4, $l3);
if ($t4) { break 1; }
__copy($__bloodpdfEngineM, ($l4 & 0xFFFFFFFF), $l1, 312);
$l3 = __add64($l0, 56);
$t5 = __ltu64($l3, $l0);
if ($t5) { break 2; }
$l1 = ($l0 & 0xFFFFFFFF);
$t6 = __loadI64($l1);
$l0 = $t6;
do {
$t7 = __loadI64((($l3 & 0xFFFFFFFF)));
$t8 = ($t7 !== 4777280506600573010);
if ($t8) { break 1; }
__storeI64((($l1 + 40) & 0xFFFFFFFF), 0);
} while (false);
__storeI64($l1, ($l0 & -65536) | 1);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1423494907, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1363945515, 4);
throw new \RuntimeException('wasm trap: unreachable');
}
}
