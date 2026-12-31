<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1192 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
do {
do {
$l2 = __shru64($l1, 11);
$t0 = __loadI64($l0 + 56);
$t1 = !__ltu64($l2, $t0);
if ($t1) { break 1; }
$l1 = $l1 & 2047;
$t2 = __loadI32($l0 + 48);
$l0 = ($t2 + (__mul32((($l2 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t3 = __loadI64($l0 + 8);
$t4 = !__ltu64($l1, $t3);
if ($t4) { break 2; }
$t5 = __loadI32($l0);
$t6 = __loadF32((($t5 + (((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$s0 = $t6;
return $s0;
} while (false);
F41::run(1509228210, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1509228210, 0);
throw new \RuntimeException('wasm trap: unreachable');
}
}
