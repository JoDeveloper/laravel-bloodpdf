<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F176 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F2274::run(($l2 + 24) & 0xFFFFFFFF);
$t0 = __loadI64($l2 + 24);
$t1 = __loadI64($l2 + 32);
F2282::run(($l2 + 8) & 0xFFFFFFFF, $l1, 1, $t0, $t1);
do {
do {
do {
do {
$t2 = __loadI64($l2 + 8);
$l1 = $t2;
$t3 = !__ltu64($l1, 2);
if ($t3) { break 1; }
__storeI328($l0, 0);
break 2;
} while (false);
$l3 = __add64($l1, 32);
$t4 = __ltu64($l3, $l1);
if ($t4) { break 2; }
$t5 = __loadI64($l2 + 16);
$l1 = $t5;
$l4 = ($l3 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l2 + 40) & 0xFFFFFFFF, $l4, 312);
__fill($__bloodpdfEngineM, $l4, 0, 312);
$l3 = __add64($l1, 40);
$t6 = __ltu64($l3, $l1);
if ($t6) { break 3; }
$l4 = ($l1 & 0xFFFFFFFF);
$t7 = __loadI64($l4);
$l1 = $t7;
$t8 = F2278::run();
__storeI64((($l3 & 0xFFFFFFFF)), $t8);
__storeI328($l0, 1);
__storeI64($l4, ($l1 & -65536) | 2);
__copy($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, ($l2 + 40) & 0xFFFFFFFF, 312);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 352) & 0xFFFFFFFF;
return;
} while (false);
F45::run(729878857, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(24062195, 2);
throw new \RuntimeException('wasm trap: unreachable');
}
}
