<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F613 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = __loadI64($l1 + 6336);
$l5 = $t0;
$t1 = !__ltu64($l2, $l5);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 6328);
$l6 = $t2;
do {
$t3 = __loadI64($l1 + 6344);
$t4 = ($t3 !== 0);
if ($t4) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l5);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l6);
F561::run(($l4 + 8) & 0xFFFFFFFF, $l5, $l5, 3203927417);
$t5 = __loadI32($l4 + 8);
$l6 = $t5;
$t6 = __loadI64($l4 + 16);
$l5 = $t6;
$t7 = __loadI64($l4 + 24);
__storeI64($l1 + 6344, $t7);
__storeI64($l1 + 6336, $l5);
__storeI32($l1 + 6332, 0);
__storeI32($l1 + 6328, $l6);
} while (false);
F721::run($l0, ((($l6 + (__mul32($l2, 920))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, $l3);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1601963708, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
