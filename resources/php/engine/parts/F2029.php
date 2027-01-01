<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2029 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 8);
$l3 = $t1;
$l1 = __add64($l3, $l1);
$t2 = __ltu64($l1, $l3);
if ($t2) { break 2; }
$l1 = (__ltu64($l3, $l1)) ? $l1 : $l3;
$t3 = ($l1 === 0);
if ($t3) { break 1; }
do {
$t4 = __loadI64($l0 + 16);
$l4 = $t4;
$t5 = !__ltu64($l4, $l1);
if ($t5) { break 1; }
$t6 = __loadI32($l0);
$l5 = $l4 << (1 & 63);
F78::run(($l2 + 8) & 0xFFFFFFFF, $t6, $l3, $l4, $l3, (($l4 < 1)) ? $l1 : ((__ltu64($l5, $l1)) ? $l1 : $l5), 1, 4035389749);
$t7 = __loadI64($l2 + 8);
$l1 = $t7;
$t8 = __loadI64($l2 + 24);
__storeI64($l0 + 16, $t8);
__storeI32($l0 + 4, 0);
__storeI6432($l0, $l1);
} while (false);
__storeI64($l0 + 8, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
F45::run(2017694874, 10);
throw new \RuntimeException('wasm trap: unreachable');
}
}
