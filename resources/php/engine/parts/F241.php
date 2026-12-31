<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F241 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
do {
do {
$l5 = $l1;
$l6 = __add64($l5, -14);
$t0 = __ltu64($l5, $l6);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 32);
$t2 = !__ltu64($l6, $t1);
if ($t2) { break 2; }
$t3 = __loadI32($l0 + 24);
$t4 = F738::run(($t3 + (__mul32((($l6 & 0xFFFFFFFF)), 1384))) & 0xFFFFFFFF, $l2);
$l0 = $t4;
do {
$t5 = ($l3 <= (0.0));
if ($t5) { break 1; }
$l3 = (__fdiv((\floor((($l3 * (133.33333333333334)) + (1.0E-6)))), (100.0))) * (0.75);
} while (false);
$s0 = $l4 + (__fdiv(($l3 * ((float)($l0 & 65535))), (1000.0)));
return $s0;
} while (false);
F38::run(1831882056, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1831882056, 2);
throw new \RuntimeException('wasm trap: unreachable');
}
}
