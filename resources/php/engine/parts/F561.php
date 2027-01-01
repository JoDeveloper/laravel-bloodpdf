<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F561 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
$t0 = __loadI64($l0 + 5456);
$l4 = $t0;
$t1 = !__ltu64($l1, $l4);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 5448);
$l5 = $t2;
do {
$t3 = __loadI64($l0 + 5464);
$t4 = ($t3 !== 0);
if ($t4) { break 1; }
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, $l4);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l5);
F562::run(($l3 + 8) & 0xFFFFFFFF, $l4, $l4, 1353162795);
$t5 = __loadI32($l3 + 8);
$l5 = $t5;
$t6 = __loadI64($l3 + 16);
$l4 = $t6;
$t7 = __loadI64($l3 + 24);
__storeI64($l0 + 5464, $t7);
__storeI64($l0 + 5456, $l4);
__storeI32($l0 + 5452, 0);
__storeI32($l0 + 5448, $l5);
} while (false);
F409::run(((($l5 + (__mul32($l1, 920))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, $l2);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(676581397, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
