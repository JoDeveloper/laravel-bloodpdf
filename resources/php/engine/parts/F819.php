<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F819 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = __loadI64($l0 + 24);
$l4 = $t0;
$t1 = __ltu64($l4, $l1);
if ($t1) { break 1; }
$t2 = !__ltu64(3, (__sub64($l4, $l1)));
if ($t2) { break 1; }
$t3 = __loadI64($l0 + 8);
$l4 = $t3;
$t4 = __ltu64($l4, 4);
if ($t4) { break 2; }
$t5 = __ltu64((__add64($l4, -4)), $l1);
if ($t5) { break 2; }
$t6 = __loadI32($l0);
$l5 = $t6;
do {
$t7 = __loadI64($l0 + 16);
$t8 = ($t7 !== 0);
if ($t8) { break 1; }
__storeI64($l3 + 8, 0);
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, $l4);
__storeI32($l3 + 8, $l5);
F1638::run(($l3 + 8) & 0xFFFFFFFF, $l4, $l4, 2626087441);
$t9 = __loadI32($l3 + 8);
$l5 = $t9;
__storeI32($l0, $l5);
$t10 = __loadI64($l3 + 16);
__storeI64($l0 + 8, $t10);
$t11 = __loadI64($l3 + 24);
__storeI64($l0 + 16, $t11);
} while (false);
__storeI32((($l5 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF), ((($l2 ^ (__rotl32($l2, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l2, 32 - (8 & 31))));
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1313043720, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1313043720, 12);
throw new \RuntimeException('wasm trap: unreachable');
}
}
