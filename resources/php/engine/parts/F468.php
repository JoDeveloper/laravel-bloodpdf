<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F468 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
do {
$t0 = __loadI32($l0 + 8);
$l4 = $t0;
$t1 = ($l4 >= 64);
if ($t1) { break 1; }
$l3 = ($l4 + $l3) & 0xFFFFFFFF;
__storeI32($l0 + 8, $l3);
$t2 = __loadI64($l0);
$l5 = $t2 | ($l2 << ($l4 & 63));
__storeI64($l0, $l5);
do {
$t3 = ($l3 < 32);
if ($t3) { break 1; }
$t4 = F74::run($l1, 1, 2070262957);
__storeI648($t4, $l5);
$t5 = F74::run($l1, 1, 2070262957);
__storeI648($t5, __shru64($l5, 8));
$t6 = F74::run($l1, 1, 2070262957);
__storeI648($t6, __shru64($l5, 16));
$t7 = F74::run($l1, 1, 2070262957);
$l4 = $t7;
__storeI32($l0 + 8, ($l3 + 4294967264) & 0xFFFFFFFF);
__storeI64($l0, __shru64($l5, 32));
__storeI648($l4, __shru64($l5, 24));
} while (false);
return;
} while (false);
F47::run(1035131478, 7);
throw new \RuntimeException('wasm trap: unreachable');
}
}
