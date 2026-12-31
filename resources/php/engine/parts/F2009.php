<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2009 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = __ltu64(4096, $l1);
if ($t0) { break 1; }
F2227::run($l3, $l1, 1);
$t1 = __loadI64($l3 + 8);
$l4 = $t1;
break 2;
} while (false);
$l4 = (__ltu64(140737488355328, $l1)) ? 281474976710655 : (1 << ((__sub64(64, (__clz64((__add64($l1, -1)))))) & 63));
} while (false);
do {
do {
$t2 = __ltu64($l4, $l1);
if ($t2) { break 1; }
F1999::run($l2);
$l5 = __add64($l4, 8);
$t3 = F2024::run($l5);
$l1 = $t3;
$t4 = ($l1 === 0);
if ($t4) { break 2; }
$t5 = __loadI64(0 + 435744);
__storeI64(0 + 435744, __add64($t5, $l5));
__storeI64((((($l1 & 0xFFFFFFFF)) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), 0);
__storeI64($l0 + 8, $l4);
__storeI64($l0, $l1);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
F22::run(7, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F22::run(7, $l2);
throw new \RuntimeException('wasm trap: unreachable');
}
}
