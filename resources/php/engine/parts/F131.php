<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F131 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l3 = 0;
$l2 = 0.0;
do {
do {
do {
$t0 = __loadI64($l0 + 216);
$t1 = !__ltu64($l1, $t0);
if ($t1) { break 1; }
$l3 = __shru64($l1, 9);
$t2 = __loadI64($l0 + 8);
$t3 = !__ltu64($l3, $t2);
if ($t3) { break 2; }
$l1 = $l1 & 511;
$t4 = __loadI32($l0);
$l0 = ($t4 + (__mul32((($l3 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t5 = __loadI64($l0 + 8);
$t6 = !__ltu64($l1, $t5);
if ($t6) { break 3; }
$t7 = __loadI32($l0);
$t8 = __loadF32((((($t7 + (((($l1 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF));
$l2 = $t8;
} while (false);
$s0 = $l2;
return $s0;
} while (false);
F48::run(558673140, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(558673140, 7);
throw new \RuntimeException('wasm trap: unreachable');
}
}
