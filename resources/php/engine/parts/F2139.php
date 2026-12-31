<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2139 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
do {
do {
$t0 = __ltu64($l2, $l1);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 16);
$l4 = $t1;
$t2 = __loadI64($l0 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l4 = ($l5) ? ((__shru64($l4, 56)) & 31) : $t2;
$t3 = __ltu64($l4, $l2);
if ($t3) { break 1; }
$t4 = __loadI32($l0);
$t5 = F2015::run(($l5) ? $l0 : $t4, $l4, $l1, $l2, $l3);
$l4 = $t5;
$t6 = __ltu64($l4, $l1);
if ($t6) { break 2; }
$t7 = __ltu64($l2, $l4);
if ($t7) { break 2; }
$s0 = $l4;
return $s0;
} while (false);
F42::run(848203105);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F43::run(848203105, 8);
throw new \RuntimeException('wasm trap: unreachable');
}
}
