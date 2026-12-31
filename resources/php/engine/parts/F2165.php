<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2165 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l7 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
$t0 = __ltu64($l2, $l4);
if ($t0) { break 1; }
do {
$l5 = (($l5 === 0)) ? 64 : ($l5 << (1 & 63));
$l5 = (__ltu64($l2, $l5)) ? $l5 : $l2;
$t1 = !__ltu64($l3, $l5);
if ($t1) { break 1; }
$l8 = $l3 << (1 & 63);
F138::run(($l7 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, (($l3 < 1)) ? $l5 : ((__ltu64($l8, $l5)) ? $l5 : $l8), 1, 440823667);
$t2 = __loadI32($l7 + 8);
$l1 = $t2;
$t3 = __loadI64($l7 + 24);
$l3 = $t3;
$t4 = __loadI64($l7 + 16);
$l5 = $t4;
} while (false);
$t5 = !__ltu64($l4, $l5);
if ($t5) { break 2; }
__storeI328((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l6);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l5);
__storeI32($l0, $l1);
$__bloodpdfEngineG0 = ($l7 + 32) & 0xFFFFFFFF;
return;
} while (false);
F41::run(220411833, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(220411833, 7);
throw new \RuntimeException('wasm trap: unreachable');
}
}
